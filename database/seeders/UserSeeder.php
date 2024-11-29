<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogsService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(ActivityLogsService $service)
    {
        $users = array(
                // generate sample admin
                // pedsBarbershopAdmin@2024!
            [
                'id' => 1,
                'customer_id' => null,
                'name' => 'Administrator',
                'email' => 'admin@gmail.com', 
                'password' => bcrypt('perdsBarbershopAdmin@2024!'),
                'email_verified_at' => now(),
                'is_activated' => true, 
                'role_id' => Role::ADMIN,
                'created_at' => now()
            ],

            // generate sample customer

            [   
                'id' => 3,
                'customer_id' => 2,
                'name' => null,
                'email' => 'joshua.david.gawat@gmail.com', 
                'password' => bcrypt('test1234'),
                'email_verified_at' => now(),
                'is_activated' => true, 
                'role_id' => Role::USER,
                'created_at' => now()
            ],

            [   
                'id' => 4,
                'customer_id' => 3,
                'name' => null,
                'email' => 'ajosallen@gmail.com', 
                'password' => bcrypt('test1234'),
                'email_verified_at' => now(),
                'is_activated' => true, 
                'role_id' => Role::USER,
                'created_at' => now()
            ],

            [   
                'id' => 5,
                'customer_id' => 4,
                'name' => null,
                'email' => 'ryuharinaa@gmail.com', 
                'password' => bcrypt('test1234'),
                'email_verified_at' => now(),
                'is_activated' => true, 
                'role_id' => Role::USER,
                'created_at' => now()
            ],
          );
 
          User::insert($users);

          User::all()->each(function($user) use($service){
            $user
            ->addMedia(public_path("/tmp_files/avatars/$user->id.png"))
            ->preservingOriginal()
            ->toMediaCollection('avatar_image');

            $service->log_activity(model:User::find(1), event:'added', model_name: 'User', model_property_name: $user->name ?? 'Administrator');
        });
    }
}