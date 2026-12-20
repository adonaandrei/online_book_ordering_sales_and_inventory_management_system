<?php
session_start();
require_once __DIR__ . '/../backend/config.php';

$sql = "SELECT r.Return_ID, r.Order_ID, b.Title AS BookTitle, c.Name AS CustomerName, r.Reason, r.Request_Date
        FROM Returns r
        JOIN Books b ON r.Book_ID = b.Book_ID
        JOIN Customer c ON r.Customer_ID = c.Customer_ID
        WHERE r.Status = 'Pending'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff – Returns</title>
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
      background: #2196F3;
      color: white;
      border: none;
      border-radius: 8px;
      margin-top: 10px;
      cursor: pointer;
      font-size: 13px;
      transition: background 0.3s;
    }

    .btn:hover {
      background: #1976D2;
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

<div class="returns-container">
  <?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="return-box">
        <p><strong>Return ID:</strong> <span class="highlight"><?= $row['Return_ID'] ?></span></p>
        <p><strong>Order ID:</strong> <?= $row['Order_ID'] ?></p>
        <p><strong>Book Title:</strong> <?= htmlspecialchars($row['BookTitle']) ?></p>
        <p><strong>Customer Name:</strong> <?= htmlspecialchars($row['CustomerName']) ?></p>
        <p><strong>Reason:</strong> <?= htmlspecialchars($row['Reason']) ?></p>
        <p><strong>Date:</strong> <?= $row['Request_Date'] ?></p>
        <button class="btn endorse-btn" data-return-id="<?= $row['Return_ID'] ?>">Endorse to Admin</button>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <div class="no-returns">There are no pending return requests at the moment.</div>
  <?php endif; ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(".endorse-btn").click(function() {
  const returnId = $(this).data("return-id");
  $.post("../backend/handle_return_update.php", {
    return_id: returnId,
    status: "Endorsed to Admin"
  }, function(response) {
    if (response.success) {
      alert("Return endorsed.");
      location.reload();
    } else {
      alert("Error: " + response.error);
    }
  }, "json");
});
</script>

</body>
</html>
