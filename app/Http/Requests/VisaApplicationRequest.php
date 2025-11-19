<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VisaApplicationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'departure_date' => 'required|date|after:today',
            'return_date' => 'required|date|after:departure_date',
            'destination_country' => 'required|string|max:255',
            'passport_country' => 'required|string|max:255',
            'passport_number' => 'required|string|max:50',
            'passport_upload' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB
            'message' => 'nullable|string|max:1000',
            'terms' => 'required|accepted',
        ];
    }

    public function messages()
    {
        return [
            'departure_date.after' => 'Departure date must be in the future.',
            'return_date.after' => 'Return date must be after departure date.',
            'passport_upload.required' => 'Please upload your passport copy.',
            'passport_upload.mimes' => 'Passport must be a PDF, JPG, JPEG, or PNG file.',
            'passport_upload.max' => 'Passport file must not exceed 5MB.',
            'terms.required' => 'You must accept the terms and conditions.',
            'terms.accepted' => 'You must accept the terms and conditions.',
        ];
    }
}