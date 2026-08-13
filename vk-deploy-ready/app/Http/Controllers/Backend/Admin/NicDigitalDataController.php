<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Events\JobStatusGeneric;
use App\Http\Controllers\Controller;
use App\Jobs\DataSync\SyncApiDataWithDigitalUserData;
use App\Jobs\DataSync\SyncApiDataWithEmpUserFunction;
use App\Jobs\DataSync\UpdateDepartmentRoleFromEmpUserFunction;
use App\Jobs\DataSync\UpdateLocationsTableFromDigitalUserdata;
use App\Jobs\DataSync\UpdateOrganizationDepartmentsFromEmpUserFunction;
use App\Jobs\DataSync\UpdateOrganizationDepartmentsUserFromEmpUserFunction;
use App\Jobs\DataSync\UpdateUsersFromDigitalUserData;
use App\Models\IGOTcourseCompilation;
use App\Models\IGOTuser;
use App\Models\WebinarSync;
use App\Models\Config;
use Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use DB;


class NicDigitalDataController extends Controller
{
    public function index()
    {   
        // If by chance loop doesn't close just uncomment this
        // Cache::forget('digital-data-sync-processing-status');

        return view('backend.digital_data.index');
    }


    public function syncDigitalData() 
    {
        
        Cache::forever('digital-data-sync-processing-status',true);
       
        $batch=Bus::batch([
        [
        
            new SyncApiDataWithDigitalUserData,
            new UpdateLocationsTableFromDigitalUserdata,
            new UpdateUsersFromDigitalUserData
        ],
        [
            new SyncApiDataWithEmpUserFunction,
            new UpdateOrganizationDepartmentsFromEmpUserFunction,
            new UpdateOrganizationDepartmentsUserFromEmpUserFunction,
            new UpdateDepartmentRoleFromEmpUserFunction,
        ],
        ])->onQueue('priority')->then(function(){
            Cache::forget('digital-data-sync-processing-status');
            event(new JobStatusGeneric('job_completed:','admin','digital_data_sync'));
        })->finally(function(){
            Cache::forget('digital-data-sync-processing-status');
        })->dispatch();

        return response()->json(['message'=>'jobs dispatched succesfully','batch_id' => $batch->id]);

    }

    public function setProvider(Request $request){
        $request->validate(['provider' => 'required|string|in:napix,bharatapi']);

        Cache::forever('configs.datasync.provider',$request->provider);

        return $request->provider;
    }


      public function webinarIndex()
    {
        $lastdate = WebinarSync::where('participantlist', '!=', '')->orderBy('present_date', 'desc')->pluck('present_date')->first();
        $iGotUser = IGOTuser::orderBy('updated_at', 'desc')->pluck('updated_at')->first();
        $iGotCourseEnrolment = IGOTcourseCompilation::orderBy('updated_at', 'desc')->pluck('updated_at')->first();
        
        return view('backend.webinar.index',compact('lastdate','iGotUser','iGotCourseEnrolment'));
    }

    public function syncWebinarData(Request $request)
    {
        $lastUpdatedOn = $request->input('last_updated_on');
        if ($lastUpdatedOn == '') {
           $lastUpdatedOn = now()->subYear()->startOfYear()->addMonths(3);
        }
        $formattedDate = Carbon::parse($lastUpdatedOn)->format('Ymd');
        ini_set('max_execution_time', 3600);
        try {
            $response = Http::withOptions([
                'connect_timeout' => 100,
                'timeout' => 9000,
            ])->get("https://personnel.nic.in/webservice/webinarAPI.php?pid={$formattedDate}");

            if (!$response->successful()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'API call failed with status ' . $response->status(),
                ], 500);
            }

            $data = $response->json();
            if (empty($data)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No data received from API.',
                ]);
            }

            DB::beginTransaction();

            foreach ($data as $webinarWrapper) {
                if (empty($webinarWrapper['data'][0])) {
                    continue;
                }

                $decodeData = json_decode($webinarWrapper['data']);
                if (empty($decodeData) || !is_array($decodeData)) {
                    continue;
                }

                $entry = $decodeData[0];

                $presentDate = $entry->present_date ?? null;
                $empCode = $entry->emp_code ?? null;
                $subject = $entry->subject ?? '';
                $subjectKeyword = $entry->subject_keyword ?? '';
                $techCategory = $entry->technology_category ?? '';
                $participantsString = $entry->participated_emp_code ?? '';

                if (!$presentDate || !$empCode) {
                    continue;
                }

                $webinar = WebinarSync::updateOrCreate(
                    ['emp_code' => $empCode, 'present_date' => $presentDate],
                    [
                        'subject' => $subject,
                        'subject_keyword' => $subjectKeyword,
                        'technology_category' => $techCategory,
                        'participantlist' => $participantsString,
                        'updated_at' => now()
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Webinar data synced successfully.',
                'updated_at' => now()->toDateTimeString(),
            ]);
        } catch (\Illuminate\Http\Client\RequestException $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Request timeout or network error: ' . $e->getMessage(),
            ], 504);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Unexpected error: ' . $e->getMessage(),
            ], 500);
        }
    }


   
}