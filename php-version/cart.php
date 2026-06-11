<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Shopping Cart | ' . SITE_BRAND;
$items = cart_items();
$subtotal = cart_subtotal();
$savings = 0;
foreach ($items as $i) {
    if ($i['original_price'] && $i['original_price'] > $i['price']) {
        $savings += ($i['original_price'] - $i['price']) * $i['qty'];
    }
}
include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <h1 class="fw-bold h2 mb-4">Shopping Cart</h1>

  <?php if (!$items): ?>
    <div class="text-center py-5">
      <i class="bi bi-cart-x display-1 text-secondary"></i>
      <p class="text-secondary mt-3">Your cart is empty.</p>
      <a href="shop.php" class="btn btn-primary rounded-pill px-4">Continue Shopping</a>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <div class="col-lg-8">
        <?php foreach ($items as $i): ?>
          <div class="card mb-3 p-3" data-testid="cart-item-<?= esc($i['slug']) ?>">
            <div class="d-flex gap-3 align-items-center flex-wrap">
              <img src="<?= esc($i['image']) ?>" alt="<?= esc($i['name']) ?>" style="width:72px;height:72px;object-fit:contain;" class="bg-body-tertiary rounded p-1">
              <div class="flex-grow-1" style="min-width:180px;">
                <a href="product.php?slug=<?= esc($i['slug']) ?>" class="fw-semibold text-decoration-none text-body d-block"><?= esc($i['name']) ?></a>
                <small class="text-secondary"><?= esc($i['platform']) ?> · Lifetime License</small>
              </div>
              <div class="input-group" style="width: 120px;">
                <button class="btn btn-sm btn-outline-secondary" data-cart-qty="<?= $i['qty'] - 1 ?>" data-slug="<?= esc($i['slug']) ?>">−</button>
                <span class="form-control form-control-sm text-center"><?= (int)$i['qty'] ?></span>
                <button class="btn btn-sm btn-outline-secondary" data-cart-qty="<?= $i['qty'] + 1 ?>" data-slug="<?= esc($i['slug']) ?>">+</button>
              </div>
              <div class="fw-bold text-primary" style="width:90px; text-align:right;"><?= format_price($i['price'] * $i['qty']) ?></div>
              <button class="btn btn-sm btn-outline-danger" data-cart-remove="<?= esc($i['slug']) ?>" title="Remove" data-testid="remove-<?= esc($i['slug']) ?>"><i class="bi bi-trash"></i></button>
            </div>
          </div>
        <?php endforeach; ?>
        <a href="shop.php" class="text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Continue shopping</a>
      </div>

      <div class="col-lg-4">
        <div class="card p-4">
          <h5 class="fw-bold mb-3">Order Summary</h5>
          <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Subtotal</span><span class="fw-semibold"><?= format_price($subtotal) ?></span></div>
          <?php if ($savings > 0): ?>
            <div class="d-flex justify-content-between small mb-2 text-success"><span>You Save</span><span>-<?= format_price($savings) ?></span></div>
          <?php endif; ?>
          <hr>
          <div class="d-flex justify-content-between mb-3"><span class="fw-bold">Total</span><span class="fw-bold text-primary fs-5"><?= format_price($subtotal) ?></span></div>
          <button class="btn btn-primary btn-lg rounded-pill w-100" data-bs-toggle="modal" data-bs-target="#proAssistModal" data-testid="proceed-checkout">Proceed to Checkout</button>
          <div class="text-center mt-3 small text-secondary"><i class="bi bi-shield-lock me-1"></i>Secure 256-bit SSL checkout</div>
        </div>
      </div>
    </div>

    <!-- ProAssist upsell modal -->
    <div class="modal fade" id="proAssistModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title fw-bold">Add ProAssist Premium Installation</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="d-flex align-items-center gap-3 mb-3">
              <span class="logo-mark"><i class="bi bi-headset"></i></span>
              <div><div class="fw-bold">ProAssist Premium</div><small class="text-secondary">Installation Service</small></div>
            </div>
            <p class="small">Let us install it for you. ProAssist includes:</p>
            <ul class="small text-secondary">
              <li>Our team will remotely install the software for you.</li>
              <li>Secure end-to-end encrypted connection.</li>
              <li>Installation within the same business day.</li>
              <li>Backed by our money-back guarantee.</li>
            </ul>
          </div>
          <div class="modal-footer flex-column flex-sm-row">
            <a href="checkout.php" class="btn btn-outline-secondary flex-fill" data-testid="skip-proassist">No thanks, continue</a>
            <a href="checkout.php?pro=1" class="btn btn-primary flex-fill" data-testid="add-proassist">Add ProAssist <?= format_price(PRO_ASSIST_PRICE) ?></a>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
