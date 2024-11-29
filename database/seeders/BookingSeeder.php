<?php

namespace Database\Seeders;

use App\Models\Booking;
use Illuminate\Database\Seeder;
use App\Services\ActivityLogsService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(ActivityLogsService $service)
    {
        $bookings = array(
            [
                'id' =>1,
                'user_id' => 2,
                'barber_id' => mt_rand(1,5),
                'payment_method_id' => 1,
                'reference_no' => mt_rand(123456,999999),
                'service_id' => mt_rand(1,10),
                'schedule_id' => 1,
                'status' => Booking::APPROVED,
                'is_online' => true,
                'created_at' => now()->subMonth(),
            ],
            [
                'id' =>2,
                'user_id' => 2,
                'barber_id' => mt_rand(1,5),
                'payment_method_id' => 1,
                'reference_no' => mt_rand(123456,999999),
                'service_id' => mt_rand(1,10),
                'schedule_id' => 8,
                'status' => Booking::PENDING,
                'is_online' => true,
                'created_at' => now(),
            ],
            [
                'id' =>3,
                'user_id' => 2,
                'barber_id' => mt_rand(1,5),
                'payment_method_id' => 1,
                'reference_no' => mt_rand(123456,999999),
                'service_id' => mt_rand(1,10),
                'schedule_id' => 9,
                'status' => Booking::APPROVED,
                'is_online' => true,
                'created_at' => now(),
            ]
        );

        Booking::insert($bookings);

        Booking::all()->each(function($booking) use($service) {

            $booking
                ->addMedia(public_path("/tmp_files/gcash.png"))
                ->preservingOriginal()
                ->toMediaCollection('payment_receipts');
                

            $service->log_activity(model:$booking, event:'book', model_name: 'Appointment', model_property_name: formatDate($booking->schedule->date_time_start). ' at ' . formatDate($booking->schedule->date_time_start, 'time'). ' - ' .formatDate($booking->schedule->date_time_end, 'time'), conjunction:'an', end_user: $booking->user->customer->full_name);
        });

    }
}