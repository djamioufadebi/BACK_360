<?php

namespace Modules\AccessManagement\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class VerificationController extends Controller
{
    public function verify(Request $request, int $id, string $hash): RedirectResponse
    {
        $user = User::findOrFail($id);

        // Vérifier si l'URL est valide et non falsifiée.
        // Il vérifie le hash, l'expiration et que l'URL n'a pas été altérée.
        // Il vérifie aussi que les paramètres 'id' et 'hash' correspondent bien à l'URL générée.
        if (! URL::hasValidSignature($request)) {
            Log::warning("Tentative de vérification d'email avec une URL invalide ou expirée pour l'utilisateur ID: ".$id);

            return redirect(env('FRONTEND_URL').'login/verification-status?status=invalid-expired');
        }

        // Vérifier que l'utilisateur existe et que le hash correspond.
        if (! $user || sha1($user->getEmailForVerification()) !== $hash) {
            Log::warning("Tentative de vérification d'email avec un utilisateur non trouvé ou un hash invalide pour l'utilisateur ID: ".$id);

            return redirect(env('FRONTEND_URL').'login/verification-status?status=invalid-user-hash');
        }

        // Si l'email est déjà vérifié, renvoyer un message approprié.
        if ($user->hasVerifiedEmail()) {
            Log::info('Utilisateur a déjà vérifié son email.');

            return redirect(env('FRONTEND_URL').'login/verification-status?status=already-verified');
        }

        // Marquer l'email comme vérifié.
        $user->markEmailAsVerified();

        // Déclencher l'événement `Verified`.
        // D'autres listeners peuvent réagir à cet événement (ex: envoyer un email de bienvenue).
        event(new Verified($user));

        Log::info("Email de l'utilisateur vérifié avec succès.");

        return redirect(env('FRONTEND_URL').'login');
    }

    public function resend(Request $request)
    {
        // L'utilisateur doit être authentifié via le garde 'api' pour demander un renvoi.
        $user = $request->user('api');

        if (! $user) {
            Log::warning("Tentative de renvoi d'email de vérification par un utilisateur non authentifié.");

            return response()->json([
                'message' => 'Veuillez vous authentifier pour demander un nouvel email de vérification.',
            ], Response::HTTP_UNAUTHORIZED); // 401 Unauthorized
        }

        // Si l'email est déjà vérifié, ne pas renvoyer.
        if ($user->hasVerifiedEmail()) {
            Log::info('Utilisateur a déjà vérifié son email, pas de renvoi.');

            return response()->json([
                'message' => 'Votre adresse email est déjà vérifiée.',
            ], Response::HTTP_OK); // 200 OK
        }

        // Envoyer la notification d'email de vérification.
        $user->sendEmailVerificationNotification();

        Log::info("Email de vérification renvoyé pour l'utilisateur ID: ".$user->id);

        return response()->json([
            'message' => 'Un nouveau lien de vérification a été envoyé à votre adresse email.',
        ], Response::HTTP_OK); // 200 OK
    }
}
