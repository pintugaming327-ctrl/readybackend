<?php
namespace App\Http\Requests\Backend\TrainingCopy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateTrainingCopyRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        $trainingCopyId = (int) $this->route('trainingcopy');
        $status = $this->input('status');
        $rules = [
            'venue' => 'required|exists:venues,id',
            'title' => [
                'required',
                'regex:/^[a-zA-Z0-9.,()\/#+`:\s-]+$/',
            ],
            'title_hindi' => [
                'required',
                'regex:/^[\x{0900}-\x{097F},\/\+\s-]+$/u',
            ],
        ];
        // Only apply unique check if status == 1
        if ((int)$status === 1) {
            $rules['title'][] = Rule::unique('training_copies', 'title')
                ->ignore($trainingCopyId)
                ->where(function ($query) {
                    $query->where('status', 1);
                });
            $rules['title_hindi'][] = Rule::unique('training_copies', 'title_hindi')
                ->ignore($trainingCopyId)
                ->where(function ($query) {
                    $query->where('status', 1);
                });
        }
        return $rules;
    }
    public function messages()
    {
        return [
            'venue.required' => 'The venue field is required.',
            'venue.exists' => 'The selected venue is invalid.',
            'title.required' => 'The English title is required.',
            'title.regex' => 'The English title format is invalid. Only letters, numbers, and limited symbols are allowed.',
            'title.unique' => 'The English title has already been taken.',
            'title_hindi.required' => 'The Hindi title is required.',
            'title_hindi.regex' => 'The Hindi title format is invalid. Only Hindi characters and limited symbols are allowed.',
            'title_hindi.unique' => 'The Hindi title has already been taken.',
        ];
    }
}
