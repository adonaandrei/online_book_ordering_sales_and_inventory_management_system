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
      max-width: 1000px;
      margin: 40px auto;
      background: rgba(255, 255, 255, 0.95);
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
    }

    h2 {
      color: #2196F3;
      margin-top: 0;
      text-align: center;
    }

    label {
      font-weight: bold;
      margin-top: 15px;
      display: block;
    }

    select, input[type="date"], button {
      width: 100%;
      padding: 10px;
      margin-top: 8px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    button {
      background-color: #4CAF50;
      color: white;
      font-weight: bold;
      cursor: pointer;
      margin-top: 20px;
      transition: background 0.3s;
    }

    button:hover {
      background-color: #388E3C;
    }

    .summary {
      background: #e3f2fd;
      padding: 15px;
      border-radius: 6px;
      margin-top: 25px;
      text-align: center;
      font-size: 16px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 25px;
    }

    th, td {
      padding: 12px;
      text-align: center;
      border: 1px solid #ccc;
    }

    th {
      background-color: #2196F3;
      color: white;
    }

    td {
      background: #fafafa;
    }

    @media screen and (max-width: 768px) {
      .container {
        padding: 20px;
      }

      table, thead, tbody, th, td, tr {
        display: block;
      }

      thead tr {
        display: none;
      }

      td {
        position: relative;
        padding-left: 50%;
        text-align: left;
        border: none;
        border-bottom: 1px solid #ccc;
      }

      td::before {
        position: absolute;
        left: 10px;
        width: 45%;
        white-space: nowrap;
        font-weight: bold;
      }

      td:nth-of-type(1)::before { content: "Order ID"; }
      td:nth-of-type(2)::before { content: "Date"; }
      td:nth-of-type(3)::before { content: "Customer ID"; }
      td:nth-of-type(4)::before { content: "Payment Method"; }
      td:nth-of-type(5)::before { content: "Amount"; }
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

<div class="container">
  <h2>Sales Report</h2>

  <label for="startDate">Start Date:</label>
  <input type="date" id="startDate">

  <label for="endDate">End Date:</label>
  <input type="date" id="endDate">

  <label for="paymentMethod">Filter by Payment Method:</label>
  <select id="paymentMethod">
    <option value="All">All</option>
    <option value="Cash on Delivery">Cash on Delivery</option>
    <option value="Gcash">Gcash</option>
    <option value="Credit Card">Credit Card</option>
  </select>

  <button onclick="generateReport()">Generate Report</button>

  <div class="summary">
    <p><strong>Total Orders:</strong> <span id="totalOrders">-</span></p>
    <p><strong>Total Sales:</strong> ₱<span id="totalSales">-</span></p>
  </div>

  <table>
    <thead>
      <tr>
        <th>Order ID</th>
        <th>Date</th>
        <th>Customer ID</th>
        <th>Payment Method</th>
        <th>Amount</th>
      </tr>
    </thead>
    <tbody id="salesData"></tbody>
  </table>
</div>

<script>
function generateReport() {
  const startDate = document.getElementById("startDate").value;
  const endDate = document.getElementById("endDate").value;
  const paymentMethod = document.getElementById("paymentMethod").value;

  fetch(`../backend/get_sales_data.php?start_date=${startDate}&end_date=${endDate}&payment=${paymentMethod}`)
    .then(response => response.json())
    .then(data => {
      document.getElementById("totalOrders").textContent = data.total_orders;
      document.getElementById("totalSales").textContent = data.total_sales;

      let tableRows = "";
      data.orders.forEach(order => {
        tableRows += `
          <tr>
            <td>${order.order_id}</td>
            <td>${order.order_date}</td>
            <td>${order.customer_id}</td>
            <td>${order.payment_method}</td>
            <td>₱${parseFloat(order.amount).toFixed(2)}</td>
          </tr>`;
      });

      document.getElementById("salesData").innerHTML = tableRows;
    })
    .catch(error => {
      console.error("Error:", error);
      alert("Failed to load sales data.");
    });
}
</script>

</body>
</html>
