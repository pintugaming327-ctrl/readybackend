<?php
namespace App\Http\Requests\Backend\OfficeOrder;
use Illuminate\Foundation\Http\FormRequest;

class SaveWithdrawnUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * @return bool
     *
     */
    public function authorize()
    {
        
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * @return array<string, mixed>
     */
    public function rules()
    {
           
        return [
                'user_id'=>'required|array|exists:users,id',
                'training_id'=>'required|integer|exists:crttrainings,id',
                'corrigendum_id'=>'required|integer|exists:corrigendums,id',
                'template_id'=>'required|integer',
                'withdrawn_reason'=>'required|array',
                'withdraw_mode'=>'required|array',
                'withdraw_type'=>'required|array',
                'withdrawmode_date'=>'required|array',
                // 'withdrawmode_date.*' => 'required|date_format:d-m-Y|before_or_equal:today',
                'editor_details'=>'required'
                // 'user_id' =>'required|array'
        ];
       
    }
}
