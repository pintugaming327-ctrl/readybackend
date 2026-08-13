<?php
namespace App\Services;
use App\Models\Auth\User as AuthUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\Auth\User;
use Workbench\App\Models\User as ModelsUser;
class UserLoginService
{
    /**
     * Log in a user by ID and set relevant session data.
     *
     * @param int $userId
     * @return void
     */
    public static function loginById(int $userId): void
    {
        $user = User::findOrFail($userId);
        Auth::login($user);
        $sessionId = Session::getId();
        Session::put('user_session', $sessionId);
        $user->update([
            'session_id' => $sessionId,
            'user_login' => 1,
        ]);
        $details = DB::table('users')
            ->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')
            ->leftJoin('emp_user_function', 'user_details.organisationaldept_role', '=', 'emp_user_function.empcode')
            ->leftJoin('department_role', 'emp_user_function.function_as', '=', 'department_role.role_name')
            ->leftJoin('locations', 'user_details.office_id', '=', 'locations.id')
            ->leftJoin('designations', 'designations.id', '=', 'user_details.designation_id')
            ->where('users.id', $userId)
            ->select([
                'user_details.reportingmanager_id',
                'user_details.hog_id',
                'designations.designation',
                'locations.office_name',
                'department_role.role_name',
                'user_details.department_id',
            ])
            ->first();
        $managerId   = $details->reportingmanager_id ?: $details->hog_id;
        $managerName = '';
        if ($managerId) {
            $manager = DB::table('users')
                ->where('emp_code', $managerId)
                ->select('first_name', 'last_name')
                ->first();
            if ($manager) {
                $managerName = trim($manager->first_name . ' ' . $manager->last_name);
            }
        }
        Session::put('department_id', $details->department_id);
        Session::put('desi',          $details->designation);
        Session::put('reporting',     $managerName);
        Session::put('oname',         $details->office_name);
        Session::put('rname',         $details->role_name);
    }
}
