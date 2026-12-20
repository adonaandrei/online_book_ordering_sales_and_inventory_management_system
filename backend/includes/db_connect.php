<?php

// ===============================================================
// 1. ERROR REPORTING & LOGGING (CRITICAL FOR PRODUCTION)
// ===============================================================

// Report all PHP errors (E_ALL)
error_reporting(E_ALL);

// DO NOT display errors directly to the browser on a production server.
// This prevents sensitive information from being exposed to attackers.
ini_set('display_errors', 'Off');

// DO log errors to a file. This is how you monitor issues on a live site.
ini_set('log_errors', 'On');

// IMPORTANT: Specify an absolute path to your error log file.
// This file must be writable by the web server process.
// Choose a location OUTSIDE of your web root (e.g., not accessible via URL).
// Example: '/var/log/php/my_app_error.log' or similar for Linux.
// For Windows, it might be 'C:\inetpub\logs\myapp_php_error.log'.
// MAKE SURE THIS PATH IS CORRECT FOR YOUR SERVER.
ini_set('error_log', __DIR__ . '/../logs/php-error.log'); // Adjust path as needed

// ===============================================================
// 2. SESSION MANAGEMENT (If your application uses sessions)
// ===============================================================

// Check if a session has already been started to prevent warnings/errors.
// It's best practice to call session_start() only when a session is actually needed.
// If this file is universally included where sessions are required, then this is fine.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===============================================================
// 3. DATABASE CONFIGURATION (HIGHLY SECURE PRODUCTION METHOD)
// ===============================================================

// Recommended: Load sensitive credentials from environment variables.
// This keeps them out of your codebase and version control.
// You'll need to configure these variables on your server (e.g., Apache/Nginx config,
// .htaccess for some hosts, Docker environment variables, cloud provider settings).
$dbHost = getenv('DB_HOST') ?: '127.0.0.1'; // Fallback for local testing if env var not set
$dbUser = getenv('DB_USER');
$dbPass = getenv('DB_PASS');
$dbName = getenv('DB_NAME');

// Validate that critical environment variables are set.
// If not, log a severe error and terminate gracefully for the user.
if (empty($dbUser) || empty($dbPass) || empty($dbName)) {
    error_log("CRITICAL ERROR: One or more required database environment variables (DB_USER, DB_PASS, DB_NAME) are not set.");
    // Show a generic error page/message to the user.
    http_response_code(500); // Internal Server Error
    die("<h1>System Error</h1><p>Our services are currently unavailable. Please try again shortly.</p>");
}

// ===============================================================
// 4. DATABASE CONNECTION ESTABLISHMENT
// ===============================================================

// Attempt to establish the database connection.
$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

// Check if the connection attempt failed.
if ($conn->connect_error) {
    // Log the detailed connection error. This message goes to your error_log file.
    error_log("Database connection failed: " . $conn->connect_errno . " - " . $conn->connect_error);

    // Stop script execution and display a generic error message to the end-user.
    // Never expose database connection errors directly to users.
    http_response_code(500); // Internal Server Error
    die("<h1>System Error</h1><p>Our services are temporarily unavailable. Please try again later.</p>");
}

// ===============================================================
// 5. POST-CONNECTION CONFIGURATION
// ===============================================================

// Set the character set to UTF-8 for proper handling of international characters and emojis.
// This is crucial to prevent character encoding issues.
if (!$conn->set_charset("utf8mb4")) {
    error_log("Database character set failed: " . $conn->error);
    // Optionally, you might want to terminate or handle this error differently
    // if character set is absolutely critical for your application.
}

// You can now safely use the $conn object for all your database queries.
// Example:
// $result = $conn->query("SELECT * FROM books");
// if ($result) {
//     while ($row = $result->fetch_assoc()) {
//         echo $row['title'] . "<br>";
//     }
//     $result->free();
// }

// ===============================================================
// 6. CONNECTION CLOSURE (Good Practice)
// ===============================================================

// While PHP automatically closes connections at script end,
// explicitly closing them is good practice for resource management,
// especially in long-running scripts or when not needed anymore.
// You'd typically add this at the very end of the main script
// that includes this connection file, or in a `finally` block if using try-catch.
// For simple web applications, it's often omitted as PHP handles it.
// $conn->close();

?>