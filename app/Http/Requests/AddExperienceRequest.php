<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddExperienceRequest extends FormRequest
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
            //
            'clientName' => 'required|string|max:255',
            'projectTitle' => 'required|string|max:255',
            'desc' => 'required|string|min:10|max:400',
            'projectHighlights' => 'required|string',
            'projectSize' => 'required|numeric',
            'projectSizeCurrency' => 'required|string',
            'projectDurationInYear' => 'required|numeric',
            'projectDurationInMonth' => 'required|numeric|min:0|max:30',
        ];
    }

    public function messages()
    {
        return [
            'clientName.required' => 'Please provide a client name.',
            'clientName.string' => 'Client name must be a string.',
            'clientName.max' => 'Client name must not exceed 255 characters.',
            'projectTitle.required' => 'Please provide a project title.',
            'projectTitle.string' => 'Project title must be a string.',
            'projectTitle.max' => 'Project title must not exceed 255 characters.',
            'desc.required' => 'Please provide a project description.',
            'desc.string' => 'Project description must be a string.',
            'desc.min' => 'Project description must be at least 10 characters.',
            'desc.max' => 'Project description must not exceed 400 characters.',
            'projectHighlights.required' => 'Please provide project highlights.',
            'projectHighlights.string' => 'Project highlights must be a string.',
            'projectSize.required' => 'Please provide a project size.',
            'projectSize.numeric' => 'Project size must be a number.',
            'projectDurationInYear.required' => 'Please provide the project duration in years.',
            'projectDurationInYear.numeric' => 'Project duration (years) must be a number.',
            'projectDurationInMonth.required' => 'Please provide the project duration in months.',
            'projectDurationInMonth.numeric' => 'Project duration (months) must be a number.',
            'projectDurationInMonth.min' => 'Project duration (months) must be at least 0.',
            'projectDurationInMonth.max' => 'Project duration (months) must not exceed 30.',
        ];
    }
}
