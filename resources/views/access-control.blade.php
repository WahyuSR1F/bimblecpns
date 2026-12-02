<x-layouts.app>
    <!-- PAGE HEADER -->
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
            <button class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-border-subtle bg-white px-3.5 text-[12px] font-medium text-on-surface shadow-sm transition-colors hover:bg-surface" type="button">
                <span class="material-symbols-outlined text-[16px] leading-none text-on-surface-variant">sync</span>
                <span>Bersihkan Cache Izin</span>
            </button>
            <button class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-primary px-3.5 text-[12px] font-semibold text-white shadow-sm transition-colors hover:bg-primary-dark" type="button">
                <span class="material-symbols-outlined text-[17px] leading-none">add</span>
                <span>+ Tambah Peran</span>
            </button>
        </div>
    </div>

    <!-- KPI -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex items-center justify-between rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div>
                <span class="block text-[11px] font-semibold tracking-wider text-on-surface-variant uppercase">Peran Aktif</span>
                <span class="mt-1 block text-[20px] leading-none font-bold text-on-surface tabular-nums">{{ $roles->count() }}</span>
                <span class="mt-1 block text-[11px] text-on-surface-variant">Guard: web</span>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-light text-primary">
                <span class="material-symbols-outlined text-[20px]">shield_person</span>
            </div>
        </div>
        <div class="flex items-center justify-between rounded-xl border border-border-subtle bg-white p-4 shadow-sm">
            <div>
                <span class="block text-[11px] font-semibold tracking-wider text-on-surface-variant uppercase">Total Izin</span>
                <span class="mt-1 block text-[20px] leading-none font-bold text-on-surface tabular-nums">{{ $totalPermissions }}</span>
                <span class="mt-1 block text-[11px] text-on-surface-variant">Tersebar di {{ count($groups) }} modul</span>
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

    <!-- ROLE CARDS -->
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        @foreach ($roles as $role)
            @php
                $isAdmin = $role->name === \App\Enums\UserRole::Admin->value;
                $roleLabel = \App\Enums\UserRole::tryFrom($role->name)?->label() ?? \Illuminate\Support\Str::headline($role->name);
                $rolePermissions = $role->permissions->pluck('name');
                $hasAllPermissions = $totalPermissions > 0 && $rolePermissions->count() >= $totalPermissions;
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
                                @elseif ($role->name === \App\Enums\UserRole::Member->value)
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
                    <button class="rounded-lg border border-border-subtle p-1.5 text-on-surface-variant transition-colors hover:bg-surface hover:text-primary" title="Edit peran" type="button">
                        <span class="material-symbols-outlined text-[17px]">edit</span>
                    </button>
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

    <!-- PERMISSION MATRIX -->
    <div class="overflow-hidden rounded-xl border border-border-subtle bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-subtle px-4 py-3">
            <div>
                <h2 class="text-[14px] font-bold text-on-surface">Matriks Izin per Modul</h2>
                <p class="mt-0.5 text-[12px] text-on-surface-variant">Status centang diambil dari relasi peran–izin di database.</p>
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
                        <th class="px-4 py-2.5 text-center">{{ $adminRole ? \App\Enums\UserRole::tryFrom($adminRole->name)?->label() ?? \Illuminate\Support\Str::headline($adminRole->name) : 'Administrator' }}</th>
                        <th class="px-4 py-2.5 text-center">{{ $memberRole ? \App\Enums\UserRole::tryFrom($memberRole->name)?->label() ?? \Illuminate\Support\Str::headline($memberRole->name) : 'Member' }}</th>
                        <th class="px-4 py-2.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle/70">
                    @foreach ($groups as $module => $permissions)
                        <tr class="bg-surface-subtle/60">
                            <td colspan="4" class="px-4 py-2 text-[11px] font-bold tracking-wider text-on-surface uppercase">{{ $module }}</td>
                        </tr>
                        @foreach ($permissions as $permission)
                            <tr class="transition-colors hover:bg-surface-subtle/60">
                                <td class="px-4 py-2.5">
                                    <span class="block font-semibold text-on-surface">{{ $permission->label() }}</span>
                                    <span class="block font-mono text-[10px] text-on-surface-variant">{{ $permission->value }}</span>
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    @if ($adminPermissions->contains($permission->value))
                                        <span class="inline-flex items-center gap-1 rounded-full bg-pass-green/10 px-2 py-0.5 text-[11px] font-semibold text-pass-green">
                                            <span class="material-symbols-outlined text-[14px]">check_circle</span> Ya
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-surface-subtle px-2 py-0.5 text-[11px] font-medium text-on-surface-variant/70">
                                            <span class="material-symbols-outlined text-[14px]">block</span> Tidak
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    @if ($memberPermissions->contains($permission->value))
                                        <span class="inline-flex items-center gap-1 rounded-full bg-primary-light px-2 py-0.5 text-[11px] font-semibold text-primary">
                                            <span class="material-symbols-outlined text-[14px]">check_circle</span> Ya
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-surface-subtle px-2 py-0.5 text-[11px] font-medium text-on-surface-variant/70">
                                            <span class="material-symbols-outlined text-[14px]">block</span> Tidak
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 text-right">
                                    <button class="rounded-lg p-1.5 text-on-surface-variant transition-colors hover:bg-surface-subtle hover:text-primary" title="Atur izin modul" type="button">
                                        <span class="material-symbols-outlined text-[17px]">tune</span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex items-center gap-2 border-t border-border-subtle bg-surface-subtle/60 px-4 py-3 text-[11px] text-on-surface-variant">
            <span class="material-symbols-outlined text-[16px] text-status-ragu">info</span>
            <span>Jalankan <span class="font-mono">php artisan db:seed --class=PermissionSeeder</span> untuk menyinkronkan daftar izin. Perubahan izin langsung berlaku setelah cache izin dibersihkan.</span>
        </div>
    </div>

    <!-- GUARD NOTE -->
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
</x-layouts.app>
