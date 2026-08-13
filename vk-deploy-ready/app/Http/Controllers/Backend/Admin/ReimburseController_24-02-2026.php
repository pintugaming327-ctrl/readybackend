<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendMailInternalExternalJob;
use App\Mail\MultipleAttachedEmail;
use App\Mail\OfficeOrderEmail;
use App\Models\CourseraUpgrad;
use App\Models\FinancialYear;
use App\Models\Reimbursement;
use App\Models\TrainingOfficeOrderMasterMail;
use App\Services\PdfService;
use App\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class ReimburseController extends Controller
{
    public function createReimbursement()
    {
        $user = auth()->user();
        $currentFY = FinancialYear::where('is_current', 1)->first();
        if (!$currentFY) {
            return back()->with('error', 'No active Financial Year found.');
        }
        // Check if already exists for this FY
        $reimbursement = Reimbursement::where('user_emp_code', $user->emp_code)
            ->where('financial_year_id', $currentFY->id)
            ->first();
        // If NOT exists → create automatically
        if (!$reimbursement) {
            $reimbursement = Reimbursement::create([
                'user_emp_code'       => $user->emp_code,
                'financial_year_id'   => $currentFY->id,
                'total_course_fees'   => 0,
                'final_submit'        => 0,
            ]);
        }
        $alldomain = CourseraUpgrad::distinct()
            ->orderBy('theme')
            ->pluck('theme')
            ->toArray();
        return view('backend.reimburse.create', compact('alldomain', 'reimbursement', 'currentFY'));
    }
    public function getCourses(Request $request)
    {
        $domains = $request->domain_ids;
        if (!$domains || count($domains) == 0) {
            return response()->json([]);
        }
        $courses = CourseraUpgrad::whereIn('theme', $domains)
            ->select('id', 'course_name', 'course_fee', 'platform')
            ->orderBy('course_name')
            ->where('status',1)
            ->get();
        return response()->json($courses);
    }
    public function store(Request $request)
    {
        $request->validate([
            'reimbursement_id' => 'required|exists:reimbursements,id',
            'course_ids'       => 'required|array|max:10',  // max 10 courses
            'course_ids.*'     => 'exists:coursera_upgrad,id',
        ]);
        $reimbursement = Reimbursement::find($request->reimbursement_id);
        // Fetch selected courses
        $courses = CourseraupGrad::whereIn('id', $request->course_ids)->get();
        // Calculate total fee
        $totalFee = $courses->sum('course_fee');
        // Check ₹ 50,000 rule
        if ($totalFee > 50000) {
            return back()->with('error', 'Maximum allowed total course fee is ₹50,000.');
        }
        $reimbursement->reimbursementCourse()->sync($request->course_ids);
        // Update total fees
        $reimbursement->update([
            'total_course_fees' => $totalFee,
            'approved_status' => 0,
            'final_submit' => 1
        ]);
        return redirect()->back()->with('success', 'Courses added successfully!');
    }
    public function getAll()
    {
        $currentFY = FinancialYear::where('is_current', 1)->first();
        $reimbursement = Reimbursement::where('financial_year_id', $currentFY->id)
            ->get();
        return view('backend.reimburse.all');
    }
    public function pendingData()
    {
        $data = Reimbursement::with('user', 'user.userDigital', 'reimbursementCourse')
            ->whereHas('reimbursementCourse')
            ->where('final_submit', 1)
            ->where('approved_status', 0)
            ->orderByDesc('total_course_fees')
            ->get();

        // $data = Reimbursement::with([
        //     'user',
        //     'user.userDigital',
        //     'reimbursementCourse'
        // ])
        //     ->join('digital_user_details', 'digital_user_details.empcode', '=', 'reimbursements.user_emp_code')
        //     ->whereHas('reimbursementCourse')
        //     ->where('reimbursements.approved_status', 0)
        //     ->where('reimbursements.final_submit', 1)
        //     ->orderByDesc('digital_user_details.designation')
        //     ->select('reimbursements.*') // IMPORTANT
        //     ->get();
           // ✅ Grand Total calculation
        $grandTotal = $data->sum(function ($row) {
            return $row->reimbursementCourse->sum('course_fee');
        });
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('select', function ($row) {
                return '<input type="checkbox" class="selectRow" value="' . $row->id . '">';
            })
             ->addColumn('emp_code', function ($row) {
                return $row->user->userDigital->empcode;
            })
            ->addColumn('employee', function ($row) {
                //  return $row->user->userDigital->fullname;
                return view(
                    'backend.reimburse.partials.employeeDetails',
                    [
                        'user' => $row->user,
                        'userDigital' => $row->user->userDigital
                    ]
                )->render();
            })
            ->addColumn('designation', function ($row) {
                return $row->user->userDigital->designation;
            })
            ->addColumn('place_of_posting', function ($row) {
                return $row->user->userDigital->place_of_posting;
            })
            ->addColumn('courses', function ($row) {
                       return  view('backend.reimburse.partials.courseDetails', ['courses'=>$row->reimbursementCourse])->render();
            })
            ->addColumn('amount', function ($row) {
                return  number_format($row->total_course_fees, 2);
            })
            ->addColumn('actions', function ($row) {
                return  view('backend.reimburse.partials.actionButton', ['id' => $row->id])->render();
            })
            ->rawColumns(['select', 'employee', 'courses', 'actions'])
             ->with([
                // ✅ send grand total to DataTable response
                'grand_total' => '₹ ' . number_format($grandTotal, 2)
            ])
            ->make(true);
    }
    public function approvedData()
    {
        $data = Reimbursement::with('user', 'user.userDigital', 'reimbursementCourse')
            ->whereHas('reimbursementCourse')
            ->where('approved_status', 1)->get();
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('select', function ($row) {
                return '<input type="checkbox" class="selectRow" value="' . $row->id . '">';
            })
            ->addColumn('employee', function ($row) {
                return view(
                    'backend.reimburse.partials.employeeDetails',
                    [
                        'user' => $row->user,
                        'userDigital' => $row->user->userDigital  // << correct
                    ]
                )->render();
            })
            ->addColumn('course', function ($row) {
                return optional($row->reimbursementCourse)->course_name ?? 'N/A';
            })
            ->addColumn('amount', function ($row) {
                return '₹ ' . number_format($row->total_amount, 2);
            })
            ->addColumn('actions', function ($row) {
                // return '<a href="' . route('reimbursement.show', $row->id) . '" class="btn btn-sm btn-info">View</a>';
            })
            ->rawColumns(['select', 'employee', 'course', 'actions'])
            ->make(true);
    }
    public function getReimbursement($id)
    {
        $reimbursement = Reimbursement::with([
            'user',
            'user.userDigital',
            'reimbursementCourse'
        ])
            ->findOrFail($id);
        // Total fees from coursera_upgrad table
        $totalFees = $reimbursement->reimbursementCourse->sum(function ($item) {
            return $item->course_fee ?? 0;
        });
        // Max allowed amount
        $maxAllowed = 50000;
        // Remaining amount
        $remaining = $maxAllowed - $totalFees;
        // Status text
        $statusText = $reimbursement->approved_status == 1 ? 'Approved' : 'Pending';
        return response()->json([
            'course_count' => $reimbursement->reimbursementCourse->count(),
            'remaining' => $remaining,
            'user' => $reimbursement->user,
            'digital' => $reimbursement->user->userDigital,
            'reimbursement' => [
                'id' => $reimbursement->id,
                'status' => $statusText,
                'total_fees' => $totalFees,
                'max_allowed' => $maxAllowed,
                'remaining' => $remaining,
            ],
            'courses' => $reimbursement->reimbursementCourse->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->course_name ?? '',
                    'platform' => $item->platform ?? '',
                    'fee' => $item->course_fee ?? 0
                ];
            })
        ]);
    }
    public function getReibursementMailDetails(Reimbursement $reimbursement, PdfService $pdfService)
    {
        $data = array();
        ///get  html to pdf
        $reimbursementHtml = view(
            'backend.reimburse.partials.mailReimbursementDetailsTemplate',
            [
                'reimbursement' => $reimbursement,
                'user' => $reimbursement->user,
                'userDigital' => $reimbursement->user->userDigital  // << correct
            ]
        )->render();
        $reimbursementTemName = 'reimbursement_' . $reimbursement->user->emp_code . '_' . time() . '.pdf';
        $WorkOrderDoc = $pdfService->generatePdf($reimbursementHtml, 'reimbursement_temp', $reimbursementTemName);
        //    dd($WorkOrderDoc);
        //         $pdf = Pdf::loadHTML($reimbursementHtml);
        //         $pdf->setPaper('A4', 'landscape')->setOptions([
        //             'isHtml5ParserEnabled' => true,
        //             'isPhpEnabled' => true,
        //             'margin-top' => 10,
        //             'margin-bottom' => 10,
        //             'margin-left' => 10,
        //             'margin-right' => 10,
        //         ]);
        //         $pdf->render();
        //         $reimbursementTemName = 'reimbursement_temp_' . time() . '.pdf';
        //         // Replace spaces and dashes with underscores
        //         //$attendaceTemName = preg_replace('/[\s,\-]+/', '_', $attendaceTemName);
        //         // Ensure lowercase and safe format
        //         //$attendaceTemName = strtolower($attendaceTemName);
        //         $relativePath = 'reimbursement_temp/' . $reimbursementTemName;
        //         Storage::disk('custom_storage')->put($relativePath, $pdf->output());
        //         // Get absolute path if needed
        //         $reimbursementTempPath = Storage::disk('custom_storage')->path($relativePath);
        /// Master mail
        $masterMailAll = TrainingOfficeOrderMasterMail::where('status', 1)->get();
        $mastetMailEmpcode = $masterMailAll->whereNotNull('emp_code')->pluck('emp_code');
        $mastetOnlyMail = $masterMailAll->whereNull('emp_code')->pluck('email');
        $masterMails = User::whereIn('emp_code', $mastetMailEmpcode)->where('active', 1)->pluck('email');
        $msterAllmails = $masterMails->merge($mastetOnlyMail);
        $cc = array();
        $ex = array();
        // $cc[] = 'dg@nic.in';
        foreach ($msterAllmails as $allmail => $mail) {
            $cc[] = $mail;
        }
        $ccEmails = array_unique($cc);
        $data['to'] = $reimbursement->user->email;
        $data['cc'] = $ccEmails;
        $data['reimbursement'] = $reimbursement->id;
        $data['subject'] = 'Reimbursement Summery';
        $routeAttendacePath = route('admin.show.dir.file', ['dirname' => 'reimbursement_temp', 'filename' => $reimbursementTemName]);
        $data['attendanceFile'] = '<a href="' . $routeAttendacePath . '" download="' . 'Reimbursement_summery.pdf">' . 'Reimbursement_summery.pdf</a>';
        $data['reimbursementFileName'] = $reimbursementTemName;
        // $data['editor'] = view('backend.officeorder.email.internalExternalEmailTemplate', compact('trackcopy', 'sectionOfficer'))->render();
        return response()->json($data);
    }
    /**
     * Send  Reimbursement Summery mail
     */
    public function sendMailReimbursementSummery(Request $request)
    {
        $data = array();
        $data = ['status' => false, 'message' => 'Mail has not been sent due to some circumstances'];
        $reimbursement = Reimbursement::findOrFail($request->reimbursement_id);

         $reimbursement->update([
            'approved_status' => 1,
            'approved_by'     => auth()->user()->emp_code,
            'approved_date'   => Carbon::now(),
        ]);
        $attachedFile =
            $subject = $request->subject; //  subject
        $cc = array_filter(explode(";", $request->cc));  // cc
        $recipients = array_filter(explode(";", $request->email));  // to
        $content = "Hello";
        $attachedFileName = $reimbursement->user->emp_code . '_reimbursement_summery_' . $reimbursement->financialYear->name . '.pdf';
        $batchId = 'batch123';
        $attachedFiles = [];
        $fileAttendancePath = Storage::disk('custom_storage')->path('reimbursement_temp/');;
        $attachedFile = '';
        if (file_exists($fileAttendancePath)) {
            $attachedFile = $request->reimbursement_file_name;
            // $attachedFile=[
            //     'file' => $fileAttendancePath,
            //     'options' => [
            //         'as' => $attachedFileName,
            //         'mime' => 'application/pdf',
            //     ],
            // ];
        } else {
            \Log::error('Reimbursement sheet file not found: ' . $fileAttendancePath);
        }
        try {
            // Dispatch the job (queue the email and delete files after success)
            // SendMailInternalExternalJob::dispatch($recipients, $cc, $subject, $content, $attachedFiles, $fileAttendancePath);
            Mail::to($recipients)
                ->cc($cc)
                ->queue(new OfficeOrderEmail($subject, $content, $attachedFile, $attachedFileName, $fileAttendancePath));
            $data = ['status' => true, 'message' => 'Mails are being sent in batches!'];
        } catch (\Exception $e) {
            Log::error('Mail Sending Error: ' . $e->getMessage());
            $data['message'] = 'Error while sending mail: ' . $e->getMessage();
        }
        return response()->json($data);
    }



       public function courseWiseReport()
    {
        $financialYear = FinancialYear::whereHas('reimbursements')
            ->orderByDesc('start_date')
            ->get();
        return view('backend.reimburse.courseWiseReport', compact('financialYear'));
    }
     public function courseWiseReportData(FinancialYear $financialyear)
    {

        $data = CourseraUpgrad::withCount([
        'reimbursements as no_request' => function ($q) use ($financialyear) {
            $q->where('final_submit', 1)
              ->where('approved_status', 0)
              ->where('financial_year_id', $financialyear->id);
        }
    ])
    ->where('status',1)
    ->get();
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('course_name', fn($row) => $row->course_name)
            ->addColumn('course_domain', fn($row) => $row->theme)
            ->addColumn('course_plateform', fn($row) => $row->platform)
            ->addColumn('no_request', fn($row) => $row->no_request)
            ->make(true);
    }
}
