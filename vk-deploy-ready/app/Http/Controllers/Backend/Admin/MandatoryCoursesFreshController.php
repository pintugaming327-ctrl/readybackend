<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\MandatoryCoursesFresh;
use App\Models\Course;
use App\Models\Year;
use Illuminate\Http\Request;
use DataTables;
use DB;

class MandatoryCoursesFreshController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       
        
        return view('backend.mandatorycoursesfresh.index');
    }

    public function getData(Request $request)
    {
       
      
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;
       
        $allmandatoryCoursesFresh = MandatoryCoursesFresh::orderBy('id', 'desc')->get();
        return DataTables::of($allmandatoryCoursesFresh)
            ->addIndexColumn()
            ->addColumn('courses_type', function ($q) use ($has_delete, $request) {
                $mandatory_type =  DB::table('mandatory_type')->where('id','=',$q->work_area)->first();
                
                return $mandatory_type->name;
               
            })
            ->addColumn('courses_name', function ($q) use ($has_delete, $request) {
                $mandatory_type =  DB::table('mandatory_course_list_pivot')->join('courses','courses.id','=','mandatory_course_list_pivot.course_id')
                        ->select('courses.title')->where('mandatory_course_list_pivot.mandatory_courses_fresh_id','=',$q->id)->first();
                
                return isset($mandatory_type->title)?$mandatory_type->title:'';
               
            })
            ->addColumn('category', function ($q) use ($has_delete, $request) {
                                      
                return $q->category->name;

            })
            ->addColumn('designation', function ($q) use ($has_delete, $request) {
                $designation = DB::table("mandatory_designation_pivot")
                ->join('designations', 'mandatory_designation_pivot.designations_id', '=', 'designations.id')
                ->where('mandatory_designation_pivot.mandatory_courses_fresh_id', $q->id)
                ->select('designation')
                ->pluck('designation');     
                                
                return json_decode($designation);

            })
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                      
                $edit = view('backend.datatable.action-edit')
                ->with(['route' => route('admin.mandatorycoursesfresh.edit', [$q->id])])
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
        $course = Course::select('title','id')->orderBy('id','desc')->get();
        $mandatorytype = DB::table('mandatory_type')->get();
        $workareacategories = DB::table('work_area_categories')->get();
        $coursedifficulty = DB::table('course_difficulty')->where('status','=','1')->get();
        $designations = DB::table('designations')->where('status','=','1')->get();
        return view('backend.mandatorycoursesfresh.create',compact('year','course','mandatorytype','workareacategories','coursedifficulty','designations'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $MandatoryCourses = MandatoryCoursesFresh::create([
            'duration' => $request->duration,
            'category_grouping' => $request->category_grouping,
            'alternates_grouping' => '0',
            'mandatory_category' => $request->mandatory_category,
            'mandatory_difficulty' => $request->mandatory_difficulty,
            'display_title' => $request->display_title,
            'work_area' => $request->work_area,
            'mandatory_year' => $request->mandatory_year,         
        ]);
        $lastInsertedId = $MandatoryCourses->id;
        $course_id = $request->course_id;
        $designations_id = $request->designations_id;

        MandatoryCoursesFresh::where('id', $lastInsertedId)
       ->update([
           'alternates_grouping' => $lastInsertedId
        ]);
        DB::table('mandatory_course_list_pivot')->insert(['mandatory_courses_fresh_id' => $lastInsertedId, 'course_id' => $course_id]);

        foreach($designations_id as $designationsid){
            DB::table('mandatory_designation_pivot')->insert(['mandatory_courses_fresh_id' => $lastInsertedId, 'designations_id' => $designationsid]);
        }

        return redirect()->route('admin.mandatorycoursesfresh.index')->withFlashSuccess(trans('alerts.backend.general.created'));
        
        
        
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
        $mandatorycoursesfresh = MandatoryCoursesFresh::where('id',$id)->first();
        $year = Year::select('year')->where('status','=','1')->where('year','>=','2021')->orderBy('year','desc')->get();
        $course = Course::select('title','id')->orderBy('id','desc')->get();
        $mandatorytype = DB::table('mandatory_type')->get();
        $workareacategories = DB::table('work_area_categories')->get();
        $coursedifficulty = DB::table('course_difficulty')->where('status','=','1')->get();
        $designations = DB::table('designations')->where('status','=','1')->pluck('designation','id');
        $mandatorycourselistpivot = DB::table('mandatory_course_list_pivot')->where('mandatory_courses_fresh_id','=',$id)->first();
        $mandatorydesignationpivot = DB::table('mandatory_designation_pivot')->select('designations_id')->where('mandatory_courses_fresh_id','=',$id)->get();        
        $man_designation = array();
        foreach ($mandatorydesignationpivot as $key => $value) {
            $man_designation[] = $value->designations_id;
        }
    
        return view('backend.mandatorycoursesfresh.edit', compact('man_designation','mandatorydesignationpivot','mandatorycourselistpivot','mandatorycoursesfresh','year','course','mandatorytype','workareacategories','coursedifficulty','designations'));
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
       
        
         MandatoryCoursesFresh::where('id',$id)->update([
            'duration' => $request->duration,
            'category_grouping' => $request->category_grouping,
            'alternates_grouping' => '0',
            'mandatory_category' => $request->mandatory_category,
            'mandatory_difficulty' => $request->mandatory_difficulty,
            'display_title' => $request->display_title,
            'work_area' => $request->work_area,
            'mandatory_year' => $request->mandatory_year,            
        ]);
        $course_id = $request->course_id;
        DB::table('mandatory_course_list_pivot')->where('mandatory_courses_fresh_id','=',$id)->update(['course_id' => $course_id]);
        

        DB::table('mandatory_designation_pivot')->where('mandatory_courses_fresh_id','=',$id)->delete();
        $designations_id = $request->designations_id;
        foreach($designations_id as $designationsid){
            DB::table('mandatory_designation_pivot')->insert(['mandatory_courses_fresh_id' => $id, 'designations_id' => $designationsid]);
        }

        return redirect()->route('admin.mandatorycoursesfresh.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
        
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
