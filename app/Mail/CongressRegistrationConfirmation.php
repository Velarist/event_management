<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Registration;

class CongressRegistrationConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $registration;
    public $loginUrl;

    public function __construct(Registration $registration)
    {
        $this->registration = $registration;
        $this->loginUrl = route('participant.login');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Fashion & F&B Festival Visitor Registration - ' . $this->registration->registration_code,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.congress-confirmation',
        );
    }
}