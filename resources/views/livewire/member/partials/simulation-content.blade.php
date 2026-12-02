<div class="max-w-7xl mx-auto space-y-6">
    @php
        $categoriesByCode = collect($categories)->keyBy('code');
        $twkPassing = (int) ($categoriesByCode->get('TWK')?->passing_grade ?? 65);
        $tiuPassing = (int) ($categoriesByCode->get('TIU')?->passing_grade ?? 80);
        $tkpPassing = (int) ($categoriesByCode->get('TKP')?->passing_grade ?? 166);
        $passingTotal = $twkPassing + $tiuPassing + $tkpPassing;
        $selectedQuestions = (int) ($selectedPackage['total_questions'] ?? 0);
        $selectedDuration = (int) ($selectedPackage['duration_minutes'] ?? 100);
        $selectedMaxScore = $selectedQuestions * 5;
    @endphp

    @if ($activeSimulationTitle)
        <div class="flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 shadow-sm" role="status">
            <div class="w-9 h-9 rounded-lg bg-[#0B5CF5] text-white flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-sm font-bold text-emerald-900">Ruang ujian dibuka di tab baru</p>
                <p class="text-xs text-emerald-800 mt-0.5 leading-relaxed">{{ $activeSimulationTitle }} — paket soal SKD dimuat di tab layar penuh. Jangan tutup tab ini selama ujian berlangsung.</p>
            </div>
        </div>
    @endif

    <!-- PAGE HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pilihan Paket Simulasi Ujian CAT CPNS</h1>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path clip-rule="evenodd" fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path>
                    </svg>
                    <span>Standar BKN CAT 2025</span>
                </span>
            </div>
            <p class="text-sm text-slate-500 mt-1 max-w-3xl leading-relaxed">
                Setiap simulasi menggunakan sistem Computer Assisted Test (CAT) BKN. Jumlah butir soal, komposisi subtes, dan durasi mengikuti paket soal yang dipilih dari Bank Soal, dengan perhitungan passing grade otomatis.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <button class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold shadow-sm transition-colors" type="button">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <span>Panduan Ujian &amp; Skor</span>
            </button>
            <a href="{{ route('member.results') }}" wire:navigate class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold shadow-sm transition-colors">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <span>Riwayat Pengerjaan</span>
            </a>
        </div>
    </div>

    <!-- SUMMARY STAT CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="p-4 rounded-xl bg-white border border-slate-200 shadow-sm flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-[#0B5CF5]/10 text-[#0B5CF5] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect height="16" rx="2" width="18" x="3" y="4" stroke-linecap="round" stroke-linejoin="round"></rect>
                    <line x1="16" x2="16" y1="2" y2="6" stroke-linecap="round" stroke-linejoin="round"></line>
                    <line x1="8" x2="8" y1="2" y2="6" stroke-linecap="round" stroke-linejoin="round"></line>
                    <line x1="3" x2="21" y1="10" y2="10" stroke-linecap="round" stroke-linejoin="round"></line>
                </svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Paket Siap</span>
                <span class="text-lg font-extrabold text-slate-900 leading-tight block">{{ $summary['total'] }} Paket Terdaftar</span>
                <span class="text-[11px] text-slate-500">{{ $summary['published'] }} Siap • {{ $summary['draft'] }} Draf • {{ $summary['archived'] }} Arsip</span>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-white border border-slate-200 shadow-sm flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" stroke-linecap="round" stroke-linejoin="round"></circle>
                    <polyline points="12 6 12 12 16 14" stroke-linecap="round" stroke-linejoin="round"></polyline>
                </svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Batas Waktu Standar</span>
                <span class="text-lg font-extrabold text-slate-900 leading-tight block">{{ $summary['duration'] }} Menit</span>
                <span class="text-[11px] text-slate-500">{{ $summary['question_count'] }} Soal Aktif (Strict Timeout)</span>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-white border border-slate-200 shadow-sm flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" stroke-linecap="round" stroke-linejoin="round"></path>
                    <polyline points="22 4 12 14.01 9 11.01" stroke-linecap="round" stroke-linejoin="round"></polyline>
                </svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Ambang Batas Resmi</span>
                <span class="text-lg font-extrabold text-slate-900 leading-tight block">TWK {{ $twkPassing }} • TIU {{ $tiuPassing }} • TKP {{ $tkpPassing }}</span>
                <span class="text-[11px] text-slate-500">Akumulasi Skor Min: {{ $passingTotal }}</span>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-white border border-slate-200 shadow-sm flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Lisensi Anda</span>
                    <span class="text-sm font-bold text-slate-900 leading-tight block">Gold CASN 2025</span>
                    <span class="text-[11px] font-semibold text-emerald-600">Akses Penuh Terbuka</span>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTER & SEARCH TOOLBAR -->
    <div class="p-4 rounded-xl bg-white border border-slate-200 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="inline-flex p-1 rounded-xl bg-slate-100 max-w-full overflow-x-auto text-xs font-semibold text-slate-600">
                @php
                    $statusFilters = [
                        'all' => ['label' => 'Semua Paket', 'count' => $summary['total']],
                        'published' => ['label' => 'Siap Dikerjakan', 'count' => $summary['published']],
                        'draft' => ['label' => 'Draf', 'count' => $summary['draft']],
                        'archived' => ['label' => 'Arsip', 'count' => $summary['archived']],
                    ];
                @endphp
                @foreach ($statusFilters as $statusKey => $filter)
                    <button
                        class="px-3.5 py-1.5 rounded-lg shrink-0 transition-colors {{ $statusFilter === $statusKey ? 'bg-white text-slate-900 shadow-sm font-bold' : 'hover:text-slate-900' }}"
                        type="button"
                        wire:click="$set('statusFilter', '{{ $statusKey }}')"
                    >
                        {{ $filter['label'] }} ({{ $filter['count'] }})
                    </button>
                @endforeach
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center gap-2.5">
                <div class="relative w-full sm:w-64">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" stroke-linecap="round" stroke-linejoin="round"></circle>
                        <line x1="21" x2="16.65" y1="21" y2="16.65" stroke-linecap="round" stroke-linejoin="round"></line>
                    </svg>
                    <input class="w-full h-9 pl-8 pr-3 text-xs rounded-xl bg-slate-50 border border-slate-200 text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5]" placeholder="Filter judul atau nomor paket..." type="text" wire:model.live.debounce.300ms="search"/>
                </div>
                <span class="text-[11px] text-slate-500 shrink-0">Sumber data: <strong class="text-slate-700">Bank Soal</strong></span>
            </div>
        </div>
    </div>

    <!-- PACKAGE CARDS -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        @forelse ($packages as $package)
            <div wire:key="simulation-packet-{{ $package['id'] }}" class="p-6 rounded-2xl bg-white border {{ $package['featured'] ? 'border-2 border-emerald-600/30 hover:border-emerald-600' : 'border-slate-200 hover:border-slate-300' }} shadow-sm hover:shadow-md transition-all flex flex-col justify-between relative overflow-hidden">
                @if ($package['featured'])
                    <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-50 rounded-full blur-2xl pointer-events-none -mr-10 -mt-10"></div>
                @endif

                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
                        <div class="flex flex-wrap items-center gap-2">
                            @foreach ($package['badges'] as $badge)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold {{ $badge['class'] }}">
                                    @if (! empty($badge['icon']))
                                        <svg class="w-3 h-3 fill-current" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                    @endif
                                    @if (! empty($badge['live']))
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                    @endif
                                    <span>{{ $badge['label'] }}</span>
                                </span>
                            @endforeach
                        </div>
                        <span class="text-xs font-mono font-semibold text-slate-400">{{ $package['code'] }}</span>
                    </div>

                    <h3 class="text-lg font-bold text-slate-900 leading-snug">{{ $package['title'] }}</h3>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">{{ $package['description'] }}</p>

                    <div class="grid grid-cols-3 gap-2 p-3 rounded-xl bg-slate-50 border border-slate-100 my-4 text-center">
                        @foreach ($package['specs'] as $spec)
                            <div class="flex flex-col {{ $loop->index === 1 ? 'border-x border-slate-200' : '' }}">
                                <span class="text-[10px] text-slate-400 font-bold uppercase">{{ $spec['label'] }}</span>
                                <span class="text-sm font-extrabold {{ $spec['value_class'] ?? 'text-slate-800' }}">{{ $spec['value'] }}</span>
                                <span class="text-[10px] text-slate-400">{{ $spec['note'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-1.5 text-xs text-slate-600 mb-5">
                        @foreach ($package['features'] as $feature)
                            <div class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path clip-rule="evenodd" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path>
                                </svg>
                                <span>{{ $feature }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold {{ $package['access_class'] }} flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-amber-500 {{ $package['featured'] ? '' : 'hidden' }}"></span>
                            {{ $package['access'] }}
                        </span>
                        <span class="text-[11px] text-slate-400">{{ $package['meta'] }}</span>
                    </div>
                    <button class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl {{ $package['cta_class'] }} text-xs font-bold shadow-sm transition-all shrink-0" type="button" wire:click="openInstructionsModal({{ $package['id'] }})" @disabled(! $package['available'])>
                        <span>{{ $package['cta'] }}</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M5 12h14" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="lg:col-span-2 p-10 rounded-2xl bg-white border border-dashed border-slate-300 text-center">
                <div class="w-12 h-12 mx-auto rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <h3 class="mt-3 text-sm font-bold text-slate-900">Belum ada paket soal yang cocok</h3>
                <p class="mt-1 text-xs text-slate-500">Paket soal simulasi dikelola dari menu Bank Soal admin. Ubah filter atau tambahkan paket terlebih dahulu.</p>
            </div>
        @endforelse
    </div>

    <!-- INFORMATION BANNER -->
    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-5">
        <div class="flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl bg-[#0B5CF5] text-white flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" stroke-linecap="round" stroke-linejoin="round"></circle>
                    <line x1="12" x2="12" y1="16" y2="12" stroke-linecap="round" stroke-linejoin="round"></line>
                    <line x1="12" x2="12.01" y1="8" y2="8" stroke-linecap="round" stroke-linejoin="round"></line>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-900">Ketentuan Pelaksanaan Ujian CAT CPNS 2025</h4>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed max-w-3xl">
                    Sistem ujian menggunakan timer mundur {{ $summary['duration'] }} menit yang berjalan terus tanpa jeda (non-pausable). Pastikan koneksi internet stabil, dilarang membuka tab baru (anti-cheat browser lock otomatis mendeteksi perpindahan jendela), dan pastikan menekan tombol <strong>'Selesaikan Ujian'</strong> pada soal terakhir sebelum timer berakhir.
                </p>
            </div>
        </div>
        <button class="shrink-0 px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-800 text-xs font-bold shadow-sm transition-colors" type="button">
            Unduh Pedoman Teknis PDF
        </button>
    </div>

    <!-- RINGKASAN DATA -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 pb-2 text-xs text-slate-500 border-t border-slate-200">
        <div>
            Menampilkan <span class="font-bold text-slate-800">{{ count($packages) }}</span> dari <span class="font-bold text-slate-800">{{ $summary['total'] }}</span> Paket Soal di Bank Soal
        </div>
        <span class="text-[11px]">{{ $summary['published'] }} paket siap dikerjakan peserta</span>
    </div>

    <!-- INSTRUKSI & VERIFIKASI UJIAN MODAL -->
    @if ($showInstructionsModal && $selectedPackage !== null)
        @php
            $user = auth()->user();
            $plan = config('plans.gold');
        @endphp

        <div
            class="fixed inset-0 z-50 flex items-end sm:items-center sm:justify-center sm:p-6"
            role="dialog"
            aria-modal="true"
            aria-labelledby="simulation-modal-title"
            wire:key="simulation-instruction-modal"
            x-data
            @keydown.escape.window="$wire.closeInstructionsModal()"
        >
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="closeInstructionsModal" aria-hidden="true"></div>

            <div class="relative w-full max-w-6xl max-h-[92vh] flex flex-col bg-slate-50 rounded-t-2xl sm:rounded-2xl shadow-2xl overflow-hidden">
                <!-- Modal header -->
                <div class="flex items-start justify-between gap-4 px-5 sm:px-8 py-4 bg-white border-b border-slate-200 shrink-0">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white border border-slate-200 text-slate-700 text-[11px] font-semibold shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                Sesi Mandiri Terjadwal
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold">
                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                Standar Resmi BKN 2025
                            </span>
                        </div>
                        <h2 id="simulation-modal-title" class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                            Instruksi Pelaksanaan &amp; Verifikasi Peserta Ujian CAT
                        </h2>
                        <p class="text-xs text-slate-500 mt-1 truncate">
                            <span class="font-mono font-semibold text-slate-600">{{ $selectedPackage['code'] }}</span>
                            <span class="mx-1.5 text-slate-300">•</span>{{ $selectedPackage['title'] }}
                        </p>
                    </div>
                    <button
                        class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center shrink-0 transition-colors"
                        type="button"
                        wire:click="closeInstructionsModal"
                        aria-label="Tutup instruksi ujian"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>
                </div>

                <!-- Modal body -->
                <div class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                        <div class="lg:col-span-8 space-y-5">
                            <!-- Identitas peserta -->
                            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 mb-4 border-b border-slate-100">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#0B5CF5] flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </div>
                                        <h3 class="font-bold text-base text-slate-900">Validasi Identitas Peserta</h3>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full text-[11px] font-semibold">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path clip-rule="evenodd" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path>
                                        </svg>
                                        Terverifikasi BKN SSCASN
                                    </span>
                                </div>

                                <div class="flex flex-col sm:flex-row gap-5 items-start sm:items-center">
                                    <div class="relative shrink-0 mx-auto sm:mx-0">
                                        <div class="w-20 h-24 rounded-lg overflow-hidden border border-slate-200 shadow-sm bg-[#0B5CF5] text-white flex items-center justify-center text-2xl font-extrabold tracking-wide">
                                            {{ $user?->initials() ?? 'PS' }}
                                        </div>
                                        <div class="absolute -bottom-1.5 -right-1.5 bg-[#0B5CF5] text-white rounded-full p-1 shadow-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 w-full">
                                        <div class="flex flex-col">
                                            <span class="text-[11px] text-slate-500 font-medium">Nama Lengkap Peserta</span>
                                            <span class="text-sm font-bold text-slate-900">{{ $user?->name ?? 'Peserta Simulasi' }}</span>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[11px] text-slate-500 font-medium">Nomor Registrasi CAT</span>
                                            <span class="text-sm font-bold text-[#0B5CF5] font-mono">{{ $this->registrationNumber() }}</span>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[11px] text-slate-500 font-medium">Jabatan / Formasi Impian</span>
                                            <span class="text-sm font-semibold text-slate-800">Analis Kebijakan Ahli Pertama</span>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[11px] text-slate-500 font-medium">Instansi Target</span>
                                            <span class="text-sm font-semibold text-slate-800">Kementerian Keuangan RI</span>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[11px] text-slate-500 font-medium">Status &amp; Tier Keanggotaan</span>
                                            <div class="flex items-center gap-2 mt-0.5">
                                                <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[11px] font-bold">{{ $plan['name'] }}</span>
                                                <span class="text-[11px] text-emerald-700 font-medium">Akses Penuh</span>
                                            </div>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[11px] text-slate-500 font-medium">PIN Sesi Ujian Otentik</span>
                                            <div class="flex items-center gap-2 mt-0.5">
                                                <span class="font-mono text-base font-extrabold text-[#0B5CF5] tracking-wider">{{ $this->sessionPin() }}</span>
                                                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                                <span class="text-[11px] text-slate-500">(Otomatis Terkunci)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Komposisi soal SKD -->
                            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 mb-4 border-b border-slate-100">
                                    <div>
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#0B5CF5] flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </div>
                                            <h3 class="font-bold text-base text-slate-900">Spesifikasi &amp; Komposisi Soal SKD</h3>
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-1 sm:ml-10.5">Alokasi waktu dan sistem pembobotan nilai merujuk pada Keputusan MenPAN-RB No. 321 Tahun 2024.</p>
                                    </div>
                                    <div class="text-right hidden sm:block">
                                        <span class="text-[11px] text-slate-500 block">Passing Grade Total</span>
                                        <span class="text-sm font-extrabold text-[#0B5CF5]">Min. {{ $passingTotal }} Poin</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-4 flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-800 text-[11px] font-bold rounded-md">TWK</span>
                                                <span class="text-[11px] font-semibold text-slate-500">{{ $selectedPackage['twk_count'] }} Soal</span>
                                            </div>
                                            <h4 class="text-sm font-bold text-slate-900">Tes Wawasan Kebangsaan</h4>
                                            <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">Pancasila, UUD 1945, NKRI, Bhinneka Tunggal Ika, dan Pilar Negara.</p>
                                        </div>
                                        <div class="mt-3 pt-2.5 border-t border-slate-200 text-[11px] space-y-1">
                                            <div class="flex justify-between text-slate-500"><span>Sistem Bobot:</span><span class="font-semibold text-slate-700">Benar +5, Salah 0</span></div>
                                            <div class="flex justify-between text-emerald-800 font-semibold"><span>Passing Grade:</span><span class="font-bold">{{ $twkPassing }} Poin</span></div>
                                        </div>
                                    </div>

                                    <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-4 flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="px-2.5 py-0.5 bg-blue-100 text-blue-800 text-[11px] font-bold rounded-md">TIU</span>
                                                <span class="text-[11px] font-semibold text-slate-500">{{ $selectedPackage['tiu_count'] }} Soal</span>
                                            </div>
                                            <h4 class="text-sm font-bold text-slate-900">Tes Inteligensi Umum</h4>
                                            <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">Kemampuan verbal logis, numerik hitungan cepat, dan figural spasial.</p>
                                        </div>
                                        <div class="mt-3 pt-2.5 border-t border-slate-200 text-[11px] space-y-1">
                                            <div class="flex justify-between text-slate-500"><span>Sistem Bobot:</span><span class="font-semibold text-slate-700">Benar +5, Salah 0</span></div>
                                            <div class="flex justify-between text-blue-700 font-semibold"><span>Passing Grade:</span><span class="font-bold">{{ $tiuPassing }} Poin</span></div>
                                        </div>
                                    </div>

                                    <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-4 flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="px-2.5 py-0.5 bg-amber-100 text-amber-800 text-[11px] font-bold rounded-md">TKP</span>
                                                <span class="text-[11px] font-semibold text-slate-500">{{ $selectedPackage['tkp_count'] }} Soal</span>
                                            </div>
                                            <h4 class="text-sm font-bold text-slate-900">Tes Karakteristik Pribadi</h4>
                                            <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">Pelayanan publik, jejaring kerja, sosbud, TIK, &amp; profesionalisme.</p>
                                        </div>
                                        <div class="mt-3 pt-2.5 border-t border-slate-200 text-[11px] space-y-1">
                                            <div class="flex justify-between text-slate-500"><span>Sistem Bobot:</span><span class="font-semibold text-slate-700">Skala 1 - 5 (Kosong 0)</span></div>
                                            <div class="flex justify-between text-amber-700 font-semibold"><span>Passing Grade:</span><span class="font-bold">{{ $tkpPassing }} Poin</span></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3 p-3 bg-emerald-50/60 border border-emerald-100 rounded-lg flex flex-col sm:flex-row items-center justify-between gap-3">
                                    <div class="flex items-center gap-4 flex-wrap text-[11px]">
                                        <div class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                            <span class="text-slate-800"><strong class="text-[#0B5CF5]">{{ $selectedQuestions }}</strong> Butir Soal</span>
                                        </div>
                                        <div class="h-3 w-px bg-slate-300 hidden sm:block"></div>
                                        <div class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                            <span class="text-slate-800"><strong class="text-[#0B5CF5]">{{ $selectedDuration }}</strong> Menit Durasi Penuh</span>
                                        </div>
                                        <div class="h-3 w-px bg-slate-300 hidden sm:block"></div>
                                        <div class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                            <span class="text-slate-800">Nilai Maksimal: <strong class="text-[#0B5CF5]">{{ $selectedMaxScore }}</strong></span>
                                        </div>
                                    </div>
                                    <span class="text-[10px] font-semibold text-slate-500 bg-white px-2 py-0.5 rounded border border-slate-200">Non-Pausable Timer</span>
                                </div>
                            </div>

                            <!-- Tata tertib -->
                            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                                <div class="flex items-center gap-2.5 mb-4 pb-3 border-b border-slate-100">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#0B5CF5] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </div>
                                    <h3 class="font-bold text-base text-slate-900">Tata Tertib &amp; Mekanisme Ujian CAT BKN</h3>
                                </div>

                                <div class="space-y-4">
                                    <div class="flex items-start gap-3.5">
                                        <div class="w-6 h-6 rounded-full bg-[#0B5CF5] text-white text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5">1</div>
                                        <div>
                                            <div class="text-sm font-bold text-slate-900">Waktu Ujian {{ $selectedDuration }} Menit Tanpa Jeda</div>
                                            <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">Penghitungan waktu mundur dimulai seketika setelah tombol <strong class="text-slate-800">"Mulai Kerjakan Ujian Sekarang"</strong> ditekan. Timer tidak dapat dijeda (pause) dengan alasan apapun sesuai protokoler asli CAT BKN.</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3.5">
                                        <div class="w-6 h-6 rounded-full bg-[#0B5CF5] text-white text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5">2</div>
                                        <div>
                                            <div class="text-sm font-bold text-slate-900">Navigasi Bebas &amp; Lintas Subtes</div>
                                            <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">Peserta diberikan keleluasaan melompati nomor soal secara acak baik pada kelompok TWK, TIU, maupun TKP melalui bilah matriks soal interaktif (Nomor 1-110).</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3.5">
                                        <div class="w-6 h-6 rounded-full bg-[#0B5CF5] text-white text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5">3</div>
                                        <div>
                                            <div class="text-sm font-bold text-slate-900">Fasilitas Penandaan "Ragu-ragu"</div>
                                            <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">Gunakan tombol status warna kuning jika Anda belum mantap dengan pilihan jawaban. Jika waktu habis, seluruh jawaban bertanda ragu-ragu <strong class="text-slate-800">tetap dinilai dan dihitung valid</strong>.</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3.5">
                                        <div class="w-6 h-6 rounded-full bg-[#0B5CF5] text-white text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5">4</div>
                                        <div>
                                            <div class="text-sm font-bold text-slate-900">Konfirmasi Pengakhiran Ujian</div>
                                            <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">Tombol merah "Selesaikan Ujian" hanya dapat diakses setelah konfirmasi dua tahap. Pastikan memeriksa rekapitulasi status jawaban sebelum mengakhiri sesi lebih awal.</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3.5">
                                        <div class="w-6 h-6 rounded-full bg-[#0B5CF5] text-white text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5">5</div>
                                        <div>
                                            <div class="text-sm font-bold text-slate-900">Kalkulasi Skor Instan &amp; Pembahasan Lengkap</div>
                                            <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">Begitu simulasi berakhir, sistem seketika menampilkan kalkulasi nilai riil, evaluasi ambang batas kelulusan (Passing Grade), grafik statistik kecepatan per soal, dan kunci pembahasan lengkap.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-4 space-y-5">
                            <!-- Kesiapan perangkat -->
                            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                                <div class="flex items-center gap-2.5 mb-4 pb-3 border-b border-slate-100">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#0B5CF5] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </div>
                                    <h3 class="font-bold text-base text-slate-900">Kesiapan Perangkat</h3>
                                </div>

                                <div class="space-y-2.5">
                                    <div class="flex items-center justify-between gap-2 p-3 bg-slate-50 border border-slate-200/80 rounded-lg">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                            <div class="min-w-0">
                                                <div class="text-[11px] font-bold text-slate-800 leading-tight">Koneksi Internet</div>
                                                <div class="text-[10px] text-slate-500">45 Mbps · Ping 18ms</div>
                                            </div>
                                        </div>
                                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded text-[10px] font-bold flex items-center gap-1 shrink-0">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                                            Stabil
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between gap-2 p-3 bg-slate-50 border border-slate-200/80 rounded-lg">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                            <div class="min-w-0">
                                                <div class="text-[11px] font-bold text-slate-800 leading-tight">Peramban (Browser)</div>
                                                <div class="text-[10px] text-slate-500">Chrome v128 · Didukung</div>
                                            </div>
                                        </div>
                                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded text-[10px] font-bold flex items-center gap-1 shrink-0">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                                            Siap
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between gap-2 p-3 bg-slate-50 border border-slate-200/80 rounded-lg">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                            <div class="min-w-0">
                                                <div class="text-[11px] font-bold text-slate-800 leading-tight">Server Ujian CAT</div>
                                                <div class="text-[10px] text-slate-500">Cluster BKN-04 · Sinkron</div>
                                            </div>
                                        </div>
                                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded text-[10px] font-bold flex items-center gap-1 shrink-0">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                                            Online
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between gap-2 p-3 bg-slate-50 border border-slate-200/80 rounded-lg">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                            <div class="min-w-0">
                                                <div class="text-[11px] font-bold text-slate-800 leading-tight">Anti-Kecurangan</div>
                                                <div class="text-[10px] text-slate-500">Deteksi Tab (Maks 3x)</div>
                                            </div>
                                        </div>
                                        <span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded text-[10px] font-bold flex items-center gap-1 shrink-0">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"></path></svg>
                                            Aktif
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-3 p-3 bg-slate-50 border border-slate-200/60 rounded-lg flex items-center gap-2 text-slate-600">
                                    <svg class="w-4 h-4 text-[#0B5CF5] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="text-[10px] leading-snug">Simulasi akan otomatis beralih ke mode <strong>Layar Penuh (Full-screen)</strong> saat dimulai.</span>
                                </div>
                            </div>

                            <!-- Pakta integritas -->
                            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex flex-col">
                                <div class="flex items-center gap-2.5 mb-3.5 pb-2.5 border-b border-slate-100">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#0B5CF5] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </div>
                                    <h3 class="font-bold text-base text-slate-900">Pakta Integritas Ujian</h3>
                                </div>

                                <label class="flex items-start gap-3 p-3 bg-slate-50 hover:bg-slate-100/80 border border-slate-200/80 rounded-lg cursor-pointer transition mb-4 select-none">
                                    <input
                                        class="mt-1 w-4 h-4 rounded text-[#0B5CF5] focus:ring-[#0B5CF5] focus:ring-offset-0 cursor-pointer accent-[#0B5CF5]"
                                        id="agreementCheckbox"
                                        type="checkbox"
                                        wire:model.live="agreedToIntegrityPact"
                                    >
                                    <span class="text-[11px] text-slate-700 leading-relaxed font-medium">Saya telah membaca, memahami seluruh tata tertib CAT BKN, memastikan perangkat siap, dan bersedia mematuhi aturan integritas ujian secara jujur dan mandiri.</span>
                                </label>

                                <div class="flex flex-col gap-2.5">
                                    <button
                                        class="w-full py-3 px-4 rounded-lg font-bold text-sm flex items-center justify-center gap-2 transition shadow-sm {{ $agreedToIntegrityPact ? 'bg-[#0B5CF5] hover:bg-[#0747C6] text-white cursor-pointer shadow-md active:scale-[0.99]' : 'bg-slate-200 text-slate-400 cursor-not-allowed' }}"
                                        type="button"
                                        wire:click="startExamSession"
                                        x-on:click="window.open('{{ $this->examRoomUrl() }}', '_blank')"
                                        @disabled(! $agreedToIntegrityPact)
                                    >
                                        Mulai Kerjakan Ujian Sekarang
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </button>
                                    <button class="w-full py-2.5 px-4 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs text-center transition" type="button" wire:click="closeInstructionsModal">
                                        Kembali ke Pilih Paket
                                    </button>
                                </div>

                                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2 text-slate-500 text-[10px]">
                                    <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span>Pastikan Anda di lingkungan kondusif. Waktu {{ $selectedDuration }} menit tidak dapat ditangguhkan.</span>
                                </div>
                            </div>

                            <!-- Tips -->
                            <div class="p-4 bg-[#0B5CF5] text-white rounded-xl shadow-sm flex items-start gap-3">
                                <div class="p-2 bg-white/10 rounded-lg text-amber-300 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-white">Tips Pejuang ASNVERSE:</div>
                                    <p class="text-[11px] text-emerald-100 mt-1 leading-relaxed">Kerjakan soal TKP terlebih dahulu jika Anda membutuhkan poin aman, atau selesaikan TWK yang lebih teoritis dalam 20 menit awal sebelum beralih ke hitungan TIU.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
