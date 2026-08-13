<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\TestsResult;
use App\Models\GuestUserLogin;
use Auth;
use Carbon\Carbon;
use DB;
use App\Models\Year;
use App\Models\Auth\User;
use App\Models\Crttraining;
use App\Models\States;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Crypt;
class FinancialyearController extends Controller
{

    private $path;

    public function __construct()
    {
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






    public function financialyear()
	{
        $guestUserIPaddress = GuestUserLogin::where('status',1)->pluck('ip_address')->toArray();
        $getState = States::where('status',1)->orderBy('state','asc')->get();
        return view($this->path . '.quicklinks.financialyear',compact('guestUserIPaddress','getState'));
	    
	}

    public function gettrainingcalendar(Request $request){
        $year = $request->query('year');  
        $month = $request->query('month'); 
        $state = $request->query('state');
        [$startYear, $endYear] = explode('-', $year);
         $daysInMonth = Carbon::create($endYear, str_pad($month, 2, '0', STR_PAD_LEFT), 1)->daysInMonth;
        if ($state == "All") {
            $state = "";
        } else {  
            $state = (int)$state;
        }
        $date_data = [];
        $trainingMonthWiseCount = 0;
        $static_month_start_year =[4,5,6,7,8,9,10,11,12];
        $static_month_end_year = [1,2,3];
        for($i=1; $i <= $daysInMonth; $i++){
            if(in_array($month,$static_month_start_year)){
                $Date = $startYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
                $month = str_pad($month, 2, '0', STR_PAD_LEFT);
                $year = $startYear;
            }
            if(in_array($month,$static_month_end_year)){
                $Date = $endYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
                $month = str_pad($month, 2, '0', STR_PAD_LEFT);
                $year = $endYear;
            }
            $startDate = Carbon::createFromDate($year, $month, 1)->toDateString();
            $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->toDateString();
            $query_1 = DB::table('crttrainings')
                ->where(DB::raw("DATE_FORMAT(start_date, '%Y-%m-%d')"), '<=' , $Date)
                ->where(DB::raw("DATE_FORMAT(end_date, '%Y-%m-%d')"), '>=' , $Date);  
            if (!empty($state)) {
                $query_1->where('venue_state_id', $state);
            }
            if(in_array($month,$static_month_start_year)){
                 $date_data[$Date] = $query_1->count();
            }
            if(in_array($month,$static_month_end_year)){
                 $date_data[$Date] = $query_1->count();
            }  
        }
        $trainingMonthWiseCount = $this->countTrainingByMonth($startDate,$endDate,$state);
        return response()->json(['crtdata' => $trainingMonthWiseCount,'date_data' => $date_data]);
    }

    protected function countTrainingByMonth($startDate,$endDate,$state) {
        $query = DB::table('crttrainings')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$startDate, $endDate])->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$startDate, $endDate]);
            });
        if (!empty($state)) {
            $query->where('venue_state_id', $state);
        }
        $trainingCount = $query->count();
        return $trainingCount;
    }

    public function getalltrainingcalendardata(Request $request){
        $year = $request->query('year');  
        $month = $request->query('month'); 
        $state = $request->query('state');
        [$startYear, $endYear] = explode('-', $year);
        $daysInMonth = Carbon::create($endYear, str_pad($month, 2, '0', STR_PAD_LEFT), 1)->daysInMonth;
        if ($state == "All") {
            $state = "";
        } else {
            $state = (int)$state;
        }
        $result = [];
        $static_month_start_year =[4,5,6,7,8,9,10,11,12];
        $static_month_end_year = [1,2,3];
        if(in_array($month,$static_month_start_year)){
            $startDate = $startYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01';
            $endDate = $startYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) .  '-'.$daysInMonth;
        }
        if(in_array($month,$static_month_end_year)){
            $startDate = $endYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01';
            $endDate = $endYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-'.$daysInMonth;
        }
        $query_1 = DB::table('crttrainings')
            ->select(
                'crttrainings.id',
                DB::raw("DATE_FORMAT(crttrainings.lastnominne, '%d-%m-%Y') as lastnominne"),
                'states.state',
                'crttrainings.title',
                'venues.address',
                DB::raw("DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y') as start_date"),
                DB::raw("DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y') as end_date"),
                'crttrainings.status',
                'crttrainings.nomination_required'
            )
            ->leftJoin('states', 'crttrainings.state_id', '=', 'states.id')
            ->leftJoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->whereIn('crttrainings.status',[1,2])
            ->where(function ($query_1) use ($startDate, $endDate) {
                $query_1->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$startDate, $endDate])->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$startDate, $endDate]);
            });
        if (!empty($state)) {
            $query_1->where('crttrainings.venue_state_id', $state);
        }
        $trainings = $query_1->orderBy('states.state', 'asc')->get();
        if (!$trainings->isEmpty()) {
            $result = $trainings;
        }
        return DataTables::of($result)
            ->addIndexColumn()
            ->addColumn('state', function ($result) {
                return $result->state;
            })
            ->addColumn('title', function ($result) {
                if ($result->status == 2) {
                    return $result->title . ' <mark style="background-color:yellow;"><b>(Tentative)</b></mark>';
                }
                if($result->status == 1){
                    return $result->title;
                }
            })
            ->addColumn('venues', function ($result) {
                return $result->address;
            })
            ->addColumn('start_date', function ($result) {
                return $result->start_date;
            })
            ->addColumn('end_date', function ($result) {
                return $result->end_date;
            })
            ->addColumn('lastnominne', function ($result) {
               return !empty($result->lastnominne) ? $result->lastnominne : '';
            })
            ->addColumn('action', function ($result) {
                // Parse both dates as Carbon instances
                $lastnominneDate = Carbon::parse( $result->lastnominne)->format('Y-m-d'); // assuming from DB
                $start_date = Carbon::parse($result->start_date)->format('Y-m-d'); // assuming from DB
                $end_date = Carbon::parse($result->end_date)->format('Y-m-d'); // assuming from DB
                $todayDate = Carbon::today()->format('Y-m-d'); // today's date as Y-m-d
                $nomination_not_required = [0,2]; 

                if($result->status == 2 && $lastnominneDate >= $todayDate){
                    $message = "NOMINATION ARE NOT ALLOWED. IT IS TENTATIVE TRAINING.";
                    $qrData = "MESSAGE: " . $message . "\n\n" .
                              "Training Name: " . $result->title . "\n" .
                              "Start Date: " . $result->start_date . "\n" .
                              "End Date: " . $result->end_date;
                    return '<div class="qr-placeholder" data-qr="' . htmlspecialchars($qrData) . '" id="qr-' . $result->id . '">
                                <i class="fa fa-qrcode" aria-hidden="true" style="cursor:pointer;font-size:50px;"></i>
                            </div>'; 
                }elseif($result->status == 1 && in_array($result->nomination_required, $nomination_not_required) && $lastnominneDate >= $todayDate){

                    $message = "NOMINATION ARE NOT REQUIRED.";
                   
                    $qrData = "MESSAGE: " . $message . "\n\n" .
                              "Training Name: " . $result->title . "\n" .
                              "Start Date: " . $result->start_date . "\n" .
                              "End Date: " . $result->end_date;
                    return '<div class="qr-placeholder" data-qr="' . htmlspecialchars($qrData) . '" id="qr-' . $result->id . '">
                                <i class="fa fa-qrcode" aria-hidden="true" style="cursor:pointer;font-size:50px;"></i>
                            </div>';
                }elseif($result->status == 1 && $result->nomination_required == 1 && $lastnominneDate >= $todayDate){
                    $crt_id = $result->id;
                        $crt_id =base64_encode($crt_id);
                        $baseUrl = config('app.url');
                        $url= $baseUrl . "/user/crt/apply/". $crt_id;
                    if(!empty($result->lastnominne)) {
                        $lastnominne = $result->lastnominne;
                    }else{
                        $lastnominne = '';
                    }
                    $qrData =  "Training Name: " . $result->title . "\n" .
                            "Duration: " . $result->start_date . " to " .  $result->end_date . "\n" .
                            "Last Date of Nomination: " . $lastnominne . "\n" .
                            "Apply for Training: " . $url ;
                    return '<div class="qr-placeholder" data-qr="' . htmlspecialchars($qrData) . '" id="qr-' . $result->id . '">
                        <i class="fa fa-qrcode" aria-hidden="true" style="cursor:pointer;font-size:50px;"></i>
                    </div>';  
                }elseif (($start_date <= $todayDate && $end_date >= $todayDate) && $result->status == 1) {
                    return '<span style="color:#54B4D3; font-weight:bold; font-size:18px;">Ongoing.</span>';
                }elseif($start_date < $todayDate && $end_date < $todayDate && $result->status == 1){
                    return '<span style="color:green; font-weight:bold; font-size:18px;">Completed.</span>';
                }elseif($lastnominneDate < $todayDate && $result->status == 0){
                    return '<span style="color:#337aff; font-weight:bold; font-size:18px;">Postponed.</span>'; 
                }elseif($lastnominneDate < $todayDate && $result->status == 1){
                    return '<span style="color:coral; font-weight:bold; font-size:18px;">Nomination Closed.</span>'; 
                }    
            })   
        ->rawColumns(['state','title', 'venues', 'start_date','end_date','lastnominne','action'])
        ->make(true);
    }


    public function gettrainingcalendardata(Request $request){
        $date = $request->query('date'); 
        $state = $request->query('state');
        if ($state == "All") {
            $state = "";
        } else {
            $state = (int)$state;
        }
        $result = [];
        $query_1 = DB::table('crttrainings')
                ->leftJoin('states', 'states.id', '=', 'crttrainings.venue_state_id')
                ->leftJoin('venues', 'venues.id', '=', 'crttrainings.venue_id')
                ->select(
                    'crttrainings.id',
                    DB::raw('DATE_FORMAT(crttrainings.lastnominne, "%d-%m-%Y") AS lastnominne'),
                    'states.state',
                    'crttrainings.title', 
                    'venues.address',
                    DB::raw('DATE_FORMAT(crttrainings.start_date, "%d-%m-%Y") AS start_date'), 
                    DB::raw('DATE_FORMAT(crttrainings.end_date, "%d-%m-%Y") AS end_date'),
                    'crttrainings.status',
                    'crttrainings.nomination_required'
                )
                ->where(DB::raw("DATE_FORMAT(start_date, '%Y-%m-%d')"), '<=' , $date)
                ->where(DB::raw("DATE_FORMAT(end_date, '%Y-%m-%d')"), '>=' , $date)
                ->whereIn('crttrainings.status',[1,2]);              
        if (!empty($state)) {
            $query_1->where('crttrainings.venue_state_id', $state);
        }
        $trainings = $query_1->orderBy('states.state', 'asc')->get();
        if (!$trainings->isEmpty()) {
            $result = $trainings;
        }
        return DataTables::of($result)
            ->addIndexColumn()
            ->addColumn('state', function ($result) {
                return $result->state;
            })
            ->addColumn('title', function ($result) {
                if ($result->status == 2) {
                    return $result->title . ' <mark style="background-color:yellow;"><b>(Tentative)</b></mark>';
                }
                if($result->status == 1){
                    return $result->title;
                } 
            })
            ->addColumn('venues', function ($result) {
                return $result->address;
            })
            ->addColumn('start_date', function ($result) {
                return $result->start_date;
            })
            ->addColumn('end_date', function ($result) {
                return $result->end_date;
            })
            ->addColumn('lastnominne', function ($result) {
                return !empty($result->lastnominne) ? $result->lastnominne : '';
            })
            ->addColumn('action', function ($result) {
                // Parse both dates as Carbon instances
                $lastnominneDate = Carbon::parse( $result->lastnominne)->format('Y-m-d'); // assuming from DB
                $start_date = Carbon::parse($result->start_date)->format('Y-m-d'); // assuming from DB
                $end_date = Carbon::parse($result->end_date)->format('Y-m-d'); // assuming from DB
                $todayDate = Carbon::today()->format('Y-m-d'); // today's date as Y-m-d
                $nomination_not_required = [0,2]; 

                if($result->status == 2 && $lastnominneDate >= $todayDate){
                    $message = "NOMINATION ARE NOT ALLOWED. IT IS TENTATIVE TRAINING.";
                    $qrData = "MESSAGE: " . $message . "\n\n" .
                              "Training Name: " . $result->title . "\n" .
                              "Start Date: " . $result->start_date . "\n" .
                              "End Date: " . $result->end_date;
                    return '<div class="qr-placeholder" data-qr="' . htmlspecialchars($qrData) . '" id="qr-' . $result->id . '">
                                <i class="fa fa-qrcode" aria-hidden="true" style="cursor:pointer;font-size:50px;"></i>
                            </div>'; 
                }elseif($result->status == 1 && in_array($result->nomination_required, $nomination_not_required) && $lastnominneDate >= $todayDate){
                    $message = "NOMINATION ARE NOT REQUIRED.";
                    $qrData = "MESSAGE: " . $message . "\n\n" .
                              "Training Name: " . $result->title . "\n" .
                              "Start Date: " . $result->start_date . "\n" .
                              "End Date: " . $result->end_date;
                    return '<div class="qr-placeholder" data-qr="' . htmlspecialchars($qrData) . '" id="qr-' . $result->id . '">
                                <i class="fa fa-qrcode" aria-hidden="true" style="cursor:pointer;font-size:50px;"></i>
                            </div>';
                }elseif($result->status == 1 && $result->nomination_required == 1 && $lastnominneDate >= $todayDate){
                    $crt_id = $result->id;
                        $crt_id =base64_encode($crt_id);
                        $baseUrl = config('app.url');
                        $url= $baseUrl . "/user/crt/apply/". $crt_id;
                    if(!empty($result->lastnominne)) {
                        $lastnominne = $result->lastnominne;
                    }else{
                        $lastnominne = '';
                    }
                    $qrData =  "Training Name: " . $result->title . "\n" .
                            "Duration: " . $result->start_date . " to " .  $result->end_date . "\n" .
                            "Last Date of Nomination: " . $lastnominne . "\n" .
                            "Apply for Training: " . $url ;
                    return '<div class="qr-placeholder" data-qr="' . htmlspecialchars($qrData) . '" id="qr-' . $result->id . '">
                        <i class="fa fa-qrcode" aria-hidden="true" style="cursor:pointer;font-size:50px;"></i>
                    </div>';   
                }elseif (($start_date <= $todayDate && $end_date >= $todayDate) && $result->status == 1) {
                    return '<span style="color:#54B4D3; font-weight:bold; font-size:18px;">Ongoing.</span>';
                }elseif($start_date < $todayDate && $end_date < $todayDate && $result->status == 1){
                    return '<span style="color:green; font-weight:bold; font-size:18px;">Completed.</span>';
                }elseif($lastnominneDate < $todayDate && $result->status == 0){
                    return '<span style="color:#337aff; font-weight:bold; font-size:18px;">Postponed.</span>'; 
                }elseif($lastnominneDate < $todayDate && $result->status == 1){
                    return '<span style="color:coral; font-weight:bold; font-size:18px;">Nomination Closed.</span>'; 
                }    
            })
        ->rawColumns(['state','title', 'venues', 'start_date','end_date','lastnominne','action'])
        ->make(true);  
    }


    // public function trainingcalendardata(Request $request){
    //     $crtdata = DB::table('crttrainings')
    //     ->select('designations.designation', 'mode_of_training.name', 'training_fors.name as trainingforsname', 'training_types.title as type', 'crttrainings.id as  training_id','crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.training_type', 'venues.address', 'states.state','crttrainings.lastnominne', DB::raw('GROUP_CONCAT(designations.designation SEPARATOR ",") as designations_list'))
    //     ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
    //     ->join('states', 'crttrainings.venue_state_id', '=', 'states.id')
    //     ->join('training_types', 'training_types.id', '=', 'crttrainings.training_type')
    //     ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
    //     ->join('designations', 'designations.id', '=', 'crt_designations.designation_id')
    //     ->join('mode_of_training', 'mode_of_training.id', '=', 'crttrainings.mode_of_training')
    //     ->join('training_fors', 'training_fors.id', '=', 'crttrainings.training_for_id')
    //     ->whereDate('crttrainings.start_date', '<=', $request->date)
    //     ->whereDate('crttrainings.end_date', '>=', $request->date);
    //     if($request->date <= Carbon::now()){
    //         $crtdata->where('crttrainings.status', '=', '1');
    //         }
    //         $crtdata1 = $crtdata->orderBy('crttrainings.start_date')
    //     ->groupBy('crttrainings.id') // Group by crttrainings.id to ensure each row represents one training
    //     ->get();

    //         $trainingIds = $crtdata1->pluck('training_id')->all();

    //         $curriculums = DB::table('crt_curriculum')
    //             ->whereIn('crt_id', $trainingIds)
    //             ->pluck('curriculum_file', 'crt_id');


    //         $crtdata1->each(function($item) use ($curriculums) {
    //             $curriculumFile = $curriculums->get($item->training_id, '');

    //             if (auth()->check()) {
    //                 // Check if the curriculum file exists
    //                 $item->download_pdf = $curriculumFile 
    //                     ? '<td class="pdf-doc"><a href="' . route('admin.curriculumView', ['curriculumDoc' => $curriculumFile]) . '" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a></td>'
    //                     : '<td class="pdf-doc"></td>';
    //             } else {
    //                 // User not authenticated, no link is provided
    //                 $item->download_pdf = '';
    //             }
    //         });

    //     return response()->json($crtdata1);
    // }




    // public function getTrainingTitleData(Request $request){
    //     $crtdata = DB::table('crttrainings')
    //     ->select('designations.designation', 'mode_of_training.name', 'training_fors.name as trainingforsname', 'training_types.title as type', 'crttrainings.id as  training_id','crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.training_type', 'venues.address', 'crttrainings.lastnominne', 'states.state', DB::raw('GROUP_CONCAT(designations.designation SEPARATOR ",") as designations_list'))
    //     ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
    //     ->join('states', 'crttrainings.venue_state_id', '=', 'states.id')
    //     ->join('training_types', 'training_types.id', '=', 'crttrainings.training_type')
    //     ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
    //     ->join('designations', 'designations.id', '=', 'crt_designations.designation_id')
    //     ->join('mode_of_training', 'mode_of_training.id', '=', 'crttrainings.mode_of_training')
    //     ->join('training_fors', 'training_fors.id', '=', 'crttrainings.training_for_id')
    //     ->where('crttrainings.title', '=', $request->title)
    //     // ->where('crttrainings.status', '=', '1')
    //     ->orderBy('crttrainings.start_date')
    //     ->groupBy('crttrainings.id')
    //     ->get();


    //         $trainingIds = $crtdata->pluck('training_id')->all();

    //         $curriculums = DB::table('crt_curriculum')
    //             ->whereIn('crt_id', $trainingIds)
    //             ->pluck('curriculum_file', 'crt_id');

    //         $crtdata->each(function($item) use ($curriculums) {
    //             $curriculumFile = $curriculums->get($item->training_id, '');

    //             if (auth()->check()) {
    //                 // Check if the curriculum file exists
    //                 $item->download_pdf = $curriculumFile 
    //                     ? '<td class="pdf-doc"><a href="' . route('admin.curriculumView', ['curriculumDoc' => $curriculumFile]) . '" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a></td>'
    //                     : '<td class="pdf-doc"></td>';
    //             } else {
    //                 // User not authenticated, no link is provided
    //                 $item->download_pdf = '';
    //             }
    //         });
    //     return response()->json($crtdata);
    // }


    public function newDashboard()
    {
        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();
        $getState = States::where('status', 1)->orderBy('state', 'asc')->get();
        return view($this->path . '.quicklinks.new-dashboard', compact('guestUserIPaddress', 'getState'));
    }
}
