@php
    $totalEvents = $events->count();
    $totalParticipants = $events->isNotEmpty() ? $events->first()->participantsCount() : 0;
    $totalQuota = (int) $events->sum('quota');
@endphp

<div class="space-y-6">
    <!-- Header -->
    <div class="space-y-2">
        <div class="flex flex-col gap-4 pt-1 md:flex-row md:items-center md:justify-between">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Event &amp; Challenge Aktif</h1>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-[#0B5CF5]">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500"></span>
                        {{ $totalEvents }} Sedang Berlangsung
                    </span>
                </div>
                <p class="text-xs text-slate-500">Semua event dan challenge yang dibuka admin dan sedang berlangsung saat ini.</p>
            </div>
            <a
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0B5CF5] px-4 py-2 text-xs font-bold text-white shadow-sm transition-all hover:bg-[#0747C6]"
                href="{{ route('member.simulation') }}"
                wire:navigate
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" stroke-linecap="round" stroke-linejoin="round"></path><path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                <span>Mulai Simulasi</span>
            </a>
        </div>
    </div>

    @if ($totalEvents > 0)
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-slate-200/80 bg-white p-4 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Challenge Aktif</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $totalEvents }}</p>
                <p class="text-[11px] text-slate-500">Event berstatus sedang berlangsung</p>
            </div>
            <div class="rounded-xl border border-slate-200/80 bg-white p-4 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Peserta Terdaftar</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ number_format($totalParticipants, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500">Semua member otomatis ikut event aktif</p>
            </div>
            <div class="rounded-xl border border-slate-200/80 bg-white p-4 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sisa Kuota</p>
                <p class="mt-1 text-2xl font-bold text-[#0B5CF5]">{{ number_format(max(0, $totalQuota - $totalParticipants), 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500">Dari {{ number_format($totalQuota, 0, ',', '.') }} kuota tersedia</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
            @foreach ($events as $event)
                @php
                    $daysLeft = $event->ends_at ? (int) now()->startOfDay()->diffInDays($event->ends_at->copy()->startOfDay(), false) : null;
                    $deadlineLabel = $daysLeft === null
                        ? 'Jadwal menyusul'
                        : ($daysLeft > 0 ? 'Berakhir '.$daysLeft.' Hari Lagi' : 'Berakhir hari ini');
                @endphp
                <div class="flex flex-col justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#0B5CF5] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">
                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-amber-300"></span>
                                Live
                            </span>
                            <span class="rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-semibold text-slate-600">{{ $event->categoryLabel() }}</span>
                            <span class="rounded-full border border-amber-200/60 bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-800">{{ $event->accessLabel() }}</span>
                            <span class="ml-auto text-[11px] font-medium text-slate-500">{{ $deadlineLabel }}</span>
                        </div>

                        <div class="space-y-1.5">
                            <h2 class="text-base font-bold leading-tight text-slate-900">{{ $event->title }}</h2>
                            <p class="text-xs leading-relaxed text-slate-500">{{ $event->description ?: 'Challenge simulasi SKD dari admin ASNVERSE.' }}</p>
                            @if ($event->prize)
                                <p class="text-[11px] font-semibold text-[#0B5CF5]">Hadiah: {{ $event->prize }}</p>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-[11px] sm:grid-cols-3">
                            <div class="rounded-lg bg-slate-50 px-3 py-2">
                                <p class="text-slate-400">Jadwal</p>
                                <p class="font-semibold text-slate-700">{{ $event->scheduleLabel() }}</p>
                            </div>
                            <div class="rounded-lg bg-slate-50 px-3 py-2">
                                <p class="text-slate-400">Durasi</p>
                                <p class="font-semibold text-slate-700">{{ $event->duration_minutes }} Menit</p>
                            </div>
                            <div class="rounded-lg bg-slate-50 px-3 py-2">
                                <p class="text-slate-400">Jumlah Soal</p>
                                <p class="font-semibold text-slate-700">{{ $event->question_count }} Butir</p>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex justify-between text-[11px] font-medium text-slate-500">
                                <span>Peserta Terdaftar</span>
                                <span class="font-mono font-semibold text-slate-700">
                                    {{ number_format($event->participantsCount(), 0, ',', '.') }}{{ $event->quota > 0 ? ' / '.number_format($event->quota, 0, ',', '.') : '' }}
                                </span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-slate-200">
                                <div class="h-full rounded-full bg-[#0B5CF5]" style="width: {{ $event->quotaPercentage() }}%"></div>
                            </div>
                        </div>
                    </div>

                    <a
                        class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#0B5CF5] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition-all hover:bg-[#0747C6]"
                        href="{{ route('member.event-detail', $event) }}"
                        wire:navigate
                    >
                        <span>Lihat Detail Event</span>
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="flex flex-col items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-8 text-center shadow-sm sm:p-12">
            <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                <span class="material-symbols-outlined text-[26px] leading-none">flag</span>
            </div>
            <div class="max-w-md space-y-1.5">
                <h2 class="text-lg font-bold text-slate-900">Belum ada event atau challenge aktif</h2>
                <p class="text-sm leading-relaxed text-slate-500">Event dan challenge yang sedang berlangsung dari admin akan tampil otomatis di halaman ini.</p>
            </div>
            <a
                class="inline-flex items-center gap-2 rounded-lg bg-[#0B5CF5] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition-all hover:bg-[#0747C6]"
                href="{{ route('member.simulation') }}"
                wire:navigate
            >
                <span>Latihan lewat Simulasi</span>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            </a>
        </div>
    @endif
</div>
