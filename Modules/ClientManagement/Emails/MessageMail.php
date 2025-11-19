<?php

namespace Modules\ClientManagement\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;

class MessageMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public string $subjectLine;
    public string $contentMessage;
    public array $files;
    public string $client_name;

    public function __construct(string $subject, string $content, array $files = [], string $client_name)
    {
        $this->subjectLine   = $subject;
        $this->contentMessage = $content;
        $this->files         = $files;
        $this->client_name   = $client_name;
    }

    /**
     * Définit l’enveloppe (ex: sujet, expéditeur, destinataires).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectLine
        );
    }

    /**
     * Définit le contenu (markdown, blade, variables).
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'clientmanagement::emails.message.publication',
            with: [
                'subject'     => $this->subjectLine,
                'content'     => $this->contentMessage,
                'client_name' => $this->client_name,
            ]
        );
    }

    /**
     * Ajout des pièces jointes (depuis URL).
     */
    public function attachments(): array
    {
        $attachments = [];

        foreach ($this->files as $file) {
            $fileUrl = $file->document_path ?? null;

            if (!$fileUrl) {
                Log::warning("Attachment skipped: document_path is null");
                continue;
            }

            try {
                $response = Http::get($fileUrl);

                if ($response->successful()) {
                    $fileName = $file->document_title
                        ?? basename(parse_url($fileUrl, PHP_URL_PATH) ?? 'fichier');

                    $mimeType = $file->document_type ?: 'application/octet-stream';

                    $attachments[] = Attachment::fromData(
                        fn() => $response->body(),
                        $fileName
                    )->withMime($mimeType);
                } else {
                    Log::warning("Attachment skipped: failed to download file at $fileUrl");
                }
            } catch (\Exception $e) {
                Log::error("Erreur téléchargement pièce jointe [$fileUrl] : " . $e->getMessage());
            }
        }
        $this->files = [];

        return $attachments;
    }
}
