<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreFacultyRequest extends FormRequest {

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize() {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules() {
        return [
            'institute_industry_id' => 'required',
            'name' => 'required|regex:/^[a-zA-Z\s]+$/',
            'designation' => 'required|regex:/^[a-zA-Z\s]+$/',
            'mobile' => 'required|min:10|numeric',
            'email' => 'required|email',
            'address' => 'required|regex:/^[a-zA-Z0-9.,()\/#+`:\s-]+$/',
            'name_hindi' => 'required|regex:/^[\x{0900}-\x{097F},\/\+\s-]+$/u',
            'designation_hindi' => 'required|regex:/^[\x{0900}-\x{097F},\/\+\s-]+$/u',
//			'moodle_subcat_ref_id' => 'required|numeric',
        ];
    }

}
