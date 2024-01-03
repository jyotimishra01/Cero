<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceProviderRequest extends FormRequest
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
            'email' => 'required|email|unique:users,email|max:255',
            'phone' => 'required|numeric|digits:10|regex:/^[0-9]{10}$/|not_regex:/^-/',
            'password' => 'required|string|regex:/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/|confirmed',
            'company' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'The name field is required.',
            'name.regex' => 'The name must contain only letters.',
            'name.min' => 'The name must be at least :min characters.',
            'name.max' => 'The name must not exceed :max characters.',
            'email.required' => 'The email field is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already taken.',
            'phone.required' => 'The phone field is required.',
            'phone.numeric' => 'The phone must be a numeric value.',
            'phone.regex' => 'Invalid phone number format.',
            'phone.digits' => 'The phone number must be :digits digits.',
            'phone.not_regex' => 'The phone number must not contain negative values.',
            'password.required' => 'The password field is required.',
            'password.regex' => 'The password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
            'password.confirmed' => 'The password confirmation does not match.',
            'company.required' => 'The company field is required.',
            'designation.required' => 'The designation field is required.',
        ];
    }
}
