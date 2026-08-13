<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubCategoriesRequest extends FormRequest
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
            'name' => 'required|unique:sub_categories,name|regex:/^[a-zA-Z0-9.,()\/#+`:\s-]+$/',
			'category_id' =>'required',
//			'moodle_subcat_ref_id' => 'required|numeric',
        ];
    }
}
