<?php

namespace Database\Factories;

use App\Models\QuestionPacket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuestionPacket>
 */
class QuestionPacketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('PKT-####')),
            'name' => 'Paket '.fake()->words(3, true),
            'description' => fake()->sentence(),
            'status' => fake()->randomElement(QuestionPacket::statuses()),
            'duration_minutes' => fake()->randomElement([90, 100, 110]),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => ['status' => 'draft']);
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes): array => ['status' => 'published']);
    }
}
