<?php

namespace App\Providers;

use App\Events\OrderPlaced;
use App\Events\TestingMail;
use App\Listeners\TestingMailFired;
use Illuminate\Support\Facades\Event;


// customly added both import here.
use Illuminate\Auth\Events\Registered;
use App\Listeners\SendOrderConfirmation;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;


class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],

        // customly addded as event registration
        TestingMail::class => [
            TestingMailFired::class,
        ],

        OrderPlaced::class => [
            SendOrderConfirmation::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
