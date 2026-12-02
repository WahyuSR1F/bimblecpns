<?php

use App\Enums\UserRole;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.landing', ['title' => 'Masuk — ASNVERSE'])] class extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = true;

    public bool $showPassword = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate(
            [
                'email' => ['required', 'string', 'email'],
                'password' => ['required', 'string'],
            ],
            [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email belum valid.',
                'password.required' => 'Kata sandi wajib diisi.',
            ],
            [
                'email' => 'email',
                'password' => 'kata sandi',
            ],
        );

        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak cocok.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $dashboardRoute = auth()->user()->hasRole(UserRole::Admin->value) ? 'dashboard' : 'member.dashboard';

        $this->redirectIntended(default: route($dashboardRoute, absolute: false), navigate: true);
    }

    public function togglePasswordVisibility(): void
    {
        $this->showPassword = ! $this->showPassword;
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $minutes = ceil(RateLimiter::availableIn($this->throttleKey()) / 60);

        throw ValidationException::withMessages([
            'email' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$minutes} menit.",
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}; ?>

<div class="w-full min-h-screen flex flex-col lg:flex-row bg-surface text-on-surface">

    {{-- LEFT PANEL: brand anchor & social proof --}}
    <div class="relative lg:w-[48%] xl:w-[50%] bg-primary text-on-primary flex flex-col justify-between p-8 sm:p-12 xl:p-16 overflow-hidden">
        <div class="absolute inset-0 pointer-events-none opacity-[0.06] bg-[linear-gradient(to_right,#ffffff_1px,transparent_1px),linear-gradient(to_bottom,#ffffff_1px,transparent_1px)] [background-size:40px_40px]"></div>
        <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-secondary-container opacity-20 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-primary-fixed opacity-15 blur-3xl pointer-events-none"></div>

        <div class="relative z-10">
            <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3">
                <img src="{{ asset('images/brand/logo-96.png') }}" alt="Logo ASNVERSE" class="h-10 w-10 rounded-lg shadow-md">
                <div class="flex flex-col">
                    <span class="font-headline-sm text-headline-sm tracking-tight font-bold text-on-primary">ASNVERSE</span>
                    <span class="font-label-sm text-label-sm uppercase tracking-wider text-primary-fixed-dim">Portal Tryout &amp; Bimbel CPNS No.1</span>
                </div>
            </a>

            <div class="mt-8 inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-surface-container-highest/20 backdrop-blur-sm text-secondary-fixed">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary-container opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-secondary-fixed"></span>
                </span>
                <span class="font-label-sm text-label-sm">Tryout Akbar Vol. 6 Sedang Dibuka</span>
                <span class="text-xs opacity-60">|</span>
                <span class="font-label-sm text-label-sm font-semibold">Total Hadiah Rp10 Juta</span>
            </div>
        </div>

        <div class="relative z-10 my-12 lg:my-0 space-y-8">
            <div class="space-y-3 max-w-xl">
                <h1 class="font-headline-lg text-headline-lg font-bold text-on-primary tracking-tight">
                    Selamat Datang Kembali, Calon Abdi Negara.
                </h1>
                <p class="font-body-md text-body-md text-surface-container-highest/80 leading-relaxed max-w-lg">
                    Satu langkah lebih dekat dengan SK Pengangkatan. Lanjutkan drill soal harian, evaluasi grafik passing grade, dan pecahkan ambang batas SKD 2025.
                </p>
            </div>

            <div class="rounded-xl bg-surface-container-highest/10 backdrop-blur-md p-6 shadow-xl relative overflow-hidden">
                <div class="flex items-start gap-4">
                    <img
                        src="{{ asset('images/auth/fahmi-ardiansyah.jpg') }}"
                        alt="Fahmi Ardiansyah, S.Tr.Ak., Analis Pajak DJP Kemenkeu RI"
                        class="w-12 h-12 rounded-full object-cover shrink-0 shadow-sm"
                    >
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-1.5 text-secondary-fixed">
                            @for ($i = 0; $i < 5; $i++)
                                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                            @endfor
                            <span class="ml-1 font-label-sm text-label-sm text-on-primary">SKD: 447 (Ranking 1)</span>
                        </div>
                        <blockquote class="font-body-sm text-body-sm text-surface-container-highest/90 italic leading-relaxed pt-1">
                            &ldquo;Sistem timer CAT ASNVERSE 99% persis aslinya BKN. Saat hari-H tes resmi, saya tidak lagi panik mengatur waktu per soal.&rdquo;
                        </blockquote>
                        <div class="pt-2 text-xs">
                            <span class="font-semibold text-on-primary">Fahmi Ardiansyah, S.Tr.Ak.</span>
                            <span class="text-surface-container-highest/70"> — Analis Pajak DJP Kemenkeu RI</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3 pt-2">
                <div class="p-4 rounded-lg bg-surface-container-highest/10">
                    <p class="font-tabular-timer text-tabular-timer text-secondary-fixed">42.800+</p>
                    <p class="font-label-sm text-label-sm text-surface-container-highest/70 mt-0.5">Peserta Aktif</p>
                </div>
                <div class="p-4 rounded-lg bg-surface-container-highest/10">
                    <p class="font-tabular-timer text-tabular-timer text-primary-fixed">68,4%</p>
                    <p class="font-label-sm text-label-sm text-surface-container-highest/70 mt-0.5">Tembus SKD 2024</p>
                </div>
                <div class="p-4 rounded-lg bg-surface-container-highest/10">
                    <p class="font-tabular-timer text-tabular-timer text-on-primary">100%</p>
                    <p class="font-label-sm text-label-sm text-surface-container-highest/70 mt-0.5">PermenPAN-RB</p>
                </div>
            </div>
        </div>

        <div class="relative z-10 pt-8 flex flex-wrap items-center justify-between gap-2 text-xs text-surface-container-highest/60">
            <span>&copy; 2025 ASNVERSE. Hak Cipta Dilindungi.</span>
            <span class="flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px] text-secondary-fixed">verified</span>
                Wujudkan ASN Berintegritas
            </span>
        </div>
    </div>

    {{-- RIGHT PANEL: login form --}}
    <div class="flex-1 flex flex-col justify-between p-6 sm:p-10 lg:p-16 xl:p-20 bg-surface">
        <div class="w-full flex flex-wrap justify-end items-center gap-2">
            <span class="font-body-sm text-body-sm text-on-surface-variant">Belum memiliki akun peserta?</span>
            <a
                href="{{ route('register') }}"
                wire:navigate
                class="inline-flex items-center gap-1 font-label-md text-label-md text-primary hover:text-primary-container font-semibold transition-colors"
            >
                Daftar Sekarang
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>

        <div class="w-full max-w-[420px] mx-auto my-auto py-8">
            <div class="space-y-2 mb-8 text-left">
                <h2 class="font-headline-md text-headline-md text-on-surface tracking-tight font-bold">
                    Masuk ke Akun Anda
                </h2>
                <p class="font-body-md text-body-md text-on-surface-variant">
                    Lanjutkan latihan drill soal dan pantau passing grade SKD Anda hari ini.
                </p>
            </div>

            @if (session('status'))
                <div class="mb-6 p-3.5 rounded-lg bg-primary-fixed text-on-primary-fixed flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[20px] shrink-0">mark_email_read</span>
                    <p class="font-body-sm text-body-sm">{{ session('status') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-3.5 rounded-lg bg-error-container text-on-error-container flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[20px] shrink-0">error</span>
                    <p class="font-body-sm text-body-sm">{{ session('error') }}</p>
                </div>
            @endif

            @if (filled(config('services.google.client_id')) && filled(config('services.google.client_secret')))
                <a
                    href="{{ route('auth.google') }}"
                    class="w-full h-11 px-4 rounded-lg bg-surface-container-lowest text-on-surface font-label-md text-label-md shadow-sm hover:bg-surface-container transition-colors flex items-center justify-center gap-3"
                >
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.66v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.15z" fill="#4285F4"></path>
                    <path d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24z" fill="#34A853"></path>
                    <path d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.99 0 12s.45 3.82 1.25 5.42l4.03-3.15z" fill="#FBBC05"></path>
                    <path d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z" fill="#EA4335"></path>
                </svg>
                    <span>Lanjutkan dengan Akun Google</span>
                </a>
            @else
                <button
                    type="button"
                    disabled
                    title="Isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di .env untuk mengaktifkan login Google"
                    class="w-full h-11 px-4 rounded-lg bg-surface-container-lowest text-on-surface font-label-md text-label-md shadow-sm opacity-60 cursor-not-allowed flex items-center justify-center gap-3"
                >
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.66v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.15z" fill="#4285F4"></path>
                        <path d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24z" fill="#34A853"></path>
                        <path d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.99 0 12s.45 3.82 1.25 5.42l4.03-3.15z" fill="#FBBC05"></path>
                        <path d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z" fill="#EA4335"></path>
                    </svg>
                    <span>Lanjutkan dengan Akun Google</span>
                </button>
            @endif

            <div class="relative my-7 flex items-center justify-center">
                <div class="w-full h-px bg-surface-variant"></div>
                <span class="absolute px-3 bg-surface text-on-surface-variant font-label-sm text-label-sm uppercase">
                    Atau masuk dengan email
                </span>
            </div>

            <form wire:submit="login" class="space-y-4">
                {{-- Email --}}
                <div class="space-y-1.5">
                    <label class="block font-label-md text-label-md text-on-surface" for="email">Email Terdaftar</label>
                    <div @class([
                        'relative rounded-lg bg-surface-container-lowest shadow-sm flex items-center',
                        'ring-2 ring-error' => $errors->has('email'),
                    ])>
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[20px] text-outline pointer-events-none">badge</span>
                        <input
                            wire:model="email"
                            id="email"
                            name="email"
                            type="email"
                            placeholder="peserta@email.com"
                            autocomplete="username"
                            required
                            autofocus
                            class="w-full h-11 pl-11 pr-4 rounded-lg bg-transparent text-on-surface placeholder:text-outline font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                        >
                    </div>
                    @error('email')
                        <p class="font-body-sm text-body-sm text-error flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">error</span>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Kata Sandi --}}
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <label class="block font-label-md text-label-md text-on-surface" for="password">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a
                                href="{{ route('password.request') }}"
                                wire:navigate
                                class="font-label-sm text-label-sm text-primary hover:text-primary-container font-semibold transition-colors"
                            >
                                Lupa Kata Sandi?
                            </a>
                        @endif
                    </div>
                    <div @class([
                        'relative rounded-lg bg-surface-container-lowest shadow-sm flex items-center',
                        'ring-2 ring-error' => $errors->has('password'),
                    ])>
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[20px] text-outline pointer-events-none">lock</span>
                        <input
                            wire:model="password"
                            id="password"
                            name="password"
                            type="{{ $showPassword ? 'text' : 'password' }}"
                            placeholder="Masukkan kata sandi akun"
                            autocomplete="current-password"
                            required
                            class="w-full h-11 pl-11 pr-11 rounded-lg bg-transparent text-on-surface placeholder:text-outline font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                        >
                        <button
                            type="button"
                            wire:click="togglePasswordVisibility"
                            aria-label="{{ $showPassword ? 'Sembunyikan kata sandi' : 'Perlihatkan kata sandi' }}"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-outline hover:text-on-surface transition-colors focus:outline-none"
                        >
                            <span class="material-symbols-outlined text-[20px]">{{ $showPassword ? 'visibility_off' : 'visibility' }}</span>
                        </button>
                    </div>
                    @error('password')
                        <p class="font-body-sm text-body-sm text-error flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">error</span>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2.5 cursor-pointer select-none">
                        <input
                            wire:model="remember"
                            id="remember"
                            name="remember"
                            type="checkbox"
                            class="w-4 h-4 rounded bg-surface-container-lowest text-primary accent-primary focus:ring-primary cursor-pointer shrink-0"
                        >
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full h-11 px-5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md font-semibold shadow-md flex items-center justify-center gap-2 transition-all duration-150 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 disabled:opacity-70 disabled:cursor-wait"
                        wire:loading.attr="disabled"
                        wire:target="login"
                    >
                        <span wire:loading.remove wire:target="login">Masuk ke Dashboard CAT</span>
                        <span wire:loading wire:target="login">Memverifikasi akun...</span>
                        <span class="material-symbols-outlined text-[18px]">login</span>
                    </button>
                </div>
            </form>

            <div class="mt-8 p-3.5 rounded-lg bg-surface-container-low text-on-surface flex items-start gap-3">
                <span class="material-symbols-outlined text-[20px] text-primary shrink-0 mt-0.5">cloud_sync</span>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                    Akun Anda terhubung langsung dengan sistem sinkronisasi nilai CAT BKN dan riwayat pengerjaan modul TWK, TIU, serta TKP.
                </p>
            </div>

            <div class="mt-6 flex items-center justify-center gap-2 text-xs text-outline">
                <span class="material-symbols-outlined text-[15px]">lock_clock</span>
                <span>Enkripsi 256-Bit SSL &bull; Sertifikasi Keamanan Data Peserta</span>
            </div>
        </div>

        <footer class="w-full flex flex-wrap justify-between items-center gap-2 text-xs text-on-surface-variant pt-6 border-t border-surface-variant">
            <div class="flex flex-wrap items-center gap-4">
                <a class="hover:text-primary transition-colors" href="#">Panduan Pendaftaran</a>
                <span>&bull;</span>
                <a class="hover:text-primary transition-colors" href="#">Format Soal SKD</a>
                <span>&bull;</span>
                <a class="hover:text-primary transition-colors" href="#">Pusat Bantuan</a>
            </div>
            <div class="text-xs text-outline">
                Server CAT: <span class="font-mono text-primary font-medium">BKN-JKT-04 [Aktif]</span>
            </div>
        </footer>
    </div>
</div>
