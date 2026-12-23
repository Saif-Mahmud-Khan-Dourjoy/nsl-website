<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the admin user (from .env) and the home page content from design/assets and design/tokens.md.
     * Every seeder skips records that already exist, so it is safe to run again.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            ProductSeeder::class,
            ClientSeeder::class,
            TestimonialSeeder::class,
            FaqSeeder::class,
            TechStackSeeder::class,
        ]);
    }
}
