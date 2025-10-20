<?php

namespace Modules\MailManagement\Services;

use Illuminate\Http\Request;
use Modules\MailManagement\Entities\MailNature;
use Modules\MailManagement\Repositories\Eloquent\MailNatureRepository;

class MailNatureService 
{
     public function __construct(protected MailNatureRepository $mail_nature_repository) {}


    public function getAllMailNatures(Request $request)
    {
        return $this->mail_nature_repository->all($request);
    }

    public function getMailNatureByUuid(string $uuid): MailNature
    {
        return $this->mail_nature_repository->findByUuid($uuid);
    }

 
    public function findMailNatureByUuid(string $uuid): MailNature
    {
        return $this->mail_nature_repository->findByUuid($uuid);
    }

    
    public function createMailNature(array $data): MailNature
    {
        return $this->mail_nature_repository->create($data);
    }

    public function updateMailNature(MailNature $mail_nature, array $data): MailNature
    {
        return $this->mail_nature_repository->update($mail_nature, $data);
    }
    
    public function deleteMailNature(MailNature $mail_nature): bool
    {
        return $this->mail_nature_repository->delete($mail_nature);
    }
}