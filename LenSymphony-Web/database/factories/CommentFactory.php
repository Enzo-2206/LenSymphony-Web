<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'content' => fake()->text(150),
            'rating' => fake()->numberBetween(1, 5),
            'user_id' => \App\Models\User::factory(),
            'arrangement_id' => \App\Models\Arrangement::factory(),
        ];
    }
}
