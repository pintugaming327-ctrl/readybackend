<?php

namespace App\Http\Requests\Backend\Attendance;

use App\Models\FileUploadMaxSize;
use Illuminate\Foundation\Http\FormRequest;

class UploadAttendanceStoreRequest extends FormRequest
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
        $size=FileUploadMaxSize::where('status',1)->pluck('size')->first();
        return [
            'training_id' => 'required|exists:crttrainings,id',
            'attendance_file' => 'required|file|mimes:pdf|max:'.$size,
        ];
    }

    public function messages()
    {
        return [
            'training_id' => 'Select Trianing',
            // 'attendance_file'=>'Select file'
        ];
    }
}
