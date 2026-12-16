<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Todo>
 */
class TodoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
{
    return [
        'title'       => fake()->sentence(3),
        'description' => fake()->paragraph(),
        'state'       => fake()->randomElement(['pending', 'doing', 'done']),
        'priority'    => fake()->numberBetween(0, 2),
        'user_id'     => User::factory(),
    ];
}
}
