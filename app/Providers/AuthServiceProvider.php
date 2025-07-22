<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;

use Carbon\Carbon;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Passport;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        Passport::enablePasswordGrant();
        // Durée de validatité 3 jours
        Passport::tokensExpireIn(now()->addDays(3));
        // Durée pour refraichir 6 jours
        Passport::refreshTokensExpireIn(now()->addDays(6));

        VerifyEmail::createUrlUsing(function (object $notifiable) {
            $frontend_url = config('bp.frontend_url').'login/';

            return URL::temporarySignedRoute(
                'verification.verify',
                Carbon::now()->addMinutes(config('auth.verification.expire', 60)),
                [
                    'id' => $notifiable->getKey(),
                    'hash' => sha1($notifiable->getEmailForVerification()),
                ]
            );
        });

        VerifyEmail::toMailUsing(function (object $notifiable) {
            return (new MailMessage)
                ->subject('Vérifiez votre adresse e-mail pour '.config('app.name'))
                ->greeting('Bonjour '.$notifiable->name.',')
                ->line('Veuillez cliquer sur le bouton ci-dessous pour vérifier votre adresse e-mail et activer votre compte.') // Première ligne de texte
                ->action('Vérifier l\'adresse e-mail', config('bp.frontend_url').'login')
                ->line('Ce lien de vérification expirera dans '.config('auth.verification.expire', 60).' minutes.') // Informations sur l'expiration
                ->line('Si vous n\'avez pas créé de compte, aucune action n\'est requise. Vous pouvez ignorer cet e-mail en toute sécurité.') // Ligne supplémentaire
                ->salutation('Cordialement,')
                ->line('L\'équipe '.config('app.name'));
        });
    }
}
