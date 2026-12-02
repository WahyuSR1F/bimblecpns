<?php

use App\Models\Participant;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

test('the account settings page loads the stored profile values', function () {
    $user = User::factory()->create([
        'name' => 'Siti Aminah',
        'phone' => '081298443210',
        'target_agency' => 'Badan Kepegawaian Negara (BKN)',
    ]);

    UserProfile::factory()->create([
        'user_id' => $user->id,
        'gender' => 'P',
        'education_level' => 'S2',
        'gpa' => 3.82,
        'target_position' => 'Auditor Ahli Pertama',
        'target_score' => 480,
        'registration_path' => 'cumlaude',
        'notif_bkn' => false,
        'two_factor_enabled' => true,
    ]);

    Livewire::actingAs($user)
        ->test('member.settings')
        ->assertSet('name', 'Siti Aminah')
        ->assertSet('phone', '081298443210')
        ->assertSet('gender', 'P')
        ->assertSet('educationLevel', 'S2')
        ->assertSet('gpa', '3.82')
        ->assertSet('targetAgency', 'Badan Kepegawaian Negara (BKN)')
        ->assertSet('targetPosition', 'Auditor Ahli Pertama')
        ->assertSet('targetScore', '480')
        ->assertSet('registrationPath', 'cumlaude')
        ->assertSet('notifBkn', false)
        ->assertSet('twoFactorEnabled', true);
});

test('opening the account settings page creates a profile for members without one', function () {
    $user = User::factory()->create();

    expect($user->profile)->toBeNull();

    Livewire::actingAs($user)
        ->test('member.settings')
        ->assertSet('notifWhatsapp', true)
        ->assertSet('twoFactorEnabled', false);

    expect($user->profile()->exists())->toBeTrue();
});

test('a member can save account and profile settings', function () {
    $user = User::factory()->create([
        'name' => 'Nama Lama',
        'phone' => null,
        'target_agency' => null,
    ]);

    $profile = UserProfile::factory()->create([
        'user_id' => $user->id,
    ]);

    Livewire::actingAs($user)
        ->test('member.settings')
        ->set('name', 'Budi Santoso')
        ->set('phone', '081211112222')
        ->set('birthDate', '1998-07-14')
        ->set('gender', 'L')
        ->set('province', 'DKI Jakarta')
        ->set('city', 'Jakarta Selatan')
        ->set('educationLevel', 'S1')
        ->set('major', 'Ilmu Administrasi Negara')
        ->set('gpa', '3.74')
        ->set('targetAgency', 'Kementerian Keuangan RI (Kemenkeu)')
        ->set('targetPosition', 'Analis Kebijakan Ahli Pertama')
        ->set('targetScore', '450')
        ->set('registrationPath', 'umum')
        ->set('notifWhatsapp', false)
        ->set('twoFactorEnabled', true)
        ->call('save')
        ->assertHasNoErrors()
        ->assertSet('profileSaved', true);

    $user->refresh();
    $profile->refresh();

    expect($user->name)->toBe('Budi Santoso')
        ->and($user->phone)->toBe('081211112222')
        ->and($user->target_agency)->toBe('Kementerian Keuangan RI (Kemenkeu)')
        ->and($profile->birth_date->toDateString())->toBe('1998-07-14')
        ->and($profile->gender)->toBe('L')
        ->and($profile->province)->toBe('DKI Jakarta')
        ->and($profile->city)->toBe('Jakarta Selatan')
        ->and($profile->education_level)->toBe('S1')
        ->and($profile->major)->toBe('Ilmu Administrasi Negara')
        ->and($profile->gpa)->toBe('3.74')
        ->and($profile->target_position)->toBe('Analis Kebijakan Ahli Pertama')
        ->and($profile->target_score)->toBe(450)
        ->and($profile->registration_path)->toBe('umum')
        ->and($profile->notif_whatsapp)->toBeFalse()
        ->and($profile->two_factor_enabled)->toBeTrue();
});

test('discarding changes restores the stored profile values', function () {
    $user = User::factory()->create(['name' => 'Nama Tersimpan']);

    UserProfile::factory()->create([
        'user_id' => $user->id,
        'city' => 'Bandung',
    ]);

    Livewire::actingAs($user)
        ->test('member.settings')
        ->set('name', 'Nama Sementara')
        ->set('city', 'Surabaya')
        ->call('discardChanges')
        ->assertSet('name', 'Nama Tersimpan')
        ->assertSet('city', 'Bandung');
});

test('a member can update their password from the security tab', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('member.settings')
        ->set('currentPassword', 'password')
        ->set('newPassword', 'PasswordBaru123')
        ->set('newPasswordConfirmation', 'PasswordBaru123')
        ->call('updatePassword')
        ->assertHasNoErrors()
        ->assertSet('passwordSaved', true)
        ->assertSet('newPassword', '');

    expect(Hash::check('PasswordBaru123', $user->refresh()->password))->toBeTrue();
});

test('the password form rejects a wrong current password', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('member.settings')
        ->set('currentPassword', 'password-lama')
        ->set('newPassword', 'PasswordBaru123')
        ->set('newPasswordConfirmation', 'PasswordBaru123')
        ->call('updatePassword')
        ->assertHasErrors(['currentPassword' => 'current_password']);
});

test('notification and two-factor preferences are saved immediately', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('member.settings')
        ->call('toggleNotif', 'notifWhatsapp')
        ->assertSet('notifWhatsapp', false)
        ->assertSet('preferencesSaved', true)
        ->call('toggleTwoFactor')
        ->assertSet('twoFactorEnabled', true);

    $profile = $user->profile()->first();

    expect($profile->notif_whatsapp)->toBeFalse()
        ->and($profile->two_factor_enabled)->toBeTrue();
});

test('the subscription tab resolves the participant plan and transactions', function () {
    $user = User::factory()->create();

    $participant = Participant::factory()->create([
        'email' => $user->email,
        'tier' => 'silver',
        'active_until' => now()->addDays(30),
    ]);

    Transaction::factory()->paid()->create([
        'participant_id' => $participant->id,
        'customer_email' => $user->email,
    ]);

    $component = Livewire::actingAs($user)->test('member.settings');

    expect($component->instance()->planKey())->toBe('silver')
        ->and($component->instance()->currentPlan()['name'])->toBe('Silver Intensif')
        ->and($component->instance()->daysRemaining())->toBe(30)
        ->and($component->instance()->recentTransactions())->toHaveCount(1);
});
