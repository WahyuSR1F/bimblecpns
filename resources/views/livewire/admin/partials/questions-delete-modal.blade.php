@if($showDeleteConfirm)
    <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/50 p-4 backdrop-blur-sm sm:p-6" onclick="$wire.closeDeleteConfirm()" id="modalHapus">
        <div class="relative w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl" onclick="event.stopPropagation()">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full border border-rose-200 bg-rose-50 text-rose-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            </div>

            @if($deleteType === 'question')
                <h3 class="mt-4 text-center text-lg font-bold text-slate-900">Hapus soal?</h3>
                <p class="mt-2 text-center text-sm text-slate-600">
                    Soal <span class="font-semibold text-rose-600">{{ $deleteQuestionTarget?->code }}</span> akan dihapus permanen dari bank soal dan dilepas dari paket.
                </p>
            @else
                <h3 class="mt-4 text-center text-lg font-bold text-slate-900">Hapus paket soal?</h3>
                <p class="mt-2 text-center text-sm text-slate-600">
                    Paket <span class="font-semibold text-rose-600">{{ $deleteTarget?->code }}</span> akan dihapus permanen. Relasi soal di dalam paket juga akan dilepas.
                </p>
            @endif

            <div class="mt-6 flex items-center justify-center gap-3 border-t border-slate-200 pt-4">
                <button type="button" wire:click="closeDeleteConfirm()" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition-colors hover:bg-slate-100">
                    Batal
                </button>
                <button type="button" wire:click="confirmDelete" class="rounded-lg bg-rose-500 px-4 py-2 text-xs font-bold text-white shadow-md transition-all hover:bg-rose-600">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
@endif
