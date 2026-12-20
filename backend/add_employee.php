<?php
require_once __DIR__ . '/config.php';

header("Content-Type: application/json");

// ✅ Ensure request is POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "error" => "Invalid request method"]);
    exit;
}

// ✅ Get Form Data
$name = $_POST['name'] ?? '';
$role = $_POST['role'] ?? '';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!$name || !$role || !$username || !$password) {
    echo json_encode(["success" => false, "error" => "All fields are required"]);
    exit;
}

// ✅ Hash Password
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// ✅ Insert Employee
$stmt = $conn->prepare("INSERT INTO employees (Name, Role, Username, Password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $role, $username, $hashedPassword);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Employee created successfully"]);
} else {
    echo json_encode(["success" => false, "error" => "Error adding employee: " . $stmt->error]);
}

// ✅ Close connections
$stmt->close();
$conn->close();
exit;