@if($showImportModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/50 p-4 backdrop-blur-sm sm:p-6" onclick="$wire.closeImportModal()" id="modalImportSoal">
        <div class="relative my-auto flex max-h-[92vh] w-full max-w-3xl flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex shrink-0 items-center justify-between gap-4 border-b border-slate-200 px-6 py-4">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-slate-900 sm:text-lg">Import Soal dari File CSV</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Satu baris = satu soal. Import diproses langsung dan progres dapat dilihat pada notifikasi admin.</p>
                </div>
                <button type="button" wire:click="closeImportModal" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup Modal">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>
                </button>
            </div>

            <form wire:submit="importQuestions" class="flex-1 space-y-4 overflow-y-auto p-6">
                <div class="space-y-3 rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-700">Format Kolom</p>
                        <button type="button" wire:click="downloadImportTemplate" class="inline-flex items-center gap-1.5 rounded-md border border-blue-100 bg-brand-soft px-2.5 py-1.5 text-[11px] font-bold text-[#0B5CF5] transition-colors hover:bg-blue-100">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            Unduh Template CSV
                        </button>
                    </div>

                    <div class="overflow-x-auto rounded-md border border-slate-200 bg-white">
                        <table class="w-full text-left text-[11px]">
                            <thead class="border-b border-slate-200 bg-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-3 py-2">Kolom</th>
                                    <th class="px-3 py-2">Wajib</th>
                                    <th class="px-3 py-2">Isi</th>
                                    <th class="px-3 py-2">Alias yang Diterima</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-600">
                                <tr>
                                    <td class="whitespace-nowrap px-3 py-2 font-mono font-semibold text-slate-800">category</td>
                                    <td class="whitespace-nowrap px-3 py-2"><span class="rounded bg-rose-50 px-1.5 py-0.5 text-[10px] font-bold text-rose-600">Wajib</span></td>
                                    <td class="px-3 py-2"><span class="font-mono">TWK</span>, <span class="font-mono">TIU</span>, atau <span class="font-mono">TKP</span></td>
                                    <td class="px-3 py-2 font-mono text-slate-500">-</td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap px-3 py-2 font-mono font-semibold text-slate-800">text</td>
                                    <td class="whitespace-nowrap px-3 py-2"><span class="rounded bg-rose-50 px-1.5 py-0.5 text-[10px] font-bold text-rose-600">Wajib</span></td>
                                    <td class="px-3 py-2">Teks pertanyaan (stimulus boleh digabung di depan)</td>
                                    <td class="px-3 py-2 font-mono text-slate-500">question, pertanyaan</td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap px-3 py-2 font-mono font-semibold text-slate-800">a, b, c, d, e</td>
                                    <td class="whitespace-nowrap px-3 py-2"><span class="rounded bg-amber-50 px-1.5 py-0.5 text-[10px] font-bold text-amber-700">Disarankan</span></td>
                                    <td class="px-3 py-2">Teks pilihan jawaban. Boleh kosong, tetapi lengkapi A–E agar soal siap dipakai.</td>
                                    <td class="px-3 py-2 font-mono text-slate-500">option_a, opsi_a, pilihan_a</td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap px-3 py-2 font-mono font-semibold text-slate-800">answer_key</td>
                                    <td class="whitespace-nowrap px-3 py-2"><span class="rounded bg-rose-50 px-1.5 py-0.5 text-[10px] font-bold text-rose-600">Wajib</span></td>
                                    <td class="px-3 py-2">Kunci jawaban: <span class="font-mono">A</span>–<span class="font-mono">E</span>. Jika kosong/tidak valid, otomatis jadi <span class="font-mono">A</span>.</td>
                                    <td class="px-3 py-2 font-mono text-slate-500">answer, kunci, jawaban</td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap px-3 py-2 font-mono font-semibold text-slate-800">score_a, score_b, score_c, score_d, score_e</td>
                                    <td class="whitespace-nowrap px-3 py-2"><span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-500">Opsional</span></td>
                                    <td class="px-3 py-2">Bobot poin opsi A–E (1–5), terutama untuk soal TKP. Kosongkan untuk TWK/TIU.</td>
                                    <td class="px-3 py-2 font-mono text-slate-500">skor_a, poin_a, bobot_a</td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap px-3 py-2 font-mono font-semibold text-slate-800">explanation</td>
                                    <td class="whitespace-nowrap px-3 py-2"><span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-500">Opsional</span></td>
                                    <td class="px-3 py-2">Pembahasan jawaban benar</td>
                                    <td class="px-3 py-2 font-mono text-slate-500">pembahasan</td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap px-3 py-2 font-mono font-semibold text-slate-800">subtopic</td>
                                    <td class="whitespace-nowrap px-3 py-2"><span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-500">Opsional</span></td>
                                    <td class="px-3 py-2">Topik/submateri soal</td>
                                    <td class="px-3 py-2 font-mono text-slate-500">topik</td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap px-3 py-2 font-mono font-semibold text-slate-800">difficulty</td>
                                    <td class="whitespace-nowrap px-3 py-2"><span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-500">Opsional</span></td>
                                    <td class="px-3 py-2"><span class="font-mono">mudah</span>, <span class="font-mono">sedang</span>, <span class="font-mono">sulit</span>, <span class="font-mono">hots</span> (default <span class="font-mono">sedang</span>)</td>
                                    <td class="px-3 py-2 font-mono text-slate-500">kesulitan</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="space-y-1 text-[11px] leading-relaxed text-slate-500">
                        <p>• Baris pertama wajib berisi nama kolom (header); urutan kolom bebas.</p>
                        <p>• Kode soal dibuat otomatis, dan urutan baris dipakai sebagai urutan soal di paket.</p>
                        <p>• Template yang diunduh memakai pemisah <span class="font-semibold text-slate-700">titik koma (;)</span> dan UTF-8 BOM agar langsung rapi dibuka di Excel. Simpan sebagai <span class="font-semibold text-slate-700">CSV UTF-8</span> (di Excel: <em>Save As → CSV UTF-8</em>), maksimal 5 MB.</p>
                        <p>• Baris dengan teks pertanyaan kosong akan dilewati.</p>
                    </div>

                    <details class="rounded-md border border-slate-200 bg-white px-3 py-2">
                        <summary class="cursor-pointer text-[11px] font-semibold text-slate-700">Lihat contoh baris CSV</summary>
                        <pre class="mt-2 overflow-x-auto rounded-md bg-slate-900 p-3 font-mono text-[10px] leading-relaxed text-slate-100">category;text;a;b;c;d;e;score_a;score_b;score_c;score_d;score_e;answer_key;explanation;image
TWK;"Pancasila tercantum pada Pembukaan UUD 1945 alinea ke...";"Pertama";"Kedua";"Ketiga";"Keempat";"Kelima";"";"";"";"";"";D;"Tercantum pada alinea keempat.";""
TIU;"Jika 3x + 6 = 21, nilai x adalah...";"3";"5";"7";"9";"11";"";"";"";"";"";B;"3x = 15, sehingga x = 5.";""
TKP;"Rekan kerja kesulitan menyelesaikan laporan hari ini. Sikap Anda...";"Membiarkan";"Menunggu perintah";"Menawarkan bantuan";"Melaporkan ke atasan";"Mengerjakan sendiri";1;2;5;3;4;C;"Nilai 5 untuk jawaban paling sesuai, turun sampai 1.";""</pre>
                    </details>
                </div>

                <div>
                    <label for="import_file" class="mb-1 block text-xs font-semibold text-slate-700">File CSV</label>
                    <input id="import_file" type="file" wire:model="importFile" accept=".csv,.txt,text/csv" class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-brand-soft file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#0B5CF5] hover:file:bg-blue-100" />
                    @error('importFile') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    <div wire:loading wire:target="importFile" class="mt-1 text-[11px] text-slate-500">Mengunggah file...</div>
                </div>

                <div class="flex flex-col-reverse gap-2.5 border-t border-slate-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                    <button type="button" wire:click="downloadImportTemplate" class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                        Unduh Template
                    </button>
                    <div class="flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
                        <button type="button" wire:click="closeImportModal" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition-colors hover:bg-slate-100">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="importQuestions,importFile" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0B5CF5] px-5 py-2 text-xs font-bold text-white shadow-md transition-all hover:bg-[#062F9C] disabled:opacity-60">
                            <span wire:loading.remove wire:target="importQuestions">Proses Import</span>
                            <span wire:loading wire:target="importQuestions">Memproses...</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endif
