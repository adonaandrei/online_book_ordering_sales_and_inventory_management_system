<?php
require_once __DIR__ . '/../backend/config.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Employee</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background: url("images/loginbackground.png") no-repeat center center fixed;
            background-size: cover;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background: rgba(3, 12, 63, 0.95);
            color: white;
            padding: 1rem 2rem;
            text-align: center;
            font-size: 1.6rem;
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            background: rgba(121, 134, 203, 0.95);
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 15px 20px;
            display: block;
            transition: background 0.2s;
            font-weight: 500;
        }

        nav a:hover {
            background: rgba(92, 107, 192, 0.95);
        }

        .container {
            max-width: 500px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .input-group {
            margin-bottom: 20px;
        }

        label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 12px;
            font-size: 1rem;
            background-color: #fafafa;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input:focus, select:focus {
            border-color: #5c6bc0;
            box-shadow: 0 0 0 3px rgba(92, 107, 192, 0.2);
            outline: none;
        }

        .password-container {
            position: relative;
        }

        #togglePassword {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #5c6bc0;
            font-size: 14px;
            user-select: none;
        }

        #togglePassword:hover {
            text-decoration: underline;
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(to right, #5c6bc0, #7986cb);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .submit-btn:hover {
            background: linear-gradient(to right, #3f51b5, #5c6bc0);
        }

        @media (max-width: 600px) {
            nav {
                flex-direction: column;
                align-items: center;
            }

            nav a {
                width: 100%;
                text-align: center;
                padding: 12px;
            }

            .container {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<header>
    ADMIN DASHBOARD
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
    <form id="createEmployeeForm">
        <div class="input-group">
            <label for="name">Name:</label>
            <input type="text" name="name" required>
        </div>

        <div class="input-group">
            <label for="role">Role:</label>
            <select name="role">
                <option value="Staff">Staff</option>
                <option value="Delivery Rider">Delivery Rider</option>
            </select>
        </div>

        <div class="input-group">
            <label for="username">Username:</label>
            <input type="text" name="username" required>
        </div>

        <div class="input-group password-container">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
            <span id="togglePassword">Show</span>
        </div>

        <button type="submit" class="submit-btn">Create Employee</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $("#createEmployeeForm").submit(function(event) {
        event.preventDefault(); // Prevent page reload

        $.ajax({
            url: "../backend/add_employee.php",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    alert("Employee created successfully!");
                    location.reload(); // ✅ Reload to clear form after success
                } else {
                    alert("Error: " + response.error);
                }
            },
            error: function(xhr, status, error) {
                alert("AJAX Request Failed: " + xhr.responseText);
            }
        });
    });

    const togglePassword = document.getElementById("togglePassword");
    const passwordInput = document.getElementById("password");

    togglePassword.addEventListener("click", function () {
        const type = passwordInput.type === "password" ? "text" : "password";
        passwordInput.type = type;
        this.textContent = type === "password" ? "Show" : "Hide";
    });
</script>

</body>
</html>
