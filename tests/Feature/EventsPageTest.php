<?php

use App\Models\Event;
use Livewire\Volt\Volt;

test('guests are redirected to the login page from the events page', function () {
    $this->get('/admin/events')->assertRedirect('/login');
});

test('administrators can visit the events page', function () {
    $this->actingAs(adminUser())
        ->get('/admin/events')
        ->assertOk()
        ->assertSee('Manajemen Event &amp; Challenge Akbar', false);
});

test('the events page displays events from the database', function () {
    Event::factory()->create([
        'title' => 'Event Uji Database',
        'slug' => 'event-uji-database',
        'batch' => 'Vol. 99',
        'status' => 'upcoming',
    ]);

    $this->actingAs(adminUser())
        ->get('/admin/events')
        ->assertOk()
        ->assertSee('Event Uji Database')
        ->assertSee('Vol. 99');
});

test('an administrator can create an event from the events page', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.events')
        ->call('openCreateModal')
        ->set('eventForm.title', 'Tryout Baru Nasional')
        ->set('eventForm.category', 'skd_cpns')
        ->set('eventForm.access', 'free')
        ->set('eventForm.status', 'upcoming')
        ->set('eventForm.quota', 2000)
        ->set('eventForm.participants_count', 0)
        ->set('eventForm.highest_score', 0)
        ->set('eventForm.question_count', 110)
        ->set('eventForm.duration_minutes', 100)
        ->call('saveEvent')
        ->assertHasNoErrors();

    $event = Event::query()->where('title', 'Tryout Baru Nasional')->firstOrFail();

    expect($event->slug)->toBe('tryout-baru-nasional')
        ->and($event->quota)->toBe(2000)
        ->and($event->status)->toBe('upcoming');
});

test('an administrator can update an event from the events page', function () {
    $this->actingAs(adminUser());

    $event = Event::factory()->create([
        'title' => 'Event Lama',
        'status' => 'upcoming',
    ]);

    Volt::test('admin.events')
        ->call('openEditModal', $event->id)
        ->set('eventForm.title', 'Event Diperbarui')
        ->set('eventForm.status', 'live')
        ->call('saveEvent')
        ->assertHasNoErrors();

    $event->refresh();

    expect($event->title)->toBe('Event Diperbarui')
        ->and($event->status)->toBe('live')
        ->and($event->slug)->toBe('event-diperbarui');
});

test('closing a dirty create event modal asks for discard confirmation', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.events')
        ->call('openCreateModal')
        ->set('eventForm.title', 'Belum Disimpan')
        ->call('requestCloseEventModal', true)
        ->assertSet('showDiscardConfirm', true)
        ->assertSet('showEventModal', true);
});

test('closing a dirty edit event modal asks for discard confirmation', function () {
    $this->actingAs(adminUser());

    $event = Event::factory()->create();

    Volt::test('admin.events')
        ->call('openEditModal', $event->id)
        ->set('eventForm.title', 'Judul Berubah')
        ->call('requestCloseEventModal', true)
        ->assertSet('showDiscardConfirm', true)
        ->assertSet('showEventModal', true);
});

test('continuing to edit keeps the event modal open with its input', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.events')
        ->call('openCreateModal')
        ->set('eventForm.title', 'Belum Disimpan')
        ->call('requestCloseEventModal', true)
        ->call('cancelDiscardEventForm')
        ->assertSet('showDiscardConfirm', false)
        ->assertSet('showEventModal', true)
        ->assertSet('eventForm.title', 'Belum Disimpan');
});

test('discarding a dirty event form closes the modal', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.events')
        ->call('openCreateModal')
        ->set('eventForm.title', 'Belum Disimpan')
        ->call('requestCloseEventModal', true)
        ->call('confirmDiscardEventForm')
        ->assertSet('showDiscardConfirm', false)
        ->assertSet('showEventModal', false);
});

test('closing a clean event modal does not ask for discard confirmation', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.events')
        ->call('openCreateModal')
        ->call('requestCloseEventModal')
        ->assertSet('showDiscardConfirm', false)
        ->assertSet('showEventModal', false);
});
