# GREEN BREATH — Live Deployment Fixes

## Current live findings

- `https://greenbreath.org/` → 404 because the domain document root is the Laravel project root, not `public/`.
- `https://greenbreath.org/public/` → Laravel 404 because `/public` is not an application route. Do not browse the site through `/public/`.
- `https://greenbreath.org/public/login` → 500 because the database password in `.env` is still the placeholder.
- `https://greenbreath.org/public/build/...` → 404 because the compiled frontend assets are missing on the server.
- `https://greenbreath.org/public/storage/...` → 404 because `php artisan storage:link` has not been run.

## 1. Serve Laravel from the domain root (`/greenbreath.org`)

The domain currently points at the Laravel project directory, but Laravel's web entry point is the `public/` subdirectory. That is why `/` returns a server 404 and `/public/` returns a Laravel 404: `/public` is a filesystem folder, not a route.

### Option A — change the document root (most secure)

In cPanel, set the document root for `greenbreath.org` to:

```
/greenbreath.org/public
```

(or the absolute equivalent, e.g. `/home/rodline1/greenbreath.org/public`). Then open `https://greenbreath.org/`.

### Option B — keep the document root at `/greenbreath.org`

The repository includes a root `.htaccess` that rewrites requests into `public/`. Upload or pull it to:

```
/greenbreath.org/.htaccess
```

It also blocks direct access to `.env`, `composer.json`, `app/`, `vendor/`, `database/`, `deployment/` and other source files. Make sure Apache `mod_rewrite` and `AllowOverride` are enabled for the domain. If the server already has a root `.htaccess`, merge these rules instead of overwriting it.

Never use `https://greenbreath.org/public/` as the site address.

## 2. Set the database password

Edit `.env` on the server and replace:

```env
DB_PASSWORD="PASTE_DB_PASSWORD_HERE"
```

with the password created for `rodline1_green`.

Keep:

```env
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=rodline1_green
DB_USERNAME=rodline1_green
APP_URL=https://greenbreath.org
```

If cPanel shows a different database host, use it instead of `localhost`.

## 3. Import or migrate the database

### Option A — phpMyAdmin (no terminal required)

1. Open phpMyAdmin for `rodline1_green`.
2. Import `deployment/greenbreath-database.sql`.
3. This creates the schema and demo content, including the staff accounts.

### Option B — cPanel Terminal / SSH

If the code is deployed to `/greenbreath.org`:

```bash
cd /greenbreath.org
php artisan migrate --seed --force
```

Do not run both options on the same database.

## 4. Upload the compiled frontend

The Laravel `.gitignore` excludes `public/build`, so Git deployments do not include it.

1. Upload `deployment/public-build.zip`.
2. Extract it inside `public/` so this exists:

   ```
   public/build/manifest.json
   ```

## 5. Upload seeded media

1. Upload `deployment/storage-public.zip`.
2. Extract it inside `storage/app/public/` so these exist:

   ```
   storage/app/public/gallery/hero.jpg
   storage/app/public/publications/annual-report-2025.html
   ```

## 6. Create the storage symlink

In cPanel Terminal / SSH:

```bash
cd /greenbreath.org
php artisan storage:link
```

This makes `/storage/gallery/hero.jpg` resolve to `storage/app/public/gallery/hero.jpg`.

If terminal access is unavailable, ask the host to create the symlink or run the command through their tooling. Do not simply copy files into `public/storage`; CMS uploads will not appear there.

## 7. Permissions and caches

```bash
cd /greenbreath.org
chmod -R 775 storage bootstrap/cache
php artisan optimize:clear
php artisan optimize
```

If `php artisan optimize` fails on the host, run at minimum:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 8. Verify

Open and test:

- `https://greenbreath.org/`
- `https://greenbreath.org/login`
- `https://greenbreath.org/admin`
- `https://greenbreath.org/gallery`
- `https://greenbreath.org/image-credits`
- `https://greenbreath.org/storage/gallery/hero.jpg`

Then sign in with `director@greenbreath.org` / `GreenBreath@2026` and change the password immediately.

## 9. Post-launch

- Set a real SMTP mailbox in `.env` (`MAIL_MAILER=smtp`, host, username, password).
- Configure AzamPay/ClickPesa credentials and webhook secrets.
- Change all demo account passwords or deactivate demo accounts.
- Remove `deployment/greenbreath-database.sql` from the server after import.
- Ensure `APP_DEBUG=false` and `APP_ENV=production` remain set.
