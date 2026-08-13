<?php

Route::post('/aicc-hacp',[\App\Aicc\Controllers\AiccHacpController::class,'processRequest'])->name('aicc.processRequest');