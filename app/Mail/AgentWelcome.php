<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AgentWelcome extends Mailable
{
    use Queueable, SerializesModels;

    public $agent;
    public $password;
    public $loginUrl;

    public function __construct($agent, $password)
    {
        $this->agent = $agent;
        $this->password = $password;
        $this->loginUrl = route('login');
    }

    public function build()
    {
        return $this->from(get_option('email_address'), get_option('site_name'))
                    ->subject('Welcome to Lenox Property')
                    ->view('emails.agent_welcome');
    }
}
