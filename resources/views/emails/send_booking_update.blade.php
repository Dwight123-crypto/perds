{{-- blade-formatter-disable --}}
@component('mail::message')

Dear {{ $booking->user->customer->full_name }},

@if ($booking->status == \App\Models\Booking::APPROVED)
Good day, your requested schedule has been approved.<br>
@component('mail::panel')
Appointment Schedule <br>
Service: {{ $booking->service->name }} <br>
Barber: {{ $booking->barber->full_name }} <br>
Customer: {{ $booking->user->customer->full_name }} <br>
Date: {{formatDate($booking->schedule->date_time_start) }} at {{formatDate($booking->schedule->date_time_start, 'time') }} - {{formatDate($booking->schedule->date_time_end, 'time') }} <br>
Barbershop: Ped's Barbershop <br>
Remark: {{$booking->remark ?? 'N/A'}} 
@endcomponent
@endif

@if ($booking->status == \App\Models\Booking::CANCELED)
Unfortunately your requested schedule has been canceled.<br>
@component('mail::panel')
Appointment Schedule <br>
Service: {{ $booking->service->name }} <br>
Barber: {{ $booking->barber->full_name }} <br>
Customer: {{ $booking->user->customer->full_name }} <br>
Date: {{formatDate($booking->schedule->date_time_start) }} at {{formatDate($booking->schedule->date_time_start, 'time') }} - {{formatDate($booking->schedule->date_time_end, 'time') }} <br>
Barbershop: Ped's Barbershop <br>
Remark: {{$booking->remark ?? 'N/A'}} <br>
@endcomponent
@endif


@component('mail::button', ['url' => $url, 'color' => 'success'])
Redirect
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent





















