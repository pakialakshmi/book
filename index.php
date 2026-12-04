<?php
$page_title = "Buy & Sell Second Hand Books";
require_once 'includes/header.php';

// Fetch categories
$categories = $conn->query("SELECT * FROM categories");

// Fetch featured books
$featured_books = $conn->query("
    SELECT b.*, u.name as seller_name, c.name as category_name 
    FROM books b 
    JOIN users u ON b.seller_id = u.id 
    LEFT JOIN categories c ON b.category_id = c.id
    WHERE b.status = 'available' 
    ORDER BY b.created_at DESC 
    LIMIT 8
");

// Stats
$total_books = $conn->query("SELECT COUNT(*) as c FROM books WHERE status='available'")->fetch_assoc()['c'];
$total_users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$total_sold = $conn->query("SELECT COUNT(*) as c FROM orders WHERE payment_status='paid'")->fetch_assoc()['c'];
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>📚 Buy & Sell Second Hand Books</h1>
        <p>Find affordable books from students & readers near you. Save money, save trees!</p>
        <div class="hero-btns">
            <a href="books.php" class="btn-primary">Browse Books</a>
            <a href="sell.php" class="btn-secondary">Sell Your Books</a>
        </div>
        <div style="display:flex; gap:40px; justify-content:center; margin-top:40px;">
            <div><div style="font-size:2rem;font-weight:700;"><?= $total_books ?>+</div><div>Books Available</div></div>
            <div><div style="font-size:2rem;font-weight:700;"><?= $total_users ?>+</div><div>Happy Users</div></div>
            <div><div style="font-size:2rem;font-weight:700;"><?= $total_sold ?>+</div><div>Books Sold</div></div>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Browse by <span>Category</span></h2>
        <div class="categories-grid">
            <?php while ($cat = $categories->fetch_assoc()): ?>
                <a href="books.php?category=<?= $cat['id'] ?>" class="category-card">
                    <div class="icon"><?= $cat['icon'] ?></div>
                    <p><?= $cat['name'] ?></p>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Featured Books -->
<section class="section" style="background:white; padding: 60px 0;">
    <div class="container">
        <h2 class="section-title">Recently Listed <span>Books</span></h2>
        <div class="books-grid">
            <?php while ($book = $featured_books->fetch_assoc()): ?>
                <a href="book-detail.php?id=<?= $book['id'] ?>" class="book-card">
                    <img src="<?= bookImageSrc($book['image'], $book['title'], $book['author']) ?>" 
                         alt="<?= htmlspecialchars($book['title']) ?>"
                         onerror="this.onerror=null;this.src='<?= SITE_URL ?>/assets/images/default-book.svg'">
                    <div class="book-card-body">
                        <div class="book-title"><?= htmlspecialchars($book['title']) ?></div>
                        <div class="book-author">by <?= htmlspecialchars($book['author']) ?></div>
                        <div>
                            <span class="book-price"><?= formatPrice($book['price']) ?></span>
                            <?php if ($book['original_price']): ?>
                                <span class="book-original-price"><?= formatPrice($book['original_price']) ?></span>
                            <?php endif; ?>
                        </div>
                        <?php
                        $cond_class = [
                            'Like New' => 'condition-like-new',
                            'Good' => 'condition-good',
                            'Fair' => 'condition-fair',
                            'Poor' => 'condition-poor'
                        ][$book['condition_type']] ?? 'condition-good';
                        ?>
                        <span class="book-condition <?= $cond_class ?>"><?= $book['condition_type'] ?></span>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
        <div style="text-align:center; margin-top:30px;">
            <a href="books.php" class="btn-cart">View All Books</a>
        </div>
    </div>
</section>

<!-- Why BookNest -->
<section class="section">
    <div class="container">
        <h2 class="section-title" style="text-align:center;">Why Choose <span>BookNest?</span></h2>
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:25px; margin-top:30px;">
            <?php 
            $features = [
                ['💰', 'Save Up to 70%', 'Get quality books at a fraction of original price'],
                ['🤖', 'AI Recommendations', 'Our BookBot suggests the best books for you'],
                ['🔐', 'Secure Payments', 'Powered by Razorpay — 100% safe transactions'],
                ['📦', 'Easy Selling', 'List your books in minutes and earn money'],
                ['⭐', 'Quality Checked', 'Condition ratings ensure you know what you buy'],
                ['🌍', 'Eco Friendly', 'Give books a second life and save the planet']
            ];
            foreach ($features as $f): ?>
            <div style="background:white; padding:25px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.08); text-align:center;">
                <div style="font-size:2.5rem; margin-bottom:12px;"><?= $f[0] ?></div>
                <h3 style="margin-bottom:8px;"><?= $f[1] ?></h3>
                <p style="color:#666; font-size:0.9rem;"><?= $f[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
