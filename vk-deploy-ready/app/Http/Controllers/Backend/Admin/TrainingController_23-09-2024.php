<?php



namespace App\Http\Controllers\Backend\Admin;


use App\Exceptions\GeneralException;
use DB;

use Mail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use App\Models\Departments;
use App\Models\Crt;
use App\Models\Approve;
use App\Models\Track;
use App\Models\Category;
use App\Models\SubCategories;
use App\Models\Year;
use App\Models\States;
use App\Models\Auth\User;
use App\Models\Cities;
use App\Models\Designations;
use App\Models\InstituteIndustry;
use App\Models\TabTrainingUploadRemark;
use App\Http\Requests\Admin\StoreCrtRequest;
use App\Http\Requests\Admin\StoreFeedbackRequest;
use App\Http\Requests\Admin\UpdateCrtRequest;
use App\Http\Requests\Admin\StoreAttendanceRequest;
use App\Models\Crttraining;
use App\Models\Userdetail;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;
use Auth;
use PDF;
use App\Models\Tabtrainingstatus;
use App\Models\Feedback;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use App\Models\Ministry;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Course;
use App\Models\OfficeOrder;
use App\Models\TrainingSession;
use App\Models\UserGeneralFeedbacks;
use App\Models\UserSpeakerFeedbackFinal;
use App\Models\UserSpeakerFeedbacks;
use App\Http\Requests\Backend\Attendance\UploadAttendanceStoreRequest;
use App\Models\AttendanceUpload;
use App\Models\CorrigendumUpload;
use App\Http\Requests\Admin\attendanceverify;
use App\Models\EmpUserFunction;
use DateTime;
use App\Models\UserTrack;
use App\Mail\MailReportingOfficer;
use DateInterval;
use DatePeriod;
use Storage;
use Dompdf\Dompdf;
use Dompdf\Options;

class TrainingController extends Controller
{
    public function __construct()
    {
        if (isset(auth()->user()->id)) {
            $dgcount = DB::table('user_details')
                ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                ->where('user_details.user_id', auth()->user()->id)->where('designations.parent_designation_id', '0')
                ->count();
            $repcount = DB::table('user_details')->where('reportingmanager_id', auth()->user()->id)->count();


            if ($dgcount > 0) {
                return abort(401);
            }
        }
    }


    public function getDataUpcoming(Request $request)
    {
        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $tracks = "";
        
        $filter = 1;
        $tab = 1;
        $trainingFilter = 1;
        if (isset($request->filter)) {
            $filt = explode(",", $request->filter);
            $filter = $filt[0];
            if (isset($filt[1])) {
                $trainingFilter = $filt[1];
            }
            if (isset($filt[2])) {
                $tab = $filt[2];
            }
        }

        if ($filter == 1) {           
            $date = date("d-m-Y");
            $start_date = date("Y-m-d", strtotime('next monday', strtotime($date)));
            $end_date = date("Y-m-d", strtotime('next sunday', strtotime($start_date)));
        } elseif ($filter == 2) {
            
            $month1 = date("m");
            $month = date("m") + 1;
            $year = date("y");
            $nextyear = date("y") + 1;
            if ($month >= 13) {
                $start_date = "20" . $nextyear . "-01-01";
                $end_date = "20" . $nextyear . "-01-31";
            } else {
                $start_date = "20" . $year . "-" . $month . "-01";
                $end_date = "20" . $year . "-" . $month . "-31";
            }
        } elseif ($filter == 3) {
            $month = date("m");
            if ($month == 1 || $month == 2 || $month == 3) {
                $start_month = 1;
                $end_month = 3;
            } elseif ($month == 4 || $month == 5 || $month == 6) {
                $start_month = 4;
                $end_month = 6;
            } elseif ($month == 7 || $month == 8 || $month == 9) {
                $start_month = 7;
                $end_month = 9;
            } else {
                $start_month = 10;
                $end_month = 12;
            }
            $year = date("y");
            $nextyear = date("y") + 1;
            if ($month > 12) {
                $start_date = "20" . $nextyear . "-01-01";
                $end_date = "20" . $nextyear . "-03-31";
            } else {
                $start_date = "20" . $year . "-" . $start_month . "-01";
                $end_date = "20" . $year . "-" . $end_month . "-31";
            }
        } elseif ($filter == 4) {

            $month = date("m");
            $year = date("y");
            $nextyear = date("y") + 1;
            if ($month > 12) {
                $start_date = "20" . $nextyear . "-01-01";
                $end_date = "20" . $nextyear . "-12-31";
            } else {
                $start_date = "20" . $year . "-01-01";
                $end_date = "20" . $year . "-12-31";
            }
        } elseif ($filter == 5) {
             $month = date("m");
            if ($month == 1 || $month == 2 || $month == 3) {
                $start_month = 4;
                $end_month = 6;
            } elseif ($month == 4 || $month == 5 || $month == 6) {
                $start_month = 7;
                $end_month = 9;
            } elseif ($month == 7 || $month == 8 || $month == 9) {
                $start_month = 10;
                $end_month = 12;
            } else {
                $start_month = 1;
                $end_month = 3;
            }
            $year = date("y");
            $nextyear = date("y") + 1;
            if ($month = 10 || $month = 11 || $month = 12) {
                $start_date = "20" . $nextyear . "-01-01";
                $end_date = "20" . $nextyear . "-03-31";
            } else {
                $start_date = "20" . $year . "-" . $start_month . "-01";
                $end_date = "20" . $year . "-" . $end_month . "-31";
            }
        } elseif ($filter == 6) {
            $month = date("m");
            if ($month == 1 || $month == 2 || $month == 3) {
                $start_month = 10;
                $end_month = 12;
            } elseif ($month == 4 || $month == 5 || $month == 6) {
                $start_month = 1;
                $end_month = 3;
            } elseif ($month == 7 || $month == 8 || $month == 9) {
                $start_month = 4;
                $end_month = 6;
            } else {
                $start_month = 7;
                $end_month = 9;
            }
            $year = date("y");
            $nextyear = date("y") - 1;
            if ($month = 1 || $month = 2 || $month = 3) {
                $start_date = "20" . $nextyear . "-10-01";
                $end_date = "20" . $nextyear . "-12-31";
            } else {
                $start_date = "20" . $year . "-" . $start_month . "-01";
                $end_date = "20" . $year . "-" . $end_month . "-31";
            }
        }

        $crtid = array();
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $designation_id =  $studentdetail->designation_id;
        $crttrainingsdata  = DB::table('crttrainings')->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')->where('crttrainings.department_id', $departmentid)->where('crt_designations.designation_id', $designation_id)->whereDate('crttrainings.lastnominne', '>=', Carbon::now())->get();
        foreach ($crttrainingsdata as $crttrainingsdatas) {
            $crtid[] = $crttrainingsdatas->crt_id;
        }
        $list = implode(', ', $crtid);

        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $stateId = $location[0]->state_id;
            }
        }

        //////////////////////////////////
        /***********
         * TAB1
         */
        if ($officeLocation == 0) {

            if ($trainingFilter == 2) {
                $office = ["Head Quarter"];
            } elseif ($trainingFilter == 1) {
                $office = ["PAN India"];
            } else {
                $office = ["Head Quarter", "PAN India"];
            }
            /*echo $start_date;
                echo $end_date;*/
            $trains = DB::table("crttrainings")
                ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->select('crttrainings.workex_title','crttrainings.workex_text','crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'crttrainings.mode_of_training', 'crttrainings.track_id', 'crttrainings.nomination_required', 'crttrainings.designationid')
                ->where('crttrainings.department_id', $departmentid)
                ->whereIn('crttrainings.training_for', $office)
                ->where('crt_designations.designation_id', $designation_id)
                ->where('crttrainings.status', 1);
            
            /*******************Change********************/
            if ($tab == 1) {
                $trains = $trains->whereDate('crttrainings.start_date', '>', Carbon::now());
            } else if ($tab == 2) {
                $trains = $trains->whereDate('crttrainings.start_date', '<=', Carbon::now())->whereDate('crttrainings.end_date', '>=', Carbon::now());
            } else if ($tab == 3) {
                $trains = $trains->whereDate('crttrainings.end_date', '<', Carbon::now());
            }

            if ($filter > 0) {
                $trainings = $trains->whereBetween('crttrainings.start_date', [$start_date, $end_date])
                    ->groupby('crttrainings.id')
                    ->orderBy('crttrainings.start_date', 'desc')
                    ->get();
            } else {
                $trainings = $trains
                    ->groupby('crttrainings.id')
                    ->orderBy('crttrainings.start_date', 'desc')
                    ->get();
            }
        } else {
            if ($trainingFilter == 1) {

                $trains = DB::table("crttrainings")
                    ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->select('crttrainings.workex_title','crttrainings.workex_text','crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'crttrainings.mode_of_training', 'crttrainings.track_id', 'crttrainings.nomination_required', 'crttrainings.designationid')
                    ->where('crttrainings.department_id', $departmentid)
                    ->where('crt_designations.designation_id', $designation_id)
                    ->where('crttrainings.status', 1)
                    ->where('crttrainings.training_for', "PAN India");
                

                if ($tab == 1) {
                    $trains = $trains->whereDate('crttrainings.start_date', '>', Carbon::now());
                } else if ($tab == 2) {
                    $trains = $trains->whereDate('crttrainings.start_date', '<=', Carbon::now())->whereDate('crttrainings.end_date', '>=', Carbon::now());
                } else if ($tab == 3) {
                    $trains = $trains->whereDate('crttrainings.end_date', '<', Carbon::now());
                }

                if ($filter > 0) {
                    $trainings = $trains->whereBetween('crttrainings.start_date', [$start_date, $end_date])
                        ->groupby('crttrainings.id')
                        ->orderBy('crttrainings.start_date', 'desc')
                        ->get();
                } else {
                    $trainings = $trains
                        ->groupby('crttrainings.id')
                        ->orderBy('crttrainings.start_date', 'desc')
                        ->get();
                }
            } elseif ($trainingFilter == 2) {

                $trains = DB::table("crttrainings")
                    ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->select('crttrainings.workex_title','crttrainings.workex_text','crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'crttrainings.mode_of_training', 'crttrainings.track_id', 'crttrainings.nomination_required', 'crttrainings.designationid')
                    ->where('crttrainings.department_id', $departmentid)
                    ->where('crt_designations.designation_id', $designation_id)
                    ->where('crttrainings.status', 1)
                    ->where('crttrainings.state_id', $stateId)
                    ->where('crttrainings.training_for', "State");
                

                if ($tab == 1) {
                    $trains = $trains->whereDate('crttrainings.start_date', '>', Carbon::now());
                } else if ($tab == 2) {
                    $trains = $trains->whereDate('crttrainings.start_date', '<=', Carbon::now())->whereDate('crttrainings.end_date', '>=', Carbon::now());
                } else if ($tab == 3) {
                    $trains = $trains->whereDate('crttrainings.end_date', '<', Carbon::now());
                }


                if ($filter > 0) {
                    $trainings = $trains->whereBetween('crttrainings.start_date', [$start_date, $end_date])
                        ->groupby('crttrainings.id')
                        ->orderBy('crttrainings.start_date', 'desc')
                        ->get();
                } else {
                    $trainings = $trains
                        ->groupby('crttrainings.id')
                        ->orderBy('crttrainings.start_date', 'desc')
                        ->get();
                }
            } else {
                $all_trains = DB::table("crttrainings")
                    ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->select('crttrainings.workex_title','crttrainings.workex_text','crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'crttrainings.mode_of_training', 'crttrainings.track_id', 'crttrainings.nomination_required', 'crttrainings.designationid')
                    ->where('crttrainings.department_id', $departmentid)
                    ->where('crt_designations.designation_id', $designation_id)
                    ->where('crttrainings.status', 1)
                    ->where('crttrainings.training_for', "PAN India");
                


                if ($tab == 1) {
                    $all_trains = $all_trains->whereDate('crttrainings.start_date', '>', Carbon::now());
                } else if ($tab == 2) {
                    $all_trains = $all_trains->whereDate('crttrainings.start_date', '<=', Carbon::now())->whereDate('crttrainings.end_date', '>=', Carbon::now());
                } else if ($tab == 3) {
                    $all_trains = $all_trains->whereDate('crttrainings.end_date', '<', Carbon::now());
                }

                if ($filter > 0) {
                    $all_trainings = $all_trains->whereBetween('crttrainings.start_date', [$start_date, $end_date]);
                } else {
                    $all_trainings = $all_trains;
                }


                $state_trains = DB::table("crttrainings")
                    ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->select('crttrainings.workex_title','crttrainings.workex_text','crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'crttrainings.mode_of_training', 'crttrainings.track_id', 'crttrainings.nomination_required', 'crttrainings.designationid')
                    ->where('crttrainings.department_id', $departmentid)
                    ->where('crt_designations.designation_id', $designation_id)
                    ->where('crttrainings.status', 1)
                    ->where('crttrainings.state_id', $stateId)
                    ->where('crttrainings.training_for', "State");
                

                if ($tab == 1) {
                    $state_trains = $state_trains->whereDate('crttrainings.start_date', '>', Carbon::now());
                } else if ($tab == 2) {
                    $state_trains = $state_trains->whereDate('crttrainings.start_date', '<=', Carbon::now())->whereDate('crttrainings.end_date', '>=', Carbon::now());
                } else if ($tab == 3) {
                    $state_trains = $state_trains->whereDate('crttrainings.end_date', '<', Carbon::now());
                }


                if ($filter > 0) {
                    $state_trainings = $state_trains->whereBetween('crttrainings.start_date', [$start_date, $end_date]);
                } else {
                    $state_trainings = $state_trains;
                }

                $trainings = $all_trainings
                    ->union($state_trainings)
                    //  ->groupby('crttrainings.id')
                    ->orderBy('start_date', 'desc')
                    ->get();

                //$trainings = collect(array_merge($all_trainings->toArray(), $state_trainings->toArray()));

            }
        }

        //////////////////////////////////////////////
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;


        $trainingArr = array();
        $cnt = 0;
        foreach ($trainings as $key => $value) {
            $designation = DB::table("crt_designations")
                ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->where('crt_designations.crt_id', $value->id)
                ->select('designation')
                ->pluck('designation');
            $role  = DB::table("fn_role_id")
                ->join('functional_role', 'fn_role_id.role_id', 'functional_role.function_id')
                ->where('fn_role_id.crt_id', $value->id)
                ->select('role_name')
                ->pluck('role_name');

            $trArr = array();
            $trArr['id'] = $value->id;
            $trArr['title'] = $value->title;
            $trArr['startdate'] = $value->start_date;
            $trArr['lastnominnedate'] = $value->lastnominne;
            $trArr['lastnominnetime'] = date("H:i", strtotime($value->lastnominne));
            
            $trArr['start_date'] = date("d-m-Y", strtotime($value->start_date));
            $trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));
            $trArr['workex_title'] = $value->workex_title;
            $trArr['workex_text'] = $value->workex_text;
            if ($value->lastnominne == "" || $value->lastnominne == "0000-00-00 00:00:00") {
                $trArr['lastnominne'] = 'To be nominated by HoG/SIO';
            } else {
                $trArr['lastnominne'] = date("d-m-Y", strtotime($value->lastnominne));
            }

            $trArr['address'] = $value->address;
            $trArr['designfun'] = $value->designationid;

            if ($value->designationid == 1) {
                $trArr['design'] = $designation;
            } else {
                $trArr['design'] = $role;
            }
            $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
            $trArr['mode_of_training'] = $modeofname->name;

            // if ($value->mode_of_training == 0) {
            //     $trArr['mode_of_training'] = "Classroom-Non Residency";
            // }else if($value->mode_of_training == 3){
            //     $trArr['mode_of_training'] = "Classroom-Residency";
            // } else {
            //     $trArr['mode_of_training'] = "Online";
            // }
            $trArr['track_id'] = $value->track_id;

            $trArr['trainingcategory'] = $value->trainingcategory;
            $trArr['desc'] = $value->desc;

            if ($value->training_for == "PAN India") {
                $trArr['training_for'] = "PAN India";
            } elseif ($value->training_for == "Head Quarter") {
                $trArr['training_for'] = "Head Quarter";
            } elseif ($value->training_for == "State") {
                $trArr['training_for'] = "State";
            }

            if ($value->parent_office_id == 0) {
                $trArr['parent_office_id'] = "Head Quarter";
            } else {
                $trArr['parent_office_id'] = "State";
            }
            $trArr['nomination_required'] = $value->nomination_required;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
       
        $trainings = collect($trainingArr);

        return DataTables::of($trainings)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
				$resu=0;
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
                }
                if ($has_edit) {

                    $currentdate1 = Carbon::now()->toDateString('Y-m-d');
                    $currentdate = date("d-m-Y", strtotime($currentdate1));
                    $lastnominne = $q->lastnominne;
                    $start_date = $q->start_date;
                    $nomination_required = $q->nomination_required;
                    // $edit = $start_date.''.$currentdate;
                    // $c = DB::table('crttrainings')->where('id',$q->id)->count();
                    if ($q->startdate > date('Y-m-d')) {
                        if ($nomination_required == 0) {
                            $edit .= '<button class="btn btn-xs btn-success mb-1" disabled>Nomination <br/>Not Required</button> &nbsp;';
                        } else {
                            $resu = DB::table('tab_training_status')->where('user_id', auth()->user()->id)->where('crt_id', $q->id)->count();
                            if ($resu > 0) {
                                $status = DB::table('tab_training_status')->select('workex_text_content','status', 'role_id', 'reportingmanager_id')->where('user_id', auth()->user()->id)->where('crt_id', $q->id)->first();
                                $reportingmanager = DB::table('users')->select('first_name', 'last_name')->where('id', ($status->reportingmanager_id))->first();
                              $officeorders =  DB::table('office_orders')
                                               ->join('office_order_logs','office_order_logs.office_order_id','=','office_orders.id')
                                               ->where('office_orders.training_id',$q->id)
                                               ->where('office_order_logs.final_submit','1')
                                               ->count();
                                $reporting_name ='';
                                if ($status->role_id == 4) {
                                    $reporting_name = $reportingmanager->first_name . " " . $reportingmanager->last_name . "<br/>(Reporting Officer) <br/><button class='btn btn-xs btn-info mb-1'>Pending</button>";
                                } elseif ($status->role_id == 3) {
                                    if($status->status==1){ $statusmsg = 'Approved';
                                    }else if($status->status==2){ $statusmsg = 'Waitlisted';
                                    }else if($status->status==4){ $statusmsg = 'Pending';
                                    }else if($status->status==5){ $statusmsg = 'Withdrawn'; 
                                    }else if($status->status==6){ $statusmsg = 'Move to Related Training';
                                    }else{$statusmsg = 'Pending';}
                                    $reporting_name = $reportingmanager->first_name . " " . $reportingmanager->last_name . "<br/>(State Training Coordinator) <br/><button class='btn btn-xs btn-info mb-1'>$statusmsg</button>";
                                } elseif ($status->role_id == 2) {
                                    if($officeorders == 0){
                                    if($status->status==1){ $statusmsg = 'Approved';
                                    }else if($status->status==2){ $statusmsg = 'Waitlisted';
                                    }else if($status->status==4){ $statusmsg = 'Pending';
                                    }else if($status->status==5){ $statusmsg = 'Withdrawn'; 
                                    }else if($status->status==6){ $statusmsg = 'Move to Related Training';
                                    }else{$statusmsg = 'Pending';}
                                    $reporting_name = $reportingmanager->first_name . " " . $reportingmanager->last_name . "<br/>(NIC HQ Training Coordinator)<br/><button class='btn btn-xs btn-info mb-1'>$statusmsg</button> ";
                                    }else{
                                        $reporting_name = "Office Order Generated";
                                    }
                                }
                                $statusval = $status->status;
                                if ($statusval == "1") {
                                    $teack = $q->track_id;                                    
                                    if ($teack != 3) {                                        
                                        // $edit .= '<button class="btn btn-xs btn-success mb-1" disabled>Request Approved</button> &nbsp';

                                        $edit .= '<span class="btn btn-xs btn-primary mb-1" >Forwarded To:<br>' . $reporting_name . '</span> &nbsp;';

                                    } else {
                                        $edit .= '<button class="btn btn-xs btn-success mb-1" disabled>Nominated</span> &nbsp;';
                                    }
                                } else if ($statusval == "2") {
                                    $edit .= '<button class="btn btn-xs btn-danger mb-1 text-white" disabled>Request Rejected</button> &nbsp;';
                                } else {
                                    if($officeorders == 0){
                                    $edit .= '<span class="btn btn-xs btn-primary mb-1" >Forwarded To:<br>' . $reporting_name . '</span> &nbsp;';
                                    }else{
                                        $edit .= '<span class="btn btn-xs btn-primary mb-1" >' . $reporting_name . '</span> &nbsp;';
                                    }
                                }
                            } else { //->whereDate('lastnominne',"<",Carbon::now())

                                date_default_timezone_set('Asia/Kolkata');
                                $currentdate = date('d-m-Y');
                                $current_time = date('H:i');

                                $studentid = auth()->user()->id;
                                /***** 
                                 * 
                                Based on Designation

                                 */
                                if ($q->designfun) {
                                    $studentdetail  = Userdetail::where('user_id', $studentid)->first();
                                    $designation_id =  $studentdetail->designation_id;

                                    $desi_count = DB::table('crt_designations')->where('crt_id', $q->id)->where('designation_id', $designation_id)->count();
                                    if ($desi_count > 0) {
                                        if ($currentdate == $q->lastnominne) {
                                            if ($current_time < $q->lastnominnetime) {
                                                $teack = $q->track_id;
                                                if ($teack != 3) {
                                                    $edit .= '<a href="javascript:void(0);" class="btn btn-xs btn-success mb-1 check' . $q->id . '" title="' . $q->title . '" onclick="checkNomination(' . $q->id . ',this);" data-wexTitle = "'.$q->workex_title.'">Register</a>';
                                                } else {
                                                    $edit .= '<button class="btn btn-xs btn-success mb-1" disabled>Nomination <br/>Not Required</button> &nbsp;';
                                                }
                                            } else {
                                                $edit .= '';
                                            }
                                        } elseif ($q->lastnominnedate > date('Y-m-d')) {

                                            $teack = $q->track_id;
                                            if ($teack != 3) {
                                                $edit .= '<a href="javascript:void(0);" class="btn btn-xs btn-success mb-1 check' . $q->id . '" title="' . $q->title . '" onclick="checkNomination(' . $q->id . ',this);"  data-wexTitle = "'.$q->workex_title.'">Register</a>';
                                            } else {
                                                $edit .= '<button class="btn btn-xs btn-success mb-1" disabled>Nomination <br/>Not Required</button> &nbsp;';
                                            }
                                        }
                                    } else {
                                        $edit .= '';
                                    }
                                } else {
                                    /***** 
                                     * 
                                Based on Functional Roles

                                     */
                                    $desi_count = 0;
                                    $studentcode = auth()->user()->emp_code;
                                    $studentdetail  = DB::table('emp_user_function')->where('empcode', $studentcode)->get();
                                    foreach ($studentdetail as $st) {
                                        $role_id =  $st->function_as_id;
                                        $desi_count += DB::table('fn_role_id')->where('crt_id', $q->id)->where('role_id', $role_id)->count();
                                    }

                                    if ($desi_count > 0) {
                                        if ($currentdate == $q->lastnominne) {
                                            if ($current_time <  $q->lastnominnetime) {
                                                $teack = $q->track_id;
                                                if ($teack != 3) {
                                                    $edit .= '<a href="javascript:void(0);" class="btn btn-xs btn-success mb-1 check' . $q->id . '" title="' . $q->title . '" onclick="checkNomination(' . $q->id . ',this);"  data-wexTitle = "'.$q->workex_title.'">Register</a>';
                                                } else {
                                                    $edit .= '<button class="btn btn-xs btn-success mb-1" disabled>Nomination <br/>Not Required</button> &nbsp;';
                                                }
                                            } else {
                                                $edit .= '';
                                            }
                                        } elseif ($q->lastnominnedate > date('Y-m-d')) {

                                            $teack = $q->track_id;
                                            if ($teack != 3) {
                                                $edit .= '<a href="javascript:void(0);" class="btn btn-xs btn-success mb-1 check' . $q->id . '" title="' . $q->title . '" onclick="checkNomination(' . $q->id . ',this);"  data-wexTitle = "'.$q->workex_title.'">Register</a>';
                                            } else {
                                                $edit .= '<button class="btn btn-xs btn-success mb-1" disabled>Nomination <br/>Not Required</button> &nbsp;';
                                            }
                                        }
                                    } else {
                                        $edit .= '';
                                    }
                                }
                                // dump($current_time,$q->lastnominnetime);
                            }
                        }
                    }
                    $view .= $edit;
                }
                
                if ($has_delete) {
                    $crtcurriculum = DB::table('crt_curriculum')->where('crt_id',$q->id)->first(); 
                    if(isset($crtcurriculum)){
                    $curriculumUrl = $crtcurriculum ? route('admin.curriculumView', ['curriculumDoc' => $crtcurriculum->curriculum_file]) : '#';
                    $delete .= '<a href="'.$curriculumUrl.'" class="btn btn-xs btn-success mb-1 " target="_blanck">View Curriculum</a>';
                    }
                    $delete .= '<a href="javascript:void(0);" class="btn btn-xs btn-warning mb-1 viewDetails" data-id="' . $q->id . '" onclick="viewDetails(' . $q->id . ');">View Details</a>';
                    $view .= $delete;
                }
                /**
                 * Display work ex text if added
                 */
                if( $resu > 0 && !empty($status->workex_text_content) && $q->workex_text == 1 ){
                    $view .= '  <span class="d-inline-block popover2" data-trigger="hover" data-toggle="popover" data-content="'.$status->workex_text_content.'">
                                    <button class="btn btn-primary" style="pointer-events: none;" type="button" disabled>Show Work-Ex</button>
                                </span>';
                }
                return $view;
            })
            ->rawColumns(['actions', 'image'])
            ->make();
    }



    public function getIndex(Request $request)
    {
        $crtid = array();
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $designation_id =  $studentdetail->designation_id;
        // $crttrainingsdata  = DB::table('crttrainings')->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')->where('crttrainings.department_id', $departmentid)->where('crt_designations.designation_id', $designation_id)->whereDate('crttrainings.lastnominne', '>=', Carbon::now())->get();

        // foreach ($crttrainingsdata as $crttrainingsdatas) {
        //     $crtid[] = $crttrainingsdatas->crt_id;
        // }
        // $list = implode(', ', $crtid);
        // $trainings = DB::table("crttrainings")->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')->select('crttrainings.*')->where('crttrainings.department_id', $departmentid)->where('crt_designations.designation_id', $designation_id)
        //     ->whereNOTIn('crttrainings.id', function ($query) {
        //         $query->select('crt_id')->from('tab_training_status');
        //     })
        //     ->get();

        // $filter = 1;
        // $trainingFilter = 1;
        // if (isset($request->p)) {
        //     $filt = explode(",", $request->p);
        //     $filter = $filt[0];
        //     if (isset($filt[1])) {
        //         $trainingFilter = $filt[1];
        //     }
        // }

        
        // if ($filter == 1) {           
        //     $date = date("d-m-Y");
        //     $start_date = date("Y-m-d", strtotime('next monday', strtotime($date)));
        //     $end_date = date("Y-m-d", strtotime('next sunday', strtotime($start_date)));
        // } elseif ($filter == 2) {            
        //     $month1 = date("m");
        //     $month = date("m") + 1;
        //     $year = date("y");
        //     $nextyear = date("y") + 1;
        //     if ($month >= 13) {
        //         $start_date = "20" . $nextyear . "-01-01";
        //         $end_date = "20" . $nextyear . "-01-31";
        //     } else {
        //         $start_date = "20" . $year . "-" . $month . "-01";
        //         $end_date = "20" . $year . "-" . $month . "-31";
        //     }
        // } elseif ($filter == 3) {            
        //     $month = date("m");
        //     if ($month == 1 || $month == 2 || $month == 3) {
        //         $start_month = 1;
        //         $end_month = 3;
        //     } elseif ($month == 4 || $month == 5 || $month == 6) {
        //         $start_month = 4;
        //         $end_month = 6;
        //     } elseif ($month == 7 || $month == 8 || $month == 9) {
        //         $start_month = 7;
        //         $end_month = 9;
        //     } else {
        //         $start_month = 10;
        //         $end_month = 12;
        //     }
        //     $year = date("y");
        //     $nextyear = date("y") + 1;
        //     if ($month > 12) {
        //         $start_date = "20" . $nextyear . "-01-01";
        //         $end_date = "20" . $nextyear . "-03-31";
        //     } else {
        //         $start_date = "20" . $year . "-" . $start_month . "-01";
        //         $end_date = "20" . $year . "-" . $end_month . "-31";
        //     }
        // } elseif ($filter == 5) {            
        //     $month = date("m");
        //     if ($month == 1 || $month == 2 || $month == 3) {
        //         $start_month = 4;
        //         $end_month = 6;
        //     } elseif ($month == 4 || $month == 5 || $month == 6) {
        //         $start_month = 7;
        //         $end_month = 9;
        //     } elseif ($month == 7 || $month == 8 || $month == 9) {
        //         $start_month = 10;
        //         $end_month = 12;
        //     } else {
        //         $start_month = 1;
        //         $end_month = 3;
        //     }
        //     $year = date("y");
        //     $nextyear = date("y") + 1;
        //     if ($month == 10 || $month == 11 || $month == 12) {
        //         $start_date = "20" . $nextyear . "-01-01";
        //         $end_date = "20" . $nextyear . "-03-31";
        //     } else {
        //         $start_date = "20" . $year . "-" . $start_month . "-01";
        //         $end_date = "20" . $year . "-" . $end_month . "-31";
        //     }
        // } elseif ($filter == 6) {            
        //     $month = date("m");
        //     if ($month == 1 || $month == 2 || $month == 3) {
        //         $start_month = 10;
        //         $end_month = 12;
        //     } elseif ($month == 4 || $month == 5 || $month == 6) {
        //         $start_month = 1;
        //         $end_month = 3;
        //     } elseif ($month == 7 || $month == 8 || $month == 9) {
        //         $start_month = 4;
        //         $end_month = 6;
        //     } else {
        //         $start_month = 7;
        //         $end_month = 9;
        //     }
        //     $year = date("y");
        //     $nextyear = date("y") - 1;
        //     if ($month == 1 || $month == 2 || $month == 3) {
        //         $start_date = "20" . $nextyear . "-10-01";
        //         $end_date = "20" . $nextyear . "-12-31";
        //     } else {
        //         $start_date = "20" . $year . "-" . $start_month . "-01";
        //         $end_date = "20" . $year . "-" . $end_month . "-31";
        //     }
        // } elseif ($filter == 4) {            
        //     $month = date("m");
        //     $year = date("y");
        //     $nextyear = date("y") + 1;
        //     if ($month > 12) {
        //         $start_date = "20" . $nextyear . "-01-01";
        //         $end_date = "20" . $nextyear . "-12-31";
        //     } else {
        //         $start_date = "20" . $year . "-01-01";
        //         $end_date = "20" . $year . "-12-31";
        //     }
        // }


        // $crtid = array();
        // $studentid = auth()->user()->id;
        // $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        // $departmentid =  $studentdetail->department_id;
        // $designation_id =  $studentdetail->designation_id;
        // $crttrainingsdata  = DB::table('crttrainings')->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')->where('crttrainings.department_id', $departmentid)->where('crt_designations.designation_id', $designation_id)->whereDate('crttrainings.lastnominne', '>=', Carbon::now())->get();
        // foreach ($crttrainingsdata as $crttrainingsdatas) {
        //     $crtid[] = $crttrainingsdatas->crt_id;
        // }
        // $list = implode(', ', $crtid);

        // $officeLocation = 1;
        // if (isset(auth()->user()->id)) {
        //     $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
        //     if (count($user) > 0) {
        //         $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
        //         $officeLocation = $location[0]->parent_office_id;
        //         $stateId = $location[0]->state_id;
        //     }
        // }

        // if ($officeLocation == 0) {
        //     if ($trainingFilter == 2) {
        //         $office = ["Head Quarter"];
        //     } elseif ($trainingFilter == 1) {
        //         $office = ["PAN India"];
        //     } else {
        //         $office = ["Head Quarter", "PAN India"];
        //     }

        //     $trainings = DB::table("crttrainings")
        //         ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        //         ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        //         ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        //         ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
        //         ->join('locations', 'user_details.office_id', '=', 'locations.id')
        //         ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'crttrainings.mode_of_training')
        //         ->where('crttrainings.department_id', $departmentid)
        //         ->whereIn('crttrainings.training_for', $office)
        //         //->where('crt_designations.designation_id', $designation_id)
        //         ->where('crttrainings.status', 1)
        //         //->whereDate('crttrainings.start_date', '>=', Carbon::now())
        //         //->whereDate('crttrainings.start_date', '<=', $enddate)
        //         ->whereBetween('crttrainings.start_date', [$start_date, $end_date])
        //         ->where('crttrainings.nomination_required', '1')
        //         ->groupby('crttrainings.id')
        //         ->get();
        // } else {
        //     if ($trainingFilter == 1) {

        //         $trainings = DB::table("crttrainings")
        //             ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        //             ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        //             ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        //             ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
        //             ->join('locations', 'user_details.office_id', '=', 'locations.id')
        //             ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'crttrainings.mode_of_training')
        //             ->where('crttrainings.department_id', $departmentid)
        //             //->where('crt_designations.designation_id', $designation_id)
        //             ->where('crttrainings.status', 1)
        //             ->where('crttrainings.training_for', "All Office")
        //             //->whereDate('crttrainings.start_date', '>=', Carbon::now())
        //             //->whereDate('crttrainings.start_date', '<=', $enddate)
        //             ->whereBetween('crttrainings.start_date', [$start_date, $end_date])
        //             ->where('crttrainings.nomination_required', '1')
        //             ->groupby('crttrainings.id')
        //             ->get();
        //     } elseif ($trainingFilter == 2) {

        //         $trainings = DB::table("crttrainings")
        //             ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        //             ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        //             ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        //             ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
        //             ->join('locations', 'user_details.office_id', '=', 'locations.id')
        //             ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'crttrainings.mode_of_training')
        //             ->where('crttrainings.department_id', $departmentid)
        //             //->where('crt_designations.designation_id', $designation_id)
        //             ->where('crttrainings.status', 1)
        //             ->where('crttrainings.state_id', $stateId)
        //             ->where('crttrainings.training_for', "State")
        //             //->whereDate('crttrainings.start_date', '>=', Carbon::now())
        //             //->whereDate('crttrainings.start_date', '<=', $enddate)
        //             ->whereBetween('crttrainings.start_date', [$start_date, $end_date])
        //             ->where('crttrainings.nomination_required', '1')
        //             ->groupby('crttrainings.id')
        //             ->get();
        //     } else {

        //         $all_trainings = DB::table("crttrainings")
        //             ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        //             ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        //             ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        //             ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
        //             ->join('locations', 'user_details.office_id', '=', 'locations.id')
        //             ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'crttrainings.mode_of_training')
        //             ->where('crttrainings.department_id', $departmentid)
        //             //->where('crt_designations.designation_id', $designation_id)
        //             ->where('crttrainings.status', 1)
        //             ->where('crttrainings.training_for', "All Office")
        //             //->whereDate('crttrainings.start_date', '>=', Carbon::now())
        //             //->whereDate('crttrainings.start_date', '<=', $enddate)
        //             ->whereDate('crttrainings.start_date', '>=', $start_date)
        //             ->whereDate('crttrainings.start_date', '<=', $end_date)
        //             ->where('crttrainings.nomination_required', '1')
        //             ->groupby('crttrainings.id')
        //             ->get();

        //         $state_trainings = DB::table("crttrainings")
        //             ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        //             ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        //             ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        //             ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
        //             ->join('locations', 'user_details.office_id', '=', 'locations.id')
        //             ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'crttrainings.mode_of_training')
        //             ->where('crttrainings.department_id', $departmentid)
        //             //->where('crt_designations.designation_id', $designation_id)
        //             ->where('crttrainings.status', 1)
        //             ->where('crttrainings.state_id', $stateId)
        //             ->where('crttrainings.training_for', "State")
        //             //->whereDate('crttrainings.start_date', '>=', Carbon::now())
        //             //->whereDate('crttrainings.start_date', '<=', $enddate)
        //             ->whereBetween('crttrainings.start_date', [$start_date, $end_date])
        //             ->where('crttrainings.nomination_required', '1')
        //             ->groupby('crttrainings.id')
        //             ->get();

        //         $trainings = collect(array_merge($all_trainings->toArray(), $state_trainings->toArray()));
        //     }
        // }


        // $trainingArr = array();
        // $cnt = 0;
        // foreach ($trainings as $key => $value) {
        //     $designation = DB::table("crt_designations")
        //         ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        //         ->where('crt_designations.crt_id', $value->id)
        //         ->select('designation')
        //         ->pluck('designation');
        //     $trArr = array();
        //     $trArr['id'] = $value->id;
        //     $trArr['title'] = $value->title;
        //     $trArr['start_date'] = date("d-m-Y", strtotime($value->start_date));
        //     $trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));
        //     $trArr['lastnominne'] = date("d-m-Y", strtotime($value->lastnominne));
        //     $trArr['address'] = $value->address;
        //     $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
        //     $trArr['mode_of_training'] = $modeofname->name;
        //     // if ($value->mode_of_training == 0) {
        //     //     $trArr['mode_of_training'] = "Classroom-Non Residency";
        //     // }else if($value->mode_of_training == 3){
        //     //     $trArr['mode_of_training'] = "Classroom-Residency";
        //     // } else {
        //     //     $trArr['mode_of_training'] = "Online";
        //     // }
        //     $trArr['trainingcategory'] = $value->trainingcategory;
        //     $trArr['desc'] = $value->desc;

        //     if ($value->training_for == "PAN India") {
        //         $trArr['training_for'] = "PAN India";
        //     } elseif ($value->training_for == "Head Quarter") {
        //         $trArr['training_for'] = "Head Quarter";
        //     } elseif ($value->training_for == "State") {
        //         $trArr['training_for'] = "State";
        //     }
        //     if ($value->parent_office_id == 0) {
        //         $trArr['parent_office_id'] = "Head Quarter";
        //     } else {
        //         $trArr['parent_office_id'] = "State";
        //     }
        //     $trArr['design'] = $designation;
        //     $trainingArr[$cnt] = (object) $trArr;
        //     $cnt++;
        // }
        // $trainings = collect($trainingArr);

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();

        return view('backend.trainings.index', compact('year'));
    }

    public function getData(Request $request)
    {
        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $tracks = "";

        $filter = 1;
        $trainingFilter = 1;
        if (isset($request->filter)) {
            $filt = explode(",", $request->filter);
            $filter = $filt[0];
            if (isset($filt[1])) {
                $trainingFilter = $filt[1];
            }
        }

        if ($filter == 1) {
            /*$nextweek = strtotime("+1 week -1 day"); 
            $start_date = Carbon::now();
            $end_date = date("Y-m-d",$nextweek);*/
            $date = date("d-m-Y");
            $start_date = date("Y-m-d", strtotime('next monday', strtotime($date)));
            $end_date = date("Y-m-d", strtotime('next sunday', strtotime($start_date)));
        } elseif ($filter == 2) {
            //$nextMonth = strtotime('+1 month');
            //$enddate = date("Y-m-d",$nextMonth);
            $month1 = date("m");
            $month = date("m") + 1;
            $year = date("y");
            $nextyear = date("y") + 1;
            if ($month >= 13) {
                $start_date = "20" . $nextyear . "-01-01";
                $end_date = "20" . $nextyear . "-01-31";
            } else {
                $start_date = "20" . $year . "-" . $month . "-01";
                $end_date = "20" . $year . "-" . $month . "-31";
            }
        } elseif ($filter == 3) {
            //$current_quarter = ceil(date('n') / 3);
            //$enddate = date('Y-m-t', strtotime(date('Y') . '-' . (($current_quarter * 3)) . '-1'));
            $month = date("m");
            if ($month == 1 || $month == 2 || $month == 3) {
                $start_month = 1;
                $end_month = 3;
            } elseif ($month == 4 || $month == 5 || $month == 6) {
                $start_month = 4;
                $end_month = 6;
            } elseif ($month == 7 || $month == 8 || $month == 9) {
                $start_month = 7;
                $end_month = 9;
            } else {
                $start_month = 10;
                $end_month = 12;
            }
            $year = date("y");
            $nextyear = date("y") + 1;
            if ($month > 12) {
                $start_date = "20" . $nextyear . "-01-01";
                $end_date = "20" . $nextyear . "-03-31";
            } else {
                $start_date = "20" . $year . "-" . $start_month . "-01";
                $end_date = "20" . $year . "-" . $end_month . "-31";
            }
        } elseif ($filter == 5) {
            //$current_quarter = ceil(date('n') / 3);
            //$enddate = date('Y-m-t', strtotime(date('Y') . '-' . (($current_quarter * 3)) . '-1'));
            $month = date("m");
            if ($month == 01 || $month == 02 || $month == 03) {
                $start_month = 4;
                $end_month = 6;
            } elseif ($month == 4 || $month == 5 || $month == 6) {
                $start_month = 7;
                $end_month = 9;
            } elseif ($month == 7 || $month == 8 || $month == 9) {
                $start_month = 10;
                $end_month = 12;
            } elseif ($month == 10 || $month == 11 || $month == 12) {
                $start_month = 1;
                $end_month = 3;
            }
            $year = date("y");
            $nextyear = date("y") + 1;

            if ($month == 10 || $month == 11 || $month == 12) {
                $start_date = "20" . $nextyear . "-01-01";
                $end_date = "20" . $nextyear . "-03-31";
            } else {
                $start_date = "20" . $year . "-" . $start_month . "-01";
                $end_date = "20" . $year . "-" . $end_month . "-31";
            }
        } elseif ($filter == 6) {
            //$current_quarter = ceil(date('n') / 3);
            //$enddate = date('Y-m-t', strtotime(date('Y') . '-' . (($current_quarter * 3)) . '-1'));
            $month = date("m");
            if ($month == 1 || $month == 2 || $month == 3) {
                $start_month = 10;
                $end_month = 12;
            } elseif ($month == 4 || $month == 5 || $month == 6) {
                $start_month = 1;
                $end_month = 3;
            } elseif ($month == 7 || $month == 8 || $month == 9) {
                $start_month = 4;
                $end_month = 6;
            } else {
                $start_month = 7;
                $end_month = 9;
            }
            $year = date("y");
            $nextyear = date("y") - 1;
            if ($month == 1 || $month == 2 || $month == 3) {
                $start_date = "20" . $nextyear . "-10-01";
                $end_date = "20" . $nextyear . "-12-31";
            } else {
                $start_date = "20" . $year . "-" . $start_month . "-01";
                $end_date = "20" . $year . "-" . $end_month . "-31";
            }
        } elseif ($filter == 4) {

            //$year =strtotime('+1 year');
            //$enddate = date("Y-m-d",$year);


            $month = date("m");
            $year = date("y");
            $nextyear = date("y") + 1;
            if ($month > 12) {
                $start_date = "20" . $nextyear . "-01-01";
                $end_date = "20" . $nextyear . "-12-31";
            } else {
                $start_date = "20" . $year . "-01-01";
                $end_date = "20" . $year . "-12-31";
            }
        }

        $crtid = array();
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $designation_id =  $studentdetail->designation_id;
        $crttrainingsdata  = DB::table('crttrainings')->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')->where('crttrainings.department_id', $departmentid)->where('crt_designations.designation_id', $designation_id)->whereDate('crttrainings.lastnominne', '>=', Carbon::now())->get();
        foreach ($crttrainingsdata as $crttrainingsdatas) {
            $crtid[] = $crttrainingsdatas->crt_id;
        }
        $list = implode(', ', $crtid);

        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $stateId = $location[0]->state_id;
            }
        }



        if ($officeLocation == 0) {

            if ($trainingFilter == 2) {
                $office = ["Head Quarter"];
            } elseif ($trainingFilter == 1) {
                $office = ["PAN India"];
            } else {
                $office = ["Head Quarter", "PAN India"];
            }
            /*echo $start_date;
            echo $end_date;*/
            $trainings = DB::table("crttrainings")
                ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'crttrainings.mode_of_training', 'crttrainings.designationid')
                ->where('crttrainings.department_id', $departmentid)
                ->whereIn('crttrainings.training_for', $office)
                //->where('crt_designations.designation_id', $designation_id)
                ->where('crttrainings.status', 1)
                //->whereDate('crttrainings.start_date', '>=', Carbon::now())
                //->whereDate('crttrainings.start_date', '<=', $enddate)
                //->whereDate('crttrainings.start_date', '>=', $start_date)
                //->whereDate('crttrainings.start_date', '<=', $end_date)
                ->whereBetween('crttrainings.start_date', [$start_date, $end_date])
                ->where('crttrainings.nomination_required', '1')
                ->groupby('crttrainings.id')
                ->orderBy('crttrainings.start_date', 'desc')
                ->get();
        } else {
            if ($trainingFilter == 1) {

                $trainings = DB::table("crttrainings")
                    ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'crttrainings.mode_of_training', 'crttrainings.designationid')
                    ->where('crttrainings.department_id', $departmentid)
                    //->where('crt_designations.designation_id', $designation_id)
                    ->where('crttrainings.status', 1)
                    ->where('crttrainings.training_for', "PAN India")
                    //->whereDate('crttrainings.start_date', '>=', Carbon::now())
                    //->whereDate('crttrainings.start_date', '<=', $enddate)
                    ->whereBetween('crttrainings.start_date', [$start_date, $end_date])
                    ->where('crttrainings.nomination_required', '1')
                    ->groupby('crttrainings.id')
                    ->orderBy('crttrainings.start_date', 'desc')
                    ->get();
            } elseif ($trainingFilter == 2) {

                $trainings = DB::table("crttrainings")
                    ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'crttrainings.mode_of_training', 'crttrainings.designationid')
                    ->where('crttrainings.department_id', $departmentid)
                    //->where('crt_designations.designation_id', $designation_id)
                    ->where('crttrainings.status', 1)
                    ->where('crttrainings.state_id', $stateId)
                    ->where('crttrainings.training_for', "State")
                    //->whereDate('crttrainings.start_date', '>=', Carbon::now())
                    //->whereDate('crttrainings.start_date', '<=', $enddate)
                    ->whereBetween('crttrainings.start_date', [$start_date, $end_date])
                    ->where('crttrainings.nomination_required', '1')
                    ->groupby('crttrainings.id')
                    ->orderBy('crttrainings.start_date', 'desc')
                    ->get();
            } else {
                $all_trainings = DB::table("crttrainings")
                    ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'crttrainings.mode_of_training', 'crttrainings.designationid')
                    ->where('crttrainings.department_id', $departmentid)
                    //->where('crt_designations.designation_id', $designation_id)
                    ->where('crttrainings.status', 1)
                    ->where('crttrainings.training_for', "PAN India")
                    //->whereDate('crttrainings.start_date', '>=', Carbon::now())
                    //->whereDate('crttrainings.start_date', '<=', $enddate)
                    ->whereBetween('crttrainings.start_date', [$start_date, $end_date])
                    ->where('crttrainings.nomination_required', '1')
                    /*->groupby('user_details.user_id')
                        ->distinct()*/
                    ->groupby('crttrainings.id')
                    ->orderBy('crttrainings.start_date', 'desc')
                    ->get();

                $state_trainings = DB::table("crttrainings")
                    ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'crttrainings.mode_of_training', 'crttrainings.designationid')
                    ->where('crttrainings.department_id', $departmentid)
                    //->where('crt_designations.designation_id', $designation_id)
                    ->where('crttrainings.status', 1)
                    ->where('crttrainings.state_id', $stateId)
                    ->where('crttrainings.training_for', "State")
                    //->whereDate('crttrainings.start_date', '>=', Carbon::now())
                    //->whereDate('crttrainings.start_date', '<=', $enddate)
                    ->whereBetween('crttrainings.start_date', [$start_date, $end_date])
                    ->where('crttrainings.nomination_required', '1')
                    ->groupby('crttrainings.id')
                    ->orderBy('crttrainings.start_date', 'desc')
                    ->get();

                $trainings = collect(array_merge($all_trainings->toArray(), $state_trainings->toArray()));
            }
        }

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;


        $trainingArr = array();
        $cnt = 0;
        foreach ($trainings as $key => $value) {
            $designation = DB::table("crt_designations")
                ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->where('crt_designations.crt_id', $value->id)
                ->select('designation')
                ->pluck('designation');
            $role  = DB::table("fn_role_id")
                ->join('functional_role', 'fn_role_id.role_id', 'functional_role.function_id')
                ->where('fn_role_id.crt_id', $value->id)
                ->select('role_name')
                ->pluck('role_name');

            $trArr = array();
            if ($value->designationid) {
                $trArr['design'] = $designation;
            } else {
                $trArr['design'] = $role;
            }
            $trArr['id'] = $value->id;
            $trArr['title'] = $value->title;
            $trArr['start_date'] = date("d-m-Y", strtotime($value->start_date));
            $trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));
            $trArr['lastnominne'] = date("d-m-Y", strtotime($value->lastnominne));
            $trArr['address'] = $value->address;
            $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
            $trArr['mode_of_training'] = $modeofname->name;
            // if ($value->mode_of_training == 0) {
            //     $trArr['mode_of_training'] = "Classroom-Non Residency";
            // }else if($value->mode_of_training == 3){
            //     $trArr['mode_of_training'] = "Classroom-Residency";
            // } else {
            //     $trArr['mode_of_training'] = "Online";
            // }

            $trArr['trainingcategory'] = $value->trainingcategory;
            $trArr['desc'] = $value->desc;

            if ($value->training_for == "PAN India") {
                $trArr['training_for'] = "PAN India";
            } elseif ($value->training_for == "Head Quarter") {
                $trArr['training_for'] = "Head Quarter";
            } elseif ($value->training_for == "State") {
                $trArr['training_for'] = "State";
            }

            if ($value->parent_office_id == 0) {
                $trArr['parent_office_id'] = "Head Quarter";
            } else {
                $trArr['parent_office_id'] = "State";
            }
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $trainings = collect($trainingArr);

        return DataTables::of($trainings)
    
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
                }
                if ($has_edit) {

                    $currentdate1 = Carbon::now()->toDateString('Y-m-d');
                    $currentdate = date("d-m-Y", strtotime($currentdate1));
                    $lastnominne = $q->lastnominne;
                    $c = DB::table('crttrainings')->whereDate('lastnominne', "<", Carbon::now())->where('crttrainings.nomination_required', '1')->where('id', $q->id)->count();
                    if ($c > 0) {
                    } else {
                        $resu = DB::table('tab_training_status')->where('user_id', auth()->user()->id)->where('crt_id', $q->id)->count();
                        if ($resu > 0) {
                            $status = DB::table('tab_training_status')->select('status')->where('user_id', auth()->user()->id)->where('crt_id', $q->id)->first();
                            $statusval = $status->status;
                            if ($statusval == "1") {
                                $edit = '<span class="btn btn-xs btn-success mb-1">Request Approved</span>';
                            } else if ($statusval == "2") {
                                $edit = '<span class="btn btn-xs btn-danger mb-1 text-white" >Request Rejected</span>';
                            } else {
                                $edit = '<span class="btn btn-xs btn-primary mb-1" >Request Pending</span>';
                            }
                        } else {
                            date_default_timezone_set('Asia/Kolkata');
                            $currentdate = date('d-m-Y');
                            $current_time = date('H:i');

                            $studentid = auth()->user()->id;
                            $studentdetail  = Userdetail::where('user_id', $studentid)->first();
                            $designation_id =  $studentdetail->designation_id;

                            $desi_count = DB::table('crt_designations')->where('crt_id', $q->id)->where('designation_id', $designation_id)->count();
                            if ($desi_count > 0) {
                                if ($currentdate == $q->lastnominne) {
                                    if ($current_time < $q->lastnominnetime) {
                                        $edit = '<a href="javascript:void(0);" class="btn btn-xs btn-success mb-1" titl="' . $q->title . '" onclick="checkNomination(' . $q->id . ',this);">Register</a>';
                                    } else {
                                        $edit = '';
                                    }
                                } else {
                                    $edit = '<a href="javascript:void(0);" class="btn btn-xs btn-success mb-1" titl="' . $q->title . '" onclick="checkNomination(' . $q->id . ',this);">Register</a>';
                                }
                            }
                        }
                    }

                    $view .= $edit;
                }
                if ($has_delete) {
                    $delete = '<a href="javascript:void(0);" class="btn btn-xs btn-warning mb-1 viewDetails" data-id="' . $q->id . '" onclick="viewDetails(' . $q->id . ');">View Details</a>';
                    $view .= $delete;
                }
                return $view;
            })
            ->rawColumns(['actions', 'image'])
            ->make();
    }

    public function training_status()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();
        if (count($year) > 0) {
            $yearId = $year[0]->id;
        } else {
            $yearId = '';
        }

        $status  = DB::table('tab_training_status')
            ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('users', 'users.id', '=', 'tab_training_status.reportingmanager_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
            ->join('user_details as udt1', 'tab_training_status.reportingmanager_id', '=', 'udt1.user_id')
            ->join('emp_user_function', 'udt1.organisationaldept_role', '=', 'emp_user_function.empcode')
            ->join('department_role', 'emp_user_function.function_as', '=', 'department_role.role_name')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->where('tab_training_status.user_id', $studentid)
            ->where('crttrainings.status', 1)
            ->where('crttrainings.year_id', $yearId)
            ->where('crttrainings.department_id', $departmentid)
            ->select('crttrainings.id AS crtId', 'crttrainings.start_date', 'crttrainings.end_date', 'tab_training_status.id', 'tab_training_status.reportingmanager_id as reportingmanager_id', 'tab_training_status.nominate_date as statusdate', 'tab_training_status.status as status', 'crttrainings.title as title', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS name"), 'tab_training_status.crt_id', 'tab_training_status.user_id', 'tab_training_status.action_on as acton', 'locations.parent_office_id', 'venues.address', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'department_role.role_name as drole', 'crttrainings.mode_of_training')
            //->groupby('udt1.user_id','user_details.user_id')     
            ->get();

        /*$trainingArr = array();
            $cnt = 0;
            
            foreach ($status as $key => $value) {
                $role = DB::table('user_tracks')->where('user_id',$value->reportingmanager_id)->count();
                if($role>0){
                    $admin = DB::table('user_details')
                        ->join('locations', 'user_details.office_id', '=', 'locations.id')
                        ->where('locations.parent_office_id', '0')
                        ->where('user_details.user_id',$studentid)
                        ->count();
                    if($admin>0){
                        $user_role="HQ Track Admin";
                    }else{
                        $user_role="State Admin";
                    }   
                    
                }else{
                    $user_role="Reporting Officer";
                }
                $trArr = array();
                $trArr['reportingmanager_id'] = $value->reportingmanager_id;
                $trArr['id'] = $value->id;
                $trArr['crtId'] = $value->crtId;
                $trArr['statusdate'] = date("d-m-Y", strtotime($value->statusdate));
                $trArr['status'] = $value->status;
                $trArr['title'] = $value->title;
                if($user_role=="HQ Track Admin"){
                    $trArr['name']="(HQ) Track Admin";
                }else{
                    $trArr['name']=$value->name;
                }
                $trArr['crt_id'] = $value->crt_id;
                $trArr['user_id'] = $value->user_id;
                $trArr['address'] = $value->address;
                $trArr['trainingcategory'] = $value->trainingcategory;
                $trArr['desc'] = $value->desc;
                $trArr['acton'] = date("d-m-Y", strtotime($value->acton));
                $trArr['start_date'] = date("d-m-Y", strtotime($value->start_date));
                $trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));

                if($user_role=="HQ Track Admin"){
                    $trArr['drole']="";
                }else{
                    $trArr['name']="(".$user_role.")";
                }
                
                if($value->mode_of_training == "0"){
                    $trArr['mode_of_training'] = "Classroom";
                }else{
                    $trArr['mode_of_training'] = "Online";
                }
                if($value->training_for == "PAN India"){
                    $trArr['training_for'] = "PAN India";
                }elseif($value->training_for == "Head Quarter"){
                    $trArr['training_for'] = "Head Quarter";
                }elseif($value->training_for == "State"){
                    $trArr['training_for'] = "State";
                }
                
                if($value->parent_office_id == 0){
                    $trArr['parent_office_id'] = "Head Quarter";
                }else{
                    $trArr['parent_office_id'] = "State";
                }
                $trainingArr[$cnt] = (object) $trArr;
                $cnt++;
            }
            $status = collect($trainingArr);*/
        $statusArr = array();
        $cnt = 0;

        foreach ($status as $key => $value) {
            $matchArr = array("crt_id" => $value->crt_id, "user_id" => $value->user_id);
            $result = array();
            if (count($statusArr) > 0) {
                foreach ($statusArr as $key1 => $value1) {
                    foreach ($matchArr as $k => $v) {
                        if (!isset($value1[$k]) || $value1[$k] != $v) {
                            continue 2;
                        }
                    }
                    $result[] = $value1;
                }
            }

            if (count($result) == 0) {
                $role = DB::table('user_tracks')->where('user_id', $value->reportingmanager_id)->count();
                if ($role > 0) {
                    $admin = DB::table('user_details')
                        ->join('locations', 'user_details.office_id', '=', 'locations.id')
                        ->where('locations.parent_office_id', '0')
                        ->where('user_details.user_id', $studentid)
                        ->count();
                    if ($admin > 0) {
                        $user_role = "HQ Track Admin";
                    } else {
                        $user_role = "State Admin";
                    }
                } else {
                    $user_role = "Reporting Officer";
                }

                $statusArr[$cnt]['id'] = $value->id;
                $statusArr[$cnt]['crtId'] = $value->crtId;
                $statusArr[$cnt]['statusdate'] = date("d-m-Y", strtotime($value->statusdate));
                $statusArr[$cnt]['status'] = $value->status;
                $statusArr[$cnt]['title'] = $value->title;
                if ($user_role == "HQ Track Admin") {
                    $statusArr[$cnt]['name'] = "(HQ) Track Admin";
                } else {
                    $statusArr[$cnt]['name'] = $value->name;
                }

                $statusArr[$cnt]['crt_id'] = $value->crt_id;
                $statusArr[$cnt]['user_id'] = $value->user_id;
                $statusArr[$cnt]['address'] = $value->address;
                $statusArr[$cnt]['parent_office_id'] = $value->parent_office_id;
                $statusArr[$cnt]['training_for'] = $value->training_for;
                $statusArr[$cnt]['trainingcategory'] = $value->trainingcategory;

                $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
                $statusArr[$cnt]['mode_of_training'] = $modeofname->name;

                // if ($value->mode_of_training == "0") {
                //     $statusArr[$cnt]['mode_of_training'] = "Classroom-Non Residency";
                // }else if($value->mode_of_training == "3"){
                //     $statusArr[$cnt]['mode_of_training'] = "Classroom-Residency";
                // } else {
                //     $statusArr[$cnt]['mode_of_training'] = "Online";
                // }

                if ($value->training_for == "PAN India") {
                    $statusArr[$cnt]['training_for'] = "PAN India";
                } elseif ($value->training_for == "Head Quarter") {
                    $statusArr[$cnt]['training_for'] = "Head Quarter";
                } elseif ($value->training_for == "State") {
                    $statusArr[$cnt]['training_for'] = "State";
                }

                if ($value->parent_office_id == 0) {
                    $statusArr[$cnt]['parent_office_id'] = "Head Quarter";
                } else {
                    $statusArr[$cnt]['parent_office_id'] = "State";
                }

                $statusArr[$cnt]['desc'] = $value->desc;
                $statusArr[$cnt]['acton'] = $value->acton;
                $statusArr[$cnt]['start_date'] = date("d-m-Y", strtotime($value->start_date));
                $statusArr[$cnt]['end_date'] = date("d-m-Y", strtotime($value->end_date));
                if ($user_role == "HQ Track Admin") {
                    $statusArr[$cnt]['drole'] = "";
                } else {
                    $statusArr[$cnt]['drole'] = "(" . $user_role . ")";
                }
                //$statusArr[$cnt]['drole'] = $user_role;//$value->drole;

                $cnt = $cnt + 1;
            }
        }

        $status = array();
        foreach ($statusArr as $skey => $sValue) {
            $status[] = (object)$sValue;
        }
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'desc')->pluck('year', 'id');

        return view('backend.trainings.status', compact('year', 'yearData'));
    }


    public function training_status_ajax(Request $request)
    {
        $yearid = $request->year_id;
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        $status  = DB::table('tab_training_status')
            ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('users', 'users.id', '=', 'tab_training_status.reportingmanager_id')
            ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
            ->join('user_details as udt1', 'tab_training_status.reportingmanager_id', '=', 'udt1.user_id')
            ->join('emp_user_function', 'udt1.organisationaldept_role', '=', 'emp_user_function.empcode')
            ->join('department_role', 'emp_user_function.function_as', '=', 'department_role.role_name')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->where('tab_training_status.user_id', auth()->user()->id)
            ->where('crttrainings.status', 1)
            ->where('crttrainings.year_id', $yearid)
            ->where('crttrainings.department_id', $departmentid)
            ->select('crttrainings.id AS crtId', 'crttrainings.start_date', 'crttrainings.end_date', 'tab_training_status.id', 'tab_training_status.nominate_date as statusdate', 'tab_training_status.reportingmanager_id as reportingmanager_id', 'tab_training_status.status as status', 'crttrainings.title as title', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS name"), 'tab_training_status.crt_id', 'tab_training_status.user_id', 'tab_training_status.action_on as acton', 'locations.parent_office_id', 'venues.address', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'department_role.role_name as drole', 'crttrainings.mode_of_training')
            // ->groupby('user_details.user_id')
            // ->groupby('udt1.user_id')       
            ->get();

        $trainingArr = array();
        $cnt = 0;

        foreach ($status as $key => $value) {
            $role = DB::table('user_tracks')->where('user_id', $value->reportingmanager_id)->count();
            if ($role > 0) {
                $admin = DB::table('user_details')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->where('locations.parent_office_id', '0')
                    ->where('user_details.user_id', $studentid)
                    ->count();
                if ($admin > 0) {
                    $user_role = "HQ Track Admin";
                } else {
                    $user_role = "State Admin";
                }
            } else {
                $user_role = "Reporting Officer";
            }
            $trArr = array();
            $trArr['reportingmanager_id'] = $value->reportingmanager_id;
            $trArr['id'] = $value->id;
            $trArr['crtId'] = $value->crtId;
            $trArr['statusdate'] = date("d-m-Y", strtotime($value->statusdate));
            $trArr['status'] = $value->status;
            $trArr['title'] = $value->title;
            if ($user_role == "HQ Track Admin") {
                $trArr['name'] = "HQ Admin";
            } else {
                $trArr['name'] = $value->name;
            }
            $trArr['crt_id'] = $value->crt_id;
            $trArr['user_id'] = $value->user_id;
            $trArr['address'] = $value->address;
            $trArr['trainingcategory'] = $value->trainingcategory;
            $trArr['desc'] = $value->desc;
            $trArr['acton'] = date("d-m-Y", strtotime($value->acton));
            $trArr['start_date'] = date("d-m-Y", strtotime($value->start_date));
            $trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));
            if ($user_role == "HQ Track Admin") {
                $trArr['drole'] = "";
            } else {
                $trArr['name'] = "(" . $user_role . ")";
            }
            $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
            $trArr['mode_of_training'] = $modeofname->name;
            // if ($value->mode_of_training == "0") {
            //     $trArr['mode_of_training'] = "Classroom-Non Residency";
            // }else if($value->mode_of_training == "3"){
            //     $trArr['mode_of_training'] = "Classroom-Residency";
            // } else {
            //     $trArr['mode_of_training'] = "Online";
            // }
            if ($value->training_for == "PAN India") {
                $trArr['training_for'] = "PAN India";
            } elseif ($value->training_for == "Head Quarter") {
                $trArr['training_for'] = "Head Quarter";
            } elseif ($value->training_for == "State") {
                $trArr['training_for'] = "State";
            }

            if ($value->parent_office_id == 0) {
                $trArr['parent_office_id'] = "Head Quarter";
            } else {
                $trArr['parent_office_id'] = "State";
            }
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $status = collect($trainingArr);
        $statusArr = array();
        $cnt = 0;

        foreach ($status as $key => $value) {
            $matchArr = array("crt_id" => $value->crt_id, "user_id" => $value->user_id);
            $result = array();
            if (count($statusArr) > 0) {
                foreach ($statusArr as $key1 => $value1) {
                    foreach ($matchArr as $k => $v) {
                        if (!isset($value1[$k]) || $value1[$k] != $v) {
                            continue 2;
                        }
                    }
                    $result[] = $value1;
                }
            }

            if (count($result) == 0) {
                $role = DB::table('user_tracks')->where('user_id', $value->reportingmanager_id)->count();
                if ($role > 0) {
                    $admin = DB::table('user_details')
                        ->join('locations', 'user_details.office_id', '=', 'locations.id')
                        ->where('locations.parent_office_id', '0')
                        ->where('user_details.user_id', $studentid)
                        ->count();
                    if ($admin > 0) {
                        $user_role = "HQ Track Admin";
                    } else {
                        $user_role = "State Admin";
                    }
                } else {
                    $user_role = "Reporting Officer";
                }

                $statusArr[$cnt]['id'] = $value->id;
                $statusArr[$cnt]['crtId'] = $value->crtId;
                $statusArr[$cnt]['statusdate'] = date("d-m-Y", strtotime($value->statusdate));
                $statusArr[$cnt]['status'] = $value->status;
                $statusArr[$cnt]['title'] = $value->title;
                if ($user_role == "HQ Track Admin") {
                    $statusArr[$cnt]['name'] = "HQ Admin";
                } else {
                    $statusArr[$cnt]['name'] = $value->name;
                }
                $statusArr[$cnt]['crt_id'] = $value->crt_id;
                $statusArr[$cnt]['user_id'] = $value->user_id;
                $statusArr[$cnt]['address'] = $value->address;
                $statusArr[$cnt]['parent_office_id'] = $value->parent_office_id;
                $statusArr[$cnt]['training_for'] = $value->training_for;
                $statusArr[$cnt]['trainingcategory'] = $value->trainingcategory;
                $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
                $statusArr[$cnt]['mode_of_training'] = $modeofname->name;
                // if ($value->mode_of_training == "0") {
                //     $statusArr[$cnt]['mode_of_training'] = "Classroom-Non Residency";
                // }else if($value->mode_of_training == "3"){
                //     $statusArr[$cnt]['mode_of_training'] = "Classroom-Residency";
                // } else {
                //     $statusArr[$cnt]['mode_of_training'] = "Online";
                // }
                $statusArr[$cnt]['desc'] = $value->desc;
                $statusArr[$cnt]['acton'] = $value->acton;
                $statusArr[$cnt]['start_date'] = date("d-m-Y", strtotime($value->start_date));
                $statusArr[$cnt]['end_date'] = date("d-m-Y", strtotime($value->end_date));
                if ($user_role == "HQ Track Admin") {
                    $statusArr[$cnt]['drole'] = "";
                } else {
                    $statusArr[$cnt]['drole'] = "(" . $user_role . ")";
                }

                $cnt = $cnt + 1;
            }
        }

        $status = array();
        foreach ($statusArr as $skey => $sValue) {
            $status[] = (object)$sValue;
        }
        $status = collect($status);
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();

        return json_encode(array('data' => $status));
    }

    public function approved_training()
    {
        $crtid = array();

        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = Userdetail::where('user_id', auth()->user()->id)->select('office_id', 'department_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $departmentid = $user[0]->department_id;
            }
        }

        // if ($officeLocation == 0) {
        //     $office = ["HQ Office", "PAN India"];
        // } else {
        //     $office = ["State", "PAN India"];
        // }

        // $attended_training  = DB::table('crttrainings')
        //     ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        //     ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        //     ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        //     ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        //     ->select('categories.name as trainingcategory', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.title as title', 'crttrainings.description as description', 'venues.address', 'crttrainings.training_for', 'crttrainings.id AS crtId', 'designations.designation as dname', 'crttrainings.mode_of_training', 'crttrainings.lastnominne')
        //     ->where('crttrainings.status', 1)
        //     ->where('crttrainings.nomination_required', '1')
        //     ->whereIn('crttrainings.training_for', $office)            
        //     ->groupby('crttrainings.id')
        //     ->get();
        
        // $trainingArr = array();
        // $cnt = 0;
        // foreach ($attended_training as $key => $value) {
        //     $designation = DB::table("crt_designations")
        //         ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        //         ->where('crt_designations.crt_id', $value->crtId)
        //         ->select('designation')
        //         ->pluck('designation');

        //     $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . ' - ' . date("d-m-Y", strtotime($value->end_date));
        //     $trArr['date_of_nomination'] = date("d-m-Y", strtotime($value->lastnominne));
        //     $trArr['trainingcategory'] = $value->trainingcategory;
        //     $trArr['id'] = $value->crtId;
        //     $trArr['title'] = $value->title;
        //     $trArr['description'] = $value->description;
        //     $trArr['address'] = $value->address;
        //     $trArr['dname'] = $value->dname;
        //     $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
        //     $trArr['mode_of_training'] = $modeofname->name;           
        //     if ($value->training_for == "PAN India") {
        //         $trArr['training_for'] = "PAN India";
        //     } elseif ($value->training_for == "Head Quarter") {
        //         $trArr['training_for'] = "Head Quarter";
        //     } elseif ($value->training_for == "State") {
        //         $trArr['training_for'] = "State";
        //     }
        //     $trArr['design'] = $designation;

        //     $trainingArr[$cnt] = (object) $trArr;
        //     $cnt++;
        // }
        // $attended_training = collect($trainingArr);

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'desc')->pluck('year', 'id');
        // return view('backend.trainings.approved_training', compact('attended_training', 'year', 'yearData'));
        return view('backend.trainings.approved_training', compact('year', 'yearData'));

    }


//     public function approved_training_ajax(Request $request)
//     //check: if Reporting officer is posted in delhi and applicant is telangna based all state pan headquarter allowed 
//     {
//         $yearid = $request->input('year_id');

//         $tracks = "";
//         $studentid = auth()->user()->id;
//         $studentdetail  = Userdetail::where('user_id', $studentid)->first();
//         $departmentid =  $studentdetail->department_id;
//         $rmid =  $studentdetail->reportingmanager_id;
//         /* For Office Location */
//         $officeLocation = 1;
//         if (isset(auth()->user()->id)) {
//             $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
//             if (count($user) > 0) {
//                 $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
//                 $officeLocation = $location[0]->parent_office_id;
//                 $stateId = $location[0]->state_id;
//             }
//         }
//         if ($officeLocation == 0) {
//             $office = ["HQ Office", "PAN India"];
//         } else {
//             $office = ["State", "PAN India"];
//         }
//         $usertrack_city_admin = DB::table('user_tracks')->where('user_id', $studentid)->pluck('state_id');
//         $state = $usertrack_city_admin->toArray();

//         $approvals   = DB::table('crttrainings')
//             ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
//             ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
//             ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
//             ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
//             ->select('categories.name as trainingcategory', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.title as title', 'crttrainings.description as description', 'venues.address', 'crttrainings.training_for', 'crttrainings.id AS crtId', 'designations.designation as dname', 'crttrainings.mode_of_training', 'crttrainings.lastnominne')
//             ->where('crttrainings.status', 1)
//             ->where('crttrainings.year_id', $yearid)
//             ->where('crttrainings.nomination_required', '1')
//             ->whereIn('crttrainings.training_for', $office)
//             //   ->where('crttrainings.state_id',$stateId)
//             //    ->whereDate('crttrainings.start_date', '<=', Carbon::now())
//             ->groupby('crttrainings.id')
//             ->orderBy('crttrainings.start_date', 'desc')
//             ->get();

//         $trainingArr = array();
//         $cnt = 0;
//         foreach ($approvals as $key => $value) {
//             $tbtrstatus = DB::table('tab_training_status')->where('reportingmanager_id', $studentid)->where('crt_id', $value->crtId)->count();
//             $tbtrstatushistry = DB::table('tab_training_status_history')
//                 ->join('tab_training_status', 'tab_training_status.id', 'tab_training_status_history.tab_status_id')
//                 ->where('tab_training_status_history.reportingmanager_id', $studentid)
//                 ->where('tab_training_status.crt_id', $value->crtId)
//                 ->count();
//             if ($tbtrstatus > 0 || $tbtrstatushistry > 0) {
//                 $designation = DB::table("crt_designations")
//                     ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
//                     ->where('crt_designations.crt_id', $value->crtId)
//                     ->select('designation')
//                     ->pluck('designation');

//                 $trArr = array();
//                 $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . ' - ' . date("d-m-Y", strtotime($value->end_date));
//                 $trArr['date_of_nomination'] = date("d-m-Y", strtotime($value->lastnominne));
//                 $trArr['trainingcategory'] = $value->trainingcategory;
//                 $trArr['id'] = $value->crtId;
//                 $trArr['title'] = $value->title;
//                 $trArr['description'] = $value->description;
//                 $trArr['address'] = $value->address;
//                 $trArr['dname'] = $value->dname;
//                 $trArr['design'] = $designation;
//                 $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
//             $trArr['mode_of_training'] = $modeofname->name;
                
//                 if ($value->training_for == "PAN India") {
//                     $trArr['training_for'] = "PAN India";
//                 } elseif ($value->training_for == "Head Quarter") {
//                     $trArr['training_for'] = "Head Quarter";
//                 } elseif ($value->training_for == "State") {
//                     $trArr['training_for'] = "State";
//                 }
//                 $trainingArr[$cnt] = (object) $trArr;
//                 $cnt++;
//             }
//         }
//         $approvals = collect($trainingArr);

//         $has_view = true;
//         $has_edit = true;
//         $has_delete = true;
//         $has_publish = true;
//         $has_unpublish = true;

//         return DataTables::of($approvals)
//             ->addIndexColumn()
//             ->addColumn('nomination', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

//                 $approved  = DB::table('tab_training_status')
//                 ->where('tab_training_status.status', '=', 3)
//                 ->where('tab_training_status.role_id', '=', 4)
//                 ->where('tab_training_status.crt_id', $q->id)
//                 ->where('tab_training_status.reportingmanager_id', auth()->user()->id)
//                 ->get();
                
//                 $totalapproved=count($approved);

//                 /*$view = '<a href="approved_training_list?approved=' . base64_encode($q->id) . '" class="btn btn-xs btn-success mb-1" target="_blank">Approved List</a>
// 			<br><a href="pending_training?applied=' . base64_encode($q->id) . '" class="btn btn-xs btn-warning mb-1" target="_blank">Pending List</a>
// <br><a href="rejected_training?reject=' . base64_encode($q->id) . '" class="btn btn-xs btn-danger text-white mb-1" target="_blank">Rejected List</a>';*/
//                 $view='<a href="subordinate_list?crt=' . ($q->id) . '" class="btn btn-xs btn-primary mb-1" target="_blank">View ('.$totalapproved.')</a>';
		
//                 return $view;
//             })
//             ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
//                 $view = "";
//                 $edit = "";
//                 $delete = "";
//                 if ($request->show_deleted == 1) {
//                     return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
//                 }

//                 return $view;
//             })
//             ->rawColumns(['actions', 'nomination', 'image'])
//             ->make();
//     }

public function approved_training_ajax(Request $request)
    {
        $yearid = $request->input('year_id');        
        $user_id = auth()->user()->id;
        $user_emp = auth()->user()->emp_code;
        $samereportinuserid = DB::table('user_details')->where('reportingmanager_id', $user_emp)->pluck('user_id');
        
        $approvals = DB::table('tab_training_status')
                    ->join('crttrainings','crttrainings.id','=','tab_training_status.crt_id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                    ->join('users', 'users.id', '=', 'tab_training_status.user_id')
                    ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS emp_name"),'users.emp_code','categories.name as trainingcategory', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.title as title', 'crttrainings.description as description', 'venues.address', 'crttrainings.training_for', 'crttrainings.id AS crtId', 'designations.designation as dname', 'crttrainings.mode_of_training', 'crttrainings.lastnominne','tab_training_status.role_id','tab_training_status.status')
                    ->where('crttrainings.status', 1)
                    ->where('crttrainings.nomination_required', '1')
                    ->where('crttrainings.year_id', $yearid)
                    ->whereIn('tab_training_status.user_id',$samereportinuserid)
                    ->orderBy('crttrainings.lastnominne', 'desc')->groupby('crttrainings.id')->get();       

        $trainingArr = array();
        $cnt = 0;
        foreach ($approvals as $key => $value) {                
                $trArr = array();
                $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . ' to ' . date("d-m-Y", strtotime($value->end_date));
                $trArr['date_of_nomination'] = date("d-m-Y", strtotime($value->lastnominne));
                $trArr['trainingcategory'] = $value->trainingcategory;
                $trArr['id'] = $value->crtId;
                $trArr['title'] = $value->title;
                $trArr['description'] = $value->description;
                $trArr['address'] = $value->address;
                $trArr['dname'] = $value->dname;
                $trArr['emp_name'] = $value->emp_name;
                $trArr['emp_code'] = $value->emp_code;
                $trArr['emp_code'] = $value->emp_code;
                $trArr['status'] = $value->status;
                $trArr['role_id'] = $value->role_id;
                // $trArr['design'] = $designation;
                $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
                $trArr['mode_of_training'] = $modeofname->name;              
                if ($value->training_for == "PAN India") {
                    $trArr['training_for'] = "PAN India";
                } elseif ($value->training_for == "Head Quarter") {
                    $trArr['training_for'] = "Head Quarter";
                } elseif ($value->training_for == "State") {
                    $trArr['training_for'] = "State";
                }
                $trainingArr[$cnt] = (object) $trArr;
                $cnt++;
           
        }
        $approvals = collect($trainingArr);        
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($approvals)
            ->addIndexColumn()
            ->addColumn('nomination', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                if($q->status==1){$status = "Approved";}elseif($q->status==2){$status = "Waitlisted";}
                elseif($q->status==4){$status = "Pending";}
                elseif($q->status==5){$status = "Withdrawn";}
                elseif($q->status==6){$status = "Move to Related Training";}
                else{$status = "Pending";}

                if($q->role_id== 4){$role_name = "Reporting Officer";
                } elseif($q->role_id== 3){$role_name = "State Training Coordinator";
                }else{$role_name = "NIC HQ Training Coordinator";}           
                $view='<button class="btn btn-xs btn-info mb-1">'.$status.' ('.$role_name.')</button> ';
		
                return $view;
            })
            ->rawColumns(['nomination'])
            ->make();

        
    }


    public function approved_training_list(Request $request)
    {
      
        $action = array();

        if (base64_decode($request->input('approved'))) {

            $id = base64_decode($request->input('approved'));
            $userid = Auth::user()->id;
            $crt_name   = DB::table('crttrainings')->where('id', $id)->where('status', '1')->select('*')->first();

            $studentdetail  = Userdetail::where('user_id', $userid)->first();
            $approved  = DB::table('tab_training_status')
                ->leftjoin('tab_training_status_history', 'tab_training_status.id', '=', 'tab_training_status_history.tab_status_id')
                ->join('users', 'users.id', '=', 'tab_training_status.user_id')
                ->join('crttrainings as c', 'c.id', '=', 'tab_training_status.crt_id')
                ->join('digital_user_details as du', 'du.empcode', '=', 'users.emp_code')
                ->where('tab_training_status_history.status', '=', 1)
                ->where('tab_training_status.crt_id', $id)
                ->where('tab_training_status_history.reportingmanager_id', auth()->user()->id)
                ->select('tab_training_status.id', 'du.empcode', 'du.fullname', 'du.email', 'du.designation', 'du.state', 'du.place_of_posting', 'c.title', 'c.start_date', 'c.end_date')
                ->groupby('tab_training_status.user_id')
                ->first();
            
            $authUser = DB::table('digital_user_details')
                ->where('empcode', auth()->user()->emp_code)
                ->select('*')->first();
            $officeLocation = 1;
            if (isset(auth()->user()->id)) {
                $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
                if (count($user) > 0) {
                    $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                    $officeLocation = $location[0]->parent_office_id;
                }
            }

            $mailsend = '<p>à¤ªà¥à¤°à¤¿à¤¯ à¤¸à¤¹à¤¯à¥‹à¤—à¥€,</p>
<pre>
à¤®à¥à¤à¥‡ à¤†à¤ªà¤•à¥‹ à¤¯à¤¹ à¤¬à¤¤à¤¾à¤¤à¥‡ à¤¹à¥à¤  à¤–à¥à¤¶à¥€  à¤¹à¥ˆ à¤•à¤¿ à¤‘à¤¨à¤²à¤¾à¤‡à¤¨ à¤¸à¤¤à¥à¤° à¤®à¥‡à¤‚ à¤­à¤¾à¤— à¤²à¥‡à¤¨à¥‡ à¤•à¥‡ à¤²à¤¿à¤
à¤†à¤ªà¤•à¤¾ à¤¨à¤¾à¤®à¤¾à¤‚à¤•à¤¨ à¤¸à¥à¤µà¥€à¤•à¤¾à¤° à¤•à¤° à¤²à¤¿à¤¯à¤¾ à¤—à¤¯à¤¾ à¤¹à¥ˆà¥¤ à¤®à¥à¤à¥‡ à¤¯à¤¹ à¤­à¥€ à¤¸à¥‚à¤šà¤¿à¤¤ à¤•à¤°à¤¨à¤¾ à¤¹à¥ˆ à¤•à¤¿ à¤†à¤ª à¤¨à¥€à¤šà¥‡ à¤¦à¤¿à¤ à¤—à¤
à¤²à¤¿à¤‚à¤• à¤•à¥‡ à¤®à¤¾à¤§à¥à¤¯à¤® à¤¸à¥‡ à¤‡à¤¸ à¤¸à¤¤à¥à¤° à¤®à¥‡ à¤­à¤¾à¤— à¤²à¥‡ à¤¸à¤•à¤¤à¥‡ à¤¹à¥ˆà¤‚à¥¤';
            if (isset($crt_name->slot) && $crt_name->slot) {
                $mailsend .=  '  à¤¸à¤¤à¥à¤° ' . $crt_name->slot . ' à¤¬à¤œà¥‡ à¤¶à¥à¤°à¥‚ à¤¹à¥‹à¤—à¤¾à¥¤
';
            }
            $mailsend .=  '
à¤•à¥ƒà¤ªà¤¯à¤¾ à¤§à¥à¤¯à¤¾à¤¨ à¤¦à¥‡à¤‚, à¤†à¤ª à¤¸à¥‰à¤«à¥à¤Ÿà¤µà¥‡à¤¯à¤° à¤®à¥‡à¤‚ à¤‰à¤ªà¤²à¤¬à¥à¤§ à¤•à¤°à¤¾à¤ à¤—à¤ à¤®à¤¾à¤§à¥à¤¯à¤® à¤¸à¥‡, &ldquo;à¤¹à¤¾à¤¥&rdquo; à¤‰à¤ à¤¾à¤•à¤° à¤¯à¤¾ à¤šà¥ˆà¤Ÿ à¤¬à¥‰à¤•à¥à¤¸  
à¤•à¥‡ à¤®à¤¾à¤§à¥à¤¯à¤® à¤¸à¥‡ (à¤¸à¤¤à¥à¤° à¤µà¥à¤¯à¤¾à¤–à¥à¤¯à¤¾à¤¨ à¤•à¥€ à¤¸à¤®à¤¾à¤ªà¥à¤¤à¤¿ à¤•à¥‡ à¤¬à¤¾à¤¦) à¤µà¤¿à¤·à¤¯ à¤ªà¤° à¤…à¤ªà¤¨à¥‡ à¤ªà¥à¤°à¤¶à¥à¤¨ à¤ªà¥‚à¤› à¤¸à¤•à¤¤à¥‡ à¤¹à¥ˆà¤‚à¥¤<br>
à¤†à¤ªà¤¸à¥‡ à¤…à¤¨à¥à¤°à¥‹à¤§ à¤¹à¥ˆ à¤•à¤¿ à¤²à¥‰à¤—à¤¿à¤¨ à¤•à¥‡ à¤²à¤¿à¤ à¤‰à¤ªà¤¯à¥‹à¤—à¤•à¤°à¥à¤¤à¤¾ à¤¨à¤¾à¤® à¤•à¥‡ à¤°à¥‚à¤ª à¤®à¥‡à¤‚ à¤•à¤°à¥à¤®à¤šà¤¾à¤°à¥€ à¤•à¥‹à¤¡ à¤•à¥‡ à¤¸à¤¾à¤¥ à¤…à¤ªà¤¨à¥‡ à¤¨à¤¾à¤® à¤•à¤¾ à¤‰à¤ªà¤¯à¥‹à¤— à¤•à¤°à¥‡à¤‚à¥¤

</pre>

<p>à¤¸à¤¾à¤¦à¤° à¤ªà¥à¤°à¤£à¤¾à¤®,</p>

<p>Dear Colleague,</p>

<p>I am pleased to inform you that your nomination for participating in the online session has <br>
been accepted. I am also to inform you that you can participate to view this session through <br>
the link that is given below.<br/>&nbsp;';
            if (isset($crt_name->slot) && $crt_name->slot) {
                $mailsend .=  ' The session will start at ' . $crt_name->slot . '.&nbsp;<br/>';
            }
            $mailsend .=  ' Kindly note that you may ask your question (after the end of the session  <br>
lecture) by raising your hand or by typing your question through the chat box&nbsp;provided.
You are requested to use your name with employee code as username for login. <br>
</p>

<p><br />
<strong>URL</strong>&nbsp;:&nbsp;<br />
<strong>Conference ID</strong>:&nbsp;<br />
<strong>Password</strong>&nbsp;:&nbsp;</p>

<p>Regards,</p>

';
            if ($authUser->fullname_hindi) {
                $mailsend .=  '<p><strong>' . $authUser->fullname_hindi . '</strong></strong>&nbsp;/&nbsp;';
            }
            $mailsend .=  $authUser->emp_title . ' ' . $authUser->fullname . '</p>
<p><strong>' . $authUser->designation . '</strong></p>
';
            if ($authUser->place_of_posting_hindi) {
                $mailsend .= '<p><strong>' . $authUser->place_of_posting_hindi . '</strong></p>';
            }
            $mailsend .= '<p><strong>' . $authUser->place_of_posting . '</strong></p>
            <p><strong>à¤°à¤¾à¤·à¥à¤Ÿà¥à¤°à¥€à¤¯&nbsp;à¤¸à¥‚à¤šà¤¨à¤¾&nbsp;à¤µà¤¿à¤œà¥à¤žà¤¾à¤¨&nbsp;à¤•à¥‡à¤‚à¤¦à¥à¤°,</strong></p>
            <p>National Informatics Centre,</p>
            <p><strong>à¤¸à¥€à¤œà¥€à¤“&nbsp;à¤•à¥‰à¤®à¥à¤ªà¥à¤²à¥‡à¤•à¥à¤¸,&nbsp;à¤¨à¤ˆ&nbsp;à¤¦à¤¿à¤²à¥à¤²à¥€&nbsp;-110003</strong></p>
            <p>CGO Complex, New Delhi-110003</p>
            <p><strong>à¤«à¥‹à¤¨:&nbsp;<a href="callto:011-24305939" onclick="window.top.Com_Zimbra_Phone.unsetOnbeforeunload()">011-24305939</a>,&nbsp;à¤†à¤ˆà¤ªà¥€: 5939,&nbsp;à¤®à¥‹à¤¬à¤¾à¤‡à¤²:&nbsp;<a href="callto:' . $authUser->mobile . '" onclick="window.top.Com_Zimbra_Phone.unsetOnbeforeunload()">' . $authUser->mobile . '</a></strong></p>
<p>Phone:&nbsp;<a href="callto:011-24305939" onclick="window.top.Com_Zimbra_Phone.unsetOnbeforeunload()">011-24305939</a>,&nbsp;IP :&nbsp;5939,&nbsp;Mobile:&nbsp;<a href="callto:' . $authUser->mobile . '" onclick="window.top.Com_Zimbra_Phone.unsetOnbeforeunload()">' . $authUser->mobile . '</a>&nbsp;</p>
<p>&nbsp;</p>';
            return view('backend.trainings.approved-list', compact('approved', 'crt_name', 'authUser', 'officeLocation', 'mailsend'));
        } elseif (base64_decode($request->input('applied'))) {
            $id = base64_decode($request->input('applied'));
            $userid = Auth::user()->id;
            $studentdetail  = Userdetail::where('user_id', $userid)->first();
            $applied  = DB::table('tab_training_status')
                ->leftjoin('tab_training_status_history', 'tab_training_status.id', '=', 'tab_training_status_history.tab_status_id')
                ->join('users', 'users.id', '=', 'tab_training_status.user_id')
                ->join('crttrainings as c', 'c.id', '=', 'tab_training_status.crt_id')
                ->join('digital_user_details as du', 'du.empcode', '=', 'users.emp_code')
                ->where('tab_training_status_history.status', '=', 1)
                ->where('tab_training_status.crt_id', $id)
                ->where('tab_training_status_history.reportingmanager_id', auth()->user()->id)
                ->select('tab_training_status.id as id', 'du.empcode as empcode', 'du.fullname as fullname', 'du.email as email', 'du.designation as designation', 'du.state as state', 'du.place_of_posting as place_of_posting', 'c.title as title', 'c.start_date as start_date', 'c.end_date as end_date')
                ->groupby('tab_training_status.user_id')
                ->first();
            
            return view('backend.trainings.approved-list', compact('applied', 'action'));
        }
    }
    public function sendInvitation(Request $request)
    {
        $toemail = preg_replace('/\s+/', '', $request->toemail);
        $ccemail = preg_replace('/\s+/', '', $request->ccemail);
        $data = array(
            'name' => 'Colleague',
            'tomail' => explode(',', $toemail),
            'fromail' => $request->fromemail,
            'ccemail' => explode(',', $ccemail),
            'content' => $request->mailbox,
            'subject' => $request->subjectemail
        );
        //    dd($data);exit();


        Mail::send('backend.email.confirmemail', $data, function ($message) use ($data) {
            foreach ($data['tomail'] as $toM) {
                $message->to($toM);
            }
            foreach ($data['ccemail'] as $ccM) {
                $message->cc($ccM);
            }
            $message->cc('vidya.kosh@nic.in');
            $message->from($data['fromail']);
            $message->subject($data['subject']);
        });
        return back()->withFlashSuccess('Invitation Mail Send to ' . $toemail . ' Successfully!');
    }



    public function approved_training_ajax_list(Request $request)
    {

        
        $id = base64_decode($request->input('approved_id'));

        $userid = Auth::user()->id;
        $studentdetail  = Userdetail::where('user_id', $userid)->first();
        $departmentid =  $studentdetail->department_id;

        //dd($id);
        $approved  = DB::table('tab_training_status')
            ->leftjoin('tab_training_status_history', 'tab_training_status.id', '=', 'tab_training_status_history.tab_status_id')
            ->join('users', 'users.id', '=', 'tab_training_status.user_id')
            ->join('crttrainings as c', 'c.id', '=', 'tab_training_status.crt_id')
            ->join('digital_user_details as du', 'du.empcode', '=', 'users.emp_code')
            ->where('tab_training_status_history.status', '=', 1)
            ->where('tab_training_status_history.role_id', '=', 4)
            ->where('tab_training_status.crt_id', $id)
            ->where('tab_training_status_history.reportingmanager_id', auth()->user()->id)

            ->select('tab_training_status.id', 'du.empcode', 'du.fullname', 'du.email', 'du.mobile', 'du.designation', 'du.state', 'du.place_of_posting', 'c.title', 'c.start_date', 'c.end_date')
            ->groupby('tab_training_status.user_id')
            ->orderBy('du.state', 'asc')
            ->get();
        $trainingArr = array();
        $cnt = 0;
        foreach ($approved as $key => $value) {
            $trArr = array();
            $trArr['id'] = $value->id;
            $trArr['empcode'] = $value->empcode;
            $trArr['fullname'] = $value->fullname;
            $trArr['email'] = $value->email;
            $trArr['designation'] = $value->designation;
            $trArr['state'] = $value->state;
            $trArr['place_of_posting'] = $value->place_of_posting;
            $trArr['mobile'] = $value->mobile;

            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $approved = collect($trainingArr);

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($approved)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
                }

                return $view;
            })
            ->rawColumns(['actions'])
            ->make();
    }

    public function rejected_training_ajax_list(Request $request)
    {
        $id = base64_decode($request->input('reject_id'));

        $userid = Auth::user()->id;
        $studentdetail  = Userdetail::where('user_id', $userid)->first();
        $departmentid =  $studentdetail->department_id;

        $approved  = DB::table('tab_training_status')
            ->leftjoin('tab_training_status_history','tab_training_status.id','=','tab_training_status_history.tab_status_id')
            ->join('users', 'users.id', '=', 'tab_training_status.user_id')
            ->join('crttrainings as c', 'c.id', '=', 'tab_training_status.crt_id')
            ->join('digital_user_details as du', 'du.empcode', '=', 'users.emp_code')
            ->where('tab_training_status.status', '=', 2)
            ->where('tab_training_status.crt_id', $id)
            ->where('tab_training_status_history.role_id', '=', 4)
            ->where('tab_training_status.reportingmanager_id', auth()->user()->id)
            ->select('tab_training_status.id', 'tab_training_status.action_on','du.superannuation_date', 'du.empcode', 'du.fullname', 'du.email', 'du.designation', 'du.state', 'du.place_of_posting', 'c.title', 'c.start_date', 'c.end_date')
            ->groupby('tab_training_status.user_id')
            ->orderBy('du.state', 'asc')
            ->get();
        // dd($approved);
        $trainingArr = array();
        $cnt = 0;
        foreach ($approved as $key => $value) {
            $trArr = array();
            $trArr['id'] = $value->id;
            $trArr['empcode'] = $value->empcode;
            $trArr['fullname'] = $value->fullname;
            $trArr['email'] = $value->email;
            $trArr['designation'] = $value->designation;
            $trArr['superannuation']=date("d-m-Y", strtotime($value->superannuation_date));

            $trArr['state'] = $value->state;
            $trArr['place_of_posting'] = $value->place_of_posting;
            $trArr['recieved_date'] = date('d-m-Y H:i:s', strtotime($value->action_on));


            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $approved = collect($trainingArr);

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($approved)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
                }

                return $view;
            })
            ->rawColumns(['actions'])
            ->make();
    }

    public function pending_training(Request $request)
    {
        $id = base64_decode($request->input('applied'));
        $action = array();

        $pending  = DB::table('tab_training_status')
            ->join('users', 'users.id', '=', 'tab_training_status.user_id')
            ->join('crttrainings as c', 'c.id', '=', 'tab_training_status.crt_id')
            ->join('digital_user_details as du', 'du.empcode', '=', 'users.emp_code')
            ->where('tab_training_status.status', '=', 3)
            ->where('tab_training_status.role_id', '=', 4)
            ->where('tab_training_status.crt_id', $id)
            ->where('c.last_approval', '<', Carbon::now())
            ->where('tab_training_status.reportingmanager_id', auth()->user()->id)
            ->select('tab_training_status.id as id', 'du.empcode as empcode', 'du.fullname as fullname', 'du.email as email', 'du.designation as designation', 'du.state as state', 'du.place_of_posting as place_of_posting', 'c.title as title', 'c.start_date as start_date', 'c.end_date as end_date', 'c.last_approval as last_approval')
            ->groupby('tab_training_status.user_id')
            ->first();

        return view('backend.trainings.pending-list', compact('pending', 'action'));
    }
    public function pending_training_ajax(Request $request)
    {
        $id = base64_decode($request->input('applied'));

        $pending  = DB::table('tab_training_status')
            ->join('users', 'users.id', '=', 'tab_training_status.user_id')
            ->join('crttrainings as c', 'c.id', '=', 'tab_training_status.crt_id')
            ->join('digital_user_details as du', 'du.empcode', '=', 'users.emp_code')
            ->where('tab_training_status.status', '=', 3)
            ->where('tab_training_status.role_id', '=', 4)
            ->where('tab_training_status.crt_id', $id)
            ->where('c.last_approval', '<', Carbon::now())
            ->where('tab_training_status.reportingmanager_id', auth()->user()->id)
            ->select('tab_training_status.id as id', 'du.empcode as empcode', 'du.fullname as fullname', 'du.email as email', 'du.designation as designation', 'du.state as state', 'du.place_of_posting as place_of_posting', 'c.title as title', 'c.start_date as start_date', 'c.end_date as end_date', 'tab_training_status.reportingmanager_id')
            ->groupby('tab_training_status.user_id')
            ->get();

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;
        return DataTables::of($pending)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";

                return $view;
            })
            ->rawColumns(['actions'])
            ->make();
    }

   public function approved_nomination_training_ajax_list(Crttraining $crt,Request $request)
    {

            $userid = Auth::user()->id;
           
		if (isset($userid)) {
                $user = DB::table('user_details')->where('user_id', $userid)->select('office_id')->get();
                if (count($user) > 0) {
                            $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                            $officeLocation = $location[0]->parent_office_id;
                        }
                
                 }

            $stateid = DB::table('user_tracks')->where('user_id', auth()->user()->id)->pluck('state_id');
          
            // if ($officeLocation == 0) {

                $approved  = DB::table('tab_training_status')
                    ->leftjoin('tab_training_status_history', 'tab_training_status.id', '=', 'tab_training_status_history.tab_status_id')
                    ->join('users', 'users.id', '=', 'tab_training_status.user_id')
                    ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->join('crttrainings', 'crttrainings.id', '=', 'tab_training_status.crt_id')
                    ->join('digital_user_details as du', 'du.empcode', '=', 'users.emp_code')
                    ->select('crttrainings.training_for_id','du.empcode','du.place_of_posting','du.emp_title','du.fullname','du.email','du.designation','du.superannuation_date','du.state','users.id as uid', 'tab_training_status.id as tid', 'tab_training_status.action_on', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'locations.office_name', 'locations.state_id')
                    ->where('tab_training_status_history.status', '=', 1)
                    ->where('users.active',1)                    
                    ->where('tab_training_status.crt_id', $crt->id)
                    ->groupby('tab_training_status.user_id');
                    if ($officeLocation == 0) {
                        $approved->where('tab_training_status_history.role_id', '=', '2');
                    }else{
                        $approved->whereIn('locations.state_id', $stateid)->where('tab_training_status_history.role_id', '=', '3');
                    }
                $approved  = $approved->orderBy('users.emp_code', 'asc')->get();
                    
            // } else {
             
            //     $approved  = DB::table('tab_training_status')
            //         ->leftjoin('tab_training_status_history', 'tab_training_status.id', '=', 'tab_training_status_history.tab_status_id')
            //         ->join('users', 'users.id', '=', 'tab_training_status.user_id')
            //         ->join('user_details', 'user_details.user_id', '=', 'tab_training_status.user_id')
            //         ->join('locations', 'locations.id', '=', 'user_details.office_id')
            //         ->join('crttrainings', 'crttrainings.id', '=', 'tab_training_status.crt_id')
            //         ->join('digital_user_details as du', 'du.empcode', '=', 'users.emp_code')
            //         ->select('du.empcode','du.place_of_posting','du.emp_title','du.fullname','du.email','du.designation','du.superannuation_date','du.state','users.id as uid', 'tab_training_status.id as tid', 'tab_training_status.action_on', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'locations.office_name', 'locations.state_id')
            //         ->where('tab_training_status_history.status', '=', 1)
            //         
            //         ->where('tab_training_status.crt_id', $crt->id)
            //         
            //         ->groupby('tab_training_status.user_id')
            //         ->orderBy('users.emp_code', 'asc')
            //         ->get();
            // }           
           
        
        $trainingArr = array();
        $cnt = 0;
        foreach ($approved as $key => $value) {

            $trArr = array();
            $stateId = $value->state_id;
            if (is_numeric($stateId)) {
                $statename = DB::table('states')->where('id', $stateId)->value('state');
            } else {
                $statename = $stateId;
            }
            if($stateId =='44'){
                $trArr['place_of_posting'] = $value->place_of_posting ;       
            }else{
                $trArr['place_of_posting'] = $value->place_of_posting ;
            }
            $trArr['id'] = $value->tid;
            $trArr['empcode'] = $value->empcode;
            $trArr['fullname'] = $value->emp_title . ' ' . $value->fullname;
            $trArr['email'] = $value->email;
            $trArr['designation'] = $value->designation;
            $trArr['superannuation'] = date("d-m-Y", strtotime($value->superannuation_date));
           // $trArr['documents'] = $value->documents;
            $trArr['state'] = $statename;
           // $trArr['mobile'] = $value->mobile;
           // $trArr['workex_text_content'] = $value->workex_text_content;
           // $trArr['recieved_date'] = date('d-m-Y H:i:s', strtotime($value->action_on));
            $trArr['crt_id'] = $crt->id;
            //$trArr['reporting_name'] = $value->reporting_off_name;
           // $trArr['reporting_email'] = $value->reporting_off_email;
           // $trArr['hod_name'] = $value->hodname;
           // $trArr['hod_email'] = $value->hod_email;
           // $trArr['hog_name'] = $value->hogname;
           // $trArr['hog_email'] = $value->hog_email;
            //$trArr['category_id'] = $crt->category_id;
            $trArr['uid'] = $value->uid;
            $trArr['userid'] = $userid;
            $trArr['officeLocation'] = $officeLocation;
            $trArr['training_for_id'] = $value->training_for_id;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $approved = collect($trainingArr);
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($approved)
            ->addIndexColumn()
            ->addColumn('crt_checkbox', function ($q) use ($has_delete, $request) {
                if($q->officeLocation == '1'){   
                    if($q->training_for_id == '3'){
                        $classwithdrawn_training = '';
                    }else{
                        $classwithdrawn_training = 'disabled';
                    }              
                    $reportingmanagerwithdrawn  = DB::table('tab_training_status')->where('reportingmanager_id',$q->userid)->where('status','1')->where('crt_id',$q->crt_id)->count();
                    if($reportingmanagerwithdrawn !=0 ){
                        $classwithdrawn = '';
                    }else{
                        $classwithdrawn = 'disabled';
                    }
                    }else{
                        $classwithdrawn = '';
                        $classwithdrawn_training = '';
                    }
                    $today = Carbon::now()->format('Y-m-d H:m:s');
                    $trainings_start_today = DB::table('crttrainings')->where('id',$q->crt_id)->where('start_date','>',$today)->count();
                    if($trainings_start_today > '0'){
                     $classwithdrawn = '';
                    }else{
                     $classwithdrawn = 'disabled';
                    }
                $view = "";
                $view = "<input type='checkbox' data_id3='1'  id='check_box' ".$classwithdrawn."  ".$classwithdrawn_training." name='crtid[]' class='checkbox not-exported' onclick='javascript: checkdatamainwait(this);' data_id2='" . $q->id . "' value='" . $q->id . "'/>";
                return $view;
            })
            ->addColumn('request_forwarded', function ($q) use ($has_delete, $request) {

                if($q->officeLocation == '1'){
                    if($q->training_for_id == '3'){
                        $classwithdrawn_training = '';
                    }else{
                        $classwithdrawn_training = 'disabled';
                    }                  
                    $reportingmanagerwithdrawn  = DB::table('tab_training_status')->where('reportingmanager_id',$q->userid)->where('status','1')->where('crt_id',$q->crt_id)->count();
                    if($reportingmanagerwithdrawn !=0 ){
                        $classwithdrawn = '';
                    }else{
                        $classwithdrawn = 'disabled';
                    }
                    }else{
                        $classwithdrawn = '';
                        $classwithdrawn_training = '';
                    }
                    $today = Carbon::now()->format('Y-m-d H:m:s');
                   $trainings_start_today = DB::table('crttrainings')->where('id',$q->crt_id)->where('start_date','>',$today)->count();
                   if($trainings_start_today > '0'){
                    $classwithdrawn = '';
                   }else{
                    $classwithdrawn = 'disabled';
                   }

                $withdraw_type  = DB::table('training_withdraw_type')->orderBy('name', 'asc')->get();
                $view = "<select id='mainwaitlist' ".$classwithdrawn." ".$classwithdrawn_training."  class='mainwaitlist".$q->id." form-control' name='withdraw_type[]'><option value='0' data_id3 ='" . $q->id . "'>Please Select</option>";

                foreach ($withdraw_type as $withdrawtype) {
                    $view .= "<option value='" . $withdrawtype->id . "' data_id3 ='" . $q->id . "' requesttitle='" .$withdrawtype->name . "'>$withdrawtype->name</option>";
                }
                $view .= "</select> <br> <select id='mainwaitmode' ".$classwithdrawn." ".$classwithdrawn_training." class='mainwaitmode".$q->id." form-control' name='withdraw_mode[]'><option value='0' data_id3 ='" . $q->id . "'>Please Select</option>";

                $withdraw_mode  = DB::table('training_withdraw_mode')->orderBy('id', 'asc')->get();
                foreach ($withdraw_mode as $withdrawmode) {
                    $view .= "<option value='" . $withdrawmode->id . "' data_id3 ='" . $q->id . "' requestmode='" .$withdrawmode->name . "'>$withdrawmode->name</option>";
                }
                $view .= "</select> <br> <input type='text' ".$classwithdrawn." ".$classwithdrawn_training." class='request_email_date withdrawmode_date".$q->id." form-control' placeholder='DD-MM-YYYY' value='' id='withdrawmode_date".$q->id."' name='withdrawmode_date[]'>";

                
                return $view;
            })
            ->addColumn('traininguser', function ($q) use ($has_delete, $request) {
                $view = "";
                $traininguser = DB::table('attendances_history')
                    ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                    ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('attendances_history.present', '=', '1')
                    ->whereDate('crttrainings.start_date','>=', Carbon::now())
                    ->where('attendances_history.user_id', '=', $q->uid)
                    ->groupBy('attendances.training_id')
                    ->get();

                $user_training_name = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $traininguser, 'type' => 'Attended:-'])
                    ->render();

                $trainingnomination = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.start_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '3')->get();
                $usertrainingnomination = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingnomination, 'type' => 'Applied for Nomination:-'])
                    ->render();

                $trainingshortlisted = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.start_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '4')->get();
                $usertrainingshortlisted = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingshortlisted, 'type' => 'Shortlisted:-'])
                    ->render();
                $trainingapproved = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.start_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '1')->get();
                $usertrainingapproved = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingapproved, 'type' => 'Approved:-'])
                    ->render();
                $trainingwaitlisted = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.start_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '2')->get();
                $usertrainingwaitlisted = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingwaitlisted, 'type' => 'Waitlisted:-'])
                    ->render();
                $trainingwithdraw = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.start_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '5')->get();
                $usertrainingwithdraw = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingwithdraw, 'type' => 'Withdraw:-'])
                    ->render();

                $view = $user_training_name . '' . $usertrainingnomination . '' . $usertrainingshortlisted . '' . $usertrainingapproved . '' . $usertrainingwaitlisted . '' . $usertrainingwithdraw;

                return $view;
            })
           
            ->addColumn('crt_reason', function ($q) use ($has_delete, $request) {
               
                if($q->officeLocation == '1'){     
                    if($q->training_for_id == '3'){
                        $classwithdrawn_training = '';
                    }else{
                        $classwithdrawn_training = 'disabled';
                    }              
                    $reportingmanagerwithdrawn  = DB::table('tab_training_status')->where('reportingmanager_id',$q->userid)->where('status','1')->where('crt_id',$q->crt_id)->count();
                    if($reportingmanagerwithdrawn !=0 ){
                        $classwithdrawn = '';
                    }else{
                        $classwithdrawn = 'disabled';
                    }
                    }else{
                        $classwithdrawn = '';
                        $classwithdrawn_training = '';
                    }
                    
                    $today = Carbon::now()->format('Y-m-d H:m:s');
                    $trainings_start_today = DB::table('crttrainings')->where('id',$q->crt_id)->where('start_date','>',$today)->count();
                    if($trainings_start_today > '0'){
                     $classwithdrawn = '';
                    }else{
                     $classwithdrawn = 'disabled';
                    }

                $withdraw_reason  = DB::table('training_withdraw_reason')->orderBy('id', 'asc')->get();
                $view = "<select id='withdrawreason' ". $classwithdrawn." ". $classwithdrawn_training." class='withdrawreason".$q->id." form-control' name='withdraw_reason[]'><option value='0' data_id3 ='" . $q->id . "'>Please Select</option>";

                foreach ($withdraw_reason as $withdrawreason) {
                    $view .= "<option value='" . $withdrawreason->id . "' data_id3 ='" . $q->id . "' reasontitle='". $withdrawreason->name ."'>$withdrawreason->name</option>";
                }

                $view .= "</select> ";
                return $view;
            })
            // ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
            //     $view = "";
            //     if ($request->show_deleted == 1) {
            //         return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
            //     }

            //     return $view;
            // })
            // ->addColumn('docs', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

            //     $view = '<a href="' . url('/storage/uploads/nominee/' . $q->crt_id . '/' . $q->documents) . '">' . $q->documents . '</a>';

            //     return $view;
            // })
            ->rawColumns(['traininguser', 'trainingcategories', 'actions',  'crt_checkbox','crt_reason','request_forwarded'])
            ->make();
    }

    // public function approved_nomination_training_ajax_list(Request $request)
    // {

        
    //     $id = base64_decode($request->input('approved_id'));
    //     $admintype = $request->input('admintype');

    //     $userid = Auth::user()->id;
    //     $studentdetail  = Userdetail::where('user_id', $userid)->first();
    //     $departmentid =  $studentdetail->department_id;
    //     if ($admintype == 2) {

    //         $approved  = DB::table('tab_training_status')
    //             ->leftjoin('tab_training_status_history', 'tab_training_status.id', '=', 'tab_training_status_history.tab_status_id')
    //             ->join('users', 'users.id', '=', 'tab_training_status.user_id')
    //             ->join('crttrainings as c', 'c.id', '=', 'tab_training_status.crt_id')
    //             ->join('digital_user_details as du', 'du.empcode', '=', 'users.emp_code')
    //             //  ->where('tab_training_status.status','=', 1)
    //             ->where('tab_training_status_history.status', '=', 1)
    //             ->where('tab_training_status_history.role_id', '=', $admintype)
    //             ->where('tab_training_status.crt_id', $id)
    //             // ->where('tab_training_status_history.reportingmanager_id',auth()->user()->id)

    //             ->select('tab_training_status.workex_text_content','tab_training_status.documents','tab_training_status.id', 'tab_training_status.action_on', 'c.title', 'c.start_date', 'c.end_date', 'du.*')
    //             ->groupby('tab_training_status.user_id')
    //             ->orderBy('du.state', 'asc')
    //             ->get();
    //     } else if ($admintype == 3) {

    //         $stateid = DB::table('user_tracks')->where('user_id', auth()->user()->id)->pluck('state_id');
    //         $approved  = DB::table('tab_training_status')
    //             ->leftjoin('tab_training_status_history', 'tab_training_status.id', '=', 'tab_training_status_history.tab_status_id')
    //             ->join('users', 'users.id', '=', 'tab_training_status.user_id')
    //             ->join('user_details', 'user_details.user_id', '=', 'tab_training_status.user_id')
    //             ->join('locations', 'locations.id', '=', 'user_details.office_id')
    //             ->join('crttrainings as c', 'c.id', '=', 'tab_training_status.crt_id')
    //             ->join('digital_user_details as du', 'du.empcode', '=', 'users.emp_code')
    //             ->where('tab_training_status_history.status', '=', 1)
    //             ->where('tab_training_status_history.role_id', '=', $admintype)
    //             ->where('tab_training_status.crt_id', $id)
    //             ->whereIn('locations.state_id', $stateid)
    //             ->select('tab_training_status.workex_text_content','tab_training_status.documents','tab_training_status.id', 'tab_training_status.action_on', 'c.title', 'c.start_date', 'c.end_date', 'du.*')
    //             ->groupby('tab_training_status.user_id')
    //             ->orderBy('du.state', 'asc')
    //             ->get();
    //     }

    //     // dd($approved);
    //     $trainingArr = array();
    //     $cnt = 0;
    //     foreach ($approved as $key => $value) {

    //         $trArr = array();
    //         $trArr['id'] = $value->id;
    //         $trArr['empcode'] = $value->empcode;
    //         $trArr['fullname'] = $value->fullname;
    //         $trArr['email'] = $value->email;
    //         $trArr['designation'] = $value->designation;
    //         $trArr['superannuation']=date("d-m-Y", strtotime($value->superannuation_date));

    //         $trArr['documents'] = $value->documents;
    //         $trArr['state'] = $value->state;
    //         $trArr['mobile'] = $value->mobile;
    //         $trArr['workex_text_content'] = $value->workex_text_content;

    //         $trArr['place_of_posting'] = $value->place_of_posting;
    //         $trArr['recieved_date'] = date('d-m-Y H:i:s', strtotime($value->action_on));

    //         $trArr['crt_id']=$id;

    //         $trArr['reporting_name'] = $value->reporting_off_name;
    //         $trArr['reporting_email'] = $value->reporting_off_email;

    //         $trArr['hod_name'] = $value->hodname;
    //         $trArr['hod_email'] = $value->hod_email;

    //         $trArr['hog_name'] = $value->hogname;
    //         $trArr['hog_email'] = $value->hog_email;

    //         /*    if($value->reportingmanagerempcode>0){
    //                  $trArr['reporting_email'] = $reporting_officer->email;
    //                  $trArr['reporting_designation'] = $reporting_officer->designation;
    //                  $trArr['reporting_mobile'] = $reporting_officer->mobile;
    //                  $trArr['reporting_ip'] = $reporting_officer->ip_number;
    //                  }else{
    //                  $trArr['reporting_name'] = '';
    //                  $trArr['reporting_email'] = '';
    //                  $trArr['reporting_designation'] = '';
    //                  $trArr['reporting_mobile'] = '';
    //                  $trArr['reporting_ip'] = '';
                     
    //                  }
         
    //                if($value->hod_id>0){
         
    //                      $trArr['hod_name'] = $hod_officer->fullname;
    //                      $trArr['hod_email'] = $hod_officer->email;
    //                      $trArr['hod_designation'] = $hod_officer->designation;
    //                      $trArr['hod_mobile'] = $hod_officer->mobile;
    //                      $trArr['hod_ip'] = $hod_officer->ip_number;
             
    //                  }else{
                        
    //                      $trArr['hod_name'] = $reporting_officer->fullname;
    //                      $trArr['hod_email'] = $reporting_officer->email;
    //                      $trArr['hod_designation'] = $reporting_officer->designation;
    //                      $trArr['hod_mobile'] = $reporting_officer->mobile;
    //                      $trArr['hod_ip'] = $reporting_officer->ip_number;
             
    //                  }
    //                  if($value->hog_id>0){
         
    //                  $trArr['hog_name'] = $hog_officer->fullname;
    //                  $trArr['hog_email'] = $hog_officer->email;
    //                  $trArr['hog_designation'] = $hog_officer->designation;
    //                  $trArr['hog_mobile'] = $hog_officer->mobile;
    //                  $trArr['hog_ip'] = $hog_officer->ip_number;
         
    //                  }else{
         
    //                  $trArr['hog_name'] = '';
    //                  $trArr['hog_email'] = '';
    //                  $trArr['hog_designation'] = '';
    //                  $trArr['hog_mobile'] = '';
    //                  $trArr['hog_ip'] = '';
    //                  }*/


    //         $trainingArr[$cnt] = (object) $trArr;
    //         $cnt++;
    //     }
    //     $approved = collect($trainingArr);
    //     $has_view = true;
    //     $has_edit = true;
    //     $has_delete = true;
    //     $has_publish = true;
    //     $has_unpublish = true;

    //     return DataTables::of($approved)
    //         ->addIndexColumn()
    //         ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
    //             $view = "";
    //             $edit = "";
    //             $delete = "";
    //             if ($request->show_deleted == 1) {
    //                 return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
    //             }

    //             return $view;
    //         })
    //         ->addColumn('docs', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                
    //             $view='<a href="'.url('/storage/uploads/nominee/' .$q->crt_id.'/'.$q->documents).'">'.$q->documents.'</a>';
    
    //             return $view;
    //         })
    //         ->rawColumns(['actions','docs'])
    //         ->make();
    // }


    public function all_training_ajax_list(Request $request)
    {

        $id = base64_decode($request->input('applied_id'));

        $userid = Auth::user()->id;
        $login = $userid;

        $approved  = DB::table('tab_training_status')
            ->join('crttrainings as c', 'c.id', '=', 'tab_training_status.crt_id')
            ->join('users', 'users.id', '=', 'tab_training_status.user_id')
            ->join('digital_user_details as du', 'du.empcode', '=', 'users.emp_code')
            ->where('tab_training_status.crt_id', $id)
            ->where('tab_training_status.status', '=', 3)
            ->where('tab_training_status.reportingmanager_id', '=', $userid)
            ->select('tab_training_status.id', 'du.empcode', 'du.fullname', 'du.email', 'du.designation', 'du.state', 'du.place_of_posting')
            ->groupby('tab_training_status.user_id')
            ->orderBy('tab_training_status.id', 'desc')
            ->get();

        $trainingArr = array();
        $cnt = 0;
        foreach ($approved as $key => $value) {

            $trArr = array();
            $trArr['login'] = $login;
            $trArr['id'] = $value->id;
            $trArr['empcode'] = $value->empcode;
            $trArr['fullname'] = $value->fullname;
            $trArr['email'] = $value->email;
            $trArr['designation'] = $value->designation;
            $trArr['state'] = $value->state;
            $trArr['place_of_posting'] = $value->place_of_posting;

            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $approved = collect($trainingArr);

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($approved)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
                }
                if ($has_edit) {

                    $text = 'javascript: return confirm("Approve nomination of ' . $q->name . ' for Training ' . $q->crt->title . ' - ' . date('d-m-Y', strtotime($q->crt->start_date)) . '");';
                    $edit = "<a href='" . url('/user/approved?approvals=') . $q->id . ")'
                        class='btn btn-xs btn-success mb-1' onclick='" . $text . "'>Approve</a> &nbsp;";
                    $view .= $edit;
                    // $edit =  view('backend.datatable.action-approved')
                    //     ->with(['route' => route('admin.trainings.approved', ['approvals' => $q->id])])
                    //    ->render();
                    $view .= $edit . "&nbsp;";
                }
                if ($has_delete) {
                    $delete = view('backend.datatable.action-reject')
                        ->with(['route' => route('admin.trainings.reject', ['approvals' => $q->id])])
                        ->render();
                    $view .= $delete;
                }
                return $view;
            })
            ->rawColumns(['actions'])
            ->make();
    }
    public function rejected_training(Request $request)
    {
        $id = base64_decode($request->input('reject'));
        $userid = Auth::user()->id;
        $studentdetail  = Userdetail::where('user_id', $userid)->first();
        $reject  = DB::table('tab_training_status')
            ->join('users', 'users.id', '=', 'tab_training_status.user_id')
            ->join('crttrainings as c', 'c.id', '=', 'tab_training_status.crt_id')
            ->join('digital_user_details as du', 'du.empcode', '=', 'users.emp_code')
            ->where('tab_training_status.status', 2)
            ->where('tab_training_status.crt_id', $id)
            ->where('tab_training_status.reportingmanager_id', auth()->user()->id)
            ->select('tab_training_status.id', 'du.empcode', 'du.fullname', 'du.email', 'du.designation', 'du.state', 'du.place_of_posting', 'c.title', 'c.start_date', 'c.end_date')
            ->first();
        

        return view('backend.trainings.rejected_training', compact('reject'));
    }

    public function rejected_training_ajax(Crttraining $crt,Request $request)
    {
        // $id = base64_decode($request->input('reject_id'));

        // $crt = DB::table('crttrainings')->where('id', $id)->first();

        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $stateId = $location[0]->state_id;
            }
        }

        // if ($officeLocation == 0) {

        $rejected  = DB::table('tab_training_status')
            ->join('users', 'users.id', '=', 'tab_training_status.user_id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('crttrainings', 'crttrainings.id', '=', 'tab_training_status.crt_id')
            ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
            ->where('tab_training_status.status', '=', 2)     
            ->where('users.active',1)        
            ->where('tab_training_status.crt_id', $crt->id)
            ->select('users.id as uid', 'locations.state_id','locations.office_name', 'digital_user_details.superannuation_date', 'tab_training_status.id', 'tab_training_status.action_on', 'digital_user_details.emp_title', 'digital_user_details.empcode', 'digital_user_details.fullname', 'digital_user_details.place_of_posting', 'digital_user_details.email', 'digital_user_details.designation', 'digital_user_details.state', 'digital_user_details.place_of_posting', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
            ->groupby('tab_training_status.user_id');
           
            if ($officeLocation == 0) {
                $rejected->where('tab_training_status.role_id', '=', 2);
            }else{
                $rejected->where('locations.state_id', '=', $stateId)->where('tab_training_status.role_id', '=', 3);
            }

            $rejected = $rejected->orderBy('users.emp_code', 'asc')->get();

        // } else {

        //     $rejected  = DB::table('tab_training_status')
        //     ->join('users', 'users.id', '=', 'tab_training_status.user_id')
        //     ->join('user_details', 'users.id', '=', 'user_details.user_id')
        //     ->join('locations', 'user_details.office_id', '=', 'locations.id')
        //     ->join('crttrainings as c', 'c.id', '=', 'tab_training_status.crt_id')
        //     ->join('digital_user_details as du', 'du.empcode', '=', 'users.emp_code')
        //     ->where('tab_training_status.status', '=', 2)
        //     ->where('tab_training_status.role_id', '=', 3)
        //     ->where('tab_training_status.crt_id', $crt->id)
        //     ->where('locations.state_id', '=', $stateId)
        //     ->select('users.id as uid', 'locations.state_id','locations.office_name', 'du.superannuation_date', 'tab_training_status.id', 'tab_training_status.action_on', 'du.emp_title', 'du.empcode', 'du.fullname', 'du.place_of_posting', 'du.email', 'du.designation', 'du.state', 'du.place_of_posting', 'c.title', 'c.start_date', 'c.end_date')
        //     ->groupby('tab_training_status.user_id')
        //     ->orderBy('users.emp_code', 'asc')
        //     ->get();


        // }


        $trainingArr = array();
        $cnt = 0;
        foreach ($rejected as $key => $value) {
            $trArr = array();
            $stateId = $value->state_id;
            if (is_numeric($stateId)) {
                $statename = DB::table('states')->where('id', $stateId)->value('state');
            } else {

                $statename = $stateId;
            }
            if($stateId =='44'){
                $trArr['place_of_posting'] = $value->place_of_posting ;       
            }else{
                $trArr['place_of_posting'] = $value->place_of_posting;
            }
            $trArr['id'] = $value->id;
            $trArr['empcode'] = $value->empcode;
            $trArr['fullname'] = $value->emp_title . ' ' . $value->fullname;
            //$trArr['email'] = $value->email;
            $trArr['designation'] = $value->designation;
            $trArr['superannuation'] = date("d-m-Y", strtotime($value->superannuation_date));
            $trArr['category_id'] = $crt->category_id;
            $trArr['crtid'] = $crt->id;
            $trArr['state'] = $statename;
            //$trArr['place_of_posting'] = $value->place_of_posting . ' ' . $statename;
            //$trArr['recieved_date'] = date('d-m-Y H:i:s', strtotime($value->action_on));
            $trArr['uid'] = $value->uid;

            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $rejected = collect($trainingArr);

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($rejected)
            ->addIndexColumn()
            ->addColumn('crt_checkbox', function ($q) use ($has_delete, $request) {

                $view = "";
                $view = "<input type='checkbox' data_id3='1'  id='check_box'  name='crtid[]' class='checkbox not-exported' onclick='javascript: checkdatamainwait(this);' data_id2='" . $q->id . "' value='" . $q->id . "'/>";
                return $view;
            })
            ->addColumn('emp_name_actions', function ($q) use ($has_delete, $request) {
                $duplicateid = DB::table('multiple_training')->select('crt_id')->where('duplicate_id',$q->crtid)->first();
               
                if($duplicateid !=''){

            $allduplicateid = DB::table('multiple_training')->where('crt_id',$duplicateid->crt_id)->pluck('duplicate_id')->toArray();
             
             array_push($allduplicateid,$duplicateid->crt_id);     
            

                $sametrainingnomination = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.end_date')
                    ->where('tab_training_status.status', '=', '3')
                    ->where('user_id', '=', $q->uid)
                    ->whereIn('crt_id',$allduplicateid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())->count();
                
                $sametrainingapproved = DB::table('tab_training_status')
                ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                ->select('crttrainings.end_date')
                ->where('tab_training_status.status', '=', '1')
                ->where('user_id', '=', $q->uid)
                ->whereIn('crt_id',$allduplicateid)
                ->count();
                    
            }else{
                    $sametrainingnomination = '';
                    $sametrainingapproved = '';
                }
                $view = "";
                if(!empty($sametrainingnomination) && !empty($sametrainingapproved)){
                    $view = '<span style="color:red">'.$q->fullname.'</span>';
                }else{
                    $view = $q->fullname;
                }
                
                return $view;

            })
            ->addColumn('traininguser', function ($q) use ($has_delete, $request) {
                $view = "";
                //$view .= $q->fullname;
               
                $trainingnomination = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '3')->get();
                $usertrainingnomination = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingnomination, 'type' => 'Applied for Nomination:-'])
                    ->render();

                $trainingshortlisted = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '4')->get();
                $usertrainingshortlisted = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingshortlisted, 'type' => 'Shortlisted:-'])
                    ->render();
              
                $trainingwaitlisted = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '2')->get();
                $usertrainingwaitlisted = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingwaitlisted, 'type' => 'Waitlisted:-'])
                    ->render();
                $trainingwithdraw = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '5')->get();
                $usertrainingwithdraw = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingwithdraw, 'type' => 'Withdraw:-'])
                    ->render();

                    $traininguser_id = DB::table('attendances_history')
                    ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                    ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                    ->where('attendances_history.user_id', '=', $q->uid)
                    ->groupBy('attendances.training_id')
                    ->pluck('crttrainings.id')
                    ->toArray();

                    $trainingapproved = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                   ->whereNotIn('tab_training_status.crt_id', $traininguser_id)
                   ->whereDate('crttrainings.end_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '1')
                    ->orderBy('crttrainings.start_date','desc')
                    ->get();

                $usertrainingapproved = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingapproved, 'type' => 'Approved:-'])
                    ->render();  

                $view = $usertrainingnomination . '' . $usertrainingshortlisted . '' . $usertrainingapproved . '' . $usertrainingwaitlisted . '' . $usertrainingwithdraw;

                return $view;
            })
            ->addColumn('trainingprerionsattended', function ($q) use ($has_delete, $request) {
                $traininguser = DB::table('attendances_history')
                ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                ->where('attendances_history.user_id', '=', $q->uid)
                ->where('attendances_history.present', '=', '1')
                ->groupBy('attendances.training_id')
                ->orderBy('crttrainings.start_date','desc')
                ->get();
                $traininguser_id = DB::table('attendances_history')
                ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                ->where('attendances_history.user_id', '=', $q->uid)
                ->where('attendances_history.present', '=', '1')
                ->groupBy('attendances.training_id')
                ->pluck('crttrainings.id')
                ->toArray();
               

                $user_training_name = view('backend.datatable.user_training_name_attended')
                ->with(['traininguser' => $traininguser, 'type' => 'Attended:-'])
                ->render();   

                $trainingapproved = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                   ->whereNotIn('tab_training_status.crt_id', $traininguser_id)
                   ->whereDate('crttrainings.start_date','<=', Carbon::now())
                    ->where('tab_training_status.status', '=', '1')
                    ->orderBy('crttrainings.start_date','desc')
                    ->get();

                $usertrainingapproved = view('backend.datatable.user_training_name_attended')
                    ->with(['traininguser' => $trainingapproved, 'type' => 'Approved:-'])
                    ->render();  

                $view = $user_training_name.''.$usertrainingapproved;
               
                return $view;
            })
            ->addColumn('traininglastsixmonth', function ($q) use ($has_delete, $request) {
                $trainingcategories = DB::table('attendances_history')
                    ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                    ->where('attendances_history.present', '=', '1')
                    ->where('attendances_history.user_id', '=', $q->uid)
                    ->whereDate('attendence_date', '>=', Carbon::now()->subMonths(6))
                    ->groupBy('attendances.training_id')
                    ->count();                      
                   if($trainingcategories == '0'){
                    $view = 'No';
                   }else{
                    $view = '<strong style="color: black;">Yes</strong>';
                   }
                return $view;
            })
       
            ->rawColumns(['trainingprerionsattended','traininglastsixmonth','traininguser', 'trainingcategories', 'actions', 'crt_checkbox', 'emp_name_actions'])
            ->make();
    }

    public function withdraw_training_ajax(Request $request)
    {
        $id = base64_decode($request->input('withdraw_id'));

        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $stateId = $location[0]->state_id;
            }
        }
       
        $rejected  = DB::table('tab_training_status')
        ->join('users', 'users.id', '=', 'tab_training_status.user_id')
        ->join('user_details', 'users.id', '=', 'user_details.user_id')
        ->join('locations', 'user_details.office_id', '=', 'locations.id')
        ->join('crttrainings as c', 'c.id', '=', 'tab_training_status.crt_id')
        ->join('digital_user_details as du', 'du.empcode', '=', 'users.emp_code')
        ->join('training_withdraw_type as twt', 'twt.id', '=', 'tab_training_status.withdraw_status')
        ->join('training_withdraw_reason as twr', 'twr.id', '=', 'tab_training_status.withdraw_reason')
        ->join('training_withdraw_mode as twm', 'twm.id', '=', 'tab_training_status.withdraw_mode')
        ->where('tab_training_status.status', '=', 5)
        ->where('users.active',1)
        ->where('tab_training_status.crt_id', $id)        
        ->select('twt.name as twtname','twr.name as twrname','twm.name as twmname','users.id as uid', 'locations.state_id','locations.office_name', 'users.superannuation_date', 'tab_training_status.id','tab_training_status.withdraw_date', 'tab_training_status.action_on', 'du.emp_title', 'du.empcode', 'du.fullname', 'du.place_of_posting', 'du.email', 'du.designation', 'du.state', 'du.place_of_posting', 'c.title', 'c.start_date', 'c.end_date')
        ->groupby('tab_training_status.user_id');
        

        if ($officeLocation == 0) {
            $rejected->where('tab_training_status.role_id', '=', 2);
        }else{
            $rejected->where('locations.state_id', '=', $stateId)->where('tab_training_status.role_id', '=', 3);
        }
        $rejected = $rejected->orderBy('users.emp_code', 'asc')->get();
        $trainingArr = array();
        $cnt = 0;
        foreach ($rejected as $key => $value) {
            $trArr = array();

            $stateId = $value->state_id;
            if (is_numeric($stateId)) {
                $statename = DB::table('states')->where('id', $stateId)->value('state');
            } else {

                $statename = $stateId;
            }
            if($stateId =='44'){
                $trArr['place_of_posting'] = $value->place_of_posting;       
            }else{
                $trArr['place_of_posting'] = $value->place_of_posting;
            }
            $trArr['id'] = $value->id;
            $trArr['empcode'] = $value->empcode;
            $trArr['fullname'] = $value->emp_title . ' ' . $value->fullname;;
            $trArr['email'] = $value->email;
            $trArr['designation'] = $value->designation;
            $trArr['superannuation'] = date("d-m-Y", strtotime($value->superannuation_date));
            $trArr['state'] = $statename;
            $trArr['withdraw_status'] = $value->twtname .' | '.$value->twmname.' | '.Carbon::parse($value->withdraw_date)->format('d-m-Y');
            $trArr['withdraw_reason'] = $value->twrname;

            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $rejected = collect($trainingArr);

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($rejected)
            ->addIndexColumn()
            ->rawColumns(['actions'])
            ->make();
    }

    // public function rejected_training_ajax(Request $request)
    // {
    //     $id = base64_decode($request->input('reject_id'));

    //     $userid = Auth::user()->id;
    //     $studentdetail  = Userdetail::where('user_id', $userid)->first();
    //     $departmentid =  $studentdetail->department_id;

    //     $approved  = DB::table('tab_training_status')
    //         //->leftjoin('tab_training_status_history','tab_training_status.id','=','tab_training_status_history.tab_status_id')
    //         ->join('users', 'users.id', '=', 'tab_training_status.user_id')
    //         ->join('crttrainings as c', 'c.id', '=', 'tab_training_status.crt_id')
    //         ->join('digital_user_details as du', 'du.empcode', '=', 'users.emp_code')
    //         ->where('tab_training_status.status', '=', 2)
    //         ->where('tab_training_status.crt_id', $id)
    //         ->where('tab_training_status.reportingmanager_id', auth()->user()->id)

    //         ->select('tab_training_status.id', 'tab_training_status.action_on', 'du.empcode', 'du.fullname', 'du.email', 'du.designation', 'du.state', 'du.place_of_posting', 'c.title', 'c.start_date', 'c.end_date')
    //         ->groupby('tab_training_status.user_id')
    //         ->orderBy('du.state', 'asc')
    //         ->get();
    //     // dd($approved);
    //     $trainingArr = array();
    //     $cnt = 0;
    //     foreach ($approved as $key => $value) {
    //         $trArr = array();
    //         $trArr['id'] = $value->id;
    //         $trArr['empcode'] = $value->empcode;
    //         $trArr['fullname'] = $value->fullname;
    //         $trArr['email'] = $value->email;
    //         $trArr['designation'] = $value->designation;
    //         $trArr['superannuation']=date("d-m-Y", strtotime($value->superannuation_date));

    //         $trArr['state'] = $value->state;
    //         $trArr['place_of_posting'] = $value->place_of_posting;
    //         $trArr['recieved_date'] = date('d-m-Y H:i:s', strtotime($value->action_on));


    //         $trainingArr[$cnt] = (object) $trArr;
    //         $cnt++;
    //     }
    //     $approved = collect($trainingArr);

    //     $has_view = true;
    //     $has_edit = true;
    //     $has_delete = true;
    //     $has_publish = true;
    //     $has_unpublish = true;

    //     return DataTables::of($approved)
    //         ->addIndexColumn()
    //         ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
    //             $view = "";
    //             $edit = "";
    //             $delete = "";
    //             if ($request->show_deleted == 1) {
    //                 return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
    //             }

    //             return $view;
    //         })
    //         ->rawColumns(['actions'])
    //         ->make();
    // }

//    public function nominate(Request $request)
//     {   
//         $request->validate([
//                             'experience' => 'sometimes|string|max:250|min:50'
//                             ]);
//         isset($request->experience) ? $experience_text = $request->experience : $experience_text = NULL;
//        // dd($request,$experience_text);

//         $id = $request->input('trainings');

    

//         $userid = Auth::user()->id;
//         $user_email = Auth::user()->email;
//         $empcode = Auth::user()->emp_code;
//         $f_name = Auth::user()->first_name;
//         $l_name = Auth::user()->last_name;
//         $full_name = $f_name . " " . $l_name;

        
//         $crtmail = DB::table('crttrainings')
//             ->where('id', $id)
//             ->select('crttrainings.workex_text','crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.last_approval', 'crttrainings.mode_of_training', 'crttrainings.created_by', 'crttrainings.training_for')
//             ->first();

//         $crtmail->workex_text == 1 ? $experience_text = $experience_text : $experience_text = NULL;

//         if ($crtmail->mode_of_training == "1") {
//             $mode = "Online";
//         } else {
//             $mode = "Classroom";
//         }

//         $trainingfor = $crtmail;
//         $usertrack =  DB::table('users')->join('user_tracks', 'users.id', '=', 'user_tracks.user_id')->select('track_id')->first();

//         $usertrack_city_name = DB::table('users')->where('id', auth()->user()->id)->select('city')->first();

//         // $usertrack_city_admin = DB::table('users')->where('city', $usertrack_city_name->city)->where('is_admin', 1)->where('active', 1)->select('id','email')->first();
//         $officeLocation = 1;
//         if (isset(auth()->user()->id)) {
//             $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
//             if (count($user) > 0) {
//                 $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
//                 $officeLocation = $location[0]->parent_office_id;
//                 $stateId = $location[0]->state_id;
//             }
//         }

//         $usertrack_det = DB::table('user_tracks')->where('state_id', $stateId)->select('user_id')->first();
//         $usertrack_city_admin = DB::table('users')->where('id', $usertrack_det->user_id)->where('is_admin', 1)->where('active', 1)->select('id', 'email')->first();

//         if ($trainingfor->training_for == "State") {
//             $statecount = DB::table('user_details')->join('locations', 'locations.id', '=', 'user_details.office_id')
//                 ->where('locations.parent_office_id', '!=', 0)
//                 ->select('user_details.user_id')
//                 ->where('user_details.user_id', $userid)->groupby('user_details.user_id')->count();

//             if ($statecount > 0) { //is state
//                 $siocount =  DB::table('users')
//                     ->join('user_details', 'users.id', '=', 'user_details.user_id')
//                     ->where('user_details.hog_id', $empcode)->where('user_details.hod_id', $empcode)->groupby('user_details.user_id')->count();

//                 if ($siocount > 0) { //is sio

//                     $crtstate = DB::table('crttrainings')
//                         ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
//                         ->select('crt_nomination_office.office_id')
//                         ->where('crttrainings.id', $id)->first();

//                     $user_s = $usertrack_city_admin; /*DB::table('users')->join('user_details','users.id','=','user_details.user_id')
//                                 ->join('locations','locations.id','=','user_details.office_id')
//                                 ->join('user_tracks','user_tracks.user_id','=','user_details.user_id')
//                                 ->join('crttrainings','user_tracks.track_id','=','crttrainings.track_id')
//                                 ->where('locations.parent_office_id', '!=',0)->where('users.active', '1')
//                                 ->where('users.is_admin', '1')->where('user_tracks.track_id', $usertrack->track_id)
//                                 ->where('locations.id', $crtstate->office_id)->select('users.id')
//                                 ->limit('1')->groupby('user_details.user_id')->first();*/
                

//                     $crtcreated = $user_s->id;
//                     //dd($user_s);

//                    // dd($crtcreated);
                    
//                     $state_admin_email = $user_s->email;
//                     $newadmintype = 3;


//                     DB::table('tab_training_status')->insert(
//                         ['crt_id' => $id, 'user_id' => $userid, 'status' => '3', 'reportingmanager_id' => $user_s->id, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text ]
//                     );


//                     $curr_date = date('d-m-Y');

//                     $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination(s) in training program submitted by " . $full_name . " on " . $curr_date . ".</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";

//                     $data = array(
//                         'name' => $full_name,
//                         'state_admin_email' => $user_s->id,
//                         'user_email' => $user_email,
//                         'content' => $m
//                     );

//                      Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
//                         $message->to($data['state_admin_email'])->subject('Status of request for nomination in training program');
//                         $message->cc($data['user_email']);
//                         $message->from("vidya.kosh@nic.in");
//                     }); 

//                     return redirect()->back()->with('success', 'Success');   // 27-10-2022 solve category issue error
//                 } else {

//                     $reportingmanagerid1 = DB::table('users')
//                         ->join('user_details', 'users.id', '=', 'user_details.user_id')
//                         ->select('user_details.reportingmanager_id','user_details.hod_id')
//                         ->where('users.id', $userid)
//                         ->groupby('user_details.user_id')
//                         ->first();

//                     $reportingid1 = $reportingmanagerid1->reportingmanager_id;
//                     $reportinghod1 = $reportingmanagerid1->hod_id;

//                     $reportingmanagerid = DB::table('users')
//                         ->where('users.emp_code', $reportingid1)
//                         ->first();
//                         $reportinghodid = DB::table('users')
//                         ->where('users.emp_code', $reportinghod1)
//                         ->first();
        
                      
//                         $newadmintype = 4;
        
//                         if (empty($reportingmanagerid) && empty($reportinghodid) ) {
//                             return Redirect::back()->withErrors(['msg' => 'Your Reporting officer and HOD  Not Found']);
        
//                         }

//                     if (!empty($reportingmanagerid)) {
//                         $reportingid = $reportingmanagerid->id;
//                         $reporting_email = $reportingmanagerid->email;
//                         $status = 3;
//                         DB::table('tab_training_status')->insert(
//                             ['crt_id' => $id, 'user_id' => $userid, 'status' => $status, 'reportingmanager_id' => $reportingid, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                         );
    
//                         $curr_date = date('d-m-Y');
    
//                         $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination(s) in training program submitted by " . $full_name . " on " . $curr_date . ".</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";
    
    
    
//                         $data = array(
//                             'name' => $full_name,
//                             'reporting_email' => $reporting_email,
//                             'user_email' => $user_email,
//                             'content' => $m
//                         );
    
//                         Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
//                             $message->to($data['reporting_email'])->subject('Status of request for nomination in training program');
//                             $message->cc($data['user_email']);
//                             $message->from("vidya.kosh@nic.in");
//                         });
//                     }
                    
//                   else   if (!empty($reportinghodid)) {

//                         $reportingid = $reportinghodid->id;
//                         $reporting_email = $reportinghodid->email;

//                         $status = 3;
//                         DB::table('tab_training_status')->insert(
//                             ['crt_id' => $id, 'user_id' => $userid, 'status' => $status, 'reportingmanager_id' => $reportingid, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                         );

//                         $curr_date = date('d-m-Y');

//                         $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination(s) in training program submitted by " . $full_name . " on " . $curr_date . ".</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";



//                         $data = array(
//                             'name' => $full_name,
//                             'reporting_email' => $reporting_email,
//                             'user_email' => $user_email,
//                             'content' => $m
//                         );

//                         Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
//                             $message->to($data['reporting_email'])->subject('Status of request for nomination in training program');
//                             $message->cc($data['user_email']);
//                             $message->from("vidya.kosh@nic.in");
//                         });
//                     } else {


//                         $status = 3;
//                         DB::table('tab_training_status')->insert(
//                             ['crt_id' => $id, 'user_id' => $userid, 'status' => $status, 'reportingmanager_id' => $userid, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                         );
//                         $curr_date = date('d-m-Y');
//                     }
//                 }
//             } else {
//             }
//         } elseif ($trainingfor->training_for == "PAN India") {

//             $headquarter = DB::table('user_details')->join('locations', 'locations.id', '=', 'user_details.office_id')
//                 ->where('locations.parent_office_id', '0')
//                 ->select('user_details.user_id')
//                 ->where('user_details.user_id', $userid)->groupby('user_details.user_id')->count();
//             if ($headquarter > 0) {

//                 $hogcount = DB::table('users')
//                     ->join('user_details', 'users.id', '=', 'user_details.user_id')
//                     ->where('user_details.hog_id', $empcode)
//                     ->where('user_details.hod_id', $empcode)
//                     ->where('user_details.user_id', $userid)
//                     ->groupby('user_details.user_id')->count();

//                 if ($hogcount > 0) {

//                     $user_s = DB::table('users')
//                         ->join('user_details', 'users.id', '=', 'user_details.user_id')
//                         ->join('locations', 'locations.id', '=', 'user_details.office_id')
//                         ->join('user_tracks', 'user_tracks.user_id', '=', 'user_details.user_id')
//                         ->join('crttrainings', 'user_tracks.track_id', '=', 'crttrainings.track_id')
//                         ->where('locations.parent_office_id', '0')
//                         ->where('user_details.default_profile', '1')
//                         ->where('users.is_admin', '1')
//                         ->where('users.id', $crtmail->created_by)
//                         //->where('user_tracks.track_id', $usertrack->track_id)
//                         ->select('user_details.user_id', 'users.email')
//                         ->limit('1')->groupby('user_details.user_id')->first();

//                     $crtcreated = $user_s->user_id;
//                     $hq_email = $user_s->email;
//                     $newadmintype = 2;

//                     DB::table('tab_training_status')->insert(
//                         ['crt_id' => $id, 'user_id' => $userid, 'status' => '3', 'reportingmanager_id' => $crtcreated, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                     );



//                     $curr_date = date('d-m-Y');

//                     $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination(s) in training program submitted by " . $full_name . " on " . $curr_date . ".</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";



//                     $data = array(
//                         'name' => $full_name,
//                         'hq_email' => $hq_email,
//                         'user_email' => $user_email,
//                         'content' => $m
//                     );

//                     Mail::send('backend.email.feedbackemail', $data, function($message) use ($data)
//                     {
//                         $message->to($data['hq_email'])->subject( 'Status of request for nomination in training program' );
//                         $message->cc($data['user_email']);
//                         $message->from("vidya.kosh@nic.in");
//                     });

//                 } else {

//                     $reportingmanagerid1 = DB::table('users')
//                         ->join('user_details', 'users.id', '=', 'user_details.user_id')
//                         ->select('user_details.reportingmanager_id','user_details.hod_id')
//                         ->where('users.id', $userid)
//                         ->groupby('user_details.user_id')
//                         ->first();
//                     $reportingid1 = $reportingmanagerid1->reportingmanager_id;

//                     $hodid1 = $reportingmanagerid1->hod_id;


//                     $reportingmanagerid = DB::table('users')
//                         ->where('users.emp_code', $reportingid1)
//                         ->first();
//                         $rep_hodid = DB::table('users')
//                         ->where('users.emp_code', $hodid1)
//                         ->first();
        
        
                      
//                         if (empty($reportingmanagerid) && empty($rep_hodid) ) { 
//                             return Redirect::back()->withErrors(['msg' => 'Your Reporting officer and HOD  Not Found']);
                               
//                         }
        
//                          if (!empty($reportingmanagerid)) {
//                             $reportingid = $reportingmanagerid->id;
//                     $reporting_email = $reportingmanagerid->email;
//                    // if ($reportingid != "") {

//                         $newadmintype = 4;
//                         $status = 3;
//                         DB::table('tab_training_status')->insert(
//                             ['crt_id' => $id, 'user_id' => $userid, 'status' => $status, 'reportingmanager_id' => $reportingid, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                         );


//                         $curr_date = date('d-m-Y');

//                         $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination(s) in training program submitted by " . $full_name . " on " . $curr_date . ".</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";



//                         $data = array(
//                             'name' => $full_name,
//                             'reporting_email' => $reporting_email,
//                             'user_email' => $user_email,
//                             'content' => $m
//                         );

//                         Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
//                             $message->to($data['reporting_email'])->subject('Status of request for nomination in training program');
//                             $message->cc($data['user_email']);
//                             $message->from("vidya.kosh@nic.in");
//                         });
//                     } 
                
                
//               else  if (!empty($rep_hodid)) { 
//                     $rep_hod_id = $rep_hodid->id;
//                     $rep_hod_email = $rep_hodid->email;
//                     dump('bbb');
//                     $newadmintype = 4;
//                     $status = 3;
//                     DB::table('tab_training_status')->insert(
//                         ['crt_id' => $id, 'user_id' => $userid, 'status' => $status, 'reportingmanager_id' => $rep_hod_id, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                     );


//                     $curr_date = date('d-m-Y');

//                     $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination(s) in training program submitted by " . $full_name . " on " . $curr_date . ".</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";




//                     $data = array(
//                         'name' => $full_name,
//                         'reporting_email' => $rep_hod_email,
//                         'user_email' => $user_email,
//                         'content' => $m
//                     );

//                     // Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
//                     //     $message->to($data['reporting_email'])->subject('Status of request for nomination in training program');
//                     //     $message->cc($data['user_email']);
//                     //     $message->from("vidya.kosh@nic.in");
//                     // });
//                 }


//                  else {

//                         $newadmintype = 4;
//                         $status = 3;
//                         DB::table('tab_training_status')->insert(
//                             ['crt_id' => $id, 'user_id' => $userid, 'status' => $status, 'reportingmanager_id' => $userid, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                         );
//                     }
//                 }
//             } else {

//                 $statecount = DB::table('user_details')->join('locations', 'locations.id', '=', 'user_details.office_id')
//                     ->where('locations.parent_office_id', '!=', 0)
//                     ->select('user_details.user_id')
//                     ->where('user_details.user_id', $userid)->groupby('user_details.user_id')->count();

//                 if (auth()->user()->is_admin == 1) {
//                     /*  $headquarter = DB::table('users')
//                     ->join('user_details','users.id','=','user_details.user_id')
//                     ->join('locations','locations.id','=','user_details.office_id')
//                     ->where('locations.parent_office_id', '0')
//                     ->where('users.is_admin','1')
//                     ->select('users.id','users.email')
//                     ->groupby('user_details.user_id')
//                     ->first();
        
//                         $ids=$headquarter->id;
//                         $hq_email=$headquarter->email;*

//                         DB::table('tab_training_status')
//                             ->insert(['crt_id' => $id, 'user_id' => $userid, 'status' => 3, 'reportingmanager_id' => $ids]);
                        
//                         $curr_date = date('d-m-Y');

//                         $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination(s) in training program submitted by ".$full_name." on ".$curr_date.".</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : ".$crtmail->title."</p><p>Training Duration : ".date("d-m-Y", strtotime($crtmail->start_date))." - ".date("d-m-Y", strtotime($crtmail->end_date))."</p><p>Mode Of Training : ".$mode."</p><p>Last Date Of Nomination : ".date("d-m-Y", strtotime($crtmail->lastnominne))."</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";

                                    

//                         $data = array(
//                             'name' => $full_name,
//                             'hq_email'=>$hq_email, 
//                             'user_email'=>$user_email,
//                             'content' => $m
//                         );
//                             /*        
//                         Mail::send('backend.email.feedbackemail', $data, function($message) use ($data)
//                             {
//                                 $message->to($data['hq_email'])->subject( 'Status of request for nomination in training program' );
//                                 $message->cc($data['user_email']);
//                                 $message->from("vidya.kosh@nic.in");
//                             });
//                             */

//                     $reportingmanagerid1 = DB::table('users')
//                         ->join('user_details', 'users.id', '=', 'user_details.user_id')
//                         ->select('user_details.reportingmanager_id','user_details.hod_id')
//                         ->where('users.id', $userid)
//                         ->groupby('user_details.user_id')
//                         ->first();
//                     $reportingid1 = $reportingmanagerid1->reportingmanager_id;
//                     $rep_hod_id = $reportingmanagerid1->hod_id;


//                     $reportingmanagerid = DB::table('users')
//                         ->where('users.emp_code', $reportingid1)
//                         ->first();

//                         $reportinghodid = DB::table('users')
//                         ->where('users.emp_code', $rep_hod_id)
//                         ->first();
                        
                 
//                         if(empty($reportingmanagerid) && empty($reportinghodid)){
//                             //return back();
//                             return Redirect::back()->withErrors(['msg' => 'Your Reporting officer and HOD  Not Found']);
//                         }
    
//                     if (!empty($reportingmanagerid)) {
//                     $reportingid = $reportingmanagerid->id;
//                     $reporting_email = $reportingmanagerid->email;
//                     $newadmintype = 4;
//                     $status = 3;
//                     DB::table('tab_training_status')->insert(
//                         ['crt_id' => $id, 'user_id' => $userid, 'status' => $status, 'reportingmanager_id' => $reportingid, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                     );
//                     $curr_date = date('d-m-Y');

//                     $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination(s) in training program submitted by " . $full_name . " on " . $curr_date . ".</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";



//                     $data = array(
//                         'name' => $full_name,
//                         'reporting_email' => $reporting_email,
//                         'user_email' => $user_email,
//                         'content' => $m
//                     );

//                     // Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
//                     //     $message->to($data['reporting_email'])->subject('Status of request for nomination in training program');
//                     //     $message->cc($data['user_email']);
//                     //     $message->from("vidya.kosh@nic.in");
//                     // });
//                 } 
                
//             else    if (!empty($reportinghodid)) {
//                     $reportingid = $reportinghodid->id;
//                     $reporting_email = $reportinghodid->email;

//                         $newadmintype = 4;
//                         $status = 3;
//                         DB::table('tab_training_status')->insert(
//                             ['crt_id' => $id, 'user_id' => $userid, 'status' => $status, 'reportingmanager_id' => $reportingid, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                         );
//                         $curr_date = date('d-m-Y');

//                         $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination(s) in training program submitted by " . $full_name . " on " . $curr_date . ".</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";



//                         $data = array(
//                             'name' => $full_name,
//                             'reporting_email' => $reporting_email,
//                             'user_email' => $user_email,
//                             'content' => $m
//                         );

//                         Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
//                             $message->to($data['reporting_email'])->subject('Status of request for nomination in training program');
//                             $message->cc($data['user_email']);
//                             $message->from("vidya.kosh@nic.in");
//                         });
//                     } else {
//                         $newadmintype = 4;
//                         $status = 3;
//                         DB::table('tab_training_status')->insert(
//                             ['crt_id' => $id, 'user_id' => $userid, 'status' => $status, 'reportingmanager_id' => $userid, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                         );
//                     }
//                 } else {
//                     if ($statecount > 0) {

//                         $siocount =  DB::table('users')
//                             ->join('user_details', 'users.id', '=', 'user_details.user_id')
//                             ->where('user_details.hog_id', $empcode)
//                             ->where('user_details.hod_id', $empcode)
//                             ->where('user_details.user_id', $userid)
//                             ->groupby('user_details.user_id')->get();
//                         foreach ($siocount as $u) {
//                             $officeid = $u->office_id;
//                         }

//                         $siocount = count($siocount);
//                         if ($siocount > 0) {

//                             $crtstate = DB::table('crttrainings')
//                                 ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
//                                 ->select('crt_nomination_office.office_id')
//                                 ->where('crttrainings.id', $id)->first();

//                             $user_s = DB::table('users')->join('user_details', 'users.id', '=', 'user_details.user_id')
//                                 ->join('locations', 'locations.id', '=', 'user_details.office_id')
//                                 ->join('user_tracks', 'user_tracks.user_id', '=', 'user_details.user_id')
//                                 ->join('crttrainings', 'user_tracks.track_id', '=', 'crttrainings.track_id')
//                                 ->where('locations.parent_office_id', '!=', 0)->where('users.active', '1')
//                                 ->where('users.is_admin', '1') //->where('user_tracks.track_id', $usertrack->track_id)
//                                 ->select('users.id', 'users.email')->where('user_details.office_id', $officeid)
//                                 ->groupby('user_details.user_id')
//                                 ->first();

//                             $crtcreated = $user_s->id;
//                             $state_email = $user_s->email;
//                             $newadmintype = 3;
//                             DB::table('tab_training_status')->insert(
//                                 ['crt_id' => $id, 'user_id' => $userid, 'status' => '3', 'reportingmanager_id' => $crtcreated, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                             );



//                             $curr_date = date('d-m-Y');

//                             $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination(s) in training program submitted by " . $full_name . " on " . $curr_date . ".</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";



//                             $data = array(
//                                 'name' => $full_name,
//                                 'state_email' => $state_email,
//                                 'user_email' => $user_email,
//                                 'content' => $m
//                             );

//                             Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
//                                 $message->to($data['state_email'])->subject('Status of request for nomination in training program');
//                                 $message->cc($data['user_email']);
//                                 $message->from("vidya.kosh@nic.in");
//                             });
//                         } else {

//                             $reportingmanagerid1 = DB::table('users')
//                                 ->join('user_details', 'users.id', '=', 'user_details.user_id')
//                                  ->select('user_details.reportingmanager_id','user_details.hod_id')
//                                 ->where('users.id', $userid)
//                                 ->groupby('user_details.user_id')
//                                 ->first();
//                             $reportingid1 = $reportingmanagerid1->reportingmanager_id;
//                             $rep_hod_id1 = $reportingmanagerid1->hod_id;

//                             $reportingmanagerid = DB::table('users')
//                                 ->where('users.emp_code', $reportingid1)
//                                 ->first();
//                                 $reportinghodid = DB::table('users')
//                                 ->where('users.emp_code', $rep_hod_id1)
//                                 ->first();
                              
//                                 if (empty($reportingmanagerid) && empty($reportinghodid)) {
    
//                                     return Redirect::back()->withErrors(['msg' => 'Your Reporting officer and HOD  Not Found']);
//                                 }
    
    
    
//                             if (!empty($reportingmanagerid)) {
//                                 $reportingid = $reportingmanagerid->id;
//                                 $reporting_email = $reportingmanagerid->email;                                                       
//                                 $newadmintype = 4;
//                                 $status = 3;
//                                 DB::table('tab_training_status')->insert(
//                                     ['crt_id' => $id, 'user_id' => $userid, 'status' => $status, 'reportingmanager_id' => $reportingid, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                                 );

//                                 $curr_date = date('d-m-Y');

//                                 $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination(s) in training program submitted by " . $full_name . " on " . $curr_date . ".</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";



//                                 $data = array(
//                                     'name' => $full_name,
//                                     'reporting_email' => $reporting_email,
//                                     'user_email' => $user_email,
//                                     'content' => $m
//                                 );

//                                 Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
//                                     $message->to($data['reporting_email'])->subject('Status of request for nomination in training program');
//                                     $message->cc($data['user_email']);
//                                     $message->from("vidya.kosh@nic.in");
//                                 });
//                             } 
                        
//                             else  if (!empty($reportinghodid)) {
//                                   $reportingid = $reportinghodid->id;
//                                   $reporting_email = $reportinghodid->email;
//                                   $newadmintype = 4;
//                                   $status = 3;
//                                   DB::table('tab_training_status')->insert(
//                                       ['crt_id' => $id, 'user_id' => $userid, 'status' => $status, 'reportingmanager_id' => $reportingid, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                                   );
      
//                                   $curr_date = date('d-m-Y');
      
//                                   $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination(s) in training program submitted by " . $full_name . " on " . $curr_date . ".</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";
      
      
      
//                                   $data = array(
//                                       'name' => $full_name,
//                                       'reporting_email' => $reporting_email,
//                                       'user_email' => $user_email,
//                                       'content' => $m
//                                   );
      
//                                   // Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
//                                   //     $message->to($data['reporting_email'])->subject('Status of request for nomination in training program');
//                                   //     $message->cc($data['user_email']);
//                                   //     $message->from("vidya.kosh@nic.in");
//                                   // });
//                               } 
                              


//                               else {
//                                 $newadmintype = 4;
//                                 $status = 3;
//                                 DB::table('tab_training_status')->insert(
//                                     ['crt_id' => $id, 'user_id' => $userid, 'status' => $status, 'reportingmanager_id' => $userid, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                                 );
//                             }
//                         }
//                     } else {
//                     }
//                 }
//             }
//         } else {
//             $hogcount = DB::table('users')
//                 ->join('user_details', 'users.id', '=', 'user_details.user_id')
//                 ->where('user_details.hog_id', $empcode)->where('user_details.hod_id', $empcode)->groupby('user_details.user_id')->count();
//             if ($hogcount > 0) {
//                 $user_s = DB::table('user_details')->join('locations', 'locations.id', '=', 'user_details.office_id')
//                     ->join('user_tracks', 'user_tracks.user_id', '=', 'user_details.user_id')
//                     ->join('crttrainings', 'user_tracks.track_id', '=', 'crttrainings.track_id')
//                     ->where('locations.parent_office_id', '0')
//                     ->where('user_details.default_profile', '1')->where('user_tracks.track_id', $usertrack->track_id)
//                     ->where('user_details.user_id', $crtmail->created_by)
//                     ->select('user_details.user_id')
//                     ->limit('1')->groupby('user_details.user_id')->first();

//                 $crtcreated = $user_s->user_id;

//                 $newadmintype = 2;
//                 DB::table('tab_training_status')->insert(
//                     ['crt_id' => $id, 'user_id' => $userid, 'status' => '3', 'reportingmanager_id' => $crtcreated, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                 );
//             } else {
//                 $reportingmanagerid1 = DB::table('users')
//                     ->join('user_details', 'users.id', '=', 'user_details.user_id')
//                     ->select('user_details.reportingmanager_id','user_details.hod_id')
//                     ->where('users.id', $userid)
//                     ->groupby('user_details.user_id')
//                     ->first();
//                 $reportingid1 = $reportingmanagerid1->reportingmanager_id;
//                 $reportinghod_id1 = $reportingmanagerid1->hod_id;
          
//                 $reportingmanagerid = DB::table('users')
//                     ->where('users.emp_code', $reportingid1)
//                     ->first();
//                 $reportinghod_id = DB::table('users')
//                     ->where('users.emp_code', $reportinghod_id1)
//                     ->first();
                   
//                     if(empty($reportingmanagerid) && empty($reportinghod_id)){
//                         return Redirect::back()->withErrors(['msg' => 'Your Reporting officer and HOD  Not Found']);
//                        }
    
//                 if (!empty($reportingmanagerid)) {
//                     $reportingid = $reportingmanagerid->id;
//                     $newadmintype = 4;
//                     $status = 3;
//                     DB::table('tab_training_status')->insert(
//                         ['crt_id' => $id, 'user_id' => $userid, 'status' => $status, 'reportingmanager_id' => $reportingid, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                     );
//                 }
//               else  if (!empty($reportinghod_id)) {
//                     $reportingid = $reportinghod_id->id;
//                     $newadmintype = 4;
//                     $status = 3;
//                     DB::table('tab_training_status')->insert(
//                         ['crt_id' => $id, 'user_id' => $userid, 'status' => $status, 'reportingmanager_id' => $reportingid, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                     );
//                 } else {
//                     $newadmintype = 3;
//                     $status = 3;
//                     DB::table('tab_training_status')->insert(
//                         ['crt_id' => $id, 'user_id' => $userid, 'status' => $status, 'reportingmanager_id' => $userid, 'role_id' => $newadmintype, 'workex_text_content' => $experience_text]
//                     );
//                 }
//             }
//         }
//         return back();
//     }


public function nominate(Request $request)
    {   
        $request->validate([
            'experience' => 'sometimes|string|max:250|min:50'
            ]);
        isset($request->experience) ? $experience_text = $request->experience : $experience_text = NULL;
        $data = Carbon::now('Asia/Calcutta');
            $crt_id = $request->input('trainings');
            $training_for = DB::table('crttrainings')->join('coordinator','coordinator.crt_training_id','=','crttrainings.id')
                            ->select('crttrainings.id','crttrainings.training_for','crttrainings.training_for_id','coordinator.emp_code')
                            ->where('crttrainings.id',$crt_id)
                            ->where('internalexternal','0')
                            ->first();
            $userid = Auth::user()->id;
            // $empcode = Auth::user()->emp_code;
            $multipleuserid = DB::table('tab_training_status')->where('crt_id',$crt_id)->where('user_id',$userid)->first();
            if(isset($multipleuserid)){
            return back();
            exit();
            }
            
            if (isset($userid)) {
                $user = DB::table('user_details')->where('user_id', $userid)->select('office_id','reportingmanager_id')->get();
                if (count($user) > 0) {
                    $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                    // $officeLocation = $location[0]->parent_office_id;
                    $stateId = $location[0]->state_id;
                }
            }
            $reportingmanagerid = DB::table('users')->select('id','email')->where('active',1)->where('emp_code',$user[0]->reportingmanager_id)->first();
                
            // Reporting DG 
            $reportingmanager_dg = DB::table('users')->join('user_details','user_details.user_id','=','users.id')
                            ->select('emp_code')->where('users.active',1)->where('emp_code',$user[0]->reportingmanager_id)
                            ->where('user_details.designation_id',10)->first();

            $hqcoordinators = DB::table('users')->join('user_details','user_details.user_id','=','users.id')
                            ->select('users.id')->where('users.emp_code',$training_for->emp_code)
                            ->where('users.is_admin',1)->where('user_details.office_id',3)->first();
           
            if($training_for->training_for_id == '3'){
            // New trainings Create for State Admin
            if(isset($reportingmanager_dg->emp_code)){    
                $statecoordinator = DB::table('user_tracks')->select('user_id')->where('state_id',$stateId)->first();            
                $tabstatusid =  DB::table('tab_training_status')->insertGetId([
                    'crt_id' => $crt_id,
                    'user_id' => $userid,
                    'status' => '3',
                    'reportingmanager_id' => $statecoordinator->user_id,
                    'role_id' => '3',
                    'workex_text_content' => $experience_text,
                    'action_on' => $data,
                    'created_at' => $data,
                ]);
            }else{
                $countTab=Tabtrainingstatus::wherein('role_id',[3,4])->where('status',3)
                ->where('reportingmanager_id',$reportingmanagerid->id)
                ->whereHas('trainings', function($query) {
                    $query->where('lastnominne', '>', Carbon::now());
                })
                ->groupBy('reportingmanager_id')->count(); 
                DB::table('tab_training_status')->insertGetId([
                    'crt_id' => $crt_id,
                    'user_id' => $userid,
                    'status' => '3',
                    'reportingmanager_id' => $reportingmanagerid->id,
                    'role_id' => '4',
                    'workex_text_content' => $experience_text,
                    'action_on' => $data,
                    'created_at' => $data,
                ]); 
                     ///  send mail to reporting officer 
                if($countTab ==0){
                    $candidate_name= User::where('id',$userid)->select(DB::raw("CONCAT(users.first_name, ' ', users.last_name,'(',users.emp_code,')') AS user_name"))->first();
                    $content=view('backend.trainings.mail.nominationMail',['candidate_name'=>$candidate_name->user_name])->render();
                    $reportingmanagerEamilId=$reportingmanagerid->email;
                   // $cc=array('vidya.kosh@nic.in','uma.s@nic.in');
                   // $reportingmanagerEamilId=array('vidya.kosh@nic.in');
                    Mail::to($reportingmanagerEamilId)
                      //->cc($cc)
                     ->send(new MailReportingOfficer($content));
                 } 
            }
            }else{
                     // New trainings Create for PAN India and Head Quarter                                          
                    if(isset($reportingmanager_dg->emp_code)){       
                            //reporting officer is DG
                            $tabstatusid = DB::table('tab_training_status')->insertGetId([
                                'crt_id' => $crt_id,
                                'user_id' => $userid,
                                'status' => '3',
                                'reportingmanager_id' => $hqcoordinators->id,
                                'role_id' => '2',
                                'workex_text_content' => $experience_text,
                                'nominate_date' => $data,
                                'action_on' => $data,
                                'created_at' => $data,
                            ]);
                            $usertracks = DB::table('user_tracks')->select('user_id')->where('state_id',$stateId)->first();
                            if($stateId == '44' || $stateId == '1'){ 
                            }else{   
                            DB::table('tab_training_status_history')->insert(
                                ['tab_status_id' => $tabstatusid, 'user_id' => $userid, 'status' => '1','reportingmanager_id' => $usertracks->user_id, 'role_id' => '3','action_on' => $data,'created_at' => $data]
                            ); 
                            }

                        }else{
                             if($stateId == '44' || $stateId == '1'){
                                // Apply for Delhi and Hq State
                                if($reportingmanagerid !=''){
                                    $reportingmanagerEamilId =  $reportingmanagerid->email;
                                    $reportingmanagerid =  $reportingmanagerid->id;
                                    $roleid = 4;
                                }else{
                                    $reportingmanagerEamilId =  $reportingmanagerid->email;
                                    $reportingmanagerid =  $hqcoordinators->id;
                                    $roleid = 2;
                                }
                                $countTab=Tabtrainingstatus::wherein('role_id',[3,4])->where('status',3)
                                ->where('reportingmanager_id',$reportingmanagerid)
                                ->whereHas('trainings', function($query) {
                                    $query->where('lastnominne', '>', Carbon::now());
                                })
                                ->groupBy('reportingmanager_id')->count();
                                $tabstatusid = DB::table('tab_training_status')->insertGetId([
                                    'crt_id' => $crt_id,
                                    'user_id' => $userid,
                                    'status' => '3',
                                    'reportingmanager_id' => $reportingmanagerid,
                                    'role_id' => $roleid,
                                    'workex_text_content' => $experience_text,
                                    'action_on' => $data,
                                    'created_at' => $data,
                                    'nominate_date' => $data,
                                ]);     
                                 ///  send mail to reporting officer 
                                if($countTab ==0){
                                    $candidate_name= User::where('id',$userid)->select(DB::raw("CONCAT(users.first_name, ' ', users.last_name,'(',users.emp_code,')') AS user_name"))->first();
                                    $content=view('backend.trainings.mail.nominationMail',['candidate_name'=>$candidate_name->user_name])->render();
                                    // $cc=array('vidya.kosh@nic.in','uma.s@nic.in');
                                    //     $reportingmanagerEamilId=array('vidya.kosh@nic.in');
                                    Mail::to($reportingmanagerEamilId)
                                    //   ->cc($cc)
                                     ->send(new MailReportingOfficer($content));
                                 }                        
                             }else{  
                                if(isset($reportingmanagerid)){
                                    $usertracks_reportinid = DB::table('user_tracks')->select('user_id')->where('user_id',$reportingmanagerid->id)->first();
                                }else{
                                    $usertracks_reportinid = '';
                                }    

                                if($usertracks_reportinid !=''){            
                                    //  reporting officer is Training Coordinator              
                                    $tabstatusid = DB::table('tab_training_status')->insertGetId([
                                        'crt_id' => $crt_id,
                                        'user_id' => $userid,
                                        'status' => '3',
                                        'reportingmanager_id' => $reportingmanagerid->id,
                                        'role_id' => '3',
                                        'workex_text_content' => $experience_text,
                                        'action_on' => $data,
                                        'created_at' => $data,
                                        'nominate_date' => $data,
                                    ]); 
                                    
                                    DB::table('tab_training_status_history')->insert(
                                        ['tab_status_id' => $tabstatusid, 'user_id' => $userid, 'status' => '1', 'reportingmanager_id' => $reportingmanagerid->id, 'role_id' => '4','action_on' => $data,
                                    'created_at' => $data]
                                    ); 

                                }else{
                                    // Apply State user 
                                    $Statetrainingcoordinator = DB::table('user_tracks')->select('user_id')->where('state_id',$stateId)->first();
                                    if(isset($reportingmanagerid)){
                                        $reportingmanagerEamilId =  $reportingmanagerid->email;
                                        $reportingmanagerid =  $reportingmanagerid->id;
                                        $roleid = 4;
                                    }else{
                                        $reportingmanagerid =  $Statetrainingcoordinator->user_id;
                                        $roleid = 3;
                                    }


                                                    // count tab training status 
                    $countTab=Tabtrainingstatus::wherein('role_id',[3,4])->where('status',3)
                    ->where('reportingmanager_id',$reportingmanagerid)
                    ->whereHas('trainings', function($query) {
                        $query->where('lastnominne', '>', Carbon::now());
                    })
                    ->groupBy('reportingmanager_id')->count();
                                    DB::table('tab_training_status')->insertGetId([
                                        'crt_id' => $crt_id,
                                        'user_id' => $userid,
                                        'status' => '3',
                                        'reportingmanager_id' => $reportingmanagerid,
                                        'role_id' => $roleid,
                                        'workex_text_content' => $experience_text,
                                        'action_on' => $data,
                                        'created_at' => $data,
                                        'nominate_date' => $data,
                                    ]); 

                                        ///  send mail to reporting officer 
                                    if($countTab ==0){
                                        $candidate_name= User::where('id',$userid)->select(DB::raw("CONCAT(users.first_name, ' ', users.last_name,'(',users.emp_code,')') AS user_name"))->first();
                                        $content=view('backend.trainings.mail.nominationMail',['candidate_name'=>$candidate_name->user_name])->render();
                                        // $cc=array('vidya.kosh@nic.in','uma.s@nic.in');
                                        // $reportingmanagerEamilId=array('vidya.kosh@nic.in');
                                        Mail::to($reportingmanagerEamilId)
                                        //   ->cc($cc)
                                         ->send(new MailReportingOfficer($content));
                                     } 

                                }                            

                        }

                    }
                }
            return back();
       
    }

    public function request_approvel()
    {

        $userid = Auth::user()->id;
        $studentdetail  = Userdetail::where('user_id', $userid)->first();
        $departmentid =  $studentdetail->department_id;

    //     $approval   = DB::table('tab_training_status')
    //         ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
    //         ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
    //         ->join('users', 'tab_training_status.user_id', '=', 'users.id')
    //         ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
    //         ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
    //         ->join('locations', 'user_details.office_id', '=', 'locations.id')
    //         ->join('designations', 'user_details.designation_id', '=', 'designations.id')
    //         ->select('tab_training_status.id', 'users.emp_code', 'categories.name as trainingcategory', 'crttrainings.start_date', 'crttrainings.end_date', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS name"), 'tab_training_status.nominate_date as statusdate', 'tab_training_status.status as status', 'crttrainings.title as title', 'crttrainings.description as description', 'locations.parent_office_id', 'venues.address', 'crttrainings.training_for', 'crttrainings.id AS crtId', 'designations.designation as dname', 'crttrainings.mode_of_training')
    //         ->where('tab_training_status.status', '=', 3)
    //         ->where('tab_training_status.reportingmanager_id', '=', $userid)
    //         ->where('crttrainings.status', 1)

    //         ->groupby('user_details.user_id')
    //         ->get();

    //     //-------------------------completed Training start-------------------------------------------//
    //    // $userid = Auth::user()->id;

    //     $users = DB::table('users')
    //         ->join('user_details', 'user_details.user_id', '=', 'users.id')
    //         ->join('users as us1', 'user_details.reportingmanager_id', '=', 'us1.emp_code')
    //         ->join('designations', 'user_details.designation_id', '=', 'designations.id')
    //         ->join('emp_user_function', 'user_details.organisationaldept_role', '=', 'emp_user_function.empcode')
    //         ->join('department_role', 'emp_user_function.function_as', '=', 'department_role.role_name')
    //         ->join('locations', 'user_details.office_id', '=', 'locations.id')
    //         ->join('states', 'locations.state_id', '=', 'states.id')
    //         ->where('users.id', $userid)
    //         ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"), 'users.email', 'users.emp_code as empcode', 'us1.first_name as rmname', 'designations.designation as dname', 'department_role.role_name as rname', 'states.state as sname')
    //         ->first();

    //     $crtid = array();
        
    //     $attended_training  = DB::table("crttrainings")
    //         ->join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
    //         ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
    //         ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
    //         ->join('tab_training_status', 'tab_training_status.crt_id', '=', 'crttrainings.id')
    //         ->join('users', 'tab_training_status.user_id', '=', 'users.id')
    //         ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //         ->join('locations', 'user_details.office_id', '=', 'locations.id')
    //         ->join('users as us1', 'tab_training_status.reportingmanager_id', '=', 'us1.id')
    //         ->join('user_details as udttab', 'tab_training_status.user_id', '=', 'udttab.user_id')
    //         ->join('designations', 'udttab.designation_id', '=', 'designations.id')
    //         ->join('user_details as udt1', 'tab_training_status.reportingmanager_id', '=', 'udt1.user_id')
    //         ->join('emp_user_function', 'udt1.organisationaldept_role', '=', 'emp_user_function.empcode')
    //         ->join('department_role', 'emp_user_function.function_as', '=', 'department_role.role_name')
    //         ->where('crttrainings.department_id', $departmentid)
    //         //->whereDate('crttrainings.end_date', '<', Carbon::now())
    //         ->where('crttrainings.status', 1)
    //         ->where('tab_training_status.user_id', $userid)
    //         ->whereDate('crttrainings.start_date', '<', Carbon::now())
    //         ->select('crttrainings.id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.title', 'venues.address AS venue', 'crttrainings.end_date', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS employee_name"), 'users.emp_code as empcode', 'crttrainings.start_date', 'crttrainings.end_date', 'tab_training_status.action_on as acton', 'us1.first_name as fname', 'designations.designation as dname', 'department_role.role_name as rname', 'tracks.name as tname', 'crttrainings.mode_of_training')
    //         ->groupby('user_details.user_id')->groupby('udttab.user_id')->groupby('udt1.user_id')
    //         ->get();

    //     $trainingArr = array();
    //     $cnt = 0;
    //     foreach ($attended_training as $key => $value) {
    //         $trArr = array();
    //         $trArr['id'] = $value->id;
    //         $trArr['title'] = $value->title;
    //         $trArr['venue'] = $value->venue;
    //         $trArr['end_date'] = $value->end_date;
    //         $trArr['trainingcategory'] = $value->trainingcategory;
    //         $trArr['desc'] = $value->desc;
    //         $trArr['empcode'] = $value->empcode;
    //         $trArr['employee_name'] = $value->employee_name . "abcd";
    //         $trArr['start_date'] = date("d-m-Y", strtotime($value->start_date));
    //         $trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));
    //         $trArr['acton'] = $value->acton;
    //         $trArr['fname'] = $value->fname;
    //         $trArr['dname'] = $value->dname;
    //         $trArr['rname'] = $value->rname;
    //         $trArr['tname'] = $value->tname;
    //         $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
    //         $trArr['mode_of_training'] = $modeofname->name;
    //         // if ($value->mode_of_training == "0") {
    //         //     $trArr['mode_of_training'] = "Classroom-Non Residency";
    //         // }else if($value->mode_of_training == "3"){
    //         //     $trArr['mode_of_training'] = "Classroom-Residency";
    //         // } else {
    //         //     $trArr['mode_of_training'] = "Online";
    //         // }
    //         if ($value->training_for == "PAN India") {
    //             $trArr['training_for'] = "PAN India";
    //         } elseif ($value->training_for == "Head Quarter") {
    //             $trArr['training_for'] = "Head Quarter";
    //         } elseif ($value->training_for == "State") {
    //             $trArr['training_for'] = "State";
    //         }

    //         if ($value->parent_office_id == 0) {
    //             $trArr['parent_office_id'] = "Head Quarter";
    //         } else {
    //             $trArr['parent_office_id'] = "State";
    //         }
    //         $trainingArr[$cnt] = (object) $trArr;
    //         $cnt++;
    //     }
    //     $attended_training = collect($trainingArr);

    //     //-------------------------completed Training end-------------------------------------------//

    //     //-------------------------completed Courses start-------------------------------------------//
    //     $completed_course = NULL;
    //     $studentid = auth()->user()->id;
    //     $completed_course = DB::table('certificates')
    //         ->join('courses', 'certificates.course_id', '=', 'courses.id')
    //         ->join('categories', 'courses.category_id', '=', 'categories.id')
    //         ->join('tracks', 'categories.track_id', '=', 'tracks.id')
    //         ->join('sub_categories', 'courses.sub_cat_id', '=', 'sub_categories.id')
    //         ->join('course_difficulty', 'courses.difficulty_id', '=', 'course_difficulty.id')
    //         ->select('courses.id', 'courses.title', 'categories.name as cname', 'tracks.name as tname', 'sub_categories.name as scname', 'course_difficulty.name as cdname')
    //         ->where('certificates.user_id', $studentid)
    //         ->get();


        //-------------------------completed Courses end-------------------------------------------//
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'desc')->pluck('year', 'id');

        return view('backend.trainings.approval_training', compact('year', 'yearData'));
    }


    public function getApproved(Request $request)
    {
        $yearid = $request->input('year_id');

        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $tracks = "";
        $userid = Auth::user()->id;
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $rmid =  $studentdetail->reportingmanager_id;
        $state_id = DB::table('user_tracks')->where('user_id', auth()->user()->id)->pluck('state_id')->first();
//DB::EnableQueryLog();
        $approvals   = DB::table('tab_training_status')
            ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('users', 'tab_training_status.user_id', '=', 'users.id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->select('tab_training_status.id','tab_training_status.workex_text_content', 'users.emp_code', 'categories.name as trainingcategory', 'crttrainings.start_date', 'crttrainings.last_approval', 'crttrainings.end_date', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS name"), 'users.id as uid', 'tab_training_status.nominate_date as statusdate', 'tab_training_status.status as status', 'crttrainings.title as title', 'crttrainings.description as description', 'locations.parent_office_id', 'venues.address', 'crttrainings.training_for', 'crttrainings.id AS crtId', 'designations.designation as dname', 'crttrainings.mode_of_training')
            ->where('tab_training_status.status', '=', 3)
            // ->where('tab_training_status.role_id', '=', 4)
            ->where(function($query) use($state_id){
                // if(auth()->user()->is_admin && $state_id !=44 ){
                //     $query->where('tab_training_status.role_id',3);
                // }else{
                    $query->where('tab_training_status.role_id',4); 
                // }
        }) 
            ->where('tab_training_status.reportingmanager_id', '=', $userid)
            ->where('crttrainings.status', 1)
            ->where('crttrainings.year_id', $yearid)
            ->where('crttrainings.last_approval', '>=', Carbon::now()->toDateTimeString())
            ->orderBy('tab_training_status.id', 'desc')
            //   ->groupby('users.id')
            ->get();

        $trainingArr = array();
        $cnt = 0;

        foreach ($approvals as $key => $value) {

            $d = DB::table('users')
                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                ->select('designations.designation as d_name')
                ->where('users.id', $value->uid)
                //->where('users.active',1)
                ->first();

            //     $is_repoff=DB::table('tab_training_status_history')
            //     ->where('tab_training_status_history.tab_status_id',$value->id)
            //     ->count();
            // if($is_repoff==0)
            // {
            $trArr = array();

            $trArr['id'] = $value->id;
            $trArr['crtId'] = $value->crtId;
            $trArr['emp_code'] = $value->emp_code;
            $trArr['name'] = $value->name;
            $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . ' - ' . date("d-m-Y", strtotime($value->end_date));
            $trArr['trainingcategory'] = $value->trainingcategory;
            $trArr['status'] = $value->status;
            $trArr['title'] = $value->title;
            $trArr['description'] = $value->description;
            $trArr['address'] = $value->address;
            $trArr['work_experiance'] = $value->workex_text_content;
            //      $trArr['dname'] = $value->dname;
            $trArr['d_name'] = $d->d_name;
            $trArr['last_approval'] = date("d-m-Y", strtotime($value->last_approval));
            $trArr['start_date'] = date('d-m-Y', strtotime($value->start_date));
            $trArr['uid'] = $value->uid;
            $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
            $trArr['mode_of_training'] = $modeofname->name;
            // if ($value->mode_of_training == "0") {
            //     $trArr['mode_of_training'] = "Classroom-Non Residency";
            // }else if($value->mode_of_training == "3"){
            //     $trArr['mode_of_training'] = "Classroom-Residency";
            // } else {
            //     $trArr['mode_of_training'] = "Online";
            // }
            if ($value->training_for == "PAN India") {
                $trArr['training_for'] = "PAN India";
            } elseif ($value->training_for == "Head Quarter") {
                $trArr['training_for'] = "Head Quarter";
            } elseif ($value->training_for == "State") {
                $trArr['training_for'] = "State";
            }

            if ($value->parent_office_id == 0) {
                $trArr['parent_office_id'] = "Head Quarter";
            } else {
                $trArr['parent_office_id'] = "State";
            }
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
            // }
        }
        $approvals = collect($trainingArr);

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;
        $sr = 1;
        return DataTables::of($approvals)
            ->addIndexColumn()
            ->addColumn('crt_checkbox', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

                $view = "<input type='checkbox' name='crtid[]' class='checkbox' onclick='javascript: checkdata(this);' data_id2='" . $q->id . "' value='" . $q->id . "'/>";
                return $view;
            })
            ->addColumn('emp_id_actions', function ($q) use(&$sr) {
               
                return $sr++;
                // $view = "<button class='emp_id_details btn btn-xs btn-success mb-1' onclick='javascript: user(this);' data_id='" . $q->uid . "' style='color:blue'>Training Attended</button>";
                // return $view;
            })
            ->addColumn('emp_name_actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

                $view = "<a href='#' class='emp_name_details' onclick='javascript: user(this);' data_id='" . $q->uid . "' style='color:blue'>" . $q->name . "</a><p>(" . $q->d_name . ")</p>";
                $view1  = "<button class='emp_id_details btn btn-sm btn-info mb-1' onclick='javascript: user(this);' data_id='" . $q->uid . "' >Training Attended</button>";
                return $view.''.$view1;
            })
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

                /***
                 *  Reporting Officer Login
                 * * */
                $admintype = 4;

                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
                }
                if ($has_edit) {

                    $text = 'javascript: return confirm("Approve nomination of ' . $q->name . ' for Training ' . $q->title . ' on ' . date('d-m-Y', strtotime($q->start_date)) . '");';
                    $edit = "<a href='" . url('/user/approved?approvals=' . $q->id . '&user=' . $admintype) . "'
                     class='btn btn-xs btn-success mb-1' onclick='" . $text . "'>Approve</a> &nbsp;";
                    $view .= $edit;
                    //  $edit = view('backend.datatable.action-approved')
                    //      ->with(['route' => route('admin.trainings.approved', ['approvals' => $q->id])])
                    //     ->render();
                    //  $view .= $edit;
                }
                if ($has_delete) {
                    $delete = view('backend.datatable.action-reject')
                        ->with(['route' => route('admin.trainings.reject', ['approvals' => $q->id])])
                        ->render();
                    $view .= $delete;
                }
                return $view;
            })
            ->rawColumns(['emp_name_actions','emp_id_actions', 'crt_checkbox', 'actions', 'image'])
            ->make();
    }

    public function getApprovedRO(Request $request)
    {
        
        $crt_id= $request->crtId;
        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $tracks = "";
        $userid = Auth::user()->id;
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $rmid =  $studentdetail->reportingmanager_id;
        

        $approvals   = DB::table('tab_training_status')
            ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('users', 'tab_training_status.user_id', '=', 'users.id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->select('tab_training_status.id','tab_training_status.workex_text_content', 'users.emp_code','users.email', 'categories.name as trainingcategory', 'crttrainings.start_date', 'crttrainings.last_approval', 'crttrainings.end_date', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS name"), 'users.id as uid', 'tab_training_status.nominate_date as statusdate', 'tab_training_status.status as status', 'crttrainings.title as title', 'crttrainings.description as description', 'locations.parent_office_id','locations.office_name', 'states.state', 'crttrainings.training_for', 'crttrainings.id AS crtId', 'designations.designation as dname', 'crttrainings.mode_of_training')
            ->where('tab_training_status.status', '=', 3)
            ->where('tab_training_status.role_id', '=', 4)
            ->where('tab_training_status.reportingmanager_id', '=', $userid)
            ->where('crttrainings.status', 1)
            ->where('crttrainings.id', $crt_id)
            ->orderBy('tab_training_status.id', 'desc')
               ->groupby('users.id')
            ->get();

        $trainingArr = array();
        $cnt = 0;

        foreach ($approvals as $key => $value) {

            $d = DB::table('users')
                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                ->select('designations.designation as d_name')
                ->where('users.id', $value->uid)
                //->where('users.active',1)
                ->first();

            //     $is_repoff=DB::table('tab_training_status_history')
            //     ->where('tab_training_status_history.tab_status_id',$value->id)
            //     ->count();
            // if($is_repoff==0)
            // {
            $trArr = array();

            $trArr['id'] = $value->id;
            $trArr['crtId'] = $value->crtId;
            $trArr['emp_code'] = $value->emp_code;
            $trArr['email'] = $value->email;
            $trArr['name'] = $value->name;
            $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . ' - ' . date("d-m-Y", strtotime($value->end_date));
            $trArr['trainingcategory'] = $value->trainingcategory;
            $trArr['status'] = $value->status;
            $trArr['title'] = $value->title;
            $trArr['description'] = $value->description;
            $trArr['place_of_posting']=$value->office_name;
            $trArr['state']=$value->state;
            
            $trArr['work_experiance'] = $value->workex_text_content;
            //      $trArr['dname'] = $value->dname;
            $trArr['d_name'] = $d->d_name;
            $trArr['last_approval'] = date("d-m-Y H:i:s", strtotime($value->last_approval));
            $trArr['start_date'] = date('d-m-Y', strtotime($value->start_date));
            $trArr['uid'] = $value->uid;
            $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
            $trArr['mode_of_training'] = $modeofname->name;
            // if ($value->mode_of_training == "0") {
            //     $trArr['mode_of_training'] = "Classroom-Non Residency";
            // }else if($value->mode_of_training == "3"){
            //     $trArr['mode_of_training'] = "Classroom-Residency";
            // } else {
            //     $trArr['mode_of_training'] = "Online";
            // }
            if ($value->training_for == "PAN India") {
                $trArr['training_for'] = "PAN India";
            } elseif ($value->training_for == "Head Quarter") {
                $trArr['training_for'] = "Head Quarter";
            } elseif ($value->training_for == "State") {
                $trArr['training_for'] = "State";
            }

            if ($value->parent_office_id == 0) {
                $trArr['parent_office_id'] = "Head Quarter";
            } else {
                $trArr['parent_office_id'] = "State";
            }
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
            // }
        }
        $approvals = collect($trainingArr);

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($approvals)
            ->addIndexColumn()
            ->addColumn('crt_checkbox', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

                $view = "<input type='checkbox' name='crtid[]' class='checkbox' onclick='javascript: checkdata(this);' data_id2='" . $q->id . "' value='" . $q->id . "'/>";
                return $view;
            })
            ->addColumn('emp_name_actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

                $view = "<a href='#' class='emp_name_details' onclick='javascript: user(this);' data_id='" . $q->uid . "' style='color:blue'>" . $q->name . "</a><p>(" . $q->d_name . ")</p>";
                return $view;
            })
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

                /***
                 *  Reporting Officer Login
                 * * */
                $admintype = 4;

                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
                }
                
                if (strtotime($q->last_approval) >= strtotime(date('d-m-Y H:i:s'))) {
                    if ($has_edit) {

                        $text = 'javascript: return confirm("Approve nomination of ' . $q->name . ' for Training ' . $q->title . ' on ' . date('d-m-Y', strtotime($q->start_date)) . '");';
                        $edit = "<a href='" . url('/user/approved?approvals=' . $q->id . '&user=' . $admintype) . "'
                        class='btn btn-xs btn-success mb-1' onclick='" . $text . "'>Approve</a> &nbsp;";
                        $view .= $edit;
                    }
                } else {
                    $edit = "<button class='btn btn-xs btn-success mb-1' disabled=''>Approve</button>&nbsp;";
                    $view .= $edit;
                }

                    if ($has_delete) {
                        $delete = view('backend.datatable.action-reject')
                            ->with(['route' => route('admin.trainings.reject', ['approvals' => $q->id])])
                            ->render();
                        $view .= $delete;
                    }
                
                return $view;
            })
            ->rawColumns(['emp_name_actions', 'crt_checkbox', 'actions', 'image'])
            ->make();
    }

    public function partialapproval(Request $request)
    {

        $id = $request->input('approvals');
        $data = Carbon::now('Asia/Calcutta');

        $crtmail = DB::table('tab_training_status')
            ->join('crttrainings', 'crttrainings.id', '=', 'tab_training_status.crt_id')
            ->join('users', 'users.id', '=', 'tab_training_status.reportingmanager_id')
            ->where('tab_training_status.id', $id)
            ->select('tab_training_status.user_id', 'tab_training_status.nominate_date', 'tab_training_status.crt_id', 'tab_training_status.reportingmanager_id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'crttrainings.mode_of_training', 'users.first_name', 'users.last_name', 'tab_training_status.role_id')
            ->first();
        $admintype = $crtmail->role_id;

        $locations = DB::table('user_details')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('states', 'states.id', '=', 'locations.state_id')
            ->where('user_details.user_id', $crtmail->user_id)
            ->select('states.state', 'states.id')->first();

        $usertrack_city_admin = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('users.is_admin', '1')
            ->where('locations.state_id', $locations->id)
            ->where('active', 1)
            ->select('users.id', 'users.email')->first();
        if ($admintype == 4) {

            $newadmintype = 2;
            DB::table('tab_training_status')->where('id', $id)
                ->update(['status' => '3', 'reportingmanager_id' => auth()->user()->id, 'role_id' => $newadmintype,  'action_on' => $data]);


            DB::table('tab_training_status_history')->insert(
                ['tab_status_id' => $id, 'user_id' => $crtmail->user_id, 'role_id' => $admintype, 'status' => 1, 'reportingmanager_id' => $crtmail->reportingmanager_id, 'action_on' => $data]
            );
            if ($usertrack_city_admin->id != $crtmail->user_id) {
                DB::table('tab_training_status_history')->insert(
                    ['tab_status_id' => $id, 'user_id' => $crtmail->user_id, 'role_id' => $admintype, 'status' => 1, 'reportingmanager_id' => $usertrack_city_admin->id, 'action_on' => $data]
                );
            }
        } elseif ($admintype == 3) {
            $newadmintype = 2;
            DB::table('tab_training_status')->where('id', $id)
                ->update(['status' => '3', 'reportingmanager_id' => auth()->user()->id, 'role_id' => $newadmintype,  'action_on' => $data]);


            DB::table('tab_training_status_history')->insert(
                ['tab_status_id' => $id, 'user_id' => $crtmail->user_id, 'role_id' => $admintype, 'status' => 1, 'reportingmanager_id' => $crtmail->reportingmanager_id, 'action_on' => $data]
            );
        }
        return back();
    }

    public function multiplePartialApproval(Request $request)
    {
        /*
         * 
         * Approving request pending at reporting officer/state admin end.
         * 
         */
        
        $response = array();

        $request->validate(['letterofappr' => 'sometimes|mimes:pdf|max:1024',
                            'val' => 'required',
                            'crt_id' => 'required|exists:crttrainings,id'
        ],['letterofappr.max' => 'The Supporting Document must be less than 1MB']);

        if($request->has('letterofappr'))
        {
            $letterofappr = $request->file('letterofappr');
            $filename = time() . '-' . $letterofappr->getClientOriginalName();
            $path = public_path() . '/storage/uploads/nominee/' .$request->crt_id.'/' ;
            $letterofappr->move($path, $filename);

        }
        $val=$request->val;
        
        $filename = isset($filename) ? $filename = $filename : $filename = NULL;

            /**
             * if supporting document is uploaded process partial req approval
             */

                $idset = array();
                $idset = explode(",", $val);
                foreach ($idset as $id) {
                    $data = Carbon::now('Asia/Calcutta');
        
                    $crtmail = DB::table('tab_training_status')
                        ->join('crttrainings', 'crttrainings.id', '=', 'tab_training_status.crt_id')
                        ->join('users', 'users.id', '=', 'tab_training_status.reportingmanager_id')
                        ->where('tab_training_status.id', $id)
                        ->select('tab_training_status.user_id', 'tab_training_status.nominate_date', 'tab_training_status.crt_id', 'tab_training_status.reportingmanager_id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.last_approval', 'crttrainings.mode_of_training', 'users.first_name', 'users.last_name','users.email', 'tab_training_status.role_id')
                        ->first();

                    $admintype = $crtmail->role_id;
        
                    $locations = DB::table('user_details')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('states', 'states.id', '=', 'locations.state_id')
                        ->where('user_details.user_id', $crtmail->user_id)
                        ->select('states.state', 'states.id')->first();
                    
                    $usertrack_city_admin = DB::table('users')
                        ->join('user_tracks', 'users.id', '=', 'user_tracks.user_id')
                        ->join('states', 'states.id', '=', 'user_tracks.state_id')
                        ->where('states.id',$locations->id)
                        ->where('users.is_admin', '1')
                        ->where('active', 1)
                        ->select('users.id', 'users.email')->first();

                    // $usertrack_city_admin = DB::table('users')
                    //     ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    //     ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    //     ->where('users.is_admin', '1')
                    //     ->where('locations.state_id', $locations->id)
                    //     ->where('active', 1)
                    //     ->select('users.id', 'users.email')->first();
                        
                        $emailid = $crtmail->email;
                        $contactName = $crtmail->first_name . " " . $crtmail->last_name;
                        $mode=$crtmail->mode_of_training;
                        $stateAdmin_email=$usertrack_city_admin->email;
                        
                    if ($admintype == 4) {
        
                        $newadmintype = 2;
                        DB::table('tab_training_status')->where('id', $id)
                            ->update(['status' => '3', 'reportingmanager_id' => auth()->user()->id, 'documents' =>$filename,'role_id' => $newadmintype,  'action_on' => $data]);
        
        
                        DB::table('tab_training_status_history')->insert(
                            ['tab_status_id' => $id, 'user_id' => $crtmail->user_id, 'role_id' => $admintype, 'status' => 1, 'reportingmanager_id' => $crtmail->reportingmanager_id, 'action_on' => $data]
                        );
                        if ($usertrack_city_admin->id != $crtmail->user_id) {
                            DB::table('tab_training_status_history')->insert(
                                ['tab_status_id' => $id, 'user_id' => $crtmail->user_id, 'role_id' => $admintype, 'status' => 1, 'reportingmanager_id' => $usertrack_city_admin->id, 'action_on' => $data]
                            );
                        }
                        /***
                         * Mail
                         */
                        $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program submitted by ".$contactName." on " . date("d-m-Y", strtotime($crtmail->nominate_date)) . ". The training request has been <b>approved</b> by his reporting officer.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><p>Training Status : Approved</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";



                        $data = array(
                            'name' => $contactName,
                            'applicant_email' => $emailid,
                            'state_email' => $stateAdmin_email,
                            'content' => $m
                        );
        
                        Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
                            $message->to($data['state_email'])->subject('Status of request for nomination in training program');
                            $message->cc($data['applicant_email']);
                            $message->from("vidya.kosh@nic.in");
                        });


                    } elseif ($admintype == 3) {
                        $newadmintype = 2;
                        DB::table('tab_training_status')->where('id', $id)
                            ->update(['status' => '3', 'reportingmanager_id' => auth()->user()->id, 'documents' =>$filename, 'role_id' => $newadmintype,  'action_on' => $data]);
        
        
                        DB::table('tab_training_status_history')->insert(
                            ['tab_status_id' => $id, 'user_id' => $crtmail->user_id, 'role_id' => $admintype, 'status' => 1, 'reportingmanager_id' => $crtmail->reportingmanager_id, 'action_on' => $data]
                        );

                        /***
                         * Mail
                         */
                        $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program submitted by ".$contactName." on " . date("d-m-Y", strtotime($crtmail->nominate_date)) . ". The training request has been <b>approved</b> by the State Admin.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><p>Training Status : Approved</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";



                        
                        $data = array(
                            'name' => $contactName,
                            'applicant_email' => $emailid,
                            'state_email' => $stateAdmin_email,
                            'content' => $m
                        );
        
                        Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
                            $message->to($data['state_email'])->subject('Status of request for nomination in training program');
                            $message->cc($data['applicant_email']);
                            $message->from("vidya.kosh@nic.in");
                        });


                    }
                    
                    $response['id'][] = $id;
                }
                
                $response['status']=true;
                return json_encode($response);
              

    }
    //     public function approved(Request $request)
    // {
      
    //     $id = $request->input('approvals');
    //     $admintype = $request->input('user');
    //     $mainwaitlistval = $request->input('waitlist');


    //     $crtid = DB::table('tab_training_status')->where('id', $id)->value('crt_id');
    //     $state_id = DB::table('user_tracks')->where('user_id', Auth::user()->id)->value('state_id');
    //     $training_approval_details = DB::table('training_approval_details')->where('state_id', $state_id)->where('trng_id', $crtid)->select('main','waitlist')->get();
    //     if($training_approval_details->count()){
    //     $main=$training_approval_details[0]->main;
    //     $waitlist=$training_approval_details[0]->waitlist;
    //     $training_approval_details=$main +$waitlist;
    //     }else{
    //     $training_approval_details=500;
    //     }

    //     $crts = DB::table('tab_training_status')
    //     ->join('users', 'users.id', '=', 'tab_training_status.user_id')
    //      ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //     ->join('locations', 'locations.id', '=', 'user_details.office_id')
    //     ->where('role_id',2)
    //     ->where('crt_id',$crtid )
    //     ->where('state_id',$state_id)
    //     ->select('tab_training_status.id')
    //     ->count();

    //     if($crts >= $training_approval_details){
            
    //         return back()->with('message', 'No');
          
    //     }
    //     else{
    //     if($mainwaitlistval==''){
    //      $mainwaitlistvalue=0;
    //     }else{
    //      $mainwaitlistvalue=$mainwaitlistval;
    //     }

    //     $userid = Auth::user()->id;
    //     $user_email = Auth::user()->email;
    //     $status = 1;
    //     $data = Carbon::now('Asia/Calcutta');

    //     /**
    //      * 
    //      * This gets user details of reporting officer of the person who is to be approved (via tab training status)
    //      * 
    //      */
    //     $crtmail = DB::table('tab_training_status')
    //         ->join('crttrainings', 'crttrainings.id', '=', 'tab_training_status.crt_id')
    //         ->join('users', 'users.id', '=', 'tab_training_status.reportingmanager_id')
    //         ->where('tab_training_status.id', $id)
    //         ->select('tab_training_status.user_id', 'tab_training_status.nominate_date', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.last_approval', 'crttrainings.mode_of_training', 'users.first_name', 'users.last_name', 'tab_training_status.role_id')
    //         ->first();

    //     if ($crtmail->mode_of_training == "1") {
    //         $mode = "Online";
    //     } else {
    //         $mode = "Classroom";
    //     }

    //     /* For Office Location */
    //     $officeLocation = 1;
    //     if (isset(auth()->user()->id)) {
    //         $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
    //         if (count($user) > 0) {
    //             $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
    //             $officeLocation = $location[0]->parent_office_id;
    //             $stateId = $location[0]->state_id;
    //         }
    //     }
    //     $usertrack_det = DB::table('user_tracks')->where('state_id', $stateId)->select('user_id')->first();

    //     // $usertrack_city_name = DB::table('users') ->where('id', auth()->user()->id)->select('city')->first();

    //     //  $usertrack_city_admin = DB::table('users')->where('id', $usertrack_det->user_id)->where('is_admin', 1)->where('active', 1)->select('id','email')->first();

    //     /**
    //      * 
    //      * State of the reporting officer
    //      * 
    //      */

    //     $locations = DB::table('user_details')
    //         ->join('locations', 'locations.id', '=', 'user_details.office_id')
    //         ->join('states', 'states.id', '=', 'locations.state_id')
    //         ->where('user_details.user_id', $crtmail->user_id)
    //         ->select('states.state', 'states.id')->first();

    //     /**
    //      * 
    //      *  Finds state admin based on R/O 's State
    //      * 
    //     */

    //     $usertrack_city_admin = DB::table('users')
    //         ->join('user_tracks', 'users.id', '=', 'user_tracks.user_id')
    //         ->join('states', 'states.id', '=', 'user_tracks.state_id')
    //         ->where('states.id',$locations->id)
    //         ->where('users.is_admin', '1')
    //         ->where('active', 1)
    //         ->select('users.id', 'users.email')->first();       

    //     if ($usertrack_city_admin == "") {
    //         return view('backend.settings.error');
    //     }

    //     $usertrack = DB::table('users')->join('user_tracks', 'users.id', 'user_tracks.user_id')
    //         ->select('user_tracks.track_id')->first();


    //     $crt = DB::table('tab_training_status')
    //         ->join('crttrainings', 'tab_training_status.crt_id', 'crttrainings.id')
    //         ->where('tab_training_status.id', $id)
    //         ->where('crttrainings.status', 1)
    //         ->select('crttrainings.training_for', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.id', 'tab_training_status.user_id', 'tab_training_status.nominate_date', 'tab_training_status.crt_id', 'tab_training_status.role_id', 'crttrainings.created_by')
    //         ->first();

    //     $nominateDate = $crt->nominate_date;

    //     if ($crt->training_for == "State") {


    //         /***
    //          * logged in as reporting officer for state event
    //          */
    //         if ($officeLocation != 0 && auth()->user()->is_admin != 1 && !auth()->user()->isAdmin()) {

    //             $status = 1;

    //             $crtstate = DB::table('crttrainings')
    //                 ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
    //                 ->select('crt_nomination_office.office_id')
    //                 ->where('crttrainings.id', $crt->crt_id)->first();

    //             $stateAdmin = $usertrack_city_admin;

    //             $tabst = DB::table('tab_training_status')->where('id', '=', $id)->select('reportingmanager_id')->first();

    //             $user  = DB::table('users')
    //                 ->select('users.first_name', 'users.last_name', 'users.email')
    //                 ->where('id', $crt->user_id)
    //                 ->get();
    //             foreach ($user as $value) {
    //                 $emailid = $value->email;
    //                 $contactName = $value->first_name . " " . $value->last_name;
    //             }

    //             if ($crtmail->mode_of_training == "1") {
    //                 $mode = "Online";
    //             } else {
    //                 $mode = "Classroom";
    //             }

    //             $newadmintype = 3;

    //             DB::table('tab_training_status')->where('id', $id)
    //                 ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => '3', 'reportingmanager_id' => $stateAdmin->id, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);


    //             DB::table('tab_training_status_history')->insert(
    //                 ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => auth()->user()->id, 'action_on' => $data]
    //             );


    //             $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program submitted by you on " . date("d-m-Y", strtotime($crtmail->nominate_date)) . ". Your training request has been <b>approved</b> by your reporting officer.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><p>Training Status : Approved</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";



    //             $data = array(
    //                 'name' => $contactName,
    //                 'applicant_email' => $emailid,
    //                 'state_email' => $stateAdmin->email,
    //                 'user_email' => $user_email,
    //                 'content' => $m
    //             );

    //             Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
    //                 $message->to($data['state_email'])->subject('Status of request for nomination in training program');
    //                 $message->cc($data['user_email']);
    //                 $message->cc($data['applicant_email']);
    //                 $message->from("vidya.kosh@nic.in");
    //             });
    //         } elseif ($officeLocation != 0 &&  $crtmail->role_id == 4) {

    //             $status = 1;

    //             $crtstate = DB::table('crttrainings')
    //                 ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
    //                 ->select('crt_nomination_office.office_id')
    //                 ->where('crttrainings.id', $crt->crt_id)->first();

    //             $stateAdmin = $usertrack_city_admin;

    //             $tabst = DB::table('tab_training_status')->where('id', '=', $id)->select('reportingmanager_id')->first();

    //             $user  = DB::table('users')
    //                 ->select('users.first_name', 'users.last_name', 'users.email')
    //                 ->where('id', $crt->user_id)
    //                 ->get();
    //             foreach ($user as $value) {
    //                 $emailid = $value->email;
    //                 $contactName = $value->first_name . " " . $value->last_name;
    //             }

    //             if ($crtmail->mode_of_training == "1") {
    //                 $mode = "Online";
    //             } else {
    //                 $mode = "Classroom";
    //             }

    //             $newadmintype = 3;

    //             DB::table('tab_training_status')->where('id', $id)
    //                 ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => '3', 'reportingmanager_id' => $stateAdmin->id, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);


    //             DB::table('tab_training_status_history')->insert(
    //                 ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => auth()->user()->id, 'action_on' => $data]
    //             );


    //             $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program submitted by you on " . date("d-m-Y", strtotime($crtmail->nominate_date)) . ". Your training request has been <b>approved</b> by your reporting officer.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><p>Training Status : Approved</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";



    //             $data = array(
    //                 'name' => $contactName,
    //                 'applicant_email' => $emailid,
    //                 'state_email' => $stateAdmin->email,
    //                 'user_email' => $user_email,
    //                 'content' => $m
    //             );

    //             Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
    //                 $message->to($data['state_email'])->subject('Status of request for nomination in training program');
    //                 $message->cc($data['user_email']);
    //                 $message->cc($data['applicant_email']);
    //                 $message->from("vidya.kosh@nic.in");
    //             });
    //         }
    //         /***
    //          * 
    //          * logged in as state admin for state training 
    //          * 
    //          */

    //         else {

    //             $getStatus = DB::table('tab_training_status')
    //                 ->where('crt_id', $crt->id)
    //                 ->where('user_id', $crt->user_id)
    //                 ->select('id')
    //                 ->first();
    //             $id = $getStatus->id;

    //             $reportingStatus = DB::table('tab_training_status_history')
    //                 ->where('tab_status_id', $id)

    //                 ->where('status', 1)
    //                 ->select('reportingmanager_id')
    //                 ->first();

    //             $user_report_email  = DB::table('users')
    //                 ->select('email')
    //                 ->where('id', $reportingStatus->reportingmanager_id)
    //                 ->first();

    //             $user  = DB::table('users')
    //                 ->select('users.first_name', 'users.last_name', 'users.email')
    //                 ->where('id', $crt->user_id)
    //                 ->get();

    //             foreach ($user as $value) {
    //                 $emailid = $value->email;
    //                 $contactName = $value->first_name . " " . $value->last_name;
    //             }

    //             if ($crtmail->mode_of_training == "1") {
    //                 $mode = "Online";
    //             } else {
    //                 $mode = "Classroom";
    //             }

    //             $newadmintype = 4;

    //             DB::table('tab_training_status')->where('id', $id)
    //                 ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => 1, 'reportingmanager_id' => auth()->user()->id, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);

    //             DB::table('tab_training_status_history')->insert(
    //                 ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => auth()->user()->id, 'action_on' => $data]
    //             );


    //             $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program submitted by you on " . date("d-m-Y", strtotime($crtmail->nominate_date)) . ". Your training request has been <b>approved</b> by your reporting officer.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><p>Training Status : Approved</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";



    //             $data = array(
    //                 'name' => $contactName,
    //                 'applicant_email' => $emailid,
    //                 'reporting_email' => $user_report_email->email,
    //                 'content' => $m
    //             );


    //             // Mail::send('backend.email.feedbackemail', $data, function($message) use ($data)
    //             //     {
    //             //         $message->to($data['applicant_email'])->subject( 'Status of request for nomination in training program' );
    //             //         $message->cc($data['reporting_email']);
    //             //         $message->from("vidya.kosh@nic.in");
    //             //     });
    //         }
    //     } elseif ($crt->training_for == "PAN India") {

    //         //logged in as State Reporting officer 
    //         if ($officeLocation != 0 && auth()->user()->is_admin != 1 && !auth()->user()->isAdmin()) {
    //             //  dd('logged in as State Reporting officer ');
    //             $useroffice = DB::table('users')->join('user_details', 'users.id', 'user_details.user_id')
    //                 ->where('users.id', $userid)->first();

    //             $userdet = DB::table('users')->where('id', $crt->user_id)->first();
    //             /***
    //              * 
    //              * if applicant is state admin
    //              * 
    //              */
    //             if ($userdet->is_admin == 1) {
    //                 //   dd('admin');
    //                 $status = 1;
    //                 $headquarter = DB::table('users')
    //                     ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //                     ->join('locations', 'locations.id', '=', 'user_details.office_id')
    //                     ->where('locations.parent_office_id', '0')
    //                     ->where('users.is_admin', '1')
    //                     ->where('users.id', $crt->created_by)
    //                     ->select('users.id', 'users.email')
    //                     ->first();

    //                 $headquarter_email = $headquarter->email;
    //                 $newadmintype = 2;

    //                 DB::table('tab_training_status')->where('id', $id)
    //                     ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => 3, 'reportingmanager_id' => $headquarter->id, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);

    //                 DB::table('tab_training_status_history')->insert(
    //                     ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => auth()->user()->id, 'action_on' => $data]
    //                 );

    //                 $user  = DB::table('users')
    //                     ->select('users.first_name', 'users.last_name', 'users.email')
    //                     ->where('id', $crt->user_id)
    //                     ->get();

    //                 foreach ($user as $value) {
    //                     $emailid = $value->email;
    //                     $contactName = $value->first_name . " " . $value->last_name;
    //                 }

    //                 if ($crtmail->mode_of_training == "1") {
    //                     $mode = "Online";
    //                 } else {
    //                     $mode = "Classroom";
    //                 }

    //                 $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";

    //                 $data = array(
    //                     'name' => $contactName,
    //                     'email' => $emailid,
    //                     'headquarter_email' => $headquarter_email,
    //                     'user_email' => $user_email,
    //                     'vidyakosh' => "vidya.kosh@nic.in",
    //                     'content' => $m
    //                 );

    //             }
    //             /****
    //              * 
    //              * if applicant is not state or tdp admin
    //              * 
    //              */
    //             else {
    //                 //  dd('non admin');
    //                 $status = 1;
    //                 $crtstate = DB::table('crttrainings')
    //                     ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
    //                     ->select('crt_nomination_office.office_id')
    //                     ->where('crttrainings.id', $crt->crt_id)->first();

    //                 $stateAdmin = $usertrack_city_admin->id;
    //                 $stateAdmin_email = $usertrack_city_admin->email;

    //                 $tabst = DB::table('tab_training_status')->where('id', '=', $id)->select('reportingmanager_id')->first();

    //                 $newadmintype = 3;

    //                 //$stateAdmin->id;

    //                 DB::table('tab_training_status')->where('id', $id)
    //                     ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => 3, 'reportingmanager_id' => $stateAdmin, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);

    //                 DB::table('tab_training_status_history')->insert(
    //                     ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => $tabst->reportingmanager_id, 'action_on' => $data]
    //                 );

    //                 $user  = DB::table('users')
    //                     ->select('users.first_name', 'users.last_name', 'users.email')
    //                     ->where('id', $crt->user_id)
    //                     ->get();

    //                 foreach ($user as $value) {
    //                     $emailid = $value->email;
    //                     $contactName = $value->first_name . " " . $value->last_name;
    //                 }

    //                 if ($crtmail->mode_of_training == "1") {
    //                     $mode = "Online";
    //                 } else {
    //                     $mode = "Classroom";
    //                 }

    //                 $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program duly forwarded by Reporting Officer(s) .</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";

    //                 /*$m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program submitted by you on ".date("d-m-Y", strtotime($crtmail->nominate_date)).". Your training request has been <b>approved</b> by your state admin.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : ".$crtmail->title."</p><p>Training Duration : ".date("d-m-Y", strtotime($crtmail->start_date))." - ".date("d-m-Y", strtotime($crtmail->end_date))."</p><p>Mode Of Training : ".$mode."</p><p>Last Date Of Nomination : ".date("d-m-Y", strtotime($crtmail->lastnominne))."</p><p>Training Status : Approved</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";*/

    //                 $data = array(
    //                     'name' => $contactName,
    //                     'email' => $stateAdmin_email,
    //                     'user_email' => $user_email,
    //                     'applicant_email' => $emailid,
    //                     'vidyakosh' => "vidya.kosh@nic.in",
    //                     'content' => $m
    //                 );



    //                 Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
    //                     if ($data['email'] == "rajani@nic.in") {
    //                         $message->to($data['vidyakosh'])->subject('Status of request for nomination in training program');
    //                     } else {
    //                         $message->to($data['email'])->subject('Status of request for nomination in training program');
    //                     }
    //                     $message->cc($data['user_email']);
    //                     $message->cc($data['applicant_email']);
    //                     $message->from("vidya.kosh@nic.in");
    //                 });
    //             }
    //         } elseif ($officeLocation != 0 && $crt->role_id == 4) {

               
    //             //  dd('logged in as State Reporting officer ');
    //             $useroffice = DB::table('users')->join('user_details', 'users.id', 'user_details.user_id')
    //                 ->where('users.id', $userid)->first();

    //             $userdet = DB::table('users')->where('id', $crt->user_id)->first();
    //             /***
    //              * 
    //              * if applicant is state admin
    //              * 
    //              */
    //             if ($userdet->is_admin == 1) {
    //                 //   dd('admin');
    //                 $status = 1;
    //                 $headquarter = DB::table('users')
    //                     ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //                     ->join('locations', 'locations.id', '=', 'user_details.office_id')
    //                     ->where('locations.parent_office_id', '0')
    //                     ->where('users.is_admin', '1')
    //                     ->where('user_details.user_id', $crt->created_by)
    //                     ->select('users.id', 'users.email')
    //                     ->first();

    //                 $headquarter_email = $headquarter->email;
    //                 $newadmintype = 2;

    //                 DB::table('tab_training_status')->where('id', $id)
    //                     ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => 3, 'reportingmanager_id' => $headquarter->id, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);

    //                 DB::table('tab_training_status_history')->insert(
    //                     ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => auth()->user()->id, 'action_on' => $data]
    //                 );

    //                 $user  = DB::table('users')
    //                     ->select('users.first_name', 'users.last_name', 'users.email')
    //                     ->where('id', $crt->user_id)
    //                     ->get();

    //                 foreach ($user as $value) {
    //                     $emailid = $value->email;
    //                     $contactName = $value->first_name . " " . $value->last_name;
    //                 }

    //                 if ($crtmail->mode_of_training == "1") {
    //                     $mode = "Online";
    //                 } else {
    //                     $mode = "Classroom";
    //                 }

    //                 $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";

    //                 $data = array(
    //                     'name' => $contactName,
    //                     'email' => $emailid,
    //                     'headquarter_email' => $headquarter_email,
    //                     'user_email' => $user_email,
    //                     'vidyakosh' => "vidya.kosh@nic.in",
    //                     'content' => $m
    //                 );



    //                 Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
    //                     if ($data['headquarter_email'] == "rajani@nic.in") {
    //                         $message->to($data['vidyakosh'])->subject('Status of request for nomination in training program');
    //                     } else {
    //                         $message->to($data['headquarter_email'])->subject('Status of request for nomination in training program');
    //                     }

    //                     $message->cc($data['email']);
    //                     $message->cc($data['user_email']);
    //                     $message->from("vidya.kosh@nic.in");
    //                 });
    //             }
    //             /****
    //              * 
    //              * if applicant is not state or tdp admin
    //              * 
    //              */
    //             else {
    //                 //  dd('non admin');
    //                 $status = 1;
    //                 $crtstate = DB::table('crttrainings')
    //                     ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
    //                     ->select('crt_nomination_office.office_id')
    //                     ->where('crttrainings.id', $crt->crt_id)->first();

    //                 $stateAdmin = $usertrack_city_admin->id;
    //                 $stateAdmin_email = $usertrack_city_admin->email;

    //                 $tabst = DB::table('tab_training_status')->where('id', '=', $id)->select('reportingmanager_id')->first();

    //                 $newadmintype = 3;

    //                 //$stateAdmin->id;

    //                 DB::table('tab_training_status')->where('id', $id)
    //                     ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => 3, 'reportingmanager_id' => $stateAdmin, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);

    //                 DB::table('tab_training_status_history')->insert(
    //                     ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => $tabst->reportingmanager_id, 'action_on' => $data]
    //                 );

    //                 $user  = DB::table('users')
    //                     ->select('users.first_name', 'users.last_name', 'users.email')
    //                     ->where('id', $crt->user_id)
    //                     ->get();

    //                 foreach ($user as $value) {
    //                     $emailid = $value->email;
    //                     $contactName = $value->first_name . " " . $value->last_name;
    //                 }

    //                 if ($crtmail->mode_of_training == "1") {
    //                     $mode = "Online";
    //                 } else {
    //                     $mode = "Classroom";
    //                 }

    //                 $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";

    //                 /*$m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program submitted by you on ".date("d-m-Y", strtotime($crtmail->nominate_date)).". Your training request has been <b>approved</b> by your state admin.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : ".$crtmail->title."</p><p>Training Duration : ".date("d-m-Y", strtotime($crtmail->start_date))." - ".date("d-m-Y", strtotime($crtmail->end_date))."</p><p>Mode Of Training : ".$mode."</p><p>Last Date Of Nomination : ".date("d-m-Y", strtotime($crtmail->lastnominne))."</p><p>Training Status : Approved</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";*/

    //                 $data = array(
    //                     'name' => $contactName,
    //                     'email' => $stateAdmin_email,
    //                     'user_email' => $user_email,
    //                     'applicant_email' => $emailid,
    //                     'vidyakosh' => "vidya.kosh@nic.in",
    //                     'content' => $m
    //                 );



    //                 Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
    //                     if ($data['email'] == "rajani@nic.in") {
    //                         $message->to($data['vidyakosh'])->subject('Status of request for nomination in training program');
    //                     } else {
    //                         $message->to($data['email'])->subject('Status of request for nomination in training program');
    //                     }
    //                     $message->cc($data['user_email']);
    //                     $message->cc($data['applicant_email']);
    //                     $message->from("vidya.kosh@nic.in");
    //                 });
    //             }
    //         } else {
               
    //             //by head quarter rep off 
    //             if ($officeLocation == 0 && auth()->user()->is_admin != 1) {
             
    //                 // dd("by head quarter rep off  ");

    //                 $userid = auth()->user()->id;
    //                 $emp_code = auth()->user()->emp_code;

    //                 $user  = DB::table('users')
    //                     ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //                     ->select('users.first_name', 'users.last_name', 'users.email')
    //                     ->where('users.id', $userid)
    //                     // ->where('user_details.hod_id', $emp_code)
    //                     ->count();
    //                 /**
    //                  * 
    //                  * if applicant is hod
    //                  * 
    //                  */
    //                 if ($user > 0) {

    //                     $status = 1;
    //                     $headquarter = DB::table('users')
    //                         ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //                         ->join('locations', 'locations.id', '=', 'user_details.office_id')
    //                         ->where('locations.parent_office_id', '0')
    //                         ->where('users.is_admin', '1')
    //                         ->where('users.id', $crt->created_by)
    //                         ->select('users.id', 'users.email')
    //                         ->first();

    //                     $headquarter_email = $headquarter->email;


    //                     $newadmintype = 2;

    //                     DB::table('tab_training_status')->where('id', $id)
    //                         ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => 3, 'reportingmanager_id' => $headquarter->id, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);

    //                     DB::table('tab_training_status_history')->insert(
    //                         ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => auth()->user()->id, 'action_on' => $data]
    //                     );

    //                     $user  = DB::table('users')
    //                         ->select('users.first_name', 'users.last_name', 'users.email')
    //                         ->where('id', $crt->user_id)
    //                         ->get();

    //                     foreach ($user as $value) {
    //                         $emailid = $value->email;
    //                         $contactName = $value->first_name . " " . $value->last_name;
    //                     }

    //                     if ($crtmail->mode_of_training == "1") {
    //                         $mode = "Online";
    //                     } else {
    //                         $mode = "Classroom";
    //                     }

    //                     $m = "<p>Sir/Ma'm</p><p>Kindly check request of ".$contactName." for nomination in training program.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";

    //                     $data = array(
    //                         'name' => $contactName,
    //                         'email' => $emailid,
    //                         'headquarter_email' => $headquarter_email,
    //                         'user_email' => $user_email,
    //                         'content' => $m
    //                     );

    //                 }
    //                 /***
    //                  * 
    //                  * if applicant is head Quarter user 
    //                  * 
    //                  */
    //                 else {

    //                     $reportingmanagerid1 = DB::table('users')
    //                         ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //                         ->select('user_details.reportingmanager_id')
    //                         ->where('users.id', $userid)
    //                         ->groupby('user_details.user_id')
    //                         ->first();
                          
    //                         $reportingid1 = $userid;
                        
    //                     $tabst = DB::table('tab_training_status')->where('id', '=', $id)->select('reportingmanager_id')->first();

    //                     $newadmintype = 4;



    //                     DB::table('tab_training_status')->where('id', $id)
    //                         ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => 3, 'reportingmanager_id' => $reportingid1, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);

    //                     DB::table('tab_training_status_history')->insert(
    //                         ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => auth()->user()->id, 'action_on' => $data]
    //                     );


    //                     $user  = DB::table('users')
    //                         ->select('users.first_name', 'users.last_name', 'users.email')
    //                         ->where('id', $crt->user_id)
    //                         ->get();
    //                     foreach ($user as $value) {
    //                         $emailid = $value->email;
    //                         $contactName = $value->first_name . " " . $value->last_name;
    //                     }

    //                     if ($crtmail->mode_of_training == "1") {
    //                         $mode = "Online";
    //                     } else {
    //                         $mode = "Classroom";
    //                     }



    //                     $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program submitted by you on " . date("d-m-Y", strtotime($crtmail->nominate_date)) . ". Your training request has been <b>approved</b> by your reporting officer.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><p>Training Status : Approved</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";

    //                     $data = array(
    //                         'name' => $contactName,
    //                         'email' => $emailid,
    //                         'content' => $m
    //                     );                     


    //                 }
    //             }
    //             /***
    //              * 
    //              *  
    //              * 
    //              */
    //             else {
                   
    //                 //logged in as State
    //                 //      dd("logged in as State");
    //                 $status = 1;

    //                 $newadmintype = 2;
    //                 //dd('logged in as State Admin');
    //                 if ($admintype == 2) {
                      
    //                     $headquarter = DB::table('users')
    //                         //  ->join('user_details','users.id','=','user_details.user_id')
    //                         //  ->join('locations','locations.id','=','user_details.office_id')
    //                         //  ->where('locations.parent_office_id', '0')->where('users.is_admin','1')
    //                         ->where('users.id', auth()->user()->id)
    //                         ->select('users.id', 'users.email')
    //                         ->first();
    //                     $statusnew = 1;
    //                 } //dd('logged in as HQ Admin');
    //                 elseif ($admintype == 3) {
                      
    //                     $headquarter = DB::table('users')
    //                         ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //                         ->join('locations', 'locations.id', '=', 'user_details.office_id')
    //                         ->where('locations.parent_office_id', '0')->where('users.is_admin', '1')
    //                         ->where('users.id', $crt->created_by)
    //                         ->select('users.id', 'users.email')
    //                         ->first();
    //                     $statusnew = 3;
    //                 } //dd('logged in as HQ reporting officer');
    //                 elseif ($admintype == 4) {
                       
    //                     $headquarter = DB::table('users')
    //                         ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //                         ->join('locations', 'locations.id', '=', 'user_details.office_id')
    //                         ->where('locations.parent_office_id', '0')->where('users.is_admin', '1')
    //                         // ->where('users.id',$crt->created_by)
    //                         ->select('users.id', 'users.email')
    //                         ->first();
    //                     $statusnew = 3;
    //                 }

    //                 $headquarter_email = $headquarter->email;


    //                 DB::table('tab_training_status')->where('id', $id)
    //                     ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id,'category' => $mainwaitlistvalue ,'status' => $statusnew, 'reportingmanager_id' => $headquarter->id, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);

    //                 DB::table('tab_training_status_history')->insert(
    //                     ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => auth()->user()->id, 'action_on' => $data]
    //                 );

    //                 $getStatus = DB::table('tab_training_status')
    //                     ->where('crt_id', $crt->id)
    //                     ->where('user_id', $crt->user_id)
    //                     ->select('id')
    //                     ->first();

    //                 $id = $getStatus->id;

    //                 $reportingmanager_data = DB::table('tab_training_status_history')
    //                     ->where('tab_status_id', $id)
    //                     ->select('reportingmanager_id')
    //                     ->first();
    //                 //dd($reportingmanager_data->reportingmanager_id);
    //                 $rep = $reportingmanager_data->reportingmanager_id;
    //                 $reportingmanager_data_email = DB::table('users')
    //                     ->where('id', $rep)
    //                     ->select('email')
    //                     ->first();

    //                 $user  = DB::table('users')
    //                     ->select('users.first_name', 'users.last_name', 'users.email')
    //                     ->where('id', $crt->user_id)
    //                     ->get();

    //                 foreach ($user as $value) {
    //                     $emailid = $value->email;
    //                     $contactName = $value->first_name . " " . $value->last_name;
    //                 }

    //                 if ($crtmail->mode_of_training == "1") {
    //                     $mode = "Online";
    //                 } else {
    //                     $mode = "Classroom";
    //                 }
    //                 if ($admintype == 3) {
    //                     $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program duly forwarded by Reporting Officer(s) .</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";
    //                     $data = array(
    //                         'name' => $contactName,
    //                         'headquarter_email' => $headquarter_email,
    //                         'reportingmanager_data_email' => $reportingmanager_data_email->email,
    //                         'user_email' => $user_email,
    //                         'email' => $emailid,
    //                         'content' => $m
    //                     );
    
    
    //                     Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
    //                         $message->to("vidya.kosh@nic.in")->subject('Status of request for nomination in training program');
    //                         $message->cc($data['reportingmanager_data_email']);
    //                         $message->cc($data['user_email']);
    //                         $message->cc($data['email']);
    //                         $message->from("vidya.kosh@nic.in");
    //                     });
    //                 } elseif ($admintype == 4) {
    //                     $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program duly forwarded by Reporting Officer(s) .</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";
    //                     $data = array(
    //                         'name' => $contactName,
    //                         'headquarter_email' => $headquarter_email,
    //                         'reportingmanager_data_email' => $reportingmanager_data_email->email,
    //                         'user_email' => $user_email,
    //                         'email' => $emailid,
    //                         'content' => $m
    //                     );
    
    
    //                     Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
    //                         $message->to("vidya.kosh@nic.in")->subject('Status of request for nomination in training program');
    //                         $message->cc($data['reportingmanager_data_email']);
    //                         $message->cc($data['user_email']);
    //                         $message->cc($data['email']);
    //                         $message->from("vidya.kosh@nic.in");
    //                     });
    //                 }
                    
    //             }
    //         }
    //     } else {
    //         // dd('3384');

    //         // Condition run for head quarter 
    //         //employee ka reporting manger hoga to request wo approved karega us tym hamre pass ek training ka history table hai usme entry karte hai phir master table me hm training admin ki id nikal ke master table me update kar dete hai
    //         // ager hog/hod id user id hi padi hai to direct training approvel traing admin ko jati hai
    //         // a/c to jk sir traing flow share by 27-march-2020 by sudhir singh slack pe share kiya tha image formate me 

    //         $crt = DB::table('tab_training_status')->where('id', $id)->first();

    //         $crtid = $crt->crt_id;

    //         $reportid = $crt->reportingmanager_id;
           
    //         $user_s1 = DB::table('user_details')->join('locations', 'locations.id', '=', 'user_details.office_id')
    //             ->join('user_tracks', 'user_tracks.user_id', '=', 'user_details.user_id')
    //             ->join('crttrainings', 'user_tracks.track_id', '=', 'crttrainings.track_id')
    //             ->where('crttrainings.id', $crtid)->where('locations.parent_office_id', '0')
    //             ->where('user_details.default_profile', '1')
    //             ->select('crttrainings.created_by')
    //             ->first();

    //         $crtcreated = $user_s1->created_by;

    //         if ($crtcreated == $reportid) {
    //             //dd(3438);
    //             $newadmintype = 4;
    //             DB::table('tab_training_status')
    //                 ->where('id', $id)
    //                 ->update(['status' => $status, 'role_id' => $newadmintype, 'action_on' => $data]);

    //             DB::table('tab_training_status_history')->insert(
    //                 ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => $crt->reportingmanager_id, 'action_on' => $data]
    //             );

    //             $user  = DB::table('users')
    //                 ->select('users.first_name', 'users.last_name', 'users.email')
    //                 ->where('id', $crt->user_id)
    //                 ->get();
    //             foreach ($user as $value) {
    //                 $emailid = $value->email;
    //                 $contactName = $value->first_name . " " . $value->last_name;
    //             }

    //             if ($crtmail->mode_of_training == "1") {
    //                 $mode = "Online";
    //             } else {
    //                 $mode = "Classroom";
    //             }

    //             $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program submitted by you on " . date("d-m-Y", strtotime($crtmail->nominate_date)) . ". Your training request has been <b>approved</b> by your reporting officer.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><p>Training Status : Approved</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";

    //             $data = array(
    //                 'name' => $contactName,
    //                 'email' => $emailid,
    //                 'content' => $m
    //             );

    //         } else {
    //             //   dd('3476');
    //             $newadmintype = 4;

    //             DB::table('tab_training_status')
    //                 ->where('id', $id)
    //                 ->update(['reportingmanager_id' => $crtcreated, 'role_id' => $newadmintype, 'status' => '3', 'action_on' => $data]);


    //             $response = DB::table('tab_training_status_history')->insert(
    //                 ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => $crt->reportingmanager_id, 'action_on' => $data]
    //             );

    //             $user  = DB::table('users')
    //                 ->select('users.first_name', 'users.last_name', 'users.email')
    //                 ->where('id', $crt->user_id)
    //                 ->get();
    //             foreach ($user as $value) {
    //                 $emailid = $value->email;
    //                 $contactName = $value->first_name . " " . $value->last_name;
    //             }

    //             if ($crtmail->mode_of_training == "1") {
    //                 $mode = "Online";
    //             } else {
    //                 $mode = "Classroom";
    //             }

    //             $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program submitted by you on " . date("d-m-Y", strtotime($crtmail->nominate_date)) . ". Your training request has been <b>approved</b> by your reporting officer.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Nomination : " . date("d-m-Y", strtotime($crtmail->lastnominne)) . "</p><p>Training Status : Approved</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";

    //             $data = array(
    //                 'name' => $contactName,
    //                 'email' => $emailid,
    //                 'content' => $m
    //             );

    //         }
    //     }
    //     return back();
    //     }
    // }

    public function approved(Request $request)
    {
        $id = $request->input('approvals');
        $admintype = $request->input('user');
        $userid = Auth::user()->id;

         $trainingstatus = DB::table('tab_training_status')->select('id','user_id','crt_id','reportingmanager_id','role_id')
                        ->where('id',$id)->where('role_id',$admintype)->first();   
        
        $Carbondate = Carbon::now('Asia/Calcutta');
            if (isset($userid)) {
             $user = DB::table('user_details')->where('user_id', $userid)->select('office_id','reportingmanager_id')->get();
             if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                // $officeLocation = $location[0]->parent_office_id;
                $stateId = $location[0]->state_id;
                }
            }
            $coordinatorid = DB::table('coordinator')->join('users','users.emp_code','=','coordinator.emp_code')
            ->select('users.id')->where('coordinator.crt_training_id',$trainingstatus->crt_id)
            ->where('coordinator.internalexternal','0')->first();

            if($stateId == '44' || $stateId == '1'){
               
              // Approve delhi and HQ reporting officer
               DB::table('tab_training_status')->where('id',$trainingstatus->id)->update([
                    'crt_id' => $trainingstatus->crt_id,
                    'user_id' => $trainingstatus->user_id,
                    'status' => '3',
                    'reportingmanager_id' => $coordinatorid->id,
                    'role_id' => '2',
                    'updated_at' => $Carbondate,
                ]);   
                
                $userreportingdelhi = DB::table('user_details')->where('user_id', $trainingstatus->user_id)->select('office_id')->first();
                $state_Id = DB::table('locations')->where('id', $userreportingdelhi->office_id)->select('state_id')->first();
                if($state_Id->state_id == 44 || $state_Id->state_id == 1){                                     
                }else{                                       
                    $statecoordinatorid = DB::table('user_tracks')->select('user_id')->where('state_id',$state_Id->state_id)->first();                    
                    DB::table('tab_training_status_history')->insert(
                        ['tab_status_id' => $trainingstatus->id, 'user_id' => $trainingstatus->user_id, 'status' => '1', 'reportingmanager_id' => $statecoordinatorid->user_id, 'role_id' => '3','action_on'=>$Carbondate,'created_at'=>$Carbondate]
                    ); 
                }
                DB::table('tab_training_status_history')->insert(
                    ['tab_status_id' => $trainingstatus->id, 'user_id' => $trainingstatus->user_id, 'status' => '1', 'reportingmanager_id' => $trainingstatus->reportingmanager_id, 'role_id' => '4','action_on'=>$Carbondate,'created_at'=>$Carbondate]
                );
                
            }else{
                $office_niu_sdu_coe_id = DB::table('user_details')->where('user_id', $trainingstatus->user_id)->select('office_id')->first();
                $office_niu_sdu_coe = DB::table('master_niu_sdu_coe')->where('location_id',$office_niu_sdu_coe_id->office_id)->first();
                $state_coordinatorid = DB::table('user_tracks')->select('user_id')->where('state_id',$stateId)->first();
                    if(isset($office_niu_sdu_coe)){
                        DB::table('tab_training_status')->where('id',$trainingstatus->id)->update([
                            'crt_id' => $trainingstatus->crt_id,
                            'user_id' => $trainingstatus->user_id,
                            'status' => '3',
                            'reportingmanager_id' => $coordinatorid->id,
                            'role_id' => '2',
                            'updated_at' => $Carbondate,
                        ]); 
                DB::table('tab_training_status_history')->insert(
                    ['tab_status_id' => $trainingstatus->id, 'user_id' => $trainingstatus->user_id, 'status' => '1', 'reportingmanager_id' => $trainingstatus->reportingmanager_id, 'role_id' => '4','action_on'=>$Carbondate,'created_at'=>$Carbondate]
                );
                DB::table('tab_training_status_history')->insert(
                    ['tab_status_id' => $trainingstatus->id, 'user_id' => $trainingstatus->user_id, 'status' => '1', 'reportingmanager_id' => $state_coordinatorid->user_id, 'role_id' => '3','action_on'=>$Carbondate,'created_at'=>$Carbondate]
                );
                    }else{
                // Approve state reporting officer
                $countTab=Tabtrainingstatus::wherein('role_id',[3,4])->where('status',4)
                ->where('reportingmanager_id',$state_coordinatorid->user_id)
                ->whereHas('trainings', function($query) {
                    $query->where('lastnominne', '>', Carbon::now());
                })
                ->groupBy('reportingmanager_id')->count(); 
                DB::table('tab_training_status')->where('id',$trainingstatus->id)->update([
                    'crt_id' => $trainingstatus->crt_id,
                    'user_id' => $trainingstatus->user_id,
                    'status' => '4',
                    'reportingmanager_id' => $state_coordinatorid->user_id,
                    'role_id' => '3',
                    'updated_at' => $Carbondate,
                ]);    

                DB::table('tab_training_status_history')->insert(
                    ['tab_status_id' => $trainingstatus->id, 'user_id' => $trainingstatus->user_id, 'status' => '1', 'reportingmanager_id' => $trainingstatus->reportingmanager_id, 'role_id' => '4','action_on'=>$Carbondate,'created_at'=>$Carbondate]
                );

                     ///  send mail to reporting officer 
                if($countTab ==0){
                    $candidate_name= User::where('id',$trainingstatus->user_id)->select(DB::raw("CONCAT(users.first_name, ' ', users.last_name,'(',users.emp_code,')') AS user_name"))->first();
                    $content=view('backend.trainings.mail.nominationMail',['candidate_name'=>$candidate_name->user_name])->render();
                       $reporting_email=User::findOrFail($state_coordinatorid->user_id);
                       Mail::to($reporting_email->email)
                     // ->cc($cc)
                     ->send(new MailReportingOfficer($content));
                 } 
                }

            }
       
        return back();
       
    }


    public function allApproved(Request $request, $vals)
    {
        $idset = array();
        $response = array();
      
        $idset = explode(",", $vals);
        
        foreach ($idset as $id) {
           $mergevalue= sscanf($id, '%d-%d');
           $id=$mergevalue[0];
        
           $mainwaitval=$mergevalue[1];
          
          $userid = Auth::user()->id;
            $user_email = Auth::user()->email;
            $status = 1;
            $data = Carbon::now('Asia/Calcutta');
            $crtmail = array();

            $crtmail = DB::table('tab_training_status')
                ->join('crttrainings', 'crttrainings.id', '=', 'tab_training_status.crt_id')
                ->join('users', 'users.id', '=', 'tab_training_status.reportingmanager_id')
                ->where('tab_training_status.id', $id)
                ->select('tab_training_status.user_id', 'tab_training_status.nominate_date', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.last_approval', 'crttrainings.mode_of_training', 'users.first_name', 'users.last_name')
                ->first();
            
            /* For Office Location */
            $officeLocation = 1;
            if (isset(auth()->user()->id)) {
                $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
                if (count($user) > 0) {
                    $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                    $officeLocation = $location[0]->parent_office_id;
                    $stateId = $location[0]->state_id;
                }
            }
            if ($officeLocation == 0) {
                $admintype = 2;
            } else {
                $admintype = 3;
            }

           
            $locations = DB::table('user_details')
                ->join('locations', 'locations.id', '=', 'user_details.office_id')
                ->join('states', 'states.id', '=', 'locations.state_id')
                ->where('user_details.user_id', $crtmail->user_id)
                ->select('states.state', 'states.id')->first();


            $usertrack_city_admin = DB::table('users')
                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'locations.id', '=', 'user_details.office_id')
                ->where('users.is_admin', '1')
                ->where('locations.state_id', $locations->id)
                ->where('active', 1)
                ->select('users.id', 'users.email')->first();

           
            $crt = DB::table('tab_training_status')
                ->join('crttrainings', 'tab_training_status.crt_id', 'crttrainings.id')
                ->where('tab_training_status.id', $id)
                ->select('crttrainings.training_for', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.id', 'tab_training_status.user_id', 'tab_training_status.nominate_date', 'tab_training_status.crt_id', 'crttrainings.created_by')->first();
                
           
            $nominateDate = $crt->nominate_date;

            if ($crt->training_for == "State") {
                if ($officeLocation != 0 && auth()->user()->is_admin != 1 && !auth()->user()->isAdmin()) {

                    $status = 1;

                    $crtstate = DB::table('crttrainings')
                        ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
                        ->select('crt_nomination_office.office_id')
                        ->where('crttrainings.id', $crt->crt_id)->first();

                    $stateAdmin = $usertrack_city_admin;

                    $tabst = DB::table('tab_training_status')->where('id', '=', $id)->select('reportingmanager_id')->first();

                    $user  = DB::table('users')
                        ->select('users.first_name', 'users.last_name', 'users.email')
                        ->where('id', $crt->user_id)
                        ->get();
                    foreach ($user as $value) {
                        $emailid = $value->email;
                        $contactName = $value->first_name . " " . $value->last_name;
                    }

                    if ($crtmail->mode_of_training == "1") {
                        $mode = "Online";
                    } else {
                        $mode = "Classroom";
                    }

                    $newadmintype = 3;

                    DB::table('tab_training_status')->where('id', $id)
                        ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => '3', 'reportingmanager_id' => $stateAdmin->id, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);


                    DB::table('tab_training_status_history')->insert(
                        ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => auth()->user()->id, 'action_on' => $data]
                    );




                    $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program submitted by you on " . date("d-m-Y", strtotime($crtmail->nominate_date)) . ". Your training request has been <b>approved</b> by your reporting officer.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><p>Training Status : Approved</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";



                    $data = array(
                        'name' => $contactName,
                        'applicant_email' => $emailid,
                        'state_email' => $stateAdmin->email,
                        'user_email' => $user_email,
                        'content' => $m
                    );

                    Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
                        $message->to($data['state_email'])->subject('Status of request for nomination in training program');
                        $message->cc($data['user_email']);
                        $message->cc($data['applicant_email']);
                        $message->from("vidya.kosh@nic.in");
                    });
                } else {

                    $getStatus = DB::table('tab_training_status')
                        ->where('crt_id', $crt->id)
                        ->where('user_id', $crt->user_id)
                        ->select('id')
                        ->first();
                    $id = $getStatus->id;

                    $reportingStatus = DB::table('tab_training_status_history')
                        ->where('tab_status_id', $id)
                        ->where('status', 1)
                        ->select('reportingmanager_id')
                        ->first();

                    $user_report_email  = DB::table('users')
                        ->select('email')
                        ->where('id', $reportingStatus->reportingmanager_id)
                        ->first();

                    $user  = DB::table('users')
                        ->select('users.first_name', 'users.last_name', 'users.email')
                        ->where('id', $crt->user_id)
                        ->get();

                    foreach ($user as $value) {
                        $emailid = $value->email;
                        $contactName = $value->first_name . " " . $value->last_name;
                    }

                    if ($crtmail->mode_of_training == "1") {
                        $mode = "Online";
                    } else {
                        $mode = "Classroom";
                    }
                    $newadmintype = 3;
                    DB::table('tab_training_status')->where('id', $id)
                        ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => 1, 'reportingmanager_id' => auth()->user()->id, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);

                    DB::table('tab_training_status_history')->insert(
                        ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => auth()->user()->id, 'action_on' => $data]
                    );


                    
                }
            } elseif ($crt->training_for == "PAN India") {

                if ($officeLocation != 0 && auth()->user()->is_admin != 1 && !auth()->user()->isAdmin()) {
                  
                    $useroffice = DB::table('users')->join('user_details', 'users.id', 'user_details.user_id')
                        ->where('users.id', $userid)->first();

                    $status = 1;
                    $crtstate = DB::table('crttrainings')
                        ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
                        ->select('crt_nomination_office.office_id')
                        ->where('crttrainings.id', $crt->crt_id)->first();

                    $stateAdmin = $usertrack_city_admin->id;
                    $stateAdmin_email = $usertrack_city_admin->email;
                   

                    $tabst = DB::table('tab_training_status')->where('id', '=', $id)->select('reportingmanager_id')->first();


                    //$stateAdmin->id;
                    $newadmintype = 3;
                    DB::table('tab_training_status')->where('id', $id)
                        ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => 3, 'reportingmanager_id' => $stateAdmin, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);

                    DB::table('tab_training_status_history')->insert(
                        ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => $tabst->reportingmanager_id, 'action_on' => $data]
                    );

                    $user  = DB::table('users')
                        ->select('users.first_name', 'users.last_name', 'users.email')
                        ->where('id', $crt->user_id)
                        ->get();

                    foreach ($user as $value) {
                        $emailid = $value->email;
                        $contactName = $value->first_name . " " . $value->last_name;
                    }

                    if ($crtmail->mode_of_training == "1") {
                        $mode = "Online";
                    } else {
                        $mode = "Classroom";
                    }

                    $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program duly forwarded by Reporting Officer(s).</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crtmail->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crtmail->start_date)) . " - " . date("d-m-Y", strtotime($crtmail->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Approval : " . date("d-m-Y", strtotime($crtmail->last_approval)) . "</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";

                    /*$m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program submitted by you on ".date("d-m-Y", strtotime($crtmail->nominate_date)).". Your training request has been <b>approved</b> by your state admin.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : ".$crtmail->title."</p><p>Training Duration : ".date("d-m-Y", strtotime($crtmail->start_date))." - ".date("d-m-Y", strtotime($crtmail->end_date))."</p><p>Mode Of Training : ".$mode."</p><p>Last Date Of Nomination : ".date("d-m-Y", strtotime($crtmail->lastnominne))."</p><p>Training Status : Approved</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";*/

                    $data = array(
                        'name' => $contactName,
                        'email' => $stateAdmin_email,
                        'user_email' => $user_email,
                        'applicant_email' => $emailid,
                        'content' => $m
                    );



                    Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
                        $message->to($data['email'])->subject('Status of request for nomination in training program');
                        $message->cc($data['user_email']);
                        $message->cc($data['applicant_email']);
                        $message->from("vidya.kosh@nic.in");
                    });
                } else {
                    

                    if ($officeLocation == 0 && auth()->user()->is_admin != 1) {
                       

                        $userid = auth()->user()->id;
                        $emp_code = auth()->user()->emp_code;

                        $user  = DB::table('users')
                            ->join('user_details', 'users.id', '=', 'user_details.user_id')
                            ->select('users.first_name', 'users.last_name', 'users.email')
                            ->where('users.id', $userid)
                            ->where('user_details.hod_id', $emp_code)
                            ->count();

                        if ($user > 0) {

                            $status = 1;
                            $headquarter = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('locations', 'locations.id', '=', 'user_details.office_id')
                                ->where('locations.parent_office_id', '0')
                                ->where('users.is_admin', '1')->where('users.id', $crt->created_by)
                                ->select('users.id', 'users.email')
                                ->first();

                            $headquarter_email = $headquarter->email;
                            $newadmintype = 2;
                            DB::table('tab_training_status')->where('id', $id)
                                ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => 3, 'reportingmanager_id' => $headquarter->id, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);

                            DB::table('tab_training_status_history')->insert(
                                ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => auth()->user()->id, 'action_on' => $data]
                            );

                            

                        } else {

                            $reportingmanagerid1 = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->select('user_details.reportingmanager_id')
                                ->where('users.id', $userid)
                                ->groupby('user_details.user_id')
                                ->first();
                            $reportingid1 = $reportingmanagerid1->reportingmanager_id;

                            $reportingmanagerid = DB::table('users')
                                ->where('users.emp_code', $reportingid1)
                                ->select('id')
                                ->first();
                            $reportingid = $reportingmanagerid->id;

                            $tabst = DB::table('tab_training_status')->where('id', '=', $id)->select('reportingmanager_id')->first();


                            $newadmintype = 3;
                            DB::table('tab_training_status')->where('id', $id)
                                ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => 3, 'reportingmanager_id' => $reportingid, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);

                            DB::table('tab_training_status_history')->insert(
                                ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => auth()->user()->id, 'action_on' => $data]
                            );


                            

                        }
                    } else {

                        
                        if ($officeLocation == 0 && auth()->user()->is_admin == 1) {
                          
                            $getStatus = DB::table('tab_training_status')
                                ->where('crt_id', $crt->id)
                                ->where('user_id', $crt->user_id)
                                ->select('id')
                                ->first();

                            $id = $getStatus->id;
                            $newadmintype = 2;
                            DB::table('tab_training_status')->where('id', $id)
                                ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => $status, 'reportingmanager_id' => auth()->user()->id, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);

                            DB::table('tab_training_status_history')->insert(
                                ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => auth()->user()->id, 'action_on' => $data]
                            );

                            
                        } else {
                            
                            $status = 1;
                            $headquarter = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('locations', 'locations.id', '=', 'user_details.office_id')
                                ->where('locations.parent_office_id', '0')->where('users.is_admin', '1')
                                ->where('users.id', $crt->created_by)
                                ->select('users.id', 'users.email')
                                ->first();

                            //  $headquarter_email = $headquarter->email;
                            $newadmintype = 2;
                            DB::table('tab_training_status')->where('id', $id)
                                ->update(['crt_id' => $crt->id, 'user_id' => $crt->user_id, 'status' => 3, 'category' => $mainwaitval, 'reportingmanager_id' => $headquarter->id, 'role_id' => $newadmintype, 'nominate_date' => $nominateDate, 'action_on' => $data]);

                            DB::table('tab_training_status_history')->insert(
                                ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => auth()->user()->id, 'action_on' => $data]
                            );

                            
                        }
                    }
                }
            } else {
              
                //dd('4021');
                // Condition run for head quarter 
                //employee ka reporting manger hoga to request wo approved karega us tym hamre pass ek training ka history table hai usme entry karte hai phir master table me hm training admin ki id nikal ke master table me update kar dete hai
                // ager hog/hod id user id hi padi hai to direct training approvel traing admin ko jati hai
                // a/c to jk sir traing flow share by 27-march-2020 by sudhir singh slack pe share kiya tha image formate me 

                $crt = DB::table('tab_training_status')->where('id', $id)->first();

                $crtid = $crt->crt_id;

                $reportid = $crt->reportingmanager_id;

                
                $user_s1 = DB::table('crttrainings')
                    ->where('crttrainings.id', $crtid)
                    ->select('crttrainings.created_by')
                    ->first();

                $crtcreated = $user_s1->created_by;

                $newadmintype = 2;
                if ($crtcreated == $reportid) {
                    DB::table('tab_training_status')
                        ->where('id', $id)
                        ->update(['status' => $status, 'role_id' => $newadmintype, 'action_on' => $data]);

                    DB::table('tab_training_status_history')->insert(
                        ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => $crt->reportingmanager_id, 'action_on' => $data]
                    );

                   
                } else {

                    $newadmintype = 2;


                    DB::table('tab_training_status')
                        ->where('id', $id)
                        ->update(['reportingmanager_id' => $crtcreated, 'role_id' => $newadmintype, 'status' => '3', 'action_on' => $data]);

                    $response = DB::table('tab_training_status_history')->insert(
                        ['tab_status_id' => $id, 'user_id' => $crt->user_id, 'role_id' => $admintype, 'status' => $status, 'reportingmanager_id' => $crt->reportingmanager_id, 'action_on' => $data]
                    );

                   

                }
            }
        }

        return json_encode($response);
        //return back();
    }

    public function allSelected(Request $request, $vals)
    {

        $id = array();
        $id = explode(",", $vals);

        $userid = Auth::user()->id;
        $status = 4;
        $data = Carbon::now('Asia/Calcutta');

        for ($i = 0; $i < count($id); $i++) {
            DB::table('tab_training_status')
                ->where('id', $id[$i])
                ->update(['status' => $status, 'reportingmanager_id' => $userid, 'action_on' => $data]);

         DB::table('tab_training_status_history')
                ->where('tab_status_id', $id[$i])
                ->update(['status' => $status, 'reportingmanager_id' => $userid, 'action_on' => $data]);      
        }

        //$response = "true";

        $response['error'] = false;
        $response['txt'] = "All Shortlisted Data Submit Successfully ";

        return $response;
    }

    public function allTrash(Request $request, $vals)
    {

        $id = array();
        $id = explode(",", $vals);

        $userid = Auth::user()->id;
        $date = Carbon::now('Asia/Calcutta');

        for ($i = 0; $i < count($id); $i++) {
         $data = DB::table('tab_training_status')->where('id', $id[$i])->first();
            DB::table('tab_training_status_trash')->insert([
                'crt_id' => $data->crt_id,
                'user_id'=> $data->user_id,
                'status'=> $data->status,
                'created_at' => $date,
                'created_by'=> $userid
            ]);
        
         DB::table('tab_training_status')->where('id', $id[$i])->delete();
         DB::table('tab_training_status_history')->where('tab_status_id', $id[$i])->delete();      
        
        }

        //$response = "true";

        $response['error'] = false;
        $response['txt'] = "All Trash Data Submit Successfully ";

        return $response;
    }

    public function alltrainingmap(Request $request, $vals)
    {

        $id = array();
        $id = explode(",", $vals);
        // $training_id = explode("?", $vals);
        $training_id = $request->input('training');
        $userid = Auth::user()->id;
        $status = 4;
        $status1 = 6;
        $data = Carbon::now('Asia/Calcutta');
        $tabtraining = DB::table('tab_training_status')->where('crt_id', $training_id)->count();
        if($tabtraining == '0'){
        for ($i = 0; $i < count($id); $i++) {
            $tab_status = DB::table('tab_training_status')->where('id', $id[$i])->first();
            $newtraining = DB::table('tab_training_status')
            ->insertGetId(['user_id'=>$tab_status->user_id,'role_id'=>$tab_status->role_id,'status' => $status, 'reportingmanager_id' => $userid, 'action_on' => $data,'crt_id'=>$training_id]);
           
        DB::table('tab_training_status_history')
                       ->insert(['tab_status_id'=>$newtraining,'role_id'=>$tab_status->role_id,'user_id'=>$tab_status->user_id,'status' => $status, 'reportingmanager_id' => $userid, 'action_on' => $data]);
         DB::table('tab_training_status')
                ->where('id', $id[$i])
                ->update(['status' => $status1, 'reportingmanager_id' => $userid, 'action_on' => $data]);
         DB::table('tab_training_status_history')
                ->where('tab_status_id', $id[$i])
                ->update(['status' => $status1, 'reportingmanager_id' => $userid, 'action_on' => $data]);      
        }

    }else{
        for ($i = 0; $i < count($id); $i++) {
            DB::table('tab_training_status')
                ->where('id', $id[$i])
                ->where('crt_id', $training_id)
                ->update(['status' => $status, 'reportingmanager_id' => $userid, 'action_on' => $data]);

         DB::table('tab_training_status_history')
                ->where('tab_status_id', $id[$i])
                ->update(['status' => $status, 'reportingmanager_id' => $userid, 'action_on' => $data]);      
        }

    }
        
    $response['error'] = false;
        $response['txt'] = "All Shortlisted Data Submit Successfully ";

        return $response;

        // $response = "true";

        // return json_encode($response);
    }

    public function selected(Request $request)
    {
        $id = $request->input('approvals');
        $status = 4;
        $userid = Auth::user()->id;
        $data = Carbon::now('Asia/Calcutta');

        DB::table('tab_training_status')
            ->where('id', $id)
            ->update(['status' => $status, 'reportingmanager_id' => $userid, 'action_on' => $data]);
        
            DB::table('tab_training_status_history')
            ->where('tab_status_id', $id)
            ->update(['status' => $status, 'reportingmanager_id' => $userid, 'action_on' => $data]);

        return back();
    }

    public function withdraw(Request $request)
    {
        // $withdraw_status = $request->withdraw_status;
        // $withdraw_reason = $request->withdraw_reason;
        $id = $request->id;

        $id = explode(",", $id);
        
       
        
       
        $status = 5;
        $userid = Auth::user()->id;
        $data = Carbon::now('Asia/Calcutta');
        foreach ($id as $id) {
        // for ($i = 0; $i < count($id); $i++) {
            $mergevalue = sscanf($id, '%d--%d ---%d ----%d -----%d -%d -%d');
            
            $id = $mergevalue[0];
            $withdraw_status = $mergevalue[1]; 
            $withdraw_reason = $mergevalue[2];
            $withdraw_mode = $mergevalue[3];
            $withdraw_date_y = $mergevalue[4];
            $withdraw_date_m = $mergevalue[5];
            $withdraw_date_d = $mergevalue[6]; 
            $withdraw_date = $withdraw_date_d.'-'.$withdraw_date_m.'-'.$withdraw_date_y; 
           
        DB::table('tab_training_status')
            ->where('id', $id)
            ->update(['status' => $status, 'reportingmanager_id' => $userid, 'action_on' => $data, 'withdraw_status' => $withdraw_status, 'withdraw_reason' => $withdraw_reason, 'withdraw_mode' => $withdraw_mode, 'withdraw_date' => $withdraw_date]);

        DB::table('tab_training_status_history')
            ->where('tab_status_id', $id)
            ->update(['status' => $status, 'action_on' => $data,'reportingmanager_id' => $userid,]);
            }

            $response['error'] = false;
        $response['txt'] = "User Withdrawn Successfully ";

        return $response;

        // $response = "true";

        // return json_encode($response);
    }

    public function reject(Request $request)
    {
        $id = $request->input('approvals');
        $status = 2;
        $userid = Auth::user()->id;
        $data = Carbon::now('Asia/Calcutta');

        DB::table('tab_training_status')
            ->where('id', $id)
            ->update(['status' => $status, 'reportingmanager_id' => $userid, 'action_on' => $data]);
        
            DB::table('tab_training_status_history')
            ->where('tab_status_id', $id)
            ->update(['status' => $status, 'reportingmanager_id' => $userid, 'action_on' => $data]);

        return back();
    }

    public function allReject(Request $request, $vals)
    {
        $id = array();
        $id = explode(",", $vals);

        $userid = Auth::user()->id;
        $status = 2;
        $data = Carbon::now('Asia/Calcutta');
        $crts = DB::table('tab_training_status')
            ->join('crttrainings', 'crttrainings.id', '=', 'tab_training_status.crt_id')
            ->join('users', 'users.id', '=', 'tab_training_status.reportingmanager_id')
            ->whereIn('tab_training_status.id', $id)
            ->select('tab_training_status.user_id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'crttrainings.mode_of_training', 'users.first_name', 'users.last_name')
            ->get();

        for ($i = 0; $i < count($id); $i++) {
            DB::table('tab_training_status')
                ->where('id', $id[$i])
                ->update(['status' => $status, 'reportingmanager_id' => $userid, 'action_on' => $data]);
            
            DB::table('tab_training_status_history')
                ->where('tab_status_id', $id[$i])
                ->update(['status' => $status, 'reportingmanager_id' => $userid, 'action_on' => $data]);      
        }


        $response['error'] = false;
        $response['txt'] = "All Waitlisted Data Submit Successfully ";

        return $response;

        // $response = "true";

        // return json_encode($response);
    }

    public function allstatereject(Request $request, $vals)
    {
        $id = array();
        $id = explode(",", $vals);
       
        $userid = Auth::user()->id;
        $status = 5;
        $role_id = 3;
        $data = Carbon::now('Asia/Calcutta');
        
        $crts = DB::table('tab_training_status')
            ->join('crttrainings', 'crttrainings.id', '=', 'tab_training_status.crt_id')
            ->join('users', 'users.id', '=', 'tab_training_status.reportingmanager_id')
            ->whereIn('tab_training_status.id', $id)
            ->select('tab_training_status.user_id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'crttrainings.mode_of_training', 'users.first_name', 'users.last_name')
            ->get();

        for ($i = 0; $i < count($id); $i++) {
            $tab_user_id  = DB::table('tab_training_status')->select('user_id')->where('id', $id[$i])->first();  
          DB::table('tab_training_status')
                ->where('id', $id[$i])
                ->update(['status' => $status, 'reportingmanager_id' => $userid, 'action_on' => $data,'updated_at'=> $data]);
               
                DB::table('tab_training_status_history')
                ->insert(['tab_status_id' => $id[$i], 'user_id'=> $tab_user_id->user_id, 'status' => $status, 'reportingmanager_id' => $userid,'role_id'=>$role_id, 'action_on' => $data,'updated_at'=> $data]);  
            // DB::table('tab_training_status_history')
            //     ->where('tab_status_id', $id[$i])
            //     ->insert(['status' => $status, 'reportingmanager_id' => $userid,'role_id'=>$role_id, 'action_on' => $data,'updated_at'=> $data]);      
        }


        $response['error'] = false;
        $response['txt'] = "All Waitlisted Data Submit Successfully ";
        return $response;
        
    }


    // public function reject(Request $request)
    // {
    //     $id = $request->input('approvals');

    //     $userid = Auth::user()->id;
    //     $status = 2;
    //     $data = Carbon::now('Asia/Calcutta');
    //     $crt = DB::table('tab_training_status')
    //         ->join('crttrainings', 'crttrainings.id', '=', 'tab_training_status.crt_id')
    //         ->join('users', 'users.id', '=', 'tab_training_status.reportingmanager_id')
    //         ->where('tab_training_status.id', $id)
    //         ->select('tab_training_status.user_id', 'tab_training_status.nominate_date', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'users.first_name', 'users.last_name', 'crttrainings.mode_of_training')
    //         ->first();

    //     DB::table('tab_training_status')
    //         ->where('id', $id)
    //         ->update(['status' => $status, 'action_on' => $data]);

    //     $user  = DB::table('users')
    //         ->select('users.first_name', 'users.last_name', 'users.email')
    //         ->where('id', $crt->user_id)
    //         ->get();



    //     foreach ($user as $value) {
    //         $emailid = $value->email;
    //         $contactName = $value->first_name . " " . $value->last_name;
    //     }

    //     if ($crt->mode_of_training == "1") {
    //         $mode = "Online";
    //     } else {
    //         $mode = "Classroom";
    //     }


    //     $m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program submitted by you on " . date("d-m-Y", strtotime($crt->nominate_date)) . ". Your training request has been <b>rejected</b> by your officer.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : " . $crt->title . "</p><p>Training Duration : " . date("d-m-Y", strtotime($crt->start_date)) . " - " . date("d-m-Y", strtotime($crt->end_date)) . "</p><p>Mode Of Training : " . $mode . "</p><p>Last Date Of Nomination : " . date("d-m-Y", strtotime($crt->lastnominne)) . "</p><p>Training Status : Rejected</p><br><br><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";

    //     /*$m="<p>Your training request has been <b>Rejected</b> by <b>".$crt->first_name." ".$crt->last_name."</b>.</p>
    //                          <p><b>Training Name : </b>".$crt->title."</p>
    //                          <p><b>Training Duration : </b>".date("d-m-Y", strtotime($crt->start_date))." - ".date("d-m-Y", strtotime($crt->end_date))."</p>
    //                          <p><b>Last Date For Nomination : </b>".date("d-m-Y", strtotime($crt->lastnominne))."</p>";*/
    //     $data = array(
    //         'name' => $contactName,
    //         'email' => $emailid,
    //         'content' => $m
    //     );

    //     // Mail::send('backend.email.feedbackemail', $data, function($message) use ($data)
    //     // {
    //     //     $message->to($data['email'])->subject( 'Status of request for nomination in training program' );
    //     //     $message->from("vidya.kosh@nic.in");
    //     // });
    //     return back();
    // }


    // public function allReject(Request $request, $vals)
    // {
    //     $id = array();
    //     $id = explode(",", $vals);

    //     $userid = Auth::user()->id;
    //     $status = 2;
    //     $data = Carbon::now('Asia/Calcutta');
    //     $crts = DB::table('tab_training_status')
    //         ->join('crttrainings', 'crttrainings.id', '=', 'tab_training_status.crt_id')
    //         ->join('users', 'users.id', '=', 'tab_training_status.reportingmanager_id')
    //         ->whereIn('tab_training_status.id', $id)
    //         ->select('tab_training_status.user_id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'crttrainings.mode_of_training', 'users.first_name', 'users.last_name')
    //         ->get();

    //     for ($i = 0; $i < count($id); $i++) {
    //         DB::table('tab_training_status')
    //             ->where('id', $id[$i])
    //             ->update(['status' => $status, 'action_on' => $data]);
    //     }
    //     // foreach ($crts as $crt) {
    //     // $user  = DB::table('users')
    //     //         ->select('users.first_name','users.last_name','users.email')
    //     //         ->where('id',$crt->user_id)
    //     //         ->get();


    //     // foreach ($user as $value) {
    //     //     $emailid=$value->email; 
    //     //     $contactName=$value->first_name." ".$value->last_name; 
    //     // }

    //     // if($crt->mode_of_training=="1"){
    //     //     $mode = "Online";
    //     // }else{
    //     //     $mode = "Classroom";
    //     // }

    //     /*$m = "<p>Sir/Ma'm</p><p>Kindly check request for nomination in training program submitted by you on (DATE). Your training request has been <b>rejected</b> by your reporting officer.</p><br><p>The details of above mentioned training program are given below:</p><p>Training Program : ".$crt->title."</p><p>Training Duration : ".date("d-m-Y", strtotime($crt->start_date))." - ".date("d-m-Y", strtotime($crt->end_date))."</p><p>Mode Of Training : ".$mode."</p><p>Last Date Of Nomination : ".date("d-m-Y", strtotime($crt->lastnominne))."</p><p>Training Status : Rejected</p><p>With Regards</p><p>Vidyakosh Team</p><p>vidya.kosh@nic.in</p><p>IP: 5256/5939</p>";*/

    //     // $m="<p>Your training request has been <b>Rejected</b> by <b>".$crt->first_name." ".$crt->last_name."</b>.</p>
    //     //     <p><b>Training Name : </b>".$crt->title."</p>
    //     //     <p><b>Training Duration : </b>".date("d-m-Y", strtotime($crt->start_date))." - ".date("d-m-Y", strtotime($crt->end_date))."</p>
    //     //     <p><b>Last Date For Nomination : </b>".date("d-m-Y", strtotime($crt->lastnominne))."</p>";
    //     // $data = array(
    //     //     'name'=>$contactName, 
    //     //     'email'=>$emailid,
    //     //     'content' => $m
    //     // );


    //     // Mail::send('backend.email.feedbackemail', $data, function($message) use ($data)
    //     // {
    //     //     $message->to($data['email'])->subject( 'Status of request for nomination in training program' );
    //     //     $message->from("vidya.kosh@nic.in");
    //     // });

    //     // if(Mail::failures()){
    //     //     $response = "false";
    //     // }else{
    //     // 	$response = "true";
    //     // }
    //     $response = "true";
    //     //   } 
    //     return json_encode($response);
    //     //return back();
    // }


    public function training_attended()
    {


        $crtid = array();
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();
        if (count($year) > 0) {
            $yearId = $year[0]->id;
        } else {
            $yearId = '';
        }
        $training_attended  = DB::table('crttrainings')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
            ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
            ->join('users', 'users.id', '=', 'attendances_history.user_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('user_details as udttab', 'attendances_history.user_id', '=', 'udttab.user_id')
            ->join('designations', 'udttab.designation_id', '=', 'designations.id')
            ->where('user_details.reportingmanager_id', $studentid)
            ->where('crttrainings.status', 1)
            ->where('crttrainings.year_id', $yearId)
            ->where('crttrainings.department_id', $departmentid)
            ->whereDate('crttrainings.lastnominne', '<=', Carbon::now())
            ->select('crttrainings.id', 'crttrainings.description', 'crttrainings.start_date', 'categories.name as trainingcategory', 'users.emp_code', 'crttrainings.end_date', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS name"), 'crttrainings.start_date as start_date', 'crttrainings.end_date as end_date', 'crttrainings.lastnominne as lastnominne', 'crttrainings.title as title', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'designations.designation as dname', 'crttrainings.mode_of_training')
            ->groupby('crttrainings.id')->groupby('user_details.user_id')->groupby('udttab.user_id')->get();

        $trainingArr = array();
        $cnt = 0;
        foreach ($training_attended as $key => $value) {
            $trArr = array();
            $trArr['id'] = $value->id;
            $trArr['name'] = $value->name;
            $trArr['empcode'] = $value->emp_code;
            $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . ' - ' . date("d-m-Y", strtotime($value->end_date));
            $trArr['lastnominne'] = date("d-m-Y", strtotime($value->lastnominne));
            $trArr['title'] = $value->title;
            $trArr['description'] = $value->description;
            $trArr['trainingcategory'] = $value->trainingcategory;
            $trArr['dname'] = $value->dname;
            $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
            $trArr['mode_of_training'] = $modeofname->name;
            // if ($value->mode_of_training == "0") {
            //     $trArr['mode_of_training'] = "Classroom-Non Residency";
            // }else if($value->mode_of_training == "3"){
            //     $trArr['mode_of_training'] = "Classroom-Residency";
            // } else {
            //     $trArr['mode_of_training'] = "Online";
            // }

            $trArr['venue'] = $value->address;
            if ($value->training_for == "PAN India") {
                $trArr['training_for'] = "PAN India";
            } elseif ($value->training_for == "Head Quarter") {
                $trArr['training_for'] = "Head Quarter";
            } elseif ($value->training_for == "State") {
                $trArr['training_for'] = "State";
            }
            if ($value->parent_office_id == 0) {
                $trArr['parent_office_id'] = "Head Quarter";
            } else {
                $trArr['parent_office_id'] = "State";
            }
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $training_attended = collect($trainingArr);

        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'desc')->pluck('year', 'id');
        return view('backend.trainings.training_attended', compact('training_attended', 'year', 'yearData'));
    }

public function training_attended_ajax(Request $request)
    {
        $yearid = (int)$request->year_id;

        $crtid = array();
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $training_attended= DB::table('users')
        ->join('user_details','users.emp_code','user_details.reportingmanager_id')
                        ->join('attendances_history','attendances_history.user_id','user_details.user_id')
                        ->join('users as emp','user_details.user_id','emp.id')
                        ->join('attendances','attendances_history.attendance_id','attendances.id')
                        ->join('crttrainings','crttrainings.id','attendances.training_id')
                        ->join('locations','locations.id','user_details.office_id')
                        ->join('venues','venues.id','crttrainings.venue_id')
                        ->join('categories','categories.id','crttrainings.category_id')
                        ->where('users.id',$studentid)
                        ->where('crttrainings.year_id', $yearid)
                        ->where('crttrainings.department_id', $departmentid)
                        ->whereDate('crttrainings.lastnominne', '<=', Carbon::now())
                        ->where('attendances_history.present', 1)
                        ->select('emp.first_name','emp.last_name', 'emp.emp_code', 'crttrainings.title', 'crttrainings.year_id', 'crttrainings.start_date', 'crttrainings.end_date','crttrainings.lastnominne', 'crttrainings.description','crttrainings.mode_of_training', 'crttrainings.training_for','categories.name as trainingcategory' ,'locations.parent_office_id', 'venues.address' )
                        ->groupBy('attendances.training_id')
                        ->get();

        //dd($training_attended);
        
        $trainingArr = array();
        $cnt = 0;
        foreach ($training_attended as $key => $value) {
            $trArr = array();
            $trArr['id'] = $key+1;
            $trArr['name'] = $value->first_name.' '.$value->last_name;
            $trArr['empcode'] = $value->emp_code;
            $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . ' - ' . date("d-m-Y", strtotime($value->end_date));
            $trArr['lastnominne'] = date("d-m-Y", strtotime($value->lastnominne));
            $trArr['title'] = $value->title;
            $trArr['description'] = $value->description;
            $trArr['trainingcategory'] = $value->trainingcategory;
            $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
            $trArr['mode_of_training'] = $modeofname->name;
            // if ($value->mode_of_training == "0") {
            //     $trArr['mode_of_training'] = "Classroom-Non Residency";
            // }else if($value->mode_of_training == "3"){
            //     $trArr['mode_of_training'] = "Classroom-Residency";
            // } else {
            //     $trArr['mode_of_training'] = "Online";
            // }

            $trArr['venue'] = $value->address;
            if ($value->training_for == "PAN India") {
                $trArr['training_for'] = "PAN India";
            } elseif ($value->training_for == "Head Quarter") {
                $trArr['training_for'] = "Head Quarter";
            } elseif ($value->training_for == "State") {
                $trArr['training_for'] = "State";
            }
            if($value->marks != null){
                $trArr['marks']=$value->marks->marks_obtained;     
            }else{
                $trArr['marks']='__';
            }
            if ($value->parent_office_id == 0) {
                $trArr['parent_office_id'] = "Head Quarter";
            } else {
                $trArr['parent_office_id'] = "State";
            }
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $training_attended = collect($trainingArr);

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'desc')->pluck('year', 'id');


        return json_encode(array('data' => $training_attended));
    }

    public function training_attended_ajax_list(Request $request)
    {
        $yearid = (int)$request->year_id;
       
        $crtid = array();
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $training_attended = DB::table('users')
            ->join('user_details', 'users.emp_code', 'user_details.reportingmanager_id')
            ->join('attendances_history', 'attendances_history.user_id', 'user_details.user_id')
            ->join('users as emp', 'user_details.user_id', 'emp.id')
            ->join('attendances', 'attendances_history.attendance_id', 'attendances.id')
            ->join('crttrainings', 'crttrainings.id', 'attendances.training_id')
            ->join('locations', 'locations.id', 'user_details.office_id')
            ->join('venues', 'venues.id', 'crttrainings.venue_id')
            ->join('categories', 'categories.id', 'crttrainings.category_id')
            ->where('users.id', $studentid)
            ->where('crttrainings.year_id', $yearid)
            ->where('crttrainings.department_id', $departmentid)
            ->whereDate('crttrainings.lastnominne', '<=', Carbon::now())
            ->where('attendances_history.present', 1)
            ->select('emp.first_name', 'emp.last_name', 'emp.emp_code', 'crttrainings.title', 'crttrainings.year_id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'crttrainings.description', 'crttrainings.mode_of_training', 'crttrainings.training_for', 'categories.name as trainingcategory', 'locations.parent_office_id', 'venues.address')
            ->groupBy('attendances.training_id')
            ->get();

       

        $trainingArr = array();
        $cnt = 0;
        foreach ($training_attended as $key => $value) {
            $trArr = array();
            $trArr['id'] = $key + 1;
            $trArr['name'] = $value->first_name . ' ' . $value->last_name;
            $trArr['empcode'] = $value->emp_code;
            $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . ' - ' . date("d-m-Y", strtotime($value->end_date));
            $trArr['lastnominne'] = date("d-m-Y", strtotime($value->lastnominne));
            $trArr['title'] = $value->title;
            $trArr['description'] = $value->description;
            $trArr['trainingcategory'] = $value->trainingcategory;

            $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
            $trArr['mode_of_training'] = $modeofname->name;
            
            // if ($value->mode_of_training == "0") {
            //     $trArr['mode_of_training'] = "Classroom-Non Residency";
            // }else if($value->mode_of_training == "3"){
            //     $trArr['mode_of_training'] = "Classroom-Residency";
            // } else {
            //     $trArr['mode_of_training'] = "Online";
            // }

            $trArr['venue'] = $value->address;
            if ($value->training_for == "PAN India") {
                $trArr['training_for'] = "PAN India";
            } elseif ($value->training_for == "Head Quarter") {
                $trArr['training_for'] = "Head Quarter";
            } elseif ($value->training_for == "State") {
                $trArr['training_for'] = "State";
            }
            if ($value->parent_office_id == 0) {
                $trArr['parent_office_id'] = "Head Quarter";
            } else {
                $trArr['parent_office_id'] = "State";
            }
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $training_attended = collect($trainingArr);

        return DataTables::of($training_attended)
        ->addIndexColumn()
        ->rawColumns([])
            ->make();

        // $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();
        // $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'desc')->pluck('year', 'id');


       // return json_encode(array('data' => $training_attended));
    }

    public function attended()
    {

        $userid = Auth::user()->id;
        //dd($userid);
        $users = DB::table('users')
            ->join('attendances_history', 'attendances_history.user_id', '=', 'users.id')
            ->where('users.id', $userid)
            ->where('attendances_history.present', 1)
            ->selectRaw('users.first_name as first_name')
            ->first();

        $crtid = array();
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();
        if (count($year) > 0) {
            $yearId = $year[0]->id;
        } else {
            $yearId = '';
        }

        $attended_training  = Crttraining::
            join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            //->join('tab_training_status','tab_training_status.crt_id','=','crttrainings.id')
            ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
            ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
            ->join('users', 'attendances_history.user_id', '=', 'users.id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('years','crttrainings.year_id','years.id')
            //->join('users as us1','tab_training_status.reportingmanager_id','=','us1.id')
            //->join('user_details as udttab','tab_training_status.user_id', '=', 'udttab.user_id')
            //->join('designations', 'udttab.designation_id','=','designations.id')
            //->join('user_details as udt1','tab_training_status.reportingmanager_id','=','udt1.user_id')
            //->join('emp_user_function','udt1.organisationaldept_role','=','emp_user_function.empcode')
            //->join('department_role','emp_user_function.function_as','=','department_role.role_name')
            ->where('crttrainings.department_id', $departmentid)
            //->whereDate('crttrainings.end_date', '<', Carbon::now())
            ->where('crttrainings.status', 1)
            ->where('years.current_year',1 )
            ->where('attendances_history.user_id', $userid)
            ->where('attendances_history.present', 1)
            //->select('crttrainings.id','crttrainings.start_date','crttrainings.end_date','crttrainings.title','venues.address AS venue','crttrainings.end_date','locations.parent_office_id','crttrainings.training_for','categories.name as trainingcategory','crttrainings.description as desc',DB::raw("CONCAT(users.first_name,' ',users.last_name) AS employee_name"),'users.emp_code as empcode','crttrainings.start_date','crttrainings.end_date','tab_training_status.action_on as acton',DB::raw("CONCAT(us1.first_name,' ',us1.last_name) AS fname"),'designations.designation as dname','department_role.role_name as rname','crttrainings.mode_of_training')
            ->select('crttrainings.id', 'attendances_history.id as attendances_hid','crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.title', 'venues.address AS venue', 'crttrainings.end_date', 'crttrainings.training_for', 'locations.parent_office_id', 'categories.name as trainingcategory', 'crttrainings.description as desc', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS employee_name"), 'users.emp_code as empcode', 'crttrainings.mode_of_training', 'attendances_history.certificate')
            ->groupby('attendances.training_id')->get();    
        
        $trainingArr = array();
        $cnt = 0;
        foreach ($attended_training as $key => $value) {
            $trArr = array();
            $trArr['id'] = $value->id;
            $trArr['title'] = $value->title;
            $trArr['venue'] = $value->venue;
            $trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));
            $trArr['trainingcategory'] = $value->trainingcategory;
            $trArr['desc'] = $value->desc;
            //  $trArr['empcode'] = $value->empcode;
            //  $trArr['employee_name'] = $value->employee_name;
            $trArr['start_date'] = date("d-m-Y", strtotime($value->start_date));
            $trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));
            $trArr['acton'] = ""; //date("d-m-Y", strtotime($value->acton));
            $trArr['fname'] = ""; //$value->fname;
            $trArr['dname'] = ""; //$value->dname;
            $trArr['rname'] = ""; //$value->rname;
            $trArr['attendance_id'] = $value->attendances_hid;

            if (isset($value->certificate)) {
                $trArr['certificate'] = $value->certificate;
            } else {
                $trArr['certificate'] = "";
            }
            $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
            $trArr['mode_of_training'] = $modeofname->name;
            if ($value->training_for == "PAN India") {
                $trArr['training_for'] = "PAN India";
            } elseif ($value->training_for == "Head Quarter") {
                $trArr['training_for'] = "Head Quarter";
            } elseif ($value->training_for == "State") {
                $trArr['training_for'] = "State";
            }
            if ($value->parent_office_id == 0) {
                $trArr['parent_office_id'] = "Head Quarter";
            } else {
                $trArr['parent_office_id'] = "State";
            }
            
            $marksupload = DB::table('marks_upload')->where('crtid',$value->id)->where('userid',$userid)->first();
            if($marksupload != null){
            $trArr['testmarks'] = $marksupload->marks_obtained."/".$marksupload->total_marks;
            }else{
                $trArr['testmarks'] = "--";
            }
            
            if($value->groupphoto != null || isset($value->groupphoto)){
            //   $url=route('admin.traininggroupphoto.document', ['groupphoto'=>$value->groupphoto->id]);
              
                // $trArr['group_photo'] =  '<a href="'.$url.'" class="btn btn-primary view-draft" data-url=""  target="_blank">View Photo</a>';
                $trArr['group_photo'] =  view('backend.trainings.partials.groupPhoto', ['groupphoto'=>$value->groupphoto->id])->render();
            }else{
                $trArr['group_photo']='__';
            } 
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $attended_training = collect($trainingArr);
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'desc')->pluck('year', 'id');
        return view('backend.trainings.attended_training', compact('attended_training', 'users', 'year', 'yearData'));
    }
    public function upload_certi(Request $request)
    {
        if (!$request->file('certificate')) {
            return back()->with('emperror', "Please add certificate.");
        }
        $certificate = $request->file('certificate');

        $attendance_id = base64_decode($request->attendance_id);
        $filename = "";
        if ($certificate->getClientOriginalExtension() != "pdf") {
            return back()->with('emperror', "Please attach training materials in pdf format only.");
        }
        $filename = "";
        if ($certificate->getClientOriginalName()) {
            $filename = time() . '-' . $certificate->getClientOriginalName();
            // $size = $file->getSize() / 1024;  
            $path = public_path() . '/storage/uploads/training_certificates/' . base64_decode($request->crt_id) . '/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            $done = $certificate->move($path, $filename);
        }

        if ($done) {
            DB::table('attendances_history')
                ->where('id', $attendance_id)
                ->update(['certificate' => $filename]);
            return back()->with('success', "Certificate Updated!");
        }
    }

    public function attended_ajax(Request $request)
    {
        $yearid = $request->year_id;
        $userid = Auth::user()->id;
       
        $crtid = array();
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        $attended_training  = Crttraining::
            join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')            
            ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
            ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
            ->join('users', 'attendances_history.user_id', '=', 'users.id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')         
            ->where('crttrainings.department_id', $departmentid)
            ->whereDate('crttrainings.end_date', '<', Carbon::now())
            ->where('crttrainings.year_id', $yearid)
            ->where('crttrainings.status', 1)
            ->where('attendances_history.user_id', $userid)            
            ->select('crttrainings.id', 'attendances_history.id as attendances_hid', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.title', 'venues.address AS venue', 'crttrainings.end_date', 'crttrainings.training_for', 'locations.parent_office_id', 'categories.name as trainingcategory', 'crttrainings.description as desc', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS employee_name"), 'users.emp_code as empcode', 'crttrainings.mode_of_training')
            ->groupby('attendances.training_id', 'attendances_history.user_id')->get();
                           
        $trainingArr = array();
        $cnt = 0;
        foreach ($attended_training as $key => $value) {
            $trArr = array();
            $trArr['id'] = $value->id;
            $trArr['title'] = $value->title;
            $trArr['venue'] = $value->venue;
            $trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));
            $trArr['trainingcategory'] = $value->trainingcategory;
            $trArr['desc'] = $value->desc;
            $trArr['empcode'] = $value->empcode;
            $trArr['employee_name'] = $value->employee_name;
            $trArr['start_date'] = date("d-m-Y", strtotime($value->start_date));
            $trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));
            $trArr['acton'] = ""; //date("d-m-Y", strtotime($value->acton));
            $trArr['fname'] = ""; //$value->fname;
            $trArr['dname'] = ""; //$value->dname;
            $trArr['rname'] = ""; //$value->rname;
            $trArr['attendance_id'] = $value->attendances_hid;

            if (isset($value->certificate)) {
                $trArr['certificate'] = $value->certificate;
            } else {
                $trArr['certificate'] = "";
            }

            $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
            $trArr['mode_of_training'] = $modeofname->name;

            // if ($value->mode_of_training == "0") {
            //     $trArr['mode_of_training'] = "Classroom-Non Residency";
            // }else if($value->mode_of_training == "3"){
            //     $trArr['mode_of_training'] = "Classroom-Residency";
            // } else {
            //     $trArr['mode_of_training'] = "Online";
            // }
            if ($value->training_for == "PAN India") {
                $trArr['training_for'] = "PAN India";
            } elseif ($value->training_for == "Head Quarter") {
                $trArr['training_for'] = "Head Quarter";
            } elseif ($value->training_for == "State") {
                $trArr['training_for'] = "State";
            }
            if ($value->parent_office_id == 0) {
                $trArr['parent_office_id'] = "Head Quarter";
            } else {
                $trArr['parent_office_id'] = "State";
            }
            
            if($value->marks != null){
                $trArr['marks']=$value->marks->marks_obtained.'/'.$value->marks->total_marks;     
            }else{
                $trArr['marks']='__';
            }
            if($value->groupphoto != null){
                $trArr['group_photo'] =  ' <a href="'.route('admin.traininggroupphoto.document', ['groupphoto'=>$value->groupphoto->id]).'" class="btn btn-primary view-draft" data-url=""  target="_blank">View Photo</a>';
            }else{
                $trArr['group_photo']='__';
            }  
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $attended_training = collect($trainingArr);
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();
        return json_encode(array('data' => $attended_training));
    }

    public function feedback()
    {
        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;


        $feedbacks = Feedback::where('department_id', $departmentid)->where('login_user_id', $studentid)->pluck('training_id');

        $attendance  = DB::table('crttrainings')
            ->join('office_order', 'crttrainings.id', '=', 'office_order.training_id')
            ->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->whereDate('crttrainings.end_date', '<=', Carbon::now('Asia/Calcutta'))
            ->where('crttrainings.feedback', 'yes')
            ->where('final_office_order_user.user_id', $studentid)
            ->where('final_office_order_user.action', '1')

            ->whereNotIn('crttrainings.id', $feedbacks)
            ->where('crttrainings.department_id', $departmentid)
            ->select('crttrainings.title', 'crttrainings.id', 'crttrainings.department_id', 'crttrainings.mode_of_training')
            ->get();

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();

        return view('backend.trainings.feedback', compact('attendance', 'year'));
    }



    public function notificationFeedback($id)
    {
        $training_id = $id;

        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;
        /*$training_id_arr = array();  
        $feedbacks = Feedback::where('department_id', $departmentid)->where('login_user_id', $studentid)->pluck('training_id');
        if ($feedbacks) {
            foreach ($feedbacks as $feedback) {
                $training_id_arr[] = $feedback;
            }
        }
        
        $trainingid = array();
        $stdid = array();
        $stdid =  $studentdetail->department_id;
        $feedbacks  = Feedback::whereNotIn('login_user_id', [$stdid])->get();
        foreach ($feedbacks as $feedbacksdata){
             $trainingid[] =  $feedbacksdata->training_id;
        }*/
        $feedbacks = Feedback::where('department_id', $departmentid)->where('login_user_id', $studentid)->pluck('training_id');

        $attendance  = DB::table('crttrainings')
            ->join('office_order', 'crttrainings.id', '=', 'office_order.training_id')
            ->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
            ->where('crttrainings.department_id', $departmentid)
            ->whereDate('crttrainings.end_date', '>=', Carbon::now('Asia/Calcutta'))
            ->where('crttrainings.feedback', 'yes')
            ->where('final_office_order_user.user_id', $studentid)
            ->where('final_office_order_user.action', '1')
            ->whereNotIn('crttrainings.id', $feedbacks)
            ->select('crttrainings.title', 'crttrainings.id', 'crttrainings.department_id', 'crttrainings.mode_of_training')
            ->get();

        $attendancedatas = DB::table('crttrainings')->select('title', 'id', 'mode_of_training')
            ->where('id', $training_id)->where('status', '1')->get();

        return view('backend.trainings.notificationfdbk', compact('attendance', 'training_id', 'attendancedatas'));
    }

    public function viewTrainingFeeback()
    {
        if (isset(auth()->user()->id)) {
            if (auth()->user()->is_admin != 1) {
                return abort(401);
            }
        }
        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;

        $training_id_arr = array();
        $feedbacks = Feedback::where('department_id', $departmentid)->where('login_user_id', $studentid)->pluck('training_id');
        if ($feedbacks) {
            foreach ($feedbacks as $feedback) {
                $training_id_arr[] = $feedback;
            }
        }

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();

        $stateadmin = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('users.id', $studentid)->where('users.is_admin', '1')
            ->where('locations.parent_office_id', '!=', 0)->groupby('user_details.user_id')->count();
        $usertrack = DB::table('users')->join('user_tracks', 'users.id', '=', 'user_tracks.user_id')->select('user_tracks.track_id')->where('users.id', $studentid)->first();


        if ($stateadmin > 0) {
            $attendance  = DB::table('crttrainings')
                ->join('tab_training_status', 'crttrainings.id', '=', 'tab_training_status.crt_id')
                ->where('crttrainings.department_id', $departmentid)
                ->whereDate('crttrainings.end_date', '<=', Carbon::now('Asia/Calcutta'))
                ->where('crttrainings.feedback', 'yes')
                ->where('crttrainings.training_for', 'State')
                ->select('crttrainings.title', 'crttrainings.id', 'crttrainings.department_id')
                ->groupby('crttrainings.id')
                ->get();
        } else {
            $attendance  = DB::table('crttrainings')
                ->join('tab_training_status', 'crttrainings.id', '=', 'tab_training_status.crt_id')
                ->where('crttrainings.department_id', $departmentid)
                ->whereDate('crttrainings.end_date', '<=', Carbon::now('Asia/Calcutta'))
                ->where('crttrainings.feedback', 'yes')
                ->select('crttrainings.title', 'crttrainings.id', 'crttrainings.department_id')
                ->whereNotIn('training_for', ['State'])
                ->groupby('crttrainings.id')
                ->get();
        }

        $years = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();
        return view('backend.trainings.training-feedback', compact('attendance', 'year', 'years'));
    }

    public function viewTrainingFeedback($year)
    {
        $departmentChangeArr = array();

        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;

        $training_id_arr = array();
        $feedbacks = Feedback::where('department_id', $departmentid)->where('login_user_id', $studentid)->pluck('training_id');
        if ($feedbacks) {
            foreach ($feedbacks as $feedback) {
                $training_id_arr[] = $feedback;
            }
        }

        $stateadmin = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('users.id', $studentid)->where('users.is_admin', '1')
            ->where('locations.parent_office_id', '!=', 0)->groupby('user_details.user_id')->count();

        $usertrack = DB::table('users')->join('user_tracks', 'users.id', '=', 'user_tracks.user_id')->select('user_tracks.track_id')->where('users.id', $studentid)->first();



        if ($stateadmin > 0) {
            $attendance  = DB::table('crttrainings')
                ->join('tab_training_status', 'crttrainings.id', '=', 'tab_training_status.crt_id')
                ->where('crttrainings.department_id', $departmentid)
                ->whereDate('crttrainings.end_date', '<=', Carbon::now('Asia/Calcutta'))
                ->where('crttrainings.feedback', 'yes')
                ->where('crttrainings.training_for', 'State')
                ->where('crttrainings.year_id', $year)
                ->select('crttrainings.title', 'crttrainings.id')
                ->groupby('crttrainings.id')
                ->pluck('crttrainings.title', 'crttrainings.id');
        } else {
            $attendance  = DB::table('crttrainings')
                ->join('tab_training_status', 'crttrainings.id', '=', 'tab_training_status.crt_id')
                ->where('crttrainings.department_id', $departmentid)
                ->whereDate('crttrainings.end_date', '<=', Carbon::now('Asia/Calcutta'))
                ->where('crttrainings.feedback', 'yes')
                ->select('crttrainings.title', 'crttrainings.id')
                ->whereNotIn('training_for', ['State'])
                ->where('crttrainings.year_id', $year)
                ->groupby('crttrainings.id')
                ->pluck('crttrainings.title', 'crttrainings.id');
        }

        $departmentChangeArr['attendance'] = $attendance;
        return json_encode($departmentChangeArr);
    }


    public function viewTrainingFeedbackData(Request $request)
    {
        $id = $request->input('training_id');

        $trainings  = DB::table('crttrainings')
            ->join('final_office_order_user', 'final_office_order_user.trainingid', '=', 'crttrainings.id')
            ->select(DB::raw("get_feedback_user_count_by_training(final_office_order_user.trainingid) as tparticipant"), 'final_office_order_user.trainingid as id')
            ->where('final_office_order_user.trainingid', $id)
            ->where('crttrainings.feedback', 'Yes')
            ->groupby('crttrainings.id')->get();


        $columns = array(

            0 => 'tparticipant',
            1 => 'feedback',
            2 => 'notfeedback',
        );

        $totalData = count($trainings);
        $totalFiltered = $totalData;

        $data = array();
        $i = "1";
        if (!empty($trainings)) {

            foreach ($trainings as $val) {
                $feedback=0;
                $feedback = DB::table("feedbacks")->where('training_id', $id)->count();
                $feedback  += DB::table("training_feedback")->where('crt_id',$id)->groupBy('user_id')->select('*')->get()->count();
                $notfeedback = $val->tparticipant - $feedback;

                $nestedData['tparticipant'] = "&emsp;<a class='btn btn-warning' style='color:#fff' id='" . $val->id . "' onclick='javascript:totol_user(this);' data_id='" . $val->id . "' >" . $val->tparticipant . "</a>";
                $nestedData['feedback'] = "&emsp;<a  class='btn btn-success' style='color:#fff' id='" . $val->id . "' onclick='javascript:feedback_user(this);' data_id1='" . $val->id . "' >" . $feedback . "</a>";
                $nestedData['notfeedback'] = "&emsp;<a class='btn btn-danger' style='color:#fff' id='" . $val->id . "' onclick='javascript:not_feedback_user(this);' data_id='" . $val->id . "' >" . $notfeedback . "</a>";
                $data[] = $nestedData;
                $i++;
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        echo json_encode($json_data);
    }

    public function getFeedbackData($id)
    {

        $trainings  = DB::table('feedbacks')
            ->join('users', 'feedbacks.login_user_id', '=', 'users.id')
            ->join('user_details', 'user_details.user_id', '=', 'users.id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('crttrainings', 'feedbacks.training_id', '=', 'crttrainings.id')
            ->where('feedbacks.id', $id)->select('feedbacks.*', 'users.*', 'user_details.*', 'locations.*', 'designations.*', 'crttrainings.*', DB::raw("DATE_FORMAT(crttrainings.start_date,'%d-%m-%Y') as startdate,DATE_FORMAT(crttrainings.end_date,'%d-%m-%Y') as enddate "))
            ->get();

        return json_encode($trainings, TRUE);
    }

    public function totalFeedbackUser(Request $request, $id)
    {

        $trainings  = DB::table('final_office_order_user')
            ->join('users', 'final_office_order_user.user_id', '=', 'users.id')
            ->join('user_details', 'user_details.user_id', '=', 'users.id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')

            ->select('users.first_name', 'users.last_name', 'users.email', 'designations.designation', 'final_office_order_user.id')
            ->where('final_office_order_user.trainingid', $id)->get();


        $columns = array(

            0 => 'sno',
            1 => 'name',
            2 => 'designation',
            3 => 'email',
        );

        $totalData = count($trainings);
        $totalFiltered = $totalData;

        $data = array();
        $i = "1";
        if (!empty($trainings)) {

            foreach ($trainings as $val) {
                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->first_name . " " . $val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['email'] = $val->email;

                $data[] = $nestedData;
                $i++;
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        echo json_encode($json_data);
    }

    public function FeedbackUser(Request $request, $id)
    {

        $trainings  = DB::table('feedbacks')
            ->join('users', 'feedbacks.login_user_id', '=', 'users.id')
            ->join('user_details', 'user_details.user_id', '=', 'users.id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->select('users.first_name', 'users.last_name', 'users.email', 'designations.designation', 'feedbacks.id as id')
            ->where('feedbacks.training_id', $id)->groupby('id')
            //->orderBy('id', 'desc')
            ->get();

        $newfeedbacktrainings=DB::table('training_feedback')
        ->join('users', 'training_feedback.user_id', '=', 'users.id')
        ->join('user_details', 'user_details.user_id', '=', 'users.id')
        ->join('designations', 'user_details.designation_id', '=', 'designations.id')
       ->select('users.first_name', 'users.last_name', 'users.email', 'designations.designation', 'training_feedback.user_id', 'training_feedback.id as id')
        ->where('training_feedback.crt_id', $id)->groupby('training_feedback.user_id')//->groupby('id')
       // ->orderBy('id', 'desc')
        ->get();

        $crt=DB::table('crttrainings')->where('id',$id)->first();
        


        $columns = array(

            0 => 'sno',
            1 => 'name',
            2 => 'designation',
            3 => 'email',
            4 => 'feedback',
        );

        $totalData = count($trainings);
        $totalFiltered = $totalData;

        $data = array();
        $i = "1";
        if (!empty($newfeedbacktrainings)) {

            foreach ($newfeedbacktrainings as $val) {
                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->first_name . " " . $val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['email'] = $val->email;
                $nestedData['feedback'] = "&emsp;<a class='btn btn-info' style='color:#fff' crt='".$id."_".$val->user_id."' id='" . $val->id . "'  trtitle='".$crt->title."' trdate='".date('d-m-Y',strtotime($crt->start_date)).' to '.date('d-m-Y',strtotime($crt->end_date))."'  crt='".$id."' onclick='javascript: user_feedback(this);' data_id='0' >View Feedback</a>";
                $data[] = $nestedData;
                $i++;
            }
        }if (!empty($trainings)) {
            foreach ($trainings as $val) {
                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->first_name . " " . $val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['email'] = $val->email;
                $nestedData['feedback'] = "&emsp;<a class='btn btn-info' style='color:#fff'  id='" . $val->id . "' onclick='javascript: user_feedback(this);' data_id='" . $val->id . "' >View Feedback</a>";
                $data[] = $nestedData;
                $i++;
            }

        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        echo json_encode($json_data);
    }

    public function notFeedbackUser(Request $request, $id)
    {

        $nottrainings  = DB::table('feedbacks')->where('feedbacks.training_id', $id)->get();
        $notftrainings  = DB::table('training_feedback')->where('training_feedback.crt_id', $id)->get();
        $userid = array();
        foreach ($nottrainings as $value) {
            $userid[] = $value->login_user_id;
        }
        foreach ($notftrainings as $value) {
            $userid[] = $value->user_id;
        }

        
        $trainings  = DB::table('final_office_order_user')
            ->join('users', 'final_office_order_user.user_id', '=', 'users.id')
            ->join('user_details', 'user_details.user_id', '=', 'users.id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')

            ->select('users.first_name', 'users.id', 'users.last_name', 'users.email', 'designations.designation')
            ->where('final_office_order_user.trainingid', $id)->whereNotIn('users.id', $userid)->groupby('user_details.user_id')->get();

        $columns = array(

            0 => 'sno',
            1 => 'name',
            2 => 'designation',
            3 => 'email',
            4 => 'feedback',
        );

        $totalData = count($trainings);
        $totalFiltered = $totalData;

        $data = array();
        $i = "1";
        if (!empty($trainings)) {

            foreach ($trainings as $val) {
                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->first_name . " " . $val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['email'] = $val->email;
                $nestedData['feedback'] = "&emsp;<a class='btn btn-info' style='color:#fff' id='" . $val->id . "' onclick='javascript: user_id(this);' data_id='" . $val->id . "' >Send Notification</a>";
                $data[] = $nestedData;
                $i++;
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        echo json_encode($json_data);
    }

    public function emailFeedbackUser($userid)
    {
        $user  = DB::table('users')
            ->select('users.first_name', 'users.last_name', 'users.email')
            ->where('id', $userid)
            ->get();

        foreach ($user as $value) {
            $emailid = $value->email;
            $contactName = $value->first_name . " " . $value->last_name;
        }
        $m = "Your training feedback has been pending.So please submit your feedback.";
        $data = array(
            'name' => $contactName,
            'email' => $emailid,
            'content' => $m
        );

        $email =
            Mail::send('backend.email.feedbackemail', $data, function ($message) use ($data) {
                $message->to($data['email'])->subject('E-learning Feedback Is Pending');
            });

        return json_encode($email);
    }

    public function view(Request $request)
    {
        if (!is_array($request->input('trainings'))) {
            $id =  $request->input('trainings');
        } else {
            session()->flash('error', "You try a wrong format!");
            return back();
        }

        $crttrainings = DB::table('crttrainings')
            ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->leftjoin('departments', 'crttrainings.department_id', '=', 'departments.id')
            ->leftjoin('tracks', 'crttrainings.track_id', '=', 'tracks.id')
            ->leftjoin('categories', 'crttrainings.category_id', '=', 'categories.id')
            ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
            ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
            ->leftjoin('cities', 'crttrainings.city_id', '=', 'cities.id')
            ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->leftjoin('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->leftjoin('institute_industry', 'crttrainings.corinst_id', '=', 'institute_industry.id')
            ->where('crttrainings.id', $id)
            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date as startdate', 'crttrainings.end_date as enddate', 'crttrainings.lastnominne as nominationdate', 'departments.department_name', 'tracks.name as trackname', 'categories.name as categoryname', 'years.name as yearname', 'states.state as statename', 'cities.city as cityname', 'venues.address as venu', 'designations.designation as designationname', 'crttrainings.title as title', 'crttrainings.description as description', 'crttrainings.corempcode as coordinatecode', 'institute_industry.name as coordinateid', 'crttrainings.resourceempcode as resourceempcode', 'institute_industry.name as resourceinstituteid', 'crttrainings.timing as timing')
            ->orderBy('crttrainings.id', 'desc')->limit('1')->get();

        return view('backend.trainings.training_view', compact('crttrainings'));
    }

    public function attendance()
    {
        $isHQAdmin = DB::table('user_tracks')->where('user_id', auth()->user()->id)->count();

        if (isset(auth()->user()->id)) {

            if ($isHQAdmin > 0) {
            } else {
                if (auth()->user()->is_admin != 1) {
                    return abort(401);
                }
            }
        }

        //$userid = Auth::user()->id;
        //$users = User::where('id', $userid)->first();
        $crtid = array();
        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;

        //$studentid = auth()->user()->id;
        $stateadmin = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('users.id', $studentid)->where('users.is_admin', '1')
            ->where('locations.parent_office_id', '!=', 0)->groupby('user_details.user_id')->count();

        if ($stateadmin > 0) {
            $attendance = DB::table('office_order_user')
                ->join('office_orders', 'office_order_user.office_order_id', '=', 'office_orders.id')
                ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
                ->join('office_order_logs','office_order_logs.office_order_id','=','office_orders.id')               
                ->leftjoin('attendances', 'office_orders.training_id', '=', 'attendances.training_id')
                //->join('corrigendums', 'office_order_user.office_order_id', '=', 'corrigendums.office_order_id')
                ->select('office_order_user.id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.id', 'crttrainings.title')
                ->where('crttrainings.status', '1')
                ->where('office_order_logs.final_submit', 1)
                ->where('crttrainings.department_id', $departmentid)
                ->where('crttrainings.training_for', 'State')
                // ->whereDate('crttrainings.start_date','<=',Date('Y-m-d'))
                ->whereNull('attendances.training_id')
                ->groupby('crttrainings.id')
                //->groupby('user_details.user_id')
                ->orderBy('crttrainings.start_date', 'desc')
                ->get();
        } else {

            $attendance = DB::table('office_order_user')
            ->join('office_orders', 'office_order_user.office_order_id', '=', 'office_orders.id')
            ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
            ->join('office_order_logs','office_order_logs.office_order_id','=','office_orders.id')           
            ->leftjoin('attendances', 'office_orders.training_id', '=', 'attendances.training_id')
            //->join('corrigendums', 'office_order_user.office_order_id', '=', 'corrigendums.office_order_id')
            ->select('office_order_user.id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.id', 'crttrainings.title')
            ->where('crttrainings.status', 1)
            ->where('office_order_logs.final_submit', 1)
            ->where('crttrainings.department_id', $departmentid)
            // ->whereDate('crttrainings.start_date','<=',Date('Y-m-d'))
            ->whereNotIn('crttrainings.training_for', ['State'])
            ->whereNull('attendances.training_id')
            ->groupby('crttrainings.id')
            ->orderBy('crttrainings.start_date', 'desc')
            ->get();
        }

        
        $student = "";
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();
        $geturl = 'attendance';
        return view('backend.trainings.addattendance', compact('geturl', 'attendance', 'student', 'departmentid', 'year'));
    }

    // public function attendance()
    // {
    //     $isHQAdmin = DB::table('user_tracks')->where('user_id', auth()->user()->id)->count();

    //     if (isset(auth()->user()->id)) {

    //         if ($isHQAdmin > 0) {
    //         } else {
    //             if (auth()->user()->is_admin != 1) {
    //                 return abort(401);
    //             }
    //         }
    //     }

    //     $userid = Auth::user()->id;
    //     $users = User::where('id', $userid)->first();
    //     $crtid = array();
    //     $studentid = auth()->user()->id;
    //     $studentdetail = Userdetail::where('user_id', $studentid)->first();
    //     $departmentid = $studentdetail->department_id;

    //     $studentid = auth()->user()->id;
    //     $stateadmin = DB::table('users')
    //         ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //         ->join('locations', 'locations.id', '=', 'user_details.office_id')
    //         ->where('users.id', $studentid)->where('users.is_admin', '1')
    //         ->where('locations.parent_office_id', '!=', 0)->groupby('user_details.user_id')->count();

    //     if ($stateadmin > 0) {
    //         $attendance = DB::table('final_office_order_user')
    //             ->join('crttrainings', 'final_office_order_user.trainingid', '=', 'crttrainings.id')
    //             ->join('users', 'final_office_order_user.user_id', '=', 'users.id')
    //             ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //             ->join('designations', 'user_details.designation_id', '=', 'designations.id')
    //             ->select('final_office_order_user.id', 'users.first_name', 'users.id as user_id', 'designations.designation', 'designations.id as designation_id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.id', 'crttrainings.title')->where('crttrainings.status', '1')->where('crttrainings.department_id', $departmentid)
    //             ->where('crttrainings.training_for', 'State')->groupby('crttrainings.id')->groupby('user_details.user_id')->get();
    //     } else {

    //         $attendance = DB::table('final_office_order_user')
    //             ->join('crttrainings', 'final_office_order_user.trainingid', '=', 'crttrainings.id')
    //             ->join('users', 'final_office_order_user.user_id', '=', 'users.id')
    //             ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //             ->join('designations', 'user_details.designation_id', '=', 'designations.id')
    //             ->select('final_office_order_user.id', 'users.first_name', 'users.id as user_id', 'designations.designation', 'designations.id as designation_id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.id', 'crttrainings.title')->where('crttrainings.status', '1')->where('crttrainings.department_id', $departmentid)
    //             ->whereNotIn('crttrainings.training_for', ['State'])->groupby('crttrainings.id')->get();
    //     }

    //     $student = "";
    //     $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();

    //     return view('backend.trainings.addattendance', compact('attendance', 'student', 'departmentid', 'year'));
    // }

    public function attendancemarked()
    {
        $isHQAdmin = DB::table('user_tracks')->where('user_id', auth()->user()->id)->count();

        if (isset(auth()->user()->id)) {

            if ($isHQAdmin > 0) {
            } else {
                if (auth()->user()->is_admin != 1) {
                    return abort(401);
                }
            }
        }

        
        $crtid = array();
        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;

        
        $stateadmin = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('users.id', $studentid)->where('users.is_admin', '1')
            ->where('locations.parent_office_id', '!=', 0)->groupby('user_details.user_id')->count();

        if ($stateadmin > 0) {
            $attendance = DB::table('office_order_user')
                ->join('office_orders', 'office_order_user.office_order_id', '=', 'office_orders.id')
                ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')                
                ->join('attendances', 'office_orders.training_id', '=', 'attendances.training_id')               
                ->select('office_order_user.id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.id', 'crttrainings.title')
                ->where('crttrainings.status', '1')
                ->where('crttrainings.department_id', $departmentid)
                ->where('crttrainings.training_for', 'State')
                ->where('attendances.status','=','1')
                ->groupby('crttrainings.id')
                // ->groupby('user_details.user_id')
                ->orderBy('crttrainings.start_date', 'desc')
                ->get();
        } else {

            $attendance = DB::table('office_order_user')
                ->join('office_orders', 'office_order_user.office_order_id', '=', 'office_orders.id')
                ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
                ->join('attendances', 'office_orders.training_id', '=', 'attendances.training_id')
                ->select('office_order_user.id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.id', 'crttrainings.title')
                ->where('crttrainings.status', '1')
                ->where('crttrainings.department_id', $departmentid)
                ->whereNotIn('crttrainings.training_for', ['State'])
                ->where('attendances.status','=','1')
                ->groupby('crttrainings.id')
                ->orderBy('crttrainings.start_date', 'desc')
                ->get();
        }
        
        $student = "";
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();
        $geturl = 'attendancemarked';
        return view('backend.trainings.addattendance', compact('geturl', 'attendance', 'student', 'departmentid', 'year'));
    }

    public function attendancedraft()
    {
        $isHQAdmin = DB::table('user_tracks')->where('user_id', auth()->user()->id)->count();

        if (isset(auth()->user()->id)) {

            if ($isHQAdmin > 0) {
            } else {
                if (auth()->user()->is_admin != 1) {
                    return abort(401);
                }
            }
        }

        
        $crtid = array();
        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;

        
        $stateadmin = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('users.id', $studentid)->where('users.is_admin', '1')
            ->where('locations.parent_office_id', '!=', 0)->groupby('user_details.user_id')->count();

        if ($stateadmin > 0) {
            $attendance = DB::table('office_order_user')
                ->join('office_orders', 'office_order_user.office_order_id', '=', 'office_orders.id')
                ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')                
                ->join('attendances', 'office_orders.training_id', '=', 'attendances.training_id')               
                ->select('office_order_user.id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.id', 'crttrainings.title')
                ->where('crttrainings.status', '1')
                ->where('crttrainings.department_id', $departmentid)
                ->where('crttrainings.training_for', 'State')
                ->where('attendances.status','=','0')
                ->groupby('crttrainings.id')
                // ->groupby('user_details.user_id')
                ->orderBy('crttrainings.start_date', 'desc')
                ->get();
        } else {

            $attendance = DB::table('office_order_user')
                ->join('office_orders', 'office_order_user.office_order_id', '=', 'office_orders.id')
                ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
                ->join('attendances', 'office_orders.training_id', '=', 'attendances.training_id')
                ->select('office_order_user.id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.id', 'crttrainings.title')
                ->where('crttrainings.status', '1')
                ->where('crttrainings.department_id', $departmentid)
                ->whereNotIn('crttrainings.training_for', ['State'])
                ->where('attendances.status','=','0')
                ->groupby('crttrainings.id')
                ->orderBy('crttrainings.start_date', 'desc')
                ->get();
        }
        $student = "";
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();
        $geturl = 'attendancedraft';
        return view('backend.trainings.addattendance', compact('geturl', 'attendance', 'student', 'departmentid', 'year'));
    }

    public function feedbacksave(StoreFeedbackRequest $request)
    {
        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;

        $feedback = Feedback::where('training_id', base64_decode($request->training_id))->where('login_user_id', auth()->user()->id)->count();

        if ($feedback > 0) {
            return Redirect::back()->withErrors(['', 'Training Feedback Already Submited!']);
        } else {

            $dataCourse = array(
                'login_user_id' => Auth::user()->id,
                'department_id' => $departmentid,
                'training_id' => base64_decode($request->training_id),
                'topic' => $request->topic,
                //'topic_rating' => $request->topic_rating,
                'faculties' => $request->faculties,
                //'faculties_rating' => $request->faculties_rating,
                'prospective' => $request->prospective,
                'structure' => $request->structure,
                'interaction' => $request->interaction,
                'venue' => $request->venue,
                'content' => $request->content,
                'arrangement' => $request->arrangement,
                //'location_rate' => $request->location_rate,
                'coordination' => $request->coordination,
                //'coordination_rating' => $request->coordination_rating,
                //'activities' => $request->activities,
                //'capability' => $request->capability,
                //'utilizing' => $request->utilizing,
                'suggestions' => $request->suggestions,
                //'overall_rating' => $request->overall_rating
            );

            //dd($request->login_user_id);
            //dd($request->request->add(['login_user_id' => base64_decode($request->login_user_id)]));
            //$feedbacks = Feedback::create($request->all());
            $feedbacks = Feedback::create($dataCourse);
            $feedbacks->save();
            Session::flash('message', "Your Feedback Saved Successfully!");
            //return $this->feedback();
            return Redirect::back();
        }
    }

    public function addDaily(Request $request)
    {

        $userfile = $request->file('file');
        $crtdate = $request->input('crtdate');
        if ($userfile->getClientOriginalName()) {

            function  csvToString($file, $delimiter)
            {
                $txt = array();
                if (($handle = fopen($file, 'r')) !== FALSE) {
                    $i = 0;
                    while (($lineArray = fgetcsv($handle, 4000, $delimiter, '"')) !== FALSE) {
                        for ($j = 0; $j < count($lineArray); $j++) {
                            //   $arr[$i][$j] = $lineArray[$j];
                            if (is_numeric($lineArray[$j])) {
                                array_push($txt, rtrim($lineArray[$j]));
                            }
                        }
                        $i++;
                    }
                    fclose($handle);
                }
                return $txt;
            }

            $dataString = csvToString($userfile, ',');
        }
        $useridArr = DB::table('users')->whereIn('emp_code', $dataString)->pluck('id')->toArray();
        $useridArr = json_decode(json_encode($useridArr));


        $response['dataString'] = $useridArr;
        $response['crtdate'] = $crtdate;

        return $response;
    }

    public function userattandence($id)
    {
        // $id = base64_decode($id);
        $reportingmanagerid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $reportingmanagerid)->first();
        $departmentid = $studentdetail->department_id;


        $students = DB::table('office_orders')
            ->join('office_order_user', 'office_orders.id', '=', 'office_order_user.office_order_id')
            ->join('users', 'office_order_user.user_id', '=', 'users.id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('designations', 'designations.id', '=', 'user_details.designation_id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('states', 'states.id', '=', 'locations.state_id')
            ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->select('users.first_name', 'users.last_name', 'users.emp_code', 'users.id as user_id', 'crttrainings.start_date as sdate', 'states.state', 'crttrainings.end_date as edate', 'crttrainings.mode_of_training', 'office_orders.training_id as crtid','venues.address as venue','crttrainings.title as training_name','designations.designation')
            ->where('office_orders.training_id', '=', $id)
            ->where('user_details.department_id', '=', $departmentid)
            ->groupby('office_order_user.user_id')
            ->groupby('user_details.user_id')
            ->orderby('users.emp_code')
            ->get();

           

        $lastcorrigendums =  DB::table('office_orders')
            ->join('corrigendums', 'corrigendums.office_order_id', '=', 'office_orders.id')
            ->join('corrigendum_logs','corrigendums.id','=','corrigendum_logs.corrigendum_id')
            ->select('corrigendums.id', 'corrigendums.office_order_id')
            ->where('office_orders.training_id', '=', $id)
            ->whereNotNull('corrigendums.template_action_status')
            ->where('corrigendum_logs.final_submit','=','1')
            ->get()->last();

        if ($lastcorrigendums != '') {

            $corrigendumuser = DB::table('office_orders')
                ->join('corrigendums', 'office_orders.id', '=', 'corrigendums.office_order_id')
                ->join('corrigendum_user', 'corrigendums.id', '=', 'corrigendum_user.corrigendum_id')
                ->join('users', 'corrigendum_user.user_id', '=', 'users.id')
                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('states', 'states.id', '=', 'locations.state_id')
                ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
                ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
                ->select('users.first_name', 'users.last_name', 'users.emp_code', 'users.id as user_id', 'crttrainings.start_date as sdate', 'states.state', 'crttrainings.end_date as edate', 'crttrainings.mode_of_training', 'office_orders.training_id as crtid','venues.address as venue','crttrainings.title as training_name','designations.designation')
                ->where('office_orders.training_id', '=', $id)
                ->where('user_details.department_id', '=', $departmentid)
                ->where('corrigendum_user.corrigendum_id', '=', $lastcorrigendums->id)
                ->groupby('corrigendum_user.user_id')
                ->groupby('user_details.user_id')
                ->orderby('users.emp_code')
                ->get();

            if (count($corrigendumuser) == '0') {
                $admins = $students->toArray();
            } else {
                $admins = $corrigendumuser->toArray();
            }
        } else {
            $admins = $students->toArray();
        }


        $result = array();
        foreach ($admins as $ids => $value) {
            $other = DB::table('attendances')->join('attendances_history', 'attendances_history.attendance_id', 'attendances.id')
                ->where('attendances_history.user_id', $value->user_id)
                ->where('attendances.training_id', $id)->pluck('attendances_history.present', 'attendances.attendence_date');
            $presentpm = DB::table('attendances')->join('attendances_history', 'attendances_history.attendance_id', 'attendances.id')
                ->where('attendances_history.user_id', $value->user_id)
                ->where('attendances.training_id', $id)->pluck('attendances_history.presentpm', 'attendances.attendence_date');    
           
            $result[$ids] = array(
                'mode_of_training' => $value->mode_of_training,
                'user_id'  => base64_encode($value->user_id),
                'empcode' => $value->emp_code,
                'state' => $value->state,
                'name' => $value->first_name . " " . $value->last_name,
                'sdate' => $value->sdate,
                'edate' => $value->edate,
                'others' =>$other,
                'presentpm' =>$presentpm,
                'venue' =>$value->venue,
                'training_name' =>$value->training_name,
                'designation' =>$value->designation
                
            );
        }
              
        
        return json_encode($result);
    }

    ///  export to csv Participants Detail
    public function participantsDetail(Crttraining $crtid)
    {
    
       
        $reportingmanagerid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $reportingmanagerid)->first();
        $departmentid = $studentdetail->department_id;


        $students = OfficeOrder::
            join('office_order_user', 'office_orders.id', '=', 'office_order_user.office_order_id')
            ->join('users', 'office_order_user.user_id', '=', 'users.id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('digital_user_details', 'users.emp_code', 'digital_user_details.empcode')
            ->join('states', 'states.id', '=', 'locations.state_id')
            ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
            ->select('users.first_name', 'users.last_name', 'users.emp_code','users.email', 'users.id as user_id', 'crttrainings.start_date as sdate', 'states.state', 'crttrainings.end_date as edate', 'crttrainings.mode_of_training', 'office_orders.training_id as crtid','digital_user_details.designation', 'digital_user_details.mobile')
            ->where('office_orders.training_id', '=', $crtid->id)
            ->where('user_details.department_id', '=', $departmentid)
            ->groupby('office_order_user.user_id')
            ->groupby('user_details.user_id')
            ->orderby('users.emp_code')
            ->get();

        $lastcorrigendums = OfficeOrder::
            join('corrigendums', 'corrigendums.office_order_id', '=', 'office_orders.id')
            ->join('corrigendum_logs','corrigendums.id','=','corrigendum_logs.corrigendum_id')
            ->select('corrigendums.id', 'corrigendums.office_order_id')
            ->where('office_orders.training_id', '=', $crtid->id)
            ->whereNotNull('corrigendums.template_action_status')
            ->where('corrigendum_logs.final_submit','=','1')
            ->get()->last();

        if ($lastcorrigendums != '') {

            $corrigendumuser = OfficeOrder::join('corrigendums', 'office_orders.id', '=', 'corrigendums.office_order_id')
                ->join('corrigendum_user', 'corrigendums.id', '=', 'corrigendum_user.corrigendum_id')
                ->join('users', 'corrigendum_user.user_id', '=', 'users.id')
                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('digital_user_details', 'users.emp_code', 'digital_user_details.empcode')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('states', 'states.id', '=', 'locations.state_id')
                ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
                ->select('users.first_name', 'users.last_name', 'users.emp_code','users.email', 'users.id as user_id', 'crttrainings.start_date as sdate', 'states.state', 'crttrainings.end_date as edate', 'crttrainings.mode_of_training', 'office_orders.training_id as crtid','digital_user_details.designation', 'digital_user_details.mobile')
                ->where('office_orders.training_id', '=', $crtid->id)
                ->where('user_details.department_id', '=', $departmentid)
                ->where('corrigendum_user.corrigendum_id', '=', $lastcorrigendums->id)
                ->groupby('corrigendum_user.user_id')
                ->groupby('user_details.user_id')
                ->orderby('users.emp_code')
                ->get();

            if (count($corrigendumuser) == 0) {
               
                $admins = $students;
            } else {
               
                $admins = $corrigendumuser;
            }
        } else {
           
            $admins = $students;
        }
        
            $result=[
                ['Training Name',$crtid->title,'Tier-'.$crtid->tier,'Batch-'.$crtid->batch],
                ['Venue',$crtid->venue->address],
               //  ['Duration',Carbon::create($crtid->start_date)->format('d-m-Y').' to '.Carbon::create($crtid->end_date)->format('d-m-Y')], //for PHP 7.4
                ['Duration',Carbon::create($crtid->start_date)->format('d-m-Y').' to '.Carbon::create($crtid->end_date)->format('d-m-Y')],
                ['Sl.No','Emp Code','Name', 'Designation','Email','Mobile','State'],
            ];
            $data=array();
            $srno=1;
       
            foreach($admins as $user){
            
                $data=[$srno,$user->emp_code,$user->last_name,$user->designation,$user->email,$user->mobile,$user->state];
                array_push($result,$data); 
                $srno++;
            }
            
    
          // Convert data to CSV format
          $csv = implode("\n", array_map(function ($row) {
            return implode(',', $row);
        }, $result));

        // Set the response headers for CSV download
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="Participants_List.csv"',
        ];

        return response($csv, 200, $headers);
         
    }

    public function userattandencedate($id)
    {
        $id = base64_decode($id);
        $reportingmanagerid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $reportingmanagerid)->first();
        $departmentid = $studentdetail->department_id;

        $studentsdate = DB::table('office_orders')
            ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
            ->select('crttrainings.start_date as sdate', 'crttrainings.end_date as edate', 'crttrainings.mode_of_training', 'office_order.training_id as crtid')
            ->where('office_orders.training_id', '=', $id)
            ->where('crttrainings.department_id', '=', $departmentid)
            ->groupby('crttrainings.id')
            ->get();

        return json_encode($studentsdate);
    }



    public function attendancesave(StoreAttendanceRequest $request)
    {
       
        $filename = '';
        $department_id = $request->department_id;
        $user_id = $request->user_id;
        $dateAr = $request->date;
        
        $attendance = $request->attendance;
        $name = $request->name;
        //   $training_att = $request->training_date;
        $uploadfile = $request->file('offattendance');

        $allfiles = $request->file('files');

        $arrfile = array();

        if (is_array($allfiles)) {
            foreach ($allfiles as $file) {
                $file_name = "";
                if ($file->getClientOriginalExtension() != "pdf") {
                    return back()->with('emperror', "Please attach training materials in pdf format only.");
                }
            }
        }
        if (is_array($allfiles)) {
            foreach ($allfiles as $k => $file) {
                $filename = "";
                if ($file->getClientOriginalName()) {
                    $file_name = time() . '-' . $file->getClientOriginalName();
                    // $size = $file->getSize() / 1024;

                    $path = public_path() . '/storage/uploads/training_certificates/' . base64_decode($request->training_id) . '/';
                    if (!file_exists($path)) {
                        mkdir($path, 0777, true);
                    }

                    $file->move($path, $file_name);
                    $arrfile[$k] = $file_name;
                }
                if (!$arrfile[$k]) {
                    $arrfile[$k] = '';
                }
            }
        }

        if (!empty($uploadfile)) {
            $filename1  = $uploadfile->getClientOriginalName();
            $name = explode('.', $filename1)[0];
            $name1 =  explode('.', $filename1)[1];
            $filename = $name . time() . '.' . $name1;
            $destination = 'attendance';
            $uploadfile->move($destination, $filename);
        }

        $userid = Auth::user()->id;

        $attendeeid = $request->attendeeid;       
        $attendeeidpm = $request->attendeeidpm;

         $att_type = $request->att_type;
        
      
      
        $trArray = array();
        
        $n = 0;
        //dump($user_id);
        if (is_array($user_id)) {
           
            foreach ($user_id as $user) {

                if (is_array($dateAr)) {
                    foreach ($dateAr as $date) {
                       
                        if (isset($attendeeid[$user][$date]) == '1' && isset($attendeeidpm[$user][$date]) == '1') {
                            $cert = '';
                            if (isset($arrfile[$user])) {
                                $cert = $arrfile[$user];
                            }
                            
                            $trArray[$n]['attendence_date'] = date('Y-m-d', strtotime($date));
                            $trArray[$n]['present'] = 1;
                            $trArray[$n]['presentpm'] = 1;
                            $trArray[$n]['certificate'] = $cert;
                            $trArray[$n]['user_id'] = base64_decode($user);
                            $n++;
                        }else if(isset($attendeeid[$user][$date]) == '1' && isset($attendeeidpm[$user][$date]) == '0'){
                            $cert = '';
                            if (isset($arrfile[$user])) {
                                $cert = $arrfile[$user];
                            }

                            $trArray[$n]['attendence_date'] = date('Y-m-d', strtotime($date));
                            $trArray[$n]['present'] = 1;
                            $trArray[$n]['presentpm'] = 0;
                            $trArray[$n]['certificate'] = $cert;
                            $trArray[$n]['user_id'] = base64_decode($user);
                            $n++;    

                        } else if(isset($attendeeid[$user][$date]) == '0' && isset($attendeeidpm[$user][$date]) == '1'){
                            $cert = '';
                            if (isset($arrfile[$user])) {
                                $cert = $arrfile[$user];
                            }

                            $trArray[$n]['attendence_date'] = date('Y-m-d', strtotime($date));
                            $trArray[$n]['present'] = 0;
                            $trArray[$n]['presentpm'] = 1;
                            $trArray[$n]['certificate'] = $cert;
                            $trArray[$n]['user_id'] = base64_decode($user);
                            $n++;
                        }else {
                            $cert = '';
                            if (isset($arrfile[$user])) {
                                $cert = $arrfile[$user];
                            }
                            $trArray[$n]['attendence_date'] = date('Y-m-d', strtotime($date));
                            $trArray[$n]['present'] = 0;
                            $trArray[$n]['presentpm'] = 0;
                            $trArray[$n]['certificate'] = $cert;
                            $trArray[$n]['user_id'] = base64_decode($user);
                            $n++;
                        }
                       
                    }
                }
            }
        }

              

        if (is_array($trArray)) {
            foreach ($trArray as $tr) {

                $attendances_history_id = DB::table('attendances')
                    ->join('attendances_history', 'attendances_history.attendance_id', 'attendances.id')
                    ->where('attendances.department_id', $department_id)
                    ->where('attendances.training_id',$request->training_id)
                    ->where('attendances.attendence_date', $tr['attendence_date'])
                    ->where('attendances_history.user_id', $tr['user_id'])
                    ->value('attendances_history.id');
                    
                if ($attendances_history_id > 0) {
                    DB::table('attendances_history')
                        ->where('id', $attendances_history_id)
                        ->update(
                            array(
                                'present' => $tr['present'],
                                'presentpm' => $tr['presentpm'],
                                 'certificate' => $tr['certificate'],
                            )
                        );
               DB::table('attendances')->where('department_id', $department_id)->where('training_id', $request->training_id)->update(['status' => $att_type]);         
                } else {
                    $attendances_id = DB::table('attendances')
                        ->where('attendances.department_id', $department_id)
                        ->where('attendances.training_id', $request->training_id)
                        ->where('attendances.attendence_date', $tr['attendence_date'])
                        ->value('attendances.id');
                    if (isset($attendances_id) && $attendances_id != "") {
                        DB::table('attendances_history')->insert(
                            array('attendance_id' => $attendances_id, 'present' => $tr['present'],'presentpm' => $tr['presentpm'], 'certificate' => $tr['certificate'], 'user_id' => trim($tr['user_id']))
                        );
                        DB::table('attendances')->where('department_id', $department_id)->where('training_id', $request->training_id)->update(['status' => $att_type]);     
                    } else {
                        $attendanceid = DB::table('attendances')->insertGetId(
                            array('department_id' => $department_id, 'training_id' => $request->training_id, 'created_by' => $userid, 'attendence_date' => $tr['attendence_date'], 'offattendance' => $filename,'status' => $att_type)
                        );
                        DB::table('attendances_history')->insert(
                            array('attendance_id' => $attendanceid, 'present' => $tr['present'], 'presentpm' => $tr['presentpm'], 'certificate' => $tr['certificate'], 'user_id' => trim($tr['user_id']))
                        );
                    }
                }
            }
        }

        return Redirect::back()->with('message', 'Attendance Added Successfully.');
    }
    
    public function attendancesave1(StoreAttendanceRequest $request)
    {
        $filename = '';
        $department_id = $request->department_id;
        $user_id = $request->user_id;

        $designation_id = $request->designation_id;
        $attendance = $request->attendance;
        $designation = $request->designation;
        $name = $request->name;
        $training_att = $request->training_date;
        $uploadfile = $request->file('offattendance');

        $allfiles = $request->file('files');

        $arrfile = array();

        if (is_array($allfiles)) {
            foreach ($allfiles as $file) {
                $file_name = "";
                if ($file->getClientOriginalExtension() != "pdf") {
                    return back()->with('emperror', "Please attach training materials in pdf format only.");
                }
            }
        }
        if (is_array($allfiles)) {
            foreach ($allfiles as $k => $file) {
                $filename = "";
                if ($file->getClientOriginalName()) {
                    $file_name = time() . '-' . $file->getClientOriginalName();
                    // $size = $file->getSize() / 1024;

                    $path = public_path() . '/storage/uploads/training_certificates/' . base64_decode($request->training_id) . '/';
                    if (!file_exists($path)) {
                        mkdir($path, 0777, true);
                    }

                    $file->move($path, $file_name);
                    $arrfile[$k] = $file_name;
                }
                if (!$arrfile[$k]) {
                    $arrfile[$k] = '';
                }
            }
        }

        if (!empty($uploadfile)) {
            $filename1  = $uploadfile->getClientOriginalName();
            $name = explode('.', $filename1)[0];
            $name1 =  explode('.', $filename1)[1];
            $filename = $name . time() . '.' . $name1;
            $destination = 'attendance';
            $uploadfile->move($destination, $filename);
        }

        $userid = Auth::user()->id;

        $attcount = DB::table('attendances')->where('department_id', $department_id)->where('training_id', base64_decode($request->training_id))->where('attendence_date', $training_att)->select('id')->get();
        if (count($attcount) > 0) {

            foreach ($attcount as $atid) {
                for ($i = 0; $i < count($user_id); $i++) {


                    $atthistorycount = DB::table('attendances_history')->where('attendance_id', $atid->id)->where('user_id', base64_decode($user_id[$i]))->select('id')->get();
                    if (count($atthistorycount) > 0) {
                        foreach ($atthistorycount as $athiid) {
                            DB::table('attendances_history')
                                ->where('id', $athiid->id)
                                ->update(['present' => $attendance[$i]]);
                        }
                    } else {
                        $cert = "";
                        if (isset($arrfile[$i]))
                            $cert = $arrfile[$i];

                        $id = DB::table('attendances_history')->insertGetId(
                            array('attendance_id' => $atid->id, 'present' => $attendance[$i], 'certificate' => $cert, 'user_id' => base64_decode($user_id[$i]))
                        );
                    }
                }
            }
        } else {

            $attendanceid = DB::table('attendances')->insertGetId(
                array('department_id' => $department_id, 'training_id' => base64_decode($request->training_id), 'created_by' => $userid, 'attendence_date' => $training_att, 'offattendance' => $filename)
            );
            for ($i = 0; $i < count($user_id); $i++) {

                $cert = "";
                if (isset($arrfile[$i]))
                    $cert = $arrfile[$i];


                $id = DB::table('attendances_history')->insertGetId(
                    array('attendance_id' => $attendanceid, 'present' => $attendance[$i], 'certificate' => $cert, 'user_id' => base64_decode($user_id[$i]))
                );
            }
        }


        return Redirect::back()->with('message', 'Attendance Added Successfully.');
    }
    public function crtDetailsFilter($id)
    {

        $crt = DB::table('crttrainings')
            ->join('departments', 'crttrainings.department_id', 'departments.id')
            ->join('tracks', 'crttrainings.track_id', 'tracks.id')
            ->join('categories', 'crttrainings.category_id', 'categories.id')
            ->join('years', 'crttrainings.year_id', 'years.id')
            ->join('states', 'crttrainings.state_id', 'states.id')
            ->join('cities', 'crttrainings.city_id', 'cities.id')
            ->join('venues', 'crttrainings.venue_id', 'venues.id')
            ->join('training_types', 'crttrainings.training_type', 'training_types.id')
            ->where('crttrainings.id', $id)
            //->where('crttrainings.nomination_required','1')
            ->select(
                'crttrainings.id',
                'crttrainings.title',
                'departments.department_name',
                'crttrainings.description',
                'tracks.name AS track',
                'categories.name AS category',
                'years.year',
                'states.state',
                'cities.city',
                'venues.address AS venue',
                'crttrainings.timing',
                'crttrainings.training_for',
                'training_types.title AS training_type',
                'crttrainings.lastnominne',
                'crttrainings.nomination_required',
                'crttrainings.track_id',
                'crttrainings.start_date',
                'crttrainings.end_date',
                'crttrainings.feedback',
                'crttrainings.designationid'
            )
            ->first();          
        $tab_training_status = DB::table('tab_training_status')
            ->where('user_id', auth()->user()->id)
            ->where('status', 1)
            ->where('crt_id', $id)->count();
        $usertrackadmin = DB::table('user_tracks')->where('user_id', auth()->user()->id)->where('track_id', $crt->track_id)->count();

        /* Designation */
        $desgArr = array();
        $designation = DB::table('crt_designations')->join('designations', 'crt_designations.designation_id', 'designations.id')->where('crt_id', $id)->select('designations.designation')->get()->toArray();
        foreach ($designation as $desgkey => $desgval) {
            $desgArr[] = $desgval->designation;
        }
        /* Designation */
        /* Functional role */
        if ($crt->designationid == 0) {
            $fnArr = array();
            $fnrole = DB::table('fn_role_id')->join('functional_role', 'fn_role_id.role_id', 'functional_role.function_id')->where('crt_id', $id)->select('functional_role.role_name')->get()->toArray();
            foreach ($fnrole as $fnkey => $fnval) {
                $fnArr[] = $fnval->role_name;
            }
        }
        /*  Functional role  */
        $officeArr = array();
        $crt_nomination_office = DB::table('crt_nomination_office')->join('locations', 'crt_nomination_office.office_id', 'locations.id')->where('crt_id', $id)->select('locations.office_name')->get()->toArray();
        foreach ($crt_nomination_office as $officekey => $officeval) {
            $officeArr[] = $officeval->office_name;
        }
        /*Agenda*/
        $agenda = DB::table('agenda')->where('is_deleted', 0)->where('crt_id', $id)->orderByRaw("STR_TO_DATE(agenda_date,'%d-%m-%Y') asc")
            ->orderByRaw("STR_TO_DATE(session_duration_from,'%h:%i %p') asc")->get()->toArray();

        $agendaArr = array();
        foreach ($agenda as $agendakey => $agendaval) {
            $agArr = array();
            $agArr['session_duration_from'] = $agendaval->session_duration_from;
            $agArr['session_duration_to'] = $agendaval->session_duration_to;
            $agArr['files'] = $agendaval->files;
            $agArr['courses'] = $agendaval->courses;
            if ($agendaval->type == 0) {
                $agArr['type'] = "Lecture";
            } else {
                $agArr['type'] = "Break";
            }
            $agArr['title'] = $agendaval->title;
            if ($agendaval->speaker == 0) {
                $agArr['speaker'] = "Internal";

                $resoursePerson = DB::table('users')->select('first_name', 'last_name')->where('id', $agendaval->resourse_person)->get();
                if (count($resoursePerson) > 0) {
                    $resPerson = $resoursePerson[0]->first_name . " " . $resoursePerson[0]->last_name;
                } else {
                    $resPerson = "";
                }
            } else {
                $agArr['speaker'] = "External";
                $resoursePerson = DB::table('faculty')->select('name')->where('id', $agendaval->resourse_person)->first();
                $resPerson = isset($resoursePerson->name) ? $resoursePerson->name : '';
            }
            $agArr['resourse_person'] = $resPerson;
            $agendaArr[$agendaval->agenda_date][] = $agArr;
        }
        $agendaPDF = "";


        //foreach ($agendaArr as $date => $agenda) {
        $documents = DB::table('documents')->where('status', 1)->where('crt_id', $crt->id)->get()->toArray();
        $path = public_path() . '/storage/uploads/';


        foreach ($documents as $dkey => $dval) {
            $agendaPDF .= '
                    <a href="' . url('/storage/uploads/' . $dval->file) . '" download>' . $dval->description . '</a><br/>';
        }
        // }
        $agendaHtml = '';
        if (isset($agendaArr) && !empty($agendaArr)) {
            $agendaHtml = "<div class='col-md-2 m-0 p-0'><b><label>Training Material:</label></b></div>";
            $agendaHtml .= '<table class="table table-bordered table-striped">
                                <tr>
                                    <th>Sr No.</th>
                                    <th>Date</th>
                                    <th>Details</th>
                                </tr>';
            $cnt = 1;
            foreach ($agendaArr as $date => $agenda) {
                $agendaHtml .= '<tr>
                                    <td>' . $cnt . '</td>
                                    <td>' . date("d-m-Y", strtotime($date)) . '</td>
                                    <td>';

                $agendaHtml .= '<table>
                                        <tr>
                                        <th>Session Topic</th>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>Type</th>
                                        <th>Type of Speaker</th>
                                        <th>Resource Person</th>
                                        <th>Training Material</th>';
                if ($tab_training_status || $usertrackadmin > 0) {
                    $agendaHtml .= '<th>Courses</th>';
                }
                $agendaHtml .=   '</tr>';
                foreach ($agenda as $key => $value) {

                    $fileName = unserialize($value['files']);
                    $fileLink = "";
                    if (is_array($fileName)) {
                        foreach ($fileName as $fileVal) {
                            $fileUrl   =  url('/storage/uploads/' . $fileVal);
                            $fileLink .= "<a href=\"" . $fileUrl . "\" target=\"_BLANK\">" . $fileVal . '</a>';
                            $fileLink .= '<br>';
                        }
                    }
                    $courseName = array();
                    $courseLink = "";
                    $courseName = unserialize($value['courses']);
                    if (!empty($courseName)) {
                        $courseDet = DB::table('courses')->whereIn('id', $courseName)->get();

                        foreach ($courseDet as $key => $val) {
                            $courseUrl   =  url('/course/' . $val->slug);
                            $courseLink .= "<a href=\"" . $courseUrl . "\" target=\"_BLANK\">" . $val->title . '</a>';
                            $courseLink .= '<br>';
                        }
                    }

                    $agendaHtml .= '<tr>
                                        <td>' . $value['title'] . '</td>
                                        <td>' . $value['session_duration_from'] . '</td>
                                        <td>' . $value['session_duration_to'] . '</td>
                                        <td>' . $value['type'] . '</td>
                                        <td>' . $value['speaker'] . '</td>
                                        <td>' . $value['resourse_person'] . '</td>
                                        <td>' . $fileLink . '</td>';
                    if ($tab_training_status || $usertrackadmin > 0) {
                        $agendaHtml .= '<td>' . $courseLink . '</td>';
                    }

                    $agendaHtml .= '  </tr>';
                    //$fileElement .= '<a href="{{url('/storage/uploads/'.$file)}}" target="_BLANK"
                    //implode(unserialize($value['files'][$k]))


                }
                $agendaHtml .= '</table>';
                $agendaHtml .= '</td>
                            </tr>';
                $cnt = $cnt + 1;
            }
            $agendaHtml .= '</tbody><table>';
        }
        $returnArr = array();
        $returnArr['id'] = $crt->id;
        $returnArr['title'] = $crt->title;
        $returnArr['department_name'] = $crt->department_name;
        $returnArr['description'] = $crt->description;
        $returnArr['track'] = $crt->track;
        $returnArr['category'] = $crt->category;
        $returnArr['year'] = $crt->year;
        $returnArr['state'] = $crt->state;
        $returnArr['city'] = $crt->city;
        $returnArr['venue'] = $crt->venue;
        $returnArr['designation'] = implode(", ", $desgArr);
        $returnArr['designfun'] = $crt->designationid;
        if ($crt->designationid == 0) {
            $returnArr['fn_role'] = implode(", ", $fnArr);
        }
        $returnArr['timing'] = $crt->timing;
        /* Training For */
        if ($crt->training_for == "PAN India") {
            $returnArr['training_for'] = "PAN India";
        } elseif ($crt->training_for == "Head Quarter") {
            $returnArr['training_for'] = "Head Quarter";
        } elseif ($crt->training_for == "State") {
            $returnArr['training_for'] = "State";
        }
        $returnArr['training_type'] = $crt->training_type;
        $returnArr['lastnominne'] = date("d-m-Y", strtotime($crt->lastnominne));
        $returnArr['start_date'] = date("d-m-Y", strtotime($crt->start_date));
        $returnArr['end_date'] = date("d-m-Y", strtotime($crt->end_date));
        $returnArr['nomination_office'] = implode(", ", $officeArr);
        $returnArr['feedback'] = $crt->feedback;
        $returnArr['agenda'] = $agendaHtml;
        $returnArr['agendaPDF'] = $agendaPDF;
        return json_encode($returnArr, TRUE);
    }   /* 
    public function checkNominationFilter($id){
        $userid = Auth::user()->id;
        $crtId = $id;
        
        $nominationQry = DB::table('crttrainings')
                            ->where('id',$crtId)
                            ->select('lastnominne')
                            ->first();
        
        $lastDateNomination = $nominationQry->lastnominne;
        
        $crt = DB::table('crttrainings')
                ->join('tab_training_status','crttrainings.id','tab_training_status.crt_id')
                ->where('tab_training_status.user_id',$userid)
                ->where('tab_training_status.status',1)
                ->whereDate('crttrainings.lastnominne','<',$lastDateNomination)
                ->whereDate('crttrainings.end_date','>',$lastDateNomination)
                ->count();
        
        return $crt;
     }
*/
    public function checkNominationFilter($id)
    {
        $userid = Auth::user()->id;
        $crtId = $id;

        $nominationQry = DB::table('crttrainings')
            ->where('crttrainings.nomination_required', '1')
            ->where('id', $crtId)
            ->select('start_date')
            ->first();

        $lastDateNomination = $nominationQry->start_date;

        $crt = DB::table('crttrainings')
            ->join('tab_training_status', 'crttrainings.id', 'tab_training_status.crt_id')
            ->where('tab_training_status.user_id', $userid)
            ->where('tab_training_status.status', 1)
            ->where('crttrainings.nomination_required', '1')
            ->where('crttrainings.id', '!=', $crtId)
            ->whereDate('crttrainings.start_date', '<=', $lastDateNomination)
            ->whereDate('crttrainings.end_date', '>=', $lastDateNomination)
            ->count();

        return $crt;
    }



    public function viewTrainingAttendance()
    {
        if (isset(auth()->user()->id)) {


            if (auth()->user()->is_admin != 1) {
                return abort(401);
            }
        }

        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;

        $stateadmin = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('users.id', $studentid)->where('users.is_admin', '1')
            ->where('locations.parent_office_id', '!=', 0)->groupby('user_details.user_id')->count();
        $usertrack = DB::table('users')->join('user_tracks', 'users.id', '=', 'user_tracks.user_id')->select('user_tracks.track_id')->where('users.id', $studentid)->first();

        if ($stateadmin > 0) {
            $attendance  = DB::table('crttrainings')
                ->join('attendances', 'crttrainings.id', '=', 'attendances.training_id')
                ->where('crttrainings.department_id', $departmentid)
                ->select('crttrainings.title', 'crttrainings.id', 'crttrainings.department_id')
                ->groupby('crttrainings.id')
                ->where('crttrainings.training_for', 'State')
                ->get();
        } else {
            $attendance  = DB::table('crttrainings')
                ->join('attendances', 'crttrainings.id', '=', 'attendances.training_id')
                ->where('crttrainings.department_id', $departmentid)
                ->select('crttrainings.title', 'crttrainings.id', 'crttrainings.department_id')
                ->groupby('crttrainings.id')
                ->whereNotIn('training_for', ['State'])
                ->get();
        }
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();

        $years = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();

        return view('backend.trainings.training-attendance', compact('attendance', 'year', 'years'));
    }

    public function gettrainingsattendancedata($year)
    {
        $departmentChangeArr = array();
        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;

        $stateadmin = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('users.id', $studentid)->where('users.is_admin', '1')
            ->where('locations.parent_office_id', '!=', 0)->groupby('user_details.user_id')->count();
        $usertrack = DB::table('users')->join('user_tracks', 'users.id', '=', 'user_tracks.user_id')->select('user_tracks.track_id')->where('users.id', $studentid)->first();

        if ($stateadmin > 0) {
            $attendance  = DB::table('crttrainings')
                ->join('attendances', 'crttrainings.id', '=', 'attendances.training_id')
                ->where('crttrainings.department_id', $departmentid)
                ->select('crttrainings.title', 'crttrainings.id', 'crttrainings.department_id')
                ->where('crttrainings.year_id', $year)
                ->where('crttrainings.training_for', 'State')
                ->where('crttrainings.nomination_required', '1')
                ->groupby('crttrainings.id')
                ->get();
        } else {
            $attendance  = DB::table('crttrainings')
                ->join('attendances', 'crttrainings.id', '=', 'attendances.training_id')
                ->where('crttrainings.department_id', $departmentid)
                ->select('crttrainings.title', 'crttrainings.id', 'crttrainings.department_id')
                ->whereNotIn('training_for', ['State'])
                ->where('crttrainings.year_id', $year)
                ->where('crttrainings.nomination_required', '1')
                ->groupby('crttrainings.id')
                ->get();
        }

        $departmentChangeArr['attendance'] = $attendance;
        return json_encode($departmentChangeArr);
    }



    public function viewAttendanceData(Request $request)
    {
        $id = $request->input('training_id');
        $trainings  = DB::table('attendances')
            ->select('attendances.attendence_date as atdate', 'attendances.offattendance as fname', 'attendances.id')
            ->where('attendances.training_id', $id)->get();
        $columns = array(
            0 => 'sno',
            1 => 'date',
            2 => 'filename',
            3 => 'attendance',
        );

        $totalData = count($trainings);
        $totalFiltered = $totalData;

        $data = array();
        $i = "1";
        if (!empty($trainings)) {
            $url = $_SERVER['REQUEST_URI'];
            $replace_url = str_replace("user/get-trainings-attendance-data", "", $url);
            $final_url = $replace_url . "attendance/";
            foreach ($trainings as $val) {
                $urls = $final_url . "" . $val->fname;
                $nestedData['sno'] = $i;
                $nestedData['date'] = date('d-m-Y', strtotime($val->atdate));
                if ($val->fname == "") {
                    $nestedData['filename'] = "";
                } else {
                    $nestedData['filename'] = "&emsp;<a class='' href='" . $urls . "' download><i class='fa fa-download'></i></a>";
                }


                $nestedData['attendance'] = "&emsp;<a class='btn btn-info' style='color:#fff' id='" . $val->id . "' date =" . date('d-m-Y', strtotime($val->atdate)) . " onclick='javascript: user_attendance(this);' data_id='" . $val->id . "' >View Attendance</a>";
                $data[] = $nestedData;
                $i++;
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        echo json_encode($json_data);
    }


    public function getAttendance($id)
    {
        $attendances  = DB::table('attendances')
            ->join('attendances_history', 'attendances.id', '=', 'attendances_history.attendance_id')
            ->join('users', 'users.id', '=', 'attendances_history.user_id')
            ->join('user_details', 'user_details.user_id', '=', 'attendances_history.user_id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('states', 'states.id', '=', 'locations.state_id')
            ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
            ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS fname"), 'users.email', 'designations.designation', 'attendances.id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.title', DB::raw("IF((attendances_history.present>0),'Present','Absent') as attendence"), 'attendances.attendence_date as atdate', 'users.emp_code as empcode', 'states.state as sname')
            ->where('attendances.id', $id)->orderBy('attendances_history.present', 'desc')->groupby('user_details.user_id')->get();

        $trainingArr = array();
        $cnt = 0;
        foreach ($attendances as $key => $value) {
            $trArr = array();
            $trArr['fname'] = $value->fname;
            $trArr['empcode'] = $value->empcode;
            $trArr['email'] = $value->email;
            $trArr['sname'] = $value->sname;
            $trArr['attendence'] =  $value->attendence;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $attendances = collect($trainingArr);
        return DataTables::of($attendances)
            ->addIndexColumn()
            ->make(true);
    }



    /********** */

    /******Induction Course**** */

    public function viewTrainingCourse()
    {
        if (isset(auth()->user()->id)) {


            if (auth()->user()->is_admin != 1) {
                return abort(401);
            }
        }


        $year = DB::table('years')->where('department_id', auth()->user()->departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();

        $years = DB::table('years')->where('department_id', auth()->user()->departmentid)->where('status', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();

        $trainings = DB::table('crttrainings')->join('agenda', 'agenda.crt_id', 'crttrainings.id')->whereNotNull('agenda.courses')->where('agenda.courses', '!=', "")->where('crttrainings.track_id', 3)
            ->select('crttrainings.id', 'crttrainings.title')->groupBy('crttrainings.title')->get();

        return view('backend.trainings.training_course', compact('trainings', 'year', 'years'));
    }
    public function viewAgendaCourse(Request $request)
    {
        if (isset(auth()->user()->id)) {

            if (auth()->user()->is_admin != 1) {
                return abort(401);
            }
        }
        $data = array();
        $i = "1";
        $crt = $request->training_id;
        $nestedData = array();
        $agenda = DB::table('agenda')->where('crt_id', $crt)->where('agenda.is_deleted', 0)->get();
        foreach ($agenda as $agArr) {
            if (unserialize($agArr->courses)) {
                $courseArray[] = unserialize($agArr->courses);
            }
        }
        foreach ($courseArray as $agArr) {
            foreach ($agArr as $Arr2) {
                $courses_array[] = $Arr2;
            }
        }
        $course_details = DB::table('courses')
            ->select('courses.title', 'courses.id')
            ->whereIn('courses.id', $courses_array)
            ->get()
            ->keyBy('id')
            ->toArray();
        //dd($course_details,$courses_array);
        if (isset($agenda))
            foreach ($agenda as $adg) {
                if (unserialize($adg->courses)) {
                    $coursearr = array();
                    $coursearr = unserialize($adg->courses);
                    if (is_array($coursearr)) {
                        foreach ($coursearr as $farr) {
                            $nestedData['sno'] = $i;
                            $nestedData['date'] = $adg->agenda_date . ' ' . $adg->session_duration_from . ' - <br> ' . $adg->agenda_date . ' ' . $adg->session_duration_to;
                            $nestedData['topic'] = $adg->title;
                            if (!empty($course_details[$farr])) {
                                $nestedData['course'] = $course_details[$farr]->title;
                            } else {
                                $nestedData['course'] = '-';
                            }
                            $nestedData['action'] = "<button class='btn btn-success chk-attendance' id='course_$farr' onClick='modalTable($farr,$crt)' data-target='#feedbacksuser' data-course='{$farr}' data-toggle='modal'>Completion Status</button>";
                            $data[] = $nestedData;
                            $i++;
                        }
                    }
                }
            }
        //dd($data);
        $totalData = $i;

        $totalFiltered = $totalData;

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        return json_encode($json_data);
    }
    public function viewAgendaAtt(Request $request)
    {
        if (isset(auth()->user()->id)) {

            if (auth()->user()->is_admin != 1) {
                return abort(401);
            }
        }

        $data = array();
        $i = "1";
        $crt = $request->tcode;
        $course = $request->cCode;
        $nestedData = array();



        $lessonCount = DB::table('lessons')->where('course_id', $course)->where('lessons.published', 1)->get();

        //dd($lessonCount);


        $lessonCount = Count($lessonCount);


        //Role ID 2 is approved by HQ
        //Role ID 3 is approved by State Admin
        //Role ID 4 is approved by Reporting Officer


        $all_students = DB::table('tab_training_status')
            ->select('*', 'users.id as userId')
            ->join('users', 'users.id', 'tab_training_status.user_id')
            ->where('tab_training_status.status', 1)
            ->where('tab_training_status.crt_id', $crt)
            ->where('tab_training_status.role_id', 2)
            ->get();

        //DB::enableQueryLog();

        $in_progress = DB::table('tab_training_status')->join('users', 'users.id', 'tab_training_status.user_id')
            ->leftJoin('chapter_students', 'chapter_students.user_id', 'tab_training_status.user_id')
            ->select('users.id as uid', 'users.emp_code', 'users.last_name', 'users.email', DB::raw('count(chapter_students.c_status) as cstatus'))
            ->where('tab_training_status.crt_id', $crt)
            ->where('chapter_students.course_id', $course)
            ->groupBy('chapter_students.user_id')
            ->get()->keyBy('uid')->toArray();


        //dd(DB::getQueryLog());

        foreach ($all_students as $as) {


            // if($as->emp_code == 7350){
            //     dd($as, $in_progress[$as->userId]->cstatus, $lessonCount);
            // }


            $nestedData['sno'] = $i;
            $nestedData['empcode'] = $as->emp_code;
            $nestedData['name'] = $as->last_name;
            $nestedData['email'] = $as->email;
            if (!empty($in_progress[$as->userId])) {
                if ($in_progress[$as->userId]->cstatus == $lessonCount) {
                    $nestedData['status'] = 'Completed';
                } else {
                    $nestedData['status'] = 'In Progress';
                }
            } else {
                $nestedData['status'] = '-';
            }
            $data[] = $nestedData;
            $i++;
        }
        $totalData = $i;

        $totalFiltered = $totalData;

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        return json_encode($json_data);
    }
    public function viewAgendaAttUsr(Request $request)
    {
        if (isset(auth()->user()->id)) {

            if (auth()->user()->is_admin != 1) {
                return abort(401);
            }
        }

        $i = "1";



        $lessonCount = DB::table('courses')
            ->join('lessons', 'lessons.course_id', 'courses.id')
            ->select('courses.id as Uid', DB::raw('Count(lessons.course_id) as lCount'))
            ->where('courses.track_id', 3)
            ->where('courses.published', 1)
            ->where('lessons.published', 1)
            ->groupBy('lessons.course_id')
            ->get()->keyBy('Uid')->toArray();

        //dd($lessonCount);

        //$lessonCount = Count($lessonCount);

        //Role ID 2 is approved by HQ
        //Role ID 3 is approved by State Admin
        //Role ID 4 is approved by Reporting Officer

        $dataArray = array();

        $all_students = DB::table('tab_training_status')
            ->select('*', 'users.id as userId')
            ->join('users', 'users.id', 'tab_training_status.user_id')
            ->join('digital_user_details','digital_user_details.empcode','users.emp_code')
            ->where('tab_training_status.status', 1)
            ->where('tab_training_status.crt_id', $request->trCode)
            ->where('tab_training_status.role_id', 2)
            ->orderBy('digital_user_details.state')
            ->get();


        foreach ($all_students as $as) {
            $counter = '0';
            $counterInProgress = '0';

            //DB::enableQueryLog();


            $count = DB::table('chapter_students')
                ->join('courses', 'courses.id', 'chapter_students.course_id')
                ->select('chapter_students.course_id', DB::raw('count(chapter_students.c_status) as count'))
                ->where('courses.track_id', 3)
                //->where('chapter_students.c_status', 1)
                ->where('chapter_students.user_id', $as->userId)
                ->groupBy('chapter_students.course_id')
                ->get()->keyBy('course_id')->toArray();

            //dd(DB::getQueryLog());


            //dd($count);

            // if($as->emp_code == 7407){
            //     dd( $count);
            // }

            foreach ($count as $value) {

                if (!empty($lessonCount[$value->course_id]) && $value->count == $lessonCount[$value->course_id]->lCount) {
                    //dump($as->last_name,$value); 
                    $counter++;
                }else if (!empty($lessonCount[$value->course_id]) && $value->count != 0) {
                    $counterInProgress++;
                }
            }

            $tempArray = [
                'sno' => $i,
                'state' => $as->state,
                'empcode' => $as->emp_code,
                'name' => $as->last_name,
                'email' => $as->email,
                'completed' => $counter,
                'inprogress' => $counterInProgress,
                'remaining' => count($lessonCount) - $counter - $counterInProgress,
            ];

            $dataArray[] = $tempArray;
            $i++;
          
        }


        

        $totalData = $i;

        $totalFiltered = $totalData;

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $dataArray
        );

        //dd($dataArray);


        return json_encode($json_data);
    }


    /**************** */



    public function completed($id)
    {

        $users = DB::table('users')
            ->join('user_details', 'user_details.user_id', '=', 'users.id')
            ->join('users as us1', 'user_details.reportingmanager_id', '=', 'us1.emp_code')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('emp_user_function', 'user_details.organisationaldept_role', '=', 'emp_user_function.empcode')
            ->join('department_role', 'emp_user_function.function_as', '=', 'department_role.role_name')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('states', 'locations.state_id', '=', 'states.id')
            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
            ->where('users.id', $id)
            ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"), 'users.email', 'users.emp_code as empcode', 'us1.first_name as rmname', 'designations.designation as dname', 'department_role.role_name as rname', 'states.state as sname', 'organization_departments.department_name as divname')
            ->groupby('user_details.user_id')->get();

        $crtid = array();
        $studentdetail  = Userdetail::where('user_id', $id)->first();
        $departmentid =  $studentdetail->department_id;


        $attended_training  = DB::table("crttrainings")
        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        ->join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
        ->join('training_types', 'crttrainings.training_type', '=', 'training_types.id')
        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
        ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
        ->join('users', 'attendances_history.user_id', '=', 'users.id')
        ->join('user_details', 'users.id', '=', 'user_details.user_id')
        ->join('locations', 'user_details.office_id', '=', 'locations.id')
          ->where('crttrainings.department_id', $departmentid)
        ->where('crttrainings.status', 1)
        ->where('attendances_history.user_id', $id)
        ->select('crttrainings.id',  'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.title', 'venues.address AS venue', 'crttrainings.end_date', 'crttrainings.training_for', 'locations.parent_office_id', 'categories.name as trainingcategory', 'crttrainings.description as desc', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS employee_name"), 'users.emp_code as empcode', 'crttrainings.mode_of_training','tracks.name as tname', 'training_types.title as crttype')
        ->orderBy('crttrainings.id','desc')
        ->groupby('attendances.training_id', 'attendances_history.certificate')->get();



        $trainingArr = array();
        
        $training=array_count_values(array_column($attended_training->toArray(), 'tname'));
$cnt=0;
        foreach ($attended_training as $key => $value) {
            $trArr = array();
            $trArr['id'] = $value->id;
            $trArr['title'] = $value->title;
            $trArr['venue'] = $value->venue;
            $trArr['end_date'] = $value->end_date;
            $trArr['trainingcategory'] = $value->trainingcategory;
            $trArr['desc'] = $value->desc;
            $trArr['empcode'] = $value->empcode;
            $trArr['employee_name'] = $value->employee_name;
            $trArr['start_date'] = date("d-m-Y", strtotime($value->start_date));
            $trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));
            $trArr['tname'] = $value->tname;     
            $trArr['crttype'] = $value->crttype;

            $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
            $trArr['mode_of_training'] = $modeofname->name;

            // if ($value->mode_of_training == "0") {
            //     $trArr['mode_of_training'] = "Classroom-Non Residency";
            // }else if($value->mode_of_training == "3"){
            //     $trArr['mode_of_training'] = "Classroom-Residency";
            // } else {
            //     $trArr['mode_of_training'] = "Online";
            // }
            if ($value->training_for == "PAN India") {
                $trArr['training_for'] = "PAN India";
            } elseif ($value->training_for == "Head Quarter") {
                $trArr['training_for'] = "Head Quarter";
            } elseif ($value->training_for == "State") {
                $trArr['training_for'] = "State";
            }

            if ($value->parent_office_id == 0) {
                $trArr['parent_office_id'] = "Head Quarter";
            } else {
                $trArr['parent_office_id'] = "State";
            }
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $attended_training = collect($trainingArr);


        ///////////////completed course start////////////////////////////
        $completed_course = NULL;
        $completed_course = DB::table('certificates')
            ->join('courses', 'certificates.course_id', '=', 'courses.id')
            ->join('categories', 'courses.category_id', '=', 'categories.id')
            ->join('tracks', 'categories.track_id', '=', 'tracks.id')
            ->join('sub_categories', 'courses.sub_cat_id', '=', 'sub_categories.id')
            ->join('course_difficulty', 'courses.difficulty_id', '=', 'course_difficulty.id')
            ->select('courses.id', 'courses.title', 'categories.name as cname', 'tracks.name as tname', 'sub_categories.name as scname', 'course_difficulty.name as cdname')
            ->where('certificates.user_id', $id)
            ->get();
            $courses=array_count_values(array_column($completed_course->toArray(), 'tname'));

        $data = array();

        $data['attended_training'] = array($attended_training);
        $data['completedcourse'] = array($completed_course);
        $data['courses']=$courses;
        $data['training']=$training;
        $data['users'] = array($users);
        return json_encode($data);
    }
    //E-learning Status
    public function elarningUserList()
    {
        if (isset(auth()->user()->id)) {
            if (auth()->user()->is_admin != 1 && !auth()->user()->isAdmin()) {
                return abort(401);
            }
        }
        return view('backend.trainings.elearning-user-list');
    }

    public function elarningStatus()
    {
        if (isset(auth()->user()->id)) {
            if (auth()->user()->is_admin != 1 && !auth()->user()->isAdmin()) {
                return abort(401);
            }
        }

        if (auth()->user()->isAdmin()) {
            $categories = Category::where('status', '=', 1)->pluck('name', 'id')->prepend('Please select', '');
            $ministry = Ministry::where('status', '=', 1)->pluck('ministry_name', 'id')->prepend('Please select', '');
            $departments = Departments::where('status', '=', 1)->pluck('department_name', 'id');
            $subcategories = SubCategories::where('status', '=', 1)->pluck('name', 'id')->prepend('Please select', '');
            $difficulty = DB::table('course_difficulty')->select('*')->where('status', 1)->get();
        } else {
            $userId = auth()->user()->id;
            $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
            $deptId = $userdetails[0]->department_id;
            $minId = $userdetails[0]->ministry_id;

            $categories = Category::where('status', '=', 1)->pluck('name', 'id')->prepend('Please select', '');
            $ministry = Ministry::where('status', '=', 1)->where('id', $minId)->pluck('ministry_name', 'id');
            $departments = Departments::where('status', '=', 1)->pluck('department_name', 'id');
            $subcategories = SubCategories::where('status', '=', 1)->pluck('name', 'id')->prepend('Please select', '');
            $difficulty = DB::table('course_difficulty')->select('*')->where('status', 1)->get();
        }
        return view('backend.trainings.lesson-status', compact('categories', 'ministry', 'departments', 'subcategories', 'difficulty'));
    }

    public function elarningStatusList(Request $request)
    {
        $columns = array(
            0 => 'sno',
            1 => 'name',
            2 => 'empcode',
            3 => 'email',
            4 => 'action',
        );

        $totalData = User::count();
        $totalFiltered = $totalData;
        $limit = $request->input('length');
        $start = $request->input('start');


        if (empty($request->input('search.value'))) {
            $user = User::where('active', '1')->where('id', '!=', '1')->orderBy('first_name', 'asc')
                ->limit($limit)
                ->orderBy('first_name', 'asc')
                ->get();
        } else {
            $search = $request->input('search.value');

            $user =  User::where('first_name', 'LIKE', "%{$search}%")
                ->orWhere('last_name', 'LIKE', "%{$search}%")
                ->orWhere('emp_code', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%")
                ->where('active', '1')->where('id', '!=', '1')->orderBy('first_name', 'asc')
                ->limit($limit)
                ->orderBy('first_name', 'asc')
                ->get();

            $totalFiltered = ElarningUserList::where('first_name', 'LIKE', "%{$search}%")
                ->orWhere('last_name', 'LIKE', "%{$search}%")
                ->orWhere('emp_code', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%")
                ->count();
        }


        $i = "1";
        $data = array();
        if (!empty($user)) {
            foreach ($user as $val) {

                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->first_name . " " . $val->last_name;
                $nestedData['email'] = $val->email;
                $nestedData['empcode'] = $val->emp_code;
                $nestedData['action'] = "<a href='elearning-user-details/" . $val->id . "' class='btn btn-info'>View Details</a>";
                $data[] = $nestedData;
                $i++;
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        echo json_encode($json_data);
    }
    public function elarningStatusUser($id)
    {
        $userid = $id;
        $userdetails = DB::table('users')->where('id', $userid)->get();

        return view('backend.trainings.elearning-status', compact('userdetails', 'userid'));
    }

    public function elarningStatusUserList(Request $request)
    {
        $userid = $request->userid;

        $columns = array(
            0 => 'sno',
            1 => 'category',
            2 => 'subcategory',
            3 => 'course',
            4 => 'difficulty',
            5 => 'action',
        );

        $order_id = DB::table('chapter_students')->where('user_id', $userid)->select('model_id')->get();
        $orderid = array();
        foreach ($order_id as $o) {
            $orderid[] = $o->model_id;
        }

        $course = DB::table('order_items')->whereIn('order_id', $orderid)->select('item_id')->groupBy('item_id')->get();

        $course_id = array();
        foreach ($course as $c) {
            $course_id[] = $c->item_id;
        }

        $category = DB::table('courses')
            ->join('sub_categories', 'sub_categories.id', '=', 'courses.sub_cat_id')
            ->join('categories', 'categories.id', '=', 'courses.category_id')
            ->select('courses.title as title', 'courses.id as id', 'categories.name as cname', 'sub_categories.name as subname', 'courses.difficulty_id as difficulty_id')
            ->whereIn('courses.id', $orderid)
            ->get();


        $totalData = count($category);
        $totalFiltered = $totalData;

        $i = "1";
        $data = array();
        if (!empty($category)) {
            foreach ($category as $val) {

                $nestedData['sno'] = $i;
                $nestedData['category'] = $val->cname;
                $nestedData['subcategory'] = $val->subname;
                $nestedData['course'] = $val->title;
                if ($val->difficulty_id == "1") {
                    $nestedData['difficulty'] = "Beginner";
                } elseif ($val->difficulty_id == "") {
                    $nestedData['difficulty'] = "Intermediate";
                } else {
                    $nestedData['difficulty'] = "Expert";
                }
                $nestedData['action'] = "&emsp;<a style='cursor:pointer;' onclick='javascript: lessonpopup(this);' data_id='" . $userid . "' id='" . $val->id . "' class='btn btn-info' >View Details</a>";
                $data[] = $nestedData;
                $i++;
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        echo json_encode($json_data);
    }

    public function getLessonTest(Request $request)
    {
        $userid = $request->userid;
        $courseid = $request->courseid;
        $columns = array(
            0 => 'sno',
            1 => 'title',
            2 => 'passingscore',
            3 => 'allowedattempt',
            4 => 'userscore',
            5 => 'userattempt',
        );

        $lesson = DB::table('chapter_students')
            ->join('lessons', 'lessons.id', '=', 'chapter_students.model_id')
            ->join('content', 'lessons.lessoncode', '=', 'content.lessons_ID')
            ->join('scorm_data_2004', 'scorm_data_2004.content_ID', '=', 'content.id')
            ->where('chapter_students.user_id', $userid)
            ->where('chapter_students.course_id', $courseid)
            ->where('scorm_data_2004.success_status', 'passed')
            ->where('scorm_data_2004.users_LOGIN', $userid)
            ->where('chapter_students.model_type', 'AppModalsScorm')
            ->get();

        $test = DB::table('tests_results')
            ->join('tests', 'tests.id', '=', 'tests_results.test_id')
            ->where('tests_results.user_id', $userid)
            ->where('tests.course_id', $courseid)->groupby('tests.id')->get();


        $totalData = count($lesson);
        $totalFiltered = $totalData;

        $i = "1";
        $lessondata = array();
        if (!empty($lesson)) {
            foreach ($lesson as $val) {

                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['passingscore'] = $val->lesson_score;
                $nestedData['allowedattempt'] = $val->lesson_attempt;
                $nestedData['userscore'] = $val->score;
                $nestedData['userattempt'] = $val->attempt . "&nbsp;&nbsp;<button type='button' class='btn btn-danger' data-toggle='modal' data-target='#lessonmyModal'>Reset</button>";

                $nestedData['lessonid'] = $val->id;
                $nestedData['userid'] = $userid;
                $nestedData['lessonsession'] = Session::token();

                $lessondata[] = $nestedData;
                $i++;
            }
        }
        $j = "1";
        $testdata = array();
        if (!empty($test)) {
            foreach ($test as $vals) {

                $nestedDatas['testsno'] = $j;
                $nestedDatas['testtitle'] = $vals->title;
                $nestedDatas['testscore'] = $vals->test_score;
                $nestedDatas['testallowedattempt'] = $vals->test_attempt;
                $nestedDatas['testuserscore'] = $vals->test_result;
                $nestedDatas['testuserattempt'] = $vals->attempt . "&nbsp;&nbsp;<button type='button' class='btn btn-danger' data-toggle='modal' data-target='#myModal'>Reset</button>";
                $nestedDatas['testid'] = $vals->test_id;
                $nestedDatas['userid'] = $userid;
                $nestedDatas['session'] = Session::token();
                $testdata[] = $nestedDatas;
                $j++;
            }
        }

        $order_id = DB::table('orders')->where('user_id', $userid)->select('id')->get();
        $orderid = array();
        foreach ($order_id as $o) {
            $orderid[] = $o->id;
        }

        $order_item = DB::table('order_items')
            ->join('courses', 'courses.id', '=', 'order_items.item_id')
            ->whereIn('order_items.order_id', $orderid)
            ->where('order_items.item_id', $courseid)
            ->select('courses.title', 'order_items.expiry_date', 'order_items.id')->get();

        $z = "1";
        $extenddata = array();
        if (!empty($order_item)) {
            foreach ($order_item as $vals) {
                $nestedDatas['sno'] = $z;
                $nestedDatas['title'] = $vals->title;
                $nestedDatas['previousdate'] = date("d-m-Y", strtotime($vals->expiry_date));
                $nestedDatas['action'] = "<div style='width:100%'><div style='width:70%;float: left;'><input class='form-control date' placeholder='Date (Ex . 01-01-2019)' autocomplete='off' type='text' id='end_date'> &nbsp;&nbsp;</div><div style='width:28%;float: right;'><a class='btn btn-danger text-white'  onclick='javascript:extendupdate(this);'>Update</a></div></div>";

                $nestedDatas['id'] = $vals->id;
                $nestedDatas['session'] = Session::token();

                $extenddata[] = $nestedDatas;
                $z++;
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $lessondata,
            "data2"            => $testdata,
            "data3"            => $extenddata
        );

        echo json_encode($json_data);
    }



    public function getLessonTestList(Request $request, $id, $userid)
    {

        $columns = array(
            0 => 'sno',
            1 => 'title',
            2 => 'passingscore',
            3 => 'allowedattempt',
            4 => 'userscore',
            5 => 'userattempt',
        );
        $lessontype = DB::table('chapter_students')->where('model_id', $id)->select('model_type')->get();
        $type = "";
        foreach ($lessontype as $l) {
            $type = $l->model_type;
        }
        if ($type == "AppModalsScorm" || $type == "App\Modals\Scorm") {
            $lesson = DB::table('lessons')
                ->join('content', 'lessons.lessoncode', '=', 'content.lessons_ID')
                ->leftjoin('scorm_data_2004', 'scorm_data_2004.content_ID', '=', 'content.id')
                ->where('lessons.id', $id)
                ->where('content.ctg_type', 'scorm_test')
                ->where('scorm_data_2004.success_status', 'passed')
                ->where('scorm_data_2004.users_LOGIN', $userid)
                ->get();

            $totalData = count($lesson);

            $totalFiltered = $totalData;

            $i = "1";
            $lessondata = array();
            if (!empty($lesson)) {
                foreach ($lesson as $val) {

                    $nestedData['sno'] = $i;
                    $nestedData['title'] = $val->title;
                    $nestedData['passingscore'] = $val->lesson_score;
                    $nestedData['allowedattempt'] = $val->lesson_attempt;
                    $nestedData['userscore'] = $val->score;
                    $nestedData['userattempt'] = $val->attempt . "&nbsp;&nbsp;<button type='button' class='btn btn-danger text-white' data-toggle='modal' data-target='#lessonmyModal'>Reset</button>";

                    $nestedData['lessonid'] = $val->id;
                    $nestedData['lessonsession'] = Session::token();
                    $nestedData['type'] = "lesson";
                    $lessondata[] = $nestedData;
                    $i++;
                }
            }
        } else {
            $test = DB::table('tests_results')
                ->join('tests', 'tests.id', '=', 'tests_results.test_id')
                ->where('tests.id', $id)->where('tests_results.user_id', $userid)->get();

            $totalData = count($test);
            $totalFiltered = $totalData;
            $j = "1";
            $lessondata = array();
            if (!empty($test)) {
                foreach ($test as $vals) {

                    $nestedDatas['testsno'] = $j;
                    $nestedDatas['testtitle'] = $vals->title;
                    $nestedDatas['testscore'] = $vals->test_score;
                    $nestedDatas['testallowedattempt'] = $vals->test_attempt;
                    $nestedDatas['testuserscore'] = $vals->test_result;
                    $nestedDatas['testuserattempt'] = $vals->attempt . "&nbsp;&nbsp;<button type='button' class='btn btn-danger text-white' data-toggle='modal' data-target='#lessonmyModal'>Reset</button>";
                    $nestedDatas['testid'] = $vals->test_id;
                    $nestedDatas['userid'] = $userid;
                    $nestedDatas['session'] = Session::token();
                    $nestedDatas['type'] = "test";
                    $lessondata[] = $nestedDatas;
                    $j++;
                }
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $lessondata
        );

        echo json_encode($json_data);
    }

    public function courseExtendList(Request $request, $courseid, $userid)
    {

        $columns = array(
            0 => 'sno',
            1 => 'title',
            2 => 'previousdate',
            3 => 'action',
        );

        $order_id = DB::table('orders')->where('user_id', $userid)->select('id')->get();
        $orderid = array();
        foreach ($order_id as $o) {
            $orderid[] = $o->id;
        }

        $order_item = DB::table('order_items')
            ->join('courses', 'courses.id', '=', 'order_items.item_id')
            ->whereIn('order_items.order_id', $orderid)
            ->where('order_items.item_id', $courseid)
            ->select('courses.title', 'order_items.expiry_date', 'order_items.id')->get();



        $totalData = count($order_item);
        $totalFiltered = $totalData;
        $j = "1";
        $lessondata = array();
        if (!empty($order_item)) {
            foreach ($order_item as $vals) {

                $nestedDatas['sno'] = $j;
                $nestedDatas['title'] = $vals->title;
                $nestedDatas['previousdate'] = date("d-m-Y", strtotime($vals->expiry_date));
                $nestedDatas['action'] = " &nbsp;&nbsp;<a class='btn btn-danger text-white'  onclick='javascript:extendupdate(this);'>Update</a>";

                $nestedDatas['id'] = $vals->id;
                $nestedDatas['session'] = Session::token();

                $lessondata[] = $nestedDatas;
                $j++;
            }
        }


        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $lessondata
        );

        echo json_encode($json_data);
    }


    public function lessonAttemptUpdate(Request $request)
    {
        $attempt = $request->attempt;
        $lessonid = $request->lessonid;
        $userid = $request->userid;

        DB::table('scorm_data_2004')
            ->where('id', $lessonid)
            ->update(['attempt' => '0']);

        return back()->with('message', 'Test Attempt Reset Successfully.');
    }

    public function extendAttemptUpdate(Request $request)
    {
        $end_date1 = $request->end_date;
        $extendid = $request->extendid;
        $end_date = date("Y-m-d", strtotime($end_date1));
        DB::table('order_items')
            ->where('id', $extendid)
            ->update(['expiry_date' => $end_date]);

        return back()->with('message', 'Expiry Date Extend Successfully.');
    }

    public function testAttemptUpdate(Request $request)
    {
        $attempt = $request->attempt;
        $testid = $request->testid;
        $userid = $request->userid;

        DB::table('tests_results')
            ->where('test_id', $testid)
            ->where('user_id', $userid)
            ->update(['attempt' => '0']);

        return back()->with('message', 'Test Attempt Reset Successfully.');
    }


    //START HQ Admin Track Admin training listing

    public function training_list()
    {

        $crtid = array();
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $track = Track::where('status', 1)->select('id','name','full_name')->get()->toArray();

        // $officeLocation = 1;
        // if (isset(auth()->user()->id)) {
        //     $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
        //     if (count($user) > 0) {
        //         $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
        //         $officeLocation = $location[0]->parent_office_id;
        //     }
        // }
        // /********Change************ */
        // if ($officeLocation == 0) {
        //     $office = ["Head Quarter", "PAN India"];
        // } else {
        //     $office = ["State", "PAN India"];
        // }

        // $attended_training  = DB::table('crttrainings')
        //     ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        //     ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        //     ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        //     ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        //     ->select('categories.name as trainingcategory', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.title as title', 'crttrainings.description as description', 'venues.address', 'crttrainings.training_for', 'crttrainings.id AS crtId', 'designations.designation as dname', 'crttrainings.mode_of_training', 'crttrainings.lastnominne', 'crttrainings.designationid')
        //     ->where('crttrainings.status', 1)
        //     ->where('crttrainings.nomination_required', 1)
        //     ->whereDate('crttrainings.start_date', '>=', Carbon::now())
        //     ->whereIn('crttrainings.training_for', $office)
        //     ->groupby('crttrainings.id')
        //     ->get();

        // $trainingArr = array();
        // $cnt = 0;
        // foreach ($attended_training as $key => $value) {

        //     if ($value->designationid == 1) {
        //         $designation = DB::table("crt_designations")
        //             ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        //             ->where('crt_designations.crt_id', $value->crtId)
        //             ->select('designation')
        //             ->pluck('designation');
        //     } else {
        //         $designation = DB::table('fn_role_id')
        //             ->join('functional_role', 'functional_role.function_id', 'fn_role_id.role_id')
        //             ->where('fn_role_id.crt_id', $value->crtId)
        //             ->select('role_name')->pluck('role_name');
        //     }
        //     $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . ' - ' . date("d-m-Y", strtotime($value->end_date));
        //     $trArr['date_of_nomination'] = date("d-m-Y", strtotime($value->lastnominne));
        //     $trArr['trainingcategory'] = $value->trainingcategory;
        //     $trArr['id'] = $value->crtId;
        //     $trArr['title'] = $value->title;
        //     $trArr['description'] = $value->description;
        //     $trArr['address'] = $value->address;
        //     $trArr['dname'] = $value->dname;
        //     $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
        //     $trArr['mode_of_training'] = $modeofname->name;
            
        //     if ($value->training_for == "PAN India") {
        //         $trArr['training_for'] = "PAN India";
        //     } elseif ($value->training_for == "Head Quarter") {
        //         $trArr['training_for'] = "Head Quarter";
        //     } elseif ($value->training_for == "State") {
        //         $trArr['training_for'] = "State";
        //     }
        //     $trArr['design'] = $designation;

        //     $trainingArr[$cnt] = (object) $trArr;
        //     $cnt++;
        // }
        // $attended_training = collect($trainingArr);

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'desc')->pluck('year', 'id');

        return view('backend.trainings.training_listing', compact('year', 'yearData','track'));


        // return view('backend.trainings.training_listing', compact('attended_training', 'year', 'yearData','track'));
    }

    public function fullTrainingList(Request $request)
    {
        $yearid = $request->input('year_id');
        $track_id = $request->input('track');

        $tracks = "";
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $rmid =  $studentdetail->reportingmanager_id;

        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $state_id = $location[0]->state_id;
                if($state_id == 44){
                    $stateid = '';
                }else{
                    $usertracks =  DB::table('user_tracks')->select('state_id')->where('user_id',auth()->user()->id)->get();
                    $state_Id = [];
                   foreach ($usertracks as $usertracksval) {
                       $state_Id[] = $usertracksval->state_id;                   
                   }
                   // Push $stateId into the array
                   $state_Id[] = $state_id;                // Make the array unique
                   $allstate_Id = array_unique($state_Id);
                }
            }
        }

        /********Change************ */

        if ($officeLocation == 0) {
            $office = ["Head Quarter", "PAN India"];
        } else {
            $office = ["State", "PAN India"];
        }
        $approvals = array();


        $approvals   = DB::table('crttrainings')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->select('categories.name as trainingcategory', 'crttrainings.start_date', 'crttrainings.end_date','crttrainings.nomination_required', 'crttrainings.title as title', 'crttrainings.description as description', 'crttrainings.state_id', 'venues.address', 'crttrainings.training_for', 'crttrainings.id AS crtId', 'designations.designation as dname', 'crttrainings.mode_of_training', 'crttrainings.lastnominne', 'crttrainings.last_approval', 'crttrainings.track_id', 'crttrainings.designationid')
            ->where('crttrainings.status', 1)
            ->where('crttrainings.year_id', $yearid)
            // ->where('crttrainings.nomination_required', 1)
            ->where('crttrainings.nomination_required',"!=",0)
            ->where(function($query)use($track_id){ 
                if(!empty($track_id)){
                    $query->whereIn('crttrainings.track_id',$track_id);
                }
            })
            //->whereDate('crttrainings.start_date', '>=', Carbon::now())
            ->whereIn('crttrainings.training_for', $office)
            ->groupby('crttrainings.id')
            ->orderBy('crttrainings.start_date', 'desc')
            ->get();
        
        $allow = 'false';
        $trainingArr = array();
        $cnt = 0;
        foreach ($approvals as $key => $value) {
            $allow = 'false';

            if ($value->training_for == 'PAN India' || $value->training_for == 'Head Quarter') {
                $allow = 'true';
            }
            if ($value->state_id == $state_id && $value->training_for == 'State') {
                $allow = 'true';
            }
            //echo $allow;      
            if ($allow == 'true') {
                if ($value->designationid == 1) {
                    $designation = DB::table("crt_designations")
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                        ->where('crt_designations.crt_id', $value->crtId)
                        ->select('designation')
                        ->pluck('designation');
                } else {
                    $designation = DB::table('fn_role_id')
                        ->join('functional_role', 'functional_role.function_id', 'fn_role_id.role_id')
                        ->where('fn_role_id.crt_id', $value->crtId)
                        ->select('role_name')->pluck('role_name');
                }

                //|| 
                if ($officeLocation == 0) {
                    $pending = DB::table('tab_training_status')
                        ->where('crt_id', $value->crtId)
                        ->where('role_id', 2)
                        ->where('status', 3)->count();
                    $leftpending = DB::table('tab_training_status')
                        ->where('crt_id', $value->crtId)
                        ->where('role_id', '>', 2)
                        ->whereIN('status', [3,4])->count();

                    $selected = DB::table('tab_training_status')
                        ->where('crt_id', $value->crtId)
                        ->where('role_id', 2)
                        ->where('status', 4)->count();
                    $approved = DB::table('tab_training_status')
                        ->where('crt_id', $value->crtId)
                        ->where('role_id', 2)
                        ->where('status', 1)->count();
                    $rejected = DB::table('tab_training_status')
                        ->where('crt_id', $value->crtId)
                        ->where('role_id', 2)
                        ->where('status', 2)->count();
                    $withdraw = DB::table('tab_training_status')
                        ->where('crt_id', $value->crtId)
                        ->where('role_id', 2)
                        ->where('status', 5)->count();
                } else {
                    $pending = DB::table('tab_training_status')
                        ->join('user_details', 'user_details.user_id', 'tab_training_status.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('states', 'states.id', '=', 'locations.state_id')
                        ->where('crt_id', $value->crtId)
                        ->where('locations.state_id', $state_id)
                        ->where('tab_training_status.role_id', 3)
                        ->where('tab_training_status.status', 3)->count();

                    $selected = DB::table('tab_training_status')
                        ->join('user_details', 'user_details.user_id', 'tab_training_status.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('states', 'states.id', '=', 'locations.state_id')
                        ->where('crt_id', $value->crtId)
                        ->whereIN('locations.state_id', $allstate_Id)
                        ->where('tab_training_status.role_id', 3)
                        ->where('tab_training_status.status', 4)->count();

                    $approved = DB::table('tab_training_status')
                        ->join('user_details', 'user_details.user_id', 'tab_training_status.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('states', 'states.id', '=', 'locations.state_id')
                        ->where('crt_id', $value->crtId)
                        ->where('locations.state_id', $state_id)
                        ->where('tab_training_status.role_id', 3)
                        ->where('tab_training_status.status', 1)->count();

                    $rejected = DB::table('tab_training_status')
                        ->join('user_details', 'user_details.user_id', 'tab_training_status.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('states', 'states.id', '=', 'locations.state_id')
                        ->where('crt_id', $value->crtId)
                        ->where('locations.state_id', $state_id)
                        ->where('tab_training_status.role_id', 3)
                        ->where('tab_training_status.status', 2)->count();

                    $withdraw = DB::table('tab_training_status')
                        ->join('user_details', 'user_details.user_id', 'tab_training_status.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('states', 'states.id', '=', 'locations.state_id')
                        ->where('crt_id', $value->crtId)
                        ->where('locations.state_id', $state_id)
                        ->where('tab_training_status.role_id', 3)
                        ->where('tab_training_status.status', 5)->count();


                    $leftpending = DB::table('tab_training_status')
                        ->where('crt_id', $value->crtId)
                        ->where('role_id', '>', 3)
                        ->whereIN('status', [3,4])->count();
                }


                $trArr = array();
                $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . ' to ' . date("d-m-Y", strtotime($value->end_date));

                if ($value->lastnominne == "" || $value->lastnominne == '0000-00-00 00:00:00') {
                    // $trArr['date_of_nomination'] = 'Not Applicable';
                    $trArr['date_of_nomination'] = 'To be nominated by HoG/SIO';
                    
                } else {
                    $trArr['date_of_nomination'] = date("d-m-Y", strtotime($value->lastnominne));
                }


                // $trArr['date_of_nomination'] = date("d-m-Y", strtotime($value->lastnominne));
                $trArr['trainingcategory'] = $value->trainingcategory;
                $trArr['crtId'] = $value->crtId;
                $trArr['title'] = $value->title;
                $trArr['start_date'] = $value->start_date;
                $trArr['end_date'] = $value->end_date;
                $trArr['last_approval'] = $value->last_approval;
                $trArr['nomination_required'] = $value->nomination_required;
                $trArr['track_id'] = $value->track_id;
                $trArr['description'] = $value->description;
                $trArr['address'] = $value->address;
                $trArr['dname'] = $value->dname;
                $trArr['design'] = $designation;
                $trArr['pending'] = $pending;
                $trArr['selected'] = $selected;
                $trArr['approved'] = $approved;
                $trArr['rejected'] = $rejected;
                $trArr['withdraw'] = $withdraw;
                $trArr['leftpending'] = $leftpending;

               $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
                
                // if ($value->mode_of_training == "0") {
                    $trArr['mode_of_training'] = $modeofname->name;
                // }else if($value->mode_of_training == "3"){
                //     $trArr['mode_of_training'] = "Classroom-Residency";
                // } else {
                //     $trArr['mode_of_training'] = "Online";
                // }

                if ($value->training_for == "PAN India") {
                    $trArr['training_for'] = "PAN India";
                } elseif ($value->training_for == "Head Quarter") {
                    $trArr['training_for'] = "Head Quarter";
                } elseif ($value->training_for == "State") {
                    $trArr['training_for'] = "State";
                }
                $trainingArr[$cnt] = (object) $trArr;
                $cnt++;
            }
        }
        $approvals = collect($trainingArr);

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($approvals)
            ->addIndexColumn()
            ->addColumn('nomination', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request, $officeLocation) {

                 if ($officeLocation == 0) {
                    if ($q->pending > 0) {
                        $pending = " $q->pending";
                    } else {
                        $pending = "";
                    }
                                    
                } else {
                    if ($q->selected > 0 || $q->pending > 0) {
                        $pending = $q->selected + $q->pending;
                    } else {
                        $pending = "";
                    }
                    
                }
                $date = date('Y-m-d H:i:s');
                if($q->start_date > $date){                
                
                if ($officeLocation == 0) {
                $view = '<a class="btn btn-success mb-1 ml-1 pending" href="' . route('admin.trainings.nominate_list', ['crt' => $q->crtId]) . '">View <span class="badge headerBadge1" style="color:#000;background-color:#fff;">' . $pending . '</span></a>';
                }else{
                $view = '<a class="btn btn-success mb-1 ml-1 pending" href="' . route('admin.trainings.selected_list', ['crt' => $q->crtId]) . '">View <span class="badge headerBadge1" style="color:#000;background-color:#fff;">' . $pending . '</span></a>';

                }
                if ($officeLocation == 0) {
                    if ($q->leftpending > 0 && strtotime($q->end_date) > strtotime(now())) {
                        if($q->nomination_required === 1){
                            Carbon::now()->format('d-m-Y');
                            //  dump(Carbon::now()->format('d-m-Y'), Carbon::parse($q->date_of_nomination)->format('d-m-Y'));
                            // if($q->date_of_nomination >= date('d-m-Y',strtotime(date('d-m-Y'))) ){
                            // if(Carbon::parse($q->date_of_nomination)->format('d-m-Y') >= Carbon::now()->format('d-m-Y') ){
                            //     $view .= '<a class="btn btn-warning mb-1 ml-1" style="color:#fff" id="34" title="Track Nominations at Lower Level"  href="track_user?crt=' . $q->crtId . '">Track <span class="badge headerBadge1" style="color:#000;background-color:#fff;" title="Pending Request at Lower Level">'
                            //     . $q->leftpending . '</span></a>';
                            // }else{
                            //     $view .= '<a class="btn btn-warning mb-1 ml-1" style="color:#fff" id="34" title="Track Nominations at Lower Level"  href="track_user?crt=' . $q->crtId . '">Track <span class="badge headerBadge1" style="color:#000;background-color:#fff;" title="Pending Request at Lower Level">'
                            //     . $q->leftpending . '</span></a>';
                            //     $view .= '<button type="button" class="btn btn-secondary" style="background: #4350f3;color: white;">Nomination Closed </button>';
                            // }

                            $dateOfNomination = Carbon::parse($q->date_of_nomination);
                                $currentDate = Carbon::now();
                                $isNominationOpen = $dateOfNomination->isSameDay($currentDate) || $dateOfNomination->isFuture();

                                $view .= '<a class="btn btn-warning mb-1 ml-1" style="color:#fff" id="34" title="Track Nominations at Lower Level" href="track_user?crt=' . $q->crtId . '">Track <span class="badge headerBadge1" style="color:#000;background-color:#fff;" title="Pending Request at Lower Level">'
                                    . $q->leftpending . '</span></a>';

                                if (!$isNominationOpen) {
                                    $view .= '<button type="button" class="btn btn-secondary" style="background: #4350f3;color: white;">Nomination Closed </button>';
                                }
                        }


                    } elseif ($q->leftpending > 0) {
                        $view .= '<a class="btn btn-warning mb-1 ml-1" style="color:#fff" id="34" title="Track Nominations at Lower Level"  href="track_user?crt=' . $q->crtId . '">&nbsp;&nbsp;Track &nbsp;&nbsp;&nbsp;</a>';
                    }
                }

            }else if($q->end_date > $date){
                if ($officeLocation == 0) {
                    $view = '<a class="btn btn-success mb-1 ml-1 pending" href="' . route('admin.trainings.nominate_list', ['crt' => $q->crtId]) . '">View </a> <br/> <button type="button" class="btn btn-primary active">Ongoing Training</button>';
                    }else{
                    $view = '<button type="button" class="btn btn-warning">Ongoing Training</button>';    
                    } 
            }else{
                if ($officeLocation == 0) {
                    $view = '<a class="btn btn-success mb-1 ml-1 pending" href="' . route('admin.trainings.nominate_list', ['crt' => $q->crtId]) . '">View </a> <br/> <button type="button" class="btn btn-primary">Completed</button>';
                    }else{
                    $view = '<button type="button" class="btn btn-primary">Completed</button>';    
                    }                  
            }

                return $view;
            })
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
                }

                return $view;
            })
            ->rawColumns(['actions', 'nomination', 'image'])
            ->make();
    }

//     public function fullTrainingList(Request $request)
//     {
//         $yearid = $request->input('year_id');

//         $tracks = "";
//         $studentid = auth()->user()->id;
//         $studentdetail  = Userdetail::where('user_id', $studentid)->first();
//         $departmentid =  $studentdetail->department_id;
//         $rmid =  $studentdetail->reportingmanager_id;

//         $officeLocation = 1;
//         if (isset(auth()->user()->id)) {
//             $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
//             if (count($user) > 0) {
//                 $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
//                 $officeLocation = $location[0]->parent_office_id;
//                 $state_id = $location[0]->state_id;
//             }
//         }

//         /********Change************ */

//         if ($officeLocation == 0) {
//             $office = ["Head Quarter", "PAN India"];
//         } else {
//             $office = ["State", "PAN India"];
//         }
//         $approvals = array();


//         $approvals   = DB::table('crttrainings')
//             ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
//             ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
//             ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
//             ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
//             ->select('categories.name as trainingcategory', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.title as title', 'crttrainings.description as description', 'crttrainings.state_id', 'venues.address', 'crttrainings.training_for', 'crttrainings.id AS crtId', 'designations.designation as dname', 'crttrainings.mode_of_training', 'crttrainings.lastnominne', 'crttrainings.last_approval', 'crttrainings.track_id', 'crttrainings.designationid')
//             ->where('crttrainings.status', 1)
//             ->where('crttrainings.year_id', $yearid)
//             ->where('crttrainings.nomination_required', 1)
//             //->whereDate('crttrainings.start_date', '>=', Carbon::now())
//             ->whereIn('crttrainings.training_for', $office)
//             ->groupby('crttrainings.id')
//             ->orderBy('crttrainings.id', 'desc')
//             ->get();

//         //dd($approvals);
//         $allow = 'false';
//         $trainingArr = array();
//         $cnt = 0;
//         foreach ($approvals as $key => $value) {
//             $allow = 'false';

//             if ($value->training_for == 'PAN India' || $value->training_for == 'Head Quarter') {
//                 $allow = 'true';
//             }
//             if ($value->state_id == $state_id && $value->training_for == 'State') {
//                 $allow = 'true';
//             }
//             //echo $allow;      
//             if ($allow == 'true') {
//                 if ($value->designationid == 1) {
//                     $designation = DB::table("crt_designations")
//                         ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
//                         ->where('crt_designations.crt_id', $value->crtId)
//                         ->select('designation')
//                         ->pluck('designation');
//                 } else {
//                     $designation = DB::table('fn_role_id')
//                         ->join('functional_role', 'functional_role.function_id', 'fn_role_id.role_id')
//                         ->where('fn_role_id.crt_id', $value->crtId)
//                         ->select('role_name')->pluck('role_name');
//                 }

// //|| 
//                 if ($officeLocation == 0) {
//                     $pending = DB::table('tab_training_status')
//                         ->where('crt_id', $value->crtId)
//                         ->where('role_id', 2)
//                         ->where('status', 3)->count();
//                     $leftpending = DB::table('tab_training_status')
//                         ->where('crt_id', $value->crtId)
//                         ->where('role_id', '>', 2)
//                         ->where('status', 3)->count();
//                 } else {
//                     $pending = DB::table('tab_training_status')
//                         ->join('user_details', 'user_details.user_id', 'tab_training_status.user_id')
//                         ->join('locations', 'locations.id', '=', 'user_details.office_id')
//                         ->join('states', 'states.id', '=', 'locations.state_id')
//                         ->where('crt_id', $value->crtId)
//                         ->where('locations.state_id', $state_id)
//                         ->where('tab_training_status.role_id', 3)
//                         ->where('tab_training_status.status', 3)->count();
//                     $leftpending = DB::table('tab_training_status')
//                         ->where('crt_id', $value->crtId)
//                         ->where('role_id', '>', 3)
//                         ->where('status', 3)->count();
//                 }


//                 $trArr = array();
//                 $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . ' - ' . date("d-m-Y", strtotime($value->end_date));

//                 if ($value->lastnominne == "") {
//                     $trArr['date_of_nomination'] = 'Not Applicable';
//                 } else {
//                     $trArr['date_of_nomination'] = date("d-m-Y", strtotime($value->lastnominne));
//                 }


//                 // $trArr['date_of_nomination'] = date("d-m-Y", strtotime($value->lastnominne));
//                 $trArr['trainingcategory'] = $value->trainingcategory;
//                 $trArr['crtId'] = $value->crtId;
//                 $trArr['title'] = $value->title;
//                 $trArr['start_date'] = $value->start_date;
//                 $trArr['end_date'] = $value->end_date;
//                 $trArr['last_approval'] = $value->last_approval;
//                 $trArr['track_id'] = $value->track_id;
//                 $trArr['description'] = $value->description;
//                 $trArr['address'] = $value->address;
//                 $trArr['dname'] = $value->dname;
//                 $trArr['design'] = $designation;
//                 $trArr['pending'] = $pending;
//                 $trArr['leftpending'] = $leftpending;

//                 if ($value->mode_of_training == "0") {
//                     $trArr['mode_of_training'] = "Classroom";
//                 } else {
//                     $trArr['mode_of_training'] = "Online";
//                 }
//                 if ($value->training_for == "PAN India") {
//                     $trArr['training_for'] = "PAN India";
//                 } elseif ($value->training_for == "Head Quarter") {
//                     $trArr['training_for'] = "Head Quarter";
//                 } elseif ($value->training_for == "State") {
//                     $trArr['training_for'] = "State";
//                 }
//                 $trainingArr[$cnt] = (object) $trArr;
//                 $cnt++;
//             }
//         }
//         $approvals = collect($trainingArr);

//         $has_view = true;
//         $has_edit = true;
//         $has_delete = true;
//         $has_publish = true;
//         $has_unpublish = true;

//         return DataTables::of($approvals)
//             ->addIndexColumn()
//             ->addColumn('nomination', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request, $officeLocation) {


//                 $view = '<a href="'.route('admin.trainings.nominate_list',['crt' => $q->crtId]).'" class="btn btn-xs btn-success mb-1" target="_blank">';
// //|| $officeLocation == 1
//                 if ($officeLocation == 0  ) { 
//                     if ($q->pending > 0 && strtotime($q->start_date) > strtotime(now())) {

//                         $view .= 'View <span class="badge headerBadge1" style="color:#000;background-color:#fff;" title="Pending Request">'
//                             . $q->pending . '</span>';
//                     } else {

//                         $view .= '&nbsp;&nbsp;View&nbsp;&nbsp;&nbsp;';
//                     }
//                     $view .= '</a>&nbsp;&nbsp;';
//                     if ($q->leftpending > 0 && strtotime($q->end_date) > strtotime(now())) {
//                         $view .= '<a class="btn btn-warning" style="color:#fff" id="34" title="Track Nominations at Lower Level"  href="track_user?crt=' . $q->crtId . '">Track <span class="badge headerBadge1" style="color:#000;background-color:#fff;" title="Pending Request at Lower Level">'
//                             . $q->leftpending . '</span></a>';
//                     } elseif ($q->leftpending > 0) {
//                         $view .= '<a class="btn btn-warning" style="color:#fff" id="34" title="Track Nominations at Lower Level"  href="track_user?crt=' . $q->crtId . '">&nbsp;&nbsp;Track &nbsp;&nbsp;&nbsp;</a>';
//                     }
//                 } else {
//                     if ($q->pending > 0 && strtotime($q->last_approval) > strtotime(now())) {

//                         $view .= 'View <span class="badge headerBadge1" style="color:#000;background-color:#fff;" title="Pending Request">'
//                             . $q->pending . '</span>';
//                     } else {

//                         $view .= '&nbsp;&nbsp;View&nbsp;&nbsp;&nbsp;';
//                     }
//                     $view .= '</a>&nbsp;&nbsp;';
//                 }

//                 return $view;
//             })
//             ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
//                 $view = "";
//                 $edit = "";
//                 $delete = "";
//                 if ($request->show_deleted == 1) {
//                     return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
//                 }

//                 return $view;
//             })
//             ->rawColumns(['actions', 'nomination', 'image'])
//             ->make();
//     }

    public function  csvToString($file, $delimiter)
    {
        $txt = array();
        if (($handle = fopen($file, 'r')) !== FALSE) {
            $i = 0;
            while (($lineArray = fgetcsv($handle, 4000, $delimiter, ',')) !== FALSE) {
               
                $txt[$lineArray[0]] = $lineArray[1];
                // for ($j = 0; $j < count($lineArray); $j++) {
                //         echo $lineArray[0].','.$lineArray[1];
                //     //   $arr[$i][$j] = $lineArray[$j];
                //   //  if (is_numeric($lineArray[$j])) {
                //         array_push($txt, rtrim($lineArray[$j]));
                //    // }
                // }
                $i++;
            }
            fclose($handle);
        }

        return $txt;
    }

    public function viewNominee(Request $request)
    {
        $userfile = $request->file('file');

         $crt = $request->input('crt');
        if ($userfile->getClientOriginalName()) {
            $filename = time() . '-' . $userfile->getClientOriginalName();
            // $size = $file->getSize() / 1024;
            $path = public_path() . '/storage/uploads/csv/' . $crt . '/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $userfile->move($path, $filename);
            $filepath = $path . $filename;

            $dataString = $this->csvToString($filepath, ',');
            
            $data_emp = array();
           
            $c=0;
            foreach ($dataString as $emp_code => $remark) {
               
                if($emp_code == "emp_code"){
                    if ($c++ == 0) continue;
                }else{

            $status = DB::table('users')->where('active', 1)->where('emp_code','=',$emp_code)->first();
                if($status != ''){
                
          $dataremark = TabTrainingUploadRemark::where('user_id','=',$status->id)->where('crt_id','=',$crt)->first();                
          
          if($dataremark ==''){                
            TabTrainingUploadRemark::insert(
                ['crt_id' => $crt, 'user_id'=>$status->id,'upload_remark' => $remark, 'status' => '1', 'upload_at' => '3','upload_by'=> auth()->user()->id]
            );
             }else{
            
                TabTrainingUploadRemark::where('id',$dataremark->id)->update(['upload_remark' => $remark,'upload_at' => '3','status' => '1','upload_by'=> auth()->user()->id]); 
            }  

            }

            }

            $data_emp[] = $emp_code;            
            }
                                 
            $approved  = DB::table('users')
                ->whereIn('emp_code', $data_emp)
                ->where('active', 1)
                ->pluck('users.id as user_id')->toArray();
            $usersinactive  = DB::table('users')
                ->whereIn('emp_code', $data_emp)
                ->where('active', 0)
                ->pluck('emp_code')->toArray();
              $usersinactive1 = implode(', ', $usersinactive);
              
            $repeated = 0;
            $tt = 0;
            
            $crt_id = $crt;
            $txt = "";
           $repeat = "<br>";
            if (is_array($approved) && !empty($approved)) {
                foreach ($approved as $userid) {

                 $samecrtanduser_id = DB::table('tab_training_status')->where('crt_id', $crt_id)->where('user_id', $userid)->first();                
                 $usertrack = DB::table('user_tracks')->where('user_id','=',auth()->user()->id)->first();                    
                 if($samecrtanduser_id !=''){                
                    DB::table('tab_training_status')->where('id', $samecrtanduser_id->id)->delete();
                    DB::table('tab_training_status_history')->where('tab_status_id', $samecrtanduser_id->id)->delete();                             
                }
                
                 $already = DB::table('tab_training_status')
                    ->join('users', 'users.id', 'tab_training_status.user_id')
                    ->where('tab_training_status.crt_id', $crt_id)
                    ->where('tab_training_status.user_id', $userid)->first();
                     
                    if (!$already) {
                        $ifuser = DB::table('users')->where('id', $userid)->get();
                        
                        if ($ifuser) {

                            if($usertrack->state_id != '44'){ 
                            $locations = DB::table('user_details')
                                ->join('locations', 'locations.id', '=', 'user_details.office_id')
                                ->join('states', 'states.id', '=', 'locations.state_id')
                                ->where('user_details.user_id', $userid)
                                ->select('states.state', 'states.id')->first();
                               
                                $locationsadmin = isset($locations->id)?$locations->id:''; 

                           if($locationsadmin ==''){
                            TabTrainingUploadRemark::where('user_id',$userid)->where('crt_id',$crt_id)->update(['status' => '0']);                              
                           }else{                           
                                $usertrack_city_admin = DB::table('users')
                                ->join('user_tracks', 'users.id', '=', 'user_tracks.user_id')
                                ->join('states', 'states.id', '=', 'user_tracks.state_id')
                                ->where('states.id', $locations->id)
                                ->where('users.is_admin', '1')
                                ->where('active', 1)
                                ->select('users.id', 'users.email')->first();

                            $stateAdmin = isset($usertrack_city_admin->id)?$usertrack_city_admin->id:'';

                            if($stateAdmin == ''){
                                TabTrainingUploadRemark::where('user_id',$userid)->where('crt_id',$crt_id)->update(['status' => '0']);                             
                            }else{  
                            $id = DB::table('tab_training_status')->insertGetId(array(
                                'crt_id' => $crt_id, 'user_id' => $userid, 'status' => '3', 'reportingmanager_id' => auth()->user()->id, 'role_id' => '3'));

                            $tt += DB::table('tab_training_status_history')->insert(
                                ['tab_status_id' => $id, 'user_id' => $userid, 'role_id' => '3', 'status' => '3', 'reportingmanager_id' => $stateAdmin]
                            );
                        }
                        }
                    }else{
                        $locations = DB::table('user_details')
                                ->join('locations', 'locations.id', '=', 'user_details.office_id')
                                ->join('states', 'states.id', '=', 'locations.state_id')
                                ->where('user_details.user_id', $userid)
                                ->select('states.state', 'states.id')->first();
                               
                                $locationsadmin = isset($locations->id)?$locations->id:''; 

                           if($locationsadmin ==''){
                            TabTrainingUploadRemark::where('user_id',$userid)->where('crt_id',$crt_id)->update(['status' => '0']);                              
                           }else{                           
                                $usertrack_city_admin = DB::table('users')
                                ->join('user_tracks', 'users.id', '=', 'user_tracks.user_id')
                                ->join('states', 'states.id', '=', 'user_tracks.state_id')
                                ->where('states.id', $locations->id)
                                ->where('users.is_admin', '1')
                                ->where('active', 1)
                                ->select('users.id', 'users.email')->first();

                            $stateAdmin = isset($usertrack_city_admin->id)?$usertrack_city_admin->id:'';

                            if($stateAdmin == ''){
                                TabTrainingUploadRemark::where('user_id',$userid)->where('crt_id',$crt_id)->update(['status' => '0']);                             
                            }else{  
                            $id = DB::table('tab_training_status')->insertGetId(array(
                                'crt_id' => $crt_id, 'user_id' => $userid, 'status' => '3', 'reportingmanager_id' => auth()->user()->id, 'role_id' => '2'));

                            $tt += DB::table('tab_training_status_history')->insert(
                                ['tab_status_id' => $id, 'user_id' => $userid, 'role_id' => '3', 'status' => '3', 'reportingmanager_id' => $stateAdmin]
                            );
                        }
                        }

                    }
                        } else {
                            $txt .= "Some employees not found";
                        }
                    } else {
                        $repeated = $repeated + 1;
                        $repeat .= " " . $already->emp_code . ",";
                    }                 

                }
            }
            if ($tt == count($approved)) {
                $response['error'] = false;
                $txt .= 'Nomination for selected candidates added.  <a  href="' . route('admin.trainings.nominate_list', ['crt' => $crt_id]) . '" class="btn btn-success">Nominations</a>';
                if($usersinactive1 !=''){
                    $txt .= "<div class='retired_officers'>Employee Code of Retired Officers:<br/>";
                    $txt .= rtrim($usersinactive1) . "</div>";
                }
            }
            if ($repeated > 0) {
                $response['error'] = true;
                $txt .= "Duplicate Employee Code:";
                $txt .= rtrim($repeat);
               if($usersinactive1 !=''){
                $txt .= "<div class='retired_officers'>Employee Code of Retired Officers:<br/>";
                $txt .= rtrim($usersinactive1) . "</div>";
            }
            }
            $response['txt'] = $txt;
        } else {
            $response['error'] = true;
            $response['txt'] = "No File Found";
        }
        return $response;
    }

     public function viewSelected(Request $request)
    {
        $userfile = $request->file('file');
        $crt = $request->input('crt');
        if ($userfile->getClientOriginalName()) {
            $filename = time() . '-' . $userfile->getClientOriginalName();
            // $size = $file->getSize() / 1024;
            $path = public_path() . '/storage/uploads/csv/' . $crt . '/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $userfile->move($path, $filename);
            $filepath = $path . $filename;

            $dataString = $this->csvToString($filepath, ',');            
            $data_emp = array();
            
            $c=0;
            foreach ($dataString as $emp_code => $remark) {
                if($emp_code == "emp_code"){
                    if ($c++ == 0) continue;
                }else{
            $status = DB::table('users')->where('active', 1)->where('emp_code','=',$emp_code)->first();
                if($status != ''){
          $dataremark = TabTrainingUploadRemark::where('user_id','=',$status->id)->where('crt_id','=',$crt)->first();       
            if($dataremark ==''){
                TabTrainingUploadRemark::insert(
                ['crt_id' => $crt, 'user_id'=>$status->id, 'upload_remark' => $remark, 'status' => '1', 'upload_at' => '4','upload_by'=> auth()->user()->id]
            );
            }else{
                TabTrainingUploadRemark::where('id',$dataremark->id)->update(['upload_remark' => $remark,'upload_at' => '4','status' => '1','upload_by'=> auth()->user()->id]); 
         }               
               
        }
            }
            $data_emp[] = $emp_code;
            
            }
            
            $approved  = DB::table('users')
                ->whereIn('emp_code', $data_emp)
                ->where('active', 1)
                ->pluck('users.id as user_id')->toArray();
            $usersinactive  = DB::table('users')
                ->whereIn('emp_code', $data_emp)
                ->where('active', 0)
                ->pluck('emp_code')->toArray();
              $usersinactive1 = implode(' , ', $usersinactive);

            $repeated = 0;
            $tt = 0;
            //  $user_id=$request->values;
            $crt_id = $crt;
            $txt = "";
            $repeat = "<br>";
            if (is_array($approved) && !empty($approved)) {
                foreach ($approved as $userid) {
                   
                    $samecrtanduser_id = DB::table('tab_training_status')->where('crt_id', $crt_id)->where('user_id', $userid)->first();                
                    $usertrack = DB::table('user_tracks')->where('user_id','=',auth()->user()->id)->first();               
                    if($samecrtanduser_id !=''){                
                       DB::table('tab_training_status')->where('id', $samecrtanduser_id->id)->delete();
                       DB::table('tab_training_status_history')->where('tab_status_id', $samecrtanduser_id->id)->delete();                             
                   }
                
                   
                    $already = DB::table('tab_training_status')
                    ->join('users', 'users.id', 'tab_training_status.user_id')
                    ->where('tab_training_status.crt_id', $crt_id)
                    ->where('tab_training_status.user_id', $userid)->first();

                    if (!$already) {
                        $ifuser = DB::table('users')->where('id', $userid)->get();
                        if ($ifuser) {

                            if($usertrack->state_id != '44'){ 

                                $locations = DB::table('user_details')
                                ->join('locations', 'locations.id', '=', 'user_details.office_id')
                                ->join('states', 'states.id', '=', 'locations.state_id')
                                ->where('user_details.user_id', $userid)
                                ->select('states.state', 'states.id')->first();

                                $locationsadmin = isset($locations->id)?$locations->id:''; 
                                if($locationsadmin ==''){
                                 TabTrainingUploadRemark::where('user_id',$userid)->where('crt_id',$crt_id)->update(['status' => '0']);  
                                }else{

                            $usertrack_city_admin = DB::table('users')
                                ->join('user_tracks', 'users.id', '=', 'user_tracks.user_id')
                                ->join('states', 'states.id', '=', 'user_tracks.state_id')
                                ->where('states.id', $locations->id)
                                ->where('users.is_admin', '1')
                                ->where('active', 1)
                                ->select('users.id', 'users.email')->first();

                            $stateAdmin = isset($usertrack_city_admin->id)?$usertrack_city_admin->id:'';

                            if($stateAdmin == ''){
                                TabTrainingUploadRemark::where('user_id',$userid)->where('crt_id',$crt_id)->update(['status' => '0']);                             
                            }else{  
                            $id = DB::table('tab_training_status')->insertGetId(array(
                                'crt_id' => $crt_id, 'user_id' => $userid, 'status' => '4', 'reportingmanager_id' => auth()->user()->id, 'role_id' => '3'
                            ));

                            $tt += DB::table('tab_training_status_history')->insert(
                                ['tab_status_id' => $id, 'user_id' => $userid, 'role_id' => '3', 'status' => '4', 'reportingmanager_id' => $stateAdmin]
                            );

                        }
                    }
                            
                            }else{                          

                            $locations = DB::table('user_details')
                                ->join('locations', 'locations.id', '=', 'user_details.office_id')
                                ->join('states', 'states.id', '=', 'locations.state_id')
                                ->where('user_details.user_id', $userid)
                                ->select('states.state', 'states.id')->first();

                                $locationsadmin = isset($locations->id)?$locations->id:''; 
                                if($locationsadmin ==''){
                                 TabTrainingUploadRemark::where('user_id',$userid)->where('crt_id',$crt_id)->update(['status' => '0']);  
                                }else{

                            $usertrack_city_admin = DB::table('users')
                                ->join('user_tracks', 'users.id', '=', 'user_tracks.user_id')
                                ->join('states', 'states.id', '=', 'user_tracks.state_id')
                                ->where('states.id', $locations->id)
                                ->where('users.is_admin', '1')
                                ->where('active', 1)
                                ->select('users.id', 'users.email')->first();

                            $stateAdmin = isset($usertrack_city_admin->id)?$usertrack_city_admin->id:'';

                            if($stateAdmin == ''){
                                TabTrainingUploadRemark::where('user_id',$userid)->where('crt_id',$crt_id)->update(['status' => '0']);                             
                            }else{  
                            $id = DB::table('tab_training_status')->insertGetId(array(
                                'crt_id' => $crt_id, 'user_id' => $userid, 'status' => '4', 'reportingmanager_id' => auth()->user()->id, 'role_id' => '2'
                            ));

                            $tt += DB::table('tab_training_status_history')->insert(
                                ['tab_status_id' => $id, 'user_id' => $userid, 'role_id' => '3', 'status' => '1', 'reportingmanager_id' => $stateAdmin]
                            );

                        }
                    }

                }

                        } else {
                            $txt .= "Some employees not found";
                        }
                    } else {
                        $repeated = $repeated + 1;
                        $repeat .= " " . $already->emp_code . ",";
                    }
                }
            }
            if ($tt == count($approved)) {
                $response['error'] = false;
                $txt .= 'Shortlisted for selected candidates added.  <a  href="' . route('admin.trainings.selected_list', ['crt' => $crt_id]) . '" class="btn btn-success">Shortlisted</a>';
                if($usersinactive1 !=''){
                    $txt .= "<div class='retired_officers'>Employee Code of Retired Officers:<br/>";
                    $txt .= rtrim($usersinactive1) . "</div>";
                }
            }
            if ($repeated > 0) {
                $response['error'] = true;
                $txt .= "Duplicate Employee Code:";
                $txt .= rtrim($repeat);
                if($usersinactive1 !=''){
                    $txt .= "<div class='retired_officers'>Employee Code of Retired Officers:<br/>";
                    $txt .= rtrim($usersinactive1) . "</div>";
                }
            }
            $response['txt'] = $txt;
        } else {
            $response['error'] = true;
            $response['txt'] = "No File Found";
        }
        return $response;
    }

    // public function viewNominee(Request $request)
    // {

   
    //     $userfile = $request->file('file');
    //     $crt = $request->input('crt');
    //     if ($userfile->getClientOriginalName()) {
    //         $filename = time() . '-' . $userfile->getClientOriginalName();
    //         // $size = $file->getSize() / 1024;
    //         $path = public_path() . '/storage/uploads/csv/' . $crt . '/';
    //         if (!file_exists($path)) {
    //             mkdir($path, 0777, true);
    //         }
    //         $userfile->move($path, $filename);
    //         $filepath = $path . $filename;

    //         function  csvToString($file, $delimiter)
    //         {
    //             $txt = array();
    //             if (($handle = fopen($file, 'r')) !== FALSE) {
    //                 $i = 0;
    //                 while (($lineArray = fgetcsv($handle, 4000, $delimiter, '"')) !== FALSE) {
    //                     for ($j = 0; $j < count($lineArray); $j++) {
    //                         //   $arr[$i][$j] = $lineArray[$j];
    //                         if (is_numeric($lineArray[$j])) {
    //                             array_push($txt, rtrim($lineArray[$j]));
    //                         }
    //                     }
    //                     $i++;
    //                 }
    //                 fclose($handle);
    //             }
    //             return $txt;
    //         }

    //         $dataString = csvToString($filepath, ',');


            
    //         // $selectCity = DB::table('users')->select('city')->whereIn('emp_code', $dataString)->first();
    //         // $city = DB::select('select city from users where emp_code = $dataString');
           
          

    //         // $approved  = DB::table('users')
    //         //     ->whereIn('emp_code', $dataString)
    //         //     ->where('city',  $selectCity)
    //         //     ->pluck('users.id as user_id')->toArray();

    //             $approved  = DB::table('users')
    //             ->whereIn('emp_code', $dataString)
    //             ->pluck('users.id as user_id')->toArray();

    //         //    dd($approved);
    //         $repeated = 0;
    //         $tt = 0;
    //         //  $user_id=$request->values;
    //         $crt_id = $crt;
    //         $txt = "";
    //         $repeat = "Some employees are already added.<br>";
    //         if (is_array($approved) && !empty($approved)) {
    //             foreach ($approved as $userid) {
    //                 $already = DB::table('tab_training_status')->join('users', 'users.id', 'tab_training_status.user_id')->where('tab_training_status.crt_id', $crt_id)->where('tab_training_status.user_id', $userid)->first();

    //                 if (!$already) {
    //                     $ifuser = DB::table('users')->where('id', $userid)->get();
    //                     if ($ifuser) {

    //                         $locations = DB::table('user_details')
    //                             ->join('locations', 'locations.id', '=', 'user_details.office_id')
    //                             ->join('states', 'states.id', '=', 'locations.state_id')
    //                             ->where('user_details.user_id', $userid)
    //                             ->select('states.state', 'states.id')->first();

    //                         // $usertrack_city_admin = DB::table('users')
    //                         //     ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //                         //     ->join('locations', 'locations.id', '=', 'user_details.office_id')
    //                         //     ->where('users.is_admin', '1')
    //                         //     ->where('locations.state_id', $locations->id)
    //                         //     ->where('active', 1)
    //                         //     ->select('users.id', 'users.email')->first();

    //                         $usertrack_city_admin = DB::table('users')
    //                                 ->join('user_tracks', 'users.id', '=', 'user_tracks.user_id')
    //                                 ->join('states', 'states.id', '=', 'user_tracks.state_id')
    //                                 ->where('states.id',$locations->id)
    //                                 ->where('users.is_admin', '1')
    //                                 ->where('active', 1)
    //                                 ->select('users.id', 'users.email')->first();

    //                         $stateAdmin = $usertrack_city_admin->id;

    //                         $id = DB::table('tab_training_status')->insertGetId(array(
    //                             'crt_id' => $crt_id, 'user_id' => $userid, 'status' => '3', 'reportingmanager_id' => auth()->user()->id, 'role_id' => '2'
    //                         ));

    //                         $tt += DB::table('tab_training_status_history')->insert(
    //                             ['tab_status_id' => $id, 'user_id' => $userid, 'role_id' => '3', 'status' => '1', 'reportingmanager_id' => $stateAdmin]
    //                         );
    //                     } else {
    //                         $txt .= "Some employees not found";
    //                     }
    //                 } else {
    //                     $repeated = $repeated + 1;
    //                     $repeat .= " " . $already->emp_code;
    //                 }
    //             }
    //         }
    //         if ($tt == count($approved)) {
    //             $response['error'] = false;
    //             $txt .= 'Nomination for selected candidates added.  <a  href="'.route('admin.trainings.nominate_list',['crt' => $crt_id]).'" class="btn btn-success">Pending Nominations</a>';
    //         }
    //         if ($repeated > 0) {
    //             $response['error'] = true;
    //             $txt .= "Some of the Users are already nominated.";

    //             $txt .= rtrim($repeat);
    //         }
    //         $response['txt'] = $txt;
    //     } else {
    //         $response['error'] = true;
    //         $response['txt'] = "No File Found";
    //     }
    //     return $response;
    // }

    public function track_user(Request $request)
    {
        $crtid = $request->crt;

        $approval   = DB::table('tab_training_status')
            ->join('users', 'users.id', 'tab_training_status.user_id')
            ->join('digital_user_details', 'users.emp_code', 'digital_user_details.empcode')
            ->join('users as rep', 'rep.id', 'tab_training_status.reportingmanager_id')
            ->select('tab_training_status.workex_text_content','users.emp_code','users.superannuation_date','digital_user_details.designation_from', 'users.first_name', 'users.last_name', 'users.email', 'digital_user_details.designation', 'digital_user_details.place_of_posting', 'digital_user_details.state', 'rep.emp_code as repempcode', 'rep.first_name as rep_first_name', 'rep.last_name  as rep_last_name', 'rep.email  as rep_email', 'tab_training_status.*')
	     ->whereIN('tab_training_status.status', [3,4])->where('tab_training_status.crt_id', $crtid)->where('tab_training_status.role_id', '>', 2)
            ->get();
           
        $crt_details = DB::table('crttrainings')->where('id', $crtid)->first();
        return view('backend.trainings.track_update', compact('approval', 'crt_details'));
    }

    public function nominate_lists(Crttraining $crt)
    {
        $crtid = array();
        $studentid = auth()->user()->id;
        $officeLocation = 1;

        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $hq = $location[0]->state_id;
            }
        }
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        $crt_name   = $crt;
        $user_track = DB::table('user_tracks')->where('user_id', auth()->user()->id)->where('track_id', $crt_name->track_id)->where('state_id', $hq)->first();

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();
        // $officeLocation = 1;

        // if (isset(auth()->user()->id)) {
        //     $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
        //     if (count($user) > 0) {
        //         $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
        //         $officeLocation = $location[0]->parent_office_id;
        //     }
        // }
        
        $adminstateid = DB::table('user_tracks')->where('user_id', auth()->user()->id)->pluck('state_id');

        return view('backend.trainings.nomination-list', compact('year', 'crt_name', 'officeLocation', 'user_track','adminstateid'));
    }

    public function selected_lists(Crttraining $crt)
    {
        $crtid = array();
        $studentid = auth()->user()->id;
        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $hq = $location[0]->state_id;
            }
        }
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        $crt_name   = $crt;
        $user_track = DB::table('user_tracks')->where('user_id', auth()->user()->id)->where('track_id', $crt_name->track_id)->where('state_id', $hq)->first();

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();
        // $officeLocation = 1;
        // if (isset(auth()->user()->id)) {
        //     $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
        //     if (count($user) > 0) {
        //         $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
        //         $officeLocation = $location[0]->parent_office_id;
        //     }
        // }

        $adminstateid = DB::table('user_tracks')->where('user_id', auth()->user()->id)->pluck('state_id');

        return view('backend.trainings.selected-list', compact('year', 'crt_name', 'officeLocation', 'user_track','adminstateid'));
    }
    public function approved_lists(Crttraining $crt)
    {
        $crtid = array();
        $studentid = auth()->user()->id;
        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $hq = $location[0]->state_id;
            }
        }
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        $crt_name   = $crt;
        $user_track = DB::table('user_tracks')->where('user_id', auth()->user()->id)->where('track_id', $crt_name->track_id)->where('state_id', $hq)->first();

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();
        // $officeLocation = 1;
        // if (isset(auth()->user()->id)) {
        //     $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
        //     if (count($user) > 0) {
        //         $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
        //         $officeLocation = $location[0]->parent_office_id;
        //     }
        // }

        $reportingmanagerwithdrawn  = DB::table('tab_training_status')->where('reportingmanager_id',$studentid)->where('role_id','3')->where('status','1')->where('crt_id',$crt_name->id)->count();

        return view('backend.trainings.training-approved-list', compact('year', 'crt_name', 'officeLocation', 'user_track','reportingmanagerwithdrawn'));
    }

    public function rejected_lists(Crttraining $crt)
    {
        $crtid = array();
        $studentid = auth()->user()->id;
        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $hq = $location[0]->state_id;
            }
        }
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        $crt_name   = $crt;
       
        $user_track = DB::table('user_tracks')->where('user_id', auth()->user()->id)->where('track_id', $crt_name->track_id)->where('state_id', $hq)->first();

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();
        // $officeLocation = 1;
        // if (isset(auth()->user()->id)) {
        //     $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
        //     if (count($user) > 0) {
        //         $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
        //         $officeLocation = $location[0]->parent_office_id;
        //     }
        // }
        $today = Carbon::now()->format('Y-m-d H:m:s');
       

        $training = DB::table('crttrainings')->select('id','title','start_date','end_date')
        ->where('category_id','=',$crt_name->category_id)->where('status','=','1')
        ->where('start_date','>',$today)->get();

        return view('backend.trainings.rejected-list', compact('year', 'crt_name', 'officeLocation', 'user_track','training'));
    }

    public function withdraw_lists(Crttraining $crt)
    {
        $crtid = array();
        $studentid = auth()->user()->id;
        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $hq = $location[0]->state_id;
            }
        }
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        $crt_name   = $crt;
        $user_track = DB::table('user_tracks')->where('user_id', auth()->user()->id)->where('track_id', $crt_name->track_id)->where('state_id', $hq)->first();

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();
        // $officeLocation = 1;
        // if (isset(auth()->user()->id)) {
        //     $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
        //     if (count($user) > 0) {
        //         $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
        //         $officeLocation = $location[0]->parent_office_id;
        //     }
        // }

        return view('backend.trainings.withdraw-list', compact('year', 'crt_name', 'officeLocation', 'user_track'));
    }

//     public function nominate_lists(Crttraining $crt)
//     {
     
//         $crtid = array();
//         $studentid = auth()->user()->id;
//         $officeLocation = 1;
//         if (isset(auth()->user()->id)) {
//             $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
//             if (count($user) > 0) {
//                 $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
//                 $officeLocation = $location[0]->parent_office_id;
//                 $hq = $location[0]->state_id;
//             }
//         }

//         $studentdetail  = Userdetail::where('user_id', $studentid)->first();
//         $departmentid =  $studentdetail->department_id;

//         $crt_name   = $crt;
//         $user_track = DB::table('user_tracks')->where('user_id', auth()->user()->id)->where('track_id', $crt_name->track_id)->where('state_id', $hq)->first();

//         $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();
//         $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'desc')->pluck('year', 'id');

//         $authUser = DB::table('digital_user_details')
//             ->where('empcode', auth()->user()->emp_code)
//             ->select('*')->first();
//         $officeLocation = 1;
//         if (isset(auth()->user()->id)) {
//             $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
//             if (count($user) > 0) {
//                 $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
//                 $officeLocation = $location[0]->parent_office_id;
//             }
//         }
//         $mailsend = '<p>à¤ªà¥à¤°à¤¿à¤¯ à¤¸à¤¹à¤¯à¥‹à¤—à¥€,</p>
// <pre>
// à¤®à¥à¤à¥‡ à¤†à¤ªà¤•à¥‹ à¤¯à¤¹ à¤¬à¤¤à¤¾à¤¤à¥‡ à¤¹à¥à¤  à¤–à¥à¤¶à¥€  à¤¹à¥ˆ à¤•à¤¿ à¤‘à¤¨à¤²à¤¾à¤‡à¤¨ à¤¸à¤¤à¥à¤° à¤®à¥‡à¤‚ à¤­à¤¾à¤— à¤²à¥‡à¤¨à¥‡ à¤•à¥‡ à¤²à¤¿à¤
// à¤†à¤ªà¤•à¤¾ à¤¨à¤¾à¤®à¤¾à¤‚à¤•à¤¨ à¤¸à¥à¤µà¥€à¤•à¤¾à¤° à¤•à¤° à¤²à¤¿à¤¯à¤¾ à¤—à¤¯à¤¾ à¤¹à¥ˆà¥¤ à¤®à¥à¤à¥‡ à¤¯à¤¹ à¤­à¥€ à¤¸à¥‚à¤šà¤¿à¤¤ à¤•à¤°à¤¨à¤¾ à¤¹à¥ˆ à¤•à¤¿ à¤†à¤ª à¤¨à¥€à¤šà¥‡ à¤¦à¤¿à¤ à¤—à¤
// à¤²à¤¿à¤‚à¤• à¤•à¥‡ à¤®à¤¾à¤§à¥à¤¯à¤® à¤¸à¥‡ à¤‡à¤¸ à¤¸à¤¤à¥à¤° à¤®à¥‡ à¤­à¤¾à¤— à¤²à¥‡ à¤¸à¤•à¤¤à¥‡ à¤¹à¥ˆà¤‚à¥¤';
//         if (isset($crt_name->slot) && $crt_name->slot) {
//             $mailsend .=  '  à¤¸à¤¤à¥à¤° ' . $crt_name->slot . ' à¤¬à¤œà¥‡ à¤¶à¥à¤°à¥‚ à¤¹à¥‹à¤—à¤¾à¥¤
// ';
//         }
//         $mailsend .=  '
// à¤•à¥ƒà¤ªà¤¯à¤¾ à¤§à¥à¤¯à¤¾à¤¨ à¤¦à¥‡à¤‚, à¤†à¤ª à¤¸à¥‰à¤«à¥à¤Ÿà¤µà¥‡à¤¯à¤° à¤®à¥‡à¤‚ à¤‰à¤ªà¤²à¤¬à¥à¤§ à¤•à¤°à¤¾à¤ à¤—à¤ à¤®à¤¾à¤§à¥à¤¯à¤®, &ldquo;à¤¹à¤¾à¤¥&rdquo; à¤‰à¤ à¤¾à¤•à¤° à¤¯à¤¾ à¤šà¥ˆà¤Ÿ à¤¬à¥‰à¤•à¥à¤¸  
// à¤•à¥‡ à¤®à¤¾à¤§à¥à¤¯à¤® à¤¸à¥‡ (à¤¸à¤¤à¥à¤° à¤µà¥à¤¯à¤¾à¤–à¥à¤¯à¤¾à¤¨ à¤•à¥€ à¤¸à¤®à¤¾à¤ªà¥à¤¤à¤¿ à¤•à¥‡ à¤¬à¤¾à¤¦) à¤µà¤¿à¤·à¤¯ à¤ªà¤° à¤…à¤ªà¤¨à¥‡ à¤ªà¥à¤°à¤¶à¥à¤¨ à¤ªà¥‚à¤› à¤¸à¤•à¤¤à¥‡ à¤¹à¥ˆà¤‚à¥¤
// à¤†à¤ªà¤¸à¥‡ à¤…à¤¨à¥à¤°à¥‹à¤§ à¤¹à¥ˆ à¤•à¤¿ à¤²à¥‰à¤—à¤¿à¤¨ à¤•à¥‡ à¤²à¤¿à¤ à¤‰à¤ªà¤¯à¥‹à¤—à¤•à¤°à¥à¤¤à¤¾ à¤¨à¤¾à¤® à¤•à¥‡ à¤°à¥‚à¤ª à¤®à¥‡à¤‚ à¤•à¤°à¥à¤®à¤šà¤¾à¤°à¥€ à¤•à¥‹à¤¡ à¤•à¥‡ à¤¸à¤¾à¤¥ à¤…à¤ªà¤¨à¥‡ à¤¨à¤¾à¤® à¤•à¤¾ à¤‰à¤ªà¤¯à¥‹à¤— à¤•à¤°à¥‡à¤‚à¥¤

// </pre>

// <p>à¤¸à¤¾à¤¦à¤° à¤ªà¥à¤°à¤£à¤¾à¤®,</p>

// <p>Dear Colleague,</p>

// <p>I am pleased to inform you that your nomination for participating in the online session has <br>
// been accepted. I am also to inform you that you can participate to view this session through <br>
// the link that is given below.<br/>&nbsp;';
//         if (isset($crt_name->slot) && $crt_name->slot) {
//             $mailsend .=  ' The session will start at ' . $crt_name->slot . '.&nbsp;<br/>';
//         }
//         $mailsend .=  'Kindly note that you may ask your question (after the end of the session  <br>
// lecture) by raising your hand or by typing your question through the chat box&nbsp;provided <br>
// in the software.<br/>
// You are requested to use your name with employee code as username for login. </p>

// <p><br />
// <strong>URL</strong>&nbsp;:&nbsp;<br />
// <strong>Conference ID</strong>:&nbsp;<br />
// <strong>Password</strong>&nbsp;:&nbsp;</p>

// <p>Regards,</p>

// ';
//         if ($authUser->fullname_hindi) {
//             $mailsend .=  '<p><strong>' . $authUser->fullname_hindi . '</strong></strong>&nbsp;/&nbsp;';
//         }
//         $mailsend .=  $authUser->emp_title . ' ' . $authUser->fullname . '</p>
// <p><strong>' . $authUser->designation . '</strong></p>
// ';
//         if ($authUser->place_of_posting_hindi) {
//             $mailsend .= '<p><strong>' . $authUser->place_of_posting_hindi . '</strong></p>';
//         }
//         $mailsend .= '<p><strong>' . $authUser->place_of_posting . '</strong></p>
// <p><strong>à¤°à¤¾à¤·à¥à¤Ÿà¥à¤°à¥€à¤¯&nbsp;à¤¸à¥‚à¤šà¤¨à¤¾&nbsp;à¤µà¤¿à¤œà¥à¤žà¤¾à¤¨&nbsp;à¤•à¥‡à¤‚à¤¦à¥à¤°,</strong></p>
// <p>National Informatics Centre,</p>
// <p><strong>à¤¸à¥€à¤œà¥€à¤“&nbsp;à¤•à¥‰à¤®à¥à¤ªà¥à¤²à¥‡à¤•à¥à¤¸,&nbsp;à¤¨à¤ˆ&nbsp;à¤¦à¤¿à¤²à¥à¤²à¥€&nbsp;-110003</strong></p>
// <p>CGO Complex, New Delhi-110003</p>
// <p><strong>à¤«à¥‹à¤¨:&nbsp;<a href="callto:011-24305939" onclick="window.top.Com_Zimbra_Phone.unsetOnbeforeunload()">011-24305939</a>,&nbsp;à¤†à¤ˆà¤ªà¥€: 5939,&nbsp;à¤®à¥‹à¤¬à¤¾à¤‡à¤²:&nbsp;<a href="callto:' . $authUser->mobile . '" onclick="window.top.Com_Zimbra_Phone.unsetOnbeforeunload()">' . $authUser->mobile . '</a></strong></p>
// <p>Phone:&nbsp;<a href="callto:011-24305939" onclick="window.top.Com_Zimbra_Phone.unsetOnbeforeunload()">011-24305939</a>,&nbsp;IP :&nbsp;5939,&nbsp;Mobile:&nbsp;<a href="callto:' . $authUser->mobile . '" onclick="window.top.Com_Zimbra_Phone.unsetOnbeforeunload()">' . $authUser->mobile . '</a>&nbsp;</p>
// <p>&nbsp;</p>';




//         return view('backend.trainings.nomination-list', compact('year', 'yearData', 'crt_name', 'officeLocation', 'mailsend', 'authUser', 'user_track'));
//     }
    public function subordinate_list(Request $request)
    {
        $id = $request->input('crt');
        $crtid = array();
        $studentid = auth()->user()->id;
       

        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
       
        $crt_name   = DB::table('crttrainings')->where('id', $id)->where('status', '1')->select('*')->first();

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'desc')->pluck('year', 'id');

        $authUser = DB::table('digital_user_details')
            ->where('empcode', auth()->user()->emp_code)
            ->select('*')->first();
        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            }
        }
       
        return view('backend.trainings.subordinate-list', compact('year', 'yearData', 'crt_name', 'officeLocation', 'authUser'));
    }

   public function selected_list(Crttraining $crt,Request $request)
    {

        // $id = $request->input('crtId');

        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $stateId = $location[0]->state_id;
                if($stateId == 44){
                    $allstate_Id = '';
                }else{
                    $usertracks =  DB::table('user_tracks')->select('state_id')->where('user_id',auth()->user()->id)->get();
                    $state_Id = [];
                    foreach ($usertracks as $usertracksval) {
                        $state_Id[] = $usertracksval->state_id;                   
                    }
                    // Push $stateId into the array
                    $state_Id[] = $stateId;
                    // Make the array unique
                    $allstate_Id = array_unique($state_Id);
                }
                
            }
        }        

        // if ($officeLocation == 0) {
            $approvals   = DB::table('tab_training_status')
                ->join('users', 'tab_training_status.user_id', '=', 'users.id')
                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
                ->select('digital_user_details.designation_from','digital_user_details.fullname AS name','digital_user_details.superannuation_date as superannuation', 'digital_user_details.designation as dname', 'digital_user_details.place_of_posting','tab_training_status.workex_text_content', 'tab_training_status.id as tid', 'users.emp_code','users.id as uid', 'tab_training_status.nominate_date as statusdate', 'locations.state_id', 'tab_training_status.status as status', 'locations.office_name','tab_training_status.action_on as acton', 'tab_training_status.category as mainwaitcat','digital_user_details.email')
                //->where('tab_training_status.status', '=', 4)   
                ->where('users.active',1)              
                ->where('tab_training_status.crt_id', $crt->id);
                
            if($officeLocation == 0){
                $approvals->where('tab_training_status.status', '=', 4)->where('tab_training_status.role_id', '=', 2);
            }else{
                $approvals->whereIn('tab_training_status.status',[3,4])->whereIn('locations.state_id', $allstate_Id)->where('tab_training_status.role_id', '=', 3);
            }

            $approvals = $approvals->orderBy('users.emp_code', 'asc')->get(); 

        // } else {

        //     $approvals   = DB::table('tab_training_status')
        //         ->join('users', 'tab_training_status.user_id', '=', 'users.id')
        //         ->join('user_details', 'users.id', '=', 'user_details.user_id')
        //         ->join('locations', 'user_details.office_id', '=', 'locations.id')
        //         ->join('designations', 'user_details.designation_id', '=', 'designations.id')
        //         ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
        //         ->select('tab_training_status.workex_text_content', 'tab_training_status.id as tid', 'users.emp_code', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS name"), 'users.id as uid', 'users.email as email', 'digital_user_details.superannuation_date as superannuation', 'digital_user_details.mobile as phone', 'tab_training_status.nominate_date as statusdate', 'locations.state_id', 'tab_training_status.status as status', 'locations.office_name', 'designations.designation as dname', 'digital_user_details.*', 'tab_training_status.action_on as acton', 'tab_training_status.category as mainwaitcat')
        //         ->where('tab_training_status.status', '=', 4)
        //         
        //         
        //         ->where('tab_training_status.crt_id', $crt->id)
        //         ->orderBy('users.emp_code', 'asc')
        //         ->get();
        // }

        $trainingArr = array();
        $cnt = 0;
        foreach ($approvals as $key => $value) {
            $trArr = array();
            $stateId = $value->state_id;
            if (is_numeric($stateId)) {
                $statename = DB::table('states')->where('id', $stateId)->value('state');
                $training_approval_details = DB::table('training_approval_details')->where('state_id', $stateId)->where('trng_id', $crt->id)->value('main');
            } else {

                $statename = $stateId;
            }
            if($stateId =='44'){
                $trArr['place_of_posting'] = $value->place_of_posting;       
            }else{
                $trArr['place_of_posting'] = $value->place_of_posting;
            }
            $trArr['mainlist'] = $training_approval_details;

            $trArr['id'] = $value->tid;
            $trArr['mainwaitcat'] = $value->mainwaitcat;
            $trArr['emp_code'] = $value->emp_code;
            $trArr['name'] = $value->name;
            $trArr['email'] = $value->email;
            $trArr['emp_name_actions'] = $value->name;
            $trArr['workex_text_content'] = $value->workex_text_content;
            //$trArr['phone'] = $value->phone;
            $trArr['crt'] = $crt;
            $trArr['crtid'] = $crt->id;
            $trArr['category_id'] = $crt->category_id;

           // $trArr['place_of_posting'] = $value->place_of_posting . ' ' . $statename;
            if ($officeLocation == 0) {
                $trArr['last_approval'] = date('d-m-Y', strtotime($crt->start_date));
                /**
                 *  logged in user is hq admin
                 * 
                 */
                $trArr['admintype'] = 2;
            } else {
                $trArr['last_approval'] = $crt->last_approval;
                /**
                 *  logged in user is state admin
                 * 
                 */
                $trArr['admintype'] = 3;
            }
            //$trArr['recieved_date'] = date('d-m-Y h:i:s', strtotime($value->acton));

            $trArr['status'] = $value->status;
            $trArr['state'] = $statename;
            //$trArr['reporting_name'] = $value->reporting_off_name;
           // $trArr['reporting_email'] = $value->reporting_off_email;
           // $trArr['hod_name'] = $value->hodname;
            //$trArr['hod_email'] = $value->hod_email;
            //$trArr['hog_name'] = $value->hogname;
            //$trArr['hog_email'] = $value->hog_email;
            $trArr['dname'] = $value->dname;
            $trArr['superannuation'] = date("d-m-Y", strtotime($value->superannuation));
            $trArr['designation_from'] = date("d-m-Y", strtotime($value->designation_from));
            $trArr['uid'] = $value->uid;
            $trArr['statusdate'] = date("d-m-Y H:m:s", strtotime($value->statusdate));
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $approvals = collect($trainingArr);
        $has_delete = true;

        return DataTables::of($approvals)
            ->addIndexColumn()
            ->addColumn('crt_checkbox', function ($q) use ($has_delete, $request) {

                $view = "";
                $view = "<input type='checkbox' data_id3='1'  id='check_box' data_id4='" . $q->mainwaitcat . "' name='crtid[]' class='checkbox' onclick='javascript: checkdatamainwait(this);' data_id2='" . $q->id . "' value='" . $q->id . "'/><button class='emp_id_details btn btn-xs btn-success mb-1 d-none' onclick='javascript: user(this);' data_id='" . $q->uid . "' style='color:blue'>Training Attended</button>";
                return $view;
            })
            ->addColumn('emp_name_actions', function ($q) use ($has_delete, $request) {
                $duplicateid = DB::table('multiple_training')->select('crt_id')->where('duplicate_id',$q->crtid)->first();
               
                if($duplicateid !=''){

            $allduplicateid = DB::table('multiple_training')->where('crt_id',$duplicateid->crt_id)->pluck('duplicate_id')->toArray();
             
             array_push($allduplicateid,$duplicateid->crt_id);     
            

                $sametrainingnomination = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.end_date')
                    ->where('tab_training_status.status', '=', '3')
                    ->where('user_id', '=', $q->uid)
                    ->whereIn('crt_id',$allduplicateid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())->count();
                
                $sametrainingapproved = DB::table('tab_training_status')
                ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                ->select('crttrainings.end_date')
                ->where('tab_training_status.status', '=', '1')
                ->where('user_id', '=', $q->uid)
                ->whereIn('crt_id',$allduplicateid)
                ->count();
                    
            }else{
                    $sametrainingnomination = '';
                    $sametrainingapproved = '';
                }
                $view = "";
                if(!empty($sametrainingnomination) && !empty($sametrainingapproved)){
                    $view = '<span style="color:red">'.$q->name.'</span>';
                }else{
                    $view = $q->name;
                }
                
                return $view;
            })
            ->addColumn('traininguser', function ($q) use ($has_delete, $request) {
                $view = "";
                // $view .= $q->name;
                
                $trainingnomination = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '3')->get();
                $usertrainingnomination = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingnomination, 'type' => 'Applied for Nomination:-'])
                    ->render();

                $trainingshortlisted = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '4')->get();
                $usertrainingshortlisted = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingshortlisted, 'type' => 'Shortlisted:-'])
                    ->render();
                $trainingapproved = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '1')->get();
                $usertrainingapproved = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingapproved, 'type' => 'Approved:-'])
                    ->render();
                $trainingwaitlisted = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '2')->get();
                $usertrainingwaitlisted = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingwaitlisted, 'type' => 'Waitlisted:-'])
                    ->render();
                $trainingwithdraw = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '5')->get();
                $usertrainingwithdraw = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingwithdraw, 'type' => 'Withdraw:-'])
                    ->render();                

                $view = $usertrainingnomination . '' . $usertrainingshortlisted . '' . $usertrainingapproved . '' . $usertrainingwaitlisted . '' . $usertrainingwithdraw;

                return $view;
            })
           
            ->addColumn('trainingprerionsattended', function ($q) use ($has_delete, $request) {
                $traininguser = DB::table('attendances_history')
                ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                ->where('attendances_history.user_id', '=', $q->uid)
                ->where('attendances_history.present', '=', '1')
                ->groupBy('attendances.training_id')
                ->orderBy('crttrainings.start_date','desc')
                ->get();
                $traininguser_id = DB::table('attendances_history')
                ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                ->where('attendances_history.user_id', '=', $q->uid)
                ->where('attendances_history.present', '=', '1')
                ->groupBy('attendances.training_id')
                ->pluck('crttrainings.id')
                ->toArray();
               

                $user_training_name = view('backend.datatable.user_training_name_attended')
                ->with(['traininguser' => $traininguser, 'type' => 'Attended:-'])
                ->render();   

                $trainingapproved = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                   ->whereNotIn('tab_training_status.crt_id', $traininguser_id)
                   ->whereDate('crttrainings.end_date','<=', Carbon::now())
                    ->where('tab_training_status.status', '=', '1')
                    ->orderBy('crttrainings.start_date','desc')
                    ->get();

                $usertrainingapproved = view('backend.datatable.user_training_name_attended')
                    ->with(['traininguser' => $trainingapproved, 'type' => 'Approved (Not Attended):-'])
                    ->render();  
            
                $trainingwithdraw = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.start_date','<=', Carbon::now())
                    ->where('tab_training_status.status', '=', '5')->get();
                
                $usertrainingwithdraw = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingwithdraw, 'type' => 'Withdraw:-'])
                    ->render();

                $view = $user_training_name.''.$usertrainingapproved.''.$usertrainingwithdraw;
               
                return $view;
            })
            ->addColumn('traininglastsixmonth', function ($q) use ($has_delete, $request) {
                $trainingcategories = DB::table('attendances_history')
                    ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                    ->where('attendances_history.present', '=', '1')
                    ->where('attendances_history.user_id', '=', $q->uid)
                    ->whereDate('attendence_date', '>=', Carbon::now()->subMonths(6))
                    ->groupBy('attendances.training_id')
                    ->count();                      
                   if($trainingcategories == '0'){
                    $view = 'No';
                   }else{
                    $view = '<strong style="color: black;">Yes</strong>';
                   }
                return $view;
            })
            ->addColumn('actions', function ($q) use ($has_delete, $request) {
                $view = "";
                $edit = "";
                $editse = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
                }
                $text = 'javascript: return confirm("Approve nomination of ' . $q->name . ' for Training ' . $q->crt->title . ' on ' . date('d-m-Y', strtotime($q->crt->start_date)) . '");';
                $edit = "<a href='" . url('/user/approved?approvals=' . $q->id . '&user=' . $q->admintype . '&waitlist=' . 1) . "'
                    class='btn btn-xs btn-success mb-1 approvebtn' data_id3='1' onclick='" . $text . "'>Approve</a> &nbsp;";
                $view .= $edit;

                // if ($has_delete) {
                //     $delete = view('backend.datatable.action-reject')
                //         ->with(['route' => route('admin.trainings.reject', ['approvals' => $q->id])])
                //         ->render();
                //     $view .= $delete;
                // }
                return $view;
            })

            ->rawColumns(['traininglastsixmonth','trainingprerionsattended','traininguser', 'trainingcategories', 'emp_name_actions', 'crt_checkbox', 'actions', 'image',])
            ->make();
    }

    public function nominate_list(Crttraining $crt,Request $request)
    {
        if($request->cutof_date == null){
            $cutof_date = '';
        }else{
            $cutof_date = date('d-m-Y', strtotime($request->cutof_date));
        }        
        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $stateId = $location[0]->state_id;
            }
        }
       

        // if ($officeLocation == 0) {
            $approvals   = DB::table('tab_training_status')
                ->join('users', 'tab_training_status.user_id', '=', 'users.id')
                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
                ->select('digital_user_details.designation_from','digital_user_details.place_of_posting','digital_user_details.fullname as name','digital_user_details.superannuation_date as superannuation', 'digital_user_details.designation as dname','tab_training_status.workex_text_content', 'tab_training_status.id as tid', 'users.emp_code', 'users.id as uid', 'tab_training_status.nominate_date as statusdate', 'locations.state_id', 'tab_training_status.status as status', 'locations.office_name', 'tab_training_status.action_on as acton', 'tab_training_status.category as mainwaitcat','digital_user_details.email')
                ->where('tab_training_status.status', '=', 3)
                ->where('users.active',1)
                ->where('tab_training_status.crt_id', $crt->id);
                // ->where(function($query)use($cutof_date){ 
                //     if(!empty($cutof_date)){
                //         $query->where('digital_user_details.superannuation_date','>',$cutof_date);
                //     }
                // });                
                if($officeLocation == 0){
                    $approvals->where('tab_training_status.role_id', '=', 2);
                }else{
                    $approvals->where('locations.state_id', '=', $stateId)->where('tab_training_status.role_id', '=', 3);
                }

                $approvals = $approvals->orderBy('users.emp_code', 'asc')->get();

        // } else {

        //     $approvals   = DB::table('tab_training_status')
        //         ->join('users', 'tab_training_status.user_id', '=', 'users.id')
        //         ->join('user_details', 'users.id', '=', 'user_details.user_id')
        //         ->join('locations', 'user_details.office_id', '=', 'locations.id')
        //         ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
        //         ->select('digital_user_details.place_of_posting','digital_user_details.fullname as name','digital_user_details.superannuation_date as superannuation', 'digital_user_details.mobile as phone','digital_user_details.designation as dname','tab_training_status.workex_text_content', 'tab_training_status.id as tid', 'users.emp_code', 'users.id as uid', 'users.email as email',  'tab_training_status.nominate_date as statusdate', 'locations.state_id', 'tab_training_status.status as status', 'locations.office_name', 'tab_training_status.action_on as acton', 'tab_training_status.category as mainwaitcat')
        //         ->where('tab_training_status.status', '=', 3)
        //         ->where('locations.state_id', '=', $stateId)
                
        //         ->where('tab_training_status.crt_id', $crt->id)
        //         ->where(function($query)use($cutof_date){ 
        //             if(!empty($cutof_date)){
        //                 $query->where('digital_user_details.superannuation_date','>',$cutof_date);
        //             }
        //         })
        //         ->orderBy('users.emp_code', 'asc')
        //         ->get();
        // }

        $trainingArr = array();
        $cnt = 0;
        foreach ($approvals as $key => $value) {
            $trArr = array();
            $stateId = $value->state_id;
            if (is_numeric($stateId)) {
                $statename = DB::table('states')->where('id', $stateId)->value('state');
                $training_approval_details = DB::table('training_approval_details')->where('state_id', $stateId)->where('trng_id', $crt->id)->value('main');
            } else {

                $statename = $stateId;
            }
            if($stateId =='44'){
                $trArr['place_of_posting'] = $value->place_of_posting;       
            }else{
                $trArr['place_of_posting'] = $value->place_of_posting;
            }


            $trArr['mainlist'] = $training_approval_details;

            $trArr['id'] = $value->tid;
            $trArr['mainwaitcat'] = $value->mainwaitcat;
            $trArr['emp_code'] = $value->emp_code;
            $trArr['name'] = $value->name;
            $trArr['email'] = $value->email;
            $trArr['emp_name_actions'] = $value->name;
            $trArr['workex_text_content'] = $value->workex_text_content;
           // $trArr['phone'] = $value->phone;
            $trArr['crt'] = $crt;
            //$trArr['category_id'] = $crt->category_id;
            $trArr['crt_title'] = $crt->title;
            $trArr['crtid'] = $crt->id;
            
            if ($officeLocation == 0) {
                $trArr['last_approval'] = date('d-m-Y', strtotime($crt->start_date));
                /**
                 *  logged in user is hq admin
                 * 
                 */
                $trArr['admintype'] = 2;
            } else {
                $trArr['last_approval'] = $crt->last_approval;
                /**
                 *  logged in user is state admin
                 * 
                 */
                $trArr['admintype'] = 3;
            }
           // $trArr['recieved_date'] = date('d-m-Y h:i:s', strtotime($value->acton));

            $trArr['status'] = $value->status;
            $trArr['state'] = $statename;
           // $trArr['reporting_name'] = $value->reporting_off_name;
            //$trArr['reporting_email'] = $value->reporting_off_email;
           // $trArr['hod_name'] = $value->hodname;
            //$trArr['hod_email'] = $value->hod_email;
            //$trArr['hog_name'] = $value->hogname;
            //$trArr['hog_email'] = $value->hog_email;
            $trArr['dname'] = $value->dname;
            $trArr['superannuation'] = date("d-m-Y", strtotime($value->superannuation));
            $trArr['designation_from'] = date("d-m-Y", strtotime($value->designation_from));
            $trArr['uid'] = $value->uid;
            $trArr['cutof_date'] = $cutof_date;
            //$trArr['statusdate'] = date("d-m-Y H:m:s", strtotime($value->statusdate));
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $approvals = collect($trainingArr);
        $has_delete = true;

        return DataTables::of($approvals)
            ->addIndexColumn()
            ->addColumn('crt_checkbox', function ($q) use ($has_delete, $request) {

                $view = "";
                $view = "<input type='checkbox' data_id3='1'  id='check_box' data_id4='" . $q->mainwaitcat . "' name='crtid[]' class='checkbox not-exported' onclick='javascript: checkdatamainwait(this);' data_id2='" . $q->id . "' value='" . $q->id . "'/>";

                return $view;
            })
            ->addColumn('emp_name_actions', function ($q) use ($has_delete, $request) {
                $duplicateid = DB::table('multiple_training')->select('crt_id')->where('duplicate_id',$q->crtid)->first();
               
                if($duplicateid !=''){
                    
            $allduplicateid = DB::table('multiple_training')->where('crt_id',$duplicateid->crt_id)->pluck('duplicate_id')->toArray();
             array_push($allduplicateid,$duplicateid->crt_id);  
                $sametrainingnomination = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.end_date')
                    ->where('tab_training_status.status', '=', '3')
                    ->where('user_id', '=', $q->uid)
                    ->whereIn('crt_id',$allduplicateid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())->count();
                    
                $sametrainingapproved = DB::table('tab_training_status')
                ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                ->select('crttrainings.end_date')
                ->where('tab_training_status.status', '=', '1')
                ->where('user_id', '=', $q->uid)
                ->whereIn('crt_id',$allduplicateid)
                ->count();
                
            }else{
                    $sametrainingnomination = '';
                    $sametrainingapproved = '';
                }
                $view = "";
                if(!empty($sametrainingnomination) && !empty($sametrainingapproved)){
                    $view = '<span style="color:red">'.$q->name.'</span>';
                }else{
                    $view = $q->name;
                }
                
                return $view;
            })
            ->addColumn('traininguser', function ($q) use ($has_delete, $request) {
                $view = "";
               $trainingnomination = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '3')->get();
               $trainingshortlisted = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '4')->get();
                
                $trainingwaitlisted = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '2')->get();
                $trainingwithdraw = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.end_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '5')->get();

                    $traininguser_id = DB::table('attendances_history')
                    ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                    ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                    ->where('attendances_history.user_id', '=', $q->uid)
                    ->groupBy('attendances.training_id')
                    ->pluck('crttrainings.id')
                    ->toArray();

                    $trainingapproved = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                   ->whereNotIn('tab_training_status.crt_id', $traininguser_id)
                   ->whereDate('crttrainings.end_date','>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '1')
                    ->orderBy('crttrainings.start_date','desc')
                    ->get();

                $usertrainingapproved = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingapproved, 'type' => 'Approved:-'])
                    ->render();  
               
                             
                $usertrainingnomination = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingnomination, 'type' => 'Applied for Nomination:-'])
                    ->render();                
                $usertrainingshortlisted = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingshortlisted, 'type' => 'Shortlisted:-'])
                    ->render();                
                              
                $usertrainingwaitlisted = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingwaitlisted, 'type' => 'Waitlisted:-'])
                    ->render();                
                $usertrainingwithdraw = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingwithdraw, 'type' => 'Withdraw:-'])
                    ->render();

                $view = $usertrainingnomination . '' . $usertrainingshortlisted . '' . $usertrainingapproved .''. $usertrainingwaitlisted . '' . $usertrainingwithdraw;

                return $view;
            })
            
            ->addColumn('trainingprerionsattended', function ($q) use ($has_delete, $request) {
                $traininguser = DB::table('attendances_history')
                ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                ->where('attendances_history.user_id', '=', $q->uid)
                ->where('attendances_history.present', '=', '1')
                ->groupBy('attendances.training_id')
                ->orderBy('crttrainings.start_date','desc')
                ->get();
                $traininguser_id = DB::table('attendances_history')
                ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                ->where('attendances_history.user_id', '=', $q->uid)
                ->where('attendances_history.present', '=', '1')
                ->groupBy('attendances.training_id')
                ->pluck('crttrainings.id')
                ->toArray();
               

                $user_training_name = view('backend.datatable.user_training_name_attended')
                ->with(['traininguser' => $traininguser, 'type' => 'Attended:-'])
                ->render();   

                $trainingapproved = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                   ->whereNotIn('tab_training_status.crt_id', $traininguser_id)
                   ->whereDate('crttrainings.end_date','<=', Carbon::now())
                    ->where('tab_training_status.status', '=', '1')
                    ->orderBy('crttrainings.start_date','desc')
                    ->get();

                $usertrainingapproved = view('backend.datatable.user_training_name_attended')
                    ->with(['traininguser' => $trainingapproved, 'type' => 'Approved (Not Attended):-'])
                    ->render();  

                    $trainingwithdraw = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->uid)
                    ->whereDate('crttrainings.start_date','<=', Carbon::now())
                    ->where('tab_training_status.status', '=', '5')->get();
                
                $usertrainingwithdraw = view('backend.datatable.user_training_name')
                    ->with(['traininguser' => $trainingwithdraw, 'type' => 'Withdraw:-'])
                    ->render();


                $view = $user_training_name.''.$usertrainingapproved.''.$usertrainingwithdraw;
               
                return $view;
            })
            ->addColumn('traininglastsixmonth', function ($q) use ($has_delete, $request) {
                $trainingcategories = DB::table('attendances_history')
                    ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                    ->where('attendances_history.present', '=', '1')
                    ->where('attendances_history.user_id', '=', $q->uid)
                    ->whereDate('attendence_date', '>=', Carbon::now()->subMonths(6))
                    ->groupBy('attendances.training_id')
                    ->count();                      
                   if($trainingcategories == '0'){
                    $view = 'No';
                   }else{
                    $view = '<strong style="color: black;">Yes</strong>';
                   }
                return $view;
            })
            ->addColumn('superannuationdate', function ($q) {
                $superannuationDate = DateTime::createFromFormat('d-m-Y', $q->superannuation);
                $cutoffDate = DateTime::createFromFormat('d-m-Y', $q->cutof_date);            
                $formattedSuperannuationDate = $superannuationDate->format('d-m-Y');                
                // Determine the view based on the date comparison
                if ($cutoffDate) {
                    if ($superannuationDate < $cutoffDate) {
                        $view = '<strong style="color:red">' . $formattedSuperannuationDate . '</strong>';
                    } else {
                        $view = $formattedSuperannuationDate;
                    }
                } else {
                    $view = $formattedSuperannuationDate;
                }
            
                return $view;
            })
          
            // ->addColumn('actions', function ($q) use ($has_delete, $request) {
            //     $view = "";
            //     $edit = "";
            //     $editse = "";
            //     $delete = "";
            //     if ($request->show_deleted == 1) {
            //         return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
            //     }
            //     $textse = 'javascript: return confirm("Selected nomination of ' . $q->name . ' for Training ' . $q->crt->title . ' on ' . date('d-m-Y', strtotime($q->crt->start_date)) . '");';
            //     $editse = "<a href='" . url('/user/selecteds?approvals=' . $q->id) . "'
            //         class='btn btn-xs btn-primary mb-1 selectedbtn' data_id3='4' onclick='" . $textse . "'>Shortlisted</a> &nbsp;";
            //     $view .= $editse;

            //     if ($has_delete) {
            //         $delete = view('backend.datatable.action-reject')
            //             ->with(['route' => route('admin.trainings.reject', ['approvals' => $q->id])])
            //             ->render();
            //         $view .= $delete;
            //     }
            //     return $view;
            // })
            ->rawColumns(['trainingprerionsattended','traininglastsixmonth','superannuationdate','traininguser', 'trainingcategories', 'emp_name_actions', 'crt_checkbox', 'actions', 'image', 'mainwait', 'user_training_name', 'user_training_categories'])
            ->make();
    }

    // public function nominate_list(Request $request)
    // {


    //     $id = $request->input('crtId');
    //     $studentid = auth()->user()->id;
    //     $studentdetail  = Userdetail::where('user_id', $studentid)->first();
    //     $departmentid =  $studentdetail->department_id;
    //     $rmid =  $studentdetail->reportingmanager_id;

    //     $officeLocation = 1;
    //     if (isset(auth()->user()->id)) {
    //         $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
    //         if (count($user) > 0) {
    //             $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
    //             $officeLocation = $location[0]->parent_office_id;
    //             $stateId = $location[0]->state_id;
    //         }
    //     }
    //     $crt = DB::table('crttrainings')->where('id', $id)->first();
    //     $user_track = DB::table('user_tracks')->where('user_id', $studentid)->first();

    //     //|| $officeLocation == 1
    //     if ($officeLocation == 0  ) {


    //         $approvals   = DB::table('tab_training_status')
    //             ->join('users', 'tab_training_status.user_id', '=', 'users.id')
    //             ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //             ->join('locations', 'user_details.office_id', '=', 'locations.id')
    //             //  ->join('states', 'states.id', '=', 'locations.state_id')
    //             ->join('designations', 'user_details.designation_id', '=', 'designations.id')
    //             ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
    //             ->select('tab_training_status.workex_text_content','tab_training_status.id as tid', 'users.emp_code', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS name"), 'users.id as uid', 'users.email as email', 'users.superannuation_date as superannuation','digital_user_details.mobile as phone', 'tab_training_status.nominate_date as statusdate', 'locations.state_id', 'tab_training_status.status as status', 'locations.office_name', 'designations.designation as dname', 'digital_user_details.*', 'tab_training_status.action_on as acton','tab_training_status.category as mainwaitcat')

    //             // ->select('tab_training_status.workex_text_content','tab_training_status.id as tid', 'users.emp_code', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS name"), 'users.id as uid', 'users.email as email', 'digital_user_details.mobile as phone', 'tab_training_status.nominate_date as statusdate', 'locations.state_id', 'tab_training_status.status as status', 'locations.office_name', 'designations.designation as dname', 'digital_user_details.*', 'tab_training_status.action_on as acton','tab_training_status.category as mainwaitcat')
    //             ->where('tab_training_status.status', '=', 3)
    //             ->where('tab_training_status.role_id', '=', 2)
    //             ->where('tab_training_status.crt_id', $id)
    //             ->orderBy('acton', 'asc')
    //             // ->orderBy('states.state','asc')
    //             ->get();
    //         // print_r($approvals);
    //     } else {

    //         $approvals   = DB::table('tab_training_status')
    //             ->join('users', 'tab_training_status.user_id', '=', 'users.id')
    //             ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //             ->join('locations', 'user_details.office_id', '=', 'locations.id')
    //             //  ->join('states', 'states.id', '=', 'locations.state_id')
    //             ->join('designations', 'user_details.designation_id', '=', 'designations.id')
    //             ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
    //             ->select('tab_training_status.workex_text_content','tab_training_status.id as tid', 'users.emp_code', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS name"), 'users.id as uid', 'users.email as email', 'users.superannuation_date as superannuation','digital_user_details.mobile as phone', 'tab_training_status.nominate_date as statusdate', 'locations.state_id', 'tab_training_status.status as status', 'locations.office_name', 'designations.designation as dname', 'digital_user_details.*', 'tab_training_status.action_on as acton','tab_training_status.category as mainwaitcat')

    //             // ->select('tab_training_status.workex_text_content','tab_training_status.id as tid', 'users.emp_code', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS name"), 'users.id as uid', 'users.email as email', 'digital_user_details.mobile as phone', 'tab_training_status.nominate_date as statusdate', 'locations.state_id', 'tab_training_status.status as status', 'locations.office_name', 'designations.designation as dname', 'digital_user_details.*', 'tab_training_status.action_on as acton','tab_training_status.category as mainwaitcat')
    //             ->where('tab_training_status.status', '=', 3)
    //             ->where('locations.state_id', '=', $stateId)
    //             ->where('tab_training_status.role_id', '=', 3)
    //             ->where('tab_training_status.crt_id', $id)
    //             ->orderBy('acton', 'asc')
    //             // ->orderBy('states.state','asc')
    //             ->get();
    //         // print_r($approvals);
    //     }

    //     $trainingArr = array();
    //     $cnt = 0;
    //     foreach ($approvals as $key => $value) {
    //         // $reporting_officer = DB::table("digital_user_details")
    //         //                     ->where('digital_user_details.empcode', $value->reportingmanagerempcode)
    //         //                     ->select('fullname','designation','email','mobile','ip_number')
    //         //                     ->first();

    //         // $hog_officer = DB::table("digital_user_details")
    //         //                     ->where('digital_user_details.empcode', $value->hog_id)
    //         //                     ->select('fullname','designation','email','mobile','ip_number')
    //         //                     ->first();

    //         // $hod_officer = DB::table("digital_user_details")
    //         //                     ->where('digital_user_details.empcode', $value->hod_id)
    //         //                     ->select('fullname','designation','email','mobile','ip_number')
    //         //                     ->first();
    //         // $is_repoff=DB::table('tab_training_status_history')
    //         // ->where('tab_training_status_history.tab_status_id',$value->id)
    //         // ->count();
    //         // if($is_repoff)
    //         // {
    //         $trArr = array();
    //         $stateId = $value->state_id;
    //         if (is_numeric($stateId)) {
    //             $statename = DB::table('states')->where('id', $stateId)->value('state');
    //             $training_approval_details = DB::table('training_approval_details')->where('state_id', $stateId)->where('trng_id', $crt->id)->value('main');
               
               
    //         } else {

    //             $statename = $stateId;
    //         }
    //         $trArr['mainlist'] = $training_approval_details;

    //         $trArr['id'] = $value->tid;
    //         $trArr['mainwaitcat'] = $value->mainwaitcat;
    //         $trArr['emp_code'] = $value->emp_code;
    //         $trArr['name'] = $value->name;
    //         $trArr['email'] = $value->email;
    //         $trArr['emp_name_actions'] = $value->name;
    //         $trArr['workex_text_content'] = $value->workex_text_content;

    //         $trArr['phone'] = $value->phone;
    //         $trArr['crt'] = $crt;
            
    //         $trArr['place_of_posting'] = $value->office_name . ' ' . $statename;
    //         if ($officeLocation == 0) {
    //             $trArr['last_approval'] = date('d-m-Y', strtotime($crt->start_date));
    //             /**
    //              *  logged in user is hq admin
    //              * 
    //              */
    //             $trArr['admintype'] = 2;
    //         } else {
    //             $trArr['last_approval'] = $crt->last_approval;
    //             /**
    //              *  logged in user is state admin
    //              * 
    //              */
    //             $trArr['admintype'] = 3;
    //         }
    //         $trArr['recieved_date'] = date('d-m-Y h:i:s', strtotime($value->acton));

    //         $trArr['status'] = $value->status;
    //         $trArr['state'] = $statename;

    //         $trArr['reporting_name'] = $value->reporting_off_name;
    //         $trArr['reporting_email'] = $value->reporting_off_email;

    //         $trArr['hod_name'] = $value->hodname;
    //         $trArr['hod_email'] = $value->hod_email;

    //         $trArr['hog_name'] = $value->hogname;
    //         $trArr['hog_email'] = $value->hog_email;



        


            
    //         $trArr['dname'] = $value->dname;
    //         $trArr['superannuation'] = date("d-m-Y", strtotime($value->superannuation));

    //         $trArr['uid'] = $value->uid;
    //         $trArr['statusdate'] = date("d-m-Y H:m:s", strtotime($value->statusdate));
    //         /*if($value->parent_office_id == 0){
    //                 $trArr['parent_office_id'] = "Head Quarter";
    //             }else{
    //                 $trArr['parent_office_id'] = "State";
    //             }*/
    //         $trainingArr[$cnt] = (object) $trArr;
    //         $cnt++;
    //     }
    //     $approvals = collect($trainingArr);
    //     $has_edit = true;

    //     $has_view = true;
    //     $has_delete = true;
    //     $has_publish = true;
    //     $has_unpublish = true;

    //     return DataTables::of($approvals)
    //         ->addIndexColumn()
    //         ->addColumn('crt_checkbox', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

    //             $view = "";
    //             $edit = "";
    //             $delete = "";
    //             //  if($has_edit){
    //             $view = "<input type='checkbox' data_id3='1'  id='check_box' data_id4='".$q->mainwaitcat."' name='crtid[]' class='checkbox' onclick='javascript: checkdatamainwait(this);' data_id2='" . $q->id . "' value='" . $q->id . "'/> <button class='emp_id_details btn btn-xs btn-success mb-1' onclick='javascript: user(this);' data_id='" . $q->uid . "' style='color:blue'>Training Attended</button>";
    //             // $view = "<input type='checkbox' data_id3='1'  id='check_box' data_id4='".$q->mainwaitcat."' name='crtid[]' class='checkbox' onclick='javascript: checkdatamainwait(this);' data_id2='" . $q->id . "' value='" . $q->id . "'/>";
    //             //   }
    //             return $view;
    //         })
    //         ->addColumn('emp_name_actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

    //             $view = "";
    //             $edit = "";
    //             $delete = "";

    //             $view = $q->name;

    //             return $view;
    //         })
    //         ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {


    //             $view = "";
    //             $edit = "";
    //             $delete = "";
    //             if ($request->show_deleted == 1) {
    //                 return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
    //             }
    //             // if ($has_edit) {
    //             $text = 'javascript: return confirm("Approve nomination of ' . $q->name . ' for Training ' . $q->crt->title . ' on ' . date('d-m-Y', strtotime($q->crt->start_date)) . '");';
    //             $edit = "<a href='" . url('/user/approved?approvals=' . $q->id . '&user=' . $q->admintype . '&waitlist=' . 1) . "'
    //                 class='btn btn-xs btn-success mb-1 approvebtn' data_id3='1' onclick='" . $text . "'>Approve</a> &nbsp;";
    //             $view .= $edit;
    //             //  }




                
    //             if ($has_delete) {
    //                 $delete = view('backend.datatable.action-reject')
    //                     ->with(['route' => route('admin.trainings.reject', ['approvals' => $q->id])])
    //                     ->render();
    //                 $view .= $delete;
    //             }
    //             return $view;
    //         })




    //         ->addColumn('mainwait', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
    //             $view = "";
    //             $edit = "";
    //             $delete = "";
    //             if ($q->mainlist!='') {
    //             if($q->mainwaitcat == 2){
    //                 $edit = "<select id='mainwaitlist' class='mainwaitlist form-control'><option value='1'>Main</option><option value='2' selected>Wait List</option></select> &nbsp;";

    //             }else{

    //             $edit = "<select id='mainwaitlist' class='mainwaitlist form-control'><option value='1' selected>Main</option><option value='2' >Wait List</option></select> &nbsp;";
    //             }
    //             }else{
    //                 $edit = "<select id='mainwaitlist' class='mainwaitlist form-control' disabled='true'><option value='1' selected >Main</option><option value='2' >Wait List</option></select> &nbsp;";

    //             }
    //         $view .= $edit;        
    //             return $view;
    //         })

    //         ->rawColumns(['emp_name_actions', 'crt_checkbox', 'actions', 'image','mainwait'])
    //         ->make();
    // }
    //END HQ Admin Track Admin training listing


    public function getDataFeedback(Request $request)
    {


        $tab = $request->filter;


        $studentid = auth()->user()->id;

        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
	   $finalSpekaerFeedback=UserSpeakerFeedbackFinal::where('user_id',$studentid)->where('final_submit',1)->pluck('training_id')->toArray();


        /***********
         * TAB1
         */

        if ($tab == 1) {
    /************ Submitted  Feedback  ***********/
            
                             $trainings = Crttraining::
                 join('user_speaker_feedbacks', 'user_speaker_feedbacks.training_id', '=', 'crttrainings.id')
                ->join('mode_of_training', 'mode_of_training.id', 'crttrainings.mode_of_training')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->select('crttrainings.id as id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'mode_of_training.name as mode_of_training', DB::raw('0 as userid'))
                ->where('crttrainings.department_id', $departmentid)
                ->where('crttrainings.status', 1)
                ->where('user_speaker_feedbacks.user_id', $studentid)
                ->whereIn('user_speaker_feedbacks.training_id', $finalSpekaerFeedback)
                ->groupBy('user_speaker_feedbacks.training_id')
                ->orderBy('id', 'desc')
                ->get();

               
        } else {

 /************ Pedning  Feedback  ***********/
$generalfeddback = UserGeneralFeedbacks::where('user_id', $studentid)->pluck('training_id')->toArray();
            $spekerfeedback = UserSpeakerFeedbacks::where('user_id', $studentid)->pluck('training_id')->toArray();
            $trainings = Crttraining::join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
                ->join('attendances_history', 'attendances.id', '=', 'attendances_history.attendance_id')
                ->join('mode_of_training', 'mode_of_training.id', 'crttrainings.mode_of_training')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'mode_of_training.name as mode_of_training', 'attendances_history.user_id as userid')
                ->where('crttrainings.department_id', $departmentid)
                ->where('crttrainings.status', 1)
                ->where('attendances_history.present', 1)
                ->where('attendances_history.user_id', $studentid)
                ->whereNotIn('attendances.training_id', $finalSpekaerFeedback)
                ->where('crttrainings.nomination_required', 1)
                ->groupby('crttrainings.id')
                ->orderBy('crttrainings.id', 'desc')
                ->get();
        }

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;


        $trainingArr = array();
        $cnt = 0;
        foreach ($trainings as $key => $value) {
            $designation = DB::table("crt_designations")
                ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->where('crt_designations.crt_id', $value->id)
                ->select('designation')
                ->pluck('designation');

            $trArr = array();
            $trArr['id'] = $value->id;
            $trArr['userid'] = $value->userid;
            $trArr['tab'] = $tab;
            $trArr['title'] = $value->title;
            $trArr['start_date'] = date("d-m-Y", strtotime($value->start_date));
            $trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));
            $trArr['lastnominne'] = date("d-m-Y", strtotime($value->lastnominne));
            $trArr['address'] = $value->address;
            $trArr['mode_of_training'] = $value->mode_of_training;
            $trArr['trainingcategory'] = $value->trainingcategory;
            $trArr['desc'] = $value->desc;

            if ($value->training_for == "PAN India") {
                $trArr['training_for'] = "PAN India";
            } elseif ($value->training_for == "Head Quarter") {
                $trArr['training_for'] = "Head Quarter";
            } elseif ($value->training_for == "State") {
                $trArr['training_for'] = "State";
            }

            if ($value->parent_office_id == 0) {
                $trArr['parent_office_id'] = "Head Quarter";
            } else {
                $trArr['parent_office_id'] = "State";
            }
            $trArr['design'] = $designation;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $trainings = collect($trainingArr);

        return DataTables::of($trainings)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
                }

                 $url = route('admin.trainings.create-training-feedback', ['crt' => $q->id]);

                    if ($q->tab == 1) {
                        $delete = '<a href="' . $url . '" class="btn btn-xs btn-warning mb-1 viewDetails" trtitle="'.$q->title.'" trdate="'.$q->start_date.' to '.$q->end_date.'"  data-id="' . $q->userid . '" crt="' . $q->id . '" >View Feedback</a>';
                    } else {
                        $delete = '<a href="' . $url . '"  class="btn btn-xs btn-warning mb-1 submitFeedback" fbvalue="' . $q->id . '" trtitle="'.$q->title.'" trdate="'.$q->start_date.' to '.$q->end_date.'" data-id="' . $q->id . '" >Submit Feedback</a>';
                    }

                    $view .= $delete;
                
                return $view;
            })
            ->rawColumns(['actions', 'image'])
            ->make();
    }

    public function trainingstatus_ajax(Request $request)
    {
        $yearid = $request->year_id;
        $tab = $request->tab;

        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        if($tab == 3){
        $status1  = DB::table('tab_training_status')
            ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('users', 'users.id', '=', 'tab_training_status.reportingmanager_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
            ->join('user_details as udt1', 'tab_training_status.reportingmanager_id', '=', 'udt1.user_id')
            ->join('emp_user_function', 'udt1.organisationaldept_role', '=', 'emp_user_function.empcode')
            ->join('department_role', 'emp_user_function.function_as', '=', 'department_role.role_name')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->where('tab_training_status.user_id', auth()->user()->id)
            ->where('crttrainings.status', 1)
            ->where('crttrainings.year_id', $yearid)
            ->where('crttrainings.department_id', $departmentid)
            ->where('tab_training_status.status', '=', $tab)
            ->select('crttrainings.department_id', 'crttrainings.year_id', 'crttrainings.id AS crtId', 'crttrainings.start_date', 'crttrainings.end_date', 'tab_training_status.id', 'tab_training_status.nominate_date as statusdate', 'tab_training_status.reportingmanager_id as reportingmanager_id', 'tab_training_status.status as status', 'crttrainings.title as title', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS name"), 'tab_training_status.crt_id', 'tab_training_status.user_id', 'tab_training_status.action_on as acton', 'tab_training_status.role_id as role_id', 'locations.parent_office_id', 'venues.address', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'department_role.role_name as drole', 'crttrainings.mode_of_training',)
            ->get();

            $status2  = DB::table('tab_training_status')
            ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('users', 'users.id', '=', 'tab_training_status.reportingmanager_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
            ->join('user_details as udt1', 'tab_training_status.reportingmanager_id', '=', 'udt1.user_id')
            ->join('emp_user_function', 'udt1.organisationaldept_role', '=', 'emp_user_function.empcode')
            ->join('department_role', 'emp_user_function.function_as', '=', 'department_role.role_name')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->where('tab_training_status.user_id', auth()->user()->id)
            ->where('crttrainings.status', 1)
            ->where('crttrainings.year_id', $yearid)
            ->where('crttrainings.department_id', $departmentid)
            ->where('tab_training_status.status', '=', '4')
            ->select('crttrainings.department_id', 'crttrainings.year_id', 'crttrainings.id AS crtId', 'crttrainings.start_date', 'crttrainings.end_date', 'tab_training_status.id', 'tab_training_status.nominate_date as statusdate', 'tab_training_status.reportingmanager_id as reportingmanager_id', 'tab_training_status.status as status', 'crttrainings.title as title', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS name"), 'tab_training_status.crt_id', 'tab_training_status.user_id', 'tab_training_status.action_on as acton', 'tab_training_status.role_id as role_id', 'locations.parent_office_id', 'venues.address', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'department_role.role_name as drole', 'crttrainings.mode_of_training',)
            ->get();

            $status  = array_merge($status1->toArray(),$status2->toArray());  

        }else{
        
            $status  = DB::table('tab_training_status')
            ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('users', 'users.id', '=', 'tab_training_status.reportingmanager_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
            ->join('user_details as udt1', 'tab_training_status.reportingmanager_id', '=', 'udt1.user_id')
            ->join('emp_user_function', 'udt1.organisationaldept_role', '=', 'emp_user_function.empcode')
            ->join('department_role', 'emp_user_function.function_as', '=', 'department_role.role_name')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->where('tab_training_status.user_id', auth()->user()->id)
            ->where('crttrainings.status', 1)
            ->where('crttrainings.year_id', $yearid)
            ->where('crttrainings.department_id', $departmentid)
            ->where('tab_training_status.status', '=', $tab)
            ->select('crttrainings.department_id', 'crttrainings.year_id', 'crttrainings.id AS crtId', 'crttrainings.start_date', 'crttrainings.end_date', 'tab_training_status.id', 'tab_training_status.nominate_date as statusdate', 'tab_training_status.reportingmanager_id as reportingmanager_id', 'tab_training_status.status as status', 'crttrainings.title as title', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS name"), 'tab_training_status.crt_id', 'tab_training_status.user_id', 'tab_training_status.action_on as acton', 'tab_training_status.role_id as role_id', 'locations.parent_office_id', 'venues.address', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'department_role.role_name as drole', 'crttrainings.mode_of_training',)
            //->groupby('user_details.user_id')
            //->groupby('udt1.user_id')       
            ->get();

        }
        $trainingArr = array();
        $cnt = 0;
        foreach ($status as $value) {

            if ($value->role_id == 4) {
                $user_role = "Reporting Officer";
            } elseif ($value->role_id == 3) {
                $user_role = "State Admin";
            } elseif ($value->role_id == 2) {
                $user_role = "HQ Admin";
            }
            $trArr = array();
            $trArr['department_id'] = $value->reportingmanager_id;
            $trArr['role_id'] = $value->role_id;
            $trArr['year_id'] = $value->year_id;
            $trArr['reportingmanager_id'] = $value->reportingmanager_id;
            $trArr['id'] = $value->id;
            $trArr['crtId'] = $value->crtId;
            $trArr['statusdate'] = date("d-m-Y", strtotime($value->statusdate));
            $trArr['status'] = $value->status;
            $trArr['title'] = $value->title;
            if ($value->role_id == 4) {
                $trArr['name'] = $value->name . " (" . $user_role . ")";
            } else {
                $trArr['name'] = $user_role;
            }

            $trArr['crt_id'] = $value->crt_id;
            $trArr['user_id'] = $value->user_id;
            $trArr['address'] = $value->address;
            $trArr['trainingcategory'] = $value->trainingcategory;
            $trArr['desc'] = $value->desc;
            $trArr['acton'] = date("d-m-Y", strtotime($value->acton));
            $trArr['start_date'] = date("d-m-Y", strtotime($value->start_date));
            $trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));

            $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
            $trArr['mode_of_training'] = $modeofname->name;

            // if ($value->mode_of_training == "0") {
            //     $trArr['mode_of_training'] = "Classroom-Non Residency";
            // }else if($value->mode_of_training == "3"){
            //     $trArr['mode_of_training'] = "Classroom-Residency";
            // } else {
            //     $trArr['mode_of_training'] = "Online";
            // }
            if ($value->training_for == "PAN India") {
                $trArr['training_for'] = "PAN India";
            } elseif ($value->training_for == "Head Quarter") {
                $trArr['training_for'] = "Head Quarter";
            } elseif ($value->training_for == "State") {
                $trArr['training_for'] = "State";
            }

            if ($value->parent_office_id == 0) {
                $trArr['parent_office_id'] = "Head Quarter";
            } else {
                $trArr['parent_office_id'] = "State";
            }
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $status = collect($trainingArr);
        $statusArr = array();
        $cnt = 0;

        foreach ($status as $key => $value) {
            $matchArr = array("crt_id" => $value->crt_id, "user_id" => $value->user_id);
            $result = array();
            if (count($statusArr) > 0) {
                foreach ($statusArr as $key1 => $value1) {
                    foreach ($matchArr as $k => $v) {
                        if (!isset($value1[$k]) || $value1[$k] != $v) {
                            continue 2;
                        }
                    }
                    $result[] = $value1;
                }
            }

            if (count($result) == 0) {


                if ($value->role_id == 4) {
                    $user_role = "Reporting Officer";
                } elseif ($value->role_id == 3) {
                    $user_role = "State Admin";
                } elseif ($value->role_id == 2) {
                    $user_role = "HQ Admin";
                }

                $statusArr[$cnt]['id'] = $value->id;
                $statusArr[$cnt]['crtId'] = $value->crtId;
                $statusArr[$cnt]['statusdate'] = date("d-m-Y", strtotime($value->statusdate));
                // $statusArr[$cnt]['status']=$value->status;
                $statusArr[$cnt]['title'] = $value->title;
                // if($user_role=="HQ Track Admin"){
                //     $statusArr[$cnt]['name']="TDP (HQ) Track Admin";
                // }else{
                $statusArr[$cnt]['name'] = $value->name;
                // }
                $statusArr[$cnt]['crt_id'] = $value->crt_id;
                $statusArr[$cnt]['user_id'] = $value->user_id;
                $statusArr[$cnt]['address'] = $value->address;
                $statusArr[$cnt]['parent_office_id'] = $value->parent_office_id;
                $statusArr[$cnt]['training_for'] = $value->training_for;
                $statusArr[$cnt]['trainingcategory'] = $value->trainingcategory;
                $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
                $statusArr[$cnt]['mode_of_training'] = $modeofname->name;
                // if ($value->mode_of_training == "0") {
                //     $statusArr[$cnt]['mode_of_training'] = "Classroom-Non Residency";
                // }else if($value->mode_of_training == "3"){
                //     $statusArr[$cnt]['mode_of_training'] = "Classroom-Residency";
                // } else {
                //     $statusArr[$cnt]['mode_of_training'] = "Online";
                // }
                $statusArr[$cnt]['desc'] = $value->desc;
                $statusArr[$cnt]['acton'] = $value->acton;
                $statusArr[$cnt]['start_date'] = date("d-m-Y", strtotime($value->start_date));
                $statusArr[$cnt]['end_date'] = date("d-m-Y", strtotime($value->end_date));
                if ($user_role == "HQ Track Admin") {
                    $statusArr[$cnt]['drole'] = "";
                } else {
                    $statusArr[$cnt]['drole'] = "(" . $user_role . ")";
                }

                $cnt = $cnt + 1;
            }
        }

        $status = array();
        foreach ($statusArr as $skey => $sValue) {
            $status[] = (object)$sValue;
        }
        $status = collect($status);
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->orderBy('year', 'Desc')->get();

        return json_encode(array('data' => $status));
    }

    // public function trainingstatus_ajax(Request $request)
    // {
    //     $yearid = $request->year_id;
    //     $tab = $request->tab;
    //     $studentid = auth()->user()->id;
    //     $studentdetail  = Userdetail::where('user_id', $studentid)->first();
    //     $departmentid =  $studentdetail->department_id;


    //     $status  = DB::table('tab_training_status')
    //         ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
    //         ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
    //         ->join('users', 'users.id', '=', 'tab_training_status.reportingmanager_id')
    //         ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
    //         ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
    //         ->join('user_details as udt1', 'tab_training_status.reportingmanager_id', '=', 'udt1.user_id')
    //         ->join('emp_user_function', 'udt1.organisationaldept_role', '=', 'emp_user_function.empcode')
    //         ->join('department_role', 'emp_user_function.function_as', '=', 'department_role.role_name')
    //         ->join('locations', 'user_details.office_id', '=', 'locations.id')
    //         ->where('tab_training_status.user_id', auth()->user()->id)
    //         ->where('crttrainings.status', 1)
    //         ->where('crttrainings.year_id', $yearid)
    //         ->where('crttrainings.department_id', $departmentid)
    //         ->where('tab_training_status.status', '=', $tab)
    //         ->select('crttrainings.department_id', 'crttrainings.year_id', 'crttrainings.id AS crtId', 'crttrainings.start_date', 'crttrainings.end_date', 'tab_training_status.id', 'tab_training_status.nominate_date as statusdate', 'tab_training_status.reportingmanager_id as reportingmanager_id', 'tab_training_status.status as status', 'crttrainings.title as title', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS name"), 'tab_training_status.crt_id', 'tab_training_status.user_id', 'tab_training_status.action_on as acton', 'tab_training_status.role_id as role_id', 'locations.parent_office_id', 'venues.address', 'crttrainings.training_for', 'categories.name as trainingcategory', 'crttrainings.description as desc', 'department_role.role_name as drole', 'crttrainings.mode_of_training',)
    //         //->groupby('user_details.user_id')
    //         //->groupby('udt1.user_id')       
    //         ->get();

    //     $trainingArr = array();
    //     $cnt = 0;
    //     foreach ($status as $value) {

    //         if ($value->role_id == 4) {
    //             $user_role = "Reporting Officer";
    //         } elseif ($value->role_id == 3) {
    //             $user_role = "State Admin";
    //         } elseif ($value->role_id == 2) {
    //             $user_role = "HQ Admin";
    //         }
    //         $trArr = array();
    //         $trArr['department_id'] = $value->reportingmanager_id;
    //         $trArr['role_id'] = $value->role_id;
    //         $trArr['year_id'] = $value->year_id;
    //         $trArr['reportingmanager_id'] = $value->reportingmanager_id;
    //         $trArr['id'] = $value->id;
    //         $trArr['crtId'] = $value->crtId;
    //         $trArr['statusdate'] = date("d-m-Y", strtotime($value->statusdate));
    //         $trArr['status'] = $value->status;
    //         $trArr['title'] = $value->title;
    //         if ($value->role_id == 4) {
    //             $trArr['name'] = $value->name . " (" . $user_role . ")";
    //         } else {
    //             $trArr['name'] = $user_role;
    //         }

    //         $trArr['crt_id'] = $value->crt_id;
    //         $trArr['user_id'] = $value->user_id;
    //         $trArr['address'] = $value->address;
    //         $trArr['trainingcategory'] = $value->trainingcategory;
    //         $trArr['desc'] = $value->desc;
    //         $trArr['acton'] = date("d-m-Y", strtotime($value->acton));
    //         $trArr['start_date'] = date("d-m-Y", strtotime($value->start_date));
    //         $trArr['end_date'] = date("d-m-Y", strtotime($value->end_date));

    //         if ($value->mode_of_training == "0") {
    //             $trArr['mode_of_training'] = "Classroom";
    //         } else {
    //             $trArr['mode_of_training'] = "Online";
    //         }
    //         if ($value->training_for == "PAN India") {
    //             $trArr['training_for'] = "PAN India";
    //         } elseif ($value->training_for == "Head Quarter") {
    //             $trArr['training_for'] = "Head Quarter";
    //         } elseif ($value->training_for == "State") {
    //             $trArr['training_for'] = "State";
    //         }

    //         if ($value->parent_office_id == 0) {
    //             $trArr['parent_office_id'] = "Head Quarter";
    //         } else {
    //             $trArr['parent_office_id'] = "State";
    //         }
    //         $trainingArr[$cnt] = (object) $trArr;
    //         $cnt++;
    //     }
    //     $status = collect($trainingArr);
    //     $statusArr = array();
    //     $cnt = 0;

    //     foreach ($status as $key => $value) {
    //         $matchArr = array("crt_id" => $value->crt_id, "user_id" => $value->user_id);
    //         $result = array();
    //         if (count($statusArr) > 0) {
    //             foreach ($statusArr as $key1 => $value1) {
    //                 foreach ($matchArr as $k => $v) {
    //                     if (!isset($value1[$k]) || $value1[$k] != $v) {
    //                         continue 2;
    //                     }
    //                 }
    //                 $result[] = $value1;
    //             }
    //         }

    //         if (count($result) == 0) {


    //             if ($value->role_id == 4) {
    //                 $user_role = "Reporting Officer";
    //             } elseif ($value->role_id == 3) {
    //                 $user_role = "State Admin";
    //             } elseif ($value->role_id == 2) {
    //                 $user_role = "HQ Admin";
    //             }

    //             $statusArr[$cnt]['id'] = $value->id;
    //             $statusArr[$cnt]['crtId'] = $value->crtId;
    //             $statusArr[$cnt]['statusdate'] = date("d-m-Y", strtotime($value->statusdate));
    //             // $statusArr[$cnt]['status']=$value->status;
    //             $statusArr[$cnt]['title'] = $value->title;
    //             // if($user_role=="HQ Track Admin"){
    //             //     $statusArr[$cnt]['name']="TDP (HQ) Track Admin";
    //             // }else{
    //             $statusArr[$cnt]['name'] = $value->name;
    //             // }
    //             $statusArr[$cnt]['crt_id'] = $value->crt_id;
    //             $statusArr[$cnt]['user_id'] = $value->user_id;
    //             $statusArr[$cnt]['address'] = $value->address;
    //             $statusArr[$cnt]['parent_office_id'] = $value->parent_office_id;
    //             $statusArr[$cnt]['training_for'] = $value->training_for;
    //             $statusArr[$cnt]['trainingcategory'] = $value->trainingcategory;
    //             if ($value->mode_of_training == "0") {
    //                 $statusArr[$cnt]['mode_of_training'] = "Classroom";
    //             } else {
    //                 $statusArr[$cnt]['mode_of_training'] = "Online";
    //             }
    //             $statusArr[$cnt]['desc'] = $value->desc;
    //             $statusArr[$cnt]['acton'] = $value->acton;
    //             $statusArr[$cnt]['start_date'] = date("d-m-Y", strtotime($value->start_date));
    //             $statusArr[$cnt]['end_date'] = date("d-m-Y", strtotime($value->end_date));
    //             if ($user_role == "HQ Track Admin") {
    //                 $statusArr[$cnt]['drole'] = "";
    //             } else {
    //                 $statusArr[$cnt]['drole'] = "(" . $user_role . ")";
    //             }

    //             $cnt = $cnt + 1;
    //         }
    //     }

    //     $status = array();
    //     foreach ($statusArr as $skey => $sValue) {
    //         $status[] = (object)$sValue;
    //     }
    //     $status = collect($status);
    //     $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->orderBy('year', 'Desc')->get();

    //     return json_encode(array('data' => $status));
    // }



    public function requestApproval(Request $request)
    {
        $yearid = $request->input('year_id');

        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $tracks = "";
        $userid = Auth::user()->id;
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $rmid =  $studentdetail->reportingmanager_id;

        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            }
        }
        /********Change************ */

        if ($officeLocation == 0) {
            $office = ["Head Quarter", "PAN India"];
        } else {
            $office = ["State", "PAN India"];
        }
        $attended_training  = DB::table('crttrainings')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('tab_training_status', 'crttrainings.id', 'tab_training_status.crt_id')
            ->select('categories.name as trainingcategory', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.title as title', 'crttrainings.description as description', 'venues.address', 'crttrainings.training_for', 'crttrainings.id AS crtId', 'designations.designation as dname', 'crttrainings.mode_of_training', 'crttrainings.lastnominne')
            ->where('crttrainings.status', 1)
            ->where('tab_training_status.status', '=', 3)
            ->where('crttrainings.year_id', $yearid)
            ->whereIn('crttrainings.training_for', $office)
            ->whereDate('crttrainings.start_date', '>=', Carbon::now())
            ->where('crttrainings.nomination_required', '1')
            ->groupby('crttrainings.id')
            ->get();
        // dd($attended_training);
        $trainingArr = array();
        $cnt = 0;
        foreach ($attended_training as $key => $value) {

            $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . ' - ' . date("d-m-Y", strtotime($value->end_date));
            $trArr['date_of_nomination'] = date("d-m-Y", strtotime($value->lastnominne));
            $trArr['trainingcategory'] = $value->trainingcategory;
            $trArr['id'] = $value->crtId;
            $trArr['title'] = $value->title;
            $trArr['description'] = $value->description;
            $trArr['address'] = $value->address;
            $trArr['dname'] = $value->dname;
            $modeofname = DB::table('mode_of_training')->where('id',$value->mode_of_training)->first();
            $trArr['mode_of_training'] = $modeofname->name;
            // if ($value->mode_of_training == "0") {
            //     $trArr['mode_of_training'] = "Classroom-Non Residency";
            // }else if($value->mode_of_training == "3"){
            //     $trArr['mode_of_training'] = "Classroom-Residency";
            // } else {
            //     $trArr['mode_of_training'] = "Online";
            // }
            if ($value->training_for == "PAN India") {
                $trArr['training_for'] = "PAN India";
            } elseif ($value->training_for == "Head Quarter") {
                $trArr['training_for'] = "Head Quarter";
            } elseif ($value->training_for == "State") {
                $trArr['training_for'] = "State";
            }
            $trArr['dname'] = $value->dname;

            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }

        $approvals = collect($trainingArr);

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($approvals)
            ->addIndexColumn()
            ->addColumn('crt_checkbox', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

                $view = "<input type='checkbox' name='crtid[]' class='checkbox' onclick='javascript: checkdata(this);' data_id2='" . $q->id . "' value='" . $q->id . "'/>";
                return $view;
            })
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";

                if ($has_edit) {
                    $view = '<a href="approved_training_list?applied=' . base64_encode($q->id) . '" class="btn btn-xs btn-success mb-1" target="_blank">View Request(s)</a>';
                    return $view;
                }
                return $view;
            })
            ->rawColumns(['emp_name_actions', 'crt_checkbox', 'actions', 'image'])
            ->make();
    }
    public function viewMultipleTraining()
    {
        if (isset(auth()->user()->id)) {
            if (auth()->user()->is_admin != 1) {
                return abort(401);
            }
        }
        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;



        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->get();


        $years = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();

        return view('backend.trainings.multipletraining', compact('year', 'years'));
    }
    public function getmultitrainings($year)
    {


        $multi = array();

        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;

        $attendance  = DB::table('crttrainings')
            ->select('crttrainings.title', 'crttrainings.id')
            ->where('crttrainings.department_id', $departmentid)
            ->where('crttrainings.year_id', $year)
            ->groupby('crttrainings.title')->get();

        $cnt = 0;
        $attArr = array();

        foreach ($attendance as $key => $val) {
            $attArr['id'] = $val->id;
            $attArr['title'] = $val->title;
            $titles = $val->title;
            $attArr['data'] = DB::table('crttrainings')
                ->where('crttrainings.title', $titles)
                ->select('start_date', 'end_date')->get();
            $attArr['countid'] = DB::table('crttrainings')
                ->where('crttrainings.title', $titles)
                ->select('start_date', 'end_date')->count();
            if ($attArr['countid'] > 1) {
                $multi[$cnt] = (object) $attArr;
                $cnt++;
            }
        }

        $attendance = collect($multi);

        return json_encode($attendance);
    }
    public function checkmaxapprovalajax(Request $request)
    {
        $tab_trng_id = $request->tab_trng_id;
        $checkedlength = $request->checkedlength;

        $crtid = DB::table('tab_training_status')->where('id', $tab_trng_id)->value('crt_id');
        $state_id = DB::table('user_tracks')->where('user_id', Auth::user()->id)->where('state_id', '!=', 44)->value('state_id');
        $training_approval_details = DB::table('training_approval_details')->where('state_id', $state_id)->where('trng_id', $crtid)->select('main', 'waitlist')->get();

        if ($training_approval_details->count()) {
            $main = $training_approval_details[0]->main;
            $waitlist = $training_approval_details[0]->waitlist;
            $training_approval_details = $main + $waitlist;

            if ($checkedlength <= $training_approval_details) {
                $crts = DB::table('tab_training_status')
                    ->join('users', 'users.id', '=', 'tab_training_status.user_id')
                    ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->where('role_id', 2)
                    ->where('crt_id', $crtid)
                    ->where('state_id', $state_id)
                    ->select('tab_training_status.id')
                    ->count();
                $totalcheckandapproved = $crts + $checkedlength;

                if ($totalcheckandapproved > $training_approval_details) {
                    $crts = $crts;
                    $response = "true";
                } else {
                    $crts = 0;
                    $response = "false";
                }
            } else {
                $crts = 0;
                $response = "true";
            }

            return json_encode(array('response' => $response, 'main' => $main, 'waitlist' => $waitlist, 'crts' => $crts));
        } else {
            return json_encode(array('response' => 'false', 'main' => 0, 'waitlist' => 0, 'crts' => 0));
        }
    }


    public function attendanceverify()
    {

        $student = "";
        $isHQAdmin = UserTrack::where('user_id', auth()->user()->id)->count();

        if (isset(auth()->user()->id)) {

            if ($isHQAdmin > 0) {
            } else {
                if (auth()->user()->is_admin != 1) {
                    return abort(401);
                }
            }
        }

        $departmentid = Userdetail::where('user_id', auth()->user()->id)->pluck('department_id')->first();
        $stateadmin = User::join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('users.id',)->where('users.is_admin', '1')
            ->where('locations.parent_office_id', '!=', 0)->groupby('user_details.user_id')->count();

        if ($stateadmin > 0) {
            $attendance = DB::table('office_order_user')
                ->join('office_orders', 'office_order_user.office_order_id', '=', 'office_orders.id')
                ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
                ->join('attendances', 'office_orders.training_id', '=', 'attendances.training_id')
                ->select('office_order_user.id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.id', 'crttrainings.title')
                ->where('crttrainings.status', 1)
                ->where('crttrainings.department_id', $departmentid)
                ->where('crttrainings.training_for', 'State')
                ->where('attendances.status', '=', 2)
                ->groupby('crttrainings.id')
                // ->groupby('user_details.user_id')
                ->orderBy('crttrainings.start_date', 'desc')
                ->get();
        } else {

            $attendance = DB::table('office_order_user')
                ->join('office_orders', 'office_order_user.office_order_id', '=', 'office_orders.id')
                ->join('crttrainings', 'office_orders.training_id', '=', 'crttrainings.id')
                ->join('attendances', 'office_orders.training_id', '=', 'attendances.training_id')
                ->select('office_order_user.id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.id', 'crttrainings.title')
                ->where('crttrainings.status', 1)
                ->where('crttrainings.department_id', $departmentid)
                ->whereNotIn('crttrainings.training_for', ['State'])
                ->where('attendances.status', '=', 2)
                ->groupby('crttrainings.id')
                ->orderBy('crttrainings.start_date', 'desc')
                ->get();
        }
       
        $year = Year::where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->orderBy('year', 'desc')->get();
        $geturl = 'attendanceverify';
        return view('backend.trainings.addattendance', compact('geturl', 'attendance', 'student', 'departmentid', 'year'));
    }

        // get old pdf file 
    public function getDocmentDetails(Crttraining $training)
    {
        $result = array();
        $attendanceUploadFile = $training->attendanceUpload->id ?? '';
        $attendanceUploadFileName = $training->attendanceUpload->file_name ?? '';
        $result['file'] = $attendanceUploadFile;
        $result['file_name'] = $attendanceUploadFileName;
        echo json_encode($result);
    }
    ///   attendance psf upload 
    public function attendanceUpload(UploadAttendanceStoreRequest $request)
    {

        $path = storage_path() . '/attendance_file';

        $training = Crttraining::findorfail($request->training_id);
        if (!empty($training->attendanceUpload->file_name)) {
            $oldFileName = $training->attendanceUpload->file_name;
            $oldfilePath = 'attendance_file/' . $oldFileName;
            if (Storage::disk('custom_storage')->exists($oldfilePath)) {
                Storage::disk('custom_storage')->delete($oldfilePath);
            }
        }

        $filename = auth()->user()->id . '_' . time() . ".pdf";
        if ($request->attendance_file->isValid()) {
            $request->attendance_file->move($path, $filename);
            $data['success'] = 1;
            $data['message'] = 'Uploaded Successfully!';
            AttendanceUpload::updateOrCreate(
                [
                    'training_id' => $request->training_id,
                ],
                [
                    'file_name' => $filename,
                    'created_by' => Auth::user()->id
                ]
            );
            return json_encode($data);
        } else {
            return abort('422');
        }
    }

        // for view file
    public function getDoc(AttendanceUpload $attendanceDoc)
    {
        $filePath = Storage::disk('custom_storage')->path("attendance_file/" . $attendanceDoc->file_name);
        if (file_exists($filePath)) {
            return Response::file($filePath);
        }
        abort(400);
    }


    public function getDateSlotsWithoutSundays($start_date, $end_date) {
        $start = new DateTime($start_date);
        $end = new DateTime($end_date);
        $interval = new DateInterval('P1D');
        $period = new DatePeriod($start, $interval, $end->modify('+1 day'));
        $dateSlots = [];
        foreach ($period as $date) {
            if ($date->format('w') != 0) {
                $dateSlots[] = $date->format('Y-m-d');
            }
        }
        return $dateSlots;
    }
    
    public function downloadAttendanceHtml($id) {
        $data = $this->userattandence($id);
        $getData = json_decode($data);
        $training_name =  $duration =  $venue =  $start_date = $end_date = '';
    
        foreach ($getData as $val) {
            $training_name = $val->training_name;
            $duration =  date("d-m-Y", strtotime($val->sdate)) . ' to ' . date("d-m-Y", strtotime($val->edate));
            $venue = $val->venue;
            $start_date =date("d-m-Y", strtotime($val->sdate));
            $end_date =date("d-m-Y", strtotime($val->edate));
        }

        $date_slots = $this->getDateSlotsWithoutSundays($start_date, $end_date);
        // Create Attendance Sheet PDF
        $html = $this->createAttendanceSheetsInChunks($getData, $training_name, $duration, $venue, $date_slots, $chunk_size = 5);
        return $html;
    }


    function createAttendanceSheetsInChunks($getData, $training_name, $duration, $venue, $date_slots, $chunk_size) {
        $chunks = array_chunk($date_slots, $chunk_size);
        $html_output = '';

        foreach ($chunks as $chunk) {
            $html_output .= $this->createAttendanceSheet($getData, $training_name, $duration, $venue, $chunk);
        }

        return $html_output;
    }


    // Create Attendance Sheet PDF
    public function createAttendanceSheet($getData, $training_name, $duration, $venue, $date_slots)
    {
        $html = '<!DOCTYPE html>
        <html>
        <head>
        <style>
        @page {
            margin-top: 50px;
            margin-bottom: 50px;
        }
        
        header {
            position: fixed;
            top: -100px;
            left: 0;
            right: 0;
            height: 70px;
            text-align: center;
            font-size: 12px;
            line-height: 35px;
        }
        
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50px;
            text-align: center;
            font-size: 12px;
            line-height: 35px;
        }
        
        table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
            page-break-inside: auto;
        }

        thead {
            display: table-header-group; /* Ensure header repeats on each page */
        }

        tfoot {
            display: table-footer-group; /* Optional footer, you can leave this */
        }

        td, th {
            border: 1px solid #000000;
            text-align: left;
            padding: 8px;
        }

        .center {
            text-align: center;
        }

        th {
            text-align: center;
        }

        table {
            font-size: 9px;
            margin-top: -2%;
        }

        th.date-slot {
            width: 50% !important;
        }
        </style>
        </head>
        <body style="margin-top:-3%; margin-bottom: -4%; margin-left: -4%; margin-right: -4%;">
        
         <h4 class="center"><u>Attendance Sheet</u></h4>
        <h5 style="margin-top:-2%;">Title:- ' . $training_name .'<br> Duration:- '. $duration . ' <br>Venue :- ' . $venue . '</h5>
        <table>
            <thead>
                <tr>
                    <th rowspan="2" style="width: 10px;">Sr.<br>No.</th>
                    <th rowspan="2" style="width: 15px;">Emp.<br>Code</th>
                    <th rowspan="2" style="width: 50px;">Name<br><span style="font-size: 8px;">(Designation)</span></th>';
        
        foreach ($date_slots as $date) {
            $html .= '<th colspan="2" class="date-slot">' . date("d-m-Y", strtotime($date)) . '</th>';
        }

        $html .= '</tr>
                <tr>';
        
        foreach ($date_slots as $date) {
            $html .= '<th>FN</th><th>AN</th>';
        }

        $html .= '</tr>
            </thead>
            <tbody>';
        
        $sr = 1;
        foreach ($getData as $val) {
            $html .= '<tr>
                <td style="text-align:center">' . $sr . '</td>
                <td style="text-align:center">' . $val->empcode . '</td>
                <td>' . $val->name . '<br><span style="font-size: 8px;">(' . $val->designation . ')</span></td>';
        
            foreach ($date_slots as $date) {
                $html .= '<td></td><td></td>';
            }

            $html .= '</tr>';
            $sr++;
        }

        $html .= '</tbody>
        </table>
        </body>
        </html>';

        return $html;
    }

    public function downloadAttendance($id)
    {
        // Call the function to generate HTML
        $html = $this->downloadAttendanceHtml($id);

        // Create a Dompdf instance
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $dompdf = new Dompdf($options);

        // Load HTML content
        $dompdf->loadHtml($html);

        // (Optional) Set paper size and orientation
        $dompdf->setPaper('A4', 'landscape');
        

        // Render the HTML as PDF
        $dompdf->render();

        // Output the generated PDF to browser
        // Get the PDF content
        $pdfContent = $dompdf->output();

        // Set the headers for file download
        $headers = [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="attendance_report.pdf"',
        ];

        // Send the PDF content as a downloadable file response
        return response()->make($pdfContent, 200, $headers);
    }


    public function getUpcomingTraining(){


        $userDetails = DB::table('user_details')->where('user_id', auth()->user()->id)->first();
        $location = DB::table('locations')->where('id', $userDetails->office_id)->first();
        $officeLocation = $location->parent_office_id;
        $adminData = DB::table('user_tracks')->where('user_id', auth()->user()->id)->get();
        $authorizedTracks = $adminData->pluck('track_id');
        $authorizedStates = $adminData->pluck('state_id');
        
        // All tracks and states for superadmin
        $trainings = Crttraining::join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->join('states', 'crttrainings.state_id', '=', 'states.id')
            ->join('cities', 'crttrainings.city_id', '=', 'cities.id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states as vstate', 'venues.state', '=', 'vstate.id')
            ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('training_fors', 'crttrainings.training_for_id', '=', 'training_fors.id')
            ->join('mode_of_training', 'crttrainings.mode_of_training', '=', 'mode_of_training.id')
            ->select('crttrainings.title as title', 'crttrainings.workex_title','crttrainings.workex_text','crttrainings.id as id', 'crttrainings.training_for as training_for', 'tracks.name as trackname', 'years.year as year', 'states.state as statename','vstate.state as venueState',  'cities.city as cityname', 'venues.address as venu', 'crttrainings.start_date', 'crttrainings.end_date','crttrainings.lastnominne as nomination_date', 'mode_of_training.name as mode_of_training', 'training_fors.name as training_for', 'training_fors.id as training_for_id')
            ->where('crttrainings.status', 1)
            //  ->whereDate('crttrainings.start_date', '>', Carbon::now()->format('Y-m-d'))
             ->whereDate('crttrainings.lastnominne', '>=', Carbon::now()->format('Y-m-d'))
            // ->whereIn('crttrainings.track_id', $authorizedTracks)
            // ->whereIn('crttrainings.state_id', $authorizedStates)
            ->where('crt_designations.designation_id', $userDetails->designation_id)
            ->groupBy('crt_designations.crt_id')
            // ->whereNotIn('crttrainings.training_for_id', [1, 2])
            ->orderBy('crttrainings.start_date', 'desc')
            ->get();
    
        //if (auth()->user()->isAdmin() && auth()->user()->is_admin==1 ) {
        if (auth()->user()->is_admin === 1  && $authorizedStates->search(44) === 0  && $officeLocation == 0) {
    
            $authorizedTracks = Track::pluck('id');
            $authorizedStates = States::pluck('id');
            DB::enableQueryLog();
            $trainings = Crttraining::join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
                ->join('years', 'crttrainings.year_id', '=', 'years.id')
                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                ->join('cities', 'crttrainings.city_id', '=', 'cities.id')
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('states as vstate', 'venues.state', '=', 'vstate.id')
                ->join('training_fors', 'crttrainings.training_for_id', '=', 'training_fors.id')
                ->join('mode_of_training', 'crttrainings.mode_of_training', '=', 'mode_of_training.id')
                ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                ->select('crttrainings.title as title','crttrainings.workex_title','crttrainings.workex_text', 'crttrainings.id as id', 'tracks.name as trackname','crttrainings.lastnominne as nomination_date', 'years.year as year', 'states.state as statename','vstate.state as venueState',  'cities.city as cityname', 'venues.address as venu', 'crttrainings.start_date', 'crttrainings.end_date', 'mode_of_training.name as mode_of_training', 'training_fors.name as training_for', 'training_fors.id as training_for_id')
                ->where('crttrainings.status', 1)
                ->whereDate('crttrainings.start_date', '>', Carbon::now()->format('Y-m-d'))
                ->whereDate('crttrainings.lastnominne', '>=', Carbon::now()->format('Y-m-d'))
                ->where('crt_designations.designation_id', $userDetails->designation_id)
                ->groupBy('crt_designations.crt_id')
                ->orderBy('crttrainings.start_date', 'desc')
                 ->get();
           
        }
        //dd($authorizedTracks,$authorizedStates,auth()->user()->is_admin,$trainings);
        return DataTables::of($trainings)
            ->addIndexColumn()
            ->addColumn('duration', function ($q) {
                $view = '' . date("d-m-Y", strtotime($q->start_date)) . ' to ' . date("d-m-Y", strtotime($q->end_date));
                return $view;
            })
            ->addColumn('nomination_date', function ($q) {
                $view = Carbon::parse($q->nomination_date)->format('d-m-Y');
                return $view;
            })
            //workex_text
            ->addColumn('workex_required', function ($q) {
            
                return view('backend.mycourse.partials.workExperienceTitle',['training'=>$q])->render();
            })

            ->addColumn('workex_submitted', function ($q) {
                $workE=$q?->tabtrainingstatus?->where('user_id',auth()->user()->id)->pluck('workex_text_content')->first();
                return view('backend.mycourse.partials.workExperience',['training'=>$q,'workExpContent'=>$workE])->render();
            })
            ->addColumn('venuname', function ($q) {
                $view = '<strong>' . $q->venu . '</strong>- ' . $q->cityname . ', ' . $q->venueState;
                return $view;
            })
            ->addColumn('target',function($q){
                   return $q->forDesignations->pluck('designation')->toArray();
            })
           
            ->addColumn('action', function ($q) {
                $UserCount=$q?->tabtrainingstatus?->where('user_id',auth()->user()->id)->count();
                $tab_status=$q?->tabtrainingstatus?->where('user_id',auth()->user()->id)->first();
                $reportingId=$q?->tabtrainingstatus?->where('user_id',auth()->user()->id)->pluck('reportingmanager_id')->first();
                $reportingDetails=User::where('id',$reportingId)->select('first_name','last_name')->first();
                return view('backend.mycourse.partials.applyButton', ['training' => $q,'userCount'=>$UserCount,'reportingDetails'=>$reportingDetails,'tabStatus'=>$tab_status])->render();
            })
            ->addColumn('curriculum', function ($q) {
                return view('backend.mycourse.partials.curriculum',['training' => $q])->render();
            })
            ->rawColumns(['action', 'venuname', 'duration','target','curriculum','nomination_date','workex_submitted','workex_required'])
            ->make();
       }
    


       public function getUplublishTraining(){

        // dd(Carbon::now()->format('Y-m-d'));

    $userDetails = DB::table('user_details')->where('user_id', auth()->user()->id)->first();
    
    $location = DB::table('locations')->where('id', $userDetails->office_id)->first();
    $officeLocation = $location->parent_office_id;
    $adminData = DB::table('user_tracks')->where('user_id', auth()->user()->id)->get();
    $authorizedTracks = $adminData->pluck('track_id');
    $authorizedStates = $adminData->pluck('state_id');
    
    // All tracks and states for superadmin
    $trainings = Crttraining::
        join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
        ->join('years', 'crttrainings.year_id', '=', 'years.id')
        ->join('states', 'crttrainings.state_id', '=', 'states.id')
        ->join('cities', 'crttrainings.city_id', '=', 'cities.id')
        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        ->join('states as vstate', 'venues.state', '=', 'vstate.id')
        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        ->join('training_fors', 'crttrainings.training_for_id', '=', 'training_fors.id')
        ->join('mode_of_training', 'crttrainings.mode_of_training', '=', 'mode_of_training.id')
        ->select('crttrainings.title as title', 'crttrainings.id as id','crttrainings.lastnominne as nomination_date', 'crttrainings.training_for as training_for', 'tracks.name as trackname', 'years.year as year', 'states.state as statename','vstate.state as venueState',  'cities.city as cityname', 'venues.address as venu', 'crttrainings.start_date', 'crttrainings.end_date', 'mode_of_training.name as mode_of_training', 'training_fors.name as training_for', 'training_fors.id as training_for_id')
        ->where('crttrainings.status', 1)
         ->whereDate('crttrainings.start_date', '>', Carbon::now()->format('Y-m-d'))
        // ->whereIn('crttrainings.track_id', $authorizedTracks)
        // ->whereIn('crttrainings.state_id', $authorizedStates)
        ->where('crt_designations.designation_id', $userDetails->designation_id)
        ->groupBy('crt_designations.crt_id')
        // ->whereNotIn('crttrainings.training_for_id', [1, 2])
        ->orderBy('crttrainings.start_date', 'desc')
        ->get();

    //if (auth()->user()->isAdmin() && auth()->user()->is_admin==1 ) {
    if (auth()->user()->is_admin === 1  && $authorizedStates->search(44) === 0  && $officeLocation == 0) {

        $authorizedTracks = Track::pluck('id');
        $authorizedStates = States::pluck('id');
       
        $trainings = Crttraining::with(['officeOrderDocument', 'officeOrder' => function ($query) {
            $query->select('id', 'training_id','mail_status');
            $query->withCount('corrigendum');
        }, 'officeOrder.officeorderlog' => function ($query) {
            $query->where('final_submit', 1)->select('id', 'office_order_id', 'final_submit');
        }, 'officeOrder.corrigendum'])
            ->join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
            ->join('years', 'crttrainings.year_id', '=', 'years.id')
            ->join('states', 'crttrainings.state_id', '=', 'states.id')
            ->join('cities', 'crttrainings.city_id', '=', 'cities.id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('states as vstate', 'venues.state', '=', 'vstate.id')
            ->join('training_fors', 'crttrainings.training_for_id', '=', 'training_fors.id')
            ->join('mode_of_training', 'crttrainings.mode_of_training', '=', 'mode_of_training.id')
            ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->select('crttrainings.title as title', 'crttrainings.id as id','crttrainings.lastnominne as nomination_date', 'tracks.name as trackname', 'years.year as year', 'states.state as statename','vstate.state as venueState','cities.city as cityname', 'venues.address as venu', 'crttrainings.start_date', 'crttrainings.end_date', 'mode_of_training.name as mode_of_training', 'training_fors.name as training_for', 'training_fors.id as training_for_id')
            ->where('crttrainings.status', 1)
            ->whereDate('crttrainings.start_date', '>', Carbon::now()->format('Y-m-d'))
            ->where('crt_designations.designation_id', $userDetails->designation_id)
            // ->whereDate('crttrainings.end_date', '<=', $to_date)
            ->groupBy('crt_designations.crt_id')
            ->orderBy('crttrainings.start_date', 'ASC')
             ->get();
       
      
    }
  
    return DataTables::of($trainings)
        ->addIndexColumn()
        ->addColumn('duration', function ($q) {
            $view = '' . date("d-m-Y", strtotime($q->start_date)) . ' to ' . date("d-m-Y", strtotime($q->end_date));
            return $view;
        })
        ->addColumn('nomination_date', function ($q) {
            $view = Carbon::parse($q->nomination_date)->format('d-m-Y');
            return $view;
        })
        ->addColumn('venuname', function ($q) {
            $view = '<strong>' . $q->venu . '</strong>- ' . $q->cityname . ', ' . $q->venueState;
            return $view;
        })
        ->addColumn('target',function($q){
            return $q->forDesignations->pluck('designation')->toArray();
     })
        ->addColumn('action', function ($q) use ($officeLocation) {

            return '';
        })
        ->addColumn('curriculum', function ($q) use ($officeLocation) {

            return view('backend.mycourse.partials.curriculum',['training' => $q])->render();
        })
        
        ->rawColumns(['action', 'venuname', 'duration','target','curriculum','nomination_date'])
        ->make();
   }



public function nominateYourself(Crttraining $crt){
        $UserCount=$crt->tabtrainingstatus->where('user_id',auth()->user()->id)->count();
        $reportEmpCode=auth()->user()->userDetails->reportingmanager_id;
        $reportid=User::where('emp_code',$reportEmpCode)->pluck('id')->first();
     
        if($UserCount > 0){
            return json_encode(['status' => false,'msg'=>"already Exists"]);
        }else{
          $res=  $crt->tabtrainingstatus()->create(
                ['role_id' => 4,
                'reportingmanager_id' =>$reportid,
                 'user_id' => auth()->user()->id,
                 'status' => 3,
                
                 'withdraw_status'=>0,
                 'withdraw_reason'=>0,
                 'withdraw_mode'=>0    
                ],
            );
            if($res){
                return json_encode(['status' => true,'msg'=>"nominated successfully"]);
            }
        }

}


}