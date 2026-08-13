<?php

namespace App\Http\Requests\Backend\Agenda;

use App\Models\TrainingSession;
use Gate;
use App\Models\FileUploadMaxSize;
use Illuminate\Foundation\Http\FormRequest;

class UploadMaterialRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $training =TrainingSession::findOrFail($this->session_id)->training;
        $states = [$training->state->id];
        $tracks = [$training->track->id];
        return Gate::allows('user-is-particular-state-track-admin',[$states,$tracks]);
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
            'session_id' => 'required|exists:training_sessions,id',
            'file' => 'required|file|mimes:pdf|max:'.$size,
        ];
    }


    public function messages()
    {
        return [
            'file.required' => 'Training Session Material File Required',
        ];
    }
}
