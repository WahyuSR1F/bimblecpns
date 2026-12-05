<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ImportQuestionsProgressNotification extends Notification
{
    use Queueable;

    public function __construct(
        public int $packetId,
        public ?string $packetName = null,
        public int $progress = 0,
        public string $status = 'running',
        public ?string $progressKey = null,
        public int $processed = 0,
        public int $total = 0,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $isCompleted = $this->status === 'completed';

        return [
            'title' => 'Import Soal',
            'message' => $isCompleted
                ? 'Import soal '.($this->packetName ?? 'paket #'.$this->packetId).' selesai ('.$this->total.' soal). Progress 100%.'
                : 'Import soal '.($this->packetName ?? 'paket #'.$this->packetId).' sedang diproses... '.$this->progress.'% ('.$this->processed.'/'.$this->total.').',
            'url' => route('question-bank'),
            'type' => 'import_questions_progress',
            'progress' => $this->progress,
            'status' => $this->status,
            'processed' => $this->processed,
            'total' => $this->total,
            'packet_id' => $this->packetId,
            'packet_name' => $this->packetName,
            'progress_key' => $this->progressKey,
        ];
    }
}
