@include('backend.header-dg-dashboard')
<style>
.CustomModal div.dataTables_filter, .Alert-Dash div.dataTables_filter, .most-engagement-dash div.dataTables_filter {
    position: absolute;
    top: 1px;
    right: 55px;
    color: #555;
    font-size: 21px;
    margin-right: 33%;
    padding-right: 150px;
}
.filterPanelSt .form-control {
    font-size: 14px;
    padding-left: 0;
    color: #000;
    font-weight: 400;
    height: 40px;
    border: 1px solid #d2d2d1;
}
td.details-control1 {
    background: url('http://localhost/elearn0404/public/img/details_open.png') no-repeat center center;
    cursor: pointer;
}
tr.shown td.details-control1 {
    background: url('http://localhost/elearn0404/public/img/details_close.png') no-repeat center center;
} 

button#ftrbtn1.active{
  margin-top: 15px !important;
}
button#ftrbtn11.active{
  margin-top: 15px !important;
}
button#ftrbtn12.active{
  margin-top: 15px !important;
}

button#totalcourseuser.filtercoursedata {
    width: 29px;
    height: 37px;
}

button.training1 {
    width: 29px;
    height: 37px;
}
button.training2 {
    width: 29px;
    height: 37px;
}
.topperformer {
	width: 38;
	height: 38px;
	margin-left: 1%;
}
.coursesTableArea {
  cursor: context-menu;
}

#totalcourseuser {
  width: 38;
  height: 38;
  color: aliceblue;
}
#training_filter1 {
 
  height: 38;
  color: aliceblue;
  width: 38;
}
#training_filter2 { 
  height: 38;
  color: aliceblue;
  width: 38;
}
.scene.scene--card {
  padding: 20;
  padding-top: 50;
}
div.dataTables_processing {
  z-index: 1500;
}
.card {
    
    background-color: transparent !important;
    border: 1px solid transparent !important;
   
}

/* table.dataTable td.dataTables_empty, table.dataTable th.dataTables_empty {
    text-align: center;
   
    visibility: hidden;
} */
</style>


<!--./header Section-->
<div class="New_Dashboard"> 
  <div class="col-xs-12 ">
    <nav>
      <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist"> 
        <a class="nav-item nav-link" style="margin:0 !important;" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true"><img src="{{asset('newdashboard/images/icon_india_figure.png')}}" style="    display: block; margin: auto;"> PAN India</a>
        <a class="nav-item nav-link" style="margin:0 !important;" id="nav-contact-tab" data-toggle="tab" href="#nav-contact" role="tab" aria-controls="nav-contact" aria-selected="false"><img src="{{asset('newdashboard/images/icon_scheme.png')}}" style="display: block; margin: auto;" > Head Quarter </a> 
        <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="false"><img src="{{asset('newdashboard/images/icon_state.png')}}" style="display: block; margin: auto;"> State</a> 
         
      </div>
    </nav>
    <!-- PAN India Section Start -->
    <div class="tab-content py-3 px-3 px-sm-0" id="nav-tabContent">
      <div class="tab-pane fade" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              
              
            </div>
            <div id="slider-1"> 
              
              <!--0-->
              
              <!--./0--> 
              
              <!--01-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-1">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/05.png')}}" /></div>
                    <h4 class="counter">Trainings </h4>
                    <h2 class="count"> {{$crttrainingcount}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="cartTrainingsInfochart" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-training="0" data-url="{{route('admin.dashboard_total_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Trainings</a></td>
                              <td class="text-right"><span>{{$crttrainingcount}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-training="1" data-url="{{route('admin.dashboard_online_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Online Trainings</a></td>
                              <td class="text-right"><span>{{$niconlinetraining}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-training="2" data-url="{{route('admin.dashboard_classroom_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Classroom Trainings</a></td>
                              <td class="text-right"><span>{{$nicclassroomtraining}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-training="3" data-url="{{route('admin.dashboard_completed_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed Trainings</a></td>
                              <td class="text-right"><span>{{$niccompletedtraining}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-training="4" data-url="{{route('admin.dashboard_upcoming_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming Trainings</a></td>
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
                  <!-- <div class="coursesPanelAreaBottom">
                 <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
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
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="E-LearningCoursesInfoChart" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        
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
                           
                            <!-- <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Courses Accessed </td>
                              <td class="text-right"><span>{{$coursesaccessedby}}</span></td>
                            </tr> -->
                          </table>
                        </div>
                        <!--./chart table--> 
                        
                      </div>
                      <!--./back--> 
                      
                    </div>
                  </div>
                  
                  <!--./flip-->
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
                </div>
                <!--./chart--> 
                
              </div>



             

              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-3">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/02.png')}}" /></div>
                    <h4 class="counter">Webinars</h4>
                    <h2 class="count">{{$totalpanwebinars}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="webinarsInfoChart" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                        <tr>
                            <td><a href="javascript:void(0);" class="panwebinarstotal" id="Total Webinars" data-url="{{route('admin.panwebinarstotal.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>Total</a></td>
                            <td class="text-right"><span>{{$totalpanwebinars}}</span></td>
                        </tr>
                          <tr>
                          <td><a href="javascript:void(0);" class="panwebinarstotal"  id="Presented Webinars"  data-url="{{route('admin.panwebinarspresented.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>Presented</a></td>
                       <td class="text-right"><span>{{$presentedpanwebinars}}</span></td>
                        </tr>
                        <tr>
                        <td><a href="javascript:void(0);" class="panwebinarstotal" id="Upcoming Webinars" data-url="{{route('admin.panwebinarsupcoming.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>Upcoming</a></td>
                         <td class="text-right"><span>{{$upcomingpanwebinars}}</span></td>
                      </tr>  
                      
                      <tr>
                        <td><a href="javascript:void(0);" class="toppresenter" id="Upcoming Webinars" data-url="{{route('admin.toptenpresenter.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>Top 10 Presenter</a></td>
                         <td class="text-right"><span>10</span></td>
                      </tr>   
                          </table>
                        </div>
                        <!--./chart table--> 
                        
                      </div>
                      <!--./back--> 
                      
                    </div>
                  </div>
                  
                  <!--./flip-->
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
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
                            <h2 class="count"> {{$totalnicheareahq}}</h2>
                        </div>
                        <div class="scene scene--card">
                          <div class="card5"> 
                              <div class="card__face card__face--back highcharts-figure">
                                <div id="nichearea" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--front"> 
                                <div class="coursesTableArea colorTableArea-1">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td><a href="javascript:void(0);" class="dg_dashboard_niche_course" data-url="{{route('admin.admin_dashboard_dashboard_niche_courses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Area</a></td>
                                        <td class="text-right"><span>{{$totalnicheareahq}}</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" class="dg_dashboard_niche_total_course" data-url="{{route('admin.subcategory_niche_courses_list.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total E-learning Courses</a></td>
                                        <td class="text-right"><span>{{$totalnicheareacoursescount}}</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" class="dg_dashboard_niche_total_user" data-url="{{route('admin.subcategory_niche_user_list.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>Trained users through  E-learning Courses</a></td>
                                        <td class="text-right"><span>{{$totalnicheareausercountlist}}</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" class="dg_dashboard_niche_total_trng" data-url="{{route('admin.subcategory_niche_courses_list_trng.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total ClassRoom Trainings</a></td>
                                        <td class="text-right"><span>{{$trainingnichepan}}</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" class="dg_dashboard_niche_total_user_trng" data-url="{{route('admin.subcategory_niche_user_list_trng.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>Trained users through trainings</a></td>
                                        <td class="text-right"><span>{{$totaltrainedtrngdatanichearea}}</span></td>
                                      </tr>
                                    </table>
                                </div>
                              </div>

                          </div>

                          
                          
                        </div>
                        <!-- <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div> -->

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
                              <div class="card__face card__face--back highcharts-figure">
                                <div id="test" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--front"> 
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
                        <!-- <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div> -->

                    </div>
                  </div> 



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
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="cartTrainingsInfochart1" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                 
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_live_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> CRT Trainings</a></td>
                              <td class="text-right"><span>{{$niclivetraining}}</span></td>
                            </tr>
                            
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Webinars</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_live_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Executive Briefings</a></td>
                              <td class="text-right"><span>{{$nicliveexecutive}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_live_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Seminars</a></td>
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
                  <!-- <div class="coursesPanelAreaBottom">
                  <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
                </div>
                <!--./chart--> 
                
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
                              <div class="card__face card__face--back highcharts-figure">
                                <div id="techquiz" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--front"> 
                                <div class="coursesTableArea colorTableArea-1">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Domains</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> No. of Quiz</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> No. of Participants</td>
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
                        <!-- <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div> -->

                    </div>
                  </div>  
              <!--03-->
            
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
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="executiveBriefingsInfoChart" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_total_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total</a></td>
                              <td class="text-right"><span>{{$nictotalexecutive}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed </a></td>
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
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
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
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="seminarsInfoChart" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        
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
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_upcoming_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming</a></td>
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
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
                </div>
                <!--./chart--> 
                
              </div>
              <!--./05--> 
            </div>
          </div>
          
        </div>
      </div>

        <!--- State Section Start -->
        <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
          <div class="container">
        
              <div class="row">
              <div id="slider-2"> 
                <!--0-->
                
              <!--./0--> 
              <!--01-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-1">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/05.png')}}" /></div>
                    <h4> Trainings </h4>
                    <h2 class="count">{{$nictrainingbystate}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="cartTrainingsInfochart-01" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-training="0" data-url="{{route('admin.dashboard_total_training_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Trainings</a></td>
                              <td class="text-right"><span>{{$nictrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-training="1" data-url="{{route('admin.dashboard_online_training_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Online Trainings</a></td>
                              <td class="text-right"><span>{{$niconlinecrttrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-training="2" data-url="{{route('admin.dashboard_classroom_training_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Classroom Trainings</a></td>
                              <td class="text-right"><span>{{$nicclassroomcrttrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-training="3" data-url="{{route('admin.dashboard_completed_training_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed Trainings</a></td>
                              <td class="text-right"><span>{{$niccompletedtrainingbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-training="4" data-url="{{route('admin.dashboard_upcoming_training_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming Trainings</a></td>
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
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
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
                    <h2 class="count">{{$coursescountstate}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="E-LearningCoursesInfoChart-01" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);" class="dg_dashboard_course" data-url="{{route('admin.dashboard_dashboard_courses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Courses</a></td>
                              <td class="text-right"><span>{{$coursescountstate}}</span></td>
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
                              <td><a href="javascript:void(0);" class="dg_dashboard_state_topcourse" data-url="{{route('admin.dashboard_dashboard_state_topcourses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Most Popular Courses</a></td>

                              <td class="text-right"><span>{{$nictopcoursecompleted}}</span></td>
                            </tr>
                <tr>
                              <td><a href="javascript:void(0);" class="sdg_dashboard_topperformance" data-url="{{route('admin.states_dashboard_dashboard_topperformers.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Top Performers </a></td>
                              <td class="text-right"><span>{{$nictopperformerstate}}</span></td>
                            </tr>
                           
                            <!-- <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Courses Accessed </td>
                             
                            </tr> -->
                          </table>
                        </div>
                        <!--./chart table--> 
                      </div>
                      <!--./back--> 
                    </div>
                  </div>
                  <!--./flip-->
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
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
                            <h2 class="count">{{$totalnicheareahq}}</h2>
                        </div>
                        <div class="scene scene--card">
                          <div class="card5"> 
                              <div class="card__face card__face--back highcharts-figure">
                                <div id="nichearea-01" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--front"> 
                                <div class="coursesTableArea colorTableArea-1">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td><a href="javascript:void(0);" class="sdg_dashboard_niche_course" data-url="{{route('admin.admin_dashboard_dashboard_niche_courses_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Area</a></td>
                                        <td class="text-right"><span>{{$totalnicheareahq}}</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" class="sdg_dashboard_niche_total_course" data-url="{{route('admin.subcategory_niche_courses_list_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total E-learning Courses</a></td>
                                        <td class="text-right"><span>{{$totalnicheareacoursescount}}</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" class="sdg_dashboard_niche_total_user" data-url="{{route('admin.subcategory_niche_user_list_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Trained users through  E-learning Courses</a></td>
                                        <td class="text-right"><span>{{$totalnicheareausercountstate}}</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" class="dg_dashboard_niche_total_trng" data-url="{{route('admin.subcategory_niche_courses_list_trngstate.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>Total Trainings</a></td>
                                        <td class="text-right"><span>1</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" class="dg_dashboard_niche_total_user_trng" data-url="{{route('admin.subcategory_niche_user_list_trngstate.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>Trained users through trainings</a></td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                    </table>
                                </div>
                              </div>

                          </div>

                          
                          
                        </div>
                        <!-- <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div> -->

                    </div>
                  </div> 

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
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="webinarsInfoChart-01" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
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
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
                </div>
                <!--./chart--> 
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
                              <div class="card__face card__face--back highcharts-figure">
                                <div id="test-01" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--front"> 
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
                        <!-- <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div> -->

                    </div>
                  </div> 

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
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="cartTrainingsInfochart11" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_live_training_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Trainings</a></td>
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
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
                </div>
                <!--./chart--> 
                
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
                              <div class="card__face card__face--back highcharts-figure">
                                <div id="techquiz-01" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--front"> 
                                <div class="coursesTableArea colorTableArea-1">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Domains</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> No. of Quiz</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> No. of Participants</td>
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
                        <!-- <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div> -->

                    </div>
                  </div> 
              <!--03-->
            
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
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="executiveBriefingsInfoChart-01" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_total_briefing_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total </a></td>
                              <td class="text-right"><span>{{$nicexecutivebystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_briefing_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed</a></td>
                              <td class="text-right"><span>{{$niccompletedexecutivebystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_upcoming_briefing_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming</a></td>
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
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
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
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="seminarsInfoChart-01" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_total_seminar_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total</a></td>
                              <td class="text-right"><span>{{$nicseminarbystate}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="sdg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_seminar_state.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Organised</a></td>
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
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
                </div>
                <!--./chart--> 
              </div>
              <!--./05--> 
            </div>
          </div>
          
        </div>
      </div>
      <!---HQ Section Start -->
      <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
        <div class="container">
         
        
            <div class="row">
              <div id="slider-3"> 
                <!--0-->
                
              <!--./0--> 
              <!--01-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-1">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/05.png')}}" /></div>
                    <h4> Trainings </h4>
                    <h2 class="count">{{$crttrainingcounthq}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="cartTrainingsInfochart-02" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-training="0" data-url="{{route('admin.dashboard_total_training.get_dataHQ')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Trainings</a></td>
                              <td class="text-right"><span>{{$crttrainingcounthq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-training="1" data-url="{{route('admin.dashboard_online_training.get_dataHQ')}}"><i class="fa fa-check" aria-hidden="true"></i> Online Trainings</a></td>
                              <td class="text-right"><span>{{$niconlinetraininghq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-training="2" data-url="{{route('admin.dashboard_classroom_training.get_dataHQ')}}"><i class="fa fa-check" aria-hidden="true"></i> Classroom Trainings</a></td>
                              <td class="text-right"><span>{{$nicclassroomtraininghq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-training="3" data-url="{{route('admin.dashboard_completed_training.get_dataHQ')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed Trainings</a></td>
                              <td class="text-right"><span>{{$niccompletedtraininghq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-training="4" data-url="{{route('admin.dashboard_upcoming_training.get_dataHQ')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming Trainings</a></td>
                              <td class="text-right"><span>{{$nicupcomingtraininghq}}</span></td>
                            </tr>
                            
                            
                          </table>
                        </div>
                        <!--./chart table--> 
                      </div>
                      <!--./back--> 
                    </div>
                  </div>
                  <!--./flip-->
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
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
                    <h2 class="count">{{$coursescounthq}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="E-LearningCoursesInfoChart-02" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);" class="hdg_dashboard_course" data-url="{{route('admin.dashboard_dashboard_hq_courses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Courses</a></td>
                              <td class="text-right"><span>{{$coursescounthq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);" class="dg_dashboard_hq_activeuser" data-url="{{route('admin.dashboard_dashboard_hq_totaluser.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Users</a></td>
                              <td class="text-right"><span>{{$nicetotaluserhq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);" class="dg_dashboard_hq_activeuser" data-url="{{route('admin.dashboard_dashboard_hq_activeuser.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Active Users</a></td>
                              <td class="text-right"><span>{{$niceactiveuserhq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);" class="dg_dashboard_hq_topcourse" data-url="{{route('admin.dashboard_dashboard_hq_topcourses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Most Popular Courses</a></td>
                              <td class="text-right"><span>{{$nictopcoursecompletedhq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);" class="dg_dashboard_hq_topperformance" data-url="{{route('admin.dashboard_dashboard_hq_topperformers.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Top Performers </a></td>
                              <td class="text-right"><span>{{$nictopperformerhq}}</span></td>
                            </tr>
                          
                            <!-- <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i> Courses Accessed </td>
                             
                            </tr> -->
                          </table>
                        </div>
                        <!--./chart table--> 
                      </div>
                      <!--./back--> 
                    </div>
                  </div>
                  <!--./flip-->
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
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
                            <h2 class="count"> {{$totalnicheareahq}}</h2>
                        </div>
                        <div class="scene scene--card">
                          <div class="card5"> 
                              <div class="card__face card__face--back highcharts-figure">
                                <div id="nichearea-02" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--front"> 
                                <div class="coursesTableArea colorTableArea-1">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td><a href="javascript:void(0);" class="dg_dashboard_niche_hq_course" data-url="{{route('admin.dashboard_dashboard_niche_hq_courses.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Area</a></td>
                                        <td class="text-right"><span>{{$totalnicheareahq}}</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" class="dg_dashboard_niche_total_hq_course" data-url="{{route('admin.subcategory_niche_courses_hq_list.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total E-learning Courses</a></td>
                                        <td class="text-right"><span>{{$totalnicheareacoursescounthq}}</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" id="hqnichetraineduser"  class="dg_dashboard_niche_total_user" data-url="{{route('admin.subcategory_niche_user_hq_list.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Trained users through  E-learning Courses</a></td>
                                        <td class="text-right"><span>{{$totalnicheareausercountlisthq}}</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" class="dg_dashboard_niche_total_trng" data-url="{{route('admin.hqsubcategory_niche_courses_list_trng.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total Trainings</a></td>
                                        <td class="text-right"><span>{{$trainingnichehq}}</span></td>
                                      </tr>
                                      <tr>
                                        <td><a href="javascript:void(0);" id="hqnichetrnguser" class="dg_dashboard_niche_total_user_trng" data-url="{{route('admin.hqsubcategory_niche_user_list_trng.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>Trained users through trainings</a></td>
                                        <td class="text-right"><span>{{$totaltrainedtrngdatanicheareahq}}</span></td>
                                      </tr>
                                    </table>
                                </div>
                              </div>

                          </div>

                          
                          
                        </div>
                        <!-- <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div> -->

                    </div>
                  </div> 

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
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="webinarsInfoChart-02" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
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
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
                </div>
                <!--./chart--> 
              </div>

                  <div class="col-md-12"> 
                  <!--chart-->
                  <div class="coursesPanelArea panelAreaColorBox-0">
                      <div class="colorBoxArea">
                        <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/05.png')}}" /></div>
                          <h4 class="counter">Live Events </h4>
                          <h2 class="count"> <?php echo $live = $niclivetraininghq + $nicliveseminarhq + $nicliveexecutivehq; ?></h2>
                        </div>
                        <!--flip-->
                        <div class="scene scene--card">
                          <div class="card5"> 
                            <!--front-->
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="cartTrainingsInfochart12" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_live_training.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>  CRT Trainings</a></td>
                              <td class="text-right"><span>{{$niclivetraininghq}}</span></td>
                            </tr>
                            
                            <tr>
                              <td><i class="fa fa-check" aria-hidden="true"></i>  Webinars</td>
                              <td class="text-right"><span>0</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_live_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>  Executive Briefings</a></td>
                              <td class="text-right"><span>{{$nicliveexecutivehq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_live_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i>  Seminars</a></td>
                              <td class="text-right"><span>{{$nicliveseminarhq}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                        
                      </div>
                      <!--./back--> 
                      
                    </div>
                  </div>
                  
                  <!--./flip-->
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
                </div>
                <!--./chart--> 
                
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
                              <div class="card__face card__face--back highcharts-figure">
                                <div id="test-02" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--front"> 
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
                        <!-- <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div> -->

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
                              <div class="card__face card__face--back highcharts-figure">
                                <div id="techquiz-02" class="chartArea" style="width:330px;height:330px"></div>
                              </div>
                            <div class="card__face card__face--front"> 
                                <div class="coursesTableArea colorTableArea-1">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> Domains</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> No. of Quiz</td>
                                        <td class="text-right"><span>0</span></td>
                                      </tr>
                                      <tr>
                                        <td><i class="fa fa-check" aria-hidden="true"></i> No. of Participants</td>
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
                        <!-- <div class="coursesPanelAreaBottom">
                          <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                        </div> -->

                    </div>
                  </div> 
              <!--03-->
            
              <!--./03--> 
              <!--04-->
              <div class="col-md-12"> 
                <!--chart-->
                <div class="coursesPanelArea panelAreaColorBox-4">
                  <div class="colorBoxArea">
                    <div class="coursesPanelAreaIcon"><img src="{{asset('newdashboard/images/03.png')}}" /></div>
                    <h4>Executive Briefings</h4>
                    <h2 class="count">{{$executivebrifinghq}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="executiveBriefingsInfoChart-02" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_total_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total </a></td>
                              <td class="text-right"><span>{{$executivebrifinghq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Completed </a></td>
                              <td class="text-right"><span>{{$niccompletedexecutivehq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_upcoming_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming </a></td>
                              <td class="text-right"><span>{{$nicupcomingexecutivehq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_online_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Online </a></td>
                              <td class="text-right"><span>{{$niconlineexecutivehq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_classroom_briefing.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Classroom </a></td>
                              <td class="text-right"><span>{{$nicclassroomexecutivehq}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                      </div>
                      <!--./back--> 
                    </div>
                  </div>
                  <!--./flip-->
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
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
                    <h2 class="count">{{$seminarcounthq}}</h2>
                  </div>
                  <!--flip-->
                  <div class="scene scene--card">
                    <div class="card5"> 
                      <!--front-->
                      <div class="card__face card__face--back highcharts-figure">
                        <div id="seminarsInfoChart-02" class="chartArea" style="width:330px;height:330px"></div>
                      </div>
                      <!--./front--> 
                      <!--back-->
                      <div class="card__face card__face--front"> 
                        <!--chart table-->
                        <div class="coursesTableArea colorTableArea-1">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_total_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Total </a></td>
                              <td class="text-right"><span>{{$seminarcounthq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics" data-url="{{route('admin.dashboard_completed_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Organised </a></td>
                              <td class="text-right"><span>{{$niccompletedseminarhq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics"  data-url="{{route('admin.dashboard_upcoming_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Upcoming </a></td>
                              <td class="text-right"><span>{{$nicupcomingseminarhq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics"  data-url="{{route('admin.dashboard_online_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Online </a></td>
                              <td class="text-right"><span>{{$niconlineseminarhq}}</span></td>
                            </tr>
                            <tr>
                              <td><a href="javascript:void(0);"  class="dg_dashboard_analytics"  data-url="{{route('admin.dashboard_total_seminar.get_data')}}"><i class="fa fa-check" aria-hidden="true"></i> Classroom </a></td>
                              <td class="text-right"><span>{{$nicclassroomseminarhq}}</span></td>
                            </tr>
                          </table>
                        </div>
                        <!--./chart table--> 
                      </div>
                      <!--./back--> 
                    </div>
                  </div>
                  <!--./flip-->
                  <!-- <div class="coursesPanelAreaBottom">
                    <a class="btnBox"><i class="fa fa-table" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for table view"></i> <i class="fa fa-pie-chart" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Click hear for chart view" style="display:none;"></i></a>
                  </div> -->
                </div>
                <!--./chart--> 
              </div>
              <!--./05--> 
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- PAN India Section End -->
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
            <div class="card-header" id="liveheadingOne<?php echo $track->id;?>">
              <h2 class="mb-0 collapseclick" data-url2="<?php echo base64_encode($track->id);?>">
              <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#livecollapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="livecollapseOne<?php echo $track->id;?>">{{$track->full_name}}
                <span class="fa-stack fa-2x">
                <i class="fa fa-circle fa-stack-2x"></i>
                <i class="fa fa-plus fa-stack-1x fa-inverse"></i>
                </span>
              </button>
              </h2>
            </div>
             <div id="livecollapseOne<?php echo $track->id;?>" data-area="1" data-url2="<?php echo base64_encode($track->id);?>" class="collapse" aria-labelledby="liveheadingOne<?php echo $track->id;?>" data-parent="#accordion">
              <div class="card-body">




              <div class="container" style="margin-top: -30px;">






<div class="row">
  <div class="col-md-3"></div>
  <div class="col-md-9">
    <button id="ftrbtntr1<?php echo $track->id;?>" class="Fltrbtn" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
      <form id = "total_course_filter">  
        <!--Filter by-->
        <div class="filterPanelSt divisonTop" style="display: block;" id="ftrdivtr1<?php echo $track->id;?>">
          <div class="row"> 
            <!--State Dropdown--> 
        @csrf

       



        <div class="col vMiddle" style="padding-right: 0px !important;">
              <div class="form-group customtooltip" title="Select State">
              <select class="form-control state_tr_id<?php echo $track->id;?>" id="state{{$track->id}}">
                      <option value="" selected>Select State</option>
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

          <div class="col vMiddle">
          <div class="form-group customtooltip" title="Select State">
            
            <select class="form-control training_year" name="course_yeartraining" id="course_yeartraining{{$track->id}}">
                      @foreach($trainingyears as $all)
                        <option value="{{base64_encode($all->year)}}" selected >{{$all->year}} </option>
                      @endforeach
                    </select>   
          </div>
        </div>



          <div class="col vMiddle" style="padding-right: 0px !important;">
              <div class="form-group customtooltip" title="Select Vertical">
              <select class="form-control vertical_id{{$track->id}}" id="vertical{{$track->id}}">
                      <option value="all" selected>Select Verticals</option>
                    </select>
              </div>
          </div>

            <div class="box-Ar vMiddle" >
            <button type="button" class="btn btn-danger training{{$track->id}}" action="javascript:void(0);" id="training_filter{{$track->id}}">Go</button>
                </div>
          </div>
        </div>
      </form>
  </div>
</div>
</div>
              <div class="col md-12">


                 <table  class="table table-hover nowrap table-bordered table-striped liveexample<?php echo $track->id;?>" style="width:100%">
                  <thead>
                    <tr>
                        <th data_id=""></th>
                        <th>@lang('labels.livetraining.fields.sno')</th>
                      <th>@lang('labels.livetraining.fields.vertical')</th>
                        <th>@lang('labels.livetraining.fields.title')</th>
                        <th>Participation</th>
                      <th>@lang('labels.livetraining.fields.level')</th>
                        <!-- <th>Year</th> -->
                        <th>@lang('labels.livetraining.fields.duration')</th>
                      <th class="">No. of Participants</th>
                      <th>Resource States</th>
                        <th>Organised By</th>
                        <th>@lang('labels.livetraining.fields.address')</th>
                    </tr>
                    <!-- <tr class="lsearch">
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
                    </tr> -->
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
  
<!-- Niche Total User Modal Popup -->
<div class="modal CustomModal totalnicheareauser">
    <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Total Trained Users</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>     


        
        
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <button id="ftrbtnnicheareatcu" class="Fltrbtn active" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
                <form id = "total_filter">  
                  <!--Filter by-->
                  <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdivnicheareatcu">
                    <div class="row"> 
                      <!--State Dropdown--> 
                      
                      <div class="col vMiddle" id="statediv">
                    <div class="form-group customtooltip" title="Select State">
                    <select class="form-control state_id_niche_tcu" name="state_id_niche_tcu" id="state_id_niche_tcu">
                        <option value="">Select State</option>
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
                  <div class="col vMiddle" id="statefundiv">
                  <select class="form-control functionalrole_id_niche_tcu" name="functionalrole_id_niche_tcu" id="functionalrole_id_niche_tcu">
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



<div class="col vMiddle" id="funcdiv">
                  <select class="form-control functionalrole_id_tot_userhq" name="functionalrole_id_tot_userhq" id="functionalrole_id_tot_userhq">
                      <option value="">Select Functional Role</option>
                      @foreach($hqnicfunctionalrole as $role)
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
                    <select class="form-control division_id_niche_tcu" name="division_id_niche_tcu" id="division_id_niche_tcu">
                        <option value="">Select Division</option>
                          @foreach($nicdivision as $division)
                            @if(base64_encode($division->id)==base64_encode($divisionid))
                              <option value="{{base64_encode($division->id)}}" selected>{{$division->department_name}}</option>
                            @else
                              <option value="{{base64_encode($division->id)}}">{{$division->department_name}}</option>
                            @endif
                          @endforeach
                      </select>
                    </div>
                  </div>




                  <!--/01--> 
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Designation">
                        <select class="form-control designation_ids_niche_tcu" name="designation_id_niche_tcu" id="designation_id_tcu" >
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
              
                  
                  @csrf

                  <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control course_na_year_tcu" name="course_na_year_tcu" id="course_na_year_tcu">
                          
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)

                                            <option value="{{$all->year}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{$all->year}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                               
                            </select>   
                        </div>
                    </div>

                      <div class="box-Ar vMiddle" >
                        <button type="button" id="totalnichearea1_tcu" class="btn btn-danger filternichearea_tcu" action="javascript:void(0);">Go</button>
                        <button type="button" id="totalnichearea1_tcuhq" class="btn btn-danger filternichearea_tcu" action="javascript:void(0);">Go</button>

                        
                      </div>
                    </div>
                  </div>
                </form>
            </div>
          </div>
          </div>





        
        <div class="modal-body">
          <div class="col md-12">
                <table class="table table-hover nowrap table-bordered table-striped CustomDataTable nichetotaluser" >
                    <thead>
                    <tr>
                  <th rowspan="2" data_id=""></th>
                        <th rowspan="2">@lang('labels.dashuser.fields.sno')</th>
                        <th rowspan="2">@lang('labels.dashuser.fields.fullname')</th>
                        <th rowspan="2">@lang('labels.dashuser.fields.designation')</th>
                        <!-- <th>@lang('labels.dashuser.fields.functional_role')</th> -->
                        <th rowspan="2">State</th>
                        <th rowspan="2"> Division / State Centre / District</th>
                        <th scope="col" colspan="2">@lang('labels.dashuser.fields.total_course')</th>                       
                    </tr>
                    <tr>
                      <th>Niche Courses</th>
                      <th>Other Courses</th>
                  </tr>
                  </thead>
                </table>
          </div>
        </div>        
    </div>
    </div>
</div>






<!-- total trained user end -->






<!-- webinars section start-->

<div class="modal CustomModal pantotalwebinars">
    <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
          
          <h4 class="modal-title"><div id="webinar"></div><span id="webinar1"></span></h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>     
        <div class="modal-body">
          <div class="col md-12">
                <table class="table table-hover nowrap table-bordered table-striped CustomDataTable pantottable" >
                    <thead>
                    <tr>
                    <th>Sr No. </th>
                    <th>Presented Date</th>  
                    <th>Subject </th>  
                        <th>Name of Presenter </th>
                        <th>Employee Code</th>
                        <th>Designation</th>   
                        <th>Email</th>           
                    </tr>
                  </thead>
                </table>
          </div>
        </div>        
    </div>
    </div>
</div>



<div class="modal CustomModal toppresenterwebinar">
    <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
          
          <h4 class="modal-title"><div id="webinarpresenter"></div>Top Ten Presenter<span id="webinarpresenter1"></span></h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>     
        <div class="modal-body">
          <div class="col md-12">
                <table class="table table-hover nowrap table-bordered table-striped CustomDataTable toppresenterwebinartab" >
                    <thead>
                    <tr>
                    <th>Sr No. </th>
                        <th>Name of Presenter </th>
                        <th>Employee Code</th>
                        <th>Designation</th>   
                        <th>Email</th> 
                        <th>Webinars Presented</th>            
                    </tr>
                  </thead>
                </table>
          </div>
        </div>        
    </div>
    </div>
</div>




<!-- webinars section end-->

<div class="modal CustomModal totalnicheareausertrngpan">
    <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Total Trained Users</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>     



        
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <button id="ftrbtnnicheareatcutrng" class="Fltrbtn active" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
              <form id = "total_filter">  
                  <!--Filter by-->
                  <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdivnicheareatcutrng">
                  <div class="row"> 
                      <!--State Dropdown--> 
                      
                      <div class="col vMiddle" id="statedivtrng">
                    <div class="form-group customtooltip" title="Select State">
                    <select class="form-control state_id_niche_tcu" name="state_id_niche_tcu" id="state_id_niche_tcu1">
                        <option value="">Select State</option>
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
                  <div class="col vMiddle" id="statefundivtrng">
                  <select class="form-control functionalrole_id_niche_tcu" name="functionalrole_id_niche_tcu" id="functionalrole_id_niche_tcu1">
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



<div class="col vMiddle" id="funcdivtrng">
                  <select class="form-control functionalrole_id_tot_userhq" name="functionalrole_id_tot_userhq" id="functionalrole_id_tot_userhq1">
                      <option value="">Select Functional Role</option>
                      @foreach($hqnicfunctionalrole as $role)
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
                    <select class="form-control division_id_niche_tcu" name="division_id_niche_tcu" id="division_id_niche_tcu1">
                        <option value="">Select Division</option>
                          @foreach($nicdivision as $division)
                            @if(base64_encode($division->id)==base64_encode($divisionid))
                              <option value="{{base64_encode($division->id)}}" selected>{{$division->department_name}}</option>
                            @else
                              <option value="{{base64_encode($division->id)}}">{{$division->department_name}}</option>
                            @endif
                          @endforeach
                      </select>
                    </div>
                  </div>




                  <!--/01--> 
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Designation">
                        <select class="form-control designation_ids_niche_tcu" name="designation_id_niche_tcu" id="designation_id_tcu1" >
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
              
                  
                  @csrf

                  <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control course_na_year_tcu" name="course_na_year_tcu" id="course_na_year_tcu1">
                          
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)

                                            <option value="{{$all->year}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{$all->year}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                               
                            </select>   
                        </div>
                    </div>

                      <div class="box-Ar vMiddle" >
                        <button type="button" id="totalnicheareatrng_tcu" class="btn btn-danger filternicheareatrng_tcu" action="javascript:void(0);">Go</button>
                        <button type="button" id="totalnicheareatrng_tcuhq" class="btn btn-danger filternicheareatrng_tcu" action="javascript:void(0);">Go</button>

                        
                      </div>
                    </div>
                  </div>
                </form>


            </div>
          </div>
          </div>





        
        <div class="modal-body">
          <div class="col md-12">
                <table class="table table-hover nowrap table-bordered table-striped CustomDataTable nichetotalusertrngpan" >
                    <thead>
                    <tr>
                  <th data_id=""></th>
                        <th>@lang('labels.dashuser.fields.sno')</th>
                        <th style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
                        <th>@lang('labels.dashuser.fields.designation')</th>
                        <th>State</th>
                        <!-- <th>@lang('labels.dashuser.fields.functional_role')</th> -->
                        <th> Division / State Centre / District</th>
                        <th>Niche Area Training Complete</th>                       
                        
                    </tr>
                  </thead>
                </table>
          </div>
        </div>        
    </div>
    </div>
</div>


<!-- total trained user end -->
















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
            <div class="card-header" id="sliveheadingOne<?php echo $track->id;?>">
              <h2 class="mb-0 scollapseclick" data-url2="<?php echo base64_encode($track->id);?>">
              <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#slivecollapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="slivecollapseOne<?php echo $track->id;?>">{{$track->full_name}}
                <span class="fa-stack fa-2x">
                <i class="fa fa-circle fa-stack-2x"></i>
                <i class="fa fa-plus fa-stack-1x fa-inverse"></i>
                </span>
              </button>
              </h2>
            </div>
             <div id="slivecollapseOne<?php echo $track->id;?>" data-url2="<?php echo base64_encode($track->id);?>" class="collapse" aria-labelledby="sliveheadingOne<?php echo $track->id;?>" data-parent="#accordion1">
              <div class="card-body">




<div class="container" style="margin-top: -30px;">
<div class="row">
  <div class="col-md-3"></div>
  <div class="col-md-9">
    <button id="ftrbtntr1<?php echo $track->id;?>" class="Fltrbtn" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
      <form id = "total_course_filter">  
        <!--Filter by-->
        <div class="filterPanelSt divisonTop" style="display: block;" id="ftrdivtr1<?php echo $track->id;?>">
          <div class="row"> 
            <!--State Dropdown--> 
        @csrf

        



        <div class="col vMiddle" style="padding-right: 0px !important;">
              <div class="form-group customtooltip" title="Select State">
              <select class="form-control state_tr_id" id="sstate{{$track->id}}">
                      <option value="" selected>Select State</option>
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

          <div class="col vMiddle">
          <div class="form-group customtooltip" title="Select State">
            
            <select class="form-control straining_year" name="course_yeartraining" id="scourse_yeartraining{{$track->id}}">
                      @foreach($trainingyears as $all)
                        <option value="{{base64_encode($all->year)}}" selected >{{$all->year}} </option>
                      @endforeach
                    </select>   
          </div>
        </div>

          <div class="col vMiddle" style="padding-right: 0px !important;">
              <div class="form-group customtooltip" title="Select Vertical">
              <select class="form-control vertical_id{{$track->id}}" id="svertical{{$track->id}}">
                      <option value="all" selected>Select Verticals</option>
                    </select>
              </div>
          </div>

            <div class="box-Ar vMiddle">
            <button type="button" class="btn btn-danger training{{$track->id}}" action="javascript:void(0);" id="training_filter{{$track->id}}">Go</button>
                </div>
          </div>
        </div>
      </form>
  </div>
</div>
</div>







               <div class="col md-12">
                 <table  class="table table-hover nowrap table-bordered table-striped sliveexample<?php echo $track->id;?>" style="width:100%">
                  <thead>
                    <th></th>
                    <th>S.no</th>
                      <th>@lang('labels.livetraining.fields.vertical')</th>
                        <th>@lang('labels.livetraining.fields.title')</th>
                        <th>Participation</th>
                      <th>@lang('labels.livetraining.fields.level')</th>
                        <!-- <th>Year</th> -->
                        <th>@lang('labels.livetraining.fields.duration')</th>
                      <th class="snominated"></th>
                      <th>Resource States</th>
                        <th>Organised By</th>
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
            <div class="card-header" id="courseheadingOne<?php echo $track->id;?>">
              <h2 class="mb-0 coursecollapseclick" data-url2="<?php echo base64_encode($track->id);?>">
              <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" id="collapseBtn<?php echo $track->id;?>" value="<?php echo $track->id;?>"data-toggle="collapse" data-target="#coursecollapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="coursecollapseOne<?php echo $track->id;?>">{{$track->full_name}}
                <span class="fa-stack fa-2x">
                <i class="fa fa-circle fa-stack-2x"></i>
                <i class="fa fa-plus fa-stack-1x fa-inverse"></i>
                </span>
              </button>
              </h2>
            </div>
             <div id="coursecollapseOne<?php echo $track->id;?>" data-url2="<?php echo base64_encode($track->id);?>" data-type=1 class="collapse" aria-labelledby="courseheadingOne<?php echo $track->id;?>" data-parent="#courseaccordion">
              <div class="card-body">
              <div class="container" style="margin-top: -30px;">
          <div class="row">
            <div class="col-md-6"></div>
            <div class="col-md-6">
              <button id="ftrbtn1<?php echo $track->id;?>" class="Fltrbtn" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
                <form id = "total_course_filter">  
                  <!--Filter by-->
                  <div class="filterPanelSt divisonTop" style="display: block;" id="ftrdiv1<?php echo $track->id;?>">
                    <div class="row"> 
                      <!--State Dropdown--> 
                  @csrf

                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select State">
                      <select class="form-control tcstate_id<?php echo $track->id;?>" name="tcstate_id" id="tcstate_id<?php echo $track->id;?>">
                        <option value="">Select State</option>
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



                  <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control course_year_1" name="course_year_1" id="course_year_1<?php echo $track->id;?>">
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)
                                            <option value="{{$all->year}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{$all->year}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                               
                            </select>   
                        </div>
                    </div>

                      <div class="box-Ar vMiddle" >
                        <button type="button" id="totalcourseuser" value="<?php echo $track->id;?>" class="btn btn-danger filtercoursedata<?php echo $track->id;?>" action="javascript:void(0);">Go</button>
                          </div>
                    </div>
                  </div>
                </form>
            </div>
          </div>
          </div>

               <div class="col md-12">
             
               
                 <table  class="table table-hover nowrap table-bordered table-striped courseexample<?php echo $track->id;?>" style="width:100%">
                  <thead>
                    <tr>
                        <th></th>
                        <th>@lang('labels.dashcourse.fields.sno')</th>
                        <th style="width:50%">@lang('labels.dashcourse.fields.category_name')</th>
                        <th>@lang('labels.dashcourse.fields.total_courses')</th>
                        <th>Total Users Opted this Course</th>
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



<!-- 
  <div class="modal CustomModal totalcourseelearn">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title" id="coursetitle1"></h4>         
              <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>       
          <div class="modal-body">
        <div class="col-md-12">
          <div id="courseaccordion" class="myaccordion">
            <div class="card">
              <div class="card-body">
                <div class="col md-12">
                  <h2 ><a href="{{ url('user/tdpcourses') }}" target="_blank">TDP</a><h2>
                </div>
              </div>
            </div>
            <div class="card">
              <div class="card-body">
                <div class="col md-12">
                  <h2 ><a href="{{ url('user/mdpcourses') }}" target="_blank">MDP</a><h2>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>        
  </div>
</div> -->


<!-- 
<div class="modal CustomModal totalcourseelearn">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title" id="coursetitle1"></h4>         
              <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>       
          <div class="modal-body">
        <div class="col-md-12">
          <div id="courseaccordion" class="myaccordion">
          <a href="{{ url('user/tdpcourses') }}" target="_blank">
            <div class="card">
              <div class="card-body">
                <div class="col md-12">
                  <h2>TDP<h2>
                </div>
              </div>
            </div></a>
          <hr>
          <a href="{{ url('user/tdpcourses') }}" target="_blank">
            <div class="card">
              <div class="card-body">
                <div class="col md-12">
                  <h2 ><a href="{{ url('user/mdpcourses') }}" target="_blank">MDP</a><h2>
                </div>
              </div>
            </div></a>
          </div>
        </div>
      </div>
    </div>        
  </div>
</div> -->





<!-- Total Niche Category Modal Popup -->


  <!-- Total Niche Category Modal Popup -->
<div class="modal CustomModal statetotalnichearea">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title" id="statenichecoursetitle1"></h4>         
              <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>       
         



        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <button id="ftrbtnnicheareastate" class="Fltrbtn active" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
        <form method="get" action="state-search" > 
                      <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdiv2state">
                          <div class="row">
                            <!--Select State-->
                            <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select State">
                      <select class="form-control state_idnichestate" name="state_idnichestate" id="state_idnichestate">
                        <option value="">Select State</option>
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
                  <div class="col vMiddle">
                    <select class="form-control functionalrole_idnichestate" name="functionalrole_idnichestate" id="functionalrole_idnichestate">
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
                      <select class="form-control division_idnichestate" name="division_idnichestate" id="division_idnichestate">
                        <option value="">Select Division</option>
                          @foreach($nicdivision as $division)
                            @if(base64_encode($division->id)==base64_encode($divisionid))
                              <option value="{{base64_encode($division->id)}}" selected>{{$division->department_name}}</option>
                            @else
                              <option value="{{base64_encode($division->id)}}">{{$division->department_name}}</option>
                            @endif
                          @endforeach
                      </select>
                    </div>
                  </div>
                  <!--/01--> 
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Designation">
                      <select class="form-control designation_idnichestate" name="designation_idnichestate" id="designation_idnichestate" >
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
                  <!-- <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select User">
                      <select class="form-control user_idnichestate" name="user_idnichestate" id="user_idnichestate">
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
                  </div> -->
                  
                  @csrf

                  <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control course_yearnichestate" name="course_yearnichestate" id="course_yearnichestate">
                          
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)

                                            <option value="{{$all->year}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{$all->year}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                               
                            </select>   
                        </div>
                    </div>
                            
                    

                 

                              <div class="box-Ar vMiddle">

                              <button type="button" id="totalnicheareastate" class="btn btn-danger totalnicheareastate" action="javascript:void(0);">Go</button>
                            
                              </div>
                            @csrf
                          </div>
                      </div>
                </form>
                </div>
          </div>
          </div>

          <div class="modal-body">
        <div class="col-md-12">

        
        
                 <table  class="table table-hover nowrap table-bordered table-striped statenichecourseexample" style="width:100%">
                  <thead>
                    <tr>
                        <th></th>
                        <th>@lang('labels.dashcourse.fields.sno')</th>
                        <th style="width:50%">Niche Area</th>
                        <th>@lang('labels.dashcourse.fields.total_courses')</th>
                        <th>Total Trained User through E-learning</th>
                    </tr>
                  </thead>
                  </table>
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





          <div class="container">
          <div class="row">
            <div class="col-md-12">
              <button id="ftrbtnnicheareatc" class="Fltrbtn active" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
                <form id = "total_filter">  
                  <!--Filter by-->
                  <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdivnicheareatc">
                    <div class="row"> 
                      <!--State Dropdown--> 
                      <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select State">
                    <select class="form-control state_id_niche_tc" name="state_id_niche_tc" id="state_id_niche_tc">
                        <option value="">Select State</option>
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
                  <div class="col vMiddle">
                  <select class="form-control functionalrole_id_niche_tc" name="functionalrole_id_niche_tc" id="functionalrole_id_niche_tc">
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
                    <select class="form-control division_id_niche_tc" name="division_id_niche_tc" id="division_id_niche_tc">
                        <option value="">Select Division</option>
                          @foreach($nicdivision as $division)
                            @if(base64_encode($division->id)==base64_encode($divisionid))
                              <option value="{{base64_encode($division->id)}}" selected>{{$division->department_name}}</option>
                            @else
                              <option value="{{base64_encode($division->id)}}">{{$division->department_name}}</option>
                            @endif
                          @endforeach
                      </select>
                    </div>
                  </div>
                  <!--/01--> 
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Designation">
                        <select class="form-control designation_ids_niche_tc" name="designation_id_niche_tc" id="designation_id_tc" >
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
              
                  
                  @csrf

                  <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control course_year_niche_tc" name="course_year_niche_tc" id="course_year_niche_tc">
                          
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)

                                            <option value="{{$all->year}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{$all->year}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                               
                            </select>   
                        </div>
                    </div>

                      <div class="box-Ar vMiddle" >
                        <button type="button" id="totalnichearea1_tc" class="btn btn-danger filternichearea_tc" action="javascript:void(0);">Go</button>
                       
                      </div>
                    </div>
                  </div>
                </form>
            </div>
          </div>
          </div>

      

        

          
          
          <div class="modal-body">
       
               <div class="col md-12">
                 <table  class="table table-hover nowrap table-bordered table-striped nichecourseexample1" style="width:100%">
                  <thead>
                    <tr>
                        <th></th>
                        <th>@lang('labels.dashcourse.fields.sno')</th>
                        <th style="width:50%">Title</th>
                        <th>Difficulty Level</th>
                        <th>Total Trained Users</th>
                    </tr>
                  </thead>
                </table>
                </div>
        </div>        
      </div>
    </div>
  </div>


  <div class="modal CustomModal totalnicheareacourse_state">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title" id="nichecourset12"></h4>         
              <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div> 





          <div class="container">
          <div class="row">
            <div class="col-md-12">
              <button id="ftrbtnnicheareatcstate" class="Fltrbtn active" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
                <form id = "total_filter">  
                  <!--Filter by-->
                  <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdivnicheareatcstate">
                    <div class="row"> 
                      <!--State Dropdown--> 
                      <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select State">
                    <select class="form-control state_id_niche_tcstate" name="state_id_niche_tcstate" id="state_id_niche_tcstate">
                        <option value="">Select State</option>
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
                  <div class="col vMiddle">
                  <select class="form-control functionalrole_id_niche_tcstate" name="functionalrole_id_niche_tcstate" id="functionalrole_id_niche_tcstate">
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
                    <select class="form-control division_id_niche_tcstate" name="division_id_niche_tcstate" id="division_id_niche_tcstate">
                        <option value="">Select Division</option>
                          @foreach($nicdivision as $division)
                            @if(base64_encode($division->id)==base64_encode($divisionid))
                              <option value="{{base64_encode($division->id)}}" selected>{{$division->department_name}}</option>
                            @else
                              <option value="{{base64_encode($division->id)}}">{{$division->department_name}}</option>
                            @endif
                          @endforeach
                      </select>
                    </div>
                  </div>
                  <!--/01--> 
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Designation">
                        <select class="form-control designation_id_niche_tcstate" name="designation_id_niche_tcstate" id="designation_id_niche_tcstate" >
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
              
                  
                  @csrf

                  <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control course_year_niche_tcstate" name="course_year_niche_tcstate" id="course_year_niche_tcstate">
                          
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)

                                            <option value="{{$all->year}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{$all->year}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                               
                            </select>   
                        </div>
                    </div>

                      <div class="box-Ar vMiddle" >
                        <button type="button" id="totalnichearea1_tcstate" class="btn btn-danger filternichearea_tcstate" action="javascript:void(0);">Go</button>
                       
                      </div>
                    </div>
                  </div>
                </form>
            </div>
          </div>
          </div>

      

         

          
          
          <div class="modal-body">
       
               <div class="col md-12">
                 <table  class="table table-hover nowrap table-bordered table-striped nichecourseexample1state" style="width:100%">
                  <thead>
                    <tr>
                        <th></th>
                        <th>@lang('labels.dashcourse.fields.sno')</th>
                        <th style="width:50%">Title</th>
                        <th>Difficulty Level</th>
                        <th>Total Trained Users</th>
                    </tr>
                  </thead>
                </table>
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
        <div id="useraccordion" class="myaccordion">
          @foreach($tracks as $track)
          <div class="card">
            <div class="card-header" id="topcourseheadingOne<?php echo $track->id;?>">
              <h2 class="mb-0 topcollapseclick" data-url2="<?php echo base64_encode($track->id);?>">
              <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#topcoursecollapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="topcoursecollapseOne<?php echo $track->id;?>">{{$track->full_name}}
                <span class="fa-stack fa-2x">
                <i class="fa fa-circle fa-stack-2x"></i>
                <i class="fa fa-plus fa-stack-1x fa-inverse"></i>
                </span>
              </button>
              </h2>
            </div>
             <div id="topcoursecollapseOne<?php echo $track->id;?>" data-url2="<?php echo base64_encode($track->id);?>" class="collapse" aria-labelledby="topcourseheadingOne<?php echo $track->id;?>" data-parent="#useraccordion">
              <div class="card-body">

              
              
              <div class="container">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group customtooltip" style="display: flex;">
                          <select class="form-control top_months" id="top_course<?php echo $track->id;?>" name="top_course" style="width: auto;margin-left: 80%">
                          <option value="" selected>All Months</option>
                          </select>
                          <button data-url2="<?php echo base64_encode($track->id);?>" type="button" id="topcourseftr<?php echo $track->id;?>" class="btn btn-danger topperformer" action="javascript:void(0);" style="color: aliceblue;">Go</button>
                      </div>
                   
                    </div>
                  </div>
              </div>


               <div class="col md-12">
                 <table  class="table table-hover nowrap table-bordered table-striped popularexample<?php echo $track->id;?>" style="width:100%">
                  <thead>
                    <tr>
                        <th></th>
                        <th>@lang('labels.mostengagcourse.fields.sno')</th>
                        <th style="width:50%">Course Title</th>
                        <th>Difficulty Level</th>
                        <th>Total Users Completed This Course</th>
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
              <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#performercoursecollapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="performercoursecollapseOne<?php echo $track->id;?>">{{$track->full_name}}
                <span class="fa-stack fa-2x">
                <i class="fa fa-circle fa-stack-2x"></i>
                <i class="fa fa-plus fa-stack-1x fa-inverse"></i>
                </span>
              </button>
              </h2>
            </div>
             <div id="performercoursecollapseOne<?php echo $track->id;?>" data-url2="<?php echo base64_encode($track->id);?>" class="collapse" aria-labelledby="performercourseheadingOne<?php echo $track->id;?>" data-parent="#useraccordionper">
              <div class="card-body">










              <div class="container">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group customtooltip" style="display: flex;">
                          <select class="form-control top_months" id="top_months<?php echo $track->id;?>" name="top_months" style="width: auto;margin-left: 80%">
                          <option value="" selected>All Months</option>
                          </select>
                          <button data-url2="<?php echo base64_encode($track->id);?>" type="button" id="topperformer<?php echo $track->id;?>" class="btn btn-danger topperformer" action="javascript:void(0);" style="color: aliceblue;">Go</button>
                      </div>
                   
                    </div>
                  </div>
              </div>
               <div class="col md-12">



                 <table  class="table table-hover nowrap table-bordered table-striped performerexample<?php echo $track->id;?>" style="width:100%">
                  <thead>
                    <tr>
                        <th data_id=""></th>
                         <th>@lang('labels.dashuser.fields.sno')</th>
                         <th>State/Head Quarter</th>
                        <th style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
                        <th>@lang('labels.dashuser.fields.designation')</th>
                        <th>@lang('labels.dashuser.fields.functional_role')</th>
                        
                        <th>@lang('labels.dashuser.fields.total_course')</th>
                        
                        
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
   <!-- Top Performer modal -->
  <div class="modal CustomModal" id="sTopPerformerModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title"> Top 10 Performers  </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
      <div class="col md-12">
        <div id="suseraccordionper" class="myaccordion">
          @foreach($tracks as $track)
          <div class="card">
            <div class="card-header" id="stopperformerheadingOne<?php echo $track->id;?>">
              <h2 class="mb-0 performercollapseclick" data-url2="<?php echo base64_encode($track->id);?>">
              <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#sperformercoursecollapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="sperformercoursecollapseOne<?php echo $track->id;?>">{{$track->full_name}}
                <span class="fa-stack fa-2x">
                <i class="fa fa-circle fa-stack-2x"></i>
                <i class="fa fa-plus fa-stack-1x fa-inverse"></i>
                </span>
              </button>
              </h2>
            </div>
             <div id="sperformercoursecollapseOne<?php echo $track->id;?>" data-url2="<?php echo base64_encode($track->id);?>" class="collapse" aria-labelledby="sperformercourseheadingOne<?php echo $track->id;?>" data-parent="#suseraccordionper">
              <div class="card-body">


              
              <div class="container">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group customtooltip" style="display: flex;">
                          <select class="form-control top_months" id="stop_months<?php echo $track->id;?>" name="top_months" style="width: auto;margin-left: 80%">
                          <option value="" selected>All Months</option>
                          </select>
                          <button type="button" data-url2="<?php echo base64_encode($track->id);?>" id="stopperformer<?php echo $track->id;?>" class="btn btn-danger topperformer" action="javascript:void(0);" style="color: aliceblue;">Go</button>
                      </div>
                   
                    </div>
                  </div>
              </div>

               <div class="col md-12">
                 <table  class="table table-hover nowrap table-bordered table-striped sperformerexample<?php echo $track->id;?>" style="width:100%">
                  <thead>
                    <tr>
                        <th data_id=""></th>
                         <th>@lang('labels.dashuser.fields.sno')</th>
                         <th>State/Head Quarter</th>
                        <th style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
                        <th>@lang('labels.dashuser.fields.designation')</th>
                        <th>@lang('labels.dashuser.fields.functional_role')</th>
                        
                        <th>@lang('labels.dashuser.fields.total_course')</th>
                        
                        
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
  


<!-- Pan India Total User Modal Popup  -->
  <div class="modal CustomModal TotaluserModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
      <h4 class="modal-title"><div id="modaluser"></div><span id="modaluser_2"></span></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>    
        

        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <button id="ftrbtntotuser" class="Fltrbtn active" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
                <form id = "total_filter">  
                  <!--Filter by-->
                  <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdivtotuser">
                    <div class="row"> 
                      <!--State Dropdown--> 
                      <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select State">
                      <select class="form-control state_id" name="state_id" id="state_id">
                        <option value="">Select State</option>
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
                  <div class="col vMiddle">
                    <select class="form-control functionalrole_id" name="functionalrole_id" id="functionalrole_id">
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
                      <select class="form-control division_id" name="division_id" id="division_id">
                        <option value="">Select Division</option>
                          @foreach($nicdivision as $division)
                            @if(base64_encode($division->id)==base64_encode($divisionid))
                              <option value="{{base64_encode($division->id)}}" selected>{{$division->department_name}}</option>
                            @else
                              <option value="{{base64_encode($division->id)}}">{{$division->department_name}}</option>
                            @endif
                          @endforeach
                      </select>
                    </div>
                  </div>
                  <!--/01--> 
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Designation">
                      <select class="form-control designation_ids" name="designation_id" id="designation_id" >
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
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select User">
                      <select class="form-control user_id" name="user_id" id="user_id">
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
                  
                  @csrf

                  <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control" name="course_year" id="course_year">
                          
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)

                                            <option value="{{$all->year}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{$all->year}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                               
                            </select>   
                        </div>
                    </div>

                      <div class="box-Ar vMiddle" >
                        <button type="button" id="totaluser" class="btn btn-danger filter" action="javascript:void(0);">Go</button>
                        <button type="button" id="activeusser"  value="activeusser" class="btn btn-danger filter" action="javascript:void(0);">Go</button>
                      </div>
                    </div>
                  </div>
                </form>
            </div>
          </div>
          </div>

      

    





        <div class="modal-body">
      <div class="col md-12">
     
              <table class="table table-hover nowrap table-bordered table-striped CustomDataTable activeuser" >
                  <thead>
                    <tr>
            <th data_id=""></th>
                       <th>@lang('labels.dashuser.fields.sno')</th>
                       <th>State</th>
                      <th style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
                      <th>@lang('labels.dashuser.fields.designation')</th>
                      <th>@lang('labels.dashuser.fields.functional_role')</th>
                      <th> Division / State Centre / District</th>
                      <th>@lang('labels.dashuser.fields.total_course')</th>
            <th>@lang('labels.dashuser.fields.attendend')</th>
                      <!-- <th>@lang('labels.dashuser.fields.office_name')</th> -->
                    </tr>
                  </thead>
               
                </table>
      </div>
        </div>        
      </div>
    </div>
  </div>
  










<!-- total training niche area  -->


<div class="modal CustomModal totalnicheareatrngpan">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title" id="nichecoursetitletrngpan"></h4>         
              <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div> 



       

          <div class="container">
          <div class="row">
            <div class="col-md-12">
              <button id="ftrbtnnicheareatrngpan" class="Fltrbtn active" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
                <form id = "total_filter">  
                  <!--Filter by-->
                  <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdivnichetrngpan">
                    <div class="row"> 

                    <div class="col vMiddle" style="padding-right: 0px !important;">
              <div class="form-group customtooltip" title="Select State">
              <select class="form-control niche_state_tr_id" id="niche_state_tr_id" name="niche_state_tr_id">
                      <option value="" selected>Select State</option>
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
                      <!--State Dropdown--> 
                      @csrf
                  <!--/01--> 
                  <div class="col vMiddle">
          <div class="form-group customtooltip" title="Select State">

            
            <select class="form-control niche_training_year" name="niche_training_year" id="niche_training_year">
                      @foreach($trainingyears as $all)
                        <option value="{{base64_encode($all->year)}}" selected >{{$all->year}} </option>
                      @endforeach
                    </select>   
          </div>
        </div>



     
          <div class="col vMiddle" style="padding-right: 0px !important;">
              <div class="form-group customtooltip" title="Select Vertical">
              <select class="form-control vertical_id1" id="niche_vertical_id" name="niche_vertical_id">
                      <option value="all" selected>All Verticals</option>
                    </select>
              </div>
          </div>

                  
                 

                  <!-- <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control course_year_niche_trngpan" name="course_year_niche_trngpan" id="course_year_niche_trngpan">
                          
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)

                                            <option value="{{$all->year}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{$all->year}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                               
                            </select>   
                        </div>
                    </div> -->

                      <div class="box-Ar vMiddle" >
                        <button type="button" id="totalnichearea_trngpan" class="btn btn-danger totalnichearea_trngpanfilter" action="javascript:void(0);">Go</button>
                       
                      </div>
                    </div>
                  </div>
                </form>
            </div>
          </div>
          </div>

      

 

          
          
          <div class="modal-body">
       
               <div class="col md-12">
                 <table  class="table table-hover nowrap table-bordered table-striped nichetrngpan" style="width:100%">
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
                       <th class="">No. of participants </th>
                       <th class="">Resource States </th>
                        <th>@lang('labels.livetraining.fields.state')</th>
                        <th>@lang('labels.livetraining.fields.address')</th>
                    </tr>
                  </thead>
                </table>
                </div>
        </div>        
      </div>
    </div>
  </div>








  <div class="modal CustomModal nicheareacourses" style="z-index: 1054">
    <div class="modal-dialog-centered modal-lg" style="width: 50%;margin-left: 25%;">
      <div class="modal-content">
        <div class="modal-header">
      <h4 class="modal-title">Course List</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
      <div class="col md-12">
              <table class="table table-hover nowrap table-bordered table-striped nichecoursesdetails">
                  <thead>
                    <tr>
                    <th>S.No.</th>
                    <th>Title</th>
                    <th>Difficulty Level</th>
                    <th>No. Of User</th>  
                    </tr>
                  </thead>
                </table>
      </div>
        </div>        
      </div>
    </div>
  </div>





<!-- end total training niche area  -->



<!-- Total User Modal Popup -->
  <div class="modal CustomModal sTotaluserModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
      <h4 class="modal-title"><div id="smodaluser"></div><span id="smodaluser_2"></span></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>  
        
        
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <button id="ftrbtstate1" class="Fltrbtn active" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
        <form method="get" action="state-search" > 
                      <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdiv2state1">
                          <div class="row">
                            <!--Select State-->
                            <div class="col vMiddle">
                              <div class="form-group customtooltip" title="Select State">
                                <select class="form-control sstate_id" name="sstate_id" id="sstate_id">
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
                            <!--Select Functional Role-->
                            <div class="col vMiddle">
                              <select class="form-control sfunctionalrole_id"  name="sfunctionalrole_id" id="sfunctionalrole_id">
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
                            <!--Select Division-->
                              <div class="col vMiddle">
                                <div class="form-group customtooltip" title="Select Division">
                                  <select class="form-control sdivision_id" name="sdivision_id" id="sdivision_id">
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
                              <!--Select Designation-->
                              <div class="col vMiddle">
                                <div class="form-group customtooltip" title="Select Designation" >
                                  <select class="form-control sdesignation_ids" name="sdesignation_id" id="sdesignation_ids" >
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
                              <!--Select User-->
                              <div class="col vMiddle">
                                <div class="form-group customtooltip" title="Select User">
                                  <select class="form-control suser_id" name="suser_id" id="suser_id">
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
                             
                              <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control scourseyear" name="scourseyear" id="scourseyear">
                          
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)

                                            <option value="{{$all->year}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{$all->year}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                               
                            </select>   
                        </div>
                    </div>
                            
                              <!--Go button-->
                              <div class="box-Ar vMiddle">
                              <button type="button" id="stotaluser" class="btn btn-danger sfilter" action="javascript:void(0);">Go</button>
                             <button type="button" id="sactiveusser"  value="activeusser" class="btn btn-danger sfilter" action="javascript:void(0);">Go</button>
                              </div>
                            @csrf
                          </div>
                      </div>
                </form>
                </div>
          </div>
          </div>





        <div class="modal-body">
      <div class="col md-12">
              <table class="table table-hover nowrap table-bordered table-striped CustomDataTable sactiveuser" >
                  <thead>
                    <tr>
            <th data_id=""></th>
                       <th>@lang('labels.dashuser.fields.sno')</th>
                       <th style="width:50%">State</th>
                      <th style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
                      <th>@lang('labels.dashuser.fields.designation')</th>
                      <th>@lang('labels.dashuser.fields.functional_role')</th>
                      <th> Division / State Centre / District</th>
                      <th>@lang('labels.dashuser.fields.total_course')</th>
            <th>@lang('labels.dashuser.fields.attendend')</th>
                      <!-- <th>@lang('labels.dashuser.fields.office_name')</th> -->
                    </tr>



                    
                  </thead>
                  
                </table>
      </div>
        </div>        
      </div>
    </div>
  </div>  

  
<!-- Courses Name Modal Popup -->
  <div class="modal CustomModal" id="CoursesParticipantModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="secondcategoryname"></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
      <div class="col md-12">
              <table class="table table-hover nowrap table-bordered table-striped CustomDataTable crtuserlist">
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
                  
                </table>
      </div>
        </div>        
      </div>
    </div>
  </div>
  


<!-- Total User Modal Popup -->


  <div class="modal CustomModal lessoncourses">
    <div class="modal-dialog-centered modal-lg" style="width: 50%;margin-left: 25%;">
      <div class="modal-content">
        <div class="modal-header">
      <h4 class="modal-title">Course List</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
      <div class="col md-12">
              <table class="table table-hover nowrap table-bordered table-striped lessoncourse">
                  <thead>
                    <tr>
                    <th>S.No.</th>
                    <th>Title</th>
                    <th>Difficulty Level</th>
                    <th>No. Of User</th>  
                    </tr>
                  </thead>
                </table>
      </div>
        </div>        
      </div>
    </div>
  </div>



  <div class="modal CustomModal lessoncoursestc">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
      <h4 class="modal-title">Course List</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
      <div class="col md-12">
              <table class="table table-hover nowrap table-bordered table-striped lessoncoursetc">
                  <thead>
                    <tr>
            <th>S.No.</th>
                       <th>Title</th>
                      <th>Difficulty Level</th>
                      <th>No. Of User</th>
                      
                    </tr>
                  </thead>
                </table>
      </div>
        </div>        
      </div>
    </div>
  </div>



  
  <div class="modal CustomModal Totalnichearea">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
      <h4 class="modal-title"><div id="modaluser"></div><span id="modalusernichearea"></span></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>    
        
        


        


        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <button id="ftrbtnnichearea" class="Fltrbtn active" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
                <form id = "total_filter">  
                  <!--Filter by-->
                  <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdivnichearea">
                    <div class="row"> 
                      <!--State Dropdown--> 
                      <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select State">
                    <select class="form-control state_id_niche" name="state_id_niche" id="state_id_niche">
                        <option value="">Select State</option>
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
                  <div class="col vMiddle">
                  <select class="form-control functionalrole_id_niche" name="functionalrole_id_niche" id="functionalrole_id_niche">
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
                    <select class="form-control division_id_niche" name="division_id_niche" id="division_id_niche">
                        <option value="">Select Division</option>
                          @foreach($nicdivision as $division)
                            @if(base64_encode($division->id)==base64_encode($divisionid))
                              <option value="{{base64_encode($division->id)}}" selected>{{$division->department_name}}</option>
                            @else
                              <option value="{{base64_encode($division->id)}}">{{$division->department_name}}</option>
                            @endif
                          @endforeach
                      </select>
                    </div>
                  </div>
                  <!--/01--> 
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Designation">
                        <select class="form-control designation_ids_niche" name="designation_id_niche" id="designation_id_niche" >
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
              
                  
                  @csrf

                  <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control course_year_niche" name="course_year_niche" id="course_year_niche">
                            
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)

                                            <option value="{{$all->year}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{$all->year}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                               
                            </select>   
                        </div>
                    </div>

                      <div class="box-Ar vMiddle" >
                        <button type="button" id="totalnichearea1" class="btn btn-danger filternichearea" action="javascript:void(0);">Go</button>
                       
                      </div>
                    </div>
                  </div>
                </form>
            </div>
          </div>
          </div>

      






        <div class="modal-body">
      <div class="col md-12">
     
              <table class="table table-hover nowrap table-bordered table-striped CustomDataTable nichareatavb" >
                  <thead>
                    <tr>
                    <th></th>
                        <th>@lang('labels.dashcourse.fields.sno')</th>
                        <th style="width:50%">Niche Area</th>
                        <th>@lang('labels.dashcourse.fields.total_courses')</th>
                        <th>Total Trained Users</th>
                     
                    </tr>
                  </thead>
               
                </table>
      </div>
        </div>        
      </div>
    </div>
  </div>
<!--  HQ POP UP -->


<!-- Total Courses HQ Modal Popup -->
<div class="modal CustomModal hqlessoncourses" style="z-index: 1054">
    <div class="modal-dialog-centered modal-lg" style="width: 50%;margin-left: 25%;">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Course List</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
          <div class="col md-12">
            <table class="table table-hover nowrap table-bordered table-striped hqlessoncourse">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Title</th>
                  <th>Difficulty Level</th>
                  <th>No. Of User</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>        
      </div>
    </div>
  </div>




<!-- HQ Total Courses Modal Popup -->
<div class="modal CustomModal hqtotalcourse">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="hqcoursetitle1">Total Courses for Delhi HQ</h4>         
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>       
      <div class="modal-body">
        <div class="col-md-12">
          <div id="hqcourseaccordion" class="myaccordion">
          @foreach($tracks as $track)
          <div class="card">
            <div class="card-header" id="courseheadingOne<?php echo $track->id;?>">
              <h2 class="mb-0 coursecollapseclickhqtotalcourses" data-url2="<?php echo base64_encode($track->id);?>">
              <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" value="<?php echo $track->id;?>" data-toggle="collapse" data-target="#coursecollapseOneHQ<?php echo $track->id;?>" aria-expanded="false" aria-controls="coursecollapseOneHQ<?php echo $track->id;?>">{{$track->full_name}}
                <span class="fa-stack fa-2x">
                <i class="fa fa-circle fa-stack-2x"></i>
                <i class="fa fa-plus fa-stack-1x fa-inverse"></i>
                </span>
              </button>
              </h2>
            </div>
            <div id="coursecollapseOneHQ<?php echo $track->id;?>"  data-url2="<?php echo base64_encode($track->id);?>" class="collapse" aria-labelledby="courseheadingOne<?php echo $track->id;?>" data-parent="#hqcourseaccordion">
              <div class="card-body">
              <div class="container" style="margin-top: -30px;">
          <div class="row">
            
            <div class="col-md-6" style="margin-left: 300;">
              <button id="ftrbtn1<?php echo $track->id;?>" class="Fltrbtn" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
                <form id = "total_course_filter">  
                  <!--Filter by-->
                  <div class="filterPanelSt divisonTop" style="display: block;" id="ftrdiv1<?php echo $track->id;?>">
                    <div class="row"> 
                      <!--State Dropdown--> 
                  @csrf

                



                  <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control course_year_1" name="HQcourse_year_1" id="HQcourse_year_1<?php echo $track->id;?>">
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)
                                            <option value="{{$all->year}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{$all->year}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                               
                            </select>   
                        </div>
                    </div>

                      <div class="box-Ar vMiddle" >
                        <button type="button" id="totalcourseuser" value="<?php echo $track->id;?>" class="btn btn-danger filtercoursedataHQ<?php echo $track->id;?>" action="javascript:void(0);">Go</button>
                          </div>
                    </div>
                  </div>
                </form>
            </div>
          </div>
          </div>

               <div class="col md-12">

                 <table  class="table table-hover nowrap table-bordered table-striped hqcourseexample<?php echo $track->id;?>" style="width:100%">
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









<!-- toltniche user modl state -->

<div class="modal CustomModal totalnicheareauserstate">
    <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Total Trained Users</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>     


        
        
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <button id="ftrbtnnicheareatcustate" class="Fltrbtn active" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
                <form id = "total_filter">  
                  <!--Filter by-->
                  <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdivnicheareatcustate">
                    <div class="row"> 
                      <!--State Dropdown--> 
                      <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select State">
                    <select class="form-control state_id_niche_tcustate" name="state_id_niche_tcustate" id="state_id_niche_tcustate">
                        <option value="">Select State</option>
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
                  <div class="col vMiddle">
                  <select class="form-control functionalrole_id_niche_tcustate" name="functionalrole_id_niche_tcustate" id="functionalrole_id_niche_tcustate">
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
                    <select class="form-control division_id_niche_tcustate" name="division_id_niche_tcustate" id="division_id_niche_tcustate">
                        <option value="">Select Division</option>
                          @foreach($nicdivision as $division)
                            @if(base64_encode($division->id)==base64_encode($divisionid))
                              <option value="{{base64_encode($division->id)}}" selected>{{$division->department_name}}</option>
                            @else
                              <option value="{{base64_encode($division->id)}}">{{$division->department_name}}</option>
                            @endif
                          @endforeach
                      </select>
                    </div>
                  </div>
                  <!--/01--> 
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Designation">
                        <select class="form-control designation_ids_niche_tcustate" name="designation_id_niche_tcustate" id="designation_id_tcustate" >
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
              
                  
                  @csrf

                  <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control course_na_year_tcustate" name="course_na_year_tcustate" id="course_na_year_tcustate">
                          
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)

                                            <option value="{{$all->year}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{$all->year}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                               
                            </select>   
                        </div>
                    </div>

                      <div class="box-Ar vMiddle" >
                        <button type="button" id="totalnichearea1_tcustate" class="btn btn-danger filternichearea_tcustate" action="javascript:void(0);">Go</button>
                      
                        
                      </div>
                    </div>
                  </div>
                </form>
            </div>
          </div>
          </div>





        
        <div class="modal-body">
          <div class="col md-12">
                <table class="table table-hover nowrap table-bordered table-striped CustomDataTable nichetotaluserstate" >
                    <thead>
                    <tr>
                  <th rowspan="2" data_id=""></th>
                        <th rowspan="2">@lang('labels.dashuser.fields.sno')</th>
                        <th rowspan="2" style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
                        <th rowspan="2" >@lang('labels.dashuser.fields.designation')</th>
                        <!-- <th>@lang('labels.dashuser.fields.functional_role')</th> -->
                        <th rowspan="2" > Division / State Centre / District</th>
                        <th rowspan="2" >@lang('labels.dashuser.fields.office_name')</th>
                        <th colspan="2">@lang('labels.dashuser.fields.total_course')</th>                       
                    </tr>
                    <tr>
                      <th>Niche Courses</th>
                      <th>Other Courses</th>
                  </tr>
                  </thead>
                </table>
          </div>
        </div>        
    </div>
    </div>
</div>

<!-- end state -->


























<!-- Total User Modal Popup -->
  <div class="modal CustomModal hqTotaluserModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title"><div id="hqmodaluser"></div><span id="hqmodaluser_2"></span></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>  
        
        




        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <button id="hqftrbtntotuser" class="Fltrbtn active" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
                <form id = "total_filter">  
                  <!--Filter by-->
                  <div class="filterPanelSt divisonTop" style="display: none;" id="hqftrdivtotuser">
                    <div class="row"> 
                      <!--State Dropdown--> 
                    
                  <input type="hidden" class="state_id_hq" id="state_id_hq" name="state_id_hq" value="{{base64_encode(44)}}">
                  <div class="col vMiddle">
                    <select class="form-control functionalrole_id_hq" name="functionalrole_id_hq" id="functionalrole_id_hq">
                      <option value="">Select Functional Role</option>
                      @foreach($hqnicfunctionalrole as $role)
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
                      <select class="form-control division_id_hq" name="division_id_hq" id="division_id_hq">
                        <option value="">Select Division</option>
                          @foreach($hqnicdivision as $division)
                            @if(base64_encode($division->id)==base64_encode($divisionid))
                              <option value="{{base64_encode($division->id)}}" selected>{{$division->department_name}}</option>
                            @else
                              <option value="{{base64_encode($division->id)}}">{{$division->department_name}}</option>
                            @endif
                          @endforeach
                      </select>
                    </div>
                  </div>
                  <!--/01--> 
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Designation">
                      <select class="form-control designation_ids_hq" name="designation_id_hq" id="designation_id_hq" >
                        <option value="">Select Designation</option>
                          @foreach($hqnicdesignation as $designation)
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
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select User">
                      <select class="form-control user_id_hq" name="user_id_hq" id="user_id_hq">
                        <option value="">Select User</option>
                          @foreach($nichquser as $user)
                            @if(base64_encode($user->id)==base64_encode($userid))
                              <option value="{{base64_encode($user->id)}}" selected>{{$user->emp_code}} || {{$user->first_name}} {{$user->last_name}}</option>
                            @else
                              <option value="{{base64_encode($user->id)}}">{{$user->emp_code}} || {{$user->first_name}} {{$user->last_name}}</option>
                            @endif
                          @endforeach
                      </select>
                    </div>
                  </div>
                  
                  @csrf

                  <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control" name="course_year" id="course_year_hq">
                          
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)

                                            <option value="{{$all->year}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{$all->year}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                               
                            </select>   
                        </div>
                    </div>

                      <div class="box-Ar vMiddle" >
                        <button type="button" id="hqtotaluser" class="btn btn-danger hqfilter" action="javascript:void(0);">Go</button>
                        <button type="button" id="hqactiveusser" class="btn btn-danger hqfilter" action="javascript:void(0);">Go</button>
                       
                      </div>
                    </div>
                  </div>
                </form>
            </div>
          </div>
          </div>







        <div class="modal-body">



        
          <div class="col md-12">
            <table class="table table-hover nowrap table-bordered table-striped CustomDataTable hqactiveuser" >
              <thead>
                <tr>
                  <th data_id=""></th>
                  <th>@lang('labels.dashuser.fields.sno')</th>
                  <th>State</th>
                  <th style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
                  <th>@lang('labels.dashuser.fields.designation')</th>
                  <th>@lang('labels.dashuser.fields.functional_role')</th>
                  <th> Division / State Centre / District</th>
                  <th>@lang('labels.dashuser.fields.total_course')</th>
                  <th>@lang('labels.dashuser.fields.attendend')</th>
                  <!-- <th>@lang('labels.dashuser.fields.office_name')</th> -->
                </tr>
              </thead>
            </table>
          </div>
        </div>        
      </div>
    </div>
  </div>

<!-- Total User Modal Popup -->
  <div class="modal CustomModal" id="hqTopCourseModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Most Popular 10 Courses </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
          <div class="col md-12">
            <div id="hquseraccordion" class="myaccordion">
              @foreach($tracks as $track)
                <div class="card">
                  <div class="card-header" id="topcourseheadingOne<?php echo $track->id;?>">
                    <h2 class="mb-0 topcollapseclick" data-url2="<?php echo base64_encode($track->id);?>">
                    <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#HQtopcoursecollapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="HQtopcoursecollapseOne<?php echo $track->id;?>">{{$track->full_name}}
                      <span class="fa-stack fa-2x">
                      <i class="fa fa-circle fa-stack-2x"></i>
                      <i class="fa fa-plus fa-stack-1x fa-inverse"></i>
                      </span>
                    </button>
                    </h2>
                  </div>
                  <div id="HQtopcoursecollapseOne<?php echo $track->id;?>" data-url2="<?php echo base64_encode($track->id);?>" class="collapse" aria-labelledby="topcourseheadingOne<?php echo $track->id;?>" data-parent="#hquseraccordion">
                    <div class="card-body">



                    <div class="container">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group customtooltip" style="display: flex;">
                          <select class="form-control top_months" id="hqtop_course<?php echo $track->id;?>" name="top_course" style="width: auto;margin-left: 80%">
                          <option value="" selected>All Months</option>
                          </select>
                          <button data-url2="<?php echo base64_encode($track->id);?>" type="button" id="hqtopcourseftr<?php echo $track->id;?>" class="btn btn-danger topperformer" action="javascript:void(0);" style="color: aliceblue;">Go</button>
                      </div>
                   
                    </div>
                  </div>
              </div>




                      <div class="col md-12">
                        <table  class="table table-hover nowrap table-bordered table-striped hqpopularexample<?php echo $track->id;?>" style="width:100%">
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

<div class="modal CustomModal" id="stateTopCourseModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Most Popular 10 Courses </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
          <div class="col md-12">
            <div id="hquseraccordion" class="myaccordion">
              @foreach($tracks as $track)
                <div class="card">
                  <div class="card-header" id="topcourseheadingOne<?php echo $track->id;?>">
                    <h2 class="mb-0 topcollapseclick" data-url2="<?php echo base64_encode($track->id);?>">
                    <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#statetopcoursecollapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="statetopcoursecollapseOne<?php echo $track->id;?>">{{$track->full_name}}
                      <span class="fa-stack fa-2x">
                      <i class="fa fa-circle fa-stack-2x"></i>
                      <i class="fa fa-plus fa-stack-1x fa-inverse"></i>
                      </span>
                    </button>
                    </h2>
                  </div>
                  <div id="statetopcoursecollapseOne<?php echo $track->id;?>"  data-url2="<?php echo base64_encode($track->id);?>" class="collapse" aria-labelledby="topcourseheadingOne<?php echo $track->id;?>" data-parent="#hquseraccordion">
                    <div class="card-body">


                    <div class="container">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group customtooltip" style="display: flex;">
                          <select class="form-control top_months" id="stop_course<?php echo $track->id;?>" name="top_course" style="width: auto;margin-left: 80%">
                          <option value="" selected>All Months</option>
                          </select>
                          <button data-url2="<?php echo base64_encode($track->id);?>" type="button" id="stopcourseftr<?php echo $track->id;?>" class="btn btn-danger topperformer" action="javascript:void(0);" style="color: aliceblue;">Go</button>
                      </div>
                   
                    </div>
                  </div>
              </div>



                      <div class="col md-12">
                        <table  class="table table-hover nowrap table-bordered table-striped statepopularexample<?php echo $track->id;?>" style="width:100%">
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

<!-- Total Niche Category Modal Popup -->
  <div class="modal CustomModal hqtotalnichearea">

    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="hqnichecoursetitle1"></h4>         
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>    
        
        

        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <button id="ftrbtnnicheareahq" class="Fltrbtn active" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
                <form id = "total_filter">  
                  <!--Filter by-->
                  <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdivnicheareahq">
                    <div class="row"> 
                      <!--State Dropdown--> 
                     
                  <div class="col vMiddle">
                  <select class="form-control functionalrole_id_nichehq" name="functionalrole_id_nichehq" id="functionalrole_id_nichehq">
                  <option value="">Select Functional Role</option>
                      @foreach($hqnicfunctionalrole as $role)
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
                    <select class="form-control division_id_nichehq" name="division_id_nichehq" id="division_id_nichehq">
                        <option value="">Select Division</option>
                          @foreach($hqnicdivision as $division)
                            @if(base64_encode($division->id)==base64_encode($divisionid))
                              <option value="{{base64_encode($division->id)}}" selected>{{$division->department_name}}</option>
                            @else
                              <option value="{{base64_encode($division->id)}}">{{$division->department_name}}</option>
                            @endif
                          @endforeach
                      </select>
                    </div>
                  </div>
                  <!--/01--> 
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Designation">
                        <select class="form-control designation_ids_nichehq" name="designation_id_nichehq" id="designation_id_nichehq" >
                        <option value="">Select Designation</option>
                          @foreach($hqnicdesignation as $designation)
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
              
                  
                  @csrf

                  <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control course_na_yearhq" name="course_na_yearhq" id="course_na_yearhq">
                          
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)

                                            <option value="{{$all->year}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{$all->year}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                               
                            </select>   
                        </div>
                    </div>

                      <div class="box-Ar vMiddle" >
                        <button type="button" id="totalnichearea1hq" class="btn btn-danger filternicheareahq" action="javascript:void(0);">Go</button>
                       
                      </div>
                    </div>
                  </div>
                </form>
            </div>
          </div>
          </div>

      









      <div class="modal-body">
        <div class="col-md-12">
        
                 <table  class="table table-hover nowrap table-bordered table-striped hqnichecourseexample" style="width:100%">
                  <thead>
                    <th></th>
                        <th>@lang('labels.dashcourse.fields.sno')</th>
                        <th style="width:50%">Niche Area</th>
                        <th>@lang('labels.dashcourse.fields.total_courses')</th>
                        <th>Total Trained Users</th>
                     
                  </thead>
                  </table>
      </div>
        </div>        
      </div>
    </div>
  </div>

<!-- Total Niche Category Modal Popup -->



<div class="modal CustomModal hqtotalnicheareacourse">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title" id="hqnichecoursetitle12"></h4>         
              <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>    
          
        



          <div class="container">
          <div class="row">
            <div class="col-md-12">
              <button id="ftrbtnnicheareahqcourse" class="Fltrbtn active" title="Filter" style="margin-top: 27px;"><i class="fa fa-filter"></i></button>
                <form id = "total_filter">  
                  <!--Filter by-->
                  <div class="filterPanelSt divisonTop" style="display: none;" id="ftrdivnicheareahqcourse">
                    <div class="row"> 
                      <!--State Dropdown--> 
                   
                  <div class="col vMiddle">
                  <select class="form-control functionalrole_id_nichehqcourse" name="functionalrole_id_nichehqcourse" id="functionalrole_id_nichehqcourse">
                      <option value="">Select Functional Role</option>
                      @foreach($hqnicfunctionalrole as $role)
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
                    <select class="form-control division_id_nichehqcourse" name="division_id_nichehqcourse" id="division_id_nichehqcourse">
                        <option value="">Select Division</option>
                          @foreach($hqnicdivision as $division)
                            @if(base64_encode($division->id)==base64_encode($divisionid))
                              <option value="{{base64_encode($division->id)}}" selected>{{$division->department_name}}</option>
                            @else
                              <option value="{{base64_encode($division->id)}}">{{$division->department_name}}</option>
                            @endif
                          @endforeach
                      </select>
                    </div>
                  </div>
                  <!--/01--> 
                  <div class="col vMiddle">
                    <div class="form-group customtooltip" title="Select Designation">
                        <select class="form-control designation_ids_nichehqcourse" name="designation_id_nichehqcourse" id="designation_id_nichehqcourse" >
                        <option value="">Select Designation</option>
                          @foreach($hqnicdesignation as $designation)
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
              
                  
                  @csrf

                  <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control c_course_na_yearhq" name="c_course_na_yearhq" id="c_course_na_yearhq">
                          
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)

                                            <option value="{{$all->year}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{$all->year}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{$all->year}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                               
                            </select>   
                        </div>
                    </div>

                      <div class="box-Ar vMiddle" >
                        <button type="button" id="totalnichearea1hqcourses" class="btn btn-danger filternicheareahqcourses" action="javascript:void(0);">Go</button>
                       
                      </div>
                    </div>
                  </div>
                </form>
            </div>
          </div>
          </div>

      







          <div class="modal-body">
        <div class="col-md-12">
         
                 <table  class="table table-hover nowrap table-bordered table-striped hqnichecourseexample12" style="width:100%">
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
  </div>




  <!-- Total User Modal Popup -->
  <div class="modal CustomModal" id="hqTopPerformerModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title"> Top 10 Performers  </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
      <div class="col md-12">
        <div id="hquseraccordionper" class="myaccordion">
          @foreach($tracks as $track)
          <div class="card">
            <div class="card-header" id="hqtopperformerheadingOne<?php echo $track->id;?>">
              <h2 class="mb-0 performercollapseclick" data-url2="<?php echo base64_encode($track->id);?>">
              <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#hqperformercoursecollapseOne<?php echo $track->id;?>" aria-expanded="false" aria-controls="hqperformercoursecollapseOne<?php echo $track->id;?>">{{$track->full_name}}
                <span class="fa-stack fa-2x">
                <i class="fa fa-circle fa-stack-2x"></i>
                <i class="fa fa-plus fa-stack-1x fa-inverse"></i>
                </span>
              </button>
              </h2>
            </div>
             <div id="hqperformercoursecollapseOne<?php echo $track->id;?>" data-url2="<?php echo base64_encode($track->id);?>" class="collapse" aria-labelledby="performercourseheadingOne<?php echo $track->id;?>" data-parent="#hquseraccordionper">
              <div class="card-body">




              
              <div class="container">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group customtooltip" style="display: flex;">
                          <select class="form-control top_months" id="hqtop_months<?php echo $track->id;?>" name="top_months" style="width: auto;margin-left: 80%">
                          <option value="" selected>All Months</option>
                          </select>
                          <button type="button" id="hqtopperformer<?php echo $track->id;?>" data-url2="<?php echo base64_encode($track->id);?>" class="btn btn-danger topperformer" action="javascript:void(0);" style="color: aliceblue;">Go</button>
                      </div>
                   
                    </div>
                  </div>
              </div>




               <div class="col md-12">
                 <table  class="table table-hover nowrap table-bordered table-striped hqperformerexample<?php echo $track->id;?>" style="width:100%">
                  <thead>
                    <tr>
                        <th data_id=""></th>
                         <th>@lang('labels.dashuser.fields.sno')</th>
                        <th style="width:50%">@lang('labels.dashuser.fields.fullname')</th>
                        <th>@lang('labels.dashuser.fields.designation')</th>
                        <th>@lang('labels.dashuser.fields.functional_role')</th>
                        <th> Division / State Centre / District</th>
                        <th>@lang('labels.dashuser.fields.total_course')</th>
                        
                        <th>State</th>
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
<script type="text/javascript" src="{{asset('newdashboard/js/popper.min.js')}}"></script>
<script type="text/javascript" src="{{asset('newdashboard/js/bootstrap.min.js')}}"></script>
<script type="text/javascript" src="{{asset('newdashboard/carousel/owl.carousel.js')}}"></script> 
<script type="text/javascript" src="{{asset('newdashboard/js/waypoints.min.js')}}"></script> 
<script type="text/javascript" src="{{asset('newdashboard/js/jquery.counterup.min.js')}}"></script> 
<script type="text/javascript" src="{{asset('newdashboard/js/bootstrap-datepicker.js')}}"></script>
  

<script src="{{asset('newdashboard/js/highcharts.js')}}"></script>
<script src="{{asset('newdashboard/js/exporting.js')}}"></script> 
<!--<script src="{{asset('newdashboard/js/export-data.js')}}"></script>--> 
    <!--------------------date picker----------------->
<script type="text/javascript" src="{{asset('newdashboard/js/moment.min.js')}}"></script>
<script type="text/javascript" src="{{asset('newdashboard/js/daterangepicker.min.js')}}"></script>
  
<script type="text/javascript" src="{{asset('assets/dashboard/datatable/js/datatable/jquery.dataTables.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/dashboard/js/datatable/dataTables.bootstrap4.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/dashboard/js/datatable/dataTables.buttons.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/dashboard/js/datatable/datatable/buttons.bootstrap4.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/dashboard/js/datatable/datatable/jszip.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/dashboard/js/datatable/datatable/pdfmake.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/dashboard/js/datatable/datatable/vfs_fonts.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/dashboard/js/datatable/datatable/buttons.html5.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/dashboard/js/datatable/datatable/buttons.print.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/dashboard/js/datatable/datatable/buttons.colVis.min.js')}}"></script>

<script>
    //var nc=$.noConflict();
      $('.count').counterUp({
        delay: 10,
        time: 2000
      });
      $('.count').addClass('animated fadeInDownBig');
      $('h4').addClass('animated fadeIn');
   </script>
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

var url_route = "";
var startdate='{{ $startdate }}';
var enddate='{{ $enddate }}';
var functionalid='{{ base64_encode($functionalroleid) }}';
var divisionid='{{ base64_encode($divisionid) }}';
var stateid='{{ base64_encode($stateid) }}';
var designationid='{{ base64_encode($designationid) }}';
var userid='{{ base64_encode($userid) }}';
var training_type=0;
var track_id;
var table;
var area = 1;
  $(".nav-fill").on('click',function(){
    if($('#nav-home-tab').hasClass("active")){
      $('#livecollapseOne1').attr('data-area',1);
      $('#livecollapseOne2').attr('data-area',1);

    }if($('#nav-contact-tab').hasClass("active")){
      $('#livecollapseOne1').attr('data-area',2);
      $('#livecollapseOne2').attr('data-area',2);

    }if($('#nav-profile-tab').hasClass("active")){
      $('#livecollapseOne1').attr('data-area',3);
      $('#livecollapseOne2').attr('data-area',3);
    }
  });  
  $(".dg_dashboard_analytics").click(function(){
    $(".collapse").collapse('hide');
    var vals=$(this).text();
    if(vals==" Completed Trainings" || vals==" Completed Executive Briefings" || vals==" Completed Seminars"){
    $(".nominated").text("Participants");
    }else{  
    $(".nominated").text("Nominated");
    }
    
    $("#modaltitle1").text(vals);
    if($('#livecollapseOne2').attr('data-area')==1){
      $("#modaltitle1").append(" for PAN India");
    }
    if($('#livecollapseOne2').attr('data-area')==2){
      $("#modaltitle1").append(" for Delhi HQ");
    }
   
    url_route=$(this).attr("data-url");
    training_type = $(this).attr("data-training");
    startdate='{{ $startdate }}';
    enddate='{{ $enddate }}';
    functionalid='{{ $functionalroleid }}';
    divisionid='{{ $divisionid }}';
    stateid='{{ $stateid }}';
    designationid='{{ $designationid }}';
    userid='{{ $userid }}';
    
      $(".livetrainingModal1").modal('show');
  });
  
  $('#livecollapseOne1').on('hide.bs.collapse',function(){
    $(".liveexample1").DataTable().clear();
    $(".liveexample1").DataTable().destroy();
    //$('select[id="vertical1"]').empty();                                            
    //$("<option value='all'>All Verticals</option>").appendTo('select[id="vertical1"]');
    $('#course_yeartraining2').val('{{base64_encode(2021)}}').attr('selected');
    $('#state1').val('').attr('selected');


  });
  $('#livecollapseOne2').on('hide.bs.collapse',function(){
    $(".liveexample2").DataTable().clear();
    $(".liveexample2").DataTable().destroy();
   // $('select[id="vertical2"]').empty();                                            
    //$("<option value='all'>All Verticals</option>").appendTo('select[id="vertical2"]');
    $('#course_yeartraining2').val('{{base64_encode(2021)}}').attr('selected');
    $('#state2').val('').attr('selected');
  });
  
 
  $('#livecollapseOne1').on('show.bs.collapse',function(){
      $('#vertical1').val('all');
      if($('#livecollapseOne1').attr('data-area')==2){
        $(".state_tr_id1").hide();
      }else{
        $(".state_tr_id1").show();
      }
      track_id=$(this).attr("data-url2");
      area=$(this).attr("data-area");
    

    // $.ajax({                                                          //---------First Time Run
    //                 url: "trainingYear-ajax_dd/{{base64_encode('2021')}}/{{base64_encode('all')}}/MQ==/"+training_type+'/'+area,
    //                 type: "GET",
    //                 dataType: "JSON",
    //                 success:function(data) {
                      
    //         $.each(data, function(keys,arr){
    //                           $('select[id="vertical1"]').append('<option value="'+ arr.id+'">'+ arr.name+'</option>');
    //                     });
    //                 }

    //             });
  
    // $('#course_yeartraining1').on('change', function() {  // -----------------------------------------FOR YEAR CHANGE TDP
    //   var year= $(this).val();
    //   var stateid= $('#state').val();
    //   $('select[id="vertical1"]').empty();
    //   $("<option value='all'>All Verticals</option>").appendTo('select[id="vertical1"]');
    //   $.ajax({
    //     url: 'trainingYear-ajax_dd/'+year+'/'+stateid+'/'+track_id+'/'+training_type+'/'+area,
    //     type: "GET",
    //     dataType: "JSON",
    //     success:function(data) {
        
        
    //       $.each(data, function(keys,arr){
    //         console.log(arr);
    //           $('select[id="vertical1"]').append('<option value="'+ arr.id +'">'+ arr.name+'</option>');
    //       });
    //     }

    //   });
    // });    
      

    function GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical){

      
      /*-----------------------------------------------------------Format for Child Row-------------------------------------------------------------------*/

      function format1(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid,year,vertical) {
    
          var APP_URL = {!! json_encode(url('/')) !!};
          var url_route = APP_URL+"/user/get-dashboard-crt-user";
          $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
                      data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,year:year,vertical:vertical,_token:"{{csrf_token()}}" },
            complete: function (response) {
              var data = JSON.parse(response.responseText);
              var thead = '',  tbody = '';
                //for (var key in data[0]) {
                  thead += '<tr><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
                //}
                if(data.recordsTotal>0){
                $.each(data.data, function (i, d) {
                  tbody += '<tr><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
                  
                });
                }else{
                  tbody += '<tr><td colspan="6" style="text-align:center;">No Record Found</td></tr>';
                } 
              callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show(); 
            },
            error: function () {
              $('#output').html('Bummer: there was an error!');
            }
          });
      }

      /*-----------------------------------------Initial Table Ajax------------------------------------------------*/

      
      table = $('.liveexample1').DataTable({
        "scrollX": true,
        "processing": true,
        "language": {
          "emptyTable": "No Record Found",
         "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
         
       },
		lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
        dom: 'lBfrtip',
          buttons: [
            'excel', 'pdf'
          ],
        
        "ajax":{
                "url": url_route,
                "dataType": "json",
                "type": "POST",
               
          "data":{ track_id:track_id,year:year,vertical:vertical,state_id:stateid,_token:"{{csrf_token()}}" }
              },
          
          "columns": [
            {
          "target":     '0',
          "className":      'details-control table1' ,
          "orderable":      false,
          "data":           null,
          "createdCell":  function (td, cellData, rowData, row, col) {
              $(td).attr('data_id', rowData.id); 
              $(td).attr('data_state', stateid); 
              $(td).attr('data_year', year); 
              $(td).attr('data_vertical', vertical); 
            },
              "defaultContent": ''
            },
        
              { "data": "sno" },
              { "data": "categories" },
              { "data": "title" },
              { "data": "training_for" },
              { "data": "level" },
              // { "data": "fyear" },
              { "data": "duration" },
              { "data": "Total_Nominated" },
              { "data": "resstate" },
              { "data": "state" },
              { "data": "address" }
            ],
        "order": [[1, 'asc']]
        
      });

        /* ------------------------------------------------------------child row Open/close function -----------------------------------------*/


      $('.liveexample1 tbody').off().on('click', 'td.details-control.table1', function () {
        
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");

        var stateid=$(this).attr("data_state");
        var vertical=$(this).attr("data_vertical");
        var year=$(this).attr("data_year");

        if(row.child.isShown()) {
            // This row is already open - close it

            row.child.hide();
            tr.removeClass('shown');
            //row.child.remove();
        }else{
      
      // Open this row            

          format1(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid,year,vertical);
        tr.addClass('shown');
        }
    });

    }
  
    var year = $("#course_yeartraining1").val();
    var vertical = $("#vertical1").val();
    GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical);


    $('button[id="training_filter1"]').off().on("click", function(event){
   
      event.preventDefault();
      track_id="MQ==";
      $('.liveexample1').DataTable().destroy();
      var year= $('#course_yeartraining1').val();
      var vertical= $('#vertical1').val();
      var stateid= $('#state1').val();
      GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical);
    });

    
  });
  $('#livecollapseOne2').on('show.bs.collapse',function(){
    $('#vertical2').val('all');
    if($('#livecollapseOne2').attr('data-area')==2){
      $(".state_tr_id2").hide();
    }else{
      $(".state_tr_id2").show();
    }
    track_id=$(this).attr("data-url2");

    
    // $.ajax({                                                          //---------------------------------------First Time Run
    //                 url: "trainingYear-ajax_dd/{{base64_encode('2021')}}/{{base64_encode('all')}}/Mg==/"+training_type+'/'+area,
    //                 type: "GET",
    //                 dataType: "JSON",
    //                 success:function(data) {
          
    //         $.each(data, function(keys,arr){
    //                           $('select[id="vertical2"]').append('<option value="'+ arr.id+'">'+ arr.name+'</option>');
    //                     });
    //                 }

    //             });
  
    // $('#course_yeartraining1').on('change', function() {  // -----------------------------------------FOR YEAR CHANGE MDP
    //   var year= $(this).val();
    //   var stateid= $('#state').val();
    //   $('select[id="vertical2"]').empty();
    //   $("<option value='all'>All Verticals</option>").appendTo('select[id="vertical2"]');
    //   $.ajax({
    //     url: 'trainingYear-ajax_dd/'+year+'/'+stateid+'/'+track_id+'/'+training_type+'/'+area,
    //     dataType: "JSON",
    //     success:function(data) {
        
        
    //       $.each(data, function(keys,arr){
    //         console.log(arr);
    //           $('select[id="vertical2"]').append('<option value="'+ arr.id +'">'+ arr.name+'</option>');
    //       });
    //     }

    //   });
    // });    
      


    function GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical){

      
      /*----------------------------Format for Child Row-----------------------------------*/

      function format1(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid,year,vertical) {
    
          var APP_URL = {!! json_encode(url('/')) !!};
          var url_route = APP_URL+"/user/get-dashboard-crt-user";
          $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
                      data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,year:year,vertical:vertical,_token:"{{csrf_token()}}" },
            complete: function (response) {
              var data = JSON.parse(response.responseText);
              var thead = '',  tbody = '';
                //for (var key in data[0]) {
                  thead += '<tr><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
                //}
                if(data.recordsTotal>0){
                $.each(data.data, function (i, d) {
                  tbody += '<tr><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
                  
                });
                }else{
                  tbody += '<tr><td colspan="6" style="text-align:center;">No Record Found</td></tr>';
                } 
              callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable liveexample">' + thead + tbody + '</table>')).show(); 
            },
            error: function () {
              $('#output').html('Bummer: there was an error!');
            }
          });
      }

      /*-----------------------------------------Initial Table Ajax------------------------------------------------*/


      table = $('.liveexample2').DataTable({
        "scrollX": true,
        "processing": true,
      
        "language": {
          "emptyTable": "No Record Found",
         "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
         
       },
		lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
        dom: 'lBfrtip',
          buttons: [
            'excel', 'pdf'
          ],
        "ajax":{
                "url": url_route,
                "dataType": "json",
                "type": "POST",
          "data":{ track_id:track_id,year:year,vertical:vertical,state_id:stateid,_token:"{{csrf_token()}}" }
              },
          
          "columns": [
            {
          "target":     '0',
          "className":      'details-control' ,
          "orderable":      false,
          "data":           null,
          "createdCell":  function (td, cellData, rowData, row, col) {
              $(td).attr('data_id', rowData.id); 
              $(td).attr('data_state', stateid); 
              $(td).attr('data_year', year); 
              $(td).attr('data_vertical', vertical); 
            },
              "defaultContent": ''
            },
        
              { "data": "sno" },
              { "data": "categories" },
              { "data": "title" },
              { "data": "training_for" },
              { "data": "level" },
              // { "data": "fyear" },
              { "data": "duration" },
              { "data": "Total_Nominated" },
              { "data": "resstate" },
              { "data": "state" },
              { "data": "address" }
            ],
        "order": [[1, 'asc']]
      
      });

        /* ------------------------------------------------------------child row Open/close function -----------------------------------------*/


      $('.liveexample2 tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");

        var stateid=$(this).attr("data_state");
        var vertical=$(this).attr("data_vertical");
        var year=$(this).attr("data_year");

        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        }else{
      
      // Open this row
             format1(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid,year,vertical);
            tr.addClass('shown');
        }
    });

    }
  
    var year = $("#course_yeartraining2").val();
    var vertical = $("#vertical2").val();
    GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical);


    $('button[id="training_filter2"]').off().on("click", function(event){
    
      event.preventDefault();
      track_id="Mg==";
      $('.liveexample2').DataTable().destroy();
      var year= $('#course_yeartraining2').val();
      var vertical= $('#vertical2').val();
      var stateid= $('#state2').val();
      GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical);
    });
    
  });



  
</script>

<script> //--------------------------------------- HQ TOTAL COURSES MODAL JS ----------------------------------------------------
var url_route = "";
var startdate='{{ $startdate }}';
var enddate='{{ $enddate }}';
var functionalid='{{ base64_encode($functionalroleid) }}';
var divisionid='{{ base64_encode($divisionid) }}';
var designationid='{{ base64_encode($designationid) }}';
var userid='{{ base64_encode($userid) }}';
var track_id;

  $(".hdg_dashboard_course").click(function(){
    $(".collapse").collapse('hide');
        
            
        var val=$(this).text();
        $("#hqcoursetitle").text(val);
       
        url_route=$(this).attr("data-url");
    
        startdate='{{ $startdate }}';
        enddate='{{ $enddate }}';
        functionalid='{{ base64_encode($functionalroleid) }}';
        divisionid='{{ base64_encode($divisionid) }}';
        designationid='{{ base64_encode($designationid) }}';
        userid='{{ base64_encode($userid) }}';
        
        $('.hqcourseexample1').DataTable().destroy();
        $(".hqtotalcourse").modal('show');
  });
  











/*----------------------------------------Subchild Modal table function -----------------------------------------*/

function detailsFunctionHQ(element){ 
    var year = $(element).attr("data-year");     // Add years as an argument for modal table,========================================================
  

    $('.hqlessoncourse').DataTable().destroy();
    var val = element.getAttribute("data_id");
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/get-dashboard-hq-courses";
     //shift it below after fixing
    table = $('.hqlessoncourse').DataTable( {
        columnDefs: [
        { width: '10%', targets: 0 }
        ],
        fixedColumns: true,
        "scrollX": true,
        "processing": true,
        "language": {
          "emptyTable": "No Record Found",
         "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
         
       },
		lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
        dom: 'lBfrtip',
        buttons: [
        'excel', 'pdf'
        ],
        "ajax":{
                "url": url_route,
                "dataType": "json",
                "type": "POST",
                "data":{ years:year,id:val,_token:"{{csrf_token()}}" }
            },
            "columns": [
                        { "data": "sno" },
                        { "data": "title" },
                        { "data": "difficulty" },
                        { "data": "participants" },
            ],
    });
    $(".hqlessoncourses").modal('show'); 
}

  $('#coursecollapseOneHQ1').on('hide.bs.collapse',function(){
    $(".hqcourseexample1").DataTable().clear();
    $(".hqcourseexample1").DataTable().destroy();
  });
  $('#coursecollapseOneHQ2').on('hide.bs.collapse',function(){
    $(".hqcourseexample2").DataTable().clear();
    $(".hqcourseexample2").DataTable().destroy();
  });

  $('#coursecollapseOneHQ1').on('show.bs.collapse',function(){


    var track_id=$(this).attr("data-url2");
    // $('.hqcourseexample').DataTable().destroy();
    
    function tableShow(years,track_id){
        
          /*----------------------------Format for Child Row-----------------------------------*/
        var year = years;
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/dashboard_get-dashboard-hq-courses-data";
      
        function format(callback, valued,track_id) {
                
                var APP_URL = {!! json_encode(url('/')) !!};
                var url_route = APP_URL+"/user/get-dashboard-hq-category-courses";
                $.ajax({
                    url:url_route,
                    dataType: "json",
                    type: "POST",
                    data:{years:year,track_id:track_id,id:valued,_token:"{{csrf_token()}}" },
                    complete: function (response) {
                        var data = JSON.parse(response.responseText);
                        
                        var thead = '',  tbody = '';
                            thead += '<tr><th>  </th><th>S.No.</th><th>Sub Category</th><th>No. Of Courses</th><th>No. Of Users</th><tr>';
                            if(data.recordsTotal>0){
                            $.each(data.data, function (i, d) {
                                tbody += '<tr><td data-year="'+years+'" data_id="'+ d.id +'" onclick="detailsFunctionHQ(this);" class="myclickbutton">+</td><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.total_courses + '</td><td>' + d.participants + '</td></tr>';
                                
                            });
                            }else{
                                tbody += '<tr><td colspan="5" style="text-align:center;">No Record Found</td></tr>';
                            }
                        var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer mytab">' + thead + tbody + '</table>';
                        
                            callback($(tab)).show();  
                    },
                    error: function () {
                        $('#output').html('Bummer: there was an error!');
                    }
                });
                
        }


        /*-----------------------------------------Initial Table Ajax------------------------------------------------*/


        var table = $(".hqcourseexample1").DataTable({
            columnDefs: [
                { width: '20%', targets: 0 }
            ],
            fixedColumns: true,
            "processing": true,
            "language": {
          "emptyTable": "No Record Found",
         "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
         
       },
            "serverSide": false,
            dom: 'lBfrtip',
			lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
            buttons: ['excel', 'pdf'],
            "ajax": {
                    "url": url_route,
                    "dataType": "json",
                    "type": "POST",
                    "data":{ track_id:track_id,years:year,_token:"{{csrf_token()}}" },
                    },
            "columns": [
                {
                    "className":      'details-control HQ',
                    "orderable":      false,
                    "data":           null,
                    "defaultContent": '',
                    "width": "10%",
                    "createdCell":  function (td, cellData, rowData, row, col) {
                            $(td).attr('data_id', rowData.id); 
                        },
                },
                { "data": "sno" },
                { "data": "category_name" },
                { "data": "total_courses" },
                { "data": "participands" }
            ],

        });


        /* ------------------------------------------------------------child row Open/close function -----------------------------------------*/

        $(".hqcourseexample1").off().on('click', 'td.details-control.HQ', function () {
            
            var tr = $(this).closest('tr');
            var row = table.row( tr );
            var val=$(this).attr("data_id");


            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }
            else {
                // Open this row
                format(row.child, val,track_id);
                tr.addClass('shown');
            }
        });
    };

    tableShow(2021,track_id);

    $(".filtercoursedataHQ1").on('click',function(){
      $(".hqcourseexample1").DataTable().clear();
      $(".hqcourseexample1").DataTable().destroy();
      tableShow($('#HQcourse_year_11').val(),track_id);
  });

  });
  $('#coursecollapseOneHQ2').on('show.bs.collapse',function(){


    var track_id=$(this).attr("data-url2");
    // $('.hqcourseexample').DataTable().destroy();
    
    function tableShow(years,track_id){
        
          /*----------------------------Format for Child Row-----------------------------------*/
        var year = years;
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/dashboard_get-dashboard-hq-courses-data";
      
        function format(callback, valued,track_id) {
                
                var APP_URL = {!! json_encode(url('/')) !!};
                var url_route = APP_URL+"/user/get-dashboard-hq-category-courses";
                $.ajax({
                    url:url_route,
                    dataType: "json",
                    type: "POST",
                    data:{years:year,track_id:track_id,id:valued,_token:"{{csrf_token()}}" },
                    complete: function (response) {
                        var data = JSON.parse(response.responseText);
                        
                        var thead = '',  tbody = '';
                            thead += '<tr><th>  </th><th>S.No.</th><th>Sub Category</th><th>No. Of Courses</th><th>No. Of Users</th><tr>';
                            if(data.recordsTotal>0){
                            $.each(data.data, function (i, d) {
                                tbody += '<tr><td data-year="'+years+'" data_id="'+ d.id +'" onclick="detailsFunctionHQ(this);" class="myclickbutton">+</td><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.total_courses + '</td><td>' + d.participants + '</td></tr>';
                                
                            });
                            }else{
                                tbody += '<tr><td colspan="5" style="text-align:center;">No Record Found</td></tr>';
                            }
                        var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer mytab">' + thead + tbody + '</table>';
                        
                            callback($(tab)).show();  
                    },
                    error: function () {
                        $('#output').html('Bummer: there was an error!');
                    }
                });
                
        }


        /*-----------------------------------------Initial Table Ajax------------------------------------------------*/


        var table = $(".hqcourseexample2").DataTable({
            columnDefs: [
                { width: '20%', targets: 0 }
            ],
            fixedColumns: true,
            "processing": true,
            "language": {
          "emptyTable": "No Record Found",
         "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
         
       },
            "serverSide": false,
            dom: 'lBfrtip',
			lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
            buttons: ['excel', 'pdf'],
            "ajax": {
                    "url": url_route,
                    "dataType": "json",
                    "type": "POST",
                    "data":{ track_id:track_id,years:year,_token:"{{csrf_token()}}" },
                    },
            "columns": [
                {
                    "className":      'details-control HQ',
                    "orderable":      false,
                    "data":           null,
                    "defaultContent": '',
                    "width": "10%",
                    "createdCell":  function (td, cellData, rowData, row, col) {
                            $(td).attr('data_id', rowData.id); 
                        },
                },
                { "data": "sno" },
                { "data": "category_name" },
                { "data": "total_courses" },
                { "data": "participands" }
            ],

        });


        /* ------------------------------------------------------------child row Open/close function -----------------------------------------*/

        $(".hqcourseexample2").off().on('click', 'td.details-control.HQ', function () {
            
            var tr = $(this).closest('tr');
            var row = table.row( tr );
            var val=$(this).attr("data_id");


            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }
            else {
                // Open this row
                format(row.child, val,track_id);
                tr.addClass('shown');
            }
        });
    };

    tableShow(2021,track_id);

    $(".filtercoursedataHQ2").on('click',function(){
      $(".hqcourseexample2").DataTable().clear();
      $(".hqcourseexample2").DataTable().destroy();
      tableShow($('#HQcourse_year_12').val(),track_id);
    });

  });































//   //===========================================================================
//   $(".coursecollapseclickhqtotalcourses").click(function(){
//     $('.hqcourseexample').DataTable().destroy();
//       track_id=$(this).attr("data-url2");
//       table = $('.hqcourseexample').DataTable( {
//         "scrollX": true,
//         "processing": true,
        
//         dom: 'lBfrtip',
//           buttons: [
//             'excel', 'pdf'
//           ],
//           "ajax":{
//                   "url": url_route,
//                   "dataType": "json",
//                   "type": "POST",
//                   "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
//                    },
        
//           "columns": [
//               {
//                 "target":     '0',
//                 "className":      'details-control' ,
//                 "orderable":      false,
//                 "data":           null,
//                 "createdCell":  function (td, cellData, rowData, row, col) {
//                   $(td).attr('data_id', rowData.id); 
//                 },
//                 "defaultContent": ''
//               },
//                 { "data": "sno" },
//                 { "data": "category_name" },
//                 { "data": "total_courses" },
//                 { "data": "participands" }
//           ],
//             "order": [[1, 'asc']]
//       });
//   });
//   //===========================================================================
//   // Add event listener for opening and closing details
//   $('.hqcourseexample').on('click', 'td.details-control', function () {

//     var tr = $(this).closest('tr');
//     var row = table.row(tr);
//     var val=$(this).attr("data_id");
//       if (row.child.isShown()) {
//         // This row is already open - close it
//         row.child.hide();
//         tr.removeClass('shown');
//       }else{
//         // Open this row
//         formathqtotcourses(row.child, val,track_id,functionalid,divisionid,designationid,userid);
//         tr.addClass('shown');
//       }
//   });
//   //===========================================================================
//   function formathqtotcourses(callback, valued,track_id,functionalid,divisionid,designationid,userid) {
//     var APP_URL = {!! json_encode(url('/')) !!};
//     var url_route = APP_URL+"/user/get-dashboard-hq-category-courses";
//       $.ajax({
//           url:url_route,
//           dataType: "json",
//           type: "POST",

//           data:{ track_id:track_id,startdate:startdate,id:valued,_token:"{{csrf_token()}}" },
//           complete: function (response) {
//             var data = JSON.parse(response.responseText);
//             var thead = '',  tbody = '';
//               //for (var key in data[0]) {
//               thead += '<tr><th></th><th>S.No.</th><th>Sub Category</th><th>No. Of Courses</th><th>No. Of User</th><tr>';
//               //}
//               if(data.recordsTotal>0){
//                 $.each(data.data, function (i, d) {
//                   tbody += '<tr><td data_id2="'+ d.id +'" onclick="javascript: myFunctionhq(this);" class="myclickbutton">+</td><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.total_courses + '</td><td>' + d.participants + '</td></tr>';
//                 });
//               }else{
//                 tbody += '<tr><td colspan="5" style="text-align:center;">No data available in table</td></tr>';
//               }
//               var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer mytab">' + thead + tbody + '</table>';
//               callback($(tab)).show();  
//           },
//           error: function () {
//             $('#output').html('Bummer: there was an error!');
//           }
//         });
//       }
// //===========================================================================
// // Add event listener for opening and closing details
//   function myFunctionhq(element) {
//     var val=element.getAttribute("data_id2");
//     $('.hqlessoncourse').DataTable().destroy();
//     var APP_URL = {!! json_encode(url('/')) !!};
//     var url_route = APP_URL+"/user/get-dashboard-hq-courses";
//       table = $('.hqlessoncourse').DataTable( {
//         "scrollX": true,
//         "processing": true,
//         dom: 'lBfrtip',
//         buttons: [
//           'excel', 'pdf'
//         ],
//         "ajax":{
//                 "url": url_route,
//                 "dataType": "json",
//                 "type": "POST",
//                 "data":{ id:val,_token:"{{csrf_token()}}" }
//               },
//               "columns": [
//                         { "data": "sno" },
//                         { "data": "title" },
//                         { "data": "difficulty" },
//                         { "data": "participants" },
//               ],
//       });
//       $(".hqlessoncourses").modal('show');
//     }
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
var table;

  $(".sdg_dashboard_analytics").click(function(){
    $(".collapse").collapse('hide');
    
    
      var val=$(this).text();
    if(val==" Completed Trainings" || val==" Completed Executive Briefings" || val==" Completed Seminars"){
    $(".snominated").text("Participants");
    }else{  
    $(".snominated").text("Nominated");
    }
    
        $("#smodaltitle1").text(val);
        $("#smodaltitle1").append(" for State");
        url_route=$(this).attr("data-url");
        training_type = $(this).attr("data-training");
        startdate='{{ $startdate }}';
        enddate='{{ $enddate }}';
        functionalid='{{ base64_encode($functionalroleid) }}';
        divisionid='{{ base64_encode($divisionid) }}';
        stateid='{{ base64_encode($stateid) }}';
        designationid='{{ base64_encode($designationid) }}';
        userid='{{ base64_encode($userid) }}';
        
    
  
      
    $(".slivetrainingModal1").modal('show');
  });
  



  $('#slivecollapseOne1').on('hide.bs.collapse',function(){
    $(".sliveexample1").DataTable().clear();
    $(".sliveexample1").DataTable().destroy();
    //$('select[id="svertical1"]').empty();                                           
   // $("<option value='all'>All Verticals</option>").appendTo('select[id="svertical1"]');
    $('#scourse_yeartraining2').val('{{base64_encode(2021)}}').attr('selected');
    $('#sstate1').val('').attr('selected');
  });
  $('#slivecollapseOne2').on('hide.bs.collapse',function(){
    $(".sliveexample2").DataTable().clear();
    $(".sliveexample2").DataTable().destroy();
  //  $('select[id="svertical2"]').empty();                                           
  //  $("<option value='all'>All Verticals</option>").appendTo('select[id="svertical2"]');
    $('#scourse_yeartraining2').val('{{base64_encode(2021)}}').attr('selected');
    $('#sstate2').val('').attr('selected');
  });
  
 
  $('#slivecollapseOne1').on('show.bs.collapse',function(){
    $('#svertical1').val('all');

    $('#sstate1 option').each(function() {
        if ( $(this).val() == 'NDQ=' ) {
            $(this).remove();
        }
      });
    track_id=$(this).attr("data-url2");
   
  

    // $.ajax({                                                          //---------First Time Run
    //                 url: "trainingYearState-ajax_dd/{{base64_encode('2021')}}/{{base64_encode('all')}}/MQ==/"+training_type,
    //                 type: "GET",
    //                 dataType: "JSON",
    //                 success:function(data) {
          
    //         $.each(data, function(keys,arr){
    //                           $('select[id="svertical1"]').append('<option value="'+ arr.category_id+'">'+ arr.name+'</option>');
    //                     });
    //                 }

    //             });
  
    // $('#course_yeartraining1').on('change', function() {  // -----------------------------------------FOR YEAR CHANGE TDP
    //   var year= $(this).val();
    //   var stateid= $('#sstate1').val();
    //   $('select[id="svertical1"]').empty();
    //   $("<option value='all'>All Verticals</option>").appendTo('select[id="svertical1"]');
    //   $.ajax({
    //     url: 'trainingYearState-ajax_dd/'+year+'/'+stateid+'/'+track_id+'/'+training_type,
    //     type: "GET",
    //     dataType: "JSON",
    //     success:function(data) {
        
        
    //       $.each(data, function(keys,arr){
    //         console.log(arr);
    //           $('select[id="svertical1"]').append('<option value="'+ arr.category_id +'">'+ arr.name+'</option>');
    //       });
    //     }

    //   });
    // });    
      

    function GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical){

      console.log(vertical);

      /*-----------------------------------------------------------Format for Child Row-------------------------------------------------------------------*/

      function format1(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid,year,vertical) {
    
          var APP_URL = {!! json_encode(url('/')) !!};
          var url_route = APP_URL+"/user/get-dashboard-crt-user";
          $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
                      data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,year:year,vertical:vertical,_token:"{{csrf_token()}}" },
            complete: function (response) {
              var data = JSON.parse(response.responseText);
              var thead = '',  tbody = '';
                //for (var key in data[0]) {
                  thead += '<tr><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
                //}
                if(data.recordsTotal>0){
                $.each(data.data, function (i, d) {
                  tbody += '<tr><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
                  
                });
                }else{
                  tbody += '<tr><td colspan="6" style="text-align:center;">No Record Found</td></tr>';
                } 
              callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show(); 
            },
            error: function () {
              $('#output').html('Bummer: there was an error!');
            }
          });
      }

      /*-----------------------------------------Initial Table Ajax------------------------------------------------*/


      table = $('.sliveexample1').DataTable({
        "scrollX": true,
        "processing": true,
        "language": {
          "emptyTable": "No Record Found",
         "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
         
       },
		lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
        dom: 'lBfrtip',
          buttons: [
            'excel', 'pdf'
          ],
        "ajax":{
                "url": url_route,
                "dataType": "json",
                "type": "POST",
          "data":{ track_id:track_id,year:year,vertical:vertical,state_id:stateid,_token:"{{csrf_token()}}" }
              },
          
          "columns": [
            {
          "target":     '0',
          "className":      'details-control table1' ,
          "orderable":      false,
          "data":           null,
          "createdCell":  function (td, cellData, rowData, row, col) {
              $(td).attr('data_id', rowData.id); 
              $(td).attr('data_state', stateid); 
              $(td).attr('data_year', year); 
              $(td).attr('data_vertical', vertical); 
            },
              "defaultContent": ''
            },
        
              { "data": "sno" },
              { "data": "categories" },
              { "data": "title" },
              { "data": "training_for" },
              { "data": "level" },
              // { "data": "fyear" },
              { "data": "duration" },
              { "data": "Total_Nominated" },
              { "data": "resstate" },
              { "data": "state" },
              { "data": "address" }
            ],
        "order": [[1, 'asc']]
        
      });

        /* ------------------------------------------------------------child row Open/close function -----------------------------------------*/


      $('.sliveexample1 tbody').off().on('click', 'td.details-control.table1', function () {
        
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");

        var stateid=$(this).attr("data_state");
        var vertical=$(this).attr("data_vertical");
        var year=$(this).attr("data_year");

        if(row.child.isShown()) {
            // This row is already open - close it

            row.child.hide();
            tr.removeClass('shown');
            //row.child.remove();
        }else{
      
      // Open this row            

          format1(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid,year,vertical);
        tr.addClass('shown');
        }
    });

    }
  
    var year = $("#scourse_yeartraining1").val();
    var vertical = $("#svertical1").val();
    GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical);


    $('button[id="training_filter1"]').off().on("click", function(event){
   
      event.preventDefault();
      track_id="MQ==";
      $('.sliveexample1').DataTable().destroy();
      var year= $('#scourse_yeartraining1').val();
      var vertical= $('#svertical1').val();
      console.log(vertical);
      var stateid= $('#sstate1').val();
      GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical);
    });

    
  });
  
  $('#slivecollapseOne2').on('show.bs.collapse',function(){
    $('#svertical2').val('all');

    $('#sstate2 option').each(function() {
        if ( $(this).val() == 'NDQ=' ) {
            $(this).remove();
        }
      });
    track_id=$(this).attr("data-url2");
   
  

    // $.ajax({                                                          //---------First Time Run
    //                 url: "trainingYearState-ajax_dd/{{base64_encode('2021')}}/{{base64_encode('all')}}/Mg==/"+training_type,
    //                 type: "GET",
    //                 dataType: "JSON",
    //                 success:function(data) {
          
    //         $.each(data, function(keys,arr){
    //                           $('select[id="svertical2"]').append('<option value="'+ arr.category_id+'">'+ arr.name+'</option>');
    //                     });
    //                 }

    //             });
  
    // $('#course_yeartraining2').on('change', function() {  // -----------------------------------------FOR YEAR CHANGE TDP
    //   var year= $(this).val();
    //   var stateid= $('#state2').val();
    //   $('select[id="svertical2"]').empty();
    //   $("<option value='all'>All Verticals</option>").appendTo('select[id="svertical2"]');
    //   $.ajax({
    //     url: 'trainingYearState-ajax_dd/'+year+'/'+stateid+'/'+track_id+'/'+training_type,
    //     type: "GET",
    //     dataType: "JSON",
    //     success:function(data) {
        
        
    //       $.each(data, function(keys,arr){
    //         console.log(arr);
    //           $('select[id="svertical2"]').append('<option value="'+ arr.category_id +'">'+ arr.name+'</option>');
    //       });
    //     }

    //   });
    // });    
      

    function GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical){

      
      /*-----------------------------------------------------------Format for Child Row-------------------------------------------------------------------*/

      function format1(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid,year,vertical) {
    
          var APP_URL = {!! json_encode(url('/')) !!};
          var url_route = APP_URL+"/user/get-dashboard-crt-user";
          $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
                      data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,year:year,vertical:vertical,_token:"{{csrf_token()}}" },
            complete: function (response) {
              var data = JSON.parse(response.responseText);
              var thead = '',  tbody = '';
                //for (var key in data[0]) {
                  thead += '<tr><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
                //}
                if(data.recordsTotal>0){
                $.each(data.data, function (i, d) {
                  tbody += '<tr><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
                  
                });
                }else{
                  tbody += '<tr><td colspan="6" style="text-align:center;">No data available in table</td></tr>';
                } 
              callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show(); 
            },
            error: function () {
              $('#output').html('Bummer: there was an error!');
            }
          });
      }

      /*-----------------------------------------Initial Table Ajax------------------------------------------------*/


      table = $('.sliveexample2').DataTable({
        "scrollX": true,
        "processing": true,
        "language": {
          "emptyTable": "No Record Found",
         "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
         
       },
		lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
        dom: 'lBfrtip',
          buttons: [
            'excel', 'pdf'
          ],
        "ajax":{
                "url": url_route,
                "dataType": "json",
                "type": "POST",
          "data":{ track_id:track_id,year:year,vertical:vertical,state_id:stateid,_token:"{{csrf_token()}}" }
              },
          
          "columns": [
            {
          "target":     '0',
          "className":      'details-control table1' ,
          "orderable":      false,
          "data":           null,
          "createdCell":  function (td, cellData, rowData, row, col) {
              $(td).attr('data_id', rowData.id); 
              $(td).attr('data_state', stateid); 
              $(td).attr('data_year', year); 
              $(td).attr('data_vertical', vertical); 
            },
              "defaultContent": ''
            },
        
              { "data": "sno" },
              { "data": "categories" },
              { "data": "title" },
              { "data": "training_for" },
              { "data": "level" },
              // { "data": "fyear" },
              { "data": "duration" },
              { "data": "Total_Nominated" },
              { "data": "resstate" },
              
              { "data": "state" },
              { "data": "address" }
            ],
        "order": [[1, 'asc']]
        
      });

        /* ------------------------------------------------------------child row Open/close function -----------------------------------------*/


      $('.sliveexample1 tbody').off().on('click', 'td.details-control.table1', function () {
        
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");

        var stateid=$(this).attr("data_state");
        var vertical=$(this).attr("data_vertical");
        var year=$(this).attr("data_year");

        if(row.child.isShown()) {
            // This row is already open - close it

            row.child.hide();
            tr.removeClass('shown');
            //row.child.remove();
        }else{
      
      // Open this row            

          format1(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid,year,vertical);
        tr.addClass('shown');
        }
    });

    }
  
    var year = $("#scourse_yeartraining2").val();
    var vertical = $("#svertical2").val();
    GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical);


    $('button[id="training_filter2"]').off().on("click", function(event){
   
      event.preventDefault();
      track_id="Mg==";
      $('.sliveexample2').DataTable().destroy();
      var year= $('#scourse_yeartraining2').val();
      var vertical= $('#svertical2').val();
      var stateid= $('#sstate2').val();
      GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical);
    });

    
  });
  




























































//   //===========================================================================
//   $(".scollapseclick").click(function(){
//     $('.sliveexample').DataTable().destroy();
//     track_id=$(this).attr("data-url2");

//     $('select[id="vertical1"]').empty();                                            //--------First Time run
//     $('select[id="vertical2"]').empty();                                            //--------First Time run
//     $("<option value='all'>All Verticals</option>").appendTo('select[id="vertical1"]');
//     $("<option value='all'>All Verticals</option>").appendTo('select[id="vertical2"]');
//     $('#course_yeartraining1').val('{{base64_encode(2021)}}').attr('selected');
//     $('#course_yeartraining2').val('{{base64_encode(2021)}}').attr('selected');
//     $('#state1').val('{{base64_encode("all")}}').attr('selected');
//     $('#state2').val('{{base64_encode("all")}}').attr('selected');

//     $.ajax({                                                          //---------First Time Run
//                     url: "trainingYear-ajax_dd/{{base64_encode('2021')}}/{{base64_encode('all')}}/MQ==",
//                     type: "GET",
//                     dataType: "JSON",
//                     success:function(data) {
          
//             $.each(data, function(keys,arr){
//                               $('select[id="vertical1"]').append('<option value="'+ arr.id+'">'+ arr.name+'</option>');
//                         });
//                         // $('select[name="course_yeartraining"]').empty();
//                     }

//                 });


//     $.ajax({                                                          //---------First Time Run
//                     url: "trainingYear-ajax_dd/{{base64_encode('2021')}}/{{base64_encode('all')}}/Mg==",
//                     type: "GET",
//                     dataType: "JSON",
//                     success:function(data) {
          
//             $.each(data, function(keys,arr){
//                               $('select[id="vertical2"]').append('<option value="'+ arr.id+'">'+ arr.name+'</option>');
//                         });
//                         // $('select[name="course_yeartraining"]').empty();
//                     }

//                 });

//     $('#course_yeartraining1').on('change', function() {  // -----------------------------------------FOR YEAR CHANGE TDP
//       var year= $(this).val();
//       var stateid= $('#state').val();
//       $('select[id="vertical1"]').empty();
//       $("<option value='all'>All Verticals</option>").appendTo('select[id="vertical1"]');
//       $.ajax({
//         url: 'trainingYear-ajax_dd/'+year+'/'+stateid+'/'+track_id,
//         type: "GET",
//         dataType: "JSON",
//         success:function(data) {
        
        
//           $.each(data, function(keys,arr){
//             console.log(arr);
//               $('select[id="vertical1"]').append('<option value="'+ arr.id +'">'+ arr.name+'</option>');
//           });
//         }

//       });
//     });    

//     $('#course_yeartraining1').on('change', function() {  // -----------------------------------------FOR YEAR CHANGE MDP
//       var year= $(this).val();
//       var stateid= $('#state').val();
//       $('select[id="vertical2"]').empty();
//       $("<option value='all'>All Verticals</option>").appendTo('select[id="vertical2"]');
//       $.ajax({
//         url: 'trainingYear-ajax_dd/'+year+'/'+stateid+'/'+track_id,
//         type: "GET",
//         dataType: "JSON",
//         success:function(data) {
        
        
//           $.each(data, function(keys,arr){
//             console.log(arr);
//               $('select[id="vertical2"]').append('<option value="'+ arr.id +'">'+ arr.name+'</option>');
//           });
//         }

//       });
//     });  





//   function GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical){
//     table = $('.sliveexample').DataTable( {
//       "scrollX": true,
//     "processing": true,
        
//       dom: 'lBfrtip',
//         buttons: [
//             'excel', 'pdf'
//         ],
//       "ajax":{
//                      "url": url_route,
//                      "dataType": "json",
//                      "type": "POST",
//           "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
//                    },
        
//           "columns": [
//               {
//           "target":     '0',
//           "className":      'details-control' ,
//           "orderable":      false,
//           "data":           null,
//           "createdCell":  function (td, cellData, rowData, row, col) {
//                   $(td).attr('data_id', rowData.id);
//                   $(td).attr('data_state', stateid); 
//                   $(td).attr('data_year', year); 
//                   $(td).attr('data_vertical', vertical); 
 
//               },
//                   "defaultContent": ''
//               },
      
//         { "data": "sno" },
//         { "data": "categories" },
//         { "data": "title" },
//         { "data": "training_for" },
//         { "data": "level" },
//         { "data": "fyear" },
//         { "data": "duration" },
//         { "data": "Total_Nominated" },
//         { "data": "state" },
//         { "data": "address" }
//       ],
//       "order": [[1, 'asc']]
    
//     });
//   }

//   var year = $(".training_year").val();
//   var vertical = $(".vertical_id").val();
//   GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical);
    
//   $('button[id="training_filter1"]').off().on("click", function(event){
   
//    event.preventDefault();
//    track_id="MQ==";
//    $('.liveexample1').DataTable().destroy();
//    var year= $('#course_yeartraining1').val();
//    var vertical= $('#vertical1').val();
//    var stateid= $('#state1').val();
//    GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical);
//  });
//  $('button[id="training_filter2"]').off().on("click", function(event){
   
//    event.preventDefault();
//    track_id="Mg==";
//    $('.liveexample2').DataTable().destroy();
//    var year= $('#course_yeartraining2').val();
//    var vertical= $('#vertical2').val();
//    var stateid= $('#state2').val();
//    GenerateTable(track_id,functionalid,divisionid,stateid,designationid,userid,startdate,enddate,year,vertical);
//  });


//   });
//   //===========================================================================
//   // Add event listener for opening and closing details
//     $('.sliveexample').on('click', 'td.details-control', function () {
//         var tr = $(this).closest('tr');
//         var row = table.row(tr);
//         var val=$(this).attr("data_id");

//         var stateid=$(this).attr("data_state");
//         var vertical=$(this).attr("data_vertical");
//         var year=$(this).attr("data_year");

//         if (row.child.isShown()) {
//             // This row is already open - close it
//             row.child.hide();
//             tr.removeClass('shown');
//         } else {
      
//       // Open this row
//              format2(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid,year,vertical);
//             tr.addClass('shown');
//         }
//     });
//   //===========================================================================
//   function format2(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid,year,vertical) {
    
//         var APP_URL = {!! json_encode(url('/')) !!};
//         var url_route = APP_URL+"/user/get-dashboard-crt-user";
//         $.ajax({
//           url:url_route,
//           dataType: "json",
//           type: "POST",
//                     data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,year:year,vertical:vertical,_token:"{{csrf_token()}}" },
//           complete: function (response) {
//             var data = JSON.parse(response.responseText);
//             var thead = '',  tbody = '';
//               //for (var key in data[0]) {
//                 thead += '<tr><th>Name</th><th>Emp. Code</th><th>Division</th><th>Functional Role</th><th>Designation</th><th>State</th><tr>';
//               //}
//               if(data.recordsTotal>0){
//               $.each(data.data, function (i, d) {
//                 tbody += '<tr><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.division + '</td><td>' + d.functionalrole + '</td><td>' + d.designation + '</td><td>' + d.state + '</td></tr>';
                
//               });
//               }else{
//                 tbody += '<tr><td colspan="6" style="text-align:center;">No data available in table</td></tr>';
//               } 
//             callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable sliveexample">' + thead + tbody + '</table>')).show();  
//           },
//           error: function () {
//             $('#output').html('Bummer: there was an error!');
//           }
//         });
//         }
</script>

<script> //--------------------------------------- PAN INDIA AND STATE TOTAL COURSES MODAL JS ----------------------------------------------------

var url_route = "";
var startdate='{{ $startdate }}';
var enddate='{{ $enddate }}';
var functionalid='{{ base64_encode($functionalroleid) }}';
var divisionid='{{ base64_encode($divisionid) }}';
var stateid='{{ base64_encode($stateid) }}';
var designationid='{{ base64_encode($designationid) }}';
var userid='{{ base64_encode($userid) }}';
var track_id;
var type = 1;
var ctr =1;
  $(".nav-fill").on('click',function(){
    if($('#nav-home-tab').hasClass("active")){
      $('#coursecollapseOne1').attr('data-type',1);
      $('#coursecollapseOne2').attr('data-type',1);

    }if($('#nav-contact-tab').hasClass("active")){
      $('#coursecollapseOne1').attr('data-type',2);
      $('#coursecollapseOne2').attr('data-type',2);

    }if($('#nav-profile-tab').hasClass("active")){
      $('#coursecollapseOne1').attr('data-type',3);
      $('#coursecollapseOne2').attr('data-type',3);
    }
  });  

  $(".dg_dashboard_course").click(function(){
    $('select[course_year_1] option:eq(2)').attr('selected', 'selected');
    $(".collapse").collapse('hide');
    $(".course_year_1").val('2021');

    
        var val=$(this).text();
        $("#coursetitle1").text(val);
        if($('#coursecollapseOne2').attr('data-type')==1){
          $("#coursetitle1").append(" for PAN India");
        }
        if($('#coursecollapseOne2').attr('data-type')==3){
          $("#coursetitle1").append(" for State");
        }
   
        url_route=$(this).attr("data-url");
    
        startdate='{{ $startdate }}';
        enddate='{{ $enddate }}';
        functionalid='{{ base64_encode($functionalroleid) }}';
        divisionid='{{ base64_encode($divisionid) }}';
         stateid='{{ base64_encode($stateid) }}';
        designationid='{{ base64_encode($designationid) }}';
        userid='{{ base64_encode($userid) }}';
        
    
    $('.courseexample').DataTable().destroy();
      
    $(".totalcourse").modal('show');


  });
  

/*----------------------------------------Subchild Modal table function -----------------------------------------*/

function detailsFunction(element){ 
    var year = $(element).attr("data-year");     // Add years as an argument for modal table,========================================================
    var type = $(element).attr("data-type");
    var stateid = $(element).attr("data-state");


    $('.lessoncourse').DataTable().destroy();
    var val = element.getAttribute("data_id");
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/get-dashboard-courses";
    $(".lessoncourses").modal('show') //shift it below after fixing
    table = $('.lessoncourse').DataTable( {
        columnDefs: [
        { width: '10%', targets: 0 }
        ],
        fixedColumns: true,
        "scrollX": true,
        "processing": true,
        "language": {
          "emptyTable": "No Record Found",
         "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
         
       },
        buttons: [
        'excel', 'pdf'
        ],
        "ajax":{
                "url": url_route,
                "dataType": "json",
                "type": "POST",
                "data":{ years:year,type:type,stateid:stateid,id:val,_token:"{{csrf_token()}}" }
            },
            "columns": [
                        { "data": "sno" },
                        { "data": "title" },
                        { "data": "difficulty" },
                        { "data": "participants" },
            ],
    });
    ;
}
  
  $('#coursecollapseOne1').on('hide.bs.collapse',function(){
    $(".courseexample1").DataTable().clear();
    $(".courseexample1").DataTable().destroy();
    $('select[id="tcstate_id1"]').val("").attr('selected');
  });
  $('#coursecollapseOne2').on('hide.bs.collapse',function(){
    $(".courseexample2").DataTable().clear();
    $(".courseexample2").DataTable().destroy();
    $('select[id="tcstate_id2"]').val("").attr('selected');
    
  });

  $('#coursecollapseOne1').on('show.bs.collapse',function(){
    if($('#coursecollapseOne1').attr('data-type') == 3){
      $('.tcstate_id1 option').each(function() {
        if ( $(this).val() == 'NDQ=' ) {
            $(this).remove();
        }
      });
      //$('select[id="tcstate_id1"]').val("NDQ=").hide();
    }if($('#coursecollapseOne1').attr('data-type') == 1){
      $('.tcstate_id1 option').each(function() {
        if($(this).val()!='NDQ='){
          ctr=0;
         
        }if($(this).val()=='NDQ='){
          ctr = 1;
          return false;
        }
      });
      if(ctr==0){
        $("<option value='NDQ='>Delhi HQ</option>").appendTo('.tcstate_id1')
      }
      //$('select[id="tcstate_id1"]').val("NDQ=").show();
    }
    var type = $(this).attr("data-type");
    var track_id=$(this).attr("data-url2");
    var stateid = $('#tcstate_id1').val();
    // $('.courseexample').DataTable().destroy();
    function tableShow(years,track_id,type,stateid){
        
          /*----------------------------Format for Child Row-----------------------------------*/
        var year = years;
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/dashboard_get-dashboard-courses-data";
      
        function format(callback, valued,track_id,type,stateid) {
                
                var APP_URL = {!! json_encode(url('/')) !!};
                var url_route = APP_URL+"/user/get-dashboard-category-courses";
                $.ajax({
                    url:url_route,
                    dataType: "json",
                    type: "POST",
                    data:{years:year,type:type,stateid:stateid,track_id:track_id,id:valued,_token:"{{csrf_token()}}" },
                    complete: function (response) {
                        var data = JSON.parse(response.responseText);
                        
                        var thead = '',  tbody = '';
                            thead += '<tr><th>  </th><th>S.No.</th><th>Sub Category</th><th>No. Of Courses</th><th>No. Of Users</th><tr>';
                            if(data.recordsTotal>0){
                            $.each(data.data, function (i, d) {
                                tbody += '<tr><td data-state ="'+stateid+'" data-type="'+type+'" data-year="'+years+'" data_id="'+ d.id +'" onclick="detailsFunction(this);" class="myclickbutton">+</td><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.total_courses + '</td><td>' + d.participants + '</td></tr>';
                                
                            });
                            }else{
                                tbody += '<tr><td colspan="5" style="text-align:center;">No Record Found</td></tr>';
                            }
                        var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer mytab">' + thead + tbody + '</table>';
                        
                            callback($(tab)).show();  
                    },
                    error: function () {
                        $('#output').html('Bummer: there was an error!');
                    }
                });
                
        }


        /*-----------------------------------------Initial Table Ajax------------------------------------------------*/


        var table = $(".courseexample1").DataTable({
            columnDefs: [
                { width: '20%', targets: 0 }
            ],
            fixedColumns: true,
            "processing": true,
            "language": {
          "emptyTable": "No Record Found",
         "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
         
       },
            "serverSide": false,
			lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
            dom: 'lBfrtip',
            buttons: ['excel', 'pdf'],
            "ajax": {
                    "url": url_route,
                    "dataType": "json",
                    "type": "POST",
                    "data":{ track_id:track_id,type:type,years:year,stateid:stateid,_token:"{{csrf_token()}}" },
                    },
            "columns": [
                {
                    "className":      'details-control',
                    "orderable":      false,
                    "data":           null,
                    "defaultContent": '',
                    "width": "10%",
                    "createdCell":  function (td, cellData, rowData, row, col) {
                            $(td).attr('data_id', rowData.id); 
                            $(td).attr('data-state', stateid); 
                        },
                },
                { "data": "sno" },
                { "data": "category_name" },
                { "data": "total_courses" },
                { "data": "participands" }
            ],

        });


        /* ------------------------------------------------------------child row Open/close function -----------------------------------------*/

        $(".courseexample1").off().on('click', 'td.details-control', function () {
            
            var tr = $(this).closest('tr');
            var row = table.row( tr );
            var val=$(this).attr("data_id");
            var stateid=$(this).attr("data-state");


            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }
            else {
                // Open this row
                format(row.child, val,track_id,type,stateid);
                tr.addClass('shown');
            }
        });
    };

    tableShow(2021,track_id,type,stateid);

    $(".filtercoursedata1").on('click',function(){
      $(".courseexample1").DataTable().clear();
      $(".courseexample1").DataTable().destroy();
      tableShow($('#course_year_11').val(),track_id,type,$('#tcstate_id1').val());
    });

  });
  $('#coursecollapseOne2').on('show.bs.collapse',function(){
    if($('#coursecollapseOne2').attr('data-type') == 3){
      $('.tcstate_id2 option').each(function() {
        if ( $(this).val() == 'NDQ=' ) {
            $(this).remove();
        }
      });
      //$('select[id="tcstate_id1"]').val("NDQ=").hide();
    }if($('#coursecollapseOne2').attr('data-type') == 1){
      $('.tcstate_id2 option').each(function() {
        if($(this).val()!='NDQ='){
          ctr=0;
         
        }if($(this).val()=='NDQ='){
          ctr = 1;
          return false;
        }
      });
      if(ctr==0){
        $("<option value='NDQ='>Delhi HQ</option>").appendTo('.tcstate_id2')
      }
      //$('select[id="tcstate_id1"]').val("NDQ=").show();
    }
    var type = $(this).attr("data-type");
    var track_id=$(this).attr("data-url2");
    var stateid = $('#tcstate_id2').val();
    // $('.courseexample').DataTable().destroy();
    
    function tableShow(years,track_id,type,stateid){
        
          /*----------------------------Format for Child Row-----------------------------------*/
        var year = years;
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/dashboard_get-dashboard-courses-data";
      
        function format(callback, valued,track_id,type,stateid) {
                
                var APP_URL = {!! json_encode(url('/')) !!};
                var url_route = APP_URL+"/user/get-dashboard-category-courses";
                $.ajax({
                    url:url_route,
                    dataType: "json",
                    type: "POST",
                    data:{years:year,type:type,stateid:stateid,track_id:track_id,id:valued,_token:"{{csrf_token()}}" },
                    complete: function (response) {
                        var data = JSON.parse(response.responseText);
                        
                        var thead = '',  tbody = '';
                            thead += '<tr><th>  </th><th>S.No.</th><th>Sub Category</th><th>No. Of Courses</th><th>No. Of Users</th><tr>';
                            if(data.recordsTotal>0){
                            $.each(data.data, function (i, d) {
                                tbody += '<tr><td data-state ="'+stateid+'" data-type="'+type+'" data-year="'+years+'" data_id="'+ d.id +'" onclick="detailsFunction(this);" class="myclickbutton">+</td><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.total_courses + '</td><td>' + d.participants + '</td></tr>';
                                
                            });
                            }else{
                                tbody += '<tr><td colspan="5" style="text-align:center;">No Record Found</td></tr>';
                            }
                        var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer mytab">' + thead + tbody + '</table>';
                        
                            callback($(tab)).show();  
                    },
                    error: function () {
                        $('#output').html('Bummer: there was an error!');
                    }
                });
                
        }


        /*-----------------------------------------Initial Table Ajax------------------------------------------------*/


        var table = $(".courseexample2").DataTable({
            columnDefs: [
                { width: '20%', targets: 0 }
            ],
            fixedColumns: true,
            "processing": true,
            "language": {
          "emptyTable": "No Record Found",
         "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
         
       },
            "serverSide": false,
			lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
            dom: 'lBfrtip',
            buttons: ['excel', 'pdf'],
            "ajax": {
                    "url": url_route,
                    "dataType": "json",
                    "type": "POST",
                    "data":{ track_id:track_id,type:type,years:year,stateid:stateid,_token:"{{csrf_token()}}" },
                    },
            "columns": [
                {
                    "className":      'details-control',
                    "orderable":      false,
                    "data":           null,
                    "defaultContent": '',
                    "width": "10%",
                    "createdCell":  function (td, cellData, rowData, row, col) {
                            $(td).attr('data_id', rowData.id);
                            $(td).attr('data-state', stateid); 
 
                        },
                },
                { "data": "sno" },
                { "data": "category_name" },
                { "data": "total_courses" },
                { "data": "participands" }
            ],

        });


        /* ------------------------------------------------------------child row Open/close function -----------------------------------------*/

        $(".courseexample2").off().on('click', 'td.details-control', function () {
            
            var tr = $(this).closest('tr');
            var row = table.row( tr );
            var val=$(this).attr("data_id");
            var stateid=$(this).attr("data-state");


            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }
            else {
                // Open this row
                format(row.child, val,track_id,type,stateid);
                tr.addClass('shown');
            }
        });
    };

    tableShow(2021,track_id,type,stateid);

    $(".filtercoursedata2").on('click',function(){
      $(".courseexample2").DataTable().clear();
      $(".courseexample2").DataTable().destroy();
      tableShow($('#course_year_12').val(),track_id,type,$('#tcstate_id2').val());
    });

  });
































  //===========================================================================
//  $(".coursecollapseclick").click(function(){
    
//    $('.courseexample').DataTable().destroy();
//    track_id=$(this).attr("data-url2");
//    $(".course_year_1").val('2021');
//    table = $('.courseexample').DataTable( {
//      "scrollX": true,
//    "processing": true,
        
//      dom: 'lBfrtip',
//         buttons: [
//             'excel', 'pdf'
//         ],
//      "ajax":{
//                      "url": url_route,
//                      "dataType": "json",
//                      "type": "POST",
//          "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
//                    },
        
//          "columns": [
//              {
//          "target":     '0',
//          "className":      'details-control' ,
//          "orderable":      false,
//          "data":           null,
//          "createdCell":  function (td, cellData, rowData, row, col) {
//                    $(td).attr('data_id', rowData.id); 
//              },
//                  "defaultContent": ''
//              },
      
//        { "data": "sno" },
//                 { "data": "category_name" },
//                 { "data": "total_courses" },
//                 { "data": "participands" }
//      ],
//      "order": [[1, 'asc']]
    
//    });
    
    
  
//  //===========================================================================
//  // Add event listener for opening and closing details
//     $('.courseexample').on('click', 'td.details-control', function () {
    
//    var tr = $(this).closest('tr');
//         var row = table.row(tr);
//    var val=$(this).attr("data_id");
    
//         if (row.child.isShown()) {
//             // This row is already open - close it
//             row.child.hide();
//             tr.removeClass('shown');
//         } else {
      
//      // Open this row
//              format3(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
//             tr.addClass('shown');
      
//         }
    
//     });
//  //===========================================================================
//  function format3(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
    
//        var APP_URL = {!! json_encode(url('/')) !!};
//        var url_route = APP_URL+"/user/get-dashboard-category-courses";
//        $.ajax({
//          url:url_route,
//          dataType: "json",
//          type: "POST",
//                     data:{ track_id:track_id,startdate:startdate,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
//          complete: function (response) {
//            var data = JSON.parse(response.responseText);
            
//            var thead = '',  tbody = '';
//              //for (var key in data[0]) {
//                thead += '<tr><th></th><th>S.No.</th><th>Sub Category</th><th>No. Of Courses</th><th>No. Of User</th><tr>';
//              //}
//              if(data.recordsTotal>0){
//              $.each(data.data, function (i, d) {
//                tbody += '<tr><td data_id2="'+ d.id +'" onclick="javascript: myFunction(this);" class="myclickbutton">+</td><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.total_courses + '</td><td>' + d.participants + '</td></tr>';
                
//              });
//              }else{
//                tbody += '<tr><td colspan="5" style="text-align:center;">No data available in table</td></tr>';
//              }
//            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer mytab">' + thead + tbody + '</table>';
            
//            callback($(tab)).show();  
//          },
//          error: function () {
//            $('#output').html('Bummer: there was an error!');
//          }
//        });
        
//        }
//   });
// //===========================================================================
//  // Add event listener for opening and closing details
//  function myFunction(element) {
//    var val=element.getAttribute("data_id2");
    
//    $('.lessoncoursetc').DataTable().destroy();
    
//    var APP_URL = {!! json_encode(url('/')) !!};
//    var url_route = APP_URL+"/user/get-dashboard-courses";
//      table = $('.lessoncoursetc').DataTable( {
//      "scrollX": true,
//      "processing": true,

//      dom: 'lBfrtip',
//      buttons: [
//        'excel', 'pdf'
//      ],
//      "ajax":{
//                      "url": url_route,
//                      "dataType": "json",
//                      "type": "POST",
//          "data":{ id:val,_token:"{{csrf_token()}}" }
//                    },
        
//          "columns": [
              
//          { "data": "sno" },
//          { "data": "title" },
//          { "data": "difficulty" },
//          { "data": "participants" },
              
//      ],
      
//    });
//    $(".lessoncoursestc").modal('show');
//     }

</script> 
  
<script>
/* Formatting function for row details - modify as you need */
$(document).ready(function() {
  $(".sdg_dashboard_activeuser").click(function(){
    var CurrentYear = new Date().getFullYear();
    $("#sstate_id").val("");
  $("#sfunctionalrole_id").val("");
  $("#sdivision_id").val("");
  $("#sdesignation_id").val("");
  $("#suser_id").val("");
  // $("#course_year").val("2021");
  $("#scourseyear").val(CurrentYear);



    
    var url_route = "";
        var vals=$(this).text();
    
       
        if(vals==" Total Users"){
    $("#modaluser_2").text('(* List of users on Vidyakosh)');
    $("#stotaluser").css("display", "block");
    $("#sactiveusser").css("display", "none");
    }
    else{
    $("#modaluser_2").text('(* List of users who have completed at least one course through Vidyakosh)');
    $("#stotaluser").css("display", "none");
    $("#sactiveusser").css("display", "block");
    }




    // if(vals=="  Total Users"){
    // $("#smodaluser_2").text('(* List of users on Vidyakosh)');
    // }else{
    // $("#smodaluser_2").text('(* List of users who have completed at least one course through Vidyakosh)');
    // }
     $("#smodaluser").text(vals);
        url_route=$(this).attr("data-url");
    
    
        var functionalid='{{ base64_encode($sfunctionalroleid) }}';
        var divisionid='{{ base64_encode($sdivisionid) }}';
      var stateid='{{ base64_encode($sstateid) }}';
        var designationid='{{ base64_encode($sdesignationid) }}';
        var userid='{{ base64_encode($suserid) }}';
        
    $('.sactiveuser').DataTable().clear().destroy();
    var table = $('.sactiveuser').DataTable( {
    "scrollX": true,
    "processing": true,
    "language": {
          "emptyTable": "No Record Found",
         "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
         
       },
        lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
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
        { "data": "state" },
                { "data": "fullname" },
                { "data": "designation" },
                { "data": "functional_role" },
                { "data": "division" },
                { "data": "total_courses" },
        { "data": "attendend" }
             
        ],
        "order": [[1, 'asc']]
    
    } );
    
    // Add event listener for opening and closing details
    $('.sactiveuser tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
    var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
             format4(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
            tr.addClass('shown');
        }
    
    } );
    $(".sTotaluserModal").modal('show');
    
    } );
  function format4(callback, valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
        
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-user-courses";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ year:startdate,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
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
                tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            var thead = '',  tbody = '';
            
            thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Duration</th><th>State</th><th>Venue</th><tr>';
              
              if(data2.data2.length>0){
              $.each(data2.data2, function (i, d) {
                tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tduration + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="9" style="text-align:center;">No Record Found</td></tr>';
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
    $(".dg_dashboard_topcourse").off().click(function () {
        $(".collapse").collapse('hide');
        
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
            

        // $('.popularexample1').DataTable().destroy();
        // $('.popularexample2').DataTable().destroy();
      $("#TopCourseModal").modal('show');
    });

    $("#topcoursecollapseOne1").on("hide.bs.collapse",function(){
      $('.popularexample1').DataTable().clear();
      $('.popularexample1').DataTable().destroy();
      $('#top_course1').val('').attr('selected');
        
    });
    $("#topcoursecollapseOne2").on("hide.bs.collapse",function(){
      $('.popularexample2').DataTable().clear();
      $('.popularexample2').DataTable().destroy();
      $('#top_course2').val('').attr('selected');

    });

    $("#topcoursecollapseOne1").on("show.bs.collapse",function(){
         
          var track_id=$(this).attr("data-url2");

          
          function format5(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
    
            var APP_URL = {!! json_encode(url('/')) !!};
            var url_route = APP_URL+"/user/get-dashboard-user-courses-list";
            $.ajax({
              url:url_route,
              dataType: "json",
              type: "POST",
                        data:{ id:valued,year:startdate,_token:"{{csrf_token()}}" },
              complete: function (response) {
                var data = JSON.parse(response.responseText);
                
                var thead = '',  tbody = '';
                  //for (var key in data[0]) {
                    thead += '<tr><th>S.No.</th><th>Name</th><th>Emp. Code</th><th style="width:10px">Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
                  //}
                  if(data.recordsTotal>0){
                  $.each(data.data, function (i, d) {
                    tbody += '<tr><td>' + d.sno + '</td><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
                    
                  });
                  }else{
                    tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
                  }
                callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
              },
              error: function () {
                $('#output').html('Bummer: there was an error!');
              }
            });
            }

          var table = $('.popularexample1').DataTable({
            "scrollX": true,
            "processing": true,
            "language": {
                "emptyTable": "No Record Found",
              "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
              
            },
          
            lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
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
                      "target":     '0',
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
              "order": [[1, 'desc']]
        
            });
          // Add event listener for opening and closing details
          $('.popularexample1 tbody').off().on('click', 'td.details-control', function () {
              var tr = $(this).closest('tr');
              var row = table.row(tr);
              var val=$(this).attr("data_id");
          
              if (row.child.isShown()) {
                  // This row is already open - close it
                  row.child.hide();
                  tr.removeClass('shown');
              } else {
            
                  format5(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
                  tr.addClass('shown');
              }
        });
   
    
    } );  
    $("#topcoursecollapseOne2").on("show.bs.collapse",function(){
         
          var track_id=$(this).attr("data-url2");

          function format5(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
    
            var APP_URL = {!! json_encode(url('/')) !!};
            var url_route = APP_URL+"/user/get-dashboard-user-courses-list";
            $.ajax({
              url:url_route,
              dataType: "json",
              type: "POST",
                        data:{ id:valued,year:startdate,_token:"{{csrf_token()}}" },
              complete: function (response) {
                var data = JSON.parse(response.responseText);
                
                var thead = '',  tbody = '';
                  //for (var key in data[0]) {
                    thead += '<tr><th>S.No.</th><th>Name</th><th>Emp. Code</th><th style="width:10px">Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
                  //}
                  if(data.recordsTotal>0){
                  $.each(data.data, function (i, d) {
                    tbody += '<tr><td>' + d.sno + '</td><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
                    
                  });
                  }else{
                    tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
                  }
                callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
              },
              error: function () {
                $('#output').html('Bummer: there was an error!');
              }
            });
            }

          var table = $('.popularexample2').DataTable({
            "scrollX": true,
            "processing": true,
            "language": {
                "emptyTable": "No Record Found",
              "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
              
            },
          
            lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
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
                      "target":     '0',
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
              "order": [[1, 'desc']]
        
            });
          // Add event listener for opening and closing details
          $('.popularexample2 tbody').off().on('click', 'td.details-control', function () {
              var tr = $(this).closest('tr');
              var row = table.row(tr);
              var val=$(this).attr("data_id");
          
              if (row.child.isShown()) {
                  // This row is already open - close it
                  row.child.hide();
                  tr.removeClass('shown');
              } else {
            
                  format5(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
                  tr.addClass('shown');
              }
        });
   
    
    } );  
  
  

</script>


<script>
    $(".dg_dashboard_hq_topcourse").click(function () {
      $(".collapse").collapse('hide');
    
        var val=$(this).text();
        $("#hqcoursetitle1").text(val);
        url_route=$(this).attr("data-url");
    
        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
        var functionalid='{{ base64_encode($functionalroleid) }}';
        var divisionid='{{ base64_encode($divisionid) }}';
        var designationid='{{ base64_encode($designationid) }}';
        var userid='{{ base64_encode($userid) }}';

        $("#hqTopCourseModal").modal('show');


      });
      $("#HQtopcoursecollapseOne1").on("hide.bs.collapse",function(){
        $('.hqpopularexample1').DataTable().destroy();
        $('#hqtop_course1').val('').attr('selected');

    });
    $("#HQtopcoursecollapseOne2").on("hide.bs.collapse",function(){
      $('.hqpopularexample2').DataTable().destroy();
      $('#hqtop_course1').val('').attr('selected');

    });

    $("#HQtopcoursecollapseOne1").on("show.bs.collapse",function(){
          
          var track_id=$(this).attr("data-url2");


        function format5hq(callback, valued,track_id,functionalid,divisionid,designationid,userid) {
          
          var APP_URL = {!! json_encode(url('/')) !!};
          var url_route = APP_URL+"/user/get-dashboard-user-hq-courses-list";
          $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
                      data:{ id:valued,_token:"{{csrf_token()}}" },
            complete: function (response) {
              var data = JSON.parse(response.responseText);
              
              var thead = '',  tbody = '';
                //for (var key in data[0]) {
                  thead += '<tr><th>S.No.</th><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
                //}
                if(data.recordsTotal>0){
                $.each(data.data, function (i, d) {
                  tbody += '<tr><td>' + d.sno + '</td><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
                  
                });
                }else{
                  tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
                }
              callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
            },
            error: function () {
              $('#output').html('Bummer: there was an error!');
            }
          });
        }


      
          var table = $('.hqpopularexample1').DataTable({
            "scrollX": true,
            "processing": true,
                "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
          lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
                  dom: 'lBfrtip',
                  buttons: [
                      'excel', 'pdf'
                  ],
                  "ajax":{
                          "url": url_route,
                          "dataType": "json",
                          "type": "POST",
                          "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                        },
                  "columns": [
                  {
                      "target":     '0',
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
          $('.hqpopularexample1 tbody').off().on('click', 'td.details-control', function () {
              var tr = $(this).closest('tr');
              var row = table.row(tr);
              var val=$(this).attr("data_id");
          
              if (row.child.isShown()) {
                  // This row is already open - close it
                  row.child.hide();
                  tr.removeClass('shown');
              } else {
            
                  format5hq(row.child, val,track_id,functionalid,divisionid,designationid,userid);
                  tr.addClass('shown');
              }
          });
   
    
    });  
    $("#HQtopcoursecollapseOne2").on("show.bs.collapse",function(){
          
          var track_id=$(this).attr("data-url2");


          function format5hq(callback, valued,track_id,functionalid,divisionid,designationid,userid) {
          
          var APP_URL = {!! json_encode(url('/')) !!};
          var url_route = APP_URL+"/user/get-dashboard-user-hq-courses-list";
          $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
                      data:{ id:valued,_token:"{{csrf_token()}}" },
            complete: function (response) {
              var data = JSON.parse(response.responseText);
              
              var thead = '',  tbody = '';
                //for (var key in data[0]) {
                  thead += '<tr><th>S.No.</th><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
                //}
                if(data.recordsTotal>0){
                $.each(data.data, function (i, d) {
                  tbody += '<tr><td>' + d.sno + '</td><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
                  
                });
                }else{
                  tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
                }
              callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
            },
            error: function () {
              $('#output').html('Bummer: there was an error!');
            }
          });
        }


      
          var table = $('.hqpopularexample2').DataTable({
            "scrollX": true,
            "processing": true,
                "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
          lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
                  dom: 'lBfrtip',
                  buttons: [
                      'excel', 'pdf'
                  ],
                  "ajax":{
                          "url": url_route,
                          "dataType": "json",
                          "type": "POST",
                          "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                        },
                  "columns": [
                  {
                      "target":     '0',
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
          $('.hqpopularexample2 tbody').off().on('click', 'td.details-control', function () {
              var tr = $(this).closest('tr');
              var row = table.row(tr);
              var val=$(this).attr("data_id");
          
              if (row.child.isShown()) {
                  // This row is already open - close it
                  row.child.hide();
                  tr.removeClass('shown');
              } else {
            
                  format5hq(row.child, val,track_id,functionalid,divisionid,designationid,userid);
                  tr.addClass('shown');
              }
          });
   
    
    });  

  

</script> 





<script>
    $(".dg_dashboard_state_topcourse").click(function () {
    $(".collapse").collapse('hide');
        var val=$(this).text();
        $("#hqcoursetitle1").text(val);
        url_route=$(this).attr("data-url");
    
        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
        var functionalid='{{ base64_encode($functionalroleid) }}';
        var divisionid='{{ base64_encode($divisionid) }}';
        var designationid='{{ base64_encode($designationid) }}';
        var userid='{{ base64_encode($userid) }}';

        $("#stateTopCourseModal").modal('show');
   

    $('.statepopularexample').DataTable().destroy();
  });

  $("#statetopcoursecollapseOne1").on("hide.bs.collapse",function(){
      $('.statepopularexample1').DataTable().destroy();
      $('#stop_course1').val('').attr('selected');

    });
    $("#statetopcoursecollapseOne2").on("hide.bs.collapse",function(){
      $('.statepopularexample2').DataTable().destroy();
      $('#stop_course1').val('').attr('selected');
    });
  $("#statetopcoursecollapseOne1").on("show.bs.collapse",function(){
          var track_id=$(this).attr("data-url2");


          function format5state(callback, valued,track_id,functionalid,divisionid,designationid,userid) {
    
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/get-dashboard-user-state-courses-list";
    $.ajax({
      url:url_route,
      dataType: "json",
      type: "POST",
                data:{ id:valued,_token:"{{csrf_token()}}" },
      complete: function (response) {
        var data = JSON.parse(response.responseText);
        
         var thead = '',  tbody = '';
          //for (var key in data[0]) {
            thead += '<tr><th>S.No.</th><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
          //}
          if(data.recordsTotal>0){
          $.each(data.data, function (i, d) {
            tbody += '<tr><td>' + d.sno + '</td><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
            
          });
          }else{
            tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
          }
        callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
      },
      error: function () {
        $('#output').html('Bummer: there was an error!');
      }
    });
    }
      
          var table = $('.statepopularexample1').DataTable({
            "scrollX": true,
            "processing": true,
                "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
		lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
            dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
            "columns": [
            {
                "target":     '0',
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
    $('.statepopularexample1 tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
             format5state(row.child, val,track_id,functionalid,divisionid,designationid,userid);
            tr.addClass('shown');
        }
    });
   
    
  }); 
  $("#statetopcoursecollapseOne2").on("show.bs.collapse",function(){
          var track_id=$(this).attr("data-url2");


          function format5state(callback, valued,track_id,functionalid,divisionid,designationid,userid) {
    
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/get-dashboard-user-state-courses-list";
    $.ajax({
      url:url_route,
      dataType: "json",
      type: "POST",
                data:{ id:valued,_token:"{{csrf_token()}}" },
      complete: function (response) {
        var data = JSON.parse(response.responseText);
        
         var thead = '',  tbody = '';
          //for (var key in data[0]) {
            thead += '<tr><th>S.No.</th><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
          //}
          if(data.recordsTotal>0){
          $.each(data.data, function (i, d) {
            tbody += '<tr><td>' + d.sno + '</td><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
            
          });
          }else{
            tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
          }
        callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
      },
      error: function () {
        $('#output').html('Bummer: there was an error!');
      }
    });
    }
      
          var table = $('.statepopularexample2').DataTable({
            "scrollX": true,
            "processing": true,
                "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
		lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
            dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
            "columns": [
            {
                "target":     '0',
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
    $('.statepopularexample2 tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
             format5state(row.child, val,track_id,functionalid,divisionid,designationid,userid);
            tr.addClass('shown');
        }
    });
   
    
  }); 
</script> 

<script>
$(".dg_dashboard_hq_activeuser").click(function(){
  
    var url_route = "";
    var vals=$(this).text();
    if(vals==" Total Users"){
    $("#hqmodaluser_2").text('(* List of users on Vidyakosh)');
    $("#hqtotaluser").css("display", "block");
    $("#hqactiveusser").css("display", "none");
    }else{
    $("#hqmodaluser_2").text('(* List of users who have completed at least one course through Vidyakosh)');
    $("#hqtotaluser").css("display", "none");
    $("#hqactiveusser").css("display", "block");
    }
    $("#hqmodaluser").text(vals);
        url_route=$(this).attr("data-url");
    
        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
        var functionalid='{{ base64_encode($functionalroleid) }}';
        var divisionid='{{ base64_encode($divisionid) }}';
        var designationid='{{ base64_encode($designationid) }}';
        var userid='{{ base64_encode($userid) }}';
        
    $('.hqactiveuser').DataTable().clear().destroy();
      var table = $('.hqactiveuser').DataTable( {
        "scrollX": true,
        "processing": true,
            "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        }, 
		lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
        dom: 'lBfrtip',
          buttons: [
            'excel', 'pdf'
          ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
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
                { "data": "state" },
                { "data": "fullname" },
                { "data": "designation" },
                { "data": "functional_role" },
                { "data": "division" },
                { "data": "total_courses" },
                { "data": "attendend" }
        ],
        "order": [[1, 'asc']] 

        });
    // Add event listener for opening and closing details
    $('.hqactiveuser tbody').off().on('click', 'td.details-control', function () {
      var tr = $(this).closest('tr');
      var row = table.row(tr);
      var val=$(this).attr("data_id");

      if (row.child.isShown()) {
        // This row is already open - close it
        row.child.hide();
        tr.removeClass('shown');
      } else {

        format6hq(row.child, val,functionalid,divisionid,designationid,userid);
        tr.addClass('shown');
      }
    });
    
    $(".hqTotaluserModal").modal('show');
    
    function format6hq(callback, valued,functionalid,divisionid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-user-hq-courses";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,id:valued,year:startdate,_token:"{{csrf_token()}}" },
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
                tbody += '<tr><td colspan="7" style="text-align:center;">No Record Founde</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            var thead = '',  tbody = '';
            thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Duration</th><th>State</th><th>Venue</th><tr>';
              
              if(data2.data2.length>0){
              $.each(data2.data2, function (i, d) {
                tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tduration + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="8" style="text-align:center;">No Record Found</td></tr>';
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

    $(".dg_dashboard_topperformance").click(function () {
        $(".collapse").collapse('hide');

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

        
    
        $("#TopPerformerModal").modal('show');
  });

  $('#performercoursecollapseOne1').on('hide.bs.collapse',function(){
    $('.performerexample1').DataTable().clear();
    $('.performerexample1').DataTable().destroy();
    $('#top_months1').val('').attr('selected');

  });
  $('#performercoursecollapseOne2').on('hide.bs.collapse',function(){
    $('.performerexample2').DataTable().clear();
    $('.performerexample2').DataTable().destroy();
    $('#top_months2').val('').attr('selected');

  });

    $('#performercoursecollapseOne1').on('show.bs.collapse',function(){
      

      function performerformat(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
    
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-performeruser-courses-list";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,id:valued,year:startdate,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            //var data2 = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Category</th><th>Title</th><th>Difficulty Level</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.categories + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="4" style="text-align:center;">No Record Found</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            // var thead = '',  tbody = '';
            
            // thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
              
            //   if(data2.data2.length>0){
            //   $.each(data2.data2, function (i, d) {
            //     tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
            //   });
            //   }else{
            //     tbody += '<tr><td colspan="11" style="text-align:center;">No Record Found</td></tr>';
            //   }
            // var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            
            // callback($(tab+''+tab1)).show();
            callback($(tab)).show();

          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
      }
      
      var track_id=$(this).attr("data-url2");
      var table = $('.performerexample1').DataTable({
          "scrollX": true,
           "processing": true,
            "language": {
              // "processing": '<h3><b>Processing...</b></h3>'
              "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
              
            },
           lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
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
                    "target":     '0',
            "className":      'details-control' ,
            "orderable":      false,
                    "data":           null,
            'createdCell':  function (td, cellData, rowData, row, col) {
                    $(td).attr('data_id', rowData.id); 
                },
                    "defaultContent": ''
                },
          
            { "data": "sno" },
            { "data": "state" },
                    { "data": "fullname" },
                    { "data": "designation" },
                    { "data": "functional_role" },
                    
                    { "data": "total_courses" },
            
                    
            ],
            "order": [[1, 'asc']]
      });
        // Add event listener for opening and closing details
        $('.performerexample1 tbody').off().on('click', 'td.details-control', function () {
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
   
    
    } );   
    $('#performercoursecollapseOne2').on('show.bs.collapse',function(){

      function performerformat(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
    
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-performeruser-courses-list";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,id:valued,year:startdate,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            //var data2 = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Category</th><th>Title</th><th>Difficulty Level</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.categories + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="4" style="text-align:center;">No Record Found</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            // var thead = '',  tbody = '';
            
            // thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
              
            //   if(data2.data2.length>0){
            //   $.each(data2.data2, function (i, d) {
            //     tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
            //   });
            //   }else{
            //     tbody += '<tr><td colspan="11" style="text-align:center;">No Record Found</td></tr>';
            //   }
            // var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            
            // callback($(tab+''+tab1)).show();
            callback($(tab)).show();

          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
      }
      
      var track_id=$(this).attr("data-url2");
      var table = $('.performerexample2').DataTable({
          "scrollX": true,
           "processing": true,
            "language": {
              // "processing": '<h3><b>Processing...</b></h3>'
              "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
              
            },
           lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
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
                    "target":     '0',
            "className":      'details-control' ,
            "orderable":      false,
                    "data":           null,
            'createdCell':  function (td, cellData, rowData, row, col) {
                    $(td).attr('data_id', rowData.id); 
                },
                    "defaultContent": ''
                },
          
            { "data": "sno" },
            { "data": "state" },
                    { "data": "fullname" },
                    { "data": "designation" },
                    { "data": "functional_role" },
                    
                    { "data": "total_courses" },
            
                    
            ],
            "order": [[1, 'asc']]
      });
        // Add event listener for opening and closing details
        $('.performerexample2 tbody').off().on('click', 'td.details-control', function () {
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

</script>

<script>
    $(".dg_dashboard_hq_topperformance").click(function () {
      $(".collapse").collapse('hide');
   
        var val=$(this).text();
        $("#hqperformertitle1").text(val);
        url_route=$(this).attr("data-url");
    
        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
        var functionalid='{{ base64_encode($functionalroleid) }}';
        var divisionid='{{ base64_encode($divisionid) }}';
        var designationid='{{ base64_encode($designationid) }}';
        var userid='{{ base64_encode($userid) }}';

        $("#hqTopPerformerModal").modal('show');
      });
    
  $('#hqperformercoursecollapseOne1').on('hide.bs.collapse',function(){
    $('.hqperformerexample1').DataTable().clear();
    $('.hqperformerexample1').DataTable().destroy();
    $('#hqtop_months1').val('').attr('selected');


  });
  $('#hqperformercoursecollapseOne2').on('hide.bs.collapse',function(){
    $('.hqperformerexample2').DataTable().clear();
    $('.hqperformerexample2').DataTable().destroy();
    $('#hqtop_months2').val('').attr('selected');


  });


  $('#hqperformercoursecollapseOne1').on('show.bs.collapse',function(){

      function performerformat(callback, valued,track_id,functionalid,divisionid,designationid,userid,startdate) {
    
          var APP_URL = {!! json_encode(url('/')) !!};
          var url_route = APP_URL+"/user/get-dashboard-performeruser-courses-list";
          $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
                      data:{track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid, year:startdate,id:valued,_token:"{{csrf_token()}}" },
            complete: function (response) {
              var data = JSON.parse(response.responseText);
              //var data2 = JSON.parse(response.responseText);
              var thead = '',  tbody = '';
                //for (var key in data[0]) {
                  thead += '<tr><th>S.No.</th><th>Category</th><th>Title</th><th>Difficulty Level</th><tr>';
                //}
                if(data.recordsTotal>0){
                $.each(data.data, function (i, d) {
                  tbody += '<tr><td>' + d.sno + '</td><td>' + d.categories + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                  
                });
                }else{
                  tbody += '<tr><td colspan="4" style="text-align:center;">No Record Found</td></tr>';
                }
              var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
              // var thead = '',  tbody = '';
              
              // thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
                
              //   if(data2.data2.length>0){
              //   $.each(data2.data2, function (i, d) {
              //     tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                  
              //   });
              //   }else{
              //     tbody += '<tr><td colspan="11" style="text-align:center;">No Record Found</td></tr>';
              //   }
              // var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
              
              // callback($(tab+''+tab1)).show();
              callback($(tab)).show();

            },
            error: function () {
              $('#output').html('Bummer: there was an error!');
            }
          });
    }


          var track_id=$(this).attr("data-url2");
      
          var table = $('.hqperformerexample1').DataTable({
                "scrollX": true,
                "processing": true,
                    "language": {
              // "processing": '<h3><b>Processing...</b></h3>'
              "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
              
            }, 
                  lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
                dom: 'lBfrtip',
                  buttons: [
                      'excel', 'pdf'
                  ],
                "ajax":{
                        "url": url_route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                      },
                "columns": [
                {
                    "target":     '0',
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
                   // { "data": "attendend" },
                    { "data": "office_name"}
            ],
            "order": [[1, 'asc']]
        });
    // Add event listener for opening and closing details
    $('.hqperformerexample1 tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
             performerformat(row.child, val,track_id,functionalid,divisionid,designationid,userid,startdate);
            tr.addClass('shown');
        }
      });
  });  
  $('#hqperformercoursecollapseOne2').on('show.bs.collapse',function(){

      function performerformat(callback, valued,track_id,functionalid,divisionid,designationid,userid,startdate) {
    
          var APP_URL = {!! json_encode(url('/')) !!};
          var url_route = APP_URL+"/user/get-dashboard-performeruser-courses-list";
          $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
                      data:{track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid, year:startdate,id:valued,_token:"{{csrf_token()}}" },
            complete: function (response) {
              var data = JSON.parse(response.responseText);
              //var data2 = JSON.parse(response.responseText);
              var thead = '',  tbody = '';
                //for (var key in data[0]) {
                  thead += '<tr><th>S.No.</th><th>Category</th><th>Title</th><th>Difficulty Level</th><tr>';
                //}
                if(data.recordsTotal>0){
                $.each(data.data, function (i, d) {
                  tbody += '<tr><td>' + d.sno + '</td><td>' + d.categories + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                  
                });
                }else{
                  tbody += '<tr><td colspan="4" style="text-align:center;">No Record Found</td></tr>';
                }
              var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
              // var thead = '',  tbody = '';
              
              // thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
                
              //   if(data2.data2.length>0){
              //   $.each(data2.data2, function (i, d) {
              //     tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                  
              //   });
              //   }else{
              //     tbody += '<tr><td colspan="11" style="text-align:center;">No Record Found</td></tr>';
              //   }
              // var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
              
              // callback($(tab+''+tab1)).show();
              callback($(tab)).show();

            },
            error: function () {
              $('#output').html('Bummer: there was an error!');
            }
          });
    }


          var track_id=$(this).attr("data-url2");
      
          var table = $('.hqperformerexample2').DataTable({
                "scrollX": true,
                "processing": true,
                    "language": {
              // "processing": '<h3><b>Processing...</b></h3>'
              "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
              
            }, 
                  lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
                dom: 'lBfrtip',
                  buttons: [
                      'excel', 'pdf'
                  ],
                "ajax":{
                        "url": url_route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                      },
                "columns": [
                {
                    "target":     '0',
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
                   // { "data": "attendend" },
                    { "data": "office_name"}
            ],
            "order": [[1, 'asc']]
        });
    // Add event listener for opening and closing details
    $('.hqperformerexample2 tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
             performerformat(row.child, val,track_id,functionalid,divisionid,designationid,userid,startdate);
            tr.addClass('shown');
        }
      });
  });  

</script> 
  

<script>
   
   $(".sdg_dashboard_topperformance").click(function () {
        $(".collapse").collapse('hide');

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


        $("#sTopPerformerModal").modal('show');
  });

  $('#sperformercoursecollapseOne1').on('hide.bs.collapse',function(){
    $('.sperformerexample1').DataTable().clear();
    $('.sperformerexample1').DataTable().destroy();
    $('#stop_months1').val('').attr('selected');


  });
  $('#sperformercoursecollapseOne2').on('hide.bs.collapse',function(){
    $('.sperformerexample2').DataTable().clear();
    $('.sperformerexample2').DataTable().destroy();
    $('#stop_months2').val('').attr('selected');


  });

    $('#sperformercoursecollapseOne1').on('show.bs.collapse',function(){

      function performerformat(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
    
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-performeruser-courses-list";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,id:valued,year:startdate,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            //var data2 = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Category</th><th>Title</th><th>Difficulty Level</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.categories + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="4" style="text-align:center;">No Record Found</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            // var thead = '',  tbody = '';
            
            // thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
              
            //   if(data2.data2.length>0){
            //   $.each(data2.data2, function (i, d) {
            //     tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
            //   });
            //   }else{
            //     tbody += '<tr><td colspan="11" style="text-align:center;">No Record Found</td></tr>';
            //   }
            // var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            
            // callback($(tab+''+tab1)).show();
            callback($(tab)).show();

          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
      }
      
      var track_id=$(this).attr("data-url2");
      var table = $('.sperformerexample1').DataTable({
          "scrollX": true,
           "processing": true,
            "language": {
              // "processing": '<h3><b>Processing...</b></h3>'
              "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
              
            },
           lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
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
                    "target":     '0',
            "className":      'details-control' ,
            "orderable":      false,
                    "data":           null,
            'createdCell':  function (td, cellData, rowData, row, col) {
                    $(td).attr('data_id', rowData.id); 
                },
                    "defaultContent": ''
                },
          
            { "data": "sno" },
            { "data": "state" },
                    { "data": "fullname" },
                    { "data": "designation" },
                    { "data": "functional_role" },
                    
                    { "data": "total_courses" },
            
                    
            ],
            "order": [[1, 'asc']]
      });
        // Add event listener for opening and closing details
        $('.sperformerexample1 tbody').off().on('click', 'td.details-control', function () {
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
   
    
    } );   
    $('#sperformercoursecollapseOne2').on('show.bs.collapse',function(){

      function performerformat(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
    
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-performeruser-courses-list";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,id:valued,year:startdate,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            //var data2 = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Category</th><th>Title</th><th>Difficulty Level</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.categories + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="4" style="text-align:center;">No Record Found</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            // var thead = '',  tbody = '';
            
            // thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
              
            //   if(data2.data2.length>0){
            //   $.each(data2.data2, function (i, d) {
            //     tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
            //   });
            //   }else{
            //     tbody += '<tr><td colspan="11" style="text-align:center;">No Record Found</td></tr>';
            //   }
            // var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            
            // callback($(tab+''+tab1)).show();
            callback($(tab)).show();

          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
      }
      
      var track_id=$(this).attr("data-url2");
      var table = $('.sperformerexample2').DataTable({
          "scrollX": true,
           "processing": true,
            "language": {
              // "processing": '<h3><b>Processing...</b></h3>'
              "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
              
            },
           lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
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
                    "target":     '0',
            "className":      'details-control' ,
            "orderable":      false,
                    "data":           null,
            'createdCell':  function (td, cellData, rowData, row, col) {
                    $(td).attr('data_id', rowData.id); 
                },
                    "defaultContent": ''
                },
          
            { "data": "sno" },
            { "data": "state" },
                    { "data": "fullname" },
                    { "data": "designation" },
                    { "data": "functional_role" },
                    
                    { "data": "total_courses" },
            
                    
            ],
            "order": [[1, 'asc']]
      });
        // Add event listener for opening and closing details
        $('.sperformerexample2 tbody').off().on('click', 'td.details-control', function () {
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
   
    
    } );  

</script> 

<!-- Pan india total and active user  -->
<script>
$(".dg_dashboard_activeuser").click(function(){
  var CurrentYear = new Date().getFullYear()
  $("#state_id").val("");
  $("#functionalrole_id").val("");
  $("#division_id").val("");
  $("#designation_id").val("");
  $("#user_id").val("");
  // $("#course_year").val("2021");
  $("#course_year").val(CurrentYear);

    var url_route = "";
    var vals=$(this).text();
   
   
    if(vals==" Total Users"){
    $("#modaluser_2").text('(* List of users on Vidyakosh)');
    $("#totaluser").css("display", "block");
    $("#activeusser").css("display", "none");
    }
    else{
    $("#modaluser_2").text('(* List of users who have completed at least one course through Vidyakosh)');
    $("#totaluser").css("display", "none");
    $("#activeusser").css("display", "block");
    }
    $("#modaluser").text(vals);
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
    "language": {
          "emptyTable": "No Record Found",
         "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
         
       },
    "lengthMenu": [[10, 50, 100,-1], [10, 50, 100,  "All"]],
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
            { "data": "state" },
            { "data": "fullname" },
            { "data": "designation" },
            { "data": "functional_role" },
            { "data": "division" },
           { "data": "total_courses" },
           { "data": "attendend" }
           
        ],
        "order": [[1, 'asc']] 
       
        });
      
    // Add event listener for opening and closing details
    $('.activeuser tbody').off().on('click', 'td.details-control', function () {
      var tr = $(this).closest('tr');
      var row = table.row(tr);
      var val=$(this).attr("data_id");

      if (row.child.isShown()) {
        // This row is already open - close it
        row.child.hide();
        tr.removeClass('shown');
      } else {

         format6(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
        tr.addClass('shown');
      }
    });
    
        $(".TotaluserModal").modal('show');
    
    // function format6(callback, valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
      
    //     var APP_URL = {!! json_encode(url('/')) !!};
    //     var url_route = APP_URL+"/user/get-dashboard-user-courses";
    //     $.ajax({
    //       url:url_route,
    //       dataType: "json",
    //       type: "POST",
    //                 data:{ year:startdate,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
    //       complete: function (response) {
    //         var data = JSON.parse(response.responseText);
    //         var data2 = JSON.parse(response.responseText);
    //          var thead = '',  tbody = '';
    //           //for (var key in data[0]) {
    //             thead += '<tr><th>S.No.</th><th>Course Name</th><th>Difficulty Level</th><th>Track Title</th><th>In Progress</th><th>Completed</th><th>Not Yet Started</th><tr>';
    //           //}
    //           if(data.recordsTotal>0){
    //           $.each(data.data, function (i, d) {
    //             tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td><td>' + d.name + '</td><td>' + d.process + '</td><td>' + d.completed + '</td><td>' + d.notstart + '</td></tr>';
                
    //           });
    //           }else{
    //             tbody += '<tr><td colspan="7" style="text-align:center;">No data available in table</td></tr>';
    //           }
    //         var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
    //         var thead = '',  tbody = '';
    //         thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Year</th><th>Duration</th><th>State</th><th>Venue</th><tr>';
              
    //           if(data2.data2.length>0){
    //           $.each(data2.data2, function (i, d) {
    //             tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
    //           });
    //           }else{
    //             tbody += '<tr><td colspan="11" style="text-align:center;">No trainig attended</td></tr>';
    //           }
    //         var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
    //         callback($(tab+''+tab1)).show();  
    //       },
    //       error: function () {
    //         $('#output').html('Bummer: there was an error!');
    //       }
    //     });
    //     }

    function format6(callback, valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
      
      var APP_URL = {!! json_encode(url('/')) !!};
      var url_route = APP_URL+"/user/get-dashboard-user-courses";
      $.ajax({
        url:url_route,
        dataType: "json",
        type: "POST",
                  data:{ year:startdate,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
        complete: function (response) {
          var data = JSON.parse(response.responseText);
          var data2 = JSON.parse(response.responseText);
           var thead = '',  tbody = '';
            //for (var key in data[0]) {
              thead += '<tr><th>Courses Registered</th><th>Courses in Progress</th><th>Courses Completed</th><th>Trainings Attended</th><tr>';
              if(data.recordsTotal>0){
                $.each(data.data, function (i, d) {
                  tbody = '';
                  tbody += '<tr><td>' + d.registered_courses + '</td><td>' + d.progress_courses + '</td><td>' + d.completed_courses + '</td><td>' + d.completed_trainings + '</td>';
              
                });
              }else{
                  tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
              }
              var tab3='<table class="table table-hover nowrap table-bordered table-striped no-footer userSummary">' + thead + tbody + '</table>';
              var thead = '',  tbody = '';
              thead += '<tr><th>S.No.</th><th>Course Name</th><th>Difficulty Level</th><th>Track Title</th><th>In Progress</th><th>Completed</th><th>Not Yet Started</th><tr>';
            //}
            if(data.recordsTotal>0){
            $.each(data.data, function (i, d) {
              tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td><td>' + d.name + '</td><td>' + d.process + '</td><td>' + d.completed + '</td><td>' + d.notstart + '</td></tr>';
              
            });
            }else{
              tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
            }
          var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
          var thead = '',  tbody = '';
          thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Duration</th><th>State</th><th>Venue</th><tr>';
            
            if(data2.data2.length>0){
            $.each(data2.data2, function (i, d) {
              tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tduration + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
              
            });
            }else{
              tbody += '<tr><td colspan="8" style="text-align:center;">No Record Found</td></tr>';
            }
          var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
          callback($(tab3+''+tab+''+tab1)).show();  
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
        $('#ftrbtstate1').click(function(){
          $(this).toggleClass('active');
          $('#ftrdiv2state1').slideToggle('slow');
        });  
      }); 
   </script>
   <script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtntr1').click(function(){
          $(this).toggleClass('active');
          $('#ftrdivtr1').slideToggle('slow');
        });  
      }); 
   </script>
   <script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtntr11').click(function(){
          $(this).toggleClass('active');
          $('#ftrdivtr11').slideToggle('slow');
        });  
      }); 
   </script>
   <script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtntr12').click(function(){
          $(this).toggleClass('active');
          $('#ftrdivtr12').slideToggle('slow');
        });  
      }); 
   </script>
   <script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtn11').click(function(){
          $(this).toggleClass('active');
          $('#ftrdiv11').slideToggle('slow');
        });  
      }); 
   </script>
   <script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtn12').click(function(){
          $(this).toggleClass('active');
          $('#ftrdiv12').slideToggle('slow');
        });  
      }); 
   </script>
           <script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtnnicheareatcutrng').click(function(){
          $(this).toggleClass('active');
          $('#ftrdivnicheareatcutrng').slideToggle('slow');
        });  
      }); 
   </script>
   <script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtntotuser').click(function(){
          $(this).toggleClass('active');
          $('#ftrdivtotuser').slideToggle('slow');
        });  
      }); 
   </script>
  
<script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtnnicheareastate').click(function(){
          $(this).toggleClass('active');
          $('#ftrdiv2state').slideToggle('slow');
        });  
      }); 
   </script>
   
   <script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtnnichearea').click(function(){
          $(this).toggleClass('active');
          $('#ftrdivnichearea').slideToggle('slow');
        });  
      }); 
   </script>
    <script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtnnicheareahq').click(function(){
          $(this).toggleClass('active');
          $('#ftrdivnicheareahq').slideToggle('slow');
        });  
      }); 
   </script>
    <script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtnnicheareahqcourse').click(function(){
          $(this).toggleClass('active');
          $('#ftrdivnicheareahqcourse').slideToggle('slow');
        });  
      }); 
   </script>
   <script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtnnicheareatrngpan').click(function(){
          $(this).toggleClass('active');
          $('#ftrdivnichetrngpan').slideToggle('slow');
        });  
      }); 
   </script>
    <script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtnnicheareatc').click(function(){
          $(this).toggleClass('active');
          $('#ftrdivnicheareatc').slideToggle('slow');
        });  
      }); 
   </script>
   <script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtnnicheareatcstate').click(function(){
          $(this).toggleClass('active');
          $('#ftrdivnicheareatcstate').slideToggle('slow');
        });  
      }); 
   </script>
   <script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtnnicheareatcu').click(function(){
          $(this).toggleClass('active');
          $('#ftrdivnicheareatcu').slideToggle('slow');
        });  
      }); 
   </script>
    <script type="text/javascript">
      $(document).ready(function(){
        $('#ftrbtnnicheareatcustate').click(function(){
          $(this).toggleClass('active');
          $('#ftrdivnicheareatcustate').slideToggle('slow');
        });  
      }); 
   </script>
   <script type="text/javascript">
      $(document).ready(function(){
        $('#hqftrbtntotuser').click(function(){
          $(this).toggleClass('active');
          $('#hqftrdivtotuser').slideToggle('slow');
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
          autoPlay : false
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
          autoPlay : false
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
            ['CRT Trainings','#c01a24', {{$niclivetraininghq}}, false],
            ['Webinars', '#4bb949',0, false],
            ['Seminars', '#514494',{{$nicliveexecutivehq}}, false],
            ['Executive Briefings', '#01aaad',{{$nicliveseminarhq}}, false]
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
            @if($crttrainingcount>0)
            ['Total', '#ff80ff',{{$crttrainingcount}}, false],
            @endif
            @if($niccompletedtraining>0)
            ['Completed','#800080',{{$niccompletedtraining}}, false],
            @endif
            @if($nicupcomingtraining>0)
            ['Upcoming', '#ffb20f',{{$nicupcomingtraining}}, false],
            @endif
            @if($niconlinetraining>0)
            ['Online', '#ccff33',{{$niconlinetraining}}, false],
            @endif
            @if($nicclassroomtraining>0)
            ['Classroom', '#804000',{{$nicclassroomtraining}}, false]
            @endif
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
            ['Total', '#ff80ff',{{$nictrainingbystate}}, false],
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
            ['Total', '#ff80ff',{{$crttrainingcounthq}}, false],
            ['Completed','#800080',{{$niccompletedtraininghq}}, false],
            ['Upcoming', '#ffb20f',{{$nicupcomingtraininghq}}, false],
            ['Online', '#ccff33',{{$niconlinetraininghq}}, false],
            ['Classroom', '#804000',{{$nicclassroomtraininghq}}, false]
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
            ['Top Performers', '#3a7fd5',{{$nictopperformer}}, false]
            //['Course Accessed', '#ff9933',{{$coursesaccessedby}}, false],
         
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
            ['Total Courses','#4dc4ff',{{$coursescountstate}}, false],
            ['Total Users','#8bc94d',{{$nicetotaluserstate}}, false],
            ['Active Users','#ffe548',{{$niceactiveuserstate}}, false],
            ['Most Popular', '#a16122',{{$nictopcoursecompleted}}, false],
            ['Top Performers', '#3a7fd5',{{$nictopperformerstate}}, false]
        
           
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
            ['Total Courses','#4dc4ff',{{$coursescounthq}}, false],
            ['Total Users','#8bc94d',{{$nicetotaluserhq}}, false],
            ['Active Users','#ffe548',{{$niceactiveuserhq}}, false],
            ['Most Popular', '#a16122',{{$nictopcoursecompletedhq}}, false],
            ['Top Performers', '#3a7fd5',{{$nictopperformerhq}}, false]
           
           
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
            ['Total Area','#a16122',{{$totalnicheareahq}}, false],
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
            ['Total Area','#a16122',{{$totalnicheareahq}}, false],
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
            ['Total Area','#a16122',{{$totalnicheareahq}}, false],
            ['Total Courses','#000066',{{$totalnicheareacoursescounthq}}, false],
            ['Total Trained Users', '#800080',{{$totalnicheareausercountlisthq}}, false]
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
            ['Domains','#669900',0, false],
            ['No. of Quiz','#ff99ff',0, false],
            ['No. of Participants', '#E0745D',0, false],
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
            ['Domains','#669900',0, false],
            ['No. of Quiz','#ff99ff',0, false],
            ['No. of Participants', '#E0745D',0, false],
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
            ['Domains','#669900',0, false],
            ['No. of Quiz','#ff99ff',0, false],
            ['No. of Participants', '#E0745D',0, false],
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
            ['Total', '#ff1a1a',{{$nicexecutivebystate}}, false],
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
            ['Total', '#ff1a1a',{{$nictotalexecutivehq}}, false],
            ['Completed','#97460b',{{$niccompletedexecutivehq}}, false],
            ['Upcoming', '#8e9521',{{$niccompletedexecutivehq}}, false],
            ['Online', '#800000',{{$nicupcomingexecutivehq}}, false],
            ['Classroom', '#862d2d',{{$nicclassroomexecutivehq}}, false]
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
            ['Total', '#990033',{{$nictotalseminar}}, false],
            ['Organised','#385dc0',{{$niccompletedseminar}}, false],
            ['Upcoming', '#800080',{{$nicupcomingseminar}}, false],
            ['Online', '#C8FF33',{{$niconlineseminar}}, false],
            ['Classroom', '#993366',{{$nicclassroomseminar}}, false]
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
            ['Total', '#990033',{{$nicseminarbystate}}, false],
            ['Organised','#385dc0',{{$niccompletedseminarbystate}}, false],
            ['Upcoming', '#800080',{{$nicupcomingseminarbystate}}, false],
            ['Online', '#C8FF33',{{$niconlineseminartrainingbystate}}, false],
            ['Classroom', '#993366',{{$nicclassroomseminartrainingbystate}}, false]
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
            ['Total', '#990033',{{$nictotalseminarhq}}, false],
            ['Organised','#385dc0',{{$niccompletedseminarhq}}, false],
            ['Upcoming', '#800080',{{$nicupcomingseminarhq}}, false],
            ['Online', '#C8FF33',{{$niconlineseminarhq}}, false],
            ['Classroom', '#993366',{{$nicupcomingseminarhq}}, false]
        ],
        showInLegend: true
    }]
});
</script>



<!-- 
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
        designationID="0";
        functionalroleID="0";
        divisionID="0";
      }else{
        stateID=stateID;
        designationID="0";
        functionalroleID="0";
        divisionID="0";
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
</script> -->


<!-start webinars -->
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

    $(".panwebinarstotal").click(function(){
      var id=$(this).attr('id');
      $("#webinar").text(id);
        url_route=$(this).attr("data-url");
    

        $('.pantottable').DataTable().clear().destroy();
      var table = $('.pantottable').DataTable( {
        "scrollX": true,
        "processing": true,
            "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
        lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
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
            
      
                 { "data": "sno" },
                 { "data": "present_date"},
                 { "data": "Subject" },
                { "data": "present_by" },
                { "data": "emp_code" },
                { "data": "desg_desc" },
                { "data": "email_id" } 
               
              
               
        ],
        "order": [[0, 'asc']] 

        });
    //===========================================================================
    // Add event listener for opening and closing details
    $('.pantottable tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
          formatpantotwebinars(row.child, val,startdate,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
    $(".pantotalwebinars").modal('show');
  //===========================================================================
  function formatpantotwebinars(callback, valued,startdate,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-user-courses";
        $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
            data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,startdate:startdate,_token:"{{csrf_token()}}" },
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
                tbody += '<tr><td colspan="3" style="text-align:center;">No Record Found</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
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

    $(".toppresenter").click(function(){
      var id=$(this).attr('id');
      $("#webinar").text(id);
        url_route=$(this).attr("data-url");
    

        $('.toppresenterwebinartab').DataTable().clear().destroy();
      var table = $('.toppresenterwebinartab').DataTable( {
        "scrollX": true,
        "processing": true,
            "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
        lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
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
            
      
                 { "data": "sno" },
               
                { "data": "present_by" },
                { "data": "emp_code" },
                { "data": "desg_desc" },
                { "data": "email_id" },
                { "data": "total" } 
              
               
        ],
        "order": [[0, 'asc']] 

        });
    //===========================================================================
    // Add event listener for opening and closing details
    $('.toppresenterwebinartab tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
          formatpantotwebinars(row.child, val,startdate,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
    $(".toppresenterwebinar").modal('show');
  //===========================================================================
  function formatpantotwebinars(callback, valued,startdate,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-user-courses";
        $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
            data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,startdate:startdate,_token:"{{csrf_token()}}" },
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
                tbody += '<tr><td colspan="3" style="text-align:center;">No Record Found</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table1">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }
});
//===========================================================================

</script>


<!--end webinars -->


<!-- start Pan india  total and active user filter -->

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
                    url: 'designation-ajax_dd/'+designationID+"/"+functionalroleID+"/"+stateID+"/"+divisionID,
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
        designationID="0";
        functionalroleID="0";
        divisionID="0";
      }else{
        stateID=stateID;
        designationID="0";
        functionalroleID="0";
        divisionID="0";
      }
      
            if(stateID) {
                $.ajax({
                    url: 'state-ajax_dd/'+stateID+"/"+functionalroleID+"/"+divisionID+"/"+designationID,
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
                    url: 'functionalrole-ajax_dd/'+functionalroleID+"/"+divisionID+"/"+stateID+"/"+designationID,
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
                    url: 'division-ajax_dd/'+divisionID+"/"+functionalroleID+"/"+stateID+"/"+designationID,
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













<!-- niche filter start
----------- -->


<script type="text/javascript">
$(document).ready(function() {
var divisionID = "";
var functionalroleID="";
var stateID="";
var designationID="";
      
   $('.designation_ids_niche').on('change', function() {
        designationID = $(this).val();
      divisionID = $(".division_id_niche").val();
        functionalroleID = $(".functionalrole_id_niche").val();
      stateID = $(".state_id_niche").val();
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
                    url: 'designation-ajax_dd/'+designationID+"/"+functionalroleID+"/"+stateID+"/"+divisionID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_niche"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                            $('select[name="user_id_niche"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                        });
                        });

                    }
                });
            }else{
                $('select[name="user_id_niche"]').empty();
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
  
   $('.state_id_niche').on('change', function() {
     
        stateID = $(this).val();
      divisionID = $(".division_id_niche").val();
        functionalroleID = $(".functionalrole_id_niche").val();
      designationID = $(".designation_ids_niche").val();
        
      if(stateID==""){
        stateID="0";
        designationID="0";
        functionalroleID="0";
        divisionID="0";
      }else{
        stateID=stateID;
        designationID="0";
        functionalroleID="0";
        divisionID="0";
      }
      
            if(stateID) {
                $.ajax({
                    url: 'state-ajax_dd/'+stateID+"/"+functionalroleID+"/"+divisionID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
            $('select[name="user_id_niche"]').empty();
            $('select[name="functionalrole_id_niche"]').empty();
            $('select[name="division_id_niche"]').empty();
            $('select[name="designation_id_niche"]').empty();
            $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche"]');
            $("<option value=''>Select Functional Role</option>").appendTo('select[name="functionalrole_id_niche"]');
            $("<option value=''>Select Division</option>").appendTo('select[name="division_id_niche"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                if(stdkey=="user"){
                  $('select[name="user_id_niche"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                }if(stdkey=="nicfunctionalrole"){
                  $('select[name="functionalrole_id_niche"]').append('<option value="'+ val.id +'">'+ val.role_name +'</option>');
                }if(stdkey=="nicdivision"){
                  $('select[name="division_id_niche"]').append('<option value="'+ val.id +'">'+ val.department_name +'</option>');
                }if(stdkey=="nicdesignation"){
                  $('select[name="designation_id_niche"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
                }
                              
                          });
                        });

                    }
                });
            }else{
                $('select[name="user_id_niche"]').empty();
        $('select[name="functionalrole_id_niche"]').empty();
        $('select[name="division_id_niche"]').empty();
        $('select[name="designation_id_niche"]').empty();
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
  
   $('.functionalrole_id_niche').on('change', function() {
     
       
        divisionID = $(".division_id_niche").val();
      functionalroleID = $(this).val();
      
        stateID = $(".state_id_niche").val();
    
     
      designationID = $(".designation_ids_niche").val();
     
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
                    url: 'functionalrole-ajax_dd/'+functionalroleID+"/"+divisionID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_niche"]').empty();
            $('select[name="division_id_niche"]').empty();
            $('select[name="designation_id_niche"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche"]');
            $("<option value=''>Select Division</option>").appendTo('select[name="division_id_niche"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche"]');
            $.each(data, function(stdkey1, stdValue1) {
              $.each(stdValue1, function(key, val1) {
                
                if(stdkey1=="nicdivision"){
                  $('select[name="division_id_niche"]').append('<option value="'+ val1.divid +'">'+ val1.department_name +'</option>');
                }if(stdkey1=="nicdesignation"){
                  $('select[name="designation_id_niche"]').append('<option value="'+ val1.did +'">'+ val1.designation +'</option>');
                }if(stdkey1=="users"){
                  
                  $('select[name="user_id_niche"]').append('<option value="'+ val1.id +'">'+ val1.first_name +'</option>');
                }
                              
                          });
                        

            });
          } 
              }); 
            }else{
                $('select[name="user_id_niche"]').empty();
        $('select[name="division_id_niche"]').empty();
        $('select[name="designation_id_niche"]').empty();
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
  
   $('.division_id_niche').on('change', function() {
        divisionID = $(this).val();
        
        functionalroleID = $(".functionalrole_id_niche").val();
      stateID = $(".state_id_niche").val();
      designationID = $(".designation_ids_niche").val();
     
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
                    url: 'division-ajax_dd/'+divisionID+"/"+functionalroleID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_niche"]').empty();
            $('select[name="designation_id_niche"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                if(stdkey=="user"){
                  $('select[name="user_id_niche"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                }if(stdkey=="nicdesignation"){
                  $('select[name="designation_id_niche"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
                }
              });
                        });

                    }
                });
            }else{
                $('select[name="user_id_niche"]').empty();
        $('select[name="designation_id_niche"]').empty();
            }
        });
});
</script>
<!-- niche filter end
----------- -->

<!-- niche filter total courses start
----------- -->


<script type="text/javascript">
$(document).ready(function() {
var divisionID = "";
var functionalroleID="";
var stateID="";
var designationID="";
      
   $('.designation_ids_niche_tc').on('change', function() {
        designationID = $(this).val();
      divisionID = $(".division_id_niche_tc").val();
        functionalroleID = $(".functionalrole_id_niche_tc").val();
      stateID = $(".state_id_niche_tc").val();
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
                    url: 'designation-ajax_dd/'+designationID+"/"+functionalroleID+"/"+stateID+"/"+divisionID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_niche_tc"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tc"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                            $('select[name="user_id_niche_tc"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                        });
                        });

                    }
                });
            }else{
                $('select[name="user_id_niche_tc"]').empty();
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
  
   $('.state_id_niche_tc').on('change', function() {
     
        stateID = $(this).val();
      divisionID = $(".division_id_niche_tc").val();
        functionalroleID = $(".functionalrole_id_niche_tc").val();
      designationID = $(".designation_ids_niche_tc").val();
        
      if(stateID==""){
        stateID="0";
        designationID="0";
        functionalroleID="0";
        divisionID="0";
      }else{
        stateID=stateID;
        designationID="0";
        functionalroleID="0";
        divisionID="0";
      }
      
            if(stateID) {
                $.ajax({
                    url: 'state-ajax_dd/'+stateID+"/"+functionalroleID+"/"+divisionID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
            $('select[name="user_id_niche_tc"]').empty();
            $('select[name="functionalrole_id_niche_tc"]').empty();
            $('select[name="division_id_niche_tc"]').empty();
            $('select[name="designation_id_niche_tc"]').empty();
            $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tc"]');
            $("<option value=''>Select Functional Role</option>").appendTo('select[name="functionalrole_id_niche_tc"]');
            $("<option value=''>Select Division</option>").appendTo('select[name="division_id_niche_tc"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche_tc"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                if(stdkey=="user"){
                  $('select[name="user_id_niche_tc"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                }if(stdkey=="nicfunctionalrole"){
                  $('select[name="functionalrole_id_niche_tc"]').append('<option value="'+ val.id +'">'+ val.role_name +'</option>');
                }if(stdkey=="nicdivision"){
                  $('select[name="division_id_niche_tc"]').append('<option value="'+ val.id +'">'+ val.department_name +'</option>');
                }if(stdkey=="nicdesignation"){
                  $('select[name="designation_id_niche_tc"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
                }
                              
                          });
                        });

                    }
                });
            }else{
                $('select[name="user_id_niche_tc"]').empty();
        $('select[name="functionalrole_id_niche_tc"]').empty();
        $('select[name="division_id_niche_tc"]').empty();
        $('select[name="designation_id_niche_tc"]').empty();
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
  
   $('.functionalrole_id_niche_tc').on('change', function() {
     
       
        divisionID = $(".division_id_niche_tc").val();
      functionalroleID = $(this).val();
      
        stateID = $(".state_id_niche_tc").val();
    
     
      designationID = $(".designation_ids_niche_tc").val();
     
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
                    url: 'functionalrole-ajax_dd/'+functionalroleID+"/"+divisionID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_niche_tc"]').empty();
            $('select[name="division_id_niche_tc"]').empty();
            $('select[name="designation_id_niche_tc"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tc"]');
            $("<option value=''>Select Division</option>").appendTo('select[name="division_id_niche_tc"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche_tc"]');
            $.each(data, function(stdkey1, stdValue1) {
              $.each(stdValue1, function(key, val1) {
                
                if(stdkey1=="nicdivision"){
                  $('select[name="division_id_niche_tc"]').append('<option value="'+ val1.divid +'">'+ val1.department_name +'</option>');
                }if(stdkey1=="nicdesignation"){
                  $('select[name="designation_id_niche_tc"]').append('<option value="'+ val1.did +'">'+ val1.designation +'</option>');
                }if(stdkey1=="users"){
                  
                  $('select[name="user_id_niche_tc"]').append('<option value="'+ val1.id +'">'+ val1.first_name +'</option>');
                }
                              
                          });
                        

            });
          } 
              }); 
            }else{
                $('select[name="user_id_niche_tc"]').empty();
        $('select[name="division_id_niche_tc"]').empty();
        $('select[name="designation_id_niche_tc"]').empty();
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
  
   $('.division_id_niche_tc').on('change', function() {
        divisionID = $(this).val();
        
        functionalroleID = $(".functionalrole_id_niche_tc").val();
      stateID = $(".state_id_niche_tc").val();
      designationID = $(".designation_ids_niche_tc").val();
     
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
                    url: 'division-ajax_dd/'+divisionID+"/"+functionalroleID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_niche_tc"]').empty();
            $('select[name="designation_id_niche_tc"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tc"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche_tc"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                if(stdkey=="user"){
                  $('select[name="user_id_niche_tc"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                }if(stdkey=="nicdesignation"){
                  $('select[name="designation_id_niche_tc"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
                }
              });
                        });

                    }
                });
            }else{
                $('select[name="user_id_niche_tc"]').empty();
        $('select[name="designation_id_niche_tc"]').empty();
            }
        });
});
</script>



 <!-- niche area tot course end -->






 <script type="text/javascript">
$(document).ready(function() {
var divisionID = "";
var functionalroleID="";
var stateID="";
var designationID="";
      
   $('.designation_ids_niche_tcstate').on('change', function() {
        designationID = $(this).val();
      divisionID = $(".division_id_niche_tcstate").val();
        functionalroleID = $(".functionalrole_id_niche_tcstate").val();
      stateID = $(".state_id_niche_tcstate").val();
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
                    url: 'designation-ajax_dd/'+designationID+"/"+functionalroleID+"/"+stateID+"/"+divisionID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_niche_tcstate"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tcstate"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                            $('select[name="user_id_niche_tcstate"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                        });
                        });

                    }
                });
            }else{
                $('select[name="user_id_niche_tcstate"]').empty();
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
  
   $('.state_id_niche_tcstate').on('change', function() {
     
        stateID = $(this).val();
      divisionID = $(".division_id_niche_tcstate").val();
        functionalroleID = $(".functionalrole_id_niche_tcstate").val();
      designationID = $(".designation_ids_niche_tcstate").val();
        
      if(stateID==""){
        stateID="0";
        designationID="0";
        functionalroleID="0";
        divisionID="0";
      }else{
        stateID=stateID;
        designationID="0";
        functionalroleID="0";
        divisionID="0";
      }
      
            if(stateID) {
                $.ajax({
                    url: 'state-ajax_dd/'+stateID+"/"+functionalroleID+"/"+divisionID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
            $('select[name="user_id_niche_tcstate"]').empty();
            $('select[name="functionalrole_id_niche_tcstate"]').empty();
            $('select[name="division_id_niche_tcstate"]').empty();
            $('select[name="designation_id_niche_tcstate"]').empty();
            $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tcstate"]');
            $("<option value=''>Select Functional Role</option>").appendTo('select[name="functionalrole_id_niche_tcstate"]');
            $("<option value=''>Select Division</option>").appendTo('select[name="division_id_niche_tcstate"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche_tcstate"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                if(stdkey=="user"){
                  $('select[name="user_id_niche_tcstate"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                }if(stdkey=="nicfunctionalrole"){
                  $('select[name="functionalrole_id_niche_tcstate"]').append('<option value="'+ val.id +'">'+ val.role_name +'</option>');
                }if(stdkey=="nicdivision"){
                  $('select[name="division_id_niche_tcstate"]').append('<option value="'+ val.id +'">'+ val.department_name +'</option>');
                }if(stdkey=="nicdesignation"){
                  $('select[name="designation_id_niche_tcstate"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
                }
                              
                          });
                        });

                    }
                });
            }else{
                $('select[name="user_id_niche_tcstate"]').empty();
        $('select[name="functionalrole_id_niche_tcstate"]').empty();
        $('select[name="division_id_niche_tcstate"]').empty();
        $('select[name="designation_id_niche_tcstate"]').empty();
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
  
   $('.functionalrole_id_niche_tcstate').on('change', function() {
     
       
        divisionID = $(".division_id_niche_tcstate").val();
      functionalroleID = $(this).val();
      
        stateID = $(".state_id_niche_tcstate").val();
    
     
      designationID = $(".designation_ids_niche_tcstate").val();
     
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
                    url: 'functionalrole-ajax_dd/'+functionalroleID+"/"+divisionID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_niche_tcstate"]').empty();
            $('select[name="division_id_niche_tcstate"]').empty();
            $('select[name="designation_id_niche_tcstate"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tcstate"]');
            $("<option value=''>Select Division</option>").appendTo('select[name="division_id_niche_tcstate"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche_tcstate"]');
            $.each(data, function(stdkey1, stdValue1) {
              $.each(stdValue1, function(key, val1) {
                
                if(stdkey1=="nicdivision"){
                  $('select[name="division_id_niche_tcstate"]').append('<option value="'+ val1.divid +'">'+ val1.department_name +'</option>');
                }if(stdkey1=="nicdesignation"){
                  $('select[name="designation_id_niche_tcstate"]').append('<option value="'+ val1.did +'">'+ val1.designation +'</option>');
                }if(stdkey1=="users"){
                  
                  $('select[name="user_id_niche_tcstate"]').append('<option value="'+ val1.id +'">'+ val1.first_name +'</option>');
                }
                              
                          });
                        

            });
          } 
              }); 
            }else{
                $('select[name="user_id_niche_tcstate"]').empty();
        $('select[name="division_id_niche_tcstate"]').empty();
        $('select[name="designation_id_niche_tcstate"]').empty();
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
  
   $('.division_id_niche_tcstate').on('change', function() {
        divisionID = $(this).val();
        
        functionalroleID = $(".functionalrole_id_niche_tcstate").val();
      stateID = $(".state_id_niche_tcstate").val();
      designationID = $(".designation_ids_niche_tcstate").val();
     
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
                    url: 'division-ajax_dd/'+divisionID+"/"+functionalroleID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_niche_tcstate"]').empty();
            $('select[name="designation_id_niche_tcstate"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tcstate"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche_tcstate"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                if(stdkey=="user"){
                  $('select[name="user_id_niche_tcstate"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                }if(stdkey=="nicdesignation"){
                  $('select[name="designation_id_niche_tcstate"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
                }
              });
                        });

                    }
                });
            }else{
                $('select[name="user_id_niche_tcstate"]').empty();
        $('select[name="designation_id_niche_tcstate"]').empty();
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
      
   $('.designation_ids_niche_tcu').on('change', function() {
        designationID = $(this).val();
      divisionID = $(".division_id_niche_tcu").val();
        functionalroleID = $(".functionalrole_id_niche_tcu").val();
      stateID = $(".state_id_niche_tcu").val();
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
                    url: 'designation-ajax_dd/'+designationID+"/"+functionalroleID+"/"+stateID+"/"+divisionID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_niche_tcu"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tcu"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                            $('select[name="user_id_niche_tcu"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                        });
                        });

                    }
                });
            }else{
                $('select[name="user_id_niche_tcu"]').empty();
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
  
   $('.state_id_niche_tcu').on('change', function() {
     
        stateID = $(this).val();
      divisionID = $(".division_id_niche_tcu").val();
        functionalroleID = $(".functionalrole_id_niche_tcu").val();
      designationID = $(".designation_ids_niche_tcu").val();
        
      if(stateID==""){
        stateID="0";
        designationID="0";
        functionalroleID="0";
        divisionID="0";
      }else{
        stateID=stateID;
        designationID="0";
        functionalroleID="0";
        divisionID="0";
      }
      
            if(stateID) {
                $.ajax({
                    url: 'state-ajax_dd/'+stateID+"/"+functionalroleID+"/"+divisionID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
            $('select[name="user_id_niche_tcu"]').empty();
            $('select[name="functionalrole_id_niche_tcu"]').empty();
            $('select[name="division_id_niche_tcu"]').empty();
            $('select[name="designation_id_niche_tcu"]').empty();
            $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tcu"]');
            $("<option value=''>Select Functional Role</option>").appendTo('select[name="functionalrole_id_niche_tcu"]');
            $("<option value=''>Select Division</option>").appendTo('select[name="division_id_niche_tcu"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche_tcu"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                if(stdkey=="user"){
                  $('select[name="user_id_niche_tcu"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                }if(stdkey=="nicfunctionalrole"){
                  $('select[name="functionalrole_id_niche_tcu"]').append('<option value="'+ val.id +'">'+ val.role_name +'</option>');
                }if(stdkey=="nicdivision"){
                  $('select[name="division_id_niche_tcu"]').append('<option value="'+ val.id +'">'+ val.department_name +'</option>');
                }if(stdkey=="nicdesignation"){
                  $('select[name="designation_id_niche_tcu"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
                }
                              
                          });
                        });

                    }
                });
            }else{
                $('select[name="user_id_niche_tcu"]').empty();
        $('select[name="functionalrole_id_niche_tcu"]').empty();
        $('select[name="division_id_niche_tcu"]').empty();
        $('select[name="designation_id_niche_tcu"]').empty();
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
  
   $('.functionalrole_id_niche_tcu').on('change', function() {
     
       
        divisionID = $(".division_id_niche_tcu").val();
      functionalroleID = $(this).val();
      
        stateID = $(".state_id_niche_tcu").val();
    
     
      designationID = $(".designation_ids_niche_tcu").val();
     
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
                    url: 'functionalrole-ajax_dd/'+functionalroleID+"/"+divisionID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_niche_tcu"]').empty();
            $('select[name="division_id_niche_tcu"]').empty();
            $('select[name="designation_id_niche_tcu"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tcu"]');
            $("<option value=''>Select Division</option>").appendTo('select[name="division_id_niche_tcu"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche_tcu"]');
            $.each(data, function(stdkey1, stdValue1) {
              $.each(stdValue1, function(key, val1) {
                
                if(stdkey1=="nicdivision"){
                  $('select[name="division_id_niche_tcu"]').append('<option value="'+ val1.divid +'">'+ val1.department_name +'</option>');
                }if(stdkey1=="nicdesignation"){
                  $('select[name="designation_id_niche_tcu"]').append('<option value="'+ val1.did +'">'+ val1.designation +'</option>');
                }if(stdkey1=="users"){
                  
                  $('select[name="user_id_niche_tcu"]').append('<option value="'+ val1.id +'">'+ val1.first_name +'</option>');
                }
                              
                          });
                        

            });
          } 
              }); 
            }else{
                $('select[name="user_id_niche_tcu"]').empty();
        $('select[name="division_id_niche_tcu"]').empty();
        $('select[name="designation_id_niche_tcu"]').empty();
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
  
   $('.division_id_niche_tcu').on('change', function() {
        divisionID = $(this).val();
        
        functionalroleID = $(".functionalrole_id_niche_tcu").val();
      stateID = $(".state_id_niche_tcu").val();
      designationID = $(".designation_ids_niche_tcu").val();
     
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
                    url: 'division-ajax_dd/'+divisionID+"/"+functionalroleID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_niche_tcu"]').empty();
            $('select[name="designation_id_niche_tcu"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tcu"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche_tcu"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                if(stdkey=="user"){
                  $('select[name="user_id_niche_tcu"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                }if(stdkey=="nicdesignation"){
                  $('select[name="designation_id_niche_tcu"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
                }
              });
                        });

                    }
                });
            }else{
                $('select[name="user_id_niche_tcu"]').empty();
        $('select[name="designation_id_niche_tcu"]').empty();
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
        sfunctionalroleID="0";
        sdivisionID="0";
        sdesignationID="0";
      }else{
        sstateID=sstateID;
        sfunctionalroleID="0";
        sdivisionID="0";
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
$(".dg_dashboard_niche_course").click(function(){
  
  $("#state_id_niche").val("");
  $("#functionalrole_id_niche").val("");
  $("#division_id_niche").val("");
  $("#designation_id_niche").val("");
  $("#course_year_niche").val("2021");
  $("#modalusernichearea").text('Total Niche Area');


    var url_route = "";
    var vals=$(this).text();
   
   
    
    $("#modaluser").text(vals);
        url_route=$(this).attr("data-url");
    
    var startdate='{{ $startdate }}';
    var enddate='{{ $enddate }}';
    var functionalid='{{ base64_encode($functionalroleid) }}';
    var divisionid='{{ base64_encode($divisionid) }}';
    var stateid='{{ base64_encode($stateid) }}';
    var designationid='{{ base64_encode($designationid) }}';
    var userid='{{ base64_encode($userid) }}';
        
    $('.nichareatavb').DataTable().clear().destroy();
    var table = $('.nichareatavb').DataTable( {
      "scrollX": true,
    "processing": true,
        "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
    "lengthMenu": [[10, 50, 100,-1], [10, 50, 100,  "All"]],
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
                { "data": "category_name" },
                { "data": "total_courses" },
                { "data": "participands" }
        ],
        "order": [[1, 'asc']] 
       
        });
      
    // Add event listener for opening and closing details
    $('.nichareatavb tbody').off().on('click', 'td.details-control', function () {
      var tr = $(this).closest('tr');
      var row = table.row(tr);
      var val=$(this).attr("data_id");

      if (row.child.isShown()) {
        // This row is already open - close it
        row.child.hide();
        tr.removeClass('shown');
      } else {

        formatnichearea(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
        tr.addClass('shown');
      }
    });
    
        $(".Totalnichearea").modal('show');
    
    


    });

    function formatnichearea(callback, valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
      
      
        
      var APP_URL = {!! json_encode(url('/')) !!};
      var url_route = APP_URL+"/user/get-dashboard-niche-subcat";
      $.ajax({
        url:url_route,
        dataType: "json",
        type: "POST",
                  data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,startdate:startdate,_token:"{{csrf_token()}}" },
        complete: function (response) {
          var data = JSON.parse(response.responseText);
          var thead = '',  tbody = '';
            //for (var key in data[0]) {
              thead += '<tr><th></th><th>S.No.</th><th>Niche Area Sub Category</th><th>No. Of Courses</th><th>Total Trained Users</th><tr>';
            //}
            if(data.recordsTotal>0){
            $.each(data.data, function (i, d) {
              tbody += '<tr><td  data_id="'+ d.id +'"  data-functionalrole_id ="'+functionalid+'"   data-division_id ="'+divisionid+'" data-state_id ="'+stateid+'" data-designation_id ="'+designationid+'" data-userid ="'+userid+'"  data-startdate ="'+startdate+'" onclick="detailsFunctionniche(this);" class="myclickbutton">+</td><td>' + d.sno + '</td><td>' + d.category_name + '</td><td>' + d.total_courses + '</td><td>' + d.participands + '</td></tr>';
              
            });
            }else{
              tbody += '<tr><td colspan="4" style="text-align:center;">No Record Found</td></tr>';
            } 
          callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
        },
        error: function () {
          $('#output').html('Bummer: there was an error!');
        }
      });



      }

</script>



<!-- 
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
  $(".nicheareacoursecollapseclick").click(function(){
    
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
             formatnichearea(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
  //===========================================================================
  function formatnichearea(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
    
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
</script> -->

<script>
$(".dg_dashboard_niche_hq_course").click(function(){
  
 
  $("#functionalrole_id_nichehq").val("");
  $("#division_id_nichehq").val("");
  $("#designation_id_nichehq").val("");
  $("#course_na_yearhq").val("2021");
  $("#hqnichecoursetitle1").text('Total Niche Area');

 
    var url_route = "";
    var vals=$(this).text();
   
   
  
    // $("#hqnichecoursetitle1").text(vals);
    
        url_route=$(this).attr("data-url");
    
    var startdate='{{ $startdate }}';
    var enddate='{{ $enddate }}';
    var functionalid='{{ base64_encode($functionalroleid) }}';
    var divisionid='{{ base64_encode($divisionid) }}';
    var stateid='{{ base64_encode($stateid) }}';
    var designationid='{{ base64_encode($designationid) }}';
    var userid='{{ base64_encode($userid) }}';
        
    $('.hqnichecourseexample').DataTable().clear().destroy();
    var table = $('.hqnichecourseexample').DataTable( {
      "scrollX": true,
    "processing": true,
        "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
    "lengthMenu": [[10, 50, 100,-1], [10, 50, 100,  "All"]],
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
                { "data": "category_name" },
                { "data": "total_courses" },
                { "data": "participands" }
        ],
        "order": [[1, 'asc']] 
       
        });
      
    // Add event listener for opening and closing details
    $('.hqnichecourseexample tbody').off().on('click', 'td.details-control', function () {
      var tr = $(this).closest('tr');
      var row = table.row(tr);
      var val=$(this).attr("data_id");

      if (row.child.isShown()) {
        // This row is already open - close it
        row.child.hide();
        tr.removeClass('shown');
      } else {

        formatnicheareahq(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
        tr.addClass('shown');
      }
    });
    
        $(".hqtotalnichearea").modal('show');
    
  
    });


    // function formatnicheareahq(callback, valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
      
      
        
    //   var APP_URL = {!! json_encode(url('/')) !!};
    //   var url_route = APP_URL+"/user/get-dashboard-niche-hq-courses";
    //   $.ajax({
    //     url:url_route,
    //     dataType: "json",
    //     type: "POST",
    //               data:{functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,startdate:startdate,_token:"{{csrf_token()}}" },
    //     complete: function (response) {
    //       var data = JSON.parse(response.responseText);
    //       var thead = '',  tbody = '';
    //         //for (var key in data[0]) {
    //           thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty</th><th>Participants</th><tr>';
    //         //}
    //         if(data.recordsTotal>0){
    //         $.each(data.data, function (i, d) {
    //           tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td><td>' + d.participants + '</td></tr>';
              
    //         });
    //         }else{
    //           tbody += '<tr><td colspan="4" style="text-align:center;">No data available in table</td></tr>';
    //         } 
    //       callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable hqnichecourseexample">' + thead + tbody + '</table>')).show();  
    //     },
    //     error: function () {
    //       $('#output').html('Bummer: there was an error!');
    //     }
    //   });
    //   }


    
function formatnicheareahq(callback, valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
      
      
        
      var APP_URL = {!! json_encode(url('/')) !!};
      var url_route = APP_URL+"/user/get-dashboard-niche-subcathq";
      $.ajax({
        url:url_route,
        dataType: "json",
        type: "POST",
                  data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,startdate:startdate,_token:"{{csrf_token()}}" },
        complete: function (response) {
          var data = JSON.parse(response.responseText);
          var thead = '',  tbody = '';
            //for (var key in data[0]) {
              thead += '<tr><th></th><th>S.No.</th><th>Niche Area Sub Category</th><th>No. Of Courses</th><th>Total Trained Users</th><tr>';
            //}
            if(data.recordsTotal>0){
            $.each(data.data, function (i, d) {
              tbody += '<tr><td  data_id="'+ d.id +'"  data-functionalrole_id ="'+functionalid+'"   data-division_id ="'+divisionid+'" data-state_id ="'+stateid+'" data-designation_id ="'+designationid+'" data-userid ="'+userid+'"  data-startdate ="'+startdate+'" onclick="detailsFunctionnichehq(this);" class="myclickbutton">+</td><td>' + d.sno + '</td><td>' + d.category_name + '</td><td>' + d.total_courses + '</td><td>' + d.participands + '</td></tr>';
              
            });
            }else{
              tbody += '<tr><td colspan="4" style="text-align:center;">No Record Found</td></tr>';
            } 
          callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
        },
        error: function () {
          $('#output').html('Bummer: there was an error!');
        }
      });



      }
</script>




<!-- <script>
var url_route = "";
var startdate='{{ $startdate }}';
var enddate='{{ $enddate }}';
var functionalid='{{ base64_encode($functionalroleid) }}';
var divisionid='{{ base64_encode($divisionid) }}';
var stateid='{{ base64_encode($stateid) }}';
var designationid='{{ base64_encode($designationid) }}';
var userid='{{ base64_encode($userid) }}';
var track_id;

  $(".dg_dashboard_niche_hq_course").click(function(){
    $(".collapse").collapse('hide');
    
    
        var val=$(this).text();
        $("#hqnichecoursetitle1").text("Area");
        url_route=$(this).attr("data-url");
    
        startdate='{{ $startdate }}';
        enddate='{{ $enddate }}';
        functionalid='{{ base64_encode($functionalroleid) }}';
        divisionid='{{ base64_encode($divisionid) }}';
        designationid='{{ base64_encode($designationid) }}';
        userid='{{ base64_encode($userid) }}';
        
    
    $('.hqnichecourseexample').DataTable().destroy();
      
    $(".hqtotalnichearea").modal('show');
  });
  
  //===========================================================================
  $(".hqnichecoursecollapseclick").click(function(){
    
    $('.hqnichecourseexample').DataTable().destroy();
    track_id=$(this).attr("data-url2");
    
    table = $('.hqnichecourseexample').DataTable( {  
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
          
          "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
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
    $('.hqnichecourseexample').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
    var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
      // Open this row
             formatniche3(row.child, val,track_id,functionalid,divisionid,designationid,userid);
            tr.addClass('shown');
        }
    });
  //===========================================================================
  function formatniche3(callback, valued,track_id,functionalid,divisionid,designationid,userid) {
    
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-hq-courses";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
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
</script> -->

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

  $("#state_id_niche_tc").val("");
  $("#functionalrole_id_niche_tc").val("");
  $("#division_id_niche_tc").val("");
  $("#designation_id_tc").val("");
  $("#course_year_niche_tc").val("2021");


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
    track_id=$(this).attr("data-url2");
    
    table = $('.nichecourseexample1').DataTable( {  
    "scrollX": true,
    "processing": true,
        "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
        lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
      dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
      "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
          
          "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,_token:"{{csrf_token()}}" }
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
    
    

  //===========================================================================
  // Add event listener for opening and closing details
    $('.nichecourseexample1 tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
      // Open this row
             formatnichecourse(row.child,startdate, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
    $(".totalnicheareacourse").modal('show');
  //===========================================================================
  function formatnichecourse(callback,startdate, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-courses-user";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,startdate:startdate,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Name</th><th>Designation</th><th>State</th><th>Division / State Centre / District </th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.fullname + '</td><td>' + d.designation + '</td><td>' + d.office_name + '</td><td>' + d.division + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="6" style="text-align:center;">No Record Found</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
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

  $(".dg_dashboard_niche_total_hq_course").click(function(){

  $("#functionalrole_id_nichehqcourse").val("");
  $("#division_id_nichehqcourse").val("");
  $("#designation_id_nichehqcourse").val("");
  $("#c_course_na_yearhq").val("2021");

        var val=$(this).text();
        $("#hqnichecoursetitle12").text(val);
        url_route=$(this).attr("data-url");
    
        startdate='{{ $startdate }}';
        enddate='{{ $enddate }}';
        functionalid='{{ base64_encode($functionalroleid) }}';
        divisionid='{{ base64_encode($divisionid) }}';
        stateid='{{ base64_encode($stateid)}}';
        designationid='{{ base64_encode($designationid) }}';
        userid='{{ base64_encode($userid) }}';
        
      
      
  
    $('.hqnichecourseexample12').DataTable().destroy();
    track_id=$(this).attr("data-url2");
    
    table = $('.hqnichecourseexample12').DataTable( {  
    "scrollX": true,
    "processing": true,
        "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
        lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
      dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
      "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
          
          "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,_token:"{{csrf_token()}}" }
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
    
    

  //===========================================================================
  // Add event listener for opening and closing details
    $('.hqnichecourseexample12 tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
      // Open this row
      formatnichecoursehq(row.child,startdate, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
    $(".hqtotalnicheareacourse").modal('show');
  //===========================================================================
  function formatnichecoursehq(callback,startdate, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-courses-hquser";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,startdate:startdate,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Name</th><th>Designation</th><th>State</th><th>Division / State Centre / District </th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.fullname + '</td><td>' + d.designation + '</td><td>' + d.office_name + '</td><td>' + d.division + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="6" style="text-align:center;">No Record Found</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }
      });
//===========================================================================

</script>























<!-- 


<script>
$(".dg_dashboard_niche_total_hq_course").click(function(){
  
 
    var url_route = "";
    var vals=$(this).text();
   
   
    
    $("#modaluser").text(vals);
        url_route=$(this).attr("data-url");
    
    var startdate='{{ $startdate }}';
    var enddate='{{ $enddate }}';
    var functionalid='{{ base64_encode($functionalroleid) }}';
    var divisionid='{{ base64_encode($divisionid) }}';
    var stateid='{{ base64_encode($stateid) }}';
    var designationid='{{ base64_encode($designationid) }}';
    var userid='{{ base64_encode($userid) }}';
        
    $('.hqnichecourseexample12').DataTable().clear().destroy();
    var table = $('.hqnichecourseexample12').DataTable( {
      "scrollX": true,
    "processing": true,
    "lengthMenu": [[10, 50, 100,-1], [10, 50, 100,  "All"]],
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
                { "data": "category_name" },
                { "data": "total_courses" },
                { "data": "participands" }
        ],
        "order": [[1, 'asc']] 
       
        });
      
    // Add event listener for opening and closing details
    $('.hqnichecourseexample12  tbody').on('click', 'td.details-control', function () {
      var tr = $(this).closest('tr');
      var row = table.row(tr);
      var val=$(this).attr("data_id");

      if (row.child.isShown()) {
        // This row is already open - close it
        row.child.hide();
        tr.removeClass('shown');
      } else {

        formatnicheareahqcourses(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
        tr.addClass('shown');
      }
    });
    
        $(".hqtotalnicheareacourse").modal('show');
    
    function formatnicheareahqcourses(callback, valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
      
      
        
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
    });
</script> -->



<!-- 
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

  $(".dg_dashboard_niche_total_hq_course").click(function(){
      $(".collapse").collapse('hide');
        var val=$(this).text();
        $("#hqnichecoursetitle11").text(val);
        url_route=$(this).attr("data-url");
    
        startdate='{{ $startdate }}';
        enddate='{{ $enddate }}';
        functionalid='{{ base64_encode($functionalroleid) }}';
        divisionid='{{ base64_encode($divisionid) }}';
        designationid='{{ base64_encode($designationid) }}';
        userid='{{ base64_encode($userid) }}';
        
        $('.hqnichecourseexample1').DataTable().destroy();
        $(".hqtotalnicheareacourse").modal('show');
  });
  
  //===========================================================================
  $(".hqnichecoursecollapseclick1").click(function(){
    
    $('.hqnichecourseexample1').DataTable().destroy();
    track_id=$(this).attr("data-url2");
    
    table = $('.hqnichecourseexample1').DataTable( {  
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
          
          "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,_token:"{{csrf_token()}}" }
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
    $('.hqnichecourseexample1').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
      // Open this row
             format31(row.child, val,track_id,functionalid,divisionid,designationid,userid);
            tr.addClass('shown');
        }
    });
  //===========================================================================
  function format31(callback, valued,track_id,functionalid,divisionid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-courses-user";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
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
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable hqnichecourseexample1">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }

//===========================================================================

</script> -->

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
      var id=$(this).attr('id');

      $("#totalnichearea1_tcuhq").css("display", "none");
    $("#totalnichearea1_tcu").css("display", "block");
    $("#funcdiv").css("display", "none");
    $("#statediv").css("display", "block");
    $("#statefundiv").css("display", "block");
     if(id=="hqnichetraineduser"){
      $("#totalnichearea1_tcuhq").css("display", "block");
    $("#totalnichearea1_tcu").css("display", "none");
    $("#funcdiv").css("display", "block");
    $("#statediv").css("display", "none");
    $("#statefundiv").css("display", "none");
   
     }
  $("#state_id_niche_tcu").val("");
  $("#functionalrole_id_niche_tcu").val("");
  $("#division_id_niche_tcu").val("");
  $("#designation_id_niche_tcu").val("");
  $("#course_na_year_tcu").val("2021");



      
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
            "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
        lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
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
                { "data": "office_name"},
                // { "data": "functional_role" },
                { "data": "division" },
                { "data": "total_courses" },
                { "data": "other_courses" },
                
               
        ],
        "order": [[1, 'asc']] 

        });
    //===========================================================================
    // Add event listener for opening and closing details
    $('.nichetotaluser tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
          format31(row.child, val,startdate,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
    $(".totalnicheareauser").modal('show');
  //===========================================================================
  function format31(callback, valued,startdate,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-user-courses";
        $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
            data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,startdate:startdate,_token:"{{csrf_token()}}" },
            complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty Level</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="3" style="text-align:center;">No Record Found</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }
});
//===========================================================================

</script>


<!-- hqnicheuser -->
<!-- 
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

    $(".dg_dashboard_niche_total_hq_user").click(function(){

      $("#state_id_niche_tcu").val("");
  $("#functionalrole_id_niche_tcu").val("");
  $("#division_id_niche_tcu").val("");
  $("#designation_id_niche_tcu").val("");
  $("#course_na_year_tcu").val("2021");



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
                // { "data": "functional_role" },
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


</script> -->
<!-- ===========end niche users=============================================================== -->








<script>
$(".sdg_dashboard_niche_course").click(function(){
  
  $("#state_idnichestate").val("");
  $("#functionalrole_idnichestate").val("");
  $("#division_idnichestate").val("");
  $("#designation_idnichestate").val("");
  $("#course_yearnichestate").val("2021");
  $("#statenichecoursetitle1").text('Total Niche Area');

 
    var url_route = "";
    var vals=$(this).text();
    // $("#statenichecoursetitle1").text(vals);
   
    $("#modaltitle1").text(vals);
    
        url_route=$(this).attr("data-url");
    
    var startdate='{{ $startdate }}';
    var enddate='{{ $enddate }}';
    var functionalid='{{ base64_encode($functionalroleid) }}';
    var divisionid='{{ base64_encode($divisionid) }}';
    var stateid='{{ base64_encode($stateid) }}';
    var designationid='{{ base64_encode($designationid) }}';
    var userid='{{ base64_encode($userid) }}';
        
    $('.statenichecourseexample').DataTable().clear().destroy();
    var table = $('.statenichecourseexample').DataTable( {
      "scrollX": true,
    "processing": true,
        "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
    "lengthMenu": [[10, 50, 100,-1], [10, 50, 100,  "All"]],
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
                { "data": "category_name" },
                { "data": "total_courses" },
                { "data": "participands" }
        ],
        "order": [[1, 'asc']] 
       
        });
      
    // Add event listener for opening and closing details
    $('.statenichecourseexample tbody').off().on('click', 'td.details-control', function () {
      var tr = $(this).closest('tr');
      var row = table.row(tr);
      var val=$(this).attr("data_id");

      if (row.child.isShown()) {
        // This row is already open - close it
        row.child.hide();
        tr.removeClass('shown');
      } else {

        formatnicheareastate1(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
        tr.addClass('shown');
      }
    });
    
        $(".statetotalnichearea").modal('show');
    
    // function formatnicheareastate1(callback, valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
      
      
        
    //     var APP_URL = {!! json_encode(url('/')) !!};
    //     var url_route = APP_URL+"/user/get-dashboard-niche-coursesstate";
    //     $.ajax({
    //       url:url_route,
    //       dataType: "json",
    //       type: "POST",
    //                 data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,startdate:startdate,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
    //       complete: function (response) {
    //         var data = JSON.parse(response.responseText);
    //         var thead = '',  tbody = '';
    //           //for (var key in data[0]) {
    //             thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty</th><th>Participants</th><tr>';
    //           //}
    //           if(data.recordsTotal>0){
    //           $.each(data.data, function (i, d) {
    //             tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td><td>' + d.participants + '</td></tr>';
                
    //           });
    //           }else{
    //             tbody += '<tr><td colspan="4" style="text-align:center;">No data available in table</td></tr>';
    //           } 
    //         callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable statenichecourseexample">' + thead + tbody + '</table>')).show();  
    //       },
    //       error: function () {
    //         $('#output').html('Bummer: there was an error!');
    //       }
    //     });



    //     }
    });


    
function formatnicheareastate1(callback, valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
      
      
        
      var APP_URL = {!! json_encode(url('/')) !!};
      var url_route = APP_URL+"/user/get-dashboard-niche-subcatstate";
      $.ajax({
        url:url_route,
        dataType: "json",
        type: "POST",
                  data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,startdate:startdate,_token:"{{csrf_token()}}" },
        complete: function (response) {
          var data = JSON.parse(response.responseText);
          var thead = '',  tbody = '';
            //for (var key in data[0]) {
              thead += '<tr><th></th><th>S.No.</th><th>Niche Area Sub Category</th><th>No. Of Courses</th><th>Total Trained Users</th><tr>';
            //}
            if(data.recordsTotal>0){
            $.each(data.data, function (i, d) {
              tbody += '<tr><td  data_id="'+ d.id +'"  data-functionalrole_id ="'+functionalid+'"   data-division_id ="'+divisionid+'" data-state_id ="'+stateid+'" data-designation_id ="'+designationid+'" data-userid ="'+userid+'"  data-startdate ="'+startdate+'" onclick="detailsFunctionnichestate(this);" class="myclickbutton">+</td><td>' + d.sno + '</td><td>' + d.category_name + '</td><td>' + d.total_courses + '</td><td>' + d.participands + '</td></tr>';
              
            });
            }else{
              tbody += '<tr><td colspan="4" style="text-align:center;">No Record Found</td></tr>';
            } 
          callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
        },
        error: function () {
          $('#output').html('Bummer: there was an error!');
        }
      });



      }
</script>






<!-- 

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
</script> -->

<script>
$(".sdg_dashboard_niche_total_course").click(function(){
  
 
    var url_route = "";
    var vals=$(this).text();
   
   
    // if(vals==" Total Users"){
    // $("#modaluser_2").text('(* List of users on Vidyakosh)');
    // $("#totaluser").css("display", "block");
    // $("#activeusser").css("display", "none");
    // }
    // else{
    // $("#modaluser_2").text('(* List of users who have completed at least one course through Vidyakosh)');
    // $("#totaluser").css("display", "none");
    // $("#activeusser").css("display", "block");
    // }
    $("#nichecourset12").text(vals);
        url_route=$(this).attr("data-url");


  $("#state_id_niche_tcstate").val("");
  $("#functionalrole_id_niche_tcstate").val("");
  $("#division_id_niche_tcstate").val("");
  $("#designation_id_niche_tcstate").val("");
  $("#course_year_niche_tcstate").val("2021");


    
    var startdate='{{ $startdate }}';
    var enddate='{{ $enddate }}';
    var functionalid='{{ base64_encode($functionalroleid) }}';
    var divisionid='{{ base64_encode($divisionid) }}';
    var stateid='{{ base64_encode($stateid) }}';
    var designationid='{{ base64_encode($designationid) }}';
    var userid='{{ base64_encode($userid) }}';
        
    $('.nichecourseexample1state').DataTable().clear().destroy();
    var table = $('.nichecourseexample1state').DataTable( {
      "scrollX": true,
    "processing": true,
        "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
    "lengthMenu": [[10, 50, 100,-1], [10, 50, 100,  "All"]],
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
                { "data": "title" },
                { "data": "difficulty" },
                { "data": "participants" }
      
               
        ],
        "order": [[1, 'asc']] 
       
        });
      
    // Add event listener for opening and closing details
    // $('.nichecourseexample1state  tbody').on('click', 'td.details-control', function () {
    //   var tr = $(this).closest('tr');
    //   var row = table.row(tr);
    //   var val=$(this).attr("data_id");

    //   if (row.child.isShown()) {
    //     // This row is already open - close it
    //     row.child.hide();
    //     tr.removeClass('shown');
    //   } else {

    //     formatnicheareastate(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
    //     tr.addClass('shown');
    //   }
    // });
    
    //     $(".totalnicheareacourse_state").modal('show');
    
    // function formatnicheareastate(callback, valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
      
      
        
    //     var APP_URL = {!! json_encode(url('/')) !!};
    //     var url_route = APP_URL+"/user/get-dashboard-niche-coursesstatelist";
    //     $.ajax({
    //       url:url_route,
    //       dataType: "json",
    //       type: "POST",
    //                 data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,id:valued,_token:"{{csrf_token()}}" },
    //       complete: function (response) {
    //         var data = JSON.parse(response.responseText);
    //         var thead = '',  tbody = '';
    //           //for (var key in data[0]) {
    //             thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty</th><th>Participants</th><tr>';
    //           //}
    //           if(data.recordsTotal>0){
    //           $.each(data.data, function (i, d) {
    //             tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td><td>' + d.participants + '</td></tr>';
                
    //           });
    //           }else{
    //             tbody += '<tr><td colspan="4" style="text-align:center;">No data available in table</td></tr>';
    //           } 
    //         callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable nichecourseexample1state">' + thead + tbody + '</table>')).show();  
    //       },
    //       error: function () {
    //         $('#output').html('Bummer: there was an error!');
    //       }
    //     });



    //     }
    // });



    $('.nichecourseexample1state tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
      // Open this row
      formatnichecoursestate(row.child,startdate, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
    $(".totalnicheareacourse_state").modal('show');
  //===========================================================================
  function formatnichecoursestate(callback,startdate, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-coursesstate";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,startdate:startdate,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Name</th><th>Designation</th><th>State</th><th>Division / State Centre / District </th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.fullname + '</td><td>' + d.designation + '</td><td>' + d.office_name + '</td><td>' +  d.division + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="6" style="text-align:center;">No Record Found</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }
      });
</script>







<!-- <script>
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

</script> -->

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

    jQuery('#course_na_year_tcustate').val("2021");
    jQuery('#functionalrole_id_niche_tcustate').val("");
    jQuery('#division_id_niche_tcustate').val("");
    jQuery('#state_id_niche_tcustate').val("");
    jQuery('#designation_id_tcustate').val("");
  
        
        $('.nichetotaluserstate').DataTable().clear().destroy();
      var table = $('.nichetotaluserstate').DataTable( {
        "scrollX": true,
        "processing": true,
            "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
        lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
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
                { "data": "office_name"},
                // { "data": "functional_role" },
                { "data": "division" },
                { "data": "total_courses" },
                { "data": "other_courses" },
               
        ],
        "order": [[1, 'asc']] 

        });
    //===========================================================================
    // Add event listener for opening and closing details
    $('.nichetotaluserstate tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
          format_tcu_state(row.child, val,startdate,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
    $(".totalnicheareauserstate").modal('show');
  //===========================================================================
  function format_tcu_state(callback, valued,startdate,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-user-courses";
        $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
            data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,startdate:startdate,_token:"{{csrf_token()}}" },
            complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty Level</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="3" style="text-align:center;">No Record Found</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }
});




























//         $(".collapse").collapse('hide');
//         var val=$(this).text();
//         $("#nichecoursetitle11").text(val);
//         url_route=$(this).attr("data-url");
    
//         startdate='{{ $startdate }}';
//         enddate='{{ $enddate }}';
//         functionalid='{{ base64_encode($functionalroleid) }}';
//         divisionid='{{ base64_encode($divisionid) }}';
//         stateid='{{ base64_encode($stateid)}}';
//         designationid='{{ base64_encode($designationid) }}';
//         userid='{{ base64_encode($userid) }}';
        
//         $('.nichetotaluser').DataTable().clear().destroy();
//       var table = $('.nichetotaluser').DataTable( {
//         "scrollX": true,
//         "processing": true,
        
//           dom: 'lBfrtip',
//             buttons: [
//                 'excel', 'pdf'
//             ],
//             "ajax":{
//                      "url": url_route,
//                      "dataType": "json",
//                      "type": "POST",
//                      "data":{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" }
//                 },
        
//             "columns": [
//               {
//                 "target":     '0',
//             "className":      'details-control' ,
//             "orderable":      false,
//                 "data":           null,
//             "createdCell":  function (td, cellData, rowData, row, col) {
//                   $(td).attr('data_id', rowData.id); 
//               },
//                   "defaultContent": ''
//               },
      
//             { "data": "sno" },
//                 { "data": "fullname" },
//                 { "data": "designation" },
//                 { "data": "functional_role" },
//                 { "data": "division" },
//                 { "data": "total_courses" },
//                 { "data": "office_name"}
//         ],
//         "order": [[1, 'asc']] 

//         });
//     //===========================================================================
//     // Add event listener for opening and closing details
//     $('.nichetotaluser').on('click', 'td.details-control', function () {
//         var tr = $(this).closest('tr');
//         var row = table.row(tr);
//       var val=$(this).attr("data_id");
    
//         if (row.child.isShown()) {
//             // This row is already open - close it
//             row.child.hide();
//             tr.removeClass('shown');
//         } else {
//           format31(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
//             tr.addClass('shown');
//         }
//     });
//     $(".totalnicheareauser").modal('show');
//   //===========================================================================
//   function format31(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
//         var APP_URL = {!! json_encode(url('/')) !!};
//         var url_route = APP_URL+"/user/get-dashboard-niche-user-courses";
//         $.ajax({
//             url:url_route,
//             dataType: "json",
//             type: "POST",
//             data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
//             complete: function (response) {
//             var data = JSON.parse(response.responseText);
//             var thead = '',  tbody = '';
//               //for (var key in data[0]) {
//                 thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty</th><tr>';
//               //}
//               if(data.recordsTotal>0){
//               $.each(data.data, function (i, d) {
//                 tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
//               });
//               }else{
//                 tbody += '<tr><td colspan="3" style="text-align:center;">No data available in table</td></tr>';
//               } 
//             callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable nichetotaluser">' + thead + tbody + '</table>')).show();  
//           },
//           error: function () {
//             $('#output').html('Bummer: there was an error!');
//           }
//         });
//         }
// });
//===========================================================================

</script>


<script>
    
jQuery(".btn.btn-danger.filter").click(function(){
  //alert($('#activeusser').attr('id'));

    if($(this).attr('id')=='activeusser'){
        $url= "dashboard_get-dashboard-activeuser-datafilter";
      }else{
        $url= "dashboard_get-dashboard-totaluser-datafilter";
      }
    var startdate=jQuery('#course_year').val();
   
    var functionalid=jQuery('#functionalrole_id').val();
    var divisionid=jQuery('#division_id').val();
    var stateid= jQuery('#state_id').val();
    var designationid=jQuery('#designation_id').val();
    var userid=jQuery('#user_id').val();
   
    $('.activeuser').DataTable().clear().destroy();
    var table = $('.activeuser').DataTable( {
    "scrollX": true,
    "processing": true,
        "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
      lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
    dom: 'lBfrtip',
    buttons: ['excel', 'pdf'],
    "ajax":{
              "url": $url,
              "dataType": "json",
              "type": "POST",
              "data":{functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,_token:"{{csrf_token()}}" }
            },
      
    "columns": [
        {
    "target":     '0',
    "className":  'details-control' ,
    "orderable":   false,
    "data":           null,
    "createdCell":  function (td, cellData, rowData, row, col) {
            $(td).attr('data_id', rowData.id); 
        },
            "defaultContent": ''
        },
    
        { "data": "sno" },
        { "data": "state" },
              { "data": "fullname" },
              { "data": "designation" },
              { "data": "functional_role" },
              { "data": "division" },
              { "data": "total_courses" },
      { "data": "attendend" }
      
      ],
      "order": [[1, 'asc']] 

      });    
      $('.activeuser tbody').off().on('click', 'td.details-control', function () {
      var tr = $(this).closest('tr');
      var row = table.row(tr);
      var val=$(this).attr("data_id");
     
      if (row.child.isShown()) {
        // This row is already open - close it
        row.child.hide();
        tr.removeClass('shown');
      } else {

         format8(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
        tr.addClass('shown');
      }
    });
    
        $(".TotaluserModal").modal('show');
    
    function format8(callback, valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-user-courses";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ year:startdate,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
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
                tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            var thead = '',  tbody = '';
            thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Duration</th><th>State</th><th>Venue</th><tr>';
              
              if(data2.data2.length>0){
              $.each(data2.data2, function (i, d) {
                tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tduration + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="8" style="text-align:center;">No Record Found</td></tr>';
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
    
jQuery(".btn.btn-danger.hqfilter").click(function(){
 // alert($('#functionalrole_id_hq').val());
  //alert($('#activeusser').attr('id'));

    if($(this).attr('id')=='hqactiveusser'){
        $url= "dashboard_get-dashboard-hq-activeuser-data";
      }else{
        $url= "dashboard_get-dashboard-hq-totaluser-data";
      }
    var startdate=jQuery('#course_year_hq').val();
   
    var functionalid=jQuery('#functionalrole_id_hq').val();
    var divisionid=jQuery('#division_id_hq').val();
     var stateid= jQuery('#state_id_hq').val();
    var designationid=jQuery('#designation_id_hq').val();
    var userid=jQuery('#user_id_hq').val();
   
    $('.hqactiveuser').DataTable().clear().destroy();
    var table = $('.hqactiveuser').DataTable( {
    "scrollX": true,
    "processing": true,
        "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
      lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
    dom: 'lBfrtip',
    buttons: ['excel', 'pdf'],
    "ajax":{
              "url": $url,
              "dataType": "json",
              "type": "POST",
              "data":{functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,_token:"{{csrf_token()}}" }
            },
      
    "columns": [
        {
    "target":     '0',
    "className":  'details-control' ,
    "orderable":   false,
    "data":           null,
    "createdCell":  function (td, cellData, rowData, row, col) {
            $(td).attr('data_id', rowData.id); 
        },
            "defaultContent": ''
        },
    
        { "data": "sno" },
        { "data": "state" },
              { "data": "fullname" },
              { "data": "designation" },
              { "data": "functional_role" },
              { "data": "division" },
              { "data": "total_courses" },
      { "data": "attendend" }
      
      ],
      "order": [[1, 'asc']] 

      });    
      $('.hqactiveuser tbody').off().on('click', 'td.details-control', function () {
      var tr = $(this).closest('tr');
      var row = table.row(tr);
      var val=$(this).attr("data_id");
     
      if (row.child.isShown()) {
        // This row is already open - close it
        row.child.hide();
        tr.removeClass('shown');
      } else {

         formathqtotuser(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
        tr.addClass('shown');
      }
    });
    
        $(".hqTotaluserModal").modal('show');
    
    function formathqtotuser(callback, valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-user-hq-courses";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ year:startdate,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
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
                tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            var thead = '',  tbody = '';
            thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Duration</th><th>State</th><th>Venue</th><tr>';
              
              if(data2.data2.length>0){
              $.each(data2.data2, function (i, d) {
                tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td>><td>' + d.tduration + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="8" style="text-align:center;">No Record Found</td></tr>';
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




<!-- <script>
      
$(".filtercoursedata").click(function(){
  
    track_id=btoa($(this).val());
   track=$(this).val();
    $url= "get-totalcourseuser-datafilter";
    var startdate=$('#course_year_1' + track).val();
    var stateid=$('#tcstate_id' + track).val();
  
    $('.courseexample').DataTable().clear().destroy();
    var table = $('.courseexample').DataTable( {
    "scrollX": true,
    "processing": true,
      
    dom: 'lBfrtip',
    buttons: ['excel', 'pdf'],
    "ajax":{
              "url": $url,
              "dataType": "json",
              "type": "POST",
              "data":{stateid:stateid,track_id:track_id,startdate:startdate,_token:"{{csrf_token()}}" }
            },
      
    "columns": [
        {
    "target":     '0',
    "className":  'details-control1' ,
    "orderable":   false,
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

//===========================================================================
  // Add event listener for opening and closing details
  $('.courseexample').on('click', 'td.details-control1', function () {
    
    var tr = $(this).closest('tr');
        var row = table.row(tr);
    var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
      // Open this row
             formattotcourse(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
      
        }
    
    });
  //===========================================================================
  function formattotcourse(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
    
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-category-courses";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,startdate:startdate,stateid:stateid,id:valued,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th></th><th>S.No.</th><th>Sub Category</th><th>No. Of Courses</th><th>No. Of User</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td data_id2="'+ d.id +'" onclick="javascript: myFunction1(this);" class="myclickbutton">+</td><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.total_courses + '</td><td>' + d.participants + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="5" style="text-align:center;">No data available in table</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer mytab">' + thead + tbody + '</table>';
            
            callback($(tab)).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        
        }

//===========================================================================
  // Add event listener for opening and closing details
  function myFunction1(element) {
    var val=element.getAttribute("data_id2");
    
    $('.lessoncourse').DataTable().destroy();
    
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/get-dashboard-courses";
      table = $(".lessoncourse").DataTable( {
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




    });    
      
    </script> -->


<script>
    
jQuery(".filternichearea").click(function(){
 
    
        $url= "admin_dashboard_get-dashboard-niche-courses-data";
    var startdate=jQuery('#course_year_niche').val();
    var functionalid=jQuery('#functionalrole_id_niche').val();
    var divisionid=jQuery('#division_id_niche').val();
    var stateid= jQuery('#state_id_niche').val();
    var designationid=jQuery('#designation_id_niche').val();
  
   
    $('.nichareatavb').DataTable().clear().destroy();
         var table = $('.nichareatavb').DataTable( {
             "scrollX": true,
         "processing": true,
             "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
     "lengthMenu": [[10, 50, 100,-1], [10, 50, 100,  "All"]],
         dom: 'lBfrtip',
         buttons: [
             'excel', 'pdf'
         ],
         "ajax":{
                      "url": $url,
                      "dataType": "json",
                      "type": "POST",
                      "data":{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,startdate:startdate,_token:"{{csrf_token()}}" }
                     
                    },
                  
         "columns": [
             {
                 "target":      '0',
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
       
         // Add event listener for opening and closing details
         $('.nichareatavb tbody').off().on('click', 'td.details-control', function () {
             var tr = $(this).closest('tr');
             var row = table.row(tr);
             var val=$(this).attr("data_id");
 
             if (row.child.isShown()) {
                 // This row is already open - close it
                 row.child.hide();
                 tr.removeClass('shown');
             } else {
 
        //  formatnicheareafilter(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
         formatnichearea(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
                 tr.addClass('shown');
             }
         });
         
         $(".Totalnichearea").modal('show');
         
        //  function formatnicheareafilter(callback,valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
           
             
                 
        //  var APP_URL = {!! json_encode(url('/')) !!};
        //  var url_route = APP_URL+"/user/get-dashboard-niche-courses";
        //  $.ajax({
        //    url:url_route,
        //    dataType: "json",
        //    type: "POST",
        //              data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,startdate:startdate,_token:"{{csrf_token()}}" },
        //    complete: function (response) {
        //      var data = JSON.parse(response.responseText);
        //      var thead = '',  tbody = '';
        //        //for (var key in data[0]) {
        //          thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty</th><th>Participants</th><tr>';
        //        //}
        //        if(data.recordsTotal>0){
        //        $.each(data.data, function (i, d) {
        //          tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td><td>' + d.participants + '</td></tr>';
                 
        //        });
        //        }else{
        //          tbody += '<tr><td colspan="4" style="text-align:center;">No data available in table</td></tr>';
        //        } 
        //      callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable nichecourseexample">' + thead + tbody + '</table>')).show();  
        //    },
        //    error: function () {
        //      $('#output').html('Bummer: there was an error!');
        //    }
        //  });
 
 
 
        //          }
     });


</script>




<script>
    
jQuery(".filternicheareahq").click(function(){
    
        $url= "dashboard-get-dashboard-niche-hq-courses-data";
        
    var startdate=jQuery('#course_na_yearhq').val();
    var functionalid=jQuery('#functionalrole_id_nichehq').val();
    var divisionid=jQuery('#division_id_nichehq').val();
    var stateid= jQuery('#state_id_nichehq').val();
    var designationid=jQuery('#designation_id_nichehq').val();
  
   
    $('.hqnichecourseexample').DataTable().clear().destroy();
         var table = $('.hqnichecourseexample').DataTable( {
             "scrollX": true,
         "processing": true,
             "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
     "lengthMenu": [[10, 50, 100,-1], [10, 50, 100,  "All"]],
         dom: 'lBfrtip',
         buttons: [
             'excel', 'pdf'
         ],
         "ajax":{
                      "url": $url,
                      "dataType": "json",
                      "type": "POST",
                      "data":{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,startdate:startdate,_token:"{{csrf_token()}}" }
                     
                    },
                  
         "columns": [
             {
                 "target":      '0',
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
       
         // Add event listener for opening and closing details
         $('.hqnichecourseexample tbody').off().on('click', 'td.details-control', function () {
             var tr = $(this).closest('tr');
             var row = table.row(tr);
             var val=$(this).attr("data_id");
 
             if (row.child.isShown()) {
                 // This row is already open - close it
                 row.child.hide();
                 tr.removeClass('shown');
             } else {
 
              formatnicheareahq(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
                 tr.addClass('shown');
             }
         });
         
         $(".hqtotalnichearea").modal('show');
         
        //  function formatnicheareafilterhq(callback,valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
           
             
                 
        //  var APP_URL = {!! json_encode(url('/')) !!};
        //  var url_route = APP_URL+"/user/get-dashboard-niche-hq-courses";
        //  $.ajax({
        //    url:url_route,
        //    dataType: "json",
        //    type: "POST",
        //              data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,startdate:startdate,_token:"{{csrf_token()}}" },
        //    complete: function (response) {
        //      var data = JSON.parse(response.responseText);
        //      var thead = '',  tbody = '';
        //        //for (var key in data[0]) {
        //          thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty</th><th>Participants</th><tr>';
        //        //}
        //        if(data.recordsTotal>0){
        //        $.each(data.data, function (i, d) {
        //          tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td><td>' + d.participants + '</td></tr>';
                 
        //        });
        //        }else{
        //          tbody += '<tr><td colspan="4" style="text-align:center;">No data available in table</td></tr>';
        //        } 
        //      callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable nichecourseexample">' + thead + tbody + '</table>')).show();  
        //    },
        //    error: function () {
        //      $('#output').html('Bummer: there was an error!');
        //    }
        //  });
 
 
 
        //          }
     });


</script>



<script>
    
jQuery(".filternicheareahqcourses").click(function(){
    
        $url= "get-dashboard-niche-courses-hq-list";
    var startdate=jQuery('#c_course_na_yearhq').val();
    
    var functionalid=jQuery('#functionalrole_id_nichehqcourse').val();
    var divisionid=jQuery('#division_id_nichehqcourse').val();
    var stateid= btoa(44);
    var designationid=jQuery('#designation_id_nichehqcourse').val();
  
   
    $('.hqnichecourseexample12').DataTable().clear().destroy();
         var table = $('.hqnichecourseexample12').DataTable( {
             "scrollX": true,
         "processing": true,
             "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
     "lengthMenu": [[10, 50, 100,-1], [10, 50, 100,  "All"]],
         dom: 'lBfrtip',
         buttons: [
             'excel', 'pdf'
         ],
         "ajax":{
                      "url": $url,
                      "dataType": "json",
                      "type": "POST",
                      "data":{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,startdate:startdate,_token:"{{csrf_token()}}" }
                     
                    },
                  
         "columns": [
             {
                 "target":      '0',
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
       
         // Add event listener for opening and closing details
         //=====================================================================================
         $('.hqnichecourseexample12 tbody').off().on('click', 'td.details-control', function () {
             var tr = $(this).closest('tr');
             var row = table.row(tr);
             var val=$(this).attr("data_id");
 
             if (row.child.isShown()) {
                 // This row is already open - close it
                 row.child.hide();
                 tr.removeClass('shown');
             } else {
 
         formatnicheareafilterhqcourse(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
                 tr.addClass('shown');
             }
         });
         
         $(".hqtotalnicheareacourse").modal('show');
         //==========================================================================
         function formatnicheareafilterhqcourse(callback,valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
           
             
                 
         var APP_URL = {!! json_encode(url('/')) !!};
         var url_route = APP_URL+"/user/get-dashboard-niche-courses-hquser";
         $.ajax({
           url:url_route,
           dataType: "json",
           type: "POST",
                     data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,startdate:startdate,_token:"{{csrf_token()}}" },
           complete: function (response) {
             var data = JSON.parse(response.responseText);
             var thead = '',  tbody = '';
               //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Name</th><th>Designation</th><th>State</th><th>Division / State Centre / District </th><tr>';
               //}
               if(data.recordsTotal>0){
               $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.fullname + '</td><td>' + d.designation + '</td><td>' + d.office_name + '</td><td>' + d.division + '</td></tr>';
                 
               });
               }else{
                 tbody += '<tr><td colspan="6" style="text-align:center;">No Record Found</td></tr>';
               } 
             callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
           },
           error: function () {
             $('#output').html('Bummer: there was an error!');
           }
         });
 
 
 
                 }
     });
</script>


<script>
    
jQuery(".filternichearea_tc").click(function(){
    
        $url= "get-dashboard-niche-courses-list";
       
    var startdate=jQuery('#course_year_niche_tc').val();
    var functionalid=jQuery('#functionalrole_id_niche_tc').val();
    var divisionid=jQuery('#division_id_niche_tc').val();
    var stateid= jQuery('#state_id_niche_tc').val();
    var designationid=jQuery('#designation_id_tc').val();
  
    
      
      $('.nichecourseexample1').DataTable().destroy();
      track_id=$(this).attr("data-url2");
      
      table = $('.nichecourseexample1').DataTable( {  
      "scrollX": true,
      "processing": true,
          "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
          lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
        dom: 'lBfrtip',
          buttons: [
              'excel', 'pdf'
          ],
        "ajax":{
                       "url": $url,
                       "dataType": "json",
                       "type": "POST",
            
            "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,startdate:startdate,user_id:userid,_token:"{{csrf_token()}}" }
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
      
      
  
    //===========================================================================
    // Add event listener for opening and closing details
      $('.nichecourseexample1 tbody').off().on('click', 'td.details-control', function () {
          var tr = $(this).closest('tr');
          var row = table.row(tr);
        var val=$(this).attr("data_id");
      
          if (row.child.isShown()) {
              // This row is already open - close it
              row.child.hide();
              tr.removeClass('shown');
          } else {
        
        // Open this row
               formatnichecoursetc(row.child,startdate, val,track_id,functionalid,divisionid,stateid,designationid,userid);
              tr.addClass('shown');
          }
      });
      $(".totalnicheareacourse").modal('show');
    //===========================================================================
    function formatnichecoursetc(callback,startdate, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
        
          var APP_URL = {!! json_encode(url('/')) !!};
          var url_route = APP_URL+"/user/get-dashboard-niche-courses-user";
          $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
                      data:{ track_id:track_id,startdate:startdate,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
            complete: function (response) {
              var data = JSON.parse(response.responseText);
              var thead = '',  tbody = '';
                //for (var key in data[0]) {
                  thead += '<tr><th>S.No.</th><th>Name</th><th>Designation</th><th>Division / State Centre / District </th><th>Office Name</th><tr>';
                //}
                if(data.recordsTotal>0){
                $.each(data.data, function (i, d) {
                  tbody += '<tr><td>' + d.sno + '</td><td>' + d.fullname + '</td><td>' + d.designation + '</td><td>' + d.division + '</td><td>' + d.office_name + '</td></tr>';
                  
                });
                }else{
                  tbody += '<tr><td colspan="6" style="text-align:center;">No Record Found</td></tr>';
                } 
              callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
            },
            error: function () {
              $('#output').html('Bummer: there was an error!');
            }
          });
          }
        });

</script>


<script>
    
jQuery(".filternichearea_tcstate").click(function(){
    
        $url= "get-dashboard-niche-courses-list-state";
       
    var startdate=jQuery('#course_year_niche_tcstate').val();
    var functionalid=jQuery('#functionalrole_id_niche_tcstate').val();
    var divisionid=jQuery('#division_id_niche_tcstate').val();
    var stateid= jQuery('#state_id_niche_tcstate').val();
    var designationid=jQuery('#designation_id_niche_tcstate').val();
  
    
      
      $('.nichecourseexample1state').DataTable().destroy();
      track_id=$(this).attr("data-url2");
      
      table = $('.nichecourseexample1state').DataTable( {  
      "scrollX": true,
      "processing": true,
          "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
         lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]], 
        dom: 'lBfrtip',
          buttons: [
              'excel', 'pdf'
          ],
        "ajax":{
                       "url": $url,
                       "dataType": "json",
                       "type": "POST",
            
            "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,startdate:startdate,user_id:userid,_token:"{{csrf_token()}}" }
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
      
      
  
    //===========================================================================
    // Add event listener for opening and closing details
      $('.nichecourseexample1state tbody').off().on('click', 'td.details-control', function () {
          var tr = $(this).closest('tr');
          var row = table.row(tr);
        var val=$(this).attr("data_id");
      
          if (row.child.isShown()) {
              // This row is already open - close it
              row.child.hide();
              tr.removeClass('shown');
          } else {
        
        // Open this row
               formatnichecoursetc_state(row.child,startdate, val,track_id,functionalid,divisionid,stateid,designationid,userid);
              tr.addClass('shown');
          }
      });
      $(".totalnicheareacourse_state").modal('show');
    //===========================================================================
    function formatnichecoursetc_state(callback,startdate, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
        
          var APP_URL = {!! json_encode(url('/')) !!};
          var url_route = APP_URL+"/user/get-dashboard-niche-coursesstate";
          $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
                      data:{ track_id:track_id,startdate:startdate,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
            complete: function (response) {
              var data = JSON.parse(response.responseText);
              var thead = '',  tbody = '';
                //for (var key in data[0]) {
                  thead += '<tr><th>S.No.</th><th>Name</th><th>Designation</th><th>Division / State Centre / District </th><th>Office Name</th><tr>';
                //}
                if(data.recordsTotal>0){
                $.each(data.data, function (i, d) {
                  tbody += '<tr><td>' + d.sno + '</td><td>' + d.fullname + '</td><td>' + d.designation + '</td><td>' + d.division + '</td><td>' + d.office_name + '</td></tr>';
                  
                });
                }else{
                  tbody += '<tr><td colspan="6" style="text-align:center;">No Record Found</td></tr>';
                } 
              callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
            },
            error: function () {
              $('#output').html('Bummer: there was an error!');
            }
          });
          }
        });

</script>


<!-- state niche filter -->



<script>
    
jQuery(".totalnicheareastate").click(function(){

    
        $url= "admin_dashboard_get-dashboard-niche-courses-data-state";
    var startdate=jQuery('#course_yearnichestate').val();
    var functionalid=jQuery('#functionalrole_idnichestate').val();
    var divisionid=jQuery('#division_idnichestate').val();
    var stateid= jQuery('#state_idnichestate').val();
    
    var designationid=jQuery('#designation_idnichestate').val();
  
   
    $('.statenichecourseexample').DataTable().clear().destroy();
         var table = $('.statenichecourseexample').DataTable( {
             "scrollX": true,
         "processing": true,
             "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
     "lengthMenu": [[10, 50, 100,-1], [10, 50, 100,  "All"]],
         dom: 'lBfrtip',
         buttons: [
             'excel', 'pdf'
         ],
         "ajax":{
                      "url": $url,
                      "dataType": "json",
                      "type": "POST",
                      "data":{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,startdate:startdate,_token:"{{csrf_token()}}" }
                     
                    },
                  
         "columns": [
             {
                 "target":      '0',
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
       
         // Add event listener for opening and closing details
         $('.statenichecourseexample tbody').off().on('click', 'td.details-control', function () {
             var tr = $(this).closest('tr');
             var row = table.row(tr);
             var val=$(this).attr("data_id");
 
             if (row.child.isShown()) {
                 // This row is already open - close it
                 row.child.hide();
                 tr.removeClass('shown');
             } else {
 
              formatnicheareastate1(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
                 tr.addClass('shown');
             }
         });
         
         $(".statetotalnichearea").modal('show');
         
        //  function formatnicheareafilterstate(callback,valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
           
             
                 
        //  var APP_URL = {!! json_encode(url('/')) !!};
        //  var url_route = APP_URL+"/user/get-dashboard-niche-coursesstate";
        //  $.ajax({
        //    url:url_route,
        //    dataType: "json",
        //    type: "POST",
        //              data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,startdate:startdate,_token:"{{csrf_token()}}" },
        //    complete: function (response) {
        //      var data = JSON.parse(response.responseText);
        //      var thead = '',  tbody = '';
        //        //for (var key in data[0]) {
        //          thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty</th><th>Participants</th><tr>';
        //        //}
        //        if(data.recordsTotal>0){
        //        $.each(data.data, function (i, d) {
        //          tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td><td>' + d.participants + '</td></tr>';
                 
        //        });
        //        }else{
        //          tbody += '<tr><td colspan="4" style="text-align:center;">No data available in table</td></tr>';
        //        } 
        //      callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable nichecourseexample">' + thead + tbody + '</table>')).show();  
        //    },
        //    error: function () {
        //      $('#output').html('Bummer: there was an error!');
        //    }
        //  });
 
 
 
        //          }
     });


</script>








<script>
    
jQuery(".filternichearea_tcustate").click(function(){

     
        $url= "subcategory_niche_user_list_state";
    
      
    var startdate=jQuery('#course_na_year_tcustate').val();
    var functionalid=jQuery('#functionalrole_id_niche_tcustate').val();
    var divisionid=jQuery('#division_id_niche_tcustate').val();
    var stateid= jQuery('#state_id_niche_tcustate').val();
    var designationid=jQuery('#designation_id_tcustate').val();
  
    $('.nichetotaluserstate').DataTable().clear().destroy();
      var table = $('.nichetotaluserstate').DataTable( {
        "scrollX": true,
        "processing": true,
            "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
        lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
          dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
            "ajax":{
                     "url": $url,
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
                { "data": "office_name"},
                // { "data": "functional_role" },
                { "data": "division" },
                { "data": "total_courses" },
                { "data": "other_courses" },
               
        ],
        "order": [[1, 'asc']] 

        });
    //===========================================================================
    // Add event listener for opening and closing details
    $('.nichetotaluserstate tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
          formatnichetcustate(row.child,startdate, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
    $(".totalnicheareauserstate").modal('show');
  //===========================================================================
  function formatnichetcustate(callback, startdate,valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-user-courses";
        $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
            data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,startdate:startdate,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
            complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty Level</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="3" style="text-align:center;">No Record Found</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }
});

</script>







<script>
    
jQuery(".filternichearea_tcu").click(function(){

      if($(this).attr('id')=='totalnichearea1_tcuhq'){
        $url= "subcategory_niche_user_listhq";
      }else{
        $url= "subcategory_niche_user_list";
      }

      
    var startdate=jQuery('#course_na_year_tcu').val();
    var functionalid=jQuery('#functionalrole_id_niche_tcu').val();
    var divisionid=jQuery('#division_id_niche_tcu').val();
    var stateid= jQuery('#state_id_niche_tcu').val();
    var designationid=jQuery('#designation_id_tcu').val();
  
    $('.nichetotaluser').DataTable().clear().destroy();
      var table = $('.nichetotaluser').DataTable( {
        "scrollX": true,
        "processing": true,
            "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
        lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
          dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
            "ajax":{
                     "url": $url,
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
                // { "data": "functional_role" },
                { "data": "office_name"},
                { "data": "division" },
                { "data": "total_courses" },
                { "data": "other_courses" }
                
        ],
        "order": [[1, 'asc']] 

        });
    //===========================================================================
    // Add event listener for opening and closing details
    $('.nichetotaluser tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
          format31tcf(row.child,startdate, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
    $(".totalnicheareauser").modal('show');
  //===========================================================================
  function format31tcf(callback, startdate,valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-user-courses";
        $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
            data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,startdate:startdate,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
            complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty Level</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="3" style="text-align:center;">No Record Found</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }
});

</script>
















<script type="text/javascript">
$(document).ready(function() {
var divisionID = "";
var functionalroleID="";
var stateID="";
var designationID="";
      
   $('.designation_ids_hq').on('change', function() {
        designationID = $(this).val();
      divisionID = $(".division_id_hq").val();
        functionalroleID = $(".functionalrole_id_hq").val();
      stateID = $(".state_id_hq").val();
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
      stateID=btoa(44);
      if(designationID==""){
        designationID="0";
      }else{
        designationID=designationID;
      }
        
            if(designationID) {
                $.ajax({
                    url: 'designation-ajax_dd/'+designationID+"/"+functionalroleID+"/"+stateID+"/"+divisionID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_hq"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_hq"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                            $('select[name="user_id_hq"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                        });
                        });

                    }
                });
            }else{
                $('select[name="user_id_hq"]').empty();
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
  
   $('.functionalrole_id_hq').on('change', function() {
     
     
       
        divisionID = $(".division_id_hq").val();
      functionalroleID = $(this).val();
      
        stateID = $(".state_id_hq").val();
    
     
      designationID = $(".designation_ids_hq").val();
     
      if(functionalroleID==""){
        functionalroleID="0";
        divisionID="0";
        designationID="0";
      }else{
        functionalroleID=functionalroleID;
        divisionID="0";
        designationID="0";
      }
     
        stateID=btoa(44);
    
      
        
            if(functionalroleID) {
                $.ajax({
                    url: 'functionalrole-ajax_dd/'+functionalroleID+"/"+divisionID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_hq"]').empty();
            $('select[name="division_id_hq"]').empty();
            $('select[name="designation_id_hq"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_hq"]');
            $("<option value=''>Select Division</option>").appendTo('select[name="division_id_hq"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_hq"]');
            $.each(data, function(stdkey1, stdValue1) {
              $.each(stdValue1, function(key, val1) {
                
                if(stdkey1=="nicdivision"){
                  $('select[name="division_id_hq"]').append('<option value="'+ val1.divid +'">'+ val1.department_name +'</option>');
                }if(stdkey1=="nicdesignation"){
                  $('select[name="designation_id_hq"]').append('<option value="'+ val1.did +'">'+ val1.designation +'</option>');
                }if(stdkey1=="users"){
                  
                  $('select[name="user_id_hq"]').append('<option value="'+ val1.id +'">'+ val1.first_name +'</option>');
                }
                              
                          });
                        

            });
          } 
              }); 
            }else{
                $('select[name="user_id_hq"]').empty();
        $('select[name="division_id_hq"]').empty();
        $('select[name="designation_id_hq"]').empty();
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
  
   $('.division_id_hq').on('change', function() {
        divisionID = $(this).val();
        
        functionalroleID = $(".functionalrole_id_hq").val();
      stateID = $(".state_id_hq_hq").val();
      designationID = $(".designation_ids_hq").val();
     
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
      stateID=btoa(44);
      
            if(divisionID) {
                $.ajax({
                    url: 'division-ajax_dd/'+divisionID+"/"+functionalroleID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_hq"]').empty();
            $('select[name="designation_id_hq"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_hq"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_hq"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                if(stdkey=="user"){
                  $('select[name="user_id_hq"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                }if(stdkey=="nicdesignation"){
                  $('select[name="designation_id_hq"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
                }
              });
                        });

                    }
                });
            }else{
                $('select[name="user_id_hq"]').empty();
        $('select[name="designation_id_hq"]').empty();
            }
        });
});
</script>
<!-- 
niche area filter -->


<script type="text/javascript">
$(document).ready(function() {
var divisionID = "";
var functionalroleID="";
var stateID="";
var designationID="";
      
   $('.designation_ids_nichehq').on('change', function() {
        designationID = $(this).val();
      divisionID = $(".division_id_nichehq").val();
        functionalroleID = $(".functionalrole_id_nichehq").val();
      stateID = btoa(44);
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
      stateID=btoa(44);
      if(designationID==""){
        designationID="0";
      }else{
        designationID=designationID;
      }
        
            if(designationID) {
                $.ajax({
                    url: 'designation-ajax_dd/'+designationID+"/"+functionalroleID+"/"+stateID+"/"+divisionID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_hq"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_hq"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                            $('select[name="user_id_hq"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                        });
                        });

                    }
                });
            }else{
                $('select[name="user_id_hq"]').empty();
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
  
   $('.functionalrole_id_nichehq').on('change', function() {

       
        divisionID = $(".division_id_nichehq").val();
      functionalroleID = $(this).val();
      
        stateID = btoa(44);
    
     
      designationID = $(".designation_ids_nichehq").val();
     
      if(functionalroleID==""){
        functionalroleID="0";
        divisionID="0";
        designationID="0";
      }else{
        functionalroleID=functionalroleID;
        divisionID="0";
        designationID="0";
      }
        stateID=btoa(44);
            if(functionalroleID) {
                $.ajax({
                    url: 'functionalrole-ajax_dd/'+functionalroleID+"/"+divisionID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                   
            $('select[name="division_id_nichehq"]').empty();
            $('select[name="designation_id_nichehq"]').empty();
                       
            $("<option value=''>Select Division</option>").appendTo('select[name="division_id_nichehq"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_nichehq"]');
            $.each(data, function(stdkey1, stdValue1) {
              $.each(stdValue1, function(key, val1) {
                
                if(stdkey1=="nicdivision"){
                  $('select[name="division_id_nichehq"]').append('<option value="'+ val1.divid +'">'+ val1.department_name +'</option>');
                }if(stdkey1=="nicdesignation"){
                  $('select[name="designation_id_nichehq"]').append('<option value="'+ val1.did +'">'+ val1.designation +'</option>');
                }
              
                              
                          });
                        

            });
          } 
              }); 
            }else{
               
        $('select[name="division_id_nichehq"]').empty();
        $('select[name="designation_id_nichehq"]').empty();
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
  
   $('.division_id_nichehq').on('change', function() {
        divisionID = $(this).val();
        
        functionalroleID = $(".functionalrole_id_nichehq").val();
      stateID = btoa(44);
      designationID = $(".designation_id_nichehq").val();
     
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
      stateID=btoa(44);
      
            if(divisionID) {
                $.ajax({
                    url: 'division-ajax_dd/'+divisionID+"/"+functionalroleID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                    
            $('select[name="designation_id_nichehq"]').empty();
                      
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_nichehq"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
              if(stdkey=="nicdesignation"){
                  $('select[name="designation_id_nichehq"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
                }
              });
                        });

                    }
                });
            }else{
             
        $('select[name="designation_id_nichehq"]').empty();
            }
        });
});
</script>

<!-- total courses hq -->

<script type="text/javascript">
$(document).ready(function() {
var divisionID = "";
var functionalroleID="";
var stateID="";
var designationID="";
      
   $('.designation_ids_nichehq').on('change', function() {
        designationID = $(this).val();
      divisionID = $(".division_id_nichehq").val();
        functionalroleID = $(".functionalrole_id_nichehq").val();
      stateID = btoa(44);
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
      stateID=btoa(44);
      if(designationID==""){
        designationID="0";
      }else{
        designationID=designationID;
      }
        
            if(designationID) {
                $.ajax({
                    url: 'designation-ajax_dd/'+designationID+"/"+functionalroleID+"/"+stateID+"/"+divisionID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_hq"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_hq"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                            $('select[name="user_id_hq"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                        });
                        });

                    }
                });
            }else{
                $('select[name="user_id_hq"]').empty();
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
  
   $('.functionalrole_id_nichehqcourse').on('change', function() {

       
        divisionID = $(".division_id_nichehqcourse").val();
      functionalroleID = $(this).val();
      
        stateID = btoa(44);
    
     
      designationID = $(".designation_ids_nichehqcourse").val();
     
      if(functionalroleID==""){
        functionalroleID="0";
        divisionID="0";
        designationID="0";
      }else{
        functionalroleID=functionalroleID;
        divisionID="0";
        designationID="0";
      }
        stateID=btoa(44);
            if(functionalroleID) {
                $.ajax({
                    url: 'functionalrole-ajax_dd/'+functionalroleID+"/"+divisionID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                   
            $('select[name="division_id_nichehqcourse"]').empty();
            $('select[name="designation_id_nichehqcourse"]').empty();
                       
            $("<option value=''>Select Division</option>").appendTo('select[name="division_id_nichehqcourse"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_nichehqcourse"]');
            $.each(data, function(stdkey1, stdValue1) {
              $.each(stdValue1, function(key, val1) {
                
                if(stdkey1=="nicdivision"){
                  $('select[name="division_id_nichehqcourse"]').append('<option value="'+ val1.divid +'">'+ val1.department_name +'</option>');
                }if(stdkey1=="nicdesignation"){
                  $('select[name="designation_id_nichehqcourse"]').append('<option value="'+ val1.did +'">'+ val1.designation +'</option>');
                }
              
                              
                          });
                        

            });
          } 
              }); 
            }else{
               
        $('select[name="division_id_nichehqcourse"]').empty();
        $('select[name="designation_id_nichehqcourse"]').empty();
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
  
   $('.division_id_nichehqcourse').on('change', function() {
        divisionID = $(this).val();
        
        functionalroleID = $(".functionalrole_id_nichehqcourse").val();
      stateID = btoa(44);
      designationID = $(".designation_id_nichehqcourse").val();
     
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
      stateID=btoa(44);
      
            if(divisionID) {
                $.ajax({
                    url: 'division-ajax_dd/'+divisionID+"/"+functionalroleID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                    
            $('select[name="designation_id_nichehqcourse"]').empty();
                      
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_nichehqcourse"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
              if(stdkey=="nicdesignation"){
                  $('select[name="designation_id_nichehqcourse"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
                }
              });
                        });

                    }
                });
            }else{
             
        $('select[name="designation_id_nichehqcourse"]').empty();
            }
        });
});
</script>



<!-- end total courses hq -->


<script type="text/javascript">
$(document).ready(function() {
var divisionID = "";
var functionalroleID="";
var stateID="";
var designationID="";
  
   $('.functionalrole_id_tot_userhq').on('change', function() {

       
        divisionID = $(".division_id_niche_tcu").val();
      functionalroleID = $(this).val();
      
        stateID = btoa(44);
    
     
      designationID = $(".designation_ids_niche_tcu").val();
     
      if(functionalroleID==""){
        functionalroleID="0";
        divisionID="0";
        designationID="0";
      }else{
        functionalroleID=functionalroleID;
        divisionID="0";
        designationID="0";
      }
        stateID=btoa(44);
            if(functionalroleID) {
                $.ajax({
                    url: 'functionalrole-ajax_dd/'+functionalroleID+"/"+divisionID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                   
            $('select[name="division_id_niche_tcu"]').empty();
            $('select[name="designation_id_niche_tcu"]').empty();
                       
            $("<option value=''>Select Division</option>").appendTo('select[name="division_id_niche_tcu"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche_tcu"]');
            $.each(data, function(stdkey1, stdValue1) {
              $.each(stdValue1, function(key, val1) {
                
                if(stdkey1=="nicdivision"){
                  $('select[name="division_id_niche_tcu"]').append('<option value="'+ val1.divid +'">'+ val1.department_name +'</option>');
                }if(stdkey1=="nicdesignation"){
                  $('select[name="designation_id_niche_tcu"]').append('<option value="'+ val1.did +'">'+ val1.designation +'</option>');
                }
              
                              
                          });
                        

            });
          } 
              }); 
            }else{
               
        $('select[name="division_id_niche_tcu"]').empty();
        $('select[name="designation_id_niche_tcu"]').empty();
            }
        });
});
</script>
<!-- state niche filter -->

<script type="text/javascript">
$(document).ready(function() {
var divisionID = "";
var functionalroleID="";
var stateID="";
var designationID="";
      
   $('.designation_idnichestate').on('change', function() {
        designationID = $(this).val();
      divisionID = $(".division_idnichestate").val();
        functionalroleID = $(".functionalrole_idnichestate").val();
      stateID = $(".state_idnichestate").val();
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
                    url: 'designation-ajax_dd/'+designationID+"/"+functionalroleID+"/"+stateID+"/"+divisionID,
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
  
   $('.state_idnichestate').on('change', function() {
     
        stateID = $(this).val();
      divisionID = $(".division_idnichestate").val();
        functionalroleID = $(".functionalrole_idnichestate").val();
      designationID = $(".designation_idnichestate").val();
        
      if(stateID==""){
        stateID="0";
        designationID="0";
        functionalroleID="0";
        divisionID="0";
      }else{
        stateID=stateID;
        designationID="0";
        functionalroleID="0";
        divisionID="0";
      }
      
            if(stateID) {
                $.ajax({
                    url: 'state-ajax_dd/'+stateID+"/"+functionalroleID+"/"+divisionID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
            $('select[name="user_id"]').empty();
            $('select[name="functionalrole_idnichestate"]').empty();
            $('select[name="division_idnichestate"]').empty();
            $('select[name="designation_idnichestate"]').empty();
            $("<option value=''>Select User</option>").appendTo('select[name="user_id"]');
            $("<option value=''>Select Functional Role</option>").appendTo('select[name="functionalrole_idnichestate"]');
            $("<option value=''>Select Division</option>").appendTo('select[name="division_idnichestate"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_idnichestate"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                if(stdkey=="user"){
                  $('select[name="user_id"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                }if(stdkey=="nicfunctionalrole"){
                  $('select[name="functionalrole_idnichestate"]').append('<option value="'+ val.id +'">'+ val.role_name +'</option>');
                }if(stdkey=="nicdivision"){
                  $('select[name="division_idnichestate"]').append('<option value="'+ val.id +'">'+ val.department_name +'</option>');
                }if(stdkey=="nicdesignation"){
                  $('select[name="designation_idnichestate"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
                }
                              
                          });
                        });

                    }
                });
            }else{
                $('select[name="user_id"]').empty();
        $('select[name="functionalrole_idnichestate"]').empty();
        $('select[name="division_idnichestate"]').empty();
        $('select[name="designation_idnichestate"]').empty();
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
  
   $('.functionalrole_idnichestate').on('change', function() {
     
       
        divisionID = $(".division_idnichestate").val();
      functionalroleID = $(this).val();
      
        stateID = $(".state_idnichestate").val();
    
     
      designationID = $(".designation_idnichestate").val();
     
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
                    url: 'functionalrole-ajax_dd/'+functionalroleID+"/"+divisionID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id"]').empty();
            $('select[name="division_idnichestate"]').empty();
            $('select[name="designation_idnichestate"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id"]');
            $("<option value=''>Select Division</option>").appendTo('select[name="division_idnichestate"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_idnichestate"]');
            $.each(data, function(stdkey1, stdValue1) {
              $.each(stdValue1, function(key, val1) {
                
                if(stdkey1=="nicdivision"){
                  $('select[name="division_idnichestate"]').append('<option value="'+ val1.divid +'">'+ val1.department_name +'</option>');
                }if(stdkey1=="nicdesignation"){
                  $('select[name="designation_idnichestate"]').append('<option value="'+ val1.did +'">'+ val1.designation +'</option>');
                }if(stdkey1=="users"){
                  
                  $('select[name="user_id"]').append('<option value="'+ val1.id +'">'+ val1.first_name +'</option>');
                }
                              
                          });
                        

            });
          } 
              }); 
            }else{
                $('select[name="user_id"]').empty();
        $('select[name="division_idnichestate"]').empty();
        $('select[name="designation_idnichestate"]').empty();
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
  
   $('.division_idnichestate').on('change', function() {
        divisionID = $(this).val();
        
        functionalroleID = $(".functionalrole_idnichestate").val();
      stateID = $(".state_idnichestate").val();
      designationID = $(".designation_idnichestate").val();
     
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
                    url: 'division-ajax_dd/'+divisionID+"/"+functionalroleID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id"]').empty();
            $('select[name="designation_idnichestate"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_idnichestate"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                if(stdkey=="user"){
                  $('select[name="user_id"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                }if(stdkey=="nicdesignation"){
                  $('select[name="designation_idnichestate"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
                }
              });
                        });

                    }
                });
            }else{
                $('select[name="user_id"]').empty();
        $('select[name="designation_idnichestate"]').empty();
            }
        });
});
</script>

<!-- state tcu -->




<script type="text/javascript">
$(document).ready(function() {
var divisionID = "";
var functionalroleID="";
var stateID="";
var designationID="";
      
   $('.designation_ids_niche_tcustate').on('change', function() {
        designationID = $(this).val();
      divisionID = $(".division_id_niche_tcustate").val();
        functionalroleID = $(".functionalrole_id_niche_tcustate").val();
      stateID = $(".state_id_niche_tcustate").val();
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
                    url: 'designation-ajax_dd/'+designationID+"/"+functionalroleID+"/"+stateID+"/"+divisionID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_niche_tcustate"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tcustate"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                            $('select[name="user_id_niche_tcustate"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                        });
                        });

                    }
                });
            }else{
                $('select[name="user_id_niche_tcustate"]').empty();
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
  
   $('.state_id_niche_tcustate').on('change', function() {
     
        stateID = $(this).val();
      divisionID = $(".division_id_niche_tcustate").val();
        functionalroleID = $(".functionalrole_id_niche_tcustate").val();
      designationID = $(".designation_ids_niche_tcustate").val();
        
      if(stateID==""){
        stateID="0";
        designationID="0";
        functionalroleID="0";
        divisionID="0";
      }else{
        stateID=stateID;
        designationID="0";
        functionalroleID="0";
        divisionID="0";
      }
      
            if(stateID) {
                $.ajax({
                    url: 'state-ajax_dd/'+stateID+"/"+functionalroleID+"/"+divisionID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
            $('select[name="user_id_niche_tcustate"]').empty();
            $('select[name="functionalrole_id_niche_tcustate"]').empty();
            $('select[name="division_id_niche_tcustate"]').empty();
            $('select[name="designation_id_niche_tcustate"]').empty();
            $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tcustate"]');
            $("<option value=''>Select Functional Role</option>").appendTo('select[name="functionalrole_id_niche_tcustate"]');
            $("<option value=''>Select Division</option>").appendTo('select[name="division_id_niche_tcustate"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche_tcustate"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                if(stdkey=="user"){
                  $('select[name="user_id_niche_tcustate"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                }if(stdkey=="nicfunctionalrole"){
                  $('select[name="functionalrole_id_niche_tcustate"]').append('<option value="'+ val.id +'">'+ val.role_name +'</option>');
                }if(stdkey=="nicdivision"){
                  $('select[name="division_id_niche_tcustate"]').append('<option value="'+ val.id +'">'+ val.department_name +'</option>');
                }if(stdkey=="nicdesignation"){
                  $('select[name="designation_id_niche_tcustate"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
                }
                              
                          });
                        });

                    }
                });
            }else{
                $('select[name="user_id_niche_tcustate"]').empty();
        $('select[name="functionalrole_id_niche_tcustate"]').empty();
        $('select[name="division_id_niche_tcustate"]').empty();
        $('select[name="designation_id_niche_tcustate"]').empty();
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
  
   $('.functionalrole_id_niche_tcustate').on('change', function() {
     
       
        divisionID = $(".division_id_niche_tcu").val();
      functionalroleID = $(this).val();
      
        stateID = $(".state_id_niche_tcustate").val();
    
     
      designationID = $(".designation_ids_niche_tcustate").val();
     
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
                    url: 'functionalrole-ajax_dd/'+functionalroleID+"/"+divisionID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_niche_tcustate"]').empty();
            $('select[name="division_id_niche_tcustate"]').empty();
            $('select[name="designation_id_niche_tcustate"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tcustate"]');
            $("<option value=''>Select Division</option>").appendTo('select[name="division_id_niche_tcustate"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche_tcustate"]');
            $.each(data, function(stdkey1, stdValue1) {
              $.each(stdValue1, function(key, val1) {
                
                if(stdkey1=="nicdivision"){
                  $('select[name="division_id_niche_tcustate"]').append('<option value="'+ val1.divid +'">'+ val1.department_name +'</option>');
                }if(stdkey1=="nicdesignation"){
                  $('select[name="designation_id_niche_tcustate"]').append('<option value="'+ val1.did +'">'+ val1.designation +'</option>');
                }if(stdkey1=="users"){
                  
                  $('select[name="user_id_niche_tcustate"]').append('<option value="'+ val1.id +'">'+ val1.first_name +'</option>');
                }
                              
                          });
                        

            });
          } 
              }); 
            }else{
                $('select[name="user_id_niche_tcustate"]').empty();
        $('select[name="division_id_niche_tcustate"]').empty();
        $('select[name="designation_id_niche_tcustate"]').empty();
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
  
   $('.division_id_niche_tcustate').on('change', function() {
        divisionID = $(this).val();
        
        functionalroleID = $(".functionalrole_id_niche_tcustate").val();
      stateID = $(".state_id_niche_tcustate").val();
      designationID = $(".designation_ids_niche_tcustate").val();
     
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
                    url: 'division-ajax_dd/'+divisionID+"/"+functionalroleID+"/"+stateID+"/"+designationID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                       $('select[name="user_id_niche_tcustate"]').empty();
            $('select[name="designation_id_niche_tcustate"]').empty();
                         $("<option value=''>Select User</option>").appendTo('select[name="user_id_niche_tcustate"]');
            $("<option value=''>Select Designation</option>").appendTo('select[name="designation_id_niche_tcustate"]');
            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                if(stdkey=="user"){
                  $('select[name="user_id_niche_tcustate"]').append('<option value="'+ val.id +'">'+ val.first_name +'</option>');
                }if(stdkey=="nicdesignation"){
                  $('select[name="designation_id_niche_tcustate"]').append('<option value="'+ val.id +'">'+ val.designation +'</option>');
                }
              });
                        });

                    }
                });
            }else{
                $('select[name="user_id_niche_tcustate"]').empty();
        $('select[name="designation_id_niche_tcustate"]').empty();
            }
        });
});
</script>



<script>
    
jQuery(".btn.btn-danger.sfilter").click(function(){
  //alert($('#activeusser').attr('id'));

    if($(this).attr('id')=='sactiveusser'){
        $url= "dashboard_get-dashboard-activeuser-data-state";
      }else{
        $url= "dashboard_get-dashboard-totaluser-data-state";
      }
    var startdate=jQuery('#course_year').val();
   
    var functionalid=jQuery('#sfunctionalrole_id').val();
    var divisionid=jQuery('#sdivision_id').val();
    var stateid= jQuery('#sstate_id').val();
    // alert(stateid);
    var designationid=jQuery('#sdesignation_id').val();
    var userid=jQuery('#suser_id').val();
   
    $('.sactiveuser').DataTable().clear().destroy();
    var table = $('.sactiveuser').DataTable( {
    "scrollX": true,
    "processing": true,
        "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
        lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
      dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
    "ajax":{
                     "url": $url,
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
        { "data": "state" },
                { "data": "fullname" },
                { "data": "designation" },
                { "data": "functional_role" },
                { "data": "division" },
                { "data": "total_courses" },
        { "data": "attendend" }
        ],
        "order": [[1, 'asc']]
    
    } );
    $('.sactiveuser tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
    var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
             formatstotuser(row.child, val,functionalid,divisionid,stateid,designationid,userid,startdate);
            tr.addClass('shown');
        }
    
    } );
    $(".sTotaluserModal").modal('show');
    

    function formatstotuser(callback, valued,functionalid,divisionid,stateid,designationid,userid,startdate) {
        
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-user-courses";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,id:valued,_token:"{{csrf_token()}}" },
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
                tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            var thead = '',  tbody = '';
            
            thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Duration</th><th>State</th><th>Venue</th><tr>';
              
              if(data2.data2.length>0){
              $.each(data2.data2, function (i, d) {
                tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tduration + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="8" style="text-align:center;">No Record Found</td></tr>';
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




<!-- training niche area -->


<script>
var url_route = "";
var startdate='{{  base64_encode($startdate) }}';
var enddate='{{ $enddate }}';
var functionalid='{{ base64_encode($functionalroleid) }}';
var divisionid='{{ base64_encode($divisionid) }}';
var stateid='{{ base64_encode($stateid) }}';
var designationid='{{ base64_encode($designationid) }}';
var userid='{{ base64_encode($userid) }}';
var track_id;
var ctr =1;

  $(".dg_dashboard_niche_total_trng").on("click",function(){

    if($('#livecollapseOne1').attr('data-area')==3){
      $('#niche_state_tr_id option').each(function() {
        if ( $(this).val() == 'NDQ=' ) {
            $(this).remove();
        }
      });
    }
    if($('#livecollapseOne1').attr('data-area')==1){
      $('#niche_state_tr_id option').each(function() {
        if($(this).val()!='NDQ='){
          ctr=0;
         
        }if($(this).val()=='NDQ='){
          ctr = 1;
          return false;
        }
      });
      if(ctr==0){
        $("<option value='NDQ='>Delhi HQ</option>").appendTo('.niche_state_tr_id')
      }
    }
    

    if($('#livecollapseOne1').attr('data-area')==2){
      $("#niche_state_tr_id").css("display", "none");
    }else{
      $("#niche_state_tr_id").css("display", "block");
    }


        $("#niche_state_tr_id").val("");
        $("#niche_vertical_id").val("all");
        $("#niche_training_year").val("{{base64_encode(2021)}}");


        var val=$(this).text();
        $("#nichecoursetitletrngpan").text(val);
        url_route=$(this).attr("data-url");
    
        startdate='{{ base64_encode($startdate) }}';
        enddate='{{ $enddate }}';
        functionalid='{{ base64_encode($functionalroleid) }}';
        divisionid='{{ base64_encode($divisionid) }}';
        stateid='{{ base64_encode($stateid)}}';
        designationid='{{ base64_encode($designationid) }}';
        userid='{{ base64_encode($userid) }}';
        
    $('.nichetrngpan').DataTable().destroy();
    track_id=$(this).attr("data-url2");
    
    table = $('.nichetrngpan').DataTable( {  
    "scrollX": true,
    "processing": true,
    "language": {
          "emptyTable": "No Courses Found",
         
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
        },
        lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
      dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
      "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
          
          "data":{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,_token:"{{csrf_token()}}" }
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
              { "data": "categories" },
              { "data": "title" },
              { "data": "training_for" },
              { "data": "level" },
              { "data": "fyear" },
              { "data": "duration" },
              { "data": "Total_Nominated" },
              { "data": "resstate" },
              { "data": "state" },
              { "data": "address" }
      ],
      "order": [[1, 'asc']]
    
    });
    
    

  //===========================================================================
  // Add event listener for opening and closing details
    $('.nichetrngpan tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
      // Open this row
             formatnichecourse(row.child,startdate, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
    $(".totalnicheareatrngpan").modal('show');
  //===========================================================================
  function formatnichecourse(callback,startdate, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-crt-user";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,startdate:startdate,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                //thead += '<tr><th>Name</th><th>Emp. Code</th><th>Division</th><th>Functional Role</th><th>Designation</th><th>State</th><tr>';
                thead += '<tr><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
              //}
              if(data.recordsTotal>0){
                $.each(data.data, function (i, d) {
                  tbody += '<tr><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
                  
                });
                }else{
                  tbody += '<tr><td colspan="6" style="text-align:center;">No Record Found</td></tr>';
                } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }
      });


</script>
<script>
var url_route = "";
var enddate='{{ $enddate }}';
var functionalid='{{ base64_encode($functionalroleid) }}';
var divisionid='{{ base64_encode($divisionid) }}';
var designationid='{{ base64_encode($designationid) }}';
var userid='{{ base64_encode($userid) }}';
var track_id;
var stateid;
var vertical;
var startdate;

  $("#totalnichearea_trngpan").click(function(){

    

  var stateid = $("#niche_state_tr_id").val();
  var vertical = $("#niche_vertical_id").val();

  var startdate = $("#niche_training_year").val();

  if($('#livecollapseOne1').attr('data-area')==1){
      url_route= "{{route('admin.subcategory_niche_courses_list_trng.get_data')}}";
    }if($('#livecollapseOne1').attr('data-area')==2){
      url_route="{{route('admin.hqsubcategory_niche_courses_list_trng.get_data')}}";
    }if($('#livecollapseOne1').attr('data-area')==3){
      url_route="{{route('admin.subcategory_niche_courses_list_trngstate.get_data')}}";
    }

        enddate='{{ $enddate }}';
        functionalid='{{ base64_encode($functionalroleid) }}';
        divisionid='{{ base64_encode($divisionid) }}';
        
        designationid='{{ base64_encode($designationid) }}';
        userid='{{ base64_encode($userid) }}';
        
    $('.nichetrngpan').DataTable().destroy();
    track_id=$(this).attr("data-url2");
    
    table = $('.nichetrngpan').DataTable( {  
    "scrollX": true,
    "processing": true,
    "language": {
          "emptyTable": "No Courses Found",
         
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
        },
        lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
      dom: 'lBfrtip',
        buttons: [
            'excel', 'pdf'
        ],
      "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
          
          "data":{ track_id:track_id,vertical:vertical,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,_token:"{{csrf_token()}}" }
                   },
        
          "columns": [
              {
          "target":     '0',
          "className":      'details-control' ,
          "orderable":      false,
          "data":           null,
          "createdCell":  function (td, cellData, rowData, row, col) {
                  $(td).attr('data_id', rowData.id); 
                  $(td).attr('data_state', stateid); 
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
              { "data": "resstate" },
              { "data": "state" },
              { "data": "address" }
      ],
      "order": [[1, 'asc']]
    
    });
    
    

  //===========================================================================
  // Add event listener for opening and closing details
    $('.nichetrngpan tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
        var stateid=$(this).attr("data_state");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
      // Open this row
             formatnichecourse(row.child,startdate, val,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
    $(".totalnicheareatrngpan").modal('show');
  //===========================================================================
  function formatnichecourse(callback,startdate, valued,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-crt-user";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ track_id:track_id,startdate:startdate,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                //thead += '<tr><th>Name</th><th>Emp. Code</th><th>Division</th><th>Functional Role</th><th>Designation</th><th>State</th><tr>';
                thead += '<tr><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
              //}
              if(data.recordsTotal>0){
                $.each(data.data, function (i, d) {
                  tbody += '<tr><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
                  
                });
                }else{
                  tbody += '<tr><td colspan="6" style="text-align:center;">No Record Found</td></tr>';
                } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
        }
      });


</script>







<!-- end training niche area -->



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

    $(".dg_dashboard_niche_total_user_trng").click(function(){

      var id=$(this).attr('id');

    $("#totalnicheareatrng_tcuhq").css("display", "none");
    $("#totalnicheareatrng_tcu").css("display", "block");
    $("#funcdivtrng").css("display", "none");
    $("#statedivtrng").css("display", "block");
    $("#statefundivtrng").css("display", "block");
     if(id=="hqnichetrnguser"){
      $("#totalnicheareatrng_tcuhq").css("display", "block");
    $("#totalnicheareatrng_tcu").css("display", "none");
    $("#funcdivtrng").css("display", "block");
    $("#statedivtrng").css("display", "none");
    $("#statefundivtrng").css("display", "none");
   
     }
   
  $("#state_id_niche_tcu1").val("");
  $("#functionalrole_id_niche_tcu1").val("");
  $("#functionalrole_id_tot_userhq1").val("");
  $("#division_id_niche_tcu1").val("");
  $("#designation_id_tcu1").val("");
  $("#course_na_year_tcu1").val("2021");



      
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
        
        $('.nichetotalusertrngpan').DataTable().clear().destroy();
      var table = $('.nichetotalusertrngpan').DataTable( {
        "scrollX": true,
        "processing": true,
        "language": {
          "emptyTable": "No Courses Found",
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
        lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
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
                // { "data": "functional_role" },
                { "data": "office_name"},
                { "data": "division" },
                { "data": "total_courses" }
               
        ],
        "order": [[1, 'asc']] 

        });
    //===========================================================================
    // Add event listener for opening and closing details
    $('.nichetotalusertrngpan tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
      var val=$(this).attr("data_id");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
          formatnichetrngpan(row.child, val,startdate,track_id,functionalid,divisionid,stateid,designationid,userid);
            tr.addClass('shown');
        }
    });
    $(".totalnicheareausertrngpan").modal('show');
  //===========================================================================
  function formatnichetrngpan(callback, valued,startdate,track_id,functionalid,divisionid,stateid,designationid,userid) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-user-trng";
        $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
            data:{ track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,startdate:startdate,_token:"{{csrf_token()}}" },
            complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {

                
                thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Participation</th><th>Duration</th><th>State</th><th>Venue</th><tr>';


                //thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.vertical + '</td><td>' + d.title + '</td><td>' + d.participation + '</td><td>' + d.duration + '</td><td>' + d.state + '</td><td>' + d.venue + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="3" style="text-align:center;">No Record Found</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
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

function detailsFunctionniche(element){ 
  
  var val = element.getAttribute("data_id");
    var functionalrole_id = $(element).attr("data-functionalrole_id");    
    var division_id = $(element).attr("data-division_id");
    var state_id = $(element).attr("data-state_id");
    var designation_id = $(element).attr("data-designation_id");
    var userid = $(element).attr("data-userid");
    var startdate = $(element).attr("data-startdate");



    $('.nichecoursesdetails').DataTable().destroy();
    
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/get-dashboard-niche-courses";
    $(".nicheareacourses").modal('show') //shift it below after fixing
    table = $('.nichecoursesdetails').DataTable( {
        columnDefs: [
        { width: '10%', targets: 0 }
        ],
        fixedColumns: true,
        "scrollX": true,
        "processing": true,
        "language": {
          "emptyTable": "No Courses Found",
         
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
        },
        buttons: [
        'excel', 'pdf'
        ],
        "ajax":{
                "url": url_route,
                "dataType": "json",
                "type": "POST",
                "data":{ startdate:startdate,functionalrole_id:functionalrole_id,division_id:division_id,state_id:state_id,division_id:division_id,designation_id:designation_id,userid:userid,id:val,_token:"{{csrf_token()}}" }
            },
            "columns": [
                        { "data": "sno" },
                        { "data": "title" },
                        { "data": "difficulty" },
                        { "data": "participants" },
            ],
    });
    ;
}



function detailsFunctionnichestate(element){ 
  
  var val = element.getAttribute("data_id");
    var functionalrole_id = $(element).attr("data-functionalrole_id");    
    var division_id = $(element).attr("data-division_id");
    var state_id = $(element).attr("data-state_id");
    var designation_id = $(element).attr("data-designation_id");
    var userid = $(element).attr("data-userid");
    var startdate = $(element).attr("data-startdate");



    $('.nichecoursesdetails').DataTable().destroy();
    
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/get-dashboard-niche-coursesstate";
    $(".nicheareacourses").modal('show') //shift it below after fixing
    table = $('.nichecoursesdetails').DataTable( {
        columnDefs: [
        { width: '10%', targets: 0 }
        ],
        fixedColumns: true,
        "scrollX": true,
        "processing": true,
        "language": {
          "emptyTable": "No Record Found",
         
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
        },
        buttons: [
        'excel', 'pdf'
        ],
        "ajax":{
                "url": url_route,
                "dataType": "json",
                "type": "POST",
                "data":{ startdate:startdate,functionalrole_id:functionalrole_id,division_id:division_id,state_id:state_id,division_id:division_id,designation_id:designation_id,userid:userid,id:val,_token:"{{csrf_token()}}" }
            },
            "columns": [
                        { "data": "sno" },
                        { "data": "title" },
                        { "data": "difficulty" },
                        { "data": "participants" },
            ],
    });
    ;
}



function detailsFunctionnichehq(element){ 
  
  var val = element.getAttribute("data_id");
    var functionalrole_id = $(element).attr("data-functionalrole_id");    
    var division_id = $(element).attr("data-division_id");
    var state_id = $(element).attr("data-state_id");
    var designation_id = $(element).attr("data-designation_id");
    var userid = $(element).attr("data-userid");
    var startdate = $(element).attr("data-startdate");



    $('.nichecoursesdetails').DataTable().destroy();
    
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/get-dashboard-niche-coursehq";
    $(".nicheareacourses").modal('show') //shift it below after fixing
    table = $('.nichecoursesdetails').DataTable( {
        columnDefs: [
        { width: '10%', targets: 0 }
        ],
        fixedColumns: true,
        "scrollX": true,
        "processing": true,
        "language": {
          "emptyTable": "No Record Found",
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
        },
        buttons: [
        'excel', 'pdf'
        ],
        "ajax":{
                "url": url_route,
                "dataType": "json",
                "type": "POST",
                "data":{ startdate:startdate,functionalrole_id:functionalrole_id,division_id:division_id,state_id:state_id,division_id:division_id,designation_id:designation_id,userid:userid,id:val,_token:"{{csrf_token()}}" }
            },
            "columns": [
                        { "data": "sno" },
                        { "data": "title" },
                        { "data": "difficulty" },
                        { "data": "participants" },
            ],
    });
    ;
}
</script>
<script>
$(document).ready(function(){
  $.ajax({                                                          //---------First Time Run
                    url: "month",
                    type: "GET",
                    dataType: "JSON",
                    success:function(data) {
                      
            $.each(data, function(keys,arr){
                              $('.top_months').append('<option value="'+ arr+'">'+ keys+'</option>');
                        });
                    }

                });
});
$.ajax({                                                          //---------First Time Run
                    url: "trainingYear-ajax_dd/{{base64_encode('2021')}}/{{base64_encode('all')}}/MQ==/"+training_type+'/'+area,
                    type: "GET",
                    dataType: "JSON",
                    success:function(data) {
                      
            $.each(data, function(keys,arr){
                              $('.vertical_id1').append('<option value="'+ arr.id+'">'+ arr.name+'</option>');
                        });
                    }

                });
$.ajax({                                                          //---------First Time Run
                    url: "trainingYear-ajax_dd/{{base64_encode('2021')}}/{{base64_encode('all')}}/Mg==/"+training_type+'/'+area,
                    type: "GET",
                    dataType: "JSON",
                    success:function(data) {
                      
            $.each(data, function(keys,arr){
                              $('.vertical_id2').append('<option value="'+ arr.id+'">'+ arr.name+'</option>');
                              
                        });
                    }

                });
  
</script>

<script>
$('#topperformer1').on('click',function(){

        var url_route='dashboard_dashboard_topperformers'

        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
        var functionalid='{{ base64_encode($functionalroleid) }}';
        var divisionid='{{ base64_encode($divisionid) }}';
        var stateid='{{ base64_encode($stateid) }}';
        var designationid='{{ base64_encode($designationid) }}';
        var userid='{{ base64_encode($userid) }}';
        var month = $("#top_months1").val();
        
        var track_id=$(this).attr("data-url2");

        $('.performerexample1').DataTable().destroy();

   
      

      function performerformat(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid,month) {
        
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-performeruser-courses-list";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ month:month,track_id:track_id,id:valued,year:startdate,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            // var data2 = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Category</th><th>Title</th><th>Difficulty Level</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.categories + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="4" style="text-align:center;">No Record Found</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            // var thead = '',  tbody = '';
            
            // thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
              
            //   if(data2.data2.length>0){
            //   $.each(data2.data2, function (i, d) {
            //     tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
            //   });
            //   }else{
            //     tbody += '<tr><td colspan="11" style="text-align:center;">No Record Found</td></tr>';
            //   }
            // var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            
            // //callback($(tab+''+tab1)).show();
            callback($(tab)).show();
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
      }
      
      var table = $('.performerexample1').DataTable({
          "scrollX": true,
           "processing": true,
            "language": {
              // "processing": '<h3><b>Processing...</b></h3>'
              "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
              
            },
           lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
          dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
                "ajax":{
                        "url": url_route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ month:month,track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                      },
            "columns": [
                {
                    "target":     '0',
            "className":      'details-control' ,
            "orderable":      false,
                    "data":           null,
            'createdCell':  function (td, cellData, rowData, row, col) {
                    $(td).attr('data_id', rowData.id);
                    $(td).attr('data_month', month);  
                },
                    "defaultContent": ''
                },
          
            { "data": "sno" },
            { "data": "state" },
                    { "data": "fullname" },
                    { "data": "designation" },
                    { "data": "functional_role" },
                    
                    { "data": "total_courses" },
            
                    
            ],
            "order": [[1, 'asc']]
      });
        // Add event listener for opening and closing details
        $('.performerexample1 tbody').off().on('click', 'td.details-control', function () {
            var tr = $(this).closest('tr');
            var row = table.row(tr);
            var val=$(this).attr("data_id");
            var month = $(this).attr("data_month");
            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }else{
          
                performerformat(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid,month);
                tr.addClass('shown');
            }
        });
   
    
    } );   
</script>
<script>
$('#topperformer2').on('click',function(){

        var url_route='dashboard_dashboard_topperformers'

        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
        var functionalid='{{ base64_encode($functionalroleid) }}';
        var divisionid='{{ base64_encode($divisionid) }}';
        var stateid='{{ base64_encode($stateid) }}';
        var designationid='{{ base64_encode($designationid) }}';
        var userid='{{ base64_encode($userid) }}';
        var month = $("#top_months2").val();
        
        var track_id=$(this).attr("data-url2");

        $('.performerexample2').DataTable().destroy();

   
      

      function performerformat(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid,month) {
    
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-performeruser-courses-list";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ month:month,track_id:track_id,id:valued,year:startdate,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            // var data2 = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Category</th><th>Title</th><th>Difficulty Level</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.categories + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="4" style="text-align:center;">No Record Found</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            // var thead = '',  tbody = '';
            
            // thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
              
            //   if(data2.data2.length>0){
            //   $.each(data2.data2, function (i, d) {
            //     tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
            //   });
            //   }else{
            //     tbody += '<tr><td colspan="11" style="text-align:center;">No Record Found</td></tr>';
            //   }
            // var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            
            // callback($(tab+''+tab1)).show();
             callback($(tab)).show();
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
      }
      
      var table = $('.performerexample2').DataTable({
          "scrollX": true,
           "processing": true,
            "language": {
              // "processing": '<h3><b>Processing...</b></h3>'
              "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
              
            },
           lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
          dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
                "ajax":{
                        "url": url_route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ month:month,track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                      },
            "columns": [
                {
                    "target":     '0',
            "className":      'details-control' ,
            "orderable":      false,
                    "data":           null,
            'createdCell':  function (td, cellData, rowData, row, col) {
                    $(td).attr('data_id', rowData.id);
                    $(td).attr('data_month', month);  
                },
                    "defaultContent": ''
                },
          
            { "data": "sno" },
            { "data": "state" },
                    { "data": "fullname" },
                    { "data": "designation" },
                    { "data": "functional_role" },
                    
                    { "data": "total_courses" },
            
                    
            ],
            "order": [[1, 'asc']]
      });
        // Add event listener for opening and closing details
        $('.performerexample2 tbody').off().on('click', 'td.details-control', function () {
            var tr = $(this).closest('tr');
            var row = table.row(tr);
            var val=$(this).attr("data_id");
            var month = $(this).attr("data_month");

        
            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }else{
          
                performerformat(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid,month);
                tr.addClass('shown');
            }
        });
   
    
    } );   
</script>
<script>
$('#stopperformer1').on('click',function(){

        var url_route='state_dashboard_dashboard_topperformers'

        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
        var functionalid='{{ base64_encode($functionalroleid) }}';
        var divisionid='{{ base64_encode($divisionid) }}';
        var stateid='{{ base64_encode($stateid) }}';
        var designationid='{{ base64_encode($designationid) }}';
        var userid='{{ base64_encode($userid) }}';
        var month = $("#stop_months1").val();
        
        var track_id=$(this).attr("data-url2");

        $('.sperformerexample1').DataTable().destroy();

   
      

      function performerformat(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid,month) {
    
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-performeruser-courses-list";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ month:month,track_id:track_id,id:valued,year:startdate,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            // var data2 = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Category</th><th>Title</th><th>Difficulty Level</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.categories + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="4" style="text-align:center;">No Record Found</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            // var thead = '',  tbody = '';
            
            // thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
              
            //   if(data2.data2.length>0){
            //   $.each(data2.data2, function (i, d) {
            //     tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
            //   });
            //   }else{
            //     tbody += '<tr><td colspan="11" style="text-align:center;">No Record Found</td></tr>';
            //   }
            // var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            
            // callback($(tab+''+tab1)).show();
             callback($(tab)).show();
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
      }
      
      var table = $('.sperformerexample1').DataTable({
          "scrollX": true,
           "processing": true,
            "language": {
              // "processing": '<h3><b>Processing...</b></h3>'
              "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
              
            },
           lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
          dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
                "ajax":{
                        "url": url_route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ month:month,track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                      },
            "columns": [
                {
                    "target":     '0',
            "className":      'details-control' ,
            "orderable":      false,
                    "data":           null,
            'createdCell':  function (td, cellData, rowData, row, col) {
                    $(td).attr('data_id', rowData.id);
                    $(td).attr('data_month', month);  
                },
                    "defaultContent": ''
                },
          
            { "data": "sno" },
            { "data": "state" },
                    { "data": "fullname" },
                    { "data": "designation" },
                    { "data": "functional_role" },
                    
                    { "data": "total_courses" },
            
                    
            ],
            "order": [[1, 'asc']]
      });
        // Add event listener for opening and closing details
        $('.sperformerexample1 tbody').off().on('click', 'td.details-control', function () {
            var tr = $(this).closest('tr');
            var row = table.row(tr);
            var val=$(this).attr("data_id");
            var month = $(this).attr("data_month");

            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }else{
          
                performerformat(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid,month);
                tr.addClass('shown');
            }
        });
    } );   
</script>
<script>
$('#stopperformer2').on('click',function(){

        var url_route='state_dashboard_dashboard_topperformers'

        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
        var functionalid='{{ base64_encode($functionalroleid) }}';
        var divisionid='{{ base64_encode($divisionid) }}';
        var stateid='{{ base64_encode($stateid) }}';
        var designationid='{{ base64_encode($designationid) }}';
        var userid='{{ base64_encode($userid) }}';
        var month = $("#stop_months2").val();
        
        var track_id=$(this).attr("data-url2");

        $('.sperformerexample2').DataTable().destroy();

   
      

      function performerformat(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid,month) {
    
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-performeruser-courses-list";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ month:month,track_id:track_id,id:valued,year:startdate,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            // var data2 = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Category</th><th>Title</th><th>Difficulty Level</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.categories + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="4" style="text-align:center;">No Record Found</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            // var thead = '',  tbody = '';
            
            // thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
              
            //   if(data2.data2.length>0){
            //   $.each(data2.data2, function (i, d) {
            //     tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
            //   });
            //   }else{
            //     tbody += '<tr><td colspan="11" style="text-align:center;">No Record Found</td></tr>';
            //   }
            // var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            
            // callback($(tab+''+tab1)).show();
             callback($(tab)).show();
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
      }
      
      var table = $('.sperformerexample2').DataTable({
          "scrollX": true,
           "processing": true,
            "language": {
              // "processing": '<h3><b>Processing...</b></h3>'
              "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
              
            },
           lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
          dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
                "ajax":{
                        "url": url_route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ month:month,track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                      },
            "columns": [
                {
                    "target":     '0',
            "className":      'details-control' ,
            "orderable":      false,
                    "data":           null,
            'createdCell':  function (td, cellData, rowData, row, col) {
                    $(td).attr('data_id', rowData.id);
                    $(td).attr('data_month', month);  
                },
                    "defaultContent": ''
                },
          
            { "data": "sno" },
            { "data": "state" },
                    { "data": "fullname" },
                    { "data": "designation" },
                    { "data": "functional_role" },
                    
                    { "data": "total_courses" },
            
                    
            ],
            "order": [[1, 'asc']]
      });
        // Add event listener for opening and closing details
        $('.sperformerexample2 tbody').off().on('click', 'td.details-control', function () {
            var tr = $(this).closest('tr');
            var row = table.row(tr);
            var val=$(this).attr("data_id");
            var month = $(this).attr("data_month");

            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }else{
          
                performerformat(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid,month);
                tr.addClass('shown');
            }
        });
    } );   
</script>
<script>
$('#hqtopperformer1').on('click',function(){

        var url_route='dashboard_dashboard_hq_topperformers'

        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
        var functionalid='{{ base64_encode($functionalroleid) }}';
        var divisionid='{{ base64_encode($divisionid) }}';
        var stateid='{{ base64_encode($stateid) }}';
        var designationid='{{ base64_encode($designationid) }}';
        var userid='{{ base64_encode($userid) }}';
        var month = $("#hqtop_months1").val();
        
        var track_id=$(this).attr("data-url2");

        $('.hqperformerexample1').DataTable().destroy();

   
      

      function performerformat(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid,month) {
    
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-performeruser-courses-list";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ month:month,track_id:track_id,id:valued,year:startdate,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            // var data2 = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Category</th><th>Title</th><th>Difficulty Level</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.categories + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="4" style="text-align:center;">No Record Found</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            // var thead = '',  tbody = '';
            
            // thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
              
            //   if(data2.data2.length>0){
            //   $.each(data2.data2, function (i, d) {
            //     tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
            //   });
            //   }else{
            //     tbody += '<tr><td colspan="11" style="text-align:center;">No Record Found</td></tr>';
            //   }
            // var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            
            // callback($(tab+''+tab1)).show();
             callback($(tab)).show();
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
      }
      
      var table = $('.hqperformerexample1').DataTable({
          "scrollX": true,
           "processing": true,
            "language": {
              // "processing": '<h3><b>Processing...</b></h3>'
              "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
              
            },
           lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
          dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
                "ajax":{
                        "url": url_route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ month:month,track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                      },
            "columns": [
                {
                    "target":     '0',
            "className":      'details-control' ,
            "orderable":      false,
                    "data":           null,
            'createdCell':  function (td, cellData, rowData, row, col) {
                    $(td).attr('data_id', rowData.id);
                    $(td).attr('data_month', month);  
                },
                    "defaultContent": ''
                },
          
                    { "data": "sno" },
                    //{ "data": "state" },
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
        $('.hqperformerexample1 tbody').off().on('click', 'td.details-control', function () {
            var tr = $(this).closest('tr');
            var row = table.row(tr);
            var val=$(this).attr("data_id");
            var month = $(this).attr("data_month");

            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }else{
          
                performerformat(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid,month);
                tr.addClass('shown');
            }
        });
    } );   
</script>
<script>
$('#hqtopperformer2').on('click',function(){

        var url_route='dashboard_dashboard_hq_topperformers'

        var startdate='{{ $startdate }}';
        var enddate='{{ $enddate }}';
        var functionalid='{{ base64_encode($functionalroleid) }}';
        var divisionid='{{ base64_encode($divisionid) }}';
        var stateid='{{ base64_encode($stateid) }}';
        var designationid='{{ base64_encode($designationid) }}';
        var userid='{{ base64_encode($userid) }}';
        var month = $("#hqtop_months2").val();
        
        var track_id=$(this).attr("data-url2");

        $('.hqperformerexample2').DataTable().destroy();

   
      

      function performerformat(callback, valued,track_id,functionalid,divisionid,stateid,designationid,userid,month) {
    
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-performeruser-courses-list";
        $.ajax({
          url:url_route,
          dataType: "json",
          type: "POST",
                    data:{ month:month,track_id:track_id,id:valued,year:startdate,_token:"{{csrf_token()}}" },
          complete: function (response) {
            var data = JSON.parse(response.responseText);
            // var data2 = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {
                thead += '<tr><th>S.No.</th><th>Category</th><th>Title</th><th>Difficulty Level</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.categories + '</td><td>' + d.title + '</td><td>' + d.difficulty + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="4" style="text-align:center;">No Record Found</td></tr>';
              }
            var tab='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            // var thead = '',  tbody = '';
            
            // thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Training Type</th><th>Participation</th><th>Level of Participants</th><th>Year</th><th>Duration</th><th>Participants</th><th>State</th><th>Venue</th><tr>';
              
            //   if(data2.data2.length>0){
            //   $.each(data2.data2, function (i, d) {
            //     tbody += '<tr><td>' + d.tsno + '</td><td>' + d.tcategories + '</td><td>' + d.ttitle + '</td><td>' + d.training_type + '</td><td>' + d.training_for + '</td><td>' + d.tlevel + '</td><td>' + d.tfyear + '</td><td>' + d.tduration + '</td><td>' + d.Total_Nominated + '</td><td>' + d.tstate + '</td><td>' + d.taddress + '</td></tr>';
                
            //   });
            //   }else{
            //     tbody += '<tr><td colspan="11" style="text-align:center;">No Record Found</td></tr>';
            //   }
            // var tab1='<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>';
            
            // callback($(tab+''+tab1)).show();
             callback($(tab)).show();
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
      }
      
      var table = $('.hqperformerexample2').DataTable({
          "scrollX": true,
           "processing": true,
            "language": {
              // "processing": '<h3><b>Processing...</b></h3>'
              "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
              
            },
           lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
          dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
                "ajax":{
                        "url": url_route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ month:month,track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                      },
            "columns": [
                {
                    "target":     '0',
            "className":      'details-control' ,
            "orderable":      false,
                    "data":           null,
            'createdCell':  function (td, cellData, rowData, row, col) {
                    $(td).attr('data_id', rowData.id);
                    $(td).attr('data_month', month);  
                },
                    "defaultContent": ''
                },
          
                    { "data": "sno" },
                    //{ "data": "state" },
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
        $('.hqperformerexample2 tbody').off().on('click', 'td.details-control', function () {
            var tr = $(this).closest('tr');
            var row = table.row(tr);
            var val=$(this).attr("data_id");
            var month = $(this).attr("data_month");

            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }else{
          
                performerformat(row.child, val,track_id,functionalid,divisionid,stateid,designationid,userid,month);
                tr.addClass('shown');
            }
        });
    } );   
</script>
<script>
$('#topcourseftr1').on('click',function(){


  var url_route='dashboard_get-dashboard-topcourses-data'

  var startdate='{{ $startdate }}';
  var enddate='{{ $enddate }}';
  var functionalid='{{ base64_encode($functionalroleid) }}';
  var divisionid='{{ base64_encode($divisionid) }}';
  var designationid='{{ base64_encode($designationid) }}';
  var userid='{{ base64_encode($userid) }}';

  var month = $("#top_course1").val();

  $('.popularexample1').DataTable().destroy();

  var track_id=$(this).attr("data-url2");

  function format5state(callback, valued,track_id,functionalid,divisionid,designationid,userid,month) {
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/get-dashboard-user-courses-list";
    $.ajax({
      url:url_route,
      dataType: "json",
      type: "POST",
                data:{ month:month,id:valued,_token:"{{csrf_token()}}" },
      complete: function (response) {
        var data = JSON.parse(response.responseText);
        
         var thead = '',  tbody = '';
          //for (var key in data[0]) {
            thead += '<tr><th>S.No.</th><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
          //}
          if(data.recordsTotal>0){
          $.each(data.data, function (i, d) {
            tbody += '<tr><td>' + d.sno + '</td><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
            
          });
          }else{
            tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
          }
        callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
      },
      error: function () {
        $('#output').html('Bummer: there was an error!');
      }
    });
  }
      
          var table = $('.popularexample1').DataTable({
            "scrollX": true,
            "processing": true,
                "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
		lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
            dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ month:month,track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
            "columns": [
            {
                "target":     '0',
                "className":      'details-control' ,
                "orderable":      false,
                "data":           null,
                'createdCell':  function (td, cellData, rowData, row, col) {
                      $(td).attr('data_id', rowData.id);
                      $(td).attr('data_month', month);  
 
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
    $('.popularexample1 tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
        var month = $(this).attr("data_month");

    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
             format5state(row.child, val,track_id,functionalid,divisionid,designationid,userid,month);
            tr.addClass('shown');
        }
    });
   
    
  }); 
  
</script> 
<script>
$('#topcourseftr2').on('click',function(){


  var url_route='dashboard_get-dashboard-topcourses-data'

  var startdate='{{ $startdate }}';
  var enddate='{{ $enddate }}';
  var functionalid='{{ base64_encode($functionalroleid) }}';
  var divisionid='{{ base64_encode($divisionid) }}';
  var designationid='{{ base64_encode($designationid) }}';
  var userid='{{ base64_encode($userid) }}';

  var month = $("#top_course2").val();

  $('.popularexample2').DataTable().destroy();

  var track_id=$(this).attr("data-url2");

  function format5state(callback, valued,track_id,functionalid,divisionid,designationid,userid,month) {
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/get-dashboard-user-courses-list";
    $.ajax({
      url:url_route,
      dataType: "json",
      type: "POST",
                data:{ month:month,id:valued,_token:"{{csrf_token()}}" },
      complete: function (response) {
        var data = JSON.parse(response.responseText);
        
         var thead = '',  tbody = '';
          //for (var key in data[0]) {
            thead += '<tr><th>S.No.</th><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
          //}
          if(data.recordsTotal>0){
          $.each(data.data, function (i, d) {
            tbody += '<tr><td>' + d.sno + '</td><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
            
          });
          }else{
            tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
          }
        callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
      },
      error: function () {
        $('#output').html('Bummer: there was an error!');
      }
    });
  }
      
          var table = $('.popularexample2').DataTable({
            "scrollX": true,
            "processing": true,
                "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
		lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
            dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ month:month,track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
            "columns": [
            {
                "target":     '0',
                "className":      'details-control' ,
                "orderable":      false,
                "data":           null,
                'createdCell':  function (td, cellData, rowData, row, col) {
                      $(td).attr('data_id', rowData.id);
                      $(td).attr('data_month', month);  
 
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
    $('.popularexample2 tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
        var month = $(this).attr("data_month");

    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
             format5state(row.child, val,track_id,functionalid,divisionid,designationid,userid,month);
            tr.addClass('shown');
        }
    });
   
    
  }); 
  
</script>
<script>
$('#hqtopcourseftr1').on('click',function(){


  var url_route='dashboard_get-dashboard--hq-topcourses-data'

  var startdate='{{ $startdate }}';
  var enddate='{{ $enddate }}';
  var functionalid='{{ base64_encode($functionalroleid) }}';
  var divisionid='{{ base64_encode($divisionid) }}';
  var designationid='{{ base64_encode($designationid) }}';
  var userid='{{ base64_encode($userid) }}';

  var month = $("#hqtop_course1").val();

  $('.hqpopularexample1').DataTable().destroy();

  var track_id=$(this).attr("data-url2");

  function format5state(callback, valued,track_id,functionalid,divisionid,designationid,userid,month) {
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/get-dashboard-user-hq-courses-list";
    $.ajax({
      url:url_route,
      dataType: "json",
      type: "POST",
                data:{ month:month,id:valued,_token:"{{csrf_token()}}" },
      complete: function (response) {
        var data = JSON.parse(response.responseText);
        
         var thead = '',  tbody = '';
          //for (var key in data[0]) {
            thead += '<tr><th>S.No.</th><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
          //}
          if(data.recordsTotal>0){
          $.each(data.data, function (i, d) {
            tbody += '<tr><td>' + d.sno + '</td><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
            
          });
          }else{
            tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
          }
        callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
      },
      error: function () {
        $('#output').html('Bummer: there was an error!');
      }
    });
  }
      
          var table = $('.hqpopularexample1').DataTable({
            "scrollX": true,
            "processing": true,
                "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
		lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
            dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ month:month,track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
            "columns": [
            {
                "target":     '0',
                "className":      'details-control' ,
                "orderable":      false,
                "data":           null,
                'createdCell':  function (td, cellData, rowData, row, col) {
                      $(td).attr('data_id', rowData.id);
                      $(td).attr('data_month', month);  
 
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
    $('.hqpopularexample1 tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
        var month = $(this).attr("data_month");

    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
             format5state(row.child, val,track_id,functionalid,divisionid,designationid,userid,month);
            tr.addClass('shown');
        }
    });
   
    
  }); 
  
</script>  
<script>
$('#hqtopcourseftr2').on('click',function(){


  var url_route='dashboard_get-dashboard--hq-topcourses-data'

  var startdate='{{ $startdate }}';
  var enddate='{{ $enddate }}';
  var functionalid='{{ base64_encode($functionalroleid) }}';
  var divisionid='{{ base64_encode($divisionid) }}';
  var designationid='{{ base64_encode($designationid) }}';
  var userid='{{ base64_encode($userid) }}';

  var month = $("#hqtop_course2").val();

  $('.hqpopularexample2').DataTable().destroy();

  var track_id=$(this).attr("data-url2");

  function format5state(callback, valued,track_id,functionalid,divisionid,designationid,userid,month) {
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/get-dashboard-user-hq-courses-list";
    $.ajax({
      url:url_route,
      dataType: "json",
      type: "POST",
                data:{ month:month,id:valued,_token:"{{csrf_token()}}" },
      complete: function (response) {
        var data = JSON.parse(response.responseText);
        
         var thead = '',  tbody = '';
          //for (var key in data[0]) {
            thead += '<tr><th>S.No.</th><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
          //}
          if(data.recordsTotal>0){
          $.each(data.data, function (i, d) {
            tbody += '<tr><td>' + d.sno + '</td><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
            
          });
          }else{
            tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
          }
        callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
      },
      error: function () {
        $('#output').html('Bummer: there was an error!');
      }
    });
  }
      
          var table = $('.hqpopularexample2').DataTable({
            "scrollX": true,
            "processing": true,
                "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
		lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
            dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ month:month,track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
            "columns": [
            {
                "target":     '0',
                "className":      'details-control' ,
                "orderable":      false,
                "data":           null,
                'createdCell':  function (td, cellData, rowData, row, col) {
                      $(td).attr('data_id', rowData.id);
                      $(td).attr('data_month', month);  
 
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
    $('.hqpopularexample2 tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
        var month = $(this).attr("data_month");

    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
             format5state(row.child, val,track_id,functionalid,divisionid,designationid,userid,month);
            tr.addClass('shown');
        }
    });
   
    
  }); 
  
</script> 
<script>
$('#stopcourseftr1').on('click',function(){


  var url_route='dashboard_get-dashboard--state-topcourses-data'

  var startdate='{{ $startdate }}';
  var enddate='{{ $enddate }}';
  var functionalid='{{ base64_encode($functionalroleid) }}';
  var divisionid='{{ base64_encode($divisionid) }}';
  var designationid='{{ base64_encode($designationid) }}';
  var userid='{{ base64_encode($userid) }}';

  var month = $("#stop_course1").val();

  $('.statepopularexample1').DataTable().destroy();

  var track_id=$(this).attr("data-url2");

  function format5state(callback, valued,track_id,functionalid,divisionid,designationid,userid,month) {
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/get-dashboard-user-state-courses-list";
    $.ajax({
      url:url_route,
      dataType: "json",
      type: "POST",
                data:{ month:month,id:valued,_token:"{{csrf_token()}}" },
      complete: function (response) {
        var data = JSON.parse(response.responseText);
        
         var thead = '',  tbody = '';
          //for (var key in data[0]) {
            thead += '<tr><th>S.No.</th><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
          //}
          if(data.recordsTotal>0){
          $.each(data.data, function (i, d) {
            tbody += '<tr><td>' + d.sno + '</td><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
            
          });
          }else{
            tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
          }
        callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
      },
      error: function () {
        $('#output').html('Bummer: there was an error!');
      }
    });
  }
      
          var table = $('.statepopularexample1').DataTable({
            "scrollX": true,
            "processing": true,
                "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
		lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
            dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ month:month,track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
            "columns": [
            {
                "target":     '0',
                "className":      'details-control' ,
                "orderable":      false,
                "data":           null,
                'createdCell':  function (td, cellData, rowData, row, col) {
                      $(td).attr('data_id', rowData.id);
                      $(td).attr('data_month', month);  
 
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
    $('.statepopularexample1 tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
        var month = $(this).attr("data_month");

    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
             format5state(row.child, val,track_id,functionalid,divisionid,designationid,userid,month);
            tr.addClass('shown');
        }
    });
   
    
  }); 
  
</script>
<script>
$('#stopcourseftr2').on('click',function(){


  var url_route='dashboard_get-dashboard--state-topcourses-data'

  var startdate='{{ $startdate }}';
  var enddate='{{ $enddate }}';
  var functionalid='{{ base64_encode($functionalroleid) }}';
  var divisionid='{{ base64_encode($divisionid) }}';
  var designationid='{{ base64_encode($designationid) }}';
  var userid='{{ base64_encode($userid) }}';

  var month = $("#stop_course2").val();

  $('.statepopularexample2').DataTable().destroy();

  var track_id=$(this).attr("data-url2");

  function format5state(callback, valued,track_id,functionalid,divisionid,designationid,userid,month) {
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/get-dashboard-user-state-courses-list";
    $.ajax({
      url:url_route,
      dataType: "json",
      type: "POST",
                data:{ month:month,id:valued,_token:"{{csrf_token()}}" },
      complete: function (response) {
        var data = JSON.parse(response.responseText);
        
         var thead = '',  tbody = '';
          //for (var key in data[0]) {
            thead += '<tr><th>S.No.</th><th>Name</th><th>Emp. Code</th><th>Designation</th><th>Functional Role</th><th>State</th><th>Division / State Centre / District </th><tr>';
          //}
          if(data.recordsTotal>0){
          $.each(data.data, function (i, d) {
            tbody += '<tr><td>' + d.sno + '</td><td>' + d.name + '</td><td>' + d.empcode + '</td><td>' + d.designation + '</td><td>' + d.functionalrole + '</td><td>' + d.state + '</td><td>' + d.division + '</td></tr>';
            
          });
          }else{
            tbody += '<tr><td colspan="7" style="text-align:center;">No Record Found</td></tr>';
          }
        callback($('<table class="table table-hover nowrap table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
      },
      error: function () {
        $('#output').html('Bummer: there was an error!');
      }
    });
  }
      
          var table = $('.statepopularexample2').DataTable({
            "scrollX": true,
            "processing": true,
                "language": {
          // "processing": '<h3><b>Processing...</b></h3>'
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
		lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
            dom: 'lBfrtip',
            buttons: [
                'excel', 'pdf'
            ],
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ month:month,track_id:track_id,functionalrole_id:functionalid,division_id:divisionid,designation_id:designationid,user_id:userid,startdate:startdate,enddate:enddate,_token: "{{csrf_token()}}"}
                   },
            "columns": [
            {
                "target":     '0',
                "className":      'details-control' ,
                "orderable":      false,
                "data":           null,
                'createdCell':  function (td, cellData, rowData, row, col) {
                      $(td).attr('data_id', rowData.id);
                      $(td).attr('data_month', month);  
 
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
    $('.statepopularexample2 tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
        var month = $(this).attr("data_month");

    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
      
             format5state(row.child, val,track_id,functionalid,divisionid,designationid,userid,month);
            tr.addClass('shown');
        }
    });
   
    
  }); 
  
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

    

    $(".filternicheareatrng_tcu").click(function(){

    if($('#livecollapseOne1').attr('data-area')==1){
      url_route="{{route('admin.subcategory_niche_user_list_trng.get_data')}}";
    }if($('#livecollapseOne1').attr('data-area')==2){
      url_route="{{route('admin.hqsubcategory_niche_user_list_trng.get_data')}}";
    }if($('#livecollapseOne1').attr('data-area')==3){
      url_route="{{route('admin.subcategory_niche_user_list_trngstate.get_data')}}";
    }

      var id=$(this).attr('id');

    // $("#totalnicheareatrng_tcuhq").css("display", "none");
    // $("#totalnicheareatrng_tcu").css("display", "block");
    // $("#funcdivtrng").css("display", "none");
    // $("#statedivtrng").css("display", "block");
    // $("#statefundivtrng").css("display", "block");
    //  if(id=="hqnichetrnguser"){
    //   $("#totalnicheareatrng_tcuhq").css("display", "block");
    // $("#totalnicheareatrng_tcu").css("display", "none");
    // $("#funcdivtrng").css("display", "block");
    // $("#statedivtrng").css("display", "none");
    // $("#statefundivtrng").css("display", "none");
   
    //  }
   
  // $("#state_id_niche_tcu").val("");
  // $("#functionalrole_id_niche_tcu").val("");
  // $("#division_id_niche_tcu").val("");
  // $("#designation_id_niche_tcu").val("");
  // $("#course_na_year_tcu").val("2021");
  

    var startdate=jQuery('#course_na_year_tcu1').val();
    
    if($('#livecollapseOne1').attr('data-area')==1){
      var functionalid=jQuery('#functionalrole_id_niche_tcu1').val();
    }if($('#livecollapseOne1').attr('data-area')==2){
      var functionalid=jQuery('#functionalrole_id_tot_userhq1').val();
    }if($('#livecollapseOne1').attr('data-area')==3){
      var functionalid=jQuery('#functionalrole_id_niche_tcu1').val();
    }
    var divisionid=jQuery('#division_id_niche_tcu1').val();
    var stateid= jQuery('#state_id_niche_tcu1').val();
    var designationid=jQuery('#designation_id_tcu1').val();
    
        
        $('.nichetotalusertrngpan').DataTable().clear().destroy();
      var table = $('.nichetotalusertrngpan').DataTable( {
        "scrollX": true,
        "processing": true,
        "language": {
          "emptyTable": "No Courses Found",
          "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'
          
        },
        lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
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
                  $(td).attr('data_year', startdate); 
              },
                  "defaultContent": ''
              },
      
            { "data": "sno" },
                { "data": "fullname" },
                { "data": "designation" },
                // { "data": "functional_role" },
                { "data": "office_name"},
                { "data": "division" },
                { "data": "total_courses" }
               
        ],
        "order": [[1, 'asc']] 

        });
    //===========================================================================
    // Add event listener for opening and closing details
    $('.nichetotalusertrngpan tbody').off().on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);
        var val=$(this).attr("data_id");
        var year=$(this).attr("data_year");
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
          formatnichetrngpan(row.child, val,startdate,track_id,functionalid,divisionid,stateid,designationid,userid,year);
            tr.addClass('shown');
        }
    });
    $(".totalnicheareausertrngpan").modal('show');
  //===========================================================================
  function formatnichetrngpan(callback, valued,startdate,track_id,functionalid,divisionid,stateid,designationid,userid,year) {
      
        var APP_URL = {!! json_encode(url('/')) !!};
        var url_route = APP_URL+"/user/get-dashboard-niche-user-trng";
        $.ajax({
            url:url_route,
            dataType: "json",
            type: "POST",
            data:{ track_id:track_id,year:year,functionalrole_id:functionalid,division_id:divisionid,state_id:stateid,designation_id:designationid,user_id:userid,id:valued,startdate:startdate,_token:"{{csrf_token()}}" },
            complete: function (response) {
            var data = JSON.parse(response.responseText);
            var thead = '',  tbody = '';
              //for (var key in data[0]) {

                
                thead += '<tr><th>S.No.</th><th>Vertical</th><th>Title</th><th>Participation</th><th>Duration</th><th>State</th><th>Venue</th><tr>';


                //thead += '<tr><th>S.No.</th><th>Title</th><th>Difficulty</th><tr>';
              //}
              if(data.recordsTotal>0){
              $.each(data.data, function (i, d) {
                tbody += '<tr><td>' + d.sno + '</td><td>' + d.vertical + '</td><td>' + d.title + '</td><td>' + d.participation + '</td><td>' + d.duration + '</td><td>' + d.state + '</td><td>' + d.venue + '</td></tr>';
                
              });
              }else{
                tbody += '<tr><td colspan="3" style="text-align:center;">No Record Found</td></tr>';
              } 
            callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();  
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
