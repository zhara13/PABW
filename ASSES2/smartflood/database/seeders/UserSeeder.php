<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Import model User
use Illuminate\Support\Facades\Hash; // Import Hash untuk password

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin TrashPoint',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'), // Lebih standar Laravel
            'role' => 'admin', 
        ]);

        // User Umum
        User::create([
            'name' => 'User TrashPoint',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user', 
        ]);
    }
}