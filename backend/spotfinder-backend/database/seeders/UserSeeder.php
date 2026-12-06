<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Akun demo. Kredensial hanya untuk pengembangan lokal — lihat docs/Setup_Guide_Windows.md.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@spotfinder.test'],
            [
                'name' => 'Admin SpotFinder',
                'password' => Hash::make('admin12345'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        $users = [
            ['name' => 'Rani', 'email' => 'rani@example.test'],
            ['name' => 'Budi', 'email' => 'budi@example.test'],
            ['name' => 'Sinta', 'email' => 'sinta@example.test'],
            ['name' => 'Dimas', 'email' => 'dimas@example.test'],
            ['name' => 'Yuni', 'email' => 'yuni@example.test'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user + [
                    'password' => Hash::make('password123'),
                    'role' => User::ROLE_USER,
                ]
            );
        }
    }
}
