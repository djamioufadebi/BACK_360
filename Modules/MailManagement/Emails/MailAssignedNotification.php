<?php

namespace Modules\MailManagement\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\MailManagement\Entities\MailAssignment;

class MailAssignedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $assignment;
    public $emailData;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(MailAssignment $assignment, array $emailData)
    {
        $this->assignment = $assignment;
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
                    ->view('mailmanagement::emails.mail_assigned_notification')
                    ->subject('Nouvelle affectation de courrier')
                    ->with([
                        'assignment' => $this->assignment,
                        'emailData' => $this->emailData
                    ]);
    }
}
