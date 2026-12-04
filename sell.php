<?php
$page_title = "Sell a Book";
require_once 'includes/db.php';

if (!isLoggedIn()) redirect('login.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = sanitize($_POST['title']);
    $author = sanitize($_POST['author']);
    $category_id = (int)$_POST['category_id'];
    $price = (float)$_POST['price'];
    $original_price = (float)$_POST['original_price'];
    $total_stock = (int)$_POST['total_stock'];
    $sold_count = 0;
   
    $condition = sanitize($_POST['condition_type']);
    $description = sanitize($_POST['description']);
    $seller_id = $_SESSION['user_id'];

    $image = "default-book.png";

    // Upload Image
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if (in_array($ext, $allowed)) {

            $image = uniqid() . "." . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);

        } else {

            $error = "Only JPG, JPEG, PNG and WEBP files are allowed.";

        }
    }

    if (empty($error)) {

        $stmt = $conn->prepare("
            INSERT INTO books
            (
                title,
                author,
                category_id,
                price,
                original_price,
                condition_type,
                description,
                image,
                seller_id,
                total_stock,
                available_stock,
                sold_count
            )
            VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

     $stmt->bind_param(
    "ssiddssssiii",
    $title,
    $author,
    $category_id,
    $price,
    $original_price,
    $condition,
    $description,
    $image,
    $seller_id,
    $total_stock,
 $sold_count
);
        if ($stmt->execute()) {

            $_SESSION['success'] = "Book listed successfully!";
            header("Location: my-listings.php");
            exit();

        } else {

            $error = "Database Error : " . $stmt->error;

        }

        $stmt->close();
    }
}

$categories = $conn->query("SELECT * FROM categories");


require_once 'includes/header.php';
?>

<div class="form-container" style="max-width:600px; margin: 40px auto;">
    <div class="form-title">📤 Sell Your Book</div>
    
    <p style="text-align:center; color:#666; margin-bottom:25px; font-size:0.9rem;">List your book in minutes and earn money!</p>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>

   <form method="POST" enctype="multipart/form-data">


<div class="form-group">
    <label>Author Name *</label>
    <input type="text" name="author" placeholder="e.g. Thomas H. Cormen" required>
</div>
        <div class="form-group">
            <label>Category *</label>
            <select name="category_id" required>
                <option value="">Select Category</option>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?= $cat['id'] ?>"><?= $cat['icon'] ?> <?= $cat['name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
            <div class="form-group">
                <label>Your Price (₹) *</label>
                <input type="number" name="price" placeholder="e.g. 150" min="1" required>
            </div>
            <div class="form-group">
                <label>Original Price (₹)</label>
                <input type="number" name="original_price" placeholder="e.g. 500">
            </div>
        </div>
        <div class="form-group">
    <label>Total Stock *</label>
    <input type="number" name="total_stock" min="1" value="1" required>
</div>

        <div class="form-group">
            <label>Book Condition *</label>
            <select name="condition_type" required>
                <option value="Like New">Like New — Barely used</option>
                <option value="Good" selected>Good — Minor wear</option>
                <option value="Fair">Fair — Visible wear, all pages intact</option>
                <option value="Poor">Poor — Heavy wear but readable</option>
            </select>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" placeholder="Edition, any notes, highlights, missing pages, etc."></textarea>
        </div>
        <div class="form-group">
            <label>Book Cover Image</label>
            <input type="file" id="book-image" name="image" accept="image/*">
        </div>
        <button type="submit" class="btn-submit">🚀 List My Book</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
