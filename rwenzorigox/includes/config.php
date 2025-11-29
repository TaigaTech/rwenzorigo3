<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'rwenzorigox');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site Configuration
define('SITE_NAME', 'RwenzoriGo');
define('SITE_URL', 'http://localhost/rwenzorigox');
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/rwenzorigox/assets/uploads/');

// Pesapal Configuration - REAL PRODUCTION KEYS
define('PESAPAL_ENV', 'live'); // 'live' or 'sandbox'
define('PESAPAL_CONSUMER_KEY', 'YOUR_ACTUAL_PESAPAL_CONSUMER_KEY');
define('PESAPAL_CONSUMER_SECRET', 'YOUR_ACTUAL_PESAPAL_CONSUMER_SECRET');
define('PESAPAL_IFRAME_LINK', 'https://www.pesapal.com/api/PostPesapalDirectOrderV4');

// Payment Callback URLs
define('PESAPAL_CALLBACK_URL', SITE_URL . '/api/payment-callback.php');
define('PESAPAL_IPN_URL', SITE_URL . '/api/payment-ipn.php');

// Email Configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your_email@gmail.com');
define('SMTP_PASS', 'your_app_password');

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>