<?php

namespace App\Jobs\DataSync;

use App\Events\Backend\DataSync\OrgDepTableSyncStatus;
use App\Models\OrganizationDepartments;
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

class UpdateOrganizationDepartmentsFromEmpUserFunction implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    public $timeout = 300;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {   
        event(new OrgDepTableSyncStatus("fetching unique divisions from database (emp_user_function table)"));

        $divisions = DB::table('emp_user_function')->select('div_name','div_code')->distinct()->get();
        
        event(new OrgDepTableSyncStatus("Inserting/Updating records to organization_departments table"));

        DB::transaction(function() use($divisions){
            foreach($divisions as $key => $value)
            {
                OrganizationDepartments::updateOrCreate(['digital_id' => $value->div_code],[
                    'department_name' => $value->div_name,
                    'id' => $value->div_code,
                    'department_id' => 1,
                    'status' => 1,
                ]);

            }
        });

        event(new OrgDepTableSyncStatus("completed_on:".Carbon::now()));

        Cache::forever('organization-departments-data-update-date',Carbon::now());

        event(new OrgDepTableSyncStatus("Data succesfully inserted"));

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
        event(new OrgDepTableSyncStatus( $exception->getMessage() ));
        Cache::forget('digital-data-sync-processing-status');
    }
}
