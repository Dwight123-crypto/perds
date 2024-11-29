<?php

namespace App\Observers;

use App\Models\Schedule;
use App\Services\ActivityLogsService;

class ScheduleObserver
{
    protected $service;

    public function __construct(ActivityLogsService $service)
    {
        $this->service = $service;
    }

    /**
     * Handle the Schedule "created" event.
     *
     * @param  \App\Models\Schedule  $schedule
     * @return void
     */
    public function created(Schedule $schedule)
    {
       $this->service->log_activity(model:$schedule, event:'added', model_name:'Barber Shop Schedule', model_property_name: formatDate($schedule->date_time_start). 'at' . formatDate($schedule->date_time_start, 'time'). ' - ' .formatDate($schedule->date_time_end, 'time'));
    }

    /**
     * Handle the Schedule "updated" event.
     *
     * @param  \App\Models\Schedule  $schedule
     * @return void
     */
    public function updated(Schedule $schedule)
    {
        $this->service->log_activity(model:$schedule, event:'updated', model_name:'Barber Shop Schedule', model_property_name: formatDate($schedule->date_time_start). 'at' . formatDate($schedule->date_time_start, 'time'). ' - ' .formatDate($schedule->date_time_end, 'time'));
    }

    /**
     * Handle the Schedule "deleted" event.
     *
     * @param  \App\Models\Schedule  $schedule
     * @return void
     */
    public function deleted(Schedule $schedule)
    {
        $this->service->log_activity(model:$schedule, event:'deleted', model_name:'Barber Shop Schedule', model_property_name: formatDate($schedule->date_time_start). 'at' . formatDate($schedule->date_time_start, 'time'). ' - ' .formatDate($schedule->date_time_end, 'time'));
    }

    /**
     * Handle the Schedule "restored" event.
     *
     * @param  \App\Models\Schedule  $schedule
     * @return void
     */
    public function restored(Schedule $schedule)
    {
        //
    }

    /**
     * Handle the Schedule "force deleted" event.
     *
     * @param  \App\Models\Schedule  $schedule
     * @return void
     */
    public function forceDeleted(Schedule $schedule)
    {
        //
    }
}