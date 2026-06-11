<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/email.php';
require_once __DIR__ . '/includes/stripe.php';
$pageTitle = 'Secure Checkout | ' . SITE_BRAND;

$items = cart_items();
if (!$items) {
    header('Location: cart.php');
    exit;
}

$proAssist = ($_GET['pro'] ?? ($_POST['pro'] ?? '')) === '1';
$subtotal = cart_subtotal();
$total = $subtotal + ($proAssist ? PRO_ASSIST_PRICE : 0);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $required = ['email', 'first_name', 'last_name', 'phone', 'address', 'city', 'state', 'zip'];
    foreach ($required as $f) {
        if (trim($_POST[$f] ?? '') === '') $errors[] = ucwords(str_replace('_', ' ', $f)) . ' is required.';
    }
    if (!filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    $method = ($_POST['payment_method'] ?? 'card') === 'paypal' ? 'paypal' : 'card';

    if (!$errors) {
        $pdo = db();
        $orderNumber = generate_order_number();
        $user = current_user();
        $phoneFull = trim(($_POST['phone_code'] ?? '+1') . ' ' . trim($_POST['phone']));
        $stmt = $pdo->prepare('INSERT INTO orders (order_number, email, first_name, last_name, phone, address, address2, country, city, state, zip, payment_method, currency, subtotal, total, pro_assist, user_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute([
            $orderNumber, trim($_POST['email']), trim($_POST['first_name']), trim($_POST['last_name']),
            $phoneFull, trim($_POST['address']), trim($_POST['address2'] ?? ''),
            substr(trim($_POST['country'] ?? 'US'), 0, 5), trim($_POST['city']), trim($_POST['state']), trim($_POST['zip']),
            $method, current_currency()['code'], $subtotal, $total, $proAssist ? 1 : 0, $user['id'] ?? null,
        ]);
        $orderId = (int)$pdo->lastInsertId();
        $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_slug, name, price, qty) VALUES (?,?,?,?,?)');
        foreach ($items as $i) {
            $itemStmt->execute([$orderId, $i['slug'], $i['name'], $i['price'], $i['qty']]);
        }
        if ($proAssist) {
            $itemStmt->execute([$orderId, 'proassist-premium', 'ProAssist Premium Installation', PRO_ASSIST_PRICE, 1]);
        }
        $_SESSION['cart'] = [];

        if (stripe_enabled()) {
            // Real payment: redirect to Stripe hosted checkout
            $proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $baseUrl = $proto . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/';
            try {
                $orderStmt = $pdo->prepare('SELECT * FROM orders WHERE id = ?');
                $orderStmt->execute([$orderId]);
                $orderRow = $orderStmt->fetch();
                $session = stripe_create_session($orderRow, $baseUrl);
                $pdo->prepare('UPDATE orders SET stripe_session_id = ? WHERE id = ?')->execute([$session['id'], $orderId]);
                header('Location: ' . $session['url']);
                exit;
            } catch (RuntimeException $e) {
                $errors[] = 'Payment error: ' . $e->getMessage();
            }
        } else {
            // DEMO MODE (no Stripe key): mark paid + fulfill immediately
            $pdo->prepare('UPDATE orders SET status = "paid" WHERE id = ?')->execute([$orderId]);
            fulfill_order($orderId);
            header('Location: order-success.php?order=' . urlencode($orderNumber));
            exit;
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <!-- Steps -->
  <div class="d-flex align-items-center gap-2 small mb-4 flex-wrap">
    <span class="text-secondary"><span class="badge rounded-circle text-bg-secondary">1</span> Cart</span>
    <span class="text-secondary">—</span>
    <span class="fw-bold text-primary"><span class="badge rounded-circle text-bg-primary">2</span> Checkout</span>
    <span class="text-secondary">—</span>
    <span class="text-secondary"><span class="badge rounded-circle text-bg-secondary">3</span> Done</span>
    <a href="cart.php" class="ms-auto text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Back to Cart</a>
  </div>

  <?php if ($errors): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>

  <form method="post" class="row g-4">
    <input type="hidden" name="pro" value="<?= $proAssist ? '1' : '0' ?>">
    <input type="hidden" name="payment_method" id="payment-method-input" value="card">

    <div class="col-lg-8 d-grid gap-4">
      <div class="card p-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-envelope text-primary me-2"></i>Contact Information</h5>
        <label class="form-label">Email Address *</label>
        <input type="email" name="email" required class="form-control" placeholder="your@email.com" value="<?= esc($_POST['email'] ?? '') ?>" data-testid="checkout-email">
        <small class="text-secondary mt-1">License key delivered to this email within 15-30 minutes</small>
      </div>

      <div class="card p-4">
        <h5 class="fw-bold mb-3">Billing Address</h5>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">First Name *</label><input name="first_name" required class="form-control" placeholder="John" value="<?= esc($_POST['first_name'] ?? '') ?>"></div>
          <div class="col-md-6"><label class="form-label">Last Name *</label><input name="last_name" required class="form-control" placeholder="Doe" value="<?= esc($_POST['last_name'] ?? '') ?>"></div>
          <div class="col-12"><label class="form-label">Phone Number *</label>
            <div class="input-group">
              <select name="phone_code" class="form-select" style="max-width:130px;" data-testid="phone-code-select">
                <?php foreach (['+1' => '🇺🇸 +1', '+44' => '🇬🇧 +44', '+61' => '🇦🇺 +61', '+49' => '🇩🇪 +49', '+33' => '🇫🇷 +33', '+34' => '🇪🇸 +34', '+39' => '🇮🇹 +39', '+31' => '🇳🇱 +31', '+91' => '🇮🇳 +91', '+971' => '🇦🇪 +971', '+64' => '🇳🇿 +64'] as $code => $label): ?>
                  <option value="<?= $code ?>" <?= ($_POST['phone_code'] ?? '+1') === $code ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
              </select>
              <input name="phone" required class="form-control" placeholder="555 123 4567" value="<?= esc($_POST['phone'] ?? '') ?>">
            </div>
          </div>
          <div class="col-12"><label class="form-label">Address *</label><input name="address" required class="form-control" placeholder="123 Main Street, Apt 4B" value="<?= esc($_POST['address'] ?? '') ?>"></div>
          <div class="col-12"><label class="form-label">Address Line 2 (Optional)</label><input name="address2" class="form-control" placeholder="Suite, building, floor, etc." value="<?= esc($_POST['address2'] ?? '') ?>"></div>
          <div class="col-md-6">
            <label class="form-label">Country *</label>
            <select name="country" class="form-select">
              <?php foreach (['US' => 'United States', 'CA' => 'Canada', 'UK' => 'United Kingdom', 'AU' => 'Australia', 'EU' => 'Europe (Other)'] as $c => $n): ?>
                <option value="<?= $c ?>" <?= ($_POST['country'] ?? 'US') === $c ? 'selected' : '' ?>><?= $n ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6"><label class="form-label">City *</label><input name="city" required class="form-control" placeholder="New York" value="<?= esc($_POST['city'] ?? '') ?>"></div>
          <div class="col-md-6"><label class="form-label">State *</label><input name="state" required class="form-control" placeholder="NY" value="<?= esc($_POST['state'] ?? '') ?>"></div>
          <div class="col-md-6"><label class="form-label">ZIP Code *</label><input name="zip" required class="form-control" placeholder="10001" value="<?= esc($_POST['zip'] ?? '') ?>"></div>
        </div>
      </div>

      <div class="card p-4">
        <h5 class="fw-bold mb-1"><i class="bi bi-lock-fill text-success me-2"></i>Secure Payment</h5>
        <p class="text-secondary small mb-3">Choose your preferred payment method</p>

        <!-- Card option -->
        <div id="pay-card" class="pay-option active p-3 mb-3" onclick="selectPayMethod('card')" data-testid="pay-method-card">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
              <input type="radio" class="form-check-input" name="pm_radio" checked onclick="selectPayMethod('card')">
              <i class="bi bi-credit-card text-primary"></i><span class="fw-semibold">Pay with Credit/Debit Card</span>
            </div>
            <small class="text-secondary">Visa · Mastercard · Amex · Discover</small>
          </div>
          <div id="card-form" class="mt-3">
            <div class="row g-3">
              <div class="col-12"><label class="form-label">Card Number</label><input class="form-control" placeholder="1234 5678 9012 3456" inputmode="numeric"></div>
              <div class="col-6"><label class="form-label">Expiry Date</label><input class="form-control" placeholder="MM/YY"></div>
              <div class="col-6"><label class="form-label">CVV</label><input class="form-control" placeholder="123" inputmode="numeric"></div>
            </div>
            <small class="text-secondary d-block mt-2">PCI DSS Compliant — your card is tokenized securely. We never store card details.</small>
          </div>
        </div>

        <!-- PayPal option -->
        <div id="pay-paypal" class="pay-option paypal p-3 mb-3" onclick="selectPayMethod('paypal')" data-testid="pay-method-paypal">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
              <input type="radio" class="form-check-input" name="pm_radio" onclick="selectPayMethod('paypal')">
              <span class="fw-semibold">Pay with <span class="fst-italic fw-bold" style="color:#003087">Pay</span><span class="fst-italic fw-bold" style="color:#0070BA">Pal</span></span>
            </div>
          </div>
          <div id="paypal-info" class="mt-2 d-none">
            <p class="small text-secondary mb-2">You will be redirected to PayPal to complete your purchase securely. No card details required here.</p>
            <ul class="small text-secondary mb-0">
              <li>PayPal Buyer Protection on eligible purchases</li>
              <li>Pay with your PayPal balance, bank, or linked card</li>
            </ul>
          </div>
        </div>

        <button id="btn-pay-card" type="submit" class="btn btn-primary btn-lg rounded-pill w-100" data-testid="checkout-pay-button">Pay Securely · <?= format_price($total) ?></button>
        <button id="btn-pay-paypal" type="submit" class="btn btn-paypal btn-lg rounded-pill w-100 d-none" data-testid="checkout-paypal-button"><span class="fst-italic" style="color:#003087">Pay</span><span class="fst-italic" style="color:#0070BA">Pal</span> · Continue <?= format_price($total) ?></button>
        <div class="text-center small text-secondary mt-3"><i class="bi bi-shield-lock me-1"></i>256-bit SSL · Secure Checkout</div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card p-4 sticky-top" style="top: 90px;">
        <h5 class="fw-bold">Order Summary</h5>
        <small class="text-secondary mb-3"><?= count($items) ?> item<?= count($items) !== 1 ? 's' : '' ?></small>
        <?php foreach ($items as $i): ?>
          <div class="d-flex gap-2 mb-3">
            <img src="<?= esc($i['image']) ?>" alt="" style="width:48px;height:48px;object-fit:contain;" class="bg-body-tertiary rounded p-1">
            <div class="flex-grow-1">
              <div class="small fw-semibold"><?= esc($i['name']) ?></div>
              <div class="d-flex justify-content-between small"><span class="text-secondary">Qty <?= (int)$i['qty'] ?></span><span class="fw-bold text-primary"><?= format_price($i['price'] * $i['qty']) ?></span></div>
            </div>
          </div>
        <?php endforeach; ?>
        <?php if ($proAssist): ?>
          <div class="d-flex gap-2 mb-3 border-top pt-3">
            <span class="logo-mark" style="width:48px;height:48px;"><i class="bi bi-headset"></i></span>
            <div class="flex-grow-1">
              <div class="small fw-semibold">ProAssist Premium Installation</div>
              <div class="d-flex justify-content-between small"><span class="text-secondary">Qty 1</span><span class="fw-bold text-primary"><?= format_price(PRO_ASSIST_PRICE) ?></span></div>
            </div>
          </div>
        <?php endif; ?>
        <hr>
        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Subtotal</span><span class="fw-semibold"><?= format_price($subtotal) ?></span></div>
        <div class="d-flex justify-content-between"><span class="fw-bold">Total</span><span class="fw-bold text-primary fs-5" data-testid="checkout-total"><?= format_price($total) ?></span></div>
        <div class="mt-4 p-3 bg-body-tertiary rounded small">
          <div class="fw-bold mb-1">Need Assistance?</div>
          <a href="tel:<?= SITE_PHONE ?>" class="text-decoration-none d-block"><i class="bi bi-telephone me-1"></i><?= SITE_PHONE ?></a>
          <span class="text-secondary"><?= SITE_HOURS ?></span>
        </div>
      </div>
    </div>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
