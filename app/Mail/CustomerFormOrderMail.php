<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\BuyNowOrder;  

class CustomerFormOrderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(BuyNowOrder $order)
    {
        $this->order = $order;
    }

    public function build()
    {
        return $this->subject('New Buy Now Order')
                    ->view('emails.order-form');
    }
}