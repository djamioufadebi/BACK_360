<?php

namespace Modules\ClientManagement\Services;

use App\Exceptions\BusinessRuleException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\ClientManagement\Entities\Client;
use Modules\ClientManagement\Entities\Ticket;
use Modules\ClientManagement\Repositories\Eloquent\TicketRepository;
use Modules\HRManagement\Entities\Employee;

class TicketService
{
    public function __construct(
        protected TicketRepository $ticket_repository,
    ) {}

    public function getAllTickets(Request $request)
    {
        return $this->ticket_repository->getAll($request);
    }

    public function getClientTickets(Request $request): AnonymousResourceCollection
    {
        return $this->ticket_repository->getClientTickets($request);
    }

    public function getTicketsByUuid($uuid): Ticket
    {
        return $this->ticket_repository->findByUuid($uuid);
    }

    public function getTicketById($id): Ticket
    {
        return $this->ticket_repository->findById($id);
    }

    public function createTicket($data): Ticket
    {
        $user = Auth::user();
        $next_order_id = getNextModelID(Ticket::class);

        $data['reference'] = generateRegistration('TK', $next_order_id);
        $data['status'] = "PENDING";
        if ($user->target_type === Client::class && $user->target_id) {
            $data['client_id'] = $user->target_id;
        } else {
            // Gérer le cas où l'utilisateur n'est pas associé à un client.
            throw new BusinessRuleException('L\'utilisateur n\'est pas associé à un client et ne peut pas créer de ticket.');
        }
        $data['created_by'] = $user->id;

        $ticket = $this->ticket_repository->create($data);

        //Mail::to('')->send(new TicketMail($ticket));

        return $ticket;
    }

    public function updateTicket($ticket, $data): Ticket
    {
        $this->ticket_repository->update($ticket, $data);
        $user = Auth::user();
        if ($user->id !== $ticket->created_by) {
            throw new BusinessRuleException("Vous n'êtes pas autorisé à mettre à jour ce ticket.");
        }

        $data['updated_by'] = $user->id;
        return $ticket->fresh();
    }

    public function deleteTicket(Ticket $ticket): bool
    {
        return $this->ticket_repository->delete($ticket);
    }

    public function setTicketStatus($ticket, $status): Ticket
    {
        if ($status === 'TREATED') {
            $user = Auth::user();
            if ($user->target_type === Employee::class && $user->target_id) {
                $data['treated_by'] = $user->target_id;
            } else {
                // Gérer le cas où l'utilisateur n'est pas associé à un employé.
                throw new BusinessRuleException('L\'utilisateur n\'est pas associé à un employé.');
            }
        }

        $ticket->status = $status;
        $ticket->save();
        return $ticket->fresh();
    }
}
