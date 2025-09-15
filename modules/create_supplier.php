<?php
session_start();
include "../config/database.php";

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create'])) {
    $name = $_POST['name'];
    $contact_person = $_POST['contact_person'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    // Find the next available SupplierID
    $sql_max_id = "SELECT MAX(SupplierID) FROM Supplier";
    $stmt_max_id = oci_parse($conn, $sql_max_id);
    oci_execute($stmt_max_id);
    $row = oci_fetch_array($stmt_max_id, OCI_NUM);
    $next_id = $row[0] + 1;
    oci_free_statement($stmt_max_id);

    // Insert new supplier
    $sql = "INSERT INTO Supplier (SupplierID, Name, ContactPerson, Phone, Email, Address) VALUES (:id, :name, :contact, :phone, :email, :address)";
    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ':id', $next_id);
    oci_bind_by_name($stmt, ':name', $name);
    oci_bind_by_name($stmt, ':contact', $contact_person);
    oci_bind_by_name($stmt, ':phone', $phone);
    oci_bind_by_name($stmt, ':email', $email);
    oci_bind_by_name($stmt, ':address', $address);

    if (oci_execute($stmt)) {
        oci_commit($conn);
        $message = "Supplier created successfully!";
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
    <title>Create Supplier</title>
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
    </style>
</head>
<body>
    <div class="container">
        <div class="window-frame rounded-xl">
            <h1 class="text-3xl font-bold mb-8">Create Supplier</h1>
            <form method="POST" action="">
                <?php if ($message): ?>
                    <p class="text-green-500 mb-4"><?php echo $message; ?></p>
                <?php endif; ?>
                <input type="text" name="name" placeholder="name" class="form-input rounded-md" required>
                <input type="text" name="contact_person" placeholder="Contact Person" class="form-input rounded-md">
                <input type="text" name="phone" placeholder="phone" class="form-input rounded-md">
                <input type="email" name="email" placeholder="email" class="form-input rounded-md">
                <input type="text" name="address" placeholder="address" class="form-input rounded-md">
                <button type="submit" name="create" class="button rounded-md">Create</button>
            </form>
            <a href="dashboard.php" class="mt-4 inline-block text-sm text-blue-600 hover:underline">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>

