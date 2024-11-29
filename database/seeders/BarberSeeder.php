<?php

namespace Database\Seeders;

use App\Models\Barber;
use App\Models\Customer;
use Illuminate\Database\Seeder;
use App\Services\ActivityLogsService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BarberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(ActivityLogsService $service)
    {
        $barbers = array(
            [
                'id' => 1,
                'first_name' => 'Leo ',
                'middle_name' => 'D',
                'last_name' => 'Santos',
                'sex' => 'male',
                'birth_date' => '1998-01-01',
                'address' => 'Sample Address',
                'contact' => '09178521247',
                'barangay_id' => mt_rand(1,3),
                'bio' => "Leo is a seasoned barber with 8 years of experience under his belt. He's known for his meticulous attention to detail and his expertise in classic cutslike fades and pompadours. When Leo isn't giving sharp haircuts, he enjoys spending time with his family and watching basketball games.",
                'created_at' => now()->subMonth()
            ],

            [
                'id' => 2,
                'first_name' => 'Miguel ',
                'middle_name' => 'M',
                'last_name' => 'Cruz',
                'sex' => 'male',
                'birth_date' => '2000-01-01',
                'address' => 'Sample Address',
                'contact' => '09283475610',
                'barangay_id' => mt_rand(1,3),
                'bio' => "Miguel is a passionate barber with 3 years of experience. He loves creating modern and trendy styles, and is always up-to-date on the latest hair trends. Outside of the barbershop, Miguel is a huge music enthusiast and loves playing the guitar.",
                'created_at' => now()->subMonth()
            ],  

            [
                'id' => 3,
                'first_name' => 'Arnel  ',
                'middle_name' => 'D',
                'last_name' => 'Reyes',
                'sex' => 'male',
                'birth_date' => '2000-01-01',
                'address' => 'Sample Address',
                'contact' => '09495128936',
                'barangay_id' => mt_rand(1,3),
                'bio' => "Arnel is a friendly and experienced barber with 5 years in the industry. He takes pride in providing a comfortable and welcoming environment for his clients.specializes in clipper cuts and short styles, ensuring a clean and sharp finish every time. In his free time, enjoys playing billiards and hanging out with friends.",
                'created_at' => now()->subMonth()
            ],

            [
                'id' => 4,
                'first_name' => 'Dennis',
                'middle_name' => 'D',
                'last_name' => 'Mendoza',
                'sex' => 'male',
                'birth_date' => '2000-01-01',
                'address' => 'Sample Address',
                'contact' => '09057241369',
                'barangay_id' => mt_rand(1,3),
                'bio' => "Dennis is a barber with a knack for understanding his client's needs and preferences. He has 2 years of experience and enjoys creating personalized haircuts that flatter their individual style. When Dennis isn't working, he takes care of his pet turtlesand enjoys learning new recipes for his family.",
                'created_at' => now()->subMonth()
            ],
            [
                'id' => 5,
                'first_name' => 'Ramon',
                'middle_name' => 'D',
                'last_name' => 'Bautista',
                'sex' => 'male',
                'birth_date' => '2000-01-01',
                'address' => 'Sample Address',
                'contact' => '09352614802',
                'barangay_id' => mt_rand(1,3),
                'bio' => "Ramon is a highly skilled barber with 7 years of experience. He's known for his ability to handle all hair types and textures, and is a master of the art of straight razor shaves. Outside of the barbershop, Ramon volunteers his time at a local community center and enjoys playing chess.",
                'created_at' => now()->subMonth()
            ],
        );

        Barber::insert($barbers);

        Barber::all()->each(fn(
            $barber) => $service->log_activity(model:$barber, event:'added', model_name: 'Barber', model_property_name: $barber->full_name)
        );
    }
}