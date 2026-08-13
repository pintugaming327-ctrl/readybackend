<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendMailInternalExternalJob;
use App\Mail\MultipleAttachedEmail;
use App\Mail\OfficeOrderEmail;
use App\Models\Auth\UserDetails;
use App\Models\CourseraUpgrad;
use App\Models\DigitalUserDetails;
use App\Models\FinancialYear;
use App\Models\Reimbursement;
use App\Models\ReimbursementCourse;
use App\Models\States;
use App\Models\TrainingOfficeOrderMasterMail;
use App\Services\PdfService;
use App\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use NunoMaduro\Collision\Adapters\Phpunit\State;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use Response;
use App\Models\ReimbursementDocument;

class ReimburseController extends Controller
{
    //     public function createReimbursement()
    //     {
    //         $user = auth()->user();
    //         $currentFY = FinancialYear::where('is_current', 1)->first();
    //         if (!$currentFY) {
    //             return back()->with('error', 'No active Financial Year found.');
    //         }

    //         // Check if already exists for this FY
    //     //     $reimbursement = Reimbursement::with('courses')
    //     // ->where('user_emp_code', $user->emp_code)
    //     // ->where('financial_year_id', $currentFY->id)
    //     // ->firstOrFail();
    //      $reimbursement = Reimbursement::with('reimbursementCourses.documents')
    //      ->where('user_emp_code', $user->emp_code)
    //             ->where('financial_year_id', $currentFY->id)
    //             ->first();

    // $reimbursement->reimbursementCourse->each(function ($course) {

    //         dd($course);    
    // //$course->pivot->load('document');
    // });
    //         // $reimbursement = Reimbursement::with('reimbursementCourse.documents')->where('user_emp_code', $user->emp_code)
    //         //     ->where('financial_year_id', $currentFY->id)
    //         //     ->first();
    //         // If NOT exists → create automatically
    //         if (!$reimbursement) {
    //             $reimbursement = Reimbursement::create([
    //                 'user_emp_code'       => $user->emp_code,
    //                 'financial_year_id'   => $currentFY->id,
    //                 'total_course_fees'   => 0,
    //                 'final_submit'        => 0,
    //             ]);
    //         }
    //         $alldomain = CourseraUpgrad::distinct()
    //             ->orderBy('theme')
    //             ->pluck('theme')
    //             ->toArray();
    //         return view('backend.reimburse.create', compact('alldomain', 'reimbursement', 'currentFY'));
    //     }


    public function createReimbursement()
    {
        $user = auth()->user();

        // Get Current Financial Year
        $currentFY = FinancialYear::where('is_current', 1)->first();

        if (!$currentFY) {
            return back()->with('error', 'No active Financial Year found.');
        }

        // Get reimbursement with courses and documents
        $reimbursement = Reimbursement::with([
            'reimbursementCourses.documents'
        ])
            ->where('user_emp_code', $user->emp_code)
            ->where('financial_year_id', $currentFY->id)
            ->first();

        // If not exists → create new reimbursement
        if (!$reimbursement) {
            $reimbursement = Reimbursement::create([
                'user_emp_code'     => $user->emp_code,
                'financial_year_id' => $currentFY->id,
                'total_course_fees' => 0,
                'final_submit'      => 0,
            ]);

            // Reload empty relationship
            $reimbursement->load('reimbursementCourses.documents');
        }

        // Optional Debug (remove in production)
        // foreach ($reimbursement->reimbursementCourses as $course) {
        //     foreach ($course->documents as $document) {
        //         // dd($document);
        //     }
        // }

        // Get all domains
        $alldomain = CourseraUpgrad::distinct()
            ->orderBy('theme')
            ->pluck('theme')
            ->toArray();

        return view('backend.reimburse.create', compact(
            'alldomain',
            'reimbursement',
            'currentFY'
        ));
    }


    public function gellAllOnlineRequests()
    {
        $financialYear = FinancialYear::whereHas('reimbursements')
            ->orderByDesc('start_date')
            ->get();
        return view('backend.reimburse.allOnlineRequets', compact('financialYear
        '));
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
            ->where('status', 1)
            ->get();
        return response()->json($courses);
    }
    public function store(Request $request)
    {
        // $request->validate([
        //     'reimbursement_id' => 'required|exists:reimbursements,id',
        //     'course_ids'       => 'required|array|max:10',  // max 10 courses
        //     'course_ids.*'     => 'exists:coursera_upgrad,id',
        // ]);
        $request->validate([
            'reimbursement_id' => 'required|exists:reimbursements,id',
            'domain_ids'       => 'required|array|min:1',
            'domain_ids.*'     => 'required|string',
            'course_ids'       => 'required|array|min:1|max:10',
            'course_ids.*'     => 'required|integer',
            'total_fees'       => 'required|numeric|max:50000',
        ], [
            'domain_ids.required' => 'Please select at least one domain.',
            'course_ids.required' => 'Please select at least one course.',
            'course_ids.max'      => 'You can select maximum 10 courses.',
            'total_fees.max'      => 'Total fee cannot exceed ₹50,000.',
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
        // $data = Reimbursement::with('user', 'user.userDigital', 'reimbursementCourse')
        //     ->whereHas('reimbursementCourse')
        //     ->where('approved_status', 0)
        //     ->where('final_submit', 1)
        //     // ->orderByDesc('total_course_fees')
        //             ->orderByDesc(
        //         DigitalUserDetails::select('designation')
        //             ->whereColumn('digital_user_details.empcode', 'reimbursements.user_emp_code')
        //             ->limit(1)
        //     )
        //     ->get();
        $data = Reimbursement::with([
            'user',
            'user.userDigital',
            'reimbursementCourse'
        ])
            ->join('digital_user_details', 'digital_user_details.empcode', '=', 'reimbursements.user_emp_code')
            ->whereHas('reimbursementCourse')
            ->where('reimbursements.approved_status', 0)
            ->where('reimbursements.final_submit', 1)
            ->orderByDesc('digital_user_details.designation')
            ->select('reimbursements.*') // IMPORTANT
            ->get();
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
                return $row->user->userDigital->fullname;
                // return view(
                //     'backend.reimburse.partials.employeeDetails',
                //     [
                //         'user' => $row->user,
                //         'userDigital' => $row->user->userDigital  // << correct
                //     ]
                // )->render();
            })
            ->addColumn('designation', function ($row) {
                return $row->user->userDigital->designation;
            })
            ->addColumn('place_of_posting', function ($row) {
                return $row->user->userDigital->place_of_posting;
            })
            ->addColumn('courses', function ($row) {
                return  view('backend.reimburse.partials.courseDetails', ['courses' => $row->reimbursementCourse])->render();
            })
            ->addColumn('amount', function ($row) {
                return number_format($row->total_course_fees, 2);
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
    // Online Course Report
    public function OnlineCourseReport()
    {
        $financialYear = FinancialYear::whereHas('reimbursements')
            ->orderByDesc('start_date')
            ->get();
        $states = States::where('status', 1)->get();
        return view('backend.reimburse.OnlineCourseReport', compact('financialYear', 'states'));
    }
    public function onlineCourseReportData(Request $request)
    {
        $query = Reimbursement::query();
        // Financial Year filter
        if ($request->filled('financial_year')) {
            $query->whereIn('financial_year_id', $request->financial_year);
        }
        // State filter (DEFAULT = ALL)
        if ($request->filled('state')) {
            $query->whereIn('state', $request->state);
        }
        $data = Reimbursement::with('user', 'user.userDigital', 'reimbursementCourse')
            ->whereHas('reimbursementCourse')
            ->where('financial_year_id', $request->financial_year)
            ->where('approved_status', 0)
            ->where('final_submit', 1)
            ->orderByDesc('total_course_fees')
            //         ->orderByDesc(
            //     DigitalUserDetails::select('designation')
            //         ->whereColumn('digital_user_details.empcode', 'reimbursements.user_emp_code')
            //         ->limit(1)
            // )
            ->get();
        // ✅ Grand Total calculation
        $grandTotal = $data->sum(function ($row) {
            return $row->reimbursementCourse->sum('course_fee');
        });
        return DataTables::of($query)
            ->addIndexColumn()
            ->make(true);
    }
    //  course Wise Report 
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
            ->where('status', 1)
            ->get();
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('course_name', fn($row) => $row->course_name)
            ->addColumn('course_domain', fn($row) => $row->theme)
            ->addColumn('course_plateform', fn($row) => $row->platform)
            ->addColumn('no_request', fn($row) => $row->no_request)
            ->make(true);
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
    public function storeDocuments(Request $request, ReimbursementCourse $reimburseCourse)
    {
        $user = Auth::user();

        if ($reimburseCourse->reimbursement->user_emp_code !== auth()->user()->emp_code) {
            abort(403, 'Unauthorized action.');
        }

        if (
            ReimbursementDocument::where('reimbursement_id', $reimburseCourse->reimbursement_id)
            ->where('reimbursement_course_id', $reimburseCourse->id)
            ->exists()
        ) {
            return back()->withErrors('Documents already uploaded for this course.');
        }
        $request->validate([
            'bill_no'     => 'required|string|max:50',
            'bill_date'   => 'required|date',
            'fee_receipt'        => 'required|file|mimes:pdf|max:307200',
            'course_certificate' => 'nullable|file|mimes:pdf|max:307200',
            'fees_paid'           => 'required|numeric|min:0|max:50000',
        ]);
        DB::transaction(function () use ($request, $reimburseCourse, $user) {
            $lockedCourse = ReimbursementCourse::where('id', $reimburseCourse->id)
                ->lockForUpdate()
                ->first();

            $currentYear = Carbon::now()->format('Y');
            $empCode     = $user->emp_code;
            $receiptPath     = "reimbursements/{$currentYear}/{$empCode}/cfr";
            $certificatePath = "reimbursements/{$currentYear}/{$empCode}/cc";
            // Create directory (no need to check exists, makeDirectory handles it)
            Storage::disk('custom_storage')->makeDirectory($receiptPath);
            Storage::disk('custom_storage')->makeDirectory($certificatePath);

            $receiptFile     = null;
            $certificateFile = null;

            // Upload Receipt
            if ($request->hasFile('fee_receipt')) {

                $receiptName = $empCode . '_' . $lockedCourse->id . '_' . time() . '.pdf';

                $receiptFile = $request->file('fee_receipt')
                    ->storeAs($receiptPath, $receiptName, 'custom_storage');
            }

            // Upload Certificate
            if ($request->hasFile('course_certificate')) {

                $certificateName = $empCode . '_' . $lockedCourse->id . '_' . time() . '.pdf';

                $certificateFile = $request->file('course_certificate')
                    ->storeAs($certificatePath, $certificateName, 'custom_storage');
            }
            ReimbursementDocument::create([
                'reimbursement_id'   => $lockedCourse->reimbursement_id,
                'reimbursement_course_id'   => $lockedCourse->id,
                'course_id'          => $lockedCourse->id,
                'fee_paid'           => $request->fees_paid,
                'receipt_file'       => $receiptName,
                'certificate_file'   => $certificateName,
                'documents_uploaded' => true,
                'bill_no'         => $request->bill_no,
                'bill_date'         => $request->bill_date,
                'created_by'         => $user->id,
            ]);
        });
        return back()->with('success', 'Documents uploaded successfully.');
    }
    public function updateVcc(Request $request, Reimbursement $reimbursement)
    {
        // 🔐 Authorization check
        if ($reimbursement->user_emp_code !== auth()->user()->emp_code) {
            abort(403, 'Unauthorized action.');
        }
        $request->validate([
            'vc_code' => 'required|string|max:100',
        ]);
        $reimbursement->vc_code = $request->vc_code;
        $reimbursement->save();
        return back()->with('success', 'VC Code updated successfully.');
    }

    public function acknowledgementUpdate(Request $request, $id)
    {
        $reimbursement = Reimbursement::findOrFail($id);

        $user = auth()->user();

        $reimbursement->upload_acknowledgement =
            $request->has('upload_acknowledgement') ? 1 : 0;

        if ($request->hasFile('acknowledgement_file')) {

            $currentYear = Carbon::now()->format('Y');
            $empCode     = $user->emp_code;

            $uploadPath = "reimbursements/{$currentYear}/{$empCode}/acknowledgement";

            Storage::disk('custom_storage')->makeDirectory($uploadPath);

            $fullPath = "reimbursements/{$currentYear}/{$empCode}/acknowledgement/" . $reimbursement->acknowledgement_file;

            if (!empty($reimbursement->acknowledgement_file) && Storage::disk('custom_storage')->exists($fullPath)) {
                Storage::disk('custom_storage')->delete($fullPath);
            }


            $file = $request->file('acknowledgement_file');
            $fileName = 'acknowledgement_' . time() . '.' .
                $file->getClientOriginalExtension();

            $path = $file->storeAs($uploadPath, $fileName, 'custom_storage');
            $reimbursement->acknowledgement_file = $fileName;


        }

        $reimbursement->save();

        return response()->json([
            'status' => true
        ]);
    }

     public function updateDocuments(Request $request, ReimbursementCourse $reimburseCourse)
    {
       
        $user = Auth::user();

       

        // 📄 Check Existing Document
        $document = ReimbursementDocument::where('reimbursement_id', $reimburseCourse->reimbursement_id)
            ->where('reimbursement_course_id', $reimburseCourse->id)
            ->first();

        if (!$document) {
            return back()->withErrors('No existing document found to update.');
        }

        // ✅ Validation (nullable because it's update)
        $request->validate([
            'bill_no'            => 'nullable|string|max:50',
            'bill_date'          => 'nullable|date',
            'fee_receipt'        => 'nullable|file|mimes:pdf|max:307200',
            'course_certificate' => 'nullable|file|mimes:pdf|max:307200',
            'fees_paid'          => 'nullable|numeric|min:0|max:50000',
        ]);

        DB::transaction(function () use ($request, $reimburseCourse, $user, $document) {

            $lockedCourse = ReimbursementCourse::where('id', $reimburseCourse->id)
                ->lockForUpdate()
                ->first();

            $currentYear = Carbon::now()->format('Y');
            $empCode     = $user->emp_code;

            $receiptPath     = "reimbursements/{$currentYear}/{$empCode}/cfr";
            $certificatePath = "reimbursements/{$currentYear}/{$empCode}/cc";

            Storage::disk('custom_storage')->makeDirectory($receiptPath);
            Storage::disk('custom_storage')->makeDirectory($certificatePath);

            // -------------------------
            // Update Receipt File
            // -------------------------
            if ($request->hasFile('fee_receipt')) {

                // Delete old file
                if (!empty($document->receipt_file)) {
                    Storage::disk('custom_storage')
                        ->delete($receiptPath . '/' . $document->receipt_file);
                }

                $receiptName = $empCode . '_' . $lockedCourse->id . '_' . time() . '.pdf';

                $request->file('fee_receipt')
                    ->storeAs($receiptPath, $receiptName, 'custom_storage');

                $document->receipt_file = $receiptName;
            }

            // -------------------------
            // Update Certificate File
            // -------------------------
            if ($request->hasFile('course_certificate')) {

                if (!empty($document->certificate_file)) {
                    Storage::disk('custom_storage')
                        ->delete($certificatePath . '/' . $document->certificate_file);
                }

                $certificateName = $empCode . '_' . $lockedCourse->id . '_' . time() . '.pdf';

                $request->file('course_certificate')
                    ->storeAs($certificatePath, $certificateName, 'custom_storage');

                $document->certificate_file = $certificateName;
            }

            // -------------------------
            // Update Other Fields
            // -------------------------
            if ($request->filled('bill_no')) {
                $document->bill_no = $request->bill_no;
            }

            if ($request->filled('bill_date')) {
                $document->bill_date = $request->bill_date;
            }

            if ($request->filled('fees_paid')) {
                $document->fee_paid = $request->fees_paid;
            }

            $document->updated_by = $user->id;
            $document->save();
        });

        return back()->with('success', 'Documents updated successfully.');
    }

     public function courseApprovedReport()
    {
         $financialYear = FinancialYear::whereHas('reimbursements')
            ->orderByDesc('start_date')
            ->get();
        
        return view('backend.reimburse.courseApprovedReport',compact('financialYear'));
    }

    public function courseApprovedReportData(FinancialYear $financialyear){
           

    $data = Reimbursement::join(
        'digital_user_details',
        'digital_user_details.empcode',
        '=',
        'reimbursements.user_emp_code'
    )
    ->select(
        'reimbursements.id',
        'reimbursements.user_emp_code',
        'reimbursements.upload_acknowledgement',
        'digital_user_details.emp_title',
        'digital_user_details.fullname',
        'digital_user_details.email',
        'digital_user_details.empcode',
        'digital_user_details.designation',
        'digital_user_details.state',
        'digital_user_details.mobile',
        'reimbursements.vc_code',
        'reimbursements.acknowledgement_file'
    )
    ->where('reimbursements.upload_acknowledgement', 1)
    ->where('reimbursements.financial_year_id', $financialyear->id)
    ->whereNotIn('reimbursements.id', function ($query) {
        $query->select('reimbursement_id')
            ->from('reimbursement_documents')
            ->groupBy('reimbursement_id')
            ->havingRaw('COUNT(*) = SUM(certificate_approved_status)');
    })
    ->orderBy('reimbursements.updated_at', 'ASC')
    ->get();
           

        return DataTables::of($data)
            ->addIndexColumn()
           
            ->addColumn('empcode', function ($data) {
                return $data->empcode;
           
            })
            ->addColumn('designation', function ($data) {
                return $data->designation;
           
            })
             ->addColumn('email', function ($data) {
                return $data->email;
           
            })
            ->addColumn('mobile', function ($data) {
                return $data->mobile;
           
            })
             ->addColumn('state', function ($data) {
                return $data->state;
           
            })
            ->addColumn('fullname', function ($data) {
                return $data->emp_title.' '.$data->fullname;
           
            })
            ->addColumn('vc_code', function ($data) {
                return $data->vc_code;
           
            })
            ->addColumn('acknowledgement_file', function ($data) {

             $acknowledgement_file = '<a href="' . route('admin.acknowledgement-view', ['acknowledgement_id' => base64_encode($data->id) ?? '#']) . '" 
            style="font-size: 25px" target="_blank" 
            data-toggle="tooltip" data-placement="top" title="View Document">
            <img src="' . url('/assets/img/PDF_file_icon.svg.webp') . '" style="width: 20px">
            </a>';

                return $acknowledgement_file;
           
            })
            ->addColumn('actions', function ($data) {
                return '<a href="' . route('admin.reimbursement.reimbursementcourseapproved', $data->id) . '" class="btn btn-sm btn-info">View</a>';
            })
            ->rawColumns(['actions','acknowledgement_file'])
            ->make(true);
    }

    public function reimbursementcourseapprovedData($id){
       
  $allcoursera = DB::table('reimbursement_documents')->join('reimbursement_course','reimbursement_course.id','reimbursement_documents.course_id')
  ->join('coursera_upgrad','coursera_upgrad.id','reimbursement_course.coursera_upgrad_id')
  ->select('coursera_upgrad.course_name','reimbursement_documents.fee_paid','reimbursement_documents.receipt_file','reimbursement_documents.certificate_file',
  'reimbursement_documents.id','reimbursement_documents.certificate_approved_status','coursera_upgrad.course_fee')
    ->where('reimbursement_documents.reimbursement_id',$id)->get();

    $empdata = Reimbursement::join('digital_user_details','digital_user_details.empcode','=','reimbursements.user_emp_code')
       ->select('digital_user_details.emp_title',
       'digital_user_details.fullname','digital_user_details.empcode','digital_user_details.designation','digital_user_details.state')
            ->where('reimbursements.id', $id)->first();
   
            
    return view('backend.reimburse.emp_courseapproved',compact('allcoursera','empdata'));
    }

    public function viewacknowledgementDocument($acknowledgement_id)
    {
        $id = base64_decode($acknowledgement_id);
      $alldata = DB::table('reimbursements')->where('id',$id)->first();
        $acknowledgementDocpdf = date('Y', strtotime($alldata->updated_at)) . '/' .
                         $alldata->user_emp_code . '/acknowledgement/' .
                         $alldata->acknowledgement_file;
       
        $filePath = storage_path("reimbursements/" . $acknowledgementDocpdf);
        
        if (file_exists($filePath)) {
            return Response::file($filePath);
        }
        abort(404);
    }


    public function viewreceiptfileDocument($receiptfile_id)
{
    $id = base64_decode($receiptfile_id);
    $alldata = DB::table('reimbursement_documents')->join('reimbursements','reimbursements.id','reimbursement_documents.reimbursement_id')
    ->select('reimbursement_documents.receipt_file','reimbursements.user_emp_code','reimbursement_documents.updated_at')->where('reimbursement_documents.id',$id)->first();
    $receipt_filepdf = date('Y', strtotime($alldata->updated_at)) . '/' .
                        $alldata->user_emp_code . '/cfr/' .
                        $alldata->receipt_file;
   
    $filePath = storage_path("reimbursements/" . $receipt_filepdf);
   
    if (file_exists($filePath)) {
        return Response::file($filePath);
    }
    abort(404);
}

    public function viewcertificatefileDocument($certificatefile_id)
    {
        $id = base64_decode($certificatefile_id);
      $alldata = DB::table('reimbursement_documents')->join('reimbursements','reimbursements.id','reimbursement_documents.reimbursement_id')
      ->select('reimbursement_documents.certificate_file','reimbursements.user_emp_code','reimbursement_documents.updated_at')->where('reimbursement_documents.id',$id)->first();
        $certificate_filepdf = date('Y', strtotime($alldata->updated_at)) . '/' .
                         $alldata->user_emp_code . '/cc/' .
                         $alldata->certificate_file;
       
        $filePath = storage_path("reimbursements/" . $certificate_filepdf);
       
        if (file_exists($filePath)) {
            return Response::file($filePath);
        }
        abort(404);
    }

    public function reimburse_reject($id)
    {
        $id = base64_decode($id);
        $certificate_approved_status = 0;
        $datas = ReimbursementDocument::findOrFail($id);
        $datas->certificate_approved_status = $certificate_approved_status;
         $datas->certificate_approved_by = auth()->user()->id;
        $datas->update();
        return redirect()->back()->withFlashSuccess(trans('alerts.backend.general.updated'));
    }

    public function reimburse_approve($id)
    {
        $id = base64_decode($id);
        $certificate_approved_status = 1;
        $datas = ReimbursementDocument::findOrFail($id);
        $datas->certificate_approved_status = $certificate_approved_status;
        $datas->certificate_approved_by = auth()->user()->id;
        $datas->update();
        return redirect()->back()->withFlashSuccess(trans('alerts.backend.general.updated'));
    }

     public function reimbursementApprovedRequests(){

             $financialYear = FinancialYear::whereHas('reimbursements')
            ->orderByDesc('start_date')
            ->get();
        
        return view('backend.reimburse.reimbursementApprovedRequests',compact('financialYear'));

    }

    public function getreimbursementApprovedRequestsdata(FinancialYear $financialyear){

     $data = Reimbursement::join(
        'digital_user_details',
        'digital_user_details.empcode',
        '=',
        'reimbursements.user_emp_code'
    )
    ->select(
        'reimbursements.id',
        'reimbursements.user_emp_code',
        'reimbursements.upload_acknowledgement',
        'digital_user_details.emp_title',
        'digital_user_details.fullname',
        'digital_user_details.email',
        'digital_user_details.empcode',
        'digital_user_details.designation',
        'digital_user_details.state',
        'digital_user_details.mobile'
        
    )
    ->where('reimbursements.upload_acknowledgement', 1)
    ->where('reimbursements.financial_year_id', $financialyear->id)    
    ->orderBy('digital_user_details.empcode', 'ASC')
	->whereIn('reimbursements.id', function ($query) {
        $query->select('reimbursement_id')
            ->from('reimbursement_documents')
            ->groupBy('reimbursement_id')
            ->havingRaw('COUNT(*) = SUM(certificate_approved_status)');
    })
    ->get(); 
    //     $data = Reimbursement::join(
    //     'digital_user_details',
    //     'digital_user_details.empcode',
    //     '=',
    //     'reimbursements.user_emp_code'
    // )
    // ->select(
    //     'reimbursements.id',
    //     'reimbursements.user_emp_code',
    //     'reimbursements.upload_acknowledgement',
    //     'digital_user_details.emp_title',
    //     'digital_user_details.fullname',
    //     'digital_user_details.email',
    //     'digital_user_details.empcode',
    //     'digital_user_details.designation',
    //     'digital_user_details.state',
    //     'digital_user_details.mobile'
        
    // )
    // ->where('reimbursements.upload_acknowledgement', 1)
    // ->where('reimbursements.financial_year_id', $financialyear->id)    
    // ->orderBy('digital_user_details.empcode', 'ASC')
    // ->get();           


        return DataTables::of($data)
            ->addIndexColumn()
           
            ->addColumn('empcode', function ($data) {
                return $data->empcode;
           
            })
            ->addColumn('designation', function ($data) {
                return $data->designation;
           
            })
             ->addColumn('email', function ($data) {
                return $data->email;
           
            })
            ->addColumn('mobile', function ($data) {
                return $data->mobile;
           
            })
             ->addColumn('state', function ($data) {
                return $data->state;
           
            })
            ->addColumn('fullname', function ($data) {
                return $data->emp_title.' '.$data->fullname;
           
            })
            //  ->addColumn('total_courses', function ($data) {
            //         $reimbursement_course = DB::table('reimbursement_course')->where('reimbursement_id',$data->id)->count();
            //     return $reimbursement_course;
           
            // })
            
            ->addColumn('total_approved_courses', function ($data) {
                $reimbursement_documents = DB::table('reimbursement_documents')->where('reimbursement_id',$data->id)->where('certificate_approved_status',1)->count();
                return $reimbursement_documents;
           
            })
             ->addColumn('total_approved_amount', function ($data) {
            $reimbursement_paid = DB::table('reimbursement_documents')->where('reimbursement_id', $data->id)->where('certificate_approved_status',1)->sum('fee_paid');
                return '₹ '. $reimbursement_paid ?? 0;
           
            })
            ->addColumn('actions', function ($data) {
                return '';
            })
            ->rawColumns(['actions','acknowledgement_file'])
            ->make(true);
    }




}

