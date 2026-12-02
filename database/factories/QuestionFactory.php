<?php

namespace Database\Factories;

use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('???-###')),
            'text' => fake()->sentence(12),
            'category' => fake()->randomElement(Question::categories()),
            'subtopic' => fake()->words(2, true),
            'difficulty' => fake()->randomElement(Question::difficulties()),
            'weight' => fake()->numberBetween(1, 5),
            'answer_key' => fake()->randomElement(['A', 'B', 'C', 'D', 'E']),
            'explanation' => fake()->sentence(10),
            'status' => 'active',
            'allowed_plans' => ['free', 'bronze', 'silver', 'gold'],
            'options' => [
                'A' => fake()->sentence(4),
                'B' => fake()->sentence(4),
                'C' => fake()->sentence(4),
                'D' => fake()->sentence(4),
                'E' => fake()->sentence(4),
            ],
        ];
    }
}
