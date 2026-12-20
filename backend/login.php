<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once __DIR__ . '/config.php';

if (!isset($conn) || $conn->connect_error) {
    exit("Error: Database connection failed - " . ($conn->connect_error ?? 'Unknown error'));
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../frontend/login.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST['role']) || empty($_POST['username']) || empty($_POST['password'])) {
        echo "<script>alert('Error: All fields are required.'); window.location.href='login.php';</script>";
        exit;
    }

    $role = trim($_POST['role']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $valid_roles = ["customer" => "Customer", "staff" => "Staff", "rider" => "DeliveryRider"];
    if (!array_key_exists($role, $valid_roles)) {
        echo "<script>alert('Error: Invalid role selected.'); window.location.href='login.php';</script>";
        exit;
    }

    // Build correct query based on role
    if ($role === "customer") {
        $query = "SELECT * FROM Customer WHERE Username = ?";
    } else {
        // Staff and Rider both come from Employees table, filtered by Role
        $query = "SELECT * FROM Employees WHERE Username = ? AND Role = ?";
    }

    $stmt = $conn->prepare($query);

    if (!$stmt) {
        echo "<script>alert('Error: Database query failed.'); window.location.href='login.php';</script>";
        exit;
    }

    if ($role === "customer") {
        $stmt->bind_param("s", $username);
    } else {
        $expectedRole = ($role === "staff") ? "Staff" : "Delivery Rider";
        $stmt->bind_param("ss", $username, $expectedRole);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['Password'])) {
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;

            // Store role-specific ID
            if ($role === "customer") {
                $_SESSION['customer_id'] = $row['Customer_ID'];
            } else {
                $_SESSION['employee_id'] = $row['Employee_ID'];
            }

            $redirect_pages = [
                "customer" => "../frontend/customer_home.php",
                "staff" => "../frontend/staff_home.php",
                "rider" => "../frontend/rider_home.php"
            ];

            header("Location: " . $redirect_pages[$role]);
            exit;
        } else {
            echo "<script>alert('Error: Invalid password.'); window.location.href='login.php';</script>";
        }
    } else {
        echo "<script>alert('Error: Username not found or role mismatch.'); window.location.href='login.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
