<?php

namespace App\Aicc\Controllers;

use App\Aicc\Models\AiccHacpSession;
use App\Aicc\Requests\AiccFormRequest;
use App\Aicc\Services\AiccHacpService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AiccHacpController extends Controller
{
    private $service;

    public function __construct(AiccHacpService $aiccHacpService)
    {
        $this->service = $aiccHacpService;
    }

    public function processRequest(AiccFormRequest $request)
    {
        return response($this->service->processRequest($request))->header('Content-Type','text/plain');
    }

}
