<?php

namespace Modules\ProductManagement\Services;

use App\Exceptions\BusinessRuleException;
use App\Helpers\FileUploaderHelper;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Modules\ProductManagement\Entities\Category;
use Modules\ProductManagement\Repositories\Eloquent\CategoryRepository;

class CategoryService
{
    public function __construct(protected CategoryRepository $category_repository) {}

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
     * @param  mixed $category
     * @param  mixed $data
     * @return Category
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
     * @param  mixed $uuid
     * @return bool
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
     * @param  mixed $category
     * @param  mixed $data
     * @return void
     */
    public function updateImageOrIcon(Category $category, &$data, $type_file, $upload_folder)
    {
        $file_path = null;
        if($type_file === 'image'){
            $file_path = $category->image_path;
        }else{
            $file_path = $category->icon_path;
        }

        if (isset($data[$type_file]) && $data[$type_file] instanceof UploadedFile) {
            $uploaded_image = $data[$type_file];
            // Un nouveau fichier image est fourni dans la requête
            try {

                // Supprimer l'ancienne image si elle existe
                if ($category->$type_file . '_path') {
                    FileUploaderHelper::deleteFile($category->$type_file . '_path');
                }

                // Télécharger la nouvelle image
                $new_image_url = FileUploaderHelper::uploadFile($uploaded_image, $upload_folder);
                $file_path = $new_image_url; // Met à jour le tableau de données avec la nouvelle URL

            } catch (\Exception $e) {
                Log::error("Erreur lors du téléchargement/suppression de l'image de catégorie pour ID {$category->id}: " . $e->getMessage(), ['exception' => $e]);
                throw new \Exception("Échec de la mise à jour de l'image de catégorie : " . $e->getMessage());
            }
        }      
        

        return $file_path;
    }

    


}
