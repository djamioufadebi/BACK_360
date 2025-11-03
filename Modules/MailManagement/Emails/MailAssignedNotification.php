<?php

namespace Modules\MailManagement\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\HRManagement\Entities\Employee;

class MailAssignedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $assignment;
    public $employee;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(MailAssignment $assignment, Employee $employee)
    {
        $this->assignment = $assignment;
        $this->employee = $employee;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(config("bp.mail_from_address"), config("bp.mail_from_name"))
                    ->view('mailmanagement::emails.mail_assigned_notification')
                    ->subject('Nouvelle affectation de courrier')
                    ->with([
                        'assignment' => $this->assignment,
                        'employee' => $this->employee
                    ]);
    }
}
