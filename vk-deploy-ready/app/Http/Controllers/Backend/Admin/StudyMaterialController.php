<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\CheckcontentController;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StoreFileUploadRequest;
use App\Http\Requests\Backend\StoreStudyMaterialRequest;
use App\Models\StudyMaterial;
use App\Models\StudyMaterialDetails;
use DB;
use Response;
class StudyMaterialController extends Controller
{
    public function index()
    { 
        return view('backend.study_material.index');
    }
    
    
            /**
     * Display a listing of Courses via ajax DataTable.
     *
     * @return \Illuminate\Http\Response
     */
    
     public function getData(Request $request)
     {
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $has_addfile = false;
    
        if (auth()->user()->isAdmin() ) {
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;
            $has_addfile = true;
        }elseif(auth()->user()->is_admin == 1){
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;
            $has_addfile = true;
        }
        
        $training_material = StudyMaterial::select('title','title_hindi','id','page','status')->orderBy('id', 'desc')->get();
        return DataTables::of($training_material)
            ->addIndexColumn()

            ->addColumn('action', function ($q) use ($has_edit, $has_delete,$has_publish,$has_unpublish, $has_addfile, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.study_material', 'label' => 'study_material', 'value' => $q->id]);
                }          

                if ($has_edit) {
                    $edit = '<a href="#" class="btn btn-xs btn-info mb-1 edit_modal_dialog" data-toggle="modal" data-target="#study_material_upload" data-id="' . $q->id . '"><i class="icon-pencil"></i></a> ';
                    $view .= $edit;
                }

                if ($has_delete) {
                    $delete = view('backend.datatable.action-delete')
                        ->with(['route' => route('admin.study_material.destroy', [$q->id])])
                        ->render();
                    $view .= $delete;
                }
                
               if ($has_publish || $has_unpublish) {
                        if($q->status == 1){
                    $publish = view('backend.datatable.action-unpublish')
                        ->with(['route' => route('admin.study_material.unpublish', ['id' => $q->id])])
                        ->render();
                    $view .= $publish;
                        }else{
                       $unpublish = view('backend.datatable.action-publish')
                        ->with(['route' => route('admin.study_material.publish', ['id' => $q->id])])
                        ->render();
                    $view .= $unpublish;        
                        }
                }

                $documentId = $q->id;
                if ($has_addfile) {
                    // Add File
                    $url_add = route('admin.study_material.upload_doc', ['id' => $documentId]);
                    $view .= '<a href="' . $url_add . '" class="btn btn-primary mb-1" style="margin-right: 5px;">Add File</a>';
                }

                // View File
                $url_view = route('admin.study_material.upload_doc_view', ['id' => $documentId]);
                $view .= '<a href="' . $url_view . '" class="btn btn-xs btn-info mb-1">View File</a>';
                
                return $view;

            })
            ->rawColumns(['action','actions', 'image','view_doc'])
            ->make();
     }
    
    
    

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.study_material.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreStudyMaterialRequest $request)
    {
        
        $request->request->add(['created_by'=>auth()->user()->id]);
        $request->request->add(['page'=>1]);
        StudyMaterial::create($request->only(['created_by','title_hindi','title','status','page']));

        return redirect()->route('admin.study_material.index')->withFlashSuccess(trans('alerts.backend.general.created'));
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
        return StudyMaterial::where('id',$id)->first();

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function updateAjax(StoreStudyMaterialRequest $request)
    {
        StudyMaterial::where('id',$request->studyId)  
         ->update($request->only(['created_by','title_hindi','title','status','page']));
         return ['msg' => 'Updated Successfully', 'type'=> 'sucess'];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        StudyMaterial::where('id', $id)->delete(); 
       return redirect()->route('admin.study_material.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }

    public function deleteDoc($id)
    {
        StudyMaterialDetails::where('id', $id)->delete(); 
       return redirect()->route('admin.study_material.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }

    /**unpublish***/ 
  
   public function unpublish($id)
   { 
       $status=0;
       StudyMaterial::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.study_material.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
   }


/*****  publish   ********/ 
    public function publish($id)
   {
       $status=1;
       StudyMaterial::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.study_material.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
   }


    public function getStudyMaterialDocument($materialDoc)
    {
        $filePath = storage_path("study_material/" . $materialDoc);
    
        if (file_exists($filePath)) {
            return Response::file($filePath);
        }
        abort(404);
    }

    public function uploadStudyMaterial(StoreFileUploadRequest $request)
    {
        $request->request->add(['created_by' => auth()->user()->id]);
        // Upload PDF
        $path = storage_path() . '/study_material';
    
        // Loop through files
        if (is_array($request->file('file'))) {
            foreach ($request->file('file') as $index => $file) {
                if ($file->isValid()) {
                    $title = is_array($request->title) ? $request->title[$index] : $request->title;
                    $title = is_array($title) ? implode(', ', $title) : $title;
    
                    // Handle title_hindi as array
                    $title_hindi = is_array($request->title_hindi) ? $request->title_hindi[$index] : $request->title_hindi;
                    $title_hindi = is_array($title_hindi) ? implode(', ', $title_hindi) : $title_hindi;
    
                    // Handle status as array
                    $status = is_array($request->status) ? $request->status[$index] : $request->status;
                    $status = is_array($status) ? implode(', ', $status) : $status;
    
                    $filetype = strtolower(preg_replace('/\\s+/', '_', $title));
                    $file_name = auth()->user()->emp_code . "_" . $filetype . "_" . time() . ".pdf";
                    $file->move($path, $file_name);
    
                    $requestData = [
                        'created_by' => auth()->user()->id,
                        'study_id' => $request->study_id,
                        'sub_title_hindi' => $title_hindi,
                        'sub_title' => $title,
                        'status' => $status, // Assign the modified status value
                        'document_file' => $file_name
                    ];
    
                    // Start pdf content check
                    $chkdata = CheckcontentController::checkContent($path, $file_name);
    
                    if (isset($chkdata['type']) && $chkdata['type'] == 'error') {
                        return redirect()->route('admin.study_material.index')->withFlashSuccess(trans($chkdata['msg']));
                    }
                    // End pdf content check
              
                    // Save Data
                    StudyMaterialDetails::create($requestData);
                }
            }
        }
        return redirect()->route('admin.study_material.index')->withFlashSuccess(trans('alerts.backend.general.created'));
    }
    
    
    

    function uploadStudyMaterialData($id) {
        $document_id = $id;
        $training_material  = DB::table('study_material')
            ->select('title','title_hindi')
            ->where(['id' => $document_id])
            ->get()->toArray();
            $doc_name = '';
            foreach ($training_material as $val) {
                $doc_name = $val->title.'('.$val->title_hindi.')';
            }
        return view('backend.study_material.upload_doc', compact('doc_name','document_id'));
    }

    // ******************************** Start Study Material View PDf ************************************

    function uploadStudyMaterialView($id) {

        $document_id = $id;
        $training_material  = DB::table('study_material')
            ->select('title','title_hindi')
            ->where(['id' => $document_id])
            ->get()->toArray();
            $doc_name = '';
            foreach ($training_material as $val) {
                $doc_name = $val->title.'('.$val->title_hindi.')';
            }
        return view('backend.study_material.upload_doc_view', compact('doc_name','document_id'));
    }

    public function getDataDocView(StudyMaterial $study)
    {
     
        $studyMaterialDetails = $study->getStudyMaterialDetails()->get();
 
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;

        if (auth()->user()->isAdmin() ) {
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;
        }elseif(auth()->user()->is_admin == 1){
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;
        }
        
        return DataTables::of($studyMaterialDetails)
            ->addIndexColumn()

            ->addColumn('action', function ($q) use ($has_edit, $has_delete,$has_publish,$has_unpublish,$study) {
                $view = "";
                $edit = "";
                $delete = "";
                         

                if ($has_edit) {
                    $edit = '<a href="#" class="btn btn-xs btn-info mb-1 edit_modal_dialog" data-toggle="modal" data-target="#study_material_upload" data-id="' . $q->id . '"><i class="icon-pencil"></i></a> ';
                    $view .= $edit;
                    
                }

                if ($has_delete) {
                    $delete = view('backend.datatable.action-del_btn')
                        ->with(['route' => route('admin.study_material.upload_doc_view.destroy', ['id' => $q->id,'study_id' =>$study])])
                        ->render();
                    $view .= $delete;
                }
                
               if ($has_publish || $has_unpublish) {
                        if($q->status == 1){
                            $publish = view('backend.datatable.action-unpublish')
                                ->with(['route' => route('admin.study_material.upload_doc_view.unpublish', ['id' => $q->id,'study_id' =>$study])])
                                ->render();
                            $view .= $publish;
                        }else{
                            $unpublish = view('backend.datatable.action-publish')
                                ->with(['route' => route('admin.study_material.upload_doc_view.publish', ['id' => $q->id,'study_id' =>$study])])
                                ->render();
                            $view .= $unpublish;        
                        }
                }
                
                return $view;


                
            })

            ->addColumn('view_doc', function ($q) {
                return '<a href="' . route('admin.study_material.materialdocView', ['materialDoc' => $q->document_file ?? '#']) . '"  style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top" title="View Document"> <img src="' . url('/assets/img/PDF_file_icon.svg.webp' . $q->crt_id . '/' . $q->documents) . '" width="30" height="35"></a>';
            })

            ->rawColumns(['action','actions', 'image','view_doc'])
            ->make();
    }

    /**unpublish***/ 
  
    public function docUnPublish($id,$study_id)
    { 
        $status=0;
        StudyMaterialDetails::where('id', $id)
            ->update(['status' => $status]);
        return redirect()->route('admin.study_material.upload_doc_view', ['id' => $study_id])->withFlashSuccess(trans('alerts.backend.general.updated'));    
    }


    /*****  publish   ********/ 
    public function docPublish($id,$study_id)
    {
       $status=1;
       StudyMaterialDetails::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.study_material.upload_doc_view', ['id' => $study_id])->withFlashSuccess(trans('alerts.backend.general.updated'));
    }

    public function docDestroy($id,$study_id)
    {
        StudyMaterialDetails::where(['id' => $id, 'study_id' => $study_id])->delete(); 
       return redirect()->route('admin.study_material.upload_doc_view', ['id' => $study_id])->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }

    public function docEdit($id)
    {
        return StudyMaterialDetails::where('id',$id)->first();
    }

    public function docUpdate(StoreStudyMaterialRequest $request)
    {
        header('Content-type: application/json');
        $requestData = [
            'created_by' => auth()->user()->id,
            'sub_title_hindi' => $request->title_hindi,
            'sub_title' => $request->title,
            'status' => $request->status,
        ];

        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $file = $request->file('file');
            $filetype = strtolower(preg_replace('/\\s+/', '_', $request->title));
            $file_name = auth()->user()->emp_code . "_" . $filetype . "_" . time() . ".pdf";
            
            // Move the file to the storage path
            $path = storage_path() . '/study_material';
            $file->move($path, $file_name);
            
            // Update the document file name in the request data
            $requestData['document_file'] = $file_name;

            // Start pdf content check
            $chkdata = CheckcontentController::checkContent($path, $file_name);

            if (isset($chkdata['type']) && $chkdata['type'] == 'error') {
                return ['msg' => $chkdata['msg'], 'type'=> 'success'];
            }
            // End pdf content check
        }

        // Update Data
        StudyMaterialDetails::where('id', $request->studyId)->update($requestData);
        return ['msg' => 'Updated Successfully', 'type'=> 'success'];
    }



    function archivedStudyindex() {
        return view('backend.study_material.archived-study-material');
    }

    public function archivedStudyData()
    {
        $training_material = StudyMaterial::select('title','title_hindi','id','page','status')->where('status',1)->orderBy('id', 'desc')->get();
        return DataTables::of($training_material)
            ->addIndexColumn()

            ->addColumn('action', function ($q) {
                $view = '';
                $documentId = $q->id;
                $url_view = route('admin.study_material.archived-study-material-view', ['id' => $documentId]);
                $view .= '<a href="' . $url_view . '" class="btn btn-xs btn-info mb-1">View File</a>';
                return $view;

            })
            ->rawColumns(['action'])
            ->make();
    }

    function archivedStudyMaterialView($id) {

        $document_id = $id;
        $training_material  = DB::table('study_material')
            ->select('title','title_hindi')
            ->where(['id' => $document_id])
            ->get()->toArray();
            $doc_name = '';
            foreach ($training_material as $val) {
                $doc_name = $val->title.'('.$val->title_hindi.')';
            }
        return view('backend.study_material.archived-study-material-view', compact('doc_name','document_id'));
    }

    public function archivedStudyMaterialDocView(StudyMaterial $study)
    {
     
        $studyMaterialDetails = $study->getStudyMaterialDetails()->get();
 
        return DataTables::of($studyMaterialDetails)
            ->addIndexColumn()

            ->addColumn('view_doc', function ($q) {
                return '<a href="' . route('admin.study_material.materialdocView', ['materialDoc' => $q->document_file ?? '#']) . '"  style="font-size: 25px" target="_blank" data-toggle="tooltip" data-placement="top" title="View Document"> <img src="' . url('/assets/img/PDF_file_icon.svg.webp' . $q->crt_id . '/' . $q->documents) . '" width="30" height="35"></a>';
            })

            ->rawColumns(['image','view_doc'])
            ->make();
    }
    
    
}
