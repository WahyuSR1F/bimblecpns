<?php

use App\Models\Package;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component
{
    public string $search = '';

    public string $filterCategory = 'all';

    public string $filterStatus = 'all';

    public string $filterValidity = 'all';

    public string $sortBy = 'popular';

    public int $perPage = 6;

    public int $page = 1;

    public bool $showPackageModal = false;

    public bool $showDeleteConfirm = false;

    public bool $showDiscardConfirm = false;

    /**
     * @var array<string, mixed>
     */
    public array $initialPackageForm = [];

    public ?int $editingPackageId = null;

    public ?int $deleteTargetId = null;

    public string $deleteTargetName = '';

    /**
     * @var array{
     *     code: string,
     *     slug: string,
     *     name: string,
     *     tagline: string,
     *     description: string,
     *     category: string,
     *     price: int|string,
     *     list_price: int|string|null,
     *     discount_label: string,
     *     validity_days: int|string|null,
     *     quota: int|string|null,
     *     enrolled_count: int|string,
     *     badge: string,
     *     cta_label: string,
     *     footnote: string,
     *     status: string,
     *     is_featured: bool,
     *     sort_order: int|string,
     *     features: list<array{text: string, included: bool}>
     * }
     */
    public array $packageForm = [];

    public function mount(): void
    {
        $this->resetPackageForm();
    }

    public function updatedSearch(): void
    {
        $this->page = 1;
    }

    public function updatedFilterCategory(): void
    {
        $this->page = 1;
    }

    public function updatedFilterStatus(): void
    {
        $this->page = 1;
    }

    public function updatedFilterValidity(): void
    {
        $this->page = 1;
    }

    public function updatedSortBy(): void
    {
        $this->page = 1;
    }

    public function setCategory(string $category): void
    {
        $this->filterCategory = $category;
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

    #[Computed]
    public function stats(): array
    {
        $active = Package::query()->where('status', 'active');

        $totalActive = (clone $active)->count();
        $paidActive = (clone $active)->where('price', '>', 0)->count();
        $freeActive = (clone $active)->where('price', '<=', 0)->count();
        $totalStudents = (int) Package::query()->sum('enrolled_count');
        $popular = Package::query()->where('status', 'active')->orderByDesc('enrolled_count')->first();
        $revenue = (int) Package::query()
            ->where('status', 'active')
            ->selectRaw('COALESCE(SUM(price * enrolled_count), 0) as total')
            ->value('total');

        return [
            'total_active' => $totalActive,
            'paid_active' => $paidActive,
            'free_active' => $freeActive,
            'total_students' => $totalStudents,
            'popular_name' => $popular?->name ?? '-',
            'popular_students' => $popular?->enrolled_count ?? 0,
            'revenue' => $revenue,
        ];
    }

    #[Computed]
    public function categoryCounts(): array
    {
        $counts = Package::query()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $all = (int) Package::query()->count();
        $archived = (int) Package::query()->where('status', 'archived')->count();

        return [
            'all' => $all,
            'skd_cpns' => (int) ($counts['skd_cpns'] ?? 0),
            'pppk' => (int) ($counts['pppk'] ?? 0),
            'kedinasan' => (int) ($counts['kedinasan'] ?? 0),
            'archived' => $archived,
        ];
    }

    #[Computed]
    public function packages(): LengthAwarePaginator
    {
        $query = Package::query();

        if ($this->search !== '') {
            $search = trim($this->search);
            $query->where(function (Builder $inner) use ($search): void {
                $inner->where('name', 'like', '%'.$search.'%')
                    ->orWhere('code', 'like', '%'.$search.'%')
                    ->orWhere('tagline', 'like', '%'.$search.'%')
                    ->orWhere('category', 'like', '%'.$search.'%');
            });
        }

        if ($this->filterCategory !== 'all') {
            if ($this->filterCategory === 'archived') {
                $query->where('status', 'archived');
            } else {
                $query->where('category', $this->filterCategory);
            }
        }

        if ($this->filterStatus !== 'all') {
            if ($this->filterStatus === 'quota_full') {
                $query->where('status', 'active')
                    ->whereNotNull('quota')
                    ->whereColumn('enrolled_count', '>=', 'quota');
            } else {
                $query->where('status', $this->filterStatus);
            }
        }

        if ($this->filterValidity !== 'all') {
            $query->where('validity_days', (int) $this->filterValidity);
        }

        $query = match ($this->sortBy) {
            'price_desc' => $query->orderByDesc('price'),
            'price_asc' => $query->orderBy('price'),
            'newest' => $query->orderByDesc('created_at'),
            default => $query->orderByDesc('enrolled_count')->orderBy('sort_order'),
        };

        return $query->paginate($this->perPage, ['*'], 'page', $this->page);
    }

    public function openCreateModal(): void
    {
        $this->resetPackageForm();
        $this->editingPackageId = null;
        $this->initialPackageForm = $this->packageForm;
        $this->showPackageModal = true;
        $this->resetValidation();
    }

    public function openEditModal(int $packageId): void
    {
        $package = Package::findOrFail($packageId);
        $this->editingPackageId = $package->id;
        $this->packageForm = [
            'code' => $package->code,
            'slug' => $package->slug,
            'name' => $package->name,
            'tagline' => $package->tagline ?? '',
            'description' => $package->description ?? '',
            'category' => $package->category,
            'price' => $package->price,
            'list_price' => $package->list_price,
            'discount_label' => $package->discount_label ?? '',
            'validity_days' => $package->validity_days,
            'quota' => $package->quota,
            'enrolled_count' => $package->enrolled_count,
            'badge' => $package->badge ?? '',
            'cta_label' => $package->cta_label ?? '',
            'footnote' => $package->footnote ?? '',
            'status' => $package->status,
            'is_featured' => $package->is_featured,
            'sort_order' => $package->sort_order,
            'features' => $package->featureList() ?: [['text' => '', 'included' => true]],
        ];
        $this->initialPackageForm = $this->packageForm;
        $this->showPackageModal = true;
        $this->resetValidation();
    }

    public function requestClosePackageModal(bool $isDirty = false): void
    {
        if ($isDirty || $this->isPackageFormDirty()) {
            $this->showDiscardConfirm = true;

            return;
        }

        $this->closePackageModal();
    }

    public function isPackageFormDirty(): bool
    {
        return $this->packageForm !== $this->initialPackageForm;
    }

    public function closePackageModal(): void
    {
        $this->showPackageModal = false;
        $this->showDiscardConfirm = false;
        $this->editingPackageId = null;
        $this->resetPackageForm();
        $this->resetValidation();
    }

    public function confirmDiscardPackageForm(): void
    {
        $this->showDiscardConfirm = false;
        $this->closePackageModal();
    }

    public function cancelDiscardPackageForm(): void
    {
        $this->showDiscardConfirm = false;
    }

    public function addFeature(): void
    {
        $this->packageForm['features'][] = ['text' => '', 'included' => true];
    }

    public function removeFeature(int $index): void
    {
        unset($this->packageForm['features'][$index]);
        $this->packageForm['features'] = array_values($this->packageForm['features']);
        if ($this->packageForm['features'] === []) {
            $this->packageForm['features'][] = ['text' => '', 'included' => true];
        }
    }

    public function savePackage(): void
    {
        $validated = $this->validate($this->packageRules());
        $data = $this->normalizedPackageData($validated['packageForm']);

        try {
            if ($this->editingPackageId !== null) {
                Package::findOrFail($this->editingPackageId)->update($data);
                \Flux\Flux::toast('Paket berhasil diperbarui.', variant: 'success');
            } else {
                Package::create($data);
                \Flux\Flux::toast('Paket berhasil dibuat.', variant: 'success');
            }
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal menyimpan paket: '.$e->getMessage(), variant: 'danger');

            return;
        }

        $this->closePackageModal();
    }

    public function confirmDelete(int $packageId): void
    {
        $package = Package::findOrFail($packageId);
        $this->deleteTargetId = $package->id;
        $this->deleteTargetName = $package->name;
        $this->showDeleteConfirm = true;
    }

    public function closeDeleteConfirm(): void
    {
        $this->showDeleteConfirm = false;
        $this->deleteTargetId = null;
        $this->deleteTargetName = '';
    }

    public function deletePackage(): void
    {
        if ($this->deleteTargetId === null) {
            return;
        }

        try {
            Package::findOrFail($this->deleteTargetId)->delete();
            \Flux\Flux::toast('Paket berhasil dihapus.', variant: 'success');
            $this->closeDeleteConfirm();
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal menghapus paket: '.$e->getMessage(), variant: 'danger');
        }
    }

    public function duplicatePackage(int $packageId): void
    {
        $package = Package::findOrFail($packageId);
        $copy = $package->replicate();
        $copy->name = $package->name.' (Salinan)';
        $copy->code = $this->uniqueCode($package->code.'-COPY');
        $copy->slug = $this->uniqueSlug($package->slug.'-copy');
        $copy->status = 'draft';
        $copy->enrolled_count = 0;
        $copy->save();
        \Flux\Flux::toast('Paket berhasil diduplikasi.', variant: 'success');
    }

    /**
     * @return array<string, mixed>
     */
    protected function packageRules(): array
    {
        $packageId = $this->editingPackageId;

        return [
            'packageForm.code' => ['required', 'string', 'max:50', Rule::unique('packages', 'code')->ignore($packageId)],
            'packageForm.slug' => ['required', 'string', 'max:50', 'alpha_dash:ascii', Rule::unique('packages', 'slug')->ignore($packageId)],
            'packageForm.name' => ['required', 'string', 'max:255'],
            'packageForm.tagline' => ['nullable', 'string', 'max:255'],
            'packageForm.description' => ['nullable', 'string', 'max:1000'],
            'packageForm.category' => ['required', Rule::in(array_keys(Package::categories()))],
            'packageForm.price' => ['required', 'integer', 'min:0'],
            'packageForm.list_price' => ['nullable', 'integer', 'min:0'],
            'packageForm.discount_label' => ['nullable', 'string', 'max:20'],
            'packageForm.validity_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'packageForm.quota' => ['nullable', 'integer', 'min:0'],
            'packageForm.enrolled_count' => ['required', 'integer', 'min:0'],
            'packageForm.badge' => ['nullable', 'string', 'max:50'],
            'packageForm.cta_label' => ['nullable', 'string', 'max:100'],
            'packageForm.footnote' => ['nullable', 'string', 'max:255'],
            'packageForm.status' => ['required', Rule::in(Package::statuses())],
            'packageForm.is_featured' => ['boolean'],
            'packageForm.sort_order' => ['required', 'integer', 'min:0'],
            'packageForm.features' => ['array'],
            'packageForm.features.*.text' => ['nullable', 'string', 'max:255'],
            'packageForm.features.*.included' => ['boolean'],
        ];
    }

    /**
     * @param  array<string, mixed>  $form
     * @return array<string, mixed>
     */
    protected function normalizedPackageData(array $form): array
    {
        $features = collect($form['features'] ?? [])
            ->filter(fn (array $feature): bool => trim((string) ($feature['text'] ?? '')) !== '')
            ->map(fn (array $feature): array => [
                'text' => trim((string) $feature['text']),
                'included' => (bool) ($feature['included'] ?? true),
            ])
            ->values()
            ->all();

        return [
            'code' => trim((string) $form['code']),
            'slug' => Str::slug((string) $form['slug']),
            'name' => trim((string) $form['name']),
            'tagline' => $this->nullableString($form['tagline'] ?? null),
            'description' => $this->nullableString($form['description'] ?? null),
            'category' => $form['category'],
            'price' => (int) $form['price'],
            'list_price' => $this->nullableInt($form['list_price'] ?? null),
            'discount_label' => $this->nullableString($form['discount_label'] ?? null),
            'validity_days' => $this->nullableInt($form['validity_days'] ?? null),
            'quota' => $this->nullableInt($form['quota'] ?? null),
            'enrolled_count' => (int) ($form['enrolled_count'] ?? 0),
            'badge' => $this->nullableString($form['badge'] ?? null),
            'cta_label' => $this->nullableString($form['cta_label'] ?? null),
            'footnote' => $this->nullableString($form['footnote'] ?? null),
            'status' => $form['status'],
            'is_featured' => (bool) ($form['is_featured'] ?? false),
            'sort_order' => (int) ($form['sort_order'] ?? 0),
            'features' => $features,
        ];
    }

    protected function nullableString(mixed $value): ?string
    {
        $string = trim((string) ($value ?? ''));

        return $string === '' ? null : $string;
    }

    protected function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }

    protected function uniqueCode(string $base): string
    {
        $code = Str::upper(Str::limit($base, 50, ''));
        $candidate = $code;
        $i = 1;
        while (Package::where('code', $candidate)->exists()) {
            $suffix = '-'.$i;
            $candidate = Str::limit($code, 50 - strlen($suffix), '').$suffix;
            $i++;
        }

        return $candidate;
    }

    protected function uniqueSlug(string $base): string
    {
        $slug = Str::slug($base);
        $candidate = $slug;
        $i = 1;
        while (Package::where('slug', $candidate)->exists()) {
            $candidate = $slug.'-'.$i;
            $i++;
        }

        return $candidate;
    }

    protected function resetPackageForm(): void
    {
        $this->packageForm = [
            'code' => '',
            'slug' => '',
            'name' => '',
            'tagline' => '',
            'description' => '',
            'category' => 'skd_cpns',
            'price' => 0,
            'list_price' => null,
            'discount_label' => '',
            'validity_days' => 180,
            'quota' => null,
            'enrolled_count' => 0,
            'badge' => '',
            'cta_label' => '',
            'footnote' => '',
            'status' => 'draft',
            'is_featured' => false,
            'sort_order' => 0,
            'features' => [
                ['text' => '', 'included' => true],
            ],
        ];
    }
}; ?>

<div class="space-y-5">
    <div class="flex flex-col gap-4">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Manajemen Paket Bimbingan Belajar</h1>
                    <span class="rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-0.5 text-[11px] font-semibold text-pass-green">Katalog Master</span>
                </div>
                <p class="mt-1 text-[12px] text-on-surface-variant">Kelola katalog paket bimbel, tryout akbar, kelas interaktif Zoom, penetapan harga tier, kuota peserta, dan hak akses fitur member CAT.</p>
            </div>
            <div class="flex shrink-0 items-center gap-2.5">
                <button wire:click="openCreateModal" class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-primary px-3.5 text-[13px] font-medium text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                    <span class="material-symbols-outlined text-[18px] leading-none">add</span>
                    <span>+ Buat Paket Baru</span>
                </button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Total Paket Aktif</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[18px] leading-none">layers</span>
                </div>
            </div>
            <div>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-[19px] leading-none font-bold tracking-tight text-on-surface">{{ $this->stats['total_active'] }}</span>
                    <span class="text-[13px] font-normal text-on-surface-variant">Katalog</span>
                </div>
                <div class="mt-2.5 flex flex-wrap items-center gap-1.5 text-[12px]">
                    <span class="font-semibold text-primary">{{ $this->stats['paid_active'] }} Berbayar • {{ $this->stats['free_active'] }} Free</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Total Siswa Terdaftar</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[18px] leading-none">group</span>
                </div>
            </div>
            <div>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-[19px] leading-none font-bold tracking-tight text-on-surface">{{ number_format($this->stats['total_students'], 0, ',', '.') }}</span>
                    <span class="text-[13px] font-normal text-on-surface-variant">Siswa</span>
                </div>
                <div class="mt-2.5 flex items-center gap-1 text-[12px] text-on-surface-variant">
                    <span>Akumulasi dari seluruh paket</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Paket Terpopuler</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-status-ragu/10 text-status-ragu">
                    <span class="material-symbols-outlined text-[18px] leading-none">local_fire_department</span>
                </div>
            </div>
            <div>
                <div class="truncate text-[20px] leading-none font-bold tracking-tight text-primary">{{ $this->stats['popular_name'] }}</div>
                <div class="mt-2.5 flex flex-wrap items-center gap-1.5 text-[12px]">
                    <span class="font-semibold text-on-surface">{{ number_format($this->stats['popular_students'], 0, ',', '.') }} Siswa</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Estimasi Omzet</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[18px] leading-none">payments</span>
                </div>
            </div>
            <div>
                <div class="truncate text-[19px] leading-none font-bold tracking-tight text-on-surface">Rp {{ number_format($this->stats['revenue'], 0, ',', '.') }}</div>
                <div class="mt-2.5 flex items-center gap-1.5 text-[12px] text-on-surface-variant">
                    <span>Harga × siswa terdaftar (aktif)</span>
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-4 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
        <div class="flex items-center justify-between gap-4 overflow-x-auto pb-1 lg:pb-0">
            <div class="flex shrink-0 items-center gap-1.5 rounded-lg bg-surface-subtle p-1">
                @foreach ([
                    'all' => 'Semua Paket',
                    'skd_cpns' => 'Paket SKD CPNS',
                    'pppk' => 'Paket PPPK',
                    'kedinasan' => 'Paket Kedinasan',
                    'archived' => 'Arsip / Non-Aktif',
                ] as $key => $label)
                    <button wire:click="setCategory('{{ $key }}')" @class([
                        'rounded-md px-3 py-1.5 text-[13px] transition-all',
                        'bg-white font-bold text-primary shadow-sm' => $filterCategory === $key,
                        'font-medium text-on-surface-variant hover:text-on-surface' => $filterCategory !== $key,
                    ]) type="button">
                        {{ $label }} <span class="ml-1 rounded-full bg-surface-subtle px-1.5 py-0.5 text-[11px]">{{ $this->categoryCounts[$key] ?? 0 }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 pt-1 md:grid-cols-12">
            <div class="relative md:col-span-5">
                <span class="material-symbols-outlined absolute top-1/2 left-3 -translate-y-1/2 text-[18px] text-on-surface-variant/70">search</span>
                <input wire:model.live.debounce.300ms="search" class="h-9 w-full rounded-lg border border-border-subtle bg-surface pr-4 pl-9 text-[13px] text-on-surface transition-all placeholder:text-on-surface-variant/60 focus:bg-white focus:ring-1 focus:ring-primary focus:outline-none" placeholder="Cari nama paket, kode SKU, atau kategori..." type="text">
            </div>
            <div class="md:col-span-2">
                <select wire:model.live="filterStatus" class="h-9 w-full rounded-lg border border-border-subtle bg-white px-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                    <option value="all">Semua Status</option>
                    <option value="active">Aktif &amp; Siap Daftar</option>
                    <option value="draft">Draft / Segera Hadir</option>
                    <option value="quota_full">Kuota Habis</option>
                    <option value="archived">Arsip</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <select wire:model.live="filterValidity" class="h-9 w-full rounded-lg border border-border-subtle bg-white px-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                    <option value="all">Semua Akses</option>
                    @foreach (\App\Models\Package::accessDurations() as $days => $label)
                        <option value="{{ $days }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-3">
                <select wire:model.live="sortBy" class="h-9 w-full rounded-lg border border-border-subtle bg-white px-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                    <option value="popular">Urutkan: Paling Populer (Peserta)</option>
                    <option value="price_desc">Harga Tertinggi ke Terendah</option>
                    <option value="price_asc">Harga Terendah ke Tertinggi</option>
                    <option value="newest">Paling Baru Dibuat</option>
                </select>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($this->packages as $package)
            @php
                $quotaPercent = $package->quotaPercentage();
                $isQuotaFull = $package->isQuotaFull();
                $remaining = $package->remainingQuota();
                $categoryLabel = $package->categoryLabel();
                $featureList = $package->featureList();
            @endphp
            <div @class([
                'group flex flex-col justify-between overflow-hidden rounded-xl bg-white shadow-sm transition-all hover:shadow-md',
                'border-2 border-primary/30' => $package->is_featured,
                'border border-border-subtle' => ! $package->is_featured,
            ])>
                <div @class([
                    'relative h-32 w-full shrink-0 overflow-hidden border-b bg-gradient-to-br',
                    'border-primary/20 from-status-ragu to-secondary' => $package->is_featured,
                    'border-border-subtle/60 from-primary to-primary-dark' => ! $package->is_featured && $package->category === 'skd_cpns',
                    'border-border-subtle/60 from-tiu-blue to-tertiary' => ! $package->is_featured && $package->category === 'pppk',
                    'border-border-subtle/60 from-primary/70 to-tiu-blue/70' => ! $package->is_featured && $package->category === 'kedinasan',
                ])>
                    <span class="material-symbols-outlined absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-[56px] text-white/25">
                        @if($package->is_featured) workspace_premium @elseif($package->category === 'pppk') school @elseif($package->category === 'kedinasan') account_balance @else auto_stories @endif
                    </span>
                    @if($package->badge)
                        <span class="absolute top-3 left-3 rounded-full bg-white/20 px-2.5 py-0.5 text-[10px] font-bold text-white backdrop-blur-sm">{{ $package->badge }}</span>
                    @endif
                </div>
                <div class="flex-1 space-y-4 p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span @class([
                                'rounded px-2 py-0.5 text-[11px] font-bold tracking-wider uppercase',
                                'bg-primary-light text-primary' => $package->is_featured,
                                'bg-surface-subtle text-primary' => ! $package->is_featured,
                            ])>{{ $categoryLabel }}</span>
                            <span class="rounded bg-surface-subtle px-2 py-0.5 font-mono text-[10px] font-semibold text-on-surface-variant">{{ $package->code }}</span>
                        </div>
                        @if($package->status === 'active' && $isQuotaFull)
                            <span class="rounded-full bg-status-ragu/15 px-2 py-0.5 text-[10px] font-bold text-status-ragu">Kuota Habis</span>
                        @elseif($package->status === 'active')
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2 py-0.5 text-[11px] font-bold text-pass-green">
                                <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span>Aktif
                            </span>
                        @elseif($package->status === 'archived')
                            <span class="rounded-full bg-surface-subtle px-2.5 py-0.5 text-[11px] font-medium text-on-surface-variant">Arsip</span>
                        @else
                            <span class="rounded-full bg-surface-subtle px-2.5 py-0.5 text-[11px] font-medium text-on-surface-variant">Draft</span>
                        @endif
                    </div>
                    <div>
                        <h2 class="text-[17px] leading-snug font-bold text-on-surface transition-colors group-hover:text-primary">{{ $package->name }}</h2>
                        @if($package->tagline)
                            <p class="mt-0.5 text-[12px] text-on-surface-variant">{{ $package->tagline }}</p>
                        @endif
                    </div>
                    <div @class([
                        'flex items-baseline justify-between rounded-lg px-3 py-2.5',
                        'border border-primary/15 bg-primary-light/50' => $package->is_featured,
                        'border border-border-subtle/60 bg-surface-subtle/60' => ! $package->is_featured,
                    ])>
                        <div>
                            <div class="flex items-center gap-2">
                                <span @class(['text-[20px] font-bold', 'text-primary' => true])>Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                                @if($package->list_price && $package->list_price > $package->price)
                                    <span class="text-[12px] text-on-surface-variant/60 line-through">Rp {{ number_format($package->list_price, 0, ',', '.') }}</span>
                                @endif
                            </div>
                            <span class="block text-[11px] text-on-surface-variant">
                                @if($package->discount_label) {{ $package->discount_label }} @elseif($package->isFree()) Akses Tanpa Biaya @else Harga Paket @endif
                            </span>
                        </div>
                        <div class="text-right">
                            <span class="text-[13px] font-semibold text-on-surface">
                                @if($package->validity_days) {{ \App\Models\Package::accessDurations()[(string) $package->validity_days] ?? $package->validity_days.' Hari' }} @else Unlimited @endif
                            </span>
                            @if($package->footnote)
                                <span class="block text-[11px] text-on-surface-variant">{{ $package->footnote }}</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <div class="mb-1.5 flex items-center justify-between text-[11px]">
                            <span class="flex items-center gap-1 text-on-surface-variant">
                                <span class="material-symbols-outlined text-[15px] text-on-surface-variant/70">group</span>
                                Terisi: <strong class="font-bold text-on-surface">{{ number_format($package->enrolled_count, 0, ',', '.') }}</strong>
                                @if($package->quota) / {{ number_format($package->quota, 0, ',', '.') }} @endif
                            </span>
                            @if($package->quota)
                                <span @class(['font-semibold', 'text-status-ragu' => $quotaPercent >= 90, 'text-on-surface-variant' => $quotaPercent < 90])>{{ $quotaPercent }}%</span>
                            @else
                                <span class="font-semibold text-primary">Kuota Bebas</span>
                            @endif
                        </div>
                        <div class="h-1.5 w-full overflow-hidden rounded-full bg-surface-subtle">
                            <div @class(['h-full rounded-full', 'bg-status-ragu' => $quotaPercent >= 90, 'bg-primary' => $quotaPercent < 90]) style="width: {{ $package->quota ? $quotaPercent : 100 }}%"></div>
                        </div>
                    </div>
                    @if($featureList !== [])
                        <div class="space-y-2 pt-1">
                            <span class="block text-[11px] font-bold tracking-wider text-on-surface-variant/70 uppercase">Fasilitas Termasuk</span>
                            <ul class="space-y-1.5 text-[12px] text-on-surface-variant">
                                @foreach(array_slice($featureList, 0, 5) as $feature)
                                    <li @class(['flex items-start gap-2', 'text-on-surface-variant/60' => ! $feature['included']])>
                                        <span @class(['material-symbols-outlined mt-0.5 shrink-0 text-[16px]', 'text-pass-green' => $feature['included']])>{{ $feature['included'] ? 'check_circle' : 'cancel' }}</span>
                                        <span @class(['line-through' => ! $feature['included']])>{{ $feature['text'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
                <div class="flex items-center justify-between gap-2 border-t border-border-subtle/60 bg-surface-subtle/60 p-3.5">
                    <div class="flex items-center gap-1">
                        <button wire:click="duplicatePackage({{ $package->id }})" class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant transition-colors hover:bg-surface hover:text-primary" title="Duplikasi" type="button">
                            <span class="material-symbols-outlined text-[17px]">content_copy</span>
                        </button>
                        <button wire:click="confirmDelete({{ $package->id }})" class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant transition-colors hover:bg-danger-light hover:text-danger" title="Hapus" type="button">
                            <span class="material-symbols-outlined text-[17px]">delete</span>
                        </button>
                    </div>
                    <button wire:click="openEditModal({{ $package->id }})" @class([
                        'flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-[12px] font-medium text-white shadow-sm transition-colors',
                        'bg-on-surface hover:bg-primary' => $package->status === 'draft',
                        'bg-primary hover:bg-primary-dark' => $package->status !== 'draft',
                    ]) type="button">
                        <span class="material-symbols-outlined text-[15px]">edit</span>
                        <span>{{ $package->status === 'draft' ? 'Lengkapi Draft' : 'Edit Paket' }}</span>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-border-subtle bg-surface-subtle/40 p-10 text-center text-[13px] text-on-surface-variant">
                Belum ada paket yang cocok dengan filter.
            </div>
        @endforelse

        <button wire:click="openCreateModal" class="group flex min-h-[380px] cursor-pointer flex-col items-center justify-center gap-3 rounded-xl border-2 border-dashed border-border-subtle bg-surface-subtle/50 p-6 text-center transition-all hover:border-primary/50 hover:bg-surface-subtle" type="button">
            <div class="flex h-14 w-14 items-center justify-center rounded-full border border-border-subtle bg-white text-primary shadow-sm transition-transform group-hover:scale-110">
                <span class="material-symbols-outlined text-[28px]">add</span>
            </div>
            <div>
                <span class="block text-[16px] font-bold text-on-surface">Tambah Paket Bimbingan Belajar</span>
                <p class="mt-1 max-w-xs text-[13px] text-on-surface-variant">Konfigurasikan bundel tryout baru, penetapan harga promo, atau materi privat Zoom khusus.</p>
            </div>
            <span class="mt-1 inline-flex items-center gap-1 text-[13px] font-bold text-primary group-hover:underline">
                Buka Editor Paket <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
            </span>
        </button>
    </div>

    @if ($this->packages->hasPages())
        <div class="flex items-center justify-between rounded-xl border border-border-subtle bg-white px-4 py-3 text-[13px] text-on-surface-variant shadow-sm">
            <span>Menampilkan {{ $this->packages->firstItem() }}-{{ $this->packages->lastItem() }} dari {{ $this->packages->total() }} paket</span>
            <div class="flex items-center gap-2">
                <button wire:click="previousPage" @disabled($this->packages->onFirstPage()) class="rounded-lg border border-border-subtle px-3 py-1.5 disabled:opacity-40" type="button">Sebelumnya</button>
                <button wire:click="nextPage" @disabled(! $this->packages->hasMorePages()) class="rounded-lg border border-border-subtle px-3 py-1.5 disabled:opacity-40" type="button">Berikutnya</button>
            </div>
        </div>
    @endif

    @if ($showPackageModal)
        <div
            x-data="{ dirty: @js($errors->isNotEmpty() || $this->isPackageFormDirty()) }"
            @input.capture="dirty = true"
            @change.capture="dirty = true"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
            @click.self="dirty ? $wire.requestClosePackageModal(true) : $wire.closePackageModal()"
        >
            <div class="modal-bounce max-h-[90vh] w-full max-w-4xl overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">
                <div class="mb-5 flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-[18px] font-bold text-on-surface">{{ $editingPackageId ? 'Edit Paket' : 'Buat Paket Baru' }}</h2>
                        <p class="text-[13px] text-on-surface-variant">Data paket disimpan ke tabel <code>packages</code>.</p>
                    </div>
                    <button @click="dirty ? $wire.requestClosePackageModal(true) : $wire.closePackageModal()" class="rounded-lg p-1 text-on-surface-variant hover:bg-surface" type="button"><span class="material-symbols-outlined">close</span></button>
                </div>

                <form wire:submit="savePackage" class="space-y-5">
                    <div class="grid gap-4 md:grid-cols-3">
                        <label class="block text-[12px] font-semibold text-on-surface">Kode/SKU
                            <input wire:model="packageForm.code" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text">
                            @error('packageForm.code') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Slug
                            <input wire:model="packageForm.slug" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text" placeholder="skd-reguler">
                            @error('packageForm.slug') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Urutan
                            <input wire:model="packageForm.sort_order" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="number" min="0">
                        </label>
                    </div>

                    <label class="block text-[12px] font-semibold text-on-surface">Nama Paket
                        <input wire:model="packageForm.name" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text">
                        @error('packageForm.name') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                    </label>

                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="block text-[12px] font-semibold text-on-surface">Tagline
                            <input wire:model="packageForm.tagline" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text">
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Badge
                            <input wire:model="packageForm.badge" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text" placeholder="Best Seller / Gratis">
                        </label>
                    </div>

                    <label class="block text-[12px] font-semibold text-on-surface">Deskripsi
                        <textarea wire:model="packageForm.description" class="mt-1 w-full rounded-lg border border-border-subtle px-3 py-2 text-[13px]" rows="2"></textarea>
                    </label>

                    <div class="grid gap-4 md:grid-cols-4">
                        <label class="block text-[12px] font-semibold text-on-surface">Kategori
                            <select wire:model="packageForm.category" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]">
                                @foreach (\App\Models\Package::categories() as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Status
                            <select wire:model="packageForm.status" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]">
                                @foreach (\App\Models\Package::statuses() as $status)
                                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Masa Aktif (hari)
                            <input wire:model="packageForm.validity_days" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="number" min="1">
                        </label>
                        <label class="flex items-center gap-2 pt-6 text-[13px] font-medium text-on-surface">
                            <input wire:model="packageForm.is_featured" type="checkbox" class="rounded border-border-subtle">
                            Paket unggulan
                        </label>
                    </div>

                    <div class="grid gap-4 md:grid-cols-4">
                        <label class="block text-[12px] font-semibold text-on-surface">Harga (Rp)
                            <input wire:model="packageForm.price" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="number" min="0">
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Harga Coret (Rp)
                            <input wire:model="packageForm.list_price" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="number" min="0">
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Label Diskon
                            <input wire:model="packageForm.discount_label" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text" placeholder="HEMAT 48%">
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Kuota
                            <input wire:model="packageForm.quota" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="number" min="0" placeholder="Kosong = bebas">
                        </label>
                    </div>

                    <div class="grid gap-4 md:grid-cols-3">
                        <label class="block text-[12px] font-semibold text-on-surface">Siswa Terdaftar
                            <input wire:model="packageForm.enrolled_count" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="number" min="0">
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Label CTA
                            <input wire:model="packageForm.cta_label" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text">
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Catatan Kaki
                            <input wire:model="packageForm.footnote" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text">
                        </label>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[12px] font-semibold text-on-surface">Fasilitas / Fitur</span>
                            <button wire:click="addFeature" type="button" class="text-[12px] font-semibold text-primary hover:underline">+ Tambah fitur</button>
                        </div>
                        @foreach ($packageForm['features'] as $index => $feature)
                            <div class="grid gap-2 md:grid-cols-[1fr_auto_auto]" wire:key="feature-{{ $index }}">
                                <input wire:model="packageForm.features.{{ $index }}.text" class="h-10 rounded-lg border border-border-subtle px-3 text-[13px]" type="text" placeholder="Teks fitur">
                                <label class="inline-flex items-center gap-2 px-2 text-[12px] text-on-surface-variant"><input wire:model="packageForm.features.{{ $index }}.included" type="checkbox"> Termasuk</label>
                                <button wire:click="removeFeature({{ $index }})" type="button" class="rounded-lg border border-border-subtle px-3 text-[12px] text-danger hover:bg-danger-light">Hapus</button>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-end gap-2 border-t border-border-subtle pt-4">
                        <button @click="dirty ? $wire.requestClosePackageModal(true) : $wire.closePackageModal()" type="button" class="rounded-lg border border-border-subtle px-4 py-2 text-[13px] font-medium text-on-surface">Batal</button>
                        <button type="submit" class="rounded-lg bg-primary px-4 py-2 text-[13px] font-medium text-white hover:bg-primary-dark">Simpan Paket</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($showDiscardConfirm)
        <div class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4" @click.self="$wire.cancelDiscardPackageForm()">
            <div class="modal-bounce w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-status-ragu/10 text-status-ragu">
                        <span class="material-symbols-outlined text-[22px]">warning</span>
                    </div>
                    <div>
                        <h2 class="text-[17px] font-bold text-on-surface">Tinggalkan isian ini?</h2>
                        <p class="mt-1.5 text-[13px] leading-relaxed text-on-surface-variant">Perubahan yang sudah kamu isi belum disimpan. Jika keluar sekarang, isian akan hilang.</p>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-2">
                    <button wire:click="confirmDiscardPackageForm" type="button" class="rounded-lg border border-border-subtle px-4 py-2 text-[13px] font-medium text-on-surface hover:bg-surface">Keluar, buang isian</button>
                    <button wire:click="cancelDiscardPackageForm" type="button" class="rounded-lg bg-primary px-4 py-2 text-[13px] font-medium text-white hover:bg-primary-dark">Lanjut mengisi</button>
                </div>
            </div>
        </div>
    @endif

    @if ($showDeleteConfirm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" wire:click.self="closeDeleteConfirm">
            <div class="modal-bounce w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h2 class="text-[18px] font-bold text-on-surface">Hapus Paket</h2>
                <p class="mt-2 text-[13px] text-on-surface-variant">Paket <strong class="text-on-surface">{{ $deleteTargetName }}</strong> akan dihapus permanen.</p>
                <div class="mt-5 flex justify-end gap-2">
                    <button wire:click="closeDeleteConfirm" type="button" class="rounded-lg border border-border-subtle px-4 py-2 text-[13px] font-medium">Batal</button>
                    <button wire:click="deletePackage" type="button" class="rounded-lg bg-danger px-4 py-2 text-[13px] font-medium text-white hover:bg-danger/90">Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>
