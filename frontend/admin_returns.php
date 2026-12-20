<?php
session_start();
require_once __DIR__ . '/../backend/config.php';

// Optional: Enforce role-based access if available
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("<div style='text-align:center; color:red; margin-top:40px;'>Access denied: Admins only.</div>");
}

$sql = "SELECT r.Return_ID, r.Order_ID, b.Title AS BookTitle, c.Name AS CustomerName, r.Reason, r.Request_Date
        FROM Returns r
        JOIN Books b ON r.Book_ID = b.Book_ID
        JOIN Customer c ON r.Customer_ID = c.Customer_ID
        WHERE r.Status = 'Endorsed to Admin'";
$result = $conn->query($sql);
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

    .returns-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      padding: 30px;
    }

    .return-box {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 12px;
      margin: 15px;
      width: 300px;
      padding: 20px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.15);
      transition: transform 0.3s ease;
    }

    .return-box:hover {
      transform: scale(1.02);
    }

    .return-box p {
      font-size: 14px;
      margin: 6px 0;
    }

    .highlight {
      color: #e91e63;
      font-weight: bold;
    }

    .btn {
      padding: 8px 14px;
      border: none;
      border-radius: 8px;
      margin: 6px 6px 0 0;
      cursor: pointer;
      font-size: 13px;
      transition: background 0.3s;
      color: white;
    }

    .confirm-btn {
      background-color: #4CAF50;
    }

    .confirm-btn:hover {
      background-color: #388E3C;
    }

    .reject-btn {
      background-color: #D32F2F;
    }

    .reject-btn:hover {
      background-color: #B71C1C;
    }

    .no-returns {
      text-align: center;
      font-size: 18px;
      color: white;
      margin-top: 40px;
      text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.4);
    }

    @media screen and (max-width: 768px) {
      .return-box {
        width: 90%;
      }
    }
  </style>
</head>
<body>

<header>
  <h1>Admin Dashboard</h1>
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

<div class="returns-container">
  <?php if ($result && $result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="return-box">
        <p><strong>Return ID:</strong> <span class="highlight"><?= $row['Return_ID'] ?></span></p>
        <p><strong>Order ID:</strong> <?= $row['Order_ID'] ?></p>
        <p><strong>Book Title:</strong> <?= htmlspecialchars($row['BookTitle']) ?></p>
        <p><strong>Customer Name:</strong> <?= htmlspecialchars($row['CustomerName']) ?></p>
        <p><strong>Reason:</strong> <?= htmlspecialchars($row['Reason']) ?></p>
        <p><strong>Date:</strong> <?= $row['Request_Date'] ?></p>
        <div>
          <button class="btn confirm-btn" data-return-id="<?= $row['Return_ID'] ?>" data-status="Completed">Confirm</button>
          <button class="btn reject-btn" data-return-id="<?= $row['Return_ID'] ?>" data-status="Rejected">Decline</button>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <div class="no-returns">No return requests to review at the moment.</div>
  <?php endif; ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(".confirm-btn, .reject-btn").click(function() {
  const returnId = $(this).data("return-id");
  const newStatus = $(this).data("status");

  $.post("../backend/handle_return_update.php", {
    return_id: returnId,
    status: newStatus
  }, function(response) {
    if (response.success) {
      alert("Return status updated successfully.");
      location.reload();
    } else {
      alert("Error: " + response.error);
    }
  }, "json");
});
</script>

</body>
</html>
