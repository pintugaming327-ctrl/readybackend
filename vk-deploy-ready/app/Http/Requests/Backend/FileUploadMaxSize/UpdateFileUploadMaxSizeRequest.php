<?php

namespace App\Http\Requests\Backend\FileUploadMaxSize;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFileUploadMaxSizeRequest extends FormRequest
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
            'size'=>'required|integer|regex:/^[0-9]+$/'
        ];
    
    }

    public function messages()
    {
        return [
            'size'=>'Size must be integers not allowed any special character or string '
        ];
    
    }
}
