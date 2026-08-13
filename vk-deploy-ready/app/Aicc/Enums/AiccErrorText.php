<?php

namespace App\Aicc\Enums;

enum AiccErrorText: string
{
    case Successfull = 'Successful';
    case InvalidCommand = 'Invalid Command';
    case InvalidAUPassword = 'Invalid AU Password';
    case InvalidSessionID = 'Invalid Session ID';
}