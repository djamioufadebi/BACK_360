<?php

namespace Modules\HRManagement\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Modules\HRManagement\Entities\Group;
use Illuminate\Contracts\Queue\ShouldQueue;

class GroupMail extends Mailable
{
    use Queueable, SerializesModels;


    protected $data;
    protected $group;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct( array $data,  Group $group)
    {
        $this->data = $data;
        $this->group = $group;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'Notification : ' . ucfirst(str_replace('_', ' ', $this->data['action'])) . ' - Groupe INOV360';

        switch ($this->data['action']) {
            case 'added':
                $subject = "Ajout au Groupe : {$this->group->name} - INOV360";
                break;
            case 'removed':
                $subject = "Retrait du Groupe : {$this->group->name} - INOV360";
                break;
        }

        return $this->subject($subject)
                    ->from(config("bp.mail_from_address"), config("bp.mail_from_name"))
                    ->view('hrmanagement::emails.group_notification')
                    ->with(['data' => $this->data, 'group' => $this->group]);
    }
}
