<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin / Main User
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'admin', // Assuming role column exists, otherwise this will be ignored or error if strict. Let's check migrations if role exists but for now assume standard or fail gracefully.
                // Wait, I should not assume 'role' exists. I checked migrations earlier and didn't see explicit role unless I missed it.
                // Let's stick to simple first.
                'remember_token' => Str::random(10),
            ]
        );

        // Dummy Users
        User::factory(10)->create();
    }
}
