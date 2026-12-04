<?php
// wishlist.php
$page_title = "My Wishlist";
require_once 'includes/db.php';
if (!isLoggedIn()) redirect('login.php');

$user_id = $_SESSION['user_id'];

// Remove from wishlist
if (isset($_GET['remove'])) {
    $book_id = (int)$_GET['remove'];
    $conn->query("DELETE FROM wishlist WHERE user_id=$user_id AND book_id=$book_id");
    $_SESSION['success'] = "Removed from wishlist!";
    header("Location: wishlist.php");
    exit();
}

// Move to cart
if (isset($_GET['move_to_cart'])) {
    $book_id = (int)$_GET['move_to_cart'];
    $exists = $conn->query("SELECT id FROM cart WHERE user_id=$user_id AND book_id=$book_id")->num_rows;
    if (!$exists) {
        $conn->query("INSERT INTO cart (user_id, book_id) VALUES ($user_id, $book_id)");
    }
    $conn->query("DELETE FROM wishlist WHERE user_id=$user_id AND book_id=$book_id");
    $_SESSION['success'] = "Moved to cart!";
    header("Location: wishlist.php");
    exit();
}

$wishlist_items = $conn->query("
    SELECT w.id as wishlist_id, b.*, u.name as seller_name
    FROM wishlist w
    JOIN books b ON w.book_id = b.id
    JOIN users u ON b.seller_id = u.id
    WHERE w.user_id = $user_id
    ORDER BY w.added_at DESC
");

require_once 'includes/header.php';
?>

<div class="container" style="margin-top:30px;">
    <h1 style="font-size:1.8rem; margin-bottom:25px;">❤️ My Wishlist 
        <span style="font-size:1rem; color:#666; font-weight:400;">(<?= $wishlist_items->num_rows ?> items)</span>
    </h1>

    <?php if ($wishlist_items->num_rows === 0): ?>
        <div style="text-align:center; padding:80px; background:white; border-radius:12px;">
            <div style="font-size:4rem;">❤️</div>
            <h3 style="margin-top:15px;">Your wishlist is empty!</h3>
            <p style="color:#666; margin-top:8px;">Save books you love for later</p>
            <a href="books.php" class="btn-cart" style="display:inline-block; margin-top:20px;">Browse Books</a>
        </div>
    <?php else: ?>
        <div class="books-grid">
            <?php while ($item = $wishlist_items->fetch_assoc()): ?>
                <div class="book-card" style="position:relative; text-decoration:none;">
                    <a href="book-detail.php?id=<?= $item['id'] ?>" style="text-decoration:none; color:inherit;">
                        <img src="<?= bookImageSrc($item['image'], $item['title'], $item['author']) ?>" 
                             alt="<?= htmlspecialchars($item['title']) ?>"
                             onerror="this.onerror=null;this.src='<?= SITE_URL ?>/assets/images/default-book.svg'">
                        <div class="book-card-body">
                            <div class="book-title"><?= htmlspecialchars($item['title']) ?></div>
                            <div class="book-author">by <?= htmlspecialchars($item['author']) ?></div>
                            <div>
                                <span class="book-price"><?= formatPrice($item['price']) ?></span>
                                <?php if ($item['original_price']): ?>
                                    <span class="book-original-price"><?= formatPrice($item['original_price']) ?></span>
                                <?php endif; ?>
                            </div>
                            <?php
                            $cond_class = [
                                'Like New' => 'condition-like-new',
                                'Good' => 'condition-good',
                                'Fair' => 'condition-fair',
                                'Poor' => 'condition-poor'
                            ][$item['condition_type']] ?? 'condition-good';
                            ?>
                            <span class="book-condition <?= $cond_class ?>"><?= $item['condition_type'] ?></span>
                            <?php if ($item['status'] !== 'available'): ?>
                                <div style="margin-top:8px;">
                                    <span class="badge badge-danger">Sold Out</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </a>
                    <div style="display:flex; gap:8px; padding:0 15px 15px;">
                        <?php if ($item['status'] === 'available'): ?>
                            <a href="wishlist.php?move_to_cart=<?= $item['id'] ?>" 
                               style="flex:1; background:#6c47ff; color:white; text-align:center; padding:8px; border-radius:8px; text-decoration:none; font-size:0.85rem;">
                                🛒 Add to Cart
                            </a>
                        <?php endif; ?>
                        <a href="wishlist.php?remove=<?= $item['id'] ?>" 
                           class="confirm-delete"
                           style="background:#f8d7da; color:#dc3545; text-align:center; padding:8px 12px; border-radius:8px; text-decoration:none; font-size:0.85rem;">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
