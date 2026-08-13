<?php

namespace App\Http\Controllers\Backend\Admin;
use App\Exceptions\GeneralException;
use App\Http\Controllers\Traits\FileUploadTrait;
use App\Http\Requests\Admin\UpdateSigningRequest;
use App\Http\Requests\Admin\StoreSigningRequest;
use App\Models\Locations;
use App\Models\Userdetail;
use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use App\Models\Departments;
use App\Models\Sign;


class SigningController extends Controller
{    
    public function index()
    {       
        
        /*For Office Location*/
        $officeLocation = auth()->user()->officeLocation->parent_office_id;
        
        return view('backend.signs.index', compact('officeLocation'));
    }
    
        public function getData(Request $request)
    {
        if(!($request->ajax())){
            abort('404');
        }   
        $has_view = false;
        $has_delete = false;
        $has_trashed = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $tracks = "";
        $userDetails=DB::table('user_details')->where('user_id',auth()->user()->id)->first();
        $location=DB::table('locations')->where('id',$userDetails->office_id)->first();
        $officeLocation = $location->parent_office_id;
    $adminData = DB::table('user_tracks')->where('user_id', auth()->user()->id)->get();
    $authorizedTracks = $adminData->pluck('track_id');
    $authorizedStates = $adminData->pluck('state_id');
        if(auth()->user()->is_admin===1  && $authorizedStates->search(44) ===0  && $officeLocation==0){   
        $signs=DB::table('signs')
                     ->join('departments','signs.department_id','=','departments.id')
                     ->join('users','signs.officer_id','=','users.id')
                     ->join('tracks','signs.track_id','=','tracks.id')
                     ->join('locations','signs.office_id','=','locations.id')
                     ->select('signs.id','signs.status','tracks.name','locations.office_name', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"),'departments.department_name')    
                     ->orderBy('signs.id', 'desc')->get();
        }else{
            $department_id = session('department_id');
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('office_id')->first();
            $signs=DB::table('signs')
                     ->join('departments','signs.department_id','=','departments.id')
                     ->join('users','signs.officer_id','=','users.id')
                     ->join('tracks','signs.track_id','=','tracks.id')
                     ->join('locations','signs.office_id','=','locations.id')
                     ->select('signs.id','signs.status','tracks.name','locations.office_name', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"),'departments.department_name')
                     ->where('departments.id',$department_id)
                     ->where('signs.deleted_at', '0')
                     ->where('locations.id',$user->office_id)
                     ->orderBy('signs.id', 'desc')->get();         
        }
        /*For Office Location*/
        $officeLocation = 1;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('office_id')->get();
            if(count($user) > 0){
                $location = DB::table('locations')->where('id',$user[0]->office_id)->select('parent_office_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            }
        }          
         if (auth()->user()->isAdmin() ) {
            $has_view = true;
            $has_edit = true;
            $has_trashed = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;
        }elseif(auth()->user()->is_admin == 1){
            $has_view = true;
            $has_edit = true;
            $has_trashed = true;
            $has_delete = false;
            $has_publish = true;
            $has_unpublish = true;
        }
        return DataTables::of($signs)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_trashed, $has_delete ,$has_publish, $has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                $trashed = "";
                if ($has_edit) {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.signing.edit', ['signing' => $q->id])])
                        ->render();
                    $view .= $edit;
                }
                if ($has_delete) {
                    $delete = view('backend.datatable.action-delete')
                        ->with(['route' => route('admin.signing.destroy', ['signing' => $q->id])])
                        ->render();
                    $view .= $delete;
                }
                 if ($has_publish || $has_unpublish) {
                         if($q->status == 1){
                     $publish = view('backend.datatable.action-unpublish')
                         ->with(['route' => route('admin.signing.unpublish', ['id' => $q->id])])
                         ->render();
                     $view .= $publish;
                         }
                         
                         else{
                        $unpublish = view('backend.datatable.action-publish')
                         ->with(['route' => route('admin.signing.publish', ['id' => $q->id])])
                         ->render();
                     $view .= $unpublish;        
                         }
                 }
                      
                return $view;
            })
            ->editColumn('status', function ($q) {
                return ($q->status == 1) ? "Enabled" : "Disabled";
            })
            ->rawColumns(['actions'])
            ->make();
    }
    
    public function create()
    {
        $blankArr = array("" => "Please select");
        $users =  $blankArr;
        
        /*For Office Location*/
        $officeLocation = 1;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('office_id')->get();
            if(count($user) > 0){
                $location = DB::table('locations')->where('id',$user[0]->office_id)->select('parent_office_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            }
        }
        
        if(auth()->user()->is_admin == 1 ){
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;
            $officeID = $userdetails[0]->office_id;

            $department = Departments::where('id', '=', $deptId)->pluck('department_name', 'id');

            $tracks1 = DB::table('tracks')->join('user_tracks','user_tracks.track_id','=','tracks.id')->where('department_id', '=', $deptId)->where('status', '=', 1)->pluck('tracks.name', 'tracks.id');
            if(count($tracks1)>1){
                $tracks = DB::table('tracks')->join('user_tracks','user_tracks.track_id','=','tracks.id')->where('department_id', '=', $deptId)->where('status', '=', 1)->select('tracks.name', 'tracks.id')->pluck('tracks.name', 'tracks.id')->prepend('Please select', '');
            }else{
                $tracks = DB::table('tracks')->join('user_tracks','user_tracks.track_id','=','tracks.id')->where('department_id', '=', $deptId)->where('status', '=', 1)->select('tracks.name', 'tracks.id')->pluck('tracks.name', 'tracks.id');
            }

            $office = DB::table('locations')->where('status', 1)->select('office_name', 'id')->where('department_id', '=', $deptId)->where('id', '=', $officeID)->pluck('office_name', 'id');
        }else{
            $department = Departments::where('status', '=', 1)->pluck('department_name', 'id')->prepend('Please select', '');
            $office = DB::table('locations')->where('status', 1)->select('office_name', 'id')->pluck('office_name', 'id')->prepend('Please select', '');
            $tracks = DB::table('tracks')->where('status', '=', 1)->select('name', 'id')->pluck('name', 'id')->prepend('Please select', '');
            
        }

       return view('backend.signs.create',compact('department','users','office','tracks'));
    }

    public function store(StoreSigningRequest $request)
    {
        $request->request->add(['created_by'=> auth()->user()->id]);
        $signs = Sign::create($request->all());
    $signs->save(); 
    return redirect()->route('admin.signing.index')->withFlashSuccess(trans('alerts.backend.general.created'));
    }

    public function edit($id)
    { 
        /*For Office Location*/
        $officeLocation = 1;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('office_id')->get();
            if(count($user) > 0){
                $location = DB::table('locations')->where('id',$user[0]->office_id)->select('parent_office_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            }
        }
        
        if(auth()->user()->is_admin == 1 && $officeLocation == 0){
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;
            $officeID = $userdetails[0]->office_id;
            $department = Departments::where('id', '=', $deptId)->pluck('department_name', 'id');
            $office = DB::table('locations')->select('office_name', 'id')->where('department_id', '=', $deptId)->where('id', '=', $officeID)->pluck('office_name', 'id');
            $tracks1 = DB::table('tracks')->join('user_tracks','user_tracks.track_id','=','tracks.id')->where('department_id', '=', $deptId)->where('status', '=', 1)->pluck('tracks.name', 'tracks.id');
            if(count($tracks1)>1){
                $tracks = DB::table('tracks')->join('user_tracks','user_tracks.track_id','=','tracks.id')->where('department_id', '=', $deptId)->where('status', '=', 1)->select('tracks.name', 'tracks.id')->pluck('tracks.name', 'tracks.id')->prepend('Please select', '');
            }else{
                $tracks = DB::table('tracks')->join('user_tracks','user_tracks.track_id','=','tracks.id')->where('department_id', '=', $deptId)->where('status', '=', 1)->select('tracks.name', 'tracks.id')->pluck('tracks.name', 'tracks.id');
            }

        }else{

            $signs = DB::table('signs')->join('departments','signs.department_id','=','departments.id')->where('signs.id',$id)->first();
            $department = Departments::where('status', '=', 1)->pluck('department_name', 'id')->prepend('Please select', '');
            $office = Locations::where('status', '=', 1)->where('department_id', '=', $signs->department_id)->pluck('office_name', 'id')->prepend('Please select', '');
            
            $tracks = DB::table('tracks')->where('status', '=', 1)->where('department_id', '=', $signs->department_id)->select('tracks.name', 'tracks.id')->pluck('tracks.name', 'tracks.id')->prepend('Please select', '');
        }
        $signs1 = DB::table('signs')->join('departments','signs.department_id','=','departments.id')->where('signs.id',$id)->first();
    
        $users =Userdetail::select(DB::raw('CONCAT(users.emp_code, " | ", users.first_name, " | ", users.last_name, " | ", designations.designation) AS full_name'), 'users.id')
                        ->join('users','user_details.user_id','=','users.id')
                        ->join('designations','user_details.designation_id','=','designations.id')                        
                        ->where('user_details.office_id', '=', $signs1->office_id)
                        ->pluck('full_name', 'users.id')       
                        ->prepend('Please select', '');                       
        
        $signs = DB::table('signs')
                    ->join('departments','signs.department_id','=','departments.id')
                    ->join('users','signs.officer_id','=','users.id')
                    ->join('tracks','signs.track_id','=','tracks.id')
                    ->select('signs.id','signs.department_id as departmentid','signs.status','signs.officer_id as firstname',  'signs.office_id as office','tracks.id as tracks','signs.designation_division_eng','signs.designation_division_hindi')
                    ->where('signs.id',$id)
                    ->first();

        return view('backend.signs.edit', compact('signs','department','users','office','tracks'));
    }
   
    public function update(UpdateSigningRequest $request, $id)
    {
        $department_id = $request->department_id;
        $office_id = $request->office_id;
        $track_id = $request->track_id;
        $officer_id = $request->officer_id;
        $status = $request->status;
        DB::table('signs')
        ->where('id', $id)  
        ->update(array(
                     'department_id' => $department_id,
                     'office_id' => $office_id,
                     'track_id' => $track_id,
                     'officer_id'=>$officer_id,
                     'designation_division_eng'=>$request->designation_division_eng,
                     'designation_division_hindi'=>$request->designation_division_hindi,
                     'created_by'=> auth()->user()->id
                    )
                );
        return redirect()->route('admin.signing.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }
    public function destroy($id)
    {
       DB::table('signs')->where('id', $id)->delete(); 
       return redirect()->route('admin.signing.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }


	public function unpublish($id)
    {
        $status=0;
        DB::table('signs')
        ->where('id', $id)  
        ->update(array('status' => $status));
        return redirect()->route('admin.signing.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }


///////////////////////////////////////////////////////////////////////publish Designations 
      public function publish($id)
    {
        $status=1;
       DB::table('signs')
        ->where('id', $id)         
        ->update(array('status' => $status));
        return redirect()->route('admin.signing.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }

    /// For Trashed Work Method

    public function trash($id)
    {
        $status=1;
       DB::table('signs')
        ->where('id', $id)        
        ->update(array('deleted_at' => $status));
        return redirect()->route('admin.signing.index')->with('trashed', 'Record has been deleted');
    }
    
    public function departmentFilter($id) 
    {
        $alldata=array();
        /* For Office Location */
        $office = DB::table("locations")
                    ->where("department_id",$id)
                    ->where('status', 1)
                    ->select("office_name","id")
                    ->pluck('office_name','id');      
        
        return json_encode($office);
    }
    public function officeFilter($id) 
    {
        /* For City */
        $office = DB::table("users")
                    ->join('user_details','user_details.user_id','=','users.id')
                    ->join('locations','user_details.office_id','=','locations.id')
                    ->join('designations','user_details.designation_id','=','designations.id')                   
                    ->select('users.id',DB::raw("CONCAT(users.first_name,' ',users.last_name) AS officer_name"),'users.emp_code as emp_code','designations.designation')                    
                    ->where('users.active',1)
                    ->where('user_details.office_id',$id)                  
                    ->groupBy('users.id')
                    ->get();        
        return json_encode($office);
    }
    
}
