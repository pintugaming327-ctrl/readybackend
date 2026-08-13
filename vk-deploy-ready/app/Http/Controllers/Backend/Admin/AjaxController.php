<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Auth\User;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseTimeline;
use App\Models\Media;
use App\Models\Ministry;
use App\Models\Departments; 
use App\Models\SubCategories;
use App\Models\CourseMinistry;
use App\Models\CourseDepartment;
use DB;
use function foo\func;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCoursesRequest;
use App\Http\Requests\Admin\UpdateCoursesRequest;
use App\Http\Controllers\Traits\FileUploadTrait;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Designations;
use Carbon\Carbon;


class AjaxController extends Controller
{
     //Added by sudhir 19/02/2020
    public function trackcategory($id)
    {
        $id=base64_decode($id);
        $trackChangeArr = array();
        $result = array();
        if(auth()->user()->isAdmin()){
        $category = DB::table("categories")
                    ->where("track_id",$id)
                    ->where("status","1")
                    ->select("name as name","id as ids")->get();
            
            foreach ($category as $ids => $value) {
                $result[$ids] = array(
                    'ids'  => base64_encode($value->ids),
                    'name' => $value->name,
                );
            }        
        }else{
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;

            $category = DB::table("categories")
                    ->where("track_id",$id)
                    ->where("status","1")
                    ->where("department_id",$deptId)
                    ->select("name as name","id as ids")->get();
            foreach ($category as $ids => $value) {
                $result[$ids] = array(
                    'ids'  => base64_encode($value->ids),
                    'name' => $value->name,
                );
            }
        }            
        $trackChangeArr['category'] = $result;
        return json_encode($trackChangeArr);
    }
    
    public function designationuser($id,$functionalid,$stateid,$divisionid)
    {
        
        $userChangeArr = array();
        
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->groupBy('user_details.user_id')->orderBy('users.first_name', 'asc');
            
            
                if($id!="0"){
                    $user = $users->where('user_details.designation_id',base64_decode($id))->get();
                }if($divisionid!="0"){
                    $user = $users->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
                }if($stateid!="0"){
                    $user = $users->join('locations', 'user_details.office_id', '=', 'locations.id')->where('locations.state_id',base64_decode($stateid))->get();
                }if($functionalid!="0"){
                    $user = $users->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
                }else{
                    $user = $users->get();
                }

            $alluser = array();
            foreach ($user as $ids => $value) {
                $alluser[$ids] = array(
                    'id'  => base64_encode($value->id),
                    'first_name' => $value->first_name,
                );
            }      
            $userChangeArr['user'] = $alluser;
        
        
        return json_encode($userChangeArr);
         
    }
    
    public function userdesignationuser($id,$functionalid,$stateid,$divisionid)
    {
        
        $userChangeArr = array();
        $userid = auth()->user()->id;
        $userss = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->groupBy('user_id')->get();
        if(count($userss) > 0){
           $departmentid = $userss[0]->department_id;
        }
        $hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->groupBy('user_id')->count();
        $hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->groupBy('user_id')->count();
        
        if($hog>0){
            $users = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
        }elseif($hod>0){
            $users = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
                
        }else{
            $users = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc')
                ;
        }
            
            
                if($id!="0"){
                    $user = $users->where('user_details.designation_id',base64_decode($id))->get();
                }if($divisionid!="0"){
                    $user = $users->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
                }if($stateid!="0"){
                    $user = $users->where('locations.state_id',base64_decode($stateid))->get();
                }if($functionalid!="0"){
                    $user = $users->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
                }else{
                    $user = $users->get();
                }
        
        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        } 

        $userChangeArr['user'] = $alluser;
        return json_encode($userChangeArr);
         
    }
    
    public function admindesignationuser($id,$functionalid,$stateid,$divisionid)
    {
        $userid = auth()->user()->id;
        
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)
                    ->select('office_id','designation_id','department_id')->groupBy('user_id')->get();
            if(count($user) > 0){
                $userofficeid = $user[0]->office_id;
             }
        }
        
        $userChangeArr = array();
        
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id')->where('user_details.office_id', $userofficeid)->groupBy('user_details.user_id')->orderBy('users.first_name', 'asc');
                if($id!="0"){
                    $user = $users->where('user_details.designation_id',base64_decode($id))->get();
                }if($divisionid!="0"){
                    $user = $users->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
                }if($stateid!="0"){
                    $user = $users->where('locations.state_id',base64_decode($stateid))->get();
                }if($functionalid!="0"){
                    $user = $users->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
                }else{
                    $user = $users->get();
                }
        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        } 

        $userChangeArr['user'] = $alluser;
        return json_encode($userChangeArr);
         
    }
    
    public function stateuser($id,$functionalid,$divisionid,$designationid)
    {
        $userChangeArr = array();
        $divisionida=array();
        $functionalida=array();
        $designationida=array();
        if($id=="0" && $functionalid!="0" && $divisionid!="" && $designationid!="0"){
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $functionalida[]=$u->organisationaldept_role;
                    $designationida[]=$u->designation_id;
                }
        $nicfunctionalrole=DB::table("department_role")->wherein('id',$functionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
            $userChangeArr['user'] = $user;
            $userChangeArr['nicfunctionalrole'] = $nicfunctionalrole;
            $userChangeArr['nicdivision'] = $nicdivision;
            $userChangeArr['nicdesignation'] = $nicdesignation;
        }else{
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id');
               if($id!="0"){
                    $user = $users->where('locations.state_id',base64_decode($id))->get();
                }if($divisionid!="0"){
                    $user = $users->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
                }if($functionalid!="0"){
                    $user = $users->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
                }if($designationid!="0"){
                    $user = $users->where('user_details.designation_id',base64_decode($designationid))->get();
                }else{
                    $user = $users->get();
                }
            
                foreach($user as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $functionalida[]=$u->organisationaldept_role;
                    $designationida[]=$u->designation_id;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$functionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
            
        }


        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $allfunctionalrole = array();
        foreach ($nicfunctionalrole as $ids => $value) {
            $allfunctionalrole[$ids] = array(
                'id'  => base64_encode($value->id),
                'role_name' => $value->role_name,
            );
        } 

        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'id'  => base64_encode($value->id),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }
        
        $userChangeArr['user'] = $alluser;
        $userChangeArr['nicfunctionalrole'] = $allfunctionalrole;
        $userChangeArr['nicdivision'] = $alldivision;
        $userChangeArr['nicdesignation'] = $alldesignation;
        return json_encode($userChangeArr);
         
    }
    
    public function userstateuser($id,$functionalid,$divisionid,$designationid)
    {
        
        $userChangeArr = array();
        $divisionida=array();
        $functionalida=array();
        $designationida=array();
        $userid = auth()->user()->id;
        $userss = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->groupBy('user_id')->get();
        if(count($userss) > 0){
           $departmentid = $userss[0]->department_id;
        }
        $hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->groupBy('user_id')->count();
        $hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->groupBy('user_id')->count();
        
        if($id=="0" && $functionalid!="0" && $divisionid!="" && $designationid!="0"){
            if($hog>0){
            $users = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc')
                ;
            }elseif($hod>0){
            $users = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc')
                ;
            }else{
            $users = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc')
                ;
        }
            
            foreach($users as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $functionalida[]=$u->organisationaldept_role;
                    $designationida[]=$u->designation_id;
                }
        $nicfunctionalrole=DB::table("department_role")->wherein('id',$functionalida)->where('status','1')->select('role_name', 'id')->get();
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
            $userChangeArr['user'] = $user;
            $userChangeArr['nicfunctionalrole'] = $nicfunctionalrole;
            $userChangeArr['nicdivision'] = $nicdivision;
            $userChangeArr['nicdesignation'] = $nicdesignation;
        }else{
            if($hog>0){
            $users = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc')
                ;
            }elseif($hod>0){
            $users = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc')
                ;
            }else{
            $users = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc')
                ;
        }   
        
               if($id!="0"){
                    $user = $users->where('locations.state_id',base64_decode($id))->get();
                }if($divisionid!="0"){
                    $user = $users->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
                }if($functionalid!="0"){
                    $user = $users->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
                }if($designationid!="0"){
                    $user = $users->where('user_details.designation_id',base64_decode($designationid))->get();
                }else{
                    $user = $users->get();
                }
            
                foreach($user as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $functionalida[]=$u->organisationaldept_role;
                    $designationida[]=$u->designation_id;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$functionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
            
        }


        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $allfunctionalrole = array();
        foreach ($nicfunctionalrole as $ids => $value) {
            $allfunctionalrole[$ids] = array(
                'id'  => base64_encode($value->id),
                'role_name' => $value->role_name,
            );
        } 

        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'id'  => base64_encode($value->id),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }

        $userChangeArr['user'] = $alluser;
        $userChangeArr['nicfunctionalrole'] = $allfunctionalrole;
        $userChangeArr['nicdivision'] = $alldivision;
        $userChangeArr['nicdesignation'] = $alldesignation;
        return json_encode($userChangeArr);
         
    }
    
    public function adminstateuser($id,$functionalid,$divisionid,$designationid)
    {
        
        $userChangeArr = array();
        $divisionida=array();
        $functionalida=array();
        $designationida=array();
        $userid = auth()->user()->id;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)
                    ->select('office_id','designation_id','department_id')->get();
            if(count($user) > 0){
                $userofficeid = $user[0]->office_id;
             }
        }
        
        if($id=="0" && $functionalid!="0" && $divisionid!="" && $designationid!="0"){
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')
                ->where('user_details.office_id', $userofficeid)->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $functionalida[]=$u->organisationaldept_role;
                    $designationida[]=$u->designation_id;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$functionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
            $userChangeArr['user'] = $user;
            $userChangeArr['nicfunctionalrole'] = $nicfunctionalrole;
            $userChangeArr['nicdivision'] = $nicdivision;
            $userChangeArr['nicdesignation'] = $nicdesignation;
        }else{
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('user_details.office_id', $userofficeid)->groupBy('user_details.user_id');
               if($id!="0"){
                    $user = $users->where('locations.state_id',base64_decode($id))->get();
                }if($divisionid!="0"){
                    $user = $users->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
                }if($functionalid!="0"){
                    $user = $users->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
                }if($designationid!="0"){
                    $user = $users->where('user_details.designation_id',base64_decode($designationid))->get();
                }else{
                    $user = $users->get();
                }
            
                foreach($user as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $functionalida[]=$u->organisationaldept_role;
                    $designationida[]=$u->designation_id;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$functionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
            
        }


        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $allfunctionalrole = array();
        foreach ($nicfunctionalrole as $ids => $value) {
            $allfunctionalrole[$ids] = array(
                'id'  => base64_encode($value->id),
                'role_name' => $value->role_name,
            );
        } 

        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'id'  => base64_encode($value->id),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }

        $userChangeArr['user'] = $alluser;
        $userChangeArr['nicfunctionalrole'] = $allfunctionalrole;
        $userChangeArr['nicdivision'] = $alldivision;
        $userChangeArr['nicdesignation'] = $alldesignation;
        return json_encode($userChangeArr);
         
    }
    
    public function onloadStateUser($id,$functionalid,$divisionid,$designationid,$userid)
    {
        $userChangeArr = array();
        $sdivisionida=array();
        $sfunctionalida=array();
        $sdesignationida=array();
        $users="";
        if($id!="0" && $functionalid=="0" && $divisionid=="0" && $designationid=="0"){
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->where('locations.state_id',base64_decode($id))->get();
        }elseif($id!="0" && $functionalid!="0" && $divisionid=="0" && $designationid=="0"){
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            
    $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.state_id',base64_decode($id))->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            
            
        }elseif($id!="0" && $functionalid!="0" && $divisionid!="0" && $designationid=="0"){
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.state_id',base64_decode($id))->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('user_details.organisationaldept_role',base64_decode($functionalid))->groupBy('user_details.user_id')->get();
            
            foreach($duser as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                }
                $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            
        }elseif($id!="0" && $functionalid!="0" && $divisionid!="0" && $designationid!="0"){
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',base64_decode($designationid))->get();
            
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.state_id',base64_decode($id))->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('user_details.organisationaldept_role',base64_decode($functionalid))->groupBy('user_details.user_id')->get();
            
            foreach($duser as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                }
                $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            
            $dduser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->groupBy('user_details.user_id')->get();
            
            foreach($dduser as $u){
                    $sdesignationida[]=$u->designation_id;
                }
                $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        
        }elseif($id!="0" && $divisionid!="0" && $functionalid=="0" && $designationid=="0"){
        $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.state_id',base64_decode($id))->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->get();
            
            foreach($duser as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                }
                $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            
            $dduser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('user_details.organisationaldept_id',base64_decode($divisionid))->groupBy('user_details.user_id')->get();
            
            foreach($dduser as $u){
                    $sdesignationida[]=$u->designation_id;
                }
                $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
            
        }elseif($id!="0" && $divisionid!="0" && $designationid!="0" && $functionalid=="0" ){
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',base64_decode($designationid))->get();
            
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.state_id',base64_decode($id))->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->get();
            
            foreach($duser as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                }
                $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            
            $dduser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('user_details.organisationaldept_id',base64_decode($divisionid))->groupBy('user_details.user_id')->get();
            
            foreach($dduser as $u){
                    $sdesignationida[]=$u->designation_id;
                }
                $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
            
            }elseif($id!="0" && $designationid!="0" && $functionalid=="0" && $divisionid=="0"){
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->where('locations.state_id',base64_decode($id))->where('user_details.designation_id',base64_decode($designationid))->get();
        }elseif($functionalid!="0" && $id=="0" && $divisionid=="0" && $designationid=="0"){
        
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            
    $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
        
        
        }elseif($functionalid!="0" && $divisionid!="0" && $id=="0" && $designationid=="0"){
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            
        $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $duser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('user_details.organisationaldept_role',base64_decode($functionalid))->groupBy('user_details.user_id')->get();
            
            foreach($duser as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                }
                $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();

        }elseif($functionalid!="0" && $divisionid!="0" && $designationid!="0" && $id=="0"){
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',base64_decode($designationid))->get();
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('users.id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $duser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('user_details.organisationaldept_role',base64_decode($functionalid))->groupBy('user_details.user_id')->get();
            
            foreach($duser as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                }
                $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            
        $dduser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->groupBy('user_details.user_id')->get();
            
            foreach($dduser as $u){
                    $sdesignationida[]=$u->designation_id;
                }
                $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
            
        }elseif($functionalid!="0" && $designationid!="0" && $id=="0" && $divisionid=="0"){
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.designation_id',base64_decode($designationid))->get();
        }elseif($divisionid!="0" && $id=="0" && $functionalid=="0" && $designationid=="0"){
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->get();
                foreach($user as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
        $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            
            
        }elseif($divisionid!="0" && $designationid!="0" && $id=="0" && $functionalid=="0" ){
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',base64_decode($designationid))->get();
            
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->get();
                foreach($user as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $fuser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('user_details.organisationaldept_id',base64_decode($divisionid))->groupBy('user_details.user_id')->get();
                foreach($fuser as $u){
                    $sdesignationida[]=$u->designation_id;
                }
                
        $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
        }else{
            
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->where('user_details.designation_id',base64_decode($designationid))->get();
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                    $sfunctionalida[]=$u->organisationaldept_role;
                    $sdesignationida[]=$u->designation_id;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        }
    
        
                
                    
               
                foreach($users as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                    $sfunctionalida[]=$u->organisationaldept_role;
                    $sdesignationida[]=$u->designation_id;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();

        $alluser = array();
        foreach ($users as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $allfunctionalrole = array();
        foreach ($nicfunctionalrole as $ids => $value) {
            $allfunctionalrole[$ids] = array(
                'id'  => base64_encode($value->id),
                'role_name' => $value->role_name,
            );
        } 

        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'id'  => base64_encode($value->id),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }
            $userChangeArr['user'] = $alluser;
            $userChangeArr['nicfunctionalrole'] = $allfunctionalrole;
            $userChangeArr['nicdivision'] = $alldivision;
            $userChangeArr['nicdesignation'] = $alldesignation;
                
        
        return json_encode($userChangeArr);
         
    }
    
    public function functionalroleuser($id,$divisionid,$stateid,$designationid)
    {
        $userChangeArr = array();
        $divisionida=array();
        $designationida=array();
        if($id=="0" && $divisionid!="0" && $stateid!="" && $designationid!="0"){
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $functionalida[]=$u->organisationaldept_role;
                    $designationida[]=$u->designation_id;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$functionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();


        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $allfunctionalrole = array();
        foreach ($nicfunctionalrole as $ids => $value) {
            $allfunctionalrole[$ids] = array(
                'id'  => base64_encode($value->id),
                'role_name' => $value->role_name,
            );
        } 

        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'id'  => base64_encode($value->id),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }
            $userChangeArr['user'] = $alluser;
            $userChangeArr['nicfunctionalrole'] = $allfunctionalrole;
            $userChangeArr['nicdivision'] = $alldivision;
            $userChangeArr['nicdesignation'] = $alldesignation;
        }else{
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_id')->groupBy('user_details.user_id')->orderBy('users.first_name', 'asc');
               if($id!="0"){
                    $user = $users->where('user_details.organisationaldept_role',base64_decode($id))->get();
                }if($divisionid!="0"){
                    $user = $users->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
                }if($stateid!="0"){
                    $user = $users->join('locations', 'user_details.office_id', '=', 'locations.id')->where('locations.state_id',base64_decode($stateid))->get();
                }if($designationid!="0"){
                    $user = $users->where('user_details.designation_id',base64_decode($designationid))->get();
                }else{
                    $user = $users->get();
                }
                foreach($user as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $designationida[]=$u->designation_id;
                }
            $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id as divid')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id as did')->get();
        
        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'divid'  => base64_encode($value->divid),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'did'  => base64_encode($value->did),
                'designation' => $value->designation,
            );
        }

        $userChangeArr['users'] = $alluser;
        $userChangeArr['nicdivision'] = $alldivision;
        $userChangeArr['nicdesignation'] = $alldesignation;
        
        
        }
        
        return json_encode($userChangeArr);
         
    }
    
    public function userfunctionalroleuser($id,$divisionid,$stateid,$designationid)
    {
        $userChangeArr = array();
        $divisionida=array();
        $designationida=array();
        $userid = auth()->user()->id;
        $nicuser = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->groupBy('user_id')->get();
        if(count($nicuser) > 0){
           $departmentid = $nicuser[0]->department_id;
        }
        
        $hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->groupBy('user_id')->count();
        $hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->groupBy('user_id')->count();
        
        if($id=="0" && $divisionid!="0" && $stateid!="" && $designationid!="0"){
            if($hog>0){
            $nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc')->get();
        }elseif($hod>0){
            $nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
        }else{
            
            $nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
        }
            
            foreach($nicuser as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $functionalida[]=$u->organisationaldept_role;
                    $designationida[]=$u->designation_id;
                }
        $nicfunctionalrole=DB::table("department_role")->wherein('id',$functionalida)->where('status','1')->select('role_name', 'id')->get();
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();


        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $allfunctionalrole = array();
        foreach ($nicfunctionalrole as $ids => $value) {
            $allfunctionalrole[$ids] = array(
                'id'  => base64_encode($value->id),
                'role_name' => $value->role_name,
            );
        } 

        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'id'  => base64_encode($value->id),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }

            $userChangeArr['user'] = $alluser;
            $userChangeArr['nicfunctionalrole'] = $allfunctionalrole;
            $userChangeArr['nicdivision'] = $alldivision;
            $userChangeArr['nicdesignation'] = $alldesignation;
        }else{
            if($hog>0){
            $nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc')
                ;
        }elseif($hod>0){
            $nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc')
                ;
        }else{
            
            $nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc')
                ;
        }
            
               if($id!="0"){
                    $user = $nicuser->where('user_details.organisationaldept_role',base64_decode($id))->get();
                }if($divisionid!="0"){
                    $user = $nicuser->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
                }if($stateid!="0"){
                    $user = $nicuser->where('locations.state_id',base64_decode($stateid))->get();
                }if($designationid!="0"){
                    $user = $nicuser->where('user_details.designation_id',base64_decode($designationid))->get();
                }else{
                    $user = $nicuser->get();
                }
                foreach($user as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $designationida[]=$u->designation_id;
                }
            $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id as divid')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id as did')->get();

        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'id'  => base64_encode($value->id),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }
        
        $userChangeArr['users'] = $alluser;
        $userChangeArr['nicdivision'] = $alldivision;
        $userChangeArr['nicdesignation'] = $alldesignation;
        
        
        }
        
        return json_encode($userChangeArr);
         
    }
    
    public function adminfunctionalroleuser($id,$divisionid,$stateid,$designationid)
    {
        
        $userChangeArr = array();
        $divisionida=array();
        $designationida=array();
        $userid = auth()->user()->id;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)
                    ->select('office_id','designation_id','department_id')->get();
            if(count($user) > 0){
                $userofficeid = $user[0]->office_id;
             }
        }
        
        if($id=="0" && $divisionid!="0" && $stateid!="" && $designationid!="0"){
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')
                ->where('user_details.office_id', $userofficeid)->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $functionalida[]=$u->organisationaldept_role;
                    $designationida[]=$u->designation_id;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$functionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
            $userChangeArr['user'] = $user;
            $userChangeArr['nicfunctionalrole'] = $nicfunctionalrole;
            $userChangeArr['nicdivision'] = $nicdivision;
            $userChangeArr['nicdesignation'] = $nicdesignation;
        }else{
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('user_details.office_id', $userofficeid)->groupBy('user_details.user_id');
               if($id!="0"){
                    $user = $users->where('user_details.organisationaldept_role',base64_decode($id))->get();
                }if($divisionid!="0"){
                    $user = $users->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
                }if($stateid!="0"){
                    $user = $users->where('locations.state_id',base64_decode($stateid))->get();
                }if($designationid!="0"){
                    $user = $users->where('user_details.designation_id',base64_decode($designationid))->get();
                }else{
                    $user = $users->get();
                }
                foreach($user as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $designationida[]=$u->designation_id;
                }
            $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id as divid')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id as did')->get();

        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'divid'  => base64_encode($value->divid),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'did'  => base64_encode($value->did),
                'designation' => $value->designation,
            );
        }
        
        $userChangeArr['users'] = $alluser;
        $userChangeArr['nicdivision'] = $alldivision;
        $userChangeArr['nicdesignation'] = $alldesignation;
        
        
        }
        
        return json_encode($userChangeArr);
         
    }
    
    public function divisionuser($id,$functionalid,$stateid,$designationid)
    {
        $userChangeArr = array();
        $designationida=array();
        if($id=="0" && $functionalid!="0" && $stateid!="" && $designationid!="0"){
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $functionalida[]=$u->organisationaldept_role;
                    $designationida[]=$u->designation_id;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$functionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
            $userChangeArr['user'] = $user;
            $userChangeArr['nicfunctionalrole'] = $nicfunctionalrole;
            $userChangeArr['nicdivision'] = $nicdivision;
            $userChangeArr['nicdesignation'] = $nicdesignation;
        }else{
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id')->groupBy('user_details.user_id')->orderBy('users.first_name', 'asc');
                if($id!="0"){
                    $user = $users->where('user_details.organisationaldept_id',base64_decode($id))->get();
                }if($functionalid!="0"){
                    $user = $users->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
                }if($stateid!="0"){
                    $user = $users->join('locations', 'user_details.office_id', '=', 'locations.id')->where('locations.state_id',base64_decode($stateid))->get();
                }if($designationid!="0"){
                    $user = $users->where('user_details.designation_id',base64_decode($designationid))->get();
                }else{
                    $user = $users->get();
                }
            
                
                foreach($user as $u){
                    $designationida[]=$u->designation_id;
                }
                
            $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id as id')->get();

        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }
        $userChangeArr['user'] = $alluser;
        $userChangeArr['nicdesignation'] = $alldesignation;
        }
        
        return json_encode($userChangeArr);
         
    }
    
    public function userdivisionuser($id,$functionalid,$stateid,$designationid)
    {
        $userChangeArr = array();
        $designationida=array();
        $userid = auth()->user()->id;
        $userss = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->groupBy('user_id')->get();
        if(count($userss) > 0){
           $departmentid = $userss[0]->department_id;
        }
        $hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->groupBy('user_id')->count();
        $hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->groupBy('user_id')->count();
        
        if($id=="0" && $functionalid!="0" && $stateid!="" && $designationid!="0"){
        if($hog>0){
            $users = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc')->get();
        }elseif($hod>0){
            $users = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
        }else{
            $users = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
        }
            
            
            
            foreach($users as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $functionalida[]=$u->organisationaldept_role;
                    $designationida[]=$u->designation_id;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$functionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
            $userChangeArr['user'] = $user;
            $userChangeArr['nicfunctionalrole'] = $nicfunctionalrole;
            $userChangeArr['nicdivision'] = $nicdivision;
            $userChangeArr['nicdesignation'] = $nicdesignation;
        }else{
                    if($hog>0){
            $users = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc')
                ;
        }elseif($hod>0){
            $users = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc')
                ;
        }else{
            $users = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc')
                ;
        }   
                if($id!="0"){
                    $user = $users->where('user_details.organisationaldept_id',base64_decode($id))->get();
                }if($functionalid!="0"){
                    $user = $users->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
                }if($stateid!="0"){
                    $user = $users->where('locations.state_id',base64_decode($stateid))->get();
                }if($designationid!="0"){
                    $user = $users->where('user_details.designation_id',base64_decode($designationid))->get();
                }else{
                    $user = $users->get();
                }
            
                
                foreach($user as $u){
                    $designationida[]=$u->designation_id;
                }
                
            $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id as id')->get();

            $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }
        $userChangeArr['user'] = $alluser;
        $userChangeArr['nicdesignation'] = $alldesignation;
        
        }
        
        return json_encode($userChangeArr);
         
    }
    
    public function admindivisionuser($id,$functionalid,$stateid,$designationid)
    {
        $userChangeArr = array();
        $designationida=array();
        $userid = auth()->user()->id;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)
                    ->select('office_id','designation_id','department_id')->get();
            if(count($user) > 0){
                $userofficeid = $user[0]->office_id;
             }
        }
        
        if($id=="0" && $functionalid!="0" && $stateid!="" && $designationid!="0"){
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')
                ->where('user_details.office_id', $userofficeid)->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $functionalida[]=$u->organisationaldept_role;
                    $designationida[]=$u->designation_id;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$functionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
            $userChangeArr['user'] = $user;
            $userChangeArr['nicfunctionalrole'] = $nicfunctionalrole;
            $userChangeArr['nicdivision'] = $nicdivision;
            $userChangeArr['nicdesignation'] = $nicdesignation;
        }else{
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('user_details.office_id', $userofficeid)->groupBy('user_details.user_id');
                if($id!="0"){
                    $user = $users->where('user_details.organisationaldept_id',base64_decode($id))->get();
                }if($functionalid!="0"){
                    $user = $users->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
                }if($stateid!="0"){
                    $user = $users->where('locations.state_id',base64_decode($stateid))->get();
                }if($designationid!="0"){
                    $user = $users->where('user_details.designation_id',base64_decode($designationid))->get();
                }else{
                    $user = $users->get();
                }
            
                
                foreach($user as $u){
                    $designationida[]=$u->designation_id;
                }
                
            $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id as id')->get();

        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  
        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }

        $userChangeArr['user'] = $alluser;
        $userChangeArr['nicdesignation'] = $alldesignation;
        }
        
        return json_encode($userChangeArr);
         
    }
    
    //State Filter 
    public function sdesignationuser($id,$functionalid,$stateid,$divisionid)
    {
        $userChangeArr = array();
        
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->orderBy('users.first_name', 'asc');
                if($id!="0"){
                    $user = $users->where('user_details.designation_id',base64_decode($id))->get();
                }if($divisionid!="0"){
                    $user = $users->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
                }if($stateid!="0"){
                    $user = $users->where('locations.state_id',base64_decode($stateid))->get();
                }if($functionalid!="0"){
                    $user = $users->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
                }else{
                    $user = $users->get();
                }
        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        
        $userChangeArr['user'] = $alluser;
        return json_encode($userChangeArr);
         
    }
    
    public function sstateuser($id,$functionalid,$divisionid,$designationid)
    {
        $userChangeArr = array();
        $divisionida=array();
        $functionalida=array();
        $designationida=array();
        if($id=="0" && $functionalid!="0" && $divisionid!="" && $designationid!="0"){
			
			
			
         
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
			 ->join('emp_user_function', 'emp_user_function.empcode', '=', 'users.emp_code')
                ->join('locations', 'locations.id', '=', 'user_details.office_id')->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','emp_user_function.function_as_id','emp_user_function.div_code')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $divisionida[]=$u->div_code;
                    $functionlroleid[]=$u->function_as_id;
                    $designationida[]=$u->designation_id;
                }
		                     
        $nicfunctionalrole=DB::table("functional_role")->wherein('function_id',$functionlroleid)->select('role_name', 'function_id as id')
        ->groupby('function_id')->orderBy('role_name','asc')->get();
			
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
            $userChangeArr['user'] = $user;
            $userChangeArr['nicfunctionalrole'] = $nicfunctionalrole;
            $userChangeArr['nicdivision'] = $nicdivision;
            $userChangeArr['nicdesignation'] = $nicdesignation;
        }else{
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
			 ->join('emp_user_function', 'emp_user_function.empcode', '=', 'users.emp_code')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','emp_user_function.function_as_id','emp_user_function.div_code')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id');
               if($id!="0"){
                    $user = $users->where('locations.state_id',base64_decode($id))->get();
                }if($divisionid!="0"){
                    $user = $users->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
                }if($functionalid!="0"){
                    $user = $users->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
                }if($designationid!="0"){
                    $user = $users->where('user_details.designation_id',base64_decode($designationid))->get();
                }else{
                    $user = $users->get();
                }
            
                foreach($user as $u){
                    $divisionida[]=$u->div_code;
                    $functionlroleid[]=$u->function_as_id;
                    $designationida[]=$u->designation_id;
                }
		                     
        $nicfunctionalrole=DB::table("functional_role")->wherein('function_id',$functionlroleid)->select('role_name', 'function_id as id')
        ->groupby('function_id')->orderBy('role_name','asc')->get();
			
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
            
        }

        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $allfunctionalrole = array();
        foreach ($nicfunctionalrole as $ids => $value) {
            $allfunctionalrole[$ids] = array(
                'id'  => base64_encode($value->id),
                'role_name' => $value->role_name,
            );
        } 

        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'id'  => base64_encode($value->id),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }

        $userChangeArr['user'] = $alluser;
        $userChangeArr['nicfunctionalrole'] = $allfunctionalrole;
        $userChangeArr['nicdivision'] = $alldivision;
        $userChangeArr['nicdesignation'] = $alldesignation;
        return json_encode($userChangeArr);
         
    }
    
    public function sonloadStateUser($id,$functionalid,$divisionid,$designationid,$userid)
    {
        $userChangeArr = array();
        $sdivisionida=array();
        $sfunctionalida=array();
        $sdesignationida=array();
        $users="";
        if($id!="0" && $functionalid=="0" && $divisionid=="0" && $designationid=="0"){
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->where('locations.state_id',base64_decode($id))->get();
        }elseif($id!="0" && $functionalid!="0" && $divisionid=="0" && $designationid=="0"){
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            
    $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->where('locations.state_id',base64_decode($id))->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            
            
        }elseif($id!="0" && $functionalid!="0" && $divisionid!="0" && $designationid=="0"){
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->where('locations.state_id',base64_decode($id))->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->where('user_details.organisationaldept_role',base64_decode($functionalid))->groupBy('user_details.user_id')->get();
            
            foreach($duser as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                }
                $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            
        }elseif($id!="0" && $functionalid!="0" && $divisionid!="0" && $designationid!="0"){
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',base64_decode($designationid))->get();
            
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->where('locations.state_id',base64_decode($id))->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->where('user_details.organisationaldept_role',base64_decode($functionalid))->groupBy('user_details.user_id')->get();
            
            foreach($duser as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                }
                $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            
            $dduser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->groupBy('user_details.user_id')->get();
            
            foreach($dduser as $u){
                    $sdesignationida[]=$u->designation_id;
                }
                $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        
        }elseif($id!="0" && $divisionid!="0" && $functionalid=="0" && $designationid=="0"){
        $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->where('locations.state_id',base64_decode($id))->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->get();
            
            foreach($duser as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                }
                $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            
            $dduser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->where('user_details.organisationaldept_id',base64_decode($divisionid))->groupBy('user_details.user_id')->get();
            
            foreach($dduser as $u){
                    $sdesignationida[]=$u->designation_id;
                }
                $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
            
        }elseif($id!="0" && $divisionid!="0" && $designationid!="0" && $functionalid=="0" ){
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',base64_decode($designationid))->get();
            
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->where('locations.state_id',base64_decode($id))->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->get();
            
            foreach($duser as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                }
                $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            
            $dduser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->where('user_details.organisationaldept_id',base64_decode($divisionid))->groupBy('user_details.user_id')->get();
            
            foreach($dduser as $u){
                    $sdesignationida[]=$u->designation_id;
                }
                $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
            
            }elseif($id!="0" && $designationid!="0" && $functionalid=="0" && $divisionid=="0"){
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->where('locations.state_id',base64_decode($id))->where('user_details.designation_id',base64_decode($designationid))->get();
        }elseif($functionalid!="0" && $id=="0" && $divisionid=="0" && $designationid=="0"){
        
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            
    $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
        
        
        }elseif($functionalid!="0" && $divisionid!="0" && $id=="0" && $designationid=="0"){
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            
        $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $duser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->where('user_details.organisationaldept_role',base64_decode($functionalid))->groupBy('user_details.user_id')->get();
            
            foreach($duser as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                }
                $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();

        }elseif($functionalid!="0" && $divisionid!="0" && $designationid!="0" && $id=="0"){
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',base64_decode($designationid))->get();
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $duser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->where('user_details.organisationaldept_role',base64_decode($functionalid))->groupBy('user_details.user_id')->get();
            
            foreach($duser as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                }
                $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            
        $dduser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->groupBy('user_details.user_id')->get();
            
            foreach($dduser as $u){
                    $sdesignationida[]=$u->designation_id;
                }
                $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
            
        }elseif($functionalid!="0" && $designationid!="0" && $id=="0" && $divisionid=="0"){
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.designation_id',base64_decode($designationid))->get();
        }elseif($divisionid!="0" && $id=="0" && $functionalid=="0" && $designationid=="0"){
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->get();
                foreach($user as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
        $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            
            
        }elseif($divisionid!="0" && $designationid!="0" && $id=="0" && $functionalid=="0" ){
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',base64_decode($designationid))->get();
            
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->get();
                foreach($user as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                    $sfunctionalida[]=$u->organisationaldept_role;
                }
            $fuser= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->where('user_details.organisationaldept_id',base64_decode($divisionid))->groupBy('user_details.user_id')->get();
                foreach($fuser as $u){
                    $sdesignationida[]=$u->designation_id;
                }
                
        $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
        }else{
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->where('user_details.designation_id',base64_decode($designationid))->get();
            
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                    $sfunctionalida[]=$u->organisationaldept_role;
                    $sdesignationida[]=$u->designation_id;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        }
    
        
                
                    
               
                foreach($users as $u){
                    $sdivisionida[]=$u->organisationaldept_id;
                    $sfunctionalida[]=$u->organisationaldept_role;
                    $sdesignationida[]=$u->designation_id;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();

        $alluser = array();
        foreach ($users as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $allfunctionalrole = array();
        foreach ($nicfunctionalrole as $ids => $value) {
            $allfunctionalrole[$ids] = array(
                'id'  => base64_encode($value->id),
                'role_name' => $value->role_name,
            );
        } 

        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'id'  => base64_encode($value->id),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }
            $userChangeArr['user'] = $alluser;
            $userChangeArr['nicfunctionalrole'] = $allfunctionalrole;
            $userChangeArr['nicdivision'] = $alldivision;
            $userChangeArr['nicdesignation'] = $alldesignation;
                
        
        return json_encode($userChangeArr);
         
    }
    
    public function sfunctionalroleuser($id,$divisionid,$stateid,$designationid)
    {
        $userChangeArr = array();
        $divisionida=array();
        $designationida=array();
        
        if($id=="0" && $divisionid!="0" && $stateid!="" && $designationid!="0"){
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->leftjoin('locations', 'locations.id', '=', 'user_details.office_id')->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $functionalida[]=$u->organisationaldept_role;
                    $designationida[]=$u->designation_id;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$functionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();

        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $allfunctionalrole = array();
        foreach ($nicfunctionalrole as $ids => $value) {
            $allfunctionalrole[$ids] = array(
                'id'  => base64_encode($value->id),
                'role_name' => $value->role_name,
            );
        } 

        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'id'  => base64_encode($value->id),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }

            $userChangeArr['user'] = $alluser;
            $userChangeArr['nicfunctionalrole'] = $allfunctionalrole;
            $userChangeArr['nicdivision'] = $alldivision;
            $userChangeArr['nicdesignation'] = $alldesignation;
        }else{
            
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'locations.id', '=', 'user_details.office_id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_id')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->orderBy('users.first_name', 'asc');
               if($id!="0"){
                    $user = $users->where('user_details.organisationaldept_role',base64_decode($id))->get();
                }if($divisionid!="0"){
                    $user = $users->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
                }if($stateid!="0"){
                    $user = $users->where('locations.state_id',base64_decode($stateid))->get();
                }if($designationid!="0"){
                    $user = $users->where('user_details.designation_id',base64_decode($designationid))->get();
                }else{
                    $user = $users->get();
                }
                foreach($user as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $designationida[]=$u->designation_id;
                }
            $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id as divid')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id as did')->get();
        
        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  


        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'divid'  => base64_encode($value->divid),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'did'  => base64_encode($value->did),
                'designation' => $value->designation,
            );
        }

        $userChangeArr['users'] = $alluser;
        $userChangeArr['nicdivision'] = $alldivision;
        $userChangeArr['nicdesignation'] = $alldesignation;
        
        
        }
        
        return json_encode($userChangeArr);
         
    }
    
    public function sdivisionuser($id,$functionalid,$stateid,$designationid)
    {
        $userChangeArr = array();
        $designationida=array();
        if($id=="0" && $functionalid!="0" && $stateid!="" && $designationid!="0"){
            $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'locations.id', '=', 'user_details.office_id')->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->where('locations.parent_office_id', '!=' , 0)->groupBy('user_details.user_id')->get();
            
            foreach($user as $u){
                    $divisionida[]=$u->organisationaldept_id;
                    $functionalida[]=$u->organisationaldept_role;
                    $designationida[]=$u->designation_id;
                }
                $nicfunctionalrole=DB::table("department_role")->wherein('id',$functionalida)->where('status','1')->select('role_name', 'id')->get();
        
        $nicdivision=DB::table("organization_departments")->wherein('id',$divisionida)->where('status','1')->select('department_name', 'id')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
            $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $allfunctionalrole = array();
        foreach ($nicfunctionalrole as $ids => $value) {
            $allfunctionalrole[$ids] = array(
                'id'  => base64_encode($value->id),
                'role_name' => $value->role_name,
            );
        } 

        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'id'  => base64_encode($value->id),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }
        
            $userChangeArr['user'] = $alluser;
            $userChangeArr['nicfunctionalrole'] = $allfunctionalrole;
            $userChangeArr['nicdivision'] = $alldivision;
            $userChangeArr['nicdesignation'] = $alldesignation;
        }else{
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id')->groupBy('user_details.user_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0);
                if($id!="0"){
                    $user = $users->where('user_details.organisationaldept_id',base64_decode($id))->get();
                }if($functionalid!="0"){
                    $user = $users->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
                }if($stateid!="0"){
                    $user = $users->where('locations.state_id',base64_decode($stateid))->get();
                }if($designationid!="0"){
                    $user = $users->where('user_details.designation_id',base64_decode($designationid))->get();
                }else{
                    $user = $users->get();
                }
            
                
                foreach($user as $u){
                    $designationida[]=$u->designation_id;
                }
                
            $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id as id')->get();
        $alluser = array();
        foreach ($user as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }
        
            $userChangeArr['user'] = $alluser;
            $userChangeArr['nicdesignation'] = $alldesignation;
        }
        
        return json_encode($userChangeArr);
         
    }
    
    
    //Endeded by sudhir 19/02/2020
    
      public function departmentFilter($id)
    {
        $id = base64_decode($id);
        $departmentid =array();
        $departmentname =array();
        $departmentlist = array();
        if(auth()->user()->isAdmin()){
            $departments = DB::table("departments")
                        ->where("ministry_id",$id)
                        ->where("status",1)
                        ->select("department_name","id")
                        ->get();
            foreach ($departments as $value) {
                $departmentid[]=base64_encode($value->id);
                $departmentname[]=$value->department_name;
            }
            $departmentlist = array_combine($departmentid,$departmentname);  
                        
        }else{
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;
           
            $departments = DB::table("departments")
                    ->where("ministry_id",$id)
                    ->where("status",1)
                    ->where("id",$deptId)
                    ->select("department_name","id")
                    ->get();

            foreach ($departments as $value) {
                $departmentid[]=base64_encode($value->id);
                $departmentname[]=$value->department_name;
            }
            $departmentlist = array_combine($departmentid,$departmentname);        
        }            
                return json_encode($departmentlist);
    }
    
    
      public function subcatFilter($id)
    {
        $id=base64_decode($id);
        $sub_categories = DB::table("sub_categories")
                    ->where("cat_id",$id)
                    ->where("status",1)
                    ->select("name","id")
                    ->get();

            $id = array();
            $name = array();
            $results = array();
             
            foreach ($sub_categories as $value) {
                $id[]=base64_encode($value->id);
                $name[]=$value->name;
            }
            $results = array_combine($id,$name);           
            return json_encode($results);
    }
    
    public function courseFilter($difficultyid,$subcatid)
    {
        $course = DB::table("courses")
                    ->where("sub_cat_id",base64_decode($subcatid))
                    ->where("difficulty_id",$difficultyid)
                    ->where("published",1)
                    ->select("title","id")
                    ->pluck('title','id');
                return json_encode($course);
    }
    
    public function userFilter($id)
    {
        
        $lessonuser = DB::table("chapter_students")
                    ->where("course_id",$id)
                    ->select("user_id")
                    ->groupBy('user_id')
                    ->get();
        $coursetestid = DB::table("tests")
                    ->where("course_id",$id)
                    ->select("id")
                    ->groupBy('id')
                    ->get();
        $testid=array();
        foreach($coursetestid as $c){
            $testid[]=$c->id;
        }
        
        $testcourseid = DB::table("tests_results")
                    ->whereIn("test_id",$testid)
                    ->select("user_id")
                    ->groupBy('user_id')
                    ->get();
        $userid=array();
        foreach($testcourseid as $cd){
            $userid[]=$cd->user_id;
        }
        $userid2=array();
        foreach($lessonuser as $lu){
            $userid2[]=$lu->user_id;
        }
        
        $fulluserid=array_merge($userid,$userid2);
        
        $user = DB::table("users")
                    ->whereIn("id",$fulluserid)
                    ->where('active',1)
                    ->select(DB::raw("CONCAT(users.emp_code, ' | ' ,users.first_name,' ',users.last_name) AS first_name"),"id")
                    ->pluck(DB::raw("CONCAT(users.emp_code, ' | ' ,users.first_name,' ',users.last_name) AS first_name"),"id");
                    
    
                return json_encode($user);
    }
    
    public function userCourseList($id)
    {
        $course = DB::table("courses")
                    ->where("id",$id)
                    ->where("published",1)
                    ->select("title","id")
                    ->pluck('title','id');
                return json_encode($course);
    }
    
    public function lessonuserFilter($id)
    {   
        $lesson = DB::table('chapter_students')
                 ->join('lessons','lessons.id','=','chapter_students.model_id')
                ->join('content','lessons.lessoncode','=','content.lessons_ID')
                ->join('scorm_data_2004','scorm_data_2004.content_ID','=','content.id')
                ->where('chapter_students.user_id',$id)
                ->where('scorm_data_2004.success_status','passed')
                ->where('chapter_students.model_type','AppModalsScorm')
                ->select('lessons.title as title','lessons.id as id')
                ->pluck('lessons.title','lessons.id');
        
        $test = DB::table('chapter_students')
            //DB::table('tests_results')
                 ->join('tests','tests.id','=','chapter_students.model_id')
                ->join('tests_results','tests_results.test_id','=','chapter_students.model_id')
                ->where('chapter_students.user_id',$id)
                ->where('tests_results.user_id',$id)
                ->where('chapter_students.model_type','App\Models\Test')
                ->select('tests.title as title','tests.id as id')
                ->pluck('tests.title','tests.id');
                
        $departmentChangeArr['lesson'] = $lesson;
        $departmentChangeArr['test'] = $test;

        return json_encode($departmentChangeArr);
       //return json_encode($lesson);
    }
    
    public function departmentdesignation($id)
    {
        $id = base64_decode($id);   
        $departmentChangeArr = array();
        $designation = DB::table("designations")
                    ->where("department_id",$id)
                    ->where("status",1)
                    ->where('parent_designation_id', '!=','0')
                    ->select("designation as desi","id as ids")->get();
                   //->pluck('designation','id');
        
            $result = array();
            $trackresult = array();
            foreach ($designation as $ids => $value) {
                $result[$ids] = array(
                  'ids'  => base64_encode($value->ids),
                  'desi' => $value->desi,
                );
            }
        
    
        if(auth()->user()->isAdmin()){
            $track = DB::table('tracks')
                ->where("department_id",$id)
                ->where("status",1)
                ->select("name as name","id as tids")->get();

            foreach ($track as $ids => $value) {
                $trackresult[$ids] = array(
                  'tids'  => base64_encode($value->tids),
                  'name' => $value->name,
                );
            }    
        }else{
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;

            $track = DB::table('tracks')
                ->join('user_tracks','tracks.id','=','user_tracks.track_id')
                ->where("department_id",$id)
                ->where("status",1)
                ->where("user_tracks.user_id",$userId)
                ->groupBy('tracks.id')
                ->select("tracks.name as name","tracks.id as tids")->get();

            foreach ($track as $ids => $value) {
                $trackresult[$ids] = array(
                  'tids'  => base64_encode($value->tids),
                  'name' => $value->name,
                );
            }     
        }        
                //->pluck('name','id');

        $departmentChangeArr['designation'] = $result;
        $departmentChangeArr['track'] = $trackresult;

        return json_encode($departmentChangeArr);
               //return json_encode($designation);
    }
    public function designationedit($courseid,$id)
    {
    $designation = DB::table("designations")
                    ->where("department_id",$id)
                    ->where("status",1)
                    ->select("designation","id")
                   ->pluck('designation','id');
               return json_encode($designation);
    }
    

    public function useronloadStateUser($id,$functionalid,$divisionid,$designationid,$userid)
    {
        $userChangeArr = array();
        $sdivisionida=array();
        $sfunctionalida=array();
        $sdesignationida=array();
        $users="";
        $user="";
        $userid = auth()->user()->id;
        if(isset(auth()->user()->id)){
            $dduser = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->groupBy('user_id')->get();
            if(count($dduser) > 0){
                $departmentid = $dduser[0]->department_id;
                $userdesignationid = $dduser[0]->designation_id;
             }
        }
        $hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->groupBy('user_id')->count();
        $hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->groupBy('user_id')->count();
        
        if($hog>0){
            $filterusers = $filterusers2 = $filterusers3 = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
        }elseif($hod>0){
            $filterusers = $filterusers2 = $filterusers3 = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
        }else{
            $filterusers = $filterusers2 = $filterusers3 = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
        }
        
        if($hog>0){
            $filterusers2 = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
        }elseif($hod>0){
            $filterusers2 = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
        }else{
            $filterusers2 = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
        }
        
        if($hog>0){
            $filterusers3 = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
        }elseif($hod>0){
            $filterusers3 = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
        }else{
            $filterusers3 = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
        }
        
        if($hog>0){
            $filterusers4 = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
        }elseif($hod>0){
            $filterusers4 = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
        }else{
            $filterusers4 = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->groupBy('user_details.user_id')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
        }
        
        if($id!="0" && $functionalid=="0" && $divisionid=="0" && $designationid=="0"){
            
            $users = $filterusers->where('locations.state_id',base64_decode($id))->get();
            
        }elseif($id!="0" && $functionalid!="0" && $divisionid=="0" && $designationid=="0"){
            $users = $filterusers->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            $user = $filterusers2->where('locations.state_id',base64_decode($id))->get();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            
        }elseif($id!="0" && $functionalid!="0" && $divisionid!="0" && $designationid=="0"){
            $users = $filterusers->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            $user = $filterusers2->where('locations.state_id',base64_decode($id))->get();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser = $filterusers3->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            foreach($duser as $u){
                $sdivisionida[]=$u->organisationaldept_id;
            }
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
        }elseif($id!="0" && $functionalid!="0" && $divisionid!="0" && $designationid!="0"){
            $users = $filterusers->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',base64_decode($designationid))->get();
            $user = $filterusers2->where('locations.state_id',base64_decode($id))->get();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser = $filterusers3->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            foreach($duser as $u){
                $sdivisionida[]=$u->organisationaldept_id;
            }
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            $dduser = $filterusers4->where('user_details.organisationaldept_role',$functionalid)->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            foreach($dduser as $u){
                $sdesignationida[]=$u->designation_id;
            }
            $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        }elseif($id!="0" && $divisionid!="0" && $functionalid=="0" && $designationid=="0"){
            $users = $filterusers->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            $user = $filterusers2->where('locations.state_id',base64_decode($id))->get();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser = $filterusers3->get();
            foreach($duser as $u){
                $sdivisionida[]=$u->organisationaldept_id;
            }
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            $dduser = $filterusers4->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            foreach($dduser as $u){
                $sdesignationida[]=$u->designation_id;
            }
            $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        }elseif($id!="0" && $divisionid!="0" && $designationid!="0" && $functionalid=="0" ){
            $users = $filterusers->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',base64_decode($designationid))->get();
            $user = $filterusers2->where('locations.state_id',base64_decode($id))->where('user_details.reportingmanager_id', base64_decode($userid))->get();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser = $filterusers3->get();
            foreach($duser as $u){
                $sdivisionida[]=$u->organisationaldept_id;
            }
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            $dduser = $filterusers4->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            foreach($dduser as $u){
                $sdesignationida[]=$u->designation_id;
            }
            $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
            
            }elseif($id!="0" && $designationid!="0" && $functionalid=="0" && $divisionid=="0"){
            $users = $filterusers->where('locations.state_id',base64_decode($id))->where('user_details.designation_id',base64_decode($designationid))->get();
            
            }elseif($functionalid!="0" && $id=="0" && $divisionid=="0" && $designationid=="0"){
            $users = $filterusers->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            $user = $filterusers2->get();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
        }elseif($functionalid!="0" && $divisionid!="0" && $id=="0" && $designationid=="0"){
            $users = $filterusers->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            $user = $filterusers2->get();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $duser = $filterusers3->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            foreach($duser as $u){
                $sdivisionida[]=$u->organisationaldept_id;
            }
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            }elseif($functionalid!="0" && $divisionid!="0" && $designationid!="0" && $id=="0"){
            $users = $filterusers->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',base64_decode($designationid))->get();
            $user = $filterusers2->get();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $duser = $filterusers3->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            foreach($duser as $u){
                $sdivisionida[]=$u->organisationaldept_id;
            }
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            $dduser = $filterusers4->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            foreach($dduser as $u){
                $sdesignationida[]=$u->designation_id;
            }
            $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
            }elseif($functionalid!="0" && $designationid!="0" && $id=="0" && $divisionid=="0"){
            $users = $filterusers->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.designation_id',base64_decode($designationid))->get();
            }elseif($divisionid!="0" && $id=="0" && $functionalid=="0" && $designationid=="0"){
            $users = $filterusers->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            $user = $filterusers2->get();
            foreach($user as $u){
                $sdivisionida[]=$u->organisationaldept_id;
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            }elseif($divisionid!="0" && $designationid!="0" && $id=="0" && $functionalid=="0" ){
            $users = $filterusers->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',base64_decode($designationid))->get();
            $user = $filterusers2->get();
            foreach($user as $u){
                $sdivisionida[]=$u->organisationaldept_id;
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $fuser = $filterusers3->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            foreach($fuser as $u){
                $sdesignationida[]=$u->designation_id;
            }
            $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
        }elseif($divisionid=="0" && $designationid!="0" && $id=="0" && $functionalid=="0" ){
            $users = $filterusers->where('user_details.designation_id',$designationid)->get();
            $user = $filterusers2->get();
            foreach($user as $u){
                $sdivisionida[]=$u->organisationaldept_id;
                $sfunctionalida[]=$u->organisationaldept_role;
                $sdesignationida[]=$u->designation_id;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        }else{
            $users = $filterusers->get();
            
            foreach($users as $u){
                $sdivisionida[]=$u->organisationaldept_id;
                $sfunctionalida[]=$u->organisationaldept_role;
                $sdesignationida[]=$u->designation_id;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        }
    
        foreach($users as $u){
            $sdivisionida[]=$u->organisationaldept_id;
            $sfunctionalida[]=$u->organisationaldept_role;
            $sdesignationida[]=$u->designation_id;
        }
        $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
        $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
        $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        

        $alluser = array();
        foreach ($users as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $allfunctionalrole = array();
        foreach ($nicfunctionalrole as $ids => $value) {
            $allfunctionalrole[$ids] = array(
                'id'  => base64_encode($value->id),
                'role_name' => $value->role_name,
            );
        } 

        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'id'  => base64_encode($value->id),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }
        $userChangeArr['user'] = $alluser;
        $userChangeArr['nicfunctionalrole'] = $allfunctionalrole;
        $userChangeArr['nicdivision'] = $alldivision;
        $userChangeArr['nicdesignation'] = $alldesignation;
        return json_encode($userChangeArr);
         
    }
    

    public function adminonloadStateUser($id,$functionalid,$divisionid,$designationid,$userid)
    {
        $userChangeArr = array();
        $divisionida=array();
        $functionalida=array();
        $designationida=array();
        $userid = auth()->user()->id;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)
                    ->select('office_id','designation_id','department_id')->get();
            if(count($user) > 0){
                $userofficeid = $user[0]->office_id;
             }
        }
        $filterusers= User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')
                ->where('user_details.office_id', $userofficeid)->groupBy('user_details.user_id');
        $filterusers2= User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')
                ->where('user_details.office_id', $userofficeid)->groupBy('user_details.user_id');
        $filterusers3= User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')
                ->where('user_details.office_id', $userofficeid)->groupBy('user_details.user_id');
        $filterusers4= User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')
                ->where('user_details.office_id', $userofficeid)->groupBy('user_details.user_id');
        
        if($id!="0" && $functionalid=="0" && $divisionid=="0" && $designationid=="0"){
            
            $users = $filterusers->where('locations.state_id',base64_decode($id))->get();
            
        }elseif($id!="0" && $functionalid!="0" && $divisionid=="0" && $designationid=="0"){
            $users = $filterusers->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            $user = $filterusers2->where('locations.state_id',base64_decode($id))->get();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            
        }elseif($id!="0" && $functionalid!="0" && $divisionid!="0" && $designationid=="0"){
            $users = $filterusers->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            $user = $filterusers2->where('locations.state_id',base64_decode($id))->get();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser = $filterusers3->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            foreach($duser as $u){
                $sdivisionida[]=$u->organisationaldept_id;
            }
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
        }elseif($id!="0" && $functionalid!="0" && $divisionid!="0" && $designationid!="0"){
            $users = $filterusers->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',base64_decode($designationid))->get();
            $user = $filterusers2->where('locations.state_id',base64_decode($id))->get();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser = $filterusers3->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            foreach($duser as $u){
                $sdivisionida[]=$u->organisationaldept_id;
            }
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            $dduser = $filterusers4->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            foreach($dduser as $u){
                $sdesignationida[]=$u->designation_id;
            }
            $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        }elseif($id!="0" && $divisionid!="0" && $functionalid=="0" && $designationid=="0"){
            $users = $filterusers->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            $user = $filterusers2->where('locations.state_id',base64_decode($id))->get();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser = $filterusers3->get();
            foreach($duser as $u){
                $sdivisionida[]=$u->organisationaldept_id;
            }
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            $dduser = $filterusers4->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            foreach($dduser as $u){
                $sdesignationida[]=$u->designation_id;
            }
            $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        }elseif($id!="0" && $divisionid!="0" && $designationid!="0" && $functionalid=="0" ){
            $users = $filterusers->where('locations.state_id',base64_decode($id))->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',base64_decode($designationid))->get();
            $user = $filterusers2->where('locations.state_id',base64_decode($id))->where('user_details.reportingmanager_id', base64_decode($userid))->get();
            $sfunctionalida = array();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $duser = $filterusers3->get();
            foreach($duser as $u){
                $sdivisionida[]=$u->organisationaldept_id;
            }
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            $dduser = $filterusers4->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            foreach($dduser as $u){
                $sdesignationida[]=$u->designation_id;
            }
            $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
            
            }elseif($id!="0" && $designationid!="0" && $functionalid=="0" && $divisionid=="0"){
            $users = $filterusers->where('locations.state_id',base64_decode($id))->where('user_details.designation_id',base64_decode($designationid))->get();
            
            }elseif($functionalid!="0" && $id=="0" && $divisionid=="0" && $designationid=="0"){
            $users = $filterusers->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            $user = $filterusers2->get();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
        }elseif($functionalid!="0" && $divisionid!="0" && $id=="0" && $designationid=="0"){
            $users = $filterusers->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            $user = $filterusers2->get();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $duser = $filterusers3->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            foreach($duser as $u){
                $sdivisionida[]=$u->organisationaldept_id;
            }
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            }elseif($functionalid!="0" && $divisionid!="0" && $designationid!="0" && $id=="0"){
            $users = $filterusers->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',base64_decode($designationid))->get();
            $user = $filterusers2->get();
            foreach($user as $u){
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $duser = $filterusers3->where('user_details.organisationaldept_role',base64_decode($functionalid))->get();
            foreach($duser as $u){
                $sdivisionida[]=$u->organisationaldept_id;
            }
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            $dduser = $filterusers4->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.organisationaldept_id',$divisionid)->get();
            foreach($dduser as $u){
                $sdesignationida[]=$u->designation_id;
            }
            $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
            }elseif($functionalid!="0" && $designationid!="0" && $id=="0" && $divisionid=="0"){
            $users = $filterusers->where('user_details.organisationaldept_role',base64_decode($functionalid))->where('user_details.designation_id',$designationid)->get();
            }elseif($divisionid!="0" && $id=="0" && $functionalid=="0" && $designationid=="0"){
            $users = $filterusers->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            $user = $filterusers2->get();
            foreach($user as $u){
                $sdivisionida[]=$u->organisationaldept_id;
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $nicdivision=DB::table("organization_departments")->wherein('id',base64_decode($sdivisionida))->where('status','1')->select('department_name', 'id')->get();
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            }elseif($divisionid!="0" && $designationid!="0" && $id=="0" && $functionalid=="0" ){
            $users = $filterusers->where('user_details.organisationaldept_id',base64_decode($divisionid))->where('user_details.designation_id',$designationid)->get();
            $user = $filterusers2->get();
            foreach($user as $u){
                $sdivisionida[]=$u->organisationaldept_id;
                $sfunctionalida[]=$u->organisationaldept_role;
            }
            $fuser = $filterusers3->where('user_details.organisationaldept_id',base64_decode($divisionid))->get();
            foreach($fuser as $u){
                $sdesignationida[]=$u->designation_id;
            }
            $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
        }elseif($divisionid=="0" && $designationid!="0" && $id=="0" && $functionalid=="0" ){
            $users = $filterusers->where('user_details.designation_id',base64_decode($designationid))->get();
            $user = $filterusers2->get();
            foreach($user as $u){
                $sdivisionida[]=$u->organisationaldept_id;
                $sfunctionalida[]=$u->organisationaldept_role;
                $sdesignationida[]=$u->designation_id;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        }else{
            $users = $filterusers->get();
            
            foreach($users as $u){
                $sdivisionida[]=$u->organisationaldept_id;
                $sfunctionalida[]=$u->organisationaldept_role;
                $sdesignationida[]=$u->designation_id;
            }
            $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
            $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
            $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        }
    
        foreach($users as $u){
            $sdivisionida[]=$u->organisationaldept_id;
            $sfunctionalida[]=$u->organisationaldept_role;
            $sdesignationida[]=$u->designation_id;
        }
        $nicfunctionalrole=DB::table("department_role")->wherein('id',$sfunctionalida)->where('status','1')->select('role_name', 'id')->get();
        $nicdivision=DB::table("organization_departments")->wherein('id',$sdivisionida)->where('status','1')->select('department_name', 'id')->get();
        $nicdesignation = DB::table("designations")->wherein('id',$sdesignationida)->where('status','1')->select('designation', 'id')->get();
        
        $alluser = array();
        foreach ($users as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  

        $allfunctionalrole = array();
        foreach ($nicfunctionalrole as $ids => $value) {
            $allfunctionalrole[$ids] = array(
                'id'  => base64_encode($value->id),
                'role_name' => $value->role_name,
            );
        } 

        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'id'  => base64_encode($value->id),
                'department_name' => $value->department_name,
            );
        } 

        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }  

        $userChangeArr['user'] = $alluser;
        $userChangeArr['nicfunctionalrole'] = $allfunctionalrole;
        $userChangeArr['nicdivision'] = $alldivision;
        $userChangeArr['nicdesignation'] = $alldesignation;
        return json_encode($userChangeArr);
         
    }


    //////////////////////////Training//////////////////////////////////////////

    public function getLiveTrainingData(Request $request)
    {
        $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="";
        }
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }

         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

       
        $livequery = DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
            ->whereDate('crttrainings.start_date', '<=', $startdate)
            ->whereDate('crttrainings.end_date', '>=', $enddate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->where('crttrainings.training_type','6')->groupBy('crttrainings.id');
    
            if(!empty($request->input('state_id'))){
              $training =$livequery->where('locations.state_id',$stateid)
                      ->get();
            }if(!empty($request->input('user_id'))){
              $training =$livequery->where('final_office_order_user.user_id',$userid)
                      ->get();
            }if(!empty($request->input('functionalrole_id'))){
                $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                                 ->get();
            }if(!empty($request->input('division_id'))){
                 $training=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                               ->get();
            }if(!empty($request->input('designation_id'))){
                  $training=$livequery->Where('crt_designations.designation_id',$designationid)
                               ->get();
            }else{
                $training =$livequery->get();
            }
    
    
        $totalData = count($training);
        $totalFiltered = $totalData;

        $i="1";
        $data = array();
        if(!empty($training))
        {
            foreach ($training as $val)
            {
                
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                        $data[] = $nestedData;
                        $i++;
                    }
                }
          
                $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function getCompletedTrainingData(Request $request)
    {
        $departmentids="";
    if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
    
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }
        if(!empty($request->input('division_id'))){
                $divisionid=base64_decode($request->input('division_id'));
            }else{
                $divisionid="0";
            }
        if(!empty($request->input('state_id'))){
                $stateid=base64_decode($request->input('state_id'));
            }else{
                $stateid="0";
            }
        if(!empty($request->input('designation_id'))){
                $designationid=base64_decode($request->input('designation_id'));
            }else{
                $designationid="0";
            }
        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));

         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=>'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
      $livequery = DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->join('states', 'locations.state_id', '=', 'states.id')
                        ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.end_date', '<', $enddate)
            ->where('crttrainings.department_id',$departmentids)
            ->where('crttrainings.training_type','6')
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');
    
    if(!empty($request->input('state_id'))){
      $training =$livequery->where('locations.state_id',$stateid)
              ->get();
    }if(!empty($request->input('user_id'))){
      $training =$livequery->where('final_office_order_user.user_id',$userid)
              ->get();
    }if(!empty($request->input('functionalrole_id'))){
            $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
        }if(!empty($request->input('division_id'))){
            $training=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->get();
         }if(!empty($request->input('designation_id'))){
            $training=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->get();
         }else{
      $training =$livequery->get();
    }
    
                
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                        $data[] = $nestedData;
                        $i++;

                    }
                }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function getTotalTrainingData(Request $request)
    {
        $departmentids="";
    if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
    
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }
        if(!empty($request->input('division_id'))){
                $divisionid=base64_decode($request->input('division_id'));
            }else{
                $divisionid="0";
            }
        if(!empty($request->input('state_id'))){
                $stateid=base64_decode($request->input('state_id'));
            }else{
                $stateid="0";
            }
        if(!empty($request->input('designation_id'))){
                $designationid=base64_decode($request->input('designation_id'));
            }else{
                $designationid="0";
            }
        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));

         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=>'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
        $livequery = DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            
            ->where('crttrainings.department_id',$departmentids)
            ->where('crttrainings.training_type','6')
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');
    
            if(!empty($request->input('state_id'))){
              $training =$livequery->where('locations.state_id',$stateid)
                      ->get();
            }if(!empty($request->input('user_id'))){
              $training =$livequery->where('final_office_order_user.user_id',$userid)
                      ->get();
            }if(!empty($request->input('functionalrole_id'))){
                    $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                                     ->get();
                }if(!empty($request->input('division_id'))){
                    $training=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                                   ->get();
                 }if(!empty($request->input('designation_id'))){
                    $training=$livequery->Where('crt_designations.designation_id',$designationid)
                                    ->get();
                 }else{
              $training =$livequery->get();
            }
    
                
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                        $data[] = $nestedData;
                        $i++;

                    }
                }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getOnlineTrainingData(Request $request)
    {
        $departmentids="";
    if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
    
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }
        if(!empty($request->input('division_id'))){
                $divisionid=base64_decode($request->input('division_id'));
            }else{
                $divisionid="0";
            }
        if(!empty($request->input('state_id'))){
                $stateid=base64_decode($request->input('state_id'));
            }else{
                $stateid="0";
            }
        if(!empty($request->input('designation_id'))){
                $designationid=base64_decode($request->input('designation_id'));
            }else{
                $designationid="0";
            }
        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));

         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=>'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
        $livequery = DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            
            ->where('crttrainings.department_id',$departmentids)
            ->where('crttrainings.training_type','6')
            ->where('crttrainings.mode_of_training','1')
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');
    
            if(!empty($request->input('state_id'))){
              $training =$livequery->where('locations.state_id',$stateid)
                      ->get();
            }if(!empty($request->input('user_id'))){
              $training =$livequery->where('final_office_order_user.user_id',$userid)
                      ->get();
            }if(!empty($request->input('functionalrole_id'))){
                    $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                                     ->get();
                }if(!empty($request->input('division_id'))){
                    $training=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                                   ->get();
                 }if(!empty($request->input('designation_id'))){
                    $training=$livequery->Where('crt_designations.designation_id',$designationid)
                                    ->get();
                 }else{
              $training =$livequery->get();
            }
    
                
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                        $data[] = $nestedData;
                        $i++;

                    }
                }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function getClassroomTrainingData(Request $request)
    {
        $departmentids="";
    if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
    
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }
        if(!empty($request->input('division_id'))){
                $divisionid=base64_decode($request->input('division_id'));
            }else{
                $divisionid="0";
            }
        if(!empty($request->input('state_id'))){
                $stateid=base64_decode($request->input('state_id'));
            }else{
                $stateid="0";
            }
        if(!empty($request->input('designation_id'))){
                $designationid=base64_decode($request->input('designation_id'));
            }else{
                $designationid="0";
            }
        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));

         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=>'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
        $livequery = DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            
            ->where('crttrainings.department_id',$departmentids)
            ->where('crttrainings.training_type','6')
            ->where('crttrainings.mode_of_training','0')
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');
    
            if(!empty($request->input('state_id'))){
              $training =$livequery->where('locations.state_id',$stateid)
                      ->get();
            }if(!empty($request->input('user_id'))){
              $training =$livequery->where('final_office_order_user.user_id',$userid)
                      ->get();
            }if(!empty($request->input('functionalrole_id'))){
                    $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                                     ->get();
                }if(!empty($request->input('division_id'))){
                    $training=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                                   ->get();
                 }if(!empty($request->input('designation_id'))){
                    $training=$livequery->Where('crt_designations.designation_id',$designationid)
                                    ->get();
                 }else{
              $training =$livequery->get();
            }
    
                
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                        $data[] = $nestedData;
                        $i++;

                    }
                }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function getUpcomingTrainingData(Request $request)
    {
     $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery=DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->join('states', 'locations.state_id', '=', 'states.id')
                        ->join('years', 'crttrainings.year_id', '=', 'years.id')
                        ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
                        ->whereDate('crttrainings.start_date', '>', $startdate)
                        ->where('crttrainings.department_id',$departmentid)
                        ->where('crttrainings.training_type','6')
                        ->where('crttrainings.track_id',$track_id)
                        ->where('crttrainings.status','1')->groupBy('crttrainings.id');

                        if(!empty($request->input('state_id'))){
                           $training =$livequery->where('locations.state_id',$stateid)->get();
                        }if(!empty($request->input('user_id'))){
                          $training =$livequery->where('final_office_order_user.user_id',$userid)->get();
                        }if(!empty($request->input('designation_id'))){
                                $training=$livequery->Where('crt_designations.designation_id',$designationid)->get();
                        }else{
                          $training =$livequery->get();
                        }

                           // dd($training);

        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $datas = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedDatas['sno'] = $i;
                $nestedDatas['id'] = base64_encode($val->id);
                $nestedDatas['title'] = $val->title;
                $nestedDatas['training_for'] = $val->training_for;
                $nestedDatas['fyear'] = $val->year;
                $nestedDatas['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedDatas['address'] = $val->address;
                $nestedDatas['state'] = $val->state;
                $nestedDatas['categories'] = $val->name;
                $nestedDatas['level'] = $val->designation;
                if($val->nominated==""){
                $nestedDatas['Total_Nominated'] = "0";
                }else{
                $nestedDatas['Total_Nominated'] = $val->nominated;
                }
                $datas[] = $nestedDatas;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $datas   
                    );
            
        echo json_encode($json_data);

    }
  
  //////////////////////////Training By State//////////////////////////////////////////

    public function getLiveTrainingStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
    
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }

         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        $totalData = "5";
        $totalFiltered = $totalData;
        
  
        $livequery =DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
            ->whereDate('crttrainings.start_date', '<=', $startdate)
            ->whereDate('crttrainings.end_date', '>=', $enddate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.track_id',$track_id)
            ->where('locations.parent_office_id', '!=' , 0)
            ->where('crttrainings.status','1')->where('crttrainings.training_type','6')->groupBy('crttrainings.id');
    
            if(!empty($request->input('state_id'))){
              $training =$livequery->where('locations.state_id',$stateid)
                      ->get();
            }if(!empty($request->input('user_id'))){
              $training =$livequery->where('final_office_order_user.user_id',$userid)
                      ->get();
            }if(!empty($request->input('functionalrole_id'))){
            $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
            }if(!empty($request->input('division_id'))){
             $training=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->get();
            }if(!empty($request->input('designation_id'))){
              $training=$livequery->Where('crt_designations.designation_id',$designationid)
                           ->get();
            }else{
             $training =$livequery->get();
            }
      
      

        $totalData = count($training);
        $totalFiltered = $totalData;

        $i="1";
        $data = array();
        if(!empty($training))
        {
            foreach ($training as $val)
            {
                
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;
            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


     public function getCompletedTrainingStateData(Request $request)
    {
        $departmentids="";

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentids = $user[0]->department_id;
                
            }
        }


        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));

         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=>'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery=DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->join('states', 'locations.state_id', '=', 'states.id')
                        ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.end_date', '<', $enddate)
            ->where('crttrainings.department_id',$departmentids)
            ->where('crttrainings.training_type','6')
            ->where('crttrainings.track_id',$track_id)
            ->where('locations.parent_office_id', '!=' , 0)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');
    
        if(!empty($request->input('state_id'))){
          $training =$livequery->where('locations.state_id',$stateid)
                  ->get();
        }if(!empty($request->input('user_id'))){
          $training =$livequery->where('final_office_order_user.user_id',$userid)
                  ->get();
        }if(!empty($request->input('functionalrole_id'))){
            $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
        }if(!empty($request->input('division_id'))){
            $training=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->get();
        }if(!empty($request->input('designation_id'))){
            $training=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->get();
        }else{
            $training =$livequery->get();
        }
      
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function getUpcomingTrainingStateData(Request $request)
    {
     $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery=DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.start_date', '>', $startdate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.training_type','6')
            ->where('crttrainings.track_id',$track_id)
            ->where('locations.parent_office_id', '!=' , 0)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');

            if(!empty($request->input('state_id'))){
              $training =$livequery->where('locations.state_id',$stateid)
              ->get();
            }if(!empty($request->input('user_id'))){
              $training =$livequery->where('final_office_order_user.user_id',$userid)
              ->get();
            }if(!empty($request->input('designation_id'))){
              $training=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->get();
            }else{
              $training =$livequery->get();
            }
      

        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $datas = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedDatas['sno'] = $i;
                $nestedDatas['title'] = $val->title;
                $nestedDatas['training_for'] = $val->training_for;
                $nestedDatas['fyear'] = $val->year;
                $nestedDatas['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedDatas['address'] = $val->address;
                $nestedDatas['state'] = $val->state;
                $nestedDatas['id'] = base64_encode($val->id);
                $nestedDatas['categories'] = $val->name;
                $nestedDatas['level'] = $val->designation;
                if($val->nominated==""){
                $nestedDatas['Total_Nominated'] = "0";
                }else{
                $nestedDatas['Total_Nominated'] = $val->nominated;
                }
                $datas[] = $nestedDatas;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $datas   
                    );
            
        echo json_encode($json_data);

    }


    ////////////////////////////////Seminars/////////////////////////////////////////////

    public function getLiveSeminarData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
         
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
       
                        );


  
        $livequery = DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
            ->whereDate('crttrainings.start_date', '<=', $startdate)
            ->whereDate('crttrainings.end_date', '>=', $enddate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->where('crttrainings.training_type','5')->groupBy('crttrainings.id');
    
        if(!empty($request->input('state_id'))){
          $training =$livequery->where('locations.state_id',$stateid)
                  ->get();
        }if(!empty($request->input('user_id'))){
          $training =$livequery->where('final_office_order_user.user_id',$userid)
                  ->get();
        }if(!empty($request->input('functionalrole_id'))){
            $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
        }if(!empty($request->input('division_id'))){
             $training=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->get();
         }if(!empty($request->input('designation_id'))){
              $training=$livequery->Where('crt_designations.designation_id',$designationid)
                           ->get();
         }else{
          $training =$livequery->get();
         }

        $totalData = count($training);
        $totalFiltered = $totalData;

        $i="1";
        $data = array();
        if(!empty($training))
        {
            foreach ($training as $val)
            {
                
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;
            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

  ////////////////////////////////Seminars By State/////////////////////////////////////////////

    public function getLiveSeminarStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
       
                        );


  
        $livequery=DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.start_date', '<=', $startdate)
            ->whereDate('crttrainings.end_date', '>=', $enddate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.track_id',$track_id)
            ->where('locations.parent_office_id', '!=' , 0)
            ->where('crttrainings.status','1')->where('crttrainings.training_type','5')->groupBy('crttrainings.id');
    
        if(!empty($request->input('state_id'))){
          $training =$livequery->where('locations.state_id',$stateid)
                  ->get();
        }if(!empty($request->input('user_id'))){
          $training =$livequery->where('final_office_order_user.user_id',$userid)
                  ->get();
        }if(!empty($request->input('functionalrole_id'))){
            $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
        }if(!empty($request->input('division_id'))){
             $training=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->get();
         }if(!empty($request->input('designation_id'))){
              $training=$livequery->Where('crt_designations.designation_id',$designationid)
                           ->get();
         }else{
          $training =$livequery->get();
         }
      


        $totalData = count($training);
        $totalFiltered = $totalData;

        $i="1";
        $data = array();
        if(!empty($training))
        {
            foreach ($training as $val)
            {
                
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;
            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


     public function getCompletedSeminarData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
     
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery = DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->join('states', 'locations.state_id', '=', 'states.id')
                        ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.end_date', '<', $enddate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.training_type','5')
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');
    
        if(!empty($request->input('state_id'))){
          $training =$livequery->where('locations.state_id',$stateid)
                  ->get();
        }if(!empty($request->input('user_id'))){
          $training =$livequery->where('final_office_order_user.user_id',$userid)
                  ->get();
        }if(!empty($request->input('functionalrole_id'))){
            $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
        }if(!empty($request->input('division_id'))){
            $training=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->get();
         }if(!empty($request->input('designation_id'))){
            $training=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->get();
         }else{
          $training =$livequery->get();
        }

       $totalData = count($training);
        $totalFiltered = $totalData;
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  //Completed seminar list By state
   public function getCompletedSeminarStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
     
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery=DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.end_date', '<', $enddate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.training_type','5')
            ->where('crttrainings.track_id',$track_id)
            ->where('locations.parent_office_id', '!=' , 0)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');
    
        if(!empty($request->input('state_id'))){
          $training =$livequery->where('locations.state_id',$stateid)
                  ->get();
        }if(!empty($request->input('user_id'))){
          $training =$livequery->where('final_office_order_user.user_id',$userid)
                  ->get();
        }if(!empty($request->input('functionalrole_id'))){
            $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
        }if(!empty($request->input('division_id'))){
            $training=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->get();
         }if(!empty($request->input('designation_id'))){
            $training=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->get();
         }else{
           $training =$livequery->get();
         }


        $totalData = count($training);
        $totalFiltered = $totalData;
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function getUpcomingSeminarData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery=DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.start_date', '>', $startdate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.training_type','5')
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');

            if(!empty($request->input('state_id'))){
              $training =$livequery->where('locations.state_id',$stateid)->get();
            }if(!empty($request->input('user_id'))){
              $training =$livequery->where('final_office_order_user.user_id',$userid)
                      ->get();
            }if(!empty($request->input('designation_id'))){
                    $training=$livequery->Where('crt_designations.designation_id',$designationid)->get();
            }else{
              $training =$livequery->get();
            }

        $totalData = count($training);
        $totalFiltered = $totalData;
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  //Upcoming Seminar list By State
  public function getUpcomingSeminarStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery=DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.start_date', '>', $startdate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.training_type','5')
            ->where('crttrainings.track_id',$track_id)
            ->where('locations.parent_office_id', '!=' , 0)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');

            if(!empty($request->input('state_id'))){
              $training =$livequery->where('locations.state_id',$stateid)->get();
            }if(!empty($request->input('user_id'))){
              $training =$livequery->where('final_office_order_user.user_id',$userid)
                      ->get();
            }if(!empty($request->input('designation_id'))){
                    $training=$livequery->Where('crt_designations.designation_id',$designationid)
                                    ->get();
            }else{
              $training =$livequery->get();
            }
      
      
        $totalData = count($training);
        $totalFiltered = $totalData;
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    /////////////////////////////////Breifing///////////////////////////////////////////////

    public function getLiveBriefingData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
    
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        $livequery = DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.start_date', '<=', $startdate)
            ->whereDate('crttrainings.end_date', '>=', $enddate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->where('crttrainings.training_type','3')->groupBy('crttrainings.id');
    
        if(!empty($request->input('state_id'))){
          $training =$livequery->where('locations.state_id',$stateid)
                  ->get();
        }if(!empty($request->input('user_id'))){
          $training =$livequery->where('final_office_order_user.user_id',$userid)
                  ->get();
        }if(!empty($request->input('functionalrole_id'))){
            $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
        }if(!empty($request->input('division_id'))){
             $training=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->get();
         }if(!empty($request->input('designation_id'))){
              $training=$livequery->Where('crt_designations.designation_id',$designationid)
                           ->get();
         }else{
          $training =$livequery->get();
         }

        $totalData = count($training);
        $totalFiltered = $totalData;

        $i="1";
        $data = array();
        if(!empty($training))
        {
            foreach ($training as $val)
            {
                
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;
            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


     public function getCompletedBriefingData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
         
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

         
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery = DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.end_date', '<', $enddate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.training_type','3')
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');
    
        if(!empty($request->input('state_id'))){
          $training =$livequery->where('locations.state_id',$stateid)
                  ->get();
        }if(!empty($request->input('user_id'))){
          $training =$livequery->where('final_office_order_user.user_id',$userid)
                  ->get();
        }if(!empty($request->input('functionalrole_id'))){
            $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
        }if(!empty($request->input('division_id'))){
            $training=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->get();
        }if(!empty($request->input('designation_id'))){
            $training=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->get();
        }else{
          $training =$livequery->get();
        }
     
        $totalData = count($training);
        $totalFiltered = $totalData;
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function getUpcomingBriefingData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
         

        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

         
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
       $livequery=DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.start_date', '>', $startdate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.training_type','3')
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');

            if(!empty($request->input('state_id'))){
              $training =$livequery->where('locations.state_id',$stateid)->get();
            }if(!empty($request->input('user_id'))){
              $training =$livequery->where('final_office_order_user.user_id',$userid)
                      ->get();
            }if(!empty($request->input('designation_id'))){
              $training=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->get();
             }else{
          $training =$livequery->get();
        }

        $totalData = count($training);
        $totalFiltered = $totalData;

        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
  
  /////////////////////////////////Breifing List By Sate///////////////////////////////////////////////

    public function getLiveBriefingStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
    
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
  
        $livequery =DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.start_date', '<=', $startdate)
            ->whereDate('crttrainings.end_date', '>=', $enddate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.track_id',$track_id)
            ->where('locations.parent_office_id', '!=' , 0)
            ->where('crttrainings.status','1')->where('crttrainings.training_type','3')->groupBy('crttrainings.id');
    
        if(!empty($request->input('state_id'))){
          $training =$livequery->where('locations.state_id',$stateid)
                  ->get();
        }if(!empty($request->input('user_id'))){
          $training =$livequery->where('final_office_order_user.user_id',$userid)
                  ->get();
        }if(!empty($request->input('functionalrole_id'))){
            $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
        }if(!empty($request->input('division_id'))){
             $training=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->get();
         }if(!empty($request->input('designation_id'))){
              $training=$livequery->Where('crt_designations.designation_id',$designationid)
                           ->get();
         }else{
          $training =$livequery->get();
         }
      

        $totalData = count($training);
        $totalFiltered = $totalData;

        $i="1";
        $data = array();
        if(!empty($training))
        {
            foreach ($training as $val)
            {
                
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;
            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


     public function getCompletedBriefingStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

         
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery=DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
            ->whereDate('crttrainings.end_date', '<', $enddate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.training_type','3')
            ->where('crttrainings.track_id',$track_id)
            ->where('locations.parent_office_id', '!=' , 0)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');
    
        if(!empty($request->input('state_id'))){
          $training =$livequery->where('locations.state_id',$stateid)
                  ->get();
        }if(!empty($request->input('user_id'))){
          $training =$livequery->where('final_office_order_user.user_id',$userid)
                  ->get();
        }if(!empty($request->input('functionalrole_id'))){
            $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
        }if(!empty($request->input('division_id'))){
            $training=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->get();
         }if(!empty($request->input('designation_id'))){
            $training=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->get();
         }else{
          $training =$livequery->get();
        }
      
        $totalData = count($training);
        $totalFiltered = $totalData;
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function getUpcomingBriefingStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }

        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

         
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery=DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.start_date', '>', $startdate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.training_type','3')
            ->where('crttrainings.track_id',$track_id)
            ->where('locations.parent_office_id', '!=' , 0)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');

            if(!empty($request->input('state_id'))){
            $training =$livequery->where('locations.state_id',$stateid)
                    ->get();
            }if(!empty($request->input('user_id'))){
              $training =$livequery->where('final_office_order_user.user_id',$userid)
                      ->get();
            }if(!empty($request->input('designation_id'))){
                  $training=$livequery->Where('crt_designations.designation_id',$designationid)
                                  ->get();
            }else{
              $training =$livequery->get();
            }

        $totalData = count($training);
        $totalFiltered = $totalData;

        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    /////////////////////courses///////////////////////////////////

    public function getCoursesData(Request $request)
    {

        
        $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
         
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'category_name',
                            2=> 'total_courses',
                            3=> 'participands',
                            4=> 'id',
                            
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
        
       // $t=DB::select('EXEC dashboard_total_participands_by_category');
        //$fun=DB::table("courses")->join('order_items', 'order_items.item_id', '=', 'courses.id')->select(DB::raw('count(total_user) as total'),$t('') as )->where('courses.published','1')->where('courses.category_id','1')->groupBy('courses.category_id')->get();
        //DB::select('CALL dashboard_total_participands_by_category("categories.id")  as participands'
        //dd($fun);
        $courses=DB::table("categories")->join('courses', 'categories.id', '=', 'courses.category_id')->select('categories.id as id', 'categories.name as category_name', DB::raw('count(courses.id) as total_courses'))->where('categories.department_id',$departmentid)->where('categories.status','1')->where('categories.track_id',$track_id)->where('courses.published','1')->groupBy('categories.id')->get();

       $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                $chapters = DB::table('courses')->join('order_items', 'order_items.item_id', '=', 'courses.id')->where('courses.published',"1")->where('courses.category_id',$val->id)->groupBy('courses.category_id')->count();

                $nestedData['sno'] = $i;
                $nestedData['category_name'] = $val->category_name;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['participands'] = $chapters;
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function getCategoryCourses(Request $request)
    {

        if($request->type==1){  //--------------------------------------- Function for Pan India
                $startdate=$request->years;
                $enddate=$request->input('enddate');

            $state_id=base64_decode($request->input('stateid'));
            
                $categoryid = base64_decode($request->input('id'));
            
                $startdate=$request->input('startdate');

                if(isset(auth()->user()->id)){
                    $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
                    if(count($user) > 0){
                        
                        $departmentid = $user[0]->department_id;
                        
                    }
                }
                $columns = array( 
                                    0 =>'sno', 
                                    1 =>'title',
                                    2=> 'participants',
                                    3=> 'total_courses',
                                    4=> 'id',
                                );

                
                $limit = $request->input('length');
                $start = $request->input('start');
                //$order = $columns[$request->input('order.0.column')];
                $dir = $request->input('order.0.dir'); 

            /*
                $courses= DB::table("courses")
                            ->select('id as id','title as title')
                            ->where('category_id',$categoryid)
                            ->where('published','1')
                            ->get();
            */
            // DB::enableQueryLog();
            $subcat= DB::table("sub_categories")
                    ->leftjoin('courses', 'sub_categories.id', '=', 'courses.sub_cat_id')
                    ->select('sub_categories.id as id','courses.id as ids', 'sub_categories.name as subcategory_name', DB::raw('count(courses.id) as total_courses'))
                            ->where('sub_categories.cat_id',$categoryid)
                            ->where('sub_categories.status','1')->where('courses.published','1')
                    ->groupBy('courses.sub_cat_id')
                            ->get();
                            
            // dd(DB::getQueryLog());
                //dd($subcat);
            $totalData = count($subcat);
                    
                $totalFiltered = $totalData; 

                $data = array();
                $i="1";
                if(!empty($subcat))
                {

                    foreach ($subcat as $val)
                    {
                        // $user=DB::table('courses')->join('order_items', 'order_items.item_id', '=', 'courses.id')->where('courses.published',"1")->where('courses.sub_cat_id',$val->id)->whereYear('order_items.created_at',$startdate)->groupBy('courses.sub_cat_id')->count();



                        //DB::enableQueryLog();
                        $user = DB::table('courses')
						
						//->join('order_items', 'order_items.item_id', '=', 'courses.id')
                       // ->join('orders','orders.id','=','order_items.order_id')
					    ->join('certificates','courses.id','=','certificates.course_id')
                        ->join('user_details', 'user_details.user_id', '=', 'certificates.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('states','states.id','locations.state_id')
                        ->where('courses.published',"1")->where('courses.sub_cat_id',$val->id) ->groupBy('courses.sub_cat_id');
                        //dump(DB::getQueryLog());
                        if(!empty($state_id)){
                        $user=$user->Where('states.id',$state_id);
                        }
                        if($startdate!="All Year"){
                            $user=$user->whereYear('certificates.created_at',$request->years);
                        }
                        else{
                            $user=$user;
                        }
                                                                        
                        $user=$user->count();






                        $nestedData['sno'] = $i;
                        $nestedData['id'] = base64_encode($val->id);
                        $nestedData['title'] = $val->subcategory_name;
                        $nestedData['total_courses'] = $val->total_courses;
                        $nestedData['participants'] = $user;
                        
                        $data[] = $nestedData;
                        $i++;

                    }
                }
                
                $json_data = array(
                            "draw"            => intval($request->input('draw')),  
                            "recordsTotal"    => intval($totalData),  
                            "recordsFiltered" => intval($totalFiltered), 
                            "data"            => $data   
                            );
                    
                echo json_encode($json_data);
        }
        if($request->type==3){ //--------------------------------------- Function for State
                $startdate=$request->years;
                $enddate=$request->input('enddate');
                //dd($request->type);

            $state_id=base64_decode($request->input('stateid'));
            
                $categoryid = base64_decode($request->input('id'));
            
                $startdate=$request->input('startdate');

                if(isset(auth()->user()->id)){
                    $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
                    if(count($user) > 0){
                        
                        $departmentid = $user[0]->department_id;
                        
                    }
                }
                $columns = array( 
                                    0 =>'sno', 
                                    1 =>'title',
                                    2=> 'participants',
                                    3=> 'total_courses',
                                    4=> 'id',
                                );

                
                $limit = $request->input('length');
                $start = $request->input('start');
                //$order = $columns[$request->input('order.0.column')];
                $dir = $request->input('order.0.dir'); 

            /*
                $courses= DB::table("courses")
                            ->select('id as id','title as title')
                            ->where('category_id',$categoryid)
                            ->where('published','1')
                            ->get();
            */
            // DB::enableQueryLog();
            $subcat= DB::table("sub_categories")
                    ->leftjoin('courses', 'sub_categories.id', '=', 'courses.sub_cat_id')
                    ->select('sub_categories.id as id','courses.id as ids', 'sub_categories.name as subcategory_name', DB::raw('count(courses.id) as total_courses'))
                            ->where('sub_categories.cat_id',$categoryid)
                            ->where('sub_categories.status','1')->where('courses.published','1')
                    ->groupBy('courses.sub_cat_id')
                            ->get();
                            
            // dd(DB::getQueryLog());
                //dd($subcat);
            $totalData = count($subcat);
                    
                $totalFiltered = $totalData; 

                $data = array();
                $i="1";
                if(!empty($subcat))
                {

                    foreach ($subcat as $val)
                    {
                        // $user=DB::table('courses')->join('order_items', 'order_items.item_id', '=', 'courses.id')->where('courses.published',"1")->where('courses.sub_cat_id',$val->id)->whereYear('order_items.created_at',$startdate)->groupBy('courses.sub_cat_id')->count();



                        //DB::enableQueryLog();
                        $user = DB::table('courses')
						//->join('order_items', 'order_items.item_id', '=', 'courses.id')
                       // ->join('orders','orders.id','=','order_items.order_id')
					    ->join('certificates','courses.id','=','certificates.course_id')
                        ->join('user_details', 'user_details.user_id', '=', 'certificates.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('states','states.id','locations.state_id')
                        ->where('courses.published',"1")
                        ->where('courses.sub_cat_id',$val->id)
                        ->where('locations.state_id','!=',44)
                        ->groupBy('courses.sub_cat_id');

                        //dump(DB::getQueryLog());
                        if(!empty($state_id)){
                        $user=$user->Where('states.id',$state_id);
                        }
                        if($startdate!="All Year"){
                            $user=$user->whereYear('certificates.created_at',$request->years);
                        }
                        else{
                            $user=$user;
                        }
                                                                        
                        $user=$user->count();






                        $nestedData['sno'] = $i;
                        $nestedData['id'] = base64_encode($val->id);
                        $nestedData['title'] = $val->subcategory_name;
                        $nestedData['total_courses'] = $val->total_courses;
                        $nestedData['participants'] = $user;
                        
                        $data[] = $nestedData;
                        $i++;

                    }
                }
                
                $json_data = array(
                            "draw"            => intval($request->input('draw')),  
                            "recordsTotal"    => intval($totalData),  
                            "recordsFiltered" => intval($totalFiltered), 
                            "data"            => $data   
                            );
                    
                echo json_encode($json_data);
        }

    }

    public function getHQCategoryCourses(Request $request)
    {
        
		
        $departmentid="";
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
    
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }


        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }

        $categoryid = base64_decode($request->input('id'));
        

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
                            3=> 'total_courses',
                            4=> 'id',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       $subcat= DB::table("sub_categories")
            ->leftjoin('courses', 'sub_categories.id', '=', 'courses.sub_cat_id')
            ->select('sub_categories.id as id','courses.id as ids', 'sub_categories.name as subcategory_name', DB::raw('count(courses.id) as total_courses'))
            ->where('sub_categories.cat_id',$categoryid)
            ->where('sub_categories.status','1')->where('courses.published','1')
            ->groupBy('courses.sub_cat_id')
            ->get();


         


        $nichquserarray = User::join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                        ->where('user_details.department_id',$departmentid)
                        ->where('active', '=', 1)
                        ->where('locations.parent_office_id', '=', 0)
                        ->where('designations.parent_designation_id', '!=', 0)
                        ->groupby('user_details.user_id')
                        ->pluck('user_details.user_id')
                        ->toArray();    
    
        $totalData = count($subcat);
    
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($subcat))
        {

            foreach ($subcat as $val)
            {






                //  $trainees=DB::table('course_student')->join('user_details', 'user_details.user_id', '=', 'course_student.user_id')
                //     ->whereIn('course_student.user_id',$nichquserarray)
                //     ->where('course_student.course_id',$val->ids)
                //     ->count();


//DB::enableQueryLog();
            $trainees = DB::table('courses')
						//->join('order_items', 'order_items.item_id', '=', 'courses.id')
                        //->join('orders','orders.id','=','order_items.order_id')
						->join('certificates','courses.id','=','certificates.course_id')
                        ->join('user_details', 'user_details.user_id', '=', 'certificates.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('states','states.id','locations.state_id')
						 ->where('locations.state_id',44)
                       // ->whereIn('certificates.user_id',$nichquserarray)
                        ->where('courses.published',"1")->where('courses.sub_cat_id',$val->id) ->groupBy('courses.sub_cat_id');
               
               
                if($startdate!="All Year"){
                    $trainees=$trainees->whereYear('certificates.created_at',$request->years);
                   }
                else{
                    $trainees=$trainees;
                }
                                                                
                $trainees=$trainees->count();


//dd(DB::getQueryLog());


                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->subcategory_name;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['participants'] = $trainees;
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getCategoryCoursesAccess(Request $request)
    {
        
         $departmentid="";
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
    
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }

        $categoryid = base64_decode($request->input('id'));
        

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
                            3=> 'total_courses',
                            4=> 'id',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       /*
        $courses= DB::table("courses")
                    ->select('id as id','title as title')
                    ->where('category_id',$categoryid)
                    ->where('published','1')
                    ->get();
    */
        $coursesarray = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->pluck('courses.id')->toArray();

        
        $coursesaccess = DB::table("order_items")->whereIn('item_id',$coursesarray)->groupBy('item_id')
                        ->pluck('item_id')->toArray();

        $subcat= DB::table("sub_categories")
                ->leftjoin('courses', 'sub_categories.id', '=', 'courses.sub_cat_id')
                ->select('sub_categories.id as id','courses.id as ids', 'sub_categories.name as subcategory_name', DB::raw('count(courses.id) as total_courses'))
                ->where('sub_categories.cat_id',$categoryid)
                ->where('sub_categories.status','1')->where('courses.published','1')
                ->whereIn('courses.id',$coursesaccess)
                ->groupBy('courses.sub_cat_id')
                ->get();
    
       $totalData = count($subcat);
    
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($subcat))
        {

            foreach ($subcat as $val)
            {
                $user=DB::table('courses')->join('order_items', 'order_items.item_id', '=', 'courses.id')->where('courses.published',"1")->where('courses.sub_cat_id',$val->id)->groupBy('courses.sub_cat_id')->count();
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->subcategory_name;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['participants'] = $user;
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getSubCategoryCoursesAccess(Request $request)
    {
        $departmentid="";
        $categoryid = base64_decode($request->input('id'));
        
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
              
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $coursesarray = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->pluck('courses.id')->toArray();

        
        $coursesaccess = DB::table("order_items")->whereIn('item_id',$coursesarray)->groupBy('item_id')
                        ->pluck('item_id')->toArray();

        $courses= DB::table("courses")
                    ->select('id as id','title as title','difficulty_id as difficulty_id')
                    ->where('sub_cat_id',$categoryid)
                    ->whereIn('courses.id',$coursesaccess)
                    ->where('published','1')
                    ->get();
    
       $totalData = count($courses);
    
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {   
               


                $user=DB::table("orders")->join('order_items', 'orders.id', '=', 'order_items.order_id')->where('order_items.item_id',$val->id)->count();

                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['participants'] = $user;
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
                $nestedData['difficulty'] = "Intermediate";
                }else{
                $nestedData['difficulty'] ="Expert";
                }
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
    public function getSubCategoryCourses(Request $request)
    {
        if($request->type==1){ // --------------------------------------------- This Runs for Pan India
            $departmentid="";
            $categoryid = base64_decode($request->input('id'));
            $state_id = $request->stateid;
            if(isset(auth()->user()->id)){
                $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
                if(count($user) > 0){
                    $departmentid = $user[0]->department_id;
                }
            }
            $columns = array( 
                                0 =>'sno', 
                                1 =>'title',
                                2=> 'participants',
                
                            );

            
            $limit = $request->input('length');
            $start = $request->input('start');
            //$order = $columns[$request->input('order.0.column')];
            $dir = $request->input('order.0.dir'); 

        
            $courses= DB::table("courses")
                        ->select('id as id','title as title','difficulty_id as difficulty_id')
                        ->where('sub_cat_id',$categoryid)
                        ->where('published','1')
                        ->get();
            // dd($courses);
            $totalData = count($courses);
        
            $totalFiltered = $totalData; 

            $data = array();
            $i="1";
            if(!empty($courses))
            {

                foreach ($courses as $val)
                {
                    //DB::enableQueryLog();
                    $user = DB::table('courses')
					->join('certificates','courses.id','=','certificates.course_id')
                   // ->join('order_items', 'order_items.item_id', '=', 'courses.id')
                   // ->join('orders','orders.id','=','order_items.order_id')
                    ->join('user_details', 'user_details.user_id', '=', 'certificates.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->join('states','states.id','locations.state_id')
                    ->where('courses.published',"1")->where('courses.id',$val->id);
                    
                    
                    if(!empty($state_id)){
                        $user=$user->Where('states.id',base64_decode($state_id));
                    }
                    if($request->years!="All Year"){
                        $user=$user->whereYear('certificates.created_at',$request->years);
                    }
                    else{
                        $user=$user;
                    }                                         
                    $user=$user->groupBy('courses.id')->count();
                    //dd($user);
                
                    // $user = DB::table('courses')
                    // ->join('order_items', 'order_items.item_id', '=', 'courses.id')
                    // ->join('orders','orders.id','=','order_items.order_id')
                    // ->join('user_details', 'user_details.user_id', '=', 'orders.user_id')
                    // ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    // ->join('states','states.id','locations.state_id')
                    // ->where('courses.published',"1")->where('courses.sub_cat_id',$val->id) ->groupBy('courses.sub_cat_id');


                    
                    //dump(DB::getQueryLog());
                    //$user=DB::table("orders")->join('order_items', 'orders.id', '=', 'order_items.order_id')->where('order_items.item_id',$val->id)->count();
                    
                    $nestedData['sno'] = $i;
                    $nestedData['title'] = $val->title;
                    $nestedData['participants'] = $user;
                    if($val->difficulty_id=="1"){
                    $nestedData['difficulty'] = "Beginner";
                    }elseif($val->difficulty_id=="2"){
                    $nestedData['difficulty'] = "Intermediate";
                    }else{
                    $nestedData['difficulty'] ="Expert";
                    }
                    
                    $data[] = $nestedData;
                    $i++;

                }
            }
            
            $json_data = array(
                        "draw"            => intval($request->input('draw')),  
                        "recordsTotal"    => intval($totalData),  
                        "recordsFiltered" => intval($totalFiltered), 
                        "data"            => $data   
                        );
                
            echo json_encode($json_data);
            
        }
        if($request->type==3){ // --------------------------------------------- This Runs for State
            $departmentid="";
            $categoryid = base64_decode($request->input('id'));
            $state_id = $request->stateid;

            if(isset(auth()->user()->id)){
                $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
                if(count($user) > 0){
                    $departmentid = $user[0]->department_id;
                }
            }
            $columns = array( 
                                0 =>'sno', 
                                1 =>'title',
                                2=> 'participants',
                
                            );

            
            $limit = $request->input('length');
            $start = $request->input('start');
            //$order = $columns[$request->input('order.0.column')];
            $dir = $request->input('order.0.dir'); 

        
            $courses= DB::table("courses")
                        ->select('id as id','title as title','difficulty_id as difficulty_id')
                        ->where('sub_cat_id',$categoryid)
                        ->where('published','1')
                        ->get();
            // dd($courses);
            $totalData = count($courses);
        
            $totalFiltered = $totalData; 

            $data = array();
            $i="1";
            if(!empty($courses))
            {

                foreach ($courses as $val)
                {
                    //DB::enableQueryLog();
                    $user = DB::table('courses')
                   // ->join('order_items', 'order_items.item_id', '=', 'courses.id')
                   // ->join('orders','orders.id','=','order_items.order_id')
				   ->join('certificates','courses.id','=','certificates.course_id')
                    ->join('user_details', 'user_details.user_id', '=', 'certificates.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->join('states','states.id','locations.state_id')
                    ->where('courses.published',"1")->where('courses.id',$val->id)
                    ->where('locations.state_id','!=',44);
                    
                    
                    if(!empty($state_id)){
                        $user=$user->Where('states.id',base64_decode($state_id));
                    }
                    if($request->years!="All Year"){
                        $user=$user->whereYear('certificates.created_at',$request->years);
                    }
                    else{
                        $user=$user;
                    }                                         
                    $user=$user->groupBy('courses.id')->count();
                    //dd($user);
                
                    // $user = DB::table('courses')
                    // ->join('order_items', 'order_items.item_id', '=', 'courses.id')
                    // ->join('orders','orders.id','=','order_items.order_id')
                    // ->join('user_details', 'user_details.user_id', '=', 'orders.user_id')
                    // ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    // ->join('states','states.id','locations.state_id')
                    // ->where('courses.published',"1")->where('courses.sub_cat_id',$val->id) ->groupBy('courses.sub_cat_id');


                    
                    //dump(DB::getQueryLog());
                    //$user=DB::table("orders")->join('order_items', 'orders.id', '=', 'order_items.order_id')->where('order_items.item_id',$val->id)->count();
                    
                    $nestedData['sno'] = $i;
                    $nestedData['title'] = $val->title;
                    $nestedData['participants'] = $user;
                    if($val->difficulty_id=="1"){
                    $nestedData['difficulty'] = "Beginner";
                    }elseif($val->difficulty_id=="2"){
                    $nestedData['difficulty'] = "Intermediate";
                    }else{
                    $nestedData['difficulty'] ="Expert";
                    }
                    
                    $data[] = $nestedData;
                    $i++;

                }
            }
            
            $json_data = array(
                        "draw"            => intval($request->input('draw')),  
                        "recordsTotal"    => intval($totalData),  
                        "recordsFiltered" => intval($totalFiltered), 
                        "data"            => $data   
                        );
                
            echo json_encode($json_data);
            
        }

    }

    public function getHQSubCategoryCourses(Request $request)
    {
        $departmentid="";
        $categoryid = base64_decode($request->input('id'));
        
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
              
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       
        $courses= DB::table("courses")
                    ->select('id as id','title as title','difficulty_id as difficulty_id')
                    ->where('sub_cat_id',$categoryid)
                    ->where('published','1')
                    ->get();

        $nichquserarray = User::join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                        ->where('user_details.department_id',$departmentid)
                        ->where('active', '=', 1)
                        ->where('locations.parent_office_id', '=', 0)
                        ->where('designations.parent_designation_id', '!=', 0)
                        ->groupby('user_details.user_id')
                        ->pluck('user_details.user_id')
                        ->toArray();            
    
        $totalData = count($courses);
    
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                // $trainees=DB::table('course_student')->join('user_details', 'user_details.user_id', '=', 'course_student.user_id')
                //     ->whereIn('course_student.user_id',$nichquserarray)
                //     ->where('course_student.course_id',$val->id)
                //     ->whereYear('course_student.created_at','=',$request->years)
                //     ->groupby('course_student.course_id')
                //     ->count();


                // $user = DB::table('courses')
                // ->join('order_items', 'order_items.item_id', '=', 'courses.id')
                // ->join('orders','orders.id','=','order_items.order_id')
                // ->join('user_details', 'user_details.user_id', '=', 'orders.user_id')
                // ->join('locations', 'locations.id', '=', 'user_details.office_id')
                // ->join('states','states.id','locations.state_id')
                // ->where('courses.published',"1")->where('courses.id',$val->id)
                // ->whereYear('order_items.created_at',$request->years)
                // ->groupBy('courses.id')->count();


                $trainees = DB::table('courses')
                    //->join('order_items', 'order_items.item_id', '=', 'courses.id')
                   // ->join('orders','orders.id','=','order_items.order_id')
				   ->join('certificates','courses.id','=','certificates.course_id')
                    ->join('user_details', 'user_details.user_id', '=', 'certificates.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->join('states','states.id','locations.state_id')
                    ->whereIn('certificates.user_id',$nichquserarray)
                    ->whereYear('certificates.created_at',$request->years)
                    ->where('courses.published',"1")->where('courses.id',$val->id)
                    ->groupBy('courses.sub_cat_id')
                    ->count();

                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['participants'] = $trainees;
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
                $nestedData['difficulty'] = "Intermediate";
                }else{
                $nestedData['difficulty'] ="Expert";
                }
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getNicheSubCategoryCourses(Request $request)
    {
    
        $departmentid="";
        $categoryid = base64_decode($request->input('id'));
        
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
              
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       
        $courses= DB::table("courses")
                    ->select('id as id','title as title','difficulty_id as difficulty_id')
                    ->where('sub_cat_id',$categoryid)
                    ->where('published','1')
                    ->get();
    
       $totalData = count($courses);
    
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
               // DB::enableQueryLog();
                $user=DB::table("certificates")
                ->join('users', 'certificates.user_id', '=', 'users.id')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('states','states.id', '=', 'locations.state_id')->where('course_id',$val->id);
                
                if(!empty($request->division_id)){
                    $user=$user->Where('euft.div_code',base64_decode($request->division_id));
                                           
                }if(!empty($request->designation_id)){
                    $user=$user->Where('user_details.designation_id',base64_decode($request->designation_id));
                                           
                }
              
                if(!empty($request->functionalrole_id)){
                    $user=$user->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                            
                }
                if(!empty($request->state_id)){
                    $user=$user->Where('locations.state_id',base64_decode($request->state_id));
                                            
                }
               
                    if($request->startdate!='All Year'){
                    $user=$user->WhereYear('certificates.created_at',$request->startdate);
                                            
                }
                
                else{
                    $user = $user;
                }
                $user = $user ->count();
//dd(DB::getQueryLog());








                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['participants'] = $user;
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
                $nestedData['difficulty'] = "Intermediate";
                }else{
                $nestedData['difficulty'] ="Expert";
                }
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


//     public function getNicheSubCategoryCoursesstate(Request $request)
//     {
//         $departmentid="";
//         $categoryid = base64_decode($request->input('id'));
        
//         if(isset(auth()->user()->id)){
//             $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
//             if(count($user) > 0){
//                 $departmentid = $user[0]->department_id;
//             }
//         }
//          $columns = array( 
//                             0 =>'sno', 
//                             1 =>'title',
//                             2=> 'participants',
              
//                         );

        
//         $limit = $request->input('length');
//         $start = $request->input('start');
//         //$order = $columns[$request->input('order.0.column')];
//         $dir = $request->input('order.0.dir'); 

       
//         $courses= DB::table("courses")
//                     ->select('id as id','title as title','difficulty_id as difficulty_id')
//                     ->where('sub_cat_id',$categoryid)
//                     ->where('published','1')
//                     ->get();
    
//        $totalData = count($courses);
    
//         $totalFiltered = $totalData; 

//         $data = array();
//         $i="1";
//         if(!empty($courses))
//         {

//             foreach ($courses as $val)
//             {
//                // DB::enableQueryLog();
//                 $user=DB::table("certificates")
//                 ->join('users', 'certificates.user_id', '=', 'users.id')
//                 ->join('user_details', 'user_details.user_id', '=', 'users.id')
//                 ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
//                 ->join('locations', 'user_details.office_id', '=', 'locations.id')
//                 ->join('states','states.id', '=', 'locations.state_id')->where('locations.parent_office_id', '!=' , 0)->where('course_id',$val->id);
                
//                 if(!empty($request->division_id)){
//                     $user=$user->Where('euft.div_code',base64_decode($request->division_id));
                                           
//                 }if(!empty($request->designation_id)){
//                     $user=$user->Where('user_details.designation_id',base64_decode($request->designation_id));
                                           
//                 }
              
//                 if(!empty($request->functionalrole_id)){
//                     $user=$user->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                            
//                 }
//                 if(!empty($request->state_id)){
//                     $user=$user->Where('locations.state_id',base64_decode($request->state_id));
                                            
//                 }
               
//                     if($request->startdate!='All Year'){
//                     $user=$user->WhereYear('certificates.created_at',$request->startdate);
                                            
//                 }
                
//                 else{
//                     $user = $user;
//                 }
//                 $user = $user ->count();
// //dd(DB::getQueryLog());








//                 $nestedData['sno'] = $i;
//                 $nestedData['title'] = $val->title;
//                 $nestedData['participants'] = $user;
//                 if($val->difficulty_id=="1"){
//                 $nestedData['difficulty'] = "Beginner";
//                 }elseif($val->difficulty_id==""){
//                 $nestedData['difficulty'] = "Intermediate";
//                 }else{
//                 $nestedData['difficulty'] ="Expert";
//                 }
                
//                 $data[] = $nestedData;
//                 $i++;

//             }
//         }
          
//         $json_data = array(
//                     "draw"            => intval($request->input('draw')),  
//                     "recordsTotal"    => intval($totalData),  
//                     "recordsFiltered" => intval($totalFiltered), 
//                     "data"            => $data   
//                     );
            
//         echo json_encode($json_data);

//     }




    public function getNicheSubCategoryCoursesstate(Request $request)
    {
        
        $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                           
                            3=>'division',
                            4=>'total_course',
                            5=>'office_name',
                            6=>'id',
                            7=>'attendend',
                        );
                      
        $totalDatauser = DB::table("users")
                            ->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                           
                            ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id,div_name FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->join('states', 'locations.state_id', '=', 'states.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','euft.div_name as division','locations.office_name','states.state')
                            ->where('users.active','1')
                            ->where('locations.state_id','!=',44)
                            ->where('user_details.department_id',$departmentid)
                            ->where('certificates.course_id',$course_id)
                            ->groupBy('user_details.user_id');
                            if(!empty($request->division_id)){
                                $totalDatauser=$totalDatauser->Where('euft.div_code',base64_decode($request->division_id));
                                                       
                            }if(!empty($request->designation_id)){
                                $totalDatauser=$totalDatauser->Where('user_details.designation_id',base64_decode($request->designation_id));
                                                       
                            }
                          
                            if(!empty($request->functionalrole_id)){
                                $totalDatauser=$totalDatauser->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                                        
                            }
                            if(!empty($request->state_id)){
                                $totalDatauser=$totalDatauser->Where('locations.state_id',base64_decode($request->state_id));
                                                        
                            }
                            if($request->startdate!='All Year'){
                                $totalDatauser=$totalDatauser->WhereYear('certificates.created_at',$request->startdate);
                                                        
                            }
                            
                            else{
                                $totalDatauser = $totalDatauser;
                            }
                            $totalDatauser = $totalDatauser->get();


        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                // $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['office_name'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $data[] = $nestedData;
                $i++;
      }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);


    }

    

    public function getNicheSubCategoryCoursehq(Request $request)
    {
        $departmentid="";
        $categoryid = base64_decode($request->input('id'));
        
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
              
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       
        $courses= DB::table("courses")
                    ->select('id as id','title as title','difficulty_id as difficulty_id')
                    ->where('sub_cat_id',$categoryid)
                    ->where('published','1')
                    ->get();
    
       $totalData = count($courses);
    
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
    //DB::enableQueryLog();
                $user=DB::table("certificates")
                ->join('users', 'certificates.user_id', '=', 'users.id')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('states','states.id', '=', 'locations.state_id') ->where('locations.parent_office_id', '=' , 0)->where('course_id',$val->id);
                
                if(!empty($request->division_id)){
                    $user=$user->Where('euft.div_code',base64_decode($request->division_id));
                                           
                }if(!empty($request->designation_id)){
                    $user=$user->Where('user_details.designation_id',base64_decode($request->designation_id));
                                           
                }
              
                if(!empty($request->functionalrole_id)){
                    $user=$user->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                            
                }
                if(!empty($request->state_id)){
                    $user=$user->Where('locations.state_id',base64_decode($request->state_id));
                                            
                }
               
                    if($request->startdate!='All Year'){
                    $user=$user->WhereYear('certificates.created_at',$request->startdate);
                                            
                }
                
                else{
                    $user = $user;
                }
                $user = $user ->count();
//dd(DB::getQueryLog());








                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['participants'] = $user;
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
                $nestedData['difficulty'] = "Intermediate";
                }else{
                $nestedData['difficulty'] ="Expert";
                }
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function getHQNicheSubCategoryCourses(Request $request)
    {
        $departmentid="";
        $categoryid = base64_decode($request->input('id'));
        
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
              
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       
        $courses= DB::table("courses")
                    ->select('id as id','title as title','difficulty_id as difficulty_id')
                    ->where('sub_cat_id',$categoryid)
                    ->where('published','1')
                    ->get();
    
       $totalData = count($courses);
    
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                // $user=DB::table("certificates")
                //         ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
                //         ->join('locations', 'locations.id', '=', 'user_details.office_id')
                //         ->where('locations.parent_office_id',"0")
                //         ->where('course_id',$val->id)->groupby('user_details.user_id')->count();


                        $user=DB::table("certificates")
                        ->join('users', 'certificates.user_id', '=', 'users.id')
                        ->join('user_details', 'user_details.user_id', '=', 'users.id')
                        ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                        ->join('locations', 'user_details.office_id', '=', 'locations.id')
                        
                        ->where('locations.parent_office_id',"0")->where('course_id',$val->id);
                        
                        if(!empty($request->division_id)){
                            $user=$user->Where('euft.div_code',base64_decode($request->division_id));
                                                   
                        }if(!empty($request->designation_id)){
                            $user=$user->Where('user_details.designation_id',base64_decode($request->designation_id));
                                                   
                        }
                      
                        if(!empty($request->functionalrole_id)){
                            $user=$user->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                                    
                        }
                        if(!empty($request->state_id)){
                            $user=$user->Where('locations.state_id',base64_decode($request->state_id));
                                                    
                        }
                        if(!empty($request->startdate)){
                            $user=$user->WhereYear('certificates.created_at',$request->startdate);
                                                    
                        }
                        
                        else{
                            $user = $user;
                        }
                        $user = $user ->count();
        




                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['participants'] = $user;
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
                $nestedData['difficulty'] = "Intermediate";
                }else{
                $nestedData['difficulty'] ="Expert";
                }
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function getNicheCoursesList(Request $request)
    {
        $departmentid="";
        
        
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
              
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        
        $track_id = base64_decode($request->input('track_id'));
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

      // DB::enableQueryLog();
        $courses= DB::table("courses")
                    ->join('sub_categories', 'sub_categories.id', '=', 'courses.sub_cat_id')
                    ->select('courses.id as id','courses.title as title','courses.difficulty_id as difficulty_id')
                    ->where('sub_categories.status',1)
                    ->where('sub_categories.niche_area',1)
                    // ->where('courses.track_id',$track_id)
                    ->where('published','1')
                    ->get();
   // dd(DB::getQueryLog());
       $totalData = count($courses);
    
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
               
              
                $user=DB::table("certificates")
                ->join('users', 'certificates.user_id', '=', 'users.id')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('states','states.id', '=', 'locations.state_id')->where('course_id',$val->id);
                
                if(!empty($request->division_id)){
                    $user=$user->Where('euft.div_code',base64_decode($request->division_id));
                                           
                }if(!empty($request->designation_id)){
                    $user=$user->Where('user_details.designation_id',base64_decode($request->designation_id));
                                           
                }
              
                if(!empty($request->functionalrole_id)){
                    $user=$user->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                            
                }
                if(!empty($request->state_id)){
                    $user=$user->Where('locations.state_id',base64_decode($request->state_id));
                                            
                }
                if($request->startdate!='All Year'){
                    $user=$user->WhereYear('certificates.created_at',$request->startdate);
                                            
                }
                
                else{
                    $user = $user;
                }
                $user = $user ->count();
                

                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['participants'] = $user;
                $nestedData['id'] = base64_encode($val->id);
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
                $nestedData['difficulty'] = "Intermediate";
                }else{
                $nestedData['difficulty'] ="Expert";
                }
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getHQNicheCoursesList(Request $request)
    {
        $departmentid="";
        
        
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
              
                        );
                        
        
        $limit = $request->input('length');
        $start = $request->input('start');
        
        $track_id = base64_decode($request->input('track_id'));
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        

        $courses= DB::table("courses")
                    ->join('sub_categories', 'sub_categories.id', '=', 'courses.sub_cat_id')
                    ->select('courses.id as id','courses.title as title','courses.difficulty_id as difficulty_id')
                    ->where('sub_categories.status',1)
                    ->where('sub_categories.niche_area',1)
                  
                    ->where('published','1')
                    ->get();
    
       $totalData = count($courses);
    
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                
                    $user=DB::table("certificates")
                    ->join('users', 'certificates.user_id', '=', 'users.id')
                    ->join('user_details', 'user_details.user_id', '=', 'users.id')
                    ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->where('locations.parent_office_id',"0")
->where('course_id',$val->id);
                    
                    if(!empty($request->division_id)){
                        $user=$user->Where('euft.div_code',base64_decode($request->division_id));
                                               
                    }if(!empty($request->designation_id)){
                        $user=$user->Where('user_details.designation_id',base64_decode($request->designation_id));
                                               
                    }
                  
                    if(!empty($request->functionalrole_id)){
                        $user=$user->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                                
                    }
                    if(!empty($request->state_id)){
                        $user=$user->Where('locations.state_id',base64_decode($request->state_id));
                                                
                    }
                    if(!empty($request->startdate)){
                        $user=$user->WhereYear('certificates.created_at',$request->startdate);
                                                
                    }
                    
                    else{
                        $user = $user;
                    }
                    $user = $user ->count();

                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['participants'] = $user;
                $nestedData['id'] = base64_encode($val->id);
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
                $nestedData['difficulty'] = "Intermediate";
                }else{
                $nestedData['difficulty'] ="Expert";
                }
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
    


    public function getNicheCourseshqUserList(Request $request)
    {
     
        $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                           
                            3=>'division',
                            4=>'total_course',
                            5=>'office_name',
                            6=>'id',
                            7=>'attendend',
                        );
                    //    DB::enableQueryLog();
        $totalDatauser = DB::table("users")
                            ->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                           
                            ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id,div_name FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','euft.div_name as division','locations.office_name')
                            ->where('users.active','1')
                            ->where('locations.parent_office_id',"0")
                            ->where('user_details.department_id',$departmentid)
                            ->where('certificates.course_id',$course_id)
                            ->groupBy('user_details.user_id');
                            if(!empty($request->division_id)){
                                $totalDatauser=$totalDatauser->Where('euft.div_code',base64_decode($request->division_id));
                                                       
                            }if(!empty($request->designation_id)){
                                $totalDatauser=$totalDatauser->Where('user_details.designation_id',base64_decode($request->designation_id));
                                                       
                            }
                          
                            if(!empty($request->functionalrole_id)){
                                $totalDatauser=$totalDatauser->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                                        
                            }
                            if(!empty($request->state_id)){
                                $totalDatauser=$totalDatauser->Where('locations.state_id',base64_decode($request->state_id));
                                                        
                            }
                            if(!empty($request->startdate)){
                                $totalDatauser=$totalDatauser->WhereYear('certificates.created_at',$request->startdate);
                                                        
                            }
                            
                            else{
                                $totalDatauser = $totalDatauser;
                            }
                            $totalDatauser = $totalDatauser->get();
//dd(DB::getQueryLog());

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                // $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                $data[] = $nestedData;
                $i++;
      }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getNicheCoursesUserList(Request $request)
    {
     
        $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                           
                            3=>'division',
                            4=>'total_course',
                            5=>'office_name',
                            6=>'id',
                            7=>'attendend',
                        );
                      
        $totalDatauser = DB::table("users")
                            ->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                           
                            ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id,div_name FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->join('states', 'locations.state_id', '=', 'states.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','euft.div_name as division','locations.office_name','states.state')
                            ->where('users.active','1')
                            ->where('user_details.department_id',$departmentid)
                            ->where('certificates.course_id',$course_id)
                            ->groupBy('user_details.user_id');
                            if(!empty($request->division_id)){
                                $totalDatauser=$totalDatauser->Where('euft.div_code',base64_decode($request->division_id));
                                                       
                            }if(!empty($request->designation_id)){
                                $totalDatauser=$totalDatauser->Where('user_details.designation_id',base64_decode($request->designation_id));
                                                       
                            }
                          
                            if(!empty($request->functionalrole_id)){
                                $totalDatauser=$totalDatauser->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                                        
                            }
                            if(!empty($request->state_id)){
                                $totalDatauser=$totalDatauser->Where('locations.state_id',base64_decode($request->state_id));
                                                        
                            }
                            if($request->startdate!='All Year'){
                                $totalDatauser=$totalDatauser->WhereYear('certificates.created_at',$request->startdate);
                                                        
                            }
                            
                            else{
                                $totalDatauser = $totalDatauser;
                            }
                            $totalDatauser = $totalDatauser->get();


        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                // $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['office_name'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $data[] = $nestedData;
                $i++;
      }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getNicheUserList(Request $request)
    {
      
        $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );
        $totalnicheareacat = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->pluck('id')->toArray();

        $totalnicheareauserlist = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacat)->where('published','1')->pluck('id')->toArray();
      //  DB::enableQueryLog();
        $totalnicheareausercountlist = DB::table("certificates")
        ->join('users', 'certificates.user_id', '=', 'users.id')
        ->join('user_details', 'user_details.user_id', '=', 'users.id')
        ->join('locations', 'user_details.office_id', '=', 'locations.id')
        ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
        ->whereIn('certificates.course_id',$totalnicheareauserlist);
        

        if(!empty($request->division_id)){
            $totalnicheareausercountlist=$totalnicheareausercountlist->Where('emp_user_function.div_code',base64_decode($request->division_id));
                                   
        }if(!empty($request->designation_id)){
            $totalnicheareausercountlist=$totalnicheareausercountlist->Where('user_details.designation_id',base64_decode($request->designation_id));
                                   
        }
      
        if(!empty($request->functionalrole_id)){
            $totalnicheareausercountlist=$totalnicheareausercountlist->Where('emp_user_function.function_as_id',base64_decode($request->functionalrole_id));
                                    
        }
        if(!empty($request->state_id)){
            $totalnicheareausercountlist=$totalnicheareausercountlist->Where('locations.state_id',base64_decode($request->state_id));
                                    
        }
        if($request->startdate!='All Year'){
            $totalnicheareausercountlist=$totalnicheareausercountlist->whereYear('certificates.created_at',$request->startdate);       
                  
        }
        $totalnicheareausercountlist=$totalnicheareausercountlist->groupBy('certificates.user_id')->pluck('certificates.user_id')->toArray();  
   // dd(DB::getQueryLog());
    //    DB::enableQueryLog();
        $totalDatauser = DB::table("users")
                            ->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            // ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            // ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join(DB::raw("(SELECT empcode,function_as,div_code,div_name,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->join('states', 'locations.state_id', '=', 'states.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->join('courses', 'courses.id', '=', 'certificates.course_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','euft.div_name as division','locations.office_name','states.state')
                            ->where('users.active','1')
                            ->where('user_details.department_id',$departmentid)
                            ->whereIn('users.id',$totalnicheareausercountlist)
                            ->groupBy('users.id')->get();
                            

                            
                           
                            
// dd(DB::getQueryLog());

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $coursecompleted = DB::table("certificates")->whereIn('course_id',$totalnicheareauserlist)->where('user_id',$val->id);
                if($request->startdate!='All Year'){
                    $coursecompleted=$coursecompleted->whereYear('certificates.created_at',$request->startdate); 
                                                    
                       }
                       $coursecompleted=$coursecompleted->count();
                $othercoursecompleted = DB::table("certificates")->where('user_id',$val->id);
                if($request->startdate!='All Year'){
                    $othercoursecompleted=$othercoursecompleted->whereYear('certificates.created_at',$request->startdate); 
                                                    
                       }
                       $othercoursecompleted=$othercoursecompleted->count();
                
                       
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                // $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['office_name'] = $val->state;
                $nestedData['total_courses'] = $coursecompleted;
                $nestedData['other_courses'] = $othercoursecompleted-$coursecompleted;
                $nestedData['id'] = base64_encode($val->id);
                $data[] = $nestedData;
                $i++;
      }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getNicheCourseUserList(Request $request)
    {
        
        $departmentid="";
        
        
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
              
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        
        $user_id = base64_decode($request->input('id'));
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $totalnicheareacat = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->pluck('id')->toArray();
//DB::enableQueryLog();
        $courses= DB::table("courses")
                    ->join('certificates', 'certificates.course_id', '=', 'courses.id')
                    ->select('courses.id as id','courses.title as title','courses.difficulty_id as difficulty_id')
                    ->where('certificates.user_id',$user_id)
                    ->whereIn('courses.sub_cat_id',$totalnicheareacat)
                    ->where('courses.published',1);
                    
            if($request->startdate!='All Year'){
    $courses=$courses->WhereYear('certificates.created_at',$request->startdate);
                            }
             $courses=$courses->get();
//dd(DB::getQueryLog());
       $totalData = count($courses);
    
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                

                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['id'] = base64_encode($val->id);
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
                $nestedData['difficulty'] = "Intermediate";
                }else{
                $nestedData['difficulty'] ="Expert";
                }
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    /////////////////////Top courses///////////////////////////////////

    public function getTopCoursesData(Request $request)
    {
         $departmentid="";
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
    
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'Title',
                            2=> 'Difficulty',
                            3=> 'Completed',
                            4=> 'id',
                            
                        );

         
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

            $certificat = DB::table('certificates')->select('course_id')->groupBy('course_id')->where('status','1')->limit(10)->get();
            $trcourse_ids = array();
            foreach ($certificat as $val) {
                $trcourse_ids[]=$val->course_id;
            }
            
            $courses  = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->join('order_items','order_items.item_id','=','courses.id')
                            ->join('categories','categories.id','=','courses.category_id')
                            ->select('courses.title','courses.id','courses.difficulty_id')
                            ->groupBy('order_items.item_id')
                            ->whereIn('courses.id', $trcourse_ids)
                            ->where('course_department.department_id',$departmentid)
                            ->where('courses.published', '1')
                            ->where('categories.track_id',$track_id)
                            ->get();



        $totalData = count($courses);
        $totalFiltered = $totalData;

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                $usercomplete=DB::table('certificates')->where('course_id',$val->id)->count();
                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
                $nestedData['difficulty'] = "Intermediate";
                }else{
                $nestedData['difficulty'] ="Expert";
                }
                $nestedData['completed'] = $usercomplete;
                $nestedData['id'] = base64_encode($val->id);
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

  ///////////////////Total Live User////////////////////////////////
    public function getLiveUserData(Request $request)
    {
        $departmentid="";

       
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );

        $totalDatauser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','department_role.role_name as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('users.user_login','1')
                            ->where('user_details.department_id',$departmentid)
                            ->groupBy('users.id')->get();
                            


        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                if($val->ttraining==""){
                $nestedData['attendend'] = "0";
                }else{
                $nestedData['attendend'] = $val->ttraining;
        }
                $data[] = $nestedData;
                $i++;
      }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

  ///////////////////Total Live User By State////////////////////////////////
  public function getLiveUserStateData(Request $request)
    {
        $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );

        $totalDatauser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','department_role.role_name as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('users.user_login','1')
                            ->where('user_details.department_id',$departmentid)
                            ->where('locations.parent_office_id', '!=' , 0)->groupBy('users.id')->get();
                            


        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                if($val->ttraining==""){
                $nestedData['attendend'] = "0";
                }else{
                $nestedData['attendend'] = $val->ttraining;
                }
                $data[] = $nestedData;
                $i++;
      }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    /////////////////////Total User///////////////////////////////////

    public function getTotaluserData(Request $request)
    {
        $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
         
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );

        $query5 = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','department_role.role_name as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->groupBy('users.id');
                            if(!empty($request->input('state_id'))){
                              $nicetotaluser=$query5->Where('locations.state_id',$stateid)
                                          ->get();
                            }if(!empty($request->input('division_id'))){
                                $nicetotaluser=$query5->Where('user_details.organisationaldept_id',$divisionid)
                                                        ->get();
                            }if(!empty($request->input('designation_id'))){
                                $nicetotaluser=$query5->Where('user_details.designation_id',$designationid)
                                                        ->get();
                            }
                            if(!empty($request->input('functionalrole_id'))){
                                $nicetotaluser=$query5->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        ->get();
                            }if(!empty($request->input('user_id'))){
                                $nicetotaluser=$query5->Where('user_details.user_id',$userid)
                                                        ->get();
                            }else{
                              $nicetotaluser = $query5->get();
                            }


        $totalData=count($nicetotaluser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $activeuser=$nicetotaluser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                if($val->ttraining==""){
                $nestedData['attendend'] = "0";
                }else{
                $nestedData['attendend'] = $val->ttraining;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

  /////////////////////Total User By State///////////////////////////////////

    public function getTotaluserStateData(Request $request)
    {
        $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
         
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );

       $query5 = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','department_role.role_name as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
                            ->where('locations.parent_office_id', '!=' , 0)->groupBy('users.id');
                            if(!empty($request->input('state_id'))){
                              $nicetotaluserstate=$query5->Where('locations.state_id',$stateid)
                                          ->get();
                            }if(!empty($request->input('division_id'))){
                                $nicetotaluserstate=$query5->Where('user_details.organisationaldept_id',$divisionid)
                                                        ->get();
                            }if(!empty($request->input('designation_id'))){
                                $nicetotaluserstate=$query5->Where('user_details.designation_id',$designationid)
                                                        ->get();
                            }
                            if(!empty($request->input('functionalrole_id'))){
                                $nicetotaluserstate=$query5->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        ->get();
                            }if(!empty($request->input('user_id'))){
                                $nicetotaluserstate=$query5->Where('user_details.user_id',$userid)
                                                        ->get();
                            }else{
                              $nicetotaluserstate = $query5->get();
                            }


        $totalData=count($nicetotaluserstate);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       $activeuser=$nicetotaluserstate;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                if($val->ttraining==""){
                  $nestedData['attendend'] = "0";
                }else{
                  $nestedData['attendend'] = $val->ttraining;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    /////////////////////Active User///////////////////////////////////

    public function getActiveuserData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $activeusers = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
              
                            ->select('users.id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','department_role.role_name as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"))
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
                            ->groupBy('users.id');
                            if(!empty($request->input('state_id'))){
                                    $totalDatauser=$activeusers->Where('state_id',$stateid)
                                                    ->get();
                            }if(!empty($request->input('division_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.organisationaldept_id',$divisionid)
                                                        ->get();
                            }if(!empty($request->input('user_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.user_id',$userid)
                                                                ->get();
                                
                            }if(!empty($request->input('designation_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.designation_id',$designationid)
                                                                ->get();
                                
                            }if(!empty($request->input('functionalrole_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.organisationaldept_role',$functionalroleid)
                                                            ->get();
                            }else{
                                $totalDatauser=$activeusers->get();
                            }


        $totalData = count($totalDatauser);
        $totalFiltered = $totalData; 
        $activeuser=$totalDatauser;
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
 /////////////////////Active User///////////////////////////////////

    public function getActiveuserStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $activeusers = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
              
                            ->select('users.id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','department_role.role_name as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
                            ->where('locations.parent_office_id', '!=' , 0)->groupBy('users.id');
                            if(!empty($request->input('state_id'))){
                                    $totalDatauser=$activeusers->Where('state_id',$stateid)
                                                    ->get();
                            }if(!empty($request->input('division_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.organisationaldept_id',$divisionid)
                                                        ->get();
                            }if(!empty($request->input('user_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.user_id',$userid)
                                                                ->get();
                                
                            }if(!empty($request->input('designation_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.designation_id',$designationid)
                                                                ->get();
                                
                            }if(!empty($request->input('functionalrole_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.organisationaldept_role',$functionalroleid)
                                                            ->get();
                            }else{
                                $totalDatauser=$activeusers->get();
                            }


        $totalData = count($totalDatauser);
        $totalFiltered = $totalData; 
        $activeuser=$totalDatauser;
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                if($val->ttraining==""){
                $nestedData['attendend'] = "0";
                }else{
                $nestedData['attendend'] = $val->ttraining;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


     /////////////////////TopCourses///////////////////////////////////

    public function getTopCourses(Request $request)
    {
         $departmentid="";

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'courses',
                            2=> 'process',
                            3=> 'completed',
              
                            
                        );

        $totalData = "5";
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       // $t=DB::select('EXEC dashboard_total_participands_by_category');
        //$fun=DB::table("courses")->join('order_items', 'order_items.item_id', '=', 'courses.id')->select(DB::raw('count(total_user) as total'),$t('') as )->where('courses.published','1')->where('courses.category_id','1')->groupBy('courses.category_id')->get();
        //DB::select('CALL dashboard_total_participands_by_category("categories.id")  as participands'
        //dd($fun);
        $topcourse=DB::table("certificates")->join('courses', 'certificates.course_id', '=', 'courses.id')->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('courses.published','1')->groupBy('certificates.course_id')->limit('10')->get();

        $topcoursecount=DB::table("certificates")->join('courses', 'certificates.course_id', '=', 'courses.id')->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('courses.published','1')->groupBy('certificates.course_id')->limit('10')->get();

       
        $data = array();
        $i="1";
        if(!empty($topcourse))
        {

            foreach ($topcourse as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['courses'] = $val->title;
                $nestedData['process'] =$topcoursecount;
                $nestedData['completed'] = "5";
                
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }






    // public function getUserCourses(Request $request)
    // {
    //  $year= $request->year;
   
    //     $departmentid="";
    //     $sdate="";
    //     $edate="";
            

    //     if(!empty($request->input('division_id'))){
    //         $divisionid=base64_decode($request->input('division_id'));
    //     }else{
    //         $divisionid="0";
    //     }

    //     if(!empty($request->input('state_id'))){
    //         $stateid=base64_decode($request->input('state_id'));
    //     }else{
    //         $stateid="0";
    //     }

    //     if(!empty($request->input('designation_id'))){
    //         $designationid=base64_decode($request->input('designation_id'));
    //     }else{
    //         $designationid="0";
    //     }

    //     if(!empty($request->input('functionalrole_id'))){
    //         $functionalroleid=base64_decode($request->input('functionalrole_id'));
    //     }else{
    //         $functionalroleid="0";
    //     }

    //     if(!empty($request->input('user_id'))){
    //         $userid=base64_decode($request->input('user_id'));
    //     }else{
    //         $userid="0";
    //     }

    //     $usercourseid = base64_decode($request->input('id'));
        

    //     if(isset(auth()->user()->id)){
    //         $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
    //         if(count($user) > 0){
                
    //             $departmentid = $user[0]->department_id;
                
    //         }
    //     }
    //      $columns = array( 
    //                         0 =>'sno', 
    //                         1 =>'title',
    //                         2=> 'participants',
                            
    //                     );

        
    //     $limit = $request->input('length');
    //     $start = $request->input('start');
    //     //$order = $columns[$request->input('order.0.column')];
    //     $dir = $request->input('order.0.dir'); 


    //     $courses= DB::table("orders")
    //             ->join('order_items', 'orders.id', '=', 'order_items.order_id')
    //             ->join('courses', 'order_items.item_id', '=', 'courses.id')
    //             ->join('categories', 'categories.id', '=', 'courses.category_id')
    //             ->join('tracks', 'tracks.id', '=', 'categories.track_id')
    //             ->select('courses.id as id','courses.title as title','courses.difficulty_id as difficulty_id','tracks.name as name')->where('orders.user_id',$usercourseid)
    //             ->groupBy('courses.id')->where('courses.published','1')->whereYear('order_items.created_at', '=', $year)->get();
          
    //             $date = Carbon::now()->format('Y-m-d');
      
    //     // $training= DB::table("crttrainings")
    //     //         //->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
    //     //         //->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
    //     //         ->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
    //     //         ->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
    //     //         /*->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
    //     //         ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
    //     //         ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
    //     //         ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
    //     //         ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
    //     //         ->join('states', 'locations.state_id', '=', 'states.id')
    //     //         ->join('years', 'crttrainings.year_id', '=', 'years.id')
    //     //         ->select('crttrainings.id','crttrainings.training_type', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )*/
    //     //         ->whereDate('crttrainings.end_date', '>', $date)
    //     //         ->where('crttrainings.department_id',$departmentid)
    //     //         ->where('crttrainings.status','1')
    //     //         ->where('final_office_order_user.user_id',$usercourseid)->groupBy('crttrainings.id')->get();
    //     //         //dd(count($training));



    //             $training=DB::select("select `crttrainings`.`id`,`venues`.`address` as address, `crttrainings`.`title`,`crttrainings`.`training_type`, `crttrainings`.`state_id`, `crttrainings`.`venue_id`, `crttrainings`.`training_for`,  `states`.`state`, `crttrainings`.`start_date`, `crttrainings`.`end_date`, `years`.`year`, `categories`.`name` from `crttrainings`
    //             inner join attendances a on a.training_id=crttrainings.id
    //             inner join attendances_history ah on a.id=ah.attendance_id
    //             inner join `venues` on `crttrainings`.`venue_id` = `venues`.`id` 
    //             inner join `states` on `crttrainings`.`state_id` = `states`.`id`
    //             inner join `years` on `crttrainings`.`year_id` = `years`.`id`
    //             inner join `crt_designations` on `crt_designations`.`crt_id` = `crttrainings`.`id`
    //             inner join `designations` on `crt_designations`.`designation_id` = `designations`.`id` 
    //             inner join `user_details` on `crt_designations`.`designation_id` = `user_details`.`designation_id`
    //             inner join `categories` on `categories`.`id` = `crttrainings`.`category_id` 
    //             where  `crttrainings`.`department_id` = $departmentid and `crttrainings`.`status` = 1 and ah.user_id=$usercourseid group by `crttrainings`.`id`");



       

    //     $totalData = count($courses);
    //     $totalFiltered = $totalData; 

    //     $data = array();
    //     $i="1";
    //     if(!empty($courses))
    //     {

    //         foreach ($courses as $val)
    //         {
    //             $certificat = DB::table('certificates')->where('user_id',$usercourseid)->where('course_id',$val->id)->where('status','1')->groupBy('course_id')->count();

    //             $chapters = DB::table('chapter_students')->where('user_id',$usercourseid)->where('course_id',$val->id)->groupBy('course_id','user_id')->count();
                
    //             $nestedData['sno'] = $i;
    //             $nestedData['title'] = $val->title;
    //             $nestedData['name'] = $val->name;
    //             if($val->difficulty_id=="1"){
    //             $nestedData['difficulty'] = "Beginner";
    //             }elseif($val->difficulty_id==""){
    //             $nestedData['difficulty'] = "Intermediate";
    //             }else{
    //             $nestedData['difficulty'] ="Expert";
    //             }
    //             if($chapters>0){
    //                 if($certificat=="1"){
    //                     $nestedData['process'] = "-";
    //                 }else{
    //                     $nestedData['process'] = "Yes";
    //                 }   
    //             }else{
    //                 $nestedData['process'] = "-";
    //             } 
                
    //             if($certificat=="1"){
    //                 $nestedData['completed'] = "Yes";
    //             }else{
    //                 $nestedData['completed'] = "-";
    //             }

    //             if($chapters>0){
    //                 $nestedData['notstart'] = "-";
    //             }else{
    //                 if($certificat=="1"){
    //                     $nestedData['notstart'] = "-";
    //                 }else{
    //                     $nestedData['notstart'] = "Yes";
    //                 }
    //             }
    //             $data[] = $nestedData;
    //             $i++;

    //         }
    //     }
    // $data2 = array();
    // $j="1";
    // if(!empty($training))
    //     {

    //         foreach ($training as $vals)
    //         {
    //             $nestedDatas['tsno'] = $j;
    //             $nestedDatas['ttitle'] = $vals->title;
    //             $nestedDatas['training_for'] = $vals->training_for;
    //             if($vals->training_type=="6"){
    //                 $nestedDatas['training_type'] = "CRT Training";
    //             }elseif($vals->training_type=="3"){
    //                 $nestedDatas['training_type'] = "Executive Briefings";
    //             }else{
    //                 $nestedDatas['training_type'] = "Seminar";
    //             }
    //             $nestedDatas['tfyear'] = $vals->year;
    //             $nestedDatas['tduration'] = date("d-m-Y", strtotime($vals->start_date))." - ".date("d-m-Y", strtotime($vals->end_date));
    //             $nestedDatas['taddress'] = $vals->address;
    //             $nestedDatas['tstate'] = $vals->state;
    //             $nestedDatas['tcategories'] = $vals->name;
    //             $nestedDatas['tlevel'] = $vals->name;
    //             // if($vals->nominated==""){
    //             //     $nestedDatas['Total_Nominated'] = "0";
    //             // }else{
    //             //     $nestedDatas['Total_Nominated'] = $vals->nominated;
    //             // }
    //             $nestedDatas['Total_Nominated'] = $vals->year;

    //             $data2[] = $nestedDatas;
    //             $j++;

    //         }
    //     }
    //     $json_data = array(
    //                 "draw"            => intval($request->input('draw')),  
    //                 "recordsTotal"    => intval($totalData),  
    //                 "recordsFiltered" => intval($totalFiltered), 
    //                 "data"            => $data,
    //                 "data2"            => $data2   
    //                 );
            
    //     echo json_encode($json_data);

    // }


    public function getUserCourses(Request $request)
    {

        $year= $request->year;
        $departmentid="";
        $sdate="";
        $edate="";
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }

        $usercourseid = base64_decode($request->input('id'));
        

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
                            
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 


                 $courses= DB::table("orders")
                ->join('order_items', 'orders.id', '=', 'order_items.order_id')
                ->join('courses', 'order_items.item_id', '=', 'courses.id')
                ->join('categories', 'categories.id', '=', 'courses.category_id')
                ->join('tracks', 'tracks.id', '=', 'categories.track_id')
                ->select('courses.id as id','courses.title as title','courses.difficulty_id as difficulty_id','tracks.name as name')->where('orders.user_id',$usercourseid)
                ->groupBy('courses.id')->where('courses.published','1')->whereYear('orders.created_at', '=', $year)->get();
               
                $date = Carbon::now()->format('Y-m-d');
      
                $training = DB::table('crttrainings')->join('attendances','attendances.training_id','=','crttrainings.id')
                            ->join('attendances_history','attendances.id','=','attendances_history.attendance_id')
                            ->join('venues','crttrainings.venue_id','=','venues.id')
                            ->join('states','crttrainings.state_id','=','states.id')
                            ->join('years','crttrainings.year_id','=','years.id')
                            ->join('crt_designations','crt_designations.crt_id','=','crttrainings.id')
                            ->join('user_details','crt_designations.designation_id','=','user_details.designation_id')
                            ->join('categories','categories.id','=','crttrainings.category_id')
                            ->where('crttrainings.department_id',$departmentid)
                            ->where('crttrainings.status',1)
                            ->where('attendances_history.user_id',$usercourseid)
                            ->groupBy('crttrainings.id')
                            ->get();

        $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        $nestedData['completed_courses'] = 0;
        $nestedData['registered_courses'] = 0;
        $nestedData['progress_courses'] = 0;
        $course_registered_count = 0;
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                $certificat = DB::table('certificates')->where('user_id',$usercourseid)->where('course_id',$val->id)->where('status','1')->groupBy('course_id')->count();

                $chapters = DB::table('chapter_students')->where('user_id',$usercourseid)->where('course_id',$val->id)->groupBy('course_id','user_id')->count();
                
               
                $nestedData['registered_courses'] += 1;
                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['name'] = $val->name;
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
                $nestedData['difficulty'] = "Intermediate";
                }else{
                $nestedData['difficulty'] ="Expert";
                }
                if($chapters>0){
                    if($certificat=="1"){
                        $nestedData['process'] = "-";
                    }else{
                        $nestedData['process'] = "Yes";
                        $nestedData['progress_courses'] += 1;
                    }   
                }else{
                    $nestedData['process'] = "-";
                } 
                
                if($certificat=="1"){
                    $nestedData['completed'] = "Yes";
                    $nestedData['completed_courses'] += 1;
                   
                }else{
                    $nestedData['completed'] = "-";
                }

                if($chapters>0){
                    $nestedData['notstart'] = "-";
                }else{
                    if($certificat=="1"){
                        $nestedData['notstart'] = "-";
                    }else{
                        $nestedData['notstart'] = "Yes";
                    }
                }
                $data[] = $nestedData;
                $i++;

            }
        }
    $data2 = array();
    $j="1";
    $index = count($data);
    $index = $index -1;
    $data[$index]['completed_trainings'] = 0;
    if(!empty($training))
        {

            foreach ($training as $vals)
            {
                $nestedDatas['tsno'] = $j;
                $nestedDatas['ttitle'] = $vals->title;
                $nestedDatas['training_for'] = $vals->training_for;
                if($vals->training_type=="6"){
                    $nestedDatas['training_type'] = "CRT Training";
                }elseif($vals->training_type=="3"){
                    $nestedDatas['training_type'] = "Executive Briefings";
                }else{
                    $nestedDatas['training_type'] = "Seminar";
                }
                $nestedDatas['tfyear'] = $vals->year;
                $nestedDatas['tduration'] = date("d-m-Y", strtotime($vals->start_date))." - ".date("d-m-Y", strtotime($vals->end_date));
                $nestedDatas['taddress'] = $vals->address;
                $nestedDatas['tstate'] = $vals->state;
                $nestedDatas['tcategories'] = $vals->name;
                $nestedDatas['tlevel'] = $vals->name;
               
                $nestedDatas['Total_Nominated'] = $vals->year;
                $data[$index]['completed_trainings'] += 1;
                $data2[] = $nestedDatas;
                $j++;
                
            }
        }

        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data,
                    "data2"            => $data2   
                    );
            
        echo json_encode($json_data);

    }



//     public function getUserCourses(Request $request)
//     {
//         $startdate=$request->input('year');
     
//          $departmentid=1;


//         $sdate="";
//     $edate="";
            

 
//         $usercourseid = base64_decode($request->input('id'));
        

//         if(isset(auth()->user()->id)){
//             $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
//             if(count($user) > 0){
                
//                 $departmentid = $user[0]->department_id;
                
//             }
//         }
//          $columns = array( 
//                             0 =>'sno', 
//                             1 =>'title',
//                             2=> 'participants',
                            
//                         );

        
//         $limit = $request->input('length');
//         $start = $request->input('start');
//         //$order = $columns[$request->input('order.0.column')];
//         $dir = $request->input('order.0.dir'); 
// DB::enableQueryLog();
  
//         $courses= DB::table("orders")
//                 ->join('order_items', 'orders.id', '=', 'order_items.order_id')
//                 ->join('courses', 'order_items.item_id', '=', 'courses.id')
//                 ->join('categories', 'categories.id', '=', 'courses.category_id')
//                 ->join('tracks', 'tracks.id', '=', 'categories.track_id')
//                 ->select('courses.id as id','courses.title as title','courses.difficulty_id as difficulty_id','tracks.name as name')->where('orders.user_id',$usercourseid)
//                 ->groupBy('courses.id')->where('courses.published','1')
//                 ->whereYear('orders.created_at', '>=',$startdate)
//                 ->get();
//          dd(DB::getQueryLog());
//         $training= DB::table("crttrainings")
//             ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
//             ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
//             ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
//             ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
//             ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
//             ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
//             ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
//             ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
//             ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
//             ->join('states', 'locations.state_id', '=', 'states.id')
//             ->join('years', 'crttrainings.year_id', '=', 'years.id')
//             ->select('crttrainings.id','crttrainings.training_type', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
//             ->whereDate('crttrainings.end_date', '<', Carbon::now())
//             ->where('crttrainings.department_id',$departmentid)
//             ->where('crttrainings.status','1')
//             ->where('final_office_order_user.user_id',$usercourseid)->groupBy('crttrainings.id')->get();
        

//         //dd($certificat);
//         //dd($courses);

//         $totalData = count($courses);
//         $totalFiltered = $totalData; 

//         $data = array();
//         $i="1";
//         if(!empty($courses))
//         {

//             foreach ($courses as $val)
//             {
//                 $certificat = DB::table('certificates')->where('user_id',$usercourseid)->where('course_id',$val->id)->where('status','1')->groupBy('course_id')->count();

//                 $chapters = DB::table('chapter_students')->where('user_id',$usercourseid)->where('course_id',$val->id)->groupBy('course_id','user_id')->count();
//                 //dd($chapters);
//                 $nestedData['sno'] = $i;
//                 $nestedData['title'] = $val->title;
//                 $nestedData['name'] = $val->name;
//                 if($val->difficulty_id=="1"){
//                 $nestedData['difficulty'] = "Beginner";
//                 }elseif($val->difficulty_id==""){
//                 $nestedData['difficulty'] = "Intermediate";
//                 }else{
//                 $nestedData['difficulty'] ="Expert";
//                 }
//                 if($chapters>0){
                    
//                     if($certificat=="1"){
//                         $nestedData['process'] = "-";
//                     }else{
//                         $nestedData['process'] = "Yes";
//                     }   
//                     //$nestedData['process'] = "Yes";
//                 }else{
//                     $nestedData['process'] = "-";
//                 } 

//                 if($certificat=="1"){
//                     $nestedData['completed'] = "Yes";
//                 }else{
//                     $nestedData['completed'] = "-";
//                 }

//                 if($chapters>0){
//                     $nestedData['notstart'] = "-";
//                 }else{
//                     if($certificat=="1"){
//                         $nestedData['notstart'] = "-";
//                     }else{
//                         $nestedData['notstart'] = "Yes";
//                     }
//                 }
//                 $data[] = $nestedData;
//                 $i++;

//             }
//         }
//     $data2 = array();
//     $j="1";
//     if(!empty($training))
//         {

//             foreach ($training as $vals)
//             {
//                 $nestedDatas['tsno'] = $j;
//                 $nestedDatas['ttitle'] = $vals->title;
//                 $nestedDatas['training_for'] = $vals->training_for;
//                 if($vals->training_type=="6"){
//                 $nestedDatas['training_type'] = "CRT Training";
//                 }elseif($vals->training_type=="3"){
//                 $nestedDatas['training_type'] = "Executive Briefings";
//                 }else{
//                 $nestedDatas['training_type'] = "Seminar";
//                 }
        
        
//                 $nestedDatas['tfyear'] = $vals->year;
//                 $nestedDatas['tduration'] = date("d-m-Y", strtotime($vals->start_date))." - ".date("d-m-Y", strtotime($vals->end_date));
//                 $nestedDatas['taddress'] = $vals->address;
//                 $nestedDatas['tstate'] = $vals->state;
//                 $nestedDatas['tcategories'] = $vals->name;
//                 $nestedDatas['tlevel'] = $vals->designation;
//                 if($vals->nominated==""){
//                 $nestedDatas['Total_Nominated'] = "0";
//                 }else{
//                 $nestedDatas['Total_Nominated'] = $vals->nominated;
//                 }
//                         $data2[] = $nestedDatas;
//                         $j++;

//                     }
//                 }
          
//                 $json_data = array(
//                     "draw"            => intval($request->input('draw')),  
//                     "recordsTotal"    => intval($totalData),  
//                     "recordsFiltered" => intval($totalFiltered), 
//                     "data"            => $data,
//                     "data2"            => $data2   
//                     );
            
//         echo json_encode($json_data);

//     }

    public function getHQUserCourses(Request $request)
    {
        $year= $request->year;
         $departmentid="";


        $sdate="";
    $edate="";
            

       

        $usercourseid = base64_decode($request->input('id'));
        

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
                            
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       
        

                
        $courses= DB::table("orders")
        ->join('order_items', 'orders.id', '=', 'order_items.order_id')
        ->join('courses', 'order_items.item_id', '=', 'courses.id')
        ->join('categories', 'categories.id', '=', 'courses.category_id')
        ->join('tracks', 'tracks.id', '=', 'categories.track_id')
        ->select('courses.id as id','courses.title as title','courses.difficulty_id as difficulty_id','tracks.name as name')->where('orders.user_id',$usercourseid)
        ->where('courses.published','1')->whereYear('order_items.created_at', '=', $year)->groupBy('courses.id')->get();
  
        $date = Carbon::now()->format('Y-m-d');

        // $training= DB::table("crttrainings")
        //     ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
        //     ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
        //     ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
        //     ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
        //     ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
        //     ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        //     ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        //     ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        //     ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        //     ->join('states', 'locations.state_id', '=', 'states.id')
        //     ->join('years', 'crttrainings.year_id', '=', 'years.id')
        //     ->select('crttrainings.id','crttrainings.training_type', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
        //     ->whereDate('crttrainings.end_date', '<', Carbon::now())
        //     ->where('crttrainings.department_id',$departmentid)
        //     ->where('crttrainings.status','1')
        //     ->where('final_office_order_user.user_id',$usercourseid)->groupBy('crttrainings.id')->get();
        

            $training=DB::select("select `crttrainings`.`id`,`venues`.`address` as address, `crttrainings`.`title`,`crttrainings`.`training_type`, `crttrainings`.`state_id`, `crttrainings`.`venue_id`, `crttrainings`.`training_for`,  `states`.`state`, `crttrainings`.`start_date`, `crttrainings`.`end_date`, `years`.`year`, `categories`.`name` from `crttrainings`
            inner join attendances a on a.training_id=crttrainings.id
            inner join attendances_history ah on a.id=ah.attendance_id
            inner join `venues` on `crttrainings`.`venue_id` = `venues`.`id` 
            inner join `states` on `crttrainings`.`state_id` = `states`.`id`
            inner join `years` on `crttrainings`.`year_id` = `years`.`id`
            inner join `crt_designations` on `crt_designations`.`crt_id` = `crttrainings`.`id`
            inner join `designations` on `crt_designations`.`designation_id` = `designations`.`id` 
            inner join `user_details` on `crt_designations`.`designation_id` = `user_details`.`designation_id`
            inner join `categories` on `categories`.`id` = `crttrainings`.`category_id` 
            where  `crttrainings`.`department_id` = $departmentid and `crttrainings`.`status` = 1 and ah.user_id=$usercourseid group by `crttrainings`.`id`");



        //dd($certificat);
        //dd($courses);

        $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                $certificat = DB::table('certificates')->where('user_id',$usercourseid)->where('course_id',$val->id)->where('status','1')->groupBy('course_id')->count();

                $chapters = DB::table('chapter_students')->where('user_id',$usercourseid)->where('course_id',$val->id)->groupBy('course_id','user_id')->count();
                //dd($chapters);
                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['name'] = $val->name;
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
                $nestedData['difficulty'] = "Intermediate";
                }else{
                $nestedData['difficulty'] ="Expert";
                }
                if($chapters>0){
                    
                    if($certificat=="1"){
                        $nestedData['process'] = "-";
                    }else{
                        $nestedData['process'] = "Yes";
                    }   
                    //$nestedData['process'] = "Yes";
                }else{
                    $nestedData['process'] = "-";
                } 

                if($certificat=="1"){
                    $nestedData['completed'] = "Yes";
                }else{
                    $nestedData['completed'] = "-";
                }

                if($chapters>0){
                    $nestedData['notstart'] = "-";
                }else{
                    if($certificat=="1"){
                        $nestedData['notstart'] = "-";
                    }else{
                        $nestedData['notstart'] = "Yes";
                    }
                }
                $data[] = $nestedData;
                $i++;

            }
        }
    $data2 = array();
    $j="1";
    if(!empty($training))
        {

            foreach ($training as $vals)
            {
                $nestedDatas['tsno'] = $j;
                $nestedDatas['ttitle'] = $vals->title;
                $nestedDatas['training_for'] = $vals->training_for;
                if($vals->training_type=="6"){
                $nestedDatas['training_type'] = "CRT Training";
                }elseif($vals->training_type=="3"){
                $nestedDatas['training_type'] = "Executive Briefings";
                }else{
                $nestedDatas['training_type'] = "Seminar";
                }
        
        
                $nestedDatas['tfyear'] = $vals->year;
                $nestedDatas['tduration'] = date("d-m-Y", strtotime($vals->start_date))." - ".date("d-m-Y", strtotime($vals->end_date));
                $nestedDatas['taddress'] = $vals->address;
                $nestedDatas['tstate'] = $vals->state;
                $nestedDatas['tcategories'] = $vals->name;
                $nestedDatas['tlevel'] = $vals->name;
               
                        $data2[] = $nestedDatas;
                        $j++;

                    }
                }
          
                $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data,
                    "data2"            => $data2   
                    );
            
        echo json_encode($json_data);

    }



    public function getCrtUser(Request $request)
    {
   
    
    $stateid=base64_decode($request->state_id);
    $trainingid = base64_decode($request->id);
    $currentdate = date('Y-m-d');
    if($stateid != ""){
    $selectedTraining = DB::table('crttrainings')->where('crttrainings.id',$trainingid)->get();
    }else{
    $selectedTraining = DB::table('crttrainings')->where('crttrainings.id',$trainingid)->get();
    }
    
    
    foreach($selectedTraining as $value){
    if ($value->end_date <= $currentdate){ $bool=true; }else{ $bool=false; } } $departmentid="" ; 
       
        $crtid = base64_decode($request->input('id'));
        $track_id = base64_decode($request->input('track_id'));
    
    
        if(isset(auth()->user()->id)){
        //$user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
        $user = DB::table('users')->where('emp_code',auth()->user()->emp_code)->select('city')->get();
        if(count($user) > 0){
        $state = $user[0]->city;
        }
        }
    
        $columns = array(
        0 =>'sno',
        1 =>'name',
        2=> 'empcode',
        3=> 'division',
        4=> 'functionalrole',
        5=> 'designation',
        6=> 'state',
        );
    
    
        $courses = DB::table("crttrainings")
        ->join('attendances','crttrainings.id','attendances.training_id')
        ->join('attendances_history','attendances_history.attendance_id','attendances.id')
        //->join('tab_training_status', 'crttrainings.id', '=', 'tab_training_status.crt_id')
        ->join('users', 'attendances_history.user_id', '=', 'users.id')
        ->join('user_details', 'user_details.user_id', '=', 'users.id')
        // ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
        ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
        ->join('designations', 'user_details.designation_id', '=', 'designations.id')
        ->join('locations', 'user_details.office_id', '=', 'locations.id')
        ->join('states', 'locations.state_id', '=', 'states.id')
        //->where('tab_training_status.status','1')
        ->where('crttrainings.status','1')
        ->where('attendances_history.present',1)
        ->where('attendances.training_id',$crtid)
        ->orderBy(DB::raw('ABS(users.emp_code)'), 'ASC')
        ->orderBy('designations.id','desc')
        ->groupBy('users.id');
    

        if(!empty($request->state_id)){
        $stateid=base64_decode($request->state_id);
        $courses = $courses->where('locations.state_id',$stateid);
        }
        $courses = $courses->get();
    
       // dd(DB::getqueryLog());
    
    
        $totalData = count($courses);
        $totalFiltered = $totalData;
    
        $data = array();
        $i="1";
        if(!empty($courses))
        {
    
        foreach ($courses as $val)
        {
    
        $nestedData['sno'] = $i;
        $nestedData['name'] = $val->first_name." ".$val->last_name;
        $nestedData['empcode'] = $val->emp_code;
        $nestedData['division'] = $val->div_name;
        $nestedData['functionalrole'] = $val->function_as;
        $nestedData['designation'] = $val->designation;
        $nestedData['state'] = $val->state;
        $data[] = $nestedData;
        $i++;
    
        }
        }
    
        $json_data = array(
        "draw" => intval($request->input('draw')),
        "recordsTotal" => intval($totalData),
        "recordsFiltered" => intval($totalFiltered),
        "data" => $data
        );
    
        echo json_encode($json_data);
    
    
        }
   


    public function getUserCoursesList(Request $request)
    {
       
        $year=$request->year;
         $departmentid="";


        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }

        $courseid = base64_decode($request->input('id'));
        

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'name',
                            2=> 'empcode',
                            3=> 'division',
                            4=> 'functionalrole',
                            5=> 'designation',
                            6=> 'state',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

      // DB::enableQueryLog();
        $courses= DB::table("certificates")
                ->join('users', 'certificates.user_id', '=', 'users.id')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                // ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('states', 'locations.state_id', '=', 'states.id')
                ->where('certificates.course_id',$courseid)
                ->where('certificates.status','1')
                //->whereyear('certificates.created_at',$year)
                ->groupBy('users.id')
                ->orderBy('users.first_name',  'desc');
                if(!empty($request->year)){
                    $courses = $courses->whereyear('certificates.created_at',$request->year);
                }else{
                    $courses = $courses->whereyear('certificates.created_at',date("Y"));
                }
               
        
                if(!empty($request->month)){
                    $month = $request->month;
                    $courses = $courses->whereIn(DB::raw('month(certificates.created_at)') , array($month));
    
                }
                
                $courses = $courses->get();

     //   dd(DB::getQueryLog());
        

        //dd($certificat);
        //dd($courses);

       $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                
                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->first_name." ".$val->last_name;
                $nestedData['empcode'] = $val->emp_code;
                $nestedData['division'] = $val->div_name;
                $nestedData['functionalrole'] = $val->function_as;
                $nestedData['designation'] = $val->designation;
                $nestedData['state'] = $val->state;
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }



    // public function getUserCoursesList(Request $request)
    // {
    //      $departmentid="";


    //     if(!empty($request->input('division_id'))){
    //         $divisionid=base64_decode($request->input('division_id'));
    //     }else{
    //         $divisionid="0";
    //     }

    //     if(!empty($request->input('state_id'))){
    //         $stateid=base64_decode($request->input('state_id'));
    //     }else{
    //         $stateid="0";
    //     }

    //     if(!empty($request->input('designation_id'))){
    //         $designationid=base64_decode($request->input('designation_id'));
    //     }else{
    //         $designationid="0";
    //     }

    //     if(!empty($request->input('functionalrole_id'))){
    //         $functionalroleid=base64_decode($request->input('functionalrole_id'));
    //     }else{
    //         $functionalroleid="0";
    //     }

    //     if(!empty($request->input('user_id'))){
    //         $userid=base64_decode($request->input('user_id'));
    //     }else{
    //         $userid="0";
    //     }

    //    echo $courseid = base64_decode($request->input('id'));
        

    //     if(isset(auth()->user()->id)){
    //        // $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
    //         $user = DB::table('users')->where('emp_code',auth()->user()->emp_code)->select('emp_code')->get();
    //         if(count($user) > 0){
                
    //             //$departmentid = $user[0]->department_id;
    //             $empcode = $user[0]->emp_code;
                
    //         }
    //     }
    //      $columns = array( 
    //                         0 =>'sno', 
    //                         1 =>'name',
    //                         2=> 'empcode',
    //                         3=> 'division',
    //                         4=> 'functionalrole',
    //                         5=> 'designation',
    //                         6=> 'state',
    //                     );

        
    //     $limit = $request->input('length');
    //     $start = $request->input('start');
    //     //$order = $columns[$request->input('order.0.column')];
    //     $dir = $request->input('order.0.dir'); 

       
    //     $courses= DB::table("certificates")
    //             ->join('users', 'certificates.user_id', '=', 'users.id')
    //             ->join('user_details', 'user_details.user_id', '=', 'users.id')
    //             ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
    //             ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
    //             ->join('designations', 'user_details.designation_id', '=', 'designations.id')
    //             ->join('locations', 'user_details.office_id', '=', 'locations.id')
    //             ->where('user_details.reportingmanager_id',$empcode)
    //             ->where('certificates.course_id',$courseid)
    //             ->where('certificates.status','1')
    //             ->groupBy('users.id')
    //             ->get();

        
        

    //     //dd($certificat);
    //     //dd($courses);

    //    $totalData = count($courses);
    //     $totalFiltered = $totalData; 

    //     $data = array();
    //     $i="1";
    //     if(!empty($courses))
    //     {

    //         foreach ($courses as $val)
    //         {
                
    //             $nestedData['sno'] = $i;
    //             $nestedData['name'] = $val->first_name." ".$val->last_name;
    //             $nestedData['empcode'] = $val->emp_code;
    //             $nestedData['division'] = $val->department_name;
    //             $nestedData['functionalrole'] = $val->function_as;
    //             $nestedData['designation'] = $val->designation;
    //             $nestedData['state'] = $val->office_name;
    //             $data[] = $nestedData;
    //             $i++;

    //         }
    //     }
          
    //     $json_data = array(
    //                 "draw"            => intval($request->input('draw')),  
    //                 "recordsTotal"    => intval($totalData),  
    //                 "recordsFiltered" => intval($totalFiltered), 
    //                 "data"            => $data   
    //                 );
            
    //     echo json_encode($json_data);

    // }

    public function getHQUserCoursesList(Request $request)
    {
         $departmentid="";


        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }


        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }

        $courseid = base64_decode($request->input('id'));
        

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'name',
                            2=> 'empcode',
                            3=> 'division',
                            4=> 'functionalrole',
                            5=> 'designation',
                            6=> 'state',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $nichquserarray = User::join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                        ->where('user_details.department_id',$departmentid)
                        ->where('active', '=', 1)
                        ->where('locations.parent_office_id', '=', 0)
                        ->where('designations.parent_designation_id', '!=', 0)
                        
                        ->groupby('user_details.user_id')
                        ->pluck('user_details.user_id')
                        ->toArray();

        $courses= DB::table("certificates")
                ->join('users', 'certificates.user_id', '=', 'users.id')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                // ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('states', 'locations.state_id', '=', 'states.id')
                ->where('certificates.course_id',$courseid)
				->where('locations.state_id',44)
                //->whereIn('user_details.user_id',$nichquserarray)
                ->whereYear('certificates.created_at',date("Y"))
                ->where('certificates.status','1')
                ->groupBy('users.id');
        
                if(!empty($request->month)){
                    $month = $request->month;
                    $courses = $courses->whereIn(DB::raw('month(certificates.created_at)') , array($month));
    
                }
                
                $courses = $courses->get();

        

        //dd($certificat);
        //dd($courses);

       $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                
                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->first_name." ".$val->last_name;
                $nestedData['empcode'] = $val->emp_code;
                $nestedData['division'] = $val->div_name;
                $nestedData['functionalrole'] = $val->function_as;
                $nestedData['designation'] = $val->designation;
                $nestedData['state'] = $val->state;
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }



    public function getstateUserCoursesList(Request $request)
    {
         $departmentid="";


        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }


        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }

        $courseid = base64_decode($request->input('id'));
        

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'name',
                            2=> 'empcode',
                            3=> 'division',
                            4=> 'functionalrole',
                            5=> 'designation',
                            6=> 'state',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $nichquserarray = User::join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                        ->where('user_details.department_id',$departmentid)
                        ->where('active', '=', 1)
                        ->where('locations.parent_office_id', '!=', 0)
                        // ->where('designations.parent_designation_id', '!=', 0)
                        
                        ->groupby('user_details.user_id')
                        ->pluck('user_details.user_id')
                        ->toArray();

        $courses= DB::table("certificates")
                ->join('users', 'certificates.user_id', '=', 'users.id')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                // ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('states', 'locations.state_id', '=', 'states.id')
                ->where('certificates.course_id',$courseid)
                ->whereIn('user_details.user_id',$nichquserarray)
                ->whereYear('certificates.created_at',date("Y"))
                ->where('certificates.status','1')
                ->groupBy('users.id');

                if(!empty($request->month)){
                    $month = $request->month;
                    $courses = $courses->whereIn(DB::raw('month(certificates.created_at)') , array($month));
    
                }
                
                $courses = $courses->get();

        

        //dd($certificat);
        //dd($courses);

       $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                
                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->first_name." ".$val->last_name;
                $nestedData['empcode'] = $val->emp_code;
                $nestedData['division'] = $val->div_name;
                $nestedData['functionalrole'] = $val->function_as;
                $nestedData['designation'] = $val->designation;
                $nestedData['state'] = $val->state;
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
  //////////////////////////Training By Role//////////////////////////////////////////

    public function rolegetLiveTrainingData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="";
        }
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }

         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

       
        $livequery = DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.start_date', '<=', $startdate)
            ->whereDate('crttrainings.end_date', '>=', $enddate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->where('crttrainings.training_type','6')->groupBy('crttrainings.id');
    
            if(!empty($request->input('functionalrole_id'))){
                $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
            }else{
              $training =$livequery->get();
            }
    
    
        $totalData = count($training);
        $totalFiltered = $totalData;

        $i="1";
        $data = array();
        if(!empty($training))
        {
            foreach ($training as $val)
            {
                
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
        
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
        
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;
            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function rolegetCompletedTrainingData(Request $request)
    {
        $departmentids="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
    
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }
    
        $track_id=base64_decode($request->input('track_id'));

         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=>'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
        $livequery = DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.end_date', '<', $enddate)
            ->where('crttrainings.department_id',$departmentids)
            ->where('crttrainings.training_type','6')
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');
    
            if(!empty($request->input('functionalrole_id'))){
              $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
            }else{
              $training =$livequery->get();
            }
    
                
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function rolegetUpcomingTrainingData(Request $request)
    {
     $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

       
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $training=DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.start_date', '>', $startdate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.training_type','6')
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id')->get();

                           

                           // dd($training);

        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $datas = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedDatas['sno'] = $i;
                $nestedDatas['id'] = base64_encode($val->id);
                $nestedDatas['title'] = $val->title;
                $nestedDatas['training_for'] = $val->training_for;
                $nestedDatas['fyear'] = $val->year;
                $nestedDatas['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedDatas['address'] = $val->address;
                $nestedDatas['state'] = $val->state;
                $nestedDatas['categories'] = $val->name;
                $nestedDatas['level'] = $val->designation;
                if($val->nominated==""){
                $nestedDatas['Total_Nominated'] = "0";
                }else{
                $nestedDatas['Total_Nominated'] = $val->nominated;
                }
                $datas[] = $nestedDatas;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $datas   
                    );
            
        echo json_encode($json_data);

    }
  
  public function rolegetLiveSeminarData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );


  
        $livequery = DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.start_date', '<=', $startdate)
            ->whereDate('crttrainings.end_date', '>=', $enddate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->where('crttrainings.training_type','5')->groupBy('crttrainings.id');
    
            if(!empty($request->input('functionalrole_id'))){
                $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
            }else{
              $training =$livequery->get();
            }

        $totalData = count($training);
        $totalFiltered = $totalData;

        $i="1";
        $data = array();
        if(!empty($training))
        {
            foreach ($training as $val)
            {
                
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;
            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
public function rolegetCompletedSeminarData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
       
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

     $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery = DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
            ->whereDate('crttrainings.end_date', '<', $enddate)
            ->where('crttrainings.department_id',$departmentids)
            ->where('crttrainings.training_type','5')
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');
    
          if(!empty($request->input('functionalrole_id'))){
            $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
          }else{
            $training =$livequery->get();
          }

        $totalData = count($training);
        $totalFiltered = $totalData;
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
  public function rolegetUpcomingSeminarData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $training=DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->leftjoin('states', 'locations.state_id', '=', 'states.id')
            ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.start_date', '>', $startdate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.training_type','5')
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id')->get();

          

        $totalData = count($training);
        $totalFiltered = $totalData;
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
  public function rolegetLiveBriefingData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

    
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

        $livequery = DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
            ->whereDate('crttrainings.start_date', '<=', $startdate)
            ->whereDate('crttrainings.end_date', '>=', $enddate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->where('crttrainings.training_type','3')->groupBy('crttrainings.id');
    
            if(!empty($request->input('functionalrole_id'))){
              $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
            }else{
              $training =$livequery->get();
            }

        $totalData = count($training);
        $totalFiltered = $totalData;

        $i="1";
        $data = array();
        if(!empty($training))
        {
            foreach ($training as $val)
            {
                
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;
            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


     public function rolegetCompletedBriefingData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
         

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

         
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery = DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.end_date', '<', $enddate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.training_type','3')
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id');
    
          if(!empty($request->input('functionalrole_id'))){
            $training=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->get();
          }else{
            $training =$livequery->get();
          }
     
        $totalData = count($training);
        $totalFiltered = $totalData;
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                  $nestedData['Total_Nominated'] = "0";
                }else{
                  $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function rolegetUpcomingBriefingData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
         
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
                            8=> 'categories',
                            9=> 'Total_Nominated',
                            10=> 'level',
                        );

         
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
       $training=DB::table("crttrainings")
            ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
            ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
            ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
            ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
            ->whereDate('crttrainings.start_date', '>', $startdate)
            ->where('crttrainings.department_id',$departmentid)
            ->where('crttrainings.training_type','3')
            ->where('crttrainings.track_id',$track_id)
            ->where('crttrainings.status','1')->groupBy('crttrainings.id')->get();

                          

       $totalData = count($training);
        $totalFiltered = $totalData;

        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
        
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "0";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
///////////////////Total Live User////////////////////////////////
  public function rolegetLiveUserData(Request $request)
    {
        $departmentid="";

       
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );

        $totalDatauser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('users.user_login','1')
                            ->where('user_details.department_id',$departmentid)
                            ->groupBy('users.id')->get();
                            


        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                if($val->ttraining==""){
                $nestedData['attendend'] = "0";
                }else{
                $nestedData['attendend'] = $val->ttraining;
                }
                $data[] = $nestedData;
                $i++;
      }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

  public function rolegetCoursesData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'category_name',
                            2=> 'total_courses',
                            3=> 'participands',
                            4=> 'id',
                            
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       // $t=DB::select('EXEC dashboard_total_participands_by_category');
        //$fun=DB::table("courses")->join('order_items', 'order_items.item_id', '=', 'courses.id')->select(DB::raw('count(total_user) as total'),$t('') as )->where('courses.published','1')->where('courses.category_id','1')->groupBy('courses.category_id')->get();
        //DB::select('CALL dashboard_total_participands_by_category("categories.id")  as participands'
        //dd($fun);
        $courses=DB::table("categories")->join('courses', 'categories.id', '=', 'courses.category_id')->select('categories.id as id', 'categories.name as category_name', DB::raw('count(courses.id) as total_courses'))->where('categories.department_id',$departmentid)->where('categories.status','1')->where('categories.track_id',$track_id)->groupBy('categories.id')->get();

       $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                $chapters = DB::table('courses')->join('order_items', 'order_items.item_id', '=', 'courses.id')->where('courses.published',"1")->where('courses.category_id',$val->id)->groupBy('courses.category_id')->count();

                $nestedData['sno'] = $i;
                $nestedData['category_name'] = $val->category_name;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['participands'] = $chapters;
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
  public function rolegetTotaluserData(Request $request)
    {
        $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
         
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }


        
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );

        $query5 = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->groupBy('users.id');
                            if(!empty($request->input('functionalrole_id'))){
                                $nicetotaluser=$query5->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        ->get();
                            }else{
                              $nicetotaluser = $query5->get();
                            }


        $totalData=count($nicetotaluser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       $activeuser=$nicetotaluser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                if($val->ttraining==""){
                $nestedData['attendend'] = "0";
                }else{
                $nestedData['attendend'] = $val->ttraining;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
   public function rolegetActiveuserData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

      
        $activeusers = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
              
                            ->select('users.id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
                            ->groupBy('users.id');
                            if(!empty($request->input('functionalrole_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.organisationaldept_role',$functionalroleid)
                                                            ->get();
                            }else{
                                $totalDatauser=$activeusers->get();
                            }


        $totalData = count($totalDatauser);
        $totalFiltered = $totalData; 
        $activeuser=$totalDatauser;
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                if($val->ttraining==""){
                $nestedData['attendend'] = "0";
                }else{
                $nestedData['attendend'] = $val->ttraining;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
  public function rolegetTopCoursesData(Request $request)
    {
         $departmentid="";
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
    
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'Title',
                            2=> 'Difficulty',
                            3=> 'Completed',
                            4=> 'id',
                            
                        );

         
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

            $certificat = DB::table('certificates')->select('course_id')->groupBy('course_id')->where('status','1')->limit(10)->get();
            $trcourse_ids = array();
            foreach ($certificat as $val) {
                $trcourse_ids[]=$val->course_id;
            }
            
            $courses  = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->join('order_items','order_items.item_id','=','courses.id')
                            ->join('categories','categories.id','=','courses.category_id')
                            ->select('courses.title','courses.id','courses.difficulty_id')
                            ->groupBy('order_items.item_id')
                            ->whereIn('courses.id', $trcourse_ids)
                            ->where('course_department.department_id',$departmentid)
                            ->where('courses.published', '1')
                            ->where('categories.track_id',$track_id)
                            ->get();



       $totalData = count($courses);
        $totalFiltered = $totalData;

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                $usercomplete=DB::table('certificates')->where('course_id',$val->id)->count();
                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id==""){
                $nestedData['difficulty'] = "Intermediate";
                }else{
                $nestedData['difficulty'] ="Expert";
                }
                $nestedData['completed'] = $usercomplete;
                $nestedData['id'] = base64_encode($val->id);
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
  public function pangetActiveuserData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $activeusers = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
              
                            ->select('users.id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
                            ->groupBy('users.id');
                            if(!empty($request->input('state_id'))){
                                    $totalDatauser=$activeusers->Where('state_id',$stateid)
                                                    ->get();
                            }if(!empty($request->input('division_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.organisationaldept_id',$divisionid)
                                                        ->get();
                            }if(!empty($request->input('user_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.user_id',$userid)
                                                                ->get();
                                
                            }if(!empty($request->input('designation_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.designation_id',$designationid)
                                                                ->get();
                                
                            }if(!empty($request->input('functionalrole_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.organisationaldept_role',$functionalroleid)
                                                            ->get();
                            }else{
                                $totalDatauser=$activeusers->get();
                            }


        $totalData = count($totalDatauser);
        $totalFiltered = $totalData; 
        $activeuser=$totalDatauser;
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                if($val->ttraining==""){
                $nestedData['attendend'] = "0";
                }else{
                $nestedData['attendend'] = $val->ttraining;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
  public function pangetLiveUserData(Request $request)
    {
        $departmentid="";

       
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );

        $totalDatauser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('users.user_login','1')
                            ->where('user_details.department_id',$departmentid)
                            ->groupBy('users.id')->get();
                            


        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                if($val->ttraining==""){
                $nestedData['attendend'] = "0";
                }else{
                $nestedData['attendend'] = $val->ttraining;
            }
                $data[] = $nestedData;
                $i++;
      }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
public function pangetTotaluserData(Request $request)
    {
        $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
         
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );

        $query5 = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->groupBy('users.id');
                            if(!empty($request->input('state_id'))){
                              $nicetotaluser=$query5->Where('locations.state_id',$stateid)->get();
                            }if(!empty($request->input('division_id'))){
                                $nicetotaluser=$query5->Where('user_details.organisationaldept_id',$divisionid)
                                                        ->get();
                            }if(!empty($request->input('designation_id'))){
                                $nicetotaluser=$query5->Where('user_details.designation_id',$designationid)->get();
                            }
                            if(!empty($request->input('functionalrole_id'))){
                                $nicetotaluser=$query5->Where('user_details.organisationaldept_role',$functionalroleid)->get();
                            }if(!empty($request->input('user_id'))){
                                $nicetotaluser=$query5->Where('user_details.user_id',$userid)->get();
                            }else{
                                $nicetotaluser = $query5->get();
                            }


        $totalData=count($nicetotaluser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       $activeuser=$nicetotaluser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                if($val->ttraining==""){
                $nestedData['attendend'] = "0";
                }else{
                $nestedData['attendend'] = $val->ttraining;
                }
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
  ///////////////////Total Top Performer User////////////////////////////////
    public function dashboardTopperformers(Request $request)
    {
        $departmentid="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );
    
    
    $certificatuser = DB::table('certificates')
              ->join('courses', 'courses.id', '=', 'certificates.course_id')->select('user_id')
              ->groupBy('certificates.user_id')->where('certificates.status','1')
              ->where('courses.track_id',$request->input('track_id'))
              ->limit(10)->get();
      $truser_ids = array();
      foreach ($certificatuser as $val) {
        $truser_ids[]=$val->user_id;
      }
    
        $activeusers = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->whereIn('users.id',$truser_ids)
                            ->where('user_details.department_id',$departmentid)
                            ->groupBy('users.id');
                            if(!empty($request->input('state_id'))){
                                    $totalDatauser=$activeusers->Where('state_id',$request->input('state_id'))
                                                    ->get();
                            }if(!empty($request->input('division_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.organisationaldept_id',$request->input('division_id'))
                                                        ->get();
                            }if(!empty($request->input('user_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.user_id',$request->input('user_id'))
                                                                ->get();
                                
                            }if(!empty($request->input('designation_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.designation_id',$request->input('designation_id'))
                                                                ->get();
                                
                            }if(!empty($request->input('functionalrole_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.organisationaldept_role',$request->input('functionalrole_id'))
                                                            ->get();
                            }else{
                                $totalDatauser=$activeusers->get();
                            }
                            
    
        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        $dir = $request->input('order.0.dir'); 

       $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                if($val->ttraining==""){
                $nestedData['attendend'] = "0";
                }else{
                $nestedData['attendend'] = $val->ttraining;
                }
                $data[] = $nestedData;
                $i++;
                        }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
  ///////////////////Total Top Performer User By State////////////////////////////////
    public function dashboardTopperformersState(Request $request)
    {
        $departmentid="";
    if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );
    
    
    $certificatuser = DB::table('certificates')
              ->join('courses', 'courses.id', '=', 'certificates.course_id')->select('user_id')
              ->groupBy('certificates.user_id')->where('certificates.status','1')
              ->where('courses.track_id',$request->input('track_id'))
              ->limit(10)->get();
    $truser_ids = array();
    foreach ($certificatuser as $val) {
      $truser_ids[]=$val->user_id;
    }
    
        $activeusers = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')
                            ->where('locations.parent_office_id','!=','0')->whereIn('users.id',$truser_ids)
                            ->where('user_details.department_id',$departmentid)
                            ->groupBy('users.id');
                            if(!empty($request->input('state_id'))){
                                    $totalDatauser=$activeusers->Where('state_id',$request->input('state_id'))
                                                    ->get();
                            }if(!empty($request->input('division_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.organisationaldept_id',$request->input('division_id'))
                                                        ->get();
                            }if(!empty($request->input('user_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.user_id',$request->input('user_id'))
                                                                ->get();
                                
                            }if(!empty($request->input('designation_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.designation_id',$request->input('designation_id'))
                                                                ->get();
                                
                            }if(!empty($request->input('functionalrole_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.organisationaldept_role',$request->input('functionalrole_id'))
                                                            ->get();
                            }else{
                                $totalDatauser=$activeusers->get();
                            }
                            
    
        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        $dir = $request->input('order.0.dir'); 

       $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                if($val->ttraining==""){
                $nestedData['attendend'] = "0";
                }else{
                $nestedData['attendend'] = $val->ttraining;
                }
                $data[] = $nestedData;
                $i++;
                        }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
  
  public function dashboardTopperformersRole(Request $request)
    {
        $departmentid="";
    if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );
    
    
    $certificatuser = DB::table('certificates')
              ->join('courses', 'courses.id', '=', 'certificates.course_id')->select('user_id')
              ->groupBy('certificates.user_id')->where('certificates.status','1')
              ->where('courses.track_id',$request->input('track_id'))
              ->limit(10)->get();
    $truser_ids = array();
    foreach ($certificatuser as $val) {
      $truser_ids[]=$val->user_id;
    }
    
        $livequery = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->whereIn('users.id',$truser_ids)
                            ->where('user_details.department_id',$departmentid)
                            ->groupBy('users.id');
              if(!empty($request->input('functionalrole_id'))){
                $totalDatauser=$livequery->Where('user_details.organisationaldept_role',$request->input('functionalrole_id'))->get();
              }else{
                $totalDatauser =$livequery->get();
              }
              
                            
    
        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        $dir = $request->input('order.0.dir'); 

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                if($val->ttraining==""){
                $nestedData['attendend'] = "0";
                }else{
                $nestedData['attendend'] = $val->ttraining;
                }
                $data[] = $nestedData;
                $i++;
                        }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

     public function searchcategory($id)
    {
        $id = base64_decode($id);
        $categories = DB::table("categories")
                    ->where("track_id",$id)
                    ->where("status",1)
                    ->select("name","id")
                    ->get();

                $catid = array();
                $catname = array();
                $data = array();
            foreach ($categories as $value) {
                $catid[] = base64_encode($value->id);
                $catname[] = $value->name;
            }
            $data = array_combine($catid, $catname);
                return json_encode($data);
    }


    public function stateuserdd($id,$functionalid,$divisionid,$designationid)
    {
        $userChangeArr =array();
        $divisionida=array();
        $functionalida=array();
        $functionlroleid=array();
        $designationida=array();
    
        if($id=="0" && $functionalid!="0" && $divisionid!="" && $designationid!="0"){
         //   DB::EnableQueryLog();   
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('emp_user_function', 'emp_user_function.empcode', '=', 'users.emp_code')
            ->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'emp_user_function.function_as_id','emp_user_function.div_code','users.id as id','user_details.designation_id')->get();
         
            foreach($users as $u){
                    $divisionida[]=$u->div_code;
                    $functionlroleid[]=$u->function_as_id;
                    $designationida[]=$u->designation_id;
                }
                
        $nicfunctionalrole=DB::table("functional_role")->wherein('function_id',$functionlroleid)->select('role_name', 'function_id as id')
        ->groupby('function_id')->orderBy('role_name','asc')->get();
        $nicdivision=DB::table("emp_user_function")->wherein('div_code',$divisionida)->where('status','1')->select('emp_user_function.div_name department_name', 'emp_user_function.div_code id')->groupby('id')->orderBy('department_name','asc')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
            $userChangeArr['user'] = $users;
            $userChangeArr['nicfunctionalrole'] = $nicfunctionalrole;
            $userChangeArr['nicdivision'] = $nicdivision;
            $userChangeArr['nicdesignation'] = $nicdesignation;
        }else{
        
//DB::EnableQueryLog();
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('emp_user_function', 'emp_user_function.empcode', '=', 'users.emp_code')
                ->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','emp_user_function.div_code','emp_user_function.function_as_id')->groupby('emp_user_function.empcode')
                ->orderBy('users.emp_code', 'asc');
               if($id!="0"){
                    $users = $users->where('locations.state_id',base64_decode($id));
                }if($divisionid!="0"){
                    $users = $users->where('emp_user_function.div_code',base64_decode($divisionid));
                }if($functionalid!="0"){
                    $users = $users->where('emp_user_function.function_as_id',base64_decode($functionalid));
                }if($designationid!="0"){
                    $users = $users->where('user_details.designation_id',base64_decode($designationid));
                }else{
                    $users = $users;
                }
                $users = $users->get();
           //     dd(DB::getQueryLog());
                foreach($users as $u){
                    $divisionida[]=$u->div_code;
                    $functionlroleid[]=$u->function_as_id;
                  
                    $designationida[]=$u->designation_id;
                }
       
              // DB::EnableQueryLog();  
    $nicfunctionalrole=DB::table("functional_role")->wherein('function_id',$functionlroleid)->select('role_name', 'function_id as id')
    ->groupby('function_id')->orderBy('role_name','asc')->get();

    $nicdivision=DB::table("emp_user_function")->wherein('div_code',$divisionida)->select('emp_user_function.div_name', 'emp_user_function.div_code')->groupby('div_code')->orderBy('div_name','asc')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
       // dd(DB::getQueryLog());
            
        }
    
    
        $alluser = array();
        foreach ($users as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  
    
        $allfunctionalrole = array();
        foreach ($nicfunctionalrole as $ids => $value) {
            $allfunctionalrole[$ids] = array(
                'id'  => base64_encode($value->id),
                'role_name' => $value->role_name,
            );
        } 
    
        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'id'  => base64_encode($value->div_code),
                'department_name' => $value->div_name,
            );
        } 
    
        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }
        
        $userChangeArr['user'] = $alluser;
        $userChangeArr['nicfunctionalrole'] = $allfunctionalrole;
        $userChangeArr['nicdivision'] = $alldivision;
        $userChangeArr['nicdesignation'] = $alldesignation;
        return json_encode($userChangeArr);
         
    }
    
    public function functionalroleuserdd($id,$divisionid,$stateid,$designationid)
    {
    
        
        $userChangeArr = array();
        $divisionida=array();
        $designationida=array();
      
        if($id=="0" && $divisionid!="0" && $stateid!="" && $designationid!="0"){
           
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('emp_user_function', 'emp_user_function.empcode', '=', 'users.emp_code')
            ->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'emp_user_function.function_as_id','emp_user_function.div_code','users.id as id','user_details.designation_id')->groupBy('emp_user_function.empcode')->get();
            
            foreach($users as $u){
                    $divisionida[]=$u->div_code;
                   
                    $designationida[]=$u->designation_id;
                    $functionlroleid[]=$u->function_as_id;
                }
        
       
        
    $nicfunctionalrole=DB::table("functional_role")->wherein('function_id',$functionlroleid)->select('role_name', 'function_id as id')
    ->groupby('function_id')->orderBy('role_name','asc')->get();
    
   
    $nicdivision=DB::table("emp_user_function")->wherein('div_code',$divisionida)->select('emp_user_function.div_name', 'emp_user_function.div_code ')->groupby('div_code')->orderBy('div_name','asc')->get();
       
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
    
    
        $alluser = array();
        foreach ($users as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  
    
        $allfunctionalrole = array();
        foreach ($nicfunctionalrole as $ids => $value) {
            $allfunctionalrole[$ids] = array(
                'id'  => base64_encode($value->id),
                'role_name' => $value->role_name,
            );
        } 
    
        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'id'  => base64_encode($value->div_code),
                'department_name' => $value->div_name,
            );
        } 
    
        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }
            $userChangeArr['user'] = $alluser;
            $userChangeArr['nicfunctionalrole'] = $allfunctionalrole;
            $userChangeArr['nicdivision'] = $alldivision;
            $userChangeArr['nicdesignation'] = $alldesignation;
        }else{
         //  DB::enableQueryLog();
          $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('emp_user_function', 'emp_user_function.empcode', '=', 'users.emp_code')
                ->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','emp_user_function.div_code','emp_user_function.function_as_id')
                ->orderBy('users.first_name', 'asc')->groupBy('emp_user_function.empcode');
               if($id!="0"){
                    $users = $users->where('emp_user_function.function_as_id',base64_decode($id));
                }if($divisionid!="0"){
                    $users = $users->where('emp_user_function.div_code',base64_decode($divisionid));
                }if($stateid!="0"){
                    $users = $users->where('locations.state_id',base64_decode($stateid));
                }if($designationid!="0"){
                    $users = $users->where('user_details.designation_id',base64_decode($designationid));
                }else{
                    $users = $users;
                }
                $users = $users->get();
         //  dd(DB::getQueryLog());
                foreach($users as $u){
                    $divisionida[]=$u->div_code;
                    $designationida[]=$u->designation_id;
                }
               // DB::enableQueryLog();
                $nicdivision=DB::table("emp_user_function")->wherein('div_code',$divisionida)->select('emp_user_function.div_name', 'emp_user_function.div_code')->groupby('div_code')->orderBy('div_name','asc')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id as did')->get();
      //  dd(DB::getQueryLog());
        $alluser = array();
        foreach ($users as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  
    
        $alldivision = array();
        foreach ($nicdivision as $ids => $value) {
            $alldivision[$ids] = array(
                'divid'  => base64_encode($value->div_code),
                'department_name' => $value->div_name,
            );
        } 
    
        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'did'  => base64_encode($value->did),
                'designation' => $value->designation,
            );
        }
    
        $userChangeArr['users'] = $alluser;
        $userChangeArr['nicdivision'] = $alldivision;
        $userChangeArr['nicdesignation'] = $alldesignation;
        
        
        }
        
        return json_encode($userChangeArr);
         
    }
    
    
      
    public function divisionuserdd($id,$functionalid,$stateid,$designationid)
    {
        $userChangeArr = array();
        $designationida=array();
        if($id=="0" && $functionalid!="0" && $stateid!="" && $designationid!="0"){
            // $user= User::join('user_details', 'users.id', '=', 'user_details.user_id')->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->groupBy('user_details.user_id')->get();
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('emp_user_function', 'emp_user_function.empcode', '=', 'users.emp_code')
            ->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'emp_user_function.function_as_id','emp_user_function.div_code','users.id as id','user_details.designation_id')->groupBy('emp_user_function.empcode')->get();
            
            
            foreach($users as $u){
                    $divisionida[]=$u->div_code;
                    $functionalida[]=$u->function_as_id;
                    $designationida[]=$u->designation_id;
                }
                // $nicfunctionalrole=DB::table("department_role")->wherein('id',$functionalida)->where('status','1')->select('role_name', 'id')->get();
        
                $nicdivision=DB::table("emp_user_function")->wherein('div_code',$divisionida)->select('emp_user_function.div_name', 'emp_user_function.div_code')->groupby('div_code')->orderBy('div_name','asc')->get();
        
        $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id')->get();
            $userChangeArr['user'] = $users;
            // $userChangeArr['nicfunctionalrole'] = $nicfunctionalrole;
            $userChangeArr['nicdivision'] = $nicdivision;
            $userChangeArr['nicdesignation'] = $nicdesignation;
        }else{
            
            // $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id')->groupBy('user_details.user_id')->orderBy('users.first_name', 'asc');
    
            $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('emp_user_function', 'emp_user_function.empcode', '=', 'users.emp_code')
            ->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','emp_user_function.div_code','emp_user_function.function_as_id')
            ->orderBy('users.first_name', 'asc');
    
                if($id!="0"){
                    $users = $users->where('emp_user_function.div_code',base64_decode($id));
                }if($functionalid!="0"){
                    $users = $users->where('emp_user_function.function_as_id',base64_decode($functionalid));
                }if($stateid!="0"){
                    $users = $users->join('locations', 'user_details.office_id', '=', 'locations.id')->where('locations.state_id',base64_decode($stateid));
                }if($designationid!="0"){
                    $users = $users->where('user_details.designation_id',base64_decode($designationid));
                }else{
                    $users = $users;
                }
                $users = $users->get();
                
                foreach($users as $u){
                    $designationida[]=$u->designation_id;
                }
              //  DB::enableQueryLog();
            $nicdesignation = DB::table("designations")->wherein('id',$designationida)->where('status','1')->select('designation', 'id as id')->get();
    //dd(DB::getQueryLog());
        $alluser = array();
        foreach ($users as $ids => $value) {
            $alluser[$ids] = array(
                'id'  => base64_encode($value->id),
                'first_name' => $value->first_name,
            );
        }  
    
        $alldesignation = array();
        foreach ($nicdesignation as $ids => $value) {
            $alldesignation[$ids] = array(
                'id'  => base64_encode($value->id),
                'designation' => $value->designation,
            );
        }
        $userChangeArr['user'] = $alluser;
        $userChangeArr['nicdesignation'] = $alldesignation;
        }
        
        return json_encode($userChangeArr);
         
    }
    
    public function designationuserdd($id,$functionalid,$stateid,$divisionid)
        {
            
            $userChangeArr = array();
            
                
                // $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'users.id as id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->groupBy('user_details.user_id')->orderBy('users.first_name', 'asc');
                
                $users= User::join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('emp_user_function', 'emp_user_function.empcode', '=', 'users.emp_code')
            ->orderBy('users.first_name', 'asc')->select(DB::raw("CONCAT(users.emp_code,' || ',users.first_name,' ',users.last_name) AS first_name"),'emp_user_function.function_as_id','emp_user_function.div_code','users.id as id','user_details.designation_id')->groupBy('emp_user_function.empcode');
         
                
                    if($id!="0"){
                        $users = $users->where('user_details.designation_id',base64_decode($id));
                    }if($divisionid!="0"){
                        $users = $users->where('emp_user_function.div_code',base64_decode($divisionid));
                    }if($stateid!="0"){
                        $users = $users->join('locations', 'user_details.office_id', '=', 'locations.id')->where('locations.state_id',base64_decode($stateid));
                    }if($functionalid!="0"){
                        $users = $users->where('emp_user_function.function_as_id',base64_decode($functionalid));
                    }else{
                        $users = $users;
                    }
                    $users = $users->get();
                $alluser = array();
                foreach ($users as $ids => $value) {
                    $alluser[$ids] = array(
                        'id'  => base64_encode($value->id),
                        'first_name' => $value->first_name,
                    );
                }      
                $userChangeArr['user'] = $alluser;
            
            
            return json_encode($userChangeArr);
             
        }
    

    //------------------------------------------------------------------Rishabh
    public function TrainingVerticalFilter($year,$state,$trackid,$training_type,$area)  //To change the vertical list if year is selected
    {
        $output = array();
        $date = date('Y-m-d');
        $year =base64_decode($year);
        $state =base64_decode($state);
        $trackid =base64_decode($trackid);
        //dd($training_type);
        $trainingVer =  DB::table('categories')->select('categories.id','categories.name')
                                                ->where('categories.track_id','=',$trackid);           
                                                                              // ALL categories of that track
        // if($area==1){
        //     $trainingVer = $trainingVer->where('crttrainings.training_for','=','PAN India');
        // }
        // if($area==2){ // if HQ tab
        //     $trainingVer = $trainingVer->where('crttrainings.training_for','Head Quarter');
        // }
        // if($training_type==2){
        //     $trainingVer = $trainingVer->where('crttrainings.mode_of_training','=','0');
        // }if($training_type==3){
        //     $trainingVer = $trainingVer->whereDate('crttrainings.end_date','<',$date);
        //     //dump($trainingVer);
        // }if($training_type == 4){
        //     $trainingVer = $trainingVer->whereDate('crttrainings.start_date','>',$date);
        // }

        $trainingVer = $trainingVer->get();
        // if($year == "all"){
        //     $trainingVer = $trainingVer->get();
        // }else{
        //     $trainingVer = $trainingVer->whereYear('start_date','=',$year)->get();
        // }
        //dump($trainingYR);                                           

        return json_encode($trainingVer);
    }

    public function TrainingVerticalFilterState($year,$state,$trackid,$training_type)  //To change the vertical list if year is selected
    {
        $output = array();
        
        $date=date('Y-m-d');
        $year =base64_decode($year);
        $state =base64_decode($state);
        $trackid =base64_decode($trackid);
        //dd($training_type);
        $trainingVer =  DB::table('categories')->select('categories.id','categories.name')
        ->where('categories.track_id','=',$trackid); 
       
        // ALL categories of that track

        // if($training_type==2){
        //     $trainingVer = $trainingVer->where('crttrainings.mode_of_training','=','0');
        // }if($training_type==3){
        //     $trainingVer = $trainingVer->whereDate('crttrainings.end_date','<',$date);
        // }if($training_type == 4){
        //     $trainingVer = $trainingVer->whereDate('crttrainings.start_date','>',$date);
        // }

        $trainingVer = $trainingVer->get();
      
        // if($year == "all"){
        //     $trainingVer = $trainingVer->get();
        // }else{
        //     $trainingVer = $trainingVer->whereYear('start_date','=',$year)->get();
        // }
        //dump($trainingVer);                                           

        return json_encode($trainingVer);
         
    }



    
    public function getHQNicheUserList(Request $request)
    {
        $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );
        $totalnicheareacat = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->pluck('id')->toArray();

        $totalnicheareauserlist = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacat)->where('published','1')->pluck('id')->toArray();

        $totalnicheareausercountlist = DB::table("certificates")
        ->join('users', 'certificates.user_id', '=', 'users.id')
        ->join('user_details', 'user_details.user_id', '=', 'users.id')
        ->join('locations', 'user_details.office_id', '=', 'locations.id')
        ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
        ->whereIn('certificates.course_id',$totalnicheareauserlist)->where('locations.parent_office_id', '=' , 0);
        

        if(!empty($request->division_id)){
            $totalnicheareausercountlist=$totalnicheareausercountlist->Where('emp_user_function.div_code',base64_decode($request->division_id));
                                   
        }if(!empty($request->designation_id)){
            $totalnicheareausercountlist=$totalnicheareausercountlist->Where('user_details.designation_id',base64_decode($request->designation_id));
                                   
        }
      
        if(!empty($request->functionalrole_id)){
            $totalnicheareausercountlist=$totalnicheareausercountlist->Where('emp_user_function.function_as_id',base64_decode($request->functionalrole_id));
                                    
        }
       
        if(!empty($request->startdate)){
            $totalnicheareausercountlist=$totalnicheareausercountlist->whereYear('certificates.created_at',$request->startdate);       
                  
        }
        $totalnicheareausercountlist=$totalnicheareausercountlist->groupBy('certificates.user_id')->pluck('certificates.user_id')->toArray();  
   // dd(DB::getQueryLog());
    //    DB::enableQueryLog();
        $totalDatauser = DB::table("users")
                            ->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            // ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            // ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join(DB::raw("(SELECT empcode,function_as,div_code,div_name,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->join('courses', 'courses.id', '=', 'certificates.course_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','euft.div_name as division','locations.office_name')
                            ->where('users.active','1')
                            ->where('locations.parent_office_id', '=' , 0)
                            ->where('user_details.department_id',$departmentid)
                            ->whereIn('users.id',$totalnicheareausercountlist)
                            ->groupBy('users.id')->get();

                            
                           


        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {

                $coursecompleted = DB::table("certificates")->whereIn('course_id',$totalnicheareauserlist)->where('user_id',$val->id);
                if($request->startdate!='All Year'){
                    $coursecompleted=$coursecompleted->whereYear('certificates.created_at',$request->startdate); 
                                                    
                       }
                       $coursecompleted=$coursecompleted->count();
                $othercoursecompleted = DB::table("certificates")->where('user_id',$val->id);
                if($request->startdate!='All Year'){
                    $othercoursecompleted=$othercoursecompleted->whereYear('certificates.created_at',$request->startdate); 
                                                    
                       }
                       $othercoursecompleted=$othercoursecompleted->count();

                
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                // $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['total_courses'] = $coursecompleted;
                $nestedData['other_courses'] = $othercoursecompleted-$coursecompleted;
                $nestedData['id'] = base64_encode($val->id);
                $data[] = $nestedData;
                $i++;
      }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getNicheCoursesstateUserList(Request $request)
    {
     
        $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                           
                            3=>'division',
                            4=>'total_course',
                            5=>'office_name',
                            6=>'id',
                            7=>'attendend',
                        );
                     //  DB::enableQueryLog();
        $totalDatauser = DB::table("users")
                            ->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                           
                            ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id,div_name FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','euft.div_name as division','locations.office_name')
                            ->where('users.active','1')
                            ->where('locations.parent_office_id','!=',0)
                            ->where('user_details.department_id',$departmentid)
                            ->where('certificates.course_id',$course_id)
                            ->groupBy('user_details.user_id');
                            if(!empty($request->division_id)){
                                $totalDatauser=$totalDatauser->Where('euft.div_code',base64_decode($request->division_id));
                                                       
                            }if(!empty($request->designation_id)){
                                $totalDatauser=$totalDatauser->Where('user_details.designation_id',base64_decode($request->designation_id));
                                                       
                            }
                          
                            if(!empty($request->functionalrole_id)){
                                $totalDatauser=$totalDatauser->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                                        
                            }
                            if(!empty($request->state_id)){
                                $totalDatauser=$totalDatauser->Where('locations.state_id',base64_decode($request->state_id));
                                                        
                            }
                            if(!empty($request->startdate)){
                                $totalDatauser=$totalDatauser->WhereYear('certificates.created_at',$request->startdate);
                                                        
                            }
                            
                            else{
                                $totalDatauser = $totalDatauser;
                            }
                            $totalDatauser = $totalDatauser->get();


        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                // $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
                $data[] = $nestedData;
                $i++;
      }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }




    public function getNicheUserListtrng(Request $request)
    {
      
        $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );
        $nichecategory= DB::table("categories")
                        ->join('sub_categories', 'categories.id', '=', 'sub_categories.cat_id')
                        ->where('sub_categories.niche_area','1')
                        ->groupby('categories.id')
                        ->pluck('categories.id')
                        ->toArray();

                  //      DB::enableQueryLog();


                        $totalDatauser = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                        ->join(DB::raw("(select id,training_id,attendence_date  from `attendances` group by training_id) attendances"), 'attendances_history.attendance_id', '=', 'attendances.id')
                        ->join('user_details','attendances_history.user_id','user_details.user_id')
                        ->join('users','users.id','user_details.user_id')
                        ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                        ->join(DB::raw("(SELECT empcode,function_as,div_code,div_name,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                        ->join('locations','locations.id','user_details.office_id')
                        ->join('states', 'locations.state_id', '=', 'states.id')
                        ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                        ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','euft.div_name as division','locations.office_name','states.state')
                        ->where('attendances_history.present',1)
                        ->where('crttrainings.training_type','6')
                        ->where('crttrainings.training_for','PAN India')
                        ->where('crttrainings.status','1')
                        ->groupBy('users.id')
                        ->whereIN('crttrainings.category_id',$nichecategory)
                        ->orderBy('designations.id','DESC')
                        ->orderBy('states.state','asc');

                        if(!empty($request->functionalrole_id)){
                            $totalDatauser = $totalDatauser->where('euft.function_as_id',base64_decode($request->functionalrole_id));
                        }
                        if(!empty($request->division_id)){
                            $totalDatauser = $totalDatauser->where('euft.div_code',base64_decode($request->division_id));
                        }
                        if(!empty($request->state_id)){
                            $totalDatauser = $totalDatauser->where('locations.state_id',base64_decode($request->state_id));
                        }
                        if(!empty($request->designation_id)){
                            $totalDatauser = $totalDatauser->where('user_details.designation_id',base64_decode($request->designation_id));
                        }   
                        if(!empty($request->startdate)){
                            $totalDatauser = $totalDatauser->whereYear('attendances.attendence_date',$request->startdate);  
                        }
        
                $totalDatauser = $totalDatauser->get();
                       

//dd(DB::getQueryLog());


      //  DB::enableQueryLog();
        // $totalnicheareausercountlist = DB::table("certificates")
        // ->join('users', 'certificates.user_id', '=', 'users.id')
        // ->join('user_details', 'user_details.user_id', '=', 'users.id')
        // ->join('locations', 'user_details.office_id', '=', 'locations.id')
        // ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
        // ->whereIn('certificates.course_id',$totalnicheareauserlist);
        

        // if(!empty($request->division_id)){
        //     $totalnicheareausercountlist=$totalnicheareausercountlist->Where('emp_user_function.div_code',base64_decode($request->division_id));
                                   
        // }if(!empty($request->designation_id)){
        //     $totalnicheareausercountlist=$totalnicheareausercountlist->Where('user_details.designation_id',base64_decode($request->designation_id));
                                   
        // }
      
        // if(!empty($request->functionalrole_id)){
        //     $totalnicheareausercountlist=$totalnicheareausercountlist->Where('emp_user_function.function_as_id',base64_decode($request->functionalrole_id));
                                    
        // }
        // if(!empty($request->state_id)){
        //     $totalnicheareausercountlist=$totalnicheareausercountlist->Where('locations.state_id',base64_decode($request->state_id));
                                    
        // }
        // if($request->startdate!='All Year'){
        //     $totalnicheareausercountlist=$totalnicheareausercountlist->whereYear('certificates.created_at',$request->startdate);       
                  
        // }
        // $totalnicheareausercountlist=$totalnicheareausercountlist->groupBy('certificates.user_id')->pluck('certificates.user_id')->toArray();  
   // dd(DB::getQueryLog());
    //    DB::enableQueryLog();
        // $totalDatauser = DB::table("users")
        //                     ->join('user_details', 'user_details.user_id', '=', 'users.id')
        //                     ->join('designations', 'user_details.designation_id', '=', 'designations.id')
        //                     // ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
        //                     // ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
        //                     ->join(DB::raw("(SELECT empcode,function_as,div_code,div_name,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
        //                     ->join('locations', 'user_details.office_id', '=', 'locations.id')
        //                     ->join('states', 'locations.state_id', '=', 'states.id')
        //                     ->join('certificates', 'users.id', '=', 'certificates.user_id')
        //                     ->join('courses', 'courses.id', '=', 'certificates.course_id')
        //                     ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','euft.div_name as division','locations.office_name','states.state')
        //                     ->where('users.active','1')
        //                     ->where('user_details.department_id',$departmentid)
        //                     ->whereIn('users.id',$totalnicheareausercountlist)
        //                     ->groupBy('users.id')->get();
                            

                            
                           
                            
// dd(DB::getQueryLog());

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                // $coursecompleted=1;

                $coursecompleted = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                ->join(DB::raw("(select id,training_id,attendence_date  from `attendances` group by training_id) attendances"), 'attendances_history.attendance_id', '=', 'attendances.id')
                ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                ->select('attendances_history.user_id')
                ->where('attendances_history.present',1)
                ->where('crttrainings.training_type','6')
                ->where('crttrainings.training_for','PAN India')
                ->where('crttrainings.status','1')
                ->where('attendances_history.user_id',$val->id)

                ->whereIN('crttrainings.category_id',$nichecategory);

                if(!empty($request->startdate)){
                    $coursecompleted = $coursecompleted->whereYear('attendances.attendence_date',$request->startdate);  
                }

                $coursecompleted=$coursecompleted->count();


                // $coursecompleted = DB::table("certificates")->whereIn('course_id',$totalnicheareauserlist)->where('user_id',$val->id);
                // if($request->startdate!='All Year'){
                //     $coursecompleted=$coursecompleted->whereYear('certificates.created_at',$request->startdate); 
                                                    
                //        }
                //        $coursecompleted=$coursecompleted->count();
                       
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                // $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['office_name'] = $val->state;
                $nestedData['total_courses'] = $coursecompleted;
                $nestedData['id'] = base64_encode($val->id);
                $data[] = $nestedData;
                $i++;
      }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }



    public function getNicheUserListtrnghq(Request $request)
    {
      
        $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );
        $nichecategory= DB::table("categories")
                        ->join('sub_categories', 'categories.id', '=', 'sub_categories.cat_id')
                        ->where('sub_categories.niche_area','1')
                        ->groupby('categories.id')
                        ->pluck('categories.id')
                        ->toArray();

                  //      DB::enableQueryLog();


                        $totalDatauser = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                        ->join(DB::raw("(select id,training_id,attendence_date  from `attendances` group by training_id) attendances"), 'attendances_history.attendance_id', '=', 'attendances.id')
                        ->join('user_details','attendances_history.user_id','user_details.user_id')
                        ->join('users','users.id','user_details.user_id')
                        ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                        ->join(DB::raw("(SELECT empcode,function_as,div_code,div_name,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                        ->join('locations','locations.id','user_details.office_id')
                        ->join('states', 'locations.state_id', '=', 'states.id')
                        ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                        ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','euft.div_name as division','locations.office_name','states.state')
                        ->where('attendances_history.present',1)
                        ->where('crttrainings.training_type','6')
                        ->where('crttrainings.training_for','Head Quarter')
                        ->where('crttrainings.status','1')
                        ->groupBy('users.id')
                        ->whereIN('crttrainings.category_id',$nichecategory)
                        ->orderBy('designations.id','DESC')
                        ->orderBy('states.state','asc');

                        if(!empty($request->functionalrole_id)){
                            $totalDatauser = $totalDatauser->where('euft.function_as_id',base64_decode($request->functionalrole_id));
                        }
                        if(!empty($request->division_id)){
                            $totalDatauser = $totalDatauser->where('euft.div_code',base64_decode($request->division_id));
                        }
                        if(!empty($request->state_id)){
                            $totalDatauser = $totalDatauser->where('locations.state_id',base64_decode($request->state_id));
                        }
                        if(!empty($request->designation_id)){
                            $totalDatauser = $totalDatauser->where('user_details.designation_id',base64_decode($request->designation_id));
                        }   
                        if(!empty($request->startdate)){
                            $totalDatauser = $totalDatauser->whereYear('attendances.attendence_date',$request->startdate);  
                        }
        
                $totalDatauser = $totalDatauser->get();
                        


        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
           
                $coursecompleted = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                ->join(DB::raw("(select id,training_id,attendence_date  from `attendances` group by training_id) attendances"), 'attendances_history.attendance_id', '=', 'attendances.id')
                ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                ->select('attendances_history.user_id')
                ->where('attendances_history.present',1)
                ->where('crttrainings.training_type','6')
                ->where('crttrainings.training_for','Head Quarter')
                ->where('crttrainings.status','1')
                ->where('attendances_history.user_id',$val->id)
                ->whereIN('crttrainings.category_id',$nichecategory);

                if(!empty($request->startdate)){
                    $coursecompleted = $coursecompleted->whereYear('attendances.attendence_date',$request->startdate);  
                }


                $coursecompleted=$coursecompleted->count();


             
                       
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                // $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['office_name'] = $val->state;
                $nestedData['total_courses'] = $coursecompleted;
                $nestedData['id'] = base64_encode($val->id);
                $data[] = $nestedData;
                $i++;
      }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }




    
    public function getNicheUserListtrngstate(Request $request)
    {
      
        $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
                            8=>'attendend',
                        );
        $nichecategory= DB::table("categories")
                        ->join('sub_categories', 'categories.id', '=', 'sub_categories.cat_id')
                        ->where('sub_categories.niche_area','1')
                        ->groupby('categories.id')
                        ->pluck('categories.id')
                        ->toArray();

                  //      DB::enableQueryLog();


                        $totalDatauser = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                        ->join(DB::raw("(select id,training_id,attendence_date  from `attendances` group by training_id) attendances"), 'attendances_history.attendance_id', '=', 'attendances.id')
                        ->join('user_details','attendances_history.user_id','user_details.user_id')
                        ->join('users','users.id','user_details.user_id')
                        ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                        ->join(DB::raw("(SELECT empcode,function_as,div_code,div_name,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                        ->join('locations','locations.id','user_details.office_id')
                        ->join('states', 'locations.state_id', '=', 'states.id')
                        ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                        ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','euft.div_name as division','locations.office_name','states.state')
                        ->where('attendances_history.present',1)
                        ->where('crttrainings.training_type','6')
                        ->where('crttrainings.training_for','State')
                        ->where('crttrainings.status','1')
                        ->groupBy('users.id')
                        ->whereIN('crttrainings.category_id',$nichecategory)
                        ->orderBy('designations.id','DESC')
                        ->orderBy('states.state','asc');
                        
                if(!empty($request->functionalrole_id)){
                    $totalDatauser = $totalDatauser->where('euft.function_as_id',base64_decode($request->functionalrole_id));
                }
                if(!empty($request->division_id)){
                    $totalDatauser = $totalDatauser->where('euft.div_code',base64_decode($request->division_id));
                }
                if(!empty($request->state_id)){
                    $totalDatauser = $totalDatauser->where('locations.state_id',base64_decode($request->state_id));
                }
                if(!empty($request->designation_id)){
                    $totalDatauser = $totalDatauser->where('user_details.designation_id',base64_decode($request->designation_id));
                }   
                if(!empty($request->startdate)){
                    $totalDatauser = $totalDatauser->whereYear('attendances.attendence_date',$request->startdate);  
                }

        $totalDatauser = $totalDatauser->get();

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                // $coursecompleted=1;

                $coursecompleted = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                ->join(DB::raw("(select id,training_id  from `attendances` group by training_id) attendances"), 'attendances_history.attendance_id', '=', 'attendances.id')
                ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                ->select('attendances_history.user_id')
                ->where('attendances_history.present',1)
                ->where('crttrainings.training_type','6')
                ->where('crttrainings.training_for','State')
                ->where('crttrainings.status','1')
                ->where('attendances_history.user_id',$val->id)

                ->whereIN('crttrainings.category_id',$nichecategory);


                if(!empty($request->startdate)){
                    $coursecompleted = $coursecompleted->whereYear('attendances.attendence_date',$request->startdate);  
                }

                $coursecompleted=$coursecompleted->count();


              
                       
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                // $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['office_name'] = $val->state;
                $nestedData['total_courses'] = $coursecompleted;
                $nestedData['id'] = base64_encode($val->id);
                $data[] = $nestedData;
                $i++;
      }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


//     public function getNichetrngUserList(Request $request)
//     {
        
//         $departmentid="";
        
        
//         if(isset(auth()->user()->id)){
//             $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
//             if(count($user) > 0){
//                 $departmentid = $user[0]->department_id;
//             }
//         }
//          $columns = array( 
//                             0 =>'sno', 
//                             1 =>'title',
//                             2=> 'participants',
              
//                         );

        
//         $limit = $request->input('length');
//         $start = $request->input('start');
        
//         $user_id = base64_decode($request->input('id'));
//         //$order = $columns[$request->input('order.0.column')];
//         $dir = $request->input('order.0.dir'); 

//         $totalnicheareacat = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->pluck('id')->toArray();
// //DB::enableQueryLog();
//         $courses= DB::table("courses")
//                     ->join('certificates', 'certificates.course_id', '=', 'courses.id')
//                     ->select('courses.id as id','courses.title as title','courses.difficulty_id as difficulty_id')
//                     ->where('certificates.user_id',$user_id)
//                     ->whereIn('courses.sub_cat_id',$totalnicheareacat)
//                     ->where('courses.published',1);
                    
//             if($request->startdate!='All Year'){
//     $courses=$courses->WhereYear('certificates.created_at',$request->startdate);
//                             }
//              $courses=$courses->get();
// //dd(DB::getQueryLog());
//        $totalData = count($courses);
    
//         $totalFiltered = $totalData; 

//         $data = array();
//         $i="1";
//         if(!empty($courses))
//         {

//             foreach ($courses as $val)
//             {
                

//                 $nestedData['sno'] = $i;
//                 $nestedData['title'] = $val->title;
//                 $nestedData['id'] = base64_encode($val->id);
//                 if($val->difficulty_id=="1"){
//                 $nestedData['difficulty'] = "Beginner";
//                 }elseif($val->difficulty_id==""){
//                 $nestedData['difficulty'] = "Intermediate";
//                 }else{
//                 $nestedData['difficulty'] ="Expert";
//                 }
                
//                 $data[] = $nestedData;
//                 $i++;

//             }
//         }
          
//         $json_data = array(
//                     "draw"            => intval($request->input('draw')),  
//                     "recordsTotal"    => intval($totalData),  
//                     "recordsFiltered" => intval($totalFiltered), 
//                     "data"            => $data   
//                     );
            
//         echo json_encode($json_data);

//     }

    public function getNichetrngUserList(Request $request)
    {
        
        $departmentid="";
        
        
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
              
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        
        $user_id = base64_decode($request->id);
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $totalnicheareacat = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->pluck('id')->toArray();
//DB::enableQueryLog();
        $courses= DB::table("crttrainings")
                    ->join('attendances','attendances.training_id','=','crttrainings.id')
                    ->join('attendances_history','attendances.id','=','attendances_history.attendance_id')
                    ->join('sub_categories', 'sub_categories.cat_id', '=', 'crttrainings.category_id')
                    ->join('categories','categories.id','=', 'sub_categories.cat_id')
                    ->join('venues','crttrainings.venue_id','=','venues.id')
                    ->join('states','crttrainings.state_id','=','states.id')
                    ->select('crttrainings.title as title','categories.name as vertical','crttrainings.training_for as area','crttrainings.start_date','crttrainings.end_date','venues.address','states.state')
                    ->where('crttrainings.training_type','=',6)
                    ->where('sub_categories.niche_area','=',1)
                    ->where('attendances_history.user_id','=',$user_id);
                   
        
        if(!empty($request->year)){
            $courses = $courses->whereYear('attendances.attendence_date','=',$request->year);
        }
        $courses = $courses->get();       
              //dd($courses);      
          
//dd(DB::getQueryLog());
       $totalData = count($courses);
    
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                

                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['vertical'] = $val->vertical;
                $nestedData['participation'] = $val->area;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['state'] = $val->state;
                $nestedData['venue'] = $val->address;
                
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function getNichetrngbyUser(Request $request)
    {
        
        $departmentid="";
        
        
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
              
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        
        $user_id = base64_decode($request->input('id'));
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $totalnicheareacat = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->pluck('id')->toArray();
//DB::enableQueryLog();
        $courses= DB::table("courses")
                    ->join('certificates', 'certificates.course_id', '=', 'courses.id')
                    ->select('courses.id as id','courses.title as title','courses.difficulty_id as difficulty_id')
                    ->where('certificates.user_id',$user_id)
                    ->whereIn('courses.sub_cat_id',$totalnicheareacat)
                    ->where('courses.published',1);
                    
            if($request->startdate!='All Year'){
    $courses=$courses->WhereYear('certificates.created_at',$request->startdate);
                            }
             $courses=$courses->get();
//dd(DB::getQueryLog());
       $totalData = count($courses);
    
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                

                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['id'] = base64_encode($val->id);
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
                $nestedData['difficulty'] = "Intermediate";
                }else{
                $nestedData['difficulty'] ="Expert";
                }
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    
    public function getNichesubcatDetails(Request $request)
    {
        $categoryid = base64_decode($request->input('id'));
        $departmentid="";
		$userdesignationid="";
		$userofficeid="";
		
		$userid = auth()->user()->id;
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)
					->select('office_id','designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
				$userofficeid = $user[0]->office_id;
             }
        }
		$userofficedesids=array();
		
		$nicuseroffice = User::join('user_details', 'users.id', '=', 'user_details.user_id')
					->where('user_details.office_id',$userofficeid)->groupBy('user_details.designation_id')->get();
		foreach($nicuseroffice as $office){
			$userofficedesids[]=$office->designation_id;
		}
		
		$parentiddata = DB::table('locations')->where('id',$userofficeid)
					->select('id','parent_office_id')->first();
		
		$parentid = $parentiddata->parent_office_id;
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'category_name',
                            2=> 'total_courses',
                            3=> 'participands',
			 				4=> 'id',
                        );
		$limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
       
        $courses=DB::table("sub_categories")->join('courses', 'sub_categories.id', '=', 'courses.sub_cat_id')
        		->select('sub_categories.id as id', 'sub_categories.name as category_name', DB::raw('count(courses.id) as total_courses'))
        		->where('sub_categories.status','1')
        		->where('sub_categories.niche_area','1')->where('courses.published','1')
                ->where('sub_categories.cat_id',$categoryid)
                ->groupBy('sub_categories.id')
               ->get();
             
       $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                // DB::enableQueryLog();
                $chapters = DB::table('courses')
                ->join('certificates', 'certificates.course_id', '=', 'courses.id')
                ->join('users', 'certificates.user_id', '=', 'users.id')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('states','states.id', '=', 'locations.state_id')
                ->where('courses.published',"1")->where('courses.sub_cat_id',$val->id)->groupBy('courses.sub_cat_id');
                
                if(!empty($request->division_id)){
                    $chapters=$chapters->Where('euft.div_code',base64_decode($request->division_id));
                                           
                }if(!empty($request->designation_id)){
                    $chapters=$chapters->Where('user_details.designation_id',base64_decode($request->designation_id));
                                           
                }
              
                if(!empty($request->functionalrole_id)){
                    $chapters=$chapters->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                            
                }
                if(!empty($request->state_id)){
                    $chapters=$chapters->Where('locations.state_id',base64_decode($request->state_id));
                                            
                }
                if($request->startdate!='All Year' && !empty($request->startdate)){
                    $chapters=$chapters->WhereYear('certificates.created_at',$request->startdate);
                                            
                }
                
                else{
                    $chapters = $chapters;
                }
                $chapters = $chapters ->count();
              
 //dd(DB::getQueryLog());



                $nestedData['sno'] = $i;
                $nestedData['category_name'] = $val->category_name;
                $nestedData['total_courses'] = $val->total_courses;
				$nestedData['id'] = base64_encode($val->id);
                $nestedData['participands'] = $chapters;
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }



    public function getNichesubcatDetailsState(Request $request)
    {
        $categoryid = base64_decode($request->input('id'));
        $departmentid="";
		$userdesignationid="";
		$userofficeid="";
		
		$userid = auth()->user()->id;
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)
					->select('office_id','designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
				$userofficeid = $user[0]->office_id;
             }
        }
		$userofficedesids=array();
		
		$nicuseroffice = User::join('user_details', 'users.id', '=', 'user_details.user_id')
					->where('user_details.office_id',$userofficeid)->groupBy('user_details.designation_id')->get();
		foreach($nicuseroffice as $office){
			$userofficedesids[]=$office->designation_id;
		}
		
		$parentiddata = DB::table('locations')->where('id',$userofficeid)
					->select('id','parent_office_id')->first();
		
		$parentid = $parentiddata->parent_office_id;
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'category_name',
                            2=> 'total_courses',
                            3=> 'participands',
			 				4=> 'id',
                        );
		$limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
       
        $courses=DB::table("sub_categories")->join('courses', 'sub_categories.id', '=', 'courses.sub_cat_id')
        		->select('sub_categories.id as id', 'sub_categories.name as category_name', DB::raw('count(courses.id) as total_courses'))
        		->where('sub_categories.status','1')
        		->where('sub_categories.niche_area','1')->where('courses.published','1')
                ->where('sub_categories.cat_id',$categoryid)
                ->groupBy('sub_categories.id')
               ->get();
             
       $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                // DB::enableQueryLog();
                $chapters = DB::table('courses')
                ->join('certificates', 'certificates.course_id', '=', 'courses.id')
                ->join('users', 'certificates.user_id', '=', 'users.id')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('states','states.id', '=', 'locations.state_id')
                ->where('locations.parent_office_id','!=',0)
                ->where('courses.published',"1")->where('courses.sub_cat_id',$val->id)->groupBy('courses.sub_cat_id');
                
                if(!empty($request->division_id)){
                    $chapters=$chapters->Where('euft.div_code',base64_decode($request->division_id));
                                           
                }if(!empty($request->designation_id)){
                    $chapters=$chapters->Where('user_details.designation_id',base64_decode($request->designation_id));
                                           
                }
              
                if(!empty($request->functionalrole_id)){
                    $chapters=$chapters->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                            
                }
                if(!empty($request->state_id)){
                    $chapters=$chapters->Where('locations.state_id',base64_decode($request->state_id));
                                            
                }
                if($request->startdate!='All Year' && !empty($request->startdate)){
                    $chapters=$chapters->WhereYear('certificates.created_at',$request->startdate);
                                            
                }
                
                else{
                    $chapters = $chapters;
                }
                $chapters = $chapters ->count();
              
 //dd(DB::getQueryLog());



                $nestedData['sno'] = $i;
                $nestedData['category_name'] = $val->category_name;
                $nestedData['total_courses'] = $val->total_courses;
				$nestedData['id'] = base64_encode($val->id);
                $nestedData['participands'] = $chapters;
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
    public function getNichesubcatDetailshq(Request $request)
    {
        $categoryid = base64_decode($request->input('id'));
        $departmentid="";
		$userdesignationid="";
		$userofficeid="";
		
		$userid = auth()->user()->id;
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)
					->select('office_id','designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
				$userofficeid = $user[0]->office_id;
             }
        }
		$userofficedesids=array();
		
		$nicuseroffice = User::join('user_details', 'users.id', '=', 'user_details.user_id')
					->where('user_details.office_id',$userofficeid)->groupBy('user_details.designation_id')->get();
		foreach($nicuseroffice as $office){
			$userofficedesids[]=$office->designation_id;
		}
		
		$parentiddata = DB::table('locations')->where('id',$userofficeid)
					->select('id','parent_office_id')->first();
		
		$parentid = $parentiddata->parent_office_id;
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'category_name',
                            2=> 'total_courses',
                            3=> 'participands',
			 				4=> 'id',
                        );
		$limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
       
        $courses=DB::table("sub_categories")->join('courses', 'sub_categories.id', '=', 'courses.sub_cat_id')
        		->select('sub_categories.id as id', 'sub_categories.name as category_name', DB::raw('count(courses.id) as total_courses'))
        		->where('sub_categories.status','1')
        		->where('sub_categories.niche_area','1')->where('courses.published','1')
                ->where('sub_categories.cat_id',$categoryid)
                ->groupBy('sub_categories.id')
               ->get();
             
       $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                // DB::enableQueryLog();
                $chapters = DB::table('courses')
                ->join('certificates', 'certificates.course_id', '=', 'courses.id')
                ->join('users', 'certificates.user_id', '=', 'users.id')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('states','states.id', '=', 'locations.state_id')
                ->where('locations.parent_office_id','=',0)
                ->where('courses.published',"1")->where('courses.sub_cat_id',$val->id)->groupBy('courses.sub_cat_id');
                
                if(!empty($request->division_id)){
                    $chapters=$chapters->Where('euft.div_code',base64_decode($request->division_id));
                                           
                }if(!empty($request->designation_id)){
                    $chapters=$chapters->Where('user_details.designation_id',base64_decode($request->designation_id));
                                           
                }
              
                if(!empty($request->functionalrole_id)){
                    $chapters=$chapters->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                            
                }
                if(!empty($request->state_id)){
                    $chapters=$chapters->Where('locations.state_id',base64_decode($request->state_id));
                                            
                }
                if($request->startdate!='All Year' && !empty($request->startdate)){
                    $chapters=$chapters->WhereYear('certificates.created_at',$request->startdate);
                                            
                }
                
                else{
                    $chapters = $chapters;
                }
                $chapters = $chapters ->count();
              
 //dd(DB::getQueryLog());



                $nestedData['sno'] = $i;
                $nestedData['category_name'] = $val->category_name;
                $nestedData['total_courses'] = $val->total_courses;
				$nestedData['id'] = base64_encode($val->id);
                $nestedData['participands'] = $chapters;
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
    public function Months()  //To change the vertical list if year is selected
    {
        $output = array();
        
        $months = array('January'=>'01','February'=>'02','March'=>'03','April'=>'04','May'=>'05','June'=>'06','July'=>'07','August'=>'08','September'=>'09','October'=>'10','November'=>'11','December'=>'12');

        $date=date('m');
        
        foreach($months as $name => $value){
            $output[$name] = $value;
            // if($date == $value){
            //     break;
            // }
        }
                                         
        return json_encode($output);
         
    }

public function getstatedesigsubcatDetails(Request $request)
    {
       
        $state_name = $request->input('id');
        
        $departmentid="";
		$userdesignationid="";
		$userofficeid="";
		
		$userid = auth()->user()->id;
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)
					->select('office_id','designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
				$userofficeid = $user[0]->office_id;
             }
        }
		$userofficedesids=array();
		
		// $nicuseroffice = User::join('user_details', 'users.id', '=', 'user_details.user_id')
		// 			->where('user_details.office_id',$userofficeid)->groupBy('user_details.designation_id')->get();
		// foreach($nicuseroffice as $office){
		// 	$userofficedesids[]=$office->designation_id;
		// }
		
		// $parentiddata = DB::table('locations')->where('id',$userofficeid)
		// 			->select('id','parent_office_id')->first();
		
		// $parentid = $parentiddata->parent_office_id;
		// $startdate=$request->input('startdate');
        // $enddate=$request->input('enddate');
        // $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'category_name',
                            2=> 'total_courses',
                            3=> 'participands',
			 				4=> 'id',
                        );
		$limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
      // DB::enableQueryLog();
        $statedesigdetails=DB::select("select state_name,designation,count(*)tot,count((case when(mdp_mandatory_courses_compl + tdp_mandatory_courses_compl + tdp_mandatory_courses_asperworkarea_compl) >= 1 then
        user_details_2021.empcode else null end)) as mandatorycompleted2021,count((case when( mdp_mandatory_courses_prog-mdp_mandatory_courses_compl + tdp_mandatory_courses_prog + tdp_mandatory_courses_asperworkarea_progress) >= 1 and(mdp_mandatory_courses_compl + tdp_mandatory_courses_compl + tdp_mandatory_courses_asperworkarea_compl < 1) then
        user_details_2021.empcode else null end)) as mandatoryprogress2021 from user_details_2021 where state_name='".$state_name."' and  designation in
        ('Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F','Scientist-G') group by designation");
//dd(DB::getQueryLog());
//dd($certificat);
//dd($courses);

$totalData = count($statedesigdetails);
$totalFiltered = $totalData; 

$data = array();
$i="1";
if(!empty($statedesigdetails))
{

    foreach ($statedesigdetails as $val)
    { 
        $totusers=$val->tot;
        $mandatorycompleted=$val->mandatorycompleted2021;
        $mandatoryprogress=$val->mandatoryprogress2021;
        $mandatoryprogress2021= $mandatoryprogress;
        $mandatoryincompleted2021= $totusers-($mandatorycompleted+$mandatoryprogress2021);
        $nestedData['sno'] = $i;
        $nestedData['state_name'] = $val->state_name;
        $nestedData['designation'] = $val->designation;
        $nestedData['tot'] = $val->tot;
        $nestedData['mandatorycompleted2021'] = $val->mandatorycompleted2021;
        $nestedData['mandatoryprogress2021'] = $mandatoryprogress2021;
        $nestedData['mandatoryincompleted2021'] = $mandatoryincompleted2021;
        $data[] = $nestedData;
        $i++;
    }
}
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }





    public function getstatedesigSubCategoryCourses(Request $request)
    {
   
        $designation = $request->input('id');
        $status = $request->input('status');
        $state = $request->input('state');
        
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
              
                        );

        
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       
        // $courses= DB::table("courses")
        //             ->select('id as id','title as title','difficulty_id as difficulty_id')
        //             ->where('sub_cat_id',$categoryid)
        //             ->where('published','1')
        //             ->get();
        if($status=='completed'){
        $statedesigdetails=DB::select("SELECT `name`,`empcode`,`email`,`designation`,`state_name`,mdp_mandatory_courses_compl,tdp_mandatory_courses_compl,tdp_mandatory_courses_asperworkarea_compl,functional_role FROM `user_details_2021` WHERE designation='".$designation."' and state_name='".$state."' and (mdp_mandatory_courses_compl + tdp_mandatory_courses_compl + tdp_mandatory_courses_asperworkarea_compl) >= 1");
        }
        if($status=='progress'){
          
        $statedesigdetails=DB::select("SELECT `name`,`empcode`,`email`,`designation`,`state_name`,(mdp_mandatory_courses_prog-mdp_mandatory_courses_compl)as mdp_mandatory_courses_prog,(tdp_mandatory_courses_prog)as tdpprog,(tdp_mandatory_courses_asperworkarea_progress)as tdpprogworkarea,functional_role FROM `user_details_2021` WHERE designation='".$designation."' and state_name='".$state."' and (mdp_mandatory_courses_prog - mdp_mandatory_courses_compl + tdp_mandatory_courses_prog + tdp_mandatory_courses_asperworkarea_progress) >= 1 and (mdp_mandatory_courses_compl + tdp_mandatory_courses_compl + tdp_mandatory_courses_asperworkarea_compl)<1 ");
        }
        if($status=='incomplete'){
         
            $statedesigdetails=DB::select("SELECT `name`,`empcode`,`email`,`designation`,`state_name`,(mdp_mandatory_courses_prog-mdp_mandatory_courses_compl)as mdp_mandatory_courses_prog,(tdp_mandatory_courses_prog)as tdpprog,(tdp_mandatory_courses_asperworkarea_progress)as tdpprogworkarea,functional_role FROM `user_details_2021` WHERE designation='".$designation."' and state_name='".$state."' and (mdp_mandatory_courses_prog + tdp_mandatory_courses_prog+ tdp_mandatory_courses_asperworkarea_progress) <= 0");

        }
    
       $totalData = count($statedesigdetails);
    
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($statedesigdetails))
        {

            foreach ($statedesigdetails as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->name;
                $nestedData['empcode'] = $val->empcode;
                $nestedData['email'] = $val->email;
                $nestedData['designation'] = $val->designation;
                $nestedData['state_name'] = $val->state_name;
                if($status=='completed'){
                $nestedData['mdp_mandatory_courses_compl'] = $val->mdp_mandatory_courses_compl;
                $nestedData['tdp_mandatory_courses_compl'] = $val->tdp_mandatory_courses_compl;
                $nestedData['tdp_mandatory_courses_asperworkarea_compl'] = $val->tdp_mandatory_courses_asperworkarea_compl;
                }
                if($status=='progress'){
                    $nestedData['mdp_mandatory_courses_compl'] = $val->mdp_mandatory_courses_prog;
                    $nestedData['tdp_mandatory_courses_compl'] = $val->tdpprog;
                    $nestedData['tdp_mandatory_courses_asperworkarea_compl'] = $val->tdpprogworkarea;
                }
                if($status=='incomplete'){
                    $nestedData['mdp_mandatory_courses_compl'] = $val->mdp_mandatory_courses_prog;
                    $nestedData['tdp_mandatory_courses_compl'] = $val->tdpprog;
                    $nestedData['tdp_mandatory_courses_asperworkarea_compl'] = $val->tdpprogworkarea;
                }
                $nestedData['functional_role'] = $val->functional_role;
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

}