<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Ad;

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
        return $this->subject('Your Property is Expiring Soon')
                    ->view('emails.ad_expiry_reminder', ['ad', $this->ad]);
    }
}
