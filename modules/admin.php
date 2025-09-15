<?php
session_start();
if (!isset($_SESSION['employee_id'])) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
            max-width: 600px;
            text-align: center;
        }
        .button-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 20px;
        }
        .dashboard-button {
            padding: 20px;
            background-color: #0ea5e9;
            color: white;
            font-weight: bold;
            text-align: center;
            border-radius: 12px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .dashboard-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(14, 165, 233, 0.3);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="window-frame rounded-xl">
            <h1 class="text-3xl font-bold mb-8">Admin Dashboard</h1>
            <div class="button-grid">
                <a href="add_book.php" class="dashboard-button rounded-xl">Add Book</a>
                <a href="create_category.php" class="dashboard-button rounded-xl">Create Category</a>
                <a href="create_publisher.php" class="dashboard-button rounded-xl">Create Publisher</a>
                <a href="create_supplier.php" class="dashboard-button rounded-xl">Create Supplier</a>
                <a href="books_sell.php" class="dashboard-button rounded-xl">Books Sell</a>
                <a href="create_employee.php" class="dashboard-button rounded-xl">Create Employee</a>
                <a href="logout.php" class="dashboard-button bg-red-500 hover:bg-red-700">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>
