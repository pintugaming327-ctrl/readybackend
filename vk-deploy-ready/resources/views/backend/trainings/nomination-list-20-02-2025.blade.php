@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('Nomination List | ' . app_name())

    @push('after-styles')
        <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
        <!-- <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.css') }}"> -->
    @endpush
    @push('after-styles')
        <style>
            
            #loader {
                border: 12px solid #f3f3f3;
                border-radius: 50%;
                border-top: 12px solid #444444;
                width: 70px;
                height: 70px;
                animation: spin 1s linear infinite;
            }

            @keyframes spin {
                100% {
                    transform: rotate(360deg);
                }
            }

            .center {
                position: absolute;
                top: 0;
                bottom: 0;
                left: 0;
                right: 0;
                margin: auto;
            }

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

            body,
            li,
            a,
            h6,
            span,
            h4 {
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            }

            .accordion-button:before {
                font-family: "Glyphicons Halflings";
                content: "\2212";
            }

            /* Icon when the collapsible content is hidden */
            .accordion-button.collapsed:before {
                content: "\2b";
            }

            .loadhide {
                display: none;
            }

            span.loadhide.button_display {
                margin-left: 120px;
                margin-top: -34px;
            }

            .performance_ul {
                list-style-type: none;
                margin: 0;
                padding: 0;
                overflow: hidden;
                background-color: #e9e9e9;
            }

            .trainings-nav.nav-item.active {
                background-color: red;
            }

            .trainings-link.nav-link.active {
                color: white !important;
            }

            .trainings-link.nav-link {
                color: black !important;
                border: 1px solid #c5c5c5;

            }

            .nav-link-test {
                color: black !important;
            }
            .attenddedsame{
                background-color: #913047 !important;
                color: #ffffff !important;
            }
            .attenddedsame td{
                /* background-color: #913047 !important; */
                color: #ffffff !important;
            }

            .retired_officers {
    color: red;
    margin-top: 15px;
    font-size: medium;
}

div.dataTables_wrapper div.dataTables_filter input {
    border: 1px solid #aaa;
    border-radius: 3px;
    padding: 5px;
    background-color: transparent;
    color: inherit;
    margin-left: 3px;
}

.colorcodenomination{
    background-color:blue;
    color:blue;
    width: 10px;
  height: 10px;
  border: 1px solid blue;
}
.colorcodenominationdifferent{
    background-color: red;
    color:red;
    width: 10px;
  height: 10px;
  border: 1px solid red;
}

        </style>
    @endpush
@section('content')

    <body>

        @if (\Session::has('message'))
            <input type="hidden" onclick='onclick' id="returnval" value={!! \Session::get('message') !!}>
        @endif



        <div class="alert alert-success" role="alert" style="display:none">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <span class="successText"></span>
        </div>
        <div class="alert alert-danger" role="alert" style="display:none">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <span class="errorText"></span>
        </div>
        <div class="card">
            <div class="card-header">
                <h3 class="page-title d-inline">Nomination List </h3>

                <div class="float-right">
                    {{-- @foreach ($year as $y)
                        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{ $y->year }}</p>
                    @endforeach --}}

                    <a href="{{ route('admin.trainings.training_list') }}" class="btn btn-success">@lang('labels.backend.crts.view')</a>
                </div>



                <p style="color:#000">
                    <?php  if ( !empty($crt_name->title) && !empty($crt_name->start_date)  && !empty($crt_name->end_date) ) { ?>
                    <b>Training Name :</b> {{ $crt_name->title }}<br />
                    <b>Venue :</b> {{ $crt_name->venue->address }} <br/>
                    <?php $duration = date('d-m-Y', strtotime($crt_name->start_date)) . ' to ' . date('d-m-Y', strtotime($crt_name->end_date)); ?>
                    <b>Training Duration :</b> {{ $duration }} <br/>
                    <?php }?>
                    @if($officeLocation==1)
                    @if($crt_name->last_approval == "" || $crt_name->last_approval == "0000-00-00 00:00:00") 
                               
                    @else
                    <b>Last Date of Approval :</b> {{date("d-m-Y", strtotime($crt_name->last_approval))}}
                    @endif
                    @endif
                </p>

            </div>

            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="trainings-nav nav-item active">
                            <a class="trainings-link nav-link active pending"
                                href="{{ route('admin.trainings.nominate_list', $crt_name->id) }}">Applied</a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link nav-link-test"
                                href="{{ route('admin.trainings.selected_list', $crt_name->id) }}">Shortlisted</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-test"
                                href="{{ route('admin.trainings.approved_list', $crt_name->id) }}">Approved</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-test"
                                href="{{ route('admin.trainings.rejected_list', $crt_name->id) }}">Waitlisted</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link nav-link-test"
                                href="{{ route('admin.trainings.withdraw_list', $crt_name->id) }}">Withdrawn</a>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="tracks" style="margin: 10px;">
                <div class="tabContainer">

                    <div id="pending" class="tabtrackContent">
                        <div class="row" style="margin-left: 4px;">
                            <div class="col-6" style="font-size: 12px; font-weight: bold;">
                            
                           <input  class="colorcodenomination" > <span style="padding-left: 5px">Applied for nomination in  more than one upcoming training </span><br/>
                           <input  class="colorcodenominationdifferent" ><span style="padding-left: 5px">Nomination in different batches of same training </span><br/>
                           <span class="text-danger">*Note: New Nomination can't be uploaded after training start date.</span>
                        </div>                                 
                        </div>
                        <div class="card-body">                           
                            <div class="row">
                                <div class="col-12">
                                    <div class="addNew">
                                        
                                        <div class="form-group row">
                                            
                                            <?php                                
                                 $admin="false"; 
                                 $adminlastapproval="true";                              
                                $trainings_start_date = Carbon\Carbon::parse($crt_name->start_date)->format('d-m-Y');
                                if($officeLocation==0) {                           
                                     if(isset($user_track)){
                                            $admin="true";
                                        }                                    
                                }else{
                                    if(date('Y-m-d',strtotime($crt_name->last_approval)) <= date('Y-m-d')){
                                        $adminlastapproval="false"; 
                                        $admin="true";
                                    }else{
                                        $admin="true"; 
                                        $adminlastapproval="true";
                                    }
                                   }
                                   
                                   ?>                                       
                                        
                                    @if($admin=="true")
                                            <div class="col-lg-6">
                                                <div id="selectid">                                                    
                                                   
                                                   
                                                    <button type="button" class="btn btn-info"><input type="checkbox"
                                                            id="select_all" /> Select all</button>
                                                    <span class="loadhide button_display">
                                                       @if($adminlastapproval != 'false')
                                                       <button type="button" class="btn btn-success viewSelected"
                                                       stat="4" >Shortlist </button>
                                                       {{-- <button type="button" class="btn btn-danger viewSelected d-none" stat="6" >Delete</button>    --}}
                                                       @else
                                                       <button type="button" class="btn btn-success" disabled=''
                                                        >Shortlist </button>
                                                        <button type="button" class="btn btn-danger viewSelected" stat="6" >Delete</button> <br>
                                                        <span style="color: red;font-size: smaller;">(Shortlisting Date Expired) </span>  
                                                            @endif
                                                              
                                                        {{-- <button type="button" class="btn btn-success viewSelected" stat="1" >Approve</button>  --}}
                                                        {{-- <button type="button" class="btn btn-danger viewSelected"
                                                            stat="0">Waitlist</button> --}}
                                                            
                                                        <br>
                                                    </span>
                                                    
                                                </div>
                                            </div>
                                            {{-- SURENDRA UPDATED --}}                                            
                                           @endif
                                           @php($date_facturation = \Carbon\Carbon::parse($trainings_start_date))
                                           @if ($date_facturation->isPast())
                                           <div class="col-12 col-lg-3 addnominee">
                                            <label class="custom-file-label" for="file" style="background-color: lightgrey;">Choose File</label>
                                            <input class="custom-file-input " name="file" type="file" id="file" accept=".csv;" disabled>
                                            <br>
                                            <span class="text-danger">*Please upload the .csv file (employee
                                                code and remark).</span>
                                        </div>
                                        <div class="col-12 col-lg-3">
                                            <button class="btn btn-success" disabled>Import </button>
                                        </div>
                                           @else
                                            @if($officeLocation==0)
                                            <div class="addnomineeuploadfile">

                                            </div>
                                            <div class="col-12 col-lg-3 addnominee">
                                                <label class="custom-file-label" for="file">Choose File</label>
                                                <input class="custom-file-input  docsFile" name="file" type="file"
                                                    id="file" accept=".csv;">
                                                <br>
                                                <span class="text-danger">*Please upload the .csv file (employee
                                                    code and remark).</span>
                                            </div>
                                            <div class="col-12 col-lg-3">
                                                <button class="btn btn-success update">Import </button>&nbsp;&nbsp;
                                                <button class="btn btn-success"><a href="{{asset('assets/images/csv/samplecsvfile.csv') }}" class="download">Sample CSV File</a></button>
                                            </div>
                                            @endif
                                         
				                            @if($officeLocation==1 && $crt_name->training_for == 'State' &&  $crt_name->state_id == $adminstateid[0])
                            
                                            <div class="addnomineeuploadfile">
                                            </div>
                                            <div class="col-12 col-lg-3 addnominee">
                                                <label class="custom-file-label" for="file">Choose File</label>
                                                <input class="custom-file-input  docsFile" name="file" type="file"
                                                    id="file" accept=".csv;">
                                                <br>
                                                <span class="text-danger">*Please upload the .csv file (employee
                                                    code and remark).</span>
                                            </div>
                                            <div class="col-12 col-lg-3">
                                                <button class="btn btn-success update">Import </button>&nbsp;&nbsp;

                                                <button class="btn btn-success"><a href="{{asset('assets/images/csv/samplecsvfile.csv') }}" class="download">Sample CSV File</a></button>
                                            </div>
                                            @endif
                                            @endif
                                                
                                        </div>
                                        

                                    </div>
                                    <div class="table-responsive">
                                        <div class="row">
                                            
                                        
                                        <div class="col-12 col-sm-10 col-md-10 d-flex">
                                            <label style="margin-top: 5px;">Officers retiring after : &nbsp&nbsp&nbsp</label>
                                            <input type="text" value="" style="width: 150px;" class="form-control" id="cutof_date" placeholder="DD-MM-YYYY" name="cutof_date">
                                            <button class="btn btn-success filter " style="margin-left: 10px;height: fit-content;">Filter</button>
                                        </div>
                                         </div>
                                        <table id="pendingTable" class="table table-bordered table-striped ">

                                            <thead>
                                                <tr>

                                                    
                                             @if($admin=="true")                                                      
                                                    <th>Select</th>
                                                   @endif
                                                    <th>@lang('labels.general.sr_no')</th>                                                    
                                                    <th>Emp Code</th>
                                                    <th>Employee Name</th>
                                                    <th style="display: none">Email</th>
                                                    <th>Designation</th>
                                                    <th>Date of Last Promotion</th>                                                    
                                                    <th>Superannuation Date</th>
                                                    <th>Place Of Posting</th>
                                                    <th>State</th>  
                                                    <th>Training Attended in Last Six Month</th>
                                                    <th>Previous Training Attended/Nomination Approved</th>                                                   
                                                    <th>Status of Nomination in upcoming/ongoing Trainings</th>
                                                    <th>Work Experience</th>                                                    
                                                    <?php 
                                                    if($admin=="true"){?>
                                                    {{-- <th>@lang('strings.backend.general.actions')</th> --}}
                                                    <?php }
                                                       ?>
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
            </div>
        </div>

        <div class="modal fade bd-example-modal-lg sel-training" tabindex="-1" role="dialog"
            aria-labelledby="myLargeModalLabel" aria-hidden="true" id="media_confirmation">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">View List</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body training-view-modal">
                        <div class="container-fluid">
                            <p>Please confirm nomination list by clicking the button below</p>
                            <div class="row mb-2">
                                <div class="col-md-2 m-0 p-0"><b><label>Employee Details :</label></b></div>
                            </div>
                            <div class="row mb-2 viewTable">
                            </div>
                            <div class="row mb-2 apstatusinput">

                            </div>
                            <div class="row mb-2 apstatus">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!---  pop up model training attendent-->

        {{-- <div class="modal CustomModal show" id="CustomModal1" aria-modal="true"> --}}
            {{-- <div class="modal-dialog modal-dialog-scrollable modal-lg"> --}}
                {{-- <div class="modal-content"> --}}
                    {{-- <div class="modal-header">
                        <h4 class="modal-title animated" id="modaltitle">Employee Details</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div> --}}
                    {{-- <div class="modal-body"> --}}

                        {{-- <div class="col-md-12 EmployeedetailModal">
                            <div class="">
                                <table id="usertab" class="table table-hover table-bordered table-striped "
                                    style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Emp Code</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Division</th>
                                            <th>Designation</th>
                                            <th>State</th>
                                            <th>Functional Role</th>                                            
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>

                            </div>
                        </div> --}}
                        {{-- <div class="col-md-12 naccordion" id="accordion"> --}}
                            {{-- <div class="myaccordion">
                                <div class="card">
                                    <div class="card-header crt-heading" id="headingOne">
                                        <h2 class="mb-0 collapseclick" data-url="2">
                                            <button
                                                class="d-flex align-items-center justify-content-between btn btn-link accordion-button "
                                                data-toggle="collapse" data-target="#collapseOne1" aria-expanded="true"
                                                aria-controls="collapseOne1"> &nbsp; Classroom Training/Executive
                                                Briefings/Seminars/Webinars/Workshop/Induction Training
                                            </button>
                                        </h2>
                                    </div>
                                    <div id="collapseOne1" class="collapse show" aria-labelledby="headingOne"
                                        data-parent="#accordion" data-url2="1">
                                        <div class="card-body">
                                            <div class="col md-12">
                                                <table id="attended_training"
                                                    class="table table-hover table-bordered table-striped attended_training">
                                                    <thead>
                                                        <tr>
                                                            <th>Track</th>
                                                            <th>Category</th>
                                                            <th>Title</th>
                                                            <th>Types of Training </th>
                                                            <th>Mode of Training</th>
                                                            <th>Schedule</th>
                                                            <th>Venue</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}


                            {{-- <div class="myaccordion">
                                <div class="card">
                                    <div class="card-header el-heading" id="headingOne">
                                        <h2 class="mb-0 collapseclick" data-url="1">
                                            <button
                                                class="d-flex align-items-center justify-content-between btn btn-link accordion-button collapsed"
                                                data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false"
                                                aria-controls="collapseTwo">
                                                &nbsp; E-learning Courses
                                            </button>
                                        </h2>
                                    </div>
                                    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                        data-parent="#accordion" data-url2="2">
                                        <div class="card-body">
                                            <div class="col md-12">
                                                <table id="compcoursse"
                                                    class="table table-hover table-bordered table-striped compcoursse newmytable"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th>Track</th>
                                                            <th>Category</th>
                                                            <th>Sub-Category</th>
                                                            <th>Level</th>
                                                            <th>Course Title</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="compcoursebody">

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                        {{-- </div> --}}
                    {{-- </div> --}}
                {{-- </div> --}}
            {{-- </div> --}}
        {{-- </div> --}}

    </body>
  
    <script src="{{ asset('assets/js/jquery-ui.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-1.12.4.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
@endsection
<?php
$param1 = 1;
$param2 = 0;
if (isset($_GET['p']) && strip_tags($_GET['p']) != '') {
    $p = explode(',', strip_tags($_GET['p']));
    $param1 = $p[0];
    $param2 = $p[1];
}
$filter = $param1 . ',' . $param2;
?>

@push('after-scripts')
    <script>

$(document).ready(function() {

$('.accordion-button').click(function() {
    $(this).find('i').toggleClass('fas fa-plus fas fa-minus');
});

$('#cutof_date').datepicker({
dateFormat: 'dd-mm-yy'
});



});
fill_datatable();
// Custom sorting function for DD-MM-YYYY format
$.fn.dataTable.ext.type.order['dd-mm-yyyy-pre'] = function (d) {
    if (!d) {
        return Infinity; // Handle empty or null values
    }
    var parts = d.split('-');
    return new Date(parts[2], parts[1] - 1, parts[0]).getTime();
};

$.fn.dataTable.ext.type.order['dd-mm-yyyy-asc'] = function (a, b) {
    return a - b;
};

$.fn.dataTable.ext.type.order['dd-mm-yyyy-desc'] = function (a, b) {
    return b - a;
};

function fill_datatable(cutof_date = '')
    {
        
            var crtId = '{{ $crt_name->id }}';
            var en_crtId = '{{ base64_encode($crt_name->id) }}';
            var duration = '{{ $duration }}';
            var crt_name = '{{ $crt_name->title }}';
            var cutof_date = $('#cutof_date').val();
            var table = $('#pendingTable').DataTable({
                    scrollY:460,
                    scroller:{
                        rowHeight:460,
                    },
                    scrollX:true,
                    fixedHeader:true,
                    scrollCollapse:true,
                    paging:true,
                    serverSide: false,
                    iDisplayLength: 50,  
                    lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],                  
                   // retrieve: true,
                    dom: 'lfBrtip<"actions">',
            ajax: { url : "{{ route('admin.trainings.nominate_list_data', ['crt' => $crt_name->id]) }}",
                    data : {"cutof_date": cutof_date}    
                    },
            buttons: [{
                        extend: 'excelHtml5',
                        text: 'CSV Selected',
                        title: 'Pending Nomination List',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 6, 7,8,9,10,11,12,13],
                            rows: '.selected'
                        }

                    },
                    {
                        extend: 'csv',
                        text: 'All CSV',
                        messageTop: 'Training Name: ' + crt_name + '       Training Duration : ' +
                            duration,
                        title: 'Pending Nomination List',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 6, 7,8,9,10,11,12,13]

                        }
                    },
                    {
                        extend: 'pdf',
                        message: 'Training Name: ' + crt_name + '       Training Duration : ' +
                            duration,
                        title: 'Pending Nomination List',
                        exportOptions: {
                            columns: [1,2, 3, 4, 5, 6, 7,8,9]
                        }
                    },
                    {
                        extend: 'print',
                        message: 'Training Name: ' + crt_name + '       Training Duration : ' +
                            duration,
                        title: 'Pending Nomination List',
                        exportOptions: {
                            columns: [1,2, 3, 5, 7,8,9,10,11,12]
                        }
                    },
                    'colvis'
                ],
                columnDefs: [{"targets": [7],
                    "render": function(data) {return data.toUpperCase();}},
                    { sWidth: "20%", aTargets: [ 8,9 ] }
                ],              

                drawCallback: function() {

                    $('.paginate_button').on('click', function() {
                        $('#select_all').prop('checked', false);
                        $('.button_display').hide();
                    });
                },
            columns: [
                
                {                  
                        data: 'crt_checkbox',
                        name: 'crt_checkbox',
                        width: '3%',
                        render: function (data,type,row,meta) {
                            var adminif = '{{ $admin }}';
                            if(adminif=='true'){
                                return data; 
                            }
                        }                    
                       
                },
           
                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'emp_code',
                    name: 'emp_code'
                },
                {
                    data: 'emp_name_actions',
                    name: 'emp_name_actions'
                },
                {
                    data: 'email',
                    name: 'email',
                    visible: false
                },
                {
                    data: 'dname',
                    name: 'dname'
                },
                {
                    data: 'designation_from',
                    name: 'designation_from',
                    type: 'dd-mm-yyyy'
                },
                {
                    data: 'superannuationdate',
                    name: 'superannuationdate',
                    type: 'dd-mm-yyyy'
                },
                {
                    data: 'place_of_posting',
                    name: 'place_of_posting'
                },
                {
                    data: 'state',
                    name: 'state'
                },
                {
                    data: 'traininglastsixmonth',
                    name: 'traininglastsixmonth'
                },
                {
                    data: 'trainingprerionsattended',
                    name: 'trainingprerionsattended'
                },
                {
                    data: 'traininguser',
                    name: 'traininguser'
                },
                {
                    data: 'workex_text_content',
                    name: 'workex_text_content',
                    width: '10%',

                    render: function (data,type,row,meta) {
                        
                 var showChar = 100;
                 var ellipsestext = "...";
                 var moretext = "Read more";
                 var lesstext = "less";
                 var contentt = JSON.stringify(data);
                 var content = contentt.replace(/["]+/g, '').substring(0, contentt.length-1);
                 
                 if(content.length > showChar) {

                         var c = content.substr(0, showChar);
                         var h = content.substr(showChar, content.length - showChar);

                         console.log(h);
                         var html = c + '<span class="moreellipses">' + ellipsestext+ '</span><span class="morecontent"><span style="display: none;">' + h + '</span>&nbsp;&nbsp;<a onclick="read(this)" class="morelink" style="color: red;">' + moretext + '</a></span>'; 
                        return  html.toString();

                     }
                     return data;                             

                }
                },
               

            ],
            "columnDefs": [{
                "width": "10%",
                "targets": 0
            }]
            
        });

    }


       function read(obj){
            
        if($(obj).hasClass("less")) {
            $(obj).removeClass("less");
            $(obj).html("Read more");
        } else {
            $(obj).addClass("less");
            $(obj).html("less");
        }
        $(obj).parent().prev().toggle();
        $(obj).prev().toggle();
        return false;
            }

        $(".filter").click(function(){
            var cutof_date = $('#cutof_date').val();
            if(cutof_date != '')
        {
            $('#pendingTable').DataTable().destroy();
            fill_datatable(cutof_date);
        }
        else
        {
            alert('Superannuation Date');
        }

        });

        
        
        $('.mainwaitlist').on('change', function() {

            var value = $(this).find('option:selected').val();
            var hrefval = $(this).closest('tr').find('.approvebtn').attr('href');
            var hrefvalwithoutmain = hrefval.substr(0, hrefval.lastIndexOf("=") + 1);
            var hrefvalwithmain = hrefvalwithoutmain.concat(value);

            $(this).closest('tr').find('.approvebtn').attr('href', hrefvalwithmain);
            $(this).closest('tr').find('.approvebtn').attr('data_id3', value);
            $(this).closest('tr').find('.checkbox').attr('data_id4', value);


            });


        $(function() {
        $(".tracks").tabs();
        openParentTab();

        });

function openParentTab() {
locationHash = location.hash.substring(1);
// Check if we have an location Hash
if (locationHash) {
    // Check if the location hash exsist.
    var hash = jQuery('#' + locationHash);
    if (hash.length) {
        // Check of the location Hash is inside a tab.
        if (hash.closest(".tabContent").length) {
            // Grab the index number of the parent tab so we can activate it
            var tabNumber = hash.closest(".tabContent").index();
            jQuery(".tabs.fix").tabs({
                active: tabNumber
            });
            // Not need but this puts the focus on the selected hash
            hash.get(0).scrollIntoView();
            setTimeout(function() {
                hash.get(0).scrollIntoView();
            }, 0);
        }
    }
}
}


        $(document).ready(function() {

            var returnval = $('#returnval').val();
            if (returnval == 'No') {
                swal("You have already approved the maximum number of nomination", "", "error");
            }
            $('.button_display').hide();

            $('.viewSelected').on('click', function() {
                var stat = $(this).attr('stat');
                if (stat == 4) {
                    $('.apstatusinput').html(
                        '<button><input type="checkbox" id="select_allinput" id="checkshow" value="1" ><b> Confirm for Shortlisting</b></button>'
                    )
                    $('.apstatus').html(
                        '<button class="btn btn-danger" data-dismiss="modal" aria-label="Close" style="margin-right: 10px">Cancel</button> <button  class="btn btn-success selecte" data-id="" disabled>Submit</button>'
                    );
                    $('#select_allinput').on('click', function() {
                        $('#checkshow').prop('checked', $(this).prop('checked'));
                        if (this.checked) {
                            $('.apstatus').html(
                                '<button class="btn btn-danger" data-dismiss="modal" aria-label="Close" style="margin-right: 10px">Cancel</button> <button  class="btn btn-success selecte" onclick="allselected()" data-id="">Submit</button>'
                            );
                        } else {
                            $('.apstatus').html(
                                '<button class="btn btn-danger" data-dismiss="modal" aria-label="Close" style="margin-right: 10px">Cancel</button> <button  class="btn btn-success selecte" data-id="" disabled>Submit</button>'
                            );
                        }
                    });
                } 
                // else if (stat == 6) {
                //     $('.apstatusinput').html(
                //         '<button><input type="checkbox" id="select_allinput" id="checkshow" value="1" ><b> Confirm for Delete</b></button>'
                //     )
                //     $('.apstatus').html(
                //         '<button class="btn btn-danger" data-dismiss="modal" aria-label="Close" style="margin-right: 10px">Cancel</button> <button  class="btn btn-success selecte" data-id="" disabled>Delete Request</button>'
                //     );
                //     $('#select_allinput').on('click', function() {
                //         $('#checkshow').prop('checked', $(this).prop('checked'));
                //         if (this.checked) {
                //             $('.apstatus').html(
                //                 '<button class="btn btn-danger" data-dismiss="modal" aria-label="Close" style="margin-right: 10px">Cancel</button> <button  class="btn btn-success selecte" onclick="allTrash()" data-id="">Delete Request</button>'
                //             );
                //         } else {
                //             $('.apstatus').html(
                //                 '<button class="btn btn-danger" data-dismiss="modal" aria-label="Close" style="margin-right: 10px">Cancel</button> <button  class="btn btn-success selecte" data-id="" disabled>Delete Request</button>'
                //             );
                //         }
                //     });
                // } else {
                //     $('.apstatus').html(
                //         '<button class="btn btn-success" data-dismiss="modal" aria-label="Close" style="margin-right: 10px">Close</button><button class="btn btn-danger reject"  data-id="" disabled>Not Selected</button>'
                //     );
                //     $('.apstatusinput').html(
                //         '<button><input type="checkbox" id="select_allinput" id="checkshow" value="1" > <b>Confirm for Waitlist</b></button>'
                //     )
                //     $('#select_allinput').on('click', function() {
                //         $('#checkshow').prop('checked', $(this).prop('checked'));
                //         if (this.checked) {
                //             $('.apstatus').html(
                //                 '<button class="btn btn-success" data-dismiss="modal" aria-label="Close" style="margin-right: 10px">Close</button><button class="btn btn-danger reject" onclick="allreject()" data-id="">Not Selected</button>'
                //             );
                //         } else {
                //             $('.apstatus').html(
                //                 '<button class="btn btn-success" data-dismiss="modal" aria-label="Close" style="margin-right: 10px">Close</button> <button class="btn btn-danger reject"  data-id="" disabled>Not Selected</button>'
                //             );
                //         }
                //     });
                // }
                var detHtml = "";
                detHtml += '<table class="table table-bordered table-striped">' +
                    '<thead>' +
                    // '<td>Select</td>'+
                    '<td><b>Sr No.</b></td>' +
                    '<td><b>Emp Code</b></td>' +
                    ' <td><b>Employee Name</b></td>' +
                    ' <td><b>Designation</b></td>' +
                    ' <td><b>Date of Last Promotion</b></td>' +
                    ' <td><b>Superannuation Date</b></td>' +
                    ' <td><b>Place of Posting</b></td>' +
                    ' <td><b>State</b></td>' +
                    ' <td><b>Training Attended in Last Six Month</b></td>' +
                    ' <td><b>Previous Training Attended/Nomination Approved</b></td>' +
                    ' <td><b>Status of Nomination in Upcoming/Ongoing Trainings</b></td>' +
                    '</thead>';
                detHtml += '<tbody>';
                var checkboxtr = $('input[name="crtid[]"]').parents("tr");
                var val = "";
                var countCheck = 1;
                $.each(checkboxtr, function(index, value) {
                    var training_name = value.children[9].innerHTML;
                    var training_categories = value.children[8].innerHTML;

                    if (value.children[0].children[0].checked) {                        
                            detHtml += '<tr><td>' +
                                countCheck +
                                '</td><td>' +
                                value.children[2].innerHTML +
                                '</td><td>' +
                                value.children[3].innerHTML +
                                '</td><td>' +
                                value.children[4].innerHTML +
                                '</td><td>' +
                                value.children[5].innerHTML +
                                '</td><td>' +
                                value.children[6].innerHTML +
                                '</td><td>' +     
                                value.children[7].innerHTML +
                                '</td><td>' +
                                value.children[8].innerHTML +
                                '</td><td>' +
                                value.children[9].innerHTML +
                                '</td><td>' +
                                value.children[10].innerHTML +
                                '</td><td>' +
                                value.children[11].innerHTML +
                                '</td></tr>';                      
                        countCheck++;
                    }
                });
                detHtml += '</tbody>';
                detHtml += '</table>';
                if (countCheck > 0) {
                    $('.apstatus').show();
                    $('.apstatusinput').show();
                } else {
                    $('.apstatus').hide();
                    $('.apstatusinput').hide()

                }
                $('.viewTable').html(detHtml);
                $(".sel-training").modal('show');
            });

            $('#select_all').on('click', function() {
                $('.checkbox').prop('checked', $(this).prop('checked'));
                if (this.checked) {
                    var checkedlength = $('.checkbox').length;
                    var tab_trng_id = $('#check_box').val();
                    var mainwaitval = 0;
                    $.ajax({
                        url: '{{ route('admin.trainings.check-maxapproval-ajax') }}',

                        data: {
                            mainwaitval: mainwaitval,
                            tab_trng_id: tab_trng_id,
                            checkedlength: checkedlength
                        },
                        dataType: "json",
                        type: "GET",
                        success: function(result) {
                            if (result.response == "true") {
                                var totalapprove = (result.main) + (result.waitlist)
                                $(".checkbox").prop('checked', false);
                                $("#select_all").prop('checked', false);
                                // if (result.crts > 0) {
                                //     var remaining = totalapprove - result.crts;
                                //     if (remaining <= 0) {
                                //         swal({
                                //             type: "error",
                                //             title: "You have already approved " + result
                                //                 .crts + " Nomination ",
                                //             footer: "Maximum No. of Nomination you can approved " +
                                //                 totalapprove + ""
                                //         });
                                //     } else {
                                //         swal({
                                //             type: "error",
                                //             title: "You have already approved " + result
                                //                 .crts + " Nomination You can approve " +
                                //                 remaining + " more nomination only ",
                                //             footer: "Maximum No. of Nomination you can approved " +
                                //                 totalapprove + ""
                                //         });
                                //     }
                                // } else {
                                //     swal({
                                //         type: "error",
                                //         title: "You can  select " + totalapprove +
                                //             " Nomination only",
                                //         footer: "Maximum No. of Nomination you can approved " +
                                //             totalapprove + ""
                                //     });
                                // }

                            }
                        }
                    });
                    $('.button_display').show();
                } else {
                    $('.button_display').hide();
                }
            });

                     
            $('#pendingTable tbody').on('click', 'tr', function() {
                $(this).toggleClass('selected');
            });


            $('input[type=file]').change(function() {
                var t = $(this).val();
                var labelText = 'File : ' + t.substr(12, t.length);
                $(this).prev('label').text(labelText);
            })

            $('.update').click(function() {
                var name = document.getElementById("file").files[0].name;

                var form_data = new FormData();
                var ext = name.split('.').pop().toLowerCase();
                if (jQuery.inArray(ext, ['csv']) == -1) {
                    alert("Invalid File Format\n Upload csv only");
                }

                form_data.append('_token', "{{ csrf_token() }}");
                form_data.append('crt', "{{ $crt_name->id }}");
                form_data.append("file", document.getElementById('file').files[0]);
                //console.log(form_data);
                $.ajax({
                    url: "{{route('admin.trainings.viewNominee')}}",
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $('.addnomineeuploadfile').html('Uploading.........');
                        $('.update').hide();
                        $('.addnominee').hide();
                    },
                    success: function(data) {                       
                        if (data.error) {
                            $('.alert-danger').show();
                            $('.errorText').html(data.txt);                                                       
                        } else {
                            $('.alert-success').show();
                            $('.successText').html(data.txt); 
                            setTimeout(function(){
                            location.reload();
                        }, 5000);                           
                        }
                        $('.addnominee').show('');
                        $('.update').show();
                        $('.addnomineeuploadfile').html(''); 
                        setTimeout(function(){
                            location.reload();
                        }, 5000); 
                    },
                    
                    error(xhr, status, error) {                       
                        alert('File Could Not Upload! \n Reason:' + status);
                    }
                });
               

            });

        });

        function checkdata(element) {

            if ($('.checkbox:checked').length == $('.checkbox').length) {
                $('#select_all').prop('checked', true);
            } else {
                $('#select_all').prop('checked', false);
            }
            if ($('.checkbox:checked').length > 0) {
                $('.button_display').show();
            } else {
                $('.button_display').hide();

            }
        }

        // function allapproved() {

        //     var checkboxes = document.getElementsByName('crtid[]');

        //     var val = "";
        //     for (var i = 0, n = checkboxes.length; i < n; i++) {
        //         if (checkboxes[i].checked) {
        //             val += "," + checkboxes[i].value + "-" + checkboxes[i].attributes.data_id4.value;

        //         }
        //     }

        //     val = val.substring(1);

        //     var APP_URL = {!! json_encode(url('/')) !!};
        //     var url = "{{ route('admin.trainings.check-allapprove-ajax', ':val') }}";
        //     url = url.replace(':val', val);

        //     $.ajax({
        //         url: url,
        //         type: "GET",
        //         dataType: "json",
        //         success: function(data) {
        //             if (data.error) {
        //                 location.reload();                      
        //             } else {
        //                 $("#media_confirmation").modal("hide");                       
        //                     location.reload();                        
        //             }

        //         }
        //     });

        // }

        function allselected() {

            var checkboxes = document.getElementsByName('crtid[]');
            var val = "";
            for (var i = 0, n = checkboxes.length; i < n; i++) {
                if (checkboxes[i].checked) {
                    val += "," + checkboxes[i].value;

                }
            }
            val = val.substring(1);

            var APP_URL = {!! json_encode(url('/')) !!};
            var url = "{{ route('admin.trainings.check-allselected-ajax', ':val') }}";
            url = url.replace(':val', val);

            $.ajax({
                url: url,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    if (data.error) {
                        location.reload();
                    } else {
                        $("#media_confirmation").modal("hide");
                        $('.alert-success').show();
                        $('.successText').html(data.txt);                        
                            location.reload();
                        
                        
                    }

                }
            });

        }

//         function allTrash() {

// var checkboxes = document.getElementsByName('crtid[]');
// var val = "";
//     for (var i = 0, n = checkboxes.length; i < n; i++) {
//             if (checkboxes[i].checked) {
//                     val += "," + checkboxes[i].value;

//                  }
//             }
// val = val.substring(1);

// var APP_URL = {!! json_encode(url('/')) !!};
// var url = "{{ route('admin.trainings.check-alltrash-ajax', ':val') }}";
// url = url.replace(':val', val);

//     $.ajax({
//     url: url,
//     type: "GET",
//     dataType: "json",
//     success: function(data) {
//         if (data.error) {
//             location.reload();
//         } else {
//             $("#media_confirmation").modal("hide");
//             $('.alert-success').show();
//             $('.successText').html(data.txt);            
//                 location.reload();
           
            
//         }

//     }
// });

// }


        // function allreject() {
        //     var checkboxes = document.getElementsByName('crtid[]');
        //     var val = "";
        //     for (var i = 0, n = checkboxes.length; i < n; i++) {
        //         if (checkboxes[i].checked) {
        //             val += "," + checkboxes[i].value;
        //         }
        //     }

        //     val = val.substring(1);
        //     var APP_URL = {!! json_encode(url('/')) !!};
        //     var url = "{{ route('admin.trainings.check-allreject-ajax', ':val') }}";
        //     url = url.replace(':val', val);
            
        //     $.ajax({
        //         url: url,
        //         type: "GET",
        //         dataType: "json",
        //         success: function(data) {
        //             if (data.error) {
        //                 location.reload();
        //             } else {
        //                 $("#media_confirmation").modal("hide");
        //                 $('.alert-success').show();
        //                 $('.successText').html(data.txt);
        //                 setTimeout(function(){
        //                     location.reload();
        //                 }, 5000);
        //             }
        //         }
        //     });
        // }

        function checkdatamainwait(element) {

            var checkedlength = $('.checkbox:checked').length;
            var mainwaitval = element.getAttribute("data_id3");
            var tab_trng_id = element.getAttribute("data_id2");

            $(".checkbox").off().change(function() {
                if (this.checked) {
                    $.ajax({
                        url: '{{ route('admin.trainings.check-maxapproval-ajax') }}',

                        data: {
                            mainwaitval: mainwaitval,
                            tab_trng_id: tab_trng_id,
                            checkedlength: checkedlength
                        },
                        dataType: "json",
                        type: "GET",
                        success: function(result) {
                            if (result.response == "true") {
                                $(".checkbox").prop('checked', false);
                                var totalapprove = (result.main) + (result.waitlist)
                               
                                $("#select_all").prop('checked', false);
                                // if (result.crts > 0) {
                                //     var remaining = totalapprove - result.crts;
                                //     if (remaining <= 0) {
                                //         swal({
                                //             type: "error",
                                //             title: "You have already approved " + result.crts +
                                //                 " Nomination",                                            	
                                //             footer: "Maximum No. of Nomination you can approved " +
                                //                 totalapprove + ""
                                //         });
                                //     } else {
                                //         swal({
                                //             type: "error",
                                //             title: "You have already approved " + result.crts +
                                //                 " Nomination You can approve " + remaining +
                                //                 " more nomination only ",                                            	
                                //             footer: "Maximum No. of Nomination you can approved " +
                                //                 totalapprove + ""
                                //         });
                                //     }


                                // } else {
                                //     swal({
                                //         type: "error",
                                //         title: "You Can  select " + totalapprove +
                                //             " nomination only",                                       
                                //         footer: "Maximum No. of Nomination you can approved " +
                                //             totalapprove + ""
                                //     });
                                // }

                            }
                        }
                    });
                }
            });

            if ($('.checkbox:checked').length == $('.checkbox').length) {
                $('#select_all').prop('checked', true);
            } else {
                $('#select_all').prop('checked', false);
            }
            if ($('.checkbox:checked').length > 0) {


                $('.button_display').show();
            } else {
                $('.button_display').hide();

            }
        }
    </script>



    <script>
        // $('#mainwaitlist').on('change', function() {
        //     alert("test");
        //     $(this).closest('tr').find('td.checkbox').data('data_id2', '0');
        //     alert(value);
        //     $(this).closest('tr').find('#check_box').attr('data_id2', value);
        //     $(this).closest('tr').find('#check_box').val(value);
        // });

        // function user(element) {
        //     var id = element.getAttribute("data_id");
        //     var url = "{{ route('admin.trainings.completed', ':id') }}";
        //     url = url.replace(':id', id);
        //     $.ajax({
        //         url: url,
        //         type: "GET",
        //         dataType: "json",

        //         success: function(data) {
        //             $('.compcoursse').DataTable().clear();
        //             $('.attended_training').DataTable().clear();
        //             $.each(data, function(stdkey, stdValue) {

        //                 $.each(stdValue[0], function(a, b) {
        //                     if (stdkey == "attended_training") {
        //                         if (b.crttype === 'CRT Training') {
        //                             var crttype = "Classroom Training";
        //                         } else {
        //                             var crttype = b.crttype;
        //                         }
        //                         if (b.mode_of_training != '') {
        //                             var mode_of_training = b.mode_of_training;
        //                         } else {
        //                             var mode_of_training = '-';
        //                         }
        //                         $('.attended_training').DataTable().destroy();
        //                         $(".attended_training tbody").append($('<tr>')
        //                             .append($("<td>" + b.tname + "</td>"))
        //                             .append($("<td>" + b.trainingcategory + "</td>"))
        //                             .append($("<td>" + b.title + "</td>"))
        //                             .append($("<td>" + crttype + "</td>"))
        //                             .append($("<td>" + mode_of_training + "</td>"))
        //                             .append($("<td>" + b.start_date + ' to ' + b.end_date +
        //                                 "</td>"))
        //                             .append($("<td>" + b.venue + "</td>"))
        //                         );

        //                         $('.attended_training').DataTable({

        //                             "autoWidth": false,
        //                             buttons: [{
        //                                     extend: 'csv',
        //                                     exportOptions: {
        //                                         columns: [1, 2, 3, 4, 5, 6, 7]

        //                                     }
        //                                 },
        //                                 {
        //                                     extend: 'pdf',
        //                                     exportOptions: {
        //                                         columns: [1, 2, 3, 4, 5, 6, 7]
        //                                     }
        //                                 },
        //                                 'colvis'
        //                             ],

        //                             columnDefs: [{
        //                                     "width": "5%",
        //                                     "targets": 0
        //                                 },
        //                                 {
        //                                     "width": "40%",
        //                                     "targets": 2
        //                                 }
        //                             ],
        //                             "columns": [{
        //                                     "stdValue": "b.tname"
        //                                 },
        //                                 {
        //                                     "stdValue": "b.trainingcategory"
        //                                 },
        //                                 {
        //                                     "stdValue": "b.title"
        //                                 },
        //                                 {
        //                                     "stdValue": "b.crttype"
        //                                 },
        //                                 {
        //                                     "stdValue": "b.mode_of_training"
        //                                 },
        //                                 {
        //                                     "stdValue": "b.start_date"
        //                                 },
        //                                 {
        //                                     "stdValue": "b.venue"
        //                                 },
        //                             ]

        //                         });
        //                     }

        //                     if (stdkey == "users") {
        //                         $("#usertab tbody").empty();
        //                         $("#usertab tbody").append($('<tr>')
        //                             .append($("<td>" + b.empcode + "</td>"))
        //                             .append($("<td>" + b.first_name + "</td>"))
        //                             .append($("<td>" + b.email + "</td>"))
        //                             .append($("<td>" + b.divname + "</td>"))
        //                             .append($("<td>" + b.dname + "</td>"))
        //                             .append($("<td>" + b.sname + "</td>"))
        //                             .append($("<td>" + b.rname + "</td>"))
        //                         )
        //                     }

        //                     if (stdkey == "completedcourse") {
        //                         $('.compcoursse').DataTable().destroy();
        //                         $(".compcoursse tbody").append($('<tr>')
        //                             .append($("<td>" + b.tname + "</td>"))
        //                             .append($("<td>" + b.cname + "</td>"))
        //                             .append($("<td>" + b.scname + "</td>"))
        //                             .append($("<td>" + b.cdname + "</td>"))
        //                             .append($("<td>" + b.title + "</td>"))
        //                         );
        //                         $('.compcoursse').DataTable({
        //                             columnDefs: [{
        //                                     "width": "30px",
        //                                     "targets": [0, 1]
        //                                 },
        //                                 {
        //                                     "width": "40px",
        //                                     "targets": [4]
        //                                 }
        //                             ],
        //                             "columns": [{
        //                                     "stdValue": "b.tname"
        //                                 },
        //                                 {
        //                                     "stdValue": "b.cname"
        //                                 },
        //                                 {
        //                                     "stdValue": "b.scname"
        //                                 },
        //                                 {
        //                                     "stdValue": "b.cdname"
        //                                 },
        //                                 {
        //                                     "stdValue": "b.title"
        //                                 },
        //                             ]

        //                         });

        //                     }
        //                 });
        //             });

        //             $("#CustomModal1").modal('show');
        //         }
        //     });
        // }
    </script>
    
@endpush
