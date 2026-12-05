<?php

use App\Enums\AdminPermission;
use App\Enums\UserRole;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Spatie\Permission\Models\Role;

test('guests are redirected to the login page from the access control page', function () {
    $this->get('/admin/access-control')->assertRedirect('/login');
});

test('administrators can visit the access control page', function () {
    $this->actingAs(adminUser())
        ->get('/admin/access-control')
        ->assertOk()
        ->assertSee('Pengaturan Hak Akses & Peran');
});

test('the access control page renders the seeded roles and permissions', function () {
    $this->seed([RoleSeeder::class, PermissionSeeder::class]);

    $this->actingAs(adminUser())
        ->get('/admin/access-control')
        ->assertOk()
        ->assertSee('Administrator')
        ->assertSee('questions.manage')
        ->assertSee('Lihat bank soal');
});

test('the permission seeder grants every permission to admin and a limited set to member', function () {
    $this->seed([RoleSeeder::class, PermissionSeeder::class]);

    $adminPermissions = Role::findByName(UserRole::Admin->value, 'web')->permissions->pluck('name');
    $memberPermissions = Role::findByName(UserRole::Member->value, 'web')->permissions->pluck('name');

    expect($adminPermissions->sort()->values()->all())
        ->toBe(collect(AdminPermission::values())->sort()->values()->all())
        ->and($memberPermissions->all())
        ->toBe(['dashboard.view', 'packages.view', 'events.view']);
});
