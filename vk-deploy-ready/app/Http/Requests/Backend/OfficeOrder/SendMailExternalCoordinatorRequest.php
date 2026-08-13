<?php

namespace App\Http\Requests\Backend\OfficeOrder;

use Gate;
use Illuminate\Foundation\Http\FormRequest;

class SendMailExternalCoordinatorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // $states = [$this->officeorder->training->state->id];
        // $tracks = [$this->officeorder->training->track->id];
        // return Gate::allows('user-is-particular-state-track-admin',[$states,$tracks]);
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
            'email' => 'required',
            'cc'=>'required',
            'subject'=>'required',
            'editor_details'=>'required|string',
            'office_order_id'=>'required|exists:office_orders,id',
            'oie_attached_attendance_sheet'=>'required',
            'oie_attached_participants_sheet'=>'required',

        ];
    }
}
