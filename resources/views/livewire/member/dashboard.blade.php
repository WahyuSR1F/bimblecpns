<?php

use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.member', ['title' => 'Dashboard Peserta — ASNVERSE'])] class extends Component
{
    /**
     * Baris peserta yang tertaut ke akun ini (via email), bila ada.
     */
    public function participant(): ?Participant
    {
        $email = auth()->user()?->email;

        if ($email === null) {
            return null;
        }

        return Participant::query()->where('email', $email)->first();
    }

    /**
     * Kunci paket aktif peserta, dipetakan ke config plans.
     */
    public function planKey(): string
    {
        $tier = $this->participant()?->tier;
        $key = $tier === null || $tier === 'trial' ? 'free' : $tier;

        return array_key_exists($key, config('plans')) ? $key : 'free';
    }

    /**
     * @return array<string, mixed>
     */
    public function plan(): array
    {
        return ['key' => $this->planKey()] + config('plans.'.$this->planKey());
    }

    /**
     * Enam tryout terakhir yang sudah selesai (urut lama ke baru untuk grafik).
     *
     * @return Collection<int, ExamAttempt>
     */
    public function attempts(): Collection
    {
        return ExamAttempt::query()
            ->where('user_id', auth()->id())
            ->whereNotNull('completed_at')
            ->orderByDesc('completed_at')
            ->limit(6)
            ->get()
            ->reverse()
            ->values();
    }

    /**
     * Tryout terakhir berdasarkan waktu selesai.
     */
    public function latestAttempt(): ?ExamAttempt
    {
        return ExamAttempt::query()
            ->where('user_id', auth()->id())
            ->whereNotNull('completed_at')
            ->orderByDesc('completed_at')
            ->first();
    }

    /**
     * Kategori subtes aktif beserta passing grade dari database.
     *
     * @return Collection<int, ExamCategory>
     */
    public function categories(): Collection
    {
        return ExamCategory::query()->active()->ordered()->get();
    }

    public function passingGradeTotal(): int
    {
        $categories = $this->categories();

        if ($categories->isEmpty()) {
            return array_sum(ExamAttempt::PASSING_GRADES);
        }

        return (int) $categories->sum('passing_grade');
    }

    /**
     * Rata-rata skor seluruh tryout yang sudah selesai.
     */
    public function averageScore(): ?float
    {
        $values = ExamAttempt::query()
            ->where('user_id', auth()->id())
            ->whereNotNull('completed_at')
            ->selectRaw('twk_score + tiu_score + tkp_score as total')
            ->pluck('total');

        if ($values->isEmpty()) {
            return null;
        }

        return round((float) $values->avg(), 1);
    }

    /**
     * Selisih skor tryout terakhir terhadap rata-rata tryout sebelumnya.
     */
    public function scoreDelta(): ?int
    {
        $attempts = $this->attempts();

        if ($attempts->count() < 2) {
            return null;
        }

        $latest = $attempts->last();
        $previousAverage = $attempts->slice(0, -1)->avg(fn (ExamAttempt $attempt): int => $attempt->totalScore());

        return $latest->totalScore() - (int) round((float) $previousAverage);
    }

    /**
     * Posisi pengguna di leaderboard nasional berdasarkan skor terbaik.
     *
     * @return array{rank: int, total: int, score: int}|null
     */
    public function standing(): ?array
    {
        $best = ExamAttempt::query()
            ->where('user_id', auth()->id())
            ->whereNotNull('completed_at')
            ->selectRaw('twk_score + tiu_score + tkp_score as total')
            ->orderByDesc('total')
            ->value('total');

        if ($best === null) {
            return null;
        }

        return [
            'rank' => Participant::query()
                ->active()
                ->whereRaw('(twk_score + tiu_score + tkp_score) > ?', [(int) $best])
                ->count() + 1,
            'total' => Participant::query()->active()->count() + 1,
            'score' => (int) $best,
        ];
    }

    /**
     * Dua subtes dengan akurasi terendah pada tryout terakhir.
     *
     * @return array<int, array{code: string, name: string, accuracy: float, correct: int, total: int}>
     */
    public function weakSpots(): array
    {
        $attempt = $this->latestAttempt();

        if ($attempt === null) {
            return [];
        }

        $rows = [];

        foreach ($this->categories() as $category) {
            $total = $attempt->totalFor($category->code);

            if ($total <= 0) {
                continue;
            }

            $correct = $attempt->correctFor($category->code);

            $rows[] = [
                'code' => $category->code,
                'name' => $category->name,
                'accuracy' => round(($correct / $total) * 100, 1),
                'correct' => $correct,
                'total' => $total,
            ];
        }

        usort($rows, fn (array $a, array $b): int => $a['accuracy'] <=> $b['accuracy']);

        return array_slice($rows, 0, 2);
    }

    /**
     * Geometri grafik tren skor untuk SVG (viewBox 680 x 190).
     *
     * @return array{points: array<int, array{x: float, y: float, score: int, label: string}>, passingGrade: int, passingY: float, polygon: string, polyline: string, max: int, average: float, count: int}
     */
    public function trend(): array
    {
        $attempts = $this->attempts();
        $count = $attempts->count();
        $ceiling = max(550, (int) $attempts->max(fn (ExamAttempt $attempt): int => $attempt->totalScore()) ?: 0);

        $toY = fn (int $score): float => round(175 - ($score / $ceiling) * 155, 1);

        $points = $attempts->values()->map(function (ExamAttempt $attempt, int $index) use ($count, $toY): array {
            $x = $count <= 1 ? 340 : round(60 + ($index * (580 / ($count - 1))), 1);

            return [
                'x' => $x,
                'y' => $toY($attempt->totalScore()),
                'score' => $attempt->totalScore(),
                'label' => $attempt->title,
            ];
        })->all();

        $polyline = collect($points)->map(fn (array $point): string => $point['x'].','.$point['y'])->implode(' ');

        $polygon = $points === []
            ? ''
            : $polyline.' '.end($points)['x'].',175 '.$points[0]['x'].',175';

        return [
            'points' => $points,
            'passingGrade' => $this->passingGradeTotal(),
            'passingY' => $toY($this->passingGradeTotal()),
            'polygon' => $polygon,
            'polyline' => $polyline,
            'max' => (int) $attempts->max(fn (ExamAttempt $attempt): int => $attempt->totalScore()),
            'average' => round((float) $attempts->avg(fn (ExamAttempt $attempt): int => $attempt->totalScore()), 1),
            'count' => $count,
        ];
    }

    /**
     * Event & challenge yang sedang aktif dari admin (status live).
     *
     * @return Collection<int, Event>
     */
    public function liveEvents(): Collection
    {
        return Event::query()
            ->live()
            ->orderBy('starts_at')
            ->get();
    }
}; ?>

@php
    $user = auth()->user();
    $plan = $this->plan();
    $participant = $this->participant();
    $latest = $this->latestAttempt();
    $latestScore = $latest?->totalScore();
    $latestMax = $latest?->maxScore() ?? 550;
    $accuracy = $latest?->accuracy();
    $delta = $this->scoreDelta();
    $standing = $this->standing();
    $categories = $this->categories();
    $passingTotal = $this->passingGradeTotal();
    $trend = $this->trend();
    $weakSpots = $this->weakSpots();
    $average = $this->averageScore();
    $targetAgency = $participant?->target_agency ?: $user->target_agency;
    $targetPosition = $participant?->target_position;
    $subtestsPassed = $latest === null
        ? 0
        : $categories->filter(fn ($category) => $latest->scoreFor($category->code) >= $category->passing_grade)->count();
@endphp

<div class="space-y-6">
<!-- Hero banner -->
<section class="rounded-xl bg-white border border-slate-200/80 p-6 shadow-sm flex flex-col xl:flex-row items-stretch justify-between gap-6">
    <div class="flex-1 flex flex-col justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200/60 text-amber-800 text-xs font-semibold">
                    <svg class="w-3 h-3 text-amber-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 3c0 .6-.4 1-1 1H6c-.6 0-1-.4-1-1v-1h14v1z"></path>
                    </svg>
                    {{ $plan['name'] }} CASN 2025
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-blue-50 border border-blue-100 text-blue-800 text-xs font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#0B5CF5]"></span>
                    Terverifikasi Sistem CAT BKN
                </span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Selamat Datang Kembali, {{ $user->name }} 👋
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 max-w-2xl mt-1.5 leading-relaxed">
                @if ($latest === null)
                    Belum ada tryout tersimpan di akun Anda. Mulai simulasi CAT pertama untuk melihat skor, status passing grade, dan analisis kelemahan subtes secara otomatis.
                @else
                    Tryout terakhir <strong class="text-slate-800 font-semibold">{{ $latest->title }}</strong> menghasilkan skor
                    <strong class="text-[#0B5CF5] font-semibold">{{ number_format($latestScore, 0, ',', '.') }} poin</strong>
                    dari ambang batas SKD {{ $passingTotal }} poin.
                    @if ($standing !== null)
                        Posisi Anda saat ini peringkat <strong class="text-[#0B5CF5] font-semibold">#{{ number_format($standing['rank'], 0, ',', '.') }}</strong> dari {{ number_format($standing['total'], 0, ',', '.') }} peserta.
                    @endif
                @endif
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 pt-1">
            <a href="{{ route('member.simulation') }}" wire:navigate class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#0B5CF5] hover:bg-blue-900 text-white text-xs font-bold shadow-xs transition-all">
                <svg class="w-4 h-4 fill-current text-white" viewBox="0 0 24 24">
                    <polygon points="5 3 19 12 5 21 5 3"></polygon>
                </svg>
                <span>Mulai Tryout Hari Ini</span>
            </a>
            <a href="{{ route('member.results') }}" wire:navigate class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200/80 text-slate-700 text-xs font-semibold transition-colors">
                <svg class="w-4 h-4 text-[#0B5CF5]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <span>Hasil &amp; Analisis Tryout</span>
            </a>
            <a href="{{ route('member.leaderboard') }}" wire:navigate class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200/80 text-slate-700 text-xs font-semibold transition-colors">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <span>Leaderboard Nasional</span>
            </a>
        </div>
    </div>

    <div class="xl:w-[380px] shrink-0 rounded-xl bg-slate-50 border border-slate-200/70 p-4 flex flex-col justify-between gap-3">
        <div>
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Formasi Impian Pelamar</span>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#0B5CF5] text-white">{{ $participant?->package?->name ?? $participant?->tierLabel() ?? ucfirst($plan['key']) }}</span>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg bg-white border border-slate-200/80 flex items-center justify-center shrink-0 shadow-2xs">
                    <svg class="w-5 h-5 text-[#0B5CF5]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    @if ($targetAgency || $targetPosition)
                        <p class="text-xs font-bold text-slate-900 leading-tight truncate">
                            {{ $targetAgency ?: 'Instansi belum diatur' }}{{ $targetPosition ? ' — '.$targetPosition : '' }}
                        </p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Target formasi tersimpan di profil akun Anda</p>
                    @else
                        <p class="text-xs font-bold text-slate-900 leading-tight truncate">Belum diatur</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Lengkapi instansi &amp; jabatan target di pengaturan akun</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="rounded-lg bg-white border border-slate-200/80 p-3 shadow-2xs flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-md bg-amber-50 border border-amber-200/60 flex items-center justify-center text-amber-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div>
                    <span class="text-[10px] text-slate-500 font-medium block">Masa Aktif Paket</span>
                    <span class="text-xs font-bold text-slate-800">
                        {{ $participant?->active_until ? 's.d. '.$participant->active_until->translatedFormat('d M Y') : 'Belum berlangganan' }}
                    </span>
                </div>
            </div>
            <a href="{{ route('member.packages') }}" wire:navigate class="inline-flex px-2 py-1 rounded text-[11px] font-bold bg-amber-100 text-amber-900 border border-amber-200/60 hover:bg-amber-200/70 transition-colors whitespace-nowrap">
                {{ $participant?->active_until ? 'Perpanjang' : 'Pilih Paket' }}
            </a>
        </div>
    </div>
</section>

<!-- KPI cards -->
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="rounded-xl bg-white border border-slate-200/80 p-4 shadow-sm flex flex-col justify-between hover:border-slate-300 transition-colors">
        <div class="flex items-center justify-between text-slate-500">
            <span class="text-xs font-semibold">Skor Terakhir Tryout</span>
            <div class="w-7 h-7 rounded-md bg-slate-50 border border-slate-200/60 flex items-center justify-center text-[#0B5CF5]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
        </div>
        <div class="my-2 flex items-baseline gap-1.5">
            <span class="text-3xl font-extrabold {{ $latest ? 'text-[#0B5CF5]' : 'text-slate-400' }}">{{ $latest ? number_format($latestScore, 0, ',', '.') : '—' }}</span>
            <span class="text-xs text-slate-500 font-medium">/ {{ number_format($latestMax, 0, ',', '.') }} poin</span>
        </div>
        <div class="flex items-center justify-between text-xs pt-2 border-t border-slate-100">
            @if ($delta !== null)
                <span class="inline-flex items-center gap-1 font-bold {{ $delta >= 0 ? 'text-emerald-700' : 'text-rose-600' }} text-[11px]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                        <polyline points="17 6 23 6 23 12"></polyline>
                    </svg>
                    {{ $delta >= 0 ? '+' : '' }}{{ $delta }} vs rata-rata
                </span>
            @else
                <span class="text-[11px] text-slate-500">{{ $latest ? 'Tryout pertama tercatat' : 'Belum ada tryout' }}</span>
            @endif
            @if ($latest)
                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $latest->isPassed() ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/50' : 'bg-amber-50 text-amber-800 border border-amber-200/60' }}">
                    {{ $latest->isPassed() ? 'Lolos PG' : 'Belum Lolos' }}
                </span>
            @endif
        </div>
    </div>

    <div class="rounded-xl bg-white border border-slate-200/80 p-4 shadow-sm flex flex-col justify-between hover:border-slate-300 transition-colors">
        <div class="flex items-center justify-between text-slate-500">
            <span class="text-xs font-semibold">Status Passing Grade</span>
            <div class="w-7 h-7 rounded-md bg-slate-50 border border-slate-200/60 flex items-center justify-center text-[#0B5CF5]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
        </div>
        <div class="my-1.5 space-y-1">
            @forelse ($categories as $category)
                @php
                    $score = $latest?->scoreFor($category->code) ?? 0;
                    $gap = $score - $category->passing_grade;
                @endphp
                <div class="flex items-center justify-between text-[11px]">
                    <span class="text-slate-600 font-medium">{{ $category->code }}: <b class="text-slate-800 font-mono">{{ $score }}</b>/{{ $category->passing_grade }}</span>
                    <span class="{{ $latest === null ? 'text-slate-400' : ($gap >= 0 ? 'text-emerald-700' : 'text-rose-600') }} font-bold">
                        {{ $latest === null ? 'Belum ada data' : ($gap >= 0 ? 'Aman (+'.$gap.')' : 'Kurang '.abs($gap)) }}
                    </span>
                </div>
            @empty
                <p class="text-[11px] text-slate-500">Passing grade belum diatur admin.</p>
            @endforelse
        </div>
        <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden flex">
            <div class="{{ $subtestsPassed === $categories->count() && $categories->isNotEmpty() ? 'bg-emerald-600' : 'bg-[#0B5CF5]' }} h-full rounded-full transition-all" style="width: {{ $categories->isEmpty() ? 0 : (int) round(($subtestsPassed / $categories->count()) * 100) }}%"></div>
        </div>
    </div>

    <div class="rounded-xl bg-white border border-slate-200/80 p-4 shadow-sm flex flex-col justify-between hover:border-slate-300 transition-colors">
        <div class="flex items-center justify-between text-slate-500">
            <span class="text-xs font-semibold">Rasio Akurasi Soal</span>
            <div class="w-7 h-7 rounded-md bg-slate-50 border border-slate-200/60 flex items-center justify-center text-amber-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"></circle>
                    <circle cx="12" cy="12" r="6"></circle>
                    <circle cx="12" cy="12" r="2"></circle>
                </svg>
            </div>
        </div>
        <div class="my-2 flex items-baseline gap-1.5">
            <span class="text-3xl font-extrabold text-slate-900">{{ $accuracy !== null ? number_format($accuracy, 1, ',', '.') : '—' }}{{ $accuracy !== null ? '%' : '' }}</span>
            <span class="text-xs text-slate-500 font-medium">presisi</span>
        </div>
        <div class="flex items-center justify-between text-[11px] text-slate-500 pt-2 border-t border-slate-100">
            <span>{{ number_format($latest?->total_questions ?? 0, 0, ',', '.') }} soal dikerjakan</span>
            <span class="font-bold text-amber-700">{{ number_format($latest?->correct_answers ?? 0, 0, ',', '.') }} Benar</span>
        </div>
    </div>

    <div class="rounded-xl bg-white border border-slate-200/80 p-4 shadow-sm flex flex-col justify-between hover:border-slate-300 transition-colors">
        <div class="flex items-center justify-between text-slate-500">
            <span class="text-xs font-semibold">Peringkat Nasional</span>
            <div class="w-7 h-7 rounded-md bg-slate-50 border border-slate-200/60 flex items-center justify-center text-amber-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
        </div>
        <div class="my-2 flex items-baseline gap-1.5">
            <span class="text-3xl font-extrabold {{ $standing ? 'text-amber-600' : 'text-slate-400' }}">{{ $standing ? '#'.number_format($standing['rank'], 0, ',', '.') : '—' }}</span>
            <span class="text-xs text-slate-500 font-medium">/ {{ number_format($standing['total'] ?? 0, 0, ',', '.') }} Peserta</span>
        </div>
        <div class="flex items-center justify-between text-[11px] pt-2 border-t border-slate-100">
            <span class="text-slate-500">{{ $latest?->title ?? 'Belum ada tryout' }}</span>
            <span class="font-bold text-[#0B5CF5]">{{ $standing ? 'Skor terbaik '.number_format($standing['score'], 0, ',', '.') : 'Mulai tryout' }}</span>
        </div>
    </div>
</section>

<!-- Progress bar -->
@if ($latest)
<div class="rounded-xl bg-white border border-slate-200/80 p-4 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
    <div class="flex items-center gap-3.5 w-full sm:w-auto">
        <div class="w-10 h-10 rounded-lg bg-blue-50 text-[#0B5CF5] flex items-center justify-center shrink-0 border border-blue-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </div>
        <div class="min-w-0">
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-[#0B5CF5] border border-blue-100">Tryout Terakhir</span>
                <span class="text-xs text-slate-500 font-medium">
                    {{ $latest->completed_at?->translatedFormat('d M Y • H:i') }} WIB
                </span>
            </div>
            <h3 class="text-sm font-bold text-slate-900 mt-0.5 truncate">{{ $latest->title }}</h3>
            <div class="flex items-center gap-2.5 mt-1.5">
                @php
                    $progress = $latest->total_questions > 0 ? (int) round(($latest->answered_questions / $latest->total_questions) * 100) : 0;
                @endphp
                <div class="w-36 bg-slate-100 h-2 rounded-full overflow-hidden">
                    <div class="bg-[#0B5CF5] h-full rounded-full" style="width: {{ $progress }}%"></div>
                </div>
                <span class="text-[11px] text-slate-600 font-semibold">{{ $latest->answered_questions }}/{{ $latest->total_questions }} Soal ({{ $progress }}%)</span>
            </div>
        </div>
    </div>
    <a href="{{ route('member.results') }}" wire:navigate class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#0B5CF5] hover:bg-blue-900 text-white text-xs font-bold transition-all shadow-xs shrink-0">
        <span>Lihat Pembahasan</span>
        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
    </a>
</div>
@endif

<!-- Two-column content -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Left: chart -->
    <div class="lg:col-span-8 space-y-6">
        <div class="rounded-xl bg-white border border-slate-200/80 p-5 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Tren Nilai 6 Tryout Terakhir</h2>
                    <p class="text-xs text-slate-500">
                        @if ($trend['count'] > 0)
                            Performa dibandingkan ambang batas kumulatif {{ $trend['passingGrade'] }} poin.
                        @else
                            Grafik muncul otomatis setelah tryout pertama Anda selesai.
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <span class="inline-flex items-center gap-1.5 text-[#0B5CF5] font-bold">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#0B5CF5]"></span>
                        Skor Anda
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-slate-400 font-medium">
                        <span class="w-3 h-0.5 bg-slate-300"></span>
                        Ambang Batas ({{ $trend['passingGrade'] }})
                    </span>
                </div>
            </div>

            @if ($trend['count'] > 0)
                <div class="w-full h-56 relative pt-2">
                    <svg class="w-full h-full overflow-visible" preserveAspectRatio="none" viewBox="0 0 680 190">
                        <defs>
                            <linearGradient id="scoreAreaClean" x1="0" x2="0" y1="0" y2="1">
                                <stop offset="0%" stop-color="#0B5CF5" stop-opacity="0.16"></stop>
                                <stop offset="100%" stop-color="#0B5CF5" stop-opacity="0.0"></stop>
                            </linearGradient>
                        </defs>
                        <line stroke="#f1f5f9" stroke-width="1" x1="40" x2="660" y1="20" y2="20"></line>
                        <line stroke="#f1f5f9" stroke-width="1" x1="40" x2="660" y1="60" y2="60"></line>
                        <line stroke="#f1f5f9" stroke-width="1" x1="40" x2="660" y1="100" y2="100"></line>
                        <line stroke="#f1f5f9" stroke-width="1" x1="40" x2="660" y1="140" y2="140"></line>
                        <line opacity="0.6" stroke="#94a3b8" stroke-dasharray="4 4" stroke-width="1.5" x1="40" x2="660" y1="{{ $trend['passingY'] }}" y2="{{ $trend['passingY'] }}"></line>
                        <polygon fill="url(#scoreAreaClean)" points="{{ $trend['polygon'] }}"></polygon>
                        <polyline fill="none" points="{{ $trend['polyline'] }}" stroke="#0B5CF5" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></polyline>
                        @foreach ($trend['points'] as $point)
                            @php $isLatest = $loop->last; @endphp
                            <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" fill="{{ $isLatest ? '#0B5CF5' : '#ffffff' }}" r="{{ $isLatest ? 5.5 : 4.5 }}" stroke="{{ $isLatest ? '#ffffff' : '#0B5CF5' }}" stroke-width="2.5"></circle>
                            <text fill="#0f172a" font-family="Plus Jakarta Sans" font-size="10" font-weight="700" text-anchor="middle" x="{{ $point['x'] }}" y="{{ $point['y'] - 12 }}">{{ number_format($point['score'], 0, ',', '.') }}</text>
                            <text fill="#64748b" font-family="Plus Jakarta Sans" font-size="10" text-anchor="middle" x="{{ $point['x'] }}" y="185">#{{ $loop->iteration }}</text>
                        @endforeach
                    </svg>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs text-slate-500">
                    <span>Nilai Tertinggi: <strong class="text-slate-800 font-semibold">{{ number_format($trend['max'], 0, ',', '.') }} Poin</strong></span>
                    <span>Rata-rata {{ $trend['count'] }} Tryout: <strong class="text-slate-800 font-semibold">{{ number_format($trend['average'], 1, ',', '.') }} Poin</strong></span>
                </div>
            @else
                <div class="flex flex-col items-center justify-center gap-2 rounded-lg border border-dashed border-slate-200 bg-slate-50/60 py-14 text-center">
                    <span class="material-symbols-outlined text-[28px] leading-none text-slate-400">show_chart</span>
                    <p class="text-xs font-semibold text-slate-700">Belum ada riwayat tryout</p>
                    <p class="text-[11px] text-slate-500">Selesaikan simulasi CAT pertama untuk melihat tren skor Anda.</p>
                    <a href="{{ route('member.simulation') }}" wire:navigate class="mt-1 inline-flex items-center gap-1.5 rounded-lg bg-[#0B5CF5] px-3 py-1.5 text-[11px] font-bold text-white hover:bg-blue-900">Mulai Simulasi</a>
                </div>
            @endif
        </div>
    </div>

    <!-- Right: live challenge & AI diagnosis -->
    <div class="lg:col-span-4 space-y-6">
        @php
            $liveEvents = $this->liveEvents();
        @endphp

        @forelse ($liveEvents->take(3) as $event)
            @php
                $daysLeft = $event->ends_at ? (int) now()->startOfDay()->diffInDays($event->ends_at->copy()->startOfDay(), false) : null;
                $deadlineLabel = $daysLeft === null
                    ? 'Jadwal menyusul'
                    : ($daysLeft > 0 ? 'Berakhir '.$daysLeft.' Hari Lagi' : 'Berakhir hari ini');
            @endphp
            <div class="rounded-xl bg-[#0B5CF5] text-white p-5 shadow-sm relative overflow-hidden flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-400 text-amber-950 text-[10px] font-bold tracking-wider">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-950 animate-pulse"></span>
                            LIVE CHALLENGE
                        </span>
                        <span class="text-[11px] text-blue-100 font-medium shrink-0">{{ $deadlineLabel }}</span>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-white leading-tight">{{ $event->title }}</h3>
                        <p class="text-xs text-blue-100/90 mt-1 leading-relaxed">
                            {{ $event->description ?: $event->categoryLabel() }}
                        </p>
                        @if ($event->prize)
                            <p class="text-[11px] text-amber-200 font-semibold mt-1.5">Hadiah: {{ $event->prize }}</p>
                        @endif
                    </div>
                    <div class="pt-1">
                        <div class="flex justify-between text-[11px] text-blue-100 mb-1 font-medium">
                            <span>Peserta Terdaftar</span>
                            <span class="font-mono font-semibold">
                                {{ number_format($event->participantsCount(), 0, ',', '.') }}{{ $event->quota > 0 ? ' / '.number_format($event->quota, 0, ',', '.') : '' }} Peserta
                            </span>
                        </div>
                        <div class="w-full bg-blue-950/60 h-2 rounded-full overflow-hidden">
                            <div class="bg-amber-400 h-full rounded-full" style="width: {{ $event->quotaPercentage() }}%"></div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-1">
                    <a class="w-full py-2.5 px-3 rounded-lg bg-amber-400 hover:bg-amber-300 text-amber-950 text-xs font-bold transition-all shadow-xs flex items-center justify-center gap-2" href="{{ route('member.event-detail', $event) }}" wire:navigate>
                        <svg class="w-4 h-4 text-amber-950" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M8 21h8m-4-4v4M5 4h14a1 1 0 011 1v3a5 5 0 01-5 5h-4a5 5 0 01-5-5V5a1 1 0 011-1zM5 7H3a2 2 0 00-2 2 3 3 0 003 3h1m14-5h2a2 2 0 012 2 3 3 0 01-3 3h-1" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        <span>Lihat Detail Challenge</span>
                    </a>
                </div>
            </div>
        @empty
            <div class="rounded-xl bg-white border border-slate-200/80 p-5 shadow-sm space-y-2.5">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] leading-none text-slate-400">flag</span>
                    <h3 class="text-sm font-bold text-slate-900">Belum ada challenge aktif</h3>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed">Event dan challenge yang sedang berlangsung dari admin akan tampil otomatis di sini.</p>
                <a class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0B5CF5] hover:underline" href="{{ route('member.events') }}" wire:navigate>
                    <span>Buka halaman Challenge &amp; Event</span>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </a>
            </div>
        @endforelse

        <div class="rounded-xl bg-white border border-slate-200/80 p-4 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-md bg-amber-50 border border-amber-200/50 flex items-center justify-center text-amber-600">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    <h3 class="text-xs font-bold text-slate-900">AI Diagnosa Kelemahan</h3>
                </div>
                <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-blue-50 text-blue-800 border border-blue-100">Live Sync</span>
            </div>

            @if ($weakSpots !== [])
                <p class="text-xs text-slate-500">
                    Sistem mendeteksi {{ count($weakSpots) }} subtes dengan akurasi terendah pada tryout terakhir Anda:
                </p>
                <div class="space-y-2">
                    @foreach ($weakSpots as $spot)
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-200/70 flex flex-col gap-1.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-800 truncate">{{ $spot['code'] }}: {{ $spot['name'] }}</span>
                                <span class="font-mono text-xs font-bold {{ $spot['accuracy'] < 60 ? 'text-rose-600' : 'text-amber-700' }}">Akurasi {{ number_format($spot['accuracy'], 1, ',', '.') }}%</span>
                            </div>
                            <p class="text-[11px] text-slate-500 leading-tight">
                                {{ $spot['correct'] }} benar dari {{ $spot['total'] }} butir soal subtes {{ $spot['code'] }} pada tryout terakhir.
                            </p>
                            <div class="flex items-center justify-between pt-1 border-t border-slate-200/50">
                                <span class="text-[10px] text-slate-400">{{ $latest?->title }}</span>
                                <a class="text-xs text-[#0B5CF5] font-bold hover:underline flex items-center gap-0.5" href="{{ route('member.simulation') }}" wire:navigate>
                                    <span>Latihan Ulang</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500 leading-relaxed">
                    Analisis kelemahan subtes akan muncul otomatis setelah Anda menyelesaikan satu tryout.
                </p>
                <a href="{{ route('member.simulation') }}" wire:navigate class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0B5CF5] hover:underline">
                    <span>Mulai simulasi CAT sekarang</span>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </a>
            @endif
        </div>
    </div>
</div>
</div>
