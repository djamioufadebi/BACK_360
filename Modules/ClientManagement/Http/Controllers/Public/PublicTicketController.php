<?php

namespace Modules\ClientManagement\Http\Controllers\Public;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ClientManagement\Entities\Ticket;
use Modules\ClientManagement\Http\Requests\TicketRequest;
use Modules\ClientManagement\Services\TicketService;
use Modules\ClientManagement\Transformers\TicketResource;

/**
 * @group Gestion des tickets - Public
 *
 * Ces points de terminaisons permettent de gérer les tickets du côté des clients.
 */
class PublicTicketController extends Controller
{
    public function __construct(protected TicketService $ticket_service) {}

    /**
     * Obtenir tous les tickets d'un client
     *
     * Ce point de terminaison permet d'accéder à la liste des tickets d'un client.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $tickets = $this->ticket_service->getClientTickets($request);

        return successResponse('Liste des tickets', TicketResource::collection($tickets));
    }

    /**
     * Créer un ticket
     *
     * Ce point de terminaison permet à au client de créer un ticket.
     *
     */
    public function store(TicketRequest $request)
    {
        $ticket = $this->ticket_service->createTicket($request->validated());
        return createdResponse('Ticket enregistré avec succès', new TicketResource($ticket));
    }

    /**
     * Obtenir le détail d'un ticket
     *
     * Ce point de terminaison permet d'avoir le détail d'un ticket.
     *
     * @authenticated
     *
     */
    public function show(Ticket $ticket)
    {
        return successResponse('Détail ticket', new TicketResource($ticket));
    }


    /**
     * Obtenir la mise à jour d'un ticket
     *
     * Ce point de terminaison permet d'obtenir la mise à jour d'un ticket.
     *     
     */
    public function update(TicketRequest $request, Ticket $ticket)
    {
        $ticket = $this->ticket_service->updateTicket($ticket, $request->validated());
        return successResponse('Ticket mis à jour avec succès', new TicketResource($ticket));
    }

    /**
     * Obtenir la suppression d'un ticket
     *
     * Ce point de terminaison permet de supprimer un ticket.
     *
     * @authenticated
     */
    public function destroy(Ticket $ticket)
    {
        $this->ticket_service->deleteTicket($ticket);
        return successResponse('Ticket supprimé avec succès');
    }

}
