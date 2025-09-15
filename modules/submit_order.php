<?php
session_start();
include '../config/database.php';

// Read cart from cookie
$cart_items = isset($_COOKIE['cart']) ? json_decode($_COOKIE['cart'], true) : [];
if(empty($cart_items)) {
    die("Cart is empty!");
}

// Get customer info from POST
$customer_name = $_POST['customer_name'] ?? '';
$customer_email = $_POST['customer_email'] ?? '';
$customer_phone = $_POST['customer_phone'] ?? '';
$customer_address = $_POST['customer_address'] ?? '';
$payment_id = $_POST['payment_id'] ?? null;

if (!$customer_name || !$customer_email || !$payment_id) {
    die("Missing required customer info or payment method.");
}

// Calculate total
$total = 0.0;
foreach ($cart_items as $book) {
    $total += $book['price'] * $book['quantity'];
}

// --- 1. Insert Customer ---
$sql_next_cust = "SELECT NVL(MAX(CustomerID),0)+1 AS next_id FROM Customer";
$stmt_next_cust = oci_parse($conn, $sql_next_cust);
oci_execute($stmt_next_cust);
$row = oci_fetch_assoc($stmt_next_cust);
$customer_id = $row['NEXT_ID'];
oci_free_statement($stmt_next_cust);

$sql_insert_cust = "INSERT INTO Customer (CustomerID, Name, Email, Phone, Address)
                    VALUES (:cid, :name, :email, :phone, :address)";
$stmt_cust = oci_parse($conn, $sql_insert_cust);
oci_bind_by_name($stmt_cust, ':cid', $customer_id);
oci_bind_by_name($stmt_cust, ':name', $customer_name);
oci_bind_by_name($stmt_cust, ':email', $customer_email);
oci_bind_by_name($stmt_cust, ':phone', $customer_phone);
oci_bind_by_name($stmt_cust, ':address', $customer_address);
oci_execute($stmt_cust);
oci_free_statement($stmt_cust);

// --- 2. Generate next OrderID ---
$sql_order = "SELECT NVL(MAX(OrderID),0)+1 AS next_id FROM Orders";
$stmt_order = oci_parse($conn, $sql_order);
oci_execute($stmt_order);
$row_order = oci_fetch_assoc($stmt_order);
$order_id = $row_order['NEXT_ID'];
oci_free_statement($stmt_order);

// --- 3. Insert Order ---
$employee_id = $_SESSION['employee_id'] ?? null; // optional if logged in
$sql_insert_order = "INSERT INTO Orders (OrderID, CustomerID, EmployeeID, OrderDate, TotalAmount)
                     VALUES (:oid, :cid, :eid, SYSDATE, :total)";
$stmt_order = oci_parse($conn, $sql_insert_order);
oci_bind_by_name($stmt_order, ':oid', $order_id);
oci_bind_by_name($stmt_order, ':cid', $customer_id);
oci_bind_by_name($stmt_order, ':eid', $employee_id);
oci_bind_by_name($stmt_order, ':total', $total);
oci_execute($stmt_order);
oci_free_statement($stmt_order);

// --- 4. Insert books into Order_Books ---
foreach ($cart_items as $book_id => $book) {
    $qty = $book['quantity'];
    $price = $book['price'];

    $sql_order_book = "INSERT INTO Order_Books (OrderID, BookID, Quantity, Price)
                       VALUES (:oid, :bid, :qty, :price)";
    $stmt_order_book = oci_parse($conn, $sql_order_book);
    oci_bind_by_name($stmt_order_book, ':oid', $order_id);
    oci_bind_by_name($stmt_order_book, ':bid', $book_id);
    oci_bind_by_name($stmt_order_book, ':qty', $qty);
    oci_bind_by_name($stmt_order_book, ':price', $price);
    oci_execute($stmt_order_book);
    oci_free_statement($stmt_order_book);
}

// --- 5. Insert Payment ---
$sql_method = "SELECT Method FROM Payment WHERE PaymentID = :pid";
$stmt_method = oci_parse($conn, $sql_method);
oci_bind_by_name($stmt_method, ':pid', $payment_id);
oci_execute($stmt_method);
$row_method = oci_fetch_assoc($stmt_method);
$method_name = $row_method['METHOD'];
oci_free_statement($stmt_method);

$sql_next_pay = "SELECT NVL(MAX(PaymentID),0)+1 AS next_id FROM Payment";
$stmt_next_pay = oci_parse($conn, $sql_next_pay);
oci_execute($stmt_next_pay);
$row_next_pay = oci_fetch_assoc($stmt_next_pay);
$next_payment_id = $row_next_pay['NEXT_ID'];
oci_free_statement($stmt_next_pay);

$sql_insert_pay = "INSERT INTO Payment (PaymentID, OrderID, Amount, Method)
                   VALUES (:pid, :oid, :amt, :method)";
$stmt_insert_pay = oci_parse($conn, $sql_insert_pay);
oci_bind_by_name($stmt_insert_pay, ':pid', $next_payment_id);
oci_bind_by_name($stmt_insert_pay, ':oid', $order_id);
oci_bind_by_name($stmt_insert_pay, ':amt', $total);
oci_bind_by_name($stmt_insert_pay, ':method', $method_name);
oci_execute($stmt_insert_pay);
oci_commit($conn);
oci_free_statement($stmt_insert_pay);

// Clear cart cookie
setcookie('cart', '', time() - 3600, "/");

echo "Order confirmed! Order ID: " . $order_id;
?>
