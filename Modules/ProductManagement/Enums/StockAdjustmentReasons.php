<?php

namespace Modules\ProductManagement\Enums;

class StockAdjustmentReasons
{
    const STOCK_RETURNED = 'stock_returned';
    const STOCK_FOUND = 'stock_found';
    const STOCK_SPOILED = 'stock_spoiled';
    const STOCK_DAMAGED = 'stock_damaged';
    const STOCK_LOST = 'stock_lost';
    const STOCK_USED_BY_COMPANY = 'stock_used_by_company';
    const STOCK_RESET = 'stock_reset';

    const TYPE_INCREASE = 'increase';
    const TYPE_DECREASE = 'decrease';
    const TYPE_RESET = 'reset';


    public static function all(): array
    {
        return [
            self::STOCK_RETURNED => ['label' => 'Stock retourné', 'type' => self::TYPE_INCREASE],
            self::STOCK_FOUND => ['label' => 'Stock retrouvé', 'type' => self::TYPE_INCREASE],
            self::STOCK_SPOILED => ['label' => 'Stock avarié', 'type' => self::TYPE_DECREASE],
            self::STOCK_DAMAGED => ['label' => 'Stock endommagé', 'type' => self::TYPE_DECREASE],
            self::STOCK_LOST => ['label' => 'Stock égaré', 'type' => self::TYPE_DECREASE],
            self::STOCK_USED_BY_COMPANY => ['label' => 'Stock utilisé par l\'entreprise', 'type' => self::TYPE_DECREASE],
            self::STOCK_RESET => ['label' => 'Réinitialisation de stock', 'type' => self::TYPE_RESET],
        ];
    }

    // Retourne uniquement les clés des raisons.
    public static function keys(): array
    {
        return array_keys(self::all());
    }

    // Retourne l'étiquette d'une raison spécifique.
    public static function getLabel($reason): ?string
    {
        return self::all()[$reason]['label'] ?? null;
    }


    public static function isIncrease($reason): bool
    {
        return self::all()[$reason]['type'] === self::TYPE_INCREASE;
    }


    public static function isDecrease($reason): bool
    {
        return self::all()[$reason]['type'] === self::TYPE_DECREASE;
    }


    public static function isReset($reason): bool
    {
        return self::all()[$reason]['type'] === self::TYPE_RESET;
    }
}
