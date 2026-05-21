<?php
require_once __DIR__ . '/../config/db.php';

function e($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

function redirect($url) { header("Location: $url"); exit; }

function is_logged_in() { return isset($_SESSION['user_id']); }

function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function require_login() {
    if (!is_logged_in()) redirect(SITE_URL . '/login.php');
}

function require_admin() {
    if (!is_admin()) redirect(SITE_URL . '/admin/login.php');
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token ?? '');
}

function flash($key, $msg = null) {
    if ($msg === null) {
        $m = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $m;
    }
    $_SESSION['flash'][$key] = $msg;
}

function cart_count() {
    if (empty($_SESSION['cart'])) return 0;
    return array_sum(array_column($_SESSION['cart'], 'quantity'));
}

function cart_subtotal() {
    if (empty($_SESSION['cart'])) return 0;
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

function format_price($amount) {
    return CURRENCY . number_format((float)$amount, 0);
}

function get_categories($pdo, $parent = null) {
    if ($parent === null) {
        $stmt = $pdo->query("SELECT * FROM categories WHERE parent_id IS NULL ORDER BY name");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE parent_id = ? ORDER BY name");
        $stmt->execute([$parent]);
    }
    return $stmt->fetchAll();
}

function get_product_image($filename) {
    $path = __DIR__ . '/../assets/images/products/' . $filename;
    if ($filename && file_exists($path)) {
        return SITE_URL . '/assets/images/products/' . $filename;
    }
    return SITE_URL . '/assets/images/placeholder.svg';
}

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    return strtolower($text) ?: 'item-' . time();
}
