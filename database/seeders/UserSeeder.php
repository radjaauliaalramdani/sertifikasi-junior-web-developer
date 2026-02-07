<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin Account
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Account',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // User Account
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User Account',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );
    }
}
