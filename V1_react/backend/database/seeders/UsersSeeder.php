<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // Set ADMIN_PASSWORD / DEMO_USER_PASSWORD in production.
        $users = [
            [
                'username' => 'admin',
                'first_name' => 'Ahmad',
                'last_name' => 'Ali',
                'email' => 'admin@example.com',
                'password' => env('ADMIN_PASSWORD', 'admin'),
                'phone' => '0600000000',
                'gender' => 'Homme',
                'role' => 'admin',
            ],
            [
                'username' => 'user',
                'first_name' => 'Kamal',
                'last_name' => 'User',
                'email' => 'user@example.com',
                'password' => env('DEMO_USER_PASSWORD', 'user'),
                'phone' => '0500000000',
                'gender' => 'Homme',
                'role' => 'user',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['username' => $user['username']], $user);
        }
    }
}
