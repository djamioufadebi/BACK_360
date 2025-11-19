<?php

namespace Modules\ClientManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ClientManagement\Entities\Ticket;

interface TicketRepoInterface
{
    public function getAll(Request $request);

    public function getClientTickets(Request $request): AnonymousResourceCollection;

    public function create($data): Ticket;

    public function findByUUid($uuid): Ticket;

    public function findById($id): Ticket;

    public function update(Ticket $ticket, $data): Ticket;

    public function delete(Ticket $ticket): bool;
}