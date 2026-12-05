<?php

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Livewire\Volt\Volt;

test('otp send code moves to step 2', function () {
    Mail::fake();
    $user = User::factory()->create();
    $component = Volt::test('auth.forgot-password')
        ->set('email', $user->email)
        ->call('sendCode');
    $component->assertHasNoErrors();
    // step should be 2
    expect($component->get('step'))->toBe(2);
    // cache should contain a 6-digit code
    $code = Cache::get('password_reset_otp:'.strtolower($user->email));
    expect($code)->not->toBeNull();
    expect(strlen((string) $code))->toBe(6);
});

test('otp verify correct code moves to step 3', function () {
    Mail::fake();
    $user = User::factory()->create();
    $component = Volt::test('auth.forgot-password')
        ->set('email', $user->email)
        ->call('sendCode');
    $code = Cache::get('password_reset_otp:'.strtolower($user->email));
    $component->set('code', (string) $code)->call('verifyCode');
    $component->assertHasNoErrors();
    expect($component->get('step'))->toBe(3);
});

test('otp reset password works', function () {
    Mail::fake();
    $user = User::factory()->create();
    $component = Volt::test('auth.forgot-password')
        ->set('email', $user->email)
        ->call('sendCode');
    $code = Cache::get('password_reset_otp:'.strtolower($user->email));
    $component->set('code', (string) $code)->call('verifyCode');
    $component->set('password', 'newpassword123')
        ->set('password_confirmation', 'newpassword123')
        ->call('resetPassword');
    $component->assertHasNoErrors()->assertRedirect(route('login', absolute: false));
});
