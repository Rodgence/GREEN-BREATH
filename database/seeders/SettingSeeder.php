<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'GREEN BREATH', 'group' => 'general', 'type' => 'text'],
            ['key' => 'site_tagline', 'value' => 'Restoring the Land. Renewing Livelihoods.', 'group' => 'general', 'type' => 'text'],
            ['key' => 'registration_number', 'value' => '00NGO/R/10323', 'group' => 'general', 'type' => 'text'],
            ['key' => 'logo', 'value' => null, 'group' => 'general', 'type' => 'media'],
            ['key' => 'favicon', 'value' => null, 'group' => 'general', 'type' => 'media'],
            ['key' => 'primary_color', 'value' => '#0B3D2E', 'group' => 'general', 'type' => 'text'],
            ['key' => 'accent_color', 'value' => '#2F9E44', 'group' => 'general', 'type' => 'text'],

            ['key' => 'contact_email', 'value' => 'director@greenbreath.org', 'group' => 'contact', 'type' => 'email'],
            ['key' => 'contact_phone', 'value' => '+255 767 956 450', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'contact_address', 'value' => 'Mbezi Juu, Kinondoni, Dar es Salaam, Tanzania', 'group' => 'contact', 'type' => 'textarea'],
            ['key' => 'office_hours', 'value' => 'Monday to Friday, 08:00 - 17:00 EAT', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'map_embed', 'value' => 'https://www.openstreetmap.org/export/embed.html?bbox=39.15%2C-6.78%2C39.30%2C-6.66&layer=mapnik&marker=-6.72%2C39.23', 'group' => 'contact', 'type' => 'textarea'],

            ['key' => 'social_facebook', 'value' => 'https://facebook.com', 'group' => 'social', 'type' => 'url'],
            ['key' => 'social_x', 'value' => 'https://x.com', 'group' => 'social', 'type' => 'url'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com', 'group' => 'social', 'type' => 'url'],
            ['key' => 'social_linkedin', 'value' => 'https://linkedin.com', 'group' => 'social', 'type' => 'url'],
            ['key' => 'social_youtube', 'value' => null, 'group' => 'social', 'type' => 'url'],

            ['key' => 'footer_about', 'value' => 'GREEN BREATH is a Tanzanian environmental NGO restoring degraded and overlooked landscapes while improving the livelihoods of the communities that depend on them.', 'group' => 'footer', 'type' => 'textarea'],
            ['key' => 'copyright', 'value' => '© '.date('Y').' GREEN BREATH. All rights reserved.', 'group' => 'footer', 'type' => 'text'],

            ['key' => 'seo_default_title', 'value' => 'GREEN BREATH - Restoring the Land. Renewing Livelihoods.', 'group' => 'seo', 'type' => 'text'],
            ['key' => 'seo_default_description', 'value' => 'GREEN BREATH restores degraded and overlooked landscapes in Tanzania - abandoned mining sites, quarries, borrow pits, dumpsites and damaged riverbanks - while renewing community livelihoods.', 'group' => 'seo', 'type' => 'textarea'],

            ['key' => 'newsletter_enabled', 'value' => true, 'group' => 'site', 'type' => 'checkbox'],
            ['key' => 'maintenance_mode', 'value' => false, 'group' => 'site', 'type' => 'checkbox'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => ['value' => $setting['value']], 'group' => $setting['group'], 'type' => $setting['type']],
            );
        }
    }
}
