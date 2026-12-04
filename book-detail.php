<?php
$page_title = "Book Detail";
require_once 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$book = $conn->query("
    SELECT b.*, u.name as seller_name, u.email as seller_email, u.phone as seller_phone, c.name as category_name
    FROM books b 
    JOIN users u ON b.seller_id = u.id
    LEFT JOIN categories c ON b.category_id = c.id
    WHERE b.id = $id
")->fetch_assoc();

if (!$book) { redirect('books.php'); }

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    if (!isLoggedIn()) { redirect('login.php'); }
    $user_id = $_SESSION['user_id'];
    // Check already in cart
    $exists = $conn->query("SELECT id FROM cart WHERE user_id=$user_id AND book_id=$id")->num_rows;
    if (!$exists) {
        $conn->query("INSERT INTO cart (user_id, book_id) VALUES ($user_id, $id)");
        $_SESSION['success'] = "Book added to cart!";
    } else {
        $_SESSION['error'] = "Already in cart!";
    }
    header("Location: book-detail.php?id=$id");
    exit();
}

// Handle Wishlist
if (isset($_POST['add_wishlist'])) {
    if (!isLoggedIn()) { redirect('login.php'); }
    $user_id = $_SESSION['user_id'];
    $exists = $conn->query("SELECT id FROM wishlist WHERE user_id=$user_id AND book_id=$id")->num_rows;
    if (!$exists) {
        $conn->query("INSERT INTO wishlist (user_id, book_id) VALUES ($user_id, $id)");
        $_SESSION['success'] = "Added to wishlist!";
    }
    header("Location: book-detail.php?id=$id");
    exit();
}

// Handle Review Submission
if (isset($_POST['submit_review'])) {
    if (!isLoggedIn()) { redirect('login.php'); }
    $user_id = $_SESSION['user_id'];
    $rating = (int)$_POST['rating'];
    $comment = sanitize($_POST['comment']);
    if ($rating >= 1 && $rating <= 5) {
        $stmt = $conn->prepare("INSERT INTO reviews (book_id, user_id, rating, comment) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment)");
        $stmt->bind_param("iiis", $id, $user_id, $rating, $comment);
        $stmt->execute();
        $_SESSION['success'] = "Review submitted!";
    }
    header("Location: book-detail.php?id=$id#reviews");
    exit();
}

// Fetch reviews
$rating_stats = getBookRatingStats($conn, $id);
$reviews = $conn->query("
    SELECT r.*, u.name as reviewer_name 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.book_id = $id 
    ORDER BY r.created_at DESC
");
$user_review = null;
if (isLoggedIn()) {
    $user_review = $conn->query("SELECT * FROM reviews WHERE book_id = $id AND user_id = {$_SESSION['user_id']}")->fetch_assoc();
}

// Related books
$related = $conn->query("
    SELECT * FROM books 
    WHERE category_id = {$book['category_id']} AND id != $id AND status = 'available' 
    LIMIT 4
");

$savings = $book['original_price'] ? $book['original_price'] - $book['price'] : 0;
$savings_pct = $book['original_price'] ? round(($savings / $book['original_price']) * 100) : 0;
?>

<div class="container">
    <div class="book-detail">
        <!-- Book Image -->
        <div>
            <img src="<?= bookImageSrc($book['image'], $book['title'], $book['author']) ?>" 
                 alt="<?= htmlspecialchars($book['title']) ?>"
                 onerror="this.onerror=null;this.src='<?= SITE_URL ?>/assets/images/default-book.svg'"
                 style="width:100%; border-radius:12px; box-shadow:0 8px 30px rgba(0,0,0,0.15);">
            <?php if ($savings_pct > 0): ?>
                <div style="background:#28a745; color:white; text-align:center; padding:10px; border-radius:8px; margin-top:15px; font-weight:600;">
                    🎉 You save <?= formatPrice($savings) ?> (<?= $savings_pct ?>% off)!
                </div>
            <?php endif; ?>
        </div>

        <!-- Book Info -->
        <div class="book-detail-info">
            <div style="color:#666; font-size:0.85rem;"><?= htmlspecialchars($book['category_name'] ?? 'General') ?></div>
            <h1><?= htmlspecialchars($book['title']) ?></h1>
            <p style="color:#666; font-size:1rem;">by <strong><?= htmlspecialchars($book['author']) ?></strong></p>

            <?php if ($rating_stats['total'] > 0): ?>
                <div style="display:flex; align-items:center; gap:8px; margin:8px 0;">
                    <?= renderStars($rating_stats['avg']) ?>
                    <span style="font-weight:600; color:#333;"><?= $rating_stats['avg'] ?></span>
                    <span style="color:#666; font-size:0.85rem;">(<?= $rating_stats['total'] ?> review<?= $rating_stats['total'] != 1 ? 's' : '' ?>)</span>
                </div>
            <?php else: ?>
                <div style="color:#999; font-size:0.85rem; margin:8px 0;">No reviews yet</div>
            <?php endif; ?>

            <div class="book-detail-price">
                <?= formatPrice($book['price']) ?>
                <?php if ($book['original_price']): ?>
                    <span style="font-size:1rem; text-decoration:line-through; color:#999; font-weight:400;">
                        <?= formatPrice($book['original_price']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="detail-meta">
                <div class="meta-item">
                    <div class="meta-label">Condition</div>
                    <div class="meta-value"><?= $book['condition_type'] ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Status</div>
                    <div class="meta-value" style="color:<?= $book['status']=='available'?'#28a745':'#dc3545' ?>">
                        <?= ucfirst($book['status']) ?>
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Seller</div>
                    <div class="meta-value"><?= htmlspecialchars($book['seller_name']) ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Listed On</div>
                    <div class="meta-value"><?= date('d M Y', strtotime($book['created_at'])) ?></div>
                </div>
            </div>

            <?php if ($book['description']): ?>
                <div style="background:#f8f9fa; padding:15px; border-radius:8px; margin:15px 0;">
                    <strong>Description:</strong>
                    <p style="margin-top:8px; color:#555; font-size:0.9rem;"><?= nl2br(htmlspecialchars($book['description'])) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($book['status'] === 'available'): ?>
                <?php if (isLoggedIn() && $_SESSION['user_id'] != $book['seller_id']): ?>
                    <form method="POST" style="display:inline;">
                        <button type="submit" name="add_to_cart" class="btn-cart">
                            🛒 Add to Cart
                        </button>
                    </form>
                    <form method="POST" style="display:inline;">
                        <button type="submit" name="add_wishlist" class="btn-wishlist">❤️ Wishlist</button>
                    </form>
                    <div style="margin-top:15px; padding:15px; background:#fff3cd; border-radius:8px;">
                        <strong>📞 Contact Seller:</strong>
                        <p style="font-size:0.85rem; margin-top:5px;"><?= $book['seller_phone'] ?? 'Contact via email' ?></p>
                        <p style="font-size:0.85rem;"><?= $book['seller_email'] ?></p>
                    </div>
                <?php elseif (!isLoggedIn()): ?>
                    <a href="login.php" class="btn-cart">Login to Buy</a>
                <?php else: ?>
                    <div style="background:#e8f5e9; padding:15px; border-radius:8px; color:#2e7d32;">
                        ✅ This is your listing
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div style="background:#f8d7da; padding:15px; border-radius:8px; color:#721c24;">
                    ❌ This book has been sold
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php if(isLoggedIn()): ?>

<h3>⭐ Rate & Review</h3>

<form action="review-book.php" method="POST">

    <input type="hidden" name="book_id" value="<?= $book['id'] ?>">

    <label>Rating</label>
    <select name="rating" required>
        <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
        <option value="4">⭐⭐⭐⭐ Very Good</option>
        <option value="3">⭐⭐⭐ Good</option>
        <option value="2">⭐⭐ Fair</option>
        <option value="1">⭐ Poor</option>
    </select>

    <br><br>

    <textarea
        name="review"
        rows="4"
        style="width:100%;"
        placeholder="Write your review..."
        required></textarea>

    <br><br>

    <button type="submit" class="btn-cart">
        Submit Review
    </button>

</form>

<?php endif; ?>
    <!-- Related Books -->
    <?php if ($related->num_rows > 0): ?>
    <section class="section">
        <h2 class="section-title">Related <span>Books</span></h2>
        <div class="books-grid">
            <?php while ($rb = $related->fetch_assoc()): ?>
                <a href="book-detail.php?id=<?= $rb['id'] ?>" class="book-card">
                    <img src="<?= bookImageSrc($rb['image'], $rb['title'], $rb['author']) ?>" 
                         onerror="this.onerror=null;this.src='<?= SITE_URL ?>/assets/images/default-book.svg'"
                         alt="<?= htmlspecialchars($rb['title']) ?>">
                    <div class="book-card-body">
                        <div class="book-title"><?= htmlspecialchars($rb['title']) ?></div>
                        <div class="book-author">by <?= htmlspecialchars($rb['author']) ?></div>
                        <span class="book-price"><?= formatPrice($rb['price']) ?></span>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Reviews Section -->
    <section class="section" id="reviews">
        <h2 class="section-title">Customer <span>Reviews</span></h2>

        <?php if (isLoggedIn() && $_SESSION['user_id'] != $book['seller_id']): ?>
            <div style="background:white; border-radius:12px; padding:25px; box-shadow:0 4px 20px rgba(0,0,0,0.08); margin-bottom:25px;">
                <h3 style="margin-bottom:15px; font-size:1.05rem;">
                    <?= $user_review ? 'Update Your Review' : 'Write a Review' ?>
                </h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Your Rating</label>
                        <div class="star-input" style="font-size:1.8rem; color:#ddd; cursor:pointer;">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="<?= ($user_review && $user_review['rating'] >= $i) ? 'fas' : 'far' ?> fa-star star-option" 
                                   data-value="<?= $i ?>" style="cursor:pointer; margin-right:4px;"></i>
                            <?php endfor; ?>
                        </div>
                        <input type="hidden" name="rating" id="rating-input" value="<?= $user_review['rating'] ?? 0 ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Your Review (optional)</label>
                        <textarea name="comment" placeholder="Share your experience with this book/seller..."><?= htmlspecialchars($user_review['comment'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" name="submit_review" class="btn-submit" style="width:auto; padding:10px 28px;">
                        <?= $user_review ? 'Update Review' : 'Submit Review' ?>
                    </button>
                </form>
            </div>
            <script>
                document.querySelectorAll('.star-option').forEach(star => {
                    star.addEventListener('click', function() {
                        const val = this.dataset.value;
                        document.getElementById('rating-input').value = val;
                        document.querySelectorAll('.star-option').forEach(s => {
                            s.className = s.dataset.value <= val ? 'fas fa-star star-option' : 'far fa-star star-option';
                        });
                    });
                });
            </script>
        <?php elseif (!isLoggedIn()): ?>
            <div style="background:#fff3cd; padding:15px; border-radius:8px; margin-bottom:25px; font-size:0.9rem;">
                <a href="login.php" style="color:#6c47ff; font-weight:600;">Login</a> to write a review
            </div>
        <?php endif; ?>

        <?php if ($reviews->num_rows === 0): ?>
            <div style="text-align:center; padding:40px; background:white; border-radius:12px; color:#666;">
                No reviews yet. Be the first to review this book!
            </div>
        <?php else: ?>
            <div style="display:flex; flex-direction:column; gap:15px;">
                <?php while ($rev = $reviews->fetch_assoc()): ?>
                    <div style="background:white; border-radius:12px; padding:18px 20px; box-shadow:0 4px 20px rgba(0,0,0,0.06);">
                        <div style="display:flex; justify-content:space-between; align-items:start;">
                            <div>
                                <div style="font-weight:600; font-size:0.9rem;"><?= htmlspecialchars($rev['reviewer_name']) ?></div>
                                <?= renderStars($rev['rating'], '0.85rem') ?>
                            </div>
                            <span style="color:#999; font-size:0.78rem;"><?= date('d M Y', strtotime($rev['created_at'])) ?></span>
                        </div>
                        <?php if ($rev['comment']): ?>
                            <p style="margin-top:10px; color:#555; font-size:0.88rem; line-height:1.5;"><?= nl2br(htmlspecialchars($rev['comment'])) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
        <?php if(isLoggedIn()): ?>
<form action="review-book.php" method="POST">
    <input type="hidden" name="book_id" value="<?= $book['id'] ?>">

    <textarea name="review" class="form-control"
        placeholder="Write your review..." required></textarea>

    <br>

    <button type="submit" class="btn-cart">
        💬 Submit Review
    </button>
</form>
<?php endif; ?>
    </section>
</div>

<?php require_once 'includes/footer.php'; ?>
