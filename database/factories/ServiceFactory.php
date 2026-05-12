<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $services = [
            'Classic Shave',
            'Beard Trim',
            'Haircut',
            'Hot Towel Shave',
            'Haircut + Beard Trim',
            'Full Service',
            'Mustache Trim',
            'Eyebrow Trim',
        ];

        return [
            'name' => fake()->randomElement($services),
            'description' => fake()->optional()->sentence(),
            'price' => fake()->randomFloat(2, 10, 100),
            'duration_minutes' => fake()->randomElement([15, 30, 45, 60]),
            'is_active' => true,
        ];
    }
}
