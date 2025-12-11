<?php

namespace Modules\ProductManagement\Services;

use App\Exceptions\BusinessRuleException;
use App\Helpers\FileUploaderHelper;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\ProductManagement\Entities\Category;
use Modules\ProductManagement\Repositories\Eloquent\CategoryRepository;
use Modules\ProductManagement\Repositories\Eloquent\OtherCaracteristicRepository;
use Modules\ProductManagement\Repositories\Eloquent\ProductRepository;

class CategoryService
{
    public function __construct(protected CategoryRepository $category_repository,
        protected ProductRepository $product_repository,
        protected OtherCaracteristicRepository $other_caracteristic_repository,
        protected StoreService $store_service
    ) {}

    /**
     * Appelle le repository pour récupérer la liste des catégories
     *
     * @param  mixed  $request
     * @return void
     */
    public function getAllCategories(Request $request)
    {
        return $this->category_repository->getAllCategories($request);
    }

    /**
     * Appelle le repository pour récupérer la liste des catégories du menu
     *
     * @param  mixed  $request
     * @return void
     */
    public function getMenuCategories()
    {
        return $this->category_repository->getMenuCategories();
    }

    /**
     * Appelle le repository pour récupérer une catégorie par son id
     *
     * @param  mixed  $id
     */
    public function getCategoryById($id): Category
    {
        $category = $this->category_repository->findById($id);
        if (! $category) {
            throw new ModelNotFoundException('Catégorie non trouvée.');
        }

        return $category;
    }

    public function getCategoryByUuid($uuid): Category
    {
        $category = $this->category_repository->findByUuid($uuid);
        if (! $category) {
            throw new ModelNotFoundException('Catégorie non trouvée.');
        }

        return $category;
    }

    public function getCategoryBySlug($slug): Category
    {
        $category = $this->category_repository->findBySlug($slug);
        if (! $category) {
            throw new ModelNotFoundException('Catégorie non trouvée.');
        }

        return $category;
    }

    /**
     * Appelle le repository pour créer une catégorie
     *
     * @param  mixed  $data
     */
    public function createCategory($data): Category
    {
        $data['image_path'] = null;
        $data['icon_path'] = null;

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            // Appelle le helper en lui passant directement l'instance du fichier et le dossier
            $imagePath = FileUploaderHelper::uploadFile($data['image'], 'category_images');
            // Stocke le chemin d'accès dans le tableau de données
            $data['image_path'] = $imagePath;
            // Supprime l'instance de fichier du tableau $data pour éviter de la passer au modèle
            unset($data['image']);
        }

        // Gérer l'upload de l'icône si elle est présente et est une instance de fichier uploadé
        if (isset($data['icon']) && $data['icon'] instanceof UploadedFile) {
            // Appelle le helper en lui passant directement l'instance du fichier et le dossier
            $icon_path = FileUploaderHelper::uploadFile($data['icon'], 'icon_images');
            // Stocke le chemin d'accès dans le tableau de données
            $data['icon_path'] = $icon_path;
            // Supprime l'instance de fichier du tableau $data
            unset($data['icon']);
        }

        $category = $this->category_repository->create($data);

        return $category;
    }

    /**
     * Appelle le repository pour mettre à jour une catégorie
     *
     * @param  mixed  $category
     * @param  mixed  $data
     */
    public function updateCategory($category, $data): Category
    {
        // Mettre à jour l'image
        $data['image_path'] = $this->updateImageOrIcon($category, $data, 'image', 'category_images');

        // Mettre à jour l'icône
        $data['icon_path'] = $this->updateImageOrIcon($category, $data, 'icon', 'icon_images');

        $this->category_repository->update($category, $data);

        return $category;
    }

    /**
     * Appelle le repository pour supprimer une catégorie
     *
     * @param  mixed  $uuid
     */
    public function deleteCategory($category): bool
    {
        if ($category->image_path) {
            FileUploaderHelper::deleteFile($category->image_path, 'category_images');
        }

        // Si la catégorie a au moins un produit
        if (count($category->products) > 0) {
            throw new BusinessRuleException('Impossible de supprimer cette catégorie. Un produit au moins y est associé.');
        }

        return $this->category_repository->delete($category);
    }

    /**
     * Mettre à jour l'image ou l'icône de la catégorie
     *
     * @param  mixed  $category
     * @param  mixed  $data
     * @return void
     */
    public function updateImageOrIcon(Category $category, &$data, $type_file, $upload_folder)
    {
        $file_path = null;
        if ($type_file === 'image') {
            $file_path = $category->image_path;
        } else {
            $file_path = $category->icon_path;
        }

        if (isset($data[$type_file]) && $data[$type_file] instanceof UploadedFile) {
            $uploaded_image = $data[$type_file];
            // Un nouveau fichier image est fourni dans la requête
            try {

                // Supprimer l'ancienne image si elle existe
                if ($category->$type_file.'_path') {
                    FileUploaderHelper::deleteFile($category->$type_file.'_path');
                }

                // Télécharger la nouvelle image
                $new_image_url = FileUploaderHelper::uploadFile($uploaded_image, $upload_folder);
                $file_path = $new_image_url; // Met à jour le tableau de données avec la nouvelle URL

            } catch (\Exception $e) {
                Log::error("Erreur lors du téléchargement/suppression de l'image de catégorie pour ID {$category->id}: ".$e->getMessage(), ['exception' => $e]);
                throw new \Exception("Échec de la mise à jour de l'image de catégorie : ".$e->getMessage());
            }
        }

        return $file_path;
    }

    public function importProducts(Category $category, array $products): array
    {
        $successCount = 0;
        $errors = [];

        DB::transaction(function () use ($category, $products, &$successCount, &$errors) {
            foreach ($products as $index => $item) {
                try {
                    if (empty($item['name'])) {
                        throw new BusinessRuleException('nom manquant');
                    }

                    $product_type = $category->product_type;
                    // Première lettre A ou S
                    $prefix = $product_type[0];
                    // Le numéro de l'id à attribuer
                    $next_id = getNextModelIDForProduct($product_type);
                    // Génération de la référence
                    $item['reference'] = generateRegistration($prefix, $next_id);

                    $productData = [
                        'category_id' => $category->id,
                        'reference' => $item['reference'],
                        'name' => $item['name'],
                        'price' => $item['price'],
                        'partner_price' => $item['partner_price'] ?? null,
                        'description' => $item['description'] ?? null,
                        'group_tax' => $item['group_tax'] ?? null,
                        'config_code' => $item['config_code'] ?? null,
                        'location' => $item['location'] ?? null,
                        'is_in_catalog' => $item['is_in_catalog'] ?? true,
                        'is_active' => $item['is_active'] ?? true,
                        'is_customizable' => $item['is_customizable'] ?? true,
                        'is_highlighted_product' => $item['is_highlighted_product'] ?? true
                    ];

                    $product = $this->product_repository->create($productData);

                    if (! empty($item['characteristics'])) {
                        foreach ($item['characteristics'] as $char) {
                            $this->other_caracteristic_repository->create([
                                'product_id' => $product->id,
                                'label' => $char['label'],
                                'type_label' => $char['type_label'] ?? 'text',
                                'value' => is_array($char['value']) ? json_encode($char['value']) : $char['value'],
                            ]);
                        }
                    }

                    if (! empty($item['tags'])) {
                        $tagUuids = is_array($item['tags']) ? $item['tags'] : [$item['tags']];
                        $this->product_repository->syncTags($product, $tagUuids);
                    }

                    $successCount++;

                } catch (\Exception $e) {
                    Log::error('Import error', ['item' => $item, 'error' => $e->getMessage()]);

                    $errors[] = [
                        'line' => (int) $index + 2,
                        'reference' => $item['reference'] ?? 'inconnue',
                        'error' => $e->getMessage(),
                    ];
                }
            }
        });

        return [
            'total' => count($products),
            'imported' => $successCount,
            'failed' => count($errors),
            'errors' => $errors,
        ];
    }

}
