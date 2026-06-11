# UCODE SOFTTECH Store — PHP / Bootstrap Version

A standalone PHP + MySQL + Bootstrap 5 version of the UCODE SOFTTECH software store.
Host it on any standard PHP hosting (cPanel, shared hosting, VPS).

## Requirements
- PHP 8.0+ (with `pdo_mysql` and `curl` extensions)
- MySQL 5.7+ / MariaDB 10.3+

## Setup (5 minutes)

1. **Create a MySQL database** (e.g. `ucode_store`) in your hosting panel.
2. **Import the seed data**: in phpMyAdmin, select the database → Import → choose `database.sql`.
   Or via terminal: `mysql -u USER -p ucode_store < database.sql`
3. **Edit `config.php`**: set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` to your database credentials.
4. **Upload all files** to your web root (e.g. `public_html/`).
5. Open the site — done!

## Optional: Ask AI chat (OpenAI)
The floating "Ask AI" chat works in two modes:
- **No key (default):** shows a contact box with your phone/email and captures leads (email/phone typed by visitors are saved to the `chat_leads` table).
- **With key:** set `OPENAI_API_KEY` in `config.php` (get one at https://platform.openai.com/api-keys) and the chat answers product questions with AI (`gpt-4o-mini`).

## Local development
```bash
php -S localhost:8080
```
(with a local MySQL running and `config.php` pointed at it)

## Structure
```
config.php          — DB credentials, company info, currencies, OpenAI key
database.sql        — schema + full product/page/blog seed data
includes/           — db.php (PDO), functions.php (helpers), header.php, footer.php
assets/css|js       — custom styles & JS (dark mode, cart AJAX, chat)
index.php           — Home
shop.php            — all products with filter/sort
category.php?slug=  — category listing
product.php?slug=   — product detail
cart.php            — session cart + ProAssist upsell modal
checkout.php        — billing form, Card/PayPal selector, saves order to MySQL
order-success.php   — confirmation
page.php?slug=      — legal & support pages (from DB)
blog.php / blog-post.php
ajax/cart.php       — cart JSON API
ajax/chat.php       — Ask AI endpoint (OpenAI or fallback)
```

## Notes
- Currency selector (USD/EUR/GBP/CAD/AUD) converts prices client-side rates set in `config.php`.
- Dark mode is persisted in the visitor's browser (Bootstrap 5.3 `data-bs-theme`).
- Checkout is a **demo flow** — it stores orders in MySQL but does not charge cards. Integrate Stripe/PayPal server-side before going live.
- Orders are in the `orders` + `order_items` tables; chat leads in `chat_leads`.
