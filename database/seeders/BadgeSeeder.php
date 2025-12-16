<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $badges = [
            ['name' => 'First Vote', 'description' => 'Received your first upvote', 'icon' => '👍', 'color' => 'blue'],
            ['name' => 'Popular', 'description' => 'Reached 100 reputation points', 'icon' => '⭐', 'color' => 'yellow'],
            ['name' => 'Expert', 'description' => 'Reached 500 reputation points', 'icon' => '🎓', 'color' => 'purple'],
            ['name' => 'Legend', 'description' => 'Reached 1000 reputation points', 'icon' => '👑', 'color' => 'gold'],
            ['name' => 'Thread Master', 'description' => 'Created 50 threads', 'icon' => '📝', 'color' => 'green'],
            ['name' => 'Contributor', 'description' => 'Made 100 posts', 'icon' => '💬', 'color' => 'indigo'],
        ];

        foreach ($badges as $badge) {
            Badge::create($badge);
        }
    }
}
