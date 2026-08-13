<?php

namespace App\Http\Requests\Backend\WorkOrder;

use Illuminate\Foundation\Http\FormRequest;

class SaveWorkOrderRequest extends FormRequest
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
            'work_order_id' => 'required | exists:work_orders,id',
            'editor_details' => 'required',

        ];
    }
    public function messages()
    {
        return [
            'work_order_id.required' => 'Work order ID is required.',
            'work_order_id.exists' => 'The selected work order does not exist.',
            'editor_details.required' => 'Editor content is required.',
        ];
    }
}
