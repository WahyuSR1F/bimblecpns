<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startsAt = fake()->dateTimeBetween('-1 week', '+2 months');
        $quota = fake()->numberBetween(500, 5000);

        return [
            'title' => 'Tryout Akbar '.fake()->words(4, true),
            'slug' => fake()->unique()->slug(6),
            'category' => fake()->randomElement(array_keys(Event::categories())),
            'access' => fake()->randomElement(array_keys(Event::accesses())),
            'status' => fake()->randomElement(array_keys(Event::statuses())),
            'batch' => 'Batch '.fake()->numberBetween(1, 10),
            'description' => fake()->sentence(12),
            'prize' => fake()->randomElement(['Beasiswa Rp 15 Juta + VIP', 'Medali & Voucher Bimbel', 'Plakat & Rekomendasi']),
            'starts_at' => $startsAt,
            'ends_at' => (clone $startsAt)->modify('+6 hours'),
            'registration_deadline' => fake()->dateTimeBetween('now', '+1 month'),
            'quota' => $quota,
            'participants_count' => fake()->numberBetween(0, $quota),
            'highest_score' => fake()->numberBetween(300, 500),
            'question_count' => 110,
            'duration_minutes' => 100,
            'auto_proctoring' => fake()->boolean(80),
        ];
    }
}
