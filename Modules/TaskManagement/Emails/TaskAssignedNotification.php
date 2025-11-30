<?php

namespace Modules\TaskManagement\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Modules\HRManagement\Entities\Employee;
use Modules\TaskManagement\Entities\Task;

class TaskAssignedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $task;
    public $employee;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Task $task, Employee $employee)
    {
        $this->task = $task;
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
                    ->view('taskmanagement::emails.task_assigned_notification')
                    ->subject('Nouvelle affectation de tâche')
                    ->with([
                        'task' => $this->task,
                        'employee' => $this->employee
                    ]);
    }
}
