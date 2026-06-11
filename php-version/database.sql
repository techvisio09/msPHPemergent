-- UCODE SOFTTECH Store - MySQL schema + seed data
-- Import: mysql -u USER -p DATABASE < database.sql

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(191) NOT NULL UNIQUE,
  name VARCHAR(255) NOT NULL,
  platform VARCHAR(20) NOT NULL DEFAULT 'Windows',
  category VARCHAR(50) NOT NULL,
  badge VARCHAR(50) DEFAULT NULL,
  is_new TINYINT(1) NOT NULL DEFAULT 0,
  price DECIMAL(10,2) NOT NULL,
  original_price DECIMAL(10,2) DEFAULT NULL,
  rating DECIMAL(2,1) NOT NULL DEFAULT 4.5,
  reviews INT NOT NULL DEFAULT 0,
  image VARCHAR(500) DEFAULT NULL,
  apps VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
  slug VARCHAR(50) PRIMARY KEY,
  name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS pages (
  slug VARCHAR(100) PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  updated VARCHAR(50) DEFAULT NULL,
  content MEDIUMTEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS blog_posts (
  id VARCHAR(100) PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  date VARCHAR(50) NOT NULL,
  read_time VARCHAR(20) NOT NULL,
  image VARCHAR(500) DEFAULT NULL,
  content MEDIUMTEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS testimonials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  initials VARCHAR(5) NOT NULL,
  location VARCHAR(100) DEFAULT NULL,
  product VARCHAR(100) DEFAULT NULL,
  text TEXT NOT NULL,
  rating INT NOT NULL DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS faqs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  question VARCHAR(255) NOT NULL,
  answer TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_number VARCHAR(20) NOT NULL UNIQUE,
  email VARCHAR(255) NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  phone VARCHAR(50) DEFAULT NULL,
  address VARCHAR(255) NOT NULL,
  address2 VARCHAR(255) DEFAULT NULL,
  country VARCHAR(5) NOT NULL DEFAULT 'US',
  city VARCHAR(100) NOT NULL,
  state VARCHAR(100) NOT NULL,
  zip VARCHAR(20) NOT NULL,
  payment_method VARCHAR(20) NOT NULL DEFAULT 'card',
  currency VARCHAR(5) NOT NULL DEFAULT 'USD',
  subtotal DECIMAL(10,2) NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  pro_assist TINYINT(1) NOT NULL DEFAULT 0,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  fulfilled TINYINT(1) NOT NULL DEFAULT 0,
  stripe_session_id VARCHAR(120) DEFAULT NULL,
  user_id INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_slug VARCHAR(191) NOT NULL,
  name VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  qty INT NOT NULL DEFAULT 1,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS chat_leads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  session_id VARCHAR(64) NOT NULL,
  name VARCHAR(100) DEFAULT NULL,
  email VARCHAR(255) DEFAULT NULL,
  phone VARCHAR(50) DEFAULT NULL,
  callback_requested TINYINT(1) NOT NULL DEFAULT 0,
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS license_keys (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_slug VARCHAR(191) NOT NULL,
  license_key VARCHAR(120) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'available',
  order_id INT DEFAULT NULL,
  assigned_at TIMESTAMP NULL DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS email_outbox (
  id INT AUTO_INCREMENT PRIMARY KEY,
  recipient VARCHAR(255) NOT NULL,
  subject VARCHAR(255) NOT NULL,
  html MEDIUMTEXT NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'queued',
  note VARCHAR(255) DEFAULT NULL,
  order_id INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Products
INSERT INTO products (slug, name, platform, category, badge, is_new, price, original_price, rating, reviews, image, apps) VALUES
('microsoft-office-2024-professional-plus-windows', 'Microsoft Office 2024 Professional Plus (Windows)', 'Windows', 'office-2024-pc', 'Best Seller', 0, 209.99, 499.99, 4.5, 3341, 'https://gosoftwarebuy.com/objects/uploads/0b75264b-57e7-4d20-aaec-09fcb721a003.webp', 'word,excel,powerpoint,outlook,access'),
('microsoft-office-2024-professional-plus-lifetime-license-windows-pc', 'Microsoft Office 2024 Professional Plus Lifetime License Windows PC', 'Windows', 'office-2024-pc', NULL, 0, 219.99, 499.99, 4.7, 821, 'https://gosoftwarebuy.com/objects/uploads/0b75264b-57e7-4d20-aaec-09fcb721a003.webp', 'word,excel,powerpoint,outlook,access'),
('microsoft-office-home-2024-pc', 'Microsoft Office Home 2024 (PC)', 'Windows', 'office-2024-pc', 'Best Seller', 1, 126.99, 199.99, 4.8, 1675, 'https://gosoftwarebuy.com/objects/uploads/b04b5656-069b-4fd0-b263-7df79dc283d2.webp', 'word,excel,powerpoint'),
('microsoft-office-home-business-2024-pc', 'Microsoft Office Home & Business 2024 (PC)', 'Windows', 'office-2024-pc', 'Hot Pick', 1, 228.99, 249.99, 5, 321, 'https://gosoftwarebuy.com/objects/uploads/2d315548-e524-44a1-b2dd-56c7fce033ca.webp', 'word,excel,powerpoint,outlook'),
('microsoft-office-2021-home-business-windows', 'Microsoft Office 2021 Home & Business (Windows)', 'Windows', 'office-2021-pc', NULL, 0, 184.99, 249.99, 4.7, 1820, 'https://gosoftwarebuy.com/objects/uploads/acd82d8c-be22-43e4-b015-3cf9ff75db77.webp', 'word,excel,powerpoint,outlook'),
('microsoft-office-2021-professional-plus-windows', 'Microsoft Office 2021 Professional Plus (Windows)', 'Windows', 'office-2021-pc', 'Best Seller', 0, 154.99, 399.99, 4.8, 2640, 'https://gosoftwarebuy.com/objects/uploads/a9a44051-e2dc-4fa8-b7d3-e550d7a949ac.webp', 'word,excel,powerpoint,outlook,access'),
('microsoft-office-2021-home-student-windows', 'Microsoft Office 2021 Home & Student (Windows)', 'Windows', 'office-2021-pc', NULL, 0, 109.99, 149.99, 4.6, 980, 'https://gosoftwarebuy.com/objects/uploads/412929f4-f9be-4906-a504-4c46c819a537.webp', 'word,excel,powerpoint'),
('microsoft-word-2021-windows', 'Microsoft Word 2021 (Windows)', 'Windows', 'office-2021-pc', NULL, 0, 105.3, 129.99, 5, 5920, 'https://gosoftwarebuy.com/objects/uploads/bd8d407d-1454-43c4-9cac-c4a21245efc7.jpeg', 'word'),
('microsoft-excel-2021-windows', 'Microsoft Excel 2021 (Windows)', 'Windows', 'office-2021-pc', NULL, 0, 111.95, 129.99, 4.7, 980, 'https://gosoftwarebuy.com/objects/uploads/eeba1fcb-011f-457a-ac32-eb7181331fd3.jpeg', 'excel'),
('microsoft-office-2019-home-student-windows', 'Microsoft Office 2019 Home & Student (Windows)', 'Windows', 'office-2019-pc', NULL, 0, 89.99, 149.99, 4.6, 1240, 'https://gosoftwarebuy.com/objects/uploads/aa5a7c1f-7f75-496e-8946-909b89c38d16.webp', 'word,excel,powerpoint'),
('microsoft-office-2019-home-business-pc', 'Microsoft Office 2019 Home & Business (PC)', 'Windows', 'office-2019-pc', NULL, 0, 149.99, 219.99, 4.7, 1810, 'https://gosoftwarebuy.com/objects/uploads/4769c714-41bd-4857-9838-6a387912bcc8.webp', 'word,excel,powerpoint,outlook'),
('microsoft-office-2019-professional-plus-windows', 'Microsoft Office 2019 Professional Plus (Windows)', 'Windows', 'office-2019-pc', 'Best Seller', 0, 129.99, 349.99, 4.8, 4120, 'https://gosoftwarebuy.com/objects/uploads/7f154a51-bf2a-4100-a97e-c7a9b7dc4295.png', 'word,excel,powerpoint,outlook,access'),
('microsoft-office-home-business-2024-mac', 'Microsoft Office Home & Business 2024 (Mac)', 'Mac', 'office-2024-mac', NULL, 0, 194.99, 249.99, 4.9, 313, 'https://gosoftwarebuy.com/objects/uploads/9d466d61-3373-4757-9ca0-6e0d3c0d900b.png', 'word,excel,powerpoint,outlook'),
('microsoft-office-home-2024-mac', 'Microsoft Office Home 2024 (Mac)', 'Mac', 'office-2024-mac', 'Hot Pick', 1, 126.99, 199.99, 4.9, 1342, 'https://gosoftwarebuy.com/objects/uploads/39a05ab7-7423-4c91-b249-3f0be547bf0e.webp', 'word,excel,powerpoint'),
('microsoft-office-2021-home-student-mac', 'Microsoft Office 2021 Home & Student (Mac)', 'Mac', 'office-2021-mac', NULL, 0, 114.99, 149.99, 4.7, 1230, 'https://gosoftwarebuy.com/objects/uploads/86602394-a311-402b-b6b6-c856f00f6537.webp', 'word,excel,powerpoint'),
('microsoft-office-2021-home-business-mac', 'Microsoft Office 2021 Home & Business (Mac)', 'Mac', 'office-2021-mac', NULL, 0, 174.99, 249.99, 4.8, 1410, 'https://gosoftwarebuy.com/objects/uploads/edbd0fee-d40c-4e39-9a15-5259abcd8e1f.webp', 'word,excel,powerpoint,outlook'),
('microsoft-word-2021-mac-lifetime-license-no-subscription', 'Microsoft Word 2021 (Mac) Lifetime License No Subscription', 'Mac', 'office-2021-mac', NULL, 0, 117.99, 149.99, 5, 5341, 'https://gosoftwarebuy.com/objects/uploads/f71005e5-ec72-4ea3-a9a5-20ac4bdc5e90.jpeg', 'word'),
('microsoft-excel-2021-mac-lifetime-license-no-subscription', 'Microsoft Excel 2021 (Mac) Lifetime License No Subscription', 'Mac', 'office-2021-mac', NULL, 0, 119.99, 149.99, 4.8, 3210, 'https://gosoftwarebuy.com/objects/uploads/845686f3-6fac-46f7-b85b-e753daae1774.jpeg', 'excel'),
('microsoft-office-home-and-business-2019-mac', 'Microsoft Office Home And Business 2019 (Mac)', 'Mac', 'office-2019-mac', NULL, 0, 124.99, 249, 4.8, 9763, 'https://gosoftwarebuy.com/objects/uploads/ffbd6dc4-fc72-47d0-b004-0d42cd6d9904.webp', 'word,excel,powerpoint,outlook'),
('microsoft-office-home-and-student-2019-mac', 'Microsoft Office Home And Student 2019 (Mac)', 'Mac', 'office-2019-mac', NULL, 0, 94.99, 149.99, 4.7, 4120, 'https://gosoftwarebuy.com/objects/uploads/d062bb32-b3b4-4d94-a696-ba3de6d1c3f6.webp', 'word,excel,powerpoint'),
('windows-11-home', 'Windows 11 Home', 'Windows', 'windows-11', NULL, 1, 59.99, 139.99, 4.8, 250, 'https://gosoftwarebuy.com/objects/uploads/61ac8338-ed16-46ba-ac43-8093a15baee3.webp', ''),
('windows-11-pro', 'Windows 11 Pro', 'Windows', 'windows-11', 'Best Seller', 1, 79.99, 199.99, 4.9, 980, 'https://gosoftwarebuy.com/objects/uploads/d025652d-aa29-46af-8805-742525cd186d.png', ''),
('windows-10-home', 'Windows 10 Home', 'Windows', 'windows-10', NULL, 0, 49.99, 139.99, 4.7, 1840, 'https://gosoftwarebuy.com/objects/uploads/6b8a6fa4-cf8e-4ba2-8a92-c274266e1db4.webp', ''),
('windows-10-pro', 'Windows 10 Pro', 'Windows', 'windows-10', 'Best Seller', 0, 69.99, 199.99, 4.8, 3120, 'https://gosoftwarebuy.com/objects/uploads/5a33025e-e120-4434-9770-54f062b14253.webp', ''),
('microsoft-project-2024-professional-pc', 'Microsoft Project 2024 Professional (PC)', 'Windows', 'microsoft-project', 'Best Seller', 1, 199.99, 999.99, 5, 178, 'https://gosoftwarebuy.com/objects/uploads/9b4165be-b5dd-49c7-8805-21de5910ae53.webp', ''),
('microsoft-project-professional-2021-pc', 'Microsoft Project Professional 2021 (PC)', 'Windows', 'microsoft-project', NULL, 0, 159.99, 799.99, 4.8, 421, 'https://gosoftwarebuy.com/objects/uploads/44e92817-a2f4-4bbc-8f0f-1a89b93ed861.jpg', ''),
('ms-project-professional-2019-pc', 'MS Project Professional 2019 (PC)', 'Windows', 'microsoft-project', NULL, 0, 129.99, 699.99, 4.7, 612, 'https://gosoftwarebuy.com/objects/uploads/2c3767b6-4115-4d27-9b78-a8ef6ae9ac34.webp', ''),
('microsoft-visio-2024-professional-windows-pc', 'Microsoft Visio 2024 Professional (Windows PC)', 'Windows', 'microsoft-visio', NULL, 1, 199.99, 249.99, 5, 120, 'https://gosoftwarebuy.com/objects/uploads/37d9b172-466f-4a5a-ae7b-3043f58bde86.webp', ''),
('microsoft-visio-2021-professional-windows-pc', 'Microsoft Visio 2021 Professional (Windows PC)', 'Windows', 'microsoft-visio', NULL, 0, 169.99, 229.99, 4.8, 340, 'https://gosoftwarebuy.com/objects/uploads/c2c422e6-3554-4532-aeed-f4bcc28a780f.webp', ''),
('ms-visio-professional-2019-pc', 'MS Visio Professional 2019 (PC)', 'Windows', 'microsoft-visio', NULL, 0, 149.99, 199.99, 4.7, 510, 'https://gosoftwarebuy.com/objects/uploads/a57bd227-6b70-42ab-a037-692f78b85e42.webp', ''),
('bitdefender-premium-vpn-unlimited-devices-1-year', 'Bitdefender Premium VPN — Unlimited Devices, 1 Year', 'Windows', 'bitdefender', NULL, 0, 49.99, 79.99, 4.7, 320, 'https://gosoftwarebuy.com/objects/uploads/5a4e900b-eaf4-4768-b67e-bb5ee9094ff6.png', ''),
('bitdefender-antivirus-for-mac-1-mac-1-year', 'Bitdefender Antivirus for Mac — 1 Mac, 1 Year', 'Mac', 'bitdefender', NULL, 0, 29.99, 49.99, 4.6, 180, 'https://gosoftwarebuy.com/objects/uploads/62149356-c267-4d29-ac7b-a76a838c2d27.png', ''),
('bitdefender-antivirus-for-mac-1-mac-2-years', 'Bitdefender Antivirus for Mac — 1 Mac, 2 Years', 'Mac', 'bitdefender', NULL, 0, 49.99, 79.99, 4.7, 120, 'https://gosoftwarebuy.com/objects/uploads/b970c2d1-b998-491d-b0ad-ac2cd9629b78.png', ''),
('bitdefender-antivirus-for-mac-3-mac-1-year', 'Bitdefender Antivirus for Mac — 3 Mac, 1 Year', 'Mac', 'bitdefender', NULL, 0, 49.99, 89.99, 4.7, 220, 'https://gosoftwarebuy.com/objects/uploads/554a9695-75b8-46e6-ad02-b8528ef6c09f.png', ''),
('bitdefender-antivirus-for-mac-3-mac-2-years', 'Bitdefender Antivirus for Mac — 3 Mac, 2 Years', 'Mac', 'bitdefender', NULL, 0, 79.99, 129.99, 4.8, 160, 'https://gosoftwarebuy.com/objects/uploads/1132f83d-9c7e-4c3a-afd5-54696dad0848.png', ''),
('bitdefender-small-office-security-5-devices-1-year', 'Bitdefender Small Office Security — 5 Devices, 1 Year', 'Windows', 'bitdefender', NULL, 0, 89.99, 149.99, 4.8, 95, 'https://gosoftwarebuy.com/objects/uploads/450065f8-cd6e-47ce-8fb0-a55b506fb444.png', ''),
('mcafee-premium-individual-1-year-unlimited-devices-usa', 'McAfee+ Premium Individual - 1-Year / Unlimited Devices - USA', 'Windows', 'mcafee', 'Hot Pick', 0, 39.99, 119.99, 4.6, 540, 'https://gosoftwarebuy.com/objects/uploads/0a2d57cd-8d60-4eb9-8484-81e0c5f682eb.png', '');

-- Categories
INSERT INTO categories (slug, name) VALUES
('office-2024-pc', 'Office 2024 for PC'),
('office-2021-pc', 'Office 2021 for PC'),
('office-2019-pc', 'Office 2019 for PC'),
('office-2024-mac', 'Office 2024 for Mac'),
('office-2021-mac', 'Office 2021 for Mac'),
('office-2019-mac', 'Office 2019 for Mac'),
('windows-11', 'Windows 11'),
('windows-10', 'Windows 10'),
('microsoft-project', 'Microsoft Project'),
('microsoft-visio', 'Microsoft Visio'),
('bitdefender', 'Bitdefender'),
('mcafee', 'McAfee'),
('office-pc', 'Office for PC'),
('office-mac', 'Office for Mac'),
('office', 'Microsoft Office'),
('windows', 'Windows OS'),
('apps', 'Microsoft Apps'),
('antivirus', 'Antivirus');

-- Legal pages
INSERT INTO pages (slug, title, updated, content) VALUES ('privacy-policy', 'Privacy Policy', 'January 1, 2026', '<h2 class="h5 fw-bold mt-4">Introduction</h2><p>UCODE SOFTTECH LLC ("we," "us," or "our") operates ucodesofttechus.com. This Privacy Policy explains how we collect, use, disclose, and protect your personal information when you visit our website or make a purchase.</p><p>By using our website, you consent to the collection and use of information in accordance with this policy.</p>
<h2 class="h5 fw-bold mt-4">Information We Collect</h2><p>We may collect the following types of personal information:</p><ul><li>Contact Information: Name, email address, phone number, and billing address.</li><li>Payment Information: Credit/debit card details (processed securely by our payment processor; we do not store full card numbers).</li><li>Order Information: Products purchased, order history, and transaction details.</li><li>Technical Data: IP address, browser type, device type, pages visited, and referring URLs.</li><li>Communications: Any messages you send us via email, chat, or contact forms.</li></ul>
<h2 class="h5 fw-bold mt-4">How We Use Your Information</h2><p>We use the information we collect to:</p><ul><li>Process and fulfill your orders and deliver license keys via email.</li><li>Send order confirmations, receipts, and support communications.</li><li>Respond to customer service requests and inquiries.</li><li>Send promotional emails and offers (you may opt out at any time).</li><li>Improve our website, products, and services.</li><li>Comply with legal obligations and prevent fraud.</li></ul>
<h2 class="h5 fw-bold mt-4">Cookies and Tracking</h2><p>We use cookies and similar tracking technologies to enhance your browsing experience, analyze website traffic, and understand where our visitors are coming from. You can control cookie settings through your browser. See our Cookie Policy for details.</p>
<h2 class="h5 fw-bold mt-4">Sharing Your Information</h2><p>We do not sell, trade, or rent your personal information to third parties. We may share your data with:</p><ul><li>Payment Processors: To complete transactions securely (e.g., Stripe, PayPal).</li><li>Email Service Providers: To send transactional and marketing emails.</li><li>Analytics Providers: To understand website usage (e.g., Google Analytics).</li><li>Legal Authorities: When required by law or to protect our rights.</li></ul>
<h2 class="h5 fw-bold mt-4">Data Retention</h2><p>We retain your personal information for as long as necessary to fulfill the purposes outlined in this policy, provide customer support, comply with legal obligations, resolve disputes, and enforce our agreements. Order records are retained for a minimum of 7 years for tax and accounting purposes.</p>
<h2 class="h5 fw-bold mt-4">Your Rights</h2><p>Depending on your location, you may have the right to:</p><ul><li>Access the personal information we hold about you.</li><li>Request correction of inaccurate information.</li><li>Request deletion of your personal information.</li><li>Opt out of marketing communications.</li><li>Lodge a complaint with your local data protection authority.</li></ul><p>To exercise any of these rights, contact us at Reachout@ucodesofttechus.com.</p>
<h2 class="h5 fw-bold mt-4">Security</h2><p>We implement industry-standard security measures including SSL encryption, secure payment processing, and access controls to protect your personal information. However, no method of transmission over the internet is 100% secure, and we cannot guarantee absolute security.</p>
<h2 class="h5 fw-bold mt-4">Children''s Privacy</h2><p>Our website is not directed to children under the age of 13. We do not knowingly collect personal information from children. If you believe a child has provided us with personal information, please contact us immediately.</p>
<h2 class="h5 fw-bold mt-4">Changes to This Policy</h2><p>We may update this Privacy Policy from time to time. We will notify you of significant changes by posting the new policy on this page with an updated revision date. Your continued use of our website after changes constitutes acceptance of the updated policy.</p>
<h2 class="h5 fw-bold mt-4">Contact Us</h2><p>If you have questions about this Privacy Policy, please contact us at Reachout@ucodesofttechus.com or call 1-888-632-9902.</p>');
INSERT INTO pages (slug, title, updated, content) VALUES ('terms-of-service', 'Terms of Service', 'January 1, 2026', '<h2 class="h5 fw-bold mt-4">Agreement to Terms</h2><p>By accessing or using ucodesofttechus.com, you agree to be bound by these Terms of Service and all applicable laws and regulations. If you do not agree with any of these terms, you are prohibited from using or accessing this site.</p>
<h2 class="h5 fw-bold mt-4">Products and Licensing</h2><p>We sell genuine Microsoft software license keys for personal and commercial use. All products sold on this website are legitimate license keys that activate Microsoft software. Each license key is for the number of devices specified in the product listing.</p><ul><li>License keys are for the specific version and edition listed.</li><li>Keys are non-transferable unless otherwise stated.</li><li>Redistribution or resale of purchased keys is strictly prohibited.</li><li>One license key per customer per product unless a multi-device license is purchased.</li></ul>
<h2 class="h5 fw-bold mt-4">Orders and Payment</h2><p>By placing an order, you represent that you are at least 18 years of age and have the legal capacity to enter into a binding contract. We reserve the right to refuse or cancel any order at our discretion.</p><p>All prices are in USD. We accept Visa, Mastercard, American Express, and PayPal. Payment is processed securely at checkout. Your order is confirmed once payment is successfully authorized.</p>
<h2 class="h5 fw-bold mt-4">Delivery</h2><p>All products are delivered digitally via email to the address provided at checkout, typically within minutes of confirmed payment. We are not responsible for delivery failures caused by incorrect email addresses or spam filters. Please check your spam/junk folder before contacting support.</p>
<h2 class="h5 fw-bold mt-4">Prohibited Uses</h2><p>You agree not to use this website to:</p><ul><li>Violate any applicable local, national, or international law or regulation.</li><li>Transmit unsolicited or unauthorized advertising or promotional material.</li><li>Impersonate any person or entity or misrepresent your affiliation.</li><li>Attempt to gain unauthorized access to any part of the website or its systems.</li><li>Engage in any fraudulent activity or purchase using stolen payment credentials.</li></ul>
<h2 class="h5 fw-bold mt-4">Intellectual Property</h2><p>The content on this website — including text, graphics, logos, images, and software — is the property of UCODE SOFTTECH LLC or its content suppliers and is protected by applicable intellectual property laws. You may not reproduce, distribute, or create derivative works without our express written permission.</p>
<h2 class="h5 fw-bold mt-4">Disclaimer of Warranties</h2><p>This website and its content are provided "as is" without warranty of any kind. We do not warrant that the website will be error-free, uninterrupted, or free of viruses or other harmful components. We make no warranties regarding the accuracy, completeness, or suitability of the information.</p>
<h2 class="h5 fw-bold mt-4">Limitation of Liability</h2><p>To the maximum extent permitted by law, UCODE SOFTTECH LLC shall not be liable for any indirect, incidental, special, or consequential damages arising out of your use of this website or products purchased through it, even if we have been advised of the possibility of such damages. Our total liability shall not exceed the amount paid by you for the specific product giving rise to the claim.</p>
<h2 class="h5 fw-bold mt-4">Governing Law</h2><p>These Terms of Service are governed by the laws of the State of Delaware, United States, without regard to its conflict of law provisions. Any disputes arising under these terms shall be subject to the exclusive jurisdiction of the courts located in Delaware.</p>
<h2 class="h5 fw-bold mt-4">Changes to Terms</h2><p>We reserve the right to modify these Terms of Service at any time. Changes are effective immediately upon posting. Your continued use of the website following any changes constitutes your acceptance of the new terms.</p>
<h2 class="h5 fw-bold mt-4">Contact</h2><p>Questions about these Terms should be directed to Reachout@ucodesofttechus.com.</p>');
INSERT INTO pages (slug, title, updated, content) VALUES ('refund-policy', 'Refund Policy', 'January 1, 2026', '<h2 class="h5 fw-bold mt-4">30-Day Money Back Guarantee</h2><p>We stand behind every product we sell. If you are not completely satisfied with your purchase, you may request a full refund within 30 days of the purchase date — no questions asked.</p>
<h2 class="h5 fw-bold mt-4">Eligibility for Refunds</h2><p>You are eligible for a refund if:</p><ul><li>The product key does not work or is invalid.</li><li>The key was already in use when you received it.</li><li>You purchased the wrong product by mistake and have not yet activated the key.</li><li>The product does not match the description listed on our website.</li><li>You did not receive your key within the stated delivery timeframe and our support team was unable to resolve the issue.</li></ul>
<h2 class="h5 fw-bold mt-4">Non-Refundable Situations</h2><p>Refunds will not be issued in the following circumstances:</p><ul><li>The product key has been successfully activated on a device.</li><li>More than 30 days have passed since the purchase date.</li><li>You changed your mind after activating the software.</li><li>The issue is related to hardware incompatibility (please check system requirements before purchasing).</li><li>The refund request does not include the original order number.</li></ul>
<h2 class="h5 fw-bold mt-4">How to Request a Refund</h2><p>To request a refund, please contact our support team with:</p><ul><li>Your full name and email address used at checkout.</li><li>Your order number.</li><li>A brief description of the issue.</li><li>Any relevant screenshots or error messages (if applicable).</li></ul><p>Contact us at Reachout@ucodesofttechus.com or call 1-888-632-9902.</p>
<h2 class="h5 fw-bold mt-4">Refund Processing Time</h2><p>Once your refund request is approved, the refund will be issued to your original payment method within 3–7 business days. Processing times may vary depending on your bank or payment provider.</p>
<h2 class="h5 fw-bold mt-4">Exchanges</h2><p>If you purchased the wrong edition or version, we may offer an exchange for the correct product instead of a refund, provided the key has not been activated. Contact our support team to arrange an exchange.</p>');
INSERT INTO pages (slug, title, updated, content) VALUES ('shipping-delivery', 'Shipping & Delivery', 'January 1, 2026', '<h2 class="h5 fw-bold mt-4">Digital Delivery Only</h2><p>All products sold on ucodesofttechus.com are digital software license keys. We do not ship physical products. There are no shipping fees, no packaging, and no waiting for a physical item to arrive.</p>
<h2 class="h5 fw-bold mt-4">How Delivery Works</h2><p>After your payment is successfully processed:</p><ul><li>Your license key and installation instructions are sent to the email address provided at checkout.</li><li>Delivery is instant in most cases — typically within 1–5 minutes of order confirmation.</li><li>During peak times or for manual verification orders, delivery may take up to 1–2 hours.</li><li>You will also receive a copy of your license key in your order confirmation email.</li></ul>
<h2 class="h5 fw-bold mt-4">Check Your Spam Folder</h2><p>If you do not receive your key within 15 minutes, please check your spam or junk email folder. Automated emails from us can sometimes be filtered by email providers. Add Reachout@ucodesofttechus.com to your safe senders list to avoid this in the future.</p>
<h2 class="h5 fw-bold mt-4">Delivery Failures</h2><p>If you have not received your key within 2 hours and it is not in your spam folder, please contact our support team immediately. Common causes of delivery failure include:</p><ul><li>Incorrect email address entered at checkout.</li><li>Email blocked by corporate or institutional email filters.</li><li>Payment authorization delay causing an order processing hold.</li></ul><p>Contact us at Reachout@ucodesofttechus.com or call 1-888-632-9902. Our team is available Monday through Saturday, 9 AM – 6 PM EST.</p>
<h2 class="h5 fw-bold mt-4">International Orders</h2><p>Because all our products are delivered digitally, we serve customers worldwide. There are no import duties, customs fees, or regional delivery restrictions. License keys are delivered to any valid email address regardless of your country.</p>
<h2 class="h5 fw-bold mt-4">Re-Delivery</h2><p>If you need your key resent (for example, you changed email providers or accidentally deleted the email), contact our support team with your order number. We will re-deliver your key free of charge, subject to verification of your original order.</p>');
INSERT INTO pages (slug, title, updated, content) VALUES ('payment-policy', 'Payment Policy', 'January 1, 2026', '<h2 class="h5 fw-bold mt-4">Accepted Payment Methods</h2><p>We accept the following payment methods:</p><ul><li>Credit/Debit Cards: Visa, Mastercard, American Express, Discover</li><li>PayPal: Pay using your PayPal balance, linked bank account, or PayPal Credit</li><li>Debit Cards: All major debit cards with Visa or Mastercard logos</li></ul><p>All payments are processed in US Dollars (USD). If you are purchasing from outside the US, your bank or card provider will apply the current exchange rate.</p>
<h2 class="h5 fw-bold mt-4">Secure Checkout</h2><p>All transactions on ucodesofttechus.com are protected by SSL (Secure Socket Layer) encryption. Your payment information is transmitted securely and is never stored on our servers. Payment processing is handled by PCI-DSS compliant payment providers.</p><p>We do not store full credit card numbers. Once your transaction is complete, only a masked version of your card is retained for reference purposes.</p>
<h2 class="h5 fw-bold mt-4">Order Authorization</h2><p>When you place an order, your payment is authorized in real time. If authorization fails, your order will not be processed and you will not be charged. Common reasons for authorization failure:</p><ul><li>Incorrect card number, expiry date, or CVV.</li><li>Insufficient funds or credit limit reached.</li><li>Card blocked for international or online transactions by your bank.</li><li>Billing address mismatch (AVS check failure).</li></ul><p>If your payment fails, please contact your bank or try a different payment method.</p>
<h2 class="h5 fw-bold mt-4">Fraud Prevention</h2><p>To protect our customers and our business, we use fraud detection tools on all transactions. Orders that trigger fraud alerts may be placed on hold for manual review. If your order is held, our team will contact you within 1 business day to verify your identity before releasing the order.</p><p>We reserve the right to cancel any order that we reasonably believe to be fraudulent. If your account or payment method has been used fraudulently, please contact us immediately.</p>
<h2 class="h5 fw-bold mt-4">Taxes</h2><p>Applicable sales tax may be charged based on your location and the type of product purchased, in accordance with local tax laws. The tax amount, if any, will be clearly displayed during checkout before you complete your purchase.</p>
<h2 class="h5 fw-bold mt-4">Chargebacks</h2><p>If you have an issue with a charge, please contact our support team before initiating a chargeback with your bank. We will work quickly to resolve any legitimate issue. Unauthorized chargebacks for products that were successfully delivered and activated may result in account suspension and referral to collections.</p>
<h2 class="h5 fw-bold mt-4">Contact</h2><p>For payment-related questions, contact us at Reachout@ucodesofttechus.com or call 1-888-632-9902.</p>');
INSERT INTO pages (slug, title, updated, content) VALUES ('cookie-policy', 'Cookie Policy', 'January 1, 2026', '<h2 class="h5 fw-bold mt-4">What Are Cookies?</h2><p>Cookies are small text files placed on your device when you visit a website. They are widely used to make websites work efficiently, improve user experience, and provide information to website owners.</p>
<h2 class="h5 fw-bold mt-4">How We Use Cookies</h2><p>ucodesofttechus.com uses cookies for the following purposes:</p><ul><li>Essential Cookies: Required for the website to function properly, including maintaining your shopping cart, processing payments, and keeping you logged in.</li><li>Analytics Cookies: Help us understand how visitors interact with our website (pages visited, time spent, traffic sources) so we can improve our content and services.</li><li>Functional Cookies: Remember your preferences such as currency selection and dismissed banners to provide a more personalized experience.</li><li>Marketing Cookies: Used to deliver relevant advertisements and track the effectiveness of our marketing campaigns.</li></ul>
<h2 class="h5 fw-bold mt-4">Third-Party Cookies</h2><p>We may use cookies set by third-party services, including:</p><ul><li>Google Analytics: Website traffic analysis.</li><li>Google Ads / Meta Pixel: Advertising and remarketing.</li><li>PayPal / Stripe: Payment processing.</li><li>Shopper Approved: Customer review collection.</li></ul><p>These third parties have their own privacy policies governing how they use such information. We recommend reviewing their policies on their respective websites.</p>
<h2 class="h5 fw-bold mt-4">Managing Cookies</h2><p>You can control and manage cookies through your browser settings. Most browsers allow you to:</p><ul><li>View and delete existing cookies.</li><li>Block cookies from specific websites.</li><li>Block all third-party cookies.</li><li>Block all cookies (note: this may affect website functionality).</li></ul><p>For detailed instructions, visit your browser''s help section or go to www.aboutcookies.org.</p>
<h2 class="h5 fw-bold mt-4">Cookie Consent</h2><p>By continuing to use our website, you consent to our use of cookies as described in this policy. You may withdraw consent at any time by deleting cookies from your browser or adjusting your browser settings to block cookies.</p>
<h2 class="h5 fw-bold mt-4">Changes to This Policy</h2><p>We may update this Cookie Policy from time to time. Please check this page periodically for any changes. Your continued use of our website following the posting of changes constitutes your acceptance of those changes.</p>
<h2 class="h5 fw-bold mt-4">Contact</h2><p>If you have questions about our use of cookies, please contact us at Reachout@ucodesofttechus.com.</p>');
INSERT INTO pages (slug, title, updated, content) VALUES ('do-not-sell', 'Do Not Sell My Personal Information', 'January 1, 2026', '<h2 class="h5 fw-bold mt-4">Your California Privacy Rights (CCPA)</h2><p>Under the California Consumer Privacy Act (CCPA) and California Privacy Rights Act (CPRA), California residents have the right to opt out of the sale or sharing of their personal information with third parties.</p><p>Although UCODE SOFTTECH LLC does not sell your personal information in the traditional sense, certain sharing of data with advertising and analytics partners may qualify as a "sale" or "sharing" under California law. We respect your right to opt out of this activity.</p>
<h2 class="h5 fw-bold mt-4">What Information May Be Shared</h2><p>The types of personal information that may be shared with third-party partners include:</p><ul><li>Identifiers (e.g., IP address, cookie IDs, email address)</li><li>Internet activity (e.g., browsing history on our website)</li><li>Commercial information (e.g., products viewed or purchased)</li><li>Geolocation data (approximate location based on IP)</li></ul>
<h2 class="h5 fw-bold mt-4">Submit Your Opt-Out Request</h2><p>To opt out of the sale or sharing of your personal information, please complete the form below. We will process your request within 15 business days and confirm via email once your request has been fulfilled.</p>
<h2 class="h5 fw-bold mt-4">Other Privacy Rights</h2><p>As a California resident, you also have the right to:</p><ul><li>Know what personal information we collect and how it is used.</li><li>Delete personal information we have collected about you.</li><li>Correct inaccurate personal information.</li><li>Non-discrimination — we will not discriminate against you for exercising your rights.</li></ul><p>To exercise any of these rights, contact us at Reachout@ucodesofttechus.com.</p>
<h2 class="h5 fw-bold mt-4">Authorized Agent</h2><p>You may designate an authorized agent to submit a request on your behalf. To do so, provide written authorization signed by you, along with the agent''s contact details when submitting the request. We may require verification of your identity before processing the request.</p>');

-- Support pages
INSERT INTO pages (slug, title, updated, content) VALUES ('my-account', 'My Account', NULL, '<p class="lead">Manage your orders, view your license keys, update billing details, and access support tickets. Sign in to your UCODE SOFTTECH account for instant access to your purchase history and downloadable software.</p>');
INSERT INTO pages (slug, title, updated, content) VALUES ('help-center', 'Help Center', NULL, '<p class="lead">Browse our comprehensive knowledge base covering installation, activation, troubleshooting, and licensing. Find quick answers to common Microsoft Office, Windows and Antivirus questions, or contact our team Mon-Sat 9-6 EST.</p>');
INSERT INTO pages (slug, title, updated, content) VALUES ('installation-guide', 'Installation Guide', NULL, '<p class="lead">Step-by-step installation tutorials for Office 2024/2021/2019, Windows 10/11, Microsoft Project & Visio. Download links and activation key entry instructions for both PC and Mac.</p>');
INSERT INTO pages (slug, title, updated, content) VALUES ('activation-help', 'Activation Help', NULL, '<p class="lead">Having trouble activating your product? We provide free, hands-on activation assistance. Our specialists can guide you through Microsoft account redemption or remote-install your software via ProAssist.</p>');
INSERT INTO pages (slug, title, updated, content) VALUES ('faqs', 'FAQs', NULL, '<p class="lead">Frequently asked questions about our licenses, delivery times, refund policies and supported devices. All keys are 100% genuine and Microsoft-verified.</p>');
INSERT INTO pages (slug, title, updated, content) VALUES ('contact-us', 'Contact Us', NULL, '<p class="lead">Reach our team anytime via phone, email or live chat. Phone: 1-888-632-9902 • Email: Reachout@ucodesofttechus.com • Hours: Monday-Saturday, 9 AM-6 PM EST.</p>');
INSERT INTO pages (slug, title, updated, content) VALUES ('returns-refunds', 'Returns & Refunds', NULL, '<p class="lead">180-day money-back guarantee on all unactivated licenses. If you experience issues we cannot resolve, we''ll issue a full refund — no questions asked. Submit a refund request from your account.</p>');
INSERT INTO pages (slug, title, updated, content) VALUES ('why-choose-us', 'Why Choose Us', NULL, '<p class="lead">5+ years serving 50,000+ customers worldwide with genuine Microsoft licenses, instant digital delivery, expert support and a 180-day guarantee. Authorized reseller — every key verified.</p>');
INSERT INTO pages (slug, title, updated, content) VALUES ('customer-reviews', 'Customer Reviews', NULL, '<p class="lead">4.6/5 from 5,519+ verified Shopper Approved reviews. Read what our customers say about authenticity, delivery speed, and support quality.</p>');
INSERT INTO pages (slug, title, updated, content) VALUES ('affiliate-program', 'Affiliate Program', NULL, '<p class="lead">Earn competitive commissions promoting genuine Microsoft software. Industry-leading payouts, real-time tracking, marketing assets and dedicated affiliate managers. Apply today.</p>');

-- Blog posts
INSERT INTO blog_posts (id, title, date, read_time, image, content) VALUES ('why-upgrade-office-2024', 'Why You Should Upgrade to Microsoft Office 2024 Today', 'Mar 18, 2026', '5 min read', 'https://images.pexels.com/photos/2102416/pexels-photo-2102416.jpeg', '<p>Microsoft Office 2024 is the newest perpetual-license release, and it brings meaningful upgrades for anyone still on Office 2019 or 2016.</p><h2 class="h5 fw-bold mt-4">A one-time purchase, no subscription</h2><p>Unlike Microsoft 365, Office 2024 is yours forever with a single payment. For home users and businesses that do not need cloud-first features, this remains the most economical option over a 3-5 year horizon.</p><h2 class="h5 fw-bold mt-4">Performance and new features</h2><p>Office 2024 includes faster startup times, improved Excel dynamic arrays and new functions, refreshed visuals across Word and PowerPoint, and better accessibility tooling. It is fully optimized for Windows 11 and the newest macOS releases.</p><h2 class="h5 fw-bold mt-4">Security support window</h2><p>Buying the newest perpetual release maximizes your support window for security updates, keeping your installation protected for years to come.</p><p>Ready to upgrade? Browse our genuine Office 2024 licenses with instant digital delivery.</p>');
INSERT INTO blog_posts (id, title, date, read_time, image, content) VALUES ('office-2019-vs-2021-mac', 'Microsoft Office 2019 vs. 2021 for Mac: Which Version Should You Choose?', 'Jan 30, 2026', '5 min read', 'https://images.unsplash.com/photo-1649433391420-542fcd3835ea?q=80&w=870&auto=format&fit=crop', '<p>Choosing between Office 2019 and Office 2021 for Mac comes down to budget, macOS compatibility and feature needs.</p><h2 class="h5 fw-bold mt-4">Compatibility</h2><p>Office 2021 supports the latest macOS versions and Apple Silicon natively, while Office 2019 runs best on older macOS releases. If you own an M1/M2/M3 Mac, Office 2021 is the safer long-term choice.</p><h2 class="h5 fw-bold mt-4">Features</h2><p>Office 2021 adds Excel features like XLOOKUP and LET, refreshed dark mode support, and Line Focus in Word. Office 2019 still covers all core needs for documents, spreadsheets and email.</p><h2 class="h5 fw-bold mt-4">Price</h2><p>Office 2019 for Mac is the budget pick, often 20-30% cheaper. If your Mac is older and your needs are basic, it remains excellent value.</p><p>Both are available as genuine lifetime licenses in our store with instant delivery.</p>');
INSERT INTO blog_posts (id, title, date, read_time, image, content) VALUES ('home-business-2024-features', 'MS Office Home and Business 2024: Features for Modern Businesses', 'Jan 21, 2026', '11 min read', 'https://images.unsplash.com/photo-1632239776255-0a7f24814df2?q=80&w=871&auto=format&fit=crop', '<p>Microsoft Office Home & Business 2024 is built for small businesses and professionals who need Outlook alongside the core Office apps.</p><h2 class="h5 fw-bold mt-4">What is included</h2><p>Word, Excel, PowerPoint, OneNote and Outlook - licensed for commercial use on one PC or Mac. The Home edition omits Outlook and commercial-use rights, which is why Home & Business is the standard pick for businesses.</p><h2 class="h5 fw-bold mt-4">Why businesses choose it</h2><ul><li>One-time cost that is easy to budget per workstation</li><li>Commercial use rights included</li><li>Outlook for professional email, calendars and contacts</li><li>No forced cloud dependency - files stay local if you prefer</li></ul><h2 class="h5 fw-bold mt-4">Volume licensing</h2><p>Need 5+ seats? Contact our team for volume pricing and consolidated invoicing.</p>');

-- Testimonials
INSERT INTO testimonials (name, initials, location, product, text, rating) VALUES
('Brandon Koch', 'BK', 'Mn, USA', 'Microsoft Office', 'I ordered software from them and when it didn''t work I called the customer service and I could not understand the guy, he spoke very poor English and I couldn''t even understand what he said. So I just canceled it and then he didn''t want to refund me. I would not deal with them again.', 3),
('Alyssa Dickens', 'AD', 'USA', 'Microsoft Office', 'Overall the site was easy to use and had clear step-by-step instructions.', 5),
('ALBERT CHAPMAN', 'AC', 'New York, USA', 'Microsoft Office', 'I like the price. The only problem was that Microsoft stopped it from working and I had to get the company to fix the problem which they did in a timely manner.', 4),
('Mike H', 'MH', 'NH, USA', 'Microsoft Office', 'Easy to find the software I needed: Office & VISIO. The staff were amazing after I had some initial machine compatibility issues. They resolved everything so quickly. I''ve got a full set of current software. Mike', 5),
('bill delp', 'BD', 'USA', 'Microsoft Office', 'The software works. Had to load a new laptop.', 5),
('Dana', 'D', 'Nebraska, USA', 'Microsoft Office', 'I never got help and never got my software installed.', 2);

-- FAQs
INSERT INTO faqs (question, answer) VALUES
('Are these genuine Microsoft Office licenses?', 'Yes, all our licenses are 100% genuine and sourced directly from authorized Microsoft distributors. Every license key is verified for authenticity before delivery.'),
('What is a perpetual license?', 'A perpetual license means you own the software forever with a one-time purchase. There are no recurring subscription fees, and you can use the software for as long as you want.'),
('How quickly will I receive my license key?', 'License keys are delivered via email within 15-30 minutes of successful payment confirmation. You will receive download instructions along with your activation key.'),
('Can I install this on multiple computers?', 'Each license is valid for one device. If you need licenses for multiple computers, please contact our sales team for volume discounts.'),
('What if I need technical support?', 'Our expert support team is available Monday through Saturday, 9 AM to 6 PM EST. We provide free professional support for installation, activation, and any issues you may encounter.'),
('Is my payment information secure?', 'Absolutely. Our checkout is SSL-encrypted and PCI-compliant. We never store your payment details on our servers and use trusted payment processors for all transactions.');

INSERT INTO pages (slug, title, updated, content) VALUES ('disclaimer', 'Disclaimer', 'January 1, 2026', '<h2 class="h5 fw-bold mt-4">Trademark Notice</h2><p>Microsoft&reg;, Windows&reg;, Office&reg;, Outlook&reg;, Xbox&reg;, and other Microsoft product names are trademarks or registered trademarks of Microsoft Corporation in the United States and/or other countries.</p><p>Trademarks, logos, brand names, product names, and company names mentioned on this website are the property of their respective owners and are used solely for identification and informational purposes. Use of these names, trademarks, and brands does not imply endorsement or affiliation.</p><h2 class="h5 fw-bold mt-4">Independent Service Provider</h2><p>The information, support, and services provided on this website are offered independently by UCODE SOFTTECH LLC. Any references to Microsoft products or services are made solely to describe compatibility, support, troubleshooting, or informational content.</p><p>By using this website, you acknowledge and agree that UCODE SOFTTECH LLC operates as an independent entity and does not represent Microsoft Corporation or any of its subsidiaries, affiliates, or partners.</p><p>UCODE SOFTTECH LLC is an independent service provider and is not affiliated with, endorsed by, sponsored by, authorized by, or associated with Microsoft Corporation in any way.</p><h2 class="h5 fw-bold mt-4">Advertising &amp; Google Ads Policy Compliance</h2><p>Any paid advertisements (including Google Ads / PPC campaigns) operated by or on behalf of this website clearly identify us as an independent reseller and service provider. We do not claim to be Microsoft Corporation, an official Microsoft sales channel, or Microsoft-operated support in any advertising material.</p><p>In accordance with Google Ads policies on misrepresentation and third-party consumer technical support, we disclose that all software licenses sold and all support services offered on this website are provided independently. Customers may also obtain support directly from the original software manufacturer.</p><h2 class="h5 fw-bold mt-4">Accuracy of Information</h2><p>We strive to ensure all product descriptions, pricing, and availability information on this website are accurate. However, we reserve the right to correct any errors or inaccuracies and to update information at any time without prior notice. Prices and availability are subject to change without notice.</p><h2 class="h5 fw-bold mt-4">No Warranty</h2><p>The content on this website is provided &quot;as is&quot; without any warranties of any kind, either express or implied, including but not limited to implied warranties of merchantability, fitness for a particular purpose, or non-infringement. UCODE SOFTTECH LLC does not warrant that this website will be uninterrupted or error-free.</p><h2 class="h5 fw-bold mt-4">Limitation of Liability</h2><p>To the fullest extent permitted by applicable law, UCODE SOFTTECH LLC shall not be liable for any indirect, incidental, special, consequential, or punitive damages arising out of your access to or use of this website or any products or services purchased through it.</p><p>Some states within the United States do not allow the exclusion or limitation of certain damages; in such jurisdictions, our liability is limited to the maximum extent permitted by law.</p><h2 class="h5 fw-bold mt-4">Third-Party Links</h2><p>This website may contain links to third-party websites. These links are provided solely for your convenience. We have no control over the content of those sites and accept no responsibility for them or for any loss or damage that may arise from your use of them.</p><h2 class="h5 fw-bold mt-4">Contact</h2><p>If you have any questions about this Disclaimer, please contact us at <a href="mailto:support@ucodesofttechus.com">support@ucodesofttechus.com</a> or call <a href="tel:1-888-660-3568">1-888-660-3568</a>.</p>');
