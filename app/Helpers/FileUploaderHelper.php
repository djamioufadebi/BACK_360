<?php

namespace App\Helpers;

use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class FileUploaderHelper
{

    public static function uploadFile(UploadedFile $file, $upload_folder, $disk = 'b2')
    {
        try {
            $relative_path = $file->store(
                $upload_folder,
                [
                    'disk' => $disk,
                    'visibility' => 'public'
                ]
            );

            // Vérifier si le fichier a été stocké avec succès
            if (!$relative_path) {
                throw new Exception('Le stockage du fichier a échoué.');
            }

            // Obtenir l'URL publique du fichier stocké
            $file_url = Storage::disk($disk)->url($relative_path);

            return $file_url;
        } catch (\Exception $e) {
            Log::error('Erreur lors du stockage du fichier sur B2: ' . $e->getMessage(), ['exception' => $e]);
            throw new Exception('Erreur lors du stockage du fichier sur B2: ' . $e->getMessage());
        }
    }


    public static function deleteFile($file_path, $disk = 'b2')
    {
        if (empty($file_path)) {
            return true;
        }

        try {
            // Obtenir l'URL de base du disque pour retirer le préfixe de l'URL complète
            $base_url = Storage::disk($disk)->url('');
            $relative_path = str_replace($base_url, '', $file_path);

            // Cas spécifique B2: Le nom du bucket peut parfois se retrouver au début du chemin relatif
            // après la suppression de la base_url (ex: "BPT001/category_images/mon_image.jpg").
            // On doit retirer ce nom de bucket si c'est le cas.
            if ($disk === 'b2') {
                // Récupère le nom du bucket B2 depuis la configuration des filesystems
                $bucket = config("filesystems.disks.{$disk}.bucket");
                if (!empty($bucket) && str_starts_with($relative_path, $bucket . '/')) {
                    // calcule la longueur de la chaîne du bucket
                    // extrait une sous-chaîne du chemin relatif en commençant après la longueur du nom du bucket et du slash
                    $relative_path = substr($relative_path, strlen($bucket . '/'));
                }
            }

            // Nettoie les slashes en trop au début du chemin relatif
            $relative_path = ltrim($relative_path, '/');

            // Vérifie si le fichier existe sur le disque avant de tenter de le supprimer
            if (Storage::disk($disk)->exists($relative_path)) {
                // Attend un chemin relatif
                Storage::disk($disk)->delete($relative_path);
                return true;
            } else {
                return true; // Considérer comme un succès si le fichier n'existe pas déjà
            }
        } catch (\Exception $e) {
            Log::error("Erreur lors de la suppression du fichier sur le disque '{$disk}': " . $e->getMessage(), ['exception' => $e, 'path' => $file_path]);
            return false;
        }
    }
}
