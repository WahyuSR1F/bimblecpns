<div class="max-w-7xl mx-auto space-y-6">
    <!-- PAGE HEADER -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pengaturan Akun &amp; Profil Peserta</h1>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
                    <svg class="w-3.5 h-3.5 text-emerald-600 fill-current" viewBox="0 0 20 20">
                        <path clip-rule="evenodd" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path>
                    </svg>
                    Terverifikasi SSCASN
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1 max-w-2xl leading-relaxed">
                Kelola data diri resmi, target instansi CPNS 2025, preferensi sinkronisasi Dukcapil &amp; BKN, serta tingkatkan keamanan akun Anda.
            </p>
        </div>
        <div class="flex items-center gap-2.5 shrink-0">
            <button class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold flex items-center gap-1.5 transition-colors shadow-2xs" type="button">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
                <span>Log Aktivitas</span>
            </button>
            <button class="px-4 py-2 rounded-lg bg-[#0B5CF5] hover:bg-[#062F9C] text-white text-xs font-semibold flex items-center gap-1.5 shadow-sm transition-colors disabled:opacity-60" type="button" wire:click="save" wire:loading.attr="disabled" wire:target="save">
                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </div>

    <!-- TABS NAVIGATION -->
    <div class="bg-white p-1 rounded-xl border border-slate-200 shadow-2xs flex items-center gap-1 overflow-x-auto">
        <button class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-xs transition-all whitespace-nowrap {{ $activeTab === 'profil' ? 'bg-[#0B5CF5] text-white font-semibold shadow-xs' : 'text-slate-600 font-medium hover:text-slate-900 hover:bg-slate-50' }}" type="button" wire:click="$set('activeTab', 'profil')">
            <svg class="w-4 h-4 {{ $activeTab === 'profil' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
            <span>Profil &amp; Data Diri</span>
        </button>
        <button class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-xs transition-all whitespace-nowrap {{ $activeTab === 'target' ? 'bg-[#0B5CF5] text-white font-semibold shadow-xs' : 'text-slate-600 font-medium hover:text-slate-900 hover:bg-slate-50' }}" type="button" wire:click="$set('activeTab', 'target')">
            <svg class="w-4 h-4 {{ $activeTab === 'target' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
            <span>Target Formasi CPNS</span>
        </button>
        <button class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-xs transition-all whitespace-nowrap {{ $activeTab === 'keamanan' ? 'bg-[#0B5CF5] text-white font-semibold shadow-xs' : 'text-slate-600 font-medium hover:text-slate-900 hover:bg-slate-50' }}" type="button" wire:click="$set('activeTab', 'keamanan')">
            <svg class="w-4 h-4 {{ $activeTab === 'keamanan' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
            <span>Keamanan &amp; Password</span>
        </button>
        <button class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-xs transition-all whitespace-nowrap {{ $activeTab === 'langganan' ? 'bg-[#0B5CF5] text-white font-semibold shadow-xs' : 'text-slate-600 font-medium hover:text-slate-900 hover:bg-slate-50' }}" type="button" wire:click="$set('activeTab', 'langganan')">
            <svg class="w-4 h-4 {{ $activeTab === 'langganan' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
            <span>Paket &amp; Langganan</span>
        </button>
        <button class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-xs transition-all whitespace-nowrap {{ $activeTab === 'notifikasi' ? 'bg-[#0B5CF5] text-white font-semibold shadow-xs' : 'text-slate-600 font-medium hover:text-slate-900 hover:bg-slate-50' }}" type="button" wire:click="$set('activeTab', 'notifikasi')">
            <svg class="w-4 h-4 {{ $activeTab === 'notifikasi' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
            <span>Preferensi Notifikasi</span>
        </button>
    </div>

    <!-- TAB PANE 1: PROFIL & DATA DIRI -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 {{ $activeTab === 'profil' ? '' : 'hidden' }}" id="tab-pane-profil">
        <!-- LEFT -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400">Ringkasan Peserta</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Gold CASN 2025</span>
                </div>
                <div class="pt-6 pb-5 flex flex-col items-center text-center">
                    <div class="relative mb-3">
                        <div class="w-24 h-24 rounded-full bg-[#0B5CF5] text-white flex items-center justify-center font-bold text-3xl ring-4 ring-slate-100 shadow-sm">
                            {{ auth()->user()->initials() }}
                        </div>
                        <button class="absolute bottom-0 right-0 w-7 h-7 rounded-full bg-[#0B5CF5] hover:bg-[#062F9C] text-white flex items-center justify-center shadow transition-transform hover:scale-105" title="Ganti Foto Profil" type="button">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                <path d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </button>
                    </div>
                    <h2 class="text-base font-bold text-slate-900">{{ auth()->user()->name }}</h2>
                    <span class="text-xs text-slate-500 font-mono mt-0.5">{{ auth()->user()->email }}</span>
                    <div class="mt-3 flex items-center gap-2">
                        <button class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors" type="button">Ganti Foto</button>
                        <button class="px-3 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold transition-colors" type="button">Hapus</button>
                    </div>
                </div>
                <div class="space-y-2.5 pt-4 border-t border-slate-100 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Nomor Peserta:</span>
                        <span class="font-bold text-[#0B5CF5] font-mono tracking-wider">CASN-2025-98214</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Masa Aktif Paket:</span>
                        <span class="font-semibold text-slate-800">31 Des 2025</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Status Akun:</span>
                        <span class="inline-flex items-center gap-1 font-bold text-emerald-700">
                            <svg class="w-3.5 h-3.5 fill-current text-emerald-600" viewBox="0 0 20 20"><path clip-rule="evenodd" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                            Terverifikasi SSCASN
                        </span>
                    </div>
                </div>
                <div class="mt-5 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="flex items-center justify-between text-xs mb-1.5">
                        <span class="font-bold text-slate-800">Kelengkapan Profil</span>
                        <span class="font-extrabold text-[#0B5CF5]">90%</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-200 overflow-hidden">
                        <div class="h-full bg-[#0B5CF5] rounded-full transition-all duration-500" style="width: 90%;"></div>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-2 leading-relaxed">Lengkapi sertifikat TOEFL/IELTS untuk membuka simulasi SKB Kemenkeu khusus.</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400">Target Ambang Batas</span>
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                </div>
                <div class="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-100 space-y-1">
                    <span class="text-[11px] font-semibold text-emerald-800">Instansi Pilihan Utama:</span>
                    <div class="text-sm font-bold text-slate-900">{{ $targetAgency ?: 'Belum menentukan instansi' }}</div>
                    <div class="text-xs text-slate-600 font-medium">{{ $targetPosition ?: 'Belum memilih jabatan' }}</div>
                </div>
                <div class="flex items-center justify-between pt-1">
                    <span class="text-xs text-slate-500 font-medium">Target Skor SKD:</span>
                    <div class="text-base font-extrabold text-amber-600">{{ $targetScore ?: '—' }} <span class="text-xs font-normal text-slate-400">/ 550</span></div>
                </div>
                <div class="flex items-center gap-2 p-2.5 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-700">
                    <svg class="w-4 h-4 text-[#0B5CF5] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    <span>Rekomendasi Top 10 Formasi Nasional</span>
                </div>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 gap-2">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Data Identitas Pribadi</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Informasi ini disinkronkan langsung dengan akun BKN SSCASN untuk pencocokan berkas.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-50 border border-slate-200 text-slate-600 text-[11px] font-semibold self-start sm:self-center">
                        <svg class="w-3.5 h-3.5 text-[#0B5CF5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                        Enkripsi 256-bit
                    </span>
                </div>
                <form class="space-y-4" wire:submit="save">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Nama Lengkap (Sesuai KTP) <span class="text-rose-500">*</span></label>
                            <input class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5] transition-all" type="text" wire:model="name"/>
                            @error('name')
                                <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-bold text-slate-800">Alamat Email Aktif</label>
                                <span class="px-2 py-0.2 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Terverifikasi</span>
                            </div>
                            <div class="relative">
                                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                                <input class="w-full h-10 pl-9 pr-3 rounded-lg border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-500 cursor-not-allowed select-none" disabled type="email" value="{{ auth()->user()->email }}"/>
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-bold text-slate-800">Nomor WhatsApp Aktif</label>
                                <span class="px-2 py-0.2 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Notif WA Aktif</span>
                            </div>
                            <div class="relative">
                                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                                <input class="w-full h-10 pl-9 pr-3 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5] transition-all" type="tel" wire:model="phone"/>
                                @error('phone')
                                    <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Tanggal Lahir</label>
                            <input class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5] transition-all" type="date" wire:model="birthDate"/>
                            @error('birthDate')
                                <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Jenis Kelamin</label>
                            <select class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5] transition-all" wire:model="gender">
                                <option value="">Pilih jenis kelamin</option>
                                @foreach (\App\Models\UserProfile::genders() as $genderValue => $genderLabel)
                                    <option value="{{ $genderValue }}">{{ $genderLabel }}</option>
                                @endforeach
                            </select>
                            @error('gender')
                                <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Provinsi Domisili</label>
                            <select class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5] transition-all" wire:model="province">
                                <option value="">Pilih provinsi</option>
                                @foreach ($this->provinces() as $provinceOption)
                                    <option value="{{ $provinceOption }}">{{ $provinceOption }}</option>
                                @endforeach
                                @if (filled($province) && ! in_array($province, $this->provinces(), true))
                                    <option value="{{ $province }}">{{ $province }}</option>
                                @endif
                            </select>
                            @error('province')
                                <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Kota / Kabupaten</label>
                            <input class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5] transition-all" type="text" wire:model="city"/>
                            @error('city')
                                <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-amber-50/70 border border-amber-200 flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                        <p class="text-xs text-amber-900 leading-relaxed">
                            Perubahan pada Nama Resmi memerlukan verifikasi dokumen KTP melalui CS Helpdesk ASNVERSE demi menjaga keaslian sertifikat hasil Tryout Akbar Nasional.
                        </p>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
                <div class="pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Latar Belakang Pendidikan Terakhir</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Digunakan untuk penyesuaian kualifikasi pendidikan formasi jabatan CASN.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">Jenjang Pendidikan</label>
                        <select class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5] transition-all" wire:model="educationLevel">
                            <option value="">Pilih jenjang</option>
                            @foreach (\App\Models\UserProfile::educationLevels() as $levelValue => $levelLabel)
                                <option value="{{ $levelValue }}">{{ $levelLabel }}</option>
                            @endforeach
                        </select>
                        @error('educationLevel')
                            <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">Program Studi / Jurusan</label>
                        <input class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5] transition-all" type="text" wire:model="major"/>
                        @error('major')
                            <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">IPK (Indeks Prestasi)</label>
                        <input class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5] transition-all" max="4" min="0" step="0.01" type="number" wire:model="gpa"/>
                        @error('gpa')
                            <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB PANE 2: TARGET FORMASI CPNS -->
    <div class="space-y-6 {{ $activeTab === 'target' ? '' : 'hidden' }}" id="tab-pane-target">
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 gap-2">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Target Formasi &amp; Instansi Impian CASN 2025</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Konfigurasi ini menentukan algoritma rekomendasi soal drill harian, pembobotan SKB, dan komparasi leaderboard.</p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold">
                    <svg class="w-4 h-4 text-amber-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    Formasi Prioritas 1
                </span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Kementerian / Lembaga / Pemda Tujuan</label>
                    <select class="w-full h-11 px-3 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5]" wire:model="targetAgency">
                        <option value="">Pilih instansi tujuan</option>
                        @foreach ($this->targetAgencies() as $agencyOption)
                            <option value="{{ $agencyOption }}">{{ $agencyOption }}</option>
                        @endforeach
                        @if (filled($targetAgency) && ! in_array($targetAgency, $this->targetAgencies(), true))
                            <option value="{{ $targetAgency }}">{{ $targetAgency }}</option>
                        @endif
                    </select>
                    @error('targetAgency')
                        <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                    <span class="text-[11px] text-slate-500 mt-1 block">Passing Grade SKD Instansi: <strong class="text-slate-800">410+</strong> (Tahun Lalu)</span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Nama Jabatan Formasi</label>
                    <select class="w-full h-11 px-3 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5]" wire:model="targetPosition">
                        <option value="">Pilih jabatan formasi</option>
                        @foreach ($this->targetPositions() as $positionOption)
                            <option value="{{ $positionOption }}">{{ $positionOption }}</option>
                        @endforeach
                        @if (filled($targetPosition) && ! in_array($targetPosition, $this->targetPositions(), true))
                            <option value="{{ $targetPosition }}">{{ $targetPosition }}</option>
                        @endif
                    </select>
                    @error('targetPosition')
                        <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                    <span class="text-[11px] text-slate-500 mt-1 block">Kebutuhan Kuota Nasional: <strong class="text-slate-800">320 Formasi</strong></span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Target Skor SKD Mandiri (Skala 550)</label>
                    @error('targetScore')
                        <p class="mb-1.5 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center gap-3">
                        <input class="w-28 h-11 px-3 rounded-lg border border-slate-200 bg-white font-mono text-sm font-bold text-[#0B5CF5] focus:outline-none focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5]" max="550" min="300" type="number" wire:model="targetScore"/>
                        <div class="text-[11px] leading-tight">
                            <div class="font-semibold text-slate-700">Ambang Batas: TWK 95, TIU 145, TKP 210</div>
                            <div class="font-bold text-amber-600">Proyeksi: Top 10 Formasi Terpilih</div>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Jalur Pendaftaran</label>
                    <select class="w-full h-11 px-3 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5]" wire:model="registrationPath">
                        <option value="">Pilih jalur pendaftaran</option>
                        @foreach (\App\Models\UserProfile::registrationPaths() as $pathValue => $pathLabel)
                            <option value="{{ $pathValue }}">{{ $pathLabel }}</option>
                        @endforeach
                    </select>
                    @error('registrationPath')
                        <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-[#0B5CF5] text-white flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">Peta Kompetisi Formasi Pilihan Anda</h4>
                        <p class="text-xs text-slate-500">Terdapat 4,812 pejuang CPNS di ASNVERSE dengan pilihan instansi yang sama.</p>
                    </div>
                </div>
                <a class="px-4 py-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-50 text-[#0B5CF5] text-xs font-bold transition-all shadow-2xs whitespace-nowrap" href="#">Lihat Analisis Persaingan Formasi →</a>
            </div>
        </div>
    </div>

    <!-- TAB PANE 3: KEAMANAN & PASSWORD -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 {{ $activeTab === 'keamanan' ? '' : 'hidden' }}" id="tab-pane-keamanan">
        <div class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
            <div class="pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Perbarui Password</h3>
                <p class="text-xs text-slate-500 mt-0.5">Gunakan minimal 8 karakter dengan kombinasi huruf kapital, angka, dan simbol.</p>
            </div>
            @if ($passwordSaved)
                <div class="p-2.5 rounded-lg bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-800 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 fill-current" viewBox="0 0 20 20"><path clip-rule="evenodd" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                    <span>Password berhasil diperbarui.</span>
                </div>
            @endif
            <form class="space-y-3.5" wire:submit="updatePassword">
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5" for="current-password">Password Saat Ini</label>
                    <input class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-white text-xs focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5]" id="current-password" placeholder="••••••••••••" type="password" wire:model="currentPassword"/>
                    @error('currentPassword')
                        <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5" for="new-password">Password Baru</label>
                    <input class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-white text-xs focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5]" id="new-password" placeholder="Masukkan password baru" type="password" wire:model="newPassword"/>
                    @error('newPassword')
                        <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5" for="new-password-confirmation">Konfirmasi Password Baru</label>
                    <input class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-white text-xs focus:ring-2 focus:ring-[#0B5CF5]/20 focus:border-[#0B5CF5]" id="new-password-confirmation" placeholder="Ulangi password baru" type="password" wire:model="newPasswordConfirmation"/>
                    @error('newPasswordConfirmation')
                        <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="pt-3 flex justify-end">
                    <button class="px-4 py-2 rounded-lg bg-[#0B5CF5] hover:bg-[#062F9C] text-white text-xs font-semibold disabled:opacity-60" type="submit" wire:loading.attr="disabled" wire:target="updatePassword">Update Password</button>
                </div>
            </form>
        </div>
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">Autentikasi 2 Langkah (2FA)</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Kirim kode OTP ke WhatsApp saat login baru.</p>
                    </div>
                    <button class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full transition-colors {{ $twoFactorEnabled ? 'bg-[#0B5CF5]' : 'bg-slate-300' }}" aria-pressed="{{ $twoFactorEnabled ? 'true' : 'false' }}" type="button" wire:click="toggleTwoFactor">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out mt-0.5 {{ $twoFactorEnabled ? 'translate-x-5.5' : 'translate-x-0.5' }}"></span>
                    </button>
                </div>
                <div class="p-2.5 rounded-lg bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-800 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 fill-current" viewBox="0 0 20 20"><path clip-rule="evenodd" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                    <span>{{ $twoFactorEnabled ? 'Aktif ke: '.($phone ?: 'nomor WhatsApp belum diisi') : 'Belum aktif' }}</span>
                </div>
                <p class="text-[11px] text-slate-500 leading-relaxed">Perubahan preferensi 2FA langsung tersimpan otomatis.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-3">
                @php($currentSession = $this->currentSession())
                <div class="flex items-center justify-between">
                    <h4 class="text-sm font-bold text-slate-900">Sesi Login Aktif</h4>
                    <span class="text-xs font-semibold text-[#0B5CF5]">Sesi Ini</span>
                </div>
                <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 flex items-start gap-3">
                    <svg class="w-5 h-5 text-slate-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    <div class="text-xs">
                        <div class="font-bold text-slate-800">{{ $currentSession['browser'] }} di {{ $currentSession['platform'] }}</div>
                        <div class="text-slate-500">IP {{ $currentSession['ip'] }}</div>
                        <span class="text-emerald-700 font-bold mt-1 inline-block">Sesi Ini (Sedang Aktif)</span>
                    </div>
                </div>
                @if ($sessionsCleared)
                    <p class="text-[11px] font-semibold text-emerald-700">Semua sesi lain berhasil dikeluarkan.</p>
                @endif
                <button class="w-full py-2 rounded-lg bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 text-xs font-semibold transition-colors" type="button" wire:click="logoutOtherSessions">
                    Keluarkan Dari Semua Perangkat Lain
                </button>
            </div>
        </div>
    </div>

    <!-- TAB PANE 4: PAKET & LANGGANAN -->
    <div class="space-y-6 {{ $activeTab === 'langganan' ? '' : 'hidden' }}" id="tab-pane-langganan">
        @php($plan = $this->currentPlan())
        @php($participant = $this->participant())
        @php($upgrade = $this->upgradePlan())
        @php($transactions = $this->recentTransactions())
        @php($daysRemaining = $this->daysRemaining())
        @php($isPlanActive = $participant?->active_until?->isFuture() ?? false)
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between pb-5 border-b border-slate-100 gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-2xl shadow-sm border border-amber-200">👑</div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-lg font-bold text-slate-900">{{ $plan['name'] }}</h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $isPlanActive ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $isPlanActive ? 'Aktif' : 'Belum Aktif' }}
                            </span>
                            @if (filled($plan['badge'] ?? null))
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600">{{ $plan['badge'] }}</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ $plan['access'] }}
                            @if ($participant?->active_until)
                                • Berlaku sampai <strong>{{ $participant->active_until->translatedFormat('d F Y') }}</strong>
                                @if ($isPlanActive && $daysRemaining !== null)
                                    ({{ $daysRemaining }} hari lagi)
                                @endif
                            @else
                                • Masa aktif ditentukan setelah pembelian paket
                            @endif
                        </p>
                        @if ($participant?->package)
                            <p class="text-[11px] text-slate-500 mt-1">Paket terdaftar: <strong class="text-slate-700">{{ $participant->package->name }}</strong></p>
                        @endif
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors" href="{{ route('member.packages') }}" wire:navigate>Lihat Semua Paket</a>
                    @if ($upgrade)
                        <a class="px-4 py-2 rounded-lg bg-[#0B5CF5] hover:bg-[#062F9C] text-white text-xs font-semibold transition-colors" href="{{ route('member.checkout', $upgrade['key']) }}" wire:navigate>Upgrade ke {{ $upgrade['name'] }}</a>
                    @else
                        <a class="px-4 py-2 rounded-lg bg-[#0B5CF5] hover:bg-[#062F9C] text-white text-xs font-semibold transition-colors" href="{{ route('member.packages') }}" wire:navigate>Perpanjang Paket</a>
                    @endif
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @forelse ($this->planFeatures() as $feature)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                        <div class="flex items-start gap-2">
                            <svg class="w-3.5 h-3.5 text-emerald-600 fill-current shrink-0 mt-0.5" viewBox="0 0 20 20"><path clip-rule="evenodd" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                            <div class="font-bold text-xs text-[#0B5CF5]">{{ $feature }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Fasilitas paket belum tersedia.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
            <div class="pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Riwayat Transaksi</h3>
                <p class="text-xs text-slate-500 mt-0.5">Lima transaksi terakhir yang tercatat pada akun peserta ini.</p>
            </div>
            @if ($transactions->isEmpty())
                <p class="text-xs text-slate-500">Belum ada transaksi paket. Pilih paket belajar untuk mulai berlangganan.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="pb-2 pr-3 font-bold">Referensi</th>
                                <th class="pb-2 pr-3 font-bold">Tanggal</th>
                                <th class="pb-2 pr-3 font-bold">Paket</th>
                                <th class="pb-2 pr-3 font-bold">Total</th>
                                <th class="pb-2 font-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($transactions as $transaction)
                                <tr>
                                    <td class="py-2.5 pr-3 font-mono font-semibold text-slate-700">{{ $transaction->reference }}</td>
                                    <td class="py-2.5 pr-3 text-slate-500">{{ $transaction->created_at->translatedFormat('d M Y') }}</td>
                                    <td class="py-2.5 pr-3 font-semibold text-slate-800">{{ $transaction->packageLabel() }}</td>
                                    <td class="py-2.5 pr-3 font-semibold text-slate-800">{{ $transaction->formattedTotal() }}</td>
                                    <td class="py-2.5">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $this->transactionStatusTone($transaction->status) }}">{{ $transaction->statusLabel() }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- TAB PANE 5: PREFERENSI NOTIFIKASI -->
    <div class="space-y-6 {{ $activeTab === 'notifikasi' ? '' : 'hidden' }}" id="tab-pane-notifikasi">
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
            <div class="pb-3 border-b border-slate-100 flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Preferensi Notifikasi &amp; Komunikasi</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Atur kanal pengingat belajar dan update resmi pembukaan seleksi CPNS Nasional.</p>
                </div>
                <span class="text-[11px] font-semibold {{ $preferencesSaved ? 'text-emerald-700' : 'text-slate-400' }}">
                    {{ $preferencesSaved ? 'Preferensi tersimpan otomatis.' : 'Perubahan tersimpan otomatis.' }}
                </span>
            </div>
            <div class="space-y-4 divide-y divide-slate-100">
                <div class="pt-2 flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold text-slate-900">Pengingat Jadwal Tryout &amp; Drill Harian (WhatsApp)</div>
                        <div class="text-xs text-slate-500 mt-0.5">Terima notifikasi otomatis jam 19.30 WIB untuk menjaga streak latihan Anda.</div>
                    </div>
                    <button class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full transition-colors {{ $notifWhatsapp ? 'bg-[#0B5CF5]' : 'bg-slate-300' }}" aria-pressed="{{ $notifWhatsapp ? 'true' : 'false' }}" type="button" wire:click="toggleNotif('notifWhatsapp')">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out mt-0.5 {{ $notifWhatsapp ? 'translate-x-5.5' : 'translate-x-0.5' }}"></span>
                    </button>
                </div>
                <div class="pt-4 flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold text-slate-900">Email Rekap Hasil Ujian &amp; Rapor Mingguan</div>
                        <div class="text-xs text-slate-500 mt-0.5">Evaluasi komprehensif perkembangan skor SKD ke {{ auth()->user()->email }}.</div>
                    </div>
                    <button class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full transition-colors {{ $notifEmail ? 'bg-[#0B5CF5]' : 'bg-slate-300' }}" aria-pressed="{{ $notifEmail ? 'true' : 'false' }}" type="button" wire:click="toggleNotif('notifEmail')">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out mt-0.5 {{ $notifEmail ? 'translate-x-5.5' : 'translate-x-0.5' }}"></span>
                    </button>
                </div>
                <div class="pt-4 flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold text-slate-900">Broadcast Info Pembukaan Formasi Resmi BKN</div>
                        <div class="text-xs text-slate-500 mt-0.5">Dapatkan notifikasi instan saat Kemenkeu merilis kuota dan syarat formasi resmi.</div>
                    </div>
                    <button class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full transition-colors {{ $notifBkn ? 'bg-[#0B5CF5]' : 'bg-slate-300' }}" aria-pressed="{{ $notifBkn ? 'true' : 'false' }}" type="button" wire:click="toggleNotif('notifBkn')">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out mt-0.5 {{ $notifBkn ? 'translate-x-5.5' : 'translate-x-0.5' }}"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER CONFIRMATION BANNER -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2 text-xs font-medium {{ $profileSaved ? 'text-emerald-700' : 'text-slate-500' }}">
            <svg class="w-4 h-4 text-emerald-600 fill-current" viewBox="0 0 20 20"><path clip-rule="evenodd" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
            <span>{{ $profileSaved ? 'Perubahan berhasil disimpan.' : 'Perubahan tersimpan setelah menekan tombol Simpan.' }}</span>
        </div>
        <div class="flex items-center gap-2.5 w-full sm:w-auto">
            <button class="flex-1 sm:flex-none px-4 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors" type="button" wire:click="discardChanges">Batalkan Perubahan</button>
            <button class="flex-1 sm:flex-none px-5 py-2 rounded-lg bg-[#0B5CF5] hover:bg-[#062F9C] text-white text-xs font-semibold shadow-sm transition-colors flex items-center justify-center gap-1.5 disabled:opacity-60" type="button" wire:click="save" wire:loading.attr="disabled" wire:target="save">
                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                <span>Simpan Perubahan Akun</span>
            </button>
        </div>
    </div>
</div>

