@extends('backend.layouts.app')
@section('title', __('labels.backend.feedbacks.title').' | '.app_name())
@push('after-styles')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/jquery-ui.css')}}">

    <style>
.text-danger {
    color: #dc3545!important;
}
.form-check-input:disabled ~ .form-check-label {
     color: #000; 
}
.myfeeds{
     color: #000; 

}
      
        .NewCustomModal .modal-header {
            background: #da2d29;
            color: #fff;
            padding: 10px 15px;
        }
        .select2-container--default .select2-selection--single {
            height: 35px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 35px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 35px;
        }

        .bootstrap-tagsinput {
            width: 100% !important;
            display: inline-block;
        }

        .bootstrap-tagsinput .tag {
            line-height: 1;
            margin-right: 2px;
            background-color: #2f353a;
            color: white;
            padding: 3px;
            border-radius: 3px;  
        }
		.star-rating {
		  line-height:32px;
		  font-size:1.25em;
		  display: inline-block;
		}
    .ui-tabs-collapsible .ui-tabs-nav li.ui-tabs-active .ui-tabs-anchor {
            font-size: 16px;
            font-weight: 600;
        }
        .ui-tabs .ui-tabs-nav .ui-tabs-anchor {
            font-size: 16px;
            font-weight: 600;
        }
		.star-rating .fa-star{color: yellow;}
    body,li,a,h6,span,h4,p,table,tr,button,select,div,label,input{
          font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .active > td {
          font-weight: 700;
          text-transform: uppercase;
        }
    </style>

@endpush

@section('content')
    
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.feedbacks.create')</h3>
            @if (Session::has('message'))
                <div class="alert alert-success">{{ Session::get('message') }}</div>
            @endif
            <!--div class="float-right">
                @foreach($year as $y)
                        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$y->year}}</p>
                @endforeach
                
            </div-->
            <!-- <div class="float-right">
                <a href="{{ route('admin.crt.index') }}"
                   class="btn btn-success">@lang('labels.backend.crts.view')</a>
            </div> -->
            @csrf
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-12">
              <div class="tracks" style="margin: 10px;">
                <ul>
                    <li><a class="submitted" href="#submitted">@lang('labels.backend.feedbacks.submitted_list')</a></li>
                    <li><a class="pending" href="#pending">@lang('labels.backend.feedbacks.pending_list')</a></li>
                </ul>
                
              <div class="tabContainer" style="overflow:auto">
                <div id="submitted"  class="tabtrackContent">
                  <table id="submittedTable" class="table table-bordered table-striped  dt-select ">
                    <thead>
                      <tr>
                       
                          <th>@lang('labels.general.sr_no')</th>
                          <th>Training Category</th>
                          <th>@lang('labels.backend.trainings.fields.title')</th>
                          <th>Training Venue</th>
                          <th>Organiser</th>  
                          <th>Training Duration (DD-MM-YYYY)</th>
                          <th>@lang('labels.backend.trainings.fields.last_nominee') (DD-MM-YYYY)</th>  
                          <th>Mode Of Training</th>
                          <th>@lang('labels.backend.trainings.fields.nomination_form')</th> 
                          <th>Request Sought From</th>  
                          <th>@lang('strings.backend.general.actions')</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
                <div id="pending"  class="tabtrackContent">
                  <table id="pendingTable" class="table table-bordered table-striped  dt-select ">
                    <thead>
                      <tr>
                       
                          <th>@lang('labels.general.sr_no')</th>
                          <th>Training Category</th>
                          <th>@lang('labels.backend.trainings.fields.title')</th>
                          <th>Training Venue</th>
                          <th>Organiser</th>  
                          <th>Training Duration (DD-MM-YYYY)</th>
                          <th>@lang('labels.backend.trainings.fields.last_nominee') (DD-MM-YYYY)</th>  
                          <th>Mode Of Training</th>
                          <th>@lang('labels.backend.trainings.fields.nomination_form')</th> 
                          <th>Request Sought From</th>  
                          <th>@lang('strings.backend.general.actions')</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
              </div>
              </div>

              

                
            </div>
        </div>
    </div>

<!-- View Submitted Feedback -->    
  <div class="modal CustomModal" id="feedbacksuser">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Feedback Submitted <!-- By <span id="uname"></span> --> on <span id="trainingname"></span> held at <span id="venue"></span> during <span id="time"></span></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
          <table class="table table-bordered">
            <tbody>
              <tr class="header active">
                <td colspan="">@lang('labels.backend.feedbacks.fields.topic1')</td>
              </tr>
              <tr style="display:table-row;">
                <td class="training"></td> 
              </tr>   
              <tr class="header active">
                <td colspan="">@lang('labels.backend.feedbacks.fields.faculties1')</td>
              </tr>
              <tr style="display: table-row;">
                <td class="quality"></td>
              </tr>
              <tr class="header active">
                <td colspan="">@lang('labels.backend.feedbacks.fields.prospective1')</td>
              </tr>
              <tr style="display: table-row;">
                <td class="future">Future</td>
              </tr>
              <tr class="header active">
                <td colspan="">@lang('labels.backend.feedbacks.fields.rate1')</td>
              </tr>
              <tr style="display: table-row;">
                <td class="bg-td"><b>@lang('labels.backend.feedbacks.fields.structure') :</b> <span class="course"></span><br><b>@lang('labels.backend.feedbacks.fields.interaction') :</b> <span class="interaction"></span><br><b>@lang('labels.backend.feedbacks.fields.content') :</b> <span class="venue"></span>
                </td>
              </tr>
              <tr class="header active">
                <td colspan="">@lang('labels.backend.feedbacks.fields.arrangement1')</td>
              </tr>
              <tr style="display: table-row;">
                <td class="arrangement"></td>
              </tr>
              <tr class="header active">
                <td colspan="">@lang('labels.backend.feedbacks.fields.coordination1')</td>
              </tr>
              <tr style="display: table-row;">
                <td class="coordinatio"></td>
              </tr>
              <tr class="header active">
                <td colspan="">@lang('labels.backend.feedbacks.fields.suggestions')</td>
              </tr>
              <tr style="display: table-row;">
                <td class="suggestions"></td>  
              </tr>
            </tbody>
          </table>
        </div>        
      </div>
    </div>
  </div>

<!-- View New Submitted Feedback -->    
<div class="modal NewCustomModal" id="newfeedbacksuser">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title  NewFeed"></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
          <table class="table table-bordered table-striped myfeedback">
            <tbody class="myfeeds">
            </tbody>
          </table>
        </div>        
      </div>
    </div>
  </div>
  

<!--  Submit Feedback -->    
  <div class="modal CustomModal" id="submitfeedback">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Submit Your Valuable Feedback </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
          {{ html()->form('post', route('admin.trainings.feedbacksave'))->acceptsFiles()->class('form-horizontal')->open() }}
            
                <div class="form-group row" >   
                <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('z',trans('labels.backend.feedbacks.fields.topic'), ['class' => 'control-label']) !!}
                   {!! Form::textarea('topic', old('topic'), ['class' => 'form-control restrict','rows' => 4, 'cols' => 54, 'placeholder' => trans('labels.backend.feedbacks.fields.feedback_placeholder')]) !!}

                   <!-- {!! Form::label('z',trans('labels.backend.feedbacks.fields.ratings'), ['class' => 'control-label']) !!} -->
                   <?php
                   /* $review=(object)['rate'=>3];
                    for($i=0; $i<5; ++$i){
                    echo '<i class="fa fa-star',($review->rate<=$i?'-o':''),'" aria-hidden="true"></i>';
                    }*/
          ?>
                    <!-- <div class="star-rating topic-rating">
                        <span class="fa fa-star-o" data-rating="1"></span>
                        <span class="fa fa-star-o" data-rating="2"></span>
                        <span class="fa fa-star-o" data-rating="3"></span>
                        <span class="fa fa-star-o" data-rating="4"></span>
                        <span class="fa fa-star-o" data-rating="5"></span>
                        <input type="hidden" name="topic_rating" class="rating-value" value="0">
                    </div> -->
                </div>
                <input type="hidden" name="training_id" id="training_id" >
                  <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('z',trans('labels.backend.feedbacks.fields.faculties'), ['class' => 'control-label']) !!}
                   {!! Form::textarea('faculties', old('faculties'), ['class' => 'form-control restrict','rows' => 4, 'cols' => 54, 'placeholder' => trans('labels.backend.feedbacks.fields.feedback_placeholder')]) !!}

                   <!-- {!! Form::label('z',trans('labels.backend.feedbacks.fields.ratings'), ['class' => 'control-label']) !!} -->
                   <?php
            /*$review=(object)['rate'=>3];
                    for($i=0; $i<5; ++$i){
                    echo '<i class="fa fa-star',($review->rate<=$i?'-o':''),'" aria-hidden="true"></i>';
                    }*/
          ?>
                    <!-- <div class="star-rating faculties-rating">
                        <span class="fa fa-star-o" data-rating="1"></span>
                        <span class="fa fa-star-o" data-rating="2"></span>
                        <span class="fa fa-star-o" data-rating="3"></span>
                        <span class="fa fa-star-o" data-rating="4"></span>
                        <span class="fa fa-star-o" data-rating="5"></span>
                        <input type="hidden" name="faculties_rating" class="rating-value" value="0">
                    </div> -->
                </div>
                 <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('z',trans('labels.backend.feedbacks.fields.prospective'), ['class' => 'control-label']) !!}
                   {!! Form::textarea('prospective', old('prospective'), ['class' => 'form-control restrict','rows' => 4, 'cols' => 54, 'placeholder' => trans('labels.backend.feedbacks.fields.feedback_placeholder')]) !!}                   
                </div>

                <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('z',trans('labels.backend.feedbacks.fields.rate'), ['class' => 'control-label']) !!}
                    <br>
                    <b>{!! Form::label('z',trans('labels.backend.feedbacks.fields.structure').":", ['class' => 'control-label','style'=>'font-size: initial;']) !!} </b>
                    {{ Form::radio('structure', 0) }} Poor
                    {{ Form::radio('structure', 1) }} Fair
                    {{ Form::radio('structure', 2) }} Good
                    {{ Form::radio('structure', 3) }} Very Good
                    {{ Form::radio('structure', 4) }} Excellent
                    <br>
                    <b>{!! Form::label('z',trans('labels.backend.feedbacks.fields.interaction').":", ['class' => 'control-label','style'=>'font-size: initial;']) !!} </b>
                    {{ Form::radio('interaction', 0) }} Poor
                    {{ Form::radio('interaction', 1) }} Fair
                    {{ Form::radio('interaction', 2) }} Good
                    {{ Form::radio('interaction', 3) }} Very Good
                    {{ Form::radio('interaction', 4) }} Excellent
                    <br>
                    <b>{!! Form::label('z',trans('labels.backend.feedbacks.fields.content').':', ['class' => 'control-label','style'=>'font-size: initial;']) !!} </b>
                    {{ Form::radio('content', 0) }} Poor
                    {{ Form::radio('content', 1) }} Fair
                    {{ Form::radio('content', 2) }} Good
                    {{ Form::radio('content', 3) }} Very Good
                    {{ Form::radio('content', 4) }} Excellent

                    <br>
                    <div class="venue">
                      <b>{!! Form::label('z',trans('labels.backend.feedbacks.fields.venue').':', ['class' => 'control-label','style'=>'font-size: initial;']) !!} </b>
                      {{ Form::radio('venue', 0) }} Poor
                      {{ Form::radio('venue', 1) }} Fair
                      {{ Form::radio('venue', 2) }} Good
                      {{ Form::radio('venue', 3) }} Very Good
                      {{ Form::radio('venue', 4) }} Excellent
                    </div>
                </div>
                
                <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('z',trans('labels.backend.feedbacks.fields.arrangement'), ['class' => 'control-label']) !!}
                   {!! Form::textarea('arrangement', old('arrangement'), ['class' => 'form-control restrict','rows' => 4, 'cols' => 54, 'placeholder' => trans('labels.backend.feedbacks.fields.feedback_placeholder')]) !!}
                   
                </div>
                  <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('z',trans('labels.backend.feedbacks.fields.coordination'), ['class' => 'control-label']) !!}
                   {!! Form::textarea('coordination', old('coordination'), ['class' => 'form-control restrict','rows' => 4, 'cols' => 54, 'placeholder' => trans('labels.backend.feedbacks.fields.feedback_placeholder')]) !!}
                   
                 <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('z',trans('labels.backend.feedbacks.fields.suggestions'), ['class' => 'control-label']) !!}
                   {!! Form::textarea('suggestions', old('suggestions '), ['class' => 'form-control restrict','rows' => 4, 'cols' => 54, 'placeholder' => trans('labels.backend.feedbacks.fields.feedback_placeholder')]) !!}
                </div>
                 
            </div>
    
                </div>
                  @if(count($attendance) > 0)
                    <div class="form-group row justify-content-center" id="subbtn">
                            {{ form_submit(__('buttons.general.crud.submit')) }}
                    </div><!--col-->
                    @endif
                
          {{ html()->form()->close() }}
        </div>        
      </div>
    </div>
  </div>  
  <!--  Submit New Feedback -->    
  <div class="modal NewCustomModal" id="givefeedback">
    <div class="modal-dialog modal-lg" style="width:60%">
    <div class="modal-header">
          <h4 class="modal-title newCustomTitle" ></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div> 
      <div class="modal-content">
               
        <div class="modal-body">
          {{ html()->form('post', route('admin.feedbacks.savefeedback'))->class('form-horizontal savefeedback')->open() }}
          <table class="table table-bordered table-striped">
            <tr>
              <td><label for="z" class="control-label" style="font-size: initial;" ><strong>Name:</strong></label></td>
              <td><span class="username"></span></td>
              <td><label for="z" class="control-label" style="font-size: initial;"><strong>Emp. Code:</strong></label></td>
              <td><span class="empcode"></span></td>
            </tr>
            <tr>
              <td><label for="z" class="control-label" style="font-size: initial;"><strong>Email:</strong></label></td>
              <td><span class="email"></span></td>
              <td><label for="z" class="control-label" style="font-size: initial;"><strong>Place of Posting:</strong></label></td>
              <td><span class="placeofposting"></span></td>
            </tr>
          </table>
          <br/>
          <h5><strong>Feedback on Presentations:</strong></h5>
          <p class="text-danger">(Click against the digits, 5 indicates the highest grade)*<br/>(All fields are mandatory)*</p>                   

                <div class="form-group  ">                  
                <input type="hidden" name="crt" id="crt" value="">
                <table class="table table-bordered table-striped ">
                  <tbody class="feedbackfield"></tbody>
                </table>
                </div>
                  @if(count($attendance) > 0)
                    <div class="form-group row justify-content-center" id="subbtn">
                            {{ form_submit(__('buttons.general.crud.submit')) }}
                    </div>
                    @endif 
                
          {{ html()->form()->close() }}
          </div>      
      </div>
    </div>
  </div> 

<script src="{{asset('assets/js/jquery-ui.js')}}"></script>
<script src="{{asset('assets/js/jquery-1.12.4.js')}}"></script>
<script>
$(document).ready(function () {
  $( window ).on( "load", filterTable('submitted'));
  $( function() {
        $( ".tracks" ).tabs({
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
                    },0);
                }
            }
        }
    }
    $('.submitted').click(function(){
        filterTable('submitted');
    });
    $('.pending').click(function(){
        filterTable('pending');
    });



    function filterTable(fTable){
        var APP_URL = {!! json_encode(url('/')) !!};
        var tab;
        if(fTable=='submitted'){
            tab=1;
        }
        else if(fTable=='pending'){
            tab=2;
        }

        $.ajax({
            url: APP_URL+'/user/get-training-feedback?filter='+tab,
            type: "GET",
            dataType: "json",
            success:function(data) {
              var tableHtml = '';
              var newtbl='#'+fTable+'Table';
              var myTable = $(newtbl).DataTable();
              myTable.clear();
              $.each(data.data, function(key, val) {
                myTable.row.add( [(key + 1), val.trainingcategory,val.title, val.address, val.parent_office_id, val.start_date+"-"+val.end_date, val.lastnominne,val.mode_of_training, val.training_for,val.design, val.actions] );
              });
              $(newtbl+' tbody').html('');
              myTable.draw();
            }
          });
      }


    
      
    });

$(document).ready(function() {
var $star_rating = $('.star-rating .fa');

var SetRatingStar = function() {
  return $star_rating.each(function(key,val) { 
    if (parseInt($(val).siblings('input.rating-value').val()) >= parseInt($(val).data('rating'))) {
      return $(this).removeClass('fa-star-o').addClass('fa-star');
    } else {
      return $(this).removeClass('fa-star').addClass('fa-star-o');
    }
  });
};

var $topic_rating = $('.topic-rating .fa');
$topic_rating.on('click', function() {
  $topic_rating.siblings('input.rating-value').val($(this).data('rating'));
  return SetRatingStar();
});

var $faculties_rating = $('.faculties-rating .fa');
$faculties_rating.on('click', function() {
  $faculties_rating.siblings('input.rating-value').val($(this).data('rating'));
  return SetRatingStar();
});

var $coordination_rating = $('.coordination-rating .fa');
	$coordination_rating.on('click', function() {
  	$coordination_rating.siblings('input.rating-value').val($(this).data('rating'));
  	return SetRatingStar();
});

var $overall_rating = $('.overall-rating .fa');
	$overall_rating.on('click', function() {
  	$overall_rating.siblings('input.rating-value').val($(this).data('rating'));
  	return SetRatingStar();
});
SetRatingStar();
});
</script>




@push('after-scripts')
<script>
    function submitFeedback(e){
        var APP_URL = '{{url("/")}}';
        var crt_title=e.getAttribute('trtitle');
        var crt_date=e.getAttribute('trdate');
        var id=e.getAttribute('fbvalue');
        var url_route = APP_URL+"/user/feedbacks/seefeedback/"+id;
        
        $.ajax({
        url: url_route,
        type: "GET",
        dataType: "json",
        success:function(data) {
          var field=data.feedbackinput;
          var users=data.userdetail;
          $('.username').text(users.fullname);
          $('.email').text(users.email);
          $('.empcode').text(users.empcode);
          $('.placeofposting').text(users.place_of_posting+', '+users.state);
          $('#crt').val(id);

		console.log(field.length);
            if(field.length>0){
                $('.addedcol').remove();
                $.each(field, function(key, value) {
                var addCol='';
                    addCol += '<tr class="addedcol">'+                  
                    '<td style="width:50%"><label for="z" class="control-label fieldName" style="font-size: initial;"><strong>'+value.title+'</strong><span class="text-danger">*</span></label></td>';
                    if(value.rating){

                      addCol +='<td class="rating form-group">';
                    for(var i=1;i <= 5;i++){
                    addCol +='<div class="form-check form-check-inline" style="padding: 10px">'+
                        '<input class="form-check-input " type="radio" value="'+i+'" name="field['+value.id+']" id="flexRadioDefault1" required>'+
                        '<label class="form-check-label" for="flexRadioDefault1">'+i+'</label>'+
                    '</div>';
                    }
                    addCol += '</td>';
                  }
                  
                    if(value.review){
                      addCol +='<td class="form-group review">';
                    if(value.reviewformat=='textarea'){
                        addCol +='<textarea class="form-control restrict " rows="4" cols="54" placeholder="Please Input Your Response Here" name="field['+value.id+']" required></textarea>';
                    }else if(value.reviewformat=='text'){
                    addCol +=' <input name="field['+value.id+']" type="text" value="" class="form-control " required>';
                    }else if(value.reviewformat=='number'){
                    addCol += '<input name="field['+value.id+']" type="number"  value="" class="form-control  " required>';
                    }else if(value.reviewformat=='checkbox'){
                      if(value.options){
                        var optionfor=JSON.parse(value.options);
                        optionfor.forEach(function(k,v){
                          addCol +=   '<div class="form-check form-check-inline" style="padding: 10px">'+
                        '<input class="form-check-input " type="checkbox" value="'+k+'" name="field['+value.id+'][]" id="inlineCheckbox'+v+'" >'+
                        '<label class="form-check-label" for="inlineCheckbox'+v+'">'+k+'</label>'+
                    '</div>';

                        });
			addCol +=   '<input  name="field['+value.id+'][]" placeholder="others" type="text" value="" class="form-control" style="width:auto" >';
                        
                      }

                    }
                    addCol +='</td>';
                  }
                    addCol += '</tr>';
                $('.feedbackfield').append(addCol);
            });
        $('.newCustomTitle').html("Feedback for "+crt_title +'<br/> Duration: '+crt_date);
        $("#givefeedback").modal('show');   

            }else{

                id=btoa(id);
                $("#training_id").val(id);
                $("#submitfeedback").modal('show');
            }    
        }
        });
    }
</script>

<script>
    function viewDetails(e){
        var APP_URL = '{{url("/")}}';
        var id=e.getAttribute('data-id');
        var crt=e.getAttribute('crt');
        var crt_title=e.getAttribute('trtitle');
        var crt_date=e.getAttribute('trdate');
            var course="";
            var interaction="";
            var venue="";

            if(id>0){
              var url_route = APP_URL+"/user/get-feedback-data/"+id;

             $.ajax({
                url: url_route,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    $.each(data, function(key, value) {

                            $("#uname").text(value.first_name+" "+value.last_name);
                            $("#trainingname").text("'"+value.title+"'");
                            $("#venue").text("'"+value.office_name+"'");
                            $("#time").text(value.start_date+" - "+value.end_date);

                            $(".training").text(value.topic);
                            $(".quality").text(value.faculties);
                            $(".future").text(value.prospective);
                            $(".arrangement").text(value.arrangement);
                            $(".coordinatio").text(value.coordination);
                            $(".suggestions").text(value.suggestions);
                            if(value.structure=="0"){
                                course="Poor";
                            }else if(value.structure=="1"){
                                course="Fair";
                            }else if(value.structure=="2"){
                                course="Good";
                            }else if(value.structure=="3"){
                                course="Very Good";
                            }else{
                                course="Excellent";
                            }
                            $(".course").text(course);

                            if(value.interaction=="0"){
                                interaction="Poor";
                            }else if(value.interaction=="1"){
                                interaction="Fair";
                            }else if(value.interaction=="2"){
                                interaction="Good";
                            }else if(value.interaction=="3"){
                                interaction="Very Good";
                            }else{
                                interaction="Excellent";
                            }
                            $(".interaction").text(interaction);

                            if(value.content=="0"){
                                venue="Poor";
                            }else if(value.content=="1"){
                                venue="Fair";
                            }else if(value.content=="2"){
                                venue="Good";
                            }else if(value.content=="3"){
                                venue="Very Good";
                            }else{
                                venue="Excellent";
                            }
                            $(".venue").text(venue);
                            $("#feedbacksuser").modal('show');
                       
                        });
                  }
              });
            }else{
              var url_route = APP_URL+"/user/feedbacks/viewfeedback/"+crt;              
              $('.myfeeds').html(''); 
              
              var tr="";
              $.ajax({
                url: url_route,
                type: "GET",
                dataType: "json",
                success:function(data) {
                  var feedbacks=data.feedbacks;
                  console.log(feedbacks);
                  var userdetail=data.userdetail;
                 
                  tr +='<tr>'+
              '<td style="width:50%"><label for="z" class="control-label" style="font-size: initial;" ><strong>Name:</strong></label></td>'+
              '<td><span class="username">'+data.userdetail.fullname+'</span></td>'+
           ' </tr>'+
            '<tr>'+
              '<td style="width:50%"><label for="z" class="control-label" style="font-size: initial;"><strong>Emp. Code:</strong></label></td>'+
              '<td><span class="empcode">'+data.userdetail.empcode+'</span></td>'+
           ' </tr>'+
            '<tr>'+
              '<td style="width:50%"><label for="z" class="control-label" style="font-size: initial;"><strong>Email:</strong></label></td>'+
              '<td><span class="email">'+data.userdetail.email+'</span></td>'+
           ' </tr>'+
            '<tr>'+
              '<td style="width:50%"><label for="z" class="control-label" style="font-size: initial;"><strong>Place of Posting:</strong></label></td>'+
              '<td><span class="placeofposting">'+data.userdetail.place_of_posting+'</span></td>'+
            '</tr>';
            $('.myfeeds').append(tr);

                  $('.addedcol').remove();
                 
                    $.each(feedbacks, function(key, value) {
                var addCol='';
                    addCol += '<tr class="addedcol">'+                  
                    '<td style="width:50%"><label for="z" class="control-label fieldName" style="font-size: initial;"><strong>'+value.data.title+'</strong></label></td>';
                    addCol +='<td class=" form-group">';

                    if(value.data.rating){

                    for(var i=1;i <= 5;i++){
                    addCol +='<div class="form-check form-check-inline" style="padding: 10px">';
                      
                    if(value.fvalue==i){
                    addCol += '<input class="form-check-input required" type="radio" value="'+i+'" name="field['+value.data.id+']" id="flexRadioDefault1" checked disabled>';
                    }else{
                      addCol += '<input class="form-check-input required" type="radio" value="'+i+'" name="field['+value.data.id+']" id="flexRadioDefault1" disabled>';
                    }

                    addCol +=   '<label class="form-check-label" for="flexRadioDefault1">'+i+'</label>'+
                    '</div>';
                    }
                  }
                  
                    if(value.data.review){
                    if(value.data.reviewformat=='textarea'){ 
                    // if(feedbacks.value.id.fvalue){
                        addCol +='<textarea class="form-control restrict required" rows="4" cols="54" placeholder="Please Input Your Response Here" name="field['+value.data.id+']" disabled>'+value.fvalue+'</textarea>';
                      
                    }else if(value.data.reviewformat=='text'){
                    addCol +=' <input name="field['+value.data.id+']" type="text" value="'+value.fvalue+'" class="form-control required" disabled>';
                    }else if(value.data.reviewformat=='number'){
                    addCol += '<input name="field['+value.data.id+']" type="number"  value="'+value.fvalue+'" class="form-control required" disabled>';
                    }else if(value.data.reviewformat=='checkbox'){
                     if(value.data.options){
                        var optionfor=JSON.parse(value.data.options);
                        var myval=value.fvalue;

                        optionfor.forEach(function(k,v){
                          addCol +=   '<div class="form-check form-check-inline" style="padding: 10px">';
                          if(myval.indexOf(k)==-1){
                            
                            addCol += '<input class="form-check-input required" type="checkbox" value="'+k+'" name="field['+value.data.id+'][]" id="flexRadioDefault1" disabled >';
                        }else{
                          addCol += '<input class="form-check-input required" type="checkbox" value="'+k+'" name="field['+value.data.id+'][]" id="flexRadioDefault1" checked disabled>';
                        }
                        addCol += '<label class="form-check-label" for="flexRadioDefault1">'+k+'</label>'+
                    '</div>';

                        });
                        var diff = $(value.fvalue).not(optionfor).get();
                        if(diff){                          
                        addCol +=  '<input name="field['+value.data.id+'][]" placeholder="others" type="text" value="'+diff+'" class="form-control" style="width:auto">';
                        }
                        
                      }

                    }
                  }                    addCol +='</td>';

                  addCol += '</tr>';
                $('.myfeeds').append(addCol);
              
            });

                  } });
                  $('.NewFeed').html("Feedback Submitted for "+crt_title +'<br/> Duration: '+crt_date);

              $("#newfeedbacksuser").modal('show');
            }
            
    }
</script>



<script>
	$(function() {//<-- wrapped here
  $('.restrict').on('input', function() {
    this.value = this.value.replace(/[^a-zA-Z0-9,-\s]/g, '');  //<-- replace all other than given set of values
  });
});
        $('#submittedTable').DataTable({
                            processing: true,
                        serverSide: false,
                            iDisplayLength: 10,
                            retrieve: true,
                            dom: 'lfBrtip<"actions">',
                            columnDefs: [
                            {"width": "10%", "targets": 0},
                            ]

                }); 
         $('#pendingTable').DataTable({
                    processing: true,
                serverSide: false,
                    iDisplayLength: 10,
                    retrieve: true,
                    dom: 'lfBrtip<"actions">',
                    columnDefs: [
                    {"width": "10%", "targets": 0},
                    ]

         });  
	</script>

<script type="text/javascript">
	$(function() {
		$('#trainingfeedback').hide();
    $('#subbtn').show();
		$('#training_id').change(function(){
			if($('#training_id').val()!=''){
				$('#trainingfeedback').show();
        $('#subbtn').show();
			}else{
				$('#trainingfeedback').hide();
        $('#subbtn').hide();
			}
		});
	});
</script>

@endpush
@endsection