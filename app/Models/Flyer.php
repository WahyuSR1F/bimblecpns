<?php

namespace App\Models;

use Database\Factories\FlyerFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flyer extends Model
{
    /** @use HasFactory<FlyerFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'type',
        'image',
        'detail_url',
        'detail_label',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function types(): array
    {
        return [
            'landing' => 'Landing Page',
            'member' => 'Member',
        ];
    }

    public function typeLabel(): string
    {
        return self::types()[$this->type] ?? ucfirst($this->type);
    }

    public function imageUrl(): string
    {
        if (str_starts_with((string) $this->image, 'http://') || str_starts_with((string) $this->image, 'https://')) {
            return (string) $this->image;
        }

        return asset($this->image);
    }

    public function detailLabel(): string
    {
        $label = trim((string) ($this->detail_label ?? ''));

        return $label === '' ? 'Detail' : $label;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public static function activeFor(string $type): ?self
    {
        return static::query()
            ->where('type', $type)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->first();
    }
}
