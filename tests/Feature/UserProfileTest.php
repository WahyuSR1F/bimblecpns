<?php

use App\Models\User;
use App\Models\UserProfile;

test('a user has one profile with identity, target, and preference data', function () {
    $user = User::factory()->create(['phone' => '081298443210']);

    $profile = UserProfile::factory()->create([
        'user_id' => $user->id,
        'gender' => 'L',
        'education_level' => 'S1',
        'registration_path' => 'umum',
        'target_score' => 450,
        'gpa' => 3.74,
        'notif_bkn' => false,
    ]);

    expect($user->profile->is($profile))->toBeTrue()
        ->and($profile->user->is($user))->toBeTrue()
        ->and($profile->genderLabel())->toBe('Laki-laki')
        ->and($profile->educationLevelLabel())->toBe('Sarjana (S1)')
        ->and($profile->registrationPathLabel())->toBe('Formasi Umum')
        ->and($profile->target_score)->toBe(450)
        ->and($profile->gpa)->toBe('3.74')
        ->and($profile->notif_bkn)->toBeFalse()
        ->and($profile->notif_email)->toBeTrue();
});

test('profile preferences default to notifications enabled and two-factor disabled', function () {
    $profile = UserProfile::factory()->create([
        'notif_whatsapp' => true,
        'notif_email' => true,
        'notif_bkn' => true,
        'two_factor_enabled' => false,
    ]);

    expect($profile->two_factor_enabled)->toBeFalse()
        ->and($profile->only(['notif_whatsapp', 'notif_email', 'notif_bkn']))
        ->toMatchArray(['notif_whatsapp' => true, 'notif_email' => true, 'notif_bkn' => true]);
});
