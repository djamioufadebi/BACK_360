<?php

namespace Modules\InvoiceManagement\Services;

use Modules\InvoiceManagement\Entities\CashBox;
use Modules\InvoiceManagement\Repositories\Eloquent\CashBoxRepository;

class CashBoxService 
{

    public function __construct(protected CashBoxRepository $cash_box_repository)
    {}

    public function getAllCashBoxes()
    {
        $cash_boxes = $this->cash_box_repository->all();
        return $cash_boxes;

    }

    public function findCashBoxByUuid($uuid)
    {
        return $this->cash_box_repository->findByUuid($uuid);
    }

    public function createCashBox($data): CashBox
    {
        $data['code'] = $this->generateCashBoxReference($data['country']);
        $employees = $data['employees'] ?? [];
        $data['assignment'] = ['employees' => $employees];
        return $this->cash_box_repository->create($data);
    }

    public function updateCashBox(CashBox $cash_box, $data): bool
    {
        if (isset($data['country']) && $data['country'] !== $cash_box->country) {
            $data['code'] = $this->generateCashBoxReference($data['country']);
        }
        
        // Récupère les données d'assignation existantes pour ne pas les écraser
        $existing_assignment = $cash_box->assignment ?? [];
        
        // Met à jour les employés dans le tableau d'assignation
        if (isset($data['employees'])) {
            $existing_assignment['employees'] = $data['employees'];
        }

        $data['assignment'] = $existing_assignment;

        return $this->cash_box_repository->update($cash_box, $data);
    }

    public function deleteCashBox(CashBox $cash_box): bool
    {
        return $this->cash_box_repository->delete($cash_box);
    }

    public function generateCashBoxReference($country): string
    {
        $nb_rows = getNextModelIDForCashBox($country);

        $number_formatted = str_pad($nb_rows, 3, '0', STR_PAD_LEFT);

        return "C{$country}-{$number_formatted}";
    }
}