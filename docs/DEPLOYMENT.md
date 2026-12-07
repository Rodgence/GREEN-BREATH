# GREEN BREATH — Deployment & Operations

## 1. Server baseline

- Ubuntu 22.04/24.04 LTS or equivalent managed Linux environment
- PHP 8.2/8.3 with required extensions (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `intl`, `zip`, `curl`, `bcmath`)
- Nginx or Apache, MySQL 8/MariaDB 10.4+, Redis (recommended)
- Composer 2, Node.js 20+ for build steps
- TLS certificate (Let's Encrypt or managed)
- Dedicated non-root deployment user

Suggested layout: `/var/www/greenbreath` with the web root at `/var/www/greenbreath/public`.

## 2. Environment

Create `.env` from `.env.example` and set at minimum:

```env
APP_NAME="GREEN BREATH"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...
APP_URL=https://greenbreath.org
APP_TIMEZONE=Africa/Dar_es_Salaam

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=greenbreath
DB_USERNAME=greenbreath_app
DB_PASSWORD=...

SESSION_DRIVER=redis          # or file
CACHE_STORE=redis             # or file
QUEUE_CONNECTION=redis        # or database
FILESYSTEM_DISK=local

MAIL_MAILER=smtp
MAIL_HOST=...
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="director@greenbreath.org"

PAYMENT_DEFAULT_PROVIDER=azampay   # when configured
AZAMPAY_ENABLED=true
AZAMPAY_CLIENT_ID=...
AZAMPAY_CLIENT_SECRET=...
AZAMPAY_WEBHOOK_SECRET=...

CLICKPESA_ENABLED=false
CLICKPESA_CLIENT_ID=...
CLICKPESA_CLIENT_SECRET=...
CLICKPESA_WEBHOOK_SECRET=...
```

Generate the key with `php artisan key:generate --force`. Keep `.env` outside version control and restrict permissions to the deployment user (`chmod 600`).

## 3. Deployment steps

```bash
git clone <repository> /var/www/greenbreath
cd /var/www/greenbreath

composer install --no-dev --optimize-autoloader
npm ci
npm run build

cp .env.example .env
# edit .env
php artisan key:generate --force

php artisan migrate --force
php artisan db:seed --force        # first install only
php artisan storage:link

php artisan optimize
```

Set permissions:

```bash
sudo chown -R deploy:www-data storage bootstrap/cache
sudo find storage bootstrap/cache -type d -exec chmod 775 {} \;
sudo find storage bootstrap/cache -type f -exec chmod 664 {} \;
```

**Important:** change every seeded password immediately, or create new accounts and deactivate the demo accounts. Do not run `db:seed` again on a live database unless you intend to refresh demo records.

### Subsequent releases

```bash
php artisan down --render="errors::503" --secret="<temporary-secret>"
git pull
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize:clear && php artisan optimize
php artisan up
```

## 4. Nginx example

```nginx
server {
    listen 80;
    server_name greenbreath.org www.greenbreath.org;
    return 301 https://greenbreath.org$request_uri;
}

server {
    listen 443 ssl http2;
    server_name greenbreath.org www.greenbreath.org;

    root /var/www/greenbreath/public;
    index index.php;

    ssl_certificate     /etc/letsencrypt/live/greenbreath.org/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/greenbreath.org/privkey.pem;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header Referrer-Policy "strict-origin-when-cross-origin";
    add_header Permissions-Policy "camera=(), microphone=(), geolocation=()";

    client_max_body_size 25M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable HSTS after confirming HTTPS works. Configure the PHP upload limit above the CMS limit (20 MB per file).

## 5. Queues and scheduler

```ini
; /etc/supervisor/conf.d/greenbreath-worker.conf
[program:greenbreath-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/greenbreath/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=deploy
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/greenbreath/storage/logs/worker.log
```

Cron for the scheduler:

```cron
* * * * * cd /var/www/greenbreath && php artisan schedule:run >> /dev/null 2>&1
```

Receipt emails use Laravel Mail and fail safely so a mail outage does not block payment confirmation; monitor logs and resend from operations if necessary.

## 6. Payment webhook registration

Register with each provider:

```
https://greenbreath.org/webhooks/payments/azampay
https://greenbreath.org/webhooks/payments/clickpesa
```

Store the provider webhook secret in `.env`. Confirm:

- The gateway can reach the endpoint over HTTPS.
- Signatures validate (invalid signatures are rejected and recorded).
- Duplicate callbacks return success without double-crediting.
- Amount mismatches are rejected.
- Manual reconciliation still works for bank/mobile transfers.

Test with a small live payment before launch.

## 7. Backups

### Database

```bash
#!/usr/bin/env bash
set -euo pipefail
STAMP=$(date +%F-%H%M)
DEST=/var/backups/greenbreath
mkdir -p "$DEST"
mysqldump --single-transaction --routines --triggers \
  -u greenbreath_backup -p"$DB_PASSWORD" greenbreath \
  | gzip > "$DEST/greenbreath-$STAMP.sql.gz"
find "$DEST" -name 'greenbreath-*.sql.gz' -mtime +30 -delete
```

Run nightly via cron, store copies off-server (S3/object storage or encrypted remote), and restrict access.

### Files

Back up `storage/app/public` (media, publications, generated receipts if added) and `.env` through the organisation's secret store.

### Restore test

At least quarterly:

1. Provision a staging database.
2. Restore the latest dump.
3. Point a staging copy of the application at the restored database and storage.
4. Verify admin login, a donation record, receipt numbers, media and a page preview.
5. Record the test date and result.

## 8. Security hardening

- HTTPS everywhere; HSTS after verification.
- `APP_DEBUG=false` and no stack traces in production.
- WAF/rate limiting at the edge where available; application rate limits protect public forms.
- Restrict `/admin` by strong passwords and, before public launch, enable MFA for privileged accounts (database fields exist; complete the enrolment/challenge UI as the remaining hardening step).
- Least-privilege database user (no `GRANT`/`DROP` for the application account; a separate migration account may be used).
- Regular dependency updates: `composer audit`, `npm audit`.
- Monitor `storage/logs/laravel.log`, failed jobs, webhook failures and unexpected 5xx responses.
- Never log payment credentials or donor card data (the application never receives them).
- Review role matrices and user accounts quarterly.
- Keep `storage` and `bootstrap/cache` writable only by the deployment user/web group.

## 9. Maintenance mode

Use CMS **Website Settings → Maintenance mode** for planned content work, or `php artisan down` for deployments. The branded 503 page is shown to the public while authorised administrators can continue working.

## 10. Monitoring checklist

- Uptime check on `/up`
- Disk space and database size
- Queue depth and failed jobs
- Webhook event statuses (`webhook_events`) and pending donations
- Error rate and response time
- TLS certificate expiry
- Backup completion

## 11. Go-live checklist

- [ ] Production `.env` complete, `APP_DEBUG=false`, HTTPS URL
- [ ] Demo passwords changed and demo data removed/confirmed
- [ ] Roles and staff accounts reviewed
- [ ] Payment credentials and webhook secrets configured and tested
- [ ] SMTP tested; donation receipt email delivered
- [ ] Media storage linked and backed up
- [ ] Database backup and restore tested
- [ ] Queue worker and scheduler running
- [ ] Legal pages reviewed by GREEN BREATH
- [ ] English and Kiswahili content reviewed
- [ ] Accessibility and performance audit completed
- [ ] Security review and MFA enrolment completed for privileged accounts
- [ ] Monitoring and alerting enabled
- [ ] Handover documentation and credentials transferred to the organisation

## 12. Rollback

1. Put the application into maintenance mode.
2. Restore the previous release from the repository/tag.
3. Restore the matching database dump if the release included destructive migrations.
4. Rebuild caches and assets (`php artisan optimize:clear`, `npm run build`, `php artisan optimize`).
5. Bring the application back up and verify login, public pages and donations.

Keep the last two known-good releases and a pre-migration database dump.
