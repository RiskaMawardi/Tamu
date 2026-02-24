<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create receptionist user
        User::create([
            'name' => 'admin',
            'username' => 'adminIT',
            // 'email' => 'receptionist@example.com',
            'password' => Hash::make('adminIT@2024'), // replace 'password' with a more secure password
            'role' => true, // true indicates receptionist
        ]);

        // Create security user
        User::create([
            'name' => 'Security User',
            'username' => 'security',
            // 'email' => 'security@example.com',
            'password' => Hash::make('security'), // replace 'password' with a more secure password
            'role' => false, // false indicates security
        ]);

    }
}
