# Production Deployment Guide — JOY Food & Beverage

**Stack:** PHP `8.4.x` (compatible with **PHP 8.4.0, 8.4.1, and newer 8.4.x**) · Laravel `13.50` · Vue `3` + Vite `8` · MySQL `8`

## 1. CI/CD Pipeline Flow

```text
Local Development -> GitHub Push (master / v* tags)
  -> Automated Checks (composer validate, php -l, PHP 8.4.0/8.4.1 guard, npm run build, php artisan test)
  -> Deploy Job (SSH preferred, or SFTP / FTPS fallback)
  -> Backup -> Sync (preserves .env, uploads & DB) -> Composer --no-dev -> Safe Migrate -> Cache & Permissions
  -> Live HTTP Health Check (/ and /up)
  -> Automatic Rollback (SSH mode) if verification fails
```

- **Workflow file:** `.github/workflows/deploy.yml`
- **Triggers:** Push/merge to `master`, version tags (`v1.0.0`, `v1.0.1`, ...), and manual `workflow_dispatch`.
- **PRs:** Run tests and build only — pull requests never deploy to production.

## 2. Hosting / Document Root Configuration (cPanel & Hostinger)

- **Recommended:** Point the domain/subdomain (`wa.seradealbd.com`) document root directly to the project's **`public/`** folder.
- **Fallback (if document root cannot be changed):** The root `.htaccess` transparently routes traffic into `public/` while blocking direct HTTP access to `.env`, `.git`, `app/`, `config/`, `database/`, `resources/`, `routes/`, `storage/`, `vendor/`, `composer.*`, `artisan`, and backups.
- **PHP version:** Select **PHP 8.4** in cPanel (*MultiPHP Manager*) or Hostinger (*hPanel → Advanced → PHP Configuration*).

## 3. Required GitHub Actions Secrets

Go to **GitHub Repository → Settings → Secrets and variables → Actions → New repository secret**. Never commit credentials or paste them into chat.

### Option A — SSH Deployment *(Recommended: includes backup, rollback, Composer & migrations)*

| Secret | Example / Notes |
| :--- | :--- |
| `DEPLOY_HOST` *(or `HOSTINGER_HOST`)* | Server IP or SSH hostname |
| `DEPLOY_USER` *(or `HOSTINGER_USER`)* | cPanel / Hostinger SSH username |
| `DEPLOY_PORT` *(or `HOSTINGER_PORT`)* | Optional (`65002` default for Hostinger, `22` typical for cPanel) |
| `DEPLOY_PATH` *(or `HOSTINGER_PATH`)* | Absolute path to Laravel root (e.g. `/home/u123456/domains/wa.seradealbd.com/app`) |
| `DEPLOY_SSH_KEY` *(or `HOSTINGER_SSH_KEY`)* | Private SSH key matching public key authorized on server |
| `DEPLOY_URL` | Live site URL (defaults to `https://wa.seradealbd.com`) |

### Option B — SFTP / FTPS Fallback *(No SSH required; runner uploads prebuilt `vendor/` & `public/build/`)*

| Secret | Example / Notes |
| :--- | :--- |
| `DEPLOY_PROTOCOL` | `sftp` or `ftps` |
| `DEPLOY_HOST` | FTP/SFTP host |
| `DEPLOY_USER` | FTP/SFTP username |
| `DEPLOY_PORT` | `22` (SFTP) or `21` (FTPS) |
| `DEPLOY_PASSWORD` | FTP/SFTP password |
| `DEPLOY_PATH` | Remote directory path |
| `DEPLOY_URL` | Live site URL (defaults to `https://wa.seradealbd.com`) |

## 4. One-Time Server Bootstrap (First Deploy Only)

1. Create the MySQL database and user in cPanel / hPanel.
2. Copy `.env.example` to `.env` on the server and set:
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://wa.seradealbd.com`
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
3. Generate the app key and storage symlink (if SSH is available):
   ```bash
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --force
   ```
   *(Run `php artisan db:seed --force` only once on an empty database.)*

## 5. Preserved Production Data

Every deploy explicitly **excludes and preserves**:
- `.env` and `.env.*`
- `storage/app/public/` (uploaded product & banner images)
- `storage/logs/`, `storage/framework/sessions/`, `storage/framework/cache/`, `storage/framework/views/`
- `storage/*.key` and `database/*.sqlite*`
- Live MySQL database records (only pending `php artisan migrate --force` runs; never `migrate:fresh`)

## 6. Release Tags

```bash
git tag v1.0.0
git push origin v1.0.0
```

## 7. Manual Rollback (SSH)

Backups are stored in `.deploy_backups/` on the server (last 3 retained):

```bash
cd /path/to/laravel-root
ls -lh .deploy_backups/
tar -xzf .deploy_backups/prev_YYYYMMDD_HHMMSS.tar.gz
php artisan optimize:clear
php artisan up
```

## 8. Troubleshooting `PHP >= 8.4.1` Error

`composer.json` requires `"php": "^8.4.0"` with `"config.platform.php": "8.4.0"`, and `composer.lock` is verified compatible with **PHP 8.4.0, 8.4.1, and newer 8.4.x**.

If your live site still shows `Your Composer dependencies require a PHP version ">= 8.4.1"`, the server still holds an old `vendor/` folder from before the lock fix. Run once via SSH (or trigger **Actions → CI/CD Production Deploy** after adding secrets):

```bash
rm -rf vendor
composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
php artisan optimize:clear
```

*(On cPanel/Hostinger if CLI `php` differs from web PHP, prefix with `/opt/cpanel/ea-php84/root/usr/bin/php` or `/opt/alt/php84/usr/bin/php`.)*
