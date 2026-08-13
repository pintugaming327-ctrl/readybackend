<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Auth\User; 
use App\Models\Userdetail;
use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use Auth;

class PeercompController extends Controller
{
    public function __construct()
    {
        if(isset(auth()->user()->id)){

        }else{
            return redirect("/");
        }
        $dgcount = DB::table('user_details')
                ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                ->where('user_details.user_id', auth()->user()->id)->where('designations.parent_designation_id', '0')
                ->count();

        

        $repcount = DB::table('user_details')->where('reportingmanager_id', auth()->user()->id)->count();
        if(isset(auth()->user()->id)){
            if ($dgcount>0 ) {
                return abort(401);
            }

        }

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

    /**
     * Get certificates lost for purchased courses.
     */
    public function getpeercompstatus()
    {
        $certificates="";
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $department_id =  $studentdetail->department_id;
        $year = DB::table('years')->where('department_id', $department_id)->where('current_year','1')->select('id','year','name')->get();
        return view('backend.peercomstatus.index', compact('certificates','year'));
    }
	
	/**
     * Display a listing of Courses via ajax DataTable.
     *
     * @return \Illuminate\Http\Response
     */
    
    public function getData(Request $request)
    {
        if(!($request->ajax())){
            abort('404');
        }
        
        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $resources = "";
		$userdetail  = DB::table('user_details')->where('user_id', Auth::user()->id)->orderBy('id','desc')->first();

        $resources = DB::table('users')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                ->join('locations', 'locations.id', '=', 'user_details.office_id')
                ->select('users.id', DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"),'users.emp_code','designations.designation', 'users.email', 'locations.office_name')
                ->where('user_details.designation_id', '=', $userdetail->designation_id)
                ->where('users.active', '=',1)
                ->groupBy('user_details.user_id')
                ->orderBy('users.emp_code','asc')
				->get();
  		
        return DataTables::of($resources)->addIndexColumn()
            ->addIndexColumn()
			->addColumn('no_course', function ($q) use ($has_publish,$has_unpublish, $request) {

                $courses_list = DB::table('certificates')
                ->join('courses', 'courses.id', '=', 'certificates.course_id')
                ->select('courses.title')
                ->where('certificates.user_id', '=', $q->id)
                ->where('courses.published',1)
				->count();

                return '<a href="#" data-toggle="modal" data-element="'.$q->id.'" onclick="javascript: oncourse_count_click(this)" data-target="#myModal" title="Click To View Course Completed List" style="color:blue">' . $courses_list . '</a>';

            })
            ->rawColumns(['no_course'])
            ->make();;
    }
	
	
	///////////////////////////////////////////////////////////
	public function courseFilter($id)
    {
        $courses_list = DB::table('certificates')
                //->join('order_items', 'order_items.order_id', '=', 'orders.id')
                ->join('courses', 'courses.id', '=', 'certificates.course_id')
                ->select('courses.title')
                ->where('certificates.user_id', '=', $id)
                ->where('courses.published',1)
				->get();


        return json_encode($courses_list);
    }
	
}
