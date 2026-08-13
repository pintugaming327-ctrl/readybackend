@include('backend.header-dashboard')
<!--./header Section-->
<div class="Role_Dashboard">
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
               @if (session('error'))
                    <div class="alert alert-danger alert-block">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <?php $error = DB::table('error')->where('type','bug')->get(); ?>
                        {{ $error[0]->msg }}
                    </div>
                    @endif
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
                            @if(base64_encode($states->id)==base64_encode($stateid))
                            <option value="{{base64_encode($states->id)}}" selected>{{$states->state}}</option>
                            @else
                            <option value="{{base64_encode($states->id)}}">{{$states->state}}</option>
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
                            @if(base64_encode($role->id)==base64_encode($functionalroleid))
                            <option value="{{base64_encode($role->id)}}" selected>{{$role->role_name}}</option>
                            @else
                            <option value="{{base64_encode($role->id)}}">{{$role->role_name}}</option>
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
                            @if(base64_encode($division->id)==$divisionid))
                            <option value="{{base64_encode($division->id)}}" selected>{{$division->department_name}}</option>
                            @else
                            <option value="{{base64_encode($division->id)}}">{{$division->department_name}}</option>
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
                            @if(base64_encode($designation->id)==base64_encode($designationid))
                            <option value="{{base64_encode($designation->id)}}" selected>{{$designation->designation}} </option>
                            @else
                            <option value="{{base64_encode($designation->id)}}">{{$designation->designation}}</option>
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
                            @if(base64_encode($user->id)==base64_encode($userid))
                            <option value="{{base64_encode($user->id)}}" selected>{{$user->emp_code}} || {{$user->first_name}} {{$user->last_name}}</option>
                            @else
                            <option value="{{base64_encode($user->id)}}">{{$user->emp_code}} || {{$user->first_name}} {{$user->last_name}}</option>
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
                   @csrf
                  <!--/01--> 
                  <!--/01-->
                  <div class="box-Ar vMiddle">
                    <button type="submit" class="btn  btn-danger">Go</button>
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
                    <h4 class="counter">Live Events</h4>
                    <h2 class="count"> <?php echo $val=$niclivetraining + $nicliveexecutive + $nicliveseminar; ?></h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="cartTrainingsInfochart1" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                               
                                <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_live_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>  CRT Trainings</a></td>
                              <td class="text-right"><span>{{$niclivetraining}}</span></td>
                            </tr>
                            
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i>  Webinars</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_live_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>  Executive Briefings</a></td>
                              <td class="text-right"><span>{{$nicliveexecutive}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_live_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>  Seminars</a></td>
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
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="cartTrainingsInfochart" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_total_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Trainings</a></td>
                              <td class="text-right"><span>{{$nictotaltraining}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed Trainings</a></td>
                              <td class="text-right"><span>{{$niccompletedtraining}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_upcoming_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming Trainings</a></td>
                              <td class="text-right"><span>{{$nicupcomingtraining}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_online_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Online Trainings</a></td>
                              <td class="text-right"><span>{{$niconlinetraining}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_classroom_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Classroom Trainings</a></td>
                              <td class="text-right"><span>{{$nicclassroomtraining}}</span></td>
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
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="E-LearningCoursesInfoChart" class="chartArea" style="width:330px;height:330px"></div>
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
                              <td><a href="javascript:void(0);" class="dg_dashboard_topcourse" data-url="{{route('admin.dashboard_dashboard_topcourses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Most Popular Courses</a></td>
                              <td class="text-right"><span>{{$nictopcoursecompleted}}</span></td>
                            </tr>
                              <tr>
                              <td><a href="javascript:void(0);" class="dg_dashboard_topperformance" data-url="{{route('admin.dashboard_dashboard_topperformers.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Top Performers </a></td>
                              <td class="text-right"><span>{{$nictopperformer}}</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Live Users</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Courses Accessed </td>
                              <td class="text-right"><span>{{$coursesaccessedby}}</span></td>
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
              <!--./02--> 
              <div class="col-md-12"> 
                    <!--chart-->
                    <div class="coursesPanelArea panelAreaColorBox-6">
                        <div class="colorBoxArea">
                          <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/niche.png')}}" /></div>
                            <h4 class="counter">Niche Area</h4>
                            <h2 class="count"> {{$totalnichearea}}</h2>
                        </div>
                        <div class="scene scene--card">
                          <div class="card5"> 
                              <div class="card__face card__face--front highcharts-figure">
                                <div id="nichearea" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--back"> 
                                <div class="coursesTableArea colorTableArea-1">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td><a href="javascript:void(0);" class="dg_dashboard_niche_course" data-url="{{route('admin.admin_dashboard_dashboard_niche_courses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Area</a></td>
                                        <td class="text-right"><span>{{$totalnichearea}}</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" class="dg_dashboard_niche_total_course" data-url="{{route('admin.subcategory_niche_courses_list.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Courses</a></td>
                                        <td class="text-right"><span>{{$totalnicheareacoursescount}}</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" class="dg_dashboard_niche_total_user" data-url="{{route('admin.subcategory_niche_user_list.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Trained Users</a></td>
                                        <td class="text-right"><span>{{$totalnicheareausercountlist}}</span></td>
                                      </tr>
                                    </table>
                                </div>
                              </div>

                          </div>

                          
                          
                        </div>
                        <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div>

                    </div>
                  </div> 
                  <div class="col-md-12"> 
                    <!--chart-->
                    <div class="coursesPanelArea panelAreaColorBox-7">
                        <div class="colorBoxArea">
                          <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/test.png')}}" /></div>
                            <h4 class="counter">Tests</h4>
                            <h2 class="count"> 0</h2>
                        </div>
                        <div class="scene scene--card">
                          <div class="card5"> 
                              <div class="card__face card__face--front highcharts-figure">
                                <div id="test" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--back"> 
                                <div class="coursesTableArea colorTableArea-1">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Total </td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Total Participants</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Best Performers</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    </table>
                                </div>
                              </div>

                          </div>

                          
                          
                        </div>
                        <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div>

                    </div>
                  </div> 

                  <div class="col-md-12"> 
                    <!--chart-->
                    <div class="coursesPanelArea panelAreaColorBox-8">
                        <div class="colorBoxArea">
                          <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/quiz.png')}}" /></div>
                            <h4 class="counter">Tech Quiz</h4>
                            <h2 class="count"> 0</h2>
                        </div>
                        <div class="scene scene--card">
                          <div class="card5"> 
                              <div class="card__face card__face--front highcharts-figure">
                                <div id="techquiz" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--back"> 
                                <div class="coursesTableArea colorTableArea-1">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Total</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Total Courses</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Best Performers</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    </table>
                                </div>
                              </div>

                          </div>

                          
                          
                        </div>
                        <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div>

                    </div>
                  </div> 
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
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="webinarsInfoChart" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Total</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Presented </td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Upcoming </td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Technology Area</td>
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
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="executiveBriefingsInfoChart" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_total_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total</a></td>
                              <td class="text-right"><span>{{$nictotalexecutive}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed</a></td>
                              <td class="text-right"><span>{{$niccompletedexecutive}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_upcoming_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming </a></td>
                              <td class="text-right"><span>{{$nicupcomingexecutive}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_online_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Online</a></td>
                              <td class="text-right"><span>{{$niconlineexecutive}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_classroom_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Classroom</a></td>
                              <td class="text-right"><span>{{$nicclassroomexecutive}}</span></td>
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
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="seminarsInfoChart" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_total_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total</a></td>
                              <td class="text-right"><span>{{$nictotalseminar}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Organised </a></td>
                              <td class="text-right"><span>{{$niccompletedseminar}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_upcoming_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming </a></td>
                              <td class="text-right"><span>{{$nicupcomingseminar}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_online_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Online </a></td>
                              <td class="text-right"><span>{{$niconlineseminar}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_classroom_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Classroom</a></td>
                              <td class="text-right"><span>{{$nicclassroomseminar}}</span></td>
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
          
        </div>
      </div>
      <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
        <div class="container">
          <div class="col-md-12">
            @if (session('error'))
                    <div class="alert alert-danger alert-block">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <?php $error = DB::table('error')->where('type','bug')->get(); ?>
                        {{ $error[0]->msg }}
                    </div>
                    @endif
            <button class="Fltrbtn" title="Filter" id="ftrbtn2" style="margin-top: 17px;"><i class="fa fa-filter"></i></button>
              <form method="get" action="filter-dashboard" > 
            <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdiv2">
              <div class="row">
                  <!--/01-->
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select State">
                        <select class="form-control sstate_id" name="sstate_id">
                            <option value="">Please Select</option>
                            @foreach($snicstates as $states)
                            @if(base64_encode($states->id)==base64_encode($sstateid))
                            <option value="{{base64_encode($states->id)}}" selected>{{$states->state}}</option>
                            @else
                            <option value="{{base64_encode($states->id)}}">{{$states->state}}</option>
                            @endif
                            @endforeach
                        </select>
                     
                    </div>
                  </div>
                  <!--/01--> 
                    <div class="col vMiddle">
                  <select class="form-control sfunctionalrole_id"  name="sfunctionalrole_id">
                    <option value="">Select Functional Role</option>
                        @foreach($snicfunctionalrole as $role)
                            @if(base64_encode($role->id)==base64_encode($sfunctionalroleid))
                            <option value="{{base64_encode($role->id)}}" selected>{{$role->role_name}}</option>
                            @else
                            <option value="{{base64_encode($role->id)}}">{{$role->role_name}}</option>
                            @endif
                        @endforeach
                  </select>
                </div>
                  <!--/01-->
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Division">
                      <select class="form-control sdivision_id" name="sdivision_id">
                             <option value="">Select Division</option>
                        @foreach($snicdivision as $division)
                            @if(base64_encode($division->id)==base64_encode($sdivisionid))
                            <option value="{{base64_encode($division->id)}}" selected>{{$division->department_name}}</option>
                            @else
                            <option value="{{base64_encode($division->id)}}">{{$division->department_name}}</option>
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
                        @foreach($snicdesignation as $designation)
                            @if(base64_encode($designation->id)==base64_encode($sdesignationid))
                            <option value="{{base64_encode($designation->id)}}" selected>{{$designation->designation}} </option>
                            @else
                            <option value="{{base64_encode($designation->id)}}">{{$designation->designation}}</option>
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
                        @foreach($snicuser as $user)
                            @if(base64_encode($user->id)==base64_encode($suserid))
                            <option value="{{base64_encode($user->id)}}" selected>{{$user->emp_code}} || {{$user->first_name}} {{$user->last_name}}</option>
                            @else
                            <option value="{{base64_encode($user->id)}}">{{$user->emp_code}} || {{$user->first_name}} {{$user->last_name}}</option>
                            @endif
                        @endforeach
                        </select>
                    </div>
                  </div>
                
                <div class="col vMiddle">
                    <input type="text" class="form-control" name="sdaterange" value="" style="padding-left: 5px;">
                  </div>
                 @csrf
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
                    <h4 class="counter">Live Events</h4>
                    <h2 class="count"> <?php echo $val=$niclivecrttrainingbystate + $nicliveexcutivetrainingbystate + $nicliveseminartrainingbystate; ?></h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="cartTrainingsInfochart11" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_live_training_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>  CRT Trainings</a></td>
                              <td class="text-right"><span>{{$niclivecrttrainingbystate}}</span></td>
                            </tr>
                            
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i>  Webinars</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_live_briefing_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>  Executive Briefings</a></td>
                              <td class="text-right"><span>{{$nicliveexcutivetrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_live_seminar_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>  Seminars</a></td>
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
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="cartTrainingsInfochart-01" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_total_training_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Trainings</a></td>
                              <td class="text-right"><span>{{$nictotalcrttrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_training_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed Trainings</a></td>
                              <td class="text-right"><span>{{$niccompletedtrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_upcoming_training_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming Trainings</a></td>
                              <td class="text-right"><span>{{$nicupcomingtrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_online_training_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Online Trainings</a></td>
                              <td class="text-right"><span>{{$niconlinecrttrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_classroom_training_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Classroom Trainings</a></td>
                              <td class="text-right"><span>{{$nicclassroomcrttrainingbystate}}</span></td>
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
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="E-LearningCoursesInfoChart-01" class="chartArea" style="width:330px;height:330px"></div>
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
                              <td><a href="javascript:void(0);" class="dg_dashboard_topcourse" data-url="{{route('admin.dashboard_dashboard_topcourses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Most Popular Courses</a></td>
                              <td class="text-right"><span>{{$nictopcoursecompleted}}</span></td>
                            </tr>
                              <tr>
                              <td><a href="javascript:void(0);" class="sdg_dashboard_topperformance" data-url="{{route('admin.state_dashboard_dashboard_topperformers.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Top Performers </a></td>
                              <td class="text-right"><span>{{$nictopperformerstate}}</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Live Users</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Courses Accessed </td>
                              <td class="text-right"><span>{{$coursesaccessedbystate}}</span></td>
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
               <div class="col-md-12"> 
                    <!--chart-->
                    <div class="coursesPanelArea panelAreaColorBox-6">
                        <div class="colorBoxArea">
                          <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/niche.png')}}" /></div>
                            <h4 class="counter">Niche Area</h4>
                            <h2 class="count"> {{$totalnicheareastate}}</h2>
                        </div>
                        <div class="scene scene--card">
                          <div class="card5"> 
                              <div class="card__face card__face--front highcharts-figure">
                                <div id="nichearea-01" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--back"> 
                                <div class="coursesTableArea colorTableArea-1">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td><a href="javascript:void(0);" class="sdg_dashboard_niche_course" data-url="{{route('admin.admin_dashboard_dashboard_niche_courses_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Area</a></td>
                                        <td class="text-right"><span>{{$totalnicheareastate}}</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" class="sdg_dashboard_niche_total_course" data-url="{{route('admin.subcategory_niche_courses_list_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Courses</a></td>
                                        <td class="text-right"><span>{{$totalnicheareacoursestate}}</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" class="sdg_dashboard_niche_total_user" data-url="{{route('admin.subcategory_niche_user_list_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Trained Users</a></td>
                                        <td class="text-right"><span>{{$totalnicheareausercountstate}}</span></td>
                                      </tr>
                                    </table>
                                </div>
                              </div>

                          </div>

                          
                          
                        </div>
                        <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div>

                    </div>
                  </div> 

                  <div class="col-md-12"> 
                    <!--chart-->
                    <div class="coursesPanelArea panelAreaColorBox-7">
                        <div class="colorBoxArea">
                          <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/test.png')}}" /></div>
                            <h4 class="counter">Tests</h4>
                            <h2 class="count"> 0</h2>
                        </div>
                        <div class="scene scene--card">
                          <div class="card5"> 
                              <div class="card__face card__face--front highcharts-figure">
                                <div id="test-01" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--back"> 
                                <div class="coursesTableArea colorTableArea-1">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Total </td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    <tr>
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Total Participants</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Best Performers</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    </table>
                                </div>
                              </div>

                          </div>

                          
                          
                        </div>
                        <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div>

                    </div>
                  </div> 

                  <div class="col-md-12"> 
                    <!--chart-->
                    <div class="coursesPanelArea panelAreaColorBox-8">
                        <div class="colorBoxArea">
                          <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/quiz.png')}}" /></div>
                            <h4 class="counter">Tech Quiz</h4>
                            <h2 class="count"> 0</h2>
                        </div>
                        <div class="scene scene--card">
                          <div class="card5"> 
                              <div class="card__face card__face--front highcharts-figure">
                                <div id="techquiz-01" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--back"> 
                                <div class="coursesTableArea colorTableArea-1">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Total</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Total Courses</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Best Performers</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    </table>
                                </div>
                              </div>

                          </div>

                          
                          
                        </div>
                        <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div>

                    </div>
                  </div> 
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
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="webinarsInfoChart-01" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Total</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Presented </td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Upcoming </td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Technology Area</td>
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
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="executiveBriefingsInfoChart-01" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_total_briefing_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total </a></td>
                              <td class="text-right"><span>{{$nictotalexcutivetrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_briefing_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed</a></td>
                              <td class="text-right"><span>{{$niccompletedexecutivebystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_upcoming_briefing_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming </a></td>
                              <td class="text-right"><span>{{$nicupcomingexecutivebystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_online_briefing_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Online </a></td>
                              <td class="text-right"><span>{{$niconlineexcutivetrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_classroom_briefing_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Classroom </a></td>
                              <td class="text-right"><span>{{$nicclassroomexcutivetrainingbystate}}</span></td>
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
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="seminarsInfoChart-01" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_total_seminar_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total</a></td>
                              <td class="text-right"><span>{{$nictotalseminartrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_seminar_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Organised </a></td>
                              <td class="text-right"><span>{{$niccompletedseminarbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_upcoming_seminar_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming </a></td>
                              <td class="text-right"><span>{{$nicupcomingseminarbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_online_seminar_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Online </a></td>
                              <td class="text-right"><span>{{$niconlineseminartrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_classroom_seminar_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Classroom </a></td>
                              <td class="text-right"><span>{{$nicclassroomseminartrainingbystate}}</span></td>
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
          
        </div>
      </div>
      <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
        <div class="container">
          <div class="col-md-12">
            @if (session('error1'))
                    <div class="alert alert-danger alert-block">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <?php $error = DB::table('error')->where('type','bug')->get(); ?>
                        {{ $error[0]->msg }}
                    </div>
                    @endif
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
                            @if(base64_encode($role->id)==base64_encode($ffunctionalroleid))
                            <option value="{{base64_encode($role->id)}}" selected>{{$role->role_name}}</option>
                            @else
                            <option value="{{base64_encode($role->id)}}">{{$role->role_name}}</option>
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
                 @csrf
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
                    <h4 class="counter">Live Events</h4>
                    <h2 class="count"> <?php echo $live = $niclivetrainingrole + $nicloginuserrole + $nicliveexecutiverole; ?></h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="cartTrainingsInfochart12" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_live_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>  CRT Trainings</a></td>
                              <td class="text-right"><span>{{$niclivetrainingrole}}</span></td>
                            </tr>
                            
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i>  Webinars</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_live_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>  Executive Briefings</a></td>
                              <td class="text-right"><span>{{$nicliveexecutiverole}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_live_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>  Seminars</a></td>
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
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="cartTrainingsInfochart-02" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Total Trainings</td>
                              <td class="text-right"><span>{{$nictotaltrainingrole}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_completed_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed Trainings</a></td>
                              <td class="text-right"><span>{{$niccompletedtrainingrole}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_upcoming_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming Trainings</a></td>
                              <td class="text-right"><span>{{$nicupcomingtrainingrole}}</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Online Trainings</td>
                              <td class="text-right"><span>{{$niconlinetrainingrole}}</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Classroom Trainings</td>
                              <td class="text-right"><span>{{$nicclassroomtrainingrole}}</span></td>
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
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="E-LearningCoursesInfoChart-02" class="chartArea" style="width:330px;height:330px"></div>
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
                              <td><a href="javascript:void(0);" class="dg_dashboard_topcourse" data-url="{{route('admin.dashboard_dashboard_topcourses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Most Popular Courses</a></td>
                              <td class="text-right"><span>{{$nictopcoursecompletedrole}}</span></td>
                            </tr>
                              <tr>
                              <td><a href="javascript:void(0);" class="rdg_dashboard_topperformance" data-url="{{route('admin.search_dashboard_dashboard_topperformers_role.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Top Performers </a></td>
                              <td class="text-right"><span>{{$nictopperformerrole}}</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Live Users</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Courses Accessed </td>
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
              <!--./02--> 
              <div class="col-md-12"> 
                    <!--chart-->
                    <div class="coursesPanelArea panelAreaColorBox-6">
                        <div class="colorBoxArea">
                          <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/niche.png')}}" /></div>
                            <h4 class="counter">Niche Area</h4>
                            <h2 class="count"> 0</h2>
                        </div>
                        <div class="scene scene--card">
                          <div class="card5"> 
                              <div class="card__face card__face--front highcharts-figure">
                                <div id="nichearea-02" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--back"> 
                                <div class="coursesTableArea colorTableArea-1">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Total Area</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    <tr>
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Total Courses</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Total Trained Users</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    </table>
                                </div>
                              </div>

                          </div>

                          
                          
                        </div>
                        <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div>

                    </div>
                  </div> 

                  <div class="col-md-12"> 
                    <!--chart-->
                    <div class="coursesPanelArea panelAreaColorBox-7">
                        <div class="colorBoxArea">
                          <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/test.png')}}" /></div>
                            <h4 class="counter">Tests</h4>
                            <h2 class="count"> 0</h2>
                        </div>
                        <div class="scene scene--card">
                          <div class="card5"> 
                              <div class="card__face card__face--front highcharts-figure">
                                <div id="test-02" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--back"> 
                                <div class="coursesTableArea colorTableArea-1">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Total </td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    <tr>
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Total Participants</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Best Performers</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    </table>
                                </div>
                              </div>

                          </div>

                          
                          
                        </div>
                        <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div>

                    </div>
                  </div> 

                  <div class="col-md-12"> 
                    <!--chart-->
                    <div class="coursesPanelArea panelAreaColorBox-8">
                        <div class="colorBoxArea">
                          <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/quiz.png')}}" /></div>
                            <h4 class="counter">Tech Quiz</h4>
                            <h2 class="count"> 0</h2>
                        </div>
                        <div class="scene scene--card">
                          <div class="card5"> 
                              <div class="card__face card__face--front highcharts-figure">
                                <div id="techquiz-02" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--back"> 
                                <div class="coursesTableArea colorTableArea-1">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Total</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Total Courses</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Best Performers</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    </table>
                                </div>
                              </div>

                          </div>

                          
                          
                        </div>
                        <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div>

                    </div>
                  </div> 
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
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="webinarsInfoChart-02" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Total</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Presented </td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Upcoming </td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Technology Area</td>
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
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="executiveBriefingsInfoChart-02" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Total </td>
                              <td class="text-right"><span>{{$nictotalexecutiverole}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_completed_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed </a></td>
                              <td class="text-right"><span>{{$niccompletedexecutiverole}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_upcoming_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming </a></td>
                              <td class="text-right"><span>{{$nicupcomingexecutiverole}}</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Online </td>
                              <td class="text-right"><span>{{$niconlineexecutiverole}}</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Classroom </td>
                              <td class="text-right"><span>{{$nicclassroomexecutiverole}}</span></td>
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
                      <div class="card__face card__face--front highcharts-figure">
                        <div id="seminarsInfoChart-02" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--back"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Total </td>
                              <td class="text-right"><span>{{$nictotalseminarrole}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_completed_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Organised</a></td>
                              <td class="text-right"><span>{{$niccompletedseminarrole}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="rdg_dashboard_analytics" data-url="{{route('admin.role_dashboard_upcoming_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming </a></td>
                              <td class="text-right"><span>{{$nicupcomingseminarrole}}</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Online </td>
                              <td class="text-right"><span>{{$niconlineseminarrole}}</span></td>
                            </tr>
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Classroom </td>
                              <td class="text-right"><span>{{$nicclassroomseminarrole}}</span></td>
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
                          <h2 class="mb-0 pcollapseclick" data-url2="<?php echo base64_encode($track->id);?>">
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
                                 <table  class="table table-hover nowrap table-bordered table-striped liveexample" style="width:100%">
                                    <thead>
                                        <tr>
                                              <th data_id=""></th>
                                              <th>@lang('labels.livetraining.fields.sno')</th>
                                            <th>@lang('labels.livetraining.fields.vertical')</th>
                                              <th>@lang('labels.livetraining.fields.title')</th>
                                              <th>Participation</th>
                                            <th>@lang('labels.livetraining.fields.level')</th>
                                              <th>Year</th>
                                              <th>@lang('labels.livetraining.fields.duration')</th>
                                            <th class="nominated"></th>
                                              <th>@lang('labels.livetraining.fields.state')</th>
                                              <th>@lang('labels.livetraining.fields.address')</th>
                                        </tr>
                                        <tr class='lsearch'>
                                              <td></td>
                                              <td></td>
                                              <th>@lang('labels.livetraining.fields.vertical')</th>
                                              <th>@lang('labels.livetraining.fields.title')</th>
                                              <th>Participation</th>
                                              <th>@lang('labels.livetraining.fields.level')</th>
                                              <th>Year</th>
                                              <th>@lang('labels.livetraining.fields.duration')</th>
                                              <th class="nominated"></th>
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
                          <h2 class="mb-0 collapseclick" data-url2="<?php echo base64_encode($track->id);?>">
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
                                 <table  class="table table-hover nowrap table-bordered table-striped sliveexample" style="width:100%">
                                    <thead>
                                        <tr>
                                              <th data_id=""></th>
                                              <th>@lang('labels.livetraining.fields.sno')</th>
                                            <th>@lang('labels.livetraining.fields.vertical')</th>
                                              <th>@lang('labels.livetraining.fields.title')</th>
                                              <th>Participation</th>
                                            <th>@lang('labels.livetraining.fields.level')</th>
                                              <th>Year</th>
                                              <th>@lang('labels.livetraining.fields.duration')</th>
                                            <th class="snominated"></th>
                                              <th>@lang('labels.livetraining.fields.state')</th>
                                              <th>@lang('labels.livetraining.fields.address')</th>
                                        </tr>
                                        <tr class='ssearch'>
                                              <td></td>
                                              <td></td>
                                              <th>@lang('labels.livetraining.fields.vertical')</th>
                                              <th>@lang('labels.livetraining.fields.title')</th>
                                              <th>Participation</th>
                                              <th>@lang('labels.livetraining.fields.level')</th>
                                              <th>Year</th>
                                              <th>@lang('labels.livetraining.fields.duration')</th>
                                              <th class="snominated"></th>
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
                          <h2 class="mb-0 rcollapseclick" data-url2="<?php echo base64_encode($track->id);?>">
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
                                 <table  class="table table-hover nowrap table-bordered table-striped rliveexample" style="width:100%">
                                    <thead>
                                        <tr>
                                             <th data_id=""></th>
                                              <th>@lang('labels.livetraining.fields.sno')</th>
                                              <th>@lang('labels.livetraining.fields.vertical')</th>
                                              <th>@lang('labels.livetraining.fields.title')</th>
                                              <th>Participation</th>
                                              <th>@lang('labels.livetraining.fields.level')</th>
                                              <th>Year</th>
                                              <th>@lang('labels.livetraining.fields.duration')</th>
                                              <th class="rnominated"></th>
                                              <th>@lang('labels.livetraining.fields.state')</th>
                                              <th>@lang('labels.livetraining.fields.address')</th>
                                        </tr>
                                        <tr class="rsearch">
                                              <td></td>
                                              <td></td>
                                              <th>@lang('labels.livetraining.fields.vertical')</th>
                                              <th>@lang('labels.livetraining.fields.title')</th>
                                              <th>Participation</th>
                                              <th>@lang('labels.livetraining.fields.level')</th>
                                              <th>Year</th>
                                              <th>@lang('labels.livetraining.fields.duration')</th>
                                              <th class="rnominated"></th>
                                              <th>@lang('labels.livetraining.fields.state')</th>
                                              <th>@lang('labels.livetraining.fields.address')</th>
                                        </tr>
                                    </tfoot>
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
                          <h2 class="mb-0 cucollapseclick" data-url2="<?php echo base64_encode($track->id);?>">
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
                                 <table  class="table table-hover nowrap table-bordered table-striped courseexample" style="width:100%">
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
                          <h2 class="mb-0 collapseclick" data-url2="<?php echo base64_encode($track->id);?>">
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
                                 <table  class="table table-hover nowrap table-bordered table-striped rcourseexample" style="width:100%">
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
                          <h2 class="mb-0 collapseclick" data-url2="<?php echo base64_encode($track->id);?>">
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
                                 <table  class="table table-hover nowrap table-bordered table-striped rcourseexample" style="width:100%">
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
                          <h2 class="mb-0 collapseclick" data-url2="<?php echo base64_encode($track->id);?>">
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
                                 <table  class="table table-hover nowrap table-bordered table-striped userexample" style="width:100%">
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
                          <h2 class="mb-0 collapseclick" data-url2="<?php echo base64_encode($track->id);?>">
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
                                 <table  class="table table-hover nowrap table-bordered table-striped popularexample" style="width:100%">
                                    <thead>
                                        <tr>
                                              <th></th>
                                              <th>@lang('labels.mostengagcourse.fields.sno')</th>
                                              <th style="width:50%">Course Title</th>
                                            <th>Difficulty Level</th>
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
                          <h2 class="mb-0 collapseclick" data-url2="<?php echo base64_encode($track->id);?>">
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
                                 <table  class="table table-hover nowrap table-bordered table-striped rpopularexample" style="width:100%">
                                    <thead>
                                        <tr>
                                              <th></th>
                                              <th>@lang('labels.mostengagcourse.fields.sno')</th>
                                              <th style="width:50%">Course Title</th>
                                            <th>Difficulty Level</th>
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
              <table class="table table-hover nowrap table-bordered table-striped CustomDataTable activeuser" >
                  <thead>
                    <tr>
                        <th data_id=""></th>
                       <th>@lang('labels.dashuser.fields.sno')</th>
                      <th style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
                      <th>@lang('labels.dashuser.fields.designation')</th>
                      <th>@lang('labels.dashuser.fields.functional_role')</th>
                      <th>@lang('labels.dashuser.fields.division')</th>
                      <th>@lang('labels.dashuser.fields.total_course')</th>
                      <th>@lang('labels.dashuser.fields.attendend')</th>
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
              <table class="table table-hover nowrap table-bordered table-striped CustomDataTable ractiveuser" >
                  <thead>
                    <tr>
                        <th data_id=""></th>
                       <th>@lang('labels.dashuser.fields.sno')</th>
                      <th style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
                      <th>@lang('labels.dashuser.fields.designation')</th>
                      <th>@lang('labels.dashuser.fields.functional_role')</th>
                      <th>@lang('labels.dashuser.fields.division')</th>
                      <th>@lang('labels.dashuser.fields.total_course')</th>
                      <th>@lang('labels.dashuser.fields.attendend')</th>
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
              <table class="table table-hover nowrap table-bordered table-striped CustomDataTable sactiveuser" >
                  <thead>
                    <tr>
                        <th data_id=""></th>
                       <th>@lang('labels.dashuser.fields.sno')</th>
                      <th style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
                      <th>@lang('labels.dashuser.fields.designation')</th>
                      <th>@lang('labels.dashuser.fields.functional_role')</th>
                      <th>@lang('labels.dashuser.fields.division')</th>
                      <th>@lang('labels.dashuser.fields.total_course')</th>
                      <th>@lang('labels.dashuser.fields.attendend')</th>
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
              <table class="table table-hover nowrap table-bordered table-striped CustomDataTable couserUserList">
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
    
<!-- Total User Modal Popup -->
  <div class="modal CustomModal" id="TopPerformerModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title"> Top 10 Performers  </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
            <div class="col md-12">
                <div id="useraccordionper" class="myaccordion">
                    @foreach($tracks as $track)
                    <div class="card">
                        <div class="card-header" id="topperformerheadingOne<?php echo $track->id;?>">
                          <h2 class="mb-0 performercollapseclick" data-url2="<?php echo base64_encode($track->id);?>">
                            <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#performercoursecollapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="performercoursecollapseOne<?php echo $track->id;?>">{{$track->name}}
                              <span class="fa-stack fa-2x">
                                <i class="fa fa-circle fa-stack-2x"></i>
                                <i class="fa fa-plus fa-stack-1x fa-inverse"></i>
                              </span>
                            </button>
                          </h2>
                        </div>
                         <div id="performercoursecollapseOne<?php echo $track->id;?>" class="collapse" aria-labelledby="performercourseheadingOne<?php echo $track->id;?>" data-parent="#useraccordionper">
                          <div class="card-body">
                           <div class="col md-12">
                                 <table  class="table table-hover nowrap table-bordered table-striped performerexample" style="width:100%">
                                    <thead>
                                        <tr>
                                              <th data_id=""></th>
                                               <th>@lang('labels.dashuser.fields.sno')</th>
                                              <th style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
                                              <th>@lang('labels.dashuser.fields.designation')</th>
                                              <th>@lang('labels.dashuser.fields.functional_role')</th>
                                              <th>@lang('labels.dashuser.fields.division')</th>
                                              <th>@lang('labels.dashuser.fields.total_course')</th>
                                              <th>@lang('labels.dashuser.fields.attendend')</th>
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
  <div class="modal CustomModal lessoncourses">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title">Course List</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
            <div class="col md-12">
              <table class="table table-hover nowrap table-bordered table-striped CustomDataTable lessoncourse" >
                  <thead>
                    <tr>
                        <th>S.No.</th>
                       <th>Title</th>
                      <th>Difficulty Level</th>
                      <th>No. Of User</th>
                      
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
            </div>
        </div>        
      </div>
    </div>
  </div>

<!-- Niche Total User Modal Popup -->
<div class="modal CustomModal totalnicheareauser">
    <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Total Trained Users</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
          <div class="col md-12">
                <table class="table table-hover nowrap table-bordered table-striped CustomDataTable nichetotaluser" >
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

<!-- Total Niche Category Modal Popup -->
<div class="modal CustomModal totalnichearea">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title" id="nichecoursetitle1"></h4>         
              <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>       
          <div class="modal-body">
        <div class="col-md-12">
          <div id="nichecourseaccordion" class="myaccordion">
          @foreach($tracks as $track)
          <div class="card">
            <div class="card-header" id="headingOne<?php echo $track->id;?>">
              <h2 class="mb-0 nichecoursecollapseclick" data-url2="<?php echo base64_encode($track->id);?>">
              <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#nichecollapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="nichecollapseOne<?php echo $track->id;?>">{{$track->name}}
                <span class="fa-stack fa-2x">
                <i class="fa fa-circle fa-stack-2x"></i>
                <i class="fa fa-plus fa-stack-1x fa-inverse"></i>
                </span>
              </button>
              </h2>
            </div>
             <div id="nichecollapseOne<?php echo $track->id;?>" class="collapse" aria-labelledby="headingOne" data-parent="#nichecourseaccordion">
              <div class="card-body">
               <div class="col md-12">
                 <table  class="table table-hover nowrap table-bordered table-striped nichecourseexample" style="width:100%">
                  <thead>
                    <tr>
                        <th></th>
                        <th>@lang('labels.dashcourse.fields.sno')</th>
                        <th style="width:50%">Sub Category</th>
                        <th>@lang('labels.dashcourse.fields.total_courses')</th>
                        <th>Total Trained User</th>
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

  <!-- Total Niche Category Modal Popup -->
<div class="modal CustomModal statetotalnichearea">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title" id="statenichecoursetitle1"></h4>         
              <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>       
          <div class="modal-body">
        <div class="col-md-12">
          <div id="statenichecourseaccordion" class="myaccordion">
          @foreach($tracks as $track)
          <div class="card">
            <div class="card-header" id="headingOne<?php echo $track->id;?>">
              <h2 class="mb-0 nichecoursecollapseclick" data-url2="<?php echo base64_encode($track->id);?>">
              <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#nichecollapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="nichecollapseOne<?php echo $track->id;?>">{{$track->name}}
                <span class="fa-stack fa-2x">
                <i class="fa fa-circle fa-stack-2x"></i>
                <i class="fa fa-plus fa-stack-1x fa-inverse"></i>
                </span>
              </button>
              </h2>
            </div>
             <div id="nichecollapseOne<?php echo $track->id;?>" class="collapse" aria-labelledby="headingOne" data-parent="#statenichecourseaccordion">
              <div class="card-body">
               <div class="col md-12">
                 <table  class="table table-hover nowrap table-bordered table-striped statenichecourseexample" style="width:100%">
                  <thead>
                    <tr>
                        <th></th>
                        <th>@lang('labels.dashcourse.fields.sno')</th>
                        <th style="width:50%">Sub Category</th>
                        <th>@lang('labels.dashcourse.fields.total_courses')</th>
                        <th>Total Trained User</th>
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
<!-- Total Niche Category Modal Popup -->
<div class="modal CustomModal totalnicheareacourse">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title" id="nichecoursetitle11"></h4>         
              <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>       
          <div class="modal-body">
        <div class="col-md-12">
          <div id="nichecourseaccordion1" class="myaccordion">
          @foreach($tracks as $track)
          <div class="card">
            <div class="card-header" id="headingOne<?php echo $track->id;?>">
              <h2 class="mb-0 nichecoursecollapseclick1" data-url2="<?php echo base64_encode($track->id);?>">
              <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#nichecollapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="nichecollapseOne<?php echo $track->id;?>">{{$track->name}}
                <span class="fa-stack fa-2x">
                <i class="fa fa-circle fa-stack-2x"></i>
                <i class="fa fa-plus fa-stack-1x fa-inverse"></i>
                </span>
              </button>
              </h2>
            </div>
             <div id="nichecollapseOne<?php echo $track->id;?>" class="collapse" aria-labelledby="headingOne" data-parent="#nichecourseaccordion1">
              <div class="card-body">
               <div class="col md-12">
                 <table  class="table table-hover nowrap table-bordered table-striped nichecourseexample1" style="width:100%">
                  <thead>
                    <tr>
                        <th></th>
                        <th>@lang('labels.dashcourse.fields.sno')</th>
                        <th style="width:50%">Title</th>
                        <th>Difficulty Level</th>
                        <th>Total Trained User</th>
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
    var currenturls = currenturl.replace("/public/user/", "");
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
$(document).ready(function() {
    $(".dg_dashboard_analytics").click(function(){
        $(".collapse").collapse('hide');
        
        var url_route = "";
        var vals=$(this).text();
        if(vals==" Completed Trainings" || vals==" Completed Executive Briefings" || vals==" Completed Seminars"){
        $(".nominated").text("Participants");
        }else{  
        $(".nominated").text("Nominated");
        }
        $("#modaltitle1").text(vals);
        url_route=$(this).attr("data-url");
        
        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
        var functionalid='{{ base64_encode($functionalroleid) }}';
        var divisionid='{{ base64_encode($divisionid) }}';
        var stateid='{{ base64_encode($stateid) }}';
        var designationid='{{ base64_encode($designationid) }}';
        var userid='{{ base64_encode($userid) }}';
        
        $('.liveexample .lsearch th').each( function () {
            var title = $(this).text();
            $(this).html( '<input type="text"  class="form-control" placeholder="Search '+title+'" />' );
        } );
        
        
        $('.liveexample').DataTable().destroy();
        $(".pcollapseclick").click(function(){
        $('.liveexample').DataTable().destroy();
        var track_id=$(this).attr("data-url2");
        
        var table = $('.liveexample').DataTable( {
            "scrollX": true,
            "processing": true,
            
            dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                   },
        
            "columns": [
                {
                    "target":           '0',
                    "className":      'details-control' ,
                    "orderable":      false,
                    "data":           null,
                    "createdCell":  function (td, cellData, rowData, row, col) {
                        $(td).attr('data_id', rowData.id); 
                    },
                    "defaultContent": ''
                },
            
                { "data": "sno" },
                { "data": "categories" },
                { "data": "title" },
                { "data": "training_for" },
                { "data": "level" },
                { "data": "fyear" },
                { "data": "duration" },
                { "data": "Total_Nominated" },
                { "data": "state" },
                { "data": "address" }
        ],
        "order": [[1, 'asc']]
        
    } );
    // Apply the search
        table.columns().eq(0).each(function(colIdx) {
            $('input', table.column(colIdx).header()).on('keyup change', function() {
                table
                    .column(colIdx)
                    .search(this.value)
                    .draw();
            });

            $('input', table.column(colIdx).header()).on('click', function(e) {
                e.stopPropagation();
            });
        });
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
             format(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
} );
        $(".livetrainingModal1").modal('show');
} );
    function format(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
        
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
                        callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable liveexample">' + thead + tbody + '</table>')).show();   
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
    $(".sdg_dashboard_analytics").click(function(){
    $(".collapse").collapse('hide');
        
        var url_route = "";
        var vals=$(this).text();
        if(vals==" Completed Trainings" || vals==" Completed Executive Briefings" || vals==" Completed Seminars"){
        $(".snominated").text("Participants");
        }else{  
        $(".snominated").text("Nominated");
        }
        $("#smodaltitle1").text(vals);
        url_route=$(this).attr("data-url");
        
        var startdate='{{ $sstartdate }}';
        var enddate='{{ $senddate }}';
        var functionalid='{{ base64_encode($sfunctionalroleid) }}';
        var divisionid='{{ base64_encode($sdivisionid) }}';
        var stateid='{{ base64_encode($sstateid) }}';
        var designationid='{{ base64_encode($sdesignationid) }}';
        var userid='{{ base64_encode($suserid) }}';
        
        $('.sliveexample .ssearch th').each( function () {
            var title = $(this).text();
            $(this).html( '<input type="text"  class="form-control" placeholder="Search '+title+'" />' );
        } );
        
        $('.sliveexample').DataTable().clear().destroy();
        $(".collapseclick").click(function(){
        $('.sliveexample').DataTable().clear().destroy();
        var track_id=$(this).attr("data-url2");
    
    
    var table = $('.sliveexample').DataTable( {
        "scrollX": true,
        "processing": true,
        
        dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
        "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                   },
        
        "columns": [
            {
                "target":           '0',
                "className":      'details-control' ,
                "orderable":      false,
                "data":           null,
                "createdCell":  function (td, cellData, rowData, row, col) {
                    $(td).attr('data_id', rowData.id); 
                },
                "defaultContent": ''
            },
            
                { "data": "sno" },
                { "data": "categories" },
                { "data": "title" },
                { "data": "training_for" },
                { "data": "level" },
                { "data": "fyear" },
                { "data": "duration" },
                { "data": "Total_Nominated" },
                { "data": "state" },
                { "data": "address" }
        ],
        "order": [[1, 'asc']]
        
    } );
    // Apply the search
        table.columns().eq(0).each(function(colIdx) {
            $('input', table.column(colIdx).header()).on('keyup change', function() {
                table
                    .column(colIdx)
                    .search(this.value)
                    .draw();
            });

            $('input', table.column(colIdx).header()).on('click', function(e) {
                e.stopPropagation();
            });
        }); 
    // Add event listener for opening and closing details
    $('.sliveexample  tbody').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
        
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
            
            // Open this row
             format(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
            
    
        
        } );
        $(".slivetrainingModal1").modal('show');
        
    } );
    function format(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
        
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
                                tbody += '<tr><td colspan="6" style="text-align:center;">No Data Available</td></tr>';
                            }   
                        callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable sliveexample">' + thead + tbody + '</table>')).show();  
                    },
                    error: function () {
                        $('#output').html('Bummer: there was an error!');
                    }
                });
                }
} );
</script>
    
<script>
var url_route = "";
var startdate='{{ $fstartdate }}';
var enddate='{{ $fenddate }}';
var functionalid='{{ base64_encode($ffunctionalroleid) }}';
var track_id;

    $(".rdg_dashboard_analytics").click(function(){
        $(".collapse").collapse('hide');
        
        
        var vals=$(this).text();
        if(vals==" Attended Trainings" || vals==" Attended Executive Briefings" || vals==" Attended Seminars"){
        $(".rnominated").text("Participants");
        }else{  
        $(".rnominated").text("Nominated");
        }
        $("#rmodaltitle1").text(vals);
        url_route=$(this).attr("data-url");
        
        startdate='{{ $fstartdate }}';
        enddate='{{ $fenddate }}';
        functionalid='{{ base64_encode($ffunctionalroleid) }}';
        
        $('.rliveexample .rsearch th').each( function () {
            var title = $(this).text();
            $(this).html( '<input type="text"  class="form-control" placeholder="Search '+title+'" />' );
        } );
        
        $('.rliveexample').DataTable().destroy();
        
        $(".rlivetrainingModal1").modal('show');
    });
    
    //===========================================================================
    $(".rcollapseclick").click(function(){
            //$("#accordion").collapse('distroy');
        $('.rliveexample').DataTable().destroy();
        track_id=$(this).attr("data-url2");
        
        table = $('.rliveexample').DataTable( {
            "scrollX": true,
        "processing": true,
        
        dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                    "data":{ track_id:track_id,functionalrole_id:functionalid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                   },
        
            "columns": [
                {
                    "target":           '0',
                    "className":      'details-control' ,
                    "orderable":      false,
                    "data":           null,
                    "createdCell":  function (td, cellData, rowData, row, col) {
                        $(td).attr('data_id', rowData.id); 
                    },
                    "defaultContent": ''
                },
            
                { "data": "sno" },
                { "data": "categories" },
                { "data": "title" },
                { "data": "training_for" },
                { "data": "level" },
                { "data": "fyear" },
                { "data": "duration" },
                { "data": "Total_Nominated" },
                { "data": "state" },
                { "data": "address" }
            ],
            "order": [[1, 'asc']]
        
        });
        // Apply the search
        table.columns().eq(0).each(function(colIdx) {
            $('input', table.column(colIdx).header()).on('keyup change', function() {
                table
                    .column(colIdx)
                    .search(this.value)
                    .draw();
            });

            $('input', table.column(colIdx).header()).on('click', function(e) {
                e.stopPropagation();
            });
        });
    
    });
    //===========================================================================
    // Add event listener for opening and closing details
    $('.rliveexample').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
        
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
            
            // Open this row
             rformat1(row.child, val,track_id,functionalid);
            tr.addClass('shown');
        }
    });
    //===========================================================================
    function rformat1(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
        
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
                        callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable rliveexample">' + thead + tbody + '</table>')).show();  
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
        var functionalid='{{ base64_encode($functionalroleid) }}';
        var divisionid='{{ base64_encode($divisionid) }}';
        var stateid='{{ base64_encode($stateid) }}';
        var designationid='{{ base64_encode($designationid) }}';
        var userid='{{ base64_encode($userid) }}';
        
        $('.courseexample').DataTable().destroy();
        $(".cucollapseclick").click(function(){
            $('.courseexample').DataTable().destroy();
            var track_id=$(this).attr("data-url2");
            
        var table = $('.courseexample').DataTable({
            "scrollX": true,
        "processing": true,
        
        dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
                "columns": [
            {
                "target":           '0',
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
                                thead += '<tr><th></th><th>S.No.</th><th>Sub Category</th><th>No. Of Courses</th><th>No. Of User</th><tr>';
                            //}
                            if(data.recordsTotal>0){
                            $.each(data.data, function (i, d) {
                                tbody += '<tr><td data_id2="'+ d.id +'" onclick="javascript: myFunction(this);" class="myclickbutton">+</td><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.total_courses + '</td><td>' + d.participants + '</td></tr>';
                                
                            });
                            }else{
                                tbody += '<tr><td colspan="5" style="text-align:center;">No data available in table</td></tr>';
                            }
                        callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable">' + thead + tbody + '</table>')).show();   
                    },
                    error: function () {
                        $('#output').html('Bummer: there was an error!');
                    }
                });
                }
    }); 
}); 
//===========================================================================
// Add event listener for opening and closing details
    function myFunction(element) {
        var val=element.getAttribute("data_id2");
        
        $('.lessoncourse').DataTable().destroy();
        
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-courses";
            table = $('.lessoncourse').DataTable( {
            "scrollX": true,
            "processing": true,

            dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                    "data":{ id:val,_token:"{{csrf_token()}}" }
                   },
        
            "columns": [
                
                    { "data": "sno" },
                    { "data": "title" },
                    { "data": "difficulty" },
                    { "data": "participants" },
                
            ],
            
        });
        $(".lessoncourses").modal('show');
    }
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
        var functionalid='{{ base64_encode($ffunctionalroleid) }}';
        
        
        $('.rcourseexample').DataTable().destroy();
        $(".collapseclick").click(function(){
            $('.rcourseexample').DataTable().destroy();
            var track_id=$(this).attr("data-url2");
            
        var table = $('.rcourseexample').DataTable({
            "scrollX": true,
        "processing": true,
        
        dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
                "columns": [
            {
                "target":           '0',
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
            
            row.child('<table id="details2'+row.data().column1+'" class="table nowrap table-condensed table-hover"></table>').show();
             
            
              $(this).closest('tr').toggleClass('toggle');
              if(!row.child.isShown()) return;
              const detailsData = "";
              $('#details2'+row.data().column12).DataTable({
                  "scrollX": true,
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
        if(val="  Live Users"){
        $("#modaluser_2").text('(* List of users who have login on Vidyakosh)');
        }else{
        $("#modaluser_2").text('(* List of users who have completed at least one course through Vidyakosh)');
        }
         
        url_route=$(this).attr("data-url");
        
        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
        var functionalid='{{ base64_encode($functionalroleid) }}';
        var divisionid='{{ base64_encode($divisionid) }}';
        var stateid='{{ base64_encode($stateid) }}';
        var designationid='{{ base64_encode($designationid) }}';
        var userid='{{ base64_encode($userid) }}';
        
        $('.activeuser').DataTable().clear().destroy();
        var table = $('.activeuser').DataTable( {
            "scrollX": true,
        "processing": true,
        
        dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
        "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                   },
        
        "columns": [
            {
                "target":           '0',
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
                { "data": "attendend" },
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
                        var data2 = JSON.parse(response.responseText);
                         var thead = '',  tbody = '';
                            //for (var key in data[0]) {
                                thead += '<tr><th>S.No.</th><th>Course Name</th><th>Difficulty Level</th><th>Track Title</th><th>In Progress</th><th>Completed</th><th>Not Yet Started</th><tr>';
                            //}
                            if(data.recordsTotal>0){
                            $.each(data.data, function (i, d) {
                                thead += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td><td>' + d.name + '</td><td>' + d.process + '</td><td>' + d.completed + '</td><td>' + d.notstart + '</td></tr>';
                                
                            });
                            }else{
                                tbody += '<tr><td colspan="7" style="text-align:center;">No data available in table</td></tr>';
                            }
                        var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
                        var thead = '',  tbody = '';
                        thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
                            
                            if(data2.data2.length>0){
                            $.each(data2.data2, function (i, d) {
                                tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                                
                            });
                            }else{
                                tbody += '<tr><td colspan="11" style="text-align:center;">No data available in table</td></tr>';
                            }
                        var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
                        callback($(tab+''+tab1)).show();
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
        if(val="  Live Users"){
        $("#rmodaluser_2").text('(* List of users who have login on Vidyakosh)');
        }else{
        $("#rmodaluser_2").text('(* List of users who have completed at least one course through Vidyakosh)');
        }
         
        url_route=$(this).attr("data-url");
        
        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
        var functionalid='{{ base64_encode($ffunctionalroleid) }}';
        
        
        $('.ractiveuser').DataTable().clear().destroy();
        
    
    
    var table = $('.ractiveuser').DataTable( {
        "scrollX": true,
        "processing": true,
        
        dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
        "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ functionalrole_id:functionalid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                   },
        
        "columns": [
            {
                "target":           '0',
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
                { "data": "attendend" },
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
                        var data2 = JSON.parse(response.responseText);
                         var thead = '',  tbody = '';
                            //for (var key in data[0]) {
                                thead += '<tr><th>S.No.</th><th>Course Name</th><th>Difficulty Level</th><th>Track Title</th><th>In Progress</th><th>Completed</th><th>Not Yet Started</th><tr>';
                            //}
                            if(data.recordsTotal>0){
                            $.each(data.data, function (i, d) {
                                tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td><td>' + d.name + '</td><td>' + d.process + '</td><td>' + d.completed + '</td><td>' + d.notstart + '</td></tr>';
                                
                            });
                            }else{
                                tbody += '<tr><td colspan="7" style="text-align:center;">No data available in table</td></tr>';
                            }
                        var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
                        var thead = '',  tbody = '';
                        thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
                            
                            if(data2.data2.length>0){
                            $.each(data2.data2, function (i, d) {
                                tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                                
                            });
                            }else{
                                tbody += '<tr><td colspan="11" style="text-align:center;">No data available in table</td></tr>';
                            }
                        var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
                        callback($(tab+''+tab1)).show();    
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
        if(val="  Live Users"){
        $("#smodaluser_2").text('(* List of users who have login on Vidyakosh)');
        }else{
        $("#smodaluser_2").text('(* List of users who have completed at least one course through Vidyakosh)');
        }
         
        url_route=$(this).attr("data-url");
        
        var startdate='{{ $sstartdate }}';
        var enddate='{{ $senddate }}';
        var functionalid='{{ base64_encode($sfunctionalroleid) }}';
        var divisionid='{{ base64_encode($sdivisionid) }}';
        var stateid='{{ base64_encode($sstateid) }}';
        var designationid='{{ base64_encode($sdesignationid) }}';
        var userid='{{ base64_encode($suserid) }}';
        
        $('.sactiveuser').DataTable().clear().destroy();
        
    
    
    var table = $('.sactiveuser').DataTable( {
        "scrollX": true,
        "processing": true,
        
        dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
        "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                   },
        
        "columns": [
            {
                "target":           '0',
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
                { "data": "attendend" },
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
                        var data2 = JSON.parse(response.responseText);
                         var thead = '',  tbody = '';
                            //for (var key in data[0]) {
                                thead += '<tr><th>S.No.</th><th>Course Name</th><th>Difficulty Level</th><th>Track Title</th><th>In Progress</th><th>Completed</th><th>Not Yet Started</th><tr>';
                            //}
                            if(data.recordsTotal>0){
                            $.each(data.data, function (i, d) {
                                tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td><td>' + d.name + '</td><td>' + d.process + '</td><td>' + d.completed + '</td><td>' + d.notstart + '</td></tr>';
                                
                            });
                            }else{
                                tbody += '<tr><td colspan="7" style="text-align:center;">No data available in table</td></tr>';
                            }
                        var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
                        var thead = '',  tbody = '';
                        thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
                            
                            if(data2.data2.length>0){
                            $.each(data2.data2, function (i, d) {
                                tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                                
                            });
                            }else{
                                tbody += '<tr><td colspan="11" style="text-align:center;">No data available in table</td></tr>';
                            }
                        var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
                        callback($(tab+''+tab1)).show();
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
        var functionalid='{{ base64_encode($sfunctionalroleid) }}';
        var divisionid='{{ base64_encode($sdivisionid) }}';
        var stateid='{{ base64_encode($sstateid) }}';
        var designationid='{{ base64_encode($sdesignationid) }}';
        var userid='{{ base64_encode($suserid) }}';
        
        $('.courseexample').DataTable().destroy();
        $(".collapseclick").click(function(){
            $('.courseexample').DataTable().destroy();
            var track_id=$(this).attr("data-url2");
            
        var table = $('.courseexample').DataTable({
            "scrollX": true,
        "processing": true,
        
        dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
                "columns": [
            {
                "target":           '0',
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
            
            row.child('<table id="details2'+row.data().column1+'" class="table nowrap table-condensed table-hover"></table>').show();
             
            
              $(this).closest('tr').toggleClass('toggle');
              if(!row.child.isShown()) return;
              const detailsData = "";
              $('#details2'+row.data().column12).DataTable({
                  "scrollX": true,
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
        var functionalid='{{ base64_encode($functionalroleid) }}';
        var divisionid='{{ base64_encode($divisionid) }}';
        var stateid='{{ base64_encode($stateid) }}';
        var designationid='{{ base64_encode($designationid) }}';
        var userid='{{ base64_encode($userid) }}';
        
        $('.popularexample').DataTable().destroy();
        $(".collapseclick").click(function(){
            $('.popularexample').DataTable().destroy();
            var track_id=$(this).attr("data-url2");
            
        var table = $('.popularexample').DataTable({
            "scrollX": true,
        "processing": true,
        
        dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
                "columns": [
            {
                "target":           '0',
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
                { "data": "difficulty" },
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
                        callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable popularexample">' + thead + tbody + '</table>')).show();    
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
        var functionalid='{{ base64_encode($ffunctionalroleid) }}';
        
        
        $('.rpopularexample').DataTable().destroy();
        $(".collapseclick").click(function(){
            $('.rpopularexample').DataTable().destroy();
            var track_id=$(this).attr("data-url2");
            
        var table = $('.rpopularexample').DataTable({
            "scrollX": true,
        "processing": true,
        
        dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
                "columns": [
            {
                "target":           '0',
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
                { "data": "difficulty" },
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
            
            row.child('<table id="details3'+row.data().column1+'" class="table nowrap table-condensed table-hover"></table>').show();
             
            
              $(this).closest('tr').toggleClass('toggle');
              if(!row.child.isShown()) return;
              const detailsData = "";
              $('#details3'+row.data().column1).DataTable({
                  "scrollX": true,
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
    var functionalid='{{ base64_encode($functionalroleid) }}';
    var divisionid='{{ base64_encode($divisionid) }}';
      var stateid='{{ base64_encode($stateid) }}';
    var designationid='{{ base64_encode($designationid) }}';
    var userid='{{ base64_encode($userid) }}';

    var url_route = "";
    var val=$(this).text();
    $("#modalliveuser").text('Total Login Users In Portal');
        $("#modalliveuser_2").text('');
    url_route=$(this).attr("data-url");

    $('.activeuser').DataTable().destroy();
            

    $('.activeuser').DataTable({
            "scrollX": true,
          "processing": true,
      dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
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
$(".dg_dashboard_topperformance").click(function () {
    $(".collapse").collapse('hide');
        var url_route = "";
    var val=$(this).text();
    $("#performertitle1").text(val);
    url_route=$(this).attr("data-url");
        
        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
    var functionalid='{{ base64_encode($functionalroleid) }}';
    var divisionid='{{ base64_encode($divisionid) }}';
      var stateid='{{ base64_encode($stateid) }}';
    var designationid='{{ base64_encode($designationid) }}';
    var userid='{{ base64_encode($userid) }}';
        
        $('.performerexample').DataTable().destroy();
        $(".performercollapseclick").click(function(){
        $('.performerexample').DataTable().destroy();
        
    var track_id=$(this).attr("data-url2");
        var table = $('.performerexample').DataTable({
            "scrollX": true,
          "processing": true,
      dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
        "ajax":{
                "url": url_route,
                "dataType": "json",
                "type": "POST",
                "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
              },
                "columns": [
              {
                "target":           '0',
                        "className":      'details-control' ,
                        "orderable":      false,
                "data":           null,
                        'createdCell':  function (td, cellData, rowData, row, col) {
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
                      { "data": "attendend" },
              { "data": "office_name"}
        ],
        "order": [[1, 'asc']]
        });
            // Add event listener for opening and closing details
        $('.performerexample  tbody').on('click', 'td.details-control', function () {
          var tr = $(this).closest('tr');
          var row = table.row(tr);
              var val=$(this).attr("data_id");
                if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
            }else{
                    performerformat(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
              tr.addClass('shown');
            }
        });
    }); 
        $("#TopPerformerModal").modal('show');
          function performerformat(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
            var APP_URL = {!! json_encode(url('/')) !!};
                var url_route = APP_URL+"/user/get-dashboard-performeruser-courses-list";
                $.ajax({
                    url:url_route,
                    dataType: "json",
                    type: "POST",
          data:{ id:valued,_token:"{{csrf_token()}}" },
                    complete: function (response) {
                        var data = JSON.parse(response.responseText);
                        var data2 = JSON.parse(response.responseText);
                        var thead = '',  tbody = '';
                            //for (var key in data[0]) {
                                thead += '<tr><th>S.No.</th><th>Category</th><th>Title</th><th>Difficulty Level</th><tr>';
                            //}
                            if(data.recordsTotal>0){
                              $.each(data.data, function (i, d) {
                                  tbody += '<tr><td>' + d.sno + '</td><td>' + d.categories + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                              });
                            }else{
                                tbody += '<tr><td colspan="4" style="text-align:center;">No data available in table</td></tr>';
                            }
                          var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
                          var thead = '',  tbody = '';
                          thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
                            if(data2.data2.length>0){
                              $.each(data2.data2, function (i, d) {
                                  tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                              });
                            }else{
                                tbody += '<tr><td colspan="11" style="text-align:center;">No data available in table</td></tr>';
                            }
                          var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
                            callback($(tab+''+tab1)).show();    
                      },
                      error: function () {
                          $('#output').html('Bummer: there was an error!');
                      }
                });
                }
    });

</script>   
    
<script>
    $(".rdg_dashboard_topperformance").click(function () {
        $(".collapse").collapse('hide');
        var url_route = "";
        var val=$(this).text();
        $("#performertitle1").text(val);
        url_route=$(this).attr("data-url");
        
        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
        var functionalid='{{ base64_encode($ffunctionalroleid) }}';
        
        
        $('.performerexample').DataTable().destroy();
        $(".performercollapseclick").click(function(){
            $('.performerexample').DataTable().destroy();
            var track_id=$(this).attr("data-url2");
            
        var table = $('.performerexample').DataTable({
            "scrollX": true,
        "processing": true,
        
        dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,_token: "{{csrf_token()}}"}
                   },
                "columns": [
            {
                "target":           '0',
                "className":      'details-control' ,
                "orderable":      false,
                "data":           null,
                'createdCell':  function (td, cellData, rowData, row, col) {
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
                { "data": "attendend" },
                { "data": "office_name"}
        ],
        "order": [[1, 'asc']]
        });
        // Add event listener for opening and closing details
    $('.performerexample  tbody').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
        
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
            
             performerformat(row.child, val,track_id,functionalid);
            tr.addClass('shown');
        }
    });
   
        
        } );    
        $("#TopPerformerModal").modal('show');
        function performerformat(callback, valued,track_id,functionalid) {
        
                var APP_URL = {!! json_encode(url('/')) !!};
                var url_route = APP_URL+"/user/get-dashboard-performeruser-courses-list";
                $.ajax({
                    url:url_route,
                    dataType: "json",
                    type: "POST",
                    data:{ id:valued,_token:"{{csrf_token()}}" },
                    complete: function (response) {
                        var data = JSON.parse(response.responseText);
                        var data2 = JSON.parse(response.responseText);
                         var thead = '',  tbody = '';
                            //for (var key in data[0]) {
                                thead += '<tr><th>S.No.</th><th>Category</th><th>Title</th><th>Difficulty Level</th><tr>';
                            //}
                            if(data.recordsTotal>0){
                            $.each(data.data, function (i, d) {
                                tbody += '<tr><td>' + d.sno + '</td><td>' + d.categories + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                                
                            });
                            }else{
                                tbody += '<tr><td colspan="4" style="text-align:center;">No data available in table</td></tr>';
                            }
                        var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
                        var thead = '',  tbody = '';
                        
                        thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
                            
                            if(data2.data2.length>0){
                            $.each(data2.data2, function (i, d) {
                                tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                                
                            });
                            }else{
                                tbody += '<tr><td colspan="11" style="text-align:center;">No data available in table</td></tr>';
                            }
                        var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
                        
                        callback($(tab+''+tab1)).show();    
                    },
                    error: function () {
                        $('#output').html('Bummer: there was an error!');
                    }
                });
                }
    });

</script>   
    

<script>
    $(".sdg_dashboard_topperformance").click(function () {
        $(".collapse").collapse('hide');
        var url_route = "";
        var val=$(this).text();
        $("#performertitle1").text(val);
        url_route=$(this).attr("data-url");
        
        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
        var functionalid='{{ base64_encode($functionalroleid) }}';
        var divisionid='{{ base64_encode($divisionid) }}';
        var stateid='{{ base64_encode($stateid) }}';
        var designationid='{{ base64_encode($designationid) }}';
        var userid='{{ base64_encode($userid) }}';
        
        $('.performerexample').DataTable().destroy();
        $(".performercollapseclick").click(function(){
            $('.performerexample').DataTable().destroy();
            var track_id=$(this).attr("data-url2");
            
        var table = $('.performerexample').DataTable({
            "scrollX": true,
        "processing": true,
        
        dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
                "columns": [
            {
                "target":           '0',
                "className":      'details-control' ,
                "orderable":      false,
                "data":           null,
                'createdCell':  function (td, cellData, rowData, row, col) {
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
                { "data": "attendend" },
                { "data": "office_name"}
        ],
        "order": [[1, 'asc']]
        });
        // Add event listener for opening and closing details
    $('.performerexample  tbody').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
        
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
            
             performerformat(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
   
        
        } );    
        $("#TopPerformerModal").modal('show');
        function performerformat(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
        
                var APP_URL = {!! json_encode(url('/')) !!};
                var url_route = APP_URL+"/user/get-dashboard-performeruser-courses-list";
                $.ajax({
                    url:url_route,
                    dataType: "json",
                    type: "POST",
                    data:{ id:valued,_token:"{{csrf_token()}}" },
                    complete: function (response) {
                        var data = JSON.parse(response.responseText);
                        var data2 = JSON.parse(response.responseText);
                         var thead = '',  tbody = '';
                            //for (var key in data[0]) {
                                thead += '<tr><th>S.No.</th><th>Category</th><th>Title</th><th>Difficulty Level</th><tr>';
                            //}
                            if(data.recordsTotal>0){
                            $.each(data.data, function (i, d) {
                                tbody += '<tr><td>' + d.sno + '</td><td>' + d.categories + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                                
                            });
                            }else{
                                tbody += '<tr><td colspan="4" style="text-align:center;">No data available in table</td></tr>';
                            }
                        var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
                        var thead = '',  tbody = '';
                        
                        thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
                            
                            if(data2.data2.length>0){
                            $.each(data2.data2, function (i, d) {
                                tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                                
                            });
                            }else{
                                tbody += '<tr><td colspan="11" style="text-align:center;">No data available in table</td></tr>';
                            }
                        var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
                        
                        callback($(tab+''+tab1)).show();    
                    },
                    error: function () {
                        $('#output').html('Bummer: there was an error!');
                    }
                });
                }
    });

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

<script>
// Build the chart
  Highcharts.chart('cartTrainingsInfochart1', {
    chart: {
        height: 330,
        width: 330,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
      x: 0,
          y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
      depth: 35,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
      enabled: false 
    },

    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['CRT Trainings','#c01a24', {{$niclivetraining}}, false],
            //['Live Users', '#800080',{{$nicloginuser}}, false],
            ['Webinars', '#4bb949',0, false],
            ['Seminars', '#514494',{{$nicliveseminar}}, false],
            ['Executive Briefings', '#01aaad',{{$nicliveexecutive}}, false]
        ],
        showInLegend: true
    }]
});
</script>
<script>
Highcharts.chart('cartTrainingsInfochart11', {
    chart: {
        height: 330,
        width: 330,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
      x: 0,
          y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
      depth: 35,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
      enabled: false 
    },
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['CRT Trainings','#c01a24', {{$niclivecrttrainingbystate}}, false],
            //['Live Users', '#800080',{{$nicloginuserstate}}, false],
            ['Webinars', '#4bb949',0, false],
            ['Seminars', '#514494',{{$nicliveexcutivetrainingbystate}}, false],
            ['Executive Briefings', '#01aaad',{{$nicliveseminartrainingbystate}}, false]
        ],
        showInLegend: true
    }]
});
</script>
<script>
Highcharts.chart('cartTrainingsInfochart12', {
    chart: {
        height: 330,
        width: 330,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
      x: 0,
          y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
      depth: 35,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
      enabled: false 
    },
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['CRT Trainings','#c01a24', {{$niclivetrainingrole}}, false],
            //['Live Users', '#800080',{{$nicloginuserrole}}, false],
            ['Webinars', '#4bb949',0, false],
            ['Seminars', '#514494',{{$nicliveexecutiverole}}, false],
            ['Executive Briefings', '#01aaad',{{$nicliveseminarrole}}, false]
        ],
        showInLegend: true
    }]
});
</script>
<!--CRT Training Graphs -->
<script type="text/javascript">
Highcharts.chart('cartTrainingsInfochart', {
    chart: {
        height: 330,
        width: 330,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
      depth: 35,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
      enabled: false 
    },
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total', '#ff80ff',{{$nictotaltraining}}, false],
            ['Completed','#800080',{{$niccompletedtraining}}, false],
            ['Upcoming', '#ffb20f',{{$nicupcomingtraining}}, false],
            ['Online', '#ccff33',{{$niconlinetraining}}, false],
            ['Classroom', '#804000',{{$nicclassroomtraining}}, false]
        ],
        showInLegend: true
    }]
});           
</script>
<!-- state and district -->
<script type="text/javascript">
Highcharts.chart('cartTrainingsInfochart-01', {
    chart: {
        height: 330,
        width: 330,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
      depth: 35,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
      enabled: false 
    },
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total', '#ff80ff',{{$nictotalcrttrainingbystate}}, false],
            ['Completed','#800080',{{$niccompletedtrainingbystate}}, false],
            ['Upcoming', '#ffb20f',{{$nicupcomingtrainingbystate}}, false],
            ['Online', '#ccff33',{{$niconlinecrttrainingbystate}}, false],
            ['Classroom', '#804000',{{$nicclassroomcrttrainingbystate}}, false]
        ],
        showInLegend: true
    }]
});           
</script>
<!-- ddepartment -->
<script type="text/javascript">
Highcharts.chart('cartTrainingsInfochart-02', {
    chart: {
        height: 330,
        width: 330,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
      depth: 35,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
      enabled: false 
    },
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total', '#ff80ff',{{$nictotaltrainingrole}}, false],
            ['Completed','#800080',{{$niccompletedtrainingrole}}, false],
            ['Upcoming', '#ffb20f',{{$nicupcomingtrainingrole}}, false],
            ['Online', '#ccff33',{{$niconlinetrainingrole}}, false],
            ['Classroom', '#804000',{{$nicclassroomtrainingrole}}, false]
        ],
        showInLegend: true
    }]
});           
</script>
<!-- E-learning Graph  -->
<script type="text/javascript">
Highcharts.chart('E-LearningCoursesInfoChart', {
    chart: {
        height: 330,
        width: 330,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
     legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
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
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    },
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total Courses','#4dc4ff',{{$coursescount}}, false],
            ['Total Users','#8bc94d',{{$nicetotaluser}}, false],
            ['Active Users','#ffe548',{{$niceactiveuser}}, false],
            ['Most Popular', '#a16122',{{$nictopcoursecompleted}}, false],
            ['Top Performers', '#3a7fd5',{{$nictopperformer}}, false],
            ['Course Accessed', '#ff9933',{{$coursesaccessedby}}, false],
            ['Live Users', '#003399',0, false]
        ],
        showInLegend: true
    }]
});
</script>
<!-- elearining for state and district -->
<script type="text/javascript">
Highcharts.chart('E-LearningCoursesInfoChart-01', {
    chart: {
        height: 330,
        width: 330,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
     legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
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
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    },
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total Courses','#4dc4ff',{{$coursescount}}, false],
            ['Total Users','#8bc94d',{{$nicetotaluserstate}}, false],
            ['Active Users','#ffe548',{{$niceactiveuserstate}}, false],
            ['Most Popular', '#a16122',{{$nictopcoursecompleted}}, false],
            ['Top Performers', '#3a7fd5',{{$nictopperformerstate}}, false],
            ['Course Accessed', '#ff9933',{{$coursesaccessedbystate}}, false],
            ['Live Users', '#003399',0, false]
        ],
        showInLegend: true
    }]
});
</script>
<!-- elearning for department -->
<script type="text/javascript">
Highcharts.chart('E-LearningCoursesInfoChart-02', {
    chart: {
        height: 330,
        width: 330,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
     legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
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
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    },
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total Courses','#4dc4ff',{{$coursescountrole}}, false],
            ['Total Users','#8bc94d',{{$nicetotaluserrole}}, false],
            ['Active Users','#ffe548',{{$niceactiveuserrole}}, false],
            ['Most Popular', '#a16122',{{$nictopcoursecompletedrole}}, false],
            ['Top Performers', '#3a7fd5',{{$nictopperformerrole}}, false],
            ['Course Accessed', '#ff9933',0, false],
            ['Live Users', '#003399',0, false]
        ],
        showInLegend: true
    }]
});
</script>
<!-- Nichearea Chart  -->
<script type="text/javascript">
Highcharts.chart('nichearea', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 235,
        width:100,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total Area','#a16122',{{$totalnichearea}}, false],
            ['Total Courses','#000066',{{$totalnicheareacoursescount}}, false],
            ['Total Trained Users', '#800080',{{$totalnicheareausercountlist}}, false]
        ],
        showInLegend: true
    }]
});
</script>
<!-- Nichearea Chart  -->
<script type="text/javascript">
Highcharts.chart('nichearea-01', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 235,
        width:100,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total Area','#a16122',{{$totalnicheareastate}}, false],
            ['Total Courses','#000066',{{$totalnicheareacoursestate}}, false],
            ['Total Trained Users', '#800080',{{$totalnicheareausercountstate}}, false]
        ],
        showInLegend: true
    }]
});
</script>
<!-- Nichearea Chart  -->
<script type="text/javascript">
Highcharts.chart('nichearea-02', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 235,
        width:100,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total Area','#a16122',0, false],
            ['Total Courses','#000066',0, false],
            ['Total Trained Users', '#800080',0, false]
        ],
        showInLegend: true
    }]
});
</script>

<!-- Test Chart  -->
<script type="text/javascript">
Highcharts.chart('test', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 235,
        width:100,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total','#003399',0, false],
            ['Total Participants','#006666',0, false],
            ['Best Performers', '#008099',0, false]
        ],
        showInLegend: true
    }]
});
</script>
<script type="text/javascript">
Highcharts.chart('test-01', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 235,
        width:100,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total ','#003399',0, false],
            ['Total Participants','#006666',0, false],
            ['Best Performers', '#008099',0, false]
        ],
        showInLegend: true
    }]
});
</script>
<script type="text/javascript">
Highcharts.chart('test-02', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 235,
        width:100,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total ','#003399',0, false],
            ['Total Participants','#006666',0, false],
            ['Best Performers', '#008099',0, false]
        ],
        showInLegend: true
    }]
});
</script>
<!-- tech Quiz -->
<script type="text/javascript">
Highcharts.chart('techquiz', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 235,
        width:100,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total','#669900',0, false],
            ['Total Courses','#ff99ff',0, false],
            ['Best Performers', '#800099',0, false]
        ],
        showInLegend: true
    }]
});
</script>
<script type="text/javascript">
Highcharts.chart('techquiz-01', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 235,
        width:100,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total','#669900',0, false],
            ['Total Courses','#ff99ff',0, false],
            ['Best Performers', '#800099',0, false]
        ],
        showInLegend: true
    }]
});
</script>
<script type="text/javascript">
Highcharts.chart('techquiz-02', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 235,
        width:100,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total','#669900',0, false],
            ['Total Courses','#ff99ff',0, false],
            ['Best Performers', '#800099',0, false]
        ],
        showInLegend: true
    }]
});
</script>
<!-- Webinar Chart  -->
<script type="text/javascript">
Highcharts.chart('webinarsInfoChart', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 235,
        width:100,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total', '#e69900',0, false],
            ['Presented','#a16122',0, false],
            ['Upcoming', '#800080',0, false],
            ['Technology Area', '#ff4000',0, false]
        ],
        showInLegend: true
    }]
});
</script>
<!-- state and distict webinars-->
<script type="text/javascript">
Highcharts.chart('webinarsInfoChart-01', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 235,
        width:100,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total', '#e69900',0, false],
            ['Presented','#a16122',0, false],
            ['Upcoming', '#800080',0, false],
            ['Technology Area', '#ff4000',0, false]
        ],
        showInLegend: true
    }]
});
</script>
<!-- Webinar Role Chart  -->
<script type="text/javascript">
Highcharts.chart('webinarsInfoChart-02', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 235,
        width:100,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total', '#e69900',0, false],
            ['Presented','#a16122',0, false],
            ['Upcoming', '#800080',0, false],
            ['Technology Area', '#ff4000',0, false]
        ],
        showInLegend: true
    }]
});
</script>
<!-- Excutive Breifeing  -->
<script type="text/javascript">
Highcharts.chart('executiveBriefingsInfoChart', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 35,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total', '#ff1a1a',{{$nictotalexecutive}}, false],
            ['Completed','#97460b',{{$niccompletedexecutive}}, false],
            ['Upcoming', '#8e9521',{{$nicupcomingexecutive}}, false],
            ['Online', '#800000',{{$niconlineexecutive}}, false],
            ['Classroom', '#862d2d',{{$nicclassroomexecutive}}, false]
        ],
        showInLegend: true
    }]
});
</script>
<!-- state and distinct -->
<script type="text/javascript">
Highcharts.chart('executiveBriefingsInfoChart-01', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 35,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total', '#ff1a1a',{{$nictotalexcutivetrainingbystate}}, false],
            ['Completed','#97460b',{{$niccompletedexecutivebystate}}, false],
            ['Upcoming', '#8e9521',{{$nicupcomingexecutivebystate}}, false],
            ['Online', '#800000',{{$niconlineexcutivetrainingbystate}}, false],
            ['Classroom', '#862d2d',{{$nicclassroomexcutivetrainingbystate}}, false]
        ],
        showInLegend: true
    }]
});
</script>
<!-- state and distinct -->
<script type="text/javascript">
Highcharts.chart('executiveBriefingsInfoChart-02', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
            x: 0,
            y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 35,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total', '#ff1a1a',{{$nictotalexecutiverole}}, false],
            ['Completed','#97460b',{{$niccompletedexecutiverole}}, false],
            ['Upcoming', '#8e9521',{{$nicupcomingexecutiverole}}, false],
            ['Online', '#800000',{{$niconlineexecutiverole}}, false],
            ['Classroom', '#862d2d',{{$nicclassroomexecutiverole}}, false]
        ],
        showInLegend: true
    }]
});
</script>
<!-- seminar Report chart -->
<script type="text/javascript">
Highcharts.chart('seminarsInfoChart', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 35,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total', '#ff1a1a',{{$nictotalseminar}}, false],
            ['Organised','#385dc0',{{$niccompletedseminar}}, false],
            ['Upcoming', '#800080',{{$nicupcomingseminar}}, false],
            ['Online', '#C8FF33',{{$niconlineseminar}}, false],
            ['Classroom', '#862d2d',{{$nicclassroomseminar}}, false]
        ],
        showInLegend: true
    }]
});
</script>
<!-- Seminar State Report Chart -->
<script type="text/javascript">
Highcharts.chart('seminarsInfoChart-01', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 35,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total', '#ff1a1a',{{$nictotalseminartrainingbystate}}, false],
            ['Organised','#385dc0',{{$niccompletedseminarbystate}}, false],
            ['Upcoming', '#800080',{{$nicupcomingseminarbystate}}, false],
            ['Online', '#C8FF33',{{$niconlineseminartrainingbystate}}, false],
            ['Classroom', '#862d2d',{{$nicclassroomseminartrainingbystate}}, false]
        ],
        showInLegend: true
    }]
});
</script>
<!-- Seminar Functional role Report Chart -->
<script type="text/javascript">
Highcharts.chart('seminarsInfoChart-02', {
    chart: {
        height: 320,
        width: 320,
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: null
    },
    legend: {
        itemStyle: {
            color: '#000000',
            fontWeight: 'normal',
            fontSize:'10px',
       x: 0,
        y: 0
        }
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        depth: 35,
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '{point.y}'
            }
        }
    },
    tooltip:{
        enabled: false 
    }, 
    series: [{
        type: 'pie',
        allowPointSelect: true,
        keys: ['name', 'color','y', 'selected', 'sliced'],
        data: [
            ['Total', '#ff1a1a',{{$nictotalseminarrole}}, false],
            ['Organised','#385dc0',{{$niccompletedseminarrole}}, false],
            ['Upcoming', '#800080',{{$nicupcomingseminarrole}}, false],
            ['Online', '#C8FF33',{{$niconlineseminarrole}}, false],
            ['Classroom', '#862d2d',{{$nicclassroomseminarrole}}, false]
        ],
        showInLegend: true
    }]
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
            
            if(stateID==""){
                stateID="0";
                divisionID="0";
                functionalroleID="0";
                designationID="0";
            }else{
                stateID=stateID;
                divisionID="0";
                functionalroleID="0";
                designationID="0";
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
         
            
            if(functionalroleID==""){
                functionalroleID="0";
                divisionID="0";
                designationID="0";
            }else{
                functionalroleID=functionalroleID;
                divisionID="0";
                designationID="0";
            }
            if(stateID==""){
                stateID="0";
            }else{
                stateID=stateID;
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
                designationID="0";
            }else{
                divisionID=divisionID;
                designationID="0";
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
            
            if(sstateID==""){
                sstateID="0";
                sdivisionID="0";
                sfunctionalroleID="0";
                sdesignationID="0";
            }else{
                sstateID=sstateID;
                sdivisionID="0";
                sfunctionalroleID="0";
                sdesignationID="0";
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
                                if(stdkey=="user"){
                                    $('select[name="suser_id"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                                }if(stdkey=="nicfunctionalrole"){
                                    $('select[name="sfunctionalrole_id"]').append('<option value="'+ val.id +'">'+ val.role_name +'</option>');
                                }if(stdkey=="nicdivision"){
                                    $('select[name="sdivision_id"]').append('<option value="'+ val.id +'">'+ val.department_name +'</option>');
                                }if(stdkey=="nicdesignation"){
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
         
            if(sfunctionalroleID==""){
                sfunctionalroleID="0";
                sdivisionID="0";
                sdesignationID="0";
            }else{
                sfunctionalroleID=sfunctionalroleID;
                sdivisionID="0";
                sdesignationID="0";
            }
            if(sstateID==""){
                sstateID="0";
            }else{
                sstateID=sstateID;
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
                                
                                if(stdkey1=="nicdivision"){
                                    $('select[name="sdivision_id"]').append('<option value="'+ val1.divid +'">'+ val1.department_name +'</option>');
                                }if(stdkey1=="nicdesignation"){
                                    $('select[name="sdesignation_id"]').append('<option value="'+ val1.did +'">'+ val1.designation +'</option>');
                                }if(stdkey1=="users"){
                                    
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
                sdesignationID="0";
            }else{
                sdivisionID=sdivisionID;
                sdesignationID="0";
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
                                if(stdkey=="user"){
                                    $('select[name="suser_id"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                                }if(stdkey=="nicdesignation"){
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
<script>
var url_route = "";
var startdate='{{ $startdate }}';
var enddate='{{ $enddate }}';
var functionalid='{{ base64_encode($functionalroleid) }}';
var divisionid='{{ base64_encode($divisionid) }}';
var stateid='{{ base64_encode($stateid) }}';
var designationid='{{ base64_encode($designationid) }}';
var userid='{{ base64_encode($userid) }}';
var track_id;

  $(".dg_dashboard_niche_course").click(function(){
    $(".collapse").collapse('hide');
    
    
        var val=$(this).text();
        $("#nichecoursetitle1").text("Area");
        url_route=$(this).attr("data-url");
    
        startdate='{{ $startdate }}';
        enddate='{{ $enddate }}';
        functionalid='{{ base64_encode($functionalroleid) }}';
        divisionid='{{ base64_encode($divisionid) }}';
        stateid='{{ base64_encode($stateid)}}';
        designationid='{{ base64_encode($designationid) }}';
        userid='{{ base64_encode($userid) }}';
        
    
    $('.nichecourseexample').DataTable().destroy();
      
    $(".totalnichearea").modal('show');
  });
  
  //===========================================================================
  $(".nichecoursecollapseclick").click(function(){
    
    $('.nichecourseexample').DataTable().destroy();
    track_id=$(this).attr("data-url2");
    
    table = $('.nichecourseexample').DataTable( {  
    "scrollX": true,
    "processing": true,
        
      dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
      "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
          
          "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                   },
        
          "columns": [
              {
          "target":     '0',
          "className":      'details-control' ,
          "orderable":      false,
          "data":           null,
          "createdCell":  function (td, cellData, rowData, row, col) {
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
    
    
  });
  //===========================================================================
  // Add event listener for opening and closing details
    $('.nichecourseexample').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
    var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
      // Open this row
             formatniche3(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
  //===========================================================================
  function formatniche3(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
    
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-courses";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty</th><th>Participants</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td><td>' + d.participants + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="4" style="text-align:center;">No data available in table</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable nichecourseexample">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }

//===========================================================================
</script>

<script>
var url_route = "";
var startdate='{{ $startdate }}';
var enddate='{{ $enddate }}';
var functionalid='{{ base64_encode($functionalroleid) }}';
var divisionid='{{ base64_encode($divisionid) }}';
var stateid='{{ base64_encode($stateid) }}';
var designationid='{{ base64_encode($designationid) }}';
var userid='{{ base64_encode($userid) }}';
var track_id;

  $(".dg_dashboard_niche_total_course").click(function(){
      $(".collapse").collapse('hide');
        var val=$(this).text();
        $("#nichecoursetitle11").text(val);
        url_route=$(this).attr("data-url");
    
        startdate='{{ $startdate }}';
        enddate='{{ $enddate }}';
        functionalid='{{ base64_encode($functionalroleid) }}';
        divisionid='{{ base64_encode($divisionid) }}';
        stateid='{{ base64_encode($stateid)}}';
        designationid='{{ base64_encode($designationid) }}';
        userid='{{ base64_encode($userid) }}';
        
        $('.nichecourseexample1').DataTable().destroy();
        $(".totalnicheareacourse").modal('show');
  });
  
  //===========================================================================
  $(".nichecoursecollapseclick1").click(function(){
    
    $('.nichecourseexample1').DataTable().destroy();
    track_id=$(this).attr("data-url2");
    
    table = $('.nichecourseexample1').DataTable( {  
    "scrollX": true,
    "processing": true,
        
      dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
      "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
          
          "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,_token:"{{csrf_token()}}" }
                   },
        
          "columns": [
              {
          "target":     '0',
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
                { "data": "difficulty" },
                { "data": "participants" }
      ],
      "order": [[1, 'asc']]
    
    });
    
    
  });
  //===========================================================================
  // Add event listener for opening and closing details
    $('.nichecourseexample1').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
      // Open this row
             format31(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
  //===========================================================================
  function format31(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-courses-user";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Name</th><th>Designation</th><th>Functional Role</th><th>Division</th><th>Office Name</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.fullname + '</td><td>' + d.designation + '</td><td>' + d.functional_role + '</td><td>' + d.division + '</td><td>' + d.office_name + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="6" style="text-align:center;">No data available in table</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable nichecourseexample1">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }

//===========================================================================

</script>
<script>
var url_route = "";
var startdate='{{ $startdate }}';
var enddate='{{ $enddate }}';
var functionalid='{{ base64_encode($functionalroleid) }}';
var divisionid='{{ base64_encode($divisionid) }}';
var stateid='{{ base64_encode($stateid) }}';
var designationid='{{ base64_encode($designationid) }}';
var userid='{{ base64_encode($userid) }}';
var track_id;

    $(".dg_dashboard_niche_total_user").click(function(){
        $(".collapse").collapse('hide');
        var val=$(this).text();
        $("#nichecoursetitle11").text(val);
        url_route=$(this).attr("data-url");
    
        startdate='{{ $startdate }}';
        enddate='{{ $enddate }}';
        functionalid='{{ base64_encode($functionalroleid) }}';
        divisionid='{{ base64_encode($divisionid) }}';
        stateid='{{ base64_encode($stateid)}}';
        designationid='{{ base64_encode($designationid) }}';
        userid='{{ base64_encode($userid) }}';
        
        $('.nichetotaluser').DataTable().clear().destroy();
      var table = $('.nichetotaluser').DataTable( {
        "scrollX": true,
        "processing": true,
        
          dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                },
        
            "columns": [
              {
                "target":     '0',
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
    //===========================================================================
    // Add event listener for opening and closing details
    $('.nichetotaluser').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
          format31(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
    $(".totalnicheareauser").modal('show');
  //===========================================================================
  function format31(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-user-courses";
        $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
            data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
            complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="3" style="text-align:center;">No data available in table</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable nichecourseexample1">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }
});
//===========================================================================

</script>


<script>
var url_route = "";
var startdate='{{ $startdate }}';
var enddate='{{ $enddate }}';
var functionalid='{{ base64_encode($functionalroleid) }}';
var divisionid='{{ base64_encode($divisionid) }}';
var stateid='{{ base64_encode($stateid) }}';
var designationid='{{ base64_encode($designationid) }}';
var userid='{{ base64_encode($userid) }}';
var track_id;

  $(".sdg_dashboard_niche_course").click(function(){
    $(".collapse").collapse('hide');
    
    
        var val=$(this).text();
        $("#statenichecoursetitle1").text("Area");
        url_route=$(this).attr("data-url");
    
      startdate='{{ $startdate }}';
      enddate='{{ $enddate }}';
     functionalid='{{ base64_encode($functionalroleid) }}';
        divisionid='{{ base64_encode($divisionid) }}';
        stateid='{{ base64_encode($stateid)}}';
        designationid='{{ base64_encode($designationid) }}';
        userid='{{ base64_encode($userid) }}';
        
    
    $('.statenichecourseexample').DataTable().destroy();
      
    $(".statetotalnichearea").modal('show');
  });
  
  //===========================================================================
  $(".nichecoursecollapseclick").click(function(){
    
    $('.statenichecourseexample').DataTable().destroy();
    track_id=$(this).attr("data-url2");
    
    table = $('.statenichecourseexample').DataTable( {  
    "scrollX": true,
    "processing": true,
        
      dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
      "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
          
          "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                   },
        
          "columns": [
              {
          "target":     '0',
          "className":      'details-control' ,
          "orderable":      false,
          "data":           null,
          "createdCell":  function (td, cellData, rowData, row, col) {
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
    
    
  });
  //===========================================================================
  // Add event listener for opening and closing details
    $('.statenichecourseexample').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
    var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
      // Open this row
             formatnichestate3(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
  //===========================================================================
  function formatnichestate3(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
    
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-courses";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty</th><th>Participants</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td><td>' + d.participants + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="4" style="text-align:center;">No data available in table</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable statenichecourseexample">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }

//===========================================================================
</script>

<script>
var url_route = "";
var startdate='{{ $startdate }}';
var enddate='{{ $enddate }}';
var functionalid='{{ base64_encode($functionalroleid) }}';
var divisionid='{{ base64_encode($divisionid) }}';
var stateid='{{ base64_encode($stateid) }}';
var designationid='{{ base64_encode($designationid) }}';
var userid='{{ base64_encode($userid) }}';
var track_id;

  $(".sdg_dashboard_niche_total_course").click(function(){
      $(".collapse").collapse('hide');
        var val=$(this).text();
        $("#nichecoursetitle11").text(val);
        url_route=$(this).attr("data-url");
    
        startdate='{{ $startdate }}';
        enddate='{{ $enddate }}';
        functionalid='{{ base64_encode($functionalroleid) }}';
        divisionid='{{ base64_encode($divisionid) }}';
        stateid='{{ base64_encode($stateid)}}';
        designationid='{{ base64_encode($designationid) }}';
        userid='{{ base64_encode($userid) }}';
        
        $('.nichecourseexample1').DataTable().destroy();
        $(".totalnicheareacourse").modal('show');
  });
  
  //===========================================================================
  $(".nichecoursecollapseclick1").click(function(){
    
    $('.nichecourseexample1').DataTable().destroy();
    track_id=$(this).attr("data-url2");
    
    table = $('.nichecourseexample1').DataTable( {  
    "scrollX": true,
    "processing": true,
        
      dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
      "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
          
          "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,_token:"{{csrf_token()}}" }
                   },
        
          "columns": [
              {
          "target":     '0',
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
                { "data": "difficulty" },
                { "data": "participants" }
      ],
      "order": [[1, 'asc']]
    
    });
    
    
  });
  //===========================================================================
  // Add event listener for opening and closing details
    $('.nichecourseexample1').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
      // Open this row
             format31(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
  //===========================================================================
  function format31(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-courses-user";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Name</th><th>Designation</th><th>Functional Role</th><th>Division</th><th>Office Name</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.fullname + '</td><td>' + d.designation + '</td><td>' + d.functional_role + '</td><td>' + d.division + '</td><td>' + d.office_name + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="6" style="text-align:center;">No data available in table</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable nichecourseexample1">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }

//===========================================================================

</script>
<script>
var url_route = "";
var startdate='{{ $startdate }}';
var enddate='{{ $enddate }}';
var functionalid='{{ base64_encode($functionalroleid) }}';
var divisionid='{{ base64_encode($divisionid) }}';
var stateid='{{ base64_encode($stateid) }}';
var designationid='{{ base64_encode($designationid) }}';
var userid='{{ base64_encode($userid) }}';
var track_id;

    $(".sdg_dashboard_niche_total_user").click(function(){
        $(".collapse").collapse('hide');
        var val=$(this).text();
        $("#nichecoursetitle11").text(val);
        url_route=$(this).attr("data-url");
    
        startdate='{{ $startdate }}';
        enddate='{{ $enddate }}';
        functionalid='{{ base64_encode($functionalroleid) }}';
        divisionid='{{ base64_encode($divisionid) }}';
        stateid='{{ base64_encode($stateid)}}';
        designationid='{{ base64_encode($designationid) }}';
        userid='{{ base64_encode($userid) }}';
        
        $('.nichetotaluser').DataTable().clear().destroy();
      var table = $('.nichetotaluser').DataTable( {
        "scrollX": true,
        "processing": true,
        
          dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
                },
        
            "columns": [
              {
                "target":     '0',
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
    //===========================================================================
    // Add event listener for opening and closing details
    $('.nichetotaluser').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
          format31(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
    $(".totalnicheareauser").modal('show');
  //===========================================================================
  function format31(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-user-courses";
        $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
            data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
            complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="3" style="text-align:center;">No data available in table</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable nichecourseexample1">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }
});
//===========================================================================

</script>

    
    </body>
</html>