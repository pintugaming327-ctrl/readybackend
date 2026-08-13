<?php

namespace App\Http\Controllers\Backend\Auth\User;

use App\Models\Auth\User;
use App\Models\Ministry;
use App\Models\Departments;
use App\Models\Track;
use App\Models\User2;
use DB;
use App\Http\Controllers\Controller;
use App\Events\Backend\Auth\User\UserDeleted;
use App\Repositories\Backend\Auth\RoleRepository;
use App\Repositories\Backend\Auth\UserRepository;
use App\Repositories\Backend\Auth\PermissionRepository;
use App\Http\Requests\Backend\Auth\User\StoreUserRequest;
use App\Http\Requests\Backend\Auth\User\ManageUserRequest;
use App\Http\Requests\Backend\Auth\User\UpdateUserRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DataTables;
use Auth;
use App\Models\Userdetail;
use Redirect;
/**
 * Class UserController.
 */
class UserController extends Controller 
{
    /**
     * @var UserRepository
     */
    protected $userRepository;

    /**
     * UserController constructor.
     *
     * @param UserRepository $userRepository
     */

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
        if(isset(auth()->user()->id)){
        if(!auth()->user()->isAdmin()){
            return abort(403);
        }
        }
    }

    /**
     * @param ManageUserRequest $request
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index(ManageUserRequest $request, User $user)
    { 
        return view('backend.auth.user.index');
    }

    public function get_active_users_data(Request $request){
        $department_id = session('department_id');
        $data = User::join('user_details','user_details.user_id','users.id')
        ->select('users.first_name','users.last_name','users.emp_code','users.id','users.email','users.updated_at','user_details.department_id')
        ->where('users.active','=','1')
        ->where('user_details.department_id',$department_id)->get();
        
        return DataTables::of($data)
             ->addIndexColumn()
             ->editColumn('updated_at', function ($q) {
                
                return $q->updated_at->diffForHumans();
            })
                        
             ->addColumn('actions', function ($q) use ( $request) {
                                    
                 return $q->action_buttons;;
 
             })
             ->rawColumns(['actions'])
             ->make();
    
    }

    /**
     * @param ManageUserRequest    $request
     * @param RoleRepository       $roleRepository
     * @param PermissionRepository $permissionRepository
     *
     * @return mixed
     */
    public function create(ManageUserRequest $request, RoleRepository $roleRepository, PermissionRepository $permissionRepository)
    { 
    	if(auth()->user()->isAdmin()){
    		$ministry = Ministry::where('status', '=', 1)->pluck('ministry_name', 'id')->prepend('Please select', '');
       		$departments = Departments::where('status', '=', 1)->pluck('department_name', 'id')->prepend('Please select', '');
    	}else{
    		$department_id = session('department_id');
    		$ministry = Ministry::where('status', '=', 1)->pluck('ministry_name', 'id');
       		$departments = Departments::where('status', '=', 1)->where('id',$department_id)->pluck('department_name', 'id');
    	}	
		 
        $users = User::pluck('first_name', 'id')->prepend('Please select', '');
        return view('backend.auth.user.create', compact('ministry','users','departments'))
            ->withRoles($roleRepository->with('permissions')->get(['id', 'name']))
            ->withPermissions($permissionRepository->get(['id', 'name']));
    }

    /**
     * @param StoreUserRequest $request
     *
     * @return mixed
     * @throws \Throwable
     */
    public function store(StoreUserRequest $request)
    {
        //dd($request->all());
		/*$data = array();
    	$data['first_name'] = $request->firstname;
    	$data['last_name'] = $request->	lastname;
    	$data['email'] = $request->email;
		
		
		
		$users = \DB::connection('mysql')->table('users')->get();
		echo "<pre>";   
        print_r($users); exit;
		
		*/
        $user=$this->userRepository->create($request->only(
            'first_name',
            'last_name',
            'email',
            'phone',
            'password',
            'emp_code',
           //'moodle',
            'is_admin',
            'active',
            'confirmed',
			'registration_type',
            'confirmation_email',
            'roles',
            'permissions'

        ));
		  //dd($user);
		 $insertedId=$user->id;
	
		 $ministry_id=$request->input('ministry_id');
		 $department_id=$request->input('department_id');
		 $office_id=$request->input('office_id');
		 $designation_id=$request->input('designation_id');
         $reportingmanager_id = $request->input('reportingmanager_id');
         $organisationaldept_id = $request->input('organisationaldept_id');
         $organisationaldept_role = $request->input('organisationaldept_role');

         $hog = $request->input('hog');
         $hod = $request->input('hod');

         $phone = $request->input('phone');

         $user_phone = DB::table('users')->where('id',$insertedId)->update(
                [
                    'phone' => $phone, 
                ]
            );
         //$moodle = $request->input('moodle');
         
		 // $userdetails = new UserDetails();
         $userdetails = new Userdetail();
         
         $userdetails->user_id= $insertedId;
         $userdetails->ministry_id= $ministry_id;
         $userdetails->department_id= $department_id;
		 $userdetails->office_id= $office_id;
		 $userdetails->designation_id= $designation_id;
         $userdetails->reportingmanager_id= $reportingmanager_id;
         $userdetails->organisationaldept_id= $organisationaldept_id;
		//$userdetails->organisationaldept_id= "student";
         $userdetails->organisationaldept_role= $organisationaldept_role;

         $userdetails->hog_id= $hog;
         $userdetails->hod_id= $hod;


         //$userdetails->moodle_id= $moodle;
		 $userdetails->save();

         if(isset($request->track_id) && !empty($request->track_id)){
             foreach ($request->track_id as $trackId) {
                if($trackId != ""){
                    $user_tracks = DB::table('user_tracks')->insert(
                        [
                        'user_id' => $insertedId, 
                        'track_id' => $trackId, 
                        ]
                    );
                }
             }
         }

        if(empty($request->hog)){
            $user_hog = DB::table('user_details')->where('user_id',$insertedId)->update(
                [
                    'hog_id' => $insertedId, 
                ]
            );
        }

        if(empty($request->hod)){
            $user_hod = DB::table('user_details')->where('user_id',$insertedId)->update(
                [
                    'hod_id' => $insertedId, 
                ]
            );
        }


         if(empty($request->reportingmanager_id)){
            $user_hod = DB::table('user_details')->where('user_id',$insertedId)->update(
                [
                    'reportingmanager_id' => $insertedId, 
                ]
            );
        }

        return redirect()->route('admin.auth.user.index')->withFlashSuccess(__('alerts.backend.users.created'));
    }

    /**
     * @param ManageUserRequest $request
     * @param User              $user
     *
     * @return mixed
     */
    public function show(ManageUserRequest $request, User $user)
    {
        $userid = $user->id;

        $data = DB::table('user_details')
                   ->join('ministry', 'user_details.ministry_id', '=', 'ministry.id')
                   ->join('departments','user_details.department_id','=','departments.id')
                   ->join('locations','user_details.office_id','=','locations.id')
                   ->join('designations','user_details.designation_id','=','designations.id')
                   ->join('organization_departments','user_details.organisationaldept_id','=','organization_departments.id')
                   ->join('department_role','user_details.organisationaldept_role','=','department_role.id')
                   ->select('user_details.id as id','ministry.ministry_name','departments.department_name','locations.office_name','designations.designation','organization_departments.department_name as deptname','department_role.role_name','user_details.default_profile as profile')
                   ->where('user_details.user_id', $userid)
                   ->get();
                   session(['userid' => $userid]);
        $ministry = Ministry::where('status', '=', 1)->pluck('ministry_name', 'id')->prepend('Please select', '');
        $users = User::pluck('first_name', 'id')->prepend('Please select', '');
        return view('backend.auth.user.show', compact('ministry','users','data'))
            ->withUser($user);
            session(['userid' => $userid]);
    }

    /** 
     * @param ManageUserRequest    $request
     * @param RoleRepository       $roleRepository
     * @param PermissionRepository $permissionRepository
     * @param User                 $user
     *
     * @return mixed
     */
    public function edit(ManageUserRequest $request, RoleRepository $roleRepository, PermissionRepository $permissionRepository, User $user)
    {

        $userid = $user->id;
        //DB::enableQueryLog();
        $users = DB::table('users')
                   ->join('user_details', 'users.id', '=', 'user_details.user_id')
                   ->join('ministry', 'user_details.ministry_id', '=', 'ministry.id')
                   //->join('departments','user_details.department_id','=','departments.id')
                   //->join('locations','departments.id','=','locations.department_id')
                   //->join('designations','user_details.designation_id','=','designations.id')
                   //->join('organization_departments','user_details.organisationaldept_id','=','organization_departments.id')
                   //->join('department_role','user_details.organisationaldept_role','=','department_role.id')
                   // ->select('users.first_name','users.last_name','users.email','users.emp_code','user_details.moodle_id','users.registration_type','user_details.reportingmanager_id','ministry.ministry_name','departments.department_name','locations.office_name','designations.designation','organization_departments.department_name','department_role.role_name')
                   ->select('users.first_name','users.last_name','users.email','users.emp_code','ministry.ministry_name')
                   ->where('users.id', $userid)
                   ->get();
                   //dd($users);
          //         $query = DB::getQueryLog();
            //   print_r($query);
        $ministry = Ministry::where('status', '=', 1)->pluck('ministry_name', 'id')->prepend('Please select', '');
		
		$track = DB::table('tracks')->where('status', 1)->pluck('name', 'id')->prepend('Please select', '');
       //$users = User::pluck('first_name', 'id')->prepend('Please select', '');
        return view('backend.auth.user.edit', compact('ministry','users','track'))
            ->withUser($user)
			
            ->withRoles($roleRepository->get())
            ->withUserRoles($user->roles->pluck('name')->all())
            ->withPermissions($permissionRepository->get(['id', 'name']))
            ->withUserPermissions($user->permissions->pluck('name')->all());
    }

    /**
     * @param UpdateUserRequest $request
     * @param User              $user
     *
     * @return mixed
     * @throws \App\Exceptions\GeneralException
     * @throws \Throwable
     */
	
	
     public function update(UpdateUserRequest $request, User $user)
     {
         $this->userRepository->update($user, $request->only(
             'first_name',
             'last_name',
             'email',
             'phone',
            'emp_code',
             'moodle',
             'is_admin'
             //'roles',
            //'permissions'
         ));
		
         return redirect()->route('admin.auth.user.index')->withFlashSuccess(__('alerts.backend.users.updated'));
    }
	

    /**
     * @param ManageUserRequest $request
     * @param User              $user
     *
     * @return mixed
     * @throws \Exception
     */
    public function destroy(ManageUserRequest $request, User $user)
    {
        $this->userRepository->deleteById($user->id);

        event(new UserDeleted($user));

        return redirect()->route('admin.auth.user.deleted')->withFlashSuccess(__('alerts.backend.users.deleted'));
    }
	
	 public function departmentFilter($id)
    {
       if(auth()->user()->isAdmin()){
       		$departments = Departments::where('ministry_id', $id)->where('status', '=', 1)->pluck('department_name', 'id');
       }else{
        	$department_id = session('department_id');
			$departments = Departments::where('ministry_id', $id)->where('id', $department_id)->where('status', '=', 1)->pluck('department_name', 'id');
       }	
       
        // $departments = DB::table("departments")
        //             ->where("ministry_id",$id)
        //             ->select("department_name","id")
        //             ->pluck('department_name','id')
        //             ;
                return json_encode($departments);
    }
	
	 public function officeFilter($id)
    {
        $departmentChangeArr = array();

        $locations = DB::table("locations")
                    ->where("department_id",$id)
                    ->where("status",'1')
                    ->select("office_name","id")
                    ->pluck('office_name','id');

        $tracks = DB::table("tracks")
                    ->where("department_id",$id)
                    ->where("status",'1')
                    ->select("name","id")
                    ->pluck('name','id');

        $deptorg = DB::table("organization_departments")
                    ->where("department_id", $id)
                    ->where("status",'1')
                    ->select("department_name","id")
                    ->pluck('department_name','id');

       $deptrole = DB::table("department_role")
                    ->where("status",'1')
                    ->where("department_id", $id)
                    ->select("role_name","id")
                    ->pluck('role_name','id');

       $designation = DB::table("designations")
                    ->where("department_id",$id)
                    ->where("status",'1')
                    ->select("designation","id")
                    ->pluck('designation','id');


        $hog = DB::table("users")
                    ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('designations','user_details.designation_id','=','designations.id')
                    ->where("user_details.department_id",$id)
                    ->where("users.active", 1)
                    ->groupBy("users.id")
                    ->select("users.first_name as first_name","users.last_name as last_name","users.emp_code as emp_code","users.id as id","designations.designation as desi")
                    //->pluck('first_name','user_id');
                    ->get();

        $hod = DB::table("users")->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->where("user_details.department_id",$id)
                    ->join('designations','user_details.designation_id','=','designations.id')
                    ->where("users.active", 1)
                    ->groupBy("users.id")
                    ->select("users.first_name as first_name","users.last_name as last_name","users.emp_code as emp_code","users.id as id","designations.designation as desi")
                    //->pluck('first_name','user_id');
                    ->get();

        $departmentChangeArr['tracks'] = $tracks;
        $departmentChangeArr['locations'] = $locations;
        $departmentChangeArr['deptorg'] = $deptorg;
        $departmentChangeArr['deptrole'] = $deptrole;
        $departmentChangeArr['designation'] = $designation;
        $departmentChangeArr['hog'] = $hog;
        $departmentChangeArr['hod'] = $hod;

        return json_encode($departmentChangeArr);
    }
	
	//track details add by sudhir 13/feb/2020
	public function trackuser( User $user)
    {
        $trackUserArr = array();
		$userid = $user->id;
     	$track[] = DB::table('user_details')
                ->join('tracks', 'tracks.department_id', '=', 'user_details.department_id')
				->where("user_details.user_id",$userid)
				->select("tracks.name","tracks.id")
                ->where("tracks.status",'1')
				->pluck('tracks.name','tracks.id');
        //$trackUserArr['trackuser'] = $track;

        return json_encode($track);
    }

	public function designationFilter($id, $departmentid)
    {
        $departmentChangeArr = array();
        $designation = DB::table("designations")
                        ->where("department_id",$departmentid)
                        ->where("status",'1')
                        ->select("designation","id")
                        ->pluck('designation','id');
                    

        $user = DB::table('user_details')
                ->join('users', 'users.id', '=', 'user_details.user_id')
                ->join('designations','user_details.designation_id','=','designations.id')
                ->where("users.active", 1)
                //->where("user_details.office_id", $id)
                ->select("users.first_name as first_name","users.emp_code as emp_code", "users.id as id","designations.designation as desi")->get();


        $track = DB::table('tracks')
                ->where("department_id",$departmentid)
                ->select("name","id")
                ->where("status",'1')
                ->pluck('name','id');
                
        $departmentChangeArr['designation'] = $designation;
        $departmentChangeArr['user'] = $user;
        $departmentChangeArr['track'] = $track;
        return json_encode($departmentChangeArr);
    }

    public function updateuser(ManageUserRequest $request, User $user)
    {
        $value = session('userid');
        $ministry_id = $request->input('ministry_id');
        $department_id = $request->input('department_id');
        $office_id = $request->input('office_id');
        $designation_id = $request->input('designation_id');
        $reportingmanager_id = $request->input('reportingmanager_id');
        $organisationaldept_id = $request->input('organisationaldept_id');
        $organisationaldept_role = $request->input('organisationaldept_role');

        $hog = $request->input('hog');
        $hod = $request->input('hod');

        DB::table('user_details')->insert(
        ['user_id' => $value, 'ministry_id' => $ministry_id, 'department_id' => $department_id, 'office_id' => $office_id, 'office_id' => $office_id, 'designation_id' => $designation_id, 'reportingmanager_id' => $reportingmanager_id , 'organisationaldept_id' => $organisationaldept_id, 'organisationaldept_role' => $organisationaldept_role,'hog_id' => $hog,'hod_id' => $hod,'default_profile' =>1]);
         
       return redirect()->route('admin.auth.user.index')->withFlashSuccess(__('alerts.backend.users.created'));  
            
    }

    public function showuser(User $user)
    {     
        $value = session('userid');
        $result = DB::table('users')->where('id','=', $value)->first();
        $ministry = Ministry::where('status', '=', 1)->pluck('ministry_name', 'id')->prepend('Please select', '');
        $users = User::pluck('first_name', 'id')->prepend('Please select', '');
        return view('backend.auth.user.show.tabs.profile', compact('ministry','users','result'))
            ->withUser($user);
    }

    public function userstatus($id)
    {
        $result = DB::table('user_details')
                  ->where('id', $id)
                  ->update(['default_profile' => 0, 'prfile_change_at' => Carbon::now("Asia/Calcutta")]);
        return $result;
    }
    public function designationFilterDg($id)
    {
        $designationdg = DB::table("designations")
                    ->where("id",$id)
                    ->where("parent_designation_id",'0')
                    ->where("status",'1')
                    ->count();
                return json_encode($designationdg);
    }
}
