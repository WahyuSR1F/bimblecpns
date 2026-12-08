<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ?? 'ASNVERSE — Bimbel & Tryout CAT CPNS & Kedinasan' }}</title>
        <meta name="description" content="Bimbel dan bank soal CAT CPNS & Kedinasan dengan simulasi standar BKN, AI diagnosa kelemahan, dan perangkingan nasional real-time.">
        <link rel="icon" type="image/png" href="{{ asset('images/brand/logo-96.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

        <style>
            html {
                scroll-behavior: smooth;
                scroll-padding-top: 6rem;
            }

            @media (prefers-reduced-motion: reduce) {
                html {
                    scroll-behavior: auto;
                }
            }

            [data-landing-header] {
                transition: box-shadow 300ms ease, border-color 300ms ease;
            }

            [data-landing-header].is-scrolled {
                box-shadow: 0 16px 40px -28px color-mix(in srgb, var(--color-primary-container) 60%, transparent);
            }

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
        </style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-surface font-body-md text-body-md text-on-surface antialiased">
        {{ $slot }}

        <flux:toast />

        @livewireScripts
    </body>
</html>
