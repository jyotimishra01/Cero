<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Buyer extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => 'required|string|regex:/^[a-zA-Z]+$/|min:5|max:50',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|regex:/^[0-9]{10}$/',
            'company' => 'required|string',
            'industry' => 'required|string',
            'location' => 'required|string',
            'password' => 'required|string|regex:/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/|confirmed',
        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.regex' => 'The name must contain only letters.',
            'name.min' => 'The name must be at least :min characters.',
            'name.max' => 'The name must not exceed :max characters.',
            'email.required' => 'The email field is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email has already been taken.',
            'phone.required' => 'The phone field is required.',
            'phone.string' => 'The phone must be a string.',
            'phone.regex' => 'Invalid phone number format.',
            'phone.size' => 'The phone number must be :size digits.',
            'company.required' => 'The company field is required.',
            'company.string' => 'The company must be a string.',
            'industry.required' => 'The industry field is required.',
            'industry.string' => 'The industry must be a string.',
            'location.required' => 'The location field is required.',
            'location.string' => 'The location must be a string.',
            'password.required' => 'The password field is required.',
            'password.regex' => 'The password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
            'password.confirmed' => 'The password confirmation does not match.',
        ];
    }
}
