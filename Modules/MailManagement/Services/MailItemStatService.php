<?php

namespace Modules\MailManagement\Services;

use Modules\MailManagement\Repositories\Eloquent\MailItemStatRepository;

class MailItemStatService 
{
    public function __construct(
        private MailItemStatRepository $mail_stat_repository,
    ) {}

   public function getDashboardStats($user)
   {
      return $this->mail_stat_repository->getMailStats($user);
   }
}