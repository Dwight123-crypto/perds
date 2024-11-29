<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Schedule;
use Illuminate\Database\Seeder;
use App\Services\ActivityLogsService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(ActivityLogsService $service)
    {
        $schedules = array(
            [
                'id' => 1,
                'date_time_start' => '2024-07-08 08:00:00',
                'date_time_end' => '2024-07-08 09:00:00',
                'day_type' => Carbon::parse('2024-07-08')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 2,
                'date_time_start' => '2024-07-08 10:00:00',
                'date_time_end' => '2024-07-08 11:00:00',
                'day_type' => Carbon::parse('2024-07-08')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 3,
                'date_time_start' => '2024-07-08 11:00:00',
                'date_time_end' => '2024-07-08 11:00:00',
                'day_type' => Carbon::parse('2024-07-08')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 4,
                'date_time_start' => '2024-07-08 11:00:00',
                'date_time_end' => '2024-07-08 14:00:00',
                'day_type' => Carbon::parse('2024-07-08')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 5,
                'date_time_start' => '2024-07-08 14:00:00',
                'date_time_end' => '2024-07-08 15:00:00',
                'day_type' => Carbon::parse('2024-07-08')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 6,
                'date_time_start' => '2024-07-08 15:00:00',
                'date_time_end' => '2024-07-08 16:00:00',
                'day_type' => Carbon::parse('2024-07-08')->isoFormat('dddd'),
                'created_at' => now() 
            ],

            // Day One
            [
                'id' => 7,
                'date_time_start' => '2024-07-09 09:00:00',
                'date_time_end' => '2024-07-09 10:00:00',
                'day_type' => Carbon::parse('2024-07-09')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 8,
                'date_time_start' => '2024-07-09 10:00:00',
                'date_time_end' => '2024-07-09 11:00:00',
                'day_type' => Carbon::parse('2024-07-09')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 9,
                'date_time_start' => '2024-07-09 11:00:00',
                'date_time_end' => '2024-07-09 11:00:00',
                'day_type' => Carbon::parse('2024-07-09')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 10,
                'date_time_start' => '2024-07-09 13:00:00',
                'date_time_end' => '2024-07-09 14:00:00',
                'day_type' => Carbon::parse('2024-07-09')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 11,
                'date_time_start' => '2024-07-09 14:00:00',
                'date_time_end' => '2024-07-09 15:00:00',
                'day_type' => Carbon::parse('2024-07-09')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 12,
                'date_time_start' => '2024-07-09 15:00:00',
                'date_time_end' => '2024-07-09 16:00:00',
                'day_type' => Carbon::parse('2024-07-09')->isoFormat('dddd'),
                'created_at' => now() 
            ],

            // Day Two
            [
                'id' => 13,
                'date_time_start' => '2024-07-10 09:00:00',
                'date_time_end' => '2024-07-10 10:00:00',
                'day_type' => Carbon::parse('2024-07-10')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 14,
                'date_time_start' => '2024-07-10 10:00:00',
                'date_time_end' => '2024-07-10 11:00:00',
                'day_type' => Carbon::parse('2024-07-10')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 15,
                'date_time_start' => '2024-07-10 11:00:00',
                'date_time_end' => '2024-07-10 11:00:00',
                'day_type' => Carbon::parse('2024-07-10')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 16,
                'date_time_start' => '2024-07-10 13:00:00',
                'date_time_end' => '2024-07-10 14:00:00',
                'day_type' => Carbon::parse('2024-07-10')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 17,
                'date_time_start' => '2024-07-10 14:00:00',
                'date_time_end' => '2024-07-10 15:00:00',
                'day_type' => Carbon::parse('2024-07-10')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 18,
                'date_time_start' => '2024-07-10 15:00:00',
                'date_time_end' => '2024-07-10 16:00:00',
                'day_type' => Carbon::parse('2024-07-10')->isoFormat('dddd'),
                'created_at' => now() 
            ],

            // Day 3
            [
                'id' => 19,
                'date_time_start' => '2024-07-11 09:00:00',
                'date_time_end' => '2024-07-11 10:00:00',
                'day_type' => Carbon::parse('2024-07-11')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 20,
                'date_time_start' => '2024-07-11 10:00:00',
                'date_time_end' => '2024-07-11 11:00:00',
                'day_type' => Carbon::parse('2024-07-11')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 21,
                'date_time_start' => '2024-07-11 11:00:00',
                'date_time_end' => '2024-07-11 11:00:00',
                'day_type' => Carbon::parse('2024-07-11')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 22,
                'date_time_start' => '2024-07-11 13:00:00',
                'date_time_end' => '2024-07-11 14:00:00',
                'day_type' => Carbon::parse('2024-07-11')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 23,
                'date_time_start' => '2024-07-11 14:00:00',
                'date_time_end' => '2024-07-11 15:00:00',
                'day_type' => Carbon::parse('2024-07-11')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 24,
                'date_time_start' => '2024-07-11 15:00:00',
                'date_time_end' => '2024-07-11 16:00:00',
                'day_type' => Carbon::parse('2024-07-11')->isoFormat('dddd'),
                'created_at' => now() 
            ],

            // Day 4
            [
                'id' => 25,
                'date_time_start' => '2024-07-12 09:00:00',
                'date_time_end' => '2024-07-12 10:00:00',
                'day_type' => Carbon::parse('2024-07-12')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 26,
                'date_time_start' => '2024-07-12 10:00:00',
                'date_time_end' => '2024-07-12 11:00:00',
                'day_type' => Carbon::parse('2024-07-12')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 27,
                'date_time_start' => '2024-07-12 11:00:00',
                'date_time_end' => '2024-07-12 11:00:00',
                'day_type' => Carbon::parse('2024-07-12')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 28,
                'date_time_start' => '2024-07-12 13:00:00',
                'date_time_end' => '2024-07-12 14:00:00',
                'day_type' => Carbon::parse('2024-07-12')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 29,
                'date_time_start' => '2024-07-12 14:00:00',
                'date_time_end' => '2024-07-12 15:00:00',
                'day_type' => Carbon::parse('2024-07-12')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 30,
                'date_time_start' => '2024-07-12 15:00:00',
                'date_time_end' => '2024-07-12 16:00:00',
                'day_type' => Carbon::parse('2024-07-12')->isoFormat('dddd'),
                'created_at' => now() 
            ],

            // Day 5
            [
                'id' => 31,
                'date_time_start' => '2024-07-29 09:00:00',
                'date_time_end' => '2024-07-29 10:00:00',
                'day_type' => Carbon::parse('2024-07-29')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 32,
                'date_time_start' => '2024-07-29 10:00:00',
                'date_time_end' => '2024-07-29 11:00:00',
                'day_type' => Carbon::parse('2024-07-29')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 33,
                'date_time_start' => '2024-07-29 11:00:00',
                'date_time_end' => '2024-07-29 11:00:00',
                'day_type' => Carbon::parse('2024-07-29')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 34,
                'date_time_start' => '2024-07-29 13:00:00',
                'date_time_end' => '2024-07-29 14:00:00',
                'day_type' => Carbon::parse('2024-07-29')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 35,
                'date_time_start' => '2024-07-29 14:00:00',
                'date_time_end' => '2024-07-29 15:00:00',
                'day_type' => Carbon::parse('2024-07-29')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 36,
                'date_time_start' => '2024-07-29 15:00:00',
                'date_time_end' => '2024-07-29 16:00:00',
                'day_type' => Carbon::parse('2024-07-29')->isoFormat('dddd'),
                'created_at' => now() 
            ],

            // Day 6
            [
                'id' => 37,
                'date_time_start' => '2024-07-30 09:00:00',
                'date_time_end' => '2024-07-30 10:00:00',
                'day_type' => Carbon::parse('2024-07-30')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 38,
                'date_time_start' => '2024-07-30 10:00:00',
                'date_time_end' => '2024-07-30 11:00:00',
                'day_type' => Carbon::parse('2024-07-30')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 39,
                'date_time_start' => '2024-07-30 11:00:00',
                'date_time_end' => '2024-07-30 11:00:00',
                'day_type' => Carbon::parse('2024-07-30')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 40,
                'date_time_start' => '2024-07-30 13:00:00',
                'date_time_end' => '2024-07-30 14:00:00',
                'day_type' => Carbon::parse('2024-07-30')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 41,
                'date_time_start' => '2024-07-30 14:00:00',
                'date_time_end' => '2024-07-30 15:00:00',
                'day_type' => Carbon::parse('2024-07-30')->isoFormat('dddd'),
                'created_at' => now() 
            ],
            [
                'id' => 42,
                'date_time_start' => '2024-07-30 15:00:00',
                'date_time_end' => '2024-07-30 16:00:00',
                'day_type' => Carbon::parse('2024-07-30')->isoFormat('dddd'),
                'created_at' => now() 
            ],

        );

      
        Schedule::insert($schedules);

        Schedule::all()->each(fn(
            $schedule) => $service->log_activity(model:$schedule, event:'added', model_name: 'Barber Shop Schedule', model_property_name: formatDate($schedule->date_time_start). ' at ' . formatDate($schedule->date_time_start, 'time'). ' - ' .formatDate($schedule->date_time_end, 'time'))
        );
    }
}