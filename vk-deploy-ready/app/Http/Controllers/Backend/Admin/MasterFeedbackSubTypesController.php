<?php

namespace App\Http\Controllers\Backend\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Feedback\StoreMasterFeedbacksSubTypeRequest;
use App\Models\MasterFeedback;
use App\Models\MasterFeedbackType;
use App\Models\MasterFeedbackSubType;
use Auth;
use DataTables;
use DB;

class MasterFeedbackSubTypesController extends Controller
{
    public function index()
    { 
        
        return view('backend.masterFeedbackSubTypes.index');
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
                     
                 
         
         
         if (auth()->user()->isAdmin() ) {
             $has_view = true;
             $has_edit = true;
             $has_delete = true;
             $has_publish = true;
             $has_unpublish = true;
         }elseif(auth()->user()->is_admin == 1){
             $has_view = true;
             $has_edit = true;
             $has_delete = true;
             $has_publish = true;
             $has_unpublish = true;
         }
         $masterFeedbackSubType = MasterFeedbackSubType::join('master_feedback_types','master_feedback_sub_types.master_feedback_type_id','master_feedback_types.id')
            ->select('master_feedback_sub_types.status as status','master_feedback_types.title as feedback_type', 'master_feedback_sub_types.title as title','master_feedback_sub_types.id')
            ->orderBy('master_feedback_sub_types.id','DESC')
            ->get();

         return DataTables::of($masterFeedbackSubType)
             ->addIndexColumn()
             ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                 $view = "";
                 $edit = "";
                 $delete = "";                        
 
                 if ($has_edit) {
                     $edit = view('backend.datatable.action-edit')
                         ->with(['route' => route('admin.masterFeedbackSubTypes.edit', [$q->id])])
                         ->render();
                     $view .= $edit;
                 }
 
                 if ($has_delete) {
                     $delete = view('backend.datatable.action-delete')
                         ->with(['route' => route('admin.masterFeedbackSubTypes.destroy', [$q->id])])
                         ->render();
                     $view .= $delete;
                 }
                 
                if ($has_publish || $has_unpublish) {
                         if($q->status == 1){
                     $publish = view('backend.datatable.action-unpublish')
                         ->with(['route' => route('admin.masterFeedbackSubTypes.unpublish', ['id' => $q->id])])
                         ->render();
                     $view .= $publish;
                         }else{
                        $unpublish = view('backend.datatable.action-publish')
                         ->with(['route' => route('admin.masterFeedbackSubTypes.publish', ['id' => $q->id])])
                         ->render();
                     $view .= $unpublish;        
                         }
                 }
 
                 return $view;
 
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
        $feedback_types=MasterFeedbackType::where('status',1)->pluck('title','id');
        return view('backend.masterFeedbackSubTypes.create',compact('feedback_types'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreMasterFeedbacksSubTypeRequest $request)
    {
        $request->request->add(['created_by'=>auth()->user()->id]);	
        MasterFeedbackSubType::create($request->only(['created_by','master_feedback_type_id','title','status']));
    return redirect()->route('admin.masterFeedbackSubTypes.index')->withFlashSuccess(trans('alerts.backend.general.created'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
  

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $masterFeedbackSubType = MasterFeedbackSubType::where('id',$id)->first();
        $master_feedback_type_id = $masterFeedbackSubType->master_feedback_type_id;
        $feedback_types = MasterFeedbackType::where('status',1)->pluck('title','id');
        return view('backend.masterFeedbackSubTypes.edit', compact('masterFeedbackSubType','feedback_types','master_feedback_type_id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function update(StoreMasterFeedbacksSubTypeRequest $request, $id)
    {
        
        MasterFeedbackSubType::where('id', $id)  
         ->update($request->only(['feedback_sub_type', 'title','status']));
        return redirect()->route('admin.masterFeedbackSubTypes.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        MasterFeedbackSubType::where('id', $id)->delete(); 
       return redirect()->route('admin.masterFeedbackSubTypes.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }

    /**unpublish***/ 
  
   public function unpublish($id)
   { 
       $status=0;
       MasterFeedbackSubType::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.masterFeedbackSubTypes.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
   }


/*****  publish   ********/ 
    public function publish($id)
   {
       $status=1;
       MasterFeedbackSubType::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.masterFeedbackSubTypes.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
   }

}
