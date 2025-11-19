<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicFilterable;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\Auth;
use Modules\HRManagement\Entities\Employee;
use Modules\ClientManagement\Entities\Client;
use Modules\ClientManagement\Entities\Message;
use Illuminate\Validation\UnauthorizedException;
use Modules\ClientManagement\Entities\ClientMessage;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ClientManagement\Transformers\MessageResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ClientManagement\Repositories\Contracts\MessageRepoInterface;

class MessageRepository implements MessageRepoInterface
{
    use DynamicQueryTrait;

    public function getAll(Request $request)
    {
        return ClientMessage::with(['segment', 'documents', 'creator', 'editor'])->latest()->get();
    }

    public function getEmployeeMessagesSended(Request $request): AnonymousResourceCollection
    {
        $user = Auth::guard('api')->user();
        if (!$user) {
            throw new UnauthorizedException('Merci de vous authentifier');
        }

        $target = $user->target;
        if (!$target || !$target instanceof Employee) {
            throw new ModelNotFoundException('Aucune information trouvée');
        }

        $employee = $target;

        $query = $employee->messages()->getQuery();


        $searchable = [
            'subject',
            'content',
            'status',
            'message_date',
            'start_date'
        ];
        
        $querySearch = $this->applyDynamicSearch($query, $request, $searchable);
        $messages = $this->applyDynamicPagination($querySearch, $request, $searchable);



        return MessageResource::collection($messages);
    }


    public function create($data): ClientMessage
    {
        return ClientMessage::create($data);
    }

    public function findById($id): ClientMessage
    {
        $message = ClientMessage::with(['segment', 'documents', 'creator', 'editor'])->find($id);
        if (!$message) {
            throw new ModelNotFoundException('Mail non trouvé');
        }
        return $message;
    }

    public function findByUuid($uuid): ClientMessage
    {
        $message = ClientMessage::with(['segment', 'documents', 'creator', 'editor'])->where('uuid', $uuid)->first();
        if (!$message) {
            throw new ModelNotFoundException('Mail non trouvé');
        }
        return $message;
    }

    public function update(ClientMessage $message, $data): ClientMessage
    {
        $message->update($data);
        return $message;
    }

    public function delete(ClientMessage $message): bool
    {
        return $message->delete();
    }

}