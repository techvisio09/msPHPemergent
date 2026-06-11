<?php
require_once __DIR__ . '/includes/functions.php';
$user = current_user();
if (!$user) {
    header('Location: login.php?next=account.php');
    exit;
}
$pageTitle = 'My Account | ' . SITE_BRAND;

$stmt = db()->prepare('SELECT * FROM orders WHERE user_id = ? OR email = ? ORDER BY created_at DESC');
$stmt->execute([$user['id'], $user['email']]);
$orders = $stmt->fetchAll();
$itemsByOrder = [];
if ($orders) {
    $ids = array_column($orders, 'id');
    $in = implode(',', array_fill(0, count($ids), '?'));
    $it = db()->prepare("SELECT * FROM order_items WHERE order_id IN ($in)");
    $it->execute($ids);
    foreach ($it->fetchAll() as $row) $itemsByOrder[$row['order_id']][] = $row;
}
$badges = ['paid' => 'success', 'pending' => 'warning', 'delivered' => 'primary', 'refunded' => 'secondary', 'cancelled' => 'secondary'];

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5" style="max-width: 860px;">
  <div class="card p-4 d-flex flex-row align-items-center justify-content-between flex-wrap gap-3" data-testid="account-profile">
    <div class="d-flex align-items-center gap-3">
      <span class="logo-mark" style="width:52px;height:52px;font-size:1.3rem;"><?= esc(strtoupper(substr($user['name'], 0, 1))) ?></span>
      <div>
        <h1 class="h5 fw-bold mb-0" data-testid="account-name"><?= esc($user['name']) ?></h1>
        <small class="text-secondary"><?= esc($user['email']) ?></small>
      </div>
    </div>
    <div class="d-flex gap-2">
      <?php if ($user['role'] === 'admin'): ?><a href="admin.php" class="btn btn-outline-primary btn-sm rounded-pill">Admin Panel</a><?php endif; ?>
      <a href="logout.php" class="btn btn-outline-secondary btn-sm rounded-pill" data-testid="logout-btn">Sign Out</a>
    </div>
  </div>

  <h2 class="h5 fw-bold mt-5 mb-3"><i class="bi bi-box-seam text-primary me-2"></i>My Orders</h2>
  <?php if (!$orders): ?>
    <div class="card p-5 text-center" data-testid="orders-empty">
      <p class="text-secondary mb-3">No orders yet.</p>
      <a href="shop.php" class="btn btn-primary rounded-pill mx-auto px-4">Start Shopping</a>
    </div>
  <?php else: foreach ($orders as $o): ?>
    <div class="card p-4 mb-3" data-testid="order-<?= esc($o['order_number']) ?>">
      <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
        <div><span class="fw-bold">#<?= esc($o['order_number']) ?></span> <small class="text-secondary ms-2"><?= esc(date('M j, Y', strtotime($o['created_at']))) ?></small></div>
        <span class="badge text-bg-<?= $badges[$o['status']] ?? 'secondary' ?>"><?= esc(ucfirst(str_replace('_', ' ', $o['status']))) ?></span>
      </div>
      <?php foreach ($itemsByOrder[$o['id']] ?? [] as $i): ?>
        <div class="d-flex justify-content-between small py-1"><span class="text-secondary"><?= esc($i['name']) ?> × <?= (int)$i['qty'] ?></span><span class="fw-semibold"><?= format_price($i['price'] * $i['qty']) ?></span></div>
      <?php endforeach; ?>
      <div class="d-flex justify-content-between border-top pt-2 mt-2"><span class="fw-bold">Total</span><span class="fw-bold text-primary"><?= format_price((float)$o['total']) ?></span></div>
    </div>
  <?php endforeach; endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
