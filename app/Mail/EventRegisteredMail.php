<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventRegisteredMail extends Mailable
{
    use Queueable, SerializesModels;

    // Placeholder data yang akan dikirim ke view email
    public $eventDummyTitle;

    public function __construct($eventDummyTitle = 'Dummy Event Title')
    {
        $this->eventDummyTitle = $eventDummyTitle;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Konfirmasi Pendaftaran Event',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.event-registered', // Mengarah ke file blade
        );
    }
}
