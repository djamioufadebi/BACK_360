<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\AdministrativeManagement\Services\ServiceNoteService;

class DisableExpiredNotes extends Command
{
    protected $signature = 'notes:disable-expired';
    protected $description = 'Désactive automatiquement les notes de service expirées';

    protected $serviceNoteService;

    public function __construct(ServiceNoteService $serviceNoteService)
    {
        parent::__construct();
        $this->serviceNoteService = $serviceNoteService;
    }

    public function handle()
    {
        $count = $this->serviceNoteService->disableExpiredNotes();
        $this->info("Désactivation terminée. {$count} note(s) expirée(s) désactivée(s).");
        return 0;
    }
}
