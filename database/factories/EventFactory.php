<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => [
                'en' => fake()->sentence(3),
                'ar' => '',
                'ckb' => '',
            ],
            'location' => [
                'en' => fake()->city(),
                'ar' => '',
                'ckb' => '',
            ],
            'starts_at' => fake()->dateTimeBetween('now', '+1 year'),
        ];
    }
}
