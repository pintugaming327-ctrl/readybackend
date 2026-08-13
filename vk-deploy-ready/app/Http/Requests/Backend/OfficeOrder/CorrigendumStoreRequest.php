<?php

namespace App\Http\Requests\Backend\OfficeOrder;

use App\Models\States;
use Gate;
use Illuminate\Foundation\Http\FormRequest;

class CorrigendumStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
        $states = [$this->corrigendum->training->state->id];
        $tracks = [$this->corrigendum->training->track->id];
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
            // 'training_id' => 'required|exists:crttrainings,id',
            'userid' => 'required|array',
            'userid.*' => 'nullable|exists:users,id',
            'corrigendumTemplate'=>'required',
            'signing_user_id'=>'required|exists:users,id',
        ];
    }
}
