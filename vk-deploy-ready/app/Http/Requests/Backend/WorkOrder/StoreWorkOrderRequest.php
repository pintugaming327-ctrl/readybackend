<?php

namespace App\Http\Requests\Backend\WorkOrder;

use Illuminate\Foundation\Http\FormRequest;

class StoreWorkOrderRequest extends FormRequest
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
            // 'work_order_id' => 'required | exists:work_orders,id',
            // 'faculty' => 'required|exists:faculty,id',
            'file_no' => 'required|string|max:500',
            'institute_id' => 'required|exists:institute_industry,id',
            'signing_authority' => 'required',
            'training_copy_id' => 'required|exists:training_copies,id',
            'no_of_participants' => 'required|integer|min:1',
            'template' => 'required|in:1,2',
            'training_ids' => ['required', 'array'],
            'training_ids.*' => ['integer', 'exists:crttrainings,id'],
            'reference_type' => 'required|in:1,2',
            'reference_letter' => 'required_if:reference_type,1|nullable|string|max:255',
            'reference_email_dated' => 'required_if:reference_type,2|nullable|date',


        ];
    }
    public function messages()
    {
        return [
            'file_no.required' => 'File number is required.',
            'file_no.max' => 'File number should not exceed 500 characters.',
            'institute_id.required' => 'Institute is required.',
            'institute_id.exists' => 'The selected institute does not exist.',

            'signing_authority.required' => 'Signing authority is required.',

            'training_copy_id.required' => 'Training copy is required.',
            'training_copy_id.exists' => 'The selected training copy does not exist.',

            'no_of_participants.required' => 'Number of participants is required.',
            'no_of_participants.integer' => 'Number of participants must be an integer.',

            'template.required' => 'Template is required.',
            'template.integer' => 'Template must be a valid integer.',

            'training_ids.required' => 'At least one training must be selected.',
            'training_ids.array' => 'Training IDs must be an array.',
            'training_ids.*.integer' => 'Each training ID must be an integer.',
            'training_ids.*.exists' => 'One or more selected trainings do not exist.',

            'reference_type.required' => 'Reference type is required.',
            'reference_type.in' => 'Selected reference type is invalid.',
            'reference_letter.required_if' => 'Letter No. is required when selected.',
            'reference_email_dated.required_if' => 'Email Date is required when selected.',
            'reference_email_dated.date' => 'Email Date must be a valid date.',
        ];
    }
}
