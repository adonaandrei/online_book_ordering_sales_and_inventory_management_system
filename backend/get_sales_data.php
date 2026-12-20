<?php
require_once __DIR__ . '/config.php';

header("Content-Type: application/json");

$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';
$paymentFilter = $_GET['payment'] ?? 'All';

$query = "SELECT Order_ID, OrderDate, Customer_ID, Payment_Method, TotalAmount FROM Orders WHERE OrderDate BETWEEN ? AND ?";
$params = [$startDate, $endDate];

if ($paymentFilter !== 'All') {
    $query .= " AND Payment_Method = ?";
    $params[] = $paymentFilter;
}

$stmt = $conn->prepare($query);
$stmt->bind_param(str_repeat('s', count($params)), ...$params);
$stmt->execute();

$result = $stmt->get_result();
$orders = [];
$totalOrders = 0;
$totalSales = 0;

while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
    $totalOrders++;
    $totalSales += $row['TotalAmount'];
}

echo json_encode([
    "total_orders" => $totalOrders,
    "total_sales" => number_format($totalSales, 2),
    "orders" => $orders
]);

$stmt->close();
$conn->close();
?>