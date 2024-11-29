<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Carbon\Carbon;
use App\Mail\AccountUpdate;
use Illuminate\Support\Facades\{Auth, Hash, Mail};

class CheckInactiveUsers extends Command
{
    protected $signature = 'users:check-inactive';
    protected $description = 'Check if users are inactive for more than 5 months and set status to 0';

    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        // $inactiveDate = Carbon::now()->subMinute();
        $inactiveDate = Carbon::now()->subMonths(5);

        $inactiveUsers = User::where('last_login', '<', $inactiveDate)
            ->where('is_activated', '!=', 2)
            ->where('role_id', '!=', 1)
            ->get();

        foreach ($inactiveUsers as $user) {
            // $user->status = 1;
            $user->is_activated = 2;
            $user->save();
            Mail::to($user)->send(new AccountUpdate($user));
            $this->info("User {$user->id} is_activated set to 2.");
        }
    }
}