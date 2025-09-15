<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Store Management System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo">
                <img src="../media/image1.png" alt="AIUB Logo" height="50" style="vertical-align: middle;">
                <span>AIUB Book Store Management System</span>
            </div>
            <nav>
                <ul>
                    <li><a href="../index.php">Dashboard</a></li>
                    <li><a href="../modules/books.php">Books</a></li>
                    <li><a href="../modules/customers.php">Customers</a></li>
                    <li><a href="../modules/orders.php">Orders</a></li>
                    <li><a href="../modules/employees.php">Employees</a></li>
                    <li><a href="../modules/suppliers.php">Suppliers</a></li>
                    <li><a href="../modules/publishers.php">Publishers</a></li>
                </ul>
            </nav>
            <div class="user-info">
                <?php
                // Example user info - you can modify this based on your authentication system
                echo "<span>Welcome, Admin</span>";
                echo "<a href='../logout.php' style='margin-left: 15px;'>Logout</a>";
                ?>
            </div>
        </div>
    </header>
    
    <main class="container"></main>