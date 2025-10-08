<?php

namespace Modules\MailManagement\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Modules\MailManagement\Entities\MailItem;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Modules\MailManagement\Emails\SubmissionOverdueNotification;

class CheckMailSubmissions extends Command
{
    protected $signature = 'mail:check-submissions';
    protected $description = 'Vérifie les courriers non soumis et alerte si le délai est dépassé';


    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $overdueMails = MailItem::where('status', 'indexed')
            ->where('submission_deadline', '<', now())
            ->get();

        foreach ($overdueMails as $mail) {
            $user = $mail->creator; 
            Mail::to($user->email)->send(new SubmissionOverdueNotification($mail, $user));
            $this->warn("Le courrier #{$mail->internal_reference} a dépassé son délai de soumission !");
        }

        $this->info(count($overdueMails) . ' courrier(s) en retard de soumission traité(s).');
        return 0;
    }


    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments()
    {
        return [
            ['example', InputArgument::REQUIRED, 'An example argument.'],
        ];
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return [
            ['example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null],
        ];
    }
}
