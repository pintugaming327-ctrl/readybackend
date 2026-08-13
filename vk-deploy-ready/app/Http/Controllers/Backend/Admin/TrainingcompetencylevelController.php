<?php

namespace App\Http\Controllers\Backend\Admin;


use App\Exceptions\GeneralException;
use App\Http\Controllers\Traits\FileUploadTrait;
use App\Http\Requests\Admin\StoreTrainingcompetencylevelRequest;
use App\Http\Requests\Admin\UpdateTrainingcompetencylevelRequest;
use App\Models\Trainingcompetencylevel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use DB;



class TrainingcompetencylevelController extends Controller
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
		
        return view('backend.trainingcompetencylevel.index');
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
        $trainingcompetencylevel = "";
	   
           $trainingcompetencylevel = Trainingcompetencylevel::whereNull('deleted_at')->orderBy('id', 'desc')->get();
		
        if (auth()->user()->isAdmin()) {
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
			$has_publish = true;
			$has_unpublish = true;
        }

        return DataTables::of($trainingcompetencylevel)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";                        

                if ($has_edit) {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.trainingcompetencylevel.edit', ['trainingcompetencylevel' => $q->id])])
                        ->render();
                    $view .= $edit;
                }

                if ($has_delete) {
                    $delete = view('backend.datatable.action-delete')
                        ->with(['route' => route('admin.trainingcompetencylevel.destroy', ['trainingcompetencylevel' => $q->id])])
                        ->render();
                    $view .= $delete;
                }
				
				 if ($has_publish || $has_unpublish) {
						if($q->status == 1){
                    $publish = view('backend.datatable.action-unpublish')
                        ->with(['route' => route('admin.trainingcompetencylevel.unpublish', ['id' => $q->id])])
                        ->render();
                    $view .= $publish;
						}else{
					   $unpublish = view('backend.datatable.action-publish')
                        ->with(['route' => route('admin.trainingcompetencylevel.publish', ['id' => $q->id])])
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
         return view('backend.trainingcompetencylevel.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTrainingcompetencylevelRequest $request)
    {
	    $m = DB::table('master_training_competency_level')->where('title_level',$request->title_level)->count();
        if($m>0){
            return back()->withFlashDanger(trans('Name Already Exit'));
        }else{
            $trainingcompetencylevel = Trainingcompetencylevel::create($request->all());
            $trainingcompetencylevel->created_by = auth()->user()->id;  
            
            $trainingcompetencylevel->save();
            return redirect()->route('admin.trainingcompetencylevel.index')->withFlashSuccess(trans('alerts.backend.general.created'));
            
        }   
    	
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Ministry  $ministry
     * @return \Illuminate\Http\Response
     */
    public function show(Crttier $crttier)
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
        $trainingcompetencylevel = Trainingcompetencylevel::findOrFail($id);
        return view('backend.trainingcompetencylevel.edit', compact('trainingcompetencylevel'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Ministry  $ministry
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTrainingcompetencylevelRequest $request, $id)
    {
       $m = DB::table('master_training_competency_level')->where('title_level',$request->title_level)->count();
        if($m>0){
            return back()->withFlashDanger(trans('Name Already Exit'));
           
        }else{
            $competencylevel = Trainingcompetencylevel::findOrFail($id);
           $competencylevel->update($request->all());
           $competencylevel->created_by = auth()->user()->id;
           $competencylevel->save();
           return redirect()->route('admin.trainingcompetencylevel.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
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
        $competencylevel = Trainingcompetencylevel::findOrFail($id);
        $competencylevel->deleted_at = $deleted_at;
        $competencylevel->update();
        return redirect()->route('admin.trainingcompetencylevel.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }
	

//////////////////////////////////////////////////////////////////////unpublish crtbatch
	
   public function unpublish($id)
    {
		$status=0;
	    $competencylevel = Trainingcompetencylevel::findOrFail($id);
        $competencylevel->status = $status;
        $competencylevel->update();
        return redirect()->route('admin.trainingcompetencylevel.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }


///////////////////////////////////////////////////////////////////////publish Crtbatch	
	  public function publish($id)
    {
		$status=1;
	    $competencylevel = Trainingcompetencylevel::findOrFail($id);
        $competencylevel->status = $status;
        $competencylevel->update();
        return redirect()->route('admin.trainingcompetencylevel.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }
	
	
	
	
	
	
	
	
}
