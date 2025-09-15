<?php
include 'config/database.php';
include 'includes/header.php';
?>

<div class="dashboard">
    <h1>Book Store Management System</h1>
    
    <div class="dashboard-cards">
        <div class="card">
            <h3>Books</h3>
            <p>Manage book inventory</p>
            <a href="modules/books.php">View Books</a>
        </div>
        
        <div class="card">
            <h3>Customers</h3>
            <p>Manage customer records</p>
            <a href="modules/customers.php">View Customers</a>
        </div>
        
        <div class="card">
            <h3>Orders</h3>
            <p>Process and view orders</p>
            <a href="modules/orders.php">View Orders</a>
        </div>
        
        <div class="card">
            <h3>Employees</h3>
            <p>Manage staff members</p>
            <a href="modules/employees.php">View Employees</a>
        </div>
        
        <div class="card">
            <h3>Suppliers</h3>
            <p>Manage book suppliers</p>
            <a href="modules/suppliers.php">View Suppliers</a>
        </div>
        
        <div class="card">
            <h3>Reports</h3>
            <p>View sales and inventory reports</p>
            <a href="#">Generate Reports</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>