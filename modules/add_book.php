<?php
session_start();
include "../config/database.php";

$message = '';
$categories = [];
$publishers = [];
$suppliers = [];

// Fetch categories, publishers, and suppliers for dropdowns
$sql_cat = "SELECT CategoryID, Name FROM Category ORDER BY Name";
$stmt_cat = oci_parse($conn, $sql_cat);
oci_execute($stmt_cat);
oci_fetch_all($stmt_cat, $categories, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
oci_free_statement($stmt_cat);

$sql_pub = "SELECT PublisherID, Name FROM Publisher ORDER BY Name";
$stmt_pub = oci_parse($conn, $sql_pub);
oci_execute($stmt_pub);
oci_fetch_all($stmt_pub, $publishers, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
oci_free_statement($stmt_pub);

$sql_sup = "SELECT SupplierID, Name FROM Supplier ORDER BY Name";
$stmt_sup = oci_parse($conn, $sql_sup);
oci_execute($stmt_sup);
oci_fetch_all($stmt_sup, $suppliers, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
oci_free_statement($stmt_sup);


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_book'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $publisher_id = $_POST['publisher'];
    $supplier_id = $_POST['supplier'];
    $category_id = $_POST['category'];
    $stock = $_POST['stock'];
    $price = $_POST['price'];

    // Find the next available BookID
    $sql_max_id = "SELECT MAX(BookID) FROM Books";
    $stmt_max_id = oci_parse($conn, $sql_max_id);
    oci_execute($stmt_max_id);
    $row = oci_fetch_array($stmt_max_id, OCI_NUM);
    $next_id = $row[0] + 1;
    oci_free_statement($stmt_max_id);

    // Insert new book
    $sql = "INSERT INTO Books (BookID, Title, Author, CategoryID, PublisherID, SupplierID, Price, Stock) VALUES (:id, :title, :author, :cat_id, :pub_id, :sup_id, :price, :stock)";
    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ':id', $next_id);
    oci_bind_by_name($stmt, ':title', $title);
    oci_bind_by_name($stmt, ':author', $author);
    oci_bind_by_name($stmt, ':cat_id', $category_id);
    oci_bind_by_name($stmt, ':pub_id', $publisher_id);
    oci_bind_by_name($stmt, ':sup_id', $supplier_id);
    oci_bind_by_name($stmt, ':price', $price);
    oci_bind_by_name($stmt, ':stock', $stock);

    if (oci_execute($stmt)) {
        oci_commit($conn);
        $message = "Book added successfully!";
    } else {
        $e = oci_error($stmt);
        $message = "Error: " . htmlentities($e['message']);
    }
    oci_free_statement($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f2f5;
        }
        .container {
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #1a237e; /* Dark blue frame */
            padding: 20px;
        }
        .window-frame {
            background-color: #fff;
            border: 2px solid #ccc;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 90%;
            max-width: 400px;
            text-align: center;
        }
        .form-input, .form-select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f3f4f6;
            transition: all 0.3s ease;
        }
        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5);
        }
        .button {
            width: 100%;
            padding: 12px;
            background-color: #0ea5e9;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .button:hover {
            background-color: #0369a1;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="window-frame rounded-xl">
            <h1 class="text-3xl font-bold mb-8">Add Book</h1>
            <form method="POST" action="">
                <?php if ($message): ?>
                    <p class="text-green-500 mb-4"><?php echo $message; ?></p>
                <?php endif; ?>
                <input type="text" name="title" placeholder="Title" class="form-input rounded-md" required>
                <input type="text" name="author" placeholder="Author" class="form-input rounded-md">
                <select name="publisher" class="form-select rounded-md" required>
                    <option value="">Select Publisher</option>
                    <?php foreach ($publishers as $pub): ?>
                        <option value="<?php echo $pub['PUBLISHERID']; ?>"><?php echo $pub['NAME']; ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="supplier" class="form-select rounded-md" required>
                    <option value="">Select Supplier</option>
                    <?php foreach ($suppliers as $sup): ?>
                        <option value="<?php echo $sup['SUPPLIERID']; ?>"><?php echo $sup['NAME']; ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="category" class="form-select rounded-md" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['CATEGORYID']; ?>"><?php echo $cat['NAME']; ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="number" name="stock" placeholder="Stock" class="form-input rounded-md" min="0" required>
                <input type="number" name="price" step="0.01" placeholder="Price" class="form-input rounded-md" min="0.01" required>
                <button type="submit" name="add_book" class="button rounded-md">Create</button>
            </form>
            <a href="dashboard.php" class="mt-4 inline-block text-sm text-blue-600 hover:underline">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
