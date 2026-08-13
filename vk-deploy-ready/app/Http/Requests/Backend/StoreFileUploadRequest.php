<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class StoreFileUploadRequest extends FormRequest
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
            'title.*' => ['required', "regex:/^[a-zA-Z0-9.,()\/#+`:\s-]+$/"],
            'title_hindi.*' => ['required', 'regex:/^[\x{0900}-\x{097F},\/\+\s-]+$/u'],
            'file.*' => 'required|mimes:pdf|max:5000', // Ensure it's a PDF and maximum file size is 5000 KB (5 MB)
        ];
    }
}
