<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AcceptCreator extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $acceptCreator_message;
    public function __construct($name,$acceptCreator_message)
    {
        $this->name=$name;
        $this->acceptCreator_message=$acceptCreator_message;
    }

    /**
     * Get the message envelope.
     */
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
            view: 'front.emails.accept_creator',
        );
    }


    public function attachments(): array
    {
        return [];
    }
}
