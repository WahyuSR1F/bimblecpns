<?php

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.landing', ['title' => 'Lupa Kata Sandi — ASNVERSE'])] class extends Component {
    public int $step = 1;

    public string $email = '';
    public string $code = '';
    public string $password = '';
    public string $password_confirmation = '';
    public int $resendCount = 0;

    protected function otpKey(): string
    {
        return 'password_reset_otp:' . strtolower(trim($this->email));
    }

    public function sendCode(): void
    {
        $this->validate(
            ['email' => ['required', 'string', 'email']],
            [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email belum valid.',
            ],
            ['email' => 'email'],
        );

        $user = User::where('email', $this->email)->first();

        if (! $user) {
            $this->addError('email', 'Email tidak terdaftar di portal ASNVERSE.');

            return;
        }

        $code = (string) random_int(100000, 999999);

        Cache::put($this->otpKey(), $code, now()->addMinutes(10));

        Mail::raw(
            "Kode reset kata sandi ASNVERSE Anda: {$code}\n\nKode berlaku 10 menit. Jangan bagikan kode ini kepada siapapun.",
            function ($message) {
                $message->to($this->email)->subject('Kode Reset Kata Sandi ASNVERSE');
            }
        );

        $this->step = 2;
        $this->code = '';
    }

    public function sendPasswordResetLink(): void
    {
        $this->validate(
            ['email' => ['required', 'string', 'email']],
            [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email belum valid.',
            ],
            ['email' => 'email'],
        );

        Password::sendResetLink($this->only('email'));

        session()->flash('status', 'Tautan reset kata sandi akan dikirim jika email terdaftar.');
    }

    public function verifyCode(): void
    {
        $this->validate(
            ['code' => ['required', 'digits:6']],
            [
                'code.required' => 'Kode wajib diisi.',
                'code.digits' => 'Kode harus 6 digit angka.',
            ],
            ['code' => 'kode'],
        );

        $stored = Cache::get($this->otpKey());

        if (! $stored || ! hash_equals((string) $stored, (string) $this->code)) {
            $this->addError('code', 'Kode tidak valid atau sudah kedaluwarsa.');

            return;
        }

        $this->step = 3;
    }

    public function resendCode(): void
    {
        $this->sendCode();
        $this->resendCount++;
    }

    public function resetPassword(): void
    {
        $this->validate(
            [
                'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            ],
            [
                'password.required' => 'Kata sandi baru wajib diisi.',
                'password.confirmed' => 'Konfirmasi kata sandi belum cocok.',
            ],
            ['password' => 'kata sandi'],
        );

        $stored = Cache::get($this->otpKey());

        if (! $stored) {
            $this->addError('password', 'Sesi reset kedaluwarsa. Ulangi proses dari awal.');

            $this->step = 1;

            return;
        }

        $user = User::where('email', $this->email)->first();

        if (! $user) {
            $this->addError('password', 'Akun tidak ditemukan.');

            return;
        }

        $user->forceFill([
            'password' => Hash::make($this->password),
            'remember_token' => \Illuminate\Support\Str::random(60),
        ])->save();

        Cache::forget($this->otpKey());

        session()->flash('status', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru.');

        $this->redirectRoute('login', navigate: true);
    }

    public function backToEmail(): void
    {
        $this->step = 1;
        $this->code = '';
        $this->password = '';
        $this->password_confirmation = '';
    }
}; ?>

<div class="w-full min-h-screen grid grid-cols-1 lg:grid-cols-12 bg-surface">
    {{-- LEFT PANEL: brand anchor --}}
    <div class="lg:col-span-5 bg-primary relative overflow-hidden flex flex-col justify-between p-6 sm:p-10 lg:p-12 text-on-primary">
        <div class="absolute inset-0 pointer-events-none opacity-10 bg-[radial-gradient(#B3C9FF_1px,transparent_1px)] [background-size:24px_24px]"></div>
        <div class="relative z-10 space-y-6">
            <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3">
                <img src="{{ asset('images/brand/logo-96.png') }}" alt="Logo ASNVERSE" class="h-10 w-10 rounded-lg shadow-sm">
                <div>
                    <span class="font-headline-sm text-headline-sm tracking-tight text-surface-container-lowest block">ASNVERSE</span>
                    <span class="font-label-sm text-label-sm text-primary-fixed-dim uppercase tracking-wider block -mt-1">CAT BKN Preparation</span>
                </div>
            </a>
            <div class="pt-6 sm:pt-10">
                <span class="font-label-md text-label-md text-secondary-fixed uppercase tracking-wider block mb-2">Pemulihan Akun</span>
                <h1 class="font-headline-lg text-headline-lg tracking-tight text-surface-container-lowest leading-snug">
                    Lupa Kata Sandi? Kami Bantu Pulihkan Akses Anda.
                </h1>
                <p class="font-body-md text-body-md text-primary-fixed-dim mt-3 leading-relaxed max-w-lg">
                    Masukkan email akun Anda dan kami akan mengirimkan kode OTP untuk membuat kata sandi baru secara aman.
                </p>
            </div>
            <div class="space-y-3 pt-2">
                <div class="flex items-start gap-3.5 p-3.5 rounded-xl bg-primary-container/40">
                    <div class="p-2 rounded-lg bg-primary-container text-secondary-fixed shrink-0">
                        <span class="material-symbols-outlined text-[20px]">mail_lock</span>
                    </div>
                    <div>
                        <h2 class="font-title-sm text-title-sm text-surface-container-lowest">Kode OTP Aman</h2>
                        <p class="font-body-sm text-body-sm text-primary-fixed-dim mt-0.5 leading-snug">
                            Kode 6 digit dikirim ke email terdaftar dan berlaku 10 menit.
                        </p>
                    </div>
                </div>
                <div class="flex items-start gap-3.5 p-3.5 rounded-xl bg-primary-container/40">
                    <div class="p-2 rounded-lg bg-primary-container text-primary-fixed shrink-0">
                        <span class="material-symbols-outlined text-[20px]">shield</span>
                    </div>
                    <div>
                        <h2 class="font-title-sm text-title-sm text-surface-container-lowest">Keamanan Data Peserta</h2>
                        <p class="font-body-sm text-body-sm text-primary-fixed-dim mt-0.5 leading-snug">
                            Proses pemulihan mengikuti standar keamanan portal ASNVERSE.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="relative z-10 pt-6 text-xs text-surface-container-highest/60">
            &copy; 2025 ASNVERSE. Hak Cipta Dilindungi.
        </div>
    </div>
    {{-- RIGHT PANEL: forgot password form --}}
    <div class="lg:col-span-7 flex flex-col justify-between p-6 sm:p-12 lg:p-16 bg-surface">
        <div class="flex items-center justify-between sm:justify-end gap-3 pb-8">
            <span class="font-body-sm text-body-sm text-on-surface-variant">Sudah ingat kata sandi?</span>
            <a
                href="{{ route('login') }}"
                wire:navigate
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-surface-container-lowest text-primary font-label-md text-label-md shadow-sm hover:bg-surface-container transition-colors"
            >
                <span>Masuk di Sini</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>
        <div class="w-full max-w-[420px] mx-auto space-y-6">

            @if ($step === 1)
                <div class="space-y-1">
                    <span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Pemulihan Akun</span>
                    <h2 class="font-headline-md text-headline-md text-on-surface tracking-tight">Lupa Kata Sandi</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                        Masukkan email akun Anda untuk menerima kode OTP reset kata sandi.
                    </p>
                </div>
                @if (session('status'))
                    <div class="mb-6 p-3.5 rounded-lg bg-primary-fixed text-on-primary-fixed flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[20px] shrink-0">mark_email_read</span>
                        <p class="font-body-sm text-body-sm">{{ session('status') }}</p>
                    </div>
                @endif
                <form wire:submit="sendCode" class="space-y-4">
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
                                autocomplete="email"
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
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full h-11 px-5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md font-semibold shadow-md flex items-center justify-center gap-2 transition-all duration-150 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 disabled:opacity-70 disabled:cursor-wait"
                            wire:loading.attr="disabled"
                            wire:target="sendCode"
                        >
                            <span wire:loading.remove wire:target="sendCode">Kirim Kode OTP</span>
                            <span wire:loading wire:target="sendCode">Mengirim kode...</span>
                            <span class="material-symbols-outlined text-[18px]">send</span>
                        </button>
                    </div>
                </form>
            @elseif ($step === 2)
                <div class="space-y-1">
                    <span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Verifikasi Kode</span>
                    <h2 class="font-headline-md text-headline-md text-on-surface tracking-tight">Masukkan Kode OTP</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                        Kami telah mengirim kode 6 digit ke <span class="font-medium text-on-surface">{{ $email }}</span>. Masukkan kode untuk melanjutkan.
                    </p>
                </div>
                <div wire:key="otp-timer-{{ $resendCount }}" x-data="{ remaining: 600, timer: null }" x-init="timer = setInterval(() => { if (remaining > 0) remaining--; else clearInterval(timer); }, 1000)" class="flex items-center gap-2 text-xs text-on-surface-variant">
                    <span class="material-symbols-outlined text-[16px]">timer</span>
                    <span x-show="remaining > 0">Kode berlaku <span x-text="Math.floor(remaining/60).toString().padStart(2,'0') + ':' + (remaining%60).toString().padStart(2,'0')"></span> menit.</span>
                    <span x-show="remaining === 0" class="text-error">Kode kedaluwarsa. Kirim ulang kode baru.</span>
                </div>
                <form wire:submit="verifyCode" class="space-y-4">
                    <div class="space-y-1.5">
                        <label class="block font-label-md text-label-md text-on-surface" for="code">Kode OTP</label>
                        <div @class([
                            'relative rounded-lg bg-surface-container-lowest shadow-sm flex items-center',
                            'ring-2 ring-error' => $errors->has('code'),
                        ])>
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[20px] text-outline pointer-events-none">pin</span>
                            <input
                                wire:model="code"
                                id="code"
                                name="code"
                                type="text"
                                inputmode="numeric"
                                pattern="[0-9]*"
                                maxlength="6"
                                placeholder="123456"
                                required
                                autofocus
                                class="w-full h-11 pl-11 pr-4 rounded-lg bg-transparent text-on-surface placeholder:text-outline font-body-md text-body-md tracking-[0.3em] focus:outline-none focus:ring-2 focus:ring-primary"
                            >
                        </div>
                        @error('code')
                            <p class="font-body-sm text-body-sm text-error flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">error</span>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full h-11 px-5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md font-semibold shadow-md flex items-center justify-center gap-2 transition-all duration-150 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 disabled:opacity-70 disabled:cursor-wait"
                            wire:loading.attr="disabled"
                            wire:target="verifyCode"
                        >
                            <span wire:loading.remove wire:target="verifyCode">Verifikasi Kode</span>
                            <span wire:loading wire:target="verifyCode">Memverifikasi...</span>
                            <span class="material-symbols-outlined text-[18px]">verified</span>
                        </button>
                    </div>
                </form>
                <div class="flex items-center justify-between text-xs text-on-surface-variant">
                    <button type="button" wire:click="backToEmail" class="hover:text-primary transition-colors">Ganti email</button>
                    <button type="button" wire:click="resendCode" class="hover:text-primary transition-colors" wire:loading.attr="disabled" wire:target="resendCode">Kirim ulang kode</button>
                </div>
            @elseif ($step === 3)
                <div class="space-y-1">
                    <span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Kata Sandi Baru</span>
                    <h2 class="font-headline-md text-headline-md text-on-surface tracking-tight">Perbarui Kata Sandi</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                        Kode terverifikasi. Masukkan kata sandi baru untuk akun Anda.
                    </p>
                </div>
                <form wire:submit="resetPassword" class="space-y-4">
                    <div class="space-y-1.5">
                        <label class="block font-label-md text-label-md text-on-surface" for="password">Kata Sandi Baru</label>
                        <div @class([
                            'relative rounded-lg bg-surface-container-lowest shadow-sm flex items-center',
                            'ring-2 ring-error' => $errors->has('password'),
                        ])>
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[20px] text-outline pointer-events-none">lock</span>
                            <input
                                wire:model="password"
                                id="password"
                                name="password"
                                type="password"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                                required
                                autofocus
                                class="w-full h-11 pl-11 pr-4 rounded-lg bg-transparent text-on-surface placeholder:text-outline font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                            >
                        </div>
                        @error('password')
                            <p class="font-body-sm text-body-sm text-error flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">error</span>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="block font-label-md text-label-md text-on-surface" for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                        <div class="relative rounded-lg bg-surface-container-lowest shadow-sm flex items-center">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[20px] text-outline pointer-events-none">lock</span>
                            <input
                                wire:model="password_confirmation"
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                placeholder="Ulangi kata sandi baru"
                                autocomplete="new-password"
                                required
                                class="w-full h-11 pl-11 pr-4 rounded-lg bg-transparent text-on-surface placeholder:text-outline font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                            >
                        </div>
                    </div>
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full h-11 px-5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md font-semibold shadow-md flex items-center justify-center gap-2 transition-all duration-150 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 disabled:opacity-70 disabled:cursor-wait"
                            wire:loading.attr="disabled"
                            wire:target="resetPassword"
                        >
                            <span wire:loading.remove wire:target="resetPassword">Simpan Kata Sandi Baru</span>
                            <span wire:loading wire:target="resetPassword">Menyimpan...</span>
                            <span class="material-symbols-outlined text-[18px]">save</span>
                        </button>
                    </div>
                </form>
            @endif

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
