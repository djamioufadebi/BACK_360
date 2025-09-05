<?php

namespace Modules\AdministrativeManagement\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Modules\AdministrativeManagement\Entities\ServiceNote;

class ServiceNoteNotification extends Notification
{
    use Queueable;

    public $note;
    public $data;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(ServiceNote $note, array $data)
    {
        $this->note = $note;
        $this->data = $data;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Mise à jour de la Note de Service')
                    ->view('emails.service_note_notification')
                    ->with([
                        'note' => $this->note,
                        'data' => $this->data
                    ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'note' => $this->note,
            'data' => $this->data
        ];
    }
}
