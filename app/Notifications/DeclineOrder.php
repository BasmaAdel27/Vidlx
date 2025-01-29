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
        $data= [
            'order_id' => $this->order->id,
            'user_id'=>$this->order->user->id,
            'creator_id'=>$this->order->creator->id,
            'amount' => $this->order->price,

        ];
        if (auth()->user()->hasRole('creator')) {
        $data['message']='لقد قام '. $this->order->creator->name . ' برفض الطلب الخاص بك';
        }else{
            $data['message']='لقد قام مسئول منصة vidlx برفض طلبك المقدم';

        }
        return $data ;
    }
}
