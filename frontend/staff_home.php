<?php
session_start();
require_once __DIR__ . '/../backend/config.php';

// ✅ Ensure the user is logged in and is a staff member
$staffId = $_SESSION['employee_id'] ?? null;
$username = $_SESSION['username'] ?? 'Guest';

if (!$staffId) {
    die("<div class='error'>Error: You must be logged in to access the staff dashboard.</div>");
}

// ✅ Fetch assigned orders with full customer and book details
$sql = "SELECT o.Order_ID, o.OrderDate, o.OrderType, o.Status, o.TotalAmount,
               c.Name AS CustomerName, c.PhoneNumber, c.Address,
               b.Title AS BookTitle,
               e.Name AS RiderName
        FROM Orders o
        JOIN Customer c ON o.Customer_ID = c.Customer_ID
        JOIN Books b ON o.Book_ID = b.Book_ID
        LEFT JOIN Employees e ON o.Employee_ID = e.Employee_ID
        WHERE o.Employee_ID IS NOT NULL
        ORDER BY o.OrderDate DESC";


$stmt = $conn->prepare($sql);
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
  <meta charset="UTF-8" />
  <title>Manage Books</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url("images/loginbackground.png") no-repeat center center fixed;
      background-size: cover;
      margin: 0;
    }

    header {
      background: rgba(3, 12, 63, 0.95);
      color: white;
      padding: 1rem;
      text-align: center;
      font-size: 1.4rem;
      font-weight: bold;
    }

    nav {
      display: flex;
      justify-content: center;
      background: rgba(121, 134, 203, 0.95);
      flex-wrap: wrap;
    }

    nav a {
      color: white;
      text-decoration: none;
      padding: 12px 18px;
      font-size: 0.95rem;
      font-weight: 500;
    }

    nav a:hover {
      background: rgba(63, 81, 181, 0.9);
    }

    .welcome {
      text-align: center;
      padding: 20px;
      color: white;
      text-shadow: 2px 2px 4px #333;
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
      width: 290px;
      padding: 20px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.15);
      transition: transform 0.3s ease;
    }

    .order-box:hover {
      transform: scale(1.02);
    }

    .order-box p {
      font-size: 14px;
      margin: 6px 0;
    }

    .highlight {
      color: #ff9800;
      font-weight: bold;
    }

    .status-update {
      text-align: center;
      margin-top: 10px;
    }

    .status-btn {
      padding: 8px 14px;
      background: #4CAF50;
      color: white;
      border: none;
      border-radius: 8px;
      margin: 5px 5px 0;
      cursor: pointer;
      font-size: 13px;
      transition: background 0.3s;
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

    .error {
      color: red;
      font-weight: bold;
      text-align: center;
      margin: 20px;
    }

    @media screen and (max-width: 768px) {
      .order-box {
        width: 90%;
      }
    }
  </style>
</head>
<body>

<header>
    <h1>Staff Dashboard</h1>
</header>

<nav>
    <a href="staff_home.php">Home</a>
    <a href="assign_orders.php">Assign Orders</a>
    <a href="staff_returns.php">Return Orders</a>
    <a href="assign_returns.php">Assign Returns</a>
    <a href="admin_manage_books.php">Manage Books</a>
    <a href="/bookstore/backend/logout.php">Logout</a>
</nav>

<div class="welcome">
    <h2>Hello, <?= htmlspecialchars($username) ?>!</h2>
    <p>Assigned deliveries and their current status:</p>
</div>

<div class="order-container">
    <?php if (count($orders) > 0): ?>
        <?php foreach ($orders as $row): ?>
            <div class="order-box">
                 <p><strong>Customer Name:</strong> <span class="highlight"><?= htmlspecialchars($row['CustomerName']) ?></span></p>
                <p><strong>Book Title:</strong> <?= htmlspecialchars($row['BookTitle']) ?></p>
                <p><strong>Phone Number:</strong> <?= htmlspecialchars($row['PhoneNumber']) ?></p>
                <p><strong>Delivery Address:</strong> <?= htmlspecialchars($row['Address']) ?></p>
                <p><strong>Order Date:</strong> <?= htmlspecialchars($row['OrderDate']) ?></p>
                <p><strong>Order Type:</strong> <?= htmlspecialchars($row['OrderType']) ?></p>
                <p><strong>Status:</strong> <span class="highlight" id="status-<?= $row['Order_ID'] ?>"><?= htmlspecialchars($row['Status']) ?></span></p>
                <p><strong>Total Amount:</strong> ₱<?= htmlspecialchars(number_format($row['TotalAmount'], 2)) ?></p>
                <p><strong>Assigned Rider:</strong> <?= htmlspecialchars($row['RiderName'] ?? 'N/A') ?></p>

                <div class="status-update">
                    <button class="status-btn" data-order="<?= $row['Order_ID'] ?>" data-status="Preparing Your Order">Mark as Preparing</button>
                    <button class="status-btn" data-order="<?= $row['Order_ID'] ?>" data-status="Order is on the Way">Mark as On the Way</button>
                    <button class="status-btn" data-order="<?= $row['Order_ID'] ?>" data-status="Delivered">Mark as Delivered</button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-orders">There are no assigned orders at the moment.</div>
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