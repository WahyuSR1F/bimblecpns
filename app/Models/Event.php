<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'category',
        'access',
        'status',
        'batch',
        'description',
        'prize',
        'starts_at',
        'ends_at',
        'registration_deadline',
        'quota',
        'participants_count',
        'highest_score',
        'question_count',
        'duration_minutes',
        'auto_proctoring',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'registration_deadline' => 'date',
            'quota' => 'integer',
            'participants_count' => 'integer',
            'highest_score' => 'integer',
            'question_count' => 'integer',
            'duration_minutes' => 'integer',
            'auto_proctoring' => 'boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function categories(): array
    {
        return [
            'skd_cpns' => 'SKD CPNS Umum',
            'skd_kedinasan' => 'SKD Kedinasan',
            'pppk' => 'Kompetensi PPPK',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function accesses(): array
    {
        return [
            'free' => 'Gratis Publik',
            'gold' => 'Member Gold',
            'vip' => 'VIP Bimbel',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            'draft' => 'Draft',
            'upcoming' => 'Akan Datang',
            'live' => 'Sedang Berlangsung',
            'finished' => 'Selesai & Arsip',
        ];
    }

    public function categoryLabel(): string
    {
        return self::categories()[$this->category] ?? ucfirst($this->category);
    }

    public function accessLabel(): string
    {
        return self::accesses()[$this->access] ?? ucfirst($this->access);
    }

    public function statusLabel(): string
    {
        return self::statuses()[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Semua member otomatis ikut event, jadi jumlah peserta diambil dari tabel users.
     */
    public function participantsCount(): int
    {
        return once(fn (): int => User::query()->count());
    }

    public function quotaPercentage(): float
    {
        if ($this->quota <= 0) {
            return 0.0;
        }

        return round(min(100, ($this->participantsCount() / $this->quota) * 100), 1);
    }

    public function isLive(): bool
    {
        return $this->status === 'live';
    }

    public function scheduleLabel(): string
    {
        if ($this->starts_at === null) {
            return 'Jadwal belum diatur';
        }

        $label = $this->starts_at->translatedFormat('d M Y • H:i').' WIB';

        if ($this->ends_at !== null && ! $this->ends_at->isSameDay($this->starts_at)) {
            $label .= ' s.d. '.$this->ends_at->translatedFormat('d M Y • H:i').' WIB';
        }

        return $label;
    }

    public function scopeLive(Builder $query): Builder
    {
        return $query->where('status', 'live');
    }

    public static function generateSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (static::query()->where('slug', $slug)->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
