<?php

namespace Database\Factories;

use App\Models\Partition;
use App\Models\User;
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
            'name' => 'Arrangement ' . fake()->text(50),
            'description' => fake()->text(),
            'audio_file' => fake()->text(255),
            'partition_id' => Partition::factory(),
            'user_id' => User::factory(),
        ];
    }
}
