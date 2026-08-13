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
    <div class="float-right">
                @foreach($year as $y)
                        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$y->year}}</p>
                @endforeach
                
            </div>
            <select id="yearFromDb">
                <!--option value="">Please Select</option-->
                @foreach($yearData as $keyyearid => $valueyearvalue)
                    @foreach($year as $y)
                        @if($keyyearid==$y->id)
                        <option value="{{$y->id}}" selected>{{$y->year}}</option>
                        @else
                        <option value="{{$keyyearid}}">{{$valueyearvalue}}</option>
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
                                            <!--<th>Training Description</th>-->
                                            <th>Training Venue</th>
                                            <th>Training Duration (DD-MM-YYYY)</th>
                                            <th>Organiser</th>
                                            <!-- <th>@lang('labels.backend.status.fields.status')</th> -->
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
                                            <!--<th>Training Description</th>-->
                                            <th>Training Venue</th>
                                            <th>Training Duration (DD-MM-YYYY)</th>
                                            <th>Organiser</th>
                                            <!-- <th>@lang('labels.backend.status.fields.status')</th> -->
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
                                            <!--<th>Training Description</th>-->
                                            <th>Training Venue</th>
                                            <th>Training Duration (DD-MM-YYYY)</th>
                                            <th>Organiser</th>
                                            <!-- <th>@lang('labels.backend.status.fields.status')</th> -->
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
        }
        else if(fTable=='pending'){
            tab=3;
        }
        else if(fTable=='rejected'){
            tab=2;
        }
           // console.log( APP_URL+'/user/trainingstatus_ajax?tab='+tab+'&year_id='+yearId);
        $.ajax({
                url: APP_URL+'/user/trainingstatus_ajax?tab='+tab+'&year_id='+yearId,
                        type: "GET",
                        dataType: "json",
                        success:function(data) {
                            var tableHtml = '';
                            var newtbl='#'+fTable+'Table';
                            console.log(data);

                    var myTable = $(newtbl).DataTable();
                    myTable.clear();
                            $.each(data.data, function(key, val) {
                        myTable.row.add( [(key + 1), val.trainingcategory,val.mode_of_training, val.title, val.address, val.start_date+"-"+val.end_date, val.parent_office_id, val.name,val.acton,"<a href='javascript:void(0);' class='btn btn-xs btn-warning mb-1 viewDetails' onclick='viewDetails("+ val.crtId+ ");' data-id="+val.crtId+">View Detail</a>"] );
                            });
                    $(newtbl+' tbody').html('');
                    myTable.draw();
                        }
                    });

        
            @if(auth()->user()->isAdmin())
            $('.actions').html('<a href="' + '{{ route('admin.teachers.mass_destroy') }}' + '" class="btn btn-xs btn-danger js-delete-selected" style="margin-top:0.755em;margin-left: 20px;">Delete selected</a>');
            @endif
    }
        
    </script>  

@endsection
<?php
$param1 = 1;
$param2 = 0;
if (isset($_GET['p']) && strip_tags($_GET['p']) != "") {
    $p = explode(",", strip_tags($_GET['p']));
    $param1 = $p[0];
    $param2 = $p[1];
}
$filter = $param1 . "," . $param2;
?>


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
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Department : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.department_name +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Description :</label></b></div>';
                            html +='<div class="col-md-10 m-0 p-0"><p>'+ data.description +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Track :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.track +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Category Name : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.category +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Year :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.year +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>State : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.state +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>City :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.city +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Venue : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.venue +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
			if(data.designfun==1){
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Designation :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.designation +'</p></div>';
                        }else{
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Functional Role :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.fn_role +'</p></div>';                       
                        }
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Timing : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.timing +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Training For :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.training_for +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Training Type : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.training_type +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Nomination From Office : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.nomination_office +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Last Nomination :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.lastnominne +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Start Date : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.start_date +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>End Date :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.end_date +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Feedback :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.feedback +'</p></div>';
                        html +='</div>';

                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Agenda :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.agendaPDF +'</p></div>';
                    html +='</div>';
                        html +='<div class="row mb-2">';
                        html += data.agenda;
                        html +='</div>';
                        html +='<div class="row mb-2">';
                       //     html += '<a href="{{URL::to('/')}}/user/agendaPDF?crt='+data.id+'" class="btn btn-xs btn-success mb-1 viewDetails" data-id="">Download PDF</a>';
                        html +='</div>';
                    html +='</div>';
                    
                    $(".training-view-modal").html(html);
                    $(".crt_details").modal('show');
                }
            });
    }
$(document).ready(function () {
    $(window ).on( "load", filterTable('approved'));
   
    $(".viewDetails").click(function(){
        var id = $(this).attr('data-id');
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
                    html +='<div class="col-md-2 m-0 p-0"><b><label>Department : </label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.department_name +'</p></div>';
                html +='</div>';
                html +='<div class="row mb-2">';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>Description :</label></b></div>';
                    html +='<div class="col-md-10 m-0 p-0"><p>'+ data.description +'</p></div>';
                html +='</div>';
                html +='<div class="row mb-2">';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>Track :</label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.track +'</p></div>';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>Category Name : </label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.category +'</p></div>';
                html +='</div>';
                html +='<div class="row mb-2">';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>Year :</label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.year +'</p></div>';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>State : </label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.state +'</p></div>';
                html +='</div>';
                html +='<div class="row mb-2">';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>City :</label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.city +'</p></div>';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>Venue : </label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.venue +'</p></div>';
                html +='</div>';
                html +='<div class="row mb-2">';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>Designation :</label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.designation +'</p></div>';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>Timing : </label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.timing +'</p></div>';
                html +='</div>';
                html +='<div class="row mb-2">';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>Training For :</label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.training_for +'</p></div>';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>Training Type : </label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.training_type +'</p></div>';
                html +='</div>';
                html +='<div class="row mb-2">';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>Nomination From Office : </label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.nomination_office +'</p></div>';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>Last Nomination :</label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.lastnominne +'</p></div>';
                html +='</div>';
                html +='<div class="row mb-2">';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>Start Date : </label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.start_date +'</p></div>';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>End Date :</label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.end_date +'</p></div>';
                html +='</div>';
                html +='<div class="row mb-2">';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>Feedback :</label></b></div>';
                    html +='<div class="col-md-4 m-0 p-0"><p>'+ data.feedback +'</p></div>';
                html +='</div>';
                html +='<div class="row mb-2">';
                    html +='<div class="col-md-2 m-0 p-0"><b><label>Agenda :</label></b></div>';
            html +='</div>';
                html +='<div class="row mb-2">';
                html += data.agenda;
                html +='</div>';
                html +='<div class="row mb-2">';
                    html += '<a href="{{URL::to('/')}}/user/agendaPDF?crt='+data.id+'" class="btn btn-xs btn-success mb-1 viewDetails" data-id="">Download PDF</a>';
                html +='</div>';
            html +='</div>';
            
            $(".training-view-modal").html(html);
            $(".crt_details").modal('show');
        }
    });

    $('#approvedTable').DataTable({
                    processing: true,
                serverSide: false,
                    iDisplayLength: 10,
                    retrieve: true,
                    columnDefs: [
                    {"width": "10%", "targets": 0},
                    ]

         });  
    $('#pendingTable').DataTable({
                    processing: true,
                serverSide: false,
                    iDisplayLength: 10,
                    retrieve: true,
                    columnDefs: [
                    {"width": "10%", "targets": 0},
                    ]

         });  
    $('#rejectedTable').DataTable({
                    processing: true,
                serverSide: false,
                    iDisplayLength: 10,
                    retrieve: true,
                    columnDefs: [
                    {"width": "10%", "targets": 0},
                    ]

         });   
        });
          
});

        
    </script>
@endpush