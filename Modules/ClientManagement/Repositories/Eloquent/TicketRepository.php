<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicFilterable;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\Auth;
use Modules\ClientManagement\Entities\Ticket;
use Illuminate\Validation\UnauthorizedException;
    use Modules\ClientManagement\Entities\Client;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ClientManagement\Transformers\TicketResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ClientManagement\Repositories\Contracts\TicketRepoInterface;

class TicketRepository implements TicketRepoInterface
{
    use DynamicQueryTrait;

    public function getAll(Request $request)
    {
        return Ticket::with(['client', 'department', 'executor', 'creator', 'editor'])->latest()->get();
    }

    public function getClientTickets(Request $request): AnonymousResourceCollection
    {
        $user = Auth::guard('api')->user();
        if (!$user) {
            throw new UnauthorizedException('Merci de vous authentifier');
        }

        dd($user);

        $target = $user->target;
        if (!$target || !$target instanceof Client) {
            throw new ModelNotFoundException('Aucune information trouvée');
        }


        $client = $target;

        $relation = $client->tickets();
        $query = $relation->getQuery();
        $query->orderBy('created_at', 'desc');

        $searchable = [
            'title',
            'description',
            'status',
            'priority',
            'created_at'
        ];

        $query = $this->applyDynamicSearch($query, $request, $searchable);
        $tickets = $this->applyDynamicPagination($query, $request, $searchable);

        return TicketResource::collection($tickets);
    }

    public function create($data): Ticket
    {
        return Ticket::create($data);
    }

    public function findById($id): Ticket
    {
        $ticket = Ticket::with(['client', 'department', 'executor', 'creator', 'editor'])->find($id);
        if (!$ticket) {
            throw new ModelNotFoundException('Témoignage non trouvé');
        }
        return $ticket;
    }

    public function findByUuid($uuid): Ticket
    {
        $ticket = Ticket::with(['client', 'department', 'executor', 'creator', 'editor'])->where('uuid', $uuid)->first();
        if (!$ticket) {
            throw new ModelNotFoundException('Ticket non trouvé');
        }
        return $ticket;
    }

    public function update(Ticket $ticket, $data): Ticket
    {
        $ticket->update($data);
        return $ticket;
    }

    public function delete(Ticket $ticket): bool
    {
        return $ticket->delete();
    }
}
