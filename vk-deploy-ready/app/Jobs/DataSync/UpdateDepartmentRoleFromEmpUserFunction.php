<?php

namespace App\Jobs\DataSync;

use App\Events\Backend\DataSync\DepartmentRoleSyncStatus;
use App\Models\DepartmentRole;
use App\Models\FunctionalRole;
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
use Illuminate\Support\Str;
use Log;
use Throwable;

class UpdateDepartmentRoleFromEmpUserFunction implements ShouldQueue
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
        event(new DepartmentRoleSyncStatus("fetching emp_user_function and coresponding function_as from database"));

        $departmentRole = DB::table('emp_user_function')->select('function_as','function_as_id')->distinct()->get();

        event(new DepartmentRoleSyncStatus("Inserting/Updating records to department_roles and functional role table"));

        DB::transaction(function() use($departmentRole){
            foreach($departmentRole as $key => $value)
            {
              DepartmentRole::updateOrCreate(['digital_id' => $value->function_as_id],[
                'department_id' => 1,
                'role_name' => $value->function_as
              ]);

              FunctionalRole::updateOrCreate(['function_id' => $value->function_as_id],[
                'status' => 0,
                'role_name' => $value->function_as
              ]);


            }
        });

        event(new DepartmentRoleSyncStatus("completed_on:".Carbon::now()));

        Cache::forever('department-role-data-update-date',Carbon::now());

        event(new DepartmentRoleSyncStatus("Data succesfully inserted"));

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
        event(new DepartmentRoleSyncStatus( $exception->getMessage() ));
        Cache::forget('digital-data-sync-processing-status');
    }
}