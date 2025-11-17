<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Company;

class RenewalNoticeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $company;
    public $stage;

    public function __construct(Company $company, $stage)
    {
        $this->company = $company;
        $this->stage = $stage;
    }

    public function build()
    {
        return $this->subject('Membership Renewal Reminder')
            ->markdown('emails.renewal_notice')
            ->with([
                'company' => $this->company,
                'stage' => $this->stage
            ]);
    }
}
