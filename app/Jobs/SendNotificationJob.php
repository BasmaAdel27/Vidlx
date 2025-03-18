<?php

namespace App\Jobs;

use App\Mail\NotificationMail;
use App\Models\User;
use App\Services\WhatsappService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $subject;
    protected $description;
    protected $notificationType;

    public function __construct(User $user, $subject, $description, $notificationType)
    {
        $this->user = $user;
        $this->subject = $subject;
        $this->description = $description;
        $this->notificationType = $notificationType;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        match ($this->notificationType) {
            'email' => $this->sendEmailNotification(),
            'whatsapp' => $this->sendWhatsAppNotification(),
            default => $this->executeDefaultNotifications(),
        };
    }

    private function executeDefaultNotifications()
    {
        $this->sendEmailNotification();
        $this->sendWhatsAppNotification();
    }


    private function sendEmailNotification()
    {
        try {
            Mail::to($this?->user->email)->send(new NotificationMail($this->subject, $this->description));
        } catch (\Exception $e) {
            //
        }
    }

    private function sendWhatsAppNotification()
    {
        $phone = ltrim($this?->user?->phone, '+');
        dd($phone, $this->description);
        try {
            WhatsappService::sendMessage($phone, $this->description);
        } catch (\Exception $e) {
            //
        }
    }
}
