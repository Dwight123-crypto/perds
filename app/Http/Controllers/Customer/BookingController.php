<?php

namespace App\Http\Controllers\Customer;

use App\Mail\SendBookingUpdateForWalkin;
use App\Models\Barber;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use App\Services\ImageUploadService;
use App\Http\Requests\Booking\CustomerBookingRequest;
use Illuminate\Support\Facades\{Auth, Hash, Mail};

class BookingController extends Controller
{
    public function index()
    {
        return view('customer.booking.index', [
            'bookings' => Booking::with('barber', 'service', 'schedule', 'user')->whereBelongsTo(auth()->user())->get()
        ]);
    }

    public function show(Booking $booking)
    {
        return view('customer.booking.show', [
            'booking' => $booking->load('barber', 'service', 'schedule', 'user'),
        ]);
    }

    public function create(Service $service)
    {
        return view('customer.booking.create', [
            'service' => $service,
            'schedules' => Schedule::where('date_time_start', '>=', Carbon::today())->get(),
            'payment_methods' => PaymentMethod::online()->get(),
            'barbers' => Barber::all(),
        ]);
    }

    public function store(CustomerBookingRequest $request, Service $service, ImageUploadService $image_upload_service)
    {
        $booking = auth()->user()->bookings()->create($request->validated());

        if($request->image)
        {
            $image_upload_service->handleImageUpload(model: $booking, images: $request->image, collection: 'payment_receipts', conversion_name: 'card', action:'create');
        }

        $this->log_activity(model:$booking, event:'book', model_name: 'Appointment', model_property_name: formatDate($booking->schedule->date_time_start). ' at ' . formatDate($booking->schedule->date_time_start, 'time'). ' - ' .formatDate($booking->schedule->date_time_end, 'time'), conjunction:'an');
        // Mail::to($booking->user->email)->send(new SendBookingUpdateForWalkin($booking->load('barber', 'service', 'schedule', 'user')));
        return to_route('customer.bookings.index')->with('success', 'Your appointment request has been successfully submitted. You will receive an email and text message notification whenever there is an update regarding your request.');
    }
}