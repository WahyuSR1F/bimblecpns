@if($showPacketModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/50 p-4 backdrop-blur-sm sm:p-6" onclick="$wire.closePacketModal()" id="modalPaketSoal">
        <div class="relative my-auto flex max-h-[92vh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex shrink-0 items-center justify-between gap-4 border-b border-slate-200 bg-white px-6 py-4">
                <div class="flex items-center gap-3.5">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#0B5CF5] text-white shadow-sm">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" x2="12" y1="22.08" y2="12"/></svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold tracking-tight text-slate-900 sm:text-lg">
                            {{ $editingPacketId !== null ? 'Edit Paket Soal' : 'Tambah Paket Soal Baru' }}
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-500">Satu paket berisi kumpulan soal TWK, TIU, dan TKP.</p>
                    </div>
                </div>
                <button type="button" wire:click="closePacketModal" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup Modal">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>
                </button>
            </div>

            <form wire:submit="savePacket" class="flex-1 space-y-4 overflow-y-auto bg-white p-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="packet_code" class="mb-1 block text-xs font-semibold text-slate-700">Kode Paket</label>
                        <input id="packet_code" type="text" wire:model.blur="packetForm.code" class="h-9 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-800 focus:border-[#0B5CF5] focus:outline-none focus:ring-2 focus:ring-blue-700/20" placeholder="PKT-SKD-001" />
                        @error('packetForm.code') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="packet_status" class="mb-1 block text-xs font-semibold text-slate-700">Status</label>
                        <select id="packet_status" wire:model.blur="packetForm.status" class="h-9 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-800 focus:border-[#0B5CF5] focus:outline-none focus:ring-2 focus:ring-blue-700/20">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                            <option value="archived">Arsip</option>
                        </select>
                        @error('packetForm.status') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="packet_name" class="mb-1 block text-xs font-semibold text-slate-700">Nama Paket</label>
                    <input id="packet_name" type="text" wire:model.blur="packetForm.name" class="h-9 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-800 focus:border-[#0B5CF5] focus:outline-none focus:ring-2 focus:ring-blue-700/20" placeholder="Paket Tryout SKD #1" />
                    @error('packetForm.name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="packet_duration" class="mb-1 block text-xs font-semibold text-slate-700">Durasi (menit)</label>
                    <input id="packet_duration" type="number" min="1" max="300" wire:model.blur="packetForm.duration_minutes" class="h-9 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-800 focus:border-[#0B5CF5] focus:outline-none focus:ring-2 focus:ring-blue-700/20" placeholder="100" />
                    @error('packetForm.duration_minutes') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="packet_description" class="mb-1 block text-xs font-semibold text-slate-700">Deskripsi</label>
                    <textarea id="packet_description" rows="3" wire:model.blur="packetForm.description" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-[#0B5CF5] focus:outline-none focus:ring-2 focus:ring-blue-700/20" placeholder="Deskripsi singkat paket soal..."></textarea>
                    @error('packetForm.description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Paket Langganan yang Berhak Akses</label>
                    <p class="mb-2 text-[11px] text-slate-500">Pilih paket langganan (free/bronze/silver/gold) yang dapat menggunakan paket soal ini.</p>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach(\App\Models\QuestionPacket::planSlugs() as $plan)
                            <label class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-50">
                                <input type="checkbox" value="{{ $plan }}" wire:model="packetForm.allowed_plans" class="h-4 w-4 rounded border-slate-300 text-[#0B5CF5] focus:ring-[#0B5CF5]" />
                                <span class="capitalize">{{ $plan }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('packetForm.allowed_plans') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    @error('packetForm.allowed_plans.*') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-xs text-slate-600">
                    Setelah paket dibuat, butir soal TWK, TIU, dan TKP dapat dikelola melalui relasi paket-soal di backend/model.
                </div>

                <div class="flex flex-col-reverse gap-2.5 border-t border-slate-200 pt-4 sm:flex-row sm:justify-end">
                    <button type="button" wire:click="closePacketModal" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition-colors hover:bg-slate-100">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0B5CF5] px-5 py-2 text-xs font-bold text-white shadow-md transition-all hover:bg-[#062F9C]">
                        {{ $editingPacketId !== null ? 'Simpan Perubahan' : 'Simpan Paket Soal' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
