<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCrtRequest extends FormRequest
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
        if($this->designfunct == '1')
        {
        return [
            //'department_id' => 'required',
            'track_id' => 'required',
            'category_id' => 'required',
            'subcategory_id' => 'required',
            //'year_id' => 'required',
            'track_id' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
            'venue_id' => 'required',
            'designation_id.*' => 'required',
            'title' => 'required',
            'title_hindi' => 'required',
            'description' => 'required',
            'competency_level' => 'required',
            //'cooInternal' => 'distinct',
//            'corempcode' => 'required',
//            'corinst_id' => 'required',
//            'resourceempcode' => 'required',
//            'resourceinst_id' => 'required',
            'timing' => 'required',           
           // 'lastnominne' => 'required|date|date_format:Y-m-d H:i',
           // 'last_approval' => 'required|date|date_format:Y-m-d H:i|gte:lastnominne',
            'start_date' => 'required|date|date_format:Y-m-d H:i|lte:end_date',
            'end_date' => 'required|date|date_format:Y-m-d H:i|gte:start_date',
            // 'workex_text' => 'sometimes|string',
            // 'start_date' => 'required',
            // 'end_date' => 'required',
            // 'lastnominne' => 'required',
            // 'last_approval' => 'required',
            'nomination_required' => 'required',
            'feedback' => 'required',
            'status' => 'required',
            'test_of_training' => 'required',
            //'nomintation_from_office' => 'required',
            //'workex_text' => 'sometimes|string',
            //'venue_state'=> 'required|integer|exists:states,id'
        ];
    }else{

        return [
            //'department_id' => 'required',
            'track_id' => 'required',
            'category_id' => 'required',
            'subcategory_id' => 'required',
            //'year_id' => 'required',
            'track_id' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
            'venue_id' => 'required',
            'fn_role_id.*' => 'required',
            'title' => 'required',
            'title_hindi' => 'required',
            'description' => 'required',
            'competency_level' => 'required',
            //'cooInternal' => 'distinct',
//            'corempcode' => 'required',
//            'corinst_id' => 'required',
//            'resourceempcode' => 'required',
//            'resourceinst_id' => 'required',
            'timing' => 'required',           
           // 'lastnominne' => 'required|date|date_format:Y-m-d H:i',
           // 'last_approval' => 'required|date|date_format:Y-m-d H:i|gte:lastnominne',
            'start_date' => 'required|date|date_format:Y-m-d H:i|lte:end_date',
            'end_date' => 'required|date|date_format:Y-m-d H:i|gte:start_date',
            // 'workex_text' => 'sometimes|string',
            // 'start_date' => 'required',
            // 'end_date' => 'required',
            // 'lastnominne' => 'required',
            // 'last_approval' => 'required',
            'nomination_required' => 'required',
            'feedback' => 'required',
            'status' => 'required',
            'test_of_training' => 'required',
            //'nomintation_from_office' => 'required',
            //'workex_text' => 'sometimes|string',
            //'venue_state'=> 'required|integer|exists:states,id'
        ];

    }
    }
}
