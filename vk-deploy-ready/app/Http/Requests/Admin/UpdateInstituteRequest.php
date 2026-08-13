<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInstituteRequest extends FormRequest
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
			'type_id' => 'required',
			'name' => 'required|regex:/^[a-zA-Z\s]+$/',
			'phone' => 'required|numeric',
			'email' => 'required',
		    'address' => 'required|regex:/^[a-zA-Z0-9.,()\/#+`:\s-]+$/',
            'address_hindi' => 'required',
			
        ];
    }
}