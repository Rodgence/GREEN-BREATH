# GREEN BREATH Website & CMS

Bilingual (English / Kiswahili) public website and administration CMS for **GREEN BREATH**, a Tanzanian environmental NGO (Registration No. 00NGO/R/10323) based in Mbezi Juu, Kinondoni, Dar es Salaam.

Built with **Laravel 12**, **Inertia.js**, **React 19 + TypeScript**, **Tailwind CSS 4** and **MySQL/MariaDB**. The public website and the `/admin` CMS share one backend, database, authentication and authorisation system.

---

## What is included

### Public website

- Database-driven homepage built from reorderable CMS sections
- About Us, legal and information pages managed in the CMS
- Six environmental programme areas with objectives, activities, outcomes, projects and verified indicators
- Searchable project directory with milestones, progress updates, gallery and funding progress
- News, articles and publications with categories, tags, scheduled publishing and downloads
- Image gallery with albums, captions and alternative text
- Contact, newsletter, volunteer and partnership forms stored in the CMS
- Online donation flow with campaign selection, one-time/monthly pledges, anonymous giving and preset amounts
- Payment gateway adapter architecture for AzamPay, ClickPesa and manual bank/mobile-money reconciliation
- English/Kiswahili language switcher, translated SEO metadata, sitemap and `robots.txt`
- Public pages use semantic HTML, keyboard-friendly controls, skip links and accessible form labels

### Administration CMS (`/admin`)

- Dashboard with financial, content and operational summaries
- Section-based page builder (18 approved section types, bilingual content, background/spacing/alignment controls, duplicate, reorder, hide, preview, publish)
- Menu and navigation management with language-specific labels
- Programmes, projects, milestones, project updates and impact indicators (with verification)
- Donation campaigns, presets, donation reconciliation, receipts, refunds and CSV exports
- Donors with restricted access, volunteer review/assignment workflows and partnership enquiry tracking
- Articles, categories, tags, featured images, scheduling and publication states
- Media library with albums, alt text, captions and usage-protected deletion
- Publications, team members, contact messages, newsletter subscribers
- Users, roles and module/action-level permissions
- Website settings, maintenance mode and audit logs
- Financial reports derived from confirmed records, with date ranges and exports

---

## Requirements

- PHP 8.2+ with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `intl`, `zip`, `curl`
- Composer 2
- Node.js 20+ and npm
- MySQL 8 / MariaDB 10.4+

## Local installation

```bash
composer install
npm install

copy .env.example .env          # Windows
# cp .env.example .env          # Linux/macOS

php artisan key:generate
```

Create the database and configure `.env`:

```sql
CREATE DATABASE greenbreath CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=greenbreath
DB_USERNAME=root
DB_PASSWORD=
```

Then:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Open <http://localhost:8000>. The CMS is at <http://localhost:8000/admin>.

### Development

```bash
composer run dev
# or separately:
php artisan serve
npm run dev
```

### Demo staff accounts

All seeded accounts use the password **`GreenBreath@2026`**. Change these immediately outside local development.

| Email | Role |
|---|---|
| director@greenbreath.org | Super Administrator |
| management@greenbreath.org | Executive Director / Management |
| finance@greenbreath.org | Finance Officer |
| projects@greenbreath.org | Project Manager |
| editor@greenbreath.org | Content Editor |
| volunteers@greenbreath.org | Volunteer Coordinator |
| auditor@greenbreath.org | Auditor / Viewer |

Public self-registration is disabled. Staff accounts are created by a Super Administrator.

---

## Donation and payment configuration

Payment credentials are **never** stored in CMS settings. Configure them in `.env`:

```env
PAYMENT_DEFAULT_PROVIDER=manual   # manual | azampay | clickpesa
PAYMENT_CURRENCY=TZS

AZAMPAY_ENABLED=true
AZAMPAY_CLIENT_ID=
AZAMPAY_CLIENT_SECRET=
AZAMPAY_APP_NAME="GREEN BREATH"
AZAMPAY_PROVIDER=Mpesa
AZAMPAY_WEBHOOK_SECRET=

CLICKPESA_ENABLED=true
CLICKPESA_CLIENT_ID=
CLICKPESA_CLIENT_SECRET=
CLICKPESA_WEBHOOK_SECRET=
```

Webhook endpoint:

```
POST /webhooks/payments/{provider}     # provider = azampay | clickpesa
```

Webhooks are excluded from CSRF, verified with an HMAC-SHA256 signature, stored idempotently (`provider + event_id`), amount-checked against the donation, and only then confirm the payment and issue a receipt. Duplicate events are safe.

Manual payments show bank/mobile-money instructions and are confirmed by an authorised Finance Officer from **Donations & Transactions**. Refunds are recorded with an audit trail and reduce the linked campaign total.

Monthly pledges create a recurring commitment record. Automatic recurring billing must only be enabled once the selected provider confirms recurring support in the merchant account.

---

## Seed imagery and image replacement

The seeded website uses real photographs of Tanzanian landscapes, communities and environmental activities sourced from Wikimedia Commons. Image credits and licences are published at `/p/image-credits` and recorded in `database/seeders/assets/images/credits.json`.

Every image is a normal media-library record, so administrators can replace any of them without code changes:

- page and homepage section images: **Pages & Page Builder** ? edit section ? image field
- programmes, projects, campaigns, articles, team, partners and publications: edit the record ? image field
- gallery: **Gallery & Media Library** ? upload/replace media and assign to albums
- logo and favicon: **Website Settings**

Seed images are copied from `database/seeders/assets/images` into `storage/app/public/gallery` by `MediaSeeder`, so `migrate --seed` restores them on a fresh environment.

## Roles and permissions

Initial roles:

- Super Administrator (full access, bypasses permission checks)
- Executive Director / Management
- Finance Officer
- Project Manager
- Content Editor
- Volunteer Coordinator
- Auditor / Viewer

Permissions are granted at module and action level (`module.view`, `create`, `update`, `delete`, `publish`, `approve`, `export`, `finance`). Policies and route middleware enforce them; the Super Administrator can edit role matrices under **Users, Roles & Permissions**.

---

## Testing and quality checks

```bash
php artisan test          # PHP feature tests
npm run typecheck         # TypeScript
npm run lint              # ESLint
npm run build             # Production asset build
vendor/bin/pint           # PHP formatting (or: php vendor/bin/pint)
```

The feature suite covers public pages, seeded admin pages, CMS page-builder permissions, bilingual content, contact/newsletter/volunteer submissions, donation creation, receipt idempotency, refunds, webhook verification, duplicate callbacks and role-based access control.

---

## Project structure

```
app/
  Http/Controllers/PublicSite/   Public website controllers
  Http/Controllers/Admin/        CMS controllers and generic resource controller
  Models/                        Eloquent models and translation/audit traits
  Policies/                      Module policies for Spatie permissions
  Services/                      Media, donations, receipts and payment gateways
  Support/                       Section registry, permissions, admin navigation, presenters
database/migrations/             Full domain schema
database/seeders/                Roles, settings, programmes, projects, content, demo data
resources/js/pages/public/       Public React pages
resources/js/pages/admin/        Admin React pages
resources/js/components/site/    Section renderer and public UI
resources/js/layouts/            Public and admin layouts
docs/                            Administrator guide, architecture and deployment notes
```

---

## Production checklist

Before going live:

1. Set `APP_ENV=production`, `APP_DEBUG=false`, a strong `APP_KEY`, HTTPS `APP_URL`, and database credentials.
2. Configure SMTP or a transactional email provider. Receipts currently use Laravel Mail; the local default writes to the log.
3. Change all seeded passwords; create named staff accounts; review role matrices.
4. Configure AzamPay/ClickPesa merchant credentials and webhook secrets; register the webhook URL with the provider.
5. Use Redis for cache/queues where available; run a queue worker and the scheduler under a process supervisor.
6. Configure nightly encrypted database backups and test a restore.
7. Enable MFA for privileged accounts before public launch (database fields are in place; the enrolment UI is the remaining hardening step).
8. Run the accessibility, performance and security checks described in `docs/DEPLOYMENT.md`.
9. Point the domain and TLS certificate at the application; force HTTPS at the web server and application layer.
10. Remove demo data if the instance is not a demonstration environment.

See [`docs/ADMIN-GUIDE.md`](docs/ADMIN-GUIDE.md), [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) and [`docs/DEPLOYMENT.md`](docs/DEPLOYMENT.md) for operational detail.

---

## Ownership

Source code, database structure, CMS content, design assets and documentation are prepared for handover to GREEN BREATH. Production domains, hosting, payment merchant accounts and administrator credentials must be held under the organisation's ownership or control.

**GREEN BREATH** — *Restoring the Land. Renewing Livelihoods.*
