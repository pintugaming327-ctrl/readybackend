<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Traits\FileUploadTrait;
use App\Http\Requests\Admin\StoreCategoriesRequest;
use App\Http\Requests\Admin\UpdateCategoriesRequest;
use App\Models\Category;
use App\Models\Ministry;
use App\Models\Departments;
use App\Models\Track;
use App\Models\Locations;
use DB;
use App\Models\MinistryCategories;
use App\Models\DepartmentCategories;
use App\Models\OfficeCategories;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;

class CategoriesController extends Controller
{

    use FileUploadTrait;

    /**
     * Display a listing of Category.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        
       return view('backend.categories.index');
    }

    public function massActions(Request $request)
    {   
        
        if($request->method == 1){
            $categories = $request->bulkCheck;
            foreach($categories as $category){
                $category = Category::findOrFail($category);
                $category->status = '0';
                $category->update();
            }
            return back()->withFlashSuccess(__('Categories Successfully Unpublished'));

        }else if($request->method == 2){
            $categories = $request->bulkCheck;
            $deleteCount = 0;
            foreach($categories as $category){
                $category = Category::findOrFail($category);
                if($category->status != 1 && $category->courses->where('published',1)->count() == 0){
                    $category->delete();
                    $deleteCount++;
                }
            }
            if($deleteCount > 0){
                return back()->withFlashSuccess(__('alerts.backend.general.deleted'));
            }else{
                return back()->withFlashWarning(__('Some Categories have 1 or more published Courses hence were not deleted'));
            }
        }
    }

    public function massCreate()
    {

        $blankArr = array("" => "Please select");
        $track = $blankArr;
        $courses = \App\Models\Course::ofTeacher()->get();
        $courses_ids = $courses->pluck('id');
        $courses = $courses->pluck('title', 'id')->prepend('Please select', '');
        $lessons = \App\Models\Lesson::whereIn('course_id', $courses_ids)->get()->pluck('title', 'id')->prepend('Please select', '');
        $ministry = Ministry::where('status', '=', 1)->pluck('ministry_name', 'id');
        if(auth()->user()->is_admin == 1){
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')
                          ->where('user_details.user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;
          
          $usertrack = DB::table('user_tracks')->where('user_id',auth()->user()->id)->pluck('track_id');
                 $trackId= json_decode(json_encode($usertrack), TRUE);
            $departments = Departments::where('id', '=', $deptId)->pluck('department_name', 'id');
            $track = DB::table("tracks")->whereIn('id', $trackId)->where("department_id",$deptId)->where("status","1")->select("name","id")->pluck('name','id');
        }else{
            $departments = Departments::where('status', '=', 1)->pluck('department_name', 'id')->prepend('Please select', '');
        }
        $locations = Locations::where('status', '=', 1)->pluck('office_name', 'id');
        return view('backend.categories.bulk_create', compact('courses', 'lessons','ministry','departments','locations','track'));

    }

    public function massStore(Request $request)
    {

        $rules = [
            'categories' =>'required|array',
            'categories.*.department_id' =>'required|integer|exists:departments,id',
            'categories.*.tracks' =>'required|integer|exists:tracks,id',
            'categories.*.name' =>'required|string|regex:/^[a-zA-Z\s]+$/',
            'categories.*.short_name' =>'required|string|regex:/^[a-zA-Z\s]+$/',            
            'categories.*.status' =>'required|integer|between:-1,2',
        ];

        $request->validate($rules);
        $index=0;
        $fails = 0;

        foreach($request->categories as $category)
        {
            $categoryCheck = Category::where('slug','=',\Illuminate\Support\Str::slug($category['name']))->first();
            if(empty($categoryCheck)){
                $categoryAdd = new  Category();
                $categoryAdd->name = $category['name'];
                $categoryAdd->slug = \Illuminate\Support\Str::slug($category['name']);
                $categoryAdd->short_name = $category['short_name'];                
                $categoryAdd->department_id = $category['department_id'];
                $categoryAdd->track_id = $category['tracks'];
                $categoryAdd->moodle_cat_ref_id = "0";
                $categoryAdd->status = $category['status'];
                $categoryAdd->save();
            }else{
                $fails++;
            }
            $index++;
        }

        return redirect()->route('admin.categories.index')->withFlashSuccess('Created '.($index-$fails).'/'.$index.' Categories Successfully');
    }

    /**
     * Display a listing of Courses via ajax DataTable.
     *
     * @return \Illuminate\Http\Response
     */
    public function getData(Request $request)
    {
      if(!($request->ajax())){
            abort('404');
        }
        
        $has_view = true;
        $has_delete = true;
        $has_edit = true;
		$has_publish = true;
		$has_unpublish = true;
        $categories = "";


        if (request('show_deleted') == 1) {           
            $categories = Category::onlyTrashed()->orderBy('created_at', 'desc')->get();
        } else {
          if(auth()->user()->is_admin == 1){
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')
                          ->where('user_details.user_id', '=', $userId)->get();
            $usertrack = DB::table('user_tracks')->where('user_id',auth()->user()->id)->pluck('track_id');
                 $trackId= json_decode(json_encode($usertrack), TRUE);    
            $deptId = $userdetails[0]->department_id;
          
            $categories = Category::whereIn('track_id',$trackId)->orderBy('created_at', 'desc')->get();
        
        }else{
            $categories = Category::orderBy('created_at', 'desc')->get();
        }
            
        }

        if (auth()->user()->can('category_view')) {
            $has_view = true;
        }
        if (auth()->user()->can('category_edit')) {
            $has_edit = true;
        }
        if (auth()->user()->can('category_delete')) {
            $has_delete = true;
        }
		$has_publish = true;
		$has_unpublish = true;

        return DataTables::of($categories)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.categories', 'label' => 'category', 'value' => $q->id]);
                }

                if ($has_edit) {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.categories.edit', ['category' => $q->id])])
                        ->render();
                    $view .= $edit;
                }

                if ($has_delete) {
                    $delete = view('backend.datatable.action-delete')
                        ->with(['route' => route('admin.categories.destroy', ['category' => $q->id])])
                        ->render();
                    $view .= $delete;
                }
				
					 if ($has_publish || $has_unpublish) {
						if($q->status == 1){
                    $publish = view('backend.datatable.action-unpublish')
                        ->with(['route' => route('admin.categories.unpublish', ['id' => $q->id])])
                        ->render();
                    $view .= $publish;
						}else{
					   $unpublish = view('backend.datatable.action-publish')
                        ->with(['route' => route('admin.categories.publish', ['id' => $q->id])])
                        ->render();
                    $view .= $unpublish;		
						}
                }

                $view .= '<a class="btn btn-warning mb-1" href="' . route('admin.courses.index', ['cat_id' => $q->id]) . '">' . trans('labels.backend.courses.title') . '</a>';
                $view .= ' <a class="btn btn-success" style="margin-top: -3px;" href="' . route('admin.subcategories.index', ['id' => base64_encode($q->id)]) . '" >' . "Sub Category" . '</a>';
		
                return $view;

            })
            ->addColumn('bulkActions',function($q){                
                $checkbox = view('backend.datatable.checkbox')->with(['value' => $q->id])->render();

                return $checkbox;
            })
            ->editColumn('icon', function ($q) {
                if ($q->icon != "") {
                    return '<i style="font-size:40px;" class="'.$q->icon.'"></i>';
                }else{
                    return 'N/A';
                }
            })
            ->editColumn('courses', function ($q) {
                return $q->courses->count();
            })
            ->editColumn('status', function ($q) {
                return ($q->status == 1) ? "Yes" : "No";
            })
            ->rawColumns(['actions', 'icon','bulkActions'])
            ->make();
    }

    /**
     * Show the form for creating new Category.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
        $blankArr = array("" => "Please select");
        $track = $blankArr;
        $courses = \App\Models\Course::ofTeacher()->get();
        $courses_ids = $courses->pluck('id');
        $courses = $courses->pluck('title', 'id')->prepend('Please select', '');
        $lessons = \App\Models\Lesson::whereIn('course_id', $courses_ids)->get()->pluck('title', 'id')->prepend('Please select', '');
        $ministry = Ministry::where('status', '=', 1)->pluck('ministry_name', 'id');
        if(auth()->user()->is_admin == 1){
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')
                          ->where('user_details.user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;
          
          $usertrack = DB::table('user_tracks')->where('user_id',auth()->user()->id)->pluck('track_id');
                 $trackId= json_decode(json_encode($usertrack), TRUE);   
            $departments = Departments::where('id', '=', $deptId)->pluck('department_name', 'id');
            $track = DB::table("tracks")->whereIn('id', $trackId)->where("department_id",$deptId)->where("status","1")->select("name","id")->pluck('name','id');
        }else{
            $departments = Departments::where('status', '=', 1)->pluck('department_name', 'id')->prepend('Please select', '');
        }
        $locations = Locations::where('status', '=', 1)->pluck('office_name', 'id');
        return view('backend.categories.create', compact('courses', 'lessons','ministry','departments','locations','track'));
    }

    /**
     * Store a newly created Category in storage.
     *
     * @param  \App\Http\Requests\StoreCategorysRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCategoriesRequest $request)
    {   

        $this->validate($request, [
        ]);

        
        $category = Category::where('slug','=',\Illuminate\Support\Str::slug($request->name))->first();
        if($category == null){
            $category = new  Category();
        }
        $category->name = $request->name;
        $category->slug = \Illuminate\Support\Str::slug($request->name);
        $category->short_name = $request->short_name;
        $category->icon = $request->icon;
        $category->department_id = $request->department_id;
        $category->track_id = $request->tracks;
        $category->moodle_cat_ref_id = "0";
        $category->status = $request->status;
        $category->created_by = auth()->user()->id;
        $category->save();
		$insertedId = $category->id;
		
		$ministry_id = array_filter((array)$request->input('ministry_id'));	
       foreach ($ministry_id as $key) {
        $ministrycategories = new MinistryCategories;
        $ministrycategories->ministry_id=$key;
        $ministrycategories->cat_id=$insertedId;
        $ministrycategories->save();
        }
		$department_id = array_filter((array)$request->input('department_id'));
		 foreach ($department_id as $key) {
        $departmentcategories = new DepartmentCategories;
        $departmentcategories->department_id=$key;
        $departmentcategories->cat_id=$insertedId;
        $departmentcategories->save();
        }
		$office_id = array_filter((array)$request->input('office_id'));
		 foreach ($office_id as $key) {
        $officecategories = new OfficeCategories;
        $officecategories->office_id=$key;
        $officecategories->cat_id=$insertedId;
        $officecategories->save();
        }
		
        return redirect()->route('admin.categories.index')->withFlashSuccess(trans('alerts.backend.general.created'));
    }


    /**
     * Show the form for editing Category.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
       
        $courses = \App\Models\Course::ofTeacher()->get();
        $courses_ids = $courses->pluck('id');
        $courses = $courses->pluck('title', 'id')->prepend('Please select', '');
        $lessons = \App\Models\Lesson::whereIn('course_id', $courses_ids)->get()->pluck('title', 'id')->prepend('Please select', '');


        $category = DB::table('categories')->where('id',$id)->first();
        $t=$category->department_id;
        if(auth()->user()->is_admin == 1){
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')
                          ->where('user_details.user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;
          
          $usertrack = DB::table('user_tracks')->where('user_id',auth()->user()->id)->pluck('track_id');
                 $trackId= json_decode(json_encode($usertrack), TRUE);   
            $department = Departments::where('id', '=', $deptId)->pluck('department_name', 'id');
            $track = DB::table("tracks")->whereIn('id', $trackId)->where("department_id",$deptId)->where("status","1")->select("name","id")->pluck('name','id');

        }else{
          $department = Departments::where('status', '=', 1)->pluck('department_name', 'id')->prepend('Please select', '');
            $track = DB::table("tracks")->where('department_id', '=', $t)->where('status', '=', 1)->select("name","id")->pluck('name','id');
        } 



        
        
                
        return view('backend.categories.edit', compact('category', 'courses', 'lessons', 'department', 'track'));
    }

    /**
     * Update Category in storage.
     *
     * @param  \App\Http\Requests\UpdateCategorysRequest $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCategoriesRequest $request, $id)
    {
        
        $category = Category::findOrFail($id);
        $category->name = $request->name;
        $category->slug = \Illuminate\Support\Str::slug($request->name);
        $category->short_name = $request->short_name;
        $category->icon = $request->icon;
        $category->department_id = $request->department_id;
        $category->track_id = $request->tracks;
        $category->created_by = auth()->user()->id;
        $category->save();

        return redirect()->route('admin.categories.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }


    /**
     * Display Category.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
        $category = Category::findOrFail($id);

        return view('backend.categories.show', compact('category'));
    }


    /**
     * Remove Category from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.categories.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }

    /**
     * Delete all selected Category at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        
        if ($request->input('ids')) {
            $entries = Category::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }


    /**
     * Restore Category from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
       
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();

        return redirect()->route('admin.categories.index')->withFlashSuccess(trans('alerts.backend.general.restored'));
    }

    /**
     * Permanently delete Category from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function perma_del($id)
    {
       
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->forceDelete();

        return redirect()->route('admin.categories.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }
	
		   
		   
 //////////////////////////////////////////////////////////////////////unpublish Category
	
   public function unpublish($id)
    {
		$status=0;
	    $category = Category::findOrFail($id);
        $category->status = $status;
        $category->update();
        return redirect()->route('admin.categories.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }


///////////////////////////////////////////////////////////////////////publish Category	
	  public function publish($id)
    {
		$status=1;
	    $category = Category::findOrFail($id);
        $category->status = $status;
        $category->update();
        return redirect()->route('admin.categories.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }	
    
   
	
}
