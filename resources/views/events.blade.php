<x-layouts.app>
    <!-- PAGE TITLE BAR -->
    <div class="flex flex-col gap-4">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-2 text-[12px] font-medium text-on-surface-variant">
                <a href="{{ route('dashboard') }}" wire:navigate class="transition-colors hover:text-primary">ASNVERSE</a>
                <span class="text-border-subtle">/</span>
                <span>Manajemen Tryout</span>
                <span class="text-border-subtle">/</span>
                <span class="font-bold text-primary">Event &amp; Challenge Akbar</span>
            </nav>
            <div class="inline-flex items-center gap-1.5 self-start rounded-full border border-border-subtle bg-white px-3 py-1 text-[12px] text-on-surface-variant shadow-sm sm:self-auto">
                <span class="material-symbols-outlined text-[15px] leading-none text-primary">verified</span>
                <span class="font-medium">Standar BKN 2024/2025</span>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-4 xl:flex-row xl:items-center">
            <div class="space-y-1">
                <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Manajemen Event &amp; Challenge Akbar</h1>
                <p class="max-w-3xl text-[14px] leading-relaxed text-on-surface-variant">Kelola jadwal tryout serentak nasional, pantau live leaderboard, dan distribusi peringkat peserta.</p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2.5">
                <button class="inline-flex items-center gap-1.5 rounded-lg border border-border-subtle bg-white px-3.5 py-2 text-[13px] font-semibold text-on-surface shadow-sm transition-colors hover:bg-surface" type="button">
                    <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant">download</span>
                    <span>Unduh Rekap Laporan</span>
                </button>
                <button class="inline-flex items-center gap-1.5 rounded-lg bg-primary px-4 py-2 text-[13px] font-bold text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                    <span class="material-symbols-outlined text-[18px] leading-none">add</span>
                    <span>Buat Event Baru</span>
                </button>
            </div>
        </div>
    </div>

    <!-- KPI CARDS -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Event Aktif -->
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Event Aktif</span>
                <span class="inline-flex items-center gap-1 rounded-full border border-pass-green/20 bg-pass-green/10 px-2 py-0.5 text-[11px] font-bold text-pass-green">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-pass-green"></span>Sedang Berjalan
                </span>
            </div>
            <div>
                <div class="text-[28px] leading-tight font-extrabold tracking-tight text-primary">1 Event</div>
                <p class="mt-0.5 truncate text-[13px] font-medium text-on-surface-variant">Tryout Akbar SKD Nasional Vol. 5</p>
            </div>
            <div class="flex items-center justify-between border-t border-border-subtle/60 pt-2 text-[12px]">
                <span class="text-on-surface-variant"><strong class="font-bold text-on-surface">3.420</strong> / 5.000 Peserta</span>
                <span class="font-bold text-primary">68.4% Kuota</span>
            </div>
        </div>

        <!-- Total Peserta Event -->
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Total Peserta Event</span>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-surface-subtle text-primary">
                    <span class="material-symbols-outlined text-[18px] leading-none">groups</span>
                </div>
            </div>
            <div>
                <div class="text-[28px] leading-tight font-extrabold tracking-tight text-on-surface">28.450</div>
                <p class="mt-0.5 text-[12px] text-on-surface-variant">Siswa Terdaftar Seluruh Event</p>
            </div>
            <div class="flex items-center gap-1.5 border-t border-border-subtle/60 pt-2 text-[12px]">
                <span class="inline-flex items-center font-bold text-pass-green">
                    <span class="material-symbols-outlined text-[15px] leading-none">trending_up</span> +12.4%
                </span>
                <span class="text-on-surface-variant/70">vs batch lalu</span>
            </div>
        </div>

        <!-- Rata-rata Skor SKD -->
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Rata-rata Skor SKD</span>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-surface-subtle text-tiu-blue">
                    <span class="material-symbols-outlined text-[18px] leading-none">analytics</span>
                </div>
            </div>
            <div>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-[28px] leading-tight font-extrabold tracking-tight text-on-surface">384.5</span>
                    <span class="text-[13px] font-bold text-on-surface-variant/70">/ 550</span>
                </div>
                <p class="mt-0.5 text-[12px] text-on-surface-variant">Passing Grade: 311 • 64.2% Lolos</p>
            </div>
            <div class="flex items-center justify-between border-t border-border-subtle/60 pt-2 text-[12px]">
                <span class="text-on-surface-variant">Status Kelulusan</span>
                <span class="font-bold text-pass-green">Mayoritas Lolos</span>
            </div>
        </div>

        <!-- Pelanggaran Terdeteksi -->
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Pelanggaran Terdeteksi</span>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg border border-fail-red/20 bg-fail-red/10 text-fail-red">
                    <span class="material-symbols-outlined text-[18px] leading-none">warning</span>
                </div>
            </div>
            <div>
                <div class="flex items-baseline gap-2">
                    <span class="text-[28px] leading-tight font-extrabold tracking-tight text-fail-red">14</span>
                    <span class="text-[13px] font-bold text-fail-red">Peserta</span>
                </div>
                <p class="mt-0.5 text-[12px] text-on-surface-variant">Sistem AI Proctoring Realtime</p>
            </div>
            <div class="flex items-center justify-between border-t border-border-subtle/60 pt-2 text-[12px]">
                <span class="font-bold text-fail-red">2 Diskualifikasi</span>
                <span class="text-on-surface-variant">12 Peringatan</span>
            </div>
        </div>
    </div>

    <!-- LIVE EVENT PANEL -->
    <div class="relative space-y-4 overflow-hidden rounded-2xl border border-border-subtle bg-white p-5 shadow-sm">
        <div class="flex flex-col justify-between gap-3 border-b border-border-subtle/60 pb-3 md:flex-row md:items-center">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-fail-red px-3 py-1 text-[11px] font-extrabold text-white">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-white"></span>
                    SEDANG BERLANGSUNG (LIVE CAT)
                </span>
                <span class="rounded-full border border-primary/20 bg-primary-light px-2.5 py-0.5 text-[11px] font-bold text-primary">SKD CPNS 2025</span>
                <span class="rounded-full border border-border-subtle bg-surface-subtle px-2.5 py-0.5 text-[11px] font-medium text-on-surface-variant">Sesi Nasional Terpadu</span>
            </div>
            <div class="inline-flex items-center gap-1.5 text-[12px] text-on-surface-variant">
                <span class="material-symbols-outlined text-[16px] leading-none text-pass-green">wifi_tethering</span>
                <span class="font-medium text-pass-green">Server CAT Aktif</span>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div class="max-w-3xl space-y-1.5">
                <h2 class="text-[20px] font-bold tracking-tight text-on-surface">Tryout Akbar SKD CPNS 2025 - Batch 5 (Road to Seleksi BKN)</h2>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[13px] text-on-surface-variant">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant/70">calendar_today</span>
                        28 Oktober 2024
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant/70">schedule</span>
                        08:00 - 22:00 WIB
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant/70">description</span>
                        Standar BKN (110 Butir, 100 Menit)
                    </span>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-3 rounded-xl border border-border-subtle bg-surface-subtle p-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary text-white">
                    <span class="material-symbols-outlined text-[22px] leading-none">timer</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Sisa Waktu Sesi</span>
                    <span class="mt-0.5 text-[20px] leading-none font-extrabold tracking-tight text-primary tabular-nums">14 : 22 : 18</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3.5 pt-1 md:grid-cols-2">
            <div class="space-y-2 rounded-xl border border-border-subtle bg-surface p-3.5">
                <div class="flex items-center justify-between text-[12px]">
                    <span class="font-medium text-on-surface-variant">Peserta Aktif:</span>
                    <span class="font-bold text-primary tabular-nums">3.420 / 5.000 (68.4%)</span>
                </div>
                <div class="h-2 w-full overflow-hidden rounded-full bg-border-subtle">
                    <div class="h-full rounded-full bg-primary" style="width: 68.4%"></div>
                </div>
            </div>
            <div class="space-y-2 rounded-xl border border-border-subtle bg-surface p-3.5">
                <div class="flex items-center justify-between text-[12px]">
                    <span class="font-medium text-on-surface-variant">Lembar Jawaban Terkumpul:</span>
                    <span class="font-bold text-tiu-blue tabular-nums">1.842 Lembar</span>
                </div>
                <div class="h-2 w-full overflow-hidden rounded-full bg-border-subtle">
                    <div class="h-full rounded-full bg-tiu-blue" style="width: 53.8%"></div>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <div class="flex flex-wrap items-center gap-2">
                <button class="inline-flex items-center gap-1.5 rounded-lg bg-primary px-3.5 py-2 text-[13px] font-bold text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                    <span class="material-symbols-outlined text-[17px] leading-none">security</span>
                    <span>Pantau Anti-Cheat &amp; Live Proctoring (14 Flag)</span>
                </button>
                <button class="inline-flex items-center gap-1.5 rounded-lg border border-border-subtle bg-surface-subtle px-3.5 py-2 text-[13px] font-semibold text-on-surface transition-colors hover:bg-border-subtle/40" type="button">
                    <span class="material-symbols-outlined text-[17px] leading-none text-primary">leaderboard</span>
                    <span>Lihat Leaderboard Live</span>
                </button>
                <button class="inline-flex items-center gap-1.5 rounded-lg border border-border-subtle bg-surface-subtle px-3.5 py-2 text-[13px] font-semibold text-on-surface transition-colors hover:bg-border-subtle/40" type="button">
                    <span class="material-symbols-outlined text-[17px] leading-none text-status-ragu">campaign</span>
                    <span>Kirim Broadcast Peserta</span>
                </button>
            </div>
            <button class="inline-flex items-center gap-1 rounded-lg border border-fail-red/20 bg-fail-red/10 px-3 py-1.5 text-[12px] font-bold text-fail-red transition-colors hover:bg-fail-red/20" type="button">
                <span class="material-symbols-outlined text-[16px] leading-none">pause_circle</span>
                <span>Pause Event</span>
            </button>
        </div>
    </div>

    <!-- CONTENT + SIDEBAR PANELS -->
    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12">
        <!-- LEFT: EVENT LIST -->
        <div class="space-y-4 xl:col-span-8">
            <!-- Tabs & Filters -->
            <div class="space-y-4 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
                <div class="flex items-center gap-1 overflow-x-auto border-b border-border-subtle pb-2">
                    <button class="shrink-0 rounded-lg bg-primary px-3.5 py-1.5 text-[13px] font-bold text-white shadow-sm" type="button">Semua Event (12)</button>
                    <button class="flex shrink-0 items-center gap-1.5 rounded-lg px-3.5 py-1.5 text-[13px] font-medium text-on-surface-variant transition-colors hover:bg-surface" type="button">
                        <span class="h-2 w-2 rounded-full bg-pass-green"></span>Sedang Berlangsung (1)
                    </button>
                    <button class="shrink-0 rounded-lg px-3.5 py-1.5 text-[13px] font-medium text-on-surface-variant transition-colors hover:bg-surface" type="button">Akan Datang (4)</button>
                    <button class="shrink-0 rounded-lg px-3.5 py-1.5 text-[13px] font-medium text-on-surface-variant transition-colors hover:bg-surface" type="button">Selesai &amp; Arsip (7)</button>
                </div>

                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 md:grid-cols-12">
                    <div class="relative md:col-span-5">
                        <span class="material-symbols-outlined absolute top-1/2 left-3 -translate-y-1/2 text-[17px] leading-none text-on-surface-variant/70">search</span>
                        <input class="h-9 w-full rounded-lg border border-border-subtle bg-surface pr-3 pl-9 text-[13px] text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/20 focus:outline-none" placeholder="Cari judul event, batch, instansi..." type="text">
                    </div>
                    <div class="md:col-span-3">
                        <select class="h-9 w-full rounded-lg border border-border-subtle bg-surface px-3 text-[13px] text-on-surface focus:bg-white focus:ring-2 focus:ring-primary/20 focus:outline-none">
                            <option value="">Semua Kategori</option>
                            <option value="skd-cpns" selected>SKD CPNS Umum</option>
                            <option value="skd-kedinasan">SKD Kedinasan</option>
                            <option value="pppk">Kompetensi PPPK</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <select class="h-9 w-full rounded-lg border border-border-subtle bg-surface px-3 text-[13px] text-on-surface focus:bg-white focus:ring-2 focus:ring-primary/20 focus:outline-none">
                            <option value="">Semua Akses</option>
                            <option value="free">Gratis Publik</option>
                            <option value="gold">Member Gold</option>
                            <option value="vip">VIP Bimbel</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <button class="flex h-9 w-full items-center justify-center gap-1.5 rounded-lg border border-border-subtle bg-white px-3 text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface" type="button">
                            <span class="material-symbols-outlined text-[16px] leading-none text-on-surface-variant">calendar_today</span>
                            <span>Tanggal</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Event Cards -->
            <div class="space-y-3">
                <!-- Live event -->
                <div class="space-y-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/30">
                    <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-0.5 text-[11px] font-bold text-pass-green">
                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-pass-green"></span>Sedang Berlangsung
                            </span>
                            <span class="rounded bg-surface-subtle px-2 py-0.5 text-[11px] font-semibold text-on-surface">SKD CPNS 2025</span>
                            <span class="rounded bg-surface-subtle px-2 py-0.5 text-[11px] text-on-surface-variant">Akses Terbuka</span>
                        </div>
                        <div class="flex items-center gap-1 text-[12px] font-medium text-on-surface-variant/70">
                            <span class="material-symbols-outlined text-[15px] leading-none">calendar_today</span>
                            <span>28 Okt 2024 (Hari Ini)</span>
                        </div>
                    </div>

                    <div class="flex flex-col justify-between gap-3 md:flex-row md:items-start">
                        <div class="space-y-1">
                            <h3 class="cursor-pointer text-[16px] font-bold text-on-surface transition-colors hover:text-primary">Tryout Akbar SKD CPNS Nasional Vol. 5</h3>
                            <p class="text-[13px] text-on-surface-variant">Mengacu Kisi-kisi BKN 2024 • Standar 2025 (TWK 30, TIU 35, TKP 45) • Nilai Ambang Batas 311</p>
                        </div>
                        <div class="shrink-0 text-left md:text-right">
                            <span class="block text-[11px] font-medium text-on-surface-variant/70">Total Hadiah:</span>
                            <span class="text-[14px] font-bold text-status-ragu">Beasiswa Rp 15 Juta + VIP</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-border-subtle/60 bg-surface p-3 text-[12px] text-on-surface">
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none text-primary">group</span>
                            <span>Peserta: <strong class="font-bold text-on-surface">3.420</strong> / 5.000 Kuota</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none text-tiu-blue">military_tech</span>
                            <span>Skor Tertinggi: <strong class="font-bold text-on-surface">468</strong> / 550</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none text-pass-green">verified_user</span>
                            <span>Auto-Proctoring: <strong class="font-bold text-pass-green">Aktif</strong></span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-border-subtle/60 pt-1">
                        <div class="flex items-center gap-1.5 text-[12px] text-on-surface-variant">
                            <span class="h-2 w-2 rounded-full bg-pass-green"></span>
                            <span>Sesi berakhir dalam 14 jam 22 menit</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button class="flex items-center gap-1 rounded-lg border border-border-subtle px-3 py-1.5 text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface" type="button">
                                <span class="material-symbols-outlined text-[15px] leading-none">visibility</span>
                                <span>Lihat Peringkat</span>
                            </button>
                            <button class="flex items-center gap-1 rounded-lg bg-primary px-3.5 py-1.5 text-[12px] font-bold text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                                <span class="material-symbols-outlined text-[15px] leading-none">tune</span>
                                <span>Kelola Live</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Upcoming: Kedinasan -->
                <div class="space-y-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/30">
                    <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="flex items-center gap-1.5 rounded-full border border-tiu-blue/20 bg-tiu-blue/10 px-2.5 py-0.5 text-[11px] font-bold text-tiu-blue">
                                <span class="material-symbols-outlined text-[14px] leading-none">schedule</span>Akan Datang (H-3)
                            </span>
                            <span class="rounded bg-surface-subtle px-2 py-0.5 text-[11px] font-semibold text-on-surface">SKD Kedinasan</span>
                            <span class="rounded bg-surface-subtle px-2 py-0.5 text-[11px] text-on-surface-variant">Khusus Gold</span>
                        </div>
                        <div class="flex items-center gap-1 text-[12px] font-medium text-on-surface-variant/70">
                            <span class="material-symbols-outlined text-[15px] leading-none">calendar_today</span>
                            <span>01 Nov 2024 • 09:00 WIB</span>
                        </div>
                    </div>

                    <div class="flex flex-col justify-between gap-3 md:flex-row md:items-start">
                        <div class="space-y-1">
                            <h3 class="cursor-pointer text-[16px] font-bold text-on-surface transition-colors hover:text-primary">Super Tryout Kedinasan IPDN, STIS &amp; STAN 2025</h3>
                            <p class="text-[13px] text-on-surface-variant">Simulasi terpadu instansi ikatan dinas RI • Paket Kedinasan Khusus • Passing grade matematika STIS &amp; TKP IPDN</p>
                        </div>
                        <div class="shrink-0 text-left md:text-right">
                            <span class="block text-[11px] font-medium text-on-surface-variant/70">Apresiasi:</span>
                            <span class="text-[14px] font-bold text-status-ragu">Medali &amp; Voucher Bimbel</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-border-subtle/60 bg-surface p-3 text-[12px] text-on-surface">
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none text-primary">how_to_reg</span>
                            <span>Pendaftar: <strong class="font-bold text-on-surface">2.180</strong> / 3.000 Target</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant">lock</span>
                            <span>Bank Soal: <strong class="font-bold text-on-surface">Terkunci (110 Butir)</strong></span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant">key</span>
                            <span>Token: <strong class="font-bold text-on-surface">Auto-Release H-1 Jam</strong></span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-border-subtle/60 pt-1">
                        <span class="text-[12px] text-on-surface-variant">Pendaftaran dibuka hingga 31 Okt 23:59 WIB</span>
                        <div class="flex items-center gap-2">
                            <button class="flex items-center gap-1 rounded-lg border border-border-subtle px-3 py-1.5 text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface" type="button">
                                <span class="material-symbols-outlined text-[15px] leading-none">notifications_active</span>
                                <span>Broadcast Reminder</span>
                            </button>
                            <button class="flex items-center gap-1 rounded-lg border border-border-subtle px-3 py-1.5 text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface" type="button">
                                <span class="material-symbols-outlined text-[15px] leading-none">edit</span>
                                <span>Edit Event</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Upcoming: Formasi -->
                <div class="space-y-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/30">
                    <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="flex items-center gap-1.5 rounded-full border border-border-subtle bg-surface-subtle px-2.5 py-0.5 text-[11px] font-bold text-on-surface">
                                <span class="material-symbols-outlined text-[14px] leading-none">event</span>Akan Datang
                            </span>
                            <span class="rounded bg-surface-subtle px-2 py-0.5 text-[11px] font-semibold text-on-surface">SKD CPNS Formasi</span>
                            <span class="rounded bg-surface-subtle px-2 py-0.5 text-[11px] text-on-surface-variant">Gratis &amp; VIP</span>
                        </div>
                        <div class="flex items-center gap-1 text-[12px] font-medium text-on-surface-variant/70">
                            <span class="material-symbols-outlined text-[15px] leading-none">calendar_today</span>
                            <span>10 Nov 2024 • 08:00 WIB</span>
                        </div>
                    </div>

                    <div class="flex flex-col justify-between gap-3 md:flex-row md:items-start">
                        <div class="space-y-1">
                            <h3 class="cursor-pointer text-[16px] font-bold text-on-surface transition-colors hover:text-primary">Simulasi Akbar CAT Formasi Kemenkumham &amp; Kejaksaan</h3>
                            <p class="text-[13px] text-on-surface-variant">Soal terarah Penjaga Tahanan &amp; Calon Jaksa • Paket SKD Kemenkumham • Analisis formasi kuota per kanwil</p>
                        </div>
                        <div class="shrink-0 text-left md:text-right">
                            <span class="block text-[11px] font-medium text-on-surface-variant/70">Apresiasi:</span>
                            <span class="text-[14px] font-bold text-on-surface">Plakat &amp; Rekomendasi</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-border-subtle/60 bg-surface p-3 text-[12px] text-on-surface">
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none text-primary">groups</span>
                            <span>Pendaftar: <strong class="font-bold text-on-surface">1.450</strong> / 2.500 Kuota</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant">description</span>
                            <span>Draft Soal: <strong class="font-bold text-on-surface">Review 95%</strong></span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant">domain</span>
                            <span>Formasi: <strong class="font-bold text-on-surface">Kemenkumham &amp; Kejaksaan</strong></span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-border-subtle/60 pt-1">
                        <span class="text-[12px] text-on-surface-variant">Status: Siap Rilis Pengacakan Soal</span>
                        <div class="flex items-center gap-2">
                            <button class="flex items-center gap-1 rounded-lg border border-border-subtle px-3 py-1.5 text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface" type="button">
                                <span class="material-symbols-outlined text-[15px] leading-none">tune</span>
                                <span>Pengaturan Soal</span>
                            </button>
                            <button class="flex items-center gap-1 rounded-lg border border-border-subtle px-3 py-1.5 text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface" type="button">
                                <span class="material-symbols-outlined text-[15px] leading-none">edit</span>
                                <span>Edit</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Archived event -->
                <div class="space-y-3 rounded-xl border border-border-subtle bg-white p-4 opacity-90 shadow-sm transition-colors hover:border-primary/30">
                    <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="flex items-center gap-1.5 rounded-full border border-border-subtle bg-surface-subtle px-2.5 py-0.5 text-[11px] font-bold text-on-surface-variant">
                                <span class="material-symbols-outlined text-[14px] leading-none text-pass-green">check_circle</span>Selesai &amp; Diarsipkan
                            </span>
                            <span class="rounded bg-surface-subtle px-2 py-0.5 text-[11px] text-on-surface-variant">SKD CPNS Umum</span>
                            <span class="rounded bg-surface-subtle px-2 py-0.5 text-[11px] text-on-surface-variant">Batch 4</span>
                        </div>
                        <div class="flex items-center gap-1 text-[12px] font-medium text-on-surface-variant/70">
                            <span class="material-symbols-outlined text-[15px] leading-none">calendar_today</span>
                            <span>14 Okt 2024 (Ditutup)</span>
                        </div>
                    </div>

                    <div class="flex flex-col justify-between gap-3 md:flex-row md:items-start">
                        <div class="space-y-1">
                            <h3 class="cursor-pointer text-[16px] font-bold text-on-surface-variant transition-colors hover:text-on-surface">Tryout Akbar SKD CPNS Nasional Vol. 4</h3>
                            <p class="text-[13px] text-on-surface-variant">Hasil final telah dikunci • Seluruh sertifikat skor dan e-ranking nasional resmi telah didistribusikan ke akun peserta.</p>
                        </div>
                        <div class="shrink-0 text-left md:text-right">
                            <span class="block text-[11px] font-medium text-on-surface-variant/70">Sertifikat Digital:</span>
                            <span class="text-[14px] font-bold text-pass-green">4.890 Diterbitkan</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-border-subtle/60 bg-surface p-3 text-[12px] text-on-surface">
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none text-pass-green">check</span>
                            <span>Peserta: <strong class="font-bold text-on-surface">4.890</strong> Selesai Ujian</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none text-status-ragu">workspace_premium</span>
                            <span>Skor Tertinggi: <strong class="font-bold text-on-surface">489 / 550</strong></span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant">cloud_done</span>
                            <span>Laporan: <strong class="font-bold text-on-surface">Tersimpan di Cloud</strong></span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-border-subtle/60 pt-1">
                        <span class="font-mono text-[12px] text-on-surface-variant/70">Arsip ID: #EVT-SKD-20241014-V4</span>
                        <div class="flex items-center gap-2">
                            <button class="flex items-center gap-1 rounded-lg border border-border-subtle px-3 py-1.5 text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface" type="button">
                                <span class="material-symbols-outlined text-[15px] leading-none">download</span>
                                <span>Unduh Laporan</span>
                            </button>
                            <button class="flex items-center gap-1 rounded-lg border border-border-subtle px-3 py-1.5 text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface" type="button">
                                <span class="material-symbols-outlined text-[15px] leading-none">leaderboard</span>
                                <span>Lihat Arsip</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="flex items-center justify-between rounded-xl border border-border-subtle bg-white p-4 text-[13px] text-on-surface-variant shadow-sm">
                <div class="font-medium">Menampilkan <strong class="text-on-surface">1 - 4</strong> dari <strong class="text-on-surface">12</strong> Event</div>
                <div class="flex items-center gap-1.5">
                    <button class="cursor-not-allowed rounded-lg border border-border-subtle bg-surface px-3 py-1.5 text-[12px] font-medium text-on-surface-variant/50" disabled type="button">Sebelumnya</button>
                    <button class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary text-[12px] font-bold text-white shadow-sm" type="button">1</button>
                    <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle text-[12px] font-medium text-on-surface transition-colors hover:bg-surface" type="button">2</button>
                    <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle text-[12px] font-medium text-on-surface transition-colors hover:bg-surface" type="button">3</button>
                    <button class="rounded-lg border border-border-subtle px-3 py-1.5 text-[12px] font-medium text-on-surface transition-colors hover:bg-surface" type="button">Berikutnya</button>
                </div>
            </div>
        </div>

        <!-- RIGHT: LEADERBOARD & QUICK SETTINGS -->
        <div class="space-y-4 xl:col-span-4">
            <!-- Leaderboard -->
            <div class="space-y-4 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between border-b border-border-subtle/60 pb-2">
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[19px] leading-none text-status-ragu">trophy</span>
                            <h3 class="text-[15px] font-bold tracking-tight text-on-surface">Top 5 Live Leaderboard</h3>
                        </div>
                        <p class="mt-0.5 text-[12px] text-on-surface-variant">Tryout Akbar Vol. 5 (Update Realtime)</p>
                    </div>
                    <span class="rounded-full border border-pass-green/20 bg-pass-green/10 px-2 py-0.5 text-[10px] font-extrabold text-pass-green">LIVE</span>
                </div>

                <div class="space-y-2.5">
                    <!-- Rank 1 -->
                    <div class="space-y-1.5 rounded-lg border border-pass-green/20 bg-pass-green/5 p-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-status-ragu text-[11px] font-extrabold text-white shadow-sm">1</span>
                                <div>
                                    <span class="block text-[13px] leading-tight font-bold text-on-surface">Bagus Tri Wicaksono</span>
                                    <span class="text-[11px] text-on-surface-variant">Kemenkumham • Kanwil Jatim</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-[16px] font-extrabold text-primary">468</span>
                                <span class="block text-[11px] text-on-surface-variant/70">/ 550</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between border-t border-pass-green/20 pt-1 text-[11px] text-on-surface-variant">
                            <div class="flex items-center gap-1.5">
                                <span class="rounded border border-pass-green/20 bg-white px-1.5 py-0.5 font-medium">TWK: <strong>120</strong></span>
                                <span class="rounded border border-pass-green/20 bg-white px-1.5 py-0.5 font-medium">TIU: <strong>155</strong></span>
                                <span class="rounded border border-pass-green/20 bg-white px-1.5 py-0.5 font-medium">TKP: <strong>193</strong></span>
                            </div>
                            <span class="font-medium text-on-surface-variant/70 tabular-nums">72m 14s</span>
                        </div>
                    </div>

                    <!-- Rank 2 -->
                    <div class="space-y-1.5 rounded-lg border border-border-subtle/60 bg-surface p-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-border-subtle text-[11px] font-bold text-on-surface">2</span>
                                <div>
                                    <span class="block text-[13px] leading-tight font-bold text-on-surface">Dina Permatasari</span>
                                    <span class="text-[11px] text-on-surface-variant">Kemenlu • Diplomat Ahli</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-[16px] font-extrabold text-on-surface">462</span>
                                <span class="block text-[11px] text-on-surface-variant/70">/ 550</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-1 text-[11px] text-on-surface-variant">
                            <div class="flex items-center gap-1.5">
                                <span class="rounded border border-border-subtle bg-white px-1.5 py-0.5">TWK: 115</span>
                                <span class="rounded border border-border-subtle bg-white px-1.5 py-0.5">TIU: 150</span>
                                <span class="rounded border border-border-subtle bg-white px-1.5 py-0.5">TKP: 197</span>
                            </div>
                            <span class="font-medium text-on-surface-variant/70 tabular-nums">81m 02s</span>
                        </div>
                    </div>

                    <!-- Rank 3 -->
                    <div class="space-y-1.5 rounded-lg border border-border-subtle/60 bg-surface p-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-border-subtle text-[11px] font-bold text-on-surface">3</span>
                                <div>
                                    <span class="block text-[13px] leading-tight font-bold text-on-surface">Rizky Hidayatullah</span>
                                    <span class="text-[11px] text-on-surface-variant">Kemenkeu • Ditjen Pajak</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-[16px] font-extrabold text-on-surface">458</span>
                                <span class="block text-[11px] text-on-surface-variant/70">/ 550</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-1 text-[11px] text-on-surface-variant">
                            <div class="flex items-center gap-1.5">
                                <span class="rounded border border-border-subtle bg-white px-1.5 py-0.5">TWK: 110</span>
                                <span class="rounded border border-border-subtle bg-white px-1.5 py-0.5">TIU: 160</span>
                                <span class="rounded border border-border-subtle bg-white px-1.5 py-0.5">TKP: 188</span>
                            </div>
                            <span class="font-medium text-on-surface-variant/70 tabular-nums">79m 45s</span>
                        </div>
                    </div>

                    <!-- Rank 4 -->
                    <div class="space-y-1.5 rounded-lg border border-border-subtle/60 bg-surface p-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-border-subtle text-[11px] font-bold text-on-surface">4</span>
                                <div>
                                    <span class="block text-[13px] leading-tight font-bold text-on-surface">Anisa Maharani</span>
                                    <span class="text-[11px] text-on-surface-variant">BPK RI • Pemeriksa Pertama</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-[16px] font-extrabold text-on-surface">451</span>
                                <span class="block text-[11px] text-on-surface-variant/70">/ 550</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-1 text-[11px] text-on-surface-variant">
                            <div class="flex items-center gap-1.5">
                                <span class="rounded border border-border-subtle bg-white px-1.5 py-0.5">TWK: 105</span>
                                <span class="rounded border border-border-subtle bg-white px-1.5 py-0.5">TIU: 155</span>
                                <span class="rounded border border-border-subtle bg-white px-1.5 py-0.5">TKP: 191</span>
                            </div>
                            <span class="font-medium text-on-surface-variant/70 tabular-nums">85m 20s</span>
                        </div>
                    </div>

                    <!-- Rank 5 -->
                    <div class="space-y-1.5 rounded-lg border border-border-subtle/60 bg-surface p-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-border-subtle text-[11px] font-bold text-on-surface">5</span>
                                <div>
                                    <span class="block text-[13px] leading-tight font-bold text-on-surface">Hendra Kusuma</span>
                                    <span class="text-[11px] text-on-surface-variant">Kejaksaan RI • Calon Jaksa</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-[16px] font-extrabold text-on-surface">446</span>
                                <span class="block text-[11px] text-on-surface-variant/70">/ 550</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-1 text-[11px] text-on-surface-variant">
                            <div class="flex items-center gap-1.5">
                                <span class="rounded border border-border-subtle bg-white px-1.5 py-0.5">TWK: 115</span>
                                <span class="rounded border border-border-subtle bg-white px-1.5 py-0.5">TIU: 145</span>
                                <span class="rounded border border-border-subtle bg-white px-1.5 py-0.5">TKP: 186</span>
                            </div>
                            <span class="font-medium text-on-surface-variant/70 tabular-nums">88m 10s</span>
                        </div>
                    </div>
                </div>

                <button class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-border-subtle bg-surface-subtle py-2 text-[13px] font-bold text-primary transition-colors hover:bg-border-subtle/40" type="button">
                    <span class="material-symbols-outlined text-[17px] leading-none">visibility</span>
                    <span>Buka Full Leaderboard (3.420 Peserta)</span>
                </button>
            </div>

            <!-- Quick Settings -->
            <div class="space-y-4 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between border-b border-border-subtle/60 pb-2">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] leading-none text-primary">toggle_on</span>
                        <h3 class="text-[14px] font-bold tracking-tight text-on-surface">Pengaturan Cepat Event</h3>
                    </div>
                    <span class="rounded-full bg-primary-light px-2 py-0.5 text-[11px] font-bold text-primary">Live Mode</span>
                </div>

                <div class="space-y-2.5">
                    <div class="flex items-center justify-between gap-3 rounded-lg border border-border-subtle/60 bg-surface p-3">
                        <div class="space-y-0.5">
                            <span class="block text-[13px] leading-tight font-bold text-on-surface">Akses Leaderboard Publik</span>
                            <span class="block text-[11px] text-on-surface-variant">Peserta dapat melihat peringkat realtime</span>
                        </div>
                        <input type="checkbox" checked class="h-4 w-4 cursor-pointer rounded border-border-subtle accent-primary">
                    </div>
                    <div class="flex items-center justify-between gap-3 rounded-lg border border-border-subtle/60 bg-surface p-3">
                        <div class="space-y-0.5">
                            <span class="block text-[13px] leading-tight font-bold text-on-surface">Anti-Cheat Lock Tab Proctor</span>
                            <span class="block text-[11px] text-on-surface-variant">Catat &amp; beri sanksi saat buka tab baru</span>
                        </div>
                        <input type="checkbox" checked class="h-4 w-4 cursor-pointer rounded border-border-subtle accent-primary">
                    </div>
                    <div class="flex items-center justify-between gap-3 rounded-lg border border-border-subtle/60 bg-surface p-3">
                        <div class="space-y-0.5">
                            <span class="block text-[13px] leading-tight font-bold text-on-surface">Kalkulasi Otomatis Sertifikat</span>
                            <span class="block text-[11px] text-on-surface-variant">Terbitkan sertifikat saat submit selesai</span>
                        </div>
                        <input type="checkbox" class="h-4 w-4 cursor-pointer rounded border-border-subtle accent-primary">
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
