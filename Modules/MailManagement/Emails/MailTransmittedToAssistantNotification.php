<?php

namespace Modules\MailManagement\Emails;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\MailManagement\Entities\MailItem;

class MailTransmittedToAssistantNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $mail_item;
    public $user;

    public function __construct(MailItem $mail_item, User $user)
    {
        $this->mail_item = $mail_item;
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(config("bp.mail_from_address"), config("bp.mail_from_name"))
        ->view('mailmanagement::emails.mail_transmitted_to_assistant')
        ->subject('Transmission de courrier')
        ->with([

            'mail_item' => $this->mail_item,
            'user' => $this->user
            
        ]);
    }
}
