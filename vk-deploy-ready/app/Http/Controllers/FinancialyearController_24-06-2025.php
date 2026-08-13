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
        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();
        $getState = States::where('status', 1)->orderBy('state', 'asc')->get();
        return view($this->path . '.quicklinks.financialyear', compact('guestUserIPaddress', 'getState'));
    }

    // public function gettrainingcalendar(){

    //     $curentdate = Carbon::now()->format('Y-m-d');
    //     $crtdata1 = DB::table('crttrainings')
    //         ->select('title','start_date','end_date','category_id','status')
    //         ->wheredate('start_date', '<=', $curentdate)
    //         ->where('status','=','1')
    //         ->orderBy('start_date')
    //         ->get()->toArray();

    //         $crtdata2 = DB::table('crttrainings')
    //         ->select('title','start_date','end_date','category_id','status')
    //         ->wheredate('start_date', '>', $curentdate)
    //         ->orderBy('start_date')
    //         ->get()->toArray();


    //         $crtdata= array_merge($crtdata1,$crtdata2);

    //     return response()->json($crtdata);

    // }


    public function gettrainingcalendar(Request $request)
    {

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
        $month_year = "";

        $static_month_start_year = [4, 5, 6, 7, 8, 9, 10, 11, 12];
        $static_month_end_year = [1, 2, 3];

        for ($i = 1; $i <= $daysInMonth; $i++) {

            if (in_array($month, $static_month_start_year)) {
                $Date = $startYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
                $month_year = $startYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);
            }

            if (in_array($month, $static_month_end_year)) {
                $Date = $endYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
                $month_year = $endYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);
            }
            $query_1 = DB::table('crttrainings')
                ->where(DB::raw("DATE_FORMAT(start_date, '%Y-%m-%d')"), '<=', $Date)
                ->where(DB::raw("DATE_FORMAT(end_date, '%Y-%m-%d')"), '>=', $Date);
            // ->where('status', '=', '1');

            if (!empty($state)) {
                $query_1->where('venue_state_id', $state);
            }

            if (in_array($month, $static_month_start_year)) {
                $date_data[$Date] = $query_1->count();
            }

            if (in_array($month, $static_month_end_year)) {
                $date_data[$Date] = $query_1->count();
            }
        }
        $trainingMonthWiseCount = $this->countTrainingByMonth($month_year, $state);
        return response()->json(['crtdata' => $trainingMonthWiseCount, 'date_data' => $date_data]);
    }



    // public function gettrainingcalendar(Request $request){
    //      // Retrieve the year, month, and state
    //     $year = $request->query('year');  // Format: "2025-2026"
    //     $month = $request->query('month'); // Example: 5 for May
    //     $state = $request->query('state');
    //     // Split the year into start and end year (e.g., "2025-2026")
    //     [$startYear, $endYear] = explode('-', $year);
    //     // Get the number of days in the month for the given year
    //      $daysInMonth = Carbon::create($endYear, str_pad($month, 2, '0', STR_PAD_LEFT), 1)->daysInMonth;
    //     if ($state === "All") {

    //         $state = "";

    //     } else {
    //         $state = (int)$state;
    //     }
    //     $date_data = [];
    //     $trainingMonthWiseCount = 0;
    //     $month_year = "";
    //     $static_month_start_year =[4,5,6,7,8,9,10,11,12];
    //     $static_month_end_year = [1,2,3];
    //     for($i=1; $i <= $daysInMonth; $i++){

    //         if(in_array($month,$static_month_start_year)){
    //             $Date = $startYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
    //             $month_year = $startYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);
    //         }

    //         if(in_array($month,$static_month_end_year)){
    //             $Date = $endYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
    //             $month_year = $endYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);
    //         }

    //         $query_1 = DB::table('crttrainings')
    //             ->where(DB::raw("DATE_FORMAT(start_date, '%Y-%m-%d')"), '<=' , $Date)
    //             ->where(DB::raw("DATE_FORMAT(end_date, '%Y-%m-%d')"), '>=' , $Date);
    //             // ->where('status', '=', 1);
    //         if (!empty($state)) {
    //             $query_1->where('venue_state_id', $state);
    //         }
    //         if(in_array($month,$static_month_start_year)){
    //              $date_data[$Date] = $query_1->count();
    //         }

    //         if(in_array($month,$static_month_end_year)){
    //              $date_data[$Date] = $query_1->count();
    //         }   
    //     }
    //     $trainingMonthWiseCount = $this->countTrainingByMonth($month_year,$state);
    //     return response()->json(['crtdata' => $trainingMonthWiseCount,'date_data' => $date_data]);

    // }



    // countTrainingByMonth function code start--///
    protected function countTrainingByMonth($month, $state)
    {

        $startMonth = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endMonth = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
        $query = DB::table('crttrainings')
            // ->where('status', 1)
            ->where(function ($query) use ($startMonth, $endMonth) {
                $query->whereBetween('start_date', [$startMonth, $endMonth])
                    ->orWhere(function ($query) use ($startMonth, $endMonth) {
                        $query->whereBetween('end_date', [$startMonth, $endMonth])
                            ->orWhere(function ($query) use ($startMonth, $endMonth) {
                                $query->where('start_date', '<', $startMonth)
                                    ->where('end_date', '>', $endMonth);
                            });
                    });
            });
        if (!empty($state)) {
            $query->where('venue_state_id', $state);
        }
        $trainingCount = $query->count();
        return $trainingCount;
    }

    //     protected function countTrainingByMonth($month, $state) {
    //     // Convert the provided month (e.g., '2025-01') to Carbon instance for the start and end of the month
    //     $startMonth = Carbon::createFromFormat('Y-m', $month)->startOfMonth();  // e.g., 2025-01-01
    //     $endMonth = Carbon::createFromFormat('Y-m', $month)->endOfMonth();    // e.g., 2025-01-31
    //     // Query to get the count of training records for the given month
    //     $query = DB::table('crttrainings')
    //         // ->where('status', 1)
    //         ->where(function($query) use ($startMonth, $endMonth) {
    //             // Training that starts in the given month
    //             $query->whereBetween('start_date', [$startMonth, $endMonth])
    //                 ->orWhere(function($query) use ($startMonth, $endMonth) {
    //                     // Training that ends in the given month
    //                     $query->whereBetween('end_date', [$startMonth, $endMonth])
    //                         ->orWhere(function($query) use ($startMonth, $endMonth) {
    //                             // Training that spans across the given month
    //                             $query->where('start_date', '<', $startMonth)
    //                                 ->where('end_date', '>', $endMonth);
    //                         });
    //                 });
    //         });
    //     if (!empty($state)) {
    //         $query->where('venue_state_id', $state);
    //     }
    //     $trainingCount = $query->count();

    //     return $trainingCount;
    // }


    public function getalltrainingcalendardata(Request $request)
    {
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
        $static_month_start_year = [4, 5, 6, 7, 8, 9, 10, 11, 12];
        $static_month_end_year = [1, 2, 3];
        if (in_array($month, $static_month_start_year)) {
            $startDate = $startYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01';
            $endDate = $startYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) .  '-' . $daysInMonth;
        }
        if (in_array($month, $static_month_end_year)) {
            $startDate = $endYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01';
            $endDate = $endYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . $daysInMonth;
        }
        $query_1 = DB::table('crttrainings')
            ->join('states', 'states.id', '=', 'crttrainings.venue_state_id')
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->select(
                'crttrainings.id',
                DB::raw('DATE_FORMAT(crttrainings.lastnominne, "%d-%m-%Y") AS lastnominne'),
                'states.state',
                'crttrainings.title',
                'venues.address',
                DB::raw('DATE_FORMAT(crttrainings.start_date, "%d-%m-%Y") AS start_date'),
                DB::raw('DATE_FORMAT(crttrainings.end_date, "%d-%m-%Y") AS end_date'),
                'crttrainings.status'
            )
            ->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$startDate, $endDate]);
        // ->where('crttrainings.status', '=', '1');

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

                if ($result->status == 0) {
                    return $result->title . " (Tentative) ";
                }

                if ($result->status == 1) {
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

                $lastnominneDate = Carbon::parse($result->lastnominne)->format('Y-m-d');
                $start_date = Carbon::parse($result->start_date)->format('Y-m-d');
                $todayDate = Carbon::today()->format('Y-m-d');

                if ($lastnominneDate > $todayDate) {

                    $url = "https://vidyakosh.nic.in/user/mycourse";
                    if (!empty($result->lastnominne)) {
                        $lastnominne = $result->lastnominne;
                    } else {
                        $lastnominne = '';
                    }
                    $qrData =  "Training Name: " . $result->title . "\n" .
                        "Duration: " . $result->start_date . " to " .  $result->end_date . "\n" .
                        "Venue: " . $result->address . "\n" .
                        "Nomination Date: " . $lastnominne . "\n" .
                        "Apply for Training: " . $url;


                    return '<div class="qr-placeholder" data-qr="' . htmlspecialchars($qrData) . '" id="qr-' . $result->id . '">
                                <i class="fa fa-qrcode" aria-hidden="true" style="cursor:pointer;font-size:50px;"></i>
                            </div>';
                }

                if ($start_date > $todayDate) {
                    $qrData = "Closed";


                    return '<div class="qr-placeholder" data-qr="' . htmlspecialchars($qrData) . '" id="qr-' . $result->id . '">
                                <i class="fa fa-qrcode" aria-hidden="true" style="cursor:pointer;font-size:50px;"></i>
                            </div>';
                } else {
                    return '<p style="color: red;"><b> Nomination Closed. </b></p>';
                }
            })
            ->rawColumns(['state', 'title', 'venues', 'start_date', 'end_date', 'lastnominne', 'action'])
            ->make(true);
    }

    // public function getalltrainingcalendardataold(Request $request){
    //     $year = $request->query('year');  // Format: "2025-2026"
    //     $month = $request->query('month'); // Example: 5 for May
    //     $state = $request->query('state');

    //     // Split the year into start and end year (e.g., "2025-2026")
    //     [$startYear, $endYear] = explode('-', $year);

    //     // Get the number of days in the month for the given year
    //      $daysInMonth = Carbon::create($endYear, str_pad($month, 2, '0', STR_PAD_LEFT), 1)->daysInMonth;


    //     if ($state == "All") {
    //         $state = "";

    //     } else {
    //         $state = (int)$state;
    //     }


    //     $result = [];

    //     $static_month_start_year =[4,5,6,7,8,9,10,11,12];
    //     $static_month_end_year = [1,2,3];


    //     if(in_array($month,$static_month_start_year)){
    //         $startDate = $startYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01';
    //         $endDate = $startYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) .  '-'.$daysInMonth;
    //     }

    //     if(in_array($month,$static_month_end_year)){
    //         $startDate = $endYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01';
    //         $endDate = $endYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-'.$daysInMonth;
    //     }

    //     $query_1 = DB::table('crttrainings')
    //         ->join('states', 'states.id', '=', 'crttrainings.venue_state_id')
    //         ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
    //         ->select( 
    //             'states.state',
    //             'crttrainings.title', 
    //             'venues.address',
    //             DB::raw('DATE_FORMAT(crttrainings.start_date, "%d-%m-%Y") AS start_date'), 
    //             DB::raw('DATE_FORMAT(crttrainings.end_date, "%d-%m-%Y") AS end_date')
    //         )
    //         ->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$startDate, $endDate])
    //         // ->where('crttrainings.status', '=', '1');

    //     if (!empty($state)) {
    //         $query_1->where('crttrainings.venue_state_id', $state);

    //     }
    //         $query_1->orderBy('states.state', 'ASC');
    //     $trainings = $query_1->get();

    //     if (!$trainings->isEmpty()) {
    //         $result = $trainings;
    //     }


    //     //  return response()->json(['result' => $result]);


    //     return DataTables::of($result)
    //         ->addIndexColumn()
    //         ->addColumn('state', function ($result) {
    //             return $result->state;
    //         })

    //         ->addColumn('title', function ($result) {

    //             return $result->title;
    //         })


    //         ->addColumn('venues', function ($result) {

    //             return $result->address;
    //         })

    //         ->addColumn('start_date', function ($result) {

    //             return $result->start_date;
    //         })

    //         ->addColumn('end_date', function ($result) {

    //             return $result->end_date;
    //         })


    //         ->rawColumns(['state','title', 'venues', 'start_date','end_date'])
    //         ->make(true);   

    // }


    public function gettrainingcalendardata(Request $request)
    {
        $date = $request->query('date');
        $state = $request->query('state');

        if ($state == "All") {
            $state = "";
        } else {
            $state = (int)$state;
        }

        $result = [];
        $query_1 = DB::table('crttrainings')
            ->join('states', 'states.id', '=', 'crttrainings.venue_state_id')
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->select(
                'crttrainings.id',
                DB::raw('DATE_FORMAT(crttrainings.lastnominne, "%d-%m-%Y") AS lastnominne'),
                'states.state',
                'crttrainings.title',
                'venues.address',
                DB::raw('DATE_FORMAT(crttrainings.start_date, "%d-%m-%Y") AS start_date'),
                DB::raw('DATE_FORMAT(crttrainings.end_date, "%d-%m-%Y") AS end_date'),
                'crttrainings.status'
            )
            ->where(DB::raw("DATE_FORMAT(start_date, '%Y-%m-%d')"), '<=', $date)
            ->where(DB::raw("DATE_FORMAT(end_date, '%Y-%m-%d')"), '>=', $date);
        // ->where('crttrainings.status', '=', '1');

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
                if ($result->status == 0) {
                    return $result->title . " (Tentative) ";
                }
                if ($result->status == 1) {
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
                $lastnominneDate = Carbon::parse($result->lastnominne)->format('Y-m-d');
                $start_date = Carbon::parse($result->start_date)->format('Y-m-d');
                $todayDate = Carbon::today()->format('Y-m-d');
                if ($lastnominneDate > $todayDate) {

                    $url = "https://vidyakosh.nic.in/user/mycourse";
                    if (!empty($result->lastnominne)) {
                        $lastnominne = $result->lastnominne;
                    } else {
                        $lastnominne = '';
                    }
                    $qrData =  "Training Name: " . $result->title . "\n" .
                        "Duration: " . $result->start_date . " to " .  $result->end_date . "\n" .
                        "Venue: " . $result->address . "\n" .
                        "Nomination Date: " . $lastnominne . "\n" .
                        "Apply for Training: " . $url;
                    return '<div class="qr-placeholder" data-qr="' . htmlspecialchars($qrData) . '" id="qr-' . $result->id . '">
                                <i class="fa fa-qrcode" aria-hidden="true" style="cursor:pointer;font-size:50px;"></i>
                            </div>';
                }
                if ($start_date > $todayDate) {
                    $qrData = "Closed";
                    return '<div class="qr-placeholder" data-qr="' . htmlspecialchars($qrData) . '" id="qr-' . $result->id . '">
                                <i class="fa fa-qrcode" aria-hidden="true" style="cursor:pointer;font-size:50px;"></i>
                            </div>';
                } else {
                    return '<p style="color: red;"><b> Nomination Closed. </b></p>';
                }
            })
            ->rawColumns(['state', 'title', 'venues', 'start_date', 'end_date', 'lastnominne', 'action'])
            ->make(true);
    }

    //     public function gettrainingcalendardata(Request $request){
    //     $date = $request->query('date'); // Example: "YYYY-mm-dd" ("2025-10-04");
    //     $state = $request->query('state');
    //     if ($state == "All") {
    //         $state = "";
    //     } else {
    //         $state = (int)$state;
    //     }
    //     $result = [];
    //     $query_1 = DB::table('crttrainings')
    //             ->join('states', 'states.id', '=', 'crttrainings.venue_state_id')
    //             ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
    //             ->select( 
    //                 'states.state',
    //                 'crttrainings.title', 
    //                 'venues.address',
    //                 DB::raw('DATE_FORMAT(crttrainings.start_date, "%d-%m-%Y") AS start_date'), 
    //                 DB::raw('DATE_FORMAT(crttrainings.end_date, "%d-%m-%Y") AS end_date')
    //             )
    //             ->where(DB::raw("DATE_FORMAT(start_date, '%Y-%m-%d')"), '<=' , $date)
    //             ->where(DB::raw("DATE_FORMAT(end_date, '%Y-%m-%d')"), '>=' , $date)
    //             ->where('crttrainings.status', '=', '1');

    //     if (!empty($state)) {
    //         $query_1->where('crttrainings.venue_state_id', $state);

    //     }
    //     $query_1->orderBy('states.state', 'ASC');
    //     $trainings = $query_1->get();
    //     if (!$trainings->isEmpty()) {
    //         $result = $trainings;
    //     }

    //     return DataTables::of($result)
    //         ->addIndexColumn()
    //         ->addColumn('state', function ($result) {
    //             return $result->state;
    //         })
    //         ->addColumn('title', function ($result) { 
    //             return $result->title;
    //         })
    //         ->addColumn('venues', function ($result) { 
    //             return $result->address;
    //         })
    //         ->addColumn('start_date', function ($result) {    
    //             return $result->start_date;
    //         })
    //         ->addColumn('end_date', function ($result) {  
    //             return $result->end_date;
    //         })
    //         ->rawColumns(['state','title', 'venues', 'start_date','end_date'])
    //         ->make(true);

    // }


    public function trainingcalendardata(Request $request)
    {
        $crtdata = DB::table('crttrainings')
            ->select('designations.designation', 'mode_of_training.name', 'training_fors.name as trainingforsname', 'training_types.title as type', 'crttrainings.id as  training_id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.training_type', 'venues.address', 'states.state', 'crttrainings.lastnominne', DB::raw('GROUP_CONCAT(designations.designation SEPARATOR ",") as designations_list'))
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'crttrainings.venue_state_id', '=', 'states.id')
            ->join('training_types', 'training_types.id', '=', 'crttrainings.training_type')
            ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'designations.id', '=', 'crt_designations.designation_id')
            ->join('mode_of_training', 'mode_of_training.id', '=', 'crttrainings.mode_of_training')
            ->join('training_fors', 'training_fors.id', '=', 'crttrainings.training_for_id')
            ->whereDate('crttrainings.start_date', '<=', $request->date)
            ->whereDate('crttrainings.end_date', '>=', $request->date);
        if ($request->date <= Carbon::now()) {
            $crtdata->where('crttrainings.status', '=', '1');
        }
        $crtdata1 = $crtdata->orderBy('crttrainings.start_date')
            ->groupBy('crttrainings.id') // Group by crttrainings.id to ensure each row represents one training
            ->get();

        $trainingIds = $crtdata1->pluck('training_id')->all();

        $curriculums = DB::table('crt_curriculum')
            ->whereIn('crt_id', $trainingIds)
            ->pluck('curriculum_file', 'crt_id');


        $crtdata1->each(function ($item) use ($curriculums) {
            $curriculumFile = $curriculums->get($item->training_id, '');

            if (auth()->check()) {
                // Check if the curriculum file exists
                $item->download_pdf = $curriculumFile
                    ? '<td class="pdf-doc"><a href="' . route('admin.curriculumView', ['curriculumDoc' => $curriculumFile]) . '" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a></td>'
                    : '<td class="pdf-doc"></td>';
            } else {
                // User not authenticated, no link is provided
                $item->download_pdf = '';
            }
        });

        return response()->json($crtdata1);
    }


    private function getColorForTrainingType($category_id)
    {
        // You can define your logic here to assign colors based on training types
        // For example:
        switch ($category_id) {
            // Main Cat
            case '1':
                return '#ff6d42';
            case '3':
                return '#913aa7';
            case '4':
                return '#6e7f29';
            case '5':
                return '#bb0000';
            case '6':
                return '#00aabb';
            case '8':
                return '#d7be0d';
            case '9':
                return '#a71111';
            case '10':
                return '#de3d83';
            case '11':
                return '#f67944';
            case '12':
                return '#a144f6';
            case '13':
                return '#37bbe4';
            case '15':
                return '#ca4747';
            case '16':
                return '#56ca70';
            case '18':
                return '#e7b300';
            case '25':
                return '#669900';
            case '19':
                return '#6699ff';
            case '20':
                return '#cc9900';
            case '22':
                return '#8701a9';
            case '23':
                return '#cc6699';
            case '25':
                return '#42a5f5';
                // Pending Cat
            case '2':
                return '#7bde83';
            case '7':
                return '#cfc014';
            case '14':
                return '#228c73';
            case '17':
                return '#99ff33';
            case '21':
                return '#339966';
            case '24':
                return '#ff0066';
            default:
                return '#000000';
        }
    }

    public function getTrainingTitleData(Request $request)
    {
        $crtdata = DB::table('crttrainings')
            ->select('designations.designation', 'mode_of_training.name', 'training_fors.name as trainingforsname', 'training_types.title as type', 'crttrainings.id as  training_id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.training_type', 'venues.address', 'crttrainings.lastnominne', 'states.state', DB::raw('GROUP_CONCAT(designations.designation SEPARATOR ",") as designations_list'))
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states', 'crttrainings.venue_state_id', '=', 'states.id')
            ->join('training_types', 'training_types.id', '=', 'crttrainings.training_type')
            ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'designations.id', '=', 'crt_designations.designation_id')
            ->join('mode_of_training', 'mode_of_training.id', '=', 'crttrainings.mode_of_training')
            ->join('training_fors', 'training_fors.id', '=', 'crttrainings.training_for_id')
            ->where('crttrainings.title', '=', $request->title)
            // ->where('crttrainings.status', '=', '1')
            ->orderBy('crttrainings.start_date')
            ->groupBy('crttrainings.id')
            ->get();


        $trainingIds = $crtdata->pluck('training_id')->all();

        $curriculums = DB::table('crt_curriculum')
            ->whereIn('crt_id', $trainingIds)
            ->pluck('curriculum_file', 'crt_id');

        $crtdata->each(function ($item) use ($curriculums) {
            $curriculumFile = $curriculums->get($item->training_id, '');

            if (auth()->check()) {
                // Check if the curriculum file exists
                $item->download_pdf = $curriculumFile
                    ? '<td class="pdf-doc"><a href="' . route('admin.curriculumView', ['curriculumDoc' => $curriculumFile]) . '" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a></td>'
                    : '<td class="pdf-doc"></td>';
            } else {
                // User not authenticated, no link is provided
                $item->download_pdf = '';
            }
        });
        return response()->json($crtdata);
    }


    public function newDashboard()
    {
        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();
        $getState = States::where('status', 1)->orderBy('state', 'asc')->get();
        return view($this->path . '.quicklinks.new-dashboard', compact('guestUserIPaddress', 'getState'));
    }
}
