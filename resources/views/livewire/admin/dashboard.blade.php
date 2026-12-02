<?php

use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\Event;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component
{
    /**
     * Passing grade per subtes dari pengaturan kategori (fallback ke konstanta resmi).
     *
     * @return array<string, int>
     */
    public function passingGrades(): array
    {
        $grades = ExamCategory::query()
            ->active()
            ->ordered()
            ->pluck('passing_grade', 'code')
            ->map(fn ($grade): int => (int) $grade)
            ->all();

        return $grades === [] ? ExamAttempt::PASSING_GRADES : $grades;
    }

    /**
     * @return array{members: int, attempts: int, average: float, passing: int, passingRate: float, revenue: int, revenueCount: int, best: int}
     */
    public function stats(): array
    {
        $attempts = ExamAttempt::query()->whereNotNull('completed_at');
        $total = (clone $attempts)->count();
        $average = (float) (clone $attempts)->selectRaw('AVG(twk_score + tiu_score + tkp_score) as total')->value('total');
        $best = (int) (clone $attempts)->selectRaw('MAX(twk_score + tiu_score + tkp_score) as total')->value('total');

        $passingQuery = clone $attempts;

        foreach ($this->passingGrades() as $code => $grade) {
            $passingQuery->where(strtolower($code).'_score', '>=', $grade);
        }

        $passing = $passingQuery->count();

        $revenue = Transaction::query()
            ->paid()
            ->where('paid_at', '>=', now()->startOfMonth())
            ->selectRaw('COUNT(*) as total_transactions, COALESCE(SUM(total_amount), 0) as total_revenue')
            ->first();

        return [
            'members' => User::query()->count(),
            'attempts' => $total,
            'average' => round($average, 1),
            'passing' => $passing,
            'passingRate' => $total > 0 ? round(($passing / $total) * 100, 1) : 0.0,
            'revenue' => (int) ($revenue->total_revenue ?? 0),
            'revenueCount' => (int) ($revenue->total_transactions ?? 0),
            'best' => $best,
        ];
    }

    /**
     * Distribusi skor SKD per rentang 50 poin beserta tinggi relatifnya.
     *
     * @return array<int, array{label: string, count: int, height: float}>
     */
    public function distribution(): array
    {
        $totals = ExamAttempt::query()
            ->whereNotNull('completed_at')
            ->selectRaw('twk_score + tiu_score + tkp_score as total')
            ->pluck('total')
            ->map(fn ($total): int => (int) $total);

        $peak = 1;

        $buckets = collect(range(0, 10))->map(function (int $index) use ($totals): array {
            $min = $index * 50;
            $max = $min + 49;

            return [
                'label' => $min.'-'.$max,
                'count' => $totals->filter(fn (int $total): bool => $total >= $min && $total <= $max)->count(),
                'height' => 0.0,
            ];
        });

        $peak = max(1, (int) $buckets->max('count'));

        return $buckets
            ->map(fn (array $bucket): array => [
                'label' => $bucket['label'],
                'count' => $bucket['count'],
                'height' => round(($bucket['count'] / $peak) * 100, 1),
            ])
            ->all();
    }

    /**
     * Event yang sedang berjalan (status live) untuk kartu pantauan.
     */
    public function liveEvent(): ?Event
    {
        return Event::query()->live()->orderBy('starts_at')->first();
    }

    public function liveEventCount(): int
    {
        return Event::query()->live()->count();
    }

    /**
     * Sesi ujian terbaru yang sudah dikirim peserta.
     *
     * @return Collection<int, ExamAttempt>
     */
    public function recentAttempts(): Collection
    {
        return ExamAttempt::query()
            ->with('user')
            ->whereNotNull('completed_at')
            ->orderByDesc('completed_at')
            ->limit(5)
            ->get();
    }

    public function totalAttempts(): int
    {
        return ExamAttempt::query()->whereNotNull('completed_at')->count();
    }
}; ?>

@php
    $stats = $this->stats();
    $distribution = $this->distribution();
    $liveEvent = $this->liveEvent();
    $liveEventCount = $this->liveEventCount();
    $recentAttempts = $this->recentAttempts();
    $totalAttempts = $this->totalAttempts();
    $passingGradeTotal = array_sum($this->passingGrades());
@endphp

<div class="space-y-5">
    <!-- PAGE TITLE BAR -->
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-[22px] leading-tight font-bold tracking-tight text-on-surface">Dashboard Manajemen CPNS</h1>
            <p class="mt-0.5 text-[13px] text-on-surface-variant">Pemantauan peserta real-time, sinkronisasi skoring CAT BKN, dan audit anti-cheat aktif.</p>
        </div>
        <div class="flex shrink-0 items-center gap-2.5 self-start sm:self-auto">
            <a href="{{ route('participants') }}" wire:navigate class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-border-subtle bg-white px-3.5 text-[13px] font-medium text-on-surface shadow-sm transition-colors hover:bg-surface">
                <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant">group</span>
                <span>Data Peserta</span>
            </a>
            <a href="{{ route('transactions') }}" wire:navigate class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-border-subtle bg-white px-3.5 text-[13px] font-medium text-on-surface shadow-sm transition-colors hover:bg-surface">
                <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant">receipt_long</span>
                <span>Transaksi</span>
            </a>
        </div>
    </div>

    <!-- 1. KPI CARDS (4 Grid) -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Peserta -->
        <div class="flex flex-col justify-between rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between">
                <span class="text-[12px] font-semibold tracking-wider text-on-surface-variant uppercase">Total Peserta</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[19px] leading-none">group</span>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-[20px] leading-none font-extrabold tracking-tight text-on-surface">{{ number_format($stats['members'], 0, ',', '.') }}</div>
                <div class="mt-2 flex items-center gap-1 text-[12px] font-semibold text-pass-green">
                    <span class="material-symbols-outlined text-[16px] leading-none">verified_user</span>
                    <span>Akun terdaftar</span>
                    <span class="ml-1 text-[11px] font-normal text-on-surface-variant">di database</span>
                </div>
            </div>
        </div>

        <!-- Tryout Selesai -->
        <div class="flex flex-col justify-between rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between">
                <span class="text-[12px] font-semibold tracking-wider text-on-surface-variant uppercase">Tryout Selesai</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[19px] leading-none">task_alt</span>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-[20px] leading-none font-extrabold tracking-tight text-on-surface">{{ number_format($stats['attempts'], 0, ',', '.') }}</div>
                <div class="mt-2 flex items-center gap-1 text-[12px] font-semibold text-pass-green">
                    <span class="material-symbols-outlined text-[16px] leading-none">task_alt</span>
                    <span>{{ number_format($stats['passing'], 0, ',', '.') }} lolos passing grade</span>
                </div>
            </div>
        </div>

        <!-- Rata-Rata Skor SKD -->
        <div class="flex flex-col justify-between rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between">
                <span class="text-[12px] font-semibold tracking-wider text-on-surface-variant uppercase">Rata-Rata Skor SKD</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[19px] leading-none">analytics</span>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-[20px] leading-none font-extrabold tracking-tight text-on-surface">
                    {{ number_format($stats['average'], 1, ',', '.') }} <span class="text-[13px] font-normal text-on-surface-variant">/ 550</span>
                </div>
                <div class="mt-2 flex items-center gap-1.5 text-[12px] text-on-surface-variant">
                    <span class="font-semibold text-primary">Passing Grade: {{ $passingGradeTotal }}</span>
                    <span>•</span>
                    <span class="font-semibold text-pass-green">{{ number_format($stats['passingRate'], 1, ',', '.') }}% Lolos</span>
                </div>
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="flex flex-col justify-between rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between">
                <span class="text-[12px] font-semibold tracking-wider text-on-surface-variant uppercase">Total Pendapatan</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[19px] leading-none">payments</span>
                </div>
            </div>
            <div class="mt-3">
                <div class="truncate text-[22px] leading-none font-extrabold tracking-tight text-on-surface">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</div>
                <div class="mt-2 flex items-center gap-1.5 text-[12px] text-on-surface-variant">
                    <span class="font-semibold text-primary">{{ number_format($stats['revenueCount'], 0, ',', '.') }} transaksi</span>
                    <span>•</span>
                    <span class="text-[11px]">Bulan berjalan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. MIDDLE SECTION: Distribusi Kurva & Event Berlangsung (2 : 1) -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Distribusi Skor Peserta (2 Cols) -->
        <div class="flex flex-col justify-between rounded-xl border border-border-subtle bg-white p-6 shadow-sm lg:col-span-2">
            <div>
                <div class="flex flex-col justify-between gap-3 border-b border-border-subtle pb-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-[15px] font-bold text-on-surface">Distribusi Skor Peserta &amp; Ambang Batas BKN</h2>
                        <p class="mt-0.5 text-[12px] text-on-surface-variant">Sebaran {{ number_format($stats['attempts'], 0, ',', '.') }} tryout selesai terhadap passing grade resmi {{ $passingGradeTotal }} poin.</p>
                    </div>
                </div>

                <!-- Mini Summary Metrics -->
                <div class="my-4 grid grid-cols-3 gap-3 rounded-lg border border-border-subtle/60 bg-surface p-3">
                    <div class="text-left">
                        <span class="block text-[11px] font-medium text-on-surface-variant">Rata-Rata Skor</span>
                        <span class="text-[16px] font-bold text-on-surface">{{ number_format($stats['average'], 1, ',', '.') }}</span>
                    </div>
                    <div class="border-l border-border-subtle pl-3 text-left">
                        <span class="block text-[11px] font-medium text-on-surface-variant">Skor Tertinggi</span>
                        <span class="text-[16px] font-bold text-on-surface">{{ number_format($stats['best'], 0, ',', '.') }} <span class="text-[11px] font-normal text-on-surface-variant">/ 550</span></span>
                    </div>
                    <div class="border-l border-border-subtle pl-3 text-left">
                        <span class="block text-[11px] font-medium text-on-surface-variant">Tingkat Lolos SKD</span>
                        <span class="text-[16px] font-bold text-pass-green">{{ number_format($stats['passingRate'], 1, ',', '.') }}%</span>
                    </div>
                </div>
            </div>

            @if ($stats['attempts'] > 0)
                <div class="flex h-56 w-full items-end gap-1.5 rounded-lg border border-border-subtle/50 bg-surface/50 p-3 pt-6">
                    @foreach ($distribution as $bucket)
                        <div class="group flex h-full flex-1 flex-col items-center justify-end gap-1.5" title="{{ $bucket['label'] }}: {{ $bucket['count'] }} tryout">
                            <span class="text-[10px] font-bold text-on-surface-variant">{{ $bucket['count'] }}</span>
                            <div class="w-full rounded-t bg-primary/80 transition-colors group-hover:bg-primary" style="height: {{ max($bucket['height'], $bucket['count'] > 0 ? 4 : 1) }}%"></div>
                            <span class="text-[9px] font-semibold text-on-surface-variant">{{ $bucket['label'] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-2 flex items-center justify-between border-t border-border-subtle pt-2 text-[10px] font-semibold text-on-surface-variant sm:text-[11px]">
                    <span>&lt; 200 (Rendah)</span>
                    <span class="font-bold text-error">{{ $passingGradeTotal }} (Passing Grade)</span>
                    <span>450 - 500 (Top 5%)</span>
                    <span>500+</span>
                </div>
            @else
                <div class="flex h-56 flex-col items-center justify-center gap-2 rounded-lg border border-dashed border-border-subtle bg-surface/50 text-center">
                    <span class="material-symbols-outlined text-[28px] leading-none text-on-surface-variant">bar_chart</span>
                    <p class="text-[13px] font-semibold text-on-surface">Belum ada tryout selesai</p>
                    <p class="text-[11px] text-on-surface-variant">Distribusi skor muncul otomatis setelah peserta menyelesaikan simulasi.</p>
                </div>
            @endif
        </div>

        <!-- Event Berlangsung (1 Col) -->
        <div class="flex flex-col justify-between space-y-4 rounded-xl border border-border-subtle bg-white p-6 shadow-sm">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Event Berlangsung</span>
                    <div class="flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-pass-green">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-pass-green"></span>
                        <span class="text-[11px] font-bold">{{ $liveEventCount }} Aktif</span>
                    </div>
                </div>

                @if ($liveEvent)
                    <div class="space-y-3 rounded-xl border border-border-subtle bg-surface p-4">
                        <div>
                            <h3 class="text-[15px] font-bold text-on-surface">{{ $liveEvent->title }}</h3>
                            <p class="mt-0.5 text-[12px] text-on-surface-variant">{{ $liveEvent->description ?: $liveEvent->categoryLabel() }}</p>
                        </div>

                        <div class="space-y-1.5 pt-1">
                            <div class="flex items-center justify-between text-[12px]">
                                <span class="font-medium text-on-surface-variant">Peserta Terdaftar</span>
                                <span class="font-bold text-on-surface">
                                    {{ number_format($liveEvent->participantsCount(), 0, ',', '.') }}
                                    @if ($liveEvent->quota > 0)
                                        <span class="font-normal text-on-surface-variant">/ {{ number_format($liveEvent->quota, 0, ',', '.') }}</span>
                                    @endif
                                </span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-border-subtle">
                                <div class="h-2 rounded-full bg-primary" style="width: {{ $liveEvent->quotaPercentage() }}%"></div>
                            </div>
                            <div class="flex justify-between text-[11px] text-on-surface-variant">
                                <span>{{ number_format($liveEvent->quotaPercentage(), 1, ',', '.') }}% kuota terisi</span>
                                <span>{{ $liveEvent->quota > 0 ? 'Sisa '.number_format(max($liveEvent->quota - $liveEvent->participantsCount(), 0), 0, ',', '.').' slot' : 'Kuota belum diatur' }}</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5 pt-1">
                            <div class="rounded-lg border border-border-subtle bg-white p-2.5">
                                <span class="block text-[10px] font-bold tracking-wider text-on-surface-variant uppercase">Jadwal</span>
                                <div class="mt-0.5 text-[13px] font-extrabold text-on-surface">{{ $liveEvent->ends_at?->translatedFormat('d M • H:i') ?? 'Menyusul' }} WIB</div>
                            </div>
                            <div class="rounded-lg border border-border-subtle bg-white p-2.5">
                                <span class="block text-[10px] font-bold tracking-wider text-on-surface-variant uppercase">Skor Tertinggi</span>
                                <div class="mt-0.5 text-[14px] font-extrabold text-primary">{{ number_format($liveEvent->highest_score ?? 0, 0, ',', '.') }} Poin</div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="space-y-2 rounded-xl border border-dashed border-border-subtle bg-surface p-4 text-center">
                        <span class="material-symbols-outlined text-[26px] leading-none text-on-surface-variant">flag</span>
                        <h3 class="text-[13px] font-bold text-on-surface">Belum ada event berstatus live</h3>
                        <p class="text-[11px] text-on-surface-variant">Buka menu Event &amp; Challenge untuk mengaktifkan event.</p>
                    </div>
                @endif
            </div>

            <a href="{{ route('events') }}" wire:navigate class="flex h-10 w-full items-center justify-center gap-2 rounded-lg bg-primary text-[13px] font-bold text-white shadow-sm transition-colors hover:bg-primary-dark">
                <span class="material-symbols-outlined text-[18px] leading-none">monitoring</span>
                <span>Kelola Event &amp; Challenge</span>
            </a>
        </div>
    </div>

    <!-- 3. BOTTOM SECTION: Sesi Ujian Terbaru -->
    <div class="flex flex-col overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm">
        <div class="flex flex-col justify-between gap-4 border-b border-border-subtle p-5 md:flex-row md:items-center">
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 class="text-[15px] font-bold text-on-surface">Sesi Ujian Real-Time &amp; Log Anti-Cheat</h2>
                    <span class="rounded-full bg-primary-light px-2 py-0.5 text-[11px] font-bold text-primary">{{ number_format($totalAttempts, 0, ',', '.') }} Sesi</span>
                </div>
                <p class="mt-0.5 text-[12px] text-on-surface-variant">Tryout terbaru yang sudah dikirim peserta beserta status passing grade SKD-nya.</p>
            </div>
            <a href="{{ route('participants') }}" wire:navigate class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-border-subtle bg-surface px-3 text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface-subtle">
                <span class="material-symbols-outlined text-[16px] leading-none">open_in_new</span>
                <span>Lihat Semua Peserta</span>
            </a>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full border-collapse text-left text-[13px]">
                <thead>
                    <tr class="border-b border-border-subtle bg-surface text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">
                        <th class="px-4 py-3 font-semibold">ID Sesi</th>
                        <th class="px-4 py-3 font-semibold">Peserta</th>
                        <th class="px-4 py-3 font-semibold">Instansi Tujuan</th>
                        <th class="px-4 py-3 font-semibold">Paket Tryout</th>
                        <th class="px-4 py-3 font-semibold">Skor SKD</th>
                        <th class="px-4 py-3 font-semibold">Durasi</th>
                        <th class="px-4 py-3 font-semibold">Status SKD</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($recentAttempts as $attempt)
                        @php
                            $score = $attempt->totalScore();
                            $passed = $attempt->isPassed();
                        @endphp
                        <tr class="transition-colors hover:bg-surface/60">
                            <td class="px-4 py-3 font-mono text-[12px] font-semibold text-on-surface-variant">#CAT-{{ str_pad((string) $attempt->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-light text-[11px] font-bold text-primary">{{ $attempt->user?->initials() ?? '?' }}</div>
                                    <div>
                                        <div class="text-[13px] leading-tight font-bold text-on-surface">{{ $attempt->user?->name ?? 'Peserta terhapus' }}</div>
                                        <div class="text-[11px] text-on-surface-variant">{{ $attempt->user?->email ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded border border-border-subtle bg-surface px-2 py-0.5 text-[11px] font-medium text-on-surface">{{ $attempt->user?->target_agency ?: 'Belum diatur' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-[12px] font-semibold text-on-surface">{{ $attempt->title }}</div>
                                <div class="text-[10px] text-on-surface-variant">{{ $attempt->completed_at?->translatedFormat('d M Y • H:i') }} WIB</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-mono text-[13px] font-bold {{ $passed ? 'text-primary' : 'text-on-surface' }}">{{ number_format($score, 0, ',', '.') }} <span class="text-[11px] font-normal text-on-surface-variant">/ {{ number_format($attempt->maxScore(), 0, ',', '.') }}</span></div>
                                <div class="text-[10px] font-bold {{ $passed ? 'text-pass-green' : 'text-amber-600' }}">{{ $passed ? 'Di atas Ambang Batas' : 'Belum memenuhi SKD' }}</div>
                            </td>
                            <td class="px-4 py-3 font-mono text-[12px] text-on-surface">{{ $attempt->durationMinutes() }} menit</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-bold {{ $passed ? 'border-emerald-200 bg-emerald-50 text-pass-green' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $passed ? 'bg-pass-green' : 'bg-amber-500' }}"></span>
                                    {{ $passed ? 'Lolos Passing Grade' : 'Perlu Perbaikan' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-[12px] text-on-surface-variant">
                                Belum ada tryout yang diselesaikan peserta.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-col items-center justify-between gap-3 border-t border-border-subtle bg-white p-4 sm:flex-row">
            <div class="text-[12px] text-on-surface-variant">
                Menampilkan <span class="font-bold text-on-surface">{{ $recentAttempts->count() }}</span> dari <span class="font-bold text-on-surface">{{ number_format($totalAttempts, 0, ',', '.') }}</span> sesi ujian terdata
            </div>
            <a href="{{ route('participants') }}" wire:navigate class="inline-flex h-8 items-center gap-1 rounded-lg border border-border-subtle bg-surface px-2.5 text-[12px] font-medium text-on-surface transition-colors hover:bg-surface-subtle">
                <span>Buka Data Peserta</span>
                <span class="material-symbols-outlined text-[16px] leading-none">chevron_right</span>
            </a>
        </div>
    </div>
</div>
