<?php
// Database connection
// On InfinityFree: set DB_HOST/DB_NAME/DB_USER/DB_PASS via the control panel
// ("Define a new variable" under the File Manager environment section, or
// configure in your account settings). Local XAMPP defaults are kept as
// fallbacks so the project still runs on a laptop without setup.

$db_host = getenv('DB_HOST') ?: 'localhost';
$db_name = getenv('DB_NAME') ?: 'cafe_management';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: '';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    // Don't leak DB details in production — log instead.
    error_log('DB connection failed: ' . $conn->connect_error);
    die('Connection failed. Please try again later.');
}

$conn->set_charset('utf8mb4');
?>
