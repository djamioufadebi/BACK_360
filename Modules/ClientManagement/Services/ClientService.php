<?php

namespace Modules\ClientManagement\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Exceptions\BusinessRuleException;
use Modules\ClientManagement\Entities\Client;
use Modules\FileManagement\Services\DocumentService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AccessManagement\Repositories\Eloquent\UserRepository;
use Modules\ClientManagement\Repositories\Eloquent\ClientRepository;
use Modules\HRManagement\Entities\Employee;

/**
 * ClientService
 */
class ClientService
{
    public function __construct(
        protected ClientRepository $client_repository,
        protected UserRepository $user_repository,
        protected DocumentService $document_service,
        protected WalletService $wallet_service
    ) {}


    public function getAllClients(Request $request)
    {
        return $this->client_repository->getAllClients($request);
    }


    /**
     * Création de client
     *
     * @param  mixed $data
     * @return Client
     */
    public function storeClient($data): Client
    {
        // On effectue la vérification 
        $existing_user = $this->checkUserExistenceAndType($data['email'], true);

        return DB::transaction(function () use ($data, $existing_user) {
            if (!$existing_user) {
                $client = $this->client_repository->findByEmail($data['email']);
                if ($client) {
                    // Cas 5 : Un client existe sans utilisateur associé. On crée le user et on l'attache.
                    $this->createUserForClient($client, $data);
                    return $client;
                }
            }

            $client = $this->client_repository->createClient($data);
            $this->createUserForClient($client, $data);

            $this->wallet_service->createWallet([
                'client_id' => $client->id,
                'balance' => 0,
                'status' => true,
            ]);

            return $client;
        });
    }


    private function checkUserExistenceAndType($email, $is_register = false): ?User
    {
        $existing_user = $this->user_repository->findByEmail($email);

        if ($existing_user) {

            // L'utilisateur existe déjà et est un employé
            if ($existing_user->target_type === Employee::class) {

                throw new BusinessRuleException(
                    'Cette adresse mail est déjà utilisée. Veuillez utiliser une autre adresse mail valide.'
                );
            }

            // Si la vérification est pour l'enregistrement et que l'utilisateur est déjà un client, on lève une exception.
            if ($is_register && $existing_user->target_id) {
                throw new BusinessRuleException('Cette adresse mail est déjà utilisée.');
            }
        }

        return $existing_user;
    }


    public function findOrCreateClientForOperations($data): Client
    {

        if (!isset($data['email'])) {
            throw new BusinessRuleException('L\'adresse mail du client est obligatoire.');
        }
        // On vérifie l'existence de l'utilisateur et son type
        $existing_user = $this->checkUserExistenceAndType($data['email']);

        if ($existing_user) {
            // Cas 3 : L'utilisateur existe déjà.
            $client = $this->client_repository->getClientById($existing_user->target_id);

            if (!$client) {
                throw new ModelNotFoundException('Client associé à l\'utilisateur non trouvé.');
            }
            return $client;
        }

        $client = $this->client_repository->findByEmail($data['email']);
        if ($client) {
            // Cas 5 : Un client existe
            return $client;
        }

        // Cas 4 & 5 : L'utilisateur n'existe pas. On gère la logique de "find or create" dans une transaction.
        return DB::transaction(function () use ($data) {
            // Cas 4 : Le client et l'utilisateur n'existent pas. On crée le client
            $new_client = $this->client_repository->createClient($data);
            $this->wallet_service->createWallet([
                'client_id' => $new_client->id,
                'balance' => 0,
                'status' => true,
            ]);
            return $new_client;
        });
    }


    private function createUserForClient(Client $client, array $data): User
    {
        $user = $this->user_repository->createUser([
            'last_name' => $data['last_name'] ?? null,
            'first_name' => $data['first_name'] ?? null,
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'target_id' => $client->id,
            'target_type' => get_class($client),
        ]);
        $user->assignRole('client');

        // Envoi du mail de vérification
        $user->sendEmailVerificationNotification();

        return $user;
    }

    public function setClientType(Client $client, $data)
    {
        // S c'est un client, possibilité de joindre le contrat de partenariat
        if ($data['type'] === 'PARTNER') {
            if (isset($data['partnership_agreement'])) {
                $file = $data['partnership_agreement'];

                if ($file->getMimeType() !== 'application/pdf') {
                    throw new BusinessRuleException("Le fichier de contrat de partenariat doit être au format PDF.");
                }

                $this->document_service->createDocument($client, $file, 'partnership_agreements');
            }
        }
        return $this->client_repository->updateType($client, $data['type']);
    }

    public function setClientCategory(Client $client, $request)
    {
        return $this->client_repository->updateCategory($client, $request->category);
    }


    public function updateClientAndUser(Client $client, $data): Client
    {
        if (isset($data['email'])) {
            throw new BusinessRuleException('L\'adresse mail ne peut pas être modifiée.');
        }

        return DB::transaction(function () use ($client, $data) {
            // On remplit le modèle client avec les nouvelles données sans sauvegarder.
            $client->fill($data);

            // On vérifier si des champs clés pour l'utilisateur ont été modifiés.
            $user_fields_changed = $client->isDirty('first_name') || $client->isDirty('last_name');

            if ($user_fields_changed) {
                // On vérifie s'il existe un utilisateur lié à ce client.
                $existing_user = $client->user;
                // Si un utilisateur est trouvé
                if ($existing_user) {
                    $user_data_to_update = [];
                    if (isset($data['first_name'])) {
                        $user_data_to_update['first_name'] = $data['first_name'];
                    }
                    if (isset($data['last_name'])) {
                        $user_data_to_update['last_name'] = $data['last_name'];
                    }

                    // On met à jour l'utilisateur si des données sont présentes.
                    if (!empty($user_data_to_update)) {
                        $this->user_repository->updateUser($existing_user, $user_data_to_update);
                    }
                }
            }
            // On sauvegarde le modèle client.
            $client->save();
            return $client;
        });
    }

    public function deleteClient(Client $client): bool
    {
        // if ($client->orders()->exists()) {
        //     throw new BusinessRuleException(
        //         'Impossible de supprimer ce client car il a déjà passé au moins une commande.'
        //     );
        // }

        if ($client->wallet) {
            if ($client->wallet->wallet_movements()->exists()) {
                throw new BusinessRuleException(
                    'Impossible de supprimer ce client car son portefeuille a déjà eu des mouvements.'
                );
            }
        }

        return DB::transaction(function () use ($client) {
            // On supprime l'utilisateur lié si il existe.
            $user = $client->user;
            if ($user) {
                $this->user_repository->deleteUser($user);
            }

            // On supprimer le portefeuille.
            if ($client->wallet) {
                $client->wallet->delete();
            }

            return $this->client_repository->deleteClient($client);
        });
    }


    public function storeClientFromAdminPanel($data): Client
    {
        // On effectue la vérification 
        $this->checkUserExistenceAndType($data['email'], true);

        return DB::transaction(function () use ($data) {
            $client = $this->client_repository->createClient($data);

            $this->wallet_service->createWallet([
                'client_id' => $client->id,
                'balance' => 0,
                'status' => true,
            ]);

            return $client;
        });
    }
}
