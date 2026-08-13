<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseraUpgrad;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use DB;

class CourseraupgradController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        return view('backend.courseraupgrad.index');
    }

    public function getData(Request $request)
    {

        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $courseraupGrad = "";

        $courseraupGrad = CourseraUpgrad::whereNull('deleted_at')->orderBy('id', 'desc')->get();



        if (auth()->user()->isAdmin()) {
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;
        }


        return DataTables::of($courseraupGrad)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";

                if ($has_edit) {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.courseraupgrad.edit', ['courseraupgrad' => $q->id])])
                        ->render();
                    $view .= $edit;
                }

                if ($has_delete) {
                    $delete = view('backend.datatable.action-delete')
                        ->with(['route' => route('admin.courseraupgrad.destroy', ['courseraupgrad' => $q->id])])
                        ->render();
                    $view .= $delete;
                }
                if ($has_publish || $has_unpublish) {
                        if($q->status == 1){
                    $publish = view('backend.datatable.action-unpublish')
                        ->with(['route' => route('admin.courseraupgrad.unpublish', ['id' => $q->id])])
                        ->render();
                    $view .= $publish;
                        }else{
                       $unpublish = view('backend.datatable.action-publish')
                        ->with(['route' => route('admin.courseraupgrad.publish', ['id' => $q->id])])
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
        return view('backend.courseraupgrad.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $m = DB::table('coursera_upgrad')->where('course_name', $request->course_name)->where('deleted_at', '!=', '')->count();
        if ($m > 0) {
            return back()->withFlashDanger(trans('Courses Name Already Exit'));
        } else {
            $year = date('Y');
            $courseraupgrad = CourseraUpgrad::create($request->all());
            $courseraupgrad->created_by = auth()->user()->id;
            $courseraupgrad->year_id = $year;
            $courseraupgrad->save();
            return redirect()->route('admin.courseraupgrad.index')->with('success', 'Courses Submit successfully!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {}

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $courseraupgrad = CourseraUpgrad::findOrFail($id);
        return view('backend.courseraupgrad.edit', compact('courseraupgrad'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $ministry = CourseraUpgrad::findOrFail($id);
        $ministry->update($request->all());
        $ministry->created_by = auth()->user()->id;
        $ministry->save();
        return redirect()->route('admin.courseraupgrad.index')->with('success', 'Update Courses successfully!');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $rows = array_map('str_getcsv', file($path));
        $header = array_map('strtolower', $rows[0]);
        unset($rows[0]);
        $year = date('Y');
        $created_by = auth()->user()->id;
        foreach ($rows as $row) {
            $data = array_combine($header, $row);

            CourseraUpgrad::create([
                'year_id' => $year,
                'course_name' => preg_replace('/[^A-Za-z0-9\s]/', '', $data['course_name'] ?? '') ?? '',
                'provider' => $data['provider'] ?? '',
                'theme' => $data['theme'] ?? '',
                'mapped_roles' => $data['mapped_roles'] ?? '',
                'platform' => $data['platform'] ?? '',
                'duration' => $data['duration'] ?? '',
                'course_fee' => $data['fee'] ?? 0,
                'competency_area' => $data['competency_area'] ?? '',
                'competency_theme' => $data['competency_theme'] ?? '',
                'created_by' => $created_by,
                'status' => 1,

            ]);
        }

        return redirect()->back()->with('success', 'Courses uploaded successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $deleted_at =  date("Y-m-d h:i:s");
        $ministry = CourseraupGrad::findOrFail($id);
        $ministry->deleted_at = $deleted_at;
        $ministry->update();
        return redirect()->route('admin.courseraupgrad.index')->with('success', 'Courses deleted successfully!');
    }



    public function unpublish($id)
    {
         CourseraUpgrad::where('id', $id)->update([
        'status' => 0
    ]);
        return redirect()->route('admin.courseraupgrad.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }


    ///////////////////////////////////////////////////////////////////////publish Designations 
    public function publish($id)
    {
       CourseraUpgrad::where('id', $id)->update([
        'status' => 1
    ]);
        return redirect()->route('admin.courseraupgrad.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }
}
