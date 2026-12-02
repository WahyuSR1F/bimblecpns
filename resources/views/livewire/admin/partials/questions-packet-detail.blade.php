@php
    $composition = $selectedComposition;
    $total = $selectedPacket->questions->count();
    $categories = [
        'all' => ['label' => 'Semua', 'count' => $total],
        'TWK' => ['label' => 'TWK', 'count' => $composition['TWK']],
        'TIU' => ['label' => 'TIU', 'count' => $composition['TIU']],
        'TKP' => ['label' => 'TKP', 'count' => $composition['TKP']],
    ];
    $filteredQuestions = $detailCategory === 'all'
        ? $selectedPacket->questions
        : $selectedPacket->questions->where('category', $detailCategory)->values();
@endphp

<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="space-y-2">
            <button type="button" wire:click="backToCatalog" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition-colors hover:text-[#0B5CF5]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Daftar Paket
            </button>
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] font-bold text-slate-700">{{ $selectedPacket->code }}</span>
                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ match($selectedPacket->status) { 'published' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'archived' => 'bg-slate-100 text-slate-600 border-slate-200', default => 'bg-amber-50 text-amber-700 border-amber-200' } }}">
                    {{ ucfirst($selectedPacket->status) }}
                </span>
                @if($selectedPacket->duration_minutes)
                    <span class="text-xs text-slate-500">{{ $selectedPacket->duration_minutes }} menit</span>
                @endif
                <div class="flex flex-wrap gap-1.5">
                    @foreach(($selectedPacket->allowed_plans ?: \App\Models\QuestionPacket::planSlugs()) as $plan)
                        <span class="rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-semibold text-slate-600 capitalize">{{ $plan }}</span>
                    @endforeach
                </div>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $selectedPacket->name }}</h1>
            <p class="max-w-3xl text-sm text-slate-500">{{ $selectedPacket->description ?: 'Kelola komposisi butir soal TWK, TIU, dan TKP dalam paket ini.' }}</p>
        </div>
        <div class="flex shrink-0 items-center gap-2">
            <button type="button" wire:click="editPacket({{ $selectedPacket->id }})" class="inline-flex h-10 items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit Paket
            </button>
            <button type="button" wire:click="openDeletePacketConfirm({{ $selectedPacket->id }})" class="inline-flex h-10 items-center gap-2 rounded-lg border border-rose-200 bg-white px-4 text-sm font-semibold text-rose-600 transition-colors hover:bg-rose-50">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path stroke-linecap="round" stroke-linejoin="round" d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6m3 0V4a1 1 0 011-1h4a1 1 0 011 1v2"/></svg>
                Hapus
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Total Butir</span>
            <span class="mt-1 block text-2xl font-bold text-slate-900">{{ $total }}</span>
            <span class="mt-1 block text-xs text-slate-500">dari target 110 soal SKD</span>
        </div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-4 shadow-sm">
            <span class="block text-xs font-semibold uppercase tracking-wider text-emerald-700">TWK</span>
            <span class="mt-1 block text-2xl font-bold text-emerald-800">{{ $composition['TWK'] }}</span>
            <span class="mt-1 block text-xs text-emerald-700">Wawasan Kebangsaan</span>
        </div>
        <div class="rounded-xl border border-blue-200 bg-blue-50/50 p-4 shadow-sm">
            <span class="block text-xs font-semibold uppercase tracking-wider text-blue-700">TIU</span>
            <span class="mt-1 block text-2xl font-bold text-blue-800">{{ $composition['TIU'] }}</span>
            <span class="mt-1 block text-xs text-blue-700">Intelegensi Umum</span>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50/50 p-4 shadow-sm">
            <span class="block text-xs font-semibold uppercase tracking-wider text-amber-700">TKP</span>
            <span class="mt-1 block text-2xl font-bold text-amber-800">{{ $composition['TKP'] }}</span>
            <span class="mt-1 block text-xs text-amber-700">Karakteristik Pribadi</span>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-200 p-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Butir Soal dalam Paket</h2>
                <p class="text-xs text-slate-500">Kelola soal TWK, TIU, dan TKP. Tambah manual atau import dari CSV.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @foreach($categories as $key => $cat)
                    @php
                        $active = $detailCategory === $key;
                        $activeClass = match ($key) {
                            'TWK' => 'bg-emerald-600 text-white border-emerald-600',
                            'TIU' => 'bg-blue-600 text-white border-blue-600',
                            'TKP' => 'bg-amber-500 text-white border-amber-500',
                            default => 'bg-[#0B5CF5] text-white border-[#0B5CF5]',
                        };
                    @endphp
                    <button type="button" wire:click="setDetailCategory('{{ $key }}')" class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-semibold transition-colors {{ $active ? $activeClass : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
                        <span>{{ $cat['label'] }}</span>
                        <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ $active ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $cat['count'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="flex flex-col gap-2 border-b border-slate-200 bg-slate-50/60 p-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-slate-500">Menampilkan <span class="font-semibold text-slate-700">{{ $filteredQuestions->count() }}</span> butir soal{{ $detailCategory !== 'all' ? ' kategori '.$detailCategory : '' }}.</p>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" wire:click="openImportModal" class="inline-flex h-9 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Import CSV
                </button>
                <button type="button" wire:click="openCreateQuestionModal" class="inline-flex h-9 items-center gap-2 rounded-lg bg-[#0B5CF5] px-3 text-xs font-semibold text-white transition-colors hover:bg-[#0747C6]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="16"/><line x1="8" x2="16" y1="12" y2="12"/></svg>
                    Tambah Soal
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Pertanyaan & Pembahasan</th>
                        <th class="px-4 py-3">Kunci</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($filteredQuestions as $question)
                        @php
                            $catBadge = match ($question->category) {
                                'TWK' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                'TIU' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'TKP' => 'bg-amber-50 text-amber-800 border-amber-200',
                                default => 'bg-slate-100 text-slate-700 border-slate-200',
                            };
                            $options = is_array($question->options) ? $question->options : [];
                        @endphp
                        <tr wire:key="detail-question-{{ $question->id }}" class="align-top hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-4 py-3 font-semibold text-slate-700">{{ $question->code }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <span class="inline-flex rounded-md border px-2 py-0.5 text-[11px] font-bold {{ $catBadge }}">{{ $question->category }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-700">
                                <p class="max-w-3xl leading-relaxed">{{ \Illuminate\Support\Str::limit(strip_tags($question->text), 180) }}</p>
                                <div class="mt-2 space-y-0.5 text-[11px] text-slate-500">
                                    @foreach(['A','B','C','D','E'] as $letter)
                                        @php $optText = (string) ($options[$letter] ?? $options[array_search($letter, ['A','B','C','D','E'])] ?? ''); @endphp
                                        @if($optText !== '')
                                            <div class="{{ strtoupper((string) $question->answer_key) === $letter ? 'font-semibold text-emerald-700' : '' }}">
                                                <span class="font-bold">{{ $letter }}.</span> {{ \Illuminate\Support\Str::limit($optText, 90) }}
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                                @if(filled($question->explanation))
                                    <p class="mt-2 max-w-3xl rounded-md bg-slate-50 px-2 py-1.5 text-[11px] leading-relaxed text-slate-600">
                                        <span class="font-semibold text-slate-700">Pembahasan:</span> {{ \Illuminate\Support\Str::limit(strip_tags((string) $question->explanation), 160) }}
                                    </p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 font-semibold text-slate-700">{{ strtoupper((string) $question->answer_key) }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <button type="button" wire:click="editQuestion({{ $question->id }})" class="rounded-lg p-2 text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-800" title="Edit Soal">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span class="sr-only">Edit</span>
                                    </button>
                                    <button type="button" wire:click="openDeleteQuestionConfirm({{ $question->id }})" class="rounded-lg p-2 text-slate-500 transition-colors hover:bg-rose-50 hover:text-rose-600" title="Hapus Soal">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path stroke-linecap="round" stroke-linejoin="round" d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6m3 0V4a1 1 0 011-1h4a1 1 0 011 1v2"/></svg>
                                        <span class="sr-only">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center">
                                <p class="text-sm font-medium text-slate-500">Belum ada butir soal {{ $detailCategory === 'all' ? '' : $detailCategory }} di paket ini.</p>
                                <p class="mt-1 text-xs text-slate-400">Tambah soal manual atau import dari file CSV.</p>
                                <div class="mt-4 flex items-center justify-center gap-2">
                                    <button type="button" wire:click="openImportModal" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Import CSV</button>
                                    <button type="button" wire:click="openCreateQuestionModal" class="inline-flex items-center gap-2 rounded-lg bg-[#0B5CF5] px-3 py-2 text-xs font-semibold text-white hover:bg-[#0747C6]">+ Tambah Soal</button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
