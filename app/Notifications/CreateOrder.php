<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CreateOrder extends Notification
{
    use Queueable;

    private $order;
    protected $createOrder_user;

    public function __construct($order,$createOrder_user)
    {
        $this->order = $order;
        $this->createOrder_user = $createOrder_user;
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
            'message'=>$this->createOrder_user->value. $this->order->user->name
        ];
    }
}
