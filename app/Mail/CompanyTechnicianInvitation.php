<?php

namespace App\Mail;

use App\Models\CompanyInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CompanyTechnicianInvitation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public CompanyInvitation $invitation,
        public string $acceptUrl
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'You are invited to join ' . $this->invitation->company->name . ' | FDTNexa',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.company-technician-invitation',
            with: [
                'companyName' => $this->invitation->company->name,
                'acceptUrl' => $this->acceptUrl,
                'expiresAt' => $this->invitation->expires_at,
            ],
        );
    }
}
