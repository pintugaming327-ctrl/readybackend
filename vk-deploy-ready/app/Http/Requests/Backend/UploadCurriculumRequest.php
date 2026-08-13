<?php

namespace App\Http\Requests\Backend;


use Gate;
use App\Models\FileUploadMaxSize;
use Illuminate\Foundation\Http\FormRequest;

class UploadCurriculumRequest extends FormRequest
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
        $size=FileUploadMaxSize::where('status',1)->pluck('size')->first();
        return [
            'curriculum_file' => 'required|file|mimes:pdf|max:'.$size,
        ];
    }


    public function messages()
    {
        return [
            'curriculum_file.required' => 'Curriculum File Required',
        ];
    }
}
