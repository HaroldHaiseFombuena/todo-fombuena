<?php

namespace Database\Factories;

use App\Models\Todo;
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
            'title' => fake()->sentence(),
            'priority' => fake()->randomElement(['normal', 'medium', 'high']),
            'status' => fake()->randomElement(['pending', 'completed']),
            'due_date' => fake()->optional(0.8)->dateTimeBetween('now', '+1 month'),
            'project' => fake()->randomElement(['QuestBoard', 'Design System', 'Vapor API', 'Personal']),
            'tags' => fake()->randomElements(['Feature', 'Bug', 'Refactor', 'Marketing', 'Core'], 2),
        ];
    }
}
