<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSigningRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            
             'department_id' => 'required',
            'officer_id' => 'required',
            'designation_division_eng' => 'required|regex:/^[a-zA-Z0-9.,()\/#+`:\s-]+$/',
            'designation_division_hindi' => 'required|regex:/^[\x{0900}-\x{097F},()\/\+\s-]+$/u',
        ];
    }
}


