<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'About Us | ' . SITE_BRAND;
include __DIR__ . '/includes/header.php';

$stats = [
    ['icon' => 'bi-people-fill', 'color' => 'primary', 'value' => '50,000+', 'label' => 'Happy Customers'],
    ['icon' => 'bi-star-fill', 'color' => 'warning', 'value' => '4.8/5', 'label' => 'Average Rating'],
    ['icon' => 'bi-arrow-counterclockwise', 'color' => 'success', 'value' => '180-Day', 'label' => 'Money-Back Guarantee'],
    ['icon' => 'bi-clock-fill', 'color' => 'info', 'value' => '24/7', 'label' => 'Expert Support'],
];
$values = [
    ['icon' => 'bi-shield-check', 'color' => 'success', 'title' => 'Authenticity First', 'text' => 'We source all licenses through authorized channels. Every key is verified before delivery — no exceptions.'],
    ['icon' => 'bi-lightning-charge-fill', 'color' => 'warning', 'title' => 'Speed & Reliability', 'text' => 'Our automated delivery system ensures you receive your license key within 15–30 minutes, every time.'],
    ['icon' => 'bi-headset', 'color' => 'primary', 'title' => 'Customer-First Support', 'text' => 'We go beyond selling products. Our team is available 24/7 to help with installation, activation, and any issue you face.'],
    ['icon' => 'bi-cash-coin', 'color' => 'danger', 'title' => 'Unbeatable Value', 'text' => 'We negotiate directly to bring you genuine Microsoft software at up to 80% off retail — savings you can count on.'],
];
$checklist = [
    'Verified genuine Microsoft license keys',
    'Instant email delivery in 15–30 minutes',
    'Lifetime perpetual licenses — no renewal fees',
    '180-day money-back guarantee',
    '24/7 free installation support',
    'Up to 80% off Microsoft retail prices',
    'Trusted by 50,000+ customers worldwide',
    'Secure 256-bit SSL checkout',
];
?>
<div class="bg-body-tertiary border-bottom" data-testid="about-hero">
  <div class="container py-5">
    <nav aria-label="breadcrumb"><ol class="breadcrumb small"><li class="breadcrumb-item"><a href="index.php">Home</a></li><li class="breadcrumb-item active">About Us</li></ol></nav>
    <div class="text-center mx-auto" style="max-width: 760px;">
      <div class="text-primary fw-bold small mb-2" style="letter-spacing: .25em;">OUR STORY</div>
      <h1 class="display-5 fw-bold">About <?= SITE_LEGAL ?></h1>
      <p class="text-secondary mt-3">We're <?= SITE_LEGAL ?> — your trusted source for genuine Microsoft Office licenses at unbeatable prices. Instant delivery, lifetime licenses, and professional support since 2020.</p>
    </div>
    <div class="row g-3 mt-4" data-testid="about-stats">
      <?php foreach ($stats as $s): ?>
        <div class="col-6 col-lg-3">
          <div class="card text-center p-4 h-100">
            <i class="bi <?= $s['icon'] ?> text-<?= $s['color'] ?> fs-3"></i>
            <div class="fs-4 fw-bold mt-2"><?= $s['value'] ?></div>
            <div class="small text-secondary"><?= $s['label'] ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<section class="py-5" data-testid="about-mission">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-6">
        <div class="text-primary fw-bold small mb-2" style="letter-spacing: .25em;">OUR MISSION</div>
        <h2 class="fw-bold">Making Genuine Software Accessible to Everyone</h2>
        <p class="text-secondary mt-3">We believe everyone deserves access to genuine, full-featured Microsoft software without paying retail prices. Founded in 2020, <?= SITE_LEGAL ?> was built on a simple idea: you shouldn't have to choose between authenticity and affordability.</p>
        <p class="text-secondary">We go beyond simply selling products. Our philosophy revolves around problem-solving — ensuring we address any challenges our customers encounter with installation, activation, or usage.</p>
        <p class="text-secondary">Today, over 50,000 customers worldwide trust us for their Microsoft software needs. We're proud of every 5-star review and every customer who saved hundreds of dollars on software they own for life.</p>
      </div>
      <div class="col-lg-6">
        <div class="row g-3" data-testid="about-values">
          <?php foreach ($values as $v): ?>
            <div class="col-sm-6">
              <div class="card p-4 h-100">
                <i class="bi <?= $v['icon'] ?> text-<?= $v['color'] ?> fs-4"></i>
                <h6 class="fw-bold mt-2 mb-1"><?= $v['title'] ?></h6>
                <p class="small text-secondary mb-0"><?= $v['text'] ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 bg-body-tertiary" data-testid="about-why-choose">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <div class="card p-4">
          <?php foreach ($checklist as $x): ?>
            <div class="d-flex align-items-center gap-2 py-1 small fw-medium"><i class="bi bi-check-circle-fill text-success"></i><?= $x ?></div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="text-primary fw-bold small mb-2" style="letter-spacing: .25em;">WHY CHOOSE US</div>
        <h2 class="fw-bold">The Smarter Way to Buy Microsoft Software</h2>
        <p class="text-secondary mt-3">We're not just a software reseller — we're a team of professionals dedicated to helping you get the most out of your Microsoft experience. From the moment you purchase to long after you're up and running, we're here for you.</p>
        <p class="text-secondary">With our 180-day money-back guarantee, you take zero risk. If something doesn't work as expected, we make it right — no questions asked.</p>
        <a href="shop.php" class="btn btn-primary btn-lg rounded-pill px-4 mt-2" data-testid="about-shop-now-btn">Shop Now <i class="bi bi-arrow-right ms-1"></i></a>
      </div>
    </div>
  </div>
</section>

<section class="py-5" data-testid="about-help-cta">
  <div class="container">
    <div class="rounded-4 text-center text-white p-5" style="background: linear-gradient(135deg, #2563eb, #4338ca);">
      <h2 class="fw-bold">Have Questions? We're Here to Help.</h2>
      <p class="opacity-75 mx-auto" style="max-width: 540px;">Our support team is available 24/7 — reach out by email, phone, or live chat.</p>
      <div class="d-flex justify-content-center gap-2 flex-wrap mt-4">
        <a href="page.php?slug=contact-us" class="btn btn-light rounded-pill px-4 fw-semibold" data-testid="about-contact-btn">Contact Us <i class="bi bi-arrow-right ms-1"></i></a>
        <a href="tel:<?= SITE_PHONE ?>" class="btn btn-outline-light rounded-pill px-4" data-testid="about-call-btn"><i class="bi bi-telephone me-1"></i><?= SITE_PHONE ?></a>
        <a href="mailto:<?= SITE_EMAIL ?>" class="btn btn-outline-light rounded-pill px-4" data-testid="about-email-btn"><i class="bi bi-envelope me-1"></i>Email Us</a>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
