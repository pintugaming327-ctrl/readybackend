<?php

namespace App\Http\Controllers\Backend\Admin;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use App\Models\InductionTrainingElerningCourses;
use DB;
use App\Models\Userdetail;


class coursesStatusReportController extends Controller
{

    public function courseStatusSearch(Request $request)
    {
        
        $year  = DB::table('years')->where('status','1')->select('year','id')->orderBy('year','Desc')->get();

        return view('backend.training_report.courses_status',compact('year'));

    }

    public function getTraining($year)
    {
        $qry  = DB::table('crttrainings')
            ->join('mode_of_training', 'mode_of_training.id', '=', 'crttrainings.mode_of_training')
            ->select('crttrainings.title','crttrainings.id','crttrainings.start_date','crttrainings.end_date','mode_of_training.name')
            ->where('crttrainings.year_id', $year)
            ->where('crttrainings.category_id', 23) // 23 = Induction Training Only
            ->orderBy('crttrainings.start_date','desc')
            ->get();
    
        $trackChangeArr = $result = array();
        foreach ($qry as $ids => $value) {
                $result[$ids] = array(
                    'id'  => $value->id,
                    'title' => $value->title.' ('.date('d-m-Y',strtotime($value->start_date)).' to '.date('d-m-Y',strtotime($value->end_date)).')',
                    'datatitle' => $value->title,
                    'datadate' => ''.date('d-m-Y',strtotime($value->start_date)).' to '.date('d-m-Y',strtotime($value->end_date)).'',
                    'datamode' => $value->name,
                );
            }
                
        $trackChangeArr['crtdetails'] = $result;
        return json_encode($trackChangeArr);
    }


    public function courseStatusListAjax($crtid, $year_id, Request $request)
    {

        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $office_id = $studentdetail->office_id;

        //state admin
        $track  = DB::table('locations')->where('id', $office_id)->first();
        $state_id = $track->state_id;

        $state_user_office_id  = DB::table('locations')->where('state_id',  $state_id)->pluck('id')->toArray();
        $state_user_id  = DB::table('user_details')->whereIn('office_id',  $state_user_office_id)->pluck('user_id')->toArray();
        //end state admin

        $year  = DB::table('years')->where('status','1')->where('id',$year_id)->pluck('year')->toArray();
        $coursesArr  = InductionTrainingElerningCourses::where(['status' => 1, 'crt_id' => $crtid])->pluck('course_id');

        $getUser = DB::table('office_orders')
            ->join('office_order_user', 'office_orders.id', '=', 'office_order_user.office_order_id')
            ->join('office_order_logs','office_order_logs.office_order_id','=','office_orders.id')
            ->join('users', 'office_order_user.user_id', '=', 'users.id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
            ->select('users.id','digital_user_details.emp_title', 'digital_user_details.fullname', 'digital_user_details.designation', 'digital_user_details.email','digital_user_details.empcode', 'digital_user_details.state','digital_user_details.place_of_posting')
            ->where('office_orders.training_id',$crtid)  
            ->where('user_details.department_id', '=', $departmentid)
            ->where('office_order_logs.final_submit','1');
            if(auth()->user()->is_admin ==1 && $state_id !=44){  //State Admin
                $getUser->whereIn('users.id', $state_user_id);
            }
            $students= $getUser->groupby('office_order_user.user_id')
                ->groupby('user_details.user_id')
                ->orderby('users.emp_code')
                ->get();
            
           

        $lastcorrigendums =  DB::table('office_orders')
            ->join('corrigendums', 'corrigendums.office_order_id', '=', 'office_orders.id')
            ->join('corrigendum_logs','corrigendums.id','=','corrigendum_logs.corrigendum_id')
            ->select('corrigendums.id', 'corrigendums.office_order_id')
            ->whereNotNull('template_action_status')
            ->where('office_orders.training_id',$crtid)
            ->where('corrigendum_logs.final_submit','=','1')
            ->get()->last();


        if ($lastcorrigendums != '' || $lastcorrigendums != null) {

            $getCorrigendumuser = DB::table('office_orders')
                ->join('corrigendums', 'office_orders.id', '=', 'corrigendums.office_order_id')
                ->join('corrigendum_user', 'corrigendums.id', '=', 'corrigendum_user.corrigendum_id')
                ->join('users', 'corrigendum_user.user_id', '=', 'users.id')
                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
                ->select('users.id','digital_user_details.emp_title', 'digital_user_details.fullname', 'digital_user_details.designation', 'digital_user_details.email','digital_user_details.empcode', 'digital_user_details.state','digital_user_details.place_of_posting')
                ->where('office_orders.training_id',$crtid)
                ->where('user_details.department_id', '=', $departmentid)
                ->where('corrigendum_user.corrigendum_id', '=', $lastcorrigendums->id);
                if(auth()->user()->is_admin ==1 && $state_id !=44){  //State Admin
                    $getCorrigendumuser->whereIn('users.id', $state_user_id);
                }
                $corrigendumuser = $getCorrigendumuser->groupby('corrigendum_user.user_id')
                    ->groupby('user_details.user_id')
                    ->orderby('users.emp_code')
                    ->get();

            if (count($corrigendumuser) == '0') {
                $datas = $students->toArray();
            } else {
                $datas = $corrigendumuser->toArray();
            }
        } else {
            $datas = $students->toArray();
        }

        if ($request->ajax()) {
            return DataTables::of($datas)
            ->addIndexColumn()
            ->addColumn('actions', function ($datas){
                $view = "";
                $edit = "";
                $delete = "";
            })
            ->addColumn('empcode', function($datas){
                $empcode = $datas->empcode;
                return $empcode;
            })
        
            ->addColumn('fullname', function($datas){
                $fullname = $datas->emp_title.' '.$datas->fullname;
                return $fullname;
            })

            ->addColumn('designation', function($datas){
                $designation = $datas->designation;
                return $designation;
            })

            ->addColumn('email', function($datas){
                $email = $datas->email;
                return $email;
            })

            ->addColumn('place_of_posting', function($datas){
                $place_of_posting = $datas->place_of_posting.', '.$datas->state;
                $place_of_posting = wordwrap($place_of_posting,35,"<br>\n");
                return $place_of_posting;
            })

            ->addColumn('inprogress', function($datas) use($coursesArr, $year) {
                $lessionArr = DB::table('lessons')
                    ->whereIn('course_id', $coursesArr)
                    ->pluck('id')
                    ->toArray();

                 
                $lessoncount = DB::table('chapter_students')
                    ->select('id')
                     ->where('model_type','AppModalsScorm')
                    ->whereIn('model_id',$lessionArr)
                    ->whereIn('course_id',$coursesArr)
                    ->whereYear('created_at',$year)
                    ->where('user_id',$datas->id)
                    ->where('c_status','0')
                    ->groupBy('course_id')
                    ->get();
                    
                return count($lessoncount);
                
            })
            ->addColumn('completed', function($datas)use($coursesArr, $year) {
                $certificates = DB::table('certificates')
                    ->whereIn('course_id', $coursesArr)
                    ->where('user_id', $datas->id)
                    ->select('id')
                    ->whereYear('created_at',$year)
                    ->get()->toArray();
                return count($certificates);
            })
            ->addColumn('total', function($datas) use ($coursesArr){
                return count($coursesArr);
            })
                              
            ->rawColumns(['actions','place_of_posting','training_duration','progress','completed','total'])->make();
        }
    }


}