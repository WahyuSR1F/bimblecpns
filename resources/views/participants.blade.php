<x-layouts.app>
    <!-- PAGE HEADER -->
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <nav aria-label="Breadcrumb" class="mb-1.5 flex min-w-0 items-center gap-2 text-[12px] font-medium text-on-surface-variant">
                <a href="{{ route('dashboard') }}" wire:navigate class="font-semibold transition-colors hover:text-primary">ASNVERSE</a>
                <span class="text-border-subtle">/</span>
                <span>Pengguna</span>
                <span class="text-border-subtle">/</span>
                <span class="font-bold text-primary">Data Peserta &amp; Member</span>
            </nav>
            <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Manajemen Peserta &amp; Langganan</h1>
            <p class="mt-1 text-[12px] text-on-surface-variant">
                Kelola data 4.820 anggota aktif, aktivasi paket bimbingan belajar, dan histori skor tryout CAT nasional.
            </p>
        </div>
        <div class="flex shrink-0 items-center gap-2.5 self-start sm:self-auto">
            <button class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-border-subtle bg-white px-3.5 text-[13px] font-medium text-on-surface shadow-sm transition-colors hover:bg-surface" type="button">
                <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant">download</span>
                <span>Ekspor Data Peserta (CSV)</span>
            </button>
            <button class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-primary px-3.5 text-[13px] font-medium text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                <span class="material-symbols-outlined text-[18px] leading-none">person_add</span>
                <span>+ Tambah Anggota Manual</span>
            </button>
        </div>
    </div>

    <!-- KPI BENTO -->
    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
        <div class="flex flex-col justify-between overflow-hidden rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="block text-[12px] font-semibold tracking-wider text-on-surface-variant uppercase">Total Member Terdaftar</span>
                    <div class="mt-2 flex flex-wrap items-baseline gap-2">
                        <span class="text-[20px] leading-none font-bold tracking-tight text-on-surface tabular-nums">4.820</span>
                        <span class="inline-flex items-center gap-0.5 text-[12px] font-semibold text-pass-green">
                            <span class="material-symbols-outlined text-[15px]">trending_up</span> +12.4% bln ini
                        </span>
                    </div>
                </div>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[20px] leading-none">badge</span>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between rounded-lg border border-border-subtle/60 bg-surface-subtle px-3 py-2 text-[12px]">
                <div class="flex items-center gap-1.5">
                    <span class="h-2 w-2 rounded-full bg-status-ragu"></span>
                    <span class="text-on-surface-variant">Gold: <strong class="font-semibold text-on-surface tabular-nums">2.140</strong></span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="h-2 w-2 rounded-full bg-on-surface-variant/50"></span>
                    <span class="text-on-surface-variant">Silver: <strong class="font-semibold text-on-surface tabular-nums">1.850</strong></span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="h-2 w-2 rounded-full bg-secondary"></span>
                    <span class="text-on-surface-variant">Bronze: <strong class="font-semibold text-on-surface tabular-nums">830</strong></span>
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-between overflow-hidden rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="block text-[12px] font-semibold tracking-wider text-on-surface-variant uppercase">Kelulusan Passing Grade (SKD)</span>
                    <div class="mt-2 flex flex-wrap items-baseline gap-2">
                        <span class="text-[20px] leading-none font-bold tracking-tight text-primary tabular-nums">68.4%</span>
                        <span class="text-[12px] font-medium text-on-surface-variant">dari 3.298 peserta test</span>
                    </div>
                </div>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[20px] leading-none">verified_user</span>
                </div>
            </div>
            <div class="mt-4 space-y-2">
                <div class="flex h-2 w-full overflow-hidden rounded-full bg-surface-subtle">
                    <div class="h-full bg-primary" style="width: 68.4%"></div>
                    <div class="h-full bg-status-ragu" style="width: 18.2%"></div>
                    <div class="h-full bg-fail-red/80" style="width: 13.4%"></div>
                </div>
                <div class="flex items-center justify-between text-[11px] font-medium text-on-surface-variant">
                    <span>Passing Grade Aman: 68%</span>
                    <span>Waspada TKP/TIU: 32%</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-between overflow-hidden rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="block text-[12px] font-semibold tracking-wider text-on-surface-variant uppercase">Aktivitas CAT Hari Ini</span>
                    <div class="mt-2 flex flex-wrap items-baseline gap-2">
                        <span class="text-[20px] leading-none font-bold tracking-tight text-on-surface tabular-nums">1.450</span>
                        <span class="inline-flex items-center text-[12px] font-semibold text-secondary">
                            <span class="mr-1.5 h-2 w-2 animate-ping rounded-full bg-status-ragu"></span> Live Traffic
                        </span>
                    </div>
                </div>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[20px] leading-none">speed</span>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-3">
                <svg class="h-8 w-full overflow-visible" preserveAspectRatio="none" viewBox="0 0 200 32">
                    <path class="text-primary" d="M0,28 Q25,24 50,18 T100,22 T140,8 T170,12 T200,4" fill="none" stroke="currentColor" stroke-width="2.5"></path>
                    <path class="text-primary/10" d="M0,28 Q25,24 50,18 T100,22 T140,8 T170,12 T200,4 L200,32 L0,32 Z" fill="currentColor"></path>
                    <circle class="fill-primary" cx="200" cy="4" r="3"></circle>
                </svg>
                <span class="text-[11px] font-medium whitespace-nowrap text-on-surface-variant">Puncak: 19.00 WIB</span>
            </div>
        </div>
    </div>

    <!-- TABLE PANEL -->
    <div class="flex flex-col overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm">
        <div class="space-y-4 border-b border-border-subtle p-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex gap-1 overflow-x-auto rounded-lg bg-surface-subtle p-1">
                    <button class="rounded-md bg-white px-3 py-1.5 text-[13px] font-bold whitespace-nowrap text-primary shadow-sm transition-all" type="button">
                        Semua Peserta <span class="ml-1 rounded-full bg-surface-subtle px-1.5 py-0.5 text-[11px] font-bold text-primary">4.820</span>
                    </button>
                    <button class="rounded-md px-3 py-1.5 text-[13px] font-medium whitespace-nowrap text-on-surface-variant transition-all hover:bg-white/60 hover:text-on-surface" type="button">
                        Paket Gold <span class="ml-1 rounded-full bg-surface-subtle px-1.5 py-0.5 text-[11px]">2.140</span>
                    </button>
                    <button class="rounded-md px-3 py-1.5 text-[13px] font-medium whitespace-nowrap text-on-surface-variant transition-all hover:bg-white/60 hover:text-on-surface" type="button">
                        Paket Silver <span class="ml-1 rounded-full bg-surface-subtle px-1.5 py-0.5 text-[11px]">1.850</span>
                    </button>
                    <button class="rounded-md px-3 py-1.5 text-[13px] font-medium whitespace-nowrap text-on-surface-variant transition-all hover:bg-white/60 hover:text-on-surface" type="button">
                        Trial / Free <span class="ml-1 rounded-full bg-surface-subtle px-1.5 py-0.5 text-[11px]">830</span>
                    </button>
                    <button class="rounded-md px-3 py-1.5 text-[13px] font-medium whitespace-nowrap text-on-surface-variant transition-all hover:bg-fail-red/5 hover:text-fail-red" type="button">
                        Ditangguhkan <span class="ml-1 rounded-full bg-fail-red/10 px-1.5 py-0.5 text-[11px] font-semibold text-fail-red">4</span>
                    </button>
                </div>
                <div class="hidden items-center gap-2 text-[12px] font-medium text-on-surface-variant sm:flex">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-pass-green"></span>
                    <span>Sync Database BKN: <strong class="text-on-surface">Tepat Waktu</strong></span>
                </div>
            </div>

            <div class="grid grid-cols-1 items-center gap-3 md:grid-cols-12">
                <div class="relative md:col-span-6">
                    <span class="material-symbols-outlined absolute top-1/2 left-3 -translate-y-1/2 text-[18px] text-on-surface-variant/70">search</span>
                    <input class="h-9 w-full rounded-lg border border-border-subtle bg-surface pr-4 pl-9 text-[13px] text-on-surface transition-all placeholder:text-on-surface-variant/60 focus:border-primary focus:bg-white focus:ring-1 focus:ring-primary focus:outline-none" placeholder="Cari berdasarkan Nama, NIK, No. WhatsApp, atau Instansi Target..." type="text">
                </div>
                <div class="relative md:col-span-3">
                    <select class="h-9 w-full cursor-pointer appearance-none rounded-lg border border-border-subtle bg-white pr-8 pl-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="">Semua Instansi Target</option>
                        <option value="kemenkeu">Kementerian Keuangan (Kemenkeu)</option>
                        <option value="kejaksaan">Kejaksaan RI</option>
                        <option value="kemenkumham">Kemenkumham</option>
                        <option value="bkn">BKN Pusat</option>
                        <option value="dki">Pemprov DKI Jakarta</option>
                    </select>
                    <span class="material-symbols-outlined pointer-events-none absolute top-1/2 right-2.5 -translate-y-1/2 text-[18px] text-on-surface-variant">expand_more</span>
                </div>
                <div class="relative md:col-span-3">
                    <select class="h-9 w-full cursor-pointer appearance-none rounded-lg border border-border-subtle bg-white pr-8 pl-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="skor_desc">Urutkan: Skor SKD Tertinggi</option>
                        <option value="terbaru">Terbaru Mendaftar</option>
                        <option value="teraktif">Paling Aktif Mengerjakan</option>
                        <option value="skor_asc">Skor Terendah (Perlu Bimbingan)</option>
                    </select>
                    <span class="material-symbols-outlined pointer-events-none absolute top-1/2 right-2.5 -translate-y-1/2 text-[18px] text-on-surface-variant">sort</span>
                </div>
            </div>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full text-left text-[13px]">
                <thead class="border-b border-border-subtle bg-surface-subtle select-none">
                    <tr class="text-[11px] tracking-wider text-on-surface-variant uppercase">
                        <th class="w-10 px-4 py-3.5 text-center">
                            <input class="h-4 w-4 cursor-pointer rounded border-border-subtle accent-primary" type="checkbox">
                        </th>
                        <th class="px-4 py-3.5 font-bold">Peserta CPNS</th>
                        <th class="px-4 py-3.5 font-bold">Paket &amp; Masa Aktif</th>
                        <th class="px-4 py-3.5 font-bold">Target Instansi &amp; Formasi</th>
                        <th class="px-4 py-3.5 font-bold">Rata-rata Skor SKD</th>
                        <th class="px-4 py-3.5 text-center font-bold">Tryout</th>
                        <th class="px-4 py-3.5 font-bold">Status</th>
                        <th class="px-4 py-3.5 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle/70">
                    <!-- Row 1 -->
                    <tr class="group transition-colors hover:bg-surface-subtle/70">
                        <td class="px-4 py-3.5 text-center">
                            <input class="h-4 w-4 cursor-pointer rounded border-border-subtle accent-primary" type="checkbox">
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="relative shrink-0">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-primary text-[13px] font-bold text-white">MR</div>
                                    <span class="absolute -right-0.5 -bottom-0.5 h-3 w-3 rounded-full bg-pass-green ring-2 ring-white"></span>
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-[14px] font-semibold text-on-surface">Muhammad Rizky</p>
                                    <p class="truncate text-[12px] text-on-surface-variant tabular-nums">NIK: 3174**********02 · rizky.casn25@gmail.com</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex flex-col">
                                <span class="inline-flex items-center gap-1.5 font-semibold text-secondary">
                                    <span class="material-symbols-outlined fill text-[16px] text-status-ragu">workspace_premium</span>
                                    Paket Gold CASN 2025
                                </span>
                                <span class="text-[12px] text-on-surface-variant tabular-nums">Aktif s.d 31 Des 2024</span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex flex-col">
                                <span class="font-medium text-on-surface">Kemenkumham RI</span>
                                <span class="text-[12px] text-on-surface-variant">Analis Keimigrasian Ahli Pertama</span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="flex flex-col">
                                    <span class="text-[16px] font-bold text-primary tabular-nums">436</span>
                                    <span class="text-[10px] text-on-surface-variant tabular-nums">TWK 95 · TIU 145 · TKP 196</span>
                                </div>
                                <span class="inline-flex items-center gap-0.5 rounded-full border border-pass-green/20 bg-primary-light px-2 py-0.5 text-[11px] font-bold text-primary">
                                    <span class="material-symbols-outlined text-[13px]">shield</span> Aman · Top 1%
                                </span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="rounded bg-surface-subtle px-2 py-1 text-[12px] font-semibold text-on-surface tabular-nums">14x</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-1 text-[11px] font-semibold text-pass-green">
                                <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span> Aktif
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="inline-flex items-center gap-1">
                                <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Lihat Riwayat Tryout" type="button">
                                    <span class="material-symbols-outlined text-[18px]">history_edu</span>
                                </button>
                                <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Edit Peserta" type="button">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </button>
                                <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-on-surface" title="Menu Opsi" type="button">
                                    <span class="material-symbols-outlined text-[18px]">more_vert</span>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Row 2 -->
                    <tr class="group transition-colors hover:bg-surface-subtle/70">
                        <td class="px-4 py-3.5 text-center">
                            <input class="h-4 w-4 cursor-pointer rounded border-border-subtle accent-primary" type="checkbox">
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="relative shrink-0">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-tertiary text-[13px] font-bold text-white">BW</div>
                                    <span class="absolute -right-0.5 -bottom-0.5 h-3 w-3 rounded-full bg-pass-green ring-2 ring-white"></span>
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-[14px] font-semibold text-on-surface">Bagus Tri Wicaksono</p>
                                    <p class="truncate text-[12px] text-on-surface-variant tabular-nums">NIK: 3372**********18 · bagus.tw@alumni.ac.id</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex flex-col">
                                <span class="inline-flex items-center gap-1.5 font-semibold text-secondary">
                                    <span class="material-symbols-outlined fill text-[16px] text-status-ragu">workspace_premium</span>
                                    Paket Gold CASN 2025
                                </span>
                                <span class="text-[12px] text-on-surface-variant tabular-nums">Aktif s.d 15 Jan 2025</span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex flex-col">
                                <span class="font-medium text-on-surface">Kejaksaan Republik Indonesia</span>
                                <span class="text-[12px] text-on-surface-variant">Ahli Pertama - Jaksa</span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="flex flex-col">
                                    <span class="text-[16px] font-bold text-primary tabular-nums">455</span>
                                    <span class="text-[10px] text-on-surface-variant tabular-nums">TWK 110 · TIU 155 · TKP 190</span>
                                </div>
                                <span class="inline-flex items-center gap-0.5 rounded-full border border-pass-green/20 bg-primary-light px-2 py-0.5 text-[11px] font-bold text-primary">
                                    <span class="material-symbols-outlined text-[13px]">shield</span> Aman · Top 1%
                                </span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="rounded bg-surface-subtle px-2 py-1 text-[12px] font-semibold text-on-surface tabular-nums">19x</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-1 text-[11px] font-semibold text-pass-green">
                                <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span> Aktif
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="inline-flex items-center gap-1">
                                <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Lihat Riwayat Tryout" type="button">
                                    <span class="material-symbols-outlined text-[18px]">history_edu</span>
                                </button>
                                <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Edit Peserta" type="button">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </button>
                                <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-on-surface" title="Menu Opsi" type="button">
                                    <span class="material-symbols-outlined text-[18px]">more_vert</span>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Row 3 -->
                    <tr class="group transition-colors hover:bg-surface-subtle/70">
                        <td class="px-4 py-3.5 text-center">
                            <input class="h-4 w-4 cursor-pointer rounded border-border-subtle accent-primary" type="checkbox">
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="relative shrink-0">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-status-ragu/20 text-[13px] font-bold text-secondary">DA</div>
                                    <span class="absolute -right-0.5 -bottom-0.5 h-3 w-3 rounded-full bg-pass-green ring-2 ring-white"></span>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <p class="truncate text-[14px] font-semibold text-on-surface">Dita Anggraini</p>
                                        <span class="material-symbols-outlined text-[16px] text-status-ragu" title="Leaderboard Rank 1 Nasional">military_tech</span>
                                    </div>
                                    <p class="truncate text-[12px] text-on-surface-variant tabular-nums">NIK: 3578**********44 · dita.ang@persiapan.id</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex flex-col">
                                <span class="inline-flex items-center gap-1.5 font-semibold text-secondary">
                                    <span class="material-symbols-outlined fill text-[16px] text-status-ragu">workspace_premium</span>
                                    Paket Gold CASN 2025
                                </span>
                                <span class="text-[12px] text-on-surface-variant tabular-nums">Aktif s.d 28 Feb 2025</span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex flex-col">
                                <span class="font-medium text-on-surface">Badan Pemeriksa Keuangan (BPK)</span>
                                <span class="text-[12px] text-on-surface-variant">Pemeriksa Ahli Pertama</span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="flex flex-col">
                                    <span class="text-[16px] font-bold text-primary tabular-nums">468</span>
                                    <span class="text-[10px] text-on-surface-variant tabular-nums">TWK 120 · TIU 150 · TKP 198</span>
                                </div>
                                <span class="inline-flex items-center gap-0.5 rounded-full bg-status-ragu/15 px-2 py-0.5 text-[11px] font-bold text-secondary">
                                    <span class="material-symbols-outlined text-[13px]">trophy</span> Juara 1 Nasional
                                </span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="rounded bg-surface-subtle px-2 py-1 text-[12px] font-semibold text-on-surface tabular-nums">22x</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-1 text-[11px] font-semibold text-pass-green">
                                <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span> Aktif
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="inline-flex items-center gap-1">
                                <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Lihat Riwayat Tryout" type="button">
                                    <span class="material-symbols-outlined text-[18px]">history_edu</span>
                                </button>
                                <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Edit Peserta" type="button">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </button>
                                <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-on-surface" title="Menu Opsi" type="button">
                                    <span class="material-symbols-outlined text-[18px]">more_vert</span>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Row 4 -->
                    <tr class="group transition-colors hover:bg-surface-subtle/70">
                        <td class="px-4 py-3.5 text-center">
                            <input class="h-4 w-4 cursor-pointer rounded border-border-subtle accent-primary" type="checkbox">
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="relative shrink-0">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-surface-subtle text-[13px] font-bold text-on-surface-variant">SS</div>
                                    <span class="absolute -right-0.5 -bottom-0.5 h-3 w-3 rounded-full bg-pass-green ring-2 ring-white"></span>
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-[14px] font-semibold text-on-surface">Salsabila Syahrir</p>
                                    <p class="truncate text-[12px] text-on-surface-variant tabular-nums">NIK: 3171**********71 · salsa.syahrir@outlook.com</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex flex-col">
                                <span class="inline-flex items-center gap-1.5 font-semibold text-on-surface">
                                    <span class="material-symbols-outlined text-[16px] text-on-surface-variant">stars</span>
                                    Paket Silver CASN 2025
                                </span>
                                <span class="text-[12px] text-on-surface-variant tabular-nums">Aktif s.d 10 Nov 2024</span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex flex-col">
                                <span class="font-medium text-on-surface">Pemprov DKI Jakarta</span>
                                <span class="text-[12px] text-on-surface-variant">Perencana Ahli Pertama</span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="flex flex-col">
                                    <span class="text-[16px] font-bold text-on-surface tabular-nums">412</span>
                                    <span class="text-[10px] text-on-surface-variant tabular-nums">TWK 105 · TIU 145 · TKP 162</span>
                                </div>
                                <span class="inline-flex items-center gap-0.5 rounded-full bg-status-ragu/15 px-2 py-0.5 text-[11px] font-bold text-secondary">
                                    <span class="material-symbols-outlined text-[13px]">warning</span> Waspada TKP
                                </span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="rounded bg-surface-subtle px-2 py-1 text-[12px] font-semibold text-on-surface tabular-nums">8x</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-1 text-[11px] font-semibold text-pass-green">
                                <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span> Aktif
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="inline-flex items-center gap-1">
                                <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Lihat Riwayat Tryout" type="button">
                                    <span class="material-symbols-outlined text-[18px]">history_edu</span>
                                </button>
                                <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Edit Peserta" type="button">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </button>
                                <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-on-surface" title="Menu Opsi" type="button">
                                    <span class="material-symbols-outlined text-[18px]">more_vert</span>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Row 5 -->
                    <tr class="group transition-colors hover:bg-surface-subtle/70">
                        <td class="px-4 py-3.5 text-center">
                            <input class="h-4 w-4 cursor-pointer rounded border-border-subtle accent-primary" type="checkbox">
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="relative shrink-0">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-surface-subtle text-[13px] font-bold text-on-surface-variant">DP</div>
                                    <span class="absolute -right-0.5 -bottom-0.5 h-3 w-3 rounded-full bg-on-surface-variant/30 ring-2 ring-white"></span>
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-[14px] font-semibold text-on-surface">Dedi Permana</p>
                                    <p class="truncate text-[12px] text-on-surface-variant tabular-nums">NIK: 3204**********89 · dpermana@gmail.com</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex flex-col">
                                <span class="inline-flex items-center gap-1.5 font-semibold text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[16px] text-secondary">token</span>
                                    Paket Bronze SKD
                                </span>
                                <span class="text-[12px] text-on-surface-variant tabular-nums">Aktif s.d 30 Okt 2024</span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex flex-col">
                                <span class="font-medium text-on-surface">Kejaksaan Agung RI</span>
                                <span class="text-[12px] text-on-surface-variant">Pengelola Penanganan Perkara</span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="flex flex-col">
                                    <span class="text-[16px] font-bold text-on-surface tabular-nums">395</span>
                                    <span class="text-[10px] text-on-surface-variant tabular-nums">TWK 80 · TIU 135 · TKP 180</span>
                                </div>
                                <span class="inline-flex items-center gap-0.5 rounded-full bg-surface-subtle px-2 py-0.5 text-[11px] font-semibold text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[13px] text-primary">check_circle</span> Lolos PG
                                </span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="rounded bg-surface-subtle px-2 py-1 text-[12px] font-semibold text-on-surface tabular-nums">5x</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-1 text-[11px] font-semibold text-pass-green">
                                <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span> Aktif
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="inline-flex items-center gap-1">
                                <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Lihat Riwayat Tryout" type="button">
                                    <span class="material-symbols-outlined text-[18px]">history_edu</span>
                                </button>
                                <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Edit Peserta" type="button">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </button>
                                <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-on-surface" title="Menu Opsi" type="button">
                                    <span class="material-symbols-outlined text-[18px]">more_vert</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex flex-col items-center justify-between gap-3 border-t border-border-subtle bg-surface-subtle/70 px-4 py-3.5 sm:flex-row">
            <div class="flex items-center gap-2 text-[13px] text-on-surface-variant">
                <span>Menampilkan <strong class="text-on-surface tabular-nums">1 - 5</strong> dari <strong class="text-on-surface tabular-nums">4.820</strong> data peserta</span>
                <span class="text-border-subtle">·</span>
                <div class="flex items-center gap-1.5">
                    <span class="text-[12px]">Per halaman:</span>
                    <select class="h-7 cursor-pointer rounded border border-border-subtle bg-white px-2 text-[12px] font-semibold text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                        <option>5</option>
                        <option>10</option>
                        <option>25</option>
                        <option>50</option>
                    </select>
                </div>
            </div>
            <div class="inline-flex items-center gap-1">
                <button class="flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant opacity-50 shadow-sm" disabled type="button">
                    <span class="material-symbols-outlined text-[16px]">chevron_left</span>
                </button>
                <button class="h-8 w-8 rounded-lg bg-primary text-[12px] font-bold text-white shadow-sm tabular-nums" type="button">1</button>
                <button class="h-8 w-8 rounded-lg border border-border-subtle bg-white text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface tabular-nums shadow-sm" type="button">2</button>
                <button class="h-8 w-8 rounded-lg border border-border-subtle bg-white text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface tabular-nums shadow-sm" type="button">3</button>
                <span class="px-1 text-[12px] font-bold text-on-surface-variant">...</span>
                <button class="h-8 w-8 rounded-lg border border-border-subtle bg-white text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface tabular-nums shadow-sm" type="button">964</button>
                <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface transition-colors hover:bg-surface shadow-sm" type="button">
                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                </button>
            </div>
        </div>
    </div>

    <!-- QUICK ACTION BANNERS -->
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
        <div class="flex items-start gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary">
                <span class="material-symbols-outlined text-[22px]">auto_fix_high</span>
            </div>
            <div>
                <h2 class="text-[14px] font-bold text-on-surface">Auto Passing Grade Alerter</h2>
                <p class="mt-1 text-[12px] leading-relaxed text-on-surface-variant">
                    Sistem otomatis menandai peserta dengan skor TKP &lt; 166 atau TIU &lt; 80 untuk sesi remedial intensif bimbel.
                </p>
            </div>
        </div>
        <div class="flex items-start gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-status-ragu/10 text-secondary">
                <span class="material-symbols-outlined text-[22px]">notification_important</span>
            </div>
            <div>
                <h2 class="text-[14px] font-bold text-on-surface">Notifikasi WhatsApp Massal</h2>
                <p class="mt-1 text-[12px] leading-relaxed text-on-surface-variant">
                    Kirim reminder tryout akbar ke 2.140 member Gold via gateway WhatsApp resmi terverifikasi.
                </p>
            </div>
        </div>
        <div class="flex items-start gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-surface-subtle text-on-surface-variant">
                <span class="material-symbols-outlined text-[22px]">lock_reset</span>
            </div>
            <div>
                <h2 class="text-[14px] font-bold text-on-surface">Reset Token CAT Ujian</h2>
                <p class="mt-1 text-[12px] leading-relaxed text-on-surface-variant">
                    Otorisasi reset sesi ujian peserta yang mengalami kendala teknis atau browser crash saat simulasi CAT.
                </p>
            </div>
        </div>
    </div>
</x-layouts.app>
