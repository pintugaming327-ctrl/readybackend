@inject('request', 'Illuminate\Http\Request')
<!DOCTYPE>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title>NIC Home</title>

<!---->
<link rel="stylesheet" href="{{asset('newdashboard/css/bootstrap.min.css')}}">
<link rel="stylesheet" href="{{asset('newdashboard/css/font-awesome.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('newdashboard/css/daterangepicker.css')}}" />
<link href="{{asset('newdashboard/css/datepicker.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('newdashboard/carousel/owl.carousel.css')}}" rel="stylesheet">
<link href="{{asset('newdashboard/carousel/owl.theme.css')}}" rel="stylesheet">
<link rel="stylesheet" href="{{asset('newdashboard/css/style.css')}}">
<link rel="stylesheet" href="{{asset('assets/dashboard/js/datatable/dataTables.bootstrap4.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/dashboard/js/datatable/buttons.bootstrap4.min.css')}}">
<style>
td.details-control {
    background: url('https://datatables.net/examples/resources/details_open.png') no-repeat center center;
    cursor: pointer;
}
tr.shown td.details-control {
    background: url('https://datatables.net/examples/resources/details_close.png') no-repeat center center;
}	
</style>
</head>
	<?php
    $id = Auth::user()->id;

     $department_id = 0;
     $department = array();
     $logo = '';
	 if($id==1){
	 $logo = "nic1.png";
	 }
    $studentdetail = DB::table('user_details')->where('user_id', $id)->first();
    if (!empty($studentdetail)) {
        $department_id = $studentdetail->department_id;
           $department = DB::table('departments')->where('id', $department_id)->first();

        $logo = $department->logo;
        $userDeptRole = $studentdetail->organisationaldept_role;
        $deptRole = DB::table('department_role')->where('id', $userDeptRole)->first();
        $departmentRole = $deptRole->parent_id;
		
		
        ?>
       
<?php } else { ?>
<?php } ?>
<body class="introBg">
<!--header Section-->
<div class="headerFixed">
  <div class="headerBars"> 
    <!--<img src="images/loginHeader.jpg">-->
    <div class="headercontent">
		<a href="{{ route('admin.dashboard2') }}">
      <img src="{{asset('newdashboard/images/logo.png')}}" class="Dashlogo">
		</a>
		
		@if ($logged_in_user->isAdmin() || ($logged_in_user->is_admin == 1))
		<?php $attendencecount="0"; ?>
    	@else
		<?php
		$studentid = auth()->user()->id;
        $studentdetail = DB::table('user_details')->where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;
        $training_id_arr = array();  
        $feedbacks = DB::table('feedbacks')->where('department_id', $departmentid)->where('login_user_id', $studentid)->pluck('training_id');
        if ($feedbacks) {
            foreach ($feedbacks as $feedback) {
                $training_id_arr[] = $feedback;
            }
        }
		$trainingid = array();
         $stdid = array();
         $stdid =  $studentdetail->department_id;
         $feedbacks  = DB::table('feedbacks')->whereNotIn('login_user_id', [$stdid])->get();
         foreach ($feedbacks as $feedbacksdata){
             $trainingid[] =  $feedbacksdata->training_id;
         }
		
		$attendance  = DB::table('crttrainings')
                       ->join('office_order','crttrainings.id','=','office_order.training_id')
                       ->join('final_office_order_user','final_office_order_user.office_order_id','=','office_order.id')
                       ->where('crttrainings.department_id', $departmentid)
                       //->whereDate('crttrainings.start_date', '<=', Carbon::now('Asia/Calcutta'))
                       ->whereDate('crttrainings.end_date', '>=', Carbon\Carbon::now('Asia/Calcutta'))
                       ->where('crttrainings.feedback','yes')
                       ->where('final_office_order_user.user_id',$studentid)
                       ->where('final_office_order_user.action','1')
                       ->whereNotIn('crttrainings.id',$trainingid)
						->select('crttrainings.title','crttrainings.id','crttrainings.department_id')
                       ->get();
		 	$attendencecount=count($attendance);
		?>
		@endif
		
      <ul class="navbar-nav navbar-right">
		  
		<li class="dropdown" style="margin-right:25px;">
			@if ($logged_in_user->isAdmin() ) 
			<a href="{{ url('user/superadmin-dashboard') }}" class="nav-link" style="color:#fff;background:#464646;padding:5px 10px;border-radius:4px;">
              <span>
                Back to Application </span> </a>
             @else
			 <a href="{{ route('admin.mycourse.index') }}" class="nav-link" style="color:#fff;background:#464646;padding:5px 10px;border-radius:4px;">
              <span>
                Back to Application </span> </a>
			 @endif
          </li>
        <li class="dropdown dropdown-list-toggle"><a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle" aria-expanded="false"><i data-feather="mail"></i> <span class="badge headerBadge1" style="color:#fff;background-color:red;"> {{$attendencecount}} </span> </a>
          <div class="dropdown-menu dropdown-menu-right pullDown notificationdrop">
              @if ($logged_in_user->isAdmin() || ($logged_in_user->is_admin == 1 ))
			  @else
				  @if($attendencecount=="0")
				  <p style="padding-left: 20px;">  0 Notification </p> 
				  @else
					  @foreach($attendance as $feedback)

					   <a href="" style="padding-left: 20px;"> {{$feedback->title}}  </a> 
					  <a href="{{url('user/notificationFeedback/'.$feedback->id) }}" class="dropdown-item has-icon">  Please submit your valuable feedback!! </a> 
					  @endforeach
				  @endif
			  @endif
			</div>
        </li>    
        <li class="dropdown"><a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user" aria-expanded="false"> <img src="{{ $logged_in_user->picture }}" class="user-img-radious-style" alt="{{ $logged_in_user->email }}"> <span class="d-sm-none d-lg-inline-block"></span></a>
          <div class="dropdown-menu dropdown-menu-right pullDown">
            <div class="dropdown-title">Hello {{ $logged_in_user->full_name }}</div>          
            <a href="{{route('admin.messages')}}" class="dropdown-item has-icon"> <i class="fa fa-envelope"></i> @lang('navs.general.messages') <span class="badge unreadMessageCounter d-none badge-success">5</span> </a> 
			  <a href="{{ route('admin.account') }}" class="dropdown-item has-icon"> <i class="fa fa-cog"></i> @lang('navs.general.profile') </a>
        <!--     <div class="dropdown-divider"></div> -->
            <a href="{{ route('frontend.auth.logout') }}" class="dropdown-item has-icon text-danger"> <i class="fa fa-sign-out-alt"></i> @lang('navs.general.logout') </a> </div>
        </li>
      </ul>
    </div>
  </div>
  <a class="headerToggle" title="Menu" href="javascript:void(0)"><i class="fa fa-bars"></i></a> </div>
<!--./header Section-->
<div class="">
  <div class="col-xs-12 ">
    <nav>
      <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist"> <a class="nav-item nav-link" style="margin:0 !important;" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true"><img src="{{asset('newdashboard/images/icon_india_figure.png')}}" style="    display: block; margin: auto;"> PAN India</a> <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="false"><img src="{{asset('newdashboard/images/icon_state.png')}}" style="display: block; margin: auto;"> State and District</a> <a class="nav-item nav-link" style="margin:0 !important;" id="nav-contact-tab" data-toggle="tab" href="#nav-contact" role="tab" aria-controls="nav-contact" aria-selected="false"><img src="{{asset('newdashboard/images/icon_scheme.png')}}" style="display: block; margin: auto;" > Functional Role
</a> </div>
    </nav>
    <div class="tab-content py-3 px-3 px-sm-0" id="nav-tabContent">
      <div class="tab-pane fade" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <button id="ftrbtn1" class="Fltrbtn" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
            <form method="get" action="search-dashboard" >  
			<!--Filter by-->
              <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdiv1">
                <div class="row"> 
                  <!--01--> 
                  <!--    <div class="col-xs-12 col-md-1 filtBg"><i class="fa fa-filter"></i> Filter by:</div> --> 
                  <!--./01--> 
					
					<!--/01-->
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select State">
						<select class="form-control state_id" name="state_id" >
							<option value="">Please Select</option>
							@foreach($nicstates as $states)
							@if($states->id==$stateid)
							<option value="{{$states->id}}" selected>{{$states->state}}</option>
							@else
							<option value="{{$states->id}}">{{$states->state}}</option>
							@endif
							@endforeach
						</select>
                     
                    </div>
                  </div>
                  <!--/01--> 
					<div class="col vMiddle">
                  <select class="form-control functionalrole_id" name="functionalrole_id">
                    <option value="">Select Functional Role</option>
                   		@foreach($nicfunctionalrole as $role)
					  		@if($role->id==$functionalroleid)
							<option value="{{$role->id}}" selected>{{$role->role_name}}</option>
							@else
							<option value="{{$role->id}}">{{$role->role_name}}</option>
							@endif
						@endforeach
                  </select>
                </div>
                  <!--/01-->
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Division">
						 <select class="form-control division_id" name="division_id">
							 <option value="">Select Division</option>
						@foreach($nicdivision as $division)
					  		@if($division->id==$divisionid)
							<option value="{{$division->id}}" selected>{{$division->department_name}}</option>
							@else
							<option value="{{$division->id}}">{{$division->department_name}}</option>
							@endif
						@endforeach
						</select>
                    </div>
                  </div>
                  <!--/01--> 
                  
                  <!--/01-->
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Designation">
						<select class="form-control designation_ids" name="designation_id" >
							 <option value="">Select Designation</option>
						@foreach($nicdesignation as $designation)
					  		@if($designation->id==$designationid)
							<option value="{{$designation->id}}" selected>{{$designation->designation}} </option>
							@else
							<option value="{{$designation->id}}">{{$designation->designation}}</option>
							@endif
						@endforeach
						</select>
                      
                    </div>
                  </div>
                  <!--/01--> 
                  <!--/01-->
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select User">
						<select class="form-control user_id" name="user_id">
							 <option value="">Select User</option>
						@foreach($nicuser as $user)
					  		@if($user->id==$userid)
							<option value="{{$user->id}}" selected>{{$user->emp_code}} || {{$user->first_name}} {{$user->last_name}}</option>
							@else
							<option value="{{$user->id}}">{{$user->emp_code}} || {{$user->first_name}} {{$user->last_name}}</option>
							@endif
						@endforeach
						</select>
                      
                    </div>
                  </div>
                  <!--/01--> 
                  <!--/01--> 
                  <!--  <div class="col vMiddle">
            <div class="form-group">
              <div class="input-group toText customtooltip" title="Start Date">
                <div class="input-group">
                   <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    <i class="fa fa-calendar-alt"> </i> 
                  <input class="form-control date datepicker" placeholder="Start Date" type="text">
               <!--  </div> 
              </div>
            </div>
          </div> -->
                  
                  <div class="col vMiddle">
                    <input type="text" class="form-control" name="daterange" value="" style="padding-left: 5px;">
                  </div>
                  <!--/01--> 
                  <!--/01-->
                  <div class="box-Ar vMiddle">
                    <button type="submit" class="btn  btn-success">Go</button>
                    <!-- 
            &nbsp; <a href="#" class="btn btn-info" >Reset</a> --> </div>
                  <!--/01--> 
                  
                </div>
              </div>
              <!--./Filter--> 
				</form>
            </div>
            <div id="slider-1"> 
              
              <!--0-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-0">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/05.png')}}" /></div>
                    <h4 class="counter">Live </h4>
                    <h2 class="count"> <?php echo $val=$niclivetraining + $nicliveexecutive + $nicliveseminar + $nicloginuser; ?></h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="cartTrainingsInfochart1" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
							   
								<td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_live_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Live CRT Trainings</a></td>
                              <td class="text-right"><span>{{$niclivetraining}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);" class="dg_dashboard_activeuser" data-url="{{route('admin.dashboard_live_user.get_data')}}"> <i class="fa fa-check" aria-hidden="true"></i> Live Users</a></td>
                              <td class="text-right"><span>{{$nicloginuser}}</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Live Webinars</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_live_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Live Executive Briefings</a></td>
                              <td class="text-right"><span>{{$nicliveexecutive}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_live_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Live Seminars</a></td>
                              <td class="text-right"><span>{{$nicliveseminar}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                        
                      </div>
                      <!--./back--> 
                      
                    </div>
                  </div>
                  
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                  <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
                
              </div>
              <!--./0--> 
              
              <!--01-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-1">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/05.png')}}" /></div>
                    <h4 class="counter">CRT Trainings </h4>
                    <h2 class="count"> {{$crttrainingcount}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="cartTrainingsInfochart" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed Trainings</a></td>
                              <td class="text-right"><span>{{$niccompletedtraining}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_upcoming_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming Trainings</a></td>
                              <td class="text-right"><span>{{$nicupcomingtraining}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                        
                      </div>
                      <!--./back--> 
                      
                    </div>
                  </div>
                  
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                 <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
                
              </div>
              <!--./01--> 
              
              <!--02-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-2">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/01.png')}}" /></div>
                    <h4 class="counter">E-learning courses</h4>
                    <h2 class="count">{{$coursescount}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="E-LearningCoursesInfoChart" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);" class="dg_dashboard_course" data-url="{{route('admin.dashboard_dashboard_courses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Courses</a></td>
                              <td class="text-right"><span>{{$coursescount}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);" class="dg_dashboard_activeuser" data-url="{{route('admin.dashboard_dashboard_totaluser.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Users</a></td>
                              <td class="text-right"><span>{{$nicetotaluser}}</span></td>
                            </tr>
                            <tr>
                              <td> <a href="javascript:void(0);" class="dg_dashboard_activeuser" data-url="{{route('admin.dashboard_dashboard_activeuser.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Active Users</a></td>
                              <td class="text-right"><span>{{$niceactiveuser}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);" class="dg_dashboard_topcourse" data-url="{{route('admin.dashboard_dashboard_topcourses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Most Popular 10 Courses</a></td>
                              <td class="text-right"><span>{{$nictopcoursecompleted}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                        
                      </div>
                      <!--./back--> 
                      
                    </div>
                  </div>
                  
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
                
              </div>
              <!--./02--> 
              
              <!--03-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-3">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/02.png')}}" /></div>
                    <h4 class="counter">Webinars</h4>
                    <h2 class="count">0</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="webinarsInfoChart" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Completed Webinars</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Upcoming Webinars</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                        
                      </div>
                      <!--./back--> 
                      
                    </div>
                  </div>
                  
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
                
              </div>
              <!--./03--> 
              
              <!--04-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-4">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/03.png')}}" /></div>
                    <h4 class="counter">Executive Briefings</h4>
                    <h2 class="count">{{$executivebrifing}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="executiveBriefingsInfoChart" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed Executive Briefings</a></td>
                              <td class="text-right"><span>{{$niccompletedexecutive}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_upcoming_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming Executive Briefings</a></td>
                              <td class="text-right"><span>{{$nicupcomingexecutive}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                        
                      </div>
                      <!--./back--> 
                      
                    </div>
                  </div>
                  
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
                
              </div>
              <!--./04--> 
              
              <!--05-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-5">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/04.png')}}" /></div>
                    <h4 class="counter">Seminars</h4>
                    <h2 class="count">{{$seminarcount}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="seminarsInfoChart" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed Seminars</a></td>
                              <td class="text-right"><span>{{$niccompletedseminar}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_upcoming_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming Seminars</a></td>
                              <td class="text-right"><span>{{$nicupcomingseminar}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                        
                      </div>
                      <!--./back--> 
                      
                    </div>
                  </div>
                  
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
                
              </div>
              <!--./05--> 
            </div>
          </div>
          <div class="row">
            <div class="card-body" style="background: #fff;margin-bottom:50px;">
              <h4>Designation Wise Training Completion Statistics</h4>
              <div id="AllindiafigureBarChart" style="height: 850px;"></div>
            </div>
          </div>
        </div>
      </div>
      <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
        <div class="container">
          <div class="col-md-12">
            <button class="Fltrbtn" title="Filter" id="ftrbtn2" style="margin-top: 17px;"><i class="fa fa-filter"></i></button>
			  <form method="get" action="filter-dashboard" > 
            <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdiv2">
              <div class="row">
				  <!--/01-->
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select State">
						<select class="form-control sstate_id" name="sstate_id">
							<option value="">Please Select</option>
							@foreach($nicstates as $states)
							@if($states->id==$sstateid)
							<option value="{{$states->id}}" selected>{{$states->state}}</option>
							@else
							<option value="{{$states->id}}">{{$states->state}}</option>
							@endif
							@endforeach
						</select>
                     
                    </div>
                  </div>
                  <!--/01--> 
					<div class="col vMiddle">
                  <select class="form-control sfunctionalrole_id"  name="sfunctionalrole_id">
                    <option value="">Select Functional Role</option>
                   		@foreach($nicfunctionalrole as $role)
					  		@if($role->id==$sfunctionalroleid)
							<option value="{{$role->id}}" selected>{{$role->role_name}}</option>
							@else
							<option value="{{$role->id}}">{{$role->role_name}}</option>
							@endif
						@endforeach
                  </select>
                </div>
                  <!--/01-->
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Division">
                      <select class="form-control sdivision_id" name="sdivision_id">
							 <option value="">Select Division</option>
						@foreach($nicdivision as $division)
					  		@if($division->id==$sdivisionid)
							<option value="{{$division->id}}" selected>{{$division->department_name}}</option>
							@else
							<option value="{{$division->id}}">{{$division->department_name}}</option>
							@endif
						@endforeach
						</select>
                    </div>
                  </div>
                  <!--/01--> 
                  
                  <!--/01-->
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Designation">
                     <select class="form-control sdesignation_ids" name="sdesignation_id" >
							 <option value="">Select Designation</option>
						@foreach($nicdesignation as $designation)
					  		@if($designation->id==$sdesignationid)
							<option value="{{$designation->id}}" selected>{{$designation->designation}} </option>
							@else
							<option value="{{$designation->id}}">{{$designation->designation}}</option>
							@endif
						@endforeach
						</select>
                    </div>
                  </div>
                  <!--/01--> 
                  <!--/01-->
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select User">
                      <select class="form-control" name="suser_id">
							 <option value="">Select User</option>
						@foreach($nicuser as $user)
					  		@if($user->id==$suserid)
							<option value="{{$user->id}}" selected>{{$user->emp_code}} || {{$user->first_name}} {{$user->last_name}}</option>
							@else
							<option value="{{$user->id}}">{{$user->emp_code}} || {{$user->first_name}} {{$user->last_name}}</option>
							@endif
						@endforeach
						</select>
                    </div>
                  </div>
                
                <div class="col vMiddle">
                    <input type="text" class="form-control" name="sdaterange" value="" style="padding-left: 5px;">
                  </div>
                
                <div class="box-Ar vMiddle">
					<button type="submit" class="btn  btn-success">Go</button>
                  <!--<button type="button" id="submitBtn" class="btn  btn-success" style="margin: 0 10px;">Go</button>
                    <a href="#" class="btn btn-info" >Reset</a>  --> 
                </div>
                
                <!-- <input type="date" name="dateofbirth" id="dateofbirth"> --> 
                <!--    <div class="box-Ar vMiddle">
                           <label for="sel1"><strong>End Date:</strong></label>
                        </div>       
                           <input type="text" name="daterange" value="01/01/2018 - 01/15/2018" style="width: 240px;"> --> 
              </div>
				
            </div>
			  </form>
          </div>
          <div class="row">
            <div id="slider-2"> 
              <!--0-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-0">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/05.png')}}" /></div>
                    <h4 class="counter">Live </h4>
                    <h2 class="count"> <?php echo $val=$niclivecrttrainingbystate + $nicliveexcutivetrainingbystate + $nicliveseminartrainingbystate + $nicloginuserstate; ?></h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="cartTrainingsInfochart11" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_live_training_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Live CRT Trainings</a></td>
                              <td class="text-right"><span>{{$niclivecrttrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);" class="sdg_dashboard_activeuser" data-url="{{route('admin.dashboard_live_user_state.get_data')}}"> <i class="fa fa-check" aria-hidden="true"></i> Live Users</a></td>
                              <td class="text-right"><span>{{$nicloginuserstate}}</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Live Webinars</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_live_briefing_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Live Executive Briefings</a></td>
                              <td class="text-right"><span>{{$nicliveexcutivetrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_live_seminar_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Live Seminars</a></td>
                              <td class="text-right"><span>{{$nicliveseminartrainingbystate}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                        
                      </div>
                      <!--./back--> 
                      
                    </div>
                  </div>
                  
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
                
              </div>
              <!--./0--> 
              <!--01-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-1">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/05.png')}}" /></div>
                    <h4> CRT Trainings </h4>
                    <h2 class="count">{{$nictrainingbystate}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="cartTrainingsInfochart-01" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_training_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed Trainings</a></td>
                              <td class="text-right"><span>{{$niccompletedtrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_upcoming_training_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming Trainings</a></td>
                              <td class="text-right"><span>{{$nicupcomingtrainingbystate}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                      </div>
                      <!--./back--> 
                    </div>
                  </div>
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
              </div>
              <!--./01--> 
              <!--02-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-2">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/01.png')}}" /></div>
                    <h4>E-learning courses</h4>
                    <h2 class="count">{{$coursescount}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="E-LearningCoursesInfoChart-01" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);" class="dg_dashboard_course" data-url="{{route('admin.dashboard_dashboard_courses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Courses</a></td>
                              <td class="text-right"><span>{{$coursescount}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);" class="sdg_dashboard_activeuser" data-url="{{route('admin.dashboard_dashboard_totaluser_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Users</a></td>
                              <td class="text-right"><span>{{$nicetotaluserstate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);" class="sdg_dashboard_activeuser" data-url="{{route('admin.dashboard_dashboard_activeuser_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Active Users</a></td>
                              <td class="text-right"><span>{{$niceactiveuserstate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);" class="dg_dashboard_topcourse" data-url="{{route('admin.dashboard_dashboard_topcourses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Most Popular 10 Courses</a></td>
                              <td class="text-right"><span>{{$nictopcoursecompleted}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                      </div>
                      <!--./back--> 
                    </div>
                  </div>
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
              </div>
              <!--./02--> 
              <!--03-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-3">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/02.png')}}" /></div>
                    <h4>Webinars </h4>
                    <h2 class="count">0</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="webinarsInfoChart-01" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Completed Webinars</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Upcoming Webinars</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                      </div>
                      <!--./back--> 
                    </div>
                  </div>
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
              </div>
              <!--./03--> 
              <!--04-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-4">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/03.png')}}" /></div>
                    <h4>Executive Briefings</h4>
                    <h2 class="count">{{$nicexecutivebystate}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="executiveBriefingsInfoChart-01" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_briefing_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed Executive Briefings</a></td>
                              <td class="text-right"><span>{{$niccompletedexecutivebystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_upcoming_briefing_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming Executive Briefings</a></td>
                              <td class="text-right"><span>{{$nicupcomingexecutivebystate}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                      </div>
                      <!--./back--> 
                    </div>
                  </div>
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
              </div>
              <!--./04--> 
              <!--05-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-5">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/04.png')}}" /></div>
                    <h4> Seminars </h4>
                    <h2 class="count">{{$nicseminarbystate}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="seminarsInfoChart-01" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_seminar_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed Seminars</a></td>
                              <td class="text-right"><span>{{$niccompletedseminarbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_upcoming_seminar_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming Seminars</a></td>
                              <td class="text-right"><span>{{$nicupcomingseminarbystate}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                      </div>
                      <!--./back--> 
                    </div>
                  </div>
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
              </div>
              <!--./05--> 
            </div>
          </div>
          <div class="row">
            <div class="card-body" style="background: #fff">
              <h4>Designation Wise Training Completion Statistics</h4>
              <div id="AllindiafigureBarChart2" style="height: 850px;"></div>
            </div>
          </div>
        </div>
      </div>
      <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
        <div class="container">
          <div class="col-md-12">
            <button id="ftrbtn3" class="Fltrbtn" title="Filter"><i class="fa fa-filter"></i></button>
			  <form method="get" action="role-dashboard">
            <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdiv3">
              <div class="row">
                <div class="box-Ar vMiddle" style="padding: 0">
                  <label for="sel1" style="margin-bottom: 0"><strong>Functional Role</strong></label>
                </div>
                <div class="col-md-3 vMiddle">
                  <select class="form-control" name="ffunctionalrole_id">
                    <option value="">Select Functional Role</option>
                   	  @foreach($nicfunctionalrole as $role)
					  		@if($role->id==$ffunctionalroleid)
							<option value="{{$role->id}}" selected>{{$role->role_name}}</option>
							@else
							<option value="{{$role->id}}">{{$role->role_name}}</option>
							@endif
						@endforeach
                  </select>
                </div>
                <?php $stdate = date("m/d/Y", strtotime($fstartdate)) ?>
					 <?php $eddate = date("m/d/Y", strtotime($fenddate)) ?>
                <label for="sel1" class="vMiddle" style="margin-bottom: 0"><strong>Date:</strong></label>
                <div class="col-md-3 vMiddle" style="padding-right: 0">
                  <input type="text" class="form-control" name="fdaterange" value="{{ $stdate}} - {{ $eddate}}" style="width: 100%;padding-left: 5px;">
                </div>
                <div class="box-Ar vMiddle">
					<button type="submit" class="btn  btn-success">Go</button>
                  <!-- <button type="button" id="submitBtn" class="btn  btn-success" style="margin: 0 10px;">Go</button>
                   <a href="#" class="btn btn-info" >Reset</a> --> 
                </div>
              </div>
            </div>
			 </form>
          </div>
			  
          <div class="row">
            <div id="slider-3"> 
              <!--0-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-0">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/05.png')}}" /></div>
                    <h4 class="counter">Live </h4>
                    <h2 class="count"> <?php echo $live = $niclivetrainingrole + $nicloginuserrole + $nicliveexecutiverole + $nicliveseminarrole; ?></h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="cartTrainingsInfochart12" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_live_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Live CRT Trainings</a></td>
                              <td class="text-right"><span>{{$niclivetrainingrole}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);" class="rdg_dashboard_activeuser" data-url="{{route('admin.role_dashboard_live_user.get_data')}}"> <i class="fa fa-check" aria-hidden="true"></i> Live Users</a></td>
                              <td class="text-right"><span>{{$nicloginuserrole}}</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Live Webinars</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_live_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Live Executive Briefings</a></td>
                              <td class="text-right"><span>{{$nicliveexecutiverole}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_live_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Live Seminars</a></td>
                              <td class="text-right"><span>{{$nicliveseminarrole}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                        
                      </div>
                      <!--./back--> 
                      
                    </div>
                  </div>
                  
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
                
              </div>
              <!--./0--> 
              <!--01-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-1">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/05.png')}}" /></div>
                    <h4> CRT Trainings </h4>
                    <h2 class="count">{{$crttrainingcountrole}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="cartTrainingsInfochart-02" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_completed_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed Trainings</a></td>
                              <td class="text-right"><span>{{$niccompletedtrainingrole}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_upcoming_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming Trainings</a></td>
                              <td class="text-right"><span>{{$nicupcomingtrainingrole}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                      </div>
                      <!--./back--> 
                    </div>
                  </div>
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
              </div>
              <!--./01--> 
              <!--02-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-2">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/01.png')}}" /></div>
                    <h4>E-learning courses</h4>
                    <h2 class="count">{{$coursescountrole}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="E-LearningCoursesInfoChart-02" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);" class="dg_dashboard_course" data-url="{{route('admin.dashboard_dashboard_courses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Courses</a></td>
                              <td class="text-right"><span>{{$coursescountrole}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);" class="rdg_dashboard_activeuser" data-url="{{route('admin.role_dashboard_dashboard_totaluser.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Users</a></td>
                              <td class="text-right"><span>{{$nicetotaluserrole}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);" class="rdg_dashboard_activeuser" data-url="{{route('admin.role_dashboard_dashboard_activeuser.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Active Users</a></td>
                              <td class="text-right"><span>{{$niceactiveuserrole}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);" class="dg_dashboard_topcourse" data-url="{{route('admin.dashboard_dashboard_topcourses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Most Popular 10 Courses</a></td>
                              <td class="text-right"><span>{{$nictopcoursecompletedrole}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                      </div>
                      <!--./back--> 
                    </div>
                  </div>
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
              </div>
              <!--./02--> 
              <!--03-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-3">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/02.png')}}" /></div>
                    <h4>Webinars </h4>
                    <h2 class="count">0</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="webinarsInfoChart-02" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Completed Webinars</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Upcoming Webinars</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                      </div>
                      <!--./back--> 
                    </div>
                  </div>
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
              </div>
              <!--./03--> 
              <!--04-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-4">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/03.png')}}" /></div>
                    <h4>Executive Briefings</h4>
                    <h2 class="count">{{$executivebrifingrole}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="executiveBriefingsInfoChart-02" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_completed_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed Executive Briefings</a></td>
                              <td class="text-right"><span>{{$niccompletedexecutiverole}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_upcoming_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming Executive Briefings</a></td>
                              <td class="text-right"><span>{{$nicupcomingexecutiverole}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                      </div>
                      <!--./back--> 
                    </div>
                  </div>
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
              </div>
              <!--./04--> 
              <!--05-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-5">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/04.png')}}" /></div>
                    <h4> Seminars </h4>
                    <h2 class="count">{{$seminarcountrole}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front">
                        <div id="seminarsInfoChart-02" class="chartArea"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_completed_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed Seminars</a></td>
                              <td class="text-right"><span>{{$niccompletedseminarrole}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_upcoming_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming Seminars</a></td>
                              <td class="text-right"><span>{{$nicupcomingseminarrole}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                      </div>
                      <!--./back--> 
                    </div>
                  </div>
                  <!--./flip-->
                  <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div>
                </div>
                <!--./chart--> 
              </div>
              <!--./05--> 
            </div>
          </div>
          <div class="row">
            <div class="card-body" style="background: #fff">
              <h4>Functional Role Wise Training Completion Statistics</h4>
              <div id="AllindiafigureBarChart3" style="height: 850px;"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Live Training Modal Popup -->
<div class="modal CustomModal livetrainingModal1">
    <div class="modal-dialog modal-lg">
      	<div class="modal-content">
        	<div class="modal-header">
          		<h4 class="modal-title" id="modaltitle1"></h4>         
          		<button type="button" class="close" data-dismiss="modal">&times;</button>
        	</div>       
        	<div class="modal-body">
				<div class="col-md-12">
					<div id="accordion" class="myaccordion">
					@foreach($tracks as $track)
					<div class="card">
						<div class="card-header" id="headingOne<?php echo $track->id;?>">
						  <h2 class="mb-0 collapseclick" data-url2="<?php echo $track->id;?>">
							<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="collapseOne<?php echo $track->id;?>">{{$track->name}}
							  <span class="fa-stack fa-2x">
								<i class="fa fa-circle fa-stack-2x"></i>
								<i class="fa fa-plus fa-stack-1x fa-inverse"></i>
							  </span>
							</button>
						  </h2>
						</div>
						 <div id="collapseOne<?php echo $track->id;?>" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
						  <div class="card-body">
						   <div class="col md-12">
								 <table  class="table table-hover table-bordered table-striped liveexample" style="width:100%">
									<thead>
										<tr>
											  <th data_id=""></th>
											  <th>@lang('labels.livetraining.fields.sno')</th>
											  <th style="width:50%">@lang('labels.livetraining.fields.title')</th>
											  <th>Participation</th>
											  <th>Year</th>
											  <th>@lang('labels.livetraining.fields.duration')</th>
											  <th>@lang('labels.livetraining.fields.state')</th>
											  <th>@lang('labels.livetraining.fields.address')</th>
										</tr>
									</thead>
								</table>
							</div>
						  </div>
						</div>
					  </div>
					@endforeach
				</div>
				
			</div>
			</div>        
      </div>
    </div>
  </div> 
	
<!-- Live Training Modal Popup -->
<div class="modal CustomModal slivetrainingModal1">
    <div class="modal-dialog modal-lg">
      	<div class="modal-content">
        	<div class="modal-header">
          		<h4 class="modal-title" id="smodaltitle1"></h4>         
          		<button type="button" class="close" data-dismiss="modal">&times;</button>
        	</div>       
        	<div class="modal-body">
				<div class="col-md-12">
					<div id="accordion1" class="myaccordion">
					@foreach($tracks as $track)
					<div class="card">
						<div class="card-header" id="headingOne<?php echo $track->id;?>">
						  <h2 class="mb-0 collapseclick" data-url2="<?php echo $track->id;?>">
							<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="collapseOne<?php echo $track->id;?>">{{$track->name}}
							  <span class="fa-stack fa-2x">
								<i class="fa fa-circle fa-stack-2x"></i>
								<i class="fa fa-plus fa-stack-1x fa-inverse"></i>
							  </span>
							</button>
						  </h2>
						</div>
						 <div id="collapseOne<?php echo $track->id;?>" class="collapse" aria-labelledby="headingOne" data-parent="#accordion1">
						  <div class="card-body">
						   <div class="col md-12">
								 <table  class="table table-hover table-bordered table-striped sliveexample" style="width:100%">
									<thead>
										<tr>
											  <th data_id=""></th>
											  <th>@lang('labels.livetraining.fields.sno')</th>
											  <th style="width:50%">@lang('labels.livetraining.fields.title')</th>
											  <th>Participation</th>
											  <th>Year</th>
											  <th>@lang('labels.livetraining.fields.duration')</th>
											  <th>@lang('labels.livetraining.fields.state')</th>
											  <th>@lang('labels.livetraining.fields.address')</th>
										</tr>
									</thead>
								</table>
							</div>
						  </div>
						</div>
					  </div>
					@endforeach
				</div>
				
			</div>
			</div>        
      </div>
    </div>
  </div> 
	
<!-- Live Training Modal Popup -->
<div class="modal CustomModal rlivetrainingModal1">
    <div class="modal-dialog modal-lg">
      	<div class="modal-content">
        	<div class="modal-header">
          		<h4 class="modal-title" id="rmodaltitle1"></h4>         
          		<button type="button" class="close" data-dismiss="modal">&times;</button>
        	</div>       
        	<div class="modal-body">
				<div class="col-md-12">
					<div id="accordion2" class="myaccordion">
					@foreach($tracks as $track)
					<div class="card">
						<div class="card-header" id="headingOne<?php echo $track->id;?>">
						  <h2 class="mb-0 rcollapseclick" data-url2="<?php echo $track->id;?>">
							<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="collapseOne<?php echo $track->id;?>">{{$track->name}}
							  <span class="fa-stack fa-2x">
								<i class="fa fa-circle fa-stack-2x"></i>
								<i class="fa fa-plus fa-stack-1x fa-inverse"></i>
							  </span>
							</button>
						  </h2>
						</div>
						 <div id="collapseOne<?php echo $track->id;?>" class="collapse" aria-labelledby="headingOne" data-parent="#accordion2">
						  <div class="card-body">
						   <div class="col md-12">
								 <table  class="table table-hover table-bordered table-striped rliveexample" style="width:100%">
									<thead>
										<tr>
											  <th data_id=""></th>
											  <th>@lang('labels.livetraining.fields.sno')</th>
											  <th style="width:50%">@lang('labels.livetraining.fields.title')</th>
											  <th>Participation</th>
											  <th>Year</th>
											  <th>@lang('labels.livetraining.fields.duration')</th>
											  <th>@lang('labels.livetraining.fields.state')</th>
											  <th>@lang('labels.livetraining.fields.address')</th>
										</tr>
									</thead>
								</table>
							</div>
						  </div>
						</div>
					  </div>
					@endforeach
				</div>
				
			</div>
			</div>        
      </div>
    </div>
  </div> 
	
<!-- Total Courses Modal Popup -->
<div class="modal CustomModal totalcourse">
    <div class="modal-dialog modal-lg">
      	<div class="modal-content">
        	<div class="modal-header">
          		<h4 class="modal-title" id="coursetitle1"></h4>         
          		<button type="button" class="close" data-dismiss="modal">&times;</button>
        	</div>       
        	<div class="modal-body">
				<div class="col-md-12">
					<div id="courseaccordion" class="myaccordion">
					@foreach($tracks as $track)
					<div class="card">
						<div class="card-header" id="headingOne<?php echo $track->id;?>">
						  <h2 class="mb-0 collapseclick" data-url2="<?php echo $track->id;?>">
							<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="collapseOne<?php echo $track->id;?>">{{$track->name}}
							  <span class="fa-stack fa-2x">
								<i class="fa fa-circle fa-stack-2x"></i>
								<i class="fa fa-plus fa-stack-1x fa-inverse"></i>
							  </span>
							</button>
						  </h2>
						</div>
						 <div id="collapseOne<?php echo $track->id;?>" class="collapse" aria-labelledby="headingOne" data-parent="#courseaccordion">
						  <div class="card-body">
						   <div class="col md-12">
								 <table  class="table table-hover table-bordered table-striped courseexample" style="width:100%">
									<thead>
										<tr>
											  <th></th>
											  <th>@lang('labels.dashcourse.fields.sno')</th>
											  <th style="width:50%">@lang('labels.dashcourse.fields.category_name')</th>
											  <th>@lang('labels.dashcourse.fields.total_courses')</th>
											  <th>@lang('labels.dashcourse.fields.participands')</th>
										</tr>
									</thead>
								</table>
							</div>
						  </div>
						</div>
					  </div>
					@endforeach
				</div>
				
			</div>
			</div>        
      </div>
    </div>
  </div> 
	
	<!-- Total Courses Modal Popup -->
<div class="modal CustomModal rtotalcourse">
    <div class="modal-dialog modal-lg">
      	<div class="modal-content">
        	<div class="modal-header">
          		<h4 class="modal-title" id="rcoursetitle1"></h4>         
          		<button type="button" class="close" data-dismiss="modal">&times;</button>
        	</div>       
        	<div class="modal-body">
				<div class="col-md-12">
					<div id="courseaccordion1" class="myaccordion">
					@foreach($tracks as $track)
					<div class="card">
						<div class="card-header" id="headingOne<?php echo $track->id;?>">
						  <h2 class="mb-0 collapseclick" data-url2="<?php echo $track->id;?>">
							<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="collapseOne<?php echo $track->id;?>">{{$track->name}}
							  <span class="fa-stack fa-2x">
								<i class="fa fa-circle fa-stack-2x"></i>
								<i class="fa fa-plus fa-stack-1x fa-inverse"></i>
							  </span>
							</button>
						  </h2>
						</div>
						 <div id="collapseOne<?php echo $track->id;?>" class="collapse" aria-labelledby="headingOne" data-parent="#courseaccordion1">
						  <div class="card-body">
						   <div class="col md-12">
								 <table  class="table table-hover table-bordered table-striped rcourseexample" style="width:100%">
									<thead>
										<tr>
											  <th></th>
											  <th>@lang('labels.dashcourse.fields.sno')</th>
											  <th style="width:50%">@lang('labels.dashcourse.fields.category_name')</th>
											  <th>@lang('labels.dashcourse.fields.total_courses')</th>
											  <th>@lang('labels.dashcourse.fields.participands')</th>
										</tr>
									</thead>
								</table>
							</div>
						  </div>
						</div>
					  </div>
					@endforeach
				</div>
				
			</div>
			</div>        
      </div>
    </div>
  </div> 
	
<!-- Total Courses Modal Popup for role-->
<div class="modal CustomModal rtotalcourse">
    <div class="modal-dialog modal-lg">
      	<div class="modal-content">
        	<div class="modal-header">
          		<h4 class="modal-title" id="rcoursetitle2"></h4>         
          		<button type="button" class="close" data-dismiss="modal">&times;</button>
        	</div>       
        	<div class="modal-body">
				<div class="col-md-12">
					<div id="courseaccordion2" class="myaccordion">
					@foreach($tracks as $track)
					<div class="card">
						<div class="card-header" id="headingOne<?php echo $track->id;?>">
						  <h2 class="mb-0 collapseclick" data-url2="<?php echo $track->id;?>">
							<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="collapseOne<?php echo $track->id;?>">{{$track->name}}
							  <span class="fa-stack fa-2x">
								<i class="fa fa-circle fa-stack-2x"></i>
								<i class="fa fa-plus fa-stack-1x fa-inverse"></i>
							  </span>
							</button>
						  </h2>
						</div>
						 <div id="collapseOne<?php echo $track->id;?>" class="collapse" aria-labelledby="headingOne" data-parent="#courseaccordion2">
						  <div class="card-body">
						   <div class="col md-12">
								 <table  class="table table-hover table-bordered table-striped rcourseexample" style="width:100%">
									<thead>
										<tr>
											  <th></th>
											  <th>@lang('labels.dashcourse.fields.sno')</th>
											  <th style="width:50%">@lang('labels.dashcourse.fields.category_name')</th>
											  <th>@lang('labels.dashcourse.fields.total_courses')</th>
											  <th>@lang('labels.dashcourse.fields.participands')</th>
										</tr>
									</thead>
								</table>
							</div>
						  </div>
						</div>
					  </div>
					@endforeach
				</div>
				
			</div>
			</div>        
      </div>
    </div>
  </div> 
	
<!-- Total User/Active Modal Popup -->
<div class="modal CustomModal" id="totalusers">
    <div class="modal-dialog modal-lg">
      	<div class="modal-content">
        	<div class="modal-header">
          		<h4 class="modal-title" id="usertitle1"></h4>         
          		<button type="button" class="close" data-dismiss="modal">&times;</button>
        	</div>       
        	<div class="modal-body">
				<div class="col-md-12">
					<div id="useraccordion" class="myaccordion">
					@foreach($tracks as $track)
					<div class="card">
						<div class="card-header" id="headingOne<?php echo $track->id;?>">
						  <h2 class="mb-0 collapseclick" data-url2="<?php echo $track->id;?>">
							<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="collapseOne<?php echo $track->id;?>">{{$track->name}}
							  <span class="fa-stack fa-2x">
								<i class="fa fa-circle fa-stack-2x"></i>
								<i class="fa fa-plus fa-stack-1x fa-inverse"></i>
							  </span>
							</button>
						  </h2>
						</div>
						 <div id="collapseOne<?php echo $track->id;?>" class="collapse" aria-labelledby="headingOne" data-parent="#useraccordion">
						  <div class="card-body">
						   <div class="col md-12">
								 <table  class="table table-hover table-bordered table-striped userexample" style="width:100%">
									<thead>
										<tr>
											  <th></th>
											  <th>@lang('labels.dashuser.fields.sno')</th>
											  <th style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
											  <th>@lang('labels.dashuser.fields.designation')</th>
											  <th>@lang('labels.dashuser.fields.functional_role')</th>
											  <th>@lang('labels.dashuser.fields.division')</th>
											  <th>@lang('labels.dashuser.fields.total_course')</th>
											  <th>@lang('labels.dashuser.fields.office_name')</th>
										</tr>
									</thead>
								</table>
							</div>
						  </div>
						</div>
					  </div>
					@endforeach
				</div>
				
			</div>
			</div>        
      </div>
    </div>
  </div> 

	 <!-- Total User Modal Popup -->
  <div class="modal CustomModal" id="TopCourseModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Most Popular 10 Courses </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
			<div class="col md-12">
				<div id="useraccordion1" class="myaccordion">
					@foreach($tracks as $track)
					<div class="card">
						<div class="card-header" id="headingOne<?php echo $track->id;?>">
						  <h2 class="mb-0 collapseclick" data-url2="<?php echo $track->id;?>">
							<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="collapseOne<?php echo $track->id;?>">{{$track->name}}
							  <span class="fa-stack fa-2x">
								<i class="fa fa-circle fa-stack-2x"></i>
								<i class="fa fa-plus fa-stack-1x fa-inverse"></i>
							  </span>
							</button>
						  </h2>
						</div>
						 <div id="collapseOne<?php echo $track->id;?>" class="collapse" aria-labelledby="headingOne" data-parent="#useraccordion1">
						  <div class="card-body">
						   <div class="col md-12">
								 <table  class="table table-hover table-bordered table-striped popularexample" style="width:100%">
									<thead>
										<tr>
											  <th></th>
											  <th>@lang('labels.mostengagcourse.fields.sno')</th>
											  <th style="width:50%">Course Title</th>
											  <th>No. of Users</th>
										</tr>
									</thead>
								</table>
							</div>
						  </div>
						</div>
					  </div>
					@endforeach
				</div>
              
			</div>
        </div>        
      </div>
    </div>
  </div>

	 <!-- Total User Modal Popup -->
  <div class="modal CustomModal" id="rTopCourseModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Total Courses </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
			<div class="col md-12">
				<div id="useraccordion1" class="myaccordion">
					@foreach($tracks as $track)
					<div class="card">
						<div class="card-header" id="headingOne<?php echo $track->id;?>">
						  <h2 class="mb-0 collapseclick" data-url2="<?php echo $track->id;?>">
							<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="collapseOne<?php echo $track->id;?>">{{$track->name}}
							  <span class="fa-stack fa-2x">
								<i class="fa fa-circle fa-stack-2x"></i>
								<i class="fa fa-plus fa-stack-1x fa-inverse"></i>
							  </span>
							</button>
						  </h2>
						</div>
						 <div id="collapseOne<?php echo $track->id;?>" class="collapse" aria-labelledby="headingOne" data-parent="#useraccordion1">
						  <div class="card-body">
						   <div class="col md-12">
								 <table  class="table table-hover table-bordered table-striped rpopularexample" style="width:100%">
									<thead>
										<tr>
											  <th></th>
											  <th>@lang('labels.mostengagcourse.fields.sno')</th>
											  <th style="width:50%">Course Title</th>
											  <th>No. of Users</th>
										</tr>
									</thead>
								</table>
							</div>
						  </div>
						</div>
					  </div>
					@endforeach
				</div>
              
			</div>
        </div>        
      </div>
    </div>
  </div>

<!-- Total User Modal Popup -->
  <div class="modal CustomModal TotaluserModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
			<h4 class="modal-title"><div id="modaluser"></div><span id="modaluser_2"></span></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
			<div class="col md-12">
              <table class="table table-hover table-bordered table-striped CustomDataTable activeuser" >
                  <thead>
                    <tr>
						<th data_id=""></th>
                       <th>@lang('labels.dashuser.fields.sno')</th>
                      <th style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
                      <th>@lang('labels.dashuser.fields.designation')</th>
                      <th>@lang('labels.dashuser.fields.functional_role')</th>
                      <th>@lang('labels.dashuser.fields.division')</th>
                      <th>@lang('labels.dashuser.fields.total_course')</th>
                      <th>@lang('labels.dashuser.fields.office_name')</th>
                    </tr>
                  </thead>
                  
                </table>
			</div>
        </div>        
      </div>
    </div>
  </div>
	
<div class="modal CustomModal rTotaluserModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
			<h4 class="modal-title"><div id="rmodaluser"></div><span id="rmodaluser_2"></span></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
			<div class="col md-12">
              <table class="table table-hover table-bordered table-striped CustomDataTable ractiveuser" >
                  <thead>
                    <tr>
						<th data_id=""></th>
                       <th>@lang('labels.dashuser.fields.sno')</th>
                      <th style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
                      <th>@lang('labels.dashuser.fields.designation')</th>
                      <th>@lang('labels.dashuser.fields.functional_role')</th>
                      <th>@lang('labels.dashuser.fields.division')</th>
                      <th>@lang('labels.dashuser.fields.total_course')</th>
                      <th>@lang('labels.dashuser.fields.office_name')</th>
                    </tr>
                  </thead>
                  
                </table>
			</div>
        </div>        
      </div>
    </div>
  </div>
	
<!-- Total User Modal Popup -->
  <div class="modal CustomModal sTotaluserModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
			<h4 class="modal-title"><div id="smodaluser"></div><span id="smodaluser_2"></span></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
			<div class="col md-12">
              <table class="table table-hover table-bordered table-striped CustomDataTable sactiveuser" >
                  <thead>
                    <tr>
						<th data_id=""></th>
                       <th>@lang('labels.dashuser.fields.sno')</th>
                      <th style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
                      <th>@lang('labels.dashuser.fields.designation')</th>
                      <th>@lang('labels.dashuser.fields.functional_role')</th>
                      <th>@lang('labels.dashuser.fields.division')</th>
                      <th>@lang('labels.dashuser.fields.total_course')</th>
                      <th>@lang('labels.dashuser.fields.office_name')</th>
                    </tr>
                  </thead>
                  
                </table>
			</div>
        </div>        
      </div>
    </div>
  </div>	
	
<!-- User Courses Modal Popup -->
  <div class="modal CustomModal" id="UserCoursesModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title secondusername"></h4>   
          <!--<ul class="UserCoursesModaldetail">
            <li><strong>Division :</strong> <span>MDP</span></li>
            <li><strong>Functional Role :</strong> <span>Employee</span></li>
            <li><strong>Designation :</strong> <span>Scientist E</span></li>          
          </ul> -->      
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">  
			<div class="col md-12">
              <table class="table table-hover table-bordered table-striped CustomDataTable couserUser">
                  <thead>
                    <tr>
                      <th>@lang('labels.usercourselist.fields.sno')</th>
                      <th style="width:50%">@lang('labels.usercourselist.fields.title')</th>
					  <th>Track Title</th>
                      <th>@lang('labels.usercourselist.fields.process')</th>
                      <th>@lang('labels.usercourselist.fields.complete')</th>
                      <th>@lang('labels.usercourselist.fields.notstart')</th>
                    </tr>
                  </thead>
                  
                </table>
			</div>
        </div>        
      </div>
    </div>
  </div>
	
<!-- User Courses Modal Popup -->
  <div class="modal CustomModal" id="UserCoursesModalList">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title secondusername"></h4>   
          <!--<ul class="UserCoursesModaldetail">
            <li><strong>Division :</strong> <span>MDP</span></li>
            <li><strong>Functional Role :</strong> <span>Employee</span></li>
            <li><strong>Designation :</strong> <span>Scientist E</span></li>          
          </ul> -->      
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">    
			<div class="col md-12">
              <table class="table table-hover table-bordered table-striped CustomDataTable couserUserList">
                  <thead>
                    <tr>
                      <th>@lang('labels.crtuserlist.fields.sno')</th>
                      <th style="width:50%">@lang('labels.crtuserlist.fields.name')</th>
                      <th>@lang('labels.crtuserlist.fields.empcode')</th>
                      <th>@lang('labels.crtuserlist.fields.division')</th>
                      <th>@lang('labels.crtuserlist.fields.frole')</th>
                      <th>@lang('labels.crtuserlist.fields.designation')</th>
                      <th>@lang('labels.crtuserlist.fields.state')</th>
                    </tr>
                  </thead>
                  <tbody>
                    
                  <tbody>
                </table>
			</div>
        </div>        
      </div>
    </div>
  </div>
<script type="text/javascript" src="{{asset('newdashboard/js/jquery-2.1.4.js')}}"></script>
<script src="{{asset('newdashboard/js/popper.min.js')}}"></script>
<script src="{{asset('newdashboard/js/bootstrap.min.js')}}"></script>
<script src="{{asset('newdashboard/carousel/owl.carousel.js')}}"></script> 
<script type="text/javascript" src="{{asset('newdashboard/js/waypoints.min.js')}}"></script> 
<script type="text/javascript" src="{{asset('newdashboard/js/jquery.counterup.min.js')}}"></script> 
<script src="{{asset('newdashboard/js/bootstrap-datepicker.js')}}"></script>
	
<script>
    //var nc=$.noConflict();
      $('.count').counterUp({
        delay: 10,
        time: 2000
      });
      $('.count').addClass('animated fadeInDownBig');
      $('h4').addClass('animated fadeIn');
   </script>
<script src="{{asset('newdashboard/js/highcharts.js')}}"></script> 
<script src="{{asset('newdashboard/js/highcharts-3d.js')}}"></script>
<script src="{{asset('newdashboard/js/exporting.js')}}"></script> 
<script src="{{asset('newdashboard/js/export-data.js')}}"></script> 
<script src="{{asset('newdashboard/js/accessibility.js')}}"></script> 
    <!--------------------date picker----------------->
<script type="text/javascript" src="{{asset('newdashboard/js/moment.min.js')}}"></script>
<script type="text/javascript" src="{{asset('newdashboard/js/daterangepicker.min.js')}}"></script>
	
<script src="{{asset('assets/dashboard/datatable/js/datatable/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/dashboard/js/datatable/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('assets/dashboard/js/datatable/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('assets/dashboard/js/datatable/datatable/buttons.bootstrap4.min.js')}}"></script>
<script src="{{asset('assets/dashboard/js/datatable/datatable/jszip.min.js')}}"></script>
<script src="{{asset('assets/dashboard/js/datatable/datatable/pdfmake.min.js')}}"></script>
<script src="{{asset('assets/dashboard/js/datatable/datatable/vfs_fonts.js')}}"></script>
<script src="{{asset('assets/dashboard/js/datatable/datatable/buttons.html5.min.js')}}"></script>
<script src="{{asset('assets/dashboard/js/datatable/datatable/buttons.print.min.js')}}"></script>
<script src="{{asset('assets/dashboard/js/datatable/datatable/buttons.colVis.min.js')}}"></script>
<script>
/* Formatting function for row details - modify as you need */
$(document).ready(function() {
	var currenturl = $(location).attr('pathname');
	var currenturls = currenturl.replace("/dev/vidyakosh/public/user/", "");
	if(currenturls=="role-dashboard"){
		$("#nav-contact").addClass("active");
		$("#nav-contact").addClass("show");
		$("#nav-contact-tab").addClass("active");
	}else if(currenturls=="filter-dashboard"){
		$("#nav-profile").addClass("active");
		$("#nav-profile").addClass("show");
		$("#nav-profile-tab").addClass("active");
	}else{
		$("#nav-home").addClass("active");
		$("#nav-home").addClass("show");
		$("#nav-home-tab").addClass("active");
	}
	
	
	$("#nav-profile-tab").click(function(){
		$("#nav-profile").addClass("active");
		$("#nav-profile").addClass("show");
		$("#nav-profile-tab").addClass("active");
		$("#nav-home").removeClass("show");
		$("#nav-home").removeClass("active");
		$("#nav-home-tab").removeClass("active");
		$("#nav-contact").removeClass("active");
		$("#nav-contact").removeClass("show");
		$("#nav-contact-tab").removeClass("active");
	});
	$("#nav-home-tab").click(function(){
		$("#nav-profile").removeClass("active");
		$("#nav-profile").removeClass("show");
		$("#nav-profile-tab").removeClass("active");
		$("#nav-contact").removeClass("active");
		$("#nav-contact").removeClass("show");
		$("#nav-contact-tab").removeClass("active");
		$("#nav-contact").removeClass("hide");
		$("#nav-home").addClass("active");
		$("#nav-home-tab").addClass("active");
		$("#nav-home").addClass("show");
	});
	$("#nav-contact-tab").click(function(){
		$("#nav-profile").removeClass("active");
		$("#nav-profile").removeClass("show");
		$("#nav-profile-tab").removeClass("active");
		$("#nav-contact").addClass("active");
		$("#nav-contact-tab").addClass("active");
		$("#nav-contact").addClass("show");
		$("#nav-home").removeClass("active");
		$("#nav-home-tab").removeClass("active");
		$("#nav-home").removeClass("show");
	});
});	
</script>
	<script>
var url_route = "";
var startdate='{{ $startdate }}';
var enddate='{{ $enddate }}';
var functionalid='{{ $functionalroleid }}';
var divisionid='{{ $divisionid }}';
var stateid='{{ $stateid }}';
var designationid='{{ $designationid }}';
var userid='{{ $userid }}';
var track_id;

	$(".dg_dashboard_analytics").click(function(){
		$(".collapse").collapse('hide');
		
		
        var val=$(this).text();
        $("#modaltitle1").text(val);
        url_route=$(this).attr("data-url");
		
		startdate='{{ $startdate }}';
		enddate='{{ $enddate }}';
      	functionalid='{{ $functionalroleid }}';
      	divisionid='{{ $divisionid }}';
	    stateid='{{ $stateid }}';
      	designationid='{{ $designationid }}';
      	userid='{{ $userid }}';
      	
		
		$('.liveexample').DataTable().destroy();
	    
		$(".livetrainingModal1").modal('show');
	});
	
	//===========================================================================
	$(".collapseclick").click(function(){
			//$("#accordion").collapse('distroy');
		$('.liveexample').DataTable().destroy();
		track_id=$(this).attr("data-url2");
		
		table = $('.liveexample').DataTable( {
			"ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
					"data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                   },
        
        	"columns": [
            	{
					"target":			'0',
					"className":      'details-control' ,
					"orderable":      false,
					"data":           null,
					"createdCell":  function (td, cellData, rowData, row, col) {
           				$(td).attr('data_id', rowData.id); 
        			},
                	"defaultContent": ''
        	    },
			
				{ "data": "sno" },
            	{ "data": "title" },
                { "data": "training_for" },
                { "data": "fyear" },
                { "data": "duration" },
                { "data": "state" },
                { "data": "address" }
			],
			"order": [[1, 'asc']]
		
		});
		
    
	});
	//===========================================================================
	// Add event listener for opening and closing details
    $('.liveexample').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
		var val=$(this).attr("data_id");
		
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
			
			// Open this row
             format1(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
	//===========================================================================
	function format1(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
		
				var APP_URL = {!! json_encode(url('/')) !!};
				var url_route = APP_URL+"/user/get-dashboard-crt-user";
				$.ajax({
					url:url_route,
					dataType: "json",
					type: "POST",
                    data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
					complete: function (response) {
						var data = JSON.parse(response.responseText);
						var thead = '',  tbody = '';
							//for (var key in data[0]) {
								thead += '<tr><th>Name</th><th>Emp. Code</th><th>Division</th><th>Functional Role</th><th>Designation</th><th>State</th><tr>';
							//}
							if(data.recordsTotal>0){
							$.each(data.data, function (i, d) {
								tbody += '<tr><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.division + '</td><td>' + d.functionalrole + '</td><td>' + d.designation + '</td><td>' + d.state + '</td></tr>';
								
							});
							}else{
								tbody += '<tr><td colspan="6" style="text-align:center;">No data available in table</td></tr>';
							}	
						callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable liveexample">' + thead + tbody + '</table>')).show();	
					},
					error: function () {
						$('#output').html('Bummer: there was an error!');
					}
				});
				}

</script>

<script>
var url_route = "";
var startdate='{{ $startdate }}';
var enddate='{{ $enddate }}';
var functionalid='{{ $functionalroleid }}';
var divisionid='{{ $divisionid }}';
var stateid='{{ $stateid }}';
var designationid='{{ $designationid }}';
var userid='{{ $userid }}';
var track_id;

	$(".sdg_dashboard_analytics").click(function(){
		$(".collapse").collapse('hide');
		
		
        var val=$(this).text();
        $("#smodaltitle1").text(val);
        url_route=$(this).attr("data-url");
		
		startdate='{{ $startdate }}';
		enddate='{{ $enddate }}';
      	functionalid='{{ $functionalroleid }}';
      	divisionid='{{ $divisionid }}';
	    stateid='{{ $stateid }}';
      	designationid='{{ $designationid }}';
      	userid='{{ $userid }}';
      	
		
		$('.sliveexample').DataTable().destroy();
	    
		$(".slivetrainingModal1").modal('show');
	});
	
	//===========================================================================
	$(".scollapseclick").click(function(){
		$('.sliveexample').DataTable().destroy();
		track_id=$(this).attr("data-url2");
		
		table = $('.sliveexample').DataTable( {
			"ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
					"data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                   },
        
        	"columns": [
            	{
					"target":			'0',
					"className":      'details-control' ,
					"orderable":      false,
					"data":           null,
					"createdCell":  function (td, cellData, rowData, row, col) {
           				$(td).attr('data_id', rowData.id); 
        			},
                	"defaultContent": ''
        	    },
			
				{ "data": "sno" },
            	{ "data": "title" },
                { "data": "training_for" },
                { "data": "fyear" },
                { "data": "duration" },
                { "data": "state" },
                { "data": "address" }
			],
			"order": [[1, 'asc']]
		
		});
		
    
	});
	//===========================================================================
	// Add event listener for opening and closing details
    $('.sliveexample').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
		var val=$(this).attr("data_id");
		
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
			
			// Open this row
             format2(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
	//===========================================================================
	function format2(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
		
				var APP_URL = {!! json_encode(url('/')) !!};
				var url_route = APP_URL+"/user/get-dashboard-crt-user";
				$.ajax({
					url:url_route,
					dataType: "json",
					type: "POST",
                    data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
					complete: function (response) {
						var data = JSON.parse(response.responseText);
						var thead = '',  tbody = '';
							//for (var key in data[0]) {
								thead += '<tr><th>Name</th><th>Emp. Code</th><th>Division</th><th>Functional Role</th><th>Designation</th><th>State</th><tr>';
							//}
							if(data.recordsTotal>0){
							$.each(data.data, function (i, d) {
								tbody += '<tr><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.division + '</td><td>' + d.functionalrole + '</td><td>' + d.designation + '</td><td>' + d.state + '</td></tr>';
								
							});
							}else{
								tbody += '<tr><td colspan="6" style="text-align:center;">No data available in table</td></tr>';
							}	
						callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable sliveexample">' + thead + tbody + '</table>')).show();	
					},
					error: function () {
						$('#output').html('Bummer: there was an error!');
					}
				});
				}
</script>
	

<script>
var url_route = "";
var startdate='{{ $startdate }}';
var enddate='{{ $enddate }}';
var functionalid='{{ $functionalroleid }}';
var divisionid='{{ $divisionid }}';
var stateid='{{ $stateid }}';
var designationid='{{ $designationid }}';
var userid='{{ $userid }}';
var track_id;

$(".rdg_dashboard_analytics").click(function(){
		$(".collapse").collapse('hide');
		
		
        var val=$(this).text();
        $("#rmodaltitle1").text(val);
        url_route=$(this).attr("data-url");
		
		startdate='{{ $startdate }}';
		enddate='{{ $enddate }}';
      	functionalid='{{ $functionalroleid }}';
      	divisionid='{{ $divisionid }}';
	    stateid='{{ $stateid }}';
      	designationid='{{ $designationid }}';
      	userid='{{ $userid }}';
      	
		
		$('.rliveexample').DataTable().destroy();
	    
		$(".rlivetrainingModal1").modal('show');
	});
	
	//===========================================================================
	$(".rcollapseclick").click(function(){
		$('.rliveexample').DataTable().destroy();
		track_id=$(this).attr("data-url2");
		
		table = $('.rliveexample').DataTable( {
			"ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
					"data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                   },
        
        	"columns": [
            	{
					"target":			'0',
					"className":      'details-control' ,
					"orderable":      false,
					"data":           null,
					"createdCell":  function (td, cellData, rowData, row, col) {
           				$(td).attr('data_id', rowData.id); 
        			},
                	"defaultContent": ''
        	    },
			
				{ "data": "sno" },
            	{ "data": "title" },
                { "data": "training_for" },
                { "data": "fyear" },
                { "data": "duration" },
                { "data": "state" },
                { "data": "address" }
			],
			"order": [[1, 'asc']]
		
		});
		
    
	});
	//===========================================================================
	// Add event listener for opening and closing details
    $('.sliveexample').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
		var val=$(this).attr("data_id");
		
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
			
			// Open this row
             format3(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
	//===========================================================================
	function format3(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
		
				var APP_URL = {!! json_encode(url('/')) !!};
				var url_route = APP_URL+"/user/get-dashboard-crt-user";
				$.ajax({
					url:url_route,
					dataType: "json",
					type: "POST",
                    data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
					complete: function (response) {
						var data = JSON.parse(response.responseText);
						var thead = '',  tbody = '';
							//for (var key in data[0]) {
								thead += '<tr><th>Name</th><th>Emp. Code</th><th>Division</th><th>Functional Role</th><th>Designation</th><th>State</th><tr>';
							//}
							if(data.recordsTotal>0){
							$.each(data.data, function (i, d) {
								tbody += '<tr><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.division + '</td><td>' + d.functionalrole + '</td><td>' + d.designation + '</td><td>' + d.state + '</td></tr>';
								
							});
							}else{
								tbody += '<tr><td colspan="6" style="text-align:center;">No data available in table</td></tr>';
							}	
						callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable rliveexample">' + thead + tbody + '</table>')).show();	
					},
					error: function () {
						$('#output').html('Bummer: there was an error!');
					}
				});
				}

</script>



	

<script>
$(document).ready(function(){
    $(".dg_dashboard_course").click(function () {
		$(".collapse").collapse('hide');
		var url_route = "";
        var val=$(this).text();
        $("#coursetitle1").text(val);
        url_route=$(this).attr("data-url");
		
		var startdate='{{ $startdate }}';
		var enddate='{{ $enddate }}';
      	var functionalid='{{ $functionalroleid }}';
      	var divisionid='{{ $divisionid }}';
	    var stateid='{{ $stateid }}';
      	var designationid='{{ $designationid }}';
      	var userid='{{ $userid }}';
		
		$('.courseexample').DataTable().destroy();
		$(".collapseclick").click(function(){
			$('.courseexample').DataTable().destroy();
			var track_id=$(this).attr("data-url2");
			
		var table = $('.courseexample').DataTable({
            "processing": true,
            "serverSide": true,
            "limit":"5",
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
				"columns": [
            {
                "target":			'0',
				"className":      'details-control' ,
				"orderable":      false,
                "data":           null,
				'createdCell':  function (td, cellData, rowData, row, col) {
           			$(td).attr('data_id', rowData.id); 
        		},
                "defaultContent": ''
            },
			
				{ "data": "sno" },
                { "data": "category_name" },
                { "data": "total_courses" },
                { "data": "participands" }
        ],
        "order": [[1, 'asc']]
        });
		// Add event listener for opening and closing details
    $('.courseexample  tbody').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
		var val=$(this).attr("data_id");
		
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
			
             format(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
		
		} );	
		$(".totalcourse").modal('show');
		function format(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
		
				var APP_URL = {!! json_encode(url('/')) !!};
				var url_route = APP_URL+"/user/get-dashboard-category-courses";
				$.ajax({
					url:url_route,
					dataType: "json",
					type: "POST",
                    data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
					complete: function (response) {
						var data = JSON.parse(response.responseText);
						
						 var thead = '',  tbody = '';
							//for (var key in data[0]) {
								thead += '<tr><th>S.No.</th><th>Course Name</th><th>No, Of User</th><tr>';
							//}
							if(data.recordsTotal>0){
							$.each(data.data, function (i, d) {
								tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.participants + '</td></tr>';
								
							});
							}else{
								tbody += '<tr><td colspan="3" style="text-align:center;">No data available in table</td></tr>';
							}
						callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable courseexample">' + thead + tbody + '</table>')).show();	
					},
					error: function () {
						$('#output').html('Bummer: there was an error!');
					}
				});
				}
	});	
});	
</script>
	
<script>
$(document).ready(function(){
    $(".rdg_dashboard_course").click(function () {
		$(".collapse").collapse('hide');
		var url_route = "";
        var val=$(this).text();
        $("#rcoursetitle1").text(val);
        url_route=$(this).attr("data-url");
		
		var startdate='{{ $startdate }}';
		var enddate='{{ $enddate }}';
      	var functionalid='{{ $ffunctionalroleid }}';
      	
		
		$('.rcourseexample').DataTable().destroy();
		$(".collapseclick").click(function(){
			$('.rcourseexample').DataTable().destroy();
			var track_id=$(this).attr("data-url2");
			
		var table = $('.rcourseexample').DataTable({
            "processing": true,
            "serverSide": true,
            "limit":"5",
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
				"columns": [
            {
                "target":			'0',
				"className":      'details-control' ,
				"orderable":      false,
                "data":           null,
				'createdCell':  function (td, cellData, rowData, row, col) {
           			$(td).attr('data_id', rowData.id); 
        		},
                "defaultContent": ''
            },
			
				{ "data": "sno" },
                { "data": "category_name" },
                { "data": "total_courses" },
                { "data": "participands" }
        ],
        "order": [[1, 'asc']]
        });
		// Add event listener for opening and closing details
    $('.rcourseexample tbody').on('click', 'td.details-control', function () {
		var val=$(this).attr("data_id");
		
		var tr = $(this).closest('tr');
		var row = table.row( tr );
 		if ( row.child.isShown() ) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
		}
        else {
			var APP_URL = {!! json_encode(url('/')) !!};
			var url_route = APP_URL+"/user/get-dashboard-category-courses";
			
			row.child('<table id="details2'+row.data().column1+'" class="table table-condensed table-hover"></table>').show();
			 
			
			  $(this).closest('tr').toggleClass('toggle');
			  if(!row.child.isShown()) return;
			  const detailsData = "";
			  $('#details2'+row.data().column12).DataTable({
			  sDom: 't',
				//data: detailsData,
				"ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ id:val,_token:"{{csrf_token()}}" }
                   },
				columns: [
					  {title: 'S.No.', data: 'sno'},
					  {title: 'Course Name', data: 'title'},
					  {title: 'No. Of Users', data: 'participants'},
					  
				  	
				]
			  });
            // Open this row
			//row.child( format(row.data()) ).show();
			//row.child( childRows( table ) ).show();
            tr.addClass('shown');
        }
	} );
		
		} );	
		$(".rtotalcourse").modal('show');
	});	
});	
</script>

	
<script>
$(".dg_dashboard_activeuser").click(function(){
	
		var url_route = "";
        var val=$(this).text();
		
        $("#modaluser").text(val);
		if(val="Live Users"){
		$("#modaluser_2").text('(* List of users who have login on Vidyakosh)');
		}else{
		$("#modaluser_2").text('(* List of users who have completed at least one course through Vidyakosh)');
		}
		 
        url_route=$(this).attr("data-url");
		
		var startdate='{{ $startdate }}';
		var enddate='{{ $enddate }}';
      	var functionalid='{{ $functionalroleid }}';
      	var divisionid='{{ $divisionid }}';
	    var stateid='{{ $stateid }}';
      	var designationid='{{ $designationid }}';
      	var userid='{{ $userid }}';
      	
		$('.activeuser').DataTable().clear().destroy();
		var table = $('.activeuser').DataTable( {
        "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                   },
        
        "columns": [
            {
                "target":			'0',
				"className":      'details-control' ,
				"orderable":      false,
                "data":           null,
				"createdCell":  function (td, cellData, rowData, row, col) {
           			$(td).attr('data_id', rowData.id); 
        		},
                "defaultContent": ''
            },
			
				{ "data": "sno" },
                { "data": "fullname" },
                { "data": "designation" },
                { "data": "functional_role" },
                { "data": "division" },
                { "data": "total_courses" },
                { "data": "office_name"}
        ],
        "order": [[1, 'asc']] 

        });
		// Add event listener for opening and closing details
		$('.activeuser  tbody').on('click', 'td.details-control', function () {
			var tr = $(this).closest('tr');
			var row = table.row(tr);
			var val=$(this).attr("data_id");

			if (row.child.isShown()) {
				// This row is already open - close it
				row.child.hide();
				tr.removeClass('shown');
			} else {

				 format(row.child, val,functionalid,divisionid,stateid,designationid,userid);
				tr.addClass('shown');
			}
		});
		
        $(".TotaluserModal").modal('show');
		
		function format(callback, valued,functionalid,divisionid,stateid,designationid,userid) {
		
				var APP_URL = {!! json_encode(url('/')) !!};
				var url_route = APP_URL+"/user/get-dashboard-user-courses";
				$.ajax({
					url:url_route,
					dataType: "json",
					type: "POST",
                    data:{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
					complete: function (response) {
						var data = JSON.parse(response.responseText);
						
						 var thead = '',  tbody = '';
							//for (var key in data[0]) {
								thead += '<tr><th>S.No.</th><th>Course Name</th><th>Track Title</th><th>In Progress</th><th>Completed</th><th>Not Yet Started</th><tr>';
							//}
							if(data.recordsTotal>0){
							$.each(data.data, function (i, d) {
								thead += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.name + '</td><td>' + d.process + '</td><td>' + d.completed + '</td><td>' + d.notstart + '</td></tr>';
								
							});
							}else{
								tbody += '<tr><td colspan="6" style="text-align:center;">No data available in table</td></tr>';
							}
						callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable activeuser">' + thead + tbody + '</table>')).show();	
					},
					error: function () {
						$('#output').html('Bummer: there was an error!');
					}
				});
				}
    });
</script>
	
<script>
/* Formatting function for row details - modify as you need */
$(document).ready(function() {
	$(".rdg_dashboard_activeuser").click(function(){
	
		
		var url_route = "";
        var val=$(this).text();
		
       $("#rmodaluser").text(val);
		if(val="Live Users"){
		$("#rmodaluser_2").text('(* List of users who have login on Vidyakosh)');
		}else{
		$("#rmodaluser_2").text('(* List of users who have completed at least one course through Vidyakosh)');
		}
		 
        url_route=$(this).attr("data-url");
		
		var startdate='{{ $startdate }}';
		var enddate='{{ $enddate }}';
      	var functionalid='{{ $ffunctionalroleid }}';
      	
      	
		$('.ractiveuser').DataTable().clear().destroy();
	    
	
	
    var table = $('.ractiveuser').DataTable( {
		
		"ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ functionalrole_id:functionalid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                   },
        
        "columns": [
            {
                "target":			'0',
				"className":      'details-control' ,
				"orderable":      false,
                "data":           null,
				"createdCell":  function (td, cellData, rowData, row, col) {
           			$(td).attr('data_id', rowData.id); 
        		},
                "defaultContent": ''
            },
			
				{ "data": "sno" },
                { "data": "fullname" },
                { "data": "designation" },
                { "data": "functional_role" },
                { "data": "division" },
                { "data": "total_courses" },
                { "data": "office_name"}
        ],
        "order": [[1, 'asc']]
		
    } );
		
    // Add event listener for opening and closing details
    $('.ractiveuser  tbody').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
		var val=$(this).attr("data_id");
		
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
			
             format(row.child, val,functionalid);
            tr.addClass('shown');
        }
    
		} );
		$(".rTotaluserModal").modal('show');
		
    } );
	function format(callback, valued,functionalid) {
		
				var APP_URL = {!! json_encode(url('/')) !!};
				var url_route = APP_URL+"/user/get-dashboard-user-courses";
				$.ajax({
					url:url_route,
					dataType: "json",
					type: "POST",
                    data:{ functionalrole_id:functionalid,id:valued,_token:"{{csrf_token()}}" },
					complete: function (response) {
						var data = JSON.parse(response.responseText);
						
						 var thead = '',  tbody = '';
							//for (var key in data[0]) {
								thead += '<tr><th>S.No.</th><th>Course Name</th><th>Track Title</th><th>In Progress</th><th>Completed</th><th>Not Yet Started</th><tr>';
							//}
							if(data.recordsTotal>0){
							$.each(data.data, function (i, d) {
								tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.name + '</td><td>' + d.process + '</td><td>' + d.completed + '</td><td>' + d.notstart + '</td></tr>';
								
							});
							}else{
								tbody += '<tr><td colspan="6" style="text-align:center;">No data available in table</td></tr>';
							}
						callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable ractiveuser">' + thead + tbody + '</table>')).show();	
					},
					error: function () {
						$('#output').html('Bummer: there was an error!');
					}
				});
				}
} );
</script>		
	
<script>
/* Formatting function for row details - modify as you need */
$(document).ready(function() {
	$(".sdg_dashboard_activeuser").click(function(){
		
		var url_route = "";
        var val=$(this).text();
		
       $("#smodaluser").text(val);
		if(val="Live Users"){
		$("#smodaluser_2").text('(* List of users who have login on Vidyakosh)');
		}else{
		$("#smodaluser_2").text('(* List of users who have completed at least one course through Vidyakosh)');
		}
		 
        url_route=$(this).attr("data-url");
		
		var startdate='{{ $sstartdate }}';
		var enddate='{{ $senddate }}';
      	var functionalid='{{ $sfunctionalroleid }}';
      	var divisionid='{{ $sdivisionid }}';
	    var stateid='{{ $sstateid }}';
      	var designationid='{{ $sdesignationid }}';
      	var userid='{{ $suserid }}';
      	
		$('.sactiveuser').DataTable().clear().destroy();
	    
	
	
    var table = $('.sactiveuser').DataTable( {
		
		"ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                   },
        
        "columns": [
            {
                "target":			'0',
				"className":      'details-control' ,
				"orderable":      false,
                "data":           null,
				"createdCell":  function (td, cellData, rowData, row, col) {
           			$(td).attr('data_id', rowData.id); 
        		},
                "defaultContent": ''
            },
			
				{ "data": "sno" },
                { "data": "fullname" },
                { "data": "designation" },
                { "data": "functional_role" },
                { "data": "division" },
                { "data": "total_courses" },
                { "data": "office_name"}
        ],
        "order": [[1, 'asc']]
		
    } );
		
    // Add event listener for opening and closing details
    $('.sactiveuser  tbody').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
		var val=$(this).attr("data_id");
		
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
			
             format(row.child, val,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    
		} );
		$(".sTotaluserModal").modal('show');
		
    } );
	function format(callback, valued,functionalid,divisionid,stateid,designationid,userid) {
		
				var APP_URL = {!! json_encode(url('/')) !!};
				var url_route = APP_URL+"/user/get-dashboard-user-courses";
				$.ajax({
					url:url_route,
					dataType: "json",
					type: "POST",
                    data:{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
					complete: function (response) {
						var data = JSON.parse(response.responseText);
						
						 var thead = '',  tbody = '';
							//for (var key in data[0]) {
								thead += '<tr><th>S.No.</th><th>Course Name</th><th>Track Title</th><th>In Progress</th><th>Completed</th><th>Not Yet Started</th><tr>';
							//}
							if(data.recordsTotal>0){
							$.each(data.data, function (i, d) {
								tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.name + '</td><td>' + d.process + '</td><td>' + d.completed + '</td><td>' + d.notstart + '</td></tr>';
								
							});
							}else{
								tbody += '<tr><td colspan="6" style="text-align:center;">No data available in table</td></tr>';
							}
						callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable sactiveuser">' + thead + tbody + '</table>')).show();	
					},
					error: function () {
						$('#output').html('Bummer: there was an error!');
					}
				});
				}
} );
</script>	



<script>
$(document).ready(function(){
    $(".sdg_dashboard_course").click(function () {
		$(".collapse").collapse('hide');
		var url_route = "";
        var val=$(this).text();
        $("#coursetitle1").text(val);
        url_route=$(this).attr("data-url");
		
		var startdate='{{ $sstartdate }}';
		var enddate='{{ $senddate }}';
      	var functionalid='{{ $sfunctionalroleid }}';
      	var divisionid='{{ $sdivisionid }}';
	    var stateid='{{ $sstateid }}';
      	var designationid='{{ $sdesignationid }}';
      	var userid='{{ $suserid }}';
		
		$('.courseexample').DataTable().destroy();
		$(".collapseclick").click(function(){
			$('.courseexample').DataTable().destroy();
			var track_id=$(this).attr("data-url2");
			
		var table = $('.courseexample').DataTable({
            "processing": true,
            "serverSide": true,
            "limit":"5",
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
				"columns": [
            {
                "target":			'0',
				"className":      'details-control' ,
				"orderable":      false,
                "data":           null,
				'createdCell':  function (td, cellData, rowData, row, col) {
           			$(td).attr('data_id', rowData.id); 
        		},
                "defaultContent": ''
            },
			
				{ "data": "sno" },
                { "data": "category_name" },
                { "data": "total_courses" },
                { "data": "participands" }
        ],
        "order": [[1, 'asc']]
        });
		// Add event listener for opening and closing details
    $('.courseexample tbody').on('click', 'td.details-control', function () {
		var val=$(this).attr("data_id");
		
		var tr = $(this).closest('tr');
		var row = table.row( tr );
 		if ( row.child.isShown() ) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
		}
        else {
			var APP_URL = {!! json_encode(url('/')) !!};
			var url_route = APP_URL+"/user/get-dashboard-category-courses";
			
			row.child('<table id="details2'+row.data().column1+'" class="table table-condensed table-hover"></table>').show();
			 
			
			  $(this).closest('tr').toggleClass('toggle');
			  if(!row.child.isShown()) return;
			  const detailsData = "";
			  $('#details2'+row.data().column12).DataTable({
			  sDom: 't',
				//data: detailsData,
				"ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ id:val,_token:"{{csrf_token()}}" }
                   },
				columns: [
					  {title: 'S.No.', data: 'sno'},
					  {title: 'Course Name', data: 'title'},
					  {title: 'No. Of Users', data: 'participants'},
					  
				  	
				]
			  });
            // Open this row
			//row.child( format(row.data()) ).show();
			//row.child( childRows( table ) ).show();
            tr.addClass('shown');
        }
	} );
		
		} );	
		$(".totalcourse").modal('show');
	});	
});	
</script>
	
	
	

	

	
<script>
    $(".dg_dashboard_topcourse").click(function () {
		$(".collapse").collapse('hide');
		var url_route = "";
        var val=$(this).text();
        $("#coursetitle1").text(val);
        url_route=$(this).attr("data-url");
		
		var startdate='{{ $startdate }}';
		var enddate='{{ $enddate }}';
      	var functionalid='{{ $functionalroleid }}';
      	var divisionid='{{ $divisionid }}';
	    var stateid='{{ $stateid }}';
      	var designationid='{{ $designationid }}';
      	var userid='{{ $userid }}';
		
		$('.popularexample').DataTable().destroy();
		$(".collapseclick").click(function(){
			$('.popularexample').DataTable().destroy();
			var track_id=$(this).attr("data-url2");
			
		var table = $('.popularexample').DataTable({
            "processing": true,
            "serverSide": true,
            "limit":"5",
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
				"columns": [
            {
                "target":			'0',
				"className":      'details-control' ,
				"orderable":      false,
                "data":           null,
				'createdCell':  function (td, cellData, rowData, row, col) {
           			$(td).attr('data_id', rowData.id); 
        		},
                "defaultContent": ''
            },
			
				{ "data": "sno" },
                { "data": "title" },
                { "data": "completed" }
        ],
        "order": [[1, 'asc']]
        });
		// Add event listener for opening and closing details
    $('.popularexample  tbody').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
		var val=$(this).attr("data_id");
		
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
			
             format(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
   
		
		} );	
		$("#TopCourseModal").modal('show');
		function format(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
		
				var APP_URL = {!! json_encode(url('/')) !!};
				var url_route = APP_URL+"/user/get-dashboard-user-courses-list";
				$.ajax({
					url:url_route,
					dataType: "json",
					type: "POST",
                    data:{ id:valued,_token:"{{csrf_token()}}" },
					complete: function (response) {
						var data = JSON.parse(response.responseText);
						
						 var thead = '',  tbody = '';
							//for (var key in data[0]) {
								thead += '<tr><th>S.No.</th><th>Name</th><th>Emp, Code</th><th>Division</th><th>Functional Role</th><th>Designation</th><th>State</th><tr>';
							//}
							if(data.recordsTotal>0){
							$.each(data.data, function (i, d) {
								tbody += '<tr><td>' + d.sno + '</td><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.division + '</td><td>' + d.functionalrole + '</td><td>' + d.designation + '</td><td>' + d.state + '</td></tr>';
								
							});
							}else{
								tbody += '<tr><td colspan="7" style="text-align:center;">No data available in table</td></tr>';
							}
						callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable popularexample">' + thead + tbody + '</table>')).show();	
					},
					error: function () {
						$('#output').html('Bummer: there was an error!');
					}
				});
				}
	});

</script>
	
<script>
    $(".rdg_dashboard_topcourse").click(function () {
		$(".collapse").collapse('hide');
		var url_route = "";
        var val=$(this).text();
        $("#rcoursetitle2").text(val);
        url_route=$(this).attr("data-url");
		
		var startdate='{{ $startdate }}';
		var enddate='{{ $enddate }}';
      	var functionalid='{{ $ffunctionalroleid }}';
      	
		
		$('.rpopularexample').DataTable().destroy();
		$(".collapseclick").click(function(){
			$('.rpopularexample').DataTable().destroy();
			var track_id=$(this).attr("data-url2");
			
		var table = $('.rpopularexample').DataTable({
            "processing": true,
            "serverSide": true,
            "limit":"5",
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
				"columns": [
            {
                "target":			'0',
				"className":      'details-control' ,
				"orderable":      false,
                "data":           null,
				'createdCell':  function (td, cellData, rowData, row, col) {
           			$(td).attr('data_id', rowData.id); 
        		},
                "defaultContent": ''
            },
			
				{ "data": "sno" },
                { "data": "title" },
                { "data": "completed" }
        ],
        "order": [[1, 'asc']]
        });
		// Add event listener for opening and closing details
    $('.rpopularexample tbody').on('click', 'td.details-control', function () {
		var val=$(this).attr("data_id");
		
		var tr = $(this).closest('tr');
		var row = table.row( tr );
 		if ( row.child.isShown() ) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
		}
        else {
			var APP_URL = {!! json_encode(url('/')) !!};
			var url_route = APP_URL+"/user/get-dashboard-user-courses-list";
			
			row.child('<table id="details3'+row.data().column1+'" class="table table-condensed table-hover"></table>').show();
			 
			
			  $(this).closest('tr').toggleClass('toggle');
			  if(!row.child.isShown()) return;
			  const detailsData = "";
			  $('#details3'+row.data().column1).DataTable({
			  sDom: 't',
				//data: detailsData,
				"ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ id:val,_token:"{{csrf_token()}}" }
                   },
				columns: [
					  
					    {title: 'S.No.', "data": "sno" },
						{title: 'Name', "data": "name" },
						{title: 'Emp. Code', "data": "empcode" },
						{title: 'Division', "data": "division" },
						{title: 'Functional Role', "data": "functionalrole" },
						{title: 'Designation', "data": "designation" },
						{title: 'State', "data": "state" }
				  	
				]
			  });
            // Open this row
			//row.child( format(row.data()) ).show();
			//row.child( childRows( table ) ).show();
            tr.addClass('shown');
        }
	} );
		
		} );	
		$("#rTopCourseModal").modal('show');
	});

</script>	
	
<script>
$(".dg_dashboard_liveuser").click(function () {

      var startdate='{{ $startdate }}';
		var enddate='{{ $enddate }}';
      	var functionalid='{{ $functionalroleid }}';
      	var divisionid='{{ $divisionid }}';
	    var stateid='{{ $stateid }}';
      	var designationid='{{ $designationid }}';
      	var userid='{{ $userid }}';

     

			var url_route = "";
          	var val=$(this).text();
            $("#modalliveuser").text('Total Login Users In Portal');
		    $("#modalliveuser_2").text('');
          	url_route=$(this).attr("data-url");

          	$('.activeuser').DataTable().destroy();
          	

        $('.activeuser').DataTable({
            "processing": true,
            "serverSide": true,
            "dom":"10",
            "searching":true,
            
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
            "columns": [
                { "data": "sno" },
                { "data": "fullname" },
                { "data": "designation" },
                { "data": "functional_role" },
                { "data": "division" },
                { "data": "total_courses" },
                { "data": "office_name"}
            ]	 

        });

        $("#TotalliveuserModal").modal('show');
    });
</script>
	
	

	
<script>
    function dg_dashboard_second_crt_user(element) {
      var APP_URL = {!! json_encode(url('/')) !!};
	  var url_route = APP_URL+"/user/get-dashboard-crt-user";

            var val=element.getAttribute("data_id");
            var name=element.getAttribute("id");
            $("#secondcategoryname").text(name);
            
            //url_route=$(this).attr("data-url");
 
            $('.crtuserlist').DataTable().destroy();
            

        $('.crtuserlist').DataTable({
            "processing": true,
            "serverSide": true,
            "limit":"5",
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ id:val,_token: "{{csrf_token()}}"}
                   },
            "columns": [
                { "data": "sno" },
                { "data": "name" },
                { "data": "empcode" },
                { "data": "division" },
                { "data": "functionalrole" },
                { "data": "designation" },
                { "data": "state" }
            ]  

        });

        $("#CoursesParticipantModal").modal('show');
    }
</script>
	
<script>
    function dg_dashboard_second_course(element) {
      var APP_URL = {!! json_encode(url('/')) !!};
	  var url_route = APP_URL+"/user/get-dashboard-category-courses";

            var val=element.getAttribute("data_id");
            var name=element.getAttribute("id");
            $("#secondcatname").text(name);
            //url_route=$(this).attr("data-url");
 
            $('.categoryCourses').DataTable().destroy();
            

        $('.categoryCourses').DataTable({
            "processing": true,
            "serverSide": true,
            "limit":"5",
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ id:val,_token: "{{csrf_token()}}"}
                   },
            "columns": [
                { "data": "sno" },
                { "data": "title" },
                { "data": "participants" }
            ]  

        });

        $("#CoursesModal").modal('show');
    }
</script>
	
<script>
    function dg_dashboard_second_user_course(element) {

    	var startdate='{{ $startdate }}';
      	var functionalid='';
      	var divisionid='';
	    var stateid='';
      	var designationid='';
      	var userid='';
      	var enddate='{{ $enddate }}';
      
	  var APP_URL = {!! json_encode(url('/')) !!};
	  var url_route = APP_URL+"/user/get-dashboard-user-courses";

            var val=element.getAttribute("data_id");
            var name=element.getAttribute("id");
            $(".secondusername").text(name);
            //url_route=$(this).attr("data-url");
 
            $('.couserUser').DataTable().destroy();
            

        $('.couserUser').DataTable({
            "processing": true,
            "serverSide": true,
            "limit":"5",
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,id:val,_token: "{{csrf_token()}}"}
                   },
            "columns": [
                { "data": "sno" },
                { "data": "title" },
				{ "data": "name" },
                { "data": "process" },
                { "data": "completed" },
                { "data": "notstart" }
            ]  

        });

        $("#UserCoursesModal").modal('show');
    }
</script>

<script>
$(document).ready(function(){
$("#accordion").on("hide.bs.collapse show.bs.collapse", e => {
  $(e.target)
    .prev()
    .find("i:last-child")
    .toggleClass("fa-minus fa-plus");
});
});
</script>

<script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtn1').click(function(){
          $(this).toggleClass('active');
          $('#ftrdiv1').slideToggle('slow');
        });  
      }); 
   </script>
<script type="text/javascript">
$(document).ready(function(){
         $('#ftrbtn2').click(function(){
        $(this).toggleClass('active');
        $('#ftrdiv2').slideToggle('slow');
  });  
    }); 
</script>
<script type="text/javascript">
$(document).ready(function(){
         $('#ftrbtn3').click(function(){
        $(this).toggleClass('active');
        $('#ftrdiv3').slideToggle('slow');
   });  
    }); 
   </script>
<script type="text/javascript">
$('.datepicker').datepicker({
});
</script>

	
<script>
$(function() {
  $('input[name="daterange"]').daterangepicker({
    opens: 'left'
  }, function(start, end, label) {
    
  });
});
</script>
<script>
$(function() {
  $('input[name="sdaterange"]').daterangepicker({
    opens: 'left'
  }, function(start, end, label) {
   
  });
});
</script>
<script>
$(function() {
  $('input[name="fdaterange"]').daterangepicker({
    opens: 'left'
  }, function(start, end, label) {
    
  });
});
</script>
<script>
      //var card = document.querySelector('.card');
      //card.addEventListener( 'click', function() {
        //card.classList.toggle('is-flipped');
      //});
      
      $(document).ready(function(){
         $('.coursesPanelArea .btnBox').click(function(){
           $(this).parents('.coursesPanelArea').find('.card5').toggleClass('is-flipped');
		   $(this).find('.fa-pie-chart').toggle();
		   $(this).find('.fa-table').toggle();
		  
         });  
      });
      
   </script>
<script type="text/javascript">
      $(document).ready(function(){
        $(".headerToggle").click(function(){
          $(".headerBars").slideToggle();
           $("i", this).toggleClass("fa fa-bars fa fa-times");
        });
      });
      function showforgetForm(){
          $('#forgetForm').attr('style','display:block');
          $('#loginForm').attr('style','display:none');
      }
      function showloginForm(){
          $('#loginForm').attr('style','display:block');
         $('#forgetForm').attr('style','display:none');
      }
      
   </script>
<script type="text/javascript">
      function showforgetForm(){
          $('#forgetForm').attr('style','display:block');
          $('#loginForm').attr('style','display:none');
      }
      function showloginForm(){
          $('#loginForm').attr('style','display:block');
          $('#forgetForm').attr('style','display:none');
      }
      
   </script>
<script>
      //carousel slider js
      $(document).ready(function() {
        $("#slider-1").owlCarousel({
          items : 3,
           itemsDesktopSmall : [1024, 2],
              itemsTablet : [768, 3],
              itemsTabletSmall : [640, 2],
              itemsMobile : [480, 1],
          lazyLoad : true,
          navigation : true,
          pagination : false,
          autoPlay : false
          });
          window.dispatchEvent(new Event('resize'));
           });
   </script>
<script>
      //carousel slider js
      $(document).ready(function() {
        $("#slider-2").owlCarousel({
          items : 3,
           itemsDesktopSmall : [1024, 2],
              itemsTablet : [768, 3],
              itemsTabletSmall : [640, 2],
              itemsMobile : [480, 1],
          lazyLoad : true,
          navigation : true,
          pagination : false,
          autoPlay : true
          });
          window.dispatchEvent(new Event('resize'));
           });
   </script>
<script>
      //carousel slider js
      $(document).ready(function() {
        $("#slider-3").owlCarousel({
          items : 3,
           itemsDesktopSmall : [1024, 2],
              itemsTablet : [768, 3],
              itemsTabletSmall : [640, 2],
              itemsMobile : [480, 1],
          lazyLoad : true,
          navigation : true,
          pagination : false,
          autoPlay : true
          });
          window.dispatchEvent(new Event('resize'));
           });
   </script>
   <script>
   $(function () {
  $('[data-toggle="tooltip"]').tooltip()
})
</script>
<script type="text/javascript">
      // Build the chart
Highcharts.chart('cartTrainingsInfochart1', {
    chart: {
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: 'Browser market shares in January, 2018'
    },
    tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: false
            },
            showInLegend: true
        }
    },
    series: [{
        name: 'Brands',
        colorByPoint: true,
        data: [{
            name: 'Chrome',
            y: 61.41,
            sliced: true,
            selected: true
        }, {
            name: 'Internet Explorer',
            y: 11.84
        }, {
            name: 'Firefox',
            y: 10.85
        }, {
            name: 'Edge',
            y: 4.67
        }, {
            name: 'Safari',
            y: 4.18
        }, {
            name: 'Other',
            y: 7.05
        }]
    }]
});
   </script>
<script>
      // Build the chart
      Highcharts.chart('cartTrainingsInfochart1', {
        
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
             verticalAlign: 'bottom',
			x:-15
          },
        plotOptions: {
            series: {
            depth: 35,
                  borderWidth: 2,
                  dataLabels: {
                      enabled: false,
                      format: '{point.y:.1f}%'
                  }
              },
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: ' Live ',
        innerSize: '20%',
          colorByPoint: true,
          data: [{
            name: 'CRT Trainings',
            y: {{$niclivetraining}},
            sliced: true,
           color: '#c01a24',
            selected: true
          }, {
            name: 'Live User',
          color: '#800080',
            y: {{$nicloginuser}}
          }, {
            name: 'Webinars',
           color: '#4bb949',
            y: 0
          },{
            name: 'Seminars',
           color: '#514494',
            y: {{$nicliveseminar}}
          }, {
            name: 'Executive Briefings',
           color: '#01aaad',
            y: {{$nicliveexecutive}}
          }, ]
        }]
      });
   </script>
<script>
      // Build the chart
      Highcharts.chart('cartTrainingsInfochart11', {
        
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom',
			x:-15
          },
        plotOptions: {
            series: {
            depth: 35,
                  borderWidth: 2,
                  dataLabels: {
                      enabled: false,
                      format: '{point.y:.1f}%'
                  }
              },
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: ' Live ',
        innerSize: '20%',
          colorByPoint: true,
          data: [{
            name: 'CRT Trainings',
            y: {{$niclivecrttrainingbystate}},
            sliced: true,
           color: '#c01a24',
            selected: true
          }, {
            name: 'Live User',
          color: '#800080',
            y: {{$nicloginuserstate}}
          }, {
            name: 'Webinars',
           color: '#4bb949',
            y: 0
          }, {
            name: 'Executive Briefings',
           color: '#01aaad',
            y: {{$nicliveexcutivetrainingbystate}},
          }, {
            name: 'Seminars',
           color: '#514494',
            y: {{$nicliveseminartrainingbystate}},
          }]
        }]
      });
   </script>
<script>
      // Build the chart
      Highcharts.chart('cartTrainingsInfochart12', {
        
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom',
			x:-15
          },
        plotOptions: {
            series: {
            depth: 35,
                  borderWidth: 2,
                  dataLabels: {
                      enabled: false,
                      format: '{point.y:.1f}%'
                  }
              },
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: ' Live ',
        innerSize: '20%',
          colorByPoint: true,
          data: [{
            name: 'CRT Trainings',
            y: {{$niclivetrainingrole}},
            sliced: true,
           color: '#c01a24',
            selected: true
          }, {
            name: 'Live User',
          color: '#800080',
            y: {{$nicloginuserrole}}
          }, {
            name: 'Webinars',
           color: '#4bb949',
            y: 0
          }, {
            name: 'Executive Briefings',
           color: '#01aaad',
            y: {{$nicliveexecutiverole}}
          }, {
            name: 'Seminars',
           color: '#514494',
            y: {{$nicliveseminarrole}}
          }]
        }]
      });
   </script>
<script>
      // Build the chart
      Highcharts.chart('cartTrainingsInfochart', {
        
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom'
          },
        plotOptions: {
            series: {
            depth: 35,
                  borderWidth: 2,
                  dataLabels: {
                      enabled: false,
                      format: '{point.y:.1f}%'
                  }
              },
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: ' CRT Trainings ',
        innerSize: '20%',
          colorByPoint: true,
          data: [/*{
            name: 'Live',
            y: 61.41,
            sliced: true,
           color: '#c01a24',
            selected: true
          },*/ {
            name: 'Completed       ',
          color: '#800080',
            y: {{$niccompletedtraining}}
          }, {
            name: 'Upcoming',
           color: '#ffb20f',
            y: {{$nicupcomingtraining}}
          }]
        }]
      });
   </script>
<!-- state and district -->
<script>
      // Build the chart
      Highcharts.chart('cartTrainingsInfochart-01', {
        
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom'
          },
        plotOptions: {
            series: {
            depth: 35,
                  borderWidth: 2,
                  dataLabels: {
                      enabled: false,
                      format: '{point.y:.1f}%'
                  }
              },
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: ' CRT Trainings ',
        innerSize: '20%',
          colorByPoint: true,
          data: [/*{
            name: 'Live',
            y: 61.41,
            sliced: true,
           color: '#c01a24',
            selected: true
          },*/ {
            name: 'Completed',
          color: '#800080',
            y: {{$niccompletedtrainingbystate}}
          }, {
            name: 'Upcoming',
           color: '#ffb20f',
            y: {{$nicupcomingtrainingbystate}}
          }]
        }]
      });
   </script>
<!-- ddepartment -->
<script>
      // Build the chart
      Highcharts.chart('cartTrainingsInfochart-02', {
        
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom'
          },
        plotOptions: {
            series: {
            depth: 35,
                  borderWidth: 2,
                  dataLabels: {
                      enabled: false,
                      format: '{point.y:.1f}%'
                  }
              },
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: ' CRT Trainings',
        innerSize: '20%',
          colorByPoint: true,
          data: [/*{
            name: 'Live',
            y: 61.41,
            sliced: true,
           color: '#c01a24',
            selected: true
          },*/ {
            name: 'Completed',
          color: '#800080',
            y: {{$niccompletedtrainingrole}}
          }, {
            name: 'Upcoming',
           color: '#ffb20f',
            y: {{$nicupcomingtrainingrole}}
          }]
        }]
      });
   </script>
<script>
      // Build the chart
      Highcharts.chart('E-LearningCoursesInfoChart', {
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom'
          },
        plotOptions: {
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: 'E-learning courses',
          colorByPoint: true,
          data: [{
            name: 'Total Courses',
          color: '#4dc4ff',
            y: {{$coursescount}},
            sliced: true,
            selected: true
          }, {
            name: 'Total Users',
          color: '#8bc94d',
            y: {{$nicetotaluser}}
          }, {
            name: 'Active Users',
          color: '#ffe548',
            y: {{$niceactiveuser}}
          }, {
            name: 'Most Popular',
          color: '#a16122',
            y: {{$nictopcoursecompleted}}
          }]
        }]
      });
   </script>
<!-- elearining for state and district -->
<script>
      // Build the chart
      Highcharts.chart('E-LearningCoursesInfoChart-01', {
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom'
          },
        plotOptions: {
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: 'E-learning courses',
          colorByPoint: true,
          data: [{
            name: 'Total Courses',
          color: '#4dc4ff',
            y: {{$coursescount}},
            sliced: true,
            selected: true
          }, {
            name: 'Total Users',
          color: '#8bc94d',
            y: {{$nicetotaluserstate}}
          }, {
            name: 'Active Users',
          color: '#ffe548',
            y: {{$niceactiveuserstate}}
          }, {
            name: 'Most Popular',
          color: '#a16122',
            y: {{$nictopcoursecompleted}}
          }]
        }]
      });
   </script>
<!-- elearning for department -->
<script>
      // Build the chart
      Highcharts.chart('E-LearningCoursesInfoChart-02', {
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom'
          },
        plotOptions: {
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: 'E-learning courses',
          colorByPoint: true,
          data: [{
            name: 'Total Courses',
          color: '#4dc4ff',
            y: {{$coursescountrole}},
            sliced: true,
            selected: true
          }, {
            name: 'Total Users',
          color: '#8bc94d',
            y: {{$nicetotaluserrole}}
          }, {
            name: 'Active Users',
          color: '#ffe548',
            y: {{$niceactiveuserrole}}
          }, {
            name: 'Most Popular',
          color: '#a16122',
            y: {{$nictopcoursecompletedrole}}
          }]
        }]
      });
   </script>
<script>
      // Build the chart
      Highcharts.chart('webinarsInfoChart', {
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom'
          },
        plotOptions: {
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: 'Webinars',
          colorByPoint: true,
          data: [/*{
            name: ' Live',
          color: '#8bc94d',
            y: 61.41,
            sliced: true,
            selected: true
          },*/ {
            name: ' Completed',
            color: '#a16122',
            y: 0
          }, {
            name: 'Upcoming',
          color: '#800080',
            y: 0
          }]
        }]
      });
   </script>
<!-- state and distict webinars-->
<script>
      // Build the chart
      Highcharts.chart('webinarsInfoChart-01', {
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom'
          },
        plotOptions: {
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: 'Webinars',
          colorByPoint: true,
          data: [/*{
            name: ' Live',
          color: '#8bc94d',
            y: 61.41,
            sliced: true,
            selected: true
          },*/ {
            name: ' Completed',
            color: '#a16122',
            y: 0
          }, {
            name: 'Upcoming',
          color: '#800080',
            y: 0
          }]
        }]
      });
   </script>
<script>
      // Build the chart
      Highcharts.chart('webinarsInfoChart-02', {
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom'
          },
        plotOptions: {
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: 'Webinars',
          colorByPoint: true,
          data: [/*{
            name: ' Live',
          color: '#8bc94d',
            y: 61.41,
            sliced: true,
            selected: true
          },*/ {
            name: ' Completed',
            color: '#a16122',
            y: 0
          }, {
            name: 'Upcoming',
          color: '#800080',
            y: 0
          }]
        }]
      });
   </script>
<script>
      // Build the chart
      Highcharts.chart('executiveBriefingsInfoChart', {
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom'
          },
        plotOptions: {
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: 'Executive Briefings ',
          colorByPoint: true,
          data: [/*{
            name: ' Live',
          color: '#0d88b6',
            y: 61.41,
            sliced: true,
            selected: true
          },*/ {
            name: ' Completed',
            color: '#97460b',
            y: {{$niccompletedexecutive}}
          }, {
            name: 'Upcoming',
          color: '#8e9521',
            y: {{$nicupcomingexecutive}}
          }]
        }]
      });
   </script>
<!-- state and distinct -->
<script>
      // Build the chart
      Highcharts.chart('executiveBriefingsInfoChart-01', {
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom'
          },
        plotOptions: {
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: 'Executive Briefings ',
          colorByPoint: true,
          data: [/*{
            name: ' Live',
          color: '#0d88b6',
            y: 61.41,
            sliced: true,
            selected: true
          },*/ {
            name: ' Completed',
            color: '#97460b',
            y: {{$niccompletedexecutivebystate}}
          }, {
            name: 'Upcoming',
          color: '#8e9521',
            y: {{$nicupcomingexecutivebystate}}
          }]
        }]
      });
   </script>
<!-- department -->
<!-- state and distinct -->
<script>
      // Build the chart
      Highcharts.chart('executiveBriefingsInfoChart-02', {
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom'
          },
        plotOptions: {
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: 'Executive Briefings',
          colorByPoint: true,
          data: [/*{
            name: ' Live',
          color: '#0d88b6',
            y: 61.41,
            sliced: true,
            selected: true
          },*/ {
            name: ' Completed',
            color: '#97460b',
            y: {{$niccompletedexecutiverole}}
          }, {
            name: 'Upcoming',
          color: '#8e9521',
            y: {{$nicupcomingexecutiverole}}
          }]
        }]
      });
   </script>
<script>
      // Build the chart
      Highcharts.chart('seminarsInfoChart', {
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom'
          },
        plotOptions: {
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: 'Seminars',
          colorByPoint: true,
          data: [/*{
            name: ' Live',
          color: '#ea4c3a',
            y: 61.41,
            sliced: true,
            selected: true
          },*/ {
            name: ' Completed',
            color: '#385dc0',
            y: {{$niccompletedseminar}}
          }, {
            name: 'Upcoming',
          color: '#800080',
            y: {{$nicupcomingseminar}}
          }]
        }]
      });
   </script>
<script>
      // Build the chart
      Highcharts.chart('seminarsInfoChart-01', {
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom'
          },
        plotOptions: {
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: 'Seminars',
          colorByPoint: true,
          data: [/*{
            name: ' Live',
          color: '#ea4c3a',
            y: 61.41,
            sliced: true,
            selected: true
          },*/ {
            name: ' Completed',
            color: '#385dc0',
            y: {{$niccompletedseminarbystate}}
          }, {
            name: 'Upcoming',
          color: '#800080',
            y: {{$nicupcomingseminarbystate}}
          }]
        }]
      });
   </script>
<script>
      // Build the chart
      Highcharts.chart('seminarsInfoChart-02', {
        chart: {
          plotBackgroundColor: null,
          plotBorderWidth: null,
          plotShadow: false,
          type: 'pie'
        },
        title: {
          //text: 'Browser market shares in January, 2018'
        },
        tooltip: {
          //pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
           legend: {
            enabled: true,
            align: 'left',
            verticalAlign: 'bottom'
          },
        plotOptions: {
          pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
              enabled: false
            },
            showInLegend: true
          }
        },
        series: [{
          name: 'Seminars',
          colorByPoint: true,
          data: [/*{
            name: ' Live',
          color: '#ea4c3a',
            y: 61.41,
            sliced: true,
            selected: true
          },*/ {
            name: ' Completed',
            color: '#385dc0',
            y: {{$niccompletedseminarrole}}
          }, {
            name: 'Upcoming',
          color: '#800080',
            y: {{$nicupcomingseminarrole}}
          }]
        }]
      });
   </script>
<script type="text/javascript">
   var course_designation = <?php echo $course_designation ?>;
   var course_totalcrtuser = <?php echo $course_totalcrtuser ?>;
   var course_total_ex_user = <?php echo $course_total_ex_user ?>;
   var course_seminar = <?php echo $course_seminar ?>;
   var course_webinar = <?php echo $course_webinar ?>;
   var course_training = <?php echo $course_training ?>;
   
   
    Highcharts.chart('AllindiafigureBarChart', {
    chart: {
        type: 'bar',
        /*options3d: {
            enabled: true,
            alpha: 15,
            beta: 0,
            viewDistance: 0,
            depth: -10
        }*/
    },
    title: {
        text: ''
    },
    subtitle: {
        text: ''
    },
    xAxis: {
        categories: course_designation,
        title: {
            text: null
        }
    },
    yAxis: {
        min: 0,
        title: {
            text: 'Count',
            align: 'high'
        },
        labels: {
            overflow: 'justify'
        }
    },
    tooltip: {
        valueSuffix: ' Count'
    },
    plotOptions: {
    column: {
            stacking: 'normal',
            depth: 10
        },
        bar: {
            dataLabels: {
                enabled: true
            }
        }
    },
    legend: {
        layout: 'vertical',
        align: 'right',
        verticalAlign: 'top',
        x: -40,
        y: 10,
        borderWidth: 1,
        backgroundColor:
            Highcharts.defaultOptions.legend.backgroundColor || '#FFFFFF',
        shadow: true
    },
    credits: {
        enabled: false
    },
    series: [{
        name: 'CRT Trainings',
         color: '#800080',
        data: course_totalcrtuser
    },  {
        name: 'E-learning courses',
         color: '#8bc94d',
        data: course_training
    },
     {
        name: 'Webinars',
         color: '#0d88b6',
        data: course_webinar
    },
    {
        name: 'Executive Briefings',
         color: '#a16122',
        data: course_total_ex_user
    },
    {
        name: 'Seminars',
         color: '#d93e7a',
        data: course_seminar
    }
    ]
});
   </script>
<script type="text/javascript">
     var course_designation_state = <?php echo $course_designation_state ?>;
   var course_totalcrtuser_state = <?php echo $course_totalcrtuser_state ?>;
   var course_total_ex_user_state = <?php echo $course_total_ex_user_state ?>;
   var course_seminar_state = <?php echo $course_seminar_state ?>;
   var course_webinar_state = <?php echo $course_webinar_state ?>;
   var course_training_state = <?php echo $course_training_state ?>;
   
    Highcharts.chart('AllindiafigureBarChart2', {
    chart: {
        type: 'bar',
        /*options3d: {
            enabled: true,
            alpha: 15,
            beta: 0,
            viewDistance: 0,
            depth: -10
        }*/
    },
    title: {
        text: ''
    },
    subtitle: {
        text: ''
    },
    xAxis: {
        categories: course_designation_state,
        title: {
            text: null
        }
    },
    yAxis: {
        min: 0,
        title: {
            text: 'Count',
            align: 'high'
        },
        labels: {
            overflow: 'justify'
        }
    },
    tooltip: {
        valueSuffix: ' Count'
    },
    plotOptions: {
    column: {
            stacking: 'normal',
            depth: 10
        },
        bar: {
            dataLabels: {
                enabled: true
            }
        }
    },
    legend: {
        layout: 'vertical',
        align: 'right',
        verticalAlign: 'top',
        x: -40,
        y: 10,
        borderWidth: 1,
        backgroundColor:
            Highcharts.defaultOptions.legend.backgroundColor || '#FFFFFF',
        shadow: true
    },
    credits: {
        enabled: false
    },
    series: [{
        name: 'CRT Trainings',
         color: '#800080',
        data: course_totalcrtuser_state
    },  {
        name: 'E-learning courses',
         color: '#8bc94d',
        data: course_training_state
    },
     {
        name: 'Webinars',
         color: '#0d88b6',
        data: course_webinar_state
    },
    {
        name: 'Executive Briefings',
         color: '#a16122',
        data: course_total_ex_user_state
    },
    {
        name: 'Seminars',
         color: '#d93e7a',
        data: course_seminar_state
    }
    ]
});
   </script>
<script type="text/javascript">
   var course_functionalrole = <?php echo $functionalrole_list ?>;
   var course_totalcrtuser_functionalrole = <?php echo $functionalrole_course_totalcrtuser ?>;
   var course_total_ex_user_functionalrole = <?php echo $functionalrole_course_total_ex_user ?>;
   var course_seminar_functionalrole = <?php echo $functionalrole_course_seminar ?>;
   var course_webinar_functionalrole = <?php echo $functionalrole_course_webinar ?>;
   var course_training_functionalrole = <?php echo $functionalrole_course_training ?>;
    Highcharts.chart('AllindiafigureBarChart3', {
    chart: {
        type: 'bar',
        /*options3d: {
            enabled: true,
            alpha: 15,
            beta: 0,
            viewDistance: 0,
            depth: -10
        }*/
    },
    title: {
        text: ''
    },
    subtitle: {
        text: ''
    },
    xAxis: {
        categories: course_functionalrole,
        title: {
            text: null
        }
    },
    yAxis: {
        min: 0,
        title: {
            text: 'Count',
            align: 'high'
        },
        labels: {
            overflow: 'justify'
        }
    },
    tooltip: {
        valueSuffix: ' Count'
    },
    plotOptions: {
    column: {
            stacking: 'normal',
            depth: 10
        },
        bar: {
            dataLabels: {
                enabled: true
            }
        }
    },
    legend: {
        layout: 'vertical',
        align: 'right',
        verticalAlign: 'top',
        x: -40,
        y: 10,
        borderWidth: 1,
        backgroundColor:
            Highcharts.defaultOptions.legend.backgroundColor || '#FFFFFF',
        shadow: true
    },
    credits: {
        enabled: false
    },
    series: [{
        name: 'CRT Trainings',
         color: '#800080',
        data: course_totalcrtuser_functionalrole
    },  {
        name: 'E-learning courses',
         color: '#8bc94d',
        data: course_training_functionalrole
    },
     {
        name: 'Webinars',
         color: '#0d88b6',
        data: course_webinar_functionalrole
    },
    {
        name: 'Executive Briefings',
         color: '#a16122',
        data: course_total_ex_user_functionalrole
    },
    {
        name: 'Seminars',
         color: '#d93e7a',
        data: course_seminar_functionalrole
    }
    ]
});
   </script>

<script type="text/javascript">
$(document).ready(function() {
var divisionID = "";
var functionalroleID="";
var stateID="";
var designationID="";
			
	 $('.designation_ids').on('change', function() {
	  		designationID = $(this).val();
		 	divisionID = $(".division_id").val();
		    functionalroleID = $(".functionalrole_id").val();
		 	stateID = $(".state_id").val();
		 //alert(designationID);
	  		if(divisionID==""){
				divisionID="0";
			}else{
				divisionID=divisionID;
			}
		 	if(functionalroleID==""){
				functionalroleID="0";
			}else{
				functionalroleID=functionalroleID;
			}
		 	if(stateID==""){
				stateID="0";
			}else{
				stateID=stateID;
			}
		 	if(designationID==""){
				designationID="0";
			}else{
				designationID=designationID;
			}
		    
            if(designationID) {
                $.ajax({
                    url: 'designation-ajax/'+designationID+"/"+functionalroleID+"/"+stateID+"/"+divisionID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id"]');
						$.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                            $('select[name="user_id"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                        });
                        });

                    }
                });
            }else{
                $('select[name="user_id"]').empty();
            }
        });
});
</script>
<script type="text/javascript">
$(document).ready(function() {
var divisionID = "";
var functionalroleID="";
var stateID="";
var designationID="";
	
	 $('.state_id').on('change', function() {
	  		stateID = $(this).val();
		 	divisionID = $(".division_id").val();
		    functionalroleID = $(".functionalrole_id").val();
		 	designationID = $(".designation_ids").val();
	  		if(divisionID==""){
				divisionID="0";
			}else{
				divisionID=divisionID;
			}
		 	if(functionalroleID==""){
				functionalroleID="0";
			}else{
				functionalroleID=functionalroleID;
			}
		 	if(stateID==""){
				stateID="0";
			}else{
				stateID=stateID;
			}
		 	if(designationID==""){
				designationID="0";
			}else{
				designationID=designationID;
			}
		    
            if(stateID) {
                $.ajax({
                    url: 'state-ajax/'+stateID+"/"+functionalroleID+"/"+divisionID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id"]').empty();
						$('select[name="functionalrole_id"]').empty();
						$('select[name="division_id"]').empty();
						$('select[name="designation_id"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id"]');
						$("<option value=''>Select Functional Role</option>").appendTo('select[name="functionalrole_id"]');
						$("<option value=''>Select Division</option>").appendTo('select[name="division_id"]');
						$("<option value=''>Select Designation</option>").appendTo('select[name="designation_id"]');
						$.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
								if(stdkey=="user"){
									$('select[name="user_id"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
								}if(stdkey=="nicfunctionalrole"){
									$('select[name="functionalrole_id"]').append('<option value="'+ val.id +'">'+ val.role_name +'</option>');
								}if(stdkey=="nicdivision"){
									$('select[name="division_id"]').append('<option value="'+ val.id +'">'+ val.department_name +'</option>');
								}if(stdkey=="nicdesignation"){
									$('select[name="designation_id"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
								}
                            	
                        	});
                        });

                    }
                });
            }else{
                $('select[name="user_id"]').empty();
				$('select[name="functionalrole_id"]').empty();
				$('select[name="division_id"]').empty();
				$('select[name="designation_id"]').empty();
            }
        });
});
</script>
<script type="text/javascript">
$(document).ready(function() {
var divisionID = "";
var functionalroleID="";
var stateID="";
var designationID="";
	
	 $('.functionalrole_id').on('change', function() {
	  		divisionID = $(".division_id").val();
		 	functionalroleID = $(this).val();
		 	stateID = $(".state_id").val();
		 	designationID = $(".designation_ids").val();
		 
	  		if(divisionID==""){
				divisionID="0";
			}else{
				divisionID=divisionID;
			}
		 	if(functionalroleID==""){
				functionalroleID="0";
			}else{
				functionalroleID=functionalroleID;
			}
		 	if(stateID==""){
				stateID="0";
			}else{
				stateID=stateID;
			}
		 	if(designationID==""){
				designationID="0";
			}else{
				designationID=designationID;
			}
		    
            if(functionalroleID) {
                $.ajax({
                    url: 'functionalrole-ajax/'+functionalroleID+"/"+divisionID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id"]').empty();
						$('select[name="division_id"]').empty();
						$('select[name="designation_id"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id"]');
						$("<option value=''>Select Division</option>").appendTo('select[name="division_id"]');
						$("<option value=''>Select Designation</option>").appendTo('select[name="designation_id"]');
						$.each(data, function(stdkey1, stdValue1) {
							$.each(stdValue1, function(key, val1) {
								
								if(stdkey1=="nicdivision"){
									$('select[name="division_id"]').append('<option value="'+ val1.divid +'">'+ val1.department_name +'</option>');
								}if(stdkey1=="nicdesignation"){
									$('select[name="designation_id"]').append('<option value="'+ val1.did +'">'+ val1.designation +'</option>');
								}if(stdkey1=="users"){
									
									$('select[name="user_id"]').append('<option value="'+ val1.id +'">'+ val1.first_name +'</option>');
								}
                            	
                        	});
                        

						});
					}	
              }); 
            }else{
                $('select[name="user_id"]').empty();
				$('select[name="division_id"]').empty();
				$('select[name="designation_id"]').empty();
            }
        });
});
</script>
<script type="text/javascript">
$(document).ready(function() {
var divisionID = "";
var functionalroleID="";
var stateID="";
var designationID="";
	
	 $('.division_id').on('change', function() {
	  		divisionID = $(this).val();
		    functionalroleID = $(".functionalrole_id").val();
		 	stateID = $(".state_id").val();
		 	designationID = $(".designation_ids").val();
		 
		 	if(divisionID==""){
				divisionID="0";
			}else{
				divisionID=divisionID;
			}
		 	if(functionalroleID==""){
				functionalroleID="0";
			}else{
				functionalroleID=functionalroleID;
			}
		 	if(stateID==""){
				stateID="0";
			}else{
				stateID=stateID;
			}
		 	if(designationID==""){
				designationID="0";
			}else{
				designationID=designationID;
			}
		    
            if(divisionID) {
                $.ajax({
                    url: 'division-ajax/'+divisionID+"/"+functionalroleID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id"]').empty();
						$('select[name="designation_id"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id"]');
						$("<option value=''>Select Designation</option>").appendTo('select[name="designation_id"]');
						$.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
								if(stdkey=="user"){
									$('select[name="user_id"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
								}if(stdkey=="nicdesignation"){
									$('select[name="designation_id"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
								}
							});
                        });

                    }
                });
            }else{
                $('select[name="user_id"]').empty();
				$('select[name="designation_id"]').empty();
            }
        });
});
</script>

<script type="text/javascript">
$(document).ready(function() {
var sdivisionID = "";
var sfunctionalroleID="";
var sstateID="";
var sdesignationID="";
	
	 $('.sdesignation_ids').on('change', function() {
	  		sdesignationID = $(this).val();
		 	sdivisionID = $(".sdivision_id").val();
		    sfunctionalroleID = $(".sfunctionalrole_id").val();
		 	sstateID = $(".sstate_id").val();
		 
	  		if(sdivisionID==""){
				sdivisionID="0";
			}else{
				sdivisionID=sdivisionID;
			}
		 	if(sfunctionalroleID==""){
				sfunctionalroleID="0";
			}else{
				sfunctionalroleID=sfunctionalroleID;
			}
		 	if(sstateID==""){
				sstateID="0";
			}else{
				sstateID=sstateID;
			}
		 	if(sdesignationID==""){
				sdesignationID="0";
			}else{
				sdesignationID=sdesignationID;
			}
		    
            if(sdesignationID) {
                $.ajax({
                    url: 'sdesignation-ajax/'+sdesignationID+"/"+sfunctionalroleID+"/"+sstateID+"/"+sdivisionID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="suser_id"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="suser_id"]');
						$.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                            $('select[name="suser_id"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                        });
                        });

                    }
                });
            }else{
                $('select[name="suser_id"]').empty();
            }
        });
});
</script>
<script type="text/javascript">
$(document).ready(function() {
var sdivisionID = "";
var sfunctionalroleID="";
var sstateID="";
var sdesignationID="";
	
	 $('.sstate_id').on('change', function() {
	  		sstateID = $(this).val();
		 	sdivisionID = $(".sdivision_id").val();
		    sfunctionalroleID = $(".sfunctionalrole_id").val();
		 	sdesignationID = $(".sdesignation_ids").val();
	  		if(sdivisionID==""){
				sdivisionID="0";
			}else{
				sdivisionID=sdivisionID;
			}
		 	if(sfunctionalroleID==""){
				sfunctionalroleID="0";
			}else{
				sfunctionalroleID=sfunctionalroleID;
			}
		 	if(sstateID==""){
				sstateID="0";
			}else{
				sstateID=sstateID;
			}
		 	if(sdesignationID==""){
				sdesignationID="0";
			}else{
				sdesignationID=sdesignationID;
			}
		    
            if(sstateID) {
                $.ajax({
                    url: 'sstate-ajax/'+sstateID+"/"+sfunctionalroleID+"/"+sdivisionID+"/"+sdesignationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="suser_id"]').empty();
						$('select[name="sfunctionalrole_id"]').empty();
						$('select[name="sdivision_id"]').empty();
						$('select[name="sdesignation_id"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="suser_id"]');
						$("<option value=''>Select Functional Role</option>").appendTo('select[name="sfunctionalrole_id"]');
						$("<option value=''>Select Division</option>").appendTo('select[name="sdivision_id"]');
						$("<option value=''>Select Designation</option>").appendTo('select[name="sdesignation_id"]');
						$.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
								if(stdkey=="suser"){
									$('select[name="suser_id"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
								}if(stdkey=="snicfunctionalrole"){
									$('select[name="sfunctionalrole_id"]').append('<option value="'+ val.id +'">'+ val.role_name +'</option>');
								}if(stdkey=="snicdivision"){
									$('select[name="sdivision_id"]').append('<option value="'+ val.id +'">'+ val.department_name +'</option>');
								}if(stdkey=="snicdesignation"){
									$('select[name="sdesignation_id"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
								}
                            	
                        	});
                        });

                    }
                });
            }else{
                $('select[name="suser_id"]').empty();
				$('select[name="sfunctionalrole_id"]').empty();
				$('select[name="sdivision_id"]').empty();
				$('select[name="sdesignation_id"]').empty();
            }
        });
});
</script>
<script type="text/javascript">
$(document).ready(function() {
var sdivisionID = "";
var sfunctionalroleID="";
var sstateID="";
var sdesignationID="";
	
	 $('.sfunctionalrole_id').on('change', function() {
	  		sdivisionID = $(".sdivision_id").val();
		 	sfunctionalroleID = $(this).val();
		 	sstateID = $(".sstate_id").val();
		 	sdesignationID = $(".sdesignation_ids").val();
		 
	  		if(sdivisionID==""){
				sdivisionID="0";
			}else{
				sdivisionID=sdivisionID;
			}
		 	if(sfunctionalroleID==""){
				sfunctionalroleID="0";
			}else{
				sfunctionalroleID=sfunctionalroleID;
			}
		 	if(sstateID==""){
				sstateID="0";
			}else{
				sstateID=sstateID;
			}
		 	if(sdesignationID==""){
				sdesignationID="0";
			}else{
				sdesignationID=sdesignationID;
			}
		    
            if(sfunctionalroleID) {
                $.ajax({
                    url: 'sfunctionalrole-ajax/'+sfunctionalroleID+"/"+sdivisionID+"/"+sstateID+"/"+sdesignationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="suser_id"]').empty();
						$('select[name="sdivision_id"]').empty();
						$('select[name="sdesignation_id"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="suser_id"]');
						$("<option value=''>Select Division</option>").appendTo('select[name="sdivision_id"]');
						$("<option value=''>Select Designation</option>").appendTo('select[name="sdesignation_id"]');
						$.each(data, function(stdkey1, stdValue1) {
							$.each(stdValue1, function(key, val1) {
								
								if(stdkey1=="snicdivision"){
									$('select[name="sdivision_id"]').append('<option value="'+ val1.divid +'">'+ val1.department_name +'</option>');
								}if(stdkey1=="snicdesignation"){
									$('select[name="sdesignation_id"]').append('<option value="'+ val1.did +'">'+ val1.designation +'</option>');
								}if(stdkey1=="susers"){
									
									$('select[name="suser_id"]').append('<option value="'+ val1.id +'">'+ val1.first_name +'</option>');
								}
                            	
                        	});
                        

						});
					}	
              }); 
            }else{
                $('select[name="suser_id"]').empty();
				$('select[name="sdivision_id"]').empty();
				$('select[name="sdesignation_id"]').empty();
            }
        });
});
</script>
<script type="text/javascript">
$(document).ready(function() {
var sdivisionID = "";
var sfunctionalroleID="";
var sstateID="";
var sdesignationID="";
	
	 $('.sdivision_id').on('change', function() {
	  		sdivisionID = $(this).val();
		    sfunctionalroleID = $(".sfunctionalrole_id").val();
		 	sstateID = $(".sstate_id").val();
		 	sdesignationID = $(".sdesignation_ids").val();
		 
		 	if(sdivisionID==""){
				sdivisionID="0";
			}else{
				sdivisionID=sdivisionID;
			}
		 	if(sfunctionalroleID==""){
				sfunctionalroleID="0";
			}else{
				sfunctionalroleID=sfunctionalroleID;
			}
		 	if(sstateID==""){
				sstateID="0";
			}else{
				sstateID=sstateID;
			}
		 	if(sdesignationID==""){
				sdesignationID="0";
			}else{
				sdesignationID=sdesignationID;
			}
		    
            if(sdivisionID) {
                $.ajax({
                    url: 'sdivision-ajax/'+sdivisionID+"/"+sfunctionalroleID+"/"+sstateID+"/"+sdesignationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="suser_id"]').empty();
						$('select[name="sdesignation_id"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="suser_id"]');
						$("<option value=''>Select Designation</option>").appendTo('select[name="sdesignation_id"]');
						$.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
								if(stdkey=="suser"){
									$('select[name="suser_id"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
								}if(stdkey=="snicdesignation"){
									$('select[name="sdesignation_id"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
								}
							});
                        });

                    }
                });
            }else{
                $('select[name="suser_id"]').empty();
				$('select[name="sdesignation_id"]').empty();
            }
        });
});
</script>
	

<!-- State wise fileter -->


	
	</body>
</html>