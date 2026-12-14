<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class VisitRequestReceived extends Mailable
{
    use Queueable;

    /**
     * @param  array{name: string, email: string, visit_date: string, purpose: string}  $visit
     */
    public function __construct(public array $visit) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->visit['email'], $this->visit['name'])],
            subject: 'HERBARIUM: Visit request from '.$this->visit['name'],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'emails.visit-request');
    }
}
