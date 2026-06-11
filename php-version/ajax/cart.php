<?php
// Cart AJAX API: add / update / remove / count
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');
$in = json_decode(file_get_contents('php://input'), true) ?: [];
$action = $in['action'] ?? '';
$slug = $in['slug'] ?? '';

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if ($action === 'add' && $slug && get_product($slug)) {
    $qty = max(1, (int)($in['qty'] ?? 1));
    $_SESSION['cart'][$slug] = ($_SESSION['cart'][$slug] ?? 0) + $qty;
} elseif ($action === 'update' && $slug && isset($_SESSION['cart'][$slug])) {
    $qty = (int)($in['qty'] ?? 1);
    if ($qty <= 0) unset($_SESSION['cart'][$slug]);
    else $_SESSION['cart'][$slug] = $qty;
} elseif ($action === 'remove' && $slug) {
    unset($_SESSION['cart'][$slug]);
}

echo json_encode(['ok' => true, 'count' => cart_count()]);
