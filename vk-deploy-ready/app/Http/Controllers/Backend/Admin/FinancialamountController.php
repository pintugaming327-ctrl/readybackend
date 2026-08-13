<?php

namespace App\Http\Controllers\Backend\Admin;


use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use App\Models\Userdetail;
use App\Models\Track;
use App\Models\Crttraining;
use Carbon\Carbon;
use DateTime;
use DB;
use Response;
use Validator;

class FinancialamountController extends Controller
{

    // Start Report
    function financialamount_list()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $track = Track::where('status', 1)->orderBy('id', 'ASC')->get();
        return view('backend.financialamount.add_financialamount', compact('track'));
    }

    public function getfinancialamountData(Request $request)
    {
        $track_id = $request->track_id;
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $status = $request->status;

        $qry = DB::table('crttrainings')
            ->select(
                'crttrainings.title',
                'crttrainings.status',
                'crttrainings.id as training_id',
                'venues.address',
                'crttrainings.approved_amount',
                'crttrainings.ifd_no',
                'crttrainings.ifd_date',
                DB::raw("CONCAT(DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y')) AS duration")
            )
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->whereIn('crttrainings.mode_of_training', [0,3])
            ->where('crttrainings.event_type', 0)
            ->whereIn('crttrainings.training_for_id', [1, 2]);
        if ($request->track_id != null) {
            $qry->whereIn('crttrainings.track_id', $track_id);
        }
        if ($request->status != null) {
            $qry->whereIn('crttrainings.status', $status);
        }
        if ($from_date != null && $to_date != null) {
            $qry->where(function ($query) use ($from_date, $to_date) {
                $query->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$from_date, $to_date])
                    ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$from_date, $to_date]);
            });
        }
        $training = $qry->orderBy('crttrainings.start_date', 'desc')->get();

        return DataTables::of($training)
            ->addIndexColumn()
            ->addColumn('ifd_date', function ($q) {
                $ifd_date = isset($q->ifd_date) ? date("d-m-Y", strtotime($q->ifd_date)) : '';
                return $ifd_date;
            })
            ->addColumn('approved_amount', function ($q) {
                $approved_amount = isset($q->approved_amount) ? number_format($q->approved_amount, 2) : '';
                return $approved_amount;
            })
            ->addColumn('training_status', function ($q) {
                $training_status = ($q->status == 1) ? '<span style="color:blue">Published</span>' : '<span style="color:red">Unpublished</span>';
                return $training_status;
            })
            ->addColumn('action', function ($q) {
                if ($q->approved_amount != '') {
                    $edit = '<button class="btn btn-xs btn-info mb-1" disabled="disabled"><i class="icon-pencil"></i> </button>';
                } else {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.financialamount_edit', ['id' => $q->training_id])])->render();
                }
                return $edit;
            })

            ->rawColumns(['action', 'ifd_date', 'approved_amount', 'training_status'])
            ->make();
    }

    function uploadfinancialamount_edit($id)
    {

        $training_id = $id;
        $trainings  = DB::table('crttrainings')
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->select('crttrainings.title', 'crttrainings.id', 'venues.address', 'crttrainings.approved_amount', 'crttrainings.ifd_no', 'crttrainings.ifd_date', DB::raw("CONCAT(DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y')) AS duration"))
            ->where('crttrainings.id', $training_id)
            ->first();

        return view('backend.financialamount.financialamount', compact('trainings'));
    }

    function updatefinancialamountData(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'ifd_no' => 'required|string|max:255',
            'ifd_date' => 'required|date',
            'approved_amount' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }


        $requestData = [
            'ifd_no' => $request->ifd_no,
            'ifd_date' => $request->ifd_date,
            'approved_amount' => $request->approved_amount,
        ];

        Crttraining::where('id', $request->training_id)->update($requestData);
        return ['msg' => 'Updated Successfully', 'type' => 'success'];
    }


    function expenditureDateListSearch()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        $track = Track::where('status', 1)->orderBy('id', 'ASC')->get();
        return view('backend.financialamount.expenditure_financial_year', compact('track'));
    }

    public function expenditurefinancialtrainingTrackList(Request $request)
    {
        $track_id = $request->track_id;
        $type = $request->type;

        $from_date = $request->from_date;
        $to_date = $request->to_date;


        $training  = DB::table('crttrainings')
            ->join('states', 'states.id', '=', 'crttrainings.state_id')
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->select(DB::raw("CONCAT(crttrainings.title, ' (', DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y'), ')') AS title"), 'venues.address', 'crttrainings.venue_id', 'crttrainings.track_id', 'crttrainings.id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.training_for', 'states.state as hostingstate')
            ->where('crttrainings.status', '1')
            ->whereIn('crttrainings.training_type', ['6', '7'])
            ->where('crttrainings.mode_of_training', '!=', '1')
            ->whereIn('crttrainings.training_for_id', ['1', '2'])
            ->where(function ($query) use ($from_date, $to_date) {
                if ($from_date != '' && $to_date != '') {
                    $query->whereBetween('crttrainings.start_date', [$from_date, $to_date]);
                    $query->orWhereBetween('crttrainings.end_date', [$from_date, $to_date]);
                }
            })
            ->where(function ($query) use ($track_id) {
                if ($track_id != null) {
                    $query->whereIn('crttrainings.track_id', $track_id);
                }
            });

        if ($type == 2) {
            $training->groupBy('crttrainings.venue_id')->orderBy('venues.address', 'asc');
        } else {
            $training->orderBy('crttrainings.start_date', 'Desc');
        }

        $training = $training->get();

        return $training;
    }

    public function getexpenditurefinancialData(Request $request)
    {
        $from_date = $request->from_date;
        $track_id = $request->track_id;
        $to_date = $request->to_date;
        $training = $request->training;
        $type = $request->type;

        // $financialYearfunct = $request->financialYearfunct;
        // $currentYear = date('Y');

        // if($financialYearfunct == 1 || $financialYearfunct == null){
        //     if (date('m-d') < '04-01') {
        //     // Financial year from previous year (e.g., 2023-04-01 to 2024-03-31)
        //         $from_date = ($currentYear - 1) . "-04-01";
        //         $to_date = $currentYear . "-03-31";
        //     } else {
        //     // Financial year from current year (e.g., 2024-04-01 to 2025-03-31)
        //         $from_date = $currentYear . "-04-01";
        //         $to_date = ($currentYear + 1) . "-03-31";
        //     }
        // }else{
        //     $from_date = $request->from_date;
        //     $to_date = $request->to_date;
        // }

        $qry = DB::table('crttrainings')
            // ->select(
            //     'crttrainings.title','crttrainings.id AS training_id','venues.address','crttrainings.approved_amount',
            //     'crttrainings.ifd_no','crttrainings.ifd_date','tracks.name as track_name',
            //     DB::raw("CONCAT(DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y')) AS duration") 
            // )
            ->select(
                'crttrainings.title',
                'crttrainings.id AS training_id',
                'venues.address',
                'crttrainings.approved_amount',
                'crttrainings.ifd_no',
                'crttrainings.ifd_date',
                'tracks.name as track_name',
                DB::raw("CONCAT(DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y')) AS duration"),
                DB::raw("
                        CONCAT(
                            IF(MONTH(bill_sanction_orders.sanction_order_date) >= 4, 
                                YEAR(bill_sanction_orders.sanction_order_date), 
                                YEAR(bill_sanction_orders.sanction_order_date) - 1
                            ),
                            '-', 
                            IF(MONTH(bill_sanction_orders.sanction_order_date) >= 4, 
                                YEAR(bill_sanction_orders.sanction_order_date) + 1, 
                                YEAR(bill_sanction_orders.sanction_order_date)
                            )
                        ) AS payment_financial_year
                    ")
            )
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->join('tracks', 'tracks.id', '=', 'crttrainings.track_id')
            ->join('bill_sanction_orders', 'bill_sanction_orders.training_id', '=', 'crttrainings.id')
            ->whereIn('crttrainings.training_type', ['6', '7'])
            ->whereIn('crttrainings.training_for_id', ['1', '2'])
            ->where('crttrainings.status', '1');
        if ($type == 2) {
            if ($request->training != null) {
                $qry->whereIn('crttrainings.track_id', $track_id);
                $qry->whereIn('crttrainings.venue_id', $training);
                $qry->where(function ($query) use ($from_date, $to_date) {
                    $query->whereBetween('crttrainings.start_date', [$from_date, $to_date]);
                    $query->orWhereBetween('crttrainings.end_date', [$from_date, $to_date]);
                    // $query->whereBetween('bill_sanction_orders.utr_date', [$from_date, $to_date]);
                    // $query->orWhereBetween('bill_sanction_orders.end_date', [$from_date, $to_date]);
                });
            }
        } else {
            if ($request->training != null) {
                $qry->whereIn('crttrainings.id', $training);
                // $qry->where(function($query) use($from_date,$to_date){
                //   $query->whereBetween('bill_sanction_orders.utr_date', [$from_date, $to_date]);  
                //  });
            }
        }
        // $training = $qry->orderBy('crttrainings.start_date', 'desc')
        $training = $qry->orderBy('bill_sanction_orders.sanction_order_date', 'asc')
            ->get();

        return DataTables::of($training)
            ->addIndexColumn()
            ->addColumn('trainingtitle', function ($q) {
                $data = DB::table('bill_sanction_orders')->select('sanction_order_no', 'bill_no')->where('training_id', $q->training_id)->first();
                return isset($data->bill_no) && isset($data->sanction_order_no) ? '<span style="color:green">' . $q->title . '</span>' : (isset($data->bill_no) ? '<span style="color:orange">' . $q->title . '</span>' : '<span style="color:red">' . $q->title . '</span>');
                return $view;
            })
            ->addColumn('approved_amount', function ($q) {
                return isset($q->approved_amount) ? number_format($q->approved_amount, 2) : '0';
            })
            ->addColumn('ifd_no_date', function ($q) {
                return isset($q->ifd_no) ? $q->ifd_no . ' / ' . Carbon::parse($q->ifd_date)->format('d-m-Y') : '---';
            })
            ->addColumn('bill_no_date', function ($q) {
                $data = DB::table('bill_sanction_orders')->select('bill_no', 'bill_date','bill_file')
                    ->where('training_id', $q->training_id)->first();
                    $billpdf = '<a href="' . route('admin.bill-view', ['billDoc' => $data->bill_file ?? '#']) . '" 
            style="font-size: 25px" target="_blank" 
            data-toggle="tooltip" data-placement="top" title="View Document">
            <img src="' . url('/assets/img/PDF_file_icon.svg.webp') . '" style="width: 20px">
            </a>';
            
                return isset($data->bill_no) ? $data->bill_no . ' / ' . Carbon::parse($data->bill_date)->format('d-m-Y').' <br/> '. $billpdf : '---';
            })
             ->addColumn('gst_bill_amount', function ($q) {
                $data = DB::table('bill_sanction_orders')->select('gst_bill_amount')
                    ->where('training_id', $q->training_id)->first();
                return isset($data->gst_bill_amount) ? number_format($data->gst_bill_amount, 2) : '0';
            })
            ->addColumn('bill_amount', function ($q) {
                $data = DB::table('bill_sanction_orders')->select('bill_amount')
                    ->where('training_id', $q->training_id)->first();
                return isset($data->bill_amount) ? number_format($data->bill_amount, 2) : '0';
            })
           ->addColumn('sanction_order_no_date', function ($q) {
                $data = DB::table('bill_sanction_orders')->select('sanction_order_no', 'sanction_order_date','sanction_order_file')
                    ->where('training_id', $q->training_id)->first();

                    $sanctionpdf = '<a href="' . route('admin.sanction-view', ['sanctionDoc' => $data->sanction_order_file ?? '#']) . '" 
            style="font-size: 25px" target="_blank" 
            data-toggle="tooltip" data-placement="top" title="View Document">
            <img src="' . url('/assets/img/PDF_file_icon.svg.webp') . '" style="width: 20px">
            </a>';
                return isset($data->sanction_order_no) ? $data->sanction_order_no . ' / ' . Carbon::parse($data->sanction_order_date)->format('d-m-Y').' <br/> '. $sanctionpdf : '---';
            })
            ->addColumn('sanctioned_amount', function ($q) {
                $data = DB::table('bill_sanction_orders')->select('sanction_order_amount')
                    ->where('training_id', $q->training_id)->first();
                return isset($data->sanction_order_amount) ? number_format($data->sanction_order_amount, 2) : '0';
            })
            ->addColumn('UTR_no', function ($q) {
                $data = DB::table('bill_sanction_orders')->select('utr_no')
                    ->where('training_id', $q->training_id)->first();
                return isset($data->utr_no) ? $data->utr_no : '---';
            })
            ->addColumn('released_amount', function ($q) {
                $data = DB::table('bill_sanction_orders')->select('amount')
                    ->where('training_id', $q->training_id)->first();
                return isset($data->amount) ? number_format($data->amount, 2) : '0';
            })

            // ->addColumn('payment_status', function ($q) {
            //     $data = DB::table('bill_sanction_orders')->select('sanction_order_no', 'bill_no')
            //         ->where('training_id', $q->training_id)->first();
            //     return isset($data->bill_no) && isset($data->sanction_order_no) ? '<span style="color:green">Payment Done</span>' : (isset($data->bill_no) ? '<span style="color:orange">Under Process</span>' : '<span style="color:red">Pending</span>');
            // })
            ->addColumn('payment_status', function ($q) {
                $data = DB::table('bill_sanction_orders')
                    ->select('sanction_order_no', 'bill_no', 'utr_no')
                    ->where('training_id', $q->training_id)
                    ->first();

                if ($data && $data->utr_no) {
                    return $data->bill_no
                        ? '<span style="color:green">Payment Done</span>'
                        : '<span style="color:orange">Under Process</span>';
                }

                return '<span style="color:red">Pending</span>';
            })

            ->addColumn('attendees', function ($q) {
                $data = DB::table('attendances')
                    ->select(DB::raw('COUNT(DISTINCT attendances_history.user_id) as totaldata'))
                    ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
                    ->where('attendances.training_id', $q->training_id)
                    ->where('attendances_history.present', '1')
                    ->groupBy('attendances.training_id')
                    ->first();
                return isset($data->totaldata) ? $data->totaldata : 'NA';
            })

            ->rawColumns(['attendees', 'trainingtitle', 'payment_status', 'approved_amount', 'bill_no_date', 'bill_amount', 'sanction_order_no_date', 'sanctioned_amount', 'UTR_no', 'released_amount'])
            ->make();
    }
}
