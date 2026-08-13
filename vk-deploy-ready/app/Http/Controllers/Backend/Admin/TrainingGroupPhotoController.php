<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\GroupPhoto\StoreGroupPhoto;
use App\Models\Crttraining;
use App\Models\TrainingGroupPhoto;
use Illuminate\Http\Request;
use Response;

class TrainingGroupPhotoController extends Controller
{
    
    public function index()
    { 
        
        $alltrainings = Crttraining::where('status',1)->orderBy('title','asc')->get();
        
        return view('backend.training_group_photo.index', compact('alltrainings'));
    }
    public function store(StoreGroupPhoto $request)
    {
        // $request->validate([
        //     'file' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        // ]);
        $destinationPath = storage_path() . '/training_group_photo';
        //  check already exist photo
                $alreadyPhoto=TrainingGroupPhoto::where('training_id',$request->training_id)->pluck('file_name')->first();
           if(!empty($alreadyPhoto)){
                $outputPath=$destinationPath.'/'.$alreadyPhoto;
            if (file_exists($outputPath)) {
                unlink($outputPath);
            }
        }
        if ($request->hasFile('file')) {
            $image = $request->file('file');
            $fineName = $request->training_id.'_'.time().'.'.$image->getClientOriginalExtension();
            // $destinationPath = public_path('/group_photo');
            $image->move($destinationPath, $fineName);
            TrainingGroupPhoto::updateOrCreate(
                [
                    'training_id' => $request->training_id,
                ],
                [
                    'file_name' => $fineName,
                ]
            );
            $data['success'] = 1;
            $data['message'] = 'Uploaded Successfully!';
            return json_encode($data);
        } else {
            return abort('422');
        }
        // return back()->withFlashSuccess(__('alerts.backend.general.upload'));
    }



    public function getDoc(TrainingGroupPhoto $groupphoto){
        $filePath = storage_path("training_group_photo/" . $groupphoto->file_name);
        if (file_exists($filePath)) {
            return Response::file($filePath);
        }
        abort(400);
    }

    public function getTrainingPhoto(Crttraining $training){
        $data=array();        
            if($training->groupphoto !=null){
                    $data['training_photo_id']=$training->groupphoto->id;    
                }
                return json_encode($data); 
    }
}
