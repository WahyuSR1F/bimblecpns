@php
    $sessionCount = $attempts->count();
    $latest = $attempts->first();
    $averageTotal = $sessionCount > 0 ? (int) round($attempts->avg(fn ($attempt) => $attempt->totalScore())) : 0;
    $averageMax = $sessionCount > 0 ? (int) round($attempts->avg(fn ($attempt) => $attempt->maxScore())) : 0;
    $bestTotal = $sessionCount > 0 ? (int) $attempts->max(fn ($attempt) => $attempt->totalScore()) : 0;
    $bestAttempt = $sessionCount > 0 ? $attempts->sortByDesc(fn ($attempt) => $attempt->totalScore())->first() : null;
    $averageAccuracy = $sessionCount > 0 ? round($attempts->avg(fn ($attempt) => $attempt->accuracy()), 1) : 0;
    $averageDuration = $sessionCount > 0 ? (int) round($attempts->avg(fn ($attempt) => $attempt->durationMinutes())) : 0;
    $passedCount = $attempts->filter(fn ($attempt) => $attempt->isPassed())->count();

    $subtestLabels = [
        'TWK' => ['title' => 'TWK (Kebangsaan)', 'bar' => 'bg-[#0B5CF5]', 'text' => 'text-[#0B5CF5]'],
        'TIU' => ['title' => 'TIU (Intelegensia)', 'bar' => 'bg-blue-600', 'text' => 'text-blue-700'],
        'TKP' => ['title' => 'TKP (Karakteristik)', 'bar' => 'bg-amber-500', 'text' => 'text-amber-700'],
    ];

    $trend = $attempts->take(6)->reverse()->values();
    $trendMax = max(1, (int) ($trend->max(fn ($attempt) => $attempt->totalScore()) ?? 0));
@endphp

<div class="p-8 space-y-6 max-w-7xl mx-auto">
    <!-- Header -->
    <div class="space-y-2">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pt-1">
            <div class="space-y-1">
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Dashboard Performa &amp; Riwayat Simulasi</h1>
                <p class="text-xs text-slate-500">Analisis skor dari setiap tryout SKD yang sudah Anda kerjakan di ruang ujian.</p>
            </div>
            <a
                class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-[#0B5CF5] text-white hover:bg-[#0747C6] shadow-sm text-xs font-bold transition-all"
                href="{{ route('member.simulation') }}"
                wire:navigate
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                <span>Mulai Tryout Baru</span>
            </a>
        </div>
    </div>

    @if ($sessionCount === 0)
        <div class="bg-white p-8 sm:p-12 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col items-center text-center gap-4">
            <div class="w-14 h-14 rounded-xl bg-emerald-50 text-[#0B5CF5] flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
            </div>
            <div class="space-y-1.5 max-w-md">
                <h2 class="text-lg font-bold text-slate-900">Belum ada tryout yang dikerjakan</h2>
                <p class="text-sm text-slate-500 leading-relaxed">Hasil analisis akan muncul di sini setelah Anda menyelesaikan satu sesi simulasi SKD dan menekan tombol Kumpulkan &amp; Lihat Nilai.</p>
            </div>
            <a
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#0B5CF5] text-white hover:bg-[#0747C6] text-sm font-bold shadow-sm transition-all"
                href="{{ route('member.simulation') }}"
                wire:navigate
            >
                <span>Pilih Paket Tryout</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
            </a>
        </div>
    @else
        <!-- Summary card -->
        <div class="rounded-2xl bg-gradient-to-r from-[#0B5CF5] via-[#0B3FA8] to-[#062F9C] text-white p-6 shadow-md border border-[#0B5CF5]/30 relative overflow-hidden">
            <div class="absolute -right-12 -top-12 w-64 h-64 rounded-full bg-white/5 blur-2xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex items-start sm:items-center gap-5">
                    <div class="w-14 h-14 rounded-xl bg-white/10 backdrop-blur-md flex items-center justify-center shrink-0 border border-white/20">
                        <svg class="w-8 h-8 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <div class="space-y-1.5">
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <span class="bg-amber-400 text-amber-950 px-2.5 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider">Performa Kumulatif</span>
                            <span class="text-xs text-emerald-200 font-medium">Total {{ $sessionCount }} Sesi Simulasi SKD Dikerjakan</span>
                        </div>
                        <h2 class="text-xl md:text-2xl font-bold text-white tracking-tight">
                            Rata-rata Skor Anda {{ $averageTotal }} / {{ $averageMax }}
                            <span class="text-emerald-300 font-semibold text-lg md:text-xl">({{ $passedCount }} sesi lolos ambang batas)</span>
                        </h2>
                        <div class="flex items-center gap-5 text-emerald-100/90 text-xs flex-wrap">
                            <span class="flex items-center gap-1.5"><svg class="w-4 h-4 text-amber-300" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z" fill-rule="evenodd"></path></svg>Skor Tertinggi: <strong class="text-white font-bold">{{ $bestTotal }}</strong>@if ($bestAttempt) ({{ $bestAttempt->title }})@endif</span>
                            <span class="flex items-center gap-1.5"><svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>Rata-rata Durasi: <strong class="text-white font-bold">{{ $averageDuration }} Menit</strong></span>
                            <span class="flex items-center gap-1.5"><svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>Akurasi Rata-rata: <strong class="text-white font-bold">{{ $averageAccuracy }}%</strong></span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-4 bg-white/10 backdrop-blur-md p-4 rounded-xl shrink-0 border border-white/15">
                    <div class="text-right">
                        <p class="text-[11px] text-emerald-200 uppercase font-bold tracking-wider">Hasil Tryout Terakhir</p>
                        <p class="text-3xl font-extrabold text-white leading-tight">{{ $latest->totalScore() }}<span class="text-sm font-semibold text-emerald-200"> / {{ $latest->maxScore() }}</span></p>
                        <p class="text-[11px] {{ $latest->isPassed() ? 'text-emerald-200' : 'text-amber-200' }}">
                            {{ $latest->isPassed() ? 'Lolos Seluruh Passing Grade' : 'Belum Lolos Passing Grade' }} • {{ $latest->completed_at?->translatedFormat('d M Y') }}
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-lg {{ $latest->isPassed() ? 'bg-emerald-400/20 border border-emerald-300/30' : 'bg-amber-400/20 border border-amber-300/30' }} flex items-center justify-center">
                        <svg class="w-6 h-6 {{ $latest->isPassed() ? 'text-emerald-300' : 'text-amber-300' }} fill-current" viewBox="0 0 20 20"><path clip-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" fill-rule="evenodd"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subtes + trend -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="flex items-center gap-3 pb-2 border-b border-slate-100">
                        <div class="w-9 h-9 rounded-lg bg-emerald-50 text-[#0B5CF5] flex items-center justify-center"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg></div>
                        <div><h3 class="text-base font-bold text-slate-900">Rata-rata Pilar Subtes</h3><p class="text-xs text-slate-500">Komparasi terhadap Nilai Ambang Batas (PermenPAN-RB)</p></div>
                    </div>

                    @foreach ($subtestLabels as $category => $meta)
                        @php
                            $averageScore = (int) round($attempts->avg(fn ($attempt) => $attempt->scoreFor($category)));
                            $averageCategoryMax = (int) round($attempts->avg(fn ($attempt) => $attempt->maxFor($category)));
                            $passingGrade = \App\Models\ExamAttempt::PASSING_GRADES[$category];
                            $barWidth = $averageCategoryMax > 0 ? min(100, round($averageScore / $averageCategoryMax * 100, 1)) : 0;
                            $gradeMarker = $averageCategoryMax > 0 ? min(100, round($passingGrade / $averageCategoryMax * 100, 1)) : 0;
                            $margin = $averageScore - $passingGrade;
                        @endphp
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 space-y-2">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full {{ $meta['bar'] }}"></span><span class="text-xs font-bold text-slate-800">{{ $meta['title'] }}</span></div>
                                <div class="flex items-baseline gap-1"><span class="text-base font-bold {{ $meta['text'] }}">{{ $averageScore }}</span><span class="text-xs text-slate-400">/ {{ $averageCategoryMax }}</span></div>
                            </div>
                            <div class="relative w-full bg-slate-200 h-2 rounded-full overflow-hidden">
                                <div class="{{ $meta['bar'] }} h-full rounded-full" style="width: {{ $barWidth }}%;"></div>
                                <div class="absolute top-0 bottom-0 w-0.5 bg-red-500 z-10" style="left: {{ $gradeMarker }}%;" title="Passing Grade {{ $passingGrade }}"></div>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-500">
                                <span>Passing Grade Resmi: <strong class="text-slate-700">{{ $passingGrade }}</strong></span>
                                <span class="{{ $margin >= 0 ? 'text-[#0B5CF5] font-bold' : 'text-red-600 font-bold' }}">
                                    {{ $margin >= 0 ? '+'.$margin.' Poin Di Atas PG' : $margin.' Poin Di Bawah PG' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="pt-3 mt-4 flex items-center justify-between text-[11px] text-slate-500 border-t border-slate-100">
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-red-500"></span>Garis merah: Ambang Batas Minimal</span>
                    <span class="text-[#0B5CF5] font-bold">{{ $passedCount }} dari {{ $sessionCount }} sesi lolos seluruh subtes</span>
                </div>
            </div>

            <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-emerald-50 text-[#0B5CF5] flex items-center justify-center"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg></div>
                            <div><h3 class="text-base font-bold text-slate-900">Tren Skor Simulasi</h3><p class="text-xs text-slate-500">{{ $trend->count() }} sesi terakhir yang sudah dikerjakan</p></div>
                        </div>
                        @if ($trend->count() > 1)
                            @php $delta = $trend->last()->totalScore() - $trend->first()->totalScore(); @endphp
                            <span class="bg-emerald-50 text-[#0B5CF5] border border-emerald-200 text-xs font-bold px-3 py-1 rounded-full">{{ $delta >= 0 ? '+' : '' }}{{ $delta }} Poin</span>
                        @endif
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-100">
                        <div class="h-44 flex items-end justify-between gap-3 pt-4 pb-2 px-2">
                            @foreach ($trend as $attempt)
                                @php
                                    $barHeight = max(4, (int) round($attempt->totalScore() / $trendMax * 100));
                                    $isLatestAttempt = $attempt->is($latest);
                                @endphp
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                                    <span class="text-xs font-bold {{ $isLatestAttempt ? 'text-[#0B5CF5]' : 'text-slate-500' }}">{{ $attempt->totalScore() }}</span>
                                    <div class="w-full max-w-[44px] {{ $isLatestAttempt ? 'bg-[#0B5CF5]' : 'bg-blue-300' }} rounded-t-lg transition-all" style="height: {{ $barHeight }}%;"></div>
                                    <div class="text-center">
                                        <p class="text-xs font-bold {{ $isLatestAttempt ? 'text-[#0B5CF5]' : 'text-slate-700' }}">{{ $attempt->completed_at?->translatedFormat('d M') }}</p>
                                        <p class="text-[10px] text-slate-400 max-w-[90px] truncate" title="{{ $attempt->title }}">{{ $attempt->package_code ?: 'Simulasi' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-[#0B5CF5] shadow-2xs shrink-0"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg></div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-xs font-bold text-[#0B5CF5]">{{ $latest->title }}</span>
                                        <span class="{{ $latest->isPassed() ? 'bg-emerald-100 text-[#0B5CF5]' : 'bg-amber-100 text-amber-800' }} px-2 py-0.5 rounded text-[10px] font-bold">{{ $latest->isPassed() ? 'Lolos Passing Grade' : 'Belum Lolos' }}</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $latest->correct_answers }} benar dari {{ $latest->total_questions }} butir • {{ $latest->answered_questions }} terjawab • {{ $latest->durationMinutes() }} menit
                                    </p>
                                </div>
                            </div>
                            <div class="text-left sm:text-right shrink-0"><span class="text-[10px] uppercase font-bold text-slate-400 block">Skor Tryout Terakhir</span><span class="text-sm font-bold text-[#0B5CF5]">{{ $latest->totalScore() }} / {{ $latest->maxScore() }}</span></div>
                        </div>
                        @if ($latest->question_packet_id)
                            <a
                                href="{{ route('member.discussions', ['paket' => $latest->question_packet_id]) }}"
                                wire:navigate
                                title="Lihat pembahasan soal tryout terakhir"
                                class="flex w-full items-center justify-center gap-2 px-5 py-3 rounded-lg bg-[#0B5CF5] text-white text-sm font-bold hover:bg-[#0747C6] shadow-sm transition-colors animate-pulse"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                                Lihat Pembahasan Soal
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- History list -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-2 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2.5"><h3 class="text-base font-bold text-slate-900">Daftar Riwayat Simulasi yang Sudah Dikerjakan</h3><span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">{{ $sessionCount }} Sesi Selesai</span></div>
                    <p class="text-xs text-slate-500">Setiap baris adalah satu lembar jawaban yang sudah dikumpulkan di ruang ujian.</p>
                </div>
            </div>
            <div class="space-y-3 mt-4">
                @foreach ($attempts->take(10) as $attempt)
                    <div class="p-4 rounded-xl {{ $loop->first ? 'bg-white border-[#0B5CF5]/30' : 'bg-slate-50/70 border-slate-200/80' }} border hover:border-[#0B5CF5]/60 transition-all flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-xl {{ $loop->first ? 'bg-[#0B5CF5] text-amber-300' : 'bg-slate-100 text-[#0B5CF5] border border-slate-200' }} flex items-center justify-center shrink-0 shadow-xs">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                            </div>
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="bg-slate-200 text-slate-700 px-2 py-0.5 rounded text-[10px] font-bold uppercase">Simulasi SKD</span>
                                    <span class="{{ $attempt->isPassed() ? 'bg-emerald-50 text-[#0B5CF5] border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }} border text-[10px] font-bold px-2 py-0.5 rounded">{{ $attempt->isPassed() ? 'Lolos Ambang Batas' : 'Belum Lolos Ambang Batas' }}</span>
                                    <span class="text-slate-400 text-xs">{{ $attempt->completed_at?->translatedFormat('d F Y, H:i') }} WIB</span>
                                </div>
                                <h4 class="text-sm font-bold text-slate-900">{{ $attempt->title }} <span class="text-xs font-normal text-slate-500">({{ $attempt->total_questions }} Soal{{ $attempt->package_code ? ' • '.$attempt->package_code : '' }})</span></h4>
                                <div class="flex items-center gap-4 text-slate-500 text-xs flex-wrap">
                                    <span>Durasi: <strong class="text-slate-700">{{ $attempt->durationMinutes() }} Menit</strong></span>
                                    <span>Terjawab: <strong class="text-slate-700">{{ $attempt->answered_questions }}/{{ $attempt->total_questions }}</strong></span>
                                    <span>Akurasi: <strong class="text-slate-700">{{ $attempt->accuracy() }}%</strong></span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 shrink-0 border-t lg:border-t-0 pt-3 lg:pt-0 border-slate-100">
                            <div class="text-left sm:text-right"><span class="text-[10px] text-slate-400 block uppercase font-bold">Total Skor</span><div class="flex items-baseline gap-1"><span class="text-2xl font-bold text-[#0B5CF5]">{{ $attempt->totalScore() }}</span><span class="text-xs text-slate-400 font-semibold">/ {{ $attempt->maxScore() }}</span></div></div>
                            <div class="flex flex-col gap-0.5 text-[11px] pl-3 border-l border-slate-200">
                                <span class="text-slate-600">TWK: <strong class="text-[#0B5CF5]">{{ $attempt->twk_score }}</strong></span>
                                <span class="text-slate-600">TIU: <strong class="text-[#0B5CF5]">{{ $attempt->tiu_score }}</strong></span>
                                <span class="text-slate-600">TKP: <strong class="text-[#0B5CF5]">{{ $attempt->tkp_score }}</strong></span>
                            </div>
                            @if ($attempt->question_packet_id)
                                <a
                                    href="{{ route('member.discussions', ['paket' => $attempt->question_packet_id]) }}"
                                    wire:navigate
                                    title="Lihat pembahasan soal tryout ini"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0B5CF5] text-white text-xs font-bold hover:bg-[#0747C6] transition-colors shrink-0"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                                    Lihat Pembahasan
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Footer CTA -->
        <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-full bg-[#0B5CF5] text-white flex items-center justify-center shrink-0 shadow-xs"><svg class="w-5 h-5 text-amber-300" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z" fill-rule="evenodd"></path></svg></div>
                <div><h4 class="text-sm font-bold text-slate-900">Tingkatkan skor dengan tryout berikutnya</h4><p class="text-xs text-slate-500">Setiap sesi yang Anda kumpulkan langsung muncul di riwayat analisis ini.</p></div>
            </div>
            <a class="px-5 py-2.5 rounded-lg bg-[#0B5CF5] text-white text-xs font-bold hover:bg-[#0747C6] shadow-sm shrink-0 transition-all flex items-center gap-2" href="{{ route('member.simulation') }}" wire:navigate>
                <span>Mulai Simulasi Baru</span>
                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
            </a>
        </div>
    @endif
</div>
