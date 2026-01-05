<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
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
        // User::factory(10)->create();
        $categories = [
            'Technology',
            'Business',
            'Entertainment',
            'Sports',
            'Science',
            'Health'
        ];
        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
        // Category::factory()->count(5)->create();
        Post::factory()
            ->count(100)
            ->create();
    }
}
