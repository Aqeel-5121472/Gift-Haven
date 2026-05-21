<?php
// Database connection (PDO)
$DB_HOST = 'localhost';
$DB_NAME = 'giftshop';
$DB_USER = 'root';
$DB_PASS = '';

// Site config
define('SITE_NAME', 'Gift Haven');
define('SITE_URL', 'http://localhost/giftshop');
define('CURRENCY', 'Rs ');
define('CURRENCY_CODE', 'PKR');
define('SHIPPING_FEE', 250);
define('FREE_SHIPPING_THRESHOLD', 5000);

// Payment gateway keys (replace with real keys in production)
define('STRIPE_PUBLIC_KEY', 'pk_test_replace_me');
define('STRIPE_SECRET_KEY', 'sk_test_replace_me');
define('PAYPAL_CLIENT_ID', 'sb');
define('PAYPAL_MODE', 'sandbox');

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
