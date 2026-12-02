<?php

use App\Models\Package;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component
{
    public string $search = '';

    public string $filterStatus = 'all';

    public string $filterMethod = 'all';

    public string $filterPackage = 'all';

    public string $sortBy = 'newest';

    public int $perPage = 10;

    public int $page = 1;

    public bool $showDetailModal = false;

    public ?int $detailTransactionId = null;

    public function updatedSearch(): void
    {
        $this->page = 1;
    }

    public function updatedFilterStatus(): void
    {
        $this->page = 1;
    }

    public function updatedFilterMethod(): void
    {
        $this->page = 1;
    }

    public function updatedFilterPackage(): void
    {
        $this->page = 1;
    }

    public function updatedSortBy(): void
    {
        $this->page = 1;
    }

    public function updatedPerPage(): void
    {
        $this->page = 1;
    }

    public function setStatus(string $status): void
    {
        $this->filterStatus = $status;
        $this->page = 1;
    }

    public function resetFilters(): void
    {
        $this->reset('search', 'filterMethod', 'filterPackage', 'sortBy');
        $this->filterStatus = 'all';
        $this->page = 1;
    }

    public function nextPage(): void
    {
        $this->page++;
    }

    public function previousPage(): void
    {
        $this->page = max(1, $this->page - 1);
    }

    public function openDetailModal(int $transactionId): void
    {
        Transaction::query()->findOrFail($transactionId);
        $this->detailTransactionId = $transactionId;
        $this->showDetailModal = true;
    }

    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->detailTransactionId = null;
    }

    /**
     * @return array<string, mixed>
     */
    #[Computed]
    public function stats(): array
    {
        $monthStart = now()->startOfMonth();

        $paidThisMonth = Transaction::query()
            ->paid()
            ->where('paid_at', '>=', $monthStart);

        $paidCount = Transaction::query()->paid()->count();
        $pendingCount = Transaction::query()->pending()->count();
        $failedCount = Transaction::query()->whereIn('status', ['failed', 'expired'])->count();
        $settledCount = $paidCount + $failedCount;
        $expiringSoon = Transaction::query()
            ->pending()
            ->whereNotNull('expired_at')
            ->where('expired_at', '<=', now()->addHours(2))
            ->count();

        return [
            'revenue' => (int) $paidThisMonth->sum('total_amount'),
            'revenue_count' => (clone $paidThisMonth)->count(),
            'paid' => $paidCount,
            'pending' => $pendingCount,
            'expiring_soon' => $expiringSoon,
            'failed' => $failedCount,
            'conversion' => $settledCount > 0 ? round(($paidCount / $settledCount) * 100, 1) : 0.0,
        ];
    }

    /**
     * @return array<string, int>
     */
    #[Computed]
    public function statusCounts(): array
    {
        $counts = Transaction::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'all' => (int) $counts->sum(),
            'paid' => (int) ($counts['paid'] ?? 0),
            'pending' => (int) ($counts['pending'] ?? 0),
            'failed' => (int) ($counts['failed'] ?? 0) + (int) ($counts['expired'] ?? 0),
            'refunded' => (int) ($counts['refunded'] ?? 0),
        ];
    }

    /**
     * @return array<int, array{id: int, name: string}>
     */
    #[Computed]
    public function packageOptions(): array
    {
        return Package::query()
            ->ordered()
            ->get(['id', 'name'])
            ->map(fn (Package $package): array => ['id' => $package->id, 'name' => $package->name])
            ->all();
    }

    #[Computed]
    public function transactions(): LengthAwarePaginator
    {
        $query = Transaction::query()->with(['package', 'participant']);

        if ($this->search !== '') {
            $search = trim($this->search);
            $query->where(function (Builder $inner) use ($search): void {
                $inner->where('reference', 'like', '%'.$search.'%')
                    ->orWhere('customer_name', 'like', '%'.$search.'%')
                    ->orWhere('customer_email', 'like', '%'.$search.'%')
                    ->orWhere('customer_phone', 'like', '%'.$search.'%')
                    ->orWhere('va_number', 'like', '%'.$search.'%')
                    ->orWhere('provider_reference', 'like', '%'.$search.'%');
            });
        }

        if ($this->filterStatus === 'failed') {
            $query->whereIn('status', ['failed', 'expired']);
        } elseif ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterMethod !== 'all') {
            $query->where('payment_method', $this->filterMethod);
        }

        if ($this->filterPackage !== 'all') {
            $query->where('package_id', $this->filterPackage);
        }

        $query = match ($this->sortBy) {
            'oldest' => $query->orderBy('created_at'),
            'amount_desc' => $query->orderByDesc('total_amount'),
            'amount_asc' => $query->orderBy('total_amount'),
            default => $query->orderByDesc('created_at'),
        };

        return $query->paginate($this->perPage, ['*'], 'page', $this->page);
    }

    #[Computed]
    public function detailTransaction(): ?Transaction
    {
        if ($this->detailTransactionId === null) {
            return null;
        }

        return Transaction::query()
            ->with(['package', 'participant'])
            ->find($this->detailTransactionId);
    }

    /**
     * @return array<int, array{label: string, total: int, percentage: float}>
     */
    #[Computed]
    public function channelDistribution(): array
    {
        $paid = Transaction::query()->paid()->get(['payment_method', 'payment_channel', 'total_amount']);
        $grandTotal = (int) $paid->sum('total_amount');

        $groups = $paid
            ->groupBy(fn (Transaction $transaction): string => $transaction->payment_channel ?? $transaction->paymentMethodLabel())
            ->map(fn ($group, string $label): array => [
                'label' => $label,
                'total' => (int) $group->sum('total_amount'),
                'percentage' => $grandTotal > 0 ? round(($group->sum('total_amount') / $grandTotal) * 100, 1) : 0.0,
            ])
            ->sortByDesc('total')
            ->values()
            ->all();

        return array_slice($groups, 0, 4);
    }

    /**
     * @return array{configured: bool, mode: string, webhook_ready: bool}
     */
    #[Computed]
    public function gateway(): array
    {
        $configured = filled(config('services.midtrans.client_key')) && filled(config('services.midtrans.server_key'));

        return [
            'configured' => $configured,
            'mode' => config('services.midtrans.is_production') ? 'Production' : 'Sandbox',
            'webhook_ready' => filled(config('services.midtrans.server_key')),
        ];
    }

    /**
     * @return array{label: string, badge: string, dot: string}
     */
    public function statusStyle(string $status): array
    {
        return match ($status) {
            'paid' => [
                'label' => 'Berhasil Aktif',
                'badge' => 'border-pass-green/20 bg-pass-green/10 text-pass-green',
                'dot' => 'bg-pass-green',
            ],
            'pending' => [
                'label' => 'Menunggu Pembayaran',
                'badge' => 'border-status-ragu/30 bg-status-ragu/10 text-status-ragu',
                'dot' => 'bg-status-ragu',
            ],
            'refunded' => [
                'label' => 'Dikembalikan',
                'badge' => 'border-tiu-blue/20 bg-tiu-blue/10 text-tiu-blue',
                'dot' => 'bg-tiu-blue',
            ],
            'cancelled' => [
                'label' => 'Dibatalkan',
                'badge' => 'border-border-subtle bg-surface-subtle text-on-surface-variant',
                'dot' => 'bg-on-surface-variant/50',
            ],
            'failed' => [
                'label' => 'Gagal',
                'badge' => 'border-fail-red/20 bg-fail-red/10 text-fail-red',
                'dot' => 'bg-fail-red',
            ],
            default => [
                'label' => 'Kedaluwarsa',
                'badge' => 'border-fail-red/20 bg-fail-red/10 text-fail-red',
                'dot' => 'bg-fail-red',
            ],
        };
    }
}; ?>

<div class="space-y-5">
    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Riwayat Transaksi &amp; Manajemen Langganan</h1>
                <span @class([
                    'inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold',
                    'border-pass-green/20 bg-pass-green/10 text-pass-green' => $this->gateway['configured'],
                    'border-status-ragu/30 bg-status-ragu/10 text-status-ragu' => ! $this->gateway['configured'],
                ])>
                    <span @class(['h-1.5 w-1.5 rounded-full', 'bg-pass-green' => $this->gateway['configured'], 'bg-status-ragu' => ! $this->gateway['configured']])></span>
                    {{ $this->gateway['configured'] ? 'Midtrans Terhubung' : 'Midtrans Belum Dikonfigurasi' }}
                </span>
            </div>
            <p class="mt-1 text-[12px] text-on-surface-variant">Monitoring transaksi real-time, status pembayaran, serta pencatatan hak akses modul tryout CAT secara konsisten.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Omzet Bulan Ini</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[18px] leading-none">payments</span>
                </div>
            </div>
            <div>
                <div class="truncate text-[19px] leading-none font-bold tracking-tight text-on-surface tabular-nums">{{ 'Rp '.number_format($this->stats['revenue'], 0, ',', '.') }}</div>
                <div class="mt-2.5 flex items-center gap-1.5 text-[12px]">
                    <span class="inline-flex items-center gap-0.5 font-semibold text-pass-green">
                        <span class="material-symbols-outlined text-[15px] leading-none">receipt_long</span>{{ number_format($this->stats['revenue_count'], 0, ',', '.') }} transaksi lunas
                    </span>
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Transaksi Berhasil</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-pass-green/10 text-pass-green">
                    <span class="material-symbols-outlined text-[18px] leading-none">check_circle</span>
                </div>
            </div>
            <div>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-[19px] leading-none font-bold tracking-tight text-on-surface tabular-nums">{{ number_format($this->stats['paid'], 0, ',', '.') }}</span>
                    <span class="text-[13px] font-normal text-on-surface-variant">Transaksi</span>
                </div>
                <div class="mt-2.5 flex items-center gap-1.5 text-[12px]">
                    <span class="font-semibold text-pass-green">Konversi {{ $this->stats['conversion'] }}%</span>
                    <span class="text-border-subtle">•</span>
                    <span class="text-[11px] text-on-surface-variant">dari transaksi selesai</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Menunggu Pembayaran</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-status-ragu/10 text-status-ragu">
                    <span class="material-symbols-outlined text-[18px] leading-none">schedule</span>
                </div>
            </div>
            <div>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-[19px] leading-none font-bold tracking-tight text-on-surface tabular-nums">{{ number_format($this->stats['pending'], 0, ',', '.') }}</span>
                    <span class="text-[13px] font-normal text-on-surface-variant">Pending</span>
                </div>
                <div class="mt-2.5 flex items-center gap-1.5 text-[12px]">
                    <span class="font-semibold text-status-ragu">{{ $this->stats['expiring_soon'] }} kedaluwarsa &lt; 2 jam</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Gagal / Kedaluwarsa</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg border border-fail-red/20 bg-fail-red/10 text-fail-red">
                    <span class="material-symbols-outlined text-[18px] leading-none">cancel</span>
                </div>
            </div>
            <div>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-[19px] leading-none font-bold tracking-tight text-on-surface tabular-nums">{{ number_format($this->stats['failed'], 0, ',', '.') }}</span>
                    <span class="text-[13px] font-normal text-on-surface-variant">Transaksi</span>
                </div>
                <div class="mt-2.5 flex items-center gap-1.5 text-[12px]">
                    <span class="font-medium text-on-surface-variant">Auto-cleanup sistem</span>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-col overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm">
        <div class="flex flex-col justify-between gap-4 border-b border-border-subtle px-5 pt-4 md:flex-row md:items-center">
            <div class="flex flex-wrap items-center gap-1">
                @foreach ([
                    'all' => ['label' => 'Semua Transaksi', 'badge' => 'bg-primary text-white'],
                    'paid' => ['label' => 'Berhasil', 'badge' => 'bg-pass-green/15 text-pass-green'],
                    'pending' => ['label' => 'Pending', 'badge' => 'bg-status-ragu/15 text-status-ragu'],
                    'failed' => ['label' => 'Gagal / Expired', 'badge' => 'bg-surface-subtle text-on-surface-variant'],
                    'refunded' => ['label' => 'Refund', 'badge' => 'bg-surface-subtle text-on-surface-variant'],
                ] as $key => $tab)
                    <button wire:click="setStatus('{{ $key }}')" @class([
                        'flex items-center gap-2 border-b-2 px-3.5 py-2.5 text-[13px] transition-colors',
                        'border-primary font-bold text-primary' => $filterStatus === $key,
                        'border-transparent font-semibold text-on-surface-variant hover:border-border-subtle hover:text-on-surface' => $filterStatus !== $key,
                    ]) type="button">
                        <span>{{ $tab['label'] }}</span>
                        <span @class(['rounded-full px-1.5 py-0.5 text-[11px] leading-none font-bold', $tab['badge']])>{{ number_format($this->statusCounts[$key] ?? 0, 0, ',', '.') }}</span>
                    </button>
                @endforeach
            </div>
            <div class="flex items-center gap-2 pb-2.5 text-[12px] text-on-surface-variant">
                <span>Tampilkan:</span>
                <select wire:model.live="perPage" class="h-8 rounded-lg border border-border-subtle bg-surface px-2.5 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                    <option value="10">10 per halaman</option>
                    <option value="25">25 per halaman</option>
                    <option value="50">50 per halaman</option>
                </select>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 border-b border-border-subtle bg-surface-subtle/60 p-4 md:flex-row md:items-center">
            <div class="relative max-w-md flex-1">
                <span class="material-symbols-outlined absolute top-1/2 left-2.5 -translate-y-1/2 text-[17px] leading-none text-on-surface-variant/70">search</span>
                <input wire:model.live.debounce.300ms="search" class="h-8 w-full rounded-lg border border-border-subtle bg-white pr-3 pl-8 text-[12px] text-on-surface transition-all placeholder:text-on-surface-variant/60 focus:ring-1 focus:ring-primary focus:outline-none" placeholder="Cari ID Transaksi, Nama, Email, VA, atau Order ID..." type="text">
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <select wire:model.live="filterMethod" class="h-8 rounded-lg border border-border-subtle bg-white px-2.5 text-[12px] font-medium text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                    <option value="all">Semua Metode Pembayaran</option>
                    @foreach (\App\Models\Transaction::paymentMethods() as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                <select wire:model.live="filterPackage" class="h-8 rounded-lg border border-border-subtle bg-white px-2.5 text-[12px] font-medium text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                    <option value="all">Semua Paket</option>
                    @foreach ($this->packageOptions as $package)
                        <option value="{{ $package['id'] }}">{{ $package['name'] }}</option>
                    @endforeach
                </select>
                <select wire:model.live="sortBy" class="h-8 rounded-lg border border-border-subtle bg-white px-2.5 text-[12px] font-medium text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                    <option value="newest">Terbaru</option>
                    <option value="oldest">Terlama</option>
                    <option value="amount_desc">Nominal Tertinggi</option>
                    <option value="amount_asc">Nominal Terendah</option>
                </select>
                <button wire:click="resetFilters" class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant/70 transition-colors hover:bg-surface hover:text-on-surface" title="Reset Filter" type="button">
                    <span class="material-symbols-outlined text-[17px]">refresh</span>
                </button>
            </div>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full border-collapse text-left text-[13px]">
                <thead>
                    <tr class="border-b border-border-subtle bg-surface-subtle text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">
                        <th class="px-4 py-3 font-semibold">ID Transaksi &amp; Waktu</th>
                        <th class="px-4 py-3 font-semibold">Nama Peserta &amp; Kontak</th>
                        <th class="px-4 py-3 font-semibold">Paket Pembelian</th>
                        <th class="px-4 py-3 font-semibold">Kanal Pembayaran &amp; VA</th>
                        <th class="px-4 py-3 font-semibold">Total Bayar</th>
                        <th class="px-4 py-3 font-semibold">Status Pembayaran</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($this->transactions as $transaction)
                        @php $style = $this->statusStyle($transaction->status); @endphp
                        <tr class="transition-colors hover:bg-surface-subtle/50" wire:key="transaction-{{ $transaction->id }}">
                            <td class="px-4 py-3 font-mono text-[12px] font-semibold text-on-surface-variant">
                                <div class="font-bold text-primary">{{ '#'.$transaction->reference }}</div>
                                <div class="mt-0.5 font-sans text-[11px] font-normal text-on-surface-variant/70">{{ $transaction->created_at?->translatedFormat('d M Y • H:i') }} WIB</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-light text-[11px] font-bold text-primary">{{ $transaction->initials() }}</div>
                                    <div class="min-w-0">
                                        <div class="text-[13px] leading-tight font-bold text-on-surface">{{ $transaction->customer_name }}</div>
                                        <div class="text-[11px] text-on-surface-variant">{{ $transaction->customer_email }} &bull; {{ $transaction->customer_phone ?: '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-on-surface">{{ $transaction->packageLabel() }}</div>
                                <span class="inline-flex rounded bg-surface-subtle px-1.5 py-0.5 font-mono text-[10px] font-bold text-primary">{{ $transaction->package?->code ?? 'PAKET-DIHAPUS' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-on-surface">{{ $transaction->payment_channel ?? $transaction->paymentMethodLabel() }}</div>
                                <div class="font-mono text-[11px] text-on-surface-variant/70">
                                    {{ $transaction->va_number ? 'VA: '.$transaction->va_number : ($transaction->provider_reference ?? 'Tanpa referensi') }}
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-on-surface tabular-nums">{{ $transaction->formattedTotal() }}</div>
                                <div @class(['text-[11px] font-medium', 'text-pass-green' => $transaction->discount_amount > 0, 'text-on-surface-variant/70' => $transaction->discount_amount <= 0])>
                                    {{ $transaction->discount_amount > 0 ? 'Diskon: -Rp '.number_format($transaction->discount_amount, 0, ',', '.') : 'Harga Pas' }}
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span @class(['inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-bold', $style['badge']])>
                                    <span @class(['h-1.5 w-1.5 rounded-full', $style['dot']])></span>{{ $style['label'] }}
                                </span>
                                @if ($transaction->isPending() && $transaction->expired_at)
                                    <div class="mt-1 text-[10px] text-on-surface-variant/70">Exp: {{ $transaction->expired_at->translatedFormat('d M H:i') }} WIB</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <button wire:click="openDetailModal({{ $transaction->id }})" class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-[12px] font-semibold text-primary transition-colors hover:bg-primary-light" title="Lihat Detail Transaksi" type="button">
                                        <span class="material-symbols-outlined text-[16px] leading-none">receipt_long</span>
                                        <span>Detail</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-[13px] text-on-surface-variant">Belum ada transaksi yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-col items-center justify-between gap-3 border-t border-border-subtle bg-white p-4 sm:flex-row">
            <div class="text-[12px] text-on-surface-variant">
                @if ($this->transactions->total() > 0)
                    Menampilkan <span class="font-bold text-on-surface">{{ $this->transactions->firstItem() }} - {{ $this->transactions->lastItem() }}</span> dari <span class="font-bold text-on-surface">{{ number_format($this->transactions->total(), 0, ',', '.') }}</span> transaksi
                @else
                    Tidak ada transaksi
                @endif
            </div>
            <div class="flex items-center gap-2">
                <button wire:click="previousPage" @disabled($this->transactions->onFirstPage()) class="inline-flex h-8 items-center gap-1 rounded-lg border border-border-subtle bg-white px-2.5 text-[12px] font-medium text-on-surface transition-colors hover:bg-surface disabled:cursor-not-allowed disabled:opacity-40" type="button">
                    <span class="material-symbols-outlined text-[16px] leading-none">chevron_left</span>
                    <span>Sebelumnya</span>
                </button>
                <span class="text-[12px] font-semibold text-on-surface">Halaman {{ $this->transactions->currentPage() }} / {{ max(1, $this->transactions->lastPage()) }}</span>
                <button wire:click="nextPage" @disabled(! $this->transactions->hasMorePages()) class="inline-flex h-8 items-center gap-1 rounded-lg border border-border-subtle bg-white px-2.5 text-[12px] font-medium text-on-surface transition-colors hover:bg-surface disabled:cursor-not-allowed disabled:opacity-40" type="button">
                    <span>Berikutnya</span>
                    <span class="material-symbols-outlined text-[16px] leading-none">chevron_right</span>
                </button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="flex flex-col justify-between gap-5 rounded-xl border border-border-subtle bg-white p-4 shadow-sm lg:col-span-2">
            <div>
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-border-subtle pb-3">
                    <div>
                        <h2 class="text-[15px] font-bold text-on-surface">Distribusi Kanal Pembayaran</h2>
                        <p class="mt-0.5 text-[12px] text-on-surface-variant">Persentase volume transaksi berhasil per kanal pembayaran.</p>
                    </div>
                    <span class="inline-flex items-center gap-1 rounded-full border border-primary/20 bg-primary-light px-2.5 py-0.5 text-[11px] font-bold text-primary">
                        <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>Data Transaksi
                    </span>
                </div>

                @if (count($this->channelDistribution) > 0)
                    <div class="mt-4 mb-5">
                        <div class="flex h-3 w-full overflow-hidden rounded-full bg-surface-subtle">
                            @foreach ($this->channelDistribution as $channel)
                                <div @class(['h-full', ['bg-primary', 'bg-on-primary-container', 'bg-tiu-blue', 'bg-status-ragu'][$loop->index] ?? 'bg-primary']) style="width: {{ $channel['percentage'] }}%" title="{{ $channel['label'] }} {{ $channel['percentage'] }}%"></div>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ($this->channelDistribution as $channel)
                            <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                                <div class="flex items-center gap-1.5">
                                    <span @class(['h-2.5 w-2.5 rounded-full', ['bg-primary', 'bg-on-primary-container', 'bg-tiu-blue', 'bg-status-ragu'][$loop->index] ?? 'bg-primary'])></span>
                                    <span class="truncate text-[11px] font-semibold text-on-surface-variant">{{ $channel['label'] }}</span>
                                </div>
                                <div class="mt-1 text-[16px] font-bold text-on-surface tabular-nums">{{ $channel['percentage'] }}%</div>
                                <span class="text-[11px] font-medium text-on-surface-variant tabular-nums">{{ 'Rp '.number_format($channel['total'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="mt-6 mb-6 rounded-lg border border-dashed border-border-subtle bg-surface-subtle/60 p-6 text-center text-[12px] text-on-surface-variant">Belum ada transaksi berhasil untuk dihitung.</p>
                @endif
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-border-subtle pt-3 text-[12px] text-on-surface-variant">
                <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px] text-pass-green">verified_user</span>
                    <span>Total transaksi lunas: <strong class="text-on-surface">{{ number_format($this->stats['paid'], 0, ',', '.') }}</strong></span>
                </div>
                <span>Rekonsiliasi settlement disiapkan melalui webhook gateway.</span>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-4 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border-subtle pb-3">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px] text-primary">lan</span>
                        <h3 class="text-[15px] font-bold text-on-surface">Status Integrasi Midtrans</h3>
                    </div>
                    <span @class([
                        'rounded-full border px-2 py-0.5 text-[10px] font-bold',
                        'border-pass-green/20 bg-pass-green/10 text-pass-green' => $this->gateway['configured'],
                        'border-status-ragu/30 bg-status-ragu/10 text-status-ragu' => ! $this->gateway['configured'],
                    ])>
                        {{ $this->gateway['configured'] ? 'Aktif' : 'Menunggu Kredensial' }}
                    </span>
                </div>

                <div class="mt-4 space-y-3 text-[12px]">
                    <div class="flex items-center justify-between gap-3 rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                        <div class="min-w-0">
                            <div class="font-bold text-on-surface">Mode Gateway</div>
                            <div class="truncate text-[11px] text-on-surface-variant">{{ $this->gateway['mode'] }}</div>
                        </div>
                        <span class="h-2 w-2 shrink-0 rounded-full {{ $this->gateway['configured'] ? 'bg-pass-green ring-4 ring-pass-green/15' : 'bg-status-ragu ring-4 ring-status-ragu/15' }}"></span>
                    </div>
                    <div class="flex items-center justify-between gap-3 rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                        <div class="min-w-0">
                            <div class="font-bold text-on-surface">Server Key</div>
                            <div class="text-[11px] text-on-surface-variant">{{ $this->gateway['webhook_ready'] ? 'Sudah terpasang di environment' : 'Isi MIDTRANS_SERVER_KEY di .env' }}</div>
                        </div>
                        <span class="font-mono text-[11px] font-semibold {{ $this->gateway['webhook_ready'] ? 'text-pass-green' : 'text-status-ragu' }}">{{ $this->gateway['webhook_ready'] ? 'READY' : 'PENDING' }}</span>
                    </div>
                    <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                        <div class="font-bold text-on-surface">Field Siap Payment Gateway</div>
                        <p class="mt-0.5 text-[11px] leading-relaxed text-on-surface-variant">Referensi order, snap token, VA, status, waktu bayar, settlement, refund, dan metadata webhook sudah tersimpan per transaksi.</p>
                    </div>
                    <div class="pt-1">
                        <div class="flex h-9 w-full items-center justify-center gap-1.5 rounded-lg border border-border-subtle bg-surface-subtle text-[12px] font-medium text-on-surface-variant">
                            <span class="material-symbols-outlined text-[16px]">shield_lock</span>
                            <span>Kredensial hanya dibaca dari environment</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 rounded border border-primary/20 bg-primary-light p-2.5 text-[11px] text-primary">
                <span class="material-symbols-outlined shrink-0 text-[16px] text-primary">info</span>
                <span>Aktivasi otomatis tryout langsung terkirim ke WhatsApp &amp; Email peserta.</span>
            </div>
        </div>
    </div>

    @if ($showDetailModal && $this->detailTransaction)
        @php $detail = $this->detailTransaction; $detailStyle = $this->statusStyle($detail->status); @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-on-surface/40 p-4 backdrop-blur-sm">
            <div class="modal-bounce flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-xl border border-border-subtle bg-white shadow-xl">
                <div class="flex items-start justify-between gap-3 border-b border-border-subtle p-5">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-mono text-[15px] font-bold text-on-surface">#{{ $detail->reference }}</h2>
                            <span @class(['inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-bold', $detailStyle['badge']])>
                                <span @class(['h-1.5 w-1.5 rounded-full', $detailStyle['dot']])></span>{{ $detailStyle['label'] }}
                            </span>
                        </div>
                        <p class="mt-1 text-[12px] text-on-surface-variant">{{ $detail->created_at?->translatedFormat('d M Y • H:i') }} WIB &bull; {{ $detail->providerLabel() }}</p>
                    </div>
                    <button wire:click="closeDetailModal" class="flex h-8 w-8 items-center justify-center rounded-lg text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-on-surface" type="button" title="Tutup">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <div class="space-y-4 overflow-y-auto p-5 text-[12px]">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                            <div class="text-[10px] font-bold tracking-wider text-on-surface-variant uppercase">Pelanggan</div>
                            <div class="mt-1 text-[13px] font-semibold text-on-surface">{{ $detail->customer_name }}</div>
                            <div class="text-on-surface-variant">{{ $detail->customer_email }}</div>
                            <div class="text-on-surface-variant">{{ $detail->customer_phone ?: 'Nomor WhatsApp belum diisi' }}</div>
                        </div>
                        <div class="rounded-lg border border-border-subtle bg-surface-subtle/60 p-3">
                            <div class="text-[10px] font-bold tracking-wider text-on-surface-variant uppercase">Paket</div>
                            <div class="mt-1 text-[13px] font-semibold text-on-surface">{{ $detail->packageLabel() }}</div>
                            <div class="text-on-surface-variant">{{ $detail->participant?->name ? 'Peserta: '.$detail->participant->name : 'Belum terhubung ke data peserta' }}</div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-border-subtle p-3">
                        <div class="text-[10px] font-bold tracking-wider text-on-surface-variant uppercase">Rincian Pembayaran</div>
                        <dl class="mt-2 grid grid-cols-2 gap-x-4 gap-y-2">
                            <dt class="text-on-surface-variant">Harga paket</dt>
                            <dd class="text-right font-semibold text-on-surface tabular-nums">{{ 'Rp '.number_format($detail->amount, 0, ',', '.') }}</dd>
                            <dt class="text-on-surface-variant">Diskon</dt>
                            <dd class="text-right font-semibold text-pass-green tabular-nums">-{{ 'Rp '.number_format($detail->discount_amount, 0, ',', '.') }}</dd>
                            <dt class="text-on-surface-variant">Biaya admin</dt>
                            <dd class="text-right font-semibold text-on-surface tabular-nums">{{ 'Rp '.number_format($detail->admin_fee, 0, ',', '.') }}</dd>
                            <dt class="border-t border-border-subtle pt-2 font-bold text-on-surface">Total bayar</dt>
                            <dd class="border-t border-border-subtle pt-2 text-right font-bold text-primary tabular-nums">{{ $detail->formattedTotal() }}</dd>
                        </dl>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="rounded-lg border border-border-subtle p-3">
                            <div class="text-[10px] font-bold tracking-wider text-on-surface-variant uppercase">Kanal</div>
                            <div class="mt-1 font-semibold text-on-surface">{{ $detail->payment_channel ?? $detail->paymentMethodLabel() }}</div>
                            <div class="font-mono text-[11px] text-on-surface-variant">{{ $detail->va_number ? 'VA: '.$detail->va_number : 'Tanpa nomor VA' }}</div>
                        </div>
                        <div class="rounded-lg border border-border-subtle p-3">
                            <div class="text-[10px] font-bold tracking-wider text-on-surface-variant uppercase">Referensi Gateway</div>
                            <div class="mt-1 truncate font-mono text-[11px] font-semibold text-on-surface">{{ $detail->provider_reference ?? '-' }}</div>
                            <div class="text-[11px] text-on-surface-variant">{{ $detail->snap_token ? 'Snap token tersedia' : 'Snap token belum dibuat' }}</div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-border-subtle p-3">
                        <div class="text-[10px] font-bold tracking-wider text-on-surface-variant uppercase">Linimasa</div>
                        <div class="mt-2 space-y-1.5">
                            <div class="flex justify-between gap-3"><span class="text-on-surface-variant">Dibuat</span><span class="font-medium text-on-surface">{{ $detail->created_at?->translatedFormat('d M Y H:i') ?? '-' }}</span></div>
                            <div class="flex justify-between gap-3"><span class="text-on-surface-variant">Kedaluwarsa</span><span class="font-medium text-on-surface">{{ $detail->expired_at?->translatedFormat('d M Y H:i') ?? '-' }}</span></div>
                            <div class="flex justify-between gap-3"><span class="text-on-surface-variant">Dibayar</span><span class="font-medium text-on-surface">{{ $detail->paid_at?->translatedFormat('d M Y H:i') ?? '-' }}</span></div>
                            <div class="flex justify-between gap-3"><span class="text-on-surface-variant">Settlement</span><span class="font-medium text-on-surface">{{ $detail->settled_at?->translatedFormat('d M Y H:i') ?? '-' }}</span></div>
                            <div class="flex justify-between gap-3"><span class="text-on-surface-variant">Refund</span><span class="font-medium text-on-surface">{{ $detail->refunded_at?->translatedFormat('d M Y H:i') ?? '-' }}</span></div>
                        </div>
                    </div>

                    @if ($detail->failure_reason)
                        <div class="rounded-lg border border-fail-red/20 bg-fail-red/5 p-3 text-[12px] text-fail-red">
                            <span class="font-bold">Alasan gagal:</span> {{ $detail->failure_reason }}
                        </div>
                    @endif
                </div>

                <div class="flex justify-end border-t border-border-subtle bg-surface-subtle/50 p-4">
                    <button wire:click="closeDetailModal" class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-border-subtle bg-white px-3.5 text-[13px] font-medium text-on-surface shadow-sm transition-colors hover:bg-surface" type="button">Tutup</button>
                </div>
            </div>
        </div>
    @endif
</div>
