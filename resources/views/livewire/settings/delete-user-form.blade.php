<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component {
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        \Flux\Flux::toast('Akun berhasil dihapus.', variant: 'success');
        $this->redirect('/', navigate: true);
    }
}; ?>

<section class="space-y-3">
    <h3 class="text-[13px] font-bold text-fail-red">Hapus Akun</h3>
    <p class="text-[12px] text-on-surface-variant">Akun beserta seluruh data tryout dan riwayat belajar Anda akan dihapus permanen.</p>

    <flux:modal.trigger name="confirm-user-deletion">
        <flux:button variant="danger" size="sm" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
            Hapus Akun Saya
        </flux:button>
    </flux:modal.trigger>

    <flux:modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable class="max-w-lg">
        <form wire:submit="deleteUser" class="space-y-6">
            <div>
                <flux:heading size="lg">Yakin ingin menghapus akun Anda?</flux:heading>

                <flux:subheading>
                    Setelah akun dihapus, seluruh data Anda akan hilang permanen. Masukkan kata sandi untuk mengonfirmasi penghapusan akun.
                </flux:subheading>
            </div>

            <flux:input wire:model="password" id="password" label="Kata Sandi" type="password" name="password" />

            <div class="flex justify-end space-x-2">
                <flux:modal.close>
                    <flux:button variant="filled">Batal</flux:button>
                </flux:modal.close>

                <flux:button variant="danger" type="submit">Hapus Akun</flux:button>
            </div>
        </form>
    </flux:modal>
</section>
