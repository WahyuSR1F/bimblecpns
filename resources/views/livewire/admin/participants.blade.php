<?php

use App\Models\Package;
use App\Models\Participant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component
{
    public string $search = '';

    public string $filterTier = 'all';

    public string $filterStatus = 'all';

    public string $sortBy = 'newest';

    public int $perPage = 8;

    public int $page = 1;

    public bool $showParticipantModal = false;

    public bool $showDeleteConfirm = false;

    public bool $showDiscardConfirm = false;

    /**
     * @var array<string, mixed>
     */
    public array $initialParticipantForm = [];

    public ?int $editingParticipantId = null;

    public ?int $deleteTargetId = null;

    public string $deleteTargetName = '';

    /**
     * @var array{
     *     nik: string,
     *     name: string,
     *     email: string,
     *     phone: string,
     *     package_id: int|string|null,
     *     tier: string,
     *     active_until: string,
     *     target_agency: string,
     *     target_position: string,
     *     twk_score: int|string,
     *     tiu_score: int|string,
     *     tkp_score: int|string,
     *     tryout_count: int|string,
     *     status: string
     * }
     */
    public array $participantForm = [];

    public function mount(): void
    {
        $this->syncParticipantsFromUsers();
        $this->resetParticipantForm();
    }

    private function syncParticipantsFromUsers(): void
    {
        $freePackage = \App\Models\Package::query()->where('slug', 'free')->first();

        foreach (\App\Models\User::query()->get() as $user) {
            if ($user->hasRole('admin')) {
                continue;
            }

            if (\App\Models\Participant::query()->where('email', $user->email)->exists()) {
                continue;
            }

            \App\Models\Participant::query()->create([
                'nik' => null,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'package_id' => $freePackage?->id,
                'tier' => 'trial',
                'active_until' => now()->addDays(7)->toDateString(),
                'target_agency' => $user->target_agency,
                'target_position' => null,
                'twk_score' => 0,
                'tiu_score' => 0,
                'tkp_score' => 0,
                'tryout_count' => 0,
                'status' => 'active',
            ]);
        }
    }

    public function updatedSearch(): void
    {
        $this->page = 1;
    }

    public function updatedFilterTier(): void
    {
        $this->page = 1;
    }

    public function updatedFilterStatus(): void
    {
        $this->page = 1;
    }

    public function updatedSortBy(): void
    {
        $this->page = 1;
    }

    public function setTier(string $tier): void
    {
        $this->filterTier = $tier;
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
        $total = Participant::query()->count();
        $active = Participant::query()->where('status', 'active')->count();
        $suspended = Participant::query()->where('status', 'suspended')->count();
        $gold = Participant::query()->where('tier', 'gold')->count();
        $silver = Participant::query()->where('tier', 'silver')->count();
        $bronze = Participant::query()->where('tier', 'bronze')->count();
        $trial = Participant::query()->where('tier', 'trial')->count();
        $tested = Participant::query()->where('tryout_count', '>', 0)->count();
        $passing = Participant::query()
            ->where('twk_score', '>=', 65)
            ->where('tiu_score', '>=', 80)
            ->where('tkp_score', '>=', 166)
            ->count();

        return [
            'total' => $total,
            'active' => $active,
            'suspended' => $suspended,
            'gold' => $gold,
            'silver' => $silver,
            'bronze' => $bronze,
            'trial' => $trial,
            'tested' => $tested,
            'passing' => $passing,
            'passing_rate' => $tested > 0 ? round(($passing / $tested) * 100, 1) : 0.0,
        ];
    }

    #[Computed]
    public function tierCounts(): array
    {
        $counts = Participant::query()
            ->selectRaw('tier, COUNT(*) as total')
            ->groupBy('tier')
            ->pluck('total', 'tier');

        return [
            'all' => (int) Participant::query()->count(),
            'gold' => (int) ($counts['gold'] ?? 0),
            'silver' => (int) ($counts['silver'] ?? 0),
            'trial' => (int) ($counts['trial'] ?? 0),
            'suspended' => (int) Participant::query()->where('status', 'suspended')->count(),
        ];
    }

    #[Computed]
    public function packageOptions(): array
    {
        return Package::query()
            ->ordered()
            ->get(['id', 'name', 'category'])
            ->map(fn (Package $package): array => [
                'id' => $package->id,
                'name' => $package->name,
                'category' => $package->categoryLabel(),
            ])
            ->all();
    }

    #[Computed]
    public function participants(): LengthAwarePaginator
    {
        $query = Participant::query()->with('package');

        if ($this->search !== '') {
            $search = trim($this->search);
            $query->where(function (Builder $inner) use ($search): void {
                $inner->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('nik', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%')
                    ->orWhere('target_agency', 'like', '%'.$search.'%')
                    ->orWhere('target_position', 'like', '%'.$search.'%');
            });
        }

        if ($this->filterTier !== 'all') {
            if ($this->filterTier === 'suspended') {
                $query->where('status', 'suspended');
            } else {
                $query->where('tier', $this->filterTier);
            }
        }

        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        $query = match ($this->sortBy) {
            'score_desc' => $query->orderByRaw('(twk_score + tiu_score + tkp_score) desc'),
            'score_asc' => $query->orderByRaw('(twk_score + tiu_score + tkp_score) asc'),
            'name' => $query->orderBy('name'),
            default => $query->orderByDesc('created_at'),
        };

        return $query->paginate($this->perPage, ['*'], 'page', $this->page);
    }

    public function openCreateModal(): void
    {
        $this->resetParticipantForm();
        $this->editingParticipantId = null;
        $this->initialParticipantForm = $this->participantForm;
        $this->showParticipantModal = true;
        $this->resetValidation();
    }

    public function openEditModal(int $participantId): void
    {
        $participant = Participant::findOrFail($participantId);
        $this->editingParticipantId = $participant->id;
        $this->participantForm = [
            'nik' => $participant->nik ?? '',
            'name' => $participant->name,
            'email' => $participant->email,
            'phone' => $participant->phone ?? '',
            'package_id' => $participant->package_id,
            'tier' => $participant->tier,
            'active_until' => $participant->active_until?->format('Y-m-d') ?? '',
            'target_agency' => $participant->target_agency ?? '',
            'target_position' => $participant->target_position ?? '',
            'twk_score' => $participant->twk_score,
            'tiu_score' => $participant->tiu_score,
            'tkp_score' => $participant->tkp_score,
            'tryout_count' => $participant->tryout_count,
            'status' => $participant->status,
        ];
        $this->initialParticipantForm = $this->participantForm;
        $this->showParticipantModal = true;
        $this->resetValidation();
    }

    public function requestCloseParticipantModal(bool $isDirty = false): void
    {
        if ($isDirty || $this->isParticipantFormDirty()) {
            $this->showDiscardConfirm = true;

            return;
        }

        $this->closeParticipantModal();
    }

    public function isParticipantFormDirty(): bool
    {
        return $this->participantForm !== $this->initialParticipantForm;
    }

    public function closeParticipantModal(): void
    {
        $this->showParticipantModal = false;
        $this->showDiscardConfirm = false;
        $this->editingParticipantId = null;
        $this->resetParticipantForm();
        $this->resetValidation();
    }

    public function confirmDiscardParticipantForm(): void
    {
        $this->showDiscardConfirm = false;
        $this->closeParticipantModal();
    }

    public function cancelDiscardParticipantForm(): void
    {
        $this->showDiscardConfirm = false;
    }

    public function saveParticipant(): void
    {
        $validated = $this->validate($this->participantRules());
        $data = $this->normalizedParticipantData($validated['participantForm']);

        try {
            if ($this->editingParticipantId !== null) {
                Participant::findOrFail($this->editingParticipantId)->update($data);
                \Flux\Flux::toast('Peserta berhasil diperbarui.', variant: 'success');
            } else {
                Participant::create($data);
                \Flux\Flux::toast('Peserta berhasil dibuat.', variant: 'success');
            }
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal menyimpan peserta: '.$e->getMessage(), variant: 'danger');

            return;
        }

        $this->closeParticipantModal();
    }

    public function confirmDelete(int $participantId): void
    {
        $participant = Participant::findOrFail($participantId);
        $this->deleteTargetId = $participant->id;
        $this->deleteTargetName = $participant->name;
        $this->showDeleteConfirm = true;
    }

    public function closeDeleteConfirm(): void
    {
        $this->showDeleteConfirm = false;
        $this->deleteTargetId = null;
        $this->deleteTargetName = '';
    }

    public function deleteParticipant(): void
    {
        if ($this->deleteTargetId === null) {
            return;
        }

        try {
            Participant::findOrFail($this->deleteTargetId)->delete();
            \Flux\Flux::toast('Peserta berhasil dihapus.', variant: 'success');
            $this->closeDeleteConfirm();
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal menghapus peserta: '.$e->getMessage(), variant: 'danger');
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function participantRules(): array
    {
        $participantId = $this->editingParticipantId;

        return [
            'participantForm.nik' => ['nullable', 'string', 'max:30', Rule::unique('participants', 'nik')->ignore($participantId)],
            'participantForm.name' => ['required', 'string', 'max:255'],
            'participantForm.email' => ['required', 'email', 'max:255', Rule::unique('participants', 'email')->ignore($participantId)],
            'participantForm.phone' => ['nullable', 'string', 'max:30'],
            'participantForm.package_id' => ['nullable', 'integer', 'exists:packages,id'],
            'participantForm.tier' => ['required', Rule::in(array_keys(Participant::tiers()))],
            'participantForm.active_until' => ['nullable', 'date'],
            'participantForm.target_agency' => ['nullable', 'string', 'max:255'],
            'participantForm.target_position' => ['nullable', 'string', 'max:255'],
            'participantForm.twk_score' => ['required', 'integer', 'min:0', 'max:225'],
            'participantForm.tiu_score' => ['required', 'integer', 'min:0', 'max:175'],
            'participantForm.tkp_score' => ['required', 'integer', 'min:0', 'max:225'],
            'participantForm.tryout_count' => ['required', 'integer', 'min:0', 'max:9999'],
            'participantForm.status' => ['required', Rule::in(array_keys(Participant::statuses()))],
        ];
    }

    /**
     * @param  array<string, mixed>  $form
     * @return array<string, mixed>
     */
    protected function normalizedParticipantData(array $form): array
    {
        return [
            'nik' => $this->nullableString($form['nik'] ?? null),
            'name' => trim((string) $form['name']),
            'email' => trim((string) $form['email']),
            'phone' => $this->nullableString($form['phone'] ?? null),
            'package_id' => $this->nullableInt($form['package_id'] ?? null),
            'tier' => $form['tier'],
            'active_until' => $this->nullableString($form['active_until'] ?? null),
            'target_agency' => $this->nullableString($form['target_agency'] ?? null),
            'target_position' => $this->nullableString($form['target_position'] ?? null),
            'twk_score' => (int) ($form['twk_score'] ?? 0),
            'tiu_score' => (int) ($form['tiu_score'] ?? 0),
            'tkp_score' => (int) ($form['tkp_score'] ?? 0),
            'tryout_count' => (int) ($form['tryout_count'] ?? 0),
            'status' => $form['status'],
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

    protected function resetParticipantForm(): void
    {
        $this->participantForm = [
            'nik' => '',
            'name' => '',
            'email' => '',
            'phone' => '',
            'package_id' => null,
            'tier' => 'trial',
            'active_until' => '',
            'target_agency' => '',
            'target_position' => '',
            'twk_score' => 0,
            'tiu_score' => 0,
            'tkp_score' => 0,
            'tryout_count' => 0,
            'status' => 'active',
        ];
    }
}; ?>

<div class="space-y-5">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Manajemen Peserta &amp; Langganan</h1>
            <p class="mt-1 text-[12px] text-on-surface-variant">Kelola data peserta, aktivasi paket bimbingan belajar, dan histori skor tryout CAT.</p>
        </div>
        <div class="flex shrink-0 items-center gap-2.5 self-start sm:self-auto">
            <button wire:click="openCreateModal" class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-primary px-3.5 text-[13px] font-medium text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                <span class="material-symbols-outlined text-[18px] leading-none">person_add</span>
                <span>+ Tambah Anggota Manual</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
        <div class="flex flex-col justify-between overflow-hidden rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="block text-[12px] font-semibold tracking-wider text-on-surface-variant uppercase">Total Member Terdaftar</span>
                    <div class="mt-2 flex flex-wrap items-baseline gap-2">
                        <span class="text-[20px] leading-none font-bold tracking-tight text-on-surface tabular-nums">{{ number_format($this->stats['total'], 0, ',', '.') }}</span>
                        <span class="text-[12px] font-medium text-on-surface-variant">peserta</span>
                    </div>
                </div>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[20px] leading-none">badge</span>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between rounded-lg border border-border-subtle/60 bg-surface-subtle px-3 py-2 text-[12px]">
                <div class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-status-ragu"></span><span class="text-on-surface-variant">Gold: <strong class="font-semibold text-on-surface tabular-nums">{{ $this->stats['gold'] }}</strong></span></div>
                <div class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-on-surface-variant/50"></span><span class="text-on-surface-variant">Silver: <strong class="font-semibold text-on-surface tabular-nums">{{ $this->stats['silver'] }}</strong></span></div>
                <div class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-secondary"></span><span class="text-on-surface-variant">Bronze: <strong class="font-semibold text-on-surface tabular-nums">{{ $this->stats['bronze'] }}</strong></span></div>
            </div>
        </div>

        <div class="flex flex-col justify-between overflow-hidden rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="block text-[12px] font-semibold tracking-wider text-on-surface-variant uppercase">Kelulusan Passing Grade (SKD)</span>
                    <div class="mt-2 flex flex-wrap items-baseline gap-2">
                        <span class="text-[20px] leading-none font-bold tracking-tight text-primary tabular-nums">{{ $this->stats['passing_rate'] }}%</span>
                        <span class="text-[12px] font-medium text-on-surface-variant">dari {{ number_format($this->stats['tested'], 0, ',', '.') }} peserta test</span>
                    </div>
                </div>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[20px] leading-none">verified_user</span>
                </div>
            </div>
            <div class="mt-4 space-y-2">
                <div class="flex h-2 w-full overflow-hidden rounded-full bg-surface-subtle">
                    <div class="h-full bg-primary" style="width: {{ $this->stats['passing_rate'] }}%"></div>
                </div>
                <div class="flex items-center justify-between text-[11px] font-medium text-on-surface-variant">
                    <span>Lolos PG: {{ $this->stats['passing'] }}</span>
                    <span>Belum Lolos: {{ max(0, $this->stats['tested'] - $this->stats['passing']) }}</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-between overflow-hidden rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/40">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="block text-[12px] font-semibold tracking-wider text-on-surface-variant uppercase">Status Peserta</span>
                    <div class="mt-2 flex flex-wrap items-baseline gap-2">
                        <span class="text-[20px] leading-none font-bold tracking-tight text-on-surface tabular-nums">{{ number_format($this->stats['active'], 0, ',', '.') }}</span>
                        <span class="text-[12px] font-medium text-pass-green">Aktif</span>
                    </div>
                </div>
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <span class="material-symbols-outlined text-[20px] leading-none">group</span>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between rounded-lg border border-border-subtle/60 bg-surface-subtle px-3 py-2 text-[12px]">
                <span class="text-on-surface-variant">Ditangguhkan: <strong class="font-semibold text-fail-red tabular-nums">{{ $this->stats['suspended'] }}</strong></span>
                <span class="text-on-surface-variant">Trial: <strong class="font-semibold text-on-surface tabular-nums">{{ $this->stats['trial'] }}</strong></span>
            </div>
        </div>
    </div>

    <div class="flex flex-col overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm">
        <div class="space-y-4 border-b border-border-subtle p-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex gap-1 overflow-x-auto rounded-lg bg-surface-subtle p-1">
                    @foreach ([
                        'all' => 'Semua Peserta',
                        'gold' => 'Paket Gold',
                        'silver' => 'Paket Silver',
                        'trial' => 'Trial / Free',
                        'suspended' => 'Ditangguhkan',
                    ] as $key => $label)
                        <button wire:click="setTier('{{ $key }}')" @class([
                            'rounded-md px-3 py-1.5 text-[13px] whitespace-nowrap transition-all',
                            'bg-white font-bold text-primary shadow-sm' => $filterTier === $key,
                            'font-medium text-on-surface-variant hover:bg-white/60 hover:text-on-surface' => $filterTier !== $key,
                        ]) type="button">
                            {{ $label }} <span @class(['ml-1 rounded-full px-1.5 py-0.5 text-[11px]', 'bg-surface-subtle font-bold text-primary' => $filterTier === $key, 'bg-surface-subtle' => $filterTier !== $key])>{{ $this->tierCounts[$key] ?? 0 }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 items-center gap-3 md:grid-cols-12">
                <div class="relative md:col-span-6">
                    <span class="material-symbols-outlined absolute top-1/2 left-3 -translate-y-1/2 text-[18px] text-on-surface-variant/70">search</span>
                    <input wire:model.live.debounce.300ms="search" class="h-9 w-full rounded-lg border border-border-subtle bg-surface pr-4 pl-9 text-[13px] text-on-surface transition-all placeholder:text-on-surface-variant/60 focus:border-primary focus:bg-white focus:ring-1 focus:ring-primary focus:outline-none" placeholder="Cari nama, NIK, email, WhatsApp, atau instansi target..." type="text">
                </div>
                <div class="relative md:col-span-3">
                    <select wire:model.live="filterStatus" class="h-9 w-full cursor-pointer appearance-none rounded-lg border border-border-subtle bg-white pr-8 pl-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="all">Semua Status</option>
                        @foreach (\App\Models\Participant::statuses() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined pointer-events-none absolute top-1/2 right-2.5 -translate-y-1/2 text-[18px] text-on-surface-variant">expand_more</span>
                </div>
                <div class="relative md:col-span-3">
                    <select wire:model.live="sortBy" class="h-9 w-full cursor-pointer appearance-none rounded-lg border border-border-subtle bg-white pr-8 pl-3 text-[12px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="newest">Terbaru Mendaftar</option>
                        <option value="score_desc">Skor SKD Tertinggi</option>
                        <option value="score_asc">Skor Terendah (Perlu Bimbingan)</option>
                        <option value="name">Nama A-Z</option>
                    </select>
                    <span class="material-symbols-outlined pointer-events-none absolute top-1/2 right-2.5 -translate-y-1/2 text-[18px] text-on-surface-variant">sort</span>
                </div>
            </div>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full text-left text-[13px]">
                <thead class="border-b border-border-subtle bg-surface-subtle select-none">
                    <tr class="text-[11px] tracking-wider text-on-surface-variant uppercase">
                        <th class="px-4 py-3.5 font-bold">Peserta CPNS</th>
                        <th class="px-4 py-3.5 font-bold">Paket &amp; Masa Aktif</th>
                        <th class="px-4 py-3.5 font-bold">Target Instansi &amp; Formasi</th>
                        <th class="px-4 py-3.5 font-bold">Rata-rata Skor SKD</th>
                        <th class="px-4 py-3.5 text-center font-bold">Tryout</th>
                        <th class="px-4 py-3.5 font-bold">Status</th>
                        <th class="px-4 py-3.5 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle/70">
                    @forelse ($this->participants as $participant)
                        @php
                            $total = $participant->totalScore();
                            $passing = $participant->isPassingGrade();
                        @endphp
                        <tr class="group transition-colors hover:bg-surface-subtle/70" wire:key="participant-{{ $participant->id }}">
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-[13px] font-bold text-primary">{{ $participant->initials() }}</div>
                                    <div class="min-w-0">
                                        <p class="truncate text-[14px] font-semibold text-on-surface">{{ $participant->name }}</p>
                                        <p class="truncate text-[12px] text-on-surface-variant tabular-nums">{{ $participant->phone ?: '-' }} · {{ $participant->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex flex-col">
                                    <span class="inline-flex items-center gap-1.5 font-semibold text-on-surface">
                                        <span class="material-symbols-outlined text-[16px] text-status-ragu">workspace_premium</span>
                                        {{ $participant->package?->name ?? $participant->tierLabel() }}
                                    </span>
                                    <span class="text-[12px] text-on-surface-variant">
                                        {{ $participant->package ? $participant->package->categoryLabel().' · '.$participant->tierLabel() : $participant->tierLabel() }}
                                    </span>
                                    <span class="text-[12px] text-on-surface-variant tabular-nums">{{ $participant->active_until ? 'Aktif s.d '.$participant->active_until->translatedFormat('d M Y') : 'Masa aktif belum diatur' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex flex-col">
                                    <span class="font-medium text-on-surface">{{ $participant->target_agency ?: '-' }}</span>
                                    <span class="text-[12px] text-on-surface-variant">{{ $participant->target_position ?: '-' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="flex flex-col">
                                        <span class="text-[16px] font-bold tabular-nums {{ $passing ? 'text-primary' : 'text-on-surface' }}">{{ $total }}</span>
                                        <span class="text-[10px] text-on-surface-variant tabular-nums">TWK {{ $participant->twk_score }} · TIU {{ $participant->tiu_score }} · TKP {{ $participant->tkp_score }}</span>
                                    </div>
                                    @if ($passing)
                                        <span class="inline-flex items-center gap-0.5 rounded-full border border-pass-green/20 bg-primary-light px-2 py-0.5 text-[11px] font-bold text-primary">Lolos PG</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="rounded bg-surface-subtle px-2 py-1 text-[12px] font-semibold text-on-surface tabular-nums">{{ $participant->tryout_count }}x</span>
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($participant->status === 'active')
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-1 text-[11px] font-semibold text-pass-green"><span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span> Aktif</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-fail-red/20 bg-fail-red/10 px-2.5 py-1 text-[11px] font-semibold text-fail-red"><span class="h-1.5 w-1.5 rounded-full bg-fail-red"></span> Ditangguhkan</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <button wire:click="openEditModal({{ $participant->id }})" class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Edit Peserta" type="button">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </button>
                                    @php $impersonateUser = \App\Models\User::query()->where('email', $participant->email)->first(); @endphp
                                    @if ($impersonateUser !== null && auth()->user()?->can('roles.manage'))
                                        <form method="POST" action="{{ route('impersonate.start', $impersonateUser) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-amber-100 hover:text-amber-700" title="Mode Incognito (lihat sebagai user)" type="button">
                                                <span class="material-symbols-outlined text-[18px]">visibility</span>
                                            </button>
                                        </form>
                                    @endif
                                    <button wire:click="confirmDelete({{ $participant->id }})" class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-fail-red/10 hover:text-fail-red" title="Hapus Peserta" type="button">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-[13px] text-on-surface-variant">Belum ada peserta yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($this->participants->hasPages())
            <div class="flex items-center justify-between border-t border-border-subtle bg-surface-subtle/70 px-4 py-3.5 text-[13px] text-on-surface-variant">
                <span>Menampilkan {{ $this->participants->firstItem() }}-{{ $this->participants->lastItem() }} dari {{ $this->participants->total() }} data peserta</span>
                <div class="flex items-center gap-2">
                    <button wire:click="previousPage" @disabled($this->participants->onFirstPage()) class="rounded-lg border border-border-subtle bg-white px-3 py-1.5 disabled:opacity-40" type="button">Sebelumnya</button>
                    <button wire:click="nextPage" @disabled(! $this->participants->hasMorePages()) class="rounded-lg border border-border-subtle bg-white px-3 py-1.5 disabled:opacity-40" type="button">Berikutnya</button>
                </div>
            </div>
        @endif
    </div>

    @if ($showParticipantModal)
        <div
            x-data="{ dirty: @js($errors->isNotEmpty() || $this->isParticipantFormDirty()) }"
            @input.capture="dirty = true"
            @change.capture="dirty = true"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
            @click.self="dirty ? $wire.requestCloseParticipantModal(true) : $wire.closeParticipantModal()"
        >
            <div class="modal-bounce max-h-[90vh] w-full max-w-4xl overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">
                <div class="mb-5 flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-[18px] font-bold text-on-surface">{{ $editingParticipantId ? 'Edit Peserta' : 'Tambah Anggota Manual' }}</h2>
                        <p class="text-[13px] text-on-surface-variant">Data peserta disimpan ke tabel <code>participants</code>.</p>
                    </div>
                    <button @click="dirty ? $wire.requestCloseParticipantModal(true) : $wire.closeParticipantModal()" class="rounded-lg p-1 text-on-surface-variant hover:bg-surface" type="button"><span class="material-symbols-outlined">close</span></button>
                </div>

                <form wire:submit="saveParticipant" class="space-y-5">
                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="block text-[12px] font-semibold text-on-surface">Nama Lengkap
                            <input wire:model="participantForm.name" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text">
                            @error('participantForm.name') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">NIK
                            <input wire:model="participantForm.nik" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text">
                            @error('participantForm.nik') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="block text-[12px] font-semibold text-on-surface">Email
                            <input wire:model="participantForm.email" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="email">
                            @error('participantForm.email') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">No. WhatsApp
                            <input wire:model="participantForm.phone" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text">
                            @error('participantForm.phone') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                    </div>

                    <div class="grid gap-4 md:grid-cols-3">
                        <label class="block text-[12px] font-semibold text-on-surface">Paket
                            <select wire:model="participantForm.package_id" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface">
                                <option value="">Tanpa paket</option>
                                @foreach ($this->packageOptions as $option)
                                    <option value="{{ $option['id'] }}">{{ $option['name'] }}</option>
                                @endforeach
                            </select>
                            @error('participantForm.package_id') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Tier
                            <select wire:model="participantForm.tier" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface">
                                @foreach (\App\Models\Participant::tiers() as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Aktif Sampai
                            <input wire:model="participantForm.active_until" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="date">
                        </label>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="block text-[12px] font-semibold text-on-surface">Target Instansi
                            <input wire:model="participantForm.target_agency" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text">
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Target Formasi
                            <input wire:model="participantForm.target_position" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text">
                        </label>
                    </div>

                    <div class="grid gap-4 md:grid-cols-4">
                        <label class="block text-[12px] font-semibold text-on-surface">Skor TWK
                            <input wire:model="participantForm.twk_score" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="number" min="0" max="225">
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Skor TIU
                            <input wire:model="participantForm.tiu_score" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="number" min="0" max="175">
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Skor TKP
                            <input wire:model="participantForm.tkp_score" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="number" min="0" max="225">
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Jumlah Tryout
                            <input wire:model="participantForm.tryout_count" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="number" min="0">
                        </label>
                    </div>

                    <label class="block max-w-xs text-[12px] font-semibold text-on-surface">Status
                        <select wire:model="participantForm.status" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface">
                            @foreach (\App\Models\Participant::statuses() as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>

                    <div class="flex justify-end gap-2 border-t border-border-subtle pt-4">
                        <button @click="dirty ? $wire.requestCloseParticipantModal(true) : $wire.closeParticipantModal()" type="button" class="rounded-lg border border-border-subtle px-4 py-2 text-[13px] font-medium text-on-surface">Batal</button>
                        <button type="submit" class="rounded-lg bg-primary px-4 py-2 text-[13px] font-medium text-white hover:bg-primary-dark">Simpan Peserta</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($showDiscardConfirm)
        <div class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4" @click.self="$wire.cancelDiscardParticipantForm()">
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
                    <button wire:click="confirmDiscardParticipantForm" type="button" class="rounded-lg border border-border-subtle px-4 py-2 text-[13px] font-medium text-on-surface hover:bg-surface">Keluar, buang isian</button>
                    <button wire:click="cancelDiscardParticipantForm" type="button" class="rounded-lg bg-primary px-4 py-2 text-[13px] font-medium text-white hover:bg-primary-dark">Lanjut mengisi</button>
                </div>
            </div>
        </div>
    @endif

    @if ($showDeleteConfirm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" wire:click.self="closeDeleteConfirm">
            <div class="modal-bounce w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h2 class="text-[18px] font-bold text-on-surface">Hapus Peserta</h2>
                <p class="mt-2 text-[13px] text-on-surface-variant">Peserta <strong class="text-on-surface">{{ $deleteTargetName }}</strong> akan dihapus permanen.</p>
                <div class="mt-5 flex justify-end gap-2">
                    <button wire:click="closeDeleteConfirm" type="button" class="rounded-lg border border-border-subtle px-4 py-2 text-[13px] font-medium">Batal</button>
                    <button wire:click="deleteParticipant" type="button" class="rounded-lg bg-danger px-4 py-2 text-[13px] font-medium text-white hover:bg-danger/90">Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>
