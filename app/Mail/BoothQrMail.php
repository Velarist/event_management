<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Email berisi nomor booth dan QR check-in milik exhibitor. */
class BoothQrMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Registration $registration) {}

    public function envelope(): Envelope
    {
        $prefix = $this->registration->status === 'confirmed' ? 'E-Ticket Booth' : 'Booking Booth';

        return new Envelope(subject: $prefix . ' ' . implode(', ', $this->registration->boothList()) . ' - ' . $this->registration->registration_code);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.booth-qr');
    }
}
