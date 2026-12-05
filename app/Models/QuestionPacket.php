<?php

namespace App\Models;

use Database\Factories\QuestionPacketFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionPacket extends Model
{
    /** @use HasFactory<QuestionPacketFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'name',
        'description',
        'status',
        'duration_minutes',
        'allowed_plans',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'allowed_plans' => 'array',
        ];
    }

    /**
     * @return array<string>
     */
    public static function statuses(): array
    {
        return ['draft', 'published', 'archived'];
    }

    /**
     * @return HasMany<Question, $this>
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'question_packet_id')->orderBy('sort_order');
    }

    /**
     * @return list<string>
     */
    public static function planSlugs(): array
    {
        return Question::planSlugs();
    }

    public function questionsCountByCategory(string $category): int
    {
        return $this->questions()->where('category', $category)->count();
    }

    /**
     * @return array{TWK: int, TIU: int, TKP: int}
     */
    public function categoryComposition(): array
    {
        $counts = $this->questions()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return [
            'TWK' => (int) ($counts['TWK'] ?? 0),
            'TIU' => (int) ($counts['TIU'] ?? 0),
            'TKP' => (int) ($counts['TKP'] ?? 0),
        ];
    }
}
