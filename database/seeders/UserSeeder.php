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
        User::create([
            'name' => 'Admin Rental',
            'email' => 'admin@rentalps.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // User
        User::create([
            'name' => 'Muhammad Umar',
            'email' => 'umar@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Hafizh',
            'email' => 'hafizh@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}