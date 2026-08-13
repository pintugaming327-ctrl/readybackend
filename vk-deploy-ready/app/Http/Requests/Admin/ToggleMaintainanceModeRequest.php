<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ToggleMaintainanceModeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'marquee_message' => 'sometimes|required|string|max:255',
            'delay' => 'sometimes|required|integer'
        ];
    }

    public function messages()
    {
        return [
            'marquee_message.required' => 'Make sure to enter the marquee message, or disable the toggle'
        ];
    }
}
