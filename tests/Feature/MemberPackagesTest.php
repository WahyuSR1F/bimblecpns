<?php

use App\Models\Participant;
use App\Models\User;

test('guests can browse the standalone packages page and are invited to register', function () {
    $this->get('/paket-belajar')
        ->assertOk()
        ->assertSee('Pilih Paket Belajar Sesuai Target NIP CPNS 2025')
        ->assertSee('Belum punya paket? Mulai dari Paket Free.')
        ->assertSee('href="'.route('register').'"', false)
        ->assertSee('href="'.route('login').'"', false)
        ->assertDontSee('Posisi Paket Kamu Saat Ini')
        ->assertDontSee('PAKET AKTIF KAMU')
        ->assertDontSee(route('member.checkout', 'silver'), false);
});

test('the free package links straight to the dashboard while paid packages link to checkout', function () {
    $this->actingAs(User::factory()->create())
        ->get('/paket-belajar')
        ->assertOk()
        ->assertSee('href="'.route('member.dashboard').'"', false)
        ->assertSee('href="'.route('member.checkout', 'silver').'"', false)
        ->assertDontSee('#matriks-paket', false);
});

test('members without a participant package start on the free tier and are offered an upgrade', function () {
    $this->actingAs(User::factory()->create())
        ->get('/paket-belajar')
        ->assertOk()
        ->assertSee('Posisi Paket Kamu Saat Ini')
        ->assertSee('Tingkat 1 dari 4')
        ->assertSee('PAKET AKTIF KAMU')
        ->assertSee('Buka fitur Paket Bronze dan naikkan peluang lolosmu.')
        ->assertSee('href="'.route('member.checkout', 'bronze').'"', false);
});

test('the active participant package is highlighted and the next tier is advertised as an upgrade', function () {
    $user = User::factory()->create(['email' => 'salsa@example.com']);

    Participant::factory()->create(['email' => 'salsa@example.com', 'tier' => 'silver']);

    $this->actingAs($user)
        ->get('/paket-belajar')
        ->assertOk()
        ->assertSee('Silver Intensif')
        ->assertSee('Tingkat 3 dari 4')
        ->assertSee('Buka fitur Gold VIP Eksekutif dan naikkan peluang lolosmu.')
        ->assertSee('href="'.route('member.checkout', 'gold').'"', false)
        ->assertSee('Paket Aktif — Masuk Dashboard');
});

test('members on the top tier see their package instead of an upgrade offer', function () {
    $user = User::factory()->create(['email' => 'gold@example.com']);

    Participant::factory()->gold()->create(['email' => 'gold@example.com']);

    $this->actingAs($user)
        ->get('/paket-belajar')
        ->assertOk()
        ->assertSee('Kamu sudah di Gold VIP Eksekutif, paket paling lengkap.')
        ->assertDontSee('Rekomendasi Upgrade');
});

test('members can visit the packages page', function () {
    $this->actingAs(User::factory()->create())
        ->get('/paket-belajar')
        ->assertOk()
        ->assertSee('Pilih Paket Belajar Sesuai Target NIP CPNS 2025')
        ->assertSee('Komparasi Detail Fasilitas Paket')
        ->assertSee('Sisa Trial: 1x Tryout')
        ->assertSee('Rp 179.000')
        ->assertSee('data-motion-page', false)
        ->assertSee('data-reveal-group', false);
});
