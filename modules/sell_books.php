<?php
session_start();
include "../config/database.php"; // adjust path if needed

// Fetch books (search support)
$books = [];
$search_query = $_GET['search'] ?? '';

if ($search_query !== '') {
    $sql = "SELECT BookID, Title, Author, Price, CategoryID, PublisherID
            FROM Books
            WHERE LOWER(Title) LIKE LOWER(:search_query) OR LOWER(Author) LIKE LOWER(:search_query)
            ORDER BY Title";
    $stmt = oci_parse($conn, $sql);
    $param = '%' . $search_query . '%';
    oci_bind_by_name($stmt, ':search_query', $param);
    oci_execute($stmt);
} else {
    $sql = "SELECT BookID, Title, Author, Price, CategoryID, PublisherID FROM Books ORDER BY Title";
    $stmt = oci_parse($conn, $sql);
    oci_execute($stmt);
}

oci_fetch_all($stmt, $books, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
oci_free_statement($stmt);

// Prepare initial cart preview if user already has items in session
$cart_items = $_SESSION['selected_books'] ?? [];
$cart_details = [];
$total = 0.0;

if (!empty($cart_items)) {
    $book_ids = array_keys($cart_items);
    $placeholders = [];
    $bindVals = [];
    foreach ($book_ids as $i => $bid) {
        $placeholders[] = ':id' . $i;
        $bindVals[$i] = $bid;
    }
    $in = implode(',', $placeholders);
    $sql2 = "SELECT BookID, Title, Author, Price FROM Books WHERE BookID IN ($in)";
    $stmt2 = oci_parse($conn, $sql2);
    // Bind vars (use bindVals to keep references)
    foreach ($bindVals as $i => $val) {
        oci_bind_by_name($stmt2, ":id".$i, $bindVals[$i]);
    }
    oci_execute($stmt2);
    while ($row = oci_fetch_assoc($stmt2)) {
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
    oci_free_statement($stmt2);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Books Sell</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
  <div class="max-w-6xl mx-auto p-6">
    <div class="flex gap-6">
      <!-- Left: books -->
      <div class="flex-1 bg-white rounded-xl shadow p-6">
        <h1 class="text-2xl font-bold mb-4">Select Books</h1>

        <form method="GET" class="flex gap-2 mb-6">
          <input name="search" value="<?= htmlspecialchars($search_query) ?>" placeholder="Search books..." class="flex-1 border rounded px-3 py-2" />
          <button class="px-4 py-2 bg-blue-600 text-white rounded">Search</button>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <?php if (empty($books)): ?>
            <p class="text-gray-500">No books found.</p>
          <?php else: foreach ($books as $book): ?>
            <div class="p-4 bg-gray-50 rounded-lg shadow-sm">
              <div class="h-28 bg-green-200 rounded mb-3"></div>
              <h2 class="font-bold text-lg"><?= htmlspecialchars($book['TITLE']) ?></h2>
              <p class="text-sm text-gray-600">Author: <?= htmlspecialchars($book['AUTHOR']) ?></p>
              <p class="text-sm text-gray-600 mt-1">Price: $<?= number_format($book['PRICE'], 2) ?></p>

              <div class="mt-4 flex items-center justify-between">
                <button
                  data-bookid="<?= $book['BOOKID'] ?>"
                  class="add-to-cart inline-block px-3 py-2 bg-blue-500 text-white rounded hover:bg-blue-600"
                >
                  Add to cart
                </button>
                <span class="text-sm text-gray-700 font-semibold">$<?= number_format($book['PRICE'], 2) ?></span>
              </div>
            </div>
          <?php endforeach; endif; ?>
        </div>
      </div>

      <!-- Right: Live cart preview -->
      <aside class="w-96">
        <div class="bg-white rounded-xl shadow p-6 sticky top-6">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold">Selected Books</h3>
            <div class="rounded-full bg-blue-600 text-white w-10 h-10 flex items-center justify-center" id="cart-count">
              <?php
                $count = 0;
                foreach ($cart_items as $ci) { $count += $ci['quantity']; }
                echo $count;
              ?>
            </div>
          </div>

          <div id="cart-items" class="space-y-3">
            <?php if (empty($cart_details)): ?>
              <p class="text-gray-500">Cart is empty</p>
            <?php else: foreach ($cart_details as $it): ?>
              <div class="p-3 bg-blue-50 rounded flex gap-3">
                <div class="w-16 h-20 bg-green-300 rounded"></div>
                <div class="flex-1 text-sm">
                  <div class="font-semibold"><?= htmlspecialchars($it['title']) ?></div>
                  <div class="text-gray-600">Author: <?= htmlspecialchars($it['author']) ?></div>
                  <div class="mt-1">Qty: <span class="font-semibold"><?= $it['quantity'] ?></span></div>
                  <div class="mt-1 font-bold">$<?= number_format($it['subtotal'], 2) ?></div>
                </div>
              </div>
            <?php endforeach; endif; ?>
          </div>

          <div class="mt-4 border-t pt-4">
            <div class="flex items-center justify-between font-bold">
              <span>Total</span>
              <span id="cart-total">$<?= number_format($total, 2) ?></span>
            </div>
            <div class="mt-4 flex gap-2">
              <a href="books_sell.php" class="flex-1 text-center px-4 py-2 border rounded">Continue</a>
              <a href="complete_order.php" class="flex-1 text-center px-4 py-2 bg-green-600 text-white rounded">Complete Order</a>
            </div>
          </div>
        </div>
      </aside>
    </div>
  </div>

  <script>
    // Attach click handlers to Add to cart buttons
    document.querySelectorAll('.add-to-cart').forEach(btn => {
      btn.addEventListener('click', async (e) => {
        const bookId = btn.getAttribute('data-bookid');
        btn.disabled = true;
        const originalText = btn.textContent;
        btn.textContent = 'Adding...';

        try {
          const form = new FormData();
          form.append('book_id', bookId);

          const res = await fetch('modules/add_to_cart.php', {
            method: 'POST',
            body: form
          });
          const data = await res.json();

          if (!data.success) {
            alert(data.message || 'Could not add to cart');
          } else {
            // update cart count and preview
            document.getElementById('cart-count').textContent = data.cart_count;
            document.getElementById('cart-total').textContent = '$' + Number(data.total).toFixed(2);

            const container = document.getElementById('cart-items');
            // render items (simple)
            if (data.items.length === 0) {
              container.innerHTML = '<p class="text-gray-500">Cart is empty</p>';
            } else {
              container.innerHTML = data.items.map(it => {
                return `
                  <div class="p-3 bg-blue-50 rounded flex gap-3">
                    <div class="w-16 h-20 bg-green-300 rounded"></div>
                    <div class="flex-1 text-sm">
                      <div class="font-semibold">${escapeHtml(it.title)}</div>
                      <div class="text-gray-600">Qty: <span class="font-semibold">${it.quantity}</span></div>
                      <div class="mt-1 font-bold">$${Number(it.subtotal).toFixed(2)}</div>
                    </div>
                  </div>
                `;
              }).join('');
            }
          }
        } catch (err) {
          console.error(err);
          alert('Network or server error');
        } finally {
          btn.disabled = false;
          btn.textContent = originalText;
        }
      });
    });

    // small helper to avoid XSS
    function escapeHtml(s) {
      return s ? s.replace(/[&<>"']/g, function(m){ return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]); }) : '';
    }
  </script>
</body>
</html>
