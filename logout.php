<?php
// logout.php
require_once 'includes/db.php';
session_destroy();
header("Location: " . SITE_URL . "/login.php");
exit();
?>
