<?php
session_start();
require_once __DIR__ . '/../backend/config.php';

$riderId = $_SESSION['employee_id'] ?? null;
$username = $_SESSION['username'] ?? 'Guest';

if (!$riderId) {
    die("<div class='error'>Error: You must be logged in to access rider dashboard.</div>");
}

$sql = "SELECT o.Order_ID, c.Name AS CustomerName, o.OrderDate, o.OrderType, o.Status, 
               c.Address, c.PhoneNumber, o.TotalAmount 
        FROM Orders o
        JOIN Customer c ON o.Customer_ID = c.Customer_ID
        WHERE o.Employee_ID = ? 
        ORDER BY o.OrderDate DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $riderId);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rider Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background: url("../frontend/images/loginbackground.png") no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background: rgb(165, 39, 39);
            color: white;
            padding: 0.6rem 1rem;
            text-align: center;
            font-size: 1.6rem;
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            background: rgb(224, 86, 86);
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 15px 20px;
            display: block;
            font-weight: bold;
        }

        nav a:hover {
            background: rgba(63, 81, 181, 0.9);
        }

        .welcome {
            text-align: center;
            padding: 20px;
            border-radius: 12px;
            color: white;
            text-shadow: 4px 4px 8px #333;
            max-width: 700px;
            margin: 30px auto 10px;
        }

        .order-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 20px;
        }

        .order-box {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            margin: 15px;
            width: 280px;
            padding: 20px;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.15);
            text-align: left;
            transition: transform 0.3s;
        }

        .order-box:hover {
            transform: scale(1.03);
        }

        .order-box p {
            font-size: 14px;
            margin: 5px 0;
        }

        .highlight {
            color: #ff9800;
            font-weight: bold;
        }

        .status-update {
            text-align: center;
            margin-top: 15px;
        }

        .status-btn {
            padding: 8px 14px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 8px;
            margin: 5px 6px;
            cursor: pointer;
            transition: background 0.3s ease;
            font-size: 13px;
        }

        .status-btn:hover {
            background: #388E3C;
        }

        .no-orders {
            text-align: center;
            font-size: 18px;
            color: white;
            margin-top: 40px;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.4);
        }
    </style>
</head>
<body>

<header>
    Rider Dashboard
</header>

<nav>
    <a href="rider_home.php">Home</a>
    <a href="rider_returns.php">Assigned Returns</a>
    <a href="/bookstore/backend/logout.php">Logout</a>
</nav>

<div class="welcome">
    <h2>Hello, <?= htmlspecialchars($username) ?>!</h2>
    <p>Here are your assigned orders:</p>
</div>

<div class="order-container">
    <?php if (count($orders) > 0): ?>
        <?php foreach ($orders as $row): ?>
            <div class="order-box">
                <p><strong>Customer Name:</strong> <span class="highlight"><?= htmlspecialchars($row['CustomerName']) ?></span></p>
                <p><strong>Order Date:</strong> <?= htmlspecialchars($row['OrderDate']) ?></p>
                <p><strong>Order Type:</strong> <?= htmlspecialchars($row['OrderType']) ?></p>
                <p><strong>Status:</strong> <span class="highlight" id="status-<?= $row['Order_ID'] ?>"><?= htmlspecialchars($row['Status']) ?></span></p>
                <p><strong>Delivery Address:</strong> <?= htmlspecialchars($row['Address']) ?></p>
                <p><strong>Phone Number:</strong> <?= htmlspecialchars($row['PhoneNumber']) ?></p>
                <p><strong>Total Amount:</strong> ₱<?= htmlspecialchars(number_format($row['TotalAmount'], 2)) ?></p>
                <div class="status-update">
                    <button class="status-btn" data-order="<?= $row['Order_ID'] ?>" data-status="Order is on the Way">Mark as On the Way</button>
                    <button class="status-btn" data-order="<?= $row['Order_ID'] ?>" data-status="Delivered">Mark as Delivered</button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-orders">You have no assigned deliveries at the moment.</div>
    <?php endif; ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $(".status-btn").click(function() {
        let orderId = $(this).data("order");
        let newStatus = $(this).data("status");

        $.ajax({
            url: "../backend/update_order_status.php",
            type: "POST",
            data: { order_id: orderId, status: newStatus },
            success: function(response) {
                if (response.success) {
                    $("#status-" + orderId).text(newStatus);
                } else {
                    alert("Error updating status: " + response.error);
                }
            }
        });
    });
});
</script>

</body>
</html>
