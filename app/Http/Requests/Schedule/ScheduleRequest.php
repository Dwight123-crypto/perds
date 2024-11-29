<?php

namespace App\Http\Requests\Schedule;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleRequest extends FormRequest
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
        return match (request('type')) {
            'manual' => [
                'date_time_start' => ['required', 'array'],
                'date_time_start.*' => ['required'],
                'date_time_end' => ['required', 'array'],
                'date_time_end.*' => ['required'],
            ],

            'bulk' => [
                'day_type' => ['required', 'array'],
                'day_type.*' => ['required'],
                'time_start' => ['required', 'array'],
                'time_start.*' => ['required'],
                'time_end' => ['required', 'array'],
                'time_end.*' => ['required'],
            ]

        };
    }

    public function messages()
    {
        return [];
    }
}