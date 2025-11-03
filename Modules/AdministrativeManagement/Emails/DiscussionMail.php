<?php

namespace Modules\AdministrativeManagement\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\AdministrativeManagement\Entities\Discussion;

class DiscussionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $discussion;
    public $data;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Discussion $discussion, array $data)
    {
        $this->discussion = $discussion;
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = $this->data['action'] === 'added' ? 'Vous avez été ajouté(e) à la discussion' : 'Vous avez été retiré(e) de la discussion';
        return $this->view('administrativemanagement::emails.discussion_notification')
                    ->subject($subject)
                    ->from(config("bp.mail_from_address"), config("bp.mail_from_name"))
                    ->with([
                        'discussion' => $this->discussion,
                'data' => $this->data
        ]);
    }
}
