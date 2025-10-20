<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Modules\MailManagement\Entities\MailNature;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\MailManagement\Transformers\MailNatureResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Repositories\Contracts\MailNatureInterface;

class MailNatureRepository implements MailNatureInterface
{
    public function all(Request $request): AnonymousResourceCollection
    {
        $mail_natures = MailNature::with(['mailItem', 'children'])->whereNull('parent_id')->get();
        return MailNatureResource::collection($mail_natures);
    }

    public function findByUuid(string $uuid): MailNature
    {
        $mail_nature = MailNature::with(['mailItem', 'children'])->find($uuid);
        if (!$mail_nature) {
            throw new ModelNotFoundException('La nature du courriel n\'a pas été trouvée');
        }
        return $mail_nature;
    }


    public function create(array $data): MailNature
    {
        return MailNature::create($data);
    }

    public function update(MailNature $mail_nature, array $data): MailNature
    {
        $mail_nature->update($data);
        return $mail_nature;
    }

    public function delete(MailNature $mail_nature): bool
    {
        return $mail_nature->delete();
    }
}