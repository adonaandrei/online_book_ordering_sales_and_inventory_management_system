<?php
session_start();
require_once __DIR__ . '/../backend/config.php';

$customerId = $_SESSION['customer_id'] ?? null;
$username = $_SESSION['username'] ?? 'Guest';

if (!$customerId) {
    die("<div class='error'>You must be logged in to view your return status.</div>");
}

$sql = "SELECT r.Return_ID, r.Order_ID, r.Reason, r.Status, r.Request_Date,
               b.Title AS BookTitle, e.Name AS RiderName
        FROM Returns r
        JOIN Books b ON r.Book_ID = b.Book_ID
        LEFT JOIN Employees e ON r.Employee_ID = e.Employee_ID
        WHERE r.Customer_ID = ?
        ORDER BY r.Request_Date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customerId);
$stmt->execute();
$result = $stmt->get_result();
$returns = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Return Status</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 0; background: #f4f4f4; }
    header { background: #333; color: white; padding: 15px; text-align: center; }
    nav { display: flex; justify-content: center; background: #4CAF50; }
    nav a { color: white; text-decoration: none; padding: 15px 20px; display: block; }
    nav a:hover { background: #388E3C; }
    .welcome { text-align: center; margin: 20px; }
    .container { max-width: 800px; margin: 30px auto; background: white; padding: 20px; border-radius: 10px; }
    h2 { margin-top: 0; }
    .return-box { border: 1px solid #ccc; border-radius: 8px; padding: 15px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    .return-box p { margin: 6px 0; font-size: 15px; }
    .highlight { font-weight: bold; color: #FF9800; }
    .status-pill {
      display: inline-block; padding: 5px 10px; border-radius: 20px; color: white; font-size: 12px;
    }
    .Pending { background: #FFC107; }
    .Approved { background: #2196F3; }
    .Rejected { background: #F44336; }
    .Completed { background: #4CAF50; }
  </style>
</head>
<body>

<header>
  <h1>Return Status</h1>
</header>

<nav>
  <a href="customer_home.php">Home</a>
  <a href="#">Categories</a>
  <a href="order_status.php">Order Status</a>
  <a href="return_status.php">Return Status</a>
  <a href="/bookstore/backend/logout.php">Logout</a>
</nav>

<div class="welcome">
  <h2>Hello, <?= htmlspecialchars($username) ?>!</h2>
  <p>Here are your recent return requests:</p>
</div>

<div class="container">
  <?php if (count($returns) > 0): ?>
    <?php foreach ($returns as $r): ?>
      <div class="return-box">
        <p><strong>Book:</strong> <span class="highlight"><?= htmlspecialchars($r['BookTitle']) ?></span></p>
        <p><strong>Order ID:</strong> <?= $r['Order_ID'] ?></p>
        <p><strong>Reason:</strong> <?= $r['Reason'] ?></p>
        <p><strong>Status:</strong>
          <span class="status-pill <?= $r['Status'] ?>"><?= $r['Status'] ?></span>
        </p>
        <p><strong>Requested On:</strong> <?= $r['Request_Date'] ?></p>
        <p><strong>Assigned Rider:</strong>
          <?= $r['RiderName'] ? htmlspecialchars($r['RiderName']) : 'Not assigned yet' ?>
        </p>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p style="text-align:center;">You have no return requests yet.</p>
  <?php endif; ?>
</div>

</body>
</html>