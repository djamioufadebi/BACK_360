<?php

namespace Modules\ClientManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ClientManagement\Entities\Ticket;
use Modules\ClientManagement\Services\TicketService;
use Modules\ClientManagement\Transformers\TicketResource;

/**
 * @group Gestion des tickets - Admin
 *
 * Ces points de terminaisons permettent de gérer les tickets du côté des admins.
 */
class TicketController extends Controller
{
    public function __construct(protected TicketService $ticket_service) {}

    /**
     * Obtenir toutes les tickets
     *
     * Ce point de terminaison permet d'accéder à la liste des tickets.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $tickets = $this->ticket_service->getAllTickets($request);

        return successResponse('Liste des tickets', TicketResource::collection($tickets));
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
     * Changer le statut d'un ticket
     *
     * Ce point de terminaison permet de changer le statut d'un ticket.
     *
     * @authenticated
     *
     */
    public function setStatus(Ticket $ticket, Request $request)
    {
        $ticket = $this->ticket_service->setTicketStatus($ticket, $request->status);
        return successResponse('Statut changé avec succès', new TicketResource($ticket));
    }
}
