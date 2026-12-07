@php
    $twkRange = $ranges['TWK'] ?? ['start' => 0, 'end' => 0];
    $tiuRange = $ranges['TIU'] ?? ['start' => 0, 'end' => 0];
    $tkpRange = $ranges['TKP'] ?? ['start' => 0, 'end' => 0];
    $twkTotal = $twkRange['end'] > 0 ? $twkRange['end'] - $twkRange['start'] + 1 : 0;
    $tiuTotal = $tiuRange['end'] > 0 ? $tiuRange['end'] - $tiuRange['start'] + 1 : 0;
    $tkpTotal = $tkpRange['end'] > 0 ? $tkpRange['end'] - $tkpRange['start'] + 1 : 0;
@endphp

<script>
    window.examRoomConfig = {!! \Illuminate\Support\Js::from([
        'questions' => $questions,
        'duration' => $durationSeconds,
        'componentId' => $this->getId(),
        'simulationUrl' => route('member.simulation'),
        'resultsUrl' => route('member.results'),
        'antiCheat' => $antiCheat ?? [],
    ]) !!};
</script>

<div
    class="h-screen w-full flex flex-col bg-surface text-on-surface relative"
    x-data="examRoom()"
    x-init="init()"
    x-on:fullscreenchange.window="syncFullscreen()"
    x-on:keydown.escape.window="onEscape()"
>
    <!-- HEADER -->
    <header class="shrink-0 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.06)] z-40">
        <div class="h-20 w-full px-4 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-5 min-w-0">
                <div class="flex items-center gap-2 shrink-0">
                    <img src="{{ asset('images/brand/logo-96.png') }}" alt="Logo ASNVERSE" class="w-10 h-10 rounded-lg shadow-sm">
                    <div class="flex flex-col">
                        <span class="font-headline-sm text-headline-sm text-primary tracking-tight leading-none">ASNVERSE</span>
                        <span class="text-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">CAT Simulasi Engine</span>
                    </div>
                </div>

                <div class="hidden xl:block h-8 w-px bg-surface-container-highest"></div>

                <div class="hidden md:flex flex-col min-w-0">
                    <span class="font-title-sm text-title-sm text-on-surface leading-snug truncate max-w-md xl:max-w-xl">{{ $examTitle }}</span>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-primary-container animate-pulse"></span>
                        <span class="text-label-sm text-label-sm text-primary-container font-semibold">Terhubung CAT-BKN Server 01 — Kecepatan Respon 12ms</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 lg:gap-5 shrink-0">
                <div
                    class="flex items-center gap-2 px-3 py-1 rounded-lg border transition-colors"
                    :class="isCritical ? 'bg-error-container/40 border-error/30 animate-pulse' : 'bg-surface-container-low border-transparent'"
                >
                    <svg
                        class="w-[22px] h-[22px] shrink-0"
                        :class="isCritical ? 'text-error animate-alarm' : 'text-secondary'"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                    >
                        <circle cx="12" cy="13" r="7"></circle>
                        <path d="M12 10v3l2 1M5 6l1.5 1.5M19 6l-1.5 1.5M12 3h.01" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <div class="flex flex-col items-end">
                        <span class="text-[10px] font-semibold uppercase tracking-wide text-on-surface-variant leading-none">Sisa Waktu</span>
                        <span
                            class="font-tabular-timer text-tabular-timer font-bold leading-none mt-0.5"
                            :class="isCritical ? 'text-error' : 'text-secondary'"
                            x-text="timeDisplay"
                        >00:00:00</span>
                    </div>
                </div>

                <div class="hidden sm:flex items-center gap-2 pl-1">
                    <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center text-on-primary text-xs font-bold">
                        {{ auth()->user()->initials() }}
                    </div>
                    <div class="hidden lg:flex flex-col text-right">
                        <span class="text-[13px] font-bold text-on-surface leading-tight">{{ auth()->user()->name }}</span>
                        <span class="text-[11px] text-on-surface-variant">NIK: 3174********002</span>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <a
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md transition-colors"
                        href="{{ route('member.community') }}"
                        rel="noopener"
                        target="_blank"
                    >
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        <span class="hidden xl:inline">Bantuan Pengawas</span>
                    </a>
                    <button
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-error text-on-error hover:bg-on-error-container font-label-md text-label-md transition-colors"
                        type="button"
                        x-on:click="showFinishModal = true"
                    >
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2z" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        <span class="hidden sm:inline">Selesai Ujian</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- SUBTES TABS + PASSING GRADE -->
    <section class="shrink-0 w-full bg-surface-container-lowest shadow-sm">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-3.5">
            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2 sm:gap-3" role="tablist" aria-label="Kategori subtes SKD">
                    <!-- TWK -->
                    <button
                        class="group flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all"
                        :class="currentSubtest === 'TWK' ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface'"
                        type="button"
                        role="tab"
                        x-on:click="switchSubtest('twk')"
                        :aria-selected="currentSubtest === 'TWK'"
                    >
                        <span class="flex items-center justify-center w-6 h-6 rounded-md bg-white/20 text-xs font-bold">1</span>
                        <div class="flex flex-col text-left">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold uppercase tracking-wide">TWK</span>
                                <span class="text-[10px] opacity-80 font-normal">Soal {{ $twkRange['start'] }}–{{ $twkRange['end'] }}</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-[11px]" :class="currentSubtest === 'TWK' ? 'text-primary-fixed' : 'text-on-surface-variant'">
                                <span class="font-semibold" x-text="subtestStats.TWK.answered + '/' + subtestStats.TWK.total">0/{{ $twkTotal }}</span>
                                <span>Terjawab • PG: 65</span>
                            </div>
                        </div>
                    </button>

                    <!-- TIU -->
                    <button
                        class="group flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all"
                        :class="currentSubtest === 'TIU' ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface'"
                        type="button"
                        role="tab"
                        x-on:click="switchSubtest('tiu')"
                        :aria-selected="currentSubtest === 'TIU'"
                    >
                        <span class="flex items-center justify-center w-6 h-6 rounded-md bg-tertiary-container text-on-tertiary text-xs font-bold">2</span>
                        <div class="flex flex-col text-left">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold uppercase tracking-wide" :class="currentSubtest === 'TIU' ? '' : 'text-tertiary'">TIU</span>
                                <span class="text-[10px] opacity-80 font-normal">Soal {{ $tiuRange['start'] }}–{{ $tiuRange['end'] }}</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-[11px]" :class="currentSubtest === 'TIU' ? 'text-primary-fixed' : 'text-on-surface-variant'">
                                <span class="font-semibold" x-text="subtestStats.TIU.answered + '/' + subtestStats.TIU.total">0/{{ $tiuTotal }}</span>
                                <span>Terjawab • PG: 80</span>
                            </div>
                        </div>
                    </button>

                    <!-- TKP -->
                    <button
                        class="group flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all"
                        :class="currentSubtest === 'TKP' ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface'"
                        type="button"
                        role="tab"
                        x-on:click="switchSubtest('tkp')"
                        :aria-selected="currentSubtest === 'TKP'"
                    >
                        <span class="flex items-center justify-center w-6 h-6 rounded-md bg-secondary text-on-secondary text-xs font-bold">3</span>
                        <div class="flex flex-col text-left">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold uppercase tracking-wide" :class="currentSubtest === 'TKP' ? '' : 'text-secondary'">TKP</span>
                                <span class="text-[10px] opacity-80 font-normal">Soal {{ $tkpRange['start'] }}–{{ $tkpRange['end'] }}</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-[11px]" :class="currentSubtest === 'TKP' ? 'text-primary-fixed' : 'text-on-surface-variant'">
                                <span class="font-semibold" x-text="subtestStats.TKP.answered + '/' + subtestStats.TKP.total">0/{{ $tkpTotal }}</span>
                                <span>Terjawab • PG: 166</span>
                            </div>
                        </div>
                    </button>
                </div>

                <div class="flex items-center gap-3 px-3.5 py-2 rounded-lg bg-surface-container-low">
                    <div class="w-8 h-8 rounded-md bg-primary-container/10 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">Nilai Ambang Batas (Passing Grade)</span>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="font-bold text-primary">Total: 311 Poin</span>
                            <span class="text-on-surface-variant text-[11px]">(TWK: 65 | TIU: 80 | TKP: 166)</span>
                        </div>
                    </div>
                    <span class="hidden lg:flex items-center gap-1 px-2 py-0.5 rounded bg-primary text-[10px] font-bold text-on-primary ml-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        Standar KepmenPAN-RB
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- MAIN WORK AREA -->
    <main class="flex-1 overflow-y-auto">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- LEFT: QUESTION + OPTIONS -->
                <section class="lg:col-span-8 flex flex-col gap-5">
                    <!-- Question header -->
                    <div class="bg-surface-container-lowest rounded-xl shadow-sm p-5 sm:p-6 flex flex-col gap-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="px-3 py-1 rounded-full bg-primary-fixed text-primary text-xs font-bold tracking-wide flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-primary"></span>
                                    <span x-text="currentQuestion.subtest + ' • ' + currentQuestion.topic">TWK • Bela Negara</span>
                                </span>
                                <span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface-variant text-xs font-medium">
                                    {{ $packageCode ?? 'SKD Paket Mandiri #'.str_pad((string) ($packageIndex + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>

                            <div class="flex items-center gap-1 bg-surface-container-low p-1 rounded-lg">
                                <span class="text-[11px] font-semibold text-on-surface-variant px-2">Ukuran Font:</span>
                                <button
                                    class="w-7 h-7 rounded text-xs transition-colors flex items-center justify-center"
                                    :class="fontSize === 'sm' ? 'font-bold text-primary bg-surface-container-lowest shadow-xs' : 'font-semibold text-on-surface hover:bg-surface-container-lowest'"
                                    type="button"
                                    title="Font Lebih Kecil"
                                    x-on:click="fontSize = 'sm'"
                                >A-</button>
                                <button
                                    class="w-7 h-7 rounded text-xs transition-colors flex items-center justify-center"
                                    :class="fontSize === 'md' ? 'font-bold text-primary bg-surface-container-lowest shadow-xs' : 'font-semibold text-on-surface hover:bg-surface-container-lowest'"
                                    type="button"
                                    title="Font Normal"
                                    x-on:click="fontSize = 'md'"
                                >A</button>
                                <button
                                    class="w-7 h-7 rounded text-xs transition-colors flex items-center justify-center"
                                    :class="fontSize === 'lg' ? 'font-bold text-primary bg-surface-container-lowest shadow-xs' : 'font-semibold text-on-surface hover:bg-surface-container-lowest'"
                                    type="button"
                                    title="Font Lebih Besar"
                                    x-on:click="fontSize = 'lg'"
                                >A+</button>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pt-1">
                            <div class="flex items-baseline gap-2">
                                <h2 class="text-xl sm:text-2xl font-bold text-on-surface tracking-tight">
                                    Soal No. <span x-text="current">1</span>
                                    <span class="text-sm font-normal text-on-surface-variant">dari <span x-text="total">{{ count($questions) }}</span> Butir</span>
                                </h2>
                            </div>
                            <div class="flex items-center gap-2 bg-surface-container-low px-3 py-1.5 rounded-lg text-xs font-semibold text-on-surface-variant">
                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <span>Bobot: TWK/TIU Benar +5 | TKP Skala 1–5</span>
                            </div>
                        </div>

                        <div
                            class="p-4 sm:p-5 rounded-xl bg-surface-container-low text-on-surface leading-relaxed transition-all duration-200"
                            :class="fontSize === 'sm' ? 'text-[13.5px]' : (fontSize === 'lg' ? 'text-[17px]' : 'text-[15px]')"
                        >
                            <p class="font-normal tracking-normal leading-[1.65]" x-text="currentQuestion.stimulus"></p>
                            <template x-if="currentQuestion.image">
                                <div class="mt-3">
                                    <img :src="currentQuestion.image" alt="Gambar soal" class="max-h-72 rounded-lg border border-slate-200 object-contain mx-auto" oncontextmenu="return false;" draggable="false" style="user-select:none; pointer-events:none;">
                                </div>
                            </template>
                            <p class="font-semibold mt-3.5 pt-3" x-text="currentQuestion.question"></p>
                        </div>
                    </div>

                    <!-- Options -->
                    <div class="bg-surface-container-lowest rounded-xl shadow-sm p-5 sm:p-6 flex flex-col gap-3" role="radiogroup" aria-label="Pilihan jawaban">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-on-surface-variant mb-1">Pilihan Jawaban:</h3>

                        <template x-for="[letter, text] in Object.entries(currentQuestion.options)" :key="letter">
                            <label
                                class="group relative flex items-start gap-4 p-4 rounded-xl cursor-pointer transition-all duration-150"
                                :class="answers[current] === letter ? 'bg-primary-fixed/20 shadow-xs' : 'bg-surface-container-lowest hover:bg-surface-container-low shadow-xs'"
                                x-on:click.prevent="selectAnswer(letter)"
                            >
                                <input class="sr-only" type="radio" name="cat_answer_radio" :value="letter" :checked="answers[current] === letter">
                                <div
                                    class="flex-shrink-0 w-8 h-8 rounded-lg text-sm font-bold flex items-center justify-center transition-colors"
                                    :class="answers[current] === letter ? 'bg-primary text-on-primary shadow-xs' : 'bg-surface-container-high text-on-surface'"
                                    x-text="letter"
                                ></div>
                                <div
                                    class="flex-1 text-[14.5px] leading-relaxed pt-0.5"
                                    :class="answers[current] === letter ? 'font-semibold text-primary' : 'text-on-surface'"
                                    x-text="text"
                                ></div>
                                <div
                                    class="flex-shrink-0 w-6 h-6 rounded-full bg-primary text-on-primary items-center justify-center"
                                    :class="answers[current] === letter ? 'flex' : 'hidden'"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </div>
                            </label>
                        </template>
                    </div>

                    <!-- Toolbar -->
                    <div class="bg-surface-container-lowest rounded-xl shadow-sm p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
                        <button
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-semibold text-sm transition-all shadow-xs disabled:opacity-50 disabled:cursor-not-allowed"
                            type="button"
                            x-on:click="prev()"
                            :disabled="current <= 1"
                        >
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <span>Soal Sebelumnya</span>
                        </button>

                        <button
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg font-semibold text-sm transition-all shadow-xs"
                            :class="isFlaggedCurrent ? 'bg-secondary text-on-secondary' : 'bg-secondary-fixed hover:bg-secondary-container text-on-secondary-fixed'"
                            type="button"
                            x-on:click="toggleFlag()"
                        >
                            <svg class="w-[18px] h-[18px]" :class="isFlaggedCurrent ? 'text-on-secondary' : 'text-secondary'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <span x-text="isFlaggedCurrent ? 'Soal Ditandai Ragu' : 'Tandai Ragu-ragu'">Tandai Ragu-ragu</span>
                        </button>

                        <button
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-bold text-sm transition-all shadow-md disabled:opacity-50 disabled:cursor-not-allowed"
                            type="button"
                            x-on:click="next()"
                            :disabled="current >= total"
                        >
                            <span>Simpan &amp; Lanjutkan</span>
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="flex items-center justify-between gap-4 p-4 rounded-xl bg-surface-container-low text-xs text-on-surface-variant">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <span>Jawaban akan otomatis tersimpan setiap kali Anda menekan pilihan atau tombol <strong>Simpan &amp; Lanjutkan</strong>.</span>
                        </div>
                        <span class="hidden sm:inline font-mono text-[11px] text-outline">CAT-V5.4.1</span>
                    </div>
                </section>

                <!-- RIGHT: RECAP + QUESTION GRID -->
                <aside class="lg:col-span-4 flex flex-col gap-5">
                    <div class="bg-surface-container-lowest rounded-xl shadow-sm p-5 flex flex-col gap-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-bold text-on-surface tracking-wide flex items-center gap-2">
                                <svg class="w-[18px] h-[18px] text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                Rekapitulasi Lembar Ujian
                            </h3>
                            <span class="text-xs font-bold text-primary bg-primary-fixed px-2 py-0.5 rounded-md">Total: <span x-text="total">{{ count($questions) }}</span> Butir</span>
                        </div>

                        <div class="grid grid-cols-3 gap-2 text-center">
                            <div class="flex flex-col items-center justify-center p-2.5 rounded-lg bg-primary/10">
                                <span class="text-xs font-bold text-primary" x-text="answeredCount">0</span>
                                <span class="text-[10px] text-on-surface-variant font-medium mt-0.5">Terjawab</span>
                            </div>
                            <div class="flex flex-col items-center justify-center p-2.5 rounded-lg bg-secondary-fixed/40">
                                <span class="text-xs font-bold text-secondary" x-text="flaggedCount">0</span>
                                <span class="text-[10px] text-on-secondary-fixed font-medium mt-0.5">Ragu-ragu</span>
                            </div>
                            <div class="flex flex-col items-center justify-center p-2.5 rounded-lg bg-surface-container-low">
                                <span class="text-xs font-bold text-on-surface-variant" x-text="emptyCount">{{ count($questions) }}</span>
                                <span class="text-[10px] text-on-surface-variant font-medium mt-0.5">Kosong</span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5 pt-1">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-on-surface-variant font-medium">Progres Kelengkapan:</span>
                                <span class="font-bold text-primary"><span x-text="progressPercent">0</span>% Selesai</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-surface-container-highest overflow-hidden">
                                <div class="bg-primary h-full transition-all duration-300" :style="'width: ' + progressPercent + '%'"></div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-xl shadow-sm p-5 flex flex-col gap-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <span class="text-sm font-bold text-on-surface">Navigasi Nomor Soal</span>
                            </div>
                            <span class="text-[11px] text-on-surface-variant">Klik nomor untuk lompat</span>
                        </div>

                        <div class="flex items-center gap-1 p-1 bg-surface-container-low rounded-lg text-xs overflow-x-auto">
                            <button
                                class="px-2.5 py-1 rounded transition-colors whitespace-nowrap"
                                :class="gridFilter === 'all' ? 'font-bold bg-surface-container-lowest text-primary shadow-xs' : 'font-semibold text-on-surface-variant hover:text-on-surface'"
                                type="button"
                                x-on:click="setFilter('all')"
                            >Semua ({{ count($questions) }})</button>
                            <button
                                class="px-2.5 py-1 rounded transition-colors whitespace-nowrap"
                                :class="gridFilter === 'twk' ? 'font-bold bg-surface-container-lowest text-primary shadow-xs' : 'font-semibold text-on-surface-variant hover:text-on-surface'"
                                type="button"
                                x-on:click="setFilter('twk')"
                            >TWK ({{ $twkRange['start'] }}-{{ $twkRange['end'] }})</button>
                            <button
                                class="px-2.5 py-1 rounded transition-colors whitespace-nowrap"
                                :class="gridFilter === 'tiu' ? 'font-bold bg-surface-container-lowest text-primary shadow-xs' : 'font-semibold text-on-surface-variant hover:text-on-surface'"
                                type="button"
                                x-on:click="setFilter('tiu')"
                            >TIU ({{ $tiuRange['start'] }}-{{ $tiuRange['end'] }})</button>
                            <button
                                class="px-2.5 py-1 rounded transition-colors whitespace-nowrap"
                                :class="gridFilter === 'tkp' ? 'font-bold bg-surface-container-lowest text-primary shadow-xs' : 'font-semibold text-on-surface-variant hover:text-on-surface'"
                                type="button"
                                x-on:click="setFilter('tkp')"
                            >TKP ({{ $tkpRange['start'] }}-{{ $tkpRange['end'] }})</button>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-on-surface-variant px-1">
                            <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-primary"></span><span>Terjawab</span></div>
                            <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-secondary"></span><span>Ragu</span></div>
                            <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-surface-container-high"></span><span>Kosong</span></div>
                            <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-surface-container-lowest border-2 border-primary"></span><span>Aktif</span></div>
                        </div>

                        <div class="grid grid-cols-6 gap-2 max-h-[360px] overflow-y-auto pr-1">
                            <template x-for="num in filteredNumbers" :key="num">
                                <button
                                    class="h-9 rounded-md text-xs font-bold transition-transform hover:scale-105"
                                    :class="[
                                        current === num && 'ring-4 ring-primary-fixed ring-offset-2',
                                        flagged[num] ? 'bg-secondary text-on-secondary' : (answers[num] ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant font-semibold hover:bg-surface-container-highest')
                                    ]"
                                    type="button"
                                    x-on:click="goTo(num)"
                                    x-text="num"
                                ></button>
                            </template>
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-xl shadow-sm p-4 flex flex-col gap-2.5">
                        <div class="flex items-center gap-2 text-xs font-bold text-on-surface">
                            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <span>Integritas Sistem Ujian</span>
                        </div>
                        <div class="flex items-center justify-between py-1 border-b border-surface-container-low text-xs gap-2">
                            <span class="text-on-surface-variant flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full" :class="isFullscreen ? 'bg-primary-fixed-dim' : 'bg-error'"></span>
                                Status Anti-Cheat
                            </span>
                            <span class="font-bold" :class="isFullscreen ? 'text-primary' : 'text-error'" x-text="isFullscreen ? 'Aktif (Layar Penuh)' : 'Layar Penuh Nonaktif'">Aktif</span>
                        </div>
                        <div class="flex items-center justify-between py-1 text-xs gap-2">
                            <span class="text-on-surface-variant flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                                Sinkronisasi Cloud
                            </span>
                            <span class="font-semibold text-primary">Tersimpan ke Server BKN</span>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <!-- GATE: ENTER FULLSCREEN -->
    <div
        class="fixed inset-0 z-[70] flex items-center justify-center p-4 bg-inverse-surface/80 backdrop-blur-sm"
        x-show="showGate"
        x-cloak
    >
        <div class="bg-surface-container-lowest rounded-2xl shadow-xl max-w-md w-full p-6 flex flex-col gap-5">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-primary-fixed text-primary flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="flex flex-col">
                    <h3 class="text-lg font-bold text-on-surface">Aktifkan Mode Layar Penuh</h3>
                    <span class="text-xs text-on-surface-variant">Persiapan Ruang Ujian CAT CPNS</span>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-surface-container-low text-xs text-on-surface leading-relaxed flex flex-col gap-2">
                <p>Ruang ujian akan dijalankan pada mode layar penuh. Timer {{ (int) round($durationSeconds / 60) }} menit baru berjalan setelah mode layar penuh aktif.</p>
                <p class="font-semibold text-on-surface">Jika Anda keluar dari layar penuh (misalnya menekan tombol <span class="font-mono">Esc</span>), sistem akan menampilkan konfirmasi untuk melanjutkan atau mengakhiri ujian.</p>
            </div>

            <button
                class="w-full py-3 px-4 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-bold text-sm flex items-center justify-center gap-2 shadow-sm transition"
                type="button"
                x-on:click="enterFullscreen()"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                Mulai Ujian dalam Layar Penuh
            </button>

            <a
                class="text-center text-xs font-semibold text-on-surface-variant hover:text-on-surface transition"
                href="{{ route('member.simulation') }}"
            >Kembali ke Pilih Paket</a>
        </div>
    </div>

    <!-- EXIT FULLSCREEN CONFIRMATION -->
    <div
        class="fixed inset-0 z-[65] flex items-center justify-center p-4 bg-inverse-surface/60 backdrop-blur-xs"
        x-show="showExitModal && !showGate && !finished"
        x-cloak
    >
        <div class="bg-surface-container-lowest rounded-2xl shadow-xl max-w-lg w-full p-6 flex flex-col gap-5">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-error-container text-error flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="flex flex-col">
                    <h3 class="text-lg font-bold text-on-surface">Anda keluar dari ujian</h3>
                    <span class="text-xs text-on-surface-variant">Mode layar penuh dinonaktifkan</span>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-surface-container-low text-sm text-on-surface leading-relaxed flex flex-col gap-2">
                <p>Anda terdeteksi keluar dari mode layar penuh. Apakah Anda ingin mengakhiri ujian atau melanjutkan ujian?</p>
                <p class="text-xs text-on-surface-variant">Sisa waktu ujian tetap berjalan: <strong class="font-bold text-error" x-text="timeDisplay">00:00:00</strong>.</p>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-end gap-3">
                <button
                    class="px-5 py-2.5 rounded-lg bg-error hover:bg-on-error-container text-on-error font-bold text-sm transition-all shadow-md order-2 sm:order-1"
                    type="button"
                    x-on:click="endExam()"
                >Akhiri Ujian</button>
                <button
                    class="px-5 py-2.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-bold text-sm transition-all shadow-md order-1 sm:order-2"
                    type="button"
                    x-on:click="continueExam()"
                >Lanjutkan Ujian</button>
            </div>
        </div>
    </div>

    <!-- FINISH CONFIRMATION -->
    <div
        class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-inverse-surface/60 backdrop-blur-xs"
        x-show="showFinishModal"
        x-cloak
    >
        <div class="bg-surface-container-lowest rounded-2xl shadow-xl max-w-lg w-full p-6 flex flex-col gap-5">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-error-container text-error flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="flex flex-col">
                    <h3 class="text-lg font-bold text-on-surface" x-text="autoSubmitted ? 'Waktu Ujian Telah Habis' : 'Selesaikan Ujian Simulasi Sekarang?'">Selesaikan Ujian Simulasi Sekarang?</h3>
                    <span class="text-xs text-on-surface-variant">Konfirmasi Pengumpulan Lembar Jawaban CAT CPNS</span>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-surface-container-low text-xs text-on-surface leading-relaxed flex flex-col gap-2">
                <p x-text="autoSubmitted
                    ? 'Sisa waktu ujian telah habis. Sistem CAT mengumpulkan lembar jawaban Anda secara otomatis dan mengunci seluruh jawaban.'
                    : 'Anda masih memiliki sisa waktu ujian. Setelah menekan tombol Kumpulkan & Lihat Nilai, seluruh jawaban Anda akan dikunci secara permanen dan sistem akan langsung menghitung kalkulasi skor akhir SKD Anda.'">
                    Setelah menekan tombol Kumpulkan &amp; Lihat Nilai, seluruh jawaban Anda akan dikunci secara permanen.
                </p>
                <div class="flex flex-wrap items-center gap-4 pt-2 font-semibold">
                    <span class="text-primary">• <span x-text="answeredCount">0</span> Soal Terjawab</span>
                    <span class="text-secondary">• <span x-text="flaggedCount">0</span> Soal Ragu-ragu</span>
                    <span class="text-error">• <span x-text="emptyCount">0</span> Soal Kosong</span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-1">
                <button
                    class="px-4 py-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-semibold text-sm transition-colors"
                    type="button"
                    x-on:click="showFinishModal = false"
                >Kembali ke Soal</button>
                <button
                    class="px-5 py-2.5 rounded-lg bg-error hover:bg-on-error-container text-on-error font-bold text-sm transition-all shadow-md"
                    type="button"
                    x-on:click="submitExam()"
                >Kumpulkan &amp; Lihat Nilai</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('examRoom', () => ({
            questions: [],
            answers: {},
            flagged: {},
            antiCheat: {},
            violationCount: 0,
            current: 1,
            fontSize: 'md',
            gridFilter: 'all',
            remainingSeconds: 6000,
            timerId: null,
            started: false,
            finished: false,
            isFullscreen: false,
            showGate: true,
            showExitModal: false,
            showFinishModal: false,
            autoSubmitted: false,
            simulationUrl: '',
            resultsUrl: '',
            componentId: '',

            init() {
                const config = window.examRoomConfig || {};

                this.questions = config.questions || [];
                this.remainingSeconds = config.duration || 6000;
                this.componentId = config.componentId || '';
                this.simulationUrl = config.simulationUrl || '/simulasi-ujian';
                this.resultsUrl = config.resultsUrl || '/hasil-analisis';
                this.antiCheat = config.antiCheat || {};

                this.$nextTick(() => this.attemptFullscreen());
                this.setupAntiCheat();
            },

            get total() {
                return this.questions.length || 110;
            },

            get currentQuestion() {
                return this.questions[this.current - 1] || {
                    number: 1,
                    subtest: 'TWK',
                    topic: '-',
                    stimulus: '',
                    question: '',
                    image: null,
                    options: {},
                };
            },

            get currentSubtest() {
                return this.currentQuestion.subtest;
            },

            get answeredCount() {
                return Object.values(this.answers).filter((answer) => Boolean(answer)).length;
            },

            get flaggedCount() {
                return Object.values(this.flagged).filter((flag) => Boolean(flag)).length;
            },

            get emptyCount() {
                return this.total - this.answeredCount;
            },

            get progressPercent() {
                return Math.round((this.answeredCount / this.total) * 1000) / 10;
            },

            get isFlaggedCurrent() {
                return Boolean(this.flagged[this.current]);
            },

            get isCritical() {
                return this.remainingSeconds < 300;
            },

            get timeDisplay() {
                const total = Math.max(0, this.remainingSeconds);
                const hours = String(Math.floor(total / 3600)).padStart(2, '0');
                const minutes = String(Math.floor((total % 3600) / 60)).padStart(2, '0');
                const seconds = String(total % 60).padStart(2, '0');

                return `${hours}:${minutes}:${seconds}`;
            },

            get subtestStats() {
                const stats = {
                    TWK: { answered: 0, total: 0 },
                    TIU: { answered: 0, total: 0 },
                    TKP: { answered: 0, total: 0 },
                };

                this.questions.forEach((question) => {
                    const bucket = stats[question.subtest];

                    if (!bucket) {
                        return;
                    }

                    bucket.total += 1;

                    if (this.answers[question.number]) {
                        bucket.answered += 1;
                    }
                });

                return stats;
            },

            get filteredNumbers() {
                if (this.gridFilter === 'all') {
                    return this.questions.map((question) => question.number);
                }

                return this.questions
                    .filter((question) => question.subtest.toLowerCase() === this.gridFilter)
                    .map((question) => question.number);
            },

            setupAntiCheat() {
                if (! this.antiCheat || ! this.antiCheat.enabled) {
                    return;
                }

                const wire = this.$wire;
                const maxSwitches = Number(this.antiCheat.max_tab_switches || 3);

                document.addEventListener('visibilitychange', () => {
                    if (document.visibilityState === 'hidden') {
                        this.violationCount += 1;

                        if (wire && typeof wire.recordViolation === 'function') {
                            wire.recordViolation('tab_switch', 'Peserta meninggalkan tab ujian');
                        }

                        if (this.antiCheat.auto_submit_on_violation && this.violationCount >= maxSwitches && ! this.finished) {
                            this.autoSubmitted = true;
                            this.finished = true;

                            if (wire && typeof wire.submitExam === 'function') {
                                wire.submitExam(this.answers, this.remainingSeconds);
                            }
                        }
                    }
                });

                if (this.antiCheat.block_copy_paste) {
                    ['copy', 'paste', 'cut', 'contextmenu'].forEach((eventName) => {
                        document.addEventListener(eventName, (event) => {
                            event.preventDefault();

                            if (wire && typeof wire.recordViolation === 'function') {
                                wire.recordViolation('copy_paste_block', 'Peserta mencoba ' + eventName);
                            }
                        });
                    });
                }
            },

            selectAnswer(letter) {
                this.answers[this.current] = letter;
            },

            goTo(number) {
                this.current = Math.min(this.total, Math.max(1, number));
            },

            next() {
                this.goTo(this.current + 1);
            },

            prev() {
                this.goTo(this.current - 1);
            },

            toggleFlag() {
                this.flagged[this.current] = !this.flagged[this.current];
            },

            setFilter(filter) {
                this.gridFilter = filter;
            },

            switchSubtest(subtest) {
                const label = subtest.toUpperCase();
                const first = this.questions.find((question) => question.subtest === label);

                this.gridFilter = subtest;

                if (first) {
                    this.goTo(first.number);
                }
            },

            async attemptFullscreen() {
                if (document.fullscreenElement) {
                    this.isFullscreen = true;
                    this.showGate = false;
                    this.startTimer();

                    return;
                }

                try {
                    await document.documentElement.requestFullscreen({ navigationUI: 'hide' });
                } catch (error) {
                    this.showGate = true;
                }
            },

            async enterFullscreen() {
                try {
                    await document.documentElement.requestFullscreen({ navigationUI: 'hide' });
                } catch (error) {
                    this.showGate = false;
                    this.startTimer();
                }
            },

            syncFullscreen() {
                const active = Boolean(document.fullscreenElement);

                this.isFullscreen = active;

                if (active) {
                    this.showGate = false;

                    if (!this.finished) {
                        this.showExitModal = false;
                    }

                    this.startTimer();

                    return;
                }

                if (this.started && !this.finished) {
                    this.showExitModal = true;
                }
            },

            continueExam() {
                this.showExitModal = false;
                this.enterFullscreen();
            },

            onEscape() {
                if (this.finished || this.showGate) {
                    return;
                }

                if (this.showFinishModal) {
                    this.showFinishModal = false;

                    return;
                }

                if (!this.isFullscreen) {
                    this.showExitModal = true;
                }
            },

            startTimer() {
                if (this.timerId || this.finished) {
                    return;
                }

                this.started = true;

                this.timerId = setInterval(() => {
                    if (this.remainingSeconds > 0) {
                        this.remainingSeconds -= 1;

                        return;
                    }

                    this.stopTimer();
                    this.autoSubmitted = true;
                    this.showFinishModal = true;
                }, 1000);
            },

            stopTimer() {
                if (this.timerId) {
                    clearInterval(this.timerId);
                    this.timerId = null;
                }
            },

            async exitFullscreen() {
                if (!document.fullscreenElement) {
                    return;
                }

                try {
                    await document.exitFullscreen();
                } catch (error) {
                    // Ignore: the browser may already have left fullscreen.
                }
            },

            async endExam() {
                this.stopTimer();
                this.finished = true;
                this.showExitModal = false;
                this.showFinishModal = false;

                await this.exitFullscreen();

                window.location.href = this.simulationUrl;
            },

            async submitExam() {
                this.stopTimer();
                this.finished = true;
                this.showExitModal = false;
                this.showFinishModal = false;

                await this.exitFullscreen();

                const component = this.componentId && window.Livewire
                    ? window.Livewire.find(this.componentId)
                    : null;

                if (component) {
                    await component.call('submitExam', this.answers, this.remainingSeconds);

                    return;
                }

                window.location.href = this.resultsUrl;
            },
        }));
    });
</script>
