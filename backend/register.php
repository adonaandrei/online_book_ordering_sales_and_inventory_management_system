<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Ensure config.php is included properly
require_once __DIR__ . '/config.php';

// Verify database connection is established
if (!isset($conn) || $conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed: " . $conn->connect_error]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate if all required fields are present
    if (empty($_POST['Name']) || empty($_POST['Email']) || empty($_POST['PhoneNumber']) || empty($_POST['DateOfBirth']) || empty($_POST['Username']) || empty($_POST['Password']) || empty($_POST['Address'])) {
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
        exit;
    }

    // Sanitize and retrieve input values
    $name = htmlspecialchars($_POST['Name']);
    $email = filter_var($_POST['Email'], FILTER_VALIDATE_EMAIL) ? $_POST['Email'] : null;
    $phoneNumber = htmlspecialchars($_POST['PhoneNumber']);
    $dateOfBirth = $_POST['DateOfBirth'];
    $username = htmlspecialchars($_POST['Username']);
    $password = password_hash($_POST['Password'], PASSWORD_DEFAULT);
    $address = htmlspecialchars($_POST['Address']);

    if (!$email) {
        echo json_encode(["status" => "error", "message" => "Invalid email format."]);
        exit;
    }

    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO Customer (Name, Email, PhoneNumber, DateOfBirth, Username, Password, Address) VALUES (?, ?, ?, ?, ?, ?, ?)");

    if ($stmt) {
        $stmt->bind_param("sssssss", $name, $email, $phoneNumber, $dateOfBirth, $username, $password, $address);
        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "redirect" => "http://localhost/bookstore/frontend/login.html"]);
        } else {
            echo json_encode(["status" => "error", "message" => $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }

    $conn->close();
}
?>