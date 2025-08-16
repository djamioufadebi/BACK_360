<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\AdministrativeManagement\Services\ServiceNoteService;

class CheckExpiredNotes extends Command
{
    protected $signature = 'notes:check-expired';
    protected $description = 'Vérifie et désactive les notes de service expirées';

    protected $serviceNoteService;

    public function __construct(ServiceNoteService $serviceNoteService)
    {
        parent::__construct();
        $this->serviceNoteService = $serviceNoteService;
    }

    public function handle()
    {
        $count = $this->serviceNoteService->checkExpiredNotes();
        $this->info("Vérification terminée. {$count} note(s) expirée(s) désactivée(s).");
        return 0;
    }
}
