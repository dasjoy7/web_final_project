<?php
// Start a secure session instance if not already loaded globally
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); // Default blank password config on XAMPP installations
define('DB_NAME', 'bookstore_db');
// Admin email — treat this user as administrator
define('ADMIN_EMAIL', 'drjoyess19@gmail.com');

/* Connect directly to the underlying MySQL environment server Instance */
try {
    $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USERNAME, DB_PASSWORD);
    // Explicitly configure error trapping rulesets to alert on breaking exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("CRITICAL ERROR: Failed to establish database connection wrapper. " . $e->getMessage());
}
?>