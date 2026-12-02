<?php

namespace App\Models;

use Database\Factories\ExamAttemptFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamAttempt extends Model
{
    /** @use HasFactory<ExamAttemptFactory> */
    use HasFactory;

    /**
     * Passing grade resmi SKD per subtes.
     *
     * @var array{TWK: int, TIU: int, TKP: int}
     */
    public const PASSING_GRADES = [
        'TWK' => 65,
        'TIU' => 80,
        'TKP' => 166,
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'question_packet_id',
        'title',
        'package_code',
        'total_questions',
        'answered_questions',
        'correct_answers',
        'twk_score',
        'tiu_score',
        'tkp_score',
        'twk_max',
        'tiu_max',
        'tkp_max',
        'twk_correct',
        'tiu_correct',
        'tkp_correct',
        'twk_total',
        'tiu_total',
        'tkp_total',
        'duration_seconds',
        'answers',
        'completed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_questions' => 'integer',
            'answered_questions' => 'integer',
            'correct_answers' => 'integer',
            'twk_score' => 'integer',
            'tiu_score' => 'integer',
            'tkp_score' => 'integer',
            'twk_max' => 'integer',
            'tiu_max' => 'integer',
            'tkp_max' => 'integer',
            'twk_correct' => 'integer',
            'tiu_correct' => 'integer',
            'tkp_correct' => 'integer',
            'twk_total' => 'integer',
            'tiu_total' => 'integer',
            'tkp_total' => 'integer',
            'duration_seconds' => 'integer',
            'answers' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<QuestionPacket, $this>
     */
    public function packet(): BelongsTo
    {
        return $this->belongsTo(QuestionPacket::class, 'question_packet_id');
    }

    public function totalScore(): int
    {
        return $this->twk_score + $this->tiu_score + $this->tkp_score;
    }

    public function maxScore(): int
    {
        return $this->twk_max + $this->tiu_max + $this->tkp_max;
    }

    public function scoreFor(string $category): int
    {
        return (int) ($this->{strtolower($category).'_score'} ?? 0);
    }

    public function maxFor(string $category): int
    {
        return (int) ($this->{strtolower($category).'_max'} ?? 0);
    }

    public function correctFor(string $category): int
    {
        return (int) ($this->{strtolower($category).'_correct'} ?? 0);
    }

    public function totalFor(string $category): int
    {
        return (int) ($this->{strtolower($category).'_total'} ?? 0);
    }

    public function passes(string $category): bool
    {
        return $this->scoreFor($category) >= self::PASSING_GRADES[$category];
    }

    public function isPassed(): bool
    {
        foreach (array_keys(self::PASSING_GRADES) as $category) {
            if (! $this->passes($category)) {
                return false;
            }
        }

        return true;
    }

    public function accuracy(): float
    {
        if ($this->total_questions === 0) {
            return 0.0;
        }

        return round(($this->correct_answers / $this->total_questions) * 100, 1);
    }

    public function durationMinutes(): int
    {
        return (int) round($this->duration_seconds / 60);
    }
}
