<?php

namespace Modules\ProductManagement\Services;

use App\Helpers\FileUploaderHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Modules\ClientManagement\Entities\Message;
use Modules\ProductManagement\Entities\Document;
use Modules\ProductManagement\Repositories\Eloquent\DocumentRepository;

class DocumentService
{
    public function __construct(protected DocumentRepository $document_repository) {}

    public function createDocument(
        Model $target,
        UploadedFile $file,
        $upload_folder,
        $disk = 'b2'
    ): Document {
        $file_path = FileUploaderHelper::uploadFile($file, $upload_folder, $disk);

        $document = $target->documents()->create([
            'document_type' => $file->getMimeType(),
            'document_path' => $file_path,
            'document_title' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(), // Taille du fichier en octets
            'target_id' => $target->id,
            'target_type' => get_class($target)
        ]);

        return $document;
    }

  
    public function updateDocument(
        ?Document $existing_document,
        Model $target,
        ?UploadedFile $new_file,
        $upload_folder,
        $document_data = [],
        $disk = 'b2'
    ): Document {
        // S'il n'y a pas de nouveau fichier et pas de document existant fourni (ce ne devrait pas arriver dans syncAdditionalImages)
        // ou on attendait un nouveau fichier mais il n'y en a pas, et on ne met pas à jour un existant.
        if (is_null($new_file) && is_null($existing_document)) {
            throw new \InvalidArgumentException("Impossible de créer ou de mettre à jour un document sans fichier ni document existant.");
        }

        // Il y a un nouveau fichier à uploader
        if ($new_file instanceof UploadedFile) {
            // Si un document existant doit être remplacé, supprimez l'ancien fichier
            if ($existing_document && $existing_document->document_path) {
                try {
                    FileUploaderHelper::deleteFile($existing_document->document_path, $disk);
                } catch (\Exception $e) {
                    Log::error("Erreur lors de la suppression de l'ancien fichier pour le document {$existing_document->uuid}: " . $e->getMessage());
                    throw new \Exception("Erreur lors de la suppression du document");
                }
            }

            // Uploader le nouveau fichier
            $uploaded_path = FileUploaderHelper::uploadFile($new_file, $upload_folder, $disk);

            // Préparer les données pour la mise à jour ou la création
            $data_to_save = [
                'document_type' => $new_file->getMimeType(),
                'document_path' => $uploaded_path,
                'document_title' => $new_file->getClientOriginalName(),
                'file_size' => $new_file->getSize(),
            ];

            if ($existing_document) {
                // Mettre à jour l'enregistrement existant
                $this->document_repository->update($existing_document->uuid, $data_to_save);
                return $existing_document;
            } else {
                // Créer un nouvel enregistrement
                $data_to_save['target_id'] = $target->id;
                $data_to_save['target_type'] = get_class($target);
                return $this->document_repository->create($data_to_save);
            }
        }
        // Cas 3: Pas de nouveau fichier, mais un document existant est fourni
        // Dans ce cas, nous voulons juste nous assurer qu'il est conservé et peut être mettre à jour ses métadonnées.
        elseif ($existing_document) {

            if (!empty($document_data)) {
                $this->document_repository->update($existing_document->uuid, $document_data);
            }
            return $existing_document;
        } else {
            // Si on arrive ici, c'est une situation inattendue.
            throw new \Exception("Erreur inattendue lors de la mise à jour du document.");
        }
    }

    public function deleteDocument(Document $document, $disk = 'b2'): bool
    {
        // Appelle la méthode générique delete de l'helper
        FileUploaderHelper::deleteFile($document->document_path, $disk);

        // Supprime l'enregistrement de la base de données
        return $this->document_repository->delete($document);
    }

    public function getDocumentsForMessage(Message $message)
    {
        return $message->documents;
    }
}
