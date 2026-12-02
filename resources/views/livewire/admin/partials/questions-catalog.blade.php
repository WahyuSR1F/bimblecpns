<div class="space-y-6">
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse($packets as $packet)
            @php
                $composition = $packet->categoryComposition();
                $total = $packet->questions_count;
                $twk = $composition['TWK'];
                $tiu = $composition['TIU'];
                $tkp = $composition['TKP'];
                $twkPct = $total > 0 ? ($twk / 110) * 100 : 0;
                $tiuPct = $total > 0 ? ($tiu / 110) * 100 : 0;
                $tkpPct = $total > 0 ? ($tkp / 110) * 100 : 0;
                $statusClass = match ($packet->status) {
                    'published' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'archived' => 'bg-slate-100 text-slate-600 border-slate-200',
                    default => 'bg-amber-50 text-amber-700 border-amber-200',
                };
                $statusDot = match ($packet->status) {
                    'published' => 'bg-emerald-600',
                    'archived' => 'bg-slate-500',
                    default => 'bg-amber-500',
                };
                $statusLabel = match ($packet->status) {
                    'published' => 'Aktif / Terbit',
                    'archived' => 'Arsip',
                    default => 'Draft / Review',
                };
            @endphp
            <div wire:key="packet-card-{{ $packet->id }}" class="group flex flex-col justify-between rounded-xl border border-slate-200 bg-white shadow-sm transition-all hover:shadow-md">
                <div class="space-y-4 p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="mb-1.5 flex flex-wrap items-center gap-2">
                                <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ $packet->code }}</span>
                                @if($packet->duration_minutes)
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600">{{ $packet->duration_minutes }} menit</span>
                                @endif
                            </div>
                            <h3 class="text-base font-bold tracking-tight text-slate-900 transition-colors group-hover:text-[#0B5CF5]">
                                {{ $packet->name }}
                            </h3>
                        </div>
                        <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-semibold {{ $statusClass }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $statusDot }}"></span>
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <p class="line-clamp-2 text-xs leading-relaxed text-slate-500">
                        {{ $packet->description ?: 'Belum ada deskripsi paket. Tambahkan deskripsi untuk menjelaskan fokus dan tujuan paket soal ini.' }}
                    </p>

                    <div class="flex flex-wrap gap-1.5">
                        @foreach(($packet->allowed_plans ?: \App\Models\QuestionPacket::planSlugs()) as $plan)
                            <span class="rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-semibold text-slate-600 capitalize">{{ $plan }}</span>
                        @endforeach
                    </div>

                    <div class="space-y-2 rounded-lg border border-slate-200 bg-slate-50 p-3">
                        <div class="flex items-center justify-between text-xs font-semibold text-slate-700">
                            <span class="flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5 text-[#0B5CF5]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                                Komposisi Soal ({{ $total }} Butir)
                            </span>
                            <span class="text-[11px] font-normal text-slate-500">Target SKD: 110</span>
                        </div>
                        <div class="flex h-2 w-full overflow-hidden rounded-full bg-slate-200">
                            <div class="h-full bg-[#075985]" style="width: {{ min(100, $twkPct) }}%" title="TWK: {{ $twk }}"></div>
                            <div class="h-full bg-[#0B5CF5]" style="width: {{ min(100, $tiuPct) }}%" title="TIU: {{ $tiu }}"></div>
                            <div class="h-full bg-amber-400" style="width: {{ min(100, $tkpPct) }}%" title="TKP: {{ $tkp }}"></div>
                        </div>
                        <div class="flex items-center justify-between pt-0.5 text-[11px] font-semibold">
                            <span class="text-[#075985]">TWK ({{ $twk }})</span>
                            <span class="text-[#0B5CF5]">TIU ({{ $tiu }})</span>
                            <span class="text-amber-700">TKP ({{ $tkp }})</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div class="rounded-lg border border-slate-200 bg-white p-2.5">
                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-500">Total Butir</span>
                            <div class="mt-0.5 flex items-baseline gap-1">
                                <span class="text-sm font-bold text-slate-900">{{ $total }}</span>
                                <span class="text-[10px] text-slate-500">/ 110 soal</span>
                            </div>
                        </div>
                        <div class="rounded-lg border border-slate-200 bg-white p-2.5">
                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-500">Kelengkapan</span>
                            @php $completeness = $total >= 110 ? 100 : (int) round(($total / 110) * 100); @endphp
                            <div class="mt-0.5 flex items-baseline gap-1">
                                <span class="text-sm font-bold text-slate-900">{{ $completeness }}%</span>
                                <span class="text-[10px] {{ $total >= 110 ? 'text-emerald-600' : 'text-amber-600' }}">{{ $total >= 110 ? 'Lengkap' : 'Belum lengkap' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3 rounded-b-xl border-t border-slate-200 bg-slate-50/70 p-4">
                    <div class="flex items-center gap-1 text-slate-500">
                        <button type="button" wire:click="editPacket({{ $packet->id }})" class="rounded-lg p-2 transition-colors hover:bg-slate-200 hover:text-slate-800" title="Edit Paket">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span class="sr-only">Edit</span>
                        </button>
                        <button type="button" wire:click="openDeletePacketConfirm({{ $packet->id }})" class="rounded-lg p-2 transition-colors hover:bg-rose-50 hover:text-rose-600" title="Hapus Paket">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path stroke-linecap="round" stroke-linejoin="round" d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6m3 0V4a1 1 0 011-1h4a1 1 0 011 1v2"/></svg>
                            <span class="sr-only">Hapus</span>
                        </button>
                    </div>
                    <button type="button" wire:click="selectPacket({{ $packet->id }})" class="inline-flex items-center gap-1.5 rounded-lg bg-[#0B5CF5] px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition-all hover:bg-[#0747C6]">
                        <span>Kelola {{ $total }} Butir Soal</span>
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center shadow-sm">
                <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <p class="mt-3 text-sm font-semibold text-slate-700">Belum ada paket soal</p>
                <p class="mt-1 text-xs text-slate-500">Buat paket soal pertama untuk mulai menyusun butir TWK, TIU, dan TKP.</p>
                <button type="button" wire:click="openCreatePacketModal" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-[#0B5CF5] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0747C6]">
                    + Tambah Paket Soal
                </button>
            </div>
        @endforelse
    </div>

    @if($packets->hasPages() || $packets->total() > 0)
        <div class="flex flex-col items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row">
            <div class="text-xs text-slate-500">
                Menampilkan <strong class="font-semibold text-slate-800">{{ $packets->firstItem() ?? 0 }} - {{ $packets->lastItem() ?? 0 }}</strong> dari <strong class="font-semibold text-slate-800">{{ number_format($packets->total(), 0, ',', '.') }}</strong> paket soal
            </div>
            <div class="flex items-center gap-1">
                <button type="button" wire:click="prevPage" @disabled($packets->onFirstPage()) class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition-colors hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                @for($i = 1; $i <= max(1, $packets->lastPage()); $i++)
                    @if($i === $packets->currentPage())
                        <span class="flex h-8 min-w-[2rem] items-center justify-center rounded-lg bg-[#0B5CF5] px-2 text-xs font-bold text-white">{{ $i }}</span>
                    @elseif($i === 1 || $i === $packets->lastPage() || abs($i - $packets->currentPage()) <= 1)
                        <button type="button" wire:click="gotoPage({{ $i }})" class="flex h-8 min-w-[2rem] items-center justify-center rounded-lg border border-slate-200 bg-white px-2 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-100">{{ $i }}</button>
                    @elseif(abs($i - $packets->currentPage()) === 2)
                        <span class="px-1 text-xs text-slate-400">...</span>
                    @endif
                @endfor
                <button type="button" wire:click="nextPage" @disabled(!$packets->hasMorePages()) class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition-colors hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>
        </div>
    @endif
</div>
