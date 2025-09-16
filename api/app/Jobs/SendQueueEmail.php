<?php

namespace App\Jobs;

use App\Mail\UserRegistration;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendQueueEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $details;
    public $timeout = 7200; // 2 hours

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($details)
    {
        $this->details = $details;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $email = $this->details['email'];
        $user = $this->details['user'];
        $type = $this->details['type'];
        $callback = $this->details['callback'];

        switch($type)
        {
            case 1:
                $response = $this->sendUserRegistrationEmail($user, $callback);
                break;
        }

        if(count($response) > 0)
        {
            // Email Was Sent Successful
        }
        else 
        {
            // Email Was Not Sent Successful
        }
    }

    public function sendUserRegistrationEmail($user, $callback)
    {
        try
        {
            $data = [
                'user_name' => $user->name,
                'user_email' => $user->email,
                'reset_url' => $user->reset_url,
                'email_subject' => 'Welcome to the Purpose Centre Portal',
                'company_email' => env('MAIL_FROM_ADDRESS'),
                'callback' => $callback
            ];
            
            Mail::to($user->email)->queue(new UserRegistration($data));
            // Get Mail Failures and Store in this array
            $result = [];

            return $result;
        }
        catch(Exception $e)
        {
            Log::channel('procurement_slack')->error('Purpose Centre - Send User Registration Email', [
                'Exception' => $e->getMessage()
            ]);
        }
    }
}