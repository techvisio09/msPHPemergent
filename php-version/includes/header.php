<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? (SITE_BRAND . ' | Genuine Microsoft Software');
$cur = current_currency();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($pageTitle) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <script>window.SITE_PHONE = '<?= SITE_PHONE ?>';</script>
</head>
<body>

<!-- Promo bar -->
<div class="topbar text-center py-2 px-3">
  Save up to 20% on Microsoft Office 2024! Use code <strong>GSOFT20</strong> — <a href="shop.php" class="text-white fw-bold">Shop Now ›</a>
</div>

<!-- Trust bar -->
<div class="trustbar py-1 px-3 d-none d-md-block">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="d-flex gap-4">
      <span><i class="bi bi-patch-check-fill text-success me-1"></i>100% Genuine Microsoft Products</span>
      <span><span class="text-warning">★★★★★</span> 4.6/5 (4,722+ Reviews)</span>
      <span><i class="bi bi-lightning-charge-fill text-warning me-1"></i>Instant Digital Delivery</span>
    </div>
    <div class="d-flex gap-3 align-items-center">
      <span class="badge text-bg-warning text-dark">★ #1 Software Store</span>
      <a href="tel:<?= SITE_PHONE ?>" class="text-decoration-none text-white"><i class="bi bi-telephone-fill me-1"></i><?= SITE_PHONE ?></a>
    </div>
  </div>
</div>

<!-- Main navbar -->
<nav class="navbar navbar-expand-lg bg-body border-bottom sticky-top">
  <div class="container position-relative">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php" data-testid="brand-logo">
      <span class="logo-mark">U</span>
      <span>
        <span class="fw-bold d-block lh-1"><?= SITE_BRAND ?></span>
        <small class="text-secondary" style="font-size:.65rem; letter-spacing:.08em;">AUTHORIZED RESELLER</small>
      </span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item dropdown position-static">
          <a class="nav-link dropdown-toggle fw-semibold" href="#" data-bs-toggle="dropdown" data-testid="nav-microsoft">Microsoft Products</a>
          <div class="dropdown-menu mega p-4 shadow">
            <div class="row">
              <?php foreach (nav_microsoft() as $col => $groups): ?>
                <div class="col-lg-3 col-md-6 mb-3">
                  <div class="mega-heading mb-2"><?= esc($col) ?></div>
                  <?php foreach ($groups as $g => $navItems): ?>
                    <div class="group-title mt-2"><?= esc($g) ?></div>
                    <?php foreach ($navItems as $navItem): ?>
                      <a class="mega-link" href="product.php?slug=<?= esc(slugify($navItem)) ?>"><?= esc($navItem) ?></a>
                    <?php endforeach; ?>
                  <?php endforeach; ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle fw-semibold" href="#" data-bs-toggle="dropdown" data-testid="nav-antivirus">Antivirus</a>
          <div class="dropdown-menu p-3 shadow" style="min-width: 320px;">
            <?php foreach (nav_antivirus() as $g => $navItems): ?>
              <div class="mega-heading mb-1"><?= esc($g) ?></div>
              <?php foreach ($navItems as $navItem): ?>
                <a class="mega-link" href="product.php?slug=<?= esc(slugify($navItem)) ?>"><?= esc($navItem) ?></a>
              <?php endforeach; ?>
            <?php endforeach; ?>
          </div>
        </li>
        <li class="nav-item"><a class="nav-link fw-semibold" href="page.php?slug=contact-us">Request a Quote</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" href="shop.php" data-testid="nav-shop">Shop</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" href="blog.php">Blog</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <button class="btn btn-sm btn-outline-primary rounded-pill" onclick="toggleChat()" data-testid="ask-ai-btn"><i class="bi bi-stars me-1"></i>UCODE SOFTTECH AI</button>
        <div class="dropdown">
          <button class="btn btn-sm btn-outline-secondary dropdown-toggle rounded-pill" data-bs-toggle="dropdown" data-testid="currency-selector">
            <i class="bi bi-globe2 me-1"></i><?= esc($cur['code']) ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <?php foreach ($GLOBALS['CURRENCIES'] as $code => $c): ?>
              <li><a class="dropdown-item <?= $code === $cur['code'] ? 'active' : '' ?>" href="?cur=<?= $code ?>"><?= $c['flag'] ?> <?= $code ?> (<?= $c['symbol'] ?>)</a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <button class="btn btn-sm btn-outline-secondary rounded-circle" onclick="toggleTheme()" title="Toggle dark mode" data-testid="theme-toggle"><i id="theme-icon" class="bi bi-moon"></i></button>
        <?php $hUser = current_user(); ?>
        <a href="<?= $hUser ? 'account.php' : 'login.php' ?>" class="btn btn-sm btn-outline-secondary rounded-pill" data-testid="account-link">
          <i class="bi bi-person me-1"></i><?= $hUser ? esc(explode(' ', $hUser['name'])[0]) : 'Sign In' ?>
        </a>
        <a href="cart.php" class="btn btn-sm btn-primary rounded-pill position-relative" data-testid="cart-button">
          <i class="bi bi-cart3 me-1"></i>Cart
          <span class="cart-count-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger <?= cart_count() === 0 ? 'd-none' : '' ?>"><?= cart_count() ?></span>
        </a>
      </div>
    </div>
  </div>
</nav>
