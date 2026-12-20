<?php 
require_once __DIR__ . '/../backend/config.php';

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
      padding: 25px 15px;
      border-radius: 12px;
      color: white;
      text-shadow: 2px 2px 6px #333;
      max-width: 900px;
      margin: auto;
    }

    .order-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      padding: 20px;
    }

    .order-box {
      background: rgba(255, 255, 255, 0.97);
      border-radius: 12px;
      margin: 15px;
      width: 300px;
      padding: 20px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.15);
      transition: transform 0.3s;
    }

    .order-box:hover {
      transform: scale(1.02);
    }

    .order-box p {
      margin: 6px 0;
      font-size: 14px;
      color: #333;
    }

    .highlight {
      color: #2196F3;
      font-weight: bold;
    }

    .status-update {
      text-align: center;
      margin-top: 10px;
    }

    .status-btn {
      padding: 8px 12px;
      background: #4CAF50;
      color: white;
      border: none;
      border-radius: 6px;
      margin: 4px;
      font-size: 13px;
      cursor: pointer;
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
      text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
    }
  </style>
</head>
<body>

<header>
  Admin Dashboard
</header>

<nav>
  <a href="admin_home.php">Home</a>
  <a href="assign_orders.php">Assign Orders</a>
  <a href="admin_returns.php">Returns</a>
  <a href="assign_returns.php">Assign Returns</a>
  <a href="admin_add_employee.php">Create Employee</a>
  <a href="admin_manage_books.php">Manage Books</a>
  <a href="sales_report.php">Sales Report</a>
</nav>

<div class="welcome">
  <h2>Welcome, Admin!</h2>
  <p>Below are all assigned orders. You can update their status here:</p>
</div>

<div class="order-container">
  <?php if (count($orders) > 0): ?>
    <?php foreach ($orders as $row): ?>
      <div class="order-box">
        <p><strong>Customer:</strong> <span class="highlight"><?= htmlspecialchars($row['CustomerName']) ?></span></p>
        <p><strong>Book:</strong> <?= htmlspecialchars($row['BookTitle']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($row['PhoneNumber']) ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($row['Address']) ?></p>
        <p><strong>Date:</strong> <?= htmlspecialchars($row['OrderDate']) ?></p>
        <p><strong>Type:</strong> <?= htmlspecialchars($row['OrderType']) ?></p>
        <p><strong>Status:</strong> <span class="highlight" id="status-<?= $row['Order_ID'] ?>"><?= htmlspecialchars($row['Status']) ?></span></p>
        <p><strong>Amount:</strong> ₱<?= htmlspecialchars(number_format($row['TotalAmount'], 2)) ?></p>
        <p><strong>Rider:</strong> <?= htmlspecialchars($row['RiderName'] ?? 'N/A') ?></p>

        <div class="status-update">
          <button class="status-btn" data-order="<?= $row['Order_ID'] ?>" data-status="Preparing Your Order">Preparing</button>
          <button class="status-btn" data-order="<?= $row['Order_ID'] ?>" data-status="Order is on the Way">On the Way</button>
          <button class="status-btn" data-order="<?= $row['Order_ID'] ?>" data-status="Delivered">Delivered</button>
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
      dataType: "json",
      data: { order_id: orderId, status: newStatus },
      success: function(response) {
        if (response.success) {
          $("#status-" + orderId).text(newStatus);
        } else {
          alert("Error updating status: " + response.error);
        }
      },
      error: function() {
        alert("Unexpected error. Please check the backend response.");
      }
    });
  });
});
</script>

</body>
</html>
