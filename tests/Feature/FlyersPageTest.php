<?php

use App\Models\Flyer;
use Livewire\Volt\Volt;

test('guests are redirected to the login page from the flyers page', function () {
    $this->get('/admin/flyers')->assertRedirect('/login');
});

test('administrators can visit the flyers page', function () {
    $this->actingAs(adminUser())
        ->get('/admin/flyers')
        ->assertOk()
        ->assertSee('Manajemen Flayer');
});

test('an administrator can create a flyer from the flyers page', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.flyers')
        ->call('openCreateModal')
        ->set('flyerForm.title', 'Flyer Uji')
        ->set('flyerForm.type', 'landing')
        ->set('flyerForm.image', 'images/flyers/uji.jpg')
        ->set('flyerForm.detail_url', 'https://example.com/detail')
        ->set('flyerForm.detail_label', 'Lihat')
        ->set('flyerForm.is_active', true)
        ->call('saveFlyer')
        ->assertHasNoErrors();

    $flyer = Flyer::where('title', 'Flyer Uji')->firstOrFail();

    expect($flyer->type)->toBe('landing')
        ->and($flyer->image)->toBe('images/flyers/uji.jpg')
        ->and($flyer->detail_url)->toBe('https://example.com/detail')
        ->and($flyer->is_active)->toBeTrue();
});

test('landing flyer appears on the landing page', function () {
    Flyer::factory()->landing()->create([
        'title' => 'Flyer Landing Uji',
        'image' => 'images/flyers/landing.jpg',
        'is_active' => true,
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('Flyer Landing Uji');
});

test('member flyer shows only once per session', function () {
    Flyer::factory()->member()->create([
        'title' => 'Flyer Member Uji',
        'image' => 'images/flyers/member.jpg',
        'is_active' => true,
    ]);

    $this->actingAs(memberUserOrAdmin());

    // first request shows flyer
    $this->get('/user/dashboard-peserta')
        ->assertOk()
        ->assertSee('Flyer Member Uji');

    // second request in same session does not show
    $this->get('/user/dashboard-peserta')
        ->assertOk()
        ->assertDontSee('Flyer Member Uji');
});
