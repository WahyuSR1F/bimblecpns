<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ?? 'Dashboard Peserta — ASNVERSE' }}</title>
        <meta name="description" content="Dashboard peserta ASNVERSE: pantau skor tryout, passing grade, akurasi, dan rekomendasi belajar CAT CPNS.">
        <link rel="icon" type="image/png" href="{{ asset('images/brand/logo-96.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

        <style>
            * { font-family: 'Plus Jakarta Sans', sans-serif; }
            .material-symbols-outlined {
                font-family: 'Material Symbols Outlined';
                font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
                display: inline-block;
                vertical-align: middle;
                line-height: 1;
            }
            .material-symbols-outlined.fill { font-variation-settings: 'FILL' 1; }
            ::-webkit-scrollbar { width: 5px; height: 5px; }
            ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
            ::-webkit-scrollbar-track { background: transparent; }
            [x-cloak] { display: none !important; }
        </style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-[#F5F8FF] text-slate-800 antialiased flex h-screen overflow-hidden text-sm" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
        <!-- Mobile overlay -->
        <div x-cloak x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-slate-900/40 backdrop-blur-sm lg:hidden"></div>
        @php
            $sidebarMember = auth()->user();

            $sidebarParticipant = $sidebarMember?->email
                ? \App\Models\Participant::query()->where('email', $sidebarMember->email)->first()
                : null;

            $sidebarPackageActive = $sidebarParticipant !== null
                && $sidebarParticipant->status === 'active'
                && ($sidebarParticipant->active_until === null || ! $sidebarParticipant->active_until->isPast());

            $sidebarPackageLabel = $sidebarPackageActive
                ? \Illuminate\Support\Str::of($sidebarParticipant->package?->name ?? $sidebarParticipant->tierLabel())->replaceFirst('Paket ', '')->toString()
                : null;

            $sidebarPackageDays = $sidebarPackageActive && $sidebarParticipant->active_until !== null
                ? max(0, (int) now()->startOfDay()->diffInDays($sidebarParticipant->active_until->startOfDay(), false))
                : null;

            $sidebarPacketCount = \App\Models\QuestionPacket::query()->where('status', 'published')->count();

            $sidebarAttemptCount = $sidebarMember
                ? \App\Models\ExamAttempt::query()
                    ->where('user_id', $sidebarMember->id)
                    ->whereNotNull('completed_at')
                    ->count()
                : 0;

            $sidebarHasLiveEvent = \App\Models\Event::query()
                ->where('status', 'live')
                ->exists();

            $sidebarLeaderboardLive = \App\Models\Participant::query()->active()->exists();

            $sidebarCommunityLocked = ! $sidebarPackageActive
                || in_array($sidebarParticipant?->tier, ['trial', 'free'], true);

            $breadcrumbPage = match (true) {
                request()->routeIs('member.leaderboard') => 'Leaderboard Nasional',
                request()->routeIs('member.events') => 'Event & Challenge',
                request()->routeIs('member.event-detail') => 'Detail Event',
                request()->routeIs('member.simulation') => 'Simulasi Ujian CAT',
                request()->routeIs('member.results', 'member.results-analysis') => 'Hasil & Analisis Tryout',
                request()->routeIs('member.tryout-results') => 'Hasil Tryout',
                request()->routeIs('member.discussions', 'member.question-discussions') => 'Pembahasan Soal',
                request()->routeIs('member.community') => 'Komunitas WhatsApp',
                request()->routeIs('member.settings') => 'Pengaturan Akun',
                default => null,
            };

            $memberFlyer = \App\Models\Flyer::activeFor('member');
            $showMemberFlyer = $memberFlyer !== null && ! session('member_flyer_shown', false);
            if ($showMemberFlyer) {
                session(['member_flyer_shown' => true]);
            }
        @endphp

        <!-- Left sidebar -->
        <aside class="fixed top-0 left-0 z-40 flex h-screen w-64 flex-col justify-between bg-white border-r border-slate-200/80 select-none transition-transform duration-200 lg:translate-x-0" :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" @click="if ($event.target.closest('a[wire\\:navigate], a[href]')) sidebarOpen = false">
            <div class="flex flex-col flex-1 overflow-y-auto">
                <!-- Brand -->
                <div class="h-16 px-5 flex items-center justify-between border-b border-slate-100 shrink-0">
                    <a href="{{ route('member.dashboard') }}" wire:navigate class="flex items-center gap-2.5">
                        <img src="{{ asset('images/brand/logo-96.png') }}" alt="Logo ASNVERSE" class="w-8 h-8 rounded-lg shadow-sm ring-1 ring-slate-900/10">
                        <div class="flex flex-col">
                            <span class="text-base font-bold tracking-tight text-slate-900 leading-tight">ASNVERSE</span>
                            <span class="text-[11px] text-slate-500 font-medium">Portal Peserta CPNS</span>
                        </div>
                    </a>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600 tracking-wide">CAT v2.4</span>
                </div>

                <!-- Navigation -->
                <nav aria-label="Menu peserta" class="px-3 py-4 space-y-4 text-xs font-medium">
                    <!-- Utama -->
                    <div>
                        <p class="px-2.5 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Utama</p>
                        <div class="space-y-0.5">
                            <a href="{{ route('member.dashboard') }}" wire:navigate class="flex items-center justify-between px-2.5 py-2 rounded-lg {{ request()->routeIs('member.dashboard') ? 'bg-blue-50 text-blue-800 font-semibold shadow-xs border border-blue-100/70' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors">
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('member.dashboard') ? 'text-blue-800' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <rect height="7" rx="1.5" width="7" x="3" y="3"></rect>
                                        <rect height="7" rx="1.5" width="7" x="14" y="3"></rect>
                                        <rect height="7" rx="1.5" width="7" x="14" y="14"></rect>
                                        <rect height="7" rx="1.5" width="7" x="3" y="14"></rect>
                                    </svg>
                                    <span>Dashboard / Beranda</span>
                                </div>
                                @if (request()->routeIs('member.dashboard'))
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#0B5CF5]"></span>
                                @endif
                            </a>

                            <a href="{{ route('member.simulation') }}" wire:navigate class="flex items-center justify-between px-2.5 py-2 rounded-lg {{ request()->routeIs('member.simulation') ? 'bg-blue-50 text-blue-800 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors">
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('member.simulation') ? 'text-blue-800' : 'text-slate-400' }} shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span>Simulasi Ujian CAT</span>
                                </div>
                                @if ($sidebarPackageLabel !== null)
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200/50">{{ $sidebarPackageLabel }}</span>
                                @endif
                            </a>

                            <a href="{{ route('member.discussions') }}" wire:navigate class="flex items-center justify-between px-2.5 py-2 rounded-lg {{ request()->routeIs('member.discussions') || request()->routeIs('member.question-discussions') ? 'bg-blue-50 text-blue-800 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors">
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('member.discussions') || request()->routeIs('member.question-discussions') ? 'text-blue-800' : 'text-slate-400' }} shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span>Pembahasan Soal</span>
                                </div>
                                @if ($sidebarPacketCount > 0)
                                    <span class="text-[10px] px-1.5 py-0.5 rounded font-semibold bg-blue-50 text-blue-800">{{ $sidebarPacketCount }} Paket</span>
                                @endif
                            </a>
                        </div>
                    </div>

                    <!-- Performa & Event -->
                    <div>
                        <p class="px-2.5 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Performa &amp; Event</p>
                        <div class="space-y-0.5">
                            <a href="{{ route('member.results') }}" wire:navigate class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg {{ request()->routeIs('member.results') || request()->routeIs('member.tryout-results') || request()->routeIs('member.results-analysis') ? 'bg-blue-50 text-blue-800 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors">
                                <svg class="w-4 h-4 {{ request()->routeIs('member.results') || request()->routeIs('member.tryout-results') || request()->routeIs('member.results-analysis') ? 'text-blue-800' : 'text-slate-400' }} shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <span>Hasil &amp; Analisis Tryout</span>
                            </a>

                            <a href="{{ route('member.events') }}" wire:navigate class="flex items-center justify-between px-2.5 py-2 rounded-lg {{ request()->routeIs('member.events') ? 'bg-blue-50 text-blue-800 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors">
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('member.events') ? 'text-blue-800' : 'text-slate-400' }} shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M8 21h8m-4-4v4M5 4h14a1 1 0 011 1v3a5 5 0 01-5 5h-4a5 5 0 01-5-5V5a1 1 0 011-1zM5 7H3a2 2 0 00-2 2 3 3 0 003 3h1m14-5h2a2 2 0 012 2 3 3 0 01-3 3h-1" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span>Challenge &amp; Event Akbar</span>
                                </div>
                                @if (request()->routeIs('member.events'))
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#0B5CF5]"></span>
                                @elseif ($sidebarHasLiveEvent)
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 flex items-center gap-1 border border-rose-200/50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                        Live
                                    </span>
                                @endif
                            </a>

                            <a href="{{ route('member.leaderboard') }}" wire:navigate class="flex items-center justify-between px-2.5 py-2 rounded-lg {{ request()->routeIs('member.leaderboard') ? 'bg-blue-50 text-blue-800 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors">
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('member.leaderboard') ? 'text-blue-800' : 'text-slate-400' }} shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span>Leaderboard Nasional</span>
                                </div>
                                @if (request()->routeIs('member.leaderboard'))
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#0B5CF5]"></span>
                                @elseif ($sidebarLeaderboardLive)
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-800 border border-blue-100">Live</span>
                                @endif
                            </a>
                        </div>
                    </div>

                    <!-- Lainnya -->
                    <div>
                        <p class="px-2.5 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Lainnya</p>
                        <div class="space-y-0.5">
                            <a href="{{ route('member.packages') }}" wire:navigate class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg {{ request()->routeIs('member.packages') ? 'bg-blue-50 text-blue-800 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <span>Katalog Paket Belajar</span>
                            </a>

                            <a href="{{ route('member.community') }}" wire:navigate class="flex items-center justify-between px-2.5 py-2 rounded-lg {{ request()->routeIs('member.community') ? 'bg-blue-50 text-blue-800 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors">
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('member.community') ? 'text-blue-800' : 'text-slate-400' }} shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span>Komunitas WhatsApp</span>
                                </div>
                                @if (request()->routeIs('member.community'))
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#0B5CF5]"></span>
                                @elseif ($sidebarCommunityLocked)
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-500 border border-slate-200">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <rect x="5" y="11" width="14" height="10" rx="2"></rect>
                                            <path d="M8 11V8a4 4 0 118 0v3" stroke-linecap="round"></path>
                                        </svg>
                                        Terkunci
                                    </span>
                                @endif
                            </a>

                            <a href="{{ route('member.settings') }}" wire:navigate class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg {{ request()->routeIs('member.settings') ? 'bg-blue-50 text-blue-800 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors">
                                <svg class="w-4 h-4 {{ request()->routeIs('member.settings') ? 'text-blue-800' : 'text-slate-400' }} shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <span>Pengaturan Akun</span>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- Sidebar footer -->
            <div class="p-3 border-t border-slate-200/80 shrink-0 bg-white flex flex-col gap-2">
                @if ($sidebarPackageLabel !== null)
                    <div class="flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-lg bg-slate-50 border border-slate-200/70 text-[11px]">
                        <div class="flex items-center gap-1.5 min-w-0 text-slate-600">
                            <span class="w-2 h-2 shrink-0 rounded-full bg-emerald-500"></span>
                            <span class="truncate font-medium">{{ $sidebarParticipant->tierLabel() }}</span>
                        </div>
                        <span class="shrink-0 font-semibold text-emerald-700">{{ $sidebarPackageDays !== null ? $sidebarPackageDays.' hari' : 'Aktif' }}</span>
                    </div>
                @endif
                <a href="#" class="flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-lg text-[11px] font-semibold text-[#0B5CF5] hover:bg-slate-50 transition-colors border border-transparent hover:border-slate-200">
                    <svg class="w-3.5 h-3.5 text-[#0B5CF5]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3m.08 4h.01"></path>
                    </svg>
                    <span>Pusat Bantuan &amp; Helpdesk</span>
                </a>
            </div>
        </aside>

        <!-- Main content -->
        <div class="ml-0 flex flex-1 flex-col h-full overflow-hidden bg-[#F5F8FF] lg:ml-64">
            @if (session('impersonator_id'))
                <div class="z-[60] flex shrink-0 items-center justify-between gap-3 bg-amber-500 px-4 py-2 text-xs font-semibold text-white shadow-md">
                    <span class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">visibility</span> Mode Incognito: Anda sedang melihat sebagai {{ auth()->user()?->name }}.</span>
                    <form method="POST" action="{{ route('impersonate.stop') }}">
                        @csrf
                        <button type="submit" class="rounded-md bg-white/20 px-3 py-1 text-[11px] font-bold hover:bg-white/30">Kembali ke Admin</button>
                    </form>
                </div>
            @endif
            <!-- Topbar -->
            <header class="h-16 px-3 sm:px-6 border-b border-slate-200/80 bg-white flex items-center justify-between gap-2 sm:gap-4 shrink-0 z-20">
                <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                    <button type="button" @click="sidebarOpen = true" aria-label="Buka menu" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 lg:hidden">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </button>

                    <a href="{{ route('member.dashboard') }}" wire:navigate class="flex items-center gap-2 lg:hidden">
                        <img src="{{ asset('images/brand/logo-96.png') }}" alt="Logo ASNVERSE" class="h-8 w-8 rounded-lg shadow-sm ring-1 ring-slate-900/10">
                        <span class="hidden text-sm font-bold tracking-tight text-slate-900 sm:inline">ASNVERSE</span>
                    </a>
                    <nav aria-label="Breadcrumb" class="hidden min-w-0 items-center gap-2 text-xs font-medium text-slate-500 sm:flex">
                        <a href="{{ route('member.dashboard') }}" wire:navigate class="flex shrink-0 items-center gap-1.5 font-semibold text-slate-700 transition-colors hover:text-[#0B5CF5]">
                            <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        @if ($breadcrumbPage)
                            <span class="shrink-0 text-slate-300">/</span>
                            <span class="truncate font-bold text-[#0B5CF5]">{{ $breadcrumbPage }}</span>
                        @endif
                    </nav>

                    <div class="hidden h-5 w-px bg-slate-200 xl:block"></div>

                    <div class="hidden items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200/80 text-xs font-semibold text-slate-700 shadow-2xs xl:inline-flex">
                        <svg class="w-3.5 h-3.5 text-[#0B5CF5] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        <span class="truncate">Target: <strong class="text-slate-900 font-bold">Kemenkeu RI — Analis Kebijakan Pajak</strong></span>
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100/70 text-amber-900 border border-amber-200/50 whitespace-nowrap">D-28 Ujian</span>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <button aria-label="Notifikasi Tryout" class="relative w-8 h-8 rounded-lg bg-slate-50 border border-slate-200/80 hover:bg-slate-100 flex items-center justify-center text-slate-600 transition-colors" type="button">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        <span class="absolute top-1.5 right-1.5 w-1.5 h-1.5 rounded-full bg-amber-500 ring-1 ring-white"></span>
                    </button>

                    <div class="h-5 w-px bg-slate-200"></div>

                    <button class="inline-flex items-center gap-1.5 px-2.5 sm:px-3.5 py-1.5 rounded-lg bg-[#0B5CF5] hover:bg-blue-900 text-white text-xs font-semibold shadow-xs transition-colors" type="button">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polygon fill="currentColor" points="10 8 16 12 10 16 10 8"></polygon>
                        </svg>
                        <span class="hidden sm:inline">Tryout Cepat</span>
                    </button>

                    <div class="h-5 w-px bg-slate-200"></div>

                    <!-- Profil peserta -->
                    <div class="relative" x-data="{ open: false, confirmLogout: false }" @click.outside="open = false" @keydown.escape.window="open = false; confirmLogout = false">
                        <button
                            type="button"
                            @click="open = !open"
                            aria-haspopup="true"
                            :aria-expanded="open"
                            aria-label="Menu profil"
                            class="flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 p-1 pr-2 text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition-colors"
                        >
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#0B5CF5] text-[11px] font-bold text-white">
                                {{ auth()->user()->initials() }}
                            </span>
                            <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9" stroke-linecap="round" stroke-linejoin="round"></polyline>
                            </svg>
                        </button>

                        <div x-show="open" x-cloak x-transition.origin.top.right class="absolute right-0 z-50 mt-2 w-64 overflow-hidden rounded-xl bg-white border border-slate-200 shadow-lg">
                            <div class="flex items-center gap-3 px-4 py-3 border-b border-slate-100">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#0B5CF5] text-xs font-bold text-white">
                                    {{ auth()->user()->initials() }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-slate-900">{{ auth()->user()->name }}</p>
                                    <p class="truncate text-[11px] text-slate-500">{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('member.settings') }}" wire:navigate @click="open = false" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <span>Pengaturan</span>
                                </a>
                                <button type="button" @click="open = false; confirmLogout = true" class="flex w-full items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-rose-600 hover:bg-rose-50 transition-colors">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </div>
                        </div>

                        <template x-teleport="body">
                            <div x-show="confirmLogout" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="member-logout-modal-title">
                                <div x-show="confirmLogout" x-transition.opacity class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="confirmLogout = false"></div>

                                <div x-show="confirmLogout" x-transition class="relative w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
                                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-rose-50 text-rose-600">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </div>
                                    <h2 id="member-logout-modal-title" class="mt-4 text-center text-lg font-bold text-slate-900">Keluar dari akun?</h2>
                                    <p class="mt-1.5 text-center text-xs leading-relaxed text-slate-500">
                                        Sesi kamu akan diakhiri dan kamu perlu masuk kembali untuk melanjutkan belajar.
                                    </p>

                                    <div class="mt-6 flex gap-3">
                                        <button type="button" @click="confirmLogout = false" class="flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                                            Batal
                                        </button>
                                        <form method="POST" action="{{ route('logout') }}" class="flex-1">
                                            @csrf
                                            <button type="submit" class="w-full rounded-xl bg-rose-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-rose-700 transition-colors">
                                                Ya, Keluar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 space-y-6">
                {{ $slot }}
            </main>
        </div>

        @if ($showMemberFlyer && $memberFlyer)
            <div x-data="{ open: true }" x-show="open" x-cloak class="fixed inset-0 z-[90] flex items-center justify-center bg-black/50 p-4" x-transition.opacity>
                <div class="relative w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl" @click.outside="open = false">
                    <button type="button" @click="open = false" class="absolute right-3 top-3 z-10 flex h-8 w-8 items-center justify-center rounded-full bg-black/40 text-white hover:bg-black/60" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                    <img src="{{ $memberFlyer->imageUrl() }}" alt="{{ $memberFlyer->title ?? 'Flyer' }}" class="w-full object-cover">
                    @if ($memberFlyer->title)
                        <div class="px-5 pt-4">
                            <h3 class="text-lg font-bold text-slate-900">{{ $memberFlyer->title }}</h3>
                        </div>
                    @endif
                    @if ($memberFlyer->detail_url)
                        <div class="p-5 pt-3">
                            <a href="{{ $memberFlyer->detail_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex w-full items-center justify-center rounded-xl bg-[#0B5CF5] px-4 py-2.5 text-sm font-bold text-white shadow-sm transition-all hover:bg-blue-900">
                                {{ $memberFlyer->detailLabel() }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <x-loading-overlay />

        @livewireScripts
    </body>
</html>