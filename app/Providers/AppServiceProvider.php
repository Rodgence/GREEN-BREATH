<?php

namespace App\Providers;

use App\Models\Menu;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Carbon::setLocale(config('app.locale', 'en'));

        Gate::before(function (User $user, string $ability) {
            return $user->isSuperAdmin() ? true : null;
        });

        $this->shareMenuHelper();
    }

    protected function shareMenuHelper(): void
    {
        //
    }

    public static function menuTree(?string $key = 'main'): array
    {
        try {
            $menu = Menu::query()->where('key', $key)->with(['items.children'])->first();

            if (! $menu) {
                return [];
            }

            return $menu->items
                ->where('is_visible', true)
                ->map(fn ($item) => [
                    'label' => $item->t('label'),
                    'href' => $item->href(),
                    'target' => $item->target,
                    'children' => $item->children->where('is_visible', true)->map(fn ($child) => [
                        'label' => $child->t('label'),
                        'href' => $child->href(),
                        'target' => $child->target,
                    ])->values()->all(),
                ])->values()->all();
        } catch (Throwable) {
            return [];
        }
    }

    public static function publicSettings(): array
    {
        try {
            return [
                'name' => Setting::get('site_name', 'GREEN BREATH'),
                'tagline' => Setting::get('site_tagline', 'Restoring the Land. Renewing Livelihoods.'),
                'registration' => Setting::get('registration_number', '00NGO/R/10323'),
                'logo' => Setting::get('logo'),
                'favicon' => Setting::get('favicon'),
                'primary_color' => Setting::get('primary_color', '#0B3D2E'),
                'accent_color' => Setting::get('accent_color', '#2F9E44'),
                'email' => Setting::get('contact_email', 'director@greenbreath.org'),
                'phone' => Setting::get('contact_phone'),
                'address' => Setting::get('contact_address', 'Mbezi Juu, Kinondoni, Dar es Salaam, Tanzania'),
                'map_embed' => Setting::get('map_embed'),
                'office_hours' => Setting::get('office_hours'),
                'social' => [
                    'facebook' => Setting::get('social_facebook'),
                    'x' => Setting::get('social_x'),
                    'instagram' => Setting::get('social_instagram'),
                    'linkedin' => Setting::get('social_linkedin'),
                    'youtube' => Setting::get('social_youtube'),
                ],
                'footer_about' => Setting::get('footer_about'),
                'copyright' => Setting::get('copyright'),
                'default_seo_title' => Setting::get('seo_default_title'),
                'default_seo_description' => Setting::get('seo_default_description'),
                'newsletter_enabled' => (bool) Setting::get('newsletter_enabled', true),
                'maintenance_mode' => (bool) Setting::get('maintenance_mode', false),
            ];
        } catch (Throwable) {
            return [
                'name' => 'GREEN BREATH',
                'tagline' => 'Restoring the Land. Renewing Livelihoods.',
                'email' => 'director@greenbreath.org',
                'address' => 'Mbezi Juu, Kinondoni, Dar es Salaam, Tanzania',
                'social' => [],
            ];
        }
    }
}
