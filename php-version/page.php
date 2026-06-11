<?php
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$page = null;
if ($slug) {
    $stmt = db()->prepare('SELECT * FROM pages WHERE slug = ?');
    $stmt->execute([$slug]);
    $page = $stmt->fetch();
}
$pageTitle = ($page ? $page['title'] : 'Page Not Found') . ' | ' . SITE_BRAND;

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5" style="max-width: 860px;">
  <?php if ($page): ?>
    <h1 class="fw-bold" data-testid="page-title"><?= esc($page['title']) ?></h1>
    <?php if ($page['updated']): ?><p class="text-secondary small">Last updated: <?= esc($page['updated']) ?></p><?php endif; ?>
    <hr>
    <div class="page-content"><?= $page['content'] /* trusted HTML seeded from database.sql */ ?></div>

    <?php if ($slug === 'contact-us'): ?>
      <div class="card p-4 mt-4">
        <h5 class="fw-bold mb-3">Get in touch</h5>
        <div class="row g-3 small">
          <div class="col-md-4"><i class="bi bi-telephone-fill text-primary me-2"></i><a href="tel:<?= SITE_PHONE ?>"><?= SITE_PHONE ?></a></div>
          <div class="col-md-4"><i class="bi bi-envelope-fill text-primary me-2"></i><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></div>
          <div class="col-md-4"><i class="bi bi-clock-fill text-primary me-2"></i><?= SITE_HOURS ?></div>
        </div>
        <button class="btn btn-outline-primary rounded-pill mt-3 align-self-start" onclick="toggleChat()"><i class="bi bi-stars me-1"></i>Ask AI Assistant</button>
      </div>
    <?php endif; ?>
  <?php else: ?>
    <div class="text-center py-5">
      <h1 class="fw-bold">Page not found</h1>
      <a href="index.php" class="btn btn-primary rounded-pill px-4 mt-3">Back to Home</a>
    </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
