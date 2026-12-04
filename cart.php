<?php
// cart.php
$page_title = "My Cart";
require_once 'includes/db.php';
if (!isLoggedIn()) redirect('login.php');

$user_id = $_SESSION['user_id'];

// Remove from cart
if (isset($_GET['remove'])) {
    $book_id = (int)$_GET['remove'];
    
    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND book_id = ?");
    $stmt->bind_param("ii", $user_id, $book_id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Removed from cart!";
    } else {
        $_SESSION['error'] = "Failed to remove item: " . $conn->error;
    }
    $stmt->close();
    
    header("Location: cart.php");
    exit();
}

// Fetch cart items using prepared statement
$stmt = $conn->prepare("
    SELECT
        c.id as cart_id,
        c.quantity,
        c.book_id,
        b.*,
        u.name as seller_name
    FROM cart c
    JOIN books b ON c.book_id = b.id
    JOIN users u ON b.seller_id = u.id
    WHERE c.user_id = ?
    AND b.status = 'available'
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items = $stmt->get_result();

$total = 0;
$items = [];
while ($item = $cart_items->fetch_assoc()) {
    $items[] = $item;
    $total += ($item['price'] * $item['quantity']);
}
$stmt->close();

require_once 'includes/header.php';
?>

<div class="container" style="margin-top:30px;">
    <h1 style="font-size:1.8rem; margin-bottom:25px;">🛒 My Cart 
        <span style="font-size:1rem; color:#666; font-weight:400;">(<?= count($items) ?> items)</span>
    </h1>

    <?php if (empty($items)): ?>
        <div style="text-align:center; padding:80px; background:white; border-radius:12px;">
            <div style="font-size:4rem;">🛒</div>
            <h3 style="margin-top:15px;">Your cart is empty!</h3>
            <p style="color:#666; margin-top:8px;">Browse books and add them to your cart</p>
            <a href="books.php" class="btn-cart" style="display:inline-block; margin-top:20px;">Browse Books</a>
        </div>
    <?php else: ?>
        <div class="cart-container">
            <!-- Cart Items -->
            <div>
                <?php foreach ($items as $item): ?>
                    <div class="cart-item">
                        <img src="<?= bookImageSrc($item['image'], $item['title'], $item['author']) ?>" 
                             onerror="this.onerror=null;this.src='<?= SITE_URL ?>/assets/images/default-book.svg'"
                             alt="<?= htmlspecialchars($item['title']) ?>">
                        <div class="cart-item-info">
                            <div class="cart-item-title"><?= htmlspecialchars($item['title']) ?></div>
                            <div style="color:#666; font-size:0.85rem;">by <?= htmlspecialchars($item['author']) ?></div>
                            <div style="color:#666; font-size:0.8rem; margin-top:4px;">Sold by: <?= htmlspecialchars($item['seller_name']) ?></div>
                            <div class="cart-item-price"><?= formatPrice($item['price']) ?></div>
                            <p style="color:green;font-size:14px;">
    Available: <?= $item['available_stock'] ?> Books
</p>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;margin-top:10px;">
    <!-- MINUS BUTTON -->
    <?php if ($item['quantity'] > 1): ?>
        <a href="update-cart.php?action=minus&id=<?= $item['book_id'] ?>"
           style="padding:5px 12px;background:#6c47ff;color:#fff;text-decoration:none;cursor:pointer;">−</a>
    <?php else: ?>
        <button disabled style="padding:5px 12px;background:#ccc;color:#666;border:none;">−</button>
    <?php endif; ?>
    
    <!-- QUANTITY DISPLAY -->
    <strong><?= $item['quantity'] ?></strong>
    
    <!-- PLUS BUTTON -->
    <?php if ($item['quantity'] < $item['available_stock']): ?>
        <a href="update-cart.php?action=plus&id=<?= $item['book_id'] ?>"
           style="padding:5px 12px;background:#6c47ff;color:#fff;text-decoration:none;cursor:pointer;">+</a>
    <?php else: ?>
        <button disabled style="padding:5px 12px;background:#ccc;color:#666;border:none;">+</button>
    <?php endif; ?>
</div>
                <?php endforeach; ?>
            </div>

            <!-- Order Summary -->
            <div>
                <div class="order-summary">
                    <h3 style="margin-bottom:20px; font-size:1.1rem;">Order Summary</h3>
                    <?php foreach ($items as $item): ?>
                        <div class="summary-row">
                            <span style="font-size:0.85rem; max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                <?= htmlspecialchars($item['title']) ?>
                            </span>
                            <span>
                                <?= $item['quantity'] ?> × <?= formatPrice($item['price']) ?>
                                <br>
                                <strong><?= formatPrice($item['price'] * $item['quantity']) ?></strong>
                            </span>
                        </div>
                    <?php endforeach; ?>
                    <div class="summary-row">
                        <span>Delivery</span>
                        <span style="color:#28a745;">FREE</span>
                    </div>
                    <div class="summary-row summary-total" style="border:none; padding-top:12px;">
                        <span>Total</span>
                        <span><?= formatPrice($total) ?></span>
                    </div>
                    <a href="checkout.php" class="btn-submit" style="display:block; text-align:center; text-decoration:none; margin-top:15px;">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>