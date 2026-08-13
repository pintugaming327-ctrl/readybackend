<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\CheckcontentController;
use App\Exceptions\GeneralException;
use App\Http\Controllers\Traits\FileUploadTrait;
use App\Http\Requests\Admin\StoreOfficeorderRequest;
use App\Http\Requests\Admin\UpdateFacultyRequest;
use App\Models\Designations;
use App\Models\Ministry;
use App\Models\OfficeOrder;
use App\Models\InstituteIndustry;
use App\Models\OfficeOrderUpload;
use App\Models\CorrigendumUpload;
use App\Models\Crttraining;
use App\Models\OfficeOrderDocument;
use App\Models\OfficeOrderLog;
use App\Mail\MailReportingOfficer;
use App\Models\Corrigendum;
use App\Models\CorrigendumLog;
use App\Jobs\SendMailInternalExternalJob;
use App\Models\Venue;
use App\Mail\OfficeOrderEmail;
use App\Models\TrainingEstimate;
use DB;
use PDF;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\OfficeOrder\CorrigendumStoreRequest;
use App\Http\Requests\Backend\OfficeOrder\UploadOfficeOrderRequest;
use App\Http\Requests\Backend\OfficeOrder\OfficeOrderRequest;
use App\Http\Requests\Backend\OfficeOrder\UploadCorrigendumRequest;
use App\Http\Requests\Backend\OfficeOrder\SaveWithdrawnUserRequest;
use App\Http\Requests\Backend\OfficeOrder\SendMailExternalCoordinatorRequest;
use App\Models\Auth\User;
use App\Models\Auth\UserDetails;
use App\Models\Coordinator;
use App\Models\CorrigendumUser;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use App\Models\Departments;
use App\Models\Logistics;
use App\Models\BudgetHead;
use App\Models\Sign;
use App\Models\States;
use App\Models\Tabtrainingstatus;
use App\Models\TabTrainingStatusHistory;
use App\Models\DigitalUserDetails;
use App\Models\EmpUserFunction;
use App\Models\Faculty;
use App\Models\Locations;
use App\Models\MasterTrainingWithdrawMode;
use App\Models\MasterTrainingWithdrawReason;
use App\Models\MasterTrainingWithdrawType;
use App\Models\OfficeOrderUser;
use App\Models\Track;
use App\Models\TrainingCopy;
use App\Models\TrainingOfficeOrderMasterMail;
use App\Models\UserTrack;
use App\Models\Year;
use App\Models\FinancialYear;
use App\Services\PDFMergerService;
use App\Services\ESignService;
use App\Services\PdfEsignService;
use App\Services\PdfService;
use App\Services\UserLoginService;
use App\Mail\MultipleAttachedEmail;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Carbon\Carbon;
use Auth;
use Crypt;
use Encryption;
use Illuminate\Support\Facades\Redirect;
use Response;
use Users;
use Mail;
use Storage;

class OfficeorderController extends Controller
{


    public function __construct(ESignService $esignService)
    {
        $this->esignService = $esignService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         $financialYear = FinancialYear::orderBy('start_date', 'DESC')->get();
         $adminData = DB::table('user_tracks')->where('user_id', auth()->user()->id)->get();
        $authorizedTracks = $adminData->pluck('track_id');
        $tracks = Track::whereIn('id', $authorizedTracks)->where('status', 1)->get();
        // $tracks = Track::where('status', 1)->get();
        return view('backend.officeorder.all', compact('financialYear', 'tracks'));
    }


    public function getDocument(OfficeOrderUpload $document)
    {
        $states = [$document->training->state->id];
        $tracks = [$document->training->track->id];
        // $this->authorize('user-is-particular-state-track-admin', [$states, $tracks]);
        $this->authorize('is-user-can-update', [$document->training]);
        // $filePath = storage_path("office_order_file/" . $document->file_name);
        $filePath = storage_path("office_order_file/" . $document->year . '/' . $document->file_name);
        if (file_exists($filePath)) {
            return Response::file($filePath);
        }
        abort(404);
    }
    public function getCorrigendumDocument(CorrigendumUpload $corrigendumDoc)
    {
        $states = [$corrigendumDoc->corrigendum->training->state->id];
        $tracks = [$corrigendumDoc->corrigendum->training->track->id];
        //$this->authorize('user-is-particular-state-track-admin', [$states, $tracks]);
        $this->authorize('is-user-can-update', [$corrigendumDoc->corrigendum->training]);

        // $filePath = storage_path("corrigendum_file/" . $corrigendumDoc->file_name);
        $filePath = storage_path("corrigendum_file/" . $corrigendumDoc->year . '/' . $corrigendumDoc->file_name);
        if (file_exists($filePath)) {
            return Response::file($filePath);
        }
        abort(404);
    }

    public function getDoc($year, $file_name)
    {
        $filePath = storage_path("corrigendum_file/" . $year . '/' . $file_name);
        //  dd($filePath);
        // $filePath=$file_name;
        if (file_exists($filePath)) {
            return Response::file($filePath);
        }
        abort(400);
    }

    public function getDocByFolder($dirname, $filename)
    {
        $path = $dirname . '/' . $filename;

        if (!Storage::disk('custom_storage')->exists($path)) {
            abort(404);
        }
        return response()->file(Storage::disk('custom_storage')->path($path));
    }

    // public function getDoc($file_name)
    // {
    //     $filePath = storage_path("corrigendum_file/" . $file_name);
    //     if (file_exists($filePath)) {
    //         return Response::file($filePath);
    //     }
    //     abort(400);
    // }
    /**
     * Generate Corrigendum 
     */


    /**
     * New version 1.1 Generate Corrigendum
     */
    public function createCorrigendum(Crttraining $training)
    {

        $this->authorize('is-user-can-update', ['training' => $training]);
        if ($training->training_for == 2) {
            $admins = DB::table('user_tracks')->where('state_id', $training->state_id)->where('track_id', $training->track_id)->pluck('user_id');
            $finalRoleApprovalId = 3; //State Admin
        } else {
            $admins = DB::table('user_tracks')->where('state_id', 44)->where('track_id', $training->track_id)->pluck('user_id');
            $finalRoleApprovalId = 2; //HQ Admin
        }
        $latestCorrigendum = $training->officeOrder->corrigendum()->latest()->first();
        $corrigendum_uploaded = $latestCorrigendum?->corrigendumUpload ?? true;
        // first time
        if ((!$latestCorrigendum && !$corrigendum_uploaded) || ($latestCorrigendum?->id == $latestCorrigendum?->corrigendumUpload?->corrigendum_id)) {
            $corrigendum = Corrigendum::create(
                ['office_order_id' => $training->officeOrder->id, 'created_by' => auth()->user()->id],
            );
            $latestCorrigendum = $corrigendum;
        }

        $officeOrderUsers = $training->officeOrder->users()->pluck('user_id');
        $training->load(['officeOrder.users', 'venue', 'tabtrainingstatus' => function ($query) use ($admins, $finalRoleApprovalId, $officeOrderUsers) {
            $query->where('status', 1);
            $query->where('role_id', $finalRoleApprovalId);
            //  $query->whereNotIn('user_id',$officeOrderUsers);
            $query->whereIn('reportingmanager_id', $admins);
        }]);

        $tabtrainingstatusUser = $training->tabtrainingstatus->pluck('id', 'user_id');
        $latestCorrigendum = $training->officeOrder->corrigendum()->latest()->first();
        $corrigendum_uploaded = $latestCorrigendum?->corrigendumUpload ?? true;
        $lastcorrigendumUsers = array();
        $last_template_action = '';
        //$secondlastcorrigendum = $training->officeOrder->corrigendum->sortByDesc('created_at')->skip(1)->take(1)->pluck('id')->toArray();
        $secondlastcorrigendum = $training->officeOrder->corrigendum()->latest()->skip(1)->take(1)->pluck('id')->toArray();
        //$secondlastcorrigendum = Corrigendum::where('office_order_id',$training->officeOrder->id)->where('template_action_status', '!=', null)->orderByDesc('created_at')->skip(1)->take(1)->first();


        ///  check corrigendum  users and last corrigedum users 
        if (!$corrigendum_uploaded && !empty($training->officeOrder->corrigendum->last()->corrigendumUser) &&  !empty($training->officeOrder->corrigendum->where('template_action_status', '!=', null)->last()->corrigendumUser)) {

            $lastcorrigendumUsers = $training->officeOrder->corrigendum->where('template_action_status', '!=', null)->last()->corrigendumUser->pluck('id')->toArray();
            $last_template_action = $training->officeOrder->corrigendum->where('template_action_status', '!=', null)->pluck('template_action_status')->last();
        } elseif (!empty($secondlastcorrigendum)) {   //  check second last corrigendum

            //$lastcorrigendumUsers = $secondlastcorrigendum->where('template_action_status', '!=', null)->where('',$secondlastcorrigendum)->corrigendumUser->pluck('id')->toArray();

            $officeOrderUsers = CorrigendumUser::where('corrigendum_id', $secondlastcorrigendum)->pluck('user_id'); //lastcorrigendumUsers
            $last_template_action = Corrigendum::where('id', $secondlastcorrigendum)->pluck('template_action_status')->last();
        }
        //dd($lastcorrigendumUsers,$last_template_action);
        //  get addition users 
        // if ($last_template_action == 1) {
        //     $officeOrderUsers = $lastcorrigendumUsers;
        // } elseif ($last_template_action == 2) {   ///  get deletion
        //     $officeOrderUsers=$lastcorrigendumUsers;
        //     //$officeOrderUsers = array_intersect($lastcorrigendumUsers, $officeOrderUsers);
        // } elseif ($last_template_action == 3) {   //  get addition and deletion 

        //     $deletion = array_intersect($lastcorrigendumUsers, $officeOrderUsers);
        //     $officeOrderUsers = array_merge($deletion, $lastcorrigendumUsers);
        //     //dd($lastcorrigendumUsers,$deletion,$officeOrderUsers);
        // }


        // get User office id
        $userdetails = DB::table('user_details')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('user_id', '=', auth()->user()->id)
            ->first();
        // Signing Authority 
        $signing_authority = Sign::join('users', 'users.id', 'signs.officer_id')
            ->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
            ->where('signs.department_id', $training->department_id)
            ->where('signs.office_id', $userdetails->office_id)
            ->where('signs.status', 1)
            ->where('signs.track_id', $training->track_id)
            ->where('users.active', 1)
            ->select('signs.officer_id', 'signs.id', 'users.first_name as first_name', 'users.last_name as last_name', 'users.id as user_id', 'users.emp_code as emp_code', 'digital_user_details.designation as designation')
            ->orderBy('users.emp_code')
            ->get();

        $corrigendumDraft = CorrigendumLog::where(['corrigendum_id' => $latestCorrigendum->id, 'final_submit' => 0])->first();
        $tabUserNotInOfficeOrder = $training->tabtrainingstatus->whereNotIn('user_id', $officeOrderUsers)->pluck('user_id', 'id')->toArray();
        $allUsers = $officeOrderUsers->union($tabUserNotInOfficeOrder);
        //dd($officeOrderUsers,$allUsers,$tabtrainingstatusUser,$tabUserNotInOfficeOrder);
        $officeOrderTabUser = User::join('digital_user_details', 'users.emp_code', 'digital_user_details.empcode')
            ->select('users.id as user_id', 'users.last_name', 'users.email', 'users.first_name', 'users.emp_code', 'users.name_hindi', 'digital_user_details.designation', 'digital_user_details.mobile', 'digital_user_details.state', 'digital_user_details.place_of_posting')
            ->whereIn('users.id', $allUsers)
            ->orderBy('digital_user_details.state')
            ->orderBy('digital_user_details.designation', 'DESC')
            ->orderBy('users.emp_code')
            ->get();

        $officeOrderUsers = $officeOrderUsers->toArray();
        return view('backend.officeorder.createCorrigendum', compact('officeOrderTabUser', 'tabtrainingstatusUser', 'training', 'officeOrderUsers', 'latestCorrigendum', 'corrigendumDraft', 'signing_authority'));
    }
    public function createCorrigendum1(Crttraining $training)
    {
        // $this->authorize('user-is-particular-state-track-admin', [[$training->state->id], [$training->track->id]]);
        $this->authorize('is-user-can-update', [$training]);

        if ($training->training_for_id == 3) {
            $admins = DB::table('user_tracks')->where('state_id', $training->state_id)->where('track_id', $training->track_id)->pluck('user_id');
            $finalRoleApprovalId = 3; //State Admin
        } else {
            $admins = DB::table('user_tracks')->where('state_id', 44)->where('track_id', $training->track_id)->pluck('user_id');
            $finalRoleApprovalId = 2; //HQ Admin
        }

        $training->load(['officeOrder.users', 'venue', 'tabtrainingstatus' => function ($query) use ($admins, $finalRoleApprovalId) {
            $query->join('users', 'users.id', 'tab_training_status.user_id');
            $query->join('digital_user_details', 'users.emp_code', 'digital_user_details.empcode');
            $query->where('status', 1);
            $query->where('role_id', $finalRoleApprovalId);
            $query->whereIn('reportingmanager_id', $admins);
            $query->select('tab_training_status.crt_id', 'users.id as user_id', 'users.last_name', 'users.email', 'users.first_name', 'users.emp_code', 'users.name_hindi', 'digital_user_details.designation', 'digital_user_details.mobile');
            $query->orderBy('users.emp_code');
        }]);

        $latestCorrigendum = $training->officeOrder->corrigendum()->latest()->first();
        $corrigendum_uploaded = $latestCorrigendum?->corrigendumUpload ?? true;

        // first time
        if ((!$latestCorrigendum && !$corrigendum_uploaded) || ($latestCorrigendum?->id == $latestCorrigendum?->corrigendumUpload?->corrigendum_id)) {
            $corrigendum = Corrigendum::create(
                ['office_order_id' => $training->officeOrder->id, 'created_by' => auth()->user()->id],
            );
            $latestCorrigendum = $corrigendum;
        }
        $officeOrderUsers = $training->officeOrder->users->pluck('id')->toArray();
        $lastcorrigendumUsers = array();
        $last_template_action = '';
        $secondlastcorrigendum = $training->officeOrder->corrigendum->sortByDesc('created_at')->skip(1)->take(1)->pluck('id')->toArray();
        //$secondlastcorrigendum = Corrigendum::where('office_order_id',$training->officeOrder->id)->where('template_action_status', '!=', null)->orderByDesc('created_at')->skip(1)->take(1)->first();

        // dd($secondlastcorrigendum);
        ///  check corrigendum  users and last corrigedum users 
        if (!$corrigendum_uploaded && !empty($training->officeOrder->corrigendum->last()->corrigendumUser) &&  !empty($training->officeOrder->corrigendum->where('template_action_status', '!=', null)->last()->corrigendumUser)) {

            $lastcorrigendumUsers = $training->officeOrder->corrigendum->where('template_action_status', '!=', null)->last()->corrigendumUser->pluck('id')->toArray();
            $last_template_action = $training->officeOrder->corrigendum->where('template_action_status', '!=', null)->pluck('template_action_status')->last();
        } elseif (!empty($secondlastcorrigendum)) {   //  check second last corrigendum

            //$lastcorrigendumUsers = $secondlastcorrigendum->where('template_action_status', '!=', null)->where('',$secondlastcorrigendum)->corrigendumUser->pluck('id')->toArray();

            $lastcorrigendumUsers = CorrigendumUser::where('corrigendum_id', $secondlastcorrigendum)->pluck('user_id')->toArray();
            $last_template_action = Corrigendum::where('id', $secondlastcorrigendum)->pluck('template_action_status')->last();

            $officeOrderAllUsers = Corrigendum::join('corrigendum_user', 'corrigendum_user.corrigendum_id', '=', 'corrigendums.id')
                ->join('users', 'users.id', 'corrigendum_user.user_id')
                ->join('corrigendum_logs', 'corrigendums.id', 'corrigendum_logs.corrigendum_id')
                ->join('digital_user_details', 'users.emp_code', 'digital_user_details.empcode')
                ->select('users.id as user_id', 'users.last_name', 'users.email', 'users.first_name', 'users.emp_code', 'users.name_hindi', 'digital_user_details.designation', 'digital_user_details.mobile')
                ->where('corrigendum_user.corrigendum_id', $secondlastcorrigendum)
                ->where('corrigendum_logs.final_submit', 1)
                ->orderBy('users.emp_code')
                ->get();
        }
        // dd($lastcorrigendumUsers,$last_template_action);
        //  get addition users 
        if ($last_template_action == 1) {
            $officeOrderUsers = $lastcorrigendumUsers;
        } elseif ($last_template_action == 2) {   ///  get deletion

            $officeOrderUsers = array_intersect($lastcorrigendumUsers, $officeOrderUsers);
            //$officeOrderUsers = $lastcorrigendumUsers;
            //$officeOrderUsers = array_intersect($lastcorrigendumUsers, $officeOrderUsers);
        } elseif ($last_template_action == 3) {   //  get addition and deletion 

            $deletion = array_intersect($lastcorrigendumUsers, $officeOrderUsers);
            $officeOrderUsers = array_merge($deletion, $lastcorrigendumUsers);
        }

        // get User office id
        $userId = auth()->user()->id;
        $userdetails = DB::table('user_details')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('user_id', '=', $userId)
            ->first();


        // Signing Authority 
        $signing_authority = Sign::join('users', 'users.id', 'signs.officer_id')
            ->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
            ->where('signs.department_id', $training->department_id)
            ->where('signs.office_id', $userdetails->office_id)
            ->where('signs.status', 1)
            ->where('signs.track_id', $training->track_id)
            ->where('users.active', 1)
            ->select('signs.officer_id', 'signs.id', 'users.first_name as first_name', 'users.last_name as last_name', 'users.id as user_id', 'users.emp_code as emp_code', 'digital_user_details.designation as designation')
            ->orderBy('users.emp_code')
            ->get();
        $corrigendumDraft = CorrigendumLog::where(['corrigendum_id' => $latestCorrigendum->id, 'final_submit' => 0])->first();
        return view('backend.officeorder.createCorrigendum', compact('training', 'officeOrderUsers', 'latestCorrigendum', 'corrigendumDraft', 'signing_authority', 'officeOrderAllUsers'));
    }

    /**
     * Display a listing of Training  with officeorder Button
     *
     */

    public function getTrainingList(Request $request)
    {
        // Multiple select values
        $financialYears = explode(',', $request->financialyear);
        $tracks = explode(',', $request->track);

        // Get financial year date range
        $years = FinancialYear::whereIn('id', $financialYears)->get();

        $minStart = $years->min('start_date');
        $maxEnd = $years->max('end_date');

        // Auth values
        $userDetails = DB::table('user_details')->where('user_id', auth()->user()->id)->first();
        $location = DB::table('locations')->where('id', $userDetails->office_id)->first();
        $officeLocation = $location->parent_office_id;

        $adminData = DB::table('user_tracks')->where('user_id', auth()->user()->id)->get();
        $authorizedTracks = $adminData->pluck('track_id');
        $authorizedStates = $adminData->pluck('state_id');

        // Main query
        $query = Crttraining::with([
            'venue',
            'venue.venuestate',
            'officeOrderDocument',
            'officeOrder' => function ($q) {
                $q->select('id', 'training_id', 'mail_status','coordinator_mail_status')->withCount('corrigendum');
            },
            'officeOrder.officeorderlog' => function ($q) {
                $q->where('final_submit', 1)
                    ->select('id', 'office_order_id', 'final_submit');
            },
            'officeOrder.corrigendum'
        ])
            ->join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->join('states', 'crttrainings.state_id', '=', 'states.id')
            ->join('cities', 'crttrainings.city_id', '=', 'cities.id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states as venuestate', 'venues.state', '=', 'venuestate.id')
            ->join('training_fors', 'crttrainings.training_for_id', '=', 'training_fors.id')
            ->join('mode_of_training', 'crttrainings.mode_of_training', '=', 'mode_of_training.id')
            ->select(
                'crttrainings.title as title',
                'crttrainings.id as id',
                'crttrainings.track_id',
                'tracks.name as trackname',
                'years.year as year',
                'states.state as statename',
                'cities.city as cityname',
                'venues.address as venu',
                'venuestate.state as statevenue',
                'crttrainings.start_date',
                'crttrainings.end_date',
                'mode_of_training.name as mode_of_training',
                'training_fors.name as training_for',
                'training_fors.id as training_for_id'
            )
            ->where('crttrainings.status', 1)
            ->whereIn('crttrainings.track_id', $authorizedTracks)
            ->whereIn('crttrainings.state_id', $authorizedStates)
            ->whereBetween('crttrainings.end_date', [$minStart, $maxEnd]);

        // Apply multiple track filter
        if (!empty($tracks)) {
            $query->whereIn('crttrainings.track_id', $tracks);
        }

        $trainings = $query->orderBy('crttrainings.start_date', 'desc')->get();

        return DataTables::of($trainings)
            ->addIndexColumn()
            ->addColumn('duration', fn($q) => date("d-m-Y", strtotime($q->start_date)) . ' to ' . date("d-m-Y", strtotime($q->end_date)))
            ->addColumn('venuname', fn($q) => '<strong>' . $q->venu . '</strong>- ' . $q->cityname . ',' . $q->statevenue)
            ->addColumn('officerorder', fn($q) => view('backend.officeorder.partials.officeOrderAction', ['training' => $q, 'officeLocation' => $officeLocation])->render())
            ->addColumn('corrigendum', fn($q) => view('backend.officeorder.partials.corrigendumButton', ['training' => $q, 'officeLocation' => $officeLocation])->render())
            ->rawColumns(['officerorder', 'corrigendum', 'venuname', 'duration'])
            ->make();
    }
    public function getTrainingListOldSingle(FinancialYear $financialyear, Request $request)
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
        // dd($authorizedTracks,$authorizedStates);
        // All tracks and states for superadmin


        $trainings = Crttraining::with(['officeOrderDocument', 'officeOrder' => function ($query) {
            $query->select('id', 'training_id', 'mail_status');
            $query->withCount('corrigendum');
        }, 'officeOrder.officeorderlog' => function ($query) {
            $query->where('final_submit', 1)->select('id', 'office_order_id', 'final_submit');
        }, 'officeOrder.corrigendum'])
            ->join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->join('states', 'crttrainings.state_id', '=', 'states.id')
            ->join('cities', 'crttrainings.city_id', '=', 'cities.id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states as venuestate', 'venues.state', '=', 'venuestate.id')
            ->join('training_fors', 'crttrainings.training_for_id', '=', 'training_fors.id')
            ->join('mode_of_training', 'crttrainings.mode_of_training', '=', 'mode_of_training.id')
            ->select('crttrainings.title as title', 'crttrainings.id as id','crttrainings.track_id', 'crttrainings.training_for as training_for', 'tracks.name as trackname', 'years.year as year', 'states.state as statename', 'cities.city as cityname', 'venuestate.state as statevenue', 'venues.address as venu', 'crttrainings.start_date', 'crttrainings.end_date', 'mode_of_training.name as mode_of_training', 'training_fors.name as training_for', 'training_fors.id as training_for_id')
            ->whereBetween('crttrainings.end_date', [$financialyear->start_date, $financialyear->end_date])
            ->where('crttrainings.status', 1)
            ->whereIn('crttrainings.track_id', $authorizedTracks)
            ->whereIn('crttrainings.state_id', $authorizedStates)
            ->whereNotIn('crttrainings.training_for_id', [1, 2])
            ->orderBy('crttrainings.start_date', 'desc')
            ->get();

        if (auth()->user()->is_admin === 1  && $authorizedStates->search(44) === 0  && $officeLocation == 0) {

            $authorizedTracks = Track::pluck('id');
            $authorizedStates = States::pluck('id');


            $trainings = Crttraining::with(['officeOrderDocument', 'officeOrder' => function ($query) {
                $query->select('id', 'training_id', 'mail_status', 'coordinator_mail_status');
                $query->withCount('corrigendum');
            }, 'officeOrder.officeorderlog' => function ($query) {
                $query->where('final_submit', 1)->select('id', 'office_order_id', 'final_submit');
            }, 'officeOrder.corrigendum'])
                ->join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
                ->join('years', 'crttrainings.year_id', '=', 'years.id')
                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                ->join('cities', 'crttrainings.city_id', '=', 'cities.id')
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('states as venuestate', 'venues.state', '=', 'venuestate.id')
                ->join('training_fors', 'crttrainings.training_for_id', '=', 'training_fors.id')
                ->join('mode_of_training', 'crttrainings.mode_of_training', '=', 'mode_of_training.id')
                ->select('crttrainings.title as title', 'crttrainings.id as id','crttrainings.track_id', 'tracks.name as trackname', 'years.year as year', 'states.state as statename', 'cities.city as cityname', 'venues.address as venu', 'venuestate.state as statevenue', 'crttrainings.start_date', 'crttrainings.end_date', 'mode_of_training.name as mode_of_training', 'training_fors.name as training_for', 'training_fors.id as training_for_id')
                ->whereBetween('crttrainings.end_date', [$financialyear->start_date, $financialyear->end_date])
                ->where('crttrainings.status', 1)
                ->orderBy('crttrainings.start_date', 'desc')
                ->get();
        }


        return DataTables::of($trainings)
            ->addIndexColumn()

            ->addColumn('duration', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = '' . date("d-m-Y", strtotime($q->start_date)) . ' to ' . date("d-m-Y", strtotime($q->end_date));
                return $view;
            })
            ->addColumn('venuname', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = '<strong>' . $q->venu . '</strong>- ' . $q->cityname . ', ' . $q->statevenue;
                return $view;
            })
            ->addColumn('officerorder', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request, $officeLocation) {

                return view('backend.officeorder.partials.officeOrderAction', ['training' => $q, 'officeLocation' => $officeLocation])->render();
            })
            ->addColumn('corrigendum', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request, $officeLocation) {

                return view('backend.officeorder.partials.corrigendumButton', ['training' => $q, 'officeLocation' => $officeLocation])->render();
            })

            ->rawColumns(['officerorder', 'corrigendum', 'venuname', 'duration'])
            ->make();
    }

    /*
     *Office order upload
     */
    public function uploadOfficeorder(UploadOfficeOrderRequest $request)
    {

        /// check file pdf version 
        $checkPdfVersion = $this->checkPdfVersion($request->office_order_file);
        if ($checkPdfVersion == false) {
            return response()->json([
                'success' => false,
                'message' => 'The PDF version is greater than 1.4. Please select a PDF file with version 1.4 or lower'
            ]);
        }

        $training = Crttraining::findOrFail($request->training_id);
        if (!$training->officeorder) {
            return response()->json([
                'success' => false,
                'message' => 'Office order not found for the given training.',
            ], 404);
        }
        $dirYear = $training->officeorder->created_at->year;
        // $path = storage_path() . '/office_order_file';
        $path = storage_path("office_order_file/{$dirYear}");
        $filetype = str_replace('/', '-', $request->office_order_id);
        $filename = $request->training_id . '_' . auth()->user()->id . '_' . time() . ".pdf";
        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }
        if ($request->office_order_file->isValid()) {
            $request->office_order_file->move($path, $filename);

            // Start pdf content check
            // $chkdata =  CheckcontentController:: checkContent($path,$filename);
            // if (isset($chkdata['type']) && $chkdata['type'] == 'error') {
            // $data['success'] = 1;
            // $data['message'] = $chkdata['msg'];
            // return json_encode($data);
            // }
            // End pdf content check

            $data['success'] = 1;
            $data['message'] = 'Uploaded Successfully!';
            OfficeOrderUpload::updateOrCreate(
                [
                    'training_id' => $request->training_id,

                ],
                [
                    'file_name' => $filename,
                    'year' => $dirYear,
                    'created_by' => auth()->user()->id
                ]
            );
            return json_encode($data);
        } else {
            return abort('422');
        }
    }

    /**
     * upload Corrigendum functionality 
     */

    public function uploadCorrigendum(UploadCorrigendumRequest $request)
    {

        /// check file pdf version 
        $checkPdfVersion = $this->checkPdfVersion($request->file);
        if ($checkPdfVersion == false) {
            return response()->json([
                'success' => false,
                'message' => 'The PDF version is greater than 1.4. Please select a PDF file with version 1.4 or lower'
            ]);
        }
        $office_order = OfficeOrder::where('id', $request->officeorder_id)->first();
        $latestCorrigendum = $office_order->corrigendum()->latest()->first();
        $dirCYear = $latestCorrigendum->created_at->year;
        $path = storage_path() . '/corrigendum_file/' . $dirCYear;
        // $path = storage_path() . '/corrigendum_file';
        //$filetype = str_replace('/', '-', $request->office_order_id);
        // $office_order = OfficeOrder::where('id', $request->officeorder_id)->first();
        // $latestCorrigendum = $office_order->corrigendum()->latest()->first();
        $filename = $latestCorrigendum->id . '_' . auth()->user()->id . '_' . time() . ".pdf";
        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }
        if ($request->file->isValid()) {
            $request->file->move($path, $filename);

            // Start pdf content check
            // $chkdata =  CheckcontentController:: checkContent($path,$filename);
            // if (isset($chkdata['type']) && $chkdata['type'] == 'error') {
            // $data['success'] = 1;
            // $data['message'] = $chkdata['msg'];
            // return json_encode($data);
            // }
            // End pdf content check
            $data['success'] = 1;
            $data['message'] = 'Uploaded Successfully!';
            CorrigendumUpload::updateOrCreate(
                [
                    'corrigendum_id' => $latestCorrigendum->id,
                ],
                [

                    'file_name' => $filename,
                    'office_order_id' => $request->officeorder_id,
                    'year' => $dirCYear,
                    'created_by' => auth()->user()->id
                ]
            );
            return json_encode($data);
        } else {
            return abort('422');
        }
    }

    /**
     * save as draft generated office order id
     */

    public function SaveAsDraft(Request $request)
    {
        $request->request->add(['user_id' => auth()->user()->id]);
        $data['success'] = 1;
        $data['message'] = 'Uploaded Successfully!';
        OfficeOrderLog::Create($request->only(['office_order_id', 'user_id', 'editor_details']));
        return json_encode($data);
    }

    public function SaveAsFinal(Request $request)
    {
        $html = htmlspecialchars($request->html);
        // PDF::setOption([
        //     'isPhpEnabled' => false,'isRemoteEnabled' => false,'isJavascriptEnabled' => false
        // ])->loadHtml();
        $request->request->add(['user_id' => auth()->user()->id, 'final_submit' => 1]);
        $data['success'] = 1;
        $data['message'] = 'Final Submit Successfully!';
        $saved = OfficeOrderLog::Create($request->only(['office_order_id', 'user_id', 'editor_details', 'final_submit']));
        if ($saved) :
            return json_encode($data);
        else :
            return abort('422');
        endif;
    }

    /**
     * Save As Final Corrigendum
     */
    public function SaveAsFinalCorrigendum(Request $request)
    {
        $corrigendum = Corrigendum::where('office_order_id', $request->office_order_id)->latest()->first();
        $request->request->add(['user_id' => auth()->user()->id, 'corrigendum_id' => $corrigendum->id, 'final_submit' => 1]);
        $data['success'] = 1;
        $data['message'] = 'Final Submit Successfully!';
        $saved = CorrigendumLog::Create($request->only(['corrigendum_id', 'user_id', 'editor_details', 'final_submit']));
        if ($saved) :
            return json_encode($data);
        else :
            return abort('422');
        endif;
    }
    /**
     * Save As Corrigendum Draft
     */
    public function SaveAsCorrigendumDraft(Request $request)
    {
        $corrigendum = Corrigendum::where('office_order_id', $request->office_order_id)->latest()->first();
        $request->request->add(['user_id' => auth()->user()->id, 'corrigendum_id' => $corrigendum->id]);
        $saved = CorrigendumLog::Create($request->only(['corrigendum_id', 'user_id', 'editor_details']));
        if ($saved) :
            $data['success'] = 1;
            return json_encode($data);
        else :
            return abort('422');
        endif;
    }

    public function loadDraft(OfficeOrder $officeOrder)
    {

        return json_encode(['html' => $officeOrder->officeOrderLog()->latest()->first()->editor_details]);
    }

    public function loadCorrigendumDraft(Corrigendum $corrigendum)
    {
        return json_encode(['html' => $corrigendum->corrigendumlog()->where('corrigendum_id', $corrigendum->id)->latest()->first()->editor_details]);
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

        $status  = DB::table('tab_training_status')
            ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
            ->join('users', 'users.id', '=', 'tab_training_status.reportingmanager_id')
            ->join('states', 'crttrainings.state_id', '=', 'states.id')
            ->select('tab_training_status.id', 'tab_training_status.nominate_date as statusdate', 'tab_training_status.status as status', 'crttrainings.title as title', 'users.first_name as name', 'users.emp_code', 'users.email', 'states.state')
            ->get();

        return DataTables::of($status)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.faculty', 'label' => 'faculty', 'value' => $q->id]);
                }

                if ($has_edit) {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.officeorder.edit', ['faculty' => $q->id])])
                        ->render();
                    $view .= $edit;
                }

                if ($has_delete) {
                    $delete = view('backend.datatable.action-delete')
                        ->with(['route' => route('admin.officeorder.destroy', ['faculty' => $q->id])])
                        ->render();
                    $view .= $delete;
                }

                return $view;
            })
            ->rawColumns(['actions', 'image'])
            ->make();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Crttraining $training)
    {
        // $this->authorize('is-user-can-update',[$training]);
        // $this->authorize('user-is-particular-state-track-admin', [[$training->state->id], [$training->track->id]]);
        $trainingModel = $training->load('officeOrder.officeOrderLog');
        // dd($trainingModel);
        if ($training->training_for_id == 3) {
            $admins = DB::table('user_tracks')->where('state_id', $training->state_id)->where('track_id', $training->track_id)->pluck('user_id');
            $finalRoleApprovalId = 3; //State Admin
        } else {
            $admins = DB::table('user_tracks')->where('state_id', 44)->where('track_id', $training->track_id)->pluck('user_id');
            $finalRoleApprovalId = 2; //HQ Admin
        }

        $training->load(['venue', 'tabtrainingstatus' => function ($query) use ($admins, $finalRoleApprovalId) {
            $query->join('users', 'users.id', 'tab_training_status.user_id');
            $query->join('digital_user_details', 'users.emp_code', 'digital_user_details.empcode');
            $query->join('user_details', 'user_details.user_id', 'users.id');
            $query->where('status', 1);
            $query->where('role_id', $finalRoleApprovalId);
            $query->whereIn('tab_training_status.reportingmanager_id', $admins);
            $query->select('tab_training_status.crt_id', 'users.id as user_id', 'users.last_name', 'users.email', 'users.first_name', 'users.emp_code', 'users.name_hindi', 'digital_user_details.designation', 'digital_user_details.mobile', 'digital_user_details.state', 'user_details.office_id', 'digital_user_details.place_of_posting');
            $query->orderBy('digital_user_details.state');
            $query->orderBy('digital_user_details.designation', 'DESC');
            $query->orderBy('users.emp_code');
        }]);

        $latestOfficeOrder = $training->officeOrder;

        // first time
        if ($latestOfficeOrder == null) {
            $office_order = OfficeOrder::create(
                ['training_id' => $training->id, 'created_by' => auth()->user()->id, 'counter' => 0, 'type_counter' => 0],
            );
            $latest_office_order = $office_order;
        } else {
            $latest_office_order = $training->officeOrder;
        }
        $logistics = Logistics::where('status', 1)->pluck('title', 'id');
        $budgetheads = BudgetHead::where('status', 1)->pluck('title', 'id');
        $training_copies = TrainingCopy::where('status', 1)
            ->where('venue_id', $training->venue_id)
            ->pluck('title', 'id');
        $coordinatorInternalDetails = DB::table('coordinator')
            ->join('crttrainings', 'coordinator.crt_training_id', '=', 'crttrainings.id')
            ->join('digital_user_details', 'coordinator.emp_code', '=', 'digital_user_details.empcode')
            ->select('digital_user_details.emp_title as coordinator_emp_title', 'digital_user_details.fullname as coordinator_fullname', 'digital_user_details.fullname_hindi as coordinator_fullname_hindi', 'digital_user_details.designation as coordinator_designation', 'digital_user_details.designation_hindi as coordinator_designation_hindi', 'digital_user_details.place_of_posting as coordinator_place_of_posting', 'digital_user_details.mobile as coordinator_mobile', 'digital_user_details.place_of_posting_hindi as coordinator_place_of_posting_hindi', 'coordinator.id as coordinator_id', 'coordinator.internalexternal as coordinator_type')
            ->where('coordinator.crt_training_id', $training->id)
            ->where('coordinator.internalexternal', 0)
            ->get();


        $coordinatorExternalDetails = DB::table('coordinator')
            ->join('crttrainings', 'coordinator.crt_training_id', '=', 'crttrainings.id')
            ->join('faculty', 'coordinator.faculty_id', '=', 'faculty.id')
            ->join('institute_industry', 'coordinator.inst_ind_id', '=', 'institute_industry.id')
            ->select('faculty.name as coordinator_fullname',  'faculty.designation as coordinator_designation', 'faculty.mobile as coordinator_mobile', 'institute_industry.address as coordinator_place_of_posting', 'coordinator.id as coordinator_id', 'coordinator.internalexternal as coordinator_type')
            ->where('coordinator.crt_training_id', $training->id)
            ->where('coordinator.internalexternal', 1)
            ->get();

        $coordinatorDetails = $coordinatorInternalDetails->merge($coordinatorExternalDetails);
        $coordinators = $coordinatorDetails->all();
        // dd($coordinators);
        return view('backend.officeorder.create', compact('training', 'latest_office_order', 'trainingModel', 'logistics', 'budgetheads', 'training_copies', 'coordinators'));
    }

    public function str_last_replace($search, $replace, $subject)
    {
        $pos = strrpos($subject, $search);

        if ($pos !== false) {
            $subject = substr_replace($subject, $replace, $pos, strlen($search));
        }

        return $subject;
    }

    /**
     *  Office Order Save 
     */
    public function officeOrderStore(OfficeOrderRequest $request, OfficeOrder $officeorder)
    {


        $nomination_type =  $request->nomination_type;
        $training_id =  $request->training_id;
        $signing_authority =  base64_decode($request->signing_authority);
        $userid =  $request->userid;
        $organized_by =  $request->organized_by;
        $expense =  $request->allowance;
        // $logistics =  implode(',', $request->logistics);
        $logistics = !empty($request->logistics) ? implode(',', $request->logistics) : '';

        $coordinator_id =  implode(',', $request->coordinator_id);
        $institute = $request->institute;
        $training_copy_id  = $request->training_copy_id;
        $orderno = "";
        $typecounter = "";
        $department_id =  htmlspecialchars(base64_decode($request->department_id));
        $lastcount = DB::table('office_orders')->count();
        if ($lastcount > 0) {
            $lastomo = DB::table('office_orders')->select('counter', 'type_counter')->limit(1)->orderby('id', 'desc')->get();
            foreach ($lastomo as $l) {
                $orderno = $l->counter;
                $typecounter = $l->type_counter;
                $orderno = $orderno;
            }
        } else {
            $orderno = "0";
        }

        date_default_timezone_set('Asia/Kolkata');
        $currentdate = date('m');
        $finicaldate = "04";
        if ($currentdate < $finicaldate) {
            $currentyear = date('Y');
            $subyear = $currentyear - 1;
            $finyear = $subyear . "-" . $currentyear;
        } else {
            $currentyear = date('Y');
            $subyear = $currentyear + 1;
            $finyear = $currentyear . "-" . $subyear;
        }

        if ($nomination_type == "0") {
            $orderno = $orderno + 1;
            $officeorderno = $orderno . "/" . $finyear;
            $typecounter = "0";
        } else {
            $orderno = $orderno;
            $typecounter = $typecounter + 1;
            $officeorderno = $orderno . "/corrigendum/" . $typecounter . "/" . $finyear;
        }
        $loginuserid = Auth::user()->id;
        if ($nomination_type == "0") {
            $officeorder->update(
                ['nomination_type' => $nomination_type, 'department_id' => $department_id, 'training_id' => $training_id, 'signing_authority' => $signing_authority, 'file_no' => $request->file_no, 'login_userid' => $loginuserid, 'organized_by' => $organized_by, 'expense' => $expense, 'institute_id' => $institute, 'office_orderno' => $officeorderno, 'counter' => $orderno, 'type_counter' => $typecounter, 'logistics_id' => $logistics, 'budget_head' => $request->budget_head, 'coordinator_id' => $coordinator_id, 'training_copy_id' => $training_copy_id]
            );


            // Training estimates
            // TrainingEstimate::updateOrCreate(
            //     [
            //         'training_id' => $request->training_id,
            //     ],
            //     [
            //         'without_gst_amount' => $request->without_gst_amount,
            //         'gst_percentage' => $request->gst_percentage ?? 0,
            //         'total_amount' => $request->total_amount,
            //         'created_by' => auth()->user()->id
            //     ]
            // );
            // //   For Office order user pivot
            $training = Crttraining::where('id', $officeorder->training_id)->first();

            if ($training->training_for_id == 3) {
                $admins = DB::table('user_tracks')->where('state_id', $training->state_id)->where('track_id', $training->track_id)->pluck('user_id');
                $finalRoleApprovalId = 3; //State Admin
            } else {
                $admins = DB::table('user_tracks')->where('state_id', 44)->where('track_id', $training->track_id)->pluck('user_id');
                $finalRoleApprovalId = 2; //HQ Admin
            }

            $training->load(['venue', 'tabtrainingstatus' => function ($query) use ($admins, $finalRoleApprovalId) {
                $query->join('users', 'users.id', 'tab_training_status.user_id');
                $query->join('digital_user_details', 'users.emp_code', 'digital_user_details.empcode');
                $query->where('status', 1);
                $query->where('role_id', $finalRoleApprovalId);
                $query->whereIn('reportingmanager_id', $admins);
                $query->select('tab_training_status.crt_id', 'users.id as user_id', 'users.last_name', 'users.email', 'users.first_name', 'users.emp_code', 'users.name_hindi', 'digital_user_details.designation', 'digital_user_details.mobile', 'digital_user_details.place_of_posting');
            }]);
            $userid = $training->tabtrainingstatus->pluck('user_id');
            $training->officeOrder->users()->sync($userid);


            $usersign = DB::table('users')
                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                ->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
                ->join('signs', 'users.id', '=', 'signs.officer_id')
                ->select('users.first_name as fname', 'users.last_name as lname', 'digital_user_details.fullname_hindi', 'users.phone as phone', 'users.email as email', 'designations.designation as designation', 'digital_user_details.mobile as mobile', 'digital_user_details.contactno as telephone', 'digital_user_details.stdcode as stdcode', 'digital_user_details.fullname_hindi as signing_authority_fullname_hindi', 'digital_user_details.designation_hindi as designation_hindi', 'digital_user_details.place_of_posting as place_of_posting', 'digital_user_details.place_of_posting_hindi as place_of_posting_hindi', 'signs.designation_division_eng as designation_division_eng', 'signs.designation_division_hindi as designation_division_hindi')
                ->where('users.id', $officeorder->signing_authority)
                ->first();

            if (!empty($request->budget_head)) {
                $officeordersdetails = DB::table('office_orders')
                    ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
                    ->join('coordinator', 'coordinator.crt_training_id', '=', 'crttrainings.id')
                    ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
                    ->join('cities', 'cities.id', '=', 'venues.city')
                    ->join('states', 'states.id', '=', 'venues.state')
                    ->join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
                    ->join('budget_heads', 'office_orders.budget_head', '=', 'budget_heads.id')
                    ->select('office_orders.file_no as file_no', 'office_orders.office_orderno as office_orderno', 'crttrainings.title as title', 'crttrainings.title_hindi as title_hindi', 'crttrainings.start_date as sdate', 'crttrainings.end_date as edate', 'venues.address as address', 'venues.venue_address_hindi as venue_name_hindi', 'venues.venue_short_name_hindi as venue_short_name_hindi', 'venues.venue_short_name as venue_short_name', 'cities.city as city', 'states.state as state', 'tracks.name as track_name', 'tracks.id as track_id', 'office_orders.expense as expense', 'office_orders.created_at as created_at', 'office_orders.expense as expense', 'budget_heads.title as budget_title', 'budget_heads.title_hindi as budget_title_hindi')
                    ->where('office_orders.id', $officeorder->id)
                    ->first();
            } else {
                $officeordersdetails = DB::table('office_orders')
                    ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
                    ->join('coordinator', 'coordinator.crt_training_id', '=', 'crttrainings.id')
                    ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
                    ->join('cities', 'cities.id', '=', 'venues.city')
                    ->join('states', 'states.id', '=', 'venues.state')
                    ->join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
                    ->select('office_orders.file_no as file_no', 'office_orders.office_orderno as office_orderno', 'crttrainings.title as title', 'crttrainings.title_hindi as title_hindi', 'crttrainings.start_date as sdate', 'crttrainings.end_date as edate', 'venues.address as address', 'venues.venue_address_hindi as venue_name_hindi', 'venues.venue_short_name_hindi as venue_short_name_hindi', 'venues.venue_short_name as venue_short_name', 'cities.city as city', 'states.state as state', 'tracks.name as track_name', 'tracks.id as track_id', 'office_orders.expense as expense', 'office_orders.created_at as created_at', 'office_orders.expense as expense')
                    ->where('office_orders.id', $officeorder->id)
                    ->first();
            }
            $officeorderCandidate = DB::table('office_orders')
                ->join('office_order_user', 'office_orders.id', '=', 'office_order_user.office_order_id')
                ->join('users', 'office_order_user.user_id', '=', 'users.id')
                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
                ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('states', 'locations.state_id', '=', 'states.id')
                ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
                ->join('tracks', 'tracks.id', '=', 'crttrainings.track_id')
                // ->join('organization_departments_user', 'organization_departments_user.user_id', 'users.id')
                // ->join('organization_departments', 'organization_departments.id', 'organization_departments_user.organization_departments_id')
                ->select('users.first_name as fname', 'users.last_name as lname', 'users.email as email', 'designations.designation as designation', 'users.emp_code as empcode', 'digital_user_details.state as statename', 'states.id as state_id', 'digital_user_details.state_hindi as state_hindi', 'office_orders.created_at as generationdate', 'tracks.name as tname', 'crttrainings.track_id as track_id', 'office_orders.expense as expense', 'digital_user_details.fullname_hindi as fullname_hindi', 'digital_user_details.state as state', 'digital_user_details.designation_hindi as designation_hindi', 'digital_user_details.place_of_posting', 'digital_user_details.place_of_posting_hindi')
                ->where('office_order_user.action', '1')
                ->where('office_orders.id', $officeorder->id)
                ->orderBy('digital_user_details.state')
                ->orderBy('digital_user_details.designation', 'DESC')
                ->orderBy('users.emp_code')
                ->get();
            $coordinators = explode(',', $officeorder->coordinator_id);
            $coordinatorData = [];
            $coordinatorExternalDetails = [];
            $coordinatorInternalDetails = [];
            foreach ($coordinators as $coordinator) {
                $coordinator_type = DB::table('coordinator')
                    // ->select('coordinator.internalexternal as internalexternal',)
                    ->where('coordinator.id', $coordinator)
                    ->pluck('internalexternal', 'coordinator.id');
                // dd($coordinator_type[$coordinator]);
                if ($coordinator_type[$coordinator] == 0) {
                    $coordinatorInternalDetails[] = DB::table('coordinator')
                        ->join('crttrainings', 'coordinator.crt_training_id', '=', 'crttrainings.id')
                        ->join('digital_user_details', 'coordinator.emp_code', '=', 'digital_user_details.empcode')
                        ->select('digital_user_details.emp_title as coordinator_emp_title', 'digital_user_details.fullname as coordinator_fullname', 'digital_user_details.fullname_hindi as coordinator_fullname_hindi', 'digital_user_details.designation as coordinator_designation', 'digital_user_details.designation_hindi as coordinator_designation_hindi', 'digital_user_details.place_of_posting as coordinator_place_of_posting', 'digital_user_details.mobile as coordinator_mobile', 'digital_user_details.place_of_posting_hindi as coordinator_place_of_posting_hindi')
                        ->where('coordinator.id', $coordinator)
                        ->where('coordinator.internalexternal', 0)
                        ->get()->toArray();
                } elseif ($coordinator_type[$coordinator] == 1) {
                    $coordinatorExternalDetails[] = DB::table('coordinator')
                        ->join('crttrainings', 'coordinator.crt_training_id', '=', 'crttrainings.id')
                        ->join('faculty', 'coordinator.faculty_id', '=', 'faculty.id')
                        ->join('institute_industry', 'coordinator.inst_ind_id', '=', 'institute_industry.id')
                        ->select('faculty.name as coordinator_fullname', 'faculty.name_hindi as coordinator_fullname_hindi', 'faculty.designation as coordinator_designation', 'faculty.designation_hindi as coordinator_designation_hindi', 'faculty.mobile as coordinator_mobile', 'institute_industry.address as coordinator_place_of_posting', 'institute_industry.address_hindi as coordinator_place_of_posting_hindi')
                        ->where('coordinator.id', $coordinator)
                        ->where('coordinator.internalexternal', 1)
                        ->get()->toArray();
                }
            }

            //--- Internal  Corrdinator  ------// 
            // dump($coordinatorInternalDetails);
            // $keys_internal = array_keys($coordinatorInternalDetails);
            // for ($i = 0; $i < count($coordinatorInternalDetails); $i++) {
            //     foreach ($coordinatorInternalDetails[$keys_internal[$i]] as $coordinator) {

            //         $coordinator_internal_fullname_hindi = !(empty($coordinator->coordinator_fullname_hindi)) ? $coordinator->coordinator_fullname_hindi : $coordinator->coordinator_fullname;
            //         $coordinator_internal_designation_hindi = !(empty($coordinator->coordinator_designation_hindi)) ? $coordinator->coordinator_designation_hindi : $coordinator->coordinator_designation;
            //         $coordinator_internal_place_of_posting_hindi = !(empty($coordinator->coordinator_place_of_posting_hindi)) ? $coordinator->coordinator_place_of_posting_hindi : $coordinator->coordinator_place_of_posting;
            //         $coordinator_internal_coordinator_emp_title = (!empty($coordinator->coordinator_emp_title)) ? $coordinator->coordinator_emp_title : '';
            //         $coordinator_internal_mobile = (!empty($coordinator->coordinator_mobile)) ? $coordinator->coordinator_mobile : '';
            //         // echo implode('And',$coordinator);

            //         $coordinator_internal_hindi[] = $coordinator_internal_fullname_hindi . ', ' . $coordinator_internal_designation_hindi . ', ' . $coordinator_internal_place_of_posting_hindi . ' (मोबाइल नंबर: ' . $coordinator_internal_mobile . ')';
            //         $coordinator_internal_english[] = $coordinator_internal_coordinator_emp_title . ' ' . $coordinator->coordinator_fullname . ', ' . $coordinator->coordinator_designation . ', ' . $coordinator->coordinator_place_of_posting . ' (Mobile No.: ' . $coordinator_internal_mobile . ')';
            //     }
            // }
            // if (!empty($coordinator_internal_hindi) && !empty($coordinator_internal_english)) {
            //     $coordinator_internal_english = implode(' and ', $coordinator_internal_english);
            //     $coordinator_internal_english = 'and ' . $coordinator_internal_english . ' Shall be coordinating from NIC, HQ';
            //     // $corrdinator_details_english = $this->str_last_replace(',', ' AND ', $corrdinator_details_english);
            //     $coordinator_internal_hindi = implode(' और ', $coordinator_internal_hindi);
            //     // $corrdinator_details_hindi = $this->str_last_replace(',', ' और ', $corrdinator_details);
            //     $coordinator_internal_hindi = 'और ' . $coordinator_internal_hindi . ' एन.आई.सी, मुख्यालय की ओर से समन्यवित करेंगे';
            // } else {
            //     $coordinator_internal_hindi = "";
            //     $coordinator_internal_english = "";
            // }
            $keys_internal = array_keys($coordinatorInternalDetails);
            $coordinator_internal_hindi = [];
            $coordinator_internal_english = [];

            for ($i = 0; $i < count($coordinatorInternalDetails); $i++) {
                foreach ($coordinatorInternalDetails[$keys_internal[$i]] as $coordinator) {
                    $fullname_hindi = !empty($coordinator->coordinator_fullname_hindi) ? $coordinator->coordinator_fullname_hindi : $coordinator->coordinator_fullname;
                    $designation_hindi = !empty($coordinator->coordinator_designation_hindi) ? $coordinator->coordinator_designation_hindi : $coordinator->coordinator_designation;
                    $posting_hindi = !empty($coordinator->coordinator_place_of_posting_hindi) ? $coordinator->coordinator_place_of_posting_hindi : $coordinator->coordinator_place_of_posting;
                    $title_eng = !empty($coordinator->coordinator_emp_title) ? $coordinator->coordinator_emp_title . ' ' : '';
                    $mobile = !empty($coordinator->coordinator_mobile) ? $coordinator->coordinator_mobile : '';
                    // Hindi sentence part
                    $coordinator_internal_hindi[] =
                        $fullname_hindi . ', ' .
                        $designation_hindi . ', ' .
                        $posting_hindi .
                        ' (मोबाइल नंबर: ' . $mobile . ')';

                    // English sentence part
                    $coordinator_internal_english[] =
                        $title_eng .
                        $coordinator->coordinator_fullname . ', ' .
                        $coordinator->coordinator_designation . ', ' .
                        $coordinator->coordinator_place_of_posting .
                        ' (Mobile No.: ' . $mobile . ')';
                }
            }

            if (!empty($coordinator_internal_hindi) && !empty($coordinator_internal_english)) {
                $total_internal = count($coordinator_internal_hindi);

                // ✅ Handle English joining with commas and 'and'
                if ($total_internal > 2) {
                    $last = array_pop($coordinator_internal_english);
                    $coordinator_internal_english = implode(', ', $coordinator_internal_english) . ', and ' . $last;
                } elseif ($total_internal == 2) {
                    $coordinator_internal_english = implode(' and ', $coordinator_internal_english);
                } else {
                    $coordinator_internal_english = $coordinator_internal_english[0];
                }

                $coordinator_internal_english .= ' shall be coordinating from NIC, HQ.';

                // ✅ Handle Hindi joining with commas and 'और'
                if ($total_internal > 2) {
                    $last = array_pop($coordinator_internal_hindi);
                    $coordinator_internal_hindi = implode(', ', $coordinator_internal_hindi) . ' और ' . $last;
                } elseif ($total_internal == 2) {
                    $coordinator_internal_hindi = implode(' और ', $coordinator_internal_hindi);
                } else {
                    $coordinator_internal_hindi = $coordinator_internal_hindi[0];
                }

                // ✅ Add prefix and correct verb
                if ($total_internal > 1) {
                    $coordinator_internal_hindi = 'और ' . $coordinator_internal_hindi . ' एन.आई.सी., मुख्यालय की ओर से समन्यवित करेंगे।';
                    $coordinator_internal_english = 'and ' . $coordinator_internal_english;
                } else {
                    $coordinator_internal_hindi = $coordinator_internal_hindi . ' एन.आई.सी., मुख्यालय के द्वारा समन्यवित किया जाएगा';
                }
            } else {
                $coordinator_internal_hindi = "";
                $coordinator_internal_english = "";
            }
            // dump($corrdinator_inerterl_hindi,$corrdinator_details_english);
            //--- External Corrdinator  ------// 
            $coordinator_external_english = [];
            $coordinator_external_hindi = [];
            $keys_external = array_keys($coordinatorExternalDetails);
            for ($e = 0; $e < count($coordinatorExternalDetails); $e++) {
                foreach ($coordinatorExternalDetails[$keys_external[$e]] as $coordinator) {

                    $coordinator_internal_fullname_hindi = $coordinator->coordinator_fullname_hindi ?? $coordinator->coordinator_fullname;
                    $coordinator_internal_designation_hindi = !(empty($coordinator->coordinator_designation_hindi)) ? $coordinator->coordinator_designation_hindi : $coordinator->coordinator_designation;
                    $coordinator_internal_place_of_posting_hindi = !(empty($coordinator->coordinator_place_of_posting_hindi)) ? $coordinator->coordinator_place_of_posting_hindi : $coordinator->coordinator_place_of_posting;
                    $coordinator_internal_coordinator_emp_title = (!empty($coordinator->coordinator_emp_title)) ? $coordinator->coordinator_emp_title : '';
                    $coordinator_internal_mobile = (!empty($coordinator->coordinator_mobile)) ? $coordinator->coordinator_mobile : '';
                    $coordinator_external_hindi[] = $coordinator_internal_fullname_hindi . ', ' . $coordinator_internal_designation_hindi . ', ' . $coordinator_internal_place_of_posting_hindi . ' (मोबाइल नंबर: ' . $coordinator_internal_mobile . ')';
                    $coordinator_external_english[] = $coordinator_internal_coordinator_emp_title . ' ' . $coordinator->coordinator_fullname . ', ' . $coordinator->coordinator_designation . ', ' . $coordinator->coordinator_place_of_posting . ' (Mobile No.: ' . $coordinator_internal_mobile . ')';
                }
            }

            //  dump($corrdinator_external_hindi, $corrdinator_external_english);
            if (!empty($coordinator_external_english) && !empty($coordinator_external_hindi)) {
                $coordinator_external_english = implode(' and ', $coordinator_external_english);
                // $corrdinator_details_english = $this->str_last_replace(',', ' AND ', $corrdinator_details_english);
                $coordinator_external_hindi = implode(' और ', $coordinator_external_hindi);
                // $corrdinator_details_hindi = $this->str_last_replace(',', ' और ', $corrdinator_details);
                $coordinator_external_hindi = ' स्थानीय स्तर पर ' . $coordinator_external_hindi . ' द्वारा समन्वित किया जायेगा ';
                $coordinator_external_english = $coordinator_external_english . ' at local level ';
            } else {
                $coordinator_external_hindi = "";
                $coordinator_external_english = "";
            }

            //  Copy to ////
            $copyto = TrainingCopy::where('id', $officeorder->training_copy_id)
                ->select('*')
                ->first();

            //// Logistics details
            // $LogisticsIdArr = explode(',', $officeorder->logistics_id);

            // $logistics_hindi = Logistics::whereIn('id', $LogisticsIdArr)
            //     ->pluck('title_hindi')->toArray();
            // $logistics_hindi = implode(',', $logistics_hindi);
            // $logistics_hindi = $this->str_last_replace(',', ' और ', $logistics_hindi);

            // $logistics_eng = Logistics::whereIn('id', $LogisticsIdArr)
            //     ->pluck('title')->toArray();
            // $logistics_eng = implode(',', $logistics_eng);
            // $logistics_eng = $this->str_last_replace(',', ' and ', $logistics_eng);

            // Check if logistics_id is not null or empty
            if (!empty($officeorder->logistics_id)) {
                // Explode the logistics_id into an array
                $LogisticsIdArr = explode(',', $officeorder->logistics_id);

                // Get Hindi titles for the given logistics IDs
                $logistics_hindi = Logistics::whereIn('id', $LogisticsIdArr)
                    ->pluck('title_hindi')->toArray();
                if (!empty($logistics_hindi)) {
                    $logistics_hindi = implode(',', $logistics_hindi);
                    $logistics_hindi = $this->str_last_replace(',', ' और ', $logistics_hindi);
                } else {
                    $logistics_hindi = ''; // or some default value
                }

                // Get English titles for the given logistics IDs
                $logistics_eng = Logistics::whereIn('id', $LogisticsIdArr)
                    ->pluck('title')->toArray();
                if (!empty($logistics_eng)) {
                    $logistics_eng = implode(',', $logistics_eng);
                    $logistics_eng = $this->str_last_replace(',', ' and ', $logistics_eng);
                } else {
                    $logistics_eng = ''; // or some default value
                }
            } else {
                // Handle the case where logistics_id is null or empty
                $logistics_hindi = ''; // or some default value
                $logistics_eng = ''; // or some default value
            }

            $refval = [];
            if ($training->track_id == 5) :
                $viewBlade = "backend.officeorder.template.karamayogiOfficeOrder";
            // elseif ($training->track_id == 2) :
            else:
                $viewBlade = "backend.officeorder.template.newtdpOfficeorder";
            endif;
            // $viewBlade = "backend.officeorder.template.newtdpOfficeorder";
            //return view('backend.officeorder.ofcorder.applicationSecurity', compact('officeorders', 'officeorderdocument', 'usersign', 'officeordersdetails', 'refval', 'coordinatorDetails'));
            $viewRender = view($viewBlade, compact('officeorderCandidate',  'usersign', 'officeordersdetails', 'refval', 'copyto', 'logistics_hindi', 'logistics_eng', 'coordinator_internal_hindi', 'coordinator_internal_english', 'coordinator_external_hindi', 'coordinator_external_english'))->render();
            //   return view('backend.officeorder.generateTemplate');
            return response()->json(array('success' => true, 'html' => $viewRender));
        }
    }



    /**
     * Corrigendum Store data
     */
    public function corrigendumStore(CorrigendumStoreRequest $request, Corrigendum $corrigendum)
    {

        $corrigendum->corrigendumUser()->sync($request->userid);
        Corrigendum::where('id', $corrigendum->id)->update(['template_action_status' => $request->corrigendumTemplate, 'signing_authority_id' => $request->signing_user_id]);
        $officeordersdetails = DB::table('office_orders')->where('id', $corrigendum->office_order_id)->first();
        $trainingid = $officeordersdetails->training_id;
        $training_copy_id = $officeordersdetails->training_copy_id;
        $corrigendumUploadCount = $corrigendum::where('template_action_status', '>', 1)->where('office_order_id', $corrigendum->office_order_id)->count();
        $corrigendumCountRoman = $this->numberToRoman($corrigendumUploadCount);
        // count for addendum
        $addendumcount = $corrigendum::where('template_action_status', '1')->where('office_order_id', $corrigendum->office_order_id)->count();


        $usersign = User::join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
            ->join('signs', 'users.id', '=', 'signs.officer_id')
            ->select('users.first_name as fname', 'users.last_name as lname', 'users.phone as phone', 'users.email as email', 'digital_user_details.designation as designation', 'digital_user_details.mobile as mobile', 'digital_user_details.contactno as telephone', 'digital_user_details.stdcode as stdcode', 'digital_user_details.fullname_hindi', 'digital_user_details.designation_hindi as designation_hindi', 'digital_user_details.place_of_posting as place_of_posting', 'digital_user_details.place_of_posting_hindi as place_of_posting_hindi', 'signs.designation_division_eng as designation_division_eng', 'signs.designation_division_hindi as designation_division_hindi')
            ->where('users.id',  $request->signing_user_id)
            ->where('signs.status', 1)
            ->groupBy('fname', 'lname')
            ->first();

        $officeordersdetails = DB::table('office_orders')
            ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
            ->join('coordinator', 'coordinator.crt_training_id', '=', 'crttrainings.id')
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->join('cities', 'cities.id', '=', 'venues.city')
            ->join('states', 'states.id', '=', 'venues.state')
            ->join('tracks', 'tracks.id', '=', 'crttrainings.track_id')
            //->select('office_orders.file_no as file_no', 'office_orders.office_orderno as office_orderno', 'crttrainings.title as title', 'crttrainings.start_date as sdate', 'tracks.id as track_id', 'tracks.name as track_name', 'crttrainings.end_date as edate', 'venues.address as address', 'cities.city as city', 'states.state as state', 'crttrainings.track_id as track_id', 'office_orders.expense as expense', 'office_orders.created_at as createdat')
            ->select('office_orders.file_no as file_no', 'office_orders.office_orderno as office_orderno', 'crttrainings.title as title', 'crttrainings.title_hindi', 'crttrainings.start_date as sdate', 'tracks.id as track_id', 'tracks.name as track_name', 'crttrainings.end_date as edate', 'venues.address as address', 'venues.venue_address_hindi', 'venues.venue_short_name', 'venues.venue_short_name_hindi', 'cities.city as city', 'states.state as state', 'states.state_hi', 'crttrainings.track_id as track_id', 'office_orders.expense as expense', 'office_orders.created_at as createdat')
            ->where('office_orders.id', $corrigendum->office_order_id)
            ->orderBy('states.state')
            ->first();
        $refval = [];
        $coordinatorDetails = DB::table('coordinator')
            ->join('crttrainings', 'coordinator.crt_training_id', '=', 'crttrainings.id')
            ->join('digital_user_details', 'coordinator.emp_code', '=', 'digital_user_details.empcode')
            ->select('digital_user_details.emp_title as coordinator_emp_title', 'digital_user_details.fullname as coordinator_fullname', 'digital_user_details.fullname_hindi as coordinator_fullname_hindi', 'digital_user_details.designation as coordinator_designation', 'digital_user_details.place_of_posting as coordinator_place_of_posting', 'digital_user_details.place_of_posting_hindi as coordinator_place_of_posting_hindi')
            ->where('coordinator.crt_training_id', $trainingid)
            ->get();

        $copyto = TrainingCopy::where('id', $training_copy_id)
            ->select('*')
            ->first();

        $monthsName = DB::table('months')
            ->pluck('month_hi', 'month_eng')->toArray();


        $secondlastcorrigendum =  Corrigendum::where('office_order_id', $corrigendum->office_order_id)->orderBy('created_at', 'desc')->skip(1)->take(1)->pluck('id')->toArray();

        /** Additional Corrigendum */
        if ($request->corrigendumTemplate == 1) {
            $corrigendumCountRoman = $this->numberToRoman($addendumcount);
            $corrigendum_candidate = $this->corrigendamAddition($corrigendum->id, $corrigendum->office_order_id, $request->userid);
            if (!empty($secondlastcorrigendum)) {
                $corrigendum_candidate = $this->corrigendamlastAddition($secondlastcorrigendum, $corrigendum->id, $request->userid);
            }
            $viewBlade = 'backend.officeorder.template.additionCorrigendum';
        }
        /** Deletion  Corrigendum*/
        if ($request->corrigendumTemplate == 2) {
            $corrigendum_candidate = $this->corrigendamDeletion($corrigendum->id, $corrigendum->office_order_id, $request->userid);
            if (!empty($secondlastcorrigendum)) {
                $corrigendum_candidate = $this->corrigendamSecondDeletion($secondlastcorrigendum, $corrigendum->office_order_id, $request->userid);
            }

            $viewBlade = 'backend.officeorder.template.deletionCorrigendum';
        }
        if ($request->corrigendumTemplate == 3) {
            $corrigendum_candidate['add'] = $this->corrigendamAddition($corrigendum->id, $corrigendum->office_order_id, $request->userid);
            $corrigendum_candidate['delete'] = $this->corrigendamDeletion($corrigendum->id, $corrigendum->office_order_id, $request->userid);
            if (!empty($secondlastcorrigendum)) {
                $corrigendum_candidate['add'] = $this->corrigendamlastAddition($secondlastcorrigendum, $corrigendum->id, $request->userid);
                $corrigendum_candidate['delete'] = $this->corrigendamSecondDeletion($secondlastcorrigendum, $corrigendum->office_order_id, $request->userid);
            }
            $viewBlade = 'backend.officeorder.template.bothCorrigendumLatest';
        }

        $viewRender = view($viewBlade, compact('corrigendum_candidate', 'usersign', 'officeordersdetails', 'refval', 'coordinatorDetails', 'corrigendumCountRoman', 'copyto', 'monthsName'))->render();
        return response()->json(array('success' => true, 'office_orderid' => $corrigendum->office_order_id, 'html' => $viewRender));
    }

    /** Additional Corrigendum function */

    public function corrigendamAddition($corrigendum_id, $office_order_id, $userArray)
    {
        $corrigendum_candidate = DB::table('corrigendum_user')
            ->join('corrigendums', 'corrigendum_user.corrigendum_id', '=', 'corrigendums.id')
            ->join('office_orders', 'corrigendums.office_order_id', '=', 'office_orders.id')
            ->join('users', 'corrigendum_user.user_id', '=', 'users.id')
            ->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
            ->join('tracks', 'tracks.id', '=', 'crttrainings.track_id')
            // ->join('organization_departments_user', 'organization_departments_user.user_id', 'users.id')
            // ->join('organization_departments', 'organization_departments.id', 'organization_departments_user.organization_departments_id')
            ->select('users.first_name as fname', 'users.last_name as lname', 'users.email as email', 'designations.designation as designation', 'users.emp_code as empcode', 'states.state as statename', 'office_orders.created_at as generationdate', 'tracks.name as tname', 'digital_user_details.fullname_hindi as fullname_hindi', 'digital_user_details.designation_hindi as designation_hindi', 'states.id as state_id', 'states.state_hi as state_hindi', 'digital_user_details.place_of_posting')
            ->where('corrigendums.id', $corrigendum_id)
            // ->whereIn('corrigendum_user.user_id', $userArray) 
            ->whereNotIn('corrigendum_user.user_id', function ($query) use ($office_order_id) {
                $query->select('office_order_user.user_id')->from('office_order_user')->where('office_order_user.office_order_id', $office_order_id);
            })
            ->orderBy('digital_user_details.state')
            ->orderBy('digital_user_details.designation', 'DESC')
            ->orderBy('users.emp_code')
            ->get();
        return $corrigendum_candidate;
    }
    /**
     * Function for get Last  deletion Corrigendum Users 
     */
    public function corrigendamlastAddition($lastcorrigendum_id, $corrigendum_id, $userArray)
    {

        $corrigendum_candidate = DB::table('corrigendum_user')
            ->join('corrigendums', 'corrigendum_user.corrigendum_id', '=', 'corrigendums.id')
            ->join('office_orders', 'corrigendums.office_order_id', '=', 'office_orders.id')
            ->join('users', 'corrigendum_user.user_id', '=', 'users.id')
            ->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
            ->join('tracks', 'tracks.id', '=', 'crttrainings.track_id')
            // ->join('organization_departments_user', 'organization_departments_user.user_id', 'users.id')
            // ->join('organization_departments', 'organization_departments.id', 'organization_departments_user.organization_departments_id')
            ->select('users.first_name as fname', 'users.last_name as lname', 'users.email as email', 'designations.designation as designation', 'users.emp_code as empcode', 'states.state as statename', 'office_orders.created_at as generationdate', 'tracks.name as tname', 'digital_user_details.fullname_hindi as fullname_hindi', 'digital_user_details.designation_hindi as designation_hindi', 'states.id as state_id', 'states.state_hi as state_hindi', 'digital_user_details.place_of_posting')
            ->where('corrigendums.id', $corrigendum_id)
            // ->whereIn('corrigendum_user.user_id', $userArray) 
            ->whereNotIn('corrigendum_user.user_id', function ($query) use ($lastcorrigendum_id) {
                $query->select('corrigendum_user.user_id')->from('corrigendum_user')->where('corrigendum_user.corrigendum_id', $lastcorrigendum_id);
            })
            ->orderBy('digital_user_details.state')
            ->orderBy('digital_user_details.designation', 'DESC')
            ->orderBy('users.emp_code')
            ->get();

        return $corrigendum_candidate;
    }
    /**
     *  Function for deletion 
     */
    public function corrigendamAddOrRemove($corrigendum_id, $office_order_id)
    {

        $corrigendum_candidate = DB::table('corrigendum_user')
            ->join('corrigendums', 'corrigendum_user.corrigendum_id', '=', 'corrigendums.id')
            ->join('office_orders', 'corrigendums.office_order_id', '=', 'office_orders.id')
            ->join('users', 'corrigendum_user.user_id', '=', 'users.id')
            ->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
            ->join('tracks', 'tracks.id', '=', 'crttrainings.track_id')
            // ->join('organization_departments_user', 'organization_departments_user.user_id', 'users.id')
            // ->join('organization_departments', 'organization_departments.id', 'organization_departments_user.organization_departments_id')
            ->select(
                'users.first_name as fname',
                'users.last_name as lname',
                'users.email as email',
                'designations.designation as designation',
                'users.emp_code as empcode',
                'states.state as statename',
                'office_orders.created_at as generationdate',
                'tracks.name as tname',
                'digital_user_details.fullname_hindi as fullname_hindi',
                'digital_user_details.designation_hindi as designation_hindi',
                'states.id as state_id',
                'states.state_hi as state_hindi',
                'digital_user_details.place_of_posting'

            )
            ->where('corrigendums.id', $corrigendum_id)
            ->whereNotIn('corrigendum_user.user_id', function ($query) use ($office_order_id) {
                $query->select('office_order_user.user_id')->from('office_order_user')->where('office_order_user.office_order_id', $office_order_id);
            })
            ->orderBy('digital_user_details.state')
            ->orderBy('digital_user_details.designation', 'DESC')
            ->orderBy('users.emp_code')
            ->get();

        return $corrigendum_candidate;
    }

    /**
     *  Function for Additiona or deletion 
     */
    public function corrigendamDeletion($corrigendum_id, $office_order_id, $userArry)
    {

        $corrigendum_candidate = DB::table('office_order_user')
            ->join('office_orders', 'office_order_user.office_order_id', '=', 'office_orders.id')
            ->join('users', 'office_order_user.user_id', '=', 'users.id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
            ->join('tracks', 'tracks.id', '=', 'crttrainings.track_id')
            // ->join('organization_departments_user', 'organization_departments_user.user_id', 'users.id')
            // ->join('organization_departments', 'organization_departments.id', 'organization_departments_user.organization_departments_id')
            ->select('users.first_name as fname', 'users.last_name as lname', 'users.email as email', 'designations.designation as designation', 'users.emp_code as empcode', 'states.state as statename', 'office_orders.created_at as generationdate', 'tracks.name as tname', 'digital_user_details.fullname_hindi as fullname_hindi', 'digital_user_details.designation_hindi as designation_hindi', 'states.id as state_id', 'states.state_hi as state_hindi', 'digital_user_details.place_of_posting')
            ->where('office_order_user.office_order_id', $office_order_id)
            ->whereNotIn('office_order_user.user_id', $userArry)
            ->orderBy('digital_user_details.state')
            ->orderBy('digital_user_details.designation', 'DESC')
            ->orderBy('users.emp_code')
            ->get();

        return $corrigendum_candidate;
    }
    /**
     * Function for get Last  deletion Corrigendum Users 
     */

    public function corrigendamSecondDeletion($corrigendum_id, $office_order_id, $userArry)
    {

        $corrigendum_candidate = DB::table('corrigendum_user')
            ->join('corrigendums', 'corrigendum_user.corrigendum_id', '=', 'corrigendums.id')
            ->join('office_orders', 'corrigendums.office_order_id', '=', 'office_orders.id')
            ->join('users', 'corrigendum_user.user_id', '=', 'users.id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
            ->join('tracks', 'tracks.id', '=', 'crttrainings.track_id')
            // ->join('organization_departments_user', 'organization_departments_user.user_id', 'users.id')
            // ->join('organization_departments', 'organization_departments.id', 'organization_departments_user.organization_departments_id')
            ->select(
                'users.first_name as fname',
                'users.last_name as lname',
                'users.email as email',
                'designations.designation as designation',
                'users.emp_code as empcode',
                'states.state as statename',
                'office_orders.created_at as generationdate',
                'tracks.name as tname',
                'digital_user_details.fullname_hindi as fullname_hindi',
                'digital_user_details.designation_hindi as designation_hindi',
                'states.id as state_id',
                'states.state_hi as state_hindi',
                'digital_user_details.place_of_posting'

            )
            ->where('corrigendum_user.corrigendum_id', $corrigendum_id)
            ->where('office_orders.id', $office_order_id)
            ->whereNotIn('corrigendum_user.user_id', $userArry)
            ->orderBy('digital_user_details.state')
            ->orderBy('digital_user_details.designation', 'DESC')
            ->orderBy('users.emp_code')
            ->get();

        return $corrigendum_candidate;
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
        $studentid = auth()->user()->id;
        $stateadmin = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('users.id', $studentid)->where('users.is_admin', '1')
            ->where('locations.parent_office_id', '!=', 0)->count();
        $usertrack = DB::table('users')->join('user_tracks', 'users.id', '=', 'user_tracks.user_id')->select('user_tracks.track_id')->where('users.id', $studentid)->first();

        if ($stateadmin > 0) {
            $signauthority = DB::table('office_orders')
                ->leftjoin('users', 'office_orders.signing_authority', '=', 'users.id')
                ->join('crttrainings', 'crttrainings.id', '=', 'office_orders.training_id')
                ->select('users.first_name as fname', 'users.last_name as lname', 'office_orders.file_no as filenumber', 'office_orders.created_at as generationdate', 'office_orders.training_id as trainingid', 'office_orders.id as id', 'office_orders.office_orderno as office_orderno', 'crttrainings.title as title', 'office_orders.nomination_type as nomination_type')
                //->groupby('office_order.id')
                ->where('crttrainings.status', '1')
                ->where('training_for', 'State')
                ->get();
        } else {
            $signauthority = DB::table('office_orders')
                ->leftjoin('users', 'office_orders.signing_authority', '=', 'users.id')
                ->join('crttrainings', 'crttrainings.id', '=', 'office_orders.training_id')
                ->select('users.first_name as fname', 'users.last_name as lname', 'office_orders.file_no as filenumber', 'office_orders.created_at as generationdate', 'office_orders.training_id as trainingid', 'office_orders.id as id', 'office_orders.office_orderno as office_orderno', 'crttrainings.title as title', 'office_orders.nomination_type as nomination_type')
                //->groupby('office_order.id')
                ->where('crttrainings.status', '1')
                ->whereNotIn('training_for', ['State'])
                ->get();
        }

        //$officedocument= DB::table('officeorderdocuments')->where('department_id','1')->get(); 

        return view('backend.officeorder.index', compact('signauthority'));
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
        return json_encode($departments);
    }

    public function officeFilter($id)
    {
        $locations = DB::table("institute_industry")
            ->where("department_id", $id)
            ->select("name", "id")
            ->pluck('name', 'id');
        return json_encode($locations);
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
        return json_encode($userArr);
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

        return json_encode($signArr);
    }



    /**
     * Get All approved Candidate for Office Order
     */
    public function trainingFilter($id)
    {


        //$dt = Carbon::now();
        $datas  = DB::table('tab_training_status')
            ->join('users', 'users.id', '=', 'tab_training_status.user_id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->select('tab_training_status.id', 'users.first_name as name', 'users.last_name as lname', 'designations.designation', 'users.emp_code as empcode', 'users.id as userid', 'users.email as email', 'designations.id as designationid ')
            ->where('tab_training_status.status', '=', 1)
            ->where('tab_training_status.crt_id', '=', $id)
            ->get();
        $fname = array();
        $lname = array();
        $empcode = array();
        $email = array();
        $id = array();
        $designations = array();

        $result = array();
        foreach ($datas as $ids => $value) {
            $result[$ids] = array(
                'userid'  => $value->userid,
                'name' => $value->name,
                'lname'    => $value->lname,
                'empcode'  => $value->empcode,
                'email' => $value->email,
                'designation'    => $value->designation,

            );
        }
        $data = $result;

        return json_encode($data);
    }
    public function training_office_order_ajax($traingid)
    {

        $traingid = base64_decode($traingid);
        $selecteduser = DB::table('office_orders')
            ->join('final_office_order_user', 'office_orders.id', '=', 'final_office_order_user.office_order_id')
            ->where('final_office_order_user.action', '=', 1)
            ->where('office_orders.training_id', '=', $traingid)
            ->where('office_orders.nomination_type', '=', 0)
            ->get();

        $seusers_ids = array();
        $lastid = "";
        foreach ($selecteduser as $val) {
            $seusers_ids[] = $val->user_id;
            $lastid = $val->office_order_id;
        }

        $datas  = DB::table('tab_training_status')
            ->join('users', 'users.id', '=', 'tab_training_status.user_id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('office_orders', 'tab_training_status.crt_id', '=', 'office_orders.training_id')
            ->select('tab_training_status.id', 'users.first_name as name', 'users.last_name as lname', 'designations.designation', 'users.emp_code as empcode', 'users.id as userid', 'users.email as email', 'designations.id as designationid')
            ->whereIn('tab_training_status.user_id', $seusers_ids)
            ->where('tab_training_status.status', '=', 1)
            ->where('tab_training_status.crt_id', '=', $traingid)
            ->groupby('tab_training_status.user_id')
            ->get();

        $fname = array();
        $lname = array();
        $empcode = array();
        $email = array();
        $id = array();
        $designations = array();

        $result = array();
        foreach ($datas as $ids => $value) {
            $result[$ids] = array(
                'userid'  => base64_encode($value->userid),
                'name' => $value->name,
                'lname'    => $value->lname,
                'empcode'  => $value->empcode,
                'email' => $value->email,
                'designation'    => $value->designation,

            );
        }

        $data = array();
        $data['data'] = $result;
        $data['lastid'] = $lastid;

        return json_encode($data);
        //return  $data;
    }

    public function partialadd_ajax($traingid)
    {

        $traingid = base64_decode($traingid);

        $selecteduser = DB::table('office_orders')
            ->join('office_order_user', 'office_orders.id', '=', 'office_order_user.office_order_id')
            ->where('office_order_user.action', '=', 0)
            ->where('office_orders.training_id', '=', $traingid)
            ->get();

        $seusers_ids = array();
        $lastid = "";
        foreach ($selecteduser as $val) {
            $seusers_ids[] = $val->user_id;
            $lastid = $val->ref_id;
        }


        $datas  = DB::table('tab_training_status')
            ->join('users', 'users.id', '=', 'tab_training_status.user_id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('office_orders', 'tab_training_status.crt_id', '=', 'office_orders.training_id')
            ->select('tab_training_status.id', 'users.first_name as name', 'users.last_name as lname', 'designations.designation', 'users.emp_code as empcode', 'users.id as userid', 'users.email as email', 'designations.id as designationid')
            ->whereIn('tab_training_status.user_id', $seusers_ids)
            ->where('tab_training_status.status', '=', 1)
            ->where('tab_training_status.crt_id', '=', $traingid)
            ->groupby('tab_training_status.user_id')
            ->get();


        $fname = array();
        $lname = array();
        $empcode = array();
        $email = array();
        $userid = array();
        $designations = array();

        $result = array();
        foreach ($datas as $ids => $value) {
            $result[$ids] = array(
                'userid'  => base64_encode($value->userid),
                'name' => $value->name,
                'lname'    => $value->lname,
                'empcode'  => $value->empcode,
                'email' => $value->email,
                'designation'    => $value->designation,

            );
        }

        $data = array();
        $data['data'] = $result;
        if (count($datas) > 0) {
            $data['lastid'] = $lastid;
        } else {
            $data['lastid'] = "";
        }


        return json_encode($data);
    }


    public function partialsave($deptid, $trainingid, $fileno, $id)
    {
        $loginuserid = Auth::user()->id;
        DB::table('officeorder')->insert(
            ['department_id' => $deptid, 'training_id' => $trainingid, 'file_no' => $fileno, 'userid' => $id, 'loginuserid' => $loginuserid]
        );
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
    public function download(Request $request)
    {
        $teamplate_id = $request->template_id;
        $officedocid = $request->office_orderid;
        $officeordersdetails = DB::table('office_orders')->where('id', $officedocid)->first();
        $trainingid = $officeordersdetails->training_id;
        $signnameid = $officeordersdetails->signing_authority;

        $usersign = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
            ->select('users.first_name as fname', 'users.last_name as lname', 'users.phone as phone', 'users.email as email', 'designations.designation as designation', 'digital_user_details.mobile as mobile', 'digital_user_details.contactno as telephone', 'digital_user_details.stdcode as stdcode', 'digital_user_details.fullname_hindi as signing_authority_fullname_hindi')
            ->where('users.id', $signnameid)
            ->get();

        $officeordersdetails = DB::table('office_orders')
            ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
            ->join('coordinator', 'coordinator.crt_training_id', '=', 'crttrainings.id')
            //  ->join('faculty','coordinator.faculty_id','=','faculty.id')
            // ->join('institute_industry','coordinator.inst_ind_id','=','institute_industry.id')
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->join('cities', 'cities.id', '=', 'venues.city')
            ->join('states', 'states.id', '=', 'venues.state')
            // ->join('tracks','track.id','crttrainings.track_id')
            ->select('office_orders.file_no as file_no', 'office_orders.office_orderno as office_orderno', 'crttrainings.title as title', 'crttrainings.start_date as sdate', 'crttrainings.end_date as edate', 'venues.address as address', 'cities.city as city', 'states.state as state', 'crttrainings.track_id as track_id', 'office_orders.expense as expense', 'office_orders.created_at as created_at')
            ->where('office_orders.id', $officedocid)
            ->get();

        $officeorders = DB::table('office_orders')
            ->join('office_order_user', 'office_orders.id', '=', 'office_order_user.office_order_id')
            ->join('users', 'office_order_user.user_id', '=', 'users.id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
            ->join('tracks', 'tracks.id', '=', 'crttrainings.track_id')
            ->select('users.first_name as fname', 'users.last_name as lname', 'users.email as email', 'designations.designation as designation', 'users.emp_code as empcode', 'states.state as statename', 'office_orders.created_at as generationdate', 'tracks.name as tname', 'crttrainings.track_id as track_id', 'office_orders.expense as expense')
            ->where('office_order_user.action', '1')
            ->where('office_orders.id', $officedocid)
            ->orderBy('states.state')
            ->get();


        $coordinatorDetails = DB::table('coordinator')
            ->join('crttrainings', 'coordinator.crt_training_id', '=', 'crttrainings.id')
            ->join('digital_user_details', 'coordinator.emp_code', '=', 'digital_user_details.empcode')
            ->select('digital_user_details.emp_title as coordinator_emp_title', 'digital_user_details.fullname as coordinator_fullname', 'digital_user_details.fullname_hindi as coordinator_fullname_hindi', 'digital_user_details.designation as coordinator_designation', 'digital_user_details.place_of_posting as coordinator_place_of_posting', 'digital_user_details.place_of_posting_hindi as coordinator_place_of_posting_hindi')
            ->where('coordinator.crt_training_id', $trainingid)
            ->get();
        // dd(DB::getQueryLog());

        // $facultyDetails = DB::table('coordinator')
        // ->join('crttrainings','coordinator.crt_training_id','=','crttrainings.id')
        // ->join('faculty','coordinator.faculty_id','=','faculty.id')
        // ->select('faculty.name as faculty_name','faculty.designation as faculty_designation','faculty.mobile as faculty_mobile','faculty.address as faculty_address')
        // ->where('coordinator.crt_training_id',$trainingid)
        // ->get();
        //dd($facultyDetails);

        $officeorderdocument = DB::table('office_order_documents')->where('id', $teamplate_id)->get();
        $refval = [];

        //return view('backend.officeorder.ofcorder.applicationSecurity', compact('officeorders', 'officeorderdocument', 'usersign', 'officeordersdetails', 'refval', 'coordinatorDetails'));
        $viewRender = view('backend.officeorder.ofcorder.applicationSecurity', compact('officeorders', 'officeorderdocument', 'usersign', 'officeordersdetails', 'refval', 'coordinatorDetails'))->render();
        //   return view('backend.officeorder.generateTemplate');

        return response()->json(array('success' => true, 'html' => $viewRender));
        // return view('backend.officeorder.generateTemplate',$viewRender);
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



    // Get Withdrwan Users
    public function getWithdrawnUser(Crttraining $training)
    {
        $this->authorize('is-user-can-update', $training);
        //$training=Crttraining::where('id',$request->training_id);
        // for the fist time generate corrigedum from office order
        $firstcorrigendum = $training->officeOrder->corrigendum()->pluck('id')->first();
        $firstCorrigendumUsers = CorrigendumUser::where('corrigendum_id', $firstcorrigendum)->pluck('user_id');
        $lastCorrigendumUsers = $training->officeOrder->allUsers()->WhereNotIn('user_id', $firstCorrigendumUsers)->pluck('user_id');


        // last corridendum
        $secondlastcorrigendum = $training->officeOrder->corrigendum()->latest()->skip(1)->take(1)->pluck('id');
        if ($secondlastcorrigendum->isNotEmpty()) {
            $corrigendumUsers = $training->officeOrder->corrigendum->last()->corrigendumUser()->pluck('user_id');
            $lastCorrigendumUsers = CorrigendumUser::where('corrigendum_id', $secondlastcorrigendum)->WhereNotIn('user_id', $corrigendumUsers)->pluck('user_id');
        }
        // $allUsers=$training->tabtrainingstatus->where('status',1)->whereNotIn('user_id',$corrigendumUsers)->pluck('user_id','id')->toArray();
        $users = User::join('digital_user_details', 'users.emp_code', 'digital_user_details.empcode')
            ->select('users.id as user_id', 'users.last_name', 'users.email', 'users.first_name', 'users.emp_code', 'users.name_hindi', 'digital_user_details.designation', 'digital_user_details.mobile')
            ->whereIn('users.id', $lastCorrigendumUsers)
            ->get();
        $training_withdraw_reason = MasterTrainingWithdrawReason::where('status', 1)->get();
        $training_withdraw_mode = MasterTrainingWithdrawMode::where('status', 1)->get();
        $training_withdraw_type = MasterTrainingWithdrawType::where('status', 1)->get();
        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('withdrawn', function ($q) use ($training_withdraw_mode, $training_withdraw_type) {
                return view('backend.officeorder.partials.withdrawn', ['withdraw_mode' => $training_withdraw_mode, 'withdraw_type' => $training_withdraw_type, 'user' => $q])->render();
            })
            ->addColumn('reasons', function ($q) use ($training_withdraw_reason) {

                return view('backend.officeorder.partials.reasons', ['withdraw_reason' => $training_withdraw_reason, 'user' => $q])->render();
            })
            ->rawColumns(['withdrawn', 'reasons'])
            ->make();
    }

    // Save Withdrwan User 
    public function withdrawnUserSave(SaveWithdrawnUserRequest $request)
    {


        if ($request->template_id > 1) {
            foreach ($request->user_id as $user) {
                $withdrawn_reason = $request->withdrawn_reason[$user][0];
                $withdraw_mode = $request->withdraw_mode[$user][0];
                $withdraw_type = $request->withdraw_type[$user][0];
                $withdrawmode_date = $request->withdrawmode_date[$user][0];
                $date = \Carbon\Carbon::parse($withdrawmode_date);
                if ($date->isFuture()) {
                    return  abort(response()->json(['message' => 'Future Date are not allowed'], 422));
                }
                $tabtrainingstatus = Tabtrainingstatus::where('crt_id', $request->training_id);
                $tabtrainingstatus->where('user_id', $user)
                    ->update(['status' => 5, 'withdraw_reason' => $withdrawn_reason, 'withdraw_status' => $withdraw_type, 'withdraw_mode' => $withdraw_mode, 'withdraw_date' => Carbon::parse($withdrawmode_date)->format('Y-m-d')]);
                $tabtrainingstatusId = $tabtrainingstatus->pluck('id')->first();
                $tabtrainingstatusRoleId = $tabtrainingstatus->pluck('role_id')->first();
                $TabTrainingStatusHistory = TabTrainingStatusHistory::where('tab_status_id', $tabtrainingstatusId)
                    ->where('role_id', $tabtrainingstatusRoleId)
                    ->update(['status' => 5]);
            }
        }
        $request->request->add(['user_id' => auth()->user()->id, 'corrigendum_id' => $request->corrigendum_id, 'final_submit' => 1]);
        $data['success'] = 1;
        $data['message'] = 'Final Submit Successfully!';
        $saved = CorrigendumLog::Create($request->only(['corrigendum_id', 'user_id', 'editor_details', 'final_submit']));
        if ($saved) :
            return json_encode($data);
        else :
            return abort('422');
        endif;
    }

    public function download1($trainingid)
    {
        $officeorders = DB::table('officeorder')
            ->join('users', 'officeorder.userid', '=', 'users.id')
            ->join('designations', 'officeorder.designationid', '=', 'designations.id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('crttrainings', 'officeorder.training_id', '=', 'crttrainings.id')
            ->select('officeorder.signing_authority as signid', 'users.first_name as fname', 'users.last_name as lname', 'users.email as email', 'designations.designation as designation', 'officeorder.empcode as empcode', 'states.state as statename', 'officeorder.created_at as generationdate', 'crttrainings.start_date as sdate', 'crttrainings.end_date as edate')
            ->where('officeorder.training_id', $trainingid)
            ->get();
        return view('backend.officeorder.ofcorder.applicationSecurity1', compact('officeorders'));
    }

    public function download2($trainingid)
    {
        $officeorders = DB::table('officeorder')
            ->join('users', 'officeorder.userid', '=', 'users.id')
            ->join('designations', 'officeorder.designationid', '=', 'designations.id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('crttrainings', 'officeorder.training_id', '=', 'crttrainings.id')
            ->select('officeorder.signing_authority as signid', 'users.first_name as fname', 'users.last_name as lname', 'users.email as email', 'designations.designation as designation', 'officeorder.empcode as empcode', 'states.state as statename', 'officeorder.created_at as generationdate', 'crttrainings.start_date as sdate', 'crttrainings.end_date as edate')
            ->where('officeorder.training_id', $trainingid)
            ->get();
        return view('backend.officeorder.ofcorder.applicationSecurity2', compact('officeorders'));
    }

    public function download3($trainingid)
    {
        $officeorders = DB::table('officeorder')
            ->join('users', 'officeorder.userid', '=', 'users.id')
            ->join('designations', 'officeorder.designationid', '=', 'designations.id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('crttrainings', 'officeorder.training_id', '=', 'crttrainings.id')
            ->select('officeorder.signing_authority as signid', 'users.first_name as fname', 'users.last_name as lname', 'users.email as email', 'designations.designation as designation', 'officeorder.empcode as empcode', 'states.state as statename', 'officeorder.created_at as generationdate', 'crttrainings.start_date as sdate', 'crttrainings.end_date as edate')
            ->where('officeorder.training_id', $trainingid)
            ->get();
        return view('backend.officeorder.ofcorder.applicationSecurity3', compact('officeorders'));
    }



    /**
     * Get office order details for mail
     */
    public function getOfficeorderDetails(OfficeOrder $officeOrder)
    {

        $data = array();
        $officeorderCandidate = DB::table('office_orders')
            ->join('office_order_user', 'office_orders.id', '=', 'office_order_user.office_order_id')
            ->join('users', 'office_order_user.user_id', '=', 'users.id')
            ->select('users.id', 'users.email')
            ->where('office_order_user.action', '1')
            ->where('office_orders.id', $officeOrder->id)
            ->orderBy('users.emp_code')
            // ->groupBy('empcode')
            ->pluck('email', 'id');


        $officeorderCandidateId = DB::table('office_orders')
            ->join('office_order_user', 'office_orders.id', '=', 'office_order_user.office_order_id')
            ->join('users', 'office_order_user.user_id', '=', 'users.id')
            ->select('users.id', 'users.email')
            ->where('office_order_user.action', '1')
            ->where('office_orders.id', $officeOrder->id)
            ->orderBy('users.emp_code')
            // ->groupBy('empcode')
            ->pluck('id');



        $usersign = Sign::join('users', 'users.id', 'signs.officer_id')
            ->where('signs.track_id', $officeOrder->training->track_id)
            ->where('signs.office_id', auth()->user()->userDetails->office_id)
            ->where('signs.status', 1)
            ->pluck('users.email')
            ->toArray();

        //  get details of signing officer
        $sectionOfficer = DB::table('digital_user_details')
            ->join('users', 'users.emp_code', 'digital_user_details.empcode')
            ->select('digital_user_details.empcode', 'digital_user_details.fullname', 'digital_user_details.fullname_hindi', 'digital_user_details.designation', 'digital_user_details.designation_hindi', 'digital_user_details.stdcode', 'digital_user_details.contactno')
            ->where('users.id', $officeOrder->signing_authority)
            ->first();
        // $hog=DigitalUserDetails::where('id',$officeOrder->login_userid)->pluck('id','');
        $data['officeorderCandidate'] = $officeorderCandidate;
        // $data['hog']=$hog;
        //$data['hod']=$hod;
        $data['signUser'] = $usersign;
        // get  coordinator 
        $coordinators = $officeOrder->training->coordinators->where('internalexternal', 0)->pluck('emp_code')->toArray();
        $coordinators_email = DigitalUserDetails::select('hog_email as hogEmail', 'hod_email as hodEmail', 'email as coordinator_email')
            ->whereIn('empcode', $coordinators)
            ->get();

        $externalCoordinator =   $officeOrder->training->coordinators->where('internalexternal', 1)->pluck('faculty_id')->toArray();
        $externalFaculty = Faculty::select('email')->whereIn('id', $externalCoordinator)->get();

        $usersOfficeId = UserDetails::whereIn('user_id', $officeorderCandidateId)->pluck('office_id');
        $stateIds = Locations::whereIn('id', $usersOfficeId)->whereNot('state_id', 44)->pluck('state_id');
        // get State Training coordinator 
        $stateAdminId = UserTrack::whereIn('state_id', $stateIds)->pluck('user_id');
        //  get State Training Coordinator Email Id 
        $stateTrainingCoordinatorEmail = User::whereIn('id', $stateAdminId)->pluck('email');

        $stateAdminRM = UserDetails::whereIn('user_id', $stateAdminId)->pluck('reportingmanager_id');
        // SIO list 
        $UserSIOEmailIds = EmpUserFunction::whereIn('empcode', $stateAdminRM)->where('function_as_id', 6)->pluck('email');

        /// Master mail
        $masterMailAll = TrainingOfficeOrderMasterMail::where('status', 1)->get();
        $mastetMailEmpcode = $masterMailAll->whereNotNull('emp_code')->pluck('emp_code');
        $mastetOnlyMail = $masterMailAll->whereNull('emp_code')->pluck('email');
        $masterMails = User::whereIn('emp_code', $mastetMailEmpcode)->where('active', 1)->pluck('email');
        $msterAllmails = $masterMails->merge($mastetOnlyMail);

        // get reporting officers of candidates 
        $reportingmanagerId = UserDetails::whereIn('user_id', $officeorderCandidateId)->pluck('reportingmanager_id')->toArray();
        $empcodeDg = EmpUserFunction::whereIn('empcode', $reportingmanagerId)->where('function_as_id', 9)->pluck('empcode')->toArray();
        $reportingmanagerEmailId = User::where(function ($q) use ($empcodeDg, $reportingmanagerId) {
            $q->whereIn('emp_code', $reportingmanagerId);
            $q->WhereNotIn('emp_code', $empcodeDg);
        })
            ->pluck('email')->toArray();



        $cc = array();
        // $cc[] = 'dg@nic.in';
        foreach ($msterAllmails as $allmail => $mail) {
            $cc[] = $mail;
        }
        foreach ($coordinators_email as $cemail) {

            $cc[] = $cemail->coordinator_email;
        }
        // $cc[] = $cemail->hogEmail;
        // $cc[] = $cemail->hodEmail;
        foreach ($usersign as $sign => $email) {
            $cc[] = $email;
        }
        // External Coordinators
        foreach ($externalFaculty as $external) {
            $cc[] = $external->email;
        }

        // $cc[] = 'sio-list@lsmgr.nic.in';
        // $cc[] = 'ddo-list@lsmgr.nic.in';
        // $cc[] = 'nic-protocol@nic.in';
        foreach ($reportingmanagerEmailId as $manger => $mailid) {
            $cc[] = $mailid;
        }
        //  State Training Coordinator
        foreach ($stateTrainingCoordinatorEmail as $stcMail) {
            $cc[] = $stcMail;
        }
        //  SIO
        foreach ($UserSIOEmailIds as $sio) {
            $cc[] = $sio;
        }
        // $data['cc'] = $cc;
        $ccEmails = array_unique($cc);
        $data['cc'] = $ccEmails;
        $data['officeOrder'] = $officeOrder->id;
        $duration_hindi = Carbon::parse($officeOrder->training->start_date)->format('d-m-Y') . ' से ' . Carbon::parse($officeOrder->training->end_date)->format('d-m-Y');
        $duration = Carbon::parse($officeOrder->training->start_date)->format('d-m-Y') . ' to ' . Carbon::parse($officeOrder->training->end_date)->format('d-m-Y');
        $venue = $officeOrder->training->venue->address;
        $venue_hindi = $officeOrder->training->venue->venue_address_hindi;
        // $data['subject'] = $duration_hindi . ' के दौरान ' . $venue_hindi . ' में "' . $officeOrder->training->title_hindi . '" आवासीय प्रशिक्षण कार्यक्रम में भाग लेने के लिए कार्यालय आदेश/ Office Order to attend the Residential Training on "' . $officeOrder->training->title . '" at ' . $venue . ', during ' . $duration;
        if ($officeOrder->training->track_id == 5) :
            $data['subject'] = Carbon::parse($officeOrder->training->start_date)->format('d-m-Y') . ' को ' . $venue . ' में "' . $officeOrder->training->title_hindi . '" प्रशिक्षण कार्यक्रम में भाग लेने के लिए कार्यालय आदेश/ Office Order to attend the Training on "' . $officeOrder->training->title . '" at ' . $venue . ', on ' . Carbon::parse($officeOrder->training->start_date)->format('d-m-Y');
        else:
            $data['subject'] = $duration_hindi . ' के दौरान ' . $venue_hindi . ' में "' . $officeOrder->training->title_hindi . '" आवासीय प्रशिक्षण कार्यक्रम में भाग लेने के लिए कार्यालय आदेश/ Office Order to attend the Residential Training on "' . $officeOrder->training->title . '" at ' . $venue . ', during ' . $duration;
        endif;
        if ($officeOrder->training->track_id == 1) :
            $data['trackcopy'] = 'प्रौद्योगिकी विकास कार्यक्रम / Technology Development Program';
            $trackcopy  = 'प्रौद्योगिकी विकास कार्यक्रम / Technology Development Program';
        else :
            $trackcopy = 'प्रबंधन विकास कार्यक्रम / Management Development Program';
        endif;
        $track = $officeOrder->training->track_id;
        $fileName = route('admin.officeorderdocument.document', ['document' => $officeOrder->training->officeOrderDocument->id]);
        $data['attchedOfficerOrder'] = '<a href="' . $fileName . '" download="' . $officeOrder->training->title . '.pdf">' . $officeOrder->training->title . '.pdf</a>';
        $data['editor'] = view('backend.officeorder.email.officeOrderEmailTemplate', compact('trackcopy', 'sectionOfficer', 'track'))->render();
        // return json_encode($data);
        return response()->json($data);
    }


    ////  Officer Order  Send mail
    public function sendOfficeOrderMail(Request $request)
    {

        $data = array();
        $officeOrder = OfficeOrder::findOrFail($request->office_order_id);
        // get  coordinator 
        $coordinators = $officeOrder->training->coordinators->where('internalexternal', 0)->pluck('emp_code')->toArray();
        $coordinators_email = DigitalUserDetails::select('hog_email as hogEmail', 'hod_email as hodEmail', 'email as coordinator_email')
            ->whereIn('empcode', $coordinators)
            ->get();

        $usersign = Sign::join('users', 'users.id', 'signs.officer_id')
            ->where('signs.track_id', $officeOrder->training->track_id)
            ->where('signs.office_id', auth()->user()->userDetails->office_id)
            ->where('signs.status', 1)
            ->pluck('users.email')
            ->toArray();

        $externalCoordinator =   $officeOrder->training->coordinators->where('internalexternal', 1)->pluck('faculty_id')->toArray();
        $externalFaculty = Faculty::select('email')->whereIn('id', $externalCoordinator)->get();

        $attachedFile = $officeOrder->training->officeOrderDocument->file_name;
        //$attachedFile = route('admin.officeorderdocument.document', ['document' => $officeOrder->training->officeOrderDocument->id]);

        $subject = $request->subject; //  subject
        $cc = array_filter(explode(";", $request->cc));  // cc
        $recipient = array_filter(explode(";", $request->email));  // to
        //    $recipient=implode(",",$to);
        //    print_r($recipient);
        //    die();     
        //    dd($to, $cc);
        ////    office order users

        $recipients = OfficeOrder::join('office_order_user', 'office_orders.id', '=', 'office_order_user.office_order_id')
            ->join('users', 'office_order_user.user_id', '=', 'users.id')
            ->select('users.id', 'users.email')
            ->where('office_order_user.action', '1')
            ->where('office_orders.id', $officeOrder->id)
            ->orderBy('users.emp_code')
            // ->groupBy('empcode')
            ->pluck('email')
            ->toArray();

        // $recipients = ['vidya.kosh@nic.in'];
        //$recipients = array_filter(explode(";",$request->email));

        //$recipient ='vidya.kosh@nic.in';
        $content = $request->editor_details;


        $filePath = Storage::disk('custom_storage')->path('office_order_file/' . $officeOrder->training->officeOrderDocument->year . '/');
        $attachedFileName = $officeOrder->training->title . '.pdf';
        // foreach ($recipients as $recipient) {
        //  officer order mail with attached


        if ($officeOrder->training->track_id == 5) {
            $attachedFiles = [];
            //1)  office Order
            $attachedFilePath = $filePath . $attachedFile;
            ////  2)   attendence sheet
            // dd($request->oie_attachedAttendanceSheet,$request->oie_attachedParticipantsSheet);
            $fileAttendancePath = Storage::disk('custom_storage')->path('office_order_file/imp_instructions_day.pdf');
            ////  3)  Participants list
            $fileParticipantsPath = Storage::disk('custom_storage')->path('office_order_file/training_schedule.docx');
            // Check if the file exists before adding it
            if (file_exists($attachedFilePath)) {
                $attachedFiles[] = [
                    'file' => $attachedFilePath,
                    'options' => [
                        'as' => $attachedFileName,
                        'mime' => 'application/pdf',
                    ],
                ];
            } else {
                \Log::error('Attachment file not found: ' . $attachedFilePath);
            }
            if (file_exists($fileAttendancePath)) {
                $attachedFiles[] = [
                    'file' => $fileAttendancePath,
                    'options' => [
                        'as' => 'imp_instructions_day',
                        'mime' => 'application/pdf',
                    ],
                ];
            } else {
                \Log::error('Attendance sheet file not found: ' . $fileAttendancePath);
            }
            if (file_exists($fileParticipantsPath)) {
                $attachedFiles[] = [
                    'file' => $fileParticipantsPath,
                    'options' => [
                        'as' => 'training_schedule.docx',
                        'mime' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    ],
                ];
            } else {
                \Log::error('Attendance sheet file not found: ' . $fileParticipantsPath);
            }

            Mail::to($recipient)
                ->cc($cc)
                ->queue(new MultipleAttachedEmail($subject, $content, $attachedFiles));
        } else {
            Mail::to($recipient)
                ->cc($cc)
                ->queue(new OfficeOrderEmail($subject, $content, $attachedFile, $attachedFileName, $filePath));
            // }
        }
        $notselectedUsers = $officeOrder?->training?->tabtrainingstatus()?->where('role_id', 2)->whereIn('status', [3, 4])->pluck('user_id')->toArray();
        $sectionOfficer = DB::table('digital_user_details')
            ->join('users', 'users.emp_code', 'digital_user_details.empcode')
            ->select('digital_user_details.empcode', 'digital_user_details.fullname', 'digital_user_details.fullname_hindi', 'digital_user_details.designation', 'digital_user_details.designation_hindi', 'digital_user_details.stdcode', 'digital_user_details.contactno')
            ->where('users.id', $officeOrder->signing_authority)
            ->first();

        $duration_hindi = Carbon::parse($officeOrder->training->start_date)->format('d-m-Y') . ' से ' . Carbon::parse($officeOrder->training->end_date)->format('d-m-Y');
        $duration = Carbon::parse($officeOrder->training->start_date)->format('d-m-Y') . ' to ' . Carbon::parse($officeOrder->training->end_date)->format('d-m-Y');
        $venue = $officeOrder->training->venue->address;
        $venue_hindi = $officeOrder?->training?->venue?->venue_address_hindi;
        $subjectns = $duration_hindi . ' के दौरान ' . $venue_hindi . ' में "' . $officeOrder->training->title_hindi . '/" Training on "' . $officeOrder->training->title . '" at ' . $venue . ', during ' . $duration;

        $masterMailAll = TrainingOfficeOrderMasterMail::where('status', 1)->get();
        $mastetMailEmpcode = $masterMailAll->whereNotNull('emp_code')->pluck('emp_code');
        // $mastetOnlyMail = $masterMailAll->whereNull('emp_code')->pluck('email');
        $masterMails = User::whereIn('emp_code', $mastetMailEmpcode)->where('active', 1)->pluck('email');

        ////     Send mail not selected users
        /* if(!empty($notselectedUsers)){
            $getNotselectedUerMail=User::whereIn('id',$notselectedUsers)->where('active',1)->pluck('email')->toArray();  
                    
             $contentns=view('backend.officeorder.email.notShortlistedEmailTemplate',['sectionOfficer'=>$sectionOfficer])->render();
            //  print_r($getNotselectedUerMail);
            //  print_r($contentns);
            //  print_r($subjectns);
            //         die();
            // $getNotselectedUerMail='vidya.kosh@nic.in'; 
            //    mail for not selected in the training 
             Mail::to($getNotselectedUerMail)
             ->cc($masterMails)
             ->queue(new MailReportingOfficer($contentns,$subjectns));   
            } */
        $officeOrder->update(['mail_status' => 1]);
        $data['status'] = true;
        echo json_encode($data);
    }


    ////   get Details  for Corrigendum mail 
    public function getCorrigendumDetails(Corrigendum $corrigendum)
    {

        $corrigendumDirpath = $corrigendum->corrigendumUpload->year;
        $officerOrderDirpath = $corrigendum->training->officeOrderDocument->year;

        $data = array();
        $filePathCorrigendum = Storage::disk('custom_storage')->path('corrigendum_file/' . $corrigendumDirpath . '/');
        $filePathOfficeOrder = Storage::disk('custom_storage')->path('office_order_file/' . $officerOrderDirpath . '/');

        // $filePathCorrigendum = Storage::disk('custom_storage')->path('corrigendum_file/');
        // $filePathOfficeOrder = Storage::disk('custom_storage')->path('office_order_file/');

        $corrigendumUsers = CorrigendumUser::where('corrigendum_id', $corrigendum->id)->pluck('user_id', 'id');
        $training = $corrigendum->training;
        $officeOrderUsers = $corrigendum->training->officeOrder->users()->pluck('user_id');
        $attachedFile1 = $corrigendum->training->officeOrderDocument->file_name;
        $files[] = $filePathOfficeOrder . $attachedFile1;
        ////   get second last corrigendum 
        $secondlastcorrigendum = Corrigendum::where('office_order_id', $corrigendum->office_order_id)->where('id', '<', $corrigendum->id)->orderBy('id', 'desc')->take(1)->pluck('id')->toArray();
        $getLastcorrigendum = Corrigendum::where('office_order_id', $corrigendum->office_order_id)->where('id', '<', $corrigendum->id)->orderBy('id', 'desc')->pluck('id');

        if ($corrigendum->template_action_status == 1) {
            $countCorrigendum = $training->officeOrder->corrigendum()->where('id', '<', $corrigendum->id)->where('template_action_status', 1)->latest()->pluck('id')->count();
            ++$countCorrigendum;
        } else {
            $countCorrigendum = $training->officeOrder->corrigendum()->where('id', '<', $corrigendum->id)->whereIn('template_action_status', [3, 2])->latest()->pluck('id')->count();
            ++$countCorrigendum;
        }

        if (!empty($secondlastcorrigendum)) {   //  check second last corrigendum
            $officeOrderUsers = CorrigendumUser::where('corrigendum_id', $secondlastcorrigendum)->pluck('user_id'); //lastcorrigendumUsers
            $last_template_action = Corrigendum::where('id', $secondlastcorrigendum)->pluck('template_action_status')->last();
            $firstCorrigendum1 = Corrigendum::with('corrigendumUpload')->whereIn('id', $getLastcorrigendum)->get();
            foreach ($firstCorrigendum1 as $document) {

                $files[] = $filePathCorrigendum . $document->corrigendumUpload->file_name;
            }
        }
        $firstUsers = $officeOrderUsers->diff($corrigendumUsers);
        $secondUsers = $corrigendumUsers->diff($officeOrderUsers);
        $finalUsers = $secondUsers->union($firstUsers);
        $officeorderCandidate = User::select('users.id', 'users.email')
            ->whereIn('id', $finalUsers)
            ->orderBy('users.emp_code')
            ->pluck('email', 'id');
        $data['officeorderCandidate'] = $officeorderCandidate;


        // get  coordinator 
        $coordinators = $corrigendum->training->coordinators->where('internalexternal', 0)->pluck('emp_code')->toArray();
        $coordinators_email = DigitalUserDetails::select('hog_email as hogEmail', 'hod_email as hodEmail', 'email as coordinator_email')
            ->whereIn('empcode', $coordinators)
            ->get();

        $externalCoordinator =  $corrigendum->training->coordinators->where('internalexternal', 1)->pluck('faculty_id')->toArray();
        $externalFaculty = Faculty::select('email')->whereIn('id', $externalCoordinator)->get();

        $usersign = Sign::join('users', 'users.id', 'signs.officer_id')
            ->where('signs.track_id', $corrigendum->training->track_id)
            ->where('signs.office_id', auth()->user()->userDetails->office_id)
            ->where('signs.status', 1)
            ->pluck('users.email')
            ->toArray();

        //  get details of signing officer
        $sectionOfficer = DB::table('digital_user_details')
            ->join('users', 'users.emp_code', 'digital_user_details.empcode')
            ->select('digital_user_details.empcode', 'digital_user_details.fullname', 'digital_user_details.fullname_hindi', 'digital_user_details.designation', 'digital_user_details.designation_hindi', 'digital_user_details.stdcode', 'digital_user_details.contactno')
            ->where('users.id', $corrigendum->signing_authority_id)
            ->first();

        //  // get reporting officers of candidates 
        //  $reportingmanagerId=UserDetails::whereIn('user_id',$finalUsers)->pluck('reportingmanager_id')->toArray();
        //  // check reporting officer is DG
        //  $empcodeDg=EmpUserFunction::whereIn('empcode',$reportingmanagerId)->where('function_as_id',9)->pluck('empcode')->toArray();

        // //  $reportingmanagerEmailId=User::whereIn('emp_code',$reportingmanagerId)->pluck('email')->toArray();

        //  $reportingmanagerEmailId=User::where(function($q) use ($empcodeDg,$reportingmanagerId){
        //     $q->whereIn('emp_code',$reportingmanagerId);
        //     $q->WhereNotIn('emp_code',$empcodeDg);
        //     });



        $usersOfficeId = UserDetails::whereIn('user_id', $finalUsers)->pluck('office_id');
        $stateIds = Locations::whereIn('id', $usersOfficeId)->whereNot('state_id', 44)->pluck('state_id');
        // get State Training coordinator 
        $stateAdminId = UserTrack::whereIn('state_id', $stateIds)->pluck('user_id');
        //  get State Training Coordinator Email Id 

        $stateTrainingCoordinatorEmail = User::whereIn('id', $stateAdminId)->pluck('email');

        $stateAdminRM = UserDetails::whereIn('user_id', $stateAdminId)->pluck('reportingmanager_id');
        // SIO list 
        $UserSIOEmailIds = EmpUserFunction::whereIn('empcode', $stateAdminRM)->where('function_as_id', 6)->pluck('email');

        // get reporting officers of candidates 
        $reportingmanagerId = UserDetails::whereIn('user_id', $finalUsers)->pluck('reportingmanager_id')->toArray();
        $empcodeDg = EmpUserFunction::whereIn('empcode', $reportingmanagerId)->where('function_as_id', 9)->pluck('empcode')->toArray();
        $reportingmanagerEmailId = User::where(function ($q) use ($empcodeDg, $reportingmanagerId) {
            $q->whereIn('emp_code', $reportingmanagerId);
            $q->WhereNotIn('emp_code', $empcodeDg);
        })
            ->pluck('email')->toArray();

        /// Master mail
        $masterMailAll = TrainingOfficeOrderMasterMail::where('status', 1)->get();
        $mastetMailEmpcode = $masterMailAll->whereNotNull('emp_code')->pluck('emp_code');
        $mastetOnlyMail = $masterMailAll->whereNull('emp_code')->pluck('email');
        $masterMails = User::whereIn('emp_code', $mastetMailEmpcode)->where('active', 1)->pluck('email');
        $msterAllmails = $masterMails->merge($mastetOnlyMail);

        $cc = array();
        //  $cc[] = 'dg@nic.in';
        //  dd($coordinators_email);
        ///  Internal Coordinators

        foreach ($msterAllmails as $allmail => $mail) {
            $cc[] = $mail;
        }
        foreach ($coordinators_email as $cemail) {

            $cc[] = $cemail->coordinator_email;
        }
        // $cc[] = $cemail->hogEmail;
        //     $cc[] = $cemail->hodEmail;
        foreach ($usersign as $sign => $email) {
            $cc[] = $email;
        }
        // External Coordinators
        // dd($externalFaculty);
        foreach ($externalFaculty as $external => $email) {
            $cc[] = $email->email;
        }
        // $cc[] = 'sio-list@lsmgr.nic.in';
        // $cc[] = 'ddo-list@lsmgr.nic.in';
        // $cc[] = 'nic-protocol@nic.in';
        foreach ($reportingmanagerEmailId as $manger => $mailid) {
            $cc[] = $mailid;
        }

        //  SIO
        foreach ($UserSIOEmailIds as $sio) {
            $cc[] = $sio;
        }
        $ccEmails = array_unique($cc);
        $data['cc'] = $ccEmails;
        $data['corrigendum'] = $corrigendum->id;
        if ($corrigendum->template_action_status == 1) {
            $templateName = "Addendum";
            $templateNameHindi = "परिशिष्ट";
        } else {
            $templateName = "Corrigendum";
            $templateNameHindi = "शुद्धिपत्र";
        }

        $duration_hindi = Carbon::parse($corrigendum->training->start_date)->format('d-m-Y') . ' से ' . Carbon::parse($corrigendum->training->end_date)->format('d-m-Y');
        $duration = Carbon::parse($corrigendum->training->start_date)->format('d-m-Y') . ' to ' . Carbon::parse($corrigendum->training->end_date)->format('d-m-Y');
        $venue = $corrigendum->training->venue->address;
        $venue_hindi = $corrigendum->training->venue->venue_address_hindi;
        $data['subject'] = $templateName . ' ' . $countCorrigendum . ': ' . $duration_hindi . ' के दौरान ' . $venue_hindi . ' में "' . $corrigendum->training->title_hindi . '" आवासीय प्रशिक्षण कार्यक्रम में भाग लेने के लिए कार्यालय आदेश/ Office Order to attend the Residential Training on "' . $corrigendum->training->title . '" at ' . $venue . ', during ' . $duration;

        if ($corrigendum->training->track_id == 1) :
            $data['trackcopy'] = 'प्रौद्योगिकी विकास कार्यक्रम / Technology Development Program';
            $trackcopy  = 'प्रौद्योगिकी विकास कार्यक्रम / Technology Development Program';
        else :
            $trackcopy = 'प्रबंधन विकास कार्यक्रम / Management Development Program';
        endif;
        // $fileName=route('admin.corrigendumdocument.document', ['corrigendumDoc' => $corrigendum->corrigendumUpload ?? '#']);


        $pdfMerger = new PDFMergerService;


        $files[] = $filePathCorrigendum . $corrigendum->corrigendumUpload->file_name;
        $newFileName = $corrigendum->training->id . '_' . auth()->user()->id . '_' . time() . '_' . $countCorrigendum . ".pdf";
        $outputPath = $filePathCorrigendum . $newFileName;
        $data['newFileName'] = $newFileName;
        $mergeFilePath =  $corrigendumDirpath . '/' . $newFileName;
        $revFiles = array_reverse($files);
        //    print_r($revFiles);
        //    print_r($outputPath);
        //     die();
        //   Merge File
        $pdfMerger->mergePDFs($revFiles, $outputPath);
        // new Library not working
        // $pdfMerger->mergePdfNew($revFiles, $outputPath);

        $fileName = route('admin.officeorder.get.doc', ['year' => $corrigendumDirpath, 'file_name' => $newFileName ?? '#']);
        $data['attchedOfficerOrder'] = '<a href="' . $fileName . '" download="' . $corrigendum->training->title . '.pdf">' . $corrigendum->training->title . '.pdf</a>';
        $data['editor'] = view('backend.officeorder.email.corrigendumEmailTemplate', compact('trackcopy', 'templateName', 'templateNameHindi', 'countCorrigendum', 'sectionOfficer'))->render();
        return response()->json($data);
        // return json_encode($data);
    }


    ////  Corrigendum  Send mail
    public function sendCorrigendumMail(Request $request)
    {

        $data = array();
        $corrigendum = Corrigendum::findOrFail($request->corrigendum_id);
        // get  coordinator 
        $coordinators = $corrigendum->training->coordinators->where('internalexternal', 0)->pluck('emp_code')->toArray();
        $coordinators_email = DigitalUserDetails::select('hog_email as hogEmail', 'hod_email as hodEmail', 'email as coordinator_email')
            ->whereIn('empcode', $coordinators)
            ->get();

        $externalCoordinator =  $corrigendum->training->coordinators->where('internalexternal', 1)->pluck('faculty_id')->toArray();
        $externalFaculty = Faculty::select('email')->whereIn('id', $externalCoordinator)->get();

        $usersign = Sign::join('users', 'users.id', 'signs.officer_id')
            ->where('signs.track_id', $corrigendum->training->track_id)
            ->where('signs.office_id', auth()->user()->userDetails->office_id)
            ->where('signs.status', 1)
            ->pluck('users.email')
            ->toArray();
        $corrigendumDirpath = $corrigendum->corrigendumUpload->year;
        $officerOrderDirpath = $corrigendum->training->officeOrderDocument->year;
        $filePathCorrigendum = Storage::disk('custom_storage')->path('corrigendum_file/' . $corrigendumDirpath . '/');
        $filePathOfficeOrder = Storage::disk('custom_storage')->path('office_order_file/' . $officerOrderDirpath . '/');


        // $filePathCorrigendum = Storage::disk('custom_storage')->path('corrigendum_file/');
        // $filePathOfficeOrder = Storage::disk('custom_storage')->path('office_order_file/');

        //// corrigendum users   
        $corrigendumUsers = CorrigendumUser::where('corrigendum_id', $corrigendum->id)->pluck('user_id');
        $training = $corrigendum->training;
        $officeOrderUsers = $corrigendum->training->officeOrder->users()->pluck('user_id');
        $officeOrderDir = $corrigendum->training->officeOrder->year;
        // $officeOrder= OfficeOrder::find($corrigendum->training->officeOrder->id);
        $attachedFile1 = $corrigendum->training->officeOrderDocument->file_name;
        $files[] = $filePathOfficeOrder . $attachedFile1;
        // $secondlastcorrigendum = $training->officeOrder->corrigendum()->where('id','<',$corrigendum->id)->latest()->skip(1)->take(1)->pluck('id')->toArray();
        // $secondlastcorrigendum = $training->officeOrder->corrigendum()->where('id','<',$corrigendum->id)->latest()->take(1)->pluck('id')->toArray();
        $secondlastcorrigendum = Corrigendum::where('office_order_id', $corrigendum->office_order_id)->where('id', '<', $corrigendum->id)->orderBy('id', 'desc')->take(1)->pluck('id')->first();
        $getLastcorrigendum = Corrigendum::where('office_order_id', $corrigendum->office_order_id)->where('id', '<', $corrigendum->id)->orderBy('id', 'desc')->pluck('id');

        //    $secondlastcorrigendum=Corrigendum::where('office_order_id',$corrigendum->office_order_id)->where('id','<',$corrigendum->id)->orderBy('id', 'desc')->take(1)->first();

        if ($corrigendum->template_action_status == 1) {
            $countCorrigendum = $training->officeOrder->corrigendum()->where('id', '<', $corrigendum->id)->where('template_action_status', 1)->latest()->pluck('id')->count();
            ++$countCorrigendum;
        } else {
            $countCorrigendum = $training->officeOrder->corrigendum()->where('id', '<', $corrigendum->id)->whereIn('template_action_status', [3, 2])->latest()->pluck('id')->count();
            ++$countCorrigendum;
        }

        if (!empty($secondlastcorrigendum)) {   //  check second last corrigendum
            // $firstCorrigendum1= Corrigendum::findMany($getLastcorrigendum); 
            $firstCorrigendum1 = Corrigendum::with('corrigendumUpload')->whereIn('id', $getLastcorrigendum)->get();

            $officeOrderUsers = CorrigendumUser::where('corrigendum_id', $secondlastcorrigendum)->pluck('user_id'); //lastcorrigendumUsers
            $last_template_action = Corrigendum::where('id', $secondlastcorrigendum)->pluck('template_action_status')->last();
            // $attachedFile1 = $firstCorrigendum1->corrigendumUpload->file_name; 
            foreach ($firstCorrigendum1 as $document) {

                $files[] = $filePathCorrigendum . $document->corrigendumUpload->file_name;
            }
        }

        $firstUsers = $officeOrderUsers->diff($corrigendumUsers);
        $secondUsers = $corrigendumUsers->diff($officeOrderUsers);
        $finalUsers = $firstUsers->union($secondUsers);

        $CorrigendumCandidates = User::select('users.id', 'users.email')
            ->whereIn('id', $finalUsers)
            ->orderBy('users.emp_code')
            // ->groupBy('empcode')
            ->pluck('email', 'id');

        $files[] = $filePathCorrigendum . $corrigendum->corrigendumUpload->file_name;

        //  subject
        $subject = $request->subject;
        $cc = array_filter(explode(";", $request->cc));  // cc
        // $recipients = ['vidya.kosh@nic.in'];
        $recipients = array_filter(explode(";", $request->email));
        $content = $request->editor_details;

        $newFileName = $request->newfile;

        $outputPath = $filePathCorrigendum . $newFileName;


        // $pdfMerger->mergePDFs($files, $outputPath);
        $attachedFile = $newFileName;
        $attachedFileName = $corrigendum->training->title . '.pdf';
        // foreach ($recipients as $recipient) {
        // print_r($filePathCorrigendum);
        // print_r('hello');
        // print_r($attachedFile);
        // die();
        Mail::to($recipients)
            ->cc($cc)
            ->queue(new OfficeOrderEmail($subject, $content, $attachedFile, $attachedFileName, $filePathCorrigendum));
        // }

        if (file_exists($outputPath)) {
            // Delete the file
            // Storage::delete($outputPath);
            // $file=Storage::disk('custom_storage');
            // $file::delete($outputPath);
            // $delete=$file->delete($outputPath);
            // dd($delete);
            // $delete = unlink($outputPath);
            // if ($delete) {
            $corrigendum->update(['mail_status' => 1]);
            $data['status'] = true;
            // } else {
            //     $data['status'] = false;
            // }
        } else {
            $data['status'] = false;
        }

        // echo json_encode($data);
        return response()->json($data);
    }

    public function eSignStoreOfficeOrder(Request $request, PdfService $pdfService)
    {
        // Validate request
        $request->validate([
            'training_id' => 'required|integer|exists:crttrainings,id',
        ]);
        $training = Crttraining::findorfail((int)$request->training_id);
        // Check if related office order exists
        if (!$training->officeorder) {
            return back()->withErrors(['error' => 'Office Order not found for this training.']);
        }
        $editorHtml = $training->officeorder->officeorderlog()->where('final_submit', 1)->pluck('editor_details')->first();
        if (empty($editorHtml)) {
            return back()->withErrors(['error' => 'No final submitted Office Order log found.']);
        }
        $corrigendumDoc = $pdfService->generatePdf($editorHtml, 'office_order_file/temp');

        // Sign XML Services 
        $signXML = $this->esignService->signXml(storage_path() . '/' . $corrigendumDoc,  $training->officeorder->id, 'officeorder');

        // Return the signed XML in a hidden input for form submission
        return view('backend.esign.submit', [
            'signXML' => $signXML,
            'txn' => "999-HDLM-" . now()->format('Ymd') . rand(111111111111, 999999999999),
            'training_id' => $training->officeorder->id,
            'response_url' => env('ESIGN_RESPONSE_URL'),
        ]);
    }
    public function eSignResponseOfficeOrder(Request $request, $officeorder, $authid, PdfEsignService $pdfEsignService)
    {

        try {
            // $training=305;
            $officeorder = Crypt::decrypt($officeorder);
            $authid = Crypt::decrypt($authid);
            UserLoginService::loginById($authid);

            // Ensure 'respon' is present in POST data
            if (!$request->has('respon') || empty($request->input('respon'))) {
                // return view('backend.officeorder.all', compact('financialYear'))->withErrors(['message' => 'No response data received.']);
                return redirect()->route('admin.officeorder.index')->withErrors(['message' => 'No response data received.']);
            }
            $officeorder = OfficeOrder::findOrFail($officeorder); // Automatically throws a 404 error if not found
            $authSignUserName = User::where('id', $officeorder->signing_authority)->pluck('last_name')->first();
            $authSignUserNameHindi = User::where('id', $officeorder->signing_authority)->pluck('name_hindi')->first();
            // $authSignUserName = 'Person Seven Name';
            // Get the URL-encoded data from the POST request
            $urlEncodedData = $request->input('respon');
            $xml = new \SimpleXMLElement($request->input('respon'));
            $certificate = (string)$xml->UserX509Certificate;
            $signatureValue = (string)$xml->Signature->SignatureValue;
            $signedInfo = $xml->Signature->SignedInfo->asXML();
            $decoded_cert = base64_decode($certificate);
            $cert_pem = "-----BEGIN CERTIFICATE-----\n" . chunk_split(base64_encode($decoded_cert), 64, "\n") . "-----END CERTIFICATE-----";
            // Step 3: Parse the certificate using OpenSSL
            $cert_info = openssl_x509_parse($cert_pem);
            if ($cert_info === false) {
                return redirect()->route('admin.officeorder.index')->withErrors(['message' => 'Failed to parse certificate.']);
            }

            // Step 4: Validate the certificate
            if ($cert_info['subject']['CN'] !== $authSignUserName) {
                return redirect()->route('admin.officeorder.index')->withErrors(['message' => 'Certificate does not match the signing authority.']);
            }
            // $this->generateOfficeOrderwithEsign($workorder, $authSignUserName, $authSignUserNameHindi);
            $editorHtml = $officeorder->officeorderlog()->where('final_submit', 1)->pluck('editor_details')->first();
            $dirYear = $officeorder->created_at->year;
            $docPath = "office_order_file/{$dirYear}";
            $filename = "{$officeorder->id}_" . auth()->id() . "_" . time() . ".pdf";
            $pdfEsignService->generateFileWithEsign($editorHtml, $docPath, $filename, $authSignUserName, $authSignUserNameHindi);
            // 7️⃣ Update DB
            OfficeOrderUpload::updateOrCreate(
                ['training_id' => $officeorder->training_id],
                [
                    'file_name' => $filename,
                    'year'      => $dirYear,
                    'created_by' => auth()->id()
                ]
            );
            return redirect()->route('admin.officeorder.index')->with('success', 'Certificate verified successfully');
        } catch (\Exception $e) {

            // return view('backend.workorder.allworkorder', compact('financialYear'))->withErrors(['message' => 'An error occurred: ' . $e->getMessage()]);
            return redirect()->route('admin.officeorder.index')
                //  ->with('success', 'Operation completed.')
                ->withErrors(['message' => 'An error occurred: ' . $e->getMessage()]);
        }
    }



    /////  Esign Corrigendum
    public function eSignStoreCorrigendum(Request $request, PdfService $pdfService)
    {
        // Validate request
        $request->validate([
            'esign_corrigendum_id' => 'required|integer|exists:corrigendums,id',
        ]);

        try {
            $corrigendum = Corrigendum::findOrFail($request->esign_corrigendum_id);

            $editorHtml = $corrigendum->corrigendumlog()
                ->where('final_submit', 1)
                ->pluck('editor_details')
                ->first();

            if (empty($editorHtml)) {
                return back()->withErrors(['error' => 'No final submitted Corrigendum log found.']);
            }

            // Generate PDF (wrap in try-catch because mPDF can throw exceptions)
            try {
                $corrigendumDoc = $pdfService->generatePdf($editorHtml, 'corrigendum_file/temp');
            } catch (\Throwable $e) {
                \Log::error('PDF generation failed', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'corrigendum_id' => $request->esign_corrigendum_id,
                ]);

                return back()->withErrors([
                    'error' => 'Failed to generate Corrigendum PDF. Please check the HTML formatting or try again.',
                ])->withInput();
            }

            // Call eSign XML service
            try {
                $signXML = $this->esignService->signXml(
                    storage_path($corrigendumDoc),
                    $request->esign_corrigendum_id,
                    'corrigendum'
                );
            } catch (\Throwable $e) {
                \Log::error('eSign XML signing failed', [
                    'error' => $e->getMessage(),
                    'corrigendum_id' => $request->esign_corrigendum_id,
                ]);

                return back()->withErrors([
                    'error' => 'Failed to sign the Corrigendum. Please try again later.',
                ])->withInput();
            }

            // Return the signed XML in a hidden input for form submission
            return view('backend.esign.submit', [
                'signXML' => $signXML,
                'txn' => "999-HDLM-" . now()->format('Ymd') . rand(111111111111, 999999999999),
                'training_id' => $request->esign_corrigendum_id,
                'response_url' => env('ESIGN_RESPONSE_URL'),
            ]);
        } catch (\Throwable $e) {
            // Catch any unexpected errors
            \Log::error('Corrigendum eSign process failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors([
                'error' => 'An unexpected error occurred while processing the Corrigendum.',
            ])->withInput();
        }
    }

    public function eSignStoreCorrigendumOld(Request $request, PdfService $pdfService)
    {
        // Validate request
        $request->validate([
            'esign_corrigendum_id' => 'required|integer|exists:corrigendums,id',
        ]);
        $corrigendum = Corrigendum::findorfail($request->esign_corrigendum_id);
        $editorHtml = $corrigendum->corrigendumlog()->where('final_submit', 1)->pluck('editor_details')->first();
        if (empty($editorHtml)) {
            return back()->withErrors(['error' => 'No final submitted Corrigendum log found.']);
        }
        $corrigendumDoc = $pdfService->generatePdf($editorHtml, 'corrigendum_file/temp');

        // Sign XML Services 
        $signXML = $this->esignService->signXml(storage_path() . '/' . $corrigendumDoc, $request->esign_corrigendum_id, 'corrigendum');

        // Return the signed XML in a hidden input for form submission
        return view('backend.esign.submit', [
            'signXML' => $signXML,
            'txn' => "999-HDLM-" . now()->format('Ymd') . rand(111111111111, 999999999999),
            'training_id' => $request->esign_corrigendum_id,
            'response_url' => env('ESIGN_RESPONSE_URL'),
        ]);
    }

    public function eSignResponseCorrigendum(Request $request, $corrigendum, $authid, PdfEsignService $pdfEsignService)
    {

        try {

            $corrigendum = Crypt::decrypt($corrigendum);
            $authid = Crypt::decrypt($authid);
            UserLoginService::loginById($authid);

            // Ensure 'respon' is present in POST data
            if (!$request->has('respon') || empty($request->input('respon'))) {
                // return view('backend.officeorder.all', compact('financialYear'))->withErrors(['message' => 'No response data received.']);
                return redirect()->route('admin.officeorder.index')->withErrors(['message' => 'No response data received.']);
            }
            $corrigendum = Corrigendum::findOrFail($corrigendum); // Automatically throws a 404 error if not found
            $authSignUserName = User::where('id', $corrigendum->signing_authority_id)->pluck('last_name')->first();
            $authSignUserNameHindi = User::where('id', $corrigendum->signing_authority_id)->pluck('name_hindi')->first();
            // $authSignUserName = 'Lavkush Singh';
            // Get the URL-encoded data from the POST request
            $urlEncodedData = $request->input('respon');
            $xml = new \SimpleXMLElement($request->input('respon'));
            $certificate = (string)$xml->UserX509Certificate;
            $signatureValue = (string)$xml->Signature->SignatureValue;
            $signedInfo = $xml->Signature->SignedInfo->asXML();
            $decoded_cert = base64_decode($certificate);
            $cert_pem = "-----BEGIN CERTIFICATE-----\n" . chunk_split(base64_encode($decoded_cert), 64, "\n") . "-----END CERTIFICATE-----";
            // Step 3: Parse the certificate using OpenSSL
            $cert_info = openssl_x509_parse($cert_pem);
            if ($cert_info === false) {
                return redirect()->route('admin.officeorder.index')->withErrors(['message' => 'Failed to parse certificate.']);
            }

            // Step 4: Validate the certificate
            if ($cert_info['subject']['CN'] !== $authSignUserName) {
                return redirect()->route('admin.officeorder.index')->withErrors(['message' => 'Certificate does not match the signing authority.']);
            }
            // $this->generateOfficeOrderwithEsign($workorder, $authSignUserName, $authSignUserNameHindi);
            $editorHtml = $corrigendum->corrigendumlog()->where('final_submit', 1)->pluck('editor_details')->first();
            $dirYear = $corrigendum->created_at->year;
            $docPath = "corrigendum_file/{$dirYear}";
            $filename = "{$corrigendum->id}_" . auth()->id() . "_" . time() . ".pdf";
            $pdfEsignService->generateFileWithEsign($editorHtml, $docPath, $filename, $authSignUserName, $authSignUserNameHindi);
            // 7️⃣ Update DB
            CorrigendumUpload::updateOrCreate(
                ['corrigendum_id' => $corrigendum->id],
                [
                    'office_order_id' => $corrigendum->office_order_id,
                    'file_name' => $filename,
                    'year'      => $dirYear,
                    'created_by' => auth()->id()
                ]
            );
            return redirect()->route('admin.officeorder.index')->with('success', 'Certificate verified successfully');
        } catch (\Exception $e) {

            // return view('backend.workorder.allworkorder', compact('financialYear'))->withErrors(['message' => 'An error occurred: ' . $e->getMessage()]);
            return redirect()->route('admin.officeorder.index')
                //  ->with('success', 'Operation completed.')
                ->withErrors(['message' => 'An error occurred: ' . $e->getMessage()]);
        }
    }

    public function deleteMergeDoc($docname)
    {
        $data = array();
        $filePathCorrigendum = Storage::disk('custom_storage')->path('corrigendum_file/');
        $outputPath = $filePathCorrigendum . $docname;

        if (file_exists($outputPath)) {
            $delete = unlink($outputPath);
            if ($delete) {
                $data['status'] = true;
                $data['msg'] = 'file deleted successfully';
            } else {
                $data['status'] = false;
                $data['msg'] = 'File could not delete';
            }
        } else {
            $data['status'] = false;
            $data['msg'] = 'File does not exists';
        }

        // echo json_encode($data);
        return response()->json($data);
    }


    public function checkPdfVersion($pdfFile)
    {

        if ($pdfFile->isValid()) {
            $pdfPath = $pdfFile->getRealPath();
            $file = fopen($pdfPath, 'r');
            $versionLine = fgets($file); // Read the first line
            fclose($file);
            if (preg_match('/%PDF-(\d\.\d)/', $versionLine, $matches)) {
                $version = floatval($matches[1]);
                // Check if the version is greater than 1.4
                if ($version > 1.4) {
                    return false;
                }
                return true;
            }
        } else {
            return false;
        }

        //         return response()->json([
        //             'success' => true, 
        //             'message' => 'PDF version is acceptable'
        //         ]);
        //     }

        //     // Return error if version format is not found
        //     return response()->json([
        //         'success' => false, 
        //         'message' => 'Unable to determine PDF version'
        //     ]);
        // }

        // return response()->json([
        //     'success' => false, 
        //     'message' => 'Invalid PDF file'
        // ]);

    }


    /**
     * Get Internal External details for office Order mail
     */
    public function getInternalExternalMailDetails(Crttraining $training)
    {
        $data = array();
        ///get  attendence sheet 
        $trainingController = new TrainingController();
        $attendaceHtml = $trainingController->downloadAttendanceHtml($training->id);
        $pdf = Pdf::loadHTML($attendaceHtml);
        $pdf->setPaper('A4', 'landscape')->setOptions([
            'isHtml5ParserEnabled' => true,
            'isPhpEnabled' => true,
            'margin-top' => 10,
            'margin-bottom' => 10,
            'margin-left' => 10,
            'margin-right' => 10,

        ]);
        $pdf->render();
        $attendaceTemName = 'attendance_temp_' . time() . '.pdf';
        // Replace spaces and dashes with underscores
        //$attendaceTemName = preg_replace('/[\s,\-]+/', '_', $attendaceTemName);
        // Ensure lowercase and safe format
        //$attendaceTemName = strtolower($attendaceTemName);
        $relativePath = 'attendance_temp/' . $attendaceTemName;
        Storage::disk('custom_storage')->put($relativePath, $pdf->output());
        // Get absolute path if needed
        $attendaceTempPath = Storage::disk('custom_storage')->path($relativePath);

        // get Participants list file 
        $participants_file = $trainingController->saveParticipantsCsvTemp($training);
        $usersign = Sign::join('users', 'users.id', 'signs.officer_id')
            ->where('signs.track_id', $training->track_id)
            ->where('signs.office_id', auth()->user()->userDetails->office_id)
            ->where('signs.status', 1)
            ->pluck('users.email')
            ->toArray();

        //  get details of signing officer
        $sectionOfficer = DB::table('digital_user_details')
            ->join('users', 'users.emp_code', 'digital_user_details.empcode')
            ->select('digital_user_details.empcode', 'digital_user_details.fullname', 'digital_user_details.fullname_hindi', 'digital_user_details.designation', 'digital_user_details.designation_hindi', 'digital_user_details.stdcode', 'digital_user_details.contactno')
            ->where('users.id', $training->officeOrder->signing_authority)
            ->first();

        $data['signUser'] = $usersign;
        // get  coordinator 
        $coordinators = $training->coordinators->where('internalexternal', 0)->pluck('emp_code')->toArray();
        $cooUid = User::whereIn('emp_code', $coordinators)->pluck('id')->toArray();
        ///  get all user where   officer not belongs to HQ
        $cooUserId = UserDetails::whereNot('office_id', 3)
            ->whereIn('user_id', $cooUid)
            ->pluck('user_id')->toArray();
        $coordinators_email = User::whereIn('id', $cooUserId)->pluck('email')->toarray();
        $externalCoordinator =  $training->coordinators->where('internalexternal', 1)->pluck('faculty_id')->toArray();
        $externalFaculty = Faculty::select('email')->whereIn('id', $externalCoordinator)->get();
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
        foreach ($coordinators_email as $cemail) {
            $ex[] = $cemail;
        }
        // $cc[] = $cemail->hogEmail;
        // $cc[] = $cemail->hodEmail;
        foreach ($usersign as $sign => $email) {
            $cc[] = $email;
        }
        // External Coordinators
        foreach ($externalFaculty as $external) {
            $ex[] = $external->email;
        }
        $ccEmails = array_unique($cc);
        $data['cc'] = $ccEmails;
        $data['officeorderCandidate'] = $ex;
        $data['officeOrder'] = $training->officeOrder->id;
        $duration_hindi = Carbon::parse($training->officeOrder->training->start_date)->format('d-m-Y') . ' से ' . Carbon::parse($training->end_date)->format('d-m-Y');
        $duration = Carbon::parse($training->officeOrder->training->start_date)->format('d-m-Y') . ' to ' . Carbon::parse($training->end_date)->format('d-m-Y');
        $venue = $training->venue->address;
        $venue_hindi = $training->venue->venue_address_hindi;
        $data['subject'] = $duration_hindi . ' के दौरान ' . $venue_hindi . ' में "' . $training->title_hindi . '" आवासीय प्रशिक्षण कार्यक्रम में भाग लेने के लिए कार्यालय आदेश, उपस्थिति पत्र प्रारूप और प्रतिभागियों की सूची/ Office Order, Attendance Sheet Format, and Participant List for the Residential Training on "' . $training->title . '" at ' . $venue . ', during ' . $duration;
        if ($training->track_id == 1) :
            $data['trackcopy'] = 'प्रौद्योगिकी विकास कार्यक्रम / Technology Development Program';
            $trackcopy  = 'प्रौद्योगिकी विकास कार्यक्रम / Technology Development Program';
        else :
            $trackcopy = 'प्रबंधन विकास कार्यक्रम / Management Development Program';
        endif;
        $fileName = route('admin.officeorderdocument.document', ['document' => $training->officeOrderDocument->id]);
        $routeAttendacePath = route('admin.show.dir.file', ['dirname' => 'attendance_temp', 'filename' => $attendaceTemName]);
        $routeParticipantsPath = route('admin.show.dir.file', ['dirname' => 'participants_temp', 'filename' => $participants_file]);
        $data['attendanceFile'] = '<a href="' . $routeAttendacePath . '" download="' . 'Attendance Sheet:' . $training->title . '.pdf">' . 'Attendance Sheet:' . $training->title . '.pdf</a>';
        $data['attachedParticipants'] = '<a  data-routeParticipants="' . $routeParticipantsPath . '" href="' . $routeParticipantsPath . ' "download="' . 'Participants List:' . $training->title . '.csv">' . 'Participants List:' . $training->title . '.csv</a>';
        $data['participantsName'] = $participants_file;
        $data['attendanceFileName'] = $attendaceTemName;
        $data['attchedOfficerOrder'] = '<a href="' . $fileName . '" download="' . $training->title . '.pdf">' . $training->title . '.pdf</a>';
        $data['editor'] = view('backend.officeorder.email.internalExternalEmailTemplate', compact('trackcopy', 'sectionOfficer'))->render();
        return response()->json($data);
    }

    /**
     * Send mail Internal External details for office Order mail
     */

    public function sendOfficeOrderInternalExternalMail(SendMailExternalCoordinatorRequest $request)
    {

        $data = array();
        $data = ['status' => false, 'message' => 'Mail has not been sent due to some circumstances'];
        $officeOrder = OfficeOrder::findOrFail($request->office_order_id);
        $attachedFile = $officeOrder->training->officeOrderDocument->file_name;
        $subject = $request->subject; //  subject
        $cc = array_filter(explode(";", $request->cc));  // cc
        // $cc = 'uma.s@nic.in'; // cc
        $recipients = array_filter(explode(";", $request->email));  // to
        //  $recipient = 'vidya.kosh@nic.in';

        $content = $request->editor_details;
        $filePath = Storage::disk('custom_storage')->path('office_order_file/' . $officeOrder->training->officeOrderDocument->year . '/');
        $attachedFileName = $officeOrder->training->title . '.pdf';
        $attachedFileNameCsv = $officeOrder->training->title . '.csv';
        $batchId = 'batch123';
        $attachedFiles = [];
        //1)  office Order
        $attachedFilePath = $filePath . $attachedFile;
        ////  2)   attendence sheet
        // dd($request->oie_attachedAttendanceSheet,$request->oie_attachedParticipantsSheet);
        $fileAttendancePath = Storage::disk('custom_storage')->path('attendance_temp/' . $request->oie_attached_attendance_sheet);
        ////  3)  Participants list
        $fileParticipantsPath = Storage::disk('custom_storage')->path('participants_temp/' . $request->oie_attached_participants_sheet);
        // Check if the file exists before adding it

        if (file_exists($attachedFilePath)) {
            $attachedFiles[] = [
                'file' => $attachedFilePath,
                'options' => [
                    'as' => $attachedFileName,
                    'mime' => 'application/pdf',
                ],
            ];
        } else {
            \Log::error('Attachment file not found: ' . $attachedFilePath);
        }

        if (file_exists($fileAttendancePath)) {
            $attachedFiles[] = [
                'file' => $fileAttendancePath,
                'options' => [
                    'as' => 'Attendance_Sheet_' . $attachedFileName,
                    'mime' => 'application/pdf',
                ],
            ];
        } else {
            \Log::error('Attendance sheet file not found: ' . $fileAttendancePath);
        }

        if (file_exists($fileParticipantsPath)) {
            $attachedFiles[] = [
                'file' => $fileParticipantsPath,
                'options' => [
                    'as' => 'Participants_list_' . $attachedFileNameCsv,
                    'mime' => 'text/csv',

                ],
            ];
        } else {
            \Log::error('Attendance sheet file not found: ' . $fileParticipantsPath);
        }

        try {
            // Dispatch the job (queue the email and delete files after success)
            SendMailInternalExternalJob::dispatch($recipients, $cc, $subject, $content, $attachedFiles, $fileAttendancePath, $fileParticipantsPath, $officeOrder);
            $data = ['status' => true, 'message' => 'Mails are being sent in batches!'];
        } catch (\Exception $e) {
            Log::error('Mail Sending Error: ' . $e->getMessage());
            $data['message'] = 'Error while sending mail: ' . $e->getMessage();
        }

        return response()->json($data);
    }

    public static function generateOfficerOrderPdf(Crttraining $training)
    {
        $offficeOrdeLog = $training->officeorder->officeorderlog->where('final_submit', 1)->first();
        // $htmlContent = mb_convert_encoding($offficeOrdeLog->editor_details, 'UTF-8', 'UTF-8');
        $htmlContent = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>
       @font-face {
        font-family: "Noto Sans Devanagari";
        src: url("{{ public_path("fonts/lobster/NotoSansDevanagari-Regular.ttf") }}") format("truetype");
    }
    body {
        font-family: "Noto Sans Devanagar", sans-serif;
    }
    </style>
</head>
<body>' . 'Test hindi हिन्दी' . '</body></html>';
        // $htmlContent = mb_convert_encoding($htmlContent, 'UTF-8', 'UTF-8');
        // dd($htmlContent);
        $pdf = FacadePdf::loadHTML($offficeOrdeLog->editor_details, 'UTF-8')->setPaper('a4', 'landscape');
        $pdf->render();
        // $pdf->Image($imageFileName, '', '', 0, 0, '', '', '', true, 300);
        // return $pdf->stream('nic.pdf');
        $filename = $training->id . '_' . auth()->user()->id . '_' . time() . ".pdf";
        $dirYear = $training->officeorder->created_at->year;
        $storagePath = storage_path() . '/office_order_file/' . $dirYear . '/unsigned_' . $filename; // Save in the current year folder
        // Ensure the directory exists
        if (!file_exists(dirname($storagePath))) {
            mkdir(dirname($storagePath), 0777, true);
        }
        $pdf->save($storagePath);
        return $storagePath;
        // return response()->json([
        //     'message' => 'PDF generated successfully!',
        //     'file_path' => $storagePath
        // ]);
    }





    public function deleteTempFile($attendacefile, $participantsfile)
    {
        $attendaceTemp = 'attendance_temp' . '/' . $attendacefile;
        $participantsTemp = 'participants_temp' . '/' . $participantsfile;
        if (!Storage::disk('custom_storage')->exists($attendaceTemp) && !Storage::disk('custom_storage')->exists($participantsTemp)) {
            abort(404);
        }
        $data = array();
        $attendaceTempPath = Storage::disk('custom_storage')->path($attendaceTemp);
        $participantsTempPath = Storage::disk('custom_storage')->path($participantsTemp);
        if (file_exists($attendaceTempPath) && file_exists($participantsTempPath)) {
            $deleteAttendace = unlink($attendaceTempPath);
            $deleteParticipants = unlink($participantsTempPath);
            if ($deleteAttendace && $deleteParticipants) {
                $data['status'] = true;
                $data['msg'] = 'file deleted successfully';
            } else {
                $data['status'] = false;
                $data['msg'] = 'File could not delete';
            }
        } else {
            $data['status'] = false;
            $data['msg'] = 'File does not exists';
        }
        return response()->json($data);
    }
}
