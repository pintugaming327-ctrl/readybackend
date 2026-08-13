<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Backend\Admin\PerformanceApiController;
use App\Http\Controllers\Backend\Admin\ESignController;
use App\Http\Controllers\Backend\Admin\WorkOrderController;
use App\Http\Controllers\Backend\Admin\OfficeorderController;
use App\Http\Controllers\Backend\Admin\MycourseController;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\FinancialyearCalendarController;
use App\Http\Controllers\Backend\Api\AuthApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

//Route::middleware('auth:api')->get('/user', function (Request $request) {
//    return $request->user();
//});

// Route::get('testing',function(){
//     return response()->json('succesfull local');
// });

Route::get('testApi',function(){
        // return Http::withOptions(['verify' => false])->get('https://10.1.10.60/api/testing');    
        // return Http::withOptions(['verify' => false])->get('https://10.246.72.39/api/testing');
        // return Http::withOptions(['verify' => false])->get('https://10.246.72.39/api/testing');      
});

Route::get("employeeperformance",[PerformanceApiController::class,'getData']);
Route::get("vidyakoshcourseprogressdetails", [PerformanceApiController::class,'vidyakoshcourseprogressdetails']);
// Route::get("vidyakosh-training-details", [PerformanceApiController::class,'vidyakoshtrainingdetails']);
Route::post("vidyakosh-training-details", [PerformanceApiController::class,'getTrainingDetails']);
Route::post("vidyakosh-completed-course-details", [PerformanceApiController::class,'getCompleteCourse']);
Route::post("vidyakosh-calendar-training", [PerformanceApiController::class,'getCalendarTraining']);

////////  eSign ///////////
Route::post('esign/response/{training}/{authid}', [ESignController::class, 'response'])->name('esign.response');
Route::post('esign/response/officeorder/{training}/{authid}', [OfficeorderController::class, 'eSignResponseOfficeOrder'])->name('esign.officeOrder.response');
Route::post('esign/response/workorder/{training}/{authid}', [WorkOrderController::class, 'eSignResponse'])->name('esign.workOrder.response');
Route::post('esign/response/corrigendum/{training}/{authid}', [OfficeorderController::class, 'eSignResponseCorrigendum'])->name('esign.corrigendum.response');
Route::post('esign/response/revise/{training}/{authid}', [WorkOrderController::class, 'eSignResponseRevise'])->name('esign.revise.response');


Route::get("vidyakosh-training-details-oad", [PerformanceApiController::class,'getTrainingDetailsOAD']);
// Tajas
Route::get("vidyakosh-trainingdetails", [PerformanceApiController::class,'getTrainingDetailsTejas']);
Route::get("vidyakosh-coursecompletiondetails", [PerformanceApiController::class,'getCourseCompletionDetailsTejas']);



////  Mobile API link
Route::post('/get-training-calendar-data', [FinancialyearCalendarController::class, 'getalltrainingcalendardata']);
Route::get('/get-training-calendar', [FinancialyearCalendarController::class,'gettrainingcalendar']);
// Route::middleware('auth:sanctum')->get('/my-courses', [MycourseController::class, 'myCourses']);
// Route::middleware('auth:sanctum')->post('/my-expired-courses', [MycourseController::class, 'getExpiredCourses']);

////------------  Mobile API link  ----------------//

Route::post('/login', [AuthApiController::class, 'login']);
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {

    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::post('/logout-all', [AuthApiController::class, 'logoutAll']);
    
    ////  My courses
    Route::get('/my-courses', [MycourseController::class, 'myCourses']);
    Route::post('/my-expired-courses', [MycourseController::class, 'getExpiredCourses']);
});