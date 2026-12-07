<?php

use App\Jobs\ImportPacketQuestionsJob;
use App\Models\Question;
use App\Models\QuestionPacket;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Livewire\Volt\Volt;

test('guests are redirected to the login page from the question bank page', function () {
    $this->get('/admin/question-bank')->assertRedirect('/login');
});

test('administrators can visit the question bank page', function () {
    $this->actingAs(adminUser())
        ->get('/admin/question-bank')
        ->assertOk()
        ->assertSee('Tambah Paket Soal');
});

test('administrators can visit the question bank page and see action buttons', function () {
    QuestionPacket::factory()->create([
        'code' => 'PKT-001',
        'name' => 'Paket SKD 1',
        'status' => 'draft',
    ]);

    $this->actingAs(adminUser())
        ->get('/admin/question-bank')
        ->assertOk()
        ->assertSee('Tambah Paket Soal')
        ->assertSee('Edit')
        ->assertSee('Hapus');
});

test('an administrator can add a question packet', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.question-bank')
        ->call('openCreatePacketModal')
        ->set('packetForm.code', 'PKT-SKD-001')
        ->set('packetForm.name', 'Paket Tryout SKD 1')
        ->set('packetForm.description', 'Paket latihan SKD')
        ->set('packetForm.status', 'draft')
        ->set('packetForm.duration_minutes', 100)
        ->call('savePacket')
        ->assertHasNoErrors();

    $packet = QuestionPacket::where('code', 'PKT-SKD-001')->firstOrFail();

    expect($packet->name)->toBe('Paket Tryout SKD 1')
        ->and($packet->status)->toBe('draft')
        ->and($packet->duration_minutes)->toBe(100);
});

test('saving a question packet requires a unique code', function () {
    $this->actingAs(adminUser());

    QuestionPacket::factory()->create([
        'code' => 'PKT-DUP-001',
        'name' => 'Paket Lama',
    ]);

    Volt::test('admin.question-bank')
        ->call('openCreatePacketModal')
        ->set('packetForm.code', 'PKT-DUP-001')
        ->set('packetForm.name', 'Paket Duplikat')
        ->set('packetForm.status', 'draft')
        ->call('savePacket')
        ->assertHasErrors(['packetForm.code']);

    expect(QuestionPacket::where('code', 'PKT-DUP-001')->count())->toBe(1);
});

test('an administrator can update and delete a question packet', function () {
    $this->actingAs(adminUser());

    $packet = QuestionPacket::factory()->create([
        'code' => 'PKT-UPD-001',
        'name' => 'Paket Awal',
        'status' => 'draft',
        'duration_minutes' => 90,
    ]);

    Volt::test('admin.question-bank')
        ->call('editPacket', $packet->id)
        ->assertSet('packetForm.code', 'PKT-UPD-001')
        ->set('packetForm.name', 'Paket Diperbarui')
        ->set('packetForm.status', 'published')
        ->set('packetForm.duration_minutes', 110)
        ->call('savePacket')
        ->assertHasNoErrors();

    $packet->refresh();

    expect($packet->name)->toBe('Paket Diperbarui')
        ->and($packet->status)->toBe('published')
        ->and($packet->duration_minutes)->toBe(110);

    Volt::test('admin.question-bank')
        ->call('openDeletePacketConfirm', $packet->id)
        ->assertSet('showDeleteConfirm', true)
        ->call('deletePacket')
        ->assertSet('showDeleteConfirm', false);

    expect(QuestionPacket::whereKey($packet->id)->exists())->toBeFalse();
});

test('question packet shows TWK TIU TKP composition from attached questions', function () {
    $this->actingAs(adminUser());

    $packet = QuestionPacket::factory()->create(['code' => 'PKT-COMP-001', 'name' => 'Paket Komposisi']);
    $twk = Question::factory()->create(['category' => 'TWK']);
    $tiu = Question::factory()->create(['category' => 'TIU']);
    $tkp = Question::factory()->create(['category' => 'TKP']);

    $twk->update(['question_packet_id' => $packet->id, 'sort_order' => 1]);
    $tiu->update(['question_packet_id' => $packet->id, 'sort_order' => 2]);
    $tkp->update(['question_packet_id' => $packet->id, 'sort_order' => 3]);

    Volt::test('admin.question-bank')
        ->call('selectPacket', $packet->id)
        ->assertSee('TWK')
        ->assertSee('TIU')
        ->assertSee('TKP')
        ->assertSee($twk->code)
        ->assertSee($tiu->code)
        ->assertSee($tkp->code);
});

test('an administrator can create a question inside a packet', function () {
    $this->actingAs(adminUser());

    $packet = QuestionPacket::factory()->create(['code' => 'PKT-Q-001']);

    Volt::test('admin.question-bank')
        ->call('selectPacket', $packet->id)
        ->call('openCreateQuestionModal')
        ->set('questionForm.category', 'TWK')
        ->set('questionForm.text', 'Apa dasar negara Indonesia?')
        ->set('questionForm.option_a', 'Pancasila')
        ->set('questionForm.option_b', 'UUD 1945')
        ->set('questionForm.option_c', 'Bhineka Tunggal Ika')
        ->set('questionForm.option_d', 'NKRI')
        ->set('questionForm.option_e', 'Proklamasi')
        ->set('questionForm.answer_key', 'A')
        ->set('questionForm.explanation', 'Pancasila adalah dasar negara Indonesia.')
        ->call('saveQuestion')
        ->assertHasNoErrors();

    $question = Question::where('text', 'Apa dasar negara Indonesia?')->firstOrFail();

    expect($question->category)->toBe('TWK')
        ->and($question->answer_key)->toBe('A')
        ->and($question->explanation)->toBe('Pancasila adalah dasar negara Indonesia.')
        ->and($question->options['A'])->toBe('Pancasila')
        ->and($packet->fresh()->questions)->toHaveCount(1)
        ->and($packet->fresh()->questions->first()->id)->toBe($question->id);
});

test('an administrator can update and delete a question in a packet', function () {
    $this->actingAs(adminUser());

    $packet = QuestionPacket::factory()->create(['code' => 'PKT-Q-002']);
    $question = Question::factory()->create([
        'category' => 'TIU',
        'text' => 'Soal lama',
        'answer_key' => 'B',
        'explanation' => 'Pembahasan lama',
    ]);
    $question->update(['question_packet_id' => $packet->id, 'sort_order' => 1]);

    Volt::test('admin.question-bank')
        ->call('selectPacket', $packet->id)
        ->call('editQuestion', $question->id)
        ->assertSet('questionForm.text', 'Soal lama')
        ->set('questionForm.text', 'Soal diperbarui')
        ->set('questionForm.answer_key', 'C')
        ->set('questionForm.explanation', 'Pembahasan baru')
        ->call('saveQuestion')
        ->assertHasNoErrors();

    $question->refresh();

    expect($question->text)->toBe('Soal diperbarui')
        ->and($question->answer_key)->toBe('C')
        ->and($question->explanation)->toBe('Pembahasan baru');

    Volt::test('admin.question-bank')
        ->call('selectPacket', $packet->id)
        ->call('openDeleteQuestionConfirm', $question->id)
        ->assertSet('showDeleteConfirm', true)
        ->call('confirmDelete')
        ->assertSet('showDeleteConfirm', false);

    expect(Question::whereKey($question->id)->exists())->toBeFalse();
});

test('import questions action dispatches queued job', function () {
    Queue::fake();
    Storage::fake('local');
    $this->actingAs(adminUser());

    $packet = QuestionPacket::factory()->create(['code' => 'PKT-IMP-001']);
    $file = UploadedFile::fake()->createWithContent('questions.csv', "category,text,a,b,c,d,e,answer_key,explanation\nTWK,\"Soal 1\",\"A1\",\"B1\",\"C1\",\"D1\",\"E1\",A,\"Bahas 1\"\n");

    Volt::test('admin.question-bank')
        ->call('selectPacket', $packet->id)
        ->call('openImportModal')
        ->set('importFile', $file)
        ->call('importQuestions')
        ->assertHasNoErrors();

    Queue::assertPushed(ImportPacketQuestionsJob::class, function (ImportPacketQuestionsJob $job) use ($packet): bool {
        return $job->packetId === $packet->id && $job->disk === 'local';
    });
});

test('administrators can download the question import template', function () {
    $this->actingAs(adminUser());

    Volt::test('admin.question-bank')
        ->call('downloadImportTemplate')
        ->assertFileDownloaded('template-import-soal.csv');
});

test('import packet questions job creates questions and attaches them to packet', function () {
    Storage::fake('local');

    $packet = QuestionPacket::factory()->create(['code' => 'PKT-JOB-001']);
    $path = 'imports/questions/test.csv';
    Storage::disk('local')->put($path, implode("\n", [
        'category,text,a,b,c,d,e,answer_key,explanation',
        'TWK,"Apa dasar negara Indonesia?","Pancasila","UUD 1945","Bhineka","NKRI","Proklamasi",A,"Pancasila adalah dasar negara."',
        'TIU,"2+2=?","3","4","5","6","7",B,"2+2=4."',
    ]));

    $job = new ImportPacketQuestionsJob($packet->id, $path, 'local');
    $job->handle();

    $packet->refresh()->load('questions');

    expect($packet->questions)->toHaveCount(2);
    $twk = $packet->questions->firstWhere('category', 'TWK');
    expect($twk)->not->toBeNull()
        ->and($twk->answer_key)->toBe('A')
        ->and($twk->options['A'])->toBe('Pancasila')
        ->and($twk->explanation)->toBe('Pancasila adalah dasar negara.');

    Storage::disk('local')->assertMissing($path);
});

test('import job accepts excel csv files with BOM and semicolon delimiter', function () {
    Storage::fake('local');

    $packet = QuestionPacket::factory()->create(['code' => 'PKT-JOB-002']);
    $path = 'imports/questions/excel.csv';
    Storage::disk('local')->put($path, "\xEF\xBB\xBFcategory;text;a;b;c;d;e;answer_key;explanation\r\nTKP;\"Soal TKP\";\"A\";\"B\";\"C\";\"D\";\"E\";C;\"Pembahasan TKP\"\r\n");

    (new ImportPacketQuestionsJob($packet->id, $path, 'local'))->handle();

    $question = $packet->refresh()->load('questions')->questions->first();

    expect($question)->not->toBeNull()
        ->and($question->category)->toBe('TKP')
        ->and($question->text)->toBe('Soal TKP')
        ->and($question->answer_key)->toBe('C')
        ->and($question->options['C'])->toBe('C');
});

test('import job reads TKP option scores from csv template columns', function () {
    Storage::fake('local');

    $packet = QuestionPacket::factory()->create(['code' => 'PKT-JOB-003']);
    $path = 'imports/questions/tkp-scores.csv';
    Storage::disk('local')->put($path, implode("\n", [
        'category,text,a,b,c,d,e,score_a,score_b,score_c,score_d,score_e,answer_key,explanation',
        'TKP,"Sikap Anda...","A","B","C","D","E",1,2,5,3,4,C,"Pilihan C terbaik."',
    ]));

    (new ImportPacketQuestionsJob($packet->id, $path, 'local'))->handle();

    $question = $packet->refresh()->load('questions')->questions->first();

    expect($question)->not->toBeNull()
        ->and($question->category)->toBe('TKP')
        ->and($question->option_scores)->toBe([
            'A' => 1,
            'B' => 2,
            'C' => 5,
            'D' => 3,
            'E' => 4,
        ]);
});
