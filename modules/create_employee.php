<?php
session_start();
include "../config/database.php";

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_employee'])) {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // First, check if email already exists
    $check_email_sql = "SELECT COUNT(*) FROM Employee WHERE Email = :email";
    $stmt_check = oci_parse($conn, $check_email_sql);
    oci_bind_by_name($stmt_check, ':email', $email);
    oci_execute($stmt_check);
    $email_exists = oci_fetch_array($stmt_check, OCI_NUM)[0];
    oci_free_statement($stmt_check);

    if ($email_exists > 0) {
        $message = "Error: Email already exists!";
    } else {
        // Get the next available EmployeeID using a more reliable method
        $sql_max_id = "SELECT COALESCE(MAX(EmployeeID), 0) + 1 FROM Employee";
        $stmt_max_id = oci_parse($conn, $sql_max_id);
        oci_execute($stmt_max_id);
        $row = oci_fetch_array($stmt_max_id, OCI_NUM);
        $next_id = $row[0];
        oci_free_statement($stmt_max_id);

        // Hash the password before storing
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert new employee
        $sql = "INSERT INTO Employee (EmployeeID, Name, Role, Email, Phone, Password) 
                VALUES (:id, :name, :role, :email, :phone, :password)";
        
        $stmt = oci_parse($conn, $sql);
        oci_bind_by_name($stmt, ':id', $next_id);
        oci_bind_by_name($stmt, ':name', $name);
        oci_bind_by_name($stmt, ':role', $role);
        oci_bind_by_name($stmt, ':email', $email);
        oci_bind_by_name($stmt, ':phone', $phone);
        oci_bind_by_name($stmt, ':password', $hashed_password);

        if (oci_execute($stmt)) {
            oci_commit($conn);
            $message = "Employee created successfully! ID: " . $next_id;
        } else {
            $e = oci_error($stmt);
            // Check if it's a unique constraint error
            if (strpos($e['message'], 'unique constraint') !== false) {
                $message = "Error: Employee ID or Email already exists!";
            } else {
                $message = "Error: " . htmlentities($e['message']);
            }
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
    <title>Create Employee</title>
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
            background-color: #1a237e;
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
        .error {
            color: #ef4444;
            margin-bottom: 15px;
        }
        .success {
            color: #10b981;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="window-frame rounded-xl">
            <h1 class="text-3xl font-bold mb-8">Create Employee</h1>
            <form method="POST" action="">
                <?php if ($message): ?>
                    <p class="<?php echo strpos($message, 'Error') === 0 ? 'error' : 'success'; ?> mb-4">
                        <?php echo $message; ?>
                    </p>
                <?php endif; ?>
                
                <input type="text" name="name" placeholder="Name" class="form-input rounded-md" required>
                <input type="text" name="role" placeholder="Role" class="form-input rounded-md" required>
                <input type="text" name="phone" placeholder="Phone" class="form-input rounded-md">
                <input type="email" name="email" placeholder="Email" class="form-input rounded-md" required>
                <input type="password" name="password" placeholder="Password" class="form-input rounded-md" required>
                <button type="submit" name="create_employee" class="button rounded-md">Create</button>
            </form>
            <a href="login.php" class="mt-4 inline-block text-sm text-blue-600 hover:underline">Sign In</a>
        </div>
    </div>
</body>
</html>