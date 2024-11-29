<?php

namespace App\Observers;

use App\Models\Barber;
use App\Services\ActivityLogsService;

class BarberObserver
{
    protected $service;

    public function __construct(ActivityLogsService $service)
    {
        $this->service = $service;
    }
    
    /**
     * Handle the Barber "created" event.
     *
     * @param  \App\Models\Barber  $barber
     * @return void
     */
    public function created(Barber $barber)
    {
        $this->service->log_activity(model:$barber, event:'added', model_name:'Barber', model_property_name: $barber->full_name);

    }

    /**
     * Handle the Barber "updated" event.
     *
     * @param  \App\Models\Barber  $barber
     * @return void
     */
    public function updated(Barber $barber)
    {
        $this->service->log_activity(model:$barber, event:'updated', model_name:'Barber', model_property_name: $barber->full_name);
    }

    /**
     * Handle the Barber "deleted" event.
     *
     * @param  \App\Models\Barber  $barber
     * @return void
     */
    public function deleted(Barber $barber)
    {
        $this->service->log_activity(model:$barber, event:'deleted', model_name:'Barber', model_property_name: $barber->full_name);
    }

    /**
     * Handle the Barber "restored" event.
     *
     * @param  \App\Models\Barber  $barber
     * @return void
     */
    public function restored(Barber $barber)
    {
        //
    }

    /**
     * Handle the Barber "force deleted" event.
     *
     * @param  \App\Models\Barber  $barber
     * @return void
     */
    public function forceDeleted(Barber $barber)
    {
        //
    }
}