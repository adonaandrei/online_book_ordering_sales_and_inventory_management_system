<?php
session_start();

// Restrict access to only logged-in customers
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    echo "<script>alert('Access denied: Customers only.'); window.location.href='../backend/login.php';</script>";
    exit;
}

require_once __DIR__ . '/../backend/config.php'; // Ensure database connection

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Home</title>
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
      padding: 20px;
      border-radius: 12px;
      color: white;
      text-shadow: 4px 4px 8px #333;
      max-width: 700px;
      margin-left: auto;
      margin-right: auto;
    }

    .products {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      padding: 20px;
    }

    .product {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 12px;
      margin: 15px;
      width: 250px;
      padding: 20px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.15);
      text-align: center;
      transition: transform 0.3s;
    }

    .product:hover {
      transform: scale(1.03);
    }

    .product img {
      width: 150px;
      height: 200px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 10px;
    }

    .product h3 {
      font-size: 18px;
      margin: 10px 0 5px;
    }

    .product p {
      font-size: 14px;
      color: #333;
      margin: 4px 0;
    }

    .buy-now {
      display: inline-block;
      background: #ff9800;
      color: white;
      padding: 10px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
      margin-top: 10px;
    }

    .buy-now:hover {
      background: #e68900;
    }
  </style>
</head>
<body>

<header>
  <h1>ONLINE BOOKSTORE</h1>
</header>

<nav>
  <a href="customer_home.php">Home</a>
  <a href="order_status.php">Order Status</a>
  <a href="return_status.php">Return Status</a>
  <a href="/bookstore/backend/logout.php">Logout</a>
</nav>

<div class="welcome">
  <h2>Hello, <?= htmlspecialchars($_SESSION['username'] ?? 'Guest') ?>!</h2>
  <p>Check out our available books below:</p>
</div>

<div class="products">
<?php
$query = "SELECT Book_ID AS id, Title, Genre, ISBN, Author, Stock, YearPublished, PublicationCompany, Price FROM Books";
$result = $conn->query($query);

if (!$result) {
    die("Database query failed: " . $conn->error);
}

if ($result->num_rows > 0) {
    while ($book = $result->fetch_assoc()) {
        $imageName = strtolower(str_replace(' ', '_', htmlspecialchars($book['Title']))) . ".jpg";
        echo "<div class='product'>";
        echo "<img src='images/$imageName' alt='" . htmlspecialchars($book['Title']) . "'>";
        echo "<h3>" . htmlspecialchars($book['Title']) . "</h3>";
        echo "<p><strong>Author:</strong> " . htmlspecialchars($book['Author']) . "</p>";
        echo "<p><strong>Genre:</strong> " . htmlspecialchars($book['Genre']) . "</p>";
        echo "<p><strong>Published:</strong> " . htmlspecialchars($book['YearPublished']) . "</p>";
        echo "<p><strong>Stock:</strong> " . htmlspecialchars($book['Stock']) . "</p>";
        $price = number_format((float)$book['Price'], 2, '.', ',');
        echo "<p><strong>Price:</strong> ₱" . htmlspecialchars($price) . "</p>";
        echo "<a href='checkout.php?id=" . urlencode($book['id']) . "&title=" . urlencode($book['Title']) . "&price=" . urlencode($price) . "' class='buy-now'>Buy Now</a>";
        echo "</div>";
    }
} else {
    echo "<p>No books available at the moment.</p>";
}

$conn->close();
?>
</div>

</body>
</html>
