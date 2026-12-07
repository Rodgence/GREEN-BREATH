# GREEN BREATH — Technical Architecture

## 1. Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 12 (PHP 8.2+) |
| Frontend | React 19, TypeScript, Inertia.js |
| Styling | Tailwind CSS 4, shadcn/ui-style primitives, Radix UI |
| Database | MySQL 8 / MariaDB 10.4+ |
| Auth | Laravel session authentication |
| Authorisation | Laravel Policies + `spatie/laravel-permission` |
| Media | Laravel filesystem (public disk, S3-compatible ready) |
| Payments | Gateway adapter architecture (manual, AzamPay, ClickPesa) |
| Mail | Laravel Mail (SMTP/transactional provider) |
| Queue/cache | Database or Redis (configuration-driven) |

## 2. Application shape

One Laravel modular monolith serves two Inertia applications:

- **Public website** – `/`, `/programmes`, `/projects`, `/news`, `/gallery`, `/publications`, `/contact`, `/volunteer`, `/partnership`, `/donate`, `/p/{slug}` and friendly page routes.
- **Administration CMS** – `/admin/*`, authenticated and permission-gated.

Shared: users, roles/permissions, settings, media, menus, audit logs, database and storage.

### Domain boundaries

| Domain | Main tables |
|---|---|
| Identity & access | `users`, Spatie permission tables, `audit_logs` |
| CMS & publishing | `pages`, `page_sections`, `menus`, `menu_items`, `settings`, `media_items`, `articles`, `categories`, `gallery_albums`, `publications` |
| Programmes & projects | `programmes`, `projects`, `milestones`, `project_updates`, `impact_indicators` |
| Fundraising | `campaigns`, `donors`, `donations`, `payment_attempts`, `webhook_events`, `donation_receipts`, `refunds`, `recurring_commitments` |
| Volunteers | `volunteers`, `volunteer_opportunities`, `volunteer_assignments` |
| Partnerships | `partners`, `partnership_enquiries` |
| Communications | `contact_messages`, `newsletter_subscribers`, `team_members` |
| Reporting | Aggregated from the domains above; no separate warehouse |

## 3. Page builder

Pages contain ordered `page_sections`. Each section stores:

- `type` – an approved key in `App\Support\SectionRegistry`
- `content` – JSON keyed by field name. Translatable fields store `{ "en": ..., "sw": ... }`; list fields store arrays per locale.
- `settings` – `background`, `padding`, `alignment`, `container`
- `sort_order`, `is_visible`

`SectionRegistry` defines the allowed fields per type and sanitises input server-side (unknown keys are dropped, HTML is restricted to safe tags, media paths are converted to public URLs by `PagePresenter`). The React renderer (`components/site/sections.tsx`) maps the controlled registry to components; it never executes administrator-supplied code.

This gives full CMS control over page structure, copy, media, links and presentation without source-code edits.

## 4. Bilingual model

Translatable columns are JSON maps of `locale => value` using the `HasTranslations` trait:

- `t($field, $locale)` returns the current-locale value with English fallback.
- `getTranslationList()` handles per-locale arrays for objectives, activities, FAQ items and similar lists.
- Media alt text and captions are translated in the media library.

Locale is resolved by `SetLocale` middleware from `?lang=`, session, then the user's preference. The language switcher preserves the current page. `hreflang` alternates and canonical URLs are emitted by the public layout and sitemap.

## 5. Payments

`App\Services\Payments\GatewayManager` resolves a gateway implementing `PaymentGateway`:

```php
initiate(Donation): PaymentInitiation
verifyWebhook(Request): PaymentEvent
```

- **ManualGateway** – returns payment instructions; finance staff reconcile.
- **AzamPayGateway** – authenticates, initiates mobile-money checkout and verifies HMAC-signed webhooks.
- **ClickPesaGateway** – authenticates, initiates mobile-money payments and verifies HMAC-signed webhooks.

Security properties:

- Credentials live only in environment configuration.
- Webhooks are CSRF-exempt but signature-verified.
- `webhook_events` has a unique `(provider, event_id)` constraint for idempotency.
- Amount and currency are checked before confirmation.
- `DonationService::confirm()` locks the donation row inside a transaction, updates campaign totals once, issues a single numbered receipt, creates a recurring commitment for monthly pledges and writes an audit entry.
- Card credentials and mobile-money PINs are never received or stored.
- Refunds are recorded separately and reduce campaign totals.

## 6. Authorisation

- `Permissions` defines modules and actions and seeds the role matrix.
- `ModulePolicy` subclasses map module permissions to policy abilities.
- Route middleware enforces module view access; controllers additionally authorise create/update/delete/publish/approve/finance abilities.
- `Gate::before` grants the Super Administrator full access.
- `EnsureUserIsActive` blocks deactivated accounts.
- Donor personal data is restricted to roles with donor/donation access.

## 7. Media

`MediaService`:

- Stores files on the `public` disk under `uploads/YYYY/MM` or `gallery`.
- Re-encodes JPEG/PNG/WebP to WebP (max width 1920) using GD.
- Records mime type, dimensions, size, original name, alt text, captions, album and uploader.
- Prevents deletion when the file is referenced by page sections, projects, articles, campaigns, programmes, team, partners, publications, album covers or a gallery section’s album.

Replace the disk with an S3-compatible driver and update `MediaItem::url()` if object storage is required.

## 8. Auditability

`Auditable` records create/update/delete events for pages, sections, menus, programmes, projects, campaigns, articles and publications. `AuditLog` also records donation confirmation, refunds and settings changes, including old/new values, user, IP and user agent. Audit logs are read-only in the CMS.

## 9. SEO and accessibility

- Editable page/article/programme/project metadata
- Canonical links and `hreflang` alternates
- XML sitemap and `robots.txt`
- Open Graph/Twitter metadata
- Semantic headings, skip link, labelled form controls, visible focus styles and keyboard-operable menus/dialogs
- Responsive layouts and lazy-loaded media
- WCAG 2.2 AA is the target; run a formal audit with axe/Lighthouse before launch

## 10. Extensibility

The modular monolith supports future additions without redevelopment:

- Donor self-service portal (extend donors/users and expose a gated area)
- Grant tracking and corporate dashboards (new domain tables and policies)
- GIS/restoration maps (project latitude/longitude already captured)
- Carbon reporting and external CRM/accounting integrations (services + queued jobs)
- SMS/WhatsApp notifications (notification channel adapters)
- Automated recurring billing (activate in the payment gateway adapter when the provider supports it)
- Volunteer events and attendance (new tables linked to volunteers/projects)

New page sections are added by registering a definition in `SectionRegistry` and a renderer in the React registry; new CMS modules follow the generic `ResourceController` pattern.
