<?php
session_start();

// Base URL configuration - Update this to match your local setup
define('BASE_URL', 'http://localhost/service-engineer-portal/');
define('UPLOAD_PATH', 'uploads/');

// Dummy Payment Configuration
define('ENABLE_DUMMY_PAYMENT', true);
define('PAYMENT_SUCCESS_RATE', 90); // 90% success rate for dummy payments

// Helper functions
function redirect($url) {
    // Remove any leading slash and ensure proper path
    $url = ltrim($url, '/');
    
    // If the URL contains a directory separator, construct the full path
    if (strpos($url, '/') !== false) {
        header("Location: " . BASE_URL . $url);
    } else {
        header("Location: " . $url);
    }
    exit();
}

function isLoggedIn($type = null) {
    if ($type === 'engineer') {
        return isset($_SESSION['engineer_id']);
    } elseif ($type === 'user') {
        return isset($_SESSION['user_id']);
    }
    return isset($_SESSION['engineer_id']) || isset($_SESSION['user_id']);
}

function requireLogin($type = null) {
    if (!isLoggedIn($type)) {
        redirect('index.php');
    }
}

function uploadFile($file, $directory = 'profiles') {
    $target_dir = UPLOAD_PATH . $directory . "/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    $allowed_types = array("jpg", "jpeg", "png", "gif");
    if (in_array($file_extension, $allowed_types) && $file["size"] < 5000000) {
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            return $directory . "/" . $new_filename;
        }
    }
    return false;
}

function formatCurrency($amount) {
    return '₹' . number_format($amount, 2);
}

function generateOrderId() {
    return 'ORD_' . time() . '_' . rand(1000, 9999);
}

function generatePaymentId() {
    return 'PAY_' . time() . '_' . rand(100000, 999999);
}

function simulatePayment() {
    // Simulate payment processing delay
    sleep(2);
    
    // Return success based on success rate
    return rand(1, 100) <= PAYMENT_SUCCESS_RATE;
}
?>
