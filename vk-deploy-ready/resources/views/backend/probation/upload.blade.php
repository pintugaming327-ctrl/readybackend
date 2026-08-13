<?php
    $geturl = request()->path();
?>
@extends('backend.layouts.app')

@section('title', __('labels.backend.marksupload.title').' | '.app_name())
@push('after-styles')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">

<style>


</style>

@endpush
@section('content')
   <div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Upload Probation Test Score</h3>
    </div>

    <div class="card-body">
        <div class="row align-items-center">
            <!-- File Upload -->
            <div class="col-12 col-md-5">
                <input class="form-control" id="uploadScore" name="uploadScore" type="file" accept=".csv">
            </div>

            <!-- Upload Button -->
            <div class="col-12 col-md-1 text-md-center mt-md-0">
                <button type="button" class="btn btn-success uploadScore w-100">Upload</button>
            </div>

            <!-- Sample CSV -->
            <div class="col-12 col-md-2 mt-md-0">
                <a href="{{asset('assets/images/csv/test-score.csv')}}"target="_blank" class="btn btn-info w-100">Sample CSV File</a>
            </div>


        </div>

        <!-- Table -->
        <div class="row mt-3 divTable" style="">
            <div class="col-12">
                <hr>
                <div class="table-responsive">
                    <table id="myTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Emp.Code</th>
                                <th>Name</th>
                                <th>Total Marks</th>
                                <th>Marks Obtained</th>
                                <th>Test Date</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">

    $('.uploadScore').click(function() {
        var fileData = $('#uploadScore').val();
       
        if(fileData == ''){
            $('.msg-info').show();
            $('.msg-info-show').text('Please choose file.');
        }
        var name = document.getElementById("uploadScore").files[0].name;
        var form_data = new FormData();
        var ext = name.split('.').pop().toLowerCase();
       
        if (jQuery.inArray(ext, ['csv']) == -1) {
            alert("Invalid File Format\n Upload csv only");
        }

        form_data.append('_token', "{{csrf_token()}}");
        form_data.append("file", document.getElementById("uploadScore").files[0]);
        $.ajax({
            url: "{{route('admin.probation.upload-score')}}",
            method: "POST",
            data: form_data,
            contentType: false,
            cache: false,
            processData: false,

            success: function(res) {
                $('.msg-info').show();
                $('.msg-info-show').text(res.msg);
                if(res.type == 'success'){
                    showDataTable();
                    $('#btn-comp').show();
                }
                $('#uploadScore').val('');
            },
        });

    });

   

    var dataTable; // Declare dataTable outside the function

   function showDataTable() {

    var route = '{{ route('admin.probation.getAllscore') }}';

    if ($.fn.DataTable.isDataTable('#myTable')) {
        $('#myTable').DataTable().destroy();
    }

    dataTable = $('#myTable').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: route,
            type: 'GET',
            dataSrc: 'data'
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex' },
            { data: 'emp_code', name: 'emp_code' },
            { data: 'name', name: 'name' },
            { data: 'total_marks', name: 'total_marks' },
            { data: 'marks_obtained', name: 'marks_obtained' },
            { data: 'test_date', name: 'test_date' }
        ],
        iDisplayLength: 50,
        lengthMenu: [[50,100,500,-1], [50,100,500,"All"]],
        dom: 'lfBrtip',
        buttons: [
            {
                extend: 'csv',
                exportOptions: { columns: [0,1,2,3,4,5] }
            },
            {
                extend: 'pdf',
                exportOptions: { columns: [0,1,2,3,4,5] }
            },
            'colvis'
        ]
    });
}

$(document).ready(function () {
    showDataTable();
});



</script>
@endsection
