<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_id'])) {
    $book_id = $_POST['book_id'];

    if (!isset($_SESSION['selected_books'])) {
        $_SESSION['selected_books'] = [];
    }

    if (isset($_SESSION['selected_books'][$book_id])) {
        $_SESSION['selected_books'][$book_id]['quantity']++;
    } else {
        $_SESSION['selected_books'][$book_id] = ['quantity' => 1];
    }
}
header('Location: books_sell.php');
exit;
?>
