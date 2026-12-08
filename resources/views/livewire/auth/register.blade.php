<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.landing', ['title' => 'Daftar Akun — ASNVERSE'])] class extends Component
{
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $target_agency = 'kemenkeu';

    public string $password = '';

    public bool $showPassword = false;

    public bool $agreement = true;

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
                'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+()\-\s]+$/'],
                'target_agency' => ['required', 'string', Rule::in(array_keys($this->targetAgencies()))],
                'password' => ['required', 'string', Rules\Password::defaults()],
                'agreement' => ['accepted'],
            ],
            [
                'name.required' => 'Nama lengkap wajib diisi.',
                'email.required' => 'Email aktif wajib diisi.',
                'email.email' => 'Format email belum valid.',
                'email.unique' => 'Email ini sudah terdaftar. Silakan masuk.',
                'phone.required' => 'Nomor WhatsApp wajib diisi.',
                'phone.regex' => 'Nomor WhatsApp hanya boleh berisi angka.',
                'target_agency.required' => 'Pilih target formasi instansi.',
                'target_agency.in' => 'Target formasi instansi tidak valid.',
                'password.required' => 'Kata sandi wajib diisi.',
                'agreement.accepted' => 'Anda harus menyetujui ketentuan layanan.',
            ],
            [
                'name' => 'nama lengkap',
                'email' => 'email aktif',
                'phone' => 'nomor WhatsApp',
                'target_agency' => 'target formasi instansi',
                'password' => 'kata sandi',
            ],
        );

        unset($validated['agreement']);

        $validated['phone'] = $this->normalizePhone($validated['phone']);
        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        \Flux\Flux::toast('Akun berhasil dibuat. Selamat datang!', variant: 'success');

        $user->assignRole(UserRole::Member->value);

        event(new Registered($user));

        Auth::login($user);

        $this->redirect(route('member.packages', absolute: false), navigate: true);
    }

    public function togglePasswordVisibility(): void
    {
        $this->showPassword = ! $this->showPassword;
    }

    /**
     * Target formation options shown on the registration form.
     *
     * @return array<string, string>
     */
    public function targetAgencies(): array
    {
        return [
            'kemenkeu' => 'Kementerian Keuangan RI',
            'kejaksaan' => 'Kejaksaan Agung RI',
            'kemenkumham' => 'Kementerian Hukum dan HAM',
            'pemprov' => 'Pemerintah Provinsi / Kota / Kabupaten',
            'lainnya' => 'Instansi & Lembaga Lainnya',
        ];
    }

    /**
     * Password strength score (0-4) plus its label, used by the strength meter.
     *
     * @return array{score: int, label: string}
     */
    public function passwordStrength(): array
    {
        if ($this->password === '') {
            return ['score' => 0, 'label' => 'Belum diisi'];
        }

        $score = 0;
        $score += mb_strlen($this->password) >= 8 ? 1 : 0;
        $score += preg_match('/[a-z]/', $this->password) === 1 && preg_match('/[A-Z]/', $this->password) === 1 ? 1 : 0;
        $score += preg_match('/\d/', $this->password) === 1 ? 1 : 0;
        $score += preg_match('/[^A-Za-z0-9]/', $this->password) === 1 ? 1 : 0;

        $labels = ['Sangat Lemah', 'Lemah', 'Cukup', 'Baik', 'Sangat Baik'];

        return ['score' => $score, 'label' => $labels[$score]];
    }

    /**
     * Normalize an Indonesian phone number to the local 08... format.
     */
    protected function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '62')) {
            $digits = '0'.mb_substr($digits, 2);
        }

        return $digits;
    }
}; ?>

@php
    $strength = $this->passwordStrength();
    $emailLooksValid = filter_var($this->email, FILTER_VALIDATE_EMAIL) !== false;
    $emailHasError = $errors->has('email');
@endphp

<div class="w-full min-h-screen grid grid-cols-1 lg:grid-cols-12 bg-surface">

    {{-- LEFT PANEL: institutional trust --}}
    <div class="lg:col-span-5 bg-primary relative overflow-hidden flex flex-col justify-between p-6 sm:p-10 lg:p-12 text-on-primary">
        <div class="absolute inset-0 pointer-events-none opacity-10 bg-[radial-gradient(#B3C9FF_1px,transparent_1px)] [background-size:24px_24px]"></div>

        <div class="relative z-10 space-y-6">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3" wire:navigate>
                    <img src="{{ asset('images/brand/logo-96.png') }}" alt="Logo ASNVERSE" class="h-10 w-10 rounded-lg shadow-sm">
                    <div>
                        <span class="font-headline-sm text-headline-sm tracking-tight text-surface-container-lowest block">ASNVERSE</span>
                        <span class="font-label-sm text-label-sm text-primary-fixed-dim uppercase tracking-wider block -mt-1">CAT BKN Preparation</span>
                    </div>
                </a>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-container text-primary-fixed text-label-sm font-label-sm">
                    <span class="w-2 h-2 rounded-full bg-secondary-container animate-pulse"></span>
                    Tahun Ajaran 2025/2026
                </span>
            </div>

            <div class="pt-6 sm:pt-10">
                <span class="font-label-md text-label-md text-secondary-fixed uppercase tracking-wider block mb-2">Platform Tryout Terakreditasi</span>
                <h1 class="font-headline-lg text-headline-lg tracking-tight text-surface-container-lowest leading-snug">
                    Mulai Langkah Pasti Menjadi Pegawai Negeri Sipil
                </h1>
                <p class="font-body-md text-body-md text-primary-fixed-dim mt-3 leading-relaxed max-w-lg">
                    Akses 5.200+ butir bank soal terstandar BKN terbaru, diagnosa AI prediktif untuk subtes, dan simulasi CAT realtime tanpa dipungut biaya.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-3 pt-2 pb-4">
                <div class="bg-primary-container/60 p-3 rounded-lg">
                    <p class="font-headline-sm text-headline-sm text-secondary-fixed">98.4%</p>
                    <p class="font-label-sm text-label-sm text-surface-container-high">Akurasi Kisi-kisi</p>
                </div>
                <div class="bg-primary-container/60 p-3 rounded-lg">
                    <p class="font-headline-sm text-headline-sm text-surface-container-lowest">110 Butir</p>
                    <p class="font-label-sm text-label-sm text-surface-container-high">Format Resmi</p>
                </div>
                <div class="bg-primary-container/60 p-3 rounded-lg">
                    <p class="font-headline-sm text-headline-sm text-primary-fixed">14.800+</p>
                    <p class="font-label-sm text-label-sm text-surface-container-high">Alumni Lolos</p>
                </div>
            </div>

            <div class="space-y-3 pt-2">
                <div class="flex items-start gap-3.5 p-3.5 rounded-xl bg-primary-container/40">
                    <div class="p-2 rounded-lg bg-primary-container text-secondary-fixed shrink-0">
                        <span class="material-symbols-outlined text-[20px]">timer</span>
                    </div>
                    <div>
                        <h2 class="font-title-sm text-title-sm text-surface-container-lowest">Simulasi CAT Format BKN Terbaru</h2>
                        <p class="font-body-sm text-body-sm text-primary-fixed-dim mt-0.5 leading-snug">
                            Sistem timer 100 menit ketat, 110 butir (TWK, TIU, TKP skoring 1-5) dengan tata letak visual identik BKN CAT.
                        </p>
                    </div>
                </div>
                <div class="flex items-start gap-3.5 p-3.5 rounded-xl bg-primary-container/40">
                    <div class="p-2 rounded-lg bg-primary-container text-primary-fixed shrink-0">
                        <span class="material-symbols-outlined text-[20px]">analytics</span>
                    </div>
                    <div>
                        <h2 class="font-title-sm text-title-sm text-surface-container-lowest">AI Diagnosa Kelemahan Subtes</h2>
                        <p class="font-body-sm text-body-sm text-primary-fixed-dim mt-0.5 leading-snug">
                            Peringatan otomatis bila skor berada di bawah Nilai Ambang Batas (Passing Grade) beserta rekomendasi perbaikan modul.
                        </p>
                    </div>
                </div>
                <div class="flex items-start gap-3.5 p-3.5 rounded-xl bg-primary-container/40">
                    <div class="p-2 rounded-lg bg-primary-container text-tertiary-fixed shrink-0">
                        <span class="material-symbols-outlined text-[20px]">leaderboard</span>
                    </div>
                    <div>
                        <h2 class="font-title-sm text-title-sm text-surface-container-lowest">Perangkingan Nasional Transparan</h2>
                        <p class="font-body-sm text-body-sm text-primary-fixed-dim mt-0.5 leading-snug">
                            Komparasi skor langsung dengan calon pelamar lain di kementerian, lembaga, atau pemerintah daerah formasi Anda.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative z-10 pt-6">
            <div class="p-4 rounded-xl bg-primary-container/90 text-surface-container-lowest">
                <div class="flex items-center gap-3">
                    <img
                        src="{{ asset('images/auth/nadia-ramadhani.jpg') }}"
                        alt="Nadia Ramadhani, S.H., Jaksa Ahli Pertama Kejaksaan RI"
                        class="w-12 h-12 rounded-full object-cover shadow-sm ring-2 ring-primary-fixed"
                    >
                    <div class="min-w-0">
                        <p class="font-title-sm text-title-sm text-surface-container-lowest truncate">Nadia Ramadhani, S.H.</p>
                        <p class="font-label-sm text-label-sm text-primary-fixed-dim truncate">Jaksa Ahli Pertama • Kejaksaan RI</p>
                    </div>
                </div>
                <p class="font-body-sm text-body-sm text-surface-container-high mt-3 italic leading-relaxed">
                    &ldquo;Berkat drill soal HOTS di ASNVERSE dan analisis real-time subtes TIU, manajemen waktu ujian saya melonjak drastis hingga meraih total skor SKD 462.&rdquo;
                </p>
            </div>
        </div>
    </div>

    {{-- RIGHT PANEL: registration form --}}
    <div class="lg:col-span-7 flex flex-col justify-between p-6 sm:p-12 lg:p-16 bg-surface">
        <div class="flex items-center justify-between sm:justify-end gap-3 pb-8">
            <span class="font-body-sm text-body-sm text-on-surface-variant">Sudah memiliki akun?</span>
            <a
                href="{{ route('login') }}"
                wire:navigate
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-surface-container-lowest text-primary font-label-md text-label-md shadow-sm hover:bg-surface-container transition-colors"
            >
                <span>Masuk di Sini</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>

        <div class="w-full max-w-[480px] mx-auto space-y-6">
            <div class="space-y-1">
                <span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Akses Penuh Portal CAT</span>
                <h2 class="font-headline-md text-headline-md text-on-surface tracking-tight">Buat Akun ASNVERSE</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                    Dapatkan 1 paket simulasi CAT SKD lengkap &amp; analisa skor komprehensif tanpa biaya langganan.
                </p>
            </div>

            @if (filled(config('services.google.client_id')) && filled(config('services.google.client_secret')))
                <a
                    href="{{ route('auth.google') }}"
                    class="w-full h-11 px-4 rounded-lg bg-surface-container-lowest text-on-surface font-label-md text-label-md shadow-sm hover:bg-surface-container transition-colors flex items-center justify-center gap-3"
                >
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.65v3h3.86c2.26-2.09 3.68-5.17 3.68-9.09z" fill="#4285F4"></path>
                        <path d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.37 24 12 24z" fill="#34A853"></path>
                        <path d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.98-3.09z" fill="#FBBC05"></path>
                        <path d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.37 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z" fill="#EA4335"></path>
                    </svg>
                    <span>Daftar Cepat dengan Google</span>
                </a>
            @else
                <button
                    type="button"
                    disabled
                    title="Isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di .env untuk mengaktifkan pendaftaran Google"
                    class="w-full h-11 px-4 rounded-lg bg-surface-container-lowest text-on-surface font-label-md text-label-md shadow-sm opacity-60 cursor-not-allowed flex items-center justify-center gap-3"
                >
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.65v3h3.86c2.26-2.09 3.68-5.17 3.68-9.09z" fill="#4285F4"></path>
                        <path d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.37 24 12 24z" fill="#34A853"></path>
                        <path d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.98-3.09z" fill="#FBBC05"></path>
                        <path d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.37 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z" fill="#EA4335"></path>
                    </svg>
                    <span>Daftar Cepat dengan Google</span>
                </button>
            @endif

            <div class="relative flex items-center justify-center">
                <div class="w-full h-px bg-surface-variant"></div>
                <span class="absolute px-3 bg-surface text-on-surface-variant font-label-sm text-label-sm">
                    Atau lengkapi data pendaftaran
                </span>
            </div>

            <form wire:submit="register" class="space-y-4">
                {{-- Nama Lengkap --}}
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center">
                        <label class="font-label-md text-label-md text-on-surface" for="name">Nama Lengkap</label>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Sesuai KTP / Ijazah</span>
                    </div>
                    <div @class([
                        'relative rounded-lg bg-surface-container-lowest shadow-sm',
                        'ring-2 ring-error' => $errors->has('name'),
                    ])>
                        <input
                            wire:model="name"
                            id="name"
                            name="name"
                            type="text"
                            placeholder="contoh: Muhammad Rizky"
                            autocomplete="name"
                            required
                            autofocus
                            class="w-full h-11 px-3.5 rounded-lg bg-transparent text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                        >
                    </div>
                    @error('name')
                        <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email Aktif --}}
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center">
                        <label class="font-label-md text-label-md text-on-surface" for="email">Email Aktif</label>
                        @if ($emailLooksValid && ! $emailHasError)
                            <span class="font-label-sm text-label-sm text-primary flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">check_circle</span>
                                Format Valid
                            </span>
                        @endif
                    </div>
                    <div @class([
                        'relative rounded-lg bg-surface-container-lowest shadow-sm flex items-center',
                        'ring-2 ring-error' => $emailHasError,
                    ])>
                        <input
                            wire:model.live.debounce.500ms="email"
                            id="email"
                            name="email"
                            type="email"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            required
                            class="w-full h-11 px-3.5 pr-10 rounded-lg bg-transparent text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                        >
                        @if ($emailLooksValid && ! $emailHasError)
                            <span class="material-symbols-outlined absolute right-3 text-primary text-[20px]">check</span>
                        @endif
                    </div>
                    @error('email')
                        <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nomor WhatsApp --}}
                <div class="space-y-1.5">
                    <label class="font-label-md text-label-md text-on-surface" for="phone">Nomor WhatsApp</label>
                    <div @class([
                        'relative rounded-lg bg-surface-container-lowest shadow-sm flex items-center',
                        'ring-2 ring-error' => $errors->has('phone'),
                    ])>
                        <span class="pl-3.5 pr-2 font-label-md text-label-md text-on-surface-variant shrink-0">+62</span>
                        <input
                            wire:model="phone"
                            id="phone"
                            name="phone"
                            type="tel"
                            placeholder="812-3456-7890"
                            autocomplete="tel"
                            required
                            class="w-full h-11 pr-3.5 rounded-lg bg-transparent text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                        >
                    </div>
                    @error('phone')
                        <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                    @else
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Untuk pengiriman jadwal tryout serentak &amp; token akses CAT.
                        </p>
                    @enderror
                </div>

                {{-- Target Instansi --}}
                <div class="space-y-1.5">
                    <label class="font-label-md text-label-md text-on-surface" for="target_agency">Target Formasi Instansi</label>
                    <div @class([
                        'relative rounded-lg bg-surface-container-lowest shadow-sm',
                        'ring-2 ring-error' => $errors->has('target_agency'),
                    ])>
                        <select
                            wire:model="target_agency"
                            id="target_agency"
                            name="target_agency"
                            required
                            class="w-full h-11 px-3.5 pr-10 rounded-lg bg-transparent text-on-surface font-body-md text-body-md appearance-none focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer"
                        >
                            @foreach ($this->targetAgencies() as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-2.5 text-on-surface-variant pointer-events-none text-[22px]">expand_more</span>
                    </div>
                    @error('target_agency')
                        <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kata Sandi --}}
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center">
                        <label class="font-label-md text-label-md text-on-surface" for="password">Kata Sandi</label>
                        <button
                            type="button"
                            wire:click="togglePasswordVisibility"
                            class="font-label-sm text-label-sm text-primary hover:underline"
                        >
                            {{ $showPassword ? 'Sembunyikan' : 'Perlihatkan' }}
                        </button>
                    </div>
                    <div @class([
                        'relative rounded-lg bg-surface-container-lowest shadow-sm flex items-center',
                        'ring-2 ring-error' => $errors->has('password'),
                    ])>
                        <input
                            wire:model.live.debounce.400ms="password"
                            id="password"
                            name="password"
                            type="{{ $showPassword ? 'text' : 'password' }}"
                            placeholder="Minimal 8 karakter kombinasi"
                            autocomplete="new-password"
                            required
                            class="w-full h-11 px-3.5 pr-10 rounded-lg bg-transparent text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                        >
                        <button
                            type="button"
                            wire:click="togglePasswordVisibility"
                            aria-label="{{ $showPassword ? 'Sembunyikan kata sandi' : 'Perlihatkan kata sandi' }}"
                            class="absolute right-3 text-on-surface-variant text-[20px] cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-[20px]">{{ $showPassword ? 'visibility' : 'visibility_off' }}</span>
                        </button>
                    </div>
                    <div class="pt-1 space-y-1">
                        <div class="grid grid-cols-4 gap-1.5 h-1.5">
                            @for ($i = 1; $i <= 4; $i++)
                                <div @class([
                                    'rounded-full',
                                    'bg-primary' => $strength['score'] >= $i,
                                    'bg-primary-container/30' => $strength['score'] < $i,
                                ])></div>
                            @endfor
                        </div>
                        <div class="flex items-center justify-between text-body-sm font-body-sm">
                            <span @class([
                                'font-medium',
                                'text-on-surface-variant' => $strength['score'] === 0,
                                'text-error' => $strength['score'] === 1,
                                'text-secondary' => in_array($strength['score'], [2, 3], true),
                                'text-primary' => $strength['score'] === 4,
                            ])>
                                Kekuatan: {{ $strength['label'] }}
                            </span>
                            <span class="text-on-surface-variant">Kombinasi huruf, angka &amp; simbol</span>
                        </div>
                    </div>
                    @error('password')
                        <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Persetujuan --}}
                <div class="pt-2 space-y-1">
                    <div class="flex items-start gap-3">
                        <input
                            wire:model="agreement"
                            id="agreement"
                            name="agreement"
                            type="checkbox"
                            class="w-4 h-4 mt-1 rounded bg-surface-container-lowest text-primary accent-primary focus:ring-primary cursor-pointer shrink-0"
                        >
                        <label class="font-body-sm text-body-sm text-on-surface-variant select-none" for="agreement">
                            Saya menyetujui <a class="text-primary font-semibold hover:underline" href="#">Ketentuan Layanan</a> serta <a class="text-primary font-semibold hover:underline" href="#">Kebijakan Privasi</a> portal ASNVERSE.
                        </label>
                    </div>
                    @error('agreement')
                        <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full h-12 rounded-lg bg-primary text-on-primary font-label-md text-label-md shadow-md hover:bg-primary-container active:scale-[0.99] transition-all flex items-center justify-center gap-2 group disabled:opacity-70 disabled:cursor-wait"
                        wire:loading.attr="disabled"
                        wire:target="register"
                    >
                        <span wire:loading.remove wire:target="register">Daftar &amp; Mulai Tryout Gratis</span>
                        <span wire:loading wire:target="register">Memproses pendaftaran...</span>
                        <span class="material-symbols-outlined text-[20px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                    </button>
                </div>
            </form>

            <div class="p-3.5 rounded-lg bg-surface-container-low flex items-center gap-3">
                <span class="material-symbols-outlined text-primary text-[22px] shrink-0">lock</span>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-snug">
                    Data pribadi calon pelamar dilindungi enkripsi AES-256 dan mematuhi regulasi perlindungan data peserta seleksi CASN nasional.
                </p>
            </div>
        </div>

        <div class="w-full max-w-[480px] mx-auto pt-8 flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm">
            <span>&copy; 2025 ASNVERSE Mandiri.</span>
            <div class="flex gap-4">
                <a class="hover:text-primary transition-colors" href="#">Bantuan</a>
                <a class="hover:text-primary transition-colors" href="#">Status Server CAT</a>
                <a class="hover:text-primary transition-colors" href="#">BKN.go.id</a>
            </div>
        </div>
    </div>
</div>
