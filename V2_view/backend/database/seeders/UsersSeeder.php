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

        // Demo sellers so the listings look like a real marketplace.
        $sellers = [
            ['yassine.benali', 'Yassine', 'Benali', '0661234587', 'Homme'],
            ['salma.idrissi', 'Salma', 'Idrissi', '0672458193', 'Femme'],
            ['omar.elfassi', 'Omar', 'El Fassi', '0654789012', 'Homme'],
            ['nadia.tazi', 'Nadia', 'Tazi', '0698123456', 'Femme'],
            ['karim.amrani', 'Karim', 'Amrani', '0623987451', 'Homme'],
            ['imane.berrada', 'Imane', 'Berrada', '0645321789', 'Femme'],
        ];

        foreach ($sellers as [$username, $first, $last, $phone, $gender]) {
            $users[] = [
                'username' => $username,
                'first_name' => $first,
                'last_name' => $last,
                'email' => $username . '@example.com',
                'password' => env('DEMO_USER_PASSWORD', 'user'),
                'phone' => $phone,
                'gender' => $gender,
                'role' => 'user',
            ];
        }

        foreach ($users as $user) {
            User::updateOrCreate(['username' => $user['username']], $user);
        }
    }
}
