<?php

namespace App\Http\Controllers\Backend\Admin;


use App\Exceptions\GeneralException;
use App\Http\Controllers\Traits\FileUploadTrait;
use App\Http\Requests\Admin\StoreDifficultyRequest;
use App\Http\Requests\Admin\UpdateDifficultyRequest;
use App\Models\Difficulty;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;



class DifficultyController extends Controller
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
		
		
        return view('backend.difficulty.index');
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
        $difficulty = "";
		
		 $difficulty =Difficulty::whereNull('deleted_at')->orderBy('id', 'desc')->get();    
        if (auth()->user()->isAdmin()) {
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
			$has_publish = true;
			$has_unpublish = true;
        }


        return DataTables::of($difficulty)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";                        

                if ($has_edit) {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.difficulty.edit', ['difficulty' => $q->id])])
                        ->render();
                    $view .= $edit;
                }

                if ($has_delete) {
                    $delete = view('backend.datatable.action-delete')
                        ->with(['route' => route('admin.difficulty.destroy', ['difficulty' => $q->id])])
                        ->render();
                    $view .= $delete;
                }
				
				 if ($has_publish || $has_unpublish) {
						if($q->status == 1){
                    $publish = view('backend.datatable.action-unpublish')
                        ->with(['route' => route('admin.difficulty.unpublish', ['id' => $q->id])])
                        ->render();
                    $view .= $publish;
						}else{
					   $unpublish = view('backend.datatable.action-publish')
                        ->with(['route' => route('admin.difficulty.publish', ['id' => $q->id])])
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
         return view('backend.difficulty.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
		
        $validatedData = $request->validate([
            'name' => 'required|max:50|unique:course_difficulty,name|regex:/^[a-zA-Z\s]+$/',
        ]);
            
	$difficulty = Difficulty::create($request->all());
    $difficulty->created_by = auth()->user()->id;
    $difficulty->save();
	return redirect()->route('admin.difficulty.index')->withFlashSuccess(trans('alerts.backend.general.created'));
    }
	


    /**
     * Display the specified resource.
     *
     * @param  \App\Ministry  $ministry
     * @return \Illuminate\Http\Response
     */
    public function show(Difficulty $difficulty)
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
        $difficulty = Difficulty::findOrFail($id);
        return view('backend.difficulty.edit', compact('difficulty'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Ministry  $ministry
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDifficultyRequest $request, $id)
    {
       $validatedData = $request->validate([
            'name' => 'required|max:50|unique:course_difficulty,name|regex:/^[a-zA-Z\s]+$/',
        ]);
       
       $difficulty = Difficulty::findOrFail($id);
       $difficulty->update($request->all());
       $difficulty->created_by = auth()->user()->id;
       $difficulty->save();
        return redirect()->route('admin.difficulty.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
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
        $difficulty = Difficulty::findOrFail($id);
        $difficulty->deleted_at = $deleted_at;
        $difficulty->update();
        return redirect()->route('admin.difficulty.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }
	

//////////////////////////////////////////////////////////////////////unpublish difficulty
	
   public function unpublish($id)
    {
		$status=0;
	    $difficulty = Difficulty::findOrFail($id);
        $difficulty->status = $status;
        $difficulty->update();
        return redirect()->route('admin.difficulty.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }


///////////////////////////////////////////////////////////////////////publish difficulty	
	  public function publish($id)
    {
		$status=1;
	    $difficulty = Difficulty::findOrFail($id);
        $difficulty->status = $status;
        $difficulty->update();
        return redirect()->route('admin.difficulty.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }
	
	
	
	
	
	
	
	
}
