<?php

namespace Database\Seeders;

use App\Enums\AdminPermission;
use App\Enums\UserRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Permissions granted to the default member role.
     *
     * @var array<int, AdminPermission>
     */
    public const MEMBER_PERMISSIONS = [
        AdminPermission::DashboardView,
        AdminPermission::PackagesView,
        AdminPermission::EventsView,
    ];

    /**
     * Seed the application permissions and attach them to roles.
     */
    public function run(): void
    {
        foreach (AdminPermission::cases() as $permission) {
            Permission::findOrCreate($permission->value, 'web');
        }

        $adminRole = Role::findOrCreate(UserRole::Admin->value, 'web');
        $memberRole = Role::findOrCreate(UserRole::Member->value, 'web');

        $adminRole->syncPermissions(AdminPermission::values());

        $memberRole->syncPermissions(
            array_map(fn (AdminPermission $permission): string => $permission->value, self::MEMBER_PERMISSIONS),
        );

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
