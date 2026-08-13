<?php

namespace App\Jobs\DataSync;

use App\Events\Backend\DataSync\UsersTableSyncStatus;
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
use Illuminate\Support\Str;
use Log;
use Throwable;

class UpdateUsersFromDigitalUserData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    public $timeout = 400;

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
  
        $digitalData = DB::table('digital_user_details')->where('active',1)->get();

        event(new UsersTableSyncStatus('Inserting records to users table'));

        DB::transaction(function() use($digitalData){

            /**
             * 
             * Disable all Users and enable only those users which exist in the data sent by digital nic.
             * 
             */

            DB::table('users')->whereNotIn('emp_code',[0001,0011,0110])->update(['active' => 0]);

            /**
             * 
             * Update Or Insert new user data
             * 
             * Tables: Users
             * 
             */

            foreach($digitalData as $data)
            {
                if(isset($data->email) && !empty($data->email)){
                    
                    User::updateOrCreate(['emp_code' => $data->empcode],
                    [
                        'uuid' => 1,
                        'first_name' => $data->emp_title,
                        'last_name' => $data->fullname,
                        'name_hindi' => $data->fullname_hindi,
                        'email' => $data->email,
                        'dob' => date("Y-m-d", strtotime($data->dob)),
                        'superannuation_date' => date("Y-m-d", strtotime($data->superannuation_date)),
                        'phone' => $data->ip_number,
                        'city' => Str::upper($data->state),
                        'city_hindi' => $data->state_hindi,
                        'avatar_type' => isset($data->photograph) ? "storage" : "gravatar",
                        'avatar_location' => isset($data->photograph) ? $data->photograph : Null,
                        'password' => '$2y$10$j.O0hYskMfkqBm.G9XEzmeomUExCAh7KWiTCH/8A5C.j3AdBVEarG',
                        'gender'=> $data->gender,
                        'active' => 1,
                        'confirmed' => 1,
                        'c_password' => 1,
                    ]);
                    
                }
            }

            /**
             * 
             * Set uuid for all users same as id dont ask me why
             * 
             */
            DB::table('users')->update(['uuid' => DB::raw('id')]);

        });

        $activeUsers = User::with('roles')
                            ->join('digital_user_details','users.emp_code','digital_user_details.empcode')
                            ->join('locations','locations.office_name','digital_user_details.place_of_posting')
                            ->join('designations','digital_user_details.designation','designations.designation')
                            ->select('users.*','digital_user_details.div_code','digital_user_details.dob','digital_user_details.superannuation_date','digital_user_details.place_of_posting','digital_user_details.officeaddress','locations.id as location_id','digital_user_details.hogempcode','digital_user_details.hodempcode','digital_user_details.reporting_off_code','designations.id as designation_id')->where('users.active',1)->get();

        event(new UsersTableSyncStatus('Inserting records to user_details, model_has_roles table'));

        /**
         * 
         * Update Or Insert new user data
         * 
         * Tables: Users, user_details, model_has_roles
         * 
         */
        $delhiOfficeLocations = [
            'East Delhi District  Geeta Colony',
            'Egovernment Procurement System (Apss And Gpss)',
            'New Delhi District   Jam Nagar',
            'North East Delhi District  Nand Nagari',
            'North West Delhi District  Khanjawala',
            'Shahdra District',
            'South Delhi District  Saket',
            'South East Delhi District',
            'South West Delhi District  Kapashera',
            'West Delhi District  Rampura',
            'Nicsi, New Delhi',
            'NCT Of Delhi',
            'Central Delhi District Tis Hazari',
            'NIC Cell for High Court of Delhi',
            'Contract Governance Group'
        ];

        DB::transaction(function() use($activeUsers,$delhiOfficeLocations){
        
        DB::table('users')->whereIn('id', $activeUsers->pluck('id'))->update(['active' =>1]);
            /**
             * 
             * Update Or Insert model_has_roles and user_details
             * 
             */

            foreach($activeUsers as $user)
            {
                /**
                 * Add new users with the role of student if no role is provided before
                 */
                if($user->roles->isEmpty()){  
                    $user->assignRole('student');
                }
                
                if($user->emp_code == '4144'){
                    $user->location_id = '4152';
                   }

                DB::table('user_details')->updateOrInsert(['user_id' => $user->id],
                [
                    'ministry_id' => 1,
                    'department_id' => 1,
                    'office_id' => $user->city == 'DELHI' && !in_array($user->place_of_posting,$delhiOfficeLocations) ? 3 : $user->location_id,
                    'designation_id' => $user->designation_id,
                    'hog_id' => $user->hogempcode,
                    'hod_id' => $user->hodempcode,
                    'reportingmanager_id' => $user->reporting_off_code,
                    'organisationaldept_id' => $user->div_code,
                    'organisationaldept_role' => $user->emp_code,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        });

        

        Cache::forever('user-update-date',Carbon::now());

        event(new UsersTableSyncStatus('completed_on:'.Carbon::now()));

        event(new UsersTableSyncStatus('Data succesfully inserted'));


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
        event(new UsersTableSyncStatus($exception->getMessage(),'admin'));
        Cache::forget('digital-data-sync-processing-status');
    }
  
}