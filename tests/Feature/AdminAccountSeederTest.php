<?php

use App\Enums\UserRole;
use App\Models\User;

test('database seeder creates an admin account with the admin role', function () {
    $this->seed();

    $admin = User::where('email', 'admin@lolosabdi.id')->first();

    expect($admin)
        ->not->toBeNull()
        ->and($admin->hasRole(UserRole::Admin->value))->toBeTrue()
        ->and($admin->email_verified_at)->not->toBeNull();
});
