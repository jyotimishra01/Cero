<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateCompanyRequest extends FormRequest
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
            'company_name' => 'required|string|max:100|regex:/^[a-zA-Z0-9\s\-]+$/',
            'team_size' => 'required|integer',
            'official_website' => 'url',
            'pan_number' => [
                'required',
                'string',
                'max:255',
                'regex:/[A-Z]{5}[0-9]{4}[A-Z]{1}/',
            ],
            'gst_number' => [
                'required',
                'string',
                'max:255',
                'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}[Z]{1}[0-9A-Z]{1}$/',
            ],
            'experience_in_month' => 'required|numeric|min:0|max:30',
            'experience_in_year' => 'required|numeric|min:0|max:11',
            'specialization' => 'required|string|max:255',
            'min_project_amount' => 'required|numeric',
            'min_project_currency' => 'required|string|max:255',
            'max_project_amount' => 'required|numeric',
            'max_project_currency' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'pan_number_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
    public function messages()
    {
        return [
            'company_name.required' => 'The company name is required.',
            'company_name.string' => 'The company name must be a string.',
            'company_name.max' => 'The company name must not exceed :max characters.',
            'company_name.regex' => 'Special characters are not allowed in the company name.',
            
            'team_size.required' => 'The team size is required.',
            'team_size.integer' => 'The team size must be an integer.',
            
            'official_website.url' => 'The official website must be a valid URL.',
            
            'pan_number.required' => 'The PAN number is required.',
            'pan_number.string' => 'The PAN number must be a string.',
            'pan_number.max' => 'The PAN number must not exceed :max characters.',
            'pan_number.regex' => 'Invalid PAN number format. Please enter a valid PAN number.',
            
            'gst_number.required' => 'The GST number is required.',
            'gst_number.string' => 'The GST number must be a string.',
            'gst_number.max' => 'The GST number must not exceed :max characters.',
            'gst_number.regex' => 'Invalid GST number format. Please enter a valid GST number.',
            
            'experience_in_month.required' => 'The experience in months is required.',
            'experience_in_month.numeric' => 'The experience in months must be numeric.',
            'experience_in_month.min' => 'The experience in months must be at least :min.',
            'experience_in_month.max' => 'The experience in months must not exceed :max.',
    
            'experience_in_year.required' => 'The experience in years is required.',
            'experience_in_year.numeric' => 'The experience in years must be numeric.',
            'experience_in_year.min' => 'The experience in years must be at least :min.',
            'experience_in_year.max' => 'The experience in years must not exceed :max.',
            
            'specialization.required' => 'The specialization is required.',
            'specialization.string' => 'The specialization must be a string.',
            'specialization.max' => 'The specialization must not exceed :max characters.',
            
            'min_project_amount.required' => 'The minimum project amount is required.',
            'min_project_amount.numeric' => 'The minimum project amount must be a number.',
            
            'min_project_currency.required' => 'The minimum project currency is required.',
            'min_project_currency.string' => 'The minimum project currency must be a string.',
            'min_project_currency.max' => 'The minimum project currency must not exceed :max characters.',
            
            'max_project_amount.required' => 'The maximum project amount is required.',
            'max_project_amount.numeric' => 'The maximum project amount must be a number.',
            
            'max_project_currency.required' => 'The maximum project currency is required.',
            'max_project_currency.string' => 'The maximum project currency must be a string.',
            'max_project_currency.max' => 'The maximum project currency must not exceed :max characters.',
            
            'logo.image' => 'The logo must be an image.',
            'logo.mimes' => 'The logo must be a file of type: jpeg, png, jpg, gif.',
            'logo.max' => 'The logo must not be larger than :max kilobytes.',
            
            'pan_number_image.image' => 'The PAN number image must be an image.',
            'pan_number_image.mimes' => 'The PAN number image must be a file of type: jpeg, png, jpg, gif.',
            'pan_number_image.max' => 'The PAN number image must not be larger than :max kilobytes.',
        ];
    }
}
