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
        // Both apps can share one database. Users and demo ads are safe to
        // re-run; cities and categories are only created on a fresh database.
        $fresh = !\App\Models\User::query()->exists();

        $this->call(UsersSeeder::class);

        if ($fresh) {
            $this->call([CitySeeder::class, CategorySeeder::class]);
        }

        $this->call(AnnouncementSeeder::class);
    }
}
