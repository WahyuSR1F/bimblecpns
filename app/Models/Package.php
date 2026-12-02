<?php

namespace App\Models;

use Database\Factories\PackageFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    /** @use HasFactory<PackageFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'slug',
        'name',
        'tagline',
        'description',
        'category',
        'price',
        'list_price',
        'discount_label',
        'validity_days',
        'quota',
        'enrolled_count',
        'badge',
        'features',
        'cta_label',
        'footnote',
        'status',
        'is_featured',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'list_price' => 'integer',
            'validity_days' => 'integer',
            'quota' => 'integer',
            'enrolled_count' => 'integer',
            'features' => 'array',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function categories(): array
    {
        return [
            'skd_cpns' => 'Paket SKD CPNS',
            'pppk' => 'Paket PPPK',
            'kedinasan' => 'Paket Kedinasan',
        ];
    }

    /**
     * @return array<string>
     */
    public static function statuses(): array
    {
        return ['draft', 'active', 'archived'];
    }

    /**
     * @return array<string, string>
     */
    public static function accessDurations(): array
    {
        return [
            '7' => '7 Hari',
            '14' => '14 Hari',
            '90' => '3 Bulan',
            '180' => '6 Bulan',
            '365' => '12 Bulan',
        ];
    }

    public function categoryLabel(): string
    {
        return self::categories()[$this->category] ?? ucfirst($this->category);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'active' => 'Aktif',
            'archived' => 'Arsip',
            default => 'Draft',
        };
    }

    public function isFree(): bool
    {
        return $this->price <= 0;
    }

    public function isQuotaFull(): bool
    {
        return $this->quota !== null && $this->enrolled_count >= $this->quota;
    }

    public function remainingQuota(): ?int
    {
        if ($this->quota === null) {
            return null;
        }

        return max(0, $this->quota - $this->enrolled_count);
    }

    public function quotaPercentage(): float
    {
        if ($this->quota === null || $this->quota <= 0) {
            return 0.0;
        }

        return min(100, round(($this->enrolled_count / $this->quota) * 100, 1));
    }

    public function discountPercent(): ?int
    {
        if ($this->list_price === null || $this->list_price <= $this->price || $this->list_price <= 0) {
            return null;
        }

        return (int) round((($this->list_price - $this->price) / $this->list_price) * 100);
    }

    /**
     * @return list<array{text: string, included: bool}>
     */
    public function featureList(): array
    {
        return array_values(array_map(static function (mixed $feature): array {
            if (is_string($feature)) {
                return ['text' => $feature, 'included' => true];
            }

            return [
                'text' => (string) ($feature['text'] ?? ''),
                'included' => (bool) ($feature['included'] ?? true),
            ];
        }, $this->features ?? []));
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('price');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
