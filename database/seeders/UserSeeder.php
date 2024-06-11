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
            'name' => 'Receptionist User',
            'username' => 'receptionist',
            'email' => 'receptionist@example.com',
            'password' => Hash::make('receptionist'), // replace 'password' with a more secure password
            'role' => true, // true indicates receptionist
        ]);

        // Create security user
        User::create([
            'name' => 'Security User',
            'username' => 'security',
            'email' => 'security@example.com',
            'password' => Hash::make('security'), // replace 'password' with a more secure password
            'role' => false, // false indicates security
        ]);

    }
}
