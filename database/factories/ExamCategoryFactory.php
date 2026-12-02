<?php

namespace Database\Factories;

use App\Models\ExamCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExamCategory>
 */
class ExamCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $passingGrade = $this->faker->numberBetween(50, 150);

        return [
            'code' => strtoupper($this->faker->unique()->lexify('???')),
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->sentence(),
            'passing_grade' => $passingGrade,
            'max_score' => $passingGrade + $this->faker->numberBetween(20, 100),
            'question_count' => $this->faker->numberBetween(20, 50),
            'is_active' => true,
            'sort_order' => $this->faker->numberBetween(1, 10),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
