<?php /* Footer + chat widget + scripts */ ?>
<footer class="footer-dark pt-5 pb-4 mt-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="logo-mark">U</span>
          <span class="fw-bold text-white"><?= SITE_BRAND ?></span>
        </div>
        <p class="small">Genuine Microsoft software licenses with instant digital delivery. Trusted by 50,000+ customers worldwide.</p>
        <p class="small mb-1"><i class="bi bi-geo-alt me-2"></i><?= SITE_ADDRESS ?></p>
        <p class="small mb-1"><i class="bi bi-telephone me-2"></i><a href="tel:<?= SITE_PHONE ?>"><?= SITE_PHONE ?></a></p>
        <p class="small mb-1"><i class="bi bi-envelope me-2"></i><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>
        <p class="small"><i class="bi bi-clock me-2"></i><?= SITE_HOURS ?></p>
      </div>
      <div class="col-lg-2 col-6">
        <h6 class="text-white fw-bold mb-3">Shop</h6>
        <ul class="list-unstyled small d-grid gap-2">
          <li><a href="category.php?slug=office-pc">Office for PC</a></li>
          <li><a href="category.php?slug=office-mac">Office for Mac</a></li>
          <li><a href="category.php?slug=windows">Windows OS</a></li>
          <li><a href="category.php?slug=apps">Project & Visio</a></li>
          <li><a href="category.php?slug=antivirus">Antivirus</a></li>
          <li><a href="shop.php">All Products</a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-6">
        <h6 class="text-white fw-bold mb-3">Support</h6>
        <ul class="list-unstyled small d-grid gap-2">
          <li><a href="account.php">My Account</a></li>
          <li><a href="about-us.php">About Us</a></li>
          <li><a href="page.php?slug=help-center">Help Center</a></li>
          <li><a href="page.php?slug=installation-guide">Installation Guide</a></li>
          <li><a href="page.php?slug=activation-help">Activation Help</a></li>
          <li><a href="page.php?slug=faqs">FAQs</a></li>
          <li><a href="page.php?slug=contact-us">Contact Us</a></li>
          <li><a href="page.php?slug=returns-refunds">Returns & Refunds</a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-6">
        <h6 class="text-white fw-bold mb-3">Legal</h6>
        <ul class="list-unstyled small d-grid gap-2">
          <li><a href="page.php?slug=privacy-policy">Privacy Policy</a></li>
          <li><a href="page.php?slug=terms-of-service">Terms of Service</a></li>
          <li><a href="page.php?slug=refund-policy">Refund Policy</a></li>
          <li><a href="page.php?slug=cookie-policy">Cookie Policy</a></li>
          <li><a href="page.php?slug=disclaimer">Disclaimer</a></li>
          <li><a href="sitemap.php">Sitemap</a></li>
        </ul>
      </div>
    </div>
    <hr class="border-secondary my-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
      <small>© <?= date('Y') ?> <?= SITE_LEGAL ?>. All rights reserved.</small>
      <div class="d-flex gap-2 align-items-center small">
        <i class="bi bi-shield-lock"></i> SSL Secured
        <span class="mx-1">•</span>
        <i class="bi bi-credit-card"></i> Visa · Mastercard · Amex · Discover · PayPal
      </div>
    </div>
  </div>
</footer>

<!-- UCODE SOFTTECH AI chat widget -->
<button id="chat-bubble" onclick="toggleChat()" aria-label="Open chat" data-testid="chat-bubble"><i class="bi bi-chat-dots"></i></button>
<div id="chat-panel" data-testid="chat-panel">
  <div id="chat-head" class="d-flex justify-content-between align-items-center">
    <div>
      <div class="fw-bold"><i class="bi bi-stars me-1"></i>Chat</div>
      <small style="opacity:.85">Ask anything · Max, AI assistant</small>
    </div>
    <button class="btn btn-sm text-white" onclick="toggleChat()"><i class="bi bi-x-lg"></i></button>
  </div>
  <div id="chat-body">
    <div class="chat-msg bot">Hi there! 👋 Ask me anything about Microsoft Office, Windows, antivirus, pricing or installation.</div>
    <div id="chat-lead-form" class="card p-3 mb-2" style="display:none;" data-testid="chat-lead-form">
      <div class="small fw-bold mb-2">Let's get you connected — fill in your details:</div>
      <input id="lead-name" class="form-control form-control-sm mb-2" placeholder="Full name" data-testid="lead-name">
      <input id="lead-email" type="email" class="form-control form-control-sm mb-2" placeholder="Email address" data-testid="lead-email">
      <input id="lead-phone" class="form-control form-control-sm mb-2" placeholder="Phone number" data-testid="lead-phone">
      <button class="btn btn-sm btn-primary w-100 mb-1" onclick="submitLead(true)" data-testid="lead-callback-btn"><i class="bi bi-telephone-outbound me-1"></i>Request a Callback</button>
      <a href="tel:<?= SITE_PHONE ?>" class="btn btn-sm btn-outline-primary w-100 mb-1" onclick="submitLead(false)" data-testid="lead-call-btn"><i class="bi bi-telephone me-1"></i>Call <?= SITE_PHONE ?></a>
      <button class="btn btn-sm btn-link w-100 text-secondary p-0" style="font-size:.7rem;" onclick="skipLead()" data-testid="lead-skip-btn">Skip — just ask a question</button>
    </div>
  </div>
  <div class="px-3 py-2 border-top small text-secondary"><i class="bi bi-headset text-primary me-1"></i><strong>Prefer to talk?</strong> <?= SITE_HOURS ?> · <a href="tel:<?= SITE_PHONE ?>" class="fw-bold"><?= SITE_PHONE ?></a></div>
  <form class="d-flex gap-2 p-2 border-top" onsubmit="sendChat(event)">
    <input id="chat-input" class="form-control form-control-sm" placeholder="Ask anything..." autocomplete="off" data-testid="chat-input">
    <button class="btn btn-sm btn-primary" type="submit" data-testid="chat-send"><i class="bi bi-send"></i></button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
