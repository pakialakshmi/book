<?php
// checkout.php
$page_title = "Checkout";
require_once 'includes/db.php';
if (!isLoggedIn()) redirect('login.php');

$user_id = $_SESSION['user_id'];

// ============================================================
// CONFIG: Set these in includes/db.php or config.php
// define('MERCHANT_UPI_ID', 'yourupiid@okaxis');   // your real UPI ID
// define('MERCHANT_NAME', 'BookNest');
// ============================================================
if (!defined('MERCHANT_UPI_ID')) define('MERCHANT_UPI_ID', 'yourupiid@okaxis');
if (!defined('MERCHANT_NAME')) define('MERCHANT_NAME', 'BookNest');

// Fetch cart items FIRST (with quantity) for display
$stmt = $conn->prepare("
    SELECT b.*, c.quantity, u.name as seller_name
    FROM cart c
    JOIN books b ON c.book_id = b.id
    JOIN users u ON b.seller_id = u.id
    WHERE c.user_id = ? AND b.status = 'available'
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_result = $stmt->get_result();

$items = [];
$total = 0;
while ($item = $cart_result->fetch_assoc()) {
    $items[] = $item;
    $total += ($item['price'] * $item['quantity']);
}
$stmt->close();

if (empty($items)) redirect('cart.php');

// Get user details
$user_stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();
$user_stmt->close();

// --------------------------------------------------------------
// Handle order placement (UPI - GPay/PhonePe, or Cash on Delivery)
// --------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payment_method'])) {

    $payment_method = sanitize($_POST['payment_method']); // gpay | phonepe | cod
    $address        = sanitize($_POST['address']);
    $txn_id         = isset($_POST['txn_id']) ? sanitize($_POST['txn_id']) : '';

    if (!in_array($payment_method, ['gpay', 'phonepe', 'cod'])) {
        $_SESSION['error'] = "Invalid payment method.";
        redirect('checkout.php');
    }

    if (empty($address)) {
        $_SESSION['error'] = "Delivery address is required.";
        redirect('checkout.php');
    }

    // For UPI methods, a transaction/reference ID from the buyer is required
    if (in_array($payment_method, ['gpay', 'phonepe']) && empty($txn_id)) {
        $_SESSION['error'] = "Please enter the UPI transaction/reference ID after payment.";
        redirect('checkout.php');
    }

    // Fetch cart items again for processing order
    $stmt = $conn->prepare("
        SELECT b.*, c.book_id AS cart_book_id, c.quantity, u.name as seller_name
        FROM cart c
        JOIN books b ON c.book_id = b.id
        JOIN users u ON b.seller_id = u.id
        WHERE c.user_id = ? AND b.status = 'available'
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $cart_result = $stmt->get_result();

    $order_items = [];
    $grand_total = 0;

    // payment_status / order_status per method
    if ($payment_method === 'cod') {
        $payment_status = 'pending'; // collected on delivery
        $order_status   = 'placed';
        $payment_label  = 'Cash on Delivery';
        $ref_id         = 'COD-' . time() . '-' . $user_id;
    } else {
        $payment_status = 'pending_verification'; // manual UPI, verify later
        $order_status   = 'placed';
        $payment_label  = ($payment_method === 'gpay') ? 'Google Pay (UPI)' : 'PhonePe (UPI)';
        $ref_id         = $txn_id;
    }

    // Process each cart item
    while ($item = $cart_result->fetch_assoc()) {
        $bid = (int)($item['cart_book_id'] ?? $item['id'] ?? 0);
        if ($bid <= 0) {
            echo '<pre>DEBUG - book id missing. Row from query:' . "\n";
            print_r($item);
            echo '</pre>';
            exit;
        }
        $item['id'] = $bid;
        $qty        = (int)$item['quantity'];
        $line_total = $item['price'] * $qty;
        $grand_total += $line_total;

        // Update book stock (prepared statement - SAFE)
        $stmt2 = $conn->prepare("
            UPDATE books
            SET
                available_stock = available_stock - ?,
                sold_count = sold_count + ?
            WHERE id = ?
        ");
        $stmt2->bind_param("iii", $qty, $qty, $item['id']);
        $stmt2->execute();
        $stmt2->close();

        // Update book status (prepared statement - SAFE)
        $stmt3 = $conn->prepare("
            UPDATE books
            SET status = 
            CASE
                WHEN available_stock <= 0 THEN 'sold'
                ELSE 'available'
            END
            WHERE id = ?
        ");
        $stmt3->bind_param("i", $item['id']);
        $stmt3->execute();
        $stmt3->close();

        // Save order row (admin dashboard, my-orders, tracking all read from this table)
        $pm = $payment_method;
        $o = $conn->prepare("
            INSERT INTO orders
                (buyer_id, book_id, seller_id, quantity, amount, payment_method, payment_id,
                 payment_status, order_status, delivery_address)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $o->bind_param("iiiidsssss", $user_id, $item['id'], $item['seller_id'], $qty,
                       $line_total, $pm, $ref_id, $payment_status, $order_status, $address);
        $o->execute();
        $o->close();

        $order_items[] = [
            'title' => $item['title'],
            'qty'   => $qty,
            'price' => $item['price'],
            'total' => $line_total,
        ];
    }
    $stmt->close();

    if (empty($order_items)) {
        $_SESSION['error'] = "Your cart is empty.";
        redirect('cart.php');
    }

    // Clear cart
    $del = $conn->prepare("DELETE FROM cart WHERE user_id=?");
    $del->bind_param("i", $user_id);
    $del->execute();
    $del->close();

    // Create order record in database (if you have an orders table)
    // Uncomment and adjust if needed:
    /*
    $order_stmt = $conn->prepare("
        INSERT INTO orders (user_id, total_amount, payment_method, payment_status, order_status, delivery_address, reference_id, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    $order_stmt->bind_param("idsssss", $user_id, $grand_total, $payment_method, $payment_status, $order_status, $address, $ref_id);
    $order_stmt->execute();
    $order_id = $order_stmt->insert_id;
    $order_stmt->close();
    */

    // Get buyer details for email
    $user_stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
    $user_stmt->bind_param("i", $user_id);
    $user_stmt->execute();
    $buyer = $user_stmt->get_result()->fetch_assoc();
    $user_stmt->close();

    sendOrderConfirmationEmail($buyer, $order_items, $grand_total, $payment_label, $ref_id, $address);

    $_SESSION['success'] = "🎉 Order placed successfully via $payment_label! A confirmation email has been sent to your registered email address.";
    redirect('my-orders.php');
}

// ============================================================
// Email sender function
// ============================================================
function sendOrderConfirmationEmail($buyer, $order_items, $grand_total, $payment_label, $ref_id, $address) {
    if (empty($buyer['email'])) return false;

    $to      = $buyer['email'];
    $subject = "Your BookNest Order Confirmation";

    $rows = '';
    foreach ($order_items as $it) {
        $rows .= '<tr>'
               . '<td style="padding:8px;border-bottom:1px solid #eee;">' . htmlspecialchars($it['title']) . '</td>'
               . '<td style="padding:8px;border-bottom:1px solid #eee;text-align:center;">' . $it['qty'] . '</td>'
               . '<td style="padding:8px;border-bottom:1px solid #eee;text-align:right;">₹' . number_format($it['price'], 2) . '</td>'
               . '<td style="padding:8px;border-bottom:1px solid #eee;text-align:right;">₹' . number_format($it['total'], 2) . '</td>'
               . '</tr>';
    }

    $body = '
    <div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;">
        <h2 style="color:#6c47ff;">📚 Thank you for your order, ' . htmlspecialchars($buyer['name']) . '!</h2>
        <p>Here are your order details:</p>
        <table style="width:100%;border-collapse:collapse;margin:15px 0;">
            <thead>
                <tr style="background:#f4f4f4;">
                    <th style="padding:8px;text-align:left;">Book</th>
                    <th style="padding:8px;">Qty</th>
                    <th style="padding:8px;text-align:right;">Price</th>
                    <th style="padding:8px;text-align:right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>' . $rows . '</tbody>
        </table>
        <p><strong>Total Paid: ₹' . number_format($grand_total, 2) . '</strong></p>
        <p><strong>Payment Method:</strong> ' . htmlspecialchars($payment_label) . '</p>
        <p><strong>Reference / Transaction ID:</strong> ' . htmlspecialchars($ref_id) . '</p>
        <p><strong>Delivery Address:</strong><br>' . nl2br(htmlspecialchars($address)) . '</p>
        <hr>
        <p style="color:#666;font-size:0.85rem;">If you paid via UPI, our team will verify the transaction shortly. For Cash on Delivery, please keep the exact amount ready.</p>
        <p style="color:#666;font-size:0.85rem;">— Team BookNest</p>
    </div>';

    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: BookNest <no-reply@booknest.com>\r\n";

    return @mail($to, $subject, $body, $headers);
}

require_once 'includes/header.php';
?>

<div class="container" style="margin-top:30px; max-width:900px;">
    <h1 style="font-size:1.8rem; margin-bottom:25px;">💳 Checkout</h1>

    <div style="display:grid; grid-template-columns:1fr 380px; gap:30px;">
        <!-- Delivery Address + Payment Method -->
        <div>
            <div style="background:white; border-radius:12px; padding:25px; box-shadow:0 4px 20px rgba(0,0,0,0.08); margin-bottom:20px;">
                <h3 style="margin-bottom:20px;">📦 Delivery Address</h3>
                <form id="payment-form" method="POST">
                    <input type="hidden" name="payment_method" id="payment_method">
                    <input type="hidden" name="txn_id" id="txn_id">

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" value="<?= htmlspecialchars($user['name']) ?>" readonly style="background:#f8f9fa;">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" readonly style="background:#f8f9fa;">
                    </div>
                    <div class="form-group">
                        <label>Delivery Address *</label>
                        <textarea name="address" id="address" required placeholder="House No, Street, City, State, PIN Code" style="height:100px;"></textarea>
                    </div>
                </form>
            </div>

            <!-- Payment Method -->
            <div style="background:white; border-radius:12px; padding:25px; box-shadow:0 4px 20px rgba(0,0,0,0.08); margin-bottom:20px;">
                <h3 style="margin-bottom:15px;">💰 Select Payment Method</h3>

                <div style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:15px;">
                    <button type="button" class="pay-method-btn" data-method="gpay" onclick="selectMethod('gpay')" style="flex:1;min-width:140px;padding:14px;border:2px solid #eee;border-radius:8px;background:#fff;cursor:pointer;font-weight:600;">
                        🟢 Google Pay
                    </button>
                    <button type="button" class="pay-method-btn" data-method="phonepe" onclick="selectMethod('phonepe')" style="flex:1;min-width:140px;padding:14px;border:2px solid #eee;border-radius:8px;background:#fff;cursor:pointer;font-weight:600;">
                        🟣 PhonePe
                    </button>
                    <button type="button" class="pay-method-btn" data-method="cod" onclick="selectMethod('cod')" style="flex:1;min-width:140px;padding:14px;border:2px solid #eee;border-radius:8px;background:#fff;cursor:pointer;font-weight:600;">
                        💵 Cash on Delivery
                    </button>
                </div>

                <!-- UPI panel (shown for gpay/phonepe) -->
                <div id="upi-panel" style="display:none; background:#f8f9fa; border-radius:8px; padding:15px;">
                    <p style="font-size:0.9rem; margin-bottom:10px;">Tap below to pay ₹<?= number_format($total, 2) ?> using your UPI app, then enter the transaction/reference ID you receive.</p>
                    <a id="upi-link" href="#" style="display:inline-block;padding:10px 18px;background:#6c47ff;color:#fff;border-radius:6px;text-decoration:none;font-weight:600;margin-bottom:12px;">Open UPI App to Pay ₹<?= number_format($total, 2) ?></a>
                    <div class="form-group">
                        <label>UPI Transaction / Reference ID *</label>
                        <input type="text" id="txn_id_input" placeholder="e.g. 123456789012" oninput="document.getElementById('txn_id').value=this.value;">
                    </div>
                </div>

                <!-- COD panel -->
                <div id="cod-panel" style="display:none; background:#fff8e6; border-radius:8px; padding:15px; font-size:0.9rem;">
                    ✅ You'll pay ₹<?= number_format($total, 2) ?> in cash when your order is delivered. Please keep exact change ready.
                </div>
            </div>

            <!-- Order Items -->
            <div style="background:white; border-radius:12px; padding:25px; box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                <h3 style="margin-bottom:15px;">📚 Order Items</h3>
                <?php foreach ($items as $item): ?>
                    <div style="display:flex; gap:12px; padding:10px 0; border-bottom:1px solid #eee; align-items:center;">
                        <img src="<?= bookImageSrc($item['image'], $item['title'], $item['author']) ?>"
                             onerror="this.onerror=null;this.src='<?= SITE_URL ?>/assets/images/default-book.svg'"
                             style="width:50px; height:65px; object-fit:cover; border-radius:4px;">
                        <div style="flex:1;">
                            <div style="font-weight:500; font-size:0.9rem;"><?= htmlspecialchars($item['title']) ?></div>
                            <div style="color:#666; font-size:0.8rem;">by <?= htmlspecialchars($item['author']) ?></div>
                            <div style="color:#666; font-size:0.8rem;">Qty: <?= (int)$item['quantity'] ?></div>
                        </div>
                        <div style="font-weight:700; color:#6c47ff;"><?= formatPrice($item['price'] * $item['quantity']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Payment Summary -->
        <div>
            <div class="order-summary">
                <h3 style="margin-bottom:20px;">💰 Payment Summary</h3>
                <?php foreach ($items as $item): ?>
                <div class="summary-row">
                    <span style="font-size:0.85rem;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        <?= htmlspecialchars($item['title']) ?> (x<?= (int)$item['quantity'] ?>)
                    </span>
                    <span><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                </div>
                <?php endforeach; ?>
                <div class="summary-row">
                    <span>Delivery</span>
                    <span style="color:#28a745;">FREE</span>
                </div>
                <div class="summary-row summary-total" style="border:none; padding-top:12px; font-size:1.2rem;">
                    <span>Total</span>
                    <span><?= formatPrice($total) ?></span>
                </div>

                <button onclick="placeOrder()" class="btn-submit" style="margin-top:15px;">
                    Place Order — <?= formatPrice($total) ?>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
const merchantUpi  = "<?= MERCHANT_UPI_ID ?>";
const merchantName = "<?= MERCHANT_NAME ?>";
const totalAmount  = <?= (float)$total ?>;
let selectedMethod = null;

function selectMethod(method) {
    selectedMethod = method;
    document.getElementById('payment_method').value = method;

    // reset button styles
    document.querySelectorAll('.pay-method-btn').forEach(btn => {
        btn.style.borderColor = '#eee';
        btn.style.background = '#fff';
    });
    document.querySelector(`.pay-method-btn[data-method="${method}"]`).style.borderColor = '#6c47ff';
    document.querySelector(`.pay-method-btn[data-method="${method}"]`).style.background = '#f3f0ff';

    document.getElementById('upi-panel').style.display = 'none';
    document.getElementById('cod-panel').style.display = 'none';

    if (method === 'gpay' || method === 'phonepe') {
        document.getElementById('upi-panel').style.display = 'block';

        // Build UPI deep link (works on mobile; opens GPay/PhonePe app chooser)
        const note = encodeURIComponent('BookNest Order Payment');
        const upiUrl = `upi://pay?pa=${encodeURIComponent(merchantUpi)}&pn=${encodeURIComponent(merchantName)}&am=${totalAmount}&cu=INR&tn=${note}`;
        document.getElementById('upi-link').href = upiUrl;
    } else if (method === 'cod') {
        document.getElementById('cod-panel').style.display = 'block';
    }
}

function placeOrder() {
    const address = document.getElementById('address').value;
    if (!address.trim()) {
        alert('Please enter delivery address!');
        return;
    }
    if (!selectedMethod) {
        alert('Please select a payment method!');
        return;
    }
    if ((selectedMethod === 'gpay' || selectedMethod === 'phonepe')) {
        const txn = document.getElementById('txn_id_input').value.trim();
        if (!txn) {
            alert('Please enter the UPI transaction/reference ID after completing payment!');
            return;
        }
        document.getElementById('txn_id').value = txn;
    }
    document.getElementById('payment-form').submit();
}
</script>

<?php require_once 'includes/footer.php'; ?>