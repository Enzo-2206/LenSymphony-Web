<?php

namespace Database\Factories;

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
            'track_name' => 'Piste ' . fake()->numberBetween(1, 10),
            'arrangement_id' => \App\Models\Arrangement::factory(),
            'instrument_id' => \App\Models\Instrument::factory(),
        ];
    }
}
