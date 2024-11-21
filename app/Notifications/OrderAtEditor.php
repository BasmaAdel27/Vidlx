<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderAtEditor extends Notification
{
    use Queueable;

    private $order;

    public function __construct($order)
    {
        $this->order = $order;
    }


    public function via(object $notifiable): array
    {
        return ['database']; // Use both email and database
    }


    public function toDatabase($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'user_id' => $this->order->user->id,
            'creator_id' => $this->order->creator->id,
            'amount' => $this->order->price,
            'message' => 'تم الانتهاء من الطلب من قبل صانع المحتوى '. $this->order->creator->name . ' وجاري العمل على تحسينه من قبل المصمم '
        ];
    }
}
