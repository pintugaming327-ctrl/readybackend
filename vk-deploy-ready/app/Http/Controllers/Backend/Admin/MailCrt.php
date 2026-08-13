<?php 
/**
* @author: Sudhir Singh
* @created: 27-Feb-2020
* @description: Training related query
*/
namespace App\Http\Controllers\Backend\Admin;


use App\Exceptions\GeneralException;
use DB;
use Mail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use App\Models\Departments;
use App\Models\Crt;
use App\Models\Approve;
use App\Models\Track;
use App\Models\Category;
use App\Models\SubCategories;
use App\Models\Year;
use App\Models\States;
use App\Models\Auth\User;
use App\Models\Cities;
use App\Models\Designations;
use App\Models\InstituteIndustry;
use App\Http\Requests\Admin\StoreCrtRequest;
use App\Http\Requests\Admin\StoreFeedbackRequest;
use App\Http\Requests\Admin\UpdateCrtRequest;
use App\Http\Requests\Admin\StoreAttendanceRequest;
use App\Models\Crttraining;
use App\Models\Userdetail;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;
use Auth; 
use PDF;
use App\Models\Tabtrainingstatus; 
use App\Models\Feedback;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use App\Models\Ministry;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Course;
use DateTime;

class MailCrt extends Controller
{
public function testmail(){
	
	$m="<p>Your training request has been <b>Approved</b> by <b> R K Pathak</b>.</p>
                            <p><b>Training Name : </b>Testing CRT</p>
                            <p><b>Training Duration : </b>Date</p>
                            <p><b>Last Date For Nomination : </b>Lastdate</p>";

                        $data = array(
                            'name'=>"Sudhir Singh", 
                            'email'=>"sudhir.kumar@adgonline.co.in",
                            'content' => $m
                        );

				Mail::send('backend.email.feedbackemail', $data, function($message) use ($data)
                        {
                            $message->to($data['email'])->subject( 'Training Approved' );
                            $message->from('rkpathak@nic.in');
                        });

                if(Mail::failures()){
                            $response = "false";
                        }else{
                            $response = "true";
                        }
                        echo $response;
}
}