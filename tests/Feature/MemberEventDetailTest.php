<?php

use App\Models\Event;
use App\Models\User;

test('guests are redirected to the login page from the event detail page', function () {
    $event = Event::factory()->create(['status' => 'live']);

    $this->get('/user/event-challenge/'.$event->slug)->assertRedirect('/login');
});

test('members see the event detail and are automatically registered as participants', function () {
    $event = Event::factory()->create([
        'title' => 'Tryout Akbar Detail',
        'slug' => 'tryout-akbar-detail',
        'status' => 'live',
        'description' => 'Deskripsi lengkap event untuk peserta.',
        'prize' => 'Beasiswa Rp 10 Juta',
        'quota' => 1000,
        'participants_count' => 250,
    ]);

    $this->actingAs(User::factory()->create())
        ->get('/user/event-challenge/'.$event->slug)
        ->assertOk()
        ->assertSee('Tryout Akbar Detail')
        ->assertSee('Deskripsi lengkap event untuk peserta.')
        ->assertSee('Beasiswa Rp 10 Juta')
        ->assertSee('Anda otomatis terdaftar')
        ->assertSee('Masuk Ruang Ujian')
        ->assertDontSee('Daftar Sebagai Peserta')
        ->assertSee('1 / 1.000');
});

test('an event that is not live yet has no exam room button', function () {
    $event = Event::factory()->create([
        'status' => 'upcoming',
    ]);

    $this->actingAs(User::factory()->create())
        ->get('/user/event-challenge/'.$event->slug)
        ->assertOk()
        ->assertSee('Anda otomatis terdaftar')
        ->assertSee('Event Belum Berlangsung')
        ->assertDontSee('Masuk Ruang Ujian')
        ->assertDontSee('Daftar Sebagai Peserta');
});
