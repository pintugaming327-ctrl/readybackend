<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\CheckcontentController;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateNicCertificateRequest;
use App\Http\Requests\UpdateNonNicCertificateRequest;
use App\Http\Requests\UploadNicCertificateRequest;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Auth\User;
use App\Models\Userdetail;
use App\Models\IGOTcourseCompilation;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Input;
use Session;
use PDF;
use Storage;
use Validator;

class CertificateController extends Controller
{
    public function __construct()
    {
        // $dgcount = DB::table('user_details')
        //         ->join('designations', 'designations.id', '=', 'user_details.designation_id')
        //         ->where('user_details.user_id', auth()->user()->id)->where('designations.parent_designation_id', '0')
        //         ->count();

        // if (!auth()->user()->isAdmin() && $dgcount>0) {
        //     return abort(401);
        // }
        

        $path = 'frontend';
        if (session()->has('display_type')) {
            if (session('display_type') == 'rtl') {
                $path = 'frontend-rtl';
            } else {
                $path = 'frontend';
            }
        } else if (config('app.display_type') == 'rtl') {
            $path = 'frontend-rtl';
        }
        $this->path = $path;
    }

    /**
     * Get certificates lost for purchased courses.
     */
    public function getCertificates()
    {

        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year','1')->select('id','year','name')->get(); 

        // $certificates = auth()->user()->certificates;
        $certificates = Certificate::whereHas('course', function($query) {
            $query->where('published', 1);  // Filter courses where published = 1
        })
        ->where('user_id',$studentid)
        ->get();

        $certificates->load('course.courseTimeline');

        $felicitation_certificates =  DB::table('felicitation_certificate')
                                ->select('*','felicitation_certificate.id as cert')
                                ->join('felicitation_certificate_type','felicitation_certificate_type.id','felicitation_certificate.fetch_status')
                                ->where('felicitation_certificate.empcode', auth()->user()->emp_code)
                                ->get();

        $igot_certificate_ids = IGOTcourseCompilation::join(
                                    'igot_user_details as iu',
                                    'igot_courses_compilation.user_id',
                                    '=',
                                    'iu.user_id'
                                )
                                ->where('iu.emp_code', auth()->user()->emp_code)
                                ->whereNotNull('igot_courses_compilation.certificate_id')
                                ->where('igot_courses_compilation.certificate_id', '<>', '')
                                ->select(
                                    'igot_courses_compilation.certificate_id',
                                    'igot_courses_compilation.course_name as title',
                                    \DB::raw('YEAR(igot_courses_compilation.first_completed_on) as year')
                                )
                                ->orderby('igot_courses_compilation.first_completed_on','Desc')
                                ->get()->toArray();
                                
        return view('backend.certificates.index', compact('certificates','year','felicitation_certificates','igot_certificate_ids'));
    }

    public function viewCertificates(Request $request)
    {
        
        
        $empcode = auth()->user()->emp_code;
        $digital_data = DB::table('digital_user_details')->where('empcode', $empcode)->select('emp_title','fullname','designation','photograph')->first(); 
        
        $certficate_detail  = Certificate::where('id', base64_decode($request->get('certificate_id')))->first();
        $this->authorize('is-user-can-view-certificate',[$certficate_detail]);
        $course_id=$certficate_detail->course_id;
        $course_title = DB::table('courses')->where('id', $course_id)->where('published','1')->select('title')->first(); 
        
        $profile=base64_encode($digital_data->photograph); 
        //$user_profile=str_replace("https://vidyakoshtest.nic.in/public/storage/","",$profile);
        $data = [
                'name' => $digital_data->emp_title." ".$digital_data->fullname,
                'course_name' => $course_title->title,
                'date' => date("d F, Y", strtotime($certficate_detail->created_at)),//Carbon::now()->format('d M, Y'),
                'designation' => $digital_data->designation,
                'profile_image' => $profile,
            ];
        
        
        //return view('backend.certificates.certificate-view', compact('data'));
        $pdf = PDF::loadView('backend.certificates.certificate-view', compact('data'))->setPaper([0,0,563,780], 'landscape');

        // OLD (2021) 
        //$pdf = PDF::loadView('backend.certificates.certificate-view', compact('data'))->setPaper('', 'landscape');
  
        return $pdf->stream('nic_certification.pdf');
    }

    /**
     * Generate certificate for completed course
     */
    public function generateCertificate(Request $request)
    {
		
        $course = Course::whereHas('students', function ($query) {
            $query->where('id', \Auth::id());
        })
            ->where('id', '=', $request->course_id)
            ->with(['courseTimeline.model' => function ($query) {
                $query->where('published', 1);
            }])
            ->first();
		
        $completed_lessons = \Auth::user()->chapters()->where('course_id', $course->id)->where('c_status', '1')->count();
        $total_lessons = $course->courseTimeline->filter(function ($value, $key) {
            return !empty($value->model);
        });

        $progress = $completed_lessons / $total_lessons->count();


        if (($course != null) && $progress >= 1) {
            $certificate = Certificate::firstOrCreate([
                'user_id' => auth()->user()->id,
                'course_id' => $request->course_id
            ]);

            return redirect()->back();

            
			// $profile=auth()->user()->picture; 
			// $path2=str_replace("public/","",$profile);
			// $imgpath = str_replace("storage","storage/app/public",$path2);
            // $data = [
            //     'name' => auth()->user()->name,
            //     'course_name' => $course->title,
            //     'date' => Carbon::now()->format('d M, Y'),
			// 	'designation' => Session::get('desi'),
			// 	'profile_image' => $imgpath,
            // ];
            // $certificate_name = 'Certificate-' . $course->id . '-' . auth()->user()->id . '.pdf';
            // $certificate->name = auth()->user()->id;
            // $certificate->url = $certificate_name;
            // $certificate->save();

            // $pdf = \PDF::loadView('certificate.index', compact('data'))->setPaper('', 'landscape');

            // $pdf->save(public_path('storage/certificates/' . $certificate_name));

            // return back()->withFlashSuccess(trans('alerts.frontend.course.completed'));
        }
        return abort(404);
    }

    /**
     * Download certificate for completed course
     */
    public function download(Request $request)
    {
        if(is_array($request->certificate_id)){
            abort('404');
        }else{
            $id = $request->certificate_id;
        }    
        $certificate = Certificate::findOrFail($id);
        if($certificate != null){
            $file = public_path() . "/storage/certificates/" . $certificate->url;
            return Response::download($file);
        }
        return back()->withFlashDanger('No Certificate found');


    }


    /**
     * Get Verify Certificate form
     */
    public function getVerificationForm()
    {
        return view($this->path.'.certificate-verification');
    }


    /**
     * Verify Certificate
     */
    public function verifyCertificate(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'date' => 'required'
        ]);

        $certificates = Certificate::where('name', '=', $request->name)
            ->where(DB::raw("(DATE_FORMAT(created_at,'%Y-%m-%d'))"), "=", $request->date)
            ->get();
        $data['certificates'] = $certificates;
        $data['name'] = $request->name;
        $data['date'] = $request->date;
        session()->forget('certificates');
        return back()->with(['data' => $data]);

    }

    public function topPerformer()
    {//function not used anymmore
        $empcode= auth()->user()->emp_code;
        $top_performer_certificate = DB::table('felicitation_certificate')->select('pdf_file')->where('empcode', $empcode)->where('fetch_status', 1)->get(); 
       // dd($top_performer_certificate);

        return view('backend.certificates.topPerformer', compact('top_performer_certificate'));
    }


     public function techParticipant()
    {//function not used anymmore
        $empcode= auth()->user()->emp_code;
        $tech_participant_certificate = DB::table('felicitation_certificate')->select('pdf_file')->where('empcode', $empcode)->where('fetch_status', 2)->get(); 
       //dd($tech_participant_certificate);

        return view('backend.certificates.techquizParticipant', compact('tech_participant_certificate'));
    }


     public function techquizWinner()
    {//function not used anymmore
        
        $empcode= auth()->user()->emp_code;
        $tech_quiz_winner_certificate = DB::table('felicitation_certificate')->select('pdf_file')->where('empcode', $empcode)->where('fetch_status', 3)->get(); 
       //dd($tech_participant_certificate);

        return view('backend.certificates.techquizWinner', compact('tech_quiz_winner_certificate'));
    }
    public function uploadCertificateView()
    {

        if(auth()->check())
        {  
            $userPrivArr = DB::table('user_tracks')->where('state_id',44)->pluck('user_id')->toArray();
            if (in_array(auth()->user()->id,$userPrivArr)) {

            $users = DB::table('users')->get();
            $years = DB::table('years')->where('status',1)->orderBy('year','desc')->get();
            $types = DB::table('felicitation_certificate_type')->get();
            return view('backend.certificates.uploadCertificate',compact('users','years','types'));

            }else{
                return abort('401');
            }
        }else{
            return abort('403');
        }
    }
    public function uploadFelicitationCertificate(Request $request)
    {   
        $rules = [
            'certificates' => 'required|array',
            'certificates.*.user' => 'required|exists:users,id|required_with:certificates.*.file',
            'certificates.*.file' => 'required|file|mimes:pdf|max:600',
            'certificates.*.title' => 'required|int|exists:felicitation_certificate_type,id',
            'certificates.*.year' => 'required|date_format:Y',
            'certificates.*.date' => 'nullable|date_format:Y-m-d',
        ];
        $messages = [
            'certificates.*.user.exists' => 'Invalid User(s) Provided',
            'certificates.*.file.required' => 'Please Upload all the Certificates',
            'certificates.*.file.file' => 'The Certificate Must be a File',
            'certificates.*.file.mimes' => 'The Certificate Must be a File Type:.pdf',
            'certificates.*.file.max' => 'The Certificate Must be under :max KB',
        ];
        $validator = Validator::make($request->all(), $rules, $messages);
        $validator->validate();

        $typeArray = array();
        $usersArray = array();
        $failsMessage = "Failed to upload certificates for employee code:";
        $failsArr = array();
        foreach($request->only('certificates') as $certificateArr)
        {   
            foreach($certificateArr as $certificate)
            {
                $typeArray[] = $certificate['title'];
                $usersArray[] = $certificate['user'];
            }
        }
        $folders = DB::table('felicitation_certificate_type')->whereIn('id',$typeArray)->get()->keyBy('id')->toArray();
        $empcodes = DB::table('users')->select('id','emp_code')->whereIn('id',$usersArray)->get()->keyBy('id')->toArray();

        foreach($request->only('certificates') as $certificateArr)
        {
            foreach($certificateArr as $certificate)
            {
                $path = storage_path().'/award_certificates/'.$certificate['year'];
                $filetype = strtolower(preg_replace('/\\s+/', '_', $folders[$certificate['title']]->title));

                if($certificate['file']->isValid()){

                    $filename = $empcodes[$certificate['user']]->emp_code."_".$filetype.".pdf";

                    $certificate['file']->move($path,$filename);

                    DB::table('felicitation_certificate')->updateOrInsert(
                        ['empcode' => $empcodes[$certificate['user']]->emp_code, 'year' => $certificate['year'],'fetch_status' => $certificate['title']],
                        [
                        'empcode' => $empcodes[$certificate['user']]->emp_code,
                        'pdf_file' => $filename,
                        'fetch_status' => $certificate['title'],
                        'year' => $certificate['year'],
                        'date' => $certificate['date'],
                    ]);

                }else{
                    $failsMessage .= $empcodes[$certificate['user']]->emp_code.",";
                    $failsArr[] = $empcodes[$certificate['user']]->emp_code;
                }
            }
        }

        if(!empty($failsArr)){
            return redirect()->back()->withErrors(['uploadFail' => $failsMessage]);
        }else{
            Session::flash('success_message','Certificates Uploaded');
            return redirect()->back();
        }

    }
    public function viewFelicitationCertificate($id)
    { 
        if(isset($id)){

            $certificate = DB::table('felicitation_certificate')->where('id',$id)->first();

            if(!empty($certificate))
            {
                $userPrivArr = DB::table('user_tracks')->where('state_id',44)->pluck('user_id')->toArray();

                if(auth()->user()->emp_code == $certificate->empcode  || in_array(auth()->user()->id,$userPrivArr))
                {   
                    $pathToFile = storage_path('award_certificates/'.$certificate->year.'/'.$certificate->pdf_file);

                    return response()->file($pathToFile);
                }else{
                    abort('401');
                }
            }else{
                abort('404');
            }
        }else{
            abort('404');
        }
    }
    public function getFelicitationCertificates(Request $request)
    {
        $request->validate(['id' => 'required|exists:users,id']);

        $user = User::findOrFail($request->id);

        $sno = 0;
        $felicitation_certificates = DB::table('felicitation_certificate')
                                        ->select('*','felicitation_certificate.id as cert')
                                        ->join('felicitation_certificate_type','felicitation_certificate_type.id','felicitation_certificate.fetch_status')
                                        ->where('felicitation_certificate.empcode', $user->emp_code)
                                        ->get()
                                        ->map(function($certificate,$sno) use($user){
                                            $sno++;
                                            return [
                                                'id' => $certificate->cert,
                                                'sno' => $sno,
                                                'emp_code' => $certificate->empcode,
                                                'name' => $user->first_name.' '.$user->last_name,
                                                'state' => $user->city,
                                                'title' => $certificate->title,
                                                'type' => $certificate->fetch_status,
                                                'year' => $certificate->year,
                                                'date' => isset($certificate->date) ? $certificate->date : "",
                                                'link' => "<a href=".route('admin.certificates.viewFelicitationCertificate',['id' => $certificate->cert])." class='btn btn-success uploadButton' target='_blank'>View</a>",
                                            ];
                                        })->toJson();

        return $felicitation_certificates;
    }
    public function updateFelicitationCertificates(Request $request)
    {   
        if(auth()->check())
        {  
            $userPrivArr = DB::table('user_tracks')->where('state_id',44)->pluck('user_id')->toArray();
            if (in_array(auth()->user()->id,$userPrivArr)) {

                $rules = [
                    'id' => 'required|int|exists:felicitation_certificate,id',
                    'type' => 'required|int|exists:felicitation_certificate_type,id',
                    'year' => 'date_format:Y|exists:years,year',
                    'date' => 'nullable|date_format:Y-m-d',
                    'file' => 'nullable|file|mimes:pdf|max:600',
                ];
        
                $request->validate($rules);
        
                $previousCertificate = DB::table('felicitation_certificate')->where('id',$request->id)->first();
                $folder = DB::table('felicitation_certificate_type')->where('id',$request->type)->first();
        
                $path = storage_path().'/award_certificates/'.$request->year;
        
                $filetype = strtolower(preg_replace('/\\s+/', '_', $folder->title));
                $filename = $previousCertificate->empcode."_".$filetype.".pdf";
        
                $pathToPreviousFile = $previousCertificate->year.'/'.$previousCertificate->pdf_file;
                
                if($request->type == $previousCertificate->fetch_status && $request->year == $previousCertificate->year && !isset($request->file)){
                    return json_encode('No Update Needed');
                }

                if(isset($request->file) && $request->file->isValid()){
                    
                    Storage::disk('certificates')->delete($pathToPreviousFile);
                    $request->file->move($path,$filename);
        
                }else if(isset($request->file) && !$request->file->isValid()){
        
                    return abort('422');
        
                }else{
                    Storage::disk('certificates')->move($pathToPreviousFile,$request->year.'/'.$filename);
        
                }
                DB::table('felicitation_certificate')->where('id',$request->id)->update([
                    'pdf_file' => $filename,
                    'fetch_status' => $request->type,
                    'year' => $request->year,
                    'date' => $request->date,
                    ]);
                    
                return json_encode('Success');

            }else{
                return abort('401');
            }
        }else{
            return abort('403');
        }
       
    }
    public function deleteFelicitationCertificates(Request $request)
    {      
        if(auth()->check())
        {  
            $userPrivArr = DB::table('user_tracks')->where('state_id',44)->pluck('user_id')->toArray();
            if (in_array(auth()->user()->id,$userPrivArr)) {

                $rules = [
                    'id' => 'required|int|exists:felicitation_certificate,id',
                ];
        
                $request->validate($rules);
        
                $previousCertificate = DB::table('felicitation_certificate')->where('id',$request->id)->first();
        
                $pathToPreviousFile = $previousCertificate->year.'/'.$previousCertificate->pdf_file;
                    
                Storage::disk('certificates')->delete($pathToPreviousFile);
        
                DB::table('felicitation_certificate')->where('id',$request->id)->delete();
                    
                return json_encode('Deleted');

            }else{
                return abort('401');
            }
        }else{
            return abort('403');
        }
        
    }

    public function uploadUserCertificateView()
    {

            // $userPrivArr = DB::table('user_tracks')->where('state_id',44)->pluck('user_id')->toArray();
            // if (in_array(auth()->user()->id,$userPrivArr)) {

            $years = DB::table('years')->where('status',1)->orderBy('year','desc')->get();
            $certificates = DB::table('non_nic_certificates')->where('user_id',auth()->user()->id)->orderBy('year','desc')->get();
            $certificatesNic = DB::table('other_nic_certificates')->where('user_id',auth()->user()->id)->orderBy('year','desc')->get();
            $categories = DB::table('categories')->whereIn('track_id',[1,2])->where('status',1)->get();

            return view('backend.certificates.userUploadCertificate',compact('years','certificates','categories','certificatesNic'));

            // }else{
            //     return abort('401');
            // }
    
    }
    /* Non Nic   User Uploaded Certificates Start */
    public function uploadNonNicCertificate(Request $request)
    {   
        /*
        * First If for Normal Users, second for admins
        * Incase Admins want to upload certificates on behalf of someone , For Future Module Additions
        */
        if (!isset($request->id)) 
        {
            $path = storage_path().'/non-nic_certificates/'.$request->year;
            $filetype = strtolower( preg_replace('/\\s+/', '_', $request->title) );
    
            if($request->file->isValid()){
                $filename = auth()->user()->emp_code."_".$filetype."_".time().".pdf";
    
                $request->file->move($path,$filename);

                // Start pdf content check
                $chkdata =  CheckcontentController:: checkContent($path,$filename);
                if (isset($chkdata['type']) && $chkdata['type'] == 'error') {
                        return response()->json([
                        'status' => false,
                        'message' => $chkdata['msg'],
                        'error' => true,
                            ]);
                }
                // End pdf content check

                DB::table('non_nic_certificates')->insert(
                                [  
                                'user_id' => auth()->user()->id,
                                'emp_code' => auth()->user()->emp_code,
                                'organization_name' => $request->organization,
                                'certificate_title' => $request->title,
                                'description' => $request->description,
                                'year' => $request->year,
                                'date' => $request->date,
                                'pdf_file' => $filename,
                            ]);

                $addedValue = DB::getPdo()->lastInsertId();
                return json_encode(['added' => $addedValue, 'link' => route('admin.certificates.viewNonNicCertificate',['id' => $addedValue]) ]);
    
            }else{
                return "Error Uploading File";
            }
        }else{
            $userPrivArr = DB::table('user_tracks')->where('state_id',44)->pluck('user_id')->toArray();
            /* Check is user is Admin */
            if (in_array(auth()->user()->id,$userPrivArr)) {

                $path = storage_path().'/non-nic_certificates/'.$request->year;
                $filetype = strtolower( preg_replace('/\\s+/', '_', $request->title) );
                $user = DB::table('users')->where('id',$request->id)->first();
                
                if($request->file->isValid()){
                    $filename = $user->emp_code."_".$filetype."_".time().".pdf";
        
                    $request->file->move($path,$filename);

                    DB::table('non_nic_certificates')->insert(
                                    [  
                                    'user_id' => $user->id,
                                    'emp_code' => $user->emp_code,
                                    'organization_name' => $request->organization,
                                    'certificate_title' => $request->title,
                                    'description' => $request->description,
                                    'year' => $request->year,
                                    'date' => $request->date,
                                    'pdf_file' => $filename,
                                ]);

                    $addedValue = DB::getPdo()->lastInsertId();
                    return json_encode(['added' => $addedValue, 'link' => route('admin.certificates.viewNonNicCertificate',['id' => $addedValue]) ]);
        
                }else{
                    return "Error Uploading File";
                }
            }else{
                return abort('402');
            }
        }

    }
    public function viewNonNicCertificate($id)
    {
        Validator::make(['id' => $id],['id' => 'required|exists:non_nic_certificates,id']);

        $certificate = DB::table('non_nic_certificates')->where('id',$id)->first();

        $userPrivArr = DB::table('user_tracks')->where('state_id',44)->pluck('user_id')->toArray();

        if(auth()->user()->emp_code == $certificate->emp_code || in_array(auth()->user()->id,$userPrivArr))
        {   
            $pathToFile = storage_path('non-nic_certificates/'.$certificate->year.'/'.$certificate->pdf_file);

            return response()->file($pathToFile);
        }else{
            abort('401');
        }
   
    }
    public function updateNonNicCertificate(UpdateNonNicCertificateRequest $request)
    {   

        $previousCertificate = DB::table('non_nic_certificates')->where('id',$request->id)->first();

        if (auth()->user()->id == $previousCertificate->user_id) {

    
            $folder = $request->title;
    
            $path = storage_path().'/non-nic_certificates/'.$request->year;
    
            $filetype = strtolower(preg_replace('/\\s+/', '_', $folder));
            $filename = $previousCertificate->emp_code."_".$filetype."_".time().".pdf";
    
            $pathToPreviousFile = $previousCertificate->year.'/'.$previousCertificate->pdf_file;
            
            if($request->title == $previousCertificate->certificate_title && $request->year == $previousCertificate->year && !isset($request->file)){
                DB::table('non_nic_certificates')->where('id',$request->id)->update([
                    'organization_name' => $request->organization,
                    'description' => $request->description,
                    'year' => $request->year,
                    'date' => $request->date,
                    ]);
                return json_encode('Success');
            }

            if(isset($request->file) && $request->file->isValid()){
                
                Storage::disk('non_nic_certificates')->delete($pathToPreviousFile);
                $request->file->move($path,$filename);

                 // Start pdf content check
            $chkdata =  CheckcontentController:: checkContent($path,$filename);
            if (isset($chkdata['type']) && $chkdata['type'] == 'error') {
                   return response()->json([
                    'status' => false,
                    'message' => $chkdata['msg'],
                    'error' => true,
                        ]);
            }
            // End pdf content check
    
            }else if(isset($request->file) && !$request->file->isValid()){
    
                return abort('422');
    
            }else{
                Storage::disk('non_nic_certificates')->move($pathToPreviousFile,$request->year.'/'.$filename);
    
            }
            DB::table('non_nic_certificates')->where('id',$request->id)->update([
                'pdf_file' => $filename,
                'organization_name' => $request->organization,
                'certificate_title' => $request->title,
                'description' => $request->description,
                'year' => $request->year,
                'date' => $request->date,
                ]);
                
            return json_encode('Success');

        }else{
            return abort('401');
        }
    
       
    }
    public function deleteNonNicCertificate(Request $request)
    {   
        $rules = [
            'id' => 'required|int|exists:non_nic_certificates,id',
        ];

        $request->validate($rules);

        $previousCertificate = DB::table('non_nic_certificates')->where('id',$request->id)->first();

        $userPrivArr = DB::table('user_tracks')->where('state_id',44)->pluck('user_id')->toArray();
        if (in_array(auth()->user()->id,$userPrivArr) || auth()->user()->id == $previousCertificate->user_id) {

            $pathToPreviousFile = $previousCertificate->year.'/'.$previousCertificate->pdf_file;
                
            Storage::disk('non_nic_certificates')->delete($pathToPreviousFile);
    
            DB::table('non_nic_certificates')->where('id',$request->id)->delete();
                
            return json_encode('Deleted');

        }else{
            return abort('401');
        }
     
    }
    /* Non Nic   User Uploaded Certificates End */


    /* Nic    User Uploaded Certificates Start */
    public function uploadNicCertificate(UploadNicCertificateRequest $request)
    {   
        /*
        *
        * First If for Normal Users, second for admins
        * Incase Admins want to upload certificates on behalf of someone , For Future Module Additions
        *
        */
        if (!isset($request->id)) 
        {
            $path = storage_path().'/other-nic_certificates/'.$request->year;
            $filetype = strtolower( preg_replace('/\\s+/', '_', $request->title) );
    
            if($request->file->isValid()){
                $filename = auth()->user()->emp_code."_".$filetype."_".time().".pdf";
    
                $request->file->move($path,$filename);

                // Start pdf content check
            $chkdata =  CheckcontentController:: checkContent($path,$filename);
            if (isset($chkdata['type']) && $chkdata['type'] == 'error') {
                   return response()->json([
                    'status' => false,
                    'message' => $chkdata['msg'],
                    'error' => true,
                        ]);
            }
            // End pdf content check


                DB::table('other_nic_certificates')->insert(
                                [  
                                'user_id' => auth()->user()->id,
                                'emp_code' => auth()->user()->emp_code,
                                'domain' => $request->domain,
                                'certificate_title' => $request->title,
                                'description' => $request->description,
                                'year' => $request->year,
                                'date' => $request->date,
                                'pdf_file' => $filename,
                            ]);

                $addedValue = DB::getPdo()->lastInsertId();
                return json_encode(['added' => $addedValue, 'link' => route('admin.certificates.viewNicCertificate',['id' => $addedValue]) ]);
    
            }else{
                return "Error Uploading File";
            }
        }else{
            $userPrivArr = DB::table('user_tracks')->where('state_id',44)->pluck('user_id')->toArray();
            if (in_array(auth()->user()->id,$userPrivArr)) {
                /* for admins */

                $path = storage_path().'/non-nic_certificates/'.$request->year;
                $filetype = strtolower( preg_replace('/\\s+/', '_', $request->title) );
                $user = DB::table('users')->where('id',$request->id)->first();
                
                if($request->file->isValid()){
                    $filename = $user->emp_code."_".$filetype."_".time().".pdf";
        
                    $request->file->move($path,$filename);

                    // Start pdf content check
            $chkdata =  CheckcontentController:: checkContent($path,$filename);
            if (isset($chkdata['type']) && $chkdata['type'] == 'error') {
                   return response()->json([
                    'status' => false,
                    'message' => $chkdata['msg'],
                    'error' => true,
                        ]);
            }
            // End pdf content check


                    DB::table('other_nic_certificates')->insert(
                                    [  
                                    'user_id' => $user->id,
                                    'emp_code' => $user->emp_code,
                                    'domain' => $request->domain,
                                    'certificate_title' => $request->title,
                                    'description' => $request->description,
                                    'year' => $request->year,
                                    'date' => $request->date,
                                    'pdf_file' => $filename,
                                ]);

                    $addedValue = DB::getPdo()->lastInsertId();
                    return json_encode(['added' => $addedValue, 'link' => route('admin.certificates.viewNicCertificate',['id' => $addedValue]) ]);
        
                }else{
                    return "Error Uploading File";
                }
            }else{
                return abort('402');
            }
        }

    }
    public function viewNicCertificate($id)
    {

        Validator::make(['id' => $id],['id' => 'required|exists:other_nic_certificates,id']);

        $certificate = DB::table('other_nic_certificates')->where('id',$id)->first();

        $userPrivArr = DB::table('user_tracks')->where('state_id',44)->pluck('user_id')->toArray();

        if(auth()->user()->emp_code == $certificate->emp_code || in_array(auth()->user()->id,$userPrivArr))
        {   
            $pathToFile = storage_path('other-nic_certificates/'.$certificate->year.'/'.$certificate->pdf_file);

            return response()->file($pathToFile);
        }else{
            abort('401');
        }
   
    }
    public function updateNicCertificate(UpdateNicCertificateRequest $request)
    {    
        $previousCertificate = DB::table('other_nic_certificates')->where('id',$request->id)->first();

        if (auth()->user()->id == $previousCertificate->user_id) {

    
            $folder = $request->title;
    
            $path = storage_path().'/other-nic_certificates/'.$request->year;
    
            $filetype = strtolower(preg_replace('/\\s+/', '_', $folder));
            $filename = $previousCertificate->emp_code."_".$filetype."_".time().".pdf";
    
            $pathToPreviousFile = $previousCertificate->year.'/'.$previousCertificate->pdf_file;
            
            if($request->title == $previousCertificate->certificate_title && $request->year == $previousCertificate->year && !isset($request->file)){
                DB::table('other_nic_certificates')->where('id',$request->id)->update([
                    'domain' => $request->domain,
                    'description' => $request->description,
                    'year' => $request->year,
                    'date' => $request->date,
                    ]);
                return json_encode('Success');
            }

            if(isset($request->file) && $request->file->isValid()){
                
                Storage::disk('other_nic_certificates')->delete($pathToPreviousFile);
                $request->file->move($path,$filename);

                 // Start pdf content check
            $chkdata =  CheckcontentController:: checkContent($path,$filename);
            if (isset($chkdata['type']) && $chkdata['type'] == 'error') {
                    return response()->json([
                    'status' => false,
                    'message' => $chkdata['msg'],
                    'error' => true,
                        ]);
            }
            // End pdf content check

    
            }else if(isset($request->file) && !$request->file->isValid()){
    
                return abort('422');
    
            }else{
                Storage::disk('other_nic_certificates')->move($pathToPreviousFile,$request->year.'/'.$filename);
    
            }
            DB::table('other_nic_certificates')->where('id',$request->id)->update([
                'pdf_file' => $filename,
                'domain' => $request->domain,
                'certificate_title' => $request->title,
                'description' => $request->description,
                'year' => $request->year,
                'date' => $request->date,
                ]);
                
            return json_encode('Success');

        }else{
            return abort('401');
        }
    
       
    }
    public function deleteNicCertificate(Request $request)
    {   
        $rules = [
            'id' => 'required|int|exists:other_nic_certificates,id',
        ];

        $request->validate($rules);

        $previousCertificate = DB::table('other_nic_certificates')->where('id',$request->id)->first();

        $userPrivArr = DB::table('user_tracks')->where('state_id',44)->pluck('user_id')->toArray();
        if (in_array(auth()->user()->id,$userPrivArr) || auth()->user()->id == $previousCertificate->user_id) {

            $pathToPreviousFile = $previousCertificate->year.'/'.$previousCertificate->pdf_file;
                
            Storage::disk('other_nic_certificates')->delete($pathToPreviousFile);
    
            DB::table('other_nic_certificates')->where('id',$request->id)->delete();
                
            return json_encode('Deleted');

        }else{
            return abort('401');
        }
 
    }
    /* Nic   User Uploaded Certificates End */


public function viewdownloadiGotCertificates($id)
{
    // dd('Controller Hit', $id);
    $token = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJpN1BWTzA4SnRZeWFHeGtmZmFZTTdGWVg4bGxIYnQ4WiJ9.Fz90MQCbNxkbWFryb2k9twMljZ1ixhFklA4rn66isbw';

    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->get("https://portal.igotkarmayogi.gov.in/api/certreg/v2/certs/download/{$id}");

    if (!$response->successful()) {
        abort(404);
    }
    $data = $response->json();

    $imgSrc = $data['result']['printUri'];
     return '<img src="'.$imgSrc.'" style="width:100%;" />';

}



}
