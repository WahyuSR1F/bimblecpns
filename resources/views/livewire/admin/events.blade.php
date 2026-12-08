<?php

use App\Models\Event;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component
{
    public string $search = '';

    public string $filterStatus = 'all';

    public string $filterCategory = 'all';

    public string $filterAccess = 'all';

    public string $sortBy = 'schedule';

    public int $perPage = 6;

    public int $page = 1;

    public bool $showEventModal = false;

    public bool $showDeleteConfirm = false;

    public bool $showDiscardConfirm = false;

    public ?int $editingEventId = null;

    public ?int $deleteTargetId = null;

    public string $deleteTargetTitle = '';

    /**
     * @var array<string, mixed>
     */
    public array $initialEventForm = [];

    /**
     * @var array<string, mixed>
     */
    public array $eventForm = [];

    public function mount(): void
    {
        $this->resetEventForm();
    }

    public function updatedSearch(): void
    {
        $this->page = 1;
    }

    public function updatedFilterStatus(): void
    {
        $this->page = 1;
    }

    public function updatedFilterCategory(): void
    {
        $this->page = 1;
    }

    public function updatedFilterAccess(): void
    {
        $this->page = 1;
    }

    public function updatedSortBy(): void
    {
        $this->page = 1;
    }

    public function setStatus(string $status): void
    {
        $this->filterStatus = $status;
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
        $total = Event::query()->count();
        $live = Event::query()->where('status', 'live')->count();
        $upcoming = Event::query()->where('status', 'upcoming')->count();
        $finished = Event::query()->where('status', 'finished')->count();
        $participants = (int) Event::query()->sum('participants_count');
        $quota = (int) Event::query()->sum('quota');
        $liveEvent = Event::query()->where('status', 'live')->orderByDesc('starts_at')->first();

        return [
            'total' => $total,
            'live' => $live,
            'upcoming' => $upcoming,
            'finished' => $finished,
            'participants' => $participants,
            'quota' => $quota,
            'quota_percentage' => $quota > 0 ? round(min(100, ($participants / $quota) * 100), 1) : 0.0,
            'live_event' => $liveEvent,
            'average_highest_score' => round((float) Event::query()->avg('highest_score'), 1),
        ];
    }

    #[Computed]
    public function statusCounts(): array
    {
        $counts = Event::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'all' => (int) Event::query()->count(),
            'live' => (int) ($counts['live'] ?? 0),
            'upcoming' => (int) ($counts['upcoming'] ?? 0),
            'finished' => (int) ($counts['finished'] ?? 0),
        ];
    }

    #[Computed]
    public function events(): LengthAwarePaginator
    {
        $query = Event::query();

        if ($this->search !== '') {
            $search = trim($this->search);
            $query->where(function (Builder $inner) use ($search): void {
                $inner->where('title', 'like', '%'.$search.'%')
                    ->orWhere('batch', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%')
                    ->orWhere('prize', 'like', '%'.$search.'%');
            });
        }

        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterCategory !== 'all') {
            $query->where('category', $this->filterCategory);
        }

        if ($this->filterAccess !== 'all') {
            $query->where('access', $this->filterAccess);
        }

        $query = match ($this->sortBy) {
            'participants' => $query->orderByDesc('participants_count'),
            'title' => $query->orderBy('title'),
            'newest' => $query->orderByDesc('created_at'),
            default => $query->orderByRaw("CASE status WHEN 'live' THEN 0 WHEN 'upcoming' THEN 1 WHEN 'draft' THEN 2 ELSE 3 END")
                ->orderByRaw('COALESCE(starts_at, created_at) desc'),
        };

        return $query->paginate($this->perPage, ['*'], 'page', $this->page);
    }

    public function openCreateModal(): void
    {
        $this->resetEventForm();
        $this->editingEventId = null;
        $this->initialEventForm = $this->eventForm;
        $this->showEventModal = true;
        $this->resetValidation();
    }

    public function openEditModal(int $eventId): void
    {
        $event = Event::findOrFail($eventId);
        $this->editingEventId = $event->id;
        $this->eventForm = [
            'title' => $event->title,
            'batch' => $event->batch ?? '',
            'category' => $event->category,
            'access' => $event->access,
            'status' => $event->status,
            'description' => $event->description ?? '',
            'prize' => $event->prize ?? '',
            'starts_at' => $event->starts_at?->format('Y-m-d\TH:i') ?? '',
            'ends_at' => $event->ends_at?->format('Y-m-d\TH:i') ?? '',
            'registration_deadline' => $event->registration_deadline?->format('Y-m-d') ?? '',
            'quota' => $event->quota,
            'participants_count' => $event->participants_count,
            'highest_score' => $event->highest_score,
            'question_count' => $event->question_count,
            'duration_minutes' => $event->duration_minutes,
            'auto_proctoring' => $event->auto_proctoring,
        ];
        $this->initialEventForm = $this->eventForm;
        $this->showEventModal = true;
        $this->resetValidation();
    }

    public function requestCloseEventModal(bool $isDirty = false): void
    {
        if ($isDirty || $this->isEventFormDirty()) {
            $this->showDiscardConfirm = true;

            return;
        }

        $this->closeEventModal();
    }

    public function isEventFormDirty(): bool
    {
        return $this->eventForm !== $this->initialEventForm;
    }

    public function closeEventModal(): void
    {
        $this->showEventModal = false;
        $this->showDiscardConfirm = false;
        $this->editingEventId = null;
        $this->resetEventForm();
        $this->resetValidation();
    }

    public function confirmDiscardEventForm(): void
    {
        $this->showDiscardConfirm = false;
        $this->closeEventModal();
    }

    public function cancelDiscardEventForm(): void
    {
        $this->showDiscardConfirm = false;
    }

    public function saveEvent(): void
    {
        $validated = $this->validate($this->eventRules());
        $data = $this->normalizedEventData($validated['eventForm']);
        $data['slug'] = Event::generateSlug($data['title'], $this->editingEventId);

        try {
            if ($this->editingEventId !== null) {
                Event::findOrFail($this->editingEventId)->update($data);
                \Flux\Flux::toast('Event berhasil diperbarui.', variant: 'success');
            } else {
                Event::create($data);
                \Flux\Flux::toast('Event berhasil dibuat.', variant: 'success');
            }
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal menyimpan event: '.$e->getMessage(), variant: 'danger');

            return;
        }

        $this->closeEventModal();
    }

    public function confirmDelete(int $eventId): void
    {
        $event = Event::findOrFail($eventId);
        $this->deleteTargetId = $event->id;
        $this->deleteTargetTitle = $event->title;
        $this->showDeleteConfirm = true;
    }

    public function closeDeleteConfirm(): void
    {
        $this->showDeleteConfirm = false;
        $this->deleteTargetId = null;
        $this->deleteTargetTitle = '';
    }

    public function deleteEvent(): void
    {
        if ($this->deleteTargetId === null) {
            return;
        }

        try {
            Event::findOrFail($this->deleteTargetId)->delete();
            \Flux\Flux::toast('Event berhasil dihapus.', variant: 'success');
            $this->closeDeleteConfirm();
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal menghapus event: '.$e->getMessage(), variant: 'danger');
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function eventRules(): array
    {
        return [
            'eventForm.title' => ['required', 'string', 'max:255'],
            'eventForm.batch' => ['nullable', 'string', 'max:50'],
            'eventForm.category' => ['required', Rule::in(array_keys(Event::categories()))],
            'eventForm.access' => ['required', Rule::in(array_keys(Event::accesses()))],
            'eventForm.status' => ['required', Rule::in(array_keys(Event::statuses()))],
            'eventForm.description' => ['nullable', 'string', 'max:2000'],
            'eventForm.prize' => ['nullable', 'string', 'max:255'],
            'eventForm.starts_at' => ['nullable', 'date'],
            'eventForm.ends_at' => ['nullable', 'date'],
            'eventForm.registration_deadline' => ['nullable', 'date'],
            'eventForm.quota' => ['required', 'integer', 'min:0', 'max:1000000'],
            'eventForm.participants_count' => ['required', 'integer', 'min:0', 'max:1000000'],
            'eventForm.highest_score' => ['required', 'integer', 'min:0', 'max:550'],
            'eventForm.question_count' => ['required', 'integer', 'min:1', 'max:500'],
            'eventForm.duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'eventForm.auto_proctoring' => ['boolean'],
        ];
    }

    /**
     * @param  array<string, mixed>  $form
     * @return array<string, mixed>
     */
    protected function normalizedEventData(array $form): array
    {
        return [
            'title' => trim((string) $form['title']),
            'batch' => $this->nullableString($form['batch'] ?? null),
            'category' => $form['category'],
            'access' => $form['access'],
            'status' => $form['status'],
            'description' => $this->nullableString($form['description'] ?? null),
            'prize' => $this->nullableString($form['prize'] ?? null),
            'starts_at' => $this->nullableString($form['starts_at'] ?? null),
            'ends_at' => $this->nullableString($form['ends_at'] ?? null),
            'registration_deadline' => $this->nullableString($form['registration_deadline'] ?? null),
            'quota' => (int) ($form['quota'] ?? 0),
            'participants_count' => (int) ($form['participants_count'] ?? 0),
            'highest_score' => (int) ($form['highest_score'] ?? 0),
            'question_count' => (int) ($form['question_count'] ?? 0),
            'duration_minutes' => (int) ($form['duration_minutes'] ?? 0),
            'auto_proctoring' => (bool) ($form['auto_proctoring'] ?? false),
        ];
    }

    protected function nullableString(mixed $value): ?string
    {
        $string = trim((string) ($value ?? ''));

        return $string === '' ? null : $string;
    }

    protected function resetEventForm(): void
    {
        $this->eventForm = [
            'title' => '',
            'batch' => '',
            'category' => 'skd_cpns',
            'access' => 'free',
            'status' => 'upcoming',
            'description' => '',
            'prize' => '',
            'starts_at' => '',
            'ends_at' => '',
            'registration_deadline' => '',
            'quota' => 1000,
            'participants_count' => 0,
            'highest_score' => 0,
            'question_count' => 110,
            'duration_minutes' => 100,
            'auto_proctoring' => true,
        ];
    }
}; ?>

<div class="space-y-5">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Manajemen Event &amp; Challenge Akbar</h1>
            <p class="mt-1 max-w-3xl text-[13px] leading-relaxed text-on-surface-variant">Kelola jadwal tryout serentak nasional, kuota peserta, dan status pelaksanaan event.</p>
        </div>
        <button wire:click="openCreateModal" class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-lg bg-primary px-4 py-2 text-[13px] font-bold text-white shadow-sm transition-colors hover:bg-primary-dark sm:self-auto" type="button">
            <span class="material-symbols-outlined text-[18px] leading-none">add</span>
            <span>Buat Event Baru</span>
        </button>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Event Aktif</span>
                <span class="inline-flex items-center gap-1 rounded-full border border-pass-green/20 bg-pass-green/10 px-2 py-0.5 text-[11px] font-bold text-pass-green">
                    <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span>Live
                </span>
            </div>
            <div>
                <div class="text-[28px] leading-tight font-extrabold tracking-tight text-primary">{{ $this->stats['live'] }} Event</div>
                <p class="mt-0.5 truncate text-[12px] font-medium text-on-surface-variant">{{ $this->stats['live_event']?->title ?? 'Belum ada event berjalan' }}</p>
            </div>
            <div class="flex items-center justify-between border-t border-border-subtle/60 pt-2 text-[12px]">
                <span class="text-on-surface-variant"><strong class="font-bold text-on-surface tabular-nums">{{ number_format($this->stats['participants'], 0, ',', '.') }}</strong> peserta</span>
                <span class="font-bold text-primary tabular-nums">{{ $this->stats['quota_percentage'] }}%</span>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Total Event</span>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-surface-subtle text-primary">
                    <span class="material-symbols-outlined text-[18px] leading-none">event</span>
                </div>
            </div>
            <div>
                <div class="text-[28px] leading-tight font-extrabold tracking-tight text-on-surface tabular-nums">{{ number_format($this->stats['total'], 0, ',', '.') }}</div>
                <p class="mt-0.5 text-[12px] text-on-surface-variant">Akan datang: {{ $this->stats['upcoming'] }} • Selesai: {{ $this->stats['finished'] }}</p>
            </div>
            <div class="flex items-center gap-1.5 border-t border-border-subtle/60 pt-2 text-[12px] text-on-surface-variant">
                <span class="material-symbols-outlined text-[15px] leading-none text-primary">groups</span>
                <span><strong class="font-bold text-on-surface tabular-nums">{{ number_format($this->stats['participants'], 0, ',', '.') }}</strong> total peserta event</span>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Rerata Skor Tertinggi</span>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-surface-subtle text-tiu-blue">
                    <span class="material-symbols-outlined text-[18px] leading-none">analytics</span>
                </div>
            </div>
            <div>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-[28px] leading-tight font-extrabold tracking-tight text-on-surface tabular-nums">{{ $this->stats['average_highest_score'] }}</span>
                    <span class="text-[13px] font-bold text-on-surface-variant/70">/ 550</span>
                </div>
                <p class="mt-0.5 text-[12px] text-on-surface-variant">Skor tertinggi antar event</p>
            </div>
            <div class="flex items-center justify-between border-t border-border-subtle/60 pt-2 text-[12px]">
                <span class="text-on-surface-variant">Passing Grade</span>
                <span class="font-bold text-on-surface">311</span>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Kapasitas Terisi</span>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg border border-tiu-blue/20 bg-tiu-blue/10 text-tiu-blue">
                    <span class="material-symbols-outlined text-[18px] leading-none">pie_chart</span>
                </div>
            </div>
            <div>
                <div class="text-[28px] leading-tight font-extrabold tracking-tight text-on-surface tabular-nums">{{ $this->stats['quota_percentage'] }}%</div>
                <p class="mt-0.5 text-[12px] text-on-surface-variant tabular-nums">{{ number_format($this->stats['participants'], 0, ',', '.') }} / {{ number_format($this->stats['quota'], 0, ',', '.') }} kuota</p>
            </div>
            <div class="h-2 w-full overflow-hidden rounded-full border border-border-subtle/60 bg-surface-subtle">
                <div class="h-full rounded-full bg-primary" style="width: {{ $this->stats['quota_percentage'] }}%"></div>
            </div>
        </div>
    </div>

    <div class="flex flex-col overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm">
        <div class="space-y-4 border-b border-border-subtle p-4">
            <div class="flex items-center gap-1 overflow-x-auto border-b border-border-subtle pb-2">
                @foreach (['all' => 'Semua Event', 'live' => 'Sedang Berlangsung', 'upcoming' => 'Akan Datang', 'finished' => 'Selesai & Arsip'] as $key => $label)
                    <button wire:click="setStatus('{{ $key }}')" @class([
                        'shrink-0 rounded-lg px-3.5 py-1.5 text-[13px] transition-colors',
                        'bg-primary font-bold text-white shadow-sm' => $filterStatus === $key,
                        'font-medium text-on-surface-variant hover:bg-surface' => $filterStatus !== $key,
                    ]) type="button">
                        {{ $label }} ({{ $this->statusCounts[$key] ?? 0 }})
                    </button>
                @endforeach
            </div>

            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 md:grid-cols-12">
                <div class="relative md:col-span-5">
                    <span class="material-symbols-outlined absolute top-1/2 left-3 -translate-y-1/2 text-[17px] leading-none text-on-surface-variant/70">search</span>
                    <input wire:model.live.debounce.300ms="search" class="h-9 w-full rounded-lg border border-border-subtle bg-surface pr-3 pl-9 text-[13px] text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/20 focus:outline-none" placeholder="Cari judul event, batch, hadiah..." type="text">
                </div>
                <div class="md:col-span-3">
                    <select wire:model.live="filterCategory" class="h-9 w-full cursor-pointer rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="all">Semua Kategori</option>
                        @foreach (\App\Models\Event::categories() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <select wire:model.live="filterAccess" class="h-9 w-full cursor-pointer rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="all">Semua Akses</option>
                        @foreach (\App\Models\Event::accesses() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <select wire:model.live="sortBy" class="h-9 w-full cursor-pointer rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="schedule">Urutkan: Jadwal</option>
                        <option value="participants">Peserta Terbanyak</option>
                        <option value="title">Judul A-Z</option>
                        <option value="newest">Terbaru Dibuat</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="space-y-3 p-4">
            @forelse ($this->events as $event)
                <div class="space-y-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/30" wire:key="event-{{ $event->id }}">
                    <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($event->status === 'live')
                                <span class="flex items-center gap-1.5 rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-0.5 text-[11px] font-bold text-pass-green">
                                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-pass-green"></span>Sedang Berlangsung
                                </span>
                            @elseif ($event->status === 'upcoming')
                                <span class="flex items-center gap-1.5 rounded-full border border-tiu-blue/20 bg-tiu-blue/10 px-2.5 py-0.5 text-[11px] font-bold text-tiu-blue">
                                    <span class="material-symbols-outlined text-[14px] leading-none">schedule</span>Akan Datang
                                </span>
                            @elseif ($event->status === 'finished')
                                <span class="flex items-center gap-1.5 rounded-full border border-border-subtle bg-surface-subtle px-2.5 py-0.5 text-[11px] font-bold text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[14px] leading-none text-pass-green">check_circle</span>Selesai &amp; Diarsipkan
                                </span>
                            @else
                                <span class="flex items-center gap-1.5 rounded-full border border-border-subtle bg-surface-subtle px-2.5 py-0.5 text-[11px] font-bold text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[14px] leading-none">edit_note</span>Draft
                                </span>
                            @endif
                            <span class="rounded bg-surface-subtle px-2 py-0.5 text-[11px] font-semibold text-on-surface">{{ $event->categoryLabel() }}</span>
                            <span class="rounded bg-surface-subtle px-2 py-0.5 text-[11px] text-on-surface-variant">{{ $event->accessLabel() }}</span>
                            @if ($event->batch)
                                <span class="rounded bg-surface-subtle px-2 py-0.5 text-[11px] text-on-surface-variant">{{ $event->batch }}</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-1 text-[12px] font-medium text-on-surface-variant/70">
                            <span class="material-symbols-outlined text-[15px] leading-none">calendar_today</span>
                            <span>{{ $event->scheduleLabel() }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col justify-between gap-3 md:flex-row md:items-start">
                        <div class="space-y-1">
                            <h3 class="text-[16px] font-bold text-on-surface">{{ $event->title }}</h3>
                            <p class="text-[13px] text-on-surface-variant">{{ $event->description ?: 'Belum ada deskripsi event.' }}</p>
                        </div>
                        <div class="shrink-0 text-left md:text-right">
                            <span class="block text-[11px] font-medium text-on-surface-variant/70">Hadiah / Apresiasi:</span>
                            <span class="text-[14px] font-bold text-status-ragu">{{ $event->prize ?: '-' }}</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-border-subtle/60 bg-surface p-3 text-[12px] text-on-surface">
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none text-primary">group</span>
                            <span>Peserta: <strong class="font-bold text-on-surface tabular-nums">{{ number_format($event->participants_count, 0, ',', '.') }}</strong> / {{ number_format($event->quota, 0, ',', '.') }} Kuota</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none text-tiu-blue">military_tech</span>
                            <span>Skor Tertinggi: <strong class="font-bold text-on-surface tabular-nums">{{ $event->highest_score }}</strong> / 550</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none {{ $event->auto_proctoring ? 'text-pass-green' : 'text-on-surface-variant' }}">verified_user</span>
                            <span>Auto-Proctoring: <strong class="font-bold {{ $event->auto_proctoring ? 'text-pass-green' : 'text-on-surface-variant' }}">{{ $event->auto_proctoring ? 'Aktif' : 'Nonaktif' }}</strong></span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] leading-none text-on-surface-variant">description</span>
                            <span>{{ $event->question_count }} butir • {{ $event->duration_minutes }} menit</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-border-subtle/60 pt-2">
                        <span class="text-[12px] text-on-surface-variant">
                            Terisi: <strong class="font-bold text-on-surface tabular-nums">{{ $event->quotaPercentage() }}%</strong>
                            @if ($event->registration_deadline)
                                • Pendaftaran s.d. {{ $event->registration_deadline->translatedFormat('d M Y') }}
                            @endif
                        </span>
                        <div class="flex items-center gap-2">
                            <button wire:click="confirmDelete({{ $event->id }})" class="flex items-center gap-1 rounded-lg border border-fail-red/20 bg-fail-red/10 px-3 py-1.5 text-[12px] font-semibold text-fail-red transition-colors hover:bg-fail-red/20" type="button">
                                <span class="material-symbols-outlined text-[15px] leading-none">delete</span>
                                <span>Hapus</span>
                            </button>
                            <button wire:click="openEditModal({{ $event->id }})" class="flex items-center gap-1 rounded-lg border border-border-subtle px-3 py-1.5 text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface" type="button">
                                <span class="material-symbols-outlined text-[15px] leading-none">edit</span>
                                <span>Edit Event</span>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-xl border border-dashed border-border-subtle bg-surface p-10 text-center text-[13px] text-on-surface-variant">
                    Belum ada event yang cocok dengan filter.
                </div>
            @endforelse
        </div>

        @if ($this->events->hasPages())
            <div class="flex items-center justify-between border-t border-border-subtle bg-surface-subtle/70 px-4 py-3.5 text-[13px] text-on-surface-variant">
                <span>Menampilkan {{ $this->events->firstItem() }}-{{ $this->events->lastItem() }} dari {{ $this->events->total() }} event</span>
                <div class="flex items-center gap-2">
                    <button wire:click="previousPage" @disabled($this->events->onFirstPage()) class="rounded-lg border border-border-subtle bg-white px-3 py-1.5 disabled:opacity-40" type="button">Sebelumnya</button>
                    <button wire:click="nextPage" @disabled(! $this->events->hasMorePages()) class="rounded-lg border border-border-subtle bg-white px-3 py-1.5 disabled:opacity-40" type="button">Berikutnya</button>
                </div>
            </div>
        @endif
    </div>

    @if ($showEventModal)
        <div
            x-data="{ dirty: @js($errors->isNotEmpty() || $this->isEventFormDirty()) }"
            @input.capture="dirty = true"
            @change.capture="dirty = true"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
            @click.self="dirty ? $wire.requestCloseEventModal(true) : $wire.closeEventModal()"
        >
            <div class="modal-bounce max-h-[90vh] w-full max-w-4xl overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">
                <div class="mb-5 flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-[18px] font-bold text-on-surface">{{ $editingEventId ? 'Edit Event' : 'Buat Event Baru' }}</h2>
                        <p class="text-[13px] text-on-surface-variant">Data event disimpan ke tabel <code>events</code>.</p>
                    </div>
                    <button @click="dirty ? $wire.requestCloseEventModal(true) : $wire.closeEventModal()" class="rounded-lg p-1 text-on-surface-variant hover:bg-surface" type="button"><span class="material-symbols-outlined">close</span></button>
                </div>

                <form wire:submit="saveEvent" class="space-y-5">
                    <div class="grid gap-4 md:grid-cols-3">
                        <label class="block text-[12px] font-semibold text-on-surface md:col-span-2">Judul Event
                            <input wire:model="eventForm.title" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" type="text">
                            @error('eventForm.title') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Batch
                            <input wire:model="eventForm.batch" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" placeholder="Vol. 5" type="text">
                            @error('eventForm.batch') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                    </div>

                    <div class="grid gap-4 md:grid-cols-3">
                        <label class="block text-[12px] font-semibold text-on-surface">Kategori
                            <select wire:model="eventForm.category" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface">
                                @foreach (\App\Models\Event::categories() as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Akses
                            <select wire:model="eventForm.access" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface">
                                @foreach (\App\Models\Event::accesses() as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Status
                            <select wire:model="eventForm.status" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface">
                                @foreach (\App\Models\Event::statuses() as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>

                    <label class="block text-[12px] font-semibold text-on-surface">Deskripsi
                        <textarea wire:model="eventForm.description" class="mt-1 w-full rounded-lg border border-border-subtle bg-white px-3 py-2 text-[13px] text-on-surface" rows="3"></textarea>
                        @error('eventForm.description') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                    </label>

                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="block text-[12px] font-semibold text-on-surface">Hadiah / Apresiasi
                            <input wire:model="eventForm.prize" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" type="text">
                            @error('eventForm.prize') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Pendaftaran Ditutup
                            <input wire:model="eventForm.registration_deadline" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" type="date">
                            @error('eventForm.registration_deadline') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="block text-[12px] font-semibold text-on-surface">Mulai
                            <input wire:model="eventForm.starts_at" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" type="datetime-local">
                            @error('eventForm.starts_at') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Selesai
                            <input wire:model="eventForm.ends_at" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" type="datetime-local">
                            @error('eventForm.ends_at') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                    </div>

                    <div class="grid gap-4 md:grid-cols-4">
                        <label class="block text-[12px] font-semibold text-on-surface">Kuota
                            <input wire:model="eventForm.quota" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" type="number" min="0">
                            @error('eventForm.quota') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Peserta
                            <input wire:model="eventForm.participants_count" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" type="number" min="0">
                            @error('eventForm.participants_count') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Skor Tertinggi
                            <input wire:model="eventForm.highest_score" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" type="number" min="0" max="550">
                            @error('eventForm.highest_score') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <div class="block text-[12px] font-semibold text-on-surface">Pengaturan
                            <label class="mt-2 flex items-center gap-2 text-[12px] font-medium text-on-surface">
                                <input wire:model="eventForm.auto_proctoring" class="h-4 w-4 rounded border-border-subtle accent-primary" type="checkbox">
                                Auto-Proctoring
                            </label>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="block text-[12px] font-semibold text-on-surface">Jumlah Soal
                            <input wire:model="eventForm.question_count" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" type="number" min="1" max="500">
                            @error('eventForm.question_count') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Durasi (menit)
                            <input wire:model="eventForm.duration_minutes" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" type="number" min="1" max="600">
                            @error('eventForm.duration_minutes') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-border-subtle pt-4">
                        <button @click="dirty ? $wire.requestCloseEventModal(true) : $wire.closeEventModal()" type="button" class="rounded-lg border border-border-subtle px-4 py-2 text-[13px] font-medium text-on-surface">Batal</button>
                        <button type="submit" class="rounded-lg bg-primary px-4 py-2 text-[13px] font-medium text-white hover:bg-primary-dark">Simpan Event</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($showDiscardConfirm)
        <div class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4" @click.self="$wire.cancelDiscardEventForm()">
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
                    <button wire:click="confirmDiscardEventForm" type="button" class="rounded-lg border border-border-subtle px-4 py-2 text-[13px] font-medium text-on-surface hover:bg-surface">Keluar, buang isian</button>
                    <button wire:click="cancelDiscardEventForm" type="button" class="rounded-lg bg-primary px-4 py-2 text-[13px] font-medium text-white hover:bg-primary-dark">Lanjut mengisi</button>
                </div>
            </div>
        </div>
    @endif

    @if ($showDeleteConfirm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" wire:click.self="closeDeleteConfirm">
            <div class="modal-bounce w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h2 class="text-[18px] font-bold text-on-surface">Hapus Event</h2>
                <p class="mt-2 text-[13px] text-on-surface-variant">Event <strong class="text-on-surface">{{ $deleteTargetTitle }}</strong> akan dihapus permanen.</p>
                <div class="mt-5 flex justify-end gap-2">
                    <button wire:click="closeDeleteConfirm" type="button" class="rounded-lg border border-border-subtle px-4 py-2 text-[13px] font-medium">Batal</button>
                    <button wire:click="deleteEvent" type="button" class="rounded-lg bg-danger px-4 py-2 text-[13px] font-medium text-white hover:bg-danger/90">Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>
