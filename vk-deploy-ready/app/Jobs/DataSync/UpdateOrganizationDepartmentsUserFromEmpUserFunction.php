<?php

namespace App\Jobs\DataSync;

use App\Events\Backend\DataSync\OrgDepUserTableSyncStatus;
use App\Models\Auth\User;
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

class UpdateOrganizationDepartmentsUserFromEmpUserFunction implements ShouldQueue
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
        event(new OrgDepUserTableSyncStatus("Loading updated Emp User Function Data"));

        $userdata = User::with('allRoles')->get();
        
        event(new OrgDepUserTableSyncStatus("syncing organization_departments_user pivot"));

        DB::transaction(function() use($userdata){
            foreach($userdata as $key => $user)
            {
                $divisions = $user->allRoles->pluck('div_code');

                $user->divisions()->sync($divisions);

            }
        });

        event(new OrgDepUserTableSyncStatus("completed_on:".Carbon::now()));

        Cache::forever('organization-departments-user-data-update-date',Carbon::now());

        event(new OrgDepUserTableSyncStatus("Data succesfully inserted"));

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
        event(new OrgDepUserTableSyncStatus( $exception->getMessage() ));
        Cache::forget('digital-data-sync-processing-status');
    }
}
