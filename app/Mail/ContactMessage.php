<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * A message from the contact form, delivered to our own mailbox. Replying answers the visitor directly.
 */
class ContactMessage extends Mailable
{
    /** @param array{title: string, name: string, email: string, message: string} $data */
    public function __construct(public readonly array $data) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->data['email'], $this->data['name'])],
            subject: 'Kontaktformular: '.$this->data['title'],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.contact-message');
    }
}
