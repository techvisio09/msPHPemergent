<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Blog | ' . SITE_BRAND;
$posts = db()->query('SELECT * FROM blog_posts')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <h1 class="fw-bold h2 mb-4">Blog</h1>
  <div class="row g-4">
    <?php foreach ($posts as $b): ?>
      <div class="col-lg-4 col-md-6">
        <a href="blog-post.php?id=<?= esc($b['id']) ?>" class="card h-100 text-decoration-none">
          <img src="<?= esc($b['image']) ?>" class="card-img-top object-fit-cover" style="height:200px;" alt="<?= esc($b['title']) ?>">
          <div class="card-body">
            <small class="text-secondary"><?= esc($b['date']) ?> · <?= esc($b['read_time']) ?></small>
            <h5 class="fw-bold mt-2 text-body"><?= esc($b['title']) ?></h5>
            <span class="text-primary small fw-semibold">Read more <i class="bi bi-arrow-right"></i></span>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
