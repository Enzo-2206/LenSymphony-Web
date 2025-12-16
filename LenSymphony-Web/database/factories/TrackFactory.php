<?php

namespace Database\Factories;

use App\Models\Arrangement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Track>
 */
class TrackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'track_name' => fake()->word(),

            'arrangement_id' => Arrangement::factory(),
        ];
    }
}
