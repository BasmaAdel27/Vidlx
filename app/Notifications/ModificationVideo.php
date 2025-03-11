<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ModificationVideo extends Notification
{
    use Queueable;
    private $order;
    protected $editVideo_message;
    /**
     * Create a new notification instance.
     */
    public function __construct($order,$editVideo_message)
    {
        $this->order=$order;
        $this->editVideo_message=$editVideo_message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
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
            'message' =>$this->editVideo_message->value . $this->order->user->name,

        ];
    }
}
