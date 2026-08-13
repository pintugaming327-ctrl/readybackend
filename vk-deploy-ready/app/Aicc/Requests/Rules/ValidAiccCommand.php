<?php

namespace App\Aicc\Requests\Rules;

use App\Aicc\Enums\AiccRequestType;
use Illuminate\Contracts\Validation\Rule;


class ValidAiccCommand implements Rule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $value = trim(strtolower($value));
        return in_array($value,array_column(AiccRequestType::cases(),'value'));
    }
 
    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Invalid Command Provided';
    }
}