<?php
// Shared helpers: session, currency, cart, products, rendering
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function esc($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

/* ---------------- Currency ---------------- */
if (isset($_GET['cur']) && isset($GLOBALS['CURRENCIES'][$_GET['cur']])) {
    $_SESSION['currency'] = $_GET['cur'];
}

function current_currency(): array
{
    $code = $_SESSION['currency'] ?? 'USD';
    return ['code' => $code] + $GLOBALS['CURRENCIES'][$code];
}

function format_price(float $usd): string
{
    $c = current_currency();
    return $c['symbol'] . number_format($usd * $c['rate'], 2);
}

/* ---------------- Auth ---------------- */
function ensure_admin(): void
{
    $stmt = db()->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([strtolower(ADMIN_EMAIL)]);
    if (!$stmt->fetch()) {
        $ins = db()->prepare('INSERT INTO users (email, name, password_hash, role) VALUES (?, ?, ?, ?)');
        $ins->execute([strtolower(ADMIN_EMAIL), 'Admin', password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT), 'admin']);
    }
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) return null;
    $stmt = db()->prepare('SELECT id, email, name, role FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}

function require_admin(): array
{
    $user = current_user();
    if (!$user || $user['role'] !== 'admin') {
        header('Location: login.php?next=admin.php');
        exit;
    }
    return $user;
}

/* ---------------- Cart (session) ---------------- */
function cart(): array
{
    return $_SESSION['cart'] ?? []; // [slug => qty]
}

function cart_count(): int
{
    return array_sum(cart());
}

function cart_items(): array
{
    $c = cart();
    if (!$c) return [];
    $in = implode(',', array_fill(0, count($c), '?'));
    $stmt = db()->prepare("SELECT * FROM products WHERE slug IN ($in)");
    $stmt->execute(array_keys($c));
    $items = [];
    foreach ($stmt->fetchAll() as $p) {
        $p['qty'] = $c[$p['slug']];
        $items[] = $p;
    }
    return $items;
}

function cart_subtotal(): float
{
    $t = 0;
    foreach (cart_items() as $i) $t += $i['price'] * $i['qty'];
    return $t;
}

/* ---------------- Products ---------------- */
function get_product(string $slug): ?array
{
    $stmt = db()->prepare('SELECT * FROM products WHERE slug = ?');
    $stmt->execute([$slug]);
    return $stmt->fetch() ?: null;
}

// Parent/alias category slugs -> list of granular categories
function category_children(string $slug): array
{
    $map = [
        'office-pc'  => ['office-2024-pc', 'office-2021-pc', 'office-2019-pc'],
        'office-mac' => ['office-2024-mac', 'office-2021-mac', 'office-2019-mac'],
        'office'     => ['office-2024-pc', 'office-2021-pc', 'office-2019-pc', 'office-2024-mac', 'office-2021-mac', 'office-2019-mac'],
        'windows'    => ['windows-11', 'windows-10'],
        'apps'       => ['microsoft-project', 'microsoft-visio'],
        'antivirus'  => ['bitdefender', 'mcafee'],
        // legacy aliases
        'microsoft-office'       => ['office-2024-pc', 'office-2021-pc', 'office-2019-pc', 'office-2024-mac', 'office-2021-mac', 'office-2019-mac'],
        'microsoft-office-2024'  => ['office-2024-pc', 'office-2024-mac'],
        'microsoft-office-2021'  => ['office-2021-pc', 'office-2021-mac'],
        'microsoft-office-2019'  => ['office-2019-pc', 'office-2019-mac'],
        'office-2024-for-mac'    => ['office-2024-mac'],
        'office-2021-for-mac'    => ['office-2021-mac'],
        'office-2019-for-mac'    => ['office-2019-mac'],
        'office-for-mac'         => ['office-2024-mac', 'office-2021-mac', 'office-2019-mac'],
        'office-for-macs'        => ['office-2024-mac', 'office-2021-mac', 'office-2019-mac'],
        'office-for-windows'     => ['office-2024-pc', 'office-2021-pc', 'office-2019-pc'],
        'windows-os'             => ['windows-11', 'windows-10'],
        'mcafee-antivirus'       => ['mcafee'],
        'microsoft-apps'         => ['microsoft-project', 'microsoft-visio'],
    ];
    return $map[$slug] ?? [$slug];
}

function category_title(string $slug): string
{
    $stmt = db()->prepare('SELECT name FROM categories WHERE slug = ?');
    $stmt->execute([$slug]);
    $row = $stmt->fetch();
    if ($row) return $row['name'];
    return ucwords(str_replace('-', ' ', $slug));
}

function get_products(array $categories = [], string $platform = '', string $sort = ''): array
{
    $sql = 'SELECT * FROM products';
    $where = [];
    $params = [];
    if ($categories) {
        $where[] = 'category IN (' . implode(',', array_fill(0, count($categories), '?')) . ')';
        $params = array_merge($params, $categories);
    }
    if ($platform === 'Windows' || $platform === 'Mac') {
        $where[] = 'platform = ?';
        $params[] = $platform;
    }
    if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
    $orders = [
        'price_asc'  => 'price ASC',
        'price_desc' => 'price DESC',
        'rating'     => 'rating DESC, reviews DESC',
        'reviews'    => 'reviews DESC',
        'newest'     => 'is_new DESC, id ASC',
    ];
    $sql .= ' ORDER BY ' . ($orders[$sort] ?? 'id ASC');
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function slugify(string $s): string
{
    $s = strtolower($s);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-');
}

/* ---------------- App icons ---------------- */
function app_icons(): array
{
    return [
        'word'       => 'https://gosoftwarebuy.com/assets/Microsoft_Office_Word_1765865381845-Cby-XFtN.png',
        'excel'      => 'https://gosoftwarebuy.com/assets/excel_1765865381846-Ch1DG1gu.jpeg',
        'powerpoint' => 'https://gosoftwarebuy.com/assets/Microsoft_Office_PowerPoint_1765865381846-CB2GUPqO.png',
        'outlook'    => 'https://gosoftwarebuy.com/assets/Microsoft_Outlook_Icon_1765865381846-DMb4j-mZ.png',
        'access'     => 'https://gosoftwarebuy.com/assets/Microsoft_Office_Access_1765865381846-C4OFiOlK.png',
    ];
}

/* ---------------- Mega menu data ---------------- */
function nav_microsoft(): array
{
    return [
        'OFFICE FOR PC' => [
            'Office 2024' => ['Microsoft Office 2024 Professional Plus (Windows)', 'Microsoft Office 2024 Professional Plus Lifetime License Windows PC', 'Microsoft Office Home 2024 (PC)', 'Microsoft Office Home & Business 2024 (PC)'],
            'Office 2021' => ['Microsoft Office 2021 Home & Business (Windows)', 'Microsoft Office 2021 Professional Plus (Windows)', 'Microsoft Office 2021 Home & Student (Windows)', 'Microsoft Word 2021 (Windows)', 'Microsoft Excel 2021 (Windows)'],
            'Office 2019' => ['Microsoft Office 2019 Home & Student (Windows)', 'Microsoft Office 2019 Home & Business (PC)', 'Microsoft Office 2019 Professional Plus (Windows)'],
        ],
        'OFFICE FOR MAC' => [
            'Office 2024 for Mac' => ['Microsoft Office Home & Business 2024 (Mac)', 'Microsoft Office Home 2024 (Mac)'],
            'Office 2021 for Mac' => ['Microsoft Office 2021 Home & Student (Mac)', 'Microsoft Office 2021 Home & Business (Mac)', 'Microsoft Word 2021 (Mac) Lifetime License No Subscription', 'Microsoft Excel 2021 (Mac) Lifetime License No Subscription'],
            'Office 2019 for Mac' => ['Microsoft Office Home And Business 2019 (Mac)', 'Microsoft Office Home And Student 2019 (Mac)'],
        ],
        'WINDOWS' => [
            'Windows 11' => ['Windows 11 Home', 'Windows 11 Pro'],
            'Windows 10' => ['Windows 10 Home', 'Windows 10 Pro'],
        ],
        'APPS' => [
            'Microsoft Project' => ['Microsoft Project 2024 Professional (PC)', 'Microsoft Project Professional 2021 (PC)', 'MS Project Professional 2019 (PC)'],
            'Microsoft Visio' => ['Microsoft Visio 2024 Professional (Windows PC)', 'Microsoft Visio 2021 Professional (Windows PC)', 'MS Visio Professional 2019 (PC)'],
        ],
    ];
}

function nav_antivirus(): array
{
    return [
        'BITDEFENDER' => [
            'Bitdefender Premium VPN — Unlimited Devices, 1 Year',
            'Bitdefender Antivirus for Mac — 1 Mac, 1 Year',
            'Bitdefender Antivirus for Mac — 1 Mac, 2 Years',
            'Bitdefender Antivirus for Mac — 3 Mac, 1 Year',
            'Bitdefender Antivirus for Mac — 3 Mac, 2 Years',
            'Bitdefender Small Office Security — 5 Devices, 1 Year',
        ],
        'MCAFEE' => ['McAfee+ Premium Individual - 1-Year / Unlimited Devices - USA'],
    ];
}

/* ---------------- Rendering helpers ---------------- */
function render_stars(float $rating): string
{
    $h = '<span class="text-warning">';
    for ($i = 1; $i <= 5; $i++) {
        $h .= $i <= round($rating) ? '<i class="bi bi-star-fill"></i>' : '<i class="bi bi-star"></i>';
    }
    return $h . '</span>';
}

function render_product_card(array $p): string
{
    $icons = app_icons();
    $discount = '';
    if ($p['original_price'] && $p['original_price'] > $p['price']) {
        $pct = round((1 - $p['price'] / $p['original_price']) * 100);
        $discount = '<span class="badge text-bg-danger position-absolute top-0 end-0 m-2">-' . $pct . '%</span>';
    }
    $badge = $p['badge'] ? '<span class="badge text-bg-primary position-absolute top-0 start-0 m-2">' . esc($p['badge']) . '</span>' : '';
    $apps = '';
    foreach (array_filter(explode(',', $p['apps'])) as $a) {
        if (isset($icons[$a])) $apps .= '<img src="' . esc($icons[$a]) . '" alt="' . esc($a) . '" class="app-chip" loading="lazy">';
    }
    $orig = ($p['original_price'] && $p['original_price'] > $p['price'])
        ? '<small class="text-secondary text-decoration-line-through ms-2">' . format_price((float)$p['original_price']) . '</small>' : '';
    return '
    <div class="card product-card h-100 position-relative" data-testid="product-card-' . esc($p['slug']) . '">
      ' . $badge . $discount . '
      <a href="product.php?slug=' . esc($p['slug']) . '" class="text-decoration-none">
        <div class="ratio ratio-1x1 bg-body-tertiary rounded-top product-img-wrap">
          <img src="' . esc($p['image']) . '" alt="' . esc($p['name']) . '" class="object-fit-contain p-3" loading="lazy">
        </div>
      </a>
      <div class="card-body d-flex flex-column">
        <div class="mb-1 small">' . render_stars((float)$p['rating']) . ' <span class="text-secondary">(' . (int)$p['reviews'] . ')</span></div>
        <a href="product.php?slug=' . esc($p['slug']) . '" class="text-decoration-none text-body fw-semibold product-title mb-2">' . esc($p['name']) . '</a>
        <div class="mb-2">' . $apps . '</div>
        <div class="mt-auto d-flex align-items-center justify-content-between">
          <div><span class="fw-bold text-primary fs-5">' . format_price((float)$p['price']) . '</span>' . $orig . '</div>
          <button class="btn btn-sm btn-primary rounded-pill add-to-cart-btn" data-slug="' . esc($p['slug']) . '" data-testid="add-to-cart-' . esc($p['slug']) . '"><i class="bi bi-cart-plus"></i> Add</button>
        </div>
      </div>
    </div>';
}

function generate_order_number(): string
{
    return 'UC' . date('ymd') . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
}
