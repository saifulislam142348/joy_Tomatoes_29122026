# JOY Food & Beverage — B2C & B2B E-Commerce Platform

A full-stack FMCG brand storefront and wholesale e-commerce platform built in a single repository with **PHP 8.4.0+** (`config.platform.php: 8.4.0`), **Laravel 13.50**, **Vue 3 + Vue Router 4**, **Laravel Sanctum**, and **MySQL 8**.

- **Brand**: JOY Food & Beverage (`সস এর Boss` · `Fun. Tasty. Joyful!`)
- **Manufacturer**: লাবনী ফুড এন্ড কনজুমার প্রোডাক্টস (BSTI `BDS: 512`)
- **Address**: চিতাশাল, পাগলা, ফতুল্লা, নারায়ণগঞ্জ
- **Facebook**: https://www.facebook.com/profile.php?id=61587822448111&mibextid=ZbWKwLm

## Key Features

- **3 Animated Hero Banners** (Ken Burns zoom + smooth slide transitions, editable from Admin)
- **Dynamic Weight Variants & Dual B2C / B2B Pricing**: Every product supports multiple dynamic pack sizes (`500g Bottle`, `1 kg Pack`, `4.5 kg Jar`, `Carton`, `30g × 50 pcs`, etc.) with independent Retail, Sale, Wholesale (B2B) prices, and MOQ.
- **YouTuber / YouTube Video Modal Lightbox**: Paste any YouTube link (watch, youtu.be, shorts) in Admin to auto-parse the video ID and open it in an in-site modal player.
- **Offers & Coupons Modal**: All active B2C/B2B coupons (`JOY10`, `SAUCE50`, `BOSSB2B`) display in a copyable modal popup and validate live during checkout.
- **Dual Payment System**:
  - **Personal MFS Mode**: Dynamically add/edit/toggle **bKash**, **Nagad**, **Rocket**, Upay, etc. with copyable account numbers, instructions, and Sender Number + TrxID verification.
  - **API Gateway Mode**: Sandbox/Live gateway configuration (`SSLCommerz`, `bKash Merchant API`, etc.) — `api_config` secrets are hidden from public endpoints.
  - **Cash on Delivery (COD)**
- **B2B Wholesale Portal (`/wholesale`)**: Dedicated wholesale catalog and dealer/restaurant inquiry form.
- **Recipe & Blog (`/blog`)**, **About Us (`/about`)**, **Contact (`/contact`)**

## Admin Panel (`/admin`)

- **Email**: `labonifood2014@gmail.com`
- **Password**: `password123`
- Modules: Overview Dashboard, Orders & TrxID Verification, Products & Dynamic Weights, Animated Banners, YouTube Videos, Offers & Coupons, Dual Payment Methods, Blog & Recipes, B2B Dealer Inquiries, Messages Inbox, Site Settings.

## Commands

```bash
composer install
php artisan migrate --seed
npm run build
php artisan test
php artisan serve --port=8000
```

> If you see `Your Composer dependencies require a PHP version ">= 8.4.1"`, your local `vendor/` folder is stale from an earlier commit. Run `composer install` (or delete `vendor/` and run `composer install`) to regenerate `vendor/composer/platform_check.php` for PHP `>= 8.4.0`.
