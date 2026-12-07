# GREEN BREATH CMS — Administrator Guide

This guide is for authorised GREEN BREATH staff using the administration system at `/admin`.

## 1. Signing in

1. Go to `https://greenbreath.org/login`.
2. Enter the email address and password issued by the Super Administrator.
3. You will be taken to the dashboard.

Public self-registration is disabled. Contact the Super Administrator if you need an account or a password reset. If your account is deactivated you will be signed out automatically.

## 2. Dashboard

The dashboard shows:

- Confirmed donations (all time and this month)
- Donations awaiting reconciliation
- Active projects and campaigns
- Volunteer, partnership and contact-message tasks
- Recent donations and campaign progress

Use the sidebar to open a module. Only modules your role can access are shown.

## 3. Bilingual content

Every public content record has **English** and **Kiswahili** fields.

- Fill in the English field first; it is required.
- Add the Kiswahili translation in the field beside it.
- Both translations can be published together. Use the language switcher on the public site to check each version.
- Keep headlines, button labels and menu labels translated, not only body text.
- For image alternative text, describe the image in both languages in the media library.

## 4. Pages and the page builder

**Pages & Page Builder** controls every public page.

### Create a page

1. Select **New page**.
2. Enter the English title, Kiswahili title and URL slug.
3. Set status to Draft.
4. Save. The page builder opens.

### Add sections

1. Select **Add section**.
2. Choose an approved section type: hero, text, text and image, statistics, programme cards, project cards, donation appeal, testimonials, team, partners, FAQ, downloads, contact form, call to action, gallery, latest news or video.
3. Complete the fields. Media fields can use the media library.
4. Set presentation options: background, padding, alignment and container width.
5. Save. The section appears at the bottom of the page.

### Arrange and control sections

Use the arrows to reorder, the eye icon to hide/show, the copy icon to duplicate and the bin icon to remove a section. Every change is audited.

### Publish and preview

- **Preview** opens the page with a preview banner.
- **Publish** makes the page public; pressing it again returns the page to draft.
- **Page settings** edits the page title, subtitle, excerpt, SEO title/description, social image and homepage flag.
- Only one page can be the homepage.

No source-code changes are required for routine page updates.

## 5. Menus and navigation

**Menus & Navigation** manages the main menu, footer and legal links.

- Choose the menu tab (Main, Footer, Legal).
- Add an item and enter English and Kiswahili labels.
- Choose a preset page/route or type a custom URL.
- Add sub-items by choosing a parent item.
- Use the arrows to reorder top-level items, the eye state for visibility, and the edit/delete icons to change or remove an item.

Link to a CMS page with the preset list rather than typing a URL where possible.

## 6. Programmes and projects

### Programmes

Create or edit a programme with title, tagline, description, objectives, activities, outcomes, icon, image, accent colour, status and display order. Featured programmes appear in homepage programme cards.

A programme cannot be deleted while projects are linked to it.

### Projects

Projects include a unique code, programme, manager, location, dates, status (planned, active, paused, completed, archived), beneficiaries, budget, funding information, images and video.

Use **Open** on a project row to manage:

- Milestones and completion status
- Progress updates published to the public page
- Impact indicators, target/achieved values and verification

Verified indicators show a verification mark publicly. Only mark an indicator verified when field/accountability evidence exists. Projects with confirmed donations cannot be deleted; archive them instead.

## 7. News, publications and gallery

### Articles

Choose a category, author, status and publication date. Add an excerpt, full body (HTML supported), featured image, tags and SEO metadata.

Statuses:

- **Draft** – not public
- **Scheduled** – public when the publish time arrives
- **Published** – public immediately if the publish time is now/past
- **Archived** – retained but not public

### Publications

Upload the document through the media library, then select it in the publication record. Set the publication type, date and whether it is publicly downloadable.

### Gallery and media

Use **Gallery & Media Library** to:

- Create albums and set cover images
- Upload images, documents and video files
- Add alternative text and captions in both languages
- Assign files to albums
- Search and preview media

Images are optimised on upload (maximum 1920 px, WebP where supported). Files used by published content cannot be deleted; remove the usage or replace the file first.

The seeded website contains Tanzanian photographs credited at **Image Credits** (`/p/image-credits`). These are placeholders that can be replaced at any time: open the page section, programme, project, campaign, article, team profile or partner record, choose the image field, and select or upload a new photo from the media library. Gallery photos are replaced by uploading new media and assigning it to the relevant album.

## 8. Donations and campaigns

### Campaigns

Campaigns define the public appeal: title, summary, description, image, funding goal, linked project, preset amounts, dates, active state and featured state.

Campaign totals increase only when a donation is confirmed and decrease when a refund is recorded.

### Reconciliation

Open **Donations & Transactions**. Pending donations can be reviewed by a Finance Officer.

- **Confirm payment** verifies a manual payment, issues a receipt and updates the campaign total.
- Receipts are produced only for confirmed payments.
- **Refund** records the amount and reason, updates the campaign total, changes a fully refunded donation to `refunded`, and writes an audit entry.

Never confirm a payment without matching it to the bank/mobile-money statement or gateway record.

### Exports

Use **Export CSV** for financial records. Exports respect the current filters and date range. Reports use confirmed records only.

## 9. Donors

Donor records are created automatically from donations. Staff with donor access can view contact details and donation history. Do not export or share donor data outside approved responsibilities.

## 10. Volunteers

Open **Volunteers** to review applications.

- Read skills, availability and preferred activities.
- Set status: pending, approved, declined, active or inactive.
- Add internal notes.
- Assign approved volunteers to projects with a role and dates.
- Export authorised volunteer records when needed.

Only use volunteer information for coordination and safeguarding purposes.

## 11. Partnerships

The partnership module has two areas:

- **Enquiries** – review incoming partnership requests, assign responsible staff, set status and keep internal notes.
- **Partners** – manage the public partner directory, logos, descriptions and categories.

## 12. Contact messages and newsletter

Contact messages are stored in the CMS. Open a message to read it, reply by email, update its status, or close it. Newsletter subscribers can be filtered, deactivated, reactivated, deleted and exported by authorised staff.

## 13. Team and leadership

Manage staff/leadership profiles: name, role, biography, photo, contact details, display order and whether the profile is visible. Roles and biographies are bilingual.

## 14. Website settings

**Website Settings** controls:

- Organisation name, tagline, registration number, logo, favicon, brand colours
- Contact email, phone, address, office hours, map embed
- Social media links
- Footer introduction and copyright
- Default SEO title and description
- Newsletter availability and maintenance mode

Do not place gateway credentials or passwords in settings. Those belong in protected server configuration managed by the technical administrator.

Maintenance mode shows a branded maintenance page to the public. Authorised administrators can still sign in and work in the CMS.

## 15. Users, roles and permissions

The Super Administrator can create staff accounts, assign roles and edit role permissions.

- Each role has module actions: view, create, update, delete, publish, approve, export and financial operations.
- The Super Administrator role always has full access.
- Avoid sharing accounts. Create one account per staff member.
- Deactivate accounts promptly when someone leaves.
- Never delete the last Super Administrator.

## 16. Audit logs

**Audit Logs** records content changes, settings changes, donation confirmations and refunds with the responsible user, time and IP address. Use filters and the change details panel when investigating an issue.

## 17. Reports

**Reports & Analytics** provides date-filtered summaries of:

- Confirmed donations, counts, averages, pending and refunded values
- Campaign performance
- Payment status and provider breakdowns
- Project, volunteer and partnership statuses
- Verified vs pending impact indicators
- Content publication activity

Financial totals derive from verified records. Export CSV files for accounting or board reporting.

## 18. Content quality checklist

Before publishing:

- English and Kiswahili fields completed
- Spell-checked and factually accurate
- Images have meaningful alternative text
- Links tested (internal and external)
- SEO title and description completed
- Correct programme/project/campaign links
- Status and publish date correct
- Page preview checked on mobile and desktop

## 19. Support

Technical support: the development team named in the handover agreement.
Organisation contact: director@greenbreath.org.
