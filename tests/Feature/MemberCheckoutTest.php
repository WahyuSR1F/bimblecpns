<?php

use App\Models\User;
use Livewire\Volt\Volt;

test('free packages skip checkout and go straight to the dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get('/user/paket-belajar/free/checkout')
        ->assertRedirect('/user/dashboard-peserta');
});

test('guests are redirected to the login page from the checkout page', function () {
    $this->get('/user/paket-belajar/silver/checkout')->assertRedirect('/login');
});

test('members see the payment confirmation for the selected package', function () {
    $this->actingAs(User::factory()->create())
        ->get('/user/paket-belajar/silver/checkout')
        ->assertOk()
        ->assertSee('Checkout Pembayaran')
        ->assertSee('Silver Intensif')
        ->assertSee('Persiapan Intensif')
        ->assertSee('Ringkasan Pesanan')
        ->assertSee('Rp 179.000')
        ->assertSee('PEJUANGASN')
        ->assertSee('Berhasil Aktif!')
        ->assertSee('bg-surface text-on-surface', false);
});

test('checkout is not available for unknown packages', function () {
    $this->actingAs(User::factory()->create())
        ->get('/user/paket-belajar/platinum/checkout')
        ->assertNotFound();
});

test('voucher codes can be removed and re-applied', function () {
    $this->actingAs(User::factory()->create());

    Volt::test('member.checkout', ['plan' => 'bronze'])
        ->assertSet('voucherApplied', true)
        ->call('removeVoucher')
        ->assertSet('voucherApplied', false)
        ->assertSee('Rp 199.000')
        ->set('voucherCode', 'pejuangasn')
        ->call('applyVoucher')
        ->assertSet('voucherApplied', true)
        ->assertSet('voucherError', null);
});

test('unknown voucher codes are rejected', function () {
    $this->actingAs(User::factory()->create());

    Volt::test('member.checkout', ['plan' => 'bronze'])
        ->set('voucherCode', 'SALAH')
        ->call('applyVoucher')
        ->assertSet('voucherError', 'Kode voucher tidak dikenali atau sudah kedaluwarsa.');
});
