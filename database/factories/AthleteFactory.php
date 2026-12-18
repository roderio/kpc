<?php

namespace Database\Factories;

use App\Models\Sport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Athlete>
 */
class AthleteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'sport_id' => Sport::factory(),
            'name' => [
                'en' => fake()->name(),
                'ar' => '',
                'ckb' => '',
            ],
            'bio' => [
                'en' => fake()->paragraph(),
                'ar' => '',
                'ckb' => '',
            ],
            'image' => null,
        ];
    }
}
