<?php

namespace Modules\ProductManagement\Services;

use Illuminate\Support\Facades\DB;

class DashboardService 
{
    // public function getDashboardStats(): array
    // {
    //     // Statistiques pour les articles 
    //     $articles_stats = DB::table('products')
    //         ->join('categories', 'products.category_id', '=', 'categories.id')
    //         ->where('categories.product_type', 'ARTICLE')
    //         ->selectRaw('COUNT(products.id) as total_count')
    //         ->selectRaw('SUM(CASE WHEN products.is_customizable = true THEN 1 ELSE 0 END) as customizable_count')
    //         ->selectRaw('SUM(CASE WHEN products.is_highlighted_product = true THEN 1 ELSE 0 END) as highlighted_count')
    //         ->first();

    //     // Statistiques pour les services
    //     $services_stats = DB::table('products')
    //         ->join('categories', 'products.category_id', '=', 'categories.id')
    //         ->where('categories.product_type', 'SERVICE')
    //         ->selectRaw('COUNT(products.id) as total_count')
    //         ->selectRaw('SUM(CASE WHEN products.is_customizable = true THEN 1 ELSE 0 END) as customizable_count')
    //         ->selectRaw('SUM(CASE WHEN products.is_highlighted_product = true THEN 1 ELSE 0 END) as highlighted_count')
    //         ->first();

    //     // Top articles 
    //     $top_articles = DB::table('products')
    //         ->join('categories', 'products.category_id', '=', 'categories.id')
    //         ->join('order_details', 'products.id', '=', 'order_details.product_id')
    //         ->where('categories.product_type', 'ARTICLE')
    //         ->select('products.id', 'products.name', DB::raw('SUM(order_details.quantity) as total_ordered'))
    //         ->groupBy('products.id', 'products.name')
    //         ->orderByDesc('total_ordered')
    //         ->get();
            
    //     // Top services
    //     $top_services = DB::table('products')
    //         ->join('categories', 'products.category_id', '=', 'categories.id')
    //         ->join('order_details', 'products.id', '=', 'order_details.product_id')
    //         ->where('categories.product_type', 'SERVICE')
    //         ->select('products.id', 'products.name', DB::raw('SUM(order_details.quantity) as total_ordered'))
    //         ->groupBy('products.id', 'products.name')
    //         ->orderByDesc('total_ordered')
    //         ->get();

       
    //     return [
    //         'total_articles' => (int) $articles_stats->total_count ?? 0,
    //         'customizable_articles' => (int) $articles_stats->customizable_count ?? 0,
    //         'highlighted_articles' => (int) $articles_stats->highlighted_count ?? 0,
    //         'most_ordered_article' => [
    //             'name' => $top_articles->first()->name ?? null,
    //             'total' => $top_articles->first()->total_ordered ?? 0
    //         ],
    //         'top_five_articles' => $top_articles->take(5)->values()->all(),
    //         'total_services' => (int) $services_stats->total_count ?? 0,
    //         'customizable_services' => (int) $services_stats->customizable_count ?? 0,
    //         'highlighted_services' => (int) $services_stats->highlighted_count ?? 0,
    //         'most_ordered_service' => [
    //             'name' => $top_services->first()->name ?? null,
    //             'total' => $top_services->first()->total_ordered ?? 0
    //         ],
    //         'top_five_services' => $top_services->take(5)->values()->all(),
    //     ];
    // }

}