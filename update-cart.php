<?php
require_once 'includes/db.php';
 
if (!isLoggedIn()) {
    redirect('login.php');
}
 
$user_id = $_SESSION['user_id'];
$book_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$action = isset($_GET['action']) ? trim($_GET['action']) : '';
 
// Validate inputs
if ($book_id <= 0 || !in_array($action, ['plus', 'minus'])) {
    $_SESSION['error'] = "Invalid request!";
    header("Location: cart.php");
    exit();
}
 
// Check if book exists in cart
$check_stmt = $conn->prepare("SELECT quantity FROM cart WHERE user_id = ? AND book_id = ?");
$check_stmt->bind_param("ii", $user_id, $book_id);
$check_stmt->execute();
$result = $check_stmt->get_result();
$cart_item = $result->fetch_assoc();
$check_stmt->close();
 
if (!$cart_item) {
    $_SESSION['error'] = "Item not in cart!";
    header("Location: cart.php");
    exit();
}
 
if ($action == "plus") {

    // Get available stock
    $stockStmt = $conn->prepare("SELECT available_stock FROM books WHERE id = ?");
    $stockStmt->bind_param("i", $book_id);
    $stockStmt->execute();
    $stockResult = $stockStmt->get_result()->fetch_assoc();
    $stockStmt->close();

    if ($cart_item['quantity'] < $stockResult['available_stock']) {

        $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND book_id = ?");
        $stmt->bind_param("ii", $user_id, $book_id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Quantity updated!";
        } else {
            $_SESSION['error'] = "Failed to update cart!";
        }

        $stmt->close();

    } else {

        $_SESSION['error'] = "Only {$stockResult['available_stock']} books available.";

    }
}
elseif ($action == "minus") {
    // Check if quantity is more than 1
    if ($cart_item['quantity'] > 1) {
        // Decrease quantity
        $stmt = $conn->prepare("UPDATE cart SET quantity = quantity - 1 WHERE user_id = ? AND book_id = ?");
        $stmt->bind_param("ii", $user_id, $book_id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Quantity updated!";
        } else {
            $_SESSION['error'] = "Failed to update cart: " . $conn->error;
        }
        $stmt->close();
    } else {
        // Remove from cart if quantity is 1
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND book_id = ?");
        $stmt->bind_param("ii", $user_id, $book_id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Item removed from cart!";
        } else {
            $_SESSION['error'] = "Failed to remove item: " . $conn->error;
        }
        $stmt->close();
    }
}
 
header("Location: cart.php");
exit();
 