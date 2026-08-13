<?php

namespace App\Http\Requests\Backend\OfficeOrder;

use App\Models\OfficeOrder;
use App\Models\FileUploadMaxSize;
use Gate;
use Illuminate\Foundation\Http\FormRequest;

class UploadCorrigendumRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $training = OfficeOrder::findOrFail($this->officeorder_id)->training;
        $states = [$training->state->id];
        $tracks = [$training->track->id];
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
            'officeorder_id' => 'required|exists:office_orders,id',
            'file' => 'required|file|mimes:pdf|max:'.$size,
        ];
    }


    public function messages()
    {
        return [
            'file.required' => 'Office Order File Required',
        ];
    }
}
