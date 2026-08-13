<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\MandatoryCoursesRequirement;
use App\Models\Year;
use Illuminate\Http\Request;
use DataTables;
use DB;

class MandatoryCoursesRequirementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       
        
        return view('backend.mandatorycoursesrequirement.index');
    }

    public function getData(Request $request)
    {
       
      
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;
       
        $allmandatoryCoursesRequirement = DB::table('mandatory_course_requirement')
                                            ->leftjoin('tracks', 'mandatory_course_requirement.track_id', '=', 'tracks.id')
                                            ->leftjoin('mandatory_type', 'mandatory_course_requirement.type', '=', 'mandatory_type.id')
                                            ->leftjoin('designations', 'mandatory_course_requirement.designations_id', '=', 'designations.id')
                                            ->select('mandatory_course_requirement.id','tracks.name as trackname','year','requirement_count','mandatory_type.name as mandatoryname','designations.designation as designations')
                                            ->orderBy('mandatory_course_requirement.id', 'desc')->get();
        return DataTables::of($allmandatoryCoursesRequirement)
            ->addIndexColumn()
            
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                      
                $edit = view('backend.datatable.action-edit')
                ->with(['route' => route('admin.mandatorycourserequirement.edit', [$q->id])])
                ->render();
                $view = $edit;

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
        $year = Year::select('year')->where('status','=','1')->where('year','>=','2021')->orderBy('year','desc')->get();
        $tracks = DB::table('tracks')->where('status','=','1')->where('id','!=','3')->get();
        $mandatorytype = DB::table('mandatory_type')->get();
        $designations = DB::table('designations')->where('status','=','1')->get();
        return view('backend.mandatorycoursesrequirement.create',compact('tracks','year','mandatorytype','designations'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

         MandatoryCoursesRequirement::create([
            'track_id' => $request->track_id,
            'year' => $request->year,
            'requirement_count' => $request->requirement_count,
            'type' => $request->type,
            'designations_id' => $request->designations_id,                       
        ]);
        

        return redirect()->route('admin.mandatorycourserequirement.index')->withFlashSuccess(trans('alerts.backend.general.created'));
        
        
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $mandatorycourserequirement = MandatoryCoursesRequirement::where('id',$id)->first();
        $year = Year::select('year')->where('status','=','1')->where('year','>=','2021')->orderBy('year','desc')->get();
        $tracks = DB::table('tracks')->where('status','=','1')->where('id','!=','3')->get();
        $mandatorytype = DB::table('mandatory_type')->get();
        $designations = DB::table('designations')->where('status','=','1')->get();
        
    
        return view('backend.mandatorycoursesrequirement.edit', compact('tracks','mandatorycourserequirement','year','mandatorytype','designations'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {
       
        
        MandatoryCoursesRequirement::where('id',$id)->update([
            'track_id' => $request->track_id,
            'year' => $request->year,
            'requirement_count' => $request->requirement_count,
            'type' => $request->type,
            'designations_id' => $request->designations_id,          
        ]);
        

        return redirect()->route('admin.mandatorycourserequirement.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
