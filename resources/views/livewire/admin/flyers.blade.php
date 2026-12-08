<?php

use App\Models\Flyer;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;

new #[\Livewire\Attributes\Layout('components.layouts.app')] class extends Component
{
    use WithFileUploads;
    public string $search = '';

    public bool $showFlyerModal = false;

    public bool $showDeleteConfirm = false;

    public ?int $editingFlyerId = null;

    public ?int $deleteTargetId = null;

    public string $deleteTargetName = '';

    /** @var array<string, mixed> */
    public array $initialFlyerForm = [];

    /** @var array<string, mixed> */
    public array $flyerForm = [];

    public $flyerImageFile = null;

    public function mount(): void
    {
        $this->resetFlyerForm();
    }

    public int $page = 1;

    public function updatedSearch(): void
    {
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

    #[\Livewire\Attributes\Computed]
    public function flyers(): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = Flyer::query();

        if ($this->search !== '') {
            $search = trim($this->search);
            $query->where(function ($inner) use ($search): void {
                $inner->where('title', 'like', '%'.$search.'%')
                    ->orWhere('type', 'like', '%'.$search.'%')
                    ->orWhere('image', 'like', '%'.$search.'%');
            });
        }

        return $query->orderBy('sort_order')->orderByDesc('id')->paginate(12, ['*'], 'page', $this->page);
    }

    public function openCreateModal(): void
    {
        $this->resetFlyerForm();
        $this->flyerImageFile = null;
        $this->editingFlyerId = null;
        $this->initialFlyerForm = $this->flyerForm;
        $this->showFlyerModal = true;
        $this->resetValidation();
    }

    public function openEditModal(int $flyerId): void
    {
        $flyer = Flyer::findOrFail($flyerId);
        $this->editingFlyerId = $flyer->id;
        $this->flyerImageFile = null;
        $this->flyerForm = [
            'title' => $flyer->title ?? '',
            'type' => $flyer->type,
            'image' => $flyer->image,
            'detail_url' => $flyer->detail_url ?? '',
            'detail_label' => $flyer->detail_label ?? '',
            'is_active' => (bool) $flyer->is_active,
            'sort_order' => $flyer->sort_order,
        ];
        $this->initialFlyerForm = $this->flyerForm;
        $this->showFlyerModal = true;
        $this->resetValidation();
    }

    public function requestCloseFlyerModal(bool $isDirty = false): void
    {
        if ($isDirty || $this->isFlyerFormDirty()) {
            // keep simple: just close
        }

        $this->closeFlyerModal();
    }

    public function isFlyerFormDirty(): bool
    {
        return $this->flyerForm !== $this->initialFlyerForm;
    }

    public function closeFlyerModal(): void
    {
        $this->showFlyerModal = false;
        $this->editingFlyerId = null;
        $this->resetFlyerForm();
        $this->resetValidation();
    }

    public function saveFlyer(): void
    {
        $validated = $this->validate($this->flyerRules());

        try {
            $data = $this->normalizedFlyerData($validated['flyerForm']);

            if ($this->flyerImageFile) {
                $storedPath = $this->flyerImageFile->store('flyers', 'public');
                $data['image'] = 'storage/'.$storedPath;
                $this->flyerImageFile = null;
            }

            if ($this->editingFlyerId !== null) {
                Flyer::findOrFail($this->editingFlyerId)->update($data);
                \Flux\Flux::toast('Flayer berhasil diperbarui.', variant: 'success');
            } else {
                Flyer::create($data);
                \Flux\Flux::toast('Flayer berhasil disimpan.', variant: 'success');
            }

            $this->closeFlyerModal();
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal menyimpan flayer: '.$e->getMessage(), variant: 'danger');
        }
    }

    public function confirmDelete(int $flyerId): void
    {
        $flyer = Flyer::findOrFail($flyerId);
        $this->deleteTargetId = $flyer->id;
        $this->deleteTargetName = $flyer->title ?: 'Flyer #'.$flyer->id;
        $this->showDeleteConfirm = true;
    }

    public function closeDeleteConfirm(): void
    {
        $this->showDeleteConfirm = false;
        $this->deleteTargetId = null;
        $this->deleteTargetName = '';
    }

    public function deleteFlyer(): void
    {
        if ($this->deleteTargetId === null) {
            return;
        }

        try {
            Flyer::findOrFail($this->deleteTargetId)->delete();
            \Flux\Flux::toast('Flayer berhasil dihapus.', variant: 'success');
            $this->closeDeleteConfirm();
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal menghapus flayer: '.$e->getMessage(), variant: 'danger');
        }
    }

    protected function flyerRules(): array
    {
        return [
            'flyerForm.title' => ['nullable', 'string', 'max:255'],
            'flyerForm.type' => ['required', Rule::in(array_keys(Flyer::types()))],
            'flyerForm.image' => ['required_without:flyerImageFile', 'nullable', 'string', 'max:2048'],
            'flyerImageFile' => ['required_without:flyerForm.image', 'nullable', 'image', 'max:4096'],
            'flyerForm.detail_url' => ['nullable', 'string', 'max:2048'],
            'flyerForm.detail_label' => ['nullable', 'string', 'max:100'],
            'flyerForm.is_active' => ['boolean'],
            'flyerForm.sort_order' => ['required', 'integer', 'min:0'],
        ];
    }

    protected function normalizedFlyerData(array $form): array
    {
        return [
            'title' => $this->nullableString($form['title'] ?? null),
            'type' => $form['type'],
            'image' => trim((string) $form['image']),
            'detail_url' => $this->nullableString($form['detail_url'] ?? null),
            'detail_label' => $this->nullableString($form['detail_label'] ?? null),
            'is_active' => (bool) ($form['is_active'] ?? false),
            'sort_order' => (int) ($form['sort_order'] ?? 0),
        ];
    }

    protected function nullableString(mixed $value): ?string
    {
        $string = trim((string) ($value ?? ''));

        return $string === '' ? null : $string;
    }

    protected function resetFlyerForm(): void
    {
        $this->flyerForm = [
            'title' => '',
            'type' => 'landing',
            'image' => '',
            'detail_url' => '',
            'detail_label' => '',
            'is_active' => true,
            'sort_order' => 0,
        ];
        $this->flyerImageFile = null;
    }
}; ?>

<div class="space-y-5">
    @if (session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 shadow-sm">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700 shadow-sm">{{ session('error') }}</div>
    @endif
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Manajemen Flayer & Promo</h1>
            <p class="mt-1 text-[12px] text-on-surface-variant">Kelola flayer untuk landing page dan member. Flayer aktif akan muncul sebagai popup.</p>
        </div>
        <button wire:click="openCreateModal" class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-primary px-3.5 text-[13px] font-medium text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
            <span class="material-symbols-outlined text-[18px] leading-none">add</span>
            <span>+ Buat Flayer Baru</span>
        </button>
    </div>

    <div class="rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
        <div class="relative md:max-w-md">
            <span class="material-symbols-outlined absolute top-1/2 left-3 -translate-y-1/2 text-[18px] text-on-surface-variant/70">search</span>
            <input wire:model.live.debounce.300ms="search" class="h-9 w-full rounded-lg border border-border-subtle bg-surface pr-4 pl-9 text-[13px] text-on-surface transition-all placeholder:text-on-surface-variant/60 focus:bg-white focus:ring-1 focus:ring-primary focus:outline-none" placeholder="Cari judul, tipe, atau gambar..." type="text">
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($this->flyers as $flyer)
            <div class="group flex flex-col overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm transition-all hover:shadow-md">
                <div class="relative h-40 w-full overflow-hidden bg-surface-subtle">
                    <img src="{{ $flyer->imageUrl() }}" alt="{{ $flyer->title ?? 'Flyer' }}" class="h-full w-full object-cover">
                    <span class="absolute top-2 left-2 rounded-full bg-white/90 px-2 py-0.5 text-[10px] font-bold text-on-surface shadow-sm">{{ $flyer->typeLabel() }}</span>
                    @if (! $flyer->is_active)
                        <span class="absolute top-2 right-2 rounded-full bg-slate-500/90 px-2 py-0.5 text-[10px] font-bold text-white">Nonaktif</span>
                    @endif
                </div>
                <div class="flex-1 space-y-2 p-4">
                    <h2 class="text-[15px] font-bold text-on-surface">{{ $flyer->title ?: 'Tanpa judul' }}</h2>
                    <p class="text-[11px] text-on-surface-variant truncate">{{ $flyer->image }}</p>
                    @if ($flyer->detail_url)
                        <p class="text-[11px] text-primary truncate">{{ $flyer->detail_url }}</p>
                    @endif
                </div>
                <div class="flex items-center justify-between gap-2 border-t border-border-subtle/60 bg-surface-subtle/60 p-3">
                    <button wire:click="confirmDelete({{ $flyer->id }})" class="flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle bg-white text-on-surface-variant transition-colors hover:bg-danger-light hover:text-danger" title="Hapus" type="button">
                        <span class="material-symbols-outlined text-[17px]">delete</span>
                    </button>
                    <button wire:click="openEditModal({{ $flyer->id }})" class="flex items-center gap-1.5 rounded-lg bg-primary px-3 py-1.5 text-[12px] font-medium text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                        <span class="material-symbols-outlined text-[15px]">edit</span>
                        <span>Edit</span>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-border-subtle bg-surface-subtle/40 p-10 text-center text-[13px] text-on-surface-variant">
                Belum ada flayer.
            </div>
        @endforelse
    </div>

    @if ($this->flyers->hasPages())
        <div class="flex items-center justify-between rounded-xl border border-border-subtle bg-white px-4 py-3 text-[13px] text-on-surface-variant shadow-sm">
            <span>Menampilkan {{ $this->flyers->firstItem() }}-{{ $this->flyers->lastItem() }} dari {{ $this->flyers->total() }} flayer</span>
            <div class="flex items-center gap-2">
                <button wire:click="previousPage" @disabled($this->flyers->onFirstPage()) class="rounded-lg border border-border-subtle px-3 py-1.5 disabled:opacity-40" type="button">Sebelumnya</button>
                <button wire:click="nextPage" @disabled(! $this->flyers->hasMorePages()) class="rounded-lg border border-border-subtle px-3 py-1.5 disabled:opacity-40" type="button">Berikutnya</button>
            </div>
        </div>
    @endif

    @if ($showFlyerModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div class="modal-bounce max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">
                <div class="mb-5 flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-[18px] font-bold text-on-surface">{{ $editingFlyerId ? 'Edit Flayer' : 'Buat Flayer Baru' }}</h2>
                        <p class="text-[13px] text-on-surface-variant">Data flayer disimpan ke tabel <code>flyers</code>.</p>
                    </div>
                    <button wire:click="closeFlyerModal" class="rounded-lg p-1 text-on-surface-variant hover:bg-surface" type="button"><span class="material-symbols-outlined">close</span></button>
                </div>

                <form wire:submit="saveFlyer" class="space-y-4">
                    <label class="block text-[12px] font-semibold text-on-surface">Judul (opsional)
                        <input wire:model="flyerForm.title" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text">
                    </label>

                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="block text-[12px] font-semibold text-on-surface">Tipe
                            <select wire:model="flyerForm.type" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]">
                                @foreach (\App\Models\Flyer::types() as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('flyerForm.type') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Urutan
                            <input wire:model="flyerForm.sort_order" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="number" min="0">
                        </label>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[12px] font-semibold text-on-surface">Gambar (URL/path)
                            <input wire:model="flyerForm.image" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text" placeholder="images/flyers/sample.jpg atau https://...">
                            @error('flyerForm.image') <span class="mt-1 block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </label>
                        <div class="space-y-2">
                            <span class="block text-[12px] font-semibold text-on-surface">Atau upload file gambar</span>
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-primary px-4 py-2 text-[13px] font-medium text-white shadow-sm transition-colors hover:bg-primary-dark">
                                <span class="material-symbols-outlined text-[18px]">upload</span>
                                <span>Pilih Gambar</span>
                                <input wire:model="flyerImageFile" class="hidden" type="file" accept="image/*">
                            </label>
                            <span wire:loading wire:target="flyerImageFile" class="text-[11px] text-on-surface-variant">Mengunggah...</span>
                            @error('flyerImageFile') <span class="block text-[11px] text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex items-center gap-3">
                            @if ($flyerImageFile)
                                <img src="{{ $flyerImageFile->temporaryUrl() }}" alt="Preview" class="h-20 w-20 rounded-lg object-cover ring-1 ring-border-subtle">
                            @elseif (! empty($flyerForm['image']))
                                <img src="{{ str_starts_with((string) $flyerForm['image'], 'http') ? $flyerForm['image'] : asset($flyerForm['image']) }}" alt="Preview" class="h-20 w-20 rounded-lg object-cover ring-1 ring-border-subtle" onerror="this.style.display='none'">
                            @endif
                        </div>
                        <p class="text-[11px] text-on-surface-variant">Upload maks 4MB. Jika upload file, URL gambar akan diganti otomatis.</p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="block text-[12px] font-semibold text-on-surface">Link Detail (opsional)
                            <input wire:model="flyerForm.detail_url" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text" placeholder="https://...">
                        </label>
                        <label class="block text-[12px] font-semibold text-on-surface">Label Tombol Detail
                            <input wire:model="flyerForm.detail_label" class="mt-1 h-10 w-full rounded-lg border border-border-subtle px-3 text-[13px]" type="text" placeholder="Detail">
                        </label>
                    </div>

                    <label class="flex items-center gap-2 text-[13px] font-medium text-on-surface">
                        <input wire:model="flyerForm.is_active" type="checkbox" class="rounded border-border-subtle">
                        Aktif
                    </label>

                    <div class="flex justify-end gap-2 border-t border-border-subtle pt-4">
                        <button wire:click="closeFlyerModal" type="button" class="rounded-lg border border-border-subtle px-4 py-2 text-[13px] font-medium text-on-surface">Batal</button>
                        <button type="submit" class="rounded-lg bg-primary px-4 py-2 text-[13px] font-medium text-white hover:bg-primary-dark">Simpan Flayer</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($showDeleteConfirm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div class="modal-bounce w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h2 class="text-[17px] font-bold text-on-surface">Hapus flayer?</h2>
                <p class="mt-1.5 text-[13px] text-on-surface-variant">{{ $deleteTargetName }}</p>
                <div class="mt-6 flex justify-end gap-2">
                    <button wire:click="closeDeleteConfirm" type="button" class="rounded-lg border border-border-subtle px-4 py-2 text-[13px] font-medium text-on-surface">Batal</button>
                    <button wire:click="deleteFlyer" type="button" class="rounded-lg bg-danger px-4 py-2 text-[13px] font-medium text-white hover:bg-danger/90">Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>