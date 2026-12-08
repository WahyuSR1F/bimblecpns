<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <script>
            (function () {
                var forceLight = function () { document.documentElement.classList.remove('dark'); };
                forceLight();
                document.addEventListener('DOMContentLoaded', forceLight);
                document.addEventListener('livewire:navigated', forceLight);
            })();
        </script>
        @livewireStyles

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

        <style>
            .material-symbols-outlined {
                font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
                display: inline-block;
                vertical-align: middle;
                line-height: 1;
            }

            .material-symbols-outlined.fill {
                font-variation-settings: 'FILL' 1;
            }

            [x-cloak] {
                display: none !important;
            }

            /* Scrollbar tipis khusus area admin */
            .admin-shell * {
                scrollbar-width: thin;
                scrollbar-color: var(--color-border-subtle) transparent;
            }

            .admin-shell *::-webkit-scrollbar {
                width: 6px;
                height: 6px;
            }

            .admin-shell *::-webkit-scrollbar-track {
                background: transparent;
            }

            .admin-shell *::-webkit-scrollbar-thumb {
                border-radius: 9999px;
                background-color: var(--color-border-subtle);
            }

            .admin-shell *::-webkit-scrollbar-thumb:hover {
                background-color: var(--color-on-surface-variant);
            }
        </style>
    </head>
    <body class="admin-shell min-h-screen bg-surface text-on-surface antialiased" x-data="{ sidebarOpen: false, confirmLogout: false }" @keydown.escape.window="confirmLogout = false">
        <!-- Mobile overlay -->
        <div
            x-cloak
            x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-on-surface/40 backdrop-blur-sm lg:hidden"
        ></div>

        <!-- ==================== SIDEBAR (236px Fixed) ==================== -->
        <aside
            class="fixed top-0 left-0 z-40 flex h-screen w-[236px] flex-col justify-between border-r border-border-subtle bg-white transition-transform duration-200 select-none lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <!-- Brand Logo Bar (tetap, tidak ikut scroll) -->
            <div class="flex h-14 shrink-0 items-center justify-between border-b border-border-subtle px-4">
                    <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2">
                        <img src="{{ asset('images/brand/logo-96.png') }}" alt="Logo ASNVERSE" class="h-8 w-8 shrink-0 rounded-lg shadow-sm">
                        <div>
                            <div class="flex items-center gap-1.5">
                                <span class="text-[15px] leading-none font-extrabold tracking-tight text-primary">ASNVERSE</span>
                            </div>
                            <span class="mt-0.5 block text-[10px] font-medium text-on-surface-variant">Admin Portal</span>
                        </div>
                    </a>
                    <span class="rounded-full bg-primary-light px-1.5 py-0.5 text-[9px] font-bold tracking-wide text-primary">v2.4</span>
            </div>

            <!-- Navigation Links (hanya area ini yang scroll) -->
            <div class="min-h-0 flex-1 space-y-4 overflow-y-auto overscroll-contain px-2.5 py-3">
                    <!-- UTAMA -->
                    <div>
                        <span class="mb-1 block px-2 text-[10px] font-bold tracking-wider text-on-surface-variant/70 uppercase">Utama</span>
                        <nav class="space-y-1">
                            <a
                                href="{{ route('dashboard') }}"
                                wire:navigate
                                @class([
                                    'flex items-center justify-between rounded-lg px-2.5 py-1.5 text-[12.5px] font-semibold transition-all',
                                    'bg-primary text-white shadow-sm' => request()->routeIs('dashboard'),
                                    'text-on-surface-variant hover:bg-surface hover:text-on-surface' => ! request()->routeIs('dashboard'),
                                ])
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="material-symbols-outlined text-[17px] leading-none">dashboard</span>
                                    <span>Dashboard</span>
                                </div>
                            </a>
                            <a
                                href="{{ route('reports') }}"
                                wire:navigate
                                @class([
                                    'flex items-center justify-between rounded-lg px-2.5 py-1.5 text-[12.5px] font-semibold transition-colors',
                                    'bg-primary text-white shadow-sm' => request()->routeIs('reports'),
                                    'text-on-surface-variant hover:bg-surface hover:text-on-surface' => ! request()->routeIs('reports'),
                                ])
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="material-symbols-outlined text-[17px] leading-none">bar_chart</span>
                                    <span>Laporan &amp; Analitik</span>
                                </div>
                            </a>
                        </nav>
                    </div>

                    <!-- MANAJEMEN TRYOUT -->
                    <div>
                        <span class="mb-1 block px-2 text-[10px] font-bold tracking-wider text-on-surface-variant/70 uppercase">Manajemen Tryout</span>
                        <nav class="space-y-1">
                            <a
                                href="{{ route('question-bank') }}"
                                wire:navigate
                                @class([
                                    'flex items-center justify-between rounded-lg px-2.5 py-1.5 text-[12.5px] font-semibold transition-colors',
                                    'bg-primary text-white shadow-sm' => request()->routeIs('question-bank'),
                                    'text-on-surface-variant hover:bg-surface hover:text-on-surface' => ! request()->routeIs('question-bank'),
                                ])
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="material-symbols-outlined text-[17px] leading-none">menu_book</span>
                                    <span>Bank Soal &amp; Pembahasan</span>
                                </div>
                                <span @class([
                                    'rounded px-1.5 py-0.5 text-[9px] font-bold',
                                    'bg-white/20 text-white' => request()->routeIs('question-bank'),
                                    'bg-surface-subtle text-on-surface-variant' => ! request()->routeIs('question-bank'),
                                ])>{{ \App\Models\QuestionPacket::count() }}</span>
                            </a>
                            @php
                                $adminPackageCount = \App\Models\Package::query()->count();
                            @endphp
                            <a
                                href="{{ route('packages') }}"
                                wire:navigate
                                @class([
                                    'flex items-center justify-between rounded-lg px-2.5 py-1.5 text-[12.5px] font-semibold transition-colors',
                                    'bg-primary text-white shadow-sm' => request()->routeIs('packages'),
                                    'text-on-surface-variant hover:bg-surface hover:text-on-surface' => ! request()->routeIs('packages'),
                                ])
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="material-symbols-outlined text-[17px] leading-none">layers</span>
                                    <span>Paket Belajar &amp; Member</span>
                                </div>
                                @if ($adminPackageCount > 0)
                                    <span @class([
                                        'rounded px-1.5 py-0.5 text-[9px] font-bold',
                                        'bg-white/20 text-white' => request()->routeIs('packages'),
                                        'bg-surface-subtle text-on-surface-variant' => ! request()->routeIs('packages'),
                                    ])>{{ number_format($adminPackageCount, 0, ',', '.') }}</span>
                                @elseif (request()->routeIs('packages'))
                                    <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                @endif
                            </a>
                            <a
                                href="{{ route('flyers') }}"
                                wire:navigate
                                @class([
                                    'flex items-center justify-between rounded-lg px-2.5 py-1.5 text-[12.5px] font-semibold transition-colors',
                                    'bg-primary text-white shadow-sm' => request()->routeIs('flyers'),
                                    'text-on-surface-variant hover:bg-surface hover:text-on-surface' => ! request()->routeIs('flyers'),
                                ])
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="material-symbols-outlined text-[17px] leading-none">image</span>
                                    <span>Flayer &amp; Promo</span>
                                </div>
                                <span @class([
                                    'rounded px-1.5 py-0.5 text-[9px] font-bold',
                                    'bg-white/20 text-white' => request()->routeIs('flyers'),
                                    'bg-surface-subtle text-on-surface-variant' => ! request()->routeIs('flyers'),
                                ])>{{ \App\Models\Flyer::query()->count() }}</span>
                            </a>

                            @php
                                $adminLiveEventCount = \App\Models\Event::query()
                                    ->where('status', 'live')
                                    ->count();
                            @endphp
                            <a
                                href="{{ route('events') }}"
                                wire:navigate
                                @class([
                                    'flex items-center justify-between rounded-lg px-2.5 py-1.5 text-[12.5px] font-semibold transition-colors',
                                    'bg-primary text-white shadow-sm' => request()->routeIs('events'),
                                    'text-on-surface-variant hover:bg-surface hover:text-on-surface' => ! request()->routeIs('events'),
                                ])
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="material-symbols-outlined text-[17px] leading-none">emoji_events</span>
                                    <span>Event &amp; Challenge</span>
                                </div>
                                @if ($adminLiveEventCount > 0)
                                    <span @class([
                                        'inline-flex items-center gap-1 rounded px-1.5 py-0.5 text-[9px] font-bold',
                                        'bg-yellow-300/20 text-yellow-100 ring-1 ring-yellow-200/30' => request()->routeIs('events'),
                                        'bg-yellow-100 text-yellow-800 ring-1 ring-yellow-300' => ! request()->routeIs('events'),
                                    ])>
                                        <span @class([
                                            'h-1.5 w-1.5 rounded-full animate-pulse',
                                            'bg-yellow-200' => request()->routeIs('events'),
                                            'bg-yellow-500' => ! request()->routeIs('events'),
                                        ])></span>
                                        Live
                                    </span>
                                @endif
                            </a>
                        </nav>
                    </div>

                    <!-- PENGGUNA & TRANSAKSI -->
                    <div>
                        <span class="mb-1 block px-2 text-[10px] font-bold tracking-wider text-on-surface-variant/70 uppercase">Pengguna &amp; Transaksi</span>
                        <nav class="space-y-1">
                            <a
                                href="{{ route('participants') }}"
                                wire:navigate
                                @class([
                                    'flex items-center justify-between rounded-lg px-2.5 py-1.5 text-[12.5px] font-semibold transition-colors',
                                    'bg-primary text-white shadow-sm' => request()->routeIs('participants'),
                                    'text-on-surface-variant hover:bg-surface hover:text-on-surface' => ! request()->routeIs('participants'),
                                ])
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="material-symbols-outlined text-[17px] leading-none">group</span>
                                    <span>Data Peserta</span>
                                </div>
                                <span @class([
                                    'rounded px-1.5 py-0.5 text-[9px] font-bold',
                                    'bg-white/15 text-white' => request()->routeIs('participants'),
                                    'bg-surface-subtle text-on-surface-variant' => ! request()->routeIs('participants'),
                                ])>{{ number_format(\App\Models\Participant::query()->count(), 0, ',', '.') }}</span>
                            </a>
                            <a
                                href="{{ route('transactions') }}"
                                wire:navigate
                                @class([
                                    'flex items-center justify-between rounded-lg px-2.5 py-1.5 text-[12.5px] font-semibold transition-colors',
                                    'bg-primary text-white shadow-sm' => request()->routeIs('transactions'),
                                    'text-on-surface-variant hover:bg-surface hover:text-on-surface' => ! request()->routeIs('transactions'),
                                ])
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="material-symbols-outlined text-[17px] leading-none">credit_card</span>
                                    <span>Transaksi &amp; Langganan</span>
                                </div>
                            </a>
                            <a
                                href="{{ route('payment-settings') }}"
                                wire:navigate
                                @class([
                                    'flex items-center justify-between rounded-lg px-2.5 py-1.5 text-[12.5px] font-semibold transition-colors',
                                    'bg-primary text-white shadow-sm' => request()->routeIs('payment-settings'),
                                    'text-on-surface-variant hover:bg-surface hover:text-on-surface' => ! request()->routeIs('payment-settings'),
                                ])
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="material-symbols-outlined text-[17px] leading-none">payments</span>
                                    <span>Pengaturan Pembayaran</span>
                                </div>
                            </a>
                        </nav>
                    </div>

                    <!-- PENGATURAN -->
                    <div>
                        <span class="mb-1 block px-2 text-[10px] font-bold tracking-wider text-on-surface-variant/70 uppercase">Pengaturan</span>
                        <nav class="space-y-1">
                            <a
                                href="{{ route('access-control') }}"
                                wire:navigate
                                @class([
                                    'flex items-center justify-between rounded-lg px-2.5 py-1.5 text-[12.5px] font-semibold transition-colors',
                                    'bg-primary text-white shadow-sm' => request()->routeIs('access-control'),
                                    'text-on-surface-variant hover:bg-surface hover:text-on-surface' => ! request()->routeIs('access-control'),
                                ])
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="material-symbols-outlined text-[17px] leading-none">admin_panel_settings</span>
                                    <span>Hak Akses &amp; Peran</span>
                                </div>
                                @if (request()->routeIs('access-control'))
                                    <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                @endif
                            </a>
                            <a
                                href="{{ route('passing-grade') }}"
                                wire:navigate
                                @class([
                                    'flex items-center justify-between rounded-lg px-2.5 py-1.5 text-[12.5px] font-semibold transition-colors',
                                    'bg-primary text-white shadow-sm' => request()->routeIs('passing-grade'),
                                    'text-on-surface-variant hover:bg-surface hover:text-on-surface' => ! request()->routeIs('passing-grade'),
                                ])
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="material-symbols-outlined text-[17px] leading-none">tune</span>
                                    <span>Passing Grade &amp; Kategori</span>
                                </div>
                                @if (request()->routeIs('passing-grade'))
                                    <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                @endif
                            </a>
                            <a
                                href="{{ route('audit-logs') }}"
                                wire:navigate
                                @class([
                                    'flex items-center justify-between rounded-lg px-2.5 py-1.5 text-[12.5px] font-semibold transition-colors',
                                    'bg-primary text-white shadow-sm' => request()->routeIs('audit-logs', 'anti-cheat'),
                                    'text-on-surface-variant hover:bg-surface hover:text-on-surface' => ! request()->routeIs('audit-logs', 'anti-cheat'),
                                ])
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="material-symbols-outlined text-[17px] leading-none">security</span>
                                    <span>Log Audit &amp; Anti-Cheat</span>
                                </div>
                                @if (request()->routeIs('audit-logs', 'anti-cheat'))
                                    <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                @endif
                            </a>
                            <a
                                href="{{ route('error-logs') }}"
                                wire:navigate
                                @class([
                                    'flex items-center justify-between rounded-lg px-2.5 py-1.5 text-[12.5px] font-semibold transition-colors',
                                    'bg-primary text-white shadow-sm' => request()->routeIs('error-logs'),
                                    'text-on-surface-variant hover:bg-surface hover:text-on-surface' => ! request()->routeIs('error-logs'),
                                ])
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="material-symbols-outlined text-[17px] leading-none">error</span>
                                    <span>Log Error Sistem</span>
                                </div>
                                @if (request()->routeIs('error-logs'))
                                    <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                @endif
                            </a>
                        </nav>
                    </div>
            </div>

            <!-- Sidebar Bottom / Server Status -->
            <div class="border-t border-border-subtle bg-surface-subtle/50 p-2.5">
                <div class="flex items-center justify-between rounded-lg border border-border-subtle bg-white p-2 shadow-sm">
                    <div class="flex min-w-0 items-center gap-2">
                        <span class="h-2.5 w-2.5 shrink-0 animate-pulse rounded-full bg-pass-green"></span>
                        <div class="truncate">
                            <div class="text-[11px] leading-tight font-bold text-on-surface">Server CAT BKN</div>
                            <div class="text-[10px] font-semibold text-pass-green">Terkoneksi • 24ms</div>
                        </div>
                    </div>
                    <span class="material-symbols-outlined shrink-0 text-[16px] text-pass-green">cloud_done</span>
                </div>
            </div>
        </aside>

        <!-- ==================== MAIN WRAPPER ==================== -->
        <div class="flex min-h-screen flex-col lg:ml-[236px]">
            @php
                $breadcrumb = match (true) {
                    request()->routeIs('dashboard') => ['section' => 'Manajemen CAT', 'page' => 'Ringkasan Sesi'],
                    request()->routeIs('reports') => ['section' => 'Dashboard & Laporan', 'page' => 'Laporan & Analitik'],
                    request()->routeIs('question-bank') => ['section' => 'Manajemen Tryout', 'page' => 'Bank Soal & Pembahasan'],
                    request()->routeIs('packages') => ['section' => 'Manajemen Tryout', 'page' => 'Paket Belajar & Member'],
                    request()->routeIs('flyers') => ['section' => 'Manajemen Tryout', 'page' => 'Flayer & Promo'],
                    request()->routeIs('events') => ['section' => 'Manajemen Tryout', 'page' => 'Event & Challenge'],
                    request()->routeIs('participants') => ['section' => 'Pengguna & Transaksi', 'page' => 'Data Peserta & Member'],
                    request()->routeIs('transactions') => ['section' => 'Pengguna & Transaksi', 'page' => 'Transaksi & Langganan'],
                    request()->routeIs('payment-settings') => ['section' => 'Pengguna & Transaksi', 'page' => 'Pengaturan Pembayaran'],
                    request()->routeIs('access-control') => ['section' => 'Pengaturan', 'page' => 'Hak Akses & Peran'],
                    request()->routeIs('passing-grade') => ['section' => 'Pengaturan', 'page' => 'Passing Grade & Kategori'],
                    request()->routeIs('error-logs') => ['section' => 'Pengaturan', 'page' => 'Log Error Sistem'],
                    default => ['section' => null, 'page' => null],
                };
            @endphp

            <!-- Topbar Header (Fixed, 56px) -->
            <header class="sticky top-0 z-20 flex h-14 items-center justify-between gap-4 border-b border-border-subtle bg-white/95 px-4 shadow-[0_1px_3px_rgba(0,0,0,0.02)] backdrop-blur-sm sm:gap-5 lg:px-6">
                <button
                    type="button"
                    @click="sidebarOpen = true"
                    aria-label="Buka menu"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-border-subtle text-on-surface-variant transition-colors hover:bg-surface hover:text-on-surface lg:hidden"
                >
                    <span class="material-symbols-outlined text-[20px] leading-none">menu</span>
                </button>

                <!-- Center: Breadcrumb -->
                <nav aria-label="Breadcrumb" class="flex min-w-0 flex-1 items-center gap-2 text-[12px] font-medium text-on-surface-variant">
                    <a href="{{ route('dashboard') }}" wire:navigate class="flex shrink-0 items-center gap-1.5 font-semibold transition-colors hover:text-primary">
                        <span class="material-symbols-outlined text-[15px] leading-none">home</span>
                        <span class="max-sm:hidden">ASNVERSE</span>
                    </a>
                    @if ($breadcrumb['section'])
                        <span class="shrink-0 text-border-subtle">/</span>
                        <span class="hidden truncate sm:inline">{{ $breadcrumb['section'] }}</span>
                    @endif
                    @if ($breadcrumb['page'])
                        <span class="shrink-0 text-border-subtle">/</span>
                        <span class="truncate font-bold text-primary">{{ $breadcrumb['page'] }}</span>
                    @endif
                </nav>

                <!-- Right: Action Buttons & Profile -->
                <div class="flex shrink-0 items-center gap-3">

                    <!-- Notification Bell -->
                    <livewire:notification-bell />

                    <!-- User Profile Dropdown -->
                    <flux:dropdown position="bottom" align="end">
                        <button type="button" class="group flex cursor-pointer items-center gap-2.5 pl-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-[12px] font-bold text-white shadow-sm">
                                {{ auth()->user()->initials() }}
                            </span>
                            <span class="hidden text-left leading-tight lg:block">
                                <span class="block text-[13px] font-semibold text-on-surface transition-colors group-hover:text-primary">{{ auth()->user()->name }}</span>
                                <span class="block text-[11px] font-normal text-on-surface-variant">Administrator</span>
                            </span>
                            <span class="material-symbols-outlined hidden text-[16px] leading-none text-on-surface-variant lg:inline-block">expand_more</span>
                        </button>

                        <flux:menu class="w-[220px] !bg-white dark:!bg-white !border-zinc-200">
                            <flux:menu.radio.group>
                                <div class="p-0 text-sm font-normal">
                                    <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary-light text-xs font-bold text-primary">
                                            {{ auth()->user()->initials() }}
                                        </span>
                                        <div class="grid flex-1 text-left text-sm leading-tight">
                                            <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                            <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                        </div>
                                    </div>
                                </div>
                            </flux:menu.radio.group>

                            <flux:menu.separator />

                            <flux:menu.radio.group>
                                <flux:menu.item href="{{ route('settings.profile') }}" icon="cog" wire:navigate>Pengaturan</flux:menu.item>
                            </flux:menu.radio.group>

                            <flux:menu.separator />

                            <flux:menu.item as="button" type="button" icon="arrow-right-start-on-rectangle" variant="danger" class="w-full text-rose-600 hover:bg-rose-50 [&_[data-flux-menu-item-icon]]:text-rose-600" @click="confirmLogout = true">
                                {{ __('Log Out') }}
                            </flux:menu.item>
                        </flux:menu>
                    </flux:dropdown>
                </div>
            </header>

            <!-- Main Content Body -->
            <main class="flex-1 space-y-5 p-4 lg:p-5">
                {{ $slot }}
            </main>
        </div>

        <x-loading-overlay />

        <!-- Konfirmasi keluar (admin) -->
        <template x-teleport="body">
            <div
                x-cloak
                x-show="confirmLogout"
                class="fixed inset-0 z-[100] flex items-center justify-center p-4"
                role="dialog"
                aria-modal="true"
                aria-labelledby="admin-logout-modal-title"
            >
                <div x-show="confirmLogout" x-transition.opacity class="absolute inset-0 bg-on-surface/40 backdrop-blur-sm" @click="confirmLogout = false"></div>

                <div x-show="confirmLogout" x-transition class="relative w-full max-w-sm rounded-2xl border border-border-subtle bg-white p-6 shadow-xl">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-fail-red/10 text-fail-red">
                        <span class="material-symbols-outlined text-[24px] leading-none">logout</span>
                    </div>
                    <h2 id="admin-logout-modal-title" class="mt-4 text-center text-lg font-bold text-on-surface">Keluar dari akun?</h2>
                    <p class="mt-1.5 text-center text-xs leading-relaxed text-on-surface-variant">
                        Sesi admin akan diakhiri dan Anda perlu masuk kembali untuk mengelola data tryout.
                    </p>

                    <div class="mt-6 flex gap-3">
                        <button type="button" @click="confirmLogout = false" class="flex-1 rounded-xl border border-border-subtle px-4 py-2.5 text-xs font-semibold text-on-surface hover:bg-surface transition-colors">
                            Batal
                        </button>
                        <form method="POST" action="{{ route('logout') }}" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full rounded-xl bg-fail-red px-4 py-2.5 text-xs font-semibold text-white hover:bg-fail-red/90 transition-colors">
                                Ya, Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </template>

        <flux:toast />

        @livewireScripts
        @fluxScripts
    </body>
</html>
