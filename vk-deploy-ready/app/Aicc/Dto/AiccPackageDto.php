<?php

declare(strict_types=1);

namespace App\Aicc\Dto;

use App\Models\Lesson;
use Illuminate\Http\UploadedFile;


final class AiccPackageDto
{
    public function __construct(public UploadedFile $zipFile,public Lesson $lesson)
    {}


}