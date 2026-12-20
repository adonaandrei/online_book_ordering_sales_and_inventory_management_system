<?php
session_start();
require_once __DIR__ . '/../backend/config.php';

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "error" => "Invalid request method"]);
    exit;
}

$orderId = $_POST['order_id'] ?? null;
$newStatus = $_POST['status'] ?? null;

if (!$orderId || !$newStatus) {
    echo json_encode(["success" => false, "error" => "Missing order ID or status"]);
    exit;
}

// ✅ Ensure order exists before updating
$stmt = $conn->prepare("SELECT Order_ID FROM Orders WHERE Order_ID = ?");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

if ($result->num_rows === 0) {
    echo json_encode(["success" => false, "error" => "Order not found"]);
    exit;
}

// ✅ Update order status
$stmt = $conn->prepare("UPDATE Orders SET Status = ? WHERE Order_ID = ?");
$stmt->bind_param("si", $newStatus, $orderId);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Order status updated"]);
} else {
    echo json_encode(["success" => false, "error" => "Failed to update order"]);
}

$stmt->close();
$conn->close();
exit;
?>