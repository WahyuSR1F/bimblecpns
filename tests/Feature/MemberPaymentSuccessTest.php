<?php

use App\Models\User;

test('guests are redirected to the login page from the payment success page', function () {
    $this->get('/user/paket-belajar/silver/pembayaran-berhasil')->assertRedirect('/login');
});

test('members see the activation receipt for the purchased package', function () {
    $this->actingAs(User::factory()->create(['name' => 'Muhammad Rizky', 'phone' => '081234567890']))
        ->get('/user/paket-belajar/silver/pembayaran-berhasil')
        ->assertOk()
        ->assertSee('Pembayaran Berhasil Diverifikasi!')
        ->assertSee('Silver Intensif')
        ->assertSee('Fasilitas &amp; Paket Belajar yang Telah Aktif', false)
        ->assertSee('3 Langkah Cepat Memulai Belajar')
        ->assertSee('Kuitansi Resmi Ringkas')
        ->assertSee('PEJUANGASN')
        ->assertSee('Rp 349.000')
        ->assertSee('Rp 179.000')
        ->assertSee('Terverifikasi')
        ->assertSee('180 Hari')
        ->assertSee('data-motion-page', false);
});

test('payment success is not available for unknown packages', function () {
    $this->actingAs(User::factory()->create())
        ->get('/user/paket-belajar/platinum/pembayaran-berhasil')
        ->assertNotFound();
});

test('the checkout button links to the payment success page', function () {
    $this->actingAs(User::factory()->create())
        ->get('/user/paket-belajar/bronze/checkout')
        ->assertOk()
        ->assertSee('/user/paket-belajar/bronze/pembayaran-berhasil', false);
});
