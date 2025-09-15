<?php
session_start();
include "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../books_sell.php');
    exit;
}

$cart_items = $_SESSION['selected_books'] ?? [];
if (empty($cart_items)) {
    echo "Cart empty. <a href='../books_sell.php'>Back</a>";
    exit;
}

// sanitize inputs
$customer_name = trim($_POST['customer_name'] ?? '');
$address = trim($_POST['address'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$order_date = trim($_POST['order_date'] ?? date('Y-m-d'));
$payment_method = trim($_POST['payment_method'] ?? 'Cash');
$total_amount = (float)($_POST['total_amount'] ?? 0.0);
$employee_name = trim($_POST['employee_name'] ?? '');

// minimal validation
if ($customer_name === '' || $address === '' || $phone === '') {
    echo "Please provide name, address and phone. <a href='../complete_order.php'>Back</a>";
    exit;
}

// try to insert into DB (you must have Orders and OrderDetails tables and sequences)
try {
    // Start by inserting into Orders; adjust columns to your schema
    $order_sql = "INSERT INTO Orders (OrderID, CustomerName, Address, Phone, Email, OrderDate, PaymentMethod, TotalAmount, EmployeeName)
                  VALUES (orders_seq.NEXTVAL, :cust, :addr, :phone, :email, TO_DATE(:odate,'YYYY-MM-DD'), :pmethod, :total, :employee)
                  RETURNING OrderID INTO :order_id";
    $stmt = oci_parse($conn, $order_sql);
    oci_bind_by_name($stmt, ":cust", $customer_name);
    oci_bind_by_name($stmt, ":addr", $address);
    oci_bind_by_name($stmt, ":phone", $phone);
    oci_bind_by_name($stmt, ":email", $email);
    oci_bind_by_name($stmt, ":odate", $order_date);
    oci_bind_by_name($stmt, ":pmethod", $payment_method);
    oci_bind_by_name($stmt, ":total", $total_amount);
    oci_bind_by_name($stmt, ":employee", $employee_name);
    $order_id = 0;
    // bind returning var (note length parameter and SQLT_INT)
    oci_bind_by_name($stmt, ":order_id", $order_id, -1, SQLT_INT);

    if (!@oci_execute($stmt, OCI_NO_AUTO_COMMIT)) {
        $e = oci_error($stmt);
        // If insert fails (missing table/sequence) fallback to confirmation
        throw new Exception("Order insert failed: " . ($e['message'] ?? 'unknown'));
    }

    // Insert each order detail
    foreach ($cart_items as $bid => $it) {
        $qty = (int)$it['quantity'];
        // fetch price from DB to be safe
        $pstmt = oci_parse($conn, "SELECT Price FROM Books WHERE BookID = :bid");
        oci_bind_by_name($pstmt, ":bid", $bid);
        oci_execute($pstmt);
        $prow = oci_fetch_assoc($pstmt);
        oci_free_statement($pstmt);
        $unitprice = $prow ? (float)$prow['PRICE'] : 0.0;

        $detail_sql = "INSERT INTO OrderDetails (OrderDetailID, OrderID, BookID, Quantity, UnitPrice)
                       VALUES (orderdetails_seq.NEXTVAL, :oid, :bid, :qty, :uprice)";
        $dstmt = oci_parse($conn, $detail_sql);
        oci_bind_by_name($dstmt, ":oid", $order_id);
        oci_bind_by_name($dstmt, ":bid", $bid);
        oci_bind_by_name($dstmt, ":qty", $qty);
        oci_bind_by_name($dstmt, ":uprice", $unitprice);

        if (!@oci_execute($dstmt, OCI_NO_AUTO_COMMIT)) {
            $e = oci_error($dstmt);
            throw new Exception("Detail insert failed: " . ($e['message'] ?? 'unknown'));
        }
        oci_free_statement($dstmt);
    }

    // commit
    oci_commit($conn);
    oci_free_statement($stmt);

    // success: clear cart
    unset($_SESSION['selected_books']);

    // show confirmation page
    ?>
    <!doctype html>
    <html>
      <head>
        <meta charset="utf-8" />
        <title>Order Confirmed</title>
        <script src="https://cdn.tailwindcss.com"></script>
      </head>
      <body class="bg-gray-100 font-sans">
        <div class="max-w-3xl mx-auto mt-16 p-8 bg-white rounded shadow">
          <h1 class="text-2xl font-bold mb-4">Order Confirmed!</h1>
          <p class="mb-2">Thank you, <?= htmlspecialchars($customer_name) ?>. Your order has been placed.</p>
          <p class="mb-4">Order ID: <strong><?= htmlspecialchars($order_id) ?></strong></p>
          <a href="../books_sell.php" class="px-4 py-2 bg-blue-600 text-white rounded">Back to Shop</a>
        </div>
      </body>
    </html>
    <?php
    exit;
} catch (Exception $ex) {
    // fallback: if DB insert fails (likely missing tables/sequences), still clear session and show a simple confirmation
    unset($_SESSION['selected_books']);
    ?>
    <!doctype html>
    <html>
      <head>
        <meta charset="utf-8" />
        <title>Order Saved (No DB)</title>
        <script src="https://cdn.tailwindcss.com"></script>
      </head>
      <body class="bg-gray-100 font-sans">
        <div class="max-w-3xl mx-auto mt-16 p-8 bg-white rounded shadow">
          <h1 class="text-2xl font-bold mb-4">Order Received</h1>
          <p class="mb-2">We could not save into the Orders table (maybe the table/sequences are missing).</p>
          <p class="mb-2">However, your cart has been cleared locally and order is considered placed for demo purposes.</p>
          <p class="mb-4"><em>Error:</em> <?= htmlspecialchars($ex->getMessage()) ?></p>
          <a href="../books_sell.php" class="px-4 py-2 bg-blue-600 text-white rounded">Back to Shop</a>
        </div>
      </body>
    </html>
    <?php
    exit;
}
