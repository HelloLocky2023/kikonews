<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the Kikonews content library.
     *
     * No default/test users are created here. An administrator must be created
     * explicitly with: php artisan kikonews:init-admin --email=... --password=...
     */
    public function run(): void
    {
        $this->call(KikonewsSeeder::class);
    }
}
