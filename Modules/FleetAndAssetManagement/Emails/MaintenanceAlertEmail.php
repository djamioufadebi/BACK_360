<?php

namespace Modules\FleetAndAssetManagement\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\FleetAndAssetManagement\Entities\Equipment;

class MaintenanceAlertEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $equipment;
    public $recipient;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Equipment $equipment, $recipient)
    {
        $this->equipment = $equipment;
        $this->recipient = $recipient;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'Alerte de maintenance - ' . $this->equipment->name;
        return $this->subject($subject)
                    ->from(config("bp.mail_from_address"), config("bp.mail_from_name"))
                    ->view('fleetandassetmanagement::emails.maintenance-alert')
                    ->with([
                        'equipment' => $this->equipment,
                        'subject' => $subject,
                        'recipient' => $this->recipient,
                    ]);
    }
}
