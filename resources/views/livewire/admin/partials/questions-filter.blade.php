<div class="mt-6 space-y-3.5 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="grid grid-cols-1 items-center gap-3 md:grid-cols-12">
        <div class="relative md:col-span-7">
            <svg class="absolute left-3 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            <input type="search" wire:model.live.debounce.300ms="search" class="h-9 w-full rounded-lg border border-slate-200 bg-slate-50 pl-9 pr-3 text-xs text-slate-800 placeholder:text-slate-400 focus:border-[#0B5CF5] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0B5CF5]" placeholder="Cari kode, nama, atau deskripsi paket soal..." />
        </div>
        <div class="md:col-span-3">
            <select wire:model.live="filterStatus" class="h-9 w-full rounded-lg border border-slate-200 bg-slate-50 px-2.5 text-xs text-slate-700 focus:border-[#0B5CF5] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0B5CF5]">
                <option value="all">Status: Semua</option>
                <option value="draft">Draft</option>
                <option value="published">Published</option>
                <option value="archived">Arsip</option>
            </select>
        </div>
        <div class="flex items-center gap-2 md:col-span-2">
            <button type="button" wire:click="resetFilters" class="inline-flex h-9 w-full items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-600 transition-colors hover:bg-slate-50">
                <svg class="h-[16px] w-[16px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                Reset
            </button>
        </div>
    </div>
</div>
