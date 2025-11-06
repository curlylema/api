<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
             'title' => $this->faker->sentence(3), // Генерирует 3 слова для заголовка
            'description' => $this->faker->paragraph(2), // Генерирует 2 предложения для описания
            'status' => $this->faker->randomElement(['pending', 'in-progress', 'completed']), // Случайный статус
        ];
    }
}
