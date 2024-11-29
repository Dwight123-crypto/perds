<?php

namespace App\Http\Requests\Barber;

use Illuminate\Foundation\Http\FormRequest;

class BarberRequest extends FormRequest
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
        return match ($this->method()) {
            'POST' => [
                'first_name' => ['required'],
                'middle_name' => ['sometimes'],
                'last_name' => ['required'],
                'sex' => ['required'],
                'birth_date' => ['required'],
                'address' => ['required'],
                'barangay_id' => ['required'],
                'contact' => ['required', 'digits:11'],
                'bio' => ['required'],
                'avatar' => ['required'],
            ],

            'PUT' => [
                'first_name' => ['required'],
                'middle_name' => ['sometimes'],
                'last_name' => ['required'],
                'sex' => ['required'],
                'birth_date' => ['required'],
                'address' => ['required'],
                'contact' => ['required', 'digits:11'],
                'bio' => ['required'],
                'avatar' => ['sometimes'],
            ]
        };
    }

    public function messages()
    {
        return [
            'barangay_id.required' => 'The barangay field is required',
            'email.unique' => 'Email address has already been taken',
            'avatar.required' => 'Please upload an avatar photo',
        ];
    }
}