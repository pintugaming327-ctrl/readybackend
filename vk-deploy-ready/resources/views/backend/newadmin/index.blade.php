@extends('backend.layouts.app')
@section('title', 'Assign Admin | ' . app_name())

@push('after-styles')
    <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.css') }}">
@endpush
@push('after-styles')
    <style>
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

        .ui-tabs-collapsible .ui-tabs-nav li.ui-tabs-active .ui-tabs-anchor {
            font-size: 16px;
            font-weight: 600;
        }

        .ui-tabs .ui-tabs-nav .ui-tabs-anchor {
            font-size: 16px;
            font-weight: 600;
        }

        body,
        li,
        a,
        h6,
        span,
        h4,
        p,
        table,
        tr,
        button,
        select,
        div,
        label,
        input {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }

        .active>td {
            font-weight: 700;
            text-transform: uppercase;
        }

        .ui-tabs .ui-tabs-panel {
            padding: 0px !important;
        }

        .col-12 {
            padding-right: 0px !important;
            padding-left: 0px !important;
        }

        input {
            border: 1px solid !important;
        }

        .select2-container {
            width: 90% !important;
        }
    </style>
@endpush
@section('content')

    <body>
        <div class="card">
		
		
            <div class="card-header">
                <h3 class="page-title d-inline">Training Coordinators</h3>
                <div class="float-right">
                    <button type="button" class="btn btn-success changeAdmin">Change Training Coordinator</button>
                </div>
                <div class="alert alert-success" id="successsSwitch" style="display:none"></div>
            </div>
			<div class="filterPanel f-box">
			
			
			<div class="row" >
                <div class="col-md-0" style="margin-left: 2%;">
                    <label class="recontrol-label "><b>Status</b></label>
                </div>
			<div class="col-md-2">  
                              
                  <select class="form-control selectpicker" name="status" title="Select Status" id="status"  data-live-search="true" data-actions-box="true">
                    <option value="1" selected>Active</option>
                    <option value="2">Inctive</option>
                    <option value="3">Both</option>
                  </select>
                
			</div>
			</div>
        </div>
			
		
			
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            
                            <table id="myTable" class="table table-bordered table-striped ">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Emp Code</th>
                                        <th>Track</th>
                                        <th>Name</th>
                                        <th>Designation</th>
                                        <th>Superannuation Date</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Mobile</th>
                                        <th>Posting State</th>
                                        <th>State Cordinator</th>
                                        <th>From</th>
                                        <th>To</th>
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
			
        </div>
        </div>

        <div id="newAdmin" class="modal fade " role="dialog">
            <div class="modal-dialog modal-lg">

                <!-- Modal content--->
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Change Training Coordinator</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>

                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="alert alert-success" id="alsuccess"></div>
                                    <div class="alert alert-danger" id="alerror"></div>
                                </div>

                                <div class="col-12 col-lg-4 form-group">
                                    <label for="">Select User</label>

                                    <select
                                        class="form-control select2 js-example-placeholder-single select2-hidden-accessible user_id"
                                        name="user_id" tabindex="-1" aria-hidden="true">
                                        <option value="">Select User</option>
                                        @foreach ($users as $user)
                                            <option class="traDet" value="{{ $user->id }}"> {{ $user->emp_code }} |
                                                {{ $user->first_name }} {{ $user->last_name }} | {{ $user->email }} |
                                                {{ $user->designation }}</option>
                                        @endforeach
                                    </select>

                                </div>
                                <div class="col-12 col-lg-3 form-group">
                                    <label for="state">Select Appoint State</label>
                                    <select class="form-control state_id" name="state_id" style="width: 80%;" />
                                    @if (isset($alstate))
                                        <option value="">Please Select</option>
                                        @foreach ($alstate as $state)
                                            <option value="{{ $state->id }}">{{ $state->state }}</option>
                                        @endforeach
                                    @endif
                                    </select>
                                </div>


                                <div class="col-12 col-lg-3 form-group">
                                    <label for="state">Select Appoint Track</label>
                                    <select class="form-control track_id" name="track_id" style="width: 80%;" />
                                    @foreach ($tracks as $tracksval)
                                        <option value="{{ $tracksval->id }}">{{ $tracksval->name }}</option>
                                    @endforeach
                                    </select>
                                </div>

                                <div class="col-12 col-lg-2 form-group">
                                    <label for="">&nbsp;</label><br>
                                    <button type="button" class="btn btn-success searchTDP">Appoint</button>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </div>

            </div>
        </div>

    </body>
@endsection
@push('after-scripts')

<script type="text/javascript">
     $(document).ready(function () {
        
        // $('#status').select2();
        var status = $('#status').val();
        runCoordinatorsList(status);

        $('#status').change(function(){
            var status = $('#status').val();
        runCoordinatorsList(status);
        });

        function runCoordinatorsList(status) {

            var route = '{{route('admin.stateadmin.getAdminData')}}';
            $('#myTable').DataTable().destroy();
            $('#myTable').DataTable({
                processing: true,
                serverSide: false,
                scrollY:560,
                iDisplayLength: 50,
                lengthMenu: [ [50,100,500,-1], [50,100,500,'All'] ],
                retrieve: true,
                dom: 'lfBrtip<"actions">',
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10,11,12]

                        }
                    },
                    {
						extend: 'pdfHtml5',
						orientation: 'landscape',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10,11,12]
                        }
                    },
                    'colvis'
                ],
                ajax: {
                        "url": route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ status:status,_token:"{{csrf_token()}}" }
                    },
                columns: [
					
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
                    {data: "emp_code", name: 'emp_code'}, 
                    {data: "tracksname", name: 'tracksname'},
                    {data: "name", name: 'name'},
                    {data: "designation", name: 'designation'},
                    {data: "superannuation_date", name: 'superannuation_date'},
                    {data: "email", name: 'email'},
                    {data: "phone", name: 'phone'},
                    {data: "mobile", name: 'mobile'},
                    {data: "state", name: 'state'},
                    {data: "user_tracks_state", name: 'user_tracks_state'},
                    {data: "created_at", name: 'created_at'},
                    {data: "end_date", name: 'end_date'},     
                    {data: "actions", name: 'actions'}
                ],
                createdRow: function (row, data, dataIndex) {
                    $(row).attr('data-entry-id', data.id);
                }
                
            });
        }
            
        });

        $(document).on('click', '.deactivate', function() {
        // $('.deactivate').click(function() {
            var deactionid = $(this).attr('deactionid');
            var track = $(this).attr('track');
            var emp = $(this).attr('emp');
            var state = $(this).attr('state');            
            var r = confirm('Deactivate ' + emp + ' as ' + track + ' Admin for ' + state);           
            if (r == true) {                 
                    var empdata = {
                        'deactiveid': deactionid,
                        '_token': '{{ csrf_token() }}',
                        '_method': 'PUT',
                    };               
                $.ajax({
                    url: '{{route("admin.stateadmin.deactivate")}}',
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
                                100);
                        }

                    },
                    error: function(e) {
                        alert('Something Went Wrong');
                    }
                });
            }
        });

        $('.changeAdmin').click(function() {
            $("#alsuccess").hide();
            $("#alerror").hide();
            $('#newAdmin').modal('show');
        });
        $('.searchTDP').click(function() {
            var state_id = $('.state_id option:selected').val();
            var track_id = $('.track_id option:selected').val();
            var user_id = $('.user_id option:selected').val();
            if (user_id == "") {
                alert('Please Select a User.');
                return false;
            } else
            if (state_id == "") {
                alert('Please Select a state.');
                return false;
            } else
            if (track_id == "") {
                alert('Please Select a track.');
                return false;
            } else {
                var empdata = {
                    'user_id': user_id,
                    'state_id': state_id,
                    'track_id': track_id,
                    '_token': '{{ csrf_token() }}'
                };
                $.ajax({
                    url: '{{route("admin.stateadmin.update")}}',
                    type: "post",
                    data: empdata,
                    dataType: "json",
                    success: function(data) {
                        if (data.error) {
                            alert(data.txt);
                        } else {
                            $("#alsuccess").html(data.txt);
                            $("#alsuccess").show();
                            setTimeout(
                                function() {
                                    window.location = ""
                                },
                                100);
                        }
                    },
                    error: function(error) {
                        $("#alerror").html("");
                        $.each(error.responseJSON, function(key, value) {
                            $("#alerror").append(value);
                            $("#alerror").show();
                        });
                    }
                });
            }
        });
    </script>
@endpush
