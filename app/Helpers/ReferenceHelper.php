<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\ProductManagement\Entities\StockExitRequest;
use Modules\FleetAndAssetManagement\Entities\PropertiesCategory;

if (! function_exists('generate_document_notation')) {

    /**
     * Génère un code de notation dynamique et cohérent.
     *
     * La longueur de la numérotation est déterminée par le nombre total
     * de documents déjà existants pour garantir un formatage
     * cohérent et un tri correct.
     *
     * @param  int  $nextNumber  Le numéro du nouveau document à créer (ex: 1, 5, 124).
     * @param  int  $totalCurrentDocs  Le nombre total de documents déjà enregistrés.
     * @return string Le code de notation final (ex: "A005-2025").
     */
    function generate_document_notation(int $nextNumber, int $totalCurrentDocs): string
    {
        // 1. Déterminer la longueur de la numérotation (padding)
        // en se basant sur le total actuel.
        $paddingLength = 2; // Par défaut : 2 chiffres (pour 0 à 99 docs)

        if ($totalCurrentDocs >= 99 && $totalCurrentDocs < 999) {
            // Si on a déjà 99 docs ou plus, on passe à 3 chiffres
            // pour accueillir le 100ème et les suivants.
            $paddingLength = 3;
        } elseif ($totalCurrentDocs >= 999 && $totalCurrentDocs < 9999) {
            // Si on a déjà 999 docs, on passe à 4 chiffres.
            $paddingLength = 4;
        } elseif ($totalCurrentDocs >= 9999) {
            // Logique pour les volumes très élevés
            $paddingLength = strlen((string) ($totalCurrentDocs + 1));
        }

        // 2. Formater le nouveau numéro avec des zéros à gauche
        $paddedNumber = str_pad((string) $nextNumber, $paddingLength, '0', STR_PAD_LEFT);

        // 3. Assembler le code de référence final$prefix .. $suffix
        return $paddedNumber;
    }
}

if (! function_exists('imageToBase64')) {
    /**
     * Convertit une image (chemin relatif depuis /public ou chemin absolu) en data URI base64.
     * Retourne un pixel transparent si le fichier est introuvable pour éviter de casser le PDF.
     */
    function imageToBase64(string $path, ?string $fallback = null): string
    {
        $candidates = [];

        // Chemin absolu donné
        if (str_starts_with($path, DIRECTORY_SEPARATOR) || preg_match('~^[A-Za-z]:\\\\~', $path)) {
            $candidates[] = $path;
        }

        // Chemins relatifs
        $candidates[] = public_path($path);
        $candidates[] = public_path(trim($path, '/'));
        $candidates[] = base_path($path);

        if ($fallback) {
            $candidates[] = public_path($fallback);
        }

        foreach ($candidates as $full) {
            if ($full && is_file($full)) {
                $mime = File::mimeType($full) ?: 'image/png';
                $data = base64_encode(file_get_contents($full));

                return "data:{$mime};base64,{$data}";
            }
        }

        // Pixel PNG 1x1 transparent (fallback)
        return 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAqMB3hFZQ8UAAAAASUVORK5CYII=';
    }
}

if (! function_exists('generateStockExitRequestReference')) {
    function generateStockExitRequestReference(): string
    {
        return DB::transaction(function () {
            $prefix = 'DS';
            $currentMonthYear = now()->format('m-y'); // ex: 06-25
            $yearMonth = now()->format('ym'); // ex: 2506 

            // On cherche la dernière référence du mois en cours
            $last = StockExitRequest::where('reference', 'like', "{$prefix}/%")
                ->where('reference', 'like', '%' . $currentMonthYear)
                ->orderByDesc('reference')
                ->lockForUpdate()
                ->first();

            $nextNumber = 1;

            if ($last) {
                preg_match('/\/(\d+)\//', $last->reference, $matches);
                $nextNumber = isset($matches[1]) ? (int) $matches[1] + 1 : 1;
            }

            // Formatage sur 3 chiffres
            $formattedNumber = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            return "{$prefix}/{$formattedNumber}/{$currentMonthYear}";
        });
    }
}
