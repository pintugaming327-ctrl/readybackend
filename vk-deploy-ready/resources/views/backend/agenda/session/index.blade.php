@extends('backend.layouts.app')
@section('title', __('labels.backend.agenda.title').' | '.app_name())
@push('css-styles')
<style>
   
        .error{color:red;}
        .nav-tabs .nav-link.active{border: 1px solid #da2d29 !important;
    border-bottom-width: 1px !important;
  background: #da2d29 !important;
  font-weight: normal !important;
  color: #ffffff !important;
        } 
       

    
</style>
@endpush
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-timepicker/1.9.1/jquery.timepicker.min.css" integrity="sha512-UimcIlYKETYXXjgBbgq45ZXCLXI+d1O43cZXVTdhtCYYGomJVM2Ahz+L19UEWBIH4f/A/qmlvCaOWiaNMcaw3w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@section('content')
<style>
      span.select2.select2-container.select2-container--default {
    width: -webkit-fill-available !important;
}

.spinner-border{
        border-top-color: #3498db;
        border-right-color: transparent;
        border-bottom-color: #3498db;
        border-left-color: transparent;
    }
    .remove-overflow{
        overflow-x: unset !important;
    }
    
</style>
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Add Agenda (Training/Event Sessions & Materials )</h3>
        <div class="float-right">
            <a href="{{ route('admin.crt.index') }}" class="btn btn-primary ">Back</a>   
        </div>
        <div>
            <p class="text-dark lh-1"><strong>Training Name:</strong> {{ $training->title }}, ({{ $training->track->name }})<br>
                <strong>Training Duration:</strong> {{ date('d-m-Y', strtotime($training->start_date)) }} to
                {{ date('d-m-Y', strtotime($training->end_date)) }}<br>
                <strong>Training Venue:</strong> {{ $training->venue->address }}
            </p>
        </div>
    </div>

    @if($allSessions->count() == 0)
    <div class="card-body ">
        <ul class="nav" style="margin-left: 5px;">
            <li class="nav-item">
                <input type="radio" id="new_training" checked> New Training
            </li>
            <li class="nav-item" style="margin-left: 20px;">
                <input type="radio" id="repeat_training" value="{{ $training->category_id }},{{ $training->subcategory_id }}"> Repeat Training
            </li>
        </ul>
    </div>

    <!-- select repeat training list dropdown code -->
    <div class="card-body" id="div2">
        <div class="row">
            <div class="col-md-6">
                <div id="tableContainer"></div>
            </div>
            <div class="col-md-6"></div>
        </div>
    </div>
    <!-- select repeat training list dropdown code -->
    @endif
    <div class="card-body " id="div1">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item">
              <a class="nav-link active" id="home-tab" data-toggle="tab" href="#sessionDestails" role="tab" aria-controls="home"
                aria-selected="true">Session Details</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="profile-tab" data-toggle="tab" href="#trainingMaterial" role="tab" aria-controls="profile"
                aria-selected="false">Training Material</a>
            </li>
          </ul>
          <div class="tab-content" id="myTabContent">
            <!----    Session details Tab -->
            <div class="tab-pane fade show active" id="sessionDestails" role="tabpanel" aria-labelledby="home-tab">
                @if(!empty($allSessions)) 
                <div class="text-right pdfview">
                    <a href="{{ route('admin.training.session.pdfView',['crt'=>$training->id]) }}" class="btn btn-primary " target="_blank">Generate PDF</a>
                </div>
                <br>
                @endif
                @if ($message = Session::get('emperror'))
                <div class="alert alert-danger alert-block">
                    <button type="button" class="close" data-dismiss="alert"> </button> 
                        <strong>{{ $message }}</strong>
                </div>
                @endif
              
                        <form action="{{ route('admin.agenda.session.saveSession') }}" method="POST"  id="session">
                            @csrf
                            <input type="hidden" name="training_id" value="{{$training->id}}">
                            @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                       
                            @endif
                            @if (Session::has('success'))
                            <div class="alert alert-success text-center">
                                <p>{{ Session::get('success') }}</p>
                            </div>
                            @endif
                            @php
                             $startDate= \Carbon\Carbon::parse($training->start_date)->format('d-m-Y');
                             $endDate= \Carbon\Carbon::parse($training->end_date)->format('d-m-Y');
                            $dateRange = \Carbon\CarbonPeriod::create($startDate, $endDate);  
                            @endphp
        
        <div class="row">
            <div class="col-12">
             {{--  introductory & concluding session --}}
             <div id="introCsession">
                <table class="table table-bordered " id="trainingsessions">
                    <tr>
                        <th class="text-center" style="width:10px;">@lang('labels.general.sr_no')</th> 
                       <th class="text-center">Date</th> 
                       <th class="text-center">Time From</th>
                       <th class="text-center">Time To</th>
                       <th>Session Type</th>
                       <th class="sessionTitle">Session Title</th>
                       <th class="interalExternalTypeHead">Resource  Type</th>
                       <th class="interalExternalHead">Resource Person /  Remarks</th>
                       <th style="width:12%!important">Action</th>
                   </tr>
                   <tr>
                    <td></td>
                    <td>{!! Form::text('agenda_date', old('agenda_date'), ['class' => 'form-control date agenda_date', 'placeholder' => trans('Agenda Date'), 'autocomplete' => 'off', 'required','readonly']) !!}</td>
                    <td><input class="form-control date session_duration_from timepicker"  id="session_duration_from" placeholder="Start Time" autocomplete="off" required="" name="session_duration_from" type="text"></td>
                    <td><input class="form-control date session_duration_to timepicker" id="session_duration_to"  placeholder="End Time" autocomplete="off" required="" name="session_duration_to" type="text" ></td>
                    <td><select class="form-control session_type" name="session_type" required> 
                        <option value="">Please select</option>
                            @foreach($sessionTypes as $key => $option)
                            <option value="{{$key}}">{{$option}}</option>
                            @endforeach    
                    </select>
                </td>
                    <td><input type="text" name="session_title" placeholder="Enter Session Title" class="form-control session_title"   autocomplete="off" required/></td> 
                    <td><select class="form-control select2  resource_type" name="resource_type" required>
                        <option value="">Please Select</option>
                        <option value="0" data-trainingsessionspeakerurl="{{route('admin.training.session.speaker',['crt'=>$training->id,'type'=>0])}}">Internal</option>
                        <option value="1" data-trainingsessionspeakerurl="{{route('admin.training.session.speaker',['crt'=>$training->id,'type'=>1])}}">External</option>
                        <option value="2" data-trainingsessionspeakerurl="{{route('admin.training.session.speaker',['crt'=>$training->id,'type'=>2])}}">Other</option>

                    </select></td>
                    <td><input type="text" class="form-control remark" autocomplete="off" name="remark">
                    <select class="form-control  select2  resource_person" name="resource_person">
                        <option value="">Please Select</option>
                    </select></td>
                    <td><button type="submit" name="add"  class="btn btn-outline-primary save">+</button></td>
                </tr>    
                    @if(!empty($allSessions)) 
                    <tr class="dynamictr">
                    @foreach($allSessions as $session)
                  
                    <td class="text-center">{{$loop->iteration}}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($session->session_date)->format('d-m-Y') }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($session->session_from)->format('H:i') }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($session->session_to)->format('H:i') }}</td>
                    <td>{{$session->session_type}}</td>
                    <td>{{$session->session_title}}</td> 
                    <td vl="{{$session->resource_type}}" fs="{{$session->final_submit}}">@if($session->resource_type==2){{'Other'}}
                        @elseif($session->resource_type==1)External
                        @elseif($session->resource_type==0)Internal
                        @endif</td>
                            <td>
                        @if($session->resource_type==0)
                        @php 
                        $resource_person="";
                    $resource_person = DB::table('users')
                        ->where('id',$session->resource_person)
                        ->value(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"));
                                            @endphp
                        {{$resource_person}}
                        @elseif($session->resource_type==1)
                        @php 
                            $resource_person="";
                        $resource_person = DB::table('faculty')
                            ->where('id',$session->resource_person)
                            ->value('faculty.name');
                                                @endphp
                            {{$resource_person}}
                        @elseif($session->resource_type==2)
                        {{$session->remark}}
                        @endif
                </td>
                
                 @if($session->final_submit ==0)    
                <td>
                     <button class="btn btn-info editSessionShow" data-sessionid="{{$session->id}}" data-trainingSessionEditUrl="{{route('admin.training.session.edit',['trainingsession'=>$session->id])}}"  data-toggle="modal" data-target="#session_edit" type="button" title="Edit Session"><i class="icon-pencil"></i></button>
                        <button class="btn  btn-danger text-white removeAgenda" type="button" agid="{{$session->id}}" data-trainingSessionRemoveUrl="{{route('admin.training.session.removesession',['id'=>$session->id])}}" title="Delete Agenda"><i class="fa fa-trash"></i></button> </td>
                         @endif 
                </tr>
                    @endforeach
                        @endif        
                </table>
            </div>
            </div>
        </div>
        </form> 
    <div>
    {{ $allSessions->links() }}
    </div>
        @if($allSessions->count() > 0)
        <div class="text-center">
            <a href="#" id="final_submit" class="btn btn-primary">Final Submit</a>
        </div>
        @endif
            </div>
            <!----   Training material --->
            <div class="tab-pane fade" id="trainingMaterial" role="tabpanel" aria-labelledby="profile-tab">
                <div class="table-responsive">
                    <div class="d-block">
                    </div>
                    <table id="myTable"
                        class="table table-bordered table-striped ">
                        <thead>
                            <tr>
                                <th class="text-center">S. No.</th>
                                <th class="text-center">Date</th>
                                <th class="text-center">Time From</th>
                                <th class="text-center">Time To</th>
                                <th>Session Type</th>
                                <th>Session Title</th>
                                <th>Resource Type</th>
                                <th>Resource Person</th>
                                <th>Upload Training Material</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
          </div>
</div>


    <!-- duplicate code start -->

   

  <!-- Loader (initially hidden) start -->
  <div id="loader" style="display:none; position: fixed; top: 63%; left: 55%; transform: translate(-50%, -50%); z-index: 9999;">
        <div class="spinner-border" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Loader (initially hidden) end -->

    <!-- Loader (initially hidden) end -->

    <div class="card-body " id="div3" style="display: none;">

        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="home-tab" data-toggle="tab" href="#sessionDestails" role="tab" aria-controls="home"
                    aria-selected="true">Session Details</a>
            </li>
        </ul>

        <div class="tab-content" id="myTabContent">

            <div class="tab-pane fade show active" id="sessionDestails" role="tabpanel" aria-labelledby="home-tab">
                <input type="hidden" name="duplicate_training_id" value="{{$training->id}}">

                <input type="hidden" name="duplicate_start_date" id="duplicate_start_date" value=" {{ date('d-m-Y', strtotime($training->start_date)) }}">
                <input type="hidden" name="duplicate_end_date" id="duplicate_end_date" value="{{ date('d-m-Y', strtotime($training->end_date)) }}">
                <div class="row">
                    <div class="col-12">
                        <form method="post" enctype="multipart/form-data">
                            <table class="table table-bordered " id="duplicate_trainingsessions">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width:2%!important">@lang('labels.general.sr_no')</th>
                                        <th class="text-center" style="width:9%!important">Date</th>
                                        <th class="text-center" style="width:8%!important">Time From</th>
                                        <th class="text-center" style="width:8%!important">Time To</th>
                                        <th style="width:9%!important">Session Type</th>
                                        <th class="sessionTitle">Session Title</th>
                                        <th class="interalExternalTypeHead" style="width:9%!important">Resource Type</th>
                                        <th class="interalExternalHead" style="width:8%!important">Resource Person / Remarks</th>
                                        <th style="width:12%!important">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="session_table">
                                </tbody>
                            </table>
                            <div class="text-center" id="dublicate_final">
                                <a href="#" id="dublicate_final_submit" class="btn btn-primary">Final Submit</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- duplicate code end -->

</div>



    <!-- Training Material upload Modal -->
    <div class="modal fade " id="material_upload" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header text-center btn-primary">
                    <h4 class="modal-title white-text w-100 font-weight-bold py-2">Training Material Upload</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="alert " id="cResponseMsg"></div>
                @if($errors->any())
    {{ implode('', $errors->all('<div>:message</div>')) }}
@endif
                <form action="" method="POST" enctype="multipart/form-data" id="materialUpload">
                    @csrf
                    <input type="hidden" name="session_id" id="sessionid">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group ">
                                    <label class="control-label require">Training Material Upload File <span
                                            class="text-danger">(file size must be maximum 3 MB)</span></label>
                                    <input type="file" name="file" id="file"
                                        placeholder="Please select pdf file only" class="form-control-file form-control"
                                        accept="application/pdf" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="submit" class="btn btn-primary corrigendum-submit">Submit</button>
                    </div>
                    <div class="form-group">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
                                role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                style="width: 0%"></div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

<style>
 
@media only screen and (min-width: 576px) {
    .modal-dialog{
        width: 1100px !important;
  margin: auto;
    } 
}
.form-control:disabled {
    background-color: #e9ecef !important;
    }
    </style>
    <!-- Training session edit Modal -->
<div class="modal fade bd-example-modal-lg" id="session_edit"  role="dialog" aria-labelledby="session_edit" aria-hidden="true">
    <div class="modal-dialog modal-edit modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header text-center btn-primary">
                <h4 class="modal-title white-text w-100 font-weight-bold py-2">Training Session Edit</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="alert " id="cEditResponseMsg"></div>
            <form action="" method="POST" enctype="multipart/form-data" id="editSession">
                @csrf
                <input type="hidden" name="edit_session_id" id="edit_session_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                        <div id="editstart">
                <table class="table table-bordered " id="trainingsessions">
                    <tr>
                        <!-- <th class="text-center" style="width:10px;">@lang('labels.general.sr_no')</th>  -->
                       <th class="text-center">Date</th> 
                       <th class="text-center">Time From</th>
                       <th class="text-center">Time To</th>
                       <th>Session Type</th>
                       <th class="sessionTitle">Session Title</th>
                       <th class="interalExternalTypeHead">Resource  Type</th>
                       <th class="interalExternalHead">Resource Person /  Remarks</th>
                       <!-- <th style="width:12%!important">Action</th> -->
                   </tr>
                   <tr>
                    <!-- <td></td> -->
                    <td>{!! Form::text('agenda_date', old('agenda_date'), ['class' => 'form-control date agenda_date','id'=>'edit_session_date', 'placeholder' => trans('Agenda Date'), 'autocomplete' => 'off', 'required','disabled']) !!}</td>
                    <td><input class="form-control date session_duration_from"  id="edit_session_duration_from" placeholder="Start Time" autocomplete="off" required="" name="session_duration_from" disabled></td>
                    <td><input class="form-control date session_duration_to timepicker" placeholder="End Time" autocomplete="off" required="" id="edit_session_duration_to" name="session_duration_to" disabled></td>
                    <td><select class="form-control session_type" name="session_type" id="edit_session_type" required> 
                        <option value="">Please select</option>
                            @foreach($sessionTypes as $key => $option)
                            <option value="{{$key}}">{{$option}}</option>
                            @endforeach    
                    </select>
                </td>
                    <td><input type="text" name="session_title" id="edit_session_title" placeholder="Enter Session Title" class="form-control session_title"  autocomplete="off" required/></td> 
                    <td><select class="form-control select2  resource_type"  id="edit_resource_type" name="resource_type" required>
                        <option value="">Please Select</option>
                        <option value="0" data-trainingsessionspeakerurl="{{route('admin.training.session.speaker',['crt'=>$training->id,'type'=>0])}}">Internal</option>
                        <option value="1" data-trainingsessionspeakerurl="{{route('admin.training.session.speaker',['crt'=>$training->id,'type'=>1])}}">External</option>
                        <option value="2" data-trainingsessionspeakerurl="{{route('admin.training.session.speaker',['crt'=>$training->id,'type'=>2])}}">Other</option>

                    </select></td>
                    <td><input type="text" class="form-control remark" id="edit_remark" autocomplete="off" name="remark">
                    <select class="form-control  select2 resource_person"  id="edit_resource_person" name="resource_person">
                        <option value="">Please Select</option>
                    </select></td>
                   </tr>
                </table>
                        
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary session-update">Update</button>
                </div>

                <div class="form-group">
                    <div class="progress">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%"></div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('after-scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-timepicker/1.9.1/jquery.timepicker.min.js" integrity="sha512-+UV/u4sqwTpgK0d4vvTjan+ofWGwgTX9VkhLPKbRIQSolA4L8JmtJRk2zkh7Pv9ZtBQELMQury9Qf5RSA40N5g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
      let sessionTypes = {!! json_encode($sessionTypes) !!};
$(document).ready(function(){
     // Disable manual typing
     $('.session_duration_from,.session_duration_to').on('focus', function() {
        this.blur();
    });
    var final = $('.dynamictr').find("td:eq(6)").attr('fs');
    $('.pdfview').hide();
        if(final==1){
                            $("tr:eq(1)").remove();
                            $('#trainingsessions th:last'). remove(); 
                            // $('#trainingsessions').find('td:last-child').remove(); 
                            $('#final_submit').hide();
                            $('.pdfview').show();

        }
}); 
$(document).ready(function() {
$(".agenda_date").datepicker({
    autoclose: true,
    minDate: "{{ date('d-m-Y', strtotime($training->start_date)) }}",
    maxDate: "{{ date('d-m-Y', strtotime($training->end_date)) }}",
    dateFormat: "{{ config('app.date_format_js') }}",
    onSelect: function(dateText, inst) {
      updateContent(dateText);
    },
    showButtonPanel: true,
    numberOfMonths: 2
});


function updateContent(selectedDate) {

    var agendaCalDate=selectedDate;
            let startDate='{{$startDate}}';
            let endDate='{{$endDate}}';
            if(agendaCalDate == endDate && agendaCalDate == startDate){
                $(".session_type option[value*='4']").show(); 
                $(".session_type option[value*='1']").show();
            }else if(agendaCalDate == startDate)
            {
                // $(".session_type option[value*='1']").prop('disabled',false);
                $(".session_type option[value*='1']").show();
                    $(".session_type option[value*='4']").hide();
            }else if(agendaCalDate == endDate){
                $(".session_type option[value*='4']").show(); 
                $(".session_type option[value*='1']").hide();  
                 
            }else {
                $(".session_type option[value*='4']").hide(); 
                $(".session_type option[value*='1']").hide();
            }

    $.ajax({
                url :APP_URL + '/user/get-time-sessiondate/{{$training->id}}/' +selectedDate ,
                type: 'GET',
                data:{cacheBuster: new Date().getTime()  },
                dataType: "json",
                cache: false,
                beforeSend: function() {
                    
                },
                complete: function(xhr) {
                    // session_duration_to.empty();
                    // session_duration_from.empty();
                    },
                success: function(data) {
                    $('#session_duration_from').timepicker('remove');
                    $('#session_duration_to').timepicker('remove');

                    if(data == null){
                           $('#session_duration_from').timepicker({
                            timeFormat: 'H:i',                
                            //    timeFormat: 'H:mm',
                                               interval: 5,
                                               minTime: '8',
                                              maxTime: '19:45',
                                               defaultTime: '8',
                                              dynamic: true,
                                               dropdown: true,
                                               scrollbar: true,
                                               onClose: function(time) {
                                                                 $('#session_duration_to').timepicker('option', 'minTime', time);
                                                                }
                                              
                                           });

                            $('#session_duration_to').timepicker({
                                timeFormat: 'H:i',
                                interval: 5,
                                minTime: '8:15',
                                maxTime: '20:00',
                               
                                dynamic: false,
                                dropdown: true,
                                scrollbar: true,
                               

                            });

                       }else if(data!=null){
                    //date=data.session_to;
                    var lastItem = data.LastTime[data.LastTime.length - 1];
                    if(lastItem!=null){        
                    var last_from_time=lastItem.session_from;
                    }else{
                        var last_from_time='8:00';
                    }
                   //  convert multidimention array  
                    var disabledTimes = $.map(data.LastTime, function(session) {
                         return [[session.session_from, session.session_to]];
                        }); 
                        // var step= (data.start_date === selectedDate || data.end_date === selectedDate)?5:5;
                        var step=5;
                    $('#session_duration_from').timepicker({
                timeFormat: 'H:i', 
				step: step,
				 maxTime: '19:45',
                minTime:'8:00',
				dropdown: true,
				 scrollbar: true,
                //  dynamic: false,
                 disableTimeRanges: disabledTimes,
                 change: function(time) {
                          $('#session_duration_to').timepicker('option', 'minTime', time);
                     }
			});
            addMin=addMinutes('8:00',step);
            $('#session_duration_to').timepicker({
                                timeFormat: 'H:i',
                                step: step,
                                minTime: addMin,
                                maxTime: '20:00',
                                dropdown: true,
                                scrollbar: true,
                                disableTimeRanges: disabledTimes,
                                
                            });
                    }   
                },
                error : function() {
        console.log("error while loading data");
}
            });
  }
});

function hideDropdown() {
    $('.resource_person').select2('close');
    $('.resource_person').next(".select2-container").hide();
    $('.resource_person').prop('required',false);
  }

    $(document).on('click', '.remove-input-field', function () {
        $(this).parents('tr').remove();
    });
    $('.remark').hide();
    $('.resource_person').hide();
    $(document).on('change','.resource_type',function(){
        if($(this).val()==2)
           {
            $('.remark').show();
            $('.remark').prop('required',true);
            hideDropdown();
           
           }else{
            $('.remark').hide();
            $('.resource_person').show();
            $('.resource_person').next(".select2-container").show();
            $('.remark').prop('required',false);
            $('.resource_person').prop('required',true);
           }
    });

    var APP_URL = {!!json_encode(url('/')) !!};
    // Ajax get internal and external Resource Person
    $('.resource_type').on('change',function(){
    var speaker = $(".resource_type").val();
            var crtId = '{{$training->id}}';
            
            var test = $('.resource_person');
            $('.resource_person').html('');
            if(speaker != 2){
                var selectedOption = $(this).find(':selected');
            $.ajax({
               // url: APP_URL + '/user/agenda/speaker-ajax/' + speaker + ',' + crtId,
                url: selectedOption.data('trainingsessionspeakerurl'),
                type: "GET",
                dataType: "json",
                success: function(data) {
                    var html = '<option value="">Please Select</option>';
                    $.each(data, function(key, value) {
                        html += '<option value="' + key + '">' + value + '</option>';
                    });
                    $('.resource_person').html(html);
                    // $(".resource_person").val(tr.find('td:eq(6)').attr('vl'));
                }
            });
          }
        });

        $('.save').prop("disabled", false);

        function addMinutes(time, minsToAdd) {
  function D(J){ return (J<10? '0':'') + J};
  var piece = time.split(':');
  var mins = piece[0]*60 + +piece[1] + +minsToAdd;
  return D(mins%(24*60)/60 | 0) + ':' + D(mins%60);  
} 


    

                ///  Old  Edit Session 
                $('.edit').on('click', function() {
            var agen = $('.agendaId').val();
            if (agen > 0) {
                $('.row_' + agen).show();
            }
            var tr = $(this).parent().closest('tr');
            $('.session_title').val(tr.find('td:eq(5)').text());
            $('.agenda_date').val(tr.find('td:eq(1)').text());
            $('.session_duration_from').val(tr.find('td:eq(2)').text());
            $('.session_duration_to').val(tr.find('td:eq(3)').text());

            // $('.session_type').val(tr.find('td:eq(4)').text());

            var session_type_text=tr.find('td:eq(4)').text();     // for session type
             $(".session_type option").filter(function() {   
                                    return $(this).text() == session_type_text;
                                        }).attr('selected', true);

            var resource_type_text= tr.find('td:eq(6)').text();      // for resource type
            var resource_type_text = resource_type_text.replace(/\s+/g, "");
         $(".resource_type option").filter(function() {
  
                                    return $(this).text() == resource_type_text;
                                        }).prop('selected', true);


            // $(".session_type option[text=Introduction]").attr('selected', 'selected');
            // $('#yourdropdownid').find('option:selected').text();
            $('.remark').val(tr.find('td:eq(7)').text());
            var agenda = tr.attr('class').split("row_")[1];
            $('.agendaId').val(agenda);
            // $(".resource_type").val(tr.find('td:eq(6)').attr('vl'));
            var speaker = $(".speaker").val();
            var crtId = '{{$training->id}}';
            var APP_URL = {!!json_encode(url('/')) !!};
            $('.resource_person').show();
            var test = $('.resource_person');
            $.ajax({
                url: APP_URL + '/user/agenda/speaker-ajax/' + speaker + ',' + crtId,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    var html = '<option value="">Please Select</option>';
                    $.each(data, function(key, value) {
                        html += '<option value="' + key + '">' + value + '</option>';
                    });
                    
                    $('.resource_person').html(html);
                    $(".resource_person").val(tr.find('td:eq(7)').attr('vl'));
                }
            });
            $('.update').text('Update');
            $('.output').html($(tr.find('td:eq(7)').html()));
            $('.myCourse').html($(tr.find('td:eq(8)').html()));
            $('.output').find('.remove').show();
            $('.myCourse').find('.remove').show();
            $('.rowstart').show();
            tr.hide();
        });

        $(document).on('click', '.removeAgenda', function() {
            var choice = confirm('Do you really want to delete this Session ?');
            if (choice === true) {
                var id = $(this).attr('agid');

                //var APP_URL = {!!json_encode(url('/')) !!};
                var URL = $(this).attr('data-trainingSessionRemoveUrl');
                $(this).parent().parent().remove();
                $.ajax({
                    //url: APP_URL + '/user/trainingsession/removesession/' + id,
                    url: URL,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        if (data == 1) {
                            $('.alert-success').html('Session Deleted successfully');
                            
                        }else{
                            $('.alert-danger').html('Something went wrong ');
                        }
                    }
                });
                return true;
            }
            return false;
        });


                /// Training Table 
            // var trainingsessions= $('#trainingsessions').DataTable();
                var table = $('#myTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('admin.agenda.session.get_upload_material',['crt'=>$training->id]) }}",
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex'
                        },
                        {
                            data: 'session_date',
                            name: 'session_date'
                        },
                        {
                            data: 'session_from',
                            name: 'session_from'
                        },
                        {
                            data: 'session_to',
                            name: 'session_to'
                        },
                        {
                            data: 'session_type',
                            name: 'session_type'
                        },
                        {
                            data: 'session_title',
                            name: 'session_title'
                        },
                        //{data:'year', name:'year'},
                        {
                            data: 'resource_type',
                            name: 'resource_type'
                        },
                        {
                            data: 'resource_person',
                            name: 'resource_person'
                        },
                        {
                            data: 'uploadmaterial',
                            name: 'uploadmaterial'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            className: 'p-0 '
                        }
                        //{data: 'action', name: 'action', orderable: false, searchable: false},
                    ]
                });


                //  new edit
    $('#session_edit').on('show.bs.modal', function(event) {
            var filtre = $(event.relatedTarget).attr('data-sessionid');
            $("#edit_session_id").val(filtre);
        });
        $('#session_edit').on('hidden.bs.modal', function(event) {
            $('#edit_resource_person').empty();
            $('#edit_resource_person').trigger('change');
        });
        $(document).on('click','.editSessionShow',function(){
          
           // $('#edit_resource_person').off('select2:select');
                var  session_id = $('#edit_session_id').val();
                $.ajax({
                    // url: APP_URL + '/user/trainingsession/edit/'+session_id,
                    url: $(this).attr('data-trainingSessionEditUrl'),
                    type: "GET",
                    dataType: "json",
                    complete: function(xhr) {
                        $('.session-update').prop("disabled", false);
                        // trainingsessions.ajax.reload(null, false);               
},  
                    success: function(data) {
                            var session_id= data.session.id;
                            let selected_resource_person= data.session.resource_person;
                            $('#edit_session_title').val(data.session.title);
                            $('#edit_remark').val(data.session.remark);
                            const session_date = new Date(data.session.session_date);
                            const day = session_date.getDate().toString().padStart(2, '0');
                            const month = (session_date.getMonth() + 1).toString().padStart(2, '0'); 
                            const year = session_date.getFullYear().toString();
                            const formattedDate = `${day}-${month}-${year}`;
                            // $('#edit_session_date').val(session_date.toLocaleDateString());
                            $('#edit_session_date').val(formattedDate);
                             $('#edit_session_duration_from').val(data.session.session_from);
                            $('#edit_session_duration_to').val(data.session.session_to);
                            $('#edit_session_type').val(data.session.session_type).attr('selected', true);
                            $('#edit_resource_type').val(data.session.resource_type);
                            $('#edit_resource_type').trigger('change.select2');
                            
                            if(data.session.resource_type==2)
           {
            $('.remark').show();
            $('.remark').prop('required',true);
            $('.resource_person').next(".select2-container").hide();
            $('.resource_person').prop('required',false);
            hideDropdown();
           }else{
            $('.remark').hide();
            $('.resource_person').show();
            $('.resource_person').next(".select2-container").show();
            $('.remark').prop('required',false);
            $('.resource_person').prop('required',true);
            $('#edit_resource_person').prop('required',true);
           }    
          
                           if(data.session.resource_type==0){
                         
                            $.each(data.resource_person.internal,function(id,name) {
                              
                                var newOption = new Option(name, id);
                                $('#edit_resource_person').append(newOption);
                                 $('#edit_resource_person').val(selected_resource_person);
                            //     $("#lang").select2().select2('val','asp');
                            $('#edit_resource_person').trigger('change.select2');
                            // $("#edit_resource_person").select2('data', { id:id, text: name});
                            // $("#lang").select2().select2('val',);
                           });
                     
                          }else if(data.session.resource_type==1){
                            $.each(data.resource_person.external,function(id,name){
                                
                                var newOption = new Option(name, id);
                                $('#edit_resource_person').append(newOption);
                                $('#edit_resource_person').val(selected_resource_person);
                            $('#edit_resource_person').trigger('change.select2');
                           });
                          }
                    },
                });
               
        });

                /// update form  
                $("#editSession").on('submit', function(e) {
            e.preventDefault();
            var formStaticData = $(this).serialize();
            $.ajax({
                url: "{{ route('admin.training.session.update') }}",
                data: formStaticData,
                method: 'post',
                dataType: 'json',
                beforeSend: function() {
                    var percentage = '0';
                },
                complete: function(xhr) {
                    $('.session-update').prop("disabled", false);

                    
                },
                success: function(response) {
                    if (response.success == 1) {
                        $('#cEditResponseMsg').removeClass("alert-danger");
                        $('#cEditResponseMsg').addClass("alert-success");
                        $('#cEditResponseMsg').html(response.message);
                        $('#cEditResponseMsg').show();
                    }
                    $('#responseMsg').show();
                    setTimeout(function(){
      location.reload(true);
   }, 2000);
                },
                error: function(xhr) {
                    $('#cEditResponseMsg').removeClass("alert-success");
                    $('#cEditResponseMsg').addClass("alert-danger");
                    const responses = xhr.responseJSON.errors;
                    $.each(responses, function(i, v) {

                        $('#cEditResponseMsg').empty().append(v);

                    });
                    $('#cEditResponseMsg').show();
                }
            });
        });


                    ///  Training Material Upload  file 
                    $('#material_upload').on('show.bs.modal', function(event) {
                    // var officeorderid = $(event.relatedTarget).attr('data-officeorderuploadid');
                    var session_id = $(event.relatedTarget).attr('data-sessionid');
                    // $("#officeorder_upload_id").val(officeorderid);
                    $("#sessionid").val(session_id);
                });

                    $('#material_upload').on('hidden.bs.modal', function(event) {
                    $('#materialUpload')[0].reset();
                    $('#cResponseMsg').hide();
                });

                $("#materialUpload").on('submit', function(e) {
                    e.preventDefault();
                    var eventButton = $(this);
                    var files = $('#file')[0].files;
                    var formStaticData = $(this).serializeArray();
                    var data = new FormData();
                    $.each(formStaticData, function(key, input) {
                        data.append(input.name, input.value);
                    });
                    data.append('file', files[0]);
                    $.ajax({
                        url: "{{ route('admin.agenda.session.upload_material_file') }}",
                        data: data,
                        method: 'post',
                        dataType: 'json',
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            var percentage = '0';
                        },
                        uploadProgress: function(event, position, total, percentComplete) {
                            var percentage = percentComplete;
                            $('.progress .progress-bar').css("width", percentage + '%', function() {
                                return $(this).attr("aria-valuenow", percentage) + "%";
                            })
                        },
                        complete: function(xhr) {

                             $('.corrigendum-submit').prop("disabled", false);
                            table.ajax.reload(null, false);
                        },
                        success: function(response) {
                            if (response.success == 1) {
                                $('#cResponseMsg').removeClass("alert-danger");
                                $('#cResponseMsg').addClass("alert-success");
                                $('#cResponseMsg').html(response.message);
                                $('#cResponseMsg').show();
                            }
                            $('#responseMsg').show();
                            $('#materialUpload')[0].reset();
                        },


                        error: function(xhr) {
                            console.log(xhr.responseJSON.errors);
                            $('#cResponseMsg').removeClass("alert-success");
                            $('#cResponseMsg').addClass("alert-danger");
                            const responses = xhr.responseJSON.errors;
                            $.each(responses, function(i, v) {

                                $('#cResponseMsg').empty().append(v);

                            });
                            $('#cResponseMsg').show();


                        }
                    });

                });

                /**  Training Material Remove **/
        $(document).on('click', '.removeMaterial', function() {
            var choice = confirm('Do you really want to delete this Training Session Material ?');
            if (choice === true) {
                var id = $(this).attr('materialid');
                var APP_URL = {!!json_encode(url('/')) !!};
                $(this).parent().parent().remove();
                $.ajax({
                    url: APP_URL + '/user/agenda/removematerial/' + id,
                    type: "GET",
                    dataType: "json",
                    complete: function(xhr) {

                        //$('.corrigendum-submit').prop("disabled", false);
                        table.ajax.reload(null, false);
                        },
                    success: function(data) {
                        if (data == 1) {
                            $('.alert-success').html('Material Deleted successfully');
                            
                        }else{
                            $('.alert-danger').html('Something went wrong ');
                        }
                    }
                });
                return true;
            }
            return false;
        });

        $('#profile-tab').on('click',function(){
            table.ajax.reload(null, false);
            // $('.pdfview').hide();
        });
        // $('#home-tab').on('click',function(){
        //     $('.pdfview').show();
        // });

        $('#final_submit').on('click',function(){
            var choice = confirm('Do you really want to final submit?,you will not be able to add or delete it further ');
            if (choice === true) {
                var Training_id ="{{$training->id}}"; 
                var APP_URL = {!!json_encode(url('/')) !!};
                $.ajax({
                    url: APP_URL + '/user/trainingsession/finalsubmit/' + Training_id,
                    type: "GET",
                    dataType: "json",
                    complete: function(xhr) {

                    },
                    success: function(data) {
                        if (data.success == 1) {
                            $("tr:eq(1)").remove();
                            $('#trainingsessions th:last'). remove(); 
                            $('#trainingsessions').find('td:last-child').remove(); 
                            $('.alert-success').html('Final submission successfully');
                            $('#final_submit').hide();
                        }else{
                            $('.alert-danger').html('Something went wrong ');
                            $('#final_submit').show();
                        }
                          },
                        });
                        return true;
                    }
              return false;
        });

$('.session_title,.remark').keyup(function() {
        var $th = $(this);
        var inputValue = $th.val();
        var regex = /^[a-zA-Z.,+()#/\s-]+$/;
        if (!regex.test(inputValue)) {
            $th.val(inputValue.replace(/[^a-zA-Z0-9.,+()#/\s-]/g, ''));
        } 
    });



    
    //------------------------ start Repeating Training  ------/ 
    $('#repeat_training').on('click', function() {
        $('#repeat_training').on('change', function() {

            if ($('#repeat_training').is(':checked')) {
                $('#new_training').prop('checked', false);
                $('#div1').css('display', 'none');
                $('#div2').css('display', 'block');
            }
        });

        var crt_cat_and_sub_cat_id = $('#repeat_training').val();
        var crtid = '{{$training->id}}';

        var rurl = "{{route('admin.agenda.repeating.getTrainingList',['training'=>':crtid'])}}";
        rurl = rurl.replace(':crtid', crtid);
        
        $.ajax({
            // url: APP_URL + '/user/training/all-list-ajax/' + crt_cat_and_sub_cat_id,
            url: rurl,
            type: "GET",
            dataType: "json",
            success: function(data) {
                $('#tableContainer').html(data.html);
                $('.select2').select2();
            }
        });
    });

    var last_name_with_id;
    var faculty_name_with_id;
    $(document).on('change', '#get_crt_id', function() {
    
        var Crt_idd = $(this).val();
        var rrurl = "{{route('admin.agenda.repeating.get_repeating_training',['Crt_idd'=>':Crt_idd'])}}";
        rrurl = rrurl.replace(':Crt_idd', Crt_idd);

        $.ajax({
            // url: APP_URL + '/user/repeat/training/list-ajax/' + Crt_idd,
            url: rrurl,
            type: "GET",
            dataType: "json",
            beforeSend: function() {
                
                $('#session_table').empty();
                $('#dublicate_final').hide();
                        
                            $('#loader').show(); 
                        
                        },
                        complete: function() {
                          
                            $('#loader').hide(); 
                            $('#dublicate_final').show();
                        },
            success: function(response) {
           
                $('#div1').css('display', 'none');
                $('#div3').css('display', 'block');
                $('#session_table').empty();
                
                var sessions = response.sessions;
                var sessionTypes = response.sessionTypes;
                last_name_with_id = response.last_name_with_id;
                faculty_name_with_id = response.faculty_name_with_id;

                $.each(sessions, function(index, session) {
                    var sessionDate = new Date(session.session_date);
                    var sessionFrom = session.session_from;
                    var sessionTo = session.session_to;
                    var sessionDateFormatted = sessionDate.getDate().toString().padStart(2, '0') + '-' + (sessionDate.getMonth() + 1).toString().padStart(2, '0') + '-' + sessionDate.getFullYear();
                    var sessionFromFormatted = sessionFrom.substring(0, 5);
                    var sessionToFormatted = sessionTo.substring(0, 5);
                    var DuplicateAgendaDate = '<input type="text" name="duplicate_agenda_date[]" value="' + sessionDateFormatted + '" class="form-control date duplicate_agenda_date" placeholder="{{ trans("Agenda Date") }}" autocomplete="off" required>';
                    var DuplicateSessionDurationFrom = '<input type="text" name="duplicate_session_duration_from[]" value="' + sessionFromFormatted + '" class="form-control date duplicate_session_duration_from timepicker" placeholder="Start Time" autocomplete="off" required>';
                    var DuplicateSessionDurationTo = '<input type="text" name="duplicate_session_duration_to[]" value="' + sessionToFormatted + '" class="form-control date duplicate_session_duration_to timepicker" placeholder="End Time" autocomplete="off" required>';

                    // Build the session type dropdown
                    var DuplicateSessionTypeDropdown = '<select class="form-control duplicate_session_type" name="duplicate_session_type[]" id="" autocomplete="off" required>';
                    DuplicateSessionTypeDropdown += '<option value=""> Please Select </option>';
                    $.each(sessionTypes, function(typeId, typeTitle) {
                        var selected_1 = (session.session_type == typeId) ? 'selected' : ''; // Mark session type as selected if it matches
                        DuplicateSessionTypeDropdown += '<option value="' + typeId + '" ' + selected_1 + '>' + typeTitle + '</option>';
                    });
                    DuplicateSessionTypeDropdown += '</select>';
                    //session title
                    var DuplicateSessionTitle = '<input type="text" name="duplicate_session_title[]" value="' + session.title + '" class="form-control duplicate_session_title" autocomplete="off" required>';
                    // Build the resource_type type dropdown
                    var DuplicateResourceTypeDropdown = '<select class="form-control duplicate_resource_type" name="duplicate_resource_type[]" id="" autocomplete="off" required>';
                    DuplicateResourceTypeDropdown += '<option value=""> Please Select </option>';
                    DuplicateResourceTypeDropdown += '<option value="0" ' + (session.resource_type == 0 ? 'selected' : '') + '>Internal</option>';
                    DuplicateResourceTypeDropdown += '<option value="1" ' + (session.resource_type == 1 ? 'selected' : '') + '>External</option>';
                    DuplicateResourceTypeDropdown += '<option value="2" ' + (session.resource_type == 2 ? 'selected' : '') + '>Other</option>';
                    DuplicateResourceTypeDropdown += '</select>';
                    // resource_type code start
                    var DuplicateResourcePersonDropdown = '';
                    if (session.resource_type == 0) {
                        // Build the resource_person type dropdown when resource_type==0
                        DuplicateResourcePersonDropdown = '<select class="form-control select2 duplicate_resource_person" name="duplicate_resource_person[]" id="" autocomplete="off">';
                        DuplicateResourcePersonDropdown += '<option value=""> Please Select </option>';
                        $.each(last_name_with_id, function(index, user) {
                            var selected_2 = (session.resource_person == user.id) ? 'selected' : ''; // Mark session type as selected if it matches
                            DuplicateResourcePersonDropdown += '<option value="' + user.id + '" ' + selected_2 + '>' + user.first_name + ' ' + user.last_name + '</option>';
                        });
                        DuplicateResourcePersonDropdown += '</select>';

                    }

                    if (session.resource_type == 1) {
                        // Build the resource_person type dropdown when resource_type==1
                        DuplicateResourcePersonDropdown = '<select class="form-control select2 duplicate_resource_person" name="duplicate_resource_person[]" id="" autocomplete="off" >';
                        DuplicateResourcePersonDropdown += '<option value=""> Please Select </option>';
                        $.each(faculty_name_with_id, function(index, faculty) {
                            var selected_2 = (session.resource_person == faculty.id) ? 'selected' : ''; // Mark session type as selected if it matches
                            DuplicateResourcePersonDropdown += '<option value="' + faculty.id + '" ' + selected_2 + '>' + faculty.name + '</option>';
                        });
                        DuplicateResourcePersonDropdown += '</select>';

                    }

                    if (session.resource_type == 2) {
                        // Build the resource_person type input box when resource_type==2
                        DuplicateResourcePersonDropdown = '<input class="form-control duplicate_resource_person" name="duplicate_resource_person[]" id="" value="' + session.remark + '" placeholder="Enter your remarks" autocomplete="off">';
                    }
                    // resource_type code end
                    var training_sessions_file_name = session.file_name;
                    var materialsId = session.material_id;
                    var DuplicateTrainingSessionMaterialView = "";
                    if (materialsId == null || materialsId == "") {
                        DuplicateTrainingSessionMaterialView = '<button class="btn btn-outline-danger delete-row" title="Delete Current Row" style="height: 35px;"><i class="fa fa-trash"></i></button> <button id="addRowButton" class="btn btn-outline-primary add_new_row addRowButton" data-id="' + training_sessions_file_name + '" title="Add New Row">+</button>';
                        DuplicateTrainingSessionMaterialView += '<input type="hidden"class="duplicate_material_upload" name="duplicate_material_upload[]" value="' + training_sessions_file_name + '">';
                    } else {
                        DuplicateTrainingSessionMaterialView = '<a href="' + "{{ route('admin.agenda.session.training.materialView', ['materialDoc' => '__material_id__']) }}".replace('__material_id__', materialsId) + '"  target="_blank" title="View Training Material"><i class="fa fa-file-pdf-o text-danger fa-lg" ></i></a> <button class="btn btn-outline-danger delete-row" title="Delete Current Row" style="height: 35px;"><i class="fa fa-trash"></i></button> <button id="addRowButton" class="btn btn-outline-primary add_new_row addRowButton" data-id="' + training_sessions_file_name + '" title="Add New Row">+</button>';
                        DuplicateTrainingSessionMaterialView += '<input type="hidden"class="duplicate_material_upload" name="duplicate_material_upload[]" value="' + training_sessions_file_name + '">';
                    }



                    // Construct the HTML for the row
                    var rowHtml = '<tr>';
                    rowHtml += '<td class="text-center serial-number">' + (index + 1) + '</td>';
                    rowHtml += '<td class="text-center">' + DuplicateAgendaDate + '</td>';
                    rowHtml += '<td class="text-center">' + DuplicateSessionDurationFrom + '</td>';
                    rowHtml += '<td class="text-center">' + DuplicateSessionDurationTo + '</td>';
                    rowHtml += '<td class="text-center">' + DuplicateSessionTypeDropdown + '</td>';
                    rowHtml += '<td class="text-center">' + DuplicateSessionTitle + '</td>';
                    rowHtml += '<td class="text-center">' + DuplicateResourceTypeDropdown + '</td>';
                    rowHtml += '<td class="text-center duplicate_resource_person">' + DuplicateResourcePersonDropdown + '</td>';
                    rowHtml += '<td class="text-center">' + DuplicateTrainingSessionMaterialView + '</td>';
                    rowHtml += '</tr>';
                    $('#session_table').append(rowHtml);

                });
                $('.select2').select2();
            }

        }).done(function() {
            $('.app-body').addClass('remove-overflow');
            setTimeout(function() {
                $("#overlay").fadeOut(300);
            }, 500);

        });

    });


    $(document).on('click', '.addRowButton', function(e) {
        e.preventDefault();
        var dataId = $(this).data('id');
        var emptyDuplicateAgendaDate = '<input type="text" name="duplicate_agenda_date[]" class="form-control date duplicate_agenda_date" placeholder="{{ trans("Agenda Date") }}" autocomplete="off" required>';
        var emptyDuplicateSessionDurationFrom = '<input type="text" class="form-control date duplicate_session_duration_from timepicker" placeholder="Start Time" autocomplete="off"  name="duplicate_session_duration_from[]" required readonly>';
        var emptyDuplicateSessionDurationTo = '<input type="text" class="form-control date duplicate_session_duration_to timepicker" placeholder="End Time" autocomplete="off"  name="duplicate_session_duration_to[]" required readonly>';
        var emptySessionTypeDropdown = '<select class="form-control duplicate_session_type" name="duplicate_session_type[]" id="" autocomplete="off" required>';
        emptySessionTypeDropdown += '<option value=""> Please Select </option>';
        $.each(sessionTypes, function(typeId, typeTitle) {
            emptySessionTypeDropdown += '<option value="' + typeId + '">' + typeTitle + '</option>';
        });
        emptySessionTypeDropdown += '</select>';
        var emptyDuplicateSessionTitle = '<input type="text" class="form-control duplicate_session_title" name="duplicate_session_title"  placeholder="Please Enter Here Session Title" autocomplete="off" required>';
        var emptyResourceTypeDropdown = '<select class="form-control duplicate_resource_type" name="duplicate_resource_type[]" id="" autocomplete="off" required>';
        emptyResourceTypeDropdown += '<option value=""> Please Select </option>'
        emptyResourceTypeDropdown += '<option value="0">Internal</option>';
        emptyResourceTypeDropdown += '<option value="1">External</option>';
        emptyResourceTypeDropdown += '<option value="2">Other</option>';
        emptyResourceTypeDropdown += '</select>';
        var emptyResourcePersonDropdown = '<select class="form-control select2 duplicate_resource_person" name="duplicate_resource_person[]" id="" autocomplete="off">';
        emptyResourcePersonDropdown += '<option value=""> Please Select </option>'
        emptyResourcePersonDropdown += '</select>';
        var emptyDuplicateMaterialUpload = '<input type="file" class="form-control duplicate_material_upload" name="duplicate_material_upload[]" id="" value="" autocomplete="off" title="Only PDF File Accept ( Max Size: 3 MB )" accept=".pdf, application/pdf" style="height:45px;padding:0px;">';
        var emptyDuplicateActionButton = '<button class="btn btn-outline-danger delete-row" title="Delete Current Row" style="height: 35px;"><i class="fa fa-trash"></i></button> <button class="btn btn-outline-primary add_new_row" data-id="' + dataId + '" title="Add New Row">+</button>';
        var emptyRowHtml = '<tr>';
        var rowCount = $('#session_table tr').length + 1; // Get the current row count to increment serial number
        emptyRowHtml += '<td class="text-center serial-number">' + rowCount + '</td>'; // Added a serial-number class
        emptyRowHtml += '<td class="text-center">' + emptyDuplicateAgendaDate + '</td>';
        emptyRowHtml += '<td class="text-center">' + emptyDuplicateSessionDurationFrom + '</td>';
        emptyRowHtml += '<td class="text-center">' + emptyDuplicateSessionDurationTo + '</td>';
        emptyRowHtml += '<td class="text-center">' + emptySessionTypeDropdown + '</td>';
        emptyRowHtml += '<td class="text-center">' + emptyDuplicateSessionTitle + '</td>';
        emptyRowHtml += '<td class="text-center">' + emptyResourceTypeDropdown + '</td>';
        emptyRowHtml += '<td class="text-center duplicate_resource_person">' + emptyResourcePersonDropdown + '</td>';
        emptyRowHtml += '<td class="text-center">' + emptyDuplicateActionButton + '</td>';
        emptyRowHtml += '</tr>';
        $(this).closest('tr').after(emptyRowHtml);
        $('.select2').select2();
        updateSerialNumbers();
    });

    $(document).on('click', '.delete-row', function() {
        $(this).closest('tr').remove(); // Delete the row

        updateSerialNumbers();
    });


    function updateSerialNumbers() {
        $('#session_table tr').each(function(index) {
            $(this).find('.serial-number').text(index + 1);
        });
    }
    $(document).on('change', '.duplicate_resource_type', function() {

        var resourceType = $(this).val();

        var resourcePersonField = $(this).closest('tr').find('.duplicate_resource_person');
        resourcePersonField.empty();
        var newResourcePersonHtml = '';

        if (resourceType == 0) { // Internal
            newResourcePersonHtml = '<select class="form-control select2 duplicate_resource_person" name="duplicate_resource_person[]" id="" autocomplete="off">';
            newResourcePersonHtml += '<option value="">Please Select</option>';
            $.each(last_name_with_id, function(index, user) {
                newResourcePersonHtml += '<option value="' + user.id + '">' + user.first_name + ' ' + user.last_name + '</option>';
            });
            newResourcePersonHtml += '</select>';
        }

        if (resourceType == 1) { // External
            newResourcePersonHtml = '<select class="form-control select2 duplicate_resource_person" name="duplicate_resource_person[]" id="" autocomplete="off">';
            newResourcePersonHtml += '<option value="">Please Select</option>';
            $.each(faculty_name_with_id, function(index, faculty) {
                newResourcePersonHtml += '<option value="' + faculty.id + '">' + faculty.name + '</option>';
            });
            newResourcePersonHtml += '</select>';
        }

        if (resourceType == 2) { // Other
            newResourcePersonHtml = '<input class="form-control duplicate_resource_person" name="duplicate_resource_person[]" id="" placeholder="Enter your remarks" autocomplete="off">';
        }


        if (resourceType == "") { // Empty
            newResourcePersonHtml = '<select class="form-control select2 duplicate_resource_person" name="duplicate_resource_person[]" id="" autocomplete="off">';
            newResourcePersonHtml += '<option value=""> Please Select </option>'
            newResourcePersonHtml += '</select>';
        }
        resourcePersonField.html(newResourcePersonHtml); // Use .html() to set the correct HTML content
        if (resourceType == 0 || resourceType == 1) {
            resourcePersonField.find('select').select2(); // Only initialize select2 for select elements
        }
        if (resourceType == 2) {

            $('.select2').select2('destroy');
        }
    });

    $(document).on('focus', '.duplicate_agenda_date', function() {
        if (!$(this).data('datepicker')) {
            $(this).datepicker({
                autoclose: true,
                minDate: "{{ date('d-m-Y', strtotime($training->start_date)) }}",
                maxDate: "{{ date('d-m-Y', strtotime($training->end_date)) }}",
                dateFormat: "{{ config('app.date_format_js') }}",
                onSelect: function(dateText, inst) {
                    updateContent(dateText);
                },
                showButtonPanel: true,
                numberOfMonths: 2
            });
        }
    });

    function updateContent(selectedDate) {
        if (selectedDate != null || selectedDate != "") {
            $(document).on('focus', '.duplicate_session_duration_from', function() {
                $(this).removeAttr('readonly');
                $(this).timepicker({
                    timeFormat: 'H:i',
                    step: 5,
                    minTime: '8:00',
                    maxTime: '19:45',
                    dropdown: true,
                    scrollbar: true,
                    change: function(time) {
                        $(this).closest('tr').find('.duplicate_session_duration_to').timepicker('option', 'minTime', time);
                    }
                });
            });
        }
    }

    $(document).on('focus', '.duplicate_session_duration_to', function() {
        $(this).removeAttr('readonly'); // Remove the readonly attribute
        $(this).timepicker({
            timeFormat: 'H:i',
            step: 5,
            minTime: '8:05',
            maxTime: '20:00',
            dropdown: true,
            scrollbar: true,
        });
    });

    $(document).on('focus', '.duplicate_session_duration_from', function() {
        var checkDuplicateAgendaDate = $(this).closest('tr').find('.duplicate_agenda_date').val();
        if (checkDuplicateAgendaDate != null && checkDuplicateAgendaDate != "") {

            $(this).closest('tr').find('.duplicate_session_duration_from').timepicker({
                timeFormat: 'H:i',
                step: 5,
                minTime: '8:00',
                maxTime: '19:45',
                dropdown: true,
                scrollbar: true
            });


            $(this).closest('tr').find('.duplicate_session_duration_to').timepicker({
                timeFormat: 'H:i',
                step: 5,
                minTime: '8:05',
                maxTime: '20:00',
                dropdown: true,
                scrollbar: true
            });

        } else {
            // Alert if agenda date is not set
            alert("Please select the Agenda Date before filling in the Start Time.");
            $(this).blur();
        }
    });

    $(document).on('focus', '.duplicate_session_duration_to', function() {
        var checkDuplicateAgendaDate = $(this).closest('tr').find('.duplicate_agenda_date').val();
        if (checkDuplicateAgendaDate != null && checkDuplicateAgendaDate != "") {
            // Initialize timepicker for 'from' field
            $(this).closest('tr').find('.duplicate_session_duration_from').timepicker({
                timeFormat: 'H:i',
                step: 5,
                minTime: '8:00',
                maxTime: '19:45',
                dropdown: true,
                scrollbar: true
            });

            // Initialize timepicker for 'to' field (if not already initialized)
            $(this).closest('tr').find('.duplicate_session_duration_to').timepicker({
                timeFormat: 'H:i',
                step: 5,
                minTime: '8:05',
                maxTime: '20:00',
                dropdown: true,
                scrollbar: true
            });

        } else {
            // Alert if agenda date is not set
            alert("Please select the Agenda Date before filling in the End Time.");
            $(this).blur();
        }
    });


    $('#new_training').on('change', function() {
        if ($('#new_training').is(':checked')) {
            $('#repeat_training').prop('checked', false);
            $('#div1').css('display', 'block');
            $('#div2').css('display', 'none');
            $('#div3').css('display', 'none');
        }
    });




    $(document).on('click', '#dublicate_final_submit', function() {

        if (!confirm("Are you sure you want to finalize the submission? You will not be able to make any further changes.")) {
            return false; // Stop execution if user cancels
        }
        var training_id = "{{$training->id}}";
        var duplicate_start_date_store = $('#duplicate_start_date').val();
        var duplicate_end_date_store = $('#duplicate_end_date').val();

        // Initialize the FormData object
        var formData = new FormData();
        formData.append('training_id', training_id);
        formData.append('duplicate_start_date_store', duplicate_start_date_store);
        formData.append('duplicate_end_date_store', duplicate_end_date_store);

        // Initialize arrays to store field values
        var duplicate_serial_number_store = [];
        var duplicate_agenda_date_store = [];
        var duplicate_session_duration_from_store = [];
        var duplicate_session_duration_to_store = [];
        var duplicate_session_type_store = [];
        var duplicate_session_title_store = [];
        var duplicate_resource_type_store = [];
        var duplicate_resource_person_store = [];
        var duplicate_material_upload_store = [];



        // Loop through each .serial-number input field and store the value in the array
        $('.serial-number').each(function() {
            var serialNumber = $(this).text();
            if (serialNumber) {
                duplicate_serial_number_store.push(serialNumber); // Store the serial number in the array
                formData.append('duplicate_serial_number_store[]', serialNumber); // Append to formData for AJAX submission
            }
        });

        // Loop through each .duplicate_agenda_date input field and store the value in the array
        $('.duplicate_agenda_date').each(function() {
            var duplicate_agenda_date_value = $(this).val();
            if (duplicate_agenda_date_value !== '') {
                duplicate_agenda_date_store.push(duplicate_agenda_date_value);
                formData.append('duplicate_agenda_date_store[]', duplicate_agenda_date_value); // Append to formData
            }
        });

        // Loop through each .duplicate_session_duration_from input field and store the value in the array
        $('.duplicate_session_duration_from').each(function() {
            var duplicate_session_duration_from_value = $(this).val();
            if (duplicate_session_duration_from_value !== '') {
                duplicate_session_duration_from_store.push(duplicate_session_duration_from_value);
                formData.append('duplicate_session_duration_from_store[]', duplicate_session_duration_from_value); // Append to formData
            }
        });

        // Loop through each .duplicate_session_duration_to input field and store the value in the array
        $('.duplicate_session_duration_to').each(function() {
            var duplicate_session_duration_to_value = $(this).val();
            if (duplicate_session_duration_to_value !== '') {
                duplicate_session_duration_to_store.push(duplicate_session_duration_to_value);
                formData.append('duplicate_session_duration_to_store[]', duplicate_session_duration_to_value); // Append to formData
            }
        });

        // Loop through each .duplicate_session_type input field and store the value in the array
        $('.duplicate_session_type').each(function() {
            var selectedValueSessionType = $(this).val();
            if (selectedValueSessionType) {
                duplicate_session_type_store.push(selectedValueSessionType);
                formData.append('duplicate_session_type_store[]', selectedValueSessionType); // Append to formData
            }
        });

        // Loop through each .duplicate_session_title input field and store the value in the array
        $('.duplicate_session_title').each(function() {
            var duplicate_session_title_value = $(this).val();
            if (duplicate_session_title_value !== '') {
                duplicate_session_title_store.push(duplicate_session_title_value);
                formData.append('duplicate_session_title_store[]', duplicate_session_title_value); // Append to formData
            }
        });

        // Loop through each .duplicate_resource_type input field and store the value in the array
        $('.duplicate_resource_type').each(function() {
            var selectedValueResouceType = $(this).val();
            if (selectedValueResouceType) {
                duplicate_resource_type_store.push(selectedValueResouceType);
                formData.append('duplicate_resource_type_store[]', selectedValueResouceType); // Append to formData
            }
        });

        // Loop through each .duplicate_resource_person input field and store the value in the array
        $('.duplicate_resource_person').each(function() {
            var selectedValueResoucePerson = $(this).val();
            if (selectedValueResoucePerson) {
                duplicate_resource_person_store.push(selectedValueResoucePerson);
                formData.append('duplicate_resource_person_store[]', selectedValueResoucePerson); // Append to formData
            }
        });


        $('.duplicate_material_upload').each(function() {

            var previousFileName = $(this).val();
            if (previousFileName) {
                formData.append('duplicate_material_upload_store[]', previousFileName);
            } else {
                previousFileName = "";
                formData.append('duplicate_material_upload_store[]', previousFileName);
            }

        });

        // Check if all arrays have the same length before sending the data
        if (duplicate_serial_number_store.length === duplicate_agenda_date_store.length &&
            duplicate_serial_number_store.length === duplicate_session_duration_from_store.length &&
            duplicate_serial_number_store.length === duplicate_session_duration_to_store.length &&
            duplicate_serial_number_store.length === duplicate_session_type_store.length &&
            duplicate_serial_number_store.length === duplicate_session_title_store.length &&
            duplicate_serial_number_store.length === duplicate_resource_type_store.length &&
            duplicate_serial_number_store.length === duplicate_resource_person_store.length) {


            // Ensure that CSRF token is included in the AJAX request headers
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Send the data using AJAX
            $.ajax({
                url: "{{ route('admin.duplicate.training.session.finalsubmit') }}",
                type: 'POST',
                data: formData,
                processData: false, // Don't process the data
                contentType: false, // Don't set content type
                success: function(response) {
                    alert(response.message);
                    location.reload();
                },
                error: function(xhr) {
                    // Handle validation errors if they exist in the response
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        var errorMessages = '';

                        // Loop through the validation errors and format them into a string
                        $.each(xhr.responseJSON.errors, function(field, messages) {
                            errorMessages = messages.join("\n") + "\n";
                        });

                        // Display the error messages in an alert
                        alert("Validation errors:\n" + errorMessages);
                    } else {
                        // In case of any other error, show a general error message
                        alert('An error occurred while processing your request. Please try again later.');
                    }
                }
            });

        } else {
            alert("Please fill all required details.");
            return false;
        }
    });

    //--------------------------------------- End Repeating Training ------------------------//
    
</script>
@endpush