<?php
// Session management and authentication helpers
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if a customer is logged in
function isCustomerLoggedIn() {
    return isset($_SESSION['customer_id']);
}

// Check if an agency is logged in
function isAgencyLoggedIn() {
    return isset($_SESSION['agency_id']);
}

// Get current logged-in customer data
function getCustomer() {
    if (isCustomerLoggedIn()) {
        return [
            'id'   => $_SESSION['customer_id'],
            'name' => $_SESSION['customer_name'],
            'email'=> $_SESSION['customer_email'],
        ];
    }
    return null;
}

// Get current logged-in agency data
function getAgency() {
    if (isAgencyLoggedIn()) {
        return [
            'id'   => $_SESSION['agency_id'],
            'name' => $_SESSION['agency_name'],
            'email'=> $_SESSION['agency_email'],
        ];
    }
    return null;
}

// Redirect if not logged in as agency
function requireAgency() {
    if (!isAgencyLoggedIn()) {
        header("Location: " . url("login.php?error=Please+log+in+as+an+agency+to+access+this+page."));
        exit();
    }
}

// Redirect if not logged in as customer
function requireCustomer() {
    if (!isCustomerLoggedIn()) {
        header("Location: " . url("login.php?error=Please+log+in+as+a+customer+to+continue."));
        exit();
    }
}

// Logout function
function logout() {
    session_unset();
    session_destroy();
}

// Sanitize user input
function sanitize($conn, $data) {
    return $conn->real_escape_string(htmlspecialchars(trim($data)));
}

// Flash message helpers (store in session)
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
?>
