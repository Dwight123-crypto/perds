<?php

namespace App\Http\Controllers\Admin;

use App\Models\Sales;
use App\Models\Service;
use App\Services\PaymongoService;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Services\BookingService;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\AdminBookingRequest;
use App\Http\Resources\Booking\BookingResource;

class BookingController extends Controller
{

    public function index()
    {
        if (request()->ajax()) {
            $bookings = BookingResource::collection(Booking::has('schedule')->with('barber', 'service', 'schedule', 'user')->orderBy('id', 'desc')->get());

            return DataTables::of($bookings)
                ->addIndexColumn()
                ->addColumn('actions', function ($row) {
                    $new_row = collect($row);
                    $route_show = route('admin.bookings.show', $new_row['id']);
                    $btn = "
                    <div class='dropdown'>
                        <a class='btn btn-sm btn-icon-only text-light' href='#' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                            <i class='fas fa-ellipsis-v'></i>
                        </a>
                        <div class='dropdown-menu dropdown-menu-right dropdown-menu-arrow'>
                            <a class='dropdown-item' href='$route_show'>View</a>";

                    if ($new_row['status'] !== Booking::APPROVED) {
                        $btn .= "<a class='dropdown-item' href='javascript:void(0)' onclick='c_destroy($new_row[id],`admin.bookings.destroy`,`.booking_dt`)'>Delete</a>";
                    }

                    $btn .= "</div>
                    </div>";
                    return $btn;

                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('admin.booking.index');
    }

    public function create()
    {
        return view('admin.booking.create', [
            'users' => User::with('customer')->byRole('customer')->get(),
            'schedules' => Schedule::query()
                ->with('barber', 'service')
                ->whereDate('date_time_start', '>=', now())
                ->get(),
        ]);
    }

    public function store(AdminBookingRequest $request, BookingService $service)
    {
        $booking = Booking::create($request->validated() + ['is_online' => false, 'status' => Booking::APPROVED]);

        $service->notify_walkin(booking: $booking);

        $this->log_activity(model: $booking, event: 'book', model_name: 'Appointment', model_property_name: formatDate($booking->schedule->date_time_start) . ' at ' . formatDate($booking->schedule->date_time_start, 'time') . ' - ' . formatDate($booking->schedule->date_time_end, 'time'), conjunction: 'an');

        return to_route('admin.bookings.index')->with('success', 'Walk-in Added Successfully');
    }

    public function show(Booking $booking, PaymongoService $paymongo_service)
    { 
        return view('admin.booking.show', [
            'booking' => $booking->load('barber', 'service', 'schedule', 'user'),
            'payment' => $paymongo_service->retrieveCheckoutSession($booking->checkout_id)->getData(),
            'schedules' => Schedule::where('date_time_start', '>=', Carbon::today())->get(),
        ]);
    }

    public function update(Request $request, Booking $booking, BookingService $service)
    {
        if ($request->old_schedule) {
            $old_schedule = Schedule::find($request->old_schedule);

            $booking->update($request->validate(['schedule_id' => 'required']) + ['status' => 1, 'remark' => $request->remark ?? ""]); // auto approved with remark

            $service->notify_reschedule(old_schedule: $old_schedule, booking: $booking);

            return back()->with('success', 'Booking Schedule Moved Successfully');
        } else {
            $booking->update($request->validate(['status' => 'required', 'remark' => 'sometimes']));
            if ($request->status == Booking::APPROVED) {
                $fee = Service::find($booking->service_id);
                Sales::create([
                    'reference_number' => $booking->reference_no,
                    'amount' => $fee->fee,
                    'date_sale' => Carbon::now(),
                ]);
            }

            $service->notify(booking: $booking); // notify via email | sms

            return back()->with('success', 'Booking Request Updated Successfully');
        }
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return $this->res(['success' => 'Booking Record Deleted Successfully']);
    }
}