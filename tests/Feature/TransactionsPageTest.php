<?php

use App\Models\Transaction;
use Livewire\Volt\Volt;

test('guests are redirected to the login page from the transactions page', function () {
    $this->get('/admin/transactions')->assertRedirect('/login');
});

test('administrators can visit the transactions page', function () {
    $this->actingAs(adminUser())
        ->get('/admin/transactions')
        ->assertOk()
        ->assertSee('Riwayat Transaksi &amp; Manajemen Langganan', false);
});

test('the transactions page displays transactions from the database', function () {
    Transaction::factory()->paid()->create([
        'reference' => 'TRX-20260101-ABC123',
        'customer_name' => 'Peserta Transaksi Uji',
        'customer_email' => 'transaksi.uji@example.com',
        'provider_reference' => 'order-uji-123',
    ]);

    $this->actingAs(adminUser())
        ->get('/admin/transactions')
        ->assertOk()
        ->assertSee('Peserta Transaksi Uji')
        ->assertSee('TRX-20260101-ABC123')
        ->assertSee('transaksi.uji@example.com');
});

test('the search filter narrows transactions by customer name', function () {
    $this->actingAs(adminUser());

    Transaction::factory()->create(['customer_name' => 'Peserta Dicari']);
    Transaction::factory()->create(['customer_name' => 'Peserta Lain']);

    Volt::test('admin.transactions')
        ->set('search', 'Dicari')
        ->assertSee('Peserta Dicari')
        ->assertDontSee('Peserta Lain');
});

test('the status tab filters transactions that failed or expired', function () {
    $this->actingAs(adminUser());

    Transaction::factory()->paid()->create(['customer_name' => 'Transaksi Lunas']);
    Transaction::factory()->expired()->create(['customer_name' => 'Transaksi Kedaluwarsa']);

    Volt::test('admin.transactions')
        ->call('setStatus', 'failed')
        ->assertSee('Transaksi Kedaluwarsa')
        ->assertDontSee('Transaksi Lunas');
});

test('an administrator can open the transaction detail modal', function () {
    $this->actingAs(adminUser());

    $transaction = Transaction::factory()->paid()->create([
        'provider_reference' => 'order-detail-999',
    ]);

    Volt::test('admin.transactions')
        ->call('openDetailModal', $transaction->id)
        ->assertSet('showDetailModal', true)
        ->assertSee('order-detail-999');

    Volt::test('admin.transactions')
        ->call('openDetailModal', $transaction->id)
        ->call('closeDetailModal')
        ->assertSet('showDetailModal', false)
        ->assertSet('detailTransactionId', null);
});
