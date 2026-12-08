<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component {
    public string $name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id)
            ],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        \Flux\Flux::toast('Profil berhasil diperbarui.', variant: 'success');
        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout heading="Informasi Profil" subheading="Perbarui nama dan alamat email akun Anda.">
        <form wire:submit="updateProfileInformation" class="space-y-4">
            <div>
                <label for="name" class="mb-1 block text-[12px] font-semibold text-on-surface">Nama Lengkap</label>
                <input
                    id="name"
                    wire:model="name"
                    type="text"
                    name="name"
                    required
                    autofocus
                    autocomplete="name"
                    class="w-full rounded-lg border border-border-subtle bg-surface-subtle px-3 py-2 text-[13px] text-on-surface transition-colors placeholder:text-on-surface-variant/60 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                >
                @error('name')
                    <p class="mt-1 text-[11px] font-medium text-fail-red">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1 block text-[12px] font-semibold text-on-surface">Alamat Email</label>
                <input
                    id="email"
                    wire:model="email"
                    type="email"
                    name="email"
                    required
                    autocomplete="email"
                    class="w-full rounded-lg border border-border-subtle bg-surface-subtle px-3 py-2 text-[13px] text-on-surface transition-colors placeholder:text-on-surface-variant/60 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                >
                @error('email')
                    <p class="mt-1 text-[11px] font-medium text-fail-red">{{ $message }}</p>
                @enderror

                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                    <div class="mt-3 rounded-lg border border-status-ragu/40 bg-status-ragu/10 p-3">
                        <p class="text-[12px] text-on-surface">
                            Alamat email Anda belum terverifikasi.
                            <button
                                type="button"
                                wire:click.prevent="resendVerificationNotification"
                                class="font-semibold text-primary underline underline-offset-2"
                            >
                                Klik di sini untuk mengirim ulang email verifikasi.
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-1.5 text-[11px] font-semibold text-pass-green">Tautan verifikasi baru telah dikirim ke alamat email Anda.</p>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-3 border-t border-border-subtle pt-4">
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-primary px-4 py-2 text-[12.5px] font-bold text-white shadow-sm transition-colors hover:bg-primary-dark disabled:opacity-60"
                >
                    <span class="material-symbols-outlined text-[16px] leading-none">save</span>
                    <span>Simpan Perubahan</span>
                </button>

                <x-action-message class="text-[12px] font-semibold text-pass-green" on="profile-updated">
                    Tersimpan.
                </x-action-message>
            </div>
        </form>

        <div class="mt-6 border-t border-border-subtle pt-5">
            <livewire:settings.delete-user-form />
        </div>
    </x-settings.layout>
</section>
