<?php
namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\CheckcontentController;
use App\Http\Controllers\Controller;
use App\Models\Crttraining;
use App\Models\TrainingCurriculum;
use App\Http\Requests\Backend\UploadCurriculumRequest;
use DataTables;
use DB;
use File;
use Illuminate\Http\Request;
use PDF;
use Response;
use Storage;

class TrainingCurriculumController extends Controller
{

   

  


    // Get all data 
    public function getAllcurriculum(Crttraining $crt)
    {
               
        $training = $crt;
      $trainingcurriculum = TrainingCurriculum::where('crt_id',$training->id)->first();

        return view('backend.curriculum.create', compact('training','trainingcurriculum'));
    }

    public function storeCurriculum(UploadCurriculumRequest $request){
       
        $trainingcurriculum = TrainingCurriculum::where('crt_id',$request->crt_id)->first(); 

        header('Content-type: application/json');

        $requestData = [
            'crt_id' => $request->crt_id,            
        ];

        if ($request->hasFile('curriculum_file') && $request->file('curriculum_file')->isValid()) {
            $file=$request->file('curriculum_file');
            
            // $file_name=time().'.'.$file->getClientOriginalExtension();

            // $file = $request->file('curriculum_file');
            $filename =  $request->file('curriculum_file')->getClientOriginalName();
            $file_name = time().'-'.$filename;
           
            // Move the file to the storage path
            $path = storage_path() . '/curriculum';
            $file->move($path, $file_name);
            
            // Update the document file name in the request data
            $requestData['curriculum_file'] = $file_name;

            // Start pdf content check
            // $chkdata = CheckcontentController::checkContent($path, $file_name);

            // if (isset($chkdata['type']) && $chkdata['type'] == 'error') {
            //     return ['msg' => $chkdata['msg'], 'type'=> 'success'];
            // }
            // End pdf content check
        }
       
        if(isset($trainingcurriculum)){
            TrainingCurriculum::where('crt_id',$request->crt_id)->update($requestData);
        }
        else{
            TrainingCurriculum::create($requestData);
        }
        

        return redirect()->route('admin.curriculum.curriculum_all_session',['crt'=>$request->crt_id])->withFlashSuccess(trans('alerts.backend.general.created'));



    }

    public function getcurriculumfile($curriculumDoc){

        $filePath = storage_path("curriculum/" . $curriculumDoc);
    
        if (file_exists($filePath)) {
            return Response::file($filePath);
        }
        abort(404);
    }

    public function getCurriculumDoc(TrainingCurriculum  $curriculum){

        $filePath = storage_path("curriculum/" . $curriculum->curriculum_file);
    
        if (file_exists($filePath)) {
            return Response::file($filePath);
        }
        abort(404);
    }

    

}
