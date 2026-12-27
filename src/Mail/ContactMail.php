<?php

namespace Sibeffect\SpencerCore\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactMail extends Mailable
{
    public function __construct(
        public string $lastName,
        public string $firstName,
        public string $email,
        public string $phone,
        public string $topic,
        public string $body,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->email, "{$this->firstName} {$this->lastName}")],
            subject: "{$this->topic} - {$this->firstName} {$this->lastName}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'spencer-core::emails.contact');
    }
}
