<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    protected function editor(): User
    {
        return User::query()->where('email', 'editor@greenbreath.org')->firstOrFail();
    }

    protected function auditor(): User
    {
        return User::query()->where('email', 'auditor@greenbreath.org')->firstOrFail();
    }

    public function test_editor_can_create_a_page_and_add_sections(): void
    {
        $this->actingAs($this->editor())->post('/admin/pages', [
            'title' => ['en' => 'Our Impact', 'sw' => 'Matokeo Yetu'],
            'slug' => 'our-impact',
            'status' => 'draft',
            'is_home' => false,
        ])->assertRedirect();

        $page = Page::query()->where('slug', 'our-impact')->firstOrFail();

        $this->actingAs($this->editor())->post("/admin/pages/{$page->id}/sections", [
            'type' => 'hero',
            'name' => 'Hero banner',
            'content' => [
                'title' => ['en' => 'Restoring land', 'sw' => 'Kurejesha ardhi'],
                'subtitle' => ['en' => 'Renewing livelihoods', 'sw' => 'Kuhuisha maisha'],
                'primary_url' => '/donate',
            ],
            'settings' => ['background' => 'primary', 'padding' => 'lg', 'alignment' => 'center', 'container' => 'normal'],
        ])->assertRedirect();

        $section = $page->sections()->firstOrFail();

        $this->assertSame('hero', $section->type);
        $this->assertSame('Restoring land', $section->content['title']['en']);
        $this->assertSame('primary', $section->settings['background']);
        $this->assertDatabaseHas('audit_logs', ['auditable_type' => Page::class]);
    }

    public function test_editor_can_publish_and_unpublish_a_page(): void
    {
        $page = Page::create([
            'slug' => 'about-us',
            'title' => ['en' => 'About Us', 'sw' => 'Kuhusu Sisi'],
            'status' => 'draft',
        ]);

        $this->actingAs($this->editor())->post("/admin/pages/{$page->id}/publish")->assertRedirect();
        $this->assertSame('published', $page->fresh()->status);
        $this->assertNotNull($page->fresh()->published_at);

        $this->actingAs($this->editor())->post("/admin/pages/{$page->id}/publish")->assertRedirect();
        $this->assertSame('draft', $page->fresh()->status);
    }

    public function test_auditor_cannot_update_page_content(): void
    {
        $page = Page::create([
            'slug' => 'locked-page',
            'title' => ['en' => 'Locked page', 'sw' => 'Ukurasa'],
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->actingAs($this->auditor())->put("/admin/pages/{$page->id}", [
            'title' => ['en' => 'Changed', 'sw' => 'Imebadilishwa'],
            'status' => 'published',
        ])->assertForbidden();

        $this->assertSame('Locked page', $page->fresh()->t('title'));
    }

    public function test_section_content_is_sanitised_and_unknown_fields_are_dropped(): void
    {
        $page = Page::create([
            'slug' => 'sanitised',
            'title' => ['en' => 'Sanitised', 'sw' => 'Salama'],
            'status' => 'draft',
        ]);

        $this->actingAs($this->editor())->post("/admin/pages/{$page->id}/sections", [
            'type' => 'rich_text',
            'content' => [
                'heading' => ['en' => '<script>alert(1)</script>Heading', 'sw' => 'Kichwa'],
                'body' => ['en' => '<p>Safe</p><script>alert(2)</script>', 'sw' => '<p>Salama</p>'],
                'unexpected' => 'drop me',
            ],
            'settings' => ['background' => 'invalid-option'],
        ])->assertRedirect();

        $section = $page->sections()->firstOrFail();

        $this->assertStringNotContainsString('<script>', $section->content['heading']['en']);
        $this->assertArrayNotHasKey('unexpected', $section->content);
        $this->assertSame('none', $section->settings['background']);
    }

    public function test_settings_update_is_audited(): void
    {
        $director = User::query()->where('email', 'director@greenbreath.org')->firstOrFail();

        $this->actingAs($director)->put('/admin/settings', [
            'site_name' => 'GREEN BREATH Tanzania',
            'newsletter_enabled' => true,
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('audit_logs', ['action' => 'settings.updated']);
        $this->assertSame('GREEN BREATH Tanzania', Setting::get('site_name'));
    }
}
