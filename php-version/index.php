<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = SITE_BRAND . ' | Genuine Microsoft Software at Unbeatable Prices';

$bestSellers = db()->query("SELECT * FROM products WHERE badge IS NOT NULL ORDER BY reviews DESC LIMIT 8")->fetchAll();
$newArrivals = db()->query("SELECT * FROM products WHERE is_new = 1 ORDER BY reviews DESC LIMIT 4")->fetchAll();
$testimonials = db()->query("SELECT * FROM testimonials ORDER BY rating DESC LIMIT 6")->fetchAll();
$faqs = db()->query("SELECT * FROM faqs")->fetchAll();
$posts = db()->query("SELECT * FROM blog_posts LIMIT 3")->fetchAll();
$hero = get_product('microsoft-office-2024-professional-plus-windows');

include __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="hero py-5">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <span class="badge rounded-pill text-bg-light border mb-3"><i class="bi bi-lightning-charge-fill text-warning me-1"></i>Instant Digital Delivery</span>
        <h1 class="display-4">Boost Productivity with Microsoft Office 2024 <span class="accent">for Business and Personal Use</span></h1>
        <p class="text-secondary fs-5 mt-3">Trusted by over fifty thousand users across the globe.</p>
        <ul class="list-unstyled d-grid gap-2 my-4">
          <li><i class="bi bi-check-circle-fill text-success me-2"></i>100% Genuine Microsoft License Keys</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i>Perpetual Access — No Subscriptions</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i>Instant Digital Delivery</li>
        </ul>
        <div class="d-flex gap-3 flex-wrap">
          <a href="shop.php" class="btn btn-primary btn-lg rounded-pill px-4" data-testid="hero-shop-now">Shop Now <i class="bi bi-arrow-right"></i></a>
          <a href="category.php?slug=office" class="btn btn-outline-secondary btn-lg rounded-pill px-4">Compare Editions</a>
        </div>
        <div class="d-flex gap-5 mt-5">
          <div><div class="fs-3 fw-bold">50K+</div><small class="text-secondary">Happy Customers</small></div>
          <div><div class="fs-3 fw-bold">24/7</div><small class="text-secondary">Instant Delivery</small></div>
          <div><div class="fs-3 fw-bold">4.9/5</div><small class="text-secondary">Customer Rating</small></div>
        </div>
      </div>
      <div class="col-lg-5">
        <?php if ($hero): ?>
        <div class="card shadow-lg border-0 p-4 text-center position-relative">
          <span class="badge text-bg-warning text-dark position-absolute top-0 start-50 translate-middle">BEST SELLER</span>
          <img src="<?= esc($hero['image']) ?>" alt="<?= esc($hero['name']) ?>" class="img-fluid mx-auto" style="max-height:260px; object-fit:contain;">
          <h5 class="fw-bold mt-3">Office 2024 Professional Plus</h5>
          <div class="mb-2"><?= render_stars((float)$hero['rating']) ?> <small class="text-secondary">(<?= (int)$hero['reviews'] ?>)</small></div>
          <div>
            <span class="fs-3 fw-bold text-primary"><?= format_price((float)$hero['price']) ?></span>
            <small class="text-secondary text-decoration-line-through ms-2"><?= format_price((float)$hero['original_price']) ?></small>
          </div>
          <a href="product.php?slug=<?= esc($hero['slug']) ?>" class="btn btn-primary rounded-pill mt-3">View Product</a>
          <small class="text-success mt-2"><i class="bi bi-lightning-charge-fill"></i> Key delivered in minutes</small>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- Trust strip -->
<div class="border-bottom py-3">
  <div class="container d-flex justify-content-center gap-4 flex-wrap small text-secondary">
    <span><i class="bi bi-shield-check text-primary me-1"></i>SSL Secured</span>
    <span><i class="bi bi-check2-circle text-primary me-1"></i>30-Day Guarantee</span>
    <span><i class="bi bi-patch-check text-primary me-1"></i>Microsoft Verified</span>
    <span><strong>Shopper Approved</strong> 5,519+ verified reviews <span class="text-warning">★ 4.6</span></span>
  </div>
</div>

<!-- Categories: one-line scrollable browse bar -->
<section class="py-5">
  <div class="container">
    <h2 class="fw-bold mb-4">Browse by Category</h2>
    <div class="d-flex align-items-center gap-2">
      <span class="small fw-semibold text-secondary flex-shrink-0">Browse:</span>
      <div class="overflow-auto flex-grow-1" style="scrollbar-width:thin;" data-testid="browse-toggle-bar">
        <div class="d-flex gap-2 pb-2" style="width:max-content;">
          <?php
          $chips = [
            ['office-2024-pc', 'Office 2024 (PC)'], ['office-2024-mac', 'Office 2024 (Mac)'],
            ['office-2021-pc', 'Office 2021 (PC)'], ['office-2021-mac', 'Office 2021 (Mac)'],
            ['office-2019-pc', 'Office 2019 (PC)'], ['office-2019-mac', 'Office 2019 (Mac)'],
            ['office-pc', 'Office for Windows'], ['office-mac', 'Office for Mac'], ['office', 'Microsoft Office'],
            ['windows-11', 'Windows 11'], ['windows-10', 'Windows 10'], ['windows', 'Windows OS'],
            ['microsoft-project', 'Microsoft Project'], ['microsoft-visio', 'Microsoft Visio'], ['apps', 'Microsoft Apps'],
            ['bitdefender', 'Bitdefender'], ['mcafee', 'McAfee Antivirus'], ['antivirus', 'Antivirus'],
          ];
          foreach ($chips as [$s, $n]): ?>
            <a class="cat-chip flex-shrink-0" href="category.php?slug=<?= $s ?>" data-testid="browse-chip-<?= $s ?>"><?= esc($n) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Best Sellers -->
<section class="py-5 bg-body-tertiary">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold mb-0">Best Sellers</h2>
      <a href="shop.php" class="text-decoration-none fw-semibold">View All <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
      <?php foreach ($bestSellers as $p): ?>
        <div class="col-xl-3 col-lg-4 col-sm-6"><?= render_product_card($p) ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- New Arrivals -->
<section class="py-5">
  <div class="container">
    <h2 class="fw-bold mb-4">New Arrivals</h2>
    <div class="row g-4">
      <?php foreach ($newArrivals as $p): ?>
        <div class="col-xl-3 col-lg-4 col-sm-6"><?= render_product_card($p) ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Why choose us -->
<section class="py-5 bg-body-tertiary">
  <div class="container">
    <h2 class="fw-bold text-center mb-5">Why Choose <?= SITE_BRAND ?>?</h2>
    <div class="row g-4 text-center">
      <div class="col-md-3 col-6"><i class="bi bi-patch-check-fill text-primary fs-1"></i><h6 class="fw-bold mt-3">100% Genuine</h6><small class="text-secondary">Every key verified and sourced from authorized distributors.</small></div>
      <div class="col-md-3 col-6"><i class="bi bi-lightning-charge-fill text-primary fs-1"></i><h6 class="fw-bold mt-3">Instant Delivery</h6><small class="text-secondary">License keys emailed within 15-30 minutes of purchase.</small></div>
      <div class="col-md-3 col-6"><i class="bi bi-arrow-counterclockwise text-primary fs-1"></i><h6 class="fw-bold mt-3">Money-back Guarantee</h6><small class="text-secondary">Full refund on unactivated licenses, no questions asked.</small></div>
      <div class="col-md-3 col-6"><i class="bi bi-headset text-primary fs-1"></i><h6 class="fw-bold mt-3">Expert Support</h6><small class="text-secondary"><?= SITE_HOURS ?> — free installation help.</small></div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="py-5">
  <div class="container">
    <h2 class="fw-bold mb-4">What Our Customers Say</h2>
    <div class="row g-4">
      <?php foreach ($testimonials as $t): ?>
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 p-3">
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="badge rounded-circle text-bg-primary p-2"><?= esc($t['initials']) ?></span>
              <div>
                <div class="fw-bold small"><?= esc($t['name']) ?></div>
                <small class="text-secondary"><?= esc($t['location']) ?></small>
              </div>
              <span class="ms-auto small"><?= render_stars((float)$t['rating']) ?></span>
            </div>
            <p class="small text-secondary mb-0"><?= esc($t['text']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="py-5 bg-body-tertiary">
  <div class="container" style="max-width: 860px;">
    <h2 class="fw-bold text-center mb-4">Frequently Asked Questions</h2>
    <div class="accordion" id="faqAcc">
      <?php foreach ($faqs as $i => $f): ?>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button <?= $i ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>"><?= esc($f['question']) ?></button>
          </h2>
          <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i ? '' : 'show' ?>" data-bs-parent="#faqAcc">
            <div class="accordion-body small text-secondary"><?= esc($f['answer']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Blog -->
<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold mb-0">From Our Blog</h2>
      <a href="blog.php" class="text-decoration-none fw-semibold">All Posts <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
      <?php foreach ($posts as $b): ?>
        <div class="col-lg-4">
          <a href="blog-post.php?id=<?= esc($b['id']) ?>" class="card h-100 text-decoration-none">
            <img src="<?= esc($b['image']) ?>" class="card-img-top object-fit-cover" style="height:180px;" alt="<?= esc($b['title']) ?>">
            <div class="card-body">
              <small class="text-secondary"><?= esc($b['date']) ?> · <?= esc($b['read_time']) ?></small>
              <h6 class="fw-bold mt-2 text-body"><?= esc($b['title']) ?></h6>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
