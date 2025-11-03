<?php

namespace Modules\MailManagement\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SubmissionOverdueNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $mail_item;
    public $user;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($mail_item, $user)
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
        ->view('mailmanagement::emails.submission_overdue')
        ->subject('Rappel : Délai de soumission de courrier')
        ->with([
            'mail_item' => $this->mail_item,
            'user' => $this->user
        ]);
    }
}
