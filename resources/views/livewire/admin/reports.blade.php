<?php

use App\Models\ExamAttempt;
use App\Models\Package;
use App\Models\Participant;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component
{
    /**
     * @return array<string, int|float>
     */
    #[Computed]
    public function stats(): array
    {
        $now = now();
        $monthStart = $now->copy()->startOfMonth();
        $activeSubscribers = Participant::query()
            ->where('status', 'active')
            ->where(function ($query) use ($now): void {
                $query->whereNull('active_until')->orWhereDate('active_until', '>=', $now->toDateString());
            });

        $activeCount = (clone $activeSubscribers)->count();
        $expiring7 = (clone $activeSubscribers)
            ->whereNotNull('active_until')
            ->whereBetween('active_until', [$now->toDateString(), $now->copy()->addDays(7)->toDateString()])
            ->count();
        $expiring30 = (clone $activeSubscribers)
            ->whereNotNull('active_until')
            ->whereBetween('active_until', [$now->toDateString(), $now->copy()->addDays(30)->toDateString()])
            ->count();
        $newThisMonth = Participant::query()
            ->where('created_at', '>=', $monthStart)
            ->whereIn('tier', ['bronze', 'silver', 'gold'])
            ->count();

        $paidMonth = Transaction::query()->paid()->where('paid_at', '>=', $monthStart);
        $revenueMonth = (int) (clone $paidMonth)->sum('total_amount');
        $paidMonthCount = (clone $paidMonth)->count();

        $attemptsMonthCount = ExamAttempt::query()
            ->whereNotNull('completed_at')
            ->where('completed_at', '>=', $monthStart)
            ->count();

        $activeEmails = (clone $activeSubscribers)->pluck('email')->filter()->unique()->values();
        $activeUserIds = $activeEmails->isEmpty()
            ? collect()
            : User::query()->whereIn('email', $activeEmails)->pluck('id');

        $activeAttemptsMonth = $activeUserIds->isEmpty()
            ? 0
            : ExamAttempt::query()
                ->whereNotNull('completed_at')
                ->where('completed_at', '>=', $monthStart)
                ->whereIn('user_id', $activeUserIds)
                ->count();

        $avgActiveScore = $activeUserIds->isEmpty()
            ? 0.0
            : round((float) ExamAttempt::query()
                ->whereNotNull('completed_at')
                ->whereIn('user_id', $activeUserIds)
                ->selectRaw('AVG(twk_score + tiu_score + tkp_score) as total')
                ->value('total'), 1);

        return [
            'active_subscribers' => $activeCount,
            'expiring_7' => $expiring7,
            'expiring_30' => $expiring30,
            'new_this_month' => $newThisMonth,
            'revenue_month' => $revenueMonth,
            'paid_month_count' => $paidMonthCount,
            'attempts_month' => $attemptsMonthCount,
            'active_attempts_month' => $activeAttemptsMonth,
            'avg_active_score' => $avgActiveScore,
        ];
    }

    /**
     * @return array<int, array{key: string, label: string, count: int, revenue: int, share: float}>
     */
    #[Computed]
    public function tierBreakdown(): array
    {
        $now = now()->toDateString();
        $active = Participant::query()
            ->where('status', 'active')
            ->where(function ($query) use ($now): void {
                $query->whereNull('active_until')->orWhereDate('active_until', '>=', $now);
            })
            ->selectRaw('tier, COUNT(*) as total')
            ->groupBy('tier')
            ->pluck('total', 'tier');

        $revenueByTier = Transaction::query()
            ->join('participants', 'transactions.participant_id', '=', 'participants.id')
            ->where('transactions.status', 'paid')
            ->selectRaw('participants.tier as tier, COALESCE(SUM(transactions.total_amount), 0) as revenue')
            ->groupBy('participants.tier')
            ->pluck('revenue', 'tier');

        $tiers = [
            'gold' => 'Gold',
            'silver' => 'Silver',
            'bronze' => 'Bronze',
            'trial' => 'Trial / Free',
        ];

        $total = max(1, (int) $active->sum());
        $rows = [];

        foreach ($tiers as $key => $label) {
            $count = (int) ($active[$key] ?? 0);
            $rows[] = [
                'key' => $key,
                'label' => $label,
                'count' => $count,
                'revenue' => (int) ($revenueByTier[$key] ?? 0),
                'share' => round(($count / $total) * 100, 1),
            ];
        }

        return $rows;
    }

    /**
     * @return Collection<int, Package>
     */
    #[Computed]
    public function topPackages(): Collection
    {
        return Package::query()
            ->withCount(['transactions as paid_transactions_count' => function ($query): void {
                $query->where('status', 'paid');
            }])
            ->withSum(['transactions as paid_revenue_sum' => function ($query): void {
                $query->where('status', 'paid');
            }], 'total_amount')
            ->orderByDesc('paid_revenue_sum')
            ->orderByDesc('paid_transactions_count')
            ->limit(5)
            ->get();
    }

    /**
     * @return Collection<int, Participant>
     */
    #[Computed]
    public function expiringSubscribers(): Collection
    {
        $now = now();

        return Participant::query()
            ->with('package')
            ->where('status', 'active')
            ->whereNotNull('active_until')
            ->whereBetween('active_until', [$now->toDateString(), $now->copy()->addDays(30)->toDateString()])
            ->orderBy('active_until')
            ->limit(8)
            ->get();
    }

    /**
     * @return Collection<int, Transaction>
     */
    #[Computed]
    public function recentPaidTransactions(): Collection
    {
        return Transaction::query()
            ->with('package')
            ->paid()
            ->orderByDesc('paid_at')
            ->limit(6)
            ->get();
    }
}; ?>

<div class="space-y-5">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Laporan &amp; Analitik</h1>
            <p class="mt-1 text-[12px] text-on-surface-variant">Pantau performa langganan aktif, pendapatan, dan engagement peserta berbayar.</p>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-1 text-[11px] font-semibold text-pass-green">
            <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span>
            Data real-time
        </span>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Subscriber Aktif</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[18px] leading-none">workspace_premium</span>
                </div>
            </div>
            <div class="mt-3 text-[22px] font-extrabold tracking-tight text-on-surface tabular-nums">{{ number_format($this->stats['active_subscribers'], 0, ',', '.') }}</div>
            <p class="mt-1.5 text-[12px] text-on-surface-variant"><span class="font-semibold text-status-ragu">{{ number_format($this->stats['expiring_7'], 0, ',', '.') }}</span> akan berakhir dalam 7 hari</p>
        </div>

        <div class="rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Omzet Bulan Ini</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-pass-green/10 text-pass-green">
                    <span class="material-symbols-outlined text-[18px] leading-none">payments</span>
                </div>
            </div>
            <div class="mt-3 truncate text-[22px] font-extrabold tracking-tight text-on-surface tabular-nums">Rp {{ number_format($this->stats['revenue_month'], 0, ',', '.') }}</div>
            <p class="mt-1.5 text-[12px] text-on-surface-variant"><span class="font-semibold text-pass-green">{{ number_format($this->stats['paid_month_count'], 0, ',', '.') }}</span> transaksi lunas</p>
        </div>

        <div class="rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Langganan Baru</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-tiu-blue/10 text-tiu-blue">
                    <span class="material-symbols-outlined text-[18px] leading-none">person_add</span>
                </div>
            </div>
            <div class="mt-3 text-[22px] font-extrabold tracking-tight text-on-surface tabular-nums">{{ number_format($this->stats['new_this_month'], 0, ',', '.') }}</div>
            <p class="mt-1.5 text-[12px] text-on-surface-variant">Peserta berbayar terdaftar bulan ini</p>
        </div>

        <div class="rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Engagement Aktif</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-status-ragu/10 text-status-ragu">
                    <span class="material-symbols-outlined text-[18px] leading-none">monitoring</span>
                </div>
            </div>
            <div class="mt-3 text-[22px] font-extrabold tracking-tight text-on-surface tabular-nums">{{ number_format($this->stats['active_attempts_month'], 0, ',', '.') }}</div>
            <p class="mt-1.5 text-[12px] text-on-surface-variant">Tryout selesai subscriber aktif bulan ini &bull; rata-rata {{ number_format($this->stats['avg_active_score'], 1, ',', '.') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
        <div class="rounded-xl border border-border-subtle bg-white p-5 shadow-sm xl:col-span-2">
            <div class="flex items-start justify-between gap-3 border-b border-border-subtle pb-4">
                <div>
                    <h2 class="text-[15px] font-bold text-on-surface">Distribusi Subscriber Aktif per Tier</h2>
                    <p class="mt-0.5 text-[12px] text-on-surface-variant">Komposisi pengguna aktif berlangganan dan kontribusi pendapatan per tier.</p>
                </div>
                <span class="rounded-full bg-surface-subtle px-2.5 py-1 text-[11px] font-semibold text-on-surface-variant">{{ number_format($this->stats['expiring_30'], 0, ',', '.') }} expired &le; 30 hari</span>
            </div>

            <div class="mt-4 space-y-3">
                @foreach ($this->tierBreakdown as $tier)
                    <div wire:key="tier-{{ $tier['key'] }}">
                        <div class="mb-1 flex items-center justify-between text-[12px]">
                            <div class="flex items-center gap-2">
                                <span @class([
                                    'h-2.5 w-2.5 rounded-full',
                                    'bg-secondary-container' => $tier['key'] === 'gold',
                                    'bg-primary' => $tier['key'] === 'silver',
                                    'bg-status-ragu' => $tier['key'] === 'bronze',
                                    'bg-on-surface-variant/40' => $tier['key'] === 'trial',
                                ])></span>
                                <span class="font-semibold text-on-surface">{{ $tier['label'] }}</span>
                                <span class="text-on-surface-variant">{{ number_format($tier['count'], 0, ',', '.') }} peserta</span>
                            </div>
                            <div class="text-right">
                                <span class="font-semibold text-on-surface">Rp {{ number_format($tier['revenue'], 0, ',', '.') }}</span>
                                <span class="text-on-surface-variant">({{ $tier['share'] }}%)</span>
                            </div>
                        </div>
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-surface-subtle">
                            <div @class([
                                'h-full rounded-full',
                                'bg-secondary-container' => $tier['key'] === 'gold',
                                'bg-primary' => $tier['key'] === 'silver',
                                'bg-status-ragu' => $tier['key'] === 'bronze',
                                'bg-on-surface-variant/40' => $tier['key'] === 'trial',
                            ]) style="width: {{ max($tier['share'], $tier['count'] > 0 ? 2 : 0) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-xl border border-border-subtle bg-white p-5 shadow-sm">
            <h2 class="text-[15px] font-bold text-on-surface">Ringkasan Aksi</h2>
            <p class="mt-0.5 text-[12px] text-on-surface-variant">Indikator cepat untuk menjaga user sewa tetap aktif.</p>

            <div class="mt-4 space-y-3">
                <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[12px] font-semibold text-on-surface">Berakhir 7 hari</span>
                        <span class="text-[13px] font-bold text-status-ragu tabular-nums">{{ number_format($this->stats['expiring_7'], 0, ',', '.') }}</span>
                    </div>
                    <p class="mt-1 text-[11px] text-on-surface-variant">Prioritaskan reminder perpanjangan.</p>
                </div>
                <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[12px] font-semibold text-on-surface">Berakhir 30 hari</span>
                        <span class="text-[13px] font-bold text-primary tabular-nums">{{ number_format($this->stats['expiring_30'], 0, ',', '.') }}</span>
                    </div>
                    <p class="mt-1 text-[11px] text-on-surface-variant">Cocok untuk campaign renewal.</p>
                </div>
                <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[12px] font-semibold text-on-surface">Tryout user aktif / bulan</span>
                        <span class="text-[13px] font-bold text-pass-green tabular-nums">{{ number_format($this->stats['active_attempts_month'], 0, ',', '.') }}</span>
                    </div>
                    <p class="mt-1 text-[11px] text-on-surface-variant">Dari total {{ number_format($this->stats['attempts_month'], 0, ',', '.') }} tryout selesai bulan ini.</p>
                </div>
                <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[12px] font-semibold text-on-surface">Rata-rata skor subscriber</span>
                        <span class="text-[13px] font-bold text-on-surface tabular-nums">{{ number_format($this->stats['avg_active_score'], 1, ',', '.') }}</span>
                    </div>
                    <p class="mt-1 text-[11px] text-on-surface-variant">Gunakan untuk evaluasi efektivitas paket.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
        <div class="rounded-xl border border-border-subtle bg-white shadow-sm xl:col-span-2">
            <div class="border-b border-border-subtle p-5">
                <h2 class="text-[15px] font-bold text-on-surface">Subscriber Aktif yang Akan Berakhir</h2>
                <p class="mt-0.5 text-[12px] text-on-surface-variant">30 hari ke depan, diurutkan dari yang paling dekat.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-[13px]">
                    <thead>
                        <tr class="border-b border-border-subtle bg-surface-subtle text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">
                            <th class="px-4 py-3 font-semibold">Peserta</th>
                            <th class="px-4 py-3 font-semibold">Tier</th>
                            <th class="px-4 py-3 font-semibold">Paket</th>
                            <th class="px-4 py-3 font-semibold">Aktif Sampai</th>
                            <th class="px-4 py-3 font-semibold">Sisa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @forelse ($this->expiringSubscribers as $participant)
                            @php
                                $daysLeft = now()->startOfDay()->diffInDays($participant->active_until?->startOfDay(), false);
                            @endphp
                            <tr wire:key="expiring-{{ $participant->id }}" class="hover:bg-surface-subtle/40">
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-on-surface">{{ $participant->name }}</div>
                                    <div class="text-[11px] text-on-surface-variant">{{ $participant->email }}</div>
                                </td>
                                <td class="px-4 py-3 text-on-surface-variant">{{ $participant->tierLabel() }}</td>
                                <td class="px-4 py-3 text-on-surface-variant">{{ $participant->package?->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-on-surface">{{ $participant->active_until?->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3">
                                    <span @class([
                                        'inline-flex rounded-full px-2 py-0.5 text-[11px] font-bold',
                                        'bg-fail-red/10 text-fail-red' => $daysLeft <= 3,
                                        'bg-status-ragu/10 text-status-ragu' => $daysLeft > 3 && $daysLeft <= 7,
                                        'bg-primary-light text-primary' => $daysLeft > 7,
                                    ])>{{ max(0, (int) $daysLeft) }} hari</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-[12px] text-on-surface-variant">Tidak ada subscriber aktif yang akan berakhir dalam 30 hari.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-5">
            <div class="rounded-xl border border-border-subtle bg-white p-5 shadow-sm">
                <h2 class="text-[15px] font-bold text-on-surface">Paket Paling Berkontribusi</h2>
                <p class="mt-0.5 text-[12px] text-on-surface-variant">Berdasarkan omzet transaksi lunas.</p>
                <div class="mt-4 space-y-3">
                    @forelse ($this->topPackages as $package)
                        <div wire:key="pkg-{{ $package->id }}" class="flex items-center justify-between gap-3 rounded-lg border border-border-subtle bg-surface-subtle/40 p-3">
                            <div class="min-w-0">
                                <div class="truncate text-[12px] font-semibold text-on-surface">{{ $package->name }}</div>
                                <div class="text-[11px] text-on-surface-variant">{{ number_format((int) $package->paid_transactions_count, 0, ',', '.') }} transaksi lunas</div>
                            </div>
                            <div class="shrink-0 text-[12px] font-bold text-primary tabular-nums">Rp {{ number_format((int) ($package->paid_revenue_sum ?? 0), 0, ',', '.') }}</div>
                        </div>
                    @empty
                        <p class="text-[12px] text-on-surface-variant">Belum ada data transaksi lunas.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-xl border border-border-subtle bg-white p-5 shadow-sm">
                <h2 class="text-[15px] font-bold text-on-surface">Transaksi Lunas Terbaru</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($this->recentPaidTransactions as $transaction)
                        <div wire:key="trx-{{ $transaction->id }}" class="flex items-start justify-between gap-3 border-b border-border-subtle pb-3 last:border-b-0 last:pb-0">
                            <div class="min-w-0">
                                <div class="truncate text-[12px] font-semibold text-on-surface">{{ $transaction->customer_name }}</div>
                                <div class="truncate text-[11px] text-on-surface-variant">{{ $transaction->packageLabel() }} &bull; {{ $transaction->paid_at?->translatedFormat('d M Y') }}</div>
                            </div>
                            <div class="shrink-0 text-[12px] font-bold text-pass-green tabular-nums">{{ $transaction->formattedTotal() }}</div>
                        </div>
                    @empty
                        <p class="text-[12px] text-on-surface-variant">Belum ada transaksi lunas.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
