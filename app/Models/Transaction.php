<?php

namespace App\Models;

use App\Notifications\PaymentConfirmedNotification;
use Database\Factories\TransactionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Transaction extends Model
{
    /** @use HasFactory<TransactionFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'reference',
        'participant_id',
        'package_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'amount',
        'discount_amount',
        'admin_fee',
        'total_amount',
        'currency',
        'status',
        'payment_provider',
        'payment_method',
        'payment_channel',
        'va_number',
        'provider_reference',
        'snap_token',
        'payment_url',
        'paid_at',
        'expired_at',
        'settled_at',
        'refunded_at',
        'failure_reason',
        'notes',
        'metadata',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'discount_amount' => 'integer',
            'admin_fee' => 'integer',
            'total_amount' => 'integer',
            'paid_at' => 'datetime',
            'expired_at' => 'datetime',
            'settled_at' => 'datetime',
            'refunded_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Berhasil Aktif',
            'failed' => 'Gagal',
            'expired' => 'Kedaluwarsa',
            'refunded' => 'Dikembalikan',
            'cancelled' => 'Dibatalkan',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function paymentMethods(): array
    {
        return [
            'qris' => 'QRIS Midtrans',
            'va_bca' => 'BCA Virtual Account',
            'va_mandiri' => 'Mandiri Virtual Account',
            'va_bri' => 'BRI Virtual Account',
            'va_bni' => 'BNI Virtual Account',
            'ewallet' => 'GoPay / ShopeePay',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function providers(): array
    {
        return [
            'midtrans' => 'Midtrans',
            'manual' => 'Manual Transfer',
        ];
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function statusLabel(): string
    {
        return self::statuses()[$this->status] ?? ucfirst($this->status);
    }

    public function paymentMethodLabel(): string
    {
        if ($this->payment_method === null) {
            return 'Belum dipilih';
        }

        return self::paymentMethods()[$this->payment_method] ?? ucfirst($this->payment_method);
    }

    public function providerLabel(): string
    {
        return self::providers()[$this->payment_provider] ?? ucfirst($this->payment_provider);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isFinal(): bool
    {
        return in_array($this->status, ['paid', 'failed', 'expired', 'refunded', 'cancelled'], true);
    }

    public function packageLabel(): string
    {
        return $this->package?->name ?? 'Paket dihapus';
    }

    public function initials(): string
    {
        return Str::of($this->customer_name)
            ->explode(' ')
            ->take(2)
            ->map(fn (string $part): string => Str::upper(Str::substr($part, 0, 1)))
            ->implode('');
    }

    public function maskedEmail(): string
    {
        return Str::mask($this->customer_email, '*', 2);
    }

    protected static function booted(): void
    {
        static::created(function (Transaction $transaction): void {
            if ($transaction->status === 'paid') {
                $transaction->syncParticipant();
            }
        });

        static::updated(function (Transaction $transaction): void {
            if ($transaction->wasChanged('status') && $transaction->status === 'paid') {
                $user = User::where('email', $transaction->customer_email)->first();

                if ($user !== null) {
                    $user->notify(new PaymentConfirmedNotification(
                        $transaction->reference,
                        $transaction->packageLabel(),
                        $transaction->formattedTotal(),
                    ));
                }

                $transaction->syncParticipant();
            }
        });
    }

    /**
     * Sinkronkan transaksi yang sudah dibayar ke data peserta (paket yang dibeli).
     */
    public function syncParticipant(): void
    {
        if (blank($this->customer_email)) {
            return;
        }

        $package = $this->package;

        // Jangan timpa data peserta bila transaksi tidak membawa info paket.
        if ($this->package_id === null && $package === null) {
            $participant = Participant::query()->where('email', $this->customer_email)->first();

            if ($participant !== null) {
                $participant->update(array_filter([
                    'name' => $this->customer_name ?: $participant->name,
                    'phone' => $this->customer_phone ?: $participant->phone,
                ], fn ($value) => $value !== null && $value !== ''));

                return;
            }
        }

        $tier = match ($package?->slug) {
            'gold' => 'gold',
            'silver' => 'silver',
            'bronze' => 'bronze',
            default => 'trial',
        };

        $activeUntil = $package !== null && $package->validity_days
            ? now()->addDays((int) $package->validity_days)->toDateString()
            : null;

        Participant::query()->updateOrCreate(
            ['email' => $this->customer_email],
            [
                'name' => $this->customer_name,
                'phone' => $this->customer_phone,
                'package_id' => $this->package_id,
                'tier' => $tier,
                'active_until' => $activeUntil,
                'status' => 'active',
            ],
        );
    }

    public function formattedTotal(): string
    {
        return 'Rp '.number_format($this->total_amount, 0, ',', '.');
    }

    public static function generateReference(): string
    {
        $prefix = 'TRX-'.now()->format('Ymd');

        do {
            $reference = $prefix.'-'.Str::upper(Str::random(6));
        } while (static::query()->where('reference', $reference)->exists());

        return $reference;
    }

    public function scopePaid(Builder $query): Builder
    {
        return $query->where('status', 'paid');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }
}
