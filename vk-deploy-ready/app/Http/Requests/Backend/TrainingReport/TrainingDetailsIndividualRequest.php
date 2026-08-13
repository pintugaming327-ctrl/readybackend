<?php

namespace App\Http\Requests\Backend\TrainingReport;

use Illuminate\Foundation\Http\FormRequest;

class TrainingDetailsIndividualRequest extends FormRequest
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
            'empcode'=>'required|exits:users,emp_code',
        ];
    }
}
