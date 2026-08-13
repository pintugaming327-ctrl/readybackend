<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Logistics\StoreLogisticsRequest;
use App\Http\Requests\Backend\Logistics\UpdateLogisticsRequest;
use App\Models\Logistics;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;

class LogisticsController extends Controller
{
    public function index()
    { 
        
        return view('backend.logistics.index');
    }
    
    
            /**
     * Display a listing of Courses via ajax DataTable.
     *
     * @return \Illuminate\Http\Response
     */
    
     public function show(Request $request)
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
         $logistics = Logistics::get();
         return DataTables::of($logistics)
             ->addIndexColumn()
             ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                 $view = "";
                 $edit = "";
                 $delete = "";
                 if ($has_edit) {
                     $edit = view('backend.datatable.action-edit')
                         ->with(['route' => route('admin.logistics.edit', [$q->id])])
                         ->render();
                     $view .= $edit;
                 }
 
                 if ($has_delete) {
                     $delete = view('backend.datatable.action-delete')
                         ->with(['route' => route('admin.logistics.destroy', [$q->id])])
                         ->render();
                     $view .= $delete;
                 }
                 
                if ($has_publish || $has_unpublish) {
                         if($q->status == 1){
                     $publish = view('backend.datatable.action-unpublish')
                         ->with(['route' => route('admin.logistics.unpublish', ['id' => $q->id])])
                         ->render();
                     $view .= $publish;
                         }else{
                        $unpublish = view('backend.datatable.action-publish')
                         ->with(['route' => route('admin.logistics.publish', ['id' => $q->id])])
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
        
        return view('backend.logistics.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreLogisticsRequest $request)
    {
		$request->request->add(['created_by' => auth()->user()->id]);
    $venues = Logistics::create($request->all());
	
    $venues->save();
    return redirect()->route('admin.logistics.index')->withFlashSuccess(trans('alerts.backend.general.created'));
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
        $logistics = Logistics::where('id',$id)->first();
        return view('backend.logistics.edit', compact('logistics'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateLogisticsRequest $request, $id)
    {
        $request->request->add(['created_by' => auth()->user()->id]);
        Logistics::where('id', $id)  
         ->update($request->only(['created_by','title','title_hindi','status']));
        return redirect()->route('admin.logistics.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       Logistics::where('id', $id)->delete(); 
       return redirect()->route('admin.logistics.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }

    //////////////////////////////////////////////////////////////////////unpublish Designations
  
   public function unpublish($id)
   { 
       $status=0;
       Logistics::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.logistics.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
   }


///////////////////////////////////////////////////////////////////////publish Designations 
     public function publish($id)
   {
       $status=1;
        Logistics::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.logistics.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
   }
    
}
