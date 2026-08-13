<?php

namespace App\Http\Controllers\Backend\Admin;


use App\Exceptions\GeneralException;
use App\Http\Controllers\Traits\FileUploadTrait;
use App\Http\Requests\Admin\StoreYearRequest;
use App\Http\Requests\Admin\UpdateCurdRequest;
use App\Models\Designations;
use App\Models\Ministry;
use App\Models\OfficeOrderDocument;
use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use App\Models\Departments;


class OfficeOrderDocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        $curds = DB::table('officeorderdocuments')->get();
        /*For Office Location*/
        $officeLocation = 1;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('office_id')->get();
            if(count($user) > 0){
                $location = DB::table('locations')->where('id',$user[0]->office_id)->select('parent_office_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            }
        }

        return view('backend.officeorderdocument.index', compact('curds', 'officeLocation'));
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
        $curds = "";
        //$departments =Departments::orderBy('id', 'desc')->get();
        $curds=DB::table('officeorderdocuments')
                     ->join('departments','officeorderdocuments.department_id','=','departments.id')
                     ->select('officeorderdocuments.id','officeorderdocuments.title','officeorderdocuments.description','officeorderdocuments.status','departments.department_name')    
                     ->orderBy('officeorderdocuments.id', 'desc')->get();
                     // dd($years);
        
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

        return DataTables::of($curds)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.year', 'label' => 'year', 'value' => $q->id]);
                }          

                if ($has_edit) {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.officeorderdocument.edit', ['curds' => $q->id])])
                        ->render();
                    $view .= $edit;
                }

                if ($has_delete) {
                    $delete = view('backend.datatable.action-delete')
                        ->with(['route' => route('admin.officeorderdocument.destroy', ['curds' => $q->id])])
                        ->render();
                    $view .= $delete;
                }
                
               if ($has_publish || $has_unpublish) {
                        if($q->status == 1){
                    $publish = view('backend.datatable.action-unpublish')
                        ->with(['route' => route('admin.officeorderdocument.unpublish', ['curds' => $q->id])])
                        ->render();
                    $view .= $publish;
                        }else{
                       $unpublish = view('backend.datatable.action-publish')
                        ->with(['route' => route('admin.officeorderdocument.publish', ['curds' => $q->id])])
                        ->render();
                    $view .= $unpublish;        
                        }
                }

                return $view;

            })
           ->editColumn('status', function ($q) {
                
               return ($q->status == 1) ? "Enabled" : "Disabled";
           })
            ->rawColumns(['actions', 'image'])
            ->make();
    }
    
    
    

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;
        
            $department = Departments::where('status', '=', 1)->where("id",$deptId)->pluck('department_name', 'id');
 
       return view('backend.officeorderdocument.create',compact('department'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       
        $cities = OfficeOrderDocument::create($request->all());
        $cities->save();
    return redirect()->route('admin.officeorderdocument.index')->withFlashSuccess(trans('alerts.backend.general.created'));
    }

    public function show(Year $designations)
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
        $userId = auth()->user()->id;
        $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
        $deptId = $userdetails[0]->department_id;
        $department = Departments::where('id', '=', $deptId)->pluck('department_name', 'id');
        $curds = DB::table('officeorderdocuments')
                ->join('departments','officeorderdocuments.department_id','=','departments.id')
                ->where('officeorderdocuments.id',$id)
                ->select('officeorderdocuments.id','officeorderdocuments.title','officeorderdocuments.description','departments.department_name','officeorderdocuments.department_id as deptid','officeorderdocuments.status')
                ->first();
        return view('backend.officeorderdocument.edit', compact('curds', 'department'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
     public function update(Request $request, $id)
    {   
     $deptid = $request->department_id;
     $title = $request->title;
     $description = $request->description;
     $status = $request->status;
     $corrigendum = $request->corrigendum;
     $result = DB::table('officeorderdocuments')
               ->where('id',$id)
               ->update(['department_id'=>$deptid, 'title'=>$title, 'description' =>$description, 'status'=>$status,'corrigendum'=>$corrigendum]); 
   
       return redirect()->route('admin.officeorderdocument.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       DB::table('officeorderdocuments')->where('id', $id)->delete(); 
       return redirect()->route('admin.officeorderdocument.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }
    




    
  //////////////////////////////////////////////////////////////////////unpublish Designations
    
   public function unpublish($id)
    { 
        $status=0;
        DB::table('officeorderdocuments')
            ->where('id', $id)
            ->update(['status' => $status]);
        return redirect()->route('admin.officeorderdocument.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }


///////////////////////////////////////////////////////////////////////publish Designations 
      public function publish($id)
    {
        $status=1;
         DB::table('officeorderdocuments')
            ->where('id', $id)
            ->update(['status' => $status]);
        return redirect()->route('admin.officeorderdocument.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }
    
    
}

