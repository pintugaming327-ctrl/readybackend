<?php

namespace App\Http\Requests\Backend\TrainingReport;

use Illuminate\Foundation\Http\FormRequest;

class StoreDomainWiseReportRequest extends FormRequest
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
    public function rules(): array
    {
       return [
            'category_ids' => ['required', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],

            'mode_of_training' => ['required', 'array'],
            'mode_of_training.*' => ['integer', 'exists:mode_of_training,id'],
        ];
    }

    public function messages(): array
{
    return [
        'category_ids.required' => 'Please select at least one category.',
        'category_ids.array' => 'Category IDs must be an array.',
        'category_ids.*.integer' => 'Each category ID must be a number.',
        'category_ids.*.exists' => 'One or more selected categories are invalid.',

        'mode_of_training.required' => 'Please select at least one mode of training.',
        'mode_of_training.array' => 'Mode of training must be an array.',
        'mode_of_training.*.integer' => 'Each mode of training ID must be a number.',
        'mode_of_training.*.exists' => 'One or more selected training modes are invalid.',
    ];
}

}
