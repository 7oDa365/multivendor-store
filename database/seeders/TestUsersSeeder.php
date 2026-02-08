<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            ['name' => 'Test User', 'password' => Hash::make('password123')]
        );

        User::updateOrCreate(
            ['email' => 'admin_test@example.com'],
            ['name' => 'Admin User', 'password' => Hash::make('adminpass123'), 'is_admin' => true]
        );
    }
}
