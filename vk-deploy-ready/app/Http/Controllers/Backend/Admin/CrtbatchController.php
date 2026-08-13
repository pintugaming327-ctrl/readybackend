<?php

namespace App\Http\Controllers\Backend\Admin;


use App\Exceptions\GeneralException;
use App\Http\Controllers\Traits\FileUploadTrait;
use App\Http\Requests\Admin\StoreCrtbatchRequest;
use App\Http\Requests\Admin\UpdateCrtbatchRequest;
use App\Models\Crtbatch;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use DB;



class CrtbatchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct() {
        if(isset(auth()->user()->id)){
        if(!auth()->user()->isAdmin()){
            return abort(403);
        }
        }
    }

    public function index()
    {	
        
        return view('backend.crtbatch.index');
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
        $crtbatch = "";
		
		
	   
           $crtbatch = Crtbatch::whereNull('deleted_at')->orderBy('id', 'desc')->get();
        
	
		
        if (auth()->user()->isAdmin()) {
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
			$has_publish = true;
			$has_unpublish = true;
        }


        return DataTables::of($crtbatch)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
               
                if ($has_edit) {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.crtbatch.edit', ['crtbatch' => $q->id])])
                        ->render();
                    $view .= $edit;
                }

                if ($has_delete) {
                    $delete = view('backend.datatable.action-delete')
                        ->with(['route' => route('admin.crtbatch.destroy', ['crtbatch' => $q->id])])
                        ->render();
                    $view .= $delete;
                }
				
				 if ($has_publish || $has_unpublish) {
						if($q->status == 1){
                    $publish = view('backend.datatable.action-unpublish')
                        ->with(['route' => route('admin.crtbatch.unpublish', ['id' => $q->id])])
                        ->render();
                    $view .= $publish;
						}else{
					   $unpublish = view('backend.datatable.action-publish')
                        ->with(['route' => route('admin.crtbatch.publish', ['id' => $q->id])])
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
         return view('backend.crtbatch.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCrtbatchRequest $request)
    {
	    $m = DB::table('crt_batch_type')->where('batch_name',$request->batch_name)->count();
        if($m>0){
            return back()->withFlashDanger(trans('Name Already Exit'));
        }else{
            $Crtbatch = Crtbatch::create($request->all());
            $Crtbatch->created_by = auth()->user()->id;
            $Crtbatch->save();
            return redirect()->route('admin.crtbatch.index')->withFlashSuccess(trans('alerts.backend.general.created'));
            
        }   
    	
    }
	


    /**
     * Display the specified resource.
     *
     * @param  \App\Ministry  $ministry
     * @return \Illuminate\Http\Response
     */
    public function show(Crtbatch $crtbatch)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Ministry  $ministry
     * @return \Illuminate\Http\Response
     */
     public function edit($id)
    {
        $crtbatch = Crtbatch::findOrFail($id);
        return view('backend.crtbatch.edit', compact('crtbatch'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Ministry  $ministry
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCrtbatchRequest $request, $id)
    {
       $m = DB::table('crt_batch_type')->where('batch_name',$request->batch_name)->count();
        if($m>0){
            return back()->withFlashDanger(trans('Name Already Exit'));
           
        }else{
            $crtbatch = Crtbatch::findOrFail($id);
           $crtbatch->update($request->all());
           $crtbatch->created_by = auth()->user()->id;
           $crtbatch->save();
           return redirect()->route('admin.crtbatch.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Ministry  $ministry
     * @return \Illuminate\Http\Response
     */
     public function destroy($id)
    {
        $deleted_at = date("Y-m-d h:i:s");
        $crtbatch = Crtbatch::findOrFail($id);
        $crtbatch->deleted_at = $deleted_at;
        $crtbatch->update();
        return redirect()->route('admin.crtbatch.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }
	

//////////////////////////////////////////////////////////////////////unpublish crtbatch
	
   public function unpublish($id)
    {
		$status=0;
	    $crtbatch = Crtbatch::findOrFail($id);
        $crtbatch->status = $status;
        $crtbatch->update();
        return redirect()->route('admin.crtbatch.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }


///////////////////////////////////////////////////////////////////////publish Crtbatch	
	  public function publish($id)
    {
		$status=1;
	    $crtbatch = Crtbatch::findOrFail($id);
        $crtbatch->status = $status;
        $crtbatch->update();
        return redirect()->route('admin.crtbatch.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }
	
	
	
	
	
	
	
	
}
