<?php

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;

test('returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('the landing account link opens the member dashboard for members', function () {
    $member = User::factory()->create();

    $this->actingAs($member)
        ->get('/')
        ->assertOk()
        ->assertSee('Akun Saya')
        ->assertSee('href="'.route('member.dashboard').'"', false);
});

test('the landing account link opens the admin dashboard for admins', function () {
    $this->seed([RoleSeeder::class, PermissionSeeder::class]);

    $admin = User::factory()->create();
    $admin->assignRole(UserRole::Admin->value);

    $this->actingAs($admin)
        ->get('/')
        ->assertOk()
        ->assertSee('href="'.route('dashboard').'"', false);
});
