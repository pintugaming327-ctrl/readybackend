<?php

namespace App\Http\Requests\Backend\Feedback;

use Illuminate\Foundation\Http\FormRequest;

class StoreMasterFeedbacksSubTypeRequest extends FormRequest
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
            'master_feedback_type_id'=>'Required|numeric',
            'title' => ['required', 'string', 'regex:/^[a-zA-Z.,()\s-]+$/'],
        ];
    }


    public function messages(){
        return[
          'master_feedback_type_id'=>"Please select Feedback Type",
          'title'=>"Please enter title field only letters, and the following symbols: . , ( ) -",
        ];
    }

    
}
