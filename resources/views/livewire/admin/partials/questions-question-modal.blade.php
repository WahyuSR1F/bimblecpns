@if($showQuestionModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/50 p-4 backdrop-blur-sm sm:p-6" onclick="$wire.closeQuestionModal()" id="modalSoal">
        <div class="relative my-auto flex max-h-[92vh] w-full max-w-3xl flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex shrink-0 items-center justify-between gap-4 border-b border-slate-200 bg-white px-6 py-4">
                <div class="flex items-center gap-3.5">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#0B5CF5] text-white shadow-sm">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold tracking-tight text-slate-900 sm:text-lg">
                            {{ $editingQuestionId !== null ? 'Edit Soal' : 'Tambah Soal' }}
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-500">Isi pertanyaan, pilihan jawaban, kunci jawaban, dan pembahasan.</p>
                    </div>
                </div>
                <button type="button" wire:click="closeQuestionModal" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup Modal">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>
                </button>
            </div>

            <form wire:submit="saveQuestion" class="flex-1 space-y-4 overflow-y-auto bg-white p-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="question_category" class="mb-1 block text-xs font-semibold text-slate-700">Kategori</label>
                        <select id="question_category" wire:model.blur="questionForm.category" class="h-9 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-800 focus:border-[#0B5CF5] focus:outline-none focus:ring-2 focus:ring-blue-700/20">
                            <option value="TWK">TWK - Wawasan Kebangsaan</option>
                            <option value="TIU">TIU - Intelegensi Umum</option>
                            <option value="TKP">TKP - Karakteristik Pribadi</option>
                        </select>
                        @error('questionForm.category') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="question_answer_key" class="mb-1 block text-xs font-semibold text-slate-700">Kunci Jawaban</label>
                        <select id="question_answer_key" wire:model.blur="questionForm.answer_key" class="h-9 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-800 focus:border-[#0B5CF5] focus:outline-none focus:ring-2 focus:ring-blue-700/20">
                            @foreach(['A','B','C','D','E'] as $letter)
                                <option value="{{ $letter }}">{{ $letter }}</option>
                            @endforeach
                        </select>
                        @error('questionForm.answer_key') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="question_text" class="mb-1 block text-xs font-semibold text-slate-700">Pertanyaan / Soal</label>
                    <textarea id="question_text" rows="4" wire:model.blur="questionForm.text" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-[#0B5CF5] focus:outline-none focus:ring-2 focus:ring-blue-700/20" placeholder="Tuliskan soal di sini..."></textarea>
                    @error('questionForm.text') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Gambar Soal (opsional)</label>
                    @if ($questionImageFile)
                        <img src="{{ $questionImageFile->temporaryUrl() }}" alt="Preview gambar" class="max-h-40 rounded-lg border border-slate-200 object-contain">
                    @elseif ($editingQuestionId && \App\Models\Question::find($editingQuestionId)?->image)
                        <img src="{{ route('member.questions.image', $editingQuestionId) }}" alt="Gambar soal" class="max-h-40 rounded-lg border border-slate-200 object-contain" oncontextmenu="return false;" draggable="false">
                    @endif
                    <input type="file" wire:model="questionImageFile" accept="image/*" class="block w-full text-xs text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-[#0B5CF5] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-[#0747C6]">
                    @error('questionImageFile') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    <input type="url" wire:model.blur="questionImageUrl" placeholder="Atau tempel URL gambar (https://...)" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-[#0B5CF5] focus:outline-none focus:ring-2 focus:ring-blue-700/20">
                    @error('questionImageUrl') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    @if ($editingQuestionId && \App\Models\Question::find($editingQuestionId)?->image)
                        <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                            <input type="checkbox" wire:model="removeQuestionImage" class="rounded border-slate-300 text-[#0B5CF5] focus:ring-[#0B5CF5]">
                            Hapus gambar saat simpan
                        </label>
                    @endif
                    <p class="text-[11px] text-slate-500">Gambar hanya ditampilkan sebagai visual; tautan aslinya tidak ditampilkan ke peserta.</p>
                </div>

                <div class="space-y-3">
                    <p class="text-xs font-semibold text-slate-700">Pilihan Jawaban</p>
                    @foreach(['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D', 'e' => 'E'] as $field => $letter)
                        <div>
                            <label for="question_option_{{ $field }}" class="mb-1 block text-[11px] font-semibold text-slate-600">Opsi {{ $letter }}</label>
                            <div class="flex items-start gap-2">
                                <span class="mt-2 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-slate-100 text-[11px] font-bold text-slate-600">{{ $letter }}</span>
                                <div class="flex-1">
                                    <textarea id="question_option_{{ $field }}" rows="2" wire:model.blur="questionForm.option_{{ $field }}" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-[#0B5CF5] focus:outline-none focus:ring-2 focus:ring-blue-700/20" placeholder="Isi pilihan {{ $letter }}..."></textarea>
                                    @error('questionForm.option_'.$field) <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    <label for="question_explanation" class="mb-1 block text-xs font-semibold text-slate-700">Pembahasan</label>
                    <textarea id="question_explanation" rows="3" wire:model.blur="questionForm.explanation" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-[#0B5CF5] focus:outline-none focus:ring-2 focus:ring-blue-700/20" placeholder="Jelaskan alasan jawaban benar..."></textarea>
                    @error('questionForm.explanation') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col-reverse gap-2.5 border-t border-slate-200 pt-4 sm:flex-row sm:justify-end">
                    <button type="button" wire:click="closeQuestionModal" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition-colors hover:bg-slate-100">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0B5CF5] px-5 py-2 text-xs font-bold text-white shadow-md transition-all hover:bg-[#062F9C]">
                        {{ $editingQuestionId !== null ? 'Simpan Perubahan' : 'Simpan Soal' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
