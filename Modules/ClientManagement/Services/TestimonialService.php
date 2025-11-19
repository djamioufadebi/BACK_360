<?php

namespace Modules\ClientManagement\Services;

use App\Helpers\FileUploaderHelper;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Modules\ClientManagement\Entities\Testimonial;
use Modules\ClientManagement\Repositories\Eloquent\TestimonialRepository;

class TestimonialService 
{
    public function __construct(
        protected TestimonialRepository $testimonial_repository,
    ) {}

    public function getAllTestimonials(Request $request)
    {
        return $this->testimonial_repository->getAll($request);
    }

    public function getTestimonialByUuid($uuid): Testimonial
    {
        return $this->testimonial_repository->findByUuid($uuid);
    }

    public function getTestimonialById($id): Testimonial
    {
        return $this->testimonial_repository->findById($id);
    }

    public function createTestimonial($data): Testimonial
    {
        return DB::transaction(function () use ($data) {

            $picture_path = null;

            if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
                $picture_path = FileUploaderHelper::uploadFile($data['image'], 'testimonials_images');
                $data['picture_path'] = $picture_path;
                unset($data['image']);
            }

            $testimonial = $this->testimonial_repository->create($data);

            return $testimonial;
        });
    }

    public function updateTestimonial($testimonial, $data): Testimonial
    {
        return DB::transaction(function () use ($testimonial, $data) {

            $data['picture_path'] = $this->updateImage($testimonial, $data, 'testimonials_images');

            $this->testimonial_repository->update($testimonial, $data);

            return $testimonial->refresh();
        });
    }

    public function deleteTestimonial(Testimonial $testimonial): bool
    {
        if ($testimonial->image_path) {
            FileUploaderHelper::deleteFile($testimonial->image_path, 'testimonials_images');
        }
        return $this->testimonial_repository->delete($testimonial);
    }

    public function setTestimonialStatus($testimonial): Testimonial
    {
        $status = !$testimonial->status;
        return $this->testimonial_repository->update($testimonial, ['status' => $status]);
    }

    public function updateImage(Testimonial $testimonial, &$data, $upload_folder)
    {
        $file_path = null;
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $uploaded_image = $data['image'];
            // Un nouveau fichier image est fourni dans la requête
            try {

                // Supprimer l'ancienne image si elle existe
                if ($testimonial->picture_path) {
                    FileUploaderHelper::deleteFile($testimonial->picture_path);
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