<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            SettingSeeder::class,
            MediaSeeder::class,
            MenuSeeder::class,
            ProgrammeSeeder::class,
            ProjectSeeder::class,
            CampaignSeeder::class,
            PageSeeder::class,
            ContentSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
