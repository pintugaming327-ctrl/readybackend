<?php
namespace App\Http\Controllers\Backend\Admin;
use App\Exceptions\GeneralException;
use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use App\Models\Departments;
use App\Models\Crt;
use App\Models\Track;
use App\Models\Category;
use App\Models\Year;
use App\Models\States;
use App\Models\Cities;
use App\Models\Designations;
use App\Models\InstituteIndustry;
use App\Http\Requests\Admin\StoreCrtRequest;
use App\Http\Requests\Admin\UpdateCrtRequest;
use App\Models\Crttraining;
use App\Models\ModeTrainging;
use App\Models\TrainingGroupPhoto;
use App\Models\TrainingPrerequisiteCourses;
use App\Models\Auth\User;
use Carbon\Carbon;
use Redirect;

class CrtController extends Controller
{

    public function index()
    {
       

        return view('backend.crts.index');
    }
    public function show()
    {
    }
    public function getData(Request $request)
    {

        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $tracks = "";

        /*For Office Location*/
        $officeLocation = 1;
       $isadmin =  DB::table('users')->select('is_admin')->where('id',auth()->user()->id)->where('is_admin','=','1')->first();
       
       if (isset(auth()->user()->id) && ($isadmin->is_admin == '1')) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();

            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $state_id = $location[0]->state_id;
            }
        }

        $track_id = DB::table('user_tracks')->where('user_id', '=', auth()->user()->id)->pluck('track_id')->toArray();

        if ($officeLocation == 0) {
            $crttrainings = DB::table('crttrainings')
                ->leftjoin('departments', 'crttrainings.department_id', '=', 'departments.id')
                ->leftjoin('tracks', 'crttrainings.track_id', '=', 'tracks.id')
                ->leftjoin('categories', 'crttrainings.category_id', '=', 'categories.id')
                ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                ->leftjoin('cities', 'crttrainings.city_id', '=', 'cities.id')
                ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->whereIn('crttrainings.training_for', ["Head Quarter", "PAN India"])
                ->select('crttrainings.id', 'departments.department_name', 'tracks.name as trackname', 'categories.name as categoryname', 'years.year as yearname', 'states.state as statename', 'cities.city as cityname', 'venues.address as venu', 'crttrainings.title as title', 'crttrainings.description as description', 'crttrainings.corempcode as coordinatecode', 'crttrainings.resourceempcode as resourceempcode', 'crttrainings.timing as timing', 'crttrainings.status', 'crttrainings.training_for', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'crttrainings.last_approval','crttrainings.nomination_required','crttrainings.designationid')
                ->orderBy('crttrainings.start_date', 'desc')
                ->whereIn('crttrainings.track_id', $track_id)
                ->get();
                
        
            } elseif (isset($state_id) && $officeLocation != 0) {

            $crttrainings = DB::table('crttrainings')
                ->leftjoin('departments', 'crttrainings.department_id', '=', 'departments.id')
                ->leftjoin('tracks', 'crttrainings.track_id', '=', 'tracks.id')
                ->leftjoin('categories', 'crttrainings.category_id', '=', 'categories.id')
                ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                ->leftjoin('cities', 'crttrainings.city_id', '=', 'cities.id')
                ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->where('crttrainings.state_id', $state_id)
                ->where('crttrainings.training_for', "State")
                ->select('crttrainings.id', 'departments.department_name', 'tracks.name as trackname', 'categories.name as categoryname', 'years.year as yearname', 'states.state as statename', 'cities.city as cityname', 'venues.address as venu', 'crttrainings.title as title', 'crttrainings.description as description', 'crttrainings.corempcode as coordinatecode', 'crttrainings.resourceempcode as resourceempcode', 'crttrainings.timing as timing', 'crttrainings.status', 'crttrainings.training_for', 'crttrainings.start_date', 'crttrainings.end_date','crttrainings.lastnominne', 'crttrainings.last_approval', 'crttrainings.nomination_required','crttrainings.designationid')
                ->orderBy('crttrainings.start_date', 'desc')->whereIn('crttrainings.track_id', $track_id)->get();
        } else {

            $crttrainings = DB::table('crttrainings')
                ->leftjoin('departments', 'crttrainings.department_id', '=', 'departments.id')
                ->leftjoin('tracks', 'crttrainings.track_id', '=', 'tracks.id')
                ->leftjoin('categories', 'crttrainings.category_id', '=', 'categories.id')
                ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                ->leftjoin('cities', 'crttrainings.city_id', '=', 'cities.id')
                ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->select('crttrainings.id', 'departments.department_name', 'tracks.name as trackname', 'categories.name as categoryname', 'years.year as yearname', 'states.state as statename', 'cities.city as cityname', 'venues.address as venu', 'crttrainings.title as title', 'crttrainings.description as description', 'crttrainings.corempcode as coordinatecode', 'crttrainings.resourceempcode as resourceempcode', 'crttrainings.timing as timing', 'crttrainings.status', 'crttrainings.training_for', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'crttrainings.last_approval','crttrainings.nomination_required','crttrainings.designationid')
                ->orderBy('crttrainings.start_date', 'desc')->whereIn('crttrainings.track_id', $track_id)->get();
        }
        $crtArr = array();
        $cnt = 0;
        $feedbackavail=DB::table('crttrainings')
        ->leftjoin('feedbacks','crttrainings.id','feedbacks.training_id')
        ->leftjoin('training_feedback','crttrainings.id','training_feedback.crt_id')
        ->where('crttrainings.feedback','Yes')
        ->whereNull('training_feedback.id')
        ->whereNull('feedbacks.id')
        ->pluck('crttrainings.id')->toArray();

        foreach ($crttrainings as $key => $value) {
            $trArr = array();
            $trArr['id'] = $value->id;
            $trArr['department_name'] = $value->department_name;
            $trArr['trackname'] = $value->trackname;
            $trArr['categoryname'] = $value->categoryname;
            $trArr['yearname'] = $value->yearname;
            $has_nomination = DB::table('tab_training_status')->where('crt_id', $value->id)->count();
            $trArr['has_nomination'] = $has_nomination;
            $trArr['state_city_venue'] = $value->statename . "/" . $value->cityname . "/" . $value->venu;
            $trArr['title'] = $value->title;
            $trArr['description'] = $value->description;
            $trArr['coordinatecode'] = $value->coordinatecode;
            $trArr['resourceempcode'] = $value->resourceempcode;
            $trArr['timing'] = $value->timing;
            $trArr['status'] = $value->status;
            if ($value->nomination_required == 1) {
                $trArr['nomination_required'] = "Yes";
            } else {
                $trArr['nomination_required'] = "No";
            }
            if(in_array($value->id,$feedbackavail)){
                $trArr['fb']=$feedbackavail;
                }else{
                    $trArr['fb']=""   ;
                }

            $trArr['designationid']=$value->designationid;

            if ($value->training_for == "PAN India") {
                $trArr['training_for'] = "PAN India";
            } elseif ($value->training_for == "Head Quarter") {
                $trArr['training_for'] = "Head Quarter";
            } elseif ($value->training_for == "State") {
                $trArr['training_for'] = $value->training_for;
            }
            $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . " to " . date("d-m-Y", strtotime($value->end_date));
            $trArr['start_date'] = date("d-m-Y", strtotime($value->start_date));
            $trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));

		 $trArr['last_date_nomination'] = Carbon::parse($value->lastnominne)->format('d-m-Y');
            $trArr['last_date_approval'] =  Carbon::parse($value->last_approval)->format('d-m-Y');
            $crtArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $crttrainings = collect($crtArr);

        if (auth()->user()->isAdmin()) {
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;
        } elseif (auth()->user()->is_admin == 1) {
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;
        }

        return DataTables::of($crttrainings)
            ->addIndexColumn()
            ->addColumn('yearname', function ($q) {
                return $q->yearname.' - '.$q->yearname+1;
            })
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request, $officeLocation) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.crt', 'label' => 'crt', 'value' => base64_encode($q->id)]);
                }
                if ($has_edit) {
                    if ($officeLocation == 0 && $q->training_for == "State") {
                    } else {
                        $edit = view('backend.datatable.action-edit')
                            ->with(['route' => route('admin.crt.edit', ['crt' => base64_encode($q->id)])])
                            ->render();
                    }
                    $view .= $edit;
                }
                if ($officeLocation == 0 && $q->training_for == "State") {
                } else {
                    if ($has_publish || $has_unpublish) {
                        if ($q->status == 1) {
                            $publish = view('backend.datatable.action-unpublish')
                                ->with(['route' => route('admin.crt.unpublish', ['id' => base64_encode($q->id)])])
                                ->render();
                            $view .= $publish;
                        } else {
                            $unpublish = view('backend.datatable.action-publish')
                                ->with(['route' => route('admin.crt.publish', ['id' => base64_encode($q->id)])])
                                ->render();
                            $view .= $unpublish;
                        }
                    }
                }
                $resource = '<a onclick="resourceval(' . $q->id . ');" class="btn btn-xs btn-secondary mb-1">Resource</a>';
                $view .= $resource;
                if($q->designationid){
                $designations = '&nbsp;<a onclick="designations(' . $q->id . ');" class="btn btn-xs btn-dark mb-1 text-white">Designations</a>';
                $view .= $designations;
                }else{
                    $roleid = '&nbsp;<a onclick="roles(' . $q->id . ');" class="btn btn-xs btn-dark mb-1 text-white">Functional Role</a>';
                    $view .= $roleid;

                }

                if($q->training_for != "State") {
                $view .= '&nbsp;<a href="' .route('admin.curriculum.curriculum_all_session',['crt'=>$q->id]).'" class="btn btn-xs btn-primary mb-1">Flyer</a>&nbsp;';
                $view .= '&nbsp;<a href="' .route('admin.agenda.session.get_all_session',['crt'=>$q->id]).'" class="btn btn-xs btn-success mb-1">Agenda</a>&nbsp;';
               }

                $groupphoto=TrainingGroupPhoto::where('training_id',$q->id)->pluck('id')->first();
                $view .=  view('backend.crts.partials.trainingGroupPhoto', ['training' => $q,'groupphoto'=>$groupphoto])->render();


                if ($has_delete) {
                    if ($q->status != 1 && $q->has_nomination == 0) {
                        $delete = view('backend.datatable.action-delete')
                            ->with(['route' => route('admin.crt.destroy', ['crt' => base64_encode($q->id)])])
                            ->render();
                        $view .= $delete;
                    }
                }
                return $view;
            })
            ->rawColumns(['actions', 'image'])
            ->make();
    }

    public function create()
    {
        $blankArr = array("" => "Please select");
        $category =  $blankArr;
        $states =  $blankArr;
        $cities =  $blankArr;

        /*For Office Location*/
        $officeLocation = 1;
        $stateId = 0;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $stateId = $location[0]->state_id;
            }
        }
        $userId = auth()->user()->id;
        $usertrack = DB::table('user_tracks')->where('user_id', '=', $userId)->get();

        $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
        $deptId = $userdetails[0]->department_id;
        $department = Departments::where('id', '=', $deptId)->pluck('department_name', 'id');

        $batchtype = DB::table('crt_batch_type')->select('batch_name', 'id as batch_id')->where('status', '=', 1)->pluck('batch_name', 'batch_id'); 
        $tiertype = DB::table('crt_tier_type')->select('tier_name', 'id as tier_id')->where('status', '=', 1)->pluck('tier_name', 'tier_id');
    
        $subjects =DB::table('categories')->select('name','id')->where('status','1')->where('department_id', '=', $deptId)->orderBy('name','asc')->get();
        $years = DB::table('years')->select('year', 'id as year_id')->where('department_id', '=', $deptId)->where('status', '=', 1)->where('current_year', '=', 1)->pluck('year', 'year_id');
        $training_competency_level = DB::table('master_training_competency_level')->select('title_level', 'id as competency_level_id')->where('status', '=', 1)->pluck('title_level', 'competency_level_id')->prepend('Please select', '');
        
        $venues = DB::table('venues')->select('address', 'id as venue_id')->where('department_id', '=', $deptId)->pluck('address', 'venue_id')->prepend('Please select', '');
        $designations = Designations::where('status', '=', 1)->where('parent_designation_id', '!=','0')->where('department_id', '=', $deptId)->orderBy('designation','asc')->pluck('designation', 'id as designation_id');
        $functional_role = DB::table('functional_role')->where('function_id','!=','9')->orderBy('role_name','asc')->pluck('role_name', 'function_id as fn_role_id');
        $instituteIndustry =  DB::table('institute_industry')->select('name', 'id as venue_id')->where('department_id', '=', $deptId)->where('status',1)->orderBy('name','asc')->get();
        if ($officeLocation != 0) {
            $office_location =  DB::table('locations')->select('office_name', 'id as office_id')->where('department_id', '=', $deptId)->where('state_id', '=', $stateId)->pluck('office_name', 'office_id');
        } else {
            $office_location =  DB::table('locations')->select('office_name', 'id as office_id')->where('department_id', '=', $deptId)->pluck('office_name', 'office_id')->prepend('PAN India', '0');
        }

        // $faculty =  DB::table('faculty')->select('name','id')->where('department_id', '=', $deptId)->pluck('name', 'id')->prepend('Please select', '');
        $faculty =  $blankArr;
        $training_types =  DB::table('training_types')->select('title', 'id')->where('department_id', '=', $deptId)->orderBy('title', 'ASC')->pluck('title', 'id')->prepend('Please select', '');
        //  if (auth()->user()->isAdmin() && (!empty($usertrack)) || isset($usertrack)) {

        if ($officeLocation != 0) {

            $tracksc =  DB::table('tracks')->select('tracks.name as name', 'tracks.id as track_id')->where('tracks.department_id', '=', $deptId)->where('published', 1)->orderBy('name','desc')->pluck('name', 'track_id');
        } else {
            $tracksc =  DB::table('tracks')->join('user_tracks', 'tracks.id', '=', 'user_tracks.track_id')->select('tracks.name as name', 'tracks.id as track_id')->where('tracks.department_id', '=', $deptId)->where('user_tracks.user_id', '=', $userId)->orderBy('name','desc')->pluck('name', 'track_id');
        }

        if (count($tracksc) > 1) {
            
            if ($officeLocation != 0) {
                $tracks =  DB::table('tracks')->select('tracks.name as name', 'tracks.id as track_id')->where('tracks.department_id', '=', $deptId)->where('published', 1)->orderBy('name','desc')->pluck('name', 'track_id')->prepend('Please select', '');
            } else {
                $tracks =  DB::table('tracks')->join('user_tracks', 'tracks.id', '=', 'user_tracks.track_id')->select('tracks.name as name', 'tracks.id as track_id')->where('tracks.department_id', '=', $deptId)->where('user_tracks.user_id', '=', $userId)->orderBy('name','desc')->pluck('name', 'track_id')->prepend('Please select', '');
            }
        } else {
            $tracks =  DB::table('tracks')->join('user_tracks', 'tracks.id', '=', 'user_tracks.track_id')->select('tracks.name as name', 'tracks.id as track_id')->where('tracks.department_id', '=', $deptId)->where('user_tracks.user_id', '=', $userId)->pluck('name', 'track_id')->prepend('Please select', '');
            
        }

        // } else {
        //     $tracks =  DB::table('tracks')->select('name', 'id as track_id')->where('department_id', '=', $deptId)->where('status', '=', 1)->pluck('name', 'track_id')->prepend('Please select', '');

        // }
        // $tracks = Track::where('status',1)->select('name', 'id as track_id')->pluck('name', 'track_id')->prepend('Please select', '');
        if ($officeLocation == 1) {
            $states = States::where('status', '=', 1)->where('id', $stateId)->orderby('state', 'asc')->pluck('state', 'id as state_id')->prepend('Please select', '');
        } else {
            $states = States::where('status', '=', 1)->orderby('state', 'asc')->pluck('state', 'id as state_id')->prepend('Please select', '');
        }

        $usersList = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('states', 'states.id', '=', 'locations.state_id')
            ->select('users.id', 'users.first_name', 'users.last_name', 'users.emp_code', 'users.email', 'states.state')
            ->where('users.active', 1)
            ->orderBy('last_name','asc')            
            ->get();
            if ($officeLocation == 1) {    
        $existing_trainings = DB::table('crttrainings')
            ->select('crttrainings.*')
            ->where('status', 1)
            ->where('state_id','=',$stateId)
            ->whereNotIn('crttrainings.id', function ($query) {
                $query->select('duplicate_id')
                    ->from('multiple_training');
            })
            ->orderBy('title', 'asc')->groupby('title')->get();
        } else {
            $existing_trainings = DB::table('crttrainings')
            ->select('crttrainings.*')
            ->where('status', 1)
            ->whereIn('training_for', ["Head Quarter", "PAN India"])
            ->whereNotIn('crttrainings.id', function ($query) {
                $query->select('duplicate_id')
                    ->from('multiple_training');
            })
            ->orderBy('title', 'asc')->groupby('title')->get();

        }    
        $modeoftraining = ModeTrainging::where('status', 1)->orderBy('name', 'ASC')->pluck('name', 'id')->prepend('Please select', '');
        $igotcourses = DB::table('igot_courses')->get();

        return view('backend.crts.create', compact('igotcourses','training_competency_level','subjects','batchtype','usersList', 'department', 'tracks', 'category', 'years', 'states', 'cities', 'venues', 'designations', 'functional_role', 'instituteIndustry', 'faculty', 'training_types', 'office_location', 'existing_trainings', 'modeoftraining','tiertype'));
    }

    public function store(StoreCrtRequest $request)
    {
        
    
        if($request->repeating =='0'){
            $batch = '1';
        }else{
            $batch = $request->batch;
        }

        if (isset($request->workex_title)) {
            $workex_text = 1;
            $workex_title = $request->workex_title;
        } else {
            $workex_text = 0;
            $workex_title = NULL;
        }


        if (count($request->cooInternal) > 0) {
            foreach ($request->cooInternal as $key => $value) {
                $count = DB::table('users')->where('emp_code', $value)->count();
                if ($count == 0) {
                    return back()->with('emperror', 'In Coordinators Employee Code Does Not Match!');
                }
            }
        }

        if (count($request->resourceInternal) > 0) {
            foreach ($request->resourceInternal as $key => $value) {
                $count = DB::table('users')->where('emp_code', $value)->count();
                if ($count == 0) {
                    return back()->with('emperror', 'In Resource Employee Code Does Not Match!');
                }
            }
        }



        $intArr = array();
        if (count($request->cooExternal) > 0) {
            foreach ($request->cooExternal as $key => $value) {
                $keys = str_replace("'", "", $key);
                if ($keys == "instituteIndustry" && $value != "") {
                    $intArr['instituteIndustry'] = $value;
                }
                if ($keys == "faculty" && $value != "") {
                    $intArr['faculty'] = $value;
                }
            }
        }
        $recArr = array();
        if (count($request->resourceExternal) > 0) {
            foreach ($request->resourceExternal as $key => $value) {
                $keys = str_replace("'", "", $key);
                if ($keys == "instituteIndustry" && $value != "") {
                    $recArr['instituteIndustry'] = $value;
                }
                if ($keys == "faculty" && $value != "") {
                    $recArr['faculty'] = $value;
                }
            }
        }
        $slot = "";
        if (isset($request->slot) && $request->slot != "") {
            $slot = $request->slot;
        }
        $training_type = "";
        if (isset($request->training_type) && $request->training_type != "") {
            $training_type = $request->training_type;
        }

        if (isset($request->lastnominne)) {
            $lastnominne = $request->lastnominne.' '.'23:59:59';
        } else {
            $lastnominne = NULL;
        }

        if (isset($request->last_approval)) {
            $last_approval = $request->last_approval.' '.'23:59:59';
        } else {
            $last_approval = NULL;
        }

        if($request->training_for =='Head Quarter'){
            $training_for_id = '2';
        }else if($request->training_for =='PAN India'){
            $training_for_id = '1';
        }else{
            $training_for_id = '3';
        }

        $userId = auth()->user()->id;
        $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
        $deptId = $userdetails[0]->department_id;
        $year_id = DB::table('years')->select('id')->where('department_id', '=', $deptId)->where('status', '=', 1)->where('current_year', '=', 1)->pluck('id');
        $crts =  new Crttraining;
        $crts->department_id = $deptId;
        $crts->track_id = $request->track_id;
        $crts->category_id = $request->category_id;
        $crts->subcategory_id = $request->subcategory_id;
        $crts->year_id = $year_id[0];
        $crts->state_id = $request->state_id;
        $crts->venue_state_id = $request->venue_state_id;
        $crts->city_id = $request->city_id;
        $crts->venue_id = $request->venue_id;
        $crts->title = $request->title;
        $crts->title_hindi = $request->title_hindi;
        $crts->training_short_title = $request->training_short_title;
        $crts->training_short_title_hindi = $request->training_short_title_hindi;
        $crts->mode_of_training = $request->mode_of_training;
        $crts->description = $request->description;
        $crts->corempcode = "";
        $crts->corinst_id = "0";
        $crts->resourceempcode = "";
        $crts->resourceinst_id = "0";
        $crts->timing = $request->timing;
        $crts->slot = $slot;
        $crts->training_for = $request->training_for;
        $crts->training_type = $training_type;
        $crts->start_date = $request->start_date;
        $crts->end_date = $request->end_date;
        $crts->lastnominne = $lastnominne;
        $crts->last_approval = $last_approval;
        $crts->designationid = $request->designfunct;
        $crts->feedback = $request->feedback;
        $crts->nomination_required = $request->nomination_required;
        $crts->created_by = $request->created_by;
        $crts->status = $request->status;
        $crts->workex_text = $workex_text;
        $crts->workex_title = $workex_title;
        $crts->tier = $request->tier;
        $crts->batch = $batch;
        $crts->test_of_training = $request->test_of_training;
        $crts->training_for_id = $training_for_id;
        $crts->competency_level = $request->competency_level;
        $crts->file_no = $request->file_no;
        $crts->event_type = $request->event_type;
        //$crts->training_hosting = 0;
        //$crts = Crttraining::create($request->all());        
        $crts->save();

        $insertedId = $crts->id;
        $main_crt = 0;
        $main_crt = $request->main_title;

       

        if ($request->repeating == 1 && isset($insertedId)) {
            DB::table('multiple_training')->insert(
                [
                    'crt_id' => $main_crt,
                    'duplicate_id' => $insertedId
                ]
            );
        }

        if (isset($request->trainingcourses_id)) {
                foreach ($request->trainingcourses_id as $trainingcourses) {
                    TrainingPrerequisiteCourses::create([
                        'course_id' => $trainingcourses,
                        'crt_id' => $insertedId,
                        'status' => "1",
                    ]);
                }
            }

        if (isset($request->igotcourses_id)) {
                foreach ($request->igotcourses_id as $igotcoursess) {
                    TrainingPrerequisiteCourses::create([
                        'course_id' => $igotcoursess,
                        'crt_id' => $insertedId,
                        'status' => "2",
                    ]);
                }
        }


        DB::transaction(function () use ($request, $crts) {
           if($request->designfunct=='1'){
            $crts->forDesignations()->sync($request->designation_id);
           }else{
            $crts->forFunctionalRoles()->sync($request->fn_role_id);
           }
            //$crts->nominationOffices()->sync($request->nomintation_from_office);
            /**
             * Add Internal Coordinators / Resource Persons
             */
            if (isset($request->cooInternal)) {
                foreach ($request->cooInternal as $coordinator) {
                    $crts->coordinators()->create([
                        'internalexternal' => 0,
                        'emp_code' => $coordinator,
                        'inst_ind_id' => "",
                        'faculty_id' => "",
                        'status' => "1",
                    ]);
                }
            }
            if (isset($request->resourceInternal)) {
                foreach ($request->resourceInternal as $resource) {
                    $crts->resourcePersons()->create([
                        'internalexternal' => 0,
                        'emp_code' => $resource,
                        'inst_ind_id' => "",
                        'faculty_id' => "",
                        'status' => "1",
                    ]);
                }
            }

            /**
             * Add External Coordinators / Resource Persons
             */
            if(isset($request->cooExternal['faculty']) || isset($request->resourceExternal['faculty'])){
            $external = DB::table('faculty')->whereIn('id', array_merge($request->cooExternal['faculty'], $request->resourceExternal['faculty']))->get();
            foreach ($external as $faculty) {
                if (isset($request->resourceExternal) && in_array($faculty->id, $request->resourceExternal['faculty'])) {
                    $crts->resourcePersons()->create([
                        'internalexternal' => 1,
                        'emp_code' => "",
                        'inst_ind_id' => $faculty->institute_industry_id,
                        'faculty_id' => $faculty->id,
                        'status' => "1",
                    ]);
                }
                if (isset($request->cooExternal) && in_array($faculty->id, $request->cooExternal['faculty'])) {
                    $crts->coordinators()->create([
                        'internalexternal' => 1,
                        'emp_code' => "",
                        'inst_ind_id' => $faculty->institute_industry_id,
                        'faculty_id' => $faculty->id,
                        'status' => "1",
                    ]);
                }
            }
        }
        });
    

        return redirect()->route('admin.crt.index')->withFlashSuccess(trans('alerts.backend.general.created'));
    }

    public function edit($id)
    {
        $id = base64_decode($id);
        $crttrainings = DB::table('crttrainings')
            ->join('departments', 'crttrainings.department_id', '=', 'departments.id')
            ->join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
            ->join('categories', 'crttrainings.category_id', '=', 'categories.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->join('states', 'crttrainings.state_id', '=', 'states.id')
            ->join('cities', 'crttrainings.city_id', '=', 'cities.id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('training_types', 'crttrainings.training_type', '=', 'training_types.id')
            ->join('master_training_competency_level', 'crttrainings.competency_level', '=', 'master_training_competency_level.id')
            ->where('crttrainings.id', $id)
            ->select('crttrainings.event_type','crttrainings.file_no','crttrainings.test_of_training','crttrainings.competency_level','crttrainings.title_hindi','crttrainings.tier','crttrainings.batch','crttrainings.subcategory_id','crttrainings.workex_title','crttrainings.workex_text','crttrainings.id', 'crttrainings.slot', 'crttrainings.training_for', 'crttrainings.training_type', 'departments.department_name', 'departments.id as deptId', 'tracks.name as trackname', 'categories.name as categoryname', 'categories.id as categoryId', 'years.name as yearname', 'states.state as statename', 'cities.city as cityname', 'venues.address as venu', 'crttrainings.title as title', 'crttrainings.description as description', 'crttrainings.corempcode as coordinatecode', 'crttrainings.resourceempcode as resourceempcode', 'crttrainings.timing as timing', 'crttrainings.start_date as startdate', 'crttrainings.end_date as enddate', 'crttrainings.lastnominne as lastnominne', 'crttrainings.department_id as deptid', 'crttrainings.track_id as trackid', 'crttrainings.category_id as categoryid', 'crttrainings.year_id as yearid', 'crttrainings.state_id as stateid', 'crttrainings.city_id as cityid', 'crttrainings.venue_id as venuid', 'crttrainings.corinst_id as corinstid', 'crttrainings.training_type', 'crttrainings.status', 'crttrainings.feedback', 'crttrainings.mode_of_training', 'crttrainings.nomination_required', 'crttrainings.last_approval', 'crttrainings.designationid','crttrainings.venue_state_id','training_short_title','training_short_title_hindi')
            ->first();

        $blankArr = array("" => "Please select");
        $category =  $blankArr;
        $states =  $blankArr;
        $cities =  $blankArr;

        /*For Office Location*/
        $officeLocation = 1;
        $stateId = 0;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $stateId = $location[0]->state_id;
            }
        }
  
        $userId = auth()->user()->id;
        $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
        $deptId = $userdetails[0]->department_id;
        $usertrack = DB::table('user_tracks')->where('user_id', '=', $userId)->first();
        $functional_role = DB::table('functional_role')->where('function_id','!=','9')->pluck('role_name', 'function_id as fn_role_id');

        if (auth()->user()->isAdmin() && (!empty($usertrack)) || isset($usertrack)) {
            $department = Departments::where('status', '=', 1)->where('id', '=', $deptId)->pluck('department_name', 'id')->prepend('Please select', '');

            $tracks =  DB::table('tracks')->join('user_tracks', 'tracks.id', '=', 'user_tracks.track_id')->select('tracks.name as name', 'tracks.id as track_id')->where('tracks.department_id', '=', $deptId)->where('status', '=', 1)->where('user_tracks.user_id', '=', $userId)->orderBy('name','desc')->pluck('name', 'track_id')->prepend('Please select', '');

            $category = Category::where('status', '=', 1)->pluck('name','id as category_id')->prepend('Please select', '');
            $years = DB::table('years')->select('year', 'id as year_id')->where('status', '=', 1)->pluck('year', 'year_id')->prepend('Please select', '');
            $training_competency_level = DB::table('master_training_competency_level')->select('title_level', 'id as competency_level_id')->where('status', '=', 1)->pluck('title_level', 'competency_level_id')->prepend('Please select', '');


            $subcategory = DB::table('sub_categories')->where('cat_id',$crttrainings->categoryid)->where('status', '=', 1)->pluck('name','id as subcategory_id')->prepend('Please select', '');

            //$venues = DB::table('venues')->where('state', $crttrainings->venue_state_id)->select('address', 'id as venue_id')->pluck('address', 'venue_id')->prepend('Please select', '');
            if($crttrainings->stateid == 44){
                $venues = DB::table('venues')->select('address', 'id as venue_id')->where('department_id', '=', $deptId)->where('state', '=', $crttrainings->venue_state_id)->pluck('address', 'venue_id')->prepend('Please select', '');
            
            }else{
                $venues = DB::table('venues')->select('address', 'id as venue_id')->where('department_id', '=', $deptId)->where('state', '=', $crttrainings->stateid)->pluck('address', 'venue_id')->prepend('Please select', '');
            }
            $designations = Designations::where('status', '=', 1)->where('parent_designation_id', '!=','0')->orderBy('designation','asc')->pluck('designation', 'id as designation_id');
            $instituteIndustry = DB::table('institute_industry')->select('name', 'id as venue_id')->where('department_id', '=', $crttrainings->deptId)->where('status',1)->orderBy('name','asc')->get();
            $faculty = DB::table('faculty')->select('name', 'id')->where('department_id', '=', $crttrainings->deptId)->orderBy('name','asc')->pluck('name', 'id')->prepend('Please select', '');
            if($crttrainings->trackid == '3'){
            $training_types =  DB::table('training_types')->select('title', 'id')->where('id','=','7')->orderBy('title', 'ASC')->pluck('title', 'id')->prepend('Please select', '');
            }else{
            $training_types =  DB::table('training_types')->select('title', 'id')->where('id','!=','7')->orderBy('title', 'ASC')->pluck('title', 'id')->prepend('Please select', '');
            }
            if ($officeLocation != 0) {
                $office_location =  DB::table('locations')->select('office_name', 'id as office_id')->where('department_id', '=', $deptId)->where('state_id', '=', $stateId)->pluck('office_name', 'office_id');
            } else {
                $office_location =  DB::table('locations')->select('office_name', 'id as office_id')->where('department_id', 1)->where('parent_office_id', '=', 0)->pluck('office_name', 'office_id')->prepend('Please Select', '');
            }
            //$office_location =  DB::table('locations')->select('office_name','id as office_id')->pluck('office_name', 'office_id')->prepend('PAN India', '0');
       
        } else {
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;
            $department = Departments::where('id', '=', $deptId)->pluck('department_name', 'id');
            $tracks =  DB::table('tracks')->select('name', 'id as track_id')->where('department_id', '=', $deptId)->where('status', '=', 1)->orderBy('name','desc')->pluck('name', 'track_id')->prepend('Please select', '');
            $category = Category::where('status', '=', 1)->where('department_id', '=', $deptId)->orderBy('name', 'ASC')->pluck('name', 'id as  category_id')->prepend('Please select', '');
            $subcategory = DB::table('sub_categories')->where('cat_id',$crttrainings->categoryid)->where('status', '=', 1)->orderBy('name', 'ASC')->pluck('name','id as subcategory_id')->prepend('Please select', '');
            $years = DB::table('years')->select('year', 'id as year_id')->where('department_id', '=', $deptId)->where('status', '=', 1)->pluck('year', 'year_id')->prepend('Please select', '');
            $training_competency_level = DB::table('master_training_competency_level')->select('title_level', 'id as competency_level_id')->where('status', '=', 1)->pluck('title_level', 'competency_level_id')->prepend('Please select', '');
            
            if($crttrainings->stateid == 44){
            $venues = DB::table('venues')->select('address', 'id as venue_id')->where('department_id', '=', $deptId)->where('state', '=', $crttrainings->venue_state_id)->pluck('address', 'venue_id')->prepend('Please select', '');
        
             }else{
            $venues = DB::table('venues')->select('address', 'id as venue_id')->where('department_id', '=', $deptId)->where('state', '=', $crttrainings->stateid)->pluck('address', 'venue_id')->prepend('Please select', '');
            }
            //$venues = DB::table('venues')->select('address', 'id as venue_id')->where('department_id', '=', $deptId)->where('state', '=', $crttrainings->venuid)->pluck('address', 'venue_id')->prepend('Please select', '');
            $designations = Designations::where('status', '=', 1)->where('parent_designation_id', '!=','0')->where('department_id', '=', $deptId)->orderBy('designation','asc')->pluck('designation', 'id as designation_id');
            $instituteIndustry =  DB::table('institute_industry')->select('name', 'id as venue_id')->where('department_id', '=', $deptId)->where('status',1)->orderBy('name','asc')->get();
            $faculty =  DB::table('faculty')->select('name', 'id')->where('department_id', '=', $deptId)->orderBy('name','asc')->pluck('name', 'id')->prepend('Please select', '');
            if($crttrainings->trackid == '3'){
           $training_types =  DB::table('training_types')->select('title', 'id')->where('id','=','7')->where('department_id', '=', $deptId)->orderBy('title', 'ASC')->pluck('title', 'id')->prepend('Please select', '');
            }else{
          $training_types =  DB::table('training_types')->select('title', 'id')->where('id','!=','7')->where('department_id', '=', $deptId)->orderBy('title', 'ASC')->pluck('title', 'id')->prepend('Please select', '');  
            }
            //            $office_location =  DB::table('locations')->select('office_name','id as office_id')->where('department_id', '=', $deptId)->pluck('office_name', 'office_id')->prepend('All Office', '0');

            if ($officeLocation != 0) {
                $office_location =  DB::table('locations')->select('office_name', 'id as office_id')->where('department_id', '=', $deptId)->where('state_id', '=', $stateId)->pluck('office_name', 'office_id');
            } else {
                $office_location =  DB::table('locations')->select('office_name', 'id as office_id')->where('department_id', '=', $deptId)->where('parent_office_id', '=', 0)->pluck('office_name', 'office_id')->prepend('PAN India', '0');
            }
        }
        $crt_designationData = DB::table("crt_designations")->where('crt_id', $id)->select("designation_id")->get();
        $crt_designation = array();
        foreach ($crt_designationData as $key => $value) {
            $crt_designation[] = $value->designation_id;
        }

        $fn_role_idData = DB::table("fn_role_id")->where('crt_id', $id)->select("role_id")->get();
        $crt_fn_role_id = array();
        foreach ($fn_role_idData as $key => $value) {
            $crt_fn_role_id[] = $value->role_id;
        }
      

        if ($officeLocation == 1) {
            $states = States::where('status', '=', 1)->where('id', $stateId)->orderby('state', 'asc')->pluck('state', 'id as state_id')->prepend('Please select', '');
        } else {
            $states = States::where('status', '=', 1)->orderby('state', 'asc')->pluck('state', 'id as state_id')->prepend('Please select', '');
        }

        //$states = States::where('status', '=', 1)->orderby('state', 'asc')->pluck('state', 'id as state_id')->prepend('Please select', '');
       
        if($crttrainings->stateid == 44){
        $cities = Cities::where('status', '=', 1)->where('state_id',$crttrainings->venue_state_id)->pluck('city', 'id as city_id')->prepend('Please select', '');
        }else{
        $cities = Cities::where('status', '=', 1)->where('state_id',$crttrainings->stateid)->pluck('city', 'id as city_id')->prepend('Please select', '');
        }
        $coordinator = DB::table('coordinator')->select('id', 'internalexternal', 'emp_code', 'inst_ind_id', 'faculty_id')->where('crt_training_id', '=', $id)->get();
        $resource = DB::table('resource_person')->select('id', 'internalexternal', 'emp_code', 'inst_ind_id', 'faculty_id')->where('crt_training_id', '=', $id)->get();        
        $resourceint = DB::table('resource_person')
            ->join('users', 'users.emp_code', '=', 'resource_person.emp_code')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('states', 'states.id', '=', 'locations.state_id')
            ->where('resource_person.crt_training_id', '=', $id)
            ->where('users.active',1)
            ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"), 'users.email', 'users.phone', 'users.emp_code', 'states.state', 'resource_person.internalexternal')
            ->groupBy('user_details.user_id')->get();
        $coordinatorint = DB::table('coordinator')
            ->join('users', 'users.emp_code', '=', 'coordinator.emp_code')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('states', 'states.id', '=', 'locations.state_id')
            ->where('coordinator.crt_training_id', '=', $id)
            ->where('users.active',1)
            ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"), 'users.email', 'users.phone', 'users.emp_code', 'states.state', 'coordinator.internalexternal')
            ->groupBy('user_details.user_id')->get();

        // $cooFacultyArr = array();
        $cooFacultyArr = DB::table('coordinator')
            ->join('faculty', 'faculty.id', '=', 'coordinator.faculty_id')
            ->join('institute_industry', 'institute_industry.id', '=', 'coordinator.inst_ind_id')
            ->where('coordinator.crt_training_id', '=', $id)
            ->select('institute_industry.name as industryname', 'institute_industry.id as industry_id', 'faculty.name as facultyname', 'faculty.id as faculty_id', 'faculty.mobile', 'faculty.email', 'coordinator.internalexternal')
            ->get();
        

     $recFacultyArr = DB::table('resource_person')
            ->join('faculty', 'faculty.id', '=', 'resource_person.faculty_id')
            ->join('institute_industry', 'institute_industry.id', '=', 'resource_person.inst_ind_id')
            ->where('resource_person.crt_training_id', '=', $id)
            ->select('institute_industry.name as industryname','institute_industry.id as industry_id', 'faculty.name as facultyname', 'faculty.id as faculty_id', 'faculty.mobile', 'faculty.email', 'resource_person.internalexternal')
            ->get();
        
           
        $usersList = DB::table('users')
                    ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->join('states', 'states.id', '=', 'locations.state_id')
                    ->select('users.id','users.first_name','users.last_name','users.emp_code','users.email','states.state')
                    ->where('users.active',1)
                    ->orderBy('last_name','asc')
                    ->get();

        $multiple = DB::table('multiple_training')->where('duplicate_id',$id)->count();           
        $modeoftraining = ModeTrainging::where('status', 1)->orderBy('name', 'ASC')->pluck('name', 'id')->prepend('Please select', '');
        
        $batchtype = DB::table('crt_batch_type')->select('batch_name', 'id as batch_id')->where('status', '=', 1)->pluck('batch_name', 'batch_id'); 
        $tiertype = DB::table('crt_tier_type')->select('tier_name', 'id as tier_id')->where('status', '=', 1)->pluck('tier_name', 'tier_id');
    
        $subjects =DB::table('categories')->select('name','id')->where('status','1')->where('department_id', '=', $deptId)->orderBy('name','asc')->get();
        $igotcourses = DB::table('igot_courses')->get();
        $totalcourses = DB::table('courses')->where('category_id',$crttrainings->categoryid)->get();
         // Vidyakosh (status = 1)
        $coursesVidyakosh = TrainingPrerequisiteCourses::where('crt_id', $crttrainings->id)
            ->where('status', 1)
            ->pluck('course_id')
            ->toArray();
        // iGot (status = 2)
        $coursesiGot = TrainingPrerequisiteCourses::where('crt_id', $crttrainings->id)
            ->where('status', 2)
            ->pluck('course_id')
            ->toArray();
        // $tracks = Track::where('status',1)->select('name', 'id as track_id')->pluck('name', 'track_id')->prepend('Please select', '');

        return view('backend.crts.edit', compact('coursesVidyakosh','coursesiGot','totalcourses','igotcourses','training_competency_level','subjects','batchtype','tiertype','modeoftraining','subcategory','multiple','usersList','crttrainings', 'department', 'tracks', 'category', 'years', 'states', 'cities', 'venues','functional_role', 'designations', 'instituteIndustry', 'coordinator', 'resource', 'faculty', 'training_types', 'crt_designation','crt_fn_role_id', 'cooFacultyArr', 'recFacultyArr', 'office_location', 'resourceint', 'coordinatorint'));
    }

    public function update(StoreCrtRequest $request,Crttraining $crt)
    {
        
       
 
        DB::transaction(function() use($request,$crt){
            $crt->update($request->safe()->except(['designation_id','fn_role_id','nomintation_from_office','cooInternal','resourceInternal','cooExternal','resourceExternal']));
           if($request->designfunct == '1'){
            $crt->forDesignations()->sync($request->designation_id);            
           }else{
            $crt->forFunctionalRoles()->sync($request->fn_role_id);
        
           }
            
            $crt->coordinators()->delete();
            $crt->resourcePersons()->delete();
            /**
             * Add Internal Coordinators / Resource Persons
             */
            if(isset($request->cooInternal)){
                foreach($request->cooInternal as $coordinator){
                    $crt->coordinators()->create([
                        'internalexternal' => 0,
                        'emp_code' => $coordinator,
                        'inst_ind_id' => "",
                        'faculty_id' => "",
                        'status' => "1",
                    ]);
                }
            }
            if(isset($request->resourceInternal)){
                foreach($request->resourceInternal as $resource){
                    $crt->resourcePersons()->create( [
                        'internalexternal' => 0,
                        'emp_code' => $resource,
                        'inst_ind_id' => "",
                        'faculty_id' => "",
                        'status' => "1",
                    ]);
                }
            }

             if (isset($request->trainingcourses_id)) {
                DB::table('training_prerequisitecourses')->where('crt_id', $crt->id)->where('status', 1)->delete();
                foreach ($request->trainingcourses_id as $trainingcourses) {
                    TrainingPrerequisiteCourses::create([
                        'course_id' => $trainingcourses,
                        'crt_id' => $crt->id,
                        'status' => "1",
                    ]);
                }
            }

            if (isset($request->igotcourses_id)) {
                DB::table('training_prerequisitecourses')->where('crt_id', $crt->id)->where('status', 2)->delete();
                foreach ($request->igotcourses_id as $igotcoursess) {
                    TrainingPrerequisiteCourses::create([
                        'course_id' => $igotcoursess,
                        'crt_id' => $crt->id,
                        'status' => "2",
                    ]);
                }
            }

            /**
             * Add External Coordinators / Resource Persons
             */
            $external = DB::table('faculty')->whereIn('id',array_merge($request->cooExternal['faculty'],$request->resourceExternal['faculty']))->get();
                foreach($external as $faculty)
                {
                    if(isset($request->resourceExternal) && in_array($faculty->id,$request->resourceExternal['faculty'])){
                        $crt->resourcePersons()->create([
                            'internalexternal' => 1,
                            'emp_code' => "",
                            'inst_ind_id' => $faculty->institute_industry_id,
                            'faculty_id' => $faculty->id,
                            'status' => "1",
                        ]);
                    }
                    if(isset($request->cooExternal) && in_array($faculty->id,$request->cooExternal['faculty'])){
                        $crt->coordinators()->create([
                            'internalexternal' => 1,
                            'emp_code' => "",
                            'inst_ind_id' => $faculty->institute_industry_id,
                            'faculty_id' => $faculty->id,
                            'status' => "1",
                        ]);
                    }
                }
        });


        if($request->batch ==''){
            $batch = '1';
        }else{
            $batch = $request->batch;
        }
        if($request->nomination_required =='0' || $request->nomination_required =='2'){
            $lastnominne = null;
            $last_approval = null;
        }else{
            $lastnominne = $request->lastnominne.' '.'23:59:59';
            $last_approval = $request->last_approval.' '.'23:59:59';
        }

        if($request->training_for =='Head Quarter'){
            $training_for_id = '2';
        }else if($request->training_for =='PAN India'){
            $training_for_id = '1';
        }else{
            $training_for_id = '3';
        }
      
        
        DB::table('crttrainings')->where('id',$crt->id)->update([
            'file_no'=>$request->file_no,
            'training_type'=>$request->training_type,
            'training_for'=>$request->training_for,
            'mode_of_training' => $request->mode_of_training,
            'training_for_id'=>$training_for_id,
            'workex_text'=>$request->workex_text,
            'workex_title'=>$request->workex_title,
            'training_short_title' =>$request->training_short_title,
            'training_short_title_hindi' =>$request->training_short_title_hindi,
            'state_id' =>$request->state_id,
            'venue_state_id' =>$request->venue_state_id,
            'city_id' =>$request->city_id,
            'venue_id' =>$request->venue_id,
            'tier'=>$request->tier,
            'batch'=>$batch,
            'lastnominne'=>$lastnominne,
            'last_approval'=>$last_approval,
            'designationid'=>$request->designfunct,
            'competency_level' =>$request->competency_level,
            'test_of_training' =>$request->test_of_training,
            'event_type' =>$request->event_type ]);
         

        return redirect()->route('admin.crt.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }

    public function destroy($id)
    {
        $id = base64_decode($id);
        DB::table('agenda')->where('crt_id', $id)->delete();
        DB::table('crt_designations')->where('crt_id', $id)->delete();
        DB::table('documents')->where('crt_id', $id)->delete();
        DB::table('crttrainings')->where('id', $id)->delete();
        return redirect()->route('admin.crt.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }

    public function copyTitle($id)
    {
        $crttrainings = DB::table('crttrainings')
            ->join('departments', 'crttrainings.department_id', '=', 'departments.id')
            ->join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
            ->join('categories', 'crttrainings.category_id', '=', 'categories.id')
            ->join('sub_categories', 'crttrainings.subcategory_id', '=', 'sub_categories.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->join('crt_batch_type', 'crttrainings.tier', '=', 'crt_batch_type.id')
            ->join('crt_tier_type', 'crttrainings.batch', '=', 'crt_tier_type.id')
            ->join('states', 'crttrainings.state_id', '=', 'states.id')
            ->join('cities', 'crttrainings.city_id', '=', 'cities.id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('training_types', 'crttrainings.training_type', '=', 'training_types.id')
            ->join('master_training_competency_level', 'crttrainings.competency_level', '=', 'master_training_competency_level.id')
            ->where('crttrainings.id', $id)
            ->select('crttrainings.competency_level','crttrainings.test_of_training','crttrainings.designationid','crt_batch_type.batch_name as batchname','crt_batch_type.id as batch_id','crt_tier_type.tier_name as tiername','crt_tier_type.id as tier_id','crttrainings.workex_title','crttrainings.id', 'crttrainings.slot', 'crttrainings.training_for', 'crttrainings.training_type', 'departments.department_name', 'departments.id as deptId', 'tracks.name as trackname', 'categories.name as categoryname', 'categories.id as categoryId','sub_categories.name as subcategoriesname','sub_categories.id as subcategoryId','years.name as yearname', 'states.state as statename', 'cities.city as cityname', 'venues.address as venu', 'crttrainings.title as title', 'crttrainings.title_hindi as title_hindi', 'crttrainings.description as description', 'crttrainings.corempcode as coordinatecode', 'crttrainings.resourceempcode as resourceempcode', 'crttrainings.timing as timing', 'crttrainings.start_date as startdate', 'crttrainings.end_date as enddate', 'crttrainings.lastnominne as lastnominne', 'crttrainings.department_id as deptid', 'crttrainings.track_id as trackid', 'crttrainings.year_id as yearid', 'crttrainings.state_id as stateid', 'crttrainings.city_id as cityid', 'crttrainings.venue_id as venuid', 'crttrainings.corinst_id as corinstid', 'crttrainings.training_type', 'crttrainings.status', 'crttrainings.feedback', 'crttrainings.mode_of_training', 'crttrainings.nomination_required', 'crttrainings.last_approval', 'crttrainings.venue_state_id','crttrainings.training_short_title','crttrainings.training_short_title_hindi')
            ->first();

        /*For Office Location*/
        $officeLocation = 1;
        $stateId = 0;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $stateId = $location[0]->state_id;
            }
        }
        
        $userId = auth()->user()->id;
        $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
        $deptId = $userdetails[0]->department_id;
        $usertrack = DB::table('user_tracks')->where('user_id', '=', $userId)->first();
       
    if (auth()->user()->isAdmin() && (!empty($usertrack)) || isset($usertrack)) {
            
     $department = Departments::where('status', '=', 1)->where('id', '=', $deptId)->pluck('department_name', 'id')->prepend('Please select', '');
     $tracks =  DB::table('tracks')->join('user_tracks', 'tracks.id', '=', 'user_tracks.track_id')->select('tracks.name as name', 'tracks.id as track_id')->where('tracks.department_id', '=', $deptId)->where('status', '=', 1)->where('user_tracks.user_id', '=', $userId)->pluck('name', 'track_id')->prepend('Please select', '');
     $category = Category::select('name', 'id as category_id')->where('status', '=', 1)->orderby('name','asc')->get();
     $subcategory = DB::table('sub_categories')->select('name', 'id as subcategory_id')->where('status', '=', 1)->where('cat_id',$crttrainings->categoryId)->orderby('name','asc')->get();
     
     $years = DB::table('years')->select('year', 'id as year_id')->where('status', '=', 1)->pluck('year', 'year_id')->prepend('Please select', '');
     $batch_type = DB::table('crt_batch_type')->select('batch_name', 'id as batch_id')->where('status', '=', 1)->pluck('batch_name', 'batch_id');
     $tier_type = DB::table('crt_tier_type')->select('tier_name', 'id as tier_id')->where('status', '=', 1)->pluck('tier_name', 'tier_id')->prepend('Please select', '');
     $training_competency_level = DB::table('master_training_competency_level')->select('title_level', 'id as competency_level_id')->where('status', '=', 1)->pluck('title_level', 'competency_level_id');

            //$venues = DB::table('venues')->where('state', $crttrainings->stateid)->select('address', 'id as venue_id')->pluck('address', 'venue_id')->prepend('Please select', '');
            if($crttrainings->stateid == 44){
                $venues = DB::table('venues')->select('address', 'id as venue_id')->where('department_id', '=', $deptId)->where('state', '=', $crttrainings->venue_state_id)->pluck('address', 'venue_id');
            
            }else{
                $venues = DB::table('venues')->select('address', 'id as venue_id')->where('department_id', '=', $deptId)->where('state', '=', $crttrainings->stateid)->pluck('address', 'venue_id');
            }
            $designations = Designations::where('status', '=', 1)->where('parent_designation_id', '!=','0')->pluck('designation', 'id as designation_id')->prepend('Please select', '');
           $functional_role = DB::table('functional_role')->where('function_id','!=','9')->pluck('role_name', 'id as role_id')->prepend('Please select', '');
            
            $instituteIndustry = DB::table('institute_industry')->select('name', 'id')->where('department_id', '=', $crttrainings->deptId)->where('status',1)->pluck('name', 'id')->prepend('Please select', '');
            $faculty = DB::table('faculty')->select('name', 'id')->where('department_id', '=', $crttrainings->deptId)->pluck('name', 'id')->prepend('Please select', '');
            
            if($crttrainings->trackid == '3'){
                $training_types =  DB::table('training_types')->select('title', 'id')->where('id','=','7')->orderBy('title', 'ASC')->pluck('title', 'id');                
                }else{
                $training_types =  DB::table('training_types')->select('title', 'id')->where('id','!=','7')->orderBy('title', 'ASC')->pluck('title', 'id');
                }

            
            if ($officeLocation != 0) {
                $office_location =  DB::table('locations')->select('office_name', 'id as office_id')->where('department_id', '=', $deptId)->where('state_id', '=', $stateId)->pluck('office_name', 'office_id');
            } else {
                $office_location =  DB::table('locations')->select('office_name', 'id as office_id')->where('department_id', '=', $deptId)->pluck('office_name', 'office_id')->prepend('Please Select', '');
            }
            //$office_location =  DB::table('locations')->select('office_name','id as office_id')->pluck('office_name', 'office_id')->prepend('PAN India', '0');
           
        } else {
           
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;
            $department = Departments::where('id', '=ws', $deptId)->pluck('department_name', 'id');
            $tracks =  DB::table('tracks')->select('name', 'id as track_id')->where('department_id', '=', $deptId)->where('status', '=', 1)->pluck('name', 'track_id')->prepend('Please select', '');
            $category = Category::select('name', 'id as category_id')->where('status', '=', 1)->where('department_id', '=', $deptId)->orderby('name','asc')->get();
            $subcategory = DB::table('sub_categories')->select('name', 'id as subcategory_id')->where('status', '=', 1)->where('cat_id',$crttrainings->categoryId)->orderby('name','asc')->get();
            $years = DB::table('years')->select('year', 'id as year_id')->where('department_id', '=', $deptId)->where('status', '=', 1)->pluck('year', 'year_id')->prepend('Please select', '');
            $batch_type = DB::table('crt_batch_type')->select('batch_name', 'id as batch_id')->where('status', '=', 1)->pluck('batch_name', 'batch_id')->prepend('Please select', '');
            $tier_type = DB::table('crt_tier_type')->select('tier_name', 'id as tier_id')->where('status', '=', 1)->pluck('tier_name', 'tier_id')->prepend('Please select', '');
            $training_competency_level = DB::table('master_training_competency_level')->select('title_level', 'id as competency_level_id')->where('status', '=', 1)->pluck('title_level', 'competency_level_id');
            
            // $venues = DB::table('venues')->select('address', 'id as venue_id')->where('department_id', '=', $deptId)->where('state', '=', $crttrainings->venuid)->pluck('address', 'venue_id')->prepend('Please select', '');
           if($crttrainings->stateid == 44){
            $venues = DB::table('venues')->select('address', 'id as venue_id')->where('department_id', '=', $deptId)->where('state', '=', $crttrainings->venue_state_id)->pluck('address', 'venue_id');
        
        }else{
            $venues = DB::table('venues')->select('address', 'id as venue_id')->where('department_id', '=', $deptId)->where('state', '=', $crttrainings->stateid)->pluck('address', 'venue_id');
        } 
           $designations = Designations::where('status', '=', 1)->where('parent_designation_id', '!=','0')->where('department_id', '=', $deptId)->pluck('designation', 'id as designation_id');
           $functional_role = DB::table('functional_role')->where('function_id','!=','9')->pluck('role_name', 'id as role_id');
           
           $instituteIndustry =  DB::table('institute_industry')->select('name', 'id as venue_id')->where('department_id', '=', $deptId)->where('status',1)->pluck('name', 'venue_id')->prepend('Please select', '');
            $faculty =  DB::table('faculty')->select('name', 'id')->where('department_id', '=', $deptId)->pluck('name', 'id')->prepend('Please select', '');

            if($crttrainings->trackid == '3'){
                $training_types =  DB::table('training_types')->select('title', 'id')->where('id','=','7')->orderBy('title', 'ASC')->pluck('title', 'id');                
                }else{
                $training_types =  DB::table('training_types')->select('title', 'id')->where('id','!=','7')->orderBy('title', 'ASC')->pluck('title', 'id');
                }

            // $office_location =  DB::table('locations')->select('office_name','id as office_id')->where('department_id', '=', $deptId)->pluck('office_name', 'office_id')->prepend('All Office', '0');

            if ($officeLocation != 0) {
                $office_location =  DB::table('locations')->select('office_name', 'id as office_id')->where('department_id', '=', $deptId)->where('state_id', '=', $stateId)->pluck('office_name', 'office_id');
            } else {
                $office_location =  DB::table('locations')->select('office_name', 'id as office_id')->where('department_id', '=', $deptId)->where('parent_office_id', '=', 0)->pluck('office_name', 'office_id')->prepend('PAN India', '0');
            }

            
        }
        
        $crt_designationData = DB::table("crt_designations")->where('crt_id', $id)->select("designation_id")->get();
        
        $crt_designation = array();
        foreach ($crt_designationData as $key => $value) {
            $crt_designation[] = $value->designation_id;
        }

        $crt_fn_roleData = DB::table("fn_role_id")->where('crt_id', $id)->select("role_id")->get();
        
        $crt_fn_role = array();
        foreach ($crt_fn_roleData as $key => $value) {
            $crt_fn_role[] = $value->role_id;
        }
        

        $crt_nomination_office = DB::table('crt_nomination_office')->select('office_id')->where('crt_id', '=', $id)->get();
        $nomination_office = array();
        foreach ($crt_nomination_office as $key => $value) {
            $nomination_office[] = $value->office_id;
        }

        $states = States::select('state', 'id as state_id')->where('status', '=', 1)->orderBy('state','asc')->get();
        if($crttrainings->stateid == 44){
            $cities = Cities::where('status', '=', 1)->where('state_id',$crttrainings->venue_state_id)->pluck('city', 'id as city_id');
        }else{
            $cities = Cities::where('status', '=', 1)->where('state_id',$crttrainings->stateid)->pluck('city', 'id as city_id');
        }
        //$cities = Cities::where('status', '=', 1)->pluck('city', 'id as city_id')->prepend('Please select', '');
        
        $coordinator = DB::table('coordinator')->select('id', 'internalexternal', 'emp_code', 'inst_ind_id', 'faculty_id')->where('crt_training_id', '=', $id)->get();
        $resource = DB::table('resource_person')->select('id', 'internalexternal', 'emp_code', 'inst_ind_id', 'faculty_id')->where('crt_training_id', '=', $id)->get();
        $resourceint = DB::table('resource_person')
            ->join('users', 'users.emp_code', '=', 'resource_person.emp_code')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('states', 'states.id', '=', 'locations.state_id')
            ->where('resource_person.crt_training_id', '=', $id)
            ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"), 'users.email', 'users.phone', 'users.emp_code', 'states.state', 'resource_person.internalexternal')
            ->where('users.active',1)
            ->groupBy('user_details.user_id')->get()->toArray();
        $coordinatorint = DB::table('coordinator')
            ->join('users', 'users.emp_code', '=', 'coordinator.emp_code')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('states', 'states.id', '=', 'locations.state_id')
            ->where('coordinator.crt_training_id', '=', $id)
            ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"), 'users.email', 'users.phone', 'users.emp_code', 'states.state', 'coordinator.internalexternal')
            ->where('users.active',1)
            ->groupBy('user_details.user_id')->get()->toArray();

            $cooFacultyArr = DB::table('coordinator')
            ->join('faculty', 'faculty.id', '=', 'coordinator.faculty_id')
            ->join('institute_industry', 'institute_industry.id', '=', 'coordinator.inst_ind_id')
            ->where('coordinator.crt_training_id', '=', $id)
            ->select('institute_industry.name as industryname', 'institute_industry.id as industry_id', 'faculty.name as facultyname', 'faculty.id as faculty_id', 'faculty.mobile', 'faculty.email', 'coordinator.internalexternal')
            ->get();
        

     $recFacultyArr = DB::table('resource_person')
            ->join('faculty', 'faculty.id', '=', 'resource_person.faculty_id')
            ->join('institute_industry', 'institute_industry.id', '=', 'resource_person.inst_ind_id')
            ->where('resource_person.crt_training_id', '=', $id)
            ->select('institute_industry.name as industryname','institute_industry.id as industry_id', 'faculty.name as facultyname', 'faculty.id as faculty_id', 'faculty.mobile', 'faculty.email', 'resource_person.internalexternal')
            ->get();

            
        // $cooFacultyArr = array();
        // foreach ($coordinator as $cooKey => $cooValue) {
        //     if ($cooValue->internalexternal == 1) {
        //         $cooFaculty = DB::table('faculty')->select('name', 'id')->where('institute_industry_id', '=', $cooValue->inst_ind_id)->pluck('name', 'id')->prepend('Please select', '');
        //         $cooFacultyArr[$cooValue->inst_ind_id] = $cooFaculty;
        //     }
        // }
        // $recFacultyArr = array();
        // foreach ($resource as $recKey => $recValue) {
        //     if ($recValue->internalexternal == 1) {
        //         $cooFaculty = DB::table('faculty')->select('name', 'id')->where('institute_industry_id', '=', $recValue->inst_ind_id)->pluck('name', 'id')->prepend('Please select', '');
        //         $recFacultyArr[$recValue->inst_ind_id] = $cooFaculty;
        //     }
        // }


        $training_for = array();
        if ($location[0]->parent_office_id == "0") {
            $training_for = array("Head Quarter", "PAN India");
        } else {
            $training_for = array("State");
        }
        $desgn = array();
        // if(is_array($designations)){
        $i = 0;
        
        foreach ($designations as $k => $v) {
            $i++;
            $desgn[$i]['id'] = $k;
            $desgn[$i]['value'] = $v;
            $desgn[$i]['selected'] = false;
            if (in_array($k, $crt_designation)) {
                $desgn[$i]['selected'] = true;
            }
        }
        
        $j = 0;
        $role = array();
        foreach ($functional_role as $k => $v) {
            $j++;
            $role[$j]['id'] = $k;
            $role[$j]['value'] = $v;
            $role[$j]['selected'] = false;
            if (in_array($k, $crt_fn_role)) {
                $role[$j]['selected'] = true;
            }
        }
        // }
        
        $crt = array();
        $crt['crttrainings'] = $crttrainings;
        $crt['department'] = $department;
        $crt['tracks'] = $tracks;
        $crt['category'] = $category;
        $crt['subcategory'] = $subcategory;        
        $crt['years'] = $years;
        $crt['states'] = $states;
        $crt['cities'] = $cities;
        $crt['venues'] = $venues;
        $crt['designations'] = $designations;
        $crt['functional_role'] = $functional_role;
        $crt['instituteIndustry'] = $instituteIndustry;
        $crt['coordinator'] = $coordinator;
        $crt['resource'] = $resource;
        $crt['faculty'] = $faculty;
        $crt['training_types'] = $training_types;
        $crt['crt_designation'] = $crt_designation;
        $crt['crt_fn_role'] = $crt_fn_role;
        $crt['cooFacultyArr'] = $cooFacultyArr;
        $crt['recFacultyArr'] = $recFacultyArr;
        $crt['office_location'] = $office_location;
        $crt['training_for'] = $training_for;
        $crt['resourceint'] = $resourceint;
        $crt['coordinatorint'] = $coordinatorint;
        $crt['desgn'] = $desgn;
        $crt['role'] = $role;
        $crt['batch'] = $batch_type;
        $crt['tier'] = $tier_type;
        $crt['competency_level'] = $training_competency_level;
        
        return json_encode($crt);
    }

    public function titlefilter($data)
    {

        /*For Office Location*/
        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $state_id = $location[0]->state_id;
            }
        }
        $track_id = DB::table('user_tracks')->where('user_id', '=', auth()->user()->id)->pluck('track_id')->toArray();


        if ($officeLocation == 0) {
            $crt = DB::table('crttrainings')
            ->whereIn('training_for', ["Head Quarter", "PAN India"])
            ->whereIn('crttrainings.track_id', $track_id)
            ->orderBy('title', 'asc')
            ->groupby('title');
            
        } elseif (isset($state_id) && $officeLocation != 0) {
            $crt = DB::table('crttrainings')
            ->where('training_for', "State")
            ->where("state_id", $state_id)
            ->orderBy('title', 'asc')
            ->groupby('title');
        } else {
            $crt = DB::table('crttrainings')
            ->whereIn('crttrainings.track_id', $track_id)
            ->whereIn('training_for', ["Head Quarter", "PAN India"])
            ->orderBy('title', 'asc')
            ->groupby('title');
            
        }

        // $id=str_split($data,',');
        // $depid=$id[0];
        // $trackid=$id[1];
        /////// $crt = DB::table('crttrainings')->groupby('title');
        // if($depid>0){
        //     $crt.=$crt->where('department_id', ($depid));
        // }
        // if($trackid>0){
        //     $crt.=$crt->where('track_id', ($trackid));
        //  }
        // if($arr['category_id']>0){
        //     $crt.=$crt->where('category_id', ($arr['category_id']));
        // }
        // if($arr['state_id']>0){
        //     $crt.=$crt->where('state_id', ($arr['state_id']));
        // }
        // if($arr['city_id']>0){
        //     $crt.=$crt->where('city_id', ($arr['city_id']));
        // }
        // if($arr['designation_id']>0){
        //     $crt.=$crt->where('designation_id', ($arr['designation_id']));
        // }
        // if($arr['venue_id']>0){
        //     $crt.=$crt->where('venue_id', ($arr['venue_id']));
        // }
        $crt = $crt->select('*')->get();
        
        return json_encode($crt);
    }


    public function officeFilter($id)
    {
        $departmentChangeArr = array();
        /* For Tracks */
        $tracks = DB::table("tracks")
            ->where("department_id", $id)
            ->where("status", '1')
            ->select("name", "id")
            ->pluck('name', 'id');

        /* For Years */
        $years = DB::table("years")
            ->where("department_id", $id)
            ->where("status", 1)
            ->where('current_year', '=', 1)
            ->select("year", "id")
            ->pluck('year', 'id');

        /* For Venues */
        $venues = DB::table("venues")
            ->where("department_id", $id)
            ->where("status", '1')
            ->select("address", "id")
            ->pluck('address', 'id');

        /* For Designations (Level)*/
        $level = DB::table("designations")
            ->where("department_id", $id)
            ->where("status", '1')
            ->select("designation", "id")
            ->pluck('designation', 'id');

        /* For institute_industry */
        $institute_industry = DB::table("institute_industry")
            ->where("department_id", $id)
            ->where("status", '1')
            ->select("name", "id")
            ->pluck('name', 'id');

        /* For institute_industry */
        $faculty = DB::table("faculty")
            ->where("department_id", $id)
            ->where("status", '1')
            ->select("name", "id")
            ->pluck('name', 'id');

        /* For Training Types */
        $training_types = DB::table("training_types")
            ->where("department_id", $id)
            ->where("status", '1')
            ->select("title", "id")
            ->pluck('title', 'id');

        /* For Office Location*/
        $office_location = DB::table("locations")
            ->where("department_id", $id)
            ->where("status", '1')
            ->select("office_name", "id")
            ->pluck('office_name', 'id')
            ->prepend('PAN India', 0);

        $departmentChangeArr['tracks'] = $tracks;
        $departmentChangeArr['years'] = $years;
        $departmentChangeArr['venues'] = $venues;
        $departmentChangeArr['level'] = $level;
        $departmentChangeArr['institute_industry'] = $institute_industry;
        $departmentChangeArr['faculty'] = $faculty;
        $departmentChangeArr['training_types'] = $training_types;
        $departmentChangeArr['office_location'] = $office_location;

        //        return json_encode($locations);
        return json_encode($departmentChangeArr);
    }

    public function categoryFilter($id)
    {
        /* For Categories */
        
        $categories = DB::table("categories")
            ->select("name", "id")
            ->where("track_id", $id)
            ->where("status", '1')
            ->orderBy('name','asc')
            ->get();
            
        return json_encode($categories);
    }
    public function subcategoryFilter($id)
    {
        /* For Categories */
        
        $categories = DB::table("sub_categories")
            ->select("name", "id")    
            ->where("cat_id", $id)
            ->where("status", '1')
            ->orderBy('name','asc')
            ->get();

        return json_encode($categories);
    }

    public function trainingcoursesFilter($id)
    {
        $courses = DB::table("courses")
            ->select("title", "id")    
            ->where("category_id", $id)
            ->where("published", '1')
            ->orderBy('title','asc')
            ->get();

        return json_encode($courses);
    }
    
    public function trainingtypeFilter($id)
    {
        
        if($id == '3'){
            $categories = DB::table("training_types")
            ->where("status", "1")
            ->where("id", "7")
            ->select("title", "id")
            ->orderBy('title','asc')
            ->get();
        }else{
            $categories = DB::table("training_types")
            ->where("status", "1")
            ->where("id","!=", "7")
            ->select("title", "id")
            ->orderBy('title','asc')
            ->get();

        }
        /* For Categories */
        

        return json_encode($categories);
    }
    public function facultyFilter($id)
    {
        /* For faculty */
        // $faculty = DB::table("faculty")
        //     ->where("institute_industry_id", $id)
        //     ->select("name", "id")
        //     ->pluck('name', 'id');

        $faculty = DB::table("faculty")
        ->where("institute_industry_id", $id)
        ->where("status", 1)
        ->select("name", "id","mobile","email")
        ->orderBy('name','asc')
        ->get();

        return json_encode($faculty);
    }
	
	
   public function venuFilter(Cities $city){

       return json_encode(['venues' => $city->venues()->where('status',1)->pluck('address','id')]);

   }

    public function cityFilter($id)
    {

        return json_encode(['city' => $city = DB::table("cities")->where("state_id", $id)->where('status',1)->select("city", "id")->pluck('city', 'id')]);

    }

    // Surendra Baitha

   /* public function cityFilter($id)
    {
        $departmentChangeArr = array();
   
        $city = DB::table("cities")
            ->where("state_id", $id)
            ->select("city", "id")
            ->pluck('city', 'id');
      
        $venues = DB::table("venues")
            ->where("state", $id)
            ->where("status", '1')
            ->select("address", "id")
            ->pluck('address', 'id');

        $departmentChangeArr['city'] = $city;
        $departmentChangeArr['venues'] = $venues;

        return json_encode($departmentChangeArr);
    } */

    public function trainingForFilter($id)
    {
        $returnArr = array();
        if ($id == "1") {
            $returnArr = array("Head Quarter", "PAN India");
        } else {
            $user_details = DB::table("user_details")
                ->where("user_id", $id)
                ->get();
            $location = DB::table("locations")
                ->where("id", $user_details[0]->office_id)
                ->get();

            if ($location[0]->parent_office_id == "0") {
                $returnArr = array("Head Quarter", "PAN India");
            } else {
                $returnArr = array("State");
            }
        }

        return json_encode($returnArr);
    }

    //////////////////////////////////////////////////////////////////////unpublish ministry

    public function unpublish($id)
    {
        $id = base64_decode($id);
        $status = 0;
        $crts = Crttraining::findOrFail($id);
        $crts->status = $status;
        $crts->update();
        return redirect()->route('admin.crt.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }


    ///////////////////////////////////////////////////////////////////////publish ministry	
    public function publish($id)
    {
        $id = base64_decode($id);
        $status = 1;
        $crts = Crttraining::findOrFail($id);
        $crts->status = $status;
        $crts->update();
        return redirect()->route('admin.crt.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }

    //////////////////////////////////////////////employee code verify
    public function employeefilter($id)
    {
        $userId = auth()->user()->id;
        $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->groupBy('user_id')->first();
        $deptId = $userdetails->department_id;
        $data = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('states', 'states.id', '=', 'locations.state_id')
            ->where('users.emp_code', $id)
            ->where('user_details.department_id', $deptId)
            ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"), 'users.email', 'users.phone', 'users.emp_code', 'states.state')
            ->groupBy('user_details.user_id')->get();
        return json_encode($data);
    }

    public function editemployeefilter($crtid, $id)
    {
        $userId = auth()->user()->id;
        $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->groupBy('user_id')->first();
        $deptId = $userdetails->department_id;
        $data = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('states', 'states.id', '=', 'locations.state_id')
            ->where('users.emp_code', $id)
            ->where('user_details.department_id', $deptId)
            ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"), 'users.email', 'users.phone', 'users.emp_code', 'states.state')
            ->groupBy('user_details.user_id')->get();
        return json_encode($data);
    }
    //Nomination sought from Hq office only
    public function trainingfor($trngf)
    {

        if ($trngf == "Head Quarter") {
            $office_location = DB::table("locations")
                ->where("parent_office_id", 0)
                ->where("department_id", 1)
                ->select("office_name", "id")
                ->pluck('office_name', 'id');
            return json_encode($office_location);
        }
        if ($trngf == "PAN India") {
            $office_location = DB::table("locations")
                ->where("parent_office_id", 0)
                ->where("department_id", 1)
                ->select("office_name", "id")
                ->pluck('office_name', 'id');
            return json_encode($office_location);
        }

        if ($trngf == "State") {
            $userId = auth()->user()->id;
            $office_location = DB::table("locations")
                ->join('user_details', 'user_details.office_id', '=', 'locations.id')
                ->where("user_details.user_id", $userId)
                ->select("locations.office_name", "locations.id")
                ->pluck('locations.office_name', 'locations.id');
            return json_encode($office_location);
        }
    }

    public  function edittrainingfor($crtid, $data)
    {
        if ($data == "Head Quarter") {
            $office_location = DB::table("locations")
                ->where("parent_office_id", 0)
                ->where("department_id", 1)
                ->select("office_name", "id")
                ->pluck('office_name', 'id');
            return json_encode($office_location);
        }
        if ($data == "PAN India") {
            $office_location = DB::table("locations")
                ->where("parent_office_id", 0)
                ->where("department_id", 1)
                ->select("office_name", "id")
                ->pluck('office_name', 'id');
            return json_encode($office_location);
        }

        if ($data == "State") {
            $userId = auth()->user()->id;
            $office_location = DB::table("locations")
                ->join('user_details', 'user_details.office_id', '=', 'locations.id')
                ->where("user_details.user_id", $userId)
                ->select("locations.office_name", "locations.id")
                ->pluck('locations.office_name', 'locations.id');
            return json_encode($office_location);
        }
    }

    public function trainingsubmit($sdate, $edate, $venueid)
    {
        $data = DB::table('crttrainings')
            ->whereDate('start_date','>',$sdate)
            ->whereDate('end_date','<',$edate)
            ->where('venue_id', $venueid)
            ->count();
           
        if ($data > 0) {
            return 1;
        } else {
            return 0;
        }
    }

    public function resourcePerson($id)
    {
        $resourcedetails = array();

        $resourceperson = DB::table("resource_person")
            ->join('users', 'users.emp_code', '=', 'resource_person.emp_code')
            ->where("resource_person.crt_training_id", $id)
            ->where("resource_person.status", '1')
            ->where("resource_person.internalexternal", '0')
            ->select('users.first_name', 'users.last_name', 'users.emp_code')
            ->get();

        $user = array();

        if (count($resourceperson) > 0) {

            //foreach ($resourceperson as $value) {

            $resourcepersonr = DB::table("resource_person")
                ->join('faculty', 'faculty.id', '=', 'resource_person.faculty_id')
                ->join('institute_industry', 'institute_industry.id', '=', 'resource_person.inst_ind_id')
                ->where("resource_person.crt_training_id", $id)
                ->where("resource_person.status", '1')
                ->where("resource_person.internalexternal", '1')
                ->select('faculty.name', 'faculty.role', 'faculty.designation', 'institute_industry.name as iname', 'institute_industry.phone', 'institute_industry.email', 'institute_industry.address')
                ->get();

            if (count($resourcepersonr) > 0) {
                foreach ($resourcepersonr as $key) {
                    if ($resourceperson[0]->emp_code != "") {
                        $name = $resourceperson[0]->first_name;
                        $last = $resourceperson[0]->last_name;
                        $code = $resourceperson[0]->emp_code;
                    } else {
                        $name = "N/A";
                        $last = "";
                        $code = "";
                    }
                    $user[] = array(
                        'first_name' => $name,
                        'last_name' => $last,
                        'emp_code' => $code,
                        'name' => $key->name,
                        'role' => $key->role,
                        'designation' => $key->designation,
                        'iname' => $key->iname,
                        'phone' => $key->phone,
                        'email' => $key->email,
                        'address' => $key->address,
                    );
                }
            } else {

                if ($resourceperson[0]->emp_code != "") {
                    $name = $resourceperson[0]->first_name;
                    $last = $resourceperson[0]->last_name;
                    $code = $resourceperson[0]->emp_code;
                } else {
                    $name = "N/A";
                    $last = "";
                    $code = "";
                }
                $user[] = array(
                    'first_name' => $name,
                    'last_name' => $last,
                    'emp_code' => $code,
                    'name' => "N/A",
                    'role' => "",
                    'designation' => "",
                    'iname' => "N/A",
                    'phone' => "",
                    'email' => "",
                    'address' => "",
                );
            }

            // }
        } else {

            $resourcepersonr = DB::table("resource_person")
                ->leftjoin('faculty', 'faculty.id', '=', 'resource_person.faculty_id')
                ->leftjoin('institute_industry', 'institute_industry.id', '=', 'resource_person.inst_ind_id')
                ->where("resource_person.crt_training_id", $id)
                ->where("resource_person.status", '1')
                ->where("resource_person.internalexternal", '1')
                ->select('faculty.name', 'faculty.role', 'faculty.designation', 'institute_industry.name as iname', 'institute_industry.phone', 'institute_industry.email', 'institute_industry.address')
                ->get();

            if (count($resourcepersonr) > 0) {
                foreach ($resourcepersonr as $key) {
                    $user[] = array(
                        'first_name' => "N/A",
                        'last_name' => "",
                        'emp_code' => "",
                        'name' => $key->name,
                        'role' => $key->role,
                        'designation' => $key->designation,
                        'iname' => $key->iname,
                        'phone' => $key->phone,
                        'email' => $key->email,
                        'address' => $key->address,
                    );
                }
            } else {

                $user[] = array(
                    'first_name' => "N/A",
                    'last_name' => "",
                    'emp_code' => "",
                    'name' => "N/A",
                    'role' => "",
                    'designation' => "",
                    'iname' => "N/A",
                    'phone' => "",
                    'email' => "",
                    'address' => "",
                );
            }
        }

        $coordinator = DB::table("coordinator")
            ->leftjoin('users', 'users.emp_code', '=', 'coordinator.emp_code')
            ->where("coordinator.crt_training_id", $id)
            ->where("coordinator.status", '1')
            ->where("coordinator.internalexternal", '0')
            ->select('users.first_name as fname', 'users.last_name as lname', 'users.emp_code as ecode')
            ->get();

        $users = array();
        if (count($coordinator) > 0) {
            //foreach ($coordinator as $value) {
            $coordinatorins = DB::table("coordinator")
                ->join('faculty', 'faculty.id', '=', 'coordinator.faculty_id')
                ->join('institute_industry', 'institute_industry.id', '=', 'coordinator.inst_ind_id')
                ->where("coordinator.crt_training_id", $id)
                ->where("coordinator.status", '1')
                ->where("coordinator.internalexternal", '1')
                ->select('faculty.name as faname', 'faculty.role as frole', 'faculty.designation as fdesignations', 'institute_industry.name as iiname', 'institute_industry.phone as iphone', 'institute_industry.email as iemail', 'institute_industry.address as iaddress')
                ->get();

            if (count($coordinatorins) > 0) {
                foreach ($coordinatorins as $key) {
                    if ($coordinator[0]->ecode != "") {
                        $name = $coordinator[0]->fname;
                        $last = $coordinator[0]->lname;
                        $code = $coordinator[0]->ecode;
                    } else {
                        $name = "N/A";
                        $last = "";
                        $code = "";
                    }
                    $users[] = array(
                        'fname' => $name,
                        'lname' => $last,
                        'ecode' => $code,
                        'faname' => $key->faname,
                        'frole' => $key->frole,
                        'fdesignations' => $key->fdesignations,
                        'iiname' => $key->iiname,
                        'iphone' => $key->iphone,
                        'iemail' => $key->iemail,
                        'iaddress' => $key->iaddress,
                    );
                }
            } else {
                if ($coordinator[0]->ecode != "") {
                    $name = $coordinator[0]->fname;
                    $last = $coordinator[0]->lname;
                    $code = $coordinator[0]->ecode;
                } else {
                    $name = "N/A";
                    $last = "";
                    $code = "";
                }

                $users[] = array(
                    'fname' => $name,
                    'lname' => $last,
                    'ecode' => $code,
                    'faname' => "N/A",
                    'frole' => "",
                    'fdesignations' => "",
                    'iiname' => "N/A",
                    'iphone' => "",
                    'iemail' => "",
                    'iaddress' => "",
                );
            }



            //}            
        } else {
            $coordinatorins = DB::table("coordinator")
                ->join('faculty', 'faculty.id', '=', 'coordinator.faculty_id')
                ->join('institute_industry', 'institute_industry.id', '=', 'coordinator.inst_ind_id')
                ->where("coordinator.crt_training_id", $id)
                ->where("coordinator.status", '1')
                ->where("coordinator.internalexternal", '1')
                ->select('faculty.name as faname', 'faculty.role as frole', 'faculty.designation as fdesignations', 'institute_industry.name as iiname', 'institute_industry.phone as iphone', 'institute_industry.email as iemail', 'institute_industry.address as iaddress')
                ->get();

            if (count($coordinatorins) > 0) {
                foreach ($coordinatorins as $key) {
                    if ($value->ecode != "") {
                        $name = $value->fname;
                        $last = $value->lname;
                        $code = $value->ecode;
                    } else {
                        $name = "N/A";
                        $last = "";
                        $code = "";
                    }
                    $users[] = array(
                        'fname' => $name,
                        'lname' => $last,
                        'ecode' => $code,
                        'faname' => $key->faname,
                        'frole' => $key->frole,
                        'fdesignations' => $key->fdesignations,
                        'iiname' => $key->iiname,
                        'iphone' => $key->iphone,
                        'iemail' => $key->iemail,
                        'iaddress' => $key->iaddress,
                    );
                }
            } else {
                if ($value->ecode != "") {
                    $name = $value->fname;
                    $last = $value->lname;
                    $code = $value->ecode;
                } else {
                    $name = "N/A";
                    $last = "";
                    $code = "";
                }

                $users[] = array(
                    'fname' => $name,
                    'lname' => $last,
                    'ecode' => $code,
                    'faname' => "N/A",
                    'frole' => "",
                    'fdesignations' => "",
                    'iiname' => "N/A",
                    'iphone' => "",
                    'iemail' => "",
                    'iaddress' => "",
                );
            }
        }

        $resourcedetails['resourceperson'] = $user;
        $resourcedetails['coordinator'] = $users;

        return json_encode($resourcedetails);
    }

    public function designationsDetails($id)
    {
        $designations = DB::table("crt_designations")
            ->join('designations', 'designations.id', '=', 'crt_designations.designation_id')
            ->where("crt_designations.crt_id", $id)
            ->where("designations.status", '1')
            ->select('designations.designation')
            ->get();

        return json_encode($designations);
    }
    public function rolesDetails($id)
    {
        $roles = DB::table("fn_role_id")
            ->join('functional_role', 'functional_role.function_id', '=', 'fn_role_id.role_id')
            ->where("fn_role_id.crt_id", $id)
            // ->where("functional_role.status", '1')
            ->select('functional_role.role_name')
            ->get();

        return json_encode($roles);
    }

    public function submitcrtfaculty(Request $request){
        $response = array();
        
        $facultys = DB::table('faculty')->insertGetId(array(
            'institute_industry_id' => $request->institute_industry_id,
            'name' => $request->name,
            'designation' => $request->designation,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'address' => $request->address,
            'designation_hindi' => $request->designation_hindi,
            'name_hindi' => $request->name_hindi,
            'status' => '1',
            'role'  => 'Teacher',
            'department_id'=>'1',
        ));

        //$lastInsertedID = $facultys->lastInsertId();
        DB::table('faculty_subject')->insert(array(
            'faculty_id'=> $facultys,
            'subject_id'=> $request->subject_id,
        ));

        $response['txt'] = "Faculty Submit Successfully!";        
        return $response;

        

    }


    function checkShortTrainingTitle(Request $request) {

        if ($request->type == 'training_short_title') {
            $qry = Crttraining::where('training_short_title', $request->short_title);
                    if (isset($request->crt_id)) {
                        $qry ->where('id', '!=',$request->crt_id);
                    }
                    $count = $qry->count(); 
            return ['count' =>$count, 'type'=> 'Title', 'msg' => 'Short Title already Added'];
        }
        if ($request->type == 'training_short_title_hindi') {
            $qry = Crttraining::where('training_short_title_hindi', $request->short_title);
            if (isset($request->crt_id)) {
                $qry ->where('id', '!=',$request->crt_id);
            }
            $count = $qry->count();
            return ['count' =>$count, 'type'=> 'Hindi' ,'msg' => 'Short Title Hindi already Added'];
        }

    }
}
