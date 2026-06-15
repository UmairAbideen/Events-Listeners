<?php

namespace App\Listeners;

use App\Models\User;
use App\Events\TestingMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class TestingMailFired
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TestingMail $event): void
    {
        // Perform any necessary actions when the TestingMail event is fired.
        // For example, send a test email using Laravel's Mail facade.
        $user = User::find($event->user_id)->toArray();

        Mail::send('TestingMailPage',$user, function($message) use ($user)
        {
            $message->to($user['email']);
            $message->subject('Testing Mail');
        });
    }
}
