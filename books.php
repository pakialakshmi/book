<?php
$page_title = "Browse Books";
require_once 'includes/header.php';

// Filters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$condition = isset($_GET['condition']) ? sanitize($_GET['condition']) : '';
$min_price = isset($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 9999;
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'newest';

// Build query
$where = "WHERE b.status = 'available'";
if ($search) $where .= " AND (b.title LIKE '%$search%' OR b.author LIKE '%$search%')";
if ($category_id) $where .= " AND b.category_id = $category_id";
if ($condition) $where .= " AND b.condition_type = '$condition'";
$where .= " AND b.price BETWEEN $min_price AND $max_price";

$order = match($sort) {
    'price_low' => 'b.price ASC',
    'price_high' => 'b.price DESC',
    'oldest' => 'b.created_at ASC',
    default => 'b.created_at DESC'
};

$books = $conn->query("
    SELECT b.*, u.name as seller_name, c.name as category_name 
    FROM books b 
    JOIN users u ON b.seller_id = u.id 
    LEFT JOIN categories c ON b.category_id = c.id
    $where ORDER BY $order
");

$categories = $conn->query("SELECT * FROM categories");
?>

<div class="container" style="margin-top:30px;">
    <div style="display:grid; grid-template-columns:250px 1fr; gap:30px;">
        
        <!-- Filters Sidebar -->
        <div>
            <div style="background:white; border-radius:12px; padding:20px; box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                <h3 style="margin-bottom:20px; font-weight:600;">🔍 Filters</h3>
                <form method="GET">
                    <?php if ($search): ?>
                        <input type="hidden" name="search" value="<?= $search ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category">
                            <option value="">All Categories</option>
                            <?php 
                            $categories->data_seek(0);
                            while ($cat = $categories->fetch_assoc()): ?>
                                <option value="<?= $cat['id'] ?>" <?= $category_id == $cat['id'] ? 'selected' : '' ?>>
                                    <?= $cat['icon'] ?> <?= $cat['name'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Condition</label>
                        <select name="condition">
                            <option value="">All Conditions</option>
                            <?php foreach (['Like New', 'Good', 'Fair', 'Poor'] as $c): ?>
                                <option value="<?= $c ?>" <?= $condition == $c ? 'selected' : '' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Price Range</label>
                        <div style="display:flex; gap:10px;">
                            <input type="number" name="min_price" placeholder="Min ₹" value="<?= $min_price ?: '' ?>" style="width:50%;">
                            <input type="number" name="max_price" placeholder="Max ₹" value="<?= $max_price < 9999 ? $max_price : '' ?>" style="width:50%;">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Sort By</label>
                        <select name="sort">
                            <option value="newest" <?= $sort=='newest'?'selected':'' ?>>Newest First</option>
                            <option value="price_low" <?= $sort=='price_low'?'selected':'' ?>>Price: Low to High</option>
                            <option value="price_high" <?= $sort=='price_high'?'selected':'' ?>>Price: High to Low</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-submit">Apply Filters</button>
                    <a href="books.php" style="display:block;text-align:center;margin-top:10px;color:#666;font-size:0.85rem;">Clear Filters</a>
                </form>
            </div>
        </div>

        <!-- Books Grid -->
        <div>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h2 style="font-size:1.3rem;">
                    <?= $search ? "Results for \"$search\"" : "All Books" ?>
                    <span style="color:#666; font-size:0.9rem; font-weight:400;">(<?= $books->num_rows ?> books)</span>
                </h2>
            </div>

            <?php if ($books->num_rows === 0): ?>
                <div style="text-align:center; padding:60px; background:white; border-radius:12px;">
                    <div style="font-size:4rem;">📭</div>
                    <h3 style="margin-top:15px;">No books found</h3>
                    <p style="color:#666;">Try different filters or search terms</p>
                    <a href="books.php" class="btn-cart" style="display:inline-block;margin-top:20px;">View All Books</a>
                </div>
            <?php else: ?>
                <div class="books-grid">
                    <?php while ($book = $books->fetch_assoc()): ?>
                        <a href="book-detail.php?id=<?= $book['id'] ?>" class="book-card">
                            <img src="<?= bookImageSrc($book['image'], $book['title'], $book['author']) ?>" 
                                 alt="<?= htmlspecialchars($book['title']) ?>"
                                 onerror="this.onerror=null;this.src='<?= SITE_URL ?>/assets/images/default-book.svg'">
                            <div class="book-card-body">
                                <div class="book-title"><?= htmlspecialchars($book['title']) ?></div>
                                <div class="book-author">by <?= htmlspecialchars($book['author']) ?></div>
                                <div class="book-author"><?= htmlspecialchars($book['category_name'] ?? '') ?></div>
                                <?php $r = getBookRatingStats($conn, $book['id']); ?>
                                <?php if ($r['total'] > 0): ?>
                                    <div style="margin:4px 0;"><?= renderStars($r['avg'], '0.8rem') ?> <span style="color:#666; font-size:0.78rem;">(<?= $r['total'] ?>)</span></div>
                                <?php endif; ?>
                                <div>
                                    <span class="book-price"><?= formatPrice($book['price']) ?></span>
                                    <?php if ($book['available_stock'] > 0): ?>
    <p style="color:green; font-weight:bold;">
        Available: <?= $book['available_stock'] ?> Books
    </p>
<?php else: ?>
    <p style="color:red; font-weight:bold;">
        ❌ Sold Out
    </p>
<?php endif; ?>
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
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
