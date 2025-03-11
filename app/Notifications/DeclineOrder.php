<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DeclineOrder extends Notification
{
    use Queueable;
    private $order;
    protected $declineOrder_msg;

    public function __construct($order,$declineOrder_msg)
    {
        $this->order = $order;
        $this->declineOrder_msg = $declineOrder_msg;
    }


    public function via(object $notifiable): array
    {
        return ['database']; // Use both email and database
    }


    public function toDatabase($notifiable)
    {
        $data= [
            'order_id' => $this->order->id,
            'user_id'=>$this->order->user->id,
            'creator_id'=>$this->order->creator->id,
            'amount' => $this->order->price,

        ];
        $data['message']= $this->declineOrder_msg->value . $this->order->creator->name;

        return $data ;
    }
}
