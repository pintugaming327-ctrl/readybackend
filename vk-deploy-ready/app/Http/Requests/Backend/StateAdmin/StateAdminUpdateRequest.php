<?php

namespace App\Http\Requests\Backend\StateAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StateAdminUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Gate::allows('user-is-hq-admin');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $userId = $this->user_id;
        $stateId = $this->state_id;
        $trackId = $this->track_id;
        return [
            'state_id' => 'required|exists:states,id',
            'track_id' => 'required|exists:tracks,id',
            'user_id' => ['required','exists:users,id',Rule::unique('user_tracks')->where(function($query) use($userId,$stateId,$trackId){
                $query->where('user_id',$userId);
                $query->where('state_id',$stateId);
                $query->where('track_id',$trackId);
            })]
        ];
    }

    public function messages()
    {
        return [
            'user_id.unique'=>"User is already assigned as an admin for this state and track."
        ];
    }
}
