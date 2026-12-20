<?php
session_start();
require_once __DIR__ . '/../backend/config.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

// ✅ Dev mode access override (For development purposes)
if (!isset($_SESSION['role'])) {
    $_SESSION['role'] = 'admin';
    $_SESSION['username'] = 'DevUser';
}

$role = strtolower($_SESSION['role'] ?? '');
$username = $_SESSION['username'] ?? 'Guest';

// ✅ Ensure admin/staff access only
if (!in_array($role, ['admin', 'staff'])) {
    die("<div class='error'>Error: Unauthorized access.</div>");
}

// ✅ Fetch available riders
$riders = [];
$riderStmt = $conn->prepare("SELECT Employee_ID, Username FROM Employees WHERE Role = 'Delivery Rider'");
$riderStmt->execute();
$riderResult = $riderStmt->get_result();
while ($rider = $riderResult->fetch_assoc()) {
    $riders[] = $rider;
}
$riderStmt->close();

// ✅ Fetch orders based on role
$orders = [];
$sql = ($role === 'staff' || $role === 'admin') 
    ? "SELECT o.Order_ID, o.OrderDate, o.OrderType, o.Status, o.TotalAmount,
              c.Name AS CustomerName, c.PhoneNumber, c.Address,
              b.Title AS BookTitle,
              e.Name AS RiderName
       FROM Orders o
       JOIN Customer c ON o.Customer_ID = c.Customer_ID
       JOIN Books b ON o.Book_ID = b.Book_ID
       LEFT JOIN Employees e ON o.Employee_ID = e.Employee_ID
       WHERE o.Employee_ID = 0
       ORDER BY o.OrderDate DESC"
    : "SELECT Order_ID, Customer_ID, Book_ID, OrderDate, OrderType, Status FROM Orders WHERE Employee_ID = ?";

$stmt = $conn->prepare($sql);
if ($role === 'delivery rider') {
    $stmt->bind_param("i", $_SESSION['employee_id']);
}
$stmt->execute();
$result = $stmt->get_result();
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
        .order-container { 
            display: flex; 
            flex-wrap: wrap; 
            justify-content: center; 
            gap: 20px; 
            padding: 20px; 
        }
        .order-box { 
            background: rgba(255, 255, 255, 0.9); 
            border-radius: 12px; 
            padding: 20px; 
            width: 350px; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
        }
        .highlight { color: #2196F3; font-weight: bold; }
        .assign-rider { text-align: center; margin-top: 10px; }
        .assign-btn { padding: 10px 15px; background: #4CAF50; color: white; border-radius: 8px; cursor: pointer; }
    </style>
</head>
<body>

<header>
  <?= $_SESSION['role'] === 'admin' ? 'ADMIN DASHBOARD' : 'STAFF DASHBOARD'; ?>
</header>

<nav>
  <?php if ($_SESSION['role'] === 'admin'): ?>
    <a href="admin_home.php">Home</a>
    <a href="assign_orders.php">Assign Orders</a>
    <a href="admin_returns.php">Returns</a>
    <a href="assign_returns.php">Assign Returns</a>
    <a href="admin_add_employee.php">Create Employee</a>
    <a href="admin_manage_books.php">Manage Books</a>
    <a href="sales_report.php">Sales Report</a>
  <?php else: ?>
    <a href="staff_home.php">Home</a>
    <a href="assign_orders.php">Assign Orders</a>
    <a href="staff_returns.php">Return Orders</a>
    <a href="assign_returns.php">Assign Returns</a>
    <a href="admin_manage_books.php">Manage Books</a>
    <a href="/bookstore/backend/logout.php">Logout</a>
  <?php endif; ?>
</nav>


<div class="order-container">
    <?php if (count($orders) > 0): ?>
        <?php foreach ($orders as $row): ?>
            <div class="order-box">
                <p><strong>Customer:</strong> <span class="highlight"><?= htmlspecialchars($row['CustomerName']) ?></span></p>
                <p><strong>Book:</strong> <?= htmlspecialchars($row['BookTitle']) ?></p>
                <p><strong>Order Date:</strong> <?= htmlspecialchars($row['OrderDate']) ?></p>
                <p><strong>Status:</strong> <span class="highlight"><?= htmlspecialchars($row['Status']) ?></span></p>

                <div class="assign-rider">
                    <label for="rider-<?= $row['Order_ID'] ?>">Assign Rider:</label>
                    <select id="rider-<?= $row['Order_ID'] ?>">
                        <option value="">Select Rider</option>
                        <?php foreach ($riders as $rider): ?>
                            <option value="<?= $rider['Employee_ID'] ?>"><?= htmlspecialchars($rider['Username']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="assign-btn" data-order="<?= $row['Order_ID'] ?>">Assign</button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="error">No unassigned orders available.</div>
    <?php endif; ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $(".assign-btn").click(function() {
        const orderId = $(this).data("order");
        const riderId = $("#rider-" + orderId).val();

        if (!riderId) {
            alert("Please select a rider.");
            return;
        }

        $.ajax({
            url: "../backend/assign_order.php",
            type: "POST",
            data: { order_id: orderId, rider_id: riderId },
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    alert("Order assigned successfully!");
                    location.reload();
                } else {
                    alert("Error assigning order: " + response.error);
                }
            }
        });
    });
});
</script>

</body>
</html>