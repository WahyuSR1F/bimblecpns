@props(['heading' => '', 'subheading' => ''])

@php
    $navigation = [
        ['route' => 'settings.profile', 'label' => 'Profil', 'icon' => 'person'],
        ['route' => 'settings.password', 'label' => 'Kata Sandi', 'icon' => 'lock'],
        ['route' => 'settings.appearance', 'label' => 'Tampilan', 'icon' => 'palette'],
    ];
@endphp

<div class="flex items-start gap-5 max-md:flex-col">
    <nav class="w-full shrink-0 md:w-48">
        <div class="flex gap-1 overflow-x-auto rounded-xl border border-border-subtle bg-white p-1 md:flex-col">
            @foreach ($navigation as $item)
                <a
                    href="{{ route($item['route']) }}"
                    wire:navigate
                    @class([
                        'flex shrink-0 items-center gap-2 rounded-lg px-2.5 py-2 text-[12.5px] font-semibold transition-colors',
                        'bg-primary text-white shadow-sm' => request()->routeIs($item['route']),
                        'text-on-surface-variant hover:bg-surface-subtle hover:text-on-surface' => ! request()->routeIs($item['route']),
                    ])
                >
                    <span class="material-symbols-outlined text-[17px] leading-none">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </nav>

    <section class="min-w-0 flex-1">
        <div class="rounded-xl border border-border-subtle bg-white p-5 lg:p-6">
            <h2 class="text-[15px] leading-tight font-bold text-on-surface">{{ $heading }}</h2>
            <p class="mt-0.5 text-[12px] text-on-surface-variant">{{ $subheading }}</p>

            <div class="mt-4 w-full max-w-lg">
                {{ $slot }}
            </div>
        </div>
    </section>
</div>
