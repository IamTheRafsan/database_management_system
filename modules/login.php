<?php
session_start();
include '../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Use a prepared statement to prevent SQL injection
        $sql = "SELECT EmployeeID FROM Employee WHERE Email = :email AND Phone = :phone";
        $stmt = oci_parse($conn, $sql);
        oci_bind_by_name($stmt, ':email', $username);
        oci_bind_by_name($stmt, ':phone', $password);
        oci_execute($stmt);

        $row = oci_fetch_array($stmt, OCI_ASSOC);
        if ($row) {
            $_SESSION['employee_id'] = $row['EMPLOYEEID'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = "Invalid username or password.";
        }

        oci_free_statement($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Book Store</title>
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
        .form-input {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f3f4f6;
            transition: all 0.3s ease;
        }
        .form-input:focus {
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
        .error-message {
            color: #ef4444;
            margin-bottom: 10px;
        }
        .forgot-password {
            margin-top: -10px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="window-frame rounded-xl">
            <h1 class="text-3xl font-bold mb-8">Smart Book Store</h1>
            <form method="POST" action="">
                <?php if ($error): ?>
                    <p class="error-message"><?php echo $error; ?></p>
                <?php endif; ?>
                <input type="text" name="username" placeholder="Username" class="form-input rounded-md" required>
                <input type="password" name="password" placeholder="Password" class="form-input rounded-md" required>
                <a href="#" class="forgot-password block text-right">Forgot Password?</a>
                <button type="submit" name="login" class="button rounded-md">Login</button>
            </form>
            <form action="create_employee.php" method="GET">
                <button type="submit" class="button rounded-md mt-4">Create Employee</button>
            </form>
        </div>
    </div>
</body>
</html>
