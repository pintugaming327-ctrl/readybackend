<?php
namespace App\Http\Requests\Backend\Agenda;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSessionRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'edit_session_id'=>'required|exists:training_sessions,id',
            'session_type'=>'required|integer',
            'resource_type'=>'required|integer',
            // 'session_title'=>'required'
            'session_title' => ['required', 'string', 'regex:/^[a-zA-Z0-9.,+()#\s-]+$/','max:100'],

        ];
    }

    public function messages():array
    {
        return [
            'session_title'=>"Please enter Session Title field only letters, and the following symbols: . , ( ) -",
        ];
    }
}
