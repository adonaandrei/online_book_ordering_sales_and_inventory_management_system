<?php
session_start();
require_once __DIR__ . '/config.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

// ✅ Allow dev access without login
if (!isset($_SESSION['role'])) {
    $_SESSION['role'] = 'admin';
}

if (!in_array(strtolower($_SESSION['role']), ['admin', 'staff'])) {
    echo json_encode(["success" => false, "error" => "Unauthorized"]);
    exit;
}

$returnId = $_POST['return_id'] ?? null;
$employeeId = $_POST['employee_id'] ?? null;

if (!$returnId || !$employeeId) {
    echo json_encode(["success" => false, "error" => "Missing data."]);
    exit;
}

$stmt = $conn->prepare("UPDATE Returns SET Employee_ID = ? WHERE Return_ID = ?");
$stmt->bind_param("ii", $employeeId, $returnId);
$success = $stmt->execute();

if (!$success) {
    echo json_encode(["success" => false, "error" => $stmt->error]);
} else {
    echo json_encode(["success" => true]);
}

$stmt->close();
$conn->close();
?>