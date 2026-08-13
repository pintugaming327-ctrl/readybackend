<?php

namespace App\Aicc\Enums;

enum AiccFileExtensions: string
{
    case CourseDescription = '.crs';
    case AssignableUnit = '.au';
    case Descriptor = '.des';
    case CourseStructure = '.cst';
    case ObjectivesRelationship = '.ort';
    case Prerequisites = '.pre';
    case CompletionRequirements = '.cmp';

    /**
     *  Returns an array of mandatory file extensions
     * 
     */
    public static function mandatoryFiles():array
    {
        return [
            self::CourseDescription->value,
            self::AssignableUnit->value,
            self::Descriptor->value,
            self::CourseStructure->value,
        ];
    }
}