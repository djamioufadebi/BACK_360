<?php

namespace App\Helpers;


if (!function_exists('generate_reference_code')) {

    /**
     * Génère un code de référence dynamique et cohérent.
     *
     * La longueur de la numérotation est déterminée par le nombre total
     * de documents déjà existants pour garantir un formatage
     * cohérent et un tri correct.
     *
     * @param int $nextNumber Le numéro du nouveau document à créer (ex: 1, 5, 124).
     * @param int $totalCurrentDocs Le nombre total de documents déjà enregistrés.
     * @param string|null $prefix Un préfixe optionnel (ex: "COUR-").
     * @param string|null $suffix Un suffixe optionnel (ex: "-2025").
     * @return string Le code de référence final (ex: "COUR-005-2025").
     */
    function generate_reference_code(int $nextNumber, int $totalCurrentDocs, ?string $prefix = null, ?string $suffix = null): string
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
            $paddingLength = strlen((string)($totalCurrentDocs + 1));
        }

        // 2. Formater le nouveau numéro avec des zéros à gauche
        $paddedNumber = str_pad((string)$nextNumber, $paddingLength, '0', STR_PAD_LEFT);

        // 3. Assembler le code de référence final
        return $prefix . $paddedNumber . $suffix;
    }
}

if (!function_exists('imageToBase64')) {
 
    function imageToBase64(string $path): string
    {
        $fullPath = public_path($path);

        if (!file_exists($fullPath)) {
            return ''; 
        }

        $type = pathinfo($fullPath, PATHINFO_EXTENSION);
        $data = file_get_contents($fullPath);

        return 'data:image/' . $type . ';base64,' . base64_encode($data);
    }
}