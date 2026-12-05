<?php

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

test('members cannot access admin pages', function () {
    $this->seed([RoleSeeder::class, PermissionSeeder::class]);

    $member = User::factory()->create();
    $member->assignRole(UserRole::Member->value);

    $this->actingAs($member)->get('/admin/dashboard')->assertForbidden();
    $this->actingAs($member)->get('/admin/question-bank')->assertForbidden();
    $this->actingAs($member)->get('/admin/access-control')->assertForbidden();
});

test('administrators without the matching permission are forbidden', function () {
    $this->seed([RoleSeeder::class, PermissionSeeder::class]);

    Role::findByName(UserRole::Admin->value, 'web')->revokePermissionTo('dashboard.view');
    app(PermissionRegistrar::class)->forgetCachedPermissions();

    $admin = User::factory()->create();
    $admin->assignRole(UserRole::Admin->value);

    $this->actingAs($admin)->get('/admin/dashboard')->assertForbidden();
    $this->actingAs($admin)->get('/admin/participants')->assertOk();
});
