<?php

use App\Models\Package;
use Livewire\Volt\Volt;

test('guests are redirected to the login page from the packages page', function () {
    $this->get('/admin/packages')->assertRedirect('/login');
});

test('administrators can visit the packages page', function () {
    $this->actingAs(adminUser())
        ->get('/admin/packages')
        ->assertOk()
        ->assertSee('Manajemen Paket Bimbingan Belajar');
});

test('the packages page displays packages from the database', function () {
    Package::factory()->active()->create([
        'code' => 'PKT-DB-001',
        'name' => 'Paket Uji Database',
        'tagline' => 'Terhubung ke katalog',
        'price' => 123000,
    ]);

    $this->actingAs(adminUser())
        ->get('/admin/packages')
        ->assertOk()
        ->assertSee('Paket Uji Database')
        ->assertSee('PKT-DB-001')
        ->assertSee('Terhubung ke katalog')
        ->assertSee('Rp 123.000');
});

test('an administrator can create a package from the packages page', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.packages')
        ->call('openCreateModal')
        ->set('packageForm.code', 'PKT-NEW-001')
        ->set('packageForm.slug', 'paket-baru')
        ->set('packageForm.name', 'Paket Baru')
        ->set('packageForm.tagline', 'Tagline baru')
        ->set('packageForm.category', 'skd_cpns')
        ->set('packageForm.price', 150000)
        ->set('packageForm.status', 'active')
        ->set('packageForm.validity_days', 180)
        ->call('savePackage')
        ->assertHasNoErrors();

    $package = Package::where('code', 'PKT-NEW-001')->firstOrFail();

    expect($package->name)->toBe('Paket Baru')
        ->and($package->slug)->toBe('paket-baru')
        ->and($package->status)->toBe('active')
        ->and($package->price)->toBe(150000);
});

test('an administrator can update a package from the packages page', function () {
    $this->actingAs(adminUser());

    $package = Package::factory()->create([
        'code' => 'PKT-UPD-001',
        'slug' => 'paket-lama',
        'name' => 'Paket Lama',
        'status' => 'draft',
        'price' => 99000,
    ]);

    Volt::test('admin.packages')
        ->call('openEditModal', $package->id)
        ->set('packageForm.name', 'Paket Diperbarui')
        ->set('packageForm.status', 'active')
        ->set('packageForm.price', 199000)
        ->call('savePackage')
        ->assertHasNoErrors();

    $package->refresh();

    expect($package->name)->toBe('Paket Diperbarui')
        ->and($package->status)->toBe('active')
        ->and($package->price)->toBe(199000);
});

test('closing a dirty create package modal asks for discard confirmation', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.packages')
        ->call('openCreateModal')
        ->set('packageForm.name', 'Paket Belum Disimpan')
        ->call('requestClosePackageModal', true)
        ->assertSet('showDiscardConfirm', true)
        ->assertSet('showPackageModal', true);
});

test('closing a dirty edit package modal asks for discard confirmation', function () {
    $this->actingAs(adminUser());

    $package = Package::factory()->create();

    Volt::test('admin.packages')
        ->call('openEditModal', $package->id)
        ->set('packageForm.name', 'Nama Berubah')
        ->call('requestClosePackageModal', true)
        ->assertSet('showDiscardConfirm', true)
        ->assertSet('showPackageModal', true);
});

test('continuing to edit keeps the package modal open with its input', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.packages')
        ->call('openCreateModal')
        ->set('packageForm.name', 'Paket Belum Disimpan')
        ->call('requestClosePackageModal', true)
        ->call('cancelDiscardPackageForm')
        ->assertSet('showDiscardConfirm', false)
        ->assertSet('showPackageModal', true)
        ->assertSet('packageForm.name', 'Paket Belum Disimpan');
});

test('discarding a dirty package form closes the modal', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.packages')
        ->call('openCreateModal')
        ->set('packageForm.name', 'Paket Belum Disimpan')
        ->call('requestClosePackageModal', true)
        ->call('confirmDiscardPackageForm')
        ->assertSet('showDiscardConfirm', false)
        ->assertSet('showPackageModal', false);
});

test('closing a clean package modal does not ask for discard confirmation', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.packages')
        ->call('openCreateModal')
        ->call('requestClosePackageModal')
        ->assertSet('showDiscardConfirm', false)
        ->assertSet('showPackageModal', false);
});
