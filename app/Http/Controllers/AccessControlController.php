<?php

namespace App\Http\Controllers;

use App\Enums\AdminPermission;
use App\Enums\UserRole;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AccessControlController extends Controller
{
    /**
     * Show the roles and permissions matrix.
     */
    public function __invoke(): View
    {
        $roles = Role::query()
            ->with('permissions:id,name')
            ->withCount('users')
            ->orderBy('name')
            ->get();

        return view('access-control', [
            'roles' => $roles,
            'groups' => AdminPermission::grouped(),
            'totalPermissions' => Permission::query()->count(),
            'adminRole' => $roles->firstWhere('name', UserRole::Admin->value),
            'memberRole' => $roles->firstWhere('name', UserRole::Member->value),
            'adminPermissions' => $this->permissionNames($roles->firstWhere('name', UserRole::Admin->value)),
            'memberPermissions' => $this->permissionNames($roles->firstWhere('name', UserRole::Member->value)),
        ]);
    }

    /**
     * @return Collection<int, string>
     */
    private function permissionNames(?Role $role): Collection
    {
        return $role?->permissions->pluck('name') ?? collect();
    }
}
