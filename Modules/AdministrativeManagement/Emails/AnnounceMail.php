<?php

namespace Modules\AdministrativeManagement\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\AdministrativeManagement\Entities\Announce;

class AnnounceMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $announce;
    protected $data;
    
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Announce $announce, array $data)
    {
        $this->announce = $announce;
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'Notification : ' . ucfirst(str_replace('_', ' ', $this->data['action'])) . ' - Annonce INOV360';
        switch ($this->data['action']) {
            case 'added':
                $subject = "Ajout à l'Annonce : {$this->announce->title} - INOV360";
                break;
            case 'removed':
                $subject = "Retrait de l'Annonce : {$this->announce->title} - INOV360";
                break;
            case 'published':
                $subject = "Publication de l'Annonce : {$this->announce->title} (le {$this->announce->published_at?->format('d/m/Y')}) - INOV360";
                break;
            case 'cancelled':
                $subject = "Annulation de l'Annonce : {$this->announce->title} - INOV360";
                break;
            default:
                $subject = "Notification : {$this->announce->title} - Annonce INOV360";
                break;
        }

        
        return $this->subject($subject)
                    ->from(config("bp.mail_from_address"), config("bp.mail_from_name"))
                    ->view('administrativemanagement::emails.announce_notification')
                    ->with([
                        'announce' => $this->announce,
                        'data' => $this->data
                    ]);
    }
}
