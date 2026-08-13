<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNewsFlashRequest extends FormRequest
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
            'title' => 'required|regex:/^[a-zA-Z\s]+$/',
			'description' => 'required|regex:/^[a-zA-Z\s]+$/', 
			'start_date' => 'required',
			'end_date' => 'required',
			'status' => 'required',
        ];
    }
}