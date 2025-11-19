<?php

namespace Modules\ClientManagement\Services;

use App\Exceptions\BusinessRuleException;
use App\Helpers\FileUploaderHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\ClientManagement\Entities\Banner;
use Modules\ClientManagement\Repositories\Eloquent\BannerRepository;
use Modules\ProductManagement\Services\DocumentService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class BannerService
{
    public function __construct(
        protected BannerRepository $banner_repository,
        protected DocumentService $document_service
    ) {}

    public function getAllBanners(Request $request)
    {
        return $this->banner_repository->getAll($request);
    }

    public function getBannerByUuid($uuid): Banner
    {
        return $this->banner_repository->findByUuid($uuid);
    }

    public function getBannerById($id): Banner
    {
        return $this->banner_repository->findById($id);
    }

    public function createBanner($data): Banner
    {
        return DB::transaction(function () use ($data) {

            $image_path = null;

            if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
                $image_path = FileUploaderHelper::uploadFile($data['image'], 'banner_images');
                $data['image_path'] = $image_path;
                unset($data['image']);
            }

            $banner = $this->banner_repository->create($data);

            return $banner;
        });
    }

    public function updateBanner($banner, $data): Banner
    {
        return DB::transaction(function () use ($banner, $data) {

            $data['image_path'] = $this->updateImage($banner, $data, 'banner_images');
           
            $this->banner_repository->update($banner, $data);

            return $banner->refresh();
        });
    }

    public function deleteBanner(Banner $banner): bool
    {
        if ($banner->image_path) {
            FileUploaderHelper::deleteFile($banner->image_path, 'banner_images');
        }
        return $this->banner_repository->delete($banner);
    }

    public function setBannerStatus($banner): Banner
    {
        $status = !$banner->status;
        return $this->banner_repository->update($banner, ['status' => $status]);
    }

    public function updateImage(Banner $banner, &$data, $upload_folder)
    {
        $file_path = $banner->image_path;
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $uploaded_image = $data['image'];
            // Un nouveau fichier image est fourni dans la requête
            try {

                // Supprimer l'ancienne image si elle existe
                if ($banner->image_path) {
                    FileUploaderHelper::deleteFile($banner->image_path);
                }

                // Télécharger la nouvelle image
                $new_image_url = FileUploaderHelper::uploadFile($uploaded_image, $upload_folder);
                $file_path = $new_image_url; // Met à jour le tableau de données avec la nouvelle URL

            } catch (\Exception $e) {
                throw new \Exception("Échec de la mise à jour de l'image de la bannière : " . $e->getMessage());
            }
        }


        return $file_path;
    }
}
