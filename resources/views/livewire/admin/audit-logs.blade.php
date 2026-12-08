<?php

use App\Models\AntiCheatSetting;
use App\Models\CheatLog;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component
{
    public bool $enabled = true;

    public int $maxTabSwitches = 3;

    public bool $autoSubmitOnViolation = true;

    public bool $blockCopyPaste = true;

    public bool $logIpAddress = true;

    public bool $saved = false;

    public function mount(): void
    {
        $settings = AntiCheatSetting::allWithDefaults([
            'enabled' => true,
            'max_tab_switches' => 3,
            'auto_submit_on_violation' => true,
            'block_copy_paste' => true,
            'log_ip_address' => true,
        ]);

        $this->enabled = (bool) $settings['enabled'];
        $this->maxTabSwitches = (int) $settings['max_tab_switches'];
        $this->autoSubmitOnViolation = (bool) $settings['auto_submit_on_violation'];
        $this->blockCopyPaste = (bool) $settings['block_copy_paste'];
        $this->logIpAddress = (bool) $settings['log_ip_address'];
    }

    public function save(): void
    {
        $this->validate([
            'maxTabSwitches' => ['required', 'integer', 'min:1', 'max:20'],
        ], [
            'maxTabSwitches.required' => 'Batas pelanggaran wajib diisi.',
            'maxTabSwitches.min' => 'Batas pelanggaran minimal 1.',
            'maxTabSwitches.max' => 'Batas pelanggaran maksimal 20.',
        ]);

        AntiCheatSetting::putMany([
            'enabled' => $this->enabled,
            'max_tab_switches' => $this->maxTabSwitches,
            'auto_submit_on_violation' => $this->autoSubmitOnViolation,
            'block_copy_paste' => $this->blockCopyPaste,
            'log_ip_address' => $this->logIpAddress,
        ]);

        $this->saved = true;
        \Flux\Flux::toast('Pengaturan anti-cheat berhasil disimpan.', variant: 'success');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, CheatLog>
     */
    #[Computed]
    public function logs(): \Illuminate\Database\Eloquent\Collection
    {
        return CheatLog::query()
            ->with(['user', 'attempt'])
            ->latest()
            ->limit(50)
            ->get();
    }

    #[Computed]
    public function stats(): array
    {
        return [
            'total' => CheatLog::query()->count(),
            'today' => CheatLog::query()->whereDate('created_at', now()->toDateString())->count(),
            'users' => CheatLog::query()->distinct('user_id')->count('user_id'),
        ];
    }
};

?>

<div class="space-y-5">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Log Audit &amp; Anti-Cheat</h1>
            <p class="mt-1 text-[12px] text-on-surface-variant">Pantau peserta yang terindikasi curang dan atur proteksi anti-cheat untuk simulasi ujian member.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-on-surface-variant">Total Pelanggaran</p>
            <p class="mt-1 text-[22px] font-bold text-on-surface">{{ number_format($this->stats['total'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-on-surface-variant">Hari Ini</p>
            <p class="mt-1 text-[22px] font-bold text-on-surface">{{ number_format($this->stats['today'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-on-surface-variant">Peserta Terindikasi</p>
            <p class="mt-1 text-[22px] font-bold text-on-surface">{{ number_format($this->stats['users'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
        <div class="rounded-xl border border-border-subtle bg-white p-5 shadow-sm xl:col-span-1">
            <h2 class="text-[15px] font-bold text-on-surface">Pengaturan Anti-Cheat Simulasi</h2>
            <p class="mt-0.5 text-[12px] text-on-surface-variant">Pengaturan ini berlaku untuk ruang ujian simulasi CAT member.</p>

            @if ($saved)
                <div class="mt-3 rounded-lg border border-pass-green/20 bg-pass-green/10 px-3 py-2 text-[12px] font-semibold text-pass-green">
                    Pengaturan berhasil disimpan.
                </div>
            @endif

            <form wire:submit="save" class="mt-4 space-y-4">
                <label class="flex items-center justify-between gap-3 rounded-lg border border-border-subtle bg-surface-subtle/40 px-3 py-2.5">
                    <span class="text-[12.5px] font-semibold text-on-surface">Aktifkan anti-cheat</span>
                    <input type="checkbox" wire:model="enabled" class="h-4 w-4 rounded border-border-subtle text-primary focus:ring-primary">
                </label>

                <div>
                    <label class="mb-1 block text-[12px] font-semibold text-on-surface">Batas pelanggaran sebelum auto-submit</label>
                    <input type="number" min="1" max="20" wire:model="maxTabSwitches" class="w-full rounded-lg border border-border-subtle bg-white px-3 py-2 text-[12.5px] text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    @error('maxTabSwitches')
                        <p class="mt-1 text-[11px] font-semibold text-fail-red">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center justify-between gap-3 rounded-lg border border-border-subtle bg-surface-subtle/40 px-3 py-2.5">
                    <span class="text-[12.5px] font-semibold text-on-surface">Auto-submit saat pelanggaran melebihi batas</span>
                    <input type="checkbox" wire:model="autoSubmitOnViolation" class="h-4 w-4 rounded border-border-subtle text-primary focus:ring-primary">
                </label>

                <label class="flex items-center justify-between gap-3 rounded-lg border border-border-subtle bg-surface-subtle/40 px-3 py-2.5">
                    <span class="text-[12.5px] font-semibold text-on-surface">Blokir copy, paste, dan klik kanan</span>
                    <input type="checkbox" wire:model="blockCopyPaste" class="h-4 w-4 rounded border-border-subtle text-primary focus:ring-primary">
                </label>

                <label class="flex items-center justify-between gap-3 rounded-lg border border-border-subtle bg-surface-subtle/40 px-3 py-2.5">
                    <span class="text-[12.5px] font-semibold text-on-surface">Catat alamat IP pelanggar</span>
                    <input type="checkbox" wire:model="logIpAddress" class="h-4 w-4 rounded border-border-subtle text-primary focus:ring-primary">
                </label>

                <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-primary px-4 py-2.5 text-[12.5px] font-semibold text-white shadow-sm transition-colors hover:bg-primary/90">
                    Simpan Pengaturan
                </button>
            </form>
        </div>

        <div class="rounded-xl border border-border-subtle bg-white p-5 shadow-sm xl:col-span-2">
            <h2 class="text-[15px] font-bold text-on-surface">Daftar Peserta Terindikasi Curang</h2>
            <p class="mt-0.5 text-[12px] text-on-surface-variant">50 catatan pelanggaran terbaru dari ruang ujian simulasi.</p>

            @if ($this->logs->isEmpty())
                <div class="mt-6 rounded-lg border border-dashed border-border-subtle bg-surface-subtle/40 px-4 py-8 text-center">
                    <p class="text-[12.5px] font-semibold text-on-surface">Belum ada catatan pelanggaran.</p>
                    <p class="mt-1 text-[11px] text-on-surface-variant">Pelanggaran yang terdeteksi saat ujian akan muncul di sini.</p>
                </div>
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-border-subtle text-[12px]">
                        <thead class="bg-surface-subtle/60">
                            <tr>
                                <th class="px-3 py-2 text-left font-semibold text-on-surface-variant">Peserta</th>
                                <th class="px-3 py-2 text-left font-semibold text-on-surface-variant">Paket / Attempt</th>
                                <th class="px-3 py-2 text-left font-semibold text-on-surface-variant">Jenis Pelanggaran</th>
                                <th class="px-3 py-2 text-left font-semibold text-on-surface-variant">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-subtle">
                            @foreach ($this->logs as $log)
                                <tr>
                                    <td class="px-3 py-2">
                                        <p class="font-semibold text-on-surface">{{ $log->user?->name ?? 'Tidak diketahui' }}</p>
                                        <p class="text-[11px] text-on-surface-variant">{{ $log->user?->email }}</p>
                                    </td>
                                    <td class="px-3 py-2 text-on-surface-variant">
                                        {{ $log->attempt?->title ?? '-' }}
                                        @if ($log->attempt?->package_code)
                                            <span class="block font-mono text-[10px]">{{ $log->attempt->package_code }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="rounded bg-fail-red/10 px-2 py-0.5 text-[10px] font-bold text-fail-red">{{ str_replace('_', ' ', $log->violation_type) }}</span>
                                        @if ($log->details)
                                            <p class="mt-1 text-[11px] text-on-surface-variant">{{ $log->details }}</p>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-on-surface-variant whitespace-nowrap">
                                        {{ $log->created_at?->format('d M Y H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
