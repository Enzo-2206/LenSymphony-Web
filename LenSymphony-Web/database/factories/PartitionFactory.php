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
            'title' => fake()->sentence(3),
            'composer' => fake()->name(),
            'description' => fake()->text(200),
            'genre' => fake()->randomElement(['Classique', 'Jazz', 'Rock', 'Pop', 'Metal']),
            'musicxml_file' => 'partitions/demo.xml', // Fichier fictif
            'user_id' => \App\Models\User::factory(), // Crée un user si non fourni
        ];
    }
}
