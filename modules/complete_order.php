<?php
session_start();
include "../config/database.php";

$cart_items = $_SESSION['selected_books'] ?? [];
if (empty($cart_items)) {
    // show a friendly message
    echo '<div class="min-h-screen flex items-center justify-center bg-gray-100">
            <div class="bg-white p-8 rounded shadow text-center">
              <h2 class="text-2xl font-bold mb-4">Your cart is empty</h2>
              <a href="books_sell.php" class="px-5 py-2 bg-blue-600 text-white rounded">Go back to shop</a>
            </div>
          </div>';
    exit;
}

// Fetch details for cart items (same safe binding)
$book_ids = array_keys($cart_items);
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
    oci_bind_by_name($stmt, ':id' . $i, $bindVals[$i]);
}
oci_execute($stmt);

$cart_details = [];
$total = 0.0;
while ($row = oci_fetch_assoc($stmt)) {
    $id = $row['BOOKID'];
    $qty = $cart_items[$id]['quantity'] ?? 0;
    $subtotal = (float)$row['PRICE'] * $qty;
    $cart_details[$id] = [
        'bookid' => $id,
        'title' => $row['TITLE'],
        'author' => $row['AUTHOR'],
        'price' => (float)$row['PRICE'],
        'quantity' => $qty,
        'subtotal' => $subtotal
    ];
    $total += $subtotal;
}
oci_free_statement($stmt);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Complete Order</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">
  <div class="max-w-6xl mx-auto p-6 bg-white rounded-xl shadow mt-8">
    <h1 class="text-3xl font-bold mb-6">Complete Orders</h1>
    <div class="flex gap-6">
      <!-- Left: customer form -->
      <div class="w-1/2">
        <form action="modules/submit_order.php" method="POST" class="space-y-4 bg-gray-50 p-6 rounded">
          <input name="customer_name" placeholder="Customer Name" required class="w-full p-3 rounded bg-white border" />
          <input name="address" placeholder="Address" required class="w-full p-3 rounded bg-white border" />
          <input name="phone" placeholder="Phone" required class="w-full p-3 rounded bg-white border" />
          <input name="email" placeholder="Email" type="email" class="w-full p-3 rounded bg-white border" />
          <input name="order_date" type="date" value="<?= date('Y-m-d') ?>" class="w-full p-3 rounded bg-white border" />
          <select name="payment_method" class="w-full p-3 rounded bg-white border">
            <option value="Cash">Cash</option>
            <option value="Card">Card</option>
            <option value="Bkash">Bkash</option>
          </select>
          <input name="total_amount" value="<?= number_format($total, 2, '.', '') ?>" readonly class="w-full p-3 rounded bg-white border" />
          <input name="employee_name" placeholder="Employee name (optional)" class="w-full p-3 rounded bg-white border" />
          <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-3 bg-teal-600 text-white rounded font-semibold">Complete Order</button>
            <a href="books_sell.php" class="flex-1 px-4 py-3 bg-gray-300 rounded text-center">Back to Shop</a>
          </div>
        </form>
      </div>

      <!-- Right: selected books -->
      <div class="w-1/2">
        <div class="bg-blue-900 text-white rounded p-6">
          <h2 class="text-2xl font-bold mb-4">Selected Books</h2>
          <div class="space-y-4">
            <?php foreach ($cart_details as $it): ?>
              <div class="bg-gray-100 text-gray-800 rounded p-4 flex gap-4 items-center">
                <div class="w-20 h-28 bg-green-300 rounded"></div>
                <div class="flex-1">
                  <div class="font-bold"><?= htmlspecialchars($it['title']) ?></div>
                  <div class="text-sm">Author: <?= htmlspecialchars($it['author']) ?></div>
                  <div class="text-sm">Price: $<?= number_format($it['price'], 2) ?></div>
                  <div class="text-sm">Quantity: <?= $it['quantity'] ?></div>
                  <div class="text-sm font-semibold">Sub Total: $<?= number_format($it['subtotal'], 2) ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="mt-6 bg-white text-gray-900 p-4 rounded">
            <div class="flex items-center justify-between font-bold">
              <span>Total Amount</span>
              <span>$<?= number_format($total, 2) ?></span>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</body>
</html>
