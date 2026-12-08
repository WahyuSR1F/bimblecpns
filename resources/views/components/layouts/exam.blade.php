<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ?? 'Ruang Ujian CAT — ASNVERSE' }}</title>
        <meta name="description" content="Ruang ujian simulasi CAT CPNS ASNVERSE dengan timer riil, navigasi nomor soal, dan pengawasan mode layar penuh.">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <style>
            * { font-family: 'Plus Jakarta Sans', sans-serif; }
            ::-webkit-scrollbar { width: 5px; height: 5px; }
            ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
            ::-webkit-scrollbar-track { background: transparent; }
            [x-cloak] { display: none !important; }

            @keyframes shake-alarm {
                0%, 100% { transform: rotate(0deg); }
                20%, 60% { transform: rotate(-8deg); }
                40%, 80% { transform: rotate(8deg); }
            }

            .animate-alarm { animation: shake-alarm 0.8s ease-in-out infinite; }
        </style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-surface text-on-surface antialiased h-screen overflow-hidden text-sm select-none">
        {{ $slot }}

        <flux:toast />

        @livewireScripts
    </body>
</html>
