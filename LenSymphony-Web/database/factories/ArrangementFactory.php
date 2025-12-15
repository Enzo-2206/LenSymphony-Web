<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Arrangement>
 */
class ArrangementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Arrangement ' . fake()->word(),
            'description' => fake()->paragraph(),
            'audio_file' => 'audio/demo.wav', // Fichier fictif
            'partition_id' => \App\Models\Partition::factory(),
            'user_id' => \App\Models\User::factory(),
        ];
    }
}
