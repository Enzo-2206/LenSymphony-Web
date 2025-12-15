<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Partition>
 */
class PartitionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->text(50),
            'composer' => fake()->text(50),
            'description' => fake()->text(),
            'genre' => fake()->randomElement(['Classique', 'Jazz', 'Rock', 'Pop', 'Metal']),
            'musicxml_file' => fake()->text(255),
            'user_id' => \App\Models\User::factory(),
        ];
    }
}
