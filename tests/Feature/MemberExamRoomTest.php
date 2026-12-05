<?php

use App\Models\Question;
use App\Models\QuestionPacket;
use App\Models\User;

test('guests are redirected to the login page from the exam room', function () {
    $this->get('/user/ruang-ujian')->assertRedirect('/login');
});

test('members see the full screen exam room with navigation and timer', function () {
    $this->actingAs(User::factory()->create(['name' => 'Muhammad Rizky']))
        ->get('/user/ruang-ujian?paket=0&judul=Simulasi+Ujian+SKD+CPNS+2025')
        ->assertOk()
        ->assertSee('Ruang Ujian CAT')
        ->assertSee('Navigasi Nomor Soal')
        ->assertSee('Terhubung CAT-BKN Server 01')
        ->assertSee('Sisa Waktu')
        ->assertSee('Anda keluar dari ujian')
        ->assertSee('Kumpulkan &amp; Lihat Nilai', false)
        ->assertSee('Muhammad Rizky');
});

test('an empty bank soal packet shows an empty state instead of demo questions', function () {
    $packet = QuestionPacket::factory()->published()->create([
        'code' => 'PKT-SKD-KOSONG',
        'name' => 'Paket Tryout Kosong',
    ]);

    $this->actingAs(User::factory()->create())
        ->get('/user/ruang-ujian?paket='.$packet->id.'&judul='.urlencode($packet->name))
        ->assertOk()
        ->assertSee('Paket soal belum memiliki soal')
        ->assertSee('PKT-SKD-KOSONG')
        ->assertDontSee('Navigasi Nomor Soal')
        ->assertDontSee('Dalam rangka mewujudkan tata kelola pemerintahan yang berintegritas');
});

test('the exam room takes its questions from the selected bank soal packet', function () {
    $packet = QuestionPacket::factory()->published()->create([
        'code' => 'PKT-SKD-TEST',
        'name' => 'Paket Tryout Bank Soal',
        'duration_minutes' => 90,
    ]);

    $question = Question::factory()->create([
        'category' => 'TWK',
        'subtopic' => 'Integritas ASN',
        'text' => 'Stimulus asli dari bank soal tentang integritas ASN.',
    ]);

    $question->update(['question_packet_id' => $packet->id, 'sort_order' => 1]);

    $this->actingAs(User::factory()->create())
        ->get('/user/ruang-ujian?paket='.$packet->id.'&judul='.urlencode($packet->name))
        ->assertOk()
        ->assertSee('Stimulus asli dari bank soal tentang integritas ASN.')
        ->assertSee('Integritas ASN')
        ->assertSee('PKT-SKD-TEST')
        ->assertSee('Timer 90 menit')
        ->assertSee('Semua (1)')
        ->assertDontSee('Dalam rangka mewujudkan tata kelola pemerintahan yang berintegritas');
});
