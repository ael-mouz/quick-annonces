<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\UsersSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\CitySeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        // Both apps can share one database: only seed it once.
        if (\App\Models\User::query()->exists()) {
            $this->command?->info('Database already seeded, skipping.');

            return;
        }

        $this->call([
            UsersSeeder::class,
            CitySeeder::class,
            CategorySeeder::class,
            AnnouncementSeeder::class,
        ]);
    }
}
