<?php

namespace App\Jobs;

use App\Models\Question;
use App\Models\QuestionPacket;
use App\Models\User;
use App\Notifications\ImportQuestionsProgressNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Exceptions\RoleDoesNotExist;

class ImportPacketQuestionsJob implements ShouldQueue
{
    use Queueable;

    public ?string $progressKey = null;

    /** @var array<int, string> */
    public array $notificationIds = [];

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

        // Lewati baris kosong/komentar (diawali #) agar template bisa memuat panduan.
        $headerLine = null;
        while (($line = fgets($handle)) !== false) {
            $trimmedLine = ltrim($line);
            if (trim($trimmedLine) === '' || str_starts_with($trimmedLine, '#')) {
                continue;
            }

            $headerLine = $trimmedLine;
            break;
        }

        if ($headerLine === null) {
            fclose($handle);
            $this->cleanup();

            return;
        }

        // Excel di beberapa region menyimpan CSV dengan pemisah titik koma.
        $delimiter = substr_count($headerLine, ';') > substr_count($headerLine, ',') ? ';' : ',';

        $header = str_getcsv(rtrim($headerLine, "\r\n"), $delimiter);

        if ($header === false) {
            fclose($handle);
            $this->cleanup();

            return;
        }

        $header = array_map(static fn ($value): string => strtolower(trim((string) $value, " \t\n\r\0\x0B\xEF\xBB\xBF")), $header);
        $map = array_flip($header);

        $rows = [];
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (count(array_filter($row, static fn ($v): bool => trim((string) $v) !== '')) === 0) {
                continue;
            }

            if (isset($row[0]) && str_starts_with(ltrim((string) $row[0]), '#')) {
                continue;
            }

            $rows[] = $row;
        }

        fclose($handle);

        $this->progressKey = 'import-questions-'.$this->packetId.'-'.Str::uuid()->toString();
        $this->notificationIds = $this->notifyAdmins(0, 'running', 0, count($rows), $packet->name);

        $nextSort = (int) ($packet->questions()->max('sort_order') ?? 0);
        $processed = 0;
        $total = count($rows);

        try {
            foreach ($rows as $row) {
                $category = strtoupper(trim((string) ($row[$map['category'] ?? $map['kategori'] ?? -1] ?? 'TWK')));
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

                $answerKey = strtoupper(trim((string) ($row[$map['answer_key'] ?? $map['answer'] ?? $map['kunci'] ?? $map['jawaban'] ?? $map['kunci_jawaban'] ?? -1] ?? 'A')));
                if (! array_key_exists($answerKey, $options)) {
                    $answerKey = 'A';
                }

                $explanation = trim((string) ($row[$map['explanation'] ?? $map['pembahasan'] ?? -1] ?? ''));

                $image = trim((string) ($row[$map['image'] ?? $map['image_url'] ?? $map['gambar'] ?? $map['url_gambar'] ?? -1] ?? ''));

                $optionScores = [];
                $hasOptionScore = false;
                foreach (['A', 'B', 'C', 'D', 'E'] as $letter) {
                    $key = strtolower($letter);
                    $idx = $map['score_'.$key]
                        ?? $map['skor_'.$key]
                        ?? $map['poin_'.$key]
                        ?? $map['bobot_'.$key]
                        ?? $map['score'.$letter]
                        ?? null;

                    if ($idx !== null) {
                        $raw = trim((string) ($row[$idx] ?? ''));
                        if ($raw !== '') {
                            $optionScores[$letter] = max(0, (int) $raw);
                            $hasOptionScore = true;
                        } else {
                            $optionScores[$letter] = 0;
                        }
                    } else {
                        $optionScores[$letter] = 0;
                    }
                }

                if (! $hasOptionScore && $category === 'TKP') {
                    foreach (['A', 'B', 'C', 'D', 'E'] as $letter) {
                        $optionScores[$letter] = $letter === $answerKey ? 5 : 0;
                    }
                }

                if (! $hasOptionScore && $category !== 'TKP') {
                    $optionScores = null;
                }

                $subtopic = trim((string) ($row[$map['subtopic'] ?? $map['topik'] ?? -1] ?? ''));
                $difficulty = strtolower(trim((string) ($row[$map['difficulty'] ?? $map['kesulitan'] ?? -1] ?? 'sedang')));
                if (! in_array($difficulty, Question::difficulties(), true)) {
                    $difficulty = 'sedang';
                }

                $nextSort++;
                $code = $this->generateCode($category, $packet);

                $question = Question::create([
                    'code' => $code,
                    'question_packet_id' => $packet->id,
                    'sort_order' => $nextSort,
                    'text' => $text,
                    'category' => $category,
                    'subtopic' => $subtopic !== '' ? $subtopic : null,
                    'difficulty' => $difficulty,
                    'weight' => 5,
                    'answer_key' => $answerKey,
                    'explanation' => $explanation !== '' ? $explanation : null,
                    'image' => $image !== '' ? $image : null,
                    'status' => 'active',
                    'allowed_plans' => Question::planSlugs(),
                    'options' => $options,
                    'option_scores' => $optionScores,
                ]);

                $processed++;
                $percent = $total > 0 ? (int) round($processed / $total * 100) : 100;
                $this->updateProgress($percent, 'running', $processed, $total, $packet->name);
            }

            $this->updateProgress(100, 'completed', $total, $total, $packet->name);
        } catch (\Throwable $exception) {
            $this->updateProgress(
                $total > 0 ? (int) round($processed / $total * 100) : 0,
                'failed',
                $processed,
                $total,
                $packet->name,
            );

            throw $exception;
        }

        $this->cleanup();
    }

    /**
     * @return array<int, string>
     */
    private function notifyAdmins(int $progress, string $status, int $processed, int $total, ?string $packetName): array
    {
        try {
            $admins = User::role('admin')->get();
        } catch (RoleDoesNotExist $exception) {
            $admins = collect();
        }
        $ids = [];

        if ($admins->isEmpty()) {
            return $ids;
        }

        $notification = new ImportQuestionsProgressNotification(
            $this->packetId,
            $packetName,
            $progress,
            $status,
            $this->progressKey,
            $processed,
            $total,
        );

        foreach ($admins as $admin) {
            $admin->notify($notification);
            $created = $admin->notifications()
                ->where('data->progress_key', $this->progressKey)
                ->latest()
                ->first();

            if ($created !== null) {
                $ids[] = (string) $created->id;
            }
        }

        return $ids;
    }

    private function updateProgress(int $progress, string $status, int $processed, int $total, ?string $packetName): void
    {
        if ($this->notificationIds === []) {
            return;
        }

        $data = (new ImportQuestionsProgressNotification(
            $this->packetId,
            $packetName,
            $progress,
            $status,
            $this->progressKey,
            $processed,
            $total,
        ))->toArray((object) []);

        DB::table('notifications')
            ->whereIn('id', $this->notificationIds)
            ->update([
                'data' => json_encode($data),
                'updated_at' => now(),
            ]);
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
