<?php

use App\Models\Event;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\Transaction;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get('/admin/dashboard');
    $response->assertRedirect('/login');
});

test('administrators can visit the dashboard', function () {
    $this->actingAs(adminUser());

    $response = $this->get('/admin/dashboard');
    $response->assertStatus(200);
});

test('the dashboard aggregates its figures from the database', function () {
    $this->actingAs(adminUser());

    ExamCategory::factory()->create(['code' => 'TWK', 'passing_grade' => 65, 'max_score' => 150, 'sort_order' => 1]);
    ExamCategory::factory()->create(['code' => 'TIU', 'passing_grade' => 80, 'max_score' => 175, 'sort_order' => 2]);
    ExamCategory::factory()->create(['code' => 'TKP', 'passing_grade' => 166, 'max_score' => 225, 'sort_order' => 3]);

    $member = User::factory()->create(['name' => 'Peserta Uji Coba', 'target_agency' => 'Kemenkeu RI']);

    ExamAttempt::factory()->for($member)->create([
        'title' => 'Simulasi SKD Nasional',
        'twk_score' => 100,
        'tiu_score' => 120,
        'tkp_score' => 190,
        'twk_max' => 150,
        'tiu_max' => 175,
        'tkp_max' => 225,
        'duration_seconds' => 3600,
        'completed_at' => now(),
    ]);

    ExamAttempt::factory()->for($member)->create([
        'title' => 'Simulasi SKD Remedial',
        'twk_score' => 60,
        'tiu_score' => 70,
        'tkp_score' => 150,
        'completed_at' => now()->subDay(),
    ]);

    Transaction::factory()->paid()->create(['total_amount' => 179000]);

    Event::factory()->create([
        'title' => 'Tryout Akbar Live Nasional',
        'status' => 'live',
        'quota' => 5000,
        'highest_score' => 468,
    ]);

    $this->get('/admin/dashboard')
        ->assertOk()
        ->assertSee('Peserta Uji Coba')
        ->assertSee('Kemenkeu RI')
        ->assertSee('Simulasi SKD Nasional')
        ->assertSee('Tryout Akbar Live Nasional')
        ->assertSee('Rp 179.000')
        ->assertSee('Passing Grade: 311')
        ->assertSee('Lolos Passing Grade')
        ->assertSee('2 Sesi');
});
