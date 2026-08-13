<?php

namespace App\Http\Controllers\Backend\Admin;


use App\Http\Requests\Admin\UpdateFacultyRequest;
use App\Models\OfficeOrder;
use App\Models\InstituteIndustry;
use App\Models\OfficeOrderUpload;
use App\Models\CorrigendumUpload;
use App\Models\Crttraining;
use App\Models\Corrigendum;
use App\Models\CorrigendumLog;
use DB;
use PDF;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Http\Requests\Backend\WorkOrder\SaveWorkOrderRequest;
use App\Http\Requests\Backend\WorkOrder\StoreWorkOrderRequest;
use App\Http\Requests\Backend\WorkOrder\UploadWorkOrderRequest;
use App\Http\Requests\Backend\WorkOrder\WorkOrderMailRequest;
use App\Mail\OfficeOrderEmail;

use App\Models\Auth\User;
use App\Models\Auth\UserDetails;
use Yajra\DataTables\DataTables;

use App\Models\Logistics;
use App\Models\BudgetHead;
use App\Models\DigitalUserDetails;
use App\Models\EmpUserFunction;
use App\Models\Faculty;
use App\Models\FinancialYear;
use App\Models\Locations;
use App\Models\Sign;
use App\Models\TrainingCopy;
use App\Models\TrainingEstimate;
use App\Models\TrainingOfficeOrderMasterMail;
use App\Models\UserTrack;
use App\Models\WorkOrder;
use App\Models\WorkOrderLog;
use App\Models\WorkOrderUpload;
use App\Models\Year;
use App\Services\PDFMergerService;
use Carbon\Carbon;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Bus;
use Encryption;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Log;
use Mail;
use Response;
use Spatie\PdfToText\Pdf as PdfToTextPdf;
use Storage;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
use Users;
use Mpdf\Mpdf;

class WorkOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
              $financialYear = FinancialYear::get();
        return view('backend.workorder.allworkorder', compact('financialYear'));
    }


    public function getDocument(OfficeOrderUpload $document)
    {
        $states = [$document->training->state->id];
        $tracks = [$document->training->track->id];
        //$this->authorize('user-is-particular-state-track-admin', [$states, $tracks]);
        // $this->authorize('is-user-can-update', ['training' => $document->training]);
        $filePath = storage_path("office_order_file/" . $document->year . '/' . $document->file_name);
        if (file_exists($filePath)) {
            return Response::file($filePath);
        }
        abort(404);
    }
    
    
    /**
     * Display a listing of Institute/Industry  with workorder Button
     *
     */
     
    public function getInstituteList(FinancialYear $financialyear)
    {

        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $faculty = "";

        $userDetails = DB::table('user_details')->where('user_id', auth()->user()->id)->first();
        $location = DB::table('locations')->where('id', $userDetails->office_id)->first();
        $officeLocation = $location->parent_office_id;
        $adminData = DB::table('user_tracks')->where('user_id', auth()->user()->id)->get();
        $authorizedTracks = $adminData->pluck('track_id');
        $authorizedStates = $adminData->pluck('state_id');
        //  get all institiute with financial year 
        if ($financialyear->is_current == 1) {
            // Show all institutes
            $institute_industry = InstituteIndustry::where('status', 1)
                ->select('id', 'name', 'phone', 'email', 'type_id', 'address')
                ->orderBy('name', 'ASC')
                ->get();
        } else {
            // Show only institutes with workorder for the given financial year
            $institute_industry = InstituteIndustry::whereHas('workorders', function ($query) use ($financialyear) {
                $query->where('financial_year_id', $financialyear->id);
            })
                ->where('status', 1)
                ->with(['workorders' => function ($query) use ($financialyear) {
                    $query->where('financial_year_id', $financialyear->id);
                }])
                ->select('id', 'name', 'phone', 'email', 'type_id', 'address')
                ->orderBy('name', 'ASC')
                ->get();
        }

        return DataTables::of($institute_industry)
            ->addIndexColumn()
            ->addColumn('details', function ($q) {
                $view = '<b>' . $q->name . '</b><br>';
                $view .= '<b>Contact Number:</b> ' . $q->phone . '<b> Email Id :</b> ' . $q->email . '<br>';
                $view .= '<b>Address: </b>' . $q->address;
                return $view;
            })
            ->addColumn('workorder', function ($q) use ($has_view,$financialyear) {
                return view('backend.workorder.partials.workOrderButton', ['institute' => $q,'financialyear'=>$financialyear]);
            })
            // ->addColumn('corrigendum', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request, $officeLocation) {

            //     return view('backend.workorder.partials.corrigendumButton', ['institute' => $q, 'officeLocation' => $officeLocation])->render();
            // })
            ->rawColumns(['details', 'workorder'])
            ->make();
    }
    public function getInstituteListOld()
    {
        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $faculty = "";

        $userDetails = DB::table('user_details')->where('user_id', auth()->user()->id)->first();
        $location = DB::table('locations')->where('id', $userDetails->office_id)->first();
        $officeLocation = $location->parent_office_id;
        $adminData = DB::table('user_tracks')->where('user_id', auth()->user()->id)->get();
        $authorizedTracks = $adminData->pluck('track_id');
        $authorizedStates = $adminData->pluck('state_id');
        // All tracks and states for superadmin

        $institute_industry = InstituteIndustry::where('status', 1)->select('id', 'name', 'phone', 'email', 'type_id', 'address')
            ->orderBy('name', 'ASC')
            ->get();

        return DataTables::of($institute_industry)
            ->addIndexColumn()
            ->addColumn('details', function ($q) {
                $view = '<b>' . $q->name . '</b><br>';
                $view .= '<b>Contact Number:</b> ' . $q->phone . '<b> Email Id :</b> ' . $q->email . '<br>';
                $view .= '<b>Address: </b>' . $q->address;
                return $view;
            })
            ->addColumn('workorder', function ($q) use ($has_view) {
                return view('backend.workorder.partials.workOrderButton', ['institute' => $q]);
            })
            // ->addColumn('corrigendum', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request, $officeLocation) {

            //     return view('backend.workorder.partials.corrigendumButton', ['institute' => $q, 'officeLocation' => $officeLocation])->render();
            // })
            ->rawColumns(['details', 'workorder'])
            ->make();
    }



    protected function convertPdfVersionOld($inputFile, $outputFile)
    {
        // Ensure the paths are properly escaped to handle spaces and prevent shell injection
        $escapedInput = escapeshellarg($inputFile);
        $escapedOutput = escapeshellarg($outputFile);

        // Specify the full path to Ghostscript to avoid PATH issues
        $gsPath = '/usr/bin/gs'; // Update this path based on your system

        // Construct the Ghostscript command with error redirection to capture stderr
        $command = "{$gsPath} -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=/screen " .
            "-dNOPAUSE -dBATCH -sOutputFile={$escapedOutput} {$escapedInput} 2>&1";

        // Initialize variables to capture output and return status
        $output = [];
        $return_var = 0;

        // Execute the command using exec and capture the output and exit status
        exec($command, $output, $return_var);


        // If the command was successful
        if ($return_var === 0) {
            return true; // Command was successful
        } else {
            // Log or return detailed error information for debugging
            return [
                'success' => false,
                'return_var' => $return_var,
                'output' => implode("\n", $output) // Convert output array to string
            ];
        }
    }
    private function convertPdfVersion($inputPath, $outputPath, $version)
    {
        // dd($inputPath,$outputPath);
        // $gsPath = '/path/to/gs';
        // Make sure Ghostscript is installed and accessible via the system command
        // dd($inputPath,$outputPath,$version);
        //$command = "gs -sDEVICE=pdfwrite -dCompatibilityLevel={$version} -dNOPAUSE -dQUIET -dBATCH -sOutputFile=" . escapeshellarg($outputPath) . " " . escapeshellarg($inputPath);
        $command = "gs --version";
        $command = "/usr/bin/gs --version";
        exec($command, $output, $resultCode);
        dd($command, $output, $resultCode);
        if ($resultCode !== 0) {
            throw new \RuntimeException('Failed to convert PDF version. Ensure Ghostscript is installed and properly configured.');
        }
    }



    public function optimizePdf($inputFile, $outputFile)
    {
        // Use the full path to the 'gs' binary
        $command = [
            '/usr/bin/gs',  // Change this path if 'which gs' shows a different one
            '-sDEVICE=pdfwrite',
            '-dCompatibilityLevel=1.4',
            '-dPDFSETTINGS=/screen',
            '-dNOPAUSE',
            '-dBATCH',
            "-sOutputFile=$outputFile",
            $inputFile
        ];

        $process = new Process($command);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        return $process->getOutput();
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
                'status' => $status
            ));

        DB::table('faculty_subject')->where('faculty_id', '=', $id)->delete();
        foreach ($request->subject_id as $subjectId) {
            if ($subjectId != "") {
                $faculty_subject = DB::table('faculty_subject')->insert(
                    [
                        'faculty_id' => $id,
                        'subject_id' => $subjectId,
                    ]
                );
            }
        }

        return redirect()->route('admin.officeorder.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('faculty')->where('id', $id)->delete();
        return redirect()->route('admin.officeorder.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }




    //////////////////////////////////////////////////////////////////////unpublish Designations

    public function unpublish($id)
    {
        $status = 0;
        $designations = Year::findOrFail($id);
        $designations->status = $status;
        $designations->update();
        return redirect()->route('admin.officeorder.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }


    ///////////////////////////////////////////////////////////////////////publish Designations 
    public function publish($id) {}



    public function departmentFilter($id)
    {
        $departments = DB::table("departments")
            ->where("ministry_id", $id)
            ->select("department_name", "id")
            ->pluck('department_name', 'id');
        // return json_encode($departments);
        // return json_encode($departments);
        return response()->json($departments);
    }

    public function officeFilter($id)
    {
        $locations = DB::table("institute_industry")
            ->where("department_id", $id)
            ->select("name", "id")
            ->pluck('name', 'id');
        // return json_encode($locations);
        return response()->json($locations);
    }
    public function removeNominationFilter($id)
    {
        $ids = explode(",", $id);
        foreach ($ids as $key => $value) {
            if ($value != "") {
                DB::table('office_orders')->where('id', '=', $value)->delete();
            }
        }
        return "success";
    }

    public function empcodeFilter($id)
    {
        $users = DB::table("users")
            ->where("emp_code", $id)
            ->select("first_name", "emp_code", "email")
            ->get();
        return json_encode($users);
    }
    public function showRemoveFilter($id)
    {
        $ids = explode(",", $id);
        $dept_id = $ids[0];
        $traing_id = $ids[1];

        $showRemove = DB::table("office_orders")
            ->where("department_id", $dept_id)
            ->where("training_id", $traing_id)
            ->where("nomination_type", 1)
            ->where("action", 0)
            ->select("emp_code", "id")
            ->get();

        $userArr = array();
        foreach ($showRemove as $key => $value) {
            $users = DB::table("users")
                ->where("emp_code", $value->emp_code)
                ->select("first_name", "emp_code", "email")
                ->get();
            $userArr[$value->id] = $users;
        }
        // return json_encode($userArr);
        return response()->json($userArr);
    }


    public function signFilter($id)
    {

        $userId = auth()->user()->id;
        $userdetails = DB::table('user_details')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_id', '=', $userId)->first();
        $offId = $userdetails->office_id;
        $state_id = $userdetails->state_id;
        $minId = $userdetails->ministry_id;
        $id = base64_decode($id);
        $signArr = array();
        $signs = DB::table("signs")
            ->where("department_id", $id)
            ->where("office_id", $offId)
            ->where("status", 1)
            ->groupBy('officer_id')
            //->select("officer_id", "id")
            ->pluck('officer_id')
            ->toArray();
        // ->get();

        $users = DB::table("users") //->join('user_details','user_details.user_id','=','users.id')
            ->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
            ->whereIn('users.id', $signs)
            //->where("user_details.og",$value->officer_id)
            ->select("users.first_name as first_name", "users.last_name as last_name", "users.id as user_id", "users.emp_code as emp_code", 'digital_user_details.designation as designation')
            ->where('users.active', 1)
            ->get()
            ->toArray();
        //->toSql();

        //    foreach ($signs as $value) {
        //             dump()
        //         $users = DB::table("users") //->join('user_details','user_details.user_id','=','users.id')
        //             ->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
        //             ->where("users.id", $signs->officer_id)
        //             //->where("user_details.og",$value->officer_id)
        //             ->select("users.first_name as first_name", "users.last_name as last_name", "users.id as user_id", "users.emp_code as emp_code", 'digital_user_details.designation as designation')
        //             ->where('users.active', 1)
        //             ->get();
        //             dd($users);
        foreach ($users as $user) {
            // if (count($user) > 0) {
            $signArr['signs'][base64_encode($user->user_id)] = $user->emp_code . " | " . $user->first_name . " " . $user->last_name . " | " . $user->designation;
            // } else {
            // }
        }
        //  dd($signArr);
        $studentid = auth()->user()->id;

        $stateadmin = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('users.id', $studentid)
            ->where('users.is_admin', '1')
            ->where('users.active', 1)
            ->where('locations.parent_office_id', '!=', 0)->count();
        // dd($stateadmin);
        $usertrack = DB::table('users')->join('user_tracks', 'users.id', '=', 'user_tracks.user_id')->select('user_tracks.track_id')->where('users.id', $studentid)->first();

        if ($stateadmin > 0) {

            $status  = DB::table('crttrainings')
                ->where('department_id', $id)
                ->where('status', '1')
                // ->whereDate('end_date', '>=', Carbon::now())
                //  ->whereDate('lastnominne', '<=', Carbon::now())
                ->where('training_for', 'State')
                ->where('state_id', $state_id)
                ->select('id', 'title')
                ->get();
        } else {
            $status  = DB::table('crttrainings')
                ->where('department_id', $id)
                ->where('status', '1')

                //  ->whereDate('end_date', '>=', Carbon::now())
                //  ->whereDate('lastnominne', '<=', Carbon::now())
                ->whereNotIn('training_for', ['State'])
                ->select('id', 'title')
                ->get();
        }

        foreach ($status as $key => $value) {
            $signArr['training'][base64_encode($value->id)] = $value->title;
        }

        // return json_encode($signArr);
        return response()->json($signArr);
    }



   
    public function numberToRoman($number)
    {
        $map = array('M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400, 'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1);
        $returnValue = '';
        while ($number > 0) {
            foreach ($map as $roman => $int) {
                if ($number >= $int) {
                    $number -= $int;
                    $returnValue .= $roman;
                    break;
                }
            }
        }
        return $returnValue;
    }


    public function getName()
    {
        $users = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('organization_departments_user', 'organization_departments_user.user_id', 'users.id')
            ->join('organization_departments', 'organization_departments.id', 'organization_departments_user.organization_departments_id')
            ->select('digital_user_details.fullname_hindi as fullname_hindi')
            ->orderBy('users.emp_code')
            //->limit(50)
            ->get();
        // dd($users);
        foreach ($users as $user) {
            $string = $user->fullname_hindi;

            $string_arr = explode(' ', $string);
            $signing_authority_fullname_hindi = ltrim($string, $string_arr[0]);
            echo $user->fullname_hindi . ', Without Title:- ' . $signing_authority_fullname_hindi . '<br>';
        }
    }


    ////   Work Order   start  

    public function createWorkOrder(InstituteIndustry $institute)
{
    // Get the current financial year (you can also pass this via route/controller if needed)
    $financialYear = FinancialYear::where('is_current', 1)->first();

    if (!$financialYear) {
        abort(404, 'Current financial year not found.');
    }

    // Check if a work order already exists for this institute in the current financial year
    $existingWorkOrder = WorkOrder::where('institute_industry_id', $institute->id)
        ->where('financial_year_id', $financialYear->id)
        ->first();

    // If not found, create a new one
    if (!$existingWorkOrder) {
        $latest_work_order = WorkOrder::create([
            'institute_industry_id' => $institute->id,
            'financial_year_id' => $financialYear->id,
            'created_by' => auth()->user()->id,
        ]);
    } else {
        $latest_work_order = $existingWorkOrder;
    }

    return view('backend.workorder.create', compact('institute', 'latest_work_order', 'financialYear'));
}

    public function createWorkOrder06june2025(InstituteIndustry $institute)
    {
        $latestWorkOrder = $institute->workorder;
        // first time
        if ($latestWorkOrder == null) {
            $work_order = WorkOrder::create(
                ['institute_industry_id' => $institute->id, 'created_by' => auth()->user()->id,],
            );
            $latest_work_order = $work_order;
        } else {
            $latest_work_order = $institute->workorder;
        }

        return view('backend.workorder.create', compact('institute', 'latest_work_order'));
    }

    //  get signin autuority
    private function getSigninAuthority($id)
    {
        $userId = auth()->user()->id;
        $userdetails = UserDetails::join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_id', '=', $userId)->first();
        $offId = $userdetails->office_id;
        $state_id = $userdetails->state_id;
        $minId = $userdetails->ministry_id;
        // $id = base64_decode($id);
        $signs = Sign::where("department_id", $id)
            ->where("office_id", $offId)
            ->where("status", 1)
            ->groupBy('officer_id')
            //->select("officer_id", "id")
            ->pluck('officer_id')
            ->first();
        return $signs;
    }


    //// Generate Work Order   
    public function createWorkOrderOldOld(InstituteIndustry $institute)
    {
        $latestWorkOrder = $institute->workorder;
        // first time
        if ($latestWorkOrder == null) {
            $work_order = WorkOrder::create(
                ['institute_industry_id' => $institute->id, 'created_by' => auth()->user()->id,],
            );
            $latest_work_order = $work_order;
        } else {
            $latest_work_order = $institute->workorder;
        }
        $workOrderNumber = str_pad($latest_work_order->id, 3, '0', STR_PAD_LEFT);
        // $institute = $training?->resourcePersons->where('internalexternal', 1)->first();
        // $instituteIndustry = InstituteIndustry::where('id', $institute->inst_ind_id)
        //     ->first();
        // $faculty = Faculty::where('id', $institute->faculty_id)
        //     ->first();

        $sectionOfficer = DigitalUserDetails::join('users', 'users.emp_code', 'digital_user_details.empcode')
            ->select('digital_user_details.empcode', 'digital_user_details.fullname', 'digital_user_details.fullname_hindi', 'digital_user_details.designation', 'digital_user_details.designation_hindi', 'digital_user_details.stdcode', 'digital_user_details.contactno')
            ->where('users.id', $this->getSigninAuthority(1))
            ->first();

        // $startDate = Carbon::parse($training->start_date);
        // $endDate = Carbon::parse($training->end_date);
        // $duration = $startDate->format('d-m-Y') . ' to ' . $endDate->format('d-m-Y');
        // $days = $startDate->diffInDays($endDate) + 1;
        // $date = Carbon::parse($training->start_date);
        $date = Carbon::now();
        $financialYear = $date->month >= 4 ? $date->year . '-' . ($date->year + 1) : ($date->year - 1) . '-' . $date->year;
        $templatename = $this->selectTemplate($institute->name);
        $editorView = ($templatename === 'template1') ? view('backend.workorder.template.workorder') : view('backend.workorder.template.workOrderTwo');
        $editor = $editorView
            // ->with('trainingName', $training->title)
            // ->with('officerOrderNo', $training->officeOrder->file_no)
            // ->with('venue', $training->venue->addres)
            // ->with('duration', $duration)
            ->with('sectionOfficer', $sectionOfficer)
            // ->with('training', $training)
            ->with('faculty', $institute->faculty)
            ->with('institute', $institute)
            // ->with('days', $days)
            ->with('financialYear', $financialYear)
            ->with('workOrderNumber', $workOrderNumber)
            ->render();
        /// check work order log
        $loadLastLog = $latest_work_order->workorderlog->where('final_submit', 0)->pluck('work_order_id')->last();
        $data = [
            'work_order_id' => $latest_work_order->id,
            'editor' => $editor,
            'trainingdetails' => $training->pluck('title')->first(),
            'workOrder' => $loadLastLog
        ];
        return response()->json($data);
    }

    public function createWorkOrderOld(Crttraining $training)
    {
        $data = array();
        $latestWorkOrder = $training->workOrder;
        // first time
        if ($latestWorkOrder == null) {
            $work_order = WorkOrder::create(
                ['training_id' => $training->id, 'created_by' => auth()->user()->id],
            );
            $latest_work_order = $work_order;
        } else {
            $latest_work_order = $training->workOrder;
        }
        $workOrderNumber = str_pad($latest_work_order->id, 3, '0', STR_PAD_LEFT);
        $institute = $training?->resourcePersons->where('internalexternal', 1)->first();
        $instituteIndustry = InstituteIndustry::where('id', $institute->inst_ind_id)
            ->first();
        $faculty = Faculty::where('id', $institute->faculty_id)
            ->first();
        $sectionOfficer = DigitalUserDetails::join('users', 'users.emp_code', 'digital_user_details.empcode')
            ->select('digital_user_details.empcode', 'digital_user_details.fullname', 'digital_user_details.fullname_hindi', 'digital_user_details.designation', 'digital_user_details.designation_hindi', 'digital_user_details.stdcode', 'digital_user_details.contactno')
            ->where('users.id', $training->officeOrder->signing_authority)
            ->first();
        $startDate = Carbon::parse($training->start_date);
        $endDate = Carbon::parse($training->end_date);
        $duration = $startDate->format('d-m-Y') . ' to ' . $endDate->format('d-m-Y');
        $days = $startDate->diffInDays($endDate) + 1;
        $date = Carbon::parse($training->start_date);
        $financialYear = $date->month >= 4 ? $date->year . '-' . ($date->year + 1) : ($date->year - 1) . '-' . $date->year;
        $templatename = $this->selectTemplate($instituteIndustry->name);
        $editorView = ($templatename === 'template1') ? view('backend.officeorder.template.workorder') : view('backend.officeorder.template.workOrderTwo');
        $editor = $editorView
            ->with('trainingName', $training->title)
            ->with('officerOrderNo', $training->officeOrder->file_no)
            ->with('venue', $training->venue->addres)
            ->with('duration', $duration)
            ->with('sectionOfficer', $sectionOfficer)
            ->with('training', $training)
            ->with('faculty', $faculty)
            ->with('institute', $instituteIndustry)
            ->with('days', $days)
            ->with('financialYear', $financialYear)
            ->with('workOrderNumber', $workOrderNumber)
            ->render();
        /// check work order log
        $loadLastLog = $latest_work_order->workorderlog->where('final_submit', 0)->pluck('work_order_id')->last();
        $data = [
            'work_order_id' => $latest_work_order->id,
            'editor' => $editor,
            'trainingdetails' => $training->pluck('title')->first(),
            'workOrder' => $loadLastLog
        ];
        return response()->json($data);
    }


    public function selectTemplate($instituteName)
    {
        $instituteName = strtoupper($instituteName);
        $template1Keywords = ['IIM', 'IIT', 'RRU', 'HIPA', 'ASCI'];
        $template2Keywords = ['ATI', 'GNEC', 'CEM'];
        foreach ($template1Keywords as $keyword) {
            if (Str::contains($instituteName, $keyword)) {
                return 'template1';
            }
        }
        foreach ($template2Keywords as $keyword) {
            if (Str::contains($instituteName, $keyword)) {
                return 'template2';
            }
        }
        return 'default_template';
    }

    public function saveWorkOrder(SaveWorkOrderRequest $request)
    {

        $request->request->add(['user_id' => auth()->user()->id]);
        $data['success'] = 1;
        $data['message'] = 'data saved in draft Successfully!';
        $latestWorkOrderLog = WorkOrderLog::Create($request->only(['work_order_id', 'user_id', 'editor_details']));
        $data['workOrder'] = $latestWorkOrderLog->work_order_id;
        return response()->json($data);
    }
    public function loadWorkOrderDraft(WorkOrder $workOrder)
    {
        return json_encode(['html' => $workOrder->workOrderLog()->latest()->first()->editor_details]);
    }
    public function SaveAsFinalWorkOrder(SaveWorkOrderRequest $request)
    {
        $request->request->add(['user_id' => auth()->user()->id, 'final_submit' => 1]);
        $data['success'] = 1;
        $data['message'] = 'Final Submit Successfully!';
        WorkOrderLog::Create($request->only(['work_order_id', 'user_id', 'editor_details', 'final_submit']));
        return response()->json($data);
    }



    public function uploadWorkorder(UploadWorkOrderRequest $request)
    {
    
        $workorder = WorkOrder::findOrFail($request->work_order_id);
        if (!$workorder) {
            return response()->json([
                'success' => false,
                'message' => 'work order not found.',
            ], 404);
        }

        $dirYear = $workorder->created_at->year; // Ensure `created_at` is used correctly
        //$currentYear = now()->year; // Use Laravel's `now()` helper for current year

        // Define paths
        $storagePath = storage_path("work_order_file/{$dirYear}"); // Year-based folder
        $tempPath = storage_path("temp_pdf"); // Temporary folder
        $filename = "{$request->work_order_id}_" . auth()->id() . "_" . time() . ".pdf";
        // dd($storagePath,$filename);
        // Create directories if they don't exist
        if (!file_exists($storagePath)) {
            mkdir($storagePath, 0755, true);
        }
        if (!file_exists($tempPath)) {
            mkdir($tempPath, 0755, true);
        }

        // Validate and move the uploaded file
        if ($request->hasFile('work_order_file') && $request->file('work_order_file')->isValid()) {
            // Move the uploaded file to the storage path
            $request->file('work_order_file')->move($storagePath, $filename);
            $inputFile = $storagePath . '/' . $filename;
            $outputFile = $tempPath . '/' . $filename;
            // $this->convertPdfVersion($inputFile, $inputFile, '1.4');
            // Save file information in the database
            WorkOrderUpload::updateOrCreate(
                ['work_order_id' => $request->work_order_id],
                [
                    'file_name' => $filename,
                    'year' => $dirYear,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Uploaded and converted to PDF version 1.4 successfully!',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload the file.',
            ], 422);
        }
    }

    public function uploadWorkorderOld(UploadWorkOrderRequest $request)
    {
        // Check PDF version
        // $checkPdfVersion = $this->checkPdfVersion($request->file('office_order_file'));
        // if (!$checkPdfVersion) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'The PDF version is greater than 1.4. Please select a PDF file with version 1.4 or lower.',
        //     ], 422);
        // }

        // Find the associated training
        $institute = InstituteIndustry::findOrFail($request->institute_id);
        if (!$institute->workorder) {
            return response()->json([
                'success' => false,
                'message' => 'work order not found for the given Insititute/Industry.',
            ], 404);
        }

        $dirYear = $institute->workorder->created_at->year; // Ensure `created_at` is used correctly
        //$currentYear = now()->year; // Use Laravel's `now()` helper for current year

        // Define paths
        $storagePath = storage_path("work_order_file/{$dirYear}"); // Year-based folder
        $tempPath = storage_path("temp_pdf"); // Temporary folder
        $filename = "{$request->institute_id}_" . auth()->id() . "_" . time() . ".pdf";
        // dd($storagePath,$filename);
        // Create directories if they don't exist
        if (!file_exists($storagePath)) {
            mkdir($storagePath, 0755, true);
        }
        if (!file_exists($tempPath)) {
            mkdir($tempPath, 0755, true);
        }

        // Validate and move the uploaded file
        if ($request->hasFile('work_order_file') && $request->file('work_order_file')->isValid()) {
            // Move the uploaded file to the storage path
            $request->file('work_order_file')->move($storagePath, $filename);
            $inputFile = $storagePath . '/' . $filename;
            $outputFile = $tempPath . '/' . $filename;
            // $this->convertPdfVersion($inputFile, $inputFile, '1.4');
            // Save file information in the database
            WorkOrderUpload::updateOrCreate(
                ['institute_industry_id' => $request->institute_id],
                [
                    'file_name' => $filename,
                    'year' => $dirYear,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Uploaded and converted to PDF version 1.4 successfully!',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload the file.',
            ], 422);
        }
    }

    public function getDocumentWorkorder(WorkOrderUpload $document)
    {
        // $states = [$document->training->state->id];
        // $tracks = [$document->training->track->id];
        //$this->authorize('user-is-particular-state-track-admin', [$states, $tracks]);
        // $this->authorize('is-user-can-update', ['training' => $document->training]);
        $filePath = storage_path("work_order_file/" . $document->year . '/' . $document->file_name);
        if (file_exists($filePath)) {
            return Response::file($filePath);
        }
        abort(404);
    }

    // public function deleteTempFileOld($dirname,$filename)
    // {
    //     $path = $dirname . '/' . $filename;
    //     if (!Storage::disk('custom_storage')->exists($path)) {
    //         abort(404);
    //     }
    //     $data = array();
    //     $outputPath = Storage::disk('custom_storage')->path($path);
    //     if (file_exists($outputPath)) {
    //         $delete = unlink($outputPath);
    //         if ($delete) {
    //             $data['status'] = true;
    //             $data['msg'] = 'file deleted successfully';
    //         } else {
    //             $data['status'] = false;
    //             $data['msg'] = 'File could not delete';
    //         }
    //     } else {
    //         $data['status'] = false;
    //         $data['msg'] = 'File does not exists';
    //     }
    //     return response()->json($data);
    // }


    ////   Work Order   store
    public function storeWorkOrder(StoreWorkOrderRequest $request, WorkOrder $workorder)
    {
        $data = array();
        $financial_year_id = FinancialYear::where('is_current', 1)->pluck('id')->first();
        $workorder->update(['faculty_id' => $request->faculty, 'signing_authority_id' => base64_decode($request->signing_authority), 'financial_year_id' => $financial_year_id, 'file_no' => $request->file_no]);
        $wordOrdercount = WorkOrderLog::where('final_submit', 1)->distinct()->count('work_order_id');
        $workOrderNumber = str_pad($wordOrdercount + 1, 3, '0', STR_PAD_LEFT);
        // dd($workOrderNumber,$request->work_order_id);
        $instituteIndustry = $workorder->instituteindustry;
        $faculty = Faculty::where('id', $request->faculty_id)
            ->first();
        $sectionOfficer = DigitalUserDetails::join('users', 'users.emp_code', 'digital_user_details.empcode')
            ->select('digital_user_details.empcode', 'digital_user_details.fullname', 'digital_user_details.fullname_hindi', 'digital_user_details.designation', 'digital_user_details.designation_hindi', 'digital_user_details.stdcode', 'digital_user_details.contactno')
            ->where('users.id', base64_decode($request->signing_authority))
            ->first();
        $date = Carbon::now();
        $financialYear = $date->month >= 4 ? $date->year . '-' . ($date->year + 1) : ($date->year - 1) . '-' . $date->year;
        $templatename = $this->selectTemplate($instituteIndustry->name);
        $editorView = ((int)$request->template === 1) ? view('backend.workorder.template.workorder') : view('backend.workorder.template.workOrderTwo');
        $editor = $editorView
            // ->with('trainingName', $training->title)
            // ->with('officerOrderNo', $training->officeOrder->file_no)
            // ->with('venue', $training->venue->addres)
            // ->with('duration', $duration)
            ->with('sectionOfficer', $sectionOfficer)
            // ->with('training', $training)
            ->with('faculty', $faculty)
            ->with('institute', $instituteIndustry)
            // ->with('days', $days)
            ->with('financialYear', $financialYear)
            ->with('workOrderNumber', $workOrderNumber)
            ->with('file_no', $request->file_no)
            ->render();
        /// check work order log
        $loadLastLog = $workorder->workorderlog->where('final_submit', 0)->pluck('work_order_id')->last();
        $data = [
            'work_order_id' => $workorder->id,
            'editor' => $editor,
            'trainingdetails' => $instituteIndustry->name,
            'workOrder' => $loadLastLog
        ];
        return response()->json($data);
    }


     public function getWorkOrderDeatils(WorkOrder $workorder)
    {

        $instituteIndustry = $workorder->instituteindustry;
        $sectionOfficer = DB::table('digital_user_details')
            ->join('users', 'users.emp_code', 'digital_user_details.empcode')
            ->select('digital_user_details.empcode', 'digital_user_details.fullname', 'digital_user_details.fullname_hindi', 'digital_user_details.designation', 'digital_user_details.designation_hindi', 'digital_user_details.stdcode', 'digital_user_details.contactno')
            ->where('users.id', $workorder->signing_authority_id)
            ->first();

        /// Master mail
        $masterMailAll = TrainingOfficeOrderMasterMail::where('status', 1)->get();
        $mastetMailEmpcode = $masterMailAll->whereNotNull('emp_code')->pluck('emp_code');
        $mastetOnlyMail = $masterMailAll->whereNull('emp_code')->pluck('email');
        $masterMails = User::whereIn('emp_code', $mastetMailEmpcode)->where('active', 1)->pluck('email');
        $msterAllmails = $masterMails->merge($mastetOnlyMail);
        $fileName = route('admin.workorderdocument.document', ['document' => $workorder->workOrderDocument->id]);
        $cc = array();
        foreach ($msterAllmails as $allmail => $mail) {
            $cc[] = $mail;
        }
        // dd($instituteIndustry);
        $data = array(
            'to' => $instituteIndustry->email,
            'cc' => $cc,
            'institute_details' => $instituteIndustry->name . '(' . $instituteIndustry->address . ')',
            'workorder_document_name' => $workorder->workOrderDocument->file_name,
        );
        $data['editor'] = view('backend.workorder.email.workOrderEmailTemplate', compact('sectionOfficer'))->render();
        $data['subject'] = $instituteIndustry->name . '(' . $instituteIndustry->address . ')' . " में आवासीय प्रशिक्षण के लिए कार्य आदेश /Work Order for the Residential Training at " . $instituteIndustry->name . '(' . $instituteIndustry->address . ')';
        $data['attchedWorkOrder'] = '<a href="' . $fileName . '" download="Work Order:' . $instituteIndustry->name . '(' . $instituteIndustry->address . ')' . '.pdf">Work Order: ' . $instituteIndustry->name . '(' . $instituteIndustry->address . ')' . '.pdf</a>';
        $data['work_order_id'] = $workorder->id;
        return response()->json($data);
    }


    public function workOrderMailSend(WorkOrderMailRequest $request)
    {
        $recipient = array_filter(explode(';', $request->email));
        $cc = array_filter(explode(';', $request->cc));

        // Validate each email in 'to' and 'cc'
        $invalidEmails = collect(array_merge($recipient, $cc))
            ->filter(function ($email) {
                return !filter_var(trim($email), FILTER_VALIDATE_EMAIL);
            });

        if ($invalidEmails->isNotEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid email address(es): ' . $invalidEmails->implode(', ')
            ], 422);
        }
        $workOrder = WorkOrder::findOrFail($request->work_order_id);
        $filePath = Storage::disk('custom_storage')->path('work_order_file/' . $workOrder->workOrderDocument->year . '/');
        $attachedFile = $workOrder->workOrderDocument->file_name;
        $attachedFileName = $workOrder->instituteindustry->name . '.pdf';

        Mail::to($recipient)
            ->cc($cc)
            ->queue(new OfficeOrderEmail(
                $request->subject,
                $request->editor_details,
                $attachedFile,
                $attachedFileName,
                $filePath
            ));
        $workOrder->update(['mail' => 1]);
        return response()->json([
            'status' => true,
            'message' => 'Mails are being sent in batches!'
        ]);
    }
}
