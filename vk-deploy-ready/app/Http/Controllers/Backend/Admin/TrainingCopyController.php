<?php
namespace App\Http\Controllers\Backend\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\TrainingCopy\StoreTrainingCopyRequest;
use App\Http\Requests\Backend\TrainingCopy\UpdateTrainingCopyRequest;
use App\Models\Category;
use App\Models\Cities;
use App\Models\States;
use App\Models\Track;
use App\Models\TrainingCopy;
use App\Models\Venue;
use App\Models\Year;
use DataTables;
use DB;
use GeoIp2\Model\City;
use NunoMaduro\Collision\Adapters\Phpunit\State;

class TrainingCopyController extends Controller
{
    public function index()
    { 
        
        return view('backend.trainingCopy.index');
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
                     
                 
         $officeLocation = auth()->user()->officeLocation->parent_office_id;;
         $adminData = DB::table('user_tracks')->where('user_id', auth()->user()->id)->get();
 
         $authorizedTracks = $adminData->pluck('track_id');
         $authorizedStates = $adminData->pluck('state_id');
        
         if (auth()->user()->is_admin===1  && $authorizedStates->search(44) ===0  && $officeLocation==0) {
             
             $authorizedTracks = Track::pluck('id');
            $authorizedStates = States::pluck('id');
         }
         
         if (auth()->user()->isAdmin() ) {
             $has_view = true;
             $has_edit = true;
             $has_delete = true;
             $has_publish = true;
             $has_unpublish = true;
         }elseif(auth()->user()->is_admin == 1){
             $has_view = true;
             $has_edit = true;
             $has_delete = false;
             $has_publish = true;
             $has_unpublish = true;
         }
         $tainingcopy = TrainingCopy::
                        join('venues','venues.id','training_copies.venue_id')
                        ->select('training_copies.id as id','training_copies.title','training_copies.title_hindi','venues.address','training_copies.status')
                        ->whereIn('venues.state',$authorizedStates)
                        ->orderBy('venues.address','ASC')
         ->get();
         
         return DataTables::of($tainingcopy)
             ->addIndexColumn()
             ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                 $view = "";
                 $edit = "";
                 $delete = "";
                         
                 if ($has_edit) {
                     $edit = view('backend.datatable.action-edit')
                         ->with(['route' => route('admin.trainingcopy.edit', [$q->id])])
                         ->render();
                     $view .= $edit;
                 }
 
                 if ($has_delete) {
                     $delete = view('backend.datatable.action-delete')
                         ->with(['route' => route('admin.trainingcopy.destroy', [$q->id])])
                         ->render();
                     $view .= $delete;
                 }
                 
                if ($has_publish || $has_unpublish) {
                         if($q->status == 1){
                     $publish = view('backend.datatable.action-unpublish')
                         ->with(['route' => route('admin.trainingcopy.unpublish', ['id' => $q->id])])
                         ->render();
                     $view .= $publish;
                         }else{
                        $unpublish = view('backend.datatable.action-publish')
                         ->with(['route' => route('admin.trainingcopy.publish', ['id' => $q->id])])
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
        $years = Year::where('status', '1')->orderBy('year', 'desc')->pluck('year', 'id')->prepend('Please select', '');
        $category = Category::pluck('name','id as category_id')->prepend('Please select', '');
        


        $officeLocation = auth()->user()->officeLocation->parent_office_id;;
        $adminData = DB::table('user_tracks')->where('user_id', auth()->user()->id)->get();


        $authorizedStates = $adminData->pluck('state_id');
        
        if (auth()->user()->is_admin===1  && $authorizedStates->search(44) ===0  && $officeLocation==0) {
            
     
           $authorizedStates = States::pluck('id');
        }
        
        $state = States::whereIn('id',$authorizedStates)->where('status', '=', 1)->pluck('state', 'id')->prepend('Please select', '');
        
        return view('backend.trainingCopy.create',compact('years','category','state'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTrainingCopyRequest $request)
    {
		$data=array(
            
            'created_by'=>auth()->user()->id,
            'venue_id'=>(int)$request->venue,
            'title'=>$request->title,
            'title_hindi'=>$request->title_hindi,
            'status'=>(int)$request->status,
        );
        
    $tainingcopy = TrainingCopy::create($data);
	
    $tainingcopy->save();
    return redirect()->route('admin.trainingcopy.index')->withFlashSuccess(trans('alerts.backend.general.created'));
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
        $years = Year::where('status', '1')->orderBy('year', 'desc')->pluck('year', 'id')->prepend('Please select', '');
        $category = Category::where('status', '=', 1)->pluck('name','id as category_id')->prepend('Please select', '');
        $trainingcopy = TrainingCopy::where('id',$id)->first();
        $venue=Venue::where('id',$trainingcopy->venue_id)->first();
        $officeLocation = auth()->user()->officeLocation->parent_office_id;;
        $adminData = DB::table('user_tracks')->where('user_id', auth()->user()->id)->get();


        $authorizedStates = $adminData->pluck('state_id');
        
        if (auth()->user()->is_admin===1  && $authorizedStates->search(44) ===0  && $officeLocation==0) {
            
     
           $authorizedStates = States::pluck('id');
        }
        $state = States::whereIn('id',$authorizedStates)->where('status', '=', 1)->pluck('state', 'id')->prepend('Please select', '');
        $city=Cities::where('id',$venue->city)->where('status', '=', 1)->pluck('city', 'id');
    
        return view('backend.trainingCopy.edit', compact('trainingcopy','category','years','state','venue','city'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTrainingCopyRequest $request, $id)
    {    
        $request->request->add(['created_by' => auth()->user()->id]);
        TrainingCopy::where('id', $id)->update($request->only(['title','title_hindi','status','venue_id','created_by']));
        return redirect()->route('admin.trainingcopy.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       TrainingCopy::where('id', $id)->delete(); 
       return redirect()->route('admin.trainingcopy.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }

    //////////////////////////////////////////////////////////////////////unpublish Designations
  
   public function unpublish($id)
   { 
       $status=0;
       TrainingCopy::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.trainingcopy.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
   }


///////////////////////////////////////////////////////////////////////publish Designations 
     public function publish($id)
   {
       $status=1;
        TrainingCopy::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.trainingcopy.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
   }



      /**
     * get Training
     */
    public function getTraining(Year $year,Category $category)
    {
        $existing_trainings = DB::table('crttrainings')
            ->select('crttrainings.*')
            ->where('status', 1)
            ->where('year_id', $year->id)
            ->where('category_id', $category->id)           
            ->orderBy('id', 'desc')
            ->pluck('title', 'id');
           
        return json_encode($existing_trainings);
    }

        // get venue by state and city
    public function venueFilter($cityid,$stateid)
    {
        
        $venue = Venue::
                    where("state",$stateid)
                    ->where("city",$cityid)
                    ->where("status",1)
                    ->select("address","id")
                    ->pluck('address','id');
                return json_encode($venue);
    }

}
