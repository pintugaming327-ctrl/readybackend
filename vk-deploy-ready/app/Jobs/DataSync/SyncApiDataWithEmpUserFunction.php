<?php

namespace App\Jobs\DataSync;

use App\Events\Backend\DataSync\EmpUserfunctionSyncStatus;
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

class SyncApiDataWithEmpUserFunction implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    public $timeout = 300;
    protected $apiService;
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
        /**
         * 
         * starting this job after 3 second to prevent token mismatch from bharat api
         * 
         */
        sleep(3);

        $apiService->setBroadcastEvents([EmpUserfunctionSyncStatus::class]);

        $digitalData = $apiService->fetchData();

        event(new EmpUserfunctionSyncStatus('Inserting records to emp user function table'));

        DB::transaction(function () use ($digitalData) {
            foreach ($digitalData as $empData) {
                DB::table('emp_user_function')->where(['empcode' => $empData->emp_code])->delete();
                foreach($empData->function_as as $xmlDataSet){
                    foreach($xmlDataSet as $functionalRoles){
                        DB::table('emp_user_function')->updateOrInsert(['empcode' => $empData->emp_code,'function_post_unique_id' => $functionalRoles->function_post_unique_id],[
                            'email' => $empData->email_id,
                            'function_as_id' => $functionalRoles->function_as_id,
                            'function_as' => $functionalRoles->function_as,
                            'function_as_hindi' => $functionalRoles->function_as_hindi,
                            'reporting_officer' => $functionalRoles->rep_officer,
                            'div_name' => $functionalRoles->div_name,
                            'div_code' => $functionalRoles->div_code,
                            'state_name' => $functionalRoles->state_name,
                            'div_head' => !empty($functionalRoles->div_head) ? $functionalRoles->div_head : 0,
                            'hog' => !empty($functionalRoles->hog) ? $functionalRoles->hog : 0,
                            'div_type' => $functionalRoles->div_type,
                            'created_at' => Carbon::now(),
                        ]);
                    }
                }
            }
        });

        Cache::forever('emp-user-function-update-date',Carbon::now());

        event(new EmpUserfunctionSyncStatus("completed_on:".Carbon::now()));

        event(new EmpUserfunctionSyncStatus('Data succesfully inserted'));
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
        event(new EmpUserfunctionSyncStatus( $exception->getMessage() ));
        Cache::forget('digital-data-sync-processing-status');
    }
}
