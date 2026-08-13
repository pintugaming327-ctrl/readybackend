<?php

namespace App\Http\Requests\Backend\OfficeOrder;

use Gate;
use Illuminate\Foundation\Http\FormRequest;

class OfficeOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $states = [$this->officeorder->training->state->id];
        $tracks = [$this->officeorder->training->track->id];
        // return Gate::allows('user-is-particular-state-track-admin',[$states,$tracks]);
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
                // 'nomination_type' => 'required',
                // 'department_id' => 'required',
                'training_id' => 'required',
                //'signing_authority' => 'required',
                'file_no' => 'required',
                //'userid' => 'nullable|exists:users,id',
                'logistics' => 'required',
                'allowance' => 'required',
            //    'budget_head' => 'required|exists:budget_heads,id',
               'coordinator_id' => 'required',
               'training_copy_id' => 'required',
        ];
    }
    public function messages()
    {
        return[
            'file_no'=>'Please Enter File No',
            'allowance'=>'Please Select option',
        ];
    }
}
