<?php
session_start();
require_once __DIR__ . '/../backend/config.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['role'])) {
    $_SESSION['role'] = 'admin';
}

$result = $conn->query("SELECT * FROM Books ORDER BY Title ASC");
$books = $result->fetch_all(MYSQLI_ASSOC);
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

    .container {
      width: 430px;
      background: rgba(255, 255, 255, 0.95);
      margin: 40px auto;
      padding: 24px;
      border-radius: 12px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.15);
    }

    h2 {
      text-align: center;
      margin-top: 0;
      font-size: 1.2rem;
      color: #333;
    }

    form input {
      width: 100%;
      padding: 8px 10px;
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    .btn {
      padding: 8px 12px;
      font-size: 13px;
      border: none;
      color: white;
      border-radius: 4px;
      cursor: pointer;
      transition: 0.2s;
    }

    .btn:hover {
      opacity: 0.9;
    }

    .submit-btn {
      background-color: #1976D2;
      width: 100%;
      margin-top: 10px;
    }

    .increase {
      background: #4CAF50;
    }

    .decrease {
      background: #37474F;
    }

    .delete {
      background: #D32F2F;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      font-size: 14px;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 8px;
      text-align: center;
    }

    th {
      background-color: #f5f5f5;
    }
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

<div class="container">
  <h2>Add a New Book</h2>
  <form id="bookForm">
    <input type="text" name="title" placeholder="Title" required>
    <input type="text" name="genre" placeholder="Genre (optional)">
    <input type="text" name="isbn" placeholder="ISBN" required>
    <input type="text" name="author" placeholder="Author" required>
    <input type="number" name="year" placeholder="Year Published" required min="1000" max="9999">
    <input type="number" name="stock" placeholder="Stock" required min="0">
    <input type="number" name="price" placeholder="Price (₱)" required min="0" step="0.01">
    <input type="text" name="publisher" placeholder="Publisher" required>
    <button type="submit" class="btn submit-btn">Add Book</button>
  </form>

  <h2 style="margin-top: 30px;">Inventory</h2>
  <table>
    <thead>
      <tr>
        <th>Title</th><th>Stock</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($books as $book): ?>
      <tr>
        <td><?= htmlspecialchars($book['Title']) ?></td>
        <td id="stock-<?= $book['Book_ID'] ?>"><?= $book['Stock'] ?></td>
        <td>
          <button class="btn increase" data-id="<?= $book['Book_ID'] ?>">+</button>
          <button class="btn decrease" data-id="<?= $book['Book_ID'] ?>">−</button>
          <button class="btn delete" data-id="<?= $book['Book_ID'] ?>">Delete</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Add Book
$("#bookForm").on("submit", function(e) {
  e.preventDefault();
  $.ajax({
    url: "../backend/book_manipulation.php",
    method: "POST",
    data: $(this).serialize() + "&action=add",
    dataType: "json",
    success: function(response) {
      if (response.success) {
        alert("Book added!");
        location.reload();
      } else {
        alert("Error: " + response.error);
      }
    }
  });
});

// Stock update
$(".increase, .decrease").click(function() {
  const bookId = $(this).data("id");
  const direction = $(this).hasClass("increase") ? "increase" : "decrease";
  $.post("../backend/book_manipulation.php", {
    book_id: bookId, direction: direction, action: "update_stock"
  }, function(response) {
    if (response.success) {
      $("#stock-" + bookId).text(response.new_stock);
    } else {
      alert("Error: " + response.error);
    }
  }, "json");
});

// Delete
$(".delete").click(function() {
  const bookId = $(this).data("id");
  if (!confirm("Delete this book?")) return;
  $.post("../backend/book_manipulation.php", {
    book_id: bookId, action: "delete"
  }, function(response) {
    if (response.success) {
      location.reload();
    } else {
      alert("Error: " + response.error);
    }
  }, "json");
});
</script>

</body>
</html>
