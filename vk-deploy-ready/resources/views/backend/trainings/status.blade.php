@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('title', __('Trainings').' | '.app_name())

@push('after-styles')
<link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/jquery-ui.css')}}">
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
        body,li,a,h6,span,h4,p,table,tr,button,select,div,label,input{
          font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .active > td {
          font-weight: 700;
          text-transform: uppercase;
        }
        .ui-tabs .ui-tabs-panel {
            padding: 0px !important;
        }
        .col-12{
            padding-right: 0px  !important;
            padding-left: 0px  !important;
        }
        input{
            border: 1px solid !important;
        }

    </style>
@endpush
@section('content')
<body>
<div class="card">
    <div class="card-header">
    <h3 class="page-title d-inline">@lang('labels.backend.status.title')</h3>
   
            <select id="yearFromDb">
                
                @foreach($yearData as $keyyearid => $valueyearvalue)
                    @foreach($year as $y)
                        @if($keyyearid==$y->id)
                        <option value="{{$y->id}}" selected>{{$y->year}} - {{$y->year+1}}</option>
                        @else
                        <option value="{{$keyyearid}}">{{$valueyearvalue}} - {{$valueyearvalue+1}}</option>
                        @endif
                    @endforeach
                @endforeach
            </select>
    </div>
    <div class="tracks" style="margin: 10px;">
        <ul>
            <li><a class="approved" href="#approved">Approved</a></li>
            <li><a class="pending" href="#pending">Under Process</a></li>
            <li><a class="rejected" href="#rejected">Waitlisted</a></li>
        </ul>
        <div class="tabContainer">
            <div id="approved"  class="tabtrackContent">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table id="approvedTable"
                                        class="table table-bordered table-striped ">
                                        <thead>
                                        <tr>
                                            <th>@lang('labels.general.sr_no')</th>
                                            <th>Training Category</th>
                                            <th>Mode Of Training</th>
                                            <th>Training Title</th>                                           
                                            <th>Training Venue</th>
                                            <th>Training Duration (DD-MM-YYYY)</th>
                                            <th>Organiser</th>                                           
                                            <th>Approved By</th>
                                            <th>Approved Date (DD-MM-YYYY)</th>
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
            <div id="pending"  class="tabtrackContent">
                 <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table id="pendingTable"
                                        class="table table-bordered table-striped ">
                                        <thead>
                                        <tr>
                                            <th>@lang('labels.general.sr_no')</th>
                                            <th>Training Category</th>
                                            <th>Mode Of Training</th>
                                            <th>Training Title</th>
                                           
                                            <th>Training Venue</th>
                                            <th>Training Duration (DD-MM-YYYY)</th>
                                            <th>Organiser</th>                                            
                                            <th>For Approval</th>
                                            <th>Requested Date (DD-MM-YYYY)</th>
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
            <div id="rejected"  class="tabtrackContent">     
              <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table id="rejectedTable"
                                        class="table table-bordered table-striped ">
                                        <thead>
                                        <tr>
                                            <th>@lang('labels.general.sr_no')</th>
                                            <th>Training Category</th>
                                            <th>Mode Of Training</th>
                                            <th>Training Title</th>
                                            <th>Training Venue</th>
                                            <th>Training Duration (DD-MM-YYYY)</th>
                                            <th>Organiser</th>
                                            <th>Rejected By</th>
                                            <th>Rejected Date (DD-MM-YYYY)</th>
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
    </div>    
</div>  
<div class="modal fade bd-example-modal-lg crt_details" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Training View</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body training-view-modal">
                
            </div>
            {{-- Training Material --}}
                
            <div class="modal-body">
                
                <label class="text-center"><b>Training Material</b></label>
              <table id="materialTable" class="table table-bordered table-striped  dt-select newmytable">
                <thead>
                    <tr>
                        <th>@lang('labels.general.sr_no')</th>
                        <th>Date</th>
                        <th>Duration</th>
                        <th>Title</th>
                        <th>Resource Person</th>
                        <th>Training Material</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
              </div>
        </div>
    </div>
</div>


</body>

<script src="{{asset('assets/js/jquery-ui.js')}}"></script>
<script src="{{asset('assets/js/jquery-1.12.4.js')}}"></script>
<script>
    $( function() {
        $( ".tracks" ).tabs({
            collapsible: true
        });
        openParentTab();

    });
    function openParentTab() {
        locationHash = location.hash.substring( 1 );
        // Check if we have an location Hash     
        if (locationHash) {
        // Check if the location hash exsist.
        var hash = jQuery('#'+locationHash);
      
            if (hash.length) {
                // Check of the location Hash is inside a tab.
                if (hash.closest(".tabContent").length) {
                    // Grab the index number of the parent tab so we can activate it

                    var tabNumber = hash.closest(".tabContent").index();

                    jQuery(".tabs.fix").tabs({ active: tabNumber });
                  
                    // Not need but this puts the focus on the selected hash
                    hash.get(0).scrollIntoView();
                    setTimeout(function() {
                        hash.get(0).scrollIntoView();
                    },0);
                }
            }
        }
    }
    $('.approved').click(function(){
        var yearId=$('#yearFromDb').val();
        filterTable('approved',yearId);
    });
    $('.pending').click(function(){
        var yearId=$('#yearFromDb').val();

        filterTable('pending',yearId);
    });
    $('.rejected').click(function(){
        var yearId=$('#yearFromDb').val();

        filterTable('rejected',yearId);
    });
    $('#yearFromDb').change(function(){
        var ftable=$("li[tabindex='0']").attr('aria-controls');
        var yearId=$('#yearFromDb').val();

        filterTable(ftable,yearId);
    
    });
    function filterTable(fTable,yearId){
       
        var APP_URL = {!! json_encode(url('/')) !!};
        var tab;
        if(fTable=='approved'){
            tab=1;
        var yearId=$('#yearFromDb').val();
            
        }
        else if(fTable=='pending'){
            tab=3;
        }
        else if(fTable=='rejected'){
            tab=2;
        }
        $.ajax({
                url: APP_URL+'/user/trainingstatus_ajax?tab='+tab+'&year_id='+yearId,
                        type: "GET",
                        dataType: "json",
                        success:function(data) {
                        var tableHtml = '';
                        var newtbl='#'+fTable+'Table';
                    var myTable = $(newtbl).DataTable();
                    myTable.clear();
                            $.each(data.data, function(key, val) {
                        myTable.row.add( [(key + 1), val.trainingcategory,val.mode_of_training, val.title, val.address, val.duration, val.parent_office_id, val.name,val.acton,"<a href='javascript:void(0);' class='btn btn-xs btn-warning mb-1 viewDetails' onclick='viewDetails("+ val.crtId+ ");' data-id="+val.crtId+">View Detail</a>"] );
                            });
                    $(newtbl+' tbody').html('');
                    myTable.draw();
                        }
                    });
    }
        
    </script>  

@endsection

@push('after-scripts')
<script>
      function viewDetails(id){
            $.ajax({
                url: 'crt-details-ajax/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    var html = "";
                    html +='<div class="container-fluid">';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Training Title :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.title +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Duration :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.start_date +' to '+ data.end_date +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Description :</label></b></div>';
                            html +='<div class="col-md-10 m-0 p-0"><p>'+ data.description +'</p></div>';
                        html +='</div>';                       
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Agenda :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.agendaPDF +'</p></div>';
                    html +='</div>';
                    html +='</div>';                    
                    $(".training-view-modal").html(html);
                    $(".crt_details").modal('show');
                }
            });
    }
$(document).ready(function () {
    $(window ).on( "load", filterTable('approved'));
    $('#approvedTable').DataTable({
                    processing: true,
                serverSide: false,
                iDisplayLength: 50,  
                lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                    retrieve: true,
                    columnDefs: [
                    {"width": "10%", "targets": 0},
                    ]

         });  
    $('#pendingTable').DataTable({
                    processing: true,
                    serverSide: false,
                    iDisplayLength: 50,  
                    lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                    retrieve: true,
                    columnDefs: [
                    {"width": "10%", "targets": 0},
                    ]

         });  
    $('#rejectedTable').DataTable({
                    processing: true,
                serverSide: false,
                iDisplayLength: 50,  
                lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                    retrieve: true,
                    columnDefs: [
                    {"width": "10%", "targets": 0},
                    ]

         });   
    });
          

 $(document).on('hidden.bs.modal','.crt_details', function(event) {
            $('#materialTable').DataTable().clear().draw();
              $('#materialTable').DataTable().destroy();
         });
        $(document).on('click', '.viewDetails', function() {
            var APP_URL = {!!json_encode(url('/')) !!};
            var trainignid = $(this).attr('data-id');
            var route =  APP_URL + '/user/get-material/' + trainignid ;
            $('#materialTable').DataTable({
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                retrieve: true,
                dom: 'lfBrtip<"actions">',
                buttons: [{
                        extend: 'csv',
                        exportOptions: {
                            columns: [0,1, 2, 3, 4, 5]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [0,1, 2, 3, 4, 5]
                        }
                    },
                    'colvis'
                ],
                "ajax": {
                    "url": route,
                    "dataType": "json",
                    "type": "GET",
                   
                },

                "columns": [{
                        data: "DT_RowIndex",
                        name: 'DT_RowIndex'
                    },
                    {
                        data: "session_date",
                        name: 'session_date'
                    },
                    {
                        data: "duration",
                        name: 'duration'
                    },
                    {
                        data: "title",
                        name: 'title'
                    },
                    {
                        data: "resource_person",
                        name: 'resource_person'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    }
                ],
               
                    columnDefs: [{
                            "width": "15px",
                            "targets": 0
                        },
                        {
                            "className": "text-center",
                            "targets": [0]
                        }
                    ],
              
                columnDefs: [{
                        "width": "auto",
                        "targets": 1
                    },
                    {
                        "className": "text-center",
                        "targets": [1]
                    }
                ],
                createdRow: function(row, data, dataIndex) {
                    $(row).attr('data-entry-id', data.id);


                }

            });
        });
        
    </script>
@endpush