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
use App\Models\Order;
use App\Models\Course;
use App\Models\MandatoryCoursesFresh;
use App\Models\SubCategories;
use Illuminate\Support\Str;

class CourseUserEnrollController extends Controller
{

    
    public function courseuserenroll()
    {
       
        
        return view('backend.userenroll.addenroll');
    }
    

    public function uploadenroll(Request $request) {
        $csvFile = $request->file('file');
       
        // $course_id = "356,357,358,359,360,361,362,363,364,366,367,368,369,370,371,85,88";

        // $courseid  = explode(',',$course_id);
        $loginUser = auth()->user()->id;
    
        if($csvFile == ''){
            return array('type' => 'warning', 'msg' => 'Please choose file.');
        }
    
        $records = CsvController::csv_to_array($csvFile);
        // dump($courseid);
        // dd($records);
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
        $checkArray = ['Emp Code','course_id'];
    
        // Check if there are no differences between the two arrays
        $differences = array_diff($checkArray, $headarr);
    
        if (empty($differences)) {
    
        } else {
            return array('type' => 'warning', 'msg' => 'Values do not exist in the header: ' . implode(', ', $differences).'. Please download the sample CSV file.');
        }
    
        $row = 2;
        $count = 0;
        $finalUserId = $allUserDetails = [];
        $emp_code = $course_id = '';
        foreach ($records as $cnt => $head) {
            $row++;
            $count++;
            foreach ($head as $a => $b) {
                if ($headarr[$a] == 'Emp Code') {
                    $emp_code = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
                } 

                if ($headarr[$a] == 'course_id') {
                    $course_id = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
                }
    
            } // End Foreach
    
            // Validation
            $getUserDetails = DB::table('users')->where('emp_code', $emp_code)->select('id','emp_code')->get();
            foreach ($getUserDetails as $userDetails) {
                $userid = $userDetails->id;
                $emp_code = $userDetails->emp_code;
            }
            $allUserDetails[] = $emp_code;
            if ($emp_code == '') {
                return array('type' => 'warning', 'msg' => 'Please Enter Emp Code on row ' . $row);
            } else if(!is_numeric($emp_code)) {
                return array('type' => 'warning', 'msg' => 'Please enter only Numeric value for Emp Code on row : ' . $row);
            } else if($userDetails == null){
                return array('type' => 'warning', 'msg' => 'The employee code is not valid on row : ' . $row);
            }

            if ($course_id == '') {
                return array('type' => 'warning', 'msg' => 'Please Enter course id on row ' . $row);
            } else if(!is_numeric($course_id)) {
                return array('type' => 'warning', 'msg' => 'Please enter only Numeric value for course id on row : ' . $row);
            }
            
        } // End Foreach
            
        $row = 2;
        $count = 0;
        $userid = $emp_code  = $course_id = '';
        foreach ($records as $cnt => $head) {
            $row++;
            $count++;
            foreach ($head as $a => $b) {
                if ($headarr[$a] == 'Emp Code') {
                    $emp_code = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
                    $userDetails = Userdetail::UserDetails($emp_code);
                    $userid = $userDetails->id;
                }

                if ($headarr[$a] == 'course_id') {
                    $course_id = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
                }
    
            } // End Foreach
    
            $data = array("user_id" => $userid, "course_id" => $course_id);
            $finalUserId [] = $userid;
            $finalcoursesId [] = $course_id;
            $date = "2024-12-31 23:59:59";
            $order = new Order();
                    $order->user_id = $userid;
                    $order->reference_no = Str::random(8);
                    $order->amount = 0;
                    $order->status = 1;
                    $order->payment_type = 0;
                    $order->save();
        
                    $order->items()->create([
                        'item_id' => $course_id,
                        'item_type' => Course::class,
                        'price' => 0,
                        'expiry_date' => $date,
                        'enroll_status' => 2
                    ]);

                    foreach ($order->items as $orderItem) {
                        $orderItem->item->students()->attach($order->user_id);
                    }
            // $insertData = DB::table('orders')->insert($data);
            
        } 
         
    
        $user_data = DB::table('orders')
                    ->join('users','users.id','=','orders.user_id')
                    ->join('order_items','order_items.order_id','=','orders.id')
                    ->join('courses','courses.id','=','order_items.item_id')
                    ->select('users.emp_code','users.id as user_id','users.first_name','users.last_name','courses.title as course_name')
                    ->whereIN('orders.user_id', $finalUserId)
                    ->whereIN('order_items.item_id', $finalcoursesId)
                    ->orderBy('users.emp_code', 'asc')
                    ->get();
       
        $has_view = false;
        $has_delete = false;
       
        return DataTables::of($user_data)
            ->addIndexColumn()
            ->addColumn('full_name', function ($q) use ($has_view, $has_delete) {
                $view = $q->first_name.' '.$q->last_name;
                return $view;
    
            })
            ->addColumn('course_id', function ($q) use ($has_view, $has_delete) {
                $view = $q->course_name;
                return $view;
    
            })
            
            ->rawColumns(['full_name','course_id'])
            ->make();

        return array('type' => 'success', 'msg' => 'Data saved successfully ');
    
    }

// *********** Upload CSV Marks **********

// public function uploadenroll(Request $request) {
//     $csvFile = $request->file('file');
   
//     $course_id = "356,357,358,359,360,361,362,363,364,366,367,368,369,370,371,85,88";
//     $courseid  = explode(',',$course_id);
//     $loginUser = auth()->user()->id;

//     if($csvFile == ''){
//         return array('type' => 'warning', 'msg' => 'Please choose file.');
//     }

//     $records = CsvController::csv_to_array($csvFile);
//     // dump($courseid);
//     // dd($records);
//     if (empty($records)) {
//         return array('type' => 'warning', 'msg' => 'CSV file is empty.');
//     }
//     $headarr = array();
//     $delimiter = ',';

//     if (($handle = fopen($csvFile, 'r')) !== FALSE) {
//         $c = 0;
//         while (($row1 = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
//             $headarr = $row1;
//             $c++;
//             if ($c >= 1) {
//                 break;
//             }
//         }
//         fclose($handle);
//     }

//     // Check Header Array Value
//     $checkArray = ['Emp Code'];

//     // Check if there are no differences between the two arrays
//     $differences = array_diff($checkArray, $headarr);

//     if (empty($differences)) {

//     } else {
//         return array('type' => 'warning', 'msg' => 'Values do not exist in the header: ' . implode(', ', $differences).'. Please download the sample CSV file.');
//     }

//     $row = 2;
//     $count = 0;
//     $finalUserId = $allUserDetails = [];
//     $emp_code ='';
//     foreach ($records as $cnt => $head) {
//         $row++;
//         $count++;
//         foreach ($head as $a => $b) {
//             if ($headarr[$a] == 'Emp Code') {
//                 $emp_code = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
//             } 

//         } // End Foreach

//         // Validation
//         $getUserDetails = DB::table('users')->where('emp_code', $emp_code)->select('id','emp_code')->get();
//         foreach ($getUserDetails as $userDetails) {
//             $userid = $userDetails->id;
//             $emp_code = $userDetails->emp_code;
//         }
//         $allUserDetails[] = $emp_code;
//         if ($emp_code == '') {
//             return array('type' => 'warning', 'msg' => 'Please Enter Emp Code on row ' . $row);
//         } else if(!is_numeric($emp_code)) {
//             return array('type' => 'warning', 'msg' => 'Please enter only Numeric value for Emp Code on row : ' . $row);
//         } else if($userDetails == null){
//             return array('type' => 'warning', 'msg' => 'The employee code is not valid on row : ' . $row);
//         }
        
//     } // End Foreach
        
//     $row = 2;
//     $count = 0;
//     $userid = $emp_code  = '';
//     foreach ($records as $cnt => $head) {
//         $row++;
//         $count++;
//         foreach ($head as $a => $b) {
//             if ($headarr[$a] == 'Emp Code') {
//                 $emp_code = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';                
//                 $getUserDetails = DB::table('users')->where(['emp_code'=> $emp_code, 'active' => 1])->select('id','emp_code')->get();
//                 foreach ($getUserDetails as $userDetails) {
//                     $userid = $userDetails->id;
//                     $emp_c = $userDetails->emp_code;
//                 }
//             }

//         } // End Foreach

//         $finalUserId [] = $userid;
//         $finalEmp_code [] = $emp_c;
//     } 
     

//     // View Data
//     $user_data = DB::table('users')
//         ->where(['active' => 1])
//         ->whereIN('id', $finalUserId)
//         ->select('users.emp_code','users.id as user_id','users.first_name','users.last_name')
//         ->groupBy('emp_code')
//         ->orderBy('emp_code', 'asc')
//         ->get();
//     $has_view = false;
//     $has_delete = false;
   
//     return DataTables::of($user_data)
//         ->addIndexColumn()
//         ->addColumn('full_name', function ($q) use ($has_view, $has_delete) {
//             $view = $q->first_name.' '.$q->last_name;
//             return $view;

//         })
//         ->addColumn('course_id', function ($q) use ($has_view, $has_delete) {
//             $view = "Beginning Object Oriented Design";
//             return $view;

//         })
        
//         ->rawColumns(['full_name','course_id'])
//         ->make();

// }


    

   

   
    
   

    

    public function destroy(Request $request)
    {
               

        DB::table('marks_upload')->where('id', $request->deleteid)->delete();
        $response['txt'] = "This Emp Code Delete Successfully!";        
        return $response;
      //  return redirect()->route('admin.trainings.marks-upload')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }



}
