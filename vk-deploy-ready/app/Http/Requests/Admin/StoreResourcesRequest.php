<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreResourcesRequest extends FormRequest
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
            'resourcetrack' => 'required',
            'resourcecat' => 'required',
            'resourcetype' => 'required',
            'resourcetitle' => 'required|regex:/^[a-zA-Z0-9.,()\/#+`:\s-]+$/',
            'resourcesuggested_link' => 'required|url',
        ];
    }
}
