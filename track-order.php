<?php
// track-order.php
$page_title = "Track Your Order";

require_once 'includes/db.php';

// Check login
if (!isLoggedIn()) {
    redirect('login.php');
    exit;
}

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($order_id <= 0) {
    die("Invalid Order ID");
}

// Get order details
$stmt = $conn->prepare("
    SELECT
        o.id,
        o.quantity,
        o.amount,
        o.payment_method,
        o.payment_status,
        o.order_status,
        o.delivery_address,
        o.created_at,
        o.tracking_status,
        o.delivery_lat,
        o.delivery_lng,
        o.estimated_delivery,
        b.title AS book_title,
        b.author AS book_author,
        u.name AS buyer_name
    FROM orders o
    LEFT JOIN books b ON o.book_id = b.id
    LEFT JOIN users u ON o.buyer_id = u.id
    WHERE o.id = ?
");

$stmt->bind_param("i", $order_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Order not found");
}

$order = $result->fetch_assoc();

$current_status = $order['tracking_status'] ?? $order['order_status'] ?? 'placed';

$status_list = [
    'placed' => 'Order Placed',
    'confirmed' => 'Confirmed',
    'packed' => 'Packed',
    'shipped' => 'Shipped',
    'out_for_delivery' => 'Out for Delivery',
    'delivered' => 'Delivered'
];

$status_order = array_keys($status_list);

$current_index = array_search($current_status, $status_order);

if ($current_index === false) {
    $current_index = 0;
}

require_once 'includes/header.php';
?>

<div class="container" style="max-width:900px; margin:40px auto;">

    <!-- Header -->
    <div style="
        background:linear-gradient(135deg,#6c47ff,#8e6cff);
        color:white;
        padding:25px;
        border-radius:15px;
        margin-bottom:25px;
    ">
        <h1 style="margin:0 0 8px;">
            📦 Track Your Order
        </h1>

        <p style="margin:0;">
            Order #<?= htmlspecialchars($order['id']) ?>
        </p>
    </div>


    <!-- Order Details -->
    <div style="
        background:white;
        padding:25px;
        border-radius:15px;
        box-shadow:0 3px 12px rgba(0,0,0,0.08);
        margin-bottom:25px;
    ">

        <h2 style="margin-top:0;">📚 Order Details</h2>

        <div style="
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:15px;
        ">

            <div style="background:#f7f7f7;padding:15px;border-radius:10px;">
                <small style="color:#777;">BOOK</small>
                <h3 style="margin:5px 0;">
                    <?= htmlspecialchars($order['book_title'] ?? 'Book') ?>
                </h3>

                <span style="color:#666;">
                    <?= htmlspecialchars($order['book_author'] ?? '') ?>
                </span>
            </div>


            <div style="background:#f7f7f7;padding:15px;border-radius:10px;">
                <small style="color:#777;">AMOUNT</small>
                <h3 style="margin:5px 0;color:#6c47ff;">
                    <?= formatPrice($order['amount']) ?>
                </h3>

                <span style="color:#666;">
                    Quantity: <?= htmlspecialchars($order['quantity']) ?>
                </span>
            </div>

        </div>

        <div style="
            margin-top:15px;
            background:#f1f8ff;
            padding:15px;
            border-radius:10px;
        ">
            📍
            <strong>Delivery Address:</strong><br>
            <?= htmlspecialchars($order['delivery_address']) ?>
        </div>

    </div>


    <!-- Tracking Timeline -->
    <div style="
        background:white;
        padding:25px;
        border-radius:15px;
        box-shadow:0 3px 12px rgba(0,0,0,0.08);
        margin-bottom:25px;
    ">

        <h2 style="margin-top:0;">🚚 Order Tracking</h2>

        <?php foreach ($status_list as $key => $label): ?>

            <?php
            $index = array_search($key, $status_order);

            if ($index <= $current_index) {
                $completed = true;
            } else {
                $completed = false;
            }
            ?>

            <div style="
                display:flex;
                align-items:center;
                margin:22px 0;
            ">

                <div style="
                    width:42px;
                    height:42px;
                    border-radius:50%;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    background:<?= $completed ? '#4CAF50' : '#ddd' ?>;
                    color:white;
                    font-weight:bold;
                    font-size:18px;
                ">
                    <?= $completed ? '✓' : '○' ?>
                </div>


                <div style="margin-left:15px;">

                    <div style="
                        font-size:17px;
                        font-weight:bold;
                        color:<?= $completed ? '#333' : '#999' ?>;
                    ">
                        <?= $label ?>
                    </div>

                    <?php if ($key === $current_status): ?>

                        <span style="
                            display:inline-block;
                            margin-top:5px;
                            background:#eee8ff;
                            color:#6c47ff;
                            padding:4px 10px;
                            border-radius:15px;
                            font-size:12px;
                            font-weight:bold;
                        ">
                            CURRENT STATUS
                        </span>

                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; ?>

    </div>


    <!-- Live Location -->
    <div style="
        background:white;
        padding:25px;
        border-radius:15px;
        box-shadow:0 3px 12px rgba(0,0,0,0.08);
        margin-bottom:25px;
    ">

        <h2 style="margin-top:0;">📍 Customer Delivery Tracking</h2>

        <?php if (
            !empty($order['delivery_lat']) &&
            !empty($order['delivery_lng'])
        ): ?>

            <div style="
                background:#e8f5e9;
                padding:15px;
                border-radius:10px;
                margin-bottom:15px;
            ">
                🟢 <strong>Location Available</strong>

                <p style="margin:8px 0 0;color:#555;">
                    Latitude:
                    <?= htmlspecialchars($order['delivery_lat']) ?><br>

                    Longitude:
                    <?= htmlspecialchars($order['delivery_lng']) ?>
                </p>
            </div>


            <!-- Google Maps -->
            <a
                href="https://www.google.com/maps?q=<?= urlencode($order['delivery_lat']) ?>,<?= urlencode($order['delivery_lng']) ?>"
                target="_blank"
                style="
                    display:inline-block;
                    background:#4285F4;
                    color:white;
                    padding:12px 20px;
                    border-radius:8px;
                    text-decoration:none;
                    font-weight:bold;
                "
            >
                🗺️ View Current Location
            </a>

        <?php else: ?>

            <div style="
                background:#fff3cd;
                color:#856404;
                padding:18px;
                border-radius:10px;
            ">
                📍 Delivery location is not available yet.
                <br>
                Please check again after the delivery location is updated.
            </div>

        <?php endif; ?>

    </div>


    <!-- Delivery Information -->
    <div style="
        background:white;
        padding:25px;
        border-radius:15px;
        box-shadow:0 3px 12px rgba(0,0,0,0.08);
    ">

        <h2 style="margin-top:0;">ℹ️ Delivery Information</h2>

        <p>
            <strong>Payment:</strong>
            <?= strtoupper(htmlspecialchars($order['payment_method'])) ?>
        </p>

        <p>
            <strong>Payment Status:</strong>
            <?= ucfirst(htmlspecialchars($order['payment_status'] ?? 'Pending')) ?>
        </p>

        <p>
            <strong>Order Date:</strong>
            <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?>
        </p>

        <?php if (!empty($order['estimated_delivery'])): ?>

            <p>
                <strong>Estimated Delivery:</strong>
                <?= date('d M Y, h:i A', strtotime($order['estimated_delivery'])) ?>
            </p>

        <?php endif; ?>

    </div>


    <!-- Back Button -->
    <div style="text-align:center;margin-top:25px;">

        <a
            href="index.php"
            style="
                display:inline-block;
                padding:12px 25px;
                background:#333;
                color:white;
                text-decoration:none;
                border-radius:8px;
            "
        >
            ← Back to Home
        </a>

    </div>

</div>


<!-- Auto Refresh -->
<script>
setTimeout(function () {
    location.reload();
}, 15000);
</script>


<?php require_once 'includes/footer.php'; ?>