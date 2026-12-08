<?php

use App\Models\ExamCategory;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component
{
    public string $search = '';

    public string $filterStatus = 'all';

    public string $sortBy = 'order';

    public bool $showCategoryModal = false;

    public bool $showDeleteConfirm = false;

    public bool $showDiscardConfirm = false;

    public ?int $editingCategoryId = null;

    public ?int $deleteTargetId = null;

    public string $deleteTargetName = '';

    public string $deleteBlockedMessage = '';

    /**
     * @var array<string, mixed>
     */
    public array $initialCategoryForm = [];

    /**
     * @var array{
     *     code: string,
     *     name: string,
     *     description: string,
     *     passing_grade: int|string,
     *     max_score: int|string,
     *     question_count: int|string,
     *     sort_order: int|string,
     *     is_active: bool
     * }
     */
    public array $categoryForm = [];

    public function mount(): void
    {
        $this->resetCategoryForm();
    }

    public function updatedSearch(): void
    {
        $this->resetValidation();
    }

    public function updatedFilterStatus(): void
    {
        $this->resetValidation();
    }

    public function setStatus(string $status): void
    {
        $this->filterStatus = $status;
    }

    /**
     * @return Collection<int, ExamCategory>
     */
    #[Computed]
    public function categories(): Collection
    {
        $search = trim($this->search);

        return ExamCategory::query()
            ->withCount('questions')
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('code', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")))
            ->when($this->filterStatus === 'active', fn ($query) => $query->where('is_active', true))
            ->when($this->filterStatus === 'inactive', fn ($query) => $query->where('is_active', false))
            ->when($this->sortBy === 'passing', fn ($query) => $query->orderByDesc('passing_grade'))
            ->when($this->sortBy === 'score', fn ($query) => $query->orderByDesc('max_score'))
            ->when($this->sortBy === 'name', fn ($query) => $query->orderBy('name'))
            ->when(! in_array($this->sortBy, ['passing', 'score', 'name'], true), fn ($query) => $query->ordered())
            ->get();
    }

    /**
     * @return array{
     *     total: int,
     *     active: int,
     *     inactive: int,
     *     passing_total: int,
     *     max_total: int,
     *     question_total: int,
     *     passing_percentage: float
     * }
     */
    #[Computed]
    public function stats(): array
    {
        $categories = ExamCategory::query()->get();

        $passingTotal = (int) $categories->sum('passing_grade');
        $maxTotal = (int) $categories->sum('max_score');

        return [
            'total' => $categories->count(),
            'active' => $categories->where('is_active', true)->count(),
            'inactive' => $categories->where('is_active', false)->count(),
            'passing_total' => $passingTotal,
            'max_total' => $maxTotal,
            'question_total' => (int) $categories->sum('question_count'),
            'passing_percentage' => $maxTotal > 0 ? round(min(100, ($passingTotal / $maxTotal) * 100), 1) : 0.0,
        ];
    }

    /**
     * @return array<string, int>
     */
    #[Computed]
    public function statusCounts(): array
    {
        return [
            'all' => ExamCategory::query()->count(),
            'active' => ExamCategory::query()->where('is_active', true)->count(),
            'inactive' => ExamCategory::query()->where('is_active', false)->count(),
        ];
    }

    public function openCreateModal(): void
    {
        $this->resetCategoryForm();
        $this->editingCategoryId = null;
        $this->resetValidation();
        $this->showCategoryModal = true;
    }

    public function openEditModal(int $categoryId): void
    {
        $category = ExamCategory::query()->findOrFail($categoryId);

        $this->resetCategoryForm();
        $this->editingCategoryId = $category->id;
        $this->categoryForm = [
            'code' => $category->code,
            'name' => $category->name,
            'description' => $category->description ?? '',
            'passing_grade' => $category->passing_grade,
            'max_score' => $category->max_score,
            'question_count' => $category->question_count,
            'sort_order' => $category->sort_order,
            'is_active' => $category->is_active,
        ];
        $this->initialCategoryForm = $this->categoryForm;
        $this->resetValidation();
        $this->showCategoryModal = true;
    }

    public function saveCategory(): void
    {
        $validated = $this->validate([
            'categoryForm.code' => [
                'required',
                'string',
                'max:10',
                'regex:/^[A-Za-z0-9]+$/',
                Rule::unique('exam_categories', 'code')->ignore($this->editingCategoryId),
            ],
            'categoryForm.name' => ['required', 'string', 'max:80'],
            'categoryForm.description' => ['nullable', 'string', 'max:500'],
            'categoryForm.passing_grade' => ['required', 'integer', 'min:0', 'max:1000', 'lte:categoryForm.max_score'],
            'categoryForm.max_score' => ['required', 'integer', 'min:1', 'max:1000'],
            'categoryForm.question_count' => ['required', 'integer', 'min:0', 'max:500'],
            'categoryForm.sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'categoryForm.is_active' => ['boolean'],
        ]);

        $data = $this->normalizedCategoryData($validated['categoryForm']);

        try {
            if ($this->editingCategoryId !== null) {
                ExamCategory::query()->findOrFail($this->editingCategoryId)->update($data);
                \Flux\Flux::toast('Kategori berhasil diperbarui.', variant: 'success');
            } else {
                ExamCategory::query()->create($data);
                \Flux\Flux::toast('Kategori berhasil dibuat.', variant: 'success');
            }
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal menyimpan kategori: '.$e->getMessage(), variant: 'danger');

            return;
        }

        $this->closeCategoryModal();
    }

    public function toggleActive(int $categoryId): void
    {
        $category = ExamCategory::query()->findOrFail($categoryId);

        $category->update(['is_active' => ! $category->is_active]);
        \Flux\Flux::toast('Status kategori berhasil diperbarui.', variant: 'success');
    }

    public function confirmDelete(int $categoryId): void
    {
        $category = ExamCategory::query()->withCount('questions')->findOrFail($categoryId);

        $this->deleteTargetId = $category->id;
        $this->deleteTargetName = $category->code.' — '.$category->name;
        $this->deleteBlockedMessage = $category->questions_count > 0
            ? "Kategori ini dipakai oleh {$category->questions_count} butir soal. Pindahkan soal tersebut ke kategori lain sebelum menghapus."
            : '';
        $this->showDeleteConfirm = true;
    }

    public function closeDeleteConfirm(): void
    {
        $this->showDeleteConfirm = false;
        $this->deleteTargetId = null;
        $this->deleteTargetName = '';
        $this->deleteBlockedMessage = '';
    }

    public function deleteCategory(): void
    {
        if ($this->deleteBlockedMessage !== '') {
            return;
        }

        $category = ExamCategory::query()->withCount('questions')->find($this->deleteTargetId);

        if ($category === null) {
            $this->closeDeleteConfirm();

            return;
        }

        if ($category->questions_count > 0) {
            $this->deleteBlockedMessage = "Kategori ini dipakai oleh {$category->questions_count} butir soal dan tidak bisa dihapus.";

            return;
        }

        try {
            $category->delete();
            \Flux\Flux::toast('Kategori berhasil dihapus.', variant: 'success');
            $this->closeDeleteConfirm();
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal menghapus kategori: '.$e->getMessage(), variant: 'danger');
        }
    }

    public function requestCloseCategoryModal(bool $force = false): void
    {
        if (! $force && $this->isCategoryFormDirty()) {
            $this->showDiscardConfirm = true;

            return;
        }

        $this->closeCategoryModal();
    }

    public function confirmDiscardCategoryForm(): void
    {
        $this->showDiscardConfirm = false;
        $this->closeCategoryModal();
    }

    public function cancelDiscardCategoryForm(): void
    {
        $this->showDiscardConfirm = false;
    }

    public function isCategoryFormDirty(): bool
    {
        return $this->formFingerprint($this->categoryForm) !== $this->formFingerprint($this->initialCategoryForm);
    }

    protected function closeCategoryModal(): void
    {
        $this->showCategoryModal = false;
        $this->showDiscardConfirm = false;
        $this->editingCategoryId = null;
        $this->resetValidation();
        $this->resetCategoryForm();
    }

    protected function resetCategoryForm(): void
    {
        $this->categoryForm = [
            'code' => '',
            'name' => '',
            'description' => '',
            'passing_grade' => 0,
            'max_score' => 0,
            'question_count' => 0,
            'sort_order' => 1,
            'is_active' => true,
        ];
        $this->initialCategoryForm = $this->categoryForm;
    }

    /**
     * @param  array<string, mixed>  $form
     * @return array<string, mixed>
     */
    protected function normalizedCategoryData(array $form): array
    {
        $description = trim((string) ($form['description'] ?? ''));

        return [
            'code' => Str::upper(trim((string) $form['code'])),
            'name' => trim((string) $form['name']),
            'description' => $description === '' ? null : $description,
            'passing_grade' => (int) $form['passing_grade'],
            'max_score' => (int) $form['max_score'],
            'question_count' => (int) $form['question_count'],
            'sort_order' => (int) $form['sort_order'],
            'is_active' => (bool) ($form['is_active'] ?? false),
        ];
    }

    /**
     * @param  array<string, mixed>  $form
     */
    protected function formFingerprint(array $form): string
    {
        return json_encode([
            'code' => Str::upper(trim((string) ($form['code'] ?? ''))),
            'name' => trim((string) ($form['name'] ?? '')),
            'description' => trim((string) ($form['description'] ?? '')),
            'passing_grade' => (int) ($form['passing_grade'] ?? 0),
            'max_score' => (int) ($form['max_score'] ?? 0),
            'question_count' => (int) ($form['question_count'] ?? 0),
            'sort_order' => (int) ($form['sort_order'] ?? 0),
            'is_active' => (bool) ($form['is_active'] ?? false),
        ]) ?: '';
    }
}; ?>

<div class="space-y-5">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Passing Grade &amp; Kategori</h1>
            <p class="mt-1 max-w-3xl text-[13px] leading-relaxed text-on-surface-variant">Atur ambang batas kelulusan tiap kategori SKD, bobot skor maksimum, dan jumlah soal per sesi tryout.</p>
        </div>
        <button wire:click="openCreateModal" class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-lg bg-primary px-4 py-2 text-[13px] font-bold text-white shadow-sm transition-colors hover:bg-primary-dark sm:self-auto" type="button">
            <span class="material-symbols-outlined text-[18px] leading-none">add</span>
            <span>Tambah Kategori</span>
        </button>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Kategori Ujian</span>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-surface-subtle text-primary">
                    <span class="material-symbols-outlined text-[18px] leading-none">category</span>
                </div>
            </div>
            <div>
                <div class="text-[28px] leading-tight font-extrabold tracking-tight text-on-surface tabular-nums">{{ $this->stats['total'] }}</div>
                <p class="mt-0.5 text-[12px] text-on-surface-variant">{{ $this->stats['active'] }} aktif • {{ $this->stats['inactive'] }} nonaktif</p>
            </div>
            <div class="flex items-center gap-1.5 border-t border-border-subtle/60 pt-2 text-[12px] text-on-surface-variant">
                <span class="material-symbols-outlined text-[15px] leading-none text-primary">check_circle</span>
                <span>Kategori aktif dipakai saat penilaian</span>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Total Passing Grade</span>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg border border-pass-green/20 bg-pass-green/10 text-pass-green">
                    <span class="material-symbols-outlined text-[18px] leading-none">verified</span>
                </div>
            </div>
            <div>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-[28px] leading-tight font-extrabold tracking-tight text-primary tabular-nums">{{ $this->stats['passing_total'] }}</span>
                    <span class="text-[13px] font-bold text-on-surface-variant/70">/ {{ $this->stats['max_total'] }}</span>
                </div>
                <p class="mt-0.5 text-[12px] text-on-surface-variant">Akumulasi ambang batas semua kategori</p>
            </div>
            <div class="h-2 w-full overflow-hidden rounded-full border border-border-subtle/60 bg-surface-subtle">
                <div class="h-full rounded-full bg-pass-green" style="width: {{ $this->stats['passing_percentage'] }}%"></div>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Soal per Sesi</span>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg border border-tiu-blue/20 bg-tiu-blue/10 text-tiu-blue">
                    <span class="material-symbols-outlined text-[18px] leading-none">quiz</span>
                </div>
            </div>
            <div>
                <div class="text-[28px] leading-tight font-extrabold tracking-tight text-on-surface tabular-nums">{{ $this->stats['question_total'] }}</div>
                <p class="mt-0.5 text-[12px] text-on-surface-variant">Total butir dari seluruh kategori</p>
            </div>
            <div class="flex items-center gap-1.5 border-t border-border-subtle/60 pt-2 text-[12px] text-on-surface-variant">
                <span class="material-symbols-outlined text-[15px] leading-none text-tiu-blue">timer</span>
                <span>Dipakai sebagai komposisi sesi tryout</span>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">Rasio Kelulusan</span>
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-surface-subtle text-status-ragu">
                    <span class="material-symbols-outlined text-[18px] leading-none">percent</span>
                </div>
            </div>
            <div>
                <div class="text-[28px] leading-tight font-extrabold tracking-tight text-on-surface tabular-nums">{{ $this->stats['passing_percentage'] }}%</div>
                <p class="mt-0.5 text-[12px] text-on-surface-variant">Rata-rata passing grade terhadap skor maksimum</p>
            </div>
            <div class="flex items-center gap-1.5 border-t border-border-subtle/60 pt-2 text-[12px] text-on-surface-variant">
                <span class="material-symbols-outlined text-[15px] leading-none text-status-ragu">info</span>
                <span>Standar SKD nasional: 311 / 550</span>
            </div>
        </div>
    </div>

    <div class="flex flex-col overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm">
        <div class="space-y-4 border-b border-border-subtle p-4">
            <div class="flex items-center gap-1 overflow-x-auto border-b border-border-subtle pb-2">
                @foreach (['all' => 'Semua Kategori', 'active' => 'Aktif', 'inactive' => 'Nonaktif'] as $key => $label)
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
                <div class="relative md:col-span-8">
                    <span class="material-symbols-outlined absolute top-1/2 left-3 -translate-y-1/2 text-[17px] leading-none text-on-surface-variant/70">search</span>
                    <input wire:model.live.debounce.300ms="search" class="h-9 w-full rounded-lg border border-border-subtle bg-surface pr-3 pl-9 text-[13px] text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/20 focus:outline-none" placeholder="Cari kode, nama, atau deskripsi kategori..." type="text">
                </div>
                <div class="md:col-span-4">
                    <select wire:model.live="sortBy" class="h-9 w-full cursor-pointer rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="order">Urutkan: Urutan Tampil</option>
                        <option value="passing">Passing Grade Tertinggi</option>
                        <option value="score">Skor Maksimum Terbesar</option>
                        <option value="name">Nama A-Z</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 p-4 lg:grid-cols-2">
            @forelse ($this->categories as $category)
                <div class="flex flex-col gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm transition-colors hover:border-primary/30" wire:key="exam-category-{{ $category->id }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-[13px] font-extrabold tracking-wider text-primary">{{ $category->code }}</span>
                            <div>
                                <h3 class="text-[15px] font-bold text-on-surface">{{ $category->name }}</h3>
                                <p class="mt-0.5 line-clamp-2 text-[12px] leading-relaxed text-on-surface-variant">{{ $category->description ?: 'Belum ada deskripsi kategori.' }}</p>
                            </div>
                        </div>
                        <span @class([
                            'flex shrink-0 items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-bold',
                            'border border-pass-green/20 bg-pass-green/10 text-pass-green' => $category->is_active,
                            'border border-border-subtle bg-surface-subtle text-on-surface-variant' => ! $category->is_active,
                        ])>
                            <span class="h-1.5 w-1.5 rounded-full {{ $category->is_active ? 'bg-pass-green' : 'bg-on-surface-variant' }}"></span>
                            {{ $category->statusLabel() }}
                        </span>
                    </div>

                    <div class="grid grid-cols-3 gap-2 rounded-lg border border-border-subtle/60 bg-surface p-3 text-center">
                        <div>
                            <span class="block text-[10px] font-bold tracking-wider text-on-surface-variant uppercase">Passing Grade</span>
                            <span class="text-[17px] font-extrabold text-primary tabular-nums">{{ $category->passing_grade }}</span>
                        </div>
                        <div class="border-x border-border-subtle/60">
                            <span class="block text-[10px] font-bold tracking-wider text-on-surface-variant uppercase">Skor Maks</span>
                            <span class="text-[17px] font-extrabold text-on-surface tabular-nums">{{ $category->max_score }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold tracking-wider text-on-surface-variant uppercase">Soal</span>
                            <span class="text-[17px] font-extrabold text-on-surface tabular-nums">{{ $category->question_count }}</span>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-[11px] text-on-surface-variant">
                            <span>Ambang batas {{ $category->passingGradePercentage() }}% dari skor maksimum</span>
                            <span class="font-semibold text-on-surface tabular-nums">{{ $category->passing_grade }} / {{ $category->max_score }}</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full border border-border-subtle/60 bg-surface-subtle">
                            <div class="h-full rounded-full {{ $category->is_active ? 'bg-primary' : 'bg-on-surface-variant/40' }}" style="width: {{ $category->passingGradePercentage() }}%"></div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-border-subtle/60 pt-2">
                        <span class="flex items-center gap-1.5 text-[12px] text-on-surface-variant">
                            <span class="material-symbols-outlined text-[15px] leading-none">quiz</span>
                            <strong class="font-bold text-on-surface tabular-nums">{{ number_format($category->questions_count, 0, ',', '.') }}</strong> soal di bank soal
                        </span>
                        <div class="flex items-center gap-1.5">
                            <button wire:click="toggleActive({{ $category->id }})" class="flex items-center gap-1 rounded-lg border border-border-subtle px-2.5 py-1.5 text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface" type="button">
                                <span class="material-symbols-outlined text-[15px] leading-none">{{ $category->is_active ? 'pause_circle' : 'play_circle' }}</span>
                                <span>{{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                            </button>
                            <button wire:click="confirmDelete({{ $category->id }})" class="flex items-center gap-1 rounded-lg border border-fail-red/20 bg-fail-red/10 px-2.5 py-1.5 text-[12px] font-semibold text-fail-red transition-colors hover:bg-fail-red/20" type="button">
                                <span class="material-symbols-outlined text-[15px] leading-none">delete</span>
                                <span>Hapus</span>
                            </button>
                            <button wire:click="openEditModal({{ $category->id }})" class="flex items-center gap-1 rounded-lg border border-border-subtle px-2.5 py-1.5 text-[12px] font-semibold text-on-surface transition-colors hover:bg-surface" type="button">
                                <span class="material-symbols-outlined text-[15px] leading-none">edit</span>
                                <span>Edit</span>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-xl border border-dashed border-border-subtle bg-surface p-10 text-center text-[13px] text-on-surface-variant lg:col-span-2">
                    Belum ada kategori yang cocok dengan filter.
                </div>
            @endforelse
        </div>
    </div>

    @if ($showCategoryModal)
        <div
            x-data="{ dirty: @js($errors->isNotEmpty() || $this->isCategoryFormDirty()) }"
            @input.capture="dirty = true"
            @change.capture="dirty = true"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
            @click.self="dirty ? $wire.requestCloseCategoryModal(true) : $wire.requestCloseCategoryModal()"
        >
            <div class="modal-bounce max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">
                <div class="mb-5 flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-[18px] font-bold text-on-surface">{{ $editingCategoryId ? 'Edit Kategori' : 'Tambah Kategori' }}</h2>
                        <p class="text-[13px] text-on-surface-variant">Data disimpan ke tabel <code>exam_categories</code>.</p>
                    </div>
                    <button @click="dirty ? $wire.requestCloseCategoryModal(true) : $wire.requestCloseCategoryModal()" class="rounded-lg p-1 text-on-surface-variant hover:bg-surface" type="button"><span class="material-symbols-outlined">close</span></button>
                </div>

                <form wire:submit="saveCategory" class="space-y-4">
                    <div class="grid gap-4 md:grid-cols-3">
                        <label class="block text-[12px] font-semibold text-on-surface">Kode Kategori
                            <input wire:model="categoryForm.code" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface uppercase" maxlength="10" placeholder="TWK" type="text">
                            @error('categoryForm.code') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface md:col-span-2">Nama Kategori
                            <input wire:model="categoryForm.name" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" placeholder="Tes Wawasan Kebangsaan" type="text">
                            @error('categoryForm.name') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                    </div>

                    <label class="block text-[12px] font-semibold text-on-surface">Deskripsi
                        <textarea wire:model="categoryForm.description" class="mt-1 w-full rounded-lg border border-border-subtle bg-white px-3 py-2 text-[13px] text-on-surface" rows="3" placeholder="Cakupan materi kategori ini..."></textarea>
                        @error('categoryForm.description') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                    </label>

                    <div class="grid gap-4 md:grid-cols-3">
                        <label class="block text-[12px] font-semibold text-on-surface">Passing Grade
                            <input wire:model="categoryForm.passing_grade" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" min="0" max="1000" type="number">
                            @error('categoryForm.passing_grade') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Skor Maksimum
                            <input wire:model="categoryForm.max_score" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" min="1" max="1000" type="number">
                            @error('categoryForm.max_score') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Jumlah Soal
                            <input wire:model="categoryForm.question_count" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" min="0" max="500" type="number">
                            @error('categoryForm.question_count') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="block text-[12px] font-semibold text-on-surface">Urutan Tampil
                            <input wire:model="categoryForm.sort_order" class="mt-1 h-10 w-full rounded-lg border border-border-subtle bg-white px-3 text-[13px] text-on-surface" min="0" max="999" type="number">
                            @error('categoryForm.sort_order') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <div class="block text-[12px] font-semibold text-on-surface">Status
                            <label class="mt-2 flex items-center gap-2 text-[12px] font-medium text-on-surface">
                                <input wire:model="categoryForm.is_active" class="h-4 w-4 rounded border-border-subtle accent-primary" type="checkbox">
                                Kategori aktif digunakan dalam penilaian
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-border-subtle pt-4">
                        <button @click="dirty ? $wire.requestCloseCategoryModal(true) : $wire.requestCloseCategoryModal()" type="button" class="rounded-lg border border-border-subtle px-4 py-2 text-[13px] font-medium text-on-surface">Batal</button>
                        <button type="submit" class="rounded-lg bg-primary px-4 py-2 text-[13px] font-medium text-white hover:bg-primary-dark">Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($showDiscardConfirm)
        <div class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4" @click.self="$wire.cancelDiscardCategoryForm()">
            <div class="modal-bounce w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-status-ragu/10 text-status-ragu">
                        <span class="material-symbols-outlined text-[22px]">warning</span>
                    </div>
                    <div>
                        <h2 class="text-[17px] font-bold text-on-surface">Tinggalkan isian ini?</h2>
                        <p class="mt-1.5 text-[13px] leading-relaxed text-on-surface-variant">Perubahan kategori belum disimpan. Jika keluar sekarang, isian akan hilang.</p>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-2">
                    <button wire:click="confirmDiscardCategoryForm" type="button" class="rounded-lg border border-border-subtle px-4 py-2 text-[13px] font-medium text-on-surface hover:bg-surface">Keluar, buang isian</button>
                    <button wire:click="cancelDiscardCategoryForm" type="button" class="rounded-lg bg-primary px-4 py-2 text-[13px] font-medium text-white hover:bg-primary-dark">Lanjut mengisi</button>
                </div>
            </div>
        </div>
    @endif

    @if ($showDeleteConfirm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" wire:click.self="closeDeleteConfirm">
            <div class="modal-bounce w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h2 class="text-[18px] font-bold text-on-surface">Hapus Kategori</h2>
                <p class="mt-2 text-[13px] text-on-surface-variant">Kategori <strong class="text-on-surface">{{ $deleteTargetName }}</strong> akan dihapus permanen.</p>

                @if ($deleteBlockedMessage !== '')
                    <p class="mt-3 rounded-lg border border-fail-red/20 bg-fail-red/10 px-3 py-2 text-[12px] font-medium text-fail-red">{{ $deleteBlockedMessage }}</p>
                @endif

                <div class="mt-5 flex justify-end gap-2">
                    <button wire:click="closeDeleteConfirm" type="button" class="rounded-lg border border-border-subtle px-4 py-2 text-[13px] font-medium">Batal</button>
                    <button wire:click="deleteCategory" @disabled($deleteBlockedMessage !== '') type="button" class="rounded-lg bg-danger px-4 py-2 text-[13px] font-medium text-white hover:bg-danger/90 disabled:cursor-not-allowed disabled:opacity-40">Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>
