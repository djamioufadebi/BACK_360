<?php

namespace App\Helpers;

use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class ReferenceCodeHelper
{
    /**
     * Génère un code de référence unique pour un document basé sur le volume annuel.
     *
     * @param string $modelClass Le modèle concerné (e.g., MailItem::class)
     * @param string $column La colonne où stocker le code (default: 'reference_code')
     * @param int|null $estimatedVolume Volume annuel estimé (optionnel, sinon calculé dynamiquement)
     * @param string|null $year Année de référence (optionnel, sinon année en cours)
     * @return string Le code de référence formaté (e.g., '001', '0001')
     * @throws Exception Si la limite de numérotation est atteinte
     */
    public static function generateReferenceCode(
        string $modelClass,
        string $column = 'reference_code',
        ?int $estimatedVolume = null,
        ?string $year = null
    ): string {
        // Utiliser l'année en cours si non spécifiée
        $year = $year ?? Carbon::now()->year;

        // Déterminer le nombre de chiffres requis
        $digits = self::determineDigits($estimatedVolume, $modelClass, $year, $column);

        // Calculer la limite maximale pour ce nombre de chiffres
        $maxNumber = (int) str_repeat('9', $digits);

        // Générer le prochain numéro dans une transaction
        return DB::transaction(function () use ($modelClass, $column, $year, $digits, $maxNumber) {
            // Verrouiller la table pour éviter les doublons en concurrence
            $lastRecord = $modelClass::whereYear('created_at', $year)
                ->lockForUpdate()
                ->orderBy($column, 'desc')
                ->first();

            $nextNumber = 1;
            if ($lastRecord && $lastRecord->$column) {
                // Extraire le numéro, ignorer les chaînes non numériques
                $lastNumber = self::extractNumber($lastRecord->$column);
                if ($lastNumber !== null) {
                    $nextNumber = $lastNumber + 1;
                } else {
                    throw new Exception('Code de référence non numérique trouvé, réinitialisation à 1');
                }
            }

            // Vérifier si la limite est atteinte
            if ($nextNumber > $maxNumber) {
                throw new Exception('Limite de numérotation atteinte pour l\'année ' . $year);
            }

            // Formatter le numéro avec des zéros à gauche
            $referenceCode = str_pad($nextNumber, $digits, '0', STR_PAD_LEFT);

            // Vérifier l'unicité et retenter si collision
            $attempts = 0;
            $maxAttempts = 10; // Limite pour éviter une boucle infinie
            while ($modelClass::where($column, $referenceCode)->whereYear('created_at', $year)->exists()) {
                $attempts++;
                if ($attempts >= $maxAttempts) {

                    throw new Exception('Impossible de générer un code de référence unique après ' . $maxAttempts . ' tentatives.');
                }
                $nextNumber++;
                if ($nextNumber > $maxNumber) {
                    throw new Exception('Limite de numérotation atteinte pour l\'année ' . $year);
                }
                $referenceCode = str_pad($nextNumber, $digits, '0', STR_PAD_LEFT);
            }

            return $referenceCode;
        });
    }

    /**
     * Extrait un numéro entier d'un code de référence, retourne null si non numérique.
     *
     * @param string $referenceCode
     * @return int|null
     */
    protected static function extractNumber(string $referenceCode): ?int
    {
        $number = filter_var($referenceCode, FILTER_SANITIZE_NUMBER_INT);
        // Supprimer les caractères non numériques sauf le signe (pour gérer -2024)
        $number = preg_replace('/[^0-9]/', '', $referenceCode);
        return is_numeric($number) ? (int) $number : null;
    }

    /**
     * Détermine le nombre de chiffres nécessaires pour la numérotation.
     *
     * @param int|null $estimatedVolume Volume annuel estimé
     * @param string $modelClass Le modèle concerné
     * @param string $year Année de référence
     * @param string $column La colonne contenant le code de référence
     * @return int Nombre de chiffres (2, 3, 4, etc.)
     */
    protected static function determineDigits(?int $estimatedVolume, string $modelClass, string $year, string $column): int
    {
        if ($estimatedVolume !== null) {
            return match (true) {
                $estimatedVolume < 100 => 2,
                $estimatedVolume < 1000 => 3,
                $estimatedVolume < 10000 => 4,
                default => ceil(log10($estimatedVolume + 1))
            };
        }

        // Calculer dynamiquement le nombre de documents pour l'année
        $count = $modelClass::whereYear('created_at', $year)
            ->where($column, 'REGEXP', '^[0-9]+$') // Compter uniquement les codes numériques
            ->count();

        return match (true) {
            $count < 100 => 2,
            $count < 1000 => 3,
            $count < 10000 => 4,
            default => ceil(log10($count + 1))
        };
    }
}