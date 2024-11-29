<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Services\ActivityLogsService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(ActivityLogsService $activity_log_service)
    {
        $services = array(

            // Cavity Restoration
            [
                'id' => 1,
                'name' => 'Basic Haircut',
                'description' => 'A standard haircut with basic styling',
                'fee' => '150',
                'created_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Crew Cut',
                'description' => 'A short, tidy cut with the hair on top slightly longer',
                'fee' => '150',
                'created_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Buzz Cut',
                'description' => 'A simple, short buzz cut using clippers',
                'fee' => '100   ',
                'created_at' => now(),
            ],
            [
                'id' => 4,
                'name' => 'Undercut',
                'description' => 'Hair on top is left longer while the sides are clipped',
                'fee' => '200',
                'created_at' => now(),
            ],
            [
                'id' => 5,
                'name' => 'Fade Haircut',
                'description' => 'A stylish fade haircut with detailed fading techniques',
                'fee' => '200',
                'created_at' => now(),
            ],
            [
                'id' => 6,
                'name' => 'Pompadour',
                'description' => 'Hair is swept upwards and back, creating volume',
                'fee' => '230',
                'created_at' => now(),
            ],
            [
                'id' => 7,
                'name' => 'Quiff',
                'description' => 'Hair is styled upwards and back, similar to a pompadour',
                'fee' => '230',
                'created_at' => now(),
            ],
            [
                'id' => 8,
                'name' => 'Side Part',
                'description' => 'Classic haircut with a defined parting on the side',
                'fee' => '100',
                'created_at' => now(),
            ],
            [
                'id' => 9,
                'name' => 'Taper Cut',
                'description' => 'Hair gradually tapers down to the skin',
                'fee' => '175',
                'created_at' => now(),
            ],
            [
                'id' => 10,
                'name' => 'Textured Crop',
                'description' => 'Short haircut with textured layers on top',
                'fee' => '175',
                'created_at' => now(),
            ],
           
        );

        Service::insert($services);

        Service::all()->each(function($service) use($activity_log_service) {
            // $service
            // ->addMedia(public_path("/img/img_not_found.svg"))
            // ->preservingOriginal()
            // ->toMediaCollection('featured_photo');
            $service
            ->addMedia(public_path("/tmp_files/services/$service->id.jpg"))
            ->preservingOriginal()
            ->toMediaCollection('featured_photo');

            $activity_log_service->log_activity(model:$service, event:'added', model_name: 'Barber Shop Service', model_property_name: $service->name);
        });
    }
}