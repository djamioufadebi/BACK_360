<?php

namespace Modules\InvoiceManagement\Repositories\Contracts;

use Modules\InvoiceManagement\Entities\CashBox;
use Modules\InvoiceManagement\Entities\Invoice;

interface InvoiceRepositoryInterface
{
    /**
     * Récupère toutes les factures.
     */
    public function invoicesByCashBox(CashBox $cash_box);

    /**
     * Trouve une facture par son UUID.
     *
     * @param string $uuid
     * @return Invoice
     */
    public function findByUuid(string $uuid): Invoice;

    /**
     * Crée une nouvelle facture.
     *
     * @param array $data
     * @return Invoice
     */
    public function create(array $data): Invoice;

    /**
     * Met à jour une facture existante.
     *
     * @param Invoice $invoice
     * @param $data
     * @return bool
     */
    public function update(Invoice $invoice, $data): bool;

    /**
     * Supprime une facture.
     *
     * @param Invoice $invoice
     * @return bool|null
     */
    public function delete(Invoice $invoice): ?bool;
}