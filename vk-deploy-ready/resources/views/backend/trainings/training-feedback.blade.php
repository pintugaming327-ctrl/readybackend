@extends('backend.layouts.app')
@section('title', __('labels.backend.feedbacks.title').' | '.app_name())
@push('after-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">
     
    <style>
        .select2-container--default .select2-selection--single {
            height: 35px;
        }
	label{
	color:#000;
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
        .star-rating .fa-star{color: yellow;}
        .table tr.header {
            font-weight: bold;
            background-color: #376390;
            color: #ffff;
            cursor: pointer;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
    </style>

@endpush

@section('content')
    {{ html()->form('get', route('admin.trainings.feedbacksave'))->acceptsFiles()->class('form-horizontal')->open() }}
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.feedbacks.list')</h3>
            @if (Session::has('message'))
                <div class="alert alert-success">{{ Session::get('message') }}</div>
            @endif
             <div class="float-right">
                @foreach($year as $y)
                        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$y->year}}</p>
                @endforeach
                <!--<a href="{{ route('admin.crt.index') }}"
                   class="btn btn-success">@lang('labels.backend.crts.view')</a>-->
            </div> 
        </div>
<div class="card-body">
<div class="row">
    <div class="col-12">
    <div class="form-group row">   
        <div class="col-12 col-lg-6 form-group">
                <input type="hidden" name="login_user_id" id="login_user_id" value="{{$logged_in_user->id}}">
                @foreach($attendance as $attendancedata)
                <input type="hidden" name="department_id"  value="{{$attendancedata->department_id}}">
                @endforeach

                    
            <div class="row">
                <div class="col-md-12">
                <div  class="alert alert-success" id="alsuccess"></div> 
                </div>  
                <div class="col-md-6">
                    {!! Form::label('z',trans('Year'), ['class' => 'control-label']) !!}
                    <select class="form-control select2 year_id" name= "year_id" id= "year_id">
                        <option value="">Select Year</option>
                        @foreach($years as $y)
                        <option value="{{$y->id}}">{{$y->year}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    {!! Form::label('z',trans('labels.backend.feedbacks.fields.training_id'), ['class' => 'control-label']) !!}
                    <select class="form-control select2 training_id" name= "training_id" id= "training_id">
                        <option value="">Select Training</option>
                        
                    </select>
                </div>    
            </div>
        </div>
    </div>

                <div id="trainingfeedback">
                    <div class="form-group row">
                        <div class="col-12 col-lg-12 form-group">   
                            <table class="table table-bordered table-striped  dt-select  activeuser">
                                <thead>
                                    <tr>
                                        
                                        <th>Total Participants</th>
                                        <th>Total Feedback Submitted </th>
                                        <th>Total Feedback Not Submitted </th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                       </div>
                       <div class="col-12 col-lg-12 form-group totaluserfeedback">
                       <h4>Total Participants </h4>   
                            <table class="table table-bordered table-striped  dt-select  totaluser">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Name</th>
                                        <th>Designation</th>
                                        <th>Email</th>
                                       
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                       </div>
                       <div class="col-12 col-lg-12 form-group userfeedback">   
                        <h4>Total Feedback Submitted </h4>
                            <table class="table table-bordered table-striped  dt-select  totalfeedbackuser">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Name</th>
                                        <th>Designation</th>
                                        <th>Email</th>
                                        <th>Feedback</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                       </div>
                       <div class="col-12 col-lg-12 form-group usernotfeedback">   
                        <h4>Total Feedback Not Submitted</h4>
                            <table class="table table-bordered table-striped  dt-select  notfeedbackuser">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Name</th>
                                        <th>Designation</th>
                                        <th>Email</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                       </div>
                    </div>
                </div>  
            </div>
        </div>
    </div>
</div>

<!-- View Submitted Feedback -->    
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
<!-- Feedback Modal Popup -->
  <div class="modal CustomModal" id="feedbacksuser">
    <div class="modal-dialog modal-md">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Feedback Submitted By <span id="uname"></span> on <span id="trainingname"></span> held at <span id="venue"></span> during <span id="time"></span></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
              <table class="table table-bordered">
        
                <tbody><tr class="header active">
                  <td colspan="">1. About the usefulness of Training on above said topic</td>
                </tr>
                <tr style="display:table-row;">
                  <td class="training"></td> 
                </tr>   
                <tr class="header active">
                  <td colspan="">2. About the quality of presentations(Contents, coverage etc.) made by the Faculties</td>
                </tr>
                <tr style="display: table-row;">
                  <td class="quality"></td>
                </tr>
                 <tr class="header active">
                  <td colspan="">3. Specify the topics you would like to add or delete from the Training for future prospective</td>
                </tr>
                <tr style="display: table-row;">
                  <td class="future">Future</td>
                </tr>
                <tr class="header active">
                  <td colspan="">4. How would you rate the organization of  this training programme</td>
                </tr>
                <tr style="display: table-row;">
                  <td class="bg-td"><b>Course Structure:</b> <span class="course"></span><br><b>Interaction with faculty:</b> <span class="interaction"></span><br><b>Venue:</b> <span class="venue"></span></td>
                  
                </tr>
                <tr class="header active">
                  <td colspan="">5. How did you find the all-round arrangement of the program at Shastri Park</td>
                </tr>
                <tr style="display: table-row;">
                  <td class="arrangement"></td>
                </tr>
                <tr class="header active">
                  <td colspan="">6. What are your comments on the coordination of the program from the side of NIC </td>
                </tr>
                <tr style="display: table-row;">
                 <td class="coordinatio"></td>  
                </tr>
               </tbody>
               </table>
        </div>        
      </div>
    </div>
  </div>

{{ html()->form()->close() }}


@push('after-scripts')
<script type="text/javascript">
    $(function() {
        $('#trainingfeedback').hide();
        $('#training_id').change(function(){
            if($('#training_id').val()!=''){
                $('#trainingfeedback').show();
            }else{
                $('#trainingfeedback').hide();
            }
        });
    });

    $(".training_id").change(function () {
        
            var trainingid = $('#training_id').val();

            var APP_URL = {!! json_encode(url('/')) !!};
            var url_route=APP_URL+'/user/get-trainings-feedback-data';
            $('.activeuser').DataTable().destroy();

        $('.activeuser').DataTable({
            "processing": true,
            "serverSide": true,
            "dom":"10", 
            //"searching":true,                
            columnDefs: [
                    {"width": "30%", "targets": 0},
                ],   
            
                      
            "ajax":{
                     "url": url_route,
                     "dataType": "json",
                     "type": "POST",
                     "data":{ training_id:trainingid,_token: "{{csrf_token()}}"}
                   },
            "columns": [
                
                { "data": "tparticipant" },
                { "data": "feedback" },
                { "data": "notfeedback" },
                
            ]
        });
        $(".totaluserfeedback").hide();
        $(".userfeedback").hide();
        $(".usernotfeedback").hide();
            });
            
            
</script>

<script type="text/javascript">
$(document).ready(function() {
    $("#alsuccess").hide();
   $('select[name="year_id"]').on('change', function() {
        var yearid = $(this).val();
        if(yearid) {
                $.ajax({
                    url: 'get-trainings-data/'+yearid,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        //  alert(data); exit;
                        var categoryHtml = '<option value="">Please select</option>';
                            $.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                                categoryHtml += '<option value="'+ key +'">'+ val +'</option>';
                            });
                            });
                        $('select[name="training_id"]').html(categoryHtml);
                        $("#trainingfeedback").hide();
                    }
                });
            }else{
                $('select[name="training_id"]').empty().append('<option value="">Please Select</option>');
                $("#trainingfeedback").hide();
                
            }
        
    });
});   
</script>

<script>
    function user_feedback(element) {
        var APP_URL = {!! json_encode(url('/')) !!};

            var course="";
            var interaction="";
            var venue="";
            
            var crt=element.getAttribute('crt');
            var val=element.getAttribute("data_id");
            
        var crt_title=element.getAttribute('trtitle');
        var crt_date=element.getAttribute('trdate');
            if(val>0){
            var url_route = APP_URL+"/user/get-feedback-data/"+val;

             $.ajax({
                url: url_route,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    $.each(data, function(key, value) {
                            $("#uname").text(value.first_name+" "+value.last_name);
                            $("#trainingname").text("'"+value.title+"'");
                            $("#venue").text("'"+value.office_name+"'");
                            $("#time").text(value.startdate+" - "+value.enddate);

                            $(".training").text(value.topic);
                            $(".quality").text(value.faculties);
                            $(".future").text(value.prospective);
                            $(".arrangement").text(value.arrangement);
                            $(".coordinatio").text(value.coordination);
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

                            if(value.venue=="0"){
                                venue="Poor";
                            }else if(value.venue=="1"){
                                venue="Fair";
                            }else if(value.venue=="2"){
                                venue="Good";
                            }else if(value.venue=="3"){
                                venue="Very Good";
                            }else{
                                venue="Excellent";
                            }
                            $(".venue").text(venue);
                        });
                }
            });
            $("#feedbacksuser").modal('show');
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
                 // console.log(data);
                  var userdetail=data.userdetail;
                 
                  tr +='<tr>'+
              '<td  style="width:50%"><label for="z" class="control-label" style="font-size: initial;" ><strong>Name:</strong></label></td>'+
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
                    '<td><label for="z" class="control-label fieldName" style="font-size: initial;"><strong>'+value.data.title+'</strong></label></td>';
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
                        if(optionfor!=""){
                        optionfor.forEach(function(k,v){
                          addCol +=   '<div class="form-check form-check-inline" style="padding: 10px">';
                          if(myval.indexOf(k)==-1){
                            
                            addCol += '<input class="form-check-input required" type="checkbox" value="'+k+'" name="field['+value.data.id+'][]" id="flexRadioDefault1" disabled>';
                        }else{
                          addCol += '<input class="form-check-input required" type="checkbox" value="'+k+'" name="field['+value.data.id+'][]" id="flexRadioDefault1" checked  disabled>';
                        }
                        addCol += '<label class="form-check-label" for="flexRadioDefault1">'+k+'</label>'+
                    '</div>';

                        });
                    }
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
    function totol_user(element) {
        var APP_URL = {!! json_encode(url('/')) !!};

            var val=element.getAttribute("data_id");
            
            var url_route = APP_URL+"/user/total-feedback-user/"+val;
            $('.totaluser').DataTable().destroy();

            $('.totaluser').DataTable({
                "processing": true,
                "serverSide": true,
                "dom":"10",
                //"searching":true,
                
            columnDefs: [
                    {"width": "10%", "targets": 0},
                    ], 

                "ajax":{
                         "url": url_route,
                         "dataType": "json",
                         "type": "GET",
                         
                       },
                "columns": [
                    { "data": "sno" },
                    { "data": "name" },
                    { "data": "designation" },
                    { "data": "email" },
                    
                ]    
            });
           $(".totaluserfeedback").show();
           $(".userfeedback").hide();
            $(".usernotfeedback").hide();
    }
</script>
<script>
    function feedback_user(element) {
        var APP_URL = {!! json_encode(url('/')) !!};

            var val=element.getAttribute("data_id1");
            
            var url_route = APP_URL+"/user/feedback-user/"+val;
            $('.totalfeedbackuser').DataTable().destroy();

            $('.totalfeedbackuser').DataTable({
                "processing": true,
                "serverSide": true,
                "dom":"10",
                //"searching":true,
                 
                columnDefs: [
                    {"width": "10%", "targets": 0},
                ], 

                "ajax":{
                         "url": url_route,
                         "dataType": "json",
                         "type": "GET",
                         
                       },
                "columns": [
                    { "data": "sno" },
                    { "data": "name" },
                    { "data": "designation" },
                    { "data": "email" },
                    { "data": "feedback" },
                ] 
            });
           $(".totaluserfeedback").hide();
           $(".userfeedback").show();
            $(".usernotfeedback").hide();
    }
</script>
<script>
    function not_feedback_user(element) {
        var APP_URL = {!! json_encode(url('/')) !!};

            var val=element.getAttribute("data_id");
            
            var url_route = APP_URL+"/user/not-feedback-user/"+val;
            $('.notfeedbackuser').DataTable().destroy();

            $('.notfeedbackuser').DataTable({
                "processing": true,
                "serverSide": true,
                "dom":"10",
                //"searching":true,
                columnDefs: [
                    {"width": "10%", "targets": 0},
                ],
                
                "ajax":{
                         "url": url_route,
                         "dataType": "json",
                         "type": "GET",
                         
                       },
                "columns": [
                    { "data": "sno" },
                    { "data": "name" },
                    { "data": "designation" },
                    { "data": "email" },
                    { "data": "feedback" },
                ]  
            });
           $(".totaluserfeedback").hide();
           $(".userfeedback").hide();
            $(".usernotfeedback").show();
    }
</script>
<script>
    function user_id(element) {
        var APP_URL = {!! json_encode(url('/')) !!};

            var val=element.getAttribute("data_id");
            
            var url_route = APP_URL+"/user/feedback-user-email/"+val;
            
            $.ajax({
                url: url_route,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    
                    $("#alsuccess").html("Successfully Notification Send");
                    $("#alsuccess").show();
                }
            });
            
    }    
</script>
@endpush
@endsection