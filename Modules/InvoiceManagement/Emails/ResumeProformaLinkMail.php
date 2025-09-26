<?php

namespace Modules\InvoiceManagement\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;

class ResumeProformaLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public $resume_link;
    public $client_full_name;
    public $total_amount_ttc;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($resume_link, $client_full_name, $total_amount_ttc)
    {
        $this->resume_link = $resume_link;
        $this->client_full_name = $client_full_name;
        $this->total_amount_ttc = $total_amount_ttc;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'CONTINUATION DE LA PROFORMA',
            from: new Address(
                env('MAIL_FROM_ADDRESS', 'blueprint@bluesquare.africa'),
                env('MAIL_FROM_NAME', 'BluePrint')
            )
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'invoicemanagement::emails.proformas.resume',
            with: [
                'link' => $this->resume_link,
                'client' => $this->client_full_name,
                'total_amount_ttc' => $this->total_amount_ttc,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
