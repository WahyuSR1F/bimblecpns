<?php

use Illuminate\Support\Facades\Artisan;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component
{
    public string $merchantId = '';

    public string $clientKey = '';

    public string $serverKey = '';

    public bool $isProduction = false;

    public string $snapUrl = 'https://app.sandbox.midtrans.com/snap/snap.js';

    public bool $saved = false;

    public function mount(): void
    {
        $this->merchantId = (string) config('services.midtrans.merchant_id', '');
        $this->clientKey = (string) config('services.midtrans.client_key', '');
        $this->serverKey = (string) config('services.midtrans.server_key', '');
        $this->isProduction = (bool) config('services.midtrans.is_production', false);
        $this->snapUrl = (string) config('services.midtrans.snap_url', 'https://app.sandbox.midtrans.com/snap/snap.js');
    }

    /**
     * @return array{configured: bool, mode: string, merchant_id: bool, client_key: bool, server_key: bool, snap_url: string}
     */
    #[Computed]
    public function gateway(): array
    {
        $configured = filled($this->clientKey) && filled($this->serverKey);

        return [
            'configured' => $configured,
            'mode' => $this->isProduction ? 'Production' : 'Sandbox',
            'merchant_id' => filled($this->merchantId),
            'client_key' => filled($this->clientKey),
            'server_key' => filled($this->serverKey),
            'snap_url' => $this->snapUrl,
        ];
    }

    public function save(): void
    {
        $this->validate([
            'clientKey' => ['required', 'string'],
            'serverKey' => ['required', 'string'],
            'snapUrl' => ['required', 'url'],
        ], [
            'clientKey.required' => 'Client key wajib diisi.',
            'serverKey.required' => 'Server key wajib diisi.',
            'snapUrl.required' => 'Snap URL wajib diisi.',
            'snapUrl.url' => 'Snap URL tidak valid.',
        ]);

        $this->writeEnv([
            'MIDTRANS_MERCHANT_ID' => $this->merchantId,
            'MIDTRANS_CLIENT_KEY' => $this->clientKey,
            'MIDTRANS_SERVER_KEY' => $this->serverKey,
            'MIDTRANS_IS_PRODUCTION' => $this->isProduction ? 'true' : 'false',
            'MIDTRANS_SNAP_URL' => $this->snapUrl,
        ]);

        config([
            'services.midtrans.merchant_id' => $this->merchantId,
            'services.midtrans.client_key' => $this->clientKey,
            'services.midtrans.server_key' => $this->serverKey,
            'services.midtrans.is_production' => $this->isProduction,
            'services.midtrans.snap_url' => $this->snapUrl,
        ]);

        try {
            Artisan::call('config:clear');
        } catch (Throwable $e) {
            // Abaikan jika config cache tidak tersedia.
        }

        $this->saved = true;
    }

    /**
     * @param  array<string, string>  $values
     */
    protected function writeEnv(array $values): void
    {
        $path = base_path('.env');

        if (! is_file($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES) ?: [];
        $keys = array_keys($values);
        $updated = [];

        foreach ($lines as $line) {
            $matched = false;

            foreach ($keys as $key) {
                if (preg_match('/^'.preg_quote($key, '/').'=/', $line) === 1) {
                    $updated[] = $key.'='.$this->formatEnvValue($values[$key]);
                    $matched = true;
                    unset($values[$key]);
                    break;
                }
            }

            if (! $matched) {
                $updated[] = $line;
            }
        }

        foreach ($values as $key => $value) {
            $updated[] = $key.'='.$this->formatEnvValue($value);
        }

        file_put_contents($path, implode(PHP_EOL, $updated).PHP_EOL);
    }

    protected function formatEnvValue(string $value): string
    {
        if ($value === '') {
            return '""';
        }

        if (preg_match('/\s|#/', $value) === 1) {
            return '"'.str_replace('"', '\\"', $value).'"';
        }

        return $value;
    }
}; ?>

<div class="space-y-5">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Pengaturan Pembayaran</h1>
            <p class="mt-1 text-[12px] text-on-surface-variant">Panduan setup gateway pembayaran untuk website. Untuk pemula, Midtrans lebih mudah karena Snap UI, sandbox, dan dokumentasi lengkap.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
        <div class="rounded-xl border border-border-subtle bg-white p-5 shadow-sm xl:col-span-2">
            <h2 class="text-[15px] font-bold text-on-surface">Status Midtrans</h2>
            <p class="mt-0.5 text-[12px] text-on-surface-variant">Kredensial dibaca dari environment (.env). Isi variabel berikut lalu restart server.</p>

            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[12px] font-semibold text-on-surface">Merchant ID</span>
                        <span class="text-[11px] font-bold {{ $this->gateway['merchant_id'] ? 'text-pass-green' : 'text-status-ragu' }}">{{ $this->gateway['merchant_id'] ? 'READY' : 'PENDING' }}</span>
                    </div>
                    <p class="mt-1 text-[11px] text-on-surface-variant">MIDTRANS_MERCHANT_ID</p>
                </div>
                <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[12px] font-semibold text-on-surface">Client Key</span>
                        <span class="text-[11px] font-bold {{ $this->gateway['client_key'] ? 'text-pass-green' : 'text-status-ragu' }}">{{ $this->gateway['client_key'] ? 'READY' : 'PENDING' }}</span>
                    </div>
                    <p class="mt-1 text-[11px] text-on-surface-variant">MIDTRANS_CLIENT_KEY</p>
                </div>
                <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[12px] font-semibold text-on-surface">Server Key</span>
                        <span class="text-[11px] font-bold {{ $this->gateway['server_key'] ? 'text-pass-green' : 'text-status-ragu' }}">{{ $this->gateway['server_key'] ? 'READY' : 'PENDING' }}</span>
                    </div>
                    <p class="mt-1 text-[11px] text-on-surface-variant">MIDTRANS_SERVER_KEY</p>
                </div>
                <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[12px] font-semibold text-on-surface">Mode</span>
                        <span class="text-[11px] font-bold text-primary">{{ $this->gateway['mode'] }}</span>
                    </div>
                    <p class="mt-1 text-[11px] text-on-surface-variant">MIDTRANS_IS_PRODUCTION (false = Sandbox)</p>
                </div>
            </div>

            <div class="mt-4 rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                <div class="text-[12px] font-semibold text-on-surface">Snap URL</div>
                <div class="mt-1 break-all font-mono text-[11px] text-on-surface-variant">{{ $this->gateway['snap_url'] }}</div>
            </div>

            <div class="mt-4 flex items-center gap-2 rounded border border-primary/20 bg-primary-light p-3 text-[12px] text-primary">
                <span class="material-symbols-outlined shrink-0 text-[18px]">info</span>
                <span>Status keseluruhan: <strong>{{ $this->gateway['configured'] ? 'Siap digunakan' : 'Belum dikonfigurasi' }}</strong>. Setelah .env diisi, transaksi otomatis aktif.</span>
            </div>
        </div>

        <div class="space-y-5">
            <div class="rounded-xl border border-border-subtle bg-white p-5 shadow-sm">
                <h2 class="text-[15px] font-bold text-on-surface">Rekomendasi Gateway</h2>
                <div class="mt-3 space-y-3 text-[12px] text-on-surface-variant">
                    <div class="rounded-lg border border-pass-green/20 bg-pass-green/5 p-3">
                        <div class="font-bold text-pass-green">Midtrans (Disarankan untuk pemula)</div>
                        <p class="mt-1">Snap UI siap pakai, sandbox gratis, dokumentasi Indonesia lengkap, dan webhook standar.</p>
                    </div>
                    <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                        <div class="font-bold text-on-surface">Xendit</div>
                        <p class="mt-1">Bagus untuk skala besar, tetapi integrasi dan verifikasi bisnis biasanya lebih kompleks untuk pemula.</p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-border-subtle bg-white p-5 shadow-sm">
                <h2 class="text-[15px] font-bold text-on-surface">Langkah Setup Midtrans</h2>
                <ol class="mt-3 list-decimal space-y-2 pl-5 text-[12px] text-on-surface-variant">
                    <li>Daftar akun di Midtrans dan aktifkan mode Sandbox.</li>
                    <li>Salin Merchant ID, Client Key, dan Server Key ke .env.</li>
                    <li>Set <code class="rounded bg-surface px-1">MIDTRANS_IS_PRODUCTION=false</code> untuk testing.</li>
                    <li>Uji pembayaran via Snap di halaman checkout.</li>
                    <li>Setelah live, ubah ke Production dan isi key Production.</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-border-subtle bg-white p-5 shadow-sm">
        <h2 class="text-[15px] font-bold text-on-surface">Isi Kredensial dari Sini</h2>
        <p class="mt-0.5 text-[12px] text-on-surface-variant">Data akan disimpan ke file .env dan config aplikasi.</p>

        @if ($saved)
            <div class="mt-3 rounded-lg border border-pass-green/20 bg-pass-green/10 p-3 text-[12px] font-semibold text-pass-green">
                Pengaturan pembayaran berhasil disimpan.
            </div>
        @endif

        <form wire:submit="save" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-[12px] font-semibold text-on-surface">Merchant ID</label>
                <input wire:model="merchantId" type="text" class="h-9 w-full rounded-lg border border-border-subtle bg-surface px-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none" placeholder="G123456789">
            </div>
            <div>
                <label class="mb-1 block text-[12px] font-semibold text-on-surface">Client Key <span class="text-fail-red">*</span></label>
                <input wire:model="clientKey" type="text" class="h-9 w-full rounded-lg border border-border-subtle bg-surface px-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none" placeholder="SB-Mid-client-...">
                @error('clientKey') <p class="mt-1 text-[11px] text-fail-red">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-[12px] font-semibold text-on-surface">Server Key <span class="text-fail-red">*</span></label>
                <input wire:model="serverKey" type="password" class="h-9 w-full rounded-lg border border-border-subtle bg-surface px-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none" placeholder="SB-Mid-server-...">
                @error('serverKey') <p class="mt-1 text-[11px] text-fail-red">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-[12px] font-semibold text-on-surface">Snap URL <span class="text-fail-red">*</span></label>
                <input wire:model="snapUrl" type="url" class="h-9 w-full rounded-lg border border-border-subtle bg-surface px-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none" placeholder="https://app.sandbox.midtrans.com/snap/snap.js">
                @error('snapUrl') <p class="mt-1 text-[11px] text-fail-red">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-center gap-2 pt-6">
                <input wire:model="isProduction" type="checkbox" id="isProduction" class="h-4 w-4 rounded border-border-subtle text-primary focus:ring-primary">
                <label for="isProduction" class="text-[12px] font-semibold text-on-surface">Mode Production</label>
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="inline-flex h-9 items-center gap-2 rounded-lg bg-primary-container px-4 text-[13px] font-bold text-on-primary shadow-sm transition-colors hover:bg-primary">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </form>
    </div>
</div>
