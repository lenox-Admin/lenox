<?php

namespace App\Jobs;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendAgentWelcomeMail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $agent, $password;

    public function __construct(User $agent, string $password)
    {
        $this->agent = $agent;
        $this->password = $password;
    }

    // public function handle(): void
    // {
    //     Mail::send('emails.agent_welcome', [
    //         'agent' => $this->agent,
    //         'password' => $this->password,
    //         'loginUrl' => route('login')
    //     ], function ($message) {
    //         $message->to($this->agent->email)
    //                 ->subject('Welcome to Lenox Property');
    //     });
    // }

    // public function handle(): void
    // {
    //     Mail::send('emails.agent_welcome', [
    //         'agent' => $this->agent,
    //         'password' => $this->password,
    //         'loginUrl' => route('login')
    //     ], function ($message) {
    //         $message->to($this->agent->email)
    //                 ->from('support@lenoxproperty.com', get_option('site_name'))// ✅ MUST be verified in SendGrid
    //                 // ->from(get_option('email_address'), get_option('site_name'))
    //                 ->subject('Welcome to Lenox Property');
    //     });
    // }

    public function handle(): void
    {
        Mail::to($this->agent->email)
            ->send(new \App\Mail\AgentWelcome($this->agent, $this->password));
    }


}

