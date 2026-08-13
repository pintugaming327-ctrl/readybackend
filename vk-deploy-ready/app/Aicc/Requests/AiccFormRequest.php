<?php

namespace App\Aicc\Requests;

use App\Aicc\Enums\AiccErrorCode;
use App\Aicc\Enums\AiccErrorText;
use App\Aicc\Enums\AiccRequestType;
use App\Aicc\Requests\Rules\ValidAiccCommand;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class AiccFormRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;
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
        $instance = $this;

        return [
            'command' => ['bail', 'required', 'string', new ValidAiccCommand],
            'version' => 'required',
            'session_id' => 'required|string|exists:aicc_hacp_sessions,session_id',
            'aicc_data' => [Rule::requiredIf(function () use ($instance) {
                return in_array($instance->command, AiccRequestType::aiccDataRequiredMethods());
            }), 'string','nullable']
        ];
    }

    public function withValidator($validator)
    {
        if ($validator->fails()) {
            $error = $validator->errors();
            if($error->has('command'))
            {
                $errorResponse = "error=". AiccErrorCode::InvalidCommand->value . " error_text=". AiccErrorCode::InvalidCommand->errorText();
                throw new HttpResponseException(response($errorResponse ,status: 422 ));

            }elseif($error->has('session_id')){

                $errorResponse = "error=". AiccErrorCode::InvalidSessionID->value . " error_text=". AiccErrorCode::InvalidSessionID->errorText();
                throw new HttpResponseException(response($errorResponse ,status: 422 ));

            }else{
                throw new HttpResponseException(response()->json(['errors' => $validator->errors()], 422));
            }
        }
    }
}
