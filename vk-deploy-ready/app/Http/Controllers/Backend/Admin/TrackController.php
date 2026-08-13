<?php

namespace App\Http\Controllers\Backend\Admin;


use App\Exceptions\GeneralException;
use App\Http\Controllers\Traits\FileUploadTrait;
use App\Http\Requests\Admin\StoreTrackRequest;
use App\Http\Requests\Admin\UpdateTrackRequest;
use App\Models\Track;
use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use App\Models\Departments;


class TrackController extends Controller
{

    public function index()
    {
        /*For Office Location*/
        $officeLocation = auth()->user()->officeLocation->parent_office_id;        
        
        return view('backend.tracks.index', compact('officeLocation'));
    }
    
    
            /**
     * Display a listing of Courses via ajax DataTable.
     *
     * @return \Illuminate\Http\Response
     */
    
        public function getData(Request $request)
    {
        
        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $tracks = "";
        
        if(auth()->user()->isAdmin()){ 
        $tracks=DB::table('tracks')
                     ->join('departments','tracks.department_id','=','departments.id')
                     ->select('tracks.id','tracks.name','tracks.status','departments.department_name')   
                     ->whereNull('tracks.deleted_at') 
                     ->orderBy('tracks.id', 'desc')->get();
        }else{
            $department_id = session('department_id');
            $tracks=DB::table('tracks')
                     ->join('departments','tracks.department_id','=','departments.id')
                     ->select('tracks.id','tracks.name','tracks.status','departments.department_name')    
                     ->where('departments.id',$department_id)
                     ->whereNull('tracks.deleted_at')->orderBy('tracks.id', 'desc')->get();
        }             
                     
        /*For Office Location*/
        $officeLocation = 1;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('office_id')->get();
            if(count($user) > 0){
                $location = DB::table('locations')->where('id',$user[0]->office_id)->select('parent_office_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            }
        }
        
        if (auth()->user()->isAdmin() || (auth()->user()->is_admin == 1 && $officeLocation == 0)) {
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;
        }


        return DataTables::of($tracks)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.year', 'label' => 'track', 'value' => $q->id]);
                }          

                if ($has_edit) {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.track.edit', ['track' => $q->id])])
                        ->render();
                    $view .= $edit;
                }

                if ($has_delete) {
                    $delete = view('backend.datatable.action-delete')
                        ->with(['route' => route('admin.track.destroy', ['track' => $q->id])])
                        ->render();
                    $view .= $delete;
                }
                
               if ($has_publish || $has_unpublish) {
                        if($q->status == 1){
                    $publish = view('backend.datatable.action-unpublish')
                        ->with(['route' => route('admin.track.unpublish', ['id' => $q->id])])
                        ->render();
                    $view .= $publish;
                        }else{
                       $unpublish = view('backend.datatable.action-publish')
                        ->with(['route' => route('admin.track.publish', ['id' => $q->id])])
                        ->render();
                    $view .= $unpublish;        
                        }
                }

                return $view;

            })
           ->editColumn('status', function ($q) {
                
               return ($q->status == 1) ? "Enabled" : "Disabled";
           })
            ->rawColumns(['actions'])
            ->make();
    }
    
    
    

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        /*For Office Location*/
        $officeLocation = 1;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('office_id')->get();
            if(count($user) > 0){
                $location = DB::table('locations')->where('id',$user[0]->office_id)->select('parent_office_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            }
        }
        
        if(auth()->user()->is_admin == 1 && $officeLocation == 0){
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;
            $department = Departments::where('id', '=', $deptId)->pluck('department_name', 'id');
        }else{
            $department = Departments::where('status', '=', 1)->pluck('department_name', 'id')->prepend('Please select', '');
        }
       return view('backend.tracks.create',compact('department'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTrackRequest $request)
    {
        $m = DB::table('tracks')->where('name',$request->name)->count();        
        if($m>0){
            return back()->withFlashDanger(trans('Track Name Already Exit'));
        }else{
            $designations = Track::create($request->all());
            $designations->created_by = auth()->user()->id;
            $designations->save();
            return redirect()->route('admin.track.index')->withFlashSuccess(trans('alerts.backend.general.created'));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function show(Track $designations)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        /*For Office Location*/
        $officeLocation = 1;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('office_id')->get();
            if(count($user) > 0){
                $location = DB::table('locations')->where('id',$user[0]->office_id)->select('parent_office_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            }
        }
        
        if(auth()->user()->is_admin == 1 && $officeLocation == 0){
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;
            $department = Departments::where('id', '=', $deptId)->pluck('department_name', 'id');
        }else{
            $department = Departments::where('status', '=', 1)->pluck('department_name', 'id')->prepend('Please select', '');
        }
        $tracks = DB::table('tracks')->where('id',$id)->first();
        return view('backend.tracks.edit', compact('tracks','department'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
	 
    public function update(UpdateTrackRequest $request, $id)
    {
        $name = $request->name;
		$department = $request->department_id;
		$status = $request->status;
        $created_by = auth()->user()->id;
        $m = DB::table('tracks')->where('department_id',$department)->where('name',$name)->count();
        
        if($m>0){
            return back()->withFlashDanger(trans('Track Name Already Exit'));
        }else{ 
            DB::table('tracks')
            ->where('id', $id)  
            ->update(array('name' => $name,'department_id'=>$department,'status'=>$status,'created_by'=>$created_by));
            return redirect()->route('admin.track.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       
       $deleted_at = date("Y-m-d h:i:s");
    DB::table('tracks')->where('id', $id)->update(['deleted_at' => $deleted_at]); 
       return redirect()->route('admin.track.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }
    



//////////////////////////////////////////////////////////////////////unpublish Designations
    
   public function unpublish($id)
    {
        $status=0;
        DB::table('tracks')
            ->where('id', $id)
            ->update(['status' => $status]);
        return redirect()->route('admin.track.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }


///////////////////////////////////////////////////////////////////////publish Designations 
      public function publish($id)
    {
        $status=1;
        DB::table('tracks')
            ->where('id', $id)
            ->update(['status' => $status]);
        return redirect()->route('admin.track.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }
    
    
 

    
    
}
