<?php

namespace App\Http\Requests\Service;

use Illuminate\Foundation\Http\FormRequest;

class ServicesRequest extends FormRequest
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
                'name' => ['required', \Illuminate\Validation\Rule::unique('services', 'name')],
                'description' => ['required'],
                'fee' => ['required'],
                'image' => ['required']
            ],
            'PUT' => [
                'name' => ['sometimes',  \Illuminate\Validation\Rule::unique('services')->ignore($this->service)],
                'description' => ['required'],
                'fee' => ['required'],
                'image' => ['sometimes'],
            ]
        };
    }

    public function messages()
    {
        return [
            'name.unique' => 'Service has already been exist',
            'image.required' => 'Please upload a featured photo',
        ];
    }
}