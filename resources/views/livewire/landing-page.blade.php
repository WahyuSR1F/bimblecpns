<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.landing')] class extends Component
{
    //
}; ?>

@php
    $isAdmin = auth()->check() && auth()->user()->hasRole(\App\Enums\UserRole::Admin->value);
    $primaryCtaUrl = auth()->check()
        ? ($isAdmin ? route('dashboard') : route('member.packages'))
        : route('register');
    $primaryCtaLabel = auth()->check()
        ? ($isAdmin ? 'Buka Dashboard' : 'Paket & Langganan')
        : 'Coba Tryout Gratis';

    $landingFlyer = \App\Models\Flyer::activeFor('landing');

    $totalParticipants = \App\Models\User::count();
    $completedAttempts = \App\Models\ExamAttempt::query()
        ->whereNotNull('completed_at')
        ->get(['twk_score', 'tiu_score', 'tkp_score']);
    $totalCompletedAttempts = $completedAttempts->count();
    $passedAttempts = $completedAttempts->filter(
        fn (\App\Models\ExamAttempt $attempt): bool => $attempt->twk_score >= 65
            && $attempt->tiu_score >= 80
            && $attempt->tkp_score >= 166
    )->count();
    $passingRate = $totalCompletedAttempts > 0
        ? round(($passedAttempts / $totalCompletedAttempts) * 100, 1)
        : 0.0;

    $adminWithPhone = \Spatie\Permission\Models\Role::where('name', \App\Enums\UserRole::Admin->value)->where('guard_name', 'web')->exists()
        ? \App\Models\User::role(\App\Enums\UserRole::Admin->value)
            ->whereNotNull('phone')
            ->where('phone', '!=', '')
            ->first()
        : null;
    $adminChatUrl = null;
    if ($adminWithPhone?->phone !== null) {
        $digits = preg_replace('/\D+/', '', (string) $adminWithPhone->phone);
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }
        if ($digits !== '') {
            $adminChatUrl = 'https://wa.me/'.$digits.'?text='.rawurlencode('Halo Admin ASNVERSE, saya ingin bertanya.');
        }
    }
@endphp

<div data-landing data-motion-page class="w-full bg-surface text-on-surface">
    {{-- Header --}}
    <header data-landing-header class="fixed top-0 left-0 z-50 w-full border-b border-surface-container bg-white/95 shadow-sm backdrop-blur-md transition-all duration-300">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 md:px-6 lg:px-8">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="group flex items-center gap-2.5">
                    <img src="{{ asset('images/brand/logo-96.png') }}" alt="Logo ASNVERSE" class="h-9 w-9 rounded-xl shadow-sm transition-transform duration-200 group-hover:scale-105">
                    <span class="text-lg leading-none font-extrabold tracking-tight whitespace-nowrap text-primary-container">ASNVERSE</span>
                </a>

                <nav class="hidden items-center gap-1 xl:flex">
                    <a href="#keunggulan" class="rounded-lg px-3 py-2 text-sm font-semibold text-on-surface-variant transition-colors hover:bg-surface-container-low hover:text-primary-container">Fitur</a>
                    <a href="#katalog-paket" class="rounded-lg px-3 py-2 text-sm font-semibold text-on-surface-variant transition-colors hover:bg-surface-container-low hover:text-primary-container">Paket Belajar</a>
                    <a href="#subtes-resmi" class="rounded-lg px-3 py-2 text-sm font-semibold text-on-surface-variant transition-colors hover:bg-surface-container-low hover:text-primary-container">Simulasi CAT BKN</a>
                    <a href="#challenge-berhadiah" class="rounded-lg px-3 py-2 text-sm font-semibold text-on-surface-variant transition-colors hover:bg-surface-container-low hover:text-primary-container">Challenge Berhadiah</a>
                    <a href="#testimoni" class="rounded-lg px-3 py-2 text-sm font-semibold text-on-surface-variant transition-colors hover:bg-surface-container-low hover:text-primary-container">Testimoni</a>
                    <a href="#faq" class="rounded-lg px-3 py-2 text-sm font-semibold text-on-surface-variant transition-colors hover:bg-surface-container-low hover:text-primary-container">FAQ</a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ $isAdmin ? route('dashboard') : route('member.dashboard') }}" wire:navigate class="hidden items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low hover:text-primary-container sm:inline-flex">
                        {{ $isAdmin ? 'Dashboard' : 'Akun Saya' }}
                    </a>
                @else
                    <a href="{{ route('login') }}" wire:navigate class="hidden items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low hover:text-primary-container sm:inline-flex">Masuk</a>
                @endauth

                <a href="{{ $primaryCtaUrl }}" wire:navigate class="inline-flex items-center justify-center rounded-xl bg-primary-container px-4 py-2.5 text-sm font-bold text-on-primary shadow-sm transition-all duration-150 hover:bg-primary">
                    {{ $primaryCtaLabel }}
                </a>

                @auth
                    <div
                        x-data="{ open: false, confirmLogout: false }"
                        @click.outside="open = false"
                        @keydown.escape.window="open = false; confirmLogout = false"
                        class="relative"
                    >
                        <button
                            type="button"
                            @click="open = !open"
                            aria-haspopup="true"
                            :aria-expanded="open"
                            aria-label="Menu profil"
                            class="flex items-center gap-1.5 rounded-full border border-surface-container bg-surface-container-low p-1 pr-2 text-on-surface-variant transition-colors hover:bg-surface-container hover:text-primary-container"
                        >
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary-container text-[11px] font-bold text-on-primary">
                                {{ auth()->user()->initials() }}
                            </span>
                            <span class="material-symbols-outlined text-[18px] transition-transform duration-200" :class="open ? 'rotate-180' : ''">expand_more</span>
                        </button>

                        <div
                            x-show="open"
                            x-cloak
                            x-transition.origin.top.right
                            class="absolute right-0 z-50 mt-2 w-64 overflow-hidden rounded-xl border border-surface-container bg-white shadow-lg"
                        >
                            <div class="flex items-center gap-3 border-b border-surface-container px-4 py-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-container text-xs font-bold text-on-primary">
                                    {{ auth()->user()->initials() }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-on-surface">{{ auth()->user()->name }}</p>
                                    <p class="truncate text-xs text-on-surface-variant">{{ auth()->user()->email }}</p>
                                </div>
                            </div>

                            <div class="py-1">
                                <a
                                    href="{{ $isAdmin ? route('settings.profile') : route('member.settings') }}"
                                    wire:navigate
                                    @click="open = false"
                                    class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-medium text-on-surface-variant transition-colors hover:bg-surface-container-low hover:text-on-surface"
                                >
                                    <span class="material-symbols-outlined text-[18px]">settings</span>
                                    <span>Pengaturan</span>
                                </a>
                                <button
                                    type="button"
                                    @click="open = false; confirmLogout = true"
                                    class="flex w-full items-center gap-2.5 px-4 py-2.5 text-sm font-medium text-error transition-colors hover:bg-error/5"
                                >
                                    <span class="material-symbols-outlined text-[18px]">logout</span>
                                    <span>Keluar</span>
                                </button>
                            </div>
                        </div>

                        <template x-teleport="body">
                            <div
                                x-show="confirmLogout"
                                x-cloak
                                class="fixed inset-0 z-[100] flex items-center justify-center p-4"
                                role="dialog"
                                aria-modal="true"
                                aria-labelledby="logout-modal-title"
                            >
                                <div
                                    x-show="confirmLogout"
                                    x-transition.opacity
                                    class="absolute inset-0 bg-on-surface/40 backdrop-blur-sm"
                                    @click="confirmLogout = false"
                                ></div>

                                <div
                                    x-show="confirmLogout"
                                    x-transition
                                    class="relative w-full max-w-sm rounded-2xl border border-surface-container bg-white p-6 shadow-xl"
                                >
                                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-error/10 text-error">
                                        <span class="material-symbols-outlined text-[24px]">logout</span>
                                    </div>
                                    <h2 id="logout-modal-title" class="mt-4 text-center text-lg font-bold text-on-surface">Keluar dari akun?</h2>
                                    <p class="mt-1.5 text-center text-sm leading-relaxed text-on-surface-variant">
                                        Sesi kamu akan diakhiri dan kamu perlu masuk kembali untuk melanjutkan belajar.
                                    </p>

                                    <div class="mt-6 flex gap-3">
                                        <button
                                            type="button"
                                            @click="confirmLogout = false"
                                            class="flex-1 rounded-xl border border-surface-container px-4 py-2.5 text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low"
                                        >
                                            Batal
                                        </button>
                                        <form method="POST" action="{{ route('logout') }}" class="flex-1">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="w-full rounded-xl bg-error px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-error/90"
                                            >
                                                Ya, Keluar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                @endauth
            </div>
        </div>

        <div data-scroll-progress class="pointer-events-none absolute bottom-0 left-0 h-0.5 w-full origin-left bg-primary-container/70" style="transform: scaleX(0)"></div>
    </header>

    <main class="w-full bg-white pt-20">
        {{-- Hero --}}
        <section class="relative w-full border-b border-surface-container bg-surface pt-10 pb-16 lg:pb-20">
            <div class="mx-auto max-w-7xl px-4 md:px-6 lg:px-8">
                <div data-hero class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    <div class="flex flex-col gap-5 lg:col-span-7">
                        <div class="inline-flex w-fit items-center gap-2 rounded-full border border-surface-container bg-white px-3.5 py-1.5 text-xs font-semibold text-primary-container shadow-sm">
                            <span class="h-2 w-2 animate-pulse rounded-full bg-pass-green"></span>
                            <span>Resmi Sesuai KepmenPAN-RB No. 321 Tahun 2024</span>
                            <span class="text-outline-variant">•</span>
                            <span class="font-normal text-on-surface-variant">Update Formasi CPNS 2025</span>
                        </div>

                        <h1 class="font-headline-lg text-4xl leading-[1.18] font-extrabold tracking-tight text-on-surface sm:text-5xl lg:text-[46px]">
                            Persiapan Ujian CAT CPNS 2025 dengan Standar Asli BKN.
                        </h1>

                        <p class="max-w-2xl text-base leading-relaxed text-on-surface-variant sm:text-lg">
                            Simulasi 110 butir soal, sistem penilaian riil KemenPAN-RB, ranking nasional per-formasi instansi, dan evaluasi titik lemah terukur tanpa trik hafalan instan.
                        </p>

                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-container px-6 py-3.5 text-sm font-bold text-on-primary shadow-sm transition-all hover:bg-primary hover:shadow">
                                <span class="material-symbols-outlined text-[18px]">assignment</span>
                                <span>Coba Tryout Gratis (110 Soal)</span>
                            </a>
                            <a href="#subtes-resmi" class="inline-flex items-center justify-center gap-2 rounded-xl border border-surface-container bg-white px-6 py-3.5 text-sm font-semibold text-on-surface shadow-sm transition-colors hover:bg-surface-container-low">
                                <span class="material-symbols-outlined text-[18px] text-primary-container">menu_book</span>
                                <span>Pelajari Sistem Simulasi</span>
                            </a>
                        </div>

                        <div class="grid grid-cols-3 gap-4 border-t border-surface-container pt-6">
                            <div class="flex flex-col">
                                <span class="text-2xl font-extrabold text-primary-container lg:text-3xl">{{ number_format($totalParticipants, 0, ',', '.') }}+</span>
                                <span class="mt-0.5 text-xs font-medium text-on-surface-variant">Peserta Terdaftar</span>
                            </div>
                            <div class="flex flex-col border-l border-surface-container pl-4">
                                <span class="text-2xl font-extrabold text-primary-container lg:text-3xl">{{ number_format($passingRate, 1, ',', '.') }}%</span>
                                <span class="mt-0.5 text-xs font-medium text-on-surface-variant">Lolos Passing Grade</span>
                            </div>
                            <div class="flex flex-col border-l border-surface-container pl-4">
                                <span class="text-2xl font-extrabold text-primary-container lg:text-3xl">100%</span>
                                <span class="mt-0.5 text-xs font-medium text-on-surface-variant">Kisi-Kisi MenPAN-RB</span>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="group relative overflow-hidden rounded-3xl border border-surface-container bg-white shadow-xl">
                            <div class="relative h-[380px] w-full sm:h-[440px] lg:h-[480px]">
                                <img src="{{ asset('images/landing/steps-participant.jpg') }}" alt="Peserta ASNVERSE berlatih soal CAT CPNS" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                <div class="pointer-events-none absolute inset-0 bg-linear-to-t from-primary-container/85 via-transparent to-transparent"></div>

                                <div class="absolute top-4 left-4 z-10 flex items-center gap-1.5 rounded-full border border-surface-container bg-white/95 px-3.5 py-1.5 shadow-md backdrop-blur-md">
                                    <span class="material-symbols-outlined fill text-[18px] text-secondary">verified</span>
                                    <span class="text-[12px] font-bold text-primary-container">PNS KORPRI Resmi</span>
                                </div>

                                <div class="absolute top-4 right-4 z-10 flex items-center gap-1.5 rounded-full border border-white/20 bg-primary-container/90 px-3.5 py-1.5 text-on-primary shadow-md backdrop-blur-md">
                                    <span class="h-2 w-2 animate-pulse rounded-full bg-pass-green"></span>
                                    <span class="text-[11px] font-bold tracking-wide">Simulasi CAT Live</span>
                                </div>

                                <div class="absolute right-4 bottom-4 left-4 z-10 flex items-center justify-between rounded-2xl border border-surface-container bg-white/95 p-4 text-on-surface shadow-xl backdrop-blur-md">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-secondary-fixed font-bold text-secondary shadow-sm">
                                            <span class="material-symbols-outlined text-[22px]">workspace_premium</span>
                                        </div>
                                        <div>
                                            <span class="block text-sm leading-tight font-bold text-on-surface">Target NIP CASN 2025</span>
                                            <span class="block text-[11px] text-on-surface-variant">Bimbingan Praktik Teruji &amp; Terpercaya</span>
                                        </div>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <span class="block rounded-lg border border-primary-container/20 bg-primary-fixed px-3 py-1.5 text-xs font-bold text-primary-container shadow-sm">100% Sesuai Kisi BKN</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Keunggulan --}}
        <section id="keunggulan" class="relative w-full border-b border-surface-container bg-white py-16">
            <div class="relative z-10 mx-auto max-w-7xl px-4 md:px-6 lg:px-8">
                <div data-reveal class="mx-auto mb-12 max-w-2xl text-center">
                    <span class="rounded-full border border-primary-container/20 bg-primary-fixed px-3.5 py-1 text-xs font-bold tracking-wider text-primary-container uppercase">Standarisasi Asli</span>
                    <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-on-surface sm:text-3xl">Mengapa ASNVERSE Berbeda dari Bimbel Konvensional</h2>
                    <p class="mt-2 text-sm text-on-surface-variant sm:text-base">Dirancang oleh alumni berpredikat lulusan terbaik dan mantan panitia seleksi, fokus pada pemahaman konsep dan manajemen waktu riil.</p>
                </div>

                <div data-reveal-group class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="flex flex-col justify-between rounded-2xl border border-surface-container bg-white p-6 shadow-sm transition-all hover:border-primary-container/30 hover:shadow-md">
                        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-primary-fixed text-primary-container">
                            <span class="material-symbols-outlined text-[26px]">desktop_windows</span>
                        </div>
                        <h3 class="mb-2 text-lg font-bold text-on-surface">100% Antarmuka CAT BKN</h3>
                        <p class="text-sm leading-relaxed text-on-surface-variant">Ukuran font, navigasi butir 1-110, penanda warna ragu-ragu, hingga durasi 100 menit didesain persis dengan sistem C.A.T resmi Kanreg BKN.</p>
                    </div>

                    <div class="flex flex-col justify-between rounded-2xl border border-surface-container bg-white p-6 shadow-sm transition-all hover:border-primary-container/30 hover:shadow-md">
                        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-primary-fixed text-primary-container">
                            <span class="material-symbols-outlined text-[26px]">analytics</span>
                        </div>
                        <h3 class="mb-2 text-lg font-bold text-on-surface">Peta Diagnostik Titik Lemah</h3>
                        <p class="text-sm leading-relaxed text-on-surface-variant">Bukan sekadar skor total. Sistem mendeteksi bab spesifik tempat Anda kehilangan waktu (misal: Silogisme atau Perhitungan Pecahan Campuran).</p>
                    </div>

                    <div class="flex flex-col justify-between rounded-2xl border border-surface-container bg-white p-6 shadow-sm transition-all hover:border-primary-container/30 hover:shadow-md">
                        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-primary-fixed text-primary-container">
                            <span class="material-symbols-outlined text-[26px]">hotel_class</span>
                        </div>
                        <h3 class="mb-2 text-lg font-bold text-on-surface">Perangkingan Formasi Riil</h3>
                        <p class="text-sm leading-relaxed text-on-surface-variant">Pilih instansi target (Kemenkeu, BPK, Kejagung, dll). Peringkat Anda dihitung bersaing langsung dengan sesama pelamar formasi yang sama.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Subtes SKD --}}
        <section id="subtes-resmi" class="w-full border-b border-surface-container bg-surface-container-low py-16">
            <div class="mx-auto max-w-7xl px-4 md:px-6 lg:px-8">
                <div data-reveal class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                    <div>
                        <span class="rounded border border-surface-container bg-white px-3 py-1 text-xs font-bold tracking-wider text-primary-container uppercase shadow-sm">Ketentuan Nilai Ambang Batas</span>
                        <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-on-surface sm:text-3xl">Standarisasi 3 Subtes SKD MenPAN-RB No. 321/2024</h2>
                        <p class="mt-1 max-w-xl text-sm text-on-surface-variant">Format ujian total 110 butir soal dalam 100 menit tanpa sistem minus. Wajib melampaui ketiga ambang batas sekaligus.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-lg border border-surface-container bg-white px-3 py-1.5 text-xs font-semibold text-on-surface shadow-sm">110 Soal</span>
                        <span class="rounded-lg border border-surface-container bg-white px-3 py-1.5 text-xs font-semibold text-on-surface shadow-sm">100 Menit</span>
                        <span class="rounded-lg bg-primary-container px-3.5 py-1.5 text-xs font-bold text-on-primary shadow-sm">Skor Maksimal 550</span>
                    </div>
                </div>

                <div data-reveal-group class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    {{-- TWK --}}
                    <div class="flex flex-col justify-between rounded-2xl border border-surface-container bg-white p-6 shadow-sm transition-all hover:border-primary-container/30">
                        <div class="mb-3 flex items-center justify-between">
                            <span class="rounded-md border border-primary-container/20 bg-primary-fixed px-2.5 py-1 text-xs font-bold text-primary-container">SUBTES 1 • TWK</span>
                            <span class="text-xs font-medium text-on-surface-variant">30 Soal</span>
                        </div>
                        <h3 class="mb-1 text-base font-bold text-on-surface">Tes Wawasan Kebangsaan</h3>
                        <p class="mb-4 text-xs text-on-surface-variant">Penguasaan materi nasionalisme, integritas, pilar negara, dan bela negara.</p>

                        <div class="mb-4 flex items-center justify-between rounded-xl border border-surface-container bg-surface-container-low p-3.5">
                            <div>
                                <span class="block text-[11px] font-medium text-on-surface-variant">Passing Grade</span>
                                <span class="text-xl font-extrabold text-primary-container">65 Poin</span>
                            </div>
                            <div class="text-right">
                                <span class="block text-[11px] font-medium text-on-surface-variant">Skor Maksimal</span>
                                <span class="text-lg font-bold text-on-surface">150 Poin</span>
                            </div>
                        </div>

                        <div class="mb-5 space-y-2 text-xs text-on-surface-variant">
                            @foreach (['Nasionalisme & Bela Negara', 'Integritas Penyelenggara', 'Pancasila, UUD 1945, NKRI & Bhinneka', 'Bahasa Indonesia Penalaran'] as $item)
                                <div class="flex items-center gap-2">
                                    <span class="h-1.5 w-1.5 rounded-full bg-primary-container"></span>
                                    <span>{{ $item }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-between border-t border-surface-container pt-3 text-xs">
                            <span class="font-bold text-pass-green">Benar: +5</span>
                            <span class="text-on-surface-variant">Salah / Kosong: 0</span>
                        </div>
                    </div>

                    {{-- TIU --}}
                    <div class="flex flex-col justify-between rounded-2xl border border-surface-container bg-white p-6 shadow-sm transition-all hover:border-primary-container/30">
                        <div class="mb-3 flex items-center justify-between">
                            <span class="rounded-md border border-tiu-blue/20 bg-tertiary-fixed px-2.5 py-1 text-xs font-bold text-tertiary">SUBTES 2 • TIU</span>
                            <span class="text-xs font-medium text-on-surface-variant">35 Soal</span>
                        </div>
                        <h3 class="mb-1 text-base font-bold text-on-surface">Tes Inteligensia Umum</h3>
                        <p class="mb-4 text-xs text-on-surface-variant">Kecakapan verbal silogisme, numerik berhitung cepat, dan figural spasial.</p>

                        <div class="mb-4 flex items-center justify-between rounded-xl border border-surface-container bg-surface-container-low p-3.5">
                            <div>
                                <span class="block text-[11px] font-medium text-on-surface-variant">Passing Grade</span>
                                <span class="text-xl font-extrabold text-tiu-blue">80 Poin</span>
                            </div>
                            <div class="text-right">
                                <span class="block text-[11px] font-medium text-on-surface-variant">Skor Maksimal</span>
                                <span class="text-lg font-bold text-on-surface">175 Poin</span>
                            </div>
                        </div>

                        <div class="mb-5 space-y-2 text-xs text-on-surface-variant">
                            @foreach (['Silogisme Analitis & Penarikan Logis', 'Berhitung Cepat & Aritmatika Sosial', 'Deret Angka & Barisan Pola', 'Figural Analogi & Ketidaksamaan'] as $item)
                                <div class="flex items-center gap-2">
                                    <span class="h-1.5 w-1.5 rounded-full bg-tiu-blue"></span>
                                    <span>{{ $item }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-between border-t border-surface-container pt-3 text-xs">
                            <span class="font-bold text-pass-green">Benar: +5</span>
                            <span class="text-on-surface-variant">Salah / Kosong: 0</span>
                        </div>
                    </div>

                    {{-- TKP --}}
                    <div class="flex flex-col justify-between rounded-2xl border border-surface-container bg-white p-6 shadow-sm transition-all hover:border-primary-container/30">
                        <div class="mb-3 flex items-center justify-between">
                            <span class="rounded-md border border-secondary/20 bg-secondary-fixed px-2.5 py-1 text-xs font-bold text-secondary">SUBTES 3 • TKP</span>
                            <span class="text-xs font-medium text-on-surface-variant">45 Soal</span>
                        </div>
                        <h3 class="mb-1 text-base font-bold text-on-surface">Tes Karakteristik Pribadi</h3>
                        <p class="mb-4 text-xs text-on-surface-variant">Integritas pelayanan publik, jejaring kerja, dan adaptasi sosio-kultural.</p>

                        <div class="mb-4 flex items-center justify-between rounded-xl border border-surface-container bg-surface-container-low p-3.5">
                            <div>
                                <span class="block text-[11px] font-medium text-on-surface-variant">Passing Grade</span>
                                <span class="text-xl font-extrabold text-secondary">166 Poin</span>
                            </div>
                            <div class="text-right">
                                <span class="block text-[11px] font-medium text-on-surface-variant">Skor Maksimal</span>
                                <span class="text-lg font-bold text-on-surface">225 Poin</span>
                            </div>
                        </div>

                        <div class="mb-5 space-y-2 text-xs text-on-surface-variant">
                            @foreach (['Pelayanan Publik & Profesionalisme', 'Jejaring Kerja & Kolaborasi Tim', 'Sosial Budaya & Teknologi Informasi', 'Anti-Radikalisme & Integritas Moral'] as $item)
                                <div class="flex items-center gap-2">
                                    <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
                                    <span>{{ $item }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-between border-t border-surface-container pt-3 text-xs">
                            <span class="font-bold text-primary-container">Skala Poin: 1 s.d. 5</span>
                            <span class="text-on-surface-variant">Kosong: 0</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Cara kerja --}}
        <section class="relative w-full overflow-hidden border-y border-primary bg-primary-container py-16 text-on-primary">
            <div class="relative z-10 mx-auto max-w-7xl px-4 md:px-6 lg:px-8">
                <div data-reveal class="mx-auto mb-12 max-w-2xl text-center">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-bold tracking-wider uppercase">
                        <span class="h-2 w-2 rounded-full bg-secondary-fixed"></span>
                        Metode Belajar Terukur
                    </span>
                    <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">3 Langkah Teruji Menuju NIP Impian</h2>
                    <p class="mt-2 text-sm leading-relaxed text-white/80 sm:text-base">Kami memangkas metode belajar hafalan pasif menjadi drill sistematis berbasis data diagnostik kelemahan Anda.</p>
                </div>

                <div data-reveal-group class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                    <div class="relative lg:col-span-5">
                        <div class="group relative overflow-hidden rounded-3xl border border-white/20 bg-primary shadow-2xl">
                            <div class="relative h-80 w-full sm:h-96 lg:h-[480px]">
                                <img src="{{ asset('images/landing/trailer-preview.jpg') }}" alt="Calon ASN berlatih dengan simulasi ASNVERSE" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <div class="absolute inset-0 bg-linear-to-t from-primary-container via-primary-container/30 to-transparent"></div>

                                <div class="absolute top-4 left-4 z-10 flex items-center gap-1.5 rounded-full border border-white/20 bg-primary-container/85 px-3 py-1.5 text-white shadow-md backdrop-blur-md">
                                    <span class="material-symbols-outlined fill text-[18px] text-secondary-fixed">workspace_premium</span>
                                    <span class="text-[12px] font-bold">Metode Lolos Terpadu BKN</span>
                                </div>

                                <div class="absolute top-4 right-4 z-10 flex items-center gap-1.5 rounded-full border border-white/20 bg-secondary/90 px-3 py-1.5 text-white shadow-md backdrop-blur-md">
                                    <span class="h-2 w-2 animate-pulse rounded-full bg-secondary-fixed"></span>
                                    <span class="text-[11px] font-bold">Kurikulum 2025</span>
                                </div>

                                <div class="absolute right-4 bottom-4 left-4 z-10 flex flex-col gap-2.5 rounded-2xl border border-white/15 bg-primary-container/95 p-4 text-white shadow-xl backdrop-blur-md">
                                    <div class="flex items-center justify-between border-b border-white/10 pb-2">
                                        <div class="flex items-center gap-2">
                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-secondary-container font-bold text-on-secondary-container shadow-sm">
                                                <span class="material-symbols-outlined text-[20px]">verified</span>
                                            </div>
                                            <div>
                                                <span class="block text-sm leading-tight font-bold text-white">98.2% Tingkat Kelulusan</span>
                                                <span class="block text-[11px] text-primary-fixed-dim">Evaluasi {{ number_format($totalCompletedAttempts, 0, ',', '.') }}+ Peserta Ujian</span>
                                            </div>
                                        </div>
                                        <span class="rounded-lg border border-white/20 bg-white/10 px-2.5 py-1 text-xs font-bold text-secondary-fixed shadow-sm">Resmi 2025</span>
                                    </div>
                                    <div class="grid grid-cols-3 gap-2 pt-0.5 text-center">
                                        <div class="rounded-lg border border-white/10 bg-white/5 p-2">
                                            <span class="block text-[10px] font-semibold text-white/70 uppercase">Target SKD</span>
                                            <span class="text-xs font-bold text-white">450+ Poin</span>
                                        </div>
                                        <div class="rounded-lg border border-white/10 bg-white/5 p-2">
                                            <span class="block text-[10px] font-semibold text-white/70 uppercase">Durasi Trik</span>
                                            <span class="text-xs font-bold text-secondary-fixed">&lt; 45 Detik</span>
                                        </div>
                                        <div class="rounded-lg border border-white/10 bg-white/5 p-2">
                                            <span class="block text-[10px] font-semibold text-white/70 uppercase">Perangkingan</span>
                                            <span class="text-xs font-bold text-white">Real-Time</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-4 lg:col-span-7">
                        @foreach ([
                            ['no' => '1', 'title' => 'Diagnosa Kemampuan Awal', 'desc' => 'Kerjakan 1 simulasi diagnostik adaptif secara gratis. Algoritma kami memetakan sub-topik terlemah Anda (apakah TWK Pilar Negara atau TIU Silogisme).', 'badge' => 'Laporan Analitik Kompetensi Instan', 'icon' => 'query_stats', 'tone' => 'bg-secondary-container text-on-secondary-container'],
                            ['no' => '2', 'title' => 'Drill Soal & Trik Cepat HOTS', 'desc' => 'Fokus berlatih pada butir soal berbobot tinggi. Pelajari trik eliminasi opsi jawaban dalam 45 detik bersama mentor alumni instansi terbaik nasional.', 'badge' => 'Metode Eliminasi Cepat < 50 Detik', 'icon' => 'bolt', 'tone' => 'bg-secondary-fixed text-on-secondary-fixed'],
                            ['no' => '3', 'title' => 'Tryout Akbar & Perangkingan', 'desc' => 'Uji ketahanan mental melalui Tryout Akbar Nasional serentak bersama puluhan ribu peserta se-Indonesia untuk mengukur posisi formasi pilihan Anda.', 'badge' => 'Leaderboard Nasional Terbuka Real-Time', 'icon' => 'leaderboard', 'tone' => 'bg-primary-fixed text-primary-container'],
                        ] as $step)
                            <div class="flex flex-col items-start gap-4 rounded-2xl border border-white/15 bg-white/10 p-5 shadow-sm backdrop-blur-md transition-all hover:bg-white/15 sm:flex-row sm:items-center">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-lg font-bold shadow-sm {{ $step['tone'] }}">{{ $step['no'] }}</div>
                                <div class="flex-1">
                                    <div class="mb-1 flex items-center justify-between gap-2">
                                        <h3 class="text-base font-bold text-white">{{ $step['title'] }}</h3>
                                        <span class="shrink-0 rounded-full border border-white/10 bg-white/20 px-2.5 py-0.5 text-[11px] font-bold text-white">Langkah {{ $step['no'] }}</span>
                                    </div>
                                    <p class="mb-2.5 text-xs leading-relaxed text-white/80 sm:text-sm">{{ $step['desc'] }}</p>
                                    <div class="inline-flex items-center gap-1.5 rounded-md border border-white/20 bg-white/10 px-2.5 py-1 text-[12px] font-semibold text-secondary-fixed">
                                        <span class="material-symbols-outlined text-[16px]">{{ $step['icon'] }}</span>
                                        {{ $step['badge'] }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Paket belajar --}}
        <section id="katalog-paket" class="w-full border-b border-surface-container bg-white py-16">
            <div class="mx-auto max-w-7xl px-4 md:px-6 lg:px-8">
                <div data-reveal class="mx-auto mb-12 max-w-2xl text-center">
                    <span class="rounded-full border border-primary-container/20 bg-primary-fixed px-3.5 py-1 text-xs font-bold tracking-wider text-primary-container uppercase">Transparan Tanpa Biaya Tersembunyi</span>
                    <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-on-surface sm:text-3xl">Pilihan Paket Persiapan Seleksi CASN 2025</h2>
                    <p class="mt-2 text-sm text-on-surface-variant sm:text-base">Dapatkan akses ke bank soal terupdate, video pembahasan tuntas, dan tryout berkala.</p>
                </div>

                <div data-reveal-group class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-4">
                    @php
                        $landingPackages = \App\Models\Package::query()->active()->ordered()->get();

                        $landingPlans = $landingPackages->isNotEmpty()
                            ? $landingPackages->map(function (\App\Models\Package $package, int $index): array {
                                $popular = (bool) $package->is_featured;
                                $styles = match (true) {
                                    $popular => [
                                        'style' => 'border-2 border-primary-container',
                                        'priceColor' => 'text-primary-container',
                                        'button' => 'bg-primary-container text-on-primary hover:bg-primary',
                                    ],
                                    $package->slug === 'gold' => [
                                        'style' => 'border-surface-container',
                                        'priceColor' => 'text-secondary',
                                        'button' => 'border border-secondary bg-white text-secondary hover:bg-secondary-fixed/20',
                                    ],
                                    $package->slug === 'bronze' => [
                                        'style' => 'border-surface-container',
                                        'priceColor' => 'text-primary-container',
                                        'button' => 'border border-primary-container/30 bg-white text-primary-container hover:bg-primary-fixed',
                                    ],
                                    default => [
                                        'style' => 'border-surface-container',
                                        'priceColor' => 'text-on-surface',
                                        'button' => 'border border-surface-container bg-white text-on-surface hover:bg-surface-container-low',
                                    ],
                                };

                                $period = match (true) {
                                    $package->isFree() && $package->validity_days !== null => 'Akses Uji Coba '.$package->validity_days.' Hari',
                                    $package->isFree() => 'Akses Uji Coba Cepat',
                                    $package->validity_days !== null && $package->validity_days % 365 === 0 => '/ '.($package->validity_days / 365).' Tahun',
                                    $package->validity_days !== null && $package->validity_days % 30 === 0 => '/ '.($package->validity_days / 30).' Bulan',
                                    $package->validity_days !== null => '/ '.$package->validity_days.' Hari',
                                    default => '',
                                };

                                $ctaUrl = $package->slug === 'free'
                                    ? route('register')
                                    : (auth()->check() && ! auth()->user()->hasRole(\App\Enums\UserRole::Admin->value)
                                        ? route('member.checkout', $package->slug)
                                        : route('register'));

                                return [
                                    'name' => $package->name,
                                    'strike' => $package->list_price ? 'Rp '.number_format($package->list_price, 0, ',', '.') : null,
                                    'price' => 'Rp '.number_format($package->price, 0, ',', '.'),
                                    'period' => $period,
                                    'desc' => $package->description ?: ($package->tagline ?? ''),
                                    'features' => $package->featureList(),
                                    'cta' => $package->cta_label ?: 'Pilih '.$package->name,
                                    'url' => $ctaUrl,
                                    'style' => $styles['style'],
                                    'priceColor' => $styles['priceColor'],
                                    'button' => $styles['button'],
                                    'popular' => $popular,
                                ];
                            })->all()
                            : collect(config('plans'))->map(function (array $plan, string $key): array {
                                $popular = (bool) ($plan['highlighted'] ?? false);
                                $styles = match (true) {
                                    $popular => ['style' => 'border-2 border-primary-container', 'priceColor' => 'text-primary-container', 'button' => 'bg-primary-container text-on-primary hover:bg-primary'],
                                    $key === 'gold' => ['style' => 'border-surface-container', 'priceColor' => 'text-secondary', 'button' => 'border border-secondary bg-white text-secondary hover:bg-secondary-fixed/20'],
                                    $key === 'bronze' => ['style' => 'border-surface-container', 'priceColor' => 'text-primary-container', 'button' => 'border border-primary-container/30 bg-white text-primary-container hover:bg-primary-fixed'],
                                    default => ['style' => 'border-surface-container', 'priceColor' => 'text-on-surface', 'button' => 'border border-surface-container bg-white text-on-surface hover:bg-surface-container-low'],
                                };

                                $days = (int) ($plan['validity_days'] ?? 0);
                                $period = match (true) {
                                    ($plan['price'] ?? 0) <= 0 && $days > 0 => 'Akses Uji Coba '.$days.' Hari',
                                    ($plan['price'] ?? 0) <= 0 => 'Akses Uji Coba Cepat',
                                    $days > 0 && $days % 365 === 0 => '/ '.($days / 365).' Tahun',
                                    $days > 0 && $days % 30 === 0 => '/ '.($days / 30).' Bulan',
                                    $days > 0 => '/ '.$days.' Hari',
                                    default => '',
                                };

                                return [
                                    'name' => $plan['name'],
                                    'strike' => ! empty($plan['list_price']) ? 'Rp '.number_format((int) $plan['list_price'], 0, ',', '.') : null,
                                    'price' => 'Rp '.number_format((int) ($plan['price'] ?? 0), 0, ',', '.'),
                                    'period' => $period,
                                    'desc' => $plan['desc'] ?? '',
                                    'features' => $plan['features'] ?? [],
                                    'cta' => $plan['cta'] ?? 'Pilih '.$plan['name'],
                                    'url' => route('register'),
                                    'style' => $styles['style'],
                                    'priceColor' => $styles['priceColor'],
                                    'button' => $styles['button'],
                                    'popular' => $popular,
                                ];
                            })->values()->all();
                    @endphp

                    @foreach ($landingPlans as $plan)
                        <div class="relative flex flex-col justify-between rounded-2xl bg-white p-6 shadow-sm transition-all hover:shadow-md {{ $plan['style'] }} {{ $plan['popular'] ? 'shadow-lg' : '' }}">
                            @if ($plan['popular'])
                                <div class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-primary-container px-3.5 py-1 text-[11px] font-bold tracking-wider text-on-primary uppercase shadow-sm">Paling Populer</div>
                            @endif

                            <div class="{{ $plan['popular'] ? 'mt-1 mb-6' : 'mb-6' }}">
                                <span class="block text-sm font-bold {{ $plan['popular'] ? 'text-primary-container' : 'text-on-surface' }}">{{ $plan['name'] }}</span>
                                <div class="mt-2 mb-3">
                                    @if ($plan['strike'])
                                        <span class="block text-xs text-outline-variant line-through">{{ $plan['strike'] }}</span>
                                    @endif
                                    <div class="flex items-baseline gap-1">
                                        <span class="text-3xl font-extrabold {{ $plan['priceColor'] }}">{{ $plan['price'] }}</span>
                                        <span class="text-xs text-on-surface-variant">{{ $plan['period'] }}</span>
                                    </div>
                                </div>
                                <p class="text-xs text-on-surface-variant">{{ $plan['desc'] }}</p>

                                <ul class="mt-5 space-y-2.5 text-xs">
                                    @foreach ($plan['features'] as $feature)
                                        <li class="flex items-center gap-2 {{ $feature['included'] ? 'text-on-surface' : 'text-outline' }}">
                                            <span class="material-symbols-outlined text-[16px] {{ $feature['included'] ? ($plan['priceColor'] ?? 'text-primary-container') : '' }}">{{ $feature['included'] ? ($plan['popular'] ? 'check_circle' : 'check') : 'close' }}</span>
                                            {{ $feature['text'] }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <a href="{{ $plan['url'] }}" class="w-full rounded-xl py-2.5 text-center text-xs font-bold shadow-sm transition-colors {{ $plan['button'] }}">{{ $plan['cta'] }}</a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Challenge berhadiah --}}
        <section id="challenge-berhadiah" class="w-full border-b border-surface-container bg-surface-container-low py-16">
            <div class="mx-auto max-w-7xl px-4 md:px-6 lg:px-8">
                <div data-reveal-group class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                    <div class="flex flex-col gap-4 lg:col-span-6">
                        <div class="flex items-center gap-2">
                            <span class="rounded-full border border-secondary/20 bg-secondary-fixed px-3 py-1 text-xs font-bold tracking-wider text-secondary uppercase">Event Nasional Sedang Berlangsung</span>
                        </div>
                        <h2 class="text-2xl font-extrabold tracking-tight text-on-surface sm:text-3xl">Tryout Akbar Nasional SKD CASN 2025 #Vol 6</h2>
                        <p class="text-sm leading-relaxed text-on-surface-variant">Simulasikan kondisi riil ruangan tes CAT BKN. Ribuan peserta berkompetisi memperebutkan peringkat nasional dengan pemantauan sistem anti-kecurangan ketat.</p>

                        <div class="flex items-center justify-between rounded-2xl border border-surface-container bg-white p-5 shadow-sm">
                            <div>
                                <span class="text-xs font-medium text-on-surface-variant">Total Prize Pool &amp; Beasiswa</span>
                                <div class="mt-0.5 text-2xl font-extrabold text-secondary">Paket Belajar dan Hadiah Menarik</div>
                                <span class="text-xs text-on-surface-variant">+ Paket Bimbel SKB Gratis untuk Top 50</span>
                            </div>
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-secondary-fixed text-secondary shadow-sm">
                                <span class="material-symbols-outlined text-[32px]">emoji_events</span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2 text-xs text-on-surface-variant">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px] text-primary-container">timer_10</span>
                                <span>1x Kesempatan Pengerjaan Wajib Selesai 100 Menit</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px] text-primary-container">security</span>
                                <span>Sistem Proteksi Anti-Cheat: Deteksi Tab Switch &amp; Perangkat Ganda</span>
                            </div>
                        </div>

                        <div>
                            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-primary-container px-6 py-3 text-sm font-bold text-on-primary shadow-sm transition-all hover:bg-primary">
                                <span>Daftar Tryout Akbar Sekarang</span>
                                <span class="material-symbols-outlined text-[18px]">how_to_reg</span>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-6">
                        <div class="rounded-2xl border border-surface-container bg-white p-6 shadow-sm">
                            <div class="mb-4 flex items-center justify-between border-b border-surface-container pb-3">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[24px] text-secondary">military_tech</span>
                                    <span class="text-base font-bold text-on-surface">Top Peringkat Nasional Sementara</span>
                                </div>
                                <span class="text-xs font-medium text-on-surface-variant">14.280 Peserta Ikut</span>
                            </div>

                            <div class="flex flex-col gap-2.5">
                                @foreach ([
                                    ['rank' => '1', 'name' => 'Dita Anandita', 'formation' => 'Formasi: Analis Kebijakan - Kemenkeu', 'score' => '468', 'time' => '78m 12s'],
                                    ['rank' => '2', 'name' => 'Rian Pratama', 'formation' => 'Formasi: Auditor Pertama - BPK RI', 'score' => '462', 'time' => '82m 45s'],
                                    ['rank' => '3', 'name' => 'Siti Nurhaliza', 'formation' => 'Formasi: Calon Jaksa - Kejagung', 'score' => '459', 'time' => '89m 04s'],
                                    ['rank' => '4', 'name' => 'Bima Arya S.', 'formation' => 'Formasi: Pengelola PBJ - KemenPUPR', 'score' => '454', 'time' => '91m 30s'],
                                ] as $entry)
                                    <div class="flex items-center justify-between rounded-xl border border-surface-container p-3.5 {{ $entry['rank'] === '1' ? 'bg-surface-container-low' : 'bg-white' }}">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold shadow-sm {{ $entry['rank'] === '1' ? 'bg-secondary-container text-on-secondary-container' : 'bg-surface-container-high text-on-surface-variant' }}">{{ $entry['rank'] }}</div>
                                            <div>
                                                <span class="block text-sm font-bold text-on-surface">{{ $entry['name'] }}</span>
                                                <span class="text-xs text-on-surface-variant">{{ $entry['formation'] }}</span>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="block text-base font-extrabold text-primary-container">{{ $entry['score'] }}</span>
                                            <span class="text-[11px] text-on-surface-variant">{{ $entry['time'] }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-4 text-center">
                                <a href="{{ route('register') }}" class="inline-flex items-center gap-1 text-xs font-bold text-primary-container hover:underline">
                                    <span>Lihat Seluruh Leaderboard 500 Besar</span>
                                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Testimoni --}}
        <section id="testimoni" class="w-full border-b border-surface-container bg-white py-16">
            <div class="mx-auto max-w-7xl px-4 md:px-6 lg:px-8">
                <div data-reveal class="mx-auto mb-12 max-w-2xl text-center">
                    <span class="rounded-full border border-primary-container/20 bg-primary-fixed px-3.5 py-1 text-xs font-bold tracking-wider text-primary-container uppercase">Kisah Lolos Formasi</span>
                    <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-on-surface sm:text-3xl">Diverifikasi dari Alumni Resmi Ujian CASN</h2>
                    <p class="mt-2 text-sm text-on-surface-variant">Transparansi hasil nyata dari pejuang NIP yang berlatih menggunakan simulasi ASNVERSE.</p>
                </div>

                <div data-reveal-group class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach ([
                        ['score' => '462', 'quote' => 'Tampilan simulasi ASNVERSE sangat identik dengan layar CAT asli di Kanreg BKN Surabaya. Di hari H ujian, saya tidak canggung sama sekali dan bisa selesai 12 menit lebih awal.', 'initials' => 'FA', 'name' => 'Fahmi Ardiansyah, S.E.', 'role' => 'Analis Pajak • Ditjen Pajak Kemenkeu RI', 'tone' => 'bg-primary-container text-on-primary'],
                        ['score' => '455', 'quote' => 'Subtes TKP di platform ini melatih nalar integritas yang benar-benar HOTS, bukan sekadar hafalan normatif. Sangat efektif membentuk pola pikir ASN profesional.', 'initials' => 'NR', 'name' => 'Nadia Rahmadani, S.H.', 'role' => 'Jaksa Ahli Pertama • Kejaksaan Agung RI', 'tone' => 'bg-secondary text-on-secondary'],
                        ['score' => '471', 'quote' => 'Peta diagnostik kelemahan membantu saya memprioritaskan waktu. Nilai TIU saya yang awalnya 75 naik drastis menjadi 150 di tes resmi BKN.', 'initials' => 'GP', 'name' => 'Gilang Permadi, S.Ak.', 'role' => 'Auditor Ahli Pertama • BPKP Perwakilan', 'tone' => 'bg-tiu-blue text-on-primary'],
                    ] as $testimonial)
                        <div class="flex flex-col justify-between rounded-2xl border border-surface-container bg-white p-6 shadow-sm transition-all hover:border-primary-container/30 hover:shadow-md">
                            <div class="mb-4">
                                <div class="mb-3 flex items-center justify-between">
                                    <div class="flex text-secondary">
                                        @for ($i = 0; $i < 5; $i++)
                                            <span class="material-symbols-outlined fill text-[18px]">star</span>
                                        @endfor
                                    </div>
                                    <span class="rounded-md border border-primary-container/20 bg-primary-fixed px-2.5 py-1 text-xs font-extrabold text-primary-container">Skor SKD: {{ $testimonial['score'] }}</span>
                                </div>
                                <p class="mb-4 text-xs leading-relaxed text-on-surface italic sm:text-sm">“{{ $testimonial['quote'] }}”</p>
                            </div>
                            <div class="flex items-center gap-3 border-t border-surface-container pt-3">
                                <div class="flex h-9 w-9 items-center justify-center rounded-full text-xs font-bold shadow-sm {{ $testimonial['tone'] }}">{{ $testimonial['initials'] }}</div>
                                <div>
                                    <span class="block text-xs font-bold text-on-surface">{{ $testimonial['name'] }}</span>
                                    <span class="block text-[11px] text-on-surface-variant">{{ $testimonial['role'] }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- FAQ --}}
        <section id="faq" class="relative w-full border-b border-surface-container bg-surface-container-low py-16">
            <div class="relative z-10 mx-auto max-w-4xl px-4 md:px-6 lg:px-8">
                <div data-reveal class="mb-10 text-center">
                    <span class="rounded-full border border-surface-container bg-white px-3.5 py-1 text-xs font-bold tracking-wider text-primary-container uppercase shadow-sm">Bantuan &amp; Panduan</span>
                    <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-on-surface sm:text-3xl">Pertanyaan yang Sering Diajukan</h2>
                    <p class="mt-2 text-sm text-on-surface-variant">Penjelasan teknis seputar simulasi, pembayaran, dan sistem ujian ASNVERSE.</p>
                </div>

                <div data-reveal-group class="space-y-3">
                    @foreach ([
                        ['q' => 'Apakah simulasi CAT ASNVERSE sama persis dengan tes resmi BKN?', 'a' => 'Ya. Antarmuka simulasi ASNVERSE dirancang mengikuti standar visual CAT BKN terkini, mencakup tombol navigator 1-110, penanda status jawaban (dijawab, belum, ragu-ragu), batas waktu otomatis 100 menit, serta pembobotan nilai resmi KepmenPAN-RB No. 321/2024.'],
                        ['q' => 'Bagaimana cara kerja akun Free Trial?', 'a' => 'Pengguna dapat langsung mengerjakan 1 paket lengkap simulasi SKD (110 soal) secara gratis tanpa perlu memasukkan metode pembayaran. Skor dan pembahasan singkat akan langsung muncul begitu ujian selesai dikirim.'],
                        ['q' => 'Apakah bisa diakses melalui smartphone atau tablet?', 'a' => 'Bisa. Seluruh modul dapat diakses lancar di smartphone dan tablet. Namun untuk melatih daya tahan mental dan visual kondisi tes sebenarnya, kami sangat merekomendasikan penggunaan laptop atau PC dengan browser Google Chrome.'],
                        ['q' => 'Bagaimana mekanisme sistem perangkingan formasi instansi?', 'a' => 'Setiap mengerjakan tryout, Anda dapat memilih instansi sasaran Anda (misalnya Kemenkeu, BPK RI, Kejaksaan, dsb). Nilai Anda akan dirangking bersama seluruh peserta lain yang memilih kementerian atau instansi yang sama sehingga posisi kompetisi Anda terlihat transparan.'],
                    ] as $faq)
                        <div x-data="{ open: false }" class="rounded-xl border border-surface-container bg-white p-4 shadow-sm">
                            <button type="button" x-on:click="open = ! open" class="flex w-full items-center justify-between text-left text-sm font-bold text-on-surface">
                                <span>{{ $faq['q'] }}</span>
                                <span class="material-symbols-outlined text-[20px] text-primary-container transition-transform" x-bind:class="open ? 'rotate-180' : ''">expand_more</span>
                            </button>
                            <div x-show="open" x-cloak class="mt-2 border-t border-surface-container pt-2 text-xs leading-relaxed text-on-surface-variant">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section class="w-full bg-white py-16">
            <div class="mx-auto max-w-7xl px-4 md:px-6 lg:px-8">
                <div data-reveal class="flex flex-col items-center justify-between gap-8 rounded-3xl bg-primary-container p-8 text-on-primary shadow-xl md:flex-row md:p-12">
                    <div class="max-w-xl text-center md:text-left">
                        <span class="mb-2 block text-xs font-bold tracking-wider text-secondary-fixed uppercase">Persiapan Lebih Awal, Peluang Lebih Tinggi</span>
                        <h2 class="text-2xl leading-snug font-extrabold tracking-tight text-white sm:text-3xl">Mulai Langkah Pertama Menuju NIP Impian Hari Ini.</h2>
                        <p class="mt-2 text-xs leading-relaxed text-white/80 sm:text-sm">Bergabunglah bersama {{ number_format($totalParticipants, 0, ',', '.') }}+ calon aparatur sipil negara yang telah berlatih dengan simulasi standar asli BKN.</p>
                    </div>
                    <div class="flex w-full flex-col items-center gap-3 sm:flex-row md:w-auto">
                        <a href="{{ route('register') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-secondary-container px-6 py-3.5 text-xs font-bold text-on-secondary-container shadow-sm transition-all hover:bg-secondary-fixed-dim sm:w-auto">
                            <span class="material-symbols-outlined text-[16px]">login</span>
                            <span>Daftar Akun Gratis</span>
                        </a>
                        <a href="#katalog-paket" class="inline-flex w-full items-center justify-center rounded-xl border border-white/30 px-6 py-3.5 text-xs font-semibold text-white transition-colors hover:bg-white/10 sm:w-auto">
                            <span>Lihat Semua Paket</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="w-full border-t border-primary bg-primary-container pt-16 pb-12 text-white">
        <div class="mx-auto max-w-7xl px-4 md:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 border-b border-white/15 pb-12 md:grid-cols-2 lg:grid-cols-12">
                <div class="flex flex-col gap-4 lg:col-span-5">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/brand/logo-96.png') }}" alt="Logo ASNVERSE" class="h-10 w-10 rounded-xl bg-white shadow-md">
                        <div class="flex flex-col">
                            <span class="text-xl font-bold tracking-tight text-white">ASNVERSE</span>
                            <span class="-mt-0.5 text-[11px] font-semibold tracking-wider text-secondary-fixed uppercase">Platform Bimbel &amp; Tryout CAT No. 1</span>
                        </div>
                    </div>
                    <p class="max-w-sm text-xs leading-relaxed text-white/80">Platform persiapan seleksi CASN (CPNS &amp; PPPK) dan Sekolah Kedinasan terdepan di Indonesia. Mengusung simulasi 100% presisi standar CAT BKN, evaluasi titik lemah berbasis AI diagnostik, dan materi HOTS teruji.</p>
                    <div class="inline-flex w-fit items-center gap-2 rounded-lg border border-white/20 bg-white/10 px-3 py-1.5">
                        <span class="material-symbols-outlined text-[18px] text-secondary-fixed">verified_user</span>
                        <div class="text-[11px] font-medium">
                            <span class="font-bold text-white">Sesuai KepmenPAN-RB</span>
                            <span class="text-white/80">No. 321 Tahun 2024</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 pt-2">
                        @foreach ([['icon' => 'photo_camera', 'title' => 'Instagram'], ['icon' => 'smart_display', 'title' => 'TikTok'], ['icon' => 'play_circle', 'title' => 'YouTube'], ['icon' => 'send', 'title' => 'Telegram']] as $social)
                            <a href="#" title="{{ $social['title'] }}" class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/20 bg-white/10 text-white transition-colors hover:bg-white/20">
                                <span class="material-symbols-outlined text-[18px]">{{ $social['icon'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col gap-3 lg:col-span-4">
                    <h4 class="text-sm font-bold tracking-wider text-white uppercase">Simulasi &amp; Fitur CAT</h4>
                    <ul class="flex flex-col gap-2.5 text-xs text-white/80">
                        @foreach ([
                            ['label' => 'Simulasi CAT SKD 110 Soal', 'href' => '#subtes-resmi'],
                            ['label' => 'Pilihan Paket Belajar (Free s.d. Gold)', 'href' => '#katalog-paket'],
                            ['label' => 'Tryout Akbar Nasional Berhadiah', 'href' => '#challenge-berhadiah'],
                            ['label' => 'Diagnostik AI & Peta Titik Lemah', 'href' => '#keunggulan'],
                            ['label' => 'Bank Soal HOTS Penalaran 2025', 'href' => '#subtes-resmi'],
                            ['label' => 'Leaderboard & Ranking Instansi', 'href' => '#challenge-berhadiah'],
                        ] as $link)
                            <li class="transition-colors hover:text-white">
                                <a class="flex items-center gap-2" href="{{ $link['href'] }}">
                                    <span class="material-symbols-outlined text-[14px] text-secondary-fixed">arrow_forward</span>{{ $link['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex flex-col gap-3 lg:col-span-3">
                    <h4 class="text-sm font-bold tracking-wider text-white uppercase">Bantuan &amp; Regulasi</h4>
                    <ul class="flex flex-col gap-2.5 text-xs text-white/80">
                        @foreach ([
                            ['label' => 'Panduan Sistem CAT', 'href' => '#faq'],
                            ['label' => 'Nilai Ambang Batas 2024', 'href' => '#subtes-resmi'],
                            ['label' => 'Syarat & Ketentuan', 'href' => '#'],
                            ['label' => 'Kebijakan Privasi', 'href' => '#'],
                            ['label' => 'Hubungi Customer Care', 'href' => '#'],
                        ] as $link)
                            <li class="transition-colors hover:text-white">
                                <a class="flex items-center gap-2" href="{{ $link['href'] }}">
                                    <span class="material-symbols-outlined text-[14px] text-secondary-fixed">arrow_forward</span>{{ $link['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="flex flex-col items-center justify-between gap-4 pt-8 text-xs text-white/70 sm:flex-row">
                <span>© 2025 ASNVERSE. Hak Cipta Dilindungi Undang-Undang.</span>
                <div class="flex items-center gap-4 text-[11px]">
                    <span>Standarisasi C.A.T BKN</span>
                    <span>•</span>
                    <span>Terdaftar &amp; Terverifikasi</span>
                </div>
            </div>
        </div>
    </footer>

    <style>
        html { scroll-behavior: smooth; }
        [data-reveal], [data-reveal-group] > * {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity .7s ease, transform .7s ease;
        }
        [data-reveal].is-visible, [data-reveal-group] > *.is-visible {
            opacity: 1;
            transform: none;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            document.querySelectorAll('[data-reveal]').forEach(function (el) { io.observe(el); });
            document.querySelectorAll('[data-reveal-group]').forEach(function (group) {
                Array.from(group.children).forEach(function (child, index) {
                    child.style.transitionDelay = (index * 90) + 'ms';
                    io.observe(child);
                });
            });
        });
    </script>

    @if ($adminChatUrl)
        <a
            href="{{ $adminChatUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Chat Admin WhatsApp"
            class="fixed bottom-6 right-6 z-[60] flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg transition-transform hover:scale-105 hover:bg-[#20ba59] focus:outline-none focus:ring-2 focus:ring-[#25D366]/50 focus:ring-offset-2"
        >
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-7 w-7" aria-hidden="true">
                <path d="M20.52 3.48A11.94 11.94 0 0 0 12.02 0C5.39 0 .02 5.37.02 12c0 2.12.55 4.19 1.6 6.02L0 24l6.15-1.61A11.95 11.95 0 0 0 12.02 24C18.65 24 24 18.63 24 12c0-3.2-1.24-6.21-3.48-8.52ZM12.02 21.8c-1.82 0-3.6-.49-5.16-1.42l-.37-.22-3.65.96.98-3.56-.24-.37A9.77 9.77 0 0 1 2.22 12c0-5.4 4.4-9.8 9.8-9.8 2.62 0 5.08 1.02 6.93 2.87A9.73 9.73 0 0 1 21.82 12c0 5.4-4.4 9.8-9.8 9.8Zm5.37-7.34c-.29-.15-1.73-.85-2-.95-.27-.1-.46-.15-.66.15-.2.29-.76.95-.93 1.14-.17.2-.34.22-.63.07-.29-.15-1.24-.46-2.36-1.46-.87-.77-1.46-1.73-1.63-2.02-.17-.29-.02-.45.13-.6.13-.13.29-.34.44-.51.15-.17.2-.29.29-.49.1-.2.05-.37-.02-.52-.07-.15-.66-1.59-.9-2.18-.24-.58-.48-.5-.66-.5h-.56c-.2 0-.52.07-.79.37-.27.29-1.04 1.02-1.04 2.49 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.27.49 1.7.63.71.23 1.36.2 1.87.12.57-.08 1.73-.71 1.97-1.39.24-.68.24-1.27.17-1.39-.07-.12-.27-.2-.56-.34Z"/>
            </svg>
        </a>
    @endif

    @if ($landingFlyer)
        <div x-data="{ open: true, zoomed: false, remaining: 30, timer: null }" x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             x-init="timer = setInterval(() => { if (!$data.open) { clearInterval($data.timer); return; } if ($data.remaining > 0) $data.remaining--; else { $data.open = false; clearInterval($data.timer); } }, 1000)"
             class="fixed inset-0 z-[90] flex items-center justify-center bg-black/50 p-4">
            <div x-show="open" x-cloak
                 x-transition:enter="transition ease-out duration-300 delay-100"
                 x-transition:enter-start="opacity-0 scale-90"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-90"
                 class="relative w-full max-w-5xl overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-black/5" @click.outside="open = false">
                <button type="button" @click="open = false" class="absolute right-3 top-3 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-black/40 text-white backdrop-blur hover:bg-black/60" aria-label="Tutup">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
                <div class="relative">
                    <img src="{{ $landingFlyer->imageUrl() }}" alt="{{ $landingFlyer->title ?? 'Flyer' }}" class="h-[720px] max-h-[80vh] w-full object-cover">
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    @if ($landingFlyer->title)
                        <div class="absolute inset-x-0 bottom-0 p-5 pr-16">
                            <div class="flex items-end justify-between gap-3">
                                <h3 class="text-2xl font-extrabold leading-tight text-white drop-shadow-md">{{ $landingFlyer->title }}</h3>
                                @if ($landingFlyer->detail_url)
                                    <a href="{{ $landingFlyer->detail_url }}" target="_blank" rel="noopener noreferrer" class="shrink-0 inline-flex items-center gap-1.5 rounded-xl bg-primary-container px-3.5 py-2 text-xs font-bold text-on-primary shadow-sm transition-all hover:bg-primary">
                                        <span>{{ $landingFlyer->detailLabel() }}</span>
                                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                    <button type="button" @click="zoomed = true" class="absolute left-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-black/40 text-white backdrop-blur hover:bg-black/60" aria-label="Perbesar gambar">
                        <span class="material-symbols-outlined text-[20px]">zoom_in</span>
                    </button>
                    <div class="absolute bottom-3 right-3 flex h-10 w-10 items-center justify-center rounded-full bg-black/60 text-white backdrop-blur text-sm font-bold">
                        <span x-text="remaining"></span>
                    </div>
                </div>
                <div class="h-1.5 w-full bg-surface-container">
                    <div class="h-full bg-primary-container transition-all duration-1000 ease-linear" :style="'width: ' + (remaining / 30 * 100) + '%'" ></div>
                </div>
            </div>

            <div x-show="zoomed" x-cloak x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center bg-black/80 p-4" @click="zoomed = false">
                <button type="button" @click="zoomed = false" class="absolute right-4 top-4 flex h-10 w-10 items-center justify-center rounded-full bg-white/20 text-white hover:bg-white/40" aria-label="Tutup">
                    <span class="material-symbols-outlined text-[24px]">close</span>
                </button>
                <img src="{{ $landingFlyer->imageUrl() }}" alt="{{ $landingFlyer->title ?? 'Flyer' }}" class="max-h-[90vh] max-w-[90vw] object-contain" @click.stop>
            </div>
        </div>
    @endif
</div>
