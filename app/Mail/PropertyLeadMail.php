<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PropertyLeadMail extends Mailable
{
    use SerializesModels;

    public $property;
    public $lead;

    public function __construct($property, $lead)
    {
        $this->property = $property;
        $this->lead = $lead;
    }

    public function build()
    {
        return $this->subject('New Property Lead Received')
                    ->view('emails.property_lead');
    }
}