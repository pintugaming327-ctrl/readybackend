<?php

namespace App\Http\Requests;

use Gate;
use Illuminate\Foundation\Http\FormRequest;

class UpdateNonNicCertificateRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'id' => 'required|exists:non_nic_certificates,id',
            'organization' => 'required|string|max:100',
            'title' => 'required|string|max:100',
            'description' => 'nullable|string',
            'year' => 'required|date_format:Y',
            'date' => 'nullable|date_format:Y-m-d',
            'file' => 'nullable|file|mimes:pdf|max:600',
        ];
    }

    public function messages()
    {
        return [
            'id.required'   => 'Invalid Input',
            'organization.required' => 'Organization Name field is required',
            'title.required' => 'Certificate Title field is required',
        ];
    }
}
