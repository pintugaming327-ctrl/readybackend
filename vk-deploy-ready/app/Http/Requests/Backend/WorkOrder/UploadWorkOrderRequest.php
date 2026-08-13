<?php

namespace App\Http\Requests\Backend\WorkOrder;

use App\Models\Crttraining;
use App\Models\FileUploadMaxSize;
use Gate;
use Illuminate\Foundation\Http\FormRequest;

class UploadWorkOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // $training=Crttraining::findOrFail($this->training_id);
        // $states = [$training->state->id];
        // $tracks = [$training->track->id];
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
        $size=FileUploadMaxSize::where('status',1)->pluck('size')->first();
        return [
            // 'institute_id' => 'required|exists:institute_industry,id|exists:work_orders,institute_industry_id',
            'work_order_id' => 'required | exists:work_orders,id',
            'work_order_file' => 'required|file|mimes:pdf|max:'.$size,
        ];
    }
    public function messages()
    {
        return [
            'work_order_file.required' => 'Work Order File Required',
            'work_order_id.required' => 'Work Order Number Required',
        ];
    }
}
