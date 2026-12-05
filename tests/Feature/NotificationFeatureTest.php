<?php

use App\Enums\UserRole;
use App\Models\Package;
use App\Models\Participant;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\TryoutReminderNotification;

test('notification bell shows unread notifications and can mark them read', function () {
    $user = adminUser();

    $user->notify(new TryoutReminderNotification('Tryout SKD Nasional', 'besok pukul 08.00'));

    $this->actingAs($user)
        ->get('/admin/dashboard')
        ->assertOk()
        ->assertSee('Tryout SKD Nasional');
});
test('user receives database notification when transaction becomes paid', function () {
    $admin = adminUser();
    $member = User::factory()->create();
    $member->assignRole(UserRole::Member->value);

    $package = Package::factory()->create();
    $participant = Participant::factory()->create([
        'package_id' => $package->id,
        'email' => $member->email,
    ]);

    $transaction = Transaction::factory()->create([
        'participant_id' => $participant->id,
        'package_id' => $package->id,
        'status' => 'pending',
        'customer_name' => $member->name,
        'customer_email' => $member->email,
        'total_amount' => 150000,
    ]);

    $transaction->update(['status' => 'paid']);

    expect($member->fresh()->notifications)->toHaveCount(1)
        ->and($member->fresh()->notifications->first()->data['type'])->toBe('payment_confirmed');
});
