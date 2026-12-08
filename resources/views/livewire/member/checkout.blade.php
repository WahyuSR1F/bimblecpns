<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.landing', ['title' => 'Checkout Pembayaran Paket — ASNVERSE'])] class extends Component
{
    public string $plan;

    public string $paymentMethod = 'qris';

    public string $voucherCode = 'PEJUANGASN';

    public bool $voucherApplied = true;

    public bool $agreed = true;

    public ?string $voucherError = null;

    public ?string $paymentError = null;

    public function mount(string $plan): void
    {
        abort_unless(is_array(config('plans.'.$plan)), 404);

        if ((int) config('plans.'.$plan.'.price') === 0) {
            $this->redirect(route('member.dashboard'), navigate: true);

            return;
        }

        $this->plan = $plan;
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
     * @return array<int, string>
     */
    public function summaryFeatures(): array
    {
        return collect($this->plan()['features'])
            ->where('included', true)
            ->take(4)
            ->pluck('text')
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{title: string, methods: array<int, string>}>
     */
    public function paymentGroups(): array
    {
        return [
            [
                'title' => 'QRIS Standar Bank Indonesia (Paling Cepat)',
                'methods' => ['qris'],
            ],
            [
                'title' => 'Transfer Virtual Account (Verifikasi Otomatis 24 Jam)',
                'methods' => ['va_bca', 'va_mandiri', 'va_bri', 'va_bni'],
            ],
            [
                'title' => 'Kartu Kredit / Debit Online',
                'methods' => ['credit_card'],
            ],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function paymentMethods(): array
    {
        return [
            'qris' => [
                'name' => 'QRIS Instan (Semua Bank & Dompet Digital)',
                'note' => 'Scan via GoPay, OVO, Dana, ShopeePay, LinkAja, BCA Mobile, Livin, BRImo, dll.',
                'tags' => ['Bebas Biaya Admin'],
                'badges' => ['QRIS', 'GOPAY', 'OVO', 'DANA'],
                'featured' => true,
            ],
            'va_bca' => ['name' => 'BCA Virtual Account', 'note' => 'Verifikasi otomatis < 10 detik', 'bank' => 'BCA'],
            'va_mandiri' => ['name' => 'Mandiri Virtual Account', 'note' => "Livin' Mandiri & ATM", 'bank' => 'MANDIRI'],
            'va_bri' => ['name' => 'BRI BRIVA', 'note' => 'BRImo / Seluruh Unit ATM', 'bank' => 'BRIVA'],
            'va_bni' => ['name' => 'BNI Virtual Account', 'note' => 'BNI Mobile / ATM', 'bank' => 'BNI'],
            'credit_card' => [
                'name' => 'Kartu Kredit / Debit (Visa / Mastercard / JCB)',
                'note' => 'Pembayaran terproteksi 3D Secure OTP',
                'badges' => ['VISA', 'MC'],
            ],
        ];
    }

    public function applyVoucher(): void
    {
        $code = strtoupper(trim($this->voucherCode));

        if ($code === '') {
            $this->voucherError = 'Masukkan kode voucher terlebih dahulu.';

            return;
        }

        if ($code !== 'PEJUANGASN') {
            $this->voucherError = 'Kode voucher tidak dikenali atau sudah kedaluwarsa.';

            return;
        }

        $this->voucherCode = $code;
        $this->voucherApplied = true;
        $this->voucherError = null;
    }

    public function removeVoucher(): void
    {
        $this->voucherCode = '';
        $this->voucherApplied = false;
        $this->voucherError = null;
    }

    /**
     * @return array{list_price: int, discount: int, fee: int, total: int}
     */
    public function totals(): array
    {
        $plan = $this->plan();
        $listPrice = $plan['list_price'] ?? $plan['price'];
        $discount = $this->voucherApplied ? max($listPrice - $plan['price'], 0) : 0;

        return [
            'list_price' => $listPrice,
            'discount' => $discount,
            'fee' => 0,
            'total' => max($listPrice - $discount, 0),
        ];
    }

    public function selectedMethodName(): string
    {
        return $this->paymentMethods()[$this->paymentMethod]['name'] ?? '-';
    }

    public function pay(): void
    {
        $this->paymentError = null;

        if (! $this->agreed) {
            $this->paymentError = 'Anda harus menyetujui syarat dan ketentuan terlebih dahulu.';

            return;
        }

        $user = auth()->user();
        $plan = $this->plan();
        $totals = $this->totals();
        $package = \App\Models\Package::query()->where('slug', $this->plan)->first();

        $transaction = \App\Models\Transaction::create([
            'reference' => \App\Models\Transaction::generateReference(),
            'package_id' => $package?->id,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => $user->phone,
            'amount' => $totals['list_price'],
            'discount_amount' => $totals['discount'],
            'admin_fee' => $totals['fee'],
            'total_amount' => $totals['total'],
            'currency' => 'IDR',
            'status' => 'pending',
            'payment_provider' => 'mayar',
            'payment_method' => $this->paymentMethod,
            'notes' => 'Checkout paket '.$plan['name'],
        ]);

        try {
            $mayar = app(\App\Services\MayarService::class);

            $remote = $mayar->createInvoice([
                'name' => $user->name,
                'email' => $user->email,
                'mobile' => $user->phone ?: '081200000000',
                'description' => 'Pembayaran '.$plan['name'],
                'expiredAt' => now()->addHours(2)->utc()->toIso8601String(),
                'items' => [
                    [
                        'quantity' => 1,
                        'rate' => $totals['total'],
                        'description' => $plan['name'],
                    ],
                ],
                'extraData' => [
                    'reference' => $transaction->reference,
                    'plan' => $this->plan,
                    'user_id' => $user->id,
                ],
                'redirectUrl' => route('member.payment-success', ['plan' => $this->plan]).'?reference='.$transaction->reference,
            ]);
        } catch (\Throwable $exception) {
            $transaction->update([
                'status' => 'failed',
                'failure_reason' => $exception->getMessage(),
            ]);

            $this->paymentError = 'Gagal membuat pembayaran: '.$exception->getMessage();
            \Flux\Flux::toast($this->paymentError, variant: 'danger');

            return;
        }

        $transaction->update([
            'provider_reference' => $remote['transactionId'] ?? $remote['id'] ?? null,
            'payment_url' => $remote['link'] ?? null,
            'expired_at' => isset($remote['expiredAt'])
                ? \Carbon\Carbon::createFromTimestampMs((int) $remote['expiredAt'])
                : now()->addHours(2),
            'metadata' => ['mayar' => $remote],
        ]);

        if (filled($remote['link'] ?? null)) {
            $this->redirect($remote['link']);

            return;
        }

        $this->paymentError = 'Link pembayaran Mayar tidak tersedia.';
        \Flux\Flux::toast($this->paymentError, variant: 'danger');
    }

    public function checkout(): void
    {
        $this->pay();
    }
}; ?>

@php
    $user = auth()->user();
    $plan = $this->plan();
    $totals = $this->totals();
    $methods = $this->paymentMethods();
@endphp

<div
    class="flex min-h-screen w-full flex-col justify-between bg-surface text-on-surface"
    data-motion-page
    x-data="{
        remaining: 899,
        init() {
            this.interval = setInterval(() => {
                if (this.remaining > 0) {
                    this.remaining--;
                }
            }, 1000);
        },
        get clock() {
            const minutes = String(Math.floor(this.remaining / 60)).padStart(2, '0');
            const seconds = String(this.remaining % 60).padStart(2, '0');

            return `${minutes}:${seconds}`;
        },
    }"
>
    {{-- Header --}}
    <header class="sticky top-0 z-40 border-b border-outline-variant/60 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3.5 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <a href="{{ route('member.packages') }}" wire:navigate class="flex items-center gap-2.5">
                    <img src="{{ asset('images/brand/logo-96.png') }}" alt="Logo ASNVERSE" class="h-9 w-9 rounded-lg shadow-sm">
                    <div>
                        <span class="block text-lg leading-tight font-extrabold tracking-tight text-primary">ASNVERSE</span>
                        <span class="block text-[11px] leading-tight font-medium text-on-surface-variant">Platform CAT CPNS &amp; PPPK No. 1</span>
                    </div>
                </a>

                <div class="mx-1 hidden h-5 w-px bg-outline-variant sm:block"></div>
                <span class="hidden rounded bg-surface-container px-2.5 py-1 text-[11px] font-semibold tracking-wider text-on-surface-variant uppercase sm:inline-block">
                    Alur Pembayaran Aman
                </span>
            </div>

            <div class="flex items-center gap-1.5 rounded-md border border-outline-variant/70 bg-surface-container-low px-3 py-1.5 text-[11px] text-on-surface-variant">
                <span class="material-symbols-outlined text-[18px] text-primary-container">verified_user</span>
                <span class="hidden font-semibold text-on-surface md:inline">256-Bit SSL Enkripsi Bank</span>
                <span class="font-semibold text-on-surface md:hidden">Enkripsi 256-Bit</span>
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
        {{-- Timer --}}
        <div class="mb-6 flex flex-col justify-between gap-3 md:flex-row md:items-center">
            <div class="flex items-center gap-2 self-start rounded-lg border border-primary-fixed-dim bg-primary-fixed/50 px-3 py-1.5 text-[11px] md:self-auto">
                <span class="material-symbols-outlined text-[16px] text-primary-container">schedule</span>
                <span class="font-medium text-on-primary-fixed">Batas Waktu Booking Diskon:</span>
                <span class="font-tabular-timer text-sm tracking-wider text-primary-container" x-text="clock">14:59</span>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
            {{-- Left column --}}
            <div class="flex flex-col gap-6 lg:col-span-7 xl:col-span-8">
                {{-- 1. Data akun --}}
                <section class="rounded-xl border border-outline-variant/70 bg-white p-5 shadow-[0_1px_3px_rgba(0,0,0,0.05)] md:p-6">
                    <div class="flex items-center justify-between gap-2 border-b border-outline-variant/40 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-primary-container text-[11px] font-bold text-on-primary">1</span>
                            <h2 class="text-base font-bold tracking-tight text-on-surface">Data Peserta &amp; Akun Bimbel</h2>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-primary-fixed-dim bg-primary-fixed/50 px-2.5 py-0.5 text-[11px] font-semibold text-on-primary-fixed">
                            <span class="material-symbols-outlined fill text-[14px] text-primary-container">check_circle</span>
                            Akun Terverifikasi
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 rounded-lg border border-outline-variant/60 bg-surface-container-low p-4 sm:grid-cols-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold tracking-wider text-on-surface-variant uppercase">Nama Lengkap</p>
                            <p class="mt-0.5 truncate text-sm font-bold text-on-surface">{{ $user->name }}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold tracking-wider text-on-surface-variant uppercase">Email Akun</p>
                            <p class="mt-0.5 truncate text-sm font-bold text-on-surface">{{ $user->email }}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold tracking-wider text-on-surface-variant uppercase">No. WhatsApp</p>
                            <p class="mt-0.5 truncate text-sm font-bold text-on-surface">{{ $user->phone ?: 'Belum diisi' }}</p>
                        </div>
                    </div>

                    <div class="mt-3 flex flex-col justify-between gap-2 text-[11px] text-on-surface-variant sm:flex-row sm:items-center">
                        <span class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px] text-primary-container">forum</span>
                            Notifikasi kode token CAT &amp; link grup bimbingan dikirim via WhatsApp.
                        </span>
                        <a href="{{ route('settings.profile') }}" wire:navigate class="shrink-0 text-[11px] font-semibold text-primary hover:underline">Ubah Data</a>
                    </div>
                </section>

                {{-- 2. Metode pembayaran --}}
                <section class="rounded-xl border border-outline-variant/70 bg-white p-5 shadow-[0_1px_3px_rgba(0,0,0,0.05)] md:p-6">
                    <div class="flex items-center justify-between gap-2 border-b border-outline-variant/40 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-primary-container text-[11px] font-bold text-on-primary">2</span>
                            <h2 class="text-base font-bold tracking-tight text-on-surface">Pilih Metode Pembayaran</h2>
                        </div>
                        <span class="text-[11px] font-medium text-on-surface-variant">Verifikasi Otomatis Real-time</span>
                    </div>

                    @foreach ($this->paymentGroups() as $group)
                        <div class="mt-5 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">{{ $group['title'] }}</p>
                                @if ($group['methods'] === ['qris'])
                                    <span class="rounded bg-secondary-fixed px-2 py-0.5 text-[11px] font-bold text-on-secondary-fixed">Rekomendasi</span>
                                @endif
                            </div>

                            <div @class([
                                'grid gap-2.5',
                                'grid-cols-1' => count($group['methods']) === 1,
                                'grid-cols-1 sm:grid-cols-2' => count($group['methods']) > 1,
                            ])>
                                @foreach ($group['methods'] as $key)
                                    @php($method = $methods[$key])

                                    <label @class([
                                        'flex cursor-pointer items-center justify-between gap-2 rounded-xl bg-white transition',
                                        'border-2 border-primary-container bg-primary-fixed/20 p-4' => $paymentMethod === $key && ! empty($method['featured']),
                                        'border border-outline-variant p-4 hover:border-outline' => $paymentMethod !== $key && ! empty($method['featured']),
                                        'border border-primary-container p-3.5 ring-1 ring-primary-container' => $paymentMethod === $key && empty($method['featured']),
                                        'border border-outline-variant p-3.5 hover:border-outline' => $paymentMethod !== $key && empty($method['featured']),
                                    ])>
                                        <div class="flex items-start gap-3">
                                            <input
                                                type="radio"
                                                name="payment_method"
                                                value="{{ $key }}"
                                                wire:model.live="paymentMethod"
                                                class="mt-1 h-4 w-4 shrink-0 cursor-pointer accent-primary"
                                            >
                                            <div>
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="text-sm font-bold text-on-surface">{{ $method['name'] }}</span>
                                                    @foreach ($method['tags'] ?? [] as $tag)
                                                        <span class="rounded bg-primary-container px-2 py-0.5 text-[10px] font-bold text-on-primary">{{ $tag }}</span>
                                                    @endforeach
                                                </div>
                                                <p class="mt-0.5 text-[11px] leading-relaxed text-on-surface-variant">{{ $method['note'] }}</p>
                                            </div>
                                        </div>

                                        @if (! empty($method['badges']))
                                            <div class="hidden shrink-0 flex-wrap items-center justify-end gap-1.5 pl-2 sm:flex">
                                                @foreach ($method['badges'] as $badge)
                                                    <span class="rounded border border-outline-variant/70 bg-white px-2 py-1 text-[10px] font-bold text-on-surface-variant">{{ $badge }}</span>
                                                @endforeach
                                            </div>
                                        @elseif (! empty($method['bank']))
                                            <span class="shrink-0 rounded bg-surface-container px-2 py-1 text-[11px] font-bold text-on-surface-variant">{{ $method['bank'] }}</span>
                                        @endif
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <p class="mt-5 flex items-center gap-1.5 border-t border-outline-variant/40 pt-4 text-[11px] text-on-surface-variant">
                        <span class="material-symbols-outlined text-[16px] text-primary-container">check_circle</span>
                        <span>Metode terpilih: <span class="font-bold text-primary">{{ $this->selectedMethodName() }}</span></span>
                    </p>
                </section>

                {{-- 3. Voucher --}}
                <section class="rounded-xl border border-outline-variant/70 bg-white p-5 shadow-[0_1px_3px_rgba(0,0,0,0.05)] md:p-6">
                    <div class="flex items-center gap-3 border-b border-outline-variant/40 pb-4">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-primary-container text-[11px] font-bold text-on-primary">3</span>
                        <h2 class="text-base font-bold tracking-tight text-on-surface">Kupon &amp; Kode Promo Bimbel</h2>
                    </div>

                    <div class="mt-4">
                        <div class="flex flex-col gap-2.5 sm:flex-row">
                            <div class="relative flex-1">
                                <span class="material-symbols-outlined pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-[18px] text-outline">confirmation_number</span>
                                <input
                                    type="text"
                                    wire:model="voucherCode"
                                    placeholder="MASUKKAN KODE PROMO"
                                    class="block w-full rounded-lg border border-outline-variant bg-surface-container-low py-2.5 pr-3 pl-10 text-sm font-semibold tracking-wider text-on-surface uppercase outline-none focus:border-primary-container focus:bg-white focus:ring-1 focus:ring-primary-container"
                                >
                            </div>
                            <button type="button" wire:click="applyVoucher" class="shrink-0 rounded-lg bg-primary-container px-5 py-2.5 text-sm font-bold text-on-primary transition-colors hover:bg-primary">
                                Terapkan Kupon
                            </button>
                        </div>

                        @if ($voucherError)
                            <p class="mt-2 flex items-center gap-1.5 text-[11px] font-medium text-error">
                                <span class="material-symbols-outlined text-[15px]">error</span>
                                <span>{{ $voucherError }}</span>
                            </p>
                        @endif

                        @if ($voucherApplied)
                            <div class="mt-3 flex items-center justify-between gap-2 rounded-lg border border-primary-fixed-dim bg-primary-fixed/40 p-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary-container text-on-primary">
                                        <span class="material-symbols-outlined text-[15px]">check</span>
                                    </div>
                                    <div>
                                        <p class="text-xs leading-tight font-bold text-on-primary-fixed">Kode Promo "PEJUANGASN" Berhasil Aktif!</p>
                                        <p class="text-[11px] leading-tight text-on-primary-fixed-variant">Potongan harga spesial telah diaplikasikan pada total checkout Anda.</p>
                                    </div>
                                </div>
                                <button type="button" wire:click="removeVoucher" title="Hapus Kupon" class="shrink-0 p-1 text-outline transition-colors hover:text-error">
                                    <span class="material-symbols-outlined text-[18px]">close</span>
                                </button>
                            </div>
                        @endif
                    </div>
                </section>
            </div>

            {{-- Right column --}}
            <aside class="sticky top-24 flex flex-col gap-4 lg:col-span-5 xl:col-span-4">
                <div class="rounded-xl border border-outline-variant/70 bg-white p-5 shadow-[0_1px_3px_rgba(0,0,0,0.05)] md:p-6">
                    <div class="flex items-center justify-between gap-2 border-b border-outline-variant/40 pb-3">
                        <h3 class="text-base font-bold text-on-surface">Ringkasan Pesanan</h3>
                        <span class="rounded bg-surface-container px-2 py-0.5 text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">1 Paket</span>
                    </div>

                    <div class="mt-4 rounded-xl border border-outline-variant/60 bg-surface-container-low p-4">
                        <span class="mb-1.5 inline-block rounded bg-primary-container px-2 py-0.5 text-[10px] font-bold text-on-primary uppercase">{{ $plan['eyebrow'] }}</span>
                        <h4 class="text-sm leading-tight font-bold text-on-surface">{{ $plan['name'] }} - {{ $plan['access'] }}</h4>
                        <p class="mt-1 text-[11px] text-on-surface-variant">{{ $plan['desc'] }}</p>

                        <ul class="mt-3 space-y-2 border-t border-outline-variant/60 pt-3 text-[11px] text-on-surface-variant">
                            @foreach ($this->summaryFeatures() as $feature)
                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined fill mt-0.5 shrink-0 text-[14px] text-primary-container">check_circle</span>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-4 space-y-2.5 border-t border-outline-variant/40 pt-2 text-[11px] text-on-surface-variant">
                        <div class="flex items-center justify-between gap-2">
                            <span>Harga Asli Paket</span>
                            <span @class(['text-outline line-through' => $voucherApplied])>{{ $this->rupiah($totals['list_price']) }}</span>
                        </div>

                        @if ($voucherApplied && $totals['discount'] > 0)
                            <div class="flex items-center justify-between gap-2 font-medium text-primary-container">
                                <span class="flex items-center gap-1">
                                    Diskon Khusus Batch 2025
                                    <span class="rounded bg-primary-fixed px-1.5 py-0.5 text-[10px] font-bold text-on-primary-fixed">{{ $plan['discount_label'] ?? '0%' }}</span>
                                </span>
                                <span>- {{ $this->rupiah($totals['discount']) }}</span>
                            </div>
                        @endif

                        <div class="flex items-center justify-between gap-2">
                            <span>Biaya Layanan Sistem</span>
                            <span class="font-medium text-on-surface">{{ $totals['fee'] > 0 ? $this->rupiah($totals['fee']) : 'Rp 0 (Gratis)' }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span>Kode Unik Verifikasi</span>
                            <span class="font-medium text-on-surface">Rp 0</span>
                        </div>

                        <div class="border-t border-outline-variant/40 pt-3">
                            <div class="flex items-baseline justify-between gap-2">
                                <div>
                                    <span class="block text-xs font-bold text-on-surface">Total Tagihan</span>
                                    <span class="text-[11px] text-outline">Termasuk pajak &amp; seluruh akses</span>
                                </div>
                                <span class="text-2xl font-extrabold tracking-tight text-primary">{{ $this->rupiah($totals['total']) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 flex items-start gap-2 text-[11px] leading-normal text-on-surface-variant">
                        <input id="terms" type="checkbox" wire:model="agreed" class="mt-0.5 h-3.5 w-3.5 shrink-0 cursor-pointer rounded border-outline-variant accent-primary">
                        <label for="terms" class="cursor-pointer">
                            Saya menyetujui <a href="#" class="font-semibold text-primary hover:underline">Ketentuan Layanan</a> serta <a href="#" class="font-semibold text-primary hover:underline">Kebijakan Privasi</a> ASNVERSE. Akun bimbel langsung aktif setelah bayar.
                        </label>
                    </div>

                    <div class="mt-5">
                        @if ($paymentError)
                            <p class="mb-3 flex items-center gap-1.5 text-[11px] font-medium text-error">
                                <span class="material-symbols-outlined text-[15px]">error</span>
                                <span>{{ $paymentError }}</span>
                            </p>
                        @endif
                        <button
                            type="button"
                            wire:click="pay"
                            @disabled(! $agreed)
                            @class([
                                'flex w-full items-center justify-center gap-2 rounded-xl px-4 py-3.5 text-sm font-bold shadow-sm transition duration-150',
                                'bg-primary-container text-on-primary hover:bg-primary hover:shadow' => $agreed,
                                'cursor-not-allowed bg-surface-dim text-on-surface-variant opacity-70' => ! $agreed,
                            ])
                        >
                            <span class="material-symbols-outlined text-[18px]">lock</span>
                            <span>Bayar Sekarang via QRIS / VA</span>
                        </button>
                        <p class="mt-2 flex items-center justify-center gap-1 text-center text-[11px] text-outline">
                            <span class="material-symbols-outlined text-[14px]">lock</span>
                            Jaminan Transaksi Terenkripsi &amp; Verifikasi Aman
                        </p>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-2 border-t border-outline-variant/40 pt-4 text-[11px] text-on-surface-variant">
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined shrink-0 text-[16px] text-primary-container">bolt</span>
                            <span>Akses Instan Otomatis</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined shrink-0 text-[16px] text-primary-container">shield</span>
                            <span>Enkripsi Bank Grade</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined shrink-0 text-[16px] text-primary-container">schedule</span>
                            <span>Verifikasi 24/7 Realtime</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined shrink-0 text-[16px] text-primary-container">verified_user</span>
                            <span>Garansi Layanan Aktif</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-xl border border-outline-variant/70 bg-white p-4 shadow-[0_1px_2px_rgba(0,0,0,0.04)]">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-fixed text-primary-container">
                        <span class="material-symbols-outlined text-[20px]">chat</span>
                    </div>
                    <div class="text-xs">
                        <p class="leading-tight font-bold text-on-surface">Kendala saat pembayaran?</p>
                        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="mt-0.5 flex items-center gap-1 font-semibold text-primary hover:underline">
                            Hubungi CS WhatsApp ASNVERSE 24/7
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
                    <a href="#" class="transition-colors hover:text-on-surface">Bantuan Konfirmasi</a>
                </div>
                <p>© 2025 ASNVERSE. Platform Persiapan Seleksi ASN &amp; PPPK Indonesia.</p>
            </div>
        </div>
    </footer>
</div>
