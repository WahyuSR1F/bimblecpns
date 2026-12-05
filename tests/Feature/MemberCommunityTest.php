<?php

use App\Models\Participant;
use App\Models\User;

test('free members see the WhatsApp community as locked', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/user/komunitas-whatsapp')
        ->assertOk()
        ->assertSee('Komunitas WhatsApp Terkunci')
        ->assertSee('Lihat Paket Belajar')
        ->assertDontSee('Gabung Grup WhatsApp VIP Gold');
});

test('trial members see the WhatsApp community as locked', function () {
    $user = User::factory()->create();

    Participant::factory()->create([
        'email' => $user->email,
        'tier' => 'trial',
        'status' => 'active',
        'active_until' => now()->addDays(7),
    ]);

    $this->actingAs($user)
        ->get('/user/komunitas-whatsapp')
        ->assertOk()
        ->assertSee('Komunitas WhatsApp Terkunci')
        ->assertDontSee('Gabung Grup WhatsApp VIP Gold');
});

test('active paid members can access the WhatsApp community', function () {
    $user = User::factory()->create();

    Participant::factory()->create([
        'email' => $user->email,
        'tier' => 'gold',
        'status' => 'active',
        'active_until' => now()->addDays(30),
    ]);

    $this->actingAs($user)
        ->get('/user/komunitas-whatsapp')
        ->assertOk()
        ->assertSee('Gabung Grup WhatsApp VIP Gold')
        ->assertDontSee('Komunitas WhatsApp Terkunci');
});
