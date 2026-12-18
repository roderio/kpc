<?php

namespace Database\Factories;

use App\Models\Athlete;
use App\Models\Sport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Athlete>
 */
class AthleteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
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
            'photo' => null,
        ];
    }
}
