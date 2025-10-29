<?php

namespace App\Http\Requests\Appointment;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /*return [
            'name'=>'required|max:255',
            'email'=>'required|max:255',
            'telephone'=>'required|max:255',
            'adresse'=>'required|max:255',
            'code_appointment'=>'required|max:255',
            'date_appointment'=>'required|max:255',
            'time_appointment'=>'required|max:255',
            'description'=>'required|max:255',
            'slug'=>'max:255',
            'isActive'=>['required'],
        ];*/
        return [
            'child_id'=>'required|max:255',
            'code_appointment'=>'required|max:255',
            'date_appointment'=>'required|max:255',
            'time_appointment'=>'required|max:255',
            'description'=>'required|max:255',
            'slug'=>'max:255',
            'isActive'=>['required'],
        ];
    }
}
