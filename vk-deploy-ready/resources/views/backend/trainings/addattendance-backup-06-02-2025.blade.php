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

    .checkbox {
        width: 15px;
        height: 15px;

    }

    .selcol:checked {
        background-color: #dc3545 !important;
    }

    .selrow:checked {
        background-color: #dc3545 !important;
    }

    .bootstrap-tagsinput .tag {
        line-height: 1;
        margin-right: 2px;
        background-color: #2f353a;
        color: white;
        padding: 3px;
        border-radius: 3px;
    }
    .performance_ul {
  list-style-type: none;
  margin: 0;
  padding: 0;
  overflow: hidden;
  background-color: #e9e9e9;
}

.performance_li {
  float: left;
}

.performance_li .performance_a {
  display: block;
  color: #333333;
  text-align: center;
  padding: 10px;
  text-decoration: none;
  margin: 2px
}
a.performance_a.active {
   color: white;
    background-color: red;
}
a.performance_a {
    border: 1px solid #c5c5c5;
    background: #f6f6f6;
    font-weight: normal;
    color: #454545;
    text-align: center;
}
#overlay {
            position: fixed;
            top: 0;
            z-index: 100;
            width: 100%;
            height: 100%;
            display: none;
            background: rgba(0, 0, 0, 0.6);
        }

        .cv-spinner {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px #ddd solid;
            border-top: 4px #2e93e6 solid;
            border-radius: 50%;
            animation: sp-anime 0.8s infinite linear;
        }

        @keyframes sp-anime {
            100% {
                transform: rotate(360deg);
            }
        }
	.download-attandence{
    float: right;
    margin-top: 10%;
}
</style>

@endpush

@section('content')
{{ html()->form('post', route('admin.trainings.attendancesave'))->acceptsFiles()->id('attendance')->class('form-horizontal formnotsubmit')->open() }}
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.attandences.create')</h3>
        @if (Session::has('message'))
        <div class="alert alert-success">{{ Session::get('message') }}</div>
        @endif
        <div class="float-right d-none">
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
        <ul class="performance_ul">        
	<li class="performance_li" > 
	<a href="{{ route('admin.trainings.attendance')  }}" class="performance_a {{($geturl == 'attendance')?'active':'';}}">Pending</a> </li>
            <li class="performance_li" >
                <a href="{{route('admin.trainings.attendancedraft')}}" class="performance_a {{($geturl == 'attendancedraft')?'active':'';}}">Draft</a></li>
                <li class="performance_li">
                <a href="{{route('admin.trainings.attendanceverify')}}" class="performance_a {{($geturl == 'attendanceverify')?'active':'';}}">Verification</a></li>
                <li class="performance_li" >
        <a href="{{route('admin.trainings.attendancemarked')}}" class="performance_a {{($geturl == 'attendancemarked')?'active':'';}}">Completed</a></li>
            
        </ul>
        <div class="row">
            <div class="col-12">

                <div class="form-group row">
                    <div class="col-12 col-lg-5 form-group">
                        {!! Form::label('z',trans('labels.backend.attandences.fields.training_id'), ['class' => 'control-label']) !!}
                        <select class="form-control select2" name="training_id" id="training_id">
                            <option value="">Select Training </option>
                            @foreach($attendance as $attendancedata)
                            <option value="{{$attendancedata->id}}" data-crtid="{{$attendancedata->id}}" sdate="{{date('Y-m-d',strtotime($attendancedata->start_date))}}" edate="{{date('Y-m-d',strtotime($attendancedata->end_date))}}">{{$attendancedata->title}} ( {{date('d-m-Y',strtotime($attendancedata->start_date))}} to {{date('d-m-Y',strtotime($attendancedata->end_date))}} )</option>
                            @endforeach
                        </select>

                        <input type="hidden" name="department_id" id="department_id" value="{{$departmentid}}">
                    </div>
                    {{--@if($geturl == 'attendancemarked')
                    @else --}}
                    <div class="col-12 col-lg-3 form-group uploadAttandence">
                    <label class ="control-label">Upload Attendance Sheet</label>
                     <input type="file" name="offattendance" class="form-control" accept="application/pdf" id="attendance_file">
                     <span></span> 
                    </div> 

                    <div class="col-lg-1 uploadAttandence">
                     <button class="btn btn-primary mt-4" type="button" name="upload" id="upload">Upload</button>
                     <span id="cResponseMsg"></span>
                     </div>
                     <div  class="col-lg-1 mt-4" id="attendaceUploadView"></div>
                     {{-- @endif --}}
                    <div class="col-12 col-lg-2 form-group uploadAttandence">
                        <button type="button" class="btn btn-warning download-attandence">Download Attandences Sheet</button>
                    </div>
                    <div class="col-12 divTable" style="display:none">
                        <hr>
                        <div class="row" style="margin:10px">
                            <div class="col-2">
                                <strong>FN: Forenoon</strong>,
                                <strong>AN: Afternoon</strong>
                            </div>
                            <div class="col-5">
                                <div class="form-validation-control float-right">
                                    <input id="myInput" type="text" placeholder="Search..">

                                </div>
                            </div>
                            <div class="col-5">
                                <div class="form-validation-control float-right">
                                <button class=" btn btn-success  buttons-csv buttons-html5" type="button"  id="UserDetails">Download Participants List</button>
                                    <button class="dt-button buttons-csv buttons-html5" type="button" onclick="tableToCSV()"> CSV</button>
                                    <button class="dt-button buttons-csv buttons-html5" type="button" onclick="PrintTable()">Print</button>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="myTable" class="table table-bordered table-striped ">
                                <thead>
                                    <tr class="thead">
                                        <th>@lang('labels.general.sr_no')</th>
                                        <th>Emp.Code</th>
                                        <th>Name</th>
                                        <th>State</th>
                                        {{-- <th>Certificate<br />(if available)</th> --}}
                                        <th class="check text-center">Complete Check <br/>
                                        @if($geturl == 'attendancemarked')
                                        <input disabled type="checkbox" class="checkbox" id="ckbCheckAll" col="0">

                                        @else
                                        <input type="checkbox" class="checkbox" id="ckbCheckAll" col="0">

                                        @endif  
                                    </th>
                                    </tr>
                                </thead>

                                <tbody id="myTableBody">

                                </tbody>

                            </table>
                        </div>
                    </div>



                </div>
                <input id="submittype" type="hidden" name="att_type" value=""></input>
                <div class="form-group row justify-content-center" id="subbtn">
                    <div class="col-12">  
                        @if($geturl == 'attendancemarked')
                        
                        @elseif($geturl == 'attendance') 

                        <button class="btn btn-primary pull-right mr-1" type="submit" onclick="verify()">verify </button>
                        <button class="btn btn-danger pull-right mr-1" type="submit" onclick="saveanddraft()">Draft </button>
                        @elseif($geturl == 'attendancedraft') 
                        <!-- <button class="btn btn-success pull-right" type="submit" onclick="savesubmit()">Final Submit </button>  -->
                        <button class="btn btn-primary pull-right mr-1" type="submit" onclick="verify()">verify </button>
                        <button class="btn btn-danger pull-right mr-1" type="submit" onclick="saveanddraft()">Draft </button>
                        @else                      
                        
                        <button class="btn btn-success pull-right" type="submit" id="finalsubmit" onclick="savesubmit()">Final Submit </button>

                        <button class="btn btn-danger pull-right mr-1" type="submit" onclick="saveanddraft()">Draft </button>
                        
                        
                        @endif
                    </div>
                </div>
                <!--col-->
            </div>
        </div>
    </div>
</div>
{{ html()->form()->close() }}
<div id="sendModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Upload CSV </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body training-view-modal">
                <div class="container-fluid">
                    <p class="dateData"></p>

                    <div class="row">
                        <div class="col-12 col-lg-12 form-group">

                            <div class="form-validation-control">
                                <label for="z" class="custom-file-label require ">Upload File</label>
                                <input class="custom-file-input " id="addDaily" name="addDaily" type="file" accept=".csv">
                                <input class="crtdate" name="crtdate" type="hidden" value="" colm="">
                            </div>
                            <br>
                            <div class="form-validation-control">
                                <button type="button" class="btn btn-success addDaily" data-dismiss="modal">Upload</button>
                                <button type="button" class="btn btn-danger clbutton" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@php 
$date = date('Y-m-d');
@endphp
<input type="hidden" id="currentdate" value="{{$date}}" >
<div id="overlay">
                <div class="cv-spinner">
                    <span class="spinner"></span>
                </div>
            </div>
            @endsection
          
        @push('after-scripts')

<script type="text/javascript">
$('.download-attandence').hide();
$(document).ready(function()
    {
        // Stop user to press enter in textbox
        $(".formnotsubmit").keypress(function(event) {
            if (event.keyCode == 13) {
                event.preventDefault();
                return false;
            }
        });
});

    function savesubmit() {
              document.getElementById("submittype").value = "1";
           }
        function saveanddraft() {
            document.getElementById("submittype").value = "0";
        }
        function verify(){
            document.getElementById("submittype").value = "2";
        }
    function hideShowCertificate(e) {
        att = e.getAttribute('attr');
        newvalue = "";
        if (e.value == 0) {
            $('.cert' + att).hide();
            $('.cert' + att).val(newvalue);
        } else {
            $('.cert' + att).show();

        }
    }
    
    $('.addDaily').click(function() {
        var name = document.getElementById("addDaily").files[0].name;
        var form_data = new FormData();
        var ext = name.split('.').pop().toLowerCase();
        var crtdate = $('.crtdate').val();
        var crtcol = $('.crtdate').attr('colm');
        if (jQuery.inArray(ext, ['csv']) == -1) {
            alert("Invalid File Format\n Upload csv only");
        }

        form_data.append('_token', "{{csrf_token()}}");
        form_data.append('crtdate', crtdate);
        form_data.append("file", document.getElementById("addDaily").files[0]);
        $.ajax({
            url: "{{route('admin.trainings.addDaily')}}",
            method: "POST",
            data: form_data,
            contentType: false,
            cache: false,
            processData: false,

            success: function(data) {
                var list = [];
                var listdate = '';

                $('.checkbox[colno="' + crtcol + '"]').prop('checked', false);
                if (data.dataString) {
                    list = data.dataString;
                }
                if (data.crtdate) {
                    listdate = data.crtdate;
                }
            //    console.log(list);
                list.forEach(function(a, b) {
                    $('.checkbox[name="attendeeid[' + btoa(a) + '][' + listdate + ']"]').prop('checked', true);
                  //  console.log('[name="attendeeid[' + btoa(a) + '][' + listdate + ']"]');
                });

            },
            error(xhr, status, error) {
                alert('File Could Not Upload! \n Reason:' + status);
            }
        });

    });


    function uploadCSV(date, training, col) {
        $('#sendModal').modal('show');
        $('.dateData').html('*Kindly upload comma seperated csv file containing only employee code temporarily for Attendance of Date:<br>' + date);
        $('.crtdate').val(date);
        $('.crtdate').attr('colm', col);
    }

    function getDayName(date = new Date(), locale = 'en-US') {
  return date.toLocaleDateString(locale, {weekday: 'short'});
}

    $(document).ready(function() {
	
	 $(".download-attandence").click(function(){
            var trnaingId = $('#training_id').val();
            if (trnaingId == '') {
                alert("Please Select Training");
            } else {

                var url = "{{ route('admin.trainings.download-attandence', ':trnaingId') }}";
                url = url.replace(':trnaingId', trnaingId);
                $.ajax({
                    url: url,
                    type: "GET",
                    xhrFields: {
                        responseType: 'blob' 
                    },
                    success: function(data) {
                        var blob = new Blob([data], { type: 'application/pdf' });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'Attendance Signature Report.pdf';
                        link.click();
                    }
                });
                
            }
            
            
            

        }); 
	

        $("#myInput").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#myTableBody tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
        $('input[type=file]').change(function() {
            var t = $(this).val();
            var labelText = 'File : ' + t.substr(12, t.length);
            // $(this).prev('label').text(labelText);
            $(this).next('span').text(labelText);
        })

        $('select[name="training_id"]').on('change', function() {

            var geturl = '{{$geturl}}';

            $('.divTable').show();
            var trainingID = $(this).val();
            $('.newdate').remove();
            var typeForHtml = '';
            var start_date = $('option:selected', this).attr('sdate');
            var end_date = $('option:selected', this).attr('edate');
            var startDate = new Date(start_date);
            var endDate = new Date(end_date);
            var currentdate = $('#currentdate').val();;
            var getDateArray = function(start, end) {
                var arr = new Array();
                var dt = new Date(start);
                while (dt <= end) {
                    arr.push(new Date(dt));
                    dt.setDate(dt.getDate() + 1);
                }
                return arr;
            }
            if(end_date > currentdate){
                $('#finalsubmit').hide();
            }else{
                $('#finalsubmit').show();
            }


            

            var dateArr = getDateArray(startDate, endDate);
            var q = dateArr.length;

            var p;
            if(geturl == 'attendancemarked'){
		$('.download-attandence').hide();
                for (p = 0; p < q; p++) {
                var d = dateArr[p].toISOString().replace('T', '').replace('Z', '').replace('00:00:00.000', '')
                var dArr = d.split("-"); // ex input "2010-01-18"
                var eDate = dArr[2] + "-" + dArr[1] + "-" + dArr[0]; //ex out: "18/01/10"
                var dayIndex = getDayName(new Date(d));
                //typeForHtml += '<option value="'+ dateArr[i].toLocaleString()+'">'+ dateArr[i].toLocaleString() +'</option>'; 
                var upload = "'" + eDate + "','" + trainingID + "','" + p + "'";
                typeForHtml += '<th class="newdate text-center">' + eDate + ' ('+ dayIndex +') <br><a class="btn btn-success" disabled>Upload CSV</a><br><input disabled type="checkbox"  class="checkbox selcol" col="' + p + '"/><br/>FN &nbsp&nbsp&nbsp AN' +
                    "<input disabled type='hidden' id='name2" + p + "' name='date[" + p + "]' value='" + eDate + "'></th>";

            };

            }else{
            
                for (p = 0; p < q; p++) {
                var d = dateArr[p].toISOString().replace('T', '').replace('Z', '').replace('00:00:00.000', '')
                var dArr = d.split("-"); // ex input "2010-01-18"
                var eDate = dArr[2] + "-" + dArr[1] + "-" + dArr[0]; //ex out: "18/01/10"
                var dayIndex = getDayName(new Date(d));
                //typeForHtml += '<option value="'+ dateArr[i].toLocaleString()+'">'+ dateArr[i].toLocaleString() +'</option>'; 
                var upload = "'" + eDate + "','" + trainingID + "','" + p + "'";
                typeForHtml += '<th class="newdate text-center">' + eDate + ' ('+ dayIndex +') <br><a class="btn btn-success" onClick="uploadCSV(' + upload + ')">Upload CSV</a><br><input type="checkbox"  class="checkbox selcol" col="' + p + '"/><br/>FN &nbsp&nbsp&nbsp AN' +
                    "<input type='hidden' id='name2" + p + "' name='date[" + p + "]' value='" + eDate + "'></th>";

            };

            }
            $('.thead').append(typeForHtml);

		if(trainingID == ''){
                $('.download-attandence').hide();
           }  

            if (trainingID) {
		$('.download-attandence').show();
                var table = $("#myTable");
                var url = "{{ route('admin.trainings.userattandence', ':trainingID') }}";
                 url = url.replace(':trainingID', trainingID);
                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                     
                        $("#myTable > tbody").html("");
                        var num = 0;
                        $.each(data, function(a, b) {
                            $('.uploadAttandence').show();
                            // if(a==0){
                            //     if(b.mode_of_training==1){
                            //         $('.uploadAttandence').hide();
                            //     }if(b.mode_of_training==0){
                            //         $('.uploadAttandence').show();
                            //     }if(b.mode_of_training==3){
                            //         $('.uploadAttandence').hide();
                            //     }
                            // }
                            if(geturl == 'attendancemarked'){
                               // $('.uploadAttandence').hide();
                            var textHtml = '<tr>' +
                                '<td>' + (num + 1) + "<input type='hidden' disabled id='name" + num + "' name='user_id[" + num + "]' value=" + b.user_id + ">" + '</td>' +
                                '<td>' + b.empcode + '</td>' +
                                '<td>' + b.name + '</td>'
                                 + '<td>' + b.state + '</td>' +
                                //'<td><div class="form-group"><label for="fileform' + num + '"></label><input  class="form-control-file cert' + num + '" id="fileform' + num + '"  name="files[' + b.user_id + ']" type="file" accept="application/pdf"></div></td>' +
                                "<td class='check text-center'><input disabled type='checkbox' class='checkbox selrow' rws='" + num + "'/></td>";

                            for (p = 0; p < q; p++) {
                                var d = dateArr[p].toISOString().replace('T', '').replace('Z', '').replace('00:00:00.000', '')
                                var dArr = d.split("-"); // ex input "2010-01-18"
                                var eDate = dArr[2] + "-" + dArr[1] + "-" + dArr[0];
                                deFormatDate = dArr[0] + "-" + dArr[1] + "-" + dArr[2];
                              // console.log(b.others[deFormatDate],b.presentpm[deFormatDate]);                               
                                if (b.others[deFormatDate] != "undefined" && b.presentpm[deFormatDate] != "undefined" ) {
                                    if (b.others[deFormatDate] == 1 && b.presentpm[deFormatDate] == 1) {
                                        textHtml +=
                                            '<td class="text-center">' + "<input disabled type='checkbox' name='attendeeid[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' checked/>" + "&nbsp&nbsp&nbsp <input disabled type='checkbox' name='attendeeidpm[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' checked/>" +
                                            '</td>';
                                    
                                    }else if((b.others[deFormatDate] == null || b.others[deFormatDate] == 0) && b.presentpm[deFormatDate] == 1){
                                        textHtml +=
                                            '<td class="text-center">' + "<input disabled type='checkbox' name='attendeeid[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' />" + "&nbsp&nbsp&nbsp <input disabled type='checkbox' name='attendeeidpm[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' checked/>" +
                                            '</td>';

                                    } else if(b.others[deFormatDate] == 1 && (b.presentpm[deFormatDate] == 0 || b.presentpm[deFormatDate] == null)){
                                       // console.log(b.others[deFormatDate],b.presentpm[deFormatDate]);
                                        textHtml +=
                                            '<td class="text-center">' + "<input disabled type='checkbox' name='attendeeid[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' checked/>" + "&nbsp&nbsp&nbsp <input disabled type='checkbox' name='attendeeidpm[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' />" +
                                            '</td>';

                                    }else {

                                        textHtml +=
                                            '<td class="text-center">' + "<input disabled type='checkbox' name='attendeeid[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' />" + "&nbsp&nbsp&nbsp <input disabled type='checkbox' name='attendeeidpm[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' />" +
                                            '</td>';
                                    }
                                } else {

                                    textHtml +=
                                        '<td class="text-center">' + "<input disabled type='checkbox' name='attendeeid[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' />" +  "&nbsp&nbsp&nbsp <input disabled type='checkbox' name='attendeeidpm[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' />" +
                                        '</td>';
                                }
                            };

                        }else{

                            var textHtml = '<tr>' +
                                '<td>' + (num + 1) + "<input type='hidden' id='name" + num + "' name='user_id[" + num + "]' value=" + b.user_id + ">" + '</td>' +
                                '<td>' + b.empcode + '</td>' +
                                '<td>' + b.name + '</td>'
                                 + '<td>' + b.state + '</td>' +
                                //'<td><div class="form-group"><label for="fileform' + num + '"></label><input  class="form-control-file cert' + num + '" id="fileform' + num + '"  name="files[' + b.user_id + ']" type="file" accept="application/pdf"></div></td>' +
                                "<td class='check text-center'><input type='checkbox' class='checkbox selrow' rws='" + num + "'/></td>";

                            for (p = 0; p < q; p++) {
                                var d = dateArr[p].toISOString().replace('T', '').replace('Z', '').replace('00:00:00.000', '')
                                var dArr = d.split("-"); // ex input "2010-01-18"
                                var eDate = dArr[2] + "-" + dArr[1] + "-" + dArr[0];
                                deFormatDate = dArr[0] + "-" + dArr[1] + "-" + dArr[2];
                              // console.log(b.others[deFormatDate],b.presentpm[deFormatDate]);                               
                                if (b.others[deFormatDate] != "undefined" && b.presentpm[deFormatDate] != "undefined" ) {
                                    if (b.others[deFormatDate] == 1 && b.presentpm[deFormatDate] == 1) {
                                        textHtml +=
                                            '<td class="text-center">' + "<input type='checkbox' name='attendeeid[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' checked/>" + "&nbsp&nbsp&nbsp <input type='checkbox' name='attendeeidpm[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' checked/>" +
                                            '</td>';
                                    
                                    }else if((b.others[deFormatDate] == null || b.others[deFormatDate] == 0) && b.presentpm[deFormatDate] == 1){
                                        textHtml +=
                                            '<td class="text-center">' + "<input type='checkbox' name='attendeeid[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' />" + "&nbsp&nbsp&nbsp <input type='checkbox' name='attendeeidpm[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' checked/>" +
                                            '</td>';

                                    } else if(b.others[deFormatDate] == 1 && (b.presentpm[deFormatDate] == 0 || b.presentpm[deFormatDate] == null)){
                                       // console.log(b.others[deFormatDate],b.presentpm[deFormatDate]);
                                        textHtml +=
                                            '<td class="text-center">' + "<input type='checkbox' name='attendeeid[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' checked/>" + "&nbsp&nbsp&nbsp <input type='checkbox' name='attendeeidpm[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' />" +
                                            '</td>';

                                    }else {

                                        textHtml +=
                                            '<td class="text-center">' + "<input type='checkbox' name='attendeeid[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' />" + "&nbsp&nbsp&nbsp <input type='checkbox' name='attendeeidpm[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' />" +
                                            '</td>';
                                    }
                                } else {

                                    textHtml +=
                                        '<td class="text-center">' + "<input type='checkbox' name='attendeeid[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' />" +  "&nbsp&nbsp&nbsp <input type='checkbox' name='attendeeidpm[" + b.user_id + "][" + eDate + "]' title='" + b.name + "\n" + eDate + "' class='checkbox coln_" + p + " rown_" + num + "' rowno='" + num + "' colno='" + p + "' value='1' />" +
                                        '</td>';
                                }
                            };

                        }

                            textHtml += '</tr>';

                            $(table).append(textHtml)

                            num = num + 1;
                            $('#subbtn').show();

                            

                            $('.checkbox').change(function() {
                                var coln = $(this).attr('colno');
                                var rown = $(this).attr('rowno');
                                var isRowChecked=true;
                                var isColChecked=true;
                                
                                if(coln){
                                    $('.checkbox[colno="'+coln+'"]').each(function() {
                                        if (!this.checked) {
                                            isColChecked = false;
                                        }
                                    });
                                    
                                    // Change the status of Check All checkbox
                                    if (isColChecked) {
                                        $('.selcol[col="'+coln+'"]').prop('checked', true);
                                    } else {
                                        $('.selcol[col="'+coln+'"]').prop('checked', false);
                                    }
                                }
                                if(rown){
                                    $('.checkbox[rowno="'+rown+'"]').each(function() {
                                        if (!this.checked) {
                                            isRowChecked = false;
                                        }
                                    });
                                    
                                    // Change the status of Check All checkbox
                                    if (isRowChecked) {
                                        $('.selrow[rws="'+rown+'"]').prop('checked', true);
                                    } else {
                                        $('.selrow[rws="'+rown+'"]').prop('checked', false);
                                    }
                                }
                                
                                if ($(this).hasClass('selcol')) {
                                    var col = $(this).attr('col');
                                    if (this.checked) {
                                        $('.coln_' + col).prop('checked', true);
                                    }
                                    if (!this.checked) {
                                        $('.coln_' + col).prop('checked', false);
                                    }
                                }

                                if ($(this).hasClass('selrow')) {
                                    var rws = $(this).attr('rws');
                                    if (this.checked) {
                                        $('.rown_' + rws).prop('checked', true);
                                    }
                                    if (!this.checked) {
                                        $('.rown_' + rws).prop('checked', false);
                                    }
                                }


                            });

                        });
                        for(var i=0;i<p;i++){
                        //        console.log(i+'--'+j+'\n');
                        var coln = i;
                                var isRowChecked=true;
                                var isColChecked=true;
                                
                                if(coln){
                                    $('.checkbox[colno="'+coln+'"]').each(function() {
                                        if (!this.checked) {
                                            isColChecked = false;
                                        }
                                    });
                                    
                                    // Change the status of Check All checkbox
                                    if (isColChecked) {
                                        $('.selcol[col="'+coln+'"]').prop('checked', true);
                                    } else {
                                        $('.selcol[col="'+coln+'"]').prop('checked', false);
                                    }
                                }
                                
                        }
                            for(var j=0;j<num;j++){
                                var rown = j;
                                var isRowChecked=true;
                                var isColChecked=true;
                                
                                if(rown){
                                    $('.checkbox[rowno="'+rown+'"]').each(function() {
                                        if (!this.checked) {
                                            isRowChecked = false;
                                        }
                                    });
                                    
                                    // Change the status of Check All checkbox
                                    if (isRowChecked) {
                                        $('.selrow[rws="'+rown+'"]').prop('checked', true);
                                    } else {
                                        $('.selrow[rws="'+rown+'"]').prop('checked', false);
                                    }
                                }
                        }
                                
                        if (q == 1) {
                            $('.check').hide();
                        } else {
                            $('.check').show();

                        }

                        $("#ckbCheckAll").click(function () {

                    $("input[type=checkbox]"). prop('checked', $(this). prop('checked')); 

                    });

                    }
                });
            } else {
                $('#myTable tbody').empty('');
                $('#subbtn').hide();
            }


            url="{{route('admin.trainings.attendance.getDocumentDetails',':training')}}";
            url = url.replace(':training', trainingID);
            $.ajax({
                url:url,
                method: 'get',
                dataType: 'json',
                processData: false,
                contentType: false,
               
                success: function(response) {
                    if (response) {
                        if (response.file == 1) {
                            $("#finalsubmit").removeAttr('disabled', true);
                        } else{
                            $("#finalsubmit").attr('disabled', true);
                        }

                        let attendanceUploadFile=response.file;
                        let attendanceUploadFileName=response.file_name;
                        var fileHtml='';

                        
                        if(attendanceUploadFile != ''){
                            var filePath="{{ route('admin.trainings.attendance.document', ':document') }}";
                    filePath= filePath.replace(':document',attendanceUploadFile);
                     fileHtml= '<a href="'+filePath+'" class="btn btn-warning" target="_blank">View</a><input type="hidden" name="old_file" value="'+attendanceUploadFileName+'">';
                        }
                        
                    
                        $('#attendaceUploadView').html(fileHtml);

                      
                    }
                 
                },


                error: function(xhr) {
                    $('#cResponseMsg').removeClass("alert-success");
                    $('#cResponseMsg').addClass("alert-danger");
                    const responses = xhr.responseJSON.errors;
                    $.each(responses, function(i, v) {

                        $('#cResponseMsg').empty().append(v);

                    });
                   


                }
            });

        });

        //$('select[name="training_id"]').change();
    });

    function tableToCSV() {

        // Variable to store the final csv data
        var csv_data = [];

        // Get each row data
        var rows = document.getElementsByTagName('tr');
        for (var i = 0; i < rows.length; i++) {

            // Get each column data
            var cols = rows[i].querySelectorAll('td,th');

            // Stores each csv row data
            var csvrow = [];
            for (var j = 1; j < cols.length; j++) {

                // Get the text data of each cell
                // of a row and push it to csvrow
                if(cols[j].innerHTML.indexOf('checked')>-1){
                    csvrow.push("Present");

                }else{
                    csvrow.push(cols[j].innerText.replace(/(\r\n|\n|\r)/gm, ""));

                }
            }

            // Combine each column value with comma
            csv_data.push(csvrow.join(","));
        }

        // Combine each row data with new line character
        csv_data = csv_data.join('\n');

        // Call this function to download csv file 
        downloadCSVFile(csv_data);

    }

    function downloadCSVFile(csv_data) {

        // Create CSV file object and feed
        // our csv_data into it
        CSVFile = new Blob([csv_data], {
            type: "text/csv"
        });

        // Create to temporary link to initiate
        // download process
        var temp_link = document.createElement('a');

        // Download csv file
        temp_link.download = "attendance.csv";
        var url = window.URL.createObjectURL(CSVFile);
        temp_link.href = url;

        // This link should not be displayed
        temp_link.style.display = "none";
        document.body.appendChild(temp_link);

        // Automatically click the link to
        // trigger download
        temp_link.click();
        document.body.removeChild(temp_link);
    }

    function PrintTable() {
        var divToPrint = document.getElementById("myTable");
        newWin = window.open("");
        newWin.document.write("<h2>Attendance List<h2>");
        newWin.document.write(divToPrint.outerHTML);
        newWin.print();
        newWin.close();
    }

    var APP_URL = {!! json_encode(url('/')) !!};
    $('#UserDetails').on('click',function(event){
        event.preventDefault();

        $("#overlay").fadeIn(300);
        var crtid=$("#training_id").select2().find(":selected").data("crtid");
    
                $.ajax({
                    url: APP_URL+ '/user/participants-detail/' + crtid,
            method: 'get',
            complete: function(xhr) {
                    },
                    success: function(response) {

                        var blob = new Blob([response]);
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'Participants_List.csv';
                    link.click();
                    $("#overlay").fadeOut(300);
                    },
                    error: function(error) {
                        $("#overlay").fadeOut(300);
                        
                    }
            });
    });
</script>
<script type="text/javascript">
    $(function() {

        $('#subbtn').hide();

    });


$(document).ready(function() {
    $('#attendance').submit(function(event) {
        
        if (!$('input[type="checkbox"]:checked').length) {
            alert('Please check at least one checkbox.');    
        event.preventDefault();
        $("button[type='submit']").removeAttr('disabled');
        }

    });
});

$(document).ready(function(){
        $("#upload").on('click',function(){
            // let crtid=$('#training_id').attr('data-crtid');
            let crtid=$('option:selected','#training_id').attr('data-crtid');;
            var files = $('#attendance_file')[0].files;  
            if(!(files[0])){
                alert("Please find select first");
                $('#attendance_file')[0].focus();
                return false;
            }     
            var data = new FormData();
            data.append('attendance_file', files[0]);
            data.append('_token', '{{ csrf_token() }}');
            data.append('training_id', crtid);
            $.ajax({
                url:"{{route('admin.trainings.attendance.upload')}}",
                data: data,
                method: 'post',
                dataType: 'json',
                processData: false,
                contentType: false,
                beforeSend: function() {
                    var percentage = '0';
                },
                success: function(response) {
                    if (response.success == 1) {
                        $('#cResponseMsg').removeClass("alert-danger");
                        $('#cResponseMsg').addClass("alert-success");
                        $('#cResponseMsg').html(response.message);
                        
                        setTimeout(function() {
                            $('#cResponseMsg').fadeOut('slow');
                            }, 1000);
                    }

                    $('#responseMsg').show();
                    $('#attendance_file').val('');
                    location.reload();
                },


                error: function(xhr) {
                    $('#cResponseMsg').removeClass("alert-success");
                    $('#cResponseMsg').addClass("alert-danger");
                    const responses = xhr.responseJSON.errors;
                    $.each(responses, function(i, v) {

                        $('#cResponseMsg').empty().append(v);

                    });
                    setTimeout(function() {
                            $('#cResponseMsg').fadeOut('slow');
                            }, 3000);


                }
            });
           

        });
});
</script>
@endpush