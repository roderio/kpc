<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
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
            'ends_at' => fake()->dateTimeBetween('+1 year', '+2 years'),
            'status' => 'upcoming',
        ];
    }
}
