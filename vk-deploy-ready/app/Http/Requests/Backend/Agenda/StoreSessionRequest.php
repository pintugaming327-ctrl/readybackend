<?php
namespace App\Http\Requests\Backend\Agenda;
use Illuminate\Foundation\Http\FormRequest;
class StoreSessionRequest extends FormRequest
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
            'training_id'=>'required|exists:crttrainings,id',
            'agenda_date' => 'required|date',
            'session_duration_from' => 'required',
            'session_duration_to' => 'required',
            'session_type' => 'required',
            // 'session_title' => 'required|max:100',
            'session_title' => ['required', 'string', 'regex:/^[a-zA-Z0-9.,+()#\s-]+$/','max:100'],
            'resource_type' => 'required',
            // 'remark'=>'empty_if:resource_person|remark',
            // 'resource_person'=>'empty_if:remark|resource_person',
        
        ];
    }

    /**
 * Get the error messages for the defined validation rules.
 *
 * @return array<string, string>
 */
public function messages(): array
{
    return [
     
        'session_title'=>"Please enter Session Title field only letters, and the following symbols: . , ( ) -",
        
    ];
}

}
