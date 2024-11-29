<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Service;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use App\Http\Requests\Schedule\ScheduleRequest;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {        
        if(request()->ajax())
        {
            return DataTables::of(Schedule::all())
                   ->addIndexColumn()
                   ->addColumn('actions', function($row) {

                    $btn = "
                        <div class='dropdown'>
                            <a class='btn btn-sm btn-icon-only text-light' href='#' role='button' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                            <i class='fas fa-ellipsis-v'></i>
                            </a>
                            <div class='dropdown-menu dropdown-menu-right dropdown-menu-arrow'>
                            <a class='dropdown-item' role='button' onclick='c_destroy($row->id,`admin.schedules.destroy`,`.schedule_dt`)'>Delete</a>
                            </div>
                        </div> ";
    
                    return $btn;
    
                   })
                   ->rawColumns(['actions'])
                   ->make(true);
        }

        return view('admin.schedule.index');
    }

    public function create()
    {
        return view('admin.schedule.create', [
            'services' => Service::all(),
        ]);
    }

    public function store(ScheduleRequest $request)
    {

        // dd($request->all());

        if($request->type == "manual")
        {
            foreach(array_combine($request->date_time_start, $request->date_time_end) as $date_time_start => $date_time_end)
            {
                if(strtotime($date_time_start) >=  strtotime($date_time_end))
                {
                    return back()->with('error', 'Invalid Date Time Schedule: Start Date must not be greather than or equal to the End Date');
                }
                
                $schedule =  Schedule::create([
                    'date_time_start' => $date_time_start,
                    'date_time_end' => $date_time_end,
                    'day_type' => Carbon::parse($date_time_start)->isoFormat('dddd'),
                    'created_at' => now()
                ]);
            }

            return back()->with('success', "Barber Shop Schedule Added Successfully");
        }


        if($request->type == "bulk")
        {
            $time_starts = $request->time_start; // array
            $time_ends = $request->time_end; // array
            $day_types = $request->day_type; // array
            $no_of_days = $request->no_of_days; // array

           foreach($day_types as $index => $day_type)
           {
                $startDate = Carbon::today();

                $time_start = $time_starts[$index];
                $time_end = $time_ends[$index];
                $current_no_of_days = $no_of_days[$index];

                if(strtotime($time_start) >=  strtotime($time_end))
                {
                    return back()->with('error', "The time_start for entry {$index} must not be ahead of the time_end.");
                }
                
                // Start the loop for the number of days (no_of_days)
                for ($i = 0; $i < $current_no_of_days; $i++) {

                    $scheduleDate = $startDate->copy()->next($day_type); // Check the day_type and get the corresponding date

                    // Assign the time_start and time_end to the date
                    $date_time_start = Carbon::parse($scheduleDate->format('Y-m-d') . ' ' . $time_start);
                    $date_time_end = Carbon::parse($scheduleDate->format('Y-m-d') . ' ' . $time_end);


                    $schedule = Schedule::create([
                        'date_time_start' => $date_time_start,
                        'date_time_end' => $date_time_end,
                        'day_type' => $day_type,
                        'created_at' => now()
                    ]);

                    $startDate = $date_time_start;
                }
           }

            return back()->with('success', "Barber Shop Schedule Added Successfully");
        }
       
    }


    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

       return $this->res(['success' => 'Barber Shop Schedule Deleted Successfully']);
    }
}