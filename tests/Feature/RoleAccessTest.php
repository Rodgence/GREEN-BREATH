<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    protected function user(string $email): User
    {
        return User::query()->where('email', $email)->firstOrFail();
    }

    public function test_guests_cannot_access_administration(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/donations')->assertRedirect('/login');
    }

    public function test_finance_officer_can_access_donations_but_not_user_management(): void
    {
        $finance = $this->user('finance@greenbreath.org');

        $this->actingAs($finance)->get('/admin/donations')->assertOk();
        $this->actingAs($finance)->get('/admin/reports')->assertOk();
        $this->actingAs($finance)->get('/admin/users')->assertForbidden();
    }

    public function test_content_editor_can_access_pages_but_not_donations(): void
    {
        $editor = $this->user('editor@greenbreath.org');

        $this->actingAs($editor)->get('/admin/pages')->assertOk();
        $this->actingAs($editor)->get('/admin/media')->assertOk();
        $this->actingAs($editor)->get('/admin/donations')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
    }

    public function test_auditor_has_read_only_access(): void
    {
        $auditor = $this->user('auditor@greenbreath.org');

        $this->actingAs($auditor)->get('/admin/donations')->assertOk();
        $this->actingAs($auditor)->get('/admin/audit')->assertOk();
        $this->actingAs($auditor)->get('/admin/pages')->assertOk();
        $this->actingAs($auditor)->get('/admin/settings')->assertOk();
        $this->actingAs($auditor)->put('/admin/settings', ['site_name' => 'Hacked'])->assertForbidden();
    }

    public function test_super_administrator_can_access_all_modules(): void
    {
        $director = $this->user('director@greenbreath.org');

        foreach (['/admin', '/admin/pages', '/admin/donations', '/admin/users', '/admin/roles', '/admin/settings', '/admin/audit', '/admin/reports'] as $path) {
            $this->actingAs($director)->get($path)->assertOk();
        }
    }

    public function test_inactive_users_are_logged_out(): void
    {
        $user = User::factory()->create(['is_active' => false]);

        $this->actingAs($user)->get('/admin')->assertRedirect('/login');
        $this->assertGuest();
    }
}
