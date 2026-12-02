<?php

use App\Models\Participant;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.landing', ['title' => 'Pilih Paket Belajar & Simulasi CASN CPNS 2025 — ASNVERSE'])] class extends Component
{
    /**
     * Plan slug the authenticated member currently owns.
     */
    public string $currentPlanKey = 'free';

    public function mount(): void
    {
        if (auth()->check()) {
            $this->currentPlanKey = $this->resolveCurrentPlanKey();
        }
    }

    /**
     * Whether the visitor is a signed-in member.
     */
    public function isMember(): bool
    {
        return auth()->check();
    }

    /**
     * Destination of a package card call to action.
     */
    public function planCtaUrl(string $planKey): string
    {
        if (! $this->isMember()) {
            return route('register');
        }

        return $planKey === 'free' ? route('member.dashboard') : route('member.checkout', $planKey);
    }

    /**
     * Resolve the member's package from their participant record.
     */
    protected function resolveCurrentPlanKey(): string
    {
        $tier = Participant::query()
            ->where('email', auth()->user()?->email)
            ->value('tier');

        $key = $tier === 'trial' ? 'free' : $tier;

        return is_string($key) && array_key_exists($key, config('plans')) ? $key : 'free';
    }

    /**
     * Pricing tiers shown on the comparison grid.
     *
     * @return array<int, array<string, mixed>>
     */
    public function plans(): array
    {
        return collect(config('plans'))
            ->map(fn (array $plan, string $key): array => ['key' => $key] + $plan)
            ->values()
            ->all();
    }

    public function rupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }


    /**
     * @return array<string, mixed>
     */
    public function currentPlan(): array
    {
        return ['key' => $this->currentPlanKey] + config('plans.'.$this->currentPlanKey);
    }

    /**
     * The next plan above the member's current package, or null on the top tier.
     *
     * @return array<string, mixed>|null
     */
    public function upgradePlan(): ?array
    {
        $order = array_keys(config('plans'));
        $index = array_search($this->currentPlanKey, $order, true);
        $nextKey = $index === false ? null : ($order[$index + 1] ?? null);

        return $nextKey === null ? null : ['key' => $nextKey] + config('plans.'.$nextKey);
    }

    /**
     * @return array{position: int, total: int, percent: int}
     */
    public function packagePosition(): array
    {
        $order = array_keys(config('plans'));
        $index = array_search($this->currentPlanKey, $order, true);
        $position = $index === false ? 1 : $index + 1;

        return [
            'position' => $position,
            'total' => count($order),
            'percent' => (int) round(($position / max(count($order), 1)) * 100),
        ];
    }

    /**
     * Included features the next plan unlocks that the current package does not have.
     *
     * @return array<int, string>
     */
    public function upgradeHighlights(): array
    {
        $upgradePlan = $this->upgradePlan();

        if ($upgradePlan === null) {
            return [];
        }

        $currentFeatures = collect(config('plans.'.$this->currentPlanKey.'.features', []))
            ->where('included', true)
            ->pluck('text')
            ->all();

        return collect($upgradePlan['features'])
            ->where('included', true)
            ->pluck('text')
            ->reject(fn (string $feature): bool => in_array($feature, $currentFeatures, true))
            ->take(3)
            ->values()
            ->all();
    }

    /**
     * Feature matrix comparing the four plans.
     *
     * @return array<int, array{title: string, rows: array<int, array{label: string, values: array<int, string|bool|null>}>}>
     */
    public function comparisonSections(): array
    {
        return [
            [
                'title' => '1. Bank Soal & Simulasi CAT BKN',
                'rows' => [
                    [
                        'label' => 'Jumlah Paket Tryout CAT SKD (110 Soal)',
                        'values' => ['1 Paket', '10 Paket', '35 Paket', '50+ Paket'],
                    ],
                    [
                        'label' => 'Timer & Navigasi Persis Sistem CAT BKN',
                        'values' => [true, true, true, true],
                    ],
                    [
                        'label' => 'Bank Soal Khusus SKB Instansi (Kemenkeu, Kemenkumham, dll)',
                        'values' => [null, null, null, 'Tersedia (30+ Bidang)'],
                    ],
                ],
            ],
            [
                'title' => '2. Diagnostik Berbasis AI & Analisis Nilai',
                'rows' => [
                    [
                        'label' => 'AI Diagnosa Kelemahan Subtes (TWK, TIU, TKP)',
                        'values' => [false, false, true, true],
                    ],
                    [
                        'label' => 'Grafik Histori & Progres Skor Berkala',
                        'values' => [false, true, true, true],
                    ],
                ],
            ],
            [
                'title' => '3. Ranking Nasional & Event Akbar',
                'rows' => [
                    [
                        'label' => 'Filter Ranking Berdasarkan Formasi Instansi',
                        'values' => [false, false, true, true],
                    ],
                    [
                        'label' => 'Tiket Tryout Akbar Nasional',
                        'values' => [null, 'Beli Terpisah', '3x Event Gratis', 'Unlimited'],
                    ],
                ],
            ],
            [
                'title' => '4. Mentoring & Dukungan Langsung',
                'rows' => [
                    [
                        'label' => 'Video Trik & Jalan Pintas Pembahasan Soal',
                        'values' => [false, false, true, true],
                    ],
                    [
                        'label' => 'Kelas Live Zoom Mingguan Bareng Asesor',
                        'values' => [null, null, null, '16x Sesi Interaktif'],
                    ],
                    [
                        'label' => 'Garansi Perpanjangan Gratis Bila Tidak Lolos Passing Grade',
                        'values' => [null, null, null, 'Garansi 100%'],
                    ],
                ],
            ],
        ];
    }
}; ?>

@php
    $user = auth()->user();
@endphp

<div class="flex min-h-screen w-full flex-col bg-white text-on-surface" data-motion-page>
    {{-- Navbar --}}
    <header data-landing-header class="sticky top-0 z-40 w-full border-b border-outline-variant/60 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2.5">
                    <img src="{{ asset('images/brand/logo-96.png') }}" alt="Logo ASNVERSE" class="h-9 w-9 rounded-xl shadow-sm">
                    <div class="flex flex-col">
                        <span class="text-lg leading-tight font-bold tracking-tight text-on-surface">ASNVERSE</span>
                        <span class="text-[11px] font-medium text-on-surface-variant">Portal CASN Indonesia</span>
                    </div>
                </a>
            </div>

            <div class="flex items-center gap-4">
                @auth
                    <div class="hidden items-center gap-2 rounded-full border border-secondary-fixed-dim bg-secondary-fixed/40 px-3 py-1 text-[11px] font-semibold text-on-secondary-fixed sm:flex">
                        <span class="material-symbols-outlined text-[16px] text-secondary">schedule</span>
                        <span>Sisa Trial: 1x Tryout</span>
                    </div>

                    <div class="hidden h-5 w-px bg-outline-variant sm:block"></div>

                    <div class="flex items-center gap-3">
                        <div class="hidden text-right sm:block">
                            <p class="text-xs leading-tight font-semibold text-on-surface">{{ $user->name }}</p>
                            <p class="text-[11px] text-on-surface-variant">Peserta Terdaftar</p>
                        </div>
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-xs font-semibold text-on-primary shadow-sm">{{ $user->initials() }}</div>
                    </div>
                @else
                    <a href="{{ route('login') }}" wire:navigate class="hidden items-center justify-center rounded-xl px-4 py-2 text-xs font-semibold text-on-surface transition-colors hover:bg-surface-container-low hover:text-primary-container sm:inline-flex">Masuk</a>
                    <a href="{{ route('register') }}" wire:navigate class="inline-flex items-center justify-center rounded-xl bg-primary-container px-4 py-2 text-xs font-bold text-on-primary shadow-sm transition-colors hover:bg-primary">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="w-full flex-1 bg-surface-container-low py-8 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Hero --}}
            <div class="mx-auto mb-12 max-w-3xl text-center sm:mb-16">
                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-primary-fixed-dim bg-primary-fixed/50 px-3 py-1 text-[11px] font-semibold text-on-primary-fixed">
                    <span class="material-symbols-outlined text-[16px] text-primary-container">verified</span>
                    <span>Standar Resmi KepmenPAN-RB 2025</span>
                </div>
                <h1 class="mb-3 text-2xl leading-tight font-extrabold tracking-tight text-on-surface sm:text-4xl">
                    Pilih Paket Belajar Sesuai Target NIP CPNS 2025
                </h1>
                <p class="text-sm leading-relaxed text-on-surface-variant sm:text-base">
                    Tingkatkan peluang lolos dengan simulasi CAT BKN presisi tinggi, bank soal asesmen terverifikasi, dan diagnosa kelemahan berbasis AI.
                </p>
            </div>

            @php
                $currentPlan = $this->currentPlan();
                $upgradePlan = $this->upgradePlan();
                $position = $this->packagePosition();
                $highlights = $this->upgradeHighlights();
                $tierNames = ['free' => 'Free', 'bronze' => 'Bronze', 'silver' => 'Silver', 'gold' => 'Gold'];
            @endphp

            @auth
            {{-- Posisi paket saat ini & iklan upgrade --}}
            <section class="mb-10 overflow-hidden rounded-2xl border border-outline-variant/70 bg-white shadow-sm" data-reveal>
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    <div class="border-b border-outline-variant/60 bg-white p-6 lg:col-span-5 lg:border-r lg:border-b-0">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Posisi Paket Kamu Saat Ini</span>
                            <span class="inline-flex items-center gap-1 rounded-full border border-primary-fixed-dim bg-primary-fixed/60 px-2.5 py-1 text-[10px] font-bold text-on-primary-fixed">
                                <span class="material-symbols-outlined fill text-[14px] text-primary-container">verified</span>
                                Aktif
                            </span>
                        </div>

                        <div class="mt-4 flex items-center gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-container text-on-primary shadow-sm">
                                <span class="material-symbols-outlined text-[22px]">workspace_premium</span>
                            </div>
                            <div>
                                <h2 class="text-lg leading-tight font-bold text-on-surface">{{ $currentPlan['name'] }}</h2>
                                <p class="mt-0.5 text-[11px] font-medium text-on-surface-variant">
                                    {{ $currentPlan['access'] }} &bull; Tingkat {{ $position['position'] }} dari {{ $position['total'] }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <div class="h-2 w-full overflow-hidden rounded-full bg-outline-variant/40">
                                <div class="h-full rounded-full bg-primary-container transition-all duration-500" style="width: {{ $position['percent'] }}%;"></div>
                            </div>
                            <div class="mt-2 grid grid-cols-4 gap-1 text-[10px] font-semibold">
                                @foreach ($tierNames as $tierKey => $tierLabel)
                                    <span @class([
                                        'text-primary' => $tierKey === $currentPlan['key'],
                                        'text-outline' => $tierKey !== $currentPlan['key'],
                                    ])>{{ $tierLabel }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col justify-between gap-5 bg-white p-6 lg:col-span-7">
                        @if ($upgradePlan)
                            <div>
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-primary-fixed-dim bg-primary-fixed/50 px-2.5 py-1 text-[10px] font-bold tracking-wider text-on-primary-fixed uppercase">
                                    <span class="material-symbols-outlined text-[14px]">trending_up</span>
                                    Rekomendasi Upgrade
                                </span>
                                <h2 class="mt-3 text-lg font-extrabold tracking-tight text-on-surface sm:text-xl">
                                    Buka fitur {{ $upgradePlan['name'] }} dan naikkan peluang lolosmu.
                                </h2>
                                <p class="mt-1.5 text-xs leading-relaxed text-on-surface-variant">{{ $upgradePlan['desc'] }}</p>

                                <ul class="mt-4 grid grid-cols-1 gap-2 text-[11px] font-medium text-on-surface-variant sm:grid-cols-2">
                                    @foreach ($highlights as $highlight)
                                        <li class="flex items-start gap-1.5">
                                            <span class="material-symbols-outlined mt-px shrink-0 text-[15px] text-primary-container">check_circle</span>
                                            <span>{{ $highlight }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="flex flex-col justify-between gap-3 border-t border-outline-variant/60 pt-4 sm:flex-row sm:items-center">
                                <div>
                                    <div class="flex flex-wrap items-baseline gap-2">
                                        <span class="text-2xl font-extrabold tracking-tight text-on-surface">{{ $this->rupiah($upgradePlan['price']) }}</span>
                                        @if ($upgradePlan['list_price'])
                                            <span class="text-xs font-medium text-on-surface-variant line-through">{{ $this->rupiah($upgradePlan['list_price']) }}</span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-on-surface-variant">Sekali bayar, akses aktif otomatis &amp; langsung bisa dipakai.</p>
                                </div>
                                <a
                                    href="{{ route('member.checkout', $upgradePlan['key']) }}"
                                    wire:navigate
                                    class="flex shrink-0 items-center justify-center gap-1.5 rounded-xl bg-primary px-4 py-2.5 text-xs font-bold text-on-primary shadow-sm transition-colors hover:bg-primary-container"
                                >
                                    <span>Upgrade ke {{ $tierNames[$upgradePlan['key']] }}</span>
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        @else
                            <div>
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-primary-fixed-dim bg-primary-fixed/50 px-2.5 py-1 text-[10px] font-bold tracking-wider text-on-primary-fixed uppercase">
                                    <span class="material-symbols-outlined text-[14px]">workspace_premium</span>
                                    Paket Tertinggi
                                </span>
                                <h2 class="mt-3 text-lg font-extrabold tracking-tight text-on-surface sm:text-xl">
                                    Kamu sudah di {{ $currentPlan['name'] }}, paket paling lengkap.
                                </h2>
                                <p class="mt-1.5 text-xs leading-relaxed text-on-surface-variant">
                                    Seluruh fitur sudah terbuka — lanjutkan latihan, ikuti kelas live, dan gunakan garansi perpanjangan bila belum lolos passing grade.
                                </p>
                            </div>

                            <div class="border-t border-outline-variant/60 pt-4">
                                <a href="{{ route('member.dashboard') }}" wire:navigate class="flex items-center justify-center gap-1.5 rounded-xl bg-primary px-4 py-2.5 text-xs font-bold text-on-primary shadow-sm transition-colors hover:bg-primary-container sm:w-auto">
                                    <span>Lanjut Belajar</span>
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
            @else
                {{-- Ajak pengunjung memulai dari paket Free --}}
                <section class="mb-10 overflow-hidden rounded-2xl border border-outline-variant/70 bg-white shadow-sm" data-reveal>
                    <div class="flex flex-col items-start justify-between gap-5 bg-gradient-to-br from-primary-container to-primary p-6 text-on-primary sm:flex-row sm:items-center">
                        <div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-bold tracking-wider uppercase">
                                <span class="material-symbols-outlined text-[14px]">rocket_launch</span>
                                Mulai Gratis
                            </span>
                            <h2 class="mt-3 text-lg font-extrabold tracking-tight sm:text-xl">Belum punya paket? Mulai dari Paket Free.</h2>
                            <p class="mt-1.5 max-w-2xl text-xs leading-relaxed text-primary-fixed">
                                Daftar akun gratis untuk mencoba 1 paket simulasi SKD lengkap. Naikkan ke Bronze, Silver, atau Gold kapan saja sesuai target formasi kamu.
                            </p>
                        </div>
                        <a href="{{ route('register') }}" wire:navigate class="flex shrink-0 items-center justify-center gap-1.5 rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-primary shadow-sm transition-colors hover:bg-primary-fixed">
                            <span>Daftar Gratis</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                </section>
            @endauth

            {{-- Pricing cards --}}
            <div class="mb-16 grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-4" data-reveal-group>
                @foreach ($this->plans() as $plan)
                    @php($isCurrent = $this->isMember() && $plan['key'] === $currentPlan['key'])

                    <div @class([
                        'relative flex flex-col justify-between rounded-2xl bg-white p-6 transition-shadow',
                        'border-2 border-primary shadow-lg' => $isCurrent,
                        'border-2 border-primary-container shadow-lg hover:shadow-xl' => $plan['highlighted'] && ! $isCurrent,
                        'border border-outline-variant/70 shadow-sm hover:shadow-md' => ! $plan['highlighted'] && ! $isCurrent,
                    ])>
                        @if ($isCurrent || $plan['highlighted'])
                            <div @class([
                                'absolute -top-3.5 left-1/2 flex -translate-x-1/2 items-center gap-1 rounded-full px-3 py-1 text-[11px] font-bold tracking-wide whitespace-nowrap shadow-sm',
                                'bg-primary text-on-primary' => $isCurrent,
                                'bg-primary-container text-on-primary' => ! $isCurrent,
                            ])>
                                @if ($isCurrent)
                                    <span class="material-symbols-outlined fill text-[14px]">verified</span>
                                    <span>PAKET AKTIF KAMU</span>
                                @else
                                    <span class="material-symbols-outlined fill text-[14px]">star</span>
                                    <span>REKOMENDASI TERBAIK</span>
                                @endif
                            </div>
                        @endif

                        <div>
                            <div @class(['mb-3 flex items-center justify-between', 'mt-1' => $isCurrent || $plan['highlighted']])>
                                <span @class([
                                    'rounded-md px-2.5 py-1 text-xs font-semibold',
                                    'bg-surface-container text-on-surface-variant' => $plan['key'] === 'free',
                                    'bg-secondary-fixed text-on-secondary-fixed' => $plan['key'] === 'bronze',
                                    'bg-primary-fixed text-on-primary-fixed' => $plan['key'] === 'silver',
                                    'bg-tertiary-fixed text-on-tertiary-fixed' => $plan['key'] === 'gold',
                                ])>{{ $plan['eyebrow'] }}</span>
                                <span @class([
                                    'text-xs font-semibold text-on-surface-variant',
                                    'text-primary-container font-bold' => $plan['highlighted'],
                                ])>{{ $plan['access_short'] }}</span>
                            </div>

                            <h3 class="mb-1 text-lg font-bold text-on-surface">{{ $plan['name'] }}</h3>
                            <p class="mb-5 min-h-[36px] text-xs leading-relaxed text-on-surface-variant">{{ $plan['desc'] }}</p>

                            <div class="mb-6 flex flex-wrap items-baseline gap-2 border-b border-outline-variant/40 pb-4">
                                <span @class([
                                    'text-3xl font-extrabold',
                                    'text-on-surface' => ! $plan['highlighted'],
                                    'text-primary-container' => $plan['highlighted'],
                                ])>{{ $this->rupiah($plan['price']) }}</span>

                                @if ($plan['list_price'])
                                    <span class="text-xs text-outline line-through">{{ $this->rupiah($plan['list_price']) }}</span>
                                @endif

                                @if ($plan['badge'])
                                    <span @class([
                                        'rounded px-1.5 py-0.5 text-[10px] font-bold',
                                        'bg-primary-fixed text-on-primary-fixed' => $plan['key'] === 'free',
                                        'bg-primary-fixed-dim text-on-primary-fixed' => $plan['highlighted'],
                                    ])>{{ $plan['badge'] }}</span>
                                @endif
                            </div>

                            <p @class([
                                'mb-3 text-[11px] font-bold uppercase tracking-wider',
                                'text-primary' => $plan['highlighted'],
                                'text-on-surface' => ! $plan['highlighted'],
                            ])>{{ $plan['included_label'] }}</p>

                            <ul @class(['mb-6 space-y-3 text-xs', 'text-on-surface' => $plan['highlighted'], 'text-on-surface-variant' => ! $plan['highlighted']])>
                                @foreach (array_slice($plan['features'], 0, 5) as $feature)
                                    <li @class(['flex items-start gap-2.5', 'text-outline' => ! $feature['included']])>
                                        @if ($feature['included'])
                                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-primary-container">check</span>
                                        @else
                                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-outline-variant">close</span>
                                        @endif
                                        <span @class(['line-through' => ! $feature['included']])>{{ $feature['text'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="border-t border-outline-variant/40 pt-4">
                            @if ($isCurrent)
                                <a
                                    href="{{ route('member.dashboard') }}"
                                    wire:navigate
                                    class="flex w-full items-center justify-center gap-1.5 rounded-xl border border-primary-fixed-dim bg-primary-fixed/40 px-4 py-2.5 text-xs font-bold text-on-primary-fixed transition-colors hover:bg-primary-fixed"
                                >
                                    <span class="material-symbols-outlined text-[16px] text-primary-container">check_circle</span>
                                    <span>Paket Aktif — Masuk Dashboard</span>
                                </a>
                            @else
                                <a
                                    href="{{ $this->planCtaUrl($plan['key']) }}"
                                    wire:navigate
                                    @class([
                                        'flex w-full items-center justify-center gap-1.5 rounded-xl px-4 py-2.5 text-xs font-bold transition-colors',
                                        'bg-surface-container text-on-surface hover:bg-surface-container-high' => $plan['key'] === 'free',
                                        'bg-primary text-on-primary hover:bg-primary-container' => $plan['key'] === 'bronze',
                                        'bg-primary-container text-on-primary shadow-sm hover:bg-primary' => $plan['highlighted'],
                                        'bg-primary text-on-primary hover:bg-primary-container' => $plan['key'] === 'gold',
                                    ])
                                >
                                    <span>{{ $plan['cta'] }}</span>
                                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                                </a>
                            @endif
                            <p @class([
                                'mt-2 text-center text-[10px] font-medium',
                                'text-primary-container' => $plan['highlighted'],
                                'text-outline' => ! $plan['highlighted'],
                            ])>{{ $plan['footnote'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Trust & metrics --}}
            <div class="mb-16 rounded-2xl border border-outline-variant/70 bg-white p-8 shadow-sm" data-reveal>
                <div class="grid grid-cols-2 gap-6 divide-y divide-outline-variant/40 text-center md:grid-cols-4 md:divide-x md:divide-y-0">
                    <div class="pt-2 md:pt-0">
                        <p class="text-3xl font-extrabold tracking-tight text-on-surface">142.800+</p>
                        <p class="mt-1 text-xs font-medium text-on-surface-variant">Peserta Tryout Nasional</p>
                    </div>
                    <div class="pt-4 md:pt-0">
                        <p class="text-3xl font-extrabold tracking-tight text-primary-container">84,6%</p>
                        <p class="mt-1 text-xs font-medium text-on-surface-variant">Lolos Passing Grade SKD</p>
                    </div>
                    <div class="pt-4 md:pt-0">
                        <p class="text-3xl font-extrabold tracking-tight text-on-surface">5.200+</p>
                        <p class="mt-1 text-xs font-medium text-on-surface-variant">Bank Soal Terupdate 2025</p>
                    </div>
                    <div class="pt-4 md:pt-0">
                        <div class="flex items-center justify-center gap-1">
                            <span class="text-3xl font-extrabold tracking-tight text-on-surface">4.9</span>
                            <span class="text-lg font-bold text-outline">/ 5.0</span>
                        </div>
                        <p class="mt-1 text-xs font-medium text-on-surface-variant">Rating dari 12.000+ Ulasan</p>
                    </div>
                </div>
            </div>

            {{-- Comparison table --}}
            <div id="matriks-paket" class="mb-12 overflow-hidden rounded-2xl border border-outline-variant/70 bg-white shadow-sm" data-reveal>
                <div class="flex flex-col justify-between gap-4 border-b border-outline-variant/60 p-6 md:flex-row md:items-center">
                    <div>
                        <span class="text-xs font-bold tracking-wider text-primary-container uppercase">Transparansi Fitur</span>
                        <h2 class="mt-0.5 text-xl font-bold text-on-surface">Komparasi Detail Fasilitas Paket</h2>
                        <p class="mt-1 text-xs text-on-surface-variant">Periksa kelengkapan setiap modul agar persiapan Anda terarah dan tepat sasaran.</p>
                    </div>
                    <div class="inline-flex items-center gap-1.5 self-start rounded-lg border border-outline-variant/70 bg-surface-container-low px-3 py-1.5 text-xs font-medium text-on-surface-variant md:self-auto">
                        <span class="material-symbols-outlined text-[16px] text-primary-container">sync</span>
                        <span>KepmenPAN-RB Standar Terkini</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[720px] text-left text-xs">
                        <thead>
                            <tr class="border-b border-outline-variant/60 bg-surface-container-low">
                                <th class="px-6 py-4 text-xs font-bold text-on-surface-variant">Fitur &amp; Instrumen Belajar</th>
                                <th class="w-28 px-4 py-4 text-center text-xs font-bold text-on-surface-variant">Free</th>
                                <th class="w-32 px-4 py-4 text-center text-xs font-bold text-on-surface-variant">Bronze</th>
                                <th class="w-36 border-x border-primary-fixed/50 bg-primary-fixed/40 px-4 py-4 text-center text-xs font-bold text-primary">Silver Intensif</th>
                                <th class="w-36 px-4 py-4 text-center text-xs font-bold text-on-surface-variant">Gold VIP</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/40">
                            @foreach ($this->comparisonSections() as $section)
                                <tr class="bg-surface-container-low/70">
                                    <td colspan="5" class="px-6 py-2.5 text-[11px] font-bold tracking-wider text-on-surface uppercase">{{ $section['title'] }}</td>
                                </tr>

                                @foreach ($section['rows'] as $row)
                                    <tr class="transition-colors hover:bg-surface-container-low/60">
                                        <td class="px-6 py-3.5 font-medium text-on-surface-variant">{{ $row['label'] }}</td>

                                        @foreach ($row['values'] as $index => $value)
                                            <td @class([
                                                'px-4 py-3.5 text-center',
                                                'border-x border-primary-fixed/50 bg-primary-fixed/20' => $index === 2,
                                            ])>
                                                @if ($value === true)
                                                    <span class="material-symbols-outlined text-[16px] text-primary-container">check</span>
                                                @elseif ($value === false || $value === null)
                                                    <span class="font-bold text-outline-variant">-</span>
                                                @else
                                                    <span @class([
                                                        'font-bold text-primary' => $index === 2,
                                                        'font-medium text-on-surface-variant' => $index !== 2,
                                                    ])>{{ $value }}</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="w-full border-t border-outline-variant/60 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-6 text-[11px] text-on-surface-variant sm:flex-row sm:px-6 lg:px-8">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/brand/logo-96.png') }}" alt="Logo ASNVERSE" class="h-5 w-5 rounded">
                <span>© 2025 ASNVERSE Indonesia. Hak Cipta Dilindungi Undang-Undang.</span>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-4">
                <div class="flex items-center gap-1.5 rounded-full bg-surface-container px-2.5 py-1 font-medium text-on-surface-variant">
                    <span class="h-2 w-2 rounded-full bg-primary-container"></span>
                    <span>Sinkronisasi CAT BKN: Aktif (v2.4.1)</span>
                </div>
                <a href="#" class="font-medium transition-colors hover:text-primary">Bantuan Teknis</a>
                <a href="#" class="font-medium transition-colors hover:text-primary">Syarat &amp; Ketentuan</a>
            </div>
        </div>
    </footer>
</div>
