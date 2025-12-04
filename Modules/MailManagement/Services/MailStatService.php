<?php

namespace Modules\MailManagement\Services;

use Modules\MailManagement\Repositories\Eloquent\MailStatRepositoy;

class MailStatService 
{
           public function __construct(
        private MailStatRepositoy $mail_stat_epositoy,
    ) {}

   public function getDashboardStats($user)
   {
      return $this->mail_stat_epositoy->getTasksStats($user);
   }
}