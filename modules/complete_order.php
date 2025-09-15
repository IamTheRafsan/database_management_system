<?php
session_start();
include "../config/database.php";

// Read cart from cookie
$cart_items = isset($_COOKIE['cart']) ? json_decode($_COOKIE['cart'], true) : [];
$total = 0;
foreach($cart_items as $item) $total += $item['quantity'] * $item['price'];

// Fetch payment methods
$methods = [];
$sql = "SELECT PaymentID, Method FROM Payment ORDER BY Method";
$stmt = oci_parse($conn, $sql);
oci_execute($stmt);
oci_fetch_all($stmt, $methods, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
oci_free_statement($stmt);
?>
<!DOCTYPE html>
<html>
<head>
<title>Confirm Order</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="max-w-4xl mx-auto p-6 bg-white rounded shadow mt-6">
<h1 class="text-2xl font-bold mb-4">Confirm Order</h1>

<?php if(empty($cart_items)): ?>
<p class="text-red-500">Your cart is empty!</p>
<a href="sell_books.php" class="bg-blue-500 text-white px-4 py-2 rounded">Go Back</a>
<?php else: ?>
<table class="w-full mb-4 border">
  <thead>
    <tr class="bg-gray-200">
      <th class="p-2 border">Title</th>
      <th class="p-2 border">Author</th>
      <th class="p-2 border">Qty</th>
      <th class="p-2 border">Price</th>
      <th class="p-2 border">Subtotal</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($cart_items as $it): 
      $subtotal = $it['quantity'] * $it['price']; 
    ?>
    <tr>
      <td class="p-2 border"><?= htmlspecialchars($it['title']) ?></td>
      <td class="p-2 border"><?= htmlspecialchars($it['author']) ?></td>
      <td class="p-2 border"><?= $it['quantity'] ?></td>
      <td class="p-2 border">$<?= number_format($it['price'],2) ?></td>
      <td class="p-2 border">$<?= number_format($subtotal,2) ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<p class="text-right font-bold mb-4">Total: $<?= number_format($total,2) ?></p>

<form method="POST" action="submit_order.php">
  <h2 class="text-xl font-bold mb-2">Customer Information</h2>
  <input type="text" name="customer_name" placeholder="Full Name" class="border p-2 mb-2 w-full" required>
  <input type="email" name="customer_email" placeholder="Email" class="border p-2 mb-2 w-full" required>
  <input type="text" name="customer_phone" placeholder="Phone" class="border p-2 mb-2 w-full">
  <input type="text" name="customer_address" placeholder="Address" class="border p-2 mb-4 w-full">

  <label class="block mb-2">Select Payment Method:</label>
  <select name="payment_id" class="border p-2 mb-4 w-full" required>
    <?php foreach($methods as $m): ?>
    <option value="<?= $m['PAYMENTID'] ?>"><?= htmlspecialchars($m['METHOD']) ?></option>
    <?php endforeach; ?>
  </select>

  <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Confirm Order</button>
</form>
<a href="sell_books.php" class="inline-block mt-4 text-blue-600 hover:underline">Back to Books</a>
<?php endif; ?>
</div>
</body>
</html>
