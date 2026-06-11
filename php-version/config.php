<?php
// ============================================================
// UCODE SOFTTECH Store - Configuration
// Edit these values to match your hosting environment.
// ============================================================

// --- Database (MySQL) ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'ucode_store');
define('DB_USER', 'root');
define('DB_PASS', '');

// --- Optional: OpenAI API key for the "Ask AI" chat widget ---
// Get one at https://platform.openai.com/api-keys
// Leave empty to show a phone/email contact box instead.
define('OPENAI_API_KEY', '');
define('OPENAI_MODEL', 'gpt-4o-mini');

// --- Company ---
define('SITE_BRAND', 'UCODE SOFTTECH');
define('SITE_LEGAL', 'UCODE SOFTTECH LLC');
define('SITE_PHONE', '1-888-632-9902');
define('SITE_EMAIL', 'Reachout@ucodesofttechus.com');
define('SITE_HOURS', 'Mon-Sat, 9 AM - 6 PM EST');
define('SITE_ADDRESS', '101 NW 83rd St, Kansas City, MO 64118');

// --- ProAssist upsell price (USD) ---
define('PRO_ASSIST_PRICE', 47.00);

// --- Currencies (rates relative to USD) ---
$GLOBALS['CURRENCIES'] = [
    'USD' => ['symbol' => '$',    'rate' => 1.00, 'flag' => '🇺🇸'],
    'EUR' => ['symbol' => '€',    'rate' => 0.92, 'flag' => '🇪🇺'],
    'GBP' => ['symbol' => '£',    'rate' => 0.79, 'flag' => '🇬🇧'],
    'CAD' => ['symbol' => 'CA$',  'rate' => 1.37, 'flag' => '🇨🇦'],
    'AUD' => ['symbol' => 'AU$',  'rate' => 1.52, 'flag' => '🇦🇺'],
];
