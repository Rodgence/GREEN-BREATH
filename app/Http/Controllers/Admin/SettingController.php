<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function index(): Response
    {
        $this->authorize('viewAny', Setting::class);

        return Inertia::render('admin/settings/index', [
            'groups' => $this->groups(),
            'values' => Setting::allGrouped(),
            'updateUrl' => route('admin.settings.update'),
            'canUpdate' => auth()->user()->can('settings.update'),
        ]);
    }

    public function update(Request $request)
    {
        $this->authorize('update', Setting::class);

        $fields = collect($this->groups())->flatMap(fn ($group) => $group['fields'])->keyBy('key');

        $rules = $fields->mapWithKeys(function ($field) {
            return [$field['key'] => match ($field['type']) {
                'checkbox' => ['boolean'],
                'email' => ['nullable', 'email', 'max:255'],
                'url' => ['nullable', 'url', 'max:500'],
                default => ['nullable', 'string', 'max:5000'],
            }];
        })->all();

        $validated = $request->validate($rules);
        $old = Setting::allGrouped();

        foreach ($validated as $key => $value) {
            $field = $fields->get($key);

            if (! $field) {
                continue;
            }

            Setting::put(
                $key,
                $field['type'] === 'checkbox' ? (bool) $value : $value,
                $field['group'],
                $field['type'],
            );
        }

        Cache::forget('settings');

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'settings.updated',
            'auditable_type' => Setting::class,
            'auditable_id' => 0,
            'description' => 'Website settings updated',
            'old_values' => $old,
            'new_values' => $validated,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        return back()->with('success', 'Website settings updated.');
    }

    protected function groups(): array
    {
        return [
            'general' => [
                'label' => 'Organisation & branding',
                'fields' => [
                    ['key' => 'site_name', 'label' => 'Organisation name', 'type' => 'text', 'group' => 'general'],
                    ['key' => 'site_tagline', 'label' => 'Tagline', 'type' => 'text', 'group' => 'general'],
                    ['key' => 'registration_number', 'label' => 'Registration number', 'type' => 'text', 'group' => 'general'],
                    ['key' => 'logo', 'label' => 'Logo', 'type' => 'media', 'group' => 'general'],
                    ['key' => 'favicon', 'label' => 'Favicon', 'type' => 'media', 'group' => 'general'],
                    ['key' => 'primary_color', 'label' => 'Primary colour', 'type' => 'text', 'group' => 'general'],
                    ['key' => 'accent_color', 'label' => 'Accent colour', 'type' => 'text', 'group' => 'general'],
                ],
            ],
            'contact' => [
                'label' => 'Contact information',
                'fields' => [
                    ['key' => 'contact_email', 'label' => 'Email address', 'type' => 'email', 'group' => 'contact'],
                    ['key' => 'contact_phone', 'label' => 'Phone number', 'type' => 'text', 'group' => 'contact'],
                    ['key' => 'contact_address', 'label' => 'Physical address', 'type' => 'textarea', 'group' => 'contact'],
                    ['key' => 'office_hours', 'label' => 'Office hours', 'type' => 'text', 'group' => 'contact'],
                    ['key' => 'map_embed', 'label' => 'Map embed URL (OpenStreetMap or Google Maps embed)', 'type' => 'textarea', 'group' => 'contact'],
                ],
            ],
            'social' => [
                'label' => 'Social media',
                'fields' => [
                    ['key' => 'social_facebook', 'label' => 'Facebook URL', 'type' => 'url', 'group' => 'social'],
                    ['key' => 'social_x', 'label' => 'X (Twitter) URL', 'type' => 'url', 'group' => 'social'],
                    ['key' => 'social_instagram', 'label' => 'Instagram URL', 'type' => 'url', 'group' => 'social'],
                    ['key' => 'social_linkedin', 'label' => 'LinkedIn URL', 'type' => 'url', 'group' => 'social'],
                    ['key' => 'social_youtube', 'label' => 'YouTube URL', 'type' => 'url', 'group' => 'social'],
                ],
            ],
            'footer' => [
                'label' => 'Footer & legal',
                'fields' => [
                    ['key' => 'footer_about', 'label' => 'Footer introduction', 'type' => 'textarea', 'group' => 'footer'],
                    ['key' => 'copyright', 'label' => 'Copyright line', 'type' => 'text', 'group' => 'footer'],
                ],
            ],
            'seo' => [
                'label' => 'SEO defaults',
                'fields' => [
                    ['key' => 'seo_default_title', 'label' => 'Default meta title', 'type' => 'text', 'group' => 'seo'],
                    ['key' => 'seo_default_description', 'label' => 'Default meta description', 'type' => 'textarea', 'group' => 'seo'],
                ],
            ],
            'site' => [
                'label' => 'Site configuration',
                'fields' => [
                    ['key' => 'newsletter_enabled', 'label' => 'Enable newsletter subscription', 'type' => 'checkbox', 'group' => 'site'],
                    ['key' => 'maintenance_mode', 'label' => 'Maintenance mode', 'type' => 'checkbox', 'group' => 'site'],
                ],
            ],
        ];
    }
}
