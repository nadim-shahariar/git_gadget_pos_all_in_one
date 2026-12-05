# Deploying to cPanel

This app is a standard Laravel 9 application: the web root must be the `public/` directory, and
everything else (`app/`, `config/`, `vendor/`, `storage/`) must live one level above it.

## Which URL will it have?

| Layout | Final URL | Where files go |
| --- | --- | --- |
| Domain root | `https://yourdomain.com` | whole project in `public_html`, keep the bundled root `.htaccess` |
| Subdomain | `https://pos.yourdomain.com` | whole project in the subdomain folder, docroot set to `public/` |
| Subfolder | `https://yourdomain.com/pos` | whole project in `public_html/pos` |

The repository ships a root `.htaccess` that rewrites every request into `public/`, which is what
makes the first and third layouts work without touching the document root.

## 1. Server requirements

- **PHP 8.2** (MultiPHP Manager → select 8.2 for the domain). Do **not** use 8.4 — Laravel 9 /
  Carbon 2 print deprecation notices into the page on 8.4.
- Extensions: `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo_mysql`,
  `tokenizer`, `xml`
- MySQL 5.7+ / MariaDB 10.3+
- Apache with `mod_rewrite` (default on cPanel)

## 2. Create the database

cPanel → **MySQL Databases**:

1. Create a database, e.g. `youracc_pos` (cPanel prefixes it, so the real name becomes
   `youracc_git_gadget_pos`).
2. Create a user with a strong password.
3. Add the user to the database with **ALL PRIVILEGES**.
4. Note the full database name, user name and password — they go into `.env`.

## 3. Upload the files

Two archives are prepared in `storage/app/deploy/`:

- `git_gadget_pos_all_in_one-no-vendor.zip` — source only. Use this if the host has SSH and
  Composer (`composer install --no-dev` on the server). Smallest upload.
- `git_gadget_pos_all_in_one-full.zip` — includes `vendor/`. Use this on hosts without SSH.

Upload over FTP/SFTP (File Manager usually chokes on hundreds of MB) and extract into the target
folder from the layout table above.

## 4. Configure `.env`

Copy `.env.example` to `.env` and set at least:

```dotenv
APP_NAME="git_gadget Pos All in One"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com        # exactly the final URL, no trailing slash

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=youracc_git_gadget_pos
DB_USERNAME=youracc_posuser
DB_PASSWORD=your-strong-password
```

Then generate a fresh key (or run it on the server):

```bash
php artisan key:generate
```

Never reuse the `APP_KEY` that exists on a development machine if you plan to keep both.

## 5. Permissions

```bash
chmod -R 775 storage bootstrap/cache
```

On cPanel the owner must usually be your account user, not `nobody`. If uploads fail later, check
`storage/logs/laravel.log` first.

## 6. Install and migrate

### PHP on the command line is not the same PHP as the website

cPanel usually runs the site on the version selected in MultiPHP, while `php` in SSH is a
*different, newer* binary. Run `php -v` and compare it with the `x-powered-by` header of your site.
If the CLI is 8.4 while the site is 8.2, Composer will refuse the lock file:

```
Your lock file does not contain a compatible set of packages
```

Point the shell at the same PHP the site uses before running Composer:

```bash
ls /opt/cpanel/ea-php8*/root/usr/bin/php        # find the 8.2 binary
export PATH=/opt/cpanel/ea-php82/root/usr/bin:$PATH
hash -r
php -v                                          # must print 8.2.x
composer install --no-dev --optimize-autoloader
```

Fallback if the 8.2 binary cannot be found: `composer install --no-dev --optimize-autoloader
--ignore-platform-reqs` (the locked packages still install; the site keeps running on 8.2 anyway).

With SSH:

```bash
cd ~/public_html            # or the subdomain / subfolder directory
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan db:seed --force          # permissions, currencies, barcodes
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

> `db:seed` does **not** create demo products — `DummyBusinessSeeder` requires the Repair module
> (`business.repair_settings` column) and will fail on a base install. Create your business through
> the UI instead, see step 7.

Without SSH, use cPanel → **Terminal** if available, or **Cron Jobs** to run one command at a time
(`/usr/local/bin/php /home/USER/public_html/artisan migrate --force`), then remove the cron entry.

## 7. Create the first business + owner

Open `https://yourdomain.com/business/register` and fill in the form. This creates the business, the
owner account, the default location, permissions and invoice settings. Afterwards log in at
`/login`.

## 8. Background tasks (optional but recommended)

cPanel → **Cron Jobs**, once per minute:

```
* * * * * /usr/local/bin/php /home/USER/public_html/artisan schedule:run >> /dev/null 2>&1
```

This drives payment reminders, recurring invoices/expenses and reward-point updates.

## 9. Troubleshooting

| Symptom | Cause / fix |
| --- | --- |
| 500 on every page | Wrong PHP version, missing extension, or `storage/` not writable — read `storage/logs/laravel.log` |
| Deprecation text printed above the page | PHP 8.4 is selected; switch to 8.2 |
| `419 Page Expired` on forms | Missing `APP_KEY`, or session directory not writable |
| CSS/JS missing | `public/` was not uploaded completely, or the docroot points at the project root |
| Blank page, no error | `APP_DEBUG=false` hides the message — read the log file |
| Page renders as plain unstyled HTML | `public/css`, `public/fonts` or `public/mix-manifest.json` are missing — `git pull` brings them (they are tracked for exactly this reason) |
| Uploads fail | `storage/app/public` permissions, and `php artisan storage:link` not run |
