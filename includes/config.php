<?php
// includes/config.php - Central configuration

// Define the base URL of the application
// For XAMPP default, it's usually /car_rental
// If hosted on root, change this to ''
define('BASE_URL', '/car_rental');

// Helper function to generate full URLs
function url($path = '') {
    $path = ltrim($path, '/');
    return BASE_URL . '/' . $path;
}
?>
