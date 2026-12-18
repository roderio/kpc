<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sport>
 */
class SportFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->word();

        return [
            'name' => [
                'en' => ucfirst($name),
                'ar' => '',
                'ckb' => '',
            ],
            'slug' => fake()->unique()->slug(),
        ];
    }
}
