<?php
// Database Configuration
// Change these values to match your local setup

require_once __DIR__ . '/config.php';
define('DB_HOST', 'localhost');

define('DB_USER', 'root');       // Your MySQL username
define('DB_PASS', '');           // Your MySQL password
define('DB_NAME', 'car_rental_db');

function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8");
    return $conn;
}
?>
