<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Track;
use App\Models\States;
use App\Models\Usercoursedetails;
use DB;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Admin\completedCourseStateELearningListAjaxRequest;
use App\Models\Designations;

class StateELearningReportController extends Controller
{
    public function StateELearningListReport(Request $request)
    {
        $loginStateId = auth()->user()->officeLocation->state_id;
    
        // Initialize $states variable
        $states = collect(); // Use a collection to handle cases where no records are returned

        if (auth()->user()->is_admin == 1 && $loginStateId == 44) {
            $states = States::where('status', 1)->orderBy('state', 'ASC')->get();
        } else {
            $states = States::where('status', 1)->where('id', '=', $loginStateId)->get();
        }
        
        $trackList = Track::where('status', 1)->orderBy('name', 'ASC')->get();

        
        return view('backend.training_report.training_state_e_learning_list_search', compact('trackList', 'states', 'loginStateId'));
    }

    public function getCategory(Request $request)
    {
        $track_id = $request->track_id;
        $qry = DB::table('categories')
                ->join('tracks', 'tracks.id', '=', 'categories.track_id')
                ->where('categories.status', 1)
                ->select('categories.name', 'categories.id')
                ->whereIN('categories.track_id', $track_id)
                ->orderBy('categories.name', 'asc');
        $categories = $qry->get();
        return $categories;
    }

    public function getSubCategory(Request $request)
    {
        $track_id = $request->track_id;

        $category = $request->category_id;

        if (is_string($track_id)) {
            $track_id = explode(',', $track_id); // Convert comma-separated string to array
        }

        $category = $request->category_id;
        if (is_string($category)) {
            $category = explode(',', $category); // Convert comma-separated string to array
        }

        $qry = DB::table('sub_categories')
                ->join('categories', 'categories.id', '=', 'sub_categories.cat_id')
                ->where('sub_categories.status', 1)
                ->select('sub_categories.name', 'sub_categories.id')
                ->whereIn('categories.id', $category)
                ->orderBy('sub_categories.name', 'asc');
        $sub_categories = $qry->get();
        // dd($qry->toSql());
        return $sub_categories;
    }

    /** Search Training data Ajax page
     */

       public function completedCourseStateELearningListAjax(Request $request, $from_date = null, $to_date, $track_id = null, $state_id = null, $category_id = null, $sub_category_id = null)
    {
        // Define validation rules
        $rules = [
            'state_id' => 'required',
            'from_date' => 'required|date|date_format:Y-m-d',
            'to_date' => 'required|date|date_format:Y-m-d|after:from_date',
            'track_id' => 'required',
            'category_id' => 'required',
            'sub_category_id' => 'required',
        ];

        // Define custom messages (optional)
        $messages = [
            'state_id.required' => 'State field is required.',
            'from_date.required' => 'From date field is required.',
            'from_date.date_format' => 'From date does not match the format Y-m-d.',
            'to_date.required' => 'To date field is required.',
            'to_date.date_format' => 'To date does not match the format Y-m-d.',
            'to_date.after' => 'To date must be after the From date.',
            'track_id.required' => 'Track field is required.',
            'category_id.required' => 'Category field is required.',
            'sub_category_id.required' => 'Sub-Category field is required.',
        ];

        // Validate inputs
        $data = [
            'from_date' => $from_date,
            'to_date' => $to_date,
            'state_id' => $state_id,
            'track_id' => $track_id,
            'category_id' => $category_id,
            'sub_category_id' => $sub_category_id,
        ];

        $validator = Validator::make($data, $rules, $messages);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json(
                [
                    'errors' => $validator->errors(),
                ],
                422,
            );
        }

        try {
            $loginStateId = auth()->user()->officeLocation->state_id;
            if (auth()->user()->is_admin == 1 && $loginStateId == 44) {
                $state_id = $state_id;
            } else {
                $state_id = $loginStateId;
            }

            $from_date = $from_date;
            $to_date = $to_date;
            $state_id = explode(',', $state_id);
            $track_id = explode(',', $track_id);
            $category_id = explode(',', $category_id);
            $sub_category_id = explode(',', $sub_category_id);
             
            // Query
            try {
                $results = DB::table('certificates')
                    ->join('courses', 'courses.id', '=', 'certificates.course_id')
                    ->join('categories', 'categories.id', '=', 'courses.category_id')
                    ->join('sub_categories', 'sub_categories.cat_id', '=', 'courses.category_id')
                    ->join('user_details', 'user_details.user_id', '=', 'certificates.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->join('users', 'users.id', '=', 'certificates.user_id')
                    ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
                    ->select('digital_user_details.empcode', 
                             'digital_user_details.emp_title', 
                             'digital_user_details.fullname', 
                             'digital_user_details.designation', 
                             'digital_user_details.email', 
                             'digital_user_details.mobile', 
                             'locations.office_name as place_of_posting', 
                             'locations.state_id', 
                             'courses.title',
                             'categories.name as domain_name', 
                             'sub_categories.name as sub_domain_name', 
                             'digital_user_details.active', 
                             'digital_user_details.superannuation_date', 
                             'certificates.created_at',
                             'courses.id as course_id',
                             DB::raw("CASE 
                             WHEN MONTH(certificates.created_at) >= 4 
                                 THEN CONCAT(YEAR(certificates.created_at), '-', YEAR(certificates.created_at) + 1)
                             ELSE 
                                 CONCAT(YEAR(certificates.created_at) - 1, '-', YEAR(certificates.created_at))
                          END AS financial_year")
             )
                    // ->where('certificates.status', 1)
                    ->where('digital_user_details.active', 1)
                    ->whereIn('courses.track_id', $track_id)
                    ->whereIn('courses.category_id', $category_id)
                    ->whereIn('courses.sub_cat_id', $sub_category_id)
                    ->whereIn('locations.state_id', $state_id)
                    ->where(function ($query) use ($from_date, $to_date) {
                        if ($from_date != '' && $to_date != '') {
                            $query->whereBetween(DB::raw("DATE_FORMAT(certificates.created_at, '%Y-%m-%d')"), [$from_date, $to_date]);
                        }
                    })
                    ->orderBy('digital_user_details.fullname', 'asc')
                    // ->toSql();
                    ->get();
                    // print_r($results);
                    // die();
                    
            } catch (\Exception $e) {
                return response()->json(
                    [
                        'error' => 'Database query failed: ' . $e->getMessage(),
                    ],
                    500,
                );
            }

            if ($request->ajax()) {
                try {
                    return DataTables::of($results)
                        ->addIndexColumn()
                        ->addColumn('empcode', function ($results) {
                            $empcode = $results->empcode;
                            return $empcode;
                        })
                        ->addColumn('fullname', function ($results) {
                            $fullname = $results->emp_title . ' ' . $results->fullname;                            
                            return $fullname;
                        })
                        ->addColumn('designation', function ($results) {
                            $designation = $results->designation;
                            return $designation;
                        })

                        ->addColumn('email', function ($results) {
                            $email = $results->email;
                            return $email;
                        })
                        ->addColumn('mobile', function ($results) {
                            $mobile = $results->mobile;
                            return $mobile;
                        })
                        ->addColumn('place_of_posting', function ($results) {
                            $place_of_posting = $results->place_of_posting;
                            return $place_of_posting;
                        })
                       
                        ->addColumn('stateName', function ($results) {
                            $stateName = DB::table('states')
                                ->where('id', $results->state_id)
                                ->value('state');
                            return $stateName ?: 'Unknown';
                        })
                        ->addColumn('CourseTitle', function ($results) {
                            $CourseTitle = $results->title;
                            return $CourseTitle;
                        })

                        ->addColumn('superannuation_date', function ($results) {

                             // Check if superannuation_date is null or an empty string
                                if (is_null($results->superannuation_date) || $results->superannuation_date === '') {
                                    return 'Not Avaliable'; // Change this text as needed
                                } else {
                                    return date('d-m-Y', strtotime($results->superannuation_date));
                                }
    
                        })
                        ->addColumn('completionDate', function ($results) {
                            $completionDate = date('d-m-Y', strtotime($results->created_at));
                            return $completionDate;
                        })

                        ->rawColumns(['empcode', 'fullname', 'designation', 'email', 'place_of_posting', 'stateName', 'CourseTitle', 'superannuation_date', 'completionDate'])
                        ->make(true);
                } catch (\Exception $e) {
                    return response()->json(
                        [
                            'error' => 'DataTables processing failed: ' . $e->getMessage(),
                        ],
                        500,
                    );
                }
            }
            try {

                $trackList = Track::where('status', 1)->orderBy('name', 'ASC')->get();
                $states = States::where('status', 1)->orderBy('state', 'ASC')->get();

            } catch (\Exception $e) {
                return response()->json(
                    [
                        'error' => 'Failed to fetch additional data: ' . $e->getMessage(),
                    ],
                    500,
                );
            }
            
            return view('backend.training_report.training_state_e_learning_list_search', compact('trackList', 'states', 'results'));


        } catch (\Exception $e) {
            return response()->json(
                [
                    'error' => 'An unexpected error occurred: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }

    public function eLearningStatistics(){
        
        $deginationLists = Designations::where('status', 1)->orderBy('designation', 'ASC')->get();
        return view('backend.eLearningStatistics.eLearningStatistics', compact('deginationLists'));

    }

   public function eLearningStatisticsAjax(Request $request){
        $startDate = Carbon::parse($request->from_date)->format('Y-m-d');
        $endDate = Carbon::parse($request->to_date)->format('Y-m-d');
        $designations_id = $request->designations_id;

        
        $years = DB::table('certificates')
            ->selectRaw('DISTINCT YEAR(created_at) as cert_year')
            ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])
            ->pluck('cert_year')
            ->toArray();

        sort($years);

        if (empty($years)) {
            return response()->json(['data' => []]);
        }

        
        $selects = [
            DB::raw("CONCAT(users.first_name, ' ', users.last_name) AS full_name"),
            'users.emp_code',
            'states.state',
            'designations.designation',
        ];

        foreach ($years as $year) {
            $selects[] = DB::raw("
                COUNT(DISTINCT CASE 
                    WHEN courses.track_id = 1 AND certificates.status = 1 AND YEAR(certificates.created_at) = $year 
                    THEN certificates.course_id 
                END) AS count_tdp_$year
            ");

            $selects[] = DB::raw("
                COUNT(DISTINCT CASE 
                    WHEN courses.track_id = 2 AND certificates.status = 1 AND YEAR(certificates.created_at) = $year 
                    THEN certificates.course_id 
                END) AS count_mdp_$year
            ");
        }

        
        $query = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('states', 'states.id', '=', 'locations.state_id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('certificates', 'user_details.user_id', '=', 'certificates.user_id')
            ->join('courses', 'courses.id', '=', 'certificates.course_id')
            ->where('certificates.status', 1)
            ->whereIn('courses.track_id', [1, 2])
            ->whereBetween(DB::raw('DATE(certificates.created_at)'), [$startDate, $endDate])
            ->select($selects)
            ->groupBy('users.first_name', 'users.last_name', 'users.emp_code', 'states.state', 'designations.designation');

        if (!empty($designations_id)) {
            $query->whereIn('user_details.designation_id', $designations_id);
        }

        $results = $query->get();

        
        foreach ($results as $index => $row) {
            $row->DT_RowIndex = $index + 1;
        }

        return response()->json(['data' => $results]);
    }

     

}