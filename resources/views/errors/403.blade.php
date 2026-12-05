<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>403 - Akses Ditolak | {{ config('app.name', 'ASNVERSE') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/brand/logo-96.png') }}" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        </style>
    </head>
    <body class="min-h-screen bg-surface font-['Plus_Jakarta_Sans',sans-serif] text-on-surface antialiased">
        <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-12">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full bg-primary/10 blur-3xl"></div>
                <div class="absolute -right-24 -bottom-24 h-72 w-72 rounded-full bg-secondary/10 blur-3xl"></div>
            </div>

            <div class="relative w-full max-w-lg rounded-2xl border border-border-subtle bg-white p-8 text-center shadow-sm sm:p-10">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-fail-red/10 text-fail-red">
                    <span class="material-symbols-outlined text-[32px]">lock</span>
                </div>

                <p class="mt-6 text-[12px] font-bold tracking-[0.2em] text-on-surface-variant uppercase">Error 403</p>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-on-surface sm:text-3xl">Akses Ditolak</h1>
                <p class="mx-auto mt-3 max-w-sm text-[14px] leading-relaxed text-on-surface-variant">
                    {{ $exception->getMessage() && $exception->getMessage() !== 'User does not have the right permissions.' ? $exception->getMessage() : 'Anda tidak memiliki izin untuk membuka halaman ini. Jika Anda merasa ini kesalahan, hubungi administrator.' }}
                </p>

                <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : '/' }}" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-border-subtle bg-white px-5 text-[13px] font-semibold text-on-surface transition-colors hover:bg-surface">
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        Kembali
                    </a>
                    <a href="{{ auth()->check() ? (auth()->user()->hasRole('admin') ? route('dashboard') : route('member.dashboard')) : route('home') }}" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-primary px-5 text-[13px] font-semibold text-white shadow-sm transition-colors hover:bg-primary-dark">
                        <span class="material-symbols-outlined text-[18px]">home</span>
                        Ke Beranda
                    </a>
                </div>

                <p class="mt-8 text-[11px] text-on-surface-variant/70">ASNVERSE &middot; {{ config('app.name') }}</p>
            </div>
        </div>
    </body>
</html>
