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
        return $this->subject('Mise à jour de la Note de Service')
                    ->view('emails.service_note_notification')
                    ->with([
                        'data' => $this->data
                    ]);
    }
}
