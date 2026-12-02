<div class="mt-6 grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
    <div class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-7">
        <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-5 py-3">
            <div class="flex items-center gap-2.5">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-700">Daftar Paket Soal</span>
            </div>
            <span class="text-xs text-slate-500">{{ number_format($packets->total(), 0, ',', '.') }} paket</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Paket Soal</th>
                        <th class="whitespace-nowrap px-3 py-3">Komposisi</th>
                        <th class="whitespace-nowrap px-3 py-3">Status</th>
                        <th class="px-3.5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($packets->items() as $packet)
                        @php
                            $isSelected = $selectedPacketId === $packet->id;
                            $composition = $packet->categoryComposition();
                            $statusClass = match ($packet->status) {
                                'published' => 'bg-emerald-50 border-emerald-200 text-emerald-700',
                                'archived' => 'bg-slate-100 border-slate-200 text-slate-600',
                                default => 'bg-amber-50 border-amber-200 text-amber-700',
                            };
                        @endphp
                        <tr wire:key="packet-{{ $packet->id }}" class="group cursor-pointer transition-colors {{ $isSelected ? 'border-l-4 border-l-[#0B5CF5] bg-emerald-50/40' : 'hover:bg-slate-50/80' }}" wire:click="selectPacket({{ $packet->id }})">
                            <td class="px-4 py-3 align-top">
                                <div class="mb-1 flex flex-wrap items-center gap-1.5">
                                    <span class="rounded px-2 py-0.5 text-[10px] font-bold {{ $isSelected ? 'bg-[#0B5CF5] text-white' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">{{ $packet->code }}</span>
                                    @if($packet->duration_minutes)
                                        <span class="text-[11px] text-slate-500">{{ $packet->duration_minutes }} menit</span>
                                    @endif
                                </div>
                                <p class="text-xs font-semibold leading-relaxed text-slate-900">{{ $packet->name }}</p>
                                <p class="mt-0.5 line-clamp-1 text-[11px] text-slate-500">{{ $packet->description ?: 'Tanpa deskripsi' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 align-top">
                                <div class="flex flex-wrap gap-1">
                                    <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-[10px] font-semibold text-emerald-800">TWK {{ $composition['TWK'] }}</span>
                                    <span class="rounded bg-blue-50 px-1.5 py-0.5 text-[10px] font-semibold text-blue-700">TIU {{ $composition['TIU'] }}</span>
                                    <span class="rounded bg-amber-50 px-1.5 py-0.5 text-[10px] font-semibold text-amber-800">TKP {{ $composition['TKP'] }}</span>
                                </div>
                                <span class="mt-1 block text-[11px] text-slate-500">Total {{ $packet->questions_count }} soal</span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 align-top">
                                <span class="inline-flex items-center gap-1.5 rounded-md border px-2 py-0.5 text-[11px] font-medium {{ $statusClass }}">
                                    {{ ucfirst($packet->status) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-3.5 py-3 text-right align-top" wire:click.stop>
                                <div class="flex items-center justify-end gap-1">
                                    <button type="button" wire:click="selectPacket({{ $packet->id }})" class="rounded p-1 transition-colors {{ $isSelected ? 'bg-[#0B5CF5] text-white shadow-sm' : 'text-slate-500 hover:bg-slate-100 hover:text-[#0B5CF5]' }}" title="Lihat">
                                        <svg class="h-[17px] w-[17px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </button>
                                    <button type="button" wire:click="editPacket({{ $packet->id }})" class="rounded p-1 text-slate-500 transition-colors hover:bg-slate-100 hover:text-[#0B5CF5]" title="Edit">
                                        <svg class="h-[17px] w-[17px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        <span class="sr-only">Edit</span>
                                    </button>
                                    <button type="button" wire:click="openDeletePacketConfirm({{ $packet->id }})" class="rounded p-1 text-slate-500 transition-colors hover:bg-rose-50 hover:text-rose-600" title="Hapus">
                                        <svg class="h-[17px] w-[17px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                        <span class="sr-only">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <p class="mt-2 text-sm font-medium text-slate-500">Belum ada paket soal</p>
                                    <p class="mt-1 text-xs text-slate-400">Tambah paket soal untuk mulai menyusun TWK, TIU, dan TKP.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-auto flex flex-col items-center justify-between gap-3 border-t border-slate-200 bg-slate-50 p-3.5 text-xs text-slate-500 sm:flex-row">
            <div class="flex items-center gap-2">
                <span>Menampilkan <strong class="text-slate-800">{{ $packets->firstItem() ?? 0 }} - {{ $packets->lastItem() ?? 0 }}</strong> dari <strong class="text-slate-800">{{ number_format($packets->total(), 0, ',', '.') }}</strong> paket</span>
            </div>
            <div class="flex items-center gap-1">
                <button type="button" wire:click="prevPage" @disabled($packets->onFirstPage()) class="flex h-7 w-7 items-center justify-center rounded border border-slate-200 bg-white text-slate-600 transition-colors hover:bg-slate-100 disabled:cursor-not-allowed disabled:text-slate-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                @for($i = 1; $i <= max(1, $packets->lastPage()); $i++)
                    @if($i === $packets->currentPage())
                        <span class="flex h-7 w-7 items-center justify-center rounded bg-[#0B5CF5] text-xs font-bold text-white">{{ $i }}</span>
                    @elseif($i === 1 || $i === $packets->lastPage() || abs($i - $packets->currentPage()) <= 1)
                        <button type="button" wire:click="gotoPage({{ $i }})" class="flex h-7 w-7 items-center justify-center rounded border border-slate-200 bg-white text-xs font-medium text-slate-700 transition-colors hover:bg-slate-100">{{ $i }}</button>
                    @elseif(abs($i - $packets->currentPage()) === 2)
                        <span class="px-1 text-slate-400">...</span>
                    @endif
                @endfor
                <button type="button" wire:click="nextPage" @disabled(!$packets->hasMorePages()) class="flex h-7 w-7 items-center justify-center rounded border border-slate-200 bg-white text-slate-600 transition-colors hover:bg-slate-100 disabled:cursor-not-allowed disabled:text-slate-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>
        </div>
    </div>

    <div class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm lg:sticky lg:top-20 lg:col-span-5">
        @if($selectedPacket)
            <div class="flex items-start justify-between bg-[#0B5CF5] p-4 text-white">
                <div>
                    <div class="mb-1.5 flex flex-wrap items-center gap-2">
                        <span class="rounded bg-white/20 px-2 py-0.5 text-[10px] font-bold tracking-wide text-white">#{{ $selectedPacket->code }}</span>
                        <span class="rounded bg-amber-400 px-2 py-0.5 text-[10px] font-bold text-slate-900">{{ ucfirst($selectedPacket->status) }}</span>
                    </div>
                    <h2 class="text-base font-bold tracking-tight text-white">{{ $selectedPacket->name }}</h2>
                    <p class="mt-0.5 text-xs text-white/80">{{ $selectedPacket->description ?: 'Tanpa deskripsi' }}</p>
                </div>
                <button type="button" wire:click="editPacket({{ $selectedPacket->id }})" class="rounded p-1 text-white/80 transition-colors hover:bg-white/10 hover:text-white" title="Edit paket">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </button>
            </div>

            <div class="max-h-[calc(100vh-14rem)] space-y-4 overflow-y-auto p-5">
                <div class="grid grid-cols-3 gap-2">
                    <div class="rounded-lg border border-emerald-100 bg-emerald-50 p-3 text-center">
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-emerald-700">TWK</span>
                        <span class="mt-1 block text-xl font-bold text-emerald-800">{{ $selectedComposition['TWK'] }}</span>
                    </div>
                    <div class="rounded-lg border border-blue-100 bg-blue-50 p-3 text-center">
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-blue-700">TIU</span>
                        <span class="mt-1 block text-xl font-bold text-blue-800">{{ $selectedComposition['TIU'] }}</span>
                    </div>
                    <div class="rounded-lg border border-amber-100 bg-amber-50 p-3 text-center">
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-amber-700">TKP</span>
                        <span class="mt-1 block text-xl font-bold text-amber-800">{{ $selectedComposition['TKP'] }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-500">
                    <span>Total {{ $selectedPacket->questions->count() }} butir soal</span>
                    @if($selectedPacket->duration_minutes)
                        <span>Durasi {{ $selectedPacket->duration_minutes }} menit</span>
                    @endif
                </div>

                @foreach(['TWK', 'TIU', 'TKP'] as $category)
                    @php
                        $categoryQuestions = $selectedPacket->questions->where('category', $category)->values();
                        $badgeClass = match ($category) {
                            'TWK' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                            'TIU' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'TKP' => 'bg-amber-50 text-amber-800 border-amber-200',
                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                        };
                    @endphp
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-1.5 rounded border px-2 py-0.5 text-[11px] font-bold {{ $badgeClass }}">{{ $category }}</span>
                            <span class="text-[11px] text-slate-500">{{ $categoryQuestions->count() }} soal</span>
                        </div>
                        <div class="space-y-1.5">
                            @forelse($categoryQuestions as $question)
                                <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="text-[11px] font-semibold text-slate-500">{{ $question->code }}</p>
                                            <p class="mt-0.5 line-clamp-2 text-xs text-slate-800">{{ \Illuminate\Support\Str::limit(strip_tags($question->text), 110) }}</p>
                                        </div>
                                        <span class="shrink-0 rounded bg-white px-1.5 py-0.5 text-[10px] font-semibold text-slate-600 border border-slate-200">{{ strtoupper((string) $question->answer_key) }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="rounded-lg border border-dashed border-slate-200 px-3 py-3 text-center text-[11px] text-slate-400">
                                    Belum ada soal {{ $category }} di paket ini.
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-auto flex items-center justify-between gap-2 border-t border-slate-200 bg-slate-50 p-3.5">
                <button type="button" wire:click="openDeletePacketConfirm({{ $selectedPacket->id }})" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-rose-600 transition-colors hover:bg-rose-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                    <span>Hapus</span>
                </button>
                <button type="button" wire:click="editPacket({{ $selectedPacket->id }})" class="inline-flex items-center gap-1.5 rounded-lg bg-[#0B5CF5] px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm transition-all hover:bg-[#0747C6]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    <span>Edit Paket</span>
                </button>
            </div>
        @else
            <div class="flex flex-1 flex-col items-center justify-center p-10 text-center text-slate-500">
                <svg class="h-12 w-12 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="mt-3 text-sm font-medium">Pilih paket soal untuk melihat komposisi TWK, TIU, dan TKP</p>
            </div>
        @endif
    </div>
</div>

<span class="sr-only">Edit Hapus</span>
