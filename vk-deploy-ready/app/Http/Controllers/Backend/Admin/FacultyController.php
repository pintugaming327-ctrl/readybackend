<?php

namespace App\Http\Controllers\Backend\Admin;


use App\Exceptions\GeneralException;
use App\Http\Controllers\Traits\FileUploadTrait;
use App\Http\Requests\Admin\StoreFacultyRequest;
use App\Http\Requests\Admin\UpdateFacultyRequest;
use App\Models\Faculty;
use App\Models\InstituteIndustry;
use App\Models\D_InstitutesIndustries;
use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use App\Models\Departments;


class FacultyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    
    public function index()
    {
                
        /*For Office Location*/
        $officeLocation = auth()->user()->officeLocation->parent_office_id;

        return view('backend.faculty.index', compact('officeLocation'));
    }
    
    
            /**
     * Display a listing of Courses via ajax DataTable.
     *
     * @return \Illuminate\Http\Response
     */
    
        public function getData(Request $request)
    {
        
        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $faculty = "";
        
        $faculty=Faculty::join('departments','faculty.department_id','=','departments.id')
                     ->join('institute_industry','faculty.institute_industry_id','=','institute_industry.id')
                     ->select('faculty.id','faculty.name','faculty.email','faculty.status','faculty.mobile','departments.department_name', 'institute_industry.name as institute_industry_name')    
                     ->orderBy('faculty.id', 'desc')->get();
        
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
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;
        }elseif(auth()->user()->is_admin == 1){
            $has_view = true;
            $has_edit = true;
            $has_delete = false;
            $has_publish = true;
            $has_unpublish = true;
        }

        return DataTables::of($faculty)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";                      

                if ($has_edit) {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.faculty.edit', ['faculty' => $q->id])])
                        ->render();
                    $view .= $edit;
                }

                if ($has_delete) {
                    $popupHtml = '<div class=\'heading-title\'>This will delete the Following Faculty:</div><br><div class=\'subtit-container\'><div class=\'subtitle-textClass\'>Institute Name:</div><div class=\'course-text\'>'.$q->institute_industry_name.'</div></div><div class=\'subtit-container\'><div class=\'subtitle-textClass\'>Faculty Name:</div><div class=\'red-text\'>'.$q->name.'</div></div>';
                    $delete = view('backend.datatable.action-delete')
                        ->with(['route' => route('admin.faculty.destroy', ['faculty' => $q->id]), 'html' => $popupHtml])
                        ->render();
                    $view .= $delete;
                }
                
                if ($has_publish || $has_unpublish) {
                         if($q->status == 1){
                        $publish = view('backend.datatable.action-unpublish')
                         ->with(['route' => route('admin.faculty.unpublish', ['id' => $q->id])])
                         ->render();
                            $view .= $publish;
                         }else{
                        $unpublish = view('backend.datatable.action-publish')
                         ->with(['route' => route('admin.faculty.publish', ['id' => $q->id])])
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
    
    
    

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $blankArr = array("" => "Please select");
        $institute_industry =  $blankArr;
        $subject =  array();
        
        /*For Office Location*/
        $officeLocation = 1;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('office_id')->get();
            if(count($user) > 0){
                $location = DB::table('locations')->where('id',$user[0]->office_id)->select('parent_office_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            }
        }
        $userId = auth()->user()->id;
        $usertrack = DB::table('user_tracks')->where('user_id', '=', $userId)->first();
        if(auth()->user()->is_admin == 1 && $officeLocation == 0){
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;
            $department = Departments::where('id', '=', $deptId)->where('status', '=', 1)->pluck('department_name', 'id');
            $institute_industry = DB::table("institute_industry")->where("department_id",$deptId)->where('status', '=', 1)->select("name","id")->pluck('name','id')->prepend('Please select', '');

            $categories =  DB::table("categories")->where('status', '=', 1)->where("department_id",$deptId)->orderBy('name','asc')->select("name","id")->pluck('name','id');
        }else{
            $department = Departments::where('status', '=', 1)->pluck('department_name', 'id')->prepend('Please select', '');
            $categories =  DB::table("categories")->where('status', '=', 1)->orderBy('name','asc')->select("name","id")->pluck('name','id');
        }
        

       return view('backend.faculty.create',compact('department', 'institute_industry', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreFacultyRequest $request)
    {
        $faculty = new Faculty();
        $faculty->department_id = $request->department_id;
        $faculty->institute_industry_id = $request->institute_industry_id;
        $faculty->name = $request->name;
        $faculty->role = "Teacher";
        $faculty->designation = $request->designation;
        $faculty->mobile = $request->mobile;
        $faculty->email = $request->email;
        $faculty->address = $request->address;
        $faculty->status = $request->status;
        $faculty->name_hindi = $request->name_hindi;
        $faculty->designation_hindi = $request->designation_hindi;
        $faculty->created_by = auth()->user()->id;
        $faculty->save();
        
        $insertedId = $faculty->id;
        foreach ($request->subject_id as $subjectId) {
            if($subjectId != ""){
                $faculty_subject = DB::table('faculty_subject')->insert(
                    [
                    'faculty_id' => $insertedId, 
                    'subject_id' => $subjectId, 
                    ]
                );
            }
        }
        
    return redirect()->route('admin.faculty.index')->withFlashSuccess(trans('alerts.backend.general.created'));
    }

    public function newFaculty()
    {

        $blankArr = array("" => "Please select");
        $institute_industry =  $blankArr;
        $subject =  array();
        
        /*For Office Location*/
        $officeLocation = 1;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('office_id')->get();
            if(count($user) > 0){
                $location = DB::table('locations')->where('id',$user[0]->office_id)->select('parent_office_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            }
        }
        
        $institute_industry = InstituteIndustry::select("name","id")
                                ->pluck('name','id')
                                ->prepend('Please select', '');
        $usersList = DB::table('users')
                    ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->join('states', 'states.id', '=', 'locations.state_id')
                    ->join('digital_user_details','digital_user_details.empcode','users.emp_code')
                    ->select('users.id','users.first_name','users.last_name','users.emp_code','users.email','states.state','digital_user_details.ip_number','digital_user_details.mobile')
                    ->get();
					
        $tracks =  DB::table('tracks')->where('published','1')->pluck('f_name','id')->prepend('Please select', '')->put('others','Others');
		
		
        $categories =  DB::table("categories")->orderBy('name','asc')->select("name","id")->pluck('name','id');
        $subcategory =  DB::table("sub_categories")->orderBy('name','asc')->select("name","id")->pluck('name','id');
        $state=DB::table('states')->select("state","id")->pluck('state','id');

       $department = Departments::where('status', '=', 1)->pluck('department_name', 'id');
       return view('backend.faculty.newfaculty',compact( 'department','institute_industry', 'categories','usersList','tracks','subcategory','state'));
    }
    

    
    /**
     * Display the specified resource.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
        //
    }
    public function saveIndustry(Request $request){
        
        
        $create=InstituteIndustry::create($request->all());
        $save=$create->save();
        $department_id=$request->department_id;
        if($save){
            $insertedId = $create->id;

            $d_institutesindustries = new D_InstitutesIndustries;
            $d_institutesindustries->department_id=$department_id;
            $d_institutesindustries->institute_industry_id=$insertedId;
            if($d_institutesindustries->save()){
                return json_encode(array('company'=>$request->name));
            }else{
                return json_encode(false);
            }
        }

   }

    public function industryFilter()
    {
        $institute_industry = InstituteIndustry::select("name","id")
        ->pluck('name','id')
        ->prepend('Please select', '');
    return json_encode($institute_industry);

    }

    public function subCategoryFilter($id)
    {
        /* For Categories */
        $categories = DB::table("sub_categories")
            ->where("cat_id", $id)
            ->select("name", "id")
            ->pluck('name', 'id');

        return json_encode($categories);
    }
    public function categoryFilter($id)
    {      
        /* For Categories */
        $categories = DB::table("categories")
            ->where("track_id", $id)
            ->select("name", "id")
            ->pluck('name', 'id');

        return json_encode($categories);
    }

    public function saveNICFaculty(Request $request){
        
       // dd($request);
        $recom_by=$request->recom_by;
        $from_nic=$request->from_nic;
        $track_id=$request->track_id;
        $domain_id=$request->domain_id;
        $subdomain_id=$request->subdomain_id;
        $suggested_domain=$request->suggested_domain;
        $topic=$request->topic;
        $description=$request->description;
        $domain_id=$request->domain_id;
        $subdomain_id=$request->subdomain_id;
		$exp_year1=$request->expyears;
        $texArry=array();
        $trArray=array();

        if($from_nic==1){
            $user_id=$request->user_id;

            if(is_array($user_id)){
                foreach($user_id as $key=>$value){
                    $track=$track_id[$key]?$track_id[$key]:0;                   
				    $suggested=$suggested_domain[$key]?$suggested_domain[$key]:null;
                    $domain=$domain_id[$key]?$domain_id[$key]:0;
                    $subdomain=$subdomain_id[$key]?$subdomain_id[$key]:0;
                    $desc=$description[$key]?$description[$key]:null;
                    $title=$topic[$key]?$topic[$key]:null;
					$exp_year=$exp_year1[$key]?$exp_year1[$key]:null;
                    $texArry=array(
                        'user_id'=>$value,
                        'recom_by'=>$recom_by,
                        'from_nic'=>$from_nic,
                        'track_id'=>$track,
                        'suggested_domain'=>$suggested,
                        'topic'=>$title,						
                        'description'=>$desc,						
                        'domain_id'=>$domain,
                        'subdomain_id'=>$subdomain,
						'exp_years'=>$exp_year,
                        'created_by'=>auth()->user()->id
                    );  
                    array_push($trArray,$texArry);              

                }
            }
        }else{
            $name=$request->name;
            $company=$request->company;
            $serving=$request->serving;
            $post=$request->post;
            $email=$request->email;
            $mobile=$request->mobile;
            $address=$request->address;		
          
		$unavailable_from=$request->unavailable_from;
            $unavailable_to=$request->unavailable_to;
            $state=$request->state;
            $remarks=$request->remarks;

            if(is_array($name)){
                foreach($name as $key=>$value){
                    $texArry=array(
                        'name'=>$value,
                        'recom_by'=>$recom_by,
                        'from_nic'=>$from_nic,
                        'suggested_domain'=>$suggested_domain[$key],
                        'topic'=>$topic[$key],
                        'description'=>$description[$key],
                        'domain_id'=>$domain_id[$key],
                        'subdomain_id'=>$subdomain_id[$key],
                        'track_id'=>$track_id[$key],
                        'company'=>$company[$key],
                        'serving'=>$serving[$key],
                        'post'=>$post[$key],
                        'email'=>$email[$key],
                        'mobile'=>$mobile[$key],
                        'address'=>$address[$key],
                        'available_from'=>'',
                        'available_to'=>'',
			         'unavailable_from'=>$unavailable_from[$key],
                        'unavailable_to'=>$unavailable_to[$key],
                        'state_code'=>$state[$key],
                        'remark'=>$remarks[$key],
						 'exp_years'=>$exp_year1[$key],
                        'created_by'=>auth()->user()->id
                    );  
                    array_push($trArray,$texArry);              

                }
            }

        }
		
        $save=DB:: table('faculty_details')->insert($trArray);
        if($save){
              
            return back()->withFlashSuccess('Resource Person Details Saved Successfully'); 
    }
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {    
        $faculty = DB::table('faculty')
                ->join('departments','faculty.department_id','=','departments.id')
                ->where('faculty.id',$id)
                ->select('faculty.id','faculty.name','faculty.status','faculty.institute_industry_id', 'departments.department_name','faculty.designation', 'faculty.mobile','faculty.email', 'faculty.address', 'faculty.name_hindi','faculty.designation_hindi','faculty.department_id as deptid')
                ->first();
        
        /*For Office Location*/
        $officeLocation = 1;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('office_id')->get();
            if(count($user) > 0){
                $location = DB::table('locations')->where('id',$user[0]->office_id)->select('parent_office_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            }
        }
        $userId = auth()->user()->id;
        $usertrack = DB::table('user_tracks')->where('user_id', '=', $userId)->first();
        if(auth()->user()->is_admin == 1 && $officeLocation == 0){
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;
            $department = Departments::where('id', '=', $deptId)->where('status', '=', 1)->pluck('department_name', 'id');
            $institute_industry = DB::table("institute_industry")->where("department_id",$deptId)->where('status', '=', 1)->select("name","id")->pluck('name','id')->prepend('Please select', '');
            $categories =  DB::table("categories")->where('status', '=', 1)->where("department_id",$deptId)->orderBy('name','asc')->select("name","id")->pluck('name','id');
        }else{
            $department = Departments::where('status', '=', 1)->pluck('department_name', 'id')->prepend('Please select', '');
            $institute_industry = DB::table("institute_industry")->where('status', '=', 1)->select("name","id")->pluck('name','id')->prepend('Please select', '');
            $categories =  DB::table("categories")->where('status', '=', 1)->orderBy('name','asc')->select("name","id")->pluck('name','id');
        }
        
        $fac_sub = DB::table("faculty_subject")->where('faculty_id',$id)->select("subject_id")->get();
        
        $faculty_subject = array();
        foreach ($fac_sub as $key => $value) {
            $faculty_subject[] = $value->subject_id;
        }
        

        return view('backend.faculty.edit', compact('faculty', 'department', 'institute_industry', 'categories', 'faculty_subject'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateFacultyRequest $request, $id)
    {
        $department_id = $request->department_id;
        $institute_industry_id = $request->institute_industry_id;
        $name = $request->name;
        $role = "Teacher";
        $designation = $request->designation;
        $mobile = $request->mobile;
        $email = $request->email;
        $address = $request->address;
        $status = $request->status;
        $name_hindi = $request->name_hindi;
        $designation_hindi = $request->designation_hindi;
        
        DB::table('faculty')
        ->where('id', $id)  
        ->update(array(
                        'department_id' => $department_id, 
                        'institute_industry_id' => $institute_industry_id, 
                        'name' => $name,
                        'role' => $role,
                        'designation' => $designation,
                        'mobile' => $mobile,
                        'email' => $email,
                        'address' => $address,
                        'status' => $status,
                        'name_hindi' => $name_hindi,
                        'designation_hindi' => $designation_hindi,
                        'created_by' => auth()->user()->id
                    ));
        
        DB::table('faculty_subject')->where('faculty_id', '=', $id)->delete();
        foreach ($request->subject_id as $subjectId) {
            if($subjectId != ""){
                $faculty_subject = DB::table('faculty_subject')->insert(
                    [
                    'faculty_id' => $id, 
                    'subject_id' => $subjectId, 
                    ]
                );
            }
        }
        
        
        
        return redirect()->route('admin.faculty.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        
        Faculty::where('id',$id)->delete(); 
       return redirect()->route('admin.faculty.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }
    



//////////////////////////////////////////////////////////////////////unpublish Designations
    
   public function unpublish($id)
    {
        $status=0;
        DB::table('faculty')
            ->where('id', $id)
            ->update(['status' => $status]);
        return redirect()->route('admin.faculty.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }


///////////////////////////////////////////////////////////////////////publish Designations 
      public function publish($id)
    {
        $status=1;
         DB::table('faculty')
            ->where('id', $id)
            ->update(['status' => $status]);
        return redirect()->route('admin.faculty.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }
    

    
 public function departmentFilter($id)
    {
        $departments = DB::table("departments")
                    ->where("ministry_id",$id)
                    ->select("department_name","id")
                    ->pluck('department_name','id');
                return json_encode($departments);
    }
    
     public function officeFilter($id)
    {
        $locations = DB::table("institute_industry")
                    ->where("department_id",$id)
                    ->select("name","id")
                    ->pluck('name','id');
                return json_encode($locations);
    }

  
    public function resourceList($id){
        if($id=='intRe'){
            $faculty = DB::table("faculty_details")
            ->join('users', 'faculty_details.user_id', '=', 'users.id')
            ->join('user_details', 'faculty_details.user_id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('states', 'states.id', '=', 'locations.state_id')
            ->leftjoin('tracks','faculty_details.track_id','tracks.id')
            ->leftjoin('categories','faculty_details.domain_id','categories.id')
            ->leftjoin('sub_categories','faculty_details.subdomain_id','sub_categories.id')
            ->join('digital_user_details','digital_user_details.empcode','users.emp_code')
            ->select('faculty_details.*','users.id','users.first_name','users.last_name','users.emp_code','users.email','states.state','digital_user_details.ip_number','digital_user_details.mobile','tracks.name as track','categories.name as domain','sub_categories.name as subdomain','digital_user_details.designation')
            ->where('faculty_details.user_id','!=',0)
			->orderBy('faculty_details.id', 'desc')
            ->get();
            $facultydetail=array();
            $cnt=0;
            foreach ($faculty as $key=>$value) {
                $fcArr = array();
                $fcArr['id']=$key+1;               
			    if($value->track != 0 || $value->track != null){
                $fcArr['track']=$value->track;
                }else{
                    $fcArr['track']='Other';
                }
                if($value->domain != 0 ||  $value->domain != null ){
                    $fcArr['domain']=$value->domain;
                }else{
                    $fcArr['domain']='Other';
                    }
                if($value->subdomain != 0 || $value->subdomain != null){
                    $fcArr['subdomain']=$value->subdomain;
                        }else{
                    $fcArr['subdomain']='Other';
                 }
                $fcArr['name']=$value->first_name.' '.$value->last_name;
                $fcArr['designation']=$value->designation;
                $fcArr['email']=$value->email;
				$fcArr['exp_years']=$value->exp_years;
                $fcArr['state']=$value->state;
                if($value->mobile){
                    if($value->ip_number){
                        $fcArr['mobile'] = $value->mobile .'/<br>'. $value->ip_number ;
                    }else{
                        $fcArr['mobile'] = $value->mobile;
                    }
                    
                }else{
                    $fcArr['mobile'] = $value->ip_number;

                }
                
                $fcArr['topic']='<span title="'.$value->description.'">'.$value->topic.'<span>';
                
            $facultydetail[$cnt] = (object) $fcArr;
            $cnt++;
            }

            $faculty = collect($facultydetail);

        }elseif($id=='extRe'){
            $faculty = DB::table("faculty_details")
            ->leftjoin('tracks','faculty_details.track_id','tracks.id')
            ->leftjoin('categories','faculty_details.domain_id','categories.id')
            ->leftjoin('sub_categories','faculty_details.subdomain_id','sub_categories.id')
            ->leftjoin('institute_industry','faculty_details.company','institute_industry.id')
            ->leftjoin('states','faculty_details.state_code','states.id')
            ->select('faculty_details.*','categories.name as domain','sub_categories.name as subdomain','states.state as state','tracks.name as track','institute_industry.name as company')
            ->where('faculty_details.user_id',0)
			->orderBy('faculty_details.id', 'desc')
            ->get();
            $facultydetail=array();
            $cnt=0;
            foreach ($faculty as $key=>$value) {
                $fcArr = array();
                $fcArr['id']=$key+1;              
					if($value->track != 0 || $value->track != null){
                    $fcArr['track']=$value->track;
                    }else{
                        $fcArr['track']='Other';
                    }
                    if($value->domain != 0 ||  $value->domain != null ){
                        $fcArr['domain']=$value->domain;
                    }else{
                        $fcArr['domain']='Other';
                    }
                    if($value->subdomain != 0 || $value->subdomain != null){
                        $fcArr['subdomain']=$value->subdomain;
                    }else{
                         $fcArr['subdomain']='Other';
                    }
                $fcArr['name']=$value->name;
				$fcArr['exp_years']=$value->exp_years;
                $serving=$value->serving ? "Serving":"Retired";
                $fcArr['post']=($value->post).'<br>'.$serving.'<br>'.($value->company);
                $fcArr['address']=$value->address.'<br>'.$value->state;
                $fcArr['email']=$value->email.'<br>'.$value->mobile;
                if($value->available_from && $value->available_to){
                    $fcArr['avaliability']=date('d-m-Y',strtotime($value->available_from)).' - '.date('d-m-Y',strtotime($value->available_to));
                }else{
                    $fcArr['avaliability']='-';
                }
                if($value->unavailable_from && $value->unavailable_to){
                    $fcArr['unavaliability']=date('d-m-Y',strtotime($value->unavailable_from)).' to '.date('d-m-Y',strtotime($value->unavailable_to));
                }else{
                    $fcArr['unavaliability']='-';

                }
                $fcArr['topic']='<span title="'.$value->description.'">'.$value->topic.'<span>';
                
            $facultydetail[$cnt] = (object) $fcArr;
            $cnt++;
            }
          

            $faculty = collect($facultydetail);

        }
        return $faculty;
        
    }

    
    
}
