<?php
session_start();
require_once __DIR__ . '/../backend/config.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Temporary session for development
if (!isset($_SESSION['role'])) {
    $_SESSION['role'] = 'admin'; // Remove in production
}

if (!in_array(strtolower($_SESSION['role']), ['admin', 'staff'])) {
    die("Access denied");
}

// Fetch return requests and riders
$sql = "SELECT r.Return_ID, r.Order_ID, r.Book_ID, r.Reason, r.Status, r.Request_Date,
               b.Title AS BookTitle, c.Name AS CustomerName
        FROM Returns r
        JOIN Books b ON r.Book_ID = b.Book_ID
        JOIN Customer c ON r.Customer_ID = c.Customer_ID
        WHERE r.Employee_ID = 0
        ORDER BY r.Request_Date DESC";
$returns = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);

$riders = $conn->query("SELECT Employee_ID, Name FROM Employees WHERE Role = 'Delivery Rider'")
               ->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Assign Riders to Returns</title>
  <style>
    * {
        box-sizing: border-box;
    }
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: url('images/loginbackground.png') no-repeat center center fixed;
        background-size: cover;
    }

    header {
        background: rgba(3, 12, 63, 0.95);
        color: white;
        padding: 1rem;
        text-align: center;
        font-size: 1.6rem;
        font-weight: bold;
    }

    nav {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        background: rgba(121, 134, 203, 0.95);
    }

    nav a {
        color: white;
        padding: 15px 20px;
        text-decoration: none;
        transition: background 0.3s;
        font-weight: 500;
    }

    nav a:hover {
        background: rgba(92, 107, 192, 0.95);
    }

    .container {
        max-width: 1000px;
        margin: 40px auto;
        background: rgba(255, 255, 255, 0.95);
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 30px;
    }

    .return-box {
        background: #f9f9f9;
        border: 1px solid #ddd;
        border-left: 6px solid #5c6bc0;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 12px;
        box-shadow: 0 5px 12px rgba(0, 0, 0, 0.05);
    }

    .return-box p {
        margin: 6px 0;
    }

    .return-box label {
        font-weight: 500;
        display: block;
        margin-top: 10px;
        color: #444;
    }

    select {
        padding: 10px;
        border-radius: 10px;
        border: 1px solid #ccc;
        width: 100%;
        margin-top: 5px;
    }

    .assign-btn {
        margin-top: 10px;
        padding: 10px 20px;
        background: linear-gradient(to right, #ff9800, #ffb74d);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .assign-btn:hover {
        background: linear-gradient(to right, #fb8c00, #ffa726);
    }

    .no-returns {
        text-align: center;
        font-size: 1.1rem;
        color: #777;
    }
  </style>
</head>
<body>

<header>
  <?= $_SESSION['role'] === 'admin' ? 'ADMIN DASHBOARD' : 'STAFF DASHBOARD'; ?>
</header>
<nav>
  <?php $role = strtolower($_SESSION['role']); ?>
  <?php if ($role === 'admin'): ?>
    <a href="admin_home.php">Home</a>
    <a href="assign_orders.php">Assign Orders</a>
    <a href="admin_returns.php">Returns</a>
    <a href="assign_returns.php">Assign Returns</a>
    <a href="admin_add_employee.php">Create Employee</a>
    <a href="admin_manage_books.php">Manage Books</a>
    <a href="sales_report.php">Sales Report</a>
  <?php elseif ($role === 'staff'): ?>
    <a href="staff_home.php">Home</a>
    <a href="assign_orders.php">Assign Orders</a>
    <a href="staff_returns.php">Return Orders</a>
    <a href="assign_returns.php">Assign Returns</a>
    <a href="admin_manage_books.php">Manage Books</a>
    <a href="/bookstore/backend/logout.php">Logout</a>
  <?php endif; ?>
</nav>

<div class="container">
  <h2>Pending Return Requests</h2>

  <?php if (count($returns) > 0): ?>
    <?php foreach ($returns as $r): ?>
      <div class="return-box">
        <p><strong>Return ID:</strong> <?= $r['Return_ID'] ?></p>
        <p><strong>Book:</strong> <?= htmlspecialchars($r['BookTitle']) ?></p>
        <p><strong>Customer:</strong> <?= htmlspecialchars($r['CustomerName']) ?></p>
        <p><strong>Reason:</strong> <?= htmlspecialchars($r['Reason']) ?></p>

        <label for="rider<?= $r['Return_ID'] ?>">Assign Rider:</label>
        <select id="rider<?= $r['Return_ID'] ?>" class="rider-select" data-return-id="<?= $r['Return_ID'] ?>">
          <option value="">Select a rider</option>
          <?php foreach ($riders as $rider): ?>
            <option value="<?= $rider['Employee_ID'] ?>"><?= htmlspecialchars($rider['Name']) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="assign-btn">Assign</button>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p class="no-returns">No return requests waiting for rider assignment.</p>
  <?php endif; ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
  $(".assign-btn").click(function() {
    const box = $(this).closest(".return-box");
    const select = box.find(".rider-select");
    const returnId = select.data("return-id");
    const riderId = select.val();

    if (!riderId) {
      alert("Please select a rider first.");
      return;
    }

    $.post("../backend/assign_return_rider.php", {
      return_id: returnId,
      employee_id: riderId
    }, function(response) {
      if (response.success) {
        alert("✅ Rider assigned successfully!");
        box.slideUp();
      } else {
        alert("❌ " + response.error);
      }
    }, "json");
  });
});
</script>

</body>
</html>
