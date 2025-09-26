<?php

namespace Modules\InvoiceManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\InvoiceManagement\Entities\DeliveryNote;

interface DeliveryNoteRepoInterface
{
    public function getAllDeliveryNotes(Request $request);

    public function getClientDeliveryNotes(Request $request): AnonymousResourceCollection;

    public function create($data): DeliveryNote;

    public function getDeliveryNoteByUuid($uuid): DeliveryNote;

    public function getDeliveryNoteById($id): DeliveryNote;

    public function update(DeliveryNote $delivery_note, $new_data): bool;

    public function delete(DeliveryNote $delivery_note): bool;
}