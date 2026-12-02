<?php

namespace Database\Factories;

use App\Models\Participant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Participant>
 */
class ParticipantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $twk = fake()->numberBetween(55, 130);
        $tiu = fake()->numberBetween(60, 160);
        $tkp = fake()->numberBetween(140, 200);

        return [
            'nik' => fake()->unique()->numerify('################'),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('08##########'),
            'package_id' => null,
            'tier' => fake()->randomElement(['gold', 'silver', 'bronze', 'trial']),
            'active_until' => fake()->dateTimeBetween('now', '+1 year'),
            'target_agency' => fake()->randomElement(['Kemenkumham RI', 'Kejaksaan RI', 'BKN Pusat', 'Pemprov DKI Jakarta', 'Kementerian Keuangan']),
            'target_position' => fake()->randomElement(['Analis Keimigrasian Ahli Pertama', 'Ahli Pertama - Jaksa', 'Pranata Komputer Ahli Pertama', 'Perencana Ahli Pertama']),
            'twk_score' => $twk,
            'tiu_score' => $tiu,
            'tkp_score' => $tkp,
            'tryout_count' => fake()->numberBetween(0, 25),
            'status' => 'active',
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes): array => ['status' => 'active']);
    }

    public function suspended(): static
    {
        return $this->state(fn (array $attributes): array => ['status' => 'suspended']);
    }

    public function gold(): static
    {
        return $this->state(fn (array $attributes): array => ['tier' => 'gold']);
    }
}
