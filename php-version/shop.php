<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Shop All Products | ' . SITE_BRAND;

$platform = $_GET['platform'] ?? '';
$sort = $_GET['sort'] ?? '';
$products = get_products([], $platform, $sort);

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <h1 class="fw-bold h2 mb-1">All Products</h1>
  <p class="text-secondary mb-4"><?= count($products) ?> products</p>

  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="btn-group" role="group">
      <?php foreach (['' => 'All', 'Windows' => 'Windows', 'Mac' => 'Mac'] as $val => $label): ?>
        <a href="?platform=<?= $val ?>&sort=<?= esc($sort) ?>" class="btn btn-sm <?= $platform === $val ? 'btn-primary' : 'btn-outline-secondary' ?>" data-testid="filter-<?= $label ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </div>
    <form method="get" class="d-flex align-items-center gap-2">
      <input type="hidden" name="platform" value="<?= esc($platform) ?>">
      <label class="small text-secondary">Sort:</label>
      <select name="sort" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()" data-testid="sort-select">
        <option value="">Default</option>
        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
        <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>Top Rated</option>
        <option value="reviews" <?= $sort === 'reviews' ? 'selected' : '' ?>>Most Reviewed</option>
      </select>
    </form>
  </div>

  <div class="row g-4">
    <?php foreach ($products as $p): ?>
      <div class="col-xl-3 col-lg-4 col-sm-6"><?= render_product_card($p) ?></div>
    <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
