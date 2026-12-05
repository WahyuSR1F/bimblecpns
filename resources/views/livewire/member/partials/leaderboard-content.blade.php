@php
    $topRanking = $ranking->take(3);
    $isFiltered = trim($search) !== '' || $agency !== 'all' || $tier !== 'all';
    $tierTones = [
        'gold' => 'border-amber-200/60 bg-amber-50 text-amber-800',
        'silver' => 'border-slate-200 bg-slate-100 text-slate-700',
        'bronze' => 'border-orange-200/60 bg-orange-50 text-orange-800',
        'trial' => 'border-blue-100 bg-blue-50 text-blue-800',
    ];
@endphp

<div class="space-y-6">
    <!-- Header -->
    <div class="space-y-2">
        <div class="flex flex-col gap-4 pt-1 md:flex-row md:items-center md:justify-between">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Leaderboard Nasional</h1>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-[#0B5CF5]">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500"></span>
                        Real-time
                    </span>
                </div>
                <p class="text-xs text-slate-500">Peringkat SKD peserta ASNVERSE dari seluruh Indonesia, dihitung dari total nilai TWK, TIU, dan TKP terbaik.</p>
            </div>
            <a
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0B5CF5] px-4 py-2 text-xs font-bold text-white shadow-sm transition-all hover:bg-[#0747C6]"
                href="{{ route('member.simulation') }}"
                wire:navigate
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" stroke-linecap="round" stroke-linejoin="round"></path><path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                <span>Uji Skor Kamu</span>
            </a>
        </div>
    </div>

    <!-- Ringkasan nasional -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Peserta Terdaftar</span>
                <div class="flex h-7 w-7 items-center justify-center rounded-md border border-slate-200/60 bg-slate-50 text-[#0B5CF5]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </div>
            </div>
            <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ number_format($summary['total'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-500">Peserta aktif se-Indonesia</p>
        </div>

        <div class="rounded-xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Rata-rata Skor SKD</span>
                <div class="flex h-7 w-7 items-center justify-center rounded-md border border-slate-200/60 bg-slate-50 text-amber-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </div>
            </div>
            <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ number_format($summary['average'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-500">Dari skala maksimal 550 poin</p>
        </div>

        <div class="rounded-xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Skor Tertinggi</span>
                <div class="flex h-7 w-7 items-center justify-center rounded-md border border-amber-200/60 bg-amber-50 text-amber-600">
                    <span class="material-symbols-outlined fill text-[16px] leading-none">emoji_events</span>
                </div>
            </div>
            <p class="mt-2 text-2xl font-extrabold text-amber-600">{{ number_format($summary['best'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-500">Puncak peringkat nasional saat ini</p>
        </div>

        <div class="rounded-xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Posisi Kamu</span>
                <div class="flex h-7 w-7 items-center justify-center rounded-md border border-slate-200/60 bg-slate-50 text-[#0B5CF5]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </div>
            </div>
            @if ($myStanding)
                <p class="mt-2 text-2xl font-extrabold text-[#0B5CF5]">#{{ number_format($myStanding['rank'], 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500">Dari {{ number_format($myStanding['total'], 0, ',', '.') }} peserta • Skor {{ number_format($myStanding['score'], 0, ',', '.') }}</p>
            @else
                <p class="mt-2 text-2xl font-extrabold text-slate-400">—</p>
                <p class="text-[11px] text-slate-500">
                    <a class="font-semibold text-[#0B5CF5] hover:underline" href="{{ route('member.simulation') }}" wire:navigate>Selesaikan tryout</a>
                    untuk melihat posisimu
                </p>
            @endif
        </div>
    </div>

    <!-- Filter -->
    <div class="rounded-xl border border-slate-200/80 bg-white p-4 shadow-sm">
        <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
            <div>
                <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400" for="leaderboard-search">Cari Peserta</label>
                <div class="relative mt-1.5">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><path d="M21 21l-4.35-4.35" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    <input
                        class="w-full rounded-lg border border-slate-200 bg-white py-2 pl-9 pr-3 text-xs text-slate-700 placeholder:text-slate-400 focus:border-[#0B5CF5] focus:outline-none focus:ring-1 focus:ring-[#0B5CF5]"
                        id="leaderboard-search"
                        placeholder="Nama, instansi, atau formasi"
                        type="search"
                        wire:model.live.debounce.400ms="search"
                    >
                </div>
            </div>

            <div>
                <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400" for="leaderboard-agency">Instansi Tujuan</label>
                <select
                    class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 focus:border-[#0B5CF5] focus:outline-none focus:ring-1 focus:ring-[#0B5CF5]"
                    id="leaderboard-agency"
                    wire:model.live="agency"
                >
                    <option value="all">Semua instansi</option>
                    @foreach ($agencies as $agencyName)
                        <option value="{{ $agencyName }}">{{ $agencyName }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400" for="leaderboard-tier">Paket Peserta</label>
                <div class="mt-1.5 flex items-center gap-2">
                    <select
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 focus:border-[#0B5CF5] focus:outline-none focus:ring-1 focus:ring-[#0B5CF5]"
                        id="leaderboard-tier"
                        wire:model.live="tier"
                    >
                        <option value="all">Semua paket</option>
                        @foreach (\App\Models\Participant::tiers() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @if ($isFiltered)
                        <button
                            class="shrink-0 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-[11px] font-semibold text-slate-600 transition-colors hover:bg-slate-100"
                            type="button"
                            wire:click="resetFilters"
                        >
                            Reset
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <p class="mt-3 border-t border-slate-100 pt-3 text-[11px] text-slate-500">
            Menampilkan <strong class="font-semibold text-slate-800">{{ number_format($ranking->count(), 0, ',', '.') }}</strong> peserta{{ $isFiltered ? ' sesuai filter' : ' pada peringkat nasional' }}.
        </p>
    </div>

    <!-- Podium 3 besar -->
    @if ($topRanking->isNotEmpty())
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            @foreach ($topRanking as $entry)
                @php
                    $participant = $entry['participant'];
                    $rank = $entry['rank'];
                @endphp
                <div class="relative overflow-hidden rounded-2xl border bg-white p-5 shadow-sm {{ $rank === 1 ? 'border-amber-300 ring-1 ring-amber-200/70' : 'border-slate-200/80' }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $rank === 1 ? 'border-amber-200/60 bg-amber-50 text-amber-800' : 'border-slate-200 bg-slate-50 text-slate-600' }}">
                            <span class="material-symbols-outlined fill text-[14px] leading-none">emoji_events</span>
                            Peringkat {{ $rank }}
                        </span>
                        <span class="rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $tierTones[$participant->tier] ?? 'border-slate-200 bg-slate-100 text-slate-700' }}">
                            {{ $participant->package?->name ?? $participant->tierLabel() }}
                        </span>
                    </div>

                    <div class="mt-4 flex items-center gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-sm font-bold {{ $rank === 1 ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ $participant->initials() }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-900">{{ $participant->name }}</p>
                            <p class="truncate text-[11px] text-slate-500">{{ $participant->target_agency }}</p>
                        </div>
                    </div>

                    <div class="mt-4 flex items-end justify-between gap-3 border-t border-slate-100 pt-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total SKD</p>
                            <p class="text-2xl font-extrabold {{ $rank === 1 ? 'text-amber-600' : 'text-[#0B5CF5]' }}">{{ $participant->totalScore() }}</p>
                        </div>
                        <p class="max-w-[55%] text-right text-[11px] leading-snug text-slate-500">{{ $participant->target_position }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Tabel peringkat -->
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Peringkat Nasional SKD</h2>
                <p class="text-[11px] text-slate-500">Posisi diperbarui otomatis dari skor tryout terbaru setiap peserta.</p>
            </div>
            <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-[10px] font-bold text-slate-600">
                {{ number_format($ranking->count(), 0, ',', '.') }} Peserta
            </span>
        </div>

        @if ($ranking->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] text-left text-xs">
                    <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-bold" scope="col">Peringkat</th>
                            <th class="px-3 py-3 font-bold" scope="col">Peserta</th>
                            <th class="px-3 py-3 font-bold" scope="col">Formasi Tujuan</th>
                            <th class="px-3 py-3 font-bold" scope="col">Rincian Skor</th>
                            <th class="px-3 py-3 font-bold" scope="col">Tryout</th>
                            <th class="px-5 py-3 text-right font-bold" scope="col">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($ranking as $entry)
                            @php
                                $participant = $entry['participant'];
                                $rank = $entry['rank'];
                            @endphp
                            <tr class="{{ $rank === 1 ? 'bg-amber-50/40' : 'transition-colors hover:bg-slate-50/70' }}">
                                <td class="px-5 py-3">
                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full text-[11px] font-bold {{ $rank === 1 ? 'bg-amber-100 text-amber-800' : ($rank <= 3 ? 'bg-slate-100 text-slate-700' : 'text-slate-500') }}">
                                        {{ $rank }}
                                    </span>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-[10px] font-bold text-slate-600">
                                            {{ $participant->initials() }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-slate-900">{{ $participant->name }}</p>
                                            <p class="text-[10px] text-slate-400">{{ $participant->package?->name ?? $participant->tierLabel() }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <p class="font-medium text-slate-700">{{ $participant->target_agency }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $participant->target_position }}</p>
                                </td>
                                <td class="px-3 py-3 font-mono text-[11px] text-slate-600">
                                    <span title="TWK">TWK {{ $participant->twk_score }}</span>
                                    <span class="text-slate-300">•</span>
                                    <span title="TIU">TIU {{ $participant->tiu_score }}</span>
                                    <span class="text-slate-300">•</span>
                                    <span title="TKP">TKP {{ $participant->tkp_score }}</span>
                                </td>
                                <td class="px-3 py-3 text-slate-600">{{ $participant->tryout_count }}x</td>
                                <td class="px-5 py-3 text-right">
                                    <span class="text-sm font-extrabold {{ $rank === 1 ? 'text-amber-600' : 'text-[#0B5CF5]' }}">{{ $participant->totalScore() }}</span>
                                    <span class="block text-[10px] font-bold {{ $participant->isPassingGrade() ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $participant->isPassingGrade() ? 'Lolos PG' : 'Belum PG' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 bg-slate-50/60 px-5 py-3 text-[11px] leading-relaxed text-slate-500">
                Peringkat dihitung dari total skor SKD (TWK + TIU + TKP) peserta aktif. Passing grade resmi: TWK 65, TIU 80, TKP 166.
            </div>
        @else
            <div class="flex flex-col items-center gap-4 px-6 py-10 text-center">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                    <span class="material-symbols-outlined text-[26px] leading-none">leaderboard</span>
                </div>
                <div class="max-w-md space-y-1.5">
                    <h3 class="text-lg font-bold text-slate-900">
                        {{ $isFiltered ? 'Tidak ada peserta yang cocok' : 'Leaderboard belum tersedia' }}
                    </h3>
                    <p class="text-sm leading-relaxed text-slate-500">
                        {{ $isFiltered
                            ? 'Coba ubah kata kunci, instansi, atau paket peserta untuk melihat peringkat lainnya.'
                            : 'Peringkat nasional akan tampil otomatis setelah ada peserta yang terdaftar.' }}
                    </p>
                </div>
                @if ($isFiltered)
                    <button
                        class="inline-flex items-center gap-2 rounded-lg bg-[#0B5CF5] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition-all hover:bg-[#0747C6]"
                        type="button"
                        wire:click="resetFilters"
                    >
                        <span>Reset Filter</span>
                    </button>
                @else
                    <a
                        class="inline-flex items-center gap-2 rounded-lg bg-[#0B5CF5] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition-all hover:bg-[#0747C6]"
                        href="{{ route('member.simulation') }}"
                        wire:navigate
                    >
                        <span>Latihan lewat Simulasi</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
