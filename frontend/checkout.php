<?php
session_start();
require_once __DIR__ . '/../backend/config.php';

if (!isset($_SESSION['customer_id'])) {
  header("Location: login.html");
  exit;
}

$customerId = $_SESSION['customer_id'];
$bookId = $_GET['id'] ?? null;
$title  = $_GET['title'] ?? null;
$price  = $_GET['price'] ?? null;

if (!$bookId || !$title || !$price) {
  die("Error: Missing book details.");
}

$imageName = strtolower(str_replace(' ', '_', $title)) . ".jpg";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout</title>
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

    .checkout-container {
      max-width: 500px;
      margin: 40px auto;
      background: rgba(255, 255, 255, 0.95);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.15);
    }

    .checkout-container h2 {
      text-align: center;
      margin-top: 0;
    }

    .details {
      padding: 10px 0;
    }

    .details p {
      margin: 8px 0;
      font-size: 15px;
    }

    label {
      display: block;
      margin-top: 12px;
      font-weight: 500;
    }
   
.book-image {
    display: block;
    max-width: 250px; /* Adjust this value as needed */
    height: auto;
    margin: 20px auto;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}


    input[type="number"],
    select {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
    }

    .button-group {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-top: 18px;
    }

    .confirm-btn, .pay-btn {
      background: #4CAF50;
      color: white;
      padding: 12px;
      border: none;
      cursor: pointer;
      border-radius: 10px;
      font-size: 16px;
      font-weight: bold;
      transition: background 0.3s ease;
    }

    .pay-btn {
      background: #2196F3;
    }

    .confirm-btn:hover {
      background: #388E3C;
    }

    .pay-btn:hover {
      background: #1976D2;
    }

    #orderStatus {
      color: red;
      font-weight: 500;
      text-align: center;
    }
  </style>
</head>
<body>

<header>
  <h1>ONLINE BOOKSTORE</h1>
</header>

<nav>
  <a href="customer_home.php">Home</a>
  <a href="orders.php">My Orders</a>
  <a href="returns.php">Returns</a>
  <a href="../backend/logout.php">Logout</a>
</nav>

<div class="checkout-container">
  <h2>Confirm Your Order</h2>
  <img src="../frontend/images/<?= htmlspecialchars($imageName) ?>" alt="<?= htmlspecialchars($title) ?>" class="book-image">

  <div class="order-details">
    <p><strong>Book Title:</strong> <?= htmlspecialchars($title) ?></p>
    <p><strong>Price:</strong> ₱<?= number_format((float)$price, 2) ?></p>
  </div>

  <form id="orderForm">
    <input type="hidden" name="book_id" value="<?= htmlspecialchars($bookId) ?>">
    <input type="hidden" name="customer_id" value="<?= htmlspecialchars($customerId) ?>">
    <input type="hidden" name="price" value="<?= htmlspecialchars($price) ?>">
    <input type="hidden" name="payment_method" id="payment_method" value="">
    <input type="hidden" name="discount_rate" id="discount_rate" value="0">

    <label for="quantity">Quantity:</label>
    <input type="number" name="quantity" id="quantity" value="1" min="1" required>

    <label for="order_type">Order Type:</label>
    <select name="order_type" required>
      <option value="Standard">Standard</option>
      <option value="Priority">Priority</option>
      <option value="Pooling">Pooling</option>
    </select>

    <label for="discount_type">Discount Type:</label>
    <select name="discount_type" id="discount_type" onchange="updateDiscount()" required>
      <option value="None">None</option>
      <option value="Student">Student</option>
      <option value="Senior">Senior</option>
      <option value="PWD">PWD</option>
    </select>

    <div class="button-group">
      <button type="button" class="confirm-btn" onclick="submitOrder('Cash on Delivery')">Cash on Delivery</button>
      <button type="button" class="pay-btn" onclick="submitOrder('Gcash')">Pay with GCash</button>
    </div>
  </form>

  <div id="orderStatus"></div>
</div>

<script>
function updateDiscount() {
  const discountType = document.getElementById("discount_type").value;
  document.getElementById("discount_rate").value =
    ["Student", "Senior", "PWD"].includes(discountType) ? 20 : 0;
}

function submitOrder(method) {
  document.getElementById("payment_method").value = method;

  const form = document.getElementById("orderForm");
  const formData = new FormData(form);

  fetch("../backend/process_order.php", {
    method: "POST",
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      const bookId = <?= json_encode($bookId) ?>;
      const title  = <?= json_encode($title) ?>;
      const price  = <?= json_encode($price) ?>;

      if (method === "Gcash") {
        window.location.href =
          "../frontend/gcash.php?order_id=" + data.order_id +
          "&book_id=" + bookId +
          "&title=" + encodeURIComponent(title) +
          "&price=" + price;
      } else {
        window.location.href = "../frontend/order_status.php?order_id=" + data.order_id;
      }
    } else {
      document.getElementById("orderStatus").innerHTML = "❌ " + data.error;
    }
  })
  .catch(error => {
    console.error("Error:", error);
    document.getElementById("orderStatus").innerHTML = "❌ Something went wrong.";
  });
}
</script>

</body>
</html>
