<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tour>
 */
class TourFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
{
    return [
        'name' => fake()->city() . ' Adventure',
        'description' => fake()->paragraph(3),
        'price' => fake()->numberBetween(100, 2000),
        'duration_days' => fake()->numberBetween(3, 14),
        'image' => 'https://source.unsplash.com/random/800x600/?travel,nature,' . fake()->numberBetween(1, 1000),
    ];
}
}
