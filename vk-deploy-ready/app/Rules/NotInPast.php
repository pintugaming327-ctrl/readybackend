<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class NotInPast implements Rule
{
    public function passes($attribute, $value)
    {
        // Check if the date is not in the past
        return strtotime($value) >= strtotime(now());
    }

    public function message()
    {
        return 'The :attribute must not be in the past.';
    }
}
