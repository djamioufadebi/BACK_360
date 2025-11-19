<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use App\Traits\DynamicFilterable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\UnauthorizedException;
use Modules\ClientManagement\Entities\Message;
use Modules\ClientManagement\Repositories\Contracts\MessageRepoInterface;
use Modules\ClientManagement\Transformers\MessageResource;
use Modules\HRManagement\Entities\Employee;

class MessageRepository implements MessageRepoInterface
{
    use DynamicFilterable;

    public function getAll(Request $request)
    {
        return Message::with(['segment', 'documents', 'creator', 'editor'])->latest()->get();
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

        $filter_config = [
            'filter_text' => [
                // champs textuels recherchables
                'champs' => ['subject', 'content'],
            ],
            
            'filter_date_interval' => [
                [
                    'champ' => 'message_date',
                    'start' => 'start_date',
                    'end'   => 'end_date',
                ],
            ],
        ];

        $messages = $this->applyFiltersAndPaginate($request, $query, $filter_config);


        return MessageResource::collection($messages);
    }


    public function create($data): Message
    {
        return Message::create($data);
    }

    public function findById($id): Message
    {
        $message = Message::with(['segment', 'documents', 'creator', 'editor'])->find($id);
        if (!$message) {
            throw new ModelNotFoundException('Mail non trouvé');
        }
        return $message;
    }

    public function findByUuid($uuid): Message
    {
        $message = Message::with(['segment', 'documents', 'creator', 'editor'])->where('uuid', $uuid)->first();
        if (!$message) {
            throw new ModelNotFoundException('Mail non trouvé');
        }
        return $message;
    }

    public function update(Message $message, $data): Message
    {
        $message->update($data);
        return $message;
    }

    public function delete(Message $message): bool
    {
        return $message->delete();
    }

}