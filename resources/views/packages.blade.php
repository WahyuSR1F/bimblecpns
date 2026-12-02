<x-layouts.app>
    <!-- PAGE TITLE BAR -->
    <div class="flex flex-col gap-4">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <nav aria-label="Breadcrumb" class="mb-1.5 flex min-w-0 items-center gap-2 text-[12px] font-medium text-on-surface-variant">
                    <a href="{{ route('dashboard') }}" wire:navigate class="font-semibold transition-colors hover:text-primary">ASNVERSE</a>
                    <span class="text-border-subtle">/</span>
                    <span>Manajemen Tryout</span>
                    <span class="text-border-subtle">/</span>
                    <span class="font-bold text-primary">Paket Belajar &amp; Member</span>
                </nav>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Manajemen Paket Bimbingan Belajar</h1>
                    <span class="rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-0.5 text-[11px] font-semibold text-pass-green">Katalog Master</span>
                </div>
                <p class="mt-1 text-[12px] text-on-surface-variant">Kelola katalog paket bimbel, tryout akbar, kelas interaktif Zoom, penetapan harga tier, kuota peserta, dan hak akses fitur member CAT.</p>
            </div>
            <div class="flex shrink-0 items-center gap-2.5">
                <button class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-border-subtle bg-white px-3.5 text-[13px] font-medium text-on-surface shadow-sm transition-colors hover:bg-surface" type="button">
                    <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant">download</span>
                    <span>Export Katalog (CSV/PDF)</span>
                </button>
                <button class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-primary px-3.5 text-[13px] font-medium text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                    <span class="material-symbols-outlined text-[18px] leading-none">add</span>
                    <span>+ Buat Paket Baru</span>
                </button>
            </div>
        </div>
    </div>

    <!-- KPI CARDS -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Total Paket Aktif</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[18px] leading-none">layers</span>
                </div>
            </div>
            <div>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-[19px] leading-none font-bold tracking-tight text-on-surface">8</span>
                    <span class="text-[13px] font-normal text-on-surface-variant">Katalog</span>
                </div>
                <div class="mt-2.5 flex flex-wrap items-center gap-1.5 text-[12px]">
                    <span class="font-semibold text-primary">6 Berbayar • 2 Free</span>
                    <span class="text-border-subtle">•</span>
                    <span class="font-semibold text-pass-green">+2 bulan ini</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Total Siswa Terdaftar</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[18px] leading-none">group</span>
                </div>
            </div>
            <div>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-[19px] leading-none font-bold tracking-tight text-on-surface">28.450</span>
                    <span class="text-[13px] font-normal text-on-surface-variant">Siswa</span>
                </div>
                <div class="mt-2.5 flex items-center gap-1 text-[12px]">
                    <span class="material-symbols-outlined text-[16px] leading-none text-pass-green">trending_up</span>
                    <span class="font-semibold text-pass-green">+18.4%</span>
                    <span class="ml-0.5 text-[11px] text-on-surface-variant">MoM retensi</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Paket Terpopuler</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-status-ragu/10 text-status-ragu">
                    <span class="material-symbols-outlined text-[18px] leading-none">local_fire_department</span>
                </div>
            </div>
            <div>
                <div class="truncate text-[20px] leading-none font-bold tracking-tight text-primary">SKD Platinum VIP</div>
                <div class="mt-2.5 flex flex-wrap items-center gap-1.5 text-[12px]">
                    <span class="font-semibold text-on-surface">8.920 Siswa</span>
                    <span class="text-border-subtle">•</span>
                    <span class="font-semibold text-pass-green">Konversi 42%</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Estimasi Omzet Berjalan</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[18px] leading-none">payments</span>
                </div>
            </div>
            <div>
                <div class="truncate text-[19px] leading-none font-bold tracking-tight text-on-surface">Rp 342.800.000</div>
                <div class="mt-2.5 flex items-center gap-1.5 text-[12px]">
                    <span class="font-semibold text-pass-green">Target 92%</span>
                    <span class="text-border-subtle">•</span>
                    <span class="text-[11px] text-on-surface-variant">Mei 2025</span>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTER BAR -->
    <div class="space-y-4 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
        <div class="flex items-center justify-between gap-4 overflow-x-auto pb-1 lg:pb-0">
            <div class="flex shrink-0 items-center gap-1.5 rounded-lg bg-surface-subtle p-1">
                <button class="rounded-md bg-white px-3 py-1.5 text-[13px] font-bold text-primary shadow-sm transition-all" type="button">
                    Semua Paket <span class="ml-1 rounded-full bg-surface-subtle px-1.5 py-0.5 text-[11px]">12</span>
                </button>
                <button class="rounded-md px-3 py-1.5 text-[13px] font-medium text-on-surface-variant transition-all hover:text-on-surface" type="button">
                    Paket SKD CPNS <span class="ml-1 rounded-full bg-surface-subtle px-1.5 py-0.5 text-[11px]">6</span>
                </button>
                <button class="rounded-md px-3 py-1.5 text-[13px] font-medium text-on-surface-variant transition-all hover:text-on-surface" type="button">
                    Paket PPPK <span class="ml-1 rounded-full bg-surface-subtle px-1.5 py-0.5 text-[11px]">3</span>
                </button>
                <button class="rounded-md px-3 py-1.5 text-[13px] font-medium text-on-surface-variant transition-all hover:text-on-surface" type="button">
                    Paket Kedinasan <span class="ml-1 rounded-full bg-surface-subtle px-1.5 py-0.5 text-[11px]">3</span>
                </button>
                <button class="rounded-md px-3 py-1.5 text-[13px] font-medium text-on-surface-variant transition-all hover:text-on-surface" type="button">
                    Arsip / Non-Aktif <span class="ml-1 rounded-full bg-surface-subtle px-1.5 py-0.5 text-[11px]">2</span>
                </button>
            </div>
            <div class="flex shrink-0 items-center gap-2">
                <span class="text-[12px] text-on-surface-variant">Tampilan:</span>
                <div class="flex items-center rounded-lg bg-surface-subtle p-0.5">
                    <button class="rounded bg-white p-1.5 text-primary shadow-sm" title="Tampilan kartu" type="button">
                        <span class="material-symbols-outlined text-[18px]">grid_view</span>
                    </button>
                    <button class="rounded p-1.5 text-on-surface-variant/70 transition-colors hover:text-on-surface" title="Tampilan tabel" type="button">
                        <span class="material-symbols-outlined text-[18px]">view_list</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 pt-1 md:grid-cols-12">
            <div class="relative md:col-span-5">
                <span class="material-symbols-outlined absolute top-1/2 left-3 -translate-y-1/2 text-[18px] text-on-surface-variant/70">search</span>
                <input class="h-9 w-full rounded-lg border border-border-subtle bg-surface pr-4 pl-9 text-[13px] text-on-surface transition-all placeholder:text-on-surface-variant/60 focus:bg-white focus:ring-1 focus:ring-primary focus:outline-none" placeholder="Cari nama paket, kode SKU, atau kategori..." type="text">
            </div>
            <div class="md:col-span-2">
                <select class="h-9 w-full rounded-lg border border-border-subtle bg-white px-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                    <option>Semua Status</option>
                    <option>Aktif &amp; Siap Daftar</option>
                    <option>Draft / Segera Hadir</option>
                    <option>Kuota Habis</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <select class="h-9 w-full rounded-lg border border-border-subtle bg-white px-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                    <option>Semua Akses</option>
                    <option>Akses Selamanya</option>
                    <option>6 Bulan Aktif</option>
                    <option>12 Bulan (1 Tahun)</option>
                </select>
            </div>
            <div class="md:col-span-3">
                <select class="h-9 w-full rounded-lg border border-border-subtle bg-white px-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                    <option>Urutkan: Paling Populer (Peserta)</option>
                    <option>Harga Tertinggi ke Terendah</option>
                    <option>Harga Terendah ke Tertinggi</option>
                    <option>Paling Baru Dibuat</option>
                </select>
            </div>
        </div>
    </div>

    <!-- PACKAGE CARDS -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
        <!-- Paket Mandiri Freemium -->
        <div class="group flex flex-col justify-between overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm transition-all hover:shadow-md">
            <div class="relative h-32 w-full shrink-0 overflow-hidden border-b border-border-subtle/60 bg-gradient-to-br from-primary to-primary-dark">
                <span class="material-symbols-outlined absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-[56px] text-white/25">auto_stories</span>
                <span class="absolute top-3 left-3 rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-bold text-white backdrop-blur-sm">Gratis</span>
            </div>
            <div class="flex-1 space-y-4 p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="rounded bg-surface-subtle px-2 py-0.5 text-[11px] font-bold tracking-wider text-primary uppercase">SKD CPNS</span>
                        <span class="rounded bg-surface-subtle px-2 py-0.5 font-mono text-[10px] font-semibold text-on-surface-variant">PKT-FREE-01</span>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2 py-0.5 text-[11px] font-bold text-pass-green">
                        <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span>Aktif
                    </span>
                </div>
                <div>
                    <h2 class="text-[17px] leading-snug font-bold text-on-surface transition-colors group-hover:text-primary">Paket Mandiri Freemium</h2>
                    <p class="mt-0.5 text-[12px] text-on-surface-variant">Coba Gratis Tryout CAT Mandiri</p>
                </div>
                <div class="flex items-baseline justify-between rounded-lg border border-border-subtle/60 bg-surface-subtle/60 px-3 py-2.5">
                    <div>
                        <span class="text-[20px] font-bold text-primary">Rp 0</span>
                        <span class="block text-[11px] text-on-surface-variant">Akses Tanpa Biaya</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[13px] font-semibold text-on-surface">Unlimited</span>
                        <span class="block text-[11px] text-on-surface-variant">Masa Aktif 14 Hari</span>
                    </div>
                </div>
                <div>
                    <div class="mb-1.5 flex items-center justify-between text-[11px]">
                        <span class="flex items-center gap-1 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[15px] text-on-surface-variant/70">group</span>Terdaftar: <strong class="font-bold text-on-surface">14.200</strong> Siswa
                        </span>
                        <span class="font-semibold text-primary">Kuota Bebas</span>
                    </div>
                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-surface-subtle">
                        <div class="h-full w-full rounded-full bg-primary"></div>
                    </div>
                </div>
                <div class="space-y-2 pt-1">
                    <span class="block text-[11px] font-bold tracking-wider text-on-surface-variant/70 uppercase">Fasilitas Termasuk</span>
                    <ul class="space-y-1.5 text-[12px] text-on-surface-variant">
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span><strong class="text-on-surface">2x Tryout SKD CAT BKN</strong> standar simulasi resmi</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span>Pembahasan teks lengkap &amp; kunci jawaban</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span>Peringkat Ranking Nasional Realtime</span></li>
                        <li class="flex items-start gap-2 text-on-surface-variant/60"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px]">cancel</span><span class="line-through">Mentoring Zoom Live bersama Asesor</span></li>
                    </ul>
                </div>
            </div>
            <div class="flex items-center justify-between gap-2 border-t border-border-subtle/60 bg-surface-subtle/60 p-3.5">
                <div class="flex items-center gap-1">
                    <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant transition-colors hover:bg-surface hover:text-primary" title="Kelola Materi" type="button">
                        <span class="material-symbols-outlined text-[17px]">library_books</span>
                    </button>
                    <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant transition-colors hover:bg-surface hover:text-primary" title="Duplikasi" type="button">
                        <span class="material-symbols-outlined text-[17px]">content_copy</span>
                    </button>
                </div>
                <button class="flex items-center gap-1.5 rounded-lg bg-primary px-3 py-1.5 text-[12px] font-medium text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                    <span class="material-symbols-outlined text-[15px]">edit</span><span>Edit Paket</span>
                </button>
            </div>
        </div>

        <!-- SKD Reguler Intensif -->
        <div class="group flex flex-col justify-between overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm transition-all hover:shadow-md">
            <div class="relative h-32 w-full shrink-0 overflow-hidden border-b border-border-subtle/60 bg-gradient-to-br from-tiu-blue to-primary-dark">
                <span class="material-symbols-outlined absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-[56px] text-white/25">menu_book</span>
                <span class="absolute top-3 left-3 rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-bold text-white backdrop-blur-sm">Best Seller</span>
            </div>
            <div class="flex-1 space-y-4 p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="rounded bg-surface-subtle px-2 py-0.5 text-[11px] font-bold tracking-wider text-primary uppercase">SKD CPNS</span>
                        <span class="rounded bg-surface-subtle px-2 py-0.5 font-mono text-[10px] font-semibold text-on-surface-variant">PKT-SKD-REG</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="rounded bg-status-ragu/15 px-2 py-0.5 text-[10px] font-bold text-status-ragu">Hemat 40%</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2 py-0.5 text-[11px] font-bold text-pass-green">
                            <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span>Best Seller
                        </span>
                    </div>
                </div>
                <div>
                    <h2 class="text-[17px] leading-snug font-bold text-on-surface transition-colors group-hover:text-primary">SKD Reguler Intensif</h2>
                    <p class="mt-0.5 text-[12px] text-on-surface-variant">Kurikulum Lengkap Lolos Passing Grade</p>
                </div>
                <div class="flex items-baseline justify-between rounded-lg border border-border-subtle/60 bg-surface-subtle/60 px-3 py-2.5">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-[20px] font-bold text-primary">Rp 149.000</span>
                            <span class="text-[12px] text-on-surface-variant/60 line-through">Rp 249.000</span>
                        </div>
                        <span class="block text-[11px] font-semibold text-status-ragu">Hemat Rp 100.000</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[13px] font-semibold text-on-surface">6 Bulan</span>
                        <span class="block text-[11px] text-on-surface-variant">Garansi Update Soal</span>
                    </div>
                </div>
                <div>
                    <div class="mb-1.5 flex items-center justify-between text-[11px]">
                        <span class="flex items-center gap-1 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[15px] text-on-surface-variant/70">group</span>Terisi: <strong class="font-bold text-on-surface">6.840</strong> / 10.000 Slot
                        </span>
                        <span class="font-semibold text-on-surface-variant">68.4%</span>
                    </div>
                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-surface-subtle">
                        <div class="h-full rounded-full bg-primary" style="width: 68.4%"></div>
                    </div>
                </div>
                <div class="space-y-2 pt-1">
                    <span class="block text-[11px] font-bold tracking-wider text-on-surface-variant/70 uppercase">Fasilitas Termasuk</span>
                    <ul class="space-y-1.5 text-[12px] text-on-surface-variant">
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span><strong class="text-on-surface">15x Tryout CAT Sistem BKN</strong> (TWK, TIU, TKP)</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span>Bank Soal 5.000+ Butir &amp; Pembahasan Video</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span>Modul E-Book PDF Resmi Rangkuman Materi</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span>Grup Diskusi Telegram Komunitas Pejuang</span></li>
                    </ul>
                </div>
            </div>
            <div class="flex items-center justify-between gap-2 border-t border-border-subtle/60 bg-surface-subtle/60 p-3.5">
                <div class="flex items-center gap-1">
                    <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant transition-colors hover:bg-surface hover:text-primary" title="Kelola Materi" type="button">
                        <span class="material-symbols-outlined text-[17px]">library_books</span>
                    </button>
                    <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant transition-colors hover:bg-surface hover:text-primary" title="Duplikasi" type="button">
                        <span class="material-symbols-outlined text-[17px]">content_copy</span>
                    </button>
                </div>
                <button class="flex items-center gap-1.5 rounded-lg bg-primary px-3 py-1.5 text-[12px] font-medium text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                    <span class="material-symbols-outlined text-[15px]">edit</span><span>Edit Paket</span>
                </button>
            </div>
        </div>

        <!-- SKD Platinum VIP (unggulan) -->
        <div class="group flex flex-col justify-between overflow-hidden rounded-xl border-2 border-primary/30 bg-white shadow-sm transition-all hover:shadow-md">
            <div class="relative h-32 w-full shrink-0 overflow-hidden border-b border-primary/20 bg-gradient-to-br from-status-ragu to-secondary">
                <span class="material-symbols-outlined absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-[56px] text-white/30">workspace_premium</span>
                <span class="absolute top-3 left-3 rounded-full bg-white/20 px-2.5 py-0.5 text-[10px] font-bold text-white backdrop-blur-sm">Flagship</span>
            </div>
            <div class="flex-1 space-y-4 p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="rounded bg-primary-light px-2 py-0.5 text-[11px] font-bold tracking-wider text-primary uppercase">VIP Flagship</span>
                        <span class="rounded bg-surface-subtle px-2 py-0.5 font-mono text-[10px] font-semibold text-on-surface-variant">PKT-SKD-VIP</span>
                    </div>
                    <span class="flex items-center gap-1 rounded-full bg-status-ragu/15 px-2 py-0.5 text-[10px] font-bold text-status-ragu">
                        <span class="h-1.5 w-1.5 rounded-full bg-status-ragu"></span>Sisa 150 Slot
                    </span>
                </div>
                <div>
                    <h2 class="text-[17px] leading-snug font-bold text-on-surface transition-colors group-hover:text-primary">SKD Platinum VIP + Mentoring</h2>
                    <p class="mt-0.5 text-[12px] text-on-surface-variant">Mentoring Intensif Eks-Asesor BKN</p>
                </div>
                <div class="flex items-baseline justify-between rounded-lg border border-primary/15 bg-primary-light/50 px-3 py-2.5">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-[20px] font-bold text-primary">Rp 299.000</span>
                            <span class="text-[12px] text-on-surface-variant/60 line-through">Rp 499.000</span>
                        </div>
                        <span class="block text-[11px] font-semibold text-status-ragu">Paket All-Inclusive 1 Tahun</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[13px] font-semibold text-on-surface">12 Bulan</span>
                        <span class="block text-[11px] text-on-surface-variant">Sampai Lolos SKD</span>
                    </div>
                </div>
                <div>
                    <div class="mb-1.5 flex items-center justify-between text-[11px]">
                        <span class="flex items-center gap-1 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[15px] text-on-surface-variant/70">group</span>Terisi: <strong class="font-bold text-on-surface">2.850</strong> / 3.000 Siswa
                        </span>
                        <span class="font-bold text-status-ragu">95.0% (Kritis)</span>
                    </div>
                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-surface-subtle">
                        <div class="h-full rounded-full bg-status-ragu" style="width: 95%"></div>
                    </div>
                </div>
                <div class="space-y-2 pt-1">
                    <span class="block text-[11px] font-bold tracking-wider text-on-surface-variant/70 uppercase">Fasilitas Eksekutif VIP</span>
                    <ul class="space-y-1.5 text-[12px] text-on-surface-variant">
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span><strong class="text-on-surface">30x Tryout CAT Prediksi 2025</strong> adaptif</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span><strong class="text-on-surface">12x Sesi Zoom Live</strong> bersama Master Tutor BKN</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span>Klinik Tanya Tutor 1-on-1 via Bot AI &amp; Chat VIP</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span>Garansi Perpanjangan Gratis jika belum tembus</span></li>
                    </ul>
                </div>
            </div>
            <div class="flex items-center justify-between gap-2 border-t border-border-subtle/60 bg-surface-subtle/60 p-3.5">
                <div class="flex items-center gap-1">
                    <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant transition-colors hover:bg-surface hover:text-primary" title="Jadwal Zoom" type="button">
                        <span class="material-symbols-outlined text-[17px]">videocam</span>
                    </button>
                    <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant transition-colors hover:bg-surface hover:text-primary" title="Duplikasi" type="button">
                        <span class="material-symbols-outlined text-[17px]">content_copy</span>
                    </button>
                </div>
                <button class="flex items-center gap-1.5 rounded-lg bg-primary px-3 py-1.5 text-[12px] font-medium text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                    <span class="material-symbols-outlined text-[15px]">edit</span><span>Edit Paket</span>
                </button>
            </div>
        </div>

        <!-- PPPK Guru & Teknis -->
        <div class="group flex flex-col justify-between overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm transition-all hover:shadow-md">
            <div class="relative h-32 w-full shrink-0 overflow-hidden border-b border-border-subtle/60 bg-gradient-to-br from-tiu-blue to-tertiary">
                <span class="material-symbols-outlined absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-[56px] text-white/25">school</span>
                <span class="absolute top-3 left-3 rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-bold text-white backdrop-blur-sm">PPPK 2025</span>
            </div>
            <div class="flex-1 space-y-4 p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="rounded bg-tiu-blue/10 px-2 py-0.5 text-[11px] font-bold tracking-wider text-tiu-blue uppercase">PPPK 2025</span>
                        <span class="rounded bg-surface-subtle px-2 py-0.5 font-mono text-[10px] font-semibold text-on-surface-variant">PKT-PPPK-02</span>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2 py-0.5 text-[11px] font-bold text-pass-green">
                        <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span>Aktif
                    </span>
                </div>
                <div>
                    <h2 class="text-[17px] leading-snug font-bold text-on-surface transition-colors group-hover:text-primary">Paket Khusus PPPK Guru &amp; Teknis</h2>
                    <p class="mt-0.5 text-[12px] text-on-surface-variant">Kompetensi Teknis, Manajerial &amp; Sosio-Kultural</p>
                </div>
                <div class="flex items-baseline justify-between rounded-lg border border-border-subtle/60 bg-surface-subtle/60 px-3 py-2.5">
                    <div>
                        <span class="text-[20px] font-bold text-primary">Rp 189.000</span>
                        <span class="block text-[11px] text-on-surface-variant">Harga Reguler</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[13px] font-semibold text-on-surface">6 Bulan</span>
                        <span class="block text-[11px] text-on-surface-variant">Sertifikat Kelulusan</span>
                    </div>
                </div>
                <div>
                    <div class="mb-1.5 flex items-center justify-between text-[11px]">
                        <span class="flex items-center gap-1 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[15px] text-on-surface-variant/70">group</span>Terisi: <strong class="font-bold text-on-surface">1.820</strong> / 5.000 Kuota
                        </span>
                        <span class="font-semibold text-on-surface-variant">36.4%</span>
                    </div>
                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-surface-subtle">
                        <div class="h-full rounded-full bg-primary" style="width: 36.4%"></div>
                    </div>
                </div>
                <div class="space-y-2 pt-1">
                    <span class="block text-[11px] font-bold tracking-wider text-on-surface-variant/70 uppercase">Fasilitas Termasuk</span>
                    <ul class="space-y-1.5 text-[12px] text-on-surface-variant">
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span>10x Simulasi Khusus Manajerial &amp; Sosio-Kultural</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span>Modul Latihan Wawancara CAT Berbasis Waktu</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span>Bank Soal Pedagogik &amp; Teknis Spesifik</span></li>
                    </ul>
                </div>
            </div>
            <div class="flex items-center justify-between gap-2 border-t border-border-subtle/60 bg-surface-subtle/60 p-3.5">
                <div class="flex items-center gap-1">
                    <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant transition-colors hover:bg-surface hover:text-primary" title="Kelola Soal" type="button">
                        <span class="material-symbols-outlined text-[17px]">library_books</span>
                    </button>
                    <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant transition-colors hover:bg-surface hover:text-primary" title="Duplikasi" type="button">
                        <span class="material-symbols-outlined text-[17px]">content_copy</span>
                    </button>
                </div>
                <button class="flex items-center gap-1.5 rounded-lg bg-primary px-3 py-1.5 text-[12px] font-medium text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                    <span class="material-symbols-outlined text-[15px]">edit</span><span>Edit Paket</span>
                </button>
            </div>
        </div>

        <!-- Mastery Kedinasan (draft) -->
        <div class="group flex flex-col justify-between overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm transition-all hover:shadow-md">
            <div class="relative h-32 w-full shrink-0 overflow-hidden border-b border-border-subtle/60 bg-gradient-to-br from-primary/70 to-tiu-blue/70">
                <span class="material-symbols-outlined absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-[56px] text-white/25">account_balance</span>
                <span class="absolute top-3 left-3 rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-bold text-white backdrop-blur-sm">Draft</span>
            </div>
            <div class="flex-1 space-y-4 p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="rounded bg-surface-subtle px-2 py-0.5 text-[11px] font-bold tracking-wider text-primary uppercase">Sekolah Kedinasan</span>
                        <span class="rounded bg-surface-subtle px-2 py-0.5 font-mono text-[10px] font-semibold text-on-surface-variant">PKT-KEDINASAN</span>
                    </div>
                    <span class="rounded-full bg-surface-subtle px-2.5 py-0.5 text-[11px] font-medium text-on-surface-variant">Draft / Siap Rilis</span>
                </div>
                <div>
                    <h2 class="text-[17px] leading-snug font-bold text-on-surface transition-colors group-hover:text-primary">Mastery Kedinasan (IPDN/STAN)</h2>
                    <p class="mt-0.5 text-[12px] text-on-surface-variant">Persiapan SKD &amp; Tes Kemampuan Akademik</p>
                </div>
                <div class="flex items-baseline justify-between rounded-lg border border-border-subtle/60 bg-surface-subtle/60 px-3 py-2.5">
                    <div>
                        <span class="text-[20px] font-bold text-primary">Rp 349.000</span>
                        <span class="block text-[11px] text-on-surface-variant">Rilis Target Juni 2025</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[13px] font-semibold text-on-surface">1.500 Kuota</span>
                        <span class="block text-[11px] text-on-surface-variant">Batch Eksklusif</span>
                    </div>
                </div>
                <div>
                    <div class="mb-1.5 flex items-center justify-between text-[11px]">
                        <span class="flex items-center gap-1 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[15px] text-on-surface-variant/70">hourglass_top</span>Status: <strong class="font-bold text-on-surface">Dalam Tinjauan Konten</strong>
                        </span>
                        <span class="font-semibold text-on-surface-variant/60">0 Peserta</span>
                    </div>
                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-surface-subtle">
                        <div class="h-full w-0 rounded-full bg-border-subtle"></div>
                    </div>
                </div>
                <div class="space-y-2 pt-1">
                    <span class="block text-[11px] font-bold tracking-wider text-on-surface-variant/70 uppercase">Fasilitas Rencana</span>
                    <ul class="space-y-1.5 text-[12px] text-on-surface-variant">
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span>Modul TPA &amp; TBI Khusus SPMB PKN STAN</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span>Simulasi CAT BKN Poltekip, Poltekim &amp; STIS</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-pass-green">check_circle</span><span>Panduan Samapta &amp; Tes Kesehatan Fisik</span></li>
                    </ul>
                </div>
            </div>
            <div class="flex items-center justify-between gap-2 border-t border-border-subtle/60 bg-surface-subtle/60 p-3.5">
                <div class="flex items-center gap-1">
                    <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant transition-colors hover:bg-surface hover:text-primary" title="Publikasikan" type="button">
                        <span class="material-symbols-outlined text-[17px]">publish</span>
                    </button>
                    <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant transition-colors hover:bg-surface hover:text-primary" title="Duplikasi" type="button">
                        <span class="material-symbols-outlined text-[17px]">content_copy</span>
                    </button>
                </div>
                <button class="flex items-center gap-1.5 rounded-lg bg-on-surface px-3 py-1.5 text-[12px] font-medium text-white shadow-sm transition-colors hover:bg-primary" type="button">
                    <span class="material-symbols-outlined text-[15px]">edit</span><span>Lengkapi Draft</span>
                </button>
            </div>
        </div>

        <!-- Tambah paket -->
        <button class="group flex min-h-[380px] cursor-pointer flex-col items-center justify-center gap-3 rounded-xl border-2 border-dashed border-border-subtle bg-surface-subtle/50 p-6 text-center transition-all hover:border-primary/50 hover:bg-surface-subtle" type="button">
            <div class="flex h-14 w-14 items-center justify-center rounded-full border border-border-subtle bg-white text-primary shadow-sm transition-transform group-hover:scale-110">
                <span class="material-symbols-outlined text-[28px]">add</span>
            </div>
            <div>
                <span class="block text-[16px] font-bold text-on-surface">Tambah Paket Bimbingan Belajar</span>
                <p class="mt-1 max-w-xs text-[13px] text-on-surface-variant">Konfigurasikan bundel tryout baru, penetapan harga promo, atau materi privat Zoom khusus.</p>
            </div>
            <span class="mt-1 inline-flex items-center gap-1 text-[13px] font-bold text-primary group-hover:underline">
                Buka Editor Paket <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
            </span>
        </button>
    </div>

    <!-- DISTRIBUSI PENDAPATAN -->
    <div class="space-y-4 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-subtle pb-3">
            <div>
                <h2 class="text-[15px] font-bold text-on-surface">Matriks Distribusi Pendapatan per Kategori Paket</h2>
                <p class="mt-0.5 text-[12px] text-on-surface-variant">Laporan konversi dan transaksi bersih dari total 28.450 member ASNVERSE</p>
            </div>
            <button class="rounded-lg bg-surface-subtle px-3 py-1.5 text-[12px] font-medium text-on-surface-variant transition-colors hover:bg-border-subtle" type="button">Filter: 30 Hari Terakhir</button>
        </div>

        <div class="grid grid-cols-1 gap-6 pt-1 lg:grid-cols-3">
            <div class="space-y-4 lg:col-span-2">
                <div>
                    <div class="mb-1 flex justify-between text-[12px]">
                        <span class="flex items-center gap-1.5 font-bold text-primary">
                            <span class="h-2.5 w-2.5 rounded-full bg-primary"></span>SKD CPNS (Platinum &amp; Reguler)
                        </span>
                        <span class="font-semibold text-on-surface">Rp 264.400.000 (77.1%)</span>
                    </div>
                    <div class="h-3 w-full overflow-hidden rounded-full bg-surface-subtle">
                        <div class="h-full rounded-full bg-primary" style="width: 77.1%"></div>
                    </div>
                </div>
                <div>
                    <div class="mb-1 flex justify-between text-[12px]">
                        <span class="flex items-center gap-1.5 font-bold text-on-primary-container">
                            <span class="h-2.5 w-2.5 rounded-full bg-on-primary-container"></span>PPPK Guru &amp; Tenaga Teknis
                        </span>
                        <span class="font-semibold text-on-surface">Rp 51.600.000 (15.1%)</span>
                    </div>
                    <div class="h-3 w-full overflow-hidden rounded-full bg-surface-subtle">
                        <div class="h-full rounded-full bg-on-primary-container" style="width: 15.1%"></div>
                    </div>
                </div>
                <div>
                    <div class="mb-1 flex justify-between text-[12px]">
                        <span class="flex items-center gap-1.5 font-bold text-status-ragu">
                            <span class="h-2.5 w-2.5 rounded-full bg-status-ragu"></span>Sekolah Kedinasan (Early Access)
                        </span>
                        <span class="font-semibold text-on-surface">Rp 26.800.000 (7.8%)</span>
                    </div>
                    <div class="h-3 w-full overflow-hidden rounded-full bg-surface-subtle">
                        <div class="h-full rounded-full bg-status-ragu" style="width: 7.8%"></div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col justify-between rounded-xl border border-border-subtle bg-surface-subtle/60 p-4">
                <div class="space-y-1.5">
                    <span class="block text-[11px] font-bold tracking-wider text-on-surface-variant/70 uppercase">Insight AI Marketing</span>
                    <p class="text-[12px] leading-relaxed text-on-surface-variant">
                        Bundling sesi <strong class="font-semibold text-primary">Mentoring Zoom 12x</strong> pada paket Platinum meningkatkan
                        <span class="font-semibold text-primary">Average Order Value (AOV) sebesar 104%</span> dibandingkan paket reguler tanpa tatap muka.
                    </p>
                </div>
                <div class="mt-3 flex items-center gap-2 border-t border-border-subtle pt-3 text-[12px] font-semibold text-primary">
                    <span class="material-symbols-outlined text-[17px] text-pass-green">verified</span>
                    <span>Rekomendasi: Tambah kuota batch 2 VIP</span>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
