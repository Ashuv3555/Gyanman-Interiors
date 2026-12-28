<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SiteSettingsSeeder::class,
            PageSeeder::class,
            NavigationSeeder::class,
            ServiceSeeder::class,
            ProjectSeeder::class,
            ProcessPhaseSeeder::class,
            PackageSeeder::class,
            FaqSeeder::class,
            TestimonialSeeder::class,
        ]);
    }
}
