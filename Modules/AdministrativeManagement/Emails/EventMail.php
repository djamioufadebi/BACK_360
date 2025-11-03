<?php

namespace Modules\AdministrativeManagement\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Modules\AdministrativeManagement\Entities\Event;

class EventMail extends Mailable
{
    use Queueable, SerializesModels;
    
    protected $event;
    protected $data;
    protected $isExternal;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Event $event, array $data, bool $isExternal)
    {
        $this->event = $event;
        $this->data = $data;
        $this->isExternal = $isExternal;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'Notification : ' . ucfirst(str_replace('_', ' ', $this->data['action'])) . ' - Événement INOV360';
        switch ($this->data['action']) {
            case 'added':
                $subject = "Ajout à l'Événement : {$this->event->title} - INOV360";
                break;
            case 'removed':
                $subject = "Retrait de l'Événement : {$this->event->title} - INOV360";
                break;
            case 'published':
                $subject = "Publication de l'Événement : {$this->event->title} (le {$this->event->published_at?->format('d/m/Y')}) - INOV360";
                break;
            case 'cancelled':
                $subject = "Annulation de l'Événement : {$this->event->title} - INOV360";
                break;
            default:
                $subject = "Notification : {$this->event->title} - Événement INOV360";
                break;
        }

        
        return $this->subject($subject)
                    ->from(config("bp.mail_from_address"), config("bp.mail_from_name"))
                    ->view('administrativemanagement::emails.event_notification')
                    ->with([
                        'event' => $this->event,
                        'data' => $this->data,
                        'isExternal' => $this->isExternal
                    ]);
    }
}
