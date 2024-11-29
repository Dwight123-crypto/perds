<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Run Seeders
       
        $this->call([
            BarangaySeeder::class,
            CustomerSeeder::class,
            BarberSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            ServiceSeeder::class,
            SettingSeeder::class,
            PaymentMethodSeeder::class,
            ScheduleSeeder::class,
            BookingSeeder::class,
        ]);

    }
}