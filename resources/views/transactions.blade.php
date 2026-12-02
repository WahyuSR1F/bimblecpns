<x-layouts.app>
    <!-- PAGE TITLE BAR -->
    <div class="flex flex-col gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Riwayat Transaksi &amp; Manajemen Langganan</h1>
                <span class="inline-flex items-center gap-1 rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-0.5 text-[11px] font-semibold text-pass-green">
                    <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span>
                    Otomatisasi Midtrans BKN
                </span>
            </div>
            <p class="mt-1 text-[12px] text-on-surface-variant">Monitoring transaksi real-time, status pembayaran, serta pencatatan hak akses modul tryout CAT secara konsisten.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <button class="inline-flex h-9 items-center gap-2 rounded-lg border border-border-subtle bg-white px-3.5 text-[13px] font-medium text-on-surface shadow-sm transition-colors hover:bg-surface" type="button">
                <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant">calendar_month</span>
                <span>30 Hari Terakhir</span>
                <span class="material-symbols-outlined text-[15px] leading-none text-on-surface-variant/70">expand_more</span>
            </button>
            <button class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-border-subtle bg-white px-3.5 text-[13px] font-medium text-on-surface shadow-sm transition-colors hover:bg-surface" type="button">
                <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant">download</span>
                <span>Export Rekap (CSV/XLSX)</span>
            </button>
        </div>
    </div>

    <!-- KPI CARDS -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Omzet -->
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Total Omzet Bulan Ini</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[18px] leading-none">payments</span>
                </div>
            </div>
            <div>
                <div class="truncate text-[19px] leading-none font-bold tracking-tight text-on-surface">Rp 342.800.000</div>
                <div class="mt-2.5 flex items-center gap-1.5 text-[12px]">
                    <span class="inline-flex items-center gap-0.5 font-semibold text-pass-green">
                        <span class="material-symbols-outlined text-[15px] leading-none">trending_up</span>+18.4% MoM
                    </span>
                    <span class="text-border-subtle">•</span>
                    <span class="text-[11px] text-on-surface-variant">vs target 320jt</span>
                </div>
            </div>
        </div>

        <!-- Transaksi Berhasil -->
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Transaksi Berhasil</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-pass-green/10 text-pass-green">
                    <span class="material-symbols-outlined text-[18px] leading-none">check_circle</span>
                </div>
            </div>
            <div>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-[19px] leading-none font-bold tracking-tight text-on-surface">1.428</span>
                    <span class="text-[13px] font-normal text-on-surface-variant">Transaksi</span>
                </div>
                <div class="mt-2.5 flex items-center gap-1.5 text-[12px]">
                    <span class="font-semibold text-pass-green">Konversi 94.2%</span>
                    <span class="text-border-subtle">•</span>
                    <span class="text-[11px] text-on-surface-variant">+112 hari ini</span>
                </div>
            </div>
        </div>

        <!-- Menunggu Pembayaran -->
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Menunggu Pembayaran</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-status-ragu/10 text-status-ragu">
                    <span class="material-symbols-outlined text-[18px] leading-none">schedule</span>
                </div>
            </div>
            <div>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-[19px] leading-none font-bold tracking-tight text-on-surface">34</span>
                    <span class="text-[13px] font-normal text-on-surface-variant">Pending</span>
                </div>
                <div class="mt-2.5 flex items-center gap-1.5 text-[12px]">
                    <span class="font-semibold text-status-ragu">Butuh Follow-up WA</span>
                    <span class="text-border-subtle">•</span>
                    <span class="text-[11px] text-on-surface-variant">Exp &lt; 2 jam</span>
                </div>
            </div>
        </div>

        <!-- Gagal / Kedaluwarsa -->
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Gagal / Kedaluwarsa</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg border border-fail-red/20 bg-fail-red/10 text-fail-red">
                    <span class="material-symbols-outlined text-[18px] leading-none">cancel</span>
                </div>
            </div>
            <div>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-[19px] leading-none font-bold tracking-tight text-on-surface">12</span>
                    <span class="text-[13px] font-normal text-on-surface-variant">Transaksi</span>
                </div>
                <div class="mt-2.5 flex items-center gap-1.5 text-[12px]">
                    <span class="font-medium text-on-surface-variant">Auto-cleanup Sistem</span>
                    <span class="text-border-subtle">•</span>
                    <span class="text-[11px] text-on-surface-variant">0.8% rasio</span>
                </div>
            </div>
        </div>
    </div>

    <!-- DATA TABLE & FILTER -->
    <div class="flex flex-col overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm">
        <!-- Status Tabs -->
        <div class="flex flex-col justify-between gap-4 border-b border-border-subtle px-5 pt-4 md:flex-row md:items-center">
            <div class="flex flex-wrap items-center gap-1">
                <button class="flex items-center gap-2 border-b-2 border-primary px-3.5 py-2.5 text-[13px] font-bold text-primary" type="button">
                    <span>Semua Transaksi</span>
                    <span class="rounded-full bg-primary px-1.5 py-0.5 text-[11px] leading-none font-bold text-white">1.474</span>
                </button>
                <button class="flex items-center gap-2 border-b-2 border-transparent px-3.5 py-2.5 text-[13px] font-semibold text-on-surface-variant transition-colors hover:border-border-subtle hover:text-on-surface" type="button">
                    <span>Berhasil</span>
                    <span class="rounded-full bg-pass-green/15 px-1.5 py-0.5 text-[11px] leading-none font-semibold text-pass-green">1.428</span>
                </button>
                <button class="flex items-center gap-2 border-b-2 border-transparent px-3.5 py-2.5 text-[13px] font-semibold text-on-surface-variant transition-colors hover:border-border-subtle hover:text-on-surface" type="button">
                    <span>Pending / Menunggu</span>
                    <span class="rounded-full bg-status-ragu/15 px-1.5 py-0.5 text-[11px] leading-none font-semibold text-status-ragu">34</span>
                </button>
                <button class="flex items-center gap-2 border-b-2 border-transparent px-3.5 py-2.5 text-[13px] font-semibold text-on-surface-variant transition-colors hover:border-border-subtle hover:text-on-surface" type="button">
                    <span>Gagal / Expired</span>
                    <span class="rounded-full bg-surface-subtle px-1.5 py-0.5 text-[11px] leading-none font-semibold text-on-surface-variant">12</span>
                </button>
            </div>
            <div class="flex items-center gap-2 pb-2.5 text-[12px] text-on-surface-variant">
                <span>Tampilkan:</span>
                <select class="h-8 rounded-lg border border-border-subtle bg-surface px-2.5 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                    <option>25 per halaman</option>
                    <option>50 per halaman</option>
                    <option>100 per halaman</option>
                </select>
            </div>
        </div>

        <!-- Filter Inputs -->
        <div class="flex flex-col justify-between gap-3 border-b border-border-subtle bg-surface-subtle/60 p-4 md:flex-row md:items-center">
            <div class="relative max-w-md flex-1">
                <span class="material-symbols-outlined absolute top-1/2 left-2.5 -translate-y-1/2 text-[17px] leading-none text-on-surface-variant/70">search</span>
                <input class="h-8 w-full rounded-lg border border-border-subtle bg-white pr-3 pl-8 text-[12px] text-on-surface transition-all placeholder:text-on-surface-variant/60 focus:ring-1 focus:ring-primary focus:outline-none" placeholder="Cari ID Transaksi, Nama, NIK, atau Email..." type="text">
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <select class="h-8 rounded-lg border border-border-subtle bg-white px-2.5 text-[12px] font-medium text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                    <option>Semua Metode Pembayaran</option>
                    <option>QRIS Midtrans</option>
                    <option>BCA Virtual Account</option>
                    <option>Mandiri Virtual Account</option>
                    <option>BRI Virtual Account</option>
                    <option>BNI Virtual Account</option>
                    <option>GoPay / ShopeePay</option>
                </select>
                <select class="h-8 rounded-lg border border-border-subtle bg-white px-2.5 text-[12px] font-medium text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                    <option>Semua Paket</option>
                    <option>SKD Platinum VIP</option>
                    <option>Paket Mandiri Freemium</option>
                    <option>SKD Reguler Intensif</option>
                    <option>Kedinasan VIP Terpadu</option>
                    <option>PPPK Teknis &amp; Guru</option>
                </select>
                <button class="flex h-8 items-center gap-1.5 rounded-lg border border-border-subtle bg-white px-2.5 text-[12px] font-medium text-on-surface transition-colors hover:bg-surface" type="button">
                    <span class="material-symbols-outlined text-[15px] text-on-surface-variant">sort</span>
                    <span>Terbaru</span>
                </button>
                <button class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant/70 transition-colors hover:bg-surface hover:text-on-surface" title="Reset Filter" type="button">
                    <span class="material-symbols-outlined text-[17px]">refresh</span>
                </button>
            </div>
        </div>

        <!-- TABLE -->
        <div class="w-full overflow-x-auto">
            <table class="w-full border-collapse text-left text-[13px]">
                <thead>
                    <tr class="border-b border-border-subtle bg-surface-subtle text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">
                        <th class="px-4 py-3 font-semibold">ID Transaksi &amp; Waktu</th>
                        <th class="px-4 py-3 font-semibold">Nama Peserta &amp; Kontak</th>
                        <th class="px-4 py-3 font-semibold">Paket Pembelian</th>
                        <th class="px-4 py-3 font-semibold">Kanal Pembayaran &amp; VA</th>
                        <th class="px-4 py-3 font-semibold">Total Bayar</th>
                        <th class="px-4 py-3 font-semibold">Status Pembayaran</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    <!-- Row 1: berhasil -->
                    <tr class="transition-colors hover:bg-surface-subtle/50">
                        <td class="px-4 py-3 font-mono text-[12px] font-semibold text-on-surface-variant">
                            <div class="font-bold text-primary">#TRX-2025-8841</div>
                            <div class="mt-0.5 font-sans text-[11px] font-normal text-on-surface-variant/70">28 Okt 2025 • 14:32 WIB</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2.5">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-primary/15 bg-primary-light text-[11px] font-bold text-primary">SR</div>
                                <div>
                                    <div class="text-[13px] leading-tight font-bold text-on-surface">Siti Rahmawati</div>
                                    <div class="text-[11px] text-on-surface-variant">siti.rahmawati@gmail.com • NIK: 3201************</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-on-surface">SKD Platinum VIP (12 Bln)</div>
                            <span class="inline-flex rounded bg-surface-subtle px-1.5 py-0.5 font-mono text-[10px] font-bold text-primary">SKU-SKD-VIP12</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-on-surface">QRIS Midtrans</div>
                            <div class="font-mono text-[11px] text-on-surface-variant/70">NMID: ID1020048821</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-bold text-on-surface">Rp 299.000</div>
                            <div class="text-[11px] font-medium text-pass-green">Diskon: -Rp 50.000</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-0.5 text-[11px] font-bold text-pass-green">
                                <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span>Berhasil Aktif
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1">
                                <button class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-[12px] font-semibold text-primary transition-colors hover:bg-primary-light" title="Lihat Invoice" type="button">
                                    <span class="material-symbols-outlined text-[16px] leading-none">receipt_long</span>
                                    <span>Invoice</span>
                                </button>
                                <button class="flex h-7 w-7 items-center justify-center rounded-lg text-on-surface-variant/70 transition-colors hover:bg-surface hover:text-on-surface" title="Kirim Bukti WhatsApp" type="button">
                                    <span class="material-symbols-outlined text-[16px]">send</span>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Row 2: pending -->
                    <tr class="transition-colors hover:bg-surface-subtle/50">
                        <td class="px-4 py-3 font-mono text-[12px] font-semibold text-on-surface-variant">
                            <div class="font-bold text-on-surface">#TRX-2025-8840</div>
                            <div class="mt-0.5 font-sans text-[11px] font-normal text-on-surface-variant/70">28 Okt 2025 • 14:10 WIB</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2.5">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-status-ragu/15 text-[11px] font-bold text-status-ragu">DP</div>
                                <div>
                                    <div class="text-[13px] leading-tight font-bold text-on-surface">Dimas Prasetyo</div>
                                    <div class="text-[11px] text-on-surface-variant">dimas.prasetyo@yahoo.com • NIK: 3374************</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-on-surface">Paket Mandiri Freemium Plus</div>
                            <span class="inline-flex rounded bg-surface-subtle px-1.5 py-0.5 font-mono text-[10px] font-bold text-on-surface-variant">SKU-MDR-FREEP</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-on-surface">BCA Virtual Account</div>
                            <div class="font-mono text-[11px] text-on-surface-variant">70012089441029</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-bold text-on-surface">Rp 129.000</div>
                            <div class="text-[11px] text-on-surface-variant/70">Harga Pas</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-status-ragu/30 bg-status-ragu/10 px-2.5 py-0.5 text-[11px] font-bold text-status-ragu">
                                <span class="h-1.5 w-1.5 rounded-full bg-status-ragu"></span>Pending (1j 48m)
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1">
                                <button class="inline-flex items-center gap-1 rounded-lg bg-primary px-2.5 py-1 text-[12px] font-semibold text-white shadow-sm transition-colors hover:bg-primary-dark" title="Verifikasi Manual Akses" type="button">
                                    <span class="material-symbols-outlined text-[15px] leading-none">bolt</span>
                                    <span>Verifikasi</span>
                                </button>
                                <button class="flex h-7 w-7 items-center justify-center rounded-lg text-on-surface-variant/70 transition-colors hover:bg-surface hover:text-on-surface" title="Kirim Pengingat WA" type="button">
                                    <span class="material-symbols-outlined text-[16px]">chat</span>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Row 3: berhasil -->
                    <tr class="transition-colors hover:bg-surface-subtle/50">
                        <td class="px-4 py-3 font-mono text-[12px] font-semibold text-on-surface-variant">
                            <div class="font-bold text-primary">#TRX-2025-8839</div>
                            <div class="mt-0.5 font-sans text-[11px] font-normal text-on-surface-variant/70">28 Okt 2025 • 13:45 WIB</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2.5">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary text-[11px] font-bold text-white">RP</div>
                                <div>
                                    <div class="text-[13px] leading-tight font-bold text-on-surface">Rizky Pratama</div>
                                    <div class="text-[11px] text-on-surface-variant">rizky.pratama@gmail.com • NIK: 3175************</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-on-surface">SKD Reguler Intensif (6 Bln)</div>
                            <span class="inline-flex rounded bg-surface-subtle px-1.5 py-0.5 font-mono text-[10px] font-bold text-primary">SKU-SKD-REG6</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-on-surface">Mandiri Virtual Account</div>
                            <div class="font-mono text-[11px] text-on-surface-variant">88708892100839</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-bold text-on-surface">Rp 189.000</div>
                            <div class="text-[11px] font-medium text-pass-green">Kupon: -Rp 20.000</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-0.5 text-[11px] font-bold text-pass-green">
                                <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span>Berhasil Aktif
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1">
                                <button class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-[12px] font-semibold text-primary transition-colors hover:bg-primary-light" type="button">
                                    <span class="material-symbols-outlined text-[16px] leading-none">receipt_long</span>
                                    <span>Invoice</span>
                                </button>
                                <button class="flex h-7 w-7 items-center justify-center rounded-lg text-on-surface-variant/70 transition-colors hover:bg-surface hover:text-on-surface" title="Kirim Bukti" type="button">
                                    <span class="material-symbols-outlined text-[16px]">send</span>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Row 4: berhasil -->
                    <tr class="transition-colors hover:bg-surface-subtle/50">
                        <td class="px-4 py-3 font-mono text-[12px] font-semibold text-on-surface-variant">
                            <div class="font-bold text-primary">#TRX-2025-8838</div>
                            <div class="mt-0.5 font-sans text-[11px] font-normal text-on-surface-variant/70">28 Okt 2025 • 12:18 WIB</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2.5">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-tiu-blue/15 text-[11px] font-bold text-tiu-blue">AW</div>
                                <div>
                                    <div class="text-[13px] leading-tight font-bold text-on-surface">Anisa Widya</div>
                                    <div class="text-[11px] text-on-surface-variant">anisa.widya@ugm.ac.id • NIK: 3471************</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-on-surface">Kedinasan VIP Terpadu (STAN/IPDN)</div>
                            <span class="inline-flex rounded bg-surface-subtle px-1.5 py-0.5 font-mono text-[10px] font-bold text-primary">SKU-KEDIN-TERPADU</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-on-surface">BRI Virtual Account</div>
                            <div class="font-mono text-[11px] text-on-surface-variant">26215004883811</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-bold text-on-surface">Rp 379.000</div>
                            <div class="text-[11px] font-medium text-pass-green">Diskon: -Rp 40.000</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-0.5 text-[11px] font-bold text-pass-green">
                                <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span>Berhasil Aktif
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1">
                                <button class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-[12px] font-semibold text-primary transition-colors hover:bg-primary-light" type="button">
                                    <span class="material-symbols-outlined text-[16px] leading-none">receipt_long</span>
                                    <span>Invoice</span>
                                </button>
                                <button class="flex h-7 w-7 items-center justify-center rounded-lg text-on-surface-variant/70 transition-colors hover:bg-surface hover:text-on-surface" title="Kirim Bukti" type="button">
                                    <span class="material-symbols-outlined text-[16px]">send</span>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Row 5: kedaluwarsa -->
                    <tr class="transition-colors hover:bg-surface-subtle/50">
                        <td class="px-4 py-3 font-mono text-[12px] font-semibold text-on-surface-variant">
                            <div class="font-bold text-on-surface-variant">#TRX-2025-8837</div>
                            <div class="mt-0.5 font-sans text-[11px] font-normal text-on-surface-variant/70">27 Okt 2025 • 22:04 WIB</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2.5">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-surface-subtle text-[11px] font-bold text-on-surface-variant">HG</div>
                                <div>
                                    <div class="text-[13px] leading-tight font-bold text-on-surface">Hendra Gunawan</div>
                                    <div class="text-[11px] text-on-surface-variant">hendra.g@gmail.com • NIK: 3578************</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-on-surface">PPPK Teknis &amp; Guru 2025</div>
                            <span class="inline-flex rounded bg-surface-subtle px-1.5 py-0.5 font-mono text-[10px] font-bold text-on-surface-variant">SKU-PPPK-TEK</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-on-surface">GoPay / E-Wallet</div>
                            <div class="font-mono text-[11px] text-on-surface-variant/70">Invoice Expired 24 Jam</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-bold text-on-surface-variant">Rp 149.000</div>
                            <div class="text-[11px] text-on-surface-variant/70">Tidak Terbayar</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-fail-red/20 bg-fail-red/10 px-2.5 py-0.5 text-[11px] font-bold text-fail-red">
                                <span class="h-1.5 w-1.5 rounded-full bg-fail-red"></span>Kedaluwarsa
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1">
                                <button class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-[12px] font-semibold text-on-surface-variant transition-colors hover:bg-surface" title="Kirim Ulang Link Bayar" type="button">
                                    <span class="material-symbols-outlined text-[16px] leading-none">autorenew</span>
                                    <span>Re-order</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex flex-col items-center justify-between gap-3 border-t border-border-subtle bg-white p-4 sm:flex-row">
            <div class="text-[12px] text-on-surface-variant">
                Menampilkan <span class="font-bold text-on-surface">1 - 5</span> dari <span class="font-bold text-on-surface">1.474</span> transaksi
            </div>
            <div class="flex items-center gap-1.5">
                <button class="inline-flex h-8 cursor-not-allowed items-center gap-1 rounded-lg border border-border-subtle bg-white px-2.5 text-[12px] font-medium text-on-surface-variant/50 opacity-50" disabled type="button">
                    <span class="material-symbols-outlined text-[16px] leading-none">chevron_left</span>
                    <span>Sebelumnya</span>
                </button>
                <div class="flex items-center gap-1">
                    <button class="h-8 w-8 rounded-lg bg-primary text-[12px] font-bold text-white shadow-sm" type="button">1</button>
                    <button class="h-8 w-8 rounded-lg border border-transparent text-[12px] font-semibold text-on-surface transition-colors hover:border-border-subtle hover:bg-surface" type="button">2</button>
                    <button class="h-8 w-8 rounded-lg border border-transparent text-[12px] font-semibold text-on-surface transition-colors hover:border-border-subtle hover:bg-surface" type="button">3</button>
                    <span class="px-1 text-[12px] text-on-surface-variant/70">...</span>
                    <button class="h-8 w-8 rounded-lg border border-transparent text-[12px] font-semibold text-on-surface transition-colors hover:border-border-subtle hover:bg-surface" type="button">60</button>
                </div>
                <button class="inline-flex h-8 items-center gap-1 rounded-lg border border-border-subtle bg-white px-2.5 text-[12px] font-medium text-on-surface transition-colors hover:bg-surface" type="button">
                    <span>Berikutnya</span>
                    <span class="material-symbols-outlined text-[16px] leading-none">chevron_right</span>
                </button>
            </div>
        </div>
    </div>

    <!-- REKONSILIASI & INTEGRASI PAYMENT GATEWAY -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Distribusi Kanal -->
        <div class="flex flex-col justify-between gap-5 rounded-xl border border-border-subtle bg-white p-4 shadow-sm lg:col-span-2">
            <div>
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-border-subtle pb-3">
                    <div>
                        <h2 class="text-[15px] font-bold text-on-surface">Distribusi Kanal Pembayaran &amp; Rekonsiliasi</h2>
                        <p class="mt-0.5 text-[12px] text-on-surface-variant">Persentase volume transaksi per kanal payment gateway periode bulan berjalan.</p>
                    </div>
                    <span class="inline-flex items-center gap-1 rounded-full border border-primary/20 bg-primary-light px-2.5 py-0.5 text-[11px] font-bold text-primary">
                        <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>Midtrans Snap V2
                    </span>
                </div>

                <div class="mt-4 mb-5">
                    <div class="flex h-3 w-full overflow-hidden rounded-full bg-surface-subtle">
                        <div class="h-full bg-primary" style="width: 58%" title="QRIS Midtrans 58%"></div>
                        <div class="h-full bg-on-primary-container" style="width: 26%" title="BCA VA 26%"></div>
                        <div class="h-full bg-tiu-blue" style="width: 10%" title="Mandiri VA 10%"></div>
                        <div class="h-full bg-status-ragu" style="width: 6%" title="E-Wallet 6%"></div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-primary"></span>
                            <span class="text-[11px] font-semibold text-on-surface-variant">QRIS Midtrans</span>
                        </div>
                        <div class="mt-1 text-[16px] font-bold text-on-surface">58%</div>
                        <span class="text-[11px] font-medium text-on-surface-variant">Rp 198.824.000</span>
                    </div>
                    <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-on-primary-container"></span>
                            <span class="text-[11px] font-semibold text-on-surface-variant">BCA Virtual Acc</span>
                        </div>
                        <div class="mt-1 text-[16px] font-bold text-on-surface">26%</div>
                        <span class="text-[11px] font-medium text-on-surface-variant">Rp 89.128.000</span>
                    </div>
                    <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-tiu-blue"></span>
                            <span class="text-[11px] font-semibold text-on-surface-variant">Mandiri VA</span>
                        </div>
                        <div class="mt-1 text-[16px] font-bold text-on-surface">10%</div>
                        <span class="text-[11px] font-medium text-on-surface-variant">Rp 34.280.000</span>
                    </div>
                    <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-status-ragu"></span>
                            <span class="text-[11px] font-semibold text-on-surface-variant">E-Wallet</span>
                        </div>
                        <div class="mt-1 text-[16px] font-bold text-on-surface">6%</div>
                        <span class="text-[11px] font-medium text-on-surface-variant">Rp 20.568.000</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-border-subtle pt-3 text-[12px] text-on-surface-variant">
                <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px] text-pass-green">verified_user</span>
                    <span>Rekonsiliasi Bank Otomatis: <strong class="text-on-surface">100% Cocok</strong></span>
                </div>
                <button class="flex items-center gap-1 font-bold text-primary hover:underline" type="button">
                    <span>Unduh Detail Settlement</span>
                    <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                </button>
            </div>
        </div>

        <!-- Status Integrasi -->
        <div class="flex flex-col justify-between gap-4 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border-subtle pb-3">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px] text-primary">lan</span>
                        <h3 class="text-[15px] font-bold text-on-surface">Status Integrasi Midtrans</h3>
                    </div>
                    <span class="rounded-full border border-pass-green/20 bg-pass-green/10 px-2 py-0.5 text-[10px] font-bold text-pass-green">
                        Active (99.98% Uptime)
                    </span>
                </div>

                <div class="mt-4 space-y-3 text-[12px]">
                    <div class="flex items-center justify-between gap-3 rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                        <div class="min-w-0">
                            <div class="font-bold text-on-surface">Webhook Notification</div>
                            <div class="truncate text-[11px] text-on-surface-variant">https://api.asnverse.id/v1/payment/callback</div>
                        </div>
                        <span class="h-2 w-2 shrink-0 rounded-full bg-pass-green ring-4 ring-pass-green/15"></span>
                    </div>
                    <div class="flex items-center justify-between gap-3 rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                        <div class="min-w-0">
                            <div class="font-bold text-on-surface">Sinkronisasi Hak Modul CAT</div>
                            <div class="text-[11px] text-on-surface-variant">Rerata response time 210ms</div>
                        </div>
                        <span class="font-mono text-[11px] font-semibold text-pass-green">INSTAN</span>
                    </div>
                    <div class="pt-1">
                        <button class="flex h-9 w-full items-center justify-center gap-1.5 rounded-lg bg-primary text-[12px] font-medium text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                            <span class="material-symbols-outlined text-[16px]">sync</span>
                            <span>Ping &amp; Validasi Koneksi Server</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 rounded border border-primary/20 bg-primary-light p-2.5 text-[11px] text-primary">
                <span class="material-symbols-outlined shrink-0 text-[16px] text-primary">info</span>
                <span>Aktivasi otomatis tryout langsung terkirim ke WhatsApp &amp; Email peserta.</span>
            </div>
        </div>
    </div>
</x-layouts.app>
