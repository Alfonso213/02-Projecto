<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use App\Models\Thread;
use App\Models\Tag;
use App\Models\Comment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();

        Category::factory(5)
         ->has(
           Thread::factory(10)->has(Comment::factory(8))
         )
         ->create();
        
        Tag::factory(10)->create();
        $tags = Tag::all();

        Thread::all()->each(function ($thread) use ($tags) {
        $tagIds = $tags->random(
            rand(1,6)
        )
        ->pluck("id")
        ->toArray();

        $thread->tags()->attach($tagIds);
        });
    }
}
