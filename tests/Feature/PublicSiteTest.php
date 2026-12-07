<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Page;
use App\Models\Programme;
use App\Models\Volunteer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_database_driven_sections(): void
    {
        $page = Page::create([
            'slug' => 'home',
            'title' => ['en' => 'Welcome to GREEN BREATH', 'sw' => 'Karibu GREEN BREATH'],
            'status' => 'published',
            'is_home' => true,
            'published_at' => now(),
        ]);

        $page->sections()->create([
            'type' => 'hero',
            'name' => 'Hero',
            'content' => [
                'title' => ['en' => 'Restoring the Land', 'sw' => 'Kurejesha Ardhi'],
                'subtitle' => ['en' => 'Renewing Livelihoods', 'sw' => 'Kuhuisha Maisha'],
            ],
            'settings' => ['background' => 'none', 'padding' => 'lg', 'alignment' => 'left', 'container' => 'normal'],
            'sort_order' => 1,
            'is_visible' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $inertia) => $inertia
                ->component('public/home')
                ->where('page.title', 'Welcome to GREEN BREATH')
                ->has('page.sections', 1)
                ->where('page.sections.0.type', 'hero'));
    }

    public function test_programme_page_renders(): void
    {
        $programme = Programme::create([
            'slug' => 'green-restoration-forestry',
            'title' => ['en' => 'Green Restoration & Forestry', 'sw' => 'Urejeshaji na Misitu'],
            'description' => ['en' => '<p>Restoring degraded land.</p>', 'sw' => '<p>Kurejesha ardhi.</p>'],
            'status' => 'published',
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        $this->get('/programmes/'.$programme->slug)
            ->assertOk()
            ->assertInertia(fn (Assert $inertia) => $inertia
                ->component('public/programmes/show')
                ->where('programme.title', 'Green Restoration & Forestry'));
    }

    public function test_contact_form_stores_message(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Mariam Said',
            'email' => 'mariam@example.com',
            'phone' => '+255700000000',
            'subject' => 'Community restoration enquiry',
            'category' => 'restoration',
            'message' => 'We would like advice on restoring a degraded site.',
        ]);

        $response->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'mariam@example.com',
            'status' => 'new',
        ]);
    }

    public function test_newsletter_subscription_is_stored(): void
    {
        $this->post('/newsletter', ['email' => 'reader@example.com', 'name' => 'Reader'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'reader@example.com', 'is_active' => 1]);
    }

    public function test_volunteer_application_is_stored(): void
    {
        $this->post('/volunteer', [
            'first_name' => 'Joan',
            'last_name' => 'Mkumbo',
            'email' => 'joan@example.com',
            'phone' => '+255700000001',
            'location' => 'Mbezi Juu',
            'skills' => 'nursery work, community organising',
            'availability' => 'Weekends',
            'preferred_activities' => ['Tree planting'],
            'consent' => true,
        ])->assertRedirect()->assertSessionHas('success');

        $volunteer = Volunteer::query()->where('email', 'joan@example.com')->firstOrFail();
        $this->assertSame('pending', $volunteer->status);
        $this->assertSame(['nursery work', 'community organising'], $volunteer->skills);
    }

    public function test_news_detail_page_renders(): void
    {
        $article = Article::create([
            'slug' => 'restoration-update',
            'title' => ['en' => 'Restoration update', 'sw' => 'Taarifa ya urejeshaji'],
            'body' => ['en' => '<p>Progress on site.</p>', 'sw' => '<p>Maendeleo eneo.</p>'],
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->get('/news/'.$article->slug)
            ->assertOk()
            ->assertInertia(fn (Assert $inertia) => $inertia
                ->component('public/news/show')
                ->where('article.title', 'Restoration update'));
    }
}
