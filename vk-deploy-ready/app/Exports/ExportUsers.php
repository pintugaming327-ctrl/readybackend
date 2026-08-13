<?php

namespace App\Exports;

use App\Models\Auth\User;
use App\Models\Userdetail;
use DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithMapping;
use Users;

class ExportUsers implements FromQuery
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return User::all();
    }

    public function query()
    {
        $users = User::query()->where('users.active', 1)
            ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"), 'users.id as id', 'users.email', 'users.emp_code as empcode')
            ->get();


        $usersold = DB::table('users')
            ->join('user_details', 'user_details.user_id', '=', 'users.id')
            ->join('users as us1', 'user_details.reportingmanager_id', '=', 'us1.emp_code')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('emp_user_function', 'user_details.organisationaldept_role', '=', 'emp_user_function.empcode')
            ->join('department_role', 'emp_user_function.function_as', '=', 'department_role.role_name')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
            ->where('users.active', 1)
            ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"), 'users.id as id', 'users.email', 'users.emp_code as empcode', 'us1.first_name as rmname', 'designations.designation as dname', 'department_role.role_name as rname', 'states.state as sname', 'organization_departments.department_name as divname')
            ->get();
        $users_data = array();
        $usersdata = array();
        foreach ($users as $key => $user) {

            $users_data['user_name'] = $user->first_name;
            $users_data['empcode'] = $user->empcode;


            $crtid = array();
            $departmentid  = Userdetail::where('user_id', $user->id)->pluck('id');
            // $departmentid =  $studentdetail->department_id;

            $attended_training  = DB::table("crttrainings")
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
                ->join('training_types', 'crttrainings.training_type', '=', 'training_types.id')
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
                ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
                ->join('users', 'attendances_history.user_id', '=', 'users.id')
                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('mode_of_training', 'crttrainings.mode_of_training', '=', 'mode_of_training.id')
                ->whereIn('crttrainings.department_id', $departmentid)
                ->where('crttrainings.status', 1)
                ->where('attendances_history.user_id', $user->id)
                ->select('crttrainings.id',  'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.title', 'venues.address AS venue', 'crttrainings.end_date', 'crttrainings.training_for', 'locations.parent_office_id', 'categories.name as trainingcategory', 'crttrainings.description as desc', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS employee_name"), 'users.emp_code as empcode', 'tracks.name as tname', 'training_types.title as crttype', 'mode_of_training.name as mode_of_training')
                ->orderBy('crttrainings.id', 'desc')
                // ->groupby('attendances.training_id', 'attendances_history.certificate')
                ->get();


            $trainingArr = array();

            $training = array_count_values(array_column($attended_training->toArray(), 'tname'));
            $cnt = 0;
            foreach ($attended_training as $key => $value) {
                $trArr = array();
                //$trArr['id'] = $value->id;
                $trArr['domain'] = $value->trainingcategory;
                $trArr['title'] = $value->title;
                //$trArr['venue'] = $value->venue;
                //$trArr['end_date'] = $value->end_date;
                //$trArr['desc'] = $value->desc;
                //$trArr['empcode'] = $value->empcode;
                //$trArr['employee_name'] = $value->employee_name;
                //$trArr['start_date'] = date("d-m-Y", strtotime($value->start_date));
                //$trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));
                //$trArr['tname'] = $value->tname;     

                $trArr['mode_of_training'] = $value->mode_of_training;
                $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . ' - ' . date("d-m-Y", strtotime($value->end_date));
                // $trArr['crttype'] = $value->crttype;


                // if ($value->training_for == "PAN India") {
                //     $trArr['training_for'] = "PAN India";
                // } elseif ($value->training_for == "Head Quarter") {
                //     $trArr['training_for'] = "Head Quarter";
                // } elseif ($value->training_for == "State") {
                //     $trArr['training_for'] = "State";
                // }

                // if ($value->parent_office_id == 0) {
                //     $trArr['parent_office_id'] = "Head Quarter";
                // } else {
                //     $trArr['parent_office_id'] = "State";
                // }
                $trainingArr[$cnt] = (object) $trArr;
                $cnt++;
            }
            $attended_training = collect($trainingArr);

            ///////////////completed course start////////////////////////////
            $completed_course = NULL;
            $completed_course = DB::table('certificates')
                ->join('courses', 'certificates.course_id', '=', 'courses.id')
                ->join('categories', 'courses.category_id', '=', 'categories.id')
                ->join('tracks', 'categories.track_id', '=', 'tracks.id')
                ->join('sub_categories', 'courses.sub_cat_id', '=', 'sub_categories.id')
                ->join('course_difficulty', 'courses.difficulty_id', '=', 'course_difficulty.id')
                ->select('categories.name as domain', 'sub_categories.name as sub_domain', 'courses.title as course_name', DB::raw('DATE_FORMAT(certificates.created_at, "%d-%b-%Y") as date_of_completed'))
                ->where('certificates.user_id', $user->id)
                ->where('certificates.status', 1)
                ->get();
            //$courses=array_count_values(array_column($completed_course->toArray(), 'tname'));
            $courses = $completed_course;


            $users_data['completedcourse'] = $completed_course;
            $users_data['elearning'] = $courses;

            $usersdata[] = $users_data;
        }
        $data['userdata'] = $usersdata;
        //    $data['completedcourse'] = $completed_course;
        //    $data['elearning']=$courses;
        return $data;
    }
}
