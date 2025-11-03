<?php

namespace Modules\MailManagement\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\MailManagement\Entities\MailAssignment;

class DeadlineReminderNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $assignment;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(MailAssignment $assignment)
    {
        $this->assignment = $assignment;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(config("bp.mail_from_address"), config("bp.mail_from_name"))
                    ->view('mailmanagement::emails.deadline_reminder_notification')
                    ->subject('Rappel de délai : ' . $this->assignment->mailItem->subject);
    }
}
