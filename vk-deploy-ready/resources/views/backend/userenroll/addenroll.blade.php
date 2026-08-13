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

</style>

@endpush
@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Manual Enrollment of eLearning Courses</h3>
        @if (Session::has('message'))
        <div class="alert alert-success">{{ Session::get('message') }}</div>
        @endif
        <div class="float-right">
           
        </div>
    </div>
    
   
       
         <div class="alert alert-info alert-dismissible msg-info" style="margin-top: 1%;">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong class="msg-info-show"></strong>
        </div> 

        
        <div class="row">
            <div class="col-12">

                <div class="form-group row" style="margin-top: 1%;">                    

                   
                    <div class="col-12 col-lg-4 form-group " style="margin-left: 2%;">
                       
                        <input class="form-control" id="uploadMarks" name="uploadMarks" type="file" accept=".csv">
                        <input class="crtdate" name="crtdate" type="hidden" value="" colm="">
                    </div>
                    <div class="col-12 col-lg-1 form-group ">
                        <div class="form-validation-control">
                            <button type="button" class="btn btn-success uploadMarks" data-dismiss="modal"> Upload</button>
                        </div>
                    </div>
                    <div class="col-12 col-lg-2 form-group ">
                        <div class="form-validation-control">
                            <a href="{{asset('assets/images/csv/User_Enroll_Upload.csv') }}"  target="_blank" class="download btn btn-info">Sample CSV File</a>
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
                                        <th>Courses</th>
                                        
                                    </tr>
                                </thead>

                                <tbody id="myTableBody">
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
                <div class="form-group row justify-content-center Marksshow d-none" id="btn-comp">
                    <div class="col-12 col-lg-11">
                        <button type="button" class="btn btn-success pull-right" onclick="openFinalSubmitModal()">Final Enroll</button>
                        <!-- <button type="button" class="btn btn-danger save_draft pull-right mr-1" data-dismiss="modal">Draft</button> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<script type="text/javascript">


$('.msg-info').hide();
    var geturl = '{{$geturl}}';
   
    var dataTable;
    $('.uploadMarks').click(function() {
            var fileData = $('#uploadMarks').val();
            if (fileData === '') {
                $('.msg-info').show();
                $('.msg-info-show').text('Please choose a file.');
                return; // Stop further execution if no file is chosen
            }

            var name = document.getElementById("uploadMarks").files[0].name;
            var ext = name.split('.').pop().toLowerCase();
            var form_data = new FormData();
            var crtdate = $('.crtdate').val();
            var crtcol = $('.crtdate').attr('colm');

            if (jQuery.inArray(ext, ['csv']) === -1) {
                alert("Invalid File Format\nUpload CSV only");
                return; // Stop further execution if the file format is invalid
            }

            form_data.append('_token', "{{ csrf_token() }}");
            form_data.append("file", document.getElementById("uploadMarks").files[0]);

            $.ajax({
                url: "{{ route('admin.course.uploadenroll') }}",
                method: "POST",
                data: form_data,
                contentType: false,
                cache: false,
                processData: false,
                success: function(responseData) {
                    $('#uploadMarks').val('');
                    $('.divTable').show();
                    if (responseData.type =='success') {
                        $('.msg-info').show();
                        $('.msg-info-show').text(responseData.msg);
                        return;
                    }
                    

                    // Destroy existing DataTable if it exists
                    if (dataTable) {
                        dataTable.destroy();
                    }

                    // Initialize DataTable
                    dataTable = $('#myTable').DataTable({
                        processing: true,
                        serverSide: false,
                        iDisplayLength: 10,
                        retrieve: true,
                        dom: 'lfBrtip<"actions">',
                        buttons: [
                            {
                                extend: 'csv',
                                exportOptions: {
                                    columns: [0, 1, 2, 3]
                                }
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                    columns: [0, 1, 2, 3]
                                }
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                    columns: [0, 1, 2, 3]
                                }
                            },
                            'colvis'
                        ],
                        data: responseData.data, // Use the received data to populate the DataTable
                        columns: [
                            { data: "DT_RowIndex", name: 'DT_RowIndex' },
                            { data: "emp_code", name: 'emp_code' },
                            { data: "full_name", name: 'full_name' },
                            { data: "course_id", name: 'course_id' }
                           
                        ],
                        
                        createdRow: function(row, rowData, dataIndex) {
                            $(row).attr('data-entry-id', rowData.id);
                        }
                    });

                    setTimeout(
                                function() {
                                    window.location = ""
                                },
                                20000);
                        
                },
                error: function(xhr, textStatus, errorThrown) {
                    console.error("Error uploading file:", errorThrown);
                }
            });
        });


</script>
@endsection