<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => [
                'en' => fake()->sentence(4),
                'ar' => '',
                'ckb' => '',
            ],
            'body' => [
                'en' => fake()->paragraphs(3, true),
                'ar' => '',
                'ckb' => '',
            ],
            'status' => 'published',
            'image' => null,
            'image_alt' => [
                'en' => '',
                'ar' => '',
                'ckb' => '',
            ],
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
