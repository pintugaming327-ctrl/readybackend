<?php

namespace App\Http\Controllers\Backend\Admin;
use App\Exceptions\GeneralException;
use DB;
use Mail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;
use Auth;
use DateTime;
use App\Models\Userdetail;

class MarksUploadController extends Controller
{

    public function marksupload()
    {
       return $this->getTrainingList(0);
    }

    public function marksuploaddraft()
    {
       return $this->getTrainingList(1);
    }

    public function marksuploadcompleted()
    {
       return $this->getTrainingList(2);
    }

    public function getTrainingList($status)
    {
        $isHQAdmin = DB::table('user_tracks')->where('user_id', auth()->user()->id)->count();
       
        if (isset(auth()->user()->id)) {

            if ($isHQAdmin > 0) {
            } else {
                if (auth()->user()->is_admin != 1) {
                    return abort(401);
                }
            }
        }

        
        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;
       
        //$studentid = auth()->user()->id;
        $stateadmin = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('users.id', $studentid)->where('users.is_admin', '1')
            ->where('locations.parent_office_id', '!=', 0)->groupby('user_details.user_id')->count();
           
        $qry = DB::table('attendances')
                ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id');
            if ($status != 0) {
                $qry->join('marks_upload', 'attendances.training_id', '=', 'marks_upload.crtid');
            }
            $attendance = $qry
                ->select('attendances.id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.id', 'crttrainings.title');
            if ($status != 0) {
                $qry->where('marks_upload.status', $status);
            }
            if ($stateadmin > 0) {
               
                $qry->where('crttrainings.training_for', 'State');
            } else {
                $qry->whereNotIn('crttrainings.training_for', ['State']);
            }
            $attendance = $qry
                ->where('crttrainings.department_id', $departmentid)
                ->where('crttrainings.status', '1')
                ->where('crttrainings.test_of_training', '1')
                ->groupBy('attendances.training_id')
                ->orderBy('crttrainings.start_date', 'desc')
                ->get();

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();
        return view('backend.marksupload.addmarksupload', compact('attendance', 'departmentid', 'year'));
    }
    

// *********** Upload CSV Marks **********

    public function uploadMarks(Request $request) {
        $csvFile = $request->file('file');
        $training_id = $request->input('training_id');
        $loginUser = auth()->user()->id;

        if($training_id == ''){
            return array('type' => 'warning', 'msg' => 'Please select training.');
        }
        if($csvFile == ''){
            return array('type' => 'warning', 'msg' => 'Please choose file.');
        }
        

        $records = CsvController::csv_to_array($csvFile);
        
        if (empty($records)) {
            return array('type' => 'warning', 'msg' => 'CSV file is empty.');
        }
        $headarr = array();
        $delimiter = ',';

        if (($handle = fopen($csvFile, 'r')) !== FALSE) {
            $c = 0;
            while (($row1 = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
                $headarr = $row1;
                $c++;
                if ($c >= 1) {
                    break;
                }
            }
            fclose($handle);
        }

        // Check Header Array Value
        $checkArray = ['Emp Code', 'Total Marks', 'Marks Obtained'];

        // Check if there are no differences between the two arrays
        $differences = array_diff($checkArray, $headarr);

        if (empty($differences)) {

        } else {
            return array('type' => 'warning', 'msg' => 'Values do not exist in the header: ' . implode(', ', $differences).'. Please download the sample CSV file.');
        }

        $row = 1;
        $count = 0;
        $emp_code = $total_marks = $marks_obtained = '';
        foreach ($records as $cnt => $head) {
            $row++;
            $count++;
            foreach ($head as $a => $b) {
                if ($headarr[$a] == 'Emp Code') {
                    $emp_code = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
                } 

                if ($headarr[$a] == 'Total Marks') {
                    $total_marks = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
                }

                if ($headarr[$a] == 'Marks Obtained') {
                    $marks_obtained = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
                } 
                
            } // End Foreach

            // Validation
            $userDetails = Userdetail::UserDetails($emp_code);
            if ($emp_code == '') {
                return array('type' => 'warning', 'msg' => 'Please Enter Emp Code on row ' . $row);
            } else if(!is_numeric($emp_code)) {
                return array('type' => 'warning', 'msg' => 'Please enter only Numeric value for Emp Code on row : ' . $row);
            } else if($userDetails == null){
                return array('type' => 'warning', 'msg' => 'The employee code is not valid on row : ' . $row);
            }

            if ($total_marks == '') {
                return array('type' => 'warning', 'msg' => 'Please Enter Total Marks on row ' . $row);
            } else if(!is_numeric($total_marks)) {
                return array('type' => 'warning', 'msg' => 'Please enter only Numeric value for Total Marks on row : ' . $row);
            }

            if ($marks_obtained == '') {
                return array('type' => 'warning', 'msg' => 'Please Enter Marks Obtained on row ' . $row);
            } else if(!is_numeric($marks_obtained)) {
                return array('type' => 'warning', 'msg' => 'Please enter only Numeric value for Marks Obtained on row : ' . $row);
            }


        } // End Foreach


            
        $row = 1;
        $count = 0;
        $userid = $emp_code = $total_marks = '';
        foreach ($records as $cnt => $head) {
            $row++;
            $count++;
            foreach ($head as $a => $b) {
                if ($headarr[$a] == 'Emp Code') {
                    $emp_code = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
                    $userDetails = Userdetail::UserDetails($emp_code);
                    $userid = $userDetails->id;
                }

                if ($headarr[$a] == 'Total Marks') {
                    $total_marks = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
                }

                if ($headarr[$a] == 'Marks Obtained') {
                    $marks_obtained = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
                }

            } // End Foreach

            $chkValue = array("userid" => $userid, "total_marks" => $total_marks, "marks_obtained" => $marks_obtained, "crtid" => $training_id);
            $data = array("userid" => $userid, "total_marks" => $total_marks, "marks_obtained" => $marks_obtained, "crtid" => $training_id, "updated_by" => $loginUser, "status" => 0);

            $checkData = DB::table('marks_upload')
                ->where($chkValue)
                ->get();

            if(count($checkData) > 0){
                return array('type' => 'warning', 'msg' => 'Duplicate entry on row ' . $row);
            }
            // START Insertion
            $insertData = DB::table('marks_upload')->insert($data);

        } // End Foreach

        if(count($records) == $count){
            return array('type' => 'success', 'msg' => 'Data saved successfully ');
        }
    }


    // End Import

    // Update Status

    public function updateStatus(Request $request) {

        $viewStatus = $request->input('viewStatus');
        $upStatus = $request->input('upStatus');
        $crtid = $request->input('training_id');
        $loginUser = auth()->user()->id;
        if($upStatus == 1 || $upStatus == 2){
            $status = 0;
        }
        // if($upStatus == 2){
        //     $status = 1;
        // }
        if($upStatus != ''){
            $updateData =  DB::table('marks_upload')
              ->where(['crtid' => $crtid, 'status' => $status])
              ->update(['status' => $upStatus, 'updated_by' => $loginUser]);
        }
        $this->viewData($crtid, $viewStatus);
        return array('type' => 'success', 'msg' => 'Data updated successfully ');
    }

    public function getAllData(Request $request)
    {
        $crtid = $request->input('training_id');
        $viewStatus = $request->input('viewStatus');
       return $this->viewData($crtid,$viewStatus);
    }
    
    // Start Get All Data  for training  marks
    public function viewData($crtid, $viewStatus)
    {
        $has_view = false;
        $has_delete = false;
        if (auth()->user()->isAdmin() ) {
            $has_view = true;
            if($viewStatus != 2){
                $has_delete = true;
            }
        }elseif(auth()->user()->is_admin == 1){
            $has_view = true;
            if($viewStatus != 2){
                $has_delete = true;
            }
        }
        $allMarksUpload = DB::table('marks_upload')
            ->join('users', 'marks_upload.userid', '=', 'users.id')
            ->where(['marks_upload.crtid' => $crtid])
            ->where(['marks_upload.status' => $viewStatus])
            ->select('marks_upload.id','marks_upload.userid', 'marks_upload.total_marks', 'marks_upload.marks_obtained', 'users.first_name','users.last_name','users.emp_code')
            ->orderBy('users.emp_code','ASC')
            ->get();

        return DataTables::of($allMarksUpload)
            ->addIndexColumn()
            ->addColumn('full_name', function ($q) use ($has_view, $has_delete) {
                $view = $q->first_name.' '.$q->last_name;
                return $view;

            })
            
            ->addColumn('actions', function ($q) use ($has_view, $has_delete) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($has_delete) {
                    // $popupHtml = '<div class=\'subtit-container\'><div class=\'subtitle-textClass\'>Emp Code: '. $q->emp_code.' </br> Emp Name: '. $q->first_name.' '.$q->last_name.' </div></div>';
                   
                    // $delete = view('backend.marksupload.deleteAction')
                    //     ->with(['route' => route('admin.trainings.marks-upload.destroy', ['id' => $q->id]),'html' => $popupHtml])
                    //     ->render();
                    // $view .= $delete;

                    $view = '<span class="btn text-white btn-danger deleteusersuploads" emp="'.$q->emp_code.'" empname="'.$q->first_name . ' ' . $q->last_name.'"
                    deleteid="'.$q->id.'"> <i class="fa fa-trash"  data-original-title="Delete"></i></span>';

                }
                return $view;

            })
            ->rawColumns(['actions', 'image','full_name'])
            ->make();
    }

    // End Get All Data

    public function destroy(Request $request)
    {
               

        DB::table('marks_upload')->where('id', $request->deleteid)->delete();
        $response['txt'] = "This Emp Code Delete Successfully!";        
        return $response;
      //  return redirect()->route('admin.trainings.marks-upload')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }



}
