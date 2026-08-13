<?php

namespace App\Http\Controllers\Backend\Admin;


use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Models\IgotCertificateUploads;
use App\Models\MasterIgotCourses;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Input;
use Session;
use PDF;
use Storage;
use Validator;

class IgotCertificateController extends Controller
{
    
    

    public function uploadUserIgotCertificateView()
    {
        $user = auth()->user();
            $user_id = $user->id;
            $certificateCount = DB::table('igot_certificate_uploads')
                ->where('user_id', $user_id)
                ->get();

            return view('backend.igotcertificates.userUploadIgotCertificate',compact('certificateCount'));
            
    
    }

   public function getData(Request $request)
{
    $igot_courses = DB::table('master_igot_courses')
        ->where('status', 1)
        ->orderBy('id', 'ASC')
        ->get();

    return DataTables::of($igot_courses)
        ->addIndexColumn()
        ->addColumn('title', function ($q) {
            return $q->title;
        })
        ->addColumn('actions', function ($q) {
            $user = auth()->user();
            $user_id = $user->id;
            $certificateCount = DB::table('igot_certificate_uploads')
                ->where('masterigotcourses_id', $q->id)
                ->where('user_id', $user_id)
                ->first();
            if ($certificateCount !== null) {
                $url = route('admin.igotcertificates.viewigotCertificate', ['id' => $certificateCount->id]);
                $view = '<a href="' . $url . '" target="_blank" class="btn btn-success uploadButton" type="button">View</a>';
            } else {
                $view = '
                    <div class="custom-file uploadButton">
                        <input type="file" class="custom-file-input certificate-input" name="certificates[' . $q->id . ']" id="customFile' . $q->id . '" accept=".pdf">
                        <label class="custom-file-label" for="customFile' . $q->id . '">Choose PDF file</label>
                    </div>';
            }

            return $view;
        })
        ->rawColumns(['actions'])
        ->make(true); // Important: make(true) instead of make()
}


    public function igotcourseCertificates(Request $request)
{
    $user = auth()->user();
    $user_id = $user->id;
    $user_emp_code = $user->emp_code;
    $year = date('Y'); // current year
    $month = date('m'); // current month
    
    $request->validate([
        'certificates' => 'required|array|min:6',
        'certificates.*' => 'file|mimes:pdf|max:600' // max 600KB
    ]);

    foreach ($request->file('certificates') as $courseId => $file) {
        // Get the course title from DB (assuming you have a model MasterIgotCourse)
        $course = MasterIgotCourses::find($courseId);
        $courseTitle = $course ? $course->title : 'certificate';

        // Clean course title for filename (remove spaces/special chars)
        $safeCourseTitle = preg_replace('/[^A-Za-z0-9\-]/', '_', $courseTitle);

        // Build directory path: igotcertificates/year/month/emp_code
        $directory = "igotcertificates/{$year}/{$month}/{$user_emp_code}";

        // Build filename
        $filename = time() . '_' . $safeCourseTitle . '.' . $file->getClientOriginalExtension();

        // Store file inside storage/app/public/igotcertificates/year/month/emp_code
        $path = storage_path($directory);
        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }
        $file->move($path, $filename);
        // Save record in DB
        IgotCertificateUploads::create([
            'user_id' => $user_id,
            'masterigotcourses_id' => $courseId,
            'year' => $year,
            'undertaking' => $request->igotCertificates,
            'certificate_name' => $filename,  // course title
            // 'certificate_path' => $path,         // stored file path
        ]);
    }

    return back()->with('success', 'Certificates uploaded successfully!');
}

 
   
    
public function igotCertificatesReport(Request $request)
    {
        
        return view('backend.igotcertificates.igot_certificates_report');
    }
   
  
public function getcertificatesdatareport(Request $request)
{
    $igot_courses = DB::table('igot_certificate_uploads')
                    ->select('users.emp_code','users.email','users.first_name','users.last_name','users.id as userid','digital_user_details.designation',
                    'igot_certificate_uploads.undertaking','igot_certificate_uploads.created_at')
                    ->join('users','users.id','=','igot_certificate_uploads.user_id')
                    ->join('digital_user_details','digital_user_details.empcode','=','users.emp_code')
                    ->where('users.active',1)
                    ->groupBy('igot_certificate_uploads.user_id')
                    ->get();

    return DataTables::of($igot_courses)
        ->addIndexColumn()
        ->addColumn('emp_code', function ($q) {
            return $q->emp_code;
        })
         ->addColumn('name', function ($q) {
            return $q->first_name.' '.$q->last_name;
        })
         ->addColumn('email', function ($q) {
            return $q->email;
        })
         ->addColumn('designation', function ($q) {
            return $q->designation;
        })
         ->addColumn('certificatedate', function ($q) {
            return date("d-m-Y", strtotime($q->created_at));
        })
         ->addColumn('undertaking', function ($q) {
            return $q->undertaking;
        })
        ->addColumn('actions', function ($q) {
            // Get all certificates for the user
            $certificates = DB::table('igot_certificate_uploads')
                ->where('user_id', $q->userid)
                ->get();
            // If no certificates, return empty string or message
            if ($certificates->isEmpty()) {
                return '<span>No Certificates</span>';
            }
            // Create buttons for each certificate
            $buttons = '';
            foreach ($certificates as $key => $certificate) {
                $url = route('admin.igotcertificates.viewigotCertificate', ['id' => $certificate->id]);
                $buttons .= '<a href="' . $url . '" target="_blank" class="btn btn-success uploadButton mr-1 mb-1" type="button">View ' . $key+1 . '</a>';
            }

            return $buttons;
        })
        ->rawColumns(['actions'])
        ->make(true); // Important: make(true) instead of make()
}
   
   
public function viewigotCertificate($id)
    {
        
        // $year = date('Y'); // current year
        // $month = date('m'); // current month        

        $loginStateId = auth()->user()->officeLocation->state_id;    
       
        $certificate = DB::table('igot_certificate_uploads')->where('id',$id)->first(); 
        
        $month = date('m', strtotime($certificate->created_at));
        if (auth()->user()->is_admin == 1 && $loginStateId == 44) {
            $users = DB::table('users')->where('id',$certificate->user_id)->first();
            $user_emp_code = $users->emp_code;
        } else {
           $user = auth()->user();
            $user_emp_code = $user->emp_code;
        }
        $pathToFile = storage_path('igotcertificates/'.$certificate->year.'/'.$month.'/'.$user_emp_code.'/'.$certificate->certificate_name);

            return response()->file($pathToFile);
        
   
    }

   
    
    
}
