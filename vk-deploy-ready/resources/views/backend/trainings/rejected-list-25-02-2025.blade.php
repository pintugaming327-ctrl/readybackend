@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('Waitlisted | ' . app_name())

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

            .attenddedsame {
                background-color: #913047 !important;
                color: #ffffff !important;
            }

            .attenddedsame td {
                /* background-color: #913047 !important; */
                color: #ffffff !important;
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

.select2-container {
    display: inline;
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
                <h3 class="page-title d-inline">Waitlisted </h3>

                <div class="float-right">
                  {{--  @foreach ($year as $y)
                        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{ $y->year }}</p>
                    @endforeach --}}

                    <a href="{{ route('admin.trainings.training_list') }}" class="btn btn-success">@lang('labels.backend.crts.view')</a>
                </div>



                <p style="color:#000">
                    <?php  if ( !empty($crt_name->title) && !empty($crt_name->start_date)  && !empty($crt_name->end_date) ) { ?>
                    <b>Training Name :</b> {{ $crt_name->title }}<br />
                    <b>Venue :</b> {{ $crt_name->venue->address }} <br/>
                    <?php $duration = date('d-m-Y', strtotime($crt_name->start_date)) . ' to ' . date('d-m-Y', strtotime($crt_name->end_date)); ?>
                    <b>Training Duration :</b> {{ $duration }}
                    <?php }?>

                </p>



            </div>
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        @if($officeLocation == 0)
                        <li class="nav-item ">
                            <a class="nav-link nav-link-test"
                                href="{{ route('admin.trainings.nominate_list', $crt_name->id) }}">Applied</a>
                        </li>
                        @endif
                        @if($officeLocation == 0)
                        @php $title = 'Shortlisted' @endphp
                        @else
                        @php $title = 'Forwarded by Reporting Officer' @endphp
                        @endif
                        <li class="nav-item ">
                            <a class="nav-link nav-link-test"
                                href="{{ route('admin.trainings.selected_list', $crt_name->id) }}">{{$title}}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-test"
                                href="{{ route('admin.trainings.approved_list', $crt_name->id) }}">Approved</a>
                        </li>
                        <li class="trainings-nav nav-item active">
                            <a class="trainings-link nav-link active rejected"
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
                    <div class="row" style="margin-left: 4px;">
                        <div class="col-6" style="font-size: 12px; font-weight: bold;">
                        <input  class="colorcodenomination" > <span style="padding-left: 5px">Applied for nomination in  more than one upcoming training </span><br/>
                           <input  class="colorcodenominationdifferent" ><span style="padding-left: 5px">Nomination in different batches of same training </span>
                    </div>                                 
                    </div>
                    <div id="rejected" class="tabtrackContent">
                        <div class="card-body">
                           
                            <div class="row">
                                <div class="col-12">
                                    <div class="addNew">
                                        <div class="form-group row">
                                            <?php
                                
                                 $admin="false";
                                if($officeLocation==0 or $officeLocation==1) {                             
                                    
                                        if(isset($user_track)){
                                            $admin="true";
                                        }
                                    
                                }
                                else{
                                    if(($crt_name->last_approval) >= date('Y-m-d')){
                                        $admin="true"; 
                                    }
                                   }?>
                                   @if($admin=="true")
                                            <div class="col-lg-8">
                                                <div id="selectid">

                                                    <button type="button" class="btn btn-info"><input type="checkbox"
                                                            id="select_all" /> Select all</button>
                                                    <span class="loadhide button_display">
                                                        <div class="row">
                                                            <div class="col-lg-2">
                                                                {{-- <button type="button" class="btn btn-success viewSelected"
                                                                    stat="4" id="shortlistedhide">Shortlisted</button> --}}
                                                            </div>
                                                            <div class="col-lg-8">
                                                                <select class="form-control select2" name="training_id"
                                                                    id="selecttraining">
                                                                    <option value="">Select Training </option>
                                                                    @foreach ($training as $trainingdata)
                                                                        <option value="{{ $trainingdata->id }}"
                                                                            sdate="{{ date('Y-m-d', strtotime($trainingdata->start_date)) }}"
                                                                            edate="{{ date('Y-m-d', strtotime($trainingdata->end_date)) }}" stitle="{{ $trainingdata->title }}">
                                                                            {{ $trainingdata->title }},
                                                                            ({{ date('d-m-Y', strtotime($trainingdata->start_date)) }}
                                                                            to
                                                                            {{ date('d-m-Y', strtotime($trainingdata->end_date)) }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-lg-2">
                                                                {{-- <button type="button" class="btn btn-success viewSelectedmap" stat="4"
                                                                    id="mapshow">Shortlist </button> --}}
                                                            <button type="button" class="btn btn-success viewSelected" stat="4"
                                                                    id="mapshow">Shortlist </button>
                                                            </div>
                                                            <br>
                                                    </span>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="rejectedTable" class="table table-bordered table-striped ">
                                            <thead>
                                                <tr>
                                                   
                                             @if($admin=="true")                                                     
                                                    <th>Select</th>
                                                   @endif
                                                    <th>@lang('labels.general.sr_no')</th>
                                                    {{-- <th>Not Selected Date</th> --}}
                                                    <th>Empcode</th>
                                                    <th>Name</th>
                                                    <th>Designation</th>
                                                    {{-- <th>Email</th> --}}
                                                    <th>Superannuation Date</th>                                                   
                                                    <th>Place of posting</th>
                                                     <th>State </th>
                                                    <th>Training Attended in Last Six Month</th>
                                                    <th>Previous Training Attended/Nomination Approved</th>
                                                    <th>Status of Nomination in upcoming/ongoing Trainings</th>
                                                    {{-- <th>All training Details</th> --}}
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
                        <p style="color: #da2d29; margin-left: 35px;" id="training_name"></p>
                        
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



    </body>

    
<script src="{{ asset('assets/js/jquery-ui.js') }}"></script>
<script src="{{ asset('assets/js/jquery-1.12.4.js') }}"></script>  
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

});

        var crtId = '{{ $crt_name->id }}';
        var en_crtId = '{{ base64_encode($crt_name->id) }}';
        var duration='{{$duration}}';
        var crt_name='{{$crt_name->title}}';
        var table = $('#rejectedTable').DataTable({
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
                    ajax: "{{ route('admin.trainings.rejected_training_ajax', ['crt' => $crt_name->id]) }}",                   
                    buttons: [{
                        extend: 'excelHtml5',
                        text: 'CSV Selected',
                        title: 'Waitlisted Nomination List',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 6, 7,8],
                            rows: '.selected'

                        }

                    },
                    {
                        extend: 'csv',
                        title: 'Waitlisted Nomination List',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 6, 7,8]

                        }
                    },
                    {
                        extend: 'pdf',
                        message: 'Training Name: ' + crt_name + '       Training Duration : ' + duration,
                        title: 'Waitlisted Nomination List',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 6, 7,8]
                        }
                    },
                    'colvis'
                ],
                columnDefs: [{"targets": [6],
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
                    data: 'empcode',
                    name: 'empcode'
                },
                {
                    data: 'emp_name_actions',
                    name: 'emp_name_actions'
                },
                {
                    data: 'designation',
                    name: 'designation'
                },
                {
                    data: 'superannuation',
                    name: 'superannuation'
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
                
            ],
            "columnDefs": [{
                "width": "10%",
                "targets": 0
            }]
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
                var training = $("#selecttraining option:selected").val();
                var trainingname = $("#selecttraining option:selected").attr('stitle');
                var stat = $(this).attr('stat');
                $('#training_name').html(trainingname);
                if (stat == 4) {
                    $('.apstatus').html(
                        '<button class="btn btn-danger" data-dismiss="modal" aria-label="Close" style="margin-right: 10px">Cancel</button><button  class="btn btn-success selecte"  data-id="" disabled>Shortlist </button>'
                        );
                    $('.apstatusinput').html(
                        '<button><input type="checkbox" id="select_allinput" id="checkshow" value="1" > <b> Confirm for Shortlist</b></button>'
                        )
                    $('#select_allinput').on('click', function() {
                        $('#checkshow').prop('checked', $(this).prop('checked'));
                        if (this.checked) {
                            $('.apstatus').html(
                                '<button class="btn btn-danger" data-dismiss="modal" aria-label="Close" style="margin-right: 10px">Cancel</button><button  class="btn btn-success selecte" onclick="allselected()" data-id="">Shortlist </button>'
                                );
                        } else {
                            $('.apstatus').html(
                                '<button class="btn btn-danger" data-dismiss="modal" aria-label="Close" style="margin-right: 10px">Cancel</button><button  class="btn btn-success selecte"  data-id="" disabled>Shortlist </button>'
                                );
                        }
                    });
                }

                var detHtml = "";
                detHtml += '<table class="table table-bordered table-striped">' +
                    '<thead>' +
                    '<td><b>Sr No.</b></td>' +
                    '<td><b>Emp Code</b></td>' +
                    ' <td><b>Employee Name</b></td>' +
                    ' <td><b>Designation</b></td>' +                    
                    // ' <td>Email</td>' +                    
                    ' <td><b>Superannuation Date</b></td>' +
                    ' <td><b>Place of Posting</b></td>' +
                    ' <td><b>State</b></td>' +
                    ' <td><b>Training Attended in Last Six Month</b></td>' +
                    ' <td><b>Previous Training Attended/Nomination Approved</b></td>' +
                    ' <td><b>Status of Nominated in Upcoming/Ongoing Training</b></td>' +
                    '</thead>';
                detHtml += '<tbody>';
                var checkboxtr = $('input[name="crtid[]"]').parents("tr");

                var val = "";
                var countCheck = 1;
                $.each(checkboxtr, function(index, value) {
                    var training_name = value.children[9].innerHTML;
                    var training_categories = value.children[8].innerHTML;

                    if (value.children[0].children[0].checked) {
                        // if (training_categories) {
                        //     detHtml += '<tr style="background-color: #913047;color: white;"><td>' +
                        //         countCheck +
                        //         '</td><td>' +
                        //         value.children[2].innerHTML +
                        //         '</td><td>' +
                        //         value.children[3].innerHTML +
                        //         '</td><td>' +
                        //         value.children[4].innerHTML +
                        //         '</td><td>' +
                        //         value.children[5].innerHTML +
                        //         '</td><td>' +
                        //         value.children[6].innerHTML +
                        //         '</td><td>' +
                        //         value.children[7].innerHTML +
                        //         '</td><td>' +
                        //         value.children[8].innerHTML +
                        //         '</td><td>' +
                        //         value.children[9].innerHTML +
                        //         '</td></tr>';
                        // } else {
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
                                '</td></tr>';
                        // }
                        countCheck++;
                    }
                });
                detHtml += '</tbody>';
                detHtml += '</table>';
                if (countCheck > 0) {
                    $('.apstatus').show();
                } else {
                    $('.apstatus').hide();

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
                                if (result.crts > 0) {
                                    var remaining = totalapprove - result.crts;
                                    if (remaining <= 0) {
                                        swal({
                                            type: "error",
                                            title: "You have already approved " + result
                                                .crts + " Nomination ",
                                            footer: "Maximum No. of Nomination you can approved " +
                                                totalapprove + ""
                                        });
                                    } else {
                                        swal({
                                            type: "error",
                                            title: "You have already approved " + result
                                                .crts + " Nomination You can approve " +
                                                remaining + " more nomination only ",
                                            footer: "Maximum No. of Nomination you can approved " +
                                                totalapprove + ""
                                        });
                                    }
                                } else {
                                    swal({
                                        type: "error",
                                        title: "You can  select " + totalapprove +
                                            " Nomination only",
                                        footer: "Maximum No. of Nomination you can approved " +
                                            totalapprove + ""
                                    });
                                }

                            }
                        }
                    });
                    $('.button_display').show();
                } else {
                    $('.button_display').hide();
                }
            });
            $('#mapshow').hide();
            $('#selecttraining').change(function() {
                var val = $("#selecttraining option:selected").val();
                if (val != '') {
                    $('#shortlistedhide').hide();
                    $('#mapshow').show();
                } else {
                    $('#shortlistedhide').show();
                    $('#mapshow').hide();
                }

            });
                        
           
            $('#rejectedTable tbody').on('click', 'tr', function() {
                $(this).toggleClass('selected');
            });

            
        });

        function allselected() {

            var training = $("#selecttraining option:selected").val();
                var checkboxes = document.getElementsByName('crtid[]');
                var val = "";
                for (var i = 0, n = checkboxes.length; i < n; i++) {
                    if (checkboxes[i].checked) {
                        val += "," + checkboxes[i].value;
                    }
                }
                val = val.substring(1);
                var url = "{{ route('admin.trainings.check-alltrainingmap-ajax', ':val') }}";
                url = url.replace(':val', val);
                //alert(val, training);
                $.ajax({
                    url: url,
                    data:{training : training},
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        if (data.error) {
                            location.reload();
                        } else {
                            $("#media_confirmation").modal("hide");
                        $('.alert-success').show();
                        $('.successText').html(data.txt);
                        // setTimeout(function(){
                            location.reload();
                        // }, 5000);
                        }

                    }
                });
            

        }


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
                                //  $(this).closest('tr').find('#check_box').prop('checked',false);
                                $("#select_all").prop('checked', false);


                                if (result.crts > 0) {
                                    var remaining = totalapprove - result.crts;
                                    if (remaining <= 0) {
                                        swal({
                                            type: "error",
                                            title: "You have already approved " + result.crts +
                                                " Nomination",
                                            // text: "("+ result.main +" Main and " +result.main +" Waitlist) ",	
                                            footer: "Maximum No. of Nomination you can approved " +
                                                totalapprove + ""
                                        });
                                    } else {
                                        swal({
                                            type: "error",
                                            title: "You have already approved " + result.crts +
                                                " Nomination You can approve " + remaining +
                                                " more nomination only ",
                                            // text: "("+ result.main +" Main and " +result.main +" Waitlist) ",	
                                            footer: "Maximum No. of Nomination you can approved " +
                                                totalapprove + ""
                                        });
                                    }


                                } else {
                                    swal({
                                        type: "error",
                                        title: "You Can  select " + totalapprove +
                                            " nomination only",
                                        //  text: "("+ result.main +" Main and " +result.main +" Waitlist) ",
                                        footer: "Maximum No. of Nomination you can approved " +
                                            totalapprove + ""
                                    });
                                }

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
@endpush
