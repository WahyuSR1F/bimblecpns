<?php

use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionPacket;
use App\Models\User;
use Livewire\Livewire;

test('guests are redirected to the login page from the discussion page', function () {
    $this->get('/user/pembahasan-soal')->assertRedirect('/login');
});

test('the discussion page lists published question packets from the database', function () {
    ExamCategory::factory()->create([
        'code' => 'TWK',
        'name' => 'Tes Wawasan Kebangsaan',
        'passing_grade' => 65,
        'max_score' => 150,
        'is_active' => true,
    ]);

    $packet = QuestionPacket::factory()->published()->create([
        'code' => 'PKT-BAHAS-001',
        'name' => 'Paket Pembahasan Database',
        'duration_minutes' => 90,
    ]);

    $question = Question::factory()->create(['category' => 'TWK']);
    $question->update(['question_packet_id' => $packet->id, 'sort_order' => 1]);

    $this->actingAs(User::factory()->create())
        ->get('/user/pembahasan-soal')
        ->assertOk()
        ->assertSee('Paket Pembahasan Database')
        ->assertSee('PKT-BAHAS-001')
        ->assertSee('1 Butir Soal')
        ->assertSee('90 Menit')
        ->assertSee('65 Poin')
        ->assertDontSee('Tryout Akbar CPNS Nasional — Edisi Sumpah Pemuda 2024');
});

test('draft question packets are not shown on the discussion page', function () {
    QuestionPacket::factory()->draft()->create([
        'code' => 'PKT-BAHAS-DRAFT',
        'name' => 'Paket Bahas Masih Draf',
    ]);

    $this->actingAs(User::factory()->create())
        ->get('/user/pembahasan-soal')
        ->assertOk()
        ->assertDontSee('Paket Bahas Masih Draf')
        ->assertSee('Belum ada paket soal yang bisa dibahas');
});

test('the discussion page filters question packets by search', function () {
    QuestionPacket::factory()->published()->create(['name' => 'Paket Pancasila']);
    QuestionPacket::factory()->published()->create(['name' => 'Paket Numerik']);

    $this->actingAs(User::factory()->create());

    $this->get('/user/pembahasan-soal')
        ->assertSee('Paket Pancasila')
        ->assertSee('Paket Numerik');

    $this->get('/user/pembahasan-soal?search=Numerik')
        ->assertSee('Paket Numerik')
        ->assertDontSee('Paket Pancasila');
});

test('the review modal shows the answer key and explanation of the packet questions', function () {
    $this->actingAs(User::factory()->create());

    $packet = QuestionPacket::factory()->published()->create([
        'name' => 'Paket Modal Pembahasan',
    ]);

    $question = Question::factory()->create([
        'category' => 'TIU',
        'text' => 'Deret 3, 6, 11, 18, 27, ...',
        'answer_key' => 'C',
        'explanation' => 'Selisih bertambah dua setiap langkahnya.',
        'options' => ['A' => '34', 'B' => '36', 'C' => '38', 'D' => '40', 'E' => '42'],
    ]);

    $question->update(['question_packet_id' => $packet->id, 'sort_order' => 1]);

    Livewire::test('member.discussions')
        ->call('openReview', $packet->id)
        ->assertSet('reviewPacketId', $packet->id)
        ->assertSee('Pembahasan Soal — Paket Modal Pembahasan')
        ->assertSee('Deret 3, 6, 11, 18, 27, ...')
        ->assertSee('Selisih bertambah dua setiap langkahnya.')
        ->call('closeReview')
        ->assertSet('reviewPacketId', null);
});
