<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

trait DynamicQueryTrait
{
    /**
     * Applique une recherche dynamique sur les colonnes d'un modèle.
     *
     * @param Builder $query
     * @param Request $request
     * @param array $searchableColumns Colonnes autorisées pour la recherche (facultatif)
     * @return Builder
     */
    protected function applyDynamicSearch(Builder $query, Request $request, array $searchableColumns = [])
    {
        $search = $request->input('search', '');
        $filters = $request->except(['search', 'per_page', 'sort_by', 'sort_order', 'page']);

        // Appliquer les filtres spécifiques si des colonnes sont définies
        foreach ($filters as $column => $value) {
            if (in_array($column, $searchableColumns) && !empty($value)) {
                $query->where($column, 'LIKE', "%{$value}%");
            }
        }

        // Recherche globale sur toutes les colonnes si $searchableColumns est vide ou avec 'search'
        if (!empty($search)) {
            $query->where(function ($q) use ($search, $searchableColumns) {
                foreach ($searchableColumns as $column) {
                    $q->orWhere($column, 'LIKE', "%{$search}%");
                }
            });
        }

        return $query;
    }

    /**
     * Applique le tri et la pagination de manière dynamique.
     *
     * @param Builder $query
     * @param Request $request
     * @param array $defaultSortableColumns Colonnes par défaut triables
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    protected function applyDynamicPagination(Builder $query, Request $request, array $defaultSortableColumns = ['created_at'])
    {
        // Gestion de per_page
        $perPage = $request->input('per_page',  config('app.pagination_per_page', 10));
        $perPage = ($perPage > 0 && $perPage <= 100) ? $perPage : 10; // Limite à 100 max

        // Gestion du tri
        $sortBy = $request->input('sort_by', $defaultSortableColumns[0]);
        $sortOrder = $request->input('sort_order', 'desc');
        if (in_array($sortBy, $defaultSortableColumns) && in_array(Str::lower($sortOrder), ['asc', 'desc'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy($defaultSortableColumns[0], 'desc');
        }
        // Appliquer la pagination
        return $query->paginate($perPage)->appends($request->except('page'));
    }
}
