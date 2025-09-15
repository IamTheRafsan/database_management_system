<?php
session_start();
include "../config/database.php"; // adjust path if needed

// Fetch books
$books = [];
$sql = "SELECT BookID, Title, Author, Price FROM Books ORDER BY Title";
$stmt = oci_parse($conn, $sql);
oci_execute($stmt);
oci_fetch_all($stmt, $books, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
oci_free_statement($stmt);

// Read cart from cookie
$cart_items = isset($_COOKIE['cart']) ? json_decode($_COOKIE['cart'], true) : [];
$total = 0;
foreach ($cart_items as $item) $total += $item['quantity'] * $item['price'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Books Sell</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="max-w-6xl mx-auto p-6">
<h1 class="text-2xl font-bold mb-4">Select Books</h1>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
<?php foreach($books as $book): ?>
<div class="p-4 bg-white rounded shadow">
  <h2 class="font-bold"><?= htmlspecialchars($book['TITLE']) ?></h2>
  <p>Author: <?= htmlspecialchars($book['AUTHOR']) ?></p>
  <p>Price: $<?= number_format($book['PRICE'],2) ?></p>
  <button class="add-to-cart bg-blue-500 text-white px-3 py-1 mt-2 rounded" 
          data-id="<?= $book['BOOKID'] ?>" 
          data-title="<?= htmlspecialchars($book['TITLE']) ?>"
          data-author="<?= htmlspecialchars($book['AUTHOR']) ?>"
          data-price="<?= $book['PRICE'] ?>">
          Add to Cart
  </button>
</div>
<?php endforeach; ?>
</div>

<div class="mt-6">
  <a href="complete_order.php" class="bg-green-600 text-white px-4 py-2 rounded">Complete Order</a>
</div>

<div class="mt-6">
  <a href="dashboard.php" class="bg-red-600 text-white px-4 py-2 rounded">Back To Dashboard</a>
</div>

</div>

<script>
document.querySelectorAll('.add-to-cart').forEach(btn=>{
  btn.addEventListener('click',()=>{
    let id = btn.dataset.id;
    let title = btn.dataset.title;
    let author = btn.dataset.author;
    let price = parseFloat(btn.dataset.price);

    let cart = JSON.parse(getCookie('cart') || '{}');
    if(cart[id]){
      cart[id].quantity +=1;
    } else {
      cart[id] = {title, author, price, quantity:1};
    }
    setCookie('cart', JSON.stringify(cart), 1);
    alert(title + " added to cart!");
  });
});

function setCookie(name, value, days){
  let expires = "";
  if(days){
    let d = new Date();
    d.setTime(d.getTime() + (days*24*60*60*1000));
    expires = "; expires=" + d.toUTCString();
  }
  document.cookie = name + "=" + value + expires + "; path=/";
}
function getCookie(name){
  let match = document.cookie.match(new RegExp('(^| )'+name+'=([^;]+)'));
  if(match) return match[2];
  return null;
}
</script>
</body>
</html>
