<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;
use App\Services\ActivityLogsService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(ActivityLogsService $service)
    {
        $payment_methods = array(
            [
                'type' => 'Gcash',
                'account_name' => 'Evelyn Perdido',
                'account_no' => '09171234567',
                'is_online' => true,
                'created_at' => now(),
            ],
            [
                'type' => 'Maya',
                'account_name' => 'Evelyn Perdido',
                'account_no' => '09171234567',
                'is_online' => true,
                'created_at' => now(),
            ],
            [
                'type' => 'BDO',
                'account_name' => 'Evelyn Perdido',
                'account_no' => '5432 1098 7654',
                'is_online' => true,
                'created_at' => now(),
            ],
        );

        PaymentMethod::insert($payment_methods);

        PaymentMethod::all()->each(fn(
            $payment_method) => $service->log_activity(model:$payment_method, event:'added', model_name: 'Payment Method', model_property_name: $payment_method->name)
        );
    }
}