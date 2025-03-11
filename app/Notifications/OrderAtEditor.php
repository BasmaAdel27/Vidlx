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
    protected $editorOrder_message;

    public function __construct($order,$editorOrder_message)
    {
        $this->order = $order;
        $this->editorOrder_message = $editorOrder_message;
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
            'message' =>$this->editorOrder_message->value . $this->order->creator->name
        ];
    }
}
