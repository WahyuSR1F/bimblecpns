<?php

use App\Enums\AdminPermission;
use App\Enums\UserRole;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

new #[Layout('components.layouts.app')] class extends Component
{
    /**
     * @var array<string, array<string, bool>>
     */
    public array $matrix = [];

    public bool $saved = false;

    public function mount(): void
    {
        $this->syncMatrixFromRoles();
    }

    /**
     * @return Collection<int, Role>
     */
    #[Computed]
    public function roles(): Collection
    {
        return Role::query()
            ->with('permissions:id,name')
            ->withCount('users')
            ->orderBy('name')
            ->get();
    }

    /**
     * @return array<string, array<int, AdminPermission>>
     */
    #[Computed]
    public function groups(): array
    {
        return AdminPermission::grouped();
    }

    #[Computed]
    public function totalPermissions(): int
    {
        return Permission::query()->count();
    }

    public function togglePermission(string $roleName, string $permission): void
    {
        Gate::authorize('roles.manage');

        // Modul "Hak Akses & Peran" untuk Administrator bersifat paten.
        $lockedAdminPermissions = ['roles.view', 'roles.manage'];
        if ($roleName === UserRole::Admin->value && in_array($permission, $lockedAdminPermissions, true)) {
            return;
        }

        if (! isset($this->matrix[$roleName]) || ! array_key_exists($permission, $this->matrix[$roleName])) {
            return;
        }

        if (! in_array($permission, AdminPermission::values(), true)) {
            return;
        }

        $this->matrix[$roleName][$permission] = ! $this->matrix[$roleName][$permission];
        $this->saved = false;
    }

    public function saveRolePermissions(string $roleName): void
    {
        Gate::authorize('roles.manage');

        // Pastikan izin paten Administrator tetap aktif saat menyimpan.
        if ($roleName === UserRole::Admin->value) {
            foreach (['roles.view', 'roles.manage'] as $lockedPermission) {
                if (isset($this->matrix[$roleName][$lockedPermission])) {
                    $this->matrix[$roleName][$lockedPermission] = true;
                }
            }
        }

        $role = Role::findByName($roleName, 'web');
        $permissions = collect($this->matrix[$roleName] ?? [])
            ->filter(fn (bool $enabled): bool => $enabled)
            ->keys()
            ->intersect(AdminPermission::values())
            ->values()
            ->all();

        try {
            $role->syncPermissions($permissions);
            app(PermissionRegistrar::class)->forgetCachedPermissions();
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal menyimpan izin: '.$e->getMessage(), variant: 'danger');

            return;
        }

        unset($this->roles, $this->totalPermissions);
        $this->syncMatrixFromRoles();
        $this->saved = true;
        \Flux\Flux::toast('Izin peran '.$roleName.' berhasil disimpan.', variant: 'success');
    }

    public function save(): void
    {
        Gate::authorize('roles.manage');

        foreach ($this->roles as $role) {
            $this->saveRolePermissions($role->name);
        }

        $this->saved = true;
    }

    public function saveAll(): void
    {
        $this->save();
    }

    public function savePermissions(): void
    {
        $this->save();
    }

    public function clearPermissionCache(): void
    {
        Gate::authorize('roles.manage');

        try {
            app(PermissionRegistrar::class)->forgetCachedPermissions();
        } catch (\Throwable $e) {
            report($e);
            \Flux\Flux::toast('Gagal membersihkan cache: '.$e->getMessage(), variant: 'danger');

            return;
        }

        unset($this->roles, $this->totalPermissions);
        $this->syncMatrixFromRoles();
        $this->saved = false;
        \Flux\Flux::toast('Cache izin berhasil dibersihkan.', variant: 'success');
    }

    private function syncMatrixFromRoles(): void
    {
        $permissions = AdminPermission::values();
        $matrix = [];

        foreach ($this->roles as $role) {
            $owned = $role->permissions->pluck('name')->all();
            $matrix[$role->name] = [];

            foreach ($permissions as $permission) {
                $matrix[$role->name][$permission] = in_array($permission, $owned, true);
            }
        }

        $this->matrix = $matrix;
    }
}; ?>

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-[20px] leading-tight font-bold tracking-tight text-on-surface">Pengaturan Hak Akses &amp; Peran</h1>
                <span class="rounded-full border border-pass-green/20 bg-pass-green/10 px-2.5 py-0.5 text-[11px] font-semibold text-primary">spatie/laravel-permission</span>
            </div>
            <p class="mt-1 max-w-3xl text-[12px] text-on-surface-variant">
                Data peran dan izin di bawah dibaca langsung dari tabel <span class="font-mono text-[11px]">roles</span>, <span class="font-mono text-[11px]">permissions</span>, dan <span class="font-mono text-[11px]">model_has_roles</span>. Setiap pengguna baru otomatis mendapat peran <strong class="font-semibold text-on-surface">member</strong>.
            </p>
        </div>
        <div class="flex shrink-0 items-center gap-2.5">
            @can('roles.manage')
                <button wire:click="save" class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-primary px-3.5 text-[12px] font-semibold text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                    <span class="material-symbols-outlined text-[16px] leading-none">save</span>
                    <span wire:loading.remove wire:target="save">Simpan Semua</span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </button>
                <button wire:click="clearPermissionCache" class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-border-subtle bg-white px-3.5 text-[12px] font-medium text-on-surface shadow-sm transition-colors hover:bg-surface" type="button">
                    <span class="material-symbols-outlined text-[16px] leading-none text-on-surface-variant">sync</span>
                    <span wire:loading.remove wire:target="clearPermissionCache">Bersihkan Cache Izin</span>
                    <span wire:loading wire:target="clearPermissionCache">Membersihkan...</span>
                </button>
            @endcan
        </div>
    </div>

    @if ($saved)
        <div class="rounded-lg border border-pass-green/20 bg-pass-green/10 px-4 py-3 text-[12px] font-medium text-pass-green">
            Perubahan izin berhasil disimpan.
        </div>
    @endif

    @php
        $adminRole = $this->roles->firstWhere('name', UserRole::Admin->value);
        $memberRole = $this->roles->firstWhere('name', UserRole::Member->value);
        $adminPermissions = collect($matrix[UserRole::Admin->value] ?? [])->filter()->keys();
        $memberPermissions = collect($matrix[UserRole::Member->value] ?? [])->filter()->keys();
    @endphp

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex items-center justify-between rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div>
                <span class="block text-[11px] font-semibold tracking-wider text-on-surface-variant uppercase">Peran Aktif</span>
                <span class="mt-1 block text-[20px] leading-none font-bold text-on-surface tabular-nums">{{ $this->roles->count() }}</span>
                <span class="mt-1 block text-[11px] text-on-surface-variant">Guard: web</span>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-light text-primary">
                <span class="material-symbols-outlined text-[20px]">shield_person</span>
            </div>
        </div>
        <div class="flex items-center justify-between rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div>
                <span class="block text-[11px] font-semibold tracking-wider text-on-surface-variant uppercase">Total Izin</span>
                <span class="mt-1 block text-[20px] leading-none font-bold text-on-surface tabular-nums">{{ $this->totalPermissions }}</span>
                <span class="mt-1 block text-[11px] text-on-surface-variant">Tersebar di {{ count($this->groups) }} modul</span>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-tiu-blue/10 text-tiu-blue">
                <span class="material-symbols-outlined text-[20px]">key</span>
            </div>
        </div>
        <div class="flex items-center justify-between rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div>
                <span class="block text-[11px] font-semibold tracking-wider text-on-surface-variant uppercase">Administrator</span>
                <span class="mt-1 block text-[20px] leading-none font-bold text-on-surface tabular-nums">{{ $adminRole?->users_count ?? 0 }}</span>
                <span class="mt-1 block text-[11px] font-semibold text-pass-green">{{ $adminPermissions->count() }} izin</span>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-status-ragu/10 text-secondary">
                <span class="material-symbols-outlined text-[20px]">admin_panel_settings</span>
            </div>
        </div>
        <div class="flex items-center justify-between rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div>
                <span class="block text-[11px] font-semibold tracking-wider text-on-surface-variant uppercase">Member</span>
                <span class="mt-1 block text-[20px] leading-none font-bold text-on-surface tabular-nums">{{ number_format($memberRole?->users_count ?? 0, 0, ',', '.') }}</span>
                <span class="mt-1 block text-[11px] text-on-surface-variant">{{ $memberPermissions->count() }} izin</span>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-light text-primary">
                <span class="material-symbols-outlined text-[20px]">group</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        @foreach ($this->roles as $role)
            @php
                $isAdmin = $role->name === UserRole::Admin->value;
                $roleLabel = UserRole::tryFrom($role->name)?->label() ?? \Illuminate\Support\Str::headline($role->name);
                $rolePermissions = collect($matrix[$role->name] ?? [])->filter()->keys();
                $hasAllPermissions = $this->totalPermissions > 0 && $rolePermissions->count() >= $this->totalPermissions;
            @endphp

            <div @class([
                'rounded-xl bg-white p-4 shadow-sm',
                'border-2 border-primary/30' => $isAdmin,
                'border border-border-subtle' => ! $isAdmin,
            ])>
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div @class([
                            'flex h-10 w-10 shrink-0 items-center justify-center rounded-lg',
                            'bg-primary text-white' => $isAdmin,
                            'bg-primary-light text-primary' => ! $isAdmin,
                        ])>
                            <span class="material-symbols-outlined text-[20px]">{{ $isAdmin ? 'admin_panel_settings' : 'group' }}</span>
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-[14px] font-bold text-on-surface">{{ $roleLabel }}</h2>
                                <span class="rounded bg-surface-subtle px-1.5 py-0.5 font-mono text-[10px] font-semibold text-on-surface-variant">{{ $role->name }}</span>
                                @if ($hasAllPermissions)
                                    <span class="rounded-full bg-status-ragu/15 px-2 py-0.5 text-[10px] font-bold text-secondary">Akses Penuh</span>
                                @elseif ($role->name === UserRole::Member->value)
                                    <span class="rounded-full bg-primary-light px-2 py-0.5 text-[10px] font-bold text-primary">Default Registrasi</span>
                                @else
                                    <span class="rounded-full bg-surface-subtle px-2 py-0.5 text-[10px] font-bold text-on-surface-variant">Akses Terbatas</span>
                                @endif
                            </div>
                            <p class="mt-1 text-[12px] text-on-surface-variant">
                                {{ $rolePermissions->count() }} izin terdaftar · guard <span class="font-mono">{{ $role->guard_name }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap gap-1.5">
                    @forelse ($rolePermissions->take(8) as $permissionName)
                        <span class="rounded bg-surface-subtle px-2 py-0.5 font-mono text-[11px] text-on-surface-variant">{{ $permissionName }}</span>
                    @empty
                        <span class="text-[12px] text-on-surface-variant">Belum ada izin yang diberikan.</span>
                    @endforelse
                    @if ($rolePermissions->count() > 8)
                        <span class="rounded bg-primary-light px-2 py-0.5 text-[11px] font-semibold text-primary">+{{ $rolePermissions->count() - 8 }} izin lain</span>
                    @endif
                </div>

                <div class="mt-3 flex items-center justify-between border-t border-border-subtle pt-3 text-[12px]">
                    <span class="text-on-surface-variant">{{ $role->users_count }} pengguna · guard <span class="font-mono">{{ $role->guard_name }}</span></span>
                    <span class="inline-flex items-center gap-1 font-semibold text-pass-green">
                        <span class="h-1.5 w-1.5 rounded-full bg-pass-green"></span> Aktif
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-subtle px-4 py-3">
            <div>
                <h2 class="text-[14px] font-bold text-on-surface">Matriks Izin per Modul</h2>
                <p class="mt-0.5 text-[12px] text-on-surface-variant">Centang izin untuk tiap peran, lalu simpan perubahan per peran.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-lg bg-surface-subtle px-2.5 py-1 text-[11px] font-medium text-on-surface-variant">
                <span class="material-symbols-outlined text-[15px]">lock</span> Guard: web
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-[12px]">
                <thead class="border-b border-border-subtle bg-surface-subtle/80 text-[11px] font-bold tracking-wider text-on-surface-variant uppercase">
                    <tr>
                        <th class="px-4 py-2.5">Modul &amp; Izin</th>
                        @foreach ($this->roles as $role)
                            <th class="px-4 py-2.5 text-center">{{ UserRole::tryFrom($role->name)?->label() ?? \Illuminate\Support\Str::headline($role->name) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle/70">
                    @foreach ($this->groups as $module => $permissions)
                        <tr class="bg-surface-subtle/60">
                            <td colspan="{{ $this->roles->count() + 1 }}" class="px-4 py-2 text-[11px] font-bold tracking-wider text-on-surface uppercase">{{ $module }}</td>
                        </tr>
                        @foreach ($permissions as $permission)
                            <tr class="transition-colors hover:bg-surface-subtle/60" wire:key="permission-{{ $permission->value }}">
                                <td class="px-4 py-2.5">
                                    <span class="block font-semibold text-on-surface">{{ $permission->label() }}</span>
                                    <span class="block font-mono text-[10px] text-on-surface-variant">{{ $permission->value }}</span>
                                </td>
                                @foreach ($this->roles as $role)
                                    @php
                                        $enabled = (bool) ($matrix[$role->name][$permission->value] ?? false);
                                        $isAdminRole = $role->name === \App\Enums\UserRole::Admin->value;
                                    @endphp
                                    <td class="px-4 py-2.5 text-center" wire:key="permission-{{ $role->name }}-{{ $permission->value }}">
                                        @can('roles.manage')
                                            @if ($isAdminRole && in_array($permission->value, ['roles.view', 'roles.manage'], true))
                                                <span class="inline-flex cursor-not-allowed items-center gap-1 rounded-full bg-pass-green/10 px-2 py-0.5 text-[11px] font-semibold text-pass-green/80" title="Izin Administrator paten dan tidak dapat diubah">
                                                    <span class="material-symbols-outlined text-[14px]">lock</span> Ya
                                                </span>
                                            @else
                                                <button
                                                    type="button"
                                                    wire:click="togglePermission('{{ $role->name }}', '{{ $permission->value }}')"
                                                    class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[11px] font-semibold transition-colors {{ $enabled ? 'bg-pass-green/10 text-pass-green hover:bg-pass-green/20' : 'bg-surface-subtle text-on-surface-variant/70 hover:bg-border-subtle/50' }}"
                                                    title="{{ $enabled ? 'Klik untuk menonaktifkan' : 'Klik untuk mengaktifkan' }}"
                                                >
                                                    <span class="material-symbols-outlined text-[14px]">{{ $enabled ? 'check_circle' : 'block' }}</span>
                                                    {{ $enabled ? 'Ya' : 'Tidak' }}
                                                </button>
                                            @endif
                                        @else
                                            @if ($enabled)
                                                <span class="inline-flex items-center gap-1 rounded-full bg-pass-green/10 px-2 py-0.5 text-[11px] font-semibold text-pass-green">
                                                    <span class="material-symbols-outlined text-[14px]">check_circle</span> Ya
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 rounded-full bg-surface-subtle px-2 py-0.5 text-[11px] font-medium text-on-surface-variant/70">
                                                    <span class="material-symbols-outlined text-[14px]">block</span> Tidak
                                                </span>
                                            @endif
                                        @endcan
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex flex-col gap-3 border-t border-border-subtle bg-surface-subtle/60 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2 text-[11px] text-on-surface-variant">
                <span class="material-symbols-outlined text-[16px] text-status-ragu">info</span>
                <span>Perubahan matriks disimpan per peran. Gunakan izin <span class="font-mono">roles.manage</span> untuk mengubah.</span>
            </div>
            @can('roles.manage')
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($this->roles as $role)
                        <button
                            type="button"
                            wire:click="saveRolePermissions('{{ $role->name }}')"
                            wire:loading.attr="disabled"
                            wire:target="saveRolePermissions('{{ $role->name }}')"
                            class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-primary px-3 text-[11px] font-semibold text-white shadow-sm transition-colors hover:bg-primary-dark disabled:opacity-60"
                        >
                            <span class="material-symbols-outlined text-[14px]">save</span>
                            <span wire:loading.remove wire:target="saveRolePermissions('{{ $role->name }}')">Simpan {{ UserRole::tryFrom($role->name)?->label() ?? \Illuminate\Support\Str::headline($role->name) }}</span>
                            <span wire:loading wire:target="saveRolePermissions('{{ $role->name }}')">Menyimpan...</span>
                        </button>
                    @endforeach
                </div>
            @endcan
        </div>
    </div>

    <div class="flex flex-col items-center justify-between gap-3 rounded-xl border border-border-subtle bg-white p-4 shadow-sm md:flex-row">
        <div class="flex items-center gap-3">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary">
                <span class="material-symbols-outlined text-[20px]">verified_user</span>
            </div>
            <div>
                <span class="block text-[12px] font-bold text-on-surface">Peran member diberikan otomatis saat registrasi</span>
                <p class="text-[12px] text-on-surface-variant">Sumber: <span class="font-mono text-[11px]">resources/views/livewire/auth/register.blade.php</span>, <span class="font-mono text-[11px]">app/Enums/UserRole.php</span>, dan <span class="font-mono text-[11px]">database/seeders/PermissionSeeder.php</span>.</p>
            </div>
        </div>
        <a href="{{ route('participants') }}" wire:navigate class="inline-flex shrink-0 items-center gap-1 text-[12px] font-bold text-primary hover:underline">
            <span>Lihat daftar peserta</span>
            <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
        </a>
    </div>
</div>
