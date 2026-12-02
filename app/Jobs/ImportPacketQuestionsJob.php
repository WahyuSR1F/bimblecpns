<?php

namespace App\Jobs;

use App\Models\Question;
use App\Models\QuestionPacket;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ImportPacketQuestionsJob implements ShouldQueue
{
    use Queueable;

    /**
     * @param  array<string, mixed>  $options
     */
    public function __construct(
        public int $packetId,
        public string $storedPath,
        public string $disk = 'local',
        public array $options = [],
    ) {}

    public function handle(): void
    {
        $packet = QuestionPacket::find($this->packetId);

        if ($packet === null) {
            $this->cleanup();

            return;
        }

        $fullPath = Storage::disk($this->disk)->path($this->storedPath);

        if (! is_file($fullPath)) {
            return;
        }

        $handle = fopen($fullPath, 'r');

        if ($handle === false) {
            $this->cleanup();

            return;
        }

        $firstLine = fgets($handle);

        if ($firstLine === false) {
            fclose($handle);
            $this->cleanup();

            return;
        }

        // Excel di beberapa region menyimpan CSV dengan pemisah titik koma.
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        rewind($handle);

        $header = fgetcsv($handle, 0, $delimiter);

        if ($header === false) {
            fclose($handle);
            $this->cleanup();

            return;
        }

        $header = array_map(static fn ($value): string => strtolower(trim((string) $value, " \t\n\r\0\x0B\xEF\xBB\xBF")), $header);
        $map = array_flip($header);

        $nextSort = (int) ($packet->questions()->max('question_question_packet.sort_order') ?? 0);

        DB::transaction(function () use ($handle, $map, $packet, $delimiter, &$nextSort): void {
            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                if (count(array_filter($row, static fn ($v): bool => trim((string) $v) !== '')) === 0) {
                    continue;
                }

                $category = strtoupper(trim((string) ($row[$map['category'] ?? -1] ?? 'TWK')));
                if (! in_array($category, Question::categories(), true)) {
                    $category = 'TWK';
                }

                $text = trim((string) ($row[$map['text'] ?? $map['question'] ?? $map['pertanyaan'] ?? -1] ?? ''));
                if ($text === '') {
                    continue;
                }

                $options = [];
                foreach (['A', 'B', 'C', 'D', 'E'] as $letter) {
                    $key = strtolower($letter);
                    $idx = $map[$key] ?? $map['option_'.$key] ?? $map['opsi_'.$key] ?? $map['pilihan_'.$key] ?? null;
                    $options[$letter] = $idx !== null ? trim((string) ($row[$idx] ?? '')) : '';
                }

                $answerKey = strtoupper(trim((string) ($row[$map['answer_key'] ?? $map['answer'] ?? $map['kunci'] ?? $map['jawaban'] ?? -1] ?? 'A')));
                if (! array_key_exists($answerKey, $options)) {
                    $answerKey = 'A';
                }

                $explanation = trim((string) ($row[$map['explanation'] ?? $map['pembahasan'] ?? -1] ?? ''));
                $subtopic = trim((string) ($row[$map['subtopic'] ?? $map['topik'] ?? -1] ?? ''));
                $difficulty = strtolower(trim((string) ($row[$map['difficulty'] ?? $map['kesulitan'] ?? -1] ?? 'sedang')));
                if (! in_array($difficulty, Question::difficulties(), true)) {
                    $difficulty = 'sedang';
                }

                $nextSort++;
                $code = $this->generateCode($category, $packet);

                $question = Question::create([
                    'code' => $code,
                    'text' => $text,
                    'category' => $category,
                    'subtopic' => $subtopic !== '' ? $subtopic : null,
                    'difficulty' => $difficulty,
                    'weight' => 5,
                    'answer_key' => $answerKey,
                    'explanation' => $explanation !== '' ? $explanation : null,
                    'status' => 'active',
                    'allowed_plans' => Question::planSlugs(),
                    'options' => $options,
                ]);

                $packet->questions()->attach($question->id, ['sort_order' => $nextSort]);
            }
        });

        fclose($handle);
        $this->cleanup();
    }

    private function generateCode(string $category, QuestionPacket $packet): string
    {
        $prefix = $category.'-'.str_pad((string) $packet->id, 3, '0', STR_PAD_LEFT).'-';

        do {
            $code = $prefix.strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
        } while (Question::where('code', $code)->exists());

        return $code;
    }

    private function cleanup(): void
    {
        if (Storage::disk($this->disk)->exists($this->storedPath)) {
            Storage::disk($this->disk)->delete($this->storedPath);
        }
    }
}
