<?php

namespace Modules\AccessManagement\Services;

use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FileService
{

    /**
     * Stocke un fichier et retourne son chemin.
     *
     * @param UploadedFile $file Le fichier uploadé.
     * @param string $directory Le répertoire de stockage (ex. 'messages/attachments').
     * @param string $disk Le disque de stockage (par défaut 'public').
     * @return string Le chemin complet du fichier stocké.
     * @throws Exception En cas d'erreur lors du stockage.
     */

    public function storeFile(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        try {
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs($directory, $fileName, $disk);
            return Storage::disk($disk)->url($path);
        } catch (Exception $e) {
            Log::error('Erreur lors du stockage du fichier: ' . $e->getMessage());
            throw new Exception('Impossible de stocker le fichier.');
        }
    }

    /**
     * Supprime un fichier du disque si le chemin existe.
     *
     * @param string $path Le chemin du fichier à supprimer.
     * @param string $disk Le disque de stockage (par défaut 'public').
     * @return bool Succès de la suppression.
     */
    public function deleteFile(string $path, string $disk = 'public'): bool
    {
        $relativePath = str_replace('/storage/', '', $path);
        if (Storage::disk($disk)->exists($relativePath)) {
            Storage::disk($disk)->delete($relativePath);
            return true;
        }
        return false;
    }

    /**
     * Vérifie si un fichier est valide (utilisé pour validation supplémentaire).
     *
     * @param UploadedFile $file Le fichier à vérifier.
     * @param array $allowedMimes Types MIME autorisés (ex. ['pdf', 'jpg']).
     * @param int $maxSize Taille max en KB (ex. 10240 pour 10MB).
     * @return bool
     */
    public function validateFile(UploadedFile $file, array $allowedMimes = ['pdf', 'jpg', 'png', 'jpeg', 'doc', 'docx'], int $maxSize = 10240): bool
    {
        if (!$file->isValid() || $file->getSize() > $maxSize * 1024 || !in_array($file->getClientMimeType(), $allowedMimes)) {
            return false;
        }
        return true;
    }
}
