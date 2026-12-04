<?php
session_start();
require_once 'includes/db.php';

$page_title = "Forgot Password";

$message = "";
$error = "";

if (isset($_POST['reset'])) {

    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if ($password != $confirm_password) {
        $error = "Passwords do not match!";
    } else {

        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

        if (mysqli_num_rows($check) > 0) {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            mysqli_query($conn, "UPDATE users
                                SET password='$hashedPassword'
                                WHERE email='$email'");

            $message = "Password updated successfully.";

        } else {

            $error = "Email not found.";

        }

    }
}

include 'includes/header.php';
?>

<div class="container" style="max-width:500px;margin:40px auto;">

    <h2>Forgot Password</h2>

    <?php if($message){ ?>
        <div class="alert alert-success">
            <?= $message; ?>
        </div>
    <?php } ?>

    <?php if($error){ ?>
        <div class="alert alert-error">
            <?= $error; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <label>Email</label>

        <input type="email"
               name="email"
               required
               class="form-control">

        <br>

        <label>New Password</label>

        <input type="password"
               name="password"
               required
               class="form-control">

        <br>

        <label>Confirm Password</label>

        <input type="password"
               name="confirm_password"
               required
               class="form-control">

        <br>

        <button type="submit"
                name="reset"
                class="btn btn-primary">
            Reset Password
        </button>

    </form>

    <br>

    <a href="login.php">← Back to Login</a>

</div>

<?php include 'includes/footer.php'; ?>