<?php

use App\Models\Participant;
use App\Models\QuestionPacket;
use App\Models\User;

test('the sidebar hides package badges when the member has no database data', function () {
    $this->actingAs(User::factory()->create())
        ->get('/user/dashboard-peserta')
        ->assertOk()
        ->assertDontSee('110 Soal')
        ->assertDontSee('60%')
        ->assertDontSee('Server BKN CAT');
});

test('the sidebar shows the active package and published packet count from the database', function () {
    $user = User::factory()->create();

    Participant::factory()->create([
        'email' => $user->email,
        'tier' => 'gold',
        'status' => 'active',
        'active_until' => now()->addDays(30),
    ]);

    QuestionPacket::factory()->published()->create();

    $this->actingAs($user)
        ->get('/user/dashboard-peserta')
        ->assertOk()
        ->assertDontSee('110 Soal')
        ->assertSee('Paket Gold')
        ->assertSee('30 hari')
        ->assertSee('1 Paket');
});

test('the sidebar hides the package once it has expired', function () {
    $user = User::factory()->create();

    Participant::factory()->create([
        'email' => $user->email,
        'tier' => 'silver',
        'status' => 'active',
        'active_until' => now()->subDay(),
    ]);

    $this->actingAs($user)
        ->get('/user/dashboard-peserta')
        ->assertOk()
        ->assertDontSee('30 hari');
});

test('the sidebar locks the WhatsApp community for free members', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/user/dashboard-peserta')
        ->assertOk()
        ->assertSee('Komunitas WhatsApp')
        ->assertSee('Terkunci');
});

test('the sidebar unlocks the WhatsApp community for active paid members', function () {
    $user = User::factory()->create();

    Participant::factory()->create([
        'email' => $user->email,
        'tier' => 'gold',
        'status' => 'active',
        'active_until' => now()->addDays(30),
    ]);

    $this->actingAs($user)
        ->get('/user/dashboard-peserta')
        ->assertOk()
        ->assertSee('Komunitas WhatsApp')
        ->assertDontSee('Terkunci');
});
