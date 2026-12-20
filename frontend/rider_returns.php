<?php
session_start();
require_once __DIR__ . '/../backend/config.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

// ✅ Ensure the user is a logged-in rider
$riderId = $_SESSION['employee_id'] ?? null;
$username = $_SESSION['username'] ?? 'Guest';

if (!$riderId) {
    die("<div class='error'>Error: You must be logged in to access the returns dashboard.</div>");
}

// 🔍 Fetch returns assigned to this rider
$sql = "SELECT r.Return_ID, r.Order_ID, r.Reason, r.Status, r.Request_Date,
               b.Title AS BookTitle, c.Name AS CustomerName, c.Address, c.PhoneNumber
        FROM Returns r
        JOIN Books b ON r.Book_ID = b.Book_ID
        JOIN Customer c ON r.Customer_ID = c.Customer_ID
        WHERE r.Employee_ID = ?
        ORDER BY r.Request_Date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $riderId);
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
    .container { max-width: 900px; margin: 30px auto; background: white; padding: 20px; border-radius: 10px; }
    .return-box { background: #fff; border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; border-radius: 6px; box-shadow: 0 1px 4px rgba(0,0,0,0.1); }
    .return-box p { margin: 8px 0; }
    .status-pill {
      display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 13px; color: white;
    }
    .Pending { background: #FFC107; }
    .Approved { background: #2196F3; }
    .Rejected { background: #F44336; }
    .Completed { background: #4CAF50; }
    .PickUp { background: #9C27B0; }
    .no-returns { text-align: center; font-size: 18px; color: #777; margin-top: 40px; }
    .welcome { text-align: center; margin: 20px; }
    .highlight { color: #4CAF50; font-weight: bold; }
    .error { color: red; font-weight: bold; text-align: center; }
  </style>
</head>
<body>

<header>
  <h1>Assigned Returns</h1>
</header>

<nav>
    <a href="rider_home.php">Home</a>
    <a href="rider_returns.php">Assigned Returns</a>
    <a href="/bookstore/backend/logout.php">Logout</a>
</nav>

<div class="welcome">
  <h2>Welcome, <?= htmlspecialchars($username) ?>!</h2>
  <p>Here are the return requests assigned to you:</p>
</div>

<div class="container">
  <?php if (count($returns) > 0): ?>
    <?php foreach ($returns as $r): ?>
      <div class="return-box">
        <p><strong>Return ID:</strong> <?= $r['Return_ID'] ?></p>
        <p><strong>Book Title:</strong> <?= htmlspecialchars($r['BookTitle']) ?></p>
        <p><strong>Customer:</strong> <?= htmlspecialchars($r['CustomerName']) ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($r['Address']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($r['PhoneNumber']) ?></p>
        <p><strong>Reason:</strong> <?= htmlspecialchars($r['Reason']) ?></p>
        <p><strong>Status:</strong>
          <span class="status-pill <?= str_replace(' ', '', $r['Status']) ?>"><?= $r['Status'] ?></span>
        </p>
        <p><strong>Requested On:</strong> <?= $r['Request_Date'] ?></p>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="no-returns">📦 You currently have no return pickups assigned.</div>
  <?php endif; ?>
</div>

</body>
</html>