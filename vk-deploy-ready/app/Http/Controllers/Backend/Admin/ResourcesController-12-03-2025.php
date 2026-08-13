<?php
/**
* @description: resources management
*/

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Auth\User;
use App\Exceptions\GeneralException;
use App\Http\Controllers\Traits\FileUploadTrait;
use App\Http\Requests\Admin\StoreResourcesRequest;
use App\Http\Requests\Admin\UpdateResourcesRequest;
use App\Models\Resources;
use App\Models\Track;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use DB;
use Mail;
use Auth;
use App\Models\Userdetail;
use App\Models\ResoApproval;


class ResourcesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    

    public function index()
    {
        return view('backend.resources.index');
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
        $officeLocation="";


        
DB::enableQueryLog();
        $resources = DB::table('resources')
        ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
        ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
        ->leftjoin('users', 'users.id', '=', 'resources.user_id')
        ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
        ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link')
        ->where('resource_approval.status', '1')
        // ->where('resources.user_id', auth()->user()->id)
        ->where('resources.published',1)
        ->orderBy('id','desc')->get();

        $studentid = auth()->user()->id;

        $stateadmin = DB::table('users')
        ->join('user_details','users.id','=','user_details.user_id')
        ->join('locations','locations.id','=','user_details.office_id')
        ->where('users.id',$studentid)->where('users.is_admin','1')
        ->where('locations.parent_office_id','=',0)->get();
        if(count($stateadmin)>0){
         $officeLocation=$stateadmin[0]->parent_office_id;
     }else{
         $officeLocation='';
     }  
     $repcount = DB::table('user_details')->where('reportingmanager_id', auth()->user()->id)->count();
        //auth()->user()->isAdmin() || 
     if ((auth()->user()->is_admin == 1 && $officeLocation == 0 )) {
        $has_publish = true;
        $has_unpublish = true;
// DB::EnableQueryLog();
        $resources = DB::table('resources')
        ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
        ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
        ->leftjoin('users', 'users.id', '=', 'resources.user_id')
        ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
        ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.status')
        ->where('resource_approval.status', '1')
        // ->where('resources.user_id', auth()->user()->id)
                //->orwhere('resource_approval.reporting_manager_id', auth()->user()->id)
        ->orderBy('id','asc')->get();
// dd(DB::getQueryLog());
        $studentid = auth()->user()->id;

        $stateadmin = DB::table('users')
        ->join('user_details','users.id','=','user_details.user_id')
        ->join('locations','locations.id','=','user_details.office_id')
        ->where('users.id',$studentid)->where('users.is_admin','1')
        ->where('locations.parent_office_id','=',0)->get();
        if(count($stateadmin)>0){
         $officeLocation=$stateadmin[0]->parent_office_id;
     }else{
         $officeLocation='';
     } 
 }   
 return DataTables::of($resources)
 ->addIndexColumn()
 ->addColumn('resourcetype', function ($q) use ($has_publish,$has_unpublish, $request) {
    $view = "";
    if($q->rstype == 2){
        $resourcelink = view('backend.datatable.action-document')
        ->with(['route' => $q->suggested_link])
        ->render();
        $view .= $resourcelink;
    }else{
       $resourcelink = view('backend.datatable.action-video')
       ->with(['route' => $q->suggested_link])
       ->render();
       $view .= $resourcelink;        
   } 
   $hq_admin = DB::table('user_tracks')
   ->select('state_id')
   ->where('state_id',44)
   ->where('user_id',auth()->user()->id)
   ->get();
   $resources_published = DB::table('resources')->where('id',$q->id)->select('published')->first();

   if(!empty($hq_admin)){
    if($hq_admin->count()>0){
       if($resources_published->published == 0) {
        $publish = '<button type="button" class="btn btn-success mb-1 text-white" onclick="publish_unpublish('.$q->id.')" text-white" >Publish</button>';
        $view .= $publish;  
    }else{
      $publish = '<button type="button" class="btn btn-warning mb-1 text-white" onclick="unpublish_publish('.$q->id.')" text-white">Unpublish</button>';
      $view .= $publish;
  }

}

}
return $view;

})
 


 ->addColumn('actions', function ($q) use ($has_publish,$has_unpublish, $request) {
    $view = "";
    if ($has_publish || $has_unpublish) {
                    //if($q->status == 1){
                        /*$publish = view('backend.datatable.action-unpublish')
                            ->with(['route' => route('admin.resources.unpublish', ['resources' => $q->id])])
                            ->render();
                        $view .= $publish;
                            }else{
                           $unpublish = view('backend.datatable.action-publish')
                            ->with(['route' => route('admin.resources.publish', ['resources' => $q->id])])
                            ->render();
                        */
                            if($q->status == 1){
                                $publish = '<a href="#" class="btn btn-success mb-1">Approved</a> ';    
                                $view .= $publish;
                            }elseif($q->status == 0){
                                $publish = '<a href="#" class="btn btn-danger mb-1 text-white">Rejected</a> ';    
                                $view .= $publish;
                            }else{
                                $publish = '<a href="' . route('admin.resources.publish', ['resources' => $q->id]) . '" class="btn btn-success mb-1">Approve</a>  <a href="' . route('admin.resources.unpublish', ['resources' => $q->id]) . '" class="btn mb-1 btn-danger text-white">Reject</a>';    
                                $view .= $publish;   
                            }    
                    //}
                        }
                //auth()->user()->isAdmin()
                        $studentid = auth()->user()->id;

                        $stateadmin = DB::table('users')
                        ->join('user_details','users.id','=','user_details.user_id')
                        ->join('locations','locations.id','=','user_details.office_id')
                        ->where('users.id',$studentid)->where('users.is_admin','1')
                        ->get();
                        if(count($stateadmin)>0){
                         $officeLocation=$stateadmin[0]->parent_office_id;
                     }else{
                         $officeLocation='';
                     }        
                //dd($officeLocation);
                     $repcount = DB::table('user_details')->where('reportingmanager_id', auth()->user()->id)->count();
                     if ($repcount>0 || (auth()->user()->is_admin == 1 && $officeLocation == 0 )) {
                        $resources_count = DB::table('resources')
                        ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
                        ->where('resource_approval.reporting_manager_id', auth()->user()->id)
                        ->where('resource_approval.resource_id', $q->id)
                        ->count();
                        if($resources_count>0){
                            return $view;
                        }else{
                            return "";
                        }

                    } else {
                     return "";
                 }

             })
 ->editColumn('published', function ($q) {  
  return ($q->published == 1) ? "Published" : "Un-Published";
})
 ->rawColumns(['actions', 'resourcetype'])
 ->make();
}

public function publish_unpublish($id)
{
 $published =  DB::table('resources')
 ->where('id', $id)
 ->update([
    'published' => '1',
]);
 return json_encode($published);
}
public function unpublish__publish($id){

    $unpublished =  DB::table('resources')
    ->where('id', $id)
    ->update([
        'published' => '0',
    ]);
    return json_encode($unpublished);
}

public function pendingapproval()
{
    $dgcount= "0";
    if(isset(auth()->user()->id)){
        if (!auth()->user()->isAdmin() && $dgcount>0) {
            return abort(401);
        }
    }
    $dgcount = DB::table('user_details')
    ->join('designations', 'designations.id', '=', 'user_details.designation_id')
    ->where('user_details.user_id', auth()->user()->id)->where('designations.parent_designation_id', '0')
    ->count();
// dd($dgcount);

    return view('backend.resources.pending-approval');
}

public function adminpendingapproval()
{
    $dgcount= "0";
    if(isset(auth()->user()->id)){
        if (!auth()->user()->isAdmin() && $dgcount>0) {
            return abort(401);
        }
    }
    $dgcount = DB::table('user_details')
    ->join('designations', 'designations.id', '=', 'user_details.designation_id')
    ->where('user_details.user_id', auth()->user()->id)->where('designations.parent_designation_id', '0')
    ->count();
// dd($dgcount);

    return view('backend.resources.admin-pending-approval');
}

public function getDatas(Request $request)
{

    $has_view = false;
    $has_delete = false;
    $has_edit = false;
    $has_publish = false;
    $has_unpublish = false;
    $resources = "";
    $officeLocation="";
    $resources = DB::table('resources')
    ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
    ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
    ->leftjoin('users', 'users.id', '=', 'resources.user_id')
    ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
    ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link')
    ->where('resource_approval.status', '2')
    ->where('resources.user_id', auth()->user()->id)
    ->orderBy('id','asc')->get();

    $studentid = auth()->user()->id;

    $stateadmin = DB::table('users')
    ->join('user_details','users.id','=','user_details.user_id')
    ->join('locations','locations.id','=','user_details.office_id')
    ->where('users.id',$studentid)->where('users.is_admin','1')
    ->where('locations.parent_office_id','=',0)->get();
    if(count($stateadmin)>0){
        $officeLocation=$stateadmin[0]->parent_office_id;
    }else{
        $officeLocation='';
    }  
    $repcount = DB::table('user_details')->where('reportingmanager_id', auth()->user()->id)->count();
        //auth()->user()->isAdmin() || 
    if ($repcount>0 || (auth()->user()->is_admin == 1 && $officeLocation == 0 )) {
        $has_publish = true;
        $has_unpublish = true;

        $resources = DB::table('resources')
        ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
        ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
        ->leftjoin('users', 'users.id', '=', 'resources.user_id')
        ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
        ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.status')
        ->where('resource_approval.status', '2')
                //->where('resources.user_id', auth()->user()->id)
        ->where('resource_approval.reporting_manager_id', auth()->user()->id)
        ->orderBy('id','desc')->get();

        $studentid = auth()->user()->id;

        $stateadmin = DB::table('users')
        ->join('user_details','users.id','=','user_details.user_id')
        ->join('locations','locations.id','=','user_details.office_id')
        ->where('users.id',$studentid)->where('users.is_admin','1')
        ->where('locations.parent_office_id','=',0)->get();
        if(count($stateadmin)>0){
            $officeLocation=$stateadmin[0]->parent_office_id;
        }else{
            $officeLocation='';
        } 
    }

    return DataTables::of($resources)
    ->addIndexColumn()
    ->addColumn('resourcetype', function ($q) use ($has_publish,$has_unpublish, $request) {
        $view = "";
        if($q->rstype == 2){
            $resourcelink = view('backend.datatable.action-document')
            ->with(['route' => $q->suggested_link])
            ->render();
            $view .= $resourcelink;
        }else{
           $resourcelink = view('backend.datatable.action-video')
           ->with(['route' => $q->suggested_link])
           ->render();
           $view .= $resourcelink;        
       }
       return $view;
   })
    ->addColumn('actions', function ($q) use ($has_publish,$has_unpublish, $request) {
        $view = "";
        if ($has_publish || $has_unpublish) {
                    //if($q->status == 1){
                        /*$publish = view('backend.datatable.action-unpublish')
                            ->with(['route' => route('admin.resources.unpublish', ['resources' => $q->id])])
                            ->render();
                        $view .= $publish;
                            }else{
                           $unpublish = view('backend.datatable.action-publish')
                            ->with(['route' => route('admin.resources.publish', ['resources' => $q->id])])
                            ->render();
                        */
                            if($q->status == 1){
                                $publish = '<a href="#" class="btn btn-success mb-1">Approved</a>';    
                                $view .= $publish;
                            }elseif($q->status == 0){
                                $publish = '<a href="#" class="btn btn-danger mb-1 text-white">Rejected</a> ';    
                                $view .= $publish;
                            }else{
                                $publish = '<a href="' . route('admin.resources.publish', ['resources' => $q->id]) . '" class="btn btn-success mb-1">Approve</a>  <a href="' . route('admin.resources.unpublish', ['resources' => $q->id]) . '" class="btn mb-1 btn-danger text-white">Reject</a>';    
                                $view .= $publish;   
                            }    
                    //}
                        }
                //auth()->user()->isAdmin()
                        $studentid = auth()->user()->id;

                        $stateadmin = DB::table('users')
                        ->join('user_details','users.id','=','user_details.user_id')
                        ->join('locations','locations.id','=','user_details.office_id')
                        ->where('users.id',$studentid)->where('users.is_admin','1')
                        ->get();
                        if(count($stateadmin)>0){
                            $officeLocation=$stateadmin[0]->parent_office_id;
                        }else{
                            $officeLocation='';
                        }        
                //dd($officeLocation);
                        $repcount = DB::table('user_details')->where('reportingmanager_id', auth()->user()->id)->count();
                        if ($repcount>0 || (auth()->user()->is_admin == 1 && $officeLocation == 0 )) {
                            $resources_count = DB::table('resources')
                            ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
                            ->where('resource_approval.reporting_manager_id', auth()->user()->id)
                            ->where('resource_approval.resource_id', $q->id)
                            ->count();
                            if($resources_count>0){
                                return $view;
                            }else{
                                return "";
                            }

                        } else {
                            return "";
                        }

                    })
    ->editColumn('published', function ($q) {   
       return ($q->published == 1) ? "Published" : "Un-Published";
   })
    ->rawColumns(['actions', 'resourcetype'])
    ->make();
}




    // public function getresorceDatas(Request $request)
    // {

    //     $has_view = false;
    //     $has_delete = false;
    //     $has_edit = false;
    //     $has_publish = false;
    //     $has_unpublish = false;
    //     $resources = "";
    //     $officeLocation="";
    //  //   DB::enableQueryLog();
    //     $resources = DB::table('resources')
    //             ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
    //             ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
    //             ->leftjoin('users', 'users.id', '=', 'resources.user_id')
    //             ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
    //             ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link')
    //             ->where('resource_approval.status', '2')
    //             ->where('resources.user_id', auth()->user()->id)
    //             ->orderBy('id','asc')->get();

    //  //   dd(DB::getQueryLog());

    //     $studentid = auth()->user()->id;
    //             // DB::enableQueryLog();
    //             $stateadmin = DB::table('users')
    //                     ->join('user_details','users.id','=','user_details.user_id')
    //                     ->join('locations','locations.id','=','user_details.office_id')
    //                     ->where('users.id',$studentid)->where('users.is_admin','1')
    //                     ->where('locations.parent_office_id','=',0)->get();
    //                     // dd(DB::getQueryLog());
    //             if(count($stateadmin)>0){
    //                 $officeLocation=$stateadmin[0]->parent_office_id;
    //             }else{
    //                 $officeLocation='';
    //             }  
    //     $repcount = DB::table('user_details')->where('reportingmanager_id', auth()->user()->emp_code)->count();
    //    // dd($repcount);
    //     //auth()->user()->isAdmin() || 
    //     if ($repcount>0) {
    //         $has_publish = true;
    //         $has_unpublish = true;
    //          $resources = DB::table('resources')
    //             ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
    //             ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
    //             ->leftjoin('users', 'users.id', '=', 'resources.user_id')
    //             ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
    //             ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.status')
    //             ->where('resource_approval.status', '2')
    //             //->where('resources.user_id', auth()->user()->id)
    //             ->where('resource_approval.reporting_manager_id', auth()->user()->emp_code)
    //             ->orderBy('id','desc')->get();

    //             $studentid = auth()->user()->id;

    //             $stateadmin = DB::table('users')
    //                     ->join('user_details','users.id','=','user_details.user_id')
    //                     ->join('locations','locations.id','=','user_details.office_id')
    //                     ->where('users.id',$studentid)->where('users.is_admin','1')
    //                     ->where('locations.parent_office_id','=',0)->get();
    //             if(count($stateadmin)>0){
    //                 $officeLocation=$stateadmin[0]->parent_office_id;
    //             }else{
    //                 $officeLocation='';
    //             } 
    //          }

    //     return DataTables::of($resources)
    //         ->addIndexColumn()
    //         ->addColumn('resourcetype', function ($q) use ($has_publish,$has_unpublish, $request) {
    //             $view = "";
    //             if($q->rstype == 2){
    //                 $resourcelink = view('backend.datatable.action-document')
    //                     ->with(['route' => $q->suggested_link])
    //                     ->render();
    //                 $view .= $resourcelink;
    //             }else{
    //                $resourcelink = view('backend.datatable.action-video')
    //                 ->with(['route' => $q->suggested_link])
    //                 ->render();
    //                 $view .= $resourcelink;        
    //             }
    //             return $view;
    //         })
    //         ->addColumn('actions', function ($q) use ($has_publish,$has_unpublish, $request) {
    //             $view = "";
    //             if ($has_publish || $has_unpublish) {
    //                 //if($q->status == 1){
    //                     /*$publish = view('backend.datatable.action-unpublish')
    //                         ->with(['route' => route('admin.resources.unpublish', ['resources' => $q->id])])
    //                         ->render();
    //                     $view .= $publish;
    //                         }else{
    //                        $unpublish = view('backend.datatable.action-publish')
    //                         ->with(['route' => route('admin.resources.publish', ['resources' => $q->id])])
    //                         ->render();
    //                     */
    //                     if($q->status == 1){
    //                         $publish = '<a href="#" class="btn btn-success mb-1">Approved</a> ';    
    //                         $view .= $publish;
    //                     }elseif($q->status == 0){
    //                         $publish = '<a href="#" class="btn btn-danger mb-1 text-white">Rejected</a> ';    
    //                         $view .= $publish;
    //                     }else{
    //                         $publish = '<a href="' . route('admin.resources.statuschange', ['resources' => $q->id]) . '" class="btn btn-success mb-1">Approve</a>  <a href="' . route('admin.resources.reject', ['resources' => $q->id]) . '" class="btn mb-1 btn-danger text-white">Reject</a>';    
    //                         $view .= $publish;   
    //                     }  

    //                 //}
    //             }
    //             //auth()->user()->isAdmin()
    //             $studentid = auth()->user()->id;

    //             $stateadmin = DB::table('users')
    //                     ->join('user_details','users.id','=','user_details.user_id')
    //                     ->join('locations','locations.id','=','user_details.office_id')
    //                     ->where('users.id',$studentid)->where('users.is_admin','1')
    //                     ->get();
    //             if(count($stateadmin)>0){
    //                 $officeLocation=$stateadmin[0]->parent_office_id;
    //             }else{
    //                 $officeLocation='';
    //             }        
    //             //dd($officeLocation);
    //             $repcount = DB::table('user_details')->where('reportingmanager_id', auth()->user()->emp_code)->count();
    //             if ($repcount>0 || (auth()->user()->is_admin == 1 && $officeLocation == 0 )) {
    //                 $resources_count = DB::table('resources')
    //                 ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
    //                 ->where('resource_approval.reporting_manager_id', auth()->user()->emp_code)
    //                 ->where('resource_approval.resource_id', $q->id)
    //                 ->count();
    //                 if($resources_count>0){
    //                     return $view;
    //                 }else{
    //                     return "";
    //                 }

    //             } else {
    //                 return "";
    //             }

    //         })
    //         ->editColumn('published', function ($q) {   
    //            return ($q->published == 1) ? "Published" : "Un-Published";
    //         })
    //         ->rawColumns(['actions', 'resourcetype'])
    //         ->make();
    // }


/*Muzammil*/

public function get_admin_resorce_Datas(Request $request)
{

    $has_view = false;
    $has_delete = false;
    $has_edit = false;
    $has_publish = false;
    $has_unpublish = false;
    $resources = "";
    $officeLocation="";
    $remark = $request->remarks;
    $hqadmin=  DB::table('users')
    ->join('user_details','user_details.user_id','=','users.id')
    ->join('locations','locations.id','=','user_details.office_id')
    ->where('users.id',auth()->user()->id)
    ->where('users.is_admin','1')
    ->where('locations.parent_office_id','=',0)
    ->get();

// dd($hqadmin);
    if(count($hqadmin)>0)
    {


     $resources = DB::table('resources')
     ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
     ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
     ->leftjoin('users', 'users.id', '=', 'resources.user_id')
     ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
     ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.remarksbyrepofficer','resource_approval.remarksbyadmin','resource_approval.remarksbyhq','resource_approval.status',DB::raw('2 as admintype'))
   // ->where('resources.user_id', auth()->user()->id)
     ->where('resource_approval.status','3')
     ->where('resource_approval.role','2')->get();



 }else{

// DB::enableQueryLog();
    $resources = DB::table('resources')
    ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
    ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
    ->leftjoin('users', 'users.id', '=', 'resources.user_id')
    ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
    ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.remarksbyrepofficer','resource_approval.remarksbyadmin','resource_approval.remarksbyhq','resource_approval.status',DB::raw('3 as admintype'))
    ->where('resource_approval.role','3')
    ->where('resource_approval.reporting_manager_id', auth()->user()->emp_code)
    ->where('resource_approval.status','3')
    ->orderBy('id','asc')->get();
      // dd(DB::getQueryLog());

}

     //  dd(DB::getQueryLog());

$studentid = auth()->user()->id;
                // DB::enableQueryLog();
$stateadmin = DB::table('users')
->join('user_details','users.id','=','user_details.user_id')
->join('locations','locations.id','=','user_details.office_id')
->where('users.id',$studentid)->where('users.is_admin','1')
->where('locations.parent_office_id','=',0)->get();
                        // dd(DB::getQueryLog());
if(count($stateadmin)>0){
    $officeLocation=$stateadmin[0]->parent_office_id;
}else{
    $officeLocation='';
}  
// dd('vgmvhvfhmd');
return DataTables::of($resources)
->addIndexColumn()
->addColumn('resourcetype', function ($q) use ($has_publish,$has_unpublish, $request) {
    $view = "";
    if($q->rstype == 2){
        $resourcelink = view('backend.datatable.action-document')
        ->with(['route' => $q->suggested_link])
        ->render(); 
        $view .= $resourcelink;
    }else{
       $resourcelink = view('backend.datatable.action-video')
       ->with(['route' => $q->suggested_link])
       ->render();
       $view .= $resourcelink;        
   }
   return $view;
})


->addColumn('remarks', function ($q) use ($has_publish,$has_unpublish, $request) {
    $view = "";
    if($q->remarksbyrepofficer !='' &&  $q->remarksbyadmin ==''){
        $publish = '<textarea disabled=disabled >'.$q->remarksbyrepofficer.' </textarea><br/><textarea name="remarks" data-id="'.$q->admintype.'"  id="remarks'.$q->id.'" placeholder="Input your remarks"> </textarea>'; 
    }
    else if($q->remarksbyadmin !=''){
        $publish = '<textarea disabled=disabled>'.$q->remarksbyrepofficer.' </textarea></br><textarea disabled=disabled >'.$q->remarksbyadmin.'</textarea><br/><textarea name="remarks" data-id="'.$q->admintype.'"  id="remarks'.$q->id.'" placeholder="Input your remarks" maxlength="500"> </textarea>';
    }
    else{

        $publish = '<textarea name="remarks"  data-id="'.$q->admintype.'" id="remarks'.$q->id.'" placeholder="Input your remarks" maxlength="500"></textarea>';
    }   
    $view .= $publish;
    return $view;
})

->addColumn('trackstatus', function ($q) use ($has_publish,$has_unpublish, $request) {
    $view = "";
    $publish =   '<a href="javascript:void(0);" class="btn btn-xs btn-warning mb-1 viewDetails" id="viewDetails" onclick="viewdetails('.$q->id.')">Track Status</a>';    
    $view .= $publish;
    return $view;
})


->addColumn('actions', function ($q) use ($has_publish,$has_unpublish, $request) {
   $admintype = 4;
   $view = "";

   if($q->status == 1){
    $publish = '<a href="#" class="btn btn-success mb-1">Approved</a> ';    
    $view .= $publish;
}elseif($q->status == 2){
    $publish = '<a href="#" class="btn btn-danger mb-1 text-white">Rejected</a> ';    
    $view .= $publish;
}else{

        // $publish = '<a href="' . url("/user/resourceslist/approvels?appr=".$q->id   ) . '" class="btn btn-xs btn-success mb-1">Approve</a>  <a href="javascript:void(0);" class="btn mb-1 btn-danger text-white" onclick="rejextresource('.$q->id.');" >Reject</a>'; 
    $publish = '<a href="javascript:void(0);" id="adminapprovebtn" class="btn btn-xs btn-success mb-1" data-id="'.$q->admintype.'"  onclick="extresource('.$q->id.');">Approve</a> <a href="javascript:void(0);" class="btn mb-1 btn-danger text-white" id="adminrejectbtn" data-id="'.$q->admintype.'" onclick="rejextresource('.$q->id.');" >Reject</a>';   

    $view .= $publish;   
} 

return $view;   
})

->rawColumns(['actions', 'resourcetype','remarks','trackstatus'])
->make();
}


public function get_admin_resorce_approved_Datas_list(Request $request){
    $has_view = false;
    $has_delete = false;
    $has_edit = false;
    $has_publish = false;
    $has_unpublish = false;
    $resources = "";
    $officeLocation="";
    $remark = $request->remarks;

    $hqadmin=  DB::table('users')
    ->join('user_details','user_details.user_id','=','users.id')
    ->join('locations','locations.id','=','user_details.office_id')
    ->where('users.id',auth()->user()->id)
    ->where('users.is_admin','1')
    ->where('locations.parent_office_id','=',0)
    ->get();

    if(count($hqadmin)>0)
    {
        $resources = DB::table('resources')
        ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
        ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
        ->leftjoin('users', 'users.id', '=', 'resources.user_id')
        ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
        ->leftjoin('resource_history', 'resource_approval.id', '=', 'resource_history.resource_id')
        ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.remarksbyrepofficer','resource_approval.remarksbyadmin','resource_approval.remarksbyhq','resource_approval.status')
        ->where('resource_history.status','1')
        ->where('resource_history.role','=','2')

        ->orderBy('id','asc')->get(); 
    // dd($resources);
    }else{
// dd('hello');
        $resources = DB::table('resources')
        ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
        ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
        ->leftjoin('users', 'users.id', '=', 'resources.user_id')
        ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
        ->leftjoin('resource_history', 'resource_approval.id', '=', 'resource_history.resource_id')
        ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.remarksbyrepofficer','resource_approval.remarksbyadmin','resource_approval.remarksbyhq','resource_approval.status')

        ->where('resource_history.reporting_manager_id', auth()->user()->emp_code)
        ->where('resource_history.status','1')
        ->where('resource_history.role','=','3')

        ->orderBy('id','asc')->get();
    }
    $studentid = auth()->user()->id;
                    // DB::enableQueryLog();
    // $role_id = DB::table('resource_approval')->select('role','status')->where('reporting_manager_id',auth()->user()->emp_code)->get();
    // dd($role_id);
    // if($role_id == 2){

    // }
    $stateadmin = DB::table('users')
    ->join('user_details','users.id','=','user_details.user_id')
    ->join('locations','locations.id','=','user_details.office_id')
    ->where('users.id',$studentid)->where('users.is_admin','1')
    ->where('locations.parent_office_id','=',0)->get();
                            // dd(DB::getQueryLog());
    if(count($stateadmin)>0){
        $officeLocation=$stateadmin[0]->parent_office_id;
    }else{
        $officeLocation='';
    }  

    return DataTables::of($resources)
    ->addIndexColumn()
    ->addColumn('resourcetype', function ($q) use ($has_publish,$has_unpublish, $request) {
        $view = "";
        if($q->rstype == 2){
            $resourcelink = view('backend.datatable.action-document')
            ->with(['route' => $q->suggested_link])
            ->render();
            $view .= $resourcelink;
        }else{
           $resourcelink = view('backend.datatable.action-video')
           ->with(['route' => $q->suggested_link])
           ->render();
           $view .= $resourcelink;        
       }
       return $view;
   })

    ->addColumn('remarks', function ($q) use ($has_publish,$has_unpublish, $request) {
        $view = "";
            // $publish = '<textarea name="remarks" id="remarks'.$q->id.'" placeholder="Input your remarks" disabled>'.$q->remarksbyhq.'</textarea>'; 
        // $publish ='<a href="javascript:void(0);"  class="edit btn btn-info btn-sm ml-3 viewremarks" id="viewremarks" onclick="viewremarks('.$q->id.')">View</a>';
        $publish = '<a href="javascript:void(0);" class="btn btn-xs mb-1 viewDetails text-white" id="viewDetails" onclick="viewdetails('.$q->id.')" style="background-color: #8ac24a;">View</a>';
        $view .= $publish;
        return $view;
    })

    ->addColumn('actions', function ($q) use ($has_publish,$has_unpublish, $request) {
        $view = "";
        $publish = '<button class="btn btn-success mb-1" disabled>Approved</button> ';    
        $view .= $publish;
        return $view;   
    })

    ->rawColumns(['actions', 'resourcetype','remarks','trackstatus'])
    ->make();

}

public function get_admin_resorce_rejected_Datas_list(Request $request){

    $has_view = false;
    $has_delete = false;
    $has_edit = false;
    $has_publish = false;
    $has_unpublish = false;
    $resources = "";
    $officeLocation="";
    $remark = $request->remarks;

    $hqadmin=  DB::table('users')
    ->join('user_details','user_details.user_id','=','users.id')
    ->join('locations','locations.id','=','user_details.office_id')
    ->where('users.id',auth()->user()->id)
    ->where('users.is_admin','1')
    ->where('locations.parent_office_id','=',0)
    ->get();

    $resources = DB::table('resources')
    ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
    ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
    ->leftjoin('users', 'users.id', '=', 'resources.user_id')
    ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
    ->leftjoin('resource_history', 'resource_approval.id', '=', 'resource_history.resource_id')
    ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.remarksbyrepofficer','resource_approval.status')

    ->where('resource_history.reporting_manager_id', auth()->user()->emp_code)
    ->where('resource_history.status','2')
    ->where('resource_history.role','<=','3')
    ->orderBy('id','asc')->get();
// dd(DB::getQueryLog());

    $studentid = auth()->user()->id;
                    // DB::enableQueryLog();
    $stateadmin = DB::table('users')
    ->join('user_details','users.id','=','user_details.user_id')
    ->join('locations','locations.id','=','user_details.office_id')
    ->where('users.id',$studentid)->where('users.is_admin','1')
    ->where('locations.parent_office_id','=',0)->get();
                            // dd(DB::getQueryLog());
    if(count($stateadmin)>0){
        $officeLocation=$stateadmin[0]->parent_office_id;
    }else{
        $officeLocation='';
    }  

    return DataTables::of($resources)
    ->addIndexColumn()
    ->addColumn('resourcetype', function ($q) use ($has_publish,$has_unpublish, $request) {
        $view = "";
        if($q->rstype == 2){
            $resourcelink = view('backend.datatable.action-document')
            ->with(['route' => $q->suggested_link])
            ->render();
            $view .= $resourcelink;
        }else{
           $resourcelink = view('backend.datatable.action-video')
           ->with(['route' => $q->suggested_link])
           ->render();
           $view .= $resourcelink;        
       }
       return $view;
   })

    ->addColumn('remarks', function ($q) use ($has_publish,$has_unpublish, $request) {
        $view = "";
        // if($q->remarksbyrepofficer !=null){
        //     $publish = '<textarea disabled=disabled>'.$q->remarksbyrepofficer.' </textarea><br/><textarea name="remarks" id="remarks'.$q->id.'" placeholder="Input your remarks"></textarea>'; 
        // }
        // else{

        $publish = '<a href="javascript:void(0);" class="btn btn-xs btn-warning mb-1 viewDetails text-white" id="viewDetails" onclick="viewdetails('.$q->id.')">View</a>'; 
        // }   
        $view .= $publish;
        return $view;
    })

    // ->addColumn('trackstatus', function ($q) use ($has_publish,$has_unpublish, $request) {
    //     $view = "";
    //     $publish =   '<a href="javascript:void(0);" class="btn btn-xs btn-warning mb-1 viewDetails" id="viewDetails" onclick="viewdetails('.$q->id.')">Track Status</a>';    
    //     $view .= $publish;
    //     return $view;
    // })


    ->addColumn('actions', function ($q) use ($has_publish,$has_unpublish, $request) {
        $admintype = 4;
        $view = "";

        // if($q->status == 1){
            // $publish = '<a href="#" class="btn btn-success mb-1">Approved</a> ';    
            // $view .= $publish;
        // }elseif($q->status == 2){
        $publish = '<button class="btn btn-danger mb-1 text-white" disabled>Rejected</button>';    
        $view .= $publish;
        // }else{<a href="javascript:void(0);" class="btn btn-xs btn-warning mb-1 viewDetails" id="viewDetails" onclick="viewdetails('.$q->id.')">Track Status</a>

            // $publish = '<a href="' . url("/user/resourceslist/approvels?appr=".$q->id   ) . '" class="btn btn-xs btn-success mb-1">Approve</a>  <a href="javascript:void(0);" class="btn mb-1 btn-danger text-white" onclick="rejextresource('.$q->id.');" >Reject</a>'; 
            // $publish = '<a href="javascript:void(0);" class="btn btn-xs btn-success mb-1" onclick="extresource('.$q->id.');">Approve</a>  <a href="javascript:void(0);" class="btn mb-1 btn-danger text-white" onclick="rejextresource('.$q->id.');" >Reject</a>';   

            // $view .= $publish;   
        // } 

        return $view;   
    })

    ->rawColumns(['actions', 'resourcetype','remarks','trackstatus'])
    ->make();
}

    public function getresorceDatas(Request $request)
    {
        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $resources = "";
        $officeLocation="";
        $remark = $request->remarks;
        $hqadmin=  DB::table('users')
        ->join('user_details','user_details.user_id','=','users.id')
        ->join('locations','locations.id','=','user_details.office_id')
        ->where('users.id',auth()->user()->id)
        ->where('users.is_admin','1')
        ->where('locations.parent_office_id','=',0)
        ->get();

    // DB::enableQueryLog();


        $resources = DB::table('resources')
        ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
        ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
        ->leftjoin('users', 'users.id', '=', 'resources.user_id')
        ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
        ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.remarksbyrepofficer','resource_approval.remarksbyadmin','resource_approval.remarksbyhq','resource_approval.status')

        ->where('resource_approval.reporting_manager_id', auth()->user()->emp_code)
        ->where('resource_approval.status','3')
        ->where('resource_approval.role','4')
        ->orderBy('id','asc')->get();


    // dd(DB::getQueryLog());


         //  dd(DB::getQueryLog());

        $studentid = auth()->user()->id;
                    // DB::enableQueryLog();
        $stateadmin = DB::table('users')
        ->join('user_details','users.id','=','user_details.user_id')
        ->join('locations','locations.id','=','user_details.office_id')
        ->where('users.id',$studentid)->where('users.is_admin','1')
        ->where('locations.parent_office_id','=',0)->get();
                            // dd(DB::getQueryLog());
        if(count($stateadmin)>0){
            $officeLocation=$stateadmin[0]->parent_office_id;
        }else{
            $officeLocation='';
        }  

        return DataTables::of($resources)
        ->addIndexColumn()
        ->addColumn('resourcetype', function ($q) use ($has_publish,$has_unpublish, $request) {
            $view = "";
            if($q->rstype == 2){
                $resourcelink = view('backend.datatable.action-document')
                ->with(['route' => $q->suggested_link])
                ->render();
                $view .= $resourcelink;
            }else{
               $resourcelink = view('backend.datatable.action-video')
               ->with(['route' => $q->suggested_link])
               ->render();
               $view .= $resourcelink;        
           }
           return $view;
       })

        ->addColumn('remarks', function ($q) use ($has_publish,$has_unpublish, $request) {
            $view = "";
            if($q->remarksbyrepofficer != '' && $q->remarksbyadmin == '' ){
                $publish = '<textarea disabled=disabled>'.$q->remarksbyrepofficer.' </textarea><br/><textarea name="remarks" id="remarks'.$q->id.'" placeholder="Input your remarks" required> </textarea>';
            }
            elseif($q->remarksbyadmin != ''){
                $publish = '<textarea disabled=disabled>'.$q->remarksbyrepofficer.' </textarea><br/><textarea disabled=disabled>'.$q->remarksbyadmin.'</textarea><br/><textarea name="remarks" id="remarks'.$q->id.'" placeholder="Input your remarks" maxlength="500"> </textarea>'; 
            }
            else{

                $publish = '<textarea name="remarks" id="remarks'.$q->id.'" placeholder="Input your remarks" maxlength="500"> </textarea>'; 
            }   
            $view .= $publish;
            return $view;
        })

        ->addColumn('trackstatus', function ($q) use ($has_publish,$has_unpublish, $request) {
            $view = "";
            $publish =   '<a href="javascript:void(0);" class="btn btn-xs btn-warning mb-1 viewDetails" id="viewDetails" onclick="viewdetails('.$q->id.')">Track Status</a>';    
            $view .= $publish;
            return $view;
        })


        ->addColumn('actions', function ($q) use ($has_publish,$has_unpublish, $request) {
            $admintype = 4;
            $view = "";

            if($q->status == 1){
                $publish = '<a href="#" class="btn btn-success mb-1">Approved</a> ';    
                $view .= $publish;
            }elseif($q->status == 2){
                $publish = '<a href="#" class="btn btn-danger mb-1 text-white">Rejected</a> ';    
                $view .= $publish;
            }else{

            // $publish = '<a href="' . url("/user/resourceslist/approvels?appr=".$q->id   ) . '" class="btn btn-xs btn-success mb-1">Approve</a>  <a href="javascript:void(0);" class="btn mb-1 btn-danger text-white" onclick="rejextresource('.$q->id.');" >Reject</a>'; 
                $publish = '<a href="javascript:void(0);" id="approvebtn" class="btn btn-xs btn-success mb-1" onclick="extresource('.$q->id.');">Approve</a>  <a href="javascript:void(0);" class="btn mb-1 btn-danger text-white" id="rejectbtn" onclick="rejextresource('.$q->id.');" >Reject</a>';   

                $view .= $publish;   
            } 

            return $view;   
        })

        ->rawColumns(['actions', 'resourcetype','remarks','trackstatus'])
        ->make();
    }





    public function get_resorce_approved_Datas_list(Request $request)
    {
        $array=array();
        $resources=collect($array);
        $officeLocation="";

        $resource_history_role = DB::table('resource_history')
        ->select('role')
        ->where('reporting_manager_id',auth()->user()->emp_code)
        ->get();
        //dd($resource_history_role);
        foreach($resource_history_role as $resource_history_role_id)
        {
            if($resource_history_role_id->role == 4)
            {
                $resources = DB::table('resources')
                ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
                ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
                ->leftjoin('users', 'users.id', '=', 'resources.user_id')
                ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
                ->leftjoin('resource_history', 'resource_approval.resource_id', '=', 'resource_history.resource_id')
                ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.remarksbyrepofficer','resource_approval.status')
                ->where('resource_history.reporting_manager_id', auth()->user()->emp_code)
                ->where('resource_history.status','1')
                ->where('resource_history.role','=','4')
                ->orderBy('id','asc')->get();

            }
            else if($resource_history_role_id->role == 3)
            {
                // dd('dfhbgkhdbg');
                $resources = DB::table('resources')
                ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
                ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
                ->leftjoin('users', 'users.id', '=', 'resources.user_id')
                ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
                ->leftjoin('resource_history', 'resource_approval.resource_id', '=', 'resource_history.resource_id')
                ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.remarksbyrepofficer','resource_approval.status')
                ->where('resource_history.reporting_manager_id', auth()->user()->emp_code)
                ->where('resource_history.status','1')
                ->where('resource_history.role','=','3')
                ->orderBy('id','asc')->get();

            }
            else
            {
                $resources = DB::table('resources')
                ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
                ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
                ->leftjoin('users', 'users.id', '=', 'resources.user_id')
                ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
                ->leftjoin('resource_history', 'resource_approval.resource_id', '=', 'resource_history.resource_id')
                ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.remarksbyrepofficer','resource_approval.status')
                ->where('resource_history.reporting_manager_id', auth()->user()->emp_code)
                ->where('resource_history.status','1')
                ->where('resource_history.role','=','2')
                ->orderBy('id','asc')->get();
            }
        }

        $studentid = auth()->user()->id;

        $stateadmin = DB::table('users')
        ->join('user_details','users.id','=','user_details.user_id')
        ->join('locations','locations.id','=','user_details.office_id')
        ->where('users.id',$studentid)->where('users.is_admin','1')
        ->where('locations.parent_office_id','=',0)->get();

        if(count($stateadmin)>0){
        $officeLocation=$stateadmin[0]->parent_office_id;
        }else{
        $officeLocation='';
        }  
        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;

        return DataTables::of($resources)
        ->addIndexColumn()
        ->addColumn('resourcetype', function ($q) use ($has_publish,$has_unpublish, $request) {
        $view = "";
        if($q->rstype == 2){
            $resourcelink = view('backend.datatable.action-document')
            ->with(['route' => $q->suggested_link])
            ->render();
            $view .= $resourcelink;
        }else{
         $resourcelink = view('backend.datatable.action-video')
         ->with(['route' => $q->suggested_link])
         ->render();
         $view .= $resourcelink;        
        }
        return $view;
        })

        ->addColumn('remarks', function ($q) use ($has_publish,$has_unpublish, $request) {
        $view = "";

        $publish = '<a href="javascript:void(0);" class="btn btn-xs  mb-1 viewDetails text-white" id="viewDetails" onclick="viewdetails('.$q->id.')" style="background-color: #8ac24a;">View</a>';  

        $view .= $publish;
        return $view;
        })


        ->addColumn('actions', function ($q) use ($has_publish,$has_unpublish, $request) {
        $admintype = 4;
        $view = "";
        $publish = '<button class="btn btn-success mb-1" disabled>Approved</button> ';    
        $view .= $publish;

        return $view;   
        })

        ->rawColumns(['actions', 'resourcetype','remarks'])
        ->make();
    }

    public function get_resorce_rejected_Datas_list(Request $request)
    {
        $array=array();
        $resources=collect($array);
        $officeLocation="";
        $resource_history_role = DB::table('resource_history')
            ->select('role','status')
            ->where('reporting_manager_id',auth()->user()->emp_code)
            ->get();

        foreach($resource_history_role as $resource_history_role_id_status){
            if($resource_history_role_id_status->role == 4 && $resource_history_role_id_status->status == 2)
            {
                $resources = DB::table('resources')
                ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
                ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
                ->leftjoin('users', 'users.id', '=', 'resources.user_id')
                ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
                ->leftjoin('resource_history', 'resource_approval.id', '=', 'resource_history.resource_id')
                ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.remarksbyrepofficer','resource_approval.status')
                ->where('resource_history.reporting_manager_id', auth()->user()->emp_code)
                ->where('resource_history.status','2')
                ->where('resource_history.role','=','4')
                ->orderBy('id','asc')->get();

            }
            else if($resource_history_role_id_status->role == 3 && $resource_history_role_id_status->status == 2){
                $resources = DB::table('resources')
                ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
                ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
                ->leftjoin('users', 'users.id', '=', 'resources.user_id')
                ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
                ->leftjoin('resource_history', 'resource_approval.id', '=', 'resource_history.resource_id')
                ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.remarksbyrepofficer','resource_approval.status')
                ->where('resource_history.reporting_manager_id', auth()->user()->emp_code)
                ->where('resource_history.status','2')
                ->where('resource_history.role','=','3')
                ->orderBy('id','asc')->get();

            }
            else if($resource_history_role_id_status->role == 2 && $resource_history_role_id_status->status == 2){
                $resources = DB::table('resources')
                ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
                ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
                ->leftjoin('users', 'users.id', '=', 'resources.user_id')
                ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
                ->leftjoin('resource_history', 'resource_approval.id', '=', 'resource_history.resource_id')
                ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.remarksbyrepofficer','resource_approval.status')
                ->where('resource_history.reporting_manager_id', auth()->user()->emp_code)
                ->where('resource_history.status','2')
                ->where('resource_history.role','=','2')
                ->orderBy('id','asc')->get();
            }
            else{
                $resources = DB::table('resources')
                ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
                ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
                ->leftjoin('users', 'users.id', '=', 'resources.user_id')
                ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
                ->leftjoin('resource_history', 'resource_approval.id', '=', 'resource_history.resource_id')
                ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resource_approval.remarksbyrepofficer','resource_approval.status')
                ->where('resource_history.reporting_manager_id', auth()->user()->emp_code)
                ->where('resource_history.status','2')
                ->orderBy('id','asc')->get();
            }
        }
        $studentid = auth()->user()->id;
        $stateadmin = DB::table('users')
            ->join('user_details','users.id','=','user_details.user_id')
            ->join('locations','locations.id','=','user_details.office_id')
            ->where('users.id',$studentid)->where('users.is_admin','1')
            ->where('locations.parent_office_id','=',0)->get();
        if(count($stateadmin)>0){
            $officeLocation=$stateadmin[0]->parent_office_id;
        }else{
            $officeLocation='';
        }  
        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;

        return DataTables::of($resources)
        ->addIndexColumn()
        ->addColumn('resourcetype', function ($q) use ($has_publish,$has_unpublish, $request) {
            $view = "";
            if($q->rstype == 2){
                $resourcelink = view('backend.datatable.action-document')
                ->with(['route' => $q->suggested_link])
                ->render();
                $view .= $resourcelink;
            }else{
                $resourcelink = view('backend.datatable.action-video')
                ->with(['route' => $q->suggested_link])
                ->render();
                $view .= $resourcelink;        
            }
            return $view;
        })
        ->addColumn('remarks', function ($q) use ($has_publish,$has_unpublish, $request) {
            $view = "";

            $publish = '<a href="javascript:void(0);" class="btn btn-xs  mb-1 viewDetails text-white" id="viewDetails" onclick="viewdetails('.$q->id.')" style="background-color: #8ac24a;">View</a>'; 

            $view .= $publish;
            return $view;
        })
        ->addColumn('actions', function ($q) use ($has_publish,$has_unpublish, $request) {
            $admintype = 4;
            $view = "";

            $publish = '<button class="btn btn-danger mb-1 text-white" disabled>Rejected</button>';    
            $view .= $publish;
            return $view;   
        })
        ->rawColumns(['actions', 'resourcetype','remarks','trackstatus'])
        ->make();
    }

    public function approved(Request $request)
{ 
    $id=$request->id;
    $remarks=$request->remarks;
    $admintype=$request->admintype;
    $userid = Auth::user()->id;
    $user_email = Auth::user()->email;
    $admintype = $admintype;

    $status = 1;

    /* For Office Location */
    $officeLocation = 1;
    if (isset(auth()->user()->id)) {
        $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
        if (count($user) > 0) {
            $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
            $officeLocation = $location[0]->parent_office_id;
            $stateId = $location[0]->state_id;
        }
    }

    $locations = DB::table('user_details')
    ->join('locations', 'locations.id', '=', 'user_details.office_id')
    ->join('states', 'states.id', '=', 'locations.state_id')
    ->where('user_details.user_id', $userid)
    ->select('states.state', 'states.id')->first();

    $usertrack_city_admin = DB::table('users')
    ->join('user_details', 'users.id', '=', 'user_details.user_id')
    ->join('locations', 'locations.id', '=', 'user_details.office_id')
    ->where('users.is_admin', '1')
    ->where('locations.state_id', $locations->id)
    ->where('active', 1)
    ->select('users.id', 'users.email','users.emp_code','users.first_name','users.last_name')->first();

    if ($usertrack_city_admin == "") {
        return view('backend.settings.error');
    }

    $usertrack = DB::table('users')->join('user_tracks', 'users.id', 'user_tracks.user_id')
    ->select('user_tracks.track_id')->first();

    $resource_approval = DB::table('resource_approval')->where('resource_id',$id)->get();
        // dd($resource_approval);
    foreach ($resource_approval as $resource_approval_data){
        $role_id = $resource_approval_data->role;
    }

    if($role_id == 4){
        // dd('fulygdg');
        $rec = DB::table('resource_approval')
        ->join('resources', 'resource_approval.resource_id', 'resources.id')
        ->where('resource_approval.role', 4)
        ->select('resources.resource_title', 'resources.category_id', 'resources.created_at', 'resources.id', 'resource_approval.user_id', 'resource_approval.reporting_manager_id', 'resource_approval.resource_id', 'resource_approval.role', 'resources.created_at')
        ->first();
    }
    else{
        // dd('fhdfhv');
        $rec = DB::table('resource_approval')
        ->join('resources', 'resource_approval.resource_id', 'resources.id')
        ->where('resource_approval.reporting_manager_id',auth()->user()->emp_code)
        ->select('resources.resource_title', 'resources.category_id', 'resources.created_at', 'resources.id', 'resource_approval.user_id', 'resource_approval.reporting_manager_id', 'resource_approval.resource_id', 'resource_approval.role', 'resources.created_at')
        ->first();                  
    }



//logged in as State Reporting officer 
    if ($officeLocation != 0 && auth()->user()->is_admin != 1 && !auth()->user()->isAdmin()) {
// dd('logged in as State Reporting officer ');
        $useroffice = DB::table('users')->join('user_details', 'users.id', 'user_details.user_id')
        ->where('users.id', $userid)->first();

        $userdet = DB::table('users')->where('id', $userid)->first();
                /***
                 * 
                 * if applicant is state admin
                 * 
                 */
                if ($userdet->is_admin == 1) {
// dd('if applicant is state admin (admin)');
                    $status = 1;
                    $headquarter = DB::table('users')
                    ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->where('locations.parent_office_id', '0')
                    ->where('users.is_admin', '1')
                        // ->where('users.id', $crt->created_by)
                    ->select('users.id', 'users.email','users.emp_code')
                    ->first();

                    $headquarter_email = $headquarter->email;
                    $newadmintype = 2;

                    DB::table('resource_approval')->where('id', $id)
                    ->update([
                        'remarksbyrepofficer' =>$remarks, 
                        'status' => 3, 
                        'reporting_manager_id' => $headquarter->emp_code, 
                        'role' => $newadmintype
                    ]);

                    DB::table('resource_history')
                    ->insert([
                        'resource_id' => $id,
                        'role' => $admintype, 
                        'status' => $status, 
                        'reporting_manager_id' => auth()->user()->emp_code,
                    ]);

                }
                /****
                 * 
                 * if applicant is not state or tdp admin
                 * 
                 */
                else {
// dd('fdgddfhdff');
                    $status = 1;
                    $stateAdmin = $usertrack_city_admin->emp_code;
                    $stateAdmin_email = $usertrack_city_admin->email;
                    $stateAdmin_name = $usertrack_city_admin->first_name." ".$usertrack_city_admin->last_name;
                    $tabst = DB::table('resource_approval')->where('id', '=', $id)->select('reporting_manager_id')->first();

                    $newadmintype = 3;

                    DB::table('resource_approval')->where('id', $id)
                    ->update([
                        'remarksbyrepofficer'=>$remarks,
                        'status' => 3, 
                        'reporting_manager_id' => $stateAdmin, 
                        'role' => $newadmintype
                    ]);

                    DB::table('resource_history')
                    ->insert([
                        'resource_id' => $id,
                        'role' => $admintype, 
                        'status' => $status, 
                        'reporting_manager_id' => $tabst->reporting_manager_id
                    ]);
                    $reporting_offi_name = DB::table('users')->where('emp_code',auth()->user()->emp_code)->select('first_name','last_name')->first();
                    $full_rep_offi_name = $reporting_offi_name->first_name." ".$reporting_offi_name->last_name;
                    // dd($full_rep_offi_name);

                    $curr_date = date('d-m-Y');
                    $rid = DB::table('resources')->where('id', $id)->first();
                    $categoryid = $rid->category_id;
                    $subcategoryid = $rid->sub_resource_title;
                    $title = $rid->resource_title;
                    $track_id = $rid->track_id;
                    if($track_id == 1){
                        $track = 'TDP'; 
                    }else{
                        $track = 'MDP';
                    }

                    $cid = DB::table('categories')->where('id', $categoryid)->first();
                    $category_name = $cid->name;

                    $subcid = DB::table('sub_categories')->where('id', $subcategoryid)->first();
                    $sub_categories_name = $subcid->name;

                    $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                    $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                    $full_name = $ueid->first_name." ".$ueid->last_name;
                    $user_email = $ueid->email;

                    $m = "<p>Dear,<br>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.Approved by ".$full_rep_offi_name."</p><br><p>With Regards <br>Vidyakosh Team <br>vidya.kosh@nic.in <br>IP:5939</p>";

                    $subject = 'Request For approval external resource link for Vidyakosh';
                    $data = array(
                        'name' => $full_name,
                       // 'state_email' => $stateAdmin_email,
                        'state_email' => 'manish.ranjan7466@supportgov.in',
                       // 'user_email' => $user_email,
                        'user_email' => '78muzammil95@gmail.com',
                        'content' => $m,
                        'subject' => $subject
                    );
                    // DB::table('emailcheck')->insert(
                    //     ['resource_id'=>$id,'toemail' => $data['state_email'], 'ccemail' => $data['user_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]);

                    Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                            $message->to($data['state_email'])->subject('Request For approval external resource link for Vidyakosh');
                            $message->cc($data['user_email']);
                            $message->from("vidya.kosh@nic.in");
                        });


                }
            } 

            elseif ($officeLocation != 0 && $rec->role == 4) {
// dd('logged in as State Reporting officer');
                $useroffice = DB::table('users')->join('user_details', 'users.id', 'user_details.user_id')
                ->where('users.id', $userid)->first();

                $userdet = DB::table('users')->where('id', $rec->user_id)->first();
                /***
                 * 
                 * if applicant is state admin
                 * 
                 */
                if ($userdet->is_admin == 1) {
                    // dd('logged in as State Reporting officer fgggg (admin)');
                    $status = 1;
                    $headquarter = DB::table('users')
                    ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->where('locations.parent_office_id', '0')
                    ->where('users.is_admin', '1')
                    ->select('users.id', 'users.email','users.emp_code')
                    ->first();

                    $headquarter_email = $headquarter->email;
                    $newadmintype = 2;

                    DB::table('resource_approval')->where('id', $id)
                    ->update([
                        'status' => 3,
                        'remarksbyrepofficer' => $remarks, 
                        'reporting_manager_id' => $headquarter->emp_code, 
                        'role' => $newadmintype
                    ]);

                    DB::table('resource_history')
                    ->insert([
                        'resource_id'=>$id, 
                        'role' => $admintype, 
                        'status' => $status, 
                        'reporting_manager_id' => auth()->user()->emp_code
                    ]);

                    $reporting_offi_name = DB::table('users')->where('emp_code',auth()->user()->emp_code)->select('first_name','last_name')->first();
                    $full_rep_offi_name = $reporting_offi_name->first_name." ".$reporting_offi_name->last_name;
                    $curr_date = date('d-m-Y');
                    $rid = DB::table('resources')->where('id', $id)->first();
                    $categoryid = $rid->category_id;
                    $subcategoryid = $rid->sub_resource_title;
                    $title = $rid->resource_title;
                    $track_id = $rid->track_id;
                    if($track_id == 1){
                        $track = 'TDP'; 
                    }else{
                        $track = 'MDP';
                    }

                    $cid = DB::table('categories')->where('id', $categoryid)->first();
                    $category_name = $cid->name;

                    $subcid = DB::table('sub_categories')->where('id', $subcategoryid)->first();
                    $sub_categories_name = $subcid->name;

                    $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                    $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                    $full_name = $ueid->first_name." ".$ueid->last_name;
                    $user_email = $ueid->email;

                    // $m = "<p>Dear,<br>Sir/Ma'am</p><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.<br><p>Approved by ".$full_rep_offi_name."</p></p><br><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP:5939</p>";

                    $m = "<p>Dear,<br>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.Approved by ".$full_rep_offi_name."</p><br><p>With Regards <br>Vidyakosh Team <br>vidya.kosh@nic.in <br>IP:5939</p>";


                    $subject = 'Request For approval external resource link for Vidyakosh';
                    $data = array(
                        'name' => $full_name,
                       // 'headquarter_email' => $headquarter_email,
                        'headquarter_email' => 'manish.ranjan7466@supportgov.in',
                       // 'user_email' => $user_email,
                        'user_email' => '78muzammil95@gmail.com',
                        'content' => $m,
                        'subject' => $subject
                    );
                    // DB::table('emailcheck')->insert(
                    //     ['resource_id'=>$id,'toemail' => $data['headquarter_email'], 'ccemail' => $data['user_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]);

                    Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                            $message->to($data['headquarter_email'])->subject('Request For approval external resource link for Vidyakosh');
                            $message->cc($data['user_email']);
                            $message->from("vidya.kosh@nic.in");
                        });


                }
                /****
                 * 
                 * if applicant is not state or tdp admin
                 * 
                 */
                else {
 // dd('logged in as State Reporting officer else part non admin');
                    $status = 1;
                    $stateAdmin = $usertrack_city_admin->emp_code;
                    $stateAdmin_email = $usertrack_city_admin->email;

                    $tabst = DB::table('resource_approval')->where('id', '=', $id)->select('reporting_manager_id')->first();

                    $newadmintype = 3;

                    //$stateAdmin->id;

                    DB::table('resource_approval')->where('id', $id)
                    ->update([
                        'remarksbyrepofficer' => $remarks,
                        'status' => 3, 
                        'reporting_manager_id' => $stateAdmin, 
                        'role' => $newadmintype
                    ]);

                    DB::table('resource_history')
                    ->insert([ 
                        'resource_id'=>$id,
                        'role' => $admintype, 
                        'status' => $status, 
                        'reporting_manager_id' => $tabst->reporting_manager_id
                    ]);



                     $reporting_offi_name = DB::table('users')->where('emp_code',auth()->user()->emp_code)->select('first_name','last_name')->first();
                    $full_rep_offi_name = $reporting_offi_name->first_name." ".$reporting_offi_name->last_name;
                    $curr_date = date('d-m-Y');
                    $rid = DB::table('resources')->where('id', $id)->first();
                    $categoryid = $rid->category_id;
                    $subcategoryid = $rid->sub_resource_title;
                    $title = $rid->resource_title;
                    $track_id = $rid->track_id;
                    if($track_id == 1){
                        $track = 'TDP'; 
                    }else{
                        $track = 'MDP';
                    }

                    $cid = DB::table('categories')->where('id', $categoryid)->first();
                    $category_name = $cid->name;

                    $subcid = DB::table('sub_categories')->where('id', $subcategoryid)->first();
                    $sub_categories_name = $subcid->name;

                    $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                    $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                    $full_name = $ueid->first_name." ".$ueid->last_name;
                    $user_email = $ueid->email;

                    // $m = "<p>Dear,</p><br><p>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.<br><p>Approved by ".$full_rep_offi_name."</p></p><br><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP:5939</p>";

                    $m = "<p>Dear,<br>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.Approved by ".$full_rep_offi_name."</p><br><p>With Regards <br>Vidyakosh Team <br>vidya.kosh@nic.in <br>IP:5939</p>";


                    $subject = 'Request For approval external resource link for Vidyakosh';
                    $data = array(
                        'name' => $full_name,
                       // 'headquarter_email' => $headquarter_email,
                        'headquarter_email' =>'manish.ranjan7466@supportgov.in',
                      //  'user_email' => $user_email,
                      'user_email' => '78muzammil95@gmail.com',
                        'content' => $m,
                        'subject' =>$subject
                    );
                    // DB::table('emailcheck')->insert(
                    //     ['resource_id'=>$id,'toemail' => $data['stateAdmin_email'], 'ccemail' => $data['user_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]);

                    Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                            $message->to($data['stateAdmin_email'])->subject('Request For approval external resource link for Vidyakosh');
                            $message->cc($data['user_email']);
                            $message->from("vidya.kosh@nic.in");
                        });

                }
            } 




            else {
// dd('by head quarter rep off ');
                //by head quarter rep off 
                if ($officeLocation == 0 && auth()->user()->is_admin != 1) {

                    // dd("by fdgdfgdgdghead quarter rep off  ");

                    $userid = auth()->user()->id;
                    $emp_code = auth()->user()->emp_code;

                    $user  = DB::table('users')
                    ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->select('users.first_name', 'users.last_name', 'users.email')
                    ->where('users.id', $userid)
                    ->where('user_details.hod_id', $emp_code)
                    ->count();
                    /**
                     * 
                     * if applicant is hod
                     * 
                     */
                    if ($user > 0) {
// dd('if applicant is hod');
                        $status = 1;
                        $headquarter = DB::table('users')
                        ->join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->where('locations.parent_office_id', '0')
                        ->where('users.is_admin', '1')
                        ->select('users.id', 'users.email','users.emp_code','users.first_name','users.last_name')
                        ->first();

                        $headquarter_email = $headquarter->email;

                        $newadmintype = 2;
                        DB::table('resource_approval')->where('id', $id)
                        ->update([
                            'status' => 3, 
                            'remarksbyrepofficer' => $remarks,
                            'reporting_manager_id' => $headquarter->emp_code, 
                            'role' => $newadmintype
                        ]);

                        DB::table('resource_history')
                        ->insert([
                            'resource_id'=>$id, 
                            'role' => $admintype, 
                            'status' => $status, 
                            'reporting_manager_id' => auth()->user()->emp_code
                        ]);
                        $reporting_offi_name = DB::table('users')->where('emp_code',auth()->user()->emp_code)->select('first_name','last_name')->first();
                        $full_rep_offi_name = $reporting_offi_name->first_name." ".$reporting_offi_name->last_name;

                        $curr_date = date('d-m-Y');
                        $rid = DB::table('resources')->where('id', $id)->first();
                        $categoryid = $rid->category_id;
                        $subcategoryid = $rid->sub_resource_title;
                        $title = $rid->resource_title;
                        $track_id = $rid->track_id;
                        if($track_id == 1){
                            $track = 'TDP'; 
                        }else{
                            $track = 'MDP';
                        }

                        $cid = DB::table('categories')->where('id', $categoryid)->first();
                        $category_name = $cid->name;

                        $subcid = DB::table('sub_categories')->where('id', $subcategoryid)->first();
                        $sub_categories_name = $subcid->name;

                        $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                        $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                        $full_name = $ueid->first_name." ".$ueid->last_name;
                        $user_email = $ueid->email;

                        // $m = "<p>Dear,</p><br><p>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category  ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.<br><p>Approved by ".$full_rep_offi_name."</p></p><br><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP:5939</p>";

                        $m = "<p>Dear,<br>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.Approved by ".$full_rep_offi_name."</p><br><p>With Regards <br>Vidyakosh Team <br>vidya.kosh@nic.in <br>IP:5939</p>";

                        $subject = 'Request For approval external resource link for Vidyakosh';
                        $data = array(
                        'name' => $full_name,
                       // 'headquarter_email' => $headquarter_email,
                        'headquarter_email' => 'manish.ranjan7466@supportgov.in',
                        //'user_email' => $user_email,
                        'user_email' => '78muzammil95@gmail.com',
                        'content' => $m,
                        'subject' => $subject
                    );
                    // DB::table('emailcheck')->insert(
                    //     ['resource_id'=>$id,'toemail' => $data['headquarter_email'], 'ccemail' => $data['user_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]);

                    Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                            $message->to($data['headquarter_email'])->subject('Request For approval external resource link for Vidyakosh');
                            $message->cc($data['user_email']);
                            $message->from("vidya.kosh@nic.in");
                        });

                    }
                    /***
                     * 
                     * if applicant is head Quarter user 
                     * 
                     */
                    else {
                    // dd('rtgdfgfbhfhfgghfdg');
                        $status=1;
                        $reportingmanagerid1 = DB::table('users')
                        ->join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->select('user_details.reportingmanager_id')
                        ->where('users.id', $userid)
                        ->groupby('user_details.user_id')
                        ->first();
                        $reportingid1 = $reportingmanagerid1->reportingmanager_id;

                        $reportingmanagerid = DB::table('users')
                        ->where('users.emp_code', $reportingid1)
                        ->select('id','emp_code')
                        ->first();
                        $reportingid = $reportingmanagerid->emp_code;

                        $tabst = DB::table('resource_approval')->where('id', '=', $id)->select('reporting_manager_id')->first();

                        $newadmintype = 4;

                        DB::table('resource_approval')->where('id', $id)
                        ->update([ 
                            'status' => 3, 
                            'reporting_manager_id' => $reportingid, 
                            'role_id' => $newadmintype
                        ]);

                        DB::table('resource_history')
                        ->insert([ 
                            'resource_id'=>$id,
                            'role_id' => $admintype, 
                            'status' => $status, 
                            'reporting_manager_id' => auth()->user()->emp_code
                        ]);


                        $reporting_offi_name = DB::table('users')->where('emp_code',auth()->user()->emp_code)->select('first_name','last_name')->first();
                        $full_rep_offi_name = $reporting_offi_name->first_name." ".$reporting_offi_name->last_name;

                        $curr_date = date('d-m-Y');
                        $rid = DB::table('resources')->where('id', $id)->first();
                        $categoryid = $rid->category_id;
                        $subcategoryid = $rid->sub_resource_title;
                        $title = $rid->resource_title;
                        $track_id = $rid->track_id;
                        if($track_id == 1){
                            $track = 'TDP'; 
                        }else{
                            $track = 'MDP';
                        }

                        $cid = DB::table('categories')->where('id', $categoryid)->first();
                        $category_name = $cid->name;

                        $subcid = DB::table('sub_categories')->where('id', $subcategoryid)->first();
                        $sub_categories_name = $subcid->name;

                        $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                        $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                        $full_name = $ueid->first_name." ".$ueid->last_name;
                        $user_email = $ueid->email;

                        // $m = "<p>Dear,</p><br><p>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category  ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approval.<br><p>Approved by ".$full_rep_offi_name."</p></p><br><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP:5939</p>";

                        $m = "<p>Dear,<br>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.Approved by ".$full_rep_offi_name."</p><br><p>With Regards <br>Vidyakosh Team <br>vidya.kosh@nic.in <br>IP:5939</p>";



                        $subject = 'Request For approval external resource link for Vidyakosh';
                        $data = array(
                        'name' => $full_name,
                        //'headquarter_email' => $headquarter_email,
                        'headquarter_email' => 'manish.ranjan7466@supportgov.in',
                        // 'user_email' => $user_email,
                        'user_email' => '78muzammil95@gmail.com',
                        'content' => $m,
                        'subject' => $subject
                    );
                    // DB::table('emailcheck')->insert(
                    //     ['resource_id'=>$id,'toemail' => $data['headquarter_email'], 'ccemail' => $data['user_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]);

                    Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                            $message->to($data['headquarter_email'])->subject('Request For approval external resource link for Vidyakosh');
                            $message->cc($data['user_email']);
                            $message->from("vidya.kosh@nic.in");
                        });

                    }
                }
                /***
                 * 
                 *  
                 * 
                 */
                else {
                    // dd('bhfhgbhgfhgf');
                    $stateAdmin_name = $usertrack_city_admin->first_name." ".$usertrack_city_admin->last_name;
                    // dd($stateAdmin_name);
                    $status = 1;
                    $newadmintype = 2;
                    if ($admintype == 2) {
                        $headquarter = DB::table('users')
                        ->where('users.id', auth()->user()->id)
                        ->select('users.id', 'users.email','users.emp_code')
                        ->first();
                        $statusnew = 1;
                        $headquarter_email = $headquarter->email;


                        DB::table('resource_approval')->where('id', $id)
                        ->update([
                            'remarksbyhq' =>$remarks,
                            'status' => $statusnew, 
                            'reporting_manager_id' => $headquarter->emp_code, 
                            'role' => $newadmintype
                        ]);

                        DB::table('resource_history')
                        ->insert([ 
                            'role' => $admintype, 
                            'status' => $status,
                            'resource_id'=>$id, 
                            'reporting_manager_id' => auth()->user()->emp_code
                        ]);
                        $curr_date = date('d-m-Y');
                        $rid = DB::table('resources')->where('id', $id)->first();
                        $categoryid = $rid->category_id;
                        $subcategoryid = $rid->sub_resource_title;
                        $title = $rid->resource_title;
                        $track_id = $rid->track_id;
                        if($track_id == 1){
                            $track = 'TDP'; 
                        }else{
                            $track = 'MDP';
                        }

                        $cid = DB::table('categories')->where('id', $categoryid)->first();
                        $category_name = $cid->name;

                        $subcid = DB::table('sub_categories')->where('id', $subcategoryid)->first();
                        $sub_categories_name = $subcid->name;
                        
                        $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                        $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                        $full_name = $ueid->first_name." ".$ueid->last_name;
                        $user_email = $ueid->email;

                        // $m = "<p>Dear,</p><br><p>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category  ".$sub_categories_name." , Title  ".$title."  submited by " . $full_name . " on " . $curr_date . " for approval.<br><p>Approved by ".$stateAdmin_name."</p></p><br><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP:5939</p>";

                        $m = "<p>Dear,<br>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.Approved by ".$stateAdmin_name."</p><br><p>With Regards <br>Vidyakosh Team <br>vidya.kosh@nic.in <br>IP:5939</p>";


                        $subject = 'Request For approval external resource link for Vidyakosh';
                        $data = array(
                            'name' => $full_name,
                           // 'headquarter_email' => $headquarter_email,
                         //   'headquarter_email' => 'manish.ranjan7466@supportgov.in',
                            // 'user_email' => $user_email,
                            'user_email' => '78muzammil95@gmail.com',
                            'content' => $m,
                            'subject' => $subject
                        );

                        // DB::table('emailcheck')->insert(
                        //     ['resource_id'=>$id,'toemail' => $data['headquarter_email'], 'ccemail' => $data['user_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]
                        // );

                        Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                            $message->to($data['user_email'])->subject('Request for approval of external resource link for Vidyakosh');
                         //   $message->cc($data['user_email']);
                            $message->from("vidya.kosh@nic.in");
                        });

                    }
                    elseif ($admintype == 3) {
                        // dd('bdfhhdhgvfdf');
                        $headquarter = DB::table('users')
                        ->join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->where('locations.parent_office_id', '0')->where('users.is_admin', '1')
                        ->select('users.id', 'users.email','users.emp_code','users.first_name','users.last_name')
                        ->first();
                        $statusnew = 3;
                        $headquarter_email = $headquarter->email;

                        $stateAdmin_name = $usertrack_city_admin->first_name." ".$usertrack_city_admin->last_name;
                        DB::table('resource_approval')->where('id', $id)
                        ->update([
                            'remarksbyadmin'=> $remarks,
                            'status' => $statusnew, 
                            'reporting_manager_id' => $headquarter->emp_code, 
                            'role' => $newadmintype
                        ]);

                        DB::table('resource_history')
                        ->insert([ 
                            'role' => $admintype, 
                            'status' => $status,
                            'resource_id'=>$id, 
                            'reporting_manager_id' => auth()->user()->emp_code
                        ]);
                        $curr_date = date('d-m-Y');
                        $rid = DB::table('resources')->where('id', $id)->first();
                        $categoryid = $rid->category_id;
                        $subcategoryid = $rid->sub_resource_title;
                        $title = $rid->resource_title;
                        $track_id = $rid->track_id;
                        if($track_id == 1){
                            $track = 'TDP'; 
                        }else{
                            $track = 'MDP';
                        }

                        $cid = DB::table('categories')->where('id', $categoryid)->first();
                        $category_name = $cid->name;

                        $subcid = DB::table('sub_categories')->where('id', $subcategoryid)->first();
                        $sub_categories_name = $subcid->name;
                        
                        $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                        $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                        $full_name = $ueid->first_name." ".$ueid->last_name;
                        $user_email = $ueid->email;

                        // $m = "<p>Dear,</p><br><p>Sir/Ma'am</p><br><p>Request</p><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title  ".$title."  submited by " . $full_name . " on " . $curr_date . " for approval.<br><p>Approved by ".$stateAdmin_name."</p></p><br><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP:5939</p>";


                        $m = "<p>Dear,<br>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.Approved by ".$stateAdmin_name."</p><br><p>With Regards <br>Vidyakosh Team <br>vidya.kosh@nic.in <br>IP:5939</p>";

                        $subject = 'Request For approval external resource link for Vidyakosh';
                        $data = array(
                            'name' => $full_name,
                           // 'headquarter_email' => $headquarter_email,
                            'headquarter_email' => 'manish.ranjan7466@supportgov.in',
                            // 'user_email' => $user_email,
                            'user_email' => '78muzammil95@gmail.com',
                            'content' => $m,
                            'subject' =>$subject
                        );

                        // DB::table('emailcheck')->insert(
                        //     ['resource_id'=>$id,'toemail' => $data['headquarter_email'], 'ccemail' => $data['user_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]
                        // );

                        Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                            $message->to($data['headquarter_email'])->subject('Request for approval of external resource link for Vidyakosh');
                            $message->cc($data['user_email']);
                            $message->from("vidya.kosh@nic.in");
                        });

                    }
                    elseif ($admintype == 4) {
                        // dd('fhgsadvfgsjd');
                        $headquarter = DB::table('users')
                        ->join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->where('locations.parent_office_id', '0')->where('users.is_admin', '1')
                        ->select('users.id', 'users.email','users.emp_code')
                        ->first();
                        $statusnew = 3;
                        $headquarter_email = $headquarter->email;


                        DB::table('resource_approval')->where('id', $id)
                        ->update([
                            'remarksbyrepofficer' =>$remarks,
                            'status' => $statusnew, 
                            'reporting_manager_id' => $headquarter->emp_code, 
                            'role' => $newadmintype
                        ]);

                        DB::table('resource_history')
                        ->insert([ 
                            'role' => $admintype, 
                            'status' => $status,
                            'resource_id'=>$id, 
                            'reporting_manager_id' => auth()->user()->emp_code
                        ]);
                    }

// dd('final');
                }
            }
            // return redirect()->route('admin.resources.pendingapproval');
          return json_encode(true);
        }
        /*End code Muzammul*/


        public function submitsuggestion()
        {
            $department_id = 0;
            $resources="";
            $userdetail  = DB::table('user_details')->where('user_id', Auth::user()->id)->first();
            $resourcetrack = DB::table('tracks')->where('status', '=', '1')->where('department_id', '=', $userdetail->department_id)->pluck('name', 'id')->prepend('Please select', '');
            $resourcecat = array("Please Select");

            $sub_resource_title = DB::table('sub_categories')->select('slug','cat_id')->get();
            // dd($sub_resource_title);
            return view('backend.resources.submitsuggestion', compact('resources', 'resourcecat', 'resourcetrack','sub_resource_title'));
        }  

        public function store(StoreResourcesRequest $request)
        {
            $resourcetrack = base64_decode($request->input('resourcetrack'));
            $resourcecat = base64_decode($request->input('resourcecat'));
            $subresourcetype = base64_decode($request->input('subresourcetype'));
            $resourcetype = $request->input('resourcetype');
            $resourcetitle = $request->input('resourcetitle');
            $resourcesuggested_link = $request->input('resourcesuggested_link');

            $rs_data = new Resources;
            $rs_data->track_id = $resourcetrack;
            $rs_data->category_id = $resourcecat;
            $rs_data->resourcetype = $resourcetype;
            $rs_data->sub_resource_title = $subresourcetype;
            $rs_data->resource_title = $resourcetitle;
            $rs_data->suggested_link = $resourcesuggested_link;
            $rs_data->user_id = Auth::user()->id;
            $rs_data->created_at = date("Y-m-d h:i:s");
            $rs_data->published =0; 
            $rs_data->save();
            $id = $rs_data->id;

            $userempcode=auth()->user()->emp_code;
            $userid=auth()->user()->id;
            $user_email = Auth::user()->email;
            $f_name = Auth::user()->first_name;
            $l_name = Auth::user()->last_name;
            $full_name = $f_name . " " . $l_name;

            $headquarter = DB::table('user_details')->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('locations.parent_office_id', '0')
            ->select('user_details.user_id')
            ->where('user_details.user_id', $userid)->groupby('user_details.user_id')->count();


            if($headquarter > 0) {
                $hogcount = DB::table('users')
                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                ->where('user_details.hog_id', $userempcode)
                ->where('user_details.hod_id', $userempcode)
                ->where('user_details.user_id', $userid)
                ->groupby('user_details.user_id')->count();


                if($hogcount > 0){
                    $user_s = DB::table('users')
                    ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->join('user_tracks', 'user_tracks.user_id', '=', 'user_details.user_id')
                    ->where('locations.parent_office_id', '0')
                    ->where('user_details.default_profile', '1')
                    ->where('users.is_admin', '1')
                    ->select('user_details.user_id', 'users.email')
                    ->limit('1')->groupby('user_details.user_id')->first();

                    DB::table('resource_approval')->insert(
                        ['user_id' => $userid, 'status' => 3, 'reporting_manager_id' => $user_s->user_id, 'resource_id' => $id, 'role' =>2]
                    );

                }else{
                    $reportingmanagerid1 = DB::table('users')
                    ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->select('user_details.reportingmanager_id','user_details.hod_id')
                    ->where('users.id', $userid)
                    ->groupby('user_details.user_id')
                    ->first();

                    $reportingid1 = $reportingmanagerid1->reportingmanager_id;
                    $hodid1 = $reportingmanagerid1->hod_id;

                    $reportingmanagerid = DB::table('users')
                    ->where('users.emp_code', $reportingid1)
                    ->first();
                    $rep_hodid = DB::table('users')
                    ->where('users.emp_code', $hodid1)
                    ->first();

                    if(empty($reportingmanagerid) && empty($rep_hodid) ){ 
                        return Redirect::back()->withErrors(['msg' => 'Your Reporting officer and HOD  Not Found']);

                }
                if(!empty($reportingmanagerid)) { 
                    // dd('vfdsgdsfg');
                    $reportingid = $reportingmanagerid->id;
                    $reporting_email = $reportingmanagerid->email;
                    $newadmintype = 4;
                    $status = 3;

                    DB::table('resource_approval')->insert(
                        ['user_id' => $userid, 'status' => $status, 'reporting_manager_id' => $reportingid1, 'resource_id' => $id, 'role' => $newadmintype]
                    );


                    $curr_date = date('d-m-Y');
                    $rid = DB::table('resources')->where('id', $id)->first();
                    $categoryid = $rid->category_id;
                    $track_id = $rid->track_id;
                    if($track_id == 1){
                        $track = 'TDP'; 
                    }else{
                        $track = 'MDP';
                    }
                    $subcategoryid = $rid->sub_resource_title;
                    $title = $rid->resource_title;
                    $cid = DB::table('categories')->where('id', $categoryid)->first();

                    $category_name = $cid->name;
                    $subcid = DB::table('sub_categories')->where('id', $subcategoryid)->first();

                    $sub_categories_name = $subcid->name;
                    $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                    $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                    $full_name = $ueid->first_name." ".$ueid->last_name;
                    $user_email = $ueid->email;
                    // $m = "<p>Dear,</p><br><p>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category".$category_name." , Sub Category ".$sub_categories_name." , Title  ".$title."  submited by " . $full_name . " on " . $curr_date . " for approval.</p><br><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP:5939</p>";

                    $m = "<p>Dear,<br>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.</p><br><p>With Regards <br>Vidyakosh Team <br>vidya.kosh@nic.in <br>IP:5939</p>";

                    // dd($m);
                    $subject = 'Request For approval external resource link for Vidyakosh';
                    $data = array(
                        'name' => $full_name,
                       // 'reporting_email' => $reporting_email,
                        'reporting_email' => 'manish.ranjan7466@supportgov.in',
                      //  'user_email' => 'vidya.kosh@nic.in',
                        'content' => $m,
                        'subject' => $subject
                    );

                    
                    // DB::table('emailcheck')->insert(
                    //     ['resource_id'=>$id, 'toemail' => $data['reporting_email'], 'ccemail' => $data['user_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]
                    // );

                        Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                        $message->to($data['reporting_email'])->subject('Request for approval of external resource link for Vidyakosh');
                           // $message->cc($data['user_email']);
                            $message->from("vidya.kosh@nic.in");
                        });
                } 


                else  if (!empty($rep_hodid)) { 
                    $rep_hod_id = $rep_hodid->id;
                    $rep_hod_email = $rep_hodid->email;

                    $newadmintype = 4;
                    $status = 3;
                    DB::table('resource_approval')->insert(
                        ['user_id' => $userid, 'status' => $status, 'reporting_manager_id' => $hodid1, 'resource_id' => $id, 'role' => $newadmintype]
                    );

                    $curr_date = date('d-m-Y');

                    $rid = DB::table('resources')->where('id', $id)->first();
                    $categoryid = $rid->category_id;
                    $subcategoryid = $rid->sub_resource_title;
                    $title = $rid->resource_title;
                    $track_id = $rid->track_id;
                    if($track_id == 1){
                        $track = 'TDP'; 
                    }else{
                        $track = 'MDP';
                    }

                    $cid = DB::table('categories')->where('id', $categoryid)->first();
                    $category_name = $cid->name;

                    $subcid = DB::table('sub_categories')->where('id', $subcategoryid)->first();
                    $sub_categories_name = $subcid->name;

                    $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                    $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                    $full_name = $ueid->first_name." ".$ueid->last_name;
                    $user_email = $ueid->email;

                    // $m = "<p>Dear,</p><br><p>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approval.</p><br><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP:5939</p>";

                    $m = "<p>Dear,<br>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.</p><br><p>With Regards <br>Vidyakosh Team <br>vidya.kosh@nic.in <br>IP:5939</p>";

                    $subject = 'Request For approval external resource link for Vidyakosh';

                    $data = array(
                        'name' => $full_name,
                      //  'reporting_email' => $rep_hod_email,
                        'reporting_email' => 'manish.ranjan7466@supportgov.in',
                      //  'user_email' => 'vidya.kosh@nic.in',
                        'content' => $m,
                        'subject' =>$subject
                    );
                    // DB::table('emailcheck')->insert(
                    //     ['resource_id'=>$id, 'toemail' => $data['reporting_email'], 'ccemail' => $data['user_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]
                    // );

                    Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                        $message->to($data['reporting_email'])->subject('Request for approval of external resource link for Vidyakosh');
                    //    $message->cc($data['user_email']);
                        $message->from("vidya.kosh@nic.in");
                    });
                }


                else {

                    $newadmintype = 4;
                    $status = 3;
                    DB::table('resource_approval')->insert(
                        ['user_id' => $userid, 'status' => $status, 'reporting_manager_id' => $userid, 'role' => $newadmintype]
                    );

                }
            }
            
        }else{
            $statecount = DB::table('user_details')->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('locations.parent_office_id', '!=', 0)
            ->select('user_details.user_id')
            ->where('user_details.user_id', $userid)->groupby('user_details.user_id')->count();
            // echo $statecount; die;
            if(auth()->user()->is_admin == 1) {
                $reportingmanagerid1 = DB::table('users')
                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                ->select('user_details.reportingmanager_id','user_details.hod_id')
                ->where('users.id', $userid)
                ->groupby('user_details.user_id')
                ->first();
                $reportingid1 = $reportingmanagerid1->reportingmanager_id;
                $rep_hod_id = $reportingmanagerid1->hod_id;   

                $reportingmanagerid = DB::table('users')
                ->where('users.emp_code', $reportingid1)
                ->first();

                $reportinghodid = DB::table('users')
                ->where('users.emp_code', $rep_hod_id)
                ->first();   

                if(empty($reportingmanagerid) && empty($reportinghodid)){

                //return back();
                    return Redirect::back()->withErrors(['msg' => 'Your Reporting officer and HOD  Not Found']);
                }
                if(!empty($reportingmanagerid)){
                    $reportingid = $reportingmanagerid->id;
                    $reporting_email = $reportingmanagerid->email;

                    $newadmintype = 4;
                    $status = 3;

                    DB::table('resource_approval')->insert([
                        'user_id' => $userid, 
                        'status' => $status, 
                        'reporting_manager_id' => $reportingid1,
                        'resource_id' => $id, 
                        'role' => $newadmintype
                    ]);

                    $curr_date = date('d-m-Y');

                    $rid = DB::table('resources')->where('id', $id)->first();
                    $categoryid = $rid->category_id;
                    $subcategoryid = $rid->sub_resource_title;
                    $title = $rid->resource_title;
                    $track_id = $rid->track_id;
                    if($track_id == 1){
                        $track = 'TDP'; 
                    }else{
                        $track = 'MDP';
                    }

                    $cid = DB::table('categories')->where('id', $categoryid)->first();
                    $category_name = $cid->name;

                    $subcid = DB::table('sub_categories')->where('id', $subcategoryid)->first();
                    $sub_categories_name = $subcid->name;

                    $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                    $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                    $full_name = $ueid->first_name." ".$ueid->last_name;
                    $user_email = $ueid->email;

                    // $m = "<p>Dear,</p><br><p>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title  ".$title."  submited by " . $full_name . " on " . $curr_date . " for approval.</p><br><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP:5939</p>";
                    $m = "<p>Dear,<br>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.</p><br><p>With Regards <br>Vidyakosh Team <br>vidya.kosh@nic.in <br>IP:5939</p>";

                    $subject = 'Request For approval external resource link for Vidyakosh';
                    $data = array(
                        'name' => $full_name,
                       // 'reporting_email' => $reporting_email,
                        'reporting_email' => 'manish.ranjan7466@supportgov.in',
                       // 'user_email' => 'vidya.kosh@nic.in',
                        'content' => $m,
                        'subject' => $subject
                    );
                    // DB::table('emailcheck')->insert(
                    //     ['resource_id'=>$id, 'toemail' => $data['reporting_email'], 'ccemail' => $data['user_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]
                    // );

                    Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                    $message->to($data['reporting_email'])->subject('Request for approval of external resource link for Vidyakosh');
                     //   $message->cc($data['user_email']);
                        $message->from("vidya.kosh@nic.in");
                    });
                }
                else if (!empty($reportinghodid)) {
                    $reportingid = $reportinghodid->id;
                    $reporting_email = $reportinghodid->email;

                    $newadmintype = 4;
                    $status = 3;

                    DB::table('resource_approval')->insert([
                        'user_id' => $userid, 
                        'status' => $status, 
                        'reportingmanager_id' => $rep_hod_id,
                        'resource_id' => $id,
                        'role' => $newadmintype
                    ]);

                    $curr_date = date('d-m-Y');

                    $rid = DB::table('resources')->where('id', $id)->first();
                    $categoryid = $rid->category_id;
                    $subcategoryid = $rid->sub_resource_title;
                    $title = $rid->resource_title;
                    $track_id = $rid->track_id;
                    if($track_id == 1){
                        $track = 'TDP'; 
                    }else{
                        $track = 'MDP';
                    }

                    $cid = DB::table('categories')->where('id', $categoryid)->first();
                    $category_name = $cid->name;

                    $subcid = DB::table('sub_categories')->where('id', $subcategoryid)->first();
                    $sub_categories_name = $subcid->name;

                    $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                    $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                    $full_name = $ueid->first_name." ".$ueid->last_name;
                    $user_email = $ueid->email;

                    // $m = "<p>Dear,</p><br><p>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approval.</p><br><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP:5939</p>";

                    $m = "<p>Dear,<br>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.</p><br><p>With Regards <br>Vidyakosh Team <br>vidya.kosh@nic.in <br>IP:5939</p>";

                    $subject = 'Request For approval external resource link for Vidyakosh';

                    $data = array(
                        'name' => $full_name,
                       // 'reporting_email' => $reporting_email,
                        'reporting_email' => 'manish.ranjan7466@supportgov.in',
                      //  'user_email' => 'vidya.kosh@nic.in',
                        'content' => $m,
                        'subject' => $subject
                    );

                    // DB::table('emailcheck')->insert(
                    //     ['resource_id'=>$id,'toemail' => $data['reporting_email'], 'ccemail' => $data['user_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]
                    // );
                    Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                        $message->to($data['reporting_email'])->subject('Request for approval of external resource link for Vidyakosh');
                    //    $message->cc($data['user_email']);
                        $message->from("vidya.kosh@nic.in");
                    });
                }
                else
                {
                    $newadmintype = 4;
                    $status = 3;
                    DB::table('resource_approval')->insert([
                        'user_id' => $userid, 
                        'status' => $status,
                        'reporting_manager_id' => $userid, 
                        'resource_id' => $id,
                        'role' => $newadmintype
                    ]);
                }
            }
            elseif($statecount > 0 ){       
                $siocount =  DB::table('users')
                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                ->where('user_details.hog_id', $userempcode)
                ->where('user_details.hod_id', $userempcode)
                ->where('user_details.user_id', $userid)
                ->groupby('user_details.user_id')->get();
                foreach ($siocount as $u) {
                    $officeid = $u->office_id;
                }
                $siocount = count($siocount);
                if ($siocount > 0) {
                    $user_s = DB::table('users')->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->join('user_tracks', 'user_tracks.user_id', '=', 'user_details.user_id')
                    // ->join('crttrainings', 'user_tracks.track_id', '=', 'crttrainings.track_id')
                    ->where('locations.parent_office_id', '!=', 0)->where('users.active', '1')
                                ->where('users.is_admin', '1') //->where('user_tracks.track_id', $usertrack->track_id)
                                ->select('users.id', 'users.email')->where('user_details.office_id', $officeid)
                                ->groupby('user_details.user_id')
                                ->first();


                    $state_email = $user_s->email;
                    $newadmintype = 3;
                    DB::table('resource_approval')->insert([
                        'user_id' => $userid, 
                        'status' => '3', 
                        'reporting_manager_id' => $reportingid,
                        'resource_id' => $id,
                        'role_id' => $newadmintype
                    ]); 

                    $curr_date = date('d-m-Y');
                    $rid = DB::table('resources')->where('id', $id)->first();
                    $categoryid = $rid->category_id;
                    $subcategoryid = $rid->sub_resource_title;
                    $title = $rid->resource_title;
                    $track_id = $rid->track_id;
                    if($track_id == 1){
                        $track = 'TDP'; 
                    }else{
                        $track = 'MDP';
                    }

                    $cid = DB::table('categories')->where('id', $categoryid)->first();
                    $category_name = $cid->name;

                    $subcid = DB::table('sub_categories')->where('id', $subcategoryid)->first();
                    $sub_categories_name = $subcid->name;

                    $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                    $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                    $full_name = $ueid->first_name." ".$ueid->last_name;
                    $user_email = $ueid->email;

                    // $m = "<p>Dear,</p><br><p>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title  ".$title."  submited by " . $full_name . " on " . $curr_date . " for approval.</p><br><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP:5939</p>";
                    $m = "<p>Dear,<br>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.</p><br><p>With Regards <br>Vidyakosh Team <br>vidya.kosh@nic.in <br>IP:5939</p>";

                    $subject = 'Request For approval external resource link for Vidyakosh';
                    $data = array(
                        'name' => $full_name,
                       // 'state_email' => $state_email,
                        'state_email' => 'manish.ranjan7466@supportgov.in',
                      //  'user_email' => 'vidya.kosh@nic.in',
                        'content' => $m,
                        'subject' =>$subject
                    );
                    // DB::table('emailcheck')->insert(
                    //     ['resource_id'=>$id,'toemail' => $data['state_email'], 'ccemail' => $data['user_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]
                    // );
                    Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                    $message->to($data['state_email'])->subject('Request for approval of external resource link for Vidyakosh');
                //    $message->cc($data['user_email']);
                    $message->from("vidya.kosh@nic.in");
                     });
                    }
                    else{
                        $reportingmanagerid1 = DB::table('users')
                        ->join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->select('user_details.reportingmanager_id','user_details.hod_id')
                        ->where('users.id', $userid)
                        ->groupby('user_details.user_id')
                        ->first();

                        $reportingid1 = $reportingmanagerid1->reportingmanager_id;
                        $rep_hod_id1 = $reportingmanagerid1->hod_id;

                        $reportingmanagerid = DB::table('users')
                        ->where('users.emp_code', $reportingid1)
                        ->first();
                        $reportinghodid = DB::table('users')
                        ->where('users.emp_code', $rep_hod_id1)
                        ->first();
                        // echo"<pre>";
                        // print_r($reportinghodid); die;

                        if (empty($reportingmanagerid) && empty($reportinghodid)) {

                            return Redirect::back()->withErrors(['msg' => 'Your Reporting officer and HOD  Not Found']);
                        }

                if(!empty($reportingmanagerid)){
                    $reportingid = $reportingmanagerid->id;
                    $reporting_email = $reportingmanagerid->email;
                    $newadmintype = 4;
                    $status = 3;

                    DB::table('resource_approval')->insert([
                        'user_id' => $userid, 
                        'status' => $status,
                        'reporting_manager_id' => $reportingid1,
                        'resource_id' => $id,
                        'role' => $newadmintype
                    ]);

                    $curr_date = date('d-m-Y');
                    $rid = DB::table('resources')->where('id', $id)->first();
                    $categoryid = $rid->category_id;
                    $subcategoryid = $rid->sub_resource_title;
                    $title = $rid->resource_title;
                    $track_id = $rid->track_id;
                    if($track_id == 1){
                        $track = 'TDP'; 
                    }else{
                        $track = 'MDP';
                    }

                    $cid = DB::table('categories')->where('id', $categoryid)->first();
                    $category_name = $cid->name;

                    $subcid = DB::table('sub_categories')->where('id', $subcategoryid)->first();
                    $sub_categories_name = $subcid->name;

                    $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                    $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                    $full_name = $ueid->first_name." ".$ueid->last_name;
                    $user_email = $ueid->email;

                    // $m = "<p>Dear,</p><br><p>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approval.</p><br><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP:5939</p>";

                    $m = "<p>Dear,<br>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.</p><br><p>With Regards <br>Vidyakosh Team <br>vidya.kosh@nic.in <br>IP:5939</p>";

                    $subject = 'Request For approval external resource link for Vidyakosh';

                    $data = array(
                        'name' => $full_name,
                       // 'reporting_email' => $reporting_email,
                        'reporting_email' => 'manish.ranjan7466@supportgov.in',
                     //   'user_email' => 'vidya.kosh@nic.in',
                        'content' => $m,
                        'subject' => $subject
                    );

// DB::table('emailcheck')->insert(
//         ['resource_id'=>$id, 'toemail' => $data['reporting_email'], 'ccemail' => $data['user_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]
//     );
                     Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                     $message->to($data['reporting_email'])->subject('Request for approval of external resource link for Vidyakosh');
                  //   $message->cc($data['user_email']);
                     $message->from("vidya.kosh@nic.in");
                     });
                }

                else  if(!empty($reportinghodid)) {                      
                    $reportingid = $reportinghodid->id;
                    $reporting_email = $reportinghodid->email;
                    $newadmintype = 4;
                    $status = 3;

                    DB::table('resource_approval')->insert([
                        'user_id' => $userid, 
                        'status' => $status,
                        'resource_id' => $id,
                        'reporting_manager_id' => $rep_hod_id1,
                        'role' => $newadmintype
                    ]);

                    $curr_date = date('d-m-Y');
                    $rid = DB::table('resources')->where('id', $id)->first();
                    $categoryid = $rid->category_id;
                    $subcategoryid = $rid->sub_resource_title;
                    $title = $rid->resource_title;
                    $track_id = $rid->track_id;
                    if($track_id == 1){
                        $track = 'TDP'; 
                    }else{
                        $track = 'MDP';
                    }

                    $cid = DB::table('categories')->where('id', $categoryid)->first();
                    $category_name = $cid->name;

                    $subcid = DB::table('sub_categories')->where('id', $subcategoryid)->first();
                    $sub_categories_name = $subcid->name;

                    $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                    $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                    $full_name = $ueid->first_name." ".$ueid->last_name;
                    $user_email = $ueid->email;

                    // $m = "<p>Dear,</p><br><p>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approval.</p><br><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP:5939</p>";

                    $m = "<p>Dear,<br>Sir/Ma'am</p><br><p>External resource request on track ".$track."- Category ".$category_name." , Sub Category ".$sub_categories_name." , Title ".$title."  submited by " . $full_name . " on " . $curr_date . " for approvals.</p><br><p>With Regards <br>Vidyakosh Team <br>vidya.kosh@nic.in <br>IP:5939</p>";

                    $subject = 'Request For approval external resource link for Vidyakosh';
                    $data = array(
                        'name' => $full_name,
                      //  'reporting_email' => $reporting_email,
                        'reporting_email' => 'manish.ranjan7466@supportgov.in',
                       // 'user_email' => 'vidya.kosh@nic.in',
                        'content' => $m,
                        'subject' => $subject
                    );


        // DB::table('emailcheck')->insert(
        //     ['resource_id'=>$id,'toemail' => $data['reporting_email'], 'ccemail' => $data['user_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]);
            Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                $message->to($data['reporting_email'])->subject('Request for approval of external resource link for Vidyakosh');
               // $message->cc($data['user_email']);
                $message->from("vidya.kosh@nic.in");
            });
                }
                else {
                    // dd('fsdfdsfsdf');
                    $newadmintype = 4;
                    $status = 3;
                    DB::table('resource_approval')->insert([
                        'user_id' => $userid, 
                        'status' => $status, 
                        'reporting_manager_id' => $userid, 
                        'role' => $newadmintype
                    ]);
                }

            }
        }
    }

    return redirect()->route('admin.resources.index')->withFlashSuccess(trans('alerts.backend.general.created'));

}

//////////////////////////////////////////////////////////////////////////////////////////
public function categoryFilter($id)
{
    $id = base64_decode($id);
    $categorytrack = DB::table('categories')->where('status', '=', '1')->where('track_id', '=', $id)->select('id','name')->get();

    $catgorylistid =array();
    $catgorylistname =array();
    $catgorylist = array();
    foreach ($categorytrack as $value) {
        $catgorylistid[]=base64_encode($value->id);
        $catgorylistname[]=$value->name;
    }
    $catgorylist = array_combine($catgorylistid,$catgorylistname);

    return json_encode($catgorylist);
}
public function SubcategoryFilter($id)
{
    $id = base64_decode($id);
    $subcategorytrack = DB::table('sub_categories')->where('status', '=', '1')->where('cat_id', '=', $id)->select('id','name')->get();

    $subcatgorylistid =array();
    $subcatgorylistname =array();
    $subcatgorylist = array();
    foreach ($subcategorytrack as $value) {
        $subcatgorylistid[]=base64_encode($value->id);
        $subcatgorylistname[]=$value->name;
    }
    $subcatgorylist = array_combine($subcatgorylistid,$subcatgorylistname);

    return json_encode($subcatgorylist);
}
//unpublish Designations//////////////////////////////////////////////////////////////////////////////////

    public function unpublish($id)
    { 
       $repcount = DB::table('user_details')->where('reportingmanager_id', auth()->user()->id)->count();
            if ($repcount>0 || auth()->user()->is_admin == 1) 
            {
                DB::table('resource_approval')
                ->where('resource_id', $id)
                ->update(['status' => '0','reporting_manager_id' => auth()->user()->id, 'updated_at' => date("Y-m-d h:i:s")]);


                $rid = DB::table('resources')->where('id', $id)->first();
                $categoryid = $rid->category_id; 
                $cid = DB::table('categories')->where('id', $categoryid)->first();
                $uid = DB::table('users')->where('id', auth()->user()->id)->first();

                $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                $m="<p>Your request has been <b>Rejected</b> by <b>".$uid->first_name." ".$uid->last_name."</b>.</p>
                <p><b>Title : </b>".$rid->resource_title."</p>
                <p><b>Request Date : </b>".date("d-m-Y", strtotime($rid->created_at))."</p>
                <p><b>Category : </b>".$cid->name."</p>";

                $contactName = $ueid->first_name." ".$ueid->last_name;
                $emailid = $ueid->email;
                $data = array(
                    'name'=>$contactName, 
                    'email'=>$emailid,
                    'content' => $m
                );

                Mail::send('backend.email.resourseemail', $data, function($message) use ($data)
                {
                    $message->to($data['email'])->subject( 'External Resources Rejected' );
                    $message->from("vidya.kosh@nic.in");
                });

                return redirect()->route('admin.resources.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
            } 
            else
            {
                return redirect()->route('admin.resources.index')->withFlashSuccess(trans('alerts.backend.general.un_authorized'));
            }
    }

//////////////////////////////////////////////////////////////////////////////publish Designations 
    public function publish($id)
    {
        $repcount = DB::table('user_details')->where('reportingmanager_id', auth()->user()->id)->count();
        if ($repcount>0 || auth()->user()->is_admin == 1) {
            $status=1;


            $rid = DB::table('resource_approval')->where('resource_id', $id)->first();

            $userid = $rid->reporting_manager_id; 

            $studentdetail1  = Userdetail::where('user_details.user_id', auth()->user()->id)->first();
            $rep = $studentdetail1->reportingmanager_id;

            $studentdetail  = Userdetail::join('designations','designations.id','=','user_details.designation_id')
            ->where('designations.parent_designation_id', '0')
            ->where('user_details.user_id', $rep)->get();

            if(count($studentdetail)>0){
                $user_s=DB::table('user_details')
                ->join('locations','locations.id','=','user_details.office_id')
                ->join('user_tracks','user_tracks.user_id','=','user_details.user_id')
                ->where('locations.parent_office_id', '0')
                ->where('user_details.default_profile', '1')
                ->select('user_details.user_id')
                ->limit('1')->first();

                $reportingmanagerid = $user_s->user_id;
            }else{
                $reportingmanagerid = $rep;
            } 


            $stateadmin = DB::table('users')
            ->join('user_details','users.id','=','user_details.user_id')
            ->join('locations','locations.id','=','user_details.office_id')
            ->where('users.id',$userid)->where('users.is_admin','1')
            ->get();
            if(count($stateadmin)>0){
                $officeLocation=$stateadmin[0]->parent_office_id;
            }else{
                $officeLocation='';
            }                

            if(auth()->user()->is_admin == 1 && $officeLocation == 0){
                $user_s=DB::table('user_details')
                ->join('locations','locations.id','=','user_details.office_id')
                ->join('user_tracks','user_tracks.user_id','=','user_details.user_id')
                ->where('locations.parent_office_id', '0')
                ->where('user_details.default_profile', '1')
                ->select('user_details.user_id')
                ->limit('1')->first();

                DB::table('resource_approval')
                ->where('resource_id', $id)
                ->update(['status' => '1','updated_at' => date("Y-m-d h:i:s")]);

                DB::table('resource_history')->insert(
                    ['resource_id' => $id, 'reporting_manager_id' => $user_s->user_id, 'status' => '1']);    

                $rid = DB::table('resources')->where('id', $id)->first();
                $categoryid = $rid->category_id; 
                $cid = DB::table('categories')->where('id', $categoryid)->first();
                $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                $m="<p>Your request has been <b>Approved</b> by <b>".$uid->first_name." ".$uid->last_name."</b>.</p>
                <p><b>Title : </b>".$rid->resource_title."</p>
                <p><b>Request Date : </b>".date("d-m-Y", strtotime($rid->created_at))."</p>
                <p><b>Category : </b>".$cid->name."</p>";

                $contactName = $ueid->first_name." ".$ueid->last_name;
                $emailid = $ueid->email;
                $data = array(
                    'name'=>$contactName, 
                    'email'=>$emailid,
                    'content' => $m
                );

                Mail::send('backend.email.resourseemail', $data, function($message) use ($data)
                {
                    $message->to($data['email'])->subject( 'External Resources Approved' );
                    $message->from("vidya.kosh@nic.in");
                });

            }else{

                if($userid!=$reportingmanagerid){

                    $user_s=DB::table('user_details')
                    ->join('locations','locations.id','=','user_details.office_id')
                    ->join('user_tracks','user_tracks.user_id','=','user_details.user_id')
                    ->where('locations.parent_office_id', '0')
                    ->where('user_details.default_profile', '1')
                    ->select('user_details.user_id')
                    ->limit('1')->first();


                    DB::table('resource_approval')
                    ->where('resource_id', $id)
                    ->update(['status' => '2','reporting_manager_id' => $reportingmanagerid, 'updated_at' => date("Y-m-d h:i:s")]);

                    DB::table('resource_history')->insert(
                        ['resource_id' => $id, 'reporting_manager_id' => $userid, 'status' => '1']);


                    $rid = DB::table('resources')->where('id', $id)->first();
                    $categoryid = $rid->category_id; 
                    $cid = DB::table('categories')->where('id', $categoryid)->first();
                    $uid = DB::table('users')->where('id', auth()->user()->id)->first();

                    $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                    $m="<p>Your request has been <b>Approved</b> by <b>".$uid->first_name." ".$uid->last_name."</b>.</p>
                    <p><b>Title : </b>".$rid->resource_title."</p>
                    <p><b>Request Date : </b>".date("d-m-Y", strtotime($rid->created_at))."</p>
                    <p><b>Category : </b>".$cid->name."</p>";

                    $contactName = $ueid->first_name." ".$ueid->last_name;
                    $emailid = $ueid->email;
                    $data = array(
                        'name'=>$contactName, 
                        'email'=>$emailid,
                        'content' => $m
                    );

                    Mail::send('backend.email.resourseemail', $data, function($message) use ($data)
                    {
                        $message->to($data['email'])->subject( 'External Resources Approved' );
                        $message->from("vidya.kosh@nic.in");
                    });


                }elseif($userid==$reportingmanagerid){

                    $user_s=DB::table('user_details')
                    ->join('locations','locations.id','=','user_details.office_id')
                    ->join('user_tracks','user_tracks.user_id','=','user_details.user_id')
                    ->where('locations.parent_office_id', '0')
                    ->where('user_details.default_profile', '1')
                    ->select('user_details.user_id')
                    ->limit('1')->first();


                    DB::table('resource_approval')
                    ->where('resource_id', $id)
                    ->update(['status' => '2','reporting_manager_id' => $user_s->user_id, 'updated_at' => date("Y-m-d h:i:s")]);

                    DB::table('resource_history')->insert(
                        ['resource_id' => $id, 'reporting_manager_id' => $userid, 'status' => '1']);


                    $rid = DB::table('resources')->where('id', $id)->first();
                    $categoryid = $rid->category_id; 
                    $cid = DB::table('categories')->where('id', $categoryid)->first();
                    $uid = DB::table('users')->where('id', auth()->user()->id)->first();

                    $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                    $m="<p>Your request has been <b>Approved</b> by <b>".$uid->first_name." ".$uid->last_name."</b>.</p>
                    <p><b>Title : </b>".$rid->resource_title."</p>
                    <p><b>Request Date : </b>".date("d-m-Y", strtotime($rid->created_at))."</p>
                    <p><b>Category : </b>".$cid->name."</p>";

                    $contactName = $ueid->first_name." ".$ueid->last_name;
                    $emailid = $ueid->email;
                    $data = array(
                        'name'=>$contactName, 
                        'email'=>$emailid,
                        'content' => $m
                    );

                    Mail::send('backend.email.resourseemail', $data, function($message) use ($data)
                    {
                        $message->to($data['email'])->subject( 'External Resources Approved' );
                        $message->from("vidya.kosh@nic.in");
                    });

                }else{

                    DB::table('resource_approval')
                    ->where('resource_id', $id)
                    ->update(['status' => '2', 'reporting_manager_id' => $reportingmanagerid, 'updated_at' => date("Y-m-d h:i:s")]);

                    DB::table('resource_history')->insert(
                        ['resource_id' => $id, 'reporting_manager_id' => $userid, 'status' => '1']); 

                    $rid = DB::table('resources')->where('id', $id)->first();
                    $categoryid = $rid->category_id; 
                    $cid = DB::table('categories')->where('id', $categoryid)->first();
                    $uid = DB::table('users')->where('id', auth()->user()->id)->first();

                    $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                    $m="<p>Your request has been <b>Approved</b> by <b>".$uid->first_name." ".$uid->last_name."</b>.</p>
                    <p><b>Title : </b>".$rid->resource_title."</p>
                    <p><b>Request Date : </b>".date("d-m-Y", strtotime($rid->created_at))."</p>
                    <p><b>Category : </b>".$cid->name."</p>";

                    $contactName = $ueid->first_name." ".$ueid->last_name;
                    $emailid = $ueid->email;
                    $data = array(
                        'name'=>$contactName, 
                        'email'=>$emailid,
                        'content' => $m
                    );

                    Mail::send('backend.email.resourseemail', $data, function($message) use ($data)
                    {
                        $message->to($data['email'])->subject( 'External Resources Approved' );
                        $message->from("vidya.kosh@nic.in");
                    });

                }
            }

            return redirect()->route('admin.resources.pendingapproval')->withFlashSuccess(trans('alerts.backend.general.updated'));
        } else {
            return redirect()->route('admin.resources.index')->withFlashSuccess(trans('alerts.backend.general.un_authorized'));
        }
    }

    public function reject(Request $request)
    {            $id=$request->id;
                $remarks=$request->remarks;
               $admintype=$request->admintype;
                if($admintype == 4)
        {
            $repcount = DB::table('user_details')->where('reportingmanager_id', auth()->user()->emp_code)->count();
            if ($repcount>0 ) 
            {
                DB::table('resource_approval')
                    ->where('resource_id', $id)
                    ->update([
                        'status' => '2',
                        'repstatus'=>'10',
                        'role' => $admintype,
                        'remarksbyrepofficer' =>$remarks,
                        'reporting_manager_id' => auth()->user()->emp_code, 
                        'updated_at' => date("Y-m-d h:i:s")
                    ]);

                DB::table('resource_history')
                    ->insert([
                        'resource_id' => $id, 
                        'reporting_manager_id' => auth()->user()->emp_code, 
                        'status' => '2',
                        'remarks' =>$remarks,
                        'role' => $admintype, 
                        'created_date' => date("Y-m-d h:i:s")
                    ]);


                    $curr_date = date('d-m-Y');
                    $rid = DB::table('resources')->where('id', $id)->first();
                    $categoryid = $rid->category_id;
                    $cid = DB::table('categories')->where('id', $categoryid)->first();
                    $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                    $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                    $full_name = $ueid->first_name." ".$ueid->last_name;
                    $user_email = $ueid->email;

                    $m = "<p>Dear,<br>".$full_name."<br></p><p>Your request has been rejected  by  your reporting officer on " . $curr_date . ".</p><br><br><p>With Regards<br>Vidyakosh Team<br>vidya.kosh@nic.in<br>IP:5939</p>";
                    $subject = 'External resource request rejected';
                    $data = array(
                        'name' => $full_name,
                    //    'reporting_email' => 'vidya.kosh@nic.in',
                        // 'user_email' => $user_email,
                        'user_email' => '78muzammil95@gmail.com',
                        'content' => $m,
                        'subject' =>$subject
                    );
                    // DB::table('emailcheck')->insert(
                    //     ['resource_id'=>$id,'toemail' => $data['user_email'], 'ccemail' => $data['reporting_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]);


                    Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                        $message->to($data['user_email'])->subject('External resource request rejected');
                   //     $message->cc($data['reporting_email']);
                        $message->from("vidya.kosh@nic.in");
                    });
               
/*email parts start*/

            }
        }
        else if($admintype == 3)
        {
            DB::table('resource_approval')
                ->where('resource_id', $id)
                ->update([
                    'status' => '2',
                    'repstatus'=>'10',
                    'role' => $admintype,
                    'remarksbyadmin' =>$remarks,
                    'reporting_manager_id' => auth()->user()->emp_code, 
                    'updated_at' => date("Y-m-d h:i:s")
                ]);

            DB::table('resource_history')
                ->insert([
                    'resource_id' => $id, 
                    'reporting_manager_id' => auth()->user()->emp_code, 
                    'status' => '2',
                    'remarks' =>$remarks,
                    'role' => $admintype, 
                    'created_date' => date("Y-m-d h:i:s")
                ]);
                // dd('dsbfjh');
                    $resource = DB::table('resource_history')->where('resource_id',$id)->where('role','=',4)->select('reporting_manager_id')->first();
                   // dd($resource->reporting_manager_id);
                    $repo_offi_email = DB::table('users')->select('email','first_name','last_name')->where('emp_code',$resource->reporting_manager_id)->first();
                    $full_state_name = DB::table('users')->select('first_name','last_name')->where('emp_code',auth()->user()->emp_code)->first();
                    $reporting_email =  $repo_offi_email->email;
                    $full_state_admin_name =  $full_state_name->first_name." ".$full_state_name->last_name;
                    // dd($full_state_admin_name);
                    $curr_date = date('d-m-Y');
                    $rid = DB::table('resources')->where('id', $id)->first();
                    $categoryid = $rid->category_id;
                    $cid = DB::table('categories')->where('id', $categoryid)->first();
                    $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                    $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                    $full_name = $ueid->first_name." ".$ueid->last_name;
                    $user_email = $ueid->email;

                    $m = "<p>Dear,<br>".$full_name."<br></p><p>Your request has been rejected  by  your state admin <b>".$full_state_admin_name." </b>  on " . $curr_date . ".</p><br><p>With Regards<br>Vidyakosh Team<br>vidya.kosh@nic.in<br>IP:5939</p>";


                    
                    $subject = 'External resource request rejected';
                    $data = array(
                        'name' => $full_name,
                     //   'reporting_email' =>$reporting_email,
                        'reporting_email' =>'manish.ranjan7466@supportgov.in',
                        // 'user_email' => $user_email,
                        'user_email' => '78muzammil95@gmail.com',
                        'content' => $m,
                        'subject' => $subject
                    );
                    // DB::table('emailcheck')->insert(
                    //     ['resource_id'=>$id,'toemail' => $data['user_email'], 'ccemail' => $data['reporting_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]);

                    Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                        $message->to($data['user_email'])->subject('External resource request rejected');
                        $message->cc($data['reporting_email']);
                        $message->from("vidya.kosh@nic.in");
                    });

        }
        else
        {
            DB::table('resource_approval')
                ->where('resource_id', $id)
                ->update([
                    'status' => '2',
                    'repstatus'=>'10',
                    'role' => $admintype,
                    'remarksbyhq' =>$remarks,
                    'reporting_manager_id' => auth()->user()->emp_code, 
                    'updated_at' => date("Y-m-d h:i:s")
                ]);

            DB::table('resource_history')
                ->insert([
                    'resource_id' => $id, 
                    'reporting_manager_id' => auth()->user()->emp_code, 
                    'status' => '2',
                    'remarks' =>$remarks,
                    'role' => $admintype, 
                    'created_date' => date("Y-m-d h:i:s")
                ]);


                $resource = DB::table('resource_history')->where('resource_id',$id)->where('role','=',3)->select('reporting_manager_id')->first();
                // dd($resource);
                if(!empty($resource)){
                    $stateEmail = DB::table('users')->select('email')->where('emp_code',$resource->reporting_manager_id)->first();
                    $state_email = $stateEmail->email;
                }else{
                     $resource = DB::table('resource_history')->where('resource_id',$id)->where('role','=',4)->select('reporting_manager_id')->first();
                    $stateEmail = DB::table('users')->select('email')->where('emp_code',$resource->reporting_manager_id)->first();
                    $state_email = $stateEmail->email;

                }


                $curr_date = date('d-m-Y');
                $rid = DB::table('resources')->where('id', $id)->first();
                $categoryid = $rid->category_id;
                $cid = DB::table('categories')->where('id', $categoryid)->first();
                $uid = DB::table('users')->where('id', auth()->user()->id)->first();
                $ueid = DB::table('users')->where('id', $rid->user_id)->first();

                $full_name = $ueid->first_name." ".$ueid->last_name;
                $user_email = $ueid->email;

                $m = "<p>Sir/Ma'am<br>".$full_name."<br></p><p>Your request has been rejected  by  your HQ admin on " . $curr_date . ".</p><br><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP:5939</p>";
                $subject = 'Request For approval external resource link for Vidyakosh';

                $data = array(
                    'name' => $full_name,
                  //  'state_email' =>$state_email,
                    'state_email' =>'manish.ranjan7466@supportgov.in',
                    // 'user_email' => $user_email,
                    'user_email' => '78muzammil95@gmail.com',
                    'content' => $m,
                    'subject' => $subject
                );
                // DB::table('emailcheck')->insert(
                //     ['resource_id'=>$id,'toemail' => $data['user_email'], 'ccemail' => $data['state_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]);

                Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                        $message->to($data['user_email'])->subject('External resource request rejected');
                        $message->cc($data['state_email']);
                        $message->from("vidya.kosh@nic.in");
                    });
        }
                     return json_encode(true);

    }

    public function submitressuggestion()
    {
        $department_id = 0;
        $resources="";
        $userdetail  = DB::table('user_details')->where('user_id', Auth::user()->id)->first();
        $resourcetrack = DB::table('tracks')->where('status', '=', '1')->where('department_id', '=', $userdetail->department_id)->pluck('name', 'id')->prepend('Please select', '');
        $resourcecat = array("Please Select");
        return view('backend.resources.submitsuggestion', compact('resources', 'resourcecat', 'resourcetrack'));
    }

    public function statuschange($id,$remarks)
    {
        $repcount = DB::table('user_details')->where('reportingmanager_id', auth()->user()->emp_code)->count();
        if ($repcount>0) 
        {
            $sqlforrepmgr  = Userdetail::where('user_details.user_id', auth()->user()->id)->first();
            $reportingmanagerid = $sqlforrepmgr->reportingmanager_id;

            DB::table('resource_approval')
            ->where('resource_id', $id)
            ->update(['status' => '3','repstatus'=>'3','remarksbyrepofficer' =>$remarks ,'reporting_manager_id' => auth()->user()->emp_code, 'updated_at' => date("Y-m-d h:i:s")]);

            DB::table('resource_history')->insert(
                ['resource_id' => $id, 'reporting_manager_id' => auth()->user()->emp_code, 'status' => '1','remarks' =>$remarks,'created_date' => date("Y-m-d h:i:s")]);

            return redirect()->route('admin.resources.pendingapproval')->withFlashSuccess(trans('alerts.backend.general.updated'));
        }
        if(auth()->user()->id==200)
        {
            DB::table('resource_approval')
            ->where('resource_id', $id)
            ->update(['status' => '1','admincode' => auth()->user()->emp_code,'tdpadminstatus'=>'1','remarksbyadmin' =>$remarks]);
            
            DB::table('resources')
            ->where('id', $id)
            ->update(['published' => '1', 'updated_at' => date("Y-m-d h:i:s")]);

            DB::table('resource_history')->insert(
                ['resource_id' => $id, 'reporting_manager_id' => auth()->user()->emp_code, 'status' => '1','remarks' =>$remarks,'created_date' => date("Y-m-d h:i:s")]);

            return redirect()->route('admin.resources.pendingapproval')->withFlashSuccess(trans('alerts.backend.general.updated'));

        }
        else 
        {
            return redirect()->route('admin.resources.index')->withFlashSuccess(trans('alerts.backend.general.un_authorized'));
        }
    }

    public function crtDetailsFilter1805workingcose($id)
    {
        $empcodedetails = DB::table('resource_history')
        ->select('reporting_manager_id')
        ->where('resource_id',$id)
        ->orderBy('id','desc')
        ->first();

        $resources = DB::table('resources')
        ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
        ->select('resources.id', 'resources.published','resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','remarksbyrepofficer','remarksbyadmin','resource_approval.status as status','resource_approval.updated_at as raudate','resources.updated_at as rudate','tdpadminstatus','repstatus','reporting_manager_id','admincode')

        ->where('resources.id',$id)->first();

        $repname = DB::table('digital_user_details')
        ->select('emp_title' , 'fullname')
        ->where('empcode',$resources->reporting_manager_id)->first();

        $admincode = DB::table('digital_user_details')
        ->select('emp_title' , 'fullname')
        ->where('empcode',$resources->admincode)->first();

        $repoffname=$repname->emp_title.' '.$repname->fullname;

        $agendaHtml = "";
        $agendaHtml .= '<table class="table table-bordered table-striped">
        <thead style=" background-color: #EEBEB0;">
        <tr>
        <td>Sr No.</td>
        <td>Officer</td>
        <td>Status</td>
        <td>Remarks</td>
        <td>Date</td>
        </tr>
        <thead>';    

        $agendaHtml .= '
        <tbody>
        <tr>
        <td>1</td>
        <td>'.$repoffname.'</td><td>';
        if($resources->repstatus==3){
            $agendaHtml .= 'Approved';

        }
        if($resources->repstatus==10 ){

            $agendaHtml .= 'Rejected';

        }
        if($resources->status==2){
            $agendaHtml .= 'Pending';

        }  
        $agendaHtml .= '</td>         
        <td>'.$resources->remarksbyrepofficer.'</td>
        <td>'.$resources->raudate.'</td>

        </tr>
        ';
        if($resources->tdpadminstatus!=null || $resources->repstatus==3 || $resources->repstatus==01)
        {
            $agendaHtml .= '

            <tr>
            <td>2</td>
            <td>TDP Admin</td><td>';
            if($resources->tdpadminstatus==1)
            {
              $agendaHtml .= 'Approved';

            }
            if($resources->tdpadminstatus==10 )
            {
                $agendaHtml .= 'Rejected';
            }
            if($resources->status==3){
                $agendaHtml .= 'Pending';

            }  
            $agendaHtml .= '</td>         
            <td>'.$resources->remarksbyadmin.'</td>
            <td>'.$resources->rudate.'</td>

            </tr>
            ';
        }

        $agendaHtml .= '</tbody></table>';
        $returnArr['agenda'] = $agendaHtml;

        return json_encode($returnArr, TRUE);
    }
    public function tracksuggestionview()
    {    
      return view('backend.resources.tracksuggestion');
    }    
    public function tracksuggestion(Request $request)
    {   
        $suggests = DB::table('resources')
        ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
        ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
        ->leftjoin('users', 'users.id', '=', 'resources.user_id')
        ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
        ->select('resources.id', 'resources.published', 'tracks.name as track', 'categories.name as category',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype', 'resources.suggested_link','resource_approval.remarksbyrepofficer','resource_approval.remarksbyadmin','resource_approval.remarksbyhq','resource_approval.status','resource_approval.role')
        ->where('resource_approval.user_id', auth()->user()->id)
        ->get();

        $trainingArr = array();
        $cnt = 0;
        foreach ($suggests as $key => $value){
            $trArr = array();
            $trArr['sno']=$key+1;
            $trArr['id'] = $value->id;
            $trArr['track'] = $value->track;
            $trArr['category'] = $value->category;
            $trArr['first_name'] =  $value->first_name;
            $trArr['resource_title'] =  $value->resource_title;
            $trArr['suggested_link'] =  $value->suggested_link;
            $trArr['remarksbyrepofficer'] =  $value->remarksbyrepofficer;
            $trArr['remarksbyadmin'] =  $value->remarksbyadmin;
            $trArr['remarksbyhq'] =  $value->remarksbyhq;
            $trArr['status'] =  $value->status;
            $trArr['resourcetype'] =  $value->resourcetype;
            $trArr['role'] =  $value->role;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $suggests = collect($trainingArr);
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($suggests)        

        ->addColumn('resourcetype', function ($q) use ($has_publish,$has_unpublish, $request) {            
            $view = "";
                if($q->resourcetype == 2)
                {
                    $resourcelink = view('backend.datatable.action-document')
                    ->with(['route' => $q->suggested_link])
                    ->render();
                    $view .= $resourcelink;
                }
                else
                {
                     $resourcelink = view('backend.datatable.action-video')
                     ->with(['route' => $q->suggested_link])
                     ->render();
                     $view .= $resourcelink;        
                }
            return $view;
        })
        ->addColumn('actions', function ($q) use ($has_publish,$has_unpublish, $request) {
            if($q->status ==3 && $q->role==4)
            {
                $has_publish='<button  type="button" class="btn btn-xs btn-success  mr-1" onclick="viewdetailsedit('.$q->id.')" data-toggle="modal" data-target="#editSuggestion" data-toggle="tooltip" data-placement="bottom" title="Edit"><i class="fas fa-edit"></i></button>';

                $has_publish.='<button  class="btn  btn-xs btn-danger btn-delete mr-1" data-toggle="tooltip" data-placement="bottom" title="Delete" onclick="viewdetaildelete('.$q->id.')"><i class="fas fa-trash"></i></button>';

                $has_publish.='<button  class="btn btn-xs btn-primary" data-toggle="modal" data-toggle="tooltip" data-placement="bottom" title="Pending To Reporting Officer" data-target="#panding_reporting_statusModal" onclick="pendingstatus_reporting_offi('.$q->id.')" ><b>Pending To Reporting Officer</b></a>';

            }
            elseif($q->status == 1 && $q->role== 2){
                $has_publish='<button  class="btn btn-xs btn-success mb-1" data-toggle="modal"data-toggle="tooltip" data-placement="bottom" title="Approved"  data-target="#approvedModal" onclick="approvedstatus('.$q->id.')"><b>Approved</b></button>';
            }
            elseif($q->status == 3 && $q->role== 3){
                $has_publish = '<button  class="btn btn-xs btn-primary mb-1" data-toggle="modal tooltip" data-placement="bottom" title="Pending to State Admin" onclick="pendingstatus('.$q->id.')"><b>Pending to State Admin</b></button>';
           }
           elseif($q->status == 3 && $q->role== 2){
                $has_publish = '<button  class="btn btn-xs btn-primary mb-1" data-toggle="modal"data-toggle="tooltip" data-target="#panding_status_Modal"  data-placement="bottom" title="Pending to HQ Admin" onclick="pending_status_hq('.$q->id.')"><b>Pending to HQ Admin</b></button>';
            }
            else if($q->status == 2 && $q->role== 4){
                $has_publish = '<button  class="btn btn-xs btn-danger mb-1" data-toggle="modal tooltip" data-placement="bottom" title="Reject by Reporting Officer" onclick="reject('.$q->id.')">Rejected</button>';
            } 
            else if($q->status == 2 && $q->role== 3){
                $has_publish = '<button  class="btn btn-xs btn-danger mb-1" data-toggle="modal" data-toggle="tooltip" data-placement="bottom" title="Reject by State Admin" data-target="#panding_status_Modal_reject_state_admin" onclick="reject_state_admin('.$q->id.')">Rejected</button>';
            }    
            else if($q->status == 2 && $q->role== 2){
                $has_publish = '<button  class="btn btn-xs btn-danger mb-1" data-toggle="modal" data-toggle="tooltip" data-target="#panding_status_Modal_reject_hq_admin" data-placement="bottom" title="Reject by HQ Admin" onclick="reject_hq_admin('.$q->id.')">Rejected</button>';
            }
            else
            {
                $has_publish = '<button  class="btn btn-xs btn-danger mb-1" disabled  data-placement="bottom" title="Deleted">Deleted</button>';
            }

            return $has_publish;
        })

        ->rawColumns([ 'resourcetype','actions'])
        ->make();

    }
    public function pending_status_rep_offi($id){
        // dd(auth()->user()->emp_code);
        $reporting_officer_name = DB::table('digital_user_details')->where('empcode',auth()->user()->emp_code)->select('reporting_off_title','reporting_off_name')->first();
        // dd($reporting_officer_name);
         $arr=array();
        $arr['reporting_officer_name']=$reporting_officer_name;
        return json_encode($arr);
    }
    public function approved_status($id){
        $reporting_officer_empcode = DB::table('resource_history')->join('resource_approval','resource_history.resource_id','resource_approval.resource_id')->where('resource_history.resource_id',$id)->where('resource_history.role','4')->select('resource_history.reporting_manager_id')->first();

        $state_admin_empcode = DB::table('resource_history')->join('resource_approval','resource_history.resource_id','resource_approval.resource_id')->where('resource_history.resource_id',$id)->where('resource_history.role','3')->select('resource_history.reporting_manager_id')->first();

        $hq_admin_empcode = DB::table('resource_history')->join('resource_approval','resource_history.resource_id','resource_approval.resource_id')->where('resource_history.resource_id',$id)->where('resource_history.role','2')->select('resource_history.reporting_manager_id')->first();

        $reporting_officer_name = DB::table('users')
            ->where('emp_code',$reporting_officer_empcode->reporting_manager_id)
            ->select('first_name','last_name')
            ->first();

        if(!empty($state_admin_empcode))
        {
            $state_admin_name = DB::table('users')
                ->where('emp_code',$state_admin_empcode->reporting_manager_id)
                ->select('first_name','last_name')
                ->first();
        }
        else
        {
            $state_admin_name = '';
        }

        $hq_admin_name = DB::table('users')
            ->where('emp_code',$hq_admin_empcode->reporting_manager_id)
            ->select('first_name','last_name')
            ->first();


        $res_apr_re = DB::table('resource_approval')
            ->join('users','users.id','resource_approval.user_id')
            ->join('digital_user_details','digital_user_details.empcode','users.emp_code')
            ->select('remarksbyrepofficer','remarksbyadmin','remarksbyhq')->where('resource_id',$id)->first();

        $arr=array();
        $arr['res_apr_re']=$res_apr_re;
        $arr['reporting_officer_name']=$reporting_officer_name;
        $arr['state_admin_name']=$state_admin_name;
        $arr['hq_admin_name']=$hq_admin_name;

        return json_encode($arr);
    }
    public function panding_status($id){

        $reporting_officer_empcode = DB::table('resource_history')
            ->join('resource_approval','resource_history.resource_id','resource_approval.resource_id')
            ->where('resource_history.resource_id',$id)
            ->where('resource_history.role','4')
            ->select('resource_history.reporting_manager_id')
            ->first();

        $reporting_officer_name = DB::table('users')
            ->where('emp_code',$reporting_officer_empcode->reporting_manager_id)
            ->select('first_name','last_name')
            ->first();

        $res_apr = DB::table('resource_approval')
            ->join('users','users.id','resource_approval.user_id')
            ->join('digital_user_details','digital_user_details.empcode','users.emp_code')
            ->select('remarksbyrepofficer','remarksbyadmin','remarksbyhq','digital_user_details.reporting_off_name','digital_user_details.reporting_off_title')->where('resource_id',$id)->first();

        $arr=array();
        $arr['reporting_officer_name']=$reporting_officer_name;
        $arr['res_apr']=$res_apr;
        return json_encode($arr);

    }
    public function panding_status_hq($id)
    {
        // dd('fbdfvdh');
        $reporting_officer_empcode = DB::table('resource_history')->join('resource_approval','resource_history.resource_id','resource_approval.resource_id')->where('resource_history.resource_id',$id)->where('resource_history.role','4')->select('resource_history.reporting_manager_id')->first();

        $state_admin_empcode = DB::table('resource_history')->join('resource_approval','resource_history.resource_id','resource_approval.resource_id')->where('resource_history.resource_id',$id)->where('resource_history.role','3')->select('resource_history.reporting_manager_id')->first();
        if($reporting_officer_empcode){

        $reporting_officer_name = DB::table('users')
             ->where('emp_code',$reporting_officer_empcode->reporting_manager_id)
             ->select('first_name','last_name')
             ->first();
         }else{
            $reporting_officer_name='';
         }
        if(!empty($state_admin_empcode))
        {
            $state_admin_name = DB::table('users')
                 ->where('emp_code',$state_admin_empcode->reporting_manager_id)
                 ->select('first_name','last_name')
                 ->first();
        }
        else{
            $state_admin_name='';
        }
        $res_apr = DB::table('resource_approval')
             ->join('users','users.id','resource_approval.user_id')
             ->join('digital_user_details','digital_user_details.empcode','users.emp_code')
             ->select('remarksbyrepofficer','remarksbyadmin','remarksbyhq')->where('resource_id',$id)->first();
        
        $arr=array();
        $arr['res_apr']=$res_apr;
        $arr['reporting_officer_name']=$reporting_officer_name;
        $arr['state_admin_name']=$state_admin_name;

         return json_encode($arr);
    }
    public function panding_status_reject($id)
    {
        // DB::enableQueryLog();

        $reporting_officer_empcode = DB::table('resource_history')->join('resource_approval','resource_history.resource_id','resource_approval.resource_id')->where('resource_history.resource_id',$id)->where('resource_history.role','4')->where('resource_history.status','2')->select('resource_history.reporting_manager_id')->first();

        // dd($reporting_officer_empcode);
// dd(DB::getQueryLog());
if($reporting_officer_empcode){
        $reporting_officer_name = DB::table('users')
            ->where('emp_code',$reporting_officer_empcode->reporting_manager_id)
            ->select('first_name','last_name')
            ->first();
}else{
    $reporting_officer_name='';
}
        $res_apr = DB::table('resource_approval')
            ->join('users','users.id','resource_approval.user_id')
            ->join('digital_user_details','digital_user_details.empcode','users.emp_code')
            ->select('remarksbyrepofficer','remarksbyadmin','remarksbyhq')->where('resource_id',$id)->first();

        $arr=array();
        $arr['res_apr']=$res_apr;
        $arr['reporting_officer_name']=$reporting_officer_name;
        return json_encode($arr);

    }
    public function panding_status_reject_state($id)
    {
        $reporting_officer_empcode = DB::table('resource_history')
            ->join('resource_approval','resource_history.resource_id','resource_approval.resource_id')
            ->where('resource_history.resource_id',$id)
            ->where('resource_history.role','4')
            ->select('resource_history.reporting_manager_id')
            ->first();

            // DB::enableQueryLog();
             $state_admin_empcode = DB::table('resource_history')
                ->join('resource_approval','resource_history.resource_id','resource_approval.resource_id')
                ->where('resource_history.resource_id',$id)
                ->where('resource_history.role','3')
                ->select('resource_history.reporting_manager_id')
                ->first();
            // dd(DB::getQueryLog());
                // dd($state_admin_empcode);
            
            if(!empty($reporting_officer_empcode))
            {
            $reporting_officer_name = DB::table('users')
                ->where('emp_code',$reporting_officer_empcode->reporting_manager_id)
                ->select('first_name','last_name')
                ->first();
            }else{
                $reporting_officer_name='';
            }   
        if(!empty($state_admin_empcode))
        {
            $state_admin_name = DB::table('users')
                ->where('emp_code',$state_admin_empcode->reporting_manager_id)
                ->select('first_name','last_name')
                ->first();
        }
        else{
            $state_admin_name='NUll';
        }

        $res_apr = DB::table('resource_approval')
            ->join('users','users.id','resource_approval.user_id')
            ->join('digital_user_details','digital_user_details.empcode','users.emp_code')
            ->select('remarksbyrepofficer','remarksbyadmin','remarksbyhq','digital_user_details.reporting_off_name','digital_user_details.reporting_off_title')->where('resource_id',$id)->first();

        $arr=array();
        $arr['res_apr']=$res_apr;
        $arr['reporting_officer_name']=$reporting_officer_name;
        $arr['state_admin_name']=$state_admin_name;

        return json_encode($arr);
    }
    public function panding_status_reject_hq($id)
    {

       $reporting_officer_empcode = DB::table('resource_history')
            ->join('resource_approval','resource_history.resource_id','resource_approval.resource_id')
            ->where('resource_history.resource_id',$id)
            ->where('resource_history.role','4')
            ->select('resource_history.reporting_manager_id')
            ->first();

       $state_admin_empcode = DB::table('resource_history')
            ->join('resource_approval','resource_history.resource_id','resource_approval.resource_id')
            ->where('resource_history.resource_id',$id)
            ->where('resource_history.role','3')
            ->select('resource_history.reporting_manager_id')
            ->first();

       $hq_admin_empcode = DB::table('resource_history')
            ->join('resource_approval','resource_history.resource_id','resource_approval.resource_id')
            ->where('resource_history.resource_id',$id)
            ->where('resource_history.role','2')
            ->select('resource_history.reporting_manager_id')
            ->first();
       if(!empty($reporting_officer_empcode))
       {
           $reporting_officer_name = DB::table('users')
               ->where('emp_code',$reporting_officer_empcode->reporting_manager_id)
               ->select('first_name','last_name')
               ->first();
       }else{
            $reporting_officer_name='';
       }
       if(!empty($state_admin_empcode))
       {
            $state_admin_name = DB::table('users')
                ->where('emp_code',$state_admin_empcode->reporting_manager_id)
                ->select('first_name','last_name')
                ->first();
        }
        else
        {
            $state_admin_name = '';
        }
        $hq_admin_name = DB::table('users')
           ->where('emp_code',$hq_admin_empcode->reporting_manager_id)
           ->select('first_name','last_name')
           ->first();

       
        $res_apr_re = DB::table('resource_approval')
           ->join('users','users.id','resource_approval.user_id')
           ->join('digital_user_details','digital_user_details.empcode','users.emp_code')
           ->select('remarksbyrepofficer','remarksbyadmin','remarksbyhq')->where('resource_id',$id)->first();

        $arr=array();
        $arr['res_apr_re']=$res_apr_re;
        $arr['reporting_officer_name']=$reporting_officer_name;
        $arr['state_admin_name']=$state_admin_name;
        $arr['hq_admin_name']=$hq_admin_name;
        
	
        return json_encode($arr);

    }

    public function crtDetailsFilter($id)
    {
        $resources = DB::table('resource_approval')
            ->select('remarksbyrepofficer','remarksbyadmin','remarksbyhq','user_id')
            ->where('resource_id',$id)
            ->first();
        // dd($resources);
$officeLoc = DB::table('user_details')
            ->select('office_id')
            ->where('user_id',$resources->user_id)
            ->first();    
        $agendaHtml = "";

        if($resources->remarksbyrepofficer){
        $agendaHtml .= '<label for="message-text" class="col-form-label text font-weight-bold">Reporting Officer Remarks:</label>
        <textarea class="form-control" id="message-text" disabled>'.$resources->remarksbyrepofficer.'</textarea>';
        }else{
            $agendaHtml .= '<label for="message-text" class="col-form-label text font-weight-bold">Reporting Officer Remarks:</label>&nbsp;No Remarks.';
        }
        if($resources->remarksbyadmin){
            $agendaHtml .= '<br><label for="message-text" class="col-form-label text font-weight-bold">State Admin Remarks:</label>
        <textarea class="form-control" id="message-text" disabled>'.$resources->remarksbyadmin.'</textarea>';
        }else{

        if($officeLoc->office_id!=3){
                    $agendaHtml .= '<br><label for="message-text" class="col-form-label text font-weight-bold">State Admin Remarks:</label>
                &nbsp;No Remarks.';
            }
                
        else{
             $agendaHtml .='';
        }


        }
        if($resources->remarksbyhq){
            $agendaHtml .= '<br><label for="message-text" class="col-form-label text font-weight-bold">HQ Admin Remarks:</label>
         <textarea class="form-control" id="message-text" disabled>'.$resources->remarksbyhq.'</textarea>';
        }else{
            $agendaHtml .= '<br><label for="message-text" class="col-form-label text font-weight-bold">HQ Admin Remarks:</label>&nbsp;No Remarks.';
        }


         $returnArr['agenda'] = $agendaHtml;

         return json_encode($returnArr, TRUE);
    }
    public function edit($id){
       $edit_resource_data = DB::table('resources')
           ->leftjoin('tracks', 'tracks.id', '=', 'resources.track_id')
           ->leftjoin('categories', 'categories.id', '=', 'resources.category_id')
           ->leftjoin('sub_categories', 'sub_categories.id', '=', 'resources.sub_resource_title')
           ->leftjoin('users', 'users.id', '=', 'resources.user_id')
           ->leftjoin('resource_approval', 'resource_approval.resource_id', '=', 'resources.id')
           ->select('resources.id', 'resources.published', 'tracks.id as track_id','tracks.name as track', 'categories.name as category', 'categories.id as category_id','sub_categories.name as subcategory_name','sub_categories.id as subcategory_id',DB::raw("concat(users.first_name, ' ' , users.last_name) as first_name"), 'resources.resource_title', 'resources.resourcetype as rstype', 'resources.suggested_link','resources.sub_resource_title','resource_approval.remarksbyrepofficer','resource_approval.remarksbyadmin','resource_approval.remarksbyhq','resource_approval.status','resource_approval.role')
           ->where('resources.id',$id)
           ->first();
           // dd($edit_resource_data);
       return json_encode($edit_resource_data);
    }
    public function update(StoreResourcesRequest $request)
    {
        $resourcetrack = base64_decode($request->input('resourcetrack'));
        $resourcecat = base64_decode($request->input('resourcecat'));
        $resourcetype = $request->input('resourcetype');
        $subresourcetype = base64_decode($request->input('subresourcetype'));
        $resourcetitle = $request->input('resourcetitle');
        $resourcesuggested_link = $request->input('resourcesuggested_link');
        $id = $request->id;

        $rs_update = Resources::where('id',$id)
            ->update([
                'track_id' => $resourcetrack,
                'category_id' =>$resourcecat,
                'resourcetype' => $resourcetype,
                'sub_resource_title' => $subresourcetype,
                'resource_title' => $resourcetitle,
                'suggested_link' => $resourcesuggested_link
            ]);
        return redirect()->back()->with('status','student added successfully');
    }
    public function delete($id)
    {
        $deleteResult =  DB::table('resource_approval')
                      ->where('resource_id', $id)
                      ->update(['status' => '0',
                            'reporting_manager_id' => '0', 
                            'updated_at' => date("Y-m-d h:i:s")
                        ]);

        $userid = Auth::user()->id;
        $reportingmanagerid1 = DB::table('users')
                        ->join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->select('user_details.reportingmanager_id','user_details.hod_id')
                        ->where('users.id', $userid)
                        ->groupby('user_details.user_id')
                        ->first();
        $reportingid1 = $reportingmanagerid1->reportingmanager_id;

        $reportingmanagerid = DB::table('users')
                        ->where('users.emp_code', $reportingid1)
                        ->first();
        if (!empty($reportingmanagerid)) {
            $reporting_email = $reportingmanagerid->email;
            $curr_date = date('d-m-Y');
            $rid = DB::table('resources')->where('id', $id)->first();
            $categoryid = $rid->category_id;
            $cid = DB::table('categories')->where('id', $categoryid)->first();
            $uid = DB::table('users')->where('id', auth()->user()->id)->first();
            $ueid = DB::table('users')->where('id', $rid->user_id)->first();

            $full_name = $ueid->first_name." ".$ueid->last_name;
            $user_email = $ueid->email;
            // dd($user_email);

            $m = "<p>Sir/Ma'am</p><p>Request Submitted by " . $full_name . " on " . $curr_date . ". has been deleted. </p><br><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5939</p>";
            $subject = 'Submited Request Deleted';
            $data = array(
                'name' => $full_name,
               // 'reporting_email' => $reporting_email,
                'reporting_email' => 'manish.ranjan7466@supportgov.in',
               // 'user_email' => '',
                'content' => $m,
                'subject' => $subject
            );
            // DB::table('emailcheck')->insert(
            //     ['resource_id'=>$id,'toemail' => $data['reporting_email'], 'ccemail' => $data['user_email'], 'content' =>  $data['content'], 'subject' =>  $data['subject'], 'name'=>$data['name']]);

            Mail::send('backend.email.resourseemail', $data, function ($message) use ($data) {
                $message->to($data['reporting_email'])->subject('Submited Request Deleted');
             //   $message->cc($data['user_email']);
                $message->from("vidya.kosh@nic.in");
            });
        }

        return json_encode($deleteResult);
    }
    //dummy
    public function table(){
        return view('backend.resources.table');
    }

}
