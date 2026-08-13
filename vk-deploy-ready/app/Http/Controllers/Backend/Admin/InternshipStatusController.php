<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Models\Userdetail;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Mail;
use PDF;
use Yajra\DataTables\DataTables;

class InternshipStatusController extends Controller
{

    public function request_approval()
    {
        $studentid = auth()->user()->id;
        $headempcode = auth()->user()->emp_code;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;
        $currentyear = Carbon::now()->format('Y');

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'DESC')->pluck('year', 'id');
        $no_of_interns = DB::table('internship_division')
            ->select('no_of_interns')
            ->where('empcode', $headempcode)
            ->first();
        $maxinterns = $no_of_interns->no_of_interns;
        return view('backend.internship.approval_internship', compact('year', 'yearData', 'maxinterns'));

    }

    public function request_approvalDetails(Request $request)
    {

        $approvedval = $request->approvedval;
        $headempcode = auth()->user()->emp_code;
        $no_of_interns = DB::table('internship_division')
            ->select('no_of_interns')
            ->where('empcode', $headempcode)
            ->first();
        $maxinterns = $no_of_interns->no_of_interns;

        $approvedinterns = DB::table('internship_prferences')
            ->select('internship_u_id')
            ->where('div_head_empcode', $headempcode)
            ->where('status', 1)->get()->count();

        if ($approvedval == "") {

            $approval = DB::table('internship_prferences')
                ->join('internship_users', 'internship_users.id', '=', 'internship_prferences.internship_u_id')
                ->join('internship_pref_details', 'internship_pref_details.pref_id', '=', 'internship_prferences.preference_head_id')
                ->join('internship_pref_state', function ($query) {
                    $query->on('internship_pref_state.pref_id', '=', 'internship_prferences.preference_head_id');
                    $query->on('internship_pref_state.state_id', '=', 'internship_prferences.pref_state_id');
                })
                ->join('state', 'state.state_id', '=', 'internship_users.state_id')
                ->join('district', 'district.districtid', '=', 'internship_users.dist_id')
                ->where('internship_users.form_submit_value', '>=', 1)
                ->where('internship_prferences.status', 1)
                ->where('internship_users.status', '=', 1)
                ->where('internship_prferences.div_head_empcode', $headempcode)
                ->get();

        }
        if ($approvedval == 1) {

            $approval = DB::table('internship_prferences')
                ->join('internship_users', 'internship_users.id', '=', 'internship_prferences.internship_u_id')
                ->join('internship_pref_details', 'internship_pref_details.pref_id', '=', 'internship_prferences.preference_head_id')
                ->join('internship_pref_state', function ($query) {
                    $query->on('internship_pref_state.pref_id', '=', 'internship_prferences.preference_head_id');
                    $query->on('internship_pref_state.state_id', '=', 'internship_prferences.pref_state_id');
                })
                ->join('state', 'state.state_id', '=', 'internship_users.state_id')
                ->join('district', 'district.districtid', '=', 'internship_users.dist_id')
                ->where('internship_users.form_submit_value', '>=', 1)
                ->where('internship_users.status', '=', 1)
                ->whereIn('internship_prferences.status', [1, 100])
                ->where('internship_prferences.div_head_empcode', $headempcode)
                ->get();
        }

        if ($approvedval == 3) {
            // DB::enableQueryLog();
            $approval = DB::table('internship_prferences')
                ->join('internship_users', 'internship_users.id', '=', 'internship_prferences.internship_u_id')
                ->join('internship_pref_details', 'internship_pref_details.pref_id', '=', 'internship_prferences.preference_head_id')
                ->join('internship_pref_state', function ($query) {
                    $query->on('internship_pref_state.pref_id', '=', 'internship_prferences.preference_head_id');
                    $query->on('internship_pref_state.state_id', '=', 'internship_prferences.pref_state_id');
                })
                ->join('state', 'state.state_id', '=', 'internship_users.state_id')
                ->join('district', 'district.districtid', '=', 'internship_users.dist_id')
                ->where('internship_users.form_submit_value', 5)
                ->where('internship_users.status', '=', 1)
                ->where('internship_prferences.status', '>', 0)
                ->where('internship_prferences.div_head_empcode', $headempcode)
                ->get();
        }

        // dd($approval);
        //  $pathUrl = url('/storage/uploads/1617096609-NICCEM_Webinar_Jeena.pdf');

        //  $pathUrl = url('/storage/uploads/internshipcertificates/1617096609-NICCEM_Webinar_Jeena.pdf');
        // dd(DB::getQueryLog());
        $iuserArrdata = array();
        $cnt = 0;
        foreach ($approval as $key => $value) {
            $iuserArr = array();
            $iuserArr['id'] = $value->internship_u_id;
            $iuserArr['preference'] = $value->pref_name;
            $iuserArr['preference_state'] = $value->state_name;
            $iuserArr['name'] = $value->fname;
            $iuserArr['email'] = $value->email;
            $iuserArr['mobile'] = $value->mobile;
            $iuserArr['arn_no'] = $value->arn_no;
            $iuserArr['gender'] = $value->gender;
            $iuserArr['state_title'] = $value->state_title;
            $iuserArr['district_title'] = $value->district_title;
            $iuserArr['pin'] = $value->pin;
            $iuserArr['session'] = $value->session;
            $iuserArr['s_year'] = $value->s_year;
            $iuserArr['preference_head_id'] = $value->preference_head_id;
            $iuserArr['pref_state_id'] = $value->pref_state_id;
            $iuserArr['div_head_empcode'] = $value->div_head_empcode;
            $iuserArr['approvedval'] = $approvedval;
            $iuserArr['pursuing_year'] = $value->pursuing_year;
            $iuserArr['cnt'] = $cnt;
            $iuserArr['maxinterns'] = $maxinterns;
            $iuserArr['approvedinterns'] = $approvedinterns;
            $iuserArr['institutedetails'] = $value->institute_name . ' , ' . $value->institute_adress . ' , ' . $value->institue_telephone . ' , ' . $value->institute_email;

            $iuserArrdata[$cnt] = (object) $iuserArr;
            $cnt++;
        }

        $iuserArrdatalist = collect($iuserArrdata);

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($iuserArrdatalist)
            ->addIndexColumn()
            ->addColumn('crt_checkbox', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                if ($q->approvedval == "1") {
                    $view = $q->cnt + 1;
                } else {
                    $view = "<input type='checkbox' name='crtid[]' id='checkbox" . $q->id . "' class='checkbox' onclick='javascript: checkdata(this);' data_id3='" . $q->preference_head_id . "' data_id4='" . $q->pref_state_id . "' data_id2='" . $q->id . "' value='" . $q->id . "' data_id5='" . $q->maxinterns . "' data_id6='" . $q->approvedinterns . "' />";
                }
                return $view;
            })

            ->addColumn('viewinmodal', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

                $administrationdetails = DB::table('internship_academic_details')
                    ->join('internship_degree', 'internship_degree.id', '=', 'internship_academic_details.degree')
                    ->select('certificates', 'cgpatopercent', 'internship_degree.name', 'internship_academic_details.institute_name', 'internship_academic_details.marks_category', 'internship_academic_details.marks')
                    ->where('user_id', $q->id)
                    ->get();
                //  dd($administrationdetails);
                $view = "<table>
                       <thead>
                           <tr class='font-weight-bold'>
                               <td>Institute Name</td>
                               <td>Marks/Cgpa</td>
                               <td>Marks</td>
                               <td>Certificate</td>
							   <td>Cgpa Conversion formula</td>
                           </tr>
                       </thead>
                       <tbody>
                               ";

                foreach ($administrationdetails as $administrationval) {
                    $view .= "<tr>";
                    //$pathUrl = url('/storage/uploads/internshipcertificates/'.$administrationval->certificates.'');
                    $pathUrl = url('/user/viewfileadmin?id=' . base64_encode($administrationval->certificates));
                    $pathUrlcgpa = url('/user/viewfileadmin?id=' . base64_encode($administrationval->cgpatopercent));
                    $view .= "
                           <td>
                               " . $administrationval->institute_name . "
                           </td>";
                    if ($administrationval->marks_category == 1) {
                        $view .= "
                   <td>
                       Marks
                   </td>";
                    } else if ($administrationval->marks_category == 2) {
                        $view .= "
                   <td>
                   CGPA
                   </td>";
                    } else {
                        $view .= "
                   <td>

                   </td>";
                    }

                    $view .= "<td>
                   " . $administrationval->marks . "
               </td>
               <td class='p-1'>

				   <a href='" . $pathUrl . "' target='blank'>
				 <button type='button' class='btn btn-warning' data-toggle='modal' >$administrationval->name</button> </a>
               </td>
                   ";
                    if ($administrationval->cgpatopercent != '') {
                        $view .= "<td class='p-1'>
                  <!--  <button type='button' class='btn btn-primary' data-toggle='modal' data-target='#viewpdf' onclick=\"viewIframe('" . $pathUrlcgpa . "')\">View</button> -->
					<a href='" . $pathUrlcgpa . "' target='blank'>
				 <button type='button' class='btn btn-primary' data-toggle='modal' >View</button> </a>

                </td>";
                    } else {
                        $view .= "
    <td>

    </td>";
                    }
                    $view .= "</tr>";

                }

                $view .= "</tbody></table>";
                return $view;

            })

            ->addColumn('viewreference', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $referencedetails = DB::table('internship_refrences')
                    ->where('user_id', $q->id)
                    ->get();

                $view = "<button type='button' class='btn btn-primary' data-toggle='modal'  data-target='#myModal'   onclick=\"javascript: reference('" . $q->id . "')\"  >Reference Details</button> <br/><br/>";

                return $view;

            })

            ->addColumn('status', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $pfmsstatus = DB::table('internship_users')
                    ->select('pfms_status')
                    ->where('id', $q->id)
                    ->first();

                if ($pfmsstatus->pfms_status == 1) {
                    $view = "<p style='color: green'>Confirmed </p>";
                } else {
                    $view = "<p style='color: green'>confirmed </p>";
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
            ->rawColumns(['actions', 'image', 'crt_checkbox', 'viewinmodal', 'viewreference', 'status'])
            ->make();
    }

    public function approvedbydivhead(Request $request)
    {
        $response = array();
        $requestedvalue = array();
        $requestedvalue = explode(",", $request->val);
        $head_empcode = auth()->user()->emp_code;

        foreach ($requestedvalue as $reqvalue) {

            $reqmergedval = sscanf($reqvalue, '%d-%d-%d-%d');

            $userid = $reqmergedval[0];

            $prefid = $reqmergedval[2];
            $prefstate = $reqmergedval[3];

            DB::table('internship_user_staus')->insert([
                'iuser_id' => $userid,
                'division_head_empcode' => $head_empcode,
                'role_id' => 2,
                'status' => 1,
                'created_Date' => Carbon::now(),
                'action_on' => Carbon::now(),
                'action_by' => $head_empcode,
                'pref_id' => $prefid,
                'pref_state_id' => $prefstate,

            ]);

            $response = DB::table('internship_prferences')
                ->where('internship_u_id', $userid)
                ->where('preference_head_id', $prefid)
                ->update(
                    ['status' => 1]
                );

        }
        return json_encode($response);
//return redirect()->route('admin.internship_request_approvel');

    }

    public function admin_approval()
    {
        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;
        $currentyear = Carbon::now()->format('Y');
        $status = 0;
        return view('backend.internship.admin_approval_internship', compact('status'));

    }

    public function admin_approvalDetails(Request $request)
    {

        $approvalval = $request->approvedval;

        if ($approvalval == "") {
            $approvalval = 1;
        }
        if ($approvalval == "2") {
            $approvalval = 2;
        }
        if ($approvalval == "3") {
            $approvalval = 3;
        }
        if ($approvalval == "4") {
            $approvalval = 4;
        }
        if ($approvalval == "5") {
            $approvalval = 5;
        }

        $adminempcode = auth()->user()->emp_code;

        //DB::enableQueryLog();
        //  $approval   = DB::table('internship_prferences')
        //  ->join('internship_users', 'internship_users.id', '=', 'internship_prferences.internship_u_id')
        //  ->join("internship_user_staus",function($join){
        //     $join->on("internship_user_staus.division_head_empcode","=","internship_prferences.div_head_empcode")
        //         ->on("internship_user_staus.iuser_id","=","internship_prferences.internship_u_id");
        // })
        //  ->join('state', 'state.state_id', '=', 'internship_users.state_id')
        //  ->join('district', 'district.districtid', '=', 'internship_users.dist_id')
        //  ->select('internship_user_staus.id','internship_user_staus.iuser_id','fname','email','mobile','arn_no','gender','state_title','district_title','pin','session','s_year','pursuing_year','institute_name','institute_adress','institue_telephone','institute_email','internship_user_staus.status')
        //  ->where('internship_prferences.status', '=',1)
        //  ->where('internship_user_staus.status', '=',$approvalval)
        //  ->get();
      //  DB::enableQueryLog();
        $approval = DB::table('internship_user_staus')
            ->join('internship_users', 'internship_users.id', '=', 'internship_user_staus.iuser_id')
            ->join('state', 'state.state_id', '=', 'internship_users.state_id')
            ->join('district', 'district.districtid', '=', 'internship_users.dist_id')
            ->select('internship_user_staus.id', 'internship_user_staus.iuser_id', 'fname', 'email', 'mobile', 'arn_no', 'gender', 'state_title', 'district_title', 'pin', 'session', 's_year', 'pursuing_year', 'institute_name', 'institute_adress', 'institue_telephone', 'institute_email', 'internship_user_staus.status', 'internship_user_staus.pref_id', 'internship_user_staus.pref_state_id','internship_user_staus.division_head_empcode' )
            ->where('internship_user_staus.status', '=', $approvalval)
			->where('internship_users.status', '=',1)
            ->get();

      //   dd(DB::getQueryLog());
      //  $pathUrl = url('/storage/uploads/1617096609-NICCEM_Webinar_Jeena.pdf');
        $iuserArrdata = array();
        $cnt = 0;

        foreach ($approval as $key => $value) {

            $prefencesname = DB::table('internship_pref_details')
                ->where('internship_pref_details.pref_id', $value->pref_id)
                ->get();

            $prefencestatae = DB::table('internship_pref_state')
                ->where('internship_pref_state.pref_id', $value->pref_id)
                ->where('internship_pref_state.state_id', $value->pref_state_id)
                ->get();

            $bankdetails = DB::table('internship_users')
                ->select('bank_ac_no', 'bank_name', 'ifsc_code', 'branch_name', 'bankpdf', 'bank_details_flag')
                ->where('id', $value->iuser_id)
                ->get();

            $iuserArr['id'] = $value->id;
            $iuserArr['iuser_id'] = $value->iuser_id;
            $iuserArr['name'] = $value->fname;
            $iuserArr['email'] = $value->email;
            $iuserArr['mobile'] = $value->mobile;
            $iuserArr['arn_no'] = $value->arn_no;
            $iuserArr['gender'] = $value->gender;
            $iuserArr['state_title'] = $value->state_title;
            $iuserArr['district_title'] = $value->district_title;
            $iuserArr['pin'] = $value->pin;
            $iuserArr['session'] = $value->session;
            $iuserArr['approvalval'] = $approvalval;

            $iuserArr['pref_id'] = $value->pref_id;
            $iuserArr['pref_state_id'] =$value->pref_state_id;
            $iuserArr['div_head_empcode'] =$value->division_head_empcode;



            $iuserArr['s_year'] = $value->s_year;
            $iuserArr['cnt'] = $cnt;
            $iuserArr['status'] = $value->status;
            $iuserArr['pursuing_year'] = $value->pursuing_year;
            $iuserArr['institutedetails'] = $value->institute_name . ' , ' . $value->institute_adress . ' , ' . $value->institue_telephone . ' , ' . $value->institute_email;
            $iuserArr['prefname'] = $prefencesname[0]->pref_name;
            $iuserArr['prefstate'] = $prefencestatae[0]->state_name;

           // $iuserArr['pathUrl'] = $pathUrl;

            $iuserArr['bank_name'] = $bankdetails[0]->bank_name;
            $iuserArr['bank_ac_no'] = $bankdetails[0]->bank_ac_no;
            $iuserArr['branch_name'] = $bankdetails[0]->branch_name;
            $iuserArr['ifsc_code'] = $bankdetails[0]->ifsc_code;
            $iuserArr['bankpdf'] = $bankdetails[0]->bankpdf;
            $iuserArr['bank_details_flag'] = $bankdetails[0]->bank_details_flag;

            $iuserArrdata[$cnt] = (object) $iuserArr;
            $cnt++;
        }

        $iuserArrdatalist = collect($iuserArrdata);

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($iuserArrdatalist)
            ->addIndexColumn()
            ->addColumn('crt_checkbox', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                if ($q->approvalval == "1" || $q->approvalval == "2" || $q->approvalval == "3" || $q->approvalval == "4") {
                    $view = "<input type='checkbox' name='crtid[]' class='checkbox' onclick='javascript: checkdata(this);' data_id2='" . $q->iuser_id . "' data_id3='" . $q->status . "'  value='" . $q->id . "' />";
                } else if ($q->approvalval == "5") {

                    $view = "<button type='button' id='rejectbtnafterconformation' class='btn btn-danger'    data_id2='" . $q->iuser_id . "' data_id3='" . $q->status . "'  value='" . $q->id . "' style='color:#FFF' >Reject</button> ";

                    // $view = "<button type='button' id='rejectbtn' class='btn btn-danger' data-toggle='modal'  data-target='#rejectModal'  data_id2='" . $q->iuser_id . "' data_id3='" . $q->status . "'  value='" . $q->id . "' style='color:#FFF' >Reject</button> ";

                    // $view = "<button type='button' class='btn btn-danger' data-toggle='modal'  data-target='#rejectModal'   onclick=\"javascript: rejectlist('" . $q->iuser_id . "')\"  data_id2='" . $q->iuser_id . "' data_id3='" . $q->status . "'  value='" . $q->id . "' style='color:#FFF' >Reject</button> ";
                } else {

                    $view = $q->cnt + 1;

                }
                return $view;
            })






           

            ->addColumn('div_head', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
              
               $divhead  = DB::table('internship_division')
                ->select('empcode','name','division')
                ->where('division_id',$q->pref_id)
                 ->where('State_id',$q->pref_state_id)
                 ->get();
                 
                 
                $view1 = "";
                $view2 = "";
                foreach($divhead as $divheadval){                   
                    $view1 .= "<option value='".$divheadval->empcode."' ";
                    $view1 .= ($divheadval->empcode) == $q->div_head_empcode ? "selected" : "";
                    $view1 .= " >$divheadval->division | $divheadval->name</option>";
    
                    
                    $view2 .= ($divheadval->empcode) == $q->div_head_empcode ? "$divheadval->division | $divheadval->name" : "";
               
    
                                     }
                     
                if($q->approvalval== '4' || $q->approvalval== '5'){
                   
                    $view= $view2;
                }
               else if($q->approvalval== '1' || $q->approvalval== '2'){
                    $view="NA";
                }
                else{
                   
                 $view="<select class='form-control divhead'  id='divhead'> <option value=''>Select</option>$view1</select>";
                }
                 return $view;
                 })

            

        // ->addColumn('viewinmodal', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

        //         $view = "<div  data-toggle='modal' data-target='#viewpdf' onclick=\"viewIframe('".$q->pathUrl."')\"> <i class='fas fa-eye'></i></div>";

        //         return $view;
        //          })

        // ->addColumn('viewinmodal', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

        //             //  $view = '<p>Bank Acc No:-'.$bankdetails[0]->bank_ac_no.'</p><br/><p>Bank Name</p>'.$bankdetails[0]->bank_name.'<br/><p>Branch Name</p>'.$bankdetails[0]->branch_name.'<br/><p>Ifsc Code</p>'.$bankdetails[0]->ifsc_code.'<br/>';
        //             $view = '<p>'.$bankdetails[0]->bank_ac_no.'</p><br/><p>Bank Name</p>'.$bankdetails[0]->bank_name.'<br/><p>Branch Name</p>'.$bankdetails[0]->branch_name.'<br/><p>Ifsc Code</p>'.$bankdetails[0]->ifsc_code.'<br/>';

        //          return $view;

        //           })

            ->addColumn('viewreference', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $referencedetails = DB::table('internship_refrences')
                    ->where('user_id', $q->iuser_id)
                    ->get();

                $view = "<button type='button' class='btn btn-primary' data-toggle='modal'  data-target='#myModal'   onclick=\"javascript: reference('" . $q->iuser_id . "')\"  >Reference Details</button> <br/><br/>";

                return $view;

            })

            ->addColumn('bankpdf', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $pathUrl = url('/user/viewbankdetails?id=' . base64_encode($q->bankpdf));
                if ($q->bank_details_flag == 1) {
                    if ($q->approvalval == '3' || $q->approvalval == '5' || $q->approvalval == '4') {
                        $view = " <a href='" . $pathUrl . "' target='blank'>

                                <button type='button' class='btn btn-warning' data-toggle='modal' >View</button> </a><br/>
								<button type='button' class='btn btn-danger'>Returned</button><br/>";
                    } else {
                        $view = "";
                    }
                } else {
                    if ($q->approvalval == '3' || $q->approvalval == '5' || $q->approvalval == '4') {
                        if ($q->approvalval == '3') {

                            $view = " <a href='" . $pathUrl . "' target='blank'>

                                <button type='button' class='btn btn-warning' data-toggle='modal' >View</button> </a><br/>
								<button type='button' class='btn btn-primary' onclick='revertforbankdetails($q->iuser_id)' >Return back to applicant</button><br/>";
                        } else {
                            $view = " <a href='" . $pathUrl . "' target='blank'>

                                        <button type='button' class='btn btn-warning' data-toggle='modal' >View</button> </a><br/>";
                        }
                    } else {
                        $view = "";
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

            ->rawColumns(['actions', 'image', 'crt_checkbox', 'bankpdf', 'viewreference','div_head'])
            ->make();
    }

//  public function approvedbyadmin(Request $request)
    //  {
    // $requestedvalue = array();
    // $requestedvalue = explode(",", $request->val);
    // $adminempcode = auth()->user()->emp_code;
    // $divheadid = DB::table('internship_division')->where('empcode',$head_empcode)->pluck('division_id');
    // foreach ($requestedvalue as $reqvalue) {
    //     $reqmergedval= sscanf($reqvalue, '%d-%d');
    //     $userid=$reqmergedval[0];
    //     $reqmergedval2=$reqmergedval[1];
    //     DB::table('internship_user_staus')->update([
    //         'iuser_id' => $userid,
    //         'role_id' => 1,
    //         'status' => 1,
    //         'created_Date' => Carbon::now(),
    //         'action_on' => Carbon::now(),
    //         'action_by' => $adminempcode,
    //     ]);

// }

// return redirect()->route('admin.internship_request_approvel');

//  }

    public function approvedbyadmin(Request $request)
    {

        $checkboxval = array();
        $checkboxval = explode(",", $request->val);
        $status = $request->status;

        foreach ($checkboxval as $checkedval) {
            

            $mergevalue = sscanf($checkedval, '%d-%d');
            $status_id = $mergevalue[0];
            $userid = $mergevalue[1];

            $useremailquery = DB::table('internship_users')
                ->join('state', 'state.state_id', '=', 'internship_users.state_id')
                ->join('district', 'district.districtid', '=', 'internship_users.dist_id')
                ->select('email', 'fname', 'arn_no', 'adress1', 'adress2', 'pin', 'state.state_title', 'district.district_title')
                ->where('id', $userid)
                ->get();
            if ($useremailquery->count() > 0) {
                foreach ($useremailquery as $useremailval) {

                    $useremail = $useremailval->email;
                    $name = $useremailval->fname;
                    $arn_no = $useremailval->arn_no;
                    $address = $useremailval->adress1 . ',' . $useremailval->adress2 . ',' . $useremailval->state_title . ',' . $useremailval->district_title . '-' . $useremailval->pin;
                }
            }

            if ($status == 1) {

                $response = DB::table('internship_user_staus')
                    ->where('iuser_id', $userid)
                    ->where('id', $status_id)
                    ->update(
                        ['status' => 2]
                    );

                $projectdetails = DB::table('internship_user_staus')
                    ->join('internship_pref_details', 'internship_pref_details.pref_id', '=', 'internship_user_staus.pref_id')
                    ->join('internship_pref_state', 'internship_pref_state.state_id', '=', 'internship_user_staus.pref_state_id')
                    ->select('internship_pref_details.pref_name', 'internship_pref_state.state_name', 'internship_user_staus.division_head_empcode')
                    ->where('internship_user_staus.id', $status_id)->get();

                // $projectheaddetails = DB::table('digital_user_details')
                //     ->select('emp_title', 'fullname', 'designation', 'email', 'mobile')
                //     ->where('empcode', $projectdetails[0]->division_head_empcode)->get();
                //   $data=['name'=> $name,'projectname'=> $projectdetails[0]->pref_name,'projectstate'=> $projectdetails[0]->state_name,'address'=>$address];

                $data = ['name' => $name, 'projectname' => $projectdetails[0]->pref_name, 'projectstate' => $projectdetails[0]->state_name, 'arn_no' => $arn_no,'address' => $address];

                $pdf = PDF::loadView('backend.email.internship_offerletter', $data);
                $path = public_path('pdf_docs/');
                $pathToFile = storage_path('internship/offerletter/');
                $fileName = time() . rand(111, 999) . 'offerletter' . $userid . '.' . 'pdf';
                $pdf->save($path . '/' . $fileName);
                $pdf->save($pathToFile . '/' . $fileName);
                $generated_pdf_link = url('pdf_docs/' . $fileName);
                $useremail = $useremail;
                DB::table('internship_users')
                    ->where('id', $userid)

                    ->update(
                        ['form_submit_value' => 2, 'offerletter' => $fileName]
                    );

                $fulpath = public_path('pdf_docs') . '/' . $fileName;

                $data = array(
                    'name' => $name,
                    'toemail' => $useremail,
                    'ccemail'=>"internship-nic@nic.in",
                    'subject' => "Internship offer Letter",
                    'fullpath' => $fulpath,
                );

                 Mail::send('backend.email.internship_offeremail', $data, function ($message) use ($data) {
                    $message->to($data['toemail'])->subject($data['subject']);
                     $message->cc($data['ccemail']);
                     $message->attach($data['fullpath']);

                     $message->from("internship-nic@nic.in");
                 });

            }

            if ($status == 30) {

                $response = DB::table('internship_user_staus')
                    ->where('iuser_id', $userid)
                    ->where('id', $status_id)
                    ->update(
                        ['status' => 4]
                    );

                $formsubval = DB::table('internship_users')
                    ->where('id', $userid)
                    ->update(
                        ['form_submit_value' => 4]
                    );

                $data = ['name' => $name];
                $pdf = PDF::loadView('backend.email.internship_bankack', $data);
                $path = public_path('pdf_docs/');
                $fileName = time() . rand(111, 999) . '.' . 'pdf';

                $pdf->save($path . '/' . $fileName);
                $generated_pdf_link = url('pdf_docs/' . $fileName);

                $fulpath = public_path('pdf_docs') . '/' . $fileName;

                $data = array(
                    'toemail' => $useremail,
                    'ccemail' => "internship-nic@nic.in",
                    'subject' => "bank confirmation",
                    'fullpath' => $fulpath,

                );

                 Mail::send('backend.email.internship_bankackemail', $data, function ($message) use ($data) {
                     $message->to($data['toemail'])->subject($data['subject']);
                     $message->cc($data['ccemail']);
                     $message->attach($data['fullpath']);

                     $message->from("internship-nic@nic.in");
                 });

            }

            if ($status == 4) {

                $response = DB::table('internship_user_staus')
                    ->where('iuser_id', $userid)
                    ->where('id', $status_id)
                    ->update(
                        ['status' => 5]
                    );

                $projectdetails = DB::table('internship_user_staus')
                    ->join('internship_pref_details', 'internship_pref_details.pref_id', '=', 'internship_user_staus.pref_id')
                    ->join('internship_pref_state', 'internship_pref_state.state_id', '=', 'internship_user_staus.pref_state_id')
                    ->select('internship_pref_details.pref_name', 'internship_pref_state.state_name', 'internship_user_staus.division_head_empcode')
                    ->where('internship_user_staus.id', $status_id)->get();

                $projectheaddetails = DB::table('digital_user_details')
                    ->select('emp_title', 'fullname', 'designation', 'email', 'mobile')
                    ->where('empcode', $projectdetails[0]->division_head_empcode)->get();

                $formsubval = DB::table('internship_division')
                    ->where('empcode', $projectdetails[0]->division_head_empcode)
                    ->update(
                        ['status' => 1]
                    );

                $data = ['name' => $name, 'projectname' => $projectdetails[0]->pref_name, 'projectstate' => $projectdetails[0]->state_name, 'arn_no' => $arn_no, 'emp_title' => $projectheaddetails[0]->emp_title, 'fullname' => $projectheaddetails[0]->fullname, 'designation' => $projectheaddetails[0]->designation, 'email' => $projectheaddetails[0]->email, 'mobile' => $projectheaddetails[0]->mobile, 'address' => $address];

                $pdf = PDF::loadView('backend.email.internship_confirmation', $data);
                $path = public_path('pdf_docs/');
                $pathToFile = storage_path('internship/offerletter/');
                //$fileName =  time().rand(111,999).'.'. 'pdf' ;
                $fileName = time() . rand(111, 999) . 'confirmation' . $userid . '.' . 'pdf';
                $pdf->save($path . '/' . $fileName);
                $pdf->save($pathToFile . '/' . $fileName);
                $generated_pdf_link = url('pdf_docs/' . $fileName);

                $fulpath = public_path('pdf_docs') . '/' . $fileName;
                $fulpath1 = public_path('DII') . '/pfms.pdf';

                $formsubval = DB::table('internship_users')
                    ->where('id', $userid)
                    ->update(
                        ['form_submit_value' => 5, 'confirmationletter' => $fileName]
                    );

                $data = array(
                    'toemail' => $useremail,
					'ccemail' => "internship-nic@nic.in",
                    'name' => $name,
                    'subject' => "Internship confirmation Letter",
                    'fullpath' => $fulpath,
                    'fullpath1' => $fulpath1,

                );

                 Mail::send('backend.email.internship_confirmationemail', $data, function ($message) use ($data) {
                    $message->to($data['toemail'])->subject($data['subject']);
                     $message->cc($data['ccemail']);
                     $message->attach($data['fullpath']);
                     $message->attach($data['fullpath1']);

                     $message->from("internship-nic@nic.in");
                 });

            }

        }

        return json_encode($response);

// return redirect()->route('admin.internship_request_approvel');

    }



    public function forwardtodivisionhead(Request $request)
    {

        $checkboxval = array();
        $checkboxval = explode(",", $request->val);
 
        foreach ($checkboxval as $checkedval) {

            $checkboxmergedval= sscanf($checkedval, '%d-%d-%d-%d');
                    $internshi_status_id=$checkboxmergedval[0];
                    $user_id=$checkboxmergedval[1];
                    $prefid=$checkboxmergedval[2];
                    $headempcode=$checkboxmergedval[3];

                    $response = DB::table('internship_division')
                    ->where('empcode', $headempcode)
                   
                    ->update(
                        ['status' => 1]
                         );

                $response = DB::table('internship_user_staus')
                    ->where('iuser_id', $user_id)
                    ->where('id', $internshi_status_id)
                    ->update(
                        ['status' => 4,'division_head_empcode'=>$headempcode,'action_by'=>auth()->user()->emp_code]
                         );

                 $response = DB::table('internship_prferences')
                     ->where('internship_u_id', $user_id)
                     ->where('status', 1)
                        ->update(
                      ['div_head_empcode' =>$headempcode]
                     );
     

        }

        return json_encode($response);


    }





    public function referencedetailsDetailsFilter($userid)
    {

        $referencedetails = DB::table('internship_refrences')
            ->where('user_id', $userid)->get();

        return json_encode($referencedetails);
    }

    public function request_approval_admin()
    {
        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;
        $currentyear = Carbon::now()->format('Y');

        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'DESC')->pluck('year', 'id');
        return view('backend.internship.admin_allotmentlist', compact('year', 'yearData'));

    }

    public function request_approval_admin_details(Request $request)
    {
        $approvedval = $request->approvedval;
        $headempcode = auth()->user()->emp_code;

        if ($approvedval == "") {

            $approval = DB::table('internship_prferences')
                ->join('internship_users', 'internship_users.id', '=', 'internship_prferences.internship_u_id')
                ->join('internship_edupattern', 'internship_edupattern.id', '=', 'internship_users.education_pattern')
                ->join('internship_pref_details', 'internship_pref_details.pref_id', '=', 'internship_prferences.preference_head_id')
                ->join('internship_pref_state', function ($query) {
                    $query->on('internship_pref_state.pref_id', '=', 'internship_prferences.preference_head_id');
                    $query->on('internship_pref_state.state_id', '=', 'internship_prferences.pref_state_id');
                })
                ->join('state', 'state.state_id', '=', 'internship_users.state_id')
                ->join('district', 'district.districtid', '=', 'internship_users.dist_id')
                ->where('internship_users.form_submit_value', '=', 1)
				 ->where('internship_users.status', '=', 1)
                ->where('internship_prferences.div_head_empcode', 0)
				 ->groupBy('internship_users.id')
                ->get();

        }
        if ($approvedval == 2) {

            $approval = DB::table('internship_prferences')
                ->join('internship_users', 'internship_users.id', '=', 'internship_prferences.internship_u_id')
                ->join('internship_edupattern', 'internship_edupattern.id', '=', 'internship_users.education_pattern')
                ->join('internship_pref_details', 'internship_pref_details.pref_id', '=', 'internship_prferences.preference_head_id')
                ->join('internship_pref_state', function ($query) {
                    $query->on('internship_pref_state.pref_id', '=', 'internship_prferences.preference_head_id');
                    $query->on('internship_pref_state.state_id', '=', 'internship_prferences.pref_state_id');
                })
                ->join('state', 'state.state_id', '=', 'internship_users.state_id')
                ->join('district', 'district.districtid', '=', 'internship_users.dist_id')
                ->where('internship_users.form_submit_value', '>=', 1)
                ->where('internship_users.document_approval', '=', 1)
                ->where('internship_users.status', '=', 1)
                ->where('internship_prferences.div_head_empcode', 0)
                ->get();
        }
        if ($approvedval == 1) {

            $approval = DB::table('internship_prferences')
                ->join('internship_users', 'internship_users.id', '=', 'internship_prferences.internship_u_id')
                ->join('internship_edupattern', 'internship_edupattern.id', '=', 'internship_users.education_pattern')
                ->join('internship_pref_details', 'internship_pref_details.pref_id', '=', 'internship_prferences.preference_head_id')
                ->join('internship_pref_state', function ($query) {
                    $query->on('internship_pref_state.pref_id', '=', 'internship_prferences.preference_head_id');
                    $query->on('internship_pref_state.state_id', '=', 'internship_prferences.pref_state_id');
                })
                ->join('state', 'state.state_id', '=', 'internship_users.state_id')
                ->join('district', 'district.districtid', '=', 'internship_users.dist_id')
                ->where('internship_users.form_submit_value', '>=', 1)
                ->where('internship_users.status', '=', 1)
                ->where('internship_prferences.status','=', 1 )
                ->get();
				
        }

        if ($approvedval == 3) {

            $approval = DB::table('internship_prferences')
                ->join('internship_users', 'internship_users.id', '=', 'internship_prferences.internship_u_id')
                ->join('internship_edupattern', 'internship_edupattern.id', '=', 'internship_users.education_pattern')
                ->join('internship_pref_details', 'internship_pref_details.pref_id', '=', 'internship_prferences.preference_head_id')
                ->join('internship_pref_state', function ($query) {
                    $query->on('internship_pref_state.pref_id', '=', 'internship_prferences.preference_head_id');
                    $query->on('internship_pref_state.state_id', '=', 'internship_prferences.pref_state_id');
                })
                ->join('state', 'state.state_id', '=', 'internship_users.state_id')
                ->join('district', 'district.districtid', '=', 'internship_users.dist_id')
                ->where('internship_prferences.status', 100)
                ->where('internship_users.status', '=', 0)
                ->get();
        }

        $iuserArrdata = array();
        $cnt = 0;
        foreach ($approval as $key => $value) {
            $iuserArr = array();
            $iuserArr['id'] = $value->internship_u_id;
            $iuserArr['preference'] = $value->pref_name;
            $iuserArr['preference_state'] = $value->state_name;
            $iuserArr['name'] = $value->fname;
            $iuserArr['email'] = $value->email;
            $iuserArr['mobile'] = $value->mobile;
            $iuserArr['arn_no'] = $value->arn_no;
            $iuserArr['gender'] = $value->gender;
            $iuserArr['state_title'] = $value->state_title;
            $iuserArr['district_title'] = $value->district_title;
            $iuserArr['pin'] = $value->pin;
            $iuserArr['session'] = $value->session;
            $iuserArr['s_year'] = $value->s_year;
            $iuserArr['preference_head_id'] = $value->preference_head_id;
            $iuserArr['pref_state_id'] = $value->pref_state_id;
            $iuserArr['div_head_empcode'] = $value->div_head_empcode;
            $iuserArr['approvedval'] = $approvedval;

            $iuserArr['pursuing_year'] = $value->pursuing_year . ' ( ' . $value->name . ' )';
            $iuserArr['cnt'] = $cnt;
            $iuserArr['institutedetails'] = $value->institute_name . ' , ' . $value->institute_adress . ' , ' . $value->institue_telephone . ' , ' . $value->institute_email;
            // $iuserArr['pathUrl']=$pathUrl;
            $iuserArrdata[$cnt] = (object) $iuserArr;
            $cnt++;
        }

        $iuserArrdatalist = collect($iuserArrdata);

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($iuserArrdatalist)
            ->addIndexColumn()
            ->addColumn('crt_checkbox', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                if ($q->approvedval == 1 || $q->approvedval == 3) {
                    $view = $q->cnt + 1;

                } else {
                    $view = "<input type='checkbox' name='crtid[]' class='checkbox' onclick='javascript: checkdata(this);' data_id3='" . $q->preference_head_id . "' data_id4='" . $q->pref_state_id . "' data_id2='" . $q->id . "' value='" . $q->id . "'/>";
                }
                return $view;
            })

            ->addColumn('div_head', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

                $divhead = DB::table('internship_division')
                    ->select('empcode', 'name', 'division')
                    ->where('division_id', $q->preference_head_id)
                    ->where('State_id', $q->pref_state_id)
                    ->get();

                $view1 = "";
                $view2 = "";
                
                foreach ($divhead as $divheadval) {

                    $view1 .= "<option value='" . $divheadval->empcode . "' ";
                    $view1 .= ($divheadval->empcode) == $q->div_head_empcode ? "selected" : "";
                    $view1 .= " >$divheadval->division | $divheadval->name</option>";

                    $view2 .= ($divheadval->empcode) == $q->div_head_empcode ? "$divheadval->division | $divheadval->name" : "";

                }

                if ($q->approvedval == '1') {

                    $view = $view2;
                } else if ($q->approvedval == '3') {
                    $view = "NA";
                } else {

                    $view = "<select class='form-control divhead' onchange='javascript: divhead(this.value)' id='divhead'> <option value=''>Select</option>$view1</select>";
                }
                return $view;
            })

            ->addColumn('viewinmodal', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

                $administrationdetails = DB::table('internship_academic_details')
                    ->join('internship_degree', 'internship_degree.id', '=', 'internship_academic_details.degree')
                    ->select('certificates', 'cgpatopercent', 'internship_degree.name', 'internship_academic_details.institute_name', 'internship_academic_details.marks_category', 'internship_academic_details.marks')
                    ->where('user_id', $q->id)
                    ->get();
                //  dd($administrationdetails);
                $view = "<table>
                        <thead>
                            <tr class='font-weight-bold'>
                                <td>Institute Name</td>
                                <td>Marks/Cgpa</td>
                                <td>Marks</td>
                                <td>Certificate</td>
                                <td>Cgpa conversion formula</td>
                            </tr>
                        </thead>
                        <tbody>
                                ";

                foreach ($administrationdetails as $administrationval) {
                    $view .= "<tr>";

                    //  $pathUrl = url('/storage/uploads/internshipcertificates/'.$administrationval->certificates.'');
                    $pathUrl = url('/user/viewfileadmin?id=' . base64_encode($administrationval->certificates));
                    $pathUrlcgpa = url('/user/viewfileadmin?id=' . base64_encode($administrationval->cgpatopercent));

                    $view .= "
                            <td>
                                " . $administrationval->institute_name . "
                            </td>";
                    if ($administrationval->marks_category == 1) {
                        $view .= "
                    <td>
                        Marks
                    </td>";
                    } else if ($administrationval->marks_category == 2) {

                        $view .= "
                    <td>
                    CGPA
                    </td>";
                    } else {
                        $view .= "
                    <td>

                    </td>";
                    }

                    $view .= "<td>
                    " . $administrationval->marks . "
                </td>
                <td class='p-1'>
				<!-- <button type='button' class='btn btn-warning' data-toggle='modal' data-target='#viewpdf' onclick=\"viewIframe('" . $pathUrl . "')\">$administrationval->name</button>-->
				<a href='" . $pathUrl . "' target='blank'>
				 <button type='button' class='btn btn-warning' data-toggle='modal' >$administrationval->name</button> </a>
                </td>
                    ";
                    if ($administrationval->cgpatopercent != '') {
                        $view .= "<td class='p-1'>
                  <!--  <button type='button' class='btn btn-warning' data-toggle='modal' data-target='#viewpdf' onclick=\"viewIframe('" . $pathUrlcgpa . "')\">View</button> -->
					<a href='" . $pathUrlcgpa . "' target='blank'>
				 <button type='button' class='btn btn-primary' data-toggle='modal' >View</button> </a>

                </td>";
                    } else {
                        $view .= "
    <td>

    </td>";
                    }

                    ;

                    $view .= "</tr>";

                }

                $view .= "</tbody></table>";
                return $view;

            })

            ->addColumn('viewreference', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $referencedetails = DB::table('internship_refrences')
                    ->where('user_id', $q->id)
                    ->get();

                $view = "<button type='button' class='btn btn-primary' data-toggle='modal'  data-target='#myModal'   onclick=\"javascript: reference('" . $q->id . "')\"  >Reference Details</button> <br/><br/>";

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
            ->rawColumns(['actions', 'image', 'crt_checkbox', 'viewinmodal', 'viewreference', 'div_head'])
            ->make();
    }

    public function forwardtodivhead(Request $request)
    {

        $response = array();
        $requestedvalue = array();
        $requestedvalue = explode(",", $request->val);

        foreach ($requestedvalue as $reqvalue) {
            $reqmergedval = sscanf($reqvalue, '%d-%d-%d-%d');

            $userid = $reqmergedval[0];
           // $headempcode = $reqmergedval[1];
            $prefid = $reqmergedval[2];
            $prefstate = $reqmergedval[3];

            DB::table('internship_user_staus')->insert([
                'iuser_id' => $userid,
             //   'division_head_empcode' => $headempcode,
                'role_id' => 2,
                'status' => 1,
                'created_Date' => Carbon::now(),
                'action_on' => Carbon::now(),
                //   'action_by' => $headempcode,
                'pref_id' => $prefid,
                'pref_state_id' => $prefstate,

            ]);

            // DB::enableQueryLog();
            $response = DB::table('internship_prferences')
                ->where('internship_u_id', $userid)
                ->where('preference_head_id', $prefid)
                ->where('pref_state_id', $prefstate)
                ->update(
                    ['status' => 1]
                );
// dd(DB::getQueryLog());

        }
        return json_encode($response);
//return redirect()->route('admin.internship_request_approvel');

    }

    public function notforwarded(Request $request)
    {

        $response = array();
        $requestedvalue = array();
        $requestedvalue = explode(",", $request->val);
// $head_empcode = auth()->user()->emp_code;

        foreach ($requestedvalue as $reqvalue) {

            $reqmergedval = sscanf($reqvalue, '%d-%d-%d-%d');
            $userid = $reqmergedval[0];
            $headempcode = $reqmergedval[1];
            $prefid = $reqmergedval[2];
            $prefstate = $reqmergedval[3];
            $response = DB::table('internship_prferences')
                ->where('internship_u_id', $userid)
                ->where('preference_head_id', $prefid)
                ->where('pref_state_id', $prefstate)
                ->update(
                    ['div_head_empcode' => 100, 'status' => 100]
                );
            $response1 = DB::table('internship_users')
                ->where('id', $userid)
                ->update(
                    ['status' => 0]
                );

        }
        return json_encode($response);

    }

    public function viewfile(Request $request)
    {
        $id = base64_decode($request->id);
        $internshipadmin = DB::table('internship_division')
            ->where('internship_division.empcode', Auth::user()->emp_code)
            ->where('internship_division.division_id', 0)
			->orWhere('internship_division.status', 1)
            ->count();

        if (isset($request->id)) {

            $certificate = DB::table('internship_academic_details')->where('certificates', $id)->orWhere('cgpatopercent', $id)->first();

            if (!empty($certificate)) {

                if ($internshipadmin > 0) {
                    $pathToFile = storage_path('internship/internshipcertificates/' . $id);

                    return response()->file($pathToFile);
                } else {
                    abort('401');
                }

            } else {
                abort('404');
            }
        } else {
            abort('404');
        }

    }

    public function viewimage(Request $request)
    {
        $id = base64_decode($request->id);
        if (isset($request->id)) {

            $certificate = DB::table('internship_users')->where('photo', $id)->orWhere('sign', $id)->first();
            if (!empty($certificate)) {

                if (auth('internship_users')->user()->id == $certificate->id) {
                    $pathToFile = storage_path('internship/photograph/' . $id);

                    return response()->file($pathToFile);

                } else {
                    abort('401');
                }
            } else {
                abort('404');
            }
        } else {
            abort('404');
        }

    }

    public function viewbankfile(Request $request)
    {
        $id = base64_decode($request->id);

        $internshipadmin = DB::table('internship_division')
            ->where('internship_division.empcode', Auth::user()->emp_code)
            ->count();

        if (isset($request->id)) {

            if ($internshipadmin > 0) {
                $pathToFile = storage_path('internship/bankbook/' . $id);

                return response()->file($pathToFile);
            } else {
                abort('401');
            }

        } else {
            abort('404');
        }

    }

    public function rejectdbyadmin(Request $request)
    {

        $checkboxval = array();
        $checkboxval = explode(",", $request->val);

        $status = $request->status;

        foreach ($checkboxval as $checkedval) {

            $mergevalue = sscanf($checkedval, '%d-%d');
            $status_id = $mergevalue[0];
            $userid = $mergevalue[1];

            $useremailquery = DB::table('internship_users')
                ->select('email', 'fname', 'arn_no')
                ->where('id', $userid)
                ->get();
            if ($useremailquery->count() > 0) {
                foreach ($useremailquery as $useremailval) {

                    $useremail = $useremailval->email;
                    $name = $useremailval->fname;
                    $arn_no = $useremailval->arn_no;
                }
            }

          //  $projecthead = DB::table('internship_user_staus')
          //      ->where('iuser_id', $userid)
           //     ->where('id', $status_id)
           //     ->select('division_head_empcode')->get();

          //  $projectheaddetails = DB::table('digital_user_details')
          //     ->select('emp_title', 'fullname', 'designation', 'email', 'mobile')
           //     ->where('empcode', $projecthead[0]->division_head_empcode)->get();

            if ($status == 2 || $status == 1 ||  $status == 3) {

                $response = DB::table('internship_user_staus')
                    ->where('iuser_id', $userid)
                    ->where('id', $status_id)
                    ->update(
                        ['status' => 100]
                    );
                $response = DB::table('internship_prferences')
                    ->where('internship_u_id', $userid)
                    ->where('status', 1)
                    ->update(
                        ['status' => 100]
                    );
                $response = DB::table('internship_users')
                    ->where('id', $userid)
                    ->update(
                        ['status' => 0]
                    );

            }


        }

        return json_encode($response);

    }

    public function revertforbankdetails(Request $request)
    {

        $userid = $request->val;
        //   $response=   DB::table('internship_user_staus')
        //  ->where('iuser_id', $userid)
        //  ->update(
        //      ['status' =>2]
        //  );
        $response = DB::table('internship_users')
            ->where('id', $userid)
            ->update(
                ['bank_details_flag' => 1]
            );

        $useremailquery = DB::table('internship_users')
            ->select('email', 'fname', 'arn_no', 'bank_ac_no', 'bank_name', 'ifsc_code', 'branch_name', 'bankpdf')
            ->where('id', $userid)
            ->get();

        DB::table('internship_bankdetails_history')->insert(
            ['bank_ac_no' => $useremailquery[0]->bank_ac_no, 'bank_name' => $useremailquery[0]->bank_name, 'ifsc_code' => $useremailquery[0]->ifsc_code, 'branch_name' => $useremailquery[0]->branch_name, 'bankpdf' => $useremailquery[0]->bankpdf, 'user_id' => $userid]
        );

        if ($useremailquery->count() > 0) {
            foreach ($useremailquery as $useremailval) {

                $useremail = $useremailval->email;
                $name = $useremailval->fname;
                $arn_no = $useremailval->arn_no;
            }
        }

        $data = array(
            'name' => $name,
            'toemail' => $useremail,
			'ccemail' => "internship-nic@nic.in",
            'arn_no' => $arn_no,
            'subject' => "bank details",

        );

         Mail::send('backend.email.reenterbankdetailsemail', $data, function ($message) use ($data) {
             $message->to($data['toemail'])->subject($data['subject']);
			    $message->cc($data['ccemail']);
             $message->from("internship-nic@nic.in");
         });

        return json_encode($response);

    }

    public function mailerforprojecthead()
    {

        return view('backend.internship.mailerforprojectguide');

    }

    public function projectheaddata(Request $request)
    {

        $studentid = auth()->user()->id;

        $projecthead = DB::select("SELECT CONCAT(emp_title,' ',fullname) AS name,designation,email,division_name,division FROM `internship_division` join digital_user_details on digital_user_details.empcode=internship_division.empcode where division_id !=0");

        $admin_model = new Userdetail();
        $trainingArr = array();
        $cnt = 0;
        foreach ($projecthead as $key => $value) {
            $headArr = array();
            $headArr['name'] = $value->name;
            $headArr['designation'] = $value->designation;
            $headArr['email'] = $value->email;
            $headArr['division_name'] = $value->division_name;
            $headArr['division'] = $value->division;

            $trainingArr[$cnt] = (object) $headArr;
            $cnt++;
        }
        $projecthead = collect($trainingArr);

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($projecthead)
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

            ->rawColumns(['actions', 'image'])
            ->make();
    }

    public function projectheadmail(Request $request)
    {

        $head_empcode = auth()->user()->emp_code;

        $approval = DB::table('internship_division')
            ->join('digital_user_details', 'internship_division.empcode', '=', 'digital_user_details.empcode')
            ->select('email')
            ->where('internship_division.division_id', '!=', 0)
            ->where('internship_division.status', '=', 1)
            ->get();

        return json_encode($approval);

    }

    public function maildivhead(Request $request)
    {
        $toemail = preg_replace('/\s+/', '', $request->toemail);
        $ccemail = preg_replace('/\s+/', '', $request->ccemail);
        $fulpath = public_path('DII') . '/attendencestatement.pdf';

        $fulpath1 = public_path('DII') . '/joiningformat.pdf';
        $data = array(
            'name' => 'test',
            'tomail' => explode(',', $toemail),
            'fromail' => $request->fromemail,
            'ccemail' => explode(',', $ccemail),
            'content' => $request->mailbox,
            'fullpath' => $fulpath,
            'fullpath1' => $fulpath1,
            'subject' => $request->subjectemail,
        );

         Mail::send('backend.email.projectheadmail', $data, function ($message) use ($data) {
            foreach ($data['tomail'] as $toM) {
                $message->to($toM);
             }
             foreach ($data['ccemail'] as $ccM) {
                 $message->cc($ccM);
             }
             $message->cc('internship-nic@nic.in');
             $message->from($data['fromail']);
             $message->attach($data['fullpath']);
             $message->attach($data['fullpath1']);
             $message->subject($data['subject']);
         });
		 
        return back()->withFlashSuccess('Mail Send  Successfully!');
    }

    public function internshipuserdetails()
    {
        $prefname=DB::table('internship_pref_details')->select('pref_id', 'pref_name')->get();
    
        return view('backend.internship.approvaldetails', compact( 'prefname'));
        

    }

    public function internshipuserdetailsdata(Request $request)
    {
        $approvedval = $request->approvedval;
        $headempcode = auth()->user()->emp_code;
    $prefid=$request->prefid;
       

             $approvalquery  = DB::table('internship_prferences')
                ->join('internship_users', 'internship_users.id', '=', 'internship_prferences.internship_u_id')
                ->join('internship_pref_details', 'internship_pref_details.pref_id', '=', 'internship_prferences.preference_head_id')
                ->join('internship_edupattern', 'internship_edupattern.id', '=', 'internship_users.education_pattern')
                ->join('internship_pref_state', function ($query) {
                    $query->on('internship_pref_state.pref_id', '=', 'internship_prferences.preference_head_id');
                    $query->on('internship_pref_state.state_id', '=', 'internship_prferences.pref_state_id');
                })
                ->join('state', 'state.state_id', '=', 'internship_users.state_id')
                ->join('district', 'district.districtid', '=', 'internship_users.dist_id')
                ->where('internship_users.form_submit_value', '>=', 1)
                ->where('internship_prferences.div_head_empcode', 0)
                ->where('internship_users.document_approval', 1)
				->where('internship_users.avg_marks','!=' ,0);
				
				
				  if(!empty($prefid)){
                    $approval=$approvalquery->Where('internship_pref_details.pref_id',$prefid)
                     ->orderBy('pref_name', 'ASC')
                ->orderBy('state_name', 'ASC')
				->orderBy('avg_marks', 'desc')
				
                ->get();
                
                }else{
                    
                    $approval=$approvalquery->orderBy('pref_name', 'ASC')
                ->orderBy('state_name', 'ASC')
				->orderBy('avg_marks', 'desc')
                ->get();
                }
				
				
				
				
				
				
				
			
       
        $iuserArrdata = array();
        $cnt = 0;
        foreach ($approval as $key => $value) {
            $iuserArr = array();
            $iuserArr['id'] = $value->internship_u_id;
            $iuserArr['preference'] = $value->pref_name;
            $iuserArr['preference_state'] = $value->state_name;
            $iuserArr['name'] = $value->fname;
            $iuserArr['email'] = $value->email;
            $iuserArr['mobile'] = $value->mobile;
            $iuserArr['arn_no'] = $value->arn_no;
            $iuserArr['gender'] = $value->gender;
            $iuserArr['state_title'] = $value->state_title;
            $iuserArr['district_title'] = $value->district_title;
            $iuserArr['pin'] = $value->pin;
            $iuserArr['session'] = $value->session;
            $iuserArr['s_year'] = $value->s_year;
			$iuserArr['avg_marks'] = $value->avg_marks;
            $iuserArr['preference_head_id'] = $value->preference_head_id;
            $iuserArr['pref_state_id'] = $value->pref_state_id;
            $iuserArr['div_head_empcode'] = $value->div_head_empcode;
            $iuserArr['approvedval'] = $approvedval;

            $iuserArr['pursuing_year'] = $value->pursuing_year . ' ( ' . $value->name . ' )';
            $iuserArr['cnt'] = $cnt;
            $iuserArr['institutedetails'] = $value->institute_name . ' , ' . $value->institute_adress . ' , ' . $value->institue_telephone . ' , ' . $value->institute_email;
            $iuserArrdata[$cnt] = (object) $iuserArr;
            $cnt++;
        }

        $iuserArrdatalist = collect($iuserArrdata);

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($iuserArrdatalist)
            ->addIndexColumn()

            ->addColumn('avgmarks', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                //  DB::enableQueryLog();
                $totalmarks = DB::select('SELECT user_id,sum(total_marks) as marks,count(user_id) totdegree FROM `internship_academic_details` where degree in(3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18) and user_id=' . $q->id . ' group by user_id ');
                // dd(DB::getQueryLog());

                $total_marks = $totalmarks[0]->marks;
                $total_marks = number_format((float) $total_marks, 2, '.', '');
                $totdegree = $totalmarks[0]->totdegree;

                $view = $total_marks / $totdegree;

                return $view;
            })

            ->rawColumns(['avgmarks'])
            ->make();
    }

    public function pfmsdetail()
    {

        return view('backend.internship.pfms');

    }

    public function pfmsdetaildata(Request $request)
    {

        $approval = DB::table('internship_users')
            ->where('internship_users.form_submit_value', '>=', 5)
            ->where('internship_users.status', '=', 1)
            ->get();

        $pfmsarray = array();
        $cnt = 0;
        foreach ($approval as $key => $value) {
            $pfmsArr = array();

            $pfmsArr['pfms'] = $value->pfms;
            $pfmsArr['bank'] = $value->bankpdf;
            $pfmsArr['arn_no'] = $value->arn_no;
            $pfmsArr['name'] = $value->fname;
            $pfmsArr['email'] = $value->email;
            $pfmsArr['mobile'] = $value->mobile;
            $pfmsArr['pfms_status'] = $value->pfms_status;

            $pfmsarray[$cnt] = (object) $pfmsArr;
            $cnt++;
        }
        $pfmsreport = collect($pfmsarray);

        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;

        return DataTables::of($pfmsreport)
            ->addIndexColumn()

            ->addColumn('pfms', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $pathUrl = url('/user/viewpfms?id=' . base64_encode($q->pfms));

                if ($q->pfms_status >= 1) {
                    $view = " <a href='" . $pathUrl . "' target='blank'>

                <button type='button' class='btn btn-primary' data-toggle='modal' >View</button> </a><br/>";

                } else {
                    $view = "";

                }

                return $view;

            })


            ->addColumn('pfmsapprovebtn', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                

                if ($q->pfms_status == 1) {

                    $view = "<button type='button' class='btn btn-success' data-toggle='modal' onclick=\"javascript: pfmsaction('" . $q->arn_no . "')\"  >Approve</button>"; 
                    $view .= "<button type='button' class='btn btn-danger'  data-toggle='modal' style='margin-left:10px;color:#FFF' onclick=\"javascript: pfmsreject('" . $q->arn_no . "')\"  >Revert</button>";
                }
                else if ($q->pfms_status == 2) {
                    $view = "<button disabled type='button' class='btn btn-danger' data-toggle='modal' style='color:#FFF'>Reverted</button>";

                }
                else if ($q->pfms_status == 3) {
                    $view = "<button  disabled type='button' class='btn btn-success' data-toggle='modal' >Approved</button>";

                }
                
                else {
                    $view = "";

                }

                return $view;

            })

            ->addColumn('bankdetails', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $pathUrl = url('/user/viewbankdetails?id=' . base64_encode($q->bank));
                    $view = " <a href='" . $pathUrl . "' target='blank'>
                <button type='button' class='btn btn-warning' data-toggle='modal' >View</button> </a><br/>";
                return $view;

            })

            ->rawColumns(['pfms', 'bankdetails','pfmsapprovebtn'])
            ->make();
    }

    public function viewpfms(Request $request)
    {
        $id = base64_decode($request->id);

        $internshipadmin = DB::table('internship_division')
            ->where('empcode', Auth::user()->emp_code)
            ->count();

        if (isset($request->id)) {

            if ($internshipadmin > 0) {
                $pathToFile = storage_path('internship/pfms/' . $id);

                return response()->file($pathToFile);
            } else {
                abort('401');
            }

        } else {
            abort('404');
        }

    }

    public function addpreferences()
    {

        if (auth()->check()) {

            $users = DB::table('internship_users')->where('form_submit_value', '>=', 1)->get();
            $years = DB::table('years')->where('status', 1)->orderBy('year', 'desc')->get();
            $preferences = DB::table('internship_pref_details')->get();
            return view('backend.internship.addpreferences', compact('users', 'years', 'preferences'));

        } else {
            return abort('403');
        }
    }

    public function prefstateajax(Request $request)
    {

        $id = $request->id;

        $state_name = array();
        $state_name = DB::table('internship_pref_state')->select('state_id', 'state_name')->where('pref_id', $id)->orderBy('state_name', 'ASC')->get();

        $ajaxdata['statename'] = $state_name;

        return json_encode($ajaxdata);
    }

    public function addmoreprefences(Request $request)
    {
        $internshipadmin = DB::table('internship_division')        
        ->where('internship_division.empcode', Auth::user()->emp_code)
        ->where('internship_division.division_id',0)
        ->count();  			
        if ($internshipadmin > 0) {
        $request->validate([
            'userid.*' => 'required',
            'prefname.*' => 'required',
            'Prefstate.*' => 'required',
        ]);
        for ($count = 0; $count < count($request->userid); $count++) {
            $faculty_subject = DB::table('internship_prferences')->insert(
                [
                    'internship_u_id' => $request->userid[$count],
                    'preference_head_id' => $request->prefname[$count],
                    'pref_state_id' => $request->Prefstate[$count],
                    'added_by' => 2,
                ]
            );
        }
        Session::flash('success_message', 'Added sucessfully');
        return redirect()->back();
        } else {
        abort('401');
        }
    }

    public function rejectlist(Request $request)
    {
      
        $internshipadmin = DB::table('internship_division')        
        ->where('internship_division.empcode', Auth::user()->emp_code)
        ->where('internship_division.division_id',0)
        ->count();  			
        if ($internshipadmin > 0) {
        $request->validate([
            'userid' => 'required',
            'rejectreason' => 'required',
         
        ]);
    
        $response = DB::table('internship_users')
        ->where('id', $request->userid)
        ->update(
            ['rejectreason' => $request->rejectreason,'status'=>0]
        );

        $response = DB::table('internship_user_staus')
        ->where('iuser_id', $request->userid)
        ->update(
            ['division_head_empcode' => 0,'status'=>100]
        );

        $response = DB::table('internship_prferences')
        ->where('internship_u_id', $request->userid)
        ->where('div_head_empcode','!=',0)
        ->update(
            ['div_head_empcode' => 0,'status'=>100]
        );




        
        Session::flash('success_message', 'Added sucessfully');
        return redirect()->back();
        } else {
        abort('401');
        }
    }



    public function rejectedlist(Request $request)
    {

        $response = array();
        $requestedvalue = array();
        $requestedvalue = explode(",", $request->val);
        foreach ($requestedvalue as $reqvalue) {
			
            $reqmergedval = sscanf($reqvalue, '%d-%d-%d-%d');
            $userid = $reqmergedval[0];
		
            $useremailquery = DB::table('internship_users')
            ->select('email', 'fname', 'arn_no')
            ->where('id', $userid)
            ->get();
            $response = DB::table('internship_users')
            ->where('id', $userid)
            ->update(
                ['status' => 0]
            );
            if ($useremailquery->count() > 0) {
                foreach ($useremailquery as $useremailval) {
    
                    $useremail = $useremailval->email;
                    $name = $useremailval->fname;
                    $arn_no = $useremailval->arn_no;
                }
            }
    	
            $data = array(
                'name' => $name,
                'toemail' => $useremail,
                'arn_no' => $arn_no,
                'subject' => "Not Selected Application",
				'ccemail'=>"internship-nic@nic.in",
    
            );
    
            Mail::send('backend.email.internship_rejected_email', $data, function ($message) use ($data) {
                $message->to($data['toemail'])->subject($data['subject']);
				 $message->cc($data['ccemail']);
                $message->from("internship-nic@nic.in");
            });
    
          

		}
	 return json_encode($response);

}


public function pfmsaction(Request $request)
{

    $arn_no = $request->val;
    
    $response = DB::table('internship_users')
        ->where('arn_no', $arn_no)
        ->update(
            ['pfms_status' => 3]
        );


        $useremailquery = DB::table('internship_users')
        ->select('id','email', 'fname', 'arn_no', 'bank_ac_no', 'bank_name', 'ifsc_code', 'branch_name', 'bankpdf','pfms')
        ->where('arn_no', $arn_no)
        ->get();

        DB::table('internship_bankdetails_history')->insert(
            ['bank_ac_no' => $useremailquery[0]->bank_ac_no, 'bank_name' => $useremailquery[0]->bank_name, 'ifsc_code' => $useremailquery[0]->ifsc_code, 'branch_name' => $useremailquery[0]->branch_name, 'bankpdf' => $useremailquery[0]->bankpdf, 'user_id' => $useremailquery[0]->id,'pfmspdf'=>$useremailquery[0]->pfms]
        );


    return json_encode($response);

}


public function pfmsreject(Request $request)
{

    $arn_no = $request->val;
    
    $response = DB::table('internship_users')
        ->where('arn_no', $arn_no)
        ->update(
            ['pfms_status' => 2]
        );

    return json_encode($response);

}
public function projectreport()
{

    return view('backend.internship.projectreportdetails');

}

public function projectreportdata(Request $request)
{

   // select concat(division,' / ',name) from internship_division where empcode=internship_user_staus.division_head_empcode limit 1
   //DB::select('select concat(division,' / ',name) from internship_division where empcode=internship_user_staus.division_head_empcode limit 1'))

  
//DB::enableQueryLog();
    // $approval = DB::table('internship_users')
    // ->select('internship_users.id','fname','arn_no','institute_name','institute_adress','pref_name','internship_user_staus.division_head_empcode',DB::raw('select concat(division,' / ',name) as name  from internship_division where empcode=internship_user_staus.division_head_empcode limit 1'))
    // ->join('internship_prferences', 'internship_prferences.internship_u_id', '=', 'internship_users.id')
    // ->join('internship_pref_details' ,'internship_prferences.preference_head_id', '=', 'internship_pref_details.pref_id')
    // ->join('internship_user_staus' ,'internship_users.id', '=', 'internship_user_staus.iuser_id')
    //     ->where('pfms_status', '=', 3)
    //     ->where('internship_prferences.status', '=', 1)
    //     ->get();

 

        $approval = DB::select("select `internship_users`.`id`, `fname`, `arn_no`, `institute_name`, `institute_adress`, `pref_name`,internship_user_staus.division_head_empcode,internship_user_staus.pref_state_id,internship_user_staus.pref_id,internship_user_staus.project_title,(select concat(division,' / ',name) from internship_division where empcode=internship_user_staus.division_head_empcode limit 1)as divname from `internship_users`
        inner join `internship_prferences` on `internship_prferences`.`internship_u_id` = `internship_users`.`id` 
        inner join `internship_pref_details` on `internship_prferences`.`preference_head_id` = `internship_pref_details`.`pref_id`
        inner join internship_user_staus on internship_user_staus.iuser_id=internship_users.id
        where `pfms_status` = 3 and `internship_prferences`.`status` = 1 order by fname;");
           
//dd(DB::getQueryLog());
    $pfmsarray = array();
    $cnt = 0;
    foreach ($approval as $key => $value) {
        $pfmsArr = array();

        $pfmsArr['fname'] = $value->fname;
        $pfmsArr['id'] = $value->id;
        $pfmsArr['arn_no'] = $value->arn_no;
        $pfmsArr['institute_adress'] = $value->institute_adress;
        $pfmsArr['institute_name'] = $value->institute_name.' '.$value->institute_adress;
        $pfmsArr['pref_name'] = $value->pref_name;
        $pfmsArr['divname'] = $value->divname;
        $pfmsArr['project_title'] = $value->project_title;
       

        $pfmsarray[$cnt] = (object) $pfmsArr;
        $cnt++;
    }
    $pfmsreport = collect($pfmsarray);

    $has_view = true;
    $has_edit = true;
    $has_delete = true;
    $has_publish = true;
    $has_unpublish = true;

    return DataTables::of($pfmsreport)
        ->addIndexColumn()

        ->addColumn('projectreport', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
            $pathUrl = url('/user/viewprojectreport?id=' . base64_encode($q->id));

          
                $view = " <a href='" . $pathUrl . "' target='blank'>

            <button type='button' class='btn btn-primary' data-toggle='modal' >View</button> </a><br/>";

          

            return $view;

        })
        ->rawColumns(['projectreport'])
        ->make();
}

public function viewprojectreport(Request $request)
{
    $id = base64_decode($request->id);

   

    if (isset($request->id)) {

        if (isset(auth()->user()->id)) {
            $pathToFile = storage_path('internship/projectreport/dii22_s_' . $id.'.pdf');

            return response()->file($pathToFile);
        } else {
            abort('401');
        }

    } else {
        abort('404');
    }

}


public function diiprojectreport()
{
   // DB::enableQueryLog();
    $diidata = DB::table('internship_report_tab')
    ->select('year','session')
    ->groupby('year')
    ->groupby('session')
    ->get();
 //   dd(DB::getQueryLog())   ;

    return view('backend.internship.projectreport',compact('diidata'));

}







}
