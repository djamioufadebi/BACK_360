<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MaintenanceDueNotification extends Notification
{
    use Queueable;

    public $plan;
    public $message;
    /**
     * Create a new notification instance.
     */
    public function __construct($plan, $message)
    {
        $this->plan = $plan;
        $this->message = $message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('ALERTE MAINTENANCE - ' . $this->plan->equipment->name)
            ->greeting('Bonjour ' . $notifiable->first_name . ',')
            ->line('**' . $this->plan->name . '**')
            ->line($this->message)
            ->action('Voir l\'équipement', url('/equipments/' . $this->plan->equipment->uuid))
            ->line('Merci de prendre les dispositions nécessaires.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'plan' => $this->plan,
            'message' => $this->message,
        ];
    }
}
