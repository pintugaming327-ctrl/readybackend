<?php

namespace App\Aicc\Enums;

enum AiccRequestType: string
{
    case GetParam = 'getparam';
    case PutParam = 'putparam';
    case PutComments = 'putcomments';
    case PutObjectives = 'putobjectives';
    case PutPath = 'putpath';
    case PutInteractions = 'putinteractions';
    case PutPerformance = 'putperformance';
    case ExitAu = 'exitau';

    public static function aiccDataRequiredMethods(): array
    {
        $except = array(self::GetParam->value, self::ExitAu->value);

        return array_filter(array_column(self::cases(), 'value'), function ($value) use ($except) {
            return !in_array($value, $except);
        });
    }
}
