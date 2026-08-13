<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\CheckcontentController;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use App\Models\BillSanctionOrder;
use App\Models\Userdetail;
use App\Models\Track;
use App\Models\Crttraining;
use App\Models\FileUploadMaxSize;
use DateTime;
use DB;
use Response;
use Validator;

class BillSanctionController extends Controller
{
  
    // Start Report
    function rptIndex() {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
     //   $track  = DB::table('tracks')->where('department_id', $departmentid)->where(['status' => '1', 'published' => '1'])->select('name','id')->orderBy('name','asc')->get();
        $track=Track::where('status',1)->orderBy('id', 'ASC')->get();
        return view('backend.bill.bill-sanction-rpt', compact('track'));
    }
   
   /* Dated 26 April 2024
   ** Bill & Sanction Order @ parameter Training and venues
   ** @Author Saroj Thakur
   */
    public function trainingTrackList(Request $request) {
        $track_id = $request->track_id; 
        $type = $request->type;
        $from_date = $request->from_date;
        $to_date = $request->to_date;
    
        $training  = DB::table('crttrainings')
            ->join('states', 'states.id', '=', 'crttrainings.state_id')
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->select(DB::raw("CONCAT(crttrainings.title, ' (', DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y'), ')') AS title"),'venues.address','crttrainings.venue_id','crttrainings.track_id','crttrainings.id','crttrainings.start_date','crttrainings.end_date','crttrainings.training_for','states.state as hostingstate')
            ->where('crttrainings.status', '1')
            ->whereIn('crttrainings.training_type', ['6', '7'])
            ->where('crttrainings.mode_of_training','!=', '1')
            ->where(function($query) use($from_date,$to_date){
                if($from_date!= '' && $to_date!=''){
                    $query->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$from_date, $to_date])
                        ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$from_date, $to_date]);
                   
                  
                }
            })
            ->where(function($query) use($track_id){
                if ($track_id != null) {
                    $query->whereIn('crttrainings.track_id',$track_id);
                }
            });
    
        if($type == 2){
            $training->groupBy('crttrainings.venue_id')->orderBy('venues.address','asc');
        }else{
            $training->orderBy('crttrainings.start_date','DESC');
        }

        $training = $training->get();
       
        return $training;

    }
    /* 
    ** Start Bill & Sanction Order
    */

    public function getRPTData(Request $request)
    {
        $from_date = $request->from_date;
        $track_id = $request->track_id;
        $to_date = $request->to_date;
        $training = $request->training;
        $type = $request->type;

        $qry = DB::table('crttrainings')
            ->select(
                'crttrainings.title','crttrainings.id AS training_id','venues.address',
                DB::raw("CONCAT(DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y')) AS duration")
            )
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->whereIn('crttrainings.training_type', ['6', '7'])
            ->whereIn('crttrainings.training_for_id', ['1', '2'])
            ->where('crttrainings.status', '1');
            if($type ==2){
                if ($request->training != null) {
                    $qry->whereIn('crttrainings.track_id', $track_id);
                    $qry->whereIn('crttrainings.venue_id', $training);
                    $qry->where(function($query) use($from_date,$to_date){
                        $query->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$from_date, $to_date])
                        ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$from_date, $to_date]);
                           
                    });
                    
                }
               
            }else{
                if ($request->training != null) {
                    $qry->whereIn('crttrainings.id', $training);
                }
            }
       
            
            $training = $qry->orderBy('crttrainings.start_date','desc')
            ->get();
            
        return DataTables::of($training)
            ->addIndexColumn()

            
            ->addColumn('action', function ($q)  {
                $datas = BillSanctionOrder::where('training_id', $q->training_id)->get()->toArray();
                return view('backend.bill.partials.uploadBillRptdata', ['documentId' => $q->training_id, 'data' => $datas, 'action_only' => 'action_only'])->render();

            })

            // Bill Order
            ->addColumn('bill_no', function($q){
                $datas = BillSanctionOrder::where('training_id', $q->training_id)->get()->toArray(); 
                $bill_no = '';
                if(isset($datas[0]['bill_no'])) {
                    $bill_no = $datas[0]['bill_no'];
                }     
                return $bill_no;
            })
            ->addColumn('bill_date', function($q){
                $datas = BillSanctionOrder::where('training_id', $q->training_id)->get()->toArray(); 
                $bill_date = '';
                if(isset($datas[0]['bill_date'])) {
                    $date = new DateTime($datas[0]['bill_date']);
                    $bill_date = $date->format('d-m-Y');
                }   
                return $bill_date;
            })
            ->addColumn('bill_amount', function($q){
                $datas = BillSanctionOrder::where('training_id', $q->training_id)->get()->toArray(); 
                $bill_amount = '';
                if(isset($datas[0]['bill_amount'])) {
                    if ($datas[0]['sponsored_by'] == 'NIC') {
                        $bill_amount = number_format($datas[0]['bill_amount'], 2);
                    }
                }     
                return $bill_amount;
            })

            // Sanction Order

            ->addColumn('sanction_no', function($q){
                $datas = BillSanctionOrder::where('training_id', $q->training_id)->get()->toArray(); 
                $sanction_no = '';
                if(isset($datas[0]['sanction_order_no'])) {
                    $sanction_no = $datas[0]['sanction_order_no'];
                }     
                return $sanction_no;
            })
            ->addColumn('sanction_date', function($q){
                $datas = BillSanctionOrder::where('training_id', $q->training_id)->get()->toArray(); 
                $sanction_date = '';
                if(isset($datas[0]['sanction_order_date'])) {
                    $date = new DateTime($datas[0]['sanction_order_date']);
                    $sanction_date = $date->format('d-m-Y');
                }   
                return $sanction_date;
            })
            ->addColumn('sanction_amount', function($q){
                $datas = BillSanctionOrder::where('training_id', $q->training_id)->get()->toArray(); 
                $sanction_amount = '';
                if(isset($datas[0]['sanction_order_amount'])) {
                    if ($datas[0]['sponsored_by'] == 'NIC') {
                        $sanction_amount = number_format($datas[0]['sanction_order_amount'], 2);
                    }
                }     
                return $sanction_amount;
            })

            // Payments
            ->addColumn('utr_no', function($q){
                $datas = BillSanctionOrder::where('training_id', $q->training_id)->get()->toArray(); 
                $utr_no = '';
                if(isset($datas[0]['utr_no'])) {
                    $utr_no = $datas[0]['utr_no'];
                }     
                return $utr_no;
            })
            ->addColumn('utr_date', function($q){
                $datas = BillSanctionOrder::where('training_id', $q->training_id)->get()->toArray(); 
                $utr_date = '';
                if(isset($datas[0]['utr_date'])) {
                    $date = new DateTime($datas[0]['utr_date']);
                    $utr_date = $date->format('d-m-Y');
                }       
                return $utr_date;
            })
            ->addColumn('amount', function($q){
                $datas = BillSanctionOrder::where('training_id', $q->training_id)->get()->toArray(); 
                $amount = '';
                if(isset($datas[0]['amount'])) {
                    if ($datas[0]['sponsored_by'] == 'NIC') {
                        $amount = number_format($datas[0]['amount'], 2);
                    }
                }     
                return $amount;
            })

            ->rawColumns(['action','bill_no','bill_date','bill_amount','sanction_no','sanction_date','sanction_amount','utr_no','utr_date','amount'])
            ->make();
    }
    // End Bill & Sanction Order Report

    function index() {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $track  = DB::table('tracks')->where('department_id', $departmentid)->where(['status' => '1', 'published' => '1'])->select('name','id')->orderBy('name','asc')->get();
        
        return view('backend.bill.bill-sanction-record', compact('track'));
    }

    public function getData(Request $request)
    {
        $from_date = $request->from_date;
        $track_id = $request->track_id;
        $to_date = $request->to_date;
        
        $qry = DB::table('attendances')
            ->select(
                'crttrainings.title','attendances.status','attendances.training_id','venues.address',
                DB::raw("CONCAT(DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y')) AS duration")
            )
            ->join('crttrainings', 'crttrainings.id', '=', 'attendances.training_id')
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->where('attendances.status', '1');
            if ($request->track_id != null) {
                $qry ->whereIn('crttrainings.track_id', $track_id);
            }
            if($from_date != null && $to_date != null){
                $qry->where(function($query) use($from_date,$to_date){
                    $query->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$from_date, $to_date])
                        ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$from_date, $to_date]);
            });
            
               
            }
            $training = $qry->groupBy('attendances.training_id')
            ->orderBy('crttrainings.start_date','desc')
            ->get();

        return DataTables::of($training)
            ->addIndexColumn()

            
            ->addColumn('action', function ($q)  {
                $datas = BillSanctionOrder::where('training_id', $q->training_id)->get()->toArray();
                return view('backend.bill.partials.uploadBillAction', ['documentId' => $q->training_id, 'data' => $datas, 'action_only' => 'action_only'])->render();

            })

            ->addColumn('bill_action', function ($q)  {
                $datas = BillSanctionOrder::where('training_id', $q->training_id)->get()->toArray();
                return view('backend.bill.partials.uploadBillAction', ['documentId' => $q->training_id, 'data' => $datas,'action_only' => 'bill_action'])->render();

            })
            ->addColumn('sanction_action', function ($q)  {
                $datas = BillSanctionOrder::where('training_id', $q->training_id)->get()->toArray();
                return view('backend.bill.partials.uploadBillAction', ['documentId' => $q->training_id, 'data' => $datas,'action_only' => 'sanction_action'])->render();

            })
            ->addColumn('amount', function ($q)  {
                $datas = BillSanctionOrder::where('training_id', $q->training_id)->get()->toArray();
                return view('backend.bill.partials.uploadBillAction', ['documentId' => $q->training_id, 'data' => $datas,'action_only' => 'amount'])->render();

            })
            ->rawColumns(['action','bill_action','sanction_action','amount'])
            ->make();
    }


    function uploadBillSanction($id , $SectionId) {
        $SectionId = $SectionId;
        $training_id = $id;
        $trainings  = DB::table('crttrainings')
            ->select('title', DB::raw("CONCAT(DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y')) AS duration"))
            ->where(['id' => $training_id])
            ->get()->toArray();
            $training_name = $duration = '';
        
            foreach ($trainings as $val) {
                $training_name = $val->title;
                $duration = $val->duration;
            }

            $datas = BillSanctionOrder::where('training_id', $training_id)->get()->toArray();
            if (count($datas) > 0) {
                $data = $datas[0];
            } else{
                $data = [];
            }
            $fileMaxSize=FileUploadMaxSize::where('status',1)->pluck('size')->first(); 
        return view('backend.bill.upload-bill-sanction', compact('training_name','duration','training_id','data','fileMaxSize', 'SectionId'));

    }

    function uploadBillSanctionData(Request $request) {

        $size=FileUploadMaxSize::where('status',1)->pluck('size')->first();
         // Server-side validation
         if (($request->status == 0) && ($request->sponsored_by == 'NIC') && ($request->section_id == 1)) {
            $validator = Validator::make($request->all(), [
                'bill_no' => 'required|string|max:255',
                'bill_date' => 'required|date',
                'gst_bill_amount' => 'numeric',
                'bill_amount' => 'required|numeric',
                'sanction_order_no' => 'required|string|max:255',
                'sanction_order_date' => 'required|date',
                'sanction_order_amount' => 'required|numeric',
                'status' => 'required|numeric',
                'bill_file' =>  'required_without:oldBillFile|max:'.$size,
                'sanction_order_file' =>  'required_without:oldSanctionFile|max:'.$size,
                'sponsored_by' => 'required|string',

            ]);

            // If validation fails, return error messages
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
        }




        if (($request->status == 0) && ($request->sponsored_by == 'NIC') && ($request->section_idd == 2)) {
            $validator = Validator::make($request->all(), [
                'bill_no' => 'required|string|max:255',
                'bill_date' => 'required|date',
                'gst_bill_amount' => 'numeric',
                'bill_amount' => 'required|numeric',
                'sanction_order_no' => 'required|string|max:255',
                'sanction_order_date' => 'required|date',
                'sanction_order_amount' => 'required|numeric',
                'bill_file' =>  'required_without:oldBillFile|max:'.$size,
                'sanction_order_file' =>  'required_without:oldSanctionFile|max:'.$size,
                'utr_no' => 'required|string|max:255',
                'utr_date' => 'required|date',
                'amount' => 'required|numeric',
                'status' => 'required|numeric',
                'sponsored_by' => 'required|string',

            ]);

            // If validation fails, return error messages
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
        }


        if (($request->status == 1) && ($request->sponsored_by == 'NIC') && ($request->section_idd == 2)) {
            $validator = Validator::make($request->all(), [
                'bill_no' => 'required|string|max:255',
                'bill_date' => 'required|date',
                'gst_bill_amount' => 'numeric',
                'bill_amount' => 'required|numeric',
                'sanction_order_no' => 'required|string|max:255',
                'sanction_order_date' => 'required|date',
                'sanction_order_amount' => 'required|numeric',
                'bill_file' =>  'required_without:oldBillFile|max:'.$size,
                'sanction_order_file' =>  'required_without:oldSanctionFile|max:'.$size,
                'utr_no' => 'required|string|max:255',
                'utr_date' => 'required|date',
                'amount' => 'required|numeric',
                'status' => 'required|numeric',
                'sponsored_by' => 'required|string',

            ]);

            // If validation fails, return error messages
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
        }

        if (($request->section_id == 1) && ($request->status == 0) && ($request->sponsored_by == 'NIC')) {
            $requestData = [
                'created_by' => auth()->user()->id,
                'bill_no' => $request->bill_no,
                'bill_date' => $request->bill_date,
                'gst_bill_amount' => $request->gst_bill_amount,
                'bill_amount' => $request->bill_amount,
                'sanction_order_no' => $request->sanction_order_no,
                'sanction_order_date' => $request->sanction_order_date,
                'sanction_order_amount' => $request->sanction_order_amount,
                'amount' => $request->sanction_order_amount,
                'status' => $request->status,
                'sponsored_by' => $request->sponsored_by,
            ];
        }

        if (($request->section_idd == 2) && ($request->status == 0) && ($request->sponsored_by == 'NIC')) {
            $requestData = [
                'created_by' => auth()->user()->id,
                'bill_no' => $request->bill_no,
                'bill_date' => $request->bill_date,
                'gst_bill_amount' => $request->gst_bill_amount,
                'bill_amount' => $request->bill_amount,
                'sanction_order_no' => $request->sanction_order_no,
                'sanction_order_date' => $request->sanction_order_date,
                'sanction_order_amount' => $request->sanction_order_amount,
                'amount' => $request->amount,
                'utr_no' => $request->utr_no,
                'utr_date' => $request->utr_date,
                'status' => $request->status,
                'sponsored_by' => $request->sponsored_by,
            ];
        }



        if (($request->section_idd == 2) && $request->status == 1 && ($request->sponsored_by == 'NIC')) {
            $requestData = [
                'created_by' => auth()->user()->id,
                'bill_no' => $request->bill_no,
                'bill_date' => $request->bill_date,
                'gst_bill_amount' => $request->gst_bill_amount,
                'bill_amount' => $request->bill_amount,
                'sanction_order_no' => $request->sanction_order_no,
                'sanction_order_date' => $request->sanction_order_date,
                'sanction_order_amount' => $request->sanction_order_amount,
                'utr_no' => $request->utr_no,
                'utr_date' => $request->utr_date,
                'amount' => $request->amount,
                'status' => $request->status,
                'sponsored_by' => $request->sponsored_by,
            ];
        }


        if ($request->sponsored_by == 'Other Inst.') {
            $requestData = [
                'created_by' => auth()->user()->id,
                'status' => $request->status,
                'sponsored_by' => $request->sponsored_by,
            ];
        }
        
        // Bill File Order
        if ($request->hasFile('bill_file') && $request->file('bill_file')->isValid()) {

            $file = $request->file('bill_file');
            $filetype = strtolower(preg_replace('/\\s+/', '_', $request->title));
            $file_name = auth()->user()->emp_code . "_" . $filetype . "_" . time() . ".pdf";

            // Move the file to the storage path
            $path = storage_path() . '/bill_order';
            $file->move($path, $file_name);

            // Update the document file name in the request data
            $requestData['bill_file'] = $file_name;

            // Start pdf content check
            $chkdata = CheckcontentController::checkContent($path, $file_name);

            if (isset($chkdata['type']) && $chkdata['type'] == 'error') {
                return ['msg' => $chkdata['msg'], 'type' => 'success'];
            }
            // End pdf content check
        }

        // Sanction File Order
        if ($request->hasFile('sanction_order_file') && $request->file('sanction_order_file')->isValid()) {

            $file = $request->file('sanction_order_file');
            $filetype = strtolower(preg_replace('/\\s+/', '_', $request->title));
            $file_name = auth()->user()->emp_code . "_" . $filetype . "_" . time() . ".pdf";

            // Move the file to the storage path
            $path = storage_path() . '/sanction_order';
            $file->move($path, $file_name);

            // Update the document file name in the request data
            $requestData['sanction_order_file'] = $file_name;

            // Start pdf content check
            $chkdata = CheckcontentController::checkContent($path, $file_name);

            if (isset($chkdata['type']) && $chkdata['type'] == 'error') {
                return ['msg' => $chkdata['msg'], 'type' => 'success'];
            }
            // End pdf content check
        }



        if (BillSanctionOrder::where('training_id', $request->training_id)->exists()) {
            // Record exists
            BillSanctionOrder::where('training_id', $request->training_id)->update($requestData);
            if ($request->status == 0) {
                return ['msg' => 'Updated Successfully', 'type' => 'success'];
            } else {
                return ['msg' => 'The data has been saved successfully.', 'type' => 'success'];
            }
        } else {
            $requestData['training_id'] = $request->training_id;
            // Record does not exist
            BillSanctionOrder::create($requestData);
            if ($request->status == 0) {
                return ['msg' => 'The data has been saved as a draft successfully.', 'type' => 'success'];
            } else {
                return ['msg' => 'The data has been saved successfully.', 'type' => 'success'];
            }
        }
    }

    public function viewBillDocument($billDoc)
    {
        $filePath = storage_path("bill_order/" . $billDoc);
    
        if (file_exists($filePath)) {
            return Response::file($filePath);
        }
        abort(404);
    }

    public function viewSanctionDocument($sanctionDoc)
    {
        $filePath = storage_path("sanction_order/" . $sanctionDoc);
    
        if (file_exists($filePath)) {
            return Response::file($filePath);
        }
        abort(404);
    }

    
}
