# Gift Haven — PHP E-Commerce Store

A complete online gift shop built with plain PHP + MySQL, featuring catalog, cart, checkout, user accounts, admin panel, and Stripe/PayPal payment integration.

## Quick Start

### 1. Prerequisites
- XAMPP (Apache + MySQL + PHP 8.0+)
- Web browser

### 2. Setup Database
1. Start Apache and MySQL from the XAMPP Control Panel.
2. Open phpMyAdmin: http://localhost/phpmyadmin
3. Click **Import** and select `C:\xampp\htdocs\giftshop\database.sql`
4. Click **Go** to create the `giftshop` database with all tables and sample products.

### 3. Create Admin Account
Open in your browser: **http://localhost/giftshop/install.php**

This creates the default admin:
- Email: `admin@giftshop.local`
- Password: `admin123`

**Then delete `install.php`** for security.

### 4. Browse the Site
- Storefront: http://localhost/giftshop
- Admin Panel: http://localhost/giftshop/admin/login.php

## Features

### Customer-facing
- Homepage with featured products, categories, and promotional banner
- Product catalog with filters (price range, occasion, gender) and sorting
- Product detail pages with sale price display, stock status, and JSON-LD SEO markup
- Search by name, description, or occasion
- Shopping cart with quantity adjustment, coupon codes, and shipping calculation
- Checkout with billing/shipping form, multiple payment methods
- User registration, login, profile management, order history
- Responsive Bootstrap 5 design

### Admin Panel
- Dashboard with sales totals, order count, low-stock alerts
- Product CRUD with image upload, featured toggle, SEO meta fields
- Order management with status updates (pending → processing → shipped → delivered)
- User management
- Category management (with parent/child hierarchy)

### Payments
- **Stripe** and **PayPal** integration points (currently simulated for safe local testing).
- To enable real payments:
  - **Stripe:** Run `composer require stripe/stripe-php`, set keys in `config/db.php`, replace the simulation in `payment-stripe.php` with `\Stripe\Checkout\Session::create([...])`.
  - **PayPal:** Get a Client ID from https://developer.paypal.com/, set `PAYPAL_CLIENT_ID` in `config/db.php`, render PayPal Buttons via JS SDK.
- Cash on Delivery works out of the box.

### Security
- PDO prepared statements (SQL injection safe)
- CSRF tokens on every form
- `password_hash()` / `password_verify()` for credentials
- Session regeneration on login
- Output escaped via `e()` helper
- `.htaccess` denies access to `config/` and `includes/`
- File upload validation (type + size)
- HTTP security headers (X-Frame-Options, X-Content-Type-Options)

### SEO
- Per-page meta titles and descriptions
- Clean URLs (optional rewrite rules in `.htaccess`)
- JSON-LD structured data on product pages
- Semantic HTML and breadcrumbs

## File Structure

```
giftshop/
├── config/db.php              # PDO connection + site config
├── includes/
│   ├── functions.php          # Helpers (csrf, escape, cart, etc.)
│   ├── header.php             # Public navbar
│   ├── footer.php             # Public footer
│   └── product-card.php       # Reusable product tile
├── admin/
│   ├── index.php              # Dashboard
│   ├── products.php           # Product list + delete
│   ├── add-product.php        # New product form
│   ├── edit-product.php       # Edit product form
│   ├── orders.php             # Order list + detail + status
│   ├── users.php              # User management
│   ├── categories.php         # Category CRUD
│   ├── login.php              # Admin login
│   ├── _header.php            # Admin layout (top)
│   └── _footer.php            # Admin layout (bottom)
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── images/
│       ├── placeholder.svg
│       └── products/          # Uploaded product images go here
├── index.php                  # Homepage
├── shop.php                   # Product catalog with filters
├── product.php                # Single product page
├── search.php                 # Search results
├── cart.php                   # Cart view + actions
├── checkout.php               # Checkout form
├── payment-stripe.php         # Stripe payment page
├── payment-paypal.php         # PayPal payment page
├── order-success.php          # Thank-you page
├── register.php               # Customer signup
├── login.php                  # Customer login
├── logout.php
├── profile.php                # Profile + order history
├── install.php                # One-time setup (delete after running)
├── database.sql               # Schema + sample data
├── .htaccess                  # Apache config + security
└── README.md
```

## Adding Product Images

1. Place image files in `assets/images/products/` (e.g., `necklace1.jpg`).
2. The seed data references filenames like `necklace1.jpg`, `ring1.jpg`, etc. — if you don't upload matching files, the SVG placeholder is shown automatically.
3. From the admin panel, you can upload images directly when adding/editing products.

## Coupon Codes (Pre-Seeded)
- `WELCOME10` — 10% off
- `LOVE20` — 20% off

## Default Currency
USD ($). Change `CURRENCY` in `config/db.php` if needed.

## Notes
- The Stripe and PayPal pages currently simulate successful payment for local testing. **Do not deploy to production without integrating real SDKs.**
- For HTTPS in production, update `SITE_URL` in `config/db.php` and configure SSL.
- The free shipping threshold is `$100`, configurable via `SHIPPING_FEE` and the check in `cart.php` / `checkout.php`.
