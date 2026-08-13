<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreVenueRequest extends FormRequest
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
           'state' => 'required',
           'city' => 'required',
           'address'=> 'required|regex:/^[a-zA-Z0-9.,()\/#+`:\s-]+$/',
           'venue_address_hindi'=>'required|regex:/^[\x{0900}-\x{097F},\/\+\s-]+$/u',
           'venue_short_name'=>'required|regex:/^[a-zA-Z0-9.,()\/#+`:\s-]+$/',
           'venue_short_name_hindi'=>'required|regex:/^[\x{0900}-\x{097F},\/\+\s-]+$/u',
        ];
    }
}