<?php

use App\Models\Transaction;
use App\Services\MayarService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.landing', ['title' => 'Pembayaran Berhasil & Aktivasi Akun — ASNVERSE'])] class extends Component
{
    public string $plan;

    public ?string $reference = null;

    public ?Transaction $transaction = null;

    public ?string $statusMessage = null;

    public function mount(string $plan): void
    {
        abort_unless(is_array(config('plans.'.$plan)), 404);

        $this->plan = $plan;
        $this->reference = request()->query('reference');

        $this->loadTransaction();
    }

    public function loadTransaction(): void
    {
        if (! $this->reference) {
            $this->transaction = null;

            return;
        }

        $this->transaction = Transaction::query()
            ->where('reference', $this->reference)
            ->where('customer_email', Auth::user()?->email)
            ->latest('id')
            ->first();
    }

    public function checkPayment(): void
    {
        $this->statusMessage = null;
        $this->loadTransaction();

        if (! $this->transaction || ! $this->transaction->provider_reference) {
            $this->statusMessage = 'Transaksi belum ditemukan atau belum memiliki referensi Mayar.';

            return;
        }

        try {
            $remote = app(MayarService::class)->getTransaction($this->transaction->provider_reference);
        } catch (\Throwable $exception) {
            $this->statusMessage = 'Gagal memeriksa status pembayaran: '.$exception->getMessage();

            return;
        }

        $status = strtolower((string) ($remote['status'] ?? ''));

        if (in_array($status, ['paid', 'settled', 'success'], true)) {
            $this->transaction->update([
                'status' => 'paid',
                'paid_at' => $this->transaction->paid_at ?: now(),
                'settled_at' => $this->transaction->settled_at ?: now(),
                'payment_channel' => $this->transaction->payment_channel ?: ($remote['paymentMethod'] ?? null),
                'metadata' => array_merge($this->transaction->metadata ?? [], ['verified_transaction' => $remote]),
            ]);
            $this->statusMessage = 'Pembayaran terverifikasi. Akses paket aktif.';
        } elseif (in_array($status, ['expired', 'failed', 'cancelled'], true)) {
            $mapped = $status === 'expired' ? 'expired' : 'failed';
            $this->transaction->update([
                'status' => $mapped,
                'metadata' => array_merge($this->transaction->metadata ?? [], ['verified_transaction' => $remote]),
            ]);
            $this->statusMessage = 'Status pembayaran: '.$status.'.';
        } else {
            $this->transaction->update([
                'metadata' => array_merge($this->transaction->metadata ?? [], ['verified_transaction' => $remote]),
            ]);
            $this->statusMessage = 'Pembayaran masih menunggu konfirmasi (status: '.($status ?: 'unknown').').';
        }

        $this->loadTransaction();
    }

    /**
     * @return array<string, mixed>
     */
    public function plan(): array
    {
        return config('plans.'.$this->plan);
    }

    public function rupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    /**
     * @return array{list_price: int, discount: int, fee: int, total: int}
     */
    public function totals(): array
    {
        $plan = $this->plan();
        $listPrice = $plan['list_price'] ?? $plan['price'];

        return [
            'list_price' => $listPrice,
            'discount' => max($listPrice - $plan['price'], 0),
            'fee' => 0,
            'total' => $plan['price'],
        ];
    }

    public function invoiceNumber(): string
    {
        return '#INV-'.now()->format('Ymd').'-'.str_pad((string) (auth()->id() ?? 0), 4, '0', STR_PAD_LEFT);
    }

    public function paidAt(): string
    {
        return now()->locale('id')->translatedFormat('j F Y, H:i').' WIB';
    }

    public function expiresAt(): string
    {
        return now()
            ->addDays($this->plan()['validity_days'])
            ->locale('id')
            ->translatedFormat('j F Y');
    }

    /**
     * @return array<int, array{title: string, status: string}>
     */
    public function activatedFeatures(): array
    {
        $statuses = ['Siap Dikerjakan', 'Terbuka', 'Kuota Terdaftar', 'Akses Penuh'];

        return collect($this->plan()['features'])
            ->where('included', true)
            ->take(4)
            ->values()
            ->map(fn (array $feature, int $index): array => [
                'title' => $feature['text'],
                'status' => $statuses[$index] ?? 'Aktif',
            ])
            ->all();
    }
}; ?>

@php
    $user = auth()->user();
    $plan = $this->plan();
    $totals = $this->totals();
@endphp

<div class="flex min-h-screen w-full flex-col justify-between bg-surface text-on-surface" data-motion-page>
    {{-- Header --}}
    <header class="sticky top-0 z-40 border-b border-outline-variant/60 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('member.packages') }}" wire:navigate class="flex items-center gap-2.5">
                <img src="{{ asset('images/brand/logo-96.png') }}" alt="Logo ASNVERSE" class="h-9 w-9 rounded-lg shadow-sm">
                <div>
                    <span class="block text-lg leading-tight font-extrabold tracking-tight text-primary">ASNVERSE</span>
                    <span class="block text-[11px] leading-tight font-medium text-on-surface-variant">Platform CAT CPNS &amp; PPPK No. 1</span>
                </div>
            </a>

            <div class="flex items-center gap-4">
                <div class="flex items-center gap-1.5 rounded-md border border-outline-variant/70 bg-surface-container-low px-3 py-1.5 text-[11px] text-on-surface-variant">
                    <span class="material-symbols-outlined text-[16px] text-primary-container">verified_user</span>
                    <span class="hidden font-semibold text-on-surface sm:inline">256-Bit SSL Terenkripsi</span>
                    <span class="font-semibold text-on-surface sm:hidden">SSL Terenkripsi</span>
                </div>

                <div class="hidden h-5 w-px bg-outline-variant sm:block"></div>

                <div class="flex items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-xs leading-tight font-semibold text-on-surface">{{ $user->name }}</p>
                        <p class="flex items-center justify-end gap-1 text-[11px] font-medium text-primary-container">
                            <span class="h-1.5 w-1.5 rounded-full bg-primary-container"></span>
                            Peserta Terverifikasi
                        </p>
                    </div>
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary-container text-xs font-semibold text-on-primary shadow-sm">{{ $user->initials() }}</div>
                </div>
            </div>
        </div>
    </header>

    @if ($reference)
        <div class="mx-auto w-full max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
            <div class="rounded-xl border border-outline-variant/70 bg-white p-4 text-[12px] shadow-sm">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-bold text-on-surface">Status Pembayaran Mayar</p>
                        <p class="text-on-surface-variant">
                            Referensi: <span class="font-mono font-semibold text-primary">{{ $reference }}</span>
                            @if ($transaction?->status)
                                — <span class="font-semibold">{{ $transaction->statusLabel() }}</span>
                            @endif
                        </p>
                        @if ($statusMessage)
                            <p class="mt-1 text-primary-container">{{ $statusMessage }}</p>
                        @endif
                    </div>
                    <button type="button" wire:click="checkPayment" class="inline-flex items-center gap-1.5 rounded-lg bg-primary-container px-3 py-2 text-xs font-bold text-on-primary hover:bg-primary">
                        <span class="material-symbols-outlined text-[16px]">refresh</span>
                        Cek Status Pembayaran
                    </button>
                </div>
            </div>
        </div>
    @endif

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
        {{-- Instant activation badge --}}
        <div class="mb-6 flex flex-col justify-between gap-3 md:flex-row md:items-center">
            <div class="inline-flex items-center gap-2 self-start rounded-full border border-primary-fixed-dim bg-primary-fixed/50 px-3 py-1.5 text-[11px] font-semibold text-on-primary-fixed md:self-auto">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-primary-container opacity-60"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-primary-container"></span>
                </span>
                <span>Aktivasi Sistem Instan Berhasil</span>
            </div>
        </div>

        {{-- Success hero --}}
        <div class="relative mb-8 overflow-hidden rounded-xl border border-outline-variant/70 bg-white p-6 shadow-[0_1px_3px_rgba(0,0,0,0.05)] md:p-8">
            <div class="absolute top-0 right-0 left-0 h-1 bg-gradient-to-r from-primary-fixed-dim via-primary-container to-primary"></div>

            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
                <div class="flex max-w-3xl flex-col items-start gap-4 sm:flex-row sm:items-center">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-primary-fixed-dim bg-primary-fixed/40 shadow-sm sm:h-16 sm:w-16">
                        <span class="material-symbols-outlined fill text-[34px] text-primary-container sm:text-[38px]">check_circle</span>
                    </div>
                    <div>
                        <div class="mb-1.5 flex items-center gap-2.5">
                            <h1 class="text-xl font-extrabold tracking-tight text-on-surface sm:text-2xl">Pembayaran Berhasil Diverifikasi!</h1>
                            <span class="hidden items-center rounded bg-primary-fixed px-2 py-0.5 text-[11px] font-bold text-on-primary-fixed sm:inline-flex">100% AKTIF</span>
                        </div>
                        <p class="text-xs leading-relaxed text-on-surface-variant sm:text-sm">
                            Selamat! <strong class="font-semibold text-on-surface">{{ $plan['name'] }} CPNS 2025</strong> kamu telah aktif otomatis. Akses simulasi CAT dan seluruh materi sudah dapat digunakan sekarang.
                        </p>
                    </div>
                </div>

                <div class="shrink-0 space-y-2 rounded-lg border border-outline-variant/70 bg-surface-container-low p-3.5 text-xs sm:p-4 lg:min-w-[290px]">
                    <div class="flex items-center justify-between gap-3 text-on-surface-variant">
                        <span class="text-[11px] font-medium tracking-wider uppercase">No. Invoice</span>
                        <span class="font-mono font-bold text-on-surface">{{ $this->invoiceNumber() }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 text-on-surface-variant">
                        <span class="text-[11px] font-medium tracking-wider uppercase">Waktu Bayar</span>
                        <span class="font-medium text-on-surface">{{ $this->paidAt() }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 text-on-surface-variant">
                        <span class="text-[11px] font-medium tracking-wider uppercase">Metode</span>
                        <span class="inline-flex items-center gap-1 font-semibold text-primary-container">
                            <span class="material-symbols-outlined text-[16px]">qr_code_2</span>
                            QRIS Instan (Verifikasi Otomatis)
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
            {{-- Left column --}}
            <div class="flex flex-col gap-6 lg:col-span-7 xl:col-span-8">
                {{-- Activated facilities --}}
                <section class="rounded-xl border border-outline-variant/70 bg-white p-5 shadow-[0_1px_3px_rgba(0,0,0,0.05)] md:p-6">
                    <div class="flex items-center justify-between gap-2 border-b border-outline-variant/40 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-primary-fixed-dim bg-primary-fixed/40 text-primary-container">
                                <span class="material-symbols-outlined fill text-[16px]">check_circle</span>
                            </span>
                            <h2 class="text-base font-bold tracking-tight text-on-surface">Fasilitas &amp; Paket Belajar yang Telah Aktif</h2>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-primary-fixed-dim bg-primary-fixed/50 px-2.5 py-0.5 text-[11px] font-semibold text-on-primary-fixed">
                            <span class="material-symbols-outlined fill text-[14px] text-primary-container">task_alt</span>
                            Langsung Dapat Digunakan
                        </span>
                    </div>

                    <div class="mt-4 divide-y divide-outline-variant/40">
                        @foreach ($this->activatedFeatures() as $feature)
                            <div class="flex flex-col justify-between gap-3 py-3.5 sm:flex-row sm:items-center">
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-primary-fixed text-primary-container">
                                        <span class="material-symbols-outlined text-[14px]">check</span>
                                    </span>
                                    <h3 class="text-sm leading-tight font-bold text-on-surface">{{ $feature['title'] }}</h3>
                                </div>
                                <span class="shrink-0 self-start rounded-md border border-primary-fixed-dim bg-primary-fixed/50 px-2.5 py-1 text-[11px] font-bold text-on-primary-fixed sm:self-center">
                                    {{ $feature['status'] }}
                                </span>
                            </div>
                        @endforeach

                        <div class="flex flex-col justify-between gap-3 pt-3.5 sm:flex-row sm:items-center">
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-secondary-fixed text-on-secondary-fixed">
                                    <span class="material-symbols-outlined text-[14px]">calendar_month</span>
                                </span>
                                <div>
                                    <h3 class="text-sm leading-tight font-bold text-on-surface">Masa Aktif Paket: {{ $plan['validity_days'] }} Hari Kalender</h3>
                                    <p class="mt-0.5 text-[11px] text-on-surface-variant">
                                        Akses aktif penuh berlaku s/d <strong class="font-bold">{{ $this->expiresAt() }} (Pukul 23:59 WIB)</strong>
                                    </p>
                                </div>
                            </div>
                            <span class="shrink-0 self-start rounded-md border border-secondary-fixed-dim bg-secondary-fixed/60 px-2.5 py-1 text-[11px] font-bold text-on-secondary-fixed sm:self-center">
                                {{ $plan['validity_days'] }} Hari
                            </span>
                        </div>
                    </div>
                </section>

                {{-- 3 langkah cepat --}}
                <section class="rounded-xl border border-outline-variant/70 bg-white p-5 shadow-[0_1px_3px_rgba(0,0,0,0.05)] md:p-6">
                    <div class="flex items-center justify-between gap-2 border-b border-outline-variant/40 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-surface-container text-on-surface-variant">
                                <span class="material-symbols-outlined text-[16px]">bolt</span>
                            </span>
                            <h2 class="text-base font-bold tracking-tight text-on-surface">3 Langkah Cepat Memulai Belajar</h2>
                        </div>
                        <span class="text-[11px] text-on-surface-variant">Panduan Orientasi</span>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="flex flex-col justify-between rounded-xl border border-outline-variant/60 bg-surface-container-low p-4 transition-colors hover:border-outline">
                            <div>
                                <div class="mb-3 flex h-6 w-6 items-center justify-center rounded-full bg-primary-container text-[11px] font-bold text-on-primary">1</div>
                                <h3 class="text-sm leading-snug font-bold text-on-surface">Gabung Grup WhatsApp VIP</h3>
                                <p class="mt-1.5 text-[11px] leading-relaxed text-on-surface-variant">
                                    Mentoring harian &amp; diskusi soal bersama tutor purna praja dan sesama pejuang NIP.
                                </p>
                            </div>
                            <div class="mt-4 border-t border-outline-variant/40 pt-3">
                                <a href="https://chat.whatsapp.com" target="_blank" rel="noopener noreferrer" class="flex w-full items-center justify-center gap-1.5 rounded-lg bg-primary-container px-3 py-2 text-xs font-bold text-on-primary shadow-sm transition-colors hover:bg-primary">
                                    <span class="material-symbols-outlined text-[16px]">groups</span>
                                    <span>Gabung Grup WA</span>
                                </a>
                            </div>
                        </div>

                        <div class="flex flex-col justify-between rounded-xl border border-outline-variant/60 bg-surface-container-low p-4 transition-colors hover:border-outline">
                            <div>
                                <div class="mb-3 flex h-6 w-6 items-center justify-center rounded-full bg-primary-container text-[11px] font-bold text-on-primary">2</div>
                                <h3 class="text-sm leading-snug font-bold text-on-surface">Pilih Target Formasi &amp; Instansi</h3>
                                <p class="mt-1.5 text-[11px] leading-relaxed text-on-surface-variant">
                                    Sesuaikan ambang batas nilai target instansi kementerian/pemda agar grafik analisis tepat sasaran.
                                </p>
                            </div>
                            <div class="mt-4 border-t border-outline-variant/40 pt-3">
                                <a href="#" class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-outline-variant bg-white px-3 py-2 text-xs font-bold text-on-surface shadow-sm transition-colors hover:bg-surface-container">
                                    <span class="material-symbols-outlined text-[16px] text-primary-container">edit</span>
                                    <span>Atur Target</span>
                                </a>
                            </div>
                        </div>

                        <div class="flex flex-col justify-between rounded-xl border border-outline-variant/60 bg-surface-container-low p-4 transition-colors hover:border-outline">
                            <div>
                                <div class="mb-3 flex h-6 w-6 items-center justify-center rounded-full bg-primary-container text-[11px] font-bold text-on-primary">3</div>
                                <h3 class="text-sm leading-snug font-bold text-on-surface">Kerjakan Tes Diagnostik Perdana</h3>
                                <p class="mt-1.5 text-[11px] leading-relaxed text-on-surface-variant">
                                    30 butir soal untuk baseline skor awal kemampuan TWK, TIU, dan TKP sebelum memulai materi mendalam.
                                </p>
                            </div>
                            <div class="mt-4 border-t border-outline-variant/40 pt-3">
                                <a href="#" class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-outline-variant bg-white px-3 py-2 text-xs font-bold text-on-surface shadow-sm transition-colors hover:bg-surface-container">
                                    <span class="material-symbols-outlined text-[16px] text-primary-container">play_arrow</span>
                                    <span>Mulai Diagnostik</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Right column --}}
            <aside class="flex flex-col gap-6 lg:col-span-5 xl:col-span-4">
                {{-- Quick actions --}}
                <div class="space-y-3 rounded-xl border border-outline-variant/70 bg-white p-5 shadow-[0_1px_3px_rgba(0,0,0,0.05)] md:p-6">
                    <p class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Aksi Cepat Peserta</p>

                    <a href="{{ route('member.dashboard') }}" wire:navigate class="flex w-full items-center justify-center gap-2 rounded-xl bg-primary-container px-4 py-3.5 text-sm font-bold text-on-primary shadow-sm transition duration-150 hover:bg-primary hover:shadow">
                        <span>Lanjut ke Dashboard Peserta</span>
                        <span class="material-symbols-outlined text-[18px] text-primary-fixed">arrow_forward</span>
                    </a>

                    <a href="#" class="flex w-full items-center justify-center gap-2 rounded-xl border border-outline-variant bg-white px-4 py-2.5 text-xs font-bold text-on-surface transition duration-150 hover:bg-surface-container-low">
                        <span class="material-symbols-outlined text-[16px] text-on-surface-variant">play_circle</span>
                        <span>Mulai Simulasi Ujian CAT</span>
                    </a>

                    <div
                        class="w-full"
                        x-data="{
                            state: 'idle',
                            download() {
                                this.state = 'loading';
                                setTimeout(() => {
                                    this.state = 'done';
                                    setTimeout(() => { this.state = 'idle'; }, 2500);
                                }, 1000);
                            },
                        }"
                    >
                        <button
                            type="button"
                            @click="download"
                            class="flex w-full items-center justify-center gap-2 rounded-xl border border-outline-variant/70 bg-surface-container-low px-4 py-2.5 text-xs font-semibold text-on-surface-variant transition duration-150 hover:bg-surface-container"
                        >
                            <template x-if="state === 'idle'">
                                <span class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[16px] text-primary-container">download</span>
                                    <span>Unduh Bukti Pembayaran / Invoice (PDF)</span>
                                </span>
                            </template>
                            <template x-if="state === 'loading'">
                                <span class="flex items-center gap-2">
                                    <span class="h-4 w-4 animate-spin rounded-full border-2 border-primary-container border-t-transparent"></span>
                                    <span>Menyiapkan Dokumen PDF...</span>
                                </span>
                            </template>
                            <template x-if="state === 'done'">
                                <span class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[16px] text-primary-container">check_circle</span>
                                    <span class="font-bold text-primary-container">Invoice Berhasil Diunduh</span>
                                </span>
                            </template>
                        </button>
                    </div>
                </div>

                {{-- Receipt --}}
                <div class="rounded-xl border border-outline-variant/70 bg-white p-5 shadow-[0_1px_3px_rgba(0,0,0,0.05)] md:p-6">
                    <div class="flex items-center justify-between gap-2 border-b border-outline-variant/40 pb-3">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-primary-container">receipt_long</span>
                            <h3 class="text-base font-bold text-on-surface">Kuitansi Resmi Ringkas</h3>
                        </div>
                        <span class="rounded bg-primary-fixed px-2 py-0.5 text-[11px] font-bold tracking-wider text-on-primary-fixed uppercase">Lunas</span>
                    </div>

                    <div class="mt-4 space-y-1.5 rounded-lg border border-outline-variant/60 bg-surface-container-low p-3.5 text-xs">
                        <div class="flex items-center justify-between text-on-surface-variant">
                            <span>Nama Peserta:</span>
                            <span class="font-bold text-on-surface">{{ $user->name }}</span>
                        </div>
                        <div class="flex items-center justify-between text-on-surface-variant">
                            <span>Nomor WhatsApp:</span>
                            <span class="font-medium text-on-surface">{{ $user->phone ?: 'Belum diisi' }}</span>
                        </div>
                        <div class="flex items-center justify-between text-on-surface-variant">
                            <span>Email Akun:</span>
                            <span class="font-medium text-on-surface">{{ $user->email }}</span>
                        </div>
                    </div>

                    <div class="mt-4 space-y-2.5 pt-2 text-xs text-on-surface-variant">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="block font-semibold text-on-surface">{{ $plan['name'] }} {{ $plan['validity_days'] }} Hari</span>
                                <span class="text-[11px] text-on-surface-variant">{{ $plan['access_short'] }} + Diagnostik + WA Group</span>
                            </div>
                            <span class="shrink-0 font-semibold text-on-surface">{{ $this->rupiah($totals['list_price']) }}</span>
                        </div>

                        <div class="flex items-center justify-between gap-2 font-medium text-primary-container">
                            <span class="flex items-center gap-1">
                                Kupon Diskon (PEJUANGASN)
                                <span class="rounded bg-primary-fixed px-1.5 py-0.5 text-[10px] font-bold text-on-primary-fixed">PROMO</span>
                            </span>
                            <span>- {{ $this->rupiah($totals['discount']) }}</span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span>Biaya Transaksi &amp; Server</span>
                            <span class="font-medium text-on-surface">{{ $totals['fee'] > 0 ? $this->rupiah($totals['fee']) : 'Rp 0 (Gratis)' }}</span>
                        </div>

                        <div class="border-t border-outline-variant/60 pt-3">
                            <div class="flex items-baseline justify-between gap-3">
                                <div>
                                    <span class="block text-xs font-bold text-on-surface">Total Dibayar</span>
                                    <span class="mt-0.5 flex items-center gap-1 text-[11px] font-semibold text-primary-container">
                                        <span class="material-symbols-outlined fill text-[14px]">check_circle</span>
                                        Verified by Payment Gateway
                                    </span>
                                </div>
                                <span class="text-right text-2xl font-extrabold tracking-tight text-primary">{{ $this->rupiah($totals['total']) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Support --}}
                <div class="flex items-center gap-3 rounded-xl border border-outline-variant/70 bg-white p-4 shadow-[0_1px_2px_rgba(0,0,0,0.04)]">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-primary-fixed-dim bg-primary-fixed/40 text-primary-container">
                        <span class="material-symbols-outlined text-[20px]">chat</span>
                    </div>
                    <div class="text-xs">
                        <p class="leading-tight font-bold text-on-surface">Kendala aktivasi atau ada pertanyaan?</p>
                        <p class="mt-0.5 text-on-surface-variant">Tim CS kami siap membantu 24/7 di WhatsApp</p>
                        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="mt-1 inline-flex items-center gap-1 font-bold text-primary hover:underline">
                            <span>Hubungi CS WhatsApp</span>
                            <span class="material-symbols-outlined text-[12px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="mt-12 border-t border-outline-variant/60 bg-white py-6 text-[11px] text-on-surface-variant">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <div class="flex items-center gap-1 font-semibold text-on-surface">
                        <span class="material-symbols-outlined text-[16px] text-primary-container">lock</span>
                        <span>Transaksi Resmi Terproteksi</span>
                    </div>
                    <span class="text-outline-variant">•</span>
                    <a href="#" class="transition-colors hover:text-on-surface">Syarat &amp; Ketentuan</a>
                    <span class="text-outline-variant">•</span>
                    <a href="#" class="transition-colors hover:text-on-surface">Kebijakan Privasi</a>
                    <span class="text-outline-variant">•</span>
                    <a href="#" class="transition-colors hover:text-on-surface">Konfirmasi Manual</a>
                </div>
                <p>© 2025 ASNVERSE. Platform Persiapan Seleksi ASN &amp; PPPK Indonesia.</p>
            </div>
        </div>
    </footer>
</div>
