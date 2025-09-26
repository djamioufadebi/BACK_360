<?php

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;
use Modules\MailManagement\Entities\MailItem;
use Modules\InvoiceManagement\Entities\CashBox;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

// Gération d'une chaine de carctères aléatoire de 10 carctères
if (! function_exists('generateRandomString')) {
    function generateRandomString()
    {
        return Str::random(10);
    }
}

// Vérifier si elasticsearch est actif
if (! function_exists('elasticsearchIsActive')) {
    function elasticsearchIsActive()
    {
        return Config::get('services.es.is_active', false);
    }
}


// Génère un code pour un document
if (!function_exists('generateRegistration')) {
    /**
     * generateRegistration
     *
     * @param  mixed $prefix pour le préfixe de désignation du document
     * @param  mixed $id pour le numéro du document représentant l'identifiant de la ligne en base
     * @return void
     */
    function generateRegistration($prefix, $id)
    {
        return $prefix . str_pad($id, 5, '0', STR_PAD_LEFT);
    }
}

// Fonction personnalisée de recherche, filtre et tri
if (! function_exists('customMultipleResearch')) {
    function customMultipleResearch(
        Builder $query,
        $params = [],
        $search_colums = [],
        $column_id = ''
    ): LengthAwarePaginator {
        // Recherche
        if (! empty($params['q']) && ! empty($search_colums)) {
            $criteria = '%' . $params['q'] . '%';
            $query->where(function ($q) use ($criteria, $search_colums) {
                foreach ($search_colums as $column) {
                    $q->orWhere($column, 'like', $criteria);
                }
            });
        }

        // Filtres dynamiques par ID
        if (! empty($params['filter_by_id']) && ! empty($column_id)) {
            $query->where($column_id, $params['filter_by_id']);
        }

        // Tri
        $sort_by = $params['sort_by'] ?? 'created_at';
        $sort_order = $params['sort_order'] ?? 'desc';

        $query->orderBy($sort_by, $sort_order);

        // Pagination
        $per_page = $params['per_page'] ?? 100;

        return $query->paginate($per_page);
    }
}

if (!function_exists('displayLog')) {
    function displayLog($type, $message, $data = [])
    {
        Log::$type($message, $data);
    }
}


if (!function_exists('generateInternalReference')) {
    function generateInternalReference($mail_type): string
    {
            $full_year = now()->year;

            $last_mail = MailItem::where('year', $full_year)->orderByDesc('number')->first();

            $next_number = $last_mail ? $last_mail->number + 1 : 1;

            $number_formatted = str_pad($next_number, 3, '0', STR_PAD_LEFT);

            if ($mail_type == 'incoming') {
                $type = "A";
            } else {
                $type = "D";
            }

        return "INOV{$full_year}{$type}-{$number_formatted}";
    }
}


if (!function_exists('getNextModelIDForCashBox')) {
    function getNextModelIDForCashBox(string $country): int
    {
        return DB::transaction(function () use ($country) {
            $lastCashBox = CashBox::where('country', $country)
                                  ->orderBy('id', 'desc')
                                  ->lockForUpdate()
                                  ->first();
            return ($lastCashBox ? $lastCashBox->id : 0) + 1;
        });
    }
}

// if (!function_exists('getNextModelIDForCashBox')) {

//     function getNextModelIDForCashBox($country): int
//     {
//         $model_class = CashBox::class;

//         return DB::transaction(function () use ($model_class, $country) {
//             $max_id = $model_class::query()
//                 ->where('country', $country)
//                 ->lockForUpdate()
//                 ->max('id');
//             return ($max_id ?? 0) + 1;
//         });
//     }
// }
