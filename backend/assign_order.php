<?php
session_start();
require_once __DIR__ . '/../backend/config.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

// ✅ Logging session data for debugging
file_put_contents("log.txt", "Session data: " . print_r($_SESSION, true), FILE_APPEND);

// ✅ Ensure request is POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "error" => "Invalid request method"]);
    exit;
}

// ✅ Validate session roles
$role = strtolower($_SESSION['role'] ?? '');
$employeeId = $_SESSION['employee_id'] ?? 0;

if (!isset($_SESSION['role']) && empty($_SESSION)) {
    // ✅ Allow login-free admins
} elseif (!in_array($role, ['staff', 'admin', 'delivery rider'])) {
    error_log("Unauthorized access attempt. Role found: " . ($_SESSION['role'] ?? "Not set"));
    echo json_encode(["success" => false, "error" => "Unauthorized access"]);
    exit;
}

// ✅ Fetch orders for riders
if ($role === 'delivery rider') {
    $sql = "SELECT Order_ID, Customer_ID, Book_ID, OrderDate, OrderType, Status FROM Orders WHERE Employee_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $employeeId);
    $stmt->execute();
    $result = $stmt->get_result();

    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    echo json_encode(["success" => true, "orders" => $orders]);
    exit;
}

// ✅ Fetch list of delivery riders
if ($role === 'staff' || $role === 'admin') {
    $sql = "SELECT Employee_ID, Username FROM Employees WHERE Role = 'Delivery Rider'";
    $result = $conn->query($sql);

    $riders = [];
    while ($row = $result->fetch_assoc()) {
        $riders[] = $row;
    }
    echo json_encode(["success" => true, "riders" => $riders]);
    exit;
}

// ✅ Fetch unassigned orders
if ($role === 'staff' || $role === 'admin') {
    $sql = "SELECT Order_ID, Customer_ID, Book_ID, OrderDate, OrderType, Status FROM Orders WHERE Employee_ID = 0 ORDER BY OrderDate DESC";
    $result = $conn->query($sql);

    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    echo json_encode(["success" => true, "unassigned_orders" => $orders]);
    exit;
}

// ✅ Assign rider to an order (staff/admin only)
if ($role === 'staff' || $role === 'admin') {
    $orderId = $_POST['order_id'] ?? 0;
    $riderId = $_POST['rider_id'] ?? 0;

    if (!$orderId || !$riderId) {
        echo json_encode(["success" => false, "error" => "Missing order ID or rider ID"]);
        exit;
    }

    // ✅ Check if order exists
    $checkStmt = $conn->prepare("SELECT Order_ID FROM Orders WHERE Order_ID = ?");
    $checkStmt->bind_param("i", $orderId);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    $checkStmt->close();

    if ($checkResult->num_rows === 0) {
        echo json_encode(["success" => false, "error" => "Order not found"]);
        exit;
    }

    // ✅ Assign rider to the order
    $stmt = $conn->prepare("UPDATE Orders SET Employee_ID = ? WHERE Order_ID = ?");
    $stmt->bind_param("ii", $riderId, $orderId);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Order assigned successfully"]);
    } else {
        echo json_encode(["success" => false, "error" => "Failed to assign rider: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
    exit;
}

$conn->close();
?>