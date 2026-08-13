<?php

namespace App\Http\Requests\Backend\WorkOrder;

use Illuminate\Foundation\Http\FormRequest;

class WorkOrderMailRequest extends FormRequest
{
  public function authorize(): bool
    {
        return true; // You can add authorization logic if needed
    }

    public function rules(): array
    {
        return [
            'work_order_id' => 'required|exists:work_orders,id',
            'subject' => 'required|string',
            'cc' => 'nullable|string',
            'editor_details' => 'required|string',
            'email' => 'required|string', // We will validate multiple emails manually in controller
        ];
    }

    public function messages(): array
    {
        return [
            'work_order_id.required' => 'Work order ID is required.',
            'work_order_id.exists' => 'The specified work order does not exist.',
            'subject.required' => 'Subject is required.',
            'editor_details.required' => 'Email content is required.',
            'email.required' => 'At least one recipient email is required.',
        ];
    }
}
