<?php

use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\QuestionPacket;
use App\Models\User;
use Livewire\Volt\Volt;

test('guests are redirected to the login page from the results page', function () {
    $this->get('/user/hasil-analisis')->assertRedirect('/login');
});

test('members without a completed tryout see the empty state', function () {
    $this->actingAs(User::factory()->create())
        ->get('/user/hasil-analisis')
        ->assertOk()
        ->assertSee('Belum ada tryout yang dikerjakan')
        ->assertSee('Pilih Paket Tryout')
        ->assertDontSee('Daftar Riwayat Simulasi yang Sudah Dikerjakan');
});

test('the results page shows the analysis of completed tryouts', function () {
    $user = User::factory()->create();

    ExamAttempt::factory()->create([
        'user_id' => $user->id,
        'title' => 'Paket Tryout Bank Soal',
        'twk_score' => 70,
        'tiu_score' => 90,
        'tkp_score' => 180,
        'twk_max' => 150,
        'tiu_max' => 175,
        'tkp_max' => 225,
        'correct_answers' => 68,
        'total_questions' => 110,
        'duration_seconds' => 85 * 60,
    ]);

    $this->actingAs($user)
        ->get('/user/hasil-analisis')
        ->assertOk()
        ->assertSee('Paket Tryout Bank Soal')
        ->assertSee('Daftar Riwayat Simulasi yang Sudah Dikerjakan')
        ->assertSee('340') // 70 + 90 + 180
        ->assertSee('Lolos Ambang Batas')
        ->assertDontSee('Belum ada tryout yang dikerjakan');
});

test('submitting an exam saves the scored attempt and redirects to the results page', function () {
    $user = User::factory()->create();

    $packet = QuestionPacket::factory()->published()->create([
        'code' => 'PKT-SKD-SKOR',
        'name' => 'Paket Skor',
        'duration_minutes' => 90,
    ]);

    $twk = Question::factory()->create([
        'category' => 'TWK',
        'weight' => 5,
        'answer_key' => 'C',
    ]);

    $tkp = Question::factory()->create([
        'category' => 'TKP',
        'weight' => 3,
        'answer_key' => 'B',
    ]);

    $twk->update(['question_packet_id' => $packet->id, 'sort_order' => 1]);
    $tkp->update(['question_packet_id' => $packet->id, 'sort_order' => 2]);

    $this->actingAs($user);

    Volt::test('member.exam-room', ['paket' => $packet->id])
        ->call('submitExam', [1 => 'C', 2 => 'A'], 30 * 60)
        ->assertRedirect(route('member.results'));

    $attempt = ExamAttempt::query()->where('user_id', $user->id)->first();

    expect($attempt)->not->toBeNull()
        ->and($attempt->question_packet_id)->toBe($packet->id)
        ->and($attempt->title)->toBe('Paket Skor')
        ->and($attempt->twk_score)->toBe(5)
        ->and($attempt->tiu_score)->toBe(0)
        ->and($attempt->tkp_score)->toBe(0)
        ->and($attempt->answered_questions)->toBe(2)
        ->and($attempt->correct_answers)->toBe(1)
        ->and($attempt->total_questions)->toBe(2)
        ->and($attempt->duration_seconds)->toBe(60 * 60)
        ->and($attempt->completed_at)->not->toBeNull();
});
