<?php

use Illuminate\Support\Facades\Artisan;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component
{
    public string $apiKey = '';

    public string $baseUrl = 'https://api.mayar.id/hl/v2';

    public bool $isProduction = false;

    public bool $saved = false;

    public function mount(): void
    {
        $this->apiKey = (string) config('services.mayar.api_key', '');
        $this->baseUrl = (string) config('services.mayar.base_url', 'https://api.mayar.id/hl/v2');
        $this->isProduction = (bool) config('services.mayar.is_production', false);
    }

    /**
     * @return array{configured: bool, mode: string, api_key: bool, base_url: string}
     */
    #[Computed]
    public function gateway(): array
    {
        $configured = filled($this->apiKey);

        return [
            'configured' => $configured,
            'mode' => $this->isProduction ? 'Production' : 'Sandbox',
            'api_key' => filled($this->apiKey),
            'base_url' => $this->baseUrl,
        ];
    }

    public function save(): void
    {
        $this->validate([
            'apiKey' => ['required', 'string'],
            'baseUrl' => ['required', 'url'],
        ], [
            'apiKey.required' => 'API key wajib diisi.',
            'baseUrl.required' => 'Base URL wajib diisi.',
            'baseUrl.url' => 'Base URL tidak valid.',
        ]);

        try {
            $this->writeEnv([
                'MAYAR_API_KEY' => $this->apiKey,
                'MAYAR_API_TOKEN' => $this->apiKey,
                'MAYAR_SECRET_KEY' => $this->apiKey,
                'MAYAR_IS_PRODUCTION' => $this->isProduction ? 'true' : 'false',
                'MAYAR_BASE_URL' => $this->baseUrl,
            ]);

            config([
                'services.mayar.api_key' => $this->apiKey,
                'services.mayar.key' => $this->apiKey,
                'services.mayar.token' => $this->apiKey,
                'services.mayar.secret_key' => $this->apiKey,
                'services.mayar.is_production' => $this->isProduction,
                'services.mayar.base_url' => $this->baseUrl,
                'services.mayar.snap_url' => $this->baseUrl,
            ]);

            try {
                Artisan::call('config:clear');
            } catch (Throwable $e) {
                // Abaikan jika config cache tidak tersedia.
            }
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal menyimpan pengaturan: '.$e->getMessage(), variant: 'danger');

            return;
        }

        $this->saved = true;
        \Flux\Flux::toast('Pengaturan pembayaran berhasil disimpan.', variant: 'success');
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
            <p class="mt-1 text-[12px] text-on-surface-variant">Panduan setup gateway pembayaran untuk website. Untuk pemula, Mayar lebih mudah karena invoice, payment link, sandbox, dan dokumentasi lengkap.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
        <div class="rounded-xl border border-border-subtle bg-white p-5 shadow-sm xl:col-span-2">
            <h2 class="text-[15px] font-bold text-on-surface">Status Mayar</h2>
            <p class="mt-0.5 text-[12px] text-on-surface-variant">Kredensial dibaca dari environment (.env). Isi variabel berikut lalu restart server.</p>

            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[12px] font-semibold text-on-surface">API Key</span>
                        <span class="text-[11px] font-bold {{ $this->gateway['api_key'] ? 'text-pass-green' : 'text-status-ragu' }}">{{ $this->gateway['api_key'] ? 'READY' : 'PENDING' }}</span>
                    </div>
                    <p class="mt-1 text-[11px] text-on-surface-variant">MAYAR_API_KEY</p>
                </div>
                <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[12px] font-semibold text-on-surface">Mode</span>
                        <span class="text-[11px] font-bold text-primary">{{ $this->gateway['mode'] }}</span>
                    </div>
                    <p class="mt-1 text-[11px] text-on-surface-variant">MAYAR_IS_PRODUCTION (false = Sandbox)</p>
                </div>
            </div>

            <div class="mt-4 rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                <div class="text-[12px] font-semibold text-on-surface">Base URL</div>
                <div class="mt-1 break-all font-mono text-[11px] text-on-surface-variant">{{ $this->gateway['base_url'] }}</div>
            </div>

            <div class="mt-4 rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                <div class="text-[12px] font-semibold text-on-surface">Webhook URL (Mayar)</div>
                <div class="mt-1 break-all font-mono text-[11px] text-on-surface-variant">{{ url('/webhooks/mayar') }}</div>
                <p class="mt-1 text-[11px] text-on-surface-variant">Daftarkan URL ini di dashboard Mayar (menu Integration/Webhook) agar status transaksi ter-update otomatis.</p>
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
                        <div class="font-bold text-pass-green">Mayar (Disarankan)</div>
                        <p class="mt-1">Invoice, payment link, sandbox gratis, dokumentasi Indonesia lengkap, dan webhook standar.</p>
                    </div>
                    <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                        <div class="font-bold text-on-surface">Midtrans</div>
                        <p class="mt-1">Alternatif gateway lain, tetapi integrasi saat ini menggunakan Mayar.</p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-border-subtle bg-white p-5 shadow-sm">
                <h2 class="text-[15px] font-bold text-on-surface">Langkah Setup Mayar</h2>
                <ol class="mt-3 list-decimal space-y-2 pl-5 text-[12px] text-on-surface-variant">
                    <li>Daftar akun di Mayar dan aktifkan mode Sandbox (web.mayar.io).</li>
                    <li>Salin API Key ke .env sebagai MAYAR_API_KEY.</li>
                    <li>Set <code class="rounded bg-surface px-1">MAYAR_IS_PRODUCTION=false</code> untuk testing.</li>
                    <li>Uji pembayaran via invoice/payment link di halaman checkout.</li>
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
            <div class="sm:col-span-2">
                <label class="mb-1 block text-[12px] font-semibold text-on-surface">API Key <span class="text-fail-red">*</span></label>
                <input wire:model="apiKey" type="password" class="h-9 w-full rounded-lg border border-border-subtle bg-surface px-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none" placeholder="Paste-Your-API-Key-Here">
                @error('apiKey') <p class="mt-1 text-[11px] text-fail-red">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-[12px] font-semibold text-on-surface">Base URL <span class="text-fail-red">*</span></label>
                                                    <input wire:model="baseUrl" type="url" class="h-9 w-full rounded-lg border border-border-subtle bg-surface px-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none" placeholder="https://api.mayar.id/hl/v2">
                @error('baseUrl') <p class="mt-1 text-[11px] text-fail-red">{{ $message }}</p> @enderror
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
