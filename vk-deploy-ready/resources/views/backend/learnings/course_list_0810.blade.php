@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('title', __('Course List').' | '.app_name())

@push('after-styles')
<link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/jquery-ui.css')}}">
@endpush
@push('after-styles')
    <style>
        .trend-badge-2 {
            top: -10px;
            left: -52px;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            position: absolute;
            padding: 40px 40px 12px;
            -webkit-transform: rotate(-45deg);
            transform: rotate(-45deg);
            background-color: #ff5a00;
        }

        .progress {
            background-color: #b6b9bb;
            height: 2em;
            font-weight: bold;
            font-size: 0.8rem;
            text-align: center; 
        }
 
        .best-course-pic {
            background-color: #333333;
            background-position: center;
            background-size: cover;
            height: 150px;
            width: 100%;
            background-repeat: no-repeat;
        }
        body,li,a,h6,span,h4{
          font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .notice {
          background-color: #DA2D29;
          color: white;
        }
        .table.lessonTable {
          margin-bottom: 0px;
          background-color: white;
        }
        .modal > .modal-lg {
          max-width: 50%;
          margin-top: 20px;
        }
        .table.lessonTable tr td {
          
	        padding: 0.3rem;

        }
        .table.table-striped.table-bordered.subtab {
            padding: 0px;
            margin-bottom: 0px;
            background-color: white;
            display: inline-table;

        }
        td.subtable {
            padding: 0px;
        }
        .form-check-input.unregMDP {
            position: unset;
        }
        .form-check-input.regMDP {
            position: unset;
        }
        .red {
	    background-color: #FBEEEE;
        }
    </style>
@endpush
@section('content')
<body>
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Self Enrollment for Mandatory Courses</h3>
        @if(Session::has('message'))
        <div class="alert {{ Session::get('alert-class', 'alert-info') }}" role="alert">
            {{ Session::get('message') }}
        </div>
        @endif
    </div>
    <div class="tracks" style="margin: 10px;">
	  	<ul>
	    	<li><a href="#tdp">TDP</a></li>
	    	<li><a href="#mdp">MDP</a></li>
	    </ul>
	    <div class="tabContainer">
    		<div id="tdp"  class="tabtrackContent">
                <div class="tracks" style="margin: 10px">
        			<ul>
                        <li><a href="#mandatory">Register for TDP Mandatory Courses</a></li>
                        <li><a href="#workarea">Register for courses as per Work Area (Mandatory Upto Scientist-E)</a></li>
                    </ul>
                    <div id="mandatory"  class="tabtrackContent">
                       


                        <div class="modal fade bd-example-modal-lg" id="CourseModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                <div class="modal-content">
                                <div class="modal-header" style="background-color: #DA2D29;">
                                    <h5 class="modal-title" id="exampleModalLongTitle" style="color: white;"> Selected Courses</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <h5>Do you Wish to Proceed:-</h5>   
                                    <br>
                                    <br>
                                    <table class="table table-striped table-bordered " id="selectedCoursesTable">
                                    <thead>
                                        <tr>
                                        <th>Course Name</th>
                                        <th>Difficulty Level</th>
                                        <th>Duration (in minutes)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    </table>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="Submit" class="btn btn-primary" form="mandatoryCourseCheck">Enroll Courses</button>
                                </div>
                                </div>
                            </div>
                        </div>



                        <div class="card">
                        <div class="card-title">
                            <h3></h3>
                        </div>
                        <div class="card-body" style="padding-left: 3%;padding-right: 3%;padding-top: 1%;">

                            <!-- <div class="card notice">
                            <div class="card-body">
                                <h5>Note : You Have to opt any 4 courses out of 10 Mandatory Courses</h5>
                            </div>
                            </div> -->
                            <div style="display: flex;">
                                <h4>List of Mandatory Courses Under TDP (Mandatory Upto Scientist-F)</h4>
                                <button class="btn btn-primary float-right" style="margin-left:auto;"> 
                                    <a href="{{asset('course_list/tdp_mandatory_as_per_work_area_summary_23Dec-1-3.pdf')}}"  style="text-decoration:none; color: white;" download="mandatory_courses_2021" class="dnldbtn">
                                        <i class="fas fa-download"></i>  Download Courses List PDF
                                    </a>
                                </button>   
                            </div>
                            <table class="table table-striped table-bordered mandatoryCourses" id="mandatoryTable" style="margin-top: 20px; font-size:13px;">
                            <thead>
                            <tr>
                                <th style="width: 8%;">S.no</th>
                                <th style="width: 15%;">Name</th>
                                <th style="width: 10%;">Difficulty Level</th>
                                <th style="width: 40%;">Lessons</th>
                                <th style="width: 15%;">Duration (in minutes)</th>
                                <th>Allocated in Year</th>
                                <th >Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <form action="{{url('user/mandatory-submit')}}" method="post" id="mandatoryCourseCheck" autocomplete="off">
                            @csrf
                            <?php $TDPsno = 1; ?>
                            @foreach($lessonsArray as $name=>$value)
                            @if(in_array($designation,$value[8]))
                            <tr>
                                <td>{{$TDPsno}}</td>
                                <?php $TDPsno++; ?>
                                <td class="getCourseName">{{$name}}</td>
                                @if($value[1]==1)
                                <td class="getCourseDiff">Beginner</td>
                                @elseif($value[1]==1)
                                <td class="getCourseDiff">Intermediate</td>
                                @else($value[1]==1)
                                <td class="getCourseDiff">Expert</td>
                                @endif
                                <td style="padding: 0;"><table class="table lessonTable ">
                                @foreach($value[0] as $lessons)
                                <tr><td>
                                    {{$lessons->title}}
                                </tr></td>
                                @endforeach  
                                </td></table>
                                <td class="getCourseDura">{{$value[6]}}</td>
                                @if(!empty($value[7]))
                                <td class="getCourseDura">{{$value[7]}}</td>
                                @else
                                <td class="getCourseDura">-</td>
                                @endif
                                <td>
                                @if(empty($value[4]))
                                <div class="form-check">
                                    <input class="form-check-input unreg" name="courseList[]" type="checkbox" value="{{$value[5]}}" style="width: 25px;height: 25px;">
                                </div>
                                @else
                                <div class="form-check">
                                    <input class="form-check-input" name="courseList[]" type="checkbox" value="{{$value[5]}}" style="width: 25px;height: 25px;" checked disabled>
                                </div>
                                @endif
                                </td>
                                </tr>
                            @endif
                            @endforeach
                            </form>
                            </tbody>
                            </table>
                            <!-- <div class="row"> -->
                            <h4 style="font-weight: bold;">Note : You have to complete any 4 courses out of 10 Mandatory Courses (for year 2021)</h4>
                            <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#CourseModal" style="width: 15%;font-size: large;" onClick="selectedCourses()">Self Enroll</button>
                            <!-- </div> -->
                        </div>
                        </div>
                    </div>



                    <div id="workarea"  class="tabtrackContent">

                    
                     <iframe src="{{asset('course_list/tdp_mandatory_as_per_work_area_summary_23Dec-3-4-2.pdf')}}" width="100%" height="500px"></iframe>

                    </div>
                </div>
    		</div>






    	<div id="mdp"  class="tabtrackContent">





            <div class="modal fade bd-example-modal-lg" id="CourseModalMDP" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content">
                    <div class="modal-header" style="background-color: #DA2D29;">
                        <h5 class="modal-title" id="exampleModalLongTitle" style="color: white;"> Selected Courses</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <h5>Do you Wish to Proceed:-</h5>   
                        <br>
                        <br>
                        <table class="table table-striped table-bordered " id="selectedCoursesTableMDP">
                        <thead>
                            <tr>
                            <th>Course Category</th>
                            <th>Course Name</th>
                            <th>Duration (in minutes)</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="Submit" class="btn btn-primary" form="mdpCourseCheck">Enroll Courses</button>
                    </div>
                    </div>
                </div>
            </div>










                <div class="card">
                    <div class="card-title">
                        <h3></h3>
                    </div>
                    <div class="card-body" style="padding-left: 3%;padding-right: 3%;padding-top: 1%;">

                        <!-- <div class="card notice">
                        <div class="card-body">
                            <h5>Note : You Have to opt any 4 courses out of 10 Mandatory Courses</h5>
                        </div>
                        </div> -->
                        <div style="display: flex;">
                            <h4>List of Mandatory Courses Under MDP</h4>
                            <button class="btn btn-primary float-right" style="margin-left:auto;"> 
                                <a href="{{asset('course_list/MDP_Courses_2020.pdf')}}"  style="text-decoration:none; color: white;" download="mdp_mandatory_courses_2021" class="dnldbtn">
                                    <i class="fas fa-download"></i>  Download Courses List PDF
                                </a>
                            </button>   
                        </div>
                        <table class="table table-bordered MDPcourses" id="mdpTable" style="margin-top: 20px; font-size:13px;">
                        <thead>
                        <tr >
                            <th>Level</th>
                            <th>Category</th>
                            <th>Courses</th>
                            <th>Duration (in minutes)</th>
                            <th>Allocated in Year</th>
                            <th>Action</th>
                        </tr>
                        </thead>

                        <tbody>
                        <form action="{{url('user/mandatory-submit')}}" method="post" id="mdpCourseCheck" autocomplete="off">
                        @csrf
                        <?php
                            $CategoryCount = 0; $coursesCountTab=0; ?>
                           
                        @for($levelCount = 0; $levelCount < $courseCount; $levelCount++)
                            <tr>
                                @if($levelCount==0)
                                    @if($designation == 9)
                                        <td class="red" rowspan="{{$courseCount}}" style="text-align: center; vertical-align: middle;">Scientist-G</td>
                                    @elseif($designation == 8)
                                        <td class="red" rowspan="{{$courseCount}}" style="text-align: center; vertical-align: middle;">Scientist-F</td>
                                    @elseif(in_array($designation,[1,2,3,4,5,6,7]))
                                        <td class="red" rowspan="{{$courseCount}}" style="text-align: center; vertical-align: middle;">Scientific/Technical Assistant A <br>to<br>Scientist-E</td>
                                    @endif
                                @endif
                                @if($levelCount==0 || in_array($levelCount,$courseCountArray))
                                    <td <?php if($CategoryCount%2==0){ ?> class="red getCourseCatMDP" <?php }else{  ?> class="getCourseCatMDP" <?php } ?> rowspan="{{$categoryCountArray[$CategoryCount]}}">{{$mandatoryCategoriesMDP[$CategoryCount]}}</td>
                                    <?php $CategoryCount++;?>
                                @endif
                                <td <?php if($levelCount%2==0){ ?> class="red getCourseNameMDP" <?php }else{  ?> class="getCourseNameMDP" <?php } ?>>{{$lessonsArrayMDP[$levelCount][0]}}</td>
                                <td <?php if($levelCount%2==0){ ?> class="red getCourseDuraMDP" <?php }else{  ?> class="getCourseDuraMDP" <?php } ?>>{{$lessonsArrayMDP[$levelCount][1]}}</td>
                                @if(!empty($lessonsArrayMDP[$levelCount][2]))
                                    <td <?php if($levelCount%2==0){ ?> class="red" <?php }  ?>>{{$lessonsArrayMDP[$levelCount][3]}}</td>
                                @else
                                    <td <?php if($levelCount%2==0){ ?> class="red" <?php }  ?>>-</td>
                                @endif
                                <td <?php if($levelCount%2==0){ ?> class="red" <?php }  ?>>
                                    @if(!empty($lessonsArrayMDP[$levelCount][2]))
                                    <div class="form-check">
                                        <input class="form-check-input regMDP" name="courseList[]" type="checkbox" style="width: 20px;height: 20px;" value="" checked disabled>
                                    </div>
                                    @else
                                    <div class="form-check">
                                        <input class="form-check-input unregMDP" name="courseList[]" type="checkbox" style="width: 20px;height: 20px;" value="{{$lessonsArrayMDP[$levelCount][4]}}" >
                                    </div>
                                    @endif
                                </td>
                            </tr>
                        @endfor
                        </form>
                        </tbody>
                        </table>
                        <!-- <div class="row"> -->
                        <h4 style="font-weight: bold;">Note : You have to complete all these Courses (for year 2021)</h4>
                        <button type="button" class="btn btn-primary float-right" onClick="selectedCoursesMDP()" data-toggle="modal" data-target="#CourseModalMDP" style="width: 15%;font-size: large;" >Self Enroll</button>
                        <!-- </div> -->
                    </div>
                </div>
    		</div>
    	</div>			
	</div>    
</div>  
</body>
<script src="{{asset('assets/js/jquery-ui.js')}}"></script>
<script src="{{asset('assets/js/jquery-1.12.4.js')}}"></script>
<script>
  	$( function() {
    	$( ".tracks" ).tabs({
            collapsible: true,
            active: localStorage.getItem("currentIdx"),
            activate: function(event, ui) {
                localStorage.setItem("currentIdx", $(this).tabs('option', 'active'));
            }                      
    	});
    	$( ".category" ).tabs({
      		collapsible: true
    	});
    	$( ".subcategory" ).tabs({
      		collapsible: true
    	});
    	openParentTab();
        
  	});
	function openParentTab() {
  		locationHash = location.hash.substring( 1 );
		// Check if we have an location Hash
	  	if (locationHash) {
	    // Check if the location hash exsist.
	    var hash = jQuery('#'+locationHash);
			if (hash.length) {
		      	// Check of the location Hash is inside a tab.
		      	if (hash.closest(".tabContent").length) {
		        	// Grab the index number of the parent tab so we can activate it
		        	var tabNumber = hash.closest(".tabContent").index();
		        	jQuery(".tabs.fix").tabs({ active: tabNumber });
		        	// Not need but this puts the focus on the selected hash
		        	hash.get(0).scrollIntoView();
		        	setTimeout(function() {
		          		hash.get(0).scrollIntoView();
		        	}, 1000);
		      	}
		    }
	  	}
	}
</script>
<script>
$(".unreg").click(function(){
  if($(this).is(':checked')){
    $(this).attr("data-chk",true);
  }else{
    $(this).removeAttr("data-chk");
  }
});
$(".unregMDP").change(function(){
    var checkboxes = $(this).closest('table').find('.unregMDP');
  if($(this).is(':checked')) {
      checkboxes.prop('checked',true);
      checkboxes.attr("data-chk",true);
  } else {
      checkboxes.prop('checked',false);
      checkboxes.removeAttr("data-chk");
  }
});
function selectedCourses(){
    $("#selectedCoursesTable > tbody").html("");
    var courseName;
    var courseDifficulty;
    var courseDuration;
    var tbody = "";
  $("#mandatoryTable > tbody > tr").each(function(){
    //console.log($(this).find("input"));

    if($(this).find("input").attr("data-chk")){
      courseName = $(this).find(".getCourseName").html();
      courseDifficulty = $(this).find(".getCourseDiff").html();
      courseDuration = $(this).find(".getCourseDura").html();
      tbody = '<tr><td>'+courseName+'</td><td>'+courseDifficulty+'</td><td>'+courseDuration+'</td></tr>';
      $(tbody).appendTo($("#selectedCoursesTable"));
      //console.log(courseName,courseDifficulty,courseDuration);
    }
        
  });
}
function selectedCoursesMDP(){
    $("#selectedCoursesTableMDP > tbody").html("");
    var courseName;
    var courseCategory;
    var courseDuration;
    var courseCategoryCopy;
    var tbody = "";
  $("#mdpTable > tbody > tr").each(function(){
    //console.log($(this).find("input"));
    //console.log(1);
    if($(this).find("input").attr("data-chk")){
        //debugger;
        //console.log($(this).find('.getCourseNameMDP').html());
        courseName = $(this).find(".getCourseNameMDP").html();
        courseDuration = $(this).find(".getCourseDuraMDP").html();
        courseCategory = $(this).find(".getCourseCatMDP").html();
        console.log(courseDuration);
        if(courseCategory){
            tbody = '<tr><td>'+courseCategory+'</td><td>'+courseName+'</td><td>'+courseDuration+'</td></tr>';
            courseCategoryCopy = courseCategory;
        }else{
            tbody = '<tr><td>'+courseCategoryCopy+'</td><td>'+courseName+'</td><td>'+courseDuration+'</td></tr>';
        }

      $(tbody).appendTo($("#selectedCoursesTableMDP"));
      //console.log(courseName,courseDifficulty,courseDuration);
    }
        
  });
}

</script>  
@endsection