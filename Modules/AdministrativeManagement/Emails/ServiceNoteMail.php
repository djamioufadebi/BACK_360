<?php

namespace Modules\AdministrativeManagement\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\AdministrativeManagement\Entities\ServiceNote;

class ServiceNoteMail extends Mailable
{
    use Queueable, SerializesModels;

    public $note;
    public $data;

    /**
     * Create a new message instance.
     *
     * @param mixed $note
     * @param array $data
     * @return void
     */
    public function __construct($note, array $data)
    {
        $this->note = $note;
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        $subject = 'Notification : ' . ucfirst(str_replace('_', ' ', $this->data['action'])) . ' - Note de Service INOV360';
        switch ($this->data['action']) {
            case 'added':
                $subject = "Ajout à la Note de Service : {$this->note->title} - INOV360";
                break;
            case 'removed':
                $subject = "Retrait de la Note de Service : {$this->note->title} - INOV360";
                break;
            case 'published':
                $subject = "Publication de la Note de Service : {$this->note->title} (le {$this->note->published_at?->format('d/m/Y')}) - INOV360";
                break;
            default:
                $subject = "Notification : {$this->note->title} - Note de Service INOV360";
                break;
        }


        return $this->subject($subject)
                    ->from('inov360@site-client.shop')
                    ->view('administrativemanagement::emails.service_note_notification')
                    ->with([
                        'data' => $this->data
                    ]);

    }
}
