<?php

namespace App\Http\Requests\Backend\TrainingWithdrawReason;

use Illuminate\Foundation\Http\FormRequest;

class StoreMasterTrainingWithdrawReasonRequest extends FormRequest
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
            'name' => ['required', 'string', 'regex:/^[a-zA-Z.,()\s-]+$/'],
        ];
    }


    public function messages(){
        return[
          'name'=>"Please enter title field only letters, and the following symbols: . , ( ) -",
        ];
    }

    
}
