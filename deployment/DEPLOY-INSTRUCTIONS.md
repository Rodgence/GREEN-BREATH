# GREEN BREATH — Live Deployment Fixes

## Current live findings

- `https://greenbreath.org/` → 404 because the domain document root is the Laravel project root, not `public/`.
- `https://greenbreath.org/public/` → Laravel 404 because `/public` is not an application route. Do not browse the site through `/public/`.
- `https://greenbreath.org/public/login` → 500 because the database password in `.env` is still the placeholder.
- `https://greenbreath.org/public/build/...` → 404 because the compiled frontend assets are missing on the server.
- `https://greenbreath.org/public/storage/...` → 404 because `php artisan storage:link` has not been run.

## 1. Fix the document root (recommended)

In cPanel:

1. Open **Domains** → `greenbreath.org` → **Manage**.
2. Set **Document Root** to:

   ```
   /home/rodline1/public_html/public
   ```

3. Save, then open `https://greenbreath.org/`.

This keeps the Laravel application files outside the web root and makes `/`, `/admin`, `/build/...` and `/storage/...` resolve correctly.

### If the host refuses to change the document root

Use the root rewrite fallback in `deployment/root.htaccess`:

1. Upload it to `public_html/.htaccess` (rename to `.htaccess`).
2. Also block direct access to sensitive files as shown in the file.
3. This is a workaround only; changing the document root to `public` is the correct, secure configuration.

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

If the code is deployed to `/home/rodline1/public_html`:

```bash
cd /home/rodline1/public_html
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
cd /home/rodline1/public_html
php artisan storage:link
```

This makes `/storage/gallery/hero.jpg` resolve to `storage/app/public/gallery/hero.jpg`.

If terminal access is unavailable, ask the host to create the symlink or run the command through their tooling. Do not simply copy files into `public/storage`; CMS uploads will not appear there.

## 7. Permissions and caches

```bash
cd /home/rodline1/public_html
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
