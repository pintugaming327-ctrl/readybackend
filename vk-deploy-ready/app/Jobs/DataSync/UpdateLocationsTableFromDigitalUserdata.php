<?php

namespace App\Jobs\DataSync;

use App\Events\Backend\DataSync\LocationTableSyncStatus;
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

class UpdateLocationsTableFromDigitalUserdata implements ShouldQueue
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
        event(new LocationTableSyncStatus("fetching digital user details and coresponding state data from database"));
        $digitalDataLocations = DB::table('digital_user_details')->join('states','digital_user_details.state','states.state')->select('place_of_posting','states.id as state_id','states.state')->get()->keyBy('place_of_posting');

        event(new LocationTableSyncStatus("Inserting/Updating records to locations table"));

        DB::transaction(function() use($digitalDataLocations){
            foreach($digitalDataLocations as $key => $value)
            {
                DB::table('locations')->updateOrInsert(['office_name' => $value->place_of_posting],[
                    'ministry_id' => 1,
                    'department_id' => 1,
                    'parent_office_id' => 1,
                    'state_id' => $value->state_id,
                    'city_id' => 0,
                    'status' => 1,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        });

        event(new LocationTableSyncStatus("completed_on:".Carbon::now()));

        Cache::forever('location-data-update-date',Carbon::now());

        event(new LocationTableSyncStatus("Data succesfully inserted"));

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
        event(new LocationTableSyncStatus( $exception->getMessage() ));
        Cache::forget('digital-data-sync-processing-status');
    }
}
