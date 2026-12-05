<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentConfirmedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public string $transactionCode,
        public string $packageTitle,
        public string $amount,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Pembayaran Berhasil',
            'message' => 'Paket '.$this->packageTitle.' telah aktif.',
            'url' => route('member.packages'),
            'type' => 'payment_confirmed',
            'transaction_code' => $this->transactionCode,
            'amount' => $this->amount,
        ];
    }
}
