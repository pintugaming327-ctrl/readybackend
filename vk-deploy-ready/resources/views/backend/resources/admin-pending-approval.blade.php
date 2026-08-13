@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('title', __('Pending Approval').' | '.app_name())


@push('after-styles')
<style>
    .table-striped tbody tr:nth-of-type(2n){
        background-color:#f4e5e5;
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

.table-striped tbody tr:nth-of-type(2n){
    background-color:#f4e5e5;
}
</style>

@endpush

@section('content')
<body>

    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Pending Approval</h3>
        </div>
        <?php
    // dd($logged_in_user->emp_code);
        $officeLocation = 1;

        if (isset($logged_in_user->id)) {
            $user = DB::table('user_details')->where('user_id', $logged_in_user->id)->select('office_id')->get();
        // dd($user);4210
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            // dd($officeLocation);
            }
        }
        ?>
        <div class="tracks" style="margin: 10px;">
            <ul>
                <li><a class="pending" href="#pending">Pending Approvel Request</a></li>
                <li><a class="approved" href="#approved">Approved List</a></li>
                <li><a class="rejected" href="#rejected">Rejected List</a></li>
            </ul>
            <div class="tabContainer">
                <div id="pending"  class="tabtrackContent">
                   <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="table-responsive">
                                <table id="pendingTable"
                                class="table table-bordered table-striped ">
                                <thead>
                                    <tr>
                                        <th>@lang('labels.backend.resourcelist.fields.resourcetrack')</th>
                                        <th>@lang('labels.backend.resourcelist.fields.resourcecat')</th>
                                        <th>@lang('labels.backend.resourcelist.fields.resourcetitle')</th>
                                        <th>@lang('labels.backend.resourcelist.fields.suggestedby')</th>
                                        <th>@lang('labels.backend.resourcelist.fields.resourcetype')</th>
                                        <th>Remarks</th> 
                                        <th>&nbsp; @lang('strings.backend.general.actions')</th>  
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
        <div id="approved"  class="tabtrackContent">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table id="approvedTable"
                            class="table table-bordered table-striped ">
                            <thead>
                                <tr>
                                    <th>@lang('labels.backend.resourcelist.fields.resourcetrack')</th>
                                    <th>@lang('labels.backend.resourcelist.fields.resourcecat')</th>
                                    <th>@lang('labels.backend.resourcelist.fields.resourcetitle')</th>
                                    <th>@lang('labels.backend.resourcelist.fields.suggestedby')</th>
                                    <th>@lang('labels.backend.resourcelist.fields.resourcetype')</th>
                                    <th>Remarks</th> 
                                    <th>&nbsp; @lang('strings.backend.general.actions')</th>  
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
                        <th>@lang('labels.backend.resourcelist.fields.resourcetrack')</th>
                        <th>@lang('labels.backend.resourcelist.fields.resourcecat')</th>
                        <th>@lang('labels.backend.resourcelist.fields.resourcetitle')</th>
                        <th>@lang('labels.backend.resourcelist.fields.suggestedby')</th>
                        <th>@lang('labels.backend.resourcelist.fields.resourcetype')</th>
                        <th>Remarks</th> 
                        <th>&nbsp; @lang('strings.backend.general.actions')</th>  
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
<!-- <div class="modal fade bd-example-modal-lg extres_details" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Track External Resource</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body extres-view-modal" style="max-width:100%;overflow:auto">

            </div>
        </div>
    </div>
</div> -->

<!-- Remarks model view -->
<div class="modal fade extres_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background: #da2d29; color: white;">
        <h5 class="modal-title" id="exampleModalLabel">Remarks</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
      </button>
  </div>
  <div class="modal-body extres-view-modal">
    
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-danger text-white" data-dismiss="modal">Close</button>
</div>
</div>
</div>
</div>
</body>

<script>


   function viewdetails(id){
    $.ajax({
        url: 'res-details-ajax/'+id,
        type: "GET",
        dataType: "json",
        success:function(data) {
            var html = "";

            html += data.agenda;

            $(".extres-view-modal").html(html);
            $(".extres_details").modal('show');
        }
    });

 // function viewremarks(id){
 //    alert(id);
 //    $.ajax({
 //        url: 'res-details-ajax-remarks/'+id,
 //        type: "GET",
 //        dataType: "json",
 //        success:function(data) {
 //            var html = "";

 //            html += data.agenda;

 //            $(".extres-view-modal-remark").html(html);
 //            $(".viewModel").modal('show');
 //        }
 //    });


 $('#pendingTable').DataTable({
    processing: true,
    serverSide: false,
    iDisplayLength: 10,
    retrieve: true,


    columnDefs: [
    {"width": "10%", "targets": 0},

    ],
    language:{
        url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{$locale_full_name}}.json",
        buttons :{
            colvis : '{{trans("datatable.colvis")}}',
            pdf : '{{trans("datatable.pdf")}}',
            csv : '{{trans("datatable.csv")}}',
        }
    }

});
 $('#approvedTable').DataTable({
    processing: true,
    serverSide: false,
    iDisplayLength: 10,
    retrieve: true,


    columnDefs: [
    {"width": "10%", "targets": 0},

    ],
    language:{
        url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{$locale_full_name}}.json",
        buttons :{
            colvis : '{{trans("datatable.colvis")}}',
            pdf : '{{trans("datatable.pdf")}}',
            csv : '{{trans("datatable.csv")}}',
        }
    }

});
 $('#rejectedTable').DataTable({
    processing: true,
    serverSide: false,
    iDisplayLength: 10,
    retrieve: true,


    columnDefs: [
    {"width": "10%", "targets": 0},

    ],
    language:{
        url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{$locale_full_name}}.json",
        buttons :{
            colvis : '{{trans("datatable.colvis")}}',
            pdf : '{{trans("datatable.pdf")}}',
            csv : '{{trans("datatable.csv")}}',
        }
    }

});



}

</script>

@endsection
<script src="{{asset('assets/js/jquery-1.12.4.js')}}"></script>
<script>
        function extresource(id){
			$("#adminapprovebtn").hide();
        setTimeout(function(){$("#adminapprovebtn").show()},2000);
        var a='remarks'+id;
        var remarks=$('#'+a).val();
        var admintype = $('#'+a).attr('data-id');
        var APP_URL = {!! json_encode(url('/')) !!};
        var url = APP_URL+'/user/resourceslist/approvels';
        $.ajax({
            url: url,
            type: "POST",
            dataType: "json",
            data:{
                id:id,
                remarks:remarks,
                admintype:admintype,
                _token:'{{csrf_token()}}'

            },
            success:function(data){
                window.location.href="";
            },error:function(e,f,g){
                alert('Something went worng');
            }
        });

    }

</script>
<script>
    function rejextresource(id){
		$("#adminrejectbtn").hide();
        setTimeout(function(){$("#adminrejectbtn").show()},2000);
       var a='remarks'+id;
       var remarks=$('#'+a).val();
       var admintype = $('#'+a).attr('data-id');
       var APP_URL = {!! json_encode(url('/')) !!};
       var url = APP_URL+'/user/resources/rejectremarks';
  //   console.log({id:id,remarks:remarks,admintype:admintype});
     $.ajax({
            url: url,
            type: "POST",
           // dataType: "json",
            data:{
                id:id,
                remarks:remarks,
                admintype:admintype,
                _token:'{{csrf_token()}}'
            },
            success:function(data){
                window.location.href="";
            },error:function(e,f,g){
                alert('Something went worng');
            }
        });
 }
    
</script>

<script>
    $( function() {
     $( ".tracks" ).tabs();

 });

    var route = '{{route('admin.resources.admin_getres_datas')}}';
    $(document).ready(function () {
        $('.pending').click(function(){
        });

        $('#pendingTable').DataTable({
            processing: true,
            serverSide: true,
            iDisplayLength: 10,
            retrieve: true,
            dom: 'lfBrtip<"actions">',
            buttons: [
            {
                extend: 'csv',
                exportOptions: {
                    columns: [ 1, 2, 3, 4, 5 ]

                }
            },
            {
                extend: 'pdf',
                exportOptions: {
                    columns: [ 1, 2, 3, 4, 5 ]
                }
            },
            'colvis'
            ],
            ajax: route,
            columns: [
            // {data: "DT_RowIndex", name: 'DT_RowIndex'},
            {data: "track", name: 'track'}, 
            {data: "category", name: 'category'}, 
            {data: "resource_title", name: 'resource_title'}, 
            {data: "first_name", name: 'first_name'},     
            {data: "resourcetype", name: 'resourcetype'},
            {data: "remarks", name: 'remarks'},
            {data: "actions", name: 'actions'}
            ],
            @if(request('show_deleted') != 1)
            columnDefs: [
            {"width": "5%", "targets": 0},
            {"className": "text-center", "targets": [0]}
            ],
            @endif

            createdRow: function (row, data, dataIndex) {
                $(row).attr('data-entry-id', data.id);
            },
            language:{
                url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{$locale_full_name}}.json",
                buttons :{
                    colvis : '{{trans("datatable.colvis")}}',
                    pdf : '{{trans("datatable.pdf")}}',
                    csv : '{{trans("datatable.csv")}}',
                }
            }
        });

        @if(auth()->user()->isAdmin() || auth()->user()->is_admin == 1)
        $('.actions').html('<a href="' + '{{ route('admin.teachers.mass_destroy') }}' + '" class="btn btn-xs btn-danger js-delete-selected" style="margin-top:0.755em;margin-left: 20px;">Delete selected</a>');
        @endif
        
    });

</script>
<script>
    var route_approved_list = '{{route('admin.resources.admin_getres_datas_approved_list')}}';
    $(document).ready(function () {
     $('.approved').click(function(){
        // alert('approved');
    });

     $('#approvedTable').DataTable({

        processing: true,
        serverSide: true,
        iDisplayLength: 10,
        retrieve: true,
        dom: 'lfBrtip<"actions">',
        buttons: [
        {
            extend: 'csv',
            exportOptions: {
                columns: [ 1, 2, 3, 4, 5 ]

            }
        },
        {
            extend: 'pdf',
            exportOptions: {
                columns: [ 1, 2, 3, 4, 5 ]
            }
        },
        'colvis'
        ],
        ajax: route_approved_list,
        columns: [
            // {data: "DT_RowIndex", name: 'DT_RowIndex'},
            {data: "track", name: 'track'}, 
            {data: "category", name: 'category'}, 
            {data: "resource_title", name: 'resource_title'}, 
            {data: "first_name", name: 'first_name'},     
            {data: "resourcetype", name: 'resourcetype'},
            {data: "remarks", name: 'remarks'},
            {data: "actions", name: 'actions'}
            ],
            @if(request('show_deleted') != 1)
            columnDefs: [
            {"width": "5%", "targets": 0},
            {"className": "text-center", "targets": [0]}
            ],
            @endif

            createdRow: function (row, data, dataIndex) {
                $(row).attr('data-entry-id', data.id);
            },
            language:{
                url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{$locale_full_name}}.json",
                buttons :{
                    colvis : '{{trans("datatable.colvis")}}',
                    pdf : '{{trans("datatable.pdf")}}',
                    csv : '{{trans("datatable.csv")}}',
                }
            }
        });

 });
    
</script>

<script>
    var route_rejected_list = '{{route('admin.resources.admin_getres_datas_rejected_list')}}';
    $(document).ready(function () {

        $('.rejected').click(function(){

        });
        $('#rejectedTable').DataTable({
            processing: true,
            serverSide: true,
            iDisplayLength: 10,
            retrieve: true,
            dom: 'lfBrtip<"actions">',
            buttons: [
            {
                extend: 'csv',
                exportOptions: {
                    columns: [ 1, 2, 3, 4, 5 ]

                }
            },
            {
                extend: 'pdf',
                exportOptions: {
                    columns: [ 1, 2, 3, 4, 5 ]
                }
            },
            'colvis'
            ],
            ajax: route_rejected_list,
            columns: [
            // {data: "DT_RowIndex", name: 'DT_RowIndex'},
            {data: "track", name: 'track'}, 
            {data: "category", name: 'category'}, 
            {data: "resource_title", name: 'resource_title'}, 
            {data: "first_name", name: 'first_name'},     
            {data: "resourcetype", name: 'resourcetype'},
            {data: "remarks", name: 'remarks'},
            {data: "actions", name: 'actions'}
            ],
            @if(request('show_deleted') != 1)
            columnDefs: [
            {"width": "5%", "targets": 0},
            {"className": "text-center", "targets": [0]}
            ],
            @endif

            createdRow: function (row, data, dataIndex) {
                $(row).attr('data-entry-id', data.id);
            },
            language:{
                url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{$locale_full_name}}.json",
                buttons :{
                    colvis : '{{trans("datatable.colvis")}}',
                    pdf : '{{trans("datatable.pdf")}}',
                    csv : '{{trans("datatable.csv")}}',
                }
            }
        });
    });
</script>

