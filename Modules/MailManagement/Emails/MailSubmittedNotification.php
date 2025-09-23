<?php

namespace Modules\MailManagement\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\MailManagement\Entities\MailItem;

class MailSubmittedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $mail_item;
    public $emailData;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(MailItem $mail_item, array $emailData)
    {
        $this->mail_item = $mail_item;
        $this->emailData = $emailData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('bp@coopdicpa.com')
        ->view('mailmanagement::emails.mail_submitted')
        ->subject('Nouvelle affectation de courrier')
        ->with([
            'mail_item' => $this->mail_item,
            'emailData' => $this->emailData
        ]);
    }
}
