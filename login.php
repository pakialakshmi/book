<?php
// login.php
$page_title = "Login";
require_once 'includes/db.php';

if (isLoggedIn()) redirect('index.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['profile_image'] = $user['profile_image'];
        $_SESSION['success'] = "Welcome back, " . $user['name'] . "!";
        redirect('index.php');
    } else {
        $error = "Invalid email or password!";
    }
}

require_once 'includes/header.php';
?>

<div class="form-container">
    <div class="form-title">👋 Welcome Back!</div>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
    <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter your email" required>
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>
    </div>

    <div style="text-align:right; margin-bottom:15px;">
        <a href="<?= SITE_URL ?>/forgot-password.php">Forgot Password?</a>
    </div>

    <button type="submit" class="btn-submit">Login to BookNest</button>
</form>

<div class="form-link">
    Don't have an account?
    <a href="register.php">Register here</a>
</div>
  
</div>

<?php require_once 'includes/footer.php'; ?>
