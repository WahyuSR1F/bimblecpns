<?php

use App\Models\Participant;
use Livewire\Volt\Volt;

test('guests are redirected to the login page from the participants page', function () {
    $this->get('/admin/participants')->assertRedirect('/login');
});

test('administrators can visit the participants page', function () {
    $this->actingAs(adminUser())
        ->get('/admin/participants')
        ->assertOk()
        ->assertSee('Manajemen Peserta &amp; Langganan', false);
});

test('the participants page displays participants from the database', function () {
    Participant::factory()->create([
        'name' => 'Peserta Uji Database',
        'email' => 'uji.peserta@example.com',
        'nik' => '1234567890123456',
    ]);

    $this->actingAs(adminUser())
        ->get('/admin/participants')
        ->assertOk()
        ->assertSee('Peserta Uji Database')
        ->assertSee('uji.peserta@example.com');
});

test('an administrator can create a participant from the participants page', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.participants')
        ->call('openCreateModal')
        ->set('participantForm.name', 'Peserta Baru')
        ->set('participantForm.email', 'peserta.baru@example.com')
        ->set('participantForm.nik', '9999888877776666')
        ->set('participantForm.tier', 'gold')
        ->set('participantForm.status', 'active')
        ->set('participantForm.twk_score', 100)
        ->set('participantForm.tiu_score', 120)
        ->set('participantForm.tkp_score', 170)
        ->call('saveParticipant')
        ->assertHasNoErrors();

    $participant = Participant::query()->where('email', 'peserta.baru@example.com')->firstOrFail();

    expect($participant->name)->toBe('Peserta Baru')
        ->and($participant->tier)->toBe('gold')
        ->and($participant->status)->toBe('active');
});

test('an administrator can update a participant from the participants page', function () {
    $this->actingAs(adminUser());

    $participant = Participant::factory()->create([
        'name' => 'Peserta Lama',
        'email' => 'lama@example.com',
        'status' => 'active',
    ]);

    Volt::test('admin.participants')
        ->call('openEditModal', $participant->id)
        ->set('participantForm.name', 'Peserta Diperbarui')
        ->set('participantForm.status', 'suspended')
        ->call('saveParticipant')
        ->assertHasNoErrors();

    $participant->refresh();

    expect($participant->name)->toBe('Peserta Diperbarui')
        ->and($participant->status)->toBe('suspended');
});

test('closing a dirty create participant modal asks for discard confirmation', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.participants')
        ->call('openCreateModal')
        ->set('participantForm.name', 'Belum Disimpan')
        ->call('requestCloseParticipantModal', true)
        ->assertSet('showDiscardConfirm', true)
        ->assertSet('showParticipantModal', true);
});

test('closing a dirty edit participant modal asks for discard confirmation', function () {
    $this->actingAs(adminUser());

    $participant = Participant::factory()->create();

    Volt::test('admin.participants')
        ->call('openEditModal', $participant->id)
        ->set('participantForm.name', 'Nama Berubah')
        ->call('requestCloseParticipantModal', true)
        ->assertSet('showDiscardConfirm', true)
        ->assertSet('showParticipantModal', true);
});

test('continuing to edit keeps the participant modal open with its input', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.participants')
        ->call('openCreateModal')
        ->set('participantForm.name', 'Belum Disimpan')
        ->call('requestCloseParticipantModal', true)
        ->call('cancelDiscardParticipantForm')
        ->assertSet('showDiscardConfirm', false)
        ->assertSet('showParticipantModal', true)
        ->assertSet('participantForm.name', 'Belum Disimpan');
});

test('discarding a dirty participant form closes the modal', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.participants')
        ->call('openCreateModal')
        ->set('participantForm.name', 'Belum Disimpan')
        ->call('requestCloseParticipantModal', true)
        ->call('confirmDiscardParticipantForm')
        ->assertSet('showDiscardConfirm', false)
        ->assertSet('showParticipantModal', false);
});

test('closing a clean participant modal does not ask for discard confirmation', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.participants')
        ->call('openCreateModal')
        ->call('requestCloseParticipantModal')
        ->assertSet('showDiscardConfirm', false)
        ->assertSet('showParticipantModal', false);
});
