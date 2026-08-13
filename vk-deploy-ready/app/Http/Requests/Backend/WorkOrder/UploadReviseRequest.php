<?php

namespace App\Http\Requests\Backend\WorkOrder;

use App\Models\Crttraining;
use App\Models\FileUploadMaxSize;
use Gate;
use Illuminate\Foundation\Http\FormRequest;

class UploadReviseRequest extends FormRequest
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
            'revise_id' => 'required | exists:work_order_revises,id',
            'revise_file' => 'required|file|mimes:pdf|max:'.$size,
        ];
    }
    public function messages()
    {
        return [
            'revise_file.required' => 'Work Order Revise File Required',
            'revise_id.required' => 'Work Order Revise Number Required',
        ];
    }
}
