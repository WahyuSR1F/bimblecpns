<div class="space-y-6">
    <nav class="flex items-center gap-2 text-xs text-slate-500">
        <a class="transition-colors hover:text-slate-800" href="{{ route('dashboard') }}">ASNVERSE</a>
        <span>/</span>
        <span class="text-slate-500">Manajemen Tryout</span>
        <span>/</span>
        <span class="font-semibold text-[#0B5CF5]">Bank Soal &amp; Paket Soal</span>
    </nav>

    <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Bank Soal &amp; Manajemen Paket Tryout</h1>
                <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-[#0B5CF5]">
                    Model Bundel SKD
                </span>
            </div>
            <p class="mt-2 max-w-3xl text-sm text-slate-500">
                Kelola repositori bank soal berbasis paket simulasi CAT SKD. Pilih paket untuk melihat dan mengelola komposisi butir soal TWK, TIU, dan TKP.
            </p>
        </div>
        <div class="flex shrink-0 items-center gap-2.5">
            <button class="inline-flex h-10 items-center gap-2 rounded-lg bg-[#0B5CF5] px-4 text-sm font-semibold text-white shadow-sm transition-all hover:bg-[#0747C6] hover:shadow" type="button" wire:click="openCreatePacketModal">
                <svg class="h-[19px] w-[19px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="16"/><line x1="8" x2="16" y1="12" y2="12"/></svg>
                <span>+ Tambah Paket Soal</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div>
                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Total Paket Tersedia</span>
                <span class="mt-1 block text-2xl font-bold text-slate-900">{{ number_format($totalPackets, 0, ',', '.') }}</span>
                <span class="mt-1 block text-xs font-medium text-slate-500">Paket aktif &amp; terdaftar</span>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-blue-100 bg-blue-50 text-[#0B5CF5]">
                <svg class="h-[22px] w-[22px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
        </div>

        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div>
                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Butir Soal Terdaftar</span>
                <span class="mt-1 block text-2xl font-bold text-slate-900">{{ number_format($totalQuestions, 0, ',', '.') }}</span>
                <span class="mt-1 block text-xs font-medium text-slate-500">Butir soal di bank soal</span>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-emerald-100 bg-emerald-50 text-[#0B5CF5]">
                <svg class="h-[22px] w-[22px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>

        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div>
                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Siap / Draft</span>
                <div class="mt-1 flex items-baseline gap-2">
                    <span class="text-2xl font-bold text-emerald-700">{{ number_format($publishedCount, 0, ',', '.') }}</span>
                    <span class="text-xs font-semibold text-amber-600">{{ number_format($draftCount, 0, ',', '.') }} draft</span>
                </div>
                <span class="mt-1 block text-xs font-medium text-slate-500">Status kesiapan paket</span>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-amber-100 bg-amber-50 text-amber-600">
                <svg class="h-[22px] w-[22px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
        </div>

        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div>
                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Arsip</span>
                <span class="mt-1 block text-2xl font-bold text-slate-600">{{ number_format($archivedCount, 0, ',', '.') }}</span>
                <span class="mt-1 block text-xs font-medium text-slate-500">Paket tidak aktif</span>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-600">
                <svg class="h-[22px] w-[22px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" x2="14" y1="12" y2="12"/></svg>
            </div>
        </div>
    </div>
</div>
