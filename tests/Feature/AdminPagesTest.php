<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Campaign;
use App\Models\ContactMessage;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\GalleryAlbum;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\PartnershipEnquiry;
use App\Models\Programme;
use App\Models\Project;
use App\Models\Publication;
use App\Models\TeamMember;
use App\Models\User;
use App\Models\Volunteer;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        if (! Project::query()->exists()) {
            Project::query()->create([
                'code' => 'TEST-001',
                'slug' => 'test-project',
                'title' => ['en' => 'Test project', 'sw' => 'Mradi wa majaribio'],
                'summary' => ['en' => 'Test project summary', 'sw' => 'Muhtasari wa mradi'],
                'programme_id' => Programme::query()->value('id'),
                'status' => 'planned',
                'currency' => 'TZS',
                'published_at' => now(),
            ]);
        }
    }

    public function test_all_admin_index_and_edit_pages_render(): void
    {
        $director = User::query()->where('email', 'director@greenbreath.org')->firstOrFail();
        $this->actingAs($director);

        $page = Page::query()->where('is_home', true)->firstOrFail();
        $project = Project::query()->firstOrFail();
        $campaign = Campaign::query()->firstOrFail();
        $album = GalleryAlbum::query()->firstOrFail();
        $donation = Donation::query()->firstOrFail();
        $donor = Donor::query()->firstOrFail();
        $volunteer = Volunteer::query()->firstOrFail();
        $enquiry = PartnershipEnquiry::query()->firstOrFail();
        $message = ContactMessage::query()->firstOrFail();
        $programme = Programme::query()->firstOrFail();
        $article = Article::query()->firstOrFail();
        $publication = Publication::query()->firstOrFail();
        $team = TeamMember::query()->firstOrFail();
        $subscriber = NewsletterSubscriber::query()->firstOrFail();
        $user = User::query()->where('email', 'finance@greenbreath.org')->firstOrFail();

        $paths = [
            '/admin',
            '/admin/pages',
            "/admin/pages/{$page->id}/edit",
            "/admin/pages/{$page->id}/preview",
            '/admin/pages/create',
            '/admin/menus',
            '/admin/programmes',
            '/admin/programmes/create',
            "/admin/programmes/{$programme->id}/edit",
            '/admin/projects',
            '/admin/projects/create',
            "/admin/projects/{$project->id}/edit",
            "/admin/projects/{$project->id}/manage",
            '/admin/impact',
            '/admin/impact/create',
            '/admin/campaigns',
            '/admin/campaigns/create',
            "/admin/campaigns/{$campaign->id}/edit",
            '/admin/donations',
            "/admin/donations/{$donation->id}",
            '/admin/donors',
            "/admin/donors/{$donor->id}",
            '/admin/volunteers',
            "/admin/volunteers/{$volunteer->id}",
            '/admin/partnerships',
            "/admin/partnerships/{$enquiry->id}",
            '/admin/partnerships/partners',
            '/admin/partnerships/partners/create',
            '/admin/articles',
            '/admin/articles/create',
            "/admin/articles/{$article->id}/edit",
            '/admin/gallery',
            '/admin/gallery/create',
            "/admin/gallery/{$album->id}/edit",
            '/admin/media',
            '/admin/publications',
            '/admin/publications/create',
            "/admin/publications/{$publication->id}/edit",
            '/admin/team',
            '/admin/team/create',
            "/admin/team/{$team->id}/edit",
            '/admin/messages',
            "/admin/messages/{$message->id}",
            '/admin/subscribers',
            '/admin/reports',
            '/admin/users',
            '/admin/users/create',
            "/admin/users/{$user->id}/edit",
            '/admin/roles',
            '/admin/audit',
            '/admin/settings',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_all_public_pages_render_with_seeded_content(): void
    {
        $programme = Programme::query()->firstOrFail();
        $project = Project::query()->firstOrFail();
        $article = Article::query()->firstOrFail();
        $album = GalleryAlbum::query()->firstOrFail();
        $campaign = Campaign::query()->firstOrFail();

        $paths = [
            '/',
            '/about',
            '/programmes',
            "/programmes/{$programme->slug}",
            '/projects',
            "/projects/{$project->slug}",
            '/news',
            "/news/{$article->slug}",
            '/gallery',
            "/gallery/{$album->slug}",
            '/publications',
            '/contact',
            '/volunteer',
            '/partnership',
            '/donate',
            "/donate/{$campaign->slug}",
            '/privacy-policy',
            '/sitemap.xml',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }
}
