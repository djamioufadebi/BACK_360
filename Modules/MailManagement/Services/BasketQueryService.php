<?php

namespace Modules\MailManagement\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Modules\HRManagement\Entities\Group;
use Illuminate\Database\Eloquent\Builder;
use Modules\HRManagement\Entities\Employee;
use Modules\MailManagement\Entities\Basket;
use Modules\HRManagement\Entities\Department;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\Assignable;

class BasketQueryService
{
    // Arrivé indexé
    public function countMailItemsByIncomingIndexed(): array
    {
        $employeeId = getConnectedEmployeeId();

        $basketScope = 'current';

        $basketStatus = ['value' => 'indexed'];

        $basketCode = 'indexed_incoming';

        $basketMailType = 'incoming';

        // Récupérer les courriers
        $mailItems = MailItem::with('sender', 'recipient', 'creator', 'editor')->where('status', $basketStatus['value'])->where('mail_type', $basketMailType);

        // retourner les courriers et le count

        return [
            'count' => $mailItems->count(),
            'items' => $mailItems->get(),
        ];

    }

    // Départ indexé
    public function countMailItemsByOutgoingIndexed(): array
    {
        $employeeId = getConnectedEmployeeId();

        $basketScope = 'current';

        $basketStatus = ['value' => 'indexed'];

        $basketCode = 'indexed_outgoing';

        $basketMailType = 'outgoing';

        // Récupérer les courriers
        $mailItems = MailItem::with('sender', 'recipient', 'creator', 'editor')->where('status', $basketStatus['value'])->where('mail_type', $basketMailType);

        return [
            'count' => $mailItems->count(),
            'items' => $mailItems->get(),
        ];

    }

    // Soumis
    public function countMailItemsBySubmitted(): array
    {
        $employeeId = getConnectedEmployeeId();

        $basketStatus = 'submitted';

        // Récupérer les courriers
        $mailItems = MailItem::with('sender', 'recipient', 'creator', 'editor')->where('status', $basketStatus);

        return [
            'count' => $mailItems->count(),
            'items' => $mailItems->get(),
        ];

    }

    // Assigné
    // public function countMailItemsByAssigned(): array
    // {
    //     $count = 0;
    //     $items = [];
    //     $dataEmployeeAssigned = collect();
    //     $dataDepartmentAssigned = collect();
    //     $dataGroupAssigned = collect();
    //     $employeeId = getConnectedEmployeeId();

    //     $EmployeeGroups = getConnectedEmployee()?->groups ?? collect();

    //     $employeeIdDepartment = getConnectedEmployeeDepartmentId();

    //     $basketStatus = 'assigned';

    //     // Récupérer les courriers
    //     $mailItems = MailItem::where('status', $basketStatus);

    //     if ($mailItems->count() > 0) {
    //         // S'il c'est affecté à une employé
    //         if ($employeeId) {
    //             $mailAssignmentIds = Assignable::where('assignable_id', $employeeId)->pluck('mail_assignment_id');

    //             $dataEmployeeAssigned = $mailItems->whereHas('assignments', function ($query) use ($mailAssignmentIds) {
    //                 $query->whereIn('id', $mailAssignmentIds);
    //             })->get();
    //         }

    //         // Si c'est affecté à un département
    //         if ($employeeIdDepartment) {
    //             // Si c'est le responsable du département ou le seul du département
    //             if (getConnectedEmployee()->is_responsible || getEmployeesCountOfDepartment($employeeIdDepartment) == 1) {
    //                 $mailAssignmentIds = Assignable::where('assignable_type', Department::class)->pluck('mail_assignment_id');

    //                 $dataDepartmentAssigned = $mailItems->whereHas('assignments', function ($query) use ($mailAssignmentIds) {
    //                     $query->whereIn('id', $mailAssignmentIds);
    //                 })->get();
    //             }
    //         }

    //         // Si c'est affecté à un groupe : si l'employé est dans un groupe auquel est affecté le courrier
    //         if ($employeeId && $EmployeeGroups->count() > 0) {
    //             $EmployeeGroupIds = $EmployeeGroups->pluck('id');
    //             $mailAssignmentIds = Assignable::where('assignable_type', Group::class)->whereIn('assignable_id', $EmployeeGroupIds)->pluck('mail_assignment_id');
    //             $dataGroupAssigned = $mailItems->whereHas('assignments', function ($query) use ($mailAssignmentIds) {
    //                 $query->whereIn('id', $mailAssignmentIds);
    //             })->get();
    //         }

    //         return [
    //             'count' => $dataEmployeeAssigned->count() + $dataDepartmentAssigned->count() + $dataGroupAssigned->count(),
    //             'items' => $dataEmployeeAssigned->merge($dataDepartmentAssigned)->merge($dataGroupAssigned),
    //         ];

    //     } else {
    //         return [
    //             'count' => $count,
    //             'items' => $items,
    //         ];
    //     }

    // }

    // en traitement
    // public function countMailItemsByInTreatment(): array
    // {
    //     $count = 0;
    //     $items = [];
    //     $dataTreatmentByEmployee = collect();
    //     $dataTreatmentByDepartment = collect();
    //     $dataTreatmentByGroup = collect();
    //     $employeeId = getConnectedEmployeeId();
    //     $EmployeeGroups = getConnectedEmployee()?->groups ?? collect();

    //     $employeeIdDepartment = getConnectedEmployeeDepartmentId();

    //     $basketScope = 'current';

    //     $basketStatus = 'in_progress';

    //     // Récupérer les courriers
    //     $mailItems = MailItem::where('status', $basketStatus);

    //     if ($mailItems->count() > 0) {
    //         // S'il c'est affecté à une employé
    //         if ($employeeId) {
    //             $mailAssignmentIds = Assignable::where('assignable_id', $employeeId)->pluck('mail_assignment_id');

    //             $dataTreatmentByEmployee = $mailItems->whereHas('assignments', function ($query) use ($mailAssignmentIds) {
    //                 $query->whereIn('id', $mailAssignmentIds);
    //             })->get();
    //         }

    //         // Si c'est affecté à un département
    //         if ($employeeIdDepartment) {
    //             // Si c'est le responsable du département ou le seul du département
    //             if (getConnectedEmployee()->is_responsible || getEmployeesCountOfDepartment($employeeIdDepartment) == 1) {
    //                 $mailAssignmentIds = Assignable::where('assignable_type', Department::class)->pluck('mail_assignment_id');

    //                 $dataTreatmentByDepartment = $mailItems->whereHas('assignments', function ($query) use ($mailAssignmentIds) {
    //                     $query->whereIn('id', $mailAssignmentIds);
    //                 })->get();
    //             }
    //         }

    //         // Si c'est affecté à un groupe
    //         if ($employeeId) {

    //             if ($EmployeeGroups->isNotEmpty() && $EmployeeGroups->count() > 0) {
    //                 $EmployeeGroupIds = $EmployeeGroups->pluck('id');
    //                 $mailAssignmentIds = Assignable::where('assignable_type', Group::class)->whereIn('assignable_id', $EmployeeGroupIds)->pluck('mail_assignment_id');
    //                 $dataTreatmentByGroup = $mailItems->whereHas('assignments', function ($query) use ($mailAssignmentIds) {
    //                     $query->whereIn('id', $mailAssignmentIds);
    //                 })->get();
    //             }
    //         }

    //         return [
    //             'count' => $dataTreatmentByEmployee->count() + $dataTreatmentByDepartment->count() + $dataTreatmentByGroup->count(),
    //             'items' => $dataTreatmentByEmployee->merge($dataTreatmentByDepartment)->merge($dataTreatmentByGroup),
    //         ];

    //     } else {
    //         return [
    //             'count' => $count,
    //             'items' => $items,
    //         ];
    //     }

    // }

    //Terminé
    // public function countMailItemsByCompleted(): array
    // {
    //     $count = 0;
    //     $items = [];
    //     $dataCompletedByEmployee = collect();
    //     $dataCompletedByDepartment = collect();
    //     $dataCompletedByGroup = collect();
    //     $employeeId = getConnectedEmployeeId();
    //     $EmployeeGroups = getConnectedEmployee()?->groups ?? collect();

    //     $employeeIdDepartment = getConnectedEmployeeDepartmentId();

    //     $basketStatus = 'completed';

    //     // Récupérer les courriers
    //     $mailItems = MailItem::where('status', $basketStatus);

    //     if ($mailItems->count() > 0) {
    //         // S'il c'est affecté à une employé
    //         if ($employeeId) {
    //             $mailAssignmentIds = Assignable::where('assignable_id', $employeeId)->pluck('mail_assignment_id');

    //             $dataCompletedByEmployee = $mailItems->whereHas('assignments', function ($query) use ($mailAssignmentIds) {
    //                 $query->whereIn('id', $mailAssignmentIds);
    //             })->get();
    //         }

    //         // Si c'est affecté à un département
    //         if ($employeeIdDepartment) {
    //             // Si c'est le responsable du département ou le seul du département
    //             if (getConnectedEmployee()->is_responsible || getEmployeesCountOfDepartment($employeeIdDepartment) == 1) {
    //                 $mailAssignmentIds = Assignable::where('assignable_type', Department::class)->pluck('mail_assignment_id');

    //                 $dataCompletedByDepartment = $mailItems->whereHas('assignments', function ($query) use ($mailAssignmentIds) {
    //                     $query->whereIn('id', $mailAssignmentIds);
    //                 })->get();
    //             }
    //         }

    //         // Si c'est affecté à un groupe
    //         if ($employeeId) {

    //             if ($EmployeeGroups->isNotEmpty() && $EmployeeGroups->count() > 0) {
    //                 $EmployeeGroupIds = $EmployeeGroups->pluck('id');
    //                 $mailAssignmentIds = Assignable::where('assignable_type', Group::class)->whereIn('assignable_id', $EmployeeGroupIds)->pluck('mail_assignment_id');
    //                 $dataCompletedByGroup = $mailItems->whereHas('assignments', function ($query) use ($mailAssignmentIds) {
    //                     $query->whereIn('id', $mailAssignmentIds);
    //                 })->get();
    //             }
    //         }

    //         return [
    //             'count' => $dataCompletedByEmployee->count() + $dataCompletedByDepartment->count() + $dataCompletedByGroup->count(),
    //             'items' => $dataCompletedByEmployee->merge($dataCompletedByDepartment)->merge($dataCompletedByGroup),
    //         ];

    //     } else {
    //         return [
    //             'count' => $count,
    //             'items' => $items,
    //         ];
    //     }

    // }

    //Envoyé
    // public function countMailItemsBySent(): array
    // {
    //     $user = getConnectedUser();
    //     $count = 0;
    //     $items = [];
    //     $dataSentByEmployee = collect();
    //     $dataSentByDepartment = collect();
    //     $employeeId = getConnectedEmployeeId();
    //     $EmployeeGroups = getConnectedEmployee()?->groups ?? collect();

    //     $employeeIdDepartment = getConnectedEmployeeDepartmentId();
    //     $canSeeAllSentMailitems = $user->hasPermissionTo('view_all_sent_mailitems');
    //     $basketStatus = 'sent';
    //     // Récupérer les courriers
    //     $mailItems = MailItem::where('status', $basketStatus);

    //     if ($mailItems->count() > 0) {
    //         // S'il c'est affecté à une employé
    //         if ($employeeId) {
    //             $mailAssignmentIds = Assignable::where('assignable_id', $employeeId)->pluck('mail_assignment_id');

    //             $dataSentByEmployee = $mailItems->whereHas('assignments', function ($query) use ($mailAssignmentIds) {
    //                 $query->whereIn('id', $mailAssignmentIds);
    //             })->get();
    //         }

    //         // Si c'est affecté à un département
    //         if ($employeeIdDepartment) {
    //             // Si c'est le responsable du département ou le seul du département
    //             if (getConnectedEmployee()->is_responsible || getEmployeesCountOfDepartment($employeeIdDepartment) == 1) {
    //                 $mailAssignmentIds = Assignable::where('assignable_type', Department::class)->pluck('mail_assignment_id');
    //                 $dataSentByDepartment = $mailItems->whereHas('assignments', function ($query) use ($mailAssignmentIds) {
    //                     $query->whereIn('id', $mailAssignmentIds);
    //                 })->get();
    //             }
    //         }

    //         // Si c'est affecté à un groupe
    //         if ($employeeId) {

    //             if ($EmployeeGroups->isNotEmpty() && $EmployeeGroups->count() > 0) {
    //                 $EmployeeGroupIds = $EmployeeGroups->pluck('id');
    //                 $mailAssignmentIds = Assignable::where('assignable_type', Group::class)->whereIn('assignable_id', $EmployeeGroupIds)->pluck('mail_assignment_id');
    //                 $dataSentByGroup = $mailItems->whereHas('assignments', function ($query) use ($mailAssignmentIds) {
    //                     $query->whereIn('id', $mailAssignmentIds);
    //                 })->get();
    //             }
    //         }

    //         return [
    //             'count' => $dataSentByEmployee->count() + $dataSentByDepartment->count() + $dataSentByGroup->count(),
    //             'items' => $dataSentByEmployee->merge($dataSentByDepartment)->merge($dataSentByGroup),
    //         ];

    //     } else {
    //         return [
    //             'count' => $count,
    //             'items' => $items,
    //         ];
    //     }

    // }
    
    // Assigné
    public function countMailItemsByAssigned(): array
    {
        $employee = getConnectedEmployee();
        $user = getConnectedUser();

        if (!$employee || !$user) {
            return ['count' => 0, 'items' => collect()];
        }

        $employeeId = $employee->id;
        $departmentId = $employee->department_id;
        $employeeGroups = $employee->groups ?? collect();

        $isResponsible = $employee->is_responsible ?? false;
        $isOnlyEmployeeInDept = getEmployeesCountOfDepartment($departmentId) === 1;

        // On part d'un Builder propre
        $query = MailItem::query()->where('status', 'assigned')->with('sender', 'recipient', 'creator', 'editor');

        $items = collect();

        // 1. Affectations directes à l'employé
        if ($employeeId) {
            $assignmentIds = Assignable::where('assignable_type', Employee::class)
                ->where('assignable_id', $employeeId)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $items = $items->merge(
                    $query->clone()->whereHas('assignments', fn ($q) => $q->whereIn('id', $assignmentIds))->get()
                );
            }
        }

        // 2. Affectations au département (si responsable ou seul employé)
        if ($departmentId && ($isResponsible || $isOnlyEmployeeInDept)) {
            $assignmentIds = Assignable::where('assignable_type', Department::class)
                ->where('assignable_id', $departmentId)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $items = $items->merge(
                    $query->clone()->whereHas('assignments', fn ($q) => $q->whereIn('id', $assignmentIds))->get()
                );
            }
        }

        // 3. Affectations aux groupes de l'employé
        if ($employeeGroups->isNotEmpty()) {
            $groupIds = $employeeGroups->pluck('id');

            $assignmentIds = Assignable::where('assignable_type', Group::class)
                ->whereIn('assignable_id', $groupIds)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $items = $items->merge(
                    $query->clone()->whereHas('assignments', fn ($q) => $q->whereIn('id', $assignmentIds))->get()
                );
            }
        }

        // Suppression des doublons (un courrier peut être affecté à plusieurs niveaux)
        $uniqueItems = $items->unique('id');

        return [
            'count' => $uniqueItems->count(),
            'items' => $uniqueItems->take(5), // ou limit selon besoin
        ];
    }

    // // en traitement
    public function countMailItemsByInTreatment(): array
    {
        $employee = getConnectedEmployee();
        $user     = auth()->user();

        if (!$employee || !$user) {
            return ['count' => 0, 'items' => collect()];
        }

        $employeeId     = $employee->id;
        $departmentId   = $employee->department_id;
        $employeeGroups = $employee->groups ?? collect();

        $isResponsible = $employee->is_responsible ?? false;
        $isOnlyInDept  = $departmentId && getEmployeesCountOfDepartment($departmentId) === 1;

        // Tous les courriers en cours de traitement
        $mailItems = MailItem::query()->where('status', 'in_progress')->with('sender', 'recipient', 'creator', 'editor');

        $itemsByEmployee    = collect();
        $itemsByDepartment  = collect();
        $itemsByGroup       = collect();

        // 1. Affectation directe à l'employé + il a déjà traité
        if ($employeeId) {
            $assignmentIds = Assignable::where('assignable_type', Employee::class)
                ->where('assignable_id', $employeeId)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $itemsByEmployee = $mailItems->clone()
                    ->whereHas('assignments', function($query) use ($assignmentIds) {
                        $query->whereIn('id', $assignmentIds);
                    })
                    ->whereHas('treatments', function($query) use ($user) {
                        $query->where('created_by', $user->id);
                    })
                    ->get();
            }
        }

        // 2. Affectation au département (responsable ou seul employé) + il a déjà traité
        if ($departmentId && ($isResponsible || $isOnlyInDept)) {
            $assignmentIds = Assignable::where('assignable_type', Department::class)
                ->where('assignable_id', $departmentId)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $itemsByDepartment = $mailItems->clone()
                    ->whereHas('assignments', function($query) use ($assignmentIds) {
                        $query->whereIn('id', $assignmentIds);
                    })
                    ->whereHas('treatments', function($query) use ($user) {
                        $query->where('created_by', $user->id);
                    })
                    ->get();
            }
        }

        // 3. Affectation via un groupe dont il fait partie + il a déjà traité
        if ($employeeGroups->isNotEmpty()) {
            $groupIds = $employeeGroups->pluck('id');

            $assignmentIds = Assignable::where('assignable_type', Group::class)
                ->whereIn('assignable_id', $groupIds)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $itemsByGroup = $mailItems->clone()
                    ->whereHas('assignments', function($query) use ($assignmentIds) {
                        $query->whereIn('id', $assignmentIds);
                    })
                    ->whereHas('treatments', function($query) use ($user) {
                        $query->where('created_by', $user->id);
                    })
                    ->get();
            }
        }

        // Fusion et suppression des doublons
        $allItems = $itemsByEmployee
            ->merge($itemsByDepartment)
            ->merge($itemsByGroup)
            ->unique('id');

        return [
            'count' => $allItems->count(),
            'items' => $allItems->take(5), 
        ];
    }

    // Terminé
    public function countMailItemsByCompleted(): array
    {
        $employee = getConnectedEmployee();
        $user     = auth()->user();

        $employeeId     = $employee->id;
        $departmentId   = $employee->department_id;
        $employeeGroups = $employee->groups ?? collect();

        $isResponsible = $employee->is_responsible ?? false;
        $isOnlyInDept  = $departmentId && getEmployeesCountOfDepartment($departmentId) === 1;

        // Base : courriers terminés
        $mailItems = MailItem::query()->where('status', 'completed')->with('sender', 'recipient', 'creator', 'editor');

        $items = collect();

        // 1. Courriers que l'employé a personnellement traités
        $items = $items->merge(
            $mailItems->clone()
                ->whereHas('treatments', function($q) use ($user) {
                    $q->where('created_by', $user->id);
                })
                ->get()
        );

        // 2. Courriers assignés directement à l'employé (même s'il n'a pas traité)
        if ($employeeId) {
            $assignmentIds = Assignable::where('assignable_type', Employee::class)
                ->where('assignable_id', $employeeId)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $items = $items->merge(
                    $mailItems->clone()
                        ->whereHas('assignments', function($q) use ($assignmentIds) {
                            $q->whereIn('id', $assignmentIds);
                        })
                        ->get()
                );
            }
        }

        // 3. Courriers assignés au département (si responsable ou seul)
        if ($departmentId && ($isResponsible || $isOnlyInDept)) {
            $assignmentIds = Assignable::where('assignable_type', Department::class)
                ->where('assignable_id', $departmentId)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $items = $items->merge(
                    $mailItems->clone()
                        ->whereHas('assignments', function($q) use ($assignmentIds) {
                            $q->whereIn('id', $assignmentIds);
                        })
                        ->get()
                );
            }
        }

        // 4. Courriers assignés à un groupe dont il fait partie
        if ($employeeGroups->isNotEmpty()) {
            $groupIds = $employeeGroups->pluck('id');

            $assignmentIds = Assignable::where('assignable_type', Group::class)
                ->whereIn('assignable_id', $groupIds)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $items = $items->merge(
                    $mailItems->clone()
                        ->whereHas('assignments', function($q) use ($assignmentIds) {
                            $q->whereIn('id', $assignmentIds);
                        })
                        ->get()
                );
            }
        }

        // Optionnel : président voit TOUT
        if ($user->hasAnyRole(['president', 'interim-president', 'admin'])) {
            $items = $mailItems->clone()->get();
        }

        $uniqueItems = $items->unique('id');

        return [
            'count' => $uniqueItems->count(),
            'items' => $uniqueItems->take(5),
        ];
    }

    // Envoyé
    public function countMailItemsBySent(): array
    {
        $user = Auth::user();

        $employee = getConnectedEmployee();

        $employeeId     = $employee->id;
        $departmentId   = $employee->department_id;
        // Récupération de tous les départements fils 
        $departmentIds = $this->getDepartmentTreeIds($departmentId);
        // Récupération de tous les employés de ces départements
        $employeeIds = Employee::whereIn('department_id', $departmentIds)->pluck('id')->toArray();

        //les user_ids de ces employees
        $userOfEmployeeOfDepartmentIds = User::whereIn('target_id', $employeeIds)->pluck('id')->toArray();
        $isResponsible  = $employee->is_responsible ?? false;
        $isOnlyInDept   = $departmentId && getEmployeesCountOfDepartment($departmentId) === 1;

        $canSeeAllSent = $user->hasPermissionTo('view_all_sent_mailitems');
        $isSupervisor  = $user->hasAnyRole(['president', 'interim-president', 'admin', 'super-admin']);

        // Base : tous les courriers envoyés
        $mailItems = MailItem::query()->where('status', 'sent')->with('sender', 'recipient', 'creator', 'editor');

        $items = collect();

        // 1. Toujours : les courriers que l'utilisateur a créés ou traités
        $items = $items->merge(
            $mailItems->clone()
                ->where(function ($q) use ($user) {
                    $q->where('created_by', $user->id)
                    ->orWhereHas('treatments', function($t) use ($user) {
                        $t->where('created_by', $user->id);
                    });
                })
                ->get()
        );

        // 2. Si responsable de département : courriers créés par les membres du département
        if ($departmentId && ($isResponsible || $isOnlyInDept)) {
            $items = $items->merge(
                $mailItems->clone()
                    ->whereIn('created_by', $userOfEmployeeOfDepartmentIds)
                    ->get()
            );
        }

        // 3. Si permission spéciale ou superviseur : TOUT voir
        if ($canSeeAllSent || $isSupervisor) {
            $items = $mailItems->clone()->get();
        }

        $uniqueItems = $items->unique('id');

        return [
            'count' => $uniqueItems->count(),
            'items' => $uniqueItems->take(5),
        ];
    }

    // Brouillon
    public function countMailItemsByDraft(): array
    {
        $user = getConnectedUser();
        $basketStatus = 'draft';
        // Récupérer les courriers
        $mailItems = MailItem::with('sender', 'recipient', 'creator', 'editor')->where('status', $basketStatus)->where('created_by', $user->id);

        return [
            'count' => $mailItems->count(),
            'items' => $mailItems->get(),
        ];

    }

    private function getDepartmentTreeIds(int $departmentId): array
    {
        $ids = [$departmentId];
        $children = Department::where('parent_id', $departmentId)->pluck('id')->toArray();

        foreach ($children as $childId) {
            $ids = array_merge($ids, $this->getDepartmentTreeIds($childId));
        }
        return array_unique($ids);
    }

    public function buildQuery(Basket $basket): Builder
    {
        $query = MailItem::query();
        if ($basket->scope === 'history' || $basket->scope === 'both') {
            $query->whereHas('historyLogs', function (Builder $h) use ($basket) {
                $this->applyHistoryRules($h, $basket);
            });
        }

        if ($basket->scope === 'current' || $basket->scope === 'both') {
            $this->applyCurrentRules($query, $basket);
        }

        $this->applyOptions($query, $basket);

        return $query->with(['sender', 'recipient', 'assignments', 'historyLogs']);
    }

    protected function applyCurrentRules(Builder $query, Basket $basket): void
    {
        $query = MailItem::query();
        $user = auth()->user();

        $employeeId = $user->target?->id;

        $isPresident = $user->hasAnyRole(['president', 'interim-president']);
        $isAdmin = $user->hasAnyRole(['admin', 'super-admin']);

        $canSeeAllIndexed = $user->hasPermissionTo('view_indexed_basket');
        $canViewIncomingIndexed = $user->hasPermissionTo('view_incoming_indexed_basket');
        $canViewOutgoingIndexed = $user->hasPermissionTo('view_outgoing_indexed_basket');
        // view_draft_basket, view_sent_basket
        $canViewDraftIndexed = $user->hasPermissionTo('view_draft_basket');
        // view_submitted_basket
        $canViewSubmittedIndexed = $user->hasPermissionTo('view_submitted_basket');

        // peut tous les courriers envoyés
        $canSeeAllSentMailitems = $user->hasPermissionTo('view_all_sent_mailitems');

        $isIncomingBasket = $basket->code === 'indexed_incoming';
        $isOutgoingBasket = $basket->code === 'indexed_outgoing';

        $rules = $basket->filter_json['current'] ?? $basket->filter_json ?? [];
        foreach ($rules as $rule) {
            // recuperer les statuts demandés
            $requestedStatuses = [$rule['value']];
            $hasIndexed = in_array('indexed', $requestedStatuses, true);
            $hasAssigned = in_array('assigned', $requestedStatuses, true);
            $hasCompleted = in_array('completed', $requestedStatuses, true);
            $hasSubmitted = in_array('submitted', $requestedStatuses, true);
            $hasDraft = in_array('draft', $requestedStatuses, true);
            $hasSent = in_array('sent', $requestedStatuses, true);
            foreach ($requestedStatuses as $status) {
                // statut indexé
                if ($hasIndexed) {
                    $query->where('status', 'indexed');
                    if ($isIncomingBasket) {
                        $query->where('mail_type', 'incoming');
                    } elseif ($isOutgoingBasket) {
                        $query->where('mail_type', 'outgoing');
                    }

                    $canSeeThisIndexed = $canSeeAllIndexed;

                    if ($isIncomingBasket) {
                        $canSeeThisIndexed = $canSeeThisIndexed || $canViewIncomingIndexed;
                    } elseif ($isOutgoingBasket) {
                        $canSeeThisIndexed = $canSeeThisIndexed || $canViewOutgoingIndexed;
                    } else {
                        $query->where('created_by', $user->id);
                    }
                }
                // statut soumis uniquement par le président ou admin
                elseif (in_array($status, ['submitted'], true)) {
                    if ($canViewSubmittedIndexed) {
                        $query->where('status', 'submitted');
                    }
                }
                // statut brouillon, c'est le créateur qui le voit/ ou admin
                elseif (in_array($status, ['draft'], true)) {
                    $query->where('status', 'draft')->where('created_by', $user->id);
                }
                // statut terminé
                elseif (in_array($status, ['completed'], true)) {
                    if ($isPresident || $isAdmin) {
                        $query->where('status', 'completed');
                    } else {
                        $query->where('status', 'completed')
                            ->whereHas('assignments', function ($assign) use ($employeeId) {
                                $assign->where(function ($target) use ($employeeId) {
                                    $target->whereHas('employees', fn ($empl) => $empl->where('id', $employeeId))
                                        ->orWhereHas('groups.employees', fn ($groupEmployee) => $groupEmployee->where('employee_id', $employeeId));
                                });
                            });
                    }
                }
                // statuts assigné, en cours, retourné
                elseif (in_array($status, ['assigned', 'in_progress', 'returned'], true)) {
                    $query->orWhere(function ($sub) use ($status, $employeeId) {
                        $sub->whereIn('status', [$status])
                            ->whereHas('assignments', function ($assign) use ($employeeId) {
                                $assign->where(function ($target) use ($employeeId) {
                                    $target->whereHas('employees', fn ($empl) => $empl->where('id', $employeeId))
                                        ->orWhereHas('departments', fn ($department) => $department->where('responsible_id', $employeeId))
                                        ->orWhereHas('groups.employees', fn ($groupEmployee) => $groupEmployee->where('employee_id', $employeeId));
                                });
                            });
                    });
                }
                // ceux qui ont la permission de voir les "sent" ou le président ou admin
                elseif (in_array($status, ['sent'], true)) {
                    // si le président ou admin ou voir tous les courriers envoyés
                    if ($canSeeAllSentMailitems) {
                        $query->where('status', 'sent');
                    } else {
                        // sinon c'est le créateur de sent qui le voit
                        $query->where('status', 'sent')->where('created_by', $user->id);
                    }
                }

            }
        }
    }

    protected function applyHistoryRules(Builder $h, Basket $basket): void
    {
        if ($basket->filter_mode === 'json' && is_array($basket->filter_json)) {
            $rules = $basket->filter_json['history'] ?? [];
            foreach ($rules as $rule) {
                if (($rule['field'] ?? null) === 'action') {
                    $h->whereIn('action_code', (array) $rule['value']);
                }
                if (($rule['field'] ?? null) === 'done_by_me' && $rule['value']) {
                    $h->where('done_by', auth()->id());
                }
                if (($rule['field'] ?? null) === 'done_at_from') {
                    $h->where('done_at', '>=', $rule['value']);
                }
                if (($rule['field'] ?? null) === 'done_at_to') {
                    $h->where('done_at', '<=', $rule['value']);
                }
            }
        }
    }

    protected function applyOptions(Builder $queryBuilder, Basket $basket): void
    {
        $options = $basket->options ?? [];
        if (! empty($options['sort'])) {
            foreach ($options['sort'] as $s) {
                $queryBuilder->orderBy($s['field'], $s['dir'] ?? 'asc');
            }
        } else {
            $queryBuilder->latest('id');
        }
    }

    /** Mode SQL avancé. $basket->filter_sql doit retourner des "id" de mail_items. */
    public function runSql(Basket $basket)
    {
        $bindings = [
            'basket_id' => $basket->id,
            'current_user_id' => auth()->user()->id,
            'current_employee_id' => (auth()->user()->target?->id ?? null),
            'current_department_id' => (auth()->user()->target?->department?->id ?? null),
        ];
        $ids = collect(DB::select($basket->filter_sql, $bindings))->pluck('id')->take(2000);

        return MailItem::query()->whereIn('id', $ids)->with(['sender', 'recipient', 'assignments', 'historyLogs']);
    }
}
