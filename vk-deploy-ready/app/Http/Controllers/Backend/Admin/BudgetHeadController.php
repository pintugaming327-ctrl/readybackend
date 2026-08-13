<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\BudgetHead\StoreBudgetHeadRequest as BudgetHeadStoreBudgetHeadRequest;
use App\Http\Requests\Backend\BudgetHead\UpdateBudgetHeadRequest;
use App\Http\Requests\BudgetHead\StoreBudgetHeadRequest;
use App\Models\BudgetHead;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;

class BudgetHeadController extends Controller
{
    public function index()
    { 
        
	
        return view('backend.budget_head.index');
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
         $budgethead = BudgetHead::get();
         return DataTables::of($budgethead)
             ->addIndexColumn()
             ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                 $view = "";
                 $edit = "";
                 $delete = "";
                          
 
                 if ($has_edit) {
                     $edit = view('backend.datatable.action-edit')
                         ->with(['route' => route('admin.budgethead.edit', [$q->id])])
                         ->render();
                     $view .= $edit;
                 }
 
                 if ($has_delete) {
                     $delete = view('backend.datatable.action-delete')
                         ->with(['route' => route('admin.budgethead.destroy', [$q->id])])
                         ->render();
                     $view .= $delete;
                 }
                 
                if ($has_publish || $has_unpublish) {
                         if($q->status == 1){
                     $publish = view('backend.datatable.action-unpublish')
                         ->with(['route' => route('admin.budgethead.unpublish', ['id' => $q->id])])
                         ->render();
                     $view .= $publish;
                         }else{
                        $unpublish = view('backend.datatable.action-publish')
                         ->with(['route' => route('admin.budgethead.publish', ['id' => $q->id])])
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
        
        return view('backend.budget_head.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(BudgetHeadStoreBudgetHeadRequest $request)
    {
		$request->request->add(['created_by'=> auth()->user()->id]);
    $budgethead = BudgetHead::create($request->all());
	
    $budgethead->save();
    return redirect()->route('admin.budgethead.index')->withFlashSuccess(trans('alerts.backend.general.created'));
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
        $budgethead = BudgetHead::where('id',$id)->first();
       	
        return view('backend.budget_head.edit', compact('budgethead'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBudgetHeadRequest $request, $id)
    {
        $request->request->add(['created_by'=> auth()->user()->id]);
        BudgetHead::where('id', $id)  
         ->update($request->only(['title','title_hindi','status','created_by']));
        return redirect()->route('admin.budgethead.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       BudgetHead::where('id', $id)->delete(); 
       return redirect()->route('admin.budgethead.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }

    //////////////////////////////////////////////////////////////////////unpublish Designations
  
   public function unpublish($id)
   { 
       $status=0;
       BudgetHead::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.budgethead.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
   }


///////////////////////////////////////////////////////////////////////publish Designations 
     public function publish($id)
   {
       $status=1;
        BudgetHead::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.budgethead.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
   }
    
}
