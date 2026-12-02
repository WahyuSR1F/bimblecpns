<x-layouts.app>
    <!-- BREADCRUMBS -->
    <nav class="flex items-center gap-2 text-[12px] text-on-surface-variant">
        <a href="{{ route('dashboard') }}" wire:navigate class="font-semibold transition-colors hover:text-primary">ASNVERSE</a>
        <span class="text-border-subtle">/</span>
        <span>Manajemen Tryout</span>
        <span class="text-border-subtle">/</span>
        <span class="font-bold text-primary">Bank Soal &amp; Pembahasan</span>
    </nav>

    <!-- PAGE HEADER -->
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Bank Soal &amp; Pembahasan CAT SKD</h1>
                <span class="rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-0.5 text-[11px] font-semibold text-primary">KepmenPAN-RB 651/2023</span>
            </div>
            <p class="mt-1 max-w-3xl text-[13px] text-on-surface-variant">
                Kelola repositori 5.200 butir soal berbobot standar CAT BKN dengan validasi rujukan hukum dan rubrik skoring TKP bertingkat.
            </p>
        </div>
        <div class="flex shrink-0 items-center gap-2.5">
            <button class="inline-flex h-10 items-center gap-2 rounded-lg border border-border-subtle bg-white px-3.5 text-[13px] font-semibold text-on-surface shadow-sm transition-colors hover:bg-surface" type="button">
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant">file_download</span>
                <span>Ekspor Soal (CSV/PDF)</span>
            </button>
            <button class="inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-4 text-[13px] font-semibold text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                <span class="material-symbols-outlined text-[19px]">add_circle</span>
                <span>+ Tambah Butir Soal Baru</span>
            </button>
        </div>
    </div>

    <!-- KPI CARDS -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex items-center justify-between rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div>
                <span class="block text-[11px] font-semibold tracking-wider text-on-surface-variant uppercase">Total Soal</span>
                <span class="mt-1 block text-[19px] leading-none font-bold text-on-surface tabular-nums">5.200</span>
                <span class="mt-1 flex items-center gap-1 text-[12px] font-semibold text-pass-green">
                    <span class="material-symbols-outlined text-[14px]">trending_up</span> +80 butir mgg ini
                </span>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-border-subtle bg-primary-light text-primary">
                <span class="material-symbols-outlined text-[22px]">inventory_2</span>
            </div>
        </div>

        <div class="flex flex-col justify-between rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold tracking-wider text-on-surface-variant uppercase">Distribusi Kategori</span>
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant/70">pie_chart</span>
            </div>
            <div class="mt-2 space-y-1.5">
                <div class="flex items-center justify-between text-[12px]">
                    <span class="flex items-center gap-1.5 text-on-surface-variant"><span class="h-2 w-2 rounded-full bg-pass-green"></span>TWK: 1.600</span>
                    <span class="font-bold text-on-surface">30.7%</span>
                </div>
                <div class="flex items-center justify-between text-[12px]">
                    <span class="flex items-center gap-1.5 text-on-surface-variant"><span class="h-2 w-2 rounded-full bg-tiu-blue"></span>TIU: 1.800</span>
                    <span class="font-bold text-on-surface">34.6%</span>
                </div>
                <div class="flex items-center justify-between text-[12px]">
                    <span class="flex items-center gap-1.5 text-on-surface-variant"><span class="h-2 w-2 rounded-full bg-status-ragu"></span>TKP: 1.800</span>
                    <span class="font-bold text-on-surface">34.6%</span>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div>
                <span class="block text-[11px] font-semibold tracking-wider text-on-surface-variant uppercase">Standar HOTS (MenPAN)</span>
                <span class="mt-1 block text-[19px] leading-none font-bold text-on-surface tabular-nums">1.420 Butir</span>
                <span class="mt-1 block text-[12px] font-medium text-on-surface-variant">27.3% dari total soal</span>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-tiu-blue/20 bg-tiu-blue/10 text-tiu-blue">
                <span class="material-symbols-outlined text-[22px]">psychology</span>
            </div>
        </div>

        <div class="flex items-center justify-between rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div>
                <span class="block text-[11px] font-semibold tracking-wider text-on-surface-variant uppercase">Status Validasi</span>
                <span class="mt-1 block text-[19px] leading-none font-bold text-fail-red tabular-nums">14 Butir</span>
                <span class="mt-1 inline-flex items-center gap-1 rounded-full bg-fail-red/10 px-2 py-0.5 text-[11px] font-semibold text-fail-red">Butuh Review Tim Ahli</span>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-fail-red/20 bg-fail-red/10 text-fail-red">
                <span class="material-symbols-outlined text-[22px]">error</span>
            </div>
        </div>
    </div>

    <!-- FILTER TABS & TOOLBAR -->
    <div class="space-y-3.5 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
        <div class="flex items-center gap-2 overflow-x-auto border-b border-border-subtle/60 pb-2">
            <button class="inline-flex items-center gap-1.5 rounded-lg bg-primary px-3.5 py-1.5 text-[12px] font-semibold whitespace-nowrap text-white shadow-sm" type="button">
                <span>Semua Kategori</span>
                <span class="rounded-full bg-white/20 px-1.5 py-0.5 text-[11px]">5.200</span>
            </button>
            <button class="inline-flex items-center gap-1.5 rounded-lg px-3.5 py-1.5 text-[12px] font-semibold whitespace-nowrap text-on-surface-variant transition-colors hover:bg-surface" type="button">
                <span>TWK Nasionalisme</span>
                <span class="rounded bg-surface-subtle px-1.5 py-0.5 text-[11px] text-on-surface-variant">1.600</span>
            </button>
            <button class="inline-flex items-center gap-1.5 rounded-lg px-3.5 py-1.5 text-[12px] font-semibold whitespace-nowrap text-on-surface-variant transition-colors hover:bg-surface" type="button">
                <span>TIU Penalaran &amp; Numerik</span>
                <span class="rounded bg-surface-subtle px-1.5 py-0.5 text-[11px] text-on-surface-variant">1.800</span>
            </button>
            <button class="inline-flex items-center gap-1.5 rounded-lg px-3.5 py-1.5 text-[12px] font-semibold whitespace-nowrap text-on-surface-variant transition-colors hover:bg-surface" type="button">
                <span>TKP Pelayanan Publik</span>
                <span class="rounded bg-surface-subtle px-1.5 py-0.5 text-[11px] text-on-surface-variant">1.800</span>
            </button>
            <div class="mx-1 h-4 w-px bg-border-subtle"></div>
            <button class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-[12px] font-medium whitespace-nowrap text-on-surface-variant transition-colors hover:bg-surface" type="button">
                <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span> Paket A
            </button>
            <button class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-[12px] font-medium whitespace-nowrap text-on-surface-variant transition-colors hover:bg-surface" type="button">
                <span class="h-1.5 w-1.5 rounded-full bg-status-ragu"></span> Paket B
            </button>
            <button class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-[12px] font-medium whitespace-nowrap text-on-surface-variant transition-colors hover:bg-surface" type="button">
                <span class="h-1.5 w-1.5 rounded-full bg-on-surface-variant/40"></span> Paket C
            </button>
        </div>

        <div class="grid grid-cols-1 items-center gap-3 md:grid-cols-12">
            <div class="relative md:col-span-5">
                <span class="material-symbols-outlined absolute top-1/2 left-3 -translate-y-1/2 text-[18px] text-on-surface-variant/70">search</span>
                <input class="h-9 w-full rounded-lg border border-border-subtle bg-surface pr-3 pl-9 text-[12px] text-on-surface transition-all placeholder:text-on-surface-variant/60 focus:border-primary focus:bg-white focus:ring-1 focus:ring-primary focus:outline-none" placeholder="Cari kisi-kisi, ID butir, atau penggalan teks soal..." type="text">
            </div>
            <div class="md:col-span-2">
                <select class="h-9 w-full rounded-lg border border-border-subtle bg-surface px-2.5 text-[12px] text-on-surface transition-colors focus:border-primary focus:bg-white focus:outline-none">
                    <option selected>Pilih Paket Soal (Semua)</option>
                    <option>Paket A (Simulasi Mandiri 01)</option>
                    <option>Paket B (Tryout Akbar #12)</option>
                    <option>Paket C (Drill HOTS 2025)</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <select class="h-9 w-full rounded-lg border border-border-subtle bg-surface px-2.5 text-[12px] text-on-surface transition-colors focus:border-primary focus:bg-white focus:outline-none">
                    <option selected>Tingkat: Semua (HOTS &amp; Reguler)</option>
                    <option>HOTS Tinggi (C4-C6)</option>
                    <option>Reguler Sedang (C3)</option>
                    <option>Reguler Mudah (C1-C2)</option>
                </select>
            </div>
            <div class="flex items-center gap-2 md:col-span-3">
                <select class="h-9 w-full rounded-lg border border-border-subtle bg-surface px-2.5 text-[12px] text-on-surface transition-colors focus:border-primary focus:bg-white focus:outline-none">
                    <option selected>Urutkan: Terakhir Diperbarui</option>
                    <option>Akurasi Terendah (Tersulit)</option>
                    <option>Akurasi Tertinggi (Termudah)</option>
                    <option>Nomor Urut Kisi-kisi</option>
                </select>
                <button class="rounded-lg border border-border-subtle p-2 text-on-surface-variant transition-colors hover:bg-surface" title="Reset Filter" type="button">
                    <span class="material-symbols-outlined text-[18px]">restart_alt</span>
                </button>
            </div>
        </div>
    </div>

    <!-- WORKSPACE: TABLE + PREVIEW -->
    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
        <!-- TABLE PANEL -->
        <div class="flex flex-col overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm lg:col-span-7">
            <div class="flex items-center justify-between border-b border-border-subtle bg-surface-subtle px-5 py-3">
                <div class="flex items-center gap-2.5">
                    <input class="h-4 w-4 cursor-pointer rounded border-border-subtle accent-primary" type="checkbox">
                    <span class="text-[11px] font-bold tracking-wider text-on-surface uppercase">Daftar Repositori Soal</span>
                </div>
                <div class="flex items-center gap-2 text-[12px]">
                    <span class="text-on-surface-variant">Aksi Massal:</span>
                    <button class="rounded border border-border-subtle bg-white px-2 py-1 text-[11px] font-semibold text-on-surface transition-colors hover:bg-surface" type="button">Alokasi Paket</button>
                    <button class="rounded border border-border-subtle bg-white px-2 py-1 text-[11px] font-semibold text-on-surface transition-colors hover:bg-surface" type="button">Ekspor Terpilih</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-[12px]">
                    <thead class="border-b border-border-subtle bg-surface-subtle/80 text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">
                        <tr>
                            <th class="w-10 px-3.5 py-3 text-center"></th>
                            <th class="px-3 py-3">Kode &amp; Teks Butir Soal</th>
                            <th class="px-3 py-3 whitespace-nowrap">Modul / Kisi-kisi</th>
                            <th class="px-3 py-3 whitespace-nowrap">Kunci &amp; Bobot</th>
                            <th class="px-3 py-3 whitespace-nowrap">Statistik CAT</th>
                            <th class="px-3.5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle/70 text-on-surface">
                        <!-- Row 1 -->
                        <tr class="group cursor-pointer transition-colors hover:bg-surface-subtle/70">
                            <td class="px-3.5 py-3 text-center align-top">
                                <input class="mt-0.5 h-4 w-4 cursor-pointer rounded border-border-subtle accent-primary" type="checkbox">
                            </td>
                            <td class="max-w-xs px-3 py-3 align-top">
                                <div class="mb-1 flex flex-wrap items-center gap-1.5">
                                    <span class="rounded border border-pass-green/20 bg-pass-green/10 px-2 py-0.5 text-[10px] font-bold text-pass-green">TWK-HOTS-084</span>
                                    <span class="rounded border border-status-ragu/20 bg-status-ragu/10 px-1.5 py-0.5 text-[10px] font-bold text-secondary">HOTS</span>
                                    <span class="rounded bg-surface-subtle px-1.5 py-0.5 text-[10px] text-on-surface-variant">Paket A</span>
                                </div>
                                <p class="line-clamp-2 text-[12px] leading-relaxed font-medium text-on-surface">
                                    Pengamalan Sila ke-2 Pancasila dalam Netralitas ASN era Transformasi Digital saat menghadapi instruksi politis pimpinan daerah...
                                </p>
                                <span class="mt-1 block text-[11px] text-on-surface-variant/70">Pembuat: Dr. Haryo Prabowo • Rev: 3 hari lalu</span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <span class="inline-block rounded bg-pass-green/10 px-2 py-0.5 text-[11px] font-semibold text-pass-green">TWK</span>
                                <span class="mt-1 block text-[11px] font-medium text-on-surface-variant">Bela Negara</span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <div class="flex items-baseline gap-1.5">
                                    <span class="text-[14px] font-bold text-primary">D</span>
                                    <span class="text-[11px] font-medium text-on-surface-variant/70">Bobot: 5</span>
                                </div>
                                <span class="block text-[10px] font-medium text-pass-green">Standar BKN</span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <span class="block text-[12px] font-semibold text-on-surface">18 Tryout</span>
                                <span class="mt-0.5 block text-[11px] text-on-surface-variant">Akurasi: <strong class="text-pass-green">64.2%</strong></span>
                            </td>
                            <td class="px-3.5 py-3 text-right align-top whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <button aria-label="Lihat Detail" class="rounded p-1 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Lihat" type="button">
                                        <span class="material-symbols-outlined text-[17px]">visibility</span>
                                    </button>
                                    <button aria-label="Edit Soal" class="rounded p-1 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Edit" type="button">
                                        <span class="material-symbols-outlined text-[17px]">edit</span>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Row 2 (aktif dipratinjau) -->
                        <tr class="group cursor-pointer border-l-4 border-l-primary bg-primary-light/60 transition-colors">
                            <td class="px-3.5 py-3 text-center align-top">
                                <input checked class="mt-0.5 h-4 w-4 cursor-pointer rounded border-border-subtle accent-primary" type="checkbox">
                            </td>
                            <td class="max-w-xs px-3 py-3 align-top">
                                <div class="mb-1 flex flex-wrap items-center gap-1.5">
                                    <span class="rounded bg-primary px-2 py-0.5 text-[10px] font-bold text-white">TIU-LOG-112</span>
                                    <span class="rounded border border-tiu-blue/20 bg-tiu-blue/10 px-1.5 py-0.5 text-[10px] font-bold text-tiu-blue">Sedang</span>
                                    <span class="rounded bg-primary-light px-1.5 py-0.5 text-[10px] font-semibold text-primary">Paket A #32</span>
                                </div>
                                <p class="line-clamp-2 text-[12px] leading-relaxed font-bold text-on-surface">
                                    Silogisme Urutan Antrean CASN: Enam calon abdi negara (A, B, C, D, E, F) mengantre verifikasi berkas SKD dengan kriteria bersyarat...
                                </p>
                                <span class="mt-1 block text-[11px] font-medium text-primary">Rasionalisasi matriks posisi 6 variabel • Sedang Dipratinjau</span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <span class="inline-block rounded bg-tiu-blue/10 px-2 py-0.5 text-[11px] font-semibold text-tiu-blue">TIU</span>
                                <span class="mt-1 block text-[11px] font-medium text-on-surface-variant">Penalaran Logis</span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <div class="flex items-baseline gap-1.5">
                                    <span class="text-[14px] font-bold text-primary">A</span>
                                    <span class="text-[11px] font-medium text-on-surface-variant/70">Bobot: 5</span>
                                </div>
                                <span class="block text-[10px] font-medium text-pass-green">Kunci Benar</span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <span class="block text-[12px] font-semibold text-on-surface">24 Tryout</span>
                                <span class="mt-0.5 block text-[11px] text-on-surface-variant">Akurasi: <strong class="text-secondary">58.4%</strong></span>
                            </td>
                            <td class="px-3.5 py-3 text-right align-top whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <button aria-label="Lihat Detail" class="rounded bg-primary p-1 text-white shadow-sm" title="Sedang Aktif" type="button">
                                        <span class="material-symbols-outlined text-[17px]">visibility</span>
                                    </button>
                                    <button aria-label="Edit Soal" class="rounded p-1 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Edit" type="button">
                                        <span class="material-symbols-outlined text-[17px]">edit</span>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Row 3 -->
                        <tr class="group cursor-pointer transition-colors hover:bg-surface-subtle/70">
                            <td class="px-3.5 py-3 text-center align-top">
                                <input class="mt-0.5 h-4 w-4 cursor-pointer rounded border-border-subtle accent-primary" type="checkbox">
                            </td>
                            <td class="max-w-xs px-3 py-3 align-top">
                                <div class="mb-1 flex flex-wrap items-center gap-1.5">
                                    <span class="rounded border border-status-ragu/20 bg-status-ragu/10 px-2 py-0.5 text-[10px] font-bold text-secondary">TKP-PEL-204</span>
                                    <span class="rounded bg-status-ragu/15 px-1.5 py-0.5 text-[10px] font-bold text-secondary">Likert 1-5</span>
                                    <span class="rounded bg-surface-subtle px-1.5 py-0.5 text-[10px] text-on-surface-variant">Paket A</span>
                                </div>
                                <p class="line-clamp-2 text-[12px] leading-relaxed font-medium text-on-surface">
                                    Skenario Dilema Pelayanan Publik: Atasan langsung meminta dispensasi verifikasi berkas keluarga saat loket padat pengunjung antrean nomor...
                                </p>
                                <span class="mt-1 block text-[11px] text-on-surface-variant/70">Gradasi Nilai: 1 s.d. 5 (Skala Likert Resmi CAT)</span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <span class="inline-block rounded bg-status-ragu/10 px-2 py-0.5 text-[11px] font-semibold text-secondary">TKP</span>
                                <span class="mt-1 block text-[11px] font-medium text-on-surface-variant">Jejaring Kerja</span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <span class="block text-[14px] font-bold text-secondary">1 - 5</span>
                                <span class="block text-[10px] text-on-surface-variant">Opsi Terbaik: C (5)</span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <span class="block text-[12px] font-semibold text-on-surface">12 Tryout</span>
                                <span class="mt-0.5 block text-[11px] text-on-surface-variant">Rerata: <strong class="text-primary">4.21 / 5</strong></span>
                            </td>
                            <td class="px-3.5 py-3 text-right align-top whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <button aria-label="Lihat Detail" class="rounded p-1 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Lihat" type="button">
                                        <span class="material-symbols-outlined text-[17px]">visibility</span>
                                    </button>
                                    <button aria-label="Edit Soal" class="rounded p-1 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Edit" type="button">
                                        <span class="material-symbols-outlined text-[17px]">edit</span>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Row 4 -->
                        <tr class="group cursor-pointer transition-colors hover:bg-surface-subtle/70">
                            <td class="px-3.5 py-3 text-center align-top">
                                <input class="mt-0.5 h-4 w-4 cursor-pointer rounded border-border-subtle accent-primary" type="checkbox">
                            </td>
                            <td class="max-w-xs px-3 py-3 align-top">
                                <div class="mb-1 flex flex-wrap items-center gap-1.5">
                                    <span class="rounded border border-tiu-blue/20 bg-tiu-blue/10 px-2 py-0.5 text-[10px] font-bold text-tiu-blue">TIU-NUM-093</span>
                                    <span class="rounded bg-surface-subtle px-1.5 py-0.5 text-[10px] font-semibold text-on-surface-variant">Sedang</span>
                                    <span class="rounded bg-surface-subtle px-1.5 py-0.5 text-[10px] text-on-surface-variant">Paket B</span>
                                </div>
                                <p class="line-clamp-2 text-[12px] leading-relaxed font-medium text-on-surface">
                                    Deret Aritmetika Bertingkat &amp; Perbandingan Kuantitatif Jam Kerja ASN: Efisiensi beban berkas digital pada 3 deputi kementerian...
                                </p>
                                <span class="mt-1 block text-[11px] text-on-surface-variant/70">Trik Eliminasi Opsi Cepat (&lt; 25 dtk)</span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <span class="inline-block rounded bg-tiu-blue/10 px-2 py-0.5 text-[11px] font-semibold text-tiu-blue">TIU</span>
                                <span class="mt-1 block text-[11px] font-medium text-on-surface-variant">Numerik</span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <div class="flex items-baseline gap-1.5">
                                    <span class="text-[14px] font-bold text-primary">C</span>
                                    <span class="text-[11px] font-medium text-on-surface-variant/70">Bobot: 5</span>
                                </div>
                                <span class="block text-[10px] font-medium text-pass-green">Standar BKN</span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <span class="block text-[12px] font-semibold text-on-surface">15 Tryout</span>
                                <span class="mt-0.5 block text-[11px] text-on-surface-variant">Akurasi: <strong class="text-pass-green">71.0%</strong></span>
                            </td>
                            <td class="px-3.5 py-3 text-right align-top whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <button aria-label="Lihat Detail" class="rounded p-1 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Lihat" type="button">
                                        <span class="material-symbols-outlined text-[17px]">visibility</span>
                                    </button>
                                    <button aria-label="Edit Soal" class="rounded p-1 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Edit" type="button">
                                        <span class="material-symbols-outlined text-[17px]">edit</span>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Row 5 (perlu review) -->
                        <tr class="group cursor-pointer bg-fail-red/5 transition-colors hover:bg-fail-red/10">
                            <td class="px-3.5 py-3 text-center align-top">
                                <input class="mt-0.5 h-4 w-4 cursor-pointer rounded border-border-subtle accent-primary" type="checkbox">
                            </td>
                            <td class="max-w-xs px-3 py-3 align-top">
                                <div class="mb-1 flex flex-wrap items-center gap-1.5">
                                    <span class="rounded border border-pass-green/20 bg-pass-green/10 px-2 py-0.5 text-[10px] font-bold text-pass-green">TWK-SEJ-041</span>
                                    <span class="rounded bg-fail-red/10 px-1.5 py-0.5 text-[10px] font-bold text-fail-red">Perlu Review</span>
                                    <span class="rounded bg-surface-subtle px-1.5 py-0.5 text-[10px] text-on-surface-variant">Master Pool</span>
                                </div>
                                <p class="line-clamp-2 text-[12px] leading-relaxed font-medium text-on-surface">
                                    Sejarah Pergerakan Nasional: Makna Kongres Pemuda II dan implementasi butir ikrar dalam penguatan kohesi sosial kebangsaan...
                                </p>
                                <span class="mt-1 block text-[11px] font-medium text-fail-red">Komplain kunci ganda dari peserta (3 tiket)</span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <span class="inline-block rounded bg-pass-green/10 px-2 py-0.5 text-[11px] font-semibold text-pass-green">TWK</span>
                                <span class="mt-1 block text-[11px] font-medium text-on-surface-variant">Nasionalisme</span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <div class="flex items-baseline gap-1.5">
                                    <span class="text-[14px] font-bold text-fail-red">B ?</span>
                                    <span class="text-[11px] font-medium text-on-surface-variant/70">Bobot: 5</span>
                                </div>
                                <span class="block text-[10px] font-medium text-fail-red">Ditinjau Ahli</span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <span class="block text-[12px] font-semibold text-on-surface">32 Tryout</span>
                                <span class="mt-0.5 block text-[11px] text-on-surface-variant">Akurasi: <strong class="text-fail-red">39.1%</strong></span>
                            </td>
                            <td class="px-3.5 py-3 text-right align-top whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <button class="rounded bg-fail-red px-2 py-0.5 text-[11px] font-semibold text-white transition-colors hover:bg-fail-red/90" type="button">Review</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-auto flex flex-col items-center justify-between gap-3 border-t border-border-subtle bg-surface-subtle p-3.5 text-[12px] text-on-surface-variant sm:flex-row">
                <div class="flex items-center gap-2">
                    <span>Menampilkan <strong class="text-on-surface">1 - 5</strong> dari <strong class="text-on-surface">5.200</strong> butir soal</span>
                    <span class="text-border-subtle">|</span>
                    <span>Per halaman:</span>
                    <select class="h-7 rounded border border-border-subtle bg-white px-2 text-[12px] text-on-surface focus:outline-none">
                        <option selected>10</option>
                        <option>25</option>
                        <option>50</option>
                        <option>100</option>
                    </select>
                </div>
                <div class="flex items-center gap-1">
                    <button class="flex h-7 w-7 cursor-not-allowed items-center justify-center rounded border border-border-subtle bg-white text-on-surface-variant/40" disabled type="button">
                        <span class="material-symbols-outlined text-[16px]">chevron_left</span>
                    </button>
                    <button class="h-7 w-7 rounded bg-primary text-[12px] font-bold text-white" type="button">1</button>
                    <button class="h-7 w-7 rounded border border-border-subtle bg-white text-[12px] font-medium text-on-surface transition-colors hover:bg-surface" type="button">2</button>
                    <button class="h-7 w-7 rounded border border-border-subtle bg-white text-[12px] font-medium text-on-surface transition-colors hover:bg-surface" type="button">3</button>
                    <span class="px-1 text-on-surface-variant/70">...</span>
                    <button class="h-7 w-7 rounded border border-border-subtle bg-white text-[12px] font-medium text-on-surface transition-colors hover:bg-surface" type="button">520</button>
                    <button class="flex h-7 w-7 items-center justify-center rounded border border-border-subtle bg-white text-on-surface-variant transition-colors hover:bg-surface" type="button">
                        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- PREVIEW PANEL -->
        <div class="sticky top-20 flex flex-col overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm lg:col-span-5">
            <div class="flex items-start justify-between bg-primary p-4 text-white">
                <div>
                    <div class="mb-1.5 flex flex-wrap items-center gap-2">
                        <span class="rounded bg-white/20 px-2 py-0.5 text-[10px] font-bold tracking-wide text-white">ID: #TIU-LOG-112</span>
                        <span class="flex items-center gap-1 rounded bg-status-ragu px-2 py-0.5 text-[10px] font-bold text-on-surface">
                            <span class="material-symbols-outlined text-[12px]">inventory_2</span> Terdaftar di: Paket A (#32)
                        </span>
                    </div>
                    <h2 class="text-[15px] font-bold tracking-tight text-white">Detail &amp; Simulasi Pembahasan</h2>
                    <p class="mt-0.5 text-[12px] text-white/80">Penalaran Logis Analitis (Kisi-kisi Resmi MenPAN-RB No. 651)</p>
                </div>
                <div class="flex items-center gap-1">
                    <button class="rounded p-1 text-white/80 transition-colors hover:bg-white/10 hover:text-white" title="Buka di tab baru" type="button">
                        <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                    </button>
                    <button class="rounded p-1 text-white/80 transition-colors hover:bg-white/10 hover:text-white" title="Tutup pratinjau" type="button">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            </div>

            <div class="max-h-[calc(100vh-14rem)] space-y-4 overflow-y-auto p-5">
                <!-- Teks pertanyaan -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-[12px]">
                        <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Teks Pertanyaan CAT</span>
                        <span class="inline-flex items-center gap-1 rounded-full border border-pass-green/20 bg-pass-green/10 px-2 py-0.5 text-[11px] font-semibold text-primary">
                            <span class="material-symbols-outlined text-[13px]">timer</span> Waktu Target: 50 Detik
                        </span>
                    </div>
                    <div class="space-y-2 rounded-xl border border-border-subtle bg-surface p-4 text-[12px] leading-relaxed text-on-surface">
                        <p>Enam orang calon abdi negara, yaitu <strong>A, B, C, D, E, dan F</strong>, sedang mengantre di meja verifikasi berkas fisik CAT BKN. Kondisi antrean adalah sebagai berikut:</p>
                        <ul class="list-disc space-y-1 pl-4 text-on-surface-variant">
                            <li>B mengantre tepat di belakang A.</li>
                            <li>D tidak boleh berada di urutan pertama ataupun terakhir.</li>
                            <li>E mengantre tepat di depan F.</li>
                            <li>C mengantre pada urutan ketiga dari depan.</li>
                        </ul>
                        <p class="border-t border-border-subtle pt-1 font-bold text-on-surface">
                            Jika E mengantre pada posisi pertama, siapakah yang berada pada urutan tepat di belakang C?
                        </p>
                    </div>
                </div>

                <!-- Opsi jawaban -->
                <div class="space-y-2">
                    <span class="block text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Opsi Pilihan Ganda &amp; Bobot CAT</span>

                    <div class="flex items-start justify-between gap-3 rounded-lg border-2 border-primary bg-primary-light/60 p-3 shadow-sm">
                        <div class="flex items-start gap-2.5">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded bg-primary text-[12px] font-bold text-white">A</span>
                            <div>
                                <p class="text-[12px] font-bold text-on-surface">D (Calon D)</p>
                                <p class="mt-0.5 text-[11px] font-medium text-primary">Posisi: Urutan ke-4 dalam matriks urutan antrean</p>
                            </div>
                        </div>
                        <div class="shrink-0 text-right">
                            <span class="rounded bg-primary px-2 py-0.5 text-[10px] font-bold text-white uppercase">Kunci Benar</span>
                            <span class="mt-0.5 block text-[12px] font-bold text-primary">+5 Poin BKN</span>
                        </div>
                    </div>

                    <div class="flex items-start justify-between gap-3 rounded-lg border border-border-subtle bg-white p-2.5 transition-colors hover:bg-surface">
                        <div class="flex items-start gap-2.5">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded bg-surface-subtle text-[12px] font-bold text-on-surface-variant">B</span>
                            <div>
                                <p class="text-[12px] font-medium text-on-surface">A (Calon A)</p>
                                <p class="mt-0.5 text-[11px] font-medium text-fail-red">Pengecoh utama: Terjebak syarat A di depan B</p>
                            </div>
                        </div>
                        <div class="shrink-0 text-right">
                            <span class="block text-[10px] font-bold text-fail-red">28.2% Peserta Terkecoh</span>
                            <span class="block text-[12px] text-on-surface-variant/70">0 Poin</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 rounded-lg border border-border-subtle bg-white p-2.5 transition-colors hover:bg-surface">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded bg-surface-subtle text-[12px] font-bold text-on-surface-variant">C</span>
                            <p class="text-[12px] font-medium text-on-surface">B (Calon B)</p>
                        </div>
                        <span class="text-[12px] text-on-surface-variant/70">0 Poin</span>
                    </div>

                    <div class="flex items-center justify-between gap-3 rounded-lg border border-border-subtle bg-white p-2.5 transition-colors hover:bg-surface">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded bg-surface-subtle text-[12px] font-bold text-on-surface-variant">D</span>
                            <p class="text-[12px] font-medium text-on-surface">F (Calon F)</p>
                        </div>
                        <span class="text-[12px] text-on-surface-variant/70">0 Poin</span>
                    </div>

                    <div class="flex items-center justify-between gap-3 rounded-lg border border-border-subtle bg-white p-2.5 transition-colors hover:bg-surface">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded bg-surface-subtle text-[12px] font-bold text-on-surface-variant">E</span>
                            <p class="text-[12px] font-medium text-on-surface">Informasi tidak cukup untuk ditentukan</p>
                        </div>
                        <span class="text-[12px] text-on-surface-variant/70">0 Poin</span>
                    </div>
                </div>

                <!-- Rasionalisasi -->
                <div class="space-y-3 rounded-xl border border-border-subtle bg-surface p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1.5 text-[12px] font-bold text-primary">
                            <span class="material-symbols-outlined text-[17px]">lightbulb</span>
                            <span>Dasar Hukum &amp; Logika Analisis Resmi</span>
                        </div>
                        <span class="rounded border border-border-subtle bg-white px-2 py-0.5 text-[10px] font-bold text-on-surface-variant">Matriks Posisi</span>
                    </div>
                    <div class="space-y-1.5 text-[12px] leading-relaxed text-on-surface">
                        <p>1. Posisi pasti: <strong>1 = E</strong>, sehingga otomatis <strong>2 = F</strong> (karena E tepat di depan F).</p>
                        <p>2. Diketahui <strong>Urutan 3 = C</strong>.</p>
                        <p>3. Sisa slot urutan antrean adalah: <strong>[4], [5], [6]</strong> untuk kandidat <strong>A, B, dan D</strong>.</p>
                        <p>4. Diketahui <em>B tepat di belakang A</em> (blok <code>[A, B]</code> harus berurutan). Sementara <em>D tidak boleh di urutan 6</em>.</p>
                        <p>5. Maka susunan wajib: <strong>Posisi 4 = D</strong>, <strong>Posisi 5 = A</strong>, dan <strong>Posisi 6 = B</strong>.</p>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border border-border-subtle bg-white p-2 text-[12px]">
                        <span class="text-[11px] font-semibold text-on-surface-variant">Matriks Final:</span>
                        <span class="font-mono text-[12px] font-bold text-primary">1:E → 2:F → 3:C → 4:D → 5:A → 6:B</span>
                    </div>
                    <div class="flex items-start gap-2 rounded-lg border border-status-ragu/30 bg-status-ragu/10 p-3 text-secondary">
                        <span class="material-symbols-outlined mt-0.5 shrink-0 text-[18px] text-status-ragu">bolt</span>
                        <div>
                            <span class="block text-[12px] font-bold">Trik Cepat 20 Detik (Sesi Ujian Real CAT):</span>
                            <p class="mt-0.5 text-[11px] leading-relaxed text-on-surface-variant">
                                Coret E, F, C. Sisa slot [4, 5, 6]. Karena pasangan (A-B) butuh 2 slot berurutan dan D dilarang di akhir (6), maka posisi 4 mutlak milik D!
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-auto flex items-center justify-between gap-2 border-t border-border-subtle bg-surface-subtle p-3.5">
                <button class="inline-flex items-center gap-1 rounded-lg border border-border-subtle bg-white px-3 py-1.5 text-[12px] font-semibold text-fail-red transition-colors hover:bg-fail-red/5" type="button">
                    <span class="material-symbols-outlined text-[16px]">archive</span>
                    <span>Arsipkan</span>
                </button>
                <div class="flex items-center gap-2">
                    <button class="inline-flex items-center gap-1 rounded-lg border border-border-subtle bg-white px-3 py-1.5 text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface" type="button">
                        <span class="material-symbols-outlined text-[16px]">content_copy</span>
                        <span>Duplikasi</span>
                    </button>
                    <button class="inline-flex items-center gap-1.5 rounded-lg bg-primary px-3.5 py-1.5 text-[12px] font-semibold text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                        <span class="material-symbols-outlined text-[16px]">edit_document</span>
                        <span>Edit Soal Lengkap</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER BANNER -->
    <div class="flex flex-col items-center justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm md:flex-row">
        <div class="flex items-center gap-3">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-pass-green/10 text-primary">
                <span class="material-symbols-outlined text-[20px]">verified_user</span>
            </div>
            <div>
                <span class="block text-[12px] font-bold text-on-surface">Integritas Standar Ujian CAT BKN Terkunci</span>
                <p class="text-[12px] text-on-surface-variant">Soal yang sedang berstatus 'Dipakai di Tryout Aktif' tidak dapat dihapus secara permanen untuk menjaga validitas skor peserta.</p>
            </div>
        </div>
        <div class="shrink-0">
            <a href="#" class="inline-flex items-center gap-1 text-[12px] font-bold text-primary hover:underline">
                <span>Panduan Format Soal HOTS BKN</span>
                <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
            </a>
        </div>
    </div>
</x-layouts.app>
