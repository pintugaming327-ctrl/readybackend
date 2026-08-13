<?php

namespace App\Http\Controllers\Backend\Admin;
use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ProbationTestScore;
use App\Models\Userdetail;
use Carbon\Carbon;

class ProbationMarksUploadController extends Controller
{

    public function marksUpload()
    {
        return view('backend.probation.upload');
    }

// *********** Upload CSV Marks **********

    public function uploadScore(Request $request) {
        $csvFile = $request->file('file');
        $loginUser = auth()->user()->id;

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
        $checkArray = ['Emp Code', 'Total Marks', 'Marks Obtained','Test Date'];

        // Check if there are no differences between the two arrays
        $differences = array_diff($checkArray, $headarr);

        if (empty($differences)) {

        } else {
            return array('type' => 'warning', 'msg' => 'Values do not exist in the header: ' . implode(', ', $differences).'. Please download the sample CSV file.');
        }

        $row = 1;
        $count = 0;
        $emp_code = $total_marks = $marks_obtained = $test_date = '';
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

                if ($headarr[$a] == 'Test Date') {
                    $test_date = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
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

            if ($test_date == '') {
                return array('type' => 'warning', 'msg' => 'Please Enter Test Date on row ' . $row);
            } elseif (!strtotime($test_date)) {
                return ['type' => 'warning','msg'  => 'Invalid Test Date format on row : ' . $row];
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

                if ($headarr[$a] == 'Test Date') {
                    $raw_date = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';

                    if ($raw_date != '') {
                        $test_date = date('Y-m-d', strtotime($raw_date));
                    } else {
                        $test_date = null;
                    }
                }

            } // End Foreach




            $chkValue = array("userid" => $userid, "total_marks" => $total_marks, "marks_obtained" => $marks_obtained, "test_date" => $test_date);
            $data = array("userid" => $userid, "total_marks" => $total_marks, "marks_obtained" => $marks_obtained, "test_date" => $test_date, "updated_by" => $loginUser);

            $checkData = ProbationTestScore::where($chkValue)->get();

            if(count($checkData) > 0){
                return array('type' => 'warning', 'msg' => 'Duplicate entry on row ' . $row);
            }
            // START Insertion
            $insertData = ProbationTestScore::insert($data);

        } // End Foreach

        if(count($records) == $count){
            return array('type' => 'success', 'msg' => 'Data saved successfully ');
        }
    }


    // End Import



    public function getAllData()
    {
        $allMarksUpload = DB::table('probation_test_score as pts')
            ->join('users', 'pts.userid', '=', 'users.id')
            ->select(
                'pts.id',
                'pts.userid',
                'pts.total_marks',
                'pts.marks_obtained',
                'pts.test_date',
                'users.emp_code',
                DB::raw("CONCAT(users.first_name, ' ', users.last_name) AS full_name")
            )
            ->orderBy('users.emp_code', 'ASC')
            ->get();

        return response()->json([
            'data' => $allMarksUpload->map(function ($row, $index) {
                return [
                    'DT_RowIndex'    => $index + 1,
                    'emp_code'       => $row->emp_code,
                    'name'           => $row->full_name,
                    'total_marks'    => $row->total_marks,
                    'marks_obtained' => $row->marks_obtained,
                    'test_date'      => Carbon::parse($row->test_date)->format('d-m-Y'),
                ];
            })
        ]);
    }

}
