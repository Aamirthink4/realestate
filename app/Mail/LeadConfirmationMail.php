<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LeadConfirmationMail extends Mailable
{
    use SerializesModels;

    public $property;
    public $lead;
    public $ownerPhone;
    public $websiteUrl;

    public function __construct($property, $lead, $ownerPhone, $websiteUrl)
    {
        $this->property = $property;
        $this->lead = $lead;
        $this->ownerPhone = $ownerPhone;
        $this->websiteUrl = $websiteUrl;
    }

    public function build()
    {
        return $this->subject('Your Property Enquiry Submitted')
            ->view('emails.lead_confirmation');
    }
}
