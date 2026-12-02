<?php

namespace Database\Factories;

use App\Models\ExamAttempt;
use App\Models\QuestionPacket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExamAttempt>
 */
class ExamAttemptFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $twkTotal = 30;
        $tiuTotal = 35;
        $tkpTotal = 45;
        $twkCorrect = fake()->numberBetween(0, $twkTotal);
        $tiuCorrect = fake()->numberBetween(0, $tiuTotal);
        $tkpCorrect = fake()->numberBetween(0, $tkpTotal);

        return [
            'user_id' => User::factory(),
            'question_packet_id' => null,
            'title' => 'Tryout Mandiri SKD '.fake()->numberBetween(1, 9),
            'package_code' => QuestionPacket::factory()->make()->code,
            'total_questions' => $twkTotal + $tiuTotal + $tkpTotal,
            'answered_questions' => fake()->numberBetween(0, 110),
            'correct_answers' => $twkCorrect + $tiuCorrect + $tkpCorrect,
            'twk_score' => $twkCorrect * 5,
            'tiu_score' => $tiuCorrect * 5,
            'tkp_score' => $tkpCorrect * 3,
            'twk_max' => $twkTotal * 5,
            'tiu_max' => $tiuTotal * 5,
            'tkp_max' => $tkpTotal * 5,
            'twk_correct' => $twkCorrect,
            'tiu_correct' => $tiuCorrect,
            'tkp_correct' => $tkpCorrect,
            'twk_total' => $twkTotal,
            'tiu_total' => $tiuTotal,
            'tkp_total' => $tkpTotal,
            'duration_seconds' => fake()->numberBetween(60 * 40, 60 * 100),
            'answers' => [],
            'completed_at' => fake()->dateTimeBetween('-2 months'),
        ];
    }
}
