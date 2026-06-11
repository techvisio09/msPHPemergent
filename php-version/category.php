<?php
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? 'office';
$platform = $_GET['platform'] ?? '';
$sort = $_GET['sort'] ?? '';
$title = category_title($slug);
$pageTitle = $title . ' | ' . SITE_BRAND;
$products = get_products(category_children($slug), $platform, $sort);

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="index.php">Home</a></li>
      <li class="breadcrumb-item active"><?= esc($title) ?></li>
    </ol>
  </nav>
  <h1 class="fw-bold h2 mb-1" data-testid="category-title"><?= esc($title) ?> Products</h1>
  <p class="text-secondary mb-4"><?= count($products) ?> products</p>

  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="btn-group" role="group">
      <?php foreach (['' => 'All', 'Windows' => 'Windows', 'Mac' => 'Mac'] as $val => $label): ?>
        <a href="?slug=<?= esc($slug) ?>&platform=<?= $val ?>&sort=<?= esc($sort) ?>" class="btn btn-sm <?= $platform === $val ? 'btn-primary' : 'btn-outline-secondary' ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </div>
    <form method="get" class="d-flex align-items-center gap-2">
      <input type="hidden" name="slug" value="<?= esc($slug) ?>">
      <input type="hidden" name="platform" value="<?= esc($platform) ?>">
      <label class="small text-secondary">Sort:</label>
      <select name="sort" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
        <option value="">Default</option>
        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
        <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>Top Rated</option>
        <option value="reviews" <?= $sort === 'reviews' ? 'selected' : '' ?>>Most Reviewed</option>
      </select>
    </form>
  </div>

  <?php if (!$products): ?>
    <div class="alert alert-light border text-center py-5">No products found in this category. <a href="shop.php">Browse all products</a>.</div>
  <?php endif; ?>

  <div class="row g-4">
    <?php foreach ($products as $p): ?>
      <div class="col-xl-3 col-lg-4 col-sm-6"><?= render_product_card($p) ?></div>
    <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
