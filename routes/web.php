<?php

use App\Http\Controllers\Admin\AlbumController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DonationController as AdminDonationController;
use App\Http\Controllers\Admin\DonorController;
use App\Http\Controllers\Admin\ImpactController;
use App\Http\Controllers\Admin\MediaLibraryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PageSectionController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PartnershipController;
use App\Http\Controllers\Admin\ProgrammeController as AdminProgrammeController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\PublicationController as AdminPublicationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VolunteerController as AdminVolunteerController;
use App\Http\Controllers\PublicSite\ArticleController as PublicArticleController;
use App\Http\Controllers\PublicSite\ContactController;
use App\Http\Controllers\PublicSite\DonationController;
use App\Http\Controllers\PublicSite\GalleryController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\LocaleController;
use App\Http\Controllers\PublicSite\NewsletterController;
use App\Http\Controllers\PublicSite\PageController as PublicPageController;
use App\Http\Controllers\PublicSite\PartnershipController as PublicPartnershipController;
use App\Http\Controllers\PublicSite\PaymentWebhookController;
use App\Http\Controllers\PublicSite\ProgrammeController as PublicProgrammeController;
use App\Http\Controllers\PublicSite\ProjectController;
use App\Http\Controllers\PublicSite\PublicationController as PublicPublicationController;
use App\Http\Controllers\PublicSite\SitemapController;
use App\Http\Controllers\PublicSite\VolunteerController as PublicVolunteerController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::post('locale/{locale}', [LocaleController::class, 'update'])->name('locale.update');
Route::get('language/{locale}', [LocaleController::class, 'update'])->name('locale.switch');

Route::get('p/{slug}', [PublicPageController::class, 'show'])->name('pages.show');

Route::get('programmes', [PublicProgrammeController::class, 'index'])->name('programmes.index');
Route::get('programmes/{programme:slug}', [PublicProgrammeController::class, 'show'])->name('programmes.show');

Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('news', [PublicArticleController::class, 'index'])->name('news.index');
Route::get('news/{article:slug}', [PublicArticleController::class, 'show'])->name('news.show');

Route::get('gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('gallery/{album:slug}', [GalleryController::class, 'show'])->name('gallery.show');

Route::get('publications', [PublicPublicationController::class, 'index'])->name('publications.index');
Route::get('publications/{publication:slug}/download', [PublicPublicationController::class, 'download'])->name('publications.download');

Route::get('contact', [ContactController::class, 'index'])->name('contact');
Route::post('contact', [ContactController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');

Route::get('volunteer', [PublicVolunteerController::class, 'index'])->name('volunteer');
Route::post('volunteer', [PublicVolunteerController::class, 'store'])->middleware('throttle:5,1')->name('volunteer.store');

Route::get('partnership', [PublicPartnershipController::class, 'index'])->name('partnership');
Route::post('partnership', [PublicPartnershipController::class, 'store'])->middleware('throttle:5,1')->name('partnership.store');

Route::get('donate', [DonationController::class, 'index'])->name('donate');
Route::get('donate/{campaign:slug}', [DonationController::class, 'campaign'])->name('donate.campaign');
Route::post('donate', [DonationController::class, 'store'])->middleware('throttle:10,1')->name('donate.store');
Route::get('donations/{donation:reference}', [DonationController::class, 'status'])->name('donations.status');

Route::post('newsletter', [NewsletterController::class, 'store'])->middleware('throttle:10,1')->name('newsletter.store');
Route::get('newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');

Route::post('webhooks/payments/{provider}', [PaymentWebhookController::class, 'handle'])->name('webhooks.payments');

Route::get('dashboard', fn () => redirect()->route('admin.dashboard'))->middleware('auth')->name('dashboard');

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::middleware('can:pages.view')->group(function () {
        Route::get('pages', [PageController::class, 'index'])->name('pages.index');
        Route::get('pages/create', [PageController::class, 'create'])->middleware('can:pages.create')->name('pages.create');
        Route::post('pages', [PageController::class, 'store'])->middleware('can:pages.create')->name('pages.store');
        Route::get('pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
        Route::put('pages/{page}', [PageController::class, 'update'])->name('pages.update');
        Route::delete('pages/{page}', [PageController::class, 'destroy'])->name('pages.destroy');
        Route::get('pages/{page}/preview', [PageController::class, 'preview'])->name('pages.preview');
        Route::post('pages/{page}/publish', [PageController::class, 'publish'])->name('pages.publish');
        Route::post('pages/{page}/duplicate', [PageController::class, 'duplicate'])->name('pages.duplicate');
        Route::post('pages/{page}/sections', [PageSectionController::class, 'store'])->name('pages.sections.store');
        Route::put('pages/{page}/sections/{section}', [PageSectionController::class, 'update'])->name('pages.sections.update');
        Route::delete('pages/{page}/sections/{section}', [PageSectionController::class, 'destroy'])->name('pages.sections.destroy');
        Route::post('pages/{page}/sections/{section}/duplicate', [PageSectionController::class, 'duplicate'])->name('pages.sections.duplicate');
        Route::post('pages/{page}/sections/{section}/toggle', [PageSectionController::class, 'toggle'])->name('pages.sections.toggle');
        Route::post('pages/{page}/sections/reorder', [PageSectionController::class, 'reorder'])->name('pages.sections.reorder');
    });

    Route::middleware('can:menus.view')->group(function () {
        Route::get('menus', [MenuController::class, 'index'])->name('menus.index');
        Route::put('menus/{menu}', [MenuController::class, 'update'])->name('menus.update');
        Route::post('menus/{menu}/items', [MenuController::class, 'storeItem'])->name('menus.items.store');
        Route::put('menus/{menu}/items/{item}', [MenuController::class, 'updateItem'])->name('menus.items.update');
        Route::delete('menus/{menu}/items/{item}', [MenuController::class, 'destroyItem'])->name('menus.items.destroy');
        Route::post('menus/{menu}/reorder', [MenuController::class, 'reorder'])->name('menus.reorder');
    });

    Route::resource('programmes', AdminProgrammeController::class)->except(['show'])->middleware('can:programmes.view');

    Route::middleware('can:projects.view')->group(function () {
        Route::get('projects/{project}/manage', [AdminProjectController::class, 'show'])->name('projects.show');
        Route::post('projects/{project}/milestones', [AdminProjectController::class, 'storeMilestone'])->name('projects.milestones.store');
        Route::delete('projects/{project}/milestones/{milestone}', [AdminProjectController::class, 'destroyMilestone'])->name('projects.milestones.destroy');
        Route::post('projects/{project}/updates', [AdminProjectController::class, 'storeUpdate'])->name('projects.updates.store');
        Route::delete('projects/{project}/updates/{update}', [AdminProjectController::class, 'destroyUpdate'])->name('projects.updates.destroy');
        Route::post('projects/{project}/indicators', [AdminProjectController::class, 'storeIndicator'])->name('projects.indicators.store');
        Route::post('projects/{project}/indicators/{indicator}/verify', [AdminProjectController::class, 'verifyIndicator'])->name('projects.indicators.verify');
        Route::delete('projects/{project}/indicators/{indicator}', [AdminProjectController::class, 'destroyIndicator'])->name('projects.indicators.destroy');
    });
    Route::resource('projects', AdminProjectController::class)->except(['show'])->middleware('can:projects.view');

    Route::resource('impact', ImpactController::class)->except(['show'])->middleware('can:impact.view');
    Route::post('impact/{indicator}/verify', [ImpactController::class, 'verify'])->name('impact.verify')->middleware('can:impact.view');

    Route::resource('campaigns', CampaignController::class)->except(['show'])->middleware('can:campaigns.view');

    Route::middleware('can:donations.view')->group(function () {
        Route::get('donations', [AdminDonationController::class, 'index'])->name('donations.index');
        Route::get('donations/export', [AdminDonationController::class, 'export'])->name('donations.export');
        Route::get('donations/{donation}', [AdminDonationController::class, 'show'])->name('donations.show');
        Route::post('donations/{donation}/confirm', [AdminDonationController::class, 'confirm'])->name('donations.confirm');
        Route::post('donations/{donation}/refund', [AdminDonationController::class, 'refund'])->name('donations.refund');
    });

    Route::middleware('can:donors.view')->group(function () {
        Route::get('donors', [DonorController::class, 'index'])->name('donors.index');
        Route::get('donors/{donor}', [DonorController::class, 'show'])->name('donors.show');
    });

    Route::middleware('can:volunteers.view')->group(function () {
        Route::get('volunteers', [AdminVolunteerController::class, 'index'])->name('volunteers.index');
        Route::get('volunteers/export', [AdminVolunteerController::class, 'export'])->name('volunteers.export');
        Route::get('volunteers/{volunteer}', [AdminVolunteerController::class, 'show'])->name('volunteers.show');
        Route::post('volunteers/{volunteer}/status', [AdminVolunteerController::class, 'updateStatus'])->name('volunteers.status');
        Route::post('volunteers/{volunteer}/assign', [AdminVolunteerController::class, 'assign'])->name('volunteers.assign');
    });

    Route::middleware('can:partnerships.view')->group(function () {
        Route::get('partnerships/export', [PartnershipController::class, 'export'])->name('partnerships.export');
        Route::resource('partnerships/partners', PartnerController::class)->except(['show'])->names([
            'index' => 'partnerships.partners.index',
            'create' => 'partnerships.partners.create',
            'store' => 'partnerships.partners.store',
            'edit' => 'partnerships.partners.edit',
            'update' => 'partnerships.partners.update',
            'destroy' => 'partnerships.partners.destroy',
        ]);
        Route::get('partnerships', [PartnershipController::class, 'index'])->name('partnerships.index');
        Route::get('partnerships/{enquiry}', [PartnershipController::class, 'show'])->name('partnerships.show');
        Route::put('partnerships/{enquiry}', [PartnershipController::class, 'updateEnquiry'])->name('partnerships.update');
    });

    Route::resource('articles', AdminArticleController::class)->except(['show'])->middleware('can:articles.view');

    Route::middleware('can:gallery.view')->group(function () {
        Route::resource('gallery', AlbumController::class)->except(['show']);
        Route::get('media', [MediaLibraryController::class, 'index'])->name('media.index');
        Route::get('media/library', [MediaLibraryController::class, 'library'])->name('media.library');
        Route::post('media', [MediaLibraryController::class, 'store'])->name('media.store');
        Route::put('media/{mediaItem}', [MediaLibraryController::class, 'update'])->name('media.update');
        Route::delete('media/{mediaItem}', [MediaLibraryController::class, 'destroy'])->name('media.destroy');
    });

    Route::resource('publications', AdminPublicationController::class)->except(['show'])->middleware('can:publications.view');
    Route::resource('team', TeamController::class)->except(['show'])->middleware('can:team.view');

    Route::middleware('can:messages.view')->group(function () {
        Route::get('messages', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::get('messages/export', [ContactMessageController::class, 'export'])->name('messages.export');
        Route::get('messages/{message}', [ContactMessageController::class, 'show'])->name('messages.show');
        Route::post('messages/{message}/status', [ContactMessageController::class, 'updateStatus'])->name('messages.status');
        Route::delete('messages/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');
    });

    Route::middleware('can:subscribers.view')->group(function () {
        Route::get('subscribers', [SubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('subscribers/export', [SubscriberController::class, 'export'])->name('subscribers.export');
        Route::post('subscribers/{subscriber}/toggle', [SubscriberController::class, 'toggle'])->name('subscribers.toggle');
        Route::delete('subscribers/{subscriber}', [SubscriberController::class, 'destroy'])->name('subscribers.destroy');
    });

    Route::middleware('can:reports.view')->group(function () {
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/donations', [ReportController::class, 'donations'])->name('reports.donations');
        Route::get('reports/projects', [ReportController::class, 'projects'])->name('reports.projects');
        Route::get('reports/volunteers', [ReportController::class, 'volunteers'])->name('reports.volunteers');
        Route::get('reports/partnerships', [ReportController::class, 'partnerships'])->name('reports.partnerships');
    });

    Route::middleware('can:users.view')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
        Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    });

    Route::get('audit', [AuditLogController::class, 'index'])->middleware('can:audit.view')->name('audit.index');

    Route::get('settings', [SettingController::class, 'index'])->middleware('can:settings.view')->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->middleware('can:settings.update')->name('settings.update');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

Route::get('/{slug}', [PublicPageController::class, 'show'])->where('slug', '[a-z0-9\-]+')->name('pages.legacy');
