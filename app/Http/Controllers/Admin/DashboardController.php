<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Barber;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function __construct()
    {
        DB::statement("SET SQL_MODE=''"); // set the strict to false
    }

    public function __invoke()
    {
        $users = User::byRole('user')->active()->paginate(10);
        
        $bookings = Booking::query();

        return view('admin.dashboard.index',[
            'activities' => Activity::latest()->take(5)->get(),
            'recent_bookings' => $bookings->with('barber', 'service', 'schedule', 'user')->latest()->paginate(5),
            'total_booking' => $bookings->count(),
            'total_pending_booking' => Booking::where('status', Booking::PENDING)->count(),
            'total_approved_booking' => Booking::where('status', Booking::APPROVED)->count(),
            'total_canceled_booking' => Booking::where('status', Booking::CANCELED)->count(),
            'total_user' =>  User::byRole('user')->count(),
            'users' => $users,
            'barbers' => Barber::all(), 
            'chart_monthly_users' => $this->getMonthlyUsers(),
            'chart_monthly_bookings' => $this->getMonthlyBookings(),
        ]);
    }

 
    protected function getMonthlyUsers()
    {
        $monthly_users = User::selectRaw("
        count(id) AS total_users, 
        month(created_at) as month_no, 
        DATE_FORMAT(created_at, '%M-%Y') AS new_date,
        YEAR(created_at) AS year,
        monthname(created_at) AS month"
        )
        ->groupBy('new_date')
        ->orderByRaw('month_no')
        ->get();

        $months = array();
        
        $total_monthly_users = array();

        foreach ($monthly_users as $month) {
            $months[] = $month->month;
        }

        foreach ($monthly_users as $total) {
            $total_monthly_users[] = $total->total_users;
        }

        return [$months, $total_monthly_users]; // sorted
    }

    protected function getMonthlyBookings()
    {
        $monthly_bookings = Booking::selectRaw("
        count(id) AS total_users, 
        month(created_at) as month_no, 
        DATE_FORMAT(created_at, '%M-%Y') AS new_date,
        YEAR(created_at) AS year,
        monthname(created_at) AS month"
        )
        ->groupBy('new_date')
        ->orderByRaw('month_no')
        ->where('status', Booking::APPROVED)
        ->get();

        $months = array();
        
        $total_monthly_bookings = array();

        foreach ($monthly_bookings as $month) {
            $months[] = $month->month;
        }

        foreach ($monthly_bookings as $total) {
            $total_monthly_bookings[] = $total->total_users;
        }

        return [$months, $total_monthly_bookings]; // sorted
    }

    
}