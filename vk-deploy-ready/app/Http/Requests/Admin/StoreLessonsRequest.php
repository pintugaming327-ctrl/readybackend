<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreLessonsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Gate::allows('user-is-hq-admin');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'title' => 'required|string|max:191',
            'practice_type' => 'required',
            'lesson_type' => 'required|integer|in:1,2,3',
            'lesson_scrom_file' => [Rule::requiredIf( fn() => in_array($this->lesson_type,[2,3]) ),'file','mimes:zip','max:150000'],
            'lesson_image' => 'file|mimes:jpeg,png,jpg,gif,svg',
            'add_pdf' => 'sometimes|file|mimes:pdf',
            'add_audio' => 'sometimes|file|mimes:mp3',
            'downloadable_files' => 'sometimes|file|max:2048',
            'published' => 'required|boolean',
        ];

        if ($this->scrom_test == '1') {
            $rules['lesson_score'] = 'required_if:scrom_test,1|integer|max:100|min:0';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'lesson_type.required' => 'Lesson Type is required',
            'lesson_scrom_file.required_if' => 'Please add the Scorm/Aicc Zip File',
        ];
    }
}
