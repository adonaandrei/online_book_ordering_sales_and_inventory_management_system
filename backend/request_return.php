<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/config.php';
header("Content-Type: application/json");

session_start();
$customerId = $_SESSION['customer_id'] ?? 0;

$action = $_POST['action'] ?? '';
$orderId = $_POST['order_id'] ?? 0;
$bookId = $_POST['book_id'] ?? 0;
$reason = $_POST['reason'] ?? '';

if ($action === "request_return") {
    // ✅ Check if the order is Delivered
    $stmt = $conn->prepare("SELECT Status, Employee_ID FROM Orders WHERE Order_ID = ? AND Customer_ID = ?");
    $stmt->bind_param("ii", $orderId, $customerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();
    $stmt->close();

    if (!$order || $order['Status'] !== 'Delivered') {
        echo json_encode(["success" => false, "error" => "Return only allowed for delivered orders"]);
        exit;
    }

    $employeeId = $order['Employee_ID'] ?? 0;

    // ✅ Insert the return request with the same delivery rider
    $stmt = $conn->prepare("INSERT INTO Returns (Order_ID, Book_ID, Customer_ID, Reason, Employee_ID) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiisi", $orderId, $bookId, $customerId, $reason, $employeeId);
    
    echo json_encode(["success" => $stmt->execute()]);
    $stmt->close();
}

$conn->close();
?>