<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendGift extends Notification
{
    use Queueable;

    private $gift;

    public function __construct($gift)
    {
        $this->gift = $gift;
    }


    public function via(object $notifiable): array
    {
        return ['database']; // Use both email and database
    }


    public function toDatabase($notifiable)
    {
        return [
            'gift_id' => $this->gift->id,
            'user_id' => $this->gift->user->id,
            'creator_id' => $this->gift->creator->id,
            'message' => 'لقد تم إرسال هدية لك من '.$this->gift->user->name. ' من خلال منصة vidlx '
        ];

    }
}
