# git_gadget Pos All in One

A complete point-of-sale, inventory and business-management platform built on Laravel.
This is the **git_gadget** edition of the POS codebase — one application for retail shops,
restaurants, wholesalers and service businesses.

`git_gadget` · [github.com/nadim-shahariar/git_gadget_pos_all_in_one](https://github.com/nadim-shahariar/git_gadget_pos_all_in_one)

---

## What's inside

| Area | What you get |
| --- | --- |
| **POS terminal** | Touch-friendly sell screen, multiple registers, cash denominations, suspend/resume, printable and thermal receipts |
| **Catalog** | Products, variations, brands, categories, units, sub-units, tax rates, price groups, barcodes, product racks |
| **Purchases & stock** | Purchase orders with payment tracking, stock adjustments, stock transfers, opening stock, stock reports per location |
| **Contacts** | Customers and suppliers, customer groups, credit limits, dues, payment reminders |
| **Sales tools** | Invoice schemes and layouts, discounts, reward points, selling-price groups, quotations, sell returns |
| **Accounting** | Accounts, account types, account transactions, payment accounts, expense categories, recurring expenses |
| **Reporting** | Sales, purchases, profit/loss, stock, tax, expense, supplier/customer, register and trend reports |
| **Multi-tenancy** | Multiple businesses and multiple business locations under one install, per-location stock and pricing |
| **Access control** | Roles, permissions, user management, activity log, notification templates |
| **Localisation** | English and Bangla language files out of the box, configurable currency, timezone and date format |

## Requirements

- PHP **8.0+** with `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`
- Composer 2
- MySQL 5.7+ / MariaDB 10.3+ (SQLite works for a quick evaluation)
- A web server pointed at the `public/` directory (Apache, Nginx, Laravel Herd or `php artisan serve`)

> **Pin PHP to 8.2.** The Laravel 9 + Carbon 2 stack underneath is not PHP 8.4 clean — 8.4 raises
> deprecation notices in vendor code, and with `APP_DEBUG=true` those get printed at the top of every
> page. PHP 8.2 is the version this codebase is tested on.

## Installation

### Guided installer

Copy `.env.example` to `.env`, make sure the web server can write to `storage/` and `bootstrap/cache/`,
then open `/install` in the browser and follow the three steps.

### Manual install

```bash
composer install
cp .env.example .env
php artisan key:generate     # then set DB_* in .env
php artisan migrate
php artisan storage:link
php artisan serve            # or point your vhost at public/
```

Optional demo data (products, contacts, sales, purchases, settings):

```bash
php artisan db:seed
```

Demo credentials after seeding: **admin@example.com** / **123456** (also `demo-admin@example.com`).

## Directory map

```
app/                Domain models, controllers, utilities, exports, notifications
config/             Framework and application configuration (author.php holds branding)
database/           Migrations and seeders, including the optional demo business
lang/               en/ and bn/ translation files
public/             Web root, compiled assets, installer and uploads
resources/views/    Blade templates, including the POS and report screens
routes/             web.php, api.php and the installer routes
```

## Modules

`modules_statuses.json` lists the optional add-on modules the platform can host (Accounting, CRM,
Manufacturing, Repair, WooCommerce, Gym, HMS and more). The base repository ships **without** those
modules — each one is installed into `Modules/<Name>` and registered in that file.

## Demo mode

`/demo` lists every business category (78 shop types — mobile shop, barbershop, tailor, gym,
restaurant, pharmacy, …). Clicking one builds a ready shop with a starter catalogue, customers and
stock, purchases, sales and payments, then logs you in as its owner, so a prospect can click through
the whole app (POS, invoices, reports) without signing up. Shops are created once and reused.

- Categories live in `business_categories` and are seeded by `BusinessCategorySeeder`
- Starter catalogues are defined per category in `config/demo.php`
- Set `DEMO_MODE=false` in `.env` to disable the demo pages on a real installation
- Registration now requires picking a business category

## Branding

The application name is read from `APP_NAME` (see `config/app.php`), the author/vendor block lives in
`config/author.php`, and the version shown in the footer comes from `config/author.php`
(`app_version`). Change those three and the whole UI follows.

## Credits & license

See [CREDITS.md](CREDITS.md) for upstream attribution and licensing details.
