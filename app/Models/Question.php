<?php

namespace App\Models;

use Database\Factories\QuestionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    /** @use HasFactory<QuestionFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'question_packet_id',
        'sort_order',
        'text',
        'image',
        'category',
        'subtopic',
        'difficulty',
        'weight',
        'answer_key',
        'explanation',
        'status',
        'allowed_plans',
        'options',
        'option_scores',
    ];

    /**
     * @return array<string, string|array<int, mixed>>
     */
    protected function casts(): array
    {
        return [
            'category' => 'string',
            'sort_order' => 'integer',
            'subtopic' => 'string',
            'difficulty' => 'string',
            'weight' => 'integer',
            'answer_key' => 'string',
            'explanation' => 'string',
            'status' => 'string',
            'allowed_plans' => 'array',
            'options' => 'array',
            'option_scores' => 'array',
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

    public function imageUrl(): ?string
    {
        $image = (string) ($this->image ?? '');

        if ($image === '') {
            return null;
        }

        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }

        return asset($image);
    }

    public function packet(): BelongsTo
    {
        return $this->belongsTo(QuestionPacket::class, 'question_packet_id');
    }
}
