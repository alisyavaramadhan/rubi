<?php

namespace Database\Seeders;

use App\Models\Thread;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ThreadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if we have users and categories to link to
        if (User::count() == 0 || Category::count() == 0) {
            return;
        }

        $users = User::all();
        $categories = Category::all();
        $tags = Tag::all();

        // Create 20 threads
        $threads = Thread::factory(20)->make()->each(function ($thread) use ($users, $categories, $tags) {
            $thread->user_id = $users->random()->id;
            $thread->category_id = $categories->random()->id;
            $thread->save();

            // Attach random tags (0 to 3 tags)
            if ($tags->count() > 0) {
                $thread->tags()->attach($tags->random(rand(0, 3))->pluck('id')->toArray());
            }
            
            // Create random posts for this thread
            $numPosts = rand(0, 10);
            Post::factory($numPosts)->make()->each(function ($post) use ($thread, $users) {
                $post->thread_id = $thread->id;
                $post->user_id = $users->random()->id;
                $post->save();
            });
        });
    }
}
