<?php
$geturl = request()->path();
?>
@extends('backend.layouts.app')

@section('title', __('labels.backend.training-report.title').' | '.app_name())
@push('after-styles')
<style>
    .color-red {
        color: red;
    }

 div#loader-img{
        margin-left: -6%;
    }
    
    .nav-tabs .nav-link.active,.nav-tabs .nav-link.active:focus {
    color: #fff;
    background: #da2d29;
    }
    
</style>

<link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">

@endpush
@section('content')

<div class="card">
    <div class="card-header">

        <h3 class="page-title d-inline">@lang('labels.backend.training-report.title')</h3>
    </div>
    <div class="card-body">
        <!-- Message Show  -->
        <div class="alert alert-info alert-dismissible msg-info" >
            <button type="button" class="close close-btn">&times;</button>
            <strong class="msg-info-show color-red"></strong>
        </div>
		 <div id="loader-img">
                        <img src="{{asset('assets/images/loader.gif') }}" alt="Loading...">
                    </div>
                           </div>
        <div class="row">
            <div class="col-12">
		
                <div class="form-group row">


                    <!-- Tabs navigation -->
                    <ul class="nav nav-tabs ml-5" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="individual-tab" data-bs-toggle="tab" data-bs-target="#individual" type="button" role="tab" aria-controls="individual" aria-selected="true">Individual</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="group-tab" data-bs-toggle="tab" data-bs-target="#group" type="button" role="tab" aria-controls="group" aria-selected="false">Group</button>
                        </li>

                    </ul>
                </div>
                    <!-- Tabs content -->
                    <div class="col-12">

                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="individual" role="tabpanel" aria-labelledby="individual-tab">
                        <div class="row">
                            <div class="col-4 col-lg-4 form-group Marksshow">
                                <label for="empcode"></label>
                                
                                <select class="select2" name="empcode" id="empcode">
                                <option value="">Please Select</option>
                                    @foreach($users as $user)
                                    <option value="{{$user->emp_code}}">{{$user->first_name}} {{$user->last_name}} | {{$user->emp_code}} | {{$user->email}}</option>
                                    @endforeach
                                </select>
                          <!-- <input type="text" class="form-control" id="empcode" name="emp_code"> -->
                            </div>
                        </div>
                        <div class="row">

                        <div class="col-12 divTable" style="display:none">
                                <hr>
                                <div class="table-responsive">
                                    <table id="individualTable" class="table table-bordered table-striped ">
                                        <thead>
                                            <tr class="thead">
                                                <th>@lang('labels.general.sr_no')</th>
                                                <th>Emp Code</th>
                                                <th>Employee Name</th>
                                                <th>Designation</th>
                                                <th>Superannuation Date</th>
                                                <th>Email</th>
                                                <th>Mobile</th>
                                                <th>Place Of Posting</th>
                                                <th>State</th>
                                                <th>Training Attended in Last Six Month</th>
                                                <th>Previous Training Attended/Nomination Approved</th>
                                                <th>Status of Nomination in Upcoming/Ongoing Trainings</th>
                                            </tr>
                                        </thead>
                                        <tbody id="individualTableBody">
                                        </tbody>
                                    </table>
                                </div>
                            </div>


                        </div>
                        </div>
                        <div class="tab-pane fade" id="group" role="tabpanel" aria-labelledby="group-tab">
                           <div class="row">
                            <div class="col-4 col-lg-4 form-group Marksshow">
                                <input class="form-control" id="uploadData" name="uploadData" type="file" accept=".csv">
                            </div>
                            <div class="col-1 col-lg-1 form-group Marksshow">
                                <div class="form-validation-control">
                                    <button type="button" class="btn btn-success uploadData" id="uploadBtn" data-dismiss="modal">Upload</button>
                                </div>
                            </div>
                            <div class="col-2 col-lg-2 form-group Marksshow">
                                <div class="form-validation-control">
                                    <a href="{{asset('assets/images/csv/Check_Trainings.csv') }}" target="_blank" class="download btn btn-info">Sample CSV File</a>
                                </div>
                            </div>
    
                           <div class="row">
                            <div class="col-12 divTable" style="display:none">
                                <hr>
                                <div class="table-responsive">
                                    <table id="myTable" class="table table-bordered table-striped ">
                                        <thead>
                                            <tr class="thead">
                                                <th>@lang('labels.general.sr_no')</th>
                                                <th>Emp Code</th>
                                                <th>Employee Name</th>
                                                <th>Designation</th>
                                                <th>Superannuation Date</th>
                                                <th>Email</th>
                                                <th>Mobile</th>
                                                <th>Place Of Posting</th>
                                                <th>State</th>
                                                <th>Training Attended in Last Six Month</th>
                                                <th>Previous Training Attended/Nomination Approved</th>
                                                <th>Status of Nomination in Upcoming/Ongoing Trainings</th>
                                            </tr>
                                        </thead>
                                        <tbody id="myTableBody">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                           </div>
                        </div>

                    </div>

                </div>



            </div>
        </div>
    </div>
</div>
</div>


<script type="text/javascript">
   $(document).ready(function() {
    $('#loader-img').hide();
        setTimeout(function() {
            $('.msg-info').hide();
        }, 30000);
        $('.msg-info').hide();
        var dataTable;
        $('.close-btn').click(function() {
            location.reload();
        })

        $('#uploadBtn').click(function() {
            var fileData = $('#uploadData').val();
            if (fileData === '') {
                $('.msg-info').show();
                $('.msg-info-show').text('Please choose a file.');
                return; // Stop further execution if no file is chosen
            }

            var name = document.getElementById("uploadData").files[0].name;
            var ext = name.split('.').pop().toLowerCase();
            var form_data = new FormData();
            var crtdate = $('.crtdate').val();
            var crtcol = $('.crtdate').attr('colm');

            if (jQuery.inArray(ext, ['csv']) === -1) {
                alert("Invalid File Format\nUpload CSV only");
                return; // Stop further execution if the file format is invalid
            }

            form_data.append('_token', "{{ csrf_token() }}");
            form_data.append("file", document.getElementById("uploadData").files[0]);

            $.ajax({
                url: "{{ route('admin.training_report.upload-csv') }}",
                method: "POST",
                data: form_data,
                contentType: false,
                cache: false,
                processData: false,
                beforeSend: function () {
                    $('#loader-img').show();
                },
                complete: function () {
                    $('#loader-img').hide();
                },
                success: function(responseData) {
                    $('#uploadData').val('');
                    $('.divTable').show();
                    if (responseData.type == 'warning') {
                        $('.msg-info').show();
                        $('.msg-info-show').text(responseData.msg);
                        return;
                    }
                    if (responseData.data[0].user_retired != '') {
                        $('.msg-info').show();
                        $('.close-btn').hide();
                        $('.msg-info-show').text('The Retired Employee Codes -' + responseData.data[0].user_retired);
                    }

                    // Destroy existing DataTable if it exists
                    if (dataTable) {
                        dataTable.destroy();
                    }

                    // Initialize DataTable
                    dataTable = $('#myTable').DataTable({
                        processing: true,
                        serverSide: false,
                        iDisplayLength: 50,  
                        lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                        retrieve: true,
                        dom: 'lfBrtip<"actions">',
                        buttons: [{
                                extend: 'csv',
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8,9,10,11]
                                }
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8,9,10,11]
                                },
                                orientation: 'landscape', 
                                pageSize: 'A4'
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8,9,10,11]
                                }
                            },
                            'colvis'
                        ],
                        data: responseData.data, // Use the received data to populate the DataTable
                        columns: [{
                                data: "DT_RowIndex",
                                name: 'DT_RowIndex'
                            },
                            {
                                data: "emp_code",
                                name: 'emp_code'
                            },
                            {
                                data: "full_name",
                                name: 'full_name'
                            },
                            {
                                data: "designation",
                                name: 'designation'
                            },
                            {
                                data: "superannuation_date",
                                name: 'superannuation_date'
                            },
                            {
                                data: "email",
                                name: 'email'
                            },
                            {
                                data: "mobile",
                                name: 'mobile'
                            },
                            {
                                data: "place_of_posting",
                                name: 'place_of_posting'
                            },
                            {
                                data: "state",
                                name: 'state'
                            },
                            {
                                data: "traininglastsixmonth",
                                name: 'traininglastsixmonth'
                            },
                            {
                                data: "attendent",
                                name: 'attendent'
                            },
                            {
                                data: "upcoming",
                                name: 'upcoming'
                            }
                        ],
                        @if(request('show_deleted') != 1)
                        columnDefs: [{
                                "width": "5%",
                                "targets": 0
                            },
                            {
                                "className": "text-center",
                                "targets": [0]
                            }
                        ],
                        @endif
                        createdRow: function(row, rowData, dataIndex) {
                            $(row).attr('data-entry-id', rowData.id);
                        }
                    });
                },
                error: function(xhr, textStatus, errorThrown) {
                    console.error("Error uploading file:", errorThrown);
                }
            });
        });



        ///   individual 
        $('#empcode').on('change',function(){
               var empcode= $(this).val();
               var url ="{{route('admin.training.get.details.individual',':empcode')}}";
                var url = url.replace(':empcode', empcode);
                $.ajax({
                            url:url,
                            menthod:'GET',
                            success: function(responseData) {
                            $('#uploadData').val('');
                             $('.divTable').show();
                            if(responseData.type == 'warning') {
                                $('.msg-info').show();
                                $('.msg-info-show').text(responseData.msg);
                                return;
                            }
                    // if (responseData.data[0].user_retired != '') {
                    //     $('.msg-info').show();
                    //     $('.close-btn').hide();
                    //     $('.msg-info-show').text('The Retired Employee Codes -' + responseData.data[0].user_retired);
                    // }

                    // Destroy existing DataTable if it exists
                    if (dataTable) {
                        dataTable.destroy();
                    }

                    // Initialize DataTable
                    dataTable = $('#individualTable').DataTable({
                        processing: true,
                        serverSide: false,
                        iDisplayLength: 10,
                        retrieve: true,
                        dom: 'lfBrtip<"actions">',
                        buttons: [{
                                extend: 'csv',
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8,9,10,11]
                                }
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8,9,10,11]
                                },
                                orientation: 'landscape', 
                                pageSize: 'A4'
                               
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8,9,10,11]
                                }
                            },
                            'colvis'
                        ],
                        data: responseData.data, // Use the received data to populate the DataTable
                        columns: [{
                                data: "DT_RowIndex",
                                name: 'DT_RowIndex'
                            },
                            {
                                data: "emp_code",
                                name: 'emp_code'
                            },
                            {
                                data: "full_name",
                                name: 'full_name'
                            },
                            {
                                data: "designation",
                                name: 'designation'
                            },
                            {
                                data: "superannuation_date",
                                name: 'superannuation_date'
                            },
                            {
                                data: "email",
                                name: 'email'
                            },
                            {
                                data: "mobile",
                                name: 'mobile'
                            },
                            {
                                data: "place_of_posting",
                                name: 'place_of_posting'
                            },
                            {
                                data: "state",
                                name: 'state'
                            },
                            {
                                data: "traininglastsixmonth",
                                name: 'traininglastsixmonth'
                            },
                            {
                                data: "attendent",
                                name: 'attendent'
                            },
                            {
                                data: "upcoming",
                                name: 'upcoming'
                            }
                        ],
                        @if(request('show_deleted') != 1)
                        columnDefs: [{
                                "width": "5%",
                                "targets": 0
                            },
                            {
                                "className": "text-center",
                                "targets": [0]
                            }
                        ],
                        @endif
                        createdRow: function(row, rowData, dataIndex) {
                            $(row).attr('data-entry-id', rowData.id);
                        }
                    });
                },
                error: function(xhr, textStatus, errorThrown) {
                  
                }
                });
        });

        $('#myTab li button').click(function() {
            $('.divTable').hide();
            });
    });

  



</script>
@endsection
@push('after-scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
@endpush