<?php

test('guests are redirected to the login page from the reports page', function () {
    $this->get('/admin/reports')->assertRedirect('/login');
});

test('administrators can visit the reports page', function () {
    $this->actingAs(adminUser())
        ->get('/admin/reports')
        ->assertOk()
        ->assertSee('Laporan &amp; Analitik', false);
});
