<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Order Confirmed | ' . SITE_BRAND;

$orderNumber = $_GET['order'] ?? '';
$order = null;
if ($orderNumber) {
    $stmt = db()->prepare('SELECT * FROM orders WHERE order_number = ?');
    $stmt->execute([$orderNumber]);
    $order = $stmt->fetch();
}

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5 text-center" style="max-width: 640px;">
  <?php if ($order): ?>
    <i class="bi bi-check-circle-fill text-success display-1"></i>
    <h1 class="fw-bold mt-3" data-testid="order-success-title">Thank you, <?= esc($order['first_name']) ?>!</h1>
    <p class="text-secondary">Your order has been placed successfully.</p>
    <div class="card p-4 my-4 text-start">
      <div class="d-flex justify-content-between mb-2"><span class="text-secondary">Order Number</span><span class="fw-bold" data-testid="order-number">#<?= esc($order['order_number']) ?></span></div>
      <div class="d-flex justify-content-between mb-2"><span class="text-secondary">Payment Method</span><span class="fw-semibold"><?= $order['payment_method'] === 'paypal' ? 'PayPal' : 'Credit/Debit Card' ?></span></div>
      <div class="d-flex justify-content-between mb-2"><span class="text-secondary">Email</span><span class="fw-semibold"><?= esc($order['email']) ?></span></div>
      <div class="d-flex justify-content-between"><span class="text-secondary">Total</span><span class="fw-bold text-primary"><?= format_price((float)$order['total']) ?></span></div>
    </div>
    <p class="small text-secondary"><i class="bi bi-envelope me-1"></i>Your license key(s) and download instructions will arrive at <strong><?= esc($order['email']) ?></strong> within 15-30 minutes.</p>
    <a href="shop.php" class="btn btn-primary rounded-pill px-4 mt-2">Continue Shopping</a>
  <?php else: ?>
    <i class="bi bi-question-circle text-secondary display-1"></i>
    <h1 class="fw-bold mt-3">Order not found</h1>
    <a href="index.php" class="btn btn-primary rounded-pill px-4 mt-2">Back to Home</a>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
