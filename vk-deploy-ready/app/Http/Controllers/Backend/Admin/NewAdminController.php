<?php

namespace App\Http\Controllers\Backend\Admin;


use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StateAdmin\StateAdminUpdateRequest;
use App\Models\UserTrack;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;

class NewAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {
       
      
        $alstate = DB::table('states')->select('id', 'state')->orderBy('state', 'asc')->get();
        $tracks = DB::table('tracks')->where('status', '1')->get();
        $users = DB::table('users')
            ->leftjoin('user_details', 'user_details.user_id', 'users.id')
            ->leftjoin('designations', 'designations.id', 'user_details.designation_id')
            ->select('users.id', 'emp_code', 'first_name', 'last_name', 'email', 'designations.designation')
            ->get();
       
         return view('backend.newadmin.index', compact('alstate', 'tracks', 'users'));
    }

    public function getAdminData(Request $request){

        $status = $request->input('status');
        
        $admins_history = DB::table('user_tracks_history')
        ->join('users','user_tracks_history.user_id','users.id')
        ->join('digital_user_details','digital_user_details.empcode','users.emp_code')
        ->join('user_details','user_details.user_id','users.id')
        ->join('locations','user_details.office_id','locations.id')
        ->join('designations','designations.id','user_details.designation_id')
        ->join('states','states.id','locations.state_id')
        ->join('tracks','tracks.id','user_tracks_history.track_id')
        ->leftjoin('states as st', 'st.id', 'user_tracks_history.state_id')
        ->select('users.superannuation_date','users.emp_code','users.first_name','users.last_name','designations.designation','users.email','users.phone','digital_user_details.mobile','states.state','locations.state_id','locations.state_id as st','locations.parent_office_id','user_tracks_history.created_at','user_tracks_history.end_date','user_details.user_id','user_tracks_history.id','tracks.name as tracksname','st.state as user_tracks_state')
        ->orderBy('st.state','asc')->orderBy('end_date','asc')
        ->whereNotNull('user_tracks_history.user_id')
        ->get()->toArray();

        $user_tracks = DB::table('user_tracks')
        ->join('users','user_tracks.user_id','users.id')
        ->join('digital_user_details','digital_user_details.empcode','users.emp_code')
        ->join('user_details','user_details.user_id','users.id')
        ->join('locations','user_details.office_id','locations.id')
        ->join('designations','designations.id','user_details.designation_id')
        ->join('states','states.id','locations.state_id')
        ->join('tracks','tracks.id','user_tracks.track_id')
        ->leftjoin('states as st', 'st.id', 'user_tracks.state_id')
        ->select('users.superannuation_date','users.emp_code','users.first_name','users.last_name','designations.designation','users.email','users.phone','digital_user_details.mobile','states.state','locations.state_id','user_tracks.state_id as st','locations.parent_office_id','user_tracks.created_at','user_details.user_id','user_tracks.id','tracks.name as tracksname','st.state as user_tracks_state')            
        ->orderBy('st.state','asc')->orderBy('created_at','asc')
        ->get()->toArray();
           
         if(!empty($status)){
            if($status == 2) {
                $admins = $admins_history;
            }
            if ($status ==1) {
                $admins = $user_tracks;
            }
            if ($status ==3) {
             $admins = array_merge($user_tracks, $admins_history); 
            }    
        }else{
        // $admins = array_merge($user_tracks, $admins_history); 
        $admins = $user_tracks;
         }

         return DataTables::of($admins)
            ->addIndexColumn()
            ->addColumn('name', function($datas){
                $fullname = $datas->first_name.' '.$datas->last_name;
                
               return $fullname;
                })
                ->addColumn('superannuation_date', function($datas){
                    $superannuationdate = date('d-m-Y',strtotime($datas->superannuation_date));                 
                       
                      return $superannuationdate;
                       })
                ->addColumn('created_at', function($datas){
                 $createdat = date('d-m-Y',strtotime($datas->created_at));                 
                    
                   return $createdat;
                    })
                ->addColumn('phone', function($datas){
                    $enddate = !empty($datas->phone) ? $datas->phone:'---';
                    
                    return $enddate;
                    })
                ->addColumn('mobile', function($datas){
                    $enddate = !empty($datas->mobile) ? $datas->mobile:'---';
                    
                    return $enddate;
                    })
                ->addColumn('end_date', function($datas){
                    $enddate = !empty($datas->end_date) ? date('d-m-Y',strtotime($datas->end_date)):'Till Date';
                    
                    return $enddate;
                    })
            ->addColumn('actions', function ($datas)  {
                $view = "";
                if(empty($datas->end_date)){
                    if ($datas->st == '44'){
                        $view ='<span class="btn text-white btn-danger deactivate" track="'.$datas->tracksname.'"
                                 emp="'.$datas->first_name.' '.$datas->last_name.'" state="'.$datas->state.'"
                                deactionid="'.$datas->id.'">Deactivate</span>'; 
                    }else{
                         $view ="<span class='text-success font-weight-bold h6'>Active</span>"; 

                    }
                }else{
                    $view ="<span class='text-danger font-weight-bold h6'>Inactive</span>"; 

                }

                return $view;

            })
          
            ->rawColumns(['actions'])
            ->make();
    }


    public function update(StateAdminUpdateRequest $request)
    {
        $response = array();
        $response['txt'] = "User is assigned as an admin for this state and track.";

        $prevadmin = UserTrack::where('state_id', $request->state_id)->where('track_id', $request->track_id)->first();

        if($request->state_id == '44'){
            DB::table('users')->where('id', $request->user_id)->update(array('is_admin' => '1'));
            DB::table('user_tracks')->insert($request->validated());
            return $response;
        }

        if (($prevadmin)) {

            DB::table('user_tracks')->insert($request->validated());
            DB::table('users')->where('id', $request->user_id)->update(array('is_admin' => '1'));

            if ($prevadmin) {
                DB::table('user_tracks_history')
                    ->insert([
                        'user_id' => $prevadmin->user_id,
                        'track_id' => $prevadmin->track_id,
                        'created_at' => $prevadmin->created_at,
                        'end_date' => date('Y-m-d H:i:s'),
                        'state_id' => $prevadmin->state_id
                    ]);
                DB::table('users')->where('id', $prevadmin->user_id)->update(array('is_admin' => null));
                $prevadmin->delete();
            }
  
        } else {
            DB::table('user_tracks')->insert($request->validated());
            DB::table('users')->where('id', $request->user_id)->update(array('is_admin' => '1'));
        }

        return $response;
    }

    public function deactivate(Request $request)
    {
        $request->validate(['deactiveid' => ['required',Rule::exists('user_tracks','id')->where(function (Builder $query) {
            return $query->where('state_id', 44);
        })]]);

        $response = array();
        $trackadmin = UserTrack::where('id', $request->deactiveid)->first();        
        
        DB::table('user_tracks_history')
            ->insert([
                'user_id' => $trackadmin->user_id,
                'track_id' => $trackadmin->track_id,
                'created_at' => $trackadmin->created_at,
                'end_date' => date('Y-m-d H:i:s'),
                'state_id' => $trackadmin->state_id
            ]);
        $totaluser = DB::table('user_tracks')->where('user_id',$trackadmin->user_id)->count();
        if($totaluser == '1'){
            DB::table('users')->where('id', $trackadmin->user_id)->update(array('is_admin' => null));    
        }
        $trackadmin->delete();
        $response['txt'] = "HQ Admin is Deactivated Successfully!";
        
        return $response;

    }

}
