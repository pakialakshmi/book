<?php
// my-orders.php
$page_title = "My Orders";

require_once 'includes/db.php';

if (!isLoggedIn()) {
    redirect('login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get customer orders
$orders = $conn->query("
    SELECT
        o.*,
        b.title,
        b.image,
        b.author,
        u.name AS seller_name
    FROM orders o
    JOIN books b ON o.book_id = b.id
    JOIN users u ON o.seller_id = u.id
    WHERE o.buyer_id = $user_id
    ORDER BY o.created_at DESC
");

require_once 'includes/header.php';
?>

<div class="container" style="margin-top:30px; padding-bottom:40px;">

    <h1 style="
        font-size:1.8rem;
        margin-bottom:25px;
    ">
        📦 My Orders
    </h1>


    <?php if ($orders->num_rows === 0): ?>

        <div style="
            text-align:center;
            padding:80px;
            background:white;
            border-radius:12px;
        ">

            <div style="font-size:4rem;">
                📦
            </div>

            <h3 style="margin-top:15px;">
                No orders yet!
            </h3>

            <a
                href="books.php"
                class="btn-cart"
                style="
                    display:inline-block;
                    margin-top:20px;
                "
            >
                Browse Books
            </a>

        </div>


    <?php else: ?>


        <?php while ($order = $orders->fetch_assoc()): ?>

            <?php

            // Tracking status
            $tracking_status =
                !empty($order['tracking_status'])
                ? $order['tracking_status']
                : ($order['order_status'] ?? 'placed');


            $status_colors = [

                'placed' => '#856404',
                'confirmed' => '#004085',
                'packed' => '#5a3e85',
                'shipped' => '#5a3e85',
                'out_for_delivery' => '#c2410c',
                'delivered' => '#155724',
                'cancelled' => '#721c24'

            ];


            $status_bg = [

                'placed' => '#fff3cd',
                'confirmed' => '#cce5ff',
                'packed' => '#e8d5ff',
                'shipped' => '#e8d5ff',
                'out_for_delivery' => '#ffedd5',
                'delivered' => '#d4edda',
                'cancelled' => '#f8d7da'

            ];


            $color =
                $status_colors[$tracking_status]
                ?? '#333';


            $bg =
                $status_bg[$tracking_status]
                ?? '#f8f9fa';


            $status_text =
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $tracking_status
                    )
                );

            ?>


            <!-- ORDER CARD -->

            <div style="
                background:white;
                border-radius:12px;
                padding:20px;
                margin-bottom:18px;
                box-shadow:0 4px 20px rgba(0,0,0,0.08);
                display:flex;
                gap:20px;
                align-items:center;
                flex-wrap:wrap;
            ">


                <!-- BOOK IMAGE -->

                <img
                    src="<?= bookImageSrc(
                        $order['image'],
                        $order['title'],
                        $order['author']
                    ) ?>"

                    onerror="
                        this.onerror=null;
                        this.src='<?= SITE_URL ?>/assets/images/default-book.svg'
                    "

                    style="
                        width:70px;
                        height:90px;
                        object-fit:cover;
                        border-radius:8px;
                    "
                >


                <!-- ORDER DETAILS -->

                <div style="
                    flex:1;
                    min-width:200px;
                ">

                    <div style="
                        font-weight:600;
                        font-size:1.05rem;
                    ">
                        <?= htmlspecialchars(
                            $order['title']
                        ) ?>
                    </div>


                    <div style="
                        color:#666;
                        font-size:0.85rem;
                        margin-top:3px;
                    ">
                        by
                        <?= htmlspecialchars(
                            $order['author']
                        ) ?>
                    </div>


                    <div style="
                        color:#666;
                        font-size:0.8rem;
                        margin-top:3px;
                    ">
                        Seller:
                        <?= htmlspecialchars(
                            $order['seller_name']
                        ) ?>
                    </div>


                    <div style="
                        font-size:0.8rem;
                        color:#999;
                        margin-top:6px;
                    ">
                        Order #<?= $order['id'] ?>

                        • 

                        <?= date(
                            'd M Y',
                            strtotime(
                                $order['created_at']
                            )
                        ) ?>
                    </div>


                    <?php if (!empty($order['payment_id'])): ?>

                        <div style="
                            font-size:0.75rem;
                            color:#999;
                            margin-top:3px;
                        ">
                            Payment ID:
                            <?= htmlspecialchars(
                                $order['payment_id']
                            ) ?>
                        </div>

                    <?php endif; ?>


                </div>


                <!-- PRICE + STATUS -->

                <div style="
                    text-align:right;
                    min-width:160px;
                ">


                    <div style="
                        font-weight:700;
                        color:#6c47ff;
                        font-size:1.1rem;
                    ">
                        <?= formatPrice(
                            $order['amount']
                        ) ?>
                    </div>


                    <!-- STATUS -->

                    <span style="
                        background:<?= $bg ?>;
                        color:<?= $color ?>;
                        padding:5px 12px;
                        border-radius:20px;
                        font-size:0.8rem;
                        display:inline-block;
                        margin-top:7px;
                    ">
                        <?= htmlspecialchars(
                            $status_text
                        ) ?>
                    </span>


                    <!-- TRACK ORDER BUTTON -->

                    <div style="
                        margin-top:12px;
                    ">

                        <a
                            href="track-order.php?id=<?= $order['id'] ?>"
                            style="
                                display:inline-block;
                                background:#6c47ff;
                                color:white;
                                padding:9px 16px;
                                border-radius:7px;
                                text-decoration:none;
                                font-size:0.85rem;
                                font-weight:bold;
                            "
                        >
                            📍 Track Our Order
                        </a>

                    </div>


                </div>


            </div>


        <?php endwhile; ?>


    <?php endif; ?>

</div>


<?php require_once 'includes/footer.php'; ?>