@extends('backend.layouts.app')

@section('title', __('labels.backend.resourcelist.title').' | '.app_name())

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="page-title ">@lang('labels.backend.resourcelist.title')</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table id="myTable"
                    class="table table-bordered table-striped ">
                    <thead>
                        <tr>
                            <th>@lang('labels.general.sr_no')</th>
                            <th>@lang('labels.backend.resourcelist.fields.resourcetrack')</th>
                            <th>@lang('labels.backend.resourcelist.fields.resourcecat')</th>
                            <th>@lang('labels.backend.resourcelist.fields.resourcetitle')</th>
                            <th>@lang('labels.backend.resourcelist.fields.suggestedby')</th>
                            <th>@lang('labels.backend.resourcelist.fields.resourcetype') * </th>
                        </tr>
                    </thead>

                    <tbody>

                    </tbody>

                </table>
                <p>* Click on resource type for viewing resource.</p>
            </div>
        </div>
    </div>
</div>
</div>

@endsection



@push('after-scripts')
<script>

    $(document).ready(function () {
        var route = '{{route('admin.resources.get_data')}}';

        $('#myTable').DataTable({
            processing: true,
            serverSide: false,
            iDisplayLength: 50,  
            lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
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
            {data: "DT_RowIndex", name: 'DT_RowIndex'},
            {data: "track", name: 'track'}, 
            {data: "category", name: 'category'}, 
            {data: "resource_title", name: 'resource_title'}, 
            {data: "first_name", name: 'first_name'},     
            {data: "resourcetype", name: 'resourcetype'},
            
            ],
           
            createdRow: function (row, data, dataIndex) {
                $(row).attr('data-entry-id', data.id);
            }           
        });
        
    });

</script>
<script>
    function publish_unpublish(id){            
            $.ajax({
                url: 'get_resources_data_publish/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    window.location.href="";
                },
            });
        }        
        function unpublish_publish(id){            
            $.ajax({
                url: 'get-resources-data-unpublish/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    window.location.href="";
                },
            });
        }
    </script>

    @endpush

