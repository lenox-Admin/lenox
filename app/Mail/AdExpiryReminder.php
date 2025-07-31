<?php

namespace App\Mail;

use App\Ad;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdExpiryReminder extends Mailable
{
    use Queueable, SerializesModels;

    public $ad;

    public function __construct(Ad $ad)
    {
        $ad = $ad->load('media_img');
        $this->ad = $ad;
    }

    public function build()
    {
        $ad = $this->ad;

        $address = trim("{$ad->street_num} {$ad->street_name}");
        $purpose = in_array($ad->sale_type, ['Rental', 'Commercial_Rental']) ? 'rent' : 'sale';

        return $this->subject("Is {$address} still available for {$purpose}?")
                    ->view('emails.ad_expiry_reminder', ['ad' => $ad]);
    }

}
