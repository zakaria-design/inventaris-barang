<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Akun Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456789'),
            'role' => 'admin',
        ]);

        // Akun Staff
        User::create([
            'name' => 'Akun Staff',
            'email' => 'staff@gmail.com',
            'password' => Hash::make('123456789'),
            'role' => 'staff',
        ]);
    }
}