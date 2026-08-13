<?php

namespace App\Console\Commands;

use App\Events\JobStatusGeneric;
use App\Jobs\DataSync\SyncApiDataWithDigitalUserData;
use App\Jobs\DataSync\SyncApiDataWithEmpUserFunction;
use App\Jobs\DataSync\UpdateDepartmentRoleFromEmpUserFunction;
use App\Jobs\DataSync\UpdateLocationsTableFromDigitalUserdata;
use App\Jobs\DataSync\UpdateOrganizationDepartmentsFromEmpUserFunction;
use App\Jobs\DataSync\UpdateOrganizationDepartmentsUserFromEmpUserFunction;
use App\Jobs\DataSync\UpdateUsersFromDigitalUserData;
use Bus;
use Cache;
use Illuminate\Console\Command;

class DataSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'datasync:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync Data from OAD (Napix)';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        Bus::batch([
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

        return Command::SUCCESS;
    }
}
