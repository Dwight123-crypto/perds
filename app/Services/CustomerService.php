<?php 

namespace App\Services;

use App\Models\Customer;
use App\Models\Role;
use Illuminate\Support\Str;
use App\Mail\AccountCreated;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class CustomerService {

    /**
     * create a login account for the newly created customer
     *
     * @param Customer $customer
     * @param [type] $email
     * @return void
     */
    public function create_account(Customer $customer, $email)
    {
       $password = Str::random(10); // the random password;

       $user = $customer->user()->create(['email' => $email, 'password' => Hash::make($password), 'role_id' => Role::USER, 'is_activated' => true ]);   // create an account 

       return  Mail::to($user)->send( new AccountCreated($user, $password));  // notify customer that the account has successfully created
    }

}