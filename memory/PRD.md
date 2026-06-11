# PRD — UCODE SOFTTECH Software Store

## Original Problem Statement
Create a pixel-perfect clone of gosoftwarebuy.com, rebranded as "UCODE SOFTTECH LLC". Includes categorized mega-menu catalog, Ask AI feature, multi-currency selector (GBP, USD, EUR, CAD, AUD), Dark Mode, Shopping Cart, Checkout with ProAssist up-sell modal, and specific Header/Footer structures.

## Current State
All catalog data lives in `/app/frontend/src/mock.js`. Backend `server.py` now has its FIRST real API: the AI chat endpoint.

## Backend (as of Jun 10, 2026)
- **AI Sales Assistant** `POST /api/chat` {session_id, message} → SSE stream (`data: {"t": token}` ... `data: {"done": true}`)
  - emergentintegrations LlmChat, **openai/gpt-5** (NOTE: gateway rejects "gpt-5.4" alias for this key; gpt-5 verified working), EMERGENT_LLM_KEY in backend/.env
  - System prompt "Max": answers product Qs briefly, collects name/email/phone one at a time, then offers toll-free 1-888-632-9902 (Mon-Fri 9-6 EST) or callback (24 business hours)
  - Lead capture via hidden `[LEAD]{json}[/LEAD]` marker at reply end → parsed, upserted to `db.leads` (by session_id), stripped before storing in `db.chat_messages` (roles user/assistant)
  - In-memory `chat_sessions` dict per session_id (resets on reload — history persistence in DB only)
- Frontend `JivoChat.jsx`: session uuid in localStorage `ucode_chat_session`, fetch-streamed SSE rendering with typing dots, strips `[LEAD]` marker from display, fallback message with phone on error
- Verified end-to-end: curl multi-turn (lead saved w/ callback_requested=true) + browser UI test (streamed reply, marker never shown, lead saved)

## Verified (Jun 11, 2026)
- Full frontend regression test PASSED 100% after the major refactor (Header, CategoryPage, ProductDetail/Sections, JivoChat, variants.js) — mega-menu, currency switch, dark mode, filters/sort, variant blur, add-to-cart, ProAssist modal, checkout form, AI chat streaming, mobile 390px. Report: /app/test_reports/iteration_1.json
- Fixed browser tab title → "UCODE SOFTTECH LLC | Genuine Microsoft Software" (public/index.html)
- Fixed Radix a11y warning: added DialogDescription to ProAssist modal (Cart.jsx)

## Checkout Payment Method Selector (Jun 11, 2026)
- Checkout "Secure Payment" section now has radio-style Card vs PayPal options (data-testid: pay-method-card / pay-method-paypal)
- Card selected → card form (number/expiry/CVV) + blue "Pay Securely · {total}" button
- PayPal selected → card form hidden, PayPal info panel (buyer protection bullets) + yellow PayPal-branded "Continue" button; placeOrder toast says "Redirecting to PayPal…"
- Still MOCKED flow — real Stripe/PayPal integration is the P1 task

## Fulfillment, Admin Panel & UX Pack (Jun 11, 2026)
### License key delivery emails (Resend)
- `backend/emails.py`: elegant HTML order email (product image + dashed key box, activation steps, "charge appears as UCODE SOFTTECH LLC on your card statement", support footer)
- RESEND_API_KEY empty by design → emails stored in `email_outbox` as "queued" (visible in admin); set key + SENDER_EMAIL in backend/.env to go live
- Keys auto-assigned from `license_keys` inventory on payment (fulfill_order in payments finalize); no key in stock → email says key follows shortly
### Admin Panel (/admin, role=admin)
- Tabs: Products (price/badge/inStock edit), Orders (status select + resend email), Leads (callback flags), Key Inventory (add/delete per product), Emails (outbox)
- API under /api/admin/* with require_admin guard (401/403 verified); inStock=false blocks checkout (400)
### UX items 1-7 (all delivered)
- Chat renamed "UCODE SOFTTECH AI — Ask Anything" (launcher + header buttons open chat via 'ucode-open-chat' event)
- In-chat lead form (name/email/phone) → Request Callback (saves lead, "agent is going to call you... be near your phone" + connected-to-live-agent flow) or Call button; skippable; POST /api/leads
- Checkout phone country-code selector (12 codes)
- Product detail "Buy Now" (adds + goes to /cart); Add to Cart keeps toast prompt; out-of-stock state handled
- Post-payment thank-you: check-email copy, Installation Guide button, phone/email(→contact page)/chat options
- Home Browse bar: 18 chips in one scrollable line, alias category slugs added to CategoryPage (office, antivirus, office-for-windows, etc.)
- "Email Us" buttons (About/Product/FAQ) → /page/contact-us
- /api/products now supports optional ?category= filter
### Testing (iteration_3.json): backend 24/24 pytest; frontend 100% of new flows

## Full-Stack Migration Complete (Jun 11, 2026) — P0 + P1 + P2
### P0: Catalog in MongoDB
- 37 products + 12 categories seeded idempotently on startup (`backend/seed.py` + `seed_data.json` generated from old mock.js)
- APIs: GET /api/products, /api/products/{id}, /api/categories
- Frontend `CatalogContext` fetches once, gates render with splash; feeds `variants.js` via `setCatalog()`; mock.js now holds only static content (testimonials/faqs/blog/logos/appIcons)
### P1: Stripe Payments (REAL, test mode)
- emergentintegrations hosted checkout; STRIPE_API_KEY=sk_test_emergent in backend/.env
- POST /api/payments/checkout/session (server-side pricing from DB, creates order pending_payment + payment_transactions initiated), GET /api/payments/checkout/status/{id} (polls, finalizes exactly once), POST /api/webhook/stripe
- Frontend: Checkout form → Stripe redirect → /checkout/success polls status → cart cleared on paid
- FIXED 1¢ truncation bug: library does int(amount*100); we pass (round(total*100)+0.1)/100 — verified exact cents for all values to $3,000
- PayPal option shown DISABLED ("Coming Soon") — needs user's PayPal business credentials to enable
### P2: Authentication (both methods, one users collection)
- JWT email/password: register/login/logout/me/refresh, bcrypt, httpOnly cookies (secure, samesite=none), brute-force lockout (5 fails → 15 min 429), forgot/reset password endpoints
- Emergent Google social login: /api/auth/google/session exchange, user_sessions collection, AuthCallback handles #session_id synchronously
- Frontend: /login, /register (with Google button), /account (profile + My Orders with status badges), header Sign In/account link
- Admin: admin@ucodesofttechus.com / Admin@UC2026! (see /app/memory/test_credentials.md)
### Backend restructured
- server.py → routes/ (catalog, auth, orders, payments, chat) + auth_utils.py + database.py + seed.py + tests/ (15 pytest tests, all passing)
### Testing (iteration_2.json)
- Backend 15/15; frontend 100% critical flows incl. REAL Stripe payment with 4242 card e2e, order shows Paid on /account; AI chat regression OK

## Standalone PHP/Bootstrap Version (Jun 11, 2026)
### Updated to FULL PARITY with React app (Jun 11, 2026 — second pass)
- Auth: register.php/login.php/account.php (password_hash, session, order history); admin auto-seeded from config.php (admin@ucodesofttechus.com / Admin@UC2026!)
- Admin panel admin.php: Products (price/badge edit), Orders (status select triggers fulfillment, resend email), Leads (callback flags), Key Inventory (add/delete), Emails (outbox + admin-email-preview.php)
- includes/email.php: same elegant HTML email (key box, statement note "UCODE SOFTTECH LLC"); Resend via cURL or queued in email_outbox when RESEND_API_KEY empty
- includes/stripe.php: hosted Stripe checkout via HTTP API; STRIPE_SECRET_KEY empty → DEMO MODE (order paid + fulfilled instantly)
- UX parity: chat renamed UCODE SOFTTECH AI + lead form (ajax/lead.php) with callback flow, checkout phone country-code select, product Buy Now, new thank-you page (installation guide + phone/email/chat), one-line Browse bar
- New tables in database.sql: users, license_keys, email_outbox; chat_leads + orders extended
- Tested e2e locally (PHP 8.2 + MariaDB): register/login/account, admin actions, demo checkout → paid+fulfilled+key assigned+email queued, lead form, email HTML contains key + statement note
- Created at `/app/php-version/` per user request — for hosting OUTSIDE Emergent (cPanel/shared hosting). Does NOT replace the React app.
- Stack: PHP 8 + MySQL (PDO) + Bootstrap 5.3 CDN. Full site: Home, Shop (filter/sort), Category, Product Detail, Cart (session + ProAssist modal), Checkout (Card/PayPal selector, saves orders to MySQL), Order Success, Legal/Support pages (DB-driven), Blog.
- `database.sql` auto-generated from mock.js (37 products, 18 categories, legal/support pages, blog, testimonials, FAQs) via /tmp/gen_seed.mjs.
- Features: 5-currency selector (session), dark mode (data-bs-theme + localStorage), mega menu, Ask AI chat (OpenAI via config key, contact-box fallback + lead capture to chat_leads table).
- Tested locally with PHP built-in server + MariaDB: all pages 200, cart→checkout→order e2e verified, currency conversion verified, both themes + mega menu screenshot verified.
- Checkout in PHP version is demo flow (orders saved, no real charge). README.md has setup instructions.

## Next Phases (user-approved order, Jun 11, 2026)
- **P0**: Backend migration — move mock.js + variants.js catalog to MongoDB; CRUD APIs for Products, Categories, Orders; wire frontend to API
- **P1**: Stripe payment integration on Checkout (test key in environment)
- **P2**: Authentication — BOTH email/password (JWT) AND Emergent-managed Google social login ("My Account")

## Implemented (as of Jun 10, 2026)
- Full multi-page frontend: Home, Shop, Category pages, Product Detail, Cart, Checkout, Info pages, Blog, About
- Context providers: CartContext (localStorage, qty support), CurrencyContext (5 currencies), ThemeContext (dark mode w/ App.css overrides)
- ProAssist up-sell modal at Checkout; colorful payment SVGs; UCODE SOFTTECH branding throughout
- **Product Detail page rebuilt (Jun 10, 2026)** to match gosoftwarebuy product page:
  - Badge row (platform / year / In Stock / Lifetime License), rating, "Includes" app icon chips
  - **Edition selector** and **OS selector (PC/Mac)** — navigate to the real matching catalog product via `/app/frontend/src/data/variants.js` (base/version/edition/OS parsing + deduped catalog)
  - **Version selector (Jun 10, 2026)**: Office 2024/2021/2019, Windows 11/10 — navigates across version families
  - **Blur-disabled unavailable options (Jun 10, 2026)**: edition list is the union across the base; edition/OS/version combos not in the catalog render blurred (opacity-50, blur, cursor-not-allowed) and non-clickable — availability matches user-specified year/OS matrix
  - OS option is enabled when ANY product of that version exists on that OS (click jumps to closest edition); edition blur stays exact per (version, OS) matrix (Jun 10, 2026 user request)
  - Fixed missing `platform`/`apps` fields on businessProducts in mock.js (H&B 2024 Mac was parsed as PC → wrongly blurred); parseVariant also falls back to "(mac)" in name when platform is absent
- **Category pages upgraded (Jun 10, 2026)**: new `pages/CategoryPage.jsx` (filters/titles moved from InfoPage) — "{Category} Products" title + product count, Platform filter pills (All/Windows/Mac), grid/list view toggle, sort dropdown (Newest, Price asc/desc, Top Rated, Most Reviewed), list view rows with add-to-cart. InfoPage delegates category slugs to it.
  - Granular OS slugs (office-2024-pc/-mac etc.) map via `baseMap` to year-wide base lists with a pre-selected platform, so All/Windows/Mac filtering works across both OSes (Jun 10, 2026)
  - **Year + Edition filters (Jun 10, 2026)**: category toolbar gained Year (All/2024/2021/2019) and Edition (All/H&B/Pro Plus/H&S/Home) pill rows under Platform; options derived from parseVariant on the category's products, rows auto-hide when <2 options; combined filtering + clear-filters empty state
  - **Shop page Year filter (Jun 10, 2026)**: Shop.jsx gained a Year dropdown (All/2024/2021/2019) using parseVariant version matching, alongside Platform + Sort selects
  - **Year-correct box art (Jun 10, 2026)**: mock.js extraImg extended with per-year image URLs (hb2021, proPlus2019, hs2019Mac, win10Pro, project2021, visio2019, etc.) — no product shows another year's artwork; verified zero 2024-art leaks in 2019/2021 categories
- **Why Choose Us page (Jun 10, 2026)**: added to supportPages with user content — heading "Why Thousands Choose BITBY WEBTECH SOFTWARE", 4 stat cards, 8 feature cards, Shop Now CTA. SupportPage renderer gained `stats` and `cta` section types + optional `heading` override.
- **Customer Reviews / Blog / Affiliate pages (Jun 10, 2026)**: customer-reviews in supportPages (ratingSummary 4.6 + distribution bars + 12 reviewGrid cards); Blog.jsx rebuilt ("Software Tips & Guides", category tabs All/Product Guides/How-To/Buying/Comparisons, featured + grid, 6 posts with own POSTS data); affiliate-program in supportPages (4 benefit cards, 4 steps, commission table 8-15% with note, affiliateForm with toast submit, contact Client@bitbywebtech.us). New SupportPage section types: ratingSummary, reviewGrid, affiliateForm; Table supports note.
- **Legal pages + Sitemap (Jun 10, 2026)**: 7 policy pages from user content rebranded to UCODE SOFTTECH LLC (entity COMPANY.legal, email/phone from company.js, site ucodesofttechus.com) — privacy-policy, terms-of-service, refund-policy, shipping-delivery, payment-policy, cookie-policy, do-not-sell (CCPA opt-out form w/ toast). Data: `data/legalPages.js`; renderer: `pages/LegalPage.jsx` (sections: h/paras/list/after/optOutForm); InfoPage delegates legal slugs. `pages/Sitemap.jsx` at /sitemap with 7 link groups (product links resolved via findProduct with category fallbacks). Footer legal row now links to all real pages.
- **Hero visual (Jun 10, 2026)**: replaced person photo with product showcase — main tilted card (Office 2024 Pro Plus w/ BEST SELLER badge, stars, price), side cards Windows 11 Pro + Office 2024 Mac (hidden on <sm), "Key delivered in minutes" chip; all cards link to product pages, prices use currency context, products resolved via findProduct.
- **Brand logo (Jun 10, 2026)**: new SVG brand mark in `components/Logo.jsx` (gradient blue→indigo rounded square, white "U" wrapping a keyhole, optional emerald status dot via `status` prop) — replaces letter-box logos in Header, Footer, Checkout.
- **Chat box + mobile menu additions (Jun 10, 2026)**: JivoChat.jsx rebuilt as functional chat (message list, send → mock auto-reply with phone info, "Have a Question?" block) rendered GLOBALLY via App.js (removed from Home); positioned bottom-24 right-5 to clear the preview "Made with Emergent" badge that blocked clicks. Mobile menu: added Disclaimer link + "Have a Question?" gradient card. CHAT IS FRONTEND-MOCKED (no real agent/backend).
- **Mobile responsive (Jun 10, 2026)**: proper mobile hamburger menu in Header (expandable Microsoft Products/Antivirus groups with real category links, Ask AI, currency pill row, dark toggle; mobileGroup state). Fixed Checkout 111px mobile overflow (trust row + steps row + payment icons now flex-wrap; checkout logo G→U). Verified 0px horizontal overflow at 390px across home/category/product/cart/checkout/contact/reviews/sitemap/blog/why-choose-us/about/affiliate/disclaimer/privacy.
- **Header/menu polish (Jun 10, 2026)**: VolumePricingCard added to both mega menus (Request a Quote → /page/contact-us, phone block); hover-gap fix via 250ms close timer (openMS/openAV/scheduleClose/cancelClose); global ScrollToTop component in App.js (scrolls on pathname change); logo letter G→U in Header+Footer
- **Brand cleanup (Jun 10, 2026)**: all visible "BITBY WEBTECH SOFTWARE" and "Gosoftware" strings replaced with UCODE SOFTTECH LLC (AboutUs, Disclaimer, supportPages why-choose-us/reviews/affiliate, AboutSection, Discover, JivoChat, company.js); affiliate contactEmail now COMPANY.email. Image asset URLs (gosoftwarebuy.com hosts) intentionally unchanged.
- **About Us rebuilt (Jun 10, 2026)**: user-provided BITBY WEBTECH SOFTWARE content arranged like reference — hero + breadcrumb, 4 stat cards (50,000+ / 4.8/5 / 180-Day / 24/7), Mission + 4 value cards, checklist + Why Choose Us split with Shop Now, gradient help CTA. NOTE: About page + Disclaimer use "BITBY WEBTECH SOFTWARE" brand while header/footer still say "UCODE SOFTTECH" — full site rebrand not yet confirmed by user.
  - `findProduct()` in variants.js resolves both original ids and slugged-name ids (fixed mega-menu URL fallback bug)
- **Dark mode visibility fixes (Jun 10, 2026)**: App.css overrides for colored -600/-700 text (blue/emerald/amber/orange/rose/purple), -100 backgrounds, empty star colors, selector ring/border colors
- **Disclaimer page (Jun 10, 2026)**: `/disclaimer` route (`pages/Disclaimer.jsx`), linked first in footer legal row. Content per user (entity: BITBY WEBTECH SOFTWARE as independent service provider; contact: UCODE email/phone) + Google Ads/PPC compliance section
- **Rich support pages (Jun 10, 2026)**: 7 polished pages (My Account, Help Center, Installation Guide, Activation Help, FAQs, Contact Us, Returns & Refunds) modeled on gosoftwarebuy structure with original copy
  - Data: `/app/frontend/src/data/supportPages.js`; renderer: `pages/SupportPage.jsx` (section types: cards, listCards, steps, accordion, table, check, contactMethods, contactForm, contactInfo)
  - InfoPage.jsx delegates to SupportPage for these slugs; other slugs (why-choose-us etc.) use old simple renderer
  - Contact form is FRONTEND-ONLY (toast on submit, no backend)
  - Fixed dark-mode hero gradient bug: Tailwind `via-white` bakes color into `--tw-gradient-stops` (no `--tw-gradient-via` var) — App.css now rebuilds stops dark
  - Quantity stepper + Add to Cart (qty-aware), 30-Day guarantee, sold count, trust chips, verified reviews box
  - Product Description, System Requirements (OS-specific), Need Help + Why Buy cards, "More options" grid, Customer Reviews, Compare Similar Products, product FAQ accordion, You May Also Like
  - Self-tested: edition/OS navigation, qty, add-to-cart all verified via browser automation

## Key Files
- `/app/frontend/src/mock.js` — catalog (to migrate to MongoDB later)
- `/app/frontend/src/data/variants.js` — variant family/edition/OS resolution + deduped `catalog` export
- `/app/frontend/src/pages/ProductDetail.jsx` — full product page
- `/app/frontend/src/context/CartContext.js` — addToCart(product, qty)
- `/app/frontend/src/App.css` — dark mode overrides (class-based on slate/white utilities)

## Backlog (updated Jun 11, 2026)
- ~~P0: Backend APIs (MongoDB migration)~~ DONE — FastAPI routes in /app/backend/routes/, seeded MongoDB
- ~~P1: Stripe payments~~ DONE — hosted checkout + status polling + webhook
- ~~P2: Auth~~ DONE — JWT + Emergent Google social login; Admin panel with Products/Orders/Leads/Keys/Emails tabs
- ~~Code Quality Report fixes~~ DONE Jun 11, 2026 (see Changelog below)
- **P2 (needs user confirmation)**: Sales Dashboard tab in Admin (revenue per day, best-selling products) — DONE Jun 11, 2026 (see Changelog)
- **P3**: Persist contact/affiliate form submissions to backend (currently toast-only)
- **P3**: Header "Ask AI" button opens chat widget directly

## Changelog — Jun 11, 2026 (PHP full conversion parity)
- **PHP version now has FULL page parity with the React app** (user re-requested "convert entire project to PHP/CSS/HTML/Bootstrap"; standalone mirror at /app/php-version was audited and gaps filled):
  - NEW `about-us.php` (stats, mission, values, checklist, help CTA)
  - NEW `sitemap.php` (7 link groups mirroring React Sitemap)
  - NEW `disclaimer` page row in `pages` table (live MySQL + database.sql) — fixes previously dead footer link
  - NEW Version/Edition/OS variant selectors on `product.php` (ported parse_variant/get_variant_group/find_variant/render_variant_row to functions.php) — verified working on Office + Windows products with correct sibling links and blurred unavailable options
  - Footer: added About Us + Sitemap links
  - All pages curl-verified HTTP 200 via php -S; product page screenshot verified

## Changelog — Jun 11, 2026 (Product images, Chat rename, Checkout payment UI)
- **Antivirus product images (tested 100% iteration_6.json)**: replaced placeholder Unsplash image with real box-shot images (gosoftwarebuy.com/objects/uploads/) for 7 products (6 Bitdefender + 1 McAfee) — updated in live MongoDB, backend/seed_data.json, php-version/database.sql, AND live MySQL ucode_store
- **Chat rename**: widget/launcher/panel/header buttons now say just "Chat" (was "UCODE SOFTTECH AI") in React (Header.jsx, JivoChat.jsx) and PHP (header.php, footer.php); welcome message no longer brand-prefixed
- **Checkout payment UI (React, mirrors PHP)**: PayPal option now selectable (no "Coming Soon"); card option shows simple Card Number / Expiry / CVV inputs (decorative — real entry on Stripe hosted page); pay button switches to yellow PayPal style when PayPal selected; Stripe redirect verified for card flow

## Changelog — Jun 11, 2026 (Sales Dashboard)
- **Admin Sales Dashboard (React + PHP, tested 100% iteration_5.json)**:
  - Backend: `GET /api/admin/dashboard` in `routes/admin.py` — summary (total revenue, paid orders, avg order value, 7-day revenue), revenue_by_day (last 30 days, paid+delivered orders), best_sellers (top 8 by units via $unwind items aggregation)
  - Frontend: `components/admin/DashboardTab.jsx` — 4 stat cards, recharts BarChart (30 days, custom tooltip), best-sellers ranked list; Dashboard is now the FIRST and DEFAULT admin tab; error state if fetch fails
  - PHP mirror: `admin.php` dashboard tab (default) with SQL aggregations + CSS bar chart + best-sellers list

## Changelog — Jun 11, 2026 (Code Quality session)
- **React refactoring (Code Quality Report — COMPLETE, tested 100% iteration_4.json, zero React console warnings)**:
  - Hook deps: `CheckoutSuccess.jsx` useEffect now `[sessionId, clear]` (eslint-disable removed); `CartContext.js` mutators (addToCart/removeFromCart/updateQty/clear) wrapped in `useCallback`
  - Component extraction: `Admin.jsx` tabs → `components/admin/{ProductsTab,OrdersTab,LeadsTab,KeysTab,EmailsTab,TableBits}.jsx`; `JivoChat.jsx` → `components/chat/{chatApi.js,LeadForm.jsx}`; `ProductDetail.jsx` → `pages/ProductDetailInfo.jsx` (generic OptionSelector + info sections); `Hero.jsx` → `sections/HeroVisual.jsx`; `AboutUs.jsx` → `pages/AboutSections.jsx`; `Footer.jsx` → `components/FooterSections.jsx`
  - Array-index keys eliminated app-wide (stars → [1..5], content-derived keys in SupportPage/Testimonials/FAQ/LegalPage/Disclaimer/Account/Header/Checkout; chat messages keyed by stable id)
  - Empty catch blocks now log (`AuthContext`, `AuthCallback`, `CatalogContext`, `LeadForm`, `JivoChat`); unused imports/vars removed (only remaining lint note is vendored `use-toast.js`)
- **PHP version cleanup (/app/php-version)**: empty catch in `order-success.php` now logs; `checkout.php` order fetch uses prepared statement; FIXED subtotal display bug (showed total instead of subtotal); `email.php` prepares key statements once outside loop; `admin.php` products tab fixed invalid `<form>`-inside-`<tr>` HTML using HTML5 `form` attribute (prevents silent save failures); `ajax/chat.php` logs cURL failures. All `php -l` clean.
- Known cosmetic (not actionable): browser natively logs guest `/api/auth/me` 401 in console; request already caught in code.

## Notes
- Brand is "UCODE SOFTTECH LLC" — never revert to "Go Software"
- Preview URL: use REACT_APP_BACKEND_URL from /app/frontend/.env
- Credentials in /app/memory/test_credentials.md (admin verified working Jun 11, 2026)
- Dual codebases: React app (served) + standalone PHP mirror at /app/php-version (not served) — apply user-requested changes to BOTH unless told otherwise
