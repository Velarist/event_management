<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Registration;

class ExpoRegistrationConfirmation extends Mailable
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
            subject: 'Expo Registration Confirmation - ' . $this->registration->registration_code,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.expo-confirmation',
        );
    }
}