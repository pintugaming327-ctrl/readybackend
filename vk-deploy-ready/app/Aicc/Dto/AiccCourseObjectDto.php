<?php

declare(strict_types=1);

namespace App\Aicc\Dto;

use App\Models\Lesson;
use Illuminate\Http\UploadedFile;


final class AiccCourseObjectDto
{
    public function __construct(public array $courseDescription, public array $assignableUnit, public array $descriptorFile, public array $courseStructure, public array $objectivesRelationship = [], public array $prerequisites = [], public array $completionRequirements = [])
    {
    }
}
