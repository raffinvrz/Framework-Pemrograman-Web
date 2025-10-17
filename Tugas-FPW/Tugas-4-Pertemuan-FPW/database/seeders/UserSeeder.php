<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate([
            'email' => 'admin@example.com',
        ],[
            'name' => 'Admin User',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Owner
        User::updateOrCreate([
            'email' => 'owner@example.com',
        ],[
            'name' => 'Owner User',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        // User biasa
        User::updateOrCreate([
            'email' => 'user@example.com',
        ],[
            'name' => 'Normal User',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }
}
