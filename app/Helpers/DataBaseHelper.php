<?php

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\ProductManagement\Entities\Product;

if (!function_exists('getNextModelID')) {

    function getNextModelID($model_class): int
    {
        // Vérifier si la classe existe et est une instance d'Eloquent Model
        if (!class_exists($model_class) || !is_subclass_of($model_class, Model::class)) {
            throw new \InvalidArgumentException("La classe '$model_class' n'est pas un modèle Eloquent valide.");
        }

        return DB::transaction(function () use ($model_class) {
            $max_id = $model_class::query()
                ->lockForUpdate()
                ->max('id');

            // Retourner 0 pour la première ligne
            return ($max_id ?? 0) + 1;
        });
    }
}

if (!function_exists('getNextModelIDForProduct')) {

    function getNextModelIDForProduct(string $product_type): int
    {
        return DB::transaction(function () use ($product_type) {
            $lastProduct = Product::whereHas('category', function ($query) use ($product_type) {
                                        $query->where('product_type', $product_type);
                                    })
                                    ->orderBy('id', 'desc')
                                    ->lockForUpdate()
                                    ->first();
            
            return ($lastProduct ? $lastProduct->id : 0) + 1;
        });
    }
}


// if (!function_exists('getNextModelIDForProduct')) {

//     function getNextModelIDForProduct($product_type): int
//     {

//         $model_class = Product::class;

//         return DB::transaction(function () use ($model_class, $product_type) {
//             $max_id = $model_class::query()
//                 ->whereHas('category', function ($query) use ($product_type) {
//                     $query->where('product_type', $product_type);
//                 })
//                 ->lockForUpdate()
//                 ->max('id');

//             return ($max_id ?? 0) + 1;
//         });
//     }
// }
