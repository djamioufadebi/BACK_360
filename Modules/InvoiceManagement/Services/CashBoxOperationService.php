<?php

namespace Modules\InvoiceManagement\Services;

use App\Exceptions\BusinessRuleException;
use App\Helpers\FileUploaderHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\InvoiceManagement\Entities\CashBox;
use Modules\InvoiceManagement\Entities\CashBoxOperation;
use Modules\InvoiceManagement\Entities\OperationCategory;
use Modules\InvoiceManagement\Repositories\Eloquent\CashBoxOperationRepository;

class CashBoxOperationService
{
    public function __construct(protected CashBoxOperationRepository $cash_box_operation_repository) {}

    public function getCashBoxOperations(CashBox $cash_box)
    {
        return $this->cash_box_operation_repository->getByCashBox($cash_box);
    }

    public function findCashBoxOperationByUuid($uuid): CashBoxOperation
    {
        return $this->cash_box_operation_repository->findByUuid($uuid);
    }

    public function createCashBoxOperation(CashBox $cash_box, $data): CashBoxOperation
    {
        if ($data['amount'] <= 0) {
            throw new BusinessRuleException('Le montant doit être supérieur à 0.');
        }
        return DB::transaction(function () use ($cash_box, $data) {
            // On obtient la catégorie d'opération pour vérifier le type d'opération
            $category = OperationCategory::findOrFail($data['operation_category_id']);

            // On obtient le solde actuel de la caisse
            $last_operation = CashBoxOperation::where('cash_box_id', $cash_box->id)
                ->latest('id')
                ->first();
            $current_balance = $last_operation ? $last_operation->after_balance : 0;

            // On détermine le montant final en fonction du type d'opération (ajout ou retrait)
            $amount = $data['amount'];
            if (!$category->is_an_addition) {
                $data['type'] = 'EXPENSE';
                // Si c'est une soustraction, le montant doit être négatif
                $amount = -abs($amount);
                // On vérifie si le solde est suffisant pour le retrait
                if ($current_balance + $amount < 0) {
                    throw new BusinessRuleException("Le solde de la caisse est insuffisant pour ce retrait.");
                }
            } else {
                $data['type'] = 'REVENUE';
                // On s'assure que le montant est positif pour les ajouts
                $amount = abs($amount);
            }

            // En cas d'upload d'un fichier justificatif
            if (isset($data['justify_document_path'])) {
                $data['justify_document_path'] = FileUploaderHelper::uploadFile(
                    $data['justify_document_path'],
                    'cash_box_operations_docs'
                );
            } else {
                $data['justify_document_path'] = null;
            }

            // On met à jour les données
            $data['cash_box_id'] = $cash_box->id;
            $data['amount'] = $amount;
            $data['after_balance'] = $current_balance + $amount;

            $created_operation = $this->cash_box_operation_repository->create($data);

            // On met à jour le solde final de l'entité CashBox
            $cash_box->balance = $created_operation->after_balance;
            $cash_box->save();

            return $created_operation;
        });
    }


    private function recalculateBalancesFromId($starting_operation_id): void
    {
        // On écupére le solde de l'opération qui précède le point de départ
        $last_operation_before_start = CashBoxOperation::where('id', '<', $starting_operation_id)
            ->latest('id')
            ->first();

        $previous_balance = $last_operation_before_start ? $last_operation_before_start->after_balance : 0;

        // Récupérer et mettre à jour toutes les opérations qui suivent en une seule transaction
        $subsequent_operations = CashBoxOperation::where('id', '>=', $starting_operation_id)
            ->orderBy('id', 'asc')
            ->get();

        foreach ($subsequent_operations as $subsequent_operation) {
            $subsequent_operation->after_balance = $previous_balance + $subsequent_operation->amount;
            $subsequent_operation->save();
            $previous_balance = $subsequent_operation->after_balance;
        }
    }

    public function deleteCashBoxOperation(CashBoxOperation $operation): void
    {
        DB::transaction(function () use ($operation) {
            // On obtient le solde final actuel de la caisse
            $final_cash_box_balance = CashBoxOperation::where('cash_box_id', $operation->cash_box_id)
                ->latest('id')
                ->value('after_balance');

            // On calcule le nouveau solde après la suppression de l'opération
            $new_balance = $final_cash_box_balance - $operation->amount;

            // On vérifie si le nouveau solde serait négatif
            if ($new_balance < 0) {
                throw new BusinessRuleException("La suppression de cette opération rendrait le solde de la caisse négatif.");
            }

            $cash_box_id = $operation->cash_box_id;
            $operation_id = $operation->id;

            if ($operation->justify_document_path) {
                FileUploaderHelper::deleteFile($operation->justify_document_path);
            }
            $operation->delete();

            $this->recalculateBalancesFromId($operation_id);
            $this->updateCashBoxBalance($cash_box_id);
        });
    }

    private function updateCashBoxBalance($cash_box_id): void
    {
        $last_operation = CashBoxOperation::where('cash_box_id', $cash_box_id)
            ->latest('id')
            ->first();

        $new_balance = $last_operation ? $last_operation->after_balance : 0;

        $cash_box = CashBox::find($cash_box_id);
        if ($cash_box) {
            $cash_box->balance = $new_balance;
            $cash_box->save();
        }
    }
}
