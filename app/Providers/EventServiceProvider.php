<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $observers = [
        \App\Models\Barber::class => [
            \App\Observers\BarberObserver::class
        ],
        \App\Models\Category::class => [
            \App\Observers\CategoryObserver::class
        ],
        \App\Models\Customer::class => [
            \App\Observers\CustomerObserver::class
        ],
        \App\Models\PaymentMethod::class => [
            \App\Observers\PaymentMethodObserver::class
        ],
        \App\Models\Service::class => [
            \App\Observers\ServiceObserver::class
        ],
        \App\Models\Schedule::class => [
            \App\Observers\ScheduleObserver::class
        ],
     
    ];

    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}