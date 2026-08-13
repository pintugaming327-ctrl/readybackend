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
                // 'logistics' => 'required',
                'allowance' => 'required',
            //    'budget_head' => 'required|exists:budget_heads,id',
               'coordinator_id' => 'required',
               'training_copy_id' => 'required',
            //    'without_gst_amount' => 'required|numeric', 
            // 'gst_percentage' => 'nullable|integer',
            // 'total_amount' => 'required|numeric',
        ];
    }
    public function messages()
    {
        return[
            'file_no'=>'Please Enter File No',
            'allowance'=>'Please Select option',
            // 'without_gst_amount.required' => 'Please enter the amount without GST',
            // 'total_amount.required' => 'Total amount is required',
        ];
    }

       // Optionally, you can add a custom validation method if you need to validate the total amount
    //    protected function passedValidation()
    //    {
          
    //        $withoutGstAmount = $this->input('without_gst_amount');
    //        $gstPercentage = $this->input('gst_percentage') ?? 0;
    //        $expectedTotalAmount = $withoutGstAmount + ($withoutGstAmount * ($gstPercentage / 100));
    //        if ($this->input('total_amount') != $expectedTotalAmount) {
    //            $this->errors()->add('total_amount', 'The total amount is not correct based on the provided GST percentage.');
    //        }
    //    }

    //    protected function prepareForValidation()
    //    {
    //        $this->merge([
    //            'without_gst_amount' => str_replace(',', '', $this->without_gst_amount),
    //            'total_amount' => (int) str_replace(',', '', $this->total_amount), // Cast to integer
    //        ]);
    //    }
}
