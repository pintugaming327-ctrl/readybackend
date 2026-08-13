@extends('backend.layouts.app')
@push('after-styles')
<link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
<!-- <link rel="stylesheet" href="{{asset('assets/css/style.css')}}"> -->
<link rel="stylesheet" href="{{asset('assets/css/jquery-ui.css')}}">
                 
@endpush

@push('after-styles')
<style>
.on-selected {
  color: #fff !important;
	background-color: #f86c6b !important;
	border-color: #f86c6b !important;
}
.go {
 border-radius: 20px;
}
.btnContainer {
	font-size: 0.75rem;
}
.ui-tabs-nav.ui-corner-all.ui-helper-reset.ui-helper-clearfix.ui-widget-header {

	border-left: none !important;
	border-right: none !important;
	padding: 0px !important;
	border-top: none !important;

}
.subtabContent {
	border: 1px groove rgba(0, 0, 0, 0.23) !important;
}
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

.ui-datepicker-inline.ui-datepicker.ui-widget.ui-widget-content.ui-helper-clearfix.ui-corner-all {
    flex: 1;
    border: none;
}
.popover-header {
	color: black;
	display: flex;
}
.popover {
	width: 100%;
    z-index: 100;

}.app-footer {
	z-index: 200;
}
.fas.fa-calendar {
    scale: 2;
	position: absolute;
	right: 5%;
	top: 15%;
	padding: 2%;
}
.fas.fa-calendar:hover {
    cursor: pointer;
    text-shadow: 0 0 10px #535353;

}
.close_popover {
	padding-left: 10%;
	scale: 1.3;
	color: #717171;

}
.close_popover:hover {
	cursor: pointer;
    color: #464646;
}
.unselectable {
    -webkit-touch-callout: none;
    -webkit-user-select: none;
    -khtml-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}
.col-md-4.courseCard {
	max-width: 25%;
}
.ui-widget.ui-widget-content {
	border: none;
	padding: 0;
}
.ui-tabs .ui-tabs-panel {
	display: block;
	border-width: 0;
	padding: 0;
	background: none;
}
.ui-tabs .ui-tabs-panel {
	padding: 0;
}
.loader,
.loader:before,
.loader:after {
  border-radius: 50%;
}
.loader {
  color: #ea6b6b;
  font-size: 11px;
  text-indent: -99999em;
  margin: 0px;
  position: relative;
  width: 10em;
  height: 10em;
  box-shadow: inset 0 0 0 1em;
  -webkit-transform: translateZ(0);
  -ms-transform: translateZ(0);
  transform: translateZ(0);
}
.loader:before,
.loader:after {
  position: absolute;
  content: '';
}
.loader:before {
  width: 5.2em;
  height: 10.2em;
  background: #fff;
  border-radius: 10.2em 0 0 10.2em;
  top: -0.1em;
  left: -0.1em;
  -webkit-transform-origin: 5.1em 5.1em;
  transform-origin: 5.1em 5.1em;
  -webkit-animation: load2 2s infinite ease 1.5s;
  animation: load2 2s infinite ease 1.5s;
}
.loader:after {
  width: 5.2em;
  height: 10.2em;
  background: #fff;
  border-radius: 0 10.2em 10.2em 0;
  top: -0.1em;
  left: 4.9em;
  -webkit-transform-origin: 0.1em 5.1em;
  transform-origin: 0.1em 5.1em;
  -webkit-animation: load2 2s infinite ease;
  animation: load2 2s infinite ease;
}
@-webkit-keyframes load2 {
  0% {
    -webkit-transform: rotate(0deg);
    transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}
@keyframes load2 {
  0% {
    -webkit-transform: rotate(0deg);
    transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}

</style>
@endpush
@section('content')
<!-- new banner starts-->
<body>
<input type="hidden" name="idx1" id="index_1" class="form-control" value="<?php if(Session::has('index1')){echo Session::get('index1');}else{ echo 0;}  ?>" disabled>
<input type="hidden" name="idx2" id="index_2" class="form-control" value="<?php if(Session::has('index2')){echo Session::get('index2');}else{ echo 0;}  ?>" disabled>
<input type="hidden" name="idx3" id="index_3" class="form-control" value="<?php if(Session::has('index3')){echo Session::get('index3');}else{ echo 0;}  ?>" disabled>
<!-- <div class="processing_bg" style="background-color: #0000004d;height: 100%;width: 100%;position: fixed;z-index: 2000;display: flex;">
  <div class="card" style="margin: 25% 40%;/*! padding: ; */">Processing ...</div>
</div> -->
<div class="card">
  <div class="">
            <div class="float-right" style="margin-right: 20px;">
                @foreach($year as $y)
                        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$y->year}}</p>
                @endforeach
                
            </div>
           
        </div>
<div class="tracks" style="margin: 10px;">
  <ul>
    @if(isset($elementsdata))
       @foreach($elementsdata as $trackdata)
    <li><a href="#track{{$trackdata['track']['id']}}" data-trk="{{$trackdata['track']['id']}}" data-cat="{{$trackdata['track']['categories'][0]['category']['id']}}" data-sub="{{$trackdata['track']['categories'][0]['category']['subcategory'][0]['id']}}">{{$trackdata['track']['name']}}</a></li>
      @endforeach
    @endif
  </ul>

  @if(isset($elementsdata))
         @foreach($elementsdata as $trackdata)
  <div class="tabContainer">
    <div id="track{{$trackdata['track']['id']}}"  class="tabClass tabtrackContent">
      <div class="category">
        <ul>
          @if(isset($trackdata['track']['categories']))
             @foreach($trackdata['track']['categories'] as $categorydata)
          <li><a href="#category{{$categorydata['category']['id']}}" data-trk="{{$trackdata['track']['id']}}" data-cat="{{$categorydata['category']['id']}}" data-sub="{{$categorydata['category']['subcategory'][0]['id']}}">{{$categorydata['category']['category_name']}}</a></li>
            @endforeach
          @endif
        </ul>
        @if(isset($trackdata['track']['categories']))
             @foreach($trackdata['track']['categories'] as $categorydata)
        <div class="tabContainer">
              <div id="category{{$categorydata['category']['id']}}" subcategoryid="{{$categorydata['category']['id']}}"  class="tabClass tabContent">
                <div class="subcategory">
                  <ul>
                    <?php $i = 0;?>
                      @foreach($categorydata['category']['subcategory'] as $sub_catdata)  
                    <li><a href="#subcategory{{$sub_catdata['id']}}" data-trk="{{$trackdata['track']['id']}}" data-cat="{{$categorydata['category']['id']}}" data-sub="{{$sub_catdata['id']}}">{{$sub_catdata['subcategory_name']}}</a></li>
                      @endforeach
                  </ul>
                       
                  @foreach($categorydata['category']['subcategory'] as $sub_catdata)  
                    <div id="subcategory{{$sub_catdata['id']}}"  class="tabClass subtabContent" >


                    <div class="ftrContainer" style="display: flex;justify-content: center;flex: 1;padding-top: 15px;display:none;">
                      <!-- <div class="filterPanelSt MyCourses" style="padding: 0px;margin-top: 1rem;"> -->
                        <div class="ftrRow" style="display:flex">
                            
                            <!-- <div class="filtBg" style="max-width:10%;padding-left: 15px;padding-right: 15px;">Filter by difficulty</div> -->
                        <div class="rowItems" style="display: flex;justify-content: left;flex: 1;">
                            <div class="btnContainer" style="padding:0.5rem;">
                            <button type="button" class="btn  btn-outline-danger go"  data-difficulty="0" data-category="{{$sub_catdata['id']}}">All Courses</button>
                            </div>

                            <div class="btnContainer" style="padding:0.5rem;">
                            <button type="button" class="btn  btn-outline-danger go" data-difficulty="1" data-category="{{$sub_catdata['id']}}">Beginner</button>
                            </div>

                            <div class="btnContainer" style="padding:0.5rem;">
                            <button type="button" class="btn  btn-outline-danger go" data-difficulty="2" data-category="{{$sub_catdata['id']}}">Intermediate</button>
                            </div>

                            <div class="btnContainer" style="padding:0.5rem;">
                            <button type="button" class="btn  btn-outline-danger go" data-difficulty="3" data-category="{{$sub_catdata['id']}}">Expert</button>
                            </div>


                            <div class="btnContainer" style="padding:0.5rem;">
                            <button type="button" class="btn  btn-outline-danger go" data-difficulty="4" data-category="{{$sub_catdata['id']}}">Everyone</button>
                            </div>
                        </div>


                                <!-- <div class="form-group auto" style="display: flex;flex-direction: column; justify-content: center;width: auto;padding-left: 2%;">
                                    <select class="form-control difficulty" id="difficulty_{{$sub_catdata['id']}}" autocomplete="off">
                                      <option value="" selected>Select Difficulty</option>
                                      <option value="1">Beginner</option>
                                      <option value="2">Intermediate</option>
                                      <option value="3">Expert</option>
                                      <option value="4">Everyone</option>
                                    </select>   
                                </div> -->
                            
                            
                                <!-- <div class="btnContainer" style="padding:0.5rem;">
                                  <button type="button" class="btn  btn-success go" data-category="{{$sub_catdata['id']}}">Go</button> 
                                </div> -->

                        </div>
                      <!-- </div> -->
                    </div>
                      <div class="row" style="padding-left: 15px;padding-top: 15px;padding-right: 15px;">
                      @if(count($sub_catdata['courses'])>0)
                      <?php $i++;?>
                      @foreach($sub_catdata['courses'] as $coursedata)
                                                <?php                                                                             //Multiple read/write query make page slow :(
                                                  // $assend = DB::table('orders')                                                   //This is slow code but it works so im not changing it at the moment
                                                  //         ->join('order_items','order_items.order_id','=','orders.id')            //Implement it from controller as single array of ID for performance Improvement -Rishabh
                                                  //         ->where('order_items.item_id',$coursedata->id)
                                                  //         ->where('orders.user_id',auth()->user()->id)->first();
                                                  // // if(!empty($assend)){
                                                  // //   dd($assend);
                                                  // // }
                                                  // if(!empty($assend)){
                                                  //   $datetime1 = new DateTime($assend->expiry_date);
                                                  //   date_default_timezone_set('Asia/Kolkata');
                                                  //   $now = $currentTime = date('Y-m-d H:i:s');
                                                  //   $datetime2 = new DateTime($now);
                                                  //   $interval = date_diff($datetime2,$datetime1);
                                                  //                     $difftim = $interval->format('%R%a%h%i%s');
                                                  //   $diff = $interval->format('%R%a');
                                                  //   $remain = $diff;
                                                  //   $remain2 = $difftim;
                                                  // }     
                                                  $courseFound = 0;
                                                  foreach($allotedCourses as $course){
                                                    if($course->item_id == $coursedata->id){
                                                      $datetime1 = new DateTime($course->expiry_date);
                                                      date_default_timezone_set('Asia/Kolkata');
                                                      $now = $currentTime = date('Y-m-d H:i:s');
                                                      $datetime2 = new DateTime($now);
                                                      $interval = date_diff($datetime2,$datetime1);
                                                                        $difftim = $interval->format('%R%a%h%i%s');
                                                      $diff = $interval->format('%R%a');
                                                      $remain = $diff;
                                                      $remain2 = $difftim;
                                                      $courseFound = 1;
                                                      break;
                                                    }
                                                  }
                                                ?>
                        <div class="col-md-4 courseCard courseCat_{{$sub_catdata['id']}}" data-difficulty="{{$coursedata->difficulty_id}}">
                          <div class="best-course-pic-text position-relative border">
                            
                                

                                    <a  <?php if($courseFound ==1 && $remain2 <= 0 ){ ?> href="#" <?php }else{ ?> href="{{ route('courses.show', [$coursedata->slug]) }}" <?php } ?>>
                                    <div class="best-course-pic position-relative overflow-hidden"  
                                   @if($coursedata->course_image != "") style="background-image: url({{asset('storage/uploads/'.$coursedata->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>

                                                @if(isset($level))
                        												@foreach($level as $leveldata)
                        												@if(($coursedata->difficulty_id)==($leveldata->id))
                        												<div class="course-tooltip1">
                        													<span class="tooltip-label1 float-right">{{$leveldata->name}}</span>
                        												</div>
                        												@endif
                        												@endforeach
                        												@endif
                                                
                                                
                                                @if($courseFound ==1)
                                                <div class="course-tooltip1">
                                                    <span class="tooltip-label1 float-left">Assigned</span>
                                                </div>
                                                @endif
                                                
                                                @if($coursedata->course_type==1)
                                                <div class="course-tooltip1 allocated">
                                                    <span class="tooltip-label1 float-right">In-House</span>
                                                </div>
                                                @endif

                                                <!-- @if($courseFound ==1)
                                                  @if($courseFound ==1)
                                                  <div class="course-tooltip1 allocated">
                                                      <span class="tooltip-label1 float-left">Mandatory</span>
                                                  </div>
                                                  @else
                                                  <div class="course-tooltip1 allocated">
                                                      <span class="tooltip-label1 float-left">Optional</span>
                                                  </div>
                                                  @endif
                                                @endif -->
                                  <div class="course-rate ul-li">
                                      <ul>
                                          @for($i=1; $i<=(int)$coursedata->rating; $i++)
                                              <li><i class="fas fa-star"></i></li>
                                          @endfor
                                      </ul>
                                  </div>
                                </div>
                                </a>
                                
                              
                              <div class="best-course-text d-inline-block w-100 p-2">
                                  <div class="course-title headline relative-position" style="margin-top: 2px;">
                                      <h5>
                                          <a class="customtooltip" title="{{$coursedata->title}}" <?php if($courseFound ==1 && $remain2 <= 0 ){ ?> href="#" <?php }else{ ?> href="{{ route('courses.show', [$coursedata->slug]) }}" <?php } ?>> @if(strlen(strip_tags($coursedata->title))>25){{substr(strip_tags(ucwords($coursedata->title)), 0, 22)}}...@else{{strip_tags(ucwords($coursedata->title))}}@endif</a>
                                      </h5>
                                      
                                  </div>
                                  <div class="course-meta d-inline-block w-100 ">
                                      <div class="d-inline-block w-100 0 mt-2">
										                        <div class="row">
                                              <?php $ratingChk = 0; ?>
                                                @if(isset($rating))
                                                @foreach($rating as $item)
                                                @if(($item->reviewable_id)==($coursedata->id))
                                                <div class="col-md-12">
                                                    <span class="course-category" style="display: flex;">
                                                        <!-- <div class="course-rate ul-li"> -->
                                                        <h6 style="flex: 1;">Average Rating</h6>        
                                                        @if(isset($item->rating))
                                                        <ul class="ratingStar">
                                                            @for($i=1; $i<=(int)$item->rating; $i++)
                                                            <li><i class="fa fa-star"></i></li>
                                                            @endfor
                                                        </ul>
                                                        @endif
                                                    </span>
                                                </div>
                                                <?php $ratingChk = 1; ?>
                                                  @break
                                                @endif
                                                @endforeach
                                                @endif
                                                @if($ratingChk == 0)
                                                <div class="col-md-12">
                                                    <span class="course-category" style="display: flex;">
                                                        <!-- <div class="course-rate ul-li"> -->
                                                        <h6 style="flex: 1;">Average Rating</h6>        
                                                        <ul class="ratingStar">
                                                          <li>-NA-</li>
                                                        </ul>
                                                    </span>
                                                </div>
                                                @endif
                                            </div>
                                            <div class="row">    
                                                <div class="col-md-12">
                                                   
                                                    <span class="course-author float-right">
                                                        
                                                        <?php $trainees=$coursedata->students()->get(); ?>
                                                        {{ count($trainees) }}
                                                        @lang('labels.backend.dashboard.students')
                                                    </span>
                                                    @if($courseFound ==1)
                                                    @if($remain2 <= 0)
                                                    <span>
                                                    <p style="margin-bottom: auto;font-size: 13px;" class="courseexpired">Expired <a style="color: black">|</a><a class="renewal" data-iD="{{$coursedata->id}}" id="date_{{$coursedata->id}}" href="#" data-course="{{$coursedata->id}}" style="color: green" data-toggle="popover" title="<div style='flex: 1;'>{{$coursedata->title}} </div><div class='close_popover'>&times</div>" data-content='<div id="popover-content">
                                                                            <form role="form" method="post" action="{{url("user/renewCourse")}}">
                                                                                @csrf
                                                                                <div class="form-group">
                                                                                    <label>Select Extension Date</label>
                                                                                    <div class="input-group dateP" id="datetimepicker1">
                                                                                        <input disabled type="text" id="datepicker123" class="form-control " placeholder="Select Date" />
                                                                                        <i class="fas fa-calendar" style="scale: 2;" aria-hidden="true"></i>
                                                                                    </div>
                                                                                        <input type="hidden" name="course_year" id="datepicker1" class="form-control">
                                                                                        <input type="hidden" name="idx1" id="index1" class="form-control">
                                                                                        <input type="hidden" name="idx2" id="index2" class="form-control">
                                                                                        <input type="hidden" name="idx3" id="index3" class="form-control">
                                                                                        <input type="hidden" name="course_code" value="{{$coursedata->id}}"/>
                                                                                    
                                                                                     <div id="datepicker_{{$coursedata->id}}" style="display: none;"></div>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <button class="btn btn-primary btn-block renewal_button" id="submit_{{$coursedata->id}}" onClick="processingLoader()"disabled>Renew Course</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>'> RENEW COURSE</a></p>
                                                    </span>
                                                    @endif
                                                    @else
                                                    <span>
                                                      <p style="margin-bottom: auto;font-size: 13px; color: white;" class="courseexpired unselectable">|</p>
                                                    </span>
                                                    @endif
                                                    
                                                </div>
                                                 
                                            </div>
                                      </div>
                                      

                                     



                                         
                                        <div class="progress my-2">
                                          @if($coursedata->progress()>100)
                                            <div class="progress-bar"
                                               style="width:100%">100
                                              %
                                              @lang('labels.backend.dashboard.completed')
                                            </div>
                                          @else
                                          <div class="progress-bar"
                                               style="width:{{$coursedata->progress() }}%">{{ $coursedata->progress()  }}
                                              %
                                              @lang('labels.backend.dashboard.completed')
                                          </div>
                                          @endif
                                       </div>
                                       
                                       @if($coursedata->progress() >= 100)
                                          @if(!$coursedata->isUserCertified())
                                              <form method="post"
                                                    action="{{route('admin.certificates.generate')}}">
                                                  @csrf
                                                  <input type="hidden" value="{{$coursedata->id}}"
                                                         name="course_id">
                                                  <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold"
                                                          id="finish">@lang('labels.frontend.course.finish_course')</button>
                                              </form>
                                          @else
                                              <div class="alert alert-success px-1 text-center mb-0" style="margin-top: 0.2rem;">
                                                  @lang('labels.frontend.course.certified')
                                              </div>
                                          @endif
                                      @else
                                      <div class="alert alert-success px-1 text-center mb-0 unselectable" style="display:block; margin-top: 0.2rem; display:block;color: white;background-color: white;border-color: white;">
                                         Please Complete the course for Certification
                                      </div>
                                      @endif
                                      
                                      
                                  </div>
                              </div>
                          </div>
                      </div>     
                      @endforeach
                      @else
                      <div class="col-md-12">
                          <div class="best-course-pic-text position-relative">
                            <br>
                            <h4 class="text-center text-uppercase">Loading...</h4>
                          </div>
                        </div>
                      
                      @endif
                      </div>


                    </div>
                  @endforeach
                </div>
              </div>
        </div>
            @endforeach
          @endif
      </div>
    </div>
  </div>
    @endforeach
  @endif
</div>  
 </div>
 
</body>
<!-- new banner ends -->
  
<script src="{{asset('assets/js/jquery-ui.js')}}"></script>
<script src="{{asset('assets/js/jquery-1.12.4.js')}}"></script>


<script>
  $( function() {
    $( ".tracks" ).tabs({
      // collapsible: true,
      active: <?php if(Session::has('index1')){echo Session::get('index1');}else{ echo 0;}  ?>,
      activate: function(event, ui) {
        //localStorage.setItem("currentIdx1", $(this).tabs('option', 'active'));
                $('#index_1').val($(this).tabs('option', 'active'));
                $('.category').tabs('option', 'active', '0');
            }  
    });
    $( ".category" ).tabs({
      // collapsible: true,
      active: <?php if(Session::has('index2')){echo Session::get('index2');}else{ echo 0;}  ?>,
      activate: function(event, ui) {
        //localStorage.setItem("currentIdx2", $(this).tabs('option', 'active'));
                $('#index_2').val($(this).tabs('option', 'active'));
                $('.subcategory').tabs('option', 'active', '0');
            }  
      
    });
    $( ".subcategory" ).tabs({
      // collapsible: true,
      active: <?php if(Session::has('index3')){echo Session::get('index3');}else{ echo 0;}  ?>,
      activate: function(event, ui) {
        //localStorage.setItem("currentIdx3", $(this).tabs('option', 'active'));
                $('#index_3').val($(this).tabs('option', 'active'));
            } 
     
    });
    openParentTab();
  } );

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
<!-- <script>
$(document).ready(function () {
    $(".renewal").popover({                                         //Initiate content Text To HTML for all Popovers, once on Document Ready
            html: true
        });
    $(".renewal").on('click',function(){
        var nam = $(this).attr('data-iD');
        var elem = this;
        $(this).popover();
        $(".close_popover").on('click',function(){
                $(elem).popover('hide');
        });
        $(this).popover().on('shown.bs.popover', function () {
            $('.dateP').off().on('click',function(){
                if($("#datepicker_"+nam).css("display") == "none"){
                    $("#datepicker_"+nam).datepicker(
                    {   
                        onSelect: function(dateText, inst) {
                                $('#datepicker1').val(dateText);
                                $('#index1').val($("#index_1").val());
                                $('#index2').val($("#index_2").val());
                                $('#index3').val($("#index_3").val());
                                //console.log($(".subcategory").tabs('option', 'active'));
                                $('#datepicker123').val(dateText);
                                $('#submit_'+nam).attr('disabled',false);
                                    },
                        minDate:'0',
                        maxDate: "{{date_format(date_add(date_create(date('Y-m-d')), date_interval_create_from_date_string('1 month')),'Y-m-d')}}",
                        dateFormat: 'yy-mm-dd',            
                    });
                    $("#datepicker_"+nam).css("display","flex");
                }else{
                    $("#datepicker_"+nam).css("display","none");
                }
            
            });
            
        });
    });

});
</script> -->
<script>
//filter functionality currently hidden
    // $(".go").off().on('click',function(){
    //   var catId = $(this).attr('data-category');
    //   var diffID = $(this).attr('data-difficulty');
    //   // $('.courseCat_'+catId).each(function(){
    //   //       $(this).show();
    //   //   });
    //   if(diffID != 0){
    //     $('.courseCat_'+catId).each(function(){
    //       var difficulty = $(this).attr('data-difficulty');
    //       if($(this).attr('data-difficulty') != diffID){
    //         $(this).hide();
    //       }else{
    //         $(this).show();
    //       }
    //     });
    //   }else{
    //     $(".courseCard").show();
    //   }
    // });
</script>
<!-- <script>
$(document).ready(function(){ 
  $(".ui-tabs-tab").on('click',function(){                    //add close all popovers here
    $('.renewal').popover('hide');
    $('.courseCard').each(function(){
      $(this).show();
    });
    $('.difficulty').val("");
  });
});
</script> -->
<script>
$(document).ready(function(){
  $('body').prepend('<div class="processing_bg" style="background-color: #0000004d;height: 100%;width: 100%;position: fixed;z-index: 2000;display: flex;justify-content: center;align-items: center;"><div class="card loading" style="align-items: center;justify-content: center;display: flex;flex-direction: column;max-width: min-content;"><div class="card-body" style="text-align: center;"><div class="loader"></div>Processing ...</div></div></div>');
  $('.processing_bg').hide();
});
</script>
<script>
function processingLoader(){
    $('.processing_bg').show();
}
</script>
<script>
$(document).ready(function(){ 
  $(".ui-tabs-tab").on('click',function(){
    $(".go").removeClass('on-selected');
    $('.filterError').hide();
    if($(this).attr('aria-selected') == 'true'){
      var track = $(this).find('a').attr('data-trk');
      var cat = $(this).find('a').attr('data-cat');
      var subcat = $(this).find('a').attr('data-sub');



      var ajaxReq = $.ajax({
                      url:"{{url('user/getSelfEnrollCourses')}}",
                      dataType: "json",
                      type: "POST",
                      data:{ track:track, cat:cat, subcat:subcat, _token:"{{csrf_token()}}" },
                      beforeSend: function(ajaxReq){
                        $('.filterError').hide();
                        if($('#subcategory'+subcat).find('.row').find('.courseCard').length >0){
                          ajaxReq.abort();
                        }else{
                          var loading = '<div class="col-md-12"><div class="best-course-pic-text position-relative"><br><h4 class="text-center text-uppercase">Loading...</h4></div></div>'
                          $('#subcategory'+subcat).find('.row').html('');
                          $('#subcategory'+subcat).find('.row').append(loading);
                        }
                      },
                      success: function (data,status,response) {
                        var row = $('#subcategory'+subcat).children('.row').first();
                        $('#subcategory'+subcat).find('.row').html('');

                        var filterError = '<div class="col-md-12 filterError" style="display:none;"><div class="best-course-pic-text position-relative"><br><h4 class="text-center text-uppercase">No Courses of this Difficulty</h4></div></div>'
                        $('#subcategory'+subcat).find('.row').append(filterError);
                        $('#subcategory'+subcat).find('.ftrContainer').show();


                        if(response.responseJSON.length > 0){

                          $(response.responseJSON).each(function(key,value){
                            $(row).append(value);
                          });

                          $(row).find('.courseCard').hide();
                          $(row).find('.courseCard').fadeIn("slow");

                          //Creating Event for Popover Functionality

                          $(".renewal").popover({                                         //Initiate content Text To HTML for all Popovers,
                            html: true
                          });
                          $(".renewal").on('click',function(){
                              var nam = $(this).attr('data-iD');
                              var elem = this;
                              $(this).popover();
                              $(".close_popover").on('click',function(){
                                      $(elem).popover('hide');
                              });
                              $(this).popover().on('shown.bs.popover', function () {
                                  $('.dateP').off().on('click',function(){
                                      if($("#datepicker_"+nam).css("display") == "none"){
                                          $("#datepicker_"+nam).datepicker(
                                          {   
                                              onSelect: function(dateText, inst) {
                                                      $('#datepicker1').val(dateText);
                                                      $('#index1').val($("#index_1").val());
                                                      $('#index2').val($("#index_2").val());
                                                      $('#index3').val($("#index_3").val());
                                                      //console.log($(".subcategory").tabs('option', 'active'));
                                                      $('#datepicker123').val(dateText);
                                                      $('#submit_'+nam).attr('disabled',false);
                                                          },
                                              minDate:'0',
                                              maxDate: "{{date_format(date_add(date_create(date('Y-m-d')), date_interval_create_from_date_string('1 month')),'Y-m-d')}}",
                                              dateFormat: 'yy-mm-dd',            
                                          });
                                          $("#datepicker_"+nam).css("display","flex");
                                      }else{
                                          $("#datepicker_"+nam).css("display","none");
                                      }
                                  
                                  });
                                  
                              });
                          });

                          //Creating Secondary Event for Popover

                          $(".ui-tabs-tab").on('click',function(){                    //add close all popovers here
                            $('.renewal').popover('hide');
                            $('.courseCard').each(function(){
                              $(this).show();                                         //show all courses on tab change
                            });
                            $('.difficulty').val("");
                          });

                          //Creating Secondary Event for Filter

                          $(".go").off().on('click',function(){
                            var check = 0;
                            $('.filterError').hide();
                            $(".go").removeClass('on-selected');
                            $(this).addClass('on-selected');
                            var catId = $(this).attr('data-category');
                            var diffID = $(this).attr('data-difficulty');
                            // $('.courseCat_'+catId).each(function(){
                            //       $(this).show();
                            //   });
                            if(diffID != 0){
                              $('.courseCat_'+catId).each(function(){
                                var difficulty = $(this).attr('data-difficulty');
                                if($(this).attr('data-difficulty') != diffID){
                                  $(this).hide();
                                }else{
                                  $(this).show();
                                  check = 1;
                                }
                              });
                            }else{
                              $(".courseCard").show();
                              check = 1;
                            }
                            if(check == 0){
                              $('.filterError').show();
                            }
                          });


                        }else{
                          var NoCourse = '<div class="col-md-12"><div class="best-course-pic-text position-relative"><br><h4 class="text-center text-uppercase">No Courses Found in this Category</h4></div></div>'
                          $('#subcategory'+subcat).find('.row').html('');
                          $('#subcategory'+subcat).find('.row').append(NoCourse);
                        }
                      },
                      error: function (xhr,status,err) {
                          var errorShow = '<div class="col-md-12"><div class="best-course-pic-text position-relative"><br><h4 class="text-center text-uppercase">A Network Error Occoured, Please Reload the Page</h4></div></div>'
                          $('#subcategory'+subcat).find('.row').html('');
                          $('#subcategory'+subcat).find('.row').append(errorShow);
                      },
                  });
    }
  });
})
</script>
<script>
  $(function(){  
    //=================================================Running only Once Before Document Ready=============================
    var elem = $('.tabtrackContent[aria-hidden = "false"]').find('.tabContent[aria-hidden = "false"]').find('li[aria-selected="true"]').find('a');
    
    var track = $(elem).attr('data-trk');
    var cat = $(elem).attr('data-cat');
    var subcat = $(elem).attr('data-sub');

    var ajaxReq =  $.ajax({
                      url:"{{url('user/getSelfEnrollCourses')}}",
                      dataType: "json",
                      type: "POST",
                      data:{ track:track, cat:cat, subcat:subcat, _token:"{{csrf_token()}}" },
                      beforeSend: function(ajaxReq){
                        $('.filterError').hide();
                        if($('#subcategory'+subcat).find('.row').find('.courseCard').length >0){
                          ajaxReq.abort();
                        }else{
                          var loading = '<div class="col-md-12"><div class="best-course-pic-text position-relative"><br><h4 class="text-center text-uppercase">Loading...</h4></div></div>'
                          $('#subcategory'+subcat).find('.row').html('');
                          $('#subcategory'+subcat).find('.row').append(loading);
                        }
                      },
                      success: function (data,status,response) {
                        var row = $('#subcategory'+subcat).children('.row').first();
                        $('#subcategory'+subcat).find('.row').html('');

                        var filterError = '<div class="col-md-12 filterError" style="display:none;"><div class="best-course-pic-text position-relative"><br><h4 class="text-center text-uppercase">No Courses of this Difficulty</h4></div></div>'
                        $('#subcategory'+subcat).find('.row').append(filterError);
                        $('#subcategory'+subcat).find('.ftrContainer').show();

                        if(response.responseJSON.length > 0){

                          $(response.responseJSON).each(function(key,value){
                            $(row).append(value);
                          });
                          $(row).find('.courseCard').hide();
                          $(row).find('.courseCard').fadeIn("slow");
                          //Creating Event for Popover Functionality

                          $(".renewal").popover({                                         //Initiate content Text To HTML for all Popovers, once on Document Ready
                            html: true
                          });
                          $(".renewal").on('click',function(){
                              var nam = $(this).attr('data-iD');
                              var elem = this;
                              $(this).popover();
                              $(".close_popover").on('click',function(){
                                      $(elem).popover('hide');
                              });
                              $(this).popover().on('shown.bs.popover', function () {
                                  $('.dateP').off().on('click',function(){
                                      if($("#datepicker_"+nam).css("display") == "none"){
                                          $("#datepicker_"+nam).datepicker(
                                          {   
                                              onSelect: function(dateText, inst) {
                                                      $('#datepicker1').val(dateText);
                                                      $('#index1').val($("#index_1").val());
                                                      $('#index2').val($("#index_2").val());
                                                      $('#index3').val($("#index_3").val());
                                                      //console.log($(".subcategory").tabs('option', 'active'));
                                                      $('#datepicker123').val(dateText);
                                                      $('#submit_'+nam).attr('disabled',false);
                                                          },
                                              minDate:'0',
                                              maxDate: "{{date_format(date_add(date_create(date('Y-m-d')), date_interval_create_from_date_string('1 month')),'Y-m-d')}}",
                                              dateFormat: 'yy-mm-dd',            
                                          });
                                          $("#datepicker_"+nam).css("display","flex");
                                      }else{
                                          $("#datepicker_"+nam).css("display","none");
                                      }
                                  
                                  });
                                  
                              });
                          });

                          //Creating Secondary Event for Popover

                          $(".ui-tabs-tab").on('click',function(){                    //add close all popovers here
                            $('.renewal').popover('hide');
                            $('.courseCard').each(function(){                         //show all courses on tab change
                              $(this).show();
                            });
                            $('.difficulty').val("");
                          });

                          //Creating Secondary Event for Filter

                          $(".go").off().on('click',function(){
                            var check = 0;
                            $('.filterError').hide();
                            $(".go").removeClass('on-selected');
                            $(this).addClass('on-selected');
                            var catId = $(this).attr('data-category');
                            var diffID = $(this).attr('data-difficulty');
                            // $('.courseCat_'+catId).each(function(){
                            //       $(this).show();
                            //   });
                            if(diffID != 0){
                              $('.courseCat_'+catId).each(function(){
                                var difficulty = $(this).attr('data-difficulty');
                                if($(this).attr('data-difficulty') != diffID){
                                  $(this).hide();
                                }else{
                                  $(this).show();
                                  check = 1;
                                }
                              });
                            }else{
                              $(".courseCard").show();
                                check = 1;

                            }
                            if(check == 0){
                              $('.filterError').show();
                            }
                          });



                        }else{
                          var NoCourse = '<div class="col-md-12"><div class="best-course-pic-text position-relative"><br><h4 class="text-center text-uppercase">No Courses Found in this Category</h4></div></div>'
                          $('#subcategory'+subcat).find('.row').html('');
                          $('#subcategory'+subcat).find('.row').append(NoCourse);
                        }
                      },
                      error: function (xhr,status,err) {
                          var errorShow = '<div class="col-md-12"><div class="best-course-pic-text position-relative"><br><h4 class="text-center text-uppercase">A Network Error Occoured, Please Reload the Page</h4></div></div>'
                          $('#subcategory'+subcat).find('.row').html('');
                          $('#subcategory'+subcat).find('.row').append(errorShow);
                      },
                  });
  });
</script>
@endsection




