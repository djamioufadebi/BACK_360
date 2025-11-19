<?php

namespace Modules\ClientManagement\Http\Controllers\Public;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Modules\ClientManagement\Http\Requests\ClientRequest;
use Modules\ClientManagement\Services\ClientService;
use Modules\ClientManagement\Transformers\ClientResource;

/**
 * @group Gestion des Clients - Public
 *
 * Ces points de terminaisons permettent de gérer les clients au niveau du portail web.
 */
class PublicClientController extends Controller
{
    public function __construct(protected ClientService $client_service) {}

    /**
     * Créer un compte Client
     *
     * Ce point de terminaison permet de créer un compte Client.
     *
     */
    public function store(ClientRequest $client_request)
    {
        
        // Si google_id présent, on récupère les données Google via access_token fourni côté frontend
        if (!empty($data['google_id']) && $client_request->filled('access_token')) {
            $google_user = Socialite::driver('google')->stateless()->userFromToken($client_request->input('access_token'));

            // On écrase / complète les données validées par les données Google
            $data['last_name'] = $google_user->user['family_name'] ?? $data['last_name'] ?? '';
            $data['first_name'] = $google_user->user['given_name'] ?? $data['first_name'] ?? '';
            $data['email'] = $google_user->email ?? $data['email'] ?? '';
            $data['google_id'] = $google_user->id ?? $data['google_id'];

            // Générer un mot de passe aléatoire si absent
            if (empty($data['password'])) {
                $data['password'] = generateRandomString();
            }
        }
        // Sinon si google_id présent mais pas de access_token, on peut aussi générer le password si vide
        elseif (!empty($data['google_id']) && empty($data['password'])) {
            $data['password'] = generateRandomString();
        }

        $client = $this->client_service->storeClient($client_request->validated());
        Log::info('Client créé avec succès');
        return createdResponse(
            'Client créé avec succès. Un lien de vérification a été envoyé à votre adresse email. Veuillez vérifier votre boîte de réception.',
            new ClientResource($client)
        );
    }
}
