<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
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
}; ?>

<div class="flex flex-col gap-6">
    <x-auth-header title="Lupa Kata Sandi" description="Masukkan email akun Anda untuk menerima tautan reset kata sandi" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="flex flex-col gap-6">
        <!-- Email Address -->
        <div class="grid gap-2">
            <flux:input wire:model="email" label="Email Terdaftar" type="email" name="email" required autofocus placeholder="email@example.com" />
        </div>

        <flux:button variant="primary" type="submit" class="w-full">Kirim Tautan Reset</flux:button>
    </form>

    <div class="space-x-1 text-center text-sm text-zinc-400">
        Atau, kembali ke
        <x-text-link href="{{ route('login') }}">halaman masuk</x-text-link>
    </div>
</div>
