<?php

namespace App\Aicc\Enums;

enum AiccErrorCode: int
{
    case Successfull = 0;
    case InvalidCommand = 1;
    case InvalidAUPassword = 2;
    case InvalidSessionID = 3;

    public function errorText()
    {
        return match($this){
            AiccErrorCode::Successfull => AiccErrorText::Successfull->value,
            AiccErrorCode::InvalidCommand => AiccErrorText::InvalidCommand->value,
            AiccErrorCode::InvalidAUPassword => AiccErrorText::InvalidAUPassword->value,
            AiccErrorCode::InvalidSessionID => AiccErrorText::InvalidSessionID->value,
        };
    }

}