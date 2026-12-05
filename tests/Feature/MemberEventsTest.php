<?php

use App\Models\Event;
use App\Models\User;

test('guests are redirected to the login page from the member events page', function () {
    $this->get('/user/event-challenge')->assertRedirect('/login');
});

test('members see every active event and challenge', function () {
    Event::factory()->create([
        'title' => 'Tryout Akbar Aktif Pertama',
        'slug' => 'tryout-akbar-aktif-pertama',
        'status' => 'live',
        'category' => 'skd_cpns',
        'access' => 'free',
        'description' => 'Challenge simulasi SKD nasional untuk seluruh peserta.',
        'prize' => 'Beasiswa Rp 10 Juta',
        'quota' => 1000,
        'participants_count' => 250,
        'ends_at' => now()->addDays(2),
    ]);

    Event::factory()->create([
        'title' => 'Tryout Akbar Aktif Kedua',
        'slug' => 'tryout-akbar-aktif-kedua',
        'status' => 'live',
        'ends_at' => now()->addDay(),
    ]);

    Event::factory()->create(['title' => 'Event Masih Draf', 'status' => 'draft']);
    Event::factory()->create(['title' => 'Event Akan Datang', 'status' => 'upcoming']);
    Event::factory()->create(['title' => 'Event Sudah Selesai', 'status' => 'finished']);

    $this->actingAs(User::factory()->create());
    User::factory()->create();

    $this->get('/user/event-challenge')
        ->assertOk()
        ->assertSee('Event &amp; Challenge Aktif', false)
        ->assertSee('Tryout Akbar Aktif Pertama')
        ->assertSee('Tryout Akbar Aktif Kedua')
        ->assertSee('Beasiswa Rp 10 Juta')
        ->assertSee('2 / 1.000')
        ->assertSee('Berakhir 2 Hari Lagi')
        ->assertDontSee('Event Masih Draf')
        ->assertDontSee('Event Akan Datang')
        ->assertDontSee('Event Sudah Selesai')
        ->assertDontSee('Belum ada event atau challenge aktif');
});

test('the events page shows an empty state when no event is active', function () {
    Event::factory()->create(['status' => 'upcoming']);

    $this->actingAs(User::factory()->create())
        ->get('/user/event-challenge')
        ->assertOk()
        ->assertSee('Belum ada event atau challenge aktif')
        ->assertSee('Latihan lewat Simulasi');
});
