<?php

namespace App\Http\Controllers\Backend\Admin;


use App\Exceptions\GeneralException;
use App\Http\Controllers\Traits\FileUploadTrait;
use App\Http\Requests\Admin\StoreMinistryRequest;
use App\Http\Requests\Admin\UpdateMinistryRequest;
use App\Models\Ministry;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use DB;



class MinistryController extends Controller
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
			
        return view('backend.ministry.index');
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
        $ministry = "";
		
         $ministry =Ministry::whereNull('deleted_at')->orderBy('id', 'desc')->get();
        
	
		
        if (auth()->user()->isAdmin()) {
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
			$has_publish = true;
			$has_unpublish = true;
        }


        return DataTables::of($ministry)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";                          

                if ($has_edit) {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.ministry.edit', ['ministry' => $q->id])])
                        ->render();
                    $view .= $edit;
                }

                if ($has_delete) {
                    $delete = view('backend.datatable.action-delete')
                        ->with(['route' => route('admin.ministry.destroy', ['ministry' => $q->id])])
                        ->render();
                    $view .= $delete;
                }
				
				 if ($has_publish || $has_unpublish) {
						if($q->status == 1){
                    $publish = view('backend.datatable.action-unpublish')
                        ->with(['route' => route('admin.ministry.unpublish', ['id' => $q->id])])
                        ->render();
                    $view .= $publish;
						}else{
					   $unpublish = view('backend.datatable.action-publish')
                        ->with(['route' => route('admin.ministry.publish', ['id' => $q->id])])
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
         return view('backend.ministry.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreMinistryRequest $request)
    {
	    $m = DB::table('ministry')->where('ministry_name',$request->ministry_name)->where('deleted_at','!=','')->count();
        if($m>0){
            return back()->withFlashDanger(trans('Ministry Name Already Exit'));
        }else{
            $ministry = Ministry::create($request->all());
            $ministry->created_by = auth()->user()->id;
            $ministry->save();
            return redirect()->route('admin.ministry.index')->withFlashSuccess(trans('alerts.backend.general.created'));
            
        }   
    	
    }
	


    /**
     * Display the specified resource.
     *
     * @param  \App\Ministry  $ministry
     * @return \Illuminate\Http\Response
     */
    public function show(Ministry $ministry)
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
        $ministry = Ministry::findOrFail($id);
        return view('backend.ministry.edit', compact('ministry'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Ministry  $ministry
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateMinistryRequest $request, $id)
    {
       $m = DB::table('ministry')->where('ministry_name',$request->ministry_name)->where('deleted_at','!=','')->count();
        if($m>0){
            return back()->withFlashDanger(trans('Ministry Name Already Exit'));
           
        }else{
            $ministry = Ministry::findOrFail($id);
           $ministry->update($request->all());
           $ministry->created_by = auth()->user()->id;
           $ministry->save();
           return redirect()->route('admin.ministry.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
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
        
        $deleted_at =  date("Y-m-d h:i:s");
        $ministry = Ministry::findOrFail($id);
        $ministry->deleted_at = $deleted_at;
        $ministry->update();
        return redirect()->route('admin.ministry.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }
	

//////////////////////////////////////////////////////////////////////unpublish ministry
	
   public function unpublish($id)
    {
		$status=0;
	    $ministry = Ministry::findOrFail($id);
        $ministry->status = $status;
        $ministry->update();
        return redirect()->route('admin.ministry.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }


///////////////////////////////////////////////////////////////////////publish ministry	
	  public function publish($id)
    {
		$status=1;
	    $ministry = Ministry::findOrFail($id);
        $ministry->status = $status;
        $ministry->update();
        return redirect()->route('admin.ministry.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }
	
	
	
	
	
	
	
	
}
