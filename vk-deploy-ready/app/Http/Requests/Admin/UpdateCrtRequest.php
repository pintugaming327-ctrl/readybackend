<?php
namespace App\Http\Requests\Admin;

use Gate;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCrtRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Gate::allows('user-can-update-training',['training' => $this->crt]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'department_id' => 'required|exists:departments,id',
            'track_id' => 'required|exists:tracks,id',
            'category_id' => 'required|exists:categories,id',
            'year_id' => 'required|exists:years,id',
            'state_id' => 'required|exists:states,id',
            'venue_state'=> 'required|integer|exists:states,id',
            'designfunct' => 'required|in:0,1',
            'city_id' => 'required|exists:cities,id',
            'venue_id' => 'required|exists:venues,id',
            'fn_role_id' => 'required_if:designfunct,0',
            'designation_id' => 'required_if:designfunct,1',
            'nomintation_from_office' => 'required',
            'nomintation_from_office.*' => 'required|exists:locations,id',
            'fn_role_id.*' => 'exists:functional_role,function_id',
            'designation_id.*' => 'exists:designations,id',
            'title' => 'required|string',
            'training_hosting' => 'required|in:0,1',
            'description' => 'required|string',
            'feedback' => 'required|string|in:Yes,No',
            'mode_of_training' => 'required|in:0,1',
            'nomination_required' => 'required|in:0,1',
            'workex_title' => 'sometimes|string',
            'workex_text' => 'required_with:workex_title',
            'timing' => 'required|string|in:Full Day,Half Day',
            'slot' => ['required_if:timing,Half Day'],
            'lastnominne' => 'required|date|date_format:Y-m-d H:i',
            'last_approval' => 'required|date|date_format:Y-m-d H:i|gte:lastnominne',
            'start_date' => 'required|date|date_format:Y-m-d H:i|gte:last_approval|lte:end_date',
            'end_date' => 'required|date|date_format:Y-m-d H:i|gte:start_date',
            'workex_text' => 'sometimes|string',
            'cooInternal' => 'required|array',
            'resourceInternal' => 'sometimes|array',
            'cooInternal.*' => 'exists:users,emp_code',
            'resourceInternal.*' => 'exists:users,emp_code',
            'cooExternal' => 'required',
            'cooExternal.faculty' => 'required',
            'cooExternal.faculty.*' => 'required_if:training_hosting,1|nullable|exists:faculty,id',
            'resourceExternal.faculty.*' => 'sometimes|nullable|exists:faculty,id',
            'status' => 'required|in:0,1'
        ];
    }

    public function messages()
    {
        return [
            'fn_role_id.required_if' => 'Function Role option was selected but no roles were provided',
            'designation_id.required_if' => 'Department Role option was selected but no roles were provided',
            'cooInternal.*.exists' => 'Invalid employee code for internal coordinator',
            'resourceInternal.*.exists' => 'Invalid employee code for internal resource person',
            'cooExternal.faculty.*.exists' => 'External Coordinator provided does not exist in the application master',
            'resourceExternal.faculty.*.exists' => 'External Resource Person provided does not exist in the application master',
            'cooInternal.required' => 'Atleast 1 Internal coordinator is required.',
            'cooExternal.faculty.*.required_if' => 'Atleast 1 External Coordinator is required for training type joint.',
        ];
    }
}