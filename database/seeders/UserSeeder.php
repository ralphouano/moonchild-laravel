<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update admin user
        User::updateOrCreate(
            ['email' => 'admin@moonchild.com'],
            [
                'password' => Hash::make('admin123'),
                'first_name' => 'Admin',
                'last_name' => 'User',
                'role' => 'admin',
                'is_verified' => true,
                'email_verified_at' => now(),
                'country' => 'Philippines',
                'state' => 'Metro Manila',
                'city' => 'Manila',
                'address' => '123 Admin Street',
                'phone_number' => '+639123456789',
                'postal_code' => '1000',
            ]
        );

        // Create or update regular user
        User::updateOrCreate(
            ['email' => 'customer@moonchild.com'],
            [
                'password' => Hash::make('password'),
                'first_name' => 'John',
                'last_name' => 'Doe',
                'role' => 'customer',
                'is_verified' => true,
                'email_verified_at' => now(),
                'country' => 'Philippines',
                'state' => 'Metro Manila',
                'city' => 'Quezon City',
                'address' => '456 Customer Avenue',
                'phone_number' => '+639987654321',
                'postal_code' => '1100',
            ]
        );
    }
}
