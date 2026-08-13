<?php

namespace App\Http\Requests\Backend\OfficeOrder;

use App\Models\Crttraining;
use Gate;
use App\Models\FileUploadMaxSize;
use Illuminate\Foundation\Http\FormRequest;

class UploadOfficeOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $training=Crttraining::findOrFail($this->training_id);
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
            'training_id' => 'required|exists:crttrainings,id|exists:office_orders,training_id',
            'office_order_file' => 'required|file|mimes:pdf|max:'.$size,
        ];
    }
    public function messages()
    {
        return [
            'office_order_id.regex' => 'Office Order Number Invalid. Number format should be (44/2023-2024)',
            'office_order_file.required' => 'Office Order File Required',
            'office_order_id.required' => 'Office Order Number Required',
        ];
    }
}
