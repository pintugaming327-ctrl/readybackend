<?php

namespace App\Http\Requests\Backend\MandatoryCourseExpireDate;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMandatoryCourseExpireDateReqtest extends FormRequest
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
            'expire_date' =>'required|date_format:Y-m-d H:i'
        ];
    }
}
