<?php

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;
use Modules\HRManagement\Entities\Employee;
use Modules\MailManagement\Entities\MailItem;
use Modules\InvoiceManagement\Entities\CashBox;
use Illuminate\Contracts\Database\Eloquent\Builder;

use function App\Helpers\generate_document_notation;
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

// Récupérer l'utilisateur connecté
if(!function_exists('getConnectedUser')) {
    function getConnectedUser() {
        return auth()->user();
    }
}

// Récupérer l'employé connecté
if(!function_exists('getConnectedEmployeeId')) {
    function getConnectedEmployeeId() {
        return auth()->user()->target_id;
    }
}

//recupérer le departement de l'utilisateur s'il existe 

if(!function_exists('getConnectedEmployeeDepartmentId')) {
    function getConnectedEmployeeDepartmentId() {
        return auth()->user()->target?->department_id;
    }
}

// Récupérer l'objet employée de l'utilisateur connecté
if(!function_exists('getConnectedEmployee')) {
    function getConnectedEmployee() {
        return auth()->user()->target;
    }
}

// Récupérer le nombre d'employés d'un département
if(!function_exists('getEmployeesCountOfDepartment')) {
    function getEmployeesCountOfDepartment($departmentId) {
        return Employee::where('department_id', $departmentId)->count();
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
    function generateInternalReference($mail_type): array
    {
            $full_year = now()->year;

            $last_mail = MailItem::where('year', $full_year)->orderByDesc('number')->first();

            $next_number = $last_mail ? $last_mail->number + 1 : 1;

            if ($mail_type == 'incoming') {
                $type = "A";
            } else {
                $type = "D";
            }

            $number_formatted = generate_document_notation($next_number, $last_mail ? $last_mail->number + 1 : 1);

        return [
            'number' => $next_number,
            'reference' => "{$number_formatted}-{$full_year}{$type}-INOV’2B"
        
        ];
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