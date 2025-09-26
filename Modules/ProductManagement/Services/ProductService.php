<?php

namespace Modules\ProductManagement\Services;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use App\Helpers\FileUploaderHelper;
use Illuminate\Support\Facades\Log;
use App\Exceptions\BusinessRuleException;
use Illuminate\Validation\ValidationException;
use Modules\ProductManagement\Entities\Product;
use Modules\OrderManagement\Entities\OrderDetail;
use Modules\FileManagement\Services\DocumentService;
use Modules\OrderManagement\Entities\TemporaryCustom;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ProductManagement\Repositories\Eloquent\TagRepository;
use Modules\ProductManagement\Repositories\Eloquent\ProductRepository;
use Modules\ProductManagement\Repositories\Eloquent\OtherCaracteristicRepository;

class ProductService
{

    public function __construct(
        protected ProductRepository $product_repository,
        protected OtherCaracteristicService $other_caracteristic_service,
        protected OtherCaracteristicRepository $other_caracteristic_repository,
        protected CategoryService $category_service,
        protected TagRepository $tag_repository,
        protected DocumentService $document_service
    ) {}

    /**
     * Appelle le repository pour récupérer la liste des produits
     *
     * @param  mixed  $request
     */
    public function getAllProducts(Request $request)
    {
        return $this->product_repository->getAllProducts($request);
    }


    /**
     * Appelle le repository pour récupérer un produit par son uuid
     *
     * @param  mixed $uuid
     * @return Product
     */
    public function getProductByUuid($uuid): Product
    {
        $product = $this->product_repository->findByUuid($uuid);
        if (! $product) {
            throw new ModelNotFoundException('Produit non trouvé.');
        }

        return $product;
    }

    /**
     * Appelle le repository pour récupérer un produit par son uuid
     *
     * @param  mixed $slug
     * @return Product
     */
    public function getProductBySlug($slug): Product
    {
        $product = $this->product_repository->findBySlug($slug);
        if (! $product) {
            throw new ModelNotFoundException('Produit non trouvé.');
        }

        return $product;
    }

    /**
     * Appelle le repository pour récupérer un produit par son id
     *
     * @param  mixed $uuid
     * @return Product
     */


    public function getProductById($id): Product
    {
        $product = $this->product_repository->findById($id);
        if (! $product) {
            throw new ModelNotFoundException('Produit non trouvé.');
        }

        return $product;
    }


    /**
     * Appelle le repository pour créer un produit
     *
     * @param  mixed  $data
     */
    public function createProduct($data): Product
    {
        $data['image_path'] = null;

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $file_path =  FileUploaderHelper::uploadFile($data['image'], 'product_images');
            $data['image_path'] = $file_path;
            unset($data['image']);
        }

        return DB::transaction(function () use ($data) {
            // Obtenir l'id de la catégorie
            $category = $this->category_service->getCategoryByUuid($data['category_id']);
            $data['category_id'] = $category->id;

            $product_type = $category->product_type;
            // Première lettre A ou S
            $prefix = $product_type[0];
            // Le numéro de l'id à attribuer
            $next_id = getNextModelIDForProduct($product_type);
            // Génération de la référence
            $data['reference'] = generateRegistration($prefix, $next_id);

            $product = $this->product_repository->create($data);
            // Ajouter les caractéristiques des produits s'il en existe

            if (isset($data['caracteristics']) && is_array($data['caracteristics'])) {
                foreach ($data['caracteristics'] as $carac) {
                    // S'assurer que la valeur est encodée en JSON si elle ne l'est pas déjà
                    $value_to_store = is_array($carac['value']) ? json_encode($carac['value']) : $carac['value'];

                    $this->other_caracteristic_service->createCaracteristic([
                        'product_id' => $product->id,
                        'label' => $carac['label'],
                        'type_label' => $carac['type_label'],
                        'value' => $value_to_store,
                    ]);
                }
            }

            // Ajouter les étiquettes s'il en existe
            if (isset($data['tags'])) {
                $this->product_repository->syncTags($product, $data['tags']);
            }

            // Uploader des images supplémentaires
            if (isset($data['additional_images'])) {
                foreach ($data['additional_images'] as $image) {
                    $this->document_service->createDocument($product, $image, 'product_images');
                }
            }

            return $product->load('category', 'caracteristics', 'tags', 'documents');
        });
    }

    /**
     * Appelle le repository pour mettre à jour un produit
     *
     * @param  mixed $uuid
     * @param  mixed $data
     * @return Product
     */
    public function updateProduct($product, $data): Product
    {
        if (isset($data['category_id'])) {
            // Trouver l'id de la catégorie car le c'est le uuid de cette dernière qu'on reçoit
            $category = $this->category_service->getCategoryByUuid($data['category_id']);
            // Si c'est trouvé, remplacé le uuid reçu par le vrai id avant mise à jour
            $data['category_id'] = $category->id;
        }

        // Mettre à jour l'image
        $data['image_path'] = $this->updateImage($product, $data);

        return DB::transaction(function () use ($product, $data) {
            // Gérer les caracteristiques
            if (array_key_exists('caracteristics', $data)) {
                $this->syncOtherCaracteristics($product, $data['caracteristics'] ?? []);
            }

            // Gérer les tags
            if (isset($data['tags'])) {
                foreach ($data['tags'] as $tag_uuid) {
                    if (!$this->tag_repository->findByUuid($tag_uuid)) {
                        throw new ValidationException('Vérifier que toutes les étiquettes existent.');
                    }
                }
                // Synchronise les tags avec les nouveaux UUIDs
                $this->product_repository->syncTags($product, $data['tags']);
                unset($data['tags']); // Retirer les tags des données
            }

            // Gérer les images additionnelles
            if (isset($data['additional_images'])) {
                $this->syncAdditionalImages($product, $data['additional_images']);
            }

            $this->product_repository->update($product, $data);


            return $product->load('category', 'caracteristics', 'tags', 'documents');
        });
    }

    /**
     * Appelle le repository pour supprimer un produit
     *
     * @param  mixed  $product
     */
    public function deleteProduct($product): bool
    {
        return DB::transaction(function () use ($product) {
            //$is_ordered = OrderDetail::where('product_id', $product->id)->exists();

            // if ($is_ordered) {
            //     throw new BusinessRuleException("Ce produit ne peut pas être supprimé car il a déjà été commandé.");
            // }

            $product->loadMissing('caracteristics', 'tags', 'documents');

            // Suppression des caractéristiques
            if ($product->caracteristics->isNotEmpty()) {
                $caracteristic_uuids = $product->caracteristics->pluck('uuid')->toArray();
                $this->other_caracteristic_repository->deleteManyByUuids($caracteristic_uuids);
            }

            // Suppression des documents
            if ($product->documents->isNotEmpty()) {
                foreach ($product->documents as $document) {
                    $this->document_service->deleteDocument($document);
                }
            }

            // Suppression de l'image principale du produit
            if ($product->image_path) {
                FileUploaderHelper::deleteFile($product->image_path);
            }

            // Suppression du produit
            $deleted = $this->product_repository->delete($product);

            if (!$deleted) {
                throw new \Exception("Échec de la suppression du produit.");
            }

            return true;
        });
    }


    /**
     * updateImage
     *
     * @param  mixed $product
     * @param  mixed $data
     * @return void
     */
    public function updateImage(Product $product, &$data)
    {
        $data['image_path'] = $product->image_path;

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $uploaded_image = $data['image'];

            // Un nouveau fichier image est fourni dans la requête
            try {
                // Supprimer l'ancienne image si elle existe
                if ($product->image_path) {
                    FileUploaderHelper::deleteFile($product->image_path);
                }

                // Télécharger la nouvelle image
                $new_image_url = FileUploaderHelper::uploadFile($uploaded_image, 'product_images');
                $data['image_path'] = $new_image_url; // Met à jour le tableau de données avec la nouvelle URL

            } catch (\Exception $e) {
                Log::error("Erreur lors du téléchargement/suppression de l'image de catégorie pour ID {$product->id}: " . $e->getMessage(), ['exception' => $e]);
                throw new \Exception("Échec de la mise à jour de l'image de catégorie : " . $e->getMessage());
            }
        }
        // L'ancienne image est supprimée normalement
        else if (array_key_exists('image', $data) && is_null($data['image'])) {
            try {
                // Supprime l'ancienne image si elle existe
                if ($product->image_path) {
                    FileUploaderHelper::deleteFile($product->image_path);
                }
                // Met image_path à null dans le tableau
                $data['image_path'] = null;
            } catch (\Exception $e) {
                Log::error("Erreur lors de la suppression de l'image de catégorie pour ID {$product->id} (tentative de suppression explicite): " . $e->getMessage(), ['exception' => $e]);
                throw new \Exception("Échec de la suppression de l'image de catégorie : " . $e->getMessage(), 0, $e);
            }
        }
        // La mise à jour ne concerne pas l'image uploadée, elle n'a  pas été touchée
        else {
            // si quelqu'un envoie quelque chose par erreur qui n'est pas un fichier ou null, on l'ignore.
            if (array_key_exists('image', $data)) {
                //Log::warning("Le champ 'image' pour la catégorie ID {$product->id} n'est ni un fichier ni null. Il sera ignoré.");
            }
        }

        return $data['image_path'];
    }


    /**
     * syncOtherCaracteristics
     *
     * @param  mixed $product
     * @param  mixed $new_caracteristics_data
     * @return void
     */
    protected function syncOtherCaracteristics(Product $product, $new_caracteristics_data)
    {
        // Indexer la collection par uuid 
        $existing_caracteristics = $product->caracteristics->keyBy('uuid');
        // Initialiser le tableau devant contenir les uuid manipulés pour être conservé
        $caracteristics_uuid_to_keep = [];

        foreach ($new_caracteristics_data as $carac_data) {
            // Récupérer le uuid de la caractéristique
            $caracteristic_uuid = $carac_data['uuid'] ?? null;
            // Vérifier si la value est un tableau, si oui on convertit en chaine json sinon on utilise la valeur
            $value_to_store = is_array($carac_data['value']) ? json_encode($carac_data['value']) : $carac_data['value'];
            $carac_data['value'] = $value_to_store;
            // Si le uuid est bien fourni et que ce dernier existe déjà dans le tableau existing_caracteristics,
            // C'est que c'est une mise à jour qu'il faut faire
            if ($caracteristic_uuid && $existing_caracteristics->has($caracteristic_uuid)) {
                // La mettre à jour
                $this->other_caracteristic_service->updateCaracteristic($caracteristic_uuid, $carac_data);
                $caracteristics_uuid_to_keep[] = $caracteristic_uuid;
            } else {
                // Dans ce cas, c'est une nouvelle caractéristique à créer
                $carac_data['product_id'] = $product->id;
                // Créer la caractéristique
                $this->other_caracteristic_service->createCaracteristic($carac_data);
            }
        }
        // Parcourir toutes les caractéristiques qui existaient pour le produit avant la mise à jour
        $caracteristics_to_delete = $existing_caracteristics->filter(function ($caract) use ($caracteristics_uuid_to_keep) {
            // Si le uuid de la caractéristique n'est pas trouvé dans caracteristics_uuid_to_keep, 
            // la fonction retourne true et donc la met dans les caractéristiques à supprimer
            return !in_array($caract->uuid, $caracteristics_uuid_to_keep);
        });
        // Vérifier si effectivement il y a des caractéristqiues à supprimer
        if ($caracteristics_to_delete->isNotEmpty()) {
            $this->other_caracteristic_repository->deleteManyByUuids($caracteristics_to_delete->pluck('uuid')->toArray());
        }
    }


    /**
     * syncAdditionalImages
     *
     * @param  mixed $product
     * @param  mixed $new_images_data
     * @return void
     */
    protected function syncAdditionalImages(Product $product, $new_images_data)
    {
        // Indexer les documents existants
        $existing_images = $product->documents->keyBy('uuid');

        // Initialiser un tableau pour stocker les uuids des documents qui doivent être conservés.
        $images_uuids_to_keep = [];

        foreach ($new_images_data as $image_data) {

            if ($image_data instanceof UploadedFile) {
                $new_file = $image_data; // Le fichier est l'élément lui-même
                $image_uuid = null; // Pas d'UUID pour une nouvelle image de cette façon

            } elseif (is_array($image_data)) {
                $image_uuid = $image_data['uuid'] ?? null;
                $new_file = $image_data['document_path'] ?? null;
            } else {
                // Gérer les cas inattendus
                Log::warning('Données d\'image inattendues', ['data' => $image_data]);
                // Passer à la prochaine itération
                continue;
            }


            // Vérifier si le document existe déjà et si son uuid est fourni.
            if ($image_uuid && $existing_images->has($image_uuid)) {
                // Ajouter le uuid du document à la liste de ceux à conserver.
                $images_uuids_to_keep[] = $image_uuid;
            } elseif ($new_file instanceof \Illuminate\Http\UploadedFile) {

                // C'est un nouveau document à créer 
                $this->document_service->createDocument(
                    $product,
                    $new_file,
                    'product_images'
                );
            }
        }

        // Identifier les documents existants qui n'ont pas été traités
        // Ces documents sont considérés comme "supprimés" implicitement par l'utilisateur.
        $images_to_delete = $existing_images->filter(function ($doc) use ($images_uuids_to_keep) {
            return !in_array($doc->uuid, $images_uuids_to_keep);
        });

        // Si des documents doivent être supprimés
        if ($images_to_delete->isNotEmpty()) {
            // Les supprimer un par un via le service de documents.
            foreach ($images_to_delete as $doc) {
                $this->document_service->deleteDocument($doc);
            }
        }
    }


    /**
     * associateProductToStore
     *
     * @param  mixed $product_uuid
     * @param  mixed $store_uuid
     * @param  mixed $stock
     * @return bool
     */
    public function affectProductToStore($product_uuid, $store_uuid, $stock): bool
    {
        if ($stock < 0) {
            throw new BusinessRuleException("Le stock ne peut pas être négatif.");
        }
        return $this->product_repository->affectProductToStore($product_uuid, $store_uuid, $stock);
    }


    /**
     * updateProductAssociation
     *
     * @param  mixed $product_uuid
     * @param  mixed $store_uuid
     * @param  mixed $stock
     * @return bool
     */
    public function updateProductAssociation($product_uuid, $store_uuid, $stock): bool
    {
        if ($stock < 0) {
            throw new BusinessRuleException("Le stock ne peut pas être négatif.");
        }
        return $this->product_repository->updateProductStoreStock($product_uuid, $store_uuid, $stock);
    }


    /**
     * dissociateProductFromStore
     *
     * @param  mixed $product_uuid
     * @param  mixed $store_uuid
     * @return bool
     */
    public function dissociateProductFromStore($product_uuid, $store_uuid): bool
    {
        return $this->product_repository->detachProductFromStore($product_uuid, $store_uuid);
    }


    // public function resumeCustomization($token)
    // {
    //     $temporary_custom = TemporaryCustom::where('access_token', hash('sha256', $token))->first();

    //     if (!$temporary_custom || Carbon::now()->greaterThan($temporary_custom->token_expires_at) || $temporary_custom->token_used_at) {
    //         return null;
    //     }
    //     return $temporary_custom;
    // }
}
