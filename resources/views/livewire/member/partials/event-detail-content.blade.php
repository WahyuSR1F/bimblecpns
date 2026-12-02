@php
    $daysLeft = $event->ends_at ? (int) now()->startOfDay()->diffInDays($event->ends_at->copy()->startOfDay(), false) : null;
@endphp

<div class="space-y-6">
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
        <!-- Main event information -->
        <div class="space-y-5 lg:col-span-2">
            <div class="space-y-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $event->isLive() ? 'bg-[#0B5CF5] text-white' : 'bg-slate-100 text-slate-600' }}">
                        @if ($event->isLive())
                            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-amber-300"></span>
                        @endif
                        {{ $event->statusLabel() }}
                    </span>
                    <span class="rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-semibold text-slate-600">{{ $event->categoryLabel() }}</span>
                    <span class="rounded-full border border-amber-200/60 bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-800">{{ $event->accessLabel() }}</span>
                    @if ($event->batch)
                        <span class="rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-semibold text-slate-600">{{ $event->batch }}</span>
                    @endif
                </div>

                <div class="space-y-2">
                    <h1 class="text-2xl font-bold leading-tight tracking-tight text-slate-900">{{ $event->title }}</h1>
                    <p class="text-sm leading-relaxed text-slate-500">{{ $event->description ?: 'Challenge simulasi SKD dari admin ASNVERSE.' }}</p>
                </div>

                @if ($event->prize)
                    <div class="flex items-start gap-3 rounded-xl border border-amber-200/70 bg-amber-50 px-4 py-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M8 21h8m-4-4v4M5 4h14a1 1 0 011 1v3a5 5 0 01-5 5h-4a5 5 0 01-5-5V5a1 1 0 011-1zM5 7H3a2 2 0 00-2 2 3 3 0 003 3h1m14-5h2a2 2 0 012 2 3 3 0 01-3 3h-1" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        <div class="space-y-0.5">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Hadiah</p>
                            <p class="text-sm font-semibold text-amber-900">{{ $event->prize }}</p>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="rounded-xl bg-slate-50 px-4 py-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Jumlah Soal</p>
                        <p class="mt-0.5 text-sm font-bold text-slate-800">{{ $event->question_count }} Butir</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 px-4 py-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Durasi Ujian</p>
                        <p class="mt-0.5 text-sm font-bold text-slate-800">{{ $event->duration_minutes }} Menit</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 px-4 py-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pengawasan</p>
                        <p class="mt-0.5 text-sm font-bold text-slate-800">{{ $event->auto_proctoring ? 'Auto Proctoring' : 'Tanpa Pengawasan' }}</p>
                    </div>
                </div>
            </div>

            <div class="space-y-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-sm font-bold text-slate-900">Jadwal Pelaksanaan</h2>
                <ol class="space-y-4">
                    <li class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <span class="mt-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-blue-50 text-[10px] font-bold text-[#0B5CF5]">1</span>
                            <span class="mt-1 h-full w-px bg-slate-200"></span>
                        </div>
                        <div class="pb-1">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Keikutsertaan</p>
                            <p class="text-sm font-semibold text-slate-800">Semua member otomatis terdaftar, tanpa pendaftaran manual</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <span class="mt-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-blue-50 text-[10px] font-bold text-[#0B5CF5]">2</span>
                            <span class="mt-1 h-full w-px bg-slate-200"></span>
                        </div>
                        <div class="pb-1">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pelaksanaan Ujian</p>
                            <p class="text-sm font-semibold text-slate-800">{{ $event->scheduleLabel() }}</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <span class="mt-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-blue-50 text-[10px] font-bold text-[#0B5CF5]">3</span>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pengumuman &amp; Hadiah</p>
                            <p class="text-sm font-semibold text-slate-800">
                                {{ $event->ends_at ? $event->ends_at->copy()->addDay()->translatedFormat('d M Y') : 'Menyusul setelah ujian selesai' }}
                            </p>
                        </div>
                    </li>
                </ol>
            </div>

            <div class="space-y-3 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-sm font-bold text-slate-900">Ketentuan Peserta</h2>
                <ul class="space-y-2 text-xs leading-relaxed text-slate-500">
                    <li class="flex gap-2"><span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-[#0B5CF5]"></span>Semua member ASNVERSE otomatis terdaftar sebagai peserta, tidak perlu mendaftar manual.</li>
                    <li class="flex gap-2"><span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-[#0B5CF5]"></span>Ujian dikerjakan sekali melalui ruang ujian CAT ASNVERSE dan hasilnya otomatis masuk ke halaman analisis.</li>
                    <li class="flex gap-2"><span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-[#0B5CF5]"></span>Peserta tetap dapat berlatih di simulasi sebelum hari pelaksanaan.</li>
                    <li class="flex gap-2"><span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-[#0B5CF5]"></span>Kecurangan dalam bentuk apa pun dapat membatalkan keikutsertaan.</li>
                </ul>
            </div>
        </div>

        <!-- Participation panel -->
        <div class="space-y-5">
            <div class="space-y-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <div class="space-y-1">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Keikutsertaan</p>
                    <p class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        Anda otomatis terdaftar
                    </p>
                    <p class="text-[11px] leading-relaxed text-slate-500">Tidak perlu mendaftar manual — semua member ASNVERSE ikut serta pada event ini.</p>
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
                    @if ($daysLeft !== null)
                        <p class="pt-0.5 text-[11px] text-slate-500">
                            {{ $daysLeft > 0 ? 'Event berakhir dalam '.$daysLeft.' hari' : 'Event berakhir hari ini' }}
                        </p>
                    @endif
                </div>

                @if ($event->isLive())
                    <a class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#0B5CF5] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition-all hover:bg-[#0747C6]" href="{{ route('member.simulation') }}" wire:navigate>
                        <span>Masuk Ruang Ujian</span>
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </a>
                @else
                    <button class="flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-lg bg-slate-200 px-4 py-2.5 text-xs font-bold text-slate-500" type="button" disabled>
                        Event Belum Berlangsung
                    </button>
                @endif

                <a class="flex items-center justify-center gap-1.5 text-[11px] font-semibold text-[#0B5CF5] hover:underline" href="{{ route('member.events') }}" wire:navigate>
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    <span>Lihat semua event aktif</span>
                </a>
            </div>

            <div class="space-y-2 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900">Belum siap mengikuti challenge?</h3>
                <p class="text-xs leading-relaxed text-slate-500">Latihan dulu lewat simulasi CAT dengan timer dan pembahasan, lalu kembali saat siap bertanding.</p>
                <a class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0B5CF5] hover:underline" href="{{ route('member.simulation') }}" wire:navigate>
                    <span>Coba simulasi ujian</span>
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </a>
            </div>
        </div>
    </div>
</div>
