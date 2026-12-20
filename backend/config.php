<?php
// Database credentials (Update these based on your MySQL setup)
define('DB_HOST', 'localhost');  // If using XAMPP, 'localhost' is correct
define('DB_USER', 'root');  // Default XAMPP MySQL user
define('DB_PASS', '');  // XAMPP default password is empty
define('DB_NAME', 'bookstore');  // Your database name

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>