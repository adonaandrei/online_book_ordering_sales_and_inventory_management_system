<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/php-error.log');

session_start();
header("Content-Type: application/json");
require_once __DIR__ . '/../backend/config.php';

if (!$conn) {
    echo json_encode(["success" => false, "error" => "Database connection failed."]);
    exit;
}

$customerId = $_SESSION['customer_id'] ?? null;

try {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        echo json_encode(["success" => false, "error" => "Invalid request method."]);
        exit;
    }

    if (!$customerId) {
        echo json_encode(["success" => false, "error" => "User not logged in."]);
        exit;
    }

    $bookId        = (int) ($_POST['book_id'] ?? 0);
    $quantity      = (int) ($_POST['quantity'] ?? 1);
    $discountType  = $_POST['discount_type'] ?? 'None';
    $orderType     = $_POST['order_type'] ?? 'Standard';
    $paymentMethod = $_POST['payment_method'] ?? 'Cash on Delivery';
    $orderDate     = date('Y-m-d');

    if ($quantity < 1) {
        echo json_encode(["success" => false, "error" => "Quantity must be at least 1."]);
        exit;
    }

    $validOrderTypes = ['Pooling', 'Standard', 'Priority'];
    $validPaymentMethods = ['Cash on Delivery', 'Gcash', 'Credit Card'];
    $orderType = in_array($orderType, $validOrderTypes, true) ? $orderType : 'Standard';
    $paymentMethod = in_array($paymentMethod, $validPaymentMethods, true) ? $paymentMethod : 'Cash on Delivery';

    $bookCheck = $conn->prepare("SELECT Price, Stock FROM Books WHERE Book_ID = ?");
    $bookCheck->bind_param("i", $bookId);
    $bookCheck->execute();
    $bookCheck->bind_result($price, $stock);
    $bookCheck->fetch();
    $bookCheck->close();

    if (!$price || $price <= 0) {
        echo json_encode(["success" => false, "error" => "Invalid book or price."]);
        exit;
    }

    if ($quantity > $stock) {
        echo json_encode(["success" => false, "error" => "Requested quantity exceeds available stock."]);
        exit;
    }

    $checkCustomer = $conn->prepare("SELECT Customer_ID FROM Customer WHERE Customer_ID = ?");
    $checkCustomer->bind_param("i", $customerId);
    $checkCustomer->execute();
    $customerResult = $checkCustomer->get_result();
    $checkCustomer->close();

    if ($customerResult->num_rows === 0) {
        echo json_encode(["success" => false, "error" => "Invalid Customer ID."]);
        exit;
    }

    $validDiscounts = ['Student', 'Senior', 'PWD'];
    $discountType = in_array($discountType, $validDiscounts) ? $discountType : 'None';
    $discountRate = ($discountType !== 'None') ? 20 : 0;

    $conn->begin_transaction();
    $stmt = $conn->prepare("
        INSERT INTO Orders
        (Customer_ID, Book_ID, Price, Quantity, OrderDate, DiscountType, DiscountRate, OrderType, Payment_Method, Employee_ID)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)
    ");

    if (!$stmt) {
        echo json_encode(["success" => false, "error" => "SQL Error: " . $conn->error]);
        exit;
    }

    $stmt->bind_param(
        "iidississ",
        $customerId,
        $bookId,
        $price,
        $quantity,
        $orderDate,
        $discountType,
        $discountRate,
        $orderType,
        $paymentMethod
    );

    if ($stmt->execute()) {
        $stockStmt = $conn->prepare("UPDATE Books SET Stock = Stock - ? WHERE Book_ID = ? AND Stock >= ?");
        $stockStmt->bind_param("iii", $quantity, $bookId, $quantity);
        if (!$stockStmt->execute() || $stockStmt->affected_rows !== 1) {
            $stockStmt->close();
            $stmt->close();
            $conn->rollback();
            echo json_encode(["success" => false, "error" => "Unable to reserve the requested stock."]);
            exit;
        }
        $stockStmt->close();
        $conn->commit();
        echo json_encode(["success" => true, "order_id" => $stmt->insert_id]);
    } else {
        $conn->rollback();
        echo json_encode(["success" => false, "error" => "Order failed: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
    exit;
}