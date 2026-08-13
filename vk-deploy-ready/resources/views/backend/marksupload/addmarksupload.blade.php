<?php
    $geturl = request()->path();
?>
@extends('backend.layouts.app')

@section('title', __('labels.backend.marksupload.title').' | '.app_name())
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
.modal-dialog {
    max-width: 58%;
}

/* Modal */
#modalTable {
    width: 100%; 
    max-height: 700px; 
    overflow-y: auto; 
    display: block;
}

/* Delete  */
.subtitle-textClass{
    font-weight: 500;
    color: red;
    font-size: 15px;
}

.modal-content{
    width: 58%;
    margin-left: 17%;
}


</style>

@endpush
@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.marksupload.create')</h3>
        @if (Session::has('message'))
        <div class="alert alert-success">{{ Session::get('message') }}</div>
        @endif
        <div class="float-right d-none">
            @foreach($year as $y)
            <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$y->year}}</p>
            @endforeach
        </div>
    </div>
    <div class="card-body">
    <div class="alert alert-success" style="margin-top: 1%;" id="successsSwitch">
    </div>
    <ul class="performance_ul">
         
            <li class="performance_li" > 
                <a href="{{ route('admin.trainings.marks-upload')  }}" class="performance_a {{($geturl == 'user/marks-upload')?'active':'';}}">Pending</a> </li>
            <li class="performance_li" tab="draft">
                <!-- <a href="{{route('admin.trainings.marksuploaddraft')}}" class="performance_a {{($geturl == 'user/marksuploaddraft')?'active':'';}}">Draft</a></li> -->
            <li class="performance_li" tab="completed">
        <a href="{{route('admin.trainings.marksuploadcompleted')}}" class="performance_a {{($geturl == 'user/marksuploadcompleted')?'active':'';}}">Completed</a></li>
        </ul>

        <!-- Message Show  -->
        <div class="alert alert-info alert-dismissible msg-info" style="margin-top: 1%;">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong class="msg-info-show"></strong>
        </div>

        
        <div class="row">
            <div class="col-12">

                <div class="form-group row" style="margin-top: 1%;">
                    <div class="col-12 col-lg-5 form-group">
                        <!-- {!! Form::label('z',trans('labels.backend.marksupload.fields.training_id'), ['class' => 'control-label']) !!} -->
                        <select class="form-control select2" name="training_id" id="training_id">
                            <option value="">Select Training </option>
                            @foreach($attendance as $attendancedata)
                            <option value="{{$attendancedata->id}}" sdate="{{date('Y-m-d',strtotime($attendancedata->start_date))}}" edate="{{date('Y-m-d',strtotime($attendancedata->end_date))}}">{{$attendancedata->title}} ({{date('d-m-Y',strtotime($attendancedata->start_date))}} to {{date('d-m-Y',strtotime($attendancedata->end_date))}})</option>
                            @endforeach
                        </select>

                        <input type="hidden" name="department_id" id="department_id" value="{{$departmentid}}">
                    </div>

                    <div class="col-12 col-lg-4 form-group Marksshow">
                        <!-- <label for="z" class="custom-file-label require ">Upload Marks CSV</label>
                        <input class="custom-file-input " id="uploadMarks" name="uploadMarks" type="file" accept=".csv"> -->
                        <!-- <label for="z" class="form-control">Upload Marks CSV</label> -->
                        <input class="form-control" id="uploadMarks" name="uploadMarks" type="file" accept=".csv">
                        <input class="crtdate" name="crtdate" type="hidden" value="" colm="">
                    </div>
                    <div class="col-12 col-lg-1 form-group Marksshow">
                        <div class="form-validation-control">
                            <button type="button" class="btn btn-success uploadMarks" data-dismiss="modal"> Marks Upload</button>
                        </div>
                    </div>
                    <div class="col-12 col-lg-2 form-group Marksshow">
                        <div class="form-validation-control">
                            <a href="{{asset('assets/images/csv/Marks_Upload.csv') }}"  target="_blank" class="download btn btn-info">Sample CSV File</a>
                        </div>
                    </div>
                    
                    <div class="col-12 divTable" style="display:none">
                        <hr>
                        <div class="table-responsive">
                            <table id="myTable" class="table table-bordered table-striped ">
                                <thead>
                                    <tr class="thead">
                                        <th>@lang('labels.general.sr_no')</th>
                                        <th>Emp.Code</th>
                                        <th>Name</th>
                                        <th>Total Marks</th>
                                        <th>Marks Obtained</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody id="myTableBody">
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
                <div class="form-group row justify-content-center Marksshow" id="btn-comp">
                    <div class="col-12">
                        <button type="button" class="btn btn-success pull-right" onclick="openFinalSubmitModal()">Final Submit</button>
                        <!-- <button type="button" class="btn btn-danger save_draft pull-right mr-1" data-dismiss="modal">Draft</button> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Start Final Submit Modal -->
<div class="modal fade" id="saveFinal" tabindex="-1" role="dialog" aria-labelledby="saveFinalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="saveFinalLabel">View List</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" >
      <div class="row">
      <div class="col-md-3"><b><label>Employee Details :</label></b></div>
      </div>
      <div class="table-responsive">

            <table id="modalTable" class="table table-bordered table-striped ">
                <thead>
                    <tr class="thead">
                        <th>@lang('labels.general.sr_no')</th>
                        <th>Emp.Code</th>
                        <th>Name</th>
                        <th>Total Marks</th>
                        <th>Marks Obtained</th>
                    </tr>
                </thead>

                <tbody id="modalTableBody">
                </tbody>

            </table>



        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary save_final">Submit</button>
      </div>
    </div>
  </div>
</div>
<!-- End Final Submit Modal -->
<!-- <script src="{{ asset('assets/js/jquery-ui.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-1.12.4.js') }}"></script> -->

<script type="text/javascript">



    var geturl = '{{$geturl}}';
    $('.Marksshow').hide();
    $('.msg-info').hide();

    $(document).ready(function() {
        $('#myTable tbody tr').length;
        $('select[name="training_id"]').on('change', function() {  
            $('#uploadMarks').val('');
            $('.divTable').show();
            if (geturl != 'user/marksuploadcompleted') {
                $('.Marksshow').show();
            }
            var trainingID = $(this).val();
            if(trainingID == ''){
                $('.Marksshow').hide();
            }
            $('.newdate').remove();
            var typeForHtml = '';
            $('.thead').append(typeForHtml);
            showDataTable(trainingID);  
        });

        var upStatus = '';
        if (geturl == 'user/marks-upload') {
                viewStatus = 0;
                upStatus = 1;
            }
        if (geturl == 'user/marksuploaddraft') {
            viewStatus = 1;
            upStatus = 2;
            $('.save_draft').hide();
        }
        if (geturl == 'user/marksuploadcompleted') {
            viewStatus = 2;
            $('.save_draft').hide();
            $('.save_final').hide();
        }

              

    });

   

    
   




    function updateStatusData(viewStatus, training_id, upStatus) {
        var form_data = new FormData();
        var url = "{{route('admin.trainings.updateStatus')}}"; 
        form_data.append('_token', "{{csrf_token()}}");
        form_data.append('training_id', training_id);
        form_data.append('viewStatus', viewStatus);
        form_data.append('upStatus', upStatus);
        $.ajax({
            url: url,
            method: "POST",
            data: form_data,
            contentType: false,
            cache: false,
            processData: false,

            success: function(res) {
                $('.msg-info').show();
                $('.msg-info-show').text(res.msg);
                if(res.type == 'success'){
                    showDataTable(training_id);
                    $('#btn-comp').show();
                }
                $('#uploadMarks').val('');
                $('#saveFinal').modal('hide');
            },
        });
    }


    $('.save_draft').click(function() {
        var training_id = $('#training_id').val();
        updateStatusData(1, training_id, 1);
    });

    $('.save_final').click(function() {
        var training_id = $('#training_id').val();
        updateStatusData(2, training_id, 2);
    });


    $('.uploadMarks').click(function() {
        var fileData = $('#uploadMarks').val();
        var training_id = $('#training_id').val();
        if(training_id == ''){
            $('.msg-info').show();
            $('.msg-info-show').text('Please select training.');
        }
        if(fileData == ''){
            $('.msg-info').show();
            $('.msg-info-show').text('Please choose file.');
        }
        var name = document.getElementById("uploadMarks").files[0].name;
        var form_data = new FormData();
        var ext = name.split('.').pop().toLowerCase();
        var crtdate = $('.crtdate').val();
        var crtcol = $('.crtdate').attr('colm');
        if (jQuery.inArray(ext, ['csv']) == -1) {
            alert("Invalid File Format\n Upload csv only");
        }

        form_data.append('_token', "{{csrf_token()}}");
        form_data.append('training_id', training_id);
        form_data.append('crtdate', crtdate);
        form_data.append("file", document.getElementById("uploadMarks").files[0]);
        $.ajax({
            url: "{{route('admin.trainings.uploadMarks')}}",
            method: "POST",
            data: form_data,
            contentType: false,
            cache: false,
            processData: false,

            success: function(res) {
                $('.msg-info').show();
                $('.msg-info-show').text(res.msg);
                if(res.type == 'success'){
                    showDataTable(training_id);
                    $('#btn-comp').show();
                }
                $('#uploadMarks').val('');
            },
        });

    });

   

    var dataTable; // Declare dataTable outside the function

    function showDataTable(trainingID) {
        var route = '{{ route('admin.trainings.getAllData') }}';
        
        // Destroy existing DataTable if it exists
        if (dataTable) {
            dataTable.destroy();
        }
    

        columnsData = [
                { data: "DT_RowIndex", name: 'DT_RowIndex' },
                { data: "emp_code", name: 'emp_code' },
                { data: "full_name", name: 'full_name' },
                { data: "total_marks", name: 'total_marks' },
                { data: "marks_obtained", name: 'marks_obtained' },
                { data: "actions", name: 'actions', visible:true}
            ];
        if (geturl == 'user/marksuploadcompleted') {
            columnsData = [
                { data: "DT_RowIndex", name: 'DT_RowIndex' },
                { data: "emp_code", name: 'emp_code' },
                { data: "full_name", name: 'full_name' },
                { data: "total_marks", name: 'total_marks' },
                { data: "marks_obtained", name: 'marks_obtained' },
                { data: "actions", name: 'actions', visible:false}
            ];
        }
        // Initialize DataTable
        dataTable = $('#myTable').DataTable({
            processing: true,
            serverSide: false,
            iDisplayLength: 50,  
            lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
            retrieve: true,
            dom: 'lfBrtip<"actions">',
            buttons: [
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4]
                    }
                },
                {
                    extend: 'pdf',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4]
                    }
                },
                'colvis'
            ],
            ajax: {
                url: route,
                data: { 'training_id': trainingID, 'viewStatus': viewStatus },
            },
            columns: columnsData,
            @if(request('show_deleted') != 1)
            columnDefs: [
                { "width": "5%", "targets": 0 },
                { "className": "text-center", "targets": [0] }
            ],
            @endif
            createdRow: function (row, data, dataIndex) {
                $(row).attr('data-entry-id', data.id);
            }
        });
    }

    $("#successsSwitch").hide();
    $(document).on('click','.deleteusersuploads',function() {
       
         var emp = $(this).attr('emp');
            var empname = $(this).attr('empname');
            var deleteid = $(this).attr('deleteid');           
            var r = confirm('Delete Emp Code: ' + emp + ' and Name: ' + empname );
            if (r == true) {                 
                    var empdata = {
                        'deleteid': deleteid,
                        '_token': '{{ csrf_token() }}',
                        '_method': 'PUT',
                    };
                }

                $.ajax({
                    url: '{{route("admin.trainings.marks-upload.destroy")}}',
                    type: "post",
                    data: empdata,
                    dataType: "json",
                    success: function(data) {
                        if (data.error) {
                            alert(data.txt);

                        } else {
                            $("#successsSwitch").html(data.txt);
                            $("#successsSwitch").show();
                            setTimeout(
                                function() {
                                    window.location = ""
                                },
                                3000);
                        }

                    },
                    error: function(e) {
                        alert('This Emp Code Not Delete Successfully!');
                    }
                });

    });

    
    function openFinalSubmitModal() {
    var table = $('#myTable').DataTable();
    $('#saveFinal').modal('show');
    var tableData = table.rows().data();
    var html = '';
    tableData.each(function(row){
    console.log(row);
        html += '<tr>';
        html += '<td>' + row.DT_RowIndex + '</td>';
        html += '<td>' + row.emp_code + '</td>';
        html += '<td>' + row.full_name + '</td>';
        html += '<td>' + row.total_marks + '</td>';
        html += '<td>' + row.marks_obtained + '</td>';
        html += '</tr>';
    });

    console.log(html);
    $('#modalTableBody').html(html);
}

</script>
@endsection