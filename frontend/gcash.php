<?php 
session_start();
require_once __DIR__ . '/../backend/config.php';

$bookId = $_GET['book_id'] ?? null;
$title  = $_GET['title']  ?? null;
$price  = $_GET['price']  ?? null;

if (!isset($_SESSION['customer_id']) || !$bookId || !$title || !$price) {
  die("❌ Error: Missing book details.");
}

$customerId = $_SESSION['customer_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GCash Payment</title>
  <style>
    :root {
      --primary:rgb(135, 203, 185);
      --secondary: #d8e3e7;
      --accent:rgb(62, 143, 121);
      --dark: #1b262c;
      --text: #333;
      --white: #ffffff;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: url('../frontend/images/loginbackground.png') no-repeat center center fixed;
      background-size: cover;
      color: var(--text);
    }

    header {
      background: var(--primary);
      padding: 20px;
      text-align: center;
      color: var(--dark);
      font-size: 24px;
      font-weight: bold;
      box-shadow: 0 4px 6px rgba(104, 63, 63, 0.1);
    }

    nav {
      display: flex;
      justify-content: center;
      background: var(--accent);
    }

    nav a {
      color: var(--white);
      text-decoration: none;
      padding: 15px 20px;
      font-weight: bold;
      transition: background 0.3s;
    }

    nav a:hover {
      background: var(--primary);
    }

    .container {
      max-width: 600px;
      margin: 60px auto;
      background: rgba(255, 255, 255, 0.95);
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      text-align: center;
    }

    h2 {
      color: var(--dark);
      margin-bottom: 25px;
    }

    img.qr {
      width: 250px;
      margin: 20px auto;
      display: block;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    p {
      margin: 10px 0;
      font-size: 16px;
    }

    .order-ref {
      background: var(--secondary);
      padding: 20px;
      border-radius: 12px;
      margin-top: 25px;
    }

    .submit-btn {
      background: #4CAF50;
      color: var(--white);
      padding: 12px 20px;
      font-size: 16px;
      font-weight: bold;
      border: none;
      border-radius: 10px;
      margin-top: 30px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .submit-btn:hover {
      background: #388E3C;
    }

    .status {
      margin-top: 20px;
      font-weight: bold;
      color: red;
    }
  </style>
</head>
<body>

<header>CUSTOMER DASHBOARD</header>
<nav>
  <a href="customer_home.php">Home</a>
  <a href="order_status.php">Order Status</a>
  <a href="return_status.php">Return Status</a>
  <a href="/bookstore/backend/logout.php">Logout</a>
</nav>

<div class="container">
  <h2>GCash Payment Instructions</h2>
  <p>Please scan the QR code below using your GCash app and complete your payment.</p>
  <?php if (is_file(__DIR__ . '/images/gcash.jpg')): ?>
    <img src="images/gcash.jpg" alt="GCash QR Code" class="qr">
  <?php else: ?>
    <p class="qr-placeholder">The merchant payment QR code has not been configured.</p>
  <?php endif; ?>

  <p><strong>GCash Number:</strong> 09XX-XXX-XXXX</p>
  <p><strong>Account Name:</strong> BookXpress PH</p>

  <div class="order-ref">
    <p><strong>Book:</strong> <?= htmlspecialchars($title) ?></p>
    <p><strong>Price:</strong> ₱<?= number_format((float)$price, 2) ?></p>
  </div>

  <form id="gcashForm">
    <input type="hidden" name="book_id" value="<?= htmlspecialchars($bookId) ?>">
    <input type="hidden" name="customer_id" value="<?= htmlspecialchars($customerId) ?>">
    <input type="hidden" name="price" value="<?= htmlspecialchars($price) ?>">
    <input type="hidden" name="quantity" value="1">
    <input type="hidden" name="order_type" value="Standard">
    <input type="hidden" name="discount_type" value="None">
    <input type="hidden" name="discount_rate" value="0">
    <input type="hidden" name="payment_method" value="Gcash">

    <button type="button" class="submit-btn" onclick="submitGcashOrder()">✅ I Have Paid with GCash</button>
  </form>

  <div id="gcashStatus" class="status"></div>
</div>

<script>
function submitGcashOrder() {
  const form = document.getElementById("gcashForm");
  const formData = new FormData(form);

  fetch("../backend/process_order.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      window.location.href = "order_status.php?order_id=" + data.order_id;
    } else {
      document.getElementById("gcashStatus").textContent = "❌ " + data.error;
    }
  })
  .catch(err => {
    document.getElementById("gcashStatus").textContent = "❌ Something went wrong.";
    console.error(err);
  });
}
</script>

</body>
</html>
