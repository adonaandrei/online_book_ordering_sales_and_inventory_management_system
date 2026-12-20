<?php
session_start();
require_once __DIR__ . '/../backend/config.php';

$customerId = $_SESSION['customer_id'] ?? null;
$username = $_SESSION['username'] ?? 'Guest';

if (!$customerId) {
    die("<div class='error'>Error: You must be logged in to view your order status.</div>");
}

$sql = "SELECT o.Order_ID, b.Book_ID, b.Title AS BookTitle, o.OrderDate, o.OrderType, o.Price, o.TotalAmount, 
               c.Address, c.PhoneNumber, o.Status
        FROM Orders o
        JOIN Customer c ON o.Customer_ID = c.Customer_ID
        JOIN Books b ON o.Book_ID = b.Book_ID
        WHERE o.Customer_ID = ?
          AND o.Order_ID NOT IN (SELECT Order_ID FROM Returns WHERE Customer_ID = ?)
        ORDER BY o.OrderDate DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $customerId, $customerId);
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
  <title>Order Status</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: url("../frontend/images/loginbackground.png") no-repeat center center fixed;
      background-size: cover;
      margin: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    header {
      background: rgb(135, 203, 185);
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
      background: rgb(62, 143, 121);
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
      margin: 20px;
      color: white;
      text-shadow: 4px 4px 8px #333;
    }

    .order-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      max-width: 1200px;
      margin: 0 auto 40px;
    }

    .order-box {
      background: rgba(255, 255, 255, 0.95);
      border: 1px solid #ccc;
      border-radius: 10px;
      padding: 20px;
      width: 350px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
      flex-shrink: 0;
    }

    .order-box p {
      margin: 8px 0;
      font-size: 15px;
    }

    .highlight {
      color: #ff9800;
      font-weight: bold;
    }

    .error {
      color: red;
      font-weight: bold;
      text-align: center;
    }

    .no-orders {
      text-align: center;
      font-size: 18px;
      color: #fff;
      background: rgba(0, 0, 0, 0.5);
      padding: 20px;
      border-radius: 8px;
      margin-top: 30px;
    }

    .btn {
      padding: 8px 15px;
      border: none;
      color: white;
      background: #FF9800;
      border-radius: 5px;
      cursor: pointer;
      margin-top: 10px;
    }

    .btn:hover {
      background: #F57C00;
    }

    #modalOverlay {
      display: none;
      position: fixed;
      top: 0; left: 0; width: 100%; height: 100%;
      background: rgba(0,0,0,0.4);
      z-index: 999;
    }

    #returnModal {
      display: none;
      position: fixed;
      top: 20%; left: 50%;
      transform: translateX(-50%);
      background: #fff;
      border-radius: 6px;
      padding: 25px 20px;
      box-shadow: 0 0 8px rgba(0,0,0,0.2);
      z-index: 1000;
      width: 90%;
      max-width: 380px;
      font-family: Arial, sans-serif;
    }

    #returnModal h3 {
      margin-top: 0;
      font-weight: bold;
    }

    #returnModal label {
      display: block;
      margin-bottom: 6px;
    }

    #returnModal select {
      width: 100%;
      padding: 8px;
      font-size: 14px;
      border-radius: 4px;
      border: 1px solid #ccc;
    }

    #returnModal .btn {
      margin-top: 20px;
      margin-left: 10px;
    }
  </style>
</head>
<body>

<header>
  <h1>Welcome to the Bookstore</h1>
</header>

<nav>
  <a href="customer_home.php">Home</a>
  <a href="order_status.php">Order Status</a>
  <a href="return_status.php">Return Status</a>
  <a href="/bookstore/backend/logout.php">Logout</a>
</nav>

<div class="welcome">
  <h2>Hello, <?= htmlspecialchars($username) ?>!</h2>
  <p>Here are your recent orders:</p>
</div>

<div class="order-container">
  <?php if (count($orders) > 0): ?>
    <?php foreach ($orders as $row): ?>
      <?php
        $orderId = $row['Order_ID'];
        $bookTitle = $row['BookTitle'];
        $orderDate = $row['OrderDate'];
        $orderType = $row['OrderType'];
        $price = $row['Price'];
        $totalAmount = $row['TotalAmount'];
        $address = $row['Address'];
        $phoneNumber = $row['PhoneNumber'];
        $orderStatus = $row['Status'];
        $deliveryDays = ($orderType === "Priority") ? 2 : (($orderType === "Pooling") ? 5 : 3);
        $expectedDelivery = date('Y-m-d', strtotime($orderDate . " + $deliveryDays days"));
      ?>
      <div class="order-box">
        <p><strong>Order ID:</strong> <span class="highlight"><?= htmlspecialchars($orderId) ?></span></p>
        <p><strong>Book Title:</strong> <span class="highlight"><?= htmlspecialchars($bookTitle) ?></span></p>
        <p><strong>Order Date:</strong> <?= htmlspecialchars($orderDate) ?></p>
        <p><strong>Expected Delivery:</strong> <?= htmlspecialchars($expectedDelivery) ?></p>
        <p><strong>Order Type:</strong> <?= htmlspecialchars($orderType) ?></p>
        <p><strong>Price:</strong> ₱<?= htmlspecialchars(number_format($price, 2)) ?></p>
        <p><strong>Total Amount:</strong> ₱<?= htmlspecialchars(number_format($totalAmount, 2)) ?></p>
        <p><strong>Delivery Address:</strong> <?= htmlspecialchars($address) ?></p>
        <p><strong>Phone Number:</strong> <?= htmlspecialchars($phoneNumber) ?></p>
        <p><strong>Status:</strong> <span class="highlight"><?= htmlspecialchars($orderStatus) ?></span></p>

        <?php if ($orderStatus === 'Delivered'): ?>
          <button class="btn request-return"
            data-order-id="<?= $row['Order_ID'] ?>"
            data-book-id="<?= $row['Book_ID'] ?>">Request Return</button>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="no-orders">You have not placed any orders yet.</div>
  <?php endif; ?>
</div>

<!-- Modal Overlay -->
<div id="modalOverlay"></div>

<!-- Return Modal -->
<div id="returnModal">
  <h3>Return Request</h3>
  <label for="returnReason">Select reason:</label>
  <select id="returnReason">
    <option value="Wrong Item">Wrong Item</option>
    <option value="Damaged Item">Damaged Item</option>
    <option value="Changed my mind">Changed my mind</option>
  </select>
  <div style="margin-top:18px; text-align:right;">
    <button id="cancelReturn" class="btn" style="background:#ccc; color:#333;">Cancel</button>
    <button id="submitReturn" class="btn" style="background:#FF9800;">Submit</button>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let selectedOrderId = null;
let selectedBookId = null;

$(".request-return").click(function () {
  selectedOrderId = $(this).data("order-id");
  selectedBookId = $(this).data("book-id");

  $("#modalOverlay").fadeIn(100);
  $("#returnModal").fadeIn(150);
});

$("#cancelReturn").click(function () {
  $("#modalOverlay, #returnModal").fadeOut();
});

$("#submitReturn").click(function () {
  const reasonText = $("#returnReason").val();

  $.post("../backend/request_return.php", {
    order_id: selectedOrderId,
    book_id: selectedBookId,
    reason: reasonText,
    action: "request_return"
  }, function (response) {
    alert(response.success ? "✅ Return request submitted!" : "❌ Error: " + response.error);
    $("#modalOverlay, #returnModal").fadeOut();
  }, "json");
});
</script>

</body>
</html>
