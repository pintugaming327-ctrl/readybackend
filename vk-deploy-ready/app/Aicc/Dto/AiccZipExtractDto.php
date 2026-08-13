<?php

declare(strict_types=1);

namespace App\Aicc\Dto;

use Illuminate\Support\Collection;

final class AiccZipExtractDto
{
    public function __construct(public string $location,public Collection $files)
    {}


}