<?php

namespace App\Http\Requests\Backend\TrainingCopy;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTrainingCopyRequest extends FormRequest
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
            // 'training_id'=>'required|exists:crttrainings,id',
            // 'year_id'=>'required|exists:years,id',
            // 'category_id'=>'required|exists:categories,id',
            'venue' => 'required|exists:venues,id',
            // 'title'=>'required|regex:/^[a-zA-Z0-9.,()\/#+`:\s-]+$/',
            'title' => [
                'required',
                'regex:/^[a-zA-Z0-9.,()\/#+`:\s-]+$/',
                Rule::unique('training_copies', 'title'),
            ],
            // 'title_hindi'=>'required|regex:/^[\x{0900}-\x{097F},\/\+\s-]+$/u',
            'title_hindi' => [
                'required',
                'regex:/^[\x{0900}-\x{097F},\/\+\s-]+$/u',
                Rule::unique('training_copies', 'title_hindi'),
            ],
        ];
    }
    public function messages()
    {
        return [
            'venue.required' => 'The venue field is required.',
            'venue.exists' => 'The selected venue is invalid.',
            'title.required' => 'The title field is required.',
            'title.regex' => 'The title format is invalid. Only letters, numbers, and characters like .,()/#+`: and spaces are allowed.',
            'title.unique' => 'The title has already been taken.',
            'title_hindi.required' => 'The Hindi title field is required.',
            'title_hindi.regex' => 'The Hindi title format is invalid. Only Hindi characters and characters like ,/+- and spaces are allowed.',
            'title_hindi.unique' => 'The Hindi title has already been taken.',
        ];
    }
}
