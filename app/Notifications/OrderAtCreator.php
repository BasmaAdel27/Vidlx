<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderAtCreator extends Notification
{
    use Queueable;

    private $order;
    protected $acceptOrder_msg;

    public function __construct($order,$acceptOrder_msg)
    {
        $this->order = $order;
        $this->acceptOrder_msg = $acceptOrder_msg;
    }


    public function via(object $notifiable): array
    {
        return ['database']; // Use both email and database
    }


    public function toDatabase($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'user_id'=>$this->order->user->id,
            'creator_id'=>$this->order->creator->id,
            'amount' => $this->order->price,
            'message'=> $this->acceptOrder_msg->value . $this->order->creator->name,
        ];
    }
}
