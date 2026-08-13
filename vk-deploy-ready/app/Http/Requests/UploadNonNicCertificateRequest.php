<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadNonNicCertificateRequest extends FormRequest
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
            'id' => 'sometimes|exists:users,id',
            'organization' => 'required|string|max:100',
            'title' => 'required|string|max:100',
            'description' => 'nullable|string',
            'year' => 'required|date_format:Y',
            'date' => 'nullable|date_format:Y-m-d',
            'file' => 'required|file|mimes:pdf|max:600',
        ];
    }

    public function messages()
    {
        return [
            'organization.required' => 'Organization Name field is required',
            'title.required' => 'Certificate Title field is required',
            'file.required' => 'No File Uploaded',
        ];
    }
}
