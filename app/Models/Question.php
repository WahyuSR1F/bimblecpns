<?php

namespace App\Models;

use Database\Factories\QuestionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Question extends Model
{
    /** @use HasFactory<QuestionFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'text',
        'category',
        'subtopic',
        'difficulty',
        'weight',
        'answer_key',
        'explanation',
        'status',
        'allowed_plans',
        'options',
    ];

    /**
     * @return array<string, string|array<int, mixed>>
     */
    protected function casts(): array
    {
        return [
            'category' => 'string',
            'subtopic' => 'string',
            'difficulty' => 'string',
            'weight' => 'integer',
            'answer_key' => 'string',
            'explanation' => 'string',
            'status' => 'string',
            'allowed_plans' => 'array',
            'options' => 'array',
        ];
    }

    /**
     * @return array<string>
     */
    public static function categories(): array
    {
        return ['TWK', 'TIU', 'TKP'];
    }

    /**
     * @return array<string>
     */
    public static function difficulties(): array
    {
        return ['mudah', 'sedang', 'sulit', 'hots'];
    }

    /**
     * @return array<string>
     */
    public static function statuses(): array
    {
        return ['active', 'pending', 'review', 'archived'];
    }

    /**
     * @return list<string>
     */
    public static function planSlugs(): array
    {
        return ['free', 'bronze', 'silver', 'gold'];
    }

    public function optionsForGate(): array
    {
        return $this->options ?? [];
    }

    /**
     * @return BelongsToMany<QuestionPacket, $this>
     */
    public function packets(): BelongsToMany
    {
        return $this->belongsToMany(QuestionPacket::class)
            ->withPivot('sort_order')
            ->withTimestamps();
    }
}
