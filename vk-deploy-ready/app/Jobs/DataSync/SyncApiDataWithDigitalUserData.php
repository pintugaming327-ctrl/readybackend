<?php

namespace App\Jobs\DataSync;

use App\Events\Backend\DataSync\DigitalUserDataSyncStatus;
use App\Interfaces\DataSync\DataSyncInterface;
use Cache;
use Carbon\Carbon;
use DB;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Log;
use Throwable;

class SyncApiDataWithDigitalUserData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    public $timeout = 300;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    // public function __construct(protected DataSyncInterface $apiService){}

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(DataSyncInterface $apiService)
    {
        $apiService->setBroadcastEvents([DigitalUserDataSyncStatus::class]);
        $digitalData = $apiService->fetchData();
        event(new DigitalUserDataSyncStatus('Inserting records to digital user details table'));
        DB::transaction(function() use($digitalData){
            // All data is inactive, only latest are active
            DB::table('digital_user_details')->update(['active' => 0]);

            foreach($digitalData as $data)
            {
                if($data->emp_desig == 'Scientific/ Technical Assistant A' || $data->emp_desig == 'Scientific/Technical Assistant-A'){
                    $data->emp_desig = 'Scientific/Technical Assistant A';
                }

                DB::table('digital_user_details')->updateOrInsert(['empcode'=> $data->emp_code],[
                    'emp_title' => $data->emp_title,
                    'fullname' => $data->emp_name,
                    'fullname_hindi' => $data->emp_name_hindi,
                    'join_nic' => date("Y-m-d", strtotime($data->join_nic)),
                    'join_govt' => date("Y-m-d", strtotime($data->join_govt)),
                    'retire_date' => date("Y-m-d", strtotime($data->retire_date)),
                    'superannuation_date' => date("Y-m-d", strtotime($data->superannuation_date)),
                    'dob' => date("Y-m-d", strtotime($data->date_of_birth)),
                    'emp_status' => !empty($data->emp_status) ? $data->emp_status : 0,
                    'desg_code' => !empty($data->desg_code) ? $data->desg_code : 0,
                    'designation' => !empty($data->emp_desig) ? $data->emp_desig : null,
                    'designation_hindi' => $data->emp_desig_hindi,
                    'designation_from' => date("Y-m-d", strtotime($data->desg_from)),
                    'email' => $data->email_id,
                    'div_type' => !empty($data->div_type) ? $data->div_type : null ,
                    'div_code' => !empty($data->div_code) ? $data->div_code : null,
                    'place_of_posting' => $data->place_of_posting,
                    'place_of_posting_hindi' => $data->place_of_posting_hindi,
                    'posting_date' => date("Y-m-d", strtotime($data->posting_date)),
                    'state' => $data->state_posted,
                    'state_hindi' => $data->state_posted_hindi,
                    'hog_title' => $data->hog_title,
                    'hod_title' => $data->hod_title,
                    'hogname' => $data->hog_name,
                    'hodname' => $data->hod_name,
                    'hogempcode' => !empty($data->hog_code) ? $data->hog_code : 0,
                    'hodempcode' => !empty($data->hod_code) ? $data->hod_code : 0,
                    'hod_email' => $data->hod_email,
                    'hog_email' => $data->hog_email,
                    'reporting_off_title' => $data->reporting_off_title,
                    'reporting_off_name' => $data->reporting_off_name,
                    'reporting_off_code' => !empty($data->reporting_off_code) ? $data->reporting_off_code : 0,
                    'reporting_off_email' => $data->reporting_off_email,
                    'rep_state_posted' => $data->rep_state_posted,
                    'officeaddress' =>  str_replace("'","",$data->officeaddress),
                    'communiationaddress' => str_replace("'","",$data->communiationaddress),
                    'stdcode' => !empty($data->stdcode) ? $data->stdcode : 0,
                    'contactno' => !empty($data->contactno) ? $data->contactno : 0,
                    'contactno2' => !empty($data->contactno2) ? $data->contactno2 : 0,
                    'mobile' => !empty($data->mobile) ? $data->mobile : 0,
                    'mobile2'=> !empty($data->mobile2) ? $data->mobile2 : 0,
                    'ip_number'=> !empty($data->ip_number) ? $data->ip_number : 0,
                    'phy_handicap'=> !empty($data->phy_handicap) ? $data->phy_handicap : 'N',
                    'photograph'=> $data->photograph,
                    'gender'=> $data->sex,
                    'created' => Carbon::now(),
                    'active' => 1,
                ]);

            }
        });

        Cache::forever('digital-user-data-update-date',Carbon::now());

        event(new DigitalUserDataSyncStatus("completed_on:".Carbon::now()));

        event(new DigitalUserDataSyncStatus('Data succesfully inserted'));        
    }

    /**
     * Handle a job failure.
     *
     * @param  \Throwable  $exception
     * @return void
     */
    public function failed(Throwable $exception)
    {
        Log::error($exception->getMessage());
        event(new DigitalUserDataSyncStatus( $exception->getMessage() ));
        Cache::forget('digital-data-sync-processing-status');
    }
}
