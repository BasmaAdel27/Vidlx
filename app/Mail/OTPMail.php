<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OTPMail extends Mailable
{
    use Queueable, SerializesModels;

   public $otp ;
    public $name;
    public $msg;
    public function __construct($otp,$name,$msg)
    {
        $this->otp = $otp;
        $this->name = $name;
        $this->msg =$msg;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'كود التحقق الخاص بمنصة فيدلكس',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'front.emails.otp',
        );
    }


    public function attachments(): array
    {
        return [];
    }
}
