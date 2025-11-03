<?php

namespace Modules\TaskManagement\Emails;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Modules\TaskManagement\Entities\Task;

class TaskAssignedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $task;
    public $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Task $task, User $user)
    {
        $this->task = $task;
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
                    ->view('taskmanagement::emails.task_assigned_notification')
                    ->subject('Nouvelle affectation de tâche')
                    ->with([
                        'task' => $this->task,
                        'user' => $this->user
                    ]);
    }
}
