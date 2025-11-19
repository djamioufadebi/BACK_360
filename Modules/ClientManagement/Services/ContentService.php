<?php

namespace Modules\ClientManagement\Services;

use App\Helpers\FileUploaderHelper;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Modules\ClientManagement\Entities\Content;
use Modules\ClientManagement\Repositories\Eloquent\ContentRepository;

class ContentService 
{
    public function __construct(
        protected ContentRepository $content_repository
    ) {}

    public function getAll(Request $request)
    {
        return $this->content_repository->getAll($request);
    }

    public function create($data): Content
    {
        $image_path = null;

            if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
                $image_path = FileUploaderHelper::uploadFile($data['image'], 'contents_images');
                $data['image_path'] = $image_path;
                unset($data['image']);
            }
        return $this->content_repository->create($data);
    }

    public function findByUUid($uuid): Content
    {
        return $this->content_repository->findByUUid($uuid);
    }

    public function getContentById($id): Content
    {
        return $this->content_repository->findById($id);
    }

    public function update(Content $content, $data): Content
    {
        $data['image_path'] = $this->updateImage($content, $data, 'contents_images');

        $content = $this->content_repository->update($content, $data);

        return $content->fresh();
    }

    public function delete(Content $content): bool
    {
        if ($content->image_path) {
            FileUploaderHelper::deleteFile($content->image_path, 'contents_images');
        }
        return $this->content_repository->delete($content);
    }

    public function setStatus(Content $content, $status): Content
    {
        return $this->content_repository->update($content, ['status' => $status]);
    }

    public function updateImage(Content $content, &$data, $upload_folder)
    {
        $file_path = null;
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $uploaded_image = $data['image'];
            // Un nouveau fichier image est fourni dans la requête
            try {

                // Supprimer l'ancienne image si elle existe
                if ($content->image_path) {
                    FileUploaderHelper::deleteFile($content->image_path, 'contents_images');
                }

                // Télécharger la nouvelle image
                $new_image_url = FileUploaderHelper::uploadFile($uploaded_image, $upload_folder);
                $file_path = $new_image_url; // Met à jour le tableau de données avec la nouvelle URL

            } catch (\Exception $e) {
                throw new \Exception("Échec de la mise à jour de l'image : " . $e->getMessage());
            }
        }

        return $file_path;
    }
}