<div class="max-w-7xl mx-auto space-y-6">
    @php
        $passingGradeTotal = (int) collect($categories)->sum('passing_grade');
    @endphp

    <!-- HEADER -->
    <div class="flex flex-col gap-5">
        <div class="flex flex-wrap items-center justify-end gap-3 text-xs text-slate-500">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50/80 border border-emerald-200 text-[#0B5CF5] text-xs font-semibold shadow-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Sumber data: Bank Soal</span>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-2">
            <div class="max-w-3xl space-y-2">
                <h1 class="text-2xl lg:text-3xl font-bold font-heading text-slate-900 tracking-tight">
                    Pembahasan Soal per Paket Tryout
                </h1>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Bedah butir soal, kunci jawaban, dan pembahasan dari paket soal yang sudah Anda kerjakan. Seluruh isi pembahasan dimuat langsung dari paket soal di Bank Soal.
                </p>
            </div>
            <a href="{{ route('member.simulation') }}" wire:navigate class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B5CF5] hover:bg-[#0747C6] text-white text-xs font-semibold transition-all shadow-sm hover:shadow shrink-0">
                <span class="material-symbols-outlined text-[18px]">play_circle</span>
                <span>Coba Tryout Baru</span>
            </a>
        </div>
    </div>

    <!-- STATISTIK -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="p-4 rounded-xl bg-white border border-slate-200 shadow-xs flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-[#0B5CF5]/10 text-[#0B5CF5] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]">inventory_2</span>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Paket Dikerjakan</span>
                <span class="text-lg font-extrabold text-slate-900 leading-tight block">{{ $summary['packets'] }} Paket</span>
                <span class="text-[11px] text-slate-500">Status terbit di Bank Soal</span>
            </div>
        </div>
        <div class="p-4 rounded-xl bg-white border border-slate-200 shadow-xs flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]">menu_book</span>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Butir Soal</span>
                <span class="text-lg font-extrabold text-slate-900 leading-tight block">{{ $summary['questions'] }} Soal</span>
                <span class="text-[11px] text-slate-500">Siap dibahas kunci jawabannya</span>
            </div>
        </div>
        <div class="p-4 rounded-xl bg-white border border-slate-200 shadow-xs flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]">timer</span>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Durasi Rata-rata</span>
                <span class="text-lg font-extrabold text-slate-900 leading-tight block">{{ $summary['duration'] }} Menit</span>
                <span class="text-[11px] text-slate-500">Per sesi ujian CAT</span>
            </div>
        </div>
        <div class="p-4 rounded-xl bg-white border border-slate-200 shadow-xs flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]">verified</span>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Ambang Batas Total</span>
                <span class="text-lg font-extrabold text-slate-900 leading-tight block">{{ $passingGradeTotal > 0 ? $passingGradeTotal.' Poin' : 'Belum diatur' }}</span>
                <span class="text-[11px] text-slate-500">
                    @foreach ($categories as $category)
                        {{ $category->code }} {{ $category->passing_grade }}@if (! $loop->last) • @endif
                    @endforeach
                </span>
            </div>
        </div>
    </div>

    <!-- FILTER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="text-xs text-slate-500">
            Menampilkan <span class="font-bold text-slate-800">{{ count($packets) }}</span> paket soal dari Bank Soal
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
            <div class="relative flex-1 md:w-72">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
                <input
                    class="w-full h-10 pl-9 pr-4 rounded-xl bg-white border border-slate-200 text-slate-800 placeholder:text-slate-400 text-xs shadow-xs focus:outline-none focus:ring-2 focus:ring-[#0B5CF5] focus:border-[#0B5CF5] transition-all"
                    placeholder="Cari nama tryout atau kode paket..."
                    type="text"
                    wire:model.live.debounce.300ms="search"
                >
            </div>
            <div class="relative shrink-0">
                <select
                    class="h-10 pl-3.5 pr-8 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-medium shadow-xs appearance-none focus:outline-none focus:ring-2 focus:ring-[#0B5CF5] cursor-pointer"
                    wire:model.live="sort"
                >
                    <option value="latest">Terbaru Diperbarui</option>
                    <option value="name">Nama Paket (A-Z)</option>
                    <option value="questions">Jumlah Soal Terbanyak</option>
                </select>
                <span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-[18px]">expand_more</span>
            </div>
        </div>
    </div>

    <!-- DAFTAR PAKET -->
    <div class="space-y-4">
        @forelse ($packets as $packet)
            <div wire:key="discussion-packet-{{ $packet['id'] }}" class="relative rounded-2xl bg-white border border-slate-200 p-5 lg:p-6 shadow-xs transition-all duration-200 hover:shadow-md hover:border-slate-300">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-slate-100">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200/70 text-[#0B5CF5] text-xs font-semibold">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Dikerjakan • {{ $packet['updated_at'] }}
                        </span>
                        <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 font-mono text-[11px] font-semibold border border-slate-200/60">{{ $packet['code'] }}</span>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full {{ $packet['can_review'] ? 'bg-emerald-50 border border-emerald-200 text-emerald-700' : 'bg-slate-100 border border-slate-200 text-slate-600' }} text-xs font-bold">
                        <span class="material-symbols-outlined text-[16px]">{{ $packet['can_review'] ? 'task_alt' : 'hourglass_empty' }}</span>
                        <span>{{ $packet['can_review'] ? 'Pembahasan Tersedia' : 'Menunggu Butir Soal' }}</span>
                    </span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                    <div class="lg:col-span-5 space-y-3">
                        <h2 class="text-lg font-bold font-heading text-slate-900 tracking-tight">{{ $packet['title'] }}</h2>
                        <p class="text-xs text-slate-500 leading-relaxed">{{ $packet['description'] }}</p>
                        <div class="flex flex-wrap items-center gap-2.5 text-xs font-medium">
                            <span class="flex items-center gap-1.5 text-slate-700 bg-slate-100 px-2.5 py-1 rounded-md">
                                <span class="material-symbols-outlined text-[15px] text-[#0B5CF5]">ballot</span>
                                {{ $packet['total_questions'] }} Butir Soal
                            </span>
                            <span class="flex items-center gap-1.5 text-slate-700 bg-slate-100 px-2.5 py-1 rounded-md">
                                <span class="material-symbols-outlined text-[15px] text-[#0B5CF5]">timer</span>
                                {{ $packet['duration_minutes'] }} Menit
                            </span>
                        </div>
                    </div>

                    <div class="lg:col-span-4 bg-slate-50/80 rounded-xl p-4 border border-slate-200/80">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-2.5">Komposisi Subtes</span>
                        <div class="grid grid-cols-3 gap-2.5">
                            @foreach ($packet['categories'] as $category)
                                <div class="bg-white rounded-lg p-2.5 border border-slate-200 shadow-xs text-center">
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold border {{ $category['class'] }}">{{ $category['code'] }}</span>
                                    <p class="mt-1.5 text-sm font-extrabold text-slate-900">{{ $category['count'] }}</p>
                                    <p class="text-[10px] text-slate-400">butir soal</p>
                                </div>
                            @endforeach
                        </div>
                        <div class="flex items-center justify-between mt-2.5 text-[11px]">
                            <span class="text-slate-500">Passing grade total</span>
                            <span class="font-bold text-[#0B5CF5]">{{ $passingGradeTotal > 0 ? $passingGradeTotal.' poin' : 'Belum diatur' }}</span>
                        </div>
                    </div>

                    <div class="lg:col-span-3 flex flex-col gap-2.5">
                        <button
                            class="w-full py-3 px-4 rounded-xl border text-xs font-semibold text-center transition-all flex items-center justify-center gap-2 group {{ $packet['can_review'] ? 'bg-[#0B5CF5] hover:bg-[#0747C6] text-white border-[#0B5CF5] shadow-sm' : 'bg-slate-100 text-slate-400 border-slate-200 cursor-not-allowed shadow-none' }}"
                            type="button"
                            wire:click="openReview({{ $packet['id'] }})"
                            @disabled(! $packet['can_review'])
                            aria-disabled="{{ $packet['can_review'] ? 'false' : 'true' }}"
                            title="{{ $packet['can_review'] ? 'Buka pembahasan paket ini' : 'Pembahasan aktif setelah paket soal selesai dikerjakan dan memiliki butir soal' }}"
                        >
                            <span class="material-symbols-outlined text-[16px] {{ $packet['can_review'] ? 'transition-transform group-hover:translate-x-0.5' : '' }}">{{ $packet['can_review'] ? 'arrow_forward' : 'lock' }}</span>
                            <span>{{ $packet['can_review'] ? 'Lihat Detail Pembahasan Soal' : 'Pembahasan Belum Tersedia' }}</span>
                        </button>
                        @unless ($packet['can_review'])
                            <p class="text-[11px] text-slate-400 leading-relaxed text-center">
                                Selesaikan paket ini terlebih dahulu agar pembahasan bisa dibuka.
                            </p>
                        @endunless
                        <a
                            href="{{ $packet['exam_room_url'] }}"
                            class="w-full py-2.5 px-4 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-semibold transition-all text-center"
                        >
                            Kerjakan Ulang Paket
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-10 rounded-2xl bg-white border border-dashed border-slate-300 text-center">
                <div class="w-12 h-12 mx-auto rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">find_in_page</span>
                </div>
                <h3 class="mt-3 text-sm font-bold text-slate-900">Belum ada paket soal yang bisa dibahas</h3>
                <p class="mt-1 text-xs text-slate-500 max-w-md mx-auto leading-relaxed">
                    @if (trim($search) !== '')
                        Tidak ada paket soal yang cocok dengan pencarian "{{ $search }}".
                    @else
                        Pembahasan muncul untuk paket soal berstatus terbit di Bank Soal. Hubungi admin bila paket tryout Anda belum tersedia.
                    @endif
                </p>
            </div>
        @endforelse
    </div>

    <!-- MODAL PEMBAHASAN -->
    @if ($reviewPacket !== null)
        <div
            class="fixed inset-0 z-50 flex items-end sm:items-center sm:justify-center sm:p-6"
            role="dialog"
            aria-modal="true"
            aria-labelledby="discussion-modal-title"
            wire:key="discussion-modal-{{ $reviewPacket['id'] }}"
            x-data
            @keydown.escape.window="$wire.closeReview()"
        >
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="closeReview" aria-hidden="true"></div>

            <div class="modal-bounce relative w-full max-w-4xl max-h-[92vh] flex flex-col bg-slate-50 rounded-t-2xl sm:rounded-2xl shadow-2xl overflow-hidden">
                <div class="flex items-start justify-between gap-4 px-5 sm:px-7 py-4 bg-white border-b border-slate-200 shrink-0">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-[#0B5CF5] text-[11px] font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                {{ $reviewPacket['question_count'] }} Butir Soal
                            </span>
                            <span class="font-mono text-[11px] font-semibold text-slate-500">{{ $reviewPacket['code'] }}</span>
                        </div>
                        <h2 id="discussion-modal-title" class="text-lg font-extrabold text-slate-900 tracking-tight">Pembahasan Soal — {{ $reviewPacket['title'] }}</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Kunci jawaban resmi dan uraian pembahasan dari Bank Soal.</p>
                    </div>
                    <button
                        class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center shrink-0 transition-colors"
                        type="button"
                        wire:click="closeReview"
                        aria-label="Tutup pembahasan"
                    >
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-4">
                    @foreach ($reviewPacket['questions'] as $question)
                        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-lg bg-[#0B5CF5] text-white text-xs font-bold flex items-center justify-center shrink-0">{{ $question['number'] }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $question['category'] === 'TWK' ? 'bg-emerald-50 text-emerald-800 border-emerald-200/70' : ($question['category'] === 'TIU' ? 'bg-blue-50 text-blue-800 border-blue-200/70' : 'bg-amber-50 text-amber-800 border-amber-200/70') }}">
                                        {{ $question['category'] }}
                                    </span>
                                    @if ($question['subtopic'])
                                        <span class="text-[11px] text-slate-500">{{ $question['subtopic'] }}</span>
                                    @endif
                                </div>
                                <span class="text-[11px] text-slate-400 font-mono">{{ $question['code'] }}</span>
                            </div>

                            <p class="text-sm text-slate-800 leading-relaxed">{{ $question['text'] }}</p>
                            @if (! empty($question['image']))
                                <div class="mt-2">
                                    <img src="{{ $question['image'] }}" alt="Gambar soal" class="max-h-64 rounded-lg border border-slate-200 object-contain" oncontextmenu="return false;" draggable="false" style="user-select:none; pointer-events:none;">
                                </div>
                            @endif

                            <div class="space-y-1.5">
                                @foreach ($question['options'] as $key => $option)
                                    <div class="flex items-start gap-2.5 rounded-lg border px-3 py-2 {{ $key === $question['answer_key'] ? 'bg-emerald-50 border-emerald-200' : 'bg-slate-50 border-slate-200/80' }}">
                                        <span class="w-5 h-5 rounded text-[10px] font-bold flex items-center justify-center shrink-0 {{ $key === $question['answer_key'] ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">{{ $key }}</span>
                                        <span class="text-xs leading-relaxed {{ $key === $question['answer_key'] ? 'text-emerald-900 font-medium' : 'text-slate-600' }}">{{ $option }}</span>
                                    </div>
                                @endforeach
                            </div>

                            @if ($question['explanation'])
                                <div class="rounded-lg bg-blue-50/70 border border-blue-200/80 p-3">
                                    <div class="flex items-center gap-1.5 mb-1">
                                        <span class="material-symbols-outlined text-[16px] text-[#0B5CF5]">lightbulb</span>
                                        <span class="text-[11px] font-bold text-[#0B5CF5] uppercase tracking-wider">Pembahasan</span>
                                    </div>
                                    <p class="text-xs text-slate-700 leading-relaxed">{{ $question['explanation'] }}</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="px-5 sm:px-7 py-3.5 bg-white border-t border-slate-200 shrink-0 flex items-center justify-between gap-3">
                    <span class="text-[11px] text-slate-500">Kunci jawaban mengikuti data paket soal di Bank Soal.</span>
                    <button class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition-colors" type="button" wire:click="closeReview">Tutup</button>
                </div>
            </div>
        </div>
    @endif
</div>
