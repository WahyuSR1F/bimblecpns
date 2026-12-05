<?php

use App\Models\ExamAttempt;
use App\Models\Participant;
use App\Models\User;
use Livewire\Volt\Volt;

test('guests are redirected to the login page from the national leaderboard', function () {
    $this->get('/user/leaderboard-nasional')->assertRedirect('/login');
});

test('members see national participants ranked by total SKD score', function () {
    Participant::factory()->create([
        'name' => 'Dita Anggraini',
        'tier' => 'gold',
        'target_agency' => 'Badan Pemeriksa Keuangan (BPK)',
        'target_position' => 'Pemeriksa Ahli Pertama',
        'twk_score' => 120,
        'tiu_score' => 150,
        'tkp_score' => 198,
    ]);

    Participant::factory()->create([
        'name' => 'Dedi Permana',
        'tier' => 'bronze',
        'target_agency' => 'Kejaksaan Agung RI',
        'target_position' => 'Pengelola Penanganan Perkara',
        'twk_score' => 80,
        'tiu_score' => 135,
        'tkp_score' => 150,
    ]);

    Participant::factory()->create([
        'name' => 'Peserta Suspended',
        'status' => 'suspended',
        'twk_score' => 150,
        'tiu_score' => 175,
        'tkp_score' => 225,
    ]);

    $this->actingAs(User::factory()->create())
        ->get('/user/leaderboard-nasional')
        ->assertOk()
        ->assertSee('Leaderboard Nasional')
        ->assertSee('Peringkat Nasional SKD')
        ->assertSeeInOrder(['Dita Anggraini', 'Dedi Permana'])
        ->assertSee('468')
        ->assertSee('Lolos PG')
        ->assertSee('Belum PG')
        ->assertDontSee('Peserta Suspended')
        ->assertSee(route('member.leaderboard'), false);
});

test('the national leaderboard can be filtered by search, agency, and tier', function () {
    Participant::factory()->create([
        'name' => 'Rizky Kemenkeu',
        'tier' => 'gold',
        'target_agency' => 'Kementerian Keuangan',
        'target_position' => 'Analis Kebijakan Pajak',
    ]);

    Participant::factory()->create([
        'name' => 'Bagus Kejaksaan',
        'tier' => 'silver',
        'target_agency' => 'Kejaksaan Agung RI',
        'target_position' => 'Jaksa Ahli Pertama',
    ]);

    $this->actingAs(User::factory()->create());

    Volt::test('member.leaderboard')
        ->set('search', 'Bagus')
        ->assertSee('Bagus Kejaksaan')
        ->assertDontSee('Rizky Kemenkeu');

    Volt::test('member.leaderboard')
        ->set('agency', 'Kementerian Keuangan')
        ->assertSee('Rizky Kemenkeu')
        ->assertDontSee('Bagus Kejaksaan');

    Volt::test('member.leaderboard')
        ->set('tier', 'silver')
        ->assertSee('Bagus Kejaksaan')
        ->assertDontSee('Rizky Kemenkeu');
});

test('the leaderboard shows an empty state when no participant matches the filter', function () {
    Participant::factory()->create(['name' => 'Peserta Lain']);

    $this->actingAs(User::factory()->create());

    Volt::test('member.leaderboard')
        ->set('search', 'Tidak Ada Namanya')
        ->assertSee('Tidak ada peserta yang cocok')
        ->assertSee('Reset Filter')
        ->assertDontSee('Peserta Lain');
});

test('the position card compares the best tryout score with national participants', function () {
    Participant::factory()->create([
        'name' => 'Peringkat Teratas',
        'twk_score' => 130,
        'tiu_score' => 150,
        'tkp_score' => 200,
    ]);

    Participant::factory()->create([
        'name' => 'Peringkat Kedua',
        'twk_score' => 100,
        'tiu_score' => 120,
        'tkp_score' => 130,
    ]);

    $member = User::factory()->create();

    ExamAttempt::factory()->create([
        'user_id' => $member->id,
        'title' => 'Tryout Terbaik Saya',
        'twk_score' => 110,
        'tiu_score' => 120,
        'tkp_score' => 120,
        'completed_at' => now(),
    ]);

    $this->actingAs($member)
        ->get('/user/leaderboard-nasional')
        ->assertOk()
        ->assertSee('Posisi Kamu')
        ->assertSee('#2')
        ->assertSee('Dari 3 peserta • Skor 350', false);
});

test('members without a completed tryout are invited to see their position', function () {
    Participant::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get('/user/leaderboard-nasional')
        ->assertOk()
        ->assertSee('Posisi Kamu')
        ->assertSee('Selesaikan tryout')
        ->assertDontSee('Dari 1 peserta');
});
