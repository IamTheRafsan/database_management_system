<?php
session_start();
if (!isset($_SESSION['employee_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Smart Book Store</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f0f2f5;
    }
    .header {
        background-color: #1a237e;
        color: white;
        padding: 20px;
        text-align: center;
    }
    .dashboard-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        margin: 40px;
    }
    .dashboard-button {
        background-color: #0ea5e9;
        color: white;
        padding: 20px;
        font-weight: bold;
        border-radius: 10px;
        width: 200px;
        text-align: center;
        transition: background-color 0.3s;
    }
    .dashboard-button:hover {
        background-color: #0369a1;
    }
</style>
</head>
<body>

<div class="header flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Welcome to Smart Book Store Dashboard</h1>
    <!-- Logout Button -->
    <form action="logout.php" method="POST">
        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
            Logout
        </button>
    </form>
</div>

<div class="dashboard-container">
    <form action="add_book.php" method="GET">
        <button type="submit" class="dashboard-button">Add Book</button>
    </form>

    <form action="create_category.php" method="GET">
        <button type="submit" class="dashboard-button">Create Category</button>
    </form>

    <form action="add_payment_method.php" method="GET">
        <button type="submit" class="dashboard-button">Add Payment Method</button>
    </form>

    <form action="create_publisher.php" method="GET">
        <button type="submit" class="dashboard-button">Create Publisher</button>
    </form>

    <form action="create_supplier.php" method="GET">
        <button type="submit" class="dashboard-button">Create Supplier</button>
    </form>

    <form action="sell_books.php" method="GET">
        <button type="submit" class="dashboard-button">Sell Books</button>
    </form>
</div>

</body>
</html>
