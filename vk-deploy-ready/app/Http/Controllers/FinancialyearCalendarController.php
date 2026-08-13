<?php

namespace App\Http\Controllers;

use App\Models\Crttraining;
use Illuminate\Http\Request;
use App\Models\GuestUserLogin;
use Carbon\Carbon;
use DB;
use App\Models\States;
use App\Models\TrainingPrerequisiteCourses;
use App\Models\TrainingCurriculum;
use Yajra\DataTables\DataTables;
use Response;

class FinancialyearCalendarController extends Controller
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
          $getVenue = DB::table('venues')
                ->join('crttrainings', 'venues.id', '=', 'crttrainings.venue_id')
                ->join('years', 'years.id', '=', 'crttrainings.year_id')
                ->where('years.current_year', 1)
                ->where('venues.status', 1)
                ->where('crttrainings.status','!=', 0)
                ->orderBy('venues.address', 'asc')
                ->select('venues.*') // select needed columns
                ->groupBy('venues.id')
                ->get();

        return view($this->path . '.quicklinks.financialyearcalendar',compact('guestUserIPaddress','getVenue'));
	}


    public function gettrainingcalendar(Request $request)
    {
        $year = $request->query('year');  
        $month = $request->query('month') ?: now()->month;
        $venueId = $request->query('venue');
        $tabValue = $request->query('tabValue');

        [$startYear, $endYear] = explode('-', $year);
        $month = str_pad($month, 2, '0', STR_PAD_LEFT);
        $daysInMonth = Carbon::create($endYear, $month, 1)->daysInMonth;

        $static_month_start_year = ['04','05','06','07','08','09','10','11','12'];
        $static_month_end_year = ['01','02','03'];
        $venueId = ($venueId === "All") ? null : (int)$venueId;

        $date_data = [];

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

            $query = DB::table('crttrainings')
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->whereDate('crttrainings.start_date', $Date);
            if($tabValue != 2){
                $query->where('crttrainings.status', '!=', 0);
            }

            if (!empty($venueId)) {
                $query->where('crttrainings.venue_id', $venueId);
            }
            if ($tabValue == 2) {
                $query->where('crttrainings.status', 1)->whereDate('crttrainings.end_date', '<', now()->format('Y-m-d'));
            }

            if ($tabValue == 1) {
                $query->whereDate('crttrainings.end_date', '>', now()->format('Y-m-d'));
            }

            $date_data[$Date] = [
                'count' => $query->count(),
                'titles' => $query->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date','venues.address')->get()
            ];
             if(in_array($month,$static_month_start_year)){
                 $date_data[$Date] = [
                    'count' => $query->count(),
                    'titles' => $query->get()
                ];
            }

            if(in_array($month,$static_month_end_year)){
                 $date_data[$Date] = [
                    'count' => $query->count(),
                    'titles' => $query->get()
                ];
            }  
        }

        $trainingMonthWiseCount = $this->countTrainingByMonth($startDate, $endDate, $venueId, $tabValue);
        return response()->json(['crtdata' => $trainingMonthWiseCount,'date_data' => $date_data]);
    }

     protected function countTrainingByMonth($startDate,$endDate,$venueId, $tabValue) {
        $query = DB::table('crttrainings')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$startDate, $endDate]);
            });
            if($tabValue != 2){
                $query->where('status', '!=', 0);
            }
            if ($tabValue == 2) {
                $query->where('status', 1)->whereDate('end_date', '<', now()->format('Y-m-d'));
            }

            if ($tabValue == 1) {
                $query->whereDate('end_date', '>', now()->format('Y-m-d'));
            }

        if (!empty($venueId)) {
            $query->where('crttrainings.venue_id', $venueId);
        }

        $trainingCount = $query->count();

        return $trainingCount;
    }




    public function getalltrainingcalendardata(Request $request){
        $year = $request->year;
        $month = $request->month; 
        $tabValue = $request->tabValue;
         $venue = $request->venue;
        [$startYear, $endYear] = explode('-', $year);
        $daysInMonth = Carbon::create($endYear, str_pad($month, 2, '0', STR_PAD_LEFT), 1)->daysInMonth;

        if ($venue == "*") {
            $venue = "";
        } else {
            $venue = (int)$venue;
        }
        $result = [];
        $static_month_start_year =[4,5,6,7,8,9,10,11,12];
        $static_month_end_year = [1,2,3];
        $startDate = $endDate = '';
        if($month == ''){
            $startDate = $startYear . '-04'.'-01';
            $endDate = $endYear . '-03'.'-31';
        }else{
            if(in_array($month,$static_month_start_year)){
                $startDate = $startYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01';
                $endDate = $startYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) .  '-'.$daysInMonth;
            }
            if(in_array($month,$static_month_end_year)){
                $startDate = $endYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01';
                $endDate = $endYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-'.$daysInMonth;
            }
        }

        $query_1 = Crttraining::with('curriculum')
                ->select(
                    'crttrainings.id',
                    'cities.city as cityname',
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
                ->leftJoin('cities', 'crttrainings.city_id', '=', 'cities.id')
                ->where('crttrainings.status', '!=', 0);

            if ($tabValue == 2) {
                $query_1->where('crttrainings.status', 1)->whereDate('crttrainings.end_date', '<', now()->format('Y-m-d'));
            }

            if ($tabValue == 1) {
                $query_1->whereDate('crttrainings.end_date', '>', now()->format('Y-m-d'));
            }
            if (!empty($startDate) && !empty($endDate)) {
                $query_1->whereBetween('crttrainings.start_date', [$startDate, $endDate]);
            }

            if (!empty($venue)) {
                $query_1->where('crttrainings.venue_id', $venue);
            }

            $trainings = $query_1->orderBy('crttrainings.start_date', 'asc')->get();

            if (!$trainings->isEmpty()) {
                $result = $trainings;
            }

        return DataTables::of($result)
            ->addIndexColumn()
            ->addColumn('flyer', function ($result) {
                return view('frontend.quicklinks.partials.curriculum',['training' => $result])->render();

                // if (!empty($result->flyer)) {
                // if($result->id == 405){
                //     // $flyerUrl = url('/uploads/flyers/' . $result->flyer);
                //     $flyerUrl = '#';
                //     return '<a href="' . $flyerUrl . '" style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top" title="View Brochure">
                //                 <img src="' . url('/assets/img/PDF_file_icon.svg.webp') . '" width="40" height="45">
                //             </a>';
                // } else {
                    // return '-'; // no flyer available
                // }
            })
            ->addColumn('title', function ($result) {
                    return $result->title;
            })
            ->addColumn('venues', function ($result) {
                return $result->address;
            })
            ->addColumn('duration', function ($result) {
                return $result->start_date. ' to ' .$result->end_date;
            })
            ->addColumn('designation', function ($result) {
                 $Applytitle = '';
                if($result->id == 357){
                $Applytitle = "<b>(This program is only for those NIC officers and officials who are working as DDOs or looking after finance section in NIC HQs or in NIC State Centres)</b>";
                }
                $designations = DB::table('crt_designations')
                    ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                    ->where('crt_designations.crt_id', $result->id)
                    ->select('designations.id', 'designations.designation')
                   ->orderBy('designations.priority', 'asc')
                    ->get();

                $technical = [];
                $administrator = [];

                foreach ($designations as $designation) {
                    if (($designation->id >= 1 && $designation->id <= 9) || $designation->id == 42) {
                        $technical[] = $designation->designation;
                    } else {
                        $administrator[] = $designation->designation;
                    }
                }

                $output = '';
                $title = $admititle = '';
                if(!empty($technical) && !empty($administrator)){
                    if (!empty($technical)) {
                        $title = '<strong>Technical: </strong>';
                    }
                    if (!empty($administrator)) {
                        $admititle = '<strong>Administrative: </strong>';
                    }
                }
                if (!empty($technical)) {
                    $output .= $title .'' . implode(', ', $technical) . '<br>';
                }
                if (!empty($administrator)) {
                    $output .= $admititle .'' . implode(', ', $administrator);
                }

                return $output.' '.$Applytitle;
            })
            ->addColumn('lastnominne', function ($result) {
                return !empty($result->lastnominne) ? $result->lastnominne : '-';
            })
            ->addColumn('prerequisite', function ($result) {
                // Vidyakosh (status = 1)
                $coursesVidyakosh = TrainingPrerequisiteCourses::where('crt_id', $result->id)
                    ->where('training_prerequisitecourses.status', 1)
                    ->join('courses', 'training_prerequisitecourses.course_id', '=', 'courses.id')
                    ->select('courses.title','courses.slug')
                    ->get();

                // iGot (status = 2)
                $coursesiGot = TrainingPrerequisiteCourses::where('crt_id', $result->id)
                    ->where('training_prerequisitecourses.status', 2)
                    ->join('igot_courses', 'training_prerequisitecourses.course_id', '=', 'igot_courses.course_id')
                    ->select('igot_courses.course_name','igot_courses.course_provider')
                    ->get();

                // Return rendered partial view
                return view('frontend.quicklinks.partials.fncalendar', [
                    'coursesVidyakosh' => $coursesVidyakosh,
                    'coursesiGot' => $coursesiGot
                ])->render();
            })
            ->addColumn('action', function ($result) {
                // Parse both dates as Carbon instances
                if(!empty($result->lastnominne)){
                   $lastnominneDate = Carbon::parse( $result->lastnominne)->format('Y-m-d'); // assuming from DB
                }else{
                   // Example with a specific default:
                    $lastnominneDate = new \DateTime('1970-01-01'); // Unix epoch as placeholder
                     $lastnominneDate =  $lastnominneDate->format('Y-m-d'); 
                }
                
                $start_date = Carbon::parse($result->start_date)->format('Y-m-d'); // assuming from DB
                $end_date = Carbon::parse($result->end_date)->format('Y-m-d'); // assuming from DB
                $todayDate = Carbon::today()->format('Y-m-d'); // today's date as Y-m-d
                $nomination_not_required = [0,2];                 
        if($result->status == 2 && $lastnominneDate >= $todayDate){
                    $message = "TRAINING PROGRAM YET TO BE ANNOUNCED.";
                    $qrData = "MESSAGE: " . $message . "\n\n" .
                              "Training Name: " . $result->title . "\n" .
                              "Start Date: " . $result->start_date . "\n" .
                              "End Date: " . $result->end_date;
                    return '<div class="qr-placeholder" data-qr="' . htmlspecialchars($qrData) . '" id="qr-' . $result->id . '">
                                <i class="fa fa-qrcode" aria-hidden="true" style="cursor:pointer;font-size:50px;"></i>
                            </div>'; 
                }elseif(in_array($result->status,[1,2]) && in_array($result->nomination_required, $nomination_not_required) && $start_date > $todayDate){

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
                        $url= "https://vidyakosh.nic.in/user/crt/apply/". $crt_id;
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
                }elseif($lastnominneDate < $todayDate && $result->status == 2){
                    return '<span style="color:#337aff; font-weight:bold; font-size:18px;">Postponed.</span>'; 
                }elseif($lastnominneDate < $todayDate && $result->status == 1){
                    return '<span style="color:coral; font-weight:bold; font-size:18px;">Nomination Closed.</span>'; 
                }    
            })
        ->rawColumns(['flyer','title', 'venues', 'duration','prerequisite','lastnominne','designation','action'])
        ->make(true);
    }


    public function gettrainingcalendardata(Request $request){
        $date = $request->query('date'); 
        $venue = $request->query('venue');

        if ($venue == "All") {
            $venue = "";
        } else {
            $venue = (int)$venue;
        }

        $result = [];
        $query_1 = Crttraining::with('curriculum')
                ->leftJoin('states', 'states.id', '=', 'crttrainings.venue_state_id')
                ->leftJoin('venues', 'venues.id', '=', 'crttrainings.venue_id')
                 ->leftjoin('cities', 'crttrainings.city_id', '=', 'cities.id')
                 ->where('crttrainings.status', '!=', 0)
                ->select(
                    'crttrainings.id','cities.city as cityname',
                    DB::raw('DATE_FORMAT(crttrainings.lastnominne, "%d-%m-%Y") AS lastnominne'),
                    'states.state',
                    'crttrainings.title', 
                    'venues.address',
                    DB::raw('DATE_FORMAT(crttrainings.start_date, "%d-%m-%Y") AS start_date'), 
                    DB::raw('DATE_FORMAT(crttrainings.end_date, "%d-%m-%Y") AS end_date'),
                    'crttrainings.status',
                    'crttrainings.nomination_required'
                )
                ->where(DB::raw("DATE_FORMAT(start_date, '%Y-%m-%d')"), '=' , $date);
                
        if (!empty($venue)) {
            $query_1->where('crttrainings.venue_id', $venue);
        }

        $trainings = $query_1->orderBy('crttrainings.start_date', 'asc')->get();
        if (!$trainings->isEmpty()) {
            $result = $trainings;
        }
        return DataTables::of($result)
            ->addIndexColumn()
            ->addColumn('flyer', function ($result) {
                return view('frontend.quicklinks.partials.curriculum',['training' => $result])->render();

                    // return '-'; // no flyer available
                
            })
            ->addColumn('title', function ($result) {
                    return $result->title;
            })
            ->addColumn('venues', function ($result) {
                return $result->address;
            })
             ->addColumn('duration', function ($result) {
                return $result->start_date. ' to ' .$result->end_date;
            })
             ->addColumn('designation', function ($result) {
                $designations = DB::table('crt_designations')
                    ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                    ->where('crt_designations.crt_id', $result->id)
                    ->select('designations.id', 'designations.designation')
                    ->orderBy('designations.priority', 'asc')
                    ->get();

                $technical = [];
                $administrator = [];

                foreach ($designations as $designation) {
                    if (($designation->id >= 1 && $designation->id <= 9) || $designation->id == 42) {
                        $technical[] = $designation->designation;
                    } else {
                        $administrator[] = $designation->designation;
                    }
                }

                $output = '';
                $title = $admititle = '';
                if(!empty($technical) && !empty($administrator)){
                    if (!empty($technical)) {
                        $title = '<strong>Technical: </strong>';
                    }
                    if (!empty($administrator)) {
                        $admititle = '<strong>Administrative: </strong>';
                    }
                }
                if (!empty($technical)) {
                    $output .= $title .'' . implode(', ', $technical) . '<br>';
                }
                if (!empty($administrator)) {
                    $output .= $admititle .'' . implode(', ', $administrator);
                }

                return $output;
            })
             ->addColumn('prerequisite', function ($result) {
                // Vidyakosh (status = 1)
                $coursesVidyakosh = TrainingPrerequisiteCourses::where('crt_id', $result->id)
                    ->where('training_prerequisitecourses.status', 1)
                    ->join('courses', 'training_prerequisitecourses.course_id', '=', 'courses.id')
                    ->select('courses.title')
                    ->get();

                // iGot (status = 2)
                $coursesiGot = TrainingPrerequisiteCourses::where('crt_id', $result->id)
                    ->where('training_prerequisitecourses.status', 2)
                    ->join('igot_courses', 'training_prerequisitecourses.course_id', '=', 'igot_courses.course_id')
                    ->select('igot_courses.course_name','igot_courses.course_provider')
                    ->get();

                // Return rendered partial view
                return view('frontend.quicklinks.partials.fncalendar', [
                    'coursesVidyakosh' => $coursesVidyakosh,
                    'coursesiGot' => $coursesiGot
                ])->render();
            })
            ->addColumn('lastnominne', function ($result) {
                return !empty($result->lastnominne) ? $result->lastnominne : '-';
            })
           ->addColumn('action', function ($result) {
                // Parse both dates as Carbon instances
                if(!empty($result->lastnominne)){
                   $lastnominneDate = Carbon::parse( $result->lastnominne)->format('Y-m-d'); // assuming from DB
                }else{
                   // Example with a specific default:
                    $lastnominneDate = new \DateTime('1970-01-01'); // Unix epoch as placeholder
                     $lastnominneDate =  $lastnominneDate->format('Y-m-d'); 
                }
                
                $start_date = Carbon::parse($result->start_date)->format('Y-m-d'); // assuming from DB
                $end_date = Carbon::parse($result->end_date)->format('Y-m-d'); // assuming from DB
                $todayDate = Carbon::today()->format('Y-m-d'); // today's date as Y-m-d
                $nomination_not_required = [0,2];                 
        if($result->status == 2 && $lastnominneDate >= $todayDate){
                    $message = "TRAINING PROGRAM YET TO BE ANNOUNCED.";
                    $qrData = "MESSAGE: " . $message . "\n\n" .
                              "Training Name: " . $result->title . "\n" .
                              "Start Date: " . $result->start_date . "\n" .
                              "End Date: " . $result->end_date;
                    return '<div class="qr-placeholder" data-qr="' . htmlspecialchars($qrData) . '" id="qr-' . $result->id . '">
                                <i class="fa fa-qrcode" aria-hidden="true" style="cursor:pointer;font-size:50px;"></i>
                            </div>'; 
                }elseif(in_array($result->status,[1,2]) && in_array($result->nomination_required, $nomination_not_required) && $start_date > $todayDate){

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
                        $url= "https://vidyakosh.nic.in/user/crt/apply/". $crt_id;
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
                }elseif($lastnominneDate < $todayDate && $result->status == 2){
                    return '<span style="color:#337aff; font-weight:bold; font-size:18px;">Postponed.</span>'; 
                }elseif($lastnominneDate < $todayDate && $result->status == 1){
                    return '<span style="color:coral; font-weight:bold; font-size:18px;">Nomination Closed.</span>'; 
                }    
            })
        ->rawColumns(['flyer','title', 'venues', 'duration','prerequisite','lastnominne','designation','action'])
        ->make(true);  
    }

    public function newDashboard()
    {
        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();
        $getState = States::where('status', 1)->orderBy('state', 'asc')->get();
        return view($this->path . '.quicklinks.new-dashboard', compact('guestUserIPaddress', 'getState'));
    }

    public function getCurriculumDoc(TrainingCurriculum  $curriculum){
        $filePath = storage_path("curriculum/" . $curriculum->curriculum_file);
    
        if (file_exists($filePath)) {
            return Response::file($filePath);
        }
        abort(404);
    }
    
}
