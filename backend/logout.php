<?php
// Enable error reporting during development (optional—remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start the session
session_start();

// Unset session variables for all user roles
unset($_SESSION['customer_id']);
unset($_SESSION['staff_id']);
unset($_SESSION['rider_id']);
unset($_SESSION['admin_id']); // in case you use admin sessions

// Clear all session data
$_SESSION = [];

// Destroy the session entirely
session_destroy();

// Redirect to login page
header("Location: /bookstore/frontend/login.html");
exit;
?>