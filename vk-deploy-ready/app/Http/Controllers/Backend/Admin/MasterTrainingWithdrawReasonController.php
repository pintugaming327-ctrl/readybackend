<?php


namespace App\Http\Controllers\Backend\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\TrainingWithdrawReason\StoreMasterTrainingWithdrawReasonRequest;
use App\Http\Requests\Backend\TrainingWithdrawReason\UpdateMasterTrainingWithdrawReasonRequest;
use App\Models\MasterTrainingWithdrawReason;
use Auth;
use DataTables;
use DB;

class MasterTrainingWithdrawReasonController extends Controller
{
    public function index()
    { 
        
        return view('backend.masterTrainingWithdrawReason.index');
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
         $allMasterTrainingWithdrawReason = MasterTrainingWithdrawReason::select('id','name','status')->orderBy('id', 'desc')->get();
         return DataTables::of($allMasterTrainingWithdrawReason)
             ->addIndexColumn()
             ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                 $view = "";
                 $edit = "";
                 $delete = "";                         
 
                 if ($has_edit) {
                     $edit = view('backend.datatable.action-edit')
                         ->with(['route' => route('admin.masterTrainingWithdrawReason.edit', [$q->id])])
                         ->render();
                     $view .= $edit;
                 }
 
                 if ($has_delete) {
                     $delete = view('backend.datatable.action-delete')
                         ->with(['route' => route('admin.masterTrainingWithdrawReason.destroy', [$q->id])])
                         ->render();
                     $view .= $delete;
                 }
                 
                if ($has_publish || $has_unpublish) {
                         if($q->status == 1){
                     $publish = view('backend.datatable.action-unpublish')
                         ->with(['route' => route('admin.masterTrainingWithdrawReason.unpublish', ['id' => $q->id])])
                         ->render();
                     $view .= $publish;
                         }else{
                        $unpublish = view('backend.datatable.action-publish')
                         ->with(['route' => route('admin.masterTrainingWithdrawReason.publish', ['id' => $q->id])])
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
        return view('backend.masterTrainingWithdrawReason.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreMasterTrainingWithdrawReasonRequest $request)
    {
        $request->request->add(['created_by'=>auth()->user()->id]);
        MasterTrainingWithdrawReason::create($request->only('created_by','name','status'));
      return redirect()->route('admin.masterTrainingWithdrawReason.index')->withFlashSuccess(trans('alerts.backend.general.created'));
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
        $trainingWithdrawReason = MasterTrainingWithdrawReason::where('id',$id)->first();
        return view('backend.masterTrainingWithdrawReason.edit', compact('trainingWithdrawReason'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateMasterTrainingWithdrawReasonRequest $request, $id)
    {
        
        MasterTrainingWithdrawReason::where('id', $id)  
         ->update($request->only(['name', 'status']));
        return redirect()->route('admin.masterTrainingWithdrawReason.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        MasterTrainingWithdrawReason::where('id', $id)->delete(); 
       return redirect()->route('admin.masterTrainingWithdrawReason.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }

    /**unpublish***/ 
  
   public function unpublish($id)
   { 
       $status=0;
       MasterTrainingWithdrawReason::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.masterTrainingWithdrawReason.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
   }


/*****  publish   ********/ 
    public function publish($id)
   {
       $status=1;
       MasterTrainingWithdrawReason::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.masterTrainingWithdrawReason.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
   }

}
