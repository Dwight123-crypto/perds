<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DummyCompletedBookingSeeder extends Seeder
{
    public function run()
    {
        DB::table('bookings')->insert([
            'user_id' => 13,
            'barber_id' => 1,
            'service_id' => 1,
            'schedule_id' => 1,
            'payment_method_id' => null,
            'reference_no' => 'PRDS-DUMMY-001',
            'checkout_id' => null,
            'payment_intent_id' => null,
            'booking_id' => null,
            'note' => 'Dummy completed booking',
            'is_online' => true,
            'status' => 1, // APPROVED
            'is_paid' => 1, // PAID
            'remark' => null,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
