<?php

namespace Modules\AccessManagement\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminPasswordResetRequestNotification extends Notification
{
    use Queueable;
    protected User $requester_user;

    public function __construct(
        User $requester_user
    ) {
        $this->requester_user = $requester_user;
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
    public function toMail(object $notifiable): MailMessage
    {
        $subject = 'Demande de réinitialisation de mot de passe - ' . config('app.name');
        $last_name_line = $this->requester_user->last_name ? "Nom: {$this->requester_user->last_name}" : '';
        $first_name_line = $this->requester_user->first_name ? "Prénom (s): {$this->requester_user->first_name}" : '';
        $department_line = $this->requester_user->department ? "Département : {$this->requester_user->department}" : '';

        // Lien direct vers la page de connexion
        $si_url_login = config('bp.si_url_login');

        return (new MailMessage)
            ->subject($subject)
           // ->line('Bonjour Administrateur,')
            ->line('Une nouvelle demande de réinitialisation de mot de passe a été soumise par un utilisateur.')
            ->line('**Détails de la demande :**')
            ->line('- Adresse mail de l\'utilisateur : **' . $this->requester_user->email . '**')
            ->when($last_name_line, fn($message) => $message->line('- ' . $last_name_line))
            ->when($first_name_line, fn($message) => $message->line('- ' . $first_name_line))
            ->when($department_line, fn($message) => $message->line('- ' . $department_line))
            ->line('- Date et heure de la demande : ' . now()->format('d/m/Y à H:i:s'))
            ->line('')
            ->action('Accéder à l\'application', $si_url_login)
            ->line('Merci de votre prompte action.')
            ->salutation('Cordialement,' . PHP_EOL . 'L\'équipe d\'administration de ' . config('app.name'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'password_reset_request_for_admin',
            'requester_email' => $this->requester_user->email,
            'requester_last_name' => $this->requester_user->last_name,
            'requester_first_name' => $this->requester_user->first_name,
            'requester_department' => $this->requester_user->department,
            'requested_at' => now()->toDateTimeString(),
        ];
    }
}
