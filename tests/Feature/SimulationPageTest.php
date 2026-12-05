<?php

use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionPacket;
use App\Models\User;

test('guests are redirected to the login page from the simulation page', function () {
    $this->get('/user/simulasi-ujian')->assertRedirect('/login');
});

test('the simulation page lists published question packets from the database', function () {
    $category = ExamCategory::factory()->create([
        'code' => 'TWK',
        'name' => 'Tes Wawasan Kebangsaan',
        'passing_grade' => 65,
        'max_score' => 150,
        'is_active' => true,
    ]);

    $packet = QuestionPacket::factory()->published()->create([
        'code' => 'PKT-DB-001',
        'name' => 'Paket Simulasi Database Pertama',
        'description' => 'Paket soal yang dikelola dari menu Bank Soal.',
        'duration_minutes' => 90,
    ]);

    $question = Question::factory()->create(['category' => $category->code]);
    $question->update(['question_packet_id' => $packet->id, 'sort_order' => 1]);

    $this->actingAs(User::factory()->create())
        ->get('/user/simulasi-ujian')
        ->assertOk()
        ->assertSee('Paket Simulasi Database Pertama')
        ->assertSee('PKT-DB-001')
        ->assertSee('90 Menit')
        ->assertSee('1 Soal')
        ->assertDontSee('Simulasi Akbar SKD CPNS 2025');
});

test('draft question packets are shown as unavailable', function () {
    QuestionPacket::factory()->draft()->create([
        'code' => 'PKT-DRAFT-01',
        'name' => 'Paket Soal Masih Draf',
    ]);

    $this->actingAs(User::factory()->create())
        ->get('/user/simulasi-ujian')
        ->assertOk()
        ->assertSee('Paket Soal Masih Draf')
        ->assertSee('Belum Tersedia')
        ->assertSee('Draf');
});

test('the simulation page can filter question packets by search and status', function () {
    QuestionPacket::factory()->published()->create(['name' => 'Paket Pencarian TWK']);
    QuestionPacket::factory()->draft()->create(['name' => 'Paket Pencarian Draf']);

    $this->actingAs(User::factory()->create());

    $this->get('/user/simulasi-ujian')
        ->assertSee('Paket Pencarian TWK')
        ->assertSee('Paket Pencarian Draf');

    $this->get('/user/simulasi-ujian?statusFilter=published')
        ->assertSee('Paket Pencarian TWK')
        ->assertDontSee('Paket Pencarian Draf');

    $this->get('/user/simulasi-ujian?search=Pencarian+Draf')
        ->assertSee('Paket Pencarian Draf')
        ->assertDontSee('Paket Pencarian TWK');
});
