@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('Approved List | ' . app_name())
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
            /* select#mainwaitlist {
    width: 100px;
} */
.trainings-nav.nav-item.active {
    background-color: red;
}
.trainings-link.nav-link.active {
    color: white!important;
}
.trainings-link.nav-link {
    color: black!important;
    border: 1px solid #c5c5c5;    
    
}

.nav-link-test{
    color: black!important; 
}
.attenddedsame{
                background-color: #913047 !important;
                color: #ffffff !important;
            }
            .attenddedsame td{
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

        .form-control:disabled{
        background-color: #f0f3f5;
         opacity: 1;
         color:#c8ced3;
        }

        </style>
    @endpush
@section('content')

    <body>

        @if (\Session::has('message'))
            <input type="hidden" onclick='onclick' id="returnval" value={!! \Session::get('message') !!}>
        @endif

        <div id="overlay">
            <div class="cv-spinner">
                <span class="spinner"></span>
            </div>
        </div>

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
                <h3 class="page-title d-inline">Approved List </h3>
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
                    <b>Training Duration :</b> {{ $duration }}
                    <?php }?>
                </p>
            </div>
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="collapse navbar-collapse" id="navbarNav">
                  <ul class="navbar-nav">
                    @if($officeLocation == 0)
                    <li class="nav-item ">
                      <a class="nav-link nav-link-test" href="{{route('admin.trainings.nominate_list', $crt_name->id)}}">Applied</a>
                    </li>
                    @endif
                    @if($officeLocation == 0)
                    @php $title = 'Shortlisted' @endphp
                    @else
                    @php $title = 'Forwarded by Reporting Officer' @endphp
                    @endif
                    <li class="nav-item ">
                      <a class="nav-link nav-link-test" href="{{route('admin.trainings.selected_list',$crt_name->id)}}">{{$title}}</a>
                    </li>
                    <li class="trainings-nav nav-item active">
                      <a class="trainings-link nav-link active approved" href="{{route('admin.trainings.approved_list',$crt_name->id)}}">Approved</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link nav-link-test" href="{{route('admin.trainings.rejected_list',$crt_name->id)}}">Waitlisted</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-test" href="{{route('admin.trainings.withdraw_list',$crt_name->id)}}">Withdrawn</a>
                      </li>
                  </ul>
                </div>
              </nav>

            <div class="tracks" style="margin: 10px;">
               
                <div class="tabContainer">
                        <?php 
                        $reportingmanagerwithdrawndata = 0;
                        if($officeLocation == 1 && auth()->user()->is_admin == 1){
                            if($reportingmanagerwithdrawn != 0){
                                $reportingmanagerwithdrawndata = 1;
                            }else{
                                $reportingmanagerwithdrawndata = 0;
                            }
                       
                        }else{
                            $reportingmanagerwithdrawndata = 1;
                        }                                                
                        ?>

                    <div id="approved" class="tabtrackContent">
                        <div class="card-body">
                            <div class="float-right" <?php if ($officeLocation == 0 || ($officeLocation == 1 && auth()->user()->is_admin == 1 && $crt_name->end_date >= date('Y-m-d'))) {
                                echo "style='display:block;'";
                            } else {
                                echo "style='display:none;'";
                            } ?>>
                                {{-- <button type="button" onclick="createMail();" class="btn btn-success "
                                    stat="1">Create Invitation Mail</button> --}}
                            </div>


                            <div class="row">
                                <div class="col-12">
                                    <div class="addNew">
                                        <div class="form-group row">
                                            <?php
                                
                                 $admin="false";
                                 $trainings_start_date = Carbon\Carbon::parse($crt_name->start_date)->format('d-m-Y');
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
                                     @php($date_facturation = \Carbon\Carbon::parse($trainings_start_date))
                                     @if ($date_facturation->isPast())
                                     @else
                                   @if($admin=="true" && $reportingmanagerwithdrawndata ==1)
                                            <div class="col-lg-8">
                                                <div id="selectid">

                                                    <button type="button" class="btn btn-info"><input type="checkbox"
                                                            id="select_all" /> Select all</button>
                                                    <span class="loadhide button_display">
                                                        <div class="row">
                                                            <div class="col-lg-2">
                                                                <button type="button" class="btn btn-success viewSelected"
                                                                    stat="5" >Withdrawn</button>
                                                            </div>
                                                    </span>
                                                </div>
                                            </div>
                                            @endif
                                            @endif
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="myTable" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    @if($admin=="true"  )
                                                    <th style="width: 20px">Select</th>
                                                    @endif
                                                    <th>@lang('labels.general.sr_no')</th>
                                                    <th>Empcode</th>
                                                    <th>Name</th>
                                                    <th>Designation</th>                                                    
                                                    <th>Email</th>                                                    
                                                    <th>Place of posting</th>
                                                    <th>State</th>                                                    
                                                    <th>Reason</th>
                                                    <th>Request <br/> Forwarded by | Mode | Date</th>
                                                                                                     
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

        <div class="modal fade bd-example-modal-lg sel-training" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="media_confirmation">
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

$('#myTable tbody').on('click', 'td', function () {
        if ($(this).index() === 8) {
            $('.request_email_date').datepicker({
        dateFormat: 'dd-mm-yy', 
        beforeShowDay: function (date) {
          var currentDate = new Date();
          return [date <= currentDate];
        }, 
      });
    }
        });

    // Get Approved list
            var duration = '{{ $duration }}';
            var crt_name = '{{ $crt_name->title }}';
            var crtId = '{{ $crt_name->id }}';
           
            var table = $('#myTable').DataTable({
                // processing: true,
                // "language": {
                //  "processing": "Loading...."
                //     },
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
            ajax: "{{ route('admin.trainings.approved_nomination_training_ajax_list', ['crt' => $crt_name->id]) }}",
            buttons: [
                        {
                            extend: 'excelHtml5',
                             text: 'CSV Selected',
                             title: 'Approved Nomination List',
                             exportOptions: {
								columns: [2,3,4,5,6,7],
                                rows: '.selected'

							}                            
                      },		
                    {
							extend: 'csv',
                            messageTop: 'Training Name: '+crt_name+'       Training Duration : '+duration,
                            title: 'Approved Nomination List',
							exportOptions: {
								columns: [2,3,4,5,6,7]

							}
						},
						{
							extend: 'pdf',
                            message: 'Training Name: '+crt_name+'       Training Duration : '+duration,
                            title: 'Approved Nomination List',
							exportOptions: {
								columns: [  2, 3,4,5,6,7 ]
							}
						},
						'colvis'
					],columnDefs: [
                    {"targets": [6],
                    "render": function (data) {return data.toUpperCase();}}
                    
                    ],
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
                    data: 'fullname',
                    name: 'fullname'
                },
                {
                    data: 'designation',
                    name: 'designation'
                },
                {
                    data: 'email',
                    name: 'email'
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
                    data: 'crt_reason',
                    name: 'crt_reason'
                },
                {
                    data: 'request_forwarded',
                    name: 'request_forwarded'
                },
               

            ],
            "columnDefs": [{
                "width": "10%",
                "targets": 0
            }]
        });
    
        
        function allwithdrawn(){
            var checkboxes = document.getElementsByName('crtid[]');
            var withdrawtype = document.getElementsByName('withdraw_type[]');
            var withdrawreason = document.getElementsByName('withdraw_reason[]');
            var withdrawmode = document.getElementsByName('withdraw_mode[]');
            var withdrawdate = document.getElementsByName('withdrawmode_date[]');
            var val = "";
            for (var i=0, n=checkboxes.length;i<n;i++) 
            {
                if (checkboxes[i].checked) 
                {
                    val += ","+checkboxes[i].value + "--" + withdrawtype[i].value + "---" + withdrawreason[i].value + "----" + withdrawmode[i].value + "-----" + withdrawdate[i].value;
                }
            }    
            val = val.substring(1);
            var APP_URL = {!! json_encode(url('/')) !!};
            var url = "{{ route('admin.trainings.check-withdraw-ajax', ":val") }}";
            url = url.replace(':val', val);
            $.ajax({
                    url: url,
                    type: "GET",
                    dataType: "json",
                    complete: function(xhr) {
                      table.ajax.reload(null, false);
                      },
                    success:function(data) {
                        if(data.error){
                            location.reload(); 
                        }else{
                          $("#media_confirmation").modal("hide");
                              $('.alert-success').show();
                              $('.successText').html(data.txt);
                              location.reload();
                        }
                    }
                });
        } 


      

         $(document).ready(function() {  

           
            var returnval = $('#returnval').val();
            if (returnval == 'No') {
                swal("You have already approved the maximum number of nomination", "", "error");
            }
            $('.button_display').hide();

            $('.viewSelected').on('click', function() {
                var stat = $(this).attr('stat');
            
                if (stat == 5) {
                    $('.apstatus').html(
                        '<button class="btn btn-danger" data-dismiss="modal" aria-label="Close" style="margin-right: 10px">Cancel</button><button  class="btn btn-success selecte"  data-id="" disabled>Withdrawn </button>'
                        );
                    $('.apstatusinput').html(
                        '<button><input type="checkbox" id="select_allinput" id="checkshow" value="1" > <b> Confirm for Withdrawn </b></button>'
                        )
                    $('#select_allinput').on('click', function() {
                        $('#checkshow').prop('checked', $(this).prop('checked'));
                        if (this.checked) {
                            $('.apstatus').html(
                                '<button class="btn btn-danger" data-dismiss="modal" aria-label="Close" style="margin-right: 10px">Cancel</button><button  class="btn btn-success selecte allwithdrawn" onclick="allwithdrawn()" data-id="">Withdrawn </button>'
                                );
                        } else {
                            $('.apstatus').html(
                                '<button class="btn btn-danger" data-dismiss="modal" aria-label="Close" style="margin-right: 10px">Cancel</button><button  class="btn btn-success selecte"  data-id="" disabled>Withdrawn </button>'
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
                    ' <td><b>Email</b></td>' +
                    ' <td><b>Place of Posting</b></td>' +
                    ' <td><b>State</b></td>' +
                    ' <td><b>Reason</b></td>' +
                    ' <td><b>Request <br/>forwarded by | Mode | Date </b></td>' +                    
                    '</thead>';
                detHtml += '<tbody>';
                var checkboxtr = $('input[name="crtid[]"]').parents("tr");
                var val = "";
                var countCheck = 1;
                $.each(checkboxtr, function(index, value) {
                 if(value.children[0].children[0].checked){ 
                        var tabid=value.children[0].children[0].value;
                        var requestforwarded = $('.mainwaitlist'+tabid).find('option:selected').attr('requesttitle');
                        var reasontype = $('.withdrawreason'+tabid).find('option:selected').attr('reasontitle');
                        var requestmode = $('.mainwaitmode'+tabid).find('option:selected').attr('requestmode');
                        var modedate = $('.withdrawmode_date'+tabid).val();
                        var requestdate =  $.datepicker.formatDate( "dd-mm-yy", new Date(modedate));
                        
                        if(requestforwarded != undefined && reasontype != undefined && requestmode != undefined){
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
                                    reasontype +
                                '</td><td>' +
                                    requestforwarded + ' | ' +  requestmode + ' | ' +  modedate +
                                '</td></tr>';
                       
                        countCheck++;
                    }else{
                        alert('Select Request forwarded by and Reason');
                        
                    }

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
        });

        function createMail(){
        $('.sendModal').modal('show');
        }
 
        
        function checkdatamainwait(element) {
    
    var checkedlength= $('.checkbox:checked').length;
    var mainwaitval=element.getAttribute("data_id3");
    var tab_trng_id=element.getAttribute("data_id2");

$(".checkbox").off().change(function() {
if(this.checked) {
    $.ajax({
        url: '{{route("admin.trainings.check-maxapproval-ajax")}}',
     
       data: { mainwaitval: mainwaitval, tab_trng_id: tab_trng_id,checkedlength:checkedlength },
        dataType: "json",
        type: "GET",
        success: function (result) {
            if (result.response == "true") {
              $(".checkbox").prop('checked', false); 
             var totalapprove= (result.main)+(result.waitlist)
              $("#select_all").prop('checked', false); 


              if(result.crts>0){
                  var remaining=totalapprove - result.crts ;
                  if(remaining<=0){	
                    swal({	
                    type: "error",	
                    title: "You have already approved " + result.crts + " Selected",	
                    footer: "Maximum No. of Selected you can approved "  + totalapprove + ""	
                }); 	
                  }	
                  else {	
                swal({	
                    type: "error",	
                    title: "You have already approved " + result.crts + " Selected You can approve " + remaining +" more nomination only ",	
                    footer: "Maximum No. of Selected you can approved "  + totalapprove + ""	
                });	
                  }	


              }else{
                swal({
                    type: "error",
                    title: "You Can  select " + totalapprove + " Selected only",
                    footer: "Maximum No. of Selected you can approved "  + totalapprove + ""
                });
              }
               
            }
        }
    });
}
});
          
    if($('.checkbox:checked').length == $('.checkbox').length){
        $('#select_all').prop('checked',true);   
    }else{
        $('#select_all').prop('checked',false);
    }
    if($('.checkbox:checked').length>0){
               
        $('.button_display').show();         
    }else{
        $('.button_display').hide();          

    }
}       


        $(document).ready(function() {
            
              
            
                //console.log('helo')
            $('.accordion-button').click(function() {
                $(this).find('i').toggleClass('fas fa-plus fas fa-minus');
            });                 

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
    </script>    
@endpush
