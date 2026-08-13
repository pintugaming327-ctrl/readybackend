<?php

namespace App\Http\Controllers\Backend\Admin;

use DB;
use Illuminate\Http\Request;
use App\Models\Auth\User;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Auth;
use Maatwebsite\Excel\Concerns\ToArray;
use Redirect;

class FeedbacksController extends Controller
{
    public function __construct()
    {
        
    }

    public function create()
    {
        if (isset(auth()->user()->id)) {
            if (auth()->user()->is_admin != 1) {
                return abort(401);
            }
        }
        $crt = $_REQUEST['crt_id'];
        $crttrainings = DB::table('crttrainings')->whereDate('crttrainings.start_date', '<=', Carbon::now())->get();
        $feedbackinput = DB::table('feedbackinput')->where('crt_id', $crt)->get();

        return view('backend.feedbacks.feedback_form', compact('crttrainings', 'feedbackinput'));
    }
    public function store(Request $request)
    {
        if (isset(auth()->user()->id)) {
            if (auth()->user()->is_admin != 1) {
                return abort(401);
            }
        }
        $crt_id = $request->crt_id;
        $title = $request->title;
        $allowrating = $request->allowrating;
        if($allowrating=="on"){
            $allowrating="1";
        }else{
            $allowrating="0";

        }
        $allowreview = $request->allowreview;
        if($allowreview=="on"){
            $allowreview="1";
        }else{
            $allowreview="0";

        }if($request->optionfor){
        $options=json_encode($request->optionfor);
        }else{
            $options="";
 
        }
        if($request->reviewformat){
        $reviewformat = $request->reviewformat;
        }else{
            $reviewformat ="none";  
        }
        $sid = $request->sId;
        if (isset($sid) && $sid!="") {
            $saved = DB::table('feedbackinput')->where('crt_id', $crt_id)->where('id', $sid)
                ->update([
                    'title' => $title,
                    'rating' => $allowrating,
                    'review' => $allowreview,
                    'reviewformat' => $reviewformat,
                    'options'=>$options
                ]);
        } else {
            $saved = DB::table('feedbackinput')
                ->insert([
                    'title' => $title,
                    'rating' => $allowrating,
                    'review' => $allowreview,
                    'reviewformat' => $reviewformat,
                    'options'=>$options,
                    'crt_id'=> $crt_id
                ]);
        }
        if($saved){
            return back()->withFlashSuccess('Feedback Field Updated Successfully!');

        }else{
            return back()->withFlashDanger('Could not update Feedback Field !');


        }
    }
    public function removesession($id)
    {
        if (isset(auth()->user()->id)) {
            if (auth()->user()->is_admin != 1) {
                return abort(401);
            }
        }
        $delete =DB::table('feedbackinput')
        ->where('id',$id)
                ->delete();
            echo json_encode($delete);
        
        
    }
    public function seefeedback($crt){
        $feedbackinput = DB::table('feedbackinput')->where('crt_id', $crt)->get();
        $userdetail=DB::table('digital_user_details')->where('empcode',auth()->user()->emp_code)->first();
        $response=array();
        $response['userdetail']=$userdetail;
        $response['feedbackinput']=$feedbackinput;
        echo json_encode($response);
    }
    public function savefeedback(Request $request){
        $crt_id=$request->crt;
    //    $feedbackinput = DB::table('feedbackinput')->where('crt_id', $crt)->pluck('id')
        $field=array();
        $field=$request->field;
        $feeds=array();
        
        foreach($field as $fk =>$fv){
            $feeds[$fk]['field']=$fk;
            if(is_array($fv)){
                $feeds[$fk]['fvalue']=json_encode($fv);
            }else{
                $feeds[$fk]['fvalue']=$fv;
            }
            $feeds[$fk]['user_id']=auth()->user()->id;
            $feeds[$fk]['crt_id']=$crt_id;
        }
        $saved=DB::table('training_feedback')->insert($feeds);
        if($saved){
            return back()->withFlashSuccess('Feedback Sent Successfully!');

        }else{
            return back()->withFlashDanger('Could not Send Feedback!');


        }

        // $crt=$request->crt;
        // $feedbackinput = DB::table('feedbackinput')->where('crt_id', $crt)->get();
        // echo json_encode($feedbackinput);
    }
    public function viewfeedback($crt){
        $id=auth()->user()->id;
        if(explode('_',$crt)){
        $crtdata=explode('_',$crt);
        if(isset($crtdata[0])){
        $crt=$crtdata[0];}
         if(isset($crtdata[1])){
         $id=$crtdata[1];}
        }
        if($id>0){
            $userdetail=DB::table('digital_user_details')->join('users','digital_user_details.empcode','users.emp_code')->where('users.id',$id)->select('digital_user_details.*')->first();

        }
        else{
            $crt=$crt;
            $id=auth()->user()->id;
            $userdetail=DB::table('digital_user_details')->where('empcode',auth()->user()->emp_code)->first();

        }
        $feedbackinput = DB::table('feedbackinput')->where('crt_id', $crt)->get();
        $feeds=array();
        foreach($feedbackinput as $fk=>$value){
            $feeds[$fk]['field']=$value->id;
            $feeds[$fk]['data']=$value;

            $fvalue=DB::table('training_feedback')->where('crt_id', $crt)->where('user_id',$id)->where('field',$value->id)->value('fvalue');
            if($value->reviewformat =="select"|| $value->reviewformat =="checkbox"){
                $feeds[$fk]['fvalue']=json_decode($fvalue);
            }else{
                $feeds[$fk]['fvalue']=$fvalue;
            }
            $feeds[$fk]['user_id']=$id;
            $feeds[$fk]['crt_id']=$crt;
        }

        $response=array();
        $response['userdetail']=$userdetail;
        $response['feedbacks']=$feeds;
        echo json_encode($response);
    }
    public function index()
    {
	return back();

    }
}
