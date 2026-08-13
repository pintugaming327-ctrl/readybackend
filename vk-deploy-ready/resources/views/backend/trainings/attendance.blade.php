@extends('backend.layouts.app')

@section('title', __('labels.backend.attandences.title').' | '.app_name())
@push('after-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">
     
    <style>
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

    </style>

@endpush

@section('content')
    {{ html()->form('post', route('admin.trainings.attendancesave'))->acceptsFiles()->class('form-horizontal')->open() }}
    <div class="card">
         <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.attandences.create')</h3>
             @if (Session::has('message'))
                <div class="alert alert-success">{{ Session::get('message') }}</div>
            @endif
            <div class="float-right">
                @foreach($year as $y)
                        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$y->year}}</p>
                @endforeach
            </div>
            <!--<div class="float-right">
                <a href="{{ route('admin.crt.index') }}"
                   class="btn btn-success">@lang('labels.backend.crts.view')</a>
            </div>-->
        </div> 
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                
              <div class="form-group row">   
               <div class="col-12 col-lg-6 form-group">
                    {!! Form::label('z',trans('labels.backend.attandences.fields.training_id'), ['class' => 'control-label']) !!}
                    <select class="form-control select2" name= "training_id">
                        <option value="">Select Training</option>
                        @foreach($attendance as $attendancedata)
                        <option value="{{base64_encode($attendancedata->id)}}">{{$attendancedata->title}}</option>
                        @endforeach
                    </select>

                    <input type="hidden" name="department_id" id="department_id" value="{{$departmentid}}">
                </div>
                <div class="col-12 col-lg-6 form-group">
                	<label class ="control-label">Attendance</label>
                 <select class="form-control select2" name="training_date">
                       <option value="">Please select</option>
                    </select>
                </div>

                 <div class="col-12 col-lg-6 form-group uploadAttandence">
                 	<label class ="control-label">Upload Attendance Sheet</label>
               <input type="file" name="offattendance" lass="form-control"> 
                </div> 
                <div class="col-12">
                    <div class="table-responsive">
                        <table id="myTable"
                               class="table table-bordered table-striped ">
                            <thead>
                            <tr>
                                <th>@lang('labels.general.sr_no')</th>
                                <th>@lang('labels.backend.attandences.fields.name')</th>
                                <th>@lang('labels.backend.attandences.fields.designation')</th>
                                <th>Certificate<br/>(if available)</th>
                                <th>@lang('labels.backend.attandences.fields.present')</th>
                            </tr>
                            </thead>
                            
                            <tbody>
                                
                            </tbody>
                                    
                        </table>
                    </div>
                </div>



                </div>

                    <div class="form-group row justify-content-center" id="subbtn">
                        <div class="col-12">
                        {{ form_submit(__('buttons.general.crud.submit')) }}
                        </div>
                    </div><!--col-->
                </div>
            </div>
        </div>
    </div>
    {{ html()->form()->close() }}
 <script type="text/javascript">

 function hideShowCertificate(e){
      att=e.getAttribute('attr');
      newvalue="";
     if(e.value==0){
        $('.cert'+att).hide();
        $('.cert'+att).val(newvalue);
     }   else{
        $('.cert'+att).show();

     } 
 }
    $(document).ready(function() {
        $('select[name="training_id"]').on('change', function() {
            var trainingID = $(this).val();
            var typeForHtml = '<option value="">Please select</option>';
            if(trainingID){
                var table = $("#myTable");
                $.ajax({
                    url: 'userattandence/'+trainingID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        
                        $("#myTable > tbody").html("");
                        var num = 1;

                        $.each(data, function(a,b) {
                            if(a==0){
                                if(b.mode_of_training==1){
                                    $('.uploadAttandence').hide();
                                }if(b.mode_of_training==0){
                                    $('.uploadAttandence').show();
                                }
                            }
                            var pselected = "";
                            var aselected = "";
                            if(b.present == 1) {
                                pselected = "selected=selected";
                            }
                            if(b.present == 0) {
                                aselected = "selected=selected";
                            }
                               var sel = '<select name="attendance[]" class=" attendence form-control" onchange="hideShowCertificate(this)" attr="'+num+'"><option value="1" '+pselected+'>Present</option><option value="0" '+aselected+'>Absent</option></select>';
                            $(table).append($('<tr>')
                                .append(
                                    $('<td>').append(num+1))
                                .append($("<td><input type='hidden' id='name"+num+"' name='name[]' value="+b.first_name+"><input type='hidden' id='first_name"+num+"' name='user_id[]' value="+b.user_id+"></td>").append(b.first_name))
                                .append($("<td><input type='hidden' id='designation"+num+"' name='designation[]' value="+b.designation+"><input type='hidden' id='designation_id"+num+"' name='designation_id[]' value="+b.designation_id+"></td>").append(b.designation))
                                .append('<td><input  class="form-control cert'+num+'" name="files['+num+']" type="file" accept="application/pdf" ></td>')
                                .append($('<td>')
                                .append(sel))                            )
                            num++;
                            $('#subbtn').show();
                        });
                        
                            
                        $('select[name="training_date"]').html(typeForHtml);
            		} 
        		});
            }else{
                $('select[name="training_date"]').html(typeForHtml);
                $('#myTable tbody').empty('');
                $('#subbtn').hide();
            }


            if(trainingID){
                var table = $("#myTable");
                $.ajax({
                    url: 'userattandencedate/'+trainingID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        
                        var num = 1;

                        $.each(data, function(a, b) {
                                var startDate = new Date(b.sdate);
                                var dArr = b.sdate.split("-");  // ex input "2010-01-18"
                                var startDate1 = dArr[2]+ "-" +dArr[1]+ "-" +dArr[0]; //ex out: "18/01/10"

                                var endDate  = new Date(b.edate);
                                //var dArr = b.edate.split("-");  // ex input "2010-01-18"
                                //var endDate = dArr[2]+ "-" +dArr[1]+ "-" +dArr[0]; //ex out: "18/01/10"
                                if(a==0){
                                if(b.mode_of_training==1){
                                    $('.uploadAttandence').hide();
                                }if(b.mode_of_training==0){
                                    $('.uploadAttandence').show();
                                }
                            }
                               

                                var getDateArray = function(start, end){
                                    var arr = new Array();
                                    var dt = new Date(start);
                                    while(dt <= end){
                                        arr.push(new Date(dt));
                                        dt.setDate(dt.getDate() + 1);
                                    }
                                    return arr;
                                }
                                
                                var dateArr = getDateArray(startDate, endDate);
                                var q=dateArr.length;
                                var p;
                                for(p=0; p < q; p++){
                                    var d = dateArr[p].toISOString().replace('T','').replace('Z','').replace('00:00:00.000','')
                                    var dArr = d.split("-");  // ex input "2010-01-18"
                                    var eDate = dArr[2]+ "-" +dArr[1]+ "-" +dArr[0]; //ex out: "18/01/10"
                                    //typeForHtml += '<option value="'+ dateArr[i].toLocaleString()+'">'+ dateArr[i].toLocaleString() +'</option>'; 
                                typeForHtml += '<option value="'+dateArr[p].toISOString().replace('Z','').replace('T','').replace('00:00:00.000','')+'">'+eDate+'</option>';

                                }
                                
                            });
                        $('select[name="training_date"]').html(typeForHtml);
            		} 
        		});
            }else{
                $('select[name="training_date"]').html(typeForHtml);
                $('#myTable tbody').empty('');
            }


         });
         //$('select[name="training_id"]').change();

        });
     </script>
     <script type="text/javascript">
    $(function() {
        
    $('#subbtn').hide();
        
    });
</script>
@endsection
