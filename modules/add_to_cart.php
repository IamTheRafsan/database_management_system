<?php
session_start();
header('Content-Type: application/json');
include "../config/database.php"; // adjust the path

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['book_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$book_id = (int)$_POST['book_id'];
if ($book_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid book id']);
    exit;
}

// initialize cart structure
if (!isset($_SESSION['selected_books'])) {
    $_SESSION['selected_books'] = [];
}

// increment quantity, or add new
if (isset($_SESSION['selected_books'][$book_id])) {
    $_SESSION['selected_books'][$book_id]['quantity']++;
} else {
    $_SESSION['selected_books'][$book_id] = ['quantity' => 1];
}

// now fetch details for all items in cart
$cart_items = $_SESSION['selected_books'];
$book_ids = array_keys($cart_items);

if (empty($book_ids)) {
    echo json_encode(['success' => true, 'cart_count' => 0, 'total' => 0, 'items' => []]);
    exit;
}

$placeholders = [];
$bindVals = [];
foreach ($book_ids as $i => $bid) {
    $placeholders[] = ':id' . $i;
    $bindVals[$i] = $bid;
}
$in = implode(',', $placeholders);

$sql = "SELECT BookID, Title, Author, Price FROM Books WHERE BookID IN ($in)";
$stmt = oci_parse($conn, $sql);
foreach ($bindVals as $i => $val) {
    // bind by reference to the array storage
    oci_bind_by_name($stmt, ':id' . $i, $bindVals[$i]);
}
oci_execute($stmt);

$items = [];
$total = 0.0;
while ($row = oci_fetch_assoc($stmt)) {
    $id = $row['BOOKID'];
    $qty = $cart_items[$id]['quantity'] ?? 0;
    $price = (float)$row['PRICE'];
    $subtotal = $price * $qty;
    $items[] = [
        'bookid' => $id,
        'title' => $row['TITLE'],
        'author' => $row['AUTHOR'],
        'price' => $price,
        'quantity' => $qty,
        'subtotal' => $subtotal
    ];
    $total += $subtotal;
}
oci_free_statement($stmt);

// compute cart_count as total number of items (sum qty)
$cart_count = 0;
foreach ($cart_items as $it) $cart_count += $it['quantity'];

echo json_encode([
    'success' => true,
    'cart_count' => $cart_count,
    'total' => $total,
    'items' => $items
]);
