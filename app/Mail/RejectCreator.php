<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RejectCreator extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $reason;
    public function __construct($name,$reason)
    {
        $this->name=$name;
        $this->reason=$reason;
    }


    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Vidlx',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'front.emails.reject_creator',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
