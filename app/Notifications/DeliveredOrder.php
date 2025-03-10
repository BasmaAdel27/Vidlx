<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DeliveredOrder extends Notification
{
    use Queueable;
    private $order;
    protected $deliveredOrder_message;

    public function __construct($order,$deliveredOrder_message)
    {
        $this->order = $order;
        $this->deliveredOrder_message = $deliveredOrder_message;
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
            'message' => $this->deliveredOrder_message->value .$this->order->creator->name
        ];

    }
}
