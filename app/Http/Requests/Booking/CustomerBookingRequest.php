<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;

class CustomerBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'service_id' => ['required'],
            'barber_id' => ['required'],
            'schedule_id' => ['required'],
            'note' => ['sometimes'],
            'g-recaptcha-response' => ['required'],
            // 'image' => ['required'],
            // 'payment_method_id' => ['required'],
            // 'reference_no' => ['required']
        ];
    }

    public function messages()
    {
        return [
            'service_id.required' => 'The hair cut service field is required',
            'barber_id.required' => 'The barber field is required',
            'schedule_id.required' => 'The schedule field is required',
            'g-recaptcha-response.required' => 'The captcha field is required.',
            'image.required' => 'The payment receipt field is required',
            'payment_method_id.required' => 'The payment method field is required',
        ];
    }
}