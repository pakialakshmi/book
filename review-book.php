<?php
// review-book.php

require_once 'includes/db.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = "Please login first.";
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user_id = $_SESSION['user_id'];
    $book_id = (int)$_POST['book_id'];
    $rating  = isset($_POST['rating']) ? (int)$_POST['rating'] : 5;
    $comment = trim($_POST['review']);

    if (empty($comment)) {
        $_SESSION['error'] = "Please write your review.";
        header("Location: book-detail.php?id=".$book_id);
        exit();
    }

    if ($rating < 1 || $rating > 5) {
        $rating = 5;
    }

    // Check existing review
    $check = $conn->prepare("SELECT id FROM reviews WHERE user_id=? AND book_id=?");
    $check->bind_param("ii", $user_id, $book_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {

        // Update review
        $stmt = $conn->prepare("UPDATE reviews SET rating=?, comment=? WHERE user_id=? AND book_id=?");
        $stmt->bind_param("isii", $rating, $comment, $user_id, $book_id);

        $_SESSION['success'] = "Review updated successfully.";

    } else {

        // Insert review
        $stmt = $conn->prepare("INSERT INTO reviews (book_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $book_id, $user_id, $rating, $comment);

        $_SESSION['success'] = "Review submitted successfully.";

    }

    if ($stmt->execute()) {
        header("Location: book-detail.php?id=".$book_id);
        exit();
    } else {
        $_SESSION['error'] = "Something went wrong.";
        header("Location: book-detail.php?id=".$book_id);
        exit();
    }
}

header("Location: books.php");
exit();