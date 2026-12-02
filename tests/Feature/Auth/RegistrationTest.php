<?php

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Livewire\Volt\Volt;

beforeEach(function () {
    $this->seed(RoleSeeder::class);
});

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response
        ->assertStatus(200)
        ->assertSee('Buat Akun ASNVERSE')
        ->assertSee('Target Formasi Instansi');
});

test('new users can register', function () {
    $response = Volt::test('auth.register')
        ->set('name', 'Test User')
        ->set('email', 'test@example.com')
        ->set('phone', '+62 812-3456-7890')
        ->set('target_agency', 'kejaksaan')
        ->set('password', 'password')
        ->set('agreement', true)
        ->call('register');

    $response
        ->assertHasNoErrors()
        ->assertRedirect(route('member.packages', absolute: false));

    $this->assertAuthenticated();

    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'phone' => '081234567890',
        'target_agency' => 'kejaksaan',
    ]);

    $user = User::where('email', 'test@example.com')->firstOrFail();

    expect($user->hasRole(UserRole::Member->value))->toBeTrue();
});

test('registration requires a supported target agency', function () {
    Volt::test('auth.register')
        ->set('name', 'Test User')
        ->set('email', 'test@example.com')
        ->set('phone', '08123456789')
        ->set('target_agency', 'instansi-tidak-dikenal')
        ->set('password', 'password')
        ->set('agreement', true)
        ->call('register')
        ->assertHasErrors(['target_agency']);
});
