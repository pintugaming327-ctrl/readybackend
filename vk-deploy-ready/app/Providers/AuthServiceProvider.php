<?php

namespace App\Providers;

use App\Models\Auth\User;
use App\Models\Crttraining;
use App\Models\Certificate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/**
 * Class AuthServiceProvider.
 */
class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        Gate::define('user-is-hq-admin', function (User $user) {
            return $user->is_admin === 1 && DB::table('user_tracks')->where('state_id',44)->where('user_id',$user->id)->count();
        });

        Gate::define('is-user-can-view-certificate',function(User $user,Certificate $certificate){      
            return ($user->id == $certificate->user_id) ? true: false;  
      });
        Gate::define('user-can-update-training', function (User $user,Crttraining $training) {
            $trainingState = DB::table('user_tracks')->where('user_id',$training->created_by)->first();
            $isUserStateAdmin = DB::table('user_tracks')->where('state_id',$trainingState->state_id)->where('user_id',$user->id)->count();
            return $isUserStateAdmin;
        });
        Gate::define('user-is-track-admin', function (User $user) {
            $isUserStateAdmin = DB::table('user_tracks')->where('user_id',$user->id)->count();
            return $isUserStateAdmin;
        });
        Gate::define('user-is-particular-state-track-admin', function (User $user,array | Collection $states,array  | Collection $tracks) {
            if($user->isAdmin()) return true;
            $isUserStateAdmin = DB::table('user_tracks')->where('user_id',$user->id)->whereIn('state_id',$states)->whereIn('track_id',$tracks)->count();
            return $isUserStateAdmin;
        });

        GATE::define('is-user-can-update',function(User $user,Crttraining $training){
            if($user->is_admin==1) :  
            $userDetails=DB::table('user_details')->where('user_id',$user->id)->first();
            $location=DB::table('locations')->where('id',$userDetails->office_id)->first();
            $officeLocation = $location->parent_office_id;
            // dd($officeLocation,$training->training_for_id);
            if(($officeLocation  == 0 && $training->training_for_id == 3) || ($officeLocation  == 1 && $training->training_for_id == 1 ||($officeLocation  == 1 && $training->training_for_id == 2))){
                   
                return false;
                }
                
            return true;
            endif;
            return false;
            
        });
        Gate::define('is-user-can-sio', function (User $user) {
            if($user->isAdmin() || $user->is_admin==1) return true;
            
            $sioFunctionAsId = DB::table('emp_user_function')
                                 ->where('empcode', $user->emp_code)
                                 ->value('function_as_id');
            return $sioFunctionAsId === 6;
        });
        $this->registerPolicies();
    }
}
