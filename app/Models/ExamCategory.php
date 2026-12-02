<?php

namespace App\Models;

use Database\Factories\ExamCategoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamCategory extends Model
{
    /** @use HasFactory<ExamCategoryFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'name',
        'description',
        'passing_grade',
        'max_score',
        'question_count',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'passing_grade' => 'integer',
            'max_score' => 'integer',
            'question_count' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return HasMany<Question, $this>
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'category', 'code');
    }

    public function passingGradePercentage(): float
    {
        if ($this->max_score <= 0) {
            return 0.0;
        }

        return round(min(100, ($this->passing_grade / $this->max_score) * 100), 1);
    }

    public function statusLabel(): string
    {
        return $this->is_active ? 'Aktif' : 'Nonaktif';
    }

    /**
     * @param  Builder<ExamCategory>  $query
     * @return Builder<ExamCategory>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<ExamCategory>  $query
     * @return Builder<ExamCategory>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('code');
    }
}
