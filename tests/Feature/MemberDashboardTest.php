<?php

use App\Models\Event;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\Participant;
use App\Models\User;

test('guests are redirected to the login page from the member dashboard', function () {
    $this->get('/user/dashboard-peserta')->assertRedirect('/login');
});

test('members see their dashboard with the menu below the navbar', function () {
    $this->actingAs(User::factory()->create(['name' => 'Muhammad Rizky']))
        ->get('/user/dashboard-peserta')
        ->assertOk()
        ->assertSee('Selamat Datang Kembali, Muhammad Rizky')
        ->assertSee('Tren Nilai 6 Tryout Terakhir')
        ->assertSee('Skor Terakhir Tryout')
        ->assertSee('Belum ada riwayat tryout')
        ->assertSee('Belum diatur')
        ->assertSee('AI Diagnosa Kelemahan')
        ->assertSee('Menu peserta', false)
        ->assertSee('Katalog Paket')
        ->assertSee('Portal Peserta CPNS')
        ->assertSee('Pusat Bantuan &amp; Helpdesk', false)
        ->assertSee('Belum ada challenge aktif')
        ->assertSee(route('member.packages'), false);
});

test('the dashboard summarises the member\'s latest tryout from the database', function () {
    ExamCategory::factory()->create(['code' => 'TWK', 'name' => 'Tes Wawasan Kebangsaan', 'passing_grade' => 65, 'max_score' => 150, 'sort_order' => 1]);
    ExamCategory::factory()->create(['code' => 'TIU', 'name' => 'Tes Intelegensi Umum', 'passing_grade' => 80, 'max_score' => 175, 'sort_order' => 2]);
    ExamCategory::factory()->create(['code' => 'TKP', 'name' => 'Tes Karakteristik Pribadi', 'passing_grade' => 166, 'max_score' => 225, 'sort_order' => 3]);

    $user = User::factory()->create(['name' => 'Sari Dewi', 'target_agency' => 'Kemenkeu RI']);

    Participant::factory()->create([
        'email' => $user->email,
        'name' => $user->name,
        'tier' => 'silver',
        'target_agency' => 'Kemenkeu RI',
        'target_position' => 'Analis Kebijakan Pajak',
        'active_until' => now()->addMonths(3),
        'twk_score' => 300,
        'tiu_score' => 0,
        'tkp_score' => 0,
    ]);

    ExamAttempt::factory()->for($user)->create([
        'title' => 'Tryout Diagnostik Awal',
        'twk_score' => 100,
        'tiu_score' => 120,
        'tkp_score' => 190,
        'twk_correct' => 20,
        'tiu_correct' => 24,
        'tkp_correct' => 30,
        'twk_total' => 30,
        'tiu_total' => 35,
        'tkp_total' => 45,
        'total_questions' => 110,
        'answered_questions' => 105,
        'correct_answers' => 74,
        'completed_at' => now()->subDay(),
    ]);

    $this->actingAs($user)
        ->get('/user/dashboard-peserta')
        ->assertOk()
        ->assertSee('410')
        ->assertSee('67,3%')
        ->assertSee('Tryout Diagnostik Awal')
        ->assertSee('Kemenkeu RI — Analis Kebijakan Pajak')
        ->assertSee('Paket Silver')
        ->assertSee('TWK: <b class="text-slate-800 font-mono">100</b>/65', false)
        ->assertSee('Aman (+35)')
        ->assertSee('Rata-rata 1 Tryout')
        ->assertSee('Skor terbaik 410');
});

test('the dashboard shows only active events as live challenges', function () {
    Event::factory()->create([
        'title' => 'Tryout Akbar Aktif Nasional',
        'status' => 'live',
        'quota' => 1000,
        'participants_count' => 250,
        'ends_at' => now()->addDays(3),
    ]);

    Event::factory()->create([
        'title' => 'Tryout Akbar Masih Draf',
        'status' => 'draft',
    ]);

    Event::factory()->create([
        'title' => 'Tryout Akbar Akan Datang',
        'status' => 'upcoming',
    ]);

    $this->actingAs(User::factory()->create())
        ->get('/user/dashboard-peserta')
        ->assertOk()
        ->assertSee('Tryout Akbar Aktif Nasional')
        ->assertSee('1 / 1.000 Peserta')
        ->assertSee('Berakhir 3 Hari Lagi')
        ->assertSee('Lihat Detail Challenge')
        ->assertSee(route('member.events'), false)
        ->assertDontSee('Tryout Akbar Masih Draf')
        ->assertDontSee('Tryout Akbar Akan Datang')
        ->assertDontSee('Belum ada challenge aktif');
});

test('the payment success page links to the member dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get('/user/paket-belajar/silver/pembayaran-berhasil')
        ->assertOk()
        ->assertSee(route('member.dashboard'), false)
        ->assertSee('Lanjut ke Dashboard Peserta');
});
