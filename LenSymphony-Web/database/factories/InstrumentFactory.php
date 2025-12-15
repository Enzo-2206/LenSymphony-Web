<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Instrument>
 */
class InstrumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $instruments = ['Piano', 'Violon', 'Guitare', 'Flûte', 'Batterie', 'Saxophone', 'Trompette', 'Basse', 'Harpe', 'Clarinette'];
        return [
            'nom' => fake()->unique()->randomElement($instruments),
        ];
    }
}
