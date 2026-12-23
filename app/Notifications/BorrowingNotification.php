<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BorrowingNotification extends Notification
{
    use Queueable;

    public string $message;

    public string $borrowingId;

    public function __construct(string $message, string $borrowingId)
    {
        $this->message = $message;
        $this->borrowingId = $borrowingId;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'message' => $this->message,
            'borrowing_id' => $this->borrowingId,
        ];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => $this->message,
            'borrowing_id' => $this->borrowingId,
        ];
    }
}
