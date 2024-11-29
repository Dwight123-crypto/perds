<?php 

namespace App\Services;

use App\Models\Service;
use App\Mail\SendBookingUpdate;
use App\Mail\SendRescheduleUpdate;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendBookingUpdateForWalkin;
use App\Models\Barber;

class BookingService {

    public function notify($booking)
    {
        //$this->send_sms(booking: $booking);

        return Mail::to($booking->user->email)->send(new SendBookingUpdate($booking->load('barber', 'service', 'schedule', 'user')));
    }

    public function notify_reschedule($old_schedule, $booking)
    {
        //$this->send_reschedule_sms(booking: $booking);

         return Mail::to($booking->user->email)->send(new SendRescheduleUpdate($old_schedule, $booking->load('barber', 'service', 'schedule', 'user')));
    }

    public function notify_walkin($booking)
    
    {
        $this->send_sms(booking: $booking);

        return Mail::to($booking->user->email)->send(new SendBookingUpdateForWalkin($booking->load('barber', 'service', 'schedule', 'user')));
    }

    
    public function send_sms($booking)
    {
        $customer = $booking->user->customer;

        $service = $booking->service->name;
        
        $barber = $booking->barber->full_name;

        $schedule = formatDate($booking->schedule->date_time_start). ' at ' . formatDate($booking->schedule->date_time_start, 'time') .' - ' .  formatDate($booking->schedule->date_time_end, 'time');
     
        $route = route('customer.bookings.show', $booking);

        $message = match($booking->status) {
            "1" => "Hi! $customer->full_name, your requested appointment schedule has been approved. Schedule: $schedule \n Barber: $barber \n For more info visit the link $route - Ped's Barbershop",
            "2" => "Hi! $customer->full_name, unfortunately your requested appointment schedule has been declined. For more info visit the link $route - Ped's Barbershop",
        };

        $ch = curl_init();
        $parameters = array(
            'apikey' => config('app.semaphore_key'), //Your API KEY
            'number' => $customer->contact,
            'message' => $message,
            'sendername' => 'SEMAPHORE'
        );

        curl_setopt( $ch, CURLOPT_URL,'https://semaphore.co/api/v4/messages' );
        curl_setopt( $ch, CURLOPT_POST, 1 );

        //Send the parameters set above with the request
        curl_setopt( $ch, CURLOPT_POSTFIELDS, http_build_query( $parameters ) );

        // Receive response from server
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
        $output = curl_exec( $ch );
        curl_close ($ch);

        return $output;
    }

    public function send_reschedule_sms($booking)
    {
        $customer = $booking->user->customer;

        $service = $booking->service->name;
        
        $barber = $booking->barber->full_name;

        $schedule = formatDate($booking->schedule->date_time_start). ' at ' . formatDate($booking->schedule->date_time_start, 'time') .' - ' .  formatDate($booking->schedule->date_time_end, 'time');

        $route = route('customer.bookings.show', $booking);

        $message = "Hi! $customer->full_name, your requested appointment schedule has been moved. Your new schedule $schedule. Barber: $barber \n.For more info visit the link $route - Ped's Barbershop";

        $ch = curl_init();
        $parameters = array(
            'apikey' => config('app.semaphore_key'), //Your API KEY
            'number' => $customer->contact,
            'message' => $message,
            'sendername' => 'SEMAPHORE'
        );

        curl_setopt( $ch, CURLOPT_URL,'https://semaphore.co/api/v4/messages' );
        curl_setopt( $ch, CURLOPT_POST, 1 );

        //Send the parameters set above with the request
        curl_setopt( $ch, CURLOPT_POSTFIELDS, http_build_query( $parameters ) );

        // Receive response from server
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
        $output = curl_exec( $ch );
        curl_close ($ch);

        return $output;
    }
}