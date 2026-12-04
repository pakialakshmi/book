<?php
// my-listings.php
$page_title = "My Listings";
require_once 'includes/db.php';
if (!isLoggedIn()) redirect('login.php');

$user_id = $_SESSION['user_id'];

// Delete book
if (isset($_GET['delete'])) {
    $book_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM books WHERE id=$book_id AND seller_id=$user_id");
    $_SESSION['success'] = "Book removed!";
    header("Location: my-listings.php");
    exit();
}

$books = $conn->query("
    SELECT b.*, c.name as category_name FROM books b
    LEFT JOIN categories c ON b.category_id = c.id
    WHERE b.seller_id = $user_id
    ORDER BY b.created_at DESC
");

require_once 'includes/header.php';
?>

<div class="container" style="margin-top:30px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <h1 style="font-size:1.8rem;">📋 My Listings</h1>
        <a href="sell.php" class="btn-cart">+ Add New Book</a>
    </div>

    <?php if ($books->num_rows === 0): ?>
        <div style="text-align:center; padding:80px; background:white; border-radius:12px;">
            <div style="font-size:4rem;">📚</div>
            <h3 style="margin-top:15px;">No books listed yet!</h3>
            <a href="sell.php" class="btn-cart" style="display:inline-block; margin-top:20px;">List Your First Book</a>
        </div>
    <?php else: ?>
        <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.08);">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Condition</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($book = $books->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div style="display:flex; gap:10px; align-items:center;">
                                    <img src="<?= bookImageSrc($book['image'], $book['title'], $book['author']) ?>" 
                                         onerror="this.onerror=null;this.src='<?= SITE_URL ?>/assets/images/default-book.svg'"
                                         style="width:40px; height:52px; object-fit:cover; border-radius:4px;">
                                    <div>
                                        <div style="font-weight:500;"><?= htmlspecialchars($book['title']) ?></div>
                                        <div style="color:#666; font-size:0.8rem;"><?= htmlspecialchars($book['author']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($book['category_name'] ?? '-') ?></td>
                            <td style="font-weight:700; color:#6c47ff;"><?= formatPrice($book['price']) ?></td>
                            <td><?= $book['condition_type'] ?></td>
                            <td>
                                <?php
                                $badge = [
                                    'available' => 'badge-success',
                                    'sold' => 'badge-danger',
                                    'pending' => 'badge-warning'
                                ][$book['status']] ?? '';
                                ?>
                                <span class="badge <?= $badge ?>"><?= ucfirst($book['status']) ?></span>
                            </td>
                            <td><?= date('d M Y', strtotime($book['created_at'])) ?></td>
                            <td>
                                <a href="book-detail.php?id=<?= $book['id'] ?>" style="color:#6c47ff; margin-right:10px;">View</a>
                                <a href="my-listings.php?delete=<?= $book['id'] ?>" 
                                   class="confirm-delete" style="color:#dc3545;">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
