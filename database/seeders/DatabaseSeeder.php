<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            UserSeeder::class, // Users first
            CategorySeeder::class,
            TagSeeder::class,
            BadgeSeeder::class,
            ThreadSeeder::class, // Threads depend on Users and Categories
        ]);

        User::firstOrCreate(
            ['email' => 'test@example.com'], 
            [
                'name' => 'Test User',
                'password' => bcrypt('password'), 
                'email_verified_at' => now(),
            ]
        );
    }
}