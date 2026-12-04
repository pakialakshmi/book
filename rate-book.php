<?php
require_once 'includes/db.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $book_id = (int)$_POST['book_id'];
    $rating  = (int)$_POST['rating'];
    $user_id = $_SESSION['user_id'];

    if ($rating < 1 || $rating > 5) {
        $_SESSION['error'] = "Invalid rating!";
        header("Location: book-detail.php?id=".$book_id);
        exit;
    }

    // Check if already rated
    $stmt = $conn->prepare("SELECT id FROM ratings WHERE user_id=? AND book_id=?");
    $stmt->bind_param("ii", $user_id, $book_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE ratings SET rating=? WHERE user_id=? AND book_id=?");
        $stmt->bind_param("iii", $rating, $user_id, $book_id);
    } else {
        $stmt = $conn->prepare("INSERT INTO ratings(user_id, book_id, rating) VALUES(?,?,?)");
        $stmt->bind_param("iii", $user_id, $book_id, $rating);
    }

    $stmt->execute();

    $_SESSION['success'] = "Thank you for rating this book!";
    header("Location: book-detail.php?id=".$book_id);
    exit;
}
?>