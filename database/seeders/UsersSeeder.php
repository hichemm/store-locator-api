<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('admin123'),
                'store_id' => null,
        ]);
        $admin->assignRole('admin');


        // Manager
        $manager = User::firstOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Manager User',
                'password' => bcrypt('manager123'),
                'store_id' => 1, 
            ]
        );
        $manager->assignRole('manager');


        // User
        $user = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Simple User',
                'password' => bcrypt('user123'),
                'store_id' => 1,
            ]
        );
        $user->assignRole('user');
    }
}
