<?php

namespace App\Models;

use Database\Factories\ParticipantFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Participant extends Model
{
    /** @use HasFactory<ParticipantFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nik',
        'name',
        'email',
        'phone',
        'package_id',
        'tier',
        'active_until',
        'target_agency',
        'target_position',
        'twk_score',
        'tiu_score',
        'tkp_score',
        'tryout_count',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'active_until' => 'date',
            'twk_score' => 'integer',
            'tiu_score' => 'integer',
            'tkp_score' => 'integer',
            'tryout_count' => 'integer',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function tiers(): array
    {
        return [
            'gold' => 'Paket Gold',
            'silver' => 'Paket Silver',
            'bronze' => 'Paket Bronze',
            'trial' => 'Trial / Free',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            'active' => 'Aktif',
            'suspended' => 'Ditangguhkan',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function tierLabel(): string
    {
        return self::tiers()[$this->tier] ?? ucfirst($this->tier);
    }

    public function statusLabel(): string
    {
        return self::statuses()[$this->status] ?? ucfirst($this->status);
    }

    public function totalScore(): int
    {
        return $this->twk_score + $this->tiu_score + $this->tkp_score;
    }

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn (string $part) => Str::upper(Str::substr($part, 0, 1)))
            ->implode('');
    }

    public function maskedNik(): string
    {
        $nik = (string) ($this->nik ?? '');

        if (strlen($nik) < 6) {
            return $nik !== '' ? $nik : '-';
        }

        return substr($nik, 0, 4).str_repeat('*', max(0, strlen($nik) - 6)).substr($nik, -2);
    }

    public function isPassingGrade(): bool
    {
        return $this->twk_score >= 65 && $this->tiu_score >= 80 && $this->tkp_score >= 166;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }
}
