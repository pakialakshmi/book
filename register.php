<?php
// register.php
$page_title = "Register";
require_once 'includes/db.php';

if (isLoggedIn()) redirect('index.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $role = sanitize($_POST['role']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = "Email already registered!";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $email, $hashed, $phone, $role);
            if ($stmt->execute()) {
                $_SESSION['success'] = "Account created! Please login.";
                redirect('login.php');
            } else {
                $error = "Registration failed! Try again.";
            }
        }
    }
}

require_once 'includes/header.php';
?>

<div class="form-container" style="max-width:550px;">
    <div class="form-title">📚 Join BookNest</div>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Your full name" required>
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="your@email.com" required>
        </div>
        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone" placeholder="+91 98765 43210">
        </div>
        <div class="form-group">
            <label>I want to</label>
            <select name="role">
                <option value="buyer">Buy Books</option>
                <option value="seller">Sell Books</option>
                <option value="seller">Both Buy & Sell</option>
            </select>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Min 6 characters" required>
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" placeholder="Repeat password" required>
        </div>
        <button type="submit" class="btn-submit">Create Account</button>
    </form>
    <div class="form-link">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
