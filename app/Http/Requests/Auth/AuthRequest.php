<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class AuthRequest extends FormRequest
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


    public function rules()
    {
        return [
           'first_name' => ['required'],
           'middle_name' => ['sometimes'],
           'last_name' => ['required'],
           'sex' => ['required'],
           'birth_date' => ['required'],
           'address' => ['required'],
           'barangay_id' => ['required'],
           'contact' => ['required', 'digits:10'],
           'email' => ['required','email', 'unique:users'],
           'password' => ['required', 'confirmed'],
           //'password' => ['required', 'confirmed', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/'],
           //'image' => ['required'],
       ];
    }

    public function messages()
    {
        return [
            'barangay_id.required' => 'The barangay field is required.',
            'contact.digits' => 'The contact number must be 10 digits (without the +63 prefix).',
            'password.regex' => 'The password must be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, and one number.',
        ];
    }

    protected function passedValidation()
    {
        $this->merge([
            'contact' => '+63' . $this->contact,
        ]);
    }
}